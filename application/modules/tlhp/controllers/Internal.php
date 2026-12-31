<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Internal extends Cms_Controller
{
	
	var $module_path = '/tlhp';
	var $controller_path = '/internal';
	
	//--------------------------------------------------------------------
	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit_internal_tlhp_model', null, true);
		$this->load->model('audit_internal_tlhp_ba_model', null, true);
		$this->load->model('audit_internal_tlhp_ba_ttd_model', null, true);
		$this->load->model('audit_internal_tlhp_satker_model', null, true);
		$this->load->model('audit_internal_tlhp_lampiran_model', null, true);
		$this->load->model('audit_internal_tlhp_temuan_model', null, true);
		$this->load->model('audit_internal_tlhp_temuan_kksa_model', null, true);
		$this->load->model('audit_internal_tlhp_rekomendasi_model', null, true);
		$this->load->model('audit_internal_tlhp_tindaklanjut_model', null, true);
		$this->load->model('audit_internal_tlhp_tindaklanjut_detail_model', null, true);
		$this->load->model('audit_internal_tlhp_rekomendasi_satker_model', null, true);
		$this->load->model('audit_internal_tlhp_rekam_jejak_model', null, true);
		$this->load->model('audit_internal_tlhp_tindaklanjut_penyetoran_model', null, true);
		$this->load->model('audit_eksternal_model', null, true);
		$this->load->model('audit/audit_internal_lampiran_model', null, true);
		$this->load->model('audit/audit_internal_model', null, true);
	}
	
	public function verifikasi_database_tl()
	{
		$this->auth->restrict('Tlhp.Internal.Verifikasi_database_tl');
		if ($this->input->post('cari')) {
			$tahun      = $this->input->post('tahun');
			$unit_kerja = $this->input->post('unit_kerja');
			$status     = $this->input->post('status');
		} else {
			$tahun      = 'ALL';
			$unit_kerja = 'ALL';
			$status     = 'ALL';
		}
		
		$this->db->select("a.*, d.nama as unit_kerja");
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_kksar b", "a.id = b.internal_id");
		$this->db->join("z_audit_internal_kksar_temuan c", "b.id = c.internal_kksar_id");
		$this->db->join("z_parameter_pegawai_inspektorat d", "a.pelaksana_id = d.id", "LEFT");
		$this->db->where("a.lhp_judul != ''");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->where("c.deleted", 0);
		$this->db->where("b.tipe", "INPUT");
		$this->db->where("b.kategori", 3);
		$this->db->where("b.status", 11);
		$this->db->where("c.database_tl", 1);
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun", $tahun);
		}
		if ($unit_kerja != 'ALL') {
			$this->db->where("a.pelaksana_id", $unit_kerja);
		}
		if ($status != 'ALL') {
			$this->db->where("a.verifikasi_database_tl", $status);
		}
		$this->db->order_by("a.tahun", "DESC");
		$this->db->order_by("a.pelaksana_id", "DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		$list_unit_kerja['ALL'] = 'Pilih Semua';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id != 1 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) {
			$list_unit_kerja[$row->id] = $row->nama;
		}
		Template::set('tahun', $tahun);
		Template::set('unit_kerja', $unit_kerja);
		Template::set('status', $status);
		Template::set('list_unit_kerja', $list_unit_kerja);
		Template::set('toolbar_title', 'Verifikasi Database TL');
		Template::render();
	}
	
	public function verifikasi_aksi()
	{
		$this->auth->restrict('Tlhp.Internal.Verifikasi_database_tl');
		$internal_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c", "a.sub_tipe_id = c.id", "LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d", "c.tipe_id = d.id", "LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("e.id as satker_id, e.nama as satuan_kerja");
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_kksar b", "a.id = b.internal_id");
		$this->db->join("z_audit_internal_kksar_temuan c", "b.id = c.internal_kksar_id");
		$this->db->join("z_audit_internal_kksar_satker d", "c.id = d.internal_kksar_temuan_id");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id", "LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->where("c.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->where("b.tipe", "INPUT");
		$this->db->where("b.kategori", 3);
		$this->db->where("b.status", 11);
		$this->db->where("c.database_tl", 1);
		$this->db->order_by("e.nama", "DESC");
		$this->db->group_by("d.satker_id");
		$satuan_kerja = $this->db->get()->result();
		Template::set('satuan_kerja', $satuan_kerja);
		
		if ($this->input->post('simpan')) {
			$this->save_verifikasi();
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title', 'Aksi Verifikasi Database TL');
		Template::render('wide_simwas');
	}
	
	public function save_verifikasi()
	{
		$this->auth->restrict('Tlhp.Internal.Verifikasi_database_tl');
		$internal_id 	= $this->input->post('internal_id');
		$nomor 			= $this->input->post('nomor');
		$judul 			= $this->input->post('judul');
		$tanggal 		= $this->input->post('tanggal');
		$tahun_anggaran = $this->input->post('tahun_anggaran');
		$tahun_audit 	= $this->input->post('tahun_audit');
		
		$satker_id 				= $this->input->post('satker_id');
		$temuan_id 				= $this->input->post('temuan_id');
		$temuan_nomor 			= $this->input->post('temuan_nomor');
		$temuan_deskripsi 		= $this->input->post('temuan_deskripsi');
		$temuan_nilai           = str_replace('.', '', $this->input->post('temuan_nilai'));
		$rekomendasi_nomor 		= $this->input->post('rekomendasi_nomor');
		$rekomendasi_deskripsi 	= $this->input->post('rekomendasi_deskripsi');
		$rekomendasi_nilai      = str_replace('.', '', $this->input->post('rekomendasi_nilai'));
		
		$jumlah = COUNT($satker_id);
		if ($jumlah > 0) {
			$data = array(
				'internal_id' 	   => $internal_id,
				'nomor' 		   => $nomor,
				'judul' 		   => $judul,
				'tanggal' 		   => $tanggal,
				'tahun_anggaran'   => $tahun_anggaran,
				'tahun_audit' 	   => $tahun_audit,
				'created_by' 	   => $this->auth->user_id(),
				'created_username' => $this->auth->user_name(),
				'created_on' 	   => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->audit_internal_tlhp_model->insert($data);
			if ($hasil) {
				for ($i = 0; $i < $jumlah; $i++) {
					$this->db->select("*", false);
					$this->db->from("z_manajemen_auditee");
					$this->db->where("id", $satker_id[$i]);
					$cek_auditee = $this->db->get()->row();
					if ($cek_auditee) {
						$eselon_id = $cek_auditee->esselon_id;
					} else {
						$eselon_id = 0;
					}
					
					$this->db->select("*", false);
					$this->db->from("z_audit_internal_tlhp_temuan");
					$this->db->where("internal_id", $internal_id);
					$this->db->where("internal_tlhp_id", $hasil);
					$this->db->where("internal_temuan_id", $temuan_id[$i]);
					$this->db->where("satker_id", $satker_id[$i]);
					$this->db->where("deleted", 0);
					$cek_temuan = $this->db->get()->row();
					if (!$cek_temuan) {
						$data_temuan = array(
							'internal_id' 	 	 => $internal_id,
							'internal_tlhp_id' 	 => $hasil,
							'internal_temuan_id' => $temuan_id[$i],
							'nomor' 		 	 => $temuan_nomor[$i],
							'judul' 		 	 => $temuan_deskripsi[$i],
							'nilai' 		 	 => $temuan_nilai[$i],
							'satker_id' 	 	 => $satker_id[$i],
							'created_by' 	     => $this->auth->user_id(),
							'created_username'   => $this->auth->user_name(),
							'created_on' 	     => date('Y-m-d H:i:s', time())
						);
						$hasil_temuan = $this->audit_internal_tlhp_temuan_model->insert($data_temuan);
						if ($hasil_temuan) {
							$data_rekomendasi = array(
								'internal_id' 	 	 	  => $internal_id,
								'internal_tlhp_id' 	 	  => $hasil,
								'internal_tlhp_temuan_id' => $hasil_temuan,
								'nomor' 		 	 	  => $rekomendasi_nomor[$i],
								'rekomendasi_deskripsi'   => $rekomendasi_deskripsi[$i],
								'nilai' 		 	 	  => $rekomendasi_nilai[$i],
								'eselon_id' 	 	 	  => $eselon_id,
								'satker_id' 	 	 	  => $satker_id[$i],
								'status_tl' 	 	 	  => 3,
								'belum_tl' 	 	 	  	  => $rekomendasi_nilai[$i],
								'created_by' 	     	  => $this->auth->user_id(),
								'created_username'   	  => $this->auth->user_name(),
								'created_on' 	     	  => date('Y-m-d H:i:s', time())
							);
							$this->audit_internal_tlhp_rekomendasi_satker_model->insert($data_rekomendasi);
						}
					} else {
						$data_rekomendasi = array(
							'internal_id' 	 	 	  => $internal_id,
							'internal_tlhp_id' 	 	  => $hasil,
							'internal_tlhp_temuan_id' => $cek_temuan->id,
							'nomor' 		 	 	  => $rekomendasi_nomor[$i],
							'rekomendasi_deskripsi'   => $rekomendasi_deskripsi[$i],
							'nilai' 		 	 	  => $rekomendasi_nilai[$i],
							'eselon_id' 	 	 	  => $eselon_id,
							'satker_id' 	 	 	  => $satker_id[$i],
							'status_tl' 	 	 	  => 3,
							'belum_tl' 	 	 	  	  => $rekomendasi_nilai[$i],
							'created_by' 	     	  => $this->auth->user_id(),
							'created_username'   	  => $this->auth->user_name(),
							'created_on' 	     	  => date('Y-m-d H:i:s', time())
						);
						$this->audit_internal_tlhp_rekomendasi_satker_model->insert($data_rekomendasi);
					}
				}
				
				$data_internal = array(
					'verifikasi_database_tl' => 1,
				);
				$this->db->where("id", $internal_id);
				$this->db->update("z_audit_internal", $data_internal);
				
				Template::set_message('Database TL berhasil di verifikasi', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/verifikasi_aksi/' . base64_encode($internal_id));
			} else {
				Template::set_message('Database TL gagal di verifikasi, silahkan dicoba kembali', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/verifikasi_aksi/' . base64_encode($internal_id));
			}
		} else {
			Template::set_message('Database TL gagal di verifikasi, pastikan data TL tidak kosong atau sudah di checklist', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/verifikasi_aksi/' . base64_encode($internal_id));
		}
	}
	
	public function lhp()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		if ($this->input->post('cari')) {
			$tahun_audit       = $this->input->post('tahun_audit');
			$eselon_id         = $this->input->post('eselon_id');
			$satker_id         = $this->input->post('satker_id');
			$program_prioritas = $this->input->post('program_prioritas');
			
			if ($this->session->userdata('role_id') != 12) {
				$list_satker['ALL'] = 'Pilih Semua';
				$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
				foreach ($query_satker as $row) {
					$list_satker[$row->id] = $row->nama;
				}
				Template::set('list_satker', $list_satker);
			}
		} else {
			$tahun_audit    	= 'ALL';
			$eselon_id      	= 'ALL';
			$satker_id      	= 'ALL';
			$program_prioritas  = 'ALL';
			
			if ($this->session->userdata('role_id') != 12) {
				$list_satker['ALL'] = 'Pilih Semua';
				Template::set('list_satker', $list_satker);
			}
		}
		
		$inspektorat_id = 'ALL';
		
		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
				if ($this->session->userdata('role_id') == 11) {
					$eselon_id    = $this->audit_internal_tlhp_model->cek_auditee($this->auth->user_id());
					$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$eselon_id' ORDER BY kode DESC")->result();
					foreach ($query_eselon as $row) {
						$list_eselon[$row->id] = $row->kode;
					}
					Template::set('list_eselon', $list_eselon);

					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				} else {
					$list_eselon['ALL'] = 'Pilih Semua';
					Template::set('list_eselon', $list_eselon);

					$satker_id      = $this->audit_internal_tlhp_model->cek_obrik($this->auth->user_id());
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND id = '$satker_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$inspektorat_id = $this->audit_internal_tlhp_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$inspektorat_id' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			}
		}
		
		$list_program_prioritas = array(
			'ALL' => 'Pilih Semua',
			'0'   => 'Tidak',
			'1'   => 'Ya',
		);
		Template::set('list_program_prioritas', $list_program_prioritas);

		$this->db->select("a.*");
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b", "a.id = b.internal_tlhp_id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.id = c.internal_tlhp_id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker d", "a.id = d.internal_tlhp_id AND c.satker_id = d.satker_id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "c.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal f", "a.internal_id = f.id AND f.deleted = 0", "LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun_audit != 'ALL') {
			$this->db->where("a.tahun_audit", $tahun_audit);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($program_prioritas != 'ALL') {
			$this->db->where("f.program_prioritas", $program_prioritas);
		}
		$this->db->order_by("a.tahun_audit", "DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		Template::set('tahun_audit', $tahun_audit);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('program_prioritas', $program_prioritas);
		Template::set('toolbar_title', 'Daftar LHP Internal');
		Template::render('wide_simwas');
	}
	
	public function lhp_ba()
	{
		// $this->auth->restrict('Tlhp.Internal.Lhp_ba');
		
		if ($this->input->post('cari')) {
			$tanggal_awal  		 = $this->input->post('tanggal_awal');
			$tanggal_akhir  	 = $this->input->post('tanggal_akhir');
			$internal_tlhp_id  = $this->input->post('internal_tlhp_id');
			$eselon_id 				 = $this->input->post('eselon_id');
			$satker_id 				 = $this->input->post('satker_id');
			$status_ba 			   = $this->input->post('status_ba');
			
			if ($this->session->userdata('role_id') != 12) {
				$list_satker['ALL'] = 'Pilih Semua';
				$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
				foreach ($query_satker as $row) {
					$list_satker[$row->id] = $row->nama;
				}
				Template::set('list_satker', $list_satker);
			}
		} else {
			$tanggal_awal  		= date('Y-m-01');
			$tanggal_akhir  	= date('Y-m-t');
			$internal_tlhp_id = 'ALL';
			$eselon_id 				= 'ALL';
			$satker_id 				= 'ALL';
			$status_ba  			= 'ALL';
			
			if ($this->session->userdata('role_id') != 12) {
				$list_satker['ALL'] = 'Pilih Semua';
				Template::set('list_satker', $list_satker);
			}
		}
		
		$inspektorat_id = 'ALL';
		
		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY nama")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
				$eselon_id      = $this->audit_internal_tlhp_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$eselon_id' ORDER BY nama")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
				
				if ($this->session->userdata('role_id') == 11) {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				} else {
					$satker_id      = $this->audit_internal_tlhp_model->cek_obrik($this->auth->user_id());
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND id = '$satker_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$inspektorat_id = $this->audit_internal_tlhp_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$inspektorat_id' ORDER BY nama")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			}
		}
		
		$list_lhp['ALL'] = 'Pilih Semua';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_internal_tlhp WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->nomor.' - '.$row->judul;
		}
		Template::set('list_lhp', $list_lhp);
		
		$list_status_ba = array(
			'ALL'  => 'Pilih Semua',
			'0'    => 'Draft',
			'1'    => 'Final',
		);
		Template::set('list_status_ba', $list_status_ba);
		
		$this->db->select("a.*, f.nama as satker_nama");
		$this->db->from("z_audit_internal_tlhp_ba a");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut b","a.kode = b.internal_tlhp_ba_kode AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","b.internal_tlhp_rekomendasi_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan d","c.internal_tlhp_temuan_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_tlhp e","c.internal_tlhp_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f","c.satker_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($internal_tlhp_id != 'ALL') {
			$this->db->where("e.id", $internal_tlhp_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("c.eselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL') {
			$this->db->where("c.satker_id", $satker_id);
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("f.inspektorat_id", $inspektorat_id);
		}
		if ($status_ba != 'ALL') {
			$this->db->where("a.status", $status_ba);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tanggal");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('internal_tlhp_id', $internal_tlhp_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('status_ba', $status_ba);
		Template::set('toolbar_title', 'Daftar BA TL Internal');
		Template::render();
	}
	
	public function lhp_ba_add()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp_ba');
		$id = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('submit')) {
			$this->save_lhp_ba();
		}
		
		$detail                  = $this->audit_internal_tlhp_model->get_ba_detail($id);
		$detail_ba               = $this->audit_internal_tlhp_model->get_tindaklanjut_ba_list($id, 'ALL', false);
		$ttd_pegawai_internal    = $this->audit_internal_tlhp_model->get_ba_ttd_list($id, 'INTERNAL', 'TTD');
		$ttd_pegawai_eksternal   = $this->audit_internal_tlhp_model->get_ba_ttd_list($id, 'EKSTERNAL', 'TTD');
		$paraf_pegawai_internal  = $this->audit_internal_tlhp_model->get_ba_ttd_list($id, 'INTERNAL', 'PARAF');
		$paraf_pegawai_eksternal = $this->audit_internal_tlhp_model->get_ba_ttd_list($id, 'EKSTERNAL', 'PARAF');
		Template::set('detail', $detail);
		Template::set('detail_ba', $detail_ba);
		Template::set('ttd_pegawai_internal', $ttd_pegawai_internal);
		Template::set('ttd_pegawai_eksternal', $ttd_pegawai_eksternal);
		Template::set('paraf_pegawai_internal', $paraf_pegawai_internal);
		Template::set('paraf_pegawai_eksternal', $paraf_pegawai_eksternal);
		if ($detail)
		{
			$tanggal = $detail->tanggal;
		}
		else
		{
			$tanggal = date('Y-m-d');
		}
		
		$tanggal_awal  = date('Y-m-01');
		$tanggal_akhir = date('Y-m-t');
		
		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$list_pegawai[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		if ($ttd_pegawai_internal && $this->session->userdata('role_id') != 1) {
			$akses_ttd_pegawai_internal = false;
		} else {
			$akses_ttd_pegawai_internal = true;
		}
		
		if ($paraf_pegawai_internal && $this->session->userdata('role_id') != 1) {
			$akses_paraf_pegawai_internal = false;
		} else {
			$akses_paraf_pegawai_internal = true;
		}
		
		if ($ttd_pegawai_eksternal && $this->session->userdata('role_id') != 1) {
			$akses_ttd_pegawai_eksternal = false;
		} else {
			$akses_ttd_pegawai_eksternal = true;
		}
		
		if ($paraf_pegawai_eksternal && $this->session->userdata('role_id') != 1) {
			$akses_paraf_pegawai_eksternal = false;
		} else {
			$akses_paraf_pegawai_eksternal = true;
		}
		
		Template::set('akses_ttd_pegawai_internal', $akses_ttd_pegawai_internal);
		Template::set('akses_paraf_pegawai_internal', $akses_paraf_pegawai_internal);
		Template::set('akses_ttd_pegawai_eksternal', $akses_ttd_pegawai_eksternal);
		Template::set('akses_paraf_pegawai_eksternal', $akses_paraf_pegawai_eksternal);
		
		Template::set('id', $id);
		Template::set('tanggal', $tanggal);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title', 'Pembuatan BA TL Internal');
		Template::render('wide_simwas');
	}
	
	public function lhp_ba_upload()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp_ba');
		$id = base64_decode($this->uri->segment(4));
		
		$detail = $this->audit_internal_tlhp_model->get_ba_detail($id);
		Template::set('detail', $detail);
		
		if ($detail)
		{
			$tanggal = $detail->tanggal;
		}
		else
		{
			$tanggal = date('Y-m-d');
		}
		Template::set('tanggal', $tanggal);
		
		if ($this->input->post('submit'))
		{
			$id 	 	       = $this->input->post('id');
			$kode 	       = $this->input->post('kode');
			$tanggal       = $this->input->post('tanggal');
			$ubah_lampiran = $this->input->post('ubah_lampiran');
			
			$data_ba = array(
				'kode'    => $kode,
				'tanggal' => $tanggal,
				'metode'  => 1,
				'status'  => 1,
			);
			
			if ($id != '')
			{
				if ($ubah_lampiran == 1)
				{
					$uploaddir  = './uploads/lampiran/tlhp/internal/';
					$fileStatus = false;
					
					$config = array(
						'upload_path'   => $uploaddir,
						'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
						'remove_spaces' => FALSE,
						'overwrite'     => TRUE, 
					);
					$this->load->library('upload', $config);
					$files = array();
					foreach ($_FILES['files']['error'] as $key => $error) {
						if ($error == UPLOAD_ERR_OK) {
							$_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
							$_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
							$_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
							$_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
							$_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
							$nama_file              = time() . '_' . $_FILES['files']["name"][$key];
							$size_file              = $_FILES['files']['size'][$key];
							$ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
							$files[]                = $nama_file;
							$config['file_name']    = $nama_file;
							$this->upload->initialize($config);
							
							if ($this->upload->do_upload('files[]')) {
								$upload = $this->upload->data();
								// Validasi MIME type dan isi file
								$file_path = $upload['full_path'];
								$result_file = check_file_content($file_path);
								if ($result_file['status']) {
									$fileStatus = true;
								} else {
									$fileStatus = false;
									$error = array('error' => $result_file['error']);
									unlink($file_path); // Hapus file yang tidak valid
								}
								if ($fileStatus) {
									$data_ba['file_pendukung'] = $upload['file_name'];
								}
							}
						}
					}
				}
				
				$data_ba['modified_by']       = $this->auth->user_id();
				$data_ba['modified_username'] = $this->auth->user_name();
				$data_ba['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_tlhp_ba", $data_ba);
			}
			else
			{
				$data_ba['created_by']       = $this->auth->user_id();
				$data_ba['created_username'] = $this->auth->user_name();
				$data_ba['created_on']       = date('Y-m-d H:i:s', time());
				$uploaddir  = './uploads/lampiran/tlhp/internal/';
				$fileStatus = false;
				
				$config = array(
					'upload_path'   => $uploaddir,
					'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
					'remove_spaces' => FALSE,
					'overwrite'     => TRUE, 
				);
				$this->load->library('upload', $config);
				$files = array();
				foreach ($_FILES['files']['error'] as $key => $error) {
					if ($error == UPLOAD_ERR_OK) {
						$_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
						$_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
						$_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
						$_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
						$_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
						$nama_file              = time() . '_' . $_FILES['files']["name"][$key];
						$size_file              = $_FILES['files']['size'][$key];
						$ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
						$files[]                = $nama_file;
						$config['file_name']    = $nama_file;
						$this->upload->initialize($config);
						
						if ($this->upload->do_upload('files[]')) {
							$upload = $this->upload->data();
							// Validasi MIME type dan isi file
							$file_path = $upload['full_path'];
							$result_file = check_file_content($file_path);
							if ($result_file['status']) {
								$fileStatus = true;
							} else {
								$fileStatus = false;
								$error = array('error' => $result_file['error']);
								unlink($file_path); // Hapus file yang tidak valid
							}
							if ($fileStatus) {
								$data_ba['file_pendukung'] = $upload['file_name'];
							}
						}
					}
				}
				
				if ($fileStatus)
				{
					$hasil = $this->audit_internal_tlhp_ba_model->insert($data_ba);
				}
			}
			
			if ($hasil)
			{
				Template::set_message('Berita Acara Telah Berhasil Disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/lhp_ba');
			}
			else
			{
				Template::set_message('Berita Acara Gagal Disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/lhp_ba');
			}
		}
		
		Template::set('id', $id);
		Template::set('toolbar_title', 'Form Upload Lampiran Berita Acara');
		Template::render();
	}
	
	public function lhp_ba_mapping()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp_ba');
		$internal_tlhp_rekomendasi_id  = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_id = base64_decode($this->uri->segment(5));
		
		$detail = $this->audit_internal_tlhp_model->get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id);
		Template::set('detail', $detail);
		
		$list_ba[''] = 'Pilih Berita Acara';
		$query_ba = $this->db->query("SELECT * FROM z_audit_internal_tlhp_ba WHERE deleted = 0 AND metode = 1 ORDER BY tanggal")->result();
		foreach ($query_ba as $row) { $list_ba[$row->kode] = $row->kode; }
		Template::set('list_ba', $list_ba);
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $internal_tlhp_tindaklanjut_id);
		Template::set('toolbar_title', 'Mapping Berita Acara');
		Template::render();
	}
	
	public function lhp_ba_delete()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp_ba');
		$id = base64_decode($this->uri->segment(4));
		$cek = $this->audit_internal_tlhp_model->get_ba_detail($id);
		if ($cek)
		{
			$data = array(
				'deleted' 		      => 1,
				'modified_by' 	 	  => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on' 	 	  => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_tlhp_ba", $data);
			if ($hasil) {
				$cek_ttd = $this->audit_internal_tlhp_model->get_ba_detail_ttd($id);
				if ($cek_ttd)
				{
					foreach ($cek_ttd as $row)
					{
						$data_ttd = array(
							'deleted' 		      => 1,
							'modified_by' 	 	  => $this->auth->user_id(),
							'modified_username' => $this->auth->user_name(),
							'modified_on' 	 	  => date('Y-m-d H:i:s', time()),
						);
						$this->db->where("id", $row->id);
						$this->db->update("z_audit_internal_tlhp_ba_ttd", $data_ttd);
					}
				}
				
				$cek_tl = $this->audit_internal_tlhp_model->get_ba_detail_tindaklanjut($cek->kode);
				if ($cek_tl)
				{
					foreach ($cek_tl as $row)
					{
						$data_tl = array(
							'internal_tlhp_ba_kode' => null,
							'modified_by' 	 	      => $this->auth->user_id(),
							'modified_username'     => $this->auth->user_name(),
							'modified_on' 	 	      => date('Y-m-d H:i:s', time()),
						);
						$this->db->where("id", $row->id);
						$this->db->update("z_audit_internal_tlhp_tindaklanjut", $data_tl);
					}
				}
				
				Template::set_message('Berita acara berhasil di hapus', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_ba');
			}
			else
			{
				Template::set_message('Berita acara gagal di hapus', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_ba');
			}
		}
		else
		{
			Template::set_message('Berita acara tidak ditemukan', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/lhp_ba');
		}
	}
	
	public function lhp_ba_add_tl()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp_ba');
		$satker_id     = base64_decode($this->uri->segment(4));
		$tanggal_awal  = base64_decode($this->uri->segment(5));
		$tanggal_akhir = base64_decode($this->uri->segment(6));
		
		$result = $this->audit_internal_tlhp_model->get_tindaklanjut_ba($satker_id, $tanggal_awal, $tanggal_akhir);
		Template::set('result', $result);
		
		Template::render();
	}
	
	public function lhp_ba_list()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp_ba');
		$internal_tlhp_ba_id = base64_decode($this->uri->segment(4));
		
		$result = $this->audit_internal_tlhp_model->get_tindaklanjut_ba_list($internal_tlhp_ba_id, 'ALL', false);
		Template::set('result', $result);
		
		Template::set('internal_tlhp_ba_id', $internal_tlhp_ba_id);
		Template::render();
	}
	
	public function save_lhp_ba()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp_ba');
		$id 			                     = $this->input->post('id');
		$tanggal 			       					 = $this->input->post('tanggal');
		// Array
		$internal_tlhp_ba_ttd_id 			 = $this->input->post('internal_tlhp_ba_ttd_id');
		$tipe 			             			 = $this->input->post('tipe');
		$pegawai_id 			             = $this->input->post('pegawai_id');
		$pegawai_nama 			           = $this->input->post('pegawai_nama');
		$pegawai_jabatan 			         = $this->input->post('pegawai_jabatan');
		$pegawai_kategori 			       = $this->input->post('pegawai_kategori');
		
		$internal_tlhp_tindaklanjut_id = $this->input->post('internal_tlhp_tindaklanjut_id');
		
		$jumlah_tl 			               = COUNT($internal_tlhp_tindaklanjut_id);
		$jumlah_ba_ttd 			           = COUNT($pegawai_id);
		
		$data_ba = array(
			'tanggal' => $tanggal,
		);
		
		if ($id != '')
		{
			$cek_ba = $this->audit_internal_tlhp_model->get_ba_detail($id);
			if ($cek_ba)
			{
				$deleted['deleted'] = 1;
				$this->db->where("internal_tlhp_ba_id", $cek_ba->id);
				$hapus = $this->db->update("z_audit_internal_tlhp_ba_ttd", $deleted);
				if ($hapus)
				{
					if ($jumlah_tl > 0)
					{
						for ($x=0; $x < $jumlah_tl; $x++)
						{
							$data_tl = array(
								'internal_tlhp_ba_kode' => $cek_ba->kode,
								'modified_by'           => $this->auth->user_id(),
								'modified_username'     => $this->auth->user_name(),
								'modified_on'           => date('Y-m-d H:i:s', time())
							);
							
							$this->db->where("id", $internal_tlhp_tindaklanjut_id[$x]);
							$this->db->update("z_audit_internal_tlhp_tindaklanjut", $data_tl);
						}
					}
					
					if ($jumlah_ba_ttd > 0)
					{
						for ($i=0; $i < $jumlah_ba_ttd; $i++)
						{
							$data_ba_ttd = array(
								'internal_tlhp_ba_id' => $cek_ba->id,
								'tipe' 							  => $tipe[$i],
								'pegawai_id' 					=> $pegawai_id[$i],
								'pegawai_nama'			  => $pegawai_nama[$i],
								'pegawai_jabatan' 		=> $pegawai_jabatan[$i],
								'pegawai_kategori' 		=> $pegawai_kategori[$i],
							);
							
							if ($internal_tlhp_ba_ttd_id[$i] != '')
							{
								$data_ba_ttd['modified_by']       = $this->auth->user_id();
								$data_ba_ttd['modified_username'] = $this->auth->user_name();
								$data_ba_ttd['modified_on']       = date('Y-m-d H:i:s', time());
								$data_ba_ttd['deleted'] = 0;
								$this->db->where("id", $internal_tlhp_ba_ttd_id[$i]);
								$this->db->update("z_audit_internal_tlhp_ba_ttd", $data_ba_ttd);
							}
							else
							{
								$data_ba_ttd['created_by']       = $this->auth->user_id();
								$data_ba_ttd['created_username'] = $this->auth->user_name();
								$data_ba_ttd['created_on']       = date('Y-m-d H:i:s', time());
								$this->audit_internal_tlhp_ba_ttd_model->insert($data_ba_ttd);
							}
						}
					}
				}
				
				$data_ba['modified_by']       = $this->auth->user_id();
				$data_ba['modified_username'] = $this->auth->user_name();
				$data_ba['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_tlhp_ba", $data_ba);
				if ($hasil)
				{
					Template::set_message('Data berita acara berhasil di ubah', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/lhp_ba');
				}
				else
				{
					Template::set_message('Data berita acara gagal di ubah', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/lhp_ba');
				}
			}
			else
			{
				Template::set_message('Data berita acara tidak tersedia', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_ba');
			}
		}
		else
		{
			if ($jumlah_tl > 0)
			{
				$pengkodean = 'BATL';
				$noba       = $this->audit_internal_tlhp_ba_model->ambilnomor($pengkodean);
				$no_ba      = $noba;
				$update_ba  = $no_ba + 1;
				$kode_ba    = $no_ba.'/'.$pengkodean.'/'.date('m', strtotime($tanggal)).'/'.date('Y', strtotime($tanggal));
				
				$data_ba['kode']              = $kode_ba;
				$data_ba['created_by']        = $this->auth->user_id();
				$data_ba['created_username']  = $this->auth->user_name();
				$data_ba['created_on']        = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_internal_tlhp_ba_model->insert($data_ba);
				if ($hasil)
				{
					$this->audit_internal_tlhp_ba_model->updatenomor($pengkodean, $update_ba);
					
					for ($x=0; $x < $jumlah_tl; $x++)
					{
						$data_tl = array(
							'internal_tlhp_ba_kode' => $kode_ba,
							'modified_by'           => $this->auth->user_id(),
							'modified_username'     => $this->auth->user_name(),
							'modified_on'           => date('Y-m-d H:i:s', time())
						);
						
						$this->db->where("id", $internal_tlhp_tindaklanjut_id[$x]);
						$this->db->update("z_audit_internal_tlhp_tindaklanjut", $data_tl);
					}
					
					if ($jumlah_ba_ttd > 0)
					{
						for ($i=0; $i < $jumlah_ba_ttd; $i++)
						{
							$data_ba_ttd[] = array(
								'internal_tlhp_ba_id' => $hasil,
								'tipe' 							  => $tipe[$i],
								'pegawai_id' 					=> $pegawai_id[$i],
								'pegawai_nama'			  => $pegawai_nama[$i],
								'pegawai_jabatan' 		=> $pegawai_jabatan[$i],
								'pegawai_kategori' 		=> $pegawai_kategori[$i],
								'created_by'          => $this->auth->user_id(),
								'created_username'    => $this->auth->user_name(),
								'created_on'          => date('Y-m-d H:i:s', time())
							);
						}
						$this->audit_internal_tlhp_ba_ttd_model->insert_batch($data_ba_ttd);
					}
					
					Template::set_message('Data berita acara berhasil di simpan', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/lhp_ba');
				}
				else
				{
					Template::set_message('Data berita acara gagal di simpan', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/lhp_ba');
				}
			}
			else
			{
				Template::set_message('Checklist tindak lanjut terlebih dahulu sebelum di simpan', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_ba_add');
			}
		}
	}
	
	public function lhp_add()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id       	     = base64_decode($this->uri->segment(4));
		$get_internal_id = base64_decode($this->input->get('internal_id'));
		$today           = date('Y-m-d');
		
		if ($this->input->post('submit')) {
			$this->save_lhp();
		}
		
		$this->db->select("a.*, b.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $get_internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_satker");
		$this->db->where("deleted", 0);
		$this->db->where("internal_tlhp_id", $id);
		$satker = $this->db->get()->result();
		Template::set('satker', $satker);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", "TIM PELAKSANA");
		$this->db->where("kode", $id);
		$lampiran_tim_pelaksana = $this->db->get()->result();
		Template::set('lampiran_tim_pelaksana', $lampiran_tim_pelaksana);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", "BUKTI SERAH TERIMA");
		$this->db->where("kode", $id);
		$lampiran_serah_terima = $this->db->get()->result();
		Template::set('lampiran_serah_terima', $lampiran_serah_terima);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", "FILE LHP");
		$this->db->where("kode", $id);
		$lampiran_file_lhp = $this->db->get()->result();
		Template::set('lampiran_file_lhp', $lampiran_file_lhp);
		
		if ($surat_tugas)
		{
			$nomor          	  = $surat_tugas->lhp_nomor;
			$judul          	  = $surat_tugas->lhp_judul;
			$nomor_st          	  = $surat_tugas->nomor_st;
			$tipe_id          	  = $surat_tugas->tipe_id;
			$sub_tipe_id          = $surat_tugas->sub_tipe_id;
			
			$tanggal_lhp          = $surat_tugas->lhp_tanggal;
			$tanggal_lhp_satker   = $surat_tugas->lhp_tanggal;
			$tanggal_mulai        = $surat_tugas->start_date;
			$tanggal_selesai      = $surat_tugas->end_date;
			$tanggal_expired      = date('Y-m-d', strtotime($today . ' +60 days'));
			$tahun_anggaran       = $surat_tugas->tahun;
			$tahun_anggaran_awal  = $surat_tugas->tahun;
			$tahun_anggaran_akhir = $surat_tugas->tahun;
			$tahun_audit          = date('Y', strtotime($surat_tugas->start_date));
			$internal_id          = $get_internal_id;
			
			$list_sub_tipe['0'] = 'Pilih Sub Jenis Penugasan';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
			
			Template::set('toolbar_title','Tambah LHP Internal');
		}
		else if ($detail)
		{
			$nomor          			= $detail->nomor;
			$judul          			= $detail->judul;
			$nomor_st          	  = $detail->nomor_st;
			$tipe_id          	  = $detail->tipe_id;
			$sub_tipe_id          = $detail->sub_tipe_id;
			
			$tanggal_lhp          = $detail->tanggal_lhp;
			$tanggal_lhp_satker   = $detail->tanggal_lhp_satker;
			$tanggal_mulai        = $detail->tanggal_mulai;
			$tanggal_selesai      = $detail->tanggal_selesai;
			$tanggal_expired      = $detail->tanggal_expired;
			$tahun_anggaran       = $detail->tahun_anggaran;
			$tahun_anggaran_awal  = $detail->tahun_anggaran_awal;
			$tahun_anggaran_akhir = $detail->tahun_anggaran_akhir;
			$tahun_audit          = $detail->tahun_audit;
			$internal_id          = $detail->internal_id;
			$ruang_lingkup_tag    = json_decode($detail->ruang_lingkup_tag);
			
			$list_sub_tipe['0'] = 'Pilih Sub Jenis Penugasan';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$detail->tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
			
			Template::set('toolbar_title','Ubah LHP Internal');
		}
		else
		{
			$tanggal_lhp          = date('Y-m-d');
			$tanggal_lhp_satker   = date('Y-m-d');
			$tanggal_mulai        = date('Y-m-d');
			$tanggal_selesai      = date('Y-m-d');
			$tanggal_expired      = date('Y-m-d', strtotime($today . ' +60 days'));
			$tahun_anggaran       = date('Y');
			$tahun_anggaran_awal  = date('Y');
			$tahun_anggaran_akhir = date('Y');
			$tahun_audit          = date('Y');
			if ($get_internal_id != '') {
				$internal_id          = $get_internal_id;
			} else {
				$internal_id          = 0;
			}
			
			$list_sub_tipe['0'] = 'Pilih Sub Jenis Penugasan';
			Template::set('list_sub_tipe', $list_sub_tipe);
			
			Template::set('toolbar_title','Tambah LHP Internal');
		}
		
		$list_tag_ruanglingkup = array(
			'Pengadaan Barang dan Jasa'   => 'Pengadaan Barang dan Jasa',
			'Pertanggungjawaban Keuangan' => 'Pertanggungjawaban Keuangan',
			'Perjalanan Dinas'            => 'Perjalanan Dinas',
			'Belanja Modal'               => 'Belanja Modal',
			'Belanja Barang'              => 'Belanja Barang',
			'PNBP'												=> 'PNBP',
			'Pelaksanaan Anggaran' 				=> 'Pelaksanaan Anggaran',
			'Aset' 												=> 'Aset',
			'Kebijakan Akutansi'          => 'Kebijakan Akutansi',
			'Laporan Keuangan'            => 'Laporan Keuangan',
		);
		Template::set('list_tag_ruanglingkup', $list_tag_ruanglingkup);
		
		$list_tipe['0'] = 'Pilih Jenis Penugasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);
		
		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		Template::set('id', $id);
		
		Template::set('nomor', $nomor);
		Template::set('judul', $judul);
		Template::set('nomor_st', $nomor_st);
		Template::set('tipe_id', $tipe_id);
		Template::set('sub_tipe_id', $sub_tipe_id);
		Template::set('tanggal_lhp', $tanggal_lhp);
		Template::set('tanggal_lhp_satker', $tanggal_lhp_satker);
		Template::set('tanggal_mulai', $tanggal_mulai);
		Template::set('tanggal_selesai', $tanggal_selesai);
		Template::set('tanggal_expired', $tanggal_expired);
		Template::set('tahun_anggaran', $tahun_anggaran);
		Template::set('tahun_anggaran_awal', $tahun_anggaran_awal);
		Template::set('tahun_anggaran_akhir', $tahun_anggaran_akhir);
		Template::set('tahun_audit', $tahun_audit);
		Template::set('internal_id', $internal_id);
		Template::set('ruang_lingkup_tag', $ruang_lingkup_tag);
		Template::render();
	}
	
	public function save_lhp()
	{
		// if ($this->auth->user_id() == 582)
		// {
		// 	foreach ($_FILES["lampiran_serah_terima"]["error"] as $key => $error) {
		// 		die(var_dump($error));
		// 		if ($error == UPLOAD_ERR_OK) {
		// 			$tmp_name   = $_FILES["lampiran_serah_terima"]["tmp_name"][$key];
		// 			$nama_file  = time() . '_' . $_FILES["lampiran_serah_terima"]["name"][$key];
		// 			$size_file  = $_FILES["lampiran_serah_terima"]["size"][$key];
		// 			$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
					
		// 			$data_lampiran = array(
		// 				"kode"       => $kode,
		// 				"kategori"   => $kategori,
		// 				"keterangan" => $keterangan,
		// 			);
		// 			$data_lampiran['file_pendukung']   = $nama_file;
		// 			$data_lampiran['file_ukuran']      = $size_file;
		// 			$data_lampiran['file_tipe']        = strtolower($ext_file);
		// 		}
		// 	}
			
		// 	die(var_dump($data_lampiran));
		// }
		
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id                   = $this->input->post('id');
		$internal_id          = $this->input->post('internal_id');
		$nomor                = $this->input->post('nomor');
		$judul                = $this->input->post('judul');
		$nomor_st             = $this->input->post('nomor_st');
		$tipe_id              = $this->input->post('tipe_id');
		$sub_tipe_id          = $this->input->post('sub_tipe_id');
		$tanggal_lhp          = $this->input->post('tanggal_lhp');
		$tanggal_lhp_satker   = $this->input->post('tanggal_lhp_satker');
		$tahun_anggaran       = $this->input->post('tahun_anggaran_awal');
		$tahun_anggaran_awal  = $this->input->post('tahun_anggaran_awal');
		$tahun_anggaran_akhir = $this->input->post('tahun_anggaran_akhir');
		$tahun_audit          = $this->input->post('tahun_audit');
		$tanggal_mulai        = $this->input->post('tanggal_mulai');
		$tanggal_selesai      = $this->input->post('tanggal_selesai');
		$tanggal_expired      = $this->input->post('tanggal_expired');
		$dasar_pemeriksaan    = $this->input->post('dasar_pemeriksaan');
		$tujuan_pemeriksaan   = $this->input->post('tujuan_pemeriksaan');
		$ruang_lingkup        = $this->input->post('ruang_lingkup');
		
		if (trim($tanggal_lhp) == '') { $tanggal_lhp = null; }
		if (trim($tanggal_lhp_satker) == '') { $tanggal_lhp_satker = null; }
		if (trim($tanggal_mulai) == '') { $tanggal_mulai = null; }
		if (trim($tanggal_selesai) == '') { $tanggal_selesai = null; }
		if (trim($tanggal_expired) == '') { $tanggal_expired = null; }
		
		// Array
		$satker_id               = $this->input->post('satker_id');
		$internal_tlhp_satker_id = $this->input->post('internal_tlhp_satker_id');
		$ruang_lingkup_tag 	     = $this->input->post('ruang_lingkup_tag');
		$lampiran_pelaksana 	   = $this->input->post('lampiran_pelaksana');
		$lampiran_serah_terima 	 = $this->input->post('lampiran_serah_terima');
		$lampiran_lhp 	         = $this->input->post('lampiran_lhp');
		
		if (count($ruang_lingkup_tag) > 0) {
			for ($i = 0; $i < count($ruang_lingkup_tag); $i++) {
				$data_ruang_lingkup_tag[] = $ruang_lingkup_tag[$i];
			}
			$tag = json_encode($data_ruang_lingkup_tag);
		}
		else {
			$tag = null;
		}
		
		$data = array(
			'internal_id' 		   => $internal_id,
			'nomor' 		       => $nomor,
			'judul' 		       => $judul,
			'nomor_st' 		       => $nomor_st,
			'tipe_id' 		       => $tipe_id,
			'sub_tipe_id' 		   => $sub_tipe_id,
			'tanggal' 		       => $tanggal_lhp,
			'tanggal_lhp' 		   => $tanggal_lhp,
			'tanggal_lhp_satker'   => $tanggal_lhp_satker,
			'tahun_anggaran' 	   => $tahun_anggaran,
			'tahun_anggaran_awal'  => $tahun_anggaran_awal,
			'tahun_anggaran_akhir' => $tahun_anggaran_akhir,
			'tahun_audit' 		   => $tahun_audit,
			'tanggal_mulai' 	   => $tanggal_mulai,
			'tanggal_selesai' 	   => $tanggal_selesai,
			'tanggal_expired' 	   => $tanggal_expired,
			'dasar_pemeriksaan'    => $dasar_pemeriksaan,
			'tujuan_pemeriksaan'   => $tujuan_pemeriksaan,
			'ruang_lingkup' 	   => $ruang_lingkup,
			'ruang_lingkup_tag'    => $tag,
		);
		
		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_tlhp", $data);
			if ($hasil) {
				$data_delete_satker['deleted'] = 1;
				$this->db->where("internal_tlhp_id", $id);
				$hapus_satker = $this->db->update("z_audit_internal_tlhp_satker", $data_delete_satker);
				if ($hapus_satker)
				{
					// Input Satker
					if (count($satker_id) > 0)
					{
						for ($i=0; $i < count($satker_id); $i++)
						{
							$cek_satker = $this->audit_eksternal_model->cek_satker($satker_id[$i]);
							$data_satker = array(
								"internal_id" 		  => $internal_id,
								"internal_tlhp_id"  => $id,
								"eselon_id"         => $cek_satker->esselon_id,
								"satker_id"         => $satker_id[$i],
							);
							
							if ($internal_tlhp_satker_id[$i] != '')
							{
								$data_satker['modified_by']       = $this->auth->user_id();
								$data_satker['modified_username'] = $this->auth->user_name();
								$data_satker['modified_on']       = date('Y-m-d H:i:s', time());
								$data_satker['deleted'] = 0;
								$this->db->where("id", $internal_tlhp_satker_id[$i]);
								$this->db->update("z_audit_internal_tlhp_satker", $data_satker);
							}
							else
							{
								$data_satker['created_by']       = $this->auth->user_id();
								$data_satker['created_username'] = $this->auth->user_name();
								$data_satker['created_on']       = date('Y-m-d H:i:s', time());
								$this->audit_internal_tlhp_satker_model->insert($data_satker);
							}
						}
					}
				}
				
				// Input Lampiran Tim Pelaksana Penugasan
				$this->save_lhp_lampiran($id, 'lampiran_pelaksana', 'TIM PELAKSANA', null);
				
				// Input Lampiran Bukti Serah Terima
				$this->save_lhp_lampiran($id, 'lampiran_serah_terima', 'BUKTI SERAH TERIMA', null);
				
				// Input Lampiran LHP
				$this->save_lhp_lampiran($id, 'lampiran_lhp', 'FILE LHP', null);
				
				Template::set_message('LHP berhasil di ubah', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_detail/' . base64_encode($id));
			} else {
				Template::set_message('LHP gagal di ubah', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/lhp');
			}
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_tlhp_model->insert($data);
			if ($hasil) {
				// Input Satker
				if (count($satker_id) > 0) {
					for ($i = 0; $i < count($satker_id); $i++) {
						$cek_satker = $this->audit_eksternal_model->cek_satker($satker_id[$i]);
						$data_satker[] = array(
							"internal_id" 		 => $internal_id,
							"internal_tlhp_id" => $hasil,
							"eselon_id"        => $cek_satker->esselon_id,
							"satker_id"        => $satker_id[$i],
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time())
						);
					}
					$this->audit_internal_tlhp_satker_model->insert_batch($data_satker);
				}
				
				// Input Lampiran Tim Pelaksana Penugasan
				$this->save_lhp_lampiran($hasil, 'lampiran_pelaksana', 'TIM PELAKSANA', null);
				
				// Input Lampiran Bukti Serah Terima
				$this->save_lhp_lampiran($hasil, 'lampiran_serah_terima', 'BUKTI SERAH TERIMA', null);
				
				// Input Lampiran LHP
				$this->save_lhp_lampiran($hasil, 'lampiran_lhp', 'FILE LHP', null);
				
				Template::set_message('LHP berhasil di simpan', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_detail/' . base64_encode($hasil));
			} else {
				Template::set_message('LHP gagal di simpan', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/lhp');
			}
		}
	}
	
	public function lhp_delete()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id = base64_decode($this->uri->segment(4));
		$data = array(
			'deleted' 		      => 1,
			'modified_by' 	 	  => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on' 	 	  => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_internal_tlhp", $data);
		if ($hasil) {
			Template::set_message('LHP berhasil di hapus', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/lhp');
			
		} else {
			Template::set_message('LHP gagal di hapus', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/lhp');
		}
	}
	
	public function save_lhp_lampiran($kode, $name, $kategori, $keterangan)
	{
		$uploaddir 	= './uploads/lampiran/tlhp/internal/';
		$upload		= false;
		foreach ($_FILES[$name]["error"] as $key => $error) {
			if ($error == UPLOAD_ERR_OK) {
				$tmp_name   = $_FILES[$name]["tmp_name"][$key];
				$nama_file  = time() . '_' . $_FILES[$name]["name"][$key];
				$size_file  = $_FILES[$name]["size"][$key];
				$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
				
				if (move_uploaded_file($tmp_name, $uploaddir . $nama_file)) {
					$upload = true;
					$data_lampiran = array(
						"kode"       => $kode,
						"kategori"   => $kategori,
						"keterangan" => $keterangan,
					);
					$data_lampiran['file_pendukung']   = $nama_file;
					$data_lampiran['file_ukuran']      = $size_file;
					$data_lampiran['file_tipe']        = strtolower($ext_file);
					$data_lampiran['created_by']       = $this->auth->user_id();
					$data_lampiran['created_username'] = $this->auth->user_name();
					$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
					$this->audit_internal_tlhp_lampiran_model->insert($data_lampiran);
				}
			}
		}
		return true;
	}
	
	public function lhp_lampiran_delete()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$lampiran_id = $this->input->post('id');
		$data = array(
			'deleted' 		    => 1,
			'modified_by' 	 	=> $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on' 	 	=> date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $lampiran_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_lampiran", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Lampiran berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Lampiran gagal dihapus';
		}
		die(json_encode($result));
	}
	
	public function lhp_detail()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id = base64_decode($this->uri->segment(4));
		$internal_tlhp_rekomendasi_id = base64_decode($this->uri->segment(5));

		$header = $this->audit_internal_tlhp_model->get_header_detail($id);
		Template::set('header', $header);
		
		$content_tl = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('content_tl', $content_tl);

		$jawaban60hari = $this->audit_internal_tlhp_model->get_jawaban_60_hari($id);
		Template::set('jawaban60hari', $jawaban60hari);
		
		Template::set('id', $id);
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('toolbar_title', 'Detail LHP Internal');
		Template::render('wide_simwas');
	}
	
	public function lhp_detail_profil()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id = base64_decode($this->uri->segment(4));
		$header = $this->audit_internal_tlhp_model->get_header_detail($id);
		Template::set('header', $header);
		Template::set('id', $id);
		Template::render();
	}
	
	public function lhp_detail_pemeriksaan()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id = base64_decode($this->uri->segment(4));
		$header = $this->audit_internal_tlhp_model->get_header_detail($id);
		Template::set('header', $header);
		
		$lampiran_tim_pelaksana = $this->audit_internal_tlhp_model->get_lampiran_list($id, 'TIM PELAKSANA');
		Template::set('lampiran_tim_pelaksana', $lampiran_tim_pelaksana);
		
		$lampiran_serah_terima = $this->audit_internal_tlhp_model->get_lampiran_list($id, 'BUKTI SERAH TERIMA');
		Template::set('lampiran_serah_terima', $lampiran_serah_terima);
		
		$lampiran_file_lhp = $this->audit_internal_tlhp_model->get_lampiran_list($id, 'FILE LHP');
		Template::set('lampiran_file_lhp', $lampiran_file_lhp);
		
		Template::set('id', $id);
		Template::render();
	}
	
	public function lhp_detail_list()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id 										 = base64_decode($this->uri->segment(4));
		$internal_tlhp_temuan_id = base64_decode($this->uri->segment(5));
		$jumlah_temuan 					 = COUNT($this->audit_internal_tlhp_model->get_temuan_list($id));
		$jumlah_rekomendasi 		 = COUNT($this->audit_internal_tlhp_model->get_rekomendasi_list($id, $internal_tlhp_temuan_id));
		Template::set('jumlah_temuan', $jumlah_temuan);
		Template::set('jumlah_rekomendasi', $jumlah_rekomendasi);
		Template::set('id', $id);
		Template::render();
	}
	
	public function lhp_detail_satker()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id = base64_decode($this->uri->segment(4));
		$satuan_kerja = $this->audit_internal_tlhp_model->get_satker_list($id);
		Template::set('satuan_kerja', $satuan_kerja);
		Template::set('id', $id);
		Template::render();
	}
	
	public function lhp_detail_temuan()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id = base64_decode($this->uri->segment(4));
		$temuan = $this->audit_internal_tlhp_model->get_temuan_list($id);
		Template::set('temuan', $temuan);
		Template::set('id', $id);
		Template::render();
	}
	
	public function lhp_detail_rekomendasi()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id = base64_decode($this->uri->segment(4));
		$internal_tlhp_temuan_id = base64_decode($this->uri->segment(5));
		$rekomendasi = $this->audit_internal_tlhp_model->get_rekomendasi_list($id, $internal_tlhp_temuan_id);
		Template::set('rekomendasi', $rekomendasi);
		Template::set('id', $id);
		Template::render();
	}
	
	public function lhp_detail_rekomendasi_list()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id = base64_decode($this->uri->segment(4));
		$rekomendasi = $this->audit_internal_tlhp_model->get_rekomendasi_list($id, 'ALL');
		Template::set('rekomendasi', $rekomendasi);
		Template::set('id', $id);
		Template::set('toolbar_title', 'Daftar Rekomendasi');
		Template::render();
	}
	
	public function lhp_detail_tindaklanjut()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id = base64_decode($this->uri->segment(4));
		
		$tindaklanjut = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('tindaklanjut', $tindaklanjut);
		
		$summary = $this->audit_internal_tlhp_model->get_tindaklanjut_list($internal_tlhp_rekomendasi_id);
		Template::set('summary', $summary);
		
		$status_temuan          = $this->get_status($tindaklanjut->status_temuan)['status'];
		$background_temuan      = $this->get_status($tindaklanjut->status_temuan)['background'];
		Template::set('status_temuan', $status_temuan);
		Template::set('background_temuan', $background_temuan);
		
		$status_rekomendasi     = $this->get_status($tindaklanjut->status_rekomendasi)['status'];
		$background_rekomendasi = $this->get_status($tindaklanjut->status_rekomendasi)['background'];
		Template::set('status_rekomendasi', $status_rekomendasi);
		Template::set('background_rekomendasi', $background_rekomendasi);
		
		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
		{
			$akses_manage_tl = true;
		}
		else
		{
			$satker_id = $this->audit_internal_tlhp_model->cek_obrik($this->auth->user_id());
			$eselon_id = $this->audit_internal_tlhp_model->cek_auditee($this->auth->user_id());
			if ($this->session->userdata('role_id') == 11)
			{
				// Eselon 1
				if ($eselon_id == $tindaklanjut->eselon_id)
				{
					$akses_manage_tl = true;
				}
				else
				{
					$akses_manage_tl = false;
				}
			}
			else if ($this->session->userdata('role_id') == 12)
			{
				// Satuan Kerja
				if ($satker_id == $tindaklanjut->satker_id)
				{
					$akses_manage_tl = true;
				}
				else
				{
					$akses_manage_tl = false;
				}
			}
			else
			{
				$akses_manage_tl = false;
			}
		}
		Template::set('akses_manage_tl', $akses_manage_tl);
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::render();
	}
	
	public function lhp_detail_tindaklanjut_list()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id = base64_decode($this->uri->segment(4));
		$rekomendasi  = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut_list($internal_tlhp_rekomendasi_id);
		Template::set('tindaklanjut', $tindaklanjut);
		Template::set('rekomendasi', $rekomendasi);
		
		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
		{
			$akses_manage_tl = true;
		}
		else
		{
			$satker_id = $this->audit_internal_tlhp_model->cek_obrik($this->auth->user_id());
			$eselon_id = $this->audit_internal_tlhp_model->cek_auditee($this->auth->user_id());
			if ($this->session->userdata('role_id') == 11)
			{
				// Eselon 1
				if ($eselon_id == $rekomendasi->eselon_id)
				{
					$akses_manage_tl = true;
				}
				else
				{
					$akses_manage_tl = false;
				}
			}
			else if ($this->session->userdata('role_id') == 12)
			{
				// Satuan Kerja
				if ($satker_id == $rekomendasi->satker_id)
				{
					$akses_manage_tl = true;
				}
				else
				{
					$akses_manage_tl = false;
				}
			}
			else
			{
				$akses_manage_tl = false;
			}
		}
		Template::set('akses_manage_tl', $akses_manage_tl);
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::render();
	}
	
	public function lhp_detail_tindaklanjut_komentar()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id = base64_decode($this->uri->segment(4));
		
		$result = $this->audit_internal_tlhp_model->get_tindaklanjut_komentar($internal_tlhp_tindaklanjut_id);
		Template::set('result', $result);
		Template::render();
	}
	
	public function lhp_manage_satker()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_id = base64_decode($this->uri->segment(4));
		$id               = base64_decode($this->uri->segment(5));
		
		$header = $this->audit_internal_tlhp_model->get_header_detail($internal_tlhp_id);
		Template::set('header', $header);
		
		$detail = $this->audit_internal_tlhp_model->get_satker_detail($id);
		Template::set('detail', $detail);
		
		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		Template::set('id', $id);
		Template::set('internal_tlhp_id', $internal_tlhp_id);
		Template::set('toolbar_title', 'Manage Satuan Kerja');
		Template::render();
	}
	
	public function lhp_manage_temuan()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_id = base64_decode($this->uri->segment(4));
		$id               = base64_decode($this->uri->segment(5));
		
		$header = $this->audit_internal_tlhp_model->get_header_detail($internal_tlhp_id);
		Template::set('header', $header);
		
		$detail = $this->audit_internal_tlhp_model->get_temuan_detail($id);
		Template::set('detail', $detail);
		
		$detail_kondisi = $this->audit_internal_tlhp_model->get_temuan_kksa_list($internal_tlhp_id, $id, 'KONDISI');
		Template::set('detail_kondisi', $detail_kondisi);
		
		$detail_kriteria = $this->audit_internal_tlhp_model->get_temuan_kksa_list($internal_tlhp_id, $id, 'KRITERIA');
		Template::set('detail_kriteria', $detail_kriteria);
		
		$detail_sebab = $this->audit_internal_tlhp_model->get_temuan_kksa_list($internal_tlhp_id, $id, 'SEBAB');
		Template::set('detail_sebab', $detail_sebab);
		
		$detail_akibat = $this->audit_internal_tlhp_model->get_temuan_kksa_list($internal_tlhp_id, $id, 'AKIBAT');
		Template::set('detail_akibat', $detail_akibat);
		
		$list_kelompok['0'] = 'Pilih Kelompok Temuan';
		$query_kelompok = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan WHERE deleted = 0  AND kategori = 'INTERNAL' ORDER BY kode")->result();
		foreach ($query_kelompok as $row) { $list_kelompok[$row->kode] = $row->kode.' - '.$row->nama; }
		Template::set('list_kelompok', $list_kelompok);
		
		if ($detail)
		{
			$list_kelompok_sub['0'] = 'Pilih Sub Kelompok Temuan';
			$query_kelompok = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan_sub WHERE deleted = 0  AND kategori = 'INTERNAL' AND kode_kelompok = '$detail->kode_kelompok' ORDER BY kode")->result();
			foreach ($query_kelompok as $row) { $list_kelompok_sub[$row->kode] = $row->kode.' - '.$row->nama; }
			Template::set('list_kelompok_sub', $list_kelompok_sub);
			
			$list_kelompok_sub_jenis['0'] = 'Pilih Jenis Kelompok Temuan';
			$query_kelompok = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan_jenis WHERE deleted = 0  AND kategori = 'INTERNAL' AND kode_kelompok = '$detail->kode_kelompok' AND kode_sub_kelompok = '$detail->kode_kelompok_sub' ORDER BY kode")->result();
			foreach ($query_kelompok as $row) { $list_kelompok_sub_jenis[$row->kode] = $row->kode.' - '.$row->nama; }
			Template::set('list_kelompok_sub_jenis', $list_kelompok_sub_jenis);
		}
		else
		{
			$list_kelompok_sub['0'] = 'Pilih Sub Kelompok Temuan';
			Template::set('list_kelompok_sub', $list_kelompok_sub);
			
			$list_kelompok_sub_jenis['0'] = 'Pilih Jenis Kelompok Temuan';
			Template::set('list_kelompok_sub_jenis', $list_kelompok_sub_jenis);
		}
		
		$list_penyebab[''] = 'Pilih Kode Penyebab';
        $query_penyebab = $this->db->query("SELECT * FROM z_parameter_pengawasan_penyebab WHERE deleted = 0 ORDER BY kode ASC")->result();
        foreach ($query_penyebab as $row) {
            $list_penyebab[$row->kode] = $row->kode . ' - ' . $row->keterangan;
        }
        Template::set('list_penyebab', $list_penyebab);

        Template::set('id', $id);
        Template::set('internal_tlhp_id', $internal_tlhp_id);
		Template::set('toolbar_title', 'Manage Temuan Pemeriksaan');
		Template::render();
	}
	
	public function lhp_manage_rekomendasi()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_id = base64_decode($this->uri->segment(4));
		$id               = base64_decode($this->uri->segment(5));
		
		$header = $this->audit_internal_tlhp_model->get_header_detail($internal_tlhp_id);
		Template::set('header', $header);
		
		$detail = $this->audit_internal_tlhp_model->get_rekomendasi_detail($id);
		Template::set('detail', $detail);
		
		if ($detail)
		{
			Template::set('tanggal_target', $detail->tanggal_target);
		}
		else
		{
			Template::set('tanggal_target', date('Y-m-d'));
		}
		
		$list_temuan['0'] = 'Pilih Temuan Pemeriksaan';
		$query_temuan = $this->db->query("SELECT a.* FROM z_audit_internal_tlhp_temuan a JOIN z_audit_internal_tlhp b ON a.internal_tlhp_id = b.id WHERE a.deleted = 0 AND b.deleted = 0 AND a.internal_tlhp_id = '$internal_tlhp_id' ORDER BY a.nomor ASC")->result();
		foreach ($query_temuan as $row) { $list_temuan[$row->id] = $row->nomor.' - '.$row->judul; }
		Template::set('list_temuan', $list_temuan);
		
		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT b.* FROM z_audit_internal_tlhp_satker a LEFT JOIN z_manajemen_auditee b ON a.satker_id = b.id WHERE a.deleted = 0 AND a.internal_tlhp_id = '$internal_tlhp_id' ORDER BY b.nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$list_kelompok['0'] = 'Pilih Kode Rekomendasi';
		$query_kelompok = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_rekomendasi WHERE deleted = 0  AND kategori = 'INTERNAL' ORDER BY kode")->result();
		foreach ($query_kelompok as $row) { $list_kelompok[$row->kode] = $row->kode.' - '.$row->keterangan; }
		Template::set('list_kelompok', $list_kelompok);
		
		Template::set('id', $id);
		Template::set('internal_tlhp_id', $internal_tlhp_id);
		Template::set('toolbar_title', 'Manage Rekomendasi');
		Template::render();
	}
	
	public function lhp_manage_rekomendasi_bypass()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id  = base64_decode($this->uri->segment(4));
		
		$detail = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('detail', $detail);
		
		$list_status_rekomendasi = array(
			'1' => 'Sesuai',
			'2' => 'Belum Sesuai',
			'3' => 'Belum Ditindaklanjuti',
			'4' => 'Tidak Dapat Ditindaklanjuti',
		);
		Template::set('list_status_rekomendasi', $list_status_rekomendasi);
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('toolbar_title', 'By Pass Rekomendasi');
		Template::render();
	}
	
	public function lhp_manage_rekomendasi_rekam_jejak()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_id 			  = base64_decode($this->uri->segment(4));
		$internal_tlhp_temuan_id 	  = base64_decode($this->uri->segment(5));
		$internal_tlhp_rekomendasi_id = base64_decode($this->uri->segment(6));
		
		$detail = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_rekam_jejak");
		$this->db->where("kategori IN('ESELON I','ESELON II','ESELON III / TIM KERJA','KPA','PPK','PPSPM','BENDAHARA PENERIMAAN','BENDAHARAN PENGELUARAN','PEJABAT PENGADAAN','PANITIA PENGADAAN')");
		$this->db->where("internal_tlhp_rekomendasi_id", $internal_tlhp_rekomendasi_id);
		$this->db->where("deleted", 0);
		$detail_terkait = $this->db->get()->result();
		Template::set('detail_terkait', $detail_terkait);
		
		$detail_pj = $this->audit_internal_tlhp_model->get_rekomendasi_kksa_list($internal_tlhp_rekomendasi_id, 'PJ');
		Template::set('detail_pj', $detail_pj);
		
		$detail_kondisi = $this->audit_internal_tlhp_model->get_rekomendasi_kksa_list($internal_tlhp_rekomendasi_id, 'KONDISI');
		Template::set('detail_kondisi', $detail_kondisi);
		
		$detail_kriteria = $this->audit_internal_tlhp_model->get_rekomendasi_kksa_list($internal_tlhp_rekomendasi_id, 'KRITERIA');
		Template::set('detail_kriteria', $detail_kriteria);
		
		$detail_sebab = $this->audit_internal_tlhp_model->get_rekomendasi_kksa_list($internal_tlhp_rekomendasi_id, 'SEBAB');
		Template::set('detail_sebab', $detail_sebab);
		
		$detail_akibat = $this->audit_internal_tlhp_model->get_rekomendasi_kksa_list($internal_tlhp_rekomendasi_id, 'AKIBAT');
		Template::set('detail_akibat', $detail_akibat);

		$list_terkait = array(
			"" 					 	 => "Pilih Posisi",
			"ESELON I" 				 => "ESELON I",
			"ESELON II" 			 => "ESELON II",
			"ESELON III / TIM KERJA" => "ESELON III / TIM KERJA",
			"KPA" 					 => "KPA",
			"PPK" 					 => "PPK",
			"PPSPM" 				 => "PPSPM",
			"BENDAHARA PENERIMAAN"   => "BENDAHARA PENERIMAAN",
			"BENDAHARAN PENGELUARAN" => "BENDAHARAN PENGELUARAN",
			"PEJABAT PENGADAAN" 	 => "PEJABAT PENGADAAN",
			"PANITIA PENGADAAN" 	 => "PANITIA PENGADAAN",
		);
		Template::set('list_terkait', $list_terkait);

		$list_pegawai['0'] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_rekam_jejak_master WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) {
			if ($row->satker != '') {
				$list_pegawai[$row->id] = $row->nama.' - '.$row->satker;
			} else {
				$list_pegawai[$row->id] = $row->nama;
			}
		}
		Template::set('list_pegawai', $list_pegawai);

		$list_sk['0'] = 'Pilih SK';
		$query_sk = $this->db->query("SELECT * FROM z_rekam_jejak_sk WHERE deleted = 0")->result();
		foreach ($query_sk as $row) {
			$list_sk[$row->id] = $row->nomor.' - '.$row->judul;
		}
		Template::set('list_sk', $list_sk);
		
		$list_kondisi['0'] = 'Pilih Kondisi';
		$query_kondisi = $this->db->query("SELECT * FROM z_audit_internal_tlhp_temuan_kksa WHERE deleted = 0 AND internal_tlhp_temuan_id = '$internal_tlhp_temuan_id' AND kategori = 'KONDISI'")->result();
		foreach ($query_kondisi as $row) {
			$list_kondisi[$row->id] = strip_tags($row->deskripsi);
		}
		Template::set('list_kondisi', $list_kondisi);
		
		$list_kriteria['0'] = 'Pilih Kriteria';
		$query_kriteria = $this->db->query("SELECT * FROM z_audit_internal_tlhp_temuan_kksa WHERE deleted = 0 AND internal_tlhp_temuan_id = '$internal_tlhp_temuan_id' AND kategori = 'KRITERIA'")->result();
		foreach ($query_kriteria as $row) {
			$list_kriteria[$row->id] = strip_tags($row->deskripsi);
		}
		Template::set('list_kriteria', $list_kriteria);
		
		$list_sebab['0'] = 'Pilih Sebab';
		$query_sebab = $this->db->query("SELECT * FROM z_audit_internal_tlhp_temuan_kksa WHERE deleted = 0 AND internal_tlhp_temuan_id = '$internal_tlhp_temuan_id' AND kategori = 'SEBAB'")->result();
		foreach ($query_sebab as $row) {
			$list_sebab[$row->id] = strip_tags($row->deskripsi);
		}
		Template::set('list_sebab', $list_sebab);
		
		$list_akibat['0'] = 'Pilih Akibat';
		$query_akibat = $this->db->query("SELECT * FROM z_audit_internal_tlhp_temuan_kksa WHERE deleted = 0 AND internal_tlhp_temuan_id = '$internal_tlhp_temuan_id' AND kategori = 'AKIBAT'")->result();
		foreach ($query_akibat as $row) {
			$list_akibat[$row->id] = strip_tags($row->deskripsi);
		}
		Template::set('list_akibat', $list_akibat);
		
		Template::set('internal_tlhp_id', $internal_tlhp_id);
		Template::set('internal_tlhp_temuan_id', $internal_tlhp_temuan_id);
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('toolbar_title', 'Mapping Rekam Jejak Rekomendasi <b>('.$detail->eselon_kode.' - '.$detail->satker_nama.')</b>');
		Template::render();
	}
	
	public function lhp_manage_tindaklanjut()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id  = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_id = base64_decode($this->uri->segment(5));
		
		$header = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('header', $header);
		
		$detail = $this->audit_internal_tlhp_model->get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id);
		Template::set('detail', $detail);

		$detail_penyetoran = $this->audit_internal_tlhp_model->get_tindaklanjut_penyetoran($internal_tlhp_tindaklanjut_id);
		Template::set('detail_penyetoran', $detail_penyetoran);

		if ($detail)
		{
			$tanggal = $detail->tanggal;
			$rencana_aksi_tanggal = $detail->rencana_aksi_tanggal;
		}
		else
		{
			$tanggal = date('Y-m-d');
			$rencana_aksi_tanggal = date('Y-m-d');
		}
		Template::set('tanggal', $tanggal);
		Template::set('rencana_aksi_tanggal', $rencana_aksi_tanggal);
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $internal_tlhp_tindaklanjut_id);
		Template::set('toolbar_title', 'Manage Tindak Lanjut');
		Template::render();
	}
	
	public function lhp_manage_tindaklanjut_bypass()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id  = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_id = base64_decode($this->uri->segment(5));
		
		$header = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('header', $header);
		
		$detail = $this->audit_internal_tlhp_model->get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id);
		Template::set('detail', $detail);
		
		$list_status_rekomendasi = array(
			'1' => 'Sesuai',
			'2' => 'Belum Sesuai',
			'3' => 'Belum Ditindaklanjuti',
			'4' => 'Tidak Dapat Ditindaklanjuti',
		);
		Template::set('list_status_rekomendasi', $list_status_rekomendasi);
		
		$list_status_tl = array(
			'0' => 'Draft',
			'1' => 'Diajukan Ke APIP',
			'2' => 'Verifikasi Oleh APIP',
			'3' => 'Dikembalikan Oleh APIP',
			'4' => 'Telah Ditetapkan Status TL',
			'5' => 'Proses Pengajuan Selesai',
		);
		Template::set('list_status_tl', $list_status_tl);
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $internal_tlhp_tindaklanjut_id);
		Template::set('toolbar_title', 'By Pass Tindak Lanjut');
		Template::render();
	}
	
	public function lhp_manage_tindaklanjut_reject()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id      = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_id     = base64_decode($this->uri->segment(5));
		$internal_tlhp_tindaklanjut_status = base64_decode($this->uri->segment(6));
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $internal_tlhp_tindaklanjut_id);
		Template::set('internal_tlhp_tindaklanjut_status', $internal_tlhp_tindaklanjut_status);
		Template::set('toolbar_title', 'Alasan Dikembalikan');
		Template::render();
	}
	
	public function lhp_manage_tindaklanjut_verifikasi()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id      = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_id     = base64_decode($this->uri->segment(5));
		$internal_tlhp_tindaklanjut_status = base64_decode($this->uri->segment(6));
		
		$header  = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('header', $header);
		
		$detail = $this->audit_internal_tlhp_model->get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id);
		Template::set('detail', $detail);
		
		$list_st['0'] = 'Pilih Surat Tugas Pemantauan';
		$query_st  = $this->audit_internal_tlhp_model->get_surat_tugas_pemantauan($header->inspektorat_id);
		foreach ($query_st as $row) {
			$list_st[$row->id] = $row->nomor_st.' - '.$row->judul;
		}
		Template::set('list_st', $list_st);
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $internal_tlhp_tindaklanjut_id);
		Template::set('internal_tlhp_tindaklanjut_status', $internal_tlhp_tindaklanjut_status);
		Template::set('toolbar_title', 'Verifikasi Pengajuan Tindak Lanjut');
		Template::render();
	}
	
	public function lhp_manage_tindaklanjut_penetapan()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id      = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_id     = base64_decode($this->uri->segment(5));
		
		$list_status = array(
			'1' => 'Sesuai',
			'2' => 'Belum Sesuai',
			'3' => 'Belum Ditindaklanjuti',
			'4' => 'Tidak Dapat Ditindaklanjuti',
		);
		Template::set('list_status', $list_status);
		
		$header  = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('header', $header);
		
		$summary = $this->audit_internal_tlhp_model->get_tindaklanjut_list($internal_tlhp_rekomendasi_id);
		Template::set('summary', $summary);
		
		$detail = $this->audit_internal_tlhp_model->get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id);
		Template::set('detail', $detail);
		
		$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut_list_prev($internal_tlhp_rekomendasi_id, $internal_tlhp_tindaklanjut_id);
		Template::set('tindaklanjut', $tindaklanjut);
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $internal_tlhp_tindaklanjut_id);
		Template::set('toolbar_title', 'Penetapan Status Rekomendasi');
		Template::render();
	}
	
	public function lhp_manage_tindaklanjut_detail_penetapan()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$pengawasan_posisi_id      						= base64_decode($this->uri->segment(4));
		$internal_tlhp_rekomendasi_id      		= base64_decode($this->uri->segment(5));
		$internal_tlhp_tindaklanjut_id     		= base64_decode($this->uri->segment(6));
		$internal_tlhp_tindaklanjut_detail_id = base64_decode($this->uri->segment(7));
		
		if ($pengawasan_posisi_id == 1)
		{
			$posisi_name = 'Ketua Tim';
		}
		else if ($pengawasan_posisi_id == 4)
		{
			$posisi_name = 'Anggota Tim';
		}
		else
		{
			$posisi_name = 'Pengendali Teknis/Mutu';
		}
		Template::set('posisi_name', $posisi_name);
		
		$list_status = array(
			'1' => 'Sesuai',
			'2' => 'Belum Sesuai',
			'3' => 'Belum Ditindaklanjuti',
			'4' => 'Tidak Dapat Ditindaklanjuti',
		);
		Template::set('list_status', $list_status);
		
		$header  = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('header', $header);
		
		$summary = $this->audit_internal_tlhp_model->get_tindaklanjut_list($internal_tlhp_rekomendasi_id);
		Template::set('summary', $summary);
		
		$detail = $this->audit_internal_tlhp_model->get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id);
		Template::set('detail', $detail);
		
		$rincian_tl = $this->audit_internal_tlhp_model->get_tindaklanjut_rinci_detail($internal_tlhp_tindaklanjut_detail_id);
		Template::set('rincian_tl', $rincian_tl);
		
		$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut_list_prev($internal_tlhp_rekomendasi_id, $internal_tlhp_tindaklanjut_id);
		Template::set('tindaklanjut', $tindaklanjut);
		
		$penetapan_at = $this->audit_internal_tlhp_model->get_penetapan_status_detail($internal_tlhp_tindaklanjut_id, 4);
		$penetapan_kt = $this->audit_internal_tlhp_model->get_penetapan_status_detail($internal_tlhp_tindaklanjut_id, 1);
		$penetapan_pt = $this->audit_internal_tlhp_model->get_penetapan_status_detail($internal_tlhp_tindaklanjut_id, 3);
		Template::set('penetapan_at', $penetapan_at);
		Template::set('penetapan_kt', $penetapan_kt);
		Template::set('penetapan_pt', $penetapan_pt);
		
		Template::set('pengawasan_posisi_id', $pengawasan_posisi_id);
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $internal_tlhp_tindaklanjut_id);
		Template::set('internal_tlhp_tindaklanjut_detail_id', $internal_tlhp_tindaklanjut_detail_id);
		Template::set('toolbar_title', 'Penetapan Status Rekomendasi');
		Template::render();
	}
	
	public function save_lhp_satker()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id 			              = $this->input->post('id');
		$internal_id 			      = $this->input->post('internal_id');
		$internal_tlhp_id 			= $this->input->post('internal_tlhp_id');
		$satker_id 			        = $this->input->post('satker_id');
		$pimpinan 			        = $this->input->post('pimpinan');
		$kpa 			              = $this->input->post('kpa');
		$ppk 			              = $this->input->post('ppk');
		$panitia_pengadaan 			= $this->input->post('panitia_pengadaan');
		$pejabat_pengadaan 			= $this->input->post('pejabat_pengadaan');
		$tim_penerima_pekerjaan = $this->input->post('tim_penerima_pekerjaan');
		$pengelolaan_bmn 			  = $this->input->post('pengelolaan_bmn');
		$keterangan 			      = $this->input->post('keterangan');
		
		$cek_satker             = $this->audit_eksternal_model->cek_satker($satker_id);
		
		$data = array(
			'internal_id'            => $internal_id,
			'internal_tlhp_id'       => $internal_tlhp_id,
			'eselon_id'              => $cek_satker->esselon_id,
			'satker_id'              => $satker_id,
			'pimpinan'               => $pimpinan,
			'kpa'                    => $kpa,
			'ppk'                    => $ppk,
			'panitia_pengadaan'      => $panitia_pengadaan,
			'pejabat_pengadaan'      => $pejabat_pengadaan,
			'tim_penerima_pekerjaan' => $tim_penerima_pekerjaan,
			'pengelolaan_bmn'        => $pengelolaan_bmn,
		);
		
		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_tlhp_satker", $data);
			
			$lampiran_id = $id;
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_tlhp_satker_model->insert($data);
			
			$lampiran_id = $hasil;
		}
		
		if ($hasil) {
			// Input Lampiran Satker
			$this->save_lhp_lampiran($lampiran_id, 'files', 'LAMPIRAN SATKER', $keterangan);
			
			$result['status'] = 'success';
			$result['msg']    = 'Data satuan kerja berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data satuan kerja gagal disimpan';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_temuan()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id 			         = $this->input->post('id');
		$internal_id 			 = $this->input->post('internal_id');
		$internal_tlhp_id        = $this->input->post('internal_tlhp_id');
		$nomor 			         = $this->input->post('nomor');
		$kode_kelompok 			 = $this->input->post('kode_kelompok');
		$kode_kelompok_sub 		 = $this->input->post('kode_kelompok_sub');
		$kode_kelompok_sub_jenis = $this->input->post('kode_kelompok_sub_jenis');
		$judul 			         = $this->input->post('judul');
		$kondisi                 = $this->input->post('kondisi');
        $kriteria                            = $this->input->post('kriteria');
        $kode_penyebab                   = $this->input->post('kode_penyebab');
        $sebab                           = $this->input->post('sebab');
        $akibat                              = $this->input->post('akibat');
		$nilai                   = (float)str_replace('.', '', $this->input->post('nilai'));
		$nilai_tgr               = (float)str_replace('.', '', $this->input->post('nilai_tgr'));
		$nilai_nontgr            = (float)str_replace('.', '', $this->input->post('nilai_nontgr'));
		
		$data = array(
			'internal_id'             => $internal_id,
			'internal_tlhp_id'        => $internal_tlhp_id,
			'nomor'                   => $nomor,
			'kode_kelompok'           => $kode_kelompok,
			'kode_kelompok_sub'       => $kode_kelompok_sub,
			'kode_kelompok_sub_jenis' => $kode_kelompok_sub_jenis,
			'judul'                   => $judul,
			'nilai'                   => $nilai,
			'nilai_tgr'               => $nilai_tgr,
			'nilai_nontgr'            => $nilai_nontgr,
		);
		
		if (trim($kondisi) != '') { $data['kondisi'] = $kondisi; }
		if (trim($kriteria) != '') { $data['kriteria'] = $kriteria; }
		if (trim($sebab) != '') { $data['sebab'] = $sebab; }
        if ($kode_penyebab !== null && $kode_penyebab !== '') { $data['kode_penyebab'] = $kode_penyebab; }
        if (trim($akibat) != '') { $data['akibat'] = $akibat; }
		
		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_tlhp_temuan", $data);
			$internal_tlhp_temuan_id = $id;
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_tlhp_temuan_model->insert($data);
			$internal_tlhp_temuan_id = $hasil;
		}
		
		if ($hasil) {
			$this->save_lhp_temuan_kksa($internal_tlhp_temuan_id);
			$result['status'] = 'success';
			$result['msg']    = 'Data temuan berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data temuan gagal disimpan';
		}
		
		die(json_encode($result));
	}
	
        public function save_lhp_temuan_kksa($internal_tlhp_temuan_id)
        {
                $this->auth->restrict('Tlhp.Internal.Lhp');
                $kksa_id          = $this->input->post('kksa_id');
                $kategori         = $this->input->post('kategori');
                $kode_penyebab    = $this->input->post('kode_penyebab');
                $internal_tlhp_id = $this->input->post('internal_tlhp_id');
                $deskripsi        = $this->input->post('deskripsi');
                $jumlah_data      = is_array($deskripsi) ? count($deskripsi) : 0;
                if ($jumlah_data > 0) {

                        $this->db->select("*", false);
                        $this->db->from("z_audit_internal_tlhp_temuan_kksa");
                        $this->db->where("internal_tlhp_id", $internal_tlhp_id);
                        $this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
                        $this->db->where("deleted", 0);
                        $cek = $this->db->get()->row();
                        if ($cek)
                        {
                                $data_delete['deleted'] = 1;
                                $this->db->where("internal_tlhp_id", $internal_tlhp_id);
                                $this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
                                $hapus = $this->db->update("z_audit_internal_tlhp_temuan_kksa", $data_delete);
                                if ($hapus)
                                {
                                        for ($a = 0; $a < $jumlah_data; $a++)
                                        {
                                                $kp = ($kategori[$a] == 'SEBAB' && isset($kode_penyebab[$a]) && $kode_penyebab[$a] !== '')
                                                        ? $kode_penyebab[$a]
                                                        : null;

                                                $data = array(
                                                        "kategori"                => $kategori[$a],
                                                        "kode_penyebab"           => $kp,
                                                        "internal_tlhp_id"        => $internal_tlhp_id,
                                                        "internal_tlhp_temuan_id" => $internal_tlhp_temuan_id,
                                                        "deskripsi"               => $deskripsi[$a],
                                                );

                                                if ($kksa_id[$a] != '')
                                                {
                                                        $data['modified_by']       = $this->auth->user_id();
                                                        $data['modified_username'] = $this->auth->user_name();
                                                        $data['modified_on']       = date('Y-m-d H:i:s', time());
                                                        $data['deleted'] = 0;
                                                        $this->db->where("id", $kksa_id[$a]);
                                                        $this->db->update("z_audit_internal_tlhp_temuan_kksa", $data);
                                                }
                                                else
                                                {
                                                        $data['created_by']       = $this->auth->user_id();
                                                        $data['created_username'] = $this->auth->user_name();
                                                        $data['created_on']       = date('Y-m-d H:i:s', time());
                                                        $this->audit_internal_tlhp_temuan_kksa_model->insert($data);
                                                }
                                        }
                                }
                        }
                        else
                        {
                                for ($a = 0; $a < $jumlah_data; $a++)
                                {
                                        $kp = ($kategori[$a] == 'SEBAB' && isset($kode_penyebab[$a]) && $kode_penyebab[$a] !== '')
                                                ? $kode_penyebab[$a]
                                                : null;

                                        $data[] = array(
                                                "kategori"                => $kategori[$a],
                                                "kode_penyebab"           => $kp,
                                                "internal_tlhp_id"        => $internal_tlhp_id,
                                                "internal_tlhp_temuan_id" => $internal_tlhp_temuan_id,
                                                "deskripsi"               => $deskripsi[$a],
                                                "created_by"              => $this->auth->user_id(),
                                                "created_username"        => $this->auth->user_name(),
                                                "created_on"              => date('Y-m-d H:i:s', time()),
                                        );
                                }
                                $this->audit_internal_tlhp_temuan_kksa_model->insert_batch($data);
                        }

                        return true;
                } else {
                        return true;
                }
        }


	
	public function save_lhp_rekomendasi()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id 			               = $this->input->post('id');
		$internal_id 			       = $this->input->post('internal_id');
		$internal_tlhp_id        = $this->input->post('internal_tlhp_id');
		$internal_tlhp_temuan_id = $this->input->post('internal_tlhp_temuan_id');
		$satker_id 			         = $this->input->post('satker_id');
		$nomor 			      			 = $this->input->post('nomor');
		$rekomendasi_deskripsi 	 = $this->input->post('rekomendasi_deskripsi');
		$kode_kelompok 	 				 = $this->input->post('kode_kelompok');
		$pic 			      				 = $this->input->post('pic');
		$tanggal_target 			   = $this->input->post('tanggal_target');
		$nilai                   = (float)str_replace('.', '', $this->input->post('nilai'));
		$nilai_tgr               = (float)str_replace('.', '', $this->input->post('nilai_tgr'));
		$nilai_nontgr            = (float)str_replace('.', '', $this->input->post('nilai_nontgr'));
		
		$cek_satker = $this->audit_eksternal_model->cek_satker($satker_id);
		
		if (trim($tanggal_target) == '') { $tanggal_target = null; }
		
		$data = array(
			'internal_id'     			  => $internal_id,
			'internal_tlhp_id'        => $internal_tlhp_id,
			'internal_tlhp_temuan_id' => $internal_tlhp_temuan_id,
			'eselon_id' 							=> $cek_satker->esselon_id,
			'satker_id' 							=> $satker_id,
			'nomor'            				=> $nomor,
			'rekomendasi_deskripsi'   => $rekomendasi_deskripsi,
			'kode_kelompok'   				=> $kode_kelompok,
			'pic'          						=> $pic,
			'tanggal_target'          => $tanggal_target,
			'nilai'                   => $nilai,
			'nilai_tgr'               => $nilai_tgr,
			'nilai_nontgr'            => $nilai_nontgr,
			'belum_tl'            	  => $nilai,
		);
		
		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_tlhp_rekomendasi_satker", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_tlhp_rekomendasi_satker_model->insert($data);
		}
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Data rekomendasi berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data rekomendasi gagal disimpan';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_rekomendasi_rekam_jejak()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id                    		  = $this->input->post('id');
		$kategori              		  = $this->input->post('kategori');
		$internal_tlhp_rekomendasi_id = $this->input->post('internal_tlhp_rekomendasi_id');
		$internal_tlhp_kksa_id 		  = $this->input->post('internal_tlhp_kksa_id');
		$pegawai_id     	   		  = $this->input->post('pegawai_id');
		$nama 			 	   		  = $this->input->post('nama');
		$jabatan 			   		  = $this->input->post('jabatan');
		$sk_id 			   	   		  = $this->input->post('sk_id');
		$keterangan 		   		  = $this->input->post('keterangan');
		$tanggal_awal 	       		  = $this->input->post('tanggal_awal');
		$tanggal_akhir 	       		  = $this->input->post('tanggal_akhir');
		$jumlah_data		   		  = COUNT($internal_tlhp_kksa_id);
		
		if ($jumlah_data > 0) {
			
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_tlhp_rekam_jejak");
			$this->db->where("internal_tlhp_rekomendasi_id", $internal_tlhp_rekomendasi_id);
			$this->db->where("deleted", 0);
			$cek = $this->db->get()->row();
			if ($cek)
			{
				$data_delete['deleted'] = 1;
				$this->db->where("internal_tlhp_rekomendasi_id", $internal_tlhp_rekomendasi_id);
				$hapus = $this->db->update("z_audit_internal_tlhp_rekam_jejak", $data_delete);
				if ($hapus)
				{
					for ($a=0; $a < $jumlah_data; $a++)
					{
						if ($tanggal_awal[$a] == '') { $tanggal_awal[$a] = null; }
						if ($tanggal_akhir[$a] == '') { $tanggal_akhir[$a] = null; }
						
						$data = array(
							"internal_tlhp_rekomendasi_id" => $internal_tlhp_rekomendasi_id,
							"internal_tlhp_kksa_id"        => $internal_tlhp_kksa_id[$a],
							"kategori"           		   => $kategori[$a],
							"pegawai_id"           		   => $pegawai_id[$a],
							"nama"           			   => $nama[$a],
							"jabatan"           		   => $jabatan[$a],
							"sk_id"           			   => $sk_id[$a],
							"keterangan"           		   => $keterangan[$a],
							"tanggal_awal"          	   => $tanggal_awal[$a],
							"tanggal_akhir"         	   => $tanggal_akhir[$a],
						);
						
						if ($id[$a] != '')
						{
							$data['modified_by']       = $this->auth->user_id();
							$data['modified_username'] = $this->auth->user_name();
							$data['modified_on']       = date('Y-m-d H:i:s', time());
							$data['deleted'] = 0;
							$this->db->where("id", $id[$a]);
							$this->db->update("z_audit_internal_tlhp_rekam_jejak", $data);
						}
						else
						{
							$data['created_by']       = $this->auth->user_id();
							$data['created_username'] = $this->auth->user_name();
							$data['created_on']       = date('Y-m-d H:i:s', time());
							$this->audit_internal_tlhp_rekam_jejak_model->insert($data);
						}
					}
				}
			}
			else
			{
				for ($a=0; $a < $jumlah_data; $a++)
				{
					if ($tanggal_awal[$a] == '') { $tanggal_awal[$a] = null; }
					if ($tanggal_akhir[$a] == '') { $tanggal_akhir[$a] = null; }
					
					$data[] = array(
						"internal_tlhp_rekomendasi_id" => $internal_tlhp_rekomendasi_id,
						"internal_tlhp_kksa_id" 	   => $internal_tlhp_kksa_id[$a],
						"kategori"           		   => $kategori[$a],
						"pegawai_id"           		   => $pegawai_id[$a],
						"nama"           			   => $nama[$a],
						"jabatan"           		   => $jabatan[$a],
						"sk_id"           			   => $sk_id[$a],
						"keterangan"           		   => $keterangan[$a],
						"tanggal_awal"          	   => $tanggal_awal[$a],
						"tanggal_akhir"         	   => $tanggal_akhir[$a],
						"created_by"            	   => $this->auth->user_id(),
						"created_username"      	   => $this->auth->user_name(),
						"created_on"            	   => date('Y-m-d H:i:s', time()),
					);
				}
				$this->audit_internal_tlhp_rekam_jejak_model->insert_batch($data);
			}
			
			$hasil = true;
		} else {
			$hasil = false;
		}
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Data rekomendasi berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data rekomendasi gagal disimpan';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_rekomendasi_bypass()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id  = $this->input->post('internal_tlhp_rekomendasi_id');
		$status_rekomendasi 			   	 = $this->input->post('status_rekomendasi');
		
		$sesuai  			  							 = (float)str_replace('.', '', $this->input->post('sesuai'));
		$belum_sesuai  							   = (float)str_replace('.', '', $this->input->post('belum_sesuai'));
		$belum_tl  			  						 = (float)str_replace('.', '', $this->input->post('belum_tl'));
		$tidak_dapat_tl    				     = (float)str_replace('.', '', $this->input->post('tidak_dapat_tl'));
		
		$data = array(
			'sesuai'                 => $sesuai,
			'belum_sesuai'           => $belum_sesuai,
			'belum_tl'               => $belum_tl,
			'tidak_dapat_tl'         => $tidak_dapat_tl,
			'modified_by'            => $this->auth->user_id(),
			'modified_username'      => $this->auth->user_name(),
			'modified_on'            => date('Y-m-d H:i:s', time()),
		);
		
		$this->db->where("id", $internal_tlhp_rekomendasi_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_rekomendasi_satker", $data);
		if ($hasil) {
			$this->update_status_rekomendasi($internal_tlhp_rekomendasi_id, $status_rekomendasi);
			$result['status'] = 'success';
			$result['msg']    = 'Rekomendasi berhasil di by pass';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Rekomendasi gagal di by pass, Silahkan Dicoba Kembali';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_tindaklanjut()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id 			              = $this->input->post('id');
		$internal_id 			      = $this->input->post('internal_id');
		$internal_tlhp_id             = $this->input->post('internal_tlhp_id');
		$internal_tlhp_temuan_id      = $this->input->post('internal_tlhp_temuan_id');
		$internal_tlhp_rekomendasi_id = $this->input->post('internal_tlhp_rekomendasi_id');
		$deskripsi 			          = $this->input->post('deskripsi');
		$rencana_aksi 			      = $this->input->post('rencana_aksi');
		$tanggal 	 				  = $this->input->post('tanggal');
		$rencana_aksi_tanggal 		  = $this->input->post('rencana_aksi_tanggal');
		$nilai                        = (float)str_replace('.', '', $this->input->post('nilai'));
		$keterangan_lampiran   		  = $this->input->post('keterangan_lampiran');
		
		$penyetoran_id   		      = $this->input->post('penyetoran_id');
		$bukti_nomor   		          = $this->input->post('bukti_nomor');
		$bukti_tanggal   		      = $this->input->post('bukti_tanggal');
		$nilai_setoran      		  = str_replace('.', '', $this->input->post('nilai_setoran'));
		$jumlah_setoran   		      = COUNT($bukti_nomor);

		$cek_rekomendasi = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		if ($cek_rekomendasi)
		{
			if ($tanggal == '') { $tanggal = null; } else { $tanggal = $tanggal; }
			if ($rencana_aksi_tanggal == '') { $rencana_aksi_tanggal = null; } else { $rencana_aksi_tanggal = $rencana_aksi_tanggal; }

			$data = array(
				'internal_id' 	 	 	  	   => $internal_id,
				'internal_tlhp_id' 	 	  	   => $internal_tlhp_id,
				'internal_tlhp_temuan_id' 	   => $internal_tlhp_temuan_id,
				'internal_tlhp_rekomendasi_id' => $internal_tlhp_rekomendasi_id,
				'tanggal' 		 	 	  	   => $tanggal,
				'deskripsi' 		 	 	   => $deskripsi,
				'rencana_aksi' 		 	 	   => $rencana_aksi,
				'rencana_aksi_tanggal' 		   => $rencana_aksi_tanggal,
				'nilai' 		 	 	  	   => $nilai,
				'belum_tl' 		 	 	  	   => $nilai,
			);
			
			if ($id != '') {
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);

				$tindaklanjut_id = $id;
			} else {
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_internal_tlhp_tindaklanjut_model->insert($data);
				$tindaklanjut_id = $hasil;
				if ($hasil)
				{
					// Input Lampiran Bukti Tindak Lanjut
					$this->save_lhp_lampiran($hasil, 'lampiran_bukti', 'TINDAKLANJUT', $keterangan_lampiran);
					
					if ($cek_rekomendasi->status == 2)
					{
						$status_tl 		= $cek_rekomendasi->status;
						$belum_sesuai = $cek_rekomendasi->belum_sesuai * 1;
						
						if ($belum_sesuai > 0)
						{
							$data_tl['belum_tl'] 	   = 0;
							$data_tl['belum_sesuai'] = $belum_sesuai;
						}
					}
					else
					{
						$status_tl = $cek_rekomendasi->status;
					}
					
					$data_tl['status_tl'] = $status_tl;
					$this->db->where("id", $hasil);
					$this->db->update("z_audit_internal_tlhp_tindaklanjut", $data_tl);
					
					$this->update_status_rekomendasi($internal_tlhp_rekomendasi_id, $status_tl);
					
					Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($hasil), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah ditambahkan'), base64_encode(''));
				}
			}
		}
		
		if ($id != '') {
			$result['id'] = $id;
		} else {
			$result['id'] = $hasil;
		}
		
		if ($hasil) {
			// Input NTPN JIKA ADA
			if ($jumlah_setoran > 0) {
				$this->db->select("*", false);
				$this->db->from("z_audit_internal_tlhp_tindaklanjut_penyetoran");
				$this->db->where("internal_tlhp_tindaklanjut_id", $tindaklanjut_id);
				$this->db->where("deleted", 0);
				$cek = $this->db->get()->row();
				if ($cek) {
					$data_delete['deleted'] = 1;
					$this->db->where("internal_tlhp_tindaklanjut_id", $tindaklanjut_id);
					$hapus = $this->db->update("z_audit_internal_tlhp_tindaklanjut_penyetoran", $data_delete);
					if ($hapus) {
						for ($a=0; $a < $jumlah_setoran; $a++) {
							if ($bukti_tanggal[$a] == '') { $bukti_tanggal[$a] = null; }
							$data_penyetoran = array(
								'internal_tlhp_id' 	 	  	    => $internal_tlhp_id,
								'internal_tlhp_temuan_id' 	    => $internal_tlhp_temuan_id,
								'internal_tlhp_rekomendasi_id'  => $internal_tlhp_rekomendasi_id,
								"internal_tlhp_tindaklanjut_id" => $tindaklanjut_id,
								"nilai_setoran"           	    => $nilai_setoran[$a] ,
								"bukti_nomor"          	        => $bukti_nomor[$a],
								"bukti_tanggal"          	    => $bukti_tanggal[$a],
							);
							
							if ($penyetoran_id[$a] != '') {
								$data_penyetoran['modified_by']       = $this->auth->user_id();
								$data_penyetoran['modified_username'] = $this->auth->user_name();
								$data_penyetoran['modified_on']       = date('Y-m-d H:i:s', time());
								$data_penyetoran['deleted'] = 0;
								$this->db->where("id", $penyetoran_id[$a]);
								$this->db->update("z_audit_internal_tlhp_tindaklanjut_penyetoran", $data_penyetoran);
							} else {
								$data_penyetoran['created_by']       = $this->auth->user_id();
								$data_penyetoran['created_username'] = $this->auth->user_name();
								$data_penyetoran['created_on']       = date('Y-m-d H:i:s', time());
								$this->audit_internal_tlhp_tindaklanjut_penyetoran_model->insert($data_penyetoran);
							}
						}
					}
				} else {
					for ($a=0; $a < $jumlah_setoran; $a++) {
						if ($bukti_tanggal[$a] == '') { $bukti_tanggal[$a] = null; }
						$data_penyetoran[] = array(
							'internal_tlhp_id' 	 	  	    => $internal_tlhp_id,
							'internal_tlhp_temuan_id' 	    => $internal_tlhp_temuan_id,
							'internal_tlhp_rekomendasi_id'  => $internal_tlhp_rekomendasi_id,
							"internal_tlhp_tindaklanjut_id" => $tindaklanjut_id,
							"nilai_setoran"           	    => $nilai_setoran[$a] ,
							"bukti_nomor"          	        => $bukti_nomor[$a],
							"bukti_tanggal"          	    => $bukti_tanggal[$a],
							"created_by"            	    => $this->auth->user_id(),
							"created_username"      	    => $this->auth->user_name(),
							"created_on"            	    => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_tlhp_tindaklanjut_penyetoran_model->insert_batch($data_penyetoran);
				}
				
				$hasil = true;
			} else {
				$hasil = false;
			}

			$result['status'] = 'success';
			$result['msg']    = 'Data tindak lanjut berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data tindak lanjut gagal disimpan';
		}
		
		die(json_encode($result));
	}
	
	public function closing_lhp_tindaklanjut()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id  = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_id = base64_decode($this->uri->segment(5));
		
		$rekomendasi  = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id);
		
		if ($tindaklanjut)
		{
			$status  			  = $tindaklanjut->status_tl;
			$sesuai  			  = $tindaklanjut->sesuai * 1;
			$belum_sesuai  	= $tindaklanjut->belum_sesuai * 1;
			$belum_tl  			= $tindaklanjut->belum_tl * 1;
			$tidak_dapat_tl = $tindaklanjut->tidak_dapat_tl * 1;
			
			$summary_tl = $this->audit_internal_tlhp_model->get_tindaklanjut_summary($internal_tlhp_rekomendasi_id);
			if ($summary_tl) {
				$sesuai_rekomendasi = $summary_tl->sesuai * 1;
			} else {
				$sesuai_rekomendasi = 0;
			}
			
			$data_rekomendasi = array(
				"sesuai"		        => $sesuai_rekomendasi,
				"belum_sesuai"      => $belum_sesuai,
				"belum_tl"	        => $belum_tl,
				"tidak_dapat_tl"    => $tidak_dapat_tl,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $internal_tlhp_rekomendasi_id);
			$hasil_rekomendasi = $this->db->update("z_audit_internal_tlhp_rekomendasi_satker", $data_rekomendasi);
			if ($hasil_rekomendasi) {
				$this->update_status_rekomendasi($internal_tlhp_rekomendasi_id, $status);
				
				$data_tl = array(
					'status'            => 5,
					'modified_by'       => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on'       => date('Y-m-d H:i:s', time()),
				);
				$this->db->where("id", $internal_tlhp_tindaklanjut_id);
				$this->db->update("z_audit_internal_tlhp_tindaklanjut", $data_tl);
				
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah ditutup'), base64_encode(''));
				$result['status'] = 'success';
				$result['msg']    = 'Data tindak lanjut berhasil diclosing';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Data tindak lanjut gagal diclosing';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Data tindak lanjut tidak tersedia';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_tindaklanjut_lampiran()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id = $this->input->post('internal_tlhp_tindaklanjut_id');
		$keterangan_lampiran   		   = $this->input->post('keterangan_lampiran');
		
		// Input Lampiran Bukti Tindak Lanjut
		$hasil = $this->save_lhp_lampiran($internal_tlhp_tindaklanjut_id, 'lampiran_bukti', 'TINDAKLANJUT', $keterangan_lampiran);
		
		if ($hasil) {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'success';
			$result['msg']    = 'Data tindak lanjut berhasil disimpan';
		} else {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'error';
			$result['msg']    = 'Data tindak lanjut gagal disimpan';
		}
		
		die(json_encode($result));
	}

	public function save_verifikator_tindaklanjut_lampiran()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id = $this->input->post('internal_tlhp_tindaklanjut_id');
		$keterangan_lampiran   	       = $this->input->post('keterangan_lampiran');
		
		// Input Lampiran Bukti Tindak Lanjut
		$hasil = $this->save_lhp_lampiran($internal_tlhp_tindaklanjut_id, 'lampiran_verifikator', 'VERIFIKASI_TL', $keterangan_lampiran);
		
		if ($hasil) {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'success';
			$result['msg']    = 'Data tindak lanjut berhasil disimpan';
		} else {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'error';
			$result['msg']    = 'Data tindak lanjut gagal disimpan';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_tindaklanjut_komentar()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id  = $this->input->post('internal_tlhp_rekomendasi_id');
		$internal_tlhp_tindaklanjut_id = $this->input->post('internal_tlhp_tindaklanjut_id');
		$komentar 	          				 = $this->input->post('komentar');
		
		if (trim($komentar) != '') {
			$hasil = Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('DETAIL TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Komentar Detail Tindak Lanjut Hasil Pengawasan'), base64_encode($komentar), base64_encode(''));
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Komentar berhasil disimpan';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Komentar gagal disimpan';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Komentar tidak boleh kosong';
		}
		die(json_encode($result));
	}
	
	public function save_lhp_tindaklanjut_status()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id     = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_status = base64_decode($this->uri->segment(5));
		
		if ($internal_tlhp_tindaklanjut_status == 1)
		{
			$msg_notif    = 'diajukan';
			$msg_komentar = 'Tindak lanjut telah diajukan';
		}
		else if ($internal_tlhp_tindaklanjut_status == 2)
		{
			$msg_notif    = 'diverifikasi';
			$msg_komentar = 'Tindak lanjut telah diverifikasi';
		}
		else if ($internal_tlhp_tindaklanjut_status == 3)
		{
			$msg_notif    = 'dikembalikan';
			$msg_komentar = 'Tindak lanjut telah dikembalikan';
		}
		else
		{
			$msg_notif    = '';
			$msg_komentar = '';
		}

		// cek apakah penyetoran sudah ada
		$lanjut = true;
		if ($internal_tlhp_tindaklanjut_status == 1) {
			$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id);
			$rekomendasi  = $this->audit_internal_tlhp_model->get_rekomendasi_detail($tindaklanjut->internal_tlhp_rekomendasi_id);
			if ($rekomendasi->kode_kelompok == 1) {
				$penyetoran = $this->audit_internal_tlhp_model->get_tindaklanjut_penyetoran($internal_tlhp_tindaklanjut_id);
				if ($penyetoran) {
					$cek_bukti = $this->audit_internal_tlhp_model->get_tindaklanjut_penyetoran_bukti($internal_tlhp_tindaklanjut_id);
					if ($cek_bukti) {
						$lanjut = false;
					}
				} else {
					$lanjut = false;
				}
			}
		}
		
		if ($lanjut == false) {
			$result['id']         = $internal_tlhp_tindaklanjut_id;
			$result['penyetoran'] = true;
			$result['status']     = 'error';
			$result['msg']        = 'Data tindak lanjut gagal '.$msg_notif.' karena penyetoran belum dilakukan';
		} else {
			$data = array(
				'status'            => $internal_tlhp_tindaklanjut_status,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $internal_tlhp_tindaklanjut_id);
			$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
			if ($hasil) {
				$result['id']         = $internal_tlhp_tindaklanjut_id;
				$result['penyetoran'] = false;
				$result['status']     = 'success';
				$result['msg']        = 'Data tindak lanjut berhasil '.$msg_notif;
				
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode($msg_komentar), base64_encode(''));
				
			} else {
				$result['id']         = $internal_tlhp_tindaklanjut_id;
				$result['penyetoran'] = false;
				$result['status']     = 'error';
				$result['msg']        = 'Data tindak lanjut gagal '.$msg_notif;
			}
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_tindaklanjut_reject()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id      = $this->input->post('internal_tlhp_tindaklanjut_id');
		$internal_tlhp_tindaklanjut_status  = $this->input->post('internal_tlhp_tindaklanjut_status');
		$catatan                            = $this->input->post('catatan');
		
		$data = array(
			'status'            => $internal_tlhp_tindaklanjut_status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $internal_tlhp_tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		
		if ($hasil) {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'success';
			$result['msg']    = 'Data tindak lanjut berhasil dikembalikan';
			
			if (trim($catatan) != '') {
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah dikembalikan'.' ('.$catatan.')'), base64_encode(''));
			} else {
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah dikembalikan'), base64_encode(''));
			}
			
		} else {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'error';
			$result['msg']    = 'Data tindak lanjut gagal dikembalikan';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_tindaklanjut_verifikasi()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id      = $this->input->post('internal_tlhp_tindaklanjut_id');
		$internal_tlhp_tindaklanjut_status  = $this->input->post('internal_tlhp_tindaklanjut_status');
		$internal_st_id                     = $this->input->post('internal_st_id');
		$catatan                            = $this->input->post('catatan');
		
		$data = array(
			'internal_st_id'    => $internal_st_id,
			'status'            => $internal_tlhp_tindaklanjut_status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $internal_tlhp_tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		
		if ($hasil) {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'success';
			$result['msg']    = 'Data tindak lanjut berhasil diverifikasi';
			
			if (trim($catatan) != '') {
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah diverifikasi'.' ('.$catatan.')'), base64_encode(''));
			} else {
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah diverifikasi'), base64_encode(''));
			}
			
		} else {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'error';
			$result['msg']    = 'Data tindak lanjut gagal diverifikasi';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_tindaklanjut_penetapan()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id = $this->input->post('internal_tlhp_tindaklanjut_id');
		$internal_tlhp_rekomendasi_id  = $this->input->post('internal_tlhp_rekomendasi_id');
		$catatan_apip 		   		   = $this->input->post('catatan_apip');
		$status_tl 			   		   = $this->input->post('status_tl');
		
		$sesuai  			  	       = (float)str_replace('.', '', $this->input->post('sesuai'));
		$belum_sesuai  				   = (float)str_replace('.', '', $this->input->post('belum_sesuai'));
		$belum_tl  			  		   = (float)str_replace('.', '', $this->input->post('belum_tl'));
		$tidak_dapat_tl    			   = (float)str_replace('.', '', $this->input->post('tidak_dapat_tl'));
		
		$data = array(
			'status_tl'              => $status_tl,
			'catatan_apip'           => $catatan_apip,
			'sesuai'                 => $sesuai,
			'belum_sesuai'           => $belum_sesuai,
			'belum_tl'               => $belum_tl,
			'tidak_dapat_tl'         => $tidak_dapat_tl,
			'status' 		     	 => 4,
			'penetapan_apip' 	     => 1,
			'tanggal_penetapan_apip' => date('Y-m-d'),
			'modified_by'            => $this->auth->user_id(),
			'modified_username'      => $this->auth->user_name(),
			'modified_on'            => date('Y-m-d H:i:s', time()),
		);
		
		$this->db->where("id", $internal_tlhp_tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		if ($hasil) {
			// save lampiran
			$this->save_lhp_lampiran($internal_tlhp_tindaklanjut_id, 'lampiran_verifikator', 'VERIFIKASI_TL', null);

			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'success';
			$result['msg']    = 'Status tindak lanjut berhasil di tetapkan';
			
			if (trim($catatan_apip) != '') {
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status tindak lanjut telah ditetapkan oleh APIP' . ' (' . $catatan_apip . ')'), base64_encode(''));
			} else {
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status tindak lanjut telah ditetapkan oleh APIP'), base64_encode(''));
			}
			
		} else {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'error';
			$result['msg']    = 'Status tindak lanjut gagal di tetapkan, Silahkan Dicoba Kembali';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_tindaklanjut_detail_penetapan()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$id 																	= $this->input->post('id');
		$internal_id 													= $this->input->post('internal_id');
		$internal_tlhp_id 										= $this->input->post('internal_tlhp_id');
		$internal_tlhp_temuan_id 							= $this->input->post('internal_tlhp_temuan_id');
		$internal_tlhp_rekomendasi_id  				= $this->input->post('internal_tlhp_rekomendasi_id');
		$internal_tlhp_tindaklanjut_id 				= $this->input->post('internal_tlhp_tindaklanjut_id');
		$pengawasan_posisi_id 								= $this->input->post('pengawasan_posisi_id');
		$catatan 		   					 							= $this->input->post('catatan');
		$status 			   						 					= $this->input->post('status');
		
		$sesuai  			  							 				= (float)str_replace('.', '', $this->input->post('sesuai'));
		$belum_sesuai  							   				= (float)str_replace('.', '', $this->input->post('belum_sesuai'));
		$belum_tl  			  						 				= (float)str_replace('.', '', $this->input->post('belum_tl'));
		$tidak_dapat_tl    				     				= (float)str_replace('.', '', $this->input->post('tidak_dapat_tl'));
		
		if ($pengawasan_posisi_id == 1)
		{
			$posisi_name = 'Ketua Tim';
		}
		else if ($pengawasan_posisi_id == 4)
		{
			$posisi_name = 'Anggota Tim';
		}
		else
		{
			$posisi_name = 'Pengendali Teknis/Mutu';
		}
		
		$data = array(
			'internal_id'              			=> $internal_id,
			'internal_tlhp_id'              => $internal_tlhp_id,
			'internal_tlhp_temuan_id'       => $internal_tlhp_temuan_id,
			'internal_tlhp_rekomendasi_id'  => $internal_tlhp_rekomendasi_id,
			'internal_tlhp_tindaklanjut_id' => $internal_tlhp_tindaklanjut_id,
			'pengawasan_posisi_id' 					=> $pengawasan_posisi_id,
			'status'              					=> $status,
			'sesuai'                 				=> $sesuai,
			'belum_sesuai'           				=> $belum_sesuai,
			'belum_tl'               				=> $belum_tl,
			'tidak_dapat_tl'         				=> $tidak_dapat_tl,
			'catatan'           						=> $catatan,
		);
		
		if ($id != '')
		{
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut_detail", $data);
		}
		else
		{
			$data['tanggal']          = date('Y-m-d');
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_tlhp_tindaklanjut_detail_model->insert($data);
			
			if (trim($catatan) != '') {
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('REVIEW TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status tindak lanjut telah ditetapkan oleh '.$posisi_name. ' (' . $catatan . ')'), base64_encode(''));
			} else {
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('REVIEW TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status tindak lanjut telah ditetapkan oleh '.$posisi_name), base64_encode(''));
			}
		}
		
		if ($hasil) {
			
			// JIKA PENGENDALI TEKNIS/MUTU MENETAPKAN STATUS, UPDATE TABLE TINDAK LANJUT
			if ($pengawasan_posisi_id == 3) {
				$data_header = array(
					'status_tl'              => $status,
					'catatan_apip'           => $catatan,
					'sesuai'                 => $sesuai,
					'belum_sesuai'           => $belum_sesuai,
					'belum_tl'               => $belum_tl,
					'tidak_dapat_tl'         => $tidak_dapat_tl,
					'status' 		     				 => 4,
					'penetapan_apip' 		     => 1,
					'tanggal_penetapan_apip' => date('Y-m-d'),
					'modified_by'            => $this->auth->user_id(),
					'modified_username'      => $this->auth->user_name(),
					'modified_on'            => date('Y-m-d H:i:s', time()),
				);
				$this->db->where("id", $internal_tlhp_tindaklanjut_id);
				$this->db->update("z_audit_internal_tlhp_tindaklanjut", $data_header);
				if (trim($catatan) != '') {
					Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status tindak lanjut telah ditetapkan oleh APIP' . ' (' . $catatan . ')'), base64_encode(''));
				} else {
					Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($internal_tlhp_tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status tindak lanjut telah ditetapkan oleh APIP'), base64_encode(''));
				}
			}
			// END
			
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'success';
			$result['msg']    = 'Status tindak lanjut berhasil di tetapkan';
		} else {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'error';
			$result['msg']    = 'Status tindak lanjut gagal di tetapkan, Silahkan Dicoba Kembali';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_ba_mapping()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp_ba');
		$internal_tlhp_tindaklanjut_id = $this->input->post('internal_tlhp_tindaklanjut_id');
		$internal_tlhp_rekomendasi_id  = $this->input->post('internal_tlhp_rekomendasi_id');
		$internal_tlhp_ba_kode 			   = $this->input->post('internal_tlhp_ba_kode');
		
		$data = array(
			'internal_tlhp_ba_kode' => $internal_tlhp_ba_kode,
			'modified_by'           => $this->auth->user_id(),
			'modified_username'     => $this->auth->user_name(),
			'modified_on'           => date('Y-m-d H:i:s', time()),
		);
		
		$this->db->where("id", $internal_tlhp_tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		if ($hasil) {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'success';
			$result['msg']    = 'Berita acara telah berhasil mappingkan';
		} else {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'error';
			$result['msg']    = 'Berita acara gagal di mappingkan, Silahkan Dicoba Kembali';
		}
		
		die(json_encode($result));
	}
	
	public function save_lhp_tindaklanjut_bypass()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id = $this->input->post('internal_tlhp_tindaklanjut_id');
		$internal_tlhp_rekomendasi_id  = $this->input->post('internal_tlhp_rekomendasi_id');
		$status_tl 			   						 = $this->input->post('status_tl');
		$status_rekomendasi 			   	 = $this->input->post('status_rekomendasi');
		
		$sesuai  			  							 = (float)str_replace('.', '', $this->input->post('sesuai'));
		$belum_sesuai  							   = (float)str_replace('.', '', $this->input->post('belum_sesuai'));
		$belum_tl  			  						 = (float)str_replace('.', '', $this->input->post('belum_tl'));
		$tidak_dapat_tl    				     = (float)str_replace('.', '', $this->input->post('tidak_dapat_tl'));
		
		$data = array(
			'sesuai'                 => $sesuai,
			'belum_sesuai'           => $belum_sesuai,
			'belum_tl'               => $belum_tl,
			'tidak_dapat_tl'         => $tidak_dapat_tl,
			'status' 		     				 => $status_tl,
			'status_tl'              => $status_rekomendasi,
			'modified_by'            => $this->auth->user_id(),
			'modified_username'      => $this->auth->user_name(),
			'modified_on'            => date('Y-m-d H:i:s', time()),
		);
		
		$this->db->where("id", $internal_tlhp_tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		if ($hasil) {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'success';
			$result['msg']    = 'Tindak lanjut berhasil di by pass';
		} else {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'error';
			$result['msg']    = 'Tindak lanjut gagal di by pass, Silahkan Dicoba Kembali';
		}
		
		die(json_encode($result));
	}
	
	public function update_status_rekomendasi($id, $status)
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$cek_rekomendasi = $this->audit_internal_tlhp_model->get_rekomendasi_detail($id);
		if ($cek_rekomendasi)
		{
			$data = array(
				'status'      		  => $status,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_tlhp_rekomendasi_satker", $data);
			if ($hasil) {
				$this->db->select("*", false);
				$this->db->from("z_audit_internal_tlhp_temuan");
				$this->db->where("id", $cek_rekomendasi->internal_tlhp_temuan_id);
				$this->db->where("deleted", 0);
				$cek_temuan = $this->db->get()->row();
				if ($cek_temuan) {
					$this->update_status_temuan($cek_rekomendasi->internal_tlhp_temuan_id);
				}
			}
		}
		
		return true;
	}
	
	public function update_status_temuan($internal_tlhp_temuan_id)
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
		$this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek) {
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
			$this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
			$this->db->where("deleted", 0);
			$this->db->where("status !=", 1);
			$cek = $this->db->get()->row();
			if ($cek) {
				$this->db->select("*", false);
				$this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
				$this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
				$this->db->where("deleted", 0);
				$this->db->where("status !=", 4);
				$cek = $this->db->get()->row();
				if ($cek) {
					$this->db->select("*", false);
					$this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
					$this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
					$this->db->where("deleted", 0);
					$this->db->where("status !=", 2);
					$cek = $this->db->get()->row();
					if ($cek) {
						$this->db->select("*", false);
						$this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
						$this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
						$this->db->where("deleted", 0);
						$this->db->where("status !=", 3);
						$cek = $this->db->get()->row();
						if ($cek) {
							$this->db->select("*", false);
							$this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
							$this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
							$this->db->where("deleted", 0);
							$this->db->where("status", 2);
							$cek = $this->db->get()->row();
							if ($cek) {
								$status = 2;
							} else {
								$this->db->select("*", false);
								$this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
								$this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
								$this->db->where("deleted", 0);
								$this->db->where("status", 1);
								$cek = $this->db->get()->row();
								if ($cek) {
									$this->db->select("*", false);
									$this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
									$this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
									$this->db->where("deleted", 0);
									$this->db->where("status", 3);
									$cek = $this->db->get()->row();
									if ($cek) {
										$status = 2;
									} else {
										$status = 1;
									}
								} else {
									$status = 2;
								}
							}
						} else {
							$status = 3;
						}
					} else {
						$status = 2;
					}
				} else {
					$status = 4;
				}
			} else {
				$status = 1;
			}
		} else {
			$status = 3;
		}
		
		$data = array(
			'status' => $status,
		);
		$this->db->where("id", $internal_tlhp_temuan_id);
		$this->db->update("z_audit_internal_tlhp_temuan", $data);
		
		return true;
	}
	
	public function delete_lhp_satker()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_id        = base64_decode($this->uri->segment(4));
		$internal_tlhp_satker_id = base64_decode($this->uri->segment(5));
		
		$data = array(
			'deleted'           => 1,
			'modified_by' 	 	  => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on' 	 	  => date('Y-m-d H:i:s', time()),
		);
		
		$this->db->where("id", $internal_tlhp_satker_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_satker", $data);
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Data satuan kerja berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data satuan kerja gagal dihapus';
		}
		
		die(json_encode($result));
	}
	
	public function delete_lhp_temuan()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_id        = base64_decode($this->uri->segment(4));
		$internal_tlhp_temuan_id = base64_decode($this->uri->segment(5));
		
		$data = array(
			'deleted'           => 1,
			'modified_by' 	 	  => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on' 	 	  => date('Y-m-d H:i:s', time()),
		);
		
		$this->db->where("id", $internal_tlhp_temuan_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_temuan", $data);
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Data temuan berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data temuan gagal dihapus';
		}
		
		die(json_encode($result));
	}
	
	public function delete_lhp_rekomendasi()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_id             = base64_decode($this->uri->segment(4));
		$internal_tlhp_rekomendasi_id = base64_decode($this->uri->segment(5));
		
		$data = array(
			'deleted'           => 1,
			'modified_by' 	 	  => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on' 	 	  => date('Y-m-d H:i:s', time()),
		);
		
		$this->db->where("id", $internal_tlhp_rekomendasi_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_rekomendasi_satker", $data);
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Data rekomendasi berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data rekomendasi gagal dihapus';
		}
		
		die(json_encode($result));
	}
	
	public function verifikator_tindaklanjut_lampiran()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_id = base64_decode($this->uri->segment(5));
		$internal_tlhp_lampiran_id = base64_decode($this->uri->segment(6));

		$detail = $this->audit_internal_tlhp_model->get_lampiran_detail($internal_tlhp_lampiran_id);
		Template::set('detail', $detail);

		Template::set('toolbar_title', 'Upload Lampiran Verifikasi');
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $internal_tlhp_tindaklanjut_id);
		Template::set('internal_tlhp_lampiran_id', $internal_tlhp_lampiran_id);
		Template::render();
	}
	
	public function delete_lhp_tindaklanjut()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id = base64_decode($this->uri->segment(4));
		
		$data = array(
			'deleted'           => 1,
			'modified_by' 	 	  => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on' 	 	  => date('Y-m-d H:i:s', time()),
		);
		
		$this->db->where("id", $internal_tlhp_tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Data tindak lanjut berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data tindak lanjut gagal dihapus';
		}
		
		die(json_encode($result));
	}
	
	public function delete_lhp_tindaklanjut_lampiran()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_lampiran_id = base64_decode($this->uri->segment(4));
		
		$data = array(
			'deleted'           => 1,
			'modified_by' 	 	  => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on' 	 	  => date('Y-m-d H:i:s', time()),
		);
		
		$this->db->where("id", $internal_tlhp_lampiran_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_lampiran", $data);
		
		if ($hasil) {
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_tlhp_lampiran");
			$this->db->where("id", $internal_tlhp_lampiran_id);
			$cek_lampiran = $this->db->get()->row();
			if ($cek_lampiran) {
				$result['id'] = $cek_lampiran->kode;
				// $dir = './uploads/lampiran/tlhp/internal/' . $cek_lampiran->file_pendukung;
				// unlink($dir);
			}
			
			$result['status'] = 'success';
			$result['msg']    = 'Data lampiran berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data lampiran gagal dihapus';
		}
		
		die(json_encode($result));
	}
	
	public function delete_lhp_tindaklanjut_ba()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id = base64_decode($this->uri->segment(4));
		
		$data = array(
			'internal_tlhp_ba_kode' => null,
			'modified_by' 	 	      => $this->auth->user_id(),
			'modified_username'     => $this->auth->user_name(),
			'modified_on' 	 	      => date('Y-m-d H:i:s', time()),
		);
		
		$this->db->where("id", $internal_tlhp_tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Data tindak lanjut berhasil dihapus dari daftar BA';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data tindak lanjut gagal dihapus';
		}
		
		die(json_encode($result));
	}
	
	public function lhp_temuan_rekomendasi_add()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp");
		$this->db->where("id", $internal_tlhp_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$list_satker['0'] = 'Pilih Obrik';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) {
			$list_satker[$row->id] = $row->nama;
		}
		Template::set('list_satker', $list_satker);
		
		if ($this->input->post('submit')) {
			$internal_tlhp_id 				  = $this->input->post('internal_tlhp_id');
			
			$satker_id 				= $this->input->post('satker_id');
			$temuan_nomor 			= $this->input->post('temuan_nomor');
			$temuan_deskripsi 		= $this->input->post('temuan_deskripsi');
			$temuan_nilai           = str_replace('.', '', $this->input->post('temuan_nilai'));
			$rekomendasi_nomor 		= $this->input->post('rekomendasi_nomor');
			$rekomendasi_deskripsi 	= $this->input->post('rekomendasi_deskripsi');
			$rekomendasi_nilai      = str_replace('.', '', $this->input->post('rekomendasi_nilai'));
			
			$jumlah = COUNT($satker_id);
			if ($jumlah > 0) {
				for ($i = 0; $i < $jumlah; $i++) {
					$this->db->select("*", false);
					$this->db->from("z_manajemen_auditee");
					$this->db->where("id", $satker_id[$i]);
					$cek_auditee = $this->db->get()->row();
					if ($cek_auditee) {
						$eselon_id = $cek_auditee->esselon_id;
					} else {
						$eselon_id = 0;
					}
					
					$data_temuan = array(
						'internal_id' 	 	 => 0,
						'internal_tlhp_id' 	 => $internal_tlhp_id,
						'internal_temuan_id' => 0,
						'nomor' 		 	 => $temuan_nomor[$i],
						'judul' 		 	 => $temuan_deskripsi[$i],
						'nilai' 		 	 => $temuan_nilai[$i],
						'satker_id' 	 	 => $satker_id[$i],
						'created_by' 	     => $this->auth->user_id(),
						'created_username'   => $this->auth->user_name(),
						'created_on' 	     => date('Y-m-d H:i:s', time())
					);
					$hasil_temuan = $this->audit_internal_tlhp_temuan_model->insert($data_temuan);
					if ($hasil_temuan) {
						$data_rekomendasi = array(
							'internal_id' 	 	 	  => 0,
							'internal_tlhp_id' 	 	  => $internal_tlhp_id,
							'internal_tlhp_temuan_id' => $hasil_temuan,
							'nomor' 		 	 	  => $rekomendasi_nomor[$i],
							'rekomendasi_deskripsi'   => $rekomendasi_deskripsi[$i],
							'nilai' 		 	 	  => $rekomendasi_nilai[$i],
							'eselon_id' 	 	 	  => $eselon_id,
							'satker_id' 	 	 	  => $satker_id[$i],
							'status_tl' 	 	 	  => 3,
							'belum_tl' 	 	 	  	  => $rekomendasi_nilai[$i],
							'created_by' 	     	  => $this->auth->user_id(),
							'created_username'   	  => $this->auth->user_name(),
							'created_on' 	     	  => date('Y-m-d H:i:s', time())
						);
						$this->audit_internal_tlhp_rekomendasi_satker_model->insert($data_rekomendasi);
					}
				}
				
				if ($hasil_temuan) {
					Template::set_message('Data Temuan & Rekomendasi berhasil di simpan', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/lhp_detail/' . base64_encode($internal_tlhp_id));
				} else {
					Template::set_message('Data Temuan & Rekomendasi gagal di simpan', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/lhp_temuan_rekomendasi_add/' . base64_encode($internal_tlhp_id));
				}
			} else {
				Template::set_message('Data Temuan & Rekomendasi gagal di simpan, pastikan data tidak kosong', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_temuan_rekomendasi_add/' . base64_encode($internal_tlhp_id));
			}
		}
		
		Template::set('internal_tlhp_id', $internal_tlhp_id);
		Template::set('toolbar_title', 'Form Tambah Temuan & Rekomendasi');
		Template::render('wide_simwas');
	}
	
	public function lhp_tindaklanjut_add()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$rekomendasi_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("a.*, b.nama as obrik, c.judul as judul_temuan");
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_manajemen_auditee b", "a.satker_id = b.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id", "LEFT");
		$this->db->where("a.id", $rekomendasi_id);
		$this->db->where("a.deleted", 0);
		$rekomendasi = $this->db->get()->row();
		Template::set('rekomendasi', $rekomendasi);
		
		if ($this->input->post('submit')) {
			$internal_id 				  = $this->input->post('internal_id');
			$internal_tlhp_id  			  = $this->input->post('internal_tlhp_id');
			$internal_tlhp_temuan_id  	  = $this->input->post('internal_tlhp_temuan_id');
			$internal_tlhp_rekomendasi_id = $this->input->post('internal_tlhp_rekomendasi_id');
			$tanggal  					  = $this->input->post('tanggal');
			$deskripsi  				  = $this->input->post('deskripsi');
			$rencana_aksi  				  = $this->input->post('rencana_aksi');
			$rencana_aksi_tanggal  		  = $this->input->post('tanggal_rencana_aksi');
			$currency  					  = $this->input->post('currency');
			$nilai  					  = str_replace('.', '', $this->input->post('nilai'));
			
			$data = array(
				'internal_id' 	 	 	  	   => $internal_id,
				'internal_tlhp_id' 	 	  	   => $internal_tlhp_id,
				'internal_tlhp_temuan_id' 	   => $internal_tlhp_temuan_id,
				'internal_tlhp_rekomendasi_id' => $internal_tlhp_rekomendasi_id,
				'tanggal' 		 	 	  	   => $tanggal,
				'deskripsi' 		 	 	   => $deskripsi,
				'rencana_aksi' 		 	 	   => $rencana_aksi,
				'rencana_aksi_tanggal' 		   => $rencana_aksi_tanggal,
				'currency' 		 	 	  	   => $currency,
				'nilai' 		 	 	  	   => $nilai,
				'created_by' 	     	  	   => $this->auth->user_id(),
				'created_username'   	  	   => $this->auth->user_name(),
				'created_on' 	     	  	   => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->audit_internal_tlhp_tindaklanjut_model->insert($data);
			if ($hasil) {
				Template::set_message('Data tindak lanjut berhasil di simpan', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_detail/' . base64_encode($internal_tlhp_id) . '/?tabs=tindaklanjut');
			} else {
				Template::set_message('Data tindak lanjut gagal di simpan', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_detail/' . base64_encode($internal_tlhp_id) . '/?tabs=tindaklanjut');
			}
		}
		
		Template::set('tanggal', date('Y-m-d'));
		Template::set('tanggal_rencana_aksi', date('Y-m-d'));
		Template::set('rekomendasi_id', $rekomendasi_id);
		Template::set('toolbar_title', 'Tindak Lanjut LHP Internal');
		Template::render();
	}
	
	public function pemantauan()
	{
		$this->auth->restrict('Tlhp.Internal.Pemantauan');
		if ($this->input->post('cari')) {
			$tahun  			= $this->input->post('tahun');
			$internal_tlhp_id   = $this->input->post('internal_tlhp_id');
			$inspektorat_id 	= $this->input->post('inspektorat_id');
			$eselon_id 			= $this->input->post('eselon_id');
			$satker_id 			= $this->input->post('satker_id');
			$status_tl 			= $this->input->post('status_tl');
			$status_tl2 		= $this->input->post('status_tl2');
			$status_ba 			= $this->input->post('status_ba');
			$status_rekomendasi = $this->input->post('status_rekomendasi');
			$program_prioritas  = $this->input->post('program_prioritas');
			
			if ($this->session->userdata('role_id') != 12) {
				$list_satker['ALL'] = 'Pilih Semua';
				$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
				foreach ($query_satker as $row) {
					$list_satker[$row->id] = $row->nama;
				}
				Template::set('list_satker', $list_satker);
			}
		} else {
			$tahun  			= 'ALL';
			$internal_tlhp_id   = 'ALL';
			$inspektorat_id     = 'ALL';
			$eselon_id 			= 'ALL';
			$satker_id 			= 'ALL';
			$status_tl 			= 'ALL';
			$status_tl2 		= 'ALL';
			$status_ba  		= 'ALL';
			// $status_rekomendasi = 'ALL';
			$program_prioritas  = 'ALL';
			
			if ($this->session->userdata('role_id') != 12) {
				$list_satker['ALL'] = 'Pilih Semua';
				Template::set('list_satker', $list_satker);
			}
		}
		
		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY nama")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);

			$list_inspektorat['ALL'] = 'Pilih Semua';
			$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE id IN('3','4','5','6') AND deleted = 0 ORDER BY nama")->result();
			foreach ($query_inspektorat as $row) { $list_inspektorat[$row->id] = $row->nama; }
			Template::set('list_inspektorat', $list_inspektorat);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 36) {
					$eselon_id    = $this->audit_internal_tlhp_model->cek_auditee($this->auth->user_id());
					$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_eselon as $row) {
						$list_eselon[$row->id] = $row->kode;
					}
					Template::set('list_eselon', $list_eselon);

					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				} else {
					$list_eselon['ALL'] = 'Pilih Semua';
					Template::set('list_eselon', $list_eselon);

					$satker_id      = $this->audit_internal_tlhp_model->cek_obrik($this->auth->user_id());
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND id = '$satker_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$inspektorat_id = $this->audit_internal_tlhp_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$inspektorat_id' ORDER BY nama")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			}
		}
		
		$list_lhp['ALL'] = 'Pilih Semua';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_internal_tlhp WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->nomor.' - '.$row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		$list_program_prioritas = array(
			'ALL' => 'Pilih Semua',
			'0'   => 'Tidak',
			'1'   => 'Ya',
		);
		Template::set('list_program_prioritas', $list_program_prioritas);
		

		if (count($status_rekomendasi) > 0) {
			$where_status_rekomendasi = '(';
			for ($i = 0; $i < count($status_rekomendasi); $i++) {
				if ($i == count($status_rekomendasi) - 1) {
					$where_status_rekomendasi .= "a.status = $status_rekomendasi[$i] ";
				} else {
					$where_status_rekomendasi .= "a.status = $status_rekomendasi[$i] OR ";
				}
			}
			$where_status_rekomendasi .= ')';
		}

		$this->db->select("a.*, c.nomor as nomor_temuan, c.judul as judul_temuan, d.tahun_audit, d.nomor as nomor_lhp, d.judul as judul_lhp, e.nama as eselon, f.nama as satker", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut b", "a.id = b.internal_tlhp_rekomendasi_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.eselon_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "a.satker_id = f.id AND f.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal_tlhp_satker x", "d.id = x.internal_tlhp_id AND a.satker_id = x.satker_id AND x.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_ba y", "b.internal_tlhp_ba_kode = y.kode AND y.deleted = 0","LEFT");
		$this->db->join("z_audit_internal z", "d.internal_id = z.id AND z.deleted = 0","LEFT");
		if ($internal_tlhp_id != 'ALL') {
			$this->db->where("d.id", $internal_tlhp_id);
		}
		if ($tahun != 'ALL') {
			$this->db->where("d.tahun_audit", $tahun);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("f.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL') {
			$this->db->where("a.satker_id", $satker_id);
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("b.status", $status_tl);
		}
		if ($status_tl2 != 'ALL') {
			if ($status_tl2 == 'DONE')
			{
				$this->db->where("b.status", 5);
			}
			else
			{
				$this->db->where("b.status != ", 5);
			}
		}
		if ($status_ba != 'ALL') {
			if ($status_ba == 'NONE')
			{
				$this->db->where("b.internal_tlhp_ba_kode", NULL);
			}
			else
			{
				$this->db->where("y.status", $status_ba);
			}
		}
		if (count($status_rekomendasi) > 0) {
			$this->db->where($where_status_rekomendasi);
		}
		if ($program_prioritas != 'ALL') {
			$this->db->where("z.program_prioritas", $program_prioritas);
		}
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("d.tahun_audit", "DESC");
		$this->db->order_by("d.judul", "ASC");
		$this->db->order_by("c.nomor", "ASC");
		$this->db->order_by("a.nomor", "ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		Template::set('tahun', $tahun);
		Template::set('internal_tlhp_id', $internal_tlhp_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('status_tl', $status_tl);
		Template::set('status_tl2', $status_tl2);
		Template::set('status_ba', $status_ba);
		Template::set('status_rekomendasi', $status_rekomendasi);
		Template::set('program_prioritas', $program_prioritas);
		Template::set('toolbar_title', 'Daftar Rekomendasi Satker');
		Template::render('wide_simwas');
	}
	
	public function tindaklanjut()
	{
		$this->auth->restrict('Tlhp.Internal.Pemantauan');
		$id   = base64_decode($this->uri->segment(4));
		$tabs = $this->input->get('tabs');
		
		$this->db->select("a.*, b.nama as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, d.nomor as nomor_lhp, e.nomor as nomor_laporan, e.judul as judul_temuan, e.nilai as nilai_temuan, f.nama as unit", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_manajemen_auditee b", "a.eselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan e", "a.internal_tlhp_temuan_id = e.id", "LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f", "b.inspektorat_id = f.id", "LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("e.deleted", 0);
		$this->db->where("d.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.display_name as created_nama, c.display_name as propose_name, d.display_name as pengajuan_name, e.display_name as penolakan_name, f.display_name as closing_name, g.display_name as pengajuan_ses_name, h.display_name as pengajuan_revisi_name, i.display_name as pengembalian_name", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("users c", "a.propose_by = c.id", "LEFT");
		$this->db->join("users d", "a.pengajuan_by = d.id", "LEFT");
		$this->db->join("users e", "a.penolakan_by = e.id", "LEFT");
		$this->db->join("users f", "a.closing_by = f.id", "LEFT");
		$this->db->join("users g", "a.pengajuan_ses_by = g.id", "LEFT");
		$this->db->join("users h", "a.pengajuan_revisi_by = h.id", "LEFT");
		$this->db->join("users i", "a.pengembalian_by = i.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_tlhp_rekomendasi_id", $id);
		$this->db->order_by("a.tanggal", "ASC");
		$this->db->order_by("a.created_on", "ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		$this->db->select("SUM(sesuai) as jumlah_sesuai, SUM(belum_sesuai) as jumlah_belum_sesuai, SUM(belum_tl) as jumlah_belum_tl, SUM(tidak_dapat_tl) as jumlah_tidak_dapat_tl", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut");
		$this->db->where("internal_tlhp_rekomendasi_id", $id);
		$this->db->where("deleted", 0);
		$this->db->where("closing", 1);
		$result_closing = $this->db->get()->row();
		Template::set('result_closing', $result_closing);
		
		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", "TINDAKLANJUT INTERNAL");
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);
		
		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("z_manajemen_auditor c", "b.id = c.users_id", "LEFT");
		$this->db->where("tentang", "TINDAKLANJUT INTERNAL");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);
		
		$this->db->select("a.*, b.nama as pemeriksa", false);
		$this->db->from("z_manajemen_auditee a");
		$this->db->join("z_parameter_pegawai_inspektorat b", "a.inspektorat_id = b.id", "LEFT");
		$this->db->where("a.id", $header->satker_id);
		$pemeriksa = $this->db->get()->row();
		Template::set('pemeriksa', $pemeriksa);
		
		Template::set('tabs', $tabs);
		Template::set('id', $id);
		Template::set('internal_id', $header->internal_id);
		Template::set('toolbar_title', 'Daftar Tindak Lanjut');
		Template::render('wide_simwas');
	}
	
	public function tindaklanjut_add()
	{
		$this->auth->restrict('Tlhp.Internal.Pemantauan');
		$rekomendasi_id  = base64_decode($this->uri->segment(4));
		$tindaklanjut_id = base64_decode($this->uri->segment(5));
		
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut");
		$this->db->where("id", $tindaklanjut_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		$this->db->select("a.*, b.nama as obrik, c.judul as judul_temuan");
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_manajemen_auditee b", "a.satker_id = b.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id", "LEFT");
		$this->db->where("a.id", $rekomendasi_id);
		$this->db->where("a.deleted", 0);
		$rekomendasi = $this->db->get()->row();
		Template::set('rekomendasi', $rekomendasi);
		
		if ($this->input->post('submit')) {
			$tindaklanjut_id 			  = $this->input->post('tindaklanjut_id');
			$internal_id 				  = $this->input->post('internal_id');
			$internal_tlhp_id  			  = $this->input->post('internal_tlhp_id');
			$internal_tlhp_temuan_id  	  = $this->input->post('internal_tlhp_temuan_id');
			$internal_tlhp_rekomendasi_id = $this->input->post('internal_tlhp_rekomendasi_id');
			$tanggal  					  = $this->input->post('tanggal');
			$deskripsi  				  = $this->input->post('deskripsi');
			$rencana_aksi  				  = $this->input->post('rencana_aksi');
			$rencana_aksi_tanggal  		  = $this->input->post('tanggal_rencana_aksi');
			$currency  					  = $this->input->post('currency');
			$nilai  					  = str_replace('.', '', $this->input->post('nilai'));
			
			$keterangan_lampiran  		  = $this->input->post('keterangan_lampiran');
			
			$data = array(
				'internal_id' 	 	 	  	   => $internal_id,
				'internal_tlhp_id' 	 	  	   => $internal_tlhp_id,
				'internal_tlhp_temuan_id' 	   => $internal_tlhp_temuan_id,
				'internal_tlhp_rekomendasi_id' => $internal_tlhp_rekomendasi_id,
				'tanggal' 		 	 	  	   => $tanggal,
				'deskripsi' 		 	 	   => $deskripsi,
				'rencana_aksi' 		 	 	   => $rencana_aksi,
				'rencana_aksi_tanggal' 		   => $rencana_aksi_tanggal,
				'currency' 		 	 	  	   => $currency,
				'nilai' 		 	 	  	   => $nilai
			);
			
			if ($tindaklanjut_id != '') {
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $tindaklanjut_id);
				$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
				if ($hasil) {
					Template::set_message('Data tindak lanjut berhasil di ubah', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($internal_tlhp_rekomendasi_id) . '/?tabs=' . $tindaklanjut_id);
				} else {
					Template::set_message('Data tindak lanjut gagal di ubah', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($internal_tlhp_rekomendasi_id));
				}
			} else {
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_internal_tlhp_tindaklanjut_model->insert($data);
				if ($hasil) {
					$uploaddir 	= './uploads/lampiran/tlhp/';
					$fileStatus = false;
					
					$config = array(
						'upload_path'   => $uploaddir,
						'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
						'remove_spaces' => FALSE,
						'overwrite'     => TRUE, 
					);
					$this->load->library('upload', $config);
					$files = array();
					foreach ($_FILES['files']['error'] as $key => $error) {
						if ($error == UPLOAD_ERR_OK) {
							$_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
							$_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
							$_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
							$_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
							$_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
							$nama_file              = time() . '_' . $_FILES['files']["name"][$key];
							$size_file              = $_FILES['files']['size'][$key];
							$ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
							$files[]                = $nama_file;
							$config['file_name']    = $nama_file;
							$this->upload->initialize($config);
							
							if ($this->upload->do_upload('files[]')) {
								$upload = $this->upload->data();
								// Validasi MIME type dan isi file
								$file_path = $upload['full_path'];
								$result_file = check_file_content($file_path);
								if ($result_file['status']) {
									$fileStatus = true;
								} else {
									$fileStatus = false;
									$error = array('error' => $result_file['error']);
									unlink($file_path); // Hapus file yang tidak valid
								}
								if ($fileStatus) {
									$data_lampiran = array(
										'kode' 		  => $hasil,
										'internal_id' => $internal_id,
										'kategori' 	  => 'LAMPIRAN TINDAKLANJUT',
										'keterangan'  => $keterangan_lampiran,
									);
									$data_lampiran['file_pendukung']   = $upload['file_name'];
									$data_lampiran['file_ukuran']      = $size_file;
									$data_lampiran['file_tipe']        = strtolower($ext);
									$data_lampiran['created_by']       = $this->auth->user_id();
									$data_lampiran['created_username'] = $this->auth->user_name();
									$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
									$this->audit_internal_lampiran_model->insert($data_lampiran);
								}
							}
						}
					}
					
					Template::set_message('Data tindak lanjut berhasil di simpan', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($internal_tlhp_rekomendasi_id) . '/?tabs=' . $hasil);
				} else {
					Template::set_message('Data tindak lanjut gagal di simpan', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($internal_tlhp_rekomendasi_id));
				}
			}
		}
		
		if ($detail) {
			$tanggal = $detail->tanggal;
			$tanggal_rencana_aksi = $detail->rencana_aksi_tanggal;
		} else {
			$tanggal = date('Y-m-d');
			$tanggal_rencana_aksi = date('Y-m-d');
		}
		
		Template::set('tanggal', $tanggal);
		Template::set('tanggal_rencana_aksi', $tanggal_rencana_aksi);
		Template::set('rekomendasi_id', $rekomendasi_id);
		Template::set('tindaklanjut_id', $tindaklanjut_id);
		Template::set_view('internal/lhp_tindaklanjut_add');
		Template::set('toolbar_title', 'Form Tindak Lanjut LHP Internal');
		Template::render();
	}
	
	public function tindaklanjut_upload()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$internal_id 		   = base64_decode($this->uri->segment(4));
		$rekomendasi_satker_id = base64_decode($this->uri->segment(5));
		$tindaklanjut_id       = base64_decode($this->uri->segment(6));
		$lampiran_id           = base64_decode($this->uri->segment(7));
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $lampiran_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		if ($this->input->post('upload')) {
			$id                       = $this->input->post('id');
			$internal_id              = $this->input->post('internal_id');
			$rekomendasi_satker_id    = $this->input->post('rekomendasi_satker_id');
			$tindaklanjut_id          = $this->input->post('tindaklanjut_id');
			$keterangan               = $this->input->post('keterangan');
			$uploaddir                = './uploads/lampiran/tlhp/';
			$fileStatus               = false;
			
			$config = array(
				'upload_path'   => $uploaddir,
				'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
				'remove_spaces' => FALSE,
				'overwrite'     => TRUE, 
			);
			$this->load->library('upload', $config);
			$files = array();
			foreach ($_FILES['files']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
					$_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
					$_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
					$_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
					$_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
					$nama_file              = time() . '_' . $_FILES['files']["name"][$key];
					$size_file              = $_FILES['files']['size'][$key];
					$ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
					$files[]                = $nama_file;
					$config['file_name']    = $nama_file;
					$this->upload->initialize($config);
					
					if ($this->upload->do_upload('files[]')) {
						$upload = $this->upload->data();
						// Validasi MIME type dan isi file
						$file_path = $upload['full_path'];
						$result_file = check_file_content($file_path);
						if ($result_file['status']) {
							$fileStatus = true;
						} else {
							$fileStatus = false;
							$error = array('error' => $result_file['error']);
							unlink($file_path); // Hapus file yang tidak valid
						}
						if ($fileStatus) {
							$data = array(
								'kode' 		  => $tindaklanjut_id,
								'internal_id' => $internal_id,
								'kategori' 	  => 'LAMPIRAN TINDAKLANJUT',
								'keterangan'  => $keterangan,
							);
							$data['file_pendukung']   = $upload['file_name'];
							$data['file_ukuran']      = $size_file;
							$data['file_tipe']        = strtolower($ext);
							$data['created_by']       = $this->auth->user_id();
							$data['created_username'] = $this->auth->user_name();
							$data['created_on']       = date('Y-m-d H:i:s', time());
							$this->audit_internal_lampiran_model->insert($data);
						}
					}
				}
			}
			
			if ($fileStatus) {
				Template::set_message('Lampiran tindaklanjut berhasil di upload', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $tindaklanjut_id);
			} else {
				Template::set_message('Lampiran tindaklanjut gagal di upload', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $tindaklanjut_id);
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('tindaklanjut_id', $tindaklanjut_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title', 'Form Upload Lampiran Tindak Lanjut');
		Template::render();
	}
	
	public function tindaklanjut_komentar()
	{
		$id 	 = base64_decode($this->uri->segment(4));
		$tentang = base64_decode($this->uri->segment(5));
		
		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", $tentang);
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);
		
		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("z_manajemen_auditor c", "b.id = c.users_id", "LEFT");
		$this->db->where("tentang", $tentang);
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);
		Template::render();
	}
	
	public function save_komentar_add()
	{
		$internal_id  			= $this->input->post('internal_id');
		$rekomendasi_satker_id  = $this->input->post('rekomendasi_satker_id');
		$komentar 	  			= $this->input->post('komentar');
		
		if ($komentar != '') {
			$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id);
			
			$hasil = Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($rekomendasi_satker_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT INTERNAL'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Komentar Tindak Lanjut Hasil Pengawasan'), base64_encode($komentar), base64_encode($url));
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Komentar berhasil disimpan';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Komentar gagal disimpan';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Komentar tidak boleh kosong';
		}
		die(json_encode($result));
	}
	
	public function tindaklanjut_ajukan()
	{
		$tindaklanjut_id    = $this->input->post('tindaklanjut_id');
		$propose_keterangan = $this->input->post('propose_keterangan');
		$data = array(
			'propose' 			 => 1,
			'propose_by' 		 => $this->auth->user_id(),
			'propose_on' 		 => date('Y-m-d H:i:s', time()),
			'propose_keterangan' => $propose_keterangan,
			'status' 	 		 => 1,
			'modified_by' 	 	 => $this->auth->user_id(),
			'modified_username'  => $this->auth->user_name(),
			'modified_on' 	 	 => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Tindak Lanjut berhasil diajukan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Tindak Lanjut gagal diajukan';
		}
		die(json_encode($result));
	}
	
	public function tindaklanjut_ajukan_ses()
	{
		$tindaklanjut_id    = $this->input->post('tindaklanjut_id');
		$pengajuan_keterangan = $this->input->post('pengajuan_keterangan');
		$data = array(
			'pengajuan_ses' 		   => 1,
			'pengajuan_ses_by' 		   => $this->auth->user_id(),
			'pengajuan_ses_on' 		   => date('Y-m-d H:i:s', time()),
			'pengajuan_ses_keterangan' => $pengajuan_keterangan,
			'status' 	 		   	   => 5,
			'modified_by' 	 	   	   => $this->auth->user_id(),
			'modified_username'    	   => $this->auth->user_name(),
			'modified_on' 	 	   	   => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Tindak Lanjut berhasil diajukan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Tindak Lanjut gagal diajukan';
		}
		die(json_encode($result));
	}
	
	public function tindaklanjut_ajukan_revisi()
	{
		$tindaklanjut_id    = $this->input->post('tindaklanjut_id');
		$pengajuan_keterangan = $this->input->post('pengajuan_keterangan');
		$data = array(
			'pengajuan_revisi' 		   	  => 1,
			'pengajuan_revisi_by' 		  => $this->auth->user_id(),
			'pengajuan_revisi_on' 		  => date('Y-m-d H:i:s', time()),
			'pengajuan_revisi_keterangan' => $pengajuan_keterangan,
			'status' 	 		   		  => 6,
			'modified_by' 	 	   		  => $this->auth->user_id(),
			'modified_username'    		  => $this->auth->user_name(),
			'modified_on' 	 	   		  => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Pengajuan Revisi Tindak Lanjut berhasil diajukan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pengajuan Revisi Tindak Lanjut gagal diajukan';
		}
		die(json_encode($result));
	}
	
	public function tindaklanjut_pengembalian_revisi()
	{
		$tindaklanjut_id    = $this->input->post('tindaklanjut_id');
		$pengajuan_keterangan = $this->input->post('pengajuan_keterangan');
		$data = array(
			'pengembalian' 		   	  => 1,
			'pengembalian_by' 		  => $this->auth->user_id(),
			'pengembalian_on' 		  => date('Y-m-d H:i:s', time()),
			'pengembalian_keterangan' => $pengajuan_keterangan,
			'status' 	 		   	  => 0,
			'modified_by' 	 	   	  => $this->auth->user_id(),
			'modified_username'    	  => $this->auth->user_name(),
			'modified_on' 	 	   	  => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Tindak Lanjut berhasil dikembalikan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Tindak Lanjut gagal dikembalikan';
		}
		die(json_encode($result));
	}
	
	public function tindaklanjut_ajukan_satker()
	{
		$tindaklanjut_id    = $this->input->post('tindaklanjut_id');
		$pengajuan_keterangan = $this->input->post('pengajuan_keterangan');
		$data = array(
			'pengajuan' 		   => 1,
			'pengajuan_by' 		   => $this->auth->user_id(),
			'pengajuan_on' 		   => date('Y-m-d H:i:s', time()),
			'pengajuan_keterangan' => $pengajuan_keterangan,
			'status' 	 		   => 2,
			'modified_by' 	 	   => $this->auth->user_id(),
			'modified_username'    => $this->auth->user_name(),
			'modified_on' 	 	   => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Tindak Lanjut berhasil diajukan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Tindak Lanjut gagal diajukan';
		}
		die(json_encode($result));
	}
	
	public function tindaklanjut_delete()
	{
		$tindaklanjut_id    = $this->input->post('tindaklanjut_id');
		$data = array(
			'deleted' 		    => 1,
			'modified_by' 	 	=> $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on' 	 	=> date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Tindak Lanjut berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Tindak Lanjut gagal dihapus';
		}
		die(json_encode($result));
	}
	
	public function tindaklanjut_lampiran_delete()
	{
		$rekomendasi_id  = base64_decode($this->uri->segment(4));
		$tindaklanjut_id = base64_decode($this->uri->segment(5));
		$lampiran_id     = base64_decode($this->uri->segment(6));
		$data = array(
			'deleted' 		    => 1,
			'modified_by' 	 	=> $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on' 	 	=> date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $lampiran_id);
		$hasil = $this->db->update("z_audit_internal_lampiran", $data);
		if ($hasil) {
			Template::set_message('Lampiran berhasil di hapus', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_id) . '/?tabs=' . $tindaklanjut_id);
		} else {
			Template::set_message('Lampiran gagal di hapus', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_id) . '/?tabs=' . $tindaklanjut_id);
		}
	}
	
	public function tindaklanjut_penolakan_satker()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$internal_id 		   = base64_decode($this->uri->segment(4));
		$rekomendasi_satker_id = base64_decode($this->uri->segment(5));
		$tindaklanjut_id       = base64_decode($this->uri->segment(6));
		
		$this->db->select("a.*, b.nama as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, d.nomor as nomor_lhp, e.nomor as nomor_laporan, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_manajemen_auditee b", "a.eselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan e", "a.internal_tlhp_temuan_id = e.id", "LEFT");
		$this->db->where("a.id", $rekomendasi_satker_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("e.deleted", 0);
		$this->db->where("d.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.display_name as created_nama, c.display_name as pengajuan_name", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("users c", "a.pengajuan_by = c.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $tindaklanjut_id);
		$result_tl = $this->db->get()->row();
		Template::set('result_tl', $result_tl);
		
		$this->db->select("a.*, b.display_name as created_nama, c.display_name as propose_name, d.display_name as pengajuan_name, e.display_name as penolakan_name, f.display_name as closing_name", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("users c", "a.propose_by = c.id", "LEFT");
		$this->db->join("users d", "a.pengajuan_by = d.id", "LEFT");
		$this->db->join("users e", "a.penolakan_by = e.id", "LEFT");
		$this->db->join("users f", "a.closing_by = f.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_tlhp_rekomendasi_id", $rekomendasi_satker_id);
		$this->db->order_by("a.tanggal", "ASC");
		$this->db->order_by("a.created_on", "ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		$this->db->select("SUM(sesuai) as jumlah_sesuai, SUM(belum_sesuai) as jumlah_belum_sesuai, SUM(belum_tl) as jumlah_belum_tl, SUM(tidak_dapat_tl) as jumlah_tidak_dapat_tl", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->where("internal_tlhp_rekomendasi_id", $rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$this->db->where("closing", 1);
		$result_closing = $this->db->get()->row();
		Template::set('result_closing', $result_closing);
		
		$this->db->select("a.*, b.nama as pemeriksa", false);
		$this->db->from("z_manajemen_auditee a");
		$this->db->join("z_parameter_pegawai_inspektorat b", "a.inspektorat_id = b.id", "LEFT");
		$this->db->where("a.id", $header->satker_id);
		$pemeriksa = $this->db->get()->row();
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
		$this->db->where("internal_tlhp_tindaklanjut_id", $tindaklanjut_id);
		$this->db->where("inspektorat_id", 1);
		$this->db->where("revisi", 0);
		$this->db->where("deleted", 0);
		$sekretaris = $this->db->get()->row();
		Template::set('sekretaris', $sekretaris);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
		$this->db->where("internal_tlhp_tindaklanjut_id", $tindaklanjut_id);
		$this->db->where("inspektorat_id", $pemeriksa->inspektorat_id);
		$this->db->where("revisi", 0);
		$this->db->where("deleted", 0);
		$inspektorat = $this->db->get()->row();
		Template::set('inspektorat', $inspektorat);
		
		if ($this->input->post('submit')) {
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$internal_id 	  	   = $this->input->post('internal_id');
			$tindaklanjut_id 	   = $this->input->post('tindaklanjut_id');
			$keterangan 	 	   = $this->input->post('keterangan');
			
			$data = array(
				'penolakan' 		   => 1,
				'penolakan_by' 		   => $this->auth->user_id(),
				'penolakan_on' 		   => date('Y-m-d H:i:s', time()),
				'penolakan_keterangan' => $keterangan,
				'status' 	 		   => 4,
				'modified_by' 	 	   => $this->auth->user_id(),
				'modified_username'    => $this->auth->user_name(),
				'modified_on' 	 	   => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $tindaklanjut_id);
			$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
			if ($hasil) {
				$uploaddir 	= './uploads/lampiran/tlhp/';
				$fileStatus = false;
				
				$config = array(
					'upload_path'   => $uploaddir,
					'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
					'remove_spaces' => FALSE,
					'overwrite'     => TRUE, 
				);
				$this->load->library('upload', $config);
				$files = array();
				foreach ($_FILES['files']['error'] as $key => $error) {
					if ($error == UPLOAD_ERR_OK) {
						$_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
						$_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
						$_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
						$_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
						$_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
						$nama_file              = time() . '_' . $_FILES['files']["name"][$key];
						$size_file              = $_FILES['files']['size'][$key];
						$ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
						$files[]                = $nama_file;
						$config['file_name']    = $nama_file;
						$this->upload->initialize($config);
						
						if ($this->upload->do_upload('files[]')) {
							$upload = $this->upload->data();
							// Validasi MIME type dan isi file
							$file_path = $upload['full_path'];
							$result_file = check_file_content($file_path);
							if ($result_file['status']) {
								$fileStatus = true;
							} else {
								$fileStatus = false;
								$error = array('error' => $result_file['error']);
								unlink($file_path); // Hapus file yang tidak valid
							}
							if ($fileStatus) {
								$data = array(
									'kode' 		  	   => $tindaklanjut_id,
									'internal_id' 	   => $internal_id,
									'kategori' 	  	   => 'LAMPIRAN TINDAKLANJUT',
									'file_pendukung'   => $upload['file_name'],
									'file_ukuran' 	   => $size_file,
									'file_tipe' 	   => strtolower($ext),
									'created_by' 	   => $this->auth->user_id(),
									'created_username' => $this->auth->user_name(),
									'created_on' 	   => date('Y-m-d H:i:s', time())
								);
								$this->audit_internal_lampiran_model->insert($data);
							}
						}
					}
				}
				
				$data_detail['revisi'] = 1;
				$this->db->where("internal_tlhp_tindaklanjut_id", $tindaklanjut_id);
				$this->db->update("z_audit_internal_tlhp_tindaklanjut_detail", $data_detail);
				
				Template::set_message('Lampiran tindaklanjut berhasil di upload', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $tindaklanjut_id);
			} else {
				Template::set_message('Lampiran tindaklanjut gagal di upload', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $tindaklanjut_id);
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('tindaklanjut_id', $tindaklanjut_id);
		Template::set('toolbar_title', 'Form Penolakan Satker Atas Tindak Lanjut');
		Template::render();
	}
	
	public function tindaklanjut_closing_satker()
	{
		$rekomendasi_satker_id  = $this->input->post('rekomendasi_satker_id');
		$tindaklanjut_id 		= $this->input->post('tindaklanjut_id');
		$keterangan 	 		= $this->input->post('keterangan');
		$status 	 			= $this->input->post('status');
		$sesuai 	 			= $this->input->post('sesuai');
		$belum_sesuai 	 		= $this->input->post('belum_sesuai');
		$belum_tl 	 			= $this->input->post('belum_tl');
		$tidak_dapat_tl 	 	= $this->input->post('tidak_dapat_tl');
		
		$data = array(
			'closing' 		       => 1,
			'closing_by' 		   => $this->auth->user_id(),
			'closing_on' 		   => date('Y-m-d H:i:s', time()),
			'closing_keterangan'   => $keterangan,
			'status' 	 		   => 3,
			'modified_by' 	 	   => $this->auth->user_id(),
			'modified_username'    => $this->auth->user_name(),
			'modified_on' 	 	   => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $tindaklanjut_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
		if ($hasil) {
			$data_detail = array(
				'status_tl' 	 	=> $status,
				'sesuai' 	 	    => $sesuai,
				'belum_sesuai' 	    => $belum_sesuai,
				'belum_tl' 		    => $belum_tl,
				'tidak_dapat_tl'    => $tidak_dapat_tl,
				'modified_by' 	    => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on' 	    => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $tindaklanjut_id);
			$hasil_detail = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data_detail);
			if ($hasil_detail) {
				$this->db->select("*", false);
				$this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
				$this->db->where("id", $rekomendasi_satker_id);
				$cek_rekomendasi = $this->db->get()->row();
				if ($cek_rekomendasi) {
					$data_detail['sesuai'] = ($cek_rekomendasi->sesuai * 1) + $sesuai;
				}
				
				$this->db->where("id", $rekomendasi_satker_id);
				$this->db->update("z_audit_internal_tlhp_rekomendasi_satker", $data_detail);
			}
			
			$result['status'] = 'success';
			$result['msg']    = 'Tindak Lanjut berhasil diclosing';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Tindak Lanjut gagal diclosing';
		}
		die(json_encode($result));
	}
	
	public function penetapan_status_tindaklanjut()
	{
		$this->auth->restrict('Tlhp.Internal.Pemantauan');
		$unit_pemeriksa  = base64_decode($this->uri->segment(4));
		$rekomendasi_id  = base64_decode($this->uri->segment(5));
		$tindaklanjut_id = base64_decode($this->uri->segment(6));
		$id 			 = base64_decode($this->uri->segment(7));
		
		$this->db->select("a.*, b.nama as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, d.nomor as nomor_lhp, e.nomor as nomor_laporan, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_manajemen_auditee b", "a.eselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan e", "a.internal_tlhp_temuan_id = e.id", "LEFT");
		$this->db->where("a.id", $rekomendasi_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("e.deleted", 0);
		$this->db->where("d.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.display_name as created_nama, c.display_name as propose_name", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("users c", "a.propose_by = c.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $tindaklanjut_id);
		$result_tl = $this->db->get()->row();
		Template::set('result_tl', $result_tl);
		
		$this->db->select("a.*, b.display_name as created_nama, c.display_name as propose_name, d.display_name as pengajuan_name, e.display_name as penolakan_name, f.display_name as closing_name", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("users c", "a.propose_by = c.id", "LEFT");
		$this->db->join("users d", "a.pengajuan_by = d.id", "LEFT");
		$this->db->join("users e", "a.penolakan_by = e.id", "LEFT");
		$this->db->join("users f", "a.closing_by = f.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_tlhp_rekomendasi_id", $rekomendasi_id);
		$this->db->order_by("a.tanggal", "ASC");
		$this->db->order_by("a.created_on", "ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		$this->db->select("SUM(sesuai) as jumlah_sesuai, SUM(belum_sesuai) as jumlah_belum_sesuai, SUM(belum_tl) as jumlah_belum_tl, SUM(tidak_dapat_tl) as jumlah_tidak_dapat_tl", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->where("internal_tlhp_rekomendasi_id", $rekomendasi_id);
		$this->db->where("deleted", 0);
		$this->db->where("closing", 1);
		$result_closing = $this->db->get()->row();
		Template::set('result_closing', $result_closing);
		
		$this->db->select("a.*, b.display_name as nama", false);
		$this->db->from("z_audit_internal_lampiran a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $tindaklanjut_id);
		$this->db->where("a.kategori", "LAMPIRAN TINDAKLANJUT");
		$this->db->order_by("a.created_on", "DESC");
		$lampiran = $this->db->get()->result();
		Template::set('lampiran', $lampiran);
		
		if ($unit_pemeriksa == 'ses') {
			$unit = 'Sekretaris Inspektorat Jenderal';
			$inspektorat_id = 1;
		} else {
			$this->db->select("a.*, b.nama as pemeriksa", false);
			$this->db->from("z_manajemen_auditee a");
			$this->db->join("z_parameter_pegawai_inspektorat b", "a.inspektorat_id = b.id", "LEFT");
			$this->db->where("a.id", $header->satker_id);
			$pemeriksa = $this->db->get()->row();
			$unit = $pemeriksa->pemeriksa;
			$inspektorat_id = $pemeriksa->inspektorat_id;
		}
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		if ($this->input->post('submit')) {
			$status = $this->input->post('status');
			if ($status != 0) {
				$this->save_penetapan_status();
			} else {
				Template::set_message('Tindaklanjut gagal di tetapkan, silahkan pilih status penetapannya', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_id));
			}
		}
		
		if ($detail) {
			$tanggal_penetapan_status = $detail->tanggal;
		} else {
			$tanggal_penetapan_status = date('Y-m-d');
		}
		
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('internal_id', $header->internal_id);
		Template::set('internal_tlhp_id', $header->internal_tlhp_id);
		Template::set('internal_tlhp_temuan_id', $header->internal_tlhp_temuan_id);
		Template::set('internal_tlhp_rekomendasi_id', $rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $tindaklanjut_id);
		Template::set('id', $id);
		Template::set('unit_pemeriksa', $unit_pemeriksa);
		Template::set('tanggal_penetapan_status', $tanggal_penetapan_status);
		Template::set('toolbar_title', 'Form Penetapan Status TL oleh ' . $unit);
		Template::render();
	}
	
	public function save_penetapan_status()
	{
		$this->auth->restrict('Tlhp.Internal.Pemantauan');
		$id 		   		    	   = $this->input->post('id');
		$internal_id 		   		   = $this->input->post('internal_id');
		$internal_tlhp_id 		   	   = $this->input->post('internal_tlhp_id');
		$internal_tlhp_temuan_id 	   = $this->input->post('internal_tlhp_temuan_id');
		$internal_tlhp_rekomendasi_id  = $this->input->post('internal_tlhp_rekomendasi_id');
		$internal_tlhp_tindaklanjut_id = $this->input->post('internal_tlhp_tindaklanjut_id');
		$inspektorat_id 		       = $this->input->post('inspektorat_id');
		$tanggal 		               = $this->input->post('tanggal');
		$status 		               = $this->input->post('status');
		$sesuai 		               = (float)str_replace('.', '', $this->input->post('sesuai'));;
		$belum_sesuai 		           = (float)str_replace('.', '', $this->input->post('belum_sesuai'));;
		$belum_tl 		               = (float)str_replace('.', '', $this->input->post('belum_tl'));;
		$tidak_dapat_tl 		       = (float)str_replace('.', '', $this->input->post('tidak_dapat_tl'));;
		
		$data = array(
			'internal_id' 					=> $internal_id,
			'internal_tlhp_id'              => $internal_tlhp_id,
			'internal_tlhp_temuan_id'       => $internal_tlhp_temuan_id,
			'internal_tlhp_rekomendasi_id'  => $internal_tlhp_rekomendasi_id,
			'internal_tlhp_tindaklanjut_id' => $internal_tlhp_tindaklanjut_id,
			'inspektorat_id' 				=> $inspektorat_id,
			'tanggal' 						=> $tanggal,
			'status' 						=> $status,
			'sesuai' 						=> $sesuai,
			'belum_sesuai' 					=> $belum_sesuai,
			'belum_tl' 						=> $belum_tl,
			'tidak_dapat_tl' 				=> $tidak_dapat_tl,
		);
		
		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut_detail", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_tlhp_tindaklanjut_detail_model->insert($data);
		}
		
		if ($hasil) {
			Template::set_message('Penetapan status tindak lanjut berhasil di simpan', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($internal_tlhp_rekomendasi_id) . '/?tabs=' . $internal_tlhp_tindaklanjut_id);
		} else {
			Template::set_message('Penetapan status tindak lanjut gagal di simpan', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($internal_tlhp_rekomendasi_id) . '/?tabs=' . $internal_tlhp_tindaklanjut_id);
		}
	}
	
	public function tindaklanjut_closing()
	{
		$this->auth->restrict('Tlhp.Internal.Pemantauan');
		$rekomendasi_id  = base64_decode($this->uri->segment(4));
		$tindaklanjut_id = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, b.nama as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, d.nomor as nomor_lhp, e.nomor as nomor_laporan, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_manajemen_auditee b", "a.eselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan e", "a.internal_tlhp_temuan_id = e.id", "LEFT");
		$this->db->where("a.id", $rekomendasi_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("e.deleted", 0);
		$this->db->where("d.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.display_name as created_nama, b.display_name as propose_name", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("users c", "a.propose_by = c.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $tindaklanjut_id);
		$result_tl = $this->db->get()->row();
		Template::set('result_tl', $result_tl);
		
		$this->db->select("a.*, b.nama as unit", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail a");
		$this->db->join("z_parameter_pegawai_inspektorat b", "a.inspektorat_id = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.revisi", 0);
		$this->db->where("a.internal_tlhp_tindaklanjut_id", $tindaklanjut_id);
		$tindaklanjut_detail = $this->db->get()->result();
		Template::set('tindaklanjut_detail', $tindaklanjut_detail);
		
		if ($this->input->post('submit')) {
			$rekomendasi_id  = $this->input->post('rekomendasi_id');
			$tindaklanjut_id = $this->input->post('tindaklanjut_id');
			$keterangan 	 = $this->input->post('keterangan');
			$status 		 = $this->input->post('status');
			$sesuai       	 = $this->input->post('sesuai');
			$belum_sesuai    = $this->input->post('belum_sesuai');
			$belum_tl        = $this->input->post('belum_tl');
			$tidak_dapat_tl  = $this->input->post('tidak_dapat_tl');
			
			if ($status != 0) {
				$data = array(
					'closing' 		       => 1,
					'closing_by' 		   => $this->auth->user_id(),
					'closing_on' 		   => date('Y-m-d H:i:s', time()),
					'closing_keterangan'   => $keterangan,
					// 'status' 	 		   => 3,
					'modified_by' 	 	   => $this->auth->user_id(),
					'modified_username'    => $this->auth->user_name(),
					'modified_on' 	 	   => date('Y-m-d H:i:s', time()),
				);
				$this->db->where("id", $tindaklanjut_id);
				$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data);
				if ($hasil) {
					$data_detail = array(
						'status_tl' 	 	=> $status,
						'sesuai' 	 	    => $sesuai,
						'belum_sesuai' 	    => $belum_sesuai,
						'belum_tl' 		    => $belum_tl,
						'tidak_dapat_tl'    => $tidak_dapat_tl,
						'modified_by' 	    => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on' 	    => date('Y-m-d H:i:s', time())
					);
					$this->db->where("id", $tindaklanjut_id);
					$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut", $data_detail);
					if ($hasil) {
						$this->db->select("*", false);
						$this->db->from("z_audit_internal_tlhp_rekomendasi_satker");
						$this->db->where("id", $rekomendasi_id);
						$cek_rekomendasi = $this->db->get()->row();
						if ($cek_rekomendasi) {
							$data_detail['sesuai'] = ($cek_rekomendasi->sesuai * 1) + $sesuai;
						}
						
						$this->db->where("id", $rekomendasi_id);
						$this->db->update("z_audit_internal_tlhp_rekomendasi_satker", $data_detail);
						
						Template::set_message('Tindaklanjut berhasil di closing', 'success');
						Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_id) . '/?tabs=' . $tindaklanjut_id);
					} else {
						Template::set_message('Tindaklanjut gagal di closing', 'error');
						Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_id) . '/?tabs=' . $tindaklanjut_id);
					}
				} else {
					Template::set_message('Tindaklanjut gagal di closing', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_id) . '/?tabs=' . $tindaklanjut_id);
				}
			} else {
				Template::set_message('Tindaklanjut gagal di closing, silahkan pilih status penetapannya oleh siapa', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_id) . '/?tabs=' . $tindaklanjut_id);
			}
		}
		
		Template::set('rekomendasi_id', $rekomendasi_id);
		Template::set('tindaklanjut_id', $tindaklanjut_id);
		Template::set('toolbar_title', 'Closing Penetapan Status TL');
		Template::render();
	}
	
	public function tindaklanjut_cetak_satker()
	{
		$this->auth->restrict('Tlhp.Internal.Pemantauan');
		$internal_id  	 = base64_decode($this->uri->segment(4));
		$rekomendasi_id  = base64_decode($this->uri->segment(5));
		$tindaklanjut_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("a.*, b.nama as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, d.nomor as nomor_lhp, e.nomor as nomor_laporan, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_manajemen_auditee b", "a.eselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan e", "a.internal_tlhp_temuan_id = e.id", "LEFT");
		$this->db->where("a.id", $rekomendasi_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("e.deleted", 0);
		$this->db->where("d.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.display_name as created_nama, c.display_name as propose_name, d.display_name as pengajuan_name, e.display_name as penolakan_name, f.display_name as closing_name, g.display_name as pengajuan_ses_name, h.display_name as pengajuan_revisi_name, i.display_name as pengembalian_name", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("users c", "a.propose_by = c.id", "LEFT");
		$this->db->join("users d", "a.pengajuan_by = d.id", "LEFT");
		$this->db->join("users e", "a.penolakan_by = e.id", "LEFT");
		$this->db->join("users f", "a.closing_by = f.id", "LEFT");
		$this->db->join("users g", "a.pengajuan_ses_by = g.id", "LEFT");
		$this->db->join("users h", "a.pengajuan_revisi_by = h.id", "LEFT");
		$this->db->join("users i", "a.pengembalian_by = i.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $tindaklanjut_id);
		$this->db->order_by("a.tanggal", "ASC");
		$this->db->order_by("a.created_on", "ASC");
		$result = $this->db->get()->row();
		Template::set('result', $result);
		
		$this->db->select("a.*, b.display_name as created_nama, c.display_name as propose_name, d.display_name as pengajuan_name, e.display_name as penolakan_name, f.display_name as closing_name, g.display_name as pengajuan_ses_name, h.display_name as pengajuan_revisi_name, i.display_name as pengembalian_name", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("users c", "a.propose_by = c.id", "LEFT");
		$this->db->join("users d", "a.pengajuan_by = d.id", "LEFT");
		$this->db->join("users e", "a.penolakan_by = e.id", "LEFT");
		$this->db->join("users f", "a.closing_by = f.id", "LEFT");
		$this->db->join("users g", "a.pengajuan_ses_by = g.id", "LEFT");
		$this->db->join("users h", "a.pengajuan_revisi_by = h.id", "LEFT");
		$this->db->join("users i", "a.pengembalian_by = i.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_tlhp_rekomendasi_id", $rekomendasi_id);
		$this->db->order_by("a.tanggal", "ASC");
		$this->db->order_by("a.created_on", "ASC");
		$result2 = $this->db->get()->result();
		Template::set('result2', $result2);
		
		$this->db->select("SUM(sesuai) as jumlah_sesuai, SUM(belum_sesuai) as jumlah_belum_sesuai, SUM(belum_tl) as jumlah_belum_tl, SUM(tidak_dapat_tl) as jumlah_tidak_dapat_tl", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut");
		$this->db->where("internal_tlhp_rekomendasi_id", $rekomendasi_id);
		$this->db->where("deleted", 0);
		$this->db->where("closing", 1);
		$result_closing = $this->db->get()->row();
		Template::set('result_closing', $result_closing);
		
		$this->db->select("a.*, b.nama as pemeriksa", false);
		$this->db->from("z_manajemen_auditee a");
		$this->db->join("z_parameter_pegawai_inspektorat b", "a.inspektorat_id = b.id", "LEFT");
		$this->db->where("a.id", $header->satker_id);
		$pemeriksa = $this->db->get()->row();
		Template::set('pemeriksa', $pemeriksa);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
		$this->db->where("internal_tlhp_tindaklanjut_id", $tindaklanjut_id);
		$this->db->where("inspektorat_id", 1);
		$this->db->where("revisi", 1);
		$this->db->where("deleted", 0);
		$sekretaris_rev = $this->db->get()->row();
		Template::set('sekretaris_rev', $sekretaris_rev);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
		$this->db->where("internal_tlhp_tindaklanjut_id", $tindaklanjut_id);
		$this->db->where("inspektorat_id", $pemeriksa->inspektorat_id);
		$this->db->where("revisi", 1);
		$this->db->where("deleted", 0);
		$inspektorat_rev = $this->db->get()->row();
		Template::set('inspektorat_rev', $inspektorat_rev);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
		$this->db->where("internal_tlhp_tindaklanjut_id", $tindaklanjut_id);
		$this->db->where("inspektorat_id", 1);
		$this->db->where("revisi", 0);
		$this->db->where("deleted", 0);
		$sekretaris = $this->db->get()->row();
		Template::set('sekretaris', $sekretaris);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
		$this->db->where("internal_tlhp_tindaklanjut_id", $tindaklanjut_id);
		$this->db->where("inspektorat_id", $pemeriksa->inspektorat_id);
		$this->db->where("revisi", 0);
		$this->db->where("deleted", 0);
		$inspektorat = $this->db->get()->row();
		Template::set('inspektorat', $inspektorat);
		
		Template::set('id', $rekomendasi_id);
		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title', 'Cetak Tindak Lanjut');
		Template::render('print_layout');
	}
	
	public function Cetak_ba()
	{
		$this->auth->restrict('Tlhp.Internal.Cetak_ba');
		
		$this->db->select("a.auditee_id as satker_id, b.esselon_id as eselon_id, b.inspektorat_id", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b", "a.auditee_id = b.id", "LEFT");
		$this->db->where("a.users_id", $this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		if ($this->input->post('submit')) {
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$satker_id 	   = $this->input->post('satker_id');
			
			$this->db->select("*", false);
			$this->db->from("z_manajemen_auditee");
			$this->db->where("id", $satker_id);
			$satker = $this->db->get()->row();
			Template::set('satker', $satker);
			
			$this->db->select("b.*", false);
			$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
			$this->db->join("z_audit_internal_tlhp b", "a.internal_tlhp_id = b.id");
			$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.internal_tlhp_rekomendasi_id = c.id");
			$this->db->where("DATE(a.closing_on) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
			$this->db->where("a.deleted", 0);
			$this->db->where("b.deleted", 0);
			$this->db->where("c.deleted", 0);
			$this->db->where("a.closing", 1);
			$this->db->where("c.satker_id", $satker_id);
			$this->db->group_by("a.internal_tlhp_id");
			$this->db->order_by("b.tahun_anggaran", "ASC");
			$lhp = $this->db->get()->result();
			Template::set('lhp', $lhp);
			
			if (!$lhp) {
				Template::set_message('Data tindak lanjut tidak tersedia', 'error');
			}
		} else {
			$tanggal_awal  = date('Y-m-d');
			$tanggal_akhir = date('Y-m-d');
			if ($this->auth->role_id() == 1) {
				$satker_id 	   = '';
			} else {
				$satker_id 	   = $users->satker_id;
			}
		}
		
		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) {
			$list_satker[$row->id] = $row->nama;
		}
		Template::set('list_satker', $list_satker);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title', 'Cetak Berita Acara Tindak Lanjut');
		Template::render();
	}
	
	public function cetak_ba_print()
	{
		$this->auth->restrict('Tlhp.Internal.Cetak_ba');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$satker_id 	   = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditee");
		$this->db->where("id", $satker_id);
		$satker = $this->db->get()->row();
		Template::set('satker', $satker);
		
		$this->db->select("b.*", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp b", "a.internal_tlhp_id = b.id");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.internal_tlhp_rekomendasi_id = c.id");
		$this->db->where("DATE(a.closing_on) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->where("c.deleted", 0);
		$this->db->where("a.closing", 1);
		$this->db->where("c.satker_id", $satker_id);
		$this->db->group_by("a.internal_tlhp_id");
		$this->db->order_by("b.tahun_anggaran", "ASC");
		$lhp = $this->db->get()->result();
		Template::set('lhp', $lhp);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title', 'Cetak Berita Acara Tindak Lanjut');
		Template::render('print_layout');
	}
	
	public function monitoring_laporan()
	{
		$this->auth->restrict('Tlhp.Internal.Monitoring_laporan');
		if ($this->input->post('cari'))
		{
			$unit_kerja    	   = $this->input->post('unit_kerja');
			$tanggal_awal  	   = $this->input->post('tanggal_awal');
			$tanggal_akhir 	   = $this->input->post('tanggal_akhir');
			$auditor_id    	   = $this->input->post('auditor_id');
			$laporan       	   = $this->input->post('laporan');
			$serah_terima  	   = $this->input->post('serah_terima');
			$database_tl   	   = $this->input->post('database_tl');
			$program_prioritas = $this->input->post('program_prioritas');
			
			
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
			
		}
		else
		{
			$unit_kerja 	   = 'ALL';
			$tanggal_awal      = date('Y-01-01');
			$tanggal_akhir     = date('Y-12-31');
			$auditor_id 	   = 'ALL';
			$laporan       	   = 'ALL';
			$serah_terima  	   = 'ALL';
			$database_tl   	   = 'ALL';
			$program_prioritas = 'ALL';
			
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		
		$pelaksana_id = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());
		
		$this->db->select("a.*, b.nomor as nomor_surat_tugas, c.nama as unit_kerja, d.file_pendukung as laporan, e.file_pendukung as bukti_serah_terima, f.id as lhp_id", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor x","a.id = x.internal_id AND x.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_lampiran d","a.id = d.internal_id AND d.kategori = 'LAPORAN PENUGASAN' AND d.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_lampiran e","a.id = e.internal_id AND e.kategori = 'BUKTI SERAH TERIMA' AND e.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_tlhp f","a.id = f.internal_id AND f.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor h","x.auditor_id = h.id","LEFT");
		$this->db->where("b.status", 2);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.database_tl", 1);
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22)
		{
			if ($unit_kerja != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$unit_kerja);
			}
		}
		else
		{
			if ($pelaksana_id != '')
			{
				if ($unit_kerja != 'ALL')
				{
					$this->db->where("(a.pelaksana_id='$unit_kerja' OR h.inspektorat_id='$unit_kerja')");
				}
				else
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
			}
			else
			{
				if ($unit_kerja != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$unit_kerja);
				}
			}
		}
		if ($laporan != 'ALL')
		{
			if ($laporan == 1)
			{
				$this->db->where("d.file_pendukung !=",NULL);
			}
			else
			{
				$this->db->where("d.file_pendukung =",NULL);
			}
		}
		if ($serah_terima != 'ALL')
		{
			if ($serah_terima == 1)
			{
				$this->db->where("e.file_pendukung !=",NULL);
			}
			else
			{
				$this->db->where("e.file_pendukung =",NULL);
			}
		}
		if ($database_tl != 'ALL')
		{
			if ($database_tl == 0)
			{
				$this->db->where("f.id =", null);
			}
			else if ($database_tl == 1)
			{
				$this->db->where("f.id !=", null);
				$this->db->where("a.verifikasi_database_tl", 0);
			}
			else
			{
				$this->db->where("f.id !=", null);
				$this->db->where("a.verifikasi_database_tl", 1);
			}
		}
		if ($auditor_id != 'ALL')
		{
			$this->db->where("x.auditor_id", $auditor_id);
		}
		if ($program_prioritas != 'ALL')
		{
			$this->db->where("a.program_prioritas", $program_prioritas);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("a.start_date","ASC");
		$this->db->order_by("a.pelaksana_id","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		$list_unit_kerja['ALL'] = 'Pilih Semua';
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22)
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
		foreach ($query_pelaksana as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);
		
		$list_auditor['ALL'] = 'Pilih Semua';
		$query_tujuan = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tujuan as $row) { $list_auditor[$row->id] = $row->nama; }
		Template::set('list_auditor', $list_auditor);

		Template::set('unit_kerja', $unit_kerja);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('auditor_id', $auditor_id);
		Template::set('laporan', $laporan);
		Template::set('serah_terima', $serah_terima);
		Template::set('database_tl', $database_tl);
		Template::set('program_prioritas', $program_prioritas);
		Template::set('toolbar_title', 'Monitoring Laporan Audit');
		Template::render('wide_simwas');
	}
	
	public function monitoring_laporan_checklist()
	{
		$this->auth->restrict('Tlhp.Internal.Monitoring_laporan');
		$internal_id = base64_decode($this->uri->segment(4));
		if ($this->input->post('submit'))
		{
			$internal_id = $this->input->post('internal_id');
			$catatan 		 = $this->input->post('catatan');
			$data = array(
				'verifikasi_database_tl' => 1,
				'catatan_database_tl'    => $catatan,
				'tanggal_database_tl'    => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $internal_id);
			$hasil = $this->db->update("z_audit_internal", $data);
			if ($hasil)
			{
				Template::set_message('Database TL berhasil di checklist', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/monitoring_laporan/');
			}
			else
			{
				Template::set_message('Database TL gagal di checklist', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/monitoring_laporan/');
			}
		}
		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title', 'Checklist Database TL');
		Template::render();
	}
	
	public function get_sub_kelompok_temuan()
	{
		$kode_kelompok = $this->input->post('kode_kelompok');
		$this->db->select('*');
		$this->db->from('z_parameter_pengawasan_kelompok_temuan_sub');
		$this->db->where('kode_kelompok', $kode_kelompok);
		$this->db->where('kategori', 'INTERNAL');
		$this->db->where('deleted', 0);
		$result =  $this->db->get()->result();
		
		die(json_encode($result));
	}
	
	public function get_jenis_kelompok_temuan()
	{
		$kode_kelompok 		 = $this->input->post('kode_kelompok');
		$kode_kelompok_sub = $this->input->post('kode_kelompok_sub');
		$this->db->select('*');
		$this->db->from('z_parameter_pengawasan_kelompok_temuan_jenis');
		$this->db->where('kode_kelompok', $kode_kelompok);
		$this->db->where('kode_sub_kelompok', $kode_kelompok_sub);
		$this->db->where('kategori', 'INTERNAL');
		$this->db->where('deleted', 0);
		$result =  $this->db->get()->result();
		
		die(json_encode($result));
	}
	
	public function get_satker()
	{
		$eselon_id = $this->input->post('eselon_id');
		$this->db->select('*');
		$this->db->from('z_manajemen_auditee');
		$this->db->where('esselon_id', $eselon_id);
		$this->db->where('deleted', 0);
		$this->db->order_by('nama');
		$result =  $this->db->get()->result();
		die(json_encode($result));
	}
	
	public function get_status($status)
	{
		if($status == 1){
			$data['status'] = "Sesuai";
			$data['background'] = "#28a745";
		}else if($status == 2){
			$data['status'] = "Belum Sesuai";
			$data['background'] = "#dc3545";
		}else if($status == 3){
			$data['status'] = "Belum Ditindaklanjuti";
			$data['background'] = "#808080";
		}else if($status == 4){
			$data['status'] = "Tidak Dapat Ditindaklanjuti";
			$data['background'] = "#17a2b8";
		}else{
			$data['status'] = "Belum Ditindaklanjuti";
			$data['background'] = "#808080";
		}
		
		return $data;
	}

	public function lhp_manage_tindaklanjut_penyetoran()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id  = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_id = base64_decode($this->uri->segment(5));
		$internal_tlhp_penyetoran_id   = base64_decode($this->uri->segment(6));

		$header = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('header', $header);
		
		$detail = $this->audit_internal_tlhp_model->get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id);
		Template::set('detail', $detail);

		$penyetoran = $this->audit_internal_tlhp_model->get_tindaklanjut_penyetoran_detail($internal_tlhp_penyetoran_id);
		Template::set('penyetoran', $penyetoran);

		$lampiran = $this->audit_internal_tlhp_model->get_lampiran_list($internal_tlhp_tindaklanjut_id, 'TINDAKLANJUT');
		Template::set('lampiran', $lampiran);
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $internal_tlhp_tindaklanjut_id);
		Template::set('internal_tlhp_penyetoran_id', $internal_tlhp_penyetoran_id);
		Template::set('toolbar_title', 'Mapping Bukti Dukung Penyetoran');
		Template::render();
	}

	public function lhp_reminder_tindaklanjut_penyetoran()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_rekomendasi_id  = base64_decode($this->uri->segment(4));
		$internal_tlhp_tindaklanjut_id = base64_decode($this->uri->segment(5));

		$header = $this->audit_internal_tlhp_model->get_rekomendasi_detail($internal_tlhp_rekomendasi_id);
		Template::set('header', $header);
		
		$detail = $this->audit_internal_tlhp_model->get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id);
		Template::set('detail', $detail);
		
		Template::set('internal_tlhp_rekomendasi_id', $internal_tlhp_rekomendasi_id);
		Template::set('internal_tlhp_tindaklanjut_id', $internal_tlhp_tindaklanjut_id);
		Template::set('toolbar_title', 'Reminder Penyetoran');
		Template::render();
	}

	public function save_lhp_tindaklanjut_penyetoran()
	{
		$this->auth->restrict('Tlhp.Internal.Lhp');
		$internal_tlhp_tindaklanjut_id = $this->input->post('internal_tlhp_tindaklanjut_id');
		$internal_tlhp_penyetoran_id   = $this->input->post('internal_tlhp_penyetoran_id');
		$bukti_dukung 			       = $this->input->post('bukti_dukung');
		
		$data['bukti_dukung']      = $bukti_dukung;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $internal_tlhp_penyetoran_id);
		$hasil = $this->db->update("z_audit_internal_tlhp_tindaklanjut_penyetoran", $data);
		if ($hasil) {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'success';
			$result['msg']    = 'Data penyetoran berhasil disimpan';
		} else {
			$result['id']     = $internal_tlhp_tindaklanjut_id;
			$result['status'] = 'error';
			$result['msg']    = 'Data penyetoran gagal disimpan';
		}
		die(json_encode($result));
	}
}
