<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Eksternal extends Cms_Controller
{

	var $module_path = '/tlhp';
	var $controller_path = '/eksternal';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit_eksternal_model', null, true);
		$this->load->model('audit_eksternal_temuan_model', null, true);
		$this->load->model('audit_eksternal_temuan_kksa_model', null, true);
		$this->load->model('audit_eksternal_rekam_jejak_model', null, true);
		$this->load->model('audit_eksternal_satker_model', null, true);
		$this->load->model('audit_eksternal_rekomendasi_model', null, true);
		$this->load->model('audit_eksternal_rekomendasi_satker_model', null, true);
		$this->load->model('audit_eksternal_rencana_aksi_model', null, true);
		$this->load->model('audit_eksternal_tindak_lanjut_model', null, true);
		$this->load->model('audit_eksternal_kertas_kerja_model', null, true);
		$this->load->model('audit_eksternal_kertas_kerja_detail_model', null, true);
		$this->load->model('audit_eksternal_lampiran_model', null, true);

		$this->load->model('audit_eksternal_konsep_model', null, true);
		$this->load->model('audit_eksternal_konsep_temuan_model', null, true);
		$this->load->model('audit_eksternal_konsep_temuan_tanggapan_model', null, true);
		$this->load->model('audit_eksternal_konsep_temuan_satker_model', null, true);
		$this->load->model('audit_eksternal_konsep_pelaksana_model', null, true);
		$this->load->model('audit_eksternal_konsep_lampiran_model', null, true);
	}

	public function lhp()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		if ($this->input->post('cari')) {
			$tahun  = $this->input->post('tahun');
			$eselon = $this->input->post('eselon');
			$satker = $this->input->post('satker');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);
		} else {
			$tahun  = 'ALL';
			$eselon = 'ALL';
			$satker = 'ALL';

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);
		}

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon = $cek_auditee;
				if ($eselon != '' || $eselon != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$this->db->select("a.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.eksternal_id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "b.satker_id = c.id AND c.deleted = 0", "LEFT");
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun_audit", $tahun);
		}
		if ($eselon != 'ALL') {
			$this->db->where("c.esselon_id", $eselon);
		} else {
			if ($this->session->userdata('role_id') != 1) {
				if ($this->session->userdata('role_id') != 11) {
					if ($this->session->userdata('role_id') != 12) {
						if ($this->session->userdata('role_id') != 31) {
							if ($this->session->userdata('role_id') != 19) {
								if ($this->session->userdata('role_id') != 35) {
									if ($this->session->userdata('role_id') != 22) {
										if ($this->session->userdata('role_id') != 25) {
											$this->db->where("c.esselon_id IN ($impeselon)");
										}
									}
								}
							}
						}
					}
				}
			}
		}
		if ($satker != 'ALL') {
			$this->db->where("b.satker_id", $satker);
		}
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.tahun_audit", "DESC");
		$this->db->order_by("a.id", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('eselon', $eselon);
		Template::set('satker', $satker);
		Template::set('toolbar_title', 'Daftar LHP Eksternal');
		Template::render('wide_simwas');
	}

	public function lhp_pemantauan()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		if ($this->input->post('cari')) {
			$tahun_audit    = $this->input->post('tahun_audit');
			$eksternal_id   = $this->input->post('eksternal_id');
			$inspektorat_id = $this->input->post('inspektorat_id');
			$eselon_id      = $this->input->post('eselon_id');
			$satker_id      = $this->input->post('satker_id');
			$status_by      = $this->input->post('status_by');
			$status_tl      = $this->input->post('status_tl');
			$status_tl2     = $this->input->post('status_tl2');
			$status         = $this->input->post('status');
			$status_bpk     = $this->input->post('status_bpk');
			$tanggal_awal   = $this->input->post('tanggal_awal');
			$tanggal_akhir  = $this->input->post('tanggal_akhir');
			$tanggal_tindaklanjut = $this->input->post('tanggal_tindaklanjut');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);
		} else {
			$tahun_audit    = date('Y');
			$eksternal_id   = 'ALL';
			$inspektorat_id = 'ALL';
			$eselon_id      = 'ALL';
			$satker_id      = 'ALL';
			$status_by      = 'ITJEN';
			$status_tl      = 'ALL';
			$status_tl2     = 'ALL';
			$status         = 'ALL';
			$status_bpk     = 'ALL';
			$tanggal_awal         = date('Y-01-01');
			$tanggal_akhir        = date('Y-12-t');
			$tanggal_tindaklanjut = 'ALL';

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);
		}

		$list_lhp['ALL'] = 'Pilih Semua';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_inspektorat['ALL'] = 'Pilih Semua';
			$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id NOT IN ('1','2') ORDER BY nama ASC")->result();
			foreach ($query_inspektorat as $row) {
				$list_inspektorat[$row->id] = $row->nama;
			}
			Template::set('list_inspektorat', $list_inspektorat);

			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$list_inspektorat['ALL'] = 'Pilih Semua';
				Template::set('list_inspektorat', $list_inspektorat);

				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon_id = $cek_auditee;
				if ($eselon_id != '' || $eselon_id != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());

				$list_inspektorat['ALL'] = 'Pilih Semua';
				$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$cek_inspektorat' ORDER BY nama ASC")->result();
				foreach ($query_inspektorat as $row) {
					$list_inspektorat[$row->id] = $row->nama;
				}
				Template::set('list_inspektorat', $list_inspektorat);

				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			}
		}

		if ($this->session->userdata('role_id') == 31) {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND status IN('9','12') AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		} else {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		}

		$list_status = array(
			'ALL' => 'Pilih Semua',
			'0' => 'Belum Ditindaklanjuti',
			'2' => 'Belum Sesuai',
			'3' => 'Tidak Dapat Ditindaklanjuti',
			'4' => 'Sudah Sesuai',
		);
		Template::set('list_status', $list_status);

		$list_status_tl2 = array(
			'PENDING' => 'Proses Pengajuan',
			'DONE'    => 'Proses Selesai',
			'ALL'     => 'Seluruh Tindak Lanjut',
		);
		Template::set('list_status_tl2', $list_status_tl2);

		$result = $this->audit_eksternal_model->get_eksternal($tahun_audit, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_tl2, $status, $status_bpk, $tanggal_tindaklanjut, $tanggal_awal, $tanggal_akhir);
		Template::set('result', $result);

		Template::set('tahun_audit', $tahun_audit);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('status_by', $status_by);
		Template::set('status_tl', $status_tl);
		Template::set('status_tl2', $status_tl2);
		Template::set('status', $status);
		Template::set('status_bpk', $status_bpk);
		Template::set('tanggal_tindaklanjut', $tanggal_tindaklanjut);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title', 'Daftar LHP Eksternal');
		Template::render('wide_simwas');
	}

	public function lhp_konsep()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		if ($this->input->post('cari')) {
			$tahun  = $this->input->post('tahun');
			$eselon = $this->input->post('eselon');
			$satker = $this->input->post('satker');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);
		} else {
			$tahun  = 'ALL';
			$eselon = 'ALL';
			$satker = 'ALL';

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);
		}

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon = $cek_auditee;
				if ($eselon != '' || $eselon != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$this->db->select("a.*", false);
		$this->db->from("z_audit_eksternal_konsep a");
		$this->db->join("z_audit_eksternal_konsep_temuan b", "a.id = b.eksternal_konsep_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_konsep_temuan_satker c", "b.id = c.eksternal_konsep_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee d", "c.satker_id = d.id AND d.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee e", "d.esselon_id = e.id AND e.deleted = 0", "LEFT");
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun_audit", $tahun);
		}
		if ($eselon != 'ALL') {
			$this->db->where("d.esselon_id", $eselon);
		} else {
			if ($this->session->userdata('role_id') != 1) {
				if ($this->session->userdata('role_id') != 11) {
					if ($this->session->userdata('role_id') != 12) {
						if ($this->session->userdata('role_id') != 31) {
							if ($this->session->userdata('role_id') != 19) {
								if ($this->session->userdata('role_id') != 35) {
									if ($this->session->userdata('role_id') != 22) {
										if ($this->session->userdata('role_id') != 25) {
											$this->db->where("d.esselon_id IN ($impeselon)");
										}
									}
								}
							}
						}
					}
				}
			}
		}
		if ($satker != 'ALL') {
			$this->db->where("c.satker_id", $satker);
		}
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.tahun_audit", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('eselon', $eselon);
		Template::set('satker', $satker);
		Template::set('toolbar_title', 'Daftar Konsep LHP');
		Template::render();
	}

	public function lhp_daftar()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');

		$this->db->select("a.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.eksternal_id AND b.deleted = 0", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.tahun_audit", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title', 'Daftar LHP Eksternal');
		Template::render();
	}

	public function lhp_daftar_temuan()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*", false);
		$this->db->from("z_audit_eksternal_temuan a");
		$this->db->join("z_audit_eksternal_satker b", "a.id = b.temuan_id", "LEFT");
		$this->db->where("a.eksternal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.nomor", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Daftar Temuan Eksternal');
		Template::render();
	}

	public function lhp_daftar_rekomendasi()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*", false);
		$this->db->from("z_audit_eksternal_rekomendasi a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.rekomendasi_id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id", "LEFT");
		$this->db->where("a.eksternal_temuan_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Daftar Rekomendasi Eksternal');
		Template::render();
	}

	public function lhp_daftar_rekomendasi_satker()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.kode as eselon, c.nama as satker", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b", "a.esselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan e", "a.eksternal_temuan_id = e.id", "LEFT");
		$this->db->where("a.rekomendasi_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->where("e.deleted", 0);
		$this->db->order_by("a.nomor");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Daftar Rekomendasi Eksternal');
		Template::render();
	}

	public function lhp_add()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", "LHP");
		$this->db->where("kode", $id);
		$detail_lhp = $this->db->get()->result();
		Template::set('detail_lhp', $detail_lhp);

		if ($detail) {
			$tanggal_lhp          = $detail->tanggal_lhp;
			$tanggal_mulai        = $detail->tanggal_mulai;
			$tanggal_selesai      = $detail->tanggal_selesai;
			$tahun_anggaran       = $detail->tahun_anggaran;
			$tahun_anggaran_awal  = $detail->tahun_anggaran_awal;
			$tahun_anggaran_akhir = $detail->tahun_anggaran_akhir;
			$tahun_audit          = $detail->tahun_audit;

			Template::set('toolbar_title', 'Ubah LHP Eksternal');
		} else {
			$tanggal_lhp          = date('Y-m-d');
			$tanggal_mulai        = date('Y-m-d');
			$tanggal_selesai      = date('Y-m-d');
			$tahun_anggaran       = date('Y');
			$tahun_anggaran_awal  = date('Y');
			$tahun_anggaran_akhir = date('Y');
			$tahun_audit          = date('Y');

			Template::set('toolbar_title', 'Tambah LHP Eksternal');
		}

		if ($this->input->post('submit')) {
			$this->save_lhp();
		}

		Template::set('tanggal_lhp', $tanggal_lhp);
		Template::set('tanggal_mulai', $tanggal_mulai);
		Template::set('tanggal_selesai', $tanggal_selesai);
		Template::set('tahun_anggaran', $tahun_anggaran);
		Template::set('tahun_anggaran_awal', $tahun_anggaran_awal);
		Template::set('tahun_anggaran_akhir', $tahun_anggaran_akhir);
		Template::set('tahun_audit', $tahun_audit);
		Template::render();
	}

	public function lhp_lampiran_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$lhp_id = base64_decode($this->uri->segment(4));
		$id     = base64_decode($this->uri->segment(5));

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_lampiran", $data);
		if ($hasil) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_lampiran");
			$this->db->where("id", $id);
			$cek_lampiran = $this->db->get()->row();
			if ($cek_lampiran) {
				// $dir = './uploads/lampiran/tlhp/' . $cek_lampiran->file_pendukung;
				// unlink($dir);
			}

			Template::set_message('Berhasil Menghapus Lampiran LHP', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/lhp_add/' . base64_encode($lhp_id));
		} else {
			Template::set_message('Gagal Menghapus Lampiran LHP', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/lhp_add/' . base64_encode($lhp_id));
		}
	}

	public function lhp_konsep_add()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$id = base64_decode($this->uri->segment(4));
		if ($id) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_konsep");
			$this->db->where("id", $id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_konsep_pelaksana");
			$this->db->where("eksternal_konsep_id", $id);
			$detail_pelaksana = $this->db->get()->result();
			Template::set('detail_pelaksana', $detail_pelaksana);

			$tanggal_st           = $detail->tanggal_st;
			$tanggal_audit_awal  = $detail->tanggal_audit_awal;
			$tanggal_audit_akhir  = $detail->tanggal_audit_akhir;
			$tahun_anggaran_awal  = $detail->tahun_anggaran_awal;
			$tahun_anggaran_akhir = $detail->tahun_anggaran_akhir;
			$tahun_audit          = $detail->tahun_audit;
		} else {
			$tanggal_st           = date('Y-m-d');
			$tanggal_audit_awal  = date('Y-m-d');
			$tanggal_audit_akhir  = date('Y-m-d');
			$tahun_anggaran_awal  = date('Y');
			$tahun_anggaran_akhir = date('Y');
			$tahun_audit          = date('Y');
		}

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) {
			$list_posisi[$row->id] = $row->posisi_name;
		}
		Template::set('list_posisi', $list_posisi);

		if ($this->input->post('submit')) {
			$this->save_lhp_konsep();
		}

		Template::set('tanggal_st', $tanggal_st);
		Template::set('tanggal_audit_awal', $tanggal_audit_awal);
		Template::set('tanggal_audit_akhir', $tanggal_audit_akhir);
		Template::set('tahun_anggaran_awal', $tahun_anggaran_awal);
		Template::set('tahun_anggaran_akhir', $tahun_anggaran_akhir);
		Template::set('tahun_audit', $tahun_audit);
		Template::set('toolbar_title', 'Tambah Konsep LHP');
		Template::render();
	}

	public function lhp_konsep_excel()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$lhp_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nomor as no_tp, b.judul as judul_konsep, b.nilai as nilai_konsep, d.id as tanggapan_id, d.tanggapan, d.nilai as nilai_tanggapan, f.kode as eselon_kode, e.nama as satker_nama, h.kode as eselon_kode2, g.nama as satker_nama2", false);
		$this->db->from("z_audit_eksternal_konsep a");
		$this->db->join("z_audit_eksternal_konsep_temuan b", "a.id = b.eksternal_konsep_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_konsep_temuan_satker c", "a.id = c.eksternal_konsep_id AND b.id = c.eksternal_konsep_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_konsep_temuan_tanggapan d", "a.id = d.eksternal_konsep_id AND b.id = d.eksternal_konsep_temuan_id AND c.satker_id = d.satker_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id", "LEFT");
		$this->db->join("z_manajemen_auditee g", "c.satker_id = g.id", "LEFT");
		$this->db->join("z_manajemen_auditee h", "g.esselon_id = h.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $lhp_id);
		$this->db->order_by("b.nomor");
		$result = $this->db->get()->result_array();

		include APPPATH . 'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;

		// table header
		$excel->getActiveSheet()->setCellValue('A1', 'KONSEP TEMUAN');
		$excel->getActiveSheet()->setCellValue('A3', 'Tahun : ' . $result[0]['tahun_audit']);
		$excel->getActiveSheet()->setCellValue('A4', 'No ST Pemeriksaan : ' . $result[0]['nomor_st']);
		$excel->getActiveSheet()->setCellValue('A5', 'Judul Pemeriksaan : ' . $result[0]['judul']);
		$excel->getActiveSheet()->setCellValue('A6', 'Instansi Pemeriksa : ' . $result[0]['instansi_pemeriksaan']);
		$excel->getActiveSheet()->setCellValue('A7', 'Jenis Pemeriksaan : ' . $result[0]['jenis_pemeriksaan_nama']);

		$excel->getActiveSheet()->setCellValue('A9', 'No. TP');
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);

		$excel->getActiveSheet()->setCellValue('B9', 'Judul Konsep');
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(50);

		$excel->getActiveSheet()->setCellValue('C9', 'Nilai Konsep');
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('D9', 'Eselon I');
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('E9', 'Satuan Kerja');
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(40);

		$excel->getActiveSheet()->setCellValue('F9', 'Tanggapan');
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(100);

		$excel->getActiveSheet()->setCellValue('G9', 'Nilai Tanggapan');
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
		// end table header

		$excel->getActiveSheet()->getStyle('A1:S9')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A9:S9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A9:S9')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A10:S999')->getAlignment()->setWrapText(true);

		$excel->getActiveSheet()->getStyle('A10:S999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A10:A999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('C10:C999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('G10:G999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

		$styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));

		$jumlah_data = count($result);
		$j = 10;

		for ($i = 0; $i < $jumlah_data; $i++) {
			if (trim($result[$i]['tanggapan']) != '') {
				$uraian_tanggapan[$i] = $wizard_html->toRichTextObject($result[$i]['tanggapan'] . '<br>');
			} else {
				$uraian_tanggapan[$i] = "\n";
			}

			if ($result[$i]['tanggapan_id'] == null) {
				$eselon_kode[$i] = $result[$i]['eselon_kode2'];
				$satker_nama[$i] = $result[$i]['satker_nama2'];
			} else {
				$eselon_kode[$i] = $result[$i]['eselon_kode'];
				$satker_nama[$i] = $result[$i]['satker_nama'];
			}
			$excel->getActiveSheet()->setCellValue('A' . $j, $result[$i]['no_tp']);
			$excel->getActiveSheet()->setCellValue('B' . $j, $result[$i]['judul_konsep']);
			$excel->getActiveSheet()->setCellValue('C' . $j, ($result[$i]['nilai_konsep'] * 1));
			$excel->getActiveSheet()->setCellValue('D' . $j, $eselon_kode[$i]);
			$excel->getActiveSheet()->setCellValue('E' . $j, $satker_nama[$i]);
			$excel->getActiveSheet()->setCellValue('F' . $j, trim($uraian_tanggapan[$i]));
			$excel->getActiveSheet()->setCellValue('G' . $j, ($result[$i]['nilai_tanggapan'] * 1));
			$j = $j + 1;
		}
		$excel->getActiveSheet()->getStyle('A9:G' . ($j - 1))->applyFromArray($styleArray);

		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Konsep Temuan");
		$excel->setActiveSheetIndex(0);
		$fileName = 'Konsep Temuan - ' . $result[0]['judul'] . '.xlsx';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="' . $fileName . '"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$objWriter->save('php://output');
		exit();
	}

	public function save_lhp()
    {
        $this->auth->restrict('Tlhp.Eksternal.Lhp');
        $id                   = $this->input->post('id');
        $nomor                = $this->input->post('nomor');
        $judul                = $this->input->post('judul');
        $instansi_penerbit    = $this->input->post('instansi_penerbit');
        $jenis_pemeriksa_id   = $this->input->post('jenis_pemeriksa_id');
        $jenis_pemeriksa_nama = $this->input->post('jenis_pemeriksa_nama');
        $tanggal_lhp          = $this->input->post('tanggal_lhp');
        $tahun_anggaran_awal  = $this->input->post('tahun_anggaran_awal');
        $tahun_anggaran_akhir = $this->input->post('tahun_anggaran_akhir');
        $tahun_audit          = $this->input->post('tahun_audit');
        $tanggal_mulai        = $this->input->post('tanggal_mulai');
        $tanggal_selesai      = $this->input->post('tanggal_selesai');
        $dasar_pemeriksaan    = $this->input->post('dasar_pemeriksaan');
        $tujuan_pemeriksaan   = $this->input->post('tujuan_pemeriksaan');
        $ruang_lingkup        = $this->input->post('ruang_lingkup');
        $unit_kerja           = $this->input->post('unit_kerja');

        // Tangkap multi-provinsi & multi-kabupaten
        $post_prov = $this->input->post('provinsi_id');
        $post_kab  = $this->input->post('kabupaten_id');

        $provinsi_id = ($unit_kerja == 'daerah' && !empty($post_prov))
            ? (is_array($post_prov) ? implode(',', array_filter($post_prov)) : $post_prov)
            : null;
        $kabupaten_id = ($unit_kerja == 'daerah' && !empty($post_kab))
            ? (is_array($post_kab) ? implode(',', array_filter($post_kab)) : $post_kab)
            : null;

        $uploaddir            = './uploads/lampiran/tlhp/';
        $nama_file_pelaksana  = "0";
        $nama_file            = "0";

        $config = array(
            'upload_path'   => $uploaddir,
            'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
            'remove_spaces' => FALSE,
            'overwrite'     => TRUE,
        );
        $this->load->library('upload', $config);
        $lampiran_pelaksana = array();
        if (!empty($_FILES['lampiran_pelaksana']['error'])) {
            foreach ($_FILES['lampiran_pelaksana']['error'] as $key => $error) {
                if ($error == UPLOAD_ERR_OK) {
                    $_FILES['lampiran_pelaksana[]']['name']     = $_FILES['lampiran_pelaksana']['name'][$key];
                    $_FILES['lampiran_pelaksana[]']['type']     = $_FILES['lampiran_pelaksana']['type'][$key];
                    $_FILES['lampiran_pelaksana[]']['tmp_name'] = $_FILES['lampiran_pelaksana']['tmp_name'][$key];
                    $_FILES['lampiran_pelaksana[]']['error']    = $_FILES['lampiran_pelaksana']['error'][$key];
                    $_FILES['lampiran_pelaksana[]']['size']     = $_FILES['lampiran_pelaksana']['size'][$key];
                    $nama_file  = time() . '_' . $_FILES['lampiran_pelaksana']["name"][$key];
                    $size_file  = $_FILES['lampiran_pelaksana']['size'][$key];
                    $ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
                    $lampiran_pelaksana[] = $nama_file;
                    $config['file_name']  = $nama_file;
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('lampiran_pelaksana[]')) {
                        $upload = $this->upload->data();
                        $file_path = $upload['full_path'];
                        $result_file = check_file_content($file_path);
                        if ($result_file['status']) {
                            $fileStatus = true;
                        } else {
                            $fileStatus = false;
                            $error = array('error' => $result_file['error']);
                            unlink($file_path);
                        }
                        if ($fileStatus) {
                            $nama_file_pelaksana = $upload['file_name'];
                        }
                    }
                }
            }
        }

        $tanggal         = ($tanggal_lhp != '') ? $tanggal_lhp : null;
        $tanggal_mulai   = ($tanggal_mulai != '') ? $tanggal_mulai : null;
        $tanggal_selesai = ($tanggal_selesai != '') ? $tanggal_selesai : null;

        $data = array(
            "nomor"                  => $nomor,
            "judul"                  => $judul,
            "instansi_penerbit"      => $instansi_penerbit,
            "jenis_pemeriksaan_id"   => $jenis_pemeriksa_id,
            "jenis_pemeriksaan_nama" => $jenis_pemeriksa_nama,
            "tanggal_lhp"            => $tanggal,
            "tahun_anggaran"         => $tahun_anggaran_awal,
            "tahun_anggaran_awal"    => $tahun_anggaran_awal,
            "tahun_anggaran_akhir"   => $tahun_anggaran_akhir,
            "tahun_audit"            => $tahun_audit,
            "tanggal_mulai"          => $tanggal_mulai,
            "tanggal_selesai"        => $tanggal_selesai,
            "dasar_pemeriksaan"      => $dasar_pemeriksaan,
            "tujuan_pemeriksaan"     => $tujuan_pemeriksaan,
            "ruang_lingkup"          => $ruang_lingkup,
            "unit_kerja"             => $unit_kerja,
            "provinsi_id"            => $provinsi_id,
            "kabupaten_id"           => $kabupaten_id,
        );

        if ($id != '') {
            if ($nama_file_pelaksana != 0) {
                $data['lampiran_pelaksana'] = $nama_file_pelaksana;
            }
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_audit_eksternal", $data);
            if ($hasil) {
                $config2 = array(
                    'upload_path'   => $uploaddir,
                    'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
                    'remove_spaces' => FALSE,
                    'overwrite'     => TRUE,
                );
                $this->load->library('upload', $config2);
                $lampiran_lhp = array();
                if (!empty($_FILES['lampiran_lhp']['error'])) {
                    foreach ($_FILES['lampiran_lhp']['error'] as $key => $error) {
                        if ($error == UPLOAD_ERR_OK) {
                            $_FILES['lampiran_lhp[]']['name']     = $_FILES['lampiran_lhp']['name'][$key];
                            $_FILES['lampiran_lhp[]']['type']     = $_FILES['lampiran_lhp']['type'][$key];
                            $_FILES['lampiran_lhp[]']['tmp_name'] = $_FILES['lampiran_lhp']['tmp_name'][$key];
                            $_FILES['lampiran_lhp[]']['error']    = $_FILES['lampiran_lhp']['error'][$key];
                            $_FILES['lampiran_lhp[]']['size']     = $_FILES['lampiran_lhp']['size'][$key];
                            $nama_file2     = time() . '_' . $_FILES['lampiran_lhp']["name"][$key];
                            $size_file2     = $_FILES['lampiran_lhp']['size'][$key];
                            $ext_file2      = pathinfo($nama_file2, PATHINFO_EXTENSION);
                            $lampiran_lhp[] = $nama_file2;
                            $config2['file_name'] = $nama_file2;
                            $this->upload->initialize($config2);

                            if ($this->upload->do_upload('lampiran_lhp[]')) {
                                $upload2 = $this->upload->data();
                                $file_path2 = $upload2['full_path'];
                                $result_file2 = check_file_content($file_path2);
                                if ($result_file2['status']) {
                                    $fileStatus2 = true;
                                } else {
                                    $fileStatus2 = false;
                                    $error = array('error' => $result_file2['error']);
                                    unlink($file_path2);
                                }
                                if ($fileStatus2) {
                                    $data_lampiran = array(
                                        "kode"           => $id,
                                        "kategori"       => 'LHP',
                                        "keterangan"     => $judul,
                                        "file_pendukung" => $upload2['file_name'],
                                        "file_ukuran"    => $size_file2,
                                        "file_tipe"      => strtolower($ext_file2),
                                        "created_by"     => $this->auth->user_id(),
                                        "created_username" => $this->auth->user_name(),
                                        "created_on"     => date('Y-m-d H:i:s', time()),
                                    );
                                    $this->audit_eksternal_lampiran_model->insert($data_lampiran);
                                }
                            }
                        }
                    }
                }

                Template::set_message('Berhasil Merubah LHP Eksternal', 'success');
                Template::redirect($this->module_path . $this->controller_path . '/lhp');
            } else {
                Template::set_message('Gagal Merubah LHP Eksternal', 'error');
                Template::redirect($this->module_path . $this->controller_path . '/lhp');
            }
        } else {
            $data['lampiran']           = $nama_file;
            $data['lampiran_pelaksana'] = $nama_file_pelaksana;
            $data['created_by']         = $this->auth->user_id();
            $data['created_username']   = $this->auth->user_name();
            $data['created_on']         = date('Y-m-d H:i:s', time());
            $hasil = $this->audit_eksternal_model->insert($data);
            if ($hasil) {
                $config = array(
                    'upload_path'   => $uploaddir,
                    'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
                    'remove_spaces' => FALSE,
                    'overwrite'     => TRUE,
                );
                $this->load->library('upload', $config);
                $lampiran_lhp = array();
                if (!empty($_FILES['lampiran_lhp']['error'])) {
                    foreach ($_FILES['lampiran_lhp']['error'] as $key => $error) {
                        if ($error == UPLOAD_ERR_OK) {
                            $_FILES['lampiran_lhp[]']['name']     = $_FILES['lampiran_lhp']['name'][$key];
                            $_FILES['lampiran_lhp[]']['type']     = $_FILES['lampiran_lhp']['type'][$key];
                            $_FILES['lampiran_lhp[]']['tmp_name'] = $_FILES['lampiran_lhp']['tmp_name'][$key];
                            $_FILES['lampiran_lhp[]']['error']    = $_FILES['lampiran_lhp']['error'][$key];
                            $_FILES['lampiran_lhp[]']['size']     = $_FILES['lampiran_lhp']['size'][$key];
                            $nama_file      = time() . '_' . $_FILES['lampiran_lhp']["name"][$key];
                            $size_file      = $_FILES['lampiran_lhp']['size'][$key];
                            $ext_file       = pathinfo($nama_file, PATHINFO_EXTENSION);
                            $lampiran_lhp[] = $nama_file;
                            $config['file_name'] = $nama_file;
                            $this->upload->initialize($config);

                            if ($this->upload->do_upload('lampiran_lhp[]')) {
                                $upload = $this->upload->data();
                                $file_path = $upload['full_path'];
                                $result_file = check_file_content($file_path);
                                if ($result_file['status']) {
                                    $fileStatus = true;
                                } else {
                                    $fileStatus = false;
                                    $error = array('error' => $result_file['error']);
                                    unlink($file_path);
                                }
                                if ($fileStatus) {
                                    $data_lampiran = array(
                                        "kode"           => $hasil,
                                        "kategori"       => 'LHP',
                                        "keterangan"     => $judul,
                                        "file_pendukung" => $upload['file_name'],
                                        "file_ukuran"    => $size_file,
                                        "file_tipe"      => strtolower($ext_file),
                                        "created_by"     => $this->auth->user_id(),
                                        "created_username" => $this->auth->user_name(),
                                        "created_on"     => date('Y-m-d H:i:s', time()),
                                    );
                                    $this->audit_eksternal_lampiran_model->insert($data_lampiran);
                                }
                            }
                        }
                    }
                }

                Template::set_message('Berhasil Menambahkan LHP Eksternal', 'success');
                Template::redirect($this->module_path . $this->controller_path . '/lhp');
            } else {
                Template::set_message('Gagal Menambahkan LHP Eksternal', 'error');
                Template::redirect($this->module_path . $this->controller_path . '/lhp');
            }
        }
    }

	public function save_lhp_konsep()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id                     = $this->input->post('id');
		$nomor_st               = $this->input->post('nomor_st');
		$judul                  = $this->input->post('judul');
		$instansi_pemeriksaan   = $this->input->post('instansi_pemeriksaan');
		$jenis_pemeriksaan_id   = $this->input->post('jenis_pemeriksaan_id');
		$jenis_pemeriksaan_nama = $this->input->post('jenis_pemeriksaan_nama');
		$tanggal_st             = $this->input->post('tanggal_st');
		$tahun_anggaran_awal    = $this->input->post('tahun_anggaran_awal');
		$tahun_anggaran_akhir   = $this->input->post('tahun_anggaran_akhir');
		$tahun_audit            = $this->input->post('tahun_audit');
		$tanggal_audit_awal     = $this->input->post('tanggal_audit_awal');
		$tanggal_audit_akhir    = $this->input->post('tanggal_audit_akhir');
		$dasar_pemeriksaan      = $this->input->post('dasar_pemeriksaan');
		$tujuan_pemeriksaan     = $this->input->post('tujuan_pemeriksaan');
		$ruang_lingkup          = $this->input->post('ruang_lingkup');
		$konsep_pelaksana_id    = $this->input->post('konsep_pelaksana_id');
		$nama                   = $this->input->post('nama');
		$posisi_id              = $this->input->post('posisi_id');
		$nama_file_lhp 			= "0";
		$uploaddir 				= './uploads/lampiran/tlhp/';

		$config = array(
			'upload_path'   => $uploaddir,
			'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
			'remove_spaces' => FALSE,
			'overwrite'     => TRUE,
		);
		$this->load->library('upload', $config);
		$lampiran_lhp = array();
		foreach ($_FILES['lampiran_lhp']['error'] as $key => $error) {
			if ($error == UPLOAD_ERR_OK) {
				$_FILES['lampiran_lhp[]']['name']       = $_FILES['lampiran_lhp']['name'][$key];
				$_FILES['lampiran_lhp[]']['type']       = $_FILES['lampiran_lhp']['type'][$key];
				$_FILES['lampiran_lhp[]']['tmp_name']   = $_FILES['lampiran_lhp']['tmp_name'][$key];
				$_FILES['lampiran_lhp[]']['error']      = $_FILES['lampiran_lhp']['error'][$key];
				$_FILES['lampiran_lhp[]']['size']       = $_FILES['lampiran_lhp']['size'][$key];
				$nama_file      = time() . '_' . $_FILES['lampiran_lhp']["name"][$key];
				$size_file      = $_FILES['lampiran_lhp']['size'][$key];
				$ext_file  	    = pathinfo($nama_file, PATHINFO_EXTENSION);
				$lampiran_lhp[] = $nama_file;
				$config['file_name']  = $nama_file;
				$this->upload->initialize($config);

				if ($this->upload->do_upload('lampiran_lhp[]')) {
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
						$nama_file_lhp = $upload['file_name'];
					}
				}
			}
		}

		$jumlah_pelaksana = COUNT($nama);
		if ($tanggal_st != '') {
			$tanggal = $tanggal_st;
		} else {
			$tanggal = null;
		}

		$data = array(
			"nomor_st"               => $nomor_st,
			"judul"                  => $judul,
			"instansi_pemeriksaan"   => $instansi_pemeriksaan,
			"jenis_pemeriksaan_id"   => $jenis_pemeriksaan_id,
			"jenis_pemeriksaan_nama" => $jenis_pemeriksaan_nama,
			"tanggal_st"             => $tanggal,
			"tahun_anggaran_awal"    => $tahun_anggaran_awal,
			"tahun_anggaran_akhir"   => $tahun_anggaran_akhir,
			"tahun_audit"            => $tahun_audit,
			"tanggal_audit_awal"     => $tanggal_audit_awal,
			"tanggal_audit_akhir"    => $tanggal_audit_akhir,
			"dasar_pemeriksaan"      => $dasar_pemeriksaan,
			"tujuan_pemeriksaan"     => $tujuan_pemeriksaan,
			"ruang_lingkup"          => $ruang_lingkup,
		);

		if ($id != '') {
			if ($nama_file_lhp != 0) {
				$data['lampiran_klhp']          = $nama_file_lhp;
			}
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_eksternal_konsep", $data);
			if ($hasil) {

				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_konsep_pelaksana");
				$this->db->where("eksternal_konsep_id", $id);
				$this->db->where("deleted", 0);
				$cek_pelaksana = $this->db->get()->row();
				if ($cek_pelaksana) {
					$data_delete_pelaksana['deleted'] = 1;
					$this->db->where("eksternal_konsep_id", $id);
					$hapus_pelaksana = $this->db->update("z_audit_eksternal_konsep_pelaksana", $data_delete_pelaksana);
					if ($hapus_pelaksana) {
						if ($jumlah_pelaksana > 0) {
							for ($a = 0; $a < $jumlah_pelaksana; $a++) {
								$data_pelaksana = array(
									"eksternal_konsep_id" => $id,
									"posisi_id"           => $posisi_id[$a],
									"nama"                => $nama[$a],
								);

								if ($konsep_pelaksana_id[$a] != '') {
									$data_pelaksana['modified_by']       = $this->auth->user_id();
									$data_pelaksana['modified_username'] = $this->auth->user_name();
									$data_pelaksana['modified_on']       = date('Y-m-d H:i:s', time());
									$data_pelaksana['deleted'] = 0;
									$this->db->where("id", $konsep_pelaksana_id[$a]);
									$this->db->update("z_audit_eksternal_konsep_pelaksana", $data_pelaksana);
								} else {
									$data_pelaksana['created_by']       = $this->auth->user_id();
									$data_pelaksana['created_username'] = $this->auth->user_name();
									$data_pelaksana['created_on']       = date('Y-m-d H:i:s', time());
									$this->audit_eksternal_konsep_pelaksana_model->insert($data_pelaksana);
								}
							}
						}
					}
				} else {
					if ($jumlah_pelaksana > 0) {
						for ($a = 0; $a < $jumlah_pelaksana; $a++) {
							$data_pelaksana[] = array(
								"eksternal_konsep_id" => $id,
								"posisi_id"           => $posisi_id[$a],
								"nama"                => $nama[$a],
								"created_by"          => $this->auth->user_id(),
								"created_username"    => $this->auth->user_name(),
								"created_on"          => date('Y-m-d H:i:s', time()),
							);
						}
						$this->audit_eksternal_konsep_pelaksana_model->insert_batch($data_pelaksana);
					}
				}

				Template::set_message('Berhasil Merubah Konsep LHP', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_konsep');
			} else {
				Template::set_message('Gagal Merubah Konsep LHP', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_konsep');
			}
		} else {
			$data['lampiran_klhp']    = $nama_file_lhp;
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_eksternal_konsep_model->insert($data);
			if ($hasil) {

				if ($jumlah_pelaksana > 0) {
					for ($a = 0; $a < $jumlah_pelaksana; $a++) {
						$data_pelaksana[] = array(
							"eksternal_konsep_id" => $hasil,
							"posisi_id"           => $posisi_id[$a],
							"nama"                => $nama[$a],
							"created_by"          => $this->auth->user_id(),
							"created_username"    => $this->auth->user_name(),
							"created_on"          => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_eksternal_konsep_pelaksana_model->insert_batch($data_pelaksana);
				}
				Template::set_message('Berhasil Menambahkan Konsep LHP', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_konsep');
			} else {
				Template::set_message('Gagal Menambahkan Konsep LHP', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/lhp_konsep');
			}
		}
	}

	public function lhp_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = $this->uri->segment(4);

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal", $data);
		if ($hasil) {
			Template::set_message('Berhasil Menghapus LHP Eksternal', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/lhp');
		} else {
			Template::set_message('Gagal Menghapus LHP Eksternal', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/lhp');
		}
	}

	public function lhp_konsep_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$id = $this->uri->segment(4);

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_konsep", $data);
		if ($hasil) {
			Template::set_message('Berhasil Menghapus Konsep LHP', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/lhp_konsep');
		} else {
			Template::set_message('Gagal Menghapus Konsep LHP', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/lhp_konsep');
		}
	}

	public function lhp_profil()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id   = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_eksternal_temuan a");
		$this->db->join("z_audit_eksternal_satker b", "a.id = b.temuan_id", "LEFT");
		$this->db->where("a.eksternal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.nomor", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Profil LHP Eksternal');
		Template::render();
	}

	public function temuan()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = base64_decode($this->uri->segment(4));
		if ($this->input->post('cari')) {
			$eselon = $this->input->post('eselon');
			$status = $this->input->post('status');
		} else {
			$eselon = 'ALL';
			$status = 'ALL';
		}

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$eselon = $cek_auditee;
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, c.nama as kelompok_nama, d.nama as kelompok_sub_nama, e.nama as kelompok_jenis_nama", false);
		$this->db->from("z_audit_eksternal_temuan a");
		$this->db->join("z_audit_eksternal_satker b", "a.id = b.temuan_id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi f", "a.id = f.eksternal_temuan_id AND f.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi g", "a.id = g.eksternal_temuan_id AND f.id = g.rekomendasi_id AND g.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee h", "g.satker_id = h.id AND h.deleted = 0", "LEFT");
		$this->db->join("z_parameter_pengawasan_kelompok_temuan c", "a.kode_kelompok = c.kode AND c.kategori = 'EKSTERNAL' AND c.deleted = 0", "LEFT");
		$this->db->join("z_parameter_pengawasan_kelompok_temuan_sub d", "a.kode_kelompok = d.kode_kelompok AND a.kode_kelompok_sub = d.kode AND d.kategori = 'EKSTERNAL' AND d.deleted = 0", "LEFT");
		$this->db->join("z_parameter_pengawasan_kelompok_temuan_jenis e", "a.kode_kelompok_sub_jenis = e.kode AND e.kategori = 'EKSTERNAL' AND e.deleted = 0", "LEFT");
		$this->db->where("a.eksternal_id", $id);
		$this->db->where("a.deleted", 0);
		if ($status != 'ALL') {
			$this->db->where("a.status", $status);
		}
		if ($eselon != 'ALL') {
            $this->db->where("b.satker_id", $eselon);
        } else {
            if ($this->session->userdata('role_id') != 1) {
                if ($this->session->userdata('role_id') != 11) {
                    if ($this->session->userdata('role_id') != 12) {
                        if ($this->session->userdata('role_id') != 31) {
                            if ($this->session->userdata('role_id') != 19) {
                                if ($this->session->userdata('role_id') != 35) {
                                    if ($this->session->userdata('role_id') != 22) {
                                        if ($this->session->userdata('role_id') != 25) {
                                            $this->db->where("b.satker_id IN ($impeselon)");
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
		$this->db->order_by("a.nomor", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('impeselon', $impeselon);
		Template::set('eselon', $eselon);
		Template::set('status', $status);
		Template::set('toolbar_title', 'Daftar Temuan Eksternal');
		Template::render('wide_simwas');
	}

	public function temuan_konsep()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$id = base64_decode($this->uri->segment(4));
		if ($this->input->post('cari')) {
			$eselon = $this->input->post('eselon');
		} else {
			$eselon = 'ALL';
		}

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$eselon = $cek_auditee;
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_konsep");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_eksternal_konsep_temuan a");
		$this->db->join("z_audit_eksternal_konsep_temuan_satker b", "a.id = b.eksternal_konsep_temuan_id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "b.satker_id = c.id AND c.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee d", "c.esselon_id = d.id AND d.deleted = 0", "LEFT");
		$this->db->where("a.eksternal_konsep_id", $id);
		$this->db->where("a.deleted", 0);
		if ($eselon != 'ALL') {
			$this->db->where("c.esselon_id", $eselon);
		} else {
			if ($this->session->userdata('role_id') != 1) {
				if ($this->session->userdata('role_id') != 11) {
					if ($this->session->userdata('role_id') != 12) {
						if ($this->session->userdata('role_id') != 31) {
							if ($this->session->userdata('role_id') != 19) {
								if ($this->session->userdata('role_id') != 35) {
									if ($this->session->userdata('role_id') != 22) {
										if ($this->session->userdata('role_id') != 25) {
											$this->db->where("c.esselon_id IN ($impeselon)");
										}
									}
								}
							}
						}
					}
				}
			}
		}
		$this->db->order_by("a.nomor", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('impeselon', $impeselon);
		Template::set('eselon', $eselon);
		Template::set('toolbar_title', 'Daftar Konsep Temuan Eksternal');
		Template::render('wide_simwas');
	}

	public function temuan_detail()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$eksternal_id        = base64_decode($this->uri->segment(4));
		$eksternal_temuan_id = base64_decode($this->uri->segment(5));

        $this->db->select("a.*, b.judul as judul_lhp, p.keterangan as penyebab_nama", false);
        $this->db->from("z_audit_eksternal_temuan a");
        $this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id", "LEFT");
        $this->db->join("z_parameter_pengawasan_penyebab p", "a.kode_penyebab = p.kode AND p.deleted = 0", "LEFT");
        $this->db->where("a.id", $eksternal_temuan_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.kode as satker", false);
		$this->db->from("z_audit_eksternal_satker a");
		$this->db->join("z_manajemen_auditee b", "a.satker_id = b.id", "LEFT");
		$this->db->where("a.temuan_id", $eksternal_temuan_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.kode");
		$satker = $this->db->get()->result();
		Template::set('satker', $satker);

		$this->db->select("SUM(nilai) as nilai_rekomendasi, COUNT(distinct id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_eksternal_rekomendasi");
		$this->db->where("eksternal_id", $eksternal_id);
		$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
		$this->db->where("deleted", 0);
		$rekomendasi = $this->db->get()->row();
		Template::set('rekomendasi', $rekomendasi);

		Template::set('toolbar_title', 'Detail Temuan Eksternal');
		Template::render();
	}

	public function temuan_add()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$eksternal_id = base64_decode($this->uri->segment(4));
		$id           = base64_decode($this->uri->segment(5));
		$detail       = null;
		if ($id) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_temuan");
			$this->db->where("id", $id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("satker_id", false);
			$this->db->from("z_audit_eksternal_satker");
			$this->db->where("temuan_id", $id);
			$list_satker = array();
			$eselon = $this->db->get()->result();
			foreach ($eselon as $row) {
				$list_satker[$row->satker_id] = $row->satker_id;
			}
			Template::set('eselon', array_values($list_satker));
		}

		if ($detail && $detail->jenis_unit == 'daerah') {
			$provinsi_query = $this->db->query("SELECT id, nama FROM z_provinsi ORDER BY nama")->result();
			Template::set('list_provinsi', $provinsi_query);

			if (!empty($detail->provinsi_id)) {
				$prov_ids = implode(',', array_map('intval', array_filter(explode(',', $detail->provinsi_id))));
				if (!empty($prov_ids)) {
					$kabupaten_query = $this->db->query("SELECT id, nama FROM z_kabupaten WHERE provinsi_id IN ($prov_ids) ORDER BY nama")->result();
					Template::set('list_kabupaten', $kabupaten_query);
				}
			}
		}

		if ($this->input->post('submit')) {
			$this->save_temuan();
		}

		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
		foreach ($query_eselon as $row) {
			$list_eselon[$row->id] = $row->kode;
		}
		Template::set('list_eselon', $list_eselon);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal");
		$this->db->where("id", $eksternal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$list_kelompok['0'] = 'Pilih Kelompok Temuan';
        $query_kelompok = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan WHERE deleted = 0  AND kategori = 'EKSTERNAL' ORDER BY kode")->result();
        foreach ($query_kelompok as $row) {
            $list_kelompok[$row->kode] = $row->kode . ' - ' . $row->nama;
        }
        Template::set('list_kelompok', $list_kelompok);

        // --- MULAI PERUBAHAN DI SINI ---
        // Kita letakkan Load Semua "Jenis Kelompok Temuan" di luar if/else
        // agar selalu muncul baik saat mode Tambah Baru maupun Edit
        $list_kelompok_sub_jenis['0'] = 'Pilih Jenis Kelompok Temuan';
        $query_jenis = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan_jenis WHERE deleted = 0 AND kategori = 'EKSTERNAL' ORDER BY kode")->result();
        foreach ($query_jenis as $row) {
            $list_kelompok_sub_jenis[$row->kode] = $row->kode . ' - ' . $row->nama;
        }
        Template::set('list_kelompok_sub_jenis', $list_kelompok_sub_jenis);
        // --- AKHIR PERUBAHAN ---

        $list_penyebab[''] = 'Pilih Kode Penyebab';
        $query_penyebab = $this->db->query("SELECT * FROM z_parameter_pengawasan_penyebab WHERE deleted = 0 ORDER BY kode ASC")->result();
        foreach ($query_penyebab as $row) {
            $list_penyebab[$row->kode] = $row->kode . ' - ' . $row->keterangan;
        }
        Template::set('list_penyebab', $list_penyebab);


        if ($detail) {
            $list_kelompok_sub['0'] = 'Pilih Sub Kelompok Temuan';
            // Perhatikan: Variabel saya ubah jadi $query_kelompok_sub agar tidak bentrok
            $query_kelompok_sub = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan_sub WHERE deleted = 0  AND kategori = 'EKSTERNAL' AND kode_kelompok = '$detail->kode_kelompok' ORDER BY kode")->result();
            foreach ($query_kelompok_sub as $row) {
                $list_kelompok_sub[$row->kode] = $row->kode . ' - ' . $row->nama;
            }
            Template::set('list_kelompok_sub', $list_kelompok_sub);

            // (Blok query_kelompok_sub_jenis yang lama di sini SUDAH DIHAPUS karena pindah ke atas)

        } else {
            $list_kelompok_sub['0'] = 'Pilih Sub Kelompok Temuan';
            Template::set('list_kelompok_sub', $list_kelompok_sub);

            // (Blok list_kelompok_sub_jenis['0'] yang lama di sini SUDAH DIHAPUS karena pindah ke atas)
        }

        Template::set('eksternal_id', $eksternal_id);
        Template::set('toolbar_title', 'Tambah Temuan LHP');
        Template::render();
    }

	public function temuan_konsep_add()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$eksternal_konsep_id = base64_decode($this->uri->segment(4));
		$id           = base64_decode($this->uri->segment(5));
		if ($id) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_konsep_temuan");
			$this->db->where("id", $id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_konsep_temuan_satker");
			$this->db->where("eksternal_konsep_id", $eksternal_konsep_id);
			$this->db->where("eksternal_konsep_temuan_id", $id);
			$detail_satker = $this->db->get()->result();
			Template::set('detail_satker', $detail_satker);
		}

		if ($this->input->post('submit')) {
			$this->save_temuan_konsep();
		}

		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) {
			$list_satker[$row->id] = $row->nama;
		}
		Template::set('list_satker', $list_satker);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_konsep");
		$this->db->where("id", $eksternal_konsep_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_konsep_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $id);
		$this->db->where("kategori", "KONSEP TEMUAN");
		$lampiran = $this->db->get()->result();
		Template::set('lampiran', $lampiran);

		if ($detail) {
			$batas_waktu = $detail->batas_waktu;
		} else {
			$batas_waktu = date('Y-m-d');
		}

		Template::set('batas_waktu', $batas_waktu);
		Template::set('eksternal_konsep_id', $eksternal_konsep_id);
		Template::set('toolbar_title', 'Tambah Konsep Temuan LHP');
		Template::render();
	}

	public function temuan_konsep_lampiran_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$eksternal_konsep_id 				= base64_decode($this->uri->segment(4));
		$eksternal_konsep_temuan_id = base64_decode($this->uri->segment(5));
		$id                    			= base64_decode($this->uri->segment(6));

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_konsep_lampiran", $data);
		if ($hasil) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_konsep_lampiran");
			$this->db->where("id", $id);
			$cek_lampiran = $this->db->get()->row();
			if ($cek_lampiran) {
				// $dir = './uploads/lampiran/tlhp/' . $cek_lampiran->file_pendukung;
				// unlink($dir);
			}

			Template::set_message('Berhasil Menghapus Lampiran Konsep Temuan', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/temuan_konsep_add/' . base64_encode($eksternal_konsep_id) . '/' . base64_encode($eksternal_konsep_temuan_id));
		} else {
			Template::set_message('Gagal Menghapus Lampiran Konsep Temuan', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/temuan_konsep_add/' . base64_encode($eksternal_konsep_id) . '/' . base64_encode($eksternal_konsep_temuan_id));
		}
	}

	public function temuan_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$eksternal_id = base64_decode($this->uri->segment(4));
		$id           = base64_decode($this->uri->segment(5));

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_temuan", $data);
		if ($hasil) {
			Template::set_message('Berhasil Menghapus Temuan Eksternal', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/temuan/' . base64_encode($eksternal_id));
		} else {
			Template::set_message('Gagal Menghapus Temuan Eksternal', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/temuan/' . base64_encode($eksternal_id));
		}
	}

	public function temuan_konsep_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$eksternal_konsep_id = base64_decode($this->uri->segment(4));
		$id           = base64_decode($this->uri->segment(5));

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_konsep_temuan", $data);
		if ($hasil) {
			Template::set_message('Berhasil Menghapus Konsep Temuan Eksternal', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/temuan_konsep/' . base64_encode($eksternal_konsep_id));
		} else {
			Template::set_message('Gagal Menghapus Konsep Temuan Eksternal', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/temuan_konsep/' . base64_encode($eksternal_konsep_id));
		}
	}

	public function save_temuan()
    {
        $this->auth->restrict('Tlhp.Eksternal.Lhp');
        $id                      = $this->input->post('id');
        $eksternal_id            = $this->input->post('eksternal_id');
        $nomor                   = $this->input->post('nomor');
        $nomor_laporan           = $this->input->post('nomor_laporan');
        $kode_kelompok           = $this->input->post('kode_kelompok');
        $kode_kelompok_sub       = $this->input->post('kode_kelompok_sub');
        $kode_kelompok_sub_jenis = $this->input->post('kode_kelompok_sub_jenis');
        $judul                   = $this->input->post('judul');
        $eselon                  = $this->input->post('eselon');
        $kondisi                 = $this->input->post('kondisi');
        $kriteria                = $this->input->post('kriteria');
        $kode_penyebab           = $this->input->post('kode_penyebab');
        $sebab                   = $this->input->post('sebab');
        $akibat                  = $this->input->post('akibat');
        $tipe                    = $this->input->post('tipe');
        $nilai                   = (float) $this->input->post('nilai');
        $nilai_tgr               = (float) $this->input->post('nilai_tgr');
        $nilai_nontgr            = (float) $this->input->post('nilai_nontgr');

        // Tangkap input Unit Kerja, Multi-Provinsi, & Multi-Kabupaten
        $jenis_unit = $this->input->post('jenis_unit');
        $post_prov  = $this->input->post('provinsi_id');
        $post_kab   = $this->input->post('kabupaten_id');

        $provinsi_id = ($jenis_unit == 'daerah' && !empty($post_prov))
            ? (is_array($post_prov) ? implode(',', array_filter($post_prov)) : $post_prov)
            : null;
        $kabupaten_id = ($jenis_unit == 'daerah' && !empty($post_kab))
            ? (is_array($post_kab) ? implode(',', array_filter($post_kab)) : $post_kab)
            : null;

        if ($nilai == '') $nilai = 0;
        if ($nilai_tgr == '') $nilai_tgr = 0;
        if ($nilai_nontgr == '') $nilai_nontgr = 0;

        $data = array(
            "eksternal_id"            => $eksternal_id,
            "nomor"                   => $nomor,
            "nomor_laporan"           => $nomor_laporan,
            "kode_kelompok"           => $kode_kelompok,
            "kode_kelompok_sub"       => $kode_kelompok_sub,
            "kode_kelompok_sub_jenis" => $kode_kelompok_sub_jenis,
            "judul"                   => $judul,
            "kondisi"                 => $kondisi,
            "kriteria"                => $kriteria,
            "kode_penyebab"           => ($kode_penyebab !== '' ? $kode_penyebab : null),
            "sebab"                   => $sebab,
            "akibat"                  => $akibat,
            "nilai"                   => $nilai,
            "nilai_tgr"               => $nilai_tgr,
            "nilai_nontgr"            => $nilai_nontgr,
            "tipe"                    => $tipe,
            "jenis_unit"              => $jenis_unit,
            "provinsi_id"             => $provinsi_id,
            "kabupaten_id"            => $kabupaten_id,
        );

        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_audit_eksternal_temuan", $data);
            if ($hasil) {
                $this->db->delete('z_audit_eksternal_satker', array('temuan_id' => $id));
                if (is_array($eselon) && count($eselon) > 0) {
                    $data_satker = array();
                    for ($i = 0; $i < count($eselon); $i++) {
                        $data_satker[] = array(
                            "temuan_id"        => $id,
                            "satker_id"        => $eselon[$i],
                            "created_by"       => $this->auth->user_id(),
                            "created_username" => $this->auth->user_name(),
                            "created_on"       => date('Y-m-d H:i:s', time())
                        );
                    }
                    $this->audit_eksternal_satker_model->insert_batch($data_satker);
                }
                Template::set_message('Berhasil Merubah Temuan Eksternal', 'success');
                Template::redirect($this->module_path . $this->controller_path . '/temuan/' . base64_encode($eksternal_id));
            } else {
                Template::set_message('Gagal Merubah Temuan Eksternal', 'error');
                Template::redirect($this->module_path . $this->controller_path . '/temuan/' . base64_encode($eksternal_id));
            }
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->audit_eksternal_temuan_model->insert($data);
            if ($hasil) {
                if (is_array($eselon) && count($eselon) > 0) {
                    $data_satker = array();
                    for ($i = 0; $i < count($eselon); $i++) {
                        $data_satker[] = array(
                            "temuan_id"        => $hasil,
                            "satker_id"        => $eselon[$i],
                            "created_by"       => $this->auth->user_id(),
                            "created_username" => $this->auth->user_name(),
                            "created_on"       => date('Y-m-d H:i:s', time())
                        );
                    }
                    $this->audit_eksternal_satker_model->insert_batch($data_satker);
                }
                Template::set_message('Berhasil Menambahkan Temuan Eksternal', 'success');
                Template::redirect($this->module_path . $this->controller_path . '/temuan/' . base64_encode($eksternal_id));
            } else {
                Template::set_message('Gagal Menambahkan Temuan Eksternal', 'error');
                Template::redirect($this->module_path . $this->controller_path . '/temuan/' . base64_encode($eksternal_id));
            }
        }
    }

	public function save_temuan_konsep()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$id                                = $this->input->post('id');
		$eksternal_konsep_id               = $this->input->post('eksternal_konsep_id');
		$nomor                             = $this->input->post('nomor');
		$judul                             = $this->input->post('judul');
		$kondisi                           = $this->input->post('kondisi');
		$kriteria                          = $this->input->post('kriteria');
		$sebab                             = $this->input->post('sebab');
		$akibat                            = $this->input->post('akibat');
		$batas_waktu                       = $this->input->post('batas_waktu');
		$nilai                             = (float) $this->input->post('nilai');

		$satker_id                         = $this->input->post('satker_id');
		$eksternal_konsep_temuan_satker_id = $this->input->post('eksternal_konsep_temuan_satker_id');

		if ($nilai == '') {
			$nilai = 0;
		} else {
			$nilai = $nilai;
		}

		$data = array(
			"eksternal_konsep_id" => $eksternal_konsep_id,
			"nomor"               => $nomor,
			"judul"               => $judul,
			"kondisi"             => $kondisi,
			"kriteria"            => $kriteria,
			"sebab"               => $sebab,
			"akibat"              => $akibat,
			"batas_waktu"         => $batas_waktu,
			"nilai"               => $nilai,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_eksternal_konsep_temuan", $data);
			if ($hasil) {
				$uploaddir  = './uploads/lampiran/tlhp/';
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
									"kode"      	   => $id,
									"kategori"  	   => 'KONSEP TEMUAN',
									"file_pendukung"   => $upload['file_name'],
									"file_ukuran"      => $size_file,
									"file_tipe"        => strtolower($ext_file),
									"keterangan" 	   => null,
									"created_by"       => $this->auth->user_id(),
									"created_username" => $this->auth->user_name(),
									"created_on"       => date('Y-m-d H:i:s', time()),
								);
								$this->audit_eksternal_konsep_lampiran_model->insert($data_lampiran);
							}
						}
					}
				}

				if (count($satker_id) > 0) {
					$hapus = $this->db->delete('z_audit_eksternal_konsep_temuan_satker', array('eksternal_konsep_temuan_id' => $id));
					if ($hapus) {
						for ($i = 0; $i < count($satker_id); $i++) {
							$cek_satker = $this->audit_eksternal_model->cek_satker($satker_id[$i]);

							$data_satker[] = array(
								"eksternal_konsep_id"        => $eksternal_konsep_id,
								"eksternal_konsep_temuan_id" => $id,
								"eselon_id"                  => $cek_satker->esselon_id,
								"satker_id"                  => $satker_id[$i],
								"created_by"                 => $this->auth->user_id(),
								"created_username"           => $this->auth->user_name(),
								"created_on"                 => date('Y-m-d H:i:s', time())
							);
						}
						$this->audit_eksternal_konsep_temuan_satker_model->insert_batch($data_satker);
					}
				}
				Template::set_message('Berhasil Merubah Konsep Temuan Eksternal', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/temuan_konsep/' . base64_encode($eksternal_konsep_id));
			} else {
				Template::set_message('Gagal Merubah Konsep Temuan Eksternal', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/temuan_konsep/' . base64_encode($eksternal_konsep_id));
			}
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_eksternal_konsep_temuan_model->insert($data);
			if ($hasil) {
				$uploaddir  = './uploads/lampiran/tlhp/';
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
									"kode"      	   => $hasil,
									"kategori"  	   => 'KONSEP TEMUAN',
									"file_pendukung"   => $upload['file_name'],
									"file_ukuran"      => $size_file,
									"file_tipe"        => strtolower($ext_file),
									"keterangan" 	   => null,
									"created_by"       => $this->auth->user_id(),
									"created_username" => $this->auth->user_name(),
									"created_on"       => date('Y-m-d H:i:s', time()),
								);
								$this->audit_eksternal_konsep_lampiran_model->insert($data_lampiran);
							}
						}
					}
				}

				if (count($satker_id) > 0) {
					for ($i = 0; $i < count($satker_id); $i++) {
						$cek_satker = $this->audit_eksternal_model->cek_satker($satker_id[$i]);

						$data_satker[] = array(
							"eksternal_konsep_id"        => $eksternal_konsep_id,
							"eksternal_konsep_temuan_id" => $hasil,
							"eselon_id"                  => $cek_satker->esselon_id,
							"satker_id"                  => $satker_id[$i],
							"created_by"                 => $this->auth->user_id(),
							"created_username"           => $this->auth->user_name(),
							"created_on"                 => date('Y-m-d H:i:s', time())
						);
					}
					$this->audit_eksternal_konsep_temuan_satker_model->insert_batch($data_satker);
				}
				Template::set_message('Berhasil Menambahkan Konsep Temuan Eksternal', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/temuan_konsep/' . base64_encode($eksternal_konsep_id));
			} else {
				Template::set_message('Gagal Menambahkan Konsep Temuan Eksternal', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/temuan_konsep/' . base64_encode($eksternal_konsep_id));
			}
		}
	}

	public function temuan_kksa_manage()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$kategori 			 = base64_decode($this->uri->segment(4));
		$eksternal_id        = base64_decode($this->uri->segment(5));
		$eksternal_temuan_id = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_temuan_kksa");
		$this->db->where("kategori", $kategori);
		$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->result();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$hasil = $this->save_temuan_kksa();
			if ($hasil) {
				Template::set_message('Berhasil Menyimpan ' . $kategori . ' Temuan', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($eksternal_temuan_id));
			} else {
				Template::set_message('Gagal Menyimpan ' . $kategori . ' Temuan', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($eksternal_temuan_id));
			}
		}

		Template::set('kategori', $kategori);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eksternal_temuan_id', $eksternal_temuan_id);
		Template::set('toolbar_title', 'Manage ' . $kategori . ' Temuan');
		Template::render();
	}

	public function temuan_kksa_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$kategori 			 = base64_decode($this->uri->segment(4));
		$eksternal_id        = base64_decode($this->uri->segment(5));
		$eksternal_temuan_id = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_temuan_kksa");
		$this->db->where("kategori", $kategori);
		$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek) {
			$data = array(
				"deleted" 		    => 1,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("kategori", $kategori);
			$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
			$hasil = $this->db->update("z_audit_eksternal_temuan_kksa", $data);
			if ($hasil) {
				Template::set_message('Berhasil Menghapus ' . $kategori . ' Temuan', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($eksternal_temuan_id));
			} else {
				Template::set_message('Gagal Menghapus ' . $kategori . ' Temuan', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($eksternal_temuan_id));
			}
		} else {
			Template::set_message($kategori . ' Temuan Tidak Tersedia', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($eksternal_temuan_id));
		}
	}

	public function save_temuan_kksa()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id                  = $this->input->post('id');
		$kategori            = $this->input->post('kategori');
		$eksternal_id        = $this->input->post('eksternal_id');
		$eksternal_temuan_id = $this->input->post('eksternal_temuan_id');
		$deskripsi 			 = $this->input->post('deskripsi');
		$jumlah_data		 = COUNT($deskripsi);
		if ($jumlah_data > 0) {

			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_temuan_kksa");
			$this->db->where("kategori", $kategori);
			$this->db->where("eksternal_id", $eksternal_id);
			$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
			$this->db->where("deleted", 0);
			$cek = $this->db->get()->row();
			if ($cek) {
				$data_delete['deleted'] = 1;
				$this->db->where("kategori", $kategori);
				$this->db->where("eksternal_id", $eksternal_id);
				$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
				$hapus = $this->db->update("z_audit_eksternal_temuan_kksa", $data_delete);
				if ($hapus) {
					for ($a = 0; $a < $jumlah_data; $a++) {
						$data = array(
							"kategori" 			  => $kategori,
							"eksternal_id" 		  => $eksternal_id,
							"eksternal_temuan_id" => $eksternal_temuan_id,
							"deskripsi"           => $deskripsi[$a],
						);

						if ($id[$a] != '') {
							$data['modified_by']       = $this->auth->user_id();
							$data['modified_username'] = $this->auth->user_name();
							$data['modified_on']       = date('Y-m-d H:i:s', time());
							$data['deleted'] = 0;
							$this->db->where("id", $id[$a]);
							$this->db->update("z_audit_eksternal_temuan_kksa", $data);
						} else {
							$data['created_by']       = $this->auth->user_id();
							$data['created_username'] = $this->auth->user_name();
							$data['created_on']       = date('Y-m-d H:i:s', time());
							$this->audit_eksternal_temuan_kksa_model->insert($data);
						}
					}
				}
			} else {
				for ($a = 0; $a < $jumlah_data; $a++) {
					$data[] = array(
						"kategori" 			  => $kategori,
						"eksternal_id" 		  => $eksternal_id,
						"eksternal_temuan_id" => $eksternal_temuan_id,
						"deskripsi"           => $deskripsi[$a],
						"created_by"          => $this->auth->user_id(),
						"created_username"    => $this->auth->user_name(),
						"created_on"          => date('Y-m-d H:i:s', time()),
					);
				}
				$this->audit_eksternal_temuan_kksa_model->insert_batch($data);
			}

			return true;
		} else {
			return false;
		}
	}

	public function tanggapan_konsep()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$eksternal_konsep_id        = base64_decode($this->uri->segment(4));
		$eksternal_konsep_temuan_id = base64_decode($this->uri->segment(5));
		$satker_id                  = base64_decode($this->uri->segment(6));

		$eselon = 'ALL';
		if ($satker_id != '') {
			$satker = $satker_id;
		} else {
			$satker = 'ALL';
		}
		$status = 'ALL';

		$list_satker['ALL'] = 'Pilih Semua';
		Template::set('list_satker', $list_satker);

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon = $cek_auditee;
				if ($eselon != '' || $eselon != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$this->db->select("a.*, b.tahun_audit, b.nomor_st as nomor_st, b.judul as judul_lhp, a.judul as judul_temuan, a.nilai as nilai_temuan", false);
		$this->db->from("z_audit_eksternal_konsep_temuan a");
		$this->db->join("z_audit_eksternal_konsep b", "a.eksternal_konsep_id = b.id AND b.deleted = 0");
		$this->db->where("a.id", $eksternal_konsep_temuan_id);
		$this->db->where("a.eksternal_konsep_id", $eksternal_konsep_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.judul, c.kode as eselon, d.nama as satker", false);
		$this->db->from("z_audit_eksternal_konsep_temuan_tanggapan a");
		$this->db->join("z_audit_eksternal_konsep_temuan b", "a.eksternal_konsep_temuan_id = b.id AND b.deleted = 0");
		$this->db->join("z_manajemen_auditee c", "a.eselon_id = c.id", "LEFT");
		$this->db->join("z_manajemen_auditee d", "a.satker_id = d.id", "LEFT");
		$this->db->where("a.eksternal_konsep_temuan_id", $eksternal_konsep_temuan_id);
		if ($status != 'ALL') {
			$this->db->where("a.status", $status);
		}
		if ($eselon != 'ALL') {
			$this->db->where("a.eselon_id", $eselon);
		} else {
			if ($this->session->userdata('role_id') != 1) {
				if ($this->session->userdata('role_id') != 11) {
					if ($this->session->userdata('role_id') != 12) {
						if ($this->session->userdata('role_id') != 31) {
							if ($this->session->userdata('role_id') != 19) {
								if ($this->session->userdata('role_id') != 35) {
									if ($this->session->userdata('role_id') != 22) {
										if ($this->session->userdata('role_id') != 25) {
											$this->db->where("a.eselon_id IN ($impeselon)");
										}
									}
								}
							}
						}
					}
				}
			}
		}
		if ($satker != 'ALL') {
			$this->db->where("a.satker_id", $satker);
		}
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		// $list_eselon['ALL'] = 'Pilih Semua';
		// $query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY nama")->result();
		// foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->nama; }
		// Template::set('list_eselon', $list_eselon);

		Template::set('impeselon', $impeselon);
		Template::set('eselon', $eselon);
		Template::set('satker', $satker);
		Template::set('status', $status);
		Template::set('toolbar_title', 'Daftar Tanggapan Atas Temuan');
		Template::render('wide_simwas');
	}

	public function tanggapan_konsep_add()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$eksternal_konsep_id        = base64_decode($this->uri->segment(4));
		$eksternal_konsep_temuan_id = base64_decode($this->uri->segment(5));
		$id                         = base64_decode($this->uri->segment(6));
		if ($id) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_konsep_temuan_tanggapan");
			$this->db->where("id", $id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);
		}

		if ($this->input->post('submit')) {
			$this->save_tanggapan_konsep();
		}

		$list_satker[''] = 'Pilih Satuan Kerja';
		$this->db->select("b.*, c.kode as eselon", false);
		$this->db->from("z_audit_eksternal_konsep_temuan_satker a");
		$this->db->join("z_manajemen_auditee b", "a.satker_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "b.esselon_id = c.id", "LEFT");
		$this->db->where("a.eksternal_konsep_id", $eksternal_konsep_id);
		$this->db->where("a.eksternal_konsep_temuan_id", $eksternal_konsep_temuan_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.eselon_id");
		$this->db->group_by("b.id");
		$query_satker = $this->db->get()->result();
		foreach ($query_satker as $row) {
			$list_satker[$row->id] = $row->eselon . ' - ' . $row->nama;
		}
		Template::set('list_satker', $list_satker);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_konsep");
		$this->db->where("id", $eksternal_konsep_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		if ($detail) {
			$tanggal = $detail->tanggal;
		} else {
			$tanggal = date('Y-m-d');
		}

		Template::set('tanggal', $tanggal);
		Template::set('eksternal_konsep_id', $eksternal_konsep_id);
		Template::set('eksternal_konsep_temuan_id', $eksternal_konsep_temuan_id);
		Template::set('toolbar_title', 'Tambah Konsep Temuan Tanggapan');
		Template::render();
	}

	public function tanggapan_konsep_lampiran_add()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$eksternal_konsep_id                  = base64_decode($this->uri->segment(4));
		$eksternal_konsep_temuan_id           = base64_decode($this->uri->segment(5));
		$eksternal_konsep_temuan_tanggapan_id = base64_decode($this->uri->segment(6));
		$id 								  = base64_decode($this->uri->segment(7));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_konsep_lampiran");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$id                                   = $this->input->post('id');
			$eksternal_konsep_id                  = $this->input->post('eksternal_konsep_id');
			$eksternal_konsep_temuan_id           = $this->input->post('eksternal_konsep_temuan_id');
			$eksternal_konsep_temuan_tanggapan_id = $this->input->post('eksternal_konsep_temuan_tanggapan_id');
			$keterangan                           = $this->input->post('keterangan');

			if ($id != '') {
				$data_lampiran = array(
					"keterangan"        => $keterangan,
					"modified_by"       => $this->auth->user_id(),
					"modified_username" => $this->auth->user_name(),
					"modified_on"       => date('Y-m-d H:i:s', time()),
				);

				$this->db->where("id", $id);
				$upload = $this->db->update("z_audit_eksternal_konsep_lampiran", $data_lampiran);
			} else {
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
									"kode"       => $eksternal_konsep_temuan_tanggapan_id,
									"kategori"   => 'KONSEP TANGGAPAN',
									"keterangan" => $keterangan,
								);
								$data_lampiran['file_pendukung']   = $upload['file_name'];
								$data_lampiran['file_ukuran']      = $size_file;
								$data_lampiran['file_tipe']        = strtolower($ext_file);
								$data_lampiran['created_by']       = $this->auth->user_id();
								$data_lampiran['created_username'] = $this->auth->user_name();
								$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
								$this->audit_eksternal_konsep_lampiran_model->insert($data_lampiran);
							}
						}
					}
				}
			}

			if ($fileStatus) {
				Template::set_message('Lampiran tanggapan berhasil disimpan', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep_detail/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id) . '/'  . base64_encode($eksternal_konsep_temuan_tanggapan_id));
			} else {
				Template::set_message('Lampiran tanggapan gagal disimpan', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep_detail/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id) . '/'  . base64_encode($eksternal_konsep_temuan_tanggapan_id));
			}
		}

		Template::set('eksternal_konsep_id', $eksternal_konsep_id);
		Template::set('eksternal_konsep_temuan_id', $eksternal_konsep_temuan_id);
		Template::set('eksternal_konsep_temuan_tanggapan_id', $eksternal_konsep_temuan_tanggapan_id);
		Template::set('id', $id);
		Template::set('toolbar_title', 'Unggah Lampiran Konsep Tanggapan');
		Template::render();
	}

	public function tanggapan_konsep_lampiran_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$eksternal_konsep_id                  = base64_decode($this->uri->segment(4));
		$eksternal_konsep_temuan_id           = base64_decode($this->uri->segment(5));
		$eksternal_konsep_temuan_tanggapan_id = base64_decode($this->uri->segment(6));
		$lampiran_id 						  = base64_decode($this->uri->segment(7));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_konsep_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$cek_lampiran = $this->db->get()->row();
		if ($cek_lampiran) {
			$data = array(
				'deleted'           => '1',
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $cek_lampiran->id);
			$hasil = $this->db->update("z_audit_eksternal_konsep_lampiran", $data);
			if ($hasil) {
				// $dir = './uploads/lampiran/tlhp/' . $cek_lampiran->file_pendukung;
				// unlink($dir);

				Template::set_message('Lampiran tanggapan berhasil dihapus', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep_detail/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id) . '/'  . base64_encode($eksternal_konsep_temuan_tanggapan_id));
			} else {
				Template::set_message('Lampiran tanggapan gagal dihapus', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep_detail/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id) . '/'  . base64_encode($eksternal_konsep_temuan_tanggapan_id));
			}
		} else {
			Template::set_message('Lampiran tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep_detail/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id) . '/'  . base64_encode($eksternal_konsep_temuan_tanggapan_id));
		}

		Template::set('eksternal_konsep_id', $eksternal_konsep_id);
		Template::set('eksternal_konsep_temuan_id', $eksternal_konsep_temuan_id);
		Template::set('eksternal_konsep_temuan_tanggapan_id', $eksternal_konsep_temuan_tanggapan_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title', 'Konsep Tanggapan');
		Template::render();
	}

	public function tanggapan_konsep_catatan_add()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$eksternal_konsep_id                  = base64_decode($this->uri->segment(4));
		$eksternal_konsep_temuan_id           = base64_decode($this->uri->segment(5));
		$eksternal_konsep_temuan_tanggapan_id = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_konsep_temuan_tanggapan");
		$this->db->where("id", $eksternal_konsep_temuan_tanggapan_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$eksternal_konsep_id                  = $this->input->post('eksternal_konsep_id');
			$eksternal_konsep_temuan_id           = $this->input->post('eksternal_konsep_temuan_id');
			$eksternal_konsep_temuan_tanggapan_id = $this->input->post('eksternal_konsep_temuan_tanggapan_id');
			$catatan_bpk                          = $this->input->post('catatan_bpk');

			$data = array(
				"catatan_bpk"       => $catatan_bpk,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);

			$this->db->where("id", $eksternal_konsep_temuan_tanggapan_id);
			$hasil = $this->db->update("z_audit_eksternal_konsep_temuan_tanggapan", $data);

			if ($hasil) {
				Template::set_message('Telaah / Catatan BPK berhasil disimpan', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep_detail/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id) . '/'  . base64_encode($eksternal_konsep_temuan_tanggapan_id));
			} else {
				Template::set_message('Telaah / Catatan BPK gagal disimpan', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep_detail/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id) . '/'  . base64_encode($eksternal_konsep_temuan_tanggapan_id));
			}
		}

		Template::set('eksternal_konsep_id', $eksternal_konsep_id);
		Template::set('eksternal_konsep_temuan_id', $eksternal_konsep_temuan_id);
		Template::set('eksternal_konsep_temuan_tanggapan_id', $eksternal_konsep_temuan_tanggapan_id);
		Template::set('toolbar_title', 'Kelola Telaah / Catatan BPK');
		Template::render();
	}

	public function tanggapan_konsep_pernyataan()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$id         = $this->input->post('id');
		$pernyataan = $this->input->post('pernyataan');
		
		$data = array(
			"pernyataan"		=> $pernyataan,
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_konsep_temuan_tanggapan", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Pernyataan telah ditetapkan.';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pernyataan gagal ditetapkan.';
		}
		die(json_encode($result));
	}

	public function tanggapan_konsep_detail()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$eksternal_konsep_id                  = base64_decode($this->uri->segment(4));
		$eksternal_konsep_temuan_id           = base64_decode($this->uri->segment(5));
		$eksternal_konsep_temuan_tanggapan_id = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_konsep");
		$this->db->where("id", $eksternal_konsep_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.posisi_name as posisi", false);
		$this->db->from("z_audit_eksternal_konsep_pelaksana a");
		$this->db->join("z_parameter_pengawasan_posisi b", "a.posisi_id = b.id", "LEFT");
		$this->db->where("a.eksternal_konsep_id", $eksternal_konsep_id);
		$pelaksana = $this->db->get()->result();
		Template::set('pelaksana', $pelaksana);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_konsep_temuan");
		$this->db->where("id", $eksternal_konsep_temuan_id);
		$temuan = $this->db->get()->row();
		Template::set('temuan', $temuan);

		$this->db->select("d.*", false);
		$this->db->from("z_audit_eksternal_konsep_temuan_satker a");
		$this->db->join("z_audit_eksternal_konsep_temuan b", "a.eksternal_konsep_temuan_id = b.id and b.deleted = 0");
		$this->db->join("z_audit_eksternal_konsep c", "a.eksternal_konsep_id = c.id and c.deleted = 0");
		$this->db->join("z_manajemen_auditee d", "a.satker_id = d.id", "LEFT");
		$this->db->where("a.eksternal_konsep_id", $eksternal_konsep_id);
		$this->db->where("a.eksternal_konsep_temuan_id", $eksternal_konsep_temuan_id);
		$satker = $this->db->get()->result();
		Template::set('satker', $satker);

		$this->db->select("a.*, b.nama as satker, c.kode as eselon", false);
		$this->db->from("z_audit_eksternal_konsep_temuan_tanggapan a");
		$this->db->join("z_manajemen_auditee b", "a.satker_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.eselon_id = c.id", "LEFT");
		$this->db->where("a.id", $eksternal_konsep_temuan_tanggapan_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_konsep_lampiran");
		$this->db->where("kategori", "KONSEP TANGGAPAN");
		$this->db->where("kode", $eksternal_konsep_temuan_tanggapan_id);
		$this->db->where("deleted", 0);
		$lampiran = $this->db->get()->result();
		Template::set('lampiran', $lampiran);

		Template::set('eksternal_konsep_id', $eksternal_konsep_id);
		Template::set('eksternal_konsep_temuan_id', $eksternal_konsep_temuan_id);
		Template::set('eksternal_konsep_temuan_tanggapan_id', $eksternal_konsep_temuan_tanggapan_id);
		Template::set('toolbar_title', 'Konsep Tanggapan');
		Template::render();
	}

	public function save_tanggapan_konsep()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$id                         = $this->input->post('id');
		$eksternal_konsep_id        = $this->input->post('eksternal_konsep_id');
		$eksternal_konsep_temuan_id = $this->input->post('eksternal_konsep_temuan_id');
		$tanggapan                  = $this->input->post('tanggapan');
		$satker_id                  = $this->input->post('satker_id');
		$penanggung_jawab           = $this->input->post('penanggung_jawab');
		$tanggal                    = $this->input->post('tanggal');
		$nilai                      = $this->input->post('nilai');

		$cek_satker = $this->audit_eksternal_model->cek_satker($satker_id);

		$data = array(
			"eksternal_konsep_id"        => $eksternal_konsep_id,
			"eksternal_konsep_temuan_id" => $eksternal_konsep_temuan_id,
			"tanggapan"                  => $tanggapan,
			"eselon_id"                  => $cek_satker->esselon_id,
			"satker_id"                  => $satker_id,
			"penanggung_jawab"           => $penanggung_jawab,
			"tanggal"                    => $tanggal,
			"nilai"                      => $nilai,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_eksternal_konsep_temuan_tanggapan", $data);
			if ($hasil) {
				Template::set_message('Berhasil Merubah Tanggapan Konsep Temuan Eksternal', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep_detail/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id) . '/' . base64_encode($id));
			} else {
				Template::set_message('Gagal Merubah Tanggapan Konsep Temuan Eksternal', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id));
			}
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_eksternal_konsep_temuan_tanggapan_model->insert($data);
			if ($hasil) {
				Template::set_message('Berhasil Menambahkan Tanggapan Konsep Temuan Eksternal', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep_detail/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id) . '/' . base64_encode($hasil));
			} else {
				Template::set_message('Gagal Menambahkan Tanggapan Konsep Temuan Eksternal', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep/' . base64_encode($eksternal_konsep_id) . '/'  . base64_encode($eksternal_konsep_temuan_id));
			}
		}
	}

	public function tanggapan_konsep_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp_konsep');
		$eksternal_konsep_id 		= base64_decode($this->uri->segment(4));
		$eksternal_konsep_temuan_id = base64_decode($this->uri->segment(5));
		$id           				= base64_decode($this->uri->segment(6));
		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_konsep_temuan_tanggapan", $data);
		if ($hasil) {
			Template::set_message('Berhasil Menghapus Tanggapan', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep/' . base64_encode($eksternal_konsep_id) . '/' . base64_encode($eksternal_konsep_temuan_id));
		} else {
			Template::set_message('Gagal Menghapus Tanggapan', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tanggapan_konsep/' . base64_encode($eksternal_konsep_id) . '/' . base64_encode($eksternal_konsep_temuan_id));
		}
	}

	public function rekomendasi()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$eksternal_id = base64_decode($this->uri->segment(4));
		$temuan_id    = base64_decode($this->uri->segment(5));
		if ($this->input->post('cari')) {
			$eselon = $this->input->post('eselon');
			$satker = $this->input->post('satker');
			$status = $this->input->post('status');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);
		} else {
			$eselon = 'ALL';
			$satker = 'ALL';
			$status = 'ALL';

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);
		}

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon = $cek_auditee;
				if ($eselon != '' || $eselon != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}
        $this->db->select("a.*, b.tahun_audit, b.nomor as nomor_lhp, b.judul as judul_lhp, a.judul as judul_temuan, a.nilai as nilai_temuan, p.keterangan as penyebab_nama", false);
        $this->db->from("z_audit_eksternal_temuan a");
        $this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id", "LEFT");
        $this->db->join("z_parameter_pengawasan_penyebab p", "a.kode_penyebab = p.kode AND p.deleted = 0", "LEFT");

		$this->db->where("a.id", $temuan_id);
		$this->db->where("a.eksternal_id", $eksternal_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, d.keterangan as kelompok_nama", false);
		$this->db->from("z_audit_eksternal_rekomendasi a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.rekomendasi_id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id", "LEFT");
		$this->db->join("z_parameter_pengawasan_kelompok_rekomendasi d", "a.kode_kelompok = d.kode AND d.kategori = 'EKSTERNAL' AND d.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee e", "b.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->where("a.eksternal_temuan_id", $temuan_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($status != 'ALL') {
			$this->db->where("a.status", $status);
		}
		if ($eselon != 'ALL') {
			$this->db->where("e.esselon_id", $eselon);
		} else {
			if ($this->session->userdata('role_id') != 1) {
				if ($this->session->userdata('role_id') != 11) {
					if ($this->session->userdata('role_id') != 12) {
						if ($this->session->userdata('role_id') != 31) {
							if ($this->session->userdata('role_id') != 19) {
								if ($this->session->userdata('role_id') != 35) {
									if ($this->session->userdata('role_id') != 22) {
										if ($this->session->userdata('role_id') != 25) {
											$this->db->where("e.esselon_id IN ($impeselon)");
										}
									}
								}
							}
						}
					}
				}
			}
		}
		if ($satker != 'ALL') {
			$this->db->where("b.satker_id", $satker);
		}
		$this->db->group_by("a.id");
		$this->db->order_by("a.id", "ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		// $list_eselon['ALL'] = 'Pilih Semua';
		// $query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY nama")->result();
		// foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->nama; }
		// Template::set('list_eselon', $list_eselon);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_temuan_kksa");
		$this->db->where("eksternal_temuan_id", $temuan_id);
		$this->db->where("kategori", "KONDISI");
		$this->db->where("deleted", 0);
		$kondisi = $this->db->get()->result();
		Template::set('kondisi', $kondisi);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_temuan_kksa");
		$this->db->where("eksternal_temuan_id", $temuan_id);
		$this->db->where("kategori", "KRITERIA");
		$this->db->where("deleted", 0);
		$kriteria = $this->db->get()->result();
		Template::set('kriteria', $kriteria);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_temuan_kksa");
		$this->db->where("eksternal_temuan_id", $temuan_id);
		$this->db->where("kategori", "SEBAB");
		$this->db->where("deleted", 0);
		$sebab = $this->db->get()->result();
		Template::set('sebab', $sebab);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_temuan_kksa");
		$this->db->where("eksternal_temuan_id", $temuan_id);
		$this->db->where("kategori", "AKIBAT");
		$this->db->where("deleted", 0);
		$akibat = $this->db->get()->result();
		Template::set('akibat', $akibat);

		Template::set('impeselon', $impeselon);
		Template::set('eselon', $eselon);
		Template::set('satker', $satker);
		Template::set('status', $status);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eksternal_temuan_id', $temuan_id);
		Template::set('toolbar_title', 'Daftar Rekomendasi BPK');
		Template::render('wide_simwas');
	}

	public function rekomendasi_add()
    {
        $this->auth->restrict('Tlhp.Eksternal.Lhp');
        $eksternal_id = base64_decode($this->uri->segment(4));
        $temuan_id    = base64_decode($this->uri->segment(5));
        $id           = base64_decode($this->uri->segment(6));

        if ($this->input->post('submit')) {
            $this->save_rekomendasi();
        }

        $eselon = array();
        if ($id) {
            $this->db->select("*", false);
            $this->db->from("z_audit_eksternal_rekomendasi");
            $this->db->where("id", $id);
            $detail = $this->db->get()->row();
            Template::set('detail', $detail);

            // Ambil data Satuan Kerja Eselon I yang sudah tersimpan untuk rekomendasi ini
            $query_satker_rek = $this->db->select("a.*, b.esselon_id as parent_eselon_id", false)
                ->from("z_audit_eksternal_satker_rekomendasi a")
                ->join("z_manajemen_auditee b", "a.satker_id = b.id", "LEFT")
                ->where("a.rekomendasi_id", $id)
                ->where("a.deleted", 0)
                ->get()->result();

            foreach ($query_satker_rek as $row_sr) {
                if (!empty($row_sr->esselon_id)) {
                    $eselon[] = $row_sr->esselon_id;
                } elseif (!empty($row_sr->parent_eselon_id)) {
                    $eselon[] = $row_sr->parent_eselon_id;
                } elseif (!empty($row_sr->satker_id)) {
                    $eselon[] = $row_sr->satker_id;
                }
            }
            $eselon = array_values(array_unique($eselon));
        }
        Template::set('eselon', $eselon);

        $this->db->select("a.*, b.tahun_audit, b.nomor as nomor_lhp, b.judul as judul_lhp, a.judul as judul_temuan, a.nilai as nilai_temuan", false);
        $this->db->from("z_audit_eksternal_temuan a");
        $this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id", "LEFT");
        $this->db->where("a.id", $temuan_id);
        $this->db->where("a.eksternal_id", $eksternal_id);
        $header = $this->db->get()->row();
        Template::set('header', $header);

        $list_kelompok['0'] = 'Pilih Kode Rekomendasi';
        $query_kelompok = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_rekomendasi WHERE deleted = 0 AND kategori = 'EKSTERNAL' ORDER BY kode")->result();
        foreach ($query_kelompok as $row) {
            $list_kelompok[$row->kode] = $row->kode . ' - ' . $row->keterangan;
        }
        Template::set('list_kelompok', $list_kelompok);

        // Daftar Satuan Kerja Eselon I (tanpa key kosong '' agar multiple select2 rapi)
        $list_eselon = array();
        $query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
        foreach ($query_eselon as $row) {
            $list_eselon[$row->id] = $row->kode;
        }
        Template::set('list_eselon', $list_eselon);

        Template::set('eksternal_id', $eksternal_id);
        Template::set('temuan_id', $temuan_id);
        Template::set('toolbar_title', $id ? 'Ubah Rekomendasi BPK' : 'Tambah Rekomendasi BPK');
        Template::render();
    }

	public function rekomendasi_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$eksternal_id = base64_decode($this->uri->segment(4));
		$temuan_id    = base64_decode($this->uri->segment(5));
		$id           = base64_decode($this->uri->segment(6));

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_rekomendasi", $data);
		if ($hasil) {
			$this->update_status_rekomendasi_manage($temuan_id, 'delete');
			Template::set_message('Berhasil Menghapus Rekomendasi BPK', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id));
		} else {
			Template::set_message('Gagal Menghapus Rekomendasi BPK', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id));
		}
	}

	public function save_rekomendasi()
    {
        $this->auth->restrict('Tlhp.Eksternal.Lhp');
        $id            = $this->input->post('id');
        $eksternal_id  = $this->input->post('eksternal_id');
        $temuan_id     = $this->input->post('temuan_id');
        $deskripsi     = $this->input->post('deskripsi');
        $kode_kelompok = $this->input->post('kode_kelompok');
        $nilai         = (float) $this->input->post('nilai');

        // Tangkap input Unit Kerja, Multi-Provinsi, Multi-Kabupaten, dan Satuan Kerja Eselon I
        $jenis_unit  = $this->input->post('jenis_unit');
        $post_prov   = $this->input->post('provinsi_id');
        $post_kab    = $this->input->post('kabupaten_id');
        $post_eselon = $this->input->post('eselon');

        $provinsi_id = ($jenis_unit == 'daerah' && !empty($post_prov))
            ? (is_array($post_prov) ? implode(',', array_filter($post_prov)) : $post_prov)
            : null;
        $kabupaten_id = ($jenis_unit == 'daerah' && !empty($post_kab))
            ? (is_array($post_kab) ? implode(',', array_filter($post_kab)) : $post_kab)
            : null;

        if ($nilai == '') {
            $nilai = 0;
        }

        $data = array(
            "eksternal_id"        => $eksternal_id,
            "eksternal_temuan_id" => $temuan_id,
            "deskripsi"           => $deskripsi,
            "kode_kelompok"       => $kode_kelompok,
            "nilai"               => $nilai,
        );

        if ($this->db->field_exists('jenis_unit', 'z_audit_eksternal_rekomendasi')) {
            $data['jenis_unit'] = $jenis_unit;
        }
        if ($this->db->field_exists('provinsi_id', 'z_audit_eksternal_rekomendasi')) {
            $data['provinsi_id'] = $provinsi_id;
        }
        if ($this->db->field_exists('kabupaten_id', 'z_audit_eksternal_rekomendasi')) {
            $data['kabupaten_id'] = $kabupaten_id;
        }

        if ($id != '') {
            // ================= MODE UBAH (EDIT) =================
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_audit_eksternal_rekomendasi", $data);

            if ($hasil) {
                $selected_eselon = is_array($post_eselon) ? array_filter($post_eselon) : array();

                $existing_rows = $this->db->select("a.id, a.esselon_id, a.satker_id, b.esselon_id as parent_eselon_id", false)
                    ->from("z_audit_eksternal_satker_rekomendasi a")
                    ->join("z_manajemen_auditee b", "a.satker_id = b.id", "LEFT")
                    ->where("a.rekomendasi_id", $id)
                    ->where("a.deleted", 0)
                    ->get()->result();

                $existing_eselon_ids = array();
                foreach ($existing_rows as $erow) {
                    $es_id = !empty($erow->esselon_id) ? $erow->esselon_id : (!empty($erow->parent_eselon_id) ? $erow->parent_eselon_id : $erow->satker_id);
                    $existing_eselon_ids[] = $es_id;

                    if (!in_array($es_id, $selected_eselon)) {
                        $this->db->where("id", $erow->id)->update("z_audit_eksternal_satker_rekomendasi", array(
                            'deleted'           => 1,
                            'modified_by'       => $this->auth->user_id(),
                            'modified_username' => $this->auth->user_name(),
                            'modified_on'       => date('Y-m-d H:i:s', time()),
                        ));
                    }
                }

                foreach ($selected_eselon as $es_id) {
                    if (!in_array($es_id, $existing_eselon_ids)) {
                        $this->db->insert("z_audit_eksternal_satker_rekomendasi", array(
                            'eksternal_id'        => $eksternal_id,
                            'eksternal_temuan_id' => $temuan_id,
                            'rekomendasi_id'      => $id,
                            'esselon_id'          => $es_id,
                            'satker_id'           => $es_id,
                            'nilai'               => 0,
                            'status'              => 1,
                            'deleted'             => 0,
                            'created_by'          => $this->auth->user_id(),
                            'created_username'    => $this->auth->user_name(),
                            'created_on'          => date('Y-m-d H:i:s', time()),
                        ));
                    }
                }

                Template::set_message('Berhasil Merubah Rekomendasi BPK', 'success');
                Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id));
            } else {
                Template::set_message('Gagal Merubah Rekomendasi BPK', 'error');
                Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id));
            }
        } else {
            // ================= MODE TAMBAH BARU (INSERT) =================
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->audit_eksternal_rekomendasi_model->insert($data);

            if ($hasil) {
                $selected_eselon = is_array($post_eselon) ? array_filter($post_eselon) : array();
                foreach ($selected_eselon as $es_id) {
                    $this->db->insert("z_audit_eksternal_satker_rekomendasi", array(
                        'eksternal_id'        => $eksternal_id,
                        'eksternal_temuan_id' => $temuan_id,
                        'rekomendasi_id'      => $hasil,
                        'esselon_id'          => $es_id,
                        'satker_id'           => $es_id,
                        'nilai'               => 0,
                        'status'              => 1,
                        'deleted'             => 0,
                        'created_by'          => $this->auth->user_id(),
                        'created_username'    => $this->auth->user_name(),
                        'created_on'          => date('Y-m-d H:i:s', time()),
                    ));
                }

                $this->update_status_rekomendasi_manage($temuan_id, 'insert');
                Template::set_message('Berhasil Menambahkan Rekomendasi BPK', 'success');
                Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id));
            } else {
                Template::set_message('Gagal Menambahkan Rekomendasi BPK', 'error');
                Template::redirect($this->module_path . $this->controller_path . '/rekomendasi/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id));
            }
        }
    }

	public function rekomendasi_satker()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$eksternal_id          = base64_decode($this->uri->segment(4));
		$temuan_id             = base64_decode($this->uri->segment(5));
		$rekomendasi_id 	   = base64_decode($this->uri->segment(6));
		$rekomendasi_satker_id = base64_decode($this->uri->segment(7));
		if ($this->input->post('cari')) {
			$eselon = $this->input->post('eselon');
			$satker  = $this->input->post('satker');
			$status  = $this->input->post('status');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);
		} else {
			if ($rekomendasi_satker_id) {
				$eselon = $rekomendasi_satker_id;
				$list_satker['ALL'] = 'Pilih Semua';
				$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
				foreach ($query_satker as $row) {
					$list_satker[$row->id] = $row->nama;
				}
				Template::set('list_satker', $list_satker);
			} else {
				$eselon = 'ALL';
			}

			$satker  = 'ALL';
			$status  = 'ALL';

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);
		}

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon = $cek_auditee;
				if ($eselon != '' || $eselon != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$this->db->select("a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, b.kondisi, b.kriteria, b.sebab, b.akibat, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_rekomendasi a");
		$this->db->join("z_audit_eksternal_temuan b", "a.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "b.eksternal_id = c.id", "LEFT");
		$this->db->where("a.eksternal_temuan_id", $temuan_id);
		$this->db->where("a.eksternal_id", $eksternal_id);
		$this->db->where("a.id", $rekomendasi_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.kode as eselon, c.nama as satker, d.kode_kelompok, f.keterangan as kelompok_nama, g.uraian as uraian_rencana_aksi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b", "a.esselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan e", "a.eksternal_temuan_id = e.id", "LEFT");
		$this->db->join("z_parameter_pengawasan_kelompok_rekomendasi f", "d.kode_kelompok = f.kode AND f.kategori = 'EKSTERNAL' AND f.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_rencana_aksi g", "a.id = g.rekomendasi_satker_id AND g.kategori = 1 AND g.deleted = 0", "LEFT");
		$this->db->where("a.eksternal_id", $eksternal_id);
		$this->db->where("a.eksternal_temuan_id", $temuan_id);
		$this->db->where("a.rekomendasi_id", $rekomendasi_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->where("e.deleted", 0);
		if ($status != 'ALL') {
			$this->db->where("a.status", $status);
		}
		if ($eselon != 'ALL') {
			$esc = $this->db->escape($eselon);
			$this->db->where("(a.esselon_id = $esc OR c.esselon_id = $esc)", null, false);
		} else {
			if ($this->session->userdata('role_id') != 1) {
				if ($this->session->userdata('role_id') != 11) {
					if ($this->session->userdata('role_id') != 12) {
						if ($this->session->userdata('role_id') != 31) {
							if ($this->session->userdata('role_id') != 19) {
								if ($this->session->userdata('role_id') != 35) {
									if ($this->session->userdata('role_id') != 22) {
										if ($this->session->userdata('role_id') != 25) {
											$this->db->where("c.esselon_id IN ($impeselon)");
										}
									}
								}
							}
						}
					}
				}
			}
		}
		if ($satker != 'ALL') {
			$this->db->where("a.satker_id", $satker);
		}
		$this->db->order_by("a.id", $satker);
		$result = $this->db->get()->result();
		Template::set('result', $result);

		// $list_eselon['ALL'] = 'Pilih Semua';
		// $query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY nama")->result();
		// foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->nama; }
		// Template::set('list_eselon', $list_eselon);

		Template::set('impeselon', $impeselon);
		Template::set('eselon', $eselon);
		Template::set('satker', $satker);
		Template::set('status', $status);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('temuan_id', $temuan_id);
		Template::set('rekomendasi_id', $rekomendasi_id);
		Template::set('toolbar_title', 'Daftar Rekomendasi Satker');
		Template::render('wide_simwas');
	}

	public function rekomendasi_satker_rekam_jejak()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$eksternal_id          = base64_decode($this->uri->segment(4));
		$temuan_id             = base64_decode($this->uri->segment(5));
		$rekomendasi_id 	   = base64_decode($this->uri->segment(6));
		$rekomendasi_satker_id = base64_decode($this->uri->segment(7));

		if ($this->input->post('submit')) {
			$hasil = $this->save_rekomendasi_satker_rekam_jejak();
			if ($hasil) {
				Template::set_message('Berhasil Menyimpan Rekam Jejak', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/rekomendasi_satker/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id) . '/' . base64_encode($rekomendasi_id));
			} else {
				Template::set_message('Gagal Menyimpan Rekam Jejak', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/rekomendasi_satker/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id) . '/' . base64_encode($rekomendasi_id));
			}
		}

		$this->db->select("a.*, a.nilai as nilai_rekomendasi, a.rekomendasi_deskripsi as judul_rekomendasi, b.judul as judul_temuan, b.nilai as nilai_temuan, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, d.nama as satker_nama, e.kode as unit_kode", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal_temuan b", "a.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "b.eksternal_id = c.id", "LEFT");
		$this->db->join("z_manajemen_auditee d", "a.satker_id = d.id", "LEFT");
		$this->db->join("z_manajemen_auditee e", "a.esselon_id = e.id", "LEFT");
		$this->db->where("a.id", $rekomendasi_satker_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekam_jejak");
		$this->db->where("kategori IN('ESELON I','ESELON II','ESELON III / TIM KERJA','KPA','PPK','PPSPM','BENDAHARA PENERIMAAN','BENDAHARAN PENGELUARAN','PEJABAT PENGADAAN','PANITIA PENGADAAN')");
		$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$detail_terkait = $this->db->get()->result();
		Template::set('detail_terkait', $detail_terkait);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekam_jejak");
		$this->db->where("kategori", "PJ");
		$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$detail_pj = $this->db->get()->result();
		Template::set('detail_pj', $detail_pj);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekam_jejak");
		$this->db->where("kategori", "KONDISI");
		$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$this->db->order_by("eksternal_kksa_id");
		$detail_kondisi = $this->db->get()->result();
		Template::set('detail_kondisi', $detail_kondisi);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekam_jejak");
		$this->db->where("kategori", "KRITERIA");
		$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$this->db->order_by("eksternal_kksa_id");
		$detail_kriteria = $this->db->get()->result();
		Template::set('detail_kriteria', $detail_kriteria);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekam_jejak");
		$this->db->where("kategori", "SEBAB");
		$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$this->db->order_by("eksternal_kksa_id");
		$detail_sebab = $this->db->get()->result();
		Template::set('detail_sebab', $detail_sebab);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekam_jejak");
		$this->db->where("kategori", "AKIBAT");
		$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$this->db->order_by("eksternal_kksa_id");
		$detail_akibat = $this->db->get()->result();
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

		$list_sk['0'] = 'Pilih SK';
		$query_sk = $this->db->query("SELECT * FROM z_rekam_jejak_sk WHERE deleted = 0")->result();
		foreach ($query_sk as $row) {
			$list_sk[$row->id] = $row->nomor.' - '.$row->judul;
		}
		Template::set('list_sk', $list_sk);

		$list_kondisi['0'] = 'Pilih Kondisi';
		$query_kondisi = $this->db->query("SELECT * FROM z_audit_eksternal_temuan_kksa WHERE deleted = 0 AND eksternal_temuan_id = '$temuan_id' AND kategori = 'KONDISI'")->result();
		foreach ($query_kondisi as $row) {
			$list_kondisi[$row->id] = strip_tags($row->deskripsi);
		}
		Template::set('list_kondisi', $list_kondisi);

		$list_kriteria['0'] = 'Pilih Kriteria';
		$query_kriteria = $this->db->query("SELECT * FROM z_audit_eksternal_temuan_kksa WHERE deleted = 0 AND eksternal_temuan_id = '$temuan_id' AND kategori = 'KRITERIA'")->result();
		foreach ($query_kriteria as $row) {
			$list_kriteria[$row->id] = strip_tags($row->deskripsi);
		}
		Template::set('list_kriteria', $list_kriteria);

		$list_sebab['0'] = 'Pilih Sebab';
		$query_sebab = $this->db->query("SELECT * FROM z_audit_eksternal_temuan_kksa WHERE deleted = 0 AND eksternal_temuan_id = '$temuan_id' AND kategori = 'SEBAB'")->result();
		foreach ($query_sebab as $row) {
			$list_sebab[$row->id] = strip_tags($row->deskripsi);
		}
		Template::set('list_sebab', $list_sebab);

		$list_akibat['0'] = 'Pilih Akibat';
		$query_akibat = $this->db->query("SELECT * FROM z_audit_eksternal_temuan_kksa WHERE deleted = 0 AND eksternal_temuan_id = '$temuan_id' AND kategori = 'AKIBAT'")->result();
		foreach ($query_akibat as $row) {
			$list_akibat[$row->id] = strip_tags($row->deskripsi);
		}
		Template::set('list_akibat', $list_akibat);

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

		Template::set('eksternal_id', $eksternal_id);
		Template::set('temuan_id', $temuan_id);
		Template::set('rekomendasi_id', $rekomendasi_id);
		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('toolbar_title', 'Mapping Rekam Jejak Rekomendasi <b>(' . $detail->unit_kode . ' - ' . $detail->satker_nama . ')</b>');
		Template::render('wide_simwas');
	}

	public function save_rekomendasi_satker_rekam_jejak()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id                    = $this->input->post('id');
		$kategori              = $this->input->post('kategori');
		$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
		$eksternal_kksa_id     = $this->input->post('eksternal_kksa_id');
		$pegawai_id     	   = $this->input->post('pegawai_id');
		$nama 			 	   = $this->input->post('nama');
		$jabatan 			   = $this->input->post('jabatan');
		$sk_id 			   	   = $this->input->post('sk_id');
		$keterangan 		   = $this->input->post('keterangan');
		$tanggal_awal 	       = $this->input->post('tanggal_awal');
		$tanggal_akhir 	       = $this->input->post('tanggal_akhir');
		$jumlah_data		   = COUNT($eksternal_kksa_id);

		if ($jumlah_data > 0) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_rekam_jejak");
			$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
			$this->db->where("deleted", 0);
			$cek = $this->db->get()->row();
			if ($cek) {
				$data_delete['deleted'] = 1;
				$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
				$hapus = $this->db->update("z_audit_eksternal_rekam_jejak", $data_delete);
				if ($hapus) {
					for ($a = 0; $a < $jumlah_data; $a++) {
						if ($tanggal_awal[$a] == '') {
							$tanggal_awal[$a] = null;
						}
						if ($tanggal_akhir[$a] == '') {
							$tanggal_akhir[$a] = null;
						}

						$data = array(
							"rekomendasi_satker_id" => $rekomendasi_satker_id,
							"eksternal_kksa_id"     => $eksternal_kksa_id[$a],
							"kategori"           	=> $kategori[$a],
							"pegawai_id"           	=> $pegawai_id[$a],
							"nama"           		=> $nama[$a],
							"jabatan"           	=> $jabatan[$a],
							"sk_id"           		=> $sk_id[$a],
							"keterangan"           	=> $keterangan[$a],
							"tanggal_awal"          => $tanggal_awal[$a],
							"tanggal_akhir"         => $tanggal_akhir[$a],
						);

						if ($id[$a] != '') {
							$data['modified_by']       = $this->auth->user_id();
							$data['modified_username'] = $this->auth->user_name();
							$data['modified_on']       = date('Y-m-d H:i:s', time());
							$data['deleted'] = 0;
							$this->db->where("id", $id[$a]);
							$this->db->update("z_audit_eksternal_rekam_jejak", $data);
						} else {
							$data['created_by']       = $this->auth->user_id();
							$data['created_username'] = $this->auth->user_name();
							$data['created_on']       = date('Y-m-d H:i:s', time());
							$this->audit_eksternal_rekam_jejak_model->insert($data);
						}
					}
				}
			} else {
				for ($a = 0; $a < $jumlah_data; $a++) {
					if ($tanggal_awal[$a] == '') {
						$tanggal_awal[$a] = null;
					}
					if ($tanggal_akhir[$a] == '') {
						$tanggal_akhir[$a] = null;
					}

					$data[] = array(
						"rekomendasi_satker_id" => $rekomendasi_satker_id,
						"eksternal_kksa_id"     => $eksternal_kksa_id[$a],
						"kategori"           	=> $kategori[$a],
						"pegawai_id"           	=> $pegawai_id[$a],
						"nama"           		=> $nama[$a],
						"jabatan"           	=> $jabatan[$a],
						"sk_id"           		=> $sk_id[$a],
						"keterangan"           	=> $keterangan[$a],
						"tanggal_awal"          => $tanggal_awal[$a],
						"tanggal_akhir"         => $tanggal_akhir[$a],
						"created_by"            => $this->auth->user_id(),
						"created_username"      => $this->auth->user_name(),
						"created_on"            => date('Y-m-d H:i:s', time()),
					);
				}
				$this->audit_eksternal_rekam_jejak_model->insert_batch($data);
			}

			return true;
		} else {
			return false;
		}
	}

	public function rekomendasi_satker_add()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$eksternal_id   = base64_decode($this->uri->segment(4));
		$temuan_id      = base64_decode($this->uri->segment(5));
		$rekomendasi_id = base64_decode($this->uri->segment(6));
		$esselon_id     = base64_decode($this->uri->segment(7));
		$id             = base64_decode($this->uri->segment(8));

		$this->db->select("a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, b.kondisi, b.kriteria, b.sebab, b.akibat, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_rekomendasi a");
		$this->db->join("z_audit_eksternal_temuan b", "a.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "b.eksternal_id = c.id", "LEFT");
		$this->db->where("a.eksternal_temuan_id", $temuan_id);
		$this->db->where("a.eksternal_id", $eksternal_id);
		$this->db->where("a.id", $rekomendasi_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		if ($id) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_satker_rekomendasi");
			$this->db->where("id", $id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_rencana_aksi");
			$this->db->where("rekomendasi_satker_id", $id);
			$this->db->where("deleted", 0);
			$this->db->where("kategori", 1);
			$detail_renaksi = $this->db->get()->row();
			Template::set('detail_renaksi', $detail_renaksi);

			$list_satker[''] = 'Pilih Satker Obrik';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$detail->esselon_id' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);

			$tanggal_target    = $detail->tanggal_target;
			$judul_rekomendasi = $detail->rekomendasi_deskripsi;

			$this->db->select("SUM(nilai) as nilai_rekomendasi", false);
			$this->db->from("z_audit_eksternal_satker_rekomendasi");
			$this->db->where("eksternal_id", $eksternal_id);
			$this->db->where("eksternal_temuan_id", $temuan_id);
			$this->db->where("rekomendasi_id", $rekomendasi_id);
			$this->db->where("id !=", $id);
			$this->db->where("deleted", 0);
			$nilai_rekomendasi_total = $this->db->get()->row();
			Template::set('nilai_rekomendasi_total', $nilai_rekomendasi_total->nilai_rekomendasi);
		} else if ($esselon_id) {
			$list_satker[''] = 'Pilih Satker Obrik';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$esselon_id' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);

			$tanggal_target    = date('Y-m-d');
			$judul_rekomendasi = $header->deskripsi;
		} else {
			$list_satker[''] = 'Pilih Satker Obrik';
			Template::set('list_satker', $list_satker);

			$tanggal_target    = date('Y-m-d');
			$judul_rekomendasi = $header->deskripsi;
		}

		if ($id) {
			$this->db->select("SUM(nilai) as nilai_rekomendasi", false);
			$this->db->from("z_audit_eksternal_satker_rekomendasi");
			$this->db->where("eksternal_id", $eksternal_id);
			$this->db->where("eksternal_temuan_id", $temuan_id);
			$this->db->where("rekomendasi_id", $rekomendasi_id);
			$this->db->where("id !=", $id);
			$this->db->where("deleted", 0);
			$nilai_rekomendasi_total = $this->db->get()->row();
			Template::set('nilai_rekomendasi_total', $nilai_rekomendasi_total->nilai_rekomendasi);
		} else {
			$this->db->select("SUM(nilai) as nilai_rekomendasi", false);
			$this->db->from("z_audit_eksternal_satker_rekomendasi");
			$this->db->where("eksternal_id", $eksternal_id);
			$this->db->where("eksternal_temuan_id", $temuan_id);
			$this->db->where("rekomendasi_id", $rekomendasi_id);
			$this->db->where("deleted", 0);
			$nilai_rekomendasi_total = $this->db->get()->row();
			Template::set('nilai_rekomendasi_total', $nilai_rekomendasi_total->nilai_rekomendasi);
		}

		if ($this->input->post('submit')) {
			$this->save_rekomendasi_satker();
		}

		$list_eselon[''] = 'Pilih Satker Eselon I';
		$query_eselon = $this->db->query("SELECT a.*, b.nama, b.kode FROM z_audit_eksternal_satker a LEFT JOIN z_manajemen_auditee b ON a.satker_id = b.id WHERE a.deleted = 0 AND a.temuan_id = '$temuan_id' ORDER BY b.kode DESC")->result();
		foreach ($query_eselon as $row) {
			$list_eselon[$row->satker_id] = $row->kode;
		}
		Template::set('list_eselon', $list_eselon);

		Template::set('judul_rekomendasi', $judul_rekomendasi);
		Template::set('tanggal_target', $tanggal_target);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('temuan_id', $temuan_id);
		Template::set('rekomendasi_id', $rekomendasi_id);
		Template::set('esselon_id', $esselon_id);
		Template::set('toolbar_title', 'Tambah Rekomendasi Satker');
		Template::render();
	}

	public function rekomendasi_satker_adjustment()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("x.*, x.id as rekomendasi_satker_id, x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, y.nama as eselon, z.nama as satker, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
		}

		Template::set('id', $id);
		Template::set('toolbar_title', 'Adjustment Rekomendasi Satker');
		Template::render();
	}

	public function rekomendasi_satker_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$eksternal_id   = base64_decode($this->uri->segment(4));
		$temuan_id      = base64_decode($this->uri->segment(5));
		$rekomendasi_id = base64_decode($this->uri->segment(6));
		$esselon_id     = base64_decode($this->uri->segment(7));
		$id             = base64_decode($this->uri->segment(8));

		if ($esselon_id != 'ALL') {
			$esselon_id = $esselon_id;
		} else {
			$esselon_id = '';
		}

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_satker_rekomendasi", $data);
		if ($hasil) {
			$this->update_status_rekomendasi_satker_manage($temuan_id, $rekomendasi_id, 'delete');
			Template::set_message('Berhasil Menghapus Rekomendasi Satker', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/rekomendasi_satker/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id) . '/' . base64_encode($rekomendasi_id) . '/' . base64_encode($esselon_id));
		} else {
			Template::set_message('Gagal Menghapus Rekomendasi Satker', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/rekomendasi_satker/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id) . '/' . base64_encode($rekomendasi_id) . '/' . base64_encode($esselon_id));
		}
	}

	public function rekomendasi_satker_detail()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("deleted", 0);
		$this->db->where("rekomendasi_satker_id", $id);
		$this->db->order_by("tanggal", "DESC");
		$this->db->order_by("created_on", "DESC");
		$tindaklanjut = $this->db->get()->result();
		Template::set('tindaklanjut', $tindaklanjut);

		$this->db->select("x.id as rekomendasi_satker_id, x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Detail Tindak Lanjut');
		Template::render();
	}

	public function rencana_aksi_add()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$id                    = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("id", $rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rencana_aksi");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$id                    = $this->input->post('id');
			$eksternal_id          = $this->input->post('eksternal_id');
			$eksternal_temuan_id   = $this->input->post('eksternal_temuan_id');
			$rekomendasi_id        = $this->input->post('rekomendasi_id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$uraian      		   = $this->input->post('uraian');
			$tanggal         	   = $this->input->post('tanggal');
			$pic_nama              = $this->input->post('pic_nama');
			$pic_jabatan           = $this->input->post('pic_jabatan');

			if ($tanggal == '') {
				$tanggal = null;
			}

			$data = array(
				"eksternal_id"          => $eksternal_id,
				"eksternal_temuan_id"   => $eksternal_temuan_id,
				"rekomendasi_id"        => $rekomendasi_id,
				"rekomendasi_satker_id" => $rekomendasi_satker_id,
				"uraian"      			=> $uraian,
				"tanggal"         		=> $tanggal,
				"pic_nama"             	=> $pic_nama,
				"pic_jabatan"          	=> $pic_jabatan,
			);

			if ($id != '') {
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_eksternal_rencana_aksi", $data);
				if ($hasil) {
					Template::set_message('Berhasil Merubah Data Rencana Aksi', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				} else {
					Template::set_message('Gagal Merubah Data Rencana Aksi', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				}
			} else {
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_eksternal_rencana_aksi_model->insert($data);
				if ($hasil) {
					Template::set_message('Berhasil Menambahkan Data Rencana Aksi', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				} else {
					Template::set_message('Gagal Menambahkan Data Rencana Aksi', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				}
			}
		}

		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('id', $id);
		Template::set('toolbar_title', 'Form Rencana Aksi');
		Template::render();
	}

	public function rencana_aksi_delete()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$id                    = base64_decode($this->uri->segment(5));

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_rencana_aksi", $data);
		if ($hasil) {

			// Cek Rekomendasi Mapping Renaksi
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_tindak_lanjut");
			$this->db->where("deleted", 0);
			$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
			$this->db->where("rencana_aksi_id", $id);
			$cek = $this->db->get()->row();
			if ($cek) {
				$data_tl['rencana_aksi']         = null;
				$data_tl['rencana_aksi_id']      = 0;
				$data_tl['tanggal_rencana_aksi'] = null;
				$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
				$this->db->where("rencana_aksi_id", $id);
				$this->db->update("z_audit_eksternal_tindak_lanjut", $data_tl);
			}

			Template::set_message('Berhasil Menghapus Data Rencana Aksi', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
		} else {
			Template::set_message('Gagal Menghapus Data Rencana Aksi', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
		}
	}

	public function rekomendasi_kertas_kerja_add()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$id                    = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("id", $rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_kertas_kerja");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$id                    = $this->input->post('id');
			$eksternal_id          = $this->input->post('eksternal_id');
			$eksternal_temuan_id   = $this->input->post('eksternal_temuan_id');
			$rekomendasi_id        = $this->input->post('rekomendasi_id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$penanggung_jawab      = $this->input->post('penanggung_jawab');
			$uraian_temuan         = $this->input->post('uraian_temuan');
			$mata_uang             = $this->input->post('mata_uang');
			$nilai_temuan          = (float)str_replace('.', '', $this->input->post('nilai_temuan'));

			$data = array(
				"eksternal_id"          => $eksternal_id,
				"eksternal_temuan_id"   => $eksternal_temuan_id,
				"rekomendasi_id"        => $rekomendasi_id,
				"rekomendasi_satker_id" => $rekomendasi_satker_id,
				"penanggung_jawab"      => $penanggung_jawab,
				"uraian_temuan"         => $uraian_temuan,
				"mata_uang"             => $mata_uang,
				"nilai_temuan"          => $nilai_temuan,
			);

			if ($id != '') {
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_eksternal_kertas_kerja", $data);
				if ($hasil) {
					Template::set_message('Berhasil Merubah Data Penyelesaian Kerugian Negara', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				} else {
					Template::set_message('Gagal Merubah Data Penyelesaian Kerugian Negara', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				}
			} else {
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_eksternal_kertas_kerja_model->insert($data);
				if ($hasil) {
					Template::set_message('Berhasil Menambahkan Data Penyelesaian Kerugian Negara', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				} else {
					Template::set_message('Gagal Menambahkan Data Penyelesaian Kerugian Negara', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				}
			}
		}

		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('id', $id);
		Template::set('toolbar_title', 'Form Penyelesaian Kerugian Negara');
		Template::render();
	}

	public function rekomendasi_kertas_kerja_delete()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$id                    = base64_decode($this->uri->segment(5));

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_kertas_kerja", $data);
		if ($hasil) {
			Template::set_message('Berhasil Menghapus Data Penyelesaian Setoran Kerugian Negara', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
		} else {
			Template::set_message('Gagal Menghapus Data Penyelesaian Setoran Kerugian Negara', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
		}
	}

	public function rekomendasi_kertas_kerja_detail_add()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$kertas_kerja_id       = base64_decode($this->uri->segment(5));
		$id                    = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_kertas_kerja");
		$this->db->where("id", $kertas_kerja_id);
		$this->db->where("deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_kertas_kerja_detail");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$id                    = $this->input->post('id');
			$eksternal_id          = $this->input->post('eksternal_id');
			$eksternal_temuan_id   = $this->input->post('eksternal_temuan_id');
			$rekomendasi_id        = $this->input->post('rekomendasi_id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$kertas_kerja_id       = $this->input->post('kertas_kerja_id');
			$keterangan_setoran    = $this->input->post('keterangan_setoran');
			$nilai_setoran         = (float)str_replace('.', '', $this->input->post('nilai_setoran'));
			$nilai_tindaklanjut    = (float)str_replace('.', '', $this->input->post('nilai_tindaklanjut'));
			$bukti_nomor           = $this->input->post('bukti_nomor');
			$bukti_tanggal         = $this->input->post('bukti_tanggal');
			if ($bukti_tanggal == '') {
				$bukti_tanggal = null;
			} else {
				$bukti_tanggal = $bukti_tanggal;
			}

			$data = array(
				"eksternal_id"          => $eksternal_id,
				"eksternal_temuan_id"   => $eksternal_temuan_id,
				"rekomendasi_id"        => $rekomendasi_id,
				"rekomendasi_satker_id" => $rekomendasi_satker_id,
				"kertas_kerja_id"       => $kertas_kerja_id,
				"keterangan_setoran"    => $keterangan_setoran,
				"nilai_setoran"         => $nilai_setoran,
				"nilai_tindaklanjut"    => $nilai_tindaklanjut,
				"bukti_nomor"           => $bukti_nomor,
				"bukti_tanggal"         => $bukti_tanggal,
			);

			if ($id != '') {
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_eksternal_kertas_kerja_detail", $data);
				if ($hasil) {
					Template::set_message('Berhasil Merubah Data Rincian Penyelesaian Kerugian Negara', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				} else {
					Template::set_message('Gagal Merubah Data Rincian Penyelesaian Kerugian Negara', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				}
			} else {
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_eksternal_kertas_kerja_detail_model->insert($data);
				if ($hasil) {
					Template::set_message('Berhasil Menambahkan Rincian Data Penyelesaian Kerugian Negara', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				} else {
					Template::set_message('Gagal Menambahkan Rincian Data Penyelesaian Kerugian Negara', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				}
			}
		}

		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('kertas_kerja_id', $kertas_kerja_id);
		Template::set('id', $id);
		Template::set('toolbar_title', 'Form Rincian Penyelesaian Kerugian Negara');
		Template::render();
	}

	public function rekomendasi_kertas_kerja_detail_delete()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$id                    = base64_decode($this->uri->segment(5));

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_kertas_kerja_detail", $data);
		if ($hasil) {
			Template::set_message('Berhasil Menghapus Data Rincian Penyelesaian Setoran Kerugian Negara', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
		} else {
			Template::set_message('Gagal Menghapus Data Rincian Penyelesaian Setoran Kerugian Negara', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
		}
	}

	public function get_sub_kelompok_temuan()
	{
		$kode_kelompok = $this->input->post('kode_kelompok');
		$this->db->select('*');
		$this->db->from('z_parameter_pengawasan_kelompok_temuan_sub');
		$this->db->where('kode_kelompok', $kode_kelompok);
		$this->db->where('kategori', 'EKSTERNAL');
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
		$this->db->where('kategori', 'EKSTERNAL');
		$this->db->where('deleted', 0);
		$result =  $this->db->get()->result();

		die(json_encode($result));
	}

	public function get_satker()
	{
		$esselon_id = $this->input->post('esselon_id');
		$this->db->select('*');
		$this->db->from('z_manajemen_auditee');
		$this->db->where('esselon_id', $esselon_id);
		$this->db->where('deleted', 0);
		$this->db->order_by('nama');
		$data =  $this->db->get()->result();
		Template::set('data', $data);
		Template::render('ajax');
	}

	public function get_lhp_by_tahun()
	{
		$tahun = $this->input->post('tahun');

		$this->db->select('id, tahun_audit, judul');
		$this->db->from('z_audit_eksternal');
		$this->db->where('deleted', 0);
		if (!empty($tahun) && $tahun !== 'ALL') {
			$this->db->where('tahun_audit', $tahun);
		}
		$this->db->order_by('tahun_audit', 'DESC');
		$this->db->order_by('judul', 'ASC');
		$rows = $this->db->get()->result();

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($rows));
	}

	public function save_rekomendasi_satker()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id             = $this->input->post('id');
		$nomor  		= $this->input->post('nomor');
		$esselon_id  	= $this->input->post('esselon_id');
		$satker_id      = $this->input->post('satker_id');
		$kondisi     	= $this->input->post('kondisi');
		$kriteria       = $this->input->post('kriteria');
		$sebab          = $this->input->post('sebab');
		$akibat         = $this->input->post('akibat');
		$deskripsi      = $this->input->post('deskripsi');
		$nilai = (float) $this->input->post('nilai');
		$pic         	= $this->input->post('pic');
		$tanggal_target = $this->input->post('tanggal_target');
		// $status_tgr     = $this->input->post('status_tgr');
		$nilai_tgr      = (float) $this->input->post('nilai_tgr');
		$nilai_nontgr   = (float) $this->input->post('nilai_nontgr');
		$eksternal_id   = $this->input->post('eksternal_id');
		$temuan_id      = $this->input->post('temuan_id');
		$rekomendasi_id = $this->input->post('rekomendasi_id');
		$filter_eselon  = $this->input->post('filter_eselon');

		$renaksi_id          = $this->input->post('renaksi_id');
		$renaksi_uraian      = $this->input->post('renaksi_uraian');
		$renaksi_tanggal     = $this->input->post('renaksi_tanggal');
		$renaksi_pic_nama    = $this->input->post('renaksi_pic_nama');
		$renaksi_pic_jabatan = $this->input->post('renaksi_pic_jabatan');
		if ($renaksi_tanggal == '') {
			$renaksi_tanggal = null;
		}

		if ($nilai == '') {
			$nilai = 0;
		} else {
			$nilai = $nilai;
		}

		if ($nilai_tgr == '') {
			$nilai_tgr = 0;
		} else {
			$nilai_tgr = $nilai_tgr;
		}

		if ($nilai_nontgr == '') {
			$nilai_nontgr = 0;
		} else {
			$nilai_nontgr = $nilai_nontgr;
		}

		$data = array(
			"eksternal_id"          => $eksternal_id,
			"eksternal_temuan_id"   => $temuan_id,
			"rekomendasi_id"        => $rekomendasi_id,
			"nomor"                 => $nomor,
			"rekomendasi_deskripsi" => $deskripsi,
			"esselon_id"            => $esselon_id,
			"satker_id"             => $satker_id,
			"kondisi"               => $kondisi,
			"kriteria"              => $kriteria,
			"sebab"                 => $sebab,
			"akibat"                => $akibat,
			"pic"                   => $pic,
			"tanggal_target"        => $tanggal_target,
			// "status_tgr"            => $status_tgr,
			"nilai"                 => $nilai,
			"nilai_tgr"             => $nilai_tgr,
			"nilai_nontgr"          => $nilai_nontgr,
		);

		$data_renaksi = array(
			"eksternal_id"        => $eksternal_id,
			"eksternal_temuan_id" => $temuan_id,
			"rekomendasi_id"      => $rekomendasi_id,
			"kategori"            => 1,
			"uraian"        	  => $renaksi_uraian,
			"tanggal"        	  => $renaksi_tanggal,
			"pic_nama"        	  => $renaksi_pic_nama,
			"pic_jabatan"         => $renaksi_pic_jabatan,
		);

		if ($id != '') {
			if (trim($renaksi_uraian != '')) {
				$data_renaksi['rekomendasi_satker_id'] = $id;
				if ($renaksi_id != '') {
					$data_renaksi['modified_by']       = $this->auth->user_id();
					$data_renaksi['modified_username'] = $this->auth->user_name();
					$data_renaksi['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $renaksi_id);
					$this->db->update("z_audit_eksternal_rencana_aksi", $data_renaksi);
				} else {
					$data_renaksi['created_by']       = $this->auth->user_id();
					$data_renaksi['created_username'] = $this->auth->user_name();
					$data_renaksi['created_on']       = date('Y-m-d H:i:s', time());
					$this->audit_eksternal_rencana_aksi_model->insert($data_renaksi);
				}
			}

			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_eksternal_satker_rekomendasi", $data);
			if ($hasil) {
				Template::set_message('Berhasil Merubah Rekomendasi Satker', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/rekomendasi_satker/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id) . '/' . base64_encode($rekomendasi_id) . '/' . base64_encode($filter_eselon));
			} else {
				Template::set_message('Gagal Merubah Rekomendasi Satker', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/rekomendasi_satker/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id) . '/' . base64_encode($rekomendasi_id) . '/' . base64_encode($filter_eselon));
			}
		} else {
			$data['belum_tl_itjen']   = $nilai;
			$data['belum_tl_bpk']     = $nilai;
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_eksternal_rekomendasi_satker_model->insert($data);
			if ($hasil) {
				if (trim($renaksi_uraian != '')) {
					$data_renaksi['rekomendasi_satker_id'] = $hasil;
					$data_renaksi['created_by']            = $this->auth->user_id();
					$data_renaksi['created_username']      = $this->auth->user_name();
					$data_renaksi['created_on']            = date('Y-m-d H:i:s', time());
					$this->audit_eksternal_rencana_aksi_model->insert($data_renaksi);
				}

				$this->update_status_rekomendasi_satker_manage($temuan_id, $rekomendasi_id, 'insert');
				Template::set_message('Berhasil Menambahkan Rekomendasi Satker', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/rekomendasi_satker/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id) . '/' . base64_encode($rekomendasi_id) . '/' . base64_encode($filter_eselon));
			} else {
				Template::set_message('Gagal Menambahkan Rekomendasi Satker', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/rekomendasi_satker/' . base64_encode($eksternal_id) . '/' . base64_encode($temuan_id) . '/' . base64_encode($rekomendasi_id) . '/' . base64_encode($filter_eselon));
			}
		}
	}

	public function save_rekomendasi_satker_adjustment()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id             	  = $this->input->post('id');
		$status_itjen         = $this->input->post('status_itjen');
		$sesuai_itjen         = (float)str_replace('.', '', $this->input->post('sesuai_itjen'));
		$belum_sesuai_itjen   = (float)str_replace('.', '', $this->input->post('belum_sesuai_itjen'));
		$belum_tl_itjen       = (float)str_replace('.', '', $this->input->post('belum_tl_itjen'));
		$tidak_dapat_tl_itjen = (float)str_replace('.', '', $this->input->post('tidak_dapat_tl_itjen'));
		$status_bpk           = $this->input->post('status_bpk');
		$sesuai_bpk           = (float)str_replace('.', '', $this->input->post('sesuai_bpk'));
		$belum_sesuai_bpk     = (float)str_replace('.', '', $this->input->post('belum_sesuai_bpk'));
		$belum_tl_bpk         = (float)str_replace('.', '', $this->input->post('belum_tl_bpk'));
		$tidak_dapat_tl_bpk   = (float)str_replace('.', '', $this->input->post('tidak_dapat_tl_bpk'));

		$data_rekomendasi = array(
			"sesuai_itjen"		   => $sesuai_itjen,
			"belum_sesuai_itjen"   => $belum_sesuai_itjen,
			"belum_tl_itjen"	   => $belum_tl_itjen,
			"tidak_dapat_tl_itjen" => $tidak_dapat_tl_itjen,
			"sesuai_bpk"		   => $sesuai_bpk,
			"belum_sesuai_bpk"	   => $belum_sesuai_bpk,
			"belum_tl_bpk"	  	   => $belum_tl_bpk,
			"tidak_dapat_tl_bpk"   => $tidak_dapat_tl_bpk,
			"modified_by"          => $this->auth->user_id(),
			"modified_username"    => $this->auth->user_name(),
			"modified_on"          => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil_rekomendasi = $this->db->update("z_audit_eksternal_satker_rekomendasi", $data_rekomendasi);
		if ($hasil_rekomendasi) {
			$this->update_status_rekomendasi_satker($id, $status_itjen);
			$this->update_status_rekomendasi_satker_bpk($id, $status_bpk);

			$data_rekomendasi['status'] = $status_itjen;
			$data_rekomendasi['status_bpk'] = $status_bpk;

			$result['status'] = 'success';
			$result['msg']    = 'Data rekomendasi berhasil di adjust.';
			$result['show']   = $data_rekomendasi;
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data rekomendasi gagal di adjust, silahkan coba kembali.';
		}
		die(json_encode($result));
	}

	public function pemantauan()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');
		// Ambil daftar tahun dinamis yang benar-benar memiliki data LHP
		$list_tahun = array('ALL' => 'Pilih Semua');
		$query_tahun = $this->db->query("SELECT DISTINCT tahun_audit FROM z_audit_eksternal WHERE deleted = 0 AND tahun_audit IS NOT NULL AND tahun_audit != '' ORDER BY tahun_audit DESC")->result();
		$tahun_terbaru = 'ALL';
		foreach ($query_tahun as $idx_th => $row_th) {
			if ($idx_th === 0) {
				$tahun_terbaru = $row_th->tahun_audit;
			}
			$list_tahun[$row_th->tahun_audit] = $row_th->tahun_audit;
		}
		Template::set('list_tahun', $list_tahun);

		if ($this->input->post('cari') || $this->input->server('REQUEST_METHOD') === 'POST') {
			$eksternal_id         = ($this->input->post('eksternal_id') !== null && $this->input->post('eksternal_id') !== '') ? $this->input->post('eksternal_id') : 'ALL';
			$tahun                = ($this->input->post('tahun') !== null && $this->input->post('tahun') !== '') ? $this->input->post('tahun') : 'ALL';
			$eselon               = ($this->input->post('eselon') !== null && $this->input->post('eselon') !== '') ? $this->input->post('eselon') : 'ALL';
			$satker               = ($this->input->post('satker') !== null && $this->input->post('satker') !== '') ? $this->input->post('satker') : 'ALL';
			$status               = $this->input->post('status');
			$status_bpk           = $this->input->post('status_bpk');
			$status_tl            = ($this->input->post('status_tl') !== null && $this->input->post('status_tl') !== '') ? $this->input->post('status_tl') : 'ALL';
			$status_tl2           = ($this->input->post('status_tl2') !== null && $this->input->post('status_tl2') !== '') ? $this->input->post('status_tl2') : 'ALL';
			$tanggal_awal         = $this->input->post('tanggal_awal');
			$tanggal_akhir        = $this->input->post('tanggal_akhir');
			$tanggal_tindaklanjut = ($this->input->post('tanggal_tindaklanjut') !== null && $this->input->post('tanggal_tindaklanjut') !== '') ? $this->input->post('tanggal_tindaklanjut') : 'ALL';

			if (!is_array($status)) $status = array();
			if (!is_array($status_bpk)) $status_bpk = array();

			if ($this->session->userdata('role_id') != 12) {
				$list_satker = array('ALL' => 'Pilih Semua');
				if ($eselon != 'ALL') {
					$query_satker = $this->db->where('deleted', 0)
						->where('esselon_id', $eselon)
						->order_by('nama', 'ASC')
						->get('z_manajemen_auditee')
						->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
				}
				Template::set('list_satker', $list_satker);
			}
		} else {
			$eksternal_id = 'ALL';
			$role_id      = $this->session->userdata('role_id');
			if (in_array($role_id, array(1, 31, 19, 35, 22))) {
				$tahun = $tahun_terbaru; // Otomatis tahun terbaru yang ada di DB
			} else {
				$tahun = 'ALL';
			}
			$eselon     = 'ALL';
			$satker     = 'ALL';
			$status     = array();
			$status_bpk = array();
			$status_tl  = ($role_id == 31) ? 9 : 'ALL';
			$status_tl2 = 'ALL';
			$tanggal_awal         = date('Y-01-01');
			$tanggal_akhir        = date('Y-12-t');
			$tanggal_tindaklanjut = 'ALL';

			if ($role_id != 12) {
				$list_satker = array('ALL' => 'Pilih Semua');
				Template::set('list_satker', $list_satker);
			}
		}

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$cek_obrik   = $this->audit_eksternal_model->cek_obrik($this->auth->user_id());
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 36) {
					$eselon = $cek_auditee;
					if ($eselon != '' || $eselon != '0') {
						$list_satker['ALL'] = 'Pilih Semua';
						$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
						foreach ($query_satker as $row) {
							$list_satker[$row->id] = $row->nama;
						}
						Template::set('list_satker', $list_satker);
					}
				} else {
					$satker = $cek_obrik;
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND id = '$satker' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$list_lhp = array('ALL' => 'Pilih Semua');
		$this->db->select('id, tahun_audit, judul');
		$this->db->from('z_audit_eksternal');
		$this->db->where('deleted', 0);
		if ($tahun != 'ALL') {
			$this->db->where('tahun_audit', $tahun);
		}
		$this->db->order_by('tahun_audit', 'DESC');
		$this->db->order_by('judul', 'ASC');
		$query_lhp = $this->db->get()->result();

		foreach ($query_lhp as $row) {
			$prefix = ($tahun == 'ALL') ? '[' . $row->tahun_audit . '] ' : '';
			$list_lhp[$row->id] = $prefix . $row->judul;
		}
		// Jika LHP sebelumnya tidak ada di tahun terpilih, reset ke ALL
		if ($eksternal_id != 'ALL' && !isset($list_lhp[$eksternal_id])) {
			$eksternal_id = 'ALL';
		}
		Template::set('list_lhp', $list_lhp);

		if ($this->session->userdata('role_id') == 31) {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND status IN('9','12') AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		} else {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		}
		// $list_eselon['ALL'] = 'Pilih Semua';
		// $query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY nama")->result();
		// foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->nama; }
		// Template::set('list_eselon', $list_eselon);

		// [DIUBAH 1] Blok loop manual $where_status & $where_status_bpk dihapus, diganti where_in() di bawah

		$this->db->select("a.*, b.nama as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.nomor_laporan as nomor_laporan, e.judul as judul_temuan", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b", "a.esselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_eksternal d", "a.eksternal_id = d.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan e", "a.eksternal_temuan_id = e.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi f", "a.rekomendasi_id = f.id", "LEFT");
		if ($tanggal_tindaklanjut != 'ALL') {
			if ($status_tl2 == 'NONE') {
				$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.rekomendasi_satker_id AND x.deleted = 0 AND x.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'", "LEFT");
				$this->db->where("x.id", null);
			} else {
				$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.rekomendasi_satker_id AND x.deleted = 0 AND x.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
			}
		} else {
			$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.rekomendasi_satker_id AND x.deleted = 0", "LEFT");
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		}
		// [DIUBAH 2] Tambah kondisi NONE agar filter "Belum Ada Pemutakhiran" bekerja
		if ($status_tl2 != 'ALL') {
			if ($status_tl2 == 'DONE') {
				$this->db->where("x.status", 11);
			} else if ($status_tl2 == 'PENDING') {
				$this->db->where("x.status !=", 11);
			} else if ($status_tl2 == 'NONE') {
				$this->db->where("x.id IS NULL", null, false);
			}
		}
		if ($eksternal_id != 'ALL') {
			$this->db->where("d.id", $eksternal_id);
		}
		if ($tahun != 'ALL') {
			$this->db->where("d.tahun_audit", $tahun);
		}
		if ($eselon != 'ALL') {
			$eselon_esc = $this->db->escape($eselon);
			$this->db->where("(a.esselon_id = {$eselon_esc} OR c.esselon_id = {$eselon_esc})", null, false);
		} else {
			if (!in_array($this->session->userdata('role_id'), array(1, 11, 12, 31, 19, 35, 22, 25)) && !empty($impeselon)) {
				$this->db->where("(a.esselon_id IN ($impeselon) OR c.esselon_id IN ($impeselon))", null, false);
			}
		}
		if ($satker != 'ALL') {
			$this->db->where("a.satker_id", $satker);
		}
		// [DIUBAH 1] Pakai is_array + where_in agar bebas warning PHP 7.4
		if (is_array($status) && count($status) > 0) {
			$this->db->where_in("a.status", $status);
		}
		if (is_array($status_bpk) && count($status_bpk) > 0) {
			$this->db->where_in("a.status_bpk", $status_bpk);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("f.deleted", 0);
		$this->db->where("e.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("d.tahun_audit", "DESC");
		$this->db->order_by("d.judul", "DESC");
		$this->db->order_by("e.nomor", "ASC");
		$this->db->order_by("a.nomor", "ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		// [DIUBAH 3] Kirim eksternal_id ke view agar pilihan dropdown LHP tetap terpilih setelah klik Cari
		Template::set('eksternal_id', $eksternal_id);
		Template::set('tahun', $tahun);
		Template::set('eselon', $eselon);
		Template::set('satker', $satker);
		Template::set('status', $status);
		Template::set('status_bpk', $status_bpk);
		Template::set('status_tl', $status_tl);
		Template::set('status_tl2', $status_tl2);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('tanggal_tindaklanjut', $tanggal_tindaklanjut);
		Template::set('toolbar_title', 'Pemantauan Tindak Lanjut Eksternal');
		Template::render('wide_simwas');
	}

	public function tindaklanjut_monitoring()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Tindaklanjut_monitoring');
		if ($this->input->post('cari')) {
			$eksternal_id               = $this->input->post('eksternal_id');
			$tahun                      = $this->input->post('tahun');
			$eselon                     = $this->input->post('eselon');
			$satker                     = $this->input->post('satker');
			$status                     = $this->input->post('status');
			$status_bpk                 = $this->input->post('status_bpk');
			$status_tl                  = $this->input->post('status_tl');
			$status_tl2                 = $this->input->post('status_tl2');
			$tanggal_awal               = $this->input->post('tanggal_awal');
			$tanggal_akhir              = $this->input->post('tanggal_akhir');
			$tanggal_tindaklanjut       = $this->input->post('tanggal_tindaklanjut');
			$tanggal_rekonsiliasi_awal  = $this->input->post('tanggal_rekonsiliasi_awal');
			$tanggal_rekonsiliasi_akhir = $this->input->post('tanggal_rekonsiliasi_akhir');
			$tanggal_rekonsiliasi       = $this->input->post('tanggal_rekonsiliasi');

			if ($this->session->userdata('role_id') != 12) {
				$list_satker['ALL'] = 'Pilih Semua';
				$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
				foreach ($query_satker as $row) {
					$list_satker[$row->id] = $row->nama;
				}
				Template::set('list_satker', $list_satker);
			}
		} else {
			$eksternal_id               = 'ALL';
			$tahun                      = date('Y');
			$eselon                     = 'ALL';
			$satker                     = 'ALL';
			$status                     = 'ALL';
			$status_bpk                 = 'ALL';
			$status_tl                  = 'ALL';
			$status_tl2                 = 'ALL';
			$tanggal_awal               = date('Y-01-01');
			$tanggal_akhir              = date('Y-12-t');
			$tanggal_tindaklanjut       = 'ALL';
			$tanggal_rekonsiliasi_awal  = date('Y-01-01');
			$tanggal_rekonsiliasi_akhir = date('Y-12-t');
			$tanggal_rekonsiliasi       = 'ALL';

			if ($this->session->userdata('role_id') != 12) {
				$list_satker['ALL'] = 'Pilih Semua';
				Template::set('list_satker', $list_satker);
			}
		}

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$cek_obrik   = $this->audit_eksternal_model->cek_obrik($this->auth->user_id());
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				if ($this->session->userdata('role_id') == 11) {
					$eselon = $cek_auditee;
					if ($eselon != '' || $eselon != '0') {
						$list_satker['ALL'] = 'Pilih Semua';
						$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon' ORDER BY nama")->result();
						foreach ($query_satker as $row) {
							$list_satker[$row->id] = $row->nama;
						}
						Template::set('list_satker', $list_satker);
					}
				} else {
					$satker = $cek_obrik;
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND id = '$satker' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$list_lhp['ALL'] = 'Pilih Semua';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		$this->db->select("a.*, b.nama as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.nomor_laporan as nomor_laporan, e.judul as judul_temuan, h.nama as status_label, h.class_label, x.id as id_tl,  x.deskripsi as uraian_tl, x.deskripsi_usulan, x.nilai as nilai_tl, x.status as status_tl, x.tanggal as tanggal_tl", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut x");
		$this->db->join("z_audit_eksternal_satker_rekomendasi a", "x.rekomendasi_satker_id = a.id", "LEFT");
		$this->db->join("z_manajemen_auditee b", "a.esselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_eksternal d", "a.eksternal_id = d.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan e", "a.eksternal_temuan_id = e.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi f", "a.rekomendasi_id = f.id", "LEFT");
		$this->db->join("z_notifications g", "x.id = g.kode", "LEFT");
		$this->db->join("z_parameter_tlhp_status_pengajuan h", "x.status = h.status AND h.kategori = 'EKSTERNAL' AND h.deleted = 0", "LEFT");
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		}
		if ($status_tl2 != 'ALL') {
			if ($status_tl2 == 'DONE') {
				$this->db->where("x.status", 11);
			} else {
				$this->db->where("x.status != ", 11);
			}
		}
		if ($eksternal_id != 'ALL') {
			$this->db->where("d.id", $eksternal_id);
		}
		if ($tahun != 'ALL') {
			$this->db->where("d.tahun_audit", $tahun);
		}
		if ($eselon != 'ALL') {
			$this->db->where("a.esselon_id", $eselon);
		} else {
			if ($this->session->userdata('role_id') != 1) {
				if ($this->session->userdata('role_id') != 11) {
					if ($this->session->userdata('role_id') != 12) {
						if ($this->session->userdata('role_id') != 31) {
							if ($this->session->userdata('role_id') != 19) {
								if ($this->session->userdata('role_id') != 35) {
									if ($this->session->userdata('role_id') != 22) {
										if ($this->session->userdata('role_id') != 25) {
											$this->db->where("a.esselon_id IN ($impeselon)");
										}
									}
								}
							}
						}
					}
				}
			}
		}
		if ($satker != 'ALL') {
			$this->db->where("a.satker_id", $satker);
		}
		if ($status != 'ALL') {
			$this->db->where("a.status", $status);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("a.status_bpk", $status_bpk);
		}
		if ($tanggal_tindaklanjut != 'ALL') {
			$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		if ($tanggal_rekonsiliasi != 'ALL') {
			$this->db->where("DATE(x.tanggal_rekonsiliasi) BETWEEN '$tanggal_rekonsiliasi_awal' AND '$tanggal_rekonsiliasi_akhir'");
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->where("e.deleted", 0);
		$this->db->where("f.deleted", 0);
		$this->db->where("x.deleted", 0);
		$this->db->group_by("x.id");
		$this->db->order_by("g.created_on", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_status_tl['ALL'] = 'Pilih Semua';
		$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND deleted = 0 ORDER BY status")->result();
		foreach ($query_status as $row) {
			$list_status_tl[$row->status] = $row->nama;
		}
		Template::set('list_status_tl', $list_status_tl);

		Template::set('tahun', $tahun);
		Template::set('eselon', $eselon);
		Template::set('satker', $satker);
		Template::set('status', $status);
		Template::set('status_bpk', $status_bpk);
		Template::set('status_tl', $status_tl);
		Template::set('status_tl2', $status_tl2);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('tanggal_tindaklanjut', $tanggal_tindaklanjut);
		Template::set('tanggal_rekonsiliasi_awal', $tanggal_rekonsiliasi_awal);
		Template::set('tanggal_rekonsiliasi_akhir', $tanggal_rekonsiliasi_akhir);
		Template::set('tanggal_rekonsiliasi', $tanggal_rekonsiliasi);
		Template::set('toolbar_title', 'Monitoring Tindak Lanjut Satker');
		Template::render('wide_simwas');
	}

	public function tindaklanjut()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');
		$id   = base64_decode($this->uri->segment(4));
		$tabs = $this->input->get('tabs');

		$this->db->select("x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, x.status as status_rekomendasi_satker, x.status_bpk as status_rekomendasi_satker_bpk, x.progress_satker, x.progress_itjen, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.nomor as nomor_temuan, b.nomor_laporan as nomor_temuan_detail,  b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("deleted", 0);
		$this->db->where("rekomendasi_satker_id", $id);
		// $this->db->order_by("tanggal", "DESC");
		// $this->db->order_by("created_on", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rencana_aksi");
		$this->db->where("deleted", 0);
		$this->db->where("rekomendasi_satker_id", $id);
		$this->db->order_by("kategori", "DESC");
		$this->db->order_by("tanggal", "ASC");
		$rencana_aksi = $this->db->get()->result();
		Template::set('rencana_aksi', $rencana_aksi);

		$this->db->select("a.*, b.nama as status_label, b.class_label, c.uraian as uraian_rencana_aksi", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("z_parameter_tlhp_status_pengajuan b", "a.status = b.status AND b.kategori = 'EKSTERNAL' AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_rencana_aksi c", "a.rencana_aksi_id = c.id AND c.deleted = 0", "LEFT");
		$this->db->where("a.rekomendasi_satker_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.tanggal");
		$summary = $this->db->get()->result();
		Template::set('summary', $summary);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$recent_penetapan = $this->db->get()->row();
		Template::set('recent_penetapan', $recent_penetapan);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_kertas_kerja");
		$this->db->where("rekomendasi_satker_id", $id);
		$this->db->where("deleted", 0);
		$kertas_kerja = $this->db->get()->result();
		Template::set('kertas_kerja', $kertas_kerja);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("z_manajemen_auditor c", "b.id = c.users_id", "LEFT");
		$this->db->where("a.tentang", "TINDAKLANJUT EKSTERNAL");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar1 = $this->db->get()->result();

		$this->db->select("a.*, b.display_name, c.foto, c.nama, d.tanggal as tanggal_tl, d.id as tindaklanjut_id", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("z_manajemen_auditor c", "b.id = c.users_id", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut d", "a.kode = d.id AND d.deleted = 0");
		$this->db->where("a.tentang", "DETAIL TINDAKLANJUT EKSTERNAL");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("d.rekomendasi_satker_id", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar2 = $this->db->get()->result();

		$result_komentar = array_merge($komentar1, $komentar2);
		array_multisort(array_column($result_komentar, 'created_on'), SORT_DESC, $result_komentar);
		Template::set('result_komentar', $result_komentar);

		if ($this->session->userdata('role_id') == 1 || $this->auth->user_id() == 157 || $this->auth->user_id() == 131 || $this->auth->user_id() == 582 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$akses_apip = true;
		} else {
			$akses_apip = false;
		}
		Template::set('akses_apip', $akses_apip);

		Template::set('id', $id);
		Template::set('tabs', $tabs);
		Template::set('toolbar_title', 'Detail Bahan Tindak Lanjut');
		Template::render('wide_simwas');
	}

	public function tindaklanjut_renaksi_mapping()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');

		$this->db->select("a.*, b.pic", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.rekomendasi_satker_id = b.id AND b.deleted = 0", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.rencana_aksi NOT IN ('','0')");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		foreach ($result as $row) {
			if (trim($row->rencana_aksi) != '') {
				if ($row->rencana_aksi == '-' || $row->rencana_aksi == '- ') {
				} else {
					if ($row->tanggal_rencana_aksi == '') {
						$tanggal = null;
					} else {
						$tanggal = $row->tanggal_rencana_aksi;
					}

					$data = array(
						'eksternal_id' 			=> $row->eksternal_id,
						'eksternal_temuan_id' 	=> $row->eksternal_temuan_id,
						'rekomendasi_id' 		=> $row->rekomendasi_id,
						'rekomendasi_satker_id' => $row->rekomendasi_satker_id,
						'kategori' 				=> 0,
						'uraian' 				=> $row->rencana_aksi,
						'tanggal' 				=> $tanggal,
						'pic_nama' 				=> $row->pic,
						'status' 				=> 1,
						'created_by'            => $this->auth->user_id(),
						'created_username'      => $this->auth->user_name(),
						'created_on'            => date('Y-m-d H:i:s', time()),
					);
					$rencana_aksi_id = $this->audit_eksternal_rencana_aksi_model->insert($data);
					if ($rencana_aksi_id) {
						$data_tl['rencana_aksi_id'] = $rencana_aksi_id;
						$this->db->where("id", $row->id);
						$this->db->where("rekomendasi_satker_id", $row->rekomendasi_satker_id);
						$this->db->update("z_audit_eksternal_tindak_lanjut", $data_tl);
					}
				}
			}
		}
		die(var_dump($rencana_aksi_id));
	}

	public function sortByCreatedOn($a, $b)
	{
		if ($a->created_on == $b->created_on) {
			return 0;
		}
		return ($a->created_on < $b->created_on) ? -1 : 1;
	}

	public function tindaklanjut_add()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$id 				   = base64_decode($this->uri->segment(5));
		$rencana_aksi_id 	   = $this->input->get('rencana_aksi_id');

		if ($id) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_tindak_lanjut");
			$this->db->where("id", $id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$tanggal = $detail->tanggal;
		} else {
			$tanggal = date('Y-m-d');
		}

		$this->db->select("x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $rekomendasi_satker_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rencana_aksi");
		$this->db->where("deleted", 0);
		$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->order_by("kategori", "DESC");
		$this->db->order_by("tanggal", "ASC");
		$rencana_aksi = $this->db->get()->result();
		$list_rencana_aksi[''] = 'Tidak Ada Rencana Aksi';
		foreach ($rencana_aksi as $row) {
			$list_rencana_aksi[$row->id] = $row->uraian;
		}
		Template::set('list_rencana_aksi', $list_rencana_aksi);

		$this->db->select("a.*, b.display_name", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.rekomendasi_satker_id", $rekomendasi_satker_id);
		if ($id) {
			$this->db->where("a.id !=", $id);
		}
		$this->db->order_by("a.tanggal", "DESC");
		$this->db->order_by("a.created_on", "DESC");
		$tindaklanjut = $this->db->get()->result();
		Template::set('tindaklanjut', $tindaklanjut);

		if ($this->input->post('submit')) {
			$this->save_tindaklanjut();
		}

		if ($rencana_aksi_id == '') {
			$rencana_aksi_id = $detail->rencana_aksi_id;
		}

		Template::set('tanggal', $tanggal);
		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('rencana_aksi_id', $rencana_aksi_id);
		Template::set('toolbar_title', 'Tambah Tindak Lanjut');
		Template::render();
	}

	public function tindaklanjut_add_modal()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$id = base64_decode($this->uri->segment(5));
		if ($id) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_tindak_lanjut");
			$this->db->where("id", $id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$tanggal = $detail->tanggal;
			$tanggal_rencana_aksi = $detail->tanggal_rencana_aksi;
		} else {
			$tanggal = date('Y-m-d');
			$tanggal_rencana_aksi = date('Y-m-d');
		}

		$this->db->select("x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $rekomendasi_satker_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rencana_aksi");
		$this->db->where("deleted", 0);
		$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->order_by("kategori", "DESC");
		$this->db->order_by("tanggal", "ASC");
		$rencana_aksi = $this->db->get()->result();
		$list_rencana_aksi[''] = 'Tidak Ada Rencana Aksi';
		foreach ($rencana_aksi as $row) {
			$list_rencana_aksi[$row->id] = $row->uraian;
		}
		Template::set('list_rencana_aksi', $list_rencana_aksi);

		$this->db->select("a.*, b.display_name", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->order_by("a.tanggal", "DESC");
		$this->db->order_by("a.created_on", "DESC");
		$tindaklanjut = $this->db->get()->result();
		Template::set('tindaklanjut', $tindaklanjut);

		Template::set('tanggal', $tanggal);
		Template::set('tanggal_rencana_aksi', $tanggal_rencana_aksi);
		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('toolbar_title', 'Form Tambah Tindak Lanjut');
		Template::render();
	}

	public function tindaklanjut_form()
	{
		$this->auth->restrict('Tlhp.Eksternal.Tindaklanjut_form');
		if ($this->input->post('submit')) {
			$this->save_tindaklanjut();
		}

		$list_lhp[''] = 'Pilih LHP';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		$list_temuan[''] = 'Pilih Temuan';
		Template::set('list_temuan', $list_temuan);

		$list_rekomendasi['ALL'] = 'Pilih Rekomendasi';
		// $query_rekomendasi = $this->db->query("SELECT a.*, b.kode AS satker FROM z_audit_eksternal_satker_rekomendasi a LEFT JOIN z_manajemen_auditee b ON a.satker_id = b.id WHERE a.deleted = 0 ORDER BY satker")->result();
		// foreach ($query_rekomendasi as $row) { $list_rekomendasi[$row->id] = $row->satker.' - '.$row->rekomendasi_deskripsi; }
		Template::set('list_rekomendasi', $list_rekomendasi);

		$list_rencana_aksi[''] = 'Tidak Ada Rencana Aksi';
		Template::set('list_rencana_aksi', $list_rencana_aksi);

		Template::set('tanggal', date('Y-m-d'));
		Template::set('toolbar_title', 'Form Tambah Tindak Lanjut');
		Template::render();
	}

	public function tindaklanjut_gettemuan()
	{
		$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
		foreach ($query_eselon as $row) {
			$list_eselon[$row->id] = $row->kode;
		}

		foreach ($query_eselon as $row_eselon) {
			$data['union'][] = $row_eselon->id;
		}
		$impeselon = "'" . implode("', '", $data['union']) . "'";

		$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
		$cek_obrik   = $this->audit_eksternal_model->cek_obrik($this->auth->user_id());
		$lhp_id = $this->input->post('lhp_id');
		$this->db->select('a.*');
		$this->db->from('z_audit_eksternal_temuan a');
		$this->db->join('z_audit_eksternal_satker_rekomendasi b', 'a.id = b.eksternal_temuan_id AND b.deleted = 0', 'LEFT');
		$this->db->join("z_manajemen_auditee c", "b.satker_id = c.id", "LEFT");
		$this->db->where('a.eksternal_id', $lhp_id);
		$this->db->where('a.deleted', 0);
		if ($this->session->userdata('role_id') != 1) {
			if ($this->session->userdata('role_id') != 31) {
				if ($this->session->userdata('role_id') != 19) {
					if ($this->session->userdata('role_id') != 35) {
						if ($this->session->userdata('role_id') != 22) {
							if ($this->session->userdata('role_id') != 25) {	
								if ($this->session->userdata('role_id') == 11) {
									$this->db->where('c.esselon_id', $cek_auditee);
								} else if ($this->session->userdata('role_id') == 12) {
									$this->db->where('c.id', $cek_obrik);
								} else {
									$this->db->where("c.esselon_id IN ($impeselon)");
								}
							}
						}
					}
				}
			}
		}
		$this->db->order_by('a.nomor', 'ASC');
		$this->db->group_by('a.id');
		$data =  $this->db->get()->result();
		die(json_encode($data));
	}

	public function tindaklanjut_getrekomendasi()
	{
		$temuan_id = $this->input->post('temuan_id');

		if ($this->session->userdata('role_id') != 1) {
			if ($this->session->userdata('role_id') == 11) {
				$eselon_id = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
			} else if ($this->session->userdata('role_id') == 12) {
				$satker_id   = $this->audit_eksternal_model->cek_obrik($this->auth->user_id());
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$this->db->select('a.*, b.kode as kode_eselon');
		$this->db->from('z_audit_eksternal_satker_rekomendasi a');
		$this->db->join('z_manajemen_auditee b', 'a.esselon_id = b.id', 'LEFT');
		$this->db->where('a.eksternal_temuan_id', $temuan_id);
		$this->db->where('a.deleted', 0);
		$this->db->where('a.rekomendasi_deskripsi IS NOT NULL', null, false);
        $this->db->where("a.rekomendasi_deskripsi !=", "");
		if ($this->session->userdata('role_id') != 1) {
			if ($this->session->userdata('role_id') != 31) {
				if ($this->session->userdata('role_id') != 19) {
					if ($this->session->userdata('role_id') != 35) {
						if ($this->session->userdata('role_id') != 22) {
							if ($this->session->userdata('role_id') != 25) {
								if ($this->session->userdata('role_id') == 11) {
									$this->db->where("a.esselon_id = '$eselon_id'");
								} else if ($this->session->userdata('role_id') == 12) {
									$this->db->where("a.satker_id = '$satker_id'");
								} else {
									$this->db->where("a.esselon_id IN ($impeselon)");
								}
							}
						}
					}
				}
			}
		}
		$this->db->order_by("a.nomor", "ASC");
		$data =  $this->db->get()->result();
		die(json_encode($data));
	}

	public function tindaklanjut_getrencanaaksi()
	{
		$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rencana_aksi");
		$this->db->where("deleted", 0);
		$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->order_by("kategori", "DESC");
		$this->db->order_by("tanggal", "ASC");
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function tindaklanjut_getresult()
	{
		$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');

		$this->db->select("x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $rekomendasi_satker_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.display_name", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->order_by("a.tanggal", "DESC");
		$this->db->order_by("a.created_on", "DESC");
		$tindaklanjut = $this->db->get()->result();
		Template::set('tindaklanjut', $tindaklanjut);
		Template::render();
	}

	public function save_tindaklanjut()
    {
        // $this->auth->restrict('Tlhp.Eksternal.Lhp');
        $id                    = $this->input->post('id');
        $deskripsi             = $this->input->post('deskripsi');
        $rencana_aksi_id       = $this->input->post('rencana_aksi_id');
        $currency              = $this->input->post('currency');
        $tanggal               = $this->input->post('tanggal');
        $rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
        $keterangan_lampiran   = $this->input->post('keterangan_lampiran');

        // --- NORMALISASI NILAI & PROGRESS (MENDUKUNG DESIMAL BELAKANG KOMA) ---
        $raw_nilai    = trim((string) $this->input->post('nilai'));
        $raw_progress = trim((string) $this->input->post('progress_satker'));

        if ($raw_nilai === '') {
            $nilai = 0;
        } elseif (strpos($raw_nilai, ',') !== false) {
            // Format Indonesia (misal: 1.250.000,50) -> hapus titik ribuan, ubah koma jadi titik desimal
            $nilai_bersih = str_replace('.', '', $raw_nilai);
            $nilai_bersih = str_replace(',', '.', $nilai_bersih);
            $nilai        = (float) $nilai_bersih;
        } elseif (substr_count($raw_nilai, '.') > 1) {
            // Jika ada lebih dari 1 titik tanpa koma (misal: 1.250.000) -> itu titik ribuan
            $nilai = (float) str_replace('.', '', $raw_nilai);
        } else {
            // Jika hanya 1 titik (misal: 1.000 dari mask atau 1250000.50 dari DB)
            // Cek jika 3 digit di belakang titik dan tidak ada koma, hapus titik ribuan
            if (preg_match('/^\d{1,3}\.\d{3}$/', $raw_nilai)) {
                $nilai = (float) str_replace('.', '', $raw_nilai);
            } else {
                $nilai = (float) $raw_nilai;
            }
        }

        $progress_satker = $raw_progress !== '' ? (float) str_replace(',', '.', $raw_progress) : 0;
        // ----------------------------------------------------------------------

        $this->db->select("*", false);
        $this->db->from("z_audit_eksternal_rencana_aksi");
        $this->db->where("id", $rencana_aksi_id);
        $cek_rencana_aksi = $this->db->get()->row();
        if ($cek_rencana_aksi) {
            $rencana_aksi         = $cek_rencana_aksi->uraian;
            $rencana_aksi_id      = $cek_rencana_aksi->id;
            $rencana_aksi_tanggal = $cek_rencana_aksi->tanggal;
        } else {
            $rencana_aksi         = null;
            $rencana_aksi_id      = 0;
            $rencana_aksi_tanggal = null;
        }

        $this->db->select("*", false);
        $this->db->from("z_audit_eksternal_satker_rekomendasi");
        $this->db->where("id", $rekomendasi_satker_id);
        $cek_rekomendasi = $this->db->get()->row();
        if ($cek_rekomendasi) {
            if ($tanggal == '') {
                $tanggal = null;
            }
            $data = array(
                "eksternal_id"          => $cek_rekomendasi->eksternal_id,
                "eksternal_temuan_id"   => $cek_rekomendasi->eksternal_temuan_id,
                "rekomendasi_id"        => $cek_rekomendasi->rekomendasi_id,
                "rekomendasi_satker_id" => $rekomendasi_satker_id,
                "deskripsi"             => $deskripsi,
                "rencana_aksi"          => $rencana_aksi,
                "rencana_aksi_id"       => $rencana_aksi_id,
                "tanggal_rencana_aksi"  => $rencana_aksi_tanggal,
                "currency"              => $currency,
                "nilai"                 => $nilai,
                "belum_tl_itjen"        => $nilai,
                "belum_tl_bpk"          => $nilai,
                "tanggal"               => $tanggal,
                "progress_satker"       => $progress_satker,
            );

            if ($id != '') {
                $data['modified_by']       = $this->auth->user_id();
                $data['modified_username'] = $this->auth->user_name();
                $data['modified_on']       = date('Y-m-d H:i:s', time());
                $this->db->where("id", $id);
                $hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
                if ($hasil) {
                    if ($progress_satker > 0) {
                        $this->update_persentase_penyelesaian_tl('satker', $rekomendasi_satker_id, $progress_satker);
                    }

                    Template::set_message('Berhasil Merubah Tindak Lanjut', 'success');
                    Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $id);
                } else {
                    Template::set_message('Gagal Merubah Tindak Lanjut', 'error');
                    Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $id);
                }
            } else {
                if ($this->auth->role_id() == 11 || $this->auth->role_id() == 36) {
                    $data['status'] = 3;
                }
                $data['created_by']       = $this->auth->user_id();
                $data['created_username'] = $this->auth->user_name();
                $data['created_on']       = date('Y-m-d H:i:s', time());
                $hasil = $this->audit_eksternal_tindak_lanjut_model->insert($data);
                if ($hasil) {
                    if ($progress_satker > 0) {
                        $this->update_persentase_penyelesaian_tl('satker', $rekomendasi_satker_id, $progress_satker);
                    }

                    $uploaddir  = './uploads/lampiran/tlhp/';
                    $fileStatus = false;

                    $config = array(
                        'upload_path'   => $uploaddir,
                        'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
                        'remove_spaces' => FALSE,
                        'overwrite'     => TRUE,
                    );
                    $this->load->library('upload', $config);
                    $files = array();
                    if (!empty($_FILES['files']['error'])) {
                        foreach ($_FILES['files']['error'] as $key => $error) {
                            if ($error == UPLOAD_ERR_OK) {
                                $_FILES['files[]']['name']     = $_FILES['files']['name'][$key];
                                $_FILES['files[]']['type']     = $_FILES['files']['type'][$key];
                                $_FILES['files[]']['tmp_name'] = $_FILES['files']['tmp_name'][$key];
                                $_FILES['files[]']['error']    = $_FILES['files']['error'][$key];
                                $_FILES['files[]']['size']     = $_FILES['files']['size'][$key];
                                $nama_file                     = time() . '_' . $_FILES['files']["name"][$key];
                                $size_file                     = $_FILES['files']['size'][$key];
                                $ext_file                      = pathinfo($nama_file, PATHINFO_EXTENSION);
                                $files[]                       = $nama_file;
                                $config['file_name']           = $nama_file;
                                $this->upload->initialize($config);

                                if ($this->upload->do_upload('files[]')) {
                                    $upload = $this->upload->data();
                                    $file_path = $upload['full_path'];
                                    $result_file = check_file_content($file_path);
                                    if ($result_file['status']) {
                                        $fileStatus = true;
                                    } else {
                                        $fileStatus = false;
                                        $error = array('error' => $result_file['error']);
                                        unlink($file_path);
                                    }
                                    if ($fileStatus) {
                                        $data_lampiran = array(
                                            "kode"       => $hasil,
                                            "kategori"   => 'TINDAKLANJUT',
                                            "keterangan" => $keterangan_lampiran,
                                        );
                                        $data_lampiran['file_pendukung']   = $upload['file_name'];
                                        $data_lampiran['file_ukuran']      = $size_file;
                                        $data_lampiran['file_tipe']        = strtolower($ext_file);
                                        $data_lampiran['created_by']       = $this->auth->user_id();
                                        $data_lampiran['created_username'] = $this->auth->user_name();
                                        $data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
                                        $this->audit_eksternal_lampiran_model->insert($data_lampiran);
                                    }
                                }
                            }
                        }
                    }

                    if ($cek_rekomendasi->status == 2) {
                        $status_itjen       = $cek_rekomendasi->status;
                        $belum_sesuai_itjen = (float) $cek_rekomendasi->belum_sesuai_itjen;

                        if ($belum_sesuai_itjen > 0) {
                            $data_tl_itjen['belum_tl_itjen']     = 0;
                            $data_tl_itjen['belum_sesuai_itjen'] = $belum_sesuai_itjen;
                        }

                        $data_tl_itjen['status_itjen'] = $status_itjen;
                        $this->db->where("id", $hasil);
                        $this->db->update("z_audit_eksternal_tindak_lanjut", $data_tl_itjen);
                    } else {
                        $status_itjen = $cek_rekomendasi->status;
                    }

                    if ($cek_rekomendasi->status_bpk == 2) {
                        $status_bpk       = $cek_rekomendasi->status_bpk;
                        $belum_sesuai_bpk = (float) $cek_rekomendasi->belum_sesuai_bpk;

                        if ($belum_sesuai_bpk > 0) {
                            $data_tl_bpk['belum_tl_bpk']     = 0;
                            $data_tl_bpk['belum_sesuai_bpk'] = $belum_sesuai_bpk;
                        }

                        $data_tl_bpk['status_bpk'] = $status_bpk;
                        $this->db->where("id", $hasil);
                        $this->db->update("z_audit_eksternal_tindak_lanjut", $data_tl_bpk);
                    } else {
                        $status_bpk = $cek_rekomendasi->status_bpk;
                    }

                    $this->update_status_rekomendasi_satker($rekomendasi_satker_id, $status_itjen);
                    $this->update_status_rekomendasi_satker_bpk($rekomendasi_satker_id, $status_bpk);

                    if ($this->auth->role_id() == 11 || $this->auth->role_id() == 36) {
                        Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($hasil), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah diverifikasi oleh PIC'), base64_encode(''));
                    } else {
                        Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($hasil), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah ditambahkan'), base64_encode(''));
                    }

                    Template::set_message('Berhasil Menambahkan Tindak Lanjut', 'success');
                    Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $hasil);
                } else {
                    Template::set_message('Gagal Menambahkan Tindak Lanjut', 'error');
                    Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
                }
            }
        } else {
            Template::set_message('Gagal Menambahkan Tindak Lanjut (Rekomendasi tidak tersedia)', 'error');
            Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
        }
    }

	public function save_tindaklanjut_verifikasi()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id                    = $this->input->post('id'); // Ini adalah $tindaklanjut_id
		$deskripsi             = $this->input->post('deskripsi');
		$rencana_aksi_id       = $this->input->post('rencana_aksi_id');
		$currency              = $this->input->post('currency');
		$nilai                 = (float) $this->input->post('nilai');
		$tanggal               = $this->input->post('tanggal');
		$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
		$keterangan_lampiran   = $this->input->post('keterangan_lampiran');
		$pengajuan             = $this->input->post('pengajuan');
		$catatan               = $this->input->post('catatan');

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rencana_aksi");
		$this->db->where("id", $rencana_aksi_id);
		$cek_rencana_aksi = $this->db->get()->row();
		if ($cek_rencana_aksi) {
			$rencana_aksi         = $cek_rencana_aksi->uraian;
			$rencana_aksi_id      = $cek_rencana_aksi->id;
			$rencana_aksi_tanggal = $cek_rencana_aksi->tanggal;
		} else {
			$rencana_aksi         = null;
			$rencana_aksi_id      = 0;
			$rencana_aksi_tanggal = null;
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("id", $rekomendasi_satker_id);
		$cek_rekomendasi = $this->db->get()->row();
		
		if ($cek_rekomendasi) {
			if ($tanggal == '') {
				$tanggal = null;
			} else {
				$tanggal = $tanggal;
			}
			$data = array(
				"eksternal_id"          => $cek_rekomendasi->eksternal_id,
				"eksternal_temuan_id"   => $cek_rekomendasi->eksternal_temuan_id,
				"rekomendasi_id"        => $cek_rekomendasi->rekomendasi_id,
				"rekomendasi_satker_id" => $rekomendasi_satker_id,
			);

			if (trim($deskripsi) != '') {
				$data['deskripsi'] = $deskripsi;
			}
			if (trim($rencana_aksi) != '') {
				$data['rencana_aksi'] = $rencana_aksi;
			}
			if (trim($rencana_aksi_id) != '') {
				$data['rencana_aksi_id'] = $rencana_aksi_id;
			}
			if (trim($tanggal_rencana_aksi) != '') {
				$data['tanggal_rencana_aksi'] = $tanggal_rencana_aksi;
			}
			if (trim($currency) != '') {
				$data['currency'] = $currency;
			}
			if (trim($nilai) != '') {
				$data['nilai'] = $nilai;
				$data['belum_tl_itjen'] = $nilai;
				$data['belum_tl_bpk'] = $nilai;
			}
			if (trim($tanggal) != '') {
				$data['tanggal'] = $tanggal;
			}

			if ($id != '') {
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$this->db->update("z_audit_eksternal_tindak_lanjut", $data);

				// ==============================================================
				// MULTIPLE UPLOAD LAMPIRAN APIP
				// ==============================================================
				$uploaddir  = './uploads/lampiran/tlhp/';
				$config = array(
					'upload_path'   => $uploaddir,
					'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
					'remove_spaces' => FALSE,
					'overwrite'     => TRUE,
				);
				$this->load->library('upload');

				// Cek apakah ada file yang dipilih dalam array files_apip[]
				if (isset($_FILES['files_apip']['name']) && !empty($_FILES['files_apip']['name'][0])) {
					$files_count = count($_FILES['files_apip']['name']);
					for ($i = 0; $i < $files_count; $i++) {
						$_FILES['file']['name']     = $_FILES['files_apip']['name'][$i];
						$_FILES['file']['type']     = $_FILES['files_apip']['type'][$i];
						$_FILES['file']['tmp_name'] = $_FILES['files_apip']['tmp_name'][$i];
						$_FILES['file']['error']    = $_FILES['files_apip']['error'][$i];
						$_FILES['file']['size']     = $_FILES['files_apip']['size'][$i];

						$nama_file = time() . '_' . $_FILES['file']["name"];
						$size_file = $_FILES['file']['size'];
						$ext_file  = pathinfo($nama_file, PATHINFO_EXTENSION);
						
						$config['file_name'] = $nama_file;
						$this->upload->initialize($config);

						if ($this->upload->do_upload('file')) {
							$uploadData = $this->upload->data();
							
							// Insert ke tabel lampiran
							$data_lampiran = array(
								"kode"             => $id, // ID Tindak Lanjut
								"kategori"         => 'VERIFIKASI_TL',
								"keterangan"       => $catatan,
								"file_pendukung"   => $uploadData['file_name'],
								"file_ukuran"      => $size_file,
								"file_tipe"        => strtolower($ext_file),
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time())
							);
							$this->audit_eksternal_lampiran_model->insert($data_lampiran);
						}
					}
				}
				// ==============================================================
			}
			$return = true;
		} else {
			$return = false;
		}

		return $return;
	}

	public function save_tindaklanjut_modal()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id        			   = $this->input->post('id');
		$deskripsi 			   = $this->input->post('deskripsi');
		$rencana_aksi_id 	   = $this->input->post('rencana_aksi_id');
		$progress_satker 	   = $this->input->post('progress_satker');
		$currency  			   = $this->input->post('currency');
		$nilai      		   = (float) $this->input->post('nilai');
		$tanggal   			   = $this->input->post('tanggal');
		$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
		$keterangan_lampiran   = $this->input->post('keterangan_lampiran');
		$pengajuan   		   = $this->input->post('pengajuan');

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rencana_aksi");
		$this->db->where("id", $rencana_aksi_id);
		$cek_rencana_aksi = $this->db->get()->row();
		if ($cek_rencana_aksi) {
			$rencana_aksi 		  = $cek_rencana_aksi->uraian;
			$rencana_aksi_id 	  = $cek_rencana_aksi->id;
			$rencana_aksi_tanggal = $cek_rencana_aksi->tanggal;
		} else {
			$rencana_aksi 		  = null;
			$rencana_aksi_id 	  = 0;
			$rencana_aksi_tanggal = null;
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("id", $rekomendasi_satker_id);
		$cek_rekomendasi = $this->db->get()->row();
		if ($cek_rekomendasi) {
			if ($tanggal == '') {
				$tanggal = null;
			} else {
				$tanggal = $tanggal;
			}
			if ($progress_satker == '') {
				$progress_satker = 0;
			}
			$data = array(
				"eksternal_id"	        => $cek_rekomendasi->eksternal_id,
				"eksternal_temuan_id"	=> $cek_rekomendasi->eksternal_temuan_id,
				"rekomendasi_id"	    => $cek_rekomendasi->rekomendasi_id,
				"rekomendasi_satker_id"	=> $rekomendasi_satker_id,
			);

			if (trim($deskripsi) != '') {
				$data['deskripsi'] = $deskripsi;
			}
			if (trim($rencana_aksi) != '') {
				$data['rencana_aksi'] = $rencana_aksi;
			}
			if (trim($rencana_aksi_id) != '') {
				$data['rencana_aksi_id'] = $rencana_aksi_id;
			}
			if (trim($tanggal_rencana_aksi) != '') {
				$data['tanggal_rencana_aksi'] = $tanggal_rencana_aksi;
			}
			if (trim($currency) != '') {
				$data['currency'] = $currency;
			}
			if (trim($nilai) != '') {
				$data['nilai'] = $nilai;
			}
			if (trim($nilai) != '') {
				$data['belum_tl_itjen'] = $nilai;
			}
			if (trim($nilai) != '') {
				$data['belum_tl_bpk'] = $nilai;
			}
			if (trim($tanggal) != '') {
				$data['tanggal'] = $tanggal;
			}
			if (trim($progress_satker) != '') {
				$data['progress_satker'] = $progress_satker;
			}

			if ($id != '') {
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$this->db->update("z_audit_eksternal_tindak_lanjut", $data);

				if ($progress_satker > 0) {
					$this->update_persentase_penyelesaian_tl('satker', $rekomendasi_satker_id, $progress_satker);
				}
			} else {
				if ($this->auth->role_id() == 11 || $this->auth->role_id() == 36) {
					$data['status'] = 3;
				} else {
					if ($pengajuan != 0) {
						$data['status'] = 1;
					}
				}

				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_eksternal_tindak_lanjut_model->insert($data);
				if ($hasil) {
					if ($progress_satker > 0) {
						$this->update_persentase_penyelesaian_tl('satker', $rekomendasi_satker_id, $progress_satker);
					}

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
										"kode"       => $hasil,
										"kategori"   => 'TINDAKLANJUT',
										"keterangan" => $keterangan_lampiran,
									);
									$data_lampiran['file_pendukung']   = $upload['file_name'];
									$data_lampiran['file_ukuran']      = $size_file;
									$data_lampiran['file_tipe']        = strtolower($ext_file);
									$data_lampiran['created_by']       = $this->auth->user_id();
									$data_lampiran['created_username'] = $this->auth->user_name();
									$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
									$hasil_lampiran = $this->audit_eksternal_lampiran_model->insert($data_lampiran);

									if (strlen($upload['file_name']) <= 40) {
										$filename = $upload['file_name'];
									} else {
										$y = substr($upload['file_name'], 0, 40) . '...';
										$filename = $y;
									}

									if (strtolower($ext_file) == 'png' || strtolower($ext_file) == 'jpg' || strtolower($ext_file) == 'jpeg' || strtolower($ext_file) == 'pdf') {
										$open_file = 'class="open_file" style="color:#007bff"';
									} else {
										$open_file = 'href="' . base_url() . 'uploads/lampiran/tlhp/' . $upload['file_name'] . '" target="_blank" ';
									}

									$lampiran[] = array(
										'tl_id'    		 	  => $hasil,
										'lampiran_id'    	  => $hasil_lampiran,
										'file_pendukung_sort' => $filename,
										'file_pendukung_long' => $upload['file_name'],
										'open_file' 		  => $open_file,
										'file_tipe' 	      => strtolower($ext_file),
									);
								}
							}
						}
					}

					if ($cek_rekomendasi->status == 2) {
						$status_itjen 		= $cek_rekomendasi->status;
						$belum_sesuai_itjen = $cek_rekomendasi->belum_sesuai_itjen * 1;

						if ($belum_sesuai_itjen > 0) {
							$data_tl_itjen['belum_tl_itjen'] 	 = 0;
							$data_tl_itjen['belum_sesuai_itjen'] = $belum_sesuai_itjen;
						}

						$data_tl_itjen['status_itjen'] = $status_itjen;
						$this->db->where("id", $hasil);
						$this->db->update("z_audit_eksternal_tindak_lanjut", $data_tl_itjen);
					} else {
						$status_itjen = $cek_rekomendasi->status;
					}

					if ($cek_rekomendasi->status_bpk == 2) {
						$status_bpk 	  = $cek_rekomendasi->status_bpk;
						$belum_sesuai_bpk = $cek_rekomendasi->belum_sesuai_bpk * 1;

						if ($belum_sesuai_bpk > 0) {
							$data_tl_bpk['belum_tl_bpk'] 	 = 0;
							$data_tl_bpk['belum_sesuai_bpk'] = $belum_sesuai_bpk;
						}

						$data_tl_bpk['status_bpk'] = $status_bpk;
						$this->db->where("id", $hasil);
						$this->db->update("z_audit_eksternal_tindak_lanjut", $data_tl_bpk);
					} else {
						$status_bpk = $cek_rekomendasi->status_bpk;
					}

					$this->update_status_rekomendasi_satker($rekomendasi_satker_id, $status_itjen);
					$this->update_status_rekomendasi_satker_bpk($rekomendasi_satker_id, $status_bpk);

					if ($this->auth->role_id() == 11 || $this->auth->role_id() == 36) {
						Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($hasil), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah diverifikasi oleh PIC'), base64_encode(''));
					} else {
						Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($hasil), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah ditambahkan'), base64_encode(''));
					}

					$html_lampiran = '';
					for ($i = 0; $i < COUNT($lampiran); $i++) {
						$html_lampiran .= '<span id="space-lampiran-' . $lampiran[$i]['lampiran_id'] . '">
						<i class="fa fa-paperclip"></i> <a ' . $lampiran[$i]['open_file'] . ' id="' . $lampiran[$i]['lampiran_id'] . '" title="' . $lampiran[$i]['file_pendukung_long'] . '">' . $lampiran[$i]['file_pendukung_sort'] . '</a> <i class="fa fa-trash-alt bounce delete-file hapus_lampiran_' . $lampiran[$i]['tl_id'] . '" id="' . $lampiran[$i]['lampiran_id'] . '" title="Hapus Lampiran" style="color: #dc3a4a;float: right;margin-top: 5px;display: none;"></i>
						<br>
						</span>';
					}
					//return
					$data = array(
						'tl_id' 		  => $hasil,
						'tl_tanggal' 	  => tanggal($tanggal),
						'tl_deskripsi'    => strip_tags($deskripsi),
						'tl_nilai'        => $nilai * 1,
						'result_lampiran' => $html_lampiran,
					);

					if ($cek_rekomendasi->status == 2) {
						$belum_sesuai_itjen = $cek_rekomendasi->belum_sesuai_itjen * 1;
						if ($belum_sesuai_itjen > 0) {
							$data['belum_tl_itjen'] 	= 0;
							$data['belum_sesuai_itjen'] = $belum_sesuai_itjen;
						} else {
							$data['belum_tl_itjen'] 	= $nilai * 1;
							$data['belum_sesuai_itjen'] = 0;
						}
						$data['status_itjen'] = $cek_rekomendasi->status;
					} else {
						$data['belum_tl_itjen'] 	= $nilai * 1;
						$data['belum_sesuai_itjen'] = 0;
						$data['status_itjen'] 	    = $cek_rekomendasi->status;
					}

					if ($cek_rekomendasi->status_bpk == 2) {
						$belum_sesuai_bpk = $cek_rekomendasi->belum_sesuai_bpk * 1;
						if ($belum_sesuai_bpk > 0) {
							$data['belum_tl_bpk'] 	  = 0;
							$data['belum_sesuai_bpk'] = $belum_sesuai_bpk;
						} else {
							$data['belum_tl_bpk'] 	  = $nilai * 1;
							$data['belum_sesuai_bpk'] = 0;
						}
						$data['status_bpk'] = $cek_rekomendasi->status_bpk;
					} else {
						$data['belum_tl_bpk'] 	  = $nilai * 1;
						$data['belum_sesuai_bpk'] = 0;
						$data['status_bpk']       = $cek_rekomendasi->status_bpk;
					}

					$result['data']   = $data;
					$result['status'] = 'success';
					$result['msg']    = 'Berhasil Menambahkan Tindak Lanjut';
				} else {
					$result['status'] = 'error';
					$result['msg']    = 'Gagal Menambahkan Tindak Lanjut';
				}
			}
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Gagal Menambahkan Tindak Lanjut (Rekomendasi tidak tersedia)';
			}

			if ($id != '') {
				return true;
			} else {
				die(json_encode($result));
			}
		}

		public function save_tindaklanjut_status_itjen()
		{
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$penetapan_itjen 	   = $this->input->post('penetapan_itjen');
			$penetapan_verifikasi  = $this->input->post('penetapan_verifikasi');
			$catatan_itjen 		   = $this->input->post('catatan');
			$status 			   = $this->input->post('status');
			$progress_satker 	   = $this->input->post('progress_satker');
			$progress_itjen 	   = $this->input->post('progress_itjen');
			
			$sesuai                = (float)$this->input->post('sesuai');
			$belum_sesuai          = (float)$this->input->post('belum_sesuai');
			$belum_tl              = (float)$this->input->post('belum_tl');
			$tidak_dapat_tl        = (float)$this->input->post('tidak_dapat_tl');

			if ($progress_satker == '') {
				$progress_satker = 0;
			}
			if ($progress_itjen == '') {
				$progress_itjen = 0;
			}

			$data = array(
				'status_itjen'            => $status,
				'catatan_itjen'           => $catatan_itjen,
				'sesuai_itjen'            => $sesuai,
				'belum_sesuai_itjen'      => $belum_sesuai,
				'belum_tl_itjen'          => $belum_tl,
				'tidak_dapat_tl_itjen'    => $tidak_dapat_tl,
				'progress_satker'    	  => $progress_satker,
				'progress_itjen'    	  => $progress_itjen,
				'tanggal_penetapan_itjen' => date('Y-m-d'),
				'modified_by'             => $this->auth->user_id(),
				'modified_username'       => $this->auth->user_name(),
				'modified_on'             => date('Y-m-d H:i:s', time()),
			);

			if ($penetapan_itjen == 0) {
				$data['penetapan_itjen'] = 1;
				$data['status'] 	     = 8;

				$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut/' . $rekomendasi_satker_id;
				if ($penetapan_verifikasi == 1) {
					if (trim(base64_decode($catatan_itjen)) != '') {
						Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status tindak lanjut telah di verifikasi dan ditetapkan oleh APIP' . ' (' . $catatan_itjen . ')'), base64_encode($url));
					} else {
						Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status tindak lanjut telah di verifikasi dan ditetapkan oleh APIP'), base64_encode($url));
					}
				} else {
					if (trim(base64_decode($catatan_itjen)) != '') {
						Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status tindak lanjut telah ditetapkan oleh APIP' . ' (' . $catatan_itjen . ')'), base64_encode($url));
					} else {
						Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status tindak lanjut telah ditetapkan oleh APIP'), base64_encode($url));
					}
				}
			}

			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
			if ($hasil) {
				if ($progress_satker > 0) {
					$this->update_persentase_penyelesaian_tl('satker', $rekomendasi_satker_id, $progress_satker);
				}
				if ($progress_itjen > 0) {
					$this->update_persentase_penyelesaian_tl('itjen', $rekomendasi_satker_id, $progress_itjen);
				}

				$this->db->select("SUM(sesuai_itjen) as sesuai_itjen, SUM(belum_sesuai_itjen) as belum_sesuai_itjen, SUM(belum_tl_itjen) as belum_tl_itjen, SUM(tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(sesuai_bpk) as sesuai_bpk, SUM(belum_sesuai_bpk) as belum_sesuai_bpk, SUM(belum_tl_bpk) as belum_tl_bpk, SUM(tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
				$this->db->from("z_audit_eksternal_tindak_lanjut");
				$this->db->where("deleted", 0);
				$this->db->where("rekomendasi_satker_id=", $rekomendasi_satker_id);
				$this->db->where("id !=", $id);
				$cek_tl = $this->db->get()->row();
				if ($cek_tl) {
					$sesuai_rekomendasi_itjen = $cek_tl->sesuai_itjen * 1;
				} else {
					$sesuai_rekomendasi_itjen = 0;
				}

				$sesuai_itjen = $sesuai + $sesuai_rekomendasi_itjen;

				$data_rekomendasi = array(
					"sesuai_itjen"		   => $sesuai_itjen,
					"belum_sesuai_itjen"   => $belum_sesuai,
					"belum_tl_itjen"	   => $belum_tl,
					"tidak_dapat_tl_itjen" => $tidak_dapat_tl,
					"modified_by"          => $this->auth->user_id(),
					"modified_username"    => $this->auth->user_name(),
					"modified_on"          => date('Y-m-d H:i:s', time()),
				);
				$this->db->where("id", $rekomendasi_satker_id);
				$hasil_rekomendasi = $this->db->update("z_audit_eksternal_satker_rekomendasi", $data_rekomendasi);
				if ($hasil_rekomendasi) {
					$this->update_status_rekomendasi_satker($rekomendasi_satker_id, $status);
					Template::set_message('Status tindak lanjut berhasil di tetapkan', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				} else {
					Template::set_message('Status tindak lanjut gagal di tetapkan, Silahkan Dicoba Kembali', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
				}
			} else {
				Template::set_message('Status tindak lanjut gagal di tetapkan, Silahkan Dicoba Kembali', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
			}
		}

		//old
		public function tindaklanjut_pengajuan()
		{
			$this->auth->restrict('Tlhp.Eksternal.Pemantauan');

			$id = $this->input->post('id');
			$data = array(
				'status_pic'        => '3',
				'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Tindak lanjut berhasil di ajukan';
			$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut_pengajuan_itjen/' . $id;
			Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut berhasil diajukan'), base64_encode($url));
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Tindak lanjut gagal di ajukan';
		}
		die(json_encode($result));
	}

	//new
	public function tindaklanjut_bypass_status()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');

		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$tindaklanjut_id 	   = base64_decode($this->uri->segment(5));

		if ($this->input->post('submit')) {
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$tindaklanjut_id       = $this->input->post('tindaklanjut_id');
			$status                = $this->input->post('status');
			$status_lama 		   = $this->input->post('status_lama');
			$status_baru 		   = $this->input->post('status_baru');
			
			$data = array(
				'status'        	=> $status,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);

			if ($status == 1 || $status == 2 || $status == 3 || $status == 4 || $status == 5 || $status == 6 || $status == 7) {
				$data['penetapan_itjen'] = 0;
			}
			$this->db->where("id", $tindaklanjut_id);
			$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
			if ($hasil) {
				$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut_pengajuan_detail/' . $tindaklanjut_id;
				Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($tindaklanjut_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT BYPASS'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Status pengajuan tindak lanjut telah di bypass dari asalnya status : '.$status_lama.' menjadi status : '.$status_baru), base64_encode($url));

				Template::set_message('Status tindaklanjut berhasil di by pass', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
			} else {
				Template::set_message('Status tindaklanjut gagal di by pass', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
			}
		}

		$list_status[''] = 'Pilih Status';
		$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND deleted = 0 ORDER BY status")->result();
		foreach ($query_status as $row) {
			$list_status[$row->status] = $row->nama;
		}
		Template::set('list_status', $list_status);

		$this->db->select("a.*, b.nama as status_nama", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("z_parameter_tlhp_status_pengajuan b","a.status = b.status AND b.deleted = 0 AND b.kategori = 'EKSTERNAL'","LEFT");
		$this->db->where("a.id", $tindaklanjut_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		Template::set('tindaklanjut_id', $tindaklanjut_id);
		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('toolbar_title', 'By Pass Status TL');
		Template::render();
	}

	public function tindaklanjut_bypass_persentase()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');

		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$tindaklanjut_id 	   = base64_decode($this->uri->segment(5));

		if ($this->input->post('submit')) {
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$tindaklanjut_id       = $this->input->post('tindaklanjut_id');
			$progress_satker       = $this->input->post('progress_satker');
			$progress_itjen        = $this->input->post('progress_itjen');

			if ($progress_satker == '') {
				$progress_satker = 0;
			}
			if ($progress_itjen == '') {
				$progress_itjen = 0;
			}

			$data = array(
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);
			if ($progress_satker > 0) {
				$data['progress_satker'] = $progress_satker;
			}
			if ($progress_itjen > 0) {
				$data['progress_itjen'] = $progress_itjen;
			}
			$this->db->where("id", $tindaklanjut_id);
			$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
			if ($hasil) {
				if ($progress_satker > 0) {
					$this->update_persentase_penyelesaian_tl('satker', $rekomendasi_satker_id, $progress_satker);
				}
				if ($progress_itjen > 0) {
					$this->update_persentase_penyelesaian_tl('itjen', $rekomendasi_satker_id, $progress_itjen);
				}

				Template::set_message('Persentase tindaklanjut berhasil di by pass', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
			} else {
				Template::set_message('Persentase tindaklanjut gagal di by pass', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
			}
		}

		$list_status[''] = 'Pilih Status';
		$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND deleted = 0 ORDER BY status")->result();
		foreach ($query_status as $row) {
			$list_status[$row->status] = $row->nama;
		}
		Template::set('list_status', $list_status);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("id", $tindaklanjut_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		Template::set('tindaklanjut_id', $tindaklanjut_id);
		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('toolbar_title', 'By Pass Persentase TL');
		Template::render();
	}

	public function tindaklanjut_pengajuan_satker()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');
		$id = $this->input->post('id');
		$data = array(
			'status'        	=> '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Tindak lanjut berhasil di ajukan';
			$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut_pengajuan_itjen/' . $id;
			Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode('Tindak lanjut telah diajukan oleh SATKER'), base64_encode($url));
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Tindak lanjut gagal di ajukan';
		}
		die(json_encode($result));
	}

	public function tindaklanjut_upload()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');

		if ($this->input->post('upload')) {
			$id                      = $this->input->post('id');
			$rekomendasi_satker_id   = $this->input->post('rekomendasi_satker_id');
			$tindaklanjut_id         = $this->input->post('tindaklanjut_id');
			$keterangan              = $this->input->post('keterangan');
			$uploaddir               = './uploads/lampiran/tlhp/';
			$fileStatus              = false;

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
								"kode"       => $tindaklanjut_id,
								"kategori"   => 'TINDAKLANJUT',
								"keterangan" => $keterangan,
							);
							$data['file_pendukung']   = $upload['file_name'];
							$data['file_ukuran']      = $size_file;
							$data['file_tipe']        = strtolower($ext_file);
							$data['created_by']       = $this->auth->user_id();
							$data['created_username'] = $this->auth->user_name();
							$data['created_on']       = date('Y-m-d H:i:s', time());
							$this->audit_eksternal_lampiran_model->insert($data);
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
	}

	public function tindaklanjut_upload_verifikator()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$tindaklanjut_id       = base64_decode($this->uri->segment(5));
		$lampiran_id           = base64_decode($this->uri->segment(6));

		$detail = $this->audit_eksternal_lampiran_model->find($lampiran_id);
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$rekomendasi_satker_id   = $this->input->post('rekomendasi_satker_id');
			$tindaklanjut_id         = $this->input->post('tindaklanjut_id');
			$keterangan              = $this->input->post('keterangan');
			$uploaddir               = './uploads/lampiran/tlhp/';
			$fileStatus              = false;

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
								"kode"       => $tindaklanjut_id,
								"kategori"   => 'VERIFIKASI_TL',
								"keterangan" => $keterangan,
							);
							$data['file_pendukung']   = $upload['file_name'];
							$data['file_ukuran']      = $size_file;
							$data['file_tipe']        = strtolower($ext_file);
							$data['created_by']       = $this->auth->user_id();
							$data['created_username'] = $this->auth->user_name();
							$data['created_on']       = date('Y-m-d H:i:s', time());
							$this->audit_eksternal_lampiran_model->insert($data);
						}
					}
				}
			}

			if ($fileStatus) {
				Template::set_message('Lampiran verifikasi berhasil disimpan', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $tindaklanjut_id);
			} else {
				Template::set_message('Lampiran verifikasi gagal disimpan', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $tindaklanjut_id);
			}
		}

		Template::set('toolbar_title', 'Upload Lampiran Verifikasi');
		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('tindaklanjut_id', $tindaklanjut_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::render();
	}

	public function tindaklanjut_lampiran_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$tindaklanjut_id 	   = base64_decode($this->uri->segment(5));
		$id                    = base64_decode($this->uri->segment(6));

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_lampiran", $data);
		if ($hasil) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_lampiran");
			$this->db->where("id", $id);
			$cek_lampiran = $this->db->get()->row();
			if ($cek_lampiran) {
				// $dir = './uploads/lampiran/tlhp/' . $cek_lampiran->file_pendukung;
				// unlink($dir);
			}

			Template::set_message('Berhasil Menghapus Lampiran Tindaklanjut', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $tindaklanjut_id);
		} else {
			Template::set_message('Gagal Menghapus Lampiran Tindaklanjut', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $tindaklanjut_id);
		}
	}

	public function tindaklanjut_delete()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$id                    = base64_decode($this->uri->segment(5));

		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
		if ($hasil) {
			Template::set_message('Berhasil Menghapus Tindaklanjut', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
		} else {
			Template::set_message('Gagal Menghapus Tindaklanjut', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
		}
	}

	public function tindaklanjut_pengajuan_manage()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');
		$id   = $this->uri->segment(4);
		$unit = $this->uri->segment(5);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("rekomendasi_satker_id", $detail->rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$this->db->group_by("id");
		$summary_itjen = $this->db->get()->result();
		Template::set('summary_itjen', $summary_itjen);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("id", $detail->rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$recent_penetapan = $this->db->get()->row();
		Template::set('recent_penetapan', $recent_penetapan);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_lampiran");
		$this->db->where("kategori", "TINDAKLANJUT");
		$this->db->where("kode", $id);
		$this->db->where("deleted", 0);
		$lampiran = $this->db->get()->result();
		Template::set('lampiran', $lampiran);

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", "TINDAKLANJUT");
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("z_manajemen_auditor c", "b.id = c.users_id", "LEFT");
		$this->db->where("a.tentang", "TINDAKLANJUT");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		$this->db->select("a.*, b.display_name", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.rekomendasi_satker_id", $detail->rekomendasi_satker_id);
		$this->db->where("a.id !=", $detail->id);
		$this->db->order_by("a.tanggal", "DESC");
		$this->db->order_by("a.created_on", "DESC");
		$tindaklanjut = $this->db->get()->result();
		Template::set('tindaklanjut', $tindaklanjut);

		$this->db->select("x.id as rekomendasi_satker_id, x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, x.status as status_rekomendasi, x.sesuai_itjen as nilai_sesuai_satker, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $detail->rekomendasi_satker_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rencana_aksi");
		$this->db->where("deleted", 0);
		$this->db->where("rekomendasi_satker_id", $detail->rekomendasi_satker_id);
		$this->db->order_by("kategori", "DESC");
		$this->db->order_by("tanggal", "ASC");
		$rencana_aksi = $this->db->get()->result();
		$list_rencana_aksi[''] = 'Tidak Ada Rencana Aksi';
		foreach ($rencana_aksi as $row) {
			$list_rencana_aksi[$row->id] = $row->uraian;
		}
		Template::set('list_rencana_aksi', $list_rencana_aksi);

		if ($this->input->post('terima_pic')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(2), base64_encode('Diterima'), base64_encode('Tindak lanjut telah diterima oleh PIC'), base64_encode($catatan));
		}

		if ($this->input->post('verifikasi_pic')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(3), base64_encode('Diverifikasi'), base64_encode('Tindak lanjut telah diverifikasi oleh PIC'), base64_encode($catatan));
		}

		if ($this->input->post('ajukan_pic')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');

			$data = array(
				'tanggal_pengajuan' => date('Y-m-d'),
			);
			$this->db->where("id", $id);
			$this->db->update("z_audit_eksternal_tindak_lanjut", $data);

			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(4), base64_encode('Diajukan'), base64_encode('Tindak lanjut telah diajukan ke APIP'), base64_encode($catatan));
		}

		if ($this->input->post('kembalikan_pic')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(5), base64_encode('Dikembalikan'), base64_encode('Tindak lanjut telah dikembalikan oleh PIC'), base64_encode($catatan));
		}

		if ($this->input->post('terima_apip')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(6), base64_encode('Diterima'), base64_encode('Tindak lanjut telah diterima oleh APIP'), base64_encode($catatan));
		}

		if ($this->input->post('verifikasi_apip')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_verifikasi();
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(7), base64_encode('Diverifikasi'), base64_encode('Tindak lanjut telah diverifikasi oleh APIP'), base64_encode($catatan));
		}

		if ($this->input->post('verifikasi_tetapkan_status_apip')) {
			$this->save_tindaklanjut_verifikasi();
			$this->save_tindaklanjut_status_itjen();
		}

		if ($this->input->post('ajukan_apip')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(9), base64_encode('Diajukan Validasi BPK'), base64_encode('Tindak lanjut telah diajukan untuk validasi ke BPK'), base64_encode($catatan));
		}

		if ($this->input->post('kembalikan_apip')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(10), base64_encode('Dikembalikan'), base64_encode('Tindak lanjut telah dikembalikan oleh APIP'), base64_encode($catatan));
		}

		if ($this->input->post('closing_apip')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');

			$data = array(
				'tanggal_penetapan_bpk' => date('Y-m-d'),
				'tanggal_rekonsiliasi'  => date('Y-m-d'),
			);
			$this->db->where("id", $id);
			$this->db->update("z_audit_eksternal_tindak_lanjut", $data);

			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(11), base64_encode('Diclosing'), base64_encode('Proses pengajuan tindak lanjut telah selesai'), base64_encode($catatan));
		}

		if ($this->input->post('validasi_bpk')) {
			$id                    = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$deskripsi             = $this->input->post('deskripsi');
			$sesuai_bpk            = $this->input->post('sesuai_bpk');
			$catatan               = $this->input->post('catatan');
			if (trim($catatan) != '') {
				$data = array(
					'deskripsi'   => $deskripsi,
					'sesuai_bpk'  => $sesuai_bpk,
					'catatan_bpk' => $catatan,
				);
				$this->db->where("id", $id);
				$this->db->update("z_audit_eksternal_tindak_lanjut", $data);
			}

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
								"kode"       => $id,
								"kategori"   => 'TINDAKLANJUT BPK',
							);
							$data_lampiran['file_pendukung']   = $upload['file_name'];
							$data_lampiran['file_ukuran']      = $size_file;
							$data_lampiran['file_tipe']        = strtolower($ext_file);
							$data_lampiran['created_by']       = $this->auth->user_id();
							$data_lampiran['created_username'] = $this->auth->user_name();
							$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
							$this->audit_eksternal_lampiran_model->insert($data_lampiran);
						}
					}
				}
			}

			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(12), base64_encode('Divalidasi'), base64_encode('Tindak lanjut telah divalidasi oleh BPK'), base64_encode($catatan));
		}

		Template::set('id', $id);
		Template::set('unit', $unit);
		Template::set('toolbar_title', 'Pengajuan Tindak Lanjut Manage');
		Template::render();
	}

	public function tindaklanjut_pengajuan_ulang_manage()
	{
		$this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id   = $this->uri->segment(4);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("x.id as rekomendasi_satker_id, x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, x.status as status_rekomendasi, x.sesuai_itjen as nilai_sesuai_satker, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $detail->rekomendasi_satker_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		if ($this->input->post('submit')) {
			$id 				   				 = $this->input->post('id');
			$tanggal_pengajuan     = $this->input->post('tanggal_pengajuan');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   			 = $this->input->post('catatan');

			$data = array(
				'tanggal' => $tanggal_pengajuan,
				'status'  => 6,
			);
			$this->db->where("id", $id);
			$this->db->update("z_audit_eksternal_tindak_lanjut", $data);

			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(6), base64_encode('Diajukan Ulang'), base64_encode('Pengajuan ulang data TLHP'), base64_encode($catatan));
		}

		Template::set('id', $id);
		Template::set('toolbar_title', 'Pengajuan Ulang Tindak Lanjut');
		Template::render();
	}

	public function tindaklanjut_pengajuan_manage_lampiran()
	{
		$lampiran_id = $this->input->post("lampiran_id");
		$keterangan  = $this->input->post("keterangan");

		$data = array(
			"keterangan"        => $keterangan,
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $lampiran_id);
		$hasil = $this->db->update("z_audit_eksternal_lampiran", $data);
		if ($hasil) {
			$result['result'] = $data;
			$result['status'] = 'success';
		} else {
			$result['result'] = null;
			$result['status'] = 'error';
		}
		die(json_encode($result));
	}

	public function tindaklanjut_pengajuan_pic()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = $this->uri->segment(4);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_lampiran");
		$this->db->where("kategori", "TINDAKLANJUT");
		$this->db->where("kode", $id);
		$this->db->where("deleted", 0);
		$lampiran = $this->db->get()->result();
		Template::set('lampiran', $lampiran);

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", "TINDAKLANJUT");
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("z_manajemen_auditor c", "b.id = c.users_id", "LEFT");
		$this->db->where("a.tentang", "TINDAKLANJUT");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		$this->db->select("a.*, b.display_name", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.rekomendasi_satker_id", $detail->rekomendasi_satker_id);
		$this->db->where("a.id !=", $detail->id);
		$this->db->order_by("a.tanggal", "DESC");
		$this->db->order_by("a.created_on", "DESC");
		$tindaklanjut = $this->db->get()->result();
		Template::set('tindaklanjut', $tindaklanjut);

		$this->db->select("x.id as rekomendasi_satker_id,x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $detail->rekomendasi_satker_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		if ($this->input->post('terima')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(2), base64_encode('Diterima'), base64_encode('Tindak lanjut telah diterima oleh PIC'), base64_encode($catatan));
		}

		if ($this->input->post('verifikasi')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(3), base64_encode('Diverifikasi'), base64_encode('Tindak lanjut telah diverifikasi oleh PIC'), base64_encode($catatan));
		}

		if ($this->input->post('ajukan')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(4), base64_encode('Diajukan'), base64_encode('Tindak lanjut telah diajukan ke APIP'), base64_encode($catatan));
		}

		if ($this->input->post('kembalikan')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 			   = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(5), base64_encode('Dikembalikan'), base64_encode('Tindak lanjut telah dikembalikan oleh PIC'), base64_encode($catatan));
		}

		Template::set('id', $id);
		Template::set('toolbar_title', 'Pengajuan Tindak Lanjut PIC');
		Template::render();
	}

	public function tindaklanjut_pengajuan_itjen()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = $this->uri->segment(4);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("rekomendasi_satker_id", $detail->rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$this->db->group_by("id");
		$summary_itjen = $this->db->get()->result();
		Template::set('summary_itjen', $summary_itjen);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("id", $detail->rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$recent_penetapan = $this->db->get()->row();
		Template::set('recent_penetapan', $recent_penetapan);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_lampiran");
		$this->db->where("kategori", "TINDAKLANJUT");
		$this->db->where("kode", $id);
		$this->db->where("deleted", 0);
		$lampiran = $this->db->get()->result();
		Template::set('lampiran', $lampiran);

		$this->db->select("a.*, b.display_name", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.rekomendasi_satker_id", $detail->rekomendasi_satker_id);
		$this->db->where("a.id !=", $detail->id);
		$this->db->order_by("a.tanggal", "DESC");
		$this->db->order_by("a.created_on", "DESC");
		$tindaklanjut = $this->db->get()->result();
		Template::set('tindaklanjut', $tindaklanjut);

		$this->db->select("x.id as rekomendasi_satker_id, x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, x.status as status_rekomendasi, x.sesuai_itjen as nilai_sesuai_satker, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $detail->rekomendasi_satker_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		if ($this->input->post('tetapkan_status_apip')) {
			$this->save_tindaklanjut_status_itjen();
		}

		if ($this->input->post('kembalikan_verifikator')) {
			$id 				   				 = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$catatan 		     			 = $this->input->post('catatan');
			$this->save_tindaklanjut_status(base64_encode($id), base64_encode($rekomendasi_satker_id), base64_encode(6), base64_encode('Dikembalikan'), base64_encode('Tindak lanjut telah dikembalikan ke Proses Verifikasi'), base64_encode($catatan));
		}

		Template::set('id', $id);
		Template::set('toolbar_title', 'Pengajuan Tindak Lanjut Itjen');
		Template::render();
	}

	public function tindaklanjut_pengajuan_bpk()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = $this->uri->segment(4);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("rekomendasi_satker_id", $detail->rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$this->db->group_by("id");
		$summary_bpk = $this->db->get()->result();
		Template::set('summary_bpk', $summary_bpk);

		$this->db->select("SUM(sesuai_itjen) as sesuai_itjen, SUM(belum_sesuai_itjen) as belum_sesuai_itjen, SUM(belum_tl_itjen) as belum_tl_itjen, SUM(tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(sesuai_bpk) as sesuai_bpk, SUM(belum_sesuai_bpk) as belum_sesuai_bpk, SUM(belum_tl_bpk) as belum_tl_bpk, SUM(tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("rekomendasi_satker_id", $detail->rekomendasi_satker_id);
		$this->db->where("deleted", 0);
		$recent_penetapan = $this->db->get()->row();
		Template::set('recent_penetapan', $recent_penetapan);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_lampiran");
		$this->db->where("kategori", "TINDAKLANJUT");
		$this->db->where("kode", $id);
		$this->db->where("deleted", 0);
		$lampiran = $this->db->get()->result();
		Template::set('lampiran', $lampiran);

		$this->db->select("a.*, b.display_name", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.rekomendasi_satker_id", $detail->rekomendasi_satker_id);
		$this->db->where("a.id !=", $detail->id);
		$this->db->order_by("a.tanggal", "DESC");
		$this->db->order_by("a.created_on", "DESC");
		$tindaklanjut = $this->db->get()->result();
		Template::set('tindaklanjut', $tindaklanjut);

		$this->db->select("x.id as rekomendasi_satker_id, x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, x.status as status_rekomendasi, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $detail->rekomendasi_satker_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		if ($this->input->post('submit1')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$komentar 			   = $this->input->post('komentar');
			$keterangan_lampiran   = $this->input->post('keterangan_lampiran');

			$data = array(
				'status_bpk'        => '2',
				'sesuai_bpk'        => (float)str_replace('.', '', $this->input->post('sesuai')),
				'belum_sesuai_bpk'  => (float)str_replace('.', '', $this->input->post('belum_sesuai')),
				'belum_tl_bpk'	    => (float)str_replace('.', '', $this->input->post('belum_tl')),
				'tidak_dapat_tl_bpk' => (float)str_replace('.', '', $this->input->post('tidak_dapat_tl')),
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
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
									"kode"       => $id,
									"kategori"   => 'TINDAKLANJUT BPK',
									"keterangan" => $keterangan_lampiran,
								);
								$data_lampiran['file_pendukung']   = $upload['file_name'];
								$data_lampiran['file_ukuran']      = $size_file;
								$data_lampiran['file_tipe']        = strtolower($ext_file);
								$data_lampiran['created_by']       = $this->auth->user_id();
								$data_lampiran['created_username'] = $this->auth->user_name();
								$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
								$this->audit_eksternal_lampiran_model->insert($data_lampiran);
							}
						}
					}
				}

				$this->update_status_rekomendasi_satker_bpk($rekomendasi_satker_id, 2);
				$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut_pengajuan_detail/' . $id;
				if ($komentar != '') {
					Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut BPK'), base64_encode($komentar), base64_encode($url));
				} else {
					Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut BPK'), base64_encode('Tindak lanjut belum sesuai'), base64_encode($url));
				}
				Template::set_message('Tindak Lanjut Belum Sesuai', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $id);
			} else {
				Template::set_message('Tindak Lanjut Tidak Dapat Diproses, Silahkan Dicoba Kembali', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $id);
			}
		}

		if ($this->input->post('submit2')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$komentar 			   = $this->input->post('komentar');
			$keterangan_lampiran   = $this->input->post('keterangan_lampiran');
			$data = array(
				'status_bpk'        => '3',
				'sesuai_bpk'        => (float)str_replace('.', '', $this->input->post('sesuai')),
				'belum_sesuai_bpk'  => (float)str_replace('.', '', $this->input->post('belum_sesuai')),
				'belum_tl_bpk'	    => (float)str_replace('.', '', $this->input->post('belum_tl')),
				'tidak_dapat_tl_bpk' => (float)str_replace('.', '', $this->input->post('tidak_dapat_tl')),
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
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
									"kode"       => $id,
									"kategori"   => 'TINDAKLANJUT BPK',
									"keterangan" => $keterangan_lampiran,
								);
								$data_lampiran['file_pendukung']   = $upload['file_name'];
								$data_lampiran['file_ukuran']      = $size_file;
								$data_lampiran['file_tipe']        = strtolower($ext_file);
								$data_lampiran['created_by']       = $this->auth->user_id();
								$data_lampiran['created_username'] = $this->auth->user_name();
								$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
								$this->audit_eksternal_lampiran_model->insert($data_lampiran);
							}
						}
					}
				}

				$this->update_status_rekomendasi_satker_bpk($rekomendasi_satker_id, 3);
				$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut_pengajuan_detail/' . $id;
				if ($komentar != '') {
					Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut BPK'), base64_encode($komentar), base64_encode($url));
				} else {
					Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut BPK'), base64_encode('Tindak lanjut tidak dapat ditindaklanjuti'), base64_encode($url));
				}
				Template::set_message('Tindak Lanjut Tidak Dapat Ditindaklanjuti', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $id);
			} else {
				Template::set_message('Tindak Lanjut Tidak Dapat Diproses, Silahkan Dicoba Kembali', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $id);
			}
		}

		if ($this->input->post('submit3')) {
			$id 				   = $this->input->post('id');
			$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
			$komentar 			   = $this->input->post('komentar');
			$keterangan_lampiran   = $this->input->post('keterangan_lampiran');
			$data = array(
				'status_bpk'        => '4',
				'sesuai_bpk'        => (float)str_replace('.', '', $this->input->post('sesuai')),
				'belum_sesuai_bpk'  => (float)str_replace('.', '', $this->input->post('belum_sesuai')),
				'belum_tl_bpk'	    => (float)str_replace('.', '', $this->input->post('belum_tl')),
				'tidak_dapat_tl_bpk' => (float)str_replace('.', '', $this->input->post('tidak_dapat_tl')),
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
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
									"kode"       => $id,
									"kategori"   => 'TINDAKLANJUT BPK',
									"keterangan" => $keterangan_lampiran,
								);
								$data_lampiran['file_pendukung']   = $upload['file_name'];
								$data_lampiran['file_ukuran']      = $size_file;
								$data_lampiran['file_tipe']        = strtolower($ext_file);
								$data_lampiran['created_by']       = $this->auth->user_id();
								$data_lampiran['created_username'] = $this->auth->user_name();
								$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
								$this->audit_eksternal_lampiran_model->insert($data_lampiran);
							}
						}
					}
				}

				$this->update_status_rekomendasi_satker_bpk($rekomendasi_satker_id, 4);
				$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut_pengajuan_detail/' . $id;
				if ($komentar != '') {
					Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut BPK'), base64_encode($komentar), base64_encode($url));
				} else {
					Modules::run('notification/notification/save_komentar_tindaklanjut', base64_encode($id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut BPK'), base64_encode('Tindak lanjut sudah sesuai'), base64_encode($url));
				}
				Template::set_message('Tindak Lanjut Sudah Sesuai', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $id);
			} else {
				Template::set_message('Tindak Lanjut Tidak Dapat Diproses, Silahkan Dicoba Kembali', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id) . '/?tabs=' . $id);
			}
		}

		Template::set('id', $id);
		Template::set('toolbar_title', 'Pengajuan Tindak Lanjut BPK');
		Template::render();
	}

	public function tindaklanjut_pengajuan_detail()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$id = $this->uri->segment(4);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_lampiran");
		$this->db->where("kategori", "TINDAKLANJUT");
		$this->db->where("kode", $id);
		$this->db->where("deleted", 0);
		$lampiran = $this->db->get()->result();
		Template::set('lampiran', $lampiran);

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", "TINDAKLANJUT");
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("z_manajemen_auditor c", "b.id = c.users_id", "LEFT");
		$this->db->where("a.tentang", "TINDAKLANJUT");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		$this->db->select("a.*, b.display_name", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.rekomendasi_satker_id", $detail->rekomendasi_satker_id);
		$this->db->where("a.id !=", $detail->id);
		$this->db->order_by("a.tanggal", "DESC");
		$this->db->order_by("a.created_on", "DESC");
		$tindaklanjut = $this->db->get()->result();
		Template::set('tindaklanjut', $tindaklanjut);

		$this->db->select("x.id as rekomendasi_satker_id, x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $detail->rekomendasi_satker_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Detail Tindak Lanjut');
		Template::render();
	}

	public function Cetak_ba()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Cetak_ba');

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
			$this->db->from("z_audit_eksternal_tindak_lanjut a");
			$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id");
			$this->db->join("z_audit_eksternal_satker_rekomendasi c", "a.rekomendasi_satker_id = c.id");
			$this->db->where("DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
			$this->db->where("a.deleted", 0);
			$this->db->where("b.deleted", 0);
			$this->db->where("c.deleted", 0);
			$this->db->where("c.satker_id", $satker_id);
			$this->db->group_by("a.eksternal_id");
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

		$list_satker[''] = 'Pilih Satuan Kerja';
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

	public function matriks()
	{
		$this->auth->restrict('Tlhp.Eksternal.Matriks');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		if ($this->input->post('cari')) {
			$tahun         = $this->input->post('tahun[]');
			$eksternal_id  = $this->input->post('eksternal_id[]');
			$eselon_id     = $this->input->post('eselon_id[]');
			$status_itjen  = $this->input->post('status_itjen[]');
			$status_bpk    = $this->input->post('status_bpk[]');
			$status_tl     = $this->input->post('status_tl[]');
			$periode       = $this->input->post('periode');
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
		} else {
			$tahun = array(
				'0' => '2020',
				'1' => '2021',
			);

			if ($rekomendasi_satker_id != '') {
				$id = $rekomendasi_satker_id;
			}

			$periode       = 0;
			$tanggal_awal  = date('Y-01-01');
			$tanggal_akhir = date('Y-12-t');
		}

		if (count($tahun) > 0) {
			$where_tahun = '(';
			for ($i = 0; $i < count($tahun); $i++) {
				if ($i == count($tahun) - 1) {
					$where_tahun .= "c.tahun_audit = $tahun[$i] ";
				} else {
					$where_tahun .= "c.tahun_audit = $tahun[$i] OR ";
				}
			}
			$where_tahun .= ')';
		}

		if (count($eksternal_id) > 0) {
			$where_eksternal_id = '(';
			for ($i = 0; $i < count($eksternal_id); $i++) {
				if ($i == count($eksternal_id) - 1) {
					$where_eksternal_id .= "c.id = $eksternal_id[$i] ";
				} else {
					$where_eksternal_id .= "c.id = $eksternal_id[$i] OR ";
				}
			}
			$where_eksternal_id .= ')';
		}

		if (count($eselon_id) > 0) {
			$where_eselon_id = '(';
			for ($i = 0; $i < count($eselon_id); $i++) {
				if ($i == count($eselon_id) - 1) {
					$where_eselon_id .= "e.id = $eselon_id[$i] ";
				} else {
					$where_eselon_id .= "e.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		if (count($status_itjen) > 0) {
			$where_status_itjen = '(';
			for ($i = 0; $i < count($status_itjen); $i++) {
				if ($i == count($status_itjen) - 1) {
					if ($status_itjen[$i] == 0) {
						$where_status_itjen .= "a.status = 0 OR a.status = 1";
					} else {
						$where_status_itjen .= "a.status = $status_itjen[$i] ";
					}
				} else {
					if ($status_itjen[$i] == 0) {
						$where_status_itjen .= "a.status = 0 OR a.status = 1 OR ";
					} else {
						$where_status_itjen .= "a.status = $status_itjen[$i] OR ";
					}
				}
			}
			$where_status_itjen .= ')';
		}

		if (count($status_bpk) > 0) {
			$where_status_bpk = '(';
			for ($i = 0; $i < count($status_bpk); $i++) {
				if ($i == count($status_bpk) - 1) {
					if ($status_bpk[$i] == 0) {
						$where_status_bpk .= "a.status_bpk = 0 OR a.status_bpk = 1";
					} else {
						$where_status_bpk .= "a.status_bpk = $status_bpk[$i] ";
					}
				} else {
					if ($status_bpk[$i] == 0) {
						$where_status_bpk .= "a.status_bpk = 0 OR a.status_bpk = 1 OR ";
					} else {
						$where_status_bpk .= "a.status_bpk = $status_bpk[$i] OR ";
					}
				}
			}
			$where_status_bpk .= ')';
		}

		if (count($status_tl) > 0) {
			$where_status_tl = '(';
			for ($i = 0; $i < count($status_tl); $i++) {
				if ($i == count($status_tl) - 1) {
					$where_status_tl .= "f.status = $status_tl[$i] ";
				} else {
					$where_status_tl .= "f.status = $status_tl[$i] OR ";
				}
			}
			$where_status_tl .= ')';
		}

		$this->db->select("a.*, a.rekomendasi_deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi, b.judul as judul_temuan, b.nilai as nilai_temuan, c.judul as judul_lhp, c.tahun_audit, d.nama as obrik, e.kode as eselon1");
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal_temuan b", "a.eksternal_temuan_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
		$this->db->join("z_manajemen_auditee d", "a.satker_id = d.id", "LEFT");
		$this->db->join("z_manajemen_auditee e", "d.esselon_id = e.id", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut f", "a.id = f.rekomendasi_satker_id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi g", "a.rekomendasi_id = g.id AND g.deleted = 0");
		$this->db->where("a.deleted", 0);
		if ($id != '') {
			$this->db->where("a.id", $id);
		} else {
			if (count($tahun) > 0) {
				$this->db->where($where_tahun);
			}
			if (count($eksternal_id) > 0) {
				$this->db->where($where_eksternal_id);
			}
			if (count($eselon_id) > 0) {
				$this->db->where($where_eselon_id);
			}
			if (count($status_itjen) > 0) {
				$this->db->where($where_status_itjen);
			}
			if (count($status_bpk) > 0) {
				$this->db->where($where_status_bpk);
			}
			if (count($status_tl) > 0) {
				$this->db->where($where_status_tl);
			}
			if ($periode == 1) {
				$this->db->where("DATE(f.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
			}
		}
		$this->db->group_by("a.id");
		$this->db->order_by("c.tahun_audit", "DESC");
		$this->db->order_by("c.judul", "DESC");
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("a.nomor", "ASC");
		$records = $this->db->get()->result();
		Template::set('records', $records);

		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode ASC")->result();
		foreach ($query_eselon as $row) {
			$list_eselon[$row->id] = $row->kode;
		}
		Template::set('list_eselon', $list_eselon);

		if ($this->session->userdata('role_id') == 31) {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND status IN('9','12') AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		} else {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		}

		Template::set('tahun', $tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('status_itjen', $status_itjen);
		Template::set('status_bpk', $status_bpk);
		Template::set('status_tl', $status_tl);
		Template::set('periode', $periode);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title', 'Rekonsiliasi Data TLHP Eksternal');
		Template::render('wide_simwas');
	}

	public function matriks_add_tindaklanjut()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$id = base64_decode($this->uri->segment(5));
		if ($id) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_tindak_lanjut");
			$this->db->where("id", $id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$tanggal = $detail->tanggal;
		} else {
			$tanggal = date('Y-m-d');
		}

		$this->db->select("x.rekomendasi_deskripsi as judul_rekomendasi_satker, x.nilai as nilai_rekomendasi_satker, x.sesuai_itjen, x.belum_sesuai_itjen, x.belum_tl_itjen, x.tidak_dapat_tl_itjen, x.sesuai_bpk, x.belum_sesuai_bpk, x.belum_tl_bpk, x.tidak_dapat_tl_bpk, y.nama as eselon, z.nama as satker, a.*, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, a.deskripsi as judul_rekomendasi, a.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi x");
		$this->db->join("z_manajemen_auditee y", "x.esselon_id = y.id", "LEFT");
		$this->db->join("z_manajemen_auditee z", "x.satker_id = z.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi a", "x.rekomendasi_id = a.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan b", "x.eksternal_temuan_id = b.id", "LEFT");
		$this->db->join("z_audit_eksternal c", "x.eksternal_id = c.id", "LEFT");
		$this->db->where("x.id", $rekomendasi_satker_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rencana_aksi");
		$this->db->where("deleted", 0);
		$this->db->where("rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->order_by("kategori", "DESC");
		$this->db->order_by("tanggal", "ASC");
		$rencana_aksi = $this->db->get()->result();
		$list_rencana_aksi[''] = 'Tidak Ada Rencana Aksi';
		foreach ($rencana_aksi as $row) {
			$list_rencana_aksi[$row->id] = $row->uraian;
		}
		Template::set('list_rencana_aksi', $list_rencana_aksi);

		$this->db->select("a.*, b.display_name", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->order_by("a.tanggal", "DESC");
		$this->db->order_by("a.created_on", "DESC");
		$tindaklanjut = $this->db->get()->result();
		Template::set('tindaklanjut', $tindaklanjut);

		Template::set('tanggal', $tanggal);
		Template::set('rekomendasi_satker_id', $rekomendasi_satker_id);
		Template::set('toolbar_title', 'Form Tambah Tindak Lanjut');
		Template::render();
	}

	public function matriks_file_pendukung()
	{
		$lampiran_id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_lampiran");
		$this->db->where("kategori", "TINDAKLANJUT");
		$this->db->where("id", $lampiran_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		Template::set('toolbar_title', 'Detail File Pendukung');
		Template::render();
	}

	public function matriks_add_file_pendukung()
	{
		$tindaklanjut_id = base64_decode($this->uri->segment(4));
		Template::set('tindaklanjut_id', $tindaklanjut_id);
		Template::set('toolbar_title', 'Tambah Bukti Pendukung');
		Template::render();
	}

	public function matriks_change_deksripsi_tl()
	{
		$tindaklanjut_id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("id", $tindaklanjut_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		Template::set('tindaklanjut_id', $tindaklanjut_id);
		Template::set('toolbar_title', 'Ubah Deskripsi Tindak Lanjut');
		Template::render();
	}

	public function matriks_update_deksripsi_tl()
	{
		$tindaklanjut_id = $this->input->post('tindaklanjut_id');
		$deskripsi       = $this->input->post('deskripsi');
		$data = array(
			"deskripsi"		    => $deskripsi,
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $tindaklanjut_id);
		$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
		if ($hasil) {
			$data['tindaklanjut_id'] = $tindaklanjut_id;
			$result['data']   = $data;
			$result['status'] = 'success';
			$result['msg']    = 'Deskripsi Tindak Lanjut berhasil diubah.';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Deskripsi Tindak Lanjut gagal diubah, silahkan coba kembali.';
		}
		die(json_encode($result));
	}

	public function matriks_save_file_pendukung()
	{
		$tindaklanjut_id = $this->input->post('tindaklanjut_id');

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
							"kode"       => $tindaklanjut_id,
							"kategori"   => 'TINDAKLANJUT',
						);
						$data_lampiran['file_pendukung']   = $upload['file_name'];
						$data_lampiran['file_ukuran']      = $size_file;
						$data_lampiran['file_tipe']        = strtolower($ext_file);
						$data_lampiran['created_by']       = $this->auth->user_id();
						$data_lampiran['created_username'] = $this->auth->user_name();
						$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
						$hasil = $this->audit_eksternal_lampiran_model->insert($data_lampiran);

						if (strlen($upload['file_name']) <= 40) {
							$filename = $upload['file_name'];
						} else {
							$y = substr($upload['file_name'], 0, 40) . '...';
							$filename = $y;
						}

						$lampiran[] = array(
							'tl_id'    		 	  => $tindaklanjut_id,
							'lampiran_id'    	  => $hasil,
							'file_pendukung_sort' => $filename,
							'file_pendukung_long' => $upload['file_name'],
							'file_tipe' 	      => strtolower($ext_file),
						);
					}
				}
			}
		}

		if ($hasil) {
			$result['data']   = $lampiran;
			$result['status'] = 'success';
			$result['msg']    = 'Bukti pendukung berhasil diupload.';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Bukti pendukung gagal diupload, silahkan coba kembali.';
		}
		die(json_encode($result));
	}

	public function matriks_delete_file_pendukung()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');

		$lampiran_id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_lampiran");
		$this->db->where("kategori", "TINDAKLANJUT");
		$this->db->where("id", $lampiran_id);
		$detail = $this->db->get()->row();
		if ($detail) {
			$data = array(
				"deleted"		    => 1,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $lampiran_id);
			$hasil = $this->db->update("z_audit_eksternal_lampiran", $data);
			if ($hasil) {
				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_lampiran");
				$this->db->where("id", $lampiran_id);
				$cek_lampiran = $this->db->get()->row();
				if ($cek_lampiran) {
					// $dir = './uploads/lampiran/tlhp/' . $cek_lampiran->file_pendukung;
					// unlink($dir);
				}

				$result['status'] = 'success';
				$result['msg']    = 'Bukti pendukung berhasil dihapus.';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Bukti pendukung gagal dihapus, silahkan coba kembali.';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Bukti pendukung tidak tersedia atau sudah dihapus sebelumnya.';
		}
		die(json_encode($result));
	}

	public function save_matriks_penetapan_tindaklanjut()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$tindaklanjut_id         				   = $this->input->post('tindaklanjut_id');
		$rekomendasi_satker_id   				   = $this->input->post('rekomendasi_satker_id');
		$tl_nilai_rekomendasi    				   = (float)str_replace('.', '', $this->input->post('tl_nilai_rekomendasi'));

		$catatan_itjen        	 				   = $this->input->post('tl_catatan_itjen');
		$status_tl_itjen         				   = $this->input->post('status_tl_itjen');
		$tl_nilai_sesuai_rekomendasi_itjen 		   = (float)str_replace('.', '', $this->input->post('tl_nilai_sesuai_rekomendasi_itjen'));
		$tl_nilai_belum_sesuai_rekomendasi_itjen   = (float)str_replace('.', '', $this->input->post('tl_nilai_belum_sesuai_rekomendasi_itjen'));
		$tl_nilai_belum_tl_rekomendasi_itjen 	   = (float)str_replace('.', '', $this->input->post('tl_nilai_belum_tl_rekomendasi_itjen'));
		$tl_nilai_tidak_dapat_tl_rekomendasi_itjen = (float)str_replace('.', '', $this->input->post('tl_nilai_tidak_dapat_tl_rekomendasi_itjen'));
		$tl_sesuai_itjen   	     				   = (float)str_replace('.', '', $this->input->post('tl_sesuai_itjen'));
		$tl_belum_sesuai_itjen   				   = (float)str_replace('.', '', $this->input->post('tl_belum_sesuai_itjen'));
		$tl_belum_tl_itjen       				   = (float)str_replace('.', '', $this->input->post('tl_belum_tl_itjen'));
		$tl_tidak_dapat_tl_itjen 				   = (float)str_replace('.', '', $this->input->post('tl_tidak_dapat_tl_itjen'));

		$catatan_bpk        	 				   = $this->input->post('tl_catatan_bpk');
		$status_tl_bpk           				   = $this->input->post('status_tl_bpk');
		$tl_nilai_sesuai_rekomendasi_bpk 		   = (float)str_replace('.', '', $this->input->post('tl_nilai_sesuai_rekomendasi_bpk'));
		$tl_nilai_belum_sesuai_rekomendasi_bpk     = (float)str_replace('.', '', $this->input->post('tl_nilai_belum_sesuai_rekomendasi_bpk'));
		$tl_nilai_belum_tl_rekomendasi_bpk 	   	   = (float)str_replace('.', '', $this->input->post('tl_nilai_belum_tl_rekomendasi_bpk'));
		$tl_nilai_tidak_dapat_tl_rekomendasi_bpk   = (float)str_replace('.', '', $this->input->post('tl_nilai_tidak_dapat_tl_rekomendasi_bpk'));
		$tl_sesuai_bpk           				   = (float)str_replace('.', '', $this->input->post('tl_sesuai_bpk'));
		$tl_belum_sesuai_bpk     				   = (float)str_replace('.', '', $this->input->post('tl_belum_sesuai_bpk'));
		$tl_belum_tl_bpk         				   = (float)str_replace('.', '', $this->input->post('tl_belum_tl_bpk'));
		$tl_tidak_dapat_tl_bpk   				   = (float)str_replace('.', '', $this->input->post('tl_tidak_dapat_tl_bpk'));

		$this->db->select("SUM(sesuai_itjen) as sesuai_itjen, SUM(belum_sesuai_itjen) as belum_sesuai_itjen, SUM(belum_tl_itjen) as belum_tl_itjen, SUM(tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(sesuai_bpk) as sesuai_bpk, SUM(belum_sesuai_bpk) as belum_sesuai_bpk, SUM(belum_tl_bpk) as belum_tl_bpk, SUM(tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut");
		$this->db->where("deleted", 0);
		$this->db->where("rekomendasi_satker_id=", $rekomendasi_satker_id);
		$this->db->where("id !=", $tindaklanjut_id);
		$cek_tl = $this->db->get()->row();
		if ($cek_tl) {
			$tl_nilai_sesuai_rekomendasi_itjen = $cek_tl->sesuai_itjen * 1;
			$tl_nilai_sesuai_rekomendasi_bpk   = $cek_tl->sesuai_bpk * 1;
		} else {
			$tl_nilai_sesuai_rekomendasi_itjen = 0;
			$tl_nilai_sesuai_rekomendasi_bpk   = 0;
		}

		$sesuai_itjen = $tl_sesuai_itjen + $tl_nilai_sesuai_rekomendasi_itjen;
		$sesuai_bpk   = $tl_sesuai_bpk + $tl_nilai_sesuai_rekomendasi_bpk;

		$data_tindaklanjut = array(
			"sesuai_itjen"		   => $tl_sesuai_itjen,
			"belum_sesuai_itjen"   => $tl_belum_sesuai_itjen,
			"belum_tl_itjen"	   => $tl_belum_tl_itjen,
			"tidak_dapat_tl_itjen" => $tl_tidak_dapat_tl_itjen,
			"status_itjen"	  	   => $status_tl_itjen,
			"catatan_itjen"	  	   => $catatan_itjen,
			"sesuai_bpk"		   => $tl_sesuai_bpk,
			"belum_sesuai_bpk"	   => $tl_belum_sesuai_bpk,
			"belum_tl_bpk"	  	   => $tl_belum_tl_bpk,
			"tidak_dapat_tl_bpk"   => $tl_tidak_dapat_tl_bpk,
			"status_bpk"	  	   => $status_tl_bpk,
			"catatan_bpk"	  	   => $catatan_bpk,
			"modified_by"          => $this->auth->user_id(),
			"modified_username"    => $this->auth->user_name(),
			"modified_on"          => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $tindaklanjut_id);
		$hasil_tindaklanjut = $this->db->update("z_audit_eksternal_tindak_lanjut", $data_tindaklanjut);
		if ($hasil_tindaklanjut) {
			$data_rekomendasi = array(
				"sesuai_itjen"		   => $sesuai_itjen,
				"belum_sesuai_itjen"   => $tl_belum_sesuai_itjen,
				"belum_tl_itjen"	   => $tl_belum_tl_itjen,
				"tidak_dapat_tl_itjen" => $tl_tidak_dapat_tl_itjen,
				"sesuai_bpk"		   => $sesuai_bpk,
				"belum_sesuai_bpk"	   => $tl_belum_sesuai_bpk,
				"belum_tl_bpk"	  	   => $tl_belum_tl_bpk,
				"tidak_dapat_tl_bpk"   => $tl_tidak_dapat_tl_bpk,
				"modified_by"          => $this->auth->user_id(),
				"modified_username"    => $this->auth->user_name(),
				"modified_on"          => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $rekomendasi_satker_id);
			$hasil_rekomendasi = $this->db->update("z_audit_eksternal_satker_rekomendasi", $data_rekomendasi);
			if ($hasil_rekomendasi) {
				$this->update_status_rekomendasi_satker($rekomendasi_satker_id, $status_tl_itjen);
				$this->update_status_rekomendasi_satker_bpk($rekomendasi_satker_id, $status_tl_bpk);

				$data_rekomendasi['status'] = $status_tl_itjen;
				$data_rekomendasi['status_bpk'] = $status_tl_bpk;

				$result['status'] = 'success';
				$result['msg']    = 'Data tindak lanjut berhasil disimpan.';
				$result['show']   = $data_rekomendasi;
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Data rekomendasi gagal disimpan, silahkan coba kembali.';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data tindak lanjut gagal disimpan, silahkan coba kembali.';
		}
		die(json_encode($result));
	}

	public function save_komentar_add()
	{
		$rekomendasi_satker_id  = $this->input->post('rekomendasi_satker_id');
		$komentar 	  			= $this->input->post('komentar');

		if (trim($komentar) != '') {
			$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id);

			$hasil = Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($rekomendasi_satker_id), base64_encode('NORMAL'), base64_encode('TINDAKLANJUT EKSTERNAL'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Komentar Tindak Lanjut Hasil Pengawasan'), base64_encode($komentar), base64_encode($url));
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

	public function save_komentar_detail_add()
	{
		$rekomendasi_satker_id = $this->input->post('rekomendasi_satker_id');
		$tindaklanjut_id       = $this->input->post('tindaklanjut_id');
		$komentar 	           = $this->input->post('komentar');

		if (trim($komentar) != '') {
			$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id);

			$hasil = Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($tindaklanjut_id), base64_encode('NORMAL'), base64_encode('DETAIL TINDAKLANJUT EKSTERNAL'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Komentar Detail Tindak Lanjut Hasil Pengawasan'), base64_encode($komentar), base64_encode($url));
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

	public function save_tindaklanjut_status($id, $rekomendasi_satker_id, $status, $message, $message_notif, $catatan)
	{
		$data = array(
			'status'            => base64_decode($status),
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", base64_decode($id));
		$hasil = $this->db->update("z_audit_eksternal_tindak_lanjut", $data);
		if ($hasil) {
			$url = site_url() . $this->module_path . $this->controller_path . '/tindaklanjut/' . $rekomendasi_satker_id;
			if (trim(base64_decode($catatan)) != '') {
				Modules::run('notification/notification/save_komentar_tindaklanjut', $id, base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode(base64_decode($message_notif) . ' (' . base64_decode($catatan) . ')'), base64_encode($url));
			} else {
				Modules::run('notification/notification/save_komentar_tindaklanjut', $id, base64_encode('NORMAL'), base64_encode('TINDAKLANJUT'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Tindak Lanjut'), base64_encode(base64_decode($message_notif)), base64_encode($url));
			}

			Template::set_message('Tindak Lanjut Berhasil ' . base64_decode($message), 'success');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . $rekomendasi_satker_id);
		} else {
			Template::set_message('Tindak Lanjut Gagal ' . base64_decode($message), 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . $rekomendasi_satker_id);
		}
	}

	public function update_status_rekomendasi_satker($id, $status)
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$data = array(
			'status'      		=> $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_satker_rekomendasi", $data);
		if ($hasil) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_satker_rekomendasi");
			$this->db->where("id", $id);
			$this->db->where("deleted", 0);
			$rekomendasi = $this->db->get()->row();
			if ($rekomendasi) {
				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_rekomendasi");
				$this->db->where("id", $rekomendasi->rekomendasi_id);
				$this->db->where("deleted", 0);
				$cek_rekomendasi = $this->db->get()->row();
				if ($cek_rekomendasi) {
					$this->update_status_rekomendasi_itjen($rekomendasi->rekomendasi_id);
				}

				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_temuan");
				$this->db->where("id", $rekomendasi->eksternal_temuan_id);
				$this->db->where("deleted", 0);
				$cek_temuan = $this->db->get()->row();
				if ($cek_temuan) {
					$this->update_status_temuan_itjen($rekomendasi->eksternal_temuan_id);
				}
			}
		}

		return true;
	}

	public function update_status_rekomendasi_satker_bpk($id, $status)
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		$data = array(
			'status_bpk'      	=> $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_satker_rekomendasi", $data);
		if ($hasil) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_satker_rekomendasi");
			$this->db->where("id", $id);
			$this->db->where("deleted", 0);
			$rekomendasi = $this->db->get()->row();
			if ($rekomendasi) {
				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_rekomendasi");
				$this->db->where("id", $rekomendasi->rekomendasi_id);
				$this->db->where("deleted", 0);
				$cek_rekomendasi = $this->db->get()->row();
				if ($cek_rekomendasi) {
					$this->update_status_rekomendasi_bpk($rekomendasi->rekomendasi_id);
				}

				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_temuan");
				$this->db->where("id", $rekomendasi->eksternal_temuan_id);
				$this->db->where("deleted", 0);
				$cek_temuan = $this->db->get()->row();
				if ($cek_temuan) {
					$this->update_status_temuan_bpk($rekomendasi->eksternal_temuan_id);
				}
			}
		}

		return true;
	}

	public function update_status_rekomendasi_satker_manage($temuan_id, $rekomendasi_id, $type)
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		if ($type == 'insert') {
			$data = array(
				'status'      		=> 0,
				'status_bpk'      	=> 0,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $rekomendasi_id);
			$hasil = $this->db->update("z_audit_eksternal_rekomendasi", $data);
			if ($hasil) {
				$this->db->where("id", $temuan_id);
				$this->db->update("z_audit_eksternal_temuan", $data);
			}
		} else if ($type == 'delete') {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_rekomendasi");
			$this->db->where("id", $rekomendasi_id);
			$this->db->where("deleted", 0);
			$cek_rekomendasi = $this->db->get()->row();
			if ($cek_rekomendasi) {
				$this->update_status_rekomendasi_itjen($rekomendasi_id);
				$this->update_status_rekomendasi_bpk($rekomendasi_id);
			}

			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_temuan");
			$this->db->where("id", $temuan_id);
			$this->db->where("deleted", 0);
			$cek_temuan = $this->db->get()->row();
			if ($cek_temuan) {
				$this->update_status_temuan_itjen($temuan_id);
				$this->update_status_temuan_bpk($temuan_id);
			}
		}

		return true;
	}

	public function update_status_rekomendasi_manage($temuan_id, $type)
	{
		// $this->auth->restrict('Tlhp.Eksternal.Lhp');
		if ($type == 'insert') {
			$data = array(
				'status'      		=> 0,
				'status_bpk'      	=> 0,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $temuan_id);
			$this->db->update("z_audit_eksternal_temuan", $data);
		} else if ($type == 'delete') {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_temuan");
			$this->db->where("id", $temuan_id);
			$this->db->where("deleted", 0);
			$cek_temuan = $this->db->get()->row();
			if ($cek_temuan) {
				$this->update_status_temuan_itjen($temuan_id);
				$this->update_status_temuan_bpk($temuan_id);
			}
		}

		return true;
	}

	// Update status baru 30/05/2021
	public function update_status_rekomendasi_itjen($rekomendasi_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("rekomendasi_id", $rekomendasi_id);
		$this->db->where("deleted", 0);
		$this->db->where("status", 3);
		$result_tidak_dapat_tl_itjen = $this->db->get()->result();

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("rekomendasi_id", $rekomendasi_id);
		$this->db->where("deleted", 0);
		$this->db->where("status_bpk", 3);
		$result_tidak_dapat_tl_bpk = $this->db->get()->result();

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("rekomendasi_id", $rekomendasi_id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_satker_rekomendasi");
			$this->db->where("rekomendasi_id", $rekomendasi_id);
			$this->db->where("deleted", 0);
			$this->db->where("status !=", 4);
			$cek = $this->db->get()->row();
			if ($cek) {
				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_satker_rekomendasi");
				$this->db->where("rekomendasi_id", $rekomendasi_id);
				$this->db->where("deleted", 0);
				$this->db->where("status !=", 3);
				$cek = $this->db->get()->row();
				if ($cek) {
					$this->db->select("*", false);
					$this->db->from("z_audit_eksternal_satker_rekomendasi");
					$this->db->where("rekomendasi_id", $rekomendasi_id);
					$this->db->where("deleted", 0);
					$this->db->where("status !=", 2);
					$cek = $this->db->get()->row();
					if ($cek) {
						$this->db->select("*", false);
						$this->db->from("z_audit_eksternal_satker_rekomendasi");
						$this->db->where("rekomendasi_id", $rekomendasi_id);
						$this->db->where("deleted", 0);
						$this->db->where("status !=", 0);
						$cek = $this->db->get()->row();
						if ($cek) {
							$this->db->select("*", false);
							$this->db->from("z_audit_eksternal_satker_rekomendasi");
							$this->db->where("rekomendasi_id", $rekomendasi_id);
							$this->db->where("deleted", 0);
							$this->db->where("status", 2);
							$cek = $this->db->get()->row();
							if ($cek) {
								$status_itjen = 2;
							} else {
								$this->db->select("*", false);
								$this->db->from("z_audit_eksternal_satker_rekomendasi");
								$this->db->where("rekomendasi_id", $rekomendasi_id);
								$this->db->where("deleted", 0);
								$this->db->where("status", 4);
								$cek = $this->db->get()->row();
								if ($cek) {
									$this->db->select("*", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi");
									$this->db->where("rekomendasi_id", $rekomendasi_id);
									$this->db->where("deleted", 0);
									$this->db->where("status", 0);
									$cek = $this->db->get()->row();
									if ($cek) {
										$status_itjen = 2;
									} else {
										if ($result_tidak_dapat_tl_itjen) {
											if ($result_tidak_dapat_tl_bpk) {
												$status_itjen = 3;
											} else {
												$status_itjen = 4;
											}
										} else {
											$status_itjen = 4;
										}
									}
								} else {
									if ($result_tidak_dapat_tl_itjen) {
										if ($result_tidak_dapat_tl_bpk) {
											$this->db->select("*", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi");
											$this->db->where("rekomendasi_id", $rekomendasi_id);
											$this->db->where("deleted", 0);
											$this->db->where("status", 0);
											$cek = $this->db->get()->row();
											if ($cek) {
												$status_itjen = 2;
											} else {
												$status_itjen = 3;
											}
										} else {
											$status_itjen = 2;
										}
									} else {
										$status_itjen = 2;
									}
								}
							}
						} else {
							$status_itjen = 0;
						}
					} else {
						$status_itjen = 2;
					}
				} else {
					$status_itjen = 3;
				}
			} else {
				$status_itjen = 4;
			}
		} else {
			$status_itjen = 0;
		}

		$data = array(
			'status' => $status_itjen,
		);
		$this->db->where("id", $rekomendasi_id);
		$this->db->update("z_audit_eksternal_rekomendasi", $data);

		return true;
	}

	public function update_status_rekomendasi_bpk($rekomendasi_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("rekomendasi_id", $rekomendasi_id);
		$this->db->where("deleted", 0);
		$this->db->where("status_bpk", 3);
		$result_tidak_dapat_tl_bpk = $this->db->get()->result();

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi");
		$this->db->where("rekomendasi_id", $rekomendasi_id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_satker_rekomendasi");
			$this->db->where("rekomendasi_id", $rekomendasi_id);
			$this->db->where("deleted", 0);
			$this->db->where("status_bpk !=", 4);
			$cek = $this->db->get()->row();
			if ($cek) {
				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_satker_rekomendasi");
				$this->db->where("rekomendasi_id", $rekomendasi_id);
				$this->db->where("deleted", 0);
				$this->db->where("status_bpk !=", 3);
				$cek = $this->db->get()->row();
				if ($cek) {
					$this->db->select("*", false);
					$this->db->from("z_audit_eksternal_satker_rekomendasi");
					$this->db->where("rekomendasi_id", $rekomendasi_id);
					$this->db->where("deleted", 0);
					$this->db->where("status_bpk !=", 2);
					$cek = $this->db->get()->row();
					if ($cek) {
						$this->db->select("*", false);
						$this->db->from("z_audit_eksternal_satker_rekomendasi");
						$this->db->where("rekomendasi_id", $rekomendasi_id);
						$this->db->where("deleted", 0);
						$this->db->where("status_bpk !=", 0);
						$cek = $this->db->get()->row();
						if ($cek) {
							$this->db->select("*", false);
							$this->db->from("z_audit_eksternal_satker_rekomendasi");
							$this->db->where("rekomendasi_id", $rekomendasi_id);
							$this->db->where("deleted", 0);
							$this->db->where("status_bpk", 2);
							$cek = $this->db->get()->row();
							if ($cek) {
								$status_bpk = 2;
							} else {
								$this->db->select("*", false);
								$this->db->from("z_audit_eksternal_satker_rekomendasi");
								$this->db->where("rekomendasi_id", $rekomendasi_id);
								$this->db->where("deleted", 0);
								$this->db->where("status_bpk", 4);
								$cek = $this->db->get()->row();
								if ($cek) {
									$this->db->select("*", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi");
									$this->db->where("rekomendasi_id", $rekomendasi_id);
									$this->db->where("deleted", 0);
									$this->db->where("status_bpk", 0);
									$cek = $this->db->get()->row();
									if ($cek) {
										$status_bpk = 2;
									} else {
										if ($result_tidak_dapat_tl_bpk) {
											$status_bpk = 3;
										} else {
											$status_bpk = 4;
										}
									}
								} else {
									if ($result_tidak_dapat_tl_bpk) {
										$this->db->select("*", false);
										$this->db->from("z_audit_eksternal_satker_rekomendasi");
										$this->db->where("rekomendasi_id", $rekomendasi_id);
										$this->db->where("deleted", 0);
										$this->db->where("status_bpk", 0);
										$cek = $this->db->get()->row();
										if ($cek) {
											$status_bpk = 2;
										} else {
											$status_bpk = 3;
										}
									} else {
										$status_bpk = 2;
									}
								}
							}
						} else {
							$status_bpk = 0;
						}
					} else {
						$status_bpk = 2;
					}
				} else {
					$status_bpk = 3;
				}
			} else {
				$status_bpk = 4;
			}
		} else {
			$status_bpk = 0;
		}

		$data = array(
			'status_bpk' => $status_bpk,
		);
		$this->db->where("id", $rekomendasi_id);
		$this->db->update("z_audit_eksternal_rekomendasi", $data);

		return true;
	}

	public function update_status_temuan_itjen($eksternal_temuan_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekomendasi");
		$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
		$this->db->where("deleted", 0);
		$this->db->where("status", 3);
		$result_tidak_dapat_tl_itjen = $this->db->get()->result();

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekomendasi");
		$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
		$this->db->where("deleted", 0);
		$this->db->where("status_bpk", 3);
		$result_tidak_dapat_tl_bpk = $this->db->get()->result();

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekomendasi");
		$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_rekomendasi");
			$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
			$this->db->where("deleted", 0);
			$this->db->where("status !=", 4);
			$cek = $this->db->get()->row();
			if ($cek) {
				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_rekomendasi");
				$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
				$this->db->where("deleted", 0);
				$this->db->where("status !=", 3);
				$cek = $this->db->get()->row();
				if ($cek) {
					$this->db->select("*", false);
					$this->db->from("z_audit_eksternal_rekomendasi");
					$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
					$this->db->where("deleted", 0);
					$this->db->where("status !=", 2);
					$cek = $this->db->get()->row();
					if ($cek) {
						$this->db->select("*", false);
						$this->db->from("z_audit_eksternal_rekomendasi");
						$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
						$this->db->where("deleted", 0);
						$this->db->where("status !=", 0);
						$cek = $this->db->get()->row();
						if ($cek) {
							$this->db->select("*", false);
							$this->db->from("z_audit_eksternal_rekomendasi");
							$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
							$this->db->where("deleted", 0);
							$this->db->where("status", 2);
							$cek = $this->db->get()->row();
							if ($cek) {
								$status_itjen = 2;
							} else {
								$this->db->select("*", false);
								$this->db->from("z_audit_eksternal_rekomendasi");
								$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
								$this->db->where("deleted", 0);
								$this->db->where("status", 4);
								$cek = $this->db->get()->row();
								if ($cek) {
									$this->db->select("*", false);
									$this->db->from("z_audit_eksternal_rekomendasi");
									$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
									$this->db->where("deleted", 0);
									$this->db->where("status", 0);
									$cek = $this->db->get()->row();
									if ($cek) {
										$status_itjen = 2;
									} else {
										if ($result_tidak_dapat_tl_itjen) {
											if ($result_tidak_dapat_tl_bpk) {
												$status_itjen = 3;
											} else {
												$status_itjen = 4;
											}
										} else {
											$status_itjen = 4;
										}
									}
								} else {
									if ($result_tidak_dapat_tl_itjen) {
										if ($result_tidak_dapat_tl_bpk) {
											$this->db->select("*", false);
											$this->db->from("z_audit_eksternal_rekomendasi");
											$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
											$this->db->where("deleted", 0);
											$this->db->where("status", 0);
											$cek = $this->db->get()->row();
											if ($cek) {
												$status_itjen = 2;
											} else {
												$status_itjen = 3;
											}
										} else {
											$status_itjen = 2;
										}
									} else {
										$status_itjen = 2;
									}
								}
							}
						} else {
							$status_itjen = 0;
						}
					} else {
						$status_itjen = 2;
					}
				} else {
					$status_itjen = 3;
				}
			} else {
				$status_itjen = 4;
			}
		} else {
			$status_itjen = 0;
		}

		$data = array(
			'status' => $status_itjen,
		);
		$this->db->where("id", $eksternal_temuan_id);
		$this->db->update("z_audit_eksternal_temuan", $data);

		return true;
	}

	public function update_status_temuan_bpk($eksternal_temuan_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekomendasi");
		$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
		$this->db->where("deleted", 0);
		$this->db->where("status_bpk", 3);
		$result_tidak_dapat_tl_bpk = $this->db->get()->result();

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_rekomendasi");
		$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek) {
			$this->db->select("*", false);
			$this->db->from("z_audit_eksternal_rekomendasi");
			$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
			$this->db->where("deleted", 0);
			$this->db->where("status_bpk !=", 4);
			$cek = $this->db->get()->row();
			if ($cek) {
				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_rekomendasi");
				$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
				$this->db->where("deleted", 0);
				$this->db->where("status_bpk !=", 3);
				$cek = $this->db->get()->row();
				if ($cek) {
					$this->db->select("*", false);
					$this->db->from("z_audit_eksternal_rekomendasi");
					$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
					$this->db->where("deleted", 0);
					$this->db->where("status_bpk !=", 2);
					$cek = $this->db->get()->row();
					if ($cek) {
						$this->db->select("*", false);
						$this->db->from("z_audit_eksternal_rekomendasi");
						$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
						$this->db->where("deleted", 0);
						$this->db->where("status_bpk !=", 0);
						$cek = $this->db->get()->row();
						if ($cek) {
							$this->db->select("*", false);
							$this->db->from("z_audit_eksternal_rekomendasi");
							$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
							$this->db->where("deleted", 0);
							$this->db->where("status_bpk", 2);
							$cek = $this->db->get()->row();
							if ($cek) {
								$status_bpk = 2;
							} else {
								$this->db->select("*", false);
								$this->db->from("z_audit_eksternal_rekomendasi");
								$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
								$this->db->where("deleted", 0);
								$this->db->where("status_bpk", 4);
								$cek = $this->db->get()->row();
								if ($cek) {
									$this->db->select("*", false);
									$this->db->from("z_audit_eksternal_rekomendasi");
									$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
									$this->db->where("deleted", 0);
									$this->db->where("status_bpk", 0);
									$cek = $this->db->get()->row();
									if ($cek) {
										$status_bpk = 2;
									} else {
										if ($result_tidak_dapat_tl_bpk) {
											$status_bpk = 3;
										} else {
											$status_bpk = 4;
										}
									}
								} else {
									if ($result_tidak_dapat_tl_bpk) {
										$this->db->select("*", false);
										$this->db->from("z_audit_eksternal_rekomendasi");
										$this->db->where("eksternal_temuan_id", $eksternal_temuan_id);
										$this->db->where("deleted", 0);
										$this->db->where("status_bpk", 0);
										$cek = $this->db->get()->row();
										if ($cek) {
											$status_bpk = 2;
										} else {
											$status_bpk = 3;
										}
									} else {
										$status_bpk = 2;
									}
								}
							}
						} else {
							$status_bpk = 0;
						}
					} else {
						$status_bpk = 2;
					}
				} else {
					$status_bpk = 3;
				}
			} else {
				$status_bpk = 4;
			}
		} else {
			$status_bpk = 0;
		}

		$data = array(
			'status_bpk' => $status_bpk,
		);
		$this->db->where("id", $eksternal_temuan_id);
		$this->db->update("z_audit_eksternal_temuan", $data);

		return true;
	}

	public function get_komentar_detail()
	{
		$tindaklanjut_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("z_manajemen_auditor c", "b.id = c.users_id", "LEFT");
		$this->db->where("a.tentang", "DETAIL TINDAKLANJUT EKSTERNAL");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $tindaklanjut_id);
		$this->db->order_by("a.created_on", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		Template::set_view('eksternal/widgets/get_komentar_detail');
		Template::render();
	}

	public function tindaklanjut_download_lampiran()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));
		$tindaklanjut_id       = base64_decode($this->uri->segment(5));

		$this->db->select("a.*, b.id as id_tl, b.tanggal as tanggal_tl, c.nomor as nomor_rekomendasi, h.kode as eselon", false);
		$this->db->from("z_audit_eksternal_lampiran a");
		$this->db->join("z_audit_eksternal_tindak_lanjut b", "a.kode = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c", "b.rekomendasi_satker_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d", "b.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan e", "b.eksternal_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_eksternal f", "b.eksternal_id = f.id AND f.deleted = 0");
		$this->db->join("z_manajemen_auditee g", "c.satker_id = g.id AND g.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee h", "g.esselon_id = h.id AND h.deleted = 0", "LEFT");
		$this->db->where("a.kategori", "TINDAKLANJUT");
		$this->db->where("a.kode", $tindaklanjut_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		if ($result) {
			$this->load->library('zip');

			foreach ($result as $row) {
				$filepath = FCPATH . '/uploads/lampiran/tlhp/' . $row->file_pendukung;
				$this->zip->read_file($filepath, $row->file_pendukung);
			}
			// Download
			$filename = $row->eselon . " - Bukti Dukung TL " . tanggal($row->tanggal_tl) . ".zip";
			$this->zip->download($filename);
		} else {
			Template::set_message('Lampiran Bukti Tindaklanjut tidak tersedia', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
		}
	}

	public function tindaklanjut_download_lampiran_all()
	{
		$this->auth->restrict('Tlhp.Eksternal.Pemantauan');
		$rekomendasi_satker_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.id as id_tl, b.tanggal as tanggal_tl, c.nomor as nomor_rekomendasi, h.kode as eselon", false);
		$this->db->from("z_audit_eksternal_lampiran a");
		$this->db->join("z_audit_eksternal_tindak_lanjut b", "a.kode = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c", "b.rekomendasi_satker_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d", "b.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan e", "b.eksternal_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_eksternal f", "b.eksternal_id = f.id AND f.deleted = 0");
		$this->db->join("z_manajemen_auditee g", "c.satker_id = g.id AND g.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee h", "g.esselon_id = h.id AND h.deleted = 0", "LEFT");
		$this->db->where("a.kategori", "TINDAKLANJUT");
		$this->db->where("b.rekomendasi_satker_id", $rekomendasi_satker_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		if ($result) {
			$this->load->library('zip');

			foreach ($result as $row) {
				$filepath = FCPATH . '/uploads/lampiran/tlhp/' . $row->file_pendukung;
				$this->zip->read_file($filepath, $row->id_tl . "-" . $row->tanggal_tl . "/" . $row->file_pendukung);
			}
			// Download
			$filename = $row->eselon . " - Bukti Dukung Rekomendasi " . $row->nomor_rekomendasi . ".zip";
			$this->zip->download($filename);
		} else {
			Template::set_message('Lampiran Bukti Tindaklanjut tidak tersedia', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/tindaklanjut/' . base64_encode($rekomendasi_satker_id));
		}
	}

	public function update_persentase_penyelesaian_tl($by, $rekomendasi_satker_id, $persentase)
	{
		if ($by == 'satker') {
			$data_rekomendasi['progress_satker'] = $persentase;
		} else {
			$data_rekomendasi['progress_itjen']  = $persentase;
		}

		$this->db->where("id", $rekomendasi_satker_id);
		$this->db->update("z_audit_eksternal_satker_rekomendasi", $data_rekomendasi);
	}

	public function eksternal_rekap_pemantauan()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_rekap_pemantauan');
		if ($this->input->post('cari')) {
			$tahun 		  = $this->input->post('tahun[]');
			$eksternal_id = $this->input->post('eksternal_id[]');
			$eselon_id    = $this->input->post('eselon_id[]');
		}

		if ($this->input->post('cetak')) {
			$this->eksternal_rekap_pemantauan_excel();
		}

		if (count($tahun) > 0) {
			$where_tahun = '(';
			for ($i = 0; $i < count($tahun); $i++) {
				if ($i == count($tahun) - 1) {
					$where_tahun .= "a.tahun_audit = $tahun[$i] ";
				} else {
					$where_tahun .= "a.tahun_audit = $tahun[$i] OR ";
				}
			}
			$where_tahun .= ')';
		}

		if (count($eksternal_id) > 0) {
			$where_eksternal_id = '(';
			for ($i = 0; $i < count($eksternal_id); $i++) {
				if ($i == count($eksternal_id) - 1) {
					$where_eksternal_id .= "a.id = $eksternal_id[$i] ";
				} else {
					$where_eksternal_id .= "a.id = $eksternal_id[$i] OR ";
				}
			}
			$where_eksternal_id .= ')';
		}

		if (count($eselon_id) > 0) {
			$where_eselon_id = '(';
			for ($i = 0; $i < count($eselon_id); $i++) {
				if ($i == count($eselon_id) - 1) {
					$where_eselon_id .= "e.id = $eselon_id[$i] ";
				} else {
					$where_eselon_id .= "e.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		$this->db->select("a.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, c.id as rekomendasi_satker_id, c.rekomendasi_deskripsi, c.nilai as nilai_rekomendasi, c.sesuai_itjen, c.belum_sesuai_itjen, c.belum_tl_itjen, c.tidak_dapat_tl_itjen, c.sesuai_bpk, c.belum_sesuai_bpk, c.belum_tl_bpk, c.tidak_dapat_tl_bpk, c.status as status_itjen, c.status_bpk, e.id as eselon_id, e.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c", "c.eksternal_temuan_id = b.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi x", "c.rekomendasi_id = x.id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee d", "c.satker_id = d.id", "LEFT");
		$this->db->join("z_manajemen_auditee e", "d.esselon_id = e.id", "LEFT");
		$this->db->where("a.deleted", 0);
		if (count($tahun) > 0) {
			$this->db->where($where_tahun);
		}
		if (count($eksternal_id) > 0) {
			$this->db->where($where_eksternal_id);
		}
		if (count($eselon_id) > 0) {
			$this->db->where($where_eselon_id);
		}
		// $this->db->where("b.judul != 'BLANK'");
		$this->db->order_by("e.kode", "ASC");
		$this->db->order_by("a.judul", "ASC");
		$this->db->order_by("a.tahun_audit", "ASC");
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("c.nomor", "ASC");
		$this->db->group_by("c.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode ASC")->result();
		foreach ($query_eselon as $row) {
			$list_eselon[$row->id] = $row->kode;
		}
		Template::set('list_eselon', $list_eselon);

		Template::set('tahun', $tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('toolbar_title', 'Rekap Laporan Eksternal BPK');
		Template::render('wide_simwas');
	}

	public function eksternal_rekap_pemantauan_excel()
	{
		$tahun 		  = $this->input->post('tahun[]');
		$eksternal_id = $this->input->post('eksternal_id[]');
		$eselon_id    = $this->input->post('eselon_id[]');

		if (count($tahun) > 0) {
			$where_tahun = '(';
			for ($i = 0; $i < count($tahun); $i++) {
				if ($i == count($tahun) - 1) {
					$where_tahun .= "a.tahun_audit = $tahun[$i] ";
				} else {
					$where_tahun .= "a.tahun_audit = $tahun[$i] OR ";
				}
			}
			$where_tahun .= ')';
		}

		if (count($eksternal_id) > 0) {
			$where_eksternal_id = '(';
			for ($i = 0; $i < count($eksternal_id); $i++) {
				if ($i == count($eksternal_id) - 1) {
					$where_eksternal_id .= "a.id = $eksternal_id[$i] ";
				} else {
					$where_eksternal_id .= "a.id = $eksternal_id[$i] OR ";
				}
			}
			$where_eksternal_id .= ')';
		}

		if (count($eselon_id) > 0) {
			$where_eselon_id = '(';
			for ($i = 0; $i < count($eselon_id); $i++) {
				if ($i == count($eselon_id) - 1) {
					$where_eselon_id .= "e.id = $eselon_id[$i] ";
				} else {
					$where_eselon_id .= "e.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		$this->db->select("a.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, c.id as rekomendasi_satker_id, c.rekomendasi_deskripsi, c.nilai as nilai_rekomendasi, c.sesuai_itjen, c.belum_sesuai_itjen, c.belum_tl_itjen, c.tidak_dapat_tl_itjen, c.sesuai_bpk, c.belum_sesuai_bpk, c.belum_tl_bpk, c.tidak_dapat_tl_bpk, c.status as status_itjen, c.status_bpk, e.id as eselon_id, e.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c", "c.eksternal_temuan_id = b.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi x", "c.rekomendasi_id = x.id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee d", "c.satker_id = d.id", "LEFT");
		$this->db->join("z_manajemen_auditee e", "d.esselon_id = e.id", "LEFT");
		$this->db->where("a.deleted", 0);
		if (count($tahun) > 0) {
			$this->db->where($where_tahun);
		}
		if (count($eksternal_id) > 0) {
			$this->db->where($where_eksternal_id);
		}
		if (count($eselon_id) > 0) {
			$this->db->where($where_eselon_id);
		}
		// $this->db->where("b.judul != 'BLANK'");
		$this->db->order_by("e.kode", "ASC");
		$this->db->order_by("a.judul", "ASC");
		$this->db->order_by("a.tahun_audit", "ASC");
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("c.nomor", "ASC");
		$this->db->group_by("c.id");
		$result = $this->db->get()->result_array();

		include APPPATH . 'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;
		// Settingan awal fil excel
		$excel->getProperties()->setCreator('My Notes Code')
			->setLastModifiedBy('My Notes Code')
			->setTitle("Laporan TLHP Rinci")
			->setDescription("Laporan TLHP Rinci")
			->setKeywords("Laporan TLHP Rinci");

		// table header
		$excel->getActiveSheet()->setCellValue('A1', 'NO');
		$excel->getActiveSheet()->mergeCells('A1:A3');
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);

		$excel->getActiveSheet()->setCellValue('B1', 'Eselon I');
		$excel->getActiveSheet()->mergeCells('B1:B3');
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('C1', 'Temuan Pemeriksaan');
		$excel->getActiveSheet()->mergeCells('C1:E2');
		$excel->getActiveSheet()->setCellValue('C3', 'Judul');
		$excel->getActiveSheet()->setCellValue('D3', 'Jml');
		$excel->getActiveSheet()->setCellValue('E3', 'Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('F1', 'Rekomendasi');
		$excel->getActiveSheet()->mergeCells('F1:H2');
		$excel->getActiveSheet()->setCellValue('F3', 'Uraian');
		$excel->getActiveSheet()->setCellValue('G3', 'Jml');
		$excel->getActiveSheet()->setCellValue('H3', 'Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('I1', 'Tindak Lanjut Entitas yang Diperiksa');
		$excel->getActiveSheet()->mergeCells('I1:I3');
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(50);

		$excel->getActiveSheet()->setCellValue('J1', 'Hasil Pemantauan Tindak Lanjut');
		$excel->getActiveSheet()->mergeCells('J1:Q1');
		$excel->getActiveSheet()->setCellValue('J2', 'Sesuai dengan Rekomendasi');
		$excel->getActiveSheet()->mergeCells('J2:K2');
		$excel->getActiveSheet()->setCellValue('L2', 'Belum Sesuai dan dalam Proses Tindak Lanjut');
		$excel->getActiveSheet()->mergeCells('L2:M2');
		$excel->getActiveSheet()->setCellValue('N2', 'Belum Ditindaklanjuti');
		$excel->getActiveSheet()->mergeCells('N2:O2');
		$excel->getActiveSheet()->setCellValue('P2', 'Tidak Dapat Ditindaklanjuti dgn Alasan yang Sah');
		$excel->getActiveSheet()->mergeCells('P2:Q2');
		$excel->getActiveSheet()->setCellValue('J3', 'Jml');
		$excel->getActiveSheet()->setCellValue('K3', 'Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('L3', 'Jml');
		$excel->getActiveSheet()->setCellValue('M3', 'Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('N3', 'Jml');
		$excel->getActiveSheet()->setCellValue('O3', 'Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('P3', 'Jml');
		$excel->getActiveSheet()->setCellValue('Q3', 'Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('P')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('Q')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('R1', 'Kesimpulan');
		$excel->getActiveSheet()->mergeCells('R1:R3');
		$excel->getActiveSheet()->getColumnDimension('R')->setWidth(30);

		$excel->getActiveSheet()->setCellValue('S1', 'Nilai Penyerahan Aset atau Penyetoran Uang ke Kas Negara / Daerah / Perusahaan');
		$excel->getActiveSheet()->mergeCells('S1:S3');
		$excel->getActiveSheet()->getColumnDimension('S')->setWidth(20);
		// end table header

		$excel->getActiveSheet()->getStyle('A1:S3')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:S3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:S3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:S999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getRowDimension('2')->setRowHeight(50);

		$excel->getActiveSheet()->getStyle('A4:A999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A4:A999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('B4:B999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('B4:B999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('C4:C999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('C4:C999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('D4:D999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('D4:D999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('E4:E999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('E4:E999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('F4:F999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('F4:F999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('G4:G999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('G4:G999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('H4:H999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('H4:H999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('I4:I999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('I4:I999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('J4:J999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('J4:J999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('K4:K999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('K4:K999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('L4:L999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('L4:L999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('M4:M999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('M4:M999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('N4:N999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('N4:N999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('O4:O999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('O4:O999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('P4:P999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('P4:P999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('Q4:Q999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('Q4:Q999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('R4:R999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('R4:R999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('S4:S999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('S4:S999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$jumlah_data = count($result);
		$no                           = 1;
		$eselon_kode                  = '';
		$judul_lhp                    = '';
		$judul_temuan                 = '';
		$rekomendasi_deskripsi        = '';

		$t_jml_rekomendasi            = 0;
		$t_nilai_rekomendasi          = 0;
		$t_jml_sesuai_itjen           = 0;
		$t_nilai_sesuai_itjen         = 0;
		$t_jml_belum_sesuai_itjen     = 0;
		$t_nilai_belum_sesuai_itjen   = 0;
		$t_jml_belum_tl_itjen         = 0;
		$t_nilai_belum_tl_itjen       = 0;
		$t_jml_tidak_dapat_tl_itjen   = 0;
		$t_nilai_tidak_dapat_tl_itjen = 0;
		$t_nilai_aset                 = 0;
		$j = 4;

		for ($i = 0; $i < $jumlah_data; $i++) {
			if ($result[$i]['status_itjen'] == 4) {
				$status_sesuai_itjen         = 1;
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = '';
			} else if ($result[$i]['status_itjen'] == 2) {
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = 1;
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = '';
			} else if ($result[$i]['status_itjen'] == 3) {
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = 1;
			} else {
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = 1;
				$status_tidak_dapat_tl_itjen = '';
			}

			$this->db->select("*");
			$this->db->from("z_audit_eksternal_tindak_lanjut");
			$this->db->where("rekomendasi_satker_id", $result[$i]['rekomendasi_satker_id']);
			$this->db->where("deleted", 0);
			$this->db->order_by("tanggal", "DESC");
			$tindaklanjut = $this->db->get()->result();

			$t_jml_rekomendasi            += 1;
			$t_nilai_rekomendasi          += $result[$i]['nilai_rekomendasi'];
			$t_jml_sesuai_itjen           += $status_sesuai_itjen;
			$t_nilai_sesuai_itjen         += $result[$i]['sesuai_itjen'];
			$t_jml_belum_sesuai_itjen     += $status_belum_sesuai_itjen;
			$t_nilai_belum_sesuai_itjen   += $result[$i]['belum_sesuai_itjen'];
			$t_jml_belum_tl_itjen         += $status_belum_tl_itjen;
			$t_nilai_belum_tl_itjen       += $result[$i]['belum_tl_itjen'];
			$t_jml_tidak_dapat_tl_itjen   += $status_tidak_dapat_tl_itjen;
			$t_nilai_tidak_dapat_tl_itjen += $result[$i]['tidak_dapat_tl_itjen'];
			$t_nilai_aset                 += $result[$i]['sesuai_itjen'];

			if ($judul_lhp != $result[$i]['judul_lhp']) {
				if ($i > 0) {
					$j = $j + 1;
				}

				$excel->getActiveSheet()->setCellValue('B' . $j, $result[$i]['judul_lhp']);
				$excel->getActiveSheet()->mergeCells('B' . $j . ':S' . $j);

				$j = $j + 1;
			} else {
				$j = $j + 1;
			}

			if ($judul_temuan != $result[$i]['judul_temuan']) {
				$excel->getActiveSheet()->setCellValue('A' . $j, $no++);
			}
			if ($judul_temuan != $result[$i]['judul_temuan']) {
				$excel->getActiveSheet()->setCellValue('B' . $j, $result[$i]['eselon_kode']);
			}
			if ($judul_temuan != $result[$i]['judul_temuan']) {
				$excel->getActiveSheet()->setCellValue('C' . $j, $result[$i]['judul_temuan']);
			}
			if ($judul_temuan != $result[$i]['judul_temuan']) {
				$excel->getActiveSheet()->setCellValue('D' . $j, '1');
			}
			if ($judul_temuan != $result[$i]['judul_temuan']) {
				$excel->getActiveSheet()->setCellValue('E' . $j, rupiah($result[$i]['nilai_temuan']));
			}

			if (trim($result[$i]['rekomendasi_deskripsi']) != '') {
				$uraian_rekomendasi = $wizard_html->toRichTextObject($result[$i]['rekomendasi_deskripsi'] . '<br>');
			} else {
				$uraian_rekomendasi = "\n";
			}
			$excel->getActiveSheet()->setCellValue('F' . $j, $uraian_rekomendasi);

			$excel->getActiveSheet()->setCellValue('G' . $j, rupiah(1));

			$excel->getActiveSheet()->setCellValue('H' . $j, rupiah($result[$i]['nilai_rekomendasi']));

			$uraian_tl = '';
			foreach ($tindaklanjut as $row_tl) {
				if (trim($row_tl->deskripsi) != '') {
					$uraian_tl .= $wizard_html->toRichTextObject($row_tl->deskripsi);
					$uraian_tl .= "\n";
					$uraian_tl .= "\n";
				} else {
					$uraian_tl .= "\n";
				}
			}

			$excel->getActiveSheet()->setCellValue('I' . $j, $uraian_tl);
			$excel->getActiveSheet()->setCellValue('J' . $j, $status_sesuai_itjen);
			$excel->getActiveSheet()->setCellValue('K' . $j, rupiah($result[$i]['sesuai_itjen']));
			$excel->getActiveSheet()->setCellValue('L' . $j, $status_belum_sesuai_itjen);
			$excel->getActiveSheet()->setCellValue('M' . $j, rupiah($result[$i]['belum_sesuai_itjen']));
			$excel->getActiveSheet()->setCellValue('N' . $j, $status_belum_tl_itjen);
			$excel->getActiveSheet()->setCellValue('O' . $j, rupiah($result[$i]['belum_tl_itjen']));
			$excel->getActiveSheet()->setCellValue('P' . $j, $status_tidak_dapat_tl_itjen);
			$excel->getActiveSheet()->setCellValue('Q' . $j, rupiah($result[$i]['tidak_dapat_tl_itjen']));
			$excel->getActiveSheet()->setCellValue('R' . $j, '');
			$excel->getActiveSheet()->setCellValue('S' . $j, rupiah($result[$i]['sesuai_itjen']));

			$eselon_kode           = $result[$i]['eselon_kode'];
			$judul_lhp             = $result[$i]['judul_lhp'];
			$judul_temuan          = $result[$i]['judul_temuan'];
			$rekomendasi_deskripsi = $result[$i]['rekomendasi_deskripsi'];
			$j = $j;
		}
		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Laporan TLHP Rinci");
		$excel->setActiveSheetIndex(0);
		$fileName = 'Laporan TLHP Rinci.xlsx';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="' . $fileName . '"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$objWriter->save('php://output');
		exit();
	}

	public function arsip_tlhp()
	{
		$this->auth->restrict('Tlhp.Eksternal.Arsip_tlhp');
		if ($this->input->post('cari')) {
			$tahun_audit    	 = $this->input->post('tahun_audit');
			$eksternal_id   	 = $this->input->post('eksternal_id');
			$eksternal_temuan_id = $this->input->post('eksternal_temuan_id');
			$inspektorat_id 	 = $this->input->post('inspektorat_id');
			$eselon_id      	 = $this->input->post('eselon_id');
			$satker_id      	 = $this->input->post('satker_id');
			$status_tl      	 = $this->input->post('status_tl');
			$status_itjen   	 = $this->input->post('status_itjen');
			$status_bpk     	 = $this->input->post('status_bpk');
			$tanggal_awal   	 = $this->input->post('tanggal_awal');
			$tanggal_akhir  	 = $this->input->post('tanggal_akhir');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);

			$this->db->select('a.*');
			$this->db->from('z_audit_eksternal_temuan a');
			$this->db->join('z_audit_eksternal b', 'a.eksternal_id = b.id AND b.deleted = 0');
			if ($eksternal_id != 'ALL') {
				$this->db->where('a.eksternal_id', $eksternal_id);
			}
			$this->db->where('a.deleted', 0);
			$this->db->order_by('a.nomor', 'ASC');
			$this->db->group_by('a.id');
			$query_temuan =  $this->db->get()->result();
			$list_temuan['ALL'] = 'Pilih Semua';
			foreach ($query_temuan as $row) {
				$list_temuan[$row->id] = $row->nomor . '. ' . $row->judul;
			}
			Template::set('list_temuan', $list_temuan);
		} else {
			$tahun_audit    	 = date('Y');
			$eksternal_id   	 = 'ALL';
			$eksternal_temuan_id = 'ALL';
			$inspektorat_id 	 = 'ALL';
			$eselon_id      	 = 'ALL';
			$satker_id      	 = 'ALL';
			$status_tl      	 = 'ALL';
			$status_itjen   	 = 'ALL';
			$status_bpk     	 = 'ALL';
			$tanggal_awal   	 = date('Y-01-01');
			$tanggal_akhir  	 = date('Y-12-t');

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);

			$list_temuan['ALL'] = 'Pilih Semua';
			Template::set('list_temuan', $list_temuan);
		}

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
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

		$list_lhp['ALL'] = 'Pilih Semua';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_inspektorat['ALL'] = 'Pilih Semua';
			$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id NOT IN ('1','2') ORDER BY nama ASC")->result();
			foreach ($query_inspektorat as $row) {
				$list_inspektorat[$row->id] = $row->nama;
			}
			Template::set('list_inspektorat', $list_inspektorat);

			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$list_inspektorat['ALL'] = 'Pilih Semua';
				Template::set('list_inspektorat', $list_inspektorat);

				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon_id = $cek_auditee;
				if ($eselon_id != '' || $eselon_id != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());

				$list_inspektorat['ALL'] = 'Pilih Semua';
				$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$cek_inspektorat' ORDER BY nama ASC")->result();
				foreach ($query_inspektorat as $row) {
					$list_inspektorat[$row->id] = $row->nama;
				}
				Template::set('list_inspektorat', $list_inspektorat);

				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			}
		}

		if ($this->session->userdata('role_id') == 31) {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND status IN('9','12') AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		} else {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		}

		$list_status = array(
			'ALL' => 'Pilih Semua',
			'0' => 'Belum Ditindaklanjuti',
			'2' => 'Belum Sesuai',
			'3' => 'Tidak Dapat Ditindaklanjuti',
			'4' => 'Sudah Sesuai',
		);
		Template::set('list_status', $list_status);

		$lhp = $this->audit_eksternal_model->get_arsip_eksternal($tahun_audit, $eksternal_id, $eksternal_temuan_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir);
		Template::set('lhp', $lhp);

		Template::set('tahun_audit', $tahun_audit);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eksternal_temuan_id', $eksternal_temuan_id);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('status_tl', $status_tl);
		Template::set('status_itjen', $status_itjen);
		Template::set('status_bpk', $status_bpk);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title', 'Arsip Tindak Lanjut Hasil Pemeriksaan BPK');
		Template::render();
	}

	public function arsip_tlhp_preview()
	{
		$this->auth->restrict('Tlhp.Eksternal.Arsip_tlhp');
		$lampiran_id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title', 'Preview File Pendukung');
		Template::render();
	}

	public function arsip_tlhp_download()
	{
		$this->auth->restrict('Tlhp.Eksternal.Arsip_tlhp');
		$tahun_audit    	 = base64_decode($this->uri->segment(4));
		$eksternal_id   	 = base64_decode($this->uri->segment(5));
		$eksternal_temuan_id = base64_decode($this->uri->segment(6));
		$inspektorat_id 	 = base64_decode($this->uri->segment(7));
		$eselon_id      	 = base64_decode($this->uri->segment(8));
		$satker_id      	 = base64_decode($this->uri->segment(9));
		$status_tl      	 = base64_decode($this->uri->segment(10));
		$status_itjen   	 = base64_decode($this->uri->segment(11));
		$status_bpk     	 = base64_decode($this->uri->segment(12));
		$tanggal_awal   	 = base64_decode($this->uri->segment(13));
		$tanggal_akhir  	 = base64_decode($this->uri->segment(14));

		$this->load->library('zip');

		$lhp = $this->audit_eksternal_model->get_arsip_eksternal($tahun_audit, $eksternal_id, $eksternal_temuan_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir);

		foreach ($lhp as $row_lhp) {
			$temuan = $this->audit_eksternal_model->get_arsip_eksternal_temuan($tahun_audit, $row_lhp->id, $eksternal_temuan_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir);
			if ($temuan) {
				foreach ($temuan as $row_temuan) {
					$rekomendasi = $this->audit_eksternal_model->get_arsip_eksternal_rekomendasi($tahun_audit, $row_lhp->id, $row_temuan->id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir);
					if ($rekomendasi) {
						$no_rek = 1;
						foreach ($rekomendasi as $row_rekomendasi) {
							$tindaklanjut = $this->audit_eksternal_model->get_arsip_eksternal_tindaklanjut($tahun_audit, $row_lhp->id, $row_temuan->id, $row_rekomendasi->id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir);
							if ($tindaklanjut) {
								foreach ($tindaklanjut as $row_tl) {
									$lampiran = $this->audit_eksternal_model->get_arsip_eksternal_lampiran($row_tl->id, 'TINDAKLANJUT');
									if ($lampiran) {
										foreach ($lampiran as $row_lampiran) {
											$filepath = FCPATH . '/uploads/lampiran/tlhp/' . $row_lampiran->file_pendukung;
											$this->zip->read_file($filepath, $row_lhp->judul . '/TP.' . $row_temuan->nomor . '/TP.' . $row_temuan->nomor . '-REK.' . $row_rekomendasi->nomor_rekomendasi . '/' . $row_tl->unit_kerja . ' - ' . tanggal2($row_tl->tanggal) . '/' . $row_lampiran->file_pendukung);
										}
									}
								}
							}
							$no_rek++;
						}
					}
				}
			}
		}

		$filename = "Arsip TLHP BPK Periode " . tanggal2($tanggal_awal) . " - " . tanggal2($tanggal_akhir) . ".zip";
		$this->zip->download($filename);
	}

	public function matriks_bpk()
	{
		// $this->auth->restrict('Tlhp.Eksternal.Matriks_bpk');
		if ($this->input->post('cari')) {
			$tahun_audit    = $this->input->post('tahun_audit');
			$eksternal_id   = $this->input->post('eksternal_id');
			$inspektorat_id = $this->input->post('inspektorat_id');
			$eselon_id      = $this->input->post('eselon_id');
			$satker_id      = $this->input->post('satker_id');
			$status_tl      = $this->input->post('status_tl');
			$status_itjen   = $this->input->post('status_itjen');
			$status_bpk     = $this->input->post('status_bpk');
			$tanggal_awal   = $this->input->post('tanggal_awal');
			$tanggal_akhir  = $this->input->post('tanggal_akhir');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);
		} else {
			$tahun_audit    = date('Y');
			$eksternal_id   = 'ALL';
			$inspektorat_id = 'ALL';
			$eselon_id      = 'ALL';
			$satker_id      = 'ALL';
			$status_tl      = 'ALL';
			$status_itjen   = 'ALL';
			$status_bpk     = 'ALL';
			$tanggal_awal   = date('Y-01-01');
			$tanggal_akhir  = date('Y-12-t');

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);
		}

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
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

		$list_lhp['ALL'] = 'Pilih Semua';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
			$list_inspektorat['ALL'] = 'Pilih Semua';
			$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id NOT IN ('1','2') ORDER BY nama ASC")->result();
			foreach ($query_inspektorat as $row) {
				$list_inspektorat[$row->id] = $row->nama;
			}
			Template::set('list_inspektorat', $list_inspektorat);

			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) {
				$list_inspektorat['ALL'] = 'Pilih Semua';
				Template::set('list_inspektorat', $list_inspektorat);

				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon_id = $cek_auditee;
				if ($eselon_id != '' || $eselon_id != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());

				$list_inspektorat['ALL'] = 'Pilih Semua';
				$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$cek_inspektorat' ORDER BY nama ASC")->result();
				foreach ($query_inspektorat as $row) {
					$list_inspektorat[$row->id] = $row->nama;
				}
				Template::set('list_inspektorat', $list_inspektorat);

				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			}
		}

		if ($this->session->userdata('role_id') == 31) {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND status IN('9','12') AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		} else {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		}

		$list_status = array(
			'ALL' => 'Pilih Semua',
			'0' => 'Belum Ditindaklanjuti',
			'2' => 'Belum Sesuai',
			'3' => 'Tidak Dapat Ditindaklanjuti',
			'4' => 'Sudah Sesuai',
		);
		Template::set('list_status', $list_status);

		$header = $this->audit_eksternal_model->get_header_matriks_bpk($tahun_audit, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir);
		Template::set('header', $header);

		Template::set('tahun_audit', $tahun_audit);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('status_tl', $status_tl);
		Template::set('status_itjen', $status_itjen);
		Template::set('status_bpk', $status_bpk);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title', 'Matriks Tindak Lanjut Hasil Pemeriksaan BPK');
		Template::render('wide_simwas');
	}

	// public function migrasi_lampiran_lhp()
	// {
	// 	$this->db->select("*");
	// 	$this->db->from("z_audit_eksternal");
	// 	$this->db->where("deleted", 0);
	// 	$this->db->where("lampiran !=", null);
	// 	$result = $this->db->get()->result();
	// 	if ($result) {
	// 		foreach ($result as $row) {
	// 			$data_lampiran = array(
	// 				"kode"       => $row->id,
	// 				"kategori"   => 'LHP',
	// 				"keterangan" => $row->judul,
	// 			);
	// 			$data_lampiran['file_pendukung']   = $row->lampiran;
	// 			$data_lampiran['file_ukuran']      = null;
	// 			$data_lampiran['file_tipe']        = 'pdf';
	// 			$data_lampiran['created_by']       = $this->auth->user_id();
	// 			$data_lampiran['created_username'] = $this->auth->user_name();
	// 			$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
	// 			$this->audit_eksternal_lampiran_model->insert($data_lampiran);
	// 		}
	// 	}

	// 	die('OK');
	// }

	public function eksternal_rekap_pemantauan_bpk_excel()
	{
		$eksternal_id  = $this->uri->segment(4);
		$status_tl     = $this->uri->segment(5);
		$tanggal_awal  = $this->uri->segment(6);
		$tanggal_akhir = $this->uri->segment(7);

		$this->db->select("a.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, c.id as rekomendasi_satker_id, c.rekomendasi_deskripsi, SUM(c.nilai) as nilai_rekomendasi, SUM(c.sesuai_itjen) as sesuai_itjen, SUM(c.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(c.belum_tl_itjen) as belum_tl_itjen, SUM(c.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(c.sesuai_bpk) as sesuai_bpk, SUM(c.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(c.belum_tl_bpk) as belum_tl_bpk, SUM(c.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk, d.id as rekomendasi_id, c.status as status_itjen, c.status_bpk, d.deskripsi as rekomendasi_deskripsi_bpk, e.id as eselon_id, e.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","c.eksternal_temuan_id = b.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d","c.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","c.satker_id = e.id","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x","c.id = x.rekomendasi_satker_id AND x.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $eksternal_id);
		if ($status_tl != 'ALL')
		{
			$this->db->where("x.status", $status_tl);
		}
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("c.nomor", "ASC");
		$this->db->group_by("d.id");
		$result = $this->db->get()->result_array();

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;

		// table header
		$excel->getActiveSheet()->setCellValue('A1','NO');
		$excel->getActiveSheet()->mergeCells('A1:A3');
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);

		$excel->getActiveSheet()->setCellValue('B1','Temuan Pemeriksaan');
		$excel->getActiveSheet()->mergeCells('B1:D2');
		$excel->getActiveSheet()->setCellValue('B3','Judul');
		$excel->getActiveSheet()->setCellValue('C3','Jml');
		$excel->getActiveSheet()->setCellValue('D3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('E1','Rekomendasi');
		$excel->getActiveSheet()->mergeCells('E1:G2');
		$excel->getActiveSheet()->setCellValue('E3','Uraian');
		$excel->getActiveSheet()->setCellValue('F3','Jml');
		$excel->getActiveSheet()->setCellValue('G3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('H1','Tindak Lanjut Entitas yang Diperiksa');
		$excel->getActiveSheet()->mergeCells('H1:H3');
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(50);

		$excel->getActiveSheet()->setCellValue('I1','Hasil Pemantauan Tindak Lanjut');
		$excel->getActiveSheet()->mergeCells('I1:P1');
		$excel->getActiveSheet()->setCellValue('I2','Sesuai dengan Rekomendasi');
		$excel->getActiveSheet()->mergeCells('I2:J2');
		$excel->getActiveSheet()->setCellValue('K2','Belum Sesuai dan dalam Proses Tindak Lanjut');
		$excel->getActiveSheet()->mergeCells('K2:L2');
		$excel->getActiveSheet()->setCellValue('M2','Belum Ditindaklanjuti');
		$excel->getActiveSheet()->mergeCells('M2:N2');
		$excel->getActiveSheet()->setCellValue('O2','Tidak Dapat Ditindaklanjuti dgn Alasan yang Sah');
		$excel->getActiveSheet()->mergeCells('O2:P2');
		$excel->getActiveSheet()->setCellValue('I3','Jml');
		$excel->getActiveSheet()->setCellValue('J3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('K3','Jml');
		$excel->getActiveSheet()->setCellValue('L3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('M3','Jml');
		$excel->getActiveSheet()->setCellValue('N3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('O3','Jml');
		$excel->getActiveSheet()->setCellValue('P3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('P')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('Q1','Kesimpulan');
		$excel->getActiveSheet()->mergeCells('Q1:Q3');
		$excel->getActiveSheet()->getColumnDimension('Q')->setWidth(30);

		$excel->getActiveSheet()->setCellValue('R1','Nilai Penyerahan Aset atau Penyetoran Uang ke Kas Negara / Daerah / Perusahaan');
		$excel->getActiveSheet()->mergeCells('R1:R3');
		$excel->getActiveSheet()->getColumnDimension('R')->setWidth(20);


		// end table header
		$excel->getActiveSheet()->getStyle('A1:R3')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:R3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:R3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:R999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getRowDimension('2')->setRowHeight(50);

		$excel->getActiveSheet()->getStyle('H4:H999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('H4:H999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('I4:I999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('I4:I999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('J4:J999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('J4:J999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('K4:K999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('K4:K999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('L4:L999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('L4:L999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('M4:M999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('M4:M999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('N4:N999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('N4:N999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('O4:O999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('O4:O999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('P4:P999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('P4:P999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('Q4:Q999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('Q4:Q999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('R4:R999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('R4:R999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$jumlah_data= count($result);
		$no                           = 1;
		$judul_lhp                    = '';
		$judul_temuan                 = '';
		$rekomendasi_deskripsi        = '';

		$t_jml_rekomendasi            = 0;
		$t_nilai_rekomendasi          = 0;
		$t_jml_sesuai_itjen           = 0;
		$t_nilai_sesuai_itjen         = 0;
		$t_jml_belum_sesuai_itjen     = 0;
		$t_nilai_belum_sesuai_itjen   = 0;
		$t_jml_belum_tl_itjen         = 0;
		$t_nilai_belum_tl_itjen       = 0;
		$t_jml_tidak_dapat_tl_itjen   = 0;
		$t_nilai_tidak_dapat_tl_itjen = 0;
		$t_nilai_aset                 = 0;
		for ($i=0; $i < $jumlah_data; $i++)
		{
			$j = $i+4;

			if ($result[$i]['status_itjen'] == 4)
			{
				$status_sesuai_itjen         = 1;
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = '';
			}
			else if ($result[$i]['status_itjen'] == 2)
			{
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = 1;
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = '';
			}
			else if ($result[$i]['status_itjen'] == 3)
			{
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = 1;
			}
			else
			{
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = 1;
				$status_tidak_dapat_tl_itjen = '';
			}

			$this->db->select("b.*, e.kode as eselon_kode");
			$this->db->from("z_audit_eksternal_satker_rekomendasi a");
			$this->db->join("z_audit_eksternal_tindak_lanjut b","b.rekomendasi_satker_id = a.id AND b.deleted = 0");
			$this->db->join("z_audit_eksternal_rekomendasi c","a.rekomendasi_id = c.id AND c.deleted = 0");
			$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.rekomendasi_id",$result[$i]['rekomendasi_id']);
			$this->db->where("a.deleted",0);
			if ($status_tl != 'ALL')
			{
				$this->db->where("b.status", $status_tl);
			}
			$this->db->where("b.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
			$this->db->order_by("tanggal", "DESC");
			$this->db->order_by("e.kode");
			$tindaklanjut = $this->db->get()->result();

			if ($judul_lhp != $result[$i]['judul_lhp'])
			{
				if ($i > 0)
				{
					$j = $j + 1;
				}

				$excel->getActiveSheet()->setCellValue('B'.$j, $result[$i]['judul_lhp']);
				$excel->getActiveSheet()->mergeCells('B'.$j.':R'.$j);

				$j = $j + 1;
			}
			else
			{
				$j = $j + 1;
			}

			if ($tindaklanjut)
			{
				$t_jml_rekomendasi            += 1;
				$t_nilai_rekomendasi          += $result[$i]['nilai_rekomendasi'];
				$t_jml_sesuai_itjen           += $status_sesuai_itjen;
				$t_nilai_sesuai_itjen         += $result[$i]['sesuai_itjen'];
				$t_jml_belum_sesuai_itjen     += $status_belum_sesuai_itjen;
				$t_nilai_belum_sesuai_itjen   += $result[$i]['belum_sesuai_itjen'];
				$t_jml_belum_tl_itjen         += $status_belum_tl_itjen;
				$t_nilai_belum_tl_itjen       += $result[$i]['belum_tl_itjen'];
				$t_jml_tidak_dapat_tl_itjen   += $status_tidak_dapat_tl_itjen;
				$t_nilai_tidak_dapat_tl_itjen += $result[$i]['tidak_dapat_tl_itjen'];
				$t_nilai_aset                 += $result[$i]['sesuai_itjen'];

				if ($judul_temuan != $result[$i]['judul_temuan'])
				{
					$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
					$excel->getActiveSheet()->getStyle('A4:A999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$excel->getActiveSheet()->getStyle('A4:A999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
				}
				if ($judul_temuan != $result[$i]['judul_temuan'])
				{
					$excel->getActiveSheet()->setCellValue('B'.$j,$result[$i]['judul_temuan']);
					$excel->getActiveSheet()->getStyle('B4:B999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$excel->getActiveSheet()->getStyle('B4:B999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
				}
				if ($judul_temuan != $result[$i]['judul_temuan'])
				{
					$excel->getActiveSheet()->setCellValue('C'.$j,'1');
					$excel->getActiveSheet()->getStyle('C4:C999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$excel->getActiveSheet()->getStyle('C4:C999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
				}
				if ($judul_temuan != $result[$i]['judul_temuan'])
				{
					$excel->getActiveSheet()->setCellValue('D'.$j,rupiah($result[$i]['nilai_temuan']));
					$excel->getActiveSheet()->getStyle('D4:D999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
					$excel->getActiveSheet()->getStyle('D4:D999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
				}
				$excel->getActiveSheet()->setCellValue('E'.$j,$wizard_html->toRichTextObject($result[$i]['rekomendasi_deskripsi']));
				$excel->getActiveSheet()->getStyle('E4:E999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$excel->getActiveSheet()->getStyle('E4:E999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

				$excel->getActiveSheet()->setCellValue('F'.$j,rupiah(1));
				$excel->getActiveSheet()->getStyle('F4:F999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				$excel->getActiveSheet()->getStyle('F4:F999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

				$excel->getActiveSheet()->setCellValue('G'.$j,rupiah($result[$i]['nilai_rekomendasi']));
				$excel->getActiveSheet()->getStyle('G4:G999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
				$excel->getActiveSheet()->getStyle('G4:G999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

				$uraian_tl = '';
				$eselon_kode = '';
				foreach ($tindaklanjut as $row_tl)
				{
					if ($eselon_kode != $row_tl->eselon_kode)
					{
						$uraian_tl .= $row_tl->eselon_kode."\n";
					}
					$uraian_tl .= tanggal($row_tl->tanggal)."\n";
					if (trim($row_tl->deskripsi) != '')
					{
						$uraian_tl .= $wizard_html->toRichTextObject($row_tl->deskripsi.'<br>');
					}
					else
					{
						$uraian_tl .= "\n";
					}
					$uraian_tl .= $wizard_html->toRichTextObject('<br>');
					$eselon_kode = $result[$i]['eselon_kode'];
				}

				$excel->getActiveSheet()->setCellValue('H'.$j,$uraian_tl);
				$excel->getActiveSheet()->setCellValue('I'.$j,$status_sesuai_itjen);
				$excel->getActiveSheet()->setCellValue('J'.$j,rupiah($result[$i]['sesuai_itjen']));
				$excel->getActiveSheet()->setCellValue('K'.$j,$status_belum_sesuai_itjen);
				$excel->getActiveSheet()->setCellValue('L'.$j,rupiah($result[$i]['belum_sesuai_itjen']));
				$excel->getActiveSheet()->setCellValue('M'.$j,$status_belum_tl_itjen);
				$excel->getActiveSheet()->setCellValue('N'.$j,rupiah($result[$i]['belum_tl_itjen']));
				$excel->getActiveSheet()->setCellValue('O'.$j,$status_tidak_dapat_tl_itjen);
				$excel->getActiveSheet()->setCellValue('P'.$j,rupiah($result[$i]['tidak_dapat_tl_itjen']));
				$excel->getActiveSheet()->setCellValue('Q'.$j,'');
				$excel->getActiveSheet()->setCellValue('R'.$j,rupiah($result[$i]['sesuai_itjen']));

				$judul_lhp             = $result[$i]['judul_lhp'];
				$judul_temuan          = $result[$i]['judul_temuan'];
				$rekomendasi_deskripsi = $result[$i]['rekomendasi_deskripsi'];
				$j = $j;
			}
		}
		// Set judul file excel nya
		$excel->setActiveSheetIndex(0);
		$fileName = 'Rekapitulasi Laporan Pemantauan TLHP BPK.xlsx';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$objWriter->save('php://output');
		exit();
	}
	public function get_provinsi()
	{
		// Mengambil semua data provinsi urut berdasarkan nama
		$data = $this->db->order_by('nama', 'ASC')->get('z_provinsi')->result();
		echo json_encode($data);
	}

	public function get_kabupaten()
    {
        // Mengambil id_provinsi yang dikirim dari Ajax (bisa berupa array atau string berkoma)
        $id_provinsi = $this->input->post('id_provinsi');

        if (empty($id_provinsi)) {
            echo json_encode(array());
            return;
        }

        if (!is_array($id_provinsi)) {
            $id_provinsi = explode(',', $id_provinsi);
        }

        $prov_ids = array_values(array_filter(array_map('intval', $id_provinsi)));
        if (empty($prov_ids)) {
            echo json_encode(array());
            return;
        }

        // Ambil data kabupaten berdasarkan daftar provinsi_id yang dipilih
        if ($this->db->table_exists('z_provinsi')) {
            $data = $this->db->select('a.*, b.nama as nama_provinsi')
                             ->from('z_kabupaten a')
                             ->join('z_provinsi b', 'a.provinsi_id = b.id', 'LEFT')
                             ->where_in('a.provinsi_id', $prov_ids)
                             ->order_by('b.nama', 'ASC')
                             ->order_by('a.nama', 'ASC')
                             ->get()
                             ->result();
        } else {
            $data = $this->db->where_in('provinsi_id', $prov_ids)
                             ->order_by('nama', 'ASC')
                             ->get('z_kabupaten')
                             ->result();
        }

        echo json_encode($data);
    }
}
