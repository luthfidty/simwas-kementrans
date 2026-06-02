<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Transaksi extends Cms_Controller {

	var $module_path = '/audit';
	var $controller_path = '/transaksi';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit_internal_model', null, true);
		$this->load->model('audit_internal_auditor_model', null, true);
		$this->load->model('audit_internal_plan_model', null, true);
		$this->load->model('audit_internal_plan_auditor_model', null, true);
		$this->load->model('audit_internal_plan_submission_model', null, true);
	}

	public function index()
	{
		$this->perencanaan();
	}

	public function perencanaan()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		if ($this->input->post('cari'))
		{
			$tahun = $this->input->post('tahun');
		}
		else
		{
			$tahun = date('Y');
		}

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$user_inspektorat = $this->db->get()->row();
		if ($user_inspektorat)
		{
			$inspektorat_id = $user_inspektorat->inspektorat_id;
		}
		else
		{
			$inspektorat_id = 0;
		}

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("id !=", 2);
		$this->db->where("deleted", 0);
		if ($inspektorat_id != 0)
		{
			if ($inspektorat_id != 1)
			{
				$this->db->where("id", $inspektorat_id);
			}
		}
		$unit_kerja = $this->db->get()->result();
		Template::set('unit_kerja', $unit_kerja);

		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Usulan Perencanaan PKPP/PKPT');
		Template::render();
	}

	public function perencanaan_add()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$unit_id     = base64_decode($this->uri->segment(4));
		$tahun       = base64_decode($this->uri->segment(5));
		$kategori    = base64_decode($this->uri->segment(6));
		$internal_id = base64_decode($this->uri->segment(7));

		if ($this->input->post('submit'))
		{
			$this->save_perencanaan();
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$detail_auditor = $this->db->get()->result();
		Template::set('detail_auditor', $detail_auditor);

		if ($detail)
		{
			$tahun 			    = $detail->tahun;
			$unit_id		    = $detail->pelaksana_id;
			$pelaksana_bidang_id= $detail->pelaksana_bidang_id;
			$kategori			= $detail->kategori;
			$start_date 		= $detail->start_date;
			$end_date   		= $detail->end_date;
			$start_date_laporan = $detail->start_date_laporan;
			$end_date_laporan   = $detail->end_date_laporan;
		}
		else
		{
			$tahun 			    = $tahun;
			$unit_id		    = $unit_id;
			$pelaksana_bidang_id= '';
			$kategori			= $kategori;
			$start_date 		= date('Y-m-d');
			$end_date   		= date('Y-m-d');
			$start_date_laporan = date('Y-m-d');
			$end_date_laporan   = date('Y-m-d');
		}

		$list_unit_kerja[''] = 'Pilih Penanggung Jawab';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_unit_bidang[''] = 'Pilih Unit Bidang';
		if ($kategori == 'PKPP')
		{
			$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND inspektorat_id = '$unit_id' AND id NOT IN ('9') ORDER BY nama")->result();
		}
		else
		{
			if ($unit_id == 1)
			{
				$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND id NOT IN ('1','2','3','4') ORDER BY nama")->result();
			}
			else
			{
				$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND inspektorat_id = '$unit_id' ORDER BY nama")->result();
			}
		}

		foreach ($query_unit_kerja as $row) { $list_unit_bidang[$row->id] = $row->nama; }
		Template::set('list_unit_bidang', $list_unit_bidang);

		$list_tipe[''] = 'Pilih Jenis Pengawasan';
		if ($kategori == 'PKPP')
		{
			$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 AND id = 5 ORDER BY nama")->result();
		}
		else
		{
			$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		}
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_peserta[''] = 'Pilih Pelaksana';
		$query_peserta = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_peserta as $row) { $list_peserta[$row->id] = $row->nama; }
		Template::set('list_peserta', $list_peserta);

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) { $list_posisi[$row->id] = $row->posisi_name; }
		Template::set('list_posisi', $list_posisi);

		Template::set('tahun', $tahun);
		Template::set('unit_id', $unit_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('kategori', $kategori);
		Template::set('internal_id', $internal_id);
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		Template::set('start_date_laporan', $start_date_laporan);
		Template::set('end_date_laporan', $end_date_laporan);
		Template::set('toolbar_title', 'Tambah Perencanaan '.$kategori);
		Template::render();
	}

	public function perencanaan_delete()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$unit_id = base64_decode($this->uri->segment(4));
		$tahun   = base64_decode($this->uri->segment(5));
		$id 	 = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_plan", $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menghapus Usulan Perencanaan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($unit_id).'/'.base64_encode($tahun));
			}
			else
			{
				Template::set_message('Gagal Menghapus Usulan Perencanaan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($unit_id).'/'.base64_encode($tahun));
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Usulan Perencanaan dikarenakan tidak terdapat didalam database', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($unit_id).'/'.base64_encode($tahun));
		}
	}

	public function save_perencanaan()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$id           		= $this->input->post('internal_id');
		$tahun        		= $this->input->post('tahun');
		$pelaksana_id 		= $this->input->post('pelaksana_id');
		$pelaksana_bidang_id= $this->input->post('pelaksana_bidang_id');
		$kategori 			= $this->input->post('kategori');
		$tipe_id  			= $this->input->post('tipe_id');
		$indikator_pk  		= $this->input->post('indikator_pk');
		$risiko_kejadian    = $this->input->post('risiko_kejadian');
		$risiko_penyebab    = $this->input->post('risiko_penyebab');
		$risiko_penanganan  = $this->input->post('risiko_penanganan');
		// $risiko  			= $this->input->post('risiko');
		$rincian_output  	= $this->input->post('rincian_output');
		$indikator_ro  		= $this->input->post('indikator_ro');
		$detail_ro  		= $this->input->post('detail_ro');
		$sub_detail_ro  	= $this->input->post('sub_detail_ro');
		$rincian_tahapan    = $this->input->post('rincian_tahapan');
		$tujuan 		    = $this->input->post('tujuan');
		$anggaran_nominal   = $this->input->post('anggaran_nominal');
		$start_date   		= $this->input->post('start_date');
		$end_date     		= $this->input->post('end_date');
		$start_date_laporan = $this->input->post('start_date_laporan');
		$end_date_laporan   = $this->input->post('end_date_laporan');

		$auditor_id   		= $this->input->post('auditor_id');
		$posisi_id   		= $this->input->post('posisi_id');
		$internal_auditor_id= $this->input->post('internal_auditor_id');
		$jumlah_auditor   	= COUNT($auditor_id);

		$data = array(
			"tahun"	   		     => $tahun,
			"pelaksana_id"	   	 => $pelaksana_id,
			"pelaksana_bidang_id"=> $pelaksana_bidang_id,
			"kategori"			 => $kategori,
			"tipe_id"	   		 => $tipe_id,
			"indikator_pk"	     => $indikator_pk,
			"risiko_kejadian"    => $risiko_kejadian,
			"risiko_penyebab"    => $risiko_penyebab,
			"risiko_penanganan"  => $risiko_penanganan,
			// "risiko"             => $risiko,
			"rincian_output"     => $rincian_output,
			"indikator_ro"       => $indikator_ro,
			"detail_ro"          => $detail_ro,
			"sub_detail_ro"      => $sub_detail_ro,
			"rincian_tahapan"    => $rincian_tahapan,
			"tujuan"        	 => $tujuan,
			"anggaran_nominal"   => $anggaran_nominal,
			"start_date"         => $start_date,
			"end_date"        	 => $end_date,
			"start_date_laporan" => $start_date_laporan,
			"end_date_laporan"   => $end_date_laporan,
		);

		if ($id != '')
		{
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_plan", $data);
			if($hasil)
			{
				if ($jumlah_auditor > 0)
				{
					$data_delete_auditor['deleted'] = 1;
					$this->db->where("internal_id", $id);
					$hapus_auditor = $this->db->update("z_audit_internal_plan_auditor", $data_delete_auditor);
					for ($a=0; $a < $jumlah_auditor; $a++)
					{
						$data_auditor = array(
							"internal_id"      => $id,
							"auditor_id"	   => $auditor_id[$a],
							"posisi_id"        => $posisi_id[$a],
						);

						if ($internal_auditor_id[$a] != '')
						{
							$data_auditor['modified_by']       = $this->auth->user_id();
							$data_auditor['modified_username'] = $this->auth->user_name();
							$data_auditor['modified_on']       = date('Y-m-d H:i:s', time());
							$data_auditor['deleted'] = 0;
							$this->db->where("id", $internal_auditor_id[$a]);
							$this->db->update("z_audit_internal_plan_auditor", $data_auditor);
						}
						else
						{
							$data_auditor['created_by']       = $this->auth->user_id();
							$data_auditor['created_username'] = $this->auth->user_name();
							$data_auditor['created_on']       = date('Y-m-d H:i:s', time());
							$this->audit_internal_plan_auditor_model->insert($data_auditor);
						}
					}
				}

				Template::set_message('Berhasil Merubah Rencana Usulan '.$kategori, 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($pelaksana_id).'/'.base64_encode($tahun));
			}
			else
			{
				Template::set_message('Gagal Merubah Rencana Usulan '.$kategori, 'error');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($pelaksana_id).'/'.base64_encode($tahun));
			}
		}
		else
		{
			$pengkodean        = $kategori;
			$nopengawasan      = $this->audit_internal_plan_model->ambilnomor($pengkodean);
			$no_pengawasan     = $nopengawasan;
			$update_pengawasan = $no_pengawasan + 1;
			$kode_pengawasan   = $pengkodean.'-'.$no_pengawasan;
			$this->audit_internal_plan_model->updatenomor($pengkodean, $update_pengawasan);

			$data['kode']             = $kode_pengawasan;
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_plan_model->insert($data);
			if($hasil)
			{
				if ($jumlah_auditor > 0)
				{
					for ($i=0; $i < $jumlah_auditor; $i++)
					{
						$data_auditor[] = array(
							"internal_id"      => $hasil,
							"auditor_id"	   => $auditor_id[$i],
							"posisi_id"        => $posisi_id[$i],
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_plan_auditor_model->insert_batch($data_auditor);
				}

				Template::set_message('Berhasil Menambahkan Rencana Usulan '.$kategori, 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($pelaksana_id).'/'.base64_encode($tahun));
			}
			else
			{
				Template::set_message('Gagal Menambahkan Rencana Usulan '.$kategori, 'error');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($pelaksana_id).'/'.base64_encode($tahun));
			}
		}
	}

	public function perencanaan_detail()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$unit_id     = base64_decode($this->uri->segment(4));
		$tahun       = base64_decode($this->uri->segment(5));
		$kategori    = base64_decode($this->uri->segment(6));

		if ($this->input->post('cari'))
		{
			$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
			$jenis 		= $this->input->post('jenis');
			$start_date = $this->input->post('start_date');
			$end_date   = $this->input->post('end_date');
			$kategori   = $this->input->post('kategori');
		}
		else
		{
			$pelaksana_bidang_id = '';
			$jenis 		= '';
			$start_date = date('Y-m-01');
			$end_date   = date('Y-m-t');
			$kategori   = '';
		}

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->where("id", $unit_id);
		$unit_kerja = $this->db->get()->row();
		Template::set('unit_kerja', $unit_kerja);

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat_bidang");
		$this->db->where("deleted", 0);
		if ($unit_id != 1)
		{
			$this->db->where("inspektorat_id", $unit_id);
		}
		$this->db->order_by("nama");
		$unit_bidang = $this->db->get()->result();
		Template::set('unit_bidang', $unit_bidang);

		$this->db->select("a.*, b.nama as bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang b","a.pelaksana_bidang_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pelaksana_id", $unit_id);
		$this->db->where("a.tahun", $tahun);
		if ($pelaksana_bidang_id != '')
		{
			$this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
		}
		if ($jenis != '')
		{
			$this->db->where("a.tipe_id", $jenis);
		}
		else
		{
			$this->db->where("a.tipe_id !=", 0);
		}
		if ($kategori != '')
		{
			if ($kategori == 'revisi')
			{
				$this->db->where("a.revisi", 1);
			}
			else if ($kategori == 'realisasi')
			{
				$this->db->where("a.revisi", 0);
				$this->db->where("a.status", 2);
				$this->db->where("a.realisasi", 1);
			}
			else if ($kategori == 'pending')
			{
				$this->db->where("a.revisi", 0);
				$this->db->where("a.status IN('0','1')");
			}
			else if ($kategori == 'terima')
			{
				$this->db->where("a.revisi", 0);
				$this->db->where("a.status",2);
			}
			else if ($kategori == 'tolak')
			{
				$this->db->where("a.revisi", 0);
				$this->db->where("a.status",3);
			}
		}
		else
		{
			$this->db->where("a.revisi", 0);
		}
		$this->db->where("a.kategori", 'PKPT');
		$this->db->order_by("a.pelaksana_id");
		$this->db->order_by("a.pelaksana_bidang_id");
		$result_pkpt = $this->db->get()->result();
		Template::set('result_pkpt', $result_pkpt);

		$this->db->select("a.*, b.nama as bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang b","a.pelaksana_bidang_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pelaksana_id", $unit_id);
		$this->db->where("a.tahun", $tahun);
		if ($pelaksana_bidang_id != '')
		{
			$this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
		}
		if ($jenis != '')
		{
			$this->db->where("a.tipe_id", $jenis);
		}
		else
		{
			$this->db->where("a.tipe_id !=", 0);
		}
		if ($kategori != '')
		{
			if ($kategori == 'revisi')
			{
				$this->db->where("a.revisi", 1);
			}
			else if ($kategori == 'realisasi')
			{
				$this->db->where("a.revisi", 0);
				$this->db->where("a.status", 2);
				$this->db->where("a.realisasi", 1);
			}
			else if ($kategori == 'pending')
			{
				$this->db->where("a.revisi", 0);
				$this->db->where("a.status IN('0','1')");
			}
		}
		else
		{
			$this->db->where("a.revisi", 0);
		}
		$this->db->where("a.kategori", 'PKPP');
		$this->db->order_by("a.pelaksana_id");
		$this->db->order_by("a.pelaksana_bidang_id");
		$result_pkpp = $this->db->get()->result();
		Template::set('result_pkpp', $result_pkpp);

		if ($unit_id == 1)
		{
			$label = 'PKPP';
		}
		else
		{
			$label = 'PKPT';
		}

		$list_jenis[''] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_jenis[$row->id] = $row->nama; }
		Template::set('list_jenis', $list_jenis);

		$list_unit_bidang[''] = 'Pilih Unit Bidang';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND inspektorat_id = '$unit_id' ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_bidang[$row->id] = $row->nama; }
		Template::set('list_unit_bidang', $list_unit_bidang);

		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('jenis', $jenis);
		Template::set('tahun', $tahun);
		Template::set('unit_id', $unit_id);
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		Template::set('label', $label);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Detail Usulan Perencanaan '.$label);
		Template::render('wide_simwas');
	}

	public function perencanaan_pengajuan()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$unit_id     = base64_decode($this->uri->segment(4));
		$tahun       = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->where("id", $unit_id);
		$unit_kerja = $this->db->get()->row();
		Template::set('unit_kerja', $unit_kerja);

		$this->db->select("a.*, b.nama as bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang b","a.pelaksana_bidang_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pelaksana_id", $unit_id);
		$this->db->where("a.tahun", $tahun);
		$this->db->where("a.tipe_id !=", 0);
		$this->db->where("a.kode_pengajuan", 0);
		$this->db->where("a.status", 0);
		$this->db->where("a.revisi", 0);
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		$this->db->select("a.*, b.nama as unit_kerja", false);
		$this->db->from("z_audit_internal_plan_submission a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.unit_id = b.id");
		$this->db->where("a.deleted", 0);
		if ($unit_id != '')
		{
			$this->db->where("a.unit_id", $unit_id);
		}
		if ($tahun != 'ALL')
		{
			$this->db->where("a.tahun", $tahun);
		}
		$this->db->order_by("a.tanggal");
		$result_pengajuan = $this->db->get()->result();
		Template::set('result_pengajuan', $result_pengajuan);

		if ($unit_id == 1)
		{
			$label = 'PKPP';
		}
		else
		{
			$label = 'PKPT';
		}

		if ($this->input->post('submit'))
		{
			$this->save_perencanaan_pengajuan();
		}

		$pengkodean       = 'TP-'.$label;
		$nopengajuan      = $this->audit_internal_plan_submission_model->ambilnomor($pengkodean);
		$no_pengajuan     = $nopengajuan;
		$update_pengajuan = $no_pengajuan + 1;
		$kode_pengajuan   = $pengkodean.'-'.$no_pengajuan;
		// $this->audit_internal_plan_model->updatenomor($pengkodean, $update_pengajuan);

		Template::set('tahun', $tahun);
		Template::set('unit_id', $unit_id);
		Template::set('label', $label);
		Template::set('kode_pengajuan', $kode_pengajuan);
		Template::set('toolbar_title', 'Pengajuan Usulan Perencanaan '.$label);
		Template::render('wide_simwas');
	}

	public function save_perencanaan_pengajuan()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$kode 		   = $this->input->post('kode');
		$label 		   = $this->input->post('label');
		$unit_id 	   = $this->input->post('unit_id');
		$tahun 		   = $this->input->post('tahun');
		$tanggal       = $this->input->post('tanggal');
		$keterangan    = $this->input->post('keterangan');
		$internal_id   = $this->input->post('internal_id');
		$status   	   = $this->input->post('status');
		$jumlah_usulan = COUNT($internal_id);

		$pengkodean       = 'TP-'.$label;
		$nopengajuan      = $this->audit_internal_plan_submission_model->ambilnomor($pengkodean);
		$no_pengajuan     = $nopengajuan;
		$update_pengajuan = $no_pengajuan + 1;
		$kode_pengajuan   = $pengkodean.'-'.$no_pengajuan;
		$this->audit_internal_plan_model->updatenomor($pengkodean, $update_pengajuan);

		$data = array(
			"kode"	     	   => $kode_pengajuan,
			"tanggal"	 	   => $tanggal,
			"keterangan"  	   => $keterangan,
			"unit_id"  	       => $unit_id,
			"tahun"  	       => $tahun,
			"created_by" 	   => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on" 	   => date('Y-m-d H:i:s', time()),
		);

		$hasil = $this->audit_internal_plan_submission_model->insert($data);
		if($hasil)
		{
			if ($jumlah_usulan > 0)
			{
				for ($i=0; $i < $jumlah_usulan; $i++)
				{
					if ($status[$i] == '1')
					{
						$data_internal = array(
							"kode_pengajuan"    => $kode_pengajuan,
							"status"        	=> $status[$i],
							"propose_by"        => $this->auth->user_id(),
							"modified_by"       => $this->auth->user_id(),
							"modified_username" => $this->auth->user_name(),
							"modified_on"       => date('Y-m-d H:i:s', time()),
						);
						$this->db->where("id", $internal_id[$i]);
						$hasil = $this->db->update("z_audit_internal_plan", $data_internal);
					}
				}
			}

			Template::set_message('Berhasil Mengajukan Rencana Usulan '.$label, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($unit_id).'/'.base64_encode($tahun));
		}
		else
		{
			Template::set_message('Gagal Mengajukan Rencana Usulan '.$label, 'error');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($unit_id).'/'.base64_encode($tahun));
		}
	}

	public function perencanaan_manage()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_submission");
		$this->db->where("kode", $kode_pengajuan);
		$this->db->where("deleted", 0);
		$submission = $this->db->get()->row();
		Template::set('submission', $submission);

		$this->db->select("a.*, b.nama as bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang b","a.pelaksana_bidang_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		$this->db->where("a.tipe_id !=", 0);
		$this->db->where("a.revisi", 0);
		$result = $this->db->get()->result();
		Template::set('result', $result);

		if ($submission->unit_id == 1)
		{
			$label = 'PKPP';
		}
		else
		{
			$label = 'PKPT';
		}

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->where("id", $submission->unit_id);
		$unit_kerja = $this->db->get()->row();
		Template::set('unit_kerja', $unit_kerja);

		Template::set('unit_id', $submission->unit_id);
		Template::set('tahun', $submission->tahun);
		Template::set('label', $label);
		Template::set('kode_pengajuan', $kode_pengajuan);
		Template::set('toolbar_title', 'Manage Usulan Perencanaan '.$label);
		Template::render('wide_simwas');
	}

	public function perencanaan_revisi()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$unit_id     = base64_decode($this->uri->segment(4));
		$tahun       = base64_decode($this->uri->segment(5));
		$internal_id = base64_decode($this->uri->segment(6));

		if ($this->input->post('submit'))
		{
			$this->save_perencanaan_revisi();
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$detail_auditor = $this->db->get()->result();
		Template::set('detail_auditor', $detail_auditor);

		if ($detail)
		{
			$tahun 			    = $detail->tahun;
			$unit_id		    = $detail->pelaksana_id;
			$pelaksana_bidang_id= $detail->pelaksana_bidang_id;

			$start_date 		= $detail->start_date;
			$end_date   		= $detail->end_date;
			$start_date_laporan = $detail->start_date_laporan;
			$end_date_laporan   = $detail->end_date_laporan;
		}
		else
		{
			$tahun 			    = $tahun;
			$unit_id		    = $unit_id;
			$pelaksana_bidang_id= '';
			$start_date 		= date('Y-m-d');
			$end_date   		= date('Y-m-d');
			$start_date_laporan = date('Y-m-d');
			$end_date_laporan   = date('Y-m-d');
		}

		if ($unit_id == 1)
		{
			$toolbar_title = 'Revisi Perencanaan PKPP ('.$detail->kode.')';
		}
		else
		{
			$toolbar_title = 'Revisi Perencanaan PKPT ('.$detail->kode.')';
		}

		$list_unit_kerja[''] = 'Pilih Penanggung Jawab';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_unit_bidang[''] = 'Pilih Unit Bidang';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_bidang[$row->id] = $row->nama; }
		Template::set('list_unit_bidang', $list_unit_bidang);

		$list_tipe[''] = 'Pilih Jenis Pengawasan';
		if ($detail->kategori == 'PKPP')
		{
			$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 AND id = 5 ORDER BY nama")->result();
		}
		else
		{
			$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		}
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_peserta[''] = 'Pilih Peserta';
		$query_peserta = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_peserta as $row) { $list_peserta[$row->id] = $row->nama; }
		Template::set('list_peserta', $list_peserta);

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) { $list_posisi[$row->id] = $row->posisi_name; }
		Template::set('list_posisi', $list_posisi);

		Template::set('tahun', $tahun);
		Template::set('unit_id', $unit_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('internal_id', $internal_id);
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		Template::set('start_date_laporan', $start_date_laporan);
		Template::set('end_date_laporan', $end_date_laporan);
		Template::set('toolbar_title', $toolbar_title);
		Template::render();
	}

	public function save_perencanaan_revisi()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$kode_pengawasan    = $this->input->post('kode_pengawasan');
		$internal_id        = $this->input->post('internal_id');
		$tahun        		= $this->input->post('tahun');
		$pelaksana_id 		= $this->input->post('pelaksana_id');
		$pelaksana_bidang_id= $this->input->post('pelaksana_bidang_id');
		$kategori			= $this->input->post('kategori');
		$tipe_id  			= $this->input->post('tipe_id');
		$indikator_pk  		= $this->input->post('indikator_pk');
		$risiko_kejadian    = $this->input->post('risiko_kejadian');
		$risiko_penyebab    = $this->input->post('risiko_penyebab');
		$risiko_penanganan  = $this->input->post('risiko_penanganan');
		// $risiko  			= $this->input->post('risiko');
		$rincian_output  	= $this->input->post('rincian_output');
		$indikator_ro  		= $this->input->post('indikator_ro');
		$detail_ro  		= $this->input->post('detail_ro');
		$sub_detail_ro  	= $this->input->post('sub_detail_ro');
		$rincian_tahapan    = $this->input->post('rincian_tahapan');
		$tujuan 		    = $this->input->post('tujuan');
		$anggaran_nominal   = $this->input->post('anggaran_nominal');
		$start_date   		= $this->input->post('start_date');
		$end_date     		= $this->input->post('end_date');
		$start_date_laporan = $this->input->post('start_date_laporan');
		$end_date_laporan   = $this->input->post('end_date_laporan');

		$auditor_id   		= $this->input->post('auditor_id');
		$posisi_id   		= $this->input->post('posisi_id');
		$internal_auditor_id= $this->input->post('internal_auditor_id');
		$jumlah_auditor   	= COUNT($auditor_id);

		$data_revisi['revisi']            = 1;
		$data_revisi['modified_by']       = $this->auth->user_id();
		$data_revisi['modified_username'] = $this->auth->user_name();
		$data_revisi['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $internal_id);
		$hasil_revisi = $this->db->update("z_audit_internal_plan", $data_revisi);
		if ($hasil_revisi)
		{
			$data = array(
				"kode"	   		     => $kode_pengawasan,
				"tahun"	   		     => $tahun,
				"pelaksana_id"	   	 => $pelaksana_id,
				"pelaksana_bidang_id"=> $pelaksana_bidang_id,
				"kategori"			 => $kategori,
				"tipe_id"	   		 => $tipe_id,
				"indikator_pk"	     => $indikator_pk,
				"risiko_kejadian"    => $risiko_kejadian,
				"risiko_penyebab"    => $risiko_penyebab,
				"risiko_penanganan"  => $risiko_penanganan,
				// "risiko"             => $risiko,
				"rincian_output"     => $rincian_output,
				"indikator_ro"       => $indikator_ro,
				"detail_ro"          => $detail_ro,
				"sub_detail_ro"      => $sub_detail_ro,
				"rincian_tahapan"    => $rincian_tahapan,
				"tujuan"        	 => $tujuan,
				"anggaran_nominal"   => $anggaran_nominal,
				"start_date"         => $start_date,
				"end_date"        	 => $end_date,
				"start_date_laporan" => $start_date_laporan,
				"end_date_laporan"   => $end_date_laporan,
			);

			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_plan_model->insert($data);
			if($hasil)
			{
				if ($jumlah_auditor > 0)
				{
					for ($i=0; $i < $jumlah_auditor; $i++)
					{
						$data_auditor[] = array(
							"internal_id"      => $hasil,
							"auditor_id"	   => $auditor_id[$i],
							"posisi_id"        => $posisi_id[$i],
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_plan_auditor_model->insert_batch($data_auditor);
				}

				Template::set_message('Berhasil Merevisi Rencana Usulan '.$kategori, 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($pelaksana_id).'/'.base64_encode($tahun));
			}
			else
			{
				Template::set_message('Gagal Merevisi Rencana Usulan '.$kategori, 'error');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($pelaksana_id).'/'.base64_encode($tahun));
			}
		}
		else
		{
			Template::set_message('Gagal Merevisi Rencana Usulan '.$kategori, 'error');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($pelaksana_id).'/'.base64_encode($tahun));
		}
	}

	public function perencanaan_realisasi()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');

		if ($this->input->post('cari'))
		{
			$pelaksana 		    = $this->input->post('pelaksana');
			$pelaksana_bidang = $this->input->post('pelaksana_bidang');
			$tahun     		    = $this->input->post('tahun');
			$status           = $this->input->post('status');
			$tanggal_awal     = $this->input->post('tanggal_awal');
			$tanggal_akhir    = $this->input->post('tanggal_akhir');
		}
		else
		{
			$pelaksana 		    = 'ALL';
			$pelaksana_bidang = 'ALL';
			$tahun 	   		    = date('Y');
			$status 	        = 'ALL';
			$tanggal_awal     = date('Y-m-01');
			$tanggal_akhir    = date('Y-m-t');
		}

		$pelaksana_id = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());

		$this->db->select("a.*, b.nama as unit_kerja, c.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		if ($status != 'ALL')
		{
			if ($status == 1)
			{
				$this->db->join("z_audit_internal x","a.kode = x.kode AND x.deleted = 0");
			}
		}
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.status", 2);
		$this->db->where("a.tipe_id !=", 0);
		$this->db->where("a.revisi", 0);
		if ($status != 'ALL')
		{
			$this->db->where("a.realisasi", $status);
		}
		if ($pelaksana_bidang != 'ALL')
		{
			$this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang);
		}
		if ($tahun != 'ALL')
		{
			$this->db->where("a.tahun", $tahun);
		}
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			if ($pelaksana != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$pelaksana);
			}
		}
		else
		{
			if ($pelaksana_id != '')
			{
				if ($pelaksana != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana);
				}
				else
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
			}
			else
			{
				if ($pelaksana != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana);
				}
			}
		}
		if ($status != 'ALL')
		{
			if ($status == 1)
			{
				$this->db->where("x.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
				$this->db->group_by("a.id");
			}
		}
		$this->db->order_by("a.start_date");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		}
		else
		{
			if ($pelaksana_id != '')
			{
				$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$pelaksana_id' ORDER BY nama")->result();
			}
			else
			{
				$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
			}
		}
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_pelaksana_bidang['ALL'] = 'Pilih Semua';
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			$query_pelaksana_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		}
		else
		{
			if ($pelaksana_id != '')
			{
				$query_pelaksana_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND inspektorat_id = '$pelaksana_id' ORDER BY nama")->result();
			}
			else
			{
				$query_pelaksana_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
			}
		}
		foreach ($query_pelaksana_bidang as $row) { $list_pelaksana_bidang[$row->id] = $row->nama; }
		Template::set('list_pelaksana_bidang', $list_pelaksana_bidang);

		$list_status = array(
			'ALL' => 'Pilih Semua',
			'1'   => 'Sudah Terealisasi',
			'0'   => 'Belum Terealisasi',
		);
		Template::set('list_status', $list_status);

		Template::set('tahun', $tahun);
		Template::set('pelaksana', $pelaksana);
		Template::set('pelaksana_bidang', $pelaksana_bidang);
		Template::set('status', $status);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title', 'Realisasi Usulan Perencanaan '.$label);
		Template::render('wide_simwas');
	}

	public function perencanaan_pelaksanaan()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$unit_id     = base64_decode($this->uri->segment(4));
		$tahun       = base64_decode($this->uri->segment(5));
		$internal_id = base64_decode($this->uri->segment(6));

		if ($this->input->post('submit'))
		{
			$this->save_perencanaan_pelaksanaan();
		}

		$this->db->select("a.*, b.nama as unit_kerja, c.nama as tipe_pengawasan, d.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta", false);
		$this->db->from("z_audit_internal_plan_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", "INTERNAL");
		$this->db->where("a.internal_id", $internal_id);
		$detail_auditor_internal = $this->db->get()->result();
		Template::set('detail_auditor_internal', $detail_auditor_internal);

		$this->db->select("a.*, b.posisi_name as posisi_peserta", false);
		$this->db->from("z_audit_internal_plan_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", "EKSTERNAL");
		$this->db->where("a.internal_id", $internal_id);
		$detail_auditor_eksternal = $this->db->get()->result();
		Template::set('detail_auditor_eksternal', $detail_auditor_eksternal);

		if ($detail)
		{
			$tahun 			    = $detail->tahun;
			$unit_id		    = $detail->pelaksana_id;
			$start_date 		= $detail->start_date;
			$end_date   		= $detail->end_date;
			$start_date_laporan = $detail->start_date_laporan;
			$end_date_laporan   = $detail->end_date_laporan;
		}
		else
		{
			$tahun 			    = $tahun;
			$unit_id		    = $unit_id;
			$start_date 		= date('Y-m-d');
			$end_date   		= date('Y-m-d');
			$start_date_laporan = date('Y-m-d');
			$end_date_laporan   = date('Y-m-d');
		}

		if ($unit_id == 1)
		{
			$toolbar_title = 'Realisasi PKPP ('.$detail->kode.')';
		}
		else
		{
			$toolbar_title = 'Realisasi PKPT ('.$detail->kode.')';
		}

		$list_unit_kerja[''] = 'Pilih Penanggung Jawab';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_tipe[''] = 'Pilih Jenis Penugasan';
		if ($detail->kategori == 'PKPP')
		{
			$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 AND id = 5 ORDER BY nama")->result();
		}
		else
		{
			$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		}
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_sub_tipe[''] = 'Pilih Sub Jenis Penugasan';
		$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$detail->tipe_id' ORDER BY nama")->result();
		foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
		Template::set('list_sub_tipe', $list_sub_tipe);

		$list_peserta[''] = 'Pilih Peserta';
		$query_peserta = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_peserta as $row) { $list_peserta[$row->id] = $row->nama; }
		Template::set('list_peserta', $list_peserta);

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) { $list_posisi[$row->id] = $row->posisi_name; }
		Template::set('list_posisi', $list_posisi);

		$list_auditee_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi_satker = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi_satker as $row) { $list_auditee_provinsi[$row->id] = $row->nama; }
		Template::set('list_auditee_provinsi', $list_auditee_provinsi);

		$list_tujuan[''] = 'Pilih Tujuan / Lokasi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_satker_tujuan WHERE deleted = 0 AND provinsi_id = '$detail->tujuan_provinsi_id'")->result();
		foreach ($query_tujuan as $row) { $list_tujuan[$row->id] = $row->kode_tujuan; }
		Template::set('list_tujuan', $list_tujuan);

		Template::set('tahun', $tahun);
		Template::set('unit_id', $unit_id);
		Template::set('internal_id', $internal_id);
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		Template::set('start_date_laporan', $start_date_laporan);
		Template::set('end_date_laporan', $end_date_laporan);
		Template::set('toolbar_title', $toolbar_title);
		Template::render();
	}

	public function save_perencanaan_pelaksanaan()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$tahun        	= $this->input->post('tahun');
		$tipe_id  		= $this->input->post('tipe_id');
		$sub_tipe_id  	= $this->input->post('sub_tipe_id');
		$tujuan_id  	= $this->input->post('tujuan_id');
		$periode  		= $this->input->post('periode');
		$start_date   	= $this->input->post('start_date');
		$end_date     	= $this->input->post('end_date');
		$menimbang  	= $this->input->post('menimbang');
		$dasar  		= $this->input->post('dasar');
		$tugas  		= $this->input->post('tugas');
		$jenis_anggaran = $this->input->post('jenis_anggaran');
		$biaya  		= $this->input->post('biaya');
		$periode  		= $this->input->post('periode');

		$kode_pengawasan    = $this->input->post('kode_pengawasan');
		$internal_id        = $this->input->post('internal_id');
		$pelaksana_id 		= $this->input->post('pelaksana_id');
		$kategori_usulan	= $this->input->post('kategori_usulan');

		$kategori			= $this->input->post('kategori');
		$auditor_id   		= $this->input->post('auditor_id');
		$posisi_id   		= $this->input->post('posisi_id');

		$eksternal_kategori	 = $this->input->post('eksternal_kategori');
		$eksternal_nama   	 = $this->input->post('eksternal_nama');
		$eksternal_nip   	 = $this->input->post('eksternal_nip');
		$eksternal_jabatan   = $this->input->post('eksternal_jabatan');
		$eksternal_instansi  = $this->input->post('eksternal_instansi');
		$eksternal_posisi_id = $this->input->post('eksternal_posisi_id');

		$jumlah_auditor_internal  = COUNT($auditor_id);
		$jumlah_auditor_eksternal = COUNT($eksternal_nama);

		if ($pelaksana_id == 1)
		{
			$format_st 		 = 1;
		}
		else
		{
			$format_st 		 = 2;
		}

		if ($pelaksana_id == 1)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026';
		}
		else if ($pelaksana_id == 3)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026';
		}
		else if ($pelaksana_id == 4)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026';
		}
		else if ($pelaksana_id == 5)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026';
		}
		else if ($pelaksana_id == 6)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026';
		}
		else
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026';
		}

		$data_revisi['realisasi']         = 1;
		$data_revisi['modified_by']       = $this->auth->user_id();
		$data_revisi['modified_username'] = $this->auth->user_name();
		$data_revisi['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $internal_id);
		$hasil_realisasi = $this->db->update("z_audit_internal_plan", $data_revisi);
		if ($hasil_realisasi)
		{
			$data = array(
				"internal_plan_id" => $internal_id,
				"kode"	   		   => $kode_pengawasan,
				"kategori"	   	   => $kategori_usulan,
				"tipe_id"	   	   => $tipe_id,
				"sub_tipe_id"	   => $sub_tipe_id,
				"pelaksana_id"	   => $pelaksana_id,
				"tahun"	   		   => $tahun,
				"start_date"       => $start_date,
				"end_date"         => $end_date,
				"dasar"        	   => $dasar,
				"menimbang"        => $menimbang,
				"tugas"        	   => $tugas,
				"periode"          => $periode,
				"biaya"        	   => $biaya,
				"tujuan_id"        => $tujuan_id,
				"jenis_anggaran"   => $jenis_anggaran,
				"format_st"   	   => $format_st,
				"kop_st"   	   	   => $kop_st,
			);

			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_model->insert($data);
			if ($hasil)
			{
				if ($jumlah_auditor_internal > 0)
				{
					for ($i=0; $i < $jumlah_auditor_internal; $i++)
					{
						$data_auditor_internal[] = array(
							"internal_id"      => $hasil,
							"auditor_id"	   => $auditor_id[$i],
							"posisi_id"        => $posisi_id[$i],
							"kategori"         => $kategori[$i],
							"start_date"   	   => $start_date,
							"end_date"         => $end_date,
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_auditor_model->insert_batch($data_auditor_internal);
				}
				if ($jumlah_auditor_eksternal > 0)
				{
					for ($a=0; $a < $jumlah_auditor_eksternal; $a++)
					{
						$data_auditor_eksternal[] = array(
							"internal_id"        => $hasil,
							"posisi_id"          => $eksternal_posisi_id[$a],
							"eksternal_nama"	 => $eksternal_nama[$a],
							"eksternal_nip"		 => $eksternal_nip[$a],
							"kategori" 			 => $eksternal_kategori[$a],
							"start_date"   	     => $start_date,
							"end_date"           => $end_date,
							"eksternal_jabatan"  => $eksternal_jabatan[$a],
							"eksternal_instansi" => $eksternal_instansi[$a],
							"created_by"         => $this->auth->user_id(),
							"created_username"   => $this->auth->user_name(),
							"created_on"         => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_auditor_model->insert_batch($data_auditor_eksternal);
				}

				Template::set_message('Berhasil Merealisasikan Rencana Usulan '.$kategori_usulan, 'success');
				Template::redirect($this->module_path.'/manajemen/pelaksanaan_surat_tugas/'.base64_encode($hasil));
			}
			else
			{
				Template::set_message('Gagal Merealisasikan Rencana Usulan '.$kategori_usulan, 'error');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_realisasi');
			}
		}
		else
		{
			Template::set_message('Gagal Merealisasikan Rencana Usulan '.$kategori_usulan, 'error');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan_realisasi');
		}
	}

	public function perencanaan_duplicate()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$unit_id     = base64_decode($this->uri->segment(4));
		$tahun       = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->where("id", $unit_id);
		$unit_kerja = $this->db->get()->row();
		Template::set('unit_kerja', $unit_kerja);

		$this->db->select("a.*, b.nama as bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang b","a.pelaksana_bidang_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pelaksana_id", $unit_id);
		$this->db->where("a.tahun", $tahun);
		$this->db->where("a.revisi", 0);
		$result = $this->db->get()->result();
		Template::set('result', $result);

		if ($unit_id == 1)
		{
			$label = 'PKPP';
		}
		else
		{
			$label = 'PKPT';
		}

		if ($this->input->post('submit'))
		{
			$this->save_perencanaan_duplicate();
		}

		Template::set('tahun', $tahun);
		Template::set('unit_id', $unit_id);
		Template::set('label', $label);
		Template::set('kode_pengajuan', $kode_pengajuan);
		Template::set('toolbar_title', 'Duplicate Usulan Perencanaan '.$label);
		Template::render();
	}

	public function save_perencanaan_duplicate()
	{
		$this->auth->restrict('Audit.Transaksi.Perencanaan');
		$unit_id 	   = $this->input->post('unit_id');
		$kategori 	   = $this->input->post('kategori');
		$tahun 		   = $this->input->post('tahun');
		$internal_id   = $this->input->post('internal_id');
		$status   	   = $this->input->post('status');
		$jumlah_usulan = COUNT($internal_id);

		if ($jumlah_usulan > 0)
		{
			for ($i=0; $i < $jumlah_usulan; $i++)
			{
				if ($status[$i] == '1')
				{
					$this->db->select("*", false);
					$this->db->from("z_audit_internal_plan");
					$this->db->where("id", $internal_id[$i]);
					$cek = $this->db->get()->row();
					if ($cek)
					{
						$data = array(
							"tahun"               => $tahun,
							"pelaksana_id"        => $cek->pelaksana_id,
							"pelaksana_bidang_id" => $cek->pelaksana_bidang_id,
							"kategori"            => $cek->kategori,
							"tipe_id"             => $cek->tipe_id,
							"indikator_pk"        => $cek->indikator_pk,
							"risiko_kejadian"     => $cek->risiko_kejadian,
							"risiko_penyebab"     => $cek->risiko_penyebab,
							"risiko_penanganan"   => $cek->risiko_penanganan,
							"rincian_output"      => $cek->rincian_output,
							"indikator_ro"        => $cek->indikator_ro,
							"detail_ro"           => $cek->detail_ro,
							"sub_detail_ro"       => $cek->sub_detail_ro,
							"rincian_tahapan"     => $cek->rincian_tahapan,
							"tujuan"              => $cek->tujuan,
							"anggaran_nominal"    => $cek->anggaran_nominal,
							"start_date"          => $cek->start_date,
							"end_date"            => $cek->end_date,
							"start_date_laporan"  => $cek->start_date_laporan,
							"end_date_laporan"    => $cek->end_date_laporan,
							"created_by"          => $this->auth->user_id(),
							"created_username"    => $this->auth->user_name(),
							"created_on"          => date('Y-m-d H:i:s', time()),
						);

						$pengkodean        = $cek->kategori;
						$nopengawasan      = $this->audit_internal_plan_model->ambilnomor($pengkodean);
						$no_pengawasan     = $nopengawasan;
						$update_pengawasan = $no_pengawasan + 1;
						$kode_pengawasan   = $pengkodean.'-'.$no_pengawasan;
						$this->audit_internal_plan_model->updatenomor($pengkodean, $update_pengawasan);

						$data['kode'] = $kode_pengawasan;
						$hasil = $this->audit_internal_plan_model->insert($data);
						if ($hasil)
						{
							$this->db->select("*", false);
							$this->db->from("z_audit_internal_plan_auditor");
							$this->db->where("deleted", 0);
							$this->db->where("internal_id", $internal_id[$i]);
							$pelaksana = $this->db->get()->result();
							if ($pelaksana)
							{
								foreach ($pelaksana as $row)
								{
									$data_pelaksana = array(
										"internal_id"      => $hasil,
										"auditor_id"	   => $row->auditor_id,
										"posisi_id"        => $row->posisi_id,
										"created_by"       => $this->auth->user_id(),
										"created_username" => $this->auth->user_name(),
										"created_on"       => date('Y-m-d H:i:s', time()),
									);
									$this->audit_internal_plan_auditor_model->insert($data_pelaksana);
								}
							}
						}
					}
				}
			}
		}

		if ($hasil)
		{
			Template::set_message('Berhasil Menduplikasi Rencana Usulan '.$kategori, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($unit_id).'/'.base64_encode($tahun));
		}
		else
		{
			Template::set_message('Gagal Menduplikasi Rencana Usulan '.$kategori, 'error');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan_detail/'.base64_encode($unit_id).'/'.base64_encode($tahun));
		}
	}
}
