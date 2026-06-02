<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Approval extends Cms_Controller {

	var $module_path = '/audit';
	var $controller_path = '/approval';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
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
		$this->auth->restrict('Audit.Approval.Perencanaan');
		if ($this->input->post('cari'))
		{
			$tahun   = $this->input->post('tahun');
			$unit_id = $this->input->post('unit_id');
			$status  = $this->input->post('status');
		}
		else
		{
			$tahun   = date('Y');
			$unit_id = '';
			$status  = '';
		}

		$this->db->select("a.*, b.nama as unit_kerja", false);
		$this->db->from("z_audit_internal_plan_submission a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.unit_id = b.id");
		$this->db->where("a.deleted", 0);
		if ($unit_id != '')
		{
			$this->db->where("a.unit_id", $unit_id);
		}
		if ($tahun != '')
		{
			$this->db->where("a.tahun", $tahun);
		}
		if ($status != '')
		{
			$this->db->where("a.status", $status);
		}
		$this->db->order_by("a.tanggal");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_unit_kerja[''] = 'Pilih Semua';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		Template::set('tahun', $tahun);
		Template::set('unit_id', $unit_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Approval Usulan Perencanaan PKPP/PKPT');
		Template::render('wide_simwas');
	}

	public function perencanaan_detail()
	{
		$this->auth->restrict('Audit.Approval.Perencanaan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		$unit_id 		= base64_decode($this->uri->segment(5));
		$tahun 			= base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("deleted", 0);
		$this->db->where("kode_pengajuan", $kode_pengajuan);
		$this->db->where("tipe_id !=", 0);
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

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->where("id", $unit_id);
		$unit_kerja = $this->db->get()->row();
		Template::set('unit_kerja', $unit_kerja);

		Template::set('unit_id', $unit_id);
		Template::set('tahun', $tahun);
		Template::set('label', $label);
		Template::set('toolbar_title', 'Detail Usulan Perencanaan '.$label.' ('.$kode_pengajuan.')');
		Template::render();
	}

	public function perencanaan_approval()
	{
		$this->auth->restrict('Audit.Approval.Perencanaan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_submission");
		$this->db->where("kode", $kode_pengajuan);
		$this->db->where("deleted", 0);
		$submission = $this->db->get()->row();
		Template::set('submission', $submission);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("deleted", 0);
		$this->db->where("kode_pengajuan", $kode_pengajuan);
		$this->db->where("tipe_id !=", 0);
		$this->db->where("revisi", 0);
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

		if ($this->input->post('setuju'))
		{
			$this->save_approval_perencanaan(2);
		}

		if ($this->input->post('tolak'))
		{
			$this->save_approval_perencanaan(3);
		}

		Template::set('unit_id', $submission->unit_id);
		Template::set('tahun', $submission->tahun);
		Template::set('label', $label);
		Template::set('kode_pengajuan', $kode_pengajuan);
		Template::set('toolbar_title', 'Approval Usulan Perencanaan '.$label);
		Template::render();
	}

	public function save_approval_perencanaan($status)
	{
		$komentar  		= $this->input->post('komentar');
		$label  		= $this->input->post('label');
		$unit_id  		= $this->input->post('unit_id');
		$tahun  		= $this->input->post('tahun');
		$kode_pengajuan = $this->input->post('kode_pengajuan');
		$pengajuan_id   = $this->input->post('pengajuan_id');
		$sender_id  	= $this->input->post('sender_id');

		$data_perencanaan = array(
			"status" 			=> $status,
			"approve_by" 		=> $this->auth->user_id(),
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("kode_pengajuan", $kode_pengajuan);
		$hasil = $this->db->update("z_audit_internal_plan", $data_perencanaan);
		if ($hasil)
		{
			$data_submission = array(
				"status" 			=> $status,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $pengajuan_id);
			$this->db->update("z_audit_internal_plan_submission", $data_submission);

			$this->db->select("users_id", false);
			$this->db->from("z_manajemen_auditor");
			$this->db->where("users_id", $sender_id);
			$cek_user = $this->db->get()->row();
			if ($cek_user)
			{
				$pengirim = $cek_user->users_id;
			}
			else
			{
				$pengirim = 0;
			}

			if ($status == 2)
			{
				$komentar_status = 'Usulan PKPT/PKPP Telah Disetujui';
			}
			else
			{
				$komentar_status = 'Usulan PKPT/PKPP Telah Ditolak';
			}

			$url = site_url().$this->module_path.$this->controller_path.'/perencanaan_approval/'.base64_encode($kode_pengajuan);

			if ($komentar != '')
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($pengajuan_id), base64_encode('NORMAL'), base64_encode('PENGAJUAN USULAN PKPT'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($pengirim), base64_encode('Komentar Approval Usulan Perencanaan PKPT/PKPP'), base64_encode($komentar_status.' - '.$komentar), base64_encode($url));
			}
			else
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($pengajuan_id), base64_encode('NORMAL'), base64_encode('PENGAJUAN USULAN PKPT'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($pengirim), base64_encode('Komentar Approval Usulan Perencanaan PKPT/PKPP'), base64_encode($komentar_status), base64_encode($url));
			}

			Template::set_message('Approval Rencana Usulan '.$label.' berhasil disimpan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
		}
		else
		{
			Template::set_message('Approval Rencana Usulan '.$label.' gagal disimpan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
		}
	}

	public function perencanaan_detail_usulan()
	{
		// $this->auth->restrict('Audit.Approval.Perencanaan');
		$kode = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as unit_kerja, c.nama as tipe_pengawasan, d.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id","LEFT");
		$this->db->where("a.kode", $kode);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.revisi", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.nama as unit_kerja, c.nama as tipe_pengawasan, d.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id","LEFT");
		$this->db->where("a.kode", $kode);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.revisi", 1);
		$revisi = $this->db->get()->result();
		Template::set('revisi', $revisi);

		$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta", false);
		$this->db->from("z_audit_internal_plan_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $detail->id);
		$detail_auditor = $this->db->get()->result();
		Template::set('detail_auditor', $detail_auditor);

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.kode", $kode);
		$this->db->order_by("a.pelaksana_id","ASC");
		$this->db->order_by("start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('kode', $kode);
		Template::set('toolbar_title', 'Detail Usulan PKPT/PKPP ('.$kode.')');
		Template::render();
	}

	public function save_komentar_perencanaan()
	{
		$kode_pengajuan  = $this->input->post('kode_pengajuan');
		$pengajuan_id    = $this->input->post('pengajuan_id');
		$sender_id 		 = $this->input->post('sender_id');
		$komentar 		 = $this->input->post('komentar');

		if ($komentar != '')
		{
			$this->db->select("users_id", false);
			$this->db->from("z_manajemen_auditor");
			$this->db->where("users_id", $sender_id);
			$cek_user = $this->db->get()->row();
			if ($cek_user)
			{
				$pengirim = $cek_user->users_id;
			}
			else
			{
				$pengirim = 0;
			}

			$url = site_url().$this->module_path.$this->controller_path.'/perencanaan_approval/'.base64_encode($kode_pengajuan);
			$hasil = Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($pengajuan_id), base64_encode('NORMAL'), base64_encode('PENGAJUAN USULAN PKPT'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($pengirim), base64_encode('Komentar Pengajuan Usulan Perencanaan PKPT/PKPP'), base64_encode($komentar), base64_encode($url));
			if ($hasil)
			{
				$result['status'] = 'success';
				$result['msg']    = 'Komentar berhasil disimpan';
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'Komentar gagal disimpan';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Komentar tidak boleh kosong';
		}
		die(json_encode($result));
	}

	public function perencanaan_komentar()
	{
		// $this->auth->restrict('Audit.Approval.Perencanaan');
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
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("tentang", $tentang);
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);
		Template::render();
	}
}
