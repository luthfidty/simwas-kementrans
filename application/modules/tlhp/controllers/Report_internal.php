<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Report_internal extends Cms_Controller {

	var $module_path = '/tlhp';
	var $controller_path = '/report_internal';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit_internal_tlhp_model', null, true);
		$this->load->model('audit_internal_tlhp_capaian_kinerja_model', null, true);
		$this->load->model('audit_internal_tlhp_capaian_1persen_model', null, true);
	}

  public function internal_capaian_kinerja()
	{
		$this->auth->restrict('Tlhp.Report_internal.Internal_capaian_kinerja');
		if ($this->input->post('cari'))
		{
			$tahun         = $this->input->post('tahun');
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$eselon_id     = $this->input->post('eselon_id');
		}
		else
		{
			$tahun         = date('Y');
			$tanggal_awal  = date('Y-01-01');
			$tanggal_akhir = date('Y-12-t');
			$eselon_id     = 'ALL';
		}

		if ($this->session->userdata('role_id') == 11)
		{
			$eselon_id = $this->audit_internal_tlhp_model->cek_auditee($this->auth->user_id());
			$this->db->select("e.*", false);
			$this->db->from("z_audit_internal_tlhp a");
			$this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
			$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","a.id = c.internal_tlhp_id AND c.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("d.esselon_id", $eselon_id);
			$this->db->order_by("e.kode", "ASC");
			$this->db->group_by("e.id");
			$query_unit_kerja = $this->db->get()->result();
      foreach ($query_unit_kerja as $row) { if ($row->kode != '') { $list_unit_kerja[$row->id] = $row->kode; } }
			Template::set('list_unit_kerja', $list_unit_kerja);

			$this->db->select("a.*", false);
			$this->db->from("z_audit_internal_tlhp a");
      $this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
      $this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","a.id = c.internal_tlhp_id AND c.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("d.esselon_id", $eselon_id);
			$this->db->order_by("a.tahun_audit", "DESC");
			$this->db->group_by("a.id");
			$query_lhp = $this->db->get()->result();
			foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
			Template::set('list_lhp', $list_lhp);
		}
		else
		{
			$this->db->select("e.*", false);
			$this->db->from("z_audit_internal_tlhp a");
      $this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
      $this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","a.id = c.internal_tlhp_id AND c.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->order_by("e.kode", "ASC");
			$this->db->group_by("e.id");
			$query_unit_kerja = $this->db->get()->result();
			$list_unit_kerja['ALL'] = 'Pilih Semua';
			foreach ($query_unit_kerja as $row) { if ($row->kode != '') { $list_unit_kerja[$row->id] = $row->kode; } }
			Template::set('list_unit_kerja', $list_unit_kerja);

			$query_lhp = $this->db->query("SELECT * FROM z_audit_internal_tlhp WHERE deleted = 0 ORDER BY tahun_audit")->result();
			foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
			Template::set('list_lhp', $list_lhp);
		}

		$this->db->select("e.*", false);
		$this->db->from("z_audit_internal_tlhp a");
    $this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
    $this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","a.id = c.internal_tlhp_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($eselon_id != 'ALL')
		{
			if ($eselon_id == '')
			{
				$this->db->where("c.eselon_id", '0');
			}
			else
			{
				$this->db->where("e.id", $eselon_id);
			}
		}
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$unit_kerja = $this->db->get()->result();
		Template::set('unit_kerja', $unit_kerja);

		Template::set('tahun', $tahun);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('eselon_id', $eselon_id);
		Template::set('toolbar_title','Rekap Laporan Capaian Kinerja');
		Template::render();
	}

  public function internal_capaian_kinerja_detail()
	{
		$this->auth->restrict('Tlhp.Report_internal.Internal_capaian_kinerja');
		$kategori           = base64_decode($this->uri->segment(4));
		$tahun              = base64_decode($this->uri->segment(5));
		$val_eselon_id      = base64_decode($this->uri->segment(6));
		$tanggal_awal       = base64_decode($this->uri->segment(7));
		$tanggal_akhir      = base64_decode($this->uri->segment(8));

		if ($kategori == 'sebelum')
		{
			$result = $this->audit_internal_tlhp_model->get_rekomendasi_jumlah_satker_sebelum_result($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
			Template::set_view('report_internal/detail/internal_capaian_kinerja_sesudah');
		}
		else if ($kategori == 'sesudah')
		{
			$result = $this->audit_internal_tlhp_model->get_rekomendasi_jumlah_satker_sesudah_result($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
      Template::set_view('report_internal/detail/internal_capaian_kinerja_sesudah');
		}
		else if ($kategori == 'sesudah2')
		{
			$result = $this->audit_internal_tlhp_model->get_rekomendasi_jumlah_satker_sesudah2_result($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
			Template::set_view('report_internal/detail/internal_capaian_kinerja_sesudah');
		}
		Template::set('result', $result);
		Template::set('toolbar_title','Rincian Laporan Capaian Kinerja');
		Template::render();
	}

  public function internal_capaian_kinerja_parameter()
	{
		$this->auth->restrict('Tlhp.Report_internal.Internal_capaian_kinerja');

		$this->db->select("a.*, b.kode as unit_kerja", false);
		$this->db->from("z_audit_internal_tlhp_capaian_kinerja a");
		$this->db->join("z_manajemen_auditee b","a.eselon_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tahun", "ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("e.*", false);
		$this->db->from("z_audit_internal_tlhp a");
    $this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
    $this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","a.id = c.internal_tlhp_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$unit_kerja = $this->db->get()->result();
		Template::set('unit_kerja', $unit_kerja);

		if ($this->input->post('simpan_parameter'))
		{
			$capaian_id            = $this->input->post('capaian_id');
			$tahun_capaian         = $this->input->post('tahun_capaian');
			$eselon_id             = $this->input->post('eselon_id');
			$belum_sesuai_jumlah   = $this->input->post('belum_sesuai_jumlah');
			$belum_sesuai_nilai    = $this->input->post('belum_sesuai_nilai');
			$belum_tl_jumlah       = $this->input->post('belum_tl_jumlah');
			$belum_tl_nilai        = $this->input->post('belum_tl_nilai');
			$persentase_target     = $this->input->post('persentase_target');
			$persentase_target2    = $this->input->post('persentase_target2');

			$jumlah = COUNT($eselon_id);
			if ($jumlah > 0)
			{
				for ($i=0; $i < $jumlah; $i++)
				{
					if ($eselon_id[$i] == '')
					{
						$eselon_id_val = 0;
					}
					else
					{
						$eselon_id_val = $eselon_id[$i];
					}

					$data = array(
						"tahun"                 => $tahun_capaian,
						"eselon_id"             => $eselon_id_val,
						"belum_sesuai_jumlah"   => (float)str_replace('.', '', $belum_sesuai_jumlah[$i]),
						"belum_sesuai_nilai"    => (float)str_replace('.', '', $belum_sesuai_nilai[$i]),
						"belum_tl_jumlah"       => (float)str_replace('.', '', $belum_tl_jumlah[$i]),
						"belum_tl_nilai"        => (float)str_replace('.', '', $belum_tl_nilai[$i]),
						"persentase_target"     => (float)str_replace('.', '', $persentase_target[$i]),
						"persentase_target2"    => (float)str_replace('.', '', $persentase_target2[$i]),
					);

					if ($capaian_id[$i] != '')
					{
						$data['modified_by']       = $this->auth->user_id();
						$data['modified_username'] = $this->auth->user_name();
						$data['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $capaian_id[$i]);
						$hasil = $this->db->update("z_audit_internal_tlhp_capaian_kinerja", $data);
					}
					else
					{
						$data['created_by']       = $this->auth->user_id();
						$data['created_username'] = $this->auth->user_name();
						$data['created_on']       = date('Y-m-d H:i:s', time());
						$hasil = $this->audit_internal_tlhp_capaian_kinerja_model->insert($data);
					}
				}
				if ($hasil)
				{
					Template::set_message('Berhasil Menyimpan Parameter Capaian Kinerja', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/internal_capaian_kinerja');
				}
				else
				{
					Template::set_message('Gagal Menyimpan Parameter Capaian Kinerja', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/internal_capaian_kinerja');
				}
			}
			else
			{
				Template::set_message('Gagal Menambahkan Parameter Capaian Kinerja', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/internal_capaian_kinerja');
			}
		}

		Template::set('toolbar_title','Parameter Capaian Kinerja');
		Template::render();
	}

	public function get_capaian_kinerja_parameter()
	{
		$tahun = $this->input->post('tahun');
		$this->db->select('*');
		$this->db->from('z_audit_internal_tlhp_capaian_kinerja');
		$this->db->where('tahun', $tahun);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']    = $data;
		}
		else
		{
			$result['status'] = 'error';
			$result['data']    = null;
		}
		die(json_encode($result));
	}

  public function internal_capaian_1persen()
	{
		$this->auth->restrict('Tlhp.Report_internal.Internal_capaian_1persen');
		if ($this->input->post('cari'))
		{
			$eselon_id = $this->input->post('eselon_id');
			$tahun     = $this->input->post('tahun');
		}
		else
		{
			$eselon_id = 'ALL';
			$tahun     = date('Y');
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp");
		$this->db->where("tahun_audit", $tahun);
		$lhp = $this->db->get()->row();

		$this->db->select("e.*", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","a.id = c.internal_tlhp_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$query_unit_kerja = $this->db->get()->result();
		$list_unit_kerja['ALL'] = 'Pilih Semua';
		foreach ($query_unit_kerja as $row) { if ($row->id != '') { $list_unit_kerja[$row->id] = $row->kode; } }
		Template::set('list_unit_kerja', $list_unit_kerja);

    $list_tahun = array(
    	'' => 'Pilih Tahun',
    	date('Y', strtotime('-20 years')) => date('Y', strtotime('-20 years')),
    	date('Y', strtotime('-19 years')) => date('Y', strtotime('-19 years')),
    	date('Y', strtotime('-18 years')) => date('Y', strtotime('-18 years')),
    	date('Y', strtotime('-17 years')) => date('Y', strtotime('-17 years')),
    	date('Y', strtotime('-16 years')) => date('Y', strtotime('-16 years')),
    	date('Y', strtotime('-15 years')) => date('Y', strtotime('-15 years')),
    	date('Y', strtotime('-14 years')) => date('Y', strtotime('-14 years')),
    	date('Y', strtotime('-13 years')) => date('Y', strtotime('-13 years')),
    	date('Y', strtotime('-12 years')) => date('Y', strtotime('-12 years')),
    	date('Y', strtotime('-11 years')) => date('Y', strtotime('-11 years')),
    	date('Y', strtotime('-10 years')) => date('Y', strtotime('-10 years')),
    	date('Y', strtotime('-9 years')) => date('Y', strtotime('-9 years')),
    	date('Y', strtotime('-8 years')) => date('Y', strtotime('-8 years')),
    	date('Y', strtotime('-7 years')) => date('Y', strtotime('-7 years')),
    	date('Y', strtotime('-6 years')) => date('Y', strtotime('-6 years')),
    	date('Y', strtotime('-5 years')) => date('Y', strtotime('-5 years')),
    	date('Y', strtotime('-4 years')) => date('Y', strtotime('-4 years')),
    	date('Y', strtotime('-3 years')) => date('Y', strtotime('-3 years')),
    	date('Y', strtotime('-2 years')) => date('Y', strtotime('-2 years')),
    	date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
    	date('Y') => date('Y'),
    	date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
    );
    Template::set('list_tahun', $list_tahun);

		$this->db->select("e.*", false);
		$this->db->from("z_audit_internal_tlhp a");
    $this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
    $this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","a.id = c.internal_tlhp_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($eselon_id != 'ALL')
		{
			if ($eselon_id == '')
			{
				$this->db->where("c.esselon_id", '0');
			}
			else
			{
				$this->db->where("e.id", $eselon_id);
			}
		}
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$unit_kerja = $this->db->get()->result();
		Template::set('unit_kerja', $unit_kerja);

		Template::set('lhp', $lhp);
    Template::set('eselon_id', $eselon_id);
		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Rekap Laporan Capaian Target 1%');
		Template::render();
	}

  public function internal_capaian_1persen_parameter()
	{
		$this->auth->restrict('Tlhp.Report_internal.Internal_capaian_1persen');

		$this->db->select("a.*, b.kode as unit_kerja", false);
		$this->db->from("z_audit_internal_tlhp_capaian_1persen a");
		$this->db->join("z_manajemen_auditee b","a.eselon_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tahun", "ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("e.*", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","a.id = c.internal_tlhp_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$unit_kerja = $this->db->get()->result();
		Template::set('unit_kerja', $unit_kerja);

		if ($this->input->post('simpan_parameter'))
		{
			$capaian_id            = $this->input->post('capaian_id');
			$tahun_capaian         = $this->input->post('tahun_capaian');
			$eselon_id             = $this->input->post('eselon_id');
			$realisasi_anggaran    = $this->input->post('realisasi_anggaran');

			$jumlah = COUNT($eselon_id);
			if ($jumlah > 0)
			{
				for ($i=0; $i < $jumlah; $i++)
				{
					if ($eselon_id[$i] == '')
					{
						$eselon_id_val = 0;
					}
					else
					{
						$eselon_id_val = $eselon_id[$i];
					}

					$data = array(
						"tahun"                 => $tahun_capaian,
						"eselon_id"             => $eselon_id_val,
						"realisasi_anggaran"    => $realisasi_anggaran[$i] * 1,
					);

					if ($capaian_id[$i] != '')
					{
						$data['modified_by']       = $this->auth->user_id();
						$data['modified_username'] = $this->auth->user_name();
						$data['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $capaian_id[$i]);
						$hasil = $this->db->update("z_audit_internal_tlhp_capaian_1persen", $data);
					}
					else
					{
						$data['created_by']       = $this->auth->user_id();
						$data['created_username'] = $this->auth->user_name();
						$data['created_on']       = date('Y-m-d H:i:s', time());
						$hasil = $this->audit_internal_tlhp_capaian_1persen_model->insert($data);
					}
				}
				if ($hasil)
				{
					Template::set_message('Berhasil Menyimpan Parameter Realisasi Anggaran', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/internal_capaian_1persen');
				}
				else
				{
					Template::set_message('Gagal Menyimpan Parameter Realisasi Anggaran', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/internal_capaian_1persen');
				}
			}
			else
			{
				Template::set_message('Gagal Menambahkan Parameter Realisasi Anggaran', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/internal_capaian_1persen');
			}
		}

		Template::set('toolbar_title','Parameter Realisasi Anggaran');
		Template::render();
	}

	public function get_capaian_1persen_parameter()
	{
		$tahun = $this->input->post('tahun');
		$this->db->select('*');
		$this->db->from('z_audit_internal_tlhp_capaian_1persen');
		$this->db->where('tahun', $tahun);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']    = $data;
		}
		else
		{
			$result['status'] = 'error';
			$result['data']    = null;
		}
		die(json_encode($result));
	}

	public function internal_rekap()
	{
		$this->auth->restrict('Tlhp.Report_internal.Internal_rekap');
		if ($this->input->post('cari'))
		{
			$tahun 		      = $this->input->post('tahun[]');
			$internal_tlhp_id = $this->input->post('internal_tlhp_id[]');
			$inspektorat_id   = $this->input->post('inspektorat_id[]');
			$eselon_id        = $this->input->post('eselon_id[]');
			$satker_id        = $this->input->post('satker_id[]');
		}

		if(count($tahun) > 0)
		{
			$where_tahun = '(';
			for($i=0; $i<count($tahun); $i++)
			{
				if($i == count($tahun)-1)
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] ";
				}
				else
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] OR ";
				}
			}
			$where_tahun .= ')';
		}

		if(count($internal_tlhp_id) > 0)
		{
			$where_internal_tlhp_id = '(';
			for($i=0; $i<count($internal_tlhp_id); $i++)
			{
				if($i == count($internal_tlhp_id)-1)
				{
					$where_internal_tlhp_id .= "a.id = $internal_tlhp_id[$i] ";
				}
				else
				{
					$where_internal_tlhp_id .= "a.id = $internal_tlhp_id[$i] OR ";
				}
			}
			$where_internal_tlhp_id .= ')';
		}

		if(count($inspektorat_id) > 0)
		{
			$where_inspektorat_id = '(';
			for($i=0; $i<count($inspektorat_id); $i++)
			{
				if($i == count($inspektorat_id)-1)
				{
					$where_inspektorat_id .= "e.inspektorat_id = $inspektorat_id[$i] ";
				}
				else
				{
					$where_inspektorat_id .= "e.inspektorat_id = $inspektorat_id[$i] OR ";
				}
			}
			$where_inspektorat_id .= ')';
		}

		if(count($eselon_id) > 0)
		{
			$where_eselon_id = '(';
			for($i=0; $i<count($eselon_id); $i++)
			{
				if($i == count($eselon_id)-1)
				{
					$where_eselon_id .= "f.id = $eselon_id[$i] ";
				}
				else
				{
					$where_eselon_id .= "f.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		if(count($satker_id) > 0)
		{
			$where_satker_id = '(';
			for($i=0; $i<count($satker_id); $i++)
			{
				if($i == count($satker_id)-1)
				{
					$where_satker_id .= "e.id = $satker_id[$i] ";
				}
				else
				{
					$where_satker_id .= "e.id = $satker_id[$i] OR ";
				}
			}
			$where_satker_id .= ')';
		}

		$this->db->select("a.*, f.id as eselon_id, f.kode as eselon_kode", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker d","a.id = d.internal_tlhp_id AND b.id = d.internal_tlhp_temuan_id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e","d.satker_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if (count($tahun) > 0)
		{
			$this->db->where($where_tahun);
		}
		if (count($internal_tlhp_id) > 0)
		{
			$this->db->where($where_internal_tlhp_id);
		}
		if (count($inspektorat_id) > 0)
		{
			$this->db->where($where_inspektorat_id);
		}
		if (count($eselon_id) > 0)
		{
			$this->db->where($where_eselon_id);
		}
		if (count($satker_id) > 0)
		{
			$this->db->where($where_satker_id);
		}
		$this->db->order_by("f.kode", "ASC");
		$this->db->order_by("a.judul", "ASC");
		$this->db->order_by("a.tahun_audit", "ASC");
		$this->db->group_by("a.id");
		$this->db->group_by("f.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$query_lhp = $this->db->query("SELECT * FROM z_audit_internal_tlhp WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->nomor.' - '.$row->judul; }
		Template::set('list_lhp', $list_lhp);

		$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id IN('3','4','5','6') ORDER BY nama")->result();
		foreach ($query_inspektorat as $row) {
			$list_inspektorat[$row->id] = $row->nama;
		}
		Template::set('list_inspektorat', $list_inspektorat);

		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode ASC")->result();
		foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->kode; }
		Template::set('list_eselon', $list_eselon);

		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon != 'Eselon 1' ORDER BY kode ASC")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('tahun', $tahun);
		Template::set('internal_tlhp_id', $internal_tlhp_id);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title','Rekap Laporan Internal');
		Template::render('wide_simwas');
	}

	public function internal_rekap_excel()
	{
		$this->auth->restrict('Tlhp.Report_internal.Internal_rekap');
		$tahun 		      = $this->input->post('tahun[]');
		$internal_tlhp_id = $this->input->post('internal_tlhp_id[]');
		$inspektorat_id   = $this->input->post('inspektorat_id[]');
		$eselon_id        = $this->input->post('eselon_id[]');
		$satker_id        = $this->input->post('satker_id[]');

		if(count($tahun) > 0)
		{
			$where_tahun = '(';
			for($i=0; $i<count($tahun); $i++)
			{
				if($i == count($tahun)-1)
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] ";
				}
				else
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] OR ";
				}
			}
			$where_tahun .= ')';
		}

		if(count($internal_tlhp_id) > 0)
		{
			$where_internal_tlhp_id = '(';
			for($i=0; $i<count($internal_tlhp_id); $i++)
			{
				if($i == count($internal_tlhp_id)-1)
				{
					$where_internal_tlhp_id .= "a.id = $internal_tlhp_id[$i] ";
				}
				else
				{
					$where_internal_tlhp_id .= "a.id = $internal_tlhp_id[$i] OR ";
				}
			}
			$where_internal_tlhp_id .= ')';
		}

		if(count($inspektorat_id) > 0)
		{
			$where_inspektorat_id = '(';
			for($i=0; $i<count($inspektorat_id); $i++)
			{
				if($i == count($inspektorat_id)-1)
				{
					$where_inspektorat_id .= "e.inspektorat_id = $inspektorat_id[$i] ";
				}
				else
				{
					$where_inspektorat_id .= "e.inspektorat_id = $inspektorat_id[$i] OR ";
				}
			}
			$where_inspektorat_id .= ')';
		}

		if(count($eselon_id) > 0)
		{
			$where_eselon_id = '(';
			for($i=0; $i<count($eselon_id); $i++)
			{
				if($i == count($eselon_id)-1)
				{
					$where_eselon_id .= "f.id = $eselon_id[$i] ";
				}
				else
				{
					$where_eselon_id .= "f.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		if(count($satker_id) > 0)
		{
			$where_satker_id = '(';
			for($i=0; $i<count($satker_id); $i++)
			{
				if($i == count($satker_id)-1)
				{
					$where_satker_id .= "e.id = $satker_id[$i] ";
				}
				else
				{
					$where_satker_id .= "e.id = $satker_id[$i] OR ";
				}
			}
			$where_satker_id .= ')';
		}

		$this->db->select("a.*, f.id as eselon_id, f.kode as eselon_kode", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker d","a.id = d.internal_tlhp_id AND b.id = d.internal_tlhp_temuan_id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e","d.satker_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if (count($tahun) > 0)
		{
			$this->db->where($where_tahun);
		}
		if (count($internal_tlhp_id) > 0)
		{
			$this->db->where($where_internal_tlhp_id);
		}
		if (count($inspektorat_id) > 0)
		{
			$this->db->where($where_inspektorat_id);
		}
		if (count($eselon_id) > 0)
		{
			$this->db->where($where_eselon_id);
		}
		if (count($satker_id) > 0)
		{
			$this->db->where($where_satker_id);
		}
		$this->db->order_by("f.kode", "ASC");
		$this->db->order_by("a.judul", "ASC");
		$this->db->order_by("a.tahun_audit", "ASC");
		$this->db->group_by("a.id");
		$this->db->group_by("f.id");
		$records = $this->db->get()->result_array();

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
	    // Panggil class PHPExcel nya
		$excel = new PHPExcel();

		// table header
		$excel->getActiveSheet()->setCellValue('A1','NO');
		$excel->getActiveSheet()->mergeCells('A1:A3');
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);

		$excel->getActiveSheet()->setCellValue('B1','Tahun');
		$excel->getActiveSheet()->mergeCells('B1:B3');
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(10);

		$excel->getActiveSheet()->setCellValue('C1','Judul LHP');
		$excel->getActiveSheet()->mergeCells('C1:C3');
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);

		$excel->getActiveSheet()->setCellValue('D1','Eselon I');
		$excel->getActiveSheet()->mergeCells('D1:D3');
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);

		// $excel->getActiveSheet()->setCellValue('E1','Status');
		// $excel->getActiveSheet()->mergeCells('E1:E3');
		// $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);

		$excel->getActiveSheet()->setCellValue('E1','Rekomendasi');
		$excel->getActiveSheet()->mergeCells('E1:F2');
		$excel->getActiveSheet()->setCellValue('E3','Jml');
		$excel->getActiveSheet()->setCellValue('F3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);

		$excel->getActiveSheet()->setCellValue('G1','Tindak Lanjut Hasil Pengawasan');
		$excel->getActiveSheet()->mergeCells('G1:O1');
		$excel->getActiveSheet()->setCellValue('G2','Sesuai');
		$excel->getActiveSheet()->mergeCells('G2:H2');
		$excel->getActiveSheet()->setCellValue('G3','Jml');
		$excel->getActiveSheet()->setCellValue('H3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('I2','Belum Sesuai');
		$excel->getActiveSheet()->mergeCells('I2:J2');
		$excel->getActiveSheet()->setCellValue('I3','Jml');
		$excel->getActiveSheet()->setCellValue('J3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('K2','Belum TL');
		$excel->getActiveSheet()->mergeCells('J2:L2');
		$excel->getActiveSheet()->setCellValue('K3','Jml');
		$excel->getActiveSheet()->setCellValue('L3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('M2','Tidak Dapat TL');
		$excel->getActiveSheet()->mergeCells('M2:N2');
		$excel->getActiveSheet()->setCellValue('M3','Jml');
		$excel->getActiveSheet()->setCellValue('N3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
		// end table header

		$excel->getActiveSheet()->getStyle('A1:O3')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:O3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:O3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:O9999')->getAlignment()->setWrapText(true);

		$excel->getActiveSheet()->getStyle('A4:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A4:A9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('B4:B9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('B4:B9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('C4:C9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('C4:C9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('D4:D9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('D4:D9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('E4:E9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('E4:E9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('F4:F9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('F4:F9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('G4:G9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('G4:G9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('H4:H9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('H4:H9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('I4:I9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('I4:I9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('J4:J9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('J4:J9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('K4:K9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('K4:K9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('L4:L9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('L4:L9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('M4:M9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('M4:M9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('N4:N9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('N4:N9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$jumlah_data						   = count($records);
		$no                           	   	   = 1;
		$t_rekomendasi_jumlah 			   	   = 0;
		$t_rekomendasi_nilai  			   	   = 0;
		$t_rekomendasi_sesuai_jumlah 	   	   = 0;
		$t_rekomendasi_sesuai_nilai        	   = 0;
		$t_rekomendasi_belum_sesuai_jumlah 	   = 0;
		$t_rekomendasi_belum_sesuai_nilai  	   = 0;
		$t_rekomendasi_belum_tl_jumlah     	   = 0;
		$t_rekomendasi_belum_tl_nilai      	   = 0;
		$t_rekomendasi_tidak_tl_jumlah     	   = 0;
		$t_rekomendasi_tidak_tl_nilai      	   = 0;
		$j = 4;
		for ($i=0; $i < $jumlah_data; $i++)
		{
			if ($records[$i]['eselon_kode'] != '') {
				$rekomendasi = $this->audit_internal_tlhp_model->get_rekomendasi_apip_all('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL');
				$rekomendasi_sesuai = $this->audit_internal_tlhp_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', '1');
				$rekomendasi_belum_sesuai = $this->audit_internal_tlhp_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', '2');
				$rekomendasi_belum_tl = $this->audit_internal_tlhp_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', '3');
				$rekomendasi_tidak_tl = $this->audit_internal_tlhp_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', '4');
			} else {
				$rekomendasi = $this->audit_internal_tlhp_model->get_rekomendasi_apip_all('ALL', $records[$i]['id'], 'ALL', '0', 'ALL');
				$rekomendasi_sesuai = $this->audit_internal_tlhp_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', '1');
				$rekomendasi_belum_sesuai = $this->audit_internal_tlhp_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', '2');
				$rekomendasi_belum_tl = $this->audit_internal_tlhp_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', '3');
				$rekomendasi_tidak_tl = $this->audit_internal_tlhp_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', '4');
			}

			if ($rekomendasi->jumlah_rekomendasi > 0) {
				$t_rekomendasi_jumlah 			   += $rekomendasi->jumlah_rekomendasi * 1;
				$t_rekomendasi_nilai  			   += $rekomendasi->nilai_rekomendasi * 1;
				$t_rekomendasi_sesuai_jumlah 	   += $rekomendasi_sesuai->jumlah_rekomendasi * 1;
				$t_rekomendasi_sesuai_nilai 	   += $rekomendasi->sesuai * 1;
				$t_rekomendasi_belum_sesuai_jumlah += $rekomendasi_belum_sesuai->jumlah_rekomendasi * 1;
				$t_rekomendasi_belum_sesuai_nilai  += $rekomendasi->belum_sesuai * 1;
				$t_rekomendasi_belum_tl_jumlah 	   += $rekomendasi_belum_tl->jumlah_rekomendasi * 1;
				$t_rekomendasi_belum_tl_nilai 	   += $rekomendasi->belum_tl * 1;
				$t_rekomendasi_tidak_tl_jumlah 	   += $rekomendasi_tidak_tl->jumlah_rekomendasi * 1;
				$t_rekomendasi_tidak_tl_nilai 	   += $rekomendasi->tidak_dapat_tl * 1;

				if (trim($records[$i]['eselon_kode']) != '') {
					$eselon_kode = $records[$i]['eselon_kode'];
				} else {
					$eselon_kode = "BLANK";
				}

				if ($records[$i]['judul'] != '') { 
					$judul = $records[$i]['nomor'].' - '.$records[$i]['judul']; 
				} else { 
					$judul = $records[$i]['nomor']; 
				}

				$excel->getActiveSheet()->setCellValue('A'.$j,$no);
				$excel->getActiveSheet()->setCellValue('B'.$j,$records[$i]['tahun_audit']);
				$excel->getActiveSheet()->setCellValue('C'.$j,$judul);
				$excel->getActiveSheet()->setCellValue('D'.$j,$eselon_kode);
				$excel->getActiveSheet()->setCellValue('E'.$j,$rekomendasi->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('F'.$j,$rekomendasi->nilai_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('G'.$j,$rekomendasi_sesuai->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('H'.$j,$rekomendasi->sesuai * 1);
				$excel->getActiveSheet()->setCellValue('I'.$j,$rekomendasi_belum_sesuai->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('J'.$j,$rekomendasi->belum_sesuai * 1);
				$excel->getActiveSheet()->setCellValue('K'.$j,$rekomendasi_belum_tl->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('L'.$j,$rekomendasi->belum_tl * 1);
				$excel->getActiveSheet()->setCellValue('M'.$j,$rekomendasi_tidak_tl->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('N'.$j,$rekomendasi->tidak_dapat_tl * 1);
				$j = $j + 1;
				$no++;
			}
		}

		$jrow = $j - 1;
		$excel->getActiveSheet()->getStyle('A1:N'.$jrow)->applyFromArray($styleArray);

		ob_start();
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		$xlsData = ob_get_contents();
		ob_end_clean();

		$response['file']    = 'data:application/vnd.ms-excel;base64,'.base64_encode($xlsData);
		$response['status']  = 'success';
		$response['msg']     = 'Rekap Data Tindak Lanjut Rekomendasi Per LHP Unit Kerja telah diexport';
		die(json_encode($response));
	}
}
