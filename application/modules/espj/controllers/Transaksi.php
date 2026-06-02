<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
use Dompdf\Dompdf;
use Dompdf\Options;

class Transaksi extends Cms_Controller {
	
	var $module_path = '/espj';
	var $controller_path = '/transaksi';
	
	//--------------------------------------------------------------------
	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('spby_model', null, true);
		$this->load->model('spm_model', null, true);
		$this->load->model('sp2d_model', null, true);
		$this->load->model('spp_model', null, true);
		
		$this->load->model('spj_model', null, true);
		$this->load->model('spj_realisasi_model', null, true);
		$this->load->model('spj_pelaksana_model', null, true);
		$this->load->model('spj_pelaksana_detail_model', null, true);
		$this->load->model('spj_pelaksana_narsum_model', null, true);
		$this->load->model('spj_lampiran_model', null, true);
		$this->load->model('spj_log_model', null, true);
		$this->load->model('spj_komentar_model', null, true);
		
		$this->load->model('spj_non_model', null, true);
		$this->load->model('spj_non_detail_model', null, true);
		$this->load->model('spj_non_lampiran_model', null, true);
		$this->load->model('spj_non_log_model', null, true);
		$this->load->model('spj_non_komentar_model', null, true);
		$this->load->model('manajemen_supplier_model', null, true);

		$this->load->model('spj_belanja_model', null, true);
		$this->load->model('spj_belanja_detail_model', null, true);
		$this->load->model('spj_belanja_lampiran_model', null, true);
		$this->load->model('spj_belanja_log_model', null, true);
		$this->load->model('spj_belanja_komentar_model', null, true);

		$this->load->model('spj_kontraktual_model', null, true);
		$this->load->model('spj_kontraktual_detail_model', null, true);
		$this->load->model('spj_kontraktual_lampiran_model', null, true);

		$this->load->model('spj_sk_model', null, true);
		$this->load->model('spj_sk_detail_model', null, true);
		$this->load->model('spj_sk_master_model', null, true);
		$this->load->model('spj_sk_master_detail_model', null, true);
		$this->load->model('spj_sk_log_model', null, true);
		$this->load->model('spj_sk_komentar_model', null, true);
		$this->load->model('spj_sk_lampiran_model', null, true);

		$this->load->model('spj_panjer_model', null, true);
		$this->load->model('spj_panjer_pelaksana_model', null, true);
		$this->load->model('spj_panjer_pelaksana_detail_model', null, true);
		$this->load->model('spj_panjer_non_model', null, true);
		$this->load->model('spj_panjer_log_model', null, true);
		$this->load->model('spj_panjer_komentar_model', null, true);
		$this->load->model('spj_panjer_lampiran_model', null, true);
		
		$this->load->model('ebmn/bmn_pemeliharaan_model', null, true);
		
		$this->load->model('audit/audit_internal_model', null, true);
		$this->load->model('audit/audit_internal_absensi_model', null, true);
		$this->load->model('audit/audit_internal_surat_tugas_model', null, true);
		$this->load->model('ewai/manajemen_auditor_eksternal_model', null, true);
	}
	
	public function index()
	{
		Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
	}
	
	public function pengajuan()
	{
		$this->auth->restrict('Espj.Espj.Index');
		
		$tipe          = 'ALL';
		$tipe_sub      = 'ALL';
		$pelaksana     = 'ALL';
		if ($this->auth->role_id() == 4) {
			$tanggal_awal  = date('Y-01-01');
			$tanggal_akhir = date('Y-m-t');
		} else {
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
		}
		
		$pelaksana_id = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());
		
		if ($tipe_sub == 'ALL') {
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		} else {
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_tipe_sub_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_tipe_sub_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		
		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);
		
		$list_pelaksana['ALL'] = 'Pilih Semua';
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
			$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		} else {
			if ($pelaksana_id != '') {
				$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$pelaksana_id' ORDER BY nama")->result();
			} else {
				$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
			}
		}
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);
		
		Template::set('tipe', $tipe);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('pelaksana', $pelaksana);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		
		Template::set('toolbar_title', 'Pengajuan SPJ');
		Template::render();
	}
	
	public function pengajuan_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id       = base64_decode($this->uri->segment(7));
		$tipe_sub_id   = base64_decode($this->uri->segment(8));
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$user_pelaksana = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, j.uraian as judul_spj", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 8)
		{
			$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
			$this->db->where("g.sppd_verifikasi", 1);
		}
		else
		{
			$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
			$this->db->where("g.auditor_id",$users->id);
			$this->db->where("g.sppd_verifikasi", 1);
		}
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_spj j","a.id = j.internal_id AND j.deleted = 0 AND j.kategori = 1","LEFT");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.tahun !=", "2021");
		$this->db->where("a.deleted", 0);
		if ($tipe_id != 'ALL')
		{
			$this->db->where("b.id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("x.id",$tipe_sub_id);
		}
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$pelaksana_id);
			}
		}
		else
		{
			if ($user_pelaksana != '')
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
				else
				{
					if ($this->auth->role_id() == 8)
					{
						$this->db->where("(a.pelaksana_id='$user_pelaksana' OR h.inspektorat_id='$user_pelaksana')");
					}
					else
					{
						$this->db->where("a.pelaksana_id",$user_pelaksana);
					}
				}
			}
			else
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
			}
		}
		// $this->db->order_by("a.pelaksana_id","ASC");
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		
		Template::set('result', $result);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('tipe_sub_id', $tipe_sub_id);
		Template::render();
	}
	
	public function pengajuan_narsum_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id       = base64_decode($this->uri->segment(7));
		$tipe_sub_id   = base64_decode($this->uri->segment(8));
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$user_pelaksana = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, j.uraian as judul_spj", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0 AND g.kategori = 'EKSTERNAL' AND g.sppd_anggaran IN('1','2') AND g.sppd_verifikasi = 1");
		$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_spj j","a.id = j.internal_id AND j.deleted = 0 AND j.kategori = 2");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.tahun !=", "2021");
		$this->db->where("a.deleted", 0);
		if ($tipe_id != 'ALL')
		{
			$this->db->where("b.id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("x.id",$tipe_sub_id);
		}
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$pelaksana_id);
			}
		}
		else
		{
			if ($user_pelaksana != '')
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
				else
				{
					$this->db->where("a.pelaksana_id",$user_pelaksana);
				}
			}
			else
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
			}
		}
		// $this->db->order_by("a.pelaksana_id","ASC");
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		
		Template::set('result', $result);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('tipe_sub_id', $tipe_sub_id);
		Template::render();
	}
	
	public function pengajuan_nonperjadin_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		
		$status         = "IN('0','4')";
		$status_bukti   = "ALL";
		$spby           = "ALL";
		$akun           = "ALL";
		
		$result         = $this->spj_non_model->get_non_spj_list(1, false, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby, $akun);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('status_bukti',$status_bukti);
		Template::set('spby',$spby);
		Template::set('akun',$akun);
		Template::render();
	}
	
	public function pengajuan_paket_meeting_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		
		$status         = "IN('0','4')";
		$status_bukti   = "ALL";
		$spby           = "ALL";
		$akun           = "ALL";
		
		$result         = $this->spj_non_model->get_non_spj_list(2, false, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby, $akun);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('status_bukti',$status_bukti);
		Template::set('spby',$spby);
		Template::set('akun',$akun);
		Template::render();
	}

	public function pengajuan_belanja_pegawai_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		
		$status         = "IN('0','4')";
		$status_bukti   = "ALL";
		$spby           = "ALL";
		
		$result         = $this->spj_belanja_model->get_belanja_spj_list(false, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('status', $status);
		Template::set('status_bukti', $status_bukti);
		Template::set('spby', $spby);
		Template::render();
	}

	public function pengajuan_sk_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		
		$status         = "IN('0','4')";
		$spby 			= "ALL";
		$result         = $this->spj_sk_model->get_sk_list(false, $tanggal_awal, $tanggal_akhir, $status, $spby);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('status', $status);
		Template::set('spby', $spby);
		Template::render();
	}

	public function pengajuan_panjer_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		
		$status         = "IN('0','4')";
		$spby 			= "ALL";
		$result         = $this->spj_panjer_model->get_panjer_list(false, $tanggal_awal, $tanggal_akhir, $status, $spby);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('status', $status);
		Template::set('spby', $spby);
		Template::render();
	}
	
	public function monitoring()
	{
		$this->auth->restrict('Espj.Transaksi.Monitoring');
		
		$tipe          = 'ALL';
		$tipe_sub      = 'ALL';
		$pelaksana     = 'ALL';
		$status        = 'ALL';
		$status_bukti  = 'ALL';
		$spby          = 'ALL';
		$akun          = 'ALL';
		
		if ($this->auth->role_id() == 4)
		{
			$tanggal_awal  = date('Y-01-01');
			$tanggal_akhir = date('Y-m-t');
		}
		else
		{
			$tanggal_awal  = date('Y-m-01');
			$tanggal_awal  = date('Y-m-d', strtotime('-1 month', strtotime($tanggal_awal)));
			$tanggal_akhir = date('Y-m-t');
		}
		
		$pelaksana_id = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());
		
		if ($tipe_sub == 'ALL')
		{
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_tipe_sub_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_tipe_sub_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		
		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);
		
		$list_pelaksana['ALL'] = 'Pilih Semua';
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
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
		
		$list_status = array(
			'ALL' => 'Pilih Semua',
			'NULL' => 'SPD Belum Terbit',
			'NULL2' => 'SPJ Belum Dibuat',
			'0' => 'Draft / Belum Diajukan',
			'1' => 'Menunggu Persetujuan PPK',
			'2' => 'Diterima PPK',
			'3' => 'Menunggu Persetujuan Bendahara',
			'4' => 'Dikembalikan PPK',
			'5' => 'Proses Pembayaran',
			'6' => 'Telah Dibayar',
			'7' => 'Dikembalikan Bendahara',
		);
		Template::set('list_status', $list_status);
		
		$list_status_bukti = array(
			'ALL'     => 'Pilih Semua',
			'DONE'    => 'Tersedia',
			'PENDING' => 'Tidak Tersedia',
		);
		Template::set('list_status_bukti', $list_status_bukti);
		
		$list_spby = array(
			'ALL'   => 'Pilih Semua',
			'FALSE' => 'Belum Tersedia',
			'TRUE'  => 'Tersedia',
		);
		Template::set('list_spby', $list_spby);
		
		$list_akun['ALL'] = 'Pilih Semua';
		$query_akun = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE deleted = 0 ORDER BY akun")->result();
		foreach ($query_akun as $row) { $list_akun[$row->akun] = $row->akun.' - '.$row->nama; }
		Template::set('list_akun', $list_akun);
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		Template::set('tipe', $tipe);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('pelaksana', $pelaksana);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('status_bukti',$status_bukti);
		Template::set('spby',$spby);
		Template::set('akun',$akun);
		
		Template::set('toolbar_title', 'Monitoring SPJ');
		Template::render();
	}
	
	public function monitoring_list()
	{
		$this->auth->restrict('Espj.Transaksi.Monitoring');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id       = base64_decode($this->uri->segment(7));
		$tipe_sub_id   = base64_decode($this->uri->segment(8));
		$status        = base64_decode($this->uri->segment(9));
		$status_bukti  = base64_decode($this->uri->segment(10));
		$spby          = base64_decode($this->uri->segment(11));
		$akun          = base64_decode($this->uri->segment(12));
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$user_pelaksana = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.kode_kegiatan, d.kode_output, d.kode_rincian_output, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, g.id as internal_auditor_id, g.sppd_verifikasi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, j.nomor_spj, j.status as status_spj, j.uraian as judul_spj, j.spby, j.spby_on, k.nama as spby_by_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0 AND g.sppd_anggaran = 1");
		$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_spj j","a.id = j.internal_id AND j.deleted = 0 AND j.kategori = 1","LEFT");
		$this->db->join("z_manajemen_auditor k","j.spby_by = k.users_id","LEFT");
		$this->db->join("z_spby l","j.id = l.kode AND l.deleted = 0 AND l.kategori = 'PERJADIN'","LEFT");
		if ($status_bukti != 'ALL')
		{
			if ($status_bukti == 'DONE')
			{
				$this->db->join("z_spj_lampiran l","j.id = l.spj_id AND l.deleted = 0 AND l.jenis = 1");
			}
			else
			{
				$this->db->join("z_spj_lampiran l","j.id = l.spj_id AND l.deleted = 0 AND l.jenis = 0");
			}
		}
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 8 || $this->auth->user_id() == 156)
		{
			// code...
		}
		else
		{
			$this->db->where("g.auditor_id",$users->id);
		}
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun !=", "2021");
		if ($tipe_id != 'ALL')
		{
			$this->db->where("b.id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("x.id",$tipe_sub_id);
		}
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->user_id() == 156)
		{
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$pelaksana_id);
			}
		}
		else
		{
			if ($user_pelaksana != '')
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
				else
				{
					if ($this->auth->role_id() == 8)
					{
						$this->db->where("(a.pelaksana_id='$user_pelaksana' OR h.inspektorat_id='$user_pelaksana')");
					}
					else
					{
						$this->db->where("a.pelaksana_id",$user_pelaksana);
					}
				}
			}
			else
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
			}
		}
		if ($status != 'ALL')
		{
			if ($status == 'NULL')
			{
				$this->db->where("g.sppd_verifikasi", '0');
				$this->db->where("j.status", null);
			}
			else if ($status == 'NULL2')
			{
				$this->db->where("j.status", null);
				$this->db->where("g.sppd_verifikasi", '1');
			}
			else
			{
				$this->db->where("j.status", $status);
			}
		}
		if ($spby != 'ALL')
		{
			if ($spby == 'TRUE')
			{
				$this->db->where("l.id !=", null);
			}
			else
			{
				$this->db->where("l.id", null);
			}
		}
		if ($akun != 'ALL')
		{
			$this->db->where("j.akun", $akun);
		}
		$this->db->order_by("a.start_date","ASC");
		// $this->db->order_by("a.pelaksana_id","ASC");
		// $this->db->order_by("j.status","ASC");
		// $this->db->order_by("j.modified_on","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		
		Template::set('result', $result);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('tipe_sub_id', $tipe_sub_id);
		Template::set('status', $status);
		Template::set('status_bukti', $status_bukti);
		Template::set('spby', $spby);
		Template::set('akun', $akun);
		Template::render();
	}
	
	public function monitoring_narsum_list()
	{
		$this->auth->restrict('Espj.Transaksi.Monitoring');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id       = base64_decode($this->uri->segment(7));
		$tipe_sub_id   = base64_decode($this->uri->segment(8));
		$status        = base64_decode($this->uri->segment(9));
		$spby          = base64_decode($this->uri->segment(10));
		$akun          = base64_decode($this->uri->segment(11));
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$user_pelaksana = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, g.id as internal_auditor_id, g.sppd_verifikasi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, j.nomor_spj, j.status as status_spj, j.uraian as judul_spj, j.spby, j.spby_on, k.nama as spby_by_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0 AND g.kategori = 'EKSTERNAL' AND g.sppd_anggaran IN('1','2') AND g.sppd_verifikasi = 1");
		$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_spj j","a.id = j.internal_id AND j.deleted = 0 AND j.kategori = 2");
		$this->db->join("z_manajemen_auditor k","j.spby_by = k.users_id","LEFT");
		$this->db->join("z_spby l","j.id = l.kode AND l.deleted = 0 AND l.kategori = 'NARASUMBER'","LEFT");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun !=", "2021");
		if ($tipe_id != 'ALL')
		{
			$this->db->where("b.id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("x.id",$tipe_sub_id);
		}
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$pelaksana_id);
			}
		}
		else
		{
			if ($user_pelaksana != '')
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
				else
				{
					$this->db->where("a.pelaksana_id",$user_pelaksana);
				}
			}
			else
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
			}
		}
		if ($status != 'ALL')
		{
			if ($status == 'NULL')
			{
				$this->db->where("g.sppd_verifikasi", '0');
				$this->db->where("j.status", null);
			}
			else if ($status == 'NULL2')
			{
				$this->db->where("j.status", null);
				$this->db->where("g.sppd_verifikasi", '1');
			}
			else
			{
				$this->db->where("j.status", $status);
			}
		}
		if ($spby != 'ALL')
		{
			if ($spby == 'TRUE')
			{
				$this->db->where("l.id !=", null);
			}
			else
			{
				$this->db->where("l.id", null);
			}
		}
		if ($akun != 'ALL')
		{
			$this->db->where("j.akun", $akun);
		}
		$this->db->order_by("a.start_date","ASC");
		// $this->db->order_by("a.pelaksana_id","ASC");
		// $this->db->order_by("j.status","ASC");
		// $this->db->order_by("j.modified_on","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		
		Template::set('result', $result);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('tipe_sub_id', $tipe_sub_id);
		Template::set('status', $status);
		Template::set('spby', $spby);
		Template::set('akun', $akun);
		Template::render();
	}
	
	public function monitoring_nonperjadin_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$status        = base64_decode($this->uri->segment(7));
		$status_bukti  = base64_decode($this->uri->segment(8));
		$spby          = base64_decode($this->uri->segment(9));
		$akun          = base64_decode($this->uri->segment(10));
		
		$result 			 = $this->spj_non_model->get_non_spj_list(1, true, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby, $akun);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('status_bukti',$status_bukti);
		Template::set('spby',$spby);
		Template::set('akun',$akun);
		Template::render();
	}
	
	public function monitoring_paket_meeting_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$status        = base64_decode($this->uri->segment(7));
		$status_bukti  = base64_decode($this->uri->segment(8));
		$spby          = base64_decode($this->uri->segment(9));
		$akun          = base64_decode($this->uri->segment(10));
		
		$result 			 = $this->spj_non_model->get_non_spj_list(2, true, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby, $akun);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('status_bukti',$status_bukti);
		Template::set('spby',$spby);
		Template::set('akun',$akun);
		Template::render();
	}

	public function monitoring_belanja_pegawai_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$status        = base64_decode($this->uri->segment(7));
		$status_bukti  = "ALL";
		$spby          = "ALL";
		
		$result        = $this->spj_belanja_model->get_belanja_spj_list(true, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('status_bukti',$status_bukti);
		Template::set('spby',$spby);
		Template::render();
	}

	public function monitoring_sk_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$status        = base64_decode($this->uri->segment(6));
		$spby          = base64_decode($this->uri->segment(7));

		$result        = $this->spj_sk_model->get_sk_list(true, $tanggal_awal, $tanggal_akhir, $status, $spby);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('status',$status);
		Template::set('spby',$spby);
		Template::render();
	}

	public function monitoring_panjer_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$status        = base64_decode($this->uri->segment(6));
		$spby          = base64_decode($this->uri->segment(7));

		$result        = $this->spj_panjer_model->get_panjer_list(true, $tanggal_awal, $tanggal_akhir, $status, $spby);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('status',$status);
		Template::set('spby',$spby);
		Template::render();
	}
	
	public function verifikasi()
	{
		$this->auth->restrict('Espj.Transaksi.Verifikasi');
		$tipe          = 'ALL';
		$tipe_sub      = 'ALL';
		$pelaksana_id  = 'ALL';
		$tanggal_awal  = date('Y-01-01');
		$tanggal_akhir = date('Y-12-t');
		
		if ($tipe_sub == 'ALL')
		{
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_tipe_sub_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_tipe_sub_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		
		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);
		
		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);
		
		Template::set('tipe', $tipe);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		
		Template::set('toolbar_title', 'Verifikasi SPJ');
		Template::render();
	}
	
	public function verifikasi_list()
	{
		$this->auth->restrict('Espj.Transaksi.Verifikasi');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id       = base64_decode($this->uri->segment(7));
		$tipe_sub_id   = base64_decode($this->uri->segment(8));
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.kode_kegiatan, d.kode_output, d.kode_rincian_output, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, z.id as spj_id, z.uraian as judul_spj, z.status as status_spj", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_spj z","a.id = z.internal_id AND z.deleted = 0 AND z.kategori = 1 AND z.status IN('1','2','7')");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.tahun !=", "2021");
		$this->db->where("a.deleted", 0);
		if ($tipe_id != 'ALL')
		{
			$this->db->where("b.id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("x.id",$tipe_sub_id);
		}
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		if ($this->auth->user_id() == 156) {
			$this->db->where("d.kode_kegiatan", "4491");
			$this->db->where("d.kode_output", "EBA");
			$this->db->where("d.kode_rincian_output", "994");
		}
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$this->db->group_by("z.id");
		$result = $this->db->get()->result();
		
		Template::set('result', $result);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('tipe_sub_id', $tipe_sub_id);
		Template::render();
	}
	
	public function verifikasi_narsum_list()
	{
		$this->auth->restrict('Espj.Transaksi.Verifikasi');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id       = base64_decode($this->uri->segment(7));
		$tipe_sub_id   = base64_decode($this->uri->segment(8));
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, j.uraian as judul_spj, j.status as status_spj", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0 AND g.kategori = 'EKSTERNAL' AND g.sppd_anggaran IN('1','2') AND g.sppd_verifikasi = 1");
		$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_spj j","a.id = j.internal_id AND j.deleted = 0 AND j.kategori = 2 AND j.status IN('1','2','7')");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.tahun !=", "2021");
		$this->db->where("a.deleted", 0);
		if ($tipe_id != 'ALL')
		{
			$this->db->where("b.id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("x.id",$tipe_sub_id);
		}
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$this->db->group_by("j.id");
		$result = $this->db->get()->result();
		
		Template::set('result', $result);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('tipe_sub_id', $tipe_sub_id);
		Template::render();
	}
	
	public function verifikasi_nonperjadin_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		
		$status 			 = "IN('1','2','7')";
		$status_bukti	 = "ALL";
		$spby 			   = "ALL";
		$akun 			   = "ALL";
		
		$result 			 = $this->spj_non_model->get_non_spj_list(1, false, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby, $akun);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('status_bukti',$status_bukti);
		Template::set('spby',$spby);
		Template::set('akun',$akun);
		Template::render();
	}
	
	public function verifikasi_paket_meeting_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		
		$status 		   = "IN('1','2','7')";
		$status_bukti	   = "ALL";
		$spby 			   = "ALL";
		$akun 			   = "ALL";
		
		$result 			 = $this->spj_non_model->get_non_spj_list(2, false, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby, $akun);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('status_bukti',$status_bukti);
		Template::set('spby',$spby);
		Template::set('akun',$akun);
		Template::render();
	}

	public function verifikasi_belanja_pegawai_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal   = base64_decode($this->uri->segment(4));
		$tanggal_akhir  = base64_decode($this->uri->segment(5));
		$pelaksana_id   = base64_decode($this->uri->segment(6));
		
		$status 		= "IN('1','2','7')";
		$status_bukti   = "ALL";
		$spby           = "ALL";
		
		$result         = $this->spj_belanja_model->get_belanja_spj_list(false, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('spby',$spby);
		Template::render();
	}

	public function verifikasi_sk_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal   = base64_decode($this->uri->segment(4));
		$tanggal_akhir  = base64_decode($this->uri->segment(5));
		
		$status 		= "IN('1','2','7')";
		$spby 			= "ALL";
		$result         = $this->spj_sk_model->get_sk_list(false, $tanggal_awal, $tanggal_akhir, $status, $spby);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('status',$status);
		Template::set('spby',$spby);
		Template::render();
	}

	public function verifikasi_panjer_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal   = base64_decode($this->uri->segment(4));
		$tanggal_akhir  = base64_decode($this->uri->segment(5));
		
		$status 		= "IN('1','2','7')";
		$spby 			= "ALL";
		$result         = $this->spj_panjer_model->get_panjer_list(false, $tanggal_awal, $tanggal_akhir, $status, $spby);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('status',$status);
		Template::set('spby',$spby);
		Template::render();
	}
	
	public function pembayaran()
	{
		$this->auth->restrict('Espj.Transaksi.Pembayaran');
		$tipe          = 'ALL';
		$tipe_sub      = 'ALL';
		$pelaksana_id  = 'ALL';
		$tanggal_awal  = date('Y-m-01');
		$tanggal_awal  = date('Y-m-d', strtotime('-1 month', strtotime($tanggal_awal)));
		$tanggal_akhir = date('Y-12-t');
		
		if ($tipe_sub == 'ALL')
		{
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_tipe_sub_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_tipe_sub_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		
		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);
		
		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);
		
		Template::set('tipe', $tipe);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		
		Template::set('toolbar_title', 'Pembayaran SPJ');
		Template::render();
	}
	
	public function pembayaran_list()
	{
		$this->auth->restrict('Espj.Transaksi.Pembayaran');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id       = base64_decode($this->uri->segment(7));
		$tipe_sub_id   = base64_decode($this->uri->segment(8));
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, z.id as spj_id, z.uraian as judul_spj, z.status as status_spj", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_spj z","a.id = z.internal_id AND z.deleted = 0 AND z.kategori = 1 AND z.status IN('3','5','6')");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.tahun !=", "2021");
		$this->db->where("a.deleted", 0);
		if ($tipe_id != 'ALL')
		{
			$this->db->where("b.id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("x.id",$tipe_sub_id);
		}
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		$this->db->order_by("z.status","ASC");
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$this->db->group_by("z.id");
		$result = $this->db->get()->result();
		
		Template::set('result', $result);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('tipe_sub_id', $tipe_sub_id);
		Template::render();
	}
	
	public function pembayaran_narsum_list()
	{
		$this->auth->restrict('Espj.Transaksi.Pembayaran');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id       = base64_decode($this->uri->segment(7));
		$tipe_sub_id   = base64_decode($this->uri->segment(8));
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, j.uraian as judul_spj, j.status as status_spj", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0 AND g.kategori = 'EKSTERNAL' AND g.sppd_anggaran IN('1','2') AND g.sppd_verifikasi = 1");
		$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_spj j","a.id = j.internal_id AND j.deleted = 0 AND j.kategori = 2 AND j.status IN('3','5','6')");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.tahun !=", "2021");
		$this->db->where("a.deleted", 0);
		if ($tipe_id != 'ALL')
		{
			$this->db->where("b.id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("x.id",$tipe_sub_id);
		}
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		$this->db->order_by("j.status","ASC");
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$this->db->group_by("j.id");
		$result = $this->db->get()->result();
		
		Template::set('result', $result);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('tipe_sub_id', $tipe_sub_id);
		Template::render();
	}
	
	public function pembayaran_nonperjadin_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		
		$status 			 = "IN('3','5','6')";
		$status_bukti	 = "ALL";
		$spby 			   = "ALL";
		$akun 			   = "ALL";
		
		$result 			 = $this->spj_non_model->get_non_spj_list(1, false, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby, $akun);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('status_bukti',$status_bukti);
		Template::set('spby',$spby);
		Template::set('akun',$akun);
		Template::render();
	}
	
	public function pembayaran_paket_meeting_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		
		$status 			 = "IN('3','5','6')";
		$status_bukti	 = "ALL";
		$spby 			   = "ALL";
		$akun 			   = "ALL";
		
		$result 			 = $this->spj_non_model->get_non_spj_list(2, false, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby, $akun);
		Template::set('result', $result);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('status',$status);
		Template::set('status_bukti',$status_bukti);
		Template::set('spby',$spby);
		Template::set('akun',$akun);
		Template::render();
	}
	
	public function pembayaran_sk_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal   = base64_decode($this->uri->segment(4));
		$tanggal_akhir  = base64_decode($this->uri->segment(5));
		
		$status 		= "IN('3','5','6')";
		$spby 			= "ALL";
		$result         = $this->spj_sk_model->get_sk_list(false, $tanggal_awal, $tanggal_akhir, $status, $spby);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('status',$status);
		Template::set('spby',$spby);
		Template::render();
	}

	public function pembayaran_panjer_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal   = base64_decode($this->uri->segment(4));
		$tanggal_akhir  = base64_decode($this->uri->segment(5));
		
		$status 		= "IN('3','5','6')";
		$spby 			= "ALL";
		$result         = $this->spj_panjer_model->get_panjer_list(false, $tanggal_awal, $tanggal_akhir, $status, $spby);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('status',$status);
		Template::set('spby',$spby);
		Template::render();
	}
	
	public function pengajuan_detail()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id  = base64_decode($this->uri->segment(4));
		$metode       = base64_decode($this->uri->segment(5));
		$spj_id       = base64_decode($this->uri->segment(6));
		$pelaksana_id = base64_decode($this->uri->segment(7));
		$pegawai_id   = $this->input->get('idp');
		
		$daftar_transportasi = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 1);
		$daftar_harian       = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 2);
		$daftar_penginapan   = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 3);
		$daftar_representasi = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 4);
		$daftar_panjer       = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 5);
		Template::set('daftar_transportasi', $daftar_transportasi);
		Template::set('daftar_harian', $daftar_harian);
		Template::set('daftar_penginapan', $daftar_penginapan);
		Template::set('daftar_representasi', $daftar_representasi);
		Template::set('daftar_panjer', $daftar_panjer);
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$spj = $this->db->get()->row();
		Template::set('spj', $spj);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("id", $pelaksana_id);
		$spj_pelaksana = $this->db->get()->row();
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
		$this->db->where("a.internal_id",$internal_id);
		$this->db->where("a.deleted",0);
		$lokasi = $this->db->get()->result();
		Template::set('lokasi', $lokasi);
		
		if ($spj_pelaksana)
		{
			$exTanggal = explode(',', $spj_pelaksana->date);
			if (COUNT($exTanggal) > 1)
			{
				for ($i=0; $i < COUNT($exTanggal); $i++)
				{
					$tgl_pelaksana[] = $exTanggal[$i];
				}
				$jumlah_hari = COUNT($exTanggal);
				$list_tanggal = implode("','",$tgl_pelaksana);
			}
			else
			{
				if ($spj_pelaksana->date != '')
				{
					$jumlah_hari = 1;
					$list_tanggal = $spj_pelaksana->date;
				}
				else
				{
					$tgl1         = new DateTime($detail->start_date);
					$tgl2         = new DateTime($detail->end_date);
					$jumlah_hari  = $tgl2->diff($tgl1)->days + 1;
					$list_tanggal = $this->getDatesFromRange($detail->start_date, $detail->end_date);
				}
			}
		}
		else
		{
			if ($pegawai_id != '')
			{
				$this->db->select("*", false);
				$this->db->from("z_audit_internal_auditor_detail");
				$this->db->where("deleted", 0);
				$this->db->where("internal_id", $internal_id);
				$this->db->where("internal_auditor_id", $pegawai_id);
				$this->db->group_by("tanggal");
				$this->db->order_by("tanggal", "ASC");
				$detail_tanggal = $this->db->get()->result();
				if ($detail_tanggal)
				{
					foreach ($detail_tanggal as $row)
					{
						$tgl_pelaksana[] = $row->tanggal;
					}
					$jumlah_hari = COUNT($detail_tanggal);
					$list_tanggal = implode("','",$tgl_pelaksana);
				}
				else
				{
					$tgl1         = new DateTime($detail->start_date);
					$tgl2         = new DateTime($detail->end_date);
					$jumlah_hari  = $tgl2->diff($tgl1)->days + 1;
					$list_tanggal = $this->getDatesFromRange($detail->start_date, $detail->end_date);
				}
			}
			else
			{
				$tgl1         = new DateTime($detail->start_date);
				$tgl2         = new DateTime($detail->end_date);
				$jumlah_hari  = $tgl2->diff($tgl1)->days + 1;
				$list_tanggal = $this->getDatesFromRange($detail->start_date, $detail->end_date);
			}
			
			$list_spj_kategori[''] = 'Pilih Kategori SPJ';
			// $query_kategori_spj = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0")->result();
			// foreach ($query_kategori_spj as $row) { $list_spj_kategori[$row->id] = $row->nama; }
			Template::set('list_spj_kategori', $list_spj_kategori);
		}
		
		$start_date   = $detail->start_date;
		$end_date     = $detail->end_date;
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		Template::set('jumlah_hari', $jumlah_hari);
		Template::set('list_tanggal', $list_tanggal);
		
		if ($metode == 'SINGLE-ADD')
		{
			$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta, c.id as spj_pelaksana_id", false);
		}
		else
		{
			$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		}
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		if ($metode == 'SINGLE-ADD')
		{
			$this->db->join("z_spj_pelaksana c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
			$this->db->where("c.id", null);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.hadir", 1);
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana = $this->db->get()->result();
		Template::set('detail_pelaksana', $detail_pelaksana);
		
		if ($metode == 'SINGLE-ADD')
		{
			$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta, c.id as spj_pelaksana_id", false);
		}
		else
		{
			$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		}
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		if ($metode == 'SINGLE-ADD')
		{
			$this->db->join("z_spj_pelaksana c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
			$this->db->where("c.id", null);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.hadir", 1);
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana_block = $this->db->get()->result();
		Template::set('detail_pelaksana_block', $detail_pelaksana_block);
		
		if ($metode == 'SINGLE-ADD')
		{
			$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta, c.id as spj_pelaksana_id", false);
		}
		else
		{
			$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		}
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		if ($metode == 'SINGLE-ADD')
		{
			$this->db->join("z_spj_pelaksana c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
			$this->db->where("c.id", null);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.hadir", 1);
		$this->db->where("a.sppd_anggaran !=", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana_non = $this->db->get()->result();
		Template::set('detail_pelaksana_non', $detail_pelaksana_non);
		
		if ($metode == 'SINGLE-ADD')
		{
			$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta, c.id as spj_pelaksana_id", false);
		}
		else
		{
			$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		}
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		if ($metode == 'SINGLE-ADD')
		{
			$this->db->join("z_spj_pelaksana c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
			$this->db->where("c.id", null);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.hadir", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana_kehadiran = $this->db->get()->result();
		Template::set('detail_pelaksana_kehadiran', $detail_pelaksana_kehadiran);
		
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$histori = $this->db->get()->result();
		Template::set('histori', $histori);
		
		$detail_draft_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('detail_draft_laporan', $detail_draft_laporan);
		
		$detail_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
		Template::set('detail_laporan', $detail_laporan);
		
		$detail_pendukung = $this->spj_model->get_lampiran_penugasan($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('detail_pendukung', $detail_pendukung);
		
		if ($detail_laporan)
		{
			$status_laporan       = '<i class="fa fa-check-circle"></i> Tersedia';
			$status_laporan_color = '#28a745';
		}
		else
		{
			if ($detail_draft_laporan)
			{
				$status_laporan       = '<i class="fa fa-info-circle"></i> Draft Tersedia';
				$status_laporan_color = '#ffc107';
			}
			else
			{
				$status_laporan       = '<i class="fa fa-warning"></i> Tidak Tersedia';
				$status_laporan_color = '#dc3545';
			}
		}
		Template::set('status_laporan', $status_laporan);
		Template::set('status_laporan_color', $status_laporan_color);
		
		if ($spj->status == 1)
		{
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
		}
		else if ($spj->status == 2)
		{
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
		}
		else if ($spj->status == 3)
		{
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = 'orange';
		}
		else if ($spj->status == 4)
		{
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
		}
		else if ($spj->status == 5)
		{
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
		}
		else if ($spj->status == 6)
		{
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
		}
		else if ($spj->status == 7)
		{
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
		}
		else
		{
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);
		
		$list_pelaksana['ALL'] = 'Pilih Semua';
		foreach ($detail_pelaksana as $row) { $list_pelaksana[$row->id] = $row->eksternal_nama; }
		Template::set('list_pelaksana', $list_pelaksana);
		
		if ($detail->jenis_perjadin == 1)
		{
			$list_lokasi[''] = 'Pilih Negara';
			$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_negara FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_negara b ON a.negara_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.negara_id ORDER BY b.nama")->result();
			foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = $row->nama_negara; }
			Template::set('list_lokasi', $list_lokasi);
		}
		else
		{
			$list_lokasi[''] = 'Pilih Kota / Kabupaten';
			$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
			foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = $row->nama_kabkota; }
			Template::set('list_lokasi', $list_lokasi);
		}
		
		$list_spj_jenis[''] = 'Pilih Jenis SPJ';
		$query_jenis_spj = $this->db->query("SELECT * FROM z_parameter_spj_jenis WHERE deleted = 0")->result();
		foreach ($query_jenis_spj as $row) { $list_spj_jenis[$row->id] = $row->nama; }
		Template::set('list_spj_jenis', $list_spj_jenis);
		
		$list_angkutan[''] = 'Pilih Alat Angkutan Transportasi';
		$query_angkutan = $this->db->query("SELECT * FROM z_parameter_sbm_jenis_angkutan WHERE deleted = 0")->result();
		foreach ($query_angkutan as $row) { $list_angkutan[$row->id] = $row->nama; }
		Template::set('list_angkutan', $list_angkutan);
		
		$list_biaya_riil = array(
			'0' => 'Bukti Riil / At Cost',
			'1' => 'Surat Pernyataan',
			'2' => 'Transport Jabodetabek',
		);
		Template::set('list_biaya_riil', $list_biaya_riil);

		$list_komponen_atcost['0'] = 'Pilih Komponen';
		$query_komponen = $this->db->query("SELECT * FROM z_parameter_sbm_kategori_detail WHERE deleted = 0 AND sbm_kategori_id = '1' AND metode_pengeluaran = '0'")->result();
		foreach ($query_komponen as $row) { $list_komponen_atcost[$row->id] = $row->nama; }
		Template::set('list_komponen_atcost', $list_komponen_atcost);
		
		$list_tahun_anggaran = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun_anggaran', $list_tahun_anggaran);
		
		$list_panjer = array(
			'' => 'Pilih Jenis Uang Muka',
			'Uang Muka Tunai' => 'Uang Muka Tunai',
			'Uang Muka Tiket' => 'Uang Muka Tiket',
			'Uang Muka Transport' => 'Uang Muka Transport',
			'Uang Muka Penginapan' => 'Uang Muka Penginapan',
			'Uang Muka Lainnya' => 'Uang Muka Lainnya',
		);
		Template::set('list_panjer', $list_panjer);
		
		if ($this->input->post('simpan'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->save_spj();
			if ($spj_id)
			{
				Template::set_message('Berhasil Menyimpan SPJ', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_detail/'.base64_encode($internal_id));
			}
		}
		
		if ($this->input->post('tambah'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id 	 = $this->input->post('spj_id');
			$hasil       = $this->save_spj();
			if ($hasil)
			{
				Template::set_message('Berhasil Menyimpan SPJ', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_detail/'.base64_encode($internal_id).'/'.base64_encode('SINGLE-ADD').'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('ubah'))
		{
			$internal_id  = $this->input->post('internal_id');
			$spj_id       = $this->input->post('spj_id');
			$pelaksana_id = $this->input->post('pelaksana_id');
			$hasil        = $this->save_spj();
			if ($hasil)
			{
				Template::set_message('Berhasil Merubah SPJ', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Gagal Merubah SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_detail/'.base64_encode($internal_id).'/'.base64_encode('SINGLE-UPDATE').'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('metode', $metode);
		Template::set('spj_id', $spj_id);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('toolbar_title', 'Formulir Pengajuan SPJ');
		Template::render('wide_simwas');
	}
	
	public function pengajuan_narsum_formulir()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_narsum_formulir');
		$nomor_st = base64_decode($this->uri->segment(4));

		if ($this->input->post('cari') || $nomor_st)
		{
			$nomor = $this->input->post('nomor');
			if ($nomor == '') { $nomor = $nomor_st; }
			$cek_surat_tugas = $this->spj_model->cek_surat_tugas($nomor);
			
			if ($cek_surat_tugas)
			{
				$internal_id = $cek_surat_tugas->id;
				$spj_id      = $cek_surat_tugas->spj_id;
				
				$header = $this->spj_model->get_spj($spj_id, 2);
				Template::set('header', $header);
				
				$detail_pelaksana_narsum = $this->spj_model->get_detail_pelaksana_narsum($spj_id);
				Template::set('detail_pelaksana_narsum', $detail_pelaksana_narsum);
				
				$detail = $this->spj_model->get_detail_penugasan($internal_id);
				Template::set('detail', $detail);
				
				$detail_pelaksana = $this->spj_model->get_spj_pelaksana_narsum_detail($internal_id, 'SINGLE-ADD');
				Template::set('detail_pelaksana', $detail_pelaksana);
				
				$lokasi = $this->spj_model->get_lokasi_penugasan($internal_id);
				Template::set('lokasi', $lokasi);
				
				$detail_draft_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'DRAFT LAPORAN PENUGASAN');
				Template::set('detail_draft_laporan', $detail_draft_laporan);
				
				$detail_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
				Template::set('detail_laporan', $detail_laporan);
				
				$detail_pendukung = $this->spj_model->get_lampiran_penugasan($internal_id, 'FILE PENDUKUNG PENUGASAN');
				Template::set('detail_pendukung', $detail_pendukung);
				
				if ($detail_laporan)
				{
					$status_laporan       = '<i class="fa fa-check-circle"></i> Tersedia';
					$status_laporan_color = '#28a745';
				}
				else
				{
					if ($detail_draft_laporan)
					{
						$status_laporan       = '<i class="fa fa-info-circle"></i> Draft Tersedia';
						$status_laporan_color = '#ffc107';
					}
					else
					{
						$status_laporan       = '<i class="fa fa-warning"></i> Tidak Tersedia';
						$status_laporan_color = '#dc3545';
					}
				}
				Template::set('status_laporan', $status_laporan);
				Template::set('status_laporan_color', $status_laporan_color);
				
				if ($spj->status == 1)
				{
					$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
					$status_color = 'orange';
				}
				else if ($spj->status == 2)
				{
					$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
					$status_color = '#3c8dbc';
				}
				else if ($spj->status == 3)
				{
					$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
					$status_color = 'orange';
				}
				else if ($spj->status == 4)
				{
					$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
					$status_color = '#dc3545';
				}
				else if ($spj->status == 5)
				{
					$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
					$status_color = '#ffc107';
				}
				else if ($spj->status == 6)
				{
					$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
					$status_color = '#28a745';
				}
				else if ($spj->status == 7)
				{
					$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
					$status_color = '#dc3545';
				}
				else
				{
					$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
					$status_color = '#6c757d';
				}
				Template::set('status', $status);
				Template::set('status_color', $status_color);
				
				$list_pelaksana[''] = 'Pilih Narasumber';
				foreach ($detail_pelaksana as $row) { $list_pelaksana[$row->id] = $row->eksternal_nama; }
				Template::set('list_pelaksana', $list_pelaksana);
				
				$list_panggol[''] = 'Pilih Pangkat Golongan';
				$query_panggol = $this->db->query("SELECT * FROM z_parameter_pegawai_golongan_pangkat WHERE deleted = 0 ORDER BY golongan")->result();
				foreach ($query_panggol as $row) { $list_panggol[$row->id] = $row->pangkat.' - '.$row->golongan; }
				Template::set('list_panggol', $list_panggol);
				
				$list_bank[''] = 'Pilih Bank Tujuan';
				$query_bank = $this->db->query("SELECT * FROM z_parameter_bank WHERE deleted = 0 ORDER BY kode")->result();
				foreach ($query_bank as $row) { $list_bank[$row->id] = $row->kode.' - '.$row->nama; }
				Template::set('list_bank', $list_bank);
				
				$list_honorarium_narasumber[''] = 'Pilih Honorarium Narasumber';
				$query_honorarium_narasumber = $this->db->query("SELECT * FROM z_parameter_sbm_honorarium_narasumber WHERE tahun = '$detail->tahun' AND deleted = 0 ORDER BY nama")->result();
				foreach ($query_honorarium_narasumber as $row) { $list_honorarium_narasumber[$row->id] = $row->nama; }
				Template::set('list_honorarium_narasumber', $list_honorarium_narasumber);
				
				$list_tahun_anggaran = array(
					'' => 'Pilih Tahun',
					date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
					date('Y') => date('Y'),
					date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
				);
				Template::set('list_tahun_anggaran', $list_tahun_anggaran);
				
				Template::set('internal_id', $internal_id);
				Template::set('spj_id', $spj_id);
				Template::set('nomor', $nomor);
			}
			else
			{
				Template::set('nomor', $nomor);
				Template::set('error', true);
			}
		}
		
		if ($this->input->post('simpan'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->save_spj_narsum();
			if ($spj_id)
			{
				Template::set_message('Berhasil Menyimpan SPJ', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_formulir/'.base64_encode($internal_id));
			}
		}
		
		Template::set('toolbar_title', 'Formulir Pengajuan SPJ Narasumber');
		Template::render();
	}
	
	public function pengajuan_narsum_detail()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		$pegawai_id       = $this->input->get('idp');
		
		if ($spj_pelaksana_id != '')
		{
			$metode = '';
		}
		else
		{
			$metode = 'SINGLE-ADD';
		}
		
		$spj = $this->spj_model->get_spj($spj_id, 2);
		Template::set('spj', $spj);
		
		$spj_pelaksana = $this->spj_model->get_spj_pelaksana_narsum($spj_pelaksana_id);
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		$detail = $this->spj_model->get_detail_penugasan($internal_id);
		Template::set('detail', $detail);
		
		$detail_pelaksana = $this->spj_model->get_spj_pelaksana_narsum_detail($internal_id, $metode);
		Template::set('detail_pelaksana', $detail_pelaksana);
		
		$histori = $this->spj_model->get_spj_histori($internal_id, $spj_id);
		Template::set('histori', $histori);
		
		$lokasi = $this->spj_model->get_lokasi_penugasan($internal_id);
		Template::set('lokasi', $lokasi);
		
		$detail_draft_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('detail_draft_laporan', $detail_draft_laporan);
		
		$detail_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
		Template::set('detail_laporan', $detail_laporan);
		
		$detail_pendukung = $this->spj_model->get_lampiran_penugasan($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('detail_pendukung', $detail_pendukung);
		
		if ($detail_laporan)
		{
			$status_laporan       = '<i class="fa fa-check-circle"></i> Tersedia';
			$status_laporan_color = '#28a745';
		}
		else
		{
			if ($detail_draft_laporan)
			{
				$status_laporan       = '<i class="fa fa-info-circle"></i> Draft Tersedia';
				$status_laporan_color = '#ffc107';
			}
			else
			{
				$status_laporan       = '<i class="fa fa-warning"></i> Tidak Tersedia';
				$status_laporan_color = '#dc3545';
			}
		}
		Template::set('status_laporan', $status_laporan);
		Template::set('status_laporan_color', $status_laporan_color);
		
		if ($spj->status == 1)
		{
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
		}
		else if ($spj->status == 2)
		{
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
		}
		else if ($spj->status == 3)
		{
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = 'orange';
		}
		else if ($spj->status == 4)
		{
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
		}
		else if ($spj->status == 5)
		{
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
		}
		else if ($spj->status == 6)
		{
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
		}
		else if ($spj->status == 7)
		{
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
		}
		else
		{
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);
		
		$list_pelaksana[''] = 'Pilih Narasumber';
		foreach ($detail_pelaksana as $row) { $list_pelaksana[$row->id] = $row->eksternal_nama; }
		Template::set('list_pelaksana', $list_pelaksana);
		
		$list_panggol[''] = 'Pilih Pangkat Golongan';
		$query_panggol = $this->db->query("SELECT * FROM z_parameter_pegawai_golongan_pangkat WHERE deleted = 0 ORDER BY golongan")->result();
		foreach ($query_panggol as $row) { $list_panggol[$row->id] = $row->pangkat.' - '.$row->golongan; }
		Template::set('list_panggol', $list_panggol);
		
		$list_bank[''] = 'Pilih Bank Tujuan';
		$query_bank = $this->db->query("SELECT * FROM z_parameter_bank WHERE deleted = 0 ORDER BY kode")->result();
		foreach ($query_bank as $row) { $list_bank[$row->id] = $row->kode.' - '.$row->nama; }
		Template::set('list_bank', $list_bank);
		
		$list_honorarium_narasumber[''] = 'Pilih Honorarium Narasumber';
		$query_honorarium_narasumber = $this->db->query("SELECT * FROM z_parameter_sbm_honorarium_narasumber WHERE tahun = '$detail->tahun' AND deleted = 0 ORDER BY nama")->result();
		foreach ($query_honorarium_narasumber as $row) { $list_honorarium_narasumber[$row->id] = $row->nama; }
		Template::set('list_honorarium_narasumber', $list_honorarium_narasumber);
		
		$list_tahun_anggaran = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun_anggaran', $list_tahun_anggaran);
		
		if ($this->input->post('simpan'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->save_spj_narsum();
			if ($spj_id)
			{
				Template::set_message('Berhasil Menyimpan SPJ', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_detail/'.base64_encode($internal_id));
			}
		}
		
		if ($this->input->post('tambah'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id 	 = $this->input->post('spj_id');
			$hasil       = $this->save_spj_narsum();
			if ($hasil)
			{
				Template::set_message('Berhasil Menyimpan SPJ', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_detail/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('ubah'))
		{
			$internal_id      = $this->input->post('internal_id');
			$spj_id           = $this->input->post('spj_id');
			$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
			$hasil            = $this->save_spj_narsum();
			if ($hasil)
			{
				Template::set_message('Berhasil Merubah SPJ', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Gagal Merubah SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_detail/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($spj_pelaksana_id));
			}
		}
		
		if ($pegawai_id)
		{
			$internal_auditor_id = $pegawai_id;
		}
		else
		{
			$internal_auditor_id = $spj_pelaksana->internal_auditor_id;
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('internal_auditor_id', $internal_auditor_id);
		Template::set('spj_id', $spj_id);
		Template::set('spj_pelaksana_id', $spj_pelaksana_id);
		Template::set('toolbar_title', 'Formulir Pengajuan SPJ');
		Template::render('wide_simwas');
	}

	public function pengajuan_panjer_formulir()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_panjer_formulir');
		$nomor_st = base64_decode($this->uri->segment(4));

		if ($this->input->post('cari') || $nomor_st) {
			$nomor = $this->input->post('nomor');
			if ($nomor == '') { $nomor = $nomor_st; }
			$cek_surat_tugas = $this->spj_panjer_model->cek_surat_tugas($nomor);
			if ($cek_surat_tugas) {			
				$cek_panjer = $this->spj_panjer_model->cek_header_panjer_perjadin($cek_surat_tugas->id);
				if ($cek_panjer) {
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($cek_panjer->id));
				}

				$internal_id = $cek_surat_tugas->id;
				Template::set('internal_id', $internal_id);
				
				$detail = $this->spj_model->get_detail_penugasan($internal_id);
				Template::set('detail', $detail);
			
				$lokasi = $this->spj_model->get_lokasi_penugasan($internal_id);
				Template::set('lokasi', $lokasi);
				
				$list_tahun_anggaran = array(
					'' => 'Pilih Tahun',
					date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
					date('Y') => date('Y'),
					date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
				);
				Template::set('list_tahun_anggaran', $list_tahun_anggaran);

				$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
				$this->db->from("z_audit_internal_auditor a");
				$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
				$this->db->where("a.deleted", 0);
				$this->db->where("a.internal_id", $internal_id);
				$this->db->order_by("a.sort_order");
				$detail_pelaksana = $this->db->get()->result();
				Template::set('detail_pelaksana', $detail_pelaksana);

				$list_pelaksana['ALL'] = 'Pilih Semua';
				foreach ($detail_pelaksana as $row) { $list_pelaksana[$row->id] = $row->eksternal_nama; }
				Template::set('list_pelaksana', $list_pelaksana);

				$list_lokasi[''] = 'Pilih Kota / Kabupaten';
				$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
				foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = $row->nama_kabkota; }
				Template::set('list_lokasi', $list_lokasi);

				$list_spj_kategori[''] = 'Pilih Kategori UH';
				$query_kategori_uh = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0 ORDER BY spj_jenis_id AND nama")->result();
				foreach ($query_kategori_uh as $row) { $list_spj_kategori[$row->id] = $row->nama; }
				Template::set('list_spj_kategori', $list_spj_kategori);

				$list_pic['0'] = 'Pilih PIC Uang Muka';
				$query_pic = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
				foreach ($query_pic as $row) { $list_pic[$row->id] = $row->nama; }
				Template::set('list_pic', $list_pic);

				$list_jenis_transport = array(
					''  => 'Pilih Jenis Transport',
					'1' => 'Pesawat / Kereta',
					'2' => 'Taksi Bandara',
					'3' => 'Transportasi Antar Kabupaten',
				);
				Template::set('list_jenis_transport', $list_jenis_transport);

				$list_jenis_biaya = array(
					''  => 'Pilih Jenis Biaya',
					'1' => 'Biaya Visa',
				);
				Template::set('list_jenis_biaya', $list_jenis_biaya);

				$list_keterangan = array(
					''  	  => 'Pilih Keterangan',
					'Rekanan' => 'Rekanan',
					'Pribadi' => 'Pribadi',
				);
				Template::set('list_keterangan', $list_keterangan);

				$start_date   = $detail->start_date;
				$end_date     = $detail->end_date;
				$tgl1         = new DateTime($start_date);
				$tgl2         = new DateTime($end_date);
				$jumlah_hari  = $tgl2->diff($tgl1)->days + 1;
				$list_tanggal = $this->getDatesFromRange($start_date, $end_date);
				Template::set('start_date', $start_date);
				Template::set('end_date', $end_date);
				Template::set('jumlah_hari', $jumlah_hari);
				Template::set('list_tanggal', $list_tanggal);

				$internal_lokasi_id = $detail_pelaksana[0]->internal_lokasi_id;
				Template::set('internal_lokasi_id', $internal_lokasi_id);
				
				Template::set('internal_id', $internal_id);
				Template::set('nomor', $nomor);
			} else {
				Template::set('nomor', $nomor);
				Template::set('error', true);
			}
		}

		if ($this->input->post('simpan')) {
			$spj_panjer_id = $this->save_spj_panjer();
			if ($spj_panjer_id) {
				Template::set_message('Berhasil Menyimpan Uang Muka', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			} else {
				Template::set_message('Gagal Menyimpan Uang Muka', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
			}
		}

		Template::set('toolbar_title', 'Formulir Pengajuan Panjer / Uang Muka Perjadin');
		Template::render('wide_simwas');
	}

	public function pengajuan_panjer_pelaksana()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_auditor_id 	 = $this->input->post('internal_auditor_id');
		$spj_panjer_id 			 = $this->input->post('spj_panjer_id');
		$spj_panjer_pelaksana_id = $this->input->post('spj_panjer_pelaksana_id');
		
		$header   	   			 = $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		Template::set('header', $header);
		$internal_id   			 = $header->internal_id;

		$detail = $this->spj_model->get_detail_penugasan2($internal_id);
		Template::set('detail', $detail);

		$detail_pelaksana 		  = $this->spj_panjer_model->get_spj_header_pelaksana($spj_panjer_pelaksana_id);
		$detail_pelaksana_waiting = $this->spj_panjer_model->get_spj_pelaksana_panjer_waiting($header->internal_id);
		$st_pelaksana	  		  = $this->spj_model->cek_pelaksana_tugas($internal_auditor_id);
		Template::set('detail_pelaksana', $detail_pelaksana);
		Template::set('detail_pelaksana_waiting', $detail_pelaksana_waiting);
		Template::set('st_pelaksana', $st_pelaksana);

		$list_pelaksana[''] = 'Pilih Pelaksana';
		foreach ($detail_pelaksana_waiting as $row) { $list_pelaksana[$row->id] = $row->eksternal_nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$result_transport  = $this->spj_panjer_model->get_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 1);
		$result_uangharian = $this->spj_panjer_model->get_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 2);
		$result_penginapan = $this->spj_panjer_model->get_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 3);
		$result_lain 	   = $this->spj_panjer_model->get_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 7);
		Template::set('result_transport', $result_transport);
		Template::set('result_uangharian', $result_uangharian);
		Template::set('result_penginapan', $result_penginapan);
		Template::set('result_lain', $result_lain);

		$lokasi = $this->spj_model->get_lokasi_penugasan($internal_id);
		Template::set('lokasi', $lokasi);
		
		$list_lokasi[''] = 'Pilih Kota / Kabupaten';
		$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
		foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = $row->nama_kabkota; }
		Template::set('list_lokasi', $list_lokasi);

		$list_spj_kategori[''] = 'Pilih Kategori UH';
		$query_kategori_uh = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0 ORDER BY spj_jenis_id AND nama")->result();
		foreach ($query_kategori_uh as $row) { $list_spj_kategori[$row->id] = $row->nama; }
		Template::set('list_spj_kategori', $list_spj_kategori);

		$list_jenis_transport = array(
			''  => 'Pilih Jenis Transport',
			'1' => 'Pesawat / Kereta',
			'2' => 'Taksi Bandara',
			'3' => 'Transportasi Antar Kabupaten',
		);
		Template::set('list_jenis_transport', $list_jenis_transport);

		$list_jenis_biaya = array(
			''  => 'Pilih Jenis Biaya',
			'1' => 'Biaya Visa',
		);
		Template::set('list_jenis_biaya', $list_jenis_biaya);

		$list_keterangan = array(
			''  	  => 'Pilih Keterangan',
			'Rekanan' => 'Rekanan',
			'Pribadi' => 'Pribadi',
		);
		Template::set('list_keterangan', $list_keterangan);

		if ($detail_pelaksana) {
			$start_date   = $detail_pelaksana->start_date;
			$end_date     = $detail_pelaksana->end_date;
		} else {
			$start_date   = $detail->start_date;
			$end_date     = $detail->end_date;
		}
		
		$tgl1         = new DateTime($start_date);
		$tgl2         = new DateTime($end_date);
		$jumlah_hari  = $tgl2->diff($tgl1)->days + 1;
		if ($detail_pelaksana) {
			$list_tanggal = explode(',', $detail_pelaksana->date);
		} else {
			$list_tanggal = $this->getDatesFromRange($start_date, $end_date);
		}

		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		Template::set('jumlah_hari', $jumlah_hari);
		Template::set('list_tanggal', $list_tanggal);

		$internal_lokasi_id = $detail_pelaksana->internal_lokasi_id;
		Template::set('internal_lokasi_id', $internal_lokasi_id);
	
		$internal_auditor_id = $internal_auditor_id;
		Template::set('internal_auditor_id', $internal_auditor_id);

		Template::set('internal_id', $internal_id);
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::set('spj_panjer_pelaksana_id', $spj_panjer_pelaksana_id);

		if ($this->input->post('submit')) {
			$hasil = $this->save_spj_panjer_pelaksana();
			if ($hasil) {
				Template::set_message('Berhasil Menyimpan Uang Muka', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			} else {
				Template::set_message('Gagal Menyimpan Uang Muka', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
			}
		}

		Template::set('toolbar_title', 'Formulir Pengajuan Panjer / Uang Muka Perjadin');
		Template::render('wide_simwas');
	}

	public function save_spj_panjer()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id 			             = $this->input->post('id');
		$internal_id 			     = $this->input->post('internal_id');
		$spj_non_id 			     = $this->input->post('spj_non_id');
		$kategori 			     	 = $this->input->post('kategori');
		$uraian 				     = $this->input->post('uraian');
		$tahun_anggaran 			 = $this->input->post('tahun_anggaran');
		$jenis_belanja_id 			 = $this->input->post('jenis_belanja_id');
		$jenis_belanja_sub_id 		 = $this->input->post('jenis_belanja_sub_id');
		$jenis_belanja_sub_detail_id = $this->input->post('jenis_belanja_sub_detail_id');
		$instansi 					 = $this->input->post('instansi');
		$pic_id 					 = $this->input->post('pic_id');
		$ppk_id 					 = $this->input->post('ppk_id');
		$bendahara_id 			     = 213;

		$pelaksana_tugas             = $this->input->post('pelaksana_tugas');
		$internal_auditor_id         = $this->input->post('internal_auditor_id');
		$tanggal_penugasan           = $this->input->post('tanggal_penugasan');
		if ($tanggal_penugasan == '') { $tanggal_penugasan = null; }
		$start_date          		 = $this->input->post('start_date');
		$end_date            		 = $this->input->post('end_date');
		$internal_lokasi_id  		 = $this->input->post('internal_lokasi_id');
		$jumlah_pelaksana    		 = COUNT($internal_auditor_id);

		// RINCIAN
		$sbm_kategori_id        	 = $this->input->post('sbm_kategori_id');
		$spj_kategori_id             = $this->input->post('spj_kategori_id');
		$jenis_transport     		 = $this->input->post('jenis_transport');
		$jenis_biaya     		     = $this->input->post('jenis_biaya');
		$rincian         		 	 = $this->input->post('rincian');
		$jumlah_pax             	 = $this->input->post('jumlah_pax');
		$jumlah_hari               	 = $this->input->post('jumlah_hari');
		$nominal                	 = $this->input->post('nominal');
		$total 	 					 = $this->input->post('total');
		$keterangan          		 = $this->input->post('keterangan');
		$jumlah_biaya        		 = COUNT($rincian);

		if ($jumlah_pelaksana > 0 && $jumlah_biaya > 0) {
			$pengkodean      = 'P-PANJER';
			$nospj           = $this->spj_model->ambilnomor($pengkodean);
			$no_spj          = $nospj;
			$update_spj      = $no_spj + 1;
			$nomor_pengajuan = $no_spj.'/UANGMUKA/PPK/KU.04.03/'.date('m').'/'.date('Y');
			$this->audit_internal_model->updatenomor($pengkodean, $update_spj);

			$data_spj = array(
				'internal_id'	  			  => $internal_id,
				'spj_non_id' 	  			  => $spj_non_id,
				'kategori' 	      			  => $kategori,
				'uraian' 	  	  			  => $uraian,
				'tahun_anggaran'  			  => $tahun_anggaran,
				'jenis_belanja_id'  		  => $jenis_belanja_id,
				'jenis_belanja_sub_id'  	  => $jenis_belanja_sub_id,
				'jenis_belanja_sub_detail_id' => $jenis_belanja_sub_detail_id,
				'nomor_pengajuan' 			  => $nomor_pengajuan,
				'pic_id'		  			  => $pic_id,
				'ppk_id'		  			  => $ppk_id,
				'bendahara_id'	  			  => $bendahara_id,
				'created_by'        		  => $this->auth->user_id(),
				'created_username'  		  => $this->auth->user_name(),
				'created_on'        		  => date('Y-m-d H:i:s', time()),
				'modified_by'       		  => $this->auth->user_id(),
				'modified_username' 		  => $this->auth->user_name(),
				'modified_on'       		  => date('Y-m-d H:i:s', time())
			);
			$spj_panjer_id = $this->spj_panjer_model->insert($data_spj);
			if ($spj_panjer_id) {
				if ($pelaksana_tugas != 'ALL') {
					$cek_pelaksana = $this->spj_model->cek_pelaksana_tugas($pelaksana_tugas);
					if ($cek_pelaksana) {
						if ($cek_pelaksana->kategori == 'EKSTERNAL') {
							$instansi_satker = $cek_pelaksana->eksternal_instansi;
						} else {
							$instansi_satker = $instansi;
						}
						$cek_spj = $this->spj_panjer_model->cek_pelaksana_spj($internal_id, $pelaksana_tugas);
						if (!$cek_spj) {
							$data_spj_pelaksana = array(
								'spj_panjer_id'		  => $spj_panjer_id,
								'internal_lokasi_id'  => $internal_lokasi_id,
								'internal_auditor_id' => $cek_pelaksana->id,
								'auditor_id'          => $cek_pelaksana->auditor_id,
								'nip'                 => $cek_pelaksana->eksternal_nip,
								'nama'                => $cek_pelaksana->eksternal_nama,
								'pangkat_golongan'    => $cek_pelaksana->eksternal_panggol,
								'jabatan'             => $cek_pelaksana->eksternal_jabatan,
								'instansi'            => $instansi_satker,
								'date'                => $tanggal_penugasan,
								'start_date'          => $start_date,
								'end_date'            => $end_date,
								'created_by'          => $this->auth->user_id(),
								'created_username'    => $this->auth->user_name(),
								'created_on'          => date('Y-m-d H:i:s', time())
							);
							$hasil_spj_pelaksana = $this->spj_panjer_pelaksana_model->insert($data_spj_pelaksana);
							if ($hasil_spj_pelaksana) {
								for ($b=0; $b < $jumlah_biaya; $b++) {
									$data_spj_pelaksana_detail = array(
										'spj_panjer_id'           => $spj_panjer_id,
										'spj_panjer_pelaksana_id' => $hasil_spj_pelaksana,
										'sbm_kategori_id'  		  => $sbm_kategori_id[$b],
										'spj_kategori_id'     	  => $spj_kategori_id[$b],
										'jenis_transport'     	  => $jenis_transport[$b],
										'jenis_biaya'     		  => $jenis_biaya[$b],
										'rincian'          		  => $rincian[$b],
										'jumlah_pax'      		  => (float)str_replace('.', '', $jumlah_pax[$b]),
										'jumlah_hari'          	  => (float)str_replace('.', '', $jumlah_hari[$b]),
										'nominal'            	  => (float)str_replace('.', '', $nominal[$b]),
										'total'            		  => (float)str_replace('.', '', $total[$b]),
										'keterangan'       		  => $keterangan[$b],
										'created_by'       		  => $this->auth->user_id(),
										'created_username' 		  => $this->auth->user_name(),
										'created_on'       		  => date('Y-m-d H:i:s', time())
									);
									$this->spj_panjer_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
								}
							}
						}
					}
				} else {
					for ($a=0; $a < $jumlah_pelaksana; $a++) {
						$cek_pelaksana = $this->spj_model->cek_pelaksana_tugas($internal_auditor_id[$a]);
						if ($cek_pelaksana) {
							if ($cek_pelaksana->kategori == 'EKSTERNAL') {
								$instansi_satker = $cek_pelaksana->eksternal_instansi;
							} else {
								$instansi_satker = $instansi;
							}
							$cek_spj = $this->spj_panjer_model->cek_pelaksana_spj($internal_id, $internal_auditor_id[$a]);
							if (!$cek_spj) {
								$data_spj_pelaksana = array(
									'spj_panjer_id'		  => $spj_panjer_id,
									'internal_lokasi_id'  => $internal_lokasi_id,
									'internal_auditor_id' => $cek_pelaksana->id,
									'auditor_id'          => $cek_pelaksana->auditor_id,
									'nip'                 => $cek_pelaksana->eksternal_nip,
									'nama'                => $cek_pelaksana->eksternal_nama,
									'pangkat_golongan'    => $cek_pelaksana->eksternal_panggol,
									'jabatan'             => $cek_pelaksana->eksternal_jabatan,
									'instansi'            => $instansi_satker,
									'date'                => $tanggal_penugasan,
									'start_date'          => $start_date,
									'end_date'            => $end_date,
									'created_by'          => $this->auth->user_id(),
									'created_username'    => $this->auth->user_name(),
									'created_on'          => date('Y-m-d H:i:s', time())
								);
								$hasil_spj_pelaksana = $this->spj_panjer_pelaksana_model->insert($data_spj_pelaksana);
								if ($hasil_spj_pelaksana) {
									for ($b=0; $b < $jumlah_biaya; $b++) {
										$data_spj_pelaksana_detail = array(
											'spj_panjer_id'           => $spj_panjer_id,
											'spj_panjer_pelaksana_id' => $hasil_spj_pelaksana,
											'sbm_kategori_id'  		  => $sbm_kategori_id[$b],
											'spj_kategori_id'     	  => $spj_kategori_id[$b],
											'jenis_transport'     	  => $jenis_transport[$b],
											'jenis_biaya'     		  => $jenis_biaya[$b],
											'rincian'          		  => $rincian[$b],
											'jumlah_pax'      		  => (float)str_replace('.', '', $jumlah_pax[$b]),
											'jumlah_hari'          	  => (float)str_replace('.', '', $jumlah_hari[$b]),
											'nominal'            	  => (float)str_replace('.', '', $nominal[$b]),
											'total'            		  => (float)str_replace('.', '', $total[$b]),
											'keterangan'       		  => $keterangan[$b],
											'created_by'       		  => $this->auth->user_id(),
											'created_username' 		  => $this->auth->user_name(),
											'created_on'       		  => date('Y-m-d H:i:s', time())
										);
										$this->spj_panjer_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
									}
								}
							}
						}
					}
				}

				$this->save_spj_panjer_log(base64_encode($spj_panjer_id), base64_encode('Draft telah berhasil dibuat'), base64_encode(0), base64_encode(null));
				return $spj_panjer_id;
			}
		} else {
			return false;
		}
	}

	public function save_spj_panjer_pelaksana()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id	 			 = $this->input->post('spj_panjer_id');
		$spj_panjer_pelaksana_id	 = $this->input->post('spj_panjer_pelaksana_id');
		$internal_auditor_id	 	 = $this->input->post('internal_auditor_id');
		$tanggal_penugasan           = $this->input->post('tanggal_penugasan');
		if ($tanggal_penugasan == '') { $tanggal_penugasan = null; }
		$internal_lokasi_id  		 = $this->input->post('internal_lokasi_id');
		$status  		 			 = $this->input->post('status');

		$tanggal_array = explode(',', $tanggal_penugasan);
		sort($tanggal_array);
		$start_date = $tanggal_array[0];
		$end_date   = $tanggal_array[count($tanggal_array) - 1];

		// RINCIAN
		$pelaksana_detail_id       	 = $this->input->post('pelaksana_detail_id');
		$sbm_kategori_id        	 = $this->input->post('sbm_kategori_id');
		$spj_kategori_id             = $this->input->post('spj_kategori_id');
		$jenis_transport     		 = $this->input->post('jenis_transport');
		$jenis_biaya     		     = $this->input->post('jenis_biaya');
		$rincian         		 	 = $this->input->post('rincian');
		$jumlah_pax             	 = $this->input->post('jumlah_pax');
		$jumlah_hari               	 = $this->input->post('jumlah_hari');
		$nominal                	 = $this->input->post('nominal');
		$total 	 					 = $this->input->post('total');
		$keterangan          		 = $this->input->post('keterangan');
		$jumlah_biaya        		 = COUNT($rincian);

		$cek_pelaksana 				 = $this->spj_model->cek_pelaksana_tugas($internal_auditor_id);

		$data_spj_pelaksana = array(
			'spj_panjer_id'		  => $spj_panjer_id,
			'internal_lokasi_id'  => $internal_lokasi_id,
			'internal_auditor_id' => $cek_pelaksana->id,
			'auditor_id'          => $cek_pelaksana->auditor_id,
			'nip'                 => $cek_pelaksana->eksternal_nip,
			'nama'                => $cek_pelaksana->eksternal_nama,
			'pangkat_golongan'    => $cek_pelaksana->eksternal_panggol,
			'jabatan'             => $cek_pelaksana->eksternal_jabatan,
			'instansi'            => $cek_pelaksana->eksternal_instansi,
			'date'                => $tanggal_penugasan,
			'start_date'          => $start_date,
			'end_date'            => $end_date,
		);

		if ($spj_panjer_pelaksana_id != '') {
			$data_spj_pelaksana['modified_by']       = $this->auth->user_id();
			$data_spj_pelaksana['modified_username'] = $this->auth->user_name();
			$data_spj_pelaksana['modified_on']       = date('Y-m-d H:i:s', time());

			if ($status == 0 || $status == 4) {
				$data_spj_pelaksana['ttd'] = 0;
			}
				
			$this->db->where("id", $spj_panjer_pelaksana_id);
			$hasil_spj_pelaksana = $this->db->update("z_spj_panjer_pelaksana", $data_spj_pelaksana);
			if ($hasil_spj_pelaksana) {
				$data_delete_spj_pelaksana_detail['deleted'] = 1;
				$this->db->where("spj_panjer_id", $spj_panjer_id);
				$this->db->where("spj_panjer_pelaksana_id", $spj_panjer_pelaksana_id);
				$hapus_pelaksana_detail = $this->db->update("z_spj_panjer_pelaksana_detail", $data_delete_spj_pelaksana_detail);
				if ($hapus_pelaksana_detail) {
					for ($a=0; $a < $jumlah_biaya; $a++) {
						$data_spj_pelaksana_detail = array(
							'spj_panjer_id'           => $spj_panjer_id,
							'spj_panjer_pelaksana_id' => $spj_panjer_pelaksana_id,
							'sbm_kategori_id'  		  => $sbm_kategori_id[$a],
							'spj_kategori_id'     	  => $spj_kategori_id[$a],
							'jenis_transport'     	  => $jenis_transport[$a],
							'jenis_biaya'     		  => $jenis_biaya[$a],
							'rincian'          		  => $rincian[$a],
							'jumlah_pax'      		  => (float)str_replace('.', '', $jumlah_pax[$a]),
							'jumlah_hari'          	  => (float)str_replace('.', '', $jumlah_hari[$a]),
							'nominal'            	  => (float)str_replace('.', '', $nominal[$a]),
							'total'            		  => (float)str_replace('.', '', $total[$a]),
							'keterangan'       		  => $keterangan[$a],
						);
						
						if ($pelaksana_detail_id[$a] != '') {
							$data_spj_pelaksana_detail['modified_by']       = $this->auth->user_id();
							$data_spj_pelaksana_detail['modified_username'] = $this->auth->user_name();
							$data_spj_pelaksana_detail['modified_on']       = date('Y-m-d H:i:s', time());
							$data_spj_pelaksana_detail['deleted'] = 0;
							$this->db->where("id", $pelaksana_detail_id[$a]);
							$this->db->update("z_spj_panjer_pelaksana_detail", $data_spj_pelaksana_detail);
						} else {
							$data_spj_pelaksana_detail['created_by']       = $this->auth->user_id();
							$data_spj_pelaksana_detail['created_username'] = $this->auth->user_name();
							$data_spj_pelaksana_detail['created_on']       = date('Y-m-d H:i:s', time());
							$this->spj_panjer_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
						}
					}
					return true;
				} else {
					return false;
				}
			} else {
				return false;
			}
		} else {
			$data_spj_pelaksana['created_by']       = $this->auth->user_id();
			$data_spj_pelaksana['created_username'] = $this->auth->user_name();
			$data_spj_pelaksana['created_on']       = date('Y-m-d H:i:s', time());
			$hasil_spj_pelaksana = $this->spj_panjer_pelaksana_model->insert($data_spj_pelaksana);
			for ($a=0; $a < $jumlah_biaya; $a++) {
				$data_spj_pelaksana_detail = array(
					'spj_panjer_id'           => $spj_panjer_id,
					'spj_panjer_pelaksana_id' => $hasil_spj_pelaksana,
					'sbm_kategori_id'  		  => $sbm_kategori_id[$a],
					'spj_kategori_id'     	  => $spj_kategori_id[$a],
					'jenis_transport'     	  => $jenis_transport[$a],
					'jenis_biaya'     		  => $jenis_biaya[$a],
					'rincian'          		  => $rincian[$a],
					'jumlah_pax'      		  => (float)str_replace('.', '', $jumlah_pax[$a]),
					'jumlah_hari'          	  => (float)str_replace('.', '', $jumlah_hari[$a]),
					'nominal'            	  => (float)str_replace('.', '', $nominal[$a]),
					'total'            		  => (float)str_replace('.', '', $total[$a]),
					'keterangan'       		  => $keterangan[$a],
					'created_by'       		  => $this->auth->user_id(),
					'created_username' 		  => $this->auth->user_name(),
					'created_on'       		  => date('Y-m-d H:i:s', time())
				);
				$this->spj_panjer_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
			}
			return true;
		}
	}
	
	public function pengajuan_nonperjadin()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$id   			   = base64_decode($this->uri->segment(4));
		
		$pemeliharaan_kode = $this->input->get('pemeliharaan_kode');
		Template::set('pemeliharaan_kode', $pemeliharaan_kode);

		$nomor_st = base64_decode($this->input->get('ref_no'));
		Template::set('nomor_st', $nomor_st);
		
		$users = $this->spj_non_model->get_user_pegawai($this->auth->user_id());
		Template::set('users', $users);
		
		$detail = $this->spj_non_model->get_detail($id);
		Template::set('detail', $detail);
		
		$detail_rinci = $this->spj_non_model->get_detail_non_spj($id, 1, 0);
		Template::set('detail_rinci', $detail_rinci);
		
		// BMN Pemeliharaan
		$pemeliharaan = $this->bmn_pemeliharaan_model->get_detail_by_kode($pemeliharaan_kode);
		Template::set('pemeliharaan', $pemeliharaan);
		
		$pemeliharaan_spj = $this->bmn_pemeliharaan_model->get_detail_by_spj($id);
		Template::set('pemeliharaan_spj', $pemeliharaan_spj);
		
		$pemeliharaan_aset = Modules::run('ebmn/ebmn/get_aset', $pemeliharaan->aset_kategori, $pemeliharaan->aset_id);
		Template::set('pemeliharaan_aset', $pemeliharaan_aset);
		
		if ($detail)
		{
			$tahun_anggaran = $detail->tahun_anggaran;
			$pegawai_id 	= $detail->pegawai_id;
			$satker_id      = $detail->satker_id;
			
			$list_jenis_belanja_sub[''] = 'Pilih Sub Jenis Belanja';
			$query_jenis_belanja_sub = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE deleted = 0 AND jenis_belanja_id = '$detail->jenis_belanja_id' ORDER BY akun")->result();
			foreach ($query_jenis_belanja_sub as $row) { $list_jenis_belanja_sub[$row->id] = $row->akun.' - '.$row->nama; }
			Template::set('list_jenis_belanja_sub', $list_jenis_belanja_sub);
			
			$list_jenis_belanja_sub_detail[''] = 'Pilih Sub Detail Jenis Belanja';
			$query_jenis_belanja_sub_detail = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub_detail WHERE deleted = 0 AND jenis_belanja_sub_id = '$detail->jenis_belanja_sub_id' ORDER BY nama DESC")->result();
			foreach ($query_jenis_belanja_sub_detail as $row) { $list_jenis_belanja_sub_detail[$row->id] = $row->nama; }
			Template::set('list_jenis_belanja_sub_detail', $list_jenis_belanja_sub_detail);
			
			$jenis_belanja_id            = $detail->jenis_belanja_id;
			$jenis_belanja_sub_id        = $detail->jenis_belanja_sub_id;
			$jenis_belanja_sub_detail_id = $detail->jenis_belanja_sub_detail_id;
			Template::set('jenis_belanja_id', $jenis_belanja_id);
			Template::set('jenis_belanja_sub_id', $jenis_belanja_sub_id);
			Template::set('jenis_belanja_sub_detail_id', $jenis_belanja_sub_detail_id);
		}
		else
		{
			$tahun_anggaran = date('Y');
			if ($pemeliharaan) {
				$list_jenis_belanja_sub[''] = 'Pilih Sub Jenis Belanja';
				$query_jenis_belanja_sub = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE deleted = 0 AND jenis_belanja_id = '1' ORDER BY akun")->result();
				foreach ($query_jenis_belanja_sub as $row) { $list_jenis_belanja_sub[$row->id] = $row->akun.' - '.$row->nama; }
				Template::set('list_jenis_belanja_sub', $list_jenis_belanja_sub);
				
				$list_jenis_belanja_sub_detail[''] = 'Pilih Sub Detail Jenis Belanja';
				$query_jenis_belanja_sub_detail = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub_detail WHERE deleted = 0 AND jenis_belanja_sub_id = '4' ORDER BY nama DESC")->result();
				foreach ($query_jenis_belanja_sub_detail as $row) { $list_jenis_belanja_sub_detail[$row->id] = $row->nama; }
				Template::set('list_jenis_belanja_sub_detail', $list_jenis_belanja_sub_detail);
				
				$jenis_belanja_id            = 1;
				$jenis_belanja_sub_id        = 4;
				$jenis_belanja_sub_detail_id = '';

				$pegawai_id 	= $pemeliharaan->pegawai_id;
				$satker_id      = $pemeliharaan->pelaksana_id;
			} else {
				$list_jenis_belanja_sub[''] = 'Pilih Sub Jenis Belanja';
				Template::set('list_jenis_belanja_sub', $list_jenis_belanja_sub);
				
				$list_jenis_belanja_sub_detail[''] = 'Pilih Sub Detail Jenis Belanja';
				Template::set('list_jenis_belanja_sub_detail', $list_jenis_belanja_sub_detail);

				$pegawai_id 	= $users->id;
				$satker_id      = $users->inspektorat_id;
			}
			
			Template::set('jenis_belanja_id', $jenis_belanja_id);
			Template::set('jenis_belanja_sub_id', $jenis_belanja_sub_id);
			Template::set('jenis_belanja_sub_detail_id', $jenis_belanja_sub_detail_id);
		}
		Template::set('tahun_anggaran', $tahun_anggaran);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('satker_id', $satker_id);
		
		$list_tahun_anggaran = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun_anggaran', $list_tahun_anggaran);
		
		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$list_pegawai[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		$list_jenis_belanja[''] = 'Pilih Jenis Belanja';
		$query_jenis_belanja = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_belanja as $row) { $list_jenis_belanja[$row->id] = $row->nama; }
		Template::set('list_jenis_belanja', $list_jenis_belanja);
		
		$list_ppk[''] = 'Pilih PPK';
		$query_ppk = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE id IN('23','21','63') ORDER BY nama")->result();
		foreach ($query_ppk as $row) { $list_ppk[$row->id] = $row->nama; }
		Template::set('list_ppk', $list_ppk);
		
		$list_jenis_pajak[''] = 'Pilih Jenis Pajak';
		$query_jenis_pajak = $this->db->query("SELECT * FROM z_parameter_spj_jenis_pajak WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_pajak as $row) { $list_jenis_pajak[$row->id] = $row->nama; }
		Template::set('list_jenis_pajak', $list_jenis_pajak);
		
		$list_supplier[''] = 'Pilih Supplier';
		$query_supplier = $this->db->query("SELECT * FROM z_manajemen_supplier WHERE deleted = 0")->result();
		foreach ($query_supplier as $row) { $list_supplier[$row->id] = $row->nama_alias; }
		$list_supplier['0'] = 'Lainnya';
		Template::set('list_supplier', $list_supplier);
		
		$list_jenis_lampiran = array(
			'0' => 'SOFTFILE',
			'1' => 'HARDFILE',
		);
		Template::set('list_jenis_lampiran', $list_jenis_lampiran);
		
		if ($this->input->post('simpan'))
		{
			$spj_non_id = $this->save_spj_nonperjadin();
			if ($spj_non_id)
			{
				Template::set_message('Berhasil Menyimpan SPJ Non Perjadin', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan SPJ Non Perjadin', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin');
			}
		}
		
		Template::set('toolbar_title', 'Formulir Pengajuan SPJ Non Perjadin');
		Template::render('wide_simwas');
	}
	
	public function pengajuan_paket_meeting()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$id 	  = base64_decode($this->uri->segment(4));
		$nomor_st = base64_decode($this->input->get('ref_no'));
		Template::set('nomor_st', $nomor_st);

		$users = $this->spj_non_model->get_user_pegawai($this->auth->user_id());
		Template::set('users', $users);
		
		$detail = $this->spj_non_model->get_detail($id);
		Template::set('detail', $detail);
		
		$detail_rinci = $this->spj_non_model->get_detail_non_spj($id, 2, 'ALL');
		Template::set('detail_rinci', $detail_rinci);
		
		if ($detail)
		{
			$tahun_anggaran = $detail->tahun_anggaran;
			$pegawai_id 	= $detail->pegawai_id;
			$satker_id      = $detail->satker_id;
			
			$list_jenis_belanja_sub[''] = 'Pilih Sub Jenis Belanja';
			$query_jenis_belanja_sub = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE deleted = 0 AND jenis_belanja_id = '$detail->jenis_belanja_id' ORDER BY nama")->result();
			foreach ($query_jenis_belanja_sub as $row) { $list_jenis_belanja_sub[$row->id] = $row->akun.' - '.$row->nama; }
			Template::set('list_jenis_belanja_sub', $list_jenis_belanja_sub);
			
			$list_jenis_belanja_sub_detail[''] = 'Pilih Sub Detail Jenis Belanja';
			$query_jenis_belanja_sub_detail = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub_detail WHERE deleted = 0 AND jenis_belanja_sub_id = '$detail->jenis_belanja_sub_id' ORDER BY nama")->result();
			foreach ($query_jenis_belanja_sub_detail as $row) { $list_jenis_belanja_sub_detail[$row->id] = $row->nama; }
			Template::set('list_jenis_belanja_sub_detail', $list_jenis_belanja_sub_detail);
		}
		else
		{
			$tahun_anggaran = date('Y');
			$pegawai_id 	= $users->id;
			$satker_id      = $users->inspektorat_id;
			
			$list_jenis_belanja_sub[''] = 'Pilih Sub Jenis Belanja';
			Template::set('list_jenis_belanja_sub', $list_jenis_belanja_sub);
			
			$list_jenis_belanja_sub_detail[''] = 'Pilih Sub Detail Jenis Belanja';
			Template::set('list_jenis_belanja_sub_detail', $list_jenis_belanja_sub_detail);
		}
		Template::set('tahun_anggaran', $tahun_anggaran);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('satker_id', $satker_id);
		
		$list_tahun_anggaran = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun_anggaran', $list_tahun_anggaran);
		
		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$list_pegawai[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		$list_jenis_belanja[''] = 'Pilih Jenis Belanja';
		$query_jenis_belanja = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_belanja as $row) { $list_jenis_belanja[$row->id] = $row->nama; }
		Template::set('list_jenis_belanja', $list_jenis_belanja);
		
		$list_ppk[''] = 'Pilih PPK';
		$query_ppk = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE id IN('23','21','63') ORDER BY nama")->result();
		foreach ($query_ppk as $row) { $list_ppk[$row->id] = $row->nama; }
		Template::set('list_ppk', $list_ppk);
		
		$list_jenis_pajak[''] = 'Pilih Jenis Pajak';
		$query_jenis_pajak = $this->db->query("SELECT * FROM z_parameter_spj_jenis_pajak WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_pajak as $row) { $list_jenis_pajak[$row->id] = $row->nama; }
		Template::set('list_jenis_pajak', $list_jenis_pajak);
		
		$list_supplier[''] = 'Pilih Supplier';
		$query_supplier = $this->db->query("SELECT * FROM z_manajemen_supplier WHERE deleted = 0")->result();
		foreach ($query_supplier as $row) { $list_supplier[$row->id] = $row->nama_alias; }
		$list_supplier['0'] = 'Lainnya';
		Template::set('list_supplier', $list_supplier);
		
		$list_jenis_lampiran = array(
			'1' => 'HARDFILE',
			'0' => 'SOFTFILE',
		);
		Template::set('list_jenis_lampiran', $list_jenis_lampiran);
		
		$list_spj_kategori = array(
			'' => 'Pilih Kategori',
			'1' => 'Fullboard',
			'2' => 'Fullday',
			'3' => 'Halfday',
			'4' => 'Room Only',
			'5' => 'Additional',
		);
		Template::set('list_spj_kategori', $list_spj_kategori);
		
		if ($this->input->post('simpan'))
		{
			$spj_non_id = $this->save_spj_nonperjadin();
			if ($spj_non_id)
			{
				Template::set_message('Berhasil Menyimpan SPJ Non Perjadin', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan SPJ Non Perjadin', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin');
			}
		}
		
		Template::set('toolbar_title', 'Formulir Pengajuan SPJ Non Perjadin');
		Template::render('wide_simwas');
	}

	public function pengajuan_belanja_pegawai()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id = base64_decode($this->uri->segment(4));
		
		$users = $this->spj_belanja_model->get_user_pegawai($this->auth->user_id());
		Template::set('users', $users);
		
		$detail = $this->spj_belanja_model->get_belanja_spj($id);
		Template::set('detail', $detail);

		$akun_pengeluaran = $this->spj_belanja_model->get_detail_belanja_spj($id, 'PENGELUARAN');
		$akun_potongan    = $this->spj_belanja_model->get_detail_belanja_spj($id, 'POTONGAN');
		Template::set('akun_pengeluaran', $akun_pengeluaran);
		Template::set('akun_potongan', $akun_potongan);
		
		if ($detail) {
			$tahun_anggaran   = $detail->tahun_anggaran;
			$pegawai_id 	  = $detail->pegawai_id;
			$satker_id        = $detail->satker_id;
			
			$list_jenis_spp_sub[''] = 'Pilih Sub Jenis SPP';
			$query_jenis_spp_sub = $this->db->query("SELECT * FROM z_parameter_spp_sub WHERE deleted = 0 AND spp_id = '$detail->jenis_spp_id' ORDER BY kode")->result();
			foreach ($query_jenis_spp_sub as $row) { $list_jenis_spp_sub[$row->id] = $row->kode.' - '.$row->nama; }
			Template::set('list_jenis_spp_sub', $list_jenis_spp_sub);
			
			$list_jenis_spp_sub_detail[''] = 'Pilih Sub Detail Jenis SPP';
			$query_jenis_spp_sub_detail = $this->db->query("SELECT * FROM z_parameter_spp_sub_detail WHERE deleted = 0 AND spp_sub_id = '$detail->jenis_spp_sub_id' ORDER BY kode")->result();
			foreach ($query_jenis_spp_sub_detail as $row) { $list_jenis_spp_sub_detail[$row->id] = $row->kode.' - '.$row->nama; }
			Template::set('list_jenis_spp_sub_detail', $list_jenis_spp_sub_detail);
			
			$jenis_spp_id            = $detail->jenis_spp_id;
			$jenis_spp_sub_id        = $detail->jenis_spp_sub_id;
			$jenis_spp_sub_detail_id = $detail->jenis_spp_sub_detail_id;
			Template::set('jenis_spp_id', $jenis_spp_id);
			Template::set('jenis_spp_sub_id', $jenis_spp_sub_id);
			Template::set('jenis_spp_sub_detail_id', $jenis_spp_sub_detail_id);
		}
		else
		{
			$tahun_anggaran   = date('Y');
			$pegawai_id 	  = $users->id;
			$satker_id        = $users->inspektorat_id;
			
			$list_jenis_spp_sub[''] = 'Pilih Sub Jenis SPP';
			Template::set('list_jenis_spp_sub', $list_jenis_spp_sub);
			
			$list_jenis_spp_sub_detail[''] = 'Pilih Sub Detail Jenis SPP';
			Template::set('list_jenis_spp_sub_detail', $list_jenis_spp_sub_detail);
			
			Template::set('jenis_spp_id', $jenis_spp_id);
			Template::set('jenis_spp_sub_id', $jenis_spp_sub_id);
			Template::set('jenis_spp_sub_detail_id', $jenis_spp_sub_detail_id);
		}
		Template::set('tahun_anggaran', $tahun_anggaran);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('satker_id', $satker_id);
		
		$list_tahun_anggaran = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun_anggaran', $list_tahun_anggaran);
		
		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$list_pegawai[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		$list_jenis_belanja[''] = 'Pilih Jenis Belanja';
		$query_jenis_belanja = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja WHERE akun LIKE '5%' AND deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_belanja as $row) { $list_jenis_belanja[$row->id] = $row->akun.' - '.$row->nama; }
		Template::set('list_jenis_belanja', $list_jenis_belanja);

		$list_jenis_spp[''] = 'Pilih Jenis SPP';
		$query_jenis_spp = $this->db->query("SELECT * FROM z_parameter_spp WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_spp as $row) { $list_jenis_spp[$row->id] = $row->kode.' - '.$row->nama; }
		Template::set('list_jenis_spp', $list_jenis_spp);
		
		$list_ppk[''] = 'Pilih PPK';
		$query_ppk = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE id IN('23','21','63') ORDER BY nama")->result();
		foreach ($query_ppk as $row) { $list_ppk[$row->id] = $row->nama; }
		Template::set('list_ppk', $list_ppk);

		$list_akun_pengeluaran[''] = 'Pilih Akun Pengeluaran';
		$query_akun_pengeluaran = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE tipe IN ('1','3') AND deleted = 0 ORDER BY akun")->result();
		foreach ($query_akun_pengeluaran as $row) { $list_akun_pengeluaran[$row->akun] = $row->akun.' - '.$row->nama; }
		Template::set('list_akun_pengeluaran', $list_akun_pengeluaran);

		$list_akun_potongan[''] = 'Pilih Akun Potongan';
		$query_akun_potongan = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE tipe IN ('2','3') AND deleted = 0 ORDER BY akun")->result();
		foreach ($query_akun_potongan as $row) { $list_akun_potongan[$row->akun] = $row->akun.' - '.$row->nama; }
		Template::set('list_akun_potongan', $list_akun_potongan);
		
		$list_jenis_lampiran = array(
			'0' => 'SOFTFILE',
			'1' => 'HARDFILE',
		);
		Template::set('list_jenis_lampiran', $list_jenis_lampiran);
		
		if ($this->input->post('simpan'))
		{
			$spj_belanja_id = $this->save_spj_belanja();
			if ($spj_belanja_id)
			{
				Template::set_message('Berhasil Menyimpan SPJ Belanja Pegawai', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan SPJ Belanja Pegawai', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_pegawai');
			}
		}

		Template::set('id', $id);
		Template::set('toolbar_title', 'Formulir Pengajuan SPJ Belanja Pegawai');
		Template::render('wide_simwas');
	}

	public function pengajuan_kontraktual()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_kontraktual');
		$id = base64_decode($this->uri->segment(4));
		
		$users = $this->spj_kontraktual_model->get_user_pegawai($this->auth->user_id());
		Template::set('users', $users);
		
		$detail = $this->spj_kontraktual_model->get_kontraktual_spj($id);
		Template::set('detail', $detail);

		$akun_pengeluaran = $this->spj_kontraktual_model->get_detail_kontraktual_spj($id, 'PENGELUARAN');
		$akun_potongan    = $this->spj_kontraktual_model->get_detail_kontraktual_spj($id, 'POTONGAN');
		$akun_bast        = $this->spj_kontraktual_model->get_detail_kontraktual_spj($id, 'BAST/BAPP');
		$akun_bap         = $this->spj_kontraktual_model->get_detail_kontraktual_spj($id, 'BAP');
		
		Template::set('akun_pengeluaran', $akun_pengeluaran);
		Template::set('akun_potongan', $akun_potongan);
		Template::set('akun_bast', $akun_bast);
		Template::set('akun_bap', $akun_bap);
		
		if ($detail) {
			$tahun_anggaran   = $detail->tahun_anggaran;
			$pegawai_id 	  = $detail->pegawai_id;
			$satker_id        = $detail->satker_id;
			
			$list_jenis_spp_sub[''] = 'Pilih Sub Jenis SPP';
			$query_jenis_spp_sub = $this->db->query("SELECT * FROM z_parameter_spp_sub WHERE deleted = 0 AND spp_id = '$detail->jenis_spp_id' ORDER BY kode")->result();
			foreach ($query_jenis_spp_sub as $row) { $list_jenis_spp_sub[$row->id] = $row->kode.' - '.$row->nama; }
			Template::set('list_jenis_spp_sub', $list_jenis_spp_sub);
			
			$list_jenis_spp_sub_detail[''] = 'Pilih Sub Detail Jenis SPP';
			$query_jenis_spp_sub_detail = $this->db->query("SELECT * FROM z_parameter_spp_sub_detail WHERE deleted = 0 AND spp_sub_id = '$detail->jenis_spp_sub_id' ORDER BY kode")->result();
			foreach ($query_jenis_spp_sub_detail as $row) { $list_jenis_spp_sub_detail[$row->id] = $row->kode.' - '.$row->nama; }
			Template::set('list_jenis_spp_sub_detail', $list_jenis_spp_sub_detail);
			
			$jenis_spp_id            = $detail->jenis_spp_id;
			$jenis_spp_sub_id        = $detail->jenis_spp_sub_id;
			$jenis_spp_sub_detail_id = $detail->jenis_spp_sub_detail_id;
			Template::set('jenis_spp_id', $jenis_spp_id);
			Template::set('jenis_spp_sub_id', $jenis_spp_sub_id);
			Template::set('jenis_spp_sub_detail_id', $jenis_spp_sub_detail_id);
		}
		else
		{
			$tahun_anggaran   = date('Y');
			$pegawai_id 	  = $users->id;
			$satker_id        = $users->inspektorat_id;
			
			$list_jenis_spp_sub[''] = 'Pilih Sub Jenis SPP';
			Template::set('list_jenis_spp_sub', $list_jenis_spp_sub);
			
			$list_jenis_spp_sub_detail[''] = 'Pilih Sub Detail Jenis SPP';
			Template::set('list_jenis_spp_sub_detail', $list_jenis_spp_sub_detail);
			
			Template::set('jenis_spp_id', $jenis_spp_id);
			Template::set('jenis_spp_sub_id', $jenis_spp_sub_id);
			Template::set('jenis_spp_sub_detail_id', $jenis_spp_sub_detail_id);
		}
		Template::set('tahun_anggaran', $tahun_anggaran);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('satker_id', $satker_id);
		
		$list_tahun_anggaran = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun_anggaran', $list_tahun_anggaran);
		
		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$list_pegawai[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		$list_jenis_belanja[''] = 'Pilih Jenis Belanja';
		$query_jenis_belanja = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja WHERE akun LIKE '5%' AND deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_belanja as $row) { $list_jenis_belanja[$row->id] = $row->akun.' - '.$row->nama; }
		Template::set('list_jenis_belanja', $list_jenis_belanja);

		$list_supplier[''] = 'Pilih Supplier';
		$query_supplier = $this->db->query("SELECT * FROM z_manajemen_supplier WHERE deleted = 0")->result();
		foreach ($query_supplier as $row) { $list_supplier[$row->id] = $row->nama_alias; }
		Template::set('list_supplier', $list_supplier);

		$list_bank[''] = 'Pilih Bank';
		$query_bank = $this->db->query("SELECT * FROM z_parameter_bank WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_bank as $row) { $list_bank[$row->id] = $row->nama; }
		Template::set('list_bank', $list_bank);

		$list_jenis_spp[''] = 'Pilih Jenis SPP';
		$query_jenis_spp = $this->db->query("SELECT * FROM z_parameter_spp WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_spp as $row) { $list_jenis_spp[$row->id] = $row->kode.' - '.$row->nama; }
		Template::set('list_jenis_spp', $list_jenis_spp);
		
		$list_ppk[''] = 'Pilih PPK';
		$query_ppk = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE id IN('23','21','63') ORDER BY nama")->result();
		foreach ($query_ppk as $row) { $list_ppk[$row->id] = $row->nama; }
		Template::set('list_ppk', $list_ppk);

		$list_akun_pengeluaran[''] = 'Pilih Akun Pengeluaran';
		$query_akun_pengeluaran = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE tipe IN ('1','3') AND deleted = 0 ORDER BY akun")->result();
		foreach ($query_akun_pengeluaran as $row) { $list_akun_pengeluaran[$row->akun] = $row->akun.' - '.$row->nama; }
		Template::set('list_akun_pengeluaran', $list_akun_pengeluaran);

		$list_akun_potongan[''] = 'Pilih Akun Potongan';
		$query_akun_potongan = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE tipe IN ('2','3') AND deleted = 0 ORDER BY akun")->result();
		foreach ($query_akun_potongan as $row) { $list_akun_potongan[$row->akun] = $row->akun.' - '.$row->nama; }
		Template::set('list_akun_potongan', $list_akun_potongan);
		
		$list_jenis_lampiran = array(
			'0' => 'SOFTFILE',
			'1' => 'HARDFILE',
		);
		Template::set('list_jenis_lampiran', $list_jenis_lampiran);

		$list_cara_pembayaran = array(
			''  => 'Pilih Cara Pembayaran',
			'1' => 'SEKALIGUS',
			'2' => 'TERMIN',
		);
		Template::set('list_cara_pembayaran', $list_cara_pembayaran);
		
		if ($this->input->post('simpan'))
		{
			$spj_kontraktual_id = $this->save_spj_kontraktual();
			if ($spj_kontraktual_id)
			{
				Template::set_message('Berhasil Menyimpan SPJ Belanja Pegawai', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_kontraktual_review/'.base64_encode($spj_kontraktual_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan SPJ Belanja Pegawai', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_kontraktual');
			}
		}

		Template::set('id', $id);
		Template::set('toolbar_title', 'Formulir Pengajuan SPJ Kontraktual');
		Template::render('wide_simwas');
	}
	
	public function pengajuan_nonperjadin_review()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		$actions 		= $this->input->get('actions');
		
		if ($this->input->post('kirim'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$status      = 1;
			$hasil       = $this->save_spj_nonperjadin_status($status);
			if ($hasil)
			{
				$this->save_spj_nonperjadin_log(base64_encode($spj_non_id), base64_encode('Telah berhasil dikirim & diajukan kepada Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Non Perjadin Telah Berhasil diajukan & dikirim kepada PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('SPJ Non Perjadin Gagal Diajukan & dikirim kepada PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		if ($this->input->post('terima'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$status      = 2;
			$hasil       = $this->save_spj_nonperjadin_status($status);
			if ($hasil)
			{
				$this->save_spj_nonperjadin_log(base64_encode($spj_non_id), base64_encode('Telah diterima oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				$this->save_spj_nonperjadin_log(base64_encode($spj_non_id), base64_encode('Sedang Proses Verifikasi oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Non Perjadin Telah Berhasil diterima', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('SPJ Non Perjadin Gagal diterima', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		if ($this->input->post('tolak'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$catatan     = $this->input->post('catatan');
			$status      = 4;
			$hasil       = $this->save_spj_nonperjadin_status($status);
			if ($hasil)
			{
				$this->save_spj_nonperjadin_log(base64_encode($spj_non_id), base64_encode('Telah ditolak dan dikembalikan oleh PPK'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Non Perjadin Telah Berhasil Ditolak dan Dikembalikan oleh PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('SPJ Non Perjadin Gagal Ditolak dan Dikembalikan oleh PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		if ($this->input->post('verifikasi'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$hasil       = $this->save_verifikasi_nonperjadin();
			if ($hasil)
			{
				Template::set_message('Verifikasi SPJ Non Perjadin Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('Verifikasi SPJ Non Perjadin Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		if ($this->input->post('kirim_verifikasi'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$status      = 3;
			$hasil       = $this->save_spj_nonperjadin_status($status);
			if ($hasil)
			{
				$this->save_verifikasi_nonperjadin();
				
				$this->save_spj_nonperjadin_log(base64_encode($spj_non_id), base64_encode('Telah diverifikasi oleh PPK dan diajukan ke bendahara untuk proses pembayaran'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Non Perjadin Telah Berhasil diajukan ke bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('SPJ Non Perjadin Gagal Diajukan ke bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		if ($this->input->post('proses_pembayaran'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$status      = 5;
			$hasil       = $this->save_spj_nonperjadin_status($status);
			if ($hasil)
			{
				$this->save_spj_nonperjadin_log(base64_encode($spj_non_id), base64_encode('Telah diterima & dalam proses pembayaran oleh bendahara'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Non Perjadin Telah Berhasil diproses oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('SPJ Non Perjadin Gagal Diproses oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		if ($this->input->post('pembayaran'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$status      = 6;
			$hasil       = $this->save_spj_nonperjadin_status($status);
			if ($hasil)
			{
				$this->save_verifikasi_nonperjadin();
				$this->save_spj_nonperjadin_log(base64_encode($spj_non_id), base64_encode('Telah selesai dan di bayar oleh bendahara'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Non Perjadin Telah Berhasil diselesaikan oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('SPJ Non Perjadin Gagal diselesaikan oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		if ($this->input->post('simpan_pembayaran'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$hasil       = $this->save_verifikasi_nonperjadin();
			if ($hasil)
			{
				Template::set_message('SPJ Non Perjadin Telah Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('SPJ Non Perjadin Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		if ($this->input->post('tolak_bendahara'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$catatan     = $this->input->post('catatan');
			$status      = 7;
			$hasil       = $this->save_spj_nonperjadin_status($status);
			if ($hasil)
			{
				$this->save_spj_nonperjadin_log(base64_encode($spj_non_id), base64_encode('Telah ditolak dan dikembalikan oleh Bendahara'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Non Perjadin Telah Berhasil Ditolak dan Dikembalikan oleh Bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('SPJ Non Perjadin Gagal Ditolak dan Dikembalikan oleh Bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		$header = $this->spj_non_model->get_non_spj($spj_non_id, 'ALL');
		Template::set('header', $header);
		
		if (!$header)
		{
			Template::set_message('SPJ Non Perjadin sudah dihapus', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
		}
		
		$detail = $this->spj_non_model->get_detail_penugasan($header->internal_id);
		Template::set('detail', $detail);
		
		$detail_rinci = $this->spj_non_model->get_detail_non_spj($spj_non_id, $header->kategori, 0);
		Template::set('detail_rinci', $detail_rinci);
		
		$detail_bukti = $this->spj_non_model->get_bukti_non_spj($spj_non_id, 'BUKTI NON SPJ');
		Template::set('detail_bukti', $detail_bukti);
		
		if ($detail->start_date == $detail->end_date)
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail->end_date)), true);
		}
		Template::set('tanggal_pelaksanaan', $tanggal_pelaksanaan);
		
		$detail_lokasi = $this->spj_model->get_lokasi_penugasan($header->internal_id);
		Template::set('detail_lokasi', $detail_lokasi);
		
		$histori = $this->spj_non_model->get_non_spj_histori($spj_non_id);
		Template::set('histori', $histori);
		
		$users = $this->spj_non_model->get_user_pegawai($this->auth->user_id());
		Template::set('users', $users);
		
		if ($this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
		{
			$akses_ppk = true;
		}
		else
		{
			if ($header->ppk_id == $users->id || $this->auth->user_id() == 582)
			{
				$akses_ppk = true;
			}
			else
			{
				$akses_ppk = false;
			}
		}
		Template::set('akses_ppk', $akses_ppk);
		
		if ($this->auth->role_id() == 15 || $this->auth->user_id() == 582)
		{
			$akses_bendahara = true;
		}
		else
		{
			$akses_bendahara = false;
		}
		Template::set('akses_bendahara', $akses_bendahara);
		
		if ($header->status == 1)
		{
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
			$readonly     = 'readonly';
			$lock         = true;
		}
		else if ($header->status == 2)
		{
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
			{
				$readonly     = '';
				$lock         = false;
			}
			else
			{
				$readonly     = 'readonly';
				$lock         = true;
			}
		}
		else if ($header->status == 3)
		{
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$lock         = true;
		}
		else if ($header->status == 4)
		{
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
			$readonly     = '';
			$lock         = false;
		}
		else if ($header->status == 5)
		{
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 5)
			{
				$readonly     = '';
			}
			else
			{
				$readonly     = 'readonly';
			}
			$lock         = false;
		}
		else if ($header->status == 6)
		{
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$lock         = false;
		}
		else if ($header->status == 7)
		{
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
			{
				$readonly     = '';
			}
			else
			{
				$readonly     = 'readonly';
			}
			$lock         = false;
		}
		else
		{
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
			$readonly     = '';
			$lock         = false;
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);
		Template::set('readonly', $readonly);
		Template::set('lock', $lock);
		
		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$list_penerima[''] = 'Pilih Penerima';
		if ($header->supplier_nama_perusahaan != null)
		{
			$list_penerima['0:'.$header->supplier_nama_perusahaan] = $header->supplier_nama_perusahaan;
		}
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_penerima[$row->id.':'.$row->nama] = $row->nama; }
		Template::set('list_penerima', $list_penerima);
		
		if ($header->realisasi_satker_id != 0)
		{
			$realisasi_satker_id = $header->realisasi_satker_id;
		}
		else
		{
			$realisasi_satker_id = $header->satker_id;
		}
		Template::set('realisasi_satker_id', $realisasi_satker_id);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("spj_non_id", $spj_non_id);
		$this->db->where("kategori", "PEMBAYARAN SPJ");
		$this->db->where("deleted", 0);
		$lampiran_pembayaran = $this->db->get()->result();
		Template::set('lampiran_pembayaran', $lampiran_pembayaran);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("spj_non_id", $spj_non_id);
		$this->db->where("kategori", "KUITANSI SPJ");
		$this->db->where("deleted", 0);
		$lampiran_kuitansi = $this->db->get()->result();
		Template::set('lampiran_kuitansi', $lampiran_kuitansi);

		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("spj_non_id", $spj_non_id);
		$this->db->where("kategori", "BUKTI PAJAK");
		$this->db->where("deleted", 0);
		$lampiran_pajak = $this->db->get()->result();
		Template::set('lampiran_pajak', $lampiran_pajak);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("spj_non_id", $spj_non_id);
		$this->db->where("kategori", "BUKTI SPBY");
		$this->db->where("deleted", 0);
		$lampiran_spby = $this->db->get()->result();
		Template::set('lampiran_spby', $lampiran_spby);
		
		// KODE ANGGARAN
		$this->db->select("*", false);
		$this->db->from("z_spj_realisasi");
		if ($header->kategori == 2) {
			$this->db->where("kategori", "PAKET MEETING");
		} else {
			$this->db->where("kategori", "NONPERJADIN");
		}
		$this->db->where("spj_id", $spj_non_id);
		$this->db->where("deleted", 0);
		$spj_realisasi = $this->db->get()->result();
		Template::set('spj_realisasi', $spj_realisasi);
		
		$this->db->select("kode_sts_history", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("tahun", $header->tahun_anggaran);
		if ($spj_realisasi) {
			$this->db->where("kode_sts_history", $spj_realisasi[0]->kode_sts_history);
		}
		$this->db->order_by("id_api", "DESC");
		$status_history = $this->db->get()->row();
		Template::set('status_history', $status_history);
		
		$list_kegiatan[''] = 'Pilih Kegiatan';
		$query_kegiatan = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan")->result();
		foreach ($query_kegiatan as $row) { $list_kegiatan[$row->kode_kegiatan] = $row->kode_kegiatan.' - '.$row->uraian_kegiatan; }
		Template::set('list_kegiatan', $list_kegiatan);
		
		$list_output[''] = 'Pilih KRO';
		$query_output = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output")->result();
		foreach ($query_output as $row) { $list_output[$row->kode_kegiatan.'.'.$row->kode_output] = $row->kode_kegiatan.'.'.$row->kode_output.' - '.$row->uraian_output; }
		Template::set('list_output', $list_output);
		
		$list_suboutput[''] = 'Pilih RO';
		$query_suboutput = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput")->result();
		foreach ($query_suboutput as $row) { $list_suboutput[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.' - '.$row->uraian_suboutput; }
		Template::set('list_suboutput', $list_suboutput);
		
		$list_komponen[''] = 'Pilih Komponen';
		$query_komponen = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen")->result();
		foreach ($query_komponen as $row) { $list_komponen[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.' - '.$row->uraian_komponen; }
		Template::set('list_komponen', $list_komponen);
		
		$list_subkomponen[''] = 'Pilih Sub Komponen';
		$query_subkomponen = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen")->result();
		foreach ($query_subkomponen as $row) { $list_subkomponen[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen.' - '.$row->uraian_subkomponen; }
		Template::set('list_subkomponen', $list_subkomponen);
		
		$list_akuns[''] = 'Pilih Akun';
		$query_akuns = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen, kode_akun")->result();
		foreach ($query_akuns as $row) { $list_akuns[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen.'.'.$row->kode_akun] = $row->kode_akun.' - '.$row->uraian_akun; }
		Template::set('list_akuns', $list_akuns);
		
		$list_item[''] = 'Pilih Detail';
		$query_item = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen, kode_akun, kode_item")->result();
		foreach ($query_item as $row) { $list_item[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen.'.'.$row->kode_akun.'.'.$row->kode_item] = $row->kode_item.' - '.$row->uraian_item; }
		Template::set('list_item', $list_item);

		if ($header->kategori == 2) {
			$kategori_spby = 'PAKET MEETING';
		} else {
			$kategori_spby = 'NON PERJADIN';
		}
		Template::set('kategori_spby', $kategori_spby);
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('actions', $actions);
		Template::set('toolbar_title', 'Ringkasan Pengajuan SPJ Non Perjadin');
		Template::render('wide_simwas');
	}

	public function pengajuan_belanja_review()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id = base64_decode($this->uri->segment(4));
		$actions 		= $this->input->get('actions');
		
		if ($this->input->post('kirim'))
		{
			$spj_belanja_id  = $this->input->post('spj_belanja_id');
			$status      = 1;
			$hasil       = $this->save_spj_belanja_status($status);
			if ($hasil)
			{
				$this->save_spj_belanja_log(base64_encode($spj_belanja_id), base64_encode('Telah berhasil dikirim & diajukan kepada Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Belanja Pegawai Telah Berhasil diajukan & dikirim kepada PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
			else
			{
				Template::set_message('SPJ Belanja Pegawai Gagal Diajukan & dikirim kepada PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
		}
		
		if ($this->input->post('terima'))
		{
			$spj_belanja_id = $this->input->post('spj_belanja_id');
			$status         = 2;
			$hasil          = $this->save_spj_belanja_status($status);
			if ($hasil)
			{
				$this->save_spj_belanja_log(base64_encode($spj_belanja_id), base64_encode('Telah diterima oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				$this->save_spj_belanja_log(base64_encode($spj_belanja_id), base64_encode('Sedang Proses Verifikasi oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Belanja Pegawai Telah Berhasil diterima', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
			else
			{
				Template::set_message('SPJ Belanja Pegawai Gagal diterima', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
		}
		
		if ($this->input->post('tolak'))
		{
			$spj_belanja_id = $this->input->post('spj_belanja_id');
			$catatan        = $this->input->post('catatan');
			$status         = 4;
			$hasil          = $this->save_spj_belanja_status($status);
			if ($hasil)
			{
				$this->save_spj_belanja_log(base64_encode($spj_belanja_id), base64_encode('Telah ditolak dan dikembalikan oleh PPK'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Belanja Pegawai Telah Berhasil Ditolak dan Dikembalikan oleh PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
			else
			{
				Template::set_message('SPJ Belanja Pegawai Gagal Ditolak dan Dikembalikan oleh PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
		}
		
		if ($this->input->post('verifikasi'))
		{
			$spj_belanja_id = $this->input->post('spj_belanja_id');
			$hasil          = $this->save_verifikasi_belanja();
			if ($hasil)
			{
				Template::set_message('Verifikasi SPJ Belanja Pegawai Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
			else
			{
				Template::set_message('Verifikasi SPJ Belanja Pegawai Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
		}
		
		if ($this->input->post('verifikasi_close'))
		{
			$spj_belanja_id = $this->input->post('spj_belanja_id');
			$status         = 6;
			$hasil          = $this->save_spj_belanja_status($status);
			if ($hasil)
			{
				$this->save_verifikasi_belanja();
				$this->save_spj_belanja_log(base64_encode($spj_belanja_id), base64_encode('Telah diselesaikan oleh PPK'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Belanja Pegawai Telah Berhasil Ditutup', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
			else
			{
				Template::set_message('SPJ Belanja Pegawai Gagal Ditutup', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
		}

		if ($this->input->post('verifikasi_open'))
		{
			$spj_belanja_id = $this->input->post('spj_belanja_id');
			$catatan        = $this->input->post('catatan');
			$status         = 2;
			$hasil          = $this->save_spj_belanja_status($status);
			if ($hasil)
			{
				$this->save_spj_belanja_log(base64_encode($spj_belanja_id), base64_encode('SPP telah dibuka kembali oleh PPK'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Belanja Pegawai Telah Berhasil Dibuka Kembali oleh PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
			else
			{
				Template::set_message('SPJ Belanja Pegawai Gagal Dibuka Kembali oleh PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
		}
		
		$header = $this->spj_belanja_model->get_belanja_spj($spj_belanja_id);
		Template::set('header', $header);
		
		if (!$header)
		{
			Template::set_message('SPJ belanja pegawai sudah dihapus', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
		}
	
		$detail_pengeluaran = $this->spj_belanja_model->get_detail_belanja_spj($spj_belanja_id, 'PENGELUARAN');
		Template::set('detail_pengeluaran', $detail_pengeluaran);

		$detail_potongan = $this->spj_belanja_model->get_detail_belanja_spj($spj_belanja_id, 'POTONGAN');
		Template::set('detail_potongan', $detail_potongan);
		
		$lampiran_spm = $this->spj_belanja_model->get_bukti_belanja_spj($spj_belanja_id, 'BUKTI SPM');
		Template::set('lampiran_spm', $lampiran_spm);
		
		$histori = $this->spj_belanja_model->get_histori_belanja_spj($spj_belanja_id);
		Template::set('histori', $histori);
		
		$users = $this->spj_belanja_model->get_user_pegawai($this->auth->user_id());
		Template::set('users', $users);
		
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
		{
			$akses_ppk = true;
		}
		else
		{
			if ($header->ppk_id == $users->id || $this->auth->user_id() == 582)
			{
				$akses_ppk = true;
			}
			else
			{
				$akses_ppk = false;
			}
		}
		Template::set('akses_ppk', $akses_ppk);
		
		if ($header->status == 1)
		{
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
			$readonly     = 'readonly';
			$lock         = true;
		}
		else if ($header->status == 2)
		{
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
			{
				$readonly     = '';
				$lock         = false;
			}
			else
			{
				$readonly     = 'readonly';
				$lock         = true;
			}
		}
		else if ($header->status == 3)
		{
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$lock         = true;
		}
		else if ($header->status == 4)
		{
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
			$readonly     = '';
			$lock         = false;
		}
		else if ($header->status == 5)
		{
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 5)
			{
				$readonly     = '';
			}
			else
			{
				$readonly     = 'readonly';
			}
			$lock         = false;
		}
		else if ($header->status == 6)
		{
			$status       = '<i class="fa fa-check-circle"></i> Telah Diselesaikan';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$lock         = false;
		}
		else if ($header->status == 7)
		{
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
			{
				$readonly     = '';
			}
			else
			{
				$readonly     = 'readonly';
			}
			$lock         = false;
		}
		else
		{
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
			$readonly     = '';
			$lock         = false;
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);
		Template::set('readonly', $readonly);
		Template::set('lock', $lock);
		
		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$kategori_spm  = 'BELANJA PEGAWAI';
		$kategori_sp2d = 'BELANJA PEGAWAI';
		$kategori_spby = 'BELANJA PEGAWAI';
		$kategori_spp  = 'BELANJA PEGAWAI';
		Template::set('kategori_spm', $kategori_spm);
		Template::set('kategori_sp2d', $kategori_sp2d);
		Template::set('kategori_spby', $kategori_spby);
		Template::set('kategori_spp', $kategori_spp);

		Template::set('spj_belanja_id', $spj_belanja_id);
		Template::set('actions', $actions);
		Template::set('toolbar_title', 'Ringkasan Pengajuan SPJ Belanja Pegawai (ASN) dan Penghasilan PPNPN');
		Template::render('wide_simwas');
	}

	public function pengajuan_kontraktual_review()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_kontraktual');
		$spj_kontraktual_id = base64_decode($this->uri->segment(4));
		$actions 		    = $this->input->get('actions');
	
		$header = $this->spj_kontraktual_model->get_kontraktual_spj($spj_kontraktual_id);
		Template::set('header', $header);
		
		if (!$header)
		{
			Template::set_message('SPJ kontraktual sudah dihapus', 'error');
			Template::redirect($this->module_path.'/laporan/rekap_kontraktual');
		}
	
		$detail_pengeluaran = $this->spj_kontraktual_model->get_detail_kontraktual_spj($spj_kontraktual_id, 'PENGELUARAN');
		Template::set('detail_pengeluaran', $detail_pengeluaran);

		$detail_potongan = $this->spj_kontraktual_model->get_detail_kontraktual_spj($spj_kontraktual_id, 'POTONGAN');
		Template::set('detail_potongan', $detail_potongan);

		$detail_bast = $this->spj_kontraktual_model->get_detail_kontraktual_spj($spj_kontraktual_id, 'BAST/BAPP');
		Template::set('detail_bast', $detail_bast);

		$detail_bap = $this->spj_kontraktual_model->get_detail_kontraktual_spj($spj_kontraktual_id, 'BAP');
		Template::set('detail_bap', $detail_bap);
		
		$detail_bukti = $this->spj_kontraktual_model->get_bukti_kontraktual_spj($spj_kontraktual_id, 'BUKTI KONTRAKTUAL');
		Template::set('detail_bukti', $detail_bukti);
		
		$users = $this->spj_kontraktual_model->get_user_pegawai($this->auth->user_id());
		Template::set('users', $users);
		
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
		{
			$akses_ppk = true;
		}
		else
		{
			if ($header->ppk_id == $users->id || $this->auth->user_id() == 582)
			{
				$akses_ppk = true;
			}
			else
			{
				$akses_ppk = false;
			}
		}
		Template::set('akses_ppk', $akses_ppk);
		
		if ($header->status == 1)
		{
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
			$readonly     = 'readonly';
			$lock         = true;
		}
		else if ($header->status == 2)
		{
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
			{
				$readonly     = '';
				$lock         = false;
			}
			else
			{
				$readonly     = 'readonly';
				$lock         = true;
			}
		}
		else if ($header->status == 3)
		{
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$lock         = true;
		}
		else if ($header->status == 4)
		{
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
			$readonly     = '';
			$lock         = false;
		}
		else if ($header->status == 5)
		{
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 5)
			{
				$readonly     = '';
			}
			else
			{
				$readonly     = 'readonly';
			}
			$lock         = false;
		}
		else if ($header->status == 6)
		{
			$status       = '<i class="fa fa-check-circle"></i> Telah Diselesaikan';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$lock         = false;
		}
		else if ($header->status == 7)
		{
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
			{
				$readonly     = '';
			}
			else
			{
				$readonly     = 'readonly';
			}
			$lock         = false;
		}
		else
		{
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
			$readonly     = '';
			$lock         = false;
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);
		Template::set('readonly', $readonly);
		Template::set('lock', $lock);
		
		$kategori_spm  = 'KONTRAKTUAL';
		$kategori_sp2d = 'KONTRAKTUAL';
		$kategori_spby = 'KONTRAKTUAL';
		$kategori_spp  = 'KONTRAKTUAL';
		Template::set('kategori_spm', $kategori_spm);
		Template::set('kategori_sp2d', $kategori_sp2d);
		Template::set('kategori_spby', $kategori_spby);
		Template::set('kategori_spp', $kategori_spp);

		Template::set('spj_kontraktual_id', $spj_kontraktual_id);
		Template::set('actions', $actions);
		Template::set('toolbar_title', 'Ringkasan Pengajuan SPJ Kontraktual');
		Template::render('wide_simwas');
	}
	
	public function pengajuan_nonperjadin_cetak()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$header = $this->spj_non_model->get_non_spj($spj_non_id, 1);
		$data['header'] = $header;
		
		$detail = $this->spj_non_model->get_detail_non_spj($spj_non_id, 1, 0);
		$data['detail'] = $detail;
		
		$jumlah_biaya = $this->spj_non_model->sum_detail_non_spj($spj_non_id);
		$data['jumlah_biaya'] = $jumlah_biaya;
		
		if ($header->ttd_penerima == 1)
		{
			if ($header->ttd_penerima_img == null)
			{
				$signature_pelaksana = $header->ttd_img_penerima;
			}
			else
			{
				$signature_pelaksana = $header->ttd_penerima_img;
			}
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->ppk_id);
		$data_ppk = $this->db->get()->row();
		$data['ppk'] = $data_ppk;
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->bendahara_id);
		$data_bendahara = $this->db->get()->row();
		$data['bendahara'] = $data_bendahara;
		
		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}
		
		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}
		
		$data['spj_non_id']    = $spj_non_id;
		$data['toolbar_title'] = 'Pengajuan SPJ Non Perjadin a.n '.$header->pegawai_nama.'';
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_nonperjadin_pdf', $data, true);
		$this->pdf->createPDF($html, 'Cetak Pengajuan SPJ Non Perjadin', false, 'A4', 'portrait');
	}

	public function pengajuan_nonperjadin_download_zip()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$header 			 = $this->spj_non_model->get_non_spj($spj_non_id, 'ALL');
		if ($header->kategori == 2) {
			$kategori = "PAKET MEETING";
		} else {
			$kategori = "NON PERJADIN";
		}
		$lampiran_pengajuan  = $this->spj_non_model->get_bukti_non_spj($spj_non_id, 'BUKTI NON SPJ');
		$lampiran_pembayaran = $this->spj_non_model->get_bukti_non_spj($spj_non_id, 'PEMBAYARAN SPJ');
		$lampiran_kuitansi   = $this->spj_non_model->get_bukti_non_spj($spj_non_id, 'KUITANSI SPJ');
		$lampiran_pajak      = $this->spj_non_model->get_bukti_non_spj($spj_non_id, 'BUKTI PAJAK');

		$lampiran_spby       = $this->spby_model->get_list($kategori, $spj_non_id);
		$lampiran_spm        = $this->spm_model->get_list($kategori, $spj_non_id);
		$lampiran_sp2d       = $this->sp2d_model->get_list($kategori, $spj_non_id);
		$lampiran_spp        = $this->spp_model->get_list($kategori, $spj_non_id);

		if ($lampiran_pengajuan || $lampiran_pembayaran || $lampiran_kuitansi || $lampiran_pajak || $lampiran_spby || $lampiran_spm || $lampiran_sp2d || $lampiran_spp)
		{
			$this->load->library('zip');

			if ($header->kategori == 2) {
				$PengajuanSPJ = $this->pengajuan_paket_meeting_cetak_pdf($spj_non_id);
				$this->zip->read_file($PengajuanSPJ['path_file'], $PengajuanSPJ['nama_file']);
				unlink($PengajuanSPJ['path_file']);
			} else {
				$PengajuanSPJ = $this->pengajuan_nonperjadin_cetak_pdf($spj_non_id);
				$this->zip->read_file($PengajuanSPJ['path_file'], $PengajuanSPJ['nama_file']);
				unlink($PengajuanSPJ['path_file']);
			}
			
			if ($lampiran_pengajuan)
			{
				foreach ($lampiran_pengajuan as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					if (file_exists($filepath)) {
						$this->zip->read_file($filepath, 'BUKTI DUKUNG PENGAJUAN/'.$row->file_pendukung);
					}
				}
			}

			if ($lampiran_pembayaran)
			{
				foreach ($lampiran_pembayaran as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					if (file_exists($filepath)) {
						$this->zip->read_file($filepath, 'BUKTI PEMBAYARAN/'.$row->file_pendukung);
					}
				}
			}
			
			if ($lampiran_kuitansi)
			{
				foreach ($lampiran_kuitansi as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					if (file_exists($filepath)) {
						$this->zip->read_file($filepath, 'BUKTI KUITANSI/'.$row->file_pendukung);
					}
				}
			}
			
			if ($lampiran_pajak)
			{
				foreach ($lampiran_pajak as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					if (file_exists($filepath)) {
						$this->zip->read_file($filepath, 'BUKTI POTONG PAJAK/'.$row->file_pendukung);
					}
				}
			}

			// SPBY - folder per nomor
			$this->addNumberedFolderFiles($lampiran_spby, 'SPBY');

			// SPM - folder per nomor
			$this->addNumberedFolderFiles($lampiran_spm, 'SPM');

			// SP2D - folder per nomor
			$this->addNumberedFolderFiles($lampiran_sp2d, 'SP2D');

			// SPP - folder per nomor
			$this->addNumberedFolderFiles($lampiran_spp, 'SPP');

			// Download
			$filename = "Lampiran ".$kategori." - ".$header->kode_pengajuan.".zip";
			$this->zip->download($filename);
		}
		else
		{
			Template::set_message('Lampiran pengajuan tidak tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
		}
	}

	public function pengajuan_narsum_download_zip()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));
		$spj_id      = base64_decode($this->uri->segment(5));
		
		$header = $this->spj_model->get_spj($spj_id, 2);
		$detail = $this->spj_model->get_detail_penugasan($internal_id);

		$lampiran_pembayaran = $this->spj_model->get_bukti_narsum($internal_id, $spj_id, 'PEMBAYARAN SPJ');
		$lampiran_kuitansi   = $this->spj_model->get_bukti_narsum($internal_id, $spj_id, 'KUITANSI SPJ');
		$lampiran_pajak      = $this->spj_model->get_bukti_narsum($internal_id, $spj_id, 'BUKTI PAJAK');

		$lampiran_spby       = $this->spby_model->get_list('NARASUMBER', $spj_id);
		$lampiran_spm        = $this->spm_model->get_list('NARASUMBER', $spj_id);
		$lampiran_sp2d       = $this->sp2d_model->get_list('NARASUMBER', $spj_id);
		$lampiran_spp        = $this->spp_model->get_list('NARASUMBER', $spj_id);

		if ($lampiran_pembayaran || $lampiran_kuitansi || $lampiran_pajak || $lampiran_spby || $lampiran_spm || $lampiran_sp2d || $lampiran_spp)
		{
			$this->load->library('zip');

			$PengajuanSPJ = $this->pengajuan_narsum_cetak_pdf($internal_id, $spj_id);
			$this->zip->read_file($PengajuanSPJ['path_file'], $PengajuanSPJ['nama_file']);
			unlink($PengajuanSPJ['path_file']);
			
			if ($lampiran_pembayaran)
			{
				foreach ($lampiran_pembayaran as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					if (file_exists($filepath)) {
						$this->zip->read_file($filepath, 'BUKTI PEMBAYARAN/'.$row->file_pendukung);
					}
				}
			}
			
			if ($lampiran_kuitansi)
			{
				foreach ($lampiran_kuitansi as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					if (file_exists($filepath)) {
						$this->zip->read_file($filepath, 'BUKTI KUITANSI/'.$row->file_pendukung);
					}
				}
			}
			
			if ($lampiran_pajak)
			{
				foreach ($lampiran_pajak as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					if (file_exists($filepath)) {
						$this->zip->read_file($filepath, 'BUKTI POTONG PAJAK/'.$row->file_pendukung);
					}
				}
			}

			// SPBY - folder per nomor
			$this->addNumberedFolderFiles($lampiran_spby, 'SPBY');

			// SPM - folder per nomor
			$this->addNumberedFolderFiles($lampiran_spm, 'SPM');

			// SP2D - folder per nomor
			$this->addNumberedFolderFiles($lampiran_sp2d, 'SP2D');

			// SPP - folder per nomor
			$this->addNumberedFolderFiles($lampiran_spp, 'SPP');

			// Download
			$filename = "Lampiran Narasumber - ".$detail->nomor_st.".zip";
			$this->zip->download($filename);
		}
		else
		{
			Template::set_message('Lampiran pengajuan tidak tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
	}

	private function extractFilesList($row)
	{
		$filesArray = [];
		if (empty($row)) {
			return $filesArray;
		}

		if (!empty($row->file_pendukung)) {
			$decoded = json_decode($row->file_pendukung, true);
			if (is_array($decoded)) {
				$filesArray = $decoded;
			} else {
				$filesArray = [$row->file_pendukung];
			}
		}

		if (empty($filesArray)) {
			if (!empty($row->file)) {
				$decoded2 = json_decode($row->file, true);
				if (is_array($decoded2)) {
					$filesArray = $decoded2;
				} else {
					$filesArray = [$row->file];
				}
			} elseif (!empty($row->file_name)) {
				$filesArray = [$row->file_name];
			} elseif (!empty($row->filename)) {
				$filesArray = [$row->filename];
			}
		}

		$filesArray = array_values(array_filter(array_map('strval', $filesArray)));

		return $filesArray;
	}

	private function addNumberedFolderFiles($rows, $prefix)
	{
		if (!$rows) return;

		foreach ($rows as $row) {
			$rawNomor = '';
			if (isset($row->nomor) && $row->nomor !== null) {
				$rawNomor = (string)$row->nomor;
			} elseif (isset($row->no) && $row->no !== null) {
				$rawNomor = (string)$row->no;
			} elseif (isset($row->number) && $row->number !== null) {
				$rawNomor = (string)$row->number;
			} else {
				$rawNomor = 'id_'.$row->id;
			}

			$safeNomor = preg_replace('/[^A-Za-z0-9_\-\. ]+/', '_', $rawNomor);
			$zipFolder = rtrim($prefix, '/') . '/' . $safeNomor;

			$files = $this->extractFilesList($row);
			foreach ($files as $file) {
				$filepath = FCPATH . '/uploads/lampiran/espj/' . $file;
				if (file_exists($filepath)) {
					$this->zip->read_file($filepath, $zipFolder . '/' . $file);
				}
			}
		}
	}

	public function pengajuan_paket_meeting_cetak()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$header = $this->spj_non_model->get_non_spj($spj_non_id, 2);
		$data['header'] = $header;
		
		$detail = $this->spj_non_model->get_detail_non_spj($spj_non_id, 2, 'ALL');
		$data['detail'] = $detail;
		
		$jumlah_biaya = $this->spj_non_model->sum_detail_non_spj($spj_non_id);
		$data['jumlah_biaya'] = $jumlah_biaya;
		
		if ($header->ttd_penerima == 1)
		{
			if ($header->ttd_penerima_img == null)
			{
				$signature_pelaksana = $header->ttd_img_penerima;
			}
			else
			{
				$signature_pelaksana = $header->ttd_penerima_img;
			}
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;
		
		$data_ppk = $this->spj_model->get_data_pegawai($header->ppk_id);
		$data_bendahara = $this->spj_model->get_data_pegawai($header->bendahara_id);
		$data['data_ppk'] = $data_ppk;
		$data['data_bendahara'] = $data_bendahara;
		
		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}
		
		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}
		
		$data['spj_non_id']    = $spj_non_id;
		$data['toolbar_title'] = 'Pengajuan SPJ Paket Meeting a.n '.$header->pegawai_nama.'';
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_paket_meeting_pdf', $data, true);
		$this->pdf->createPDF($html, 'Cetak Pengajuan SPJ Paket Meeting', false, 'A4', 'portrait');
	}
	
	public function pengajuan_nonperjadin_hapus()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id  = base64_decode($this->uri->segment(4));
		$cek = $this->spj_non_model->get_detail($spj_non_id);
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_non_id);
			$this->db->update("z_spj_non", $data);
			
			// Cek dulu detail
			$this->db->select("*", false);
			$this->db->from("z_spj_non_detail");
			$this->db->where("spj_non_id", $spj_non_id);
			$this->db->where("deleted", 0);
			$cek_detail = $this->db->get()->result();
			if ($cek_detail)
			{
				foreach ($cek_detail as $row)
				{
					$data_detail = array(
						'deleted'           => 1,
						'modified_by'       => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on'       => date('Y-m-d H:i:s', time())
					);
					$this->db->where("id", $row->id);
					$this->db->update("z_spj_non_detail", $data_detail);
				}
			}
			
			// Cek dulu lampiran
			$cek_lampiran = $this->spj_non_model->get_bukti_non_spj($spj_non_id, 'ALL');
			if ($cek_lampiran)
			{
				foreach ($cek_lampiran as $row)
				{
					$data_lampiran = array(
						'deleted'           => 1,
						'modified_by'       => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on'       => date('Y-m-d H:i:s', time())
					);
					$this->db->where("id", $row->id);
					$this->db->update("z_spj_non_lampiran", $data_lampiran);
				}
			}
			
			Template::set_message('Berhasil Menghapus SPJ Non Perjadin atas nama '.$cek->pegawai_nama, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
		}
		else
		{
			Template::set_message('Gagal Menghapus SPJ Non Perjadin, dikarenakan data tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
		}
	}

	public function pengajuan_belanja_hapus()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id = base64_decode($this->uri->segment(4));
		$cek 			= $this->spj_belanja_model->get_belanja_spj($spj_belanja_id);
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_belanja_id);
			$this->db->update("z_spj_belanja", $data);
			
			// Cek dulu detail
			$this->db->select("*", false);
			$this->db->from("z_spj_belanja_detail");
			$this->db->where("spj_belanja_id", $spj_belanja_id);
			$this->db->where("deleted", 0);
			$cek_detail = $this->db->get()->result();
			if ($cek_detail)
			{
				foreach ($cek_detail as $row)
				{
					$data_detail = array(
						'deleted'           => 1,
						'modified_by'       => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on'       => date('Y-m-d H:i:s', time())
					);
					$this->db->where("id", $row->id);
					$this->db->update("z_spj_belanja_detail", $data_detail);
				}
			}
			
			// Cek dulu lampiran
			$cek_lampiran = $this->spj_belanja_model->get_bukti_belanja_spj($spj_belanja_id, 'ALL');
			if ($cek_lampiran)
			{
				foreach ($cek_lampiran as $row)
				{
					$data_lampiran = array(
						'deleted'           => 1,
						'modified_by'       => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on'       => date('Y-m-d H:i:s', time())
					);
					$this->db->where("id", $row->id);
					$this->db->update("z_spj_belanja_lampiran", $data_lampiran);
				}
			}
			
			Template::set_message('Berhasil Menghapus SPJ Belanja', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
		}
		else
		{
			Template::set_message('Gagal Menghapus SPJ Belanja, dikarenakan data tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
		}
	}

	public function pengajuan_kontraktual_hapus()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_kontraktual');
		$spj_kontraktual_id = base64_decode($this->uri->segment(4));
		$cek 			    = $this->spj_kontraktual_model->get_kontraktual_spj($spj_kontraktual_id);
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_kontraktual_id);
			$this->db->update("z_spj_kontraktual", $data);
			
			// Cek dulu detail
			$this->db->select("*", false);
			$this->db->from("z_spj_kontraktual_detail");
			$this->db->where("spj_kontraktual_id", $spj_kontraktual_id);
			$this->db->where("deleted", 0);
			$cek_detail = $this->db->get()->result();
			if ($cek_detail)
			{
				foreach ($cek_detail as $row)
				{
					$data_detail = array(
						'deleted'           => 1,
						'modified_by'       => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on'       => date('Y-m-d H:i:s', time())
					);
					$this->db->where("id", $row->id);
					$this->db->update("z_spj_kontraktual_detail", $data_detail);
				}
			}
			
			// Cek dulu lampiran
			$cek_lampiran = $this->spj_kontraktual_model->get_bukti_kontraktual_spj($spj_kontraktual_id, 'ALL');
			if ($cek_lampiran)
			{
				foreach ($cek_lampiran as $row)
				{
					$data_lampiran = array(
						'deleted'           => 1,
						'modified_by'       => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on'       => date('Y-m-d H:i:s', time())
					);
					$this->db->where("id", $row->id);
					$this->db->update("z_spj_kontraktual_lampiran", $data_lampiran);
				}
			}
			
			Template::set_message('Berhasil Menghapus SPJ Kontraktual', 'success');
			Template::redirect($this->module_path.'/laporan/rekap_kontraktual');
		}
		else
		{
			Template::set_message('Gagal Menghapus SPJ Kontraktual, dikarenakan data tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.'/laporan/rekap_kontraktual');
		}
	}
	
	public function pengajuan_nonperjadin_lampiran()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		$kategori   = base64_decode($this->uri->segment(5));
		
		if ($this->input->post('upload'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$kategori    = $this->input->post('kategori');
			$hasil       = $this->save_spj_nonperjadin_lampiran();
			if ($hasil)
			{
				Template::set_message($kategori.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message($kategori.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		$list_jenis_lampiran = array(
			'0' => 'SOFTFILE',
			'1' => 'HARDFILE',
		);
		Template::set('list_jenis_lampiran', $list_jenis_lampiran);
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Form Tambah Bukti Lampiran');
		Template::render();
	}

	public function pengajuan_belanja_lampiran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id = base64_decode($this->uri->segment(4));
		$kategori       = base64_decode($this->uri->segment(5));
		
		if ($this->input->post('upload'))
		{
			$spj_belanja_id = $this->input->post('spj_belanja_id');
			$kategori       = $this->input->post('kategori');
			$hasil          = $this->save_spj_belanja_lampiran();
			if ($hasil)
			{
				Template::set_message($kategori.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
			else
			{
				Template::set_message($kategori.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
		}
		
		$list_jenis_lampiran = array(
			'0' => 'SOFTFILE',
			'1' => 'HARDFILE',
		);
		Template::set('list_jenis_lampiran', $list_jenis_lampiran);
		
		Template::set('spj_belanja_id', $spj_belanja_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Form Tambah Bukti Lampiran');
		Template::render();
	}

	public function pengajuan_kontraktual_lampiran()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_kontraktual');
		$spj_kontraktual_id = base64_decode($this->uri->segment(4));
		$kategori           = base64_decode($this->uri->segment(5));
		
		if ($this->input->post('upload'))
		{
			$spj_kontraktual_id = $this->input->post('spj_kontraktual_id');
			$kategori           = $this->input->post('kategori');
			$hasil              = $this->save_spj_kontraktual_lampiran();
			if ($hasil)
			{
				Template::set_message($kategori.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_kontraktual_review/'.base64_encode($spj_kontraktual_id));
			}
			else
			{
				Template::set_message($kategori.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_kontraktual_review/'.base64_encode($spj_kontraktual_id));
			}
		}
		
		$list_jenis_lampiran = array(
			'0' => 'SOFTFILE',
			'1' => 'HARDFILE',
		);
		Template::set('list_jenis_lampiran', $list_jenis_lampiran);
		
		Template::set('spj_kontraktual_id', $spj_kontraktual_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Form Tambah Bukti Lampiran');
		Template::render();
	}
	
	public function pengajuan_lampiran_spby()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id       = base64_decode($this->uri->segment(4));
		$spj_id 		       = base64_decode($this->uri->segment(5));
		$kategori_spj      = base64_decode($this->uri->segment(6));
		$kategori_lampiran = base64_decode($this->uri->segment(7));
		
		if ($this->input->post('upload'))
		{
			$internal_id         = $this->input->post('internal_id');
			$spj_id              = $this->input->post('spj_id');
			$kategori_spj        = $this->input->post('kategori_spj');
			$kategori_lampiran   = $this->input->post('kategori_lampiran');
			
			if ($kategori_spj == 2)
			{
				$url_function = 'pengajuan_narsum_review';
			}
			else
			{
				$url_function = 'pengajuan_review';
			}
			
			$hasil = $this->save_spj_lampiran();
			if ($hasil)
			{
				Template::set_message($kategori_lampiran.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/'.$url_function.'/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message($kategori_lampiran.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/'.$url_function.'/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('kategori_spj', $kategori_spj);
		Template::set('kategori_lampiran', $kategori_lampiran);
		Template::set('toolbar_title', 'Form Upload Bukti SPBy');
		Template::render();
	}

	public function pengajuan_lampiran_keuangan()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id       = base64_decode($this->uri->segment(4));
		$spj_id 		   = base64_decode($this->uri->segment(5));
		$kategori_spj      = base64_decode($this->uri->segment(6));
		$kategori_lampiran = base64_decode($this->uri->segment(7));
		
		if ($this->input->post('upload'))
		{
			$internal_id         = $this->input->post('internal_id');
			$spj_id              = $this->input->post('spj_id');
			$kategori_spj        = $this->input->post('kategori_spj');
			$kategori_lampiran   = $this->input->post('kategori_lampiran');
			
			if ($kategori_spj == 2) {
				$url_function = 'pengajuan_narsum_review';
			} else {
				$url_function = 'pengajuan_review';
			}
			
			$hasil = $this->save_spj_lampiran();
			if ($hasil) {
				Template::set_message($kategori_lampiran.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/'.$url_function.'/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			} else {
				Template::set_message($kategori_lampiran.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/'.$url_function.'/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('kategori_spj', $kategori_spj);
		Template::set('kategori_lampiran', $kategori_lampiran);
		Template::set('toolbar_title', 'Form Upload Bukti '.ucwords(strtolower($kategori_lampiran)));
		Template::render();
	}

	public function pengajuan_panjer_lampiran_keuangan()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id 	   		 = base64_decode($this->uri->segment(4));
		$spj_panjer_pelaksana_id = base64_decode($this->uri->segment(5));
		$kategori_lampiran 		 = base64_decode($this->uri->segment(6));
		
		if ($this->input->post('upload'))
		{
			$spj_panjer_id     = $this->input->post('spj_panjer_id');
			$kategori_lampiran = $this->input->post('kategori_lampiran');
			$hasil 			   = $this->save_spj_panjer_lampiran();
			if ($hasil) {
				Template::set_message($kategori_lampiran.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			} else {
				Template::set_message($kategori_lampiran.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}
		
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::set('spj_panjer_pelaksana_id', $spj_panjer_pelaksana_id);
		Template::set('kategori_lampiran', $kategori_lampiran);
		Template::set('toolbar_title', 'Form Upload Bukti '.ucwords(strtolower($kategori_lampiran)));
		Template::render();
	}
	
	public function pengajuan_nonperjadin_lampiran_spby()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		$kategori   = base64_decode($this->uri->segment(5));
		
		if ($this->input->post('upload'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$kategori    = $this->input->post('kategori');
			$hasil       = $this->save_spj_nonperjadin_lampiran();
			if ($hasil)
			{
				Template::set_message($kategori.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message($kategori.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Form Upload Bukti SPBy');
		Template::render();
	}

	public function pengajuan_nonperjadin_lampiran_keuangan()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		$kategori   = base64_decode($this->uri->segment(5));
		
		if ($this->input->post('upload'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$kategori    = $this->input->post('kategori');
			$hasil       = $this->save_spj_nonperjadin_lampiran();
			if ($hasil)
			{
				Template::set_message($kategori.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message($kategori.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Form Upload Bukti '.ucwords(strtolower($kategori)));
		Template::render();
	}

	public function pengajuan_belanja_lampiran_keuangan()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id = base64_decode($this->uri->segment(4));
		$kategori       = base64_decode($this->uri->segment(5));
		
		if ($this->input->post('upload'))
		{
			$spj_belanja_id = $this->input->post('spj_belanja_id');
			$kategori       = $this->input->post('kategori');
			$hasil          = $this->save_spj_belanja_lampiran();
			if ($hasil)
			{
				Template::set_message($kategori.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
			else
			{
				Template::set_message($kategori.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
			}
		}
		
		Template::set('spj_belanja_id', $spj_belanja_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Form Upload Bukti '.ucwords(strtolower($kategori)));
		Template::render();
	}

	public function pengajuan_sk_lampiran_keuangan()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_sk');
		$sk_master_id = base64_decode($this->uri->segment(4));
		$spj_sk_id    = base64_decode($this->uri->segment(5));
		$kategori     = base64_decode($this->uri->segment(6));
		
		if ($this->input->post('upload'))
		{
			$spj_sk_id  = $this->input->post('spj_sk_id');
			$kategori   = $this->input->post('kategori');
			$hasil      = $this->save_spj_sk_lampiran();
			if ($hasil)
			{
				Template::set_message($kategori.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message($kategori.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}
		
		Template::set('sk_master_id', $sk_master_id);
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Form Upload Bukti '.ucwords(strtolower($kategori)));
		Template::render();
	}
	
	public function pengajuan_review()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));
		$spj_id      = base64_decode($this->uri->segment(5));
	
		$this->db->select("a.*, b.kode_kegiatan, b.uraian_kegiatan, b.kode_output as kode_kro, b.uraian_output as uraian_kro, b.kode_suboutput as kode_ro, b.uraian_suboutput as uraian_ro, b.kode_komponen, b.uraian_komponen, b.kode_subkomponen, b.uraian_subkomponen", false);
		$this->db->from("z_spj a");
		$this->db->join("z_anggaran_uraian b","a.tahun_anggaran = b.tahun AND a.kode_kegiatan = b.kode_kegiatan AND a.kode_kro = b.kode_output AND a.kode_ro = b.kode_suboutput AND a.kode_komponen = b.kode_komponen AND a.kode_subkomponen = b.kode_subkomponen","LEFT");
		$this->db->where("a.kategori", 1);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		if (!$header) {
			Template::set_message('Pengajuan SPJ tidak tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
		}
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.kode_kegiatan as kode_kegiatan_plan, d.kode_output, d.kode_rincian_output, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.file_pendukung, j.kode_kegiatan, j.uraian_kegiatan, j.kode_output as kode_kro, j.uraian_output as uraian_kro, j.kode_suboutput as kode_ro, j.uraian_suboutput as uraian_ro, j.kode_komponen, j.uraian_komponen, j.kode_subkomponen, j.uraian_subkomponen", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_anggaran_uraian j","a.tahun = j.tahun AND a.kode_kegiatan = j.kode_kegiatan AND a.kode_kro = j.kode_output AND a.kode_ro = j.kode_suboutput AND a.kode_komponen = j.kode_komponen AND a.kode_subkomponen = j.kode_subkomponen","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		if ($detail->start_date == $detail->end_date)
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail->end_date)), true);
		}
		
		$tgl1 = new DateTime($detail->start_date);
		$tgl2 = new DateTime($detail->end_date);
		$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
		Template::set('jumlah_hari', $jumlah_hari);
		
		$result_tanggal = $this->getDatesFromRange3($detail->start_date, $detail->end_date);
		Template::set('result_tanggal', $result_tanggal);
		
		$detail_pelaksana          = $this->spj_model->get_detail_pelaksana($spj_id, 'ALL');
		$detail_pelaksana_waiting  = $this->spj_model->get_detail_pelaksana_waiting($internal_id);
		$detail_pelaksana_waiting2 = $this->spj_model->get_detail_pelaksana_waiting2($internal_id);
		$detail_pelaksana_waiting3 = $this->spj_model->get_detail_pelaksana_waiting3($internal_id);
		$detail_pelaksana_non      = $this->spj_model->get_detail_pelaksana_non($internal_id);
		$detail_pelaksana_ttd      = $this->spj_model->get_detail_pelaksana_ttd($spj_id);
		Template::set('detail_pelaksana', $detail_pelaksana);
		Template::set('detail_pelaksana_waiting', $detail_pelaksana_waiting);
		Template::set('detail_pelaksana_waiting2', $detail_pelaksana_waiting2);
		Template::set('detail_pelaksana_waiting3', $detail_pelaksana_waiting3);
		Template::set('detail_pelaksana_non', $detail_pelaksana_non);
		Template::set('detail_pelaksana_ttd', $detail_pelaksana_ttd);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("verifikasi", 0);
		$cek_user_verifikasi = $this->db->get()->result();
		Template::set('cek_user_verifikasi', $cek_user_verifikasi);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("verifikasi2", 0);
		$cek_user_verifikasi2 = $this->db->get()->result();
		Template::set('cek_user_verifikasi2', $cek_user_verifikasi2);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("bayar", 0);
		$cek_user_bayar = $this->db->get()->result();
		Template::set('cek_user_bayar', $cek_user_bayar);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lokasi");
		$this->db->where("deleted", 0);
		$this->db->where("latitude !=", 0);
		$this->db->where("longitude !=", 0);
		$this->db->where("internal_id", $internal_id);
		$detail_lokasi = $this->db->get()->result();
		Template::set('detail_lokasi', $detail_lokasi);

		$lokasi = $this->audit_internal_surat_tugas_model->get_surat_tugas_lokasi($internal_id);
		Template::set('lokasi', $lokasi);
		
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$histori = $this->db->get()->result();
		Template::set('histori', $histori);
		
		$detail_draft_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('detail_draft_laporan', $detail_draft_laporan);
		
		$detail_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
		Template::set('detail_laporan', $detail_laporan);
		
		$detail_pendukung = $this->spj_model->get_lampiran_penugasan($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('detail_pendukung', $detail_pendukung);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "PEMBAYARAN SPJ");
		$this->db->where("deleted", 0);
		$lampiran_pembayaran = $this->db->get()->result();
		Template::set('lampiran_pembayaran', $lampiran_pembayaran);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "KUITANSI SPJ");
		$this->db->where("deleted", 0);
		$lampiran_kuitansi = $this->db->get()->result();
		Template::set('lampiran_kuitansi', $lampiran_kuitansi);

		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "BUKTI PAJAK");
		$this->db->where("deleted", 0);
		$lampiran_pajak = $this->db->get()->result();
		Template::set('lampiran_pajak', $lampiran_pajak);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "BUKTI SPBY");
		$this->db->where("deleted", 0);
		$lampiran_spby = $this->db->get()->result();
		Template::set('lampiran_spby', $lampiran_spby);
		
		if ($this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
		{
			$akses_ppk = true;
		}
		else
		{
			if ($this->auth->user_id() == 156) {
				if ($detail->kode_kegiatan_plan == '4491' && $detail->kode_output == 'EBA' && $detail->kode_rincian_output == '994') {
					$akses_ppk = true;
				} else {
					$akses_ppk = false;
				}
			} else {
				$akses_ppk = false;
			}
		}
		Template::set('akses_ppk', $akses_ppk);
		
		if ($this->auth->role_id() == 15)
		{
			$akses_bendahara = true;
		}
		else
		{
			$akses_bendahara = false;
		}
		Template::set('akses_bendahara', $akses_bendahara);
		
		if ($detail_laporan)
		{
			$status_laporan       = '<i class="fa fa-check-circle"></i> Tersedia';
			$status_laporan_color = '#28a745';
		}
		else
		{
			if ($detail_draft_laporan)
			{
				$status_laporan       = '<i class="fa fa-info-circle"></i> Draft Tersedia';
				$status_laporan_color = '#ffc107';
			}
			else
			{
				$status_laporan       = '<i class="fa fa-warning"></i> Tidak Tersedia';
				$status_laporan_color = '#dc3545';
			}
		}
		Template::set('status_laporan', $status_laporan);
		Template::set('status_laporan_color', $status_laporan_color);
		
		if ($header->status == 1)
		{
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		}
		else if ($header->status == 2)
		{
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->user_id() == 156)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		}
		else if ($header->status == 3)
		{
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		}
		else if ($header->status == 4)
		{
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
			$readonly     = '';
			$disabled     = '';
			$lock         = false;
		}
		else if ($header->status == 5)
		{
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		}
		else if ($header->status == 6)
		{
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		}
		else if ($header->status == 7)
		{
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->user_id() == 156)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		}
		else
		{
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
			$readonly     = '';
			$disabled     = '';
			$lock         = false;
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);
		Template::set('readonly', $readonly);
		Template::set('disabled', $disabled);
		Template::set('lock', $lock);
		
		$verifikasi_all     = COUNT($this->spj_model->cek_verifikasi($spj_id, 'ALL', 'ALL'));
		$verifikasi_pending = COUNT($this->spj_model->cek_verifikasi($spj_id, 'ALL', '0'));
		$verifikasi_done    = COUNT($this->spj_model->cek_verifikasi($spj_id, 'ALL', '1'));
		
		$verifikasi2_all     = COUNT($this->spj_model->cek_verifikasi2($spj_id, 'ALL', 'ALL'));
		$verifikasi2_pending = COUNT($this->spj_model->cek_verifikasi2($spj_id, 'ALL', '0'));
		$verifikasi2_done    = COUNT($this->spj_model->cek_verifikasi2($spj_id, 'ALL', '1'));
		
		if (($verifikasi_pending + $verifikasi2_pending) > 0)
		{
			if (($verifikasi_all + $verifikasi2_all) == ($verifikasi_pending + $verifikasi2_pending))
			{
				$status_verifikasi = '<span class="fcred fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-warning"></i> Belum Verifikasi</span>';
			}
			else
			{
				$status_verifikasi = '<span class="fcorange fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-info-circle"></i> Sudah Verifikasi Sebagian</span>';
			}
		}
		else
		{
			$status_verifikasi = '<span class="fcgreen fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-check-circle"></i> Sudah Verifikasi</span>';
			$verifikasi_spj    = true;
		}
		Template::set('status_verifikasi', $status_verifikasi);
		Template::set('verifikasi_spj', $verifikasi_spj);
		
		if ($this->input->post('kirim'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 1;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah berhasil dikirim & diajukan kepada Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diajukan & dikirim kepada PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Diajukan & dikirim kepada PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}

		if ($this->input->post('hapus_pengajuan'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 1;
			$hasil       = $this->delete_spj();
			if ($hasil)
			{
				Template::set_message('Pengajuan SPJ Telah Berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
			}
			else
			{
				Template::set_message('Pengajuan SPJ Gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('terima'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 2;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah diterima oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Sedang Proses Verifikasi oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diterima', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal diterima', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('verifikasi'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$hasil       = $this->save_verifikasi();
			if ($hasil)
			{
				Template::set_message('Verifikasi SPJ Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Verifikasi SPJ Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('kirim_verifikasi'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 3;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_verifikasi();
				
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah diverifikasi oleh PPK dan diajukan ke bendahara untuk proses pembayaran'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diajukan ke bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Diajukan ke bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('proses_pembayaran'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 5;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah diterima & dalam proses pembayaran oleh bendahara'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diproses oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Diproses oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('pembayaran'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 6;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_verifikasi();
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah selesai dan di bayar oleh bendahara'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diselesaikan oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal diselesaikan oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('simpan_pembayaran'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$hasil       = $this->save_verifikasi();
			if ($hasil)
			{
				Template::set_message('SPJ Telah Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}

		if ($this->input->post('buka_pembayaran'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$catatan     = $this->input->post('catatan');
			$status      = 5;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Proses pembayaran telah dibuka kembali'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil Dibuka Kembali oleh Bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Dibuka Kembali oleh Bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('tolak'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$catatan     = $this->input->post('catatan');
			$status      = 4;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah ditolak dan dikembalikan oleh PPK'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Telah Berhasil Ditolak dan Dikembalikan oleh PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Ditolak dan Dikembalikan oleh PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('tolak_bendahara'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$catatan     = $this->input->post('catatan');
			$status      = 7;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah ditolak dan dikembalikan oleh Bendahara'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Telah Berhasil Ditolak dan Dikembalikan oleh Bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Ditolak dan Dikembalikan oleh Bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$list_akun['0'] = 'Pilih Akun';
		$query_akun = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE deleted = 0 ORDER BY akun")->result();
		foreach ($query_akun as $row) { $list_akun[$row->akun] = $row->akun.' - '.$row->nama; }
		Template::set('list_akun', $list_akun);
		
		// KODE ANGGARAN
		$this->db->select("*", false);
		$this->db->from("z_spj_realisasi");
		$this->db->where("kategori", "PERJADIN");
		$this->db->where("spj_id", $spj_id);
		$this->db->where("deleted", 0);
		$spj_realisasi = $this->db->get()->result();
		Template::set('spj_realisasi', $spj_realisasi);
		
		$this->db->select("kode_sts_history", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("tahun", $header->tahun_anggaran);
		if ($spj_realisasi) {
			$this->db->where("kode_sts_history", $spj_realisasi[0]->kode_sts_history);
		}
		$this->db->order_by("id_api", "DESC");
		$status_history = $this->db->get()->row();
		Template::set('status_history', $status_history);
		
		$list_kegiatan[''] = 'Pilih Kegiatan';
		$query_kegiatan = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan")->result();
		foreach ($query_kegiatan as $row) { $list_kegiatan[$row->kode_kegiatan] = $row->kode_kegiatan.' - '.$row->uraian_kegiatan; }
		Template::set('list_kegiatan', $list_kegiatan);
		
		$list_output[''] = 'Pilih KRO';
		$query_output = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output")->result();
		foreach ($query_output as $row) { $list_output[$row->kode_kegiatan.'.'.$row->kode_output] = $row->kode_kegiatan.'.'.$row->kode_output.' - '.$row->uraian_output; }
		Template::set('list_output', $list_output);
		
		$list_suboutput[''] = 'Pilih RO';
		$query_suboutput = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput")->result();
		foreach ($query_suboutput as $row) { $list_suboutput[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.' - '.$row->uraian_suboutput; }
		Template::set('list_suboutput', $list_suboutput);
		
		$list_komponen[''] = 'Pilih Komponen';
		$query_komponen = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen")->result();
		foreach ($query_komponen as $row) { $list_komponen[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.' - '.$row->uraian_komponen; }
		Template::set('list_komponen', $list_komponen);
		
		$list_subkomponen[''] = 'Pilih Sub Komponen';
		$query_subkomponen = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen")->result();
		foreach ($query_subkomponen as $row) { $list_subkomponen[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen.' - '.$row->uraian_subkomponen; }
		Template::set('list_subkomponen', $list_subkomponen);
		
		$list_akuns[''] = 'Pilih Akun';
		$query_akuns = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen, kode_akun")->result();
		foreach ($query_akuns as $row) { $list_akuns[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen.'.'.$row->kode_akun] = $row->kode_akun.' - '.$row->uraian_akun; }
		Template::set('list_akuns', $list_akuns);
		
		$list_item[''] = 'Pilih Detail';
		$query_item = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen, kode_akun, kode_item")->result();
		foreach ($query_item as $row) { $list_item[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen.'.'.$row->kode_akun.'.'.$row->kode_item] = $row->kode_item.' - '.$row->uraian_item; }
		Template::set('list_item', $list_item);

		// EBMN
		$this->db->select("a.*, b.nama as verifikator, c.nama as memvalidasi_nama, d.nama as menyetujui_nama, e.nama as pejabat_nama", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_manajemen_auditor b","a.verifikasi_by = b.users_id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.tanggal_peminjaman","ASC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$this->db->group_by("a.nomor");
		$bmn = $this->db->get()->result();
		Template::set('bmn', $bmn);
		
		Template::set('today', date('Y-m-d'));
		Template::set('time', date('G'));
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('tanggal_pelaksanaan', $tanggal_pelaksanaan);
		Template::set('toolbar_title', 'Ringkasan Pengajuan SPJ');
		Template::set_view('transaksi/pengajuan_perjadin_review');
		Template::render('wide_simwas');
	}
	
	public function pengajuan_perjadin_review()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));
		$spj_id      = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.file_pendukung", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		if ($detail->start_date == $detail->end_date)
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail->end_date)), true);
		}
		
		$tgl1 = new DateTime($detail->start_date);
		$tgl2 = new DateTime($detail->end_date);
		$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
		Template::set('jumlah_hari', $jumlah_hari);
		
		$result_tanggal = $this->getDatesFromRange3($detail->start_date, $detail->end_date);
		Template::set('result_tanggal', $result_tanggal);
		
		$detail_pelaksana          = $this->spj_model->get_detail_pelaksana($spj_id, 'ALL');
		$detail_pelaksana_waiting  = $this->spj_model->get_detail_pelaksana_waiting($internal_id);
		$detail_pelaksana_waiting2 = $this->spj_model->get_detail_pelaksana_waiting2($internal_id);
		$detail_pelaksana_waiting3 = $this->spj_model->get_detail_pelaksana_waiting3($internal_id);
		$detail_pelaksana_non      = $this->spj_model->get_detail_pelaksana_non($internal_id);
		$detail_pelaksana_ttd      = $this->spj_model->get_detail_pelaksana_ttd($spj_id);
		Template::set('detail_pelaksana', $detail_pelaksana);
		Template::set('detail_pelaksana_waiting', $detail_pelaksana_waiting);
		Template::set('detail_pelaksana_waiting2', $detail_pelaksana_waiting2);
		Template::set('detail_pelaksana_waiting3', $detail_pelaksana_waiting3);
		Template::set('detail_pelaksana_non', $detail_pelaksana_non);
		Template::set('detail_pelaksana_ttd', $detail_pelaksana_ttd);
	
		$cek_user_verifikasi = $this->spj_model->cek_verifikasi($spj_id, 'ALL', '0');
		Template::set('cek_user_verifikasi', $cek_user_verifikasi);
		
		$cek_user_verifikasi2 = $this->spj_model->cek_verifikasi2($spj_id, 'ALL', '0');
		Template::set('cek_user_verifikasi2', $cek_user_verifikasi2);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("bayar", 0);
		$cek_user_bayar = $this->db->get()->result();
		Template::set('cek_user_bayar', $cek_user_bayar);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lokasi");
		$this->db->where("deleted", 0);
		$this->db->where("latitude !=", 0);
		$this->db->where("longitude !=", 0);
		$this->db->where("internal_id", $internal_id);
		$detail_lokasi = $this->db->get()->result();
		Template::set('detail_lokasi', $detail_lokasi);
		
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$histori = $this->db->get()->result();
		Template::set('histori', $histori);
		
		$detail_draft_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('detail_draft_laporan', $detail_draft_laporan);
		
		$detail_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
		Template::set('detail_laporan', $detail_laporan);
		
		$detail_pendukung = $this->spj_model->get_lampiran_penugasan($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('detail_pendukung', $detail_pendukung);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "PEMBAYARAN SPJ");
		$this->db->where("deleted", 0);
		$lampiran_pembayaran = $this->db->get()->result();
		Template::set('lampiran_pembayaran', $lampiran_pembayaran);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "KUITANSI SPJ");
		$this->db->where("deleted", 0);
		$lampiran_kuitansi = $this->db->get()->result();
		Template::set('lampiran_kuitansi', $lampiran_kuitansi);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "BUKTI SPBY");
		$this->db->where("deleted", 0);
		$lampiran_spby = $this->db->get()->result();
		Template::set('lampiran_spby', $lampiran_spby);
		
		if ($this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
		{
			$akses_ppk = true;
		}
		else
		{
			$akses_ppk = false;
		}
		Template::set('akses_ppk', $akses_ppk);
		
		if ($this->auth->role_id() == 15)
		{
			$akses_bendahara = true;
		}
		else
		{
			$akses_bendahara = false;
		}
		Template::set('akses_bendahara', $akses_bendahara);
		
		if ($detail_laporan)
		{
			$status_laporan       = '<i class="fa fa-check-circle"></i> Tersedia';
			$status_laporan_color = '#28a745';
		}
		else
		{
			if ($detail_draft_laporan)
			{
				$status_laporan       = '<i class="fa fa-info-circle"></i> Draft Tersedia';
				$status_laporan_color = '#ffc107';
			}
			else
			{
				$status_laporan       = '<i class="fa fa-warning"></i> Tidak Tersedia';
				$status_laporan_color = '#dc3545';
			}
		}
		Template::set('status_laporan', $status_laporan);
		Template::set('status_laporan_color', $status_laporan_color);
		
		if ($header->status == 1)
		{
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		}
		else if ($header->status == 2)
		{
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		}
		else if ($header->status == 3)
		{
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		}
		else if ($header->status == 4)
		{
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
			$readonly     = '';
			$disabled     = '';
			$lock         = false;
		}
		else if ($header->status == 5)
		{
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		}
		else if ($header->status == 6)
		{
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		}
		else if ($header->status == 7)
		{
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		}
		else
		{
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
			$readonly     = '';
			$disabled     = '';
			$lock         = false;
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);
		Template::set('readonly', $readonly);
		Template::set('disabled', $disabled);
		Template::set('lock', $lock);
		
		$verifikasi_all     = COUNT($this->spj_model->cek_verifikasi($spj_id, 'ALL', 'ALL'));
		$verifikasi_pending = COUNT($this->spj_model->cek_verifikasi($spj_id, 'ALL', '0'));
		$verifikasi_done    = COUNT($this->spj_model->cek_verifikasi($spj_id, 'ALL', '1'));
		
		$verifikasi2_all     = COUNT($this->spj_model->cek_verifikasi2($spj_id, 'ALL', 'ALL'));
		$verifikasi2_pending = COUNT($this->spj_model->cek_verifikasi2($spj_id, 'ALL', '0'));
		$verifikasi2_done    = COUNT($this->spj_model->cek_verifikasi2($spj_id, 'ALL', '1'));
		
		if (($verifikasi_pending + $verifikasi2_pending) > 0)
		{
			if (($verifikasi_all + $verifikasi2_all) == ($verifikasi_pending + $verifikasi2_pending))
			{
				$status_verifikasi = '<span class="fcred fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-warning"></i> Belum Verifikasi</span>';
			}
			else
			{
				$status_verifikasi = '<span class="fcorange fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-info-circle"></i> Sudah Verifikasi Sebagian</span>';
			}
		}
		else
		{
			$status_verifikasi = '<span class="fcgreen fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-check-circle"></i> Sudah Verifikasi</span>';
		}
		Template::set('status_verifikasi', $status_verifikasi);
		
		if ($this->input->post('kirim'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 1;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah berhasil dikirim & diajukan kepada Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diajukan & dikirim kepada PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Diajukan & dikirim kepada PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('terima'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 2;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah diterima oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Sedang Proses Verifikasi oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diterima', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal diterima', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('verifikasi'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$hasil       = $this->save_verifikasi();
			if ($hasil)
			{
				Template::set_message('Verifikasi SPJ Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Verifikasi SPJ Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('kirim_verifikasi'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 3;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_verifikasi();
				
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah diverifikasi oleh PPK dan diajukan ke bendahara untuk proses pembayaran'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diajukan ke bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Diajukan ke bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('proses_pembayaran'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 5;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah diterima & dalam proses pembayaran oleh bendahara'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diproses oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Diproses oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('pembayaran'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 6;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_verifikasi();
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah selesai dan di bayar oleh bendahara'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diselesaikan oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal diselesaikan oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('simpan_pembayaran'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$hasil       = $this->save_verifikasi();
			if ($hasil)
			{
				Template::set_message('SPJ Telah Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('tolak'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$catatan     = $this->input->post('catatan');
			$status      = 4;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah ditolak dan dikembalikan oleh PPK'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Telah Berhasil Ditolak dan Dikembalikan oleh PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Ditolak dan Dikembalikan oleh PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('tolak_bendahara'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$catatan     = $this->input->post('catatan');
			$status      = 7;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah ditolak dan dikembalikan oleh Bendahara'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Telah Berhasil Ditolak dan Dikembalikan oleh Bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Ditolak dan Dikembalikan oleh Bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$list_akun['0'] = 'Pilih Akun';
		$query_akun = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE deleted = 0 ORDER BY akun")->result();
		foreach ($query_akun as $row) { $list_akun[$row->akun] = $row->akun.' - '.$row->nama; }
		Template::set('list_akun', $list_akun);
		
		Template::set('today', date('Y-m-d'));
		Template::set('time', date('G'));
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('tanggal_pelaksanaan', $tanggal_pelaksanaan);
		Template::set('toolbar_title', 'Ringkasan Pengajuan SPJ');
		Template::render('wide_simwas');
	}
	
	public function pengajuan_perjadin_detail()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		if ($this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15)
		{
			$akses_ppk = true;
		}
		else
		{
			$akses_ppk = false;
		}
		Template::set('akses_ppk', $akses_ppk);
		
		if ($this->auth->role_id() == 15 || $this->auth->role_id() == 1)
		{
			$akses_bendahara = true;
		}
		else
		{
			$akses_bendahara = false;
		}
		Template::set('akses_bendahara', $akses_bendahara);
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.file_pendukung", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		// Detail Pelaksana
		$detail_pelaksana = $this->spj_model->get_detail_pelaksana_row($spj_id, $spj_pelaksana_id);
		Template::set('detail_pelaksana', $detail_pelaksana);
		
		// Rincian SPJ
		$daftar_transportasi = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 1);
		$daftar_harian       = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 2);
		$daftar_penginapan   = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 3);
		$daftar_representasi = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 4);
		$daftar_uangmuka     = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 5);
		Template::set('daftar_transportasi', $daftar_transportasi);
		Template::set('daftar_harian', $daftar_harian);
		Template::set('daftar_penginapan', $daftar_penginapan);
		Template::set('daftar_representasi', $daftar_representasi);
		Template::set('daftar_uangmuka', $daftar_uangmuka);
		
		// Cek Bayar Rinci
		$cek_transportasi_bayar = $this->spj_model->cek_biaya_sbm_kategori($internal_id, $spj_id, $spj_pelaksana_id, 1);
		$cek_harian_bayar       = $this->spj_model->cek_biaya_sbm_kategori($internal_id, $spj_id, $spj_pelaksana_id, 2);
		$cek_penginapan_bayar   = $this->spj_model->cek_biaya_sbm_kategori($internal_id, $spj_id, $spj_pelaksana_id, 3);
		$cek_representasi_bayar = $this->spj_model->cek_biaya_sbm_kategori($internal_id, $spj_id, $spj_pelaksana_id, 4);
		Template::set('cek_transportasi_bayar', $cek_transportasi_bayar);
		Template::set('cek_harian_bayar', $cek_harian_bayar);
		Template::set('cek_penginapan_bayar', $cek_penginapan_bayar);
		Template::set('cek_representasi_bayar', $cek_representasi_bayar);
		
		// Cek Visum
		$lampiran_visum		  = $this->spj_model->get_bukti_visum_pelaksana($internal_id, $spj_id, $spj_pelaksana_id);
		// Cek Lampian Lain-lain
		$lampiran_all 	      = $this->spj_model->get_bukti_spj_pelaksana_detail_all($internal_id, $spj_id, $spj_pelaksana_id);
		// Cek Lampiran
		$lampiran_pelaksana   = $this->spj_model->get_bukti_spj_pelaksana_all($internal_id, $spj_id, $spj_pelaksana_id);
		// Cek Bukti Fisik
		$lampiran_bukti_fisik = $this->spj_model->get_bukti_fisik($spj_id, $spj_pelaksana_id, 'ALL', 'ALL');
		Template::set('lampiran_visum', $lampiran_visum);
		Template::set('lampiran_all', $lampiran_all);
		Template::set('lampiran_pelaksana', $lampiran_pelaksana);
		Template::set('lampiran_bukti_fisik', $lampiran_bukti_fisik);
		
		if ($detail_pelaksana->start_date == $detail_pelaksana->end_date) {
			$tanggal_pelaksanaan_tugas = $this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->start_date)), true);
		} else {
			$tanggal_pelaksanaan_tugas = $this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->end_date)), true);
		}
		Template::set('tanggal_pelaksanaan_tugas', $tanggal_pelaksanaan_tugas);
		
		Template::set('today', date('Y-m-d'));
		Template::set('time', date('G'));
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('spj_pelaksana_id', $spj_pelaksana_id);
		Template::set_view('transaksi/widget/pengajuan_perjadin_detail');
		Template::render();
	}

	public function pengajuan_perjadin_share_wa()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = $this->input->post('internal_id');
		$spj_id      = $this->input->post('spj_id');

		$detail_pelaksana = $this->spj_model->get_detail_pelaksana($spj_id, 'ALL');
		Template::set('detail_pelaksana', $detail_pelaksana);

		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('toolbar_title', 'Share Reminder Tanda Tangan Via WhatsApp');
		Template::render();
	}

	public function pengajuan_sk_share_wa()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$sk_master_id = $this->input->post('sk_master_id');
		$spj_sk_id    = $this->input->post('spj_sk_id');

		$header           = $this->spj_sk_model->get_header($spj_sk_id);
		$master           = $this->spj_sk_master_model->get_header_detail($sk_master_id);
		$pelaksana        = $this->spj_sk_master_model->get_pelaksana_list($sk_master_id);
		$detail_pelaksana = $this->spj_sk_detail_model->get_detail($spj_sk_id, 'ALL', 'ALL', 'ALL');
		Template::set('header', $header);
		Template::set('master', $master);
		Template::set('pelaksana', $pelaksana);
		Template::set('detail_pelaksana', $detail_pelaksana);

		Template::set('sk_master_id', $sk_master_id);
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('toolbar_title', 'Share Reminder Tanda Tangan Via WhatsApp');
		Template::render();
	}

	public function pengajuan_perjadin_share_wa_save()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id         = $this->input->post('internal_id');
		$spj_id              = $this->input->post('spj_id');
		$spj_pelaksana_id 	 = $this->input->post('spj_pelaksana_id');
		$username 			 = $this->input->post('username');
		$whatsapp 			 = $this->input->post('whatsapp');
		$nama 			 	 = $this->input->post('nama');
		$fcm_token 			 = $this->input->post('fcm_token');
		$share               = $this->input->post('share');
		if (COUNT($spj_pelaksana_id) > 0) {
			$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.file_pendukung, j.kode_kegiatan, j.uraian_kegiatan, j.kode_output as kode_kro, j.uraian_output as uraian_kro, j.kode_suboutput as kode_ro, j.uraian_suboutput as uraian_ro, j.kode_komponen, j.uraian_komponen, j.kode_subkomponen, j.uraian_subkomponen", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
			$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
			$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
			$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
			$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
			$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2","LEFT");
			$this->db->join("z_anggaran_uraian j","a.tahun = j.tahun AND a.kode_kegiatan = j.kode_kegiatan AND a.kode_kro = j.kode_output AND a.kode_ro = j.kode_suboutput AND a.kode_komponen = j.kode_komponen AND a.kode_subkomponen = j.kode_subkomponen","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.id", $internal_id);
			$this->db->group_by("a.id");
			$detail = $this->db->get()->row();

			$lanjut = false;
			for ($i=0; $i < COUNT($spj_pelaksana_id); $i++) {
				if ($share[$i] == 1) {
					$token_fcm = $fcm_token[$i];
					$username    = $username[$i];
					$no_wa         			= $whatsapp[$i];
					$message_template_id    = '';
					$channel_integration_id = '';
					$var1   	   			= $nama[$i];
					if (trim($detail->judul) == '') { $var2 = "UNKNOWN"; } else { $var2 = $detail->judul; }
					$var3          		 = tanggal6($detail->start_date, $detail->end_date);
					$var_header          = null;
					$var_header_url      = null;
					$var_header_filename = null;
					$var_button          = 1;
					$var_button_action   = 'api/espj/spj_pelaksana_ttd/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($spj_pelaksana_id[$i]).'/'.base64_encode($users_id[$i]);

					$message = "*SIMWAS | REMINDER ESPJ*";
					$message .= "\n";
					$message .= "\n";
					$message .= "Yth. *".$var1."*,\n\n";
					$message .= "Berikut kami sampaikan reminder untuk penandatanganan Perjadin terkait kegiatan *".$var2."* yang dilaksanakan pada hari *".$var3."*\n";
					$message .= "\n";
					$message .= "\n";
					$message .= "Dimohon agar segera ditandatangani melalui tombol link dibawah.\n";
					$message .= "\n";
					$message .= "\n";
					$message .= "Terima kasih,\n";
					$message .= "ITJEN XXX";

					if ($no_wa > 0) {
						$lanjut = true;
						$hasil  = Modules::run('crm/whatsapp/create_message', base64_encode('TTD PERJADIN'), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
						$hasil = Modules::run('crm/flutter/create_notification', base64_encode('ESPJ'),base64_encode($username), base64_encode($var1),base64_encode($token_fcm),base64_encode('Reminder Tanda Tangan Perjadin'), base64_encode($message), base64_encode($spj_id), base64_encode('espj_detail'), base64_encode(0), base64_encode(date('Y-m-d')), base64_encode(date('H:i:s')) );
					}
				}
			}

			if ($lanjut) {
				$result['status']      = 'success';
				$result['msg']         = 'Reminder tanda tangan sedang diproses untuk di bagikan melalui WhatsApp...';
			} else {
				$result['status']      = 'error';
				$result['msg']         = 'Reminder tanda tangan gagal dishare, ada kesalahan. Silahkan hubungi administrator';
			}
		} else {
			$result['status']      = 'error';
			$result['msg']         = 'Reminder tanda tangan gagal dishare, ada kesalahan. Pastikan peserta sudah dipilih';
		}

		die(json_encode($result));
	}

	public function pengajuan_sk_share_wa_save()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_sk');
		$sk_master_id     = $this->input->post('sk_master_id');
		$spj_sk_id        = $this->input->post('spj_sk_id');
		$spj_sk_detail_id = $this->input->post('spj_sk_detail_id');
		$users_id 		  = $this->input->post('users_id');
		$whatsapp 		  = $this->input->post('whatsapp');
		$nama 			  = $this->input->post('nama');
		$share            = $this->input->post('share');
		if (COUNT($spj_sk_detail_id) > 0) {
			$header = $this->spj_sk_model->get_header($spj_sk_id);
			$master = $this->spj_sk_master_model->get_header_detail($sk_master_id);

			$lanjut = false;
			for ($i=0; $i < COUNT($spj_sk_detail_id); $i++) {
				if ($share[$i] == 1) {
					$detail_pelaksana       = $this->spj_sk_detail_model->get_detail_row($spj_sk_detail_id[$i]);
					$no_wa         			= $whatsapp[$i];
					$message_template_id    = '';
					$channel_integration_id = '';
					$var1   	   			= $nama[$i];
					if (trim($header->uraian) == '') { $var2 = "UNKNOWN"; } else { $var2 = $header->uraian; }
					if (date('M', strtotime($detail_pelaksana->periode_awal)) == date('M', strtotime($detail_pelaksana->periode_akhir))) {
						$var3 = date('M', strtotime($detail_pelaksana->periode_awal)).' '.$header->tahun_anggaran;
					} else {
						$var3 = date('M', strtotime($detail_pelaksana->periode_awal)).' s.d. '.date('M', strtotime($detail_pelaksana->periode_akhir)).' '.$header->tahun_anggaran;
					}
					$var_header          = null;
					$var_header_url      = null;
					$var_header_filename = null;
					$var_button          = 1;
					$var_button_action   = 'api/espj/spj_pelaksana_sk_ttd/'.base64_encode($sk_master_id).'/'.base64_encode($spj_sk_id).'/'.base64_encode($spj_sk_detail_id[$i]).'/'.base64_encode($users_id[$i]);

					$message = "*SIMWAS | REMINDER ESPJ*";
					$message .= "\n";
					$message .= "\n";
					$message .= "Yth. *".$var1."*,\n\n";
					$message .= "Berikut kami sampaikan reminder untuk penandatanganan Honorarium Tim Pelaksana Kegiatan *".$var2."* periode pembayaran *".$var3."*\n";
					$message .= "\n";
					$message .= "\n";
					$message .= "Dimohon agar segera ditandatangani melalui tombol link dibawah.\n";
					$message .= "\n";
					$message .= "\n";
					$message .= "Terima kasih,\n";
					$message .= "ITJEN XXX";

					if ($no_wa > 0) {
						$lanjut = true;
						$hasil  = Modules::run('crm/whatsapp/create_message', base64_encode('TTD PEMBAYRAN SK'), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
					}
				}
			}

			if ($lanjut) {
				$result['status']      = 'success';
				$result['msg']         = 'Reminder tanda tangan sedang diproses untuk di bagikan melalui WhatsApp...';
			} else {
				$result['status']      = 'error';
				$result['msg']         = 'Reminder tanda tangan gagal dishare, ada kesalahan. Silahkan hubungi administrator';
			}
		} else {
			$result['status']      = 'error';
			$result['msg']         = 'Reminder tanda tangan gagal dishare, ada kesalahan. Pastikan peserta sudah dipilih';
		}

		die(json_encode($result));
	}
	
	public function pengajuan_narsum_review()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));
		$spj_id      = base64_decode($this->uri->segment(5));
		
		// Cek Visum
		$lampiran_visum = $this->spj_model->get_bukti_visum_pelaksana($internal_id, $spj_id, $row->id);
		
		// Cek Lampian Lain-lain
		$lampiran_all = $this->spj_model->get_bukti_spj_pelaksana_detail_all($internal_id, $spj_id, $row->id);
		
		// Cek Lampiran
		$lampiran_pelaksana = $this->spj_model->get_bukti_spj_pelaksana_all($internal_id, $spj_id, $row->id);
		
		$header = $this->spj_model->get_spj($spj_id, 2);
		Template::set('header', $header);
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.kode_kegiatan as kode_kegiatan_plan, d.kode_output, d.kode_rincian_output, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.file_pendukung, j.kode_kegiatan, j.uraian_kegiatan, j.kode_output as kode_kro, j.uraian_output as uraian_kro, j.kode_suboutput as kode_ro, j.uraian_suboutput as uraian_ro, j.kode_komponen, j.uraian_komponen, j.kode_subkomponen, j.uraian_subkomponen", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_anggaran_uraian j","a.tahun = j.tahun AND a.kode_kegiatan = j.kode_kegiatan AND a.kode_kro = j.kode_output AND a.kode_ro = j.kode_suboutput AND a.kode_komponen = j.kode_komponen AND a.kode_subkomponen = j.kode_subkomponen","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		// $detail = $this->spj_model->get_detail_penugasan($internal_id);
		Template::set('detail', $detail);
		
		if ($detail->start_date == $detail->end_date)
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail->end_date)), true);
		}
		
		$tgl1 = new DateTime($detail->start_date);
		$tgl2 = new DateTime($detail->end_date);
		$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
		Template::set('jumlah_hari', $jumlah_hari);
		
		$result_tanggal = $this->getDatesFromRange3($detail->start_date, $detail->end_date);
		Template::set('result_tanggal', $result_tanggal);
		
		$detail_pelaksana          = $this->spj_model->get_detail_pelaksana_narsum($spj_id);
		$detail_pelaksana_waiting  = $this->spj_model->get_detail_pelaksana_narsum_waiting($internal_id);
		$detail_pelaksana_waiting2 = $this->spj_model->get_detail_pelaksana_narsum_waiting2($internal_id);
		$detail_pelaksana_waiting3 = $this->spj_model->get_detail_pelaksana_narsum_waiting3($internal_id);
		$detail_pelaksana_non      = $this->spj_model->get_detail_pelaksana_narsum_non($internal_id);
		$detail_pelaksana_ttd      = $this->spj_model->get_detail_pelaksana_narsum_ttd($spj_id);
		Template::set('detail_pelaksana', $detail_pelaksana);
		Template::set('detail_pelaksana_waiting', $detail_pelaksana_waiting);
		Template::set('detail_pelaksana_waiting2', $detail_pelaksana_waiting2);
		Template::set('detail_pelaksana_waiting3', $detail_pelaksana_waiting3);
		Template::set('detail_pelaksana_non', $detail_pelaksana_non);
		Template::set('detail_pelaksana_ttd', $detail_pelaksana_ttd);
		
		$cek_user_verifikasi = $this->spj_model->cek_verifikasi_narsum($spj_id, 'ALL', '0');
		Template::set('cek_user_verifikasi', $cek_user_verifikasi);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_narsum");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("bayar", 0);
		$cek_user_bayar = $this->db->get()->result();
		Template::set('cek_user_bayar', $cek_user_bayar);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lokasi");
		$this->db->where("deleted", 0);
		$this->db->where("latitude !=", 0);
		$this->db->where("longitude !=", 0);
		$this->db->where("internal_id", $internal_id);
		$detail_lokasi = $this->db->get()->result();
		Template::set('detail_lokasi', $detail_lokasi);
		
		$histori = $this->spj_model->get_spj_histori($internal_id, $spj_id);
		Template::set('histori', $histori);
		
		$detail_draft_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('detail_draft_laporan', $detail_draft_laporan);
		
		$detail_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
		Template::set('detail_laporan', $detail_laporan);
		
		$detail_pendukung = $this->spj_model->get_lampiran_penugasan($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('detail_pendukung', $detail_pendukung);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "PEMBAYARAN SPJ");
		$this->db->where("deleted", 0);
		$lampiran_pembayaran = $this->db->get()->result();
		Template::set('lampiran_pembayaran', $lampiran_pembayaran);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "KUITANSI SPJ");
		$this->db->where("deleted", 0);
		$lampiran_kuitansi = $this->db->get()->result();
		Template::set('lampiran_kuitansi', $lampiran_kuitansi);

		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "BUKTI PAJAK");
		$this->db->where("deleted", 0);
		$lampiran_pajak = $this->db->get()->result();
		Template::set('lampiran_pajak', $lampiran_pajak);

		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("kategori", "BUKTI SPBY");
		$this->db->where("deleted", 0);
		$lampiran_spby = $this->db->get()->result();
		Template::set('lampiran_spby', $lampiran_spby);
		
		if ($this->auth->user_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			$akses_ppk = true;
		}
		else
		{
			if ($this->auth->user_id() == 156) {
				if ($detail->kode_kegiatan_plan == '4491' && $detail->kode_output == 'EBA' && $detail->kode_rincian_output == '994') {
					$akses_ppk = true;
				} else {
					$akses_ppk = false;
				}
			} else {
				$akses_ppk = false;
			}
		}
		Template::set('akses_ppk', $akses_ppk);
		
		if ($this->auth->role_id() == 15)
		{
			$akses_bendahara = true;
		}
		else
		{
			$akses_bendahara = false;
		}
		Template::set('akses_bendahara', $akses_bendahara);
		
		if ($detail_laporan)
		{
			$status_laporan       = '<i class="fa fa-check-circle"></i> Tersedia';
			$status_laporan_color = '#28a745';
		}
		else
		{
			if ($detail_draft_laporan)
			{
				$status_laporan       = '<i class="fa fa-info-circle"></i> Draft Tersedia';
				$status_laporan_color = '#ffc107';
			}
			else
			{
				$status_laporan       = '<i class="fa fa-warning"></i> Tidak Tersedia';
				$status_laporan_color = '#dc3545';
			}
		}
		Template::set('status_laporan', $status_laporan);
		Template::set('status_laporan_color', $status_laporan_color);
		
		if ($header->status == 1)
		{
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		}
		else if ($header->status == 2)
		{
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		}
		else if ($header->status == 3)
		{
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		}
		else if ($header->status == 4)
		{
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
			$readonly     = '';
			$disabled     = '';
			$lock         = false;
		}
		else if ($header->status == 5)
		{
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		}
		else if ($header->status == 6)
		{
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		}
		else if ($header->status == 7)
		{
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		}
		else
		{
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
			$readonly     = '';
			$disabled     = '';
			$lock         = false;
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);
		Template::set('readonly', $readonly);
		Template::set('disabled', $disabled);
		Template::set('lock', $lock);
		
		$verifikasi_all     = COUNT($this->spj_model->cek_verifikasi_narsum($spj_id, 'ALL', 'ALL'));
		$verifikasi_pending = COUNT($this->spj_model->cek_verifikasi_narsum($spj_id, 'ALL', '0'));
		$verifikasi_done    = COUNT($this->spj_model->cek_verifikasi_narsum($spj_id, 'ALL', '1'));
		if ($verifikasi_pending > 0)
		{
			if ($verifikasi_all == $verifikasi_pending)
			{
				$status_verifikasi = '<span class="fcred fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-warning"></i> Belum Verifikasi</span>';
			}
			else
			{
				$status_verifikasi = '<span class="fcorange fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-info-circle"></i> Sudah Verifikasi Sebagian</span>';
			}
		}
		else
		{
			$status_verifikasi = '<span class="fcgreen fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-check-circle"></i> Sudah Verifikasi</span>';
		}
		Template::set('status_verifikasi', $status_verifikasi);
		
		if ($this->input->post('kirim'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 1;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah berhasil dikirim & diajukan kepada Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diajukan & dikirim kepada PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Diajukan & dikirim kepada PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('terima'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 2;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah diterima oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Sedang Proses Verifikasi oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diterima', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal diterima', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('verifikasi'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$hasil       = $this->save_verifikasi();
			if ($hasil)
			{
				Template::set_message('Verifikasi SPJ Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Verifikasi SPJ Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('kirim_verifikasi'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 3;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_verifikasi();
				
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah diverifikasi oleh PPK dan diajukan ke bendahara untuk proses pembayaran'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diajukan ke bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Diajukan ke bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('proses_pembayaran'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 5;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah diterima & dalam proses pembayaran oleh bendahara'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diproses oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Diproses oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('pembayaran'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$status      = 6;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_verifikasi();
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah selesai dan di bayar oleh bendahara'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ Telah Berhasil diselesaikan oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal diselesaikan oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('simpan_pembayaran'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$hasil       = $this->save_verifikasi();
			if ($hasil)
			{
				Template::set_message('SPJ Telah Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('tolak'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$catatan     = $this->input->post('catatan');
			$status      = 4;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah ditolak dan dikembalikan oleh PPK'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Telah Berhasil Ditolak dan Dikembalikan oleh PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Ditolak dan Dikembalikan oleh PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		if ($this->input->post('tolak_bendahara'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$catatan     = $this->input->post('catatan');
			$status      = 7;
			$hasil       = $this->save_spj_status($status);
			if ($hasil)
			{
				$this->save_spj_log(base64_encode($spj_id), base64_encode($internal_id), base64_encode('Telah ditolak dan dikembalikan oleh Bendahara'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Telah Berhasil Ditolak dan Dikembalikan oleh Bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('SPJ Gagal Ditolak dan Dikembalikan oleh Bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);
		
		$list_akun['0'] = 'Pilih Akun';
		$query_akun = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE deleted = 0 ORDER BY akun")->result();
		foreach ($query_akun as $row) { $list_akun[$row->akun] = $row->akun.' - '.$row->nama; }
		Template::set('list_akun', $list_akun);
		
		// KODE ANGGARAN
		$this->db->select("*", false);
		$this->db->from("z_spj_realisasi");
		$this->db->where("kategori", "HONORARIUM");
		$this->db->where("spj_id", $spj_id);
		$this->db->where("deleted", 0);
		$spj_realisasi = $this->db->get()->result();
		Template::set('spj_realisasi', $spj_realisasi);
		
		$this->db->select("kode_sts_history", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("tahun", $header->tahun_anggaran);
		if ($spj_realisasi) {
			$this->db->where("kode_sts_history", $spj_realisasi[0]->kode_sts_history);
		}
		$this->db->order_by("id_api", "DESC");
		$status_history = $this->db->get()->row();
		Template::set('status_history', $status_history);
		
		$list_kegiatan[''] = 'Pilih Kegiatan';
		$query_kegiatan = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan")->result();
		foreach ($query_kegiatan as $row) { $list_kegiatan[$row->kode_kegiatan] = $row->kode_kegiatan.' - '.$row->uraian_kegiatan; }
		Template::set('list_kegiatan', $list_kegiatan);
		
		$list_output[''] = 'Pilih KRO';
		$query_output = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output")->result();
		foreach ($query_output as $row) { $list_output[$row->kode_kegiatan.'.'.$row->kode_output] = $row->kode_kegiatan.'.'.$row->kode_output.' - '.$row->uraian_output; }
		Template::set('list_output', $list_output);
		
		$list_suboutput[''] = 'Pilih RO';
		$query_suboutput = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput")->result();
		foreach ($query_suboutput as $row) { $list_suboutput[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.' - '.$row->uraian_suboutput; }
		Template::set('list_suboutput', $list_suboutput);
		
		$list_komponen[''] = 'Pilih Komponen';
		$query_komponen = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen")->result();
		foreach ($query_komponen as $row) { $list_komponen[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.' - '.$row->uraian_komponen; }
		Template::set('list_komponen', $list_komponen);
		
		$list_subkomponen[''] = 'Pilih Sub Komponen';
		$query_subkomponen = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen")->result();
		foreach ($query_subkomponen as $row) { $list_subkomponen[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen.' - '.$row->uraian_subkomponen; }
		Template::set('list_subkomponen', $list_subkomponen);
		
		$list_akuns[''] = 'Pilih Akun';
		$query_akuns = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen, kode_akun")->result();
		foreach ($query_akuns as $row) { $list_akuns[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen.'.'.$row->kode_akun] = $row->kode_akun.' - '.$row->uraian_akun; }
		Template::set('list_akuns', $list_akuns);
		
		$list_item[''] = 'Pilih Detail';
		$query_item = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$header->tahun_anggaran' AND kode_sts_history = '$status_history->kode_sts_history' GROUP BY kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen, kode_akun, kode_item")->result();
		foreach ($query_item as $row) { $list_item[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen.'.'.$row->kode_akun.'.'.$row->kode_item] = $row->kode_item.' - '.$row->uraian_item; }
		Template::set('list_item', $list_item);
		
		Template::set('today', date('Y-m-d'));
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('tanggal_pelaksanaan', $tanggal_pelaksanaan);
		Template::set('toolbar_title', 'Ringkasan Pengajuan SPJ');
		Template::render('wide_simwas');
	}

	public function pengajuan_panjer_review()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id = base64_decode($this->uri->segment(4));

		$header    = $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		Template::set('header', $header);
		
		$detail    = $this->spj_model->get_detail_penugasan2($header->internal_id);
		Template::set('detail', $detail);

		$detail_pelaksana 		  = $this->spj_panjer_model->get_spj_pelaksana_panjer($spj_panjer_id);
		$detail_pelaksana_waiting = $this->spj_panjer_model->get_spj_pelaksana_panjer_waiting($header->internal_id);
		$detail_pelaksana_ttd     = $this->spj_panjer_model->get_spj_pelaksana_panjer_ttd($spj_panjer_id);
		Template::set('detail_pelaksana', $detail_pelaksana);
		Template::set('detail_pelaksana_waiting', $detail_pelaksana_waiting);
		Template::set('detail_pelaksana_ttd', $detail_pelaksana_ttd);
		
		$tgl1 = new DateTime($detail->start_date);
		$tgl2 = new DateTime($detail->end_date);
		$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
		Template::set('jumlah_hari', $jumlah_hari);
		
		$cek_user_verifikasi = $this->spj_panjer_model->cek_verifikasi_panjer($spj_panjer_id, 'ALL', '0');
		$cek_user_bayar      = $this->spj_panjer_model->cek_bayar_panjer($spj_panjer_id, 'ALL', '0');
		Template::set('cek_user_verifikasi', $cek_user_verifikasi);
		Template::set('cek_user_bayar', $cek_user_bayar);
	
		$histori = $this->spj_panjer_model->get_spj_histori($spj_panjer_id);
		Template::set('histori', $histori);

		$lampiran_transfer = $this->spj_panjer_model->get_lampiran_spj($spj_panjer_id, 'ALL', 'BUKTI TRANSFER');
		Template::set('lampiran_transfer', $lampiran_transfer);

		$data_pic = $this->spj_model->get_data_pegawai($header->pic_id);
		Template::set('data_pic', $data_pic);
		
		$list_pic['0'] = 'Pilih PIC Uang Muka';
		$query_pic = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_pic as $row) { $list_pic[$row->id] = $row->nama; }
		Template::set('list_pic', $list_pic);

		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
			$akses_ppk = true;
		} else {
			$akses_ppk = false;
		}
		Template::set('akses_ppk', $akses_ppk);
		
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 15) {
			$akses_bendahara = true;
		} else {
			$akses_bendahara = false;
		}
		Template::set('akses_bendahara', $akses_bendahara);

		if ($header->status == 1) {
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		} else if ($header->status == 2) {
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14) {
				$readonly     = '';
				$disabled     = '';
			} else {
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		} else if ($header->status == 3) {
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		} else if ($header->status == 4) {
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
			$readonly     = '';
			$disabled     = '';
			$lock         = false;
		} else if ($header->status == 5) {
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
				$readonly     = '';
				$disabled     = '';
			} else {
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		} else if ($header->status == 6) {
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		} else if ($header->status == 7) {
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		} else {
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
			$readonly     = '';
			$disabled     = '';
			$lock         = false;
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);
		Template::set('readonly', $readonly);
		Template::set('disabled', $disabled);
		Template::set('lock', $lock);
		
		$verifikasi_all 	= COUNT($this->spj_panjer_model->cek_verifikasi_panjer($spj_panjer_id, 'ALL', 'ALL'));
		$verifikasi_pending	= COUNT($this->spj_panjer_model->cek_verifikasi_panjer($spj_panjer_id, 'ALL', '0'));
		$verifikasi_done    = COUNT($this->spj_panjer_model->cek_verifikasi_panjer($spj_panjer_id, 'ALL', '1'));
		if ($verifikasi_pending > 0) {
			if ($verifikasi_all == $verifikasi_pending) {
				$status_verifikasi = '<span class="fcred fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-warning"></i> Belum Verifikasi</span>';
			} else {
				$status_verifikasi = '<span class="fcorange fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-info-circle"></i> Sudah Verifikasi Sebagian</span>';
			}
		} else {
			$status_verifikasi = '<span class="fcgreen fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-check-circle"></i> Sudah Verifikasi</span>';
		}
		Template::set('status_verifikasi', $status_verifikasi);
		Template::set('verifikasi_all', $verifikasi_all);
		Template::set('verifikasi_pending', $verifikasi_pending);
		Template::set('verifikasi_done', $verifikasi_done);

		if ($this->input->post('kirim')) {
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$status    	   = 1;
			$hasil         = $this->save_spj_panjer_status($status);
			if ($hasil)
			{
				$this->save_spj_panjer_log(base64_encode($spj_panjer_id), base64_encode('Telah berhasil dikirim & diajukan kepada Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				Template::set_message('SPJ Uang Muka Telah Berhasil diajukan & dikirim kepada PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('SPJ Uang Muka Gagal Diajukan & dikirim kepada PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}

		if ($this->input->post('terima'))
		{
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$status    = 2;
			$hasil     = $this->save_spj_panjer_status($status);
			if ($hasil)
			{
				$this->save_spj_panjer_log(base64_encode($spj_panjer_id), base64_encode('Telah diterima oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				$this->save_spj_panjer_log(base64_encode($spj_panjer_id), base64_encode('Sedang Proses Verifikasi oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				Template::set_message('SPJ Uang Muka Telah Berhasil diterima', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('SPJ Uang Muka Gagal diterima', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}
		
		if ($this->input->post('tolak'))
		{
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$catatan   	   = $this->input->post('catatan');
			$status    	   = 4;
			$hasil     	   = $this->save_spj_panjer_status($status);
			if ($hasil)
			{
				$this->save_spj_panjer_log(base64_encode($spj_panjer_id), base64_encode('Telah ditolak dan dikembalikan oleh PPK'), base64_encode($status), base64_encode($catatan));
				Template::set_message('SPJ Uang Muka Telah Berhasil Ditolak dan Dikembalikan oleh PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('SPJ Uang Muka Gagal Ditolak dan Dikembalikan oleh PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}

		if ($this->input->post('verifikasi'))
		{
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$hasil         = $this->save_verifikasi_panjer();
			if ($hasil)
			{
				Template::set_message('SPJ Uang Muka Telah Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('SPJ Uang Muka Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}

		if ($this->input->post('kirim_verifikasi'))
		{
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$status    	   = 3;
			$hasil         = $this->save_spj_panjer_status($status);
			if ($hasil)
			{
				$this->save_verifikasi_panjer();
				$this->save_spj_panjer_log(base64_encode($spj_panjer_id), base64_encode('Telah diverifikasi oleh PPK dan diajukan ke bendahara untuk proses pembayaran'), base64_encode($status), base64_encode(null));
				Template::set_message('SPJ Uang Muka Telah Berhasil diajukan ke bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('SPJ Uang Muka Gagal Diajukan ke bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}

		if ($this->input->post('proses_pembayaran'))
		{
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$status    	   = 5;
			$hasil     	   = $this->save_spj_panjer_status($status);
			if ($hasil)
			{
				$this->save_spj_panjer_log(base64_encode($spj_panjer_id), base64_encode('Telah diterima & dalam proses pembayaran oleh bendahara'), base64_encode($status), base64_encode(null));
				Template::set_message('SPJ Uang Muka Telah Berhasil diproses oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('SPJ Uang Muka Gagal Diproses oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}

		if ($this->input->post('tolak_bendahara'))
		{
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$catatan   	   = $this->input->post('catatan');
			$status    	   = 7;
			$hasil         = $this->save_spj_panjer_status($status);
			if ($hasil)
			{
				$this->save_spj_panjer_log(base64_encode($spj_panjer_id), base64_encode('Telah ditolak dan dikembalikan oleh Bendahara'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ Uang Muka Telah Berhasil Ditolak dan Dikembalikan oleh Bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('SPJ Uang Muka Gagal Ditolak dan Dikembalikan oleh Bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}

		if ($this->input->post('pembayaran'))
		{
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$status        = 6;
			$hasil         = $this->save_spj_panjer_status($status);
			if ($hasil)
			{
				$this->save_verifikasi_panjer();
				$this->save_spj_panjer_log(base64_encode($spj_panjer_id), base64_encode('Telah selesai dan di bayar oleh bendahara'), base64_encode($status), base64_encode(null));
				Template::set_message('SPJ Uang Muka Telah Berhasil diselesaikan oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('SPJ Uang Muka Gagal diselesaikan oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}

		if ($this->input->post('simpan_pembayaran'))
		{
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$hasil         = $this->save_verifikasi_panjer();
			if ($hasil)
			{
				Template::set_message('SPJ Uang Muka Telah Berhasil disimpan oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('SPJ Uang Muka Gagal disimpan oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}

		if ($this->input->post('buka_pembayaran'))
		{
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$status    	   = 5;
			$hasil     	   = $this->save_spj_panjer_status($status);
			if ($hasil)
			{
				$this->save_spj_panjer_log(base64_encode($spj_panjer_id), base64_encode('Proses pembayaran telah dibuka kembali'), base64_encode($status), base64_encode(null));
				Template::set_message('SPJ Uang Muka Telah Berhasil Dibuka Kembali oleh Bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('SPJ Uang Muka Gagal Dibuka Kembali oleh Bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}
		
		Template::set('today', date('Y-m-d'));
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::set('internal_id', $header->internal_id);
		Template::set('tanggal_pelaksanaan', $tanggal_pelaksanaan);
		Template::set('toolbar_title', 'Ringkasan Pengajuan Panjer / Uang Muka');
		Template::render('wide_simwas');
	}

	public function pengajuan_panjer_header()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id 	  = base64_decode($this->uri->segment(4));
		$spj_panjer_id 	  = base64_decode($this->uri->segment(5));

		$header    		  = $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		$detail_pelaksana = $this->spj_panjer_model->get_spj_pelaksana_panjer($spj_panjer_id);
		Template::set('header', $header);
		Template::set('detail_pelaksana', $detail_pelaksana);

		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
			$akses_ppk = true;
		} else {
			$akses_ppk = false;
		}
		Template::set('akses_ppk', $akses_ppk);
		
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 15) {
			$akses_bendahara = true;
		} else {
			$akses_bendahara = false;
		}
		Template::set('akses_bendahara', $akses_bendahara);

		if ($header->status == 1) {
			$lock = false;
		} else if ($header->status == 2) {
			$lock = false;
		} else if ($header->status == 3) {
			$lock = false;
		} else if ($header->status == 4) {
			$lock = false;
		} else if ($header->status == 5) {
			$lock = false;
		} else if ($header->status == 6) {
			$lock = false;
		} else if ($header->status == 7) {
			$lock = false;
		} else {
			$lock = false;
		}
		Template::set('lock', $lock);

		if ($akses_ppk) {
			if ($header->status == 0 || $header->status == 2 || $header->status == 4 || $header->status == 7) {
				$akses_manage = true;
			} else {
				$akses_manage = false;
			}
		} else if ($akses_bendahara) {
			if ($header->status == 0 || $header->status == 4 || $header->status == 5) {
				$akses_manage = true;
			} else {
				$akses_manage = false;
			}
		} else {
			if ($header->status == 0 || $header->status == 4) {
				$akses_manage = true;
			} else {
				$akses_manage = false;
			}
		}
		Template::set('akses_manage', $akses_manage);

		Template::set('internal_id', $internal_id);
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::set_view('transaksi/widget/pengajuan_panjer_header');
		Template::render();
	}

	public function pengajuan_panjer_detail()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id 			 = base64_decode($this->uri->segment(4));
		$spj_panjer_id 			 = base64_decode($this->uri->segment(5));
		$spj_panjer_pelaksana_id = base64_decode($this->uri->segment(6));

		$header    = $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		Template::set('header', $header);
		
		$detail    = $this->spj_model->get_detail_penugasan2($internal_id);
		Template::set('detail', $detail);

		// Detail Pelaksana
		$detail_pelaksana = $this->spj_panjer_model->get_detail_pelaksana_row($spj_panjer_id, $spj_panjer_pelaksana_id);
		Template::set('detail_pelaksana', $detail_pelaksana);

		// Rincian SPJ
		$daftar_transportasi = $this->spj_panjer_model->get_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 1);
		$daftar_harian       = $this->spj_panjer_model->get_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 2);
		$daftar_penginapan   = $this->spj_panjer_model->get_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 3);
		$daftar_lain 		 = $this->spj_panjer_model->get_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 7);
		Template::set('daftar_transportasi', $daftar_transportasi);
		Template::set('daftar_harian', $daftar_harian);
		Template::set('daftar_penginapan', $daftar_penginapan);
		Template::set('daftar_lain', $daftar_lain);

		if ($detail_pelaksana->start_date == $detail_pelaksana->end_date) {
			$tanggal_pelaksanaan_tugas = $this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->start_date)), true);
		} else {
			$tanggal_pelaksanaan_tugas = $this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->end_date)), true);
		}
		Template::set('tanggal_pelaksanaan_tugas', $tanggal_pelaksanaan_tugas);

		Template::set('internal_id', $header->internal_id);
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::set('spj_panjer_pelaksana_id', $spj_panjer_pelaksana_id);
		Template::set_view('transaksi/widget/pengajuan_panjer_detail');
		Template::render();
	}
	
	public function pengajuan_mapping()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id  = base64_decode($this->uri->segment(4));
		$spj_id       = base64_decode($this->uri->segment(5));
		$pelaksana_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		if ($detail->start_date == $detail->end_date)
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail->end_date)), true);
		}
		
		$tgl1 = new DateTime($detail->start_date);
		$tgl2 = new DateTime($detail->end_date);
		$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
		Template::set('jumlah_hari', $jumlah_hari);
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as negara_nama", false);
		$this->db->from("z_spj_pelaksana a");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_negara g","d.negara_id = g.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $pelaksana_id);
		$detail_pelaksana = $this->db->get()->row();
		Template::set('detail_pelaksana', $detail_pelaksana);
		
		if ($detail_pelaksana->start_date == $detail_pelaksana->end_date)
		{
			$tanggal_pelaksanaan_tugas = $this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan_tugas = $this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->end_date)), true);
		}
		
		$detail_draft_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('detail_draft_laporan', $detail_draft_laporan);
		
		$detail_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
		Template::set('detail_laporan', $detail_laporan);
		
		$detail_pendukung = $this->spj_model->get_lampiran_penugasan($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('detail_pendukung', $detail_pendukung);
		
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$histori = $this->db->get()->result();
		Template::set('histori', $histori);
		
		if ($detail_laporan)
		{
			$status_laporan       = '<i class="fa fa-check-circle"></i> Tersedia';
			$status_laporan_color = '#28a745';
		}
		else
		{
			if ($detail_draft_laporan)
			{
				$status_laporan       = '<i class="fa fa-info-circle"></i> Draft Tersedia';
				$status_laporan_color = '#ffc107';
			}
			else
			{
				$status_laporan       = '<i class="fa fa-warning"></i> Tidak Tersedia';
				$status_laporan_color = '#dc3545';
			}
		}
		Template::set('status_laporan', $status_laporan);
		Template::set('status_laporan_color', $status_laporan_color);
		
		$transportasi  = $this->spj_model->sum_biaya_spj($spj_id, $pelaksana_id, 1);
		$harian        = $this->spj_model->sum_biaya_spj($spj_id, $pelaksana_id, 2);
		$penginapan    = $this->spj_model->sum_biaya_spj($spj_id, $pelaksana_id, 3);
		$representasi  = $this->spj_model->sum_biaya_spj($spj_id, $pelaksana_id, 4);
		Template::set('transportasi', $transportasi);
		Template::set('harian', $harian);
		Template::set('penginapan', $penginapan);
		Template::set('representasi', $representasi);
		
		$daftar_transportasi = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 1);
		$daftar_harian       = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 2);
		$daftar_penginapan   = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 3);
		$daftar_representasi = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 4);
		Template::set('daftar_transportasi', $daftar_transportasi);
		Template::set('daftar_harian', $daftar_harian);
		Template::set('daftar_penginapan', $daftar_penginapan);
		Template::set('daftar_representasi', $daftar_representasi);
		
		if ($this->input->post('simpan'))
		{
			$internal_id  = $this->input->post('internal_id');
			$spj_id       = $this->input->post('spj_id');
			$pelaksana_id = $this->input->post('pelaksana_id');
			$id           = $this->input->post('id');
			$sort_order   = $this->input->post('sort_order');
			$jumlah       = COUNT($id);
			if ($jumlah > 0)
			{
				for ($i=0; $i < $jumlah; $i++)
				{
					$data = array(
						'sort_order'        => $sort_order[$i],
						'modified_by'       => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on'       => date('Y-m-d H:i:s', time())
					);
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_spj_pelaksana_detail", $data);
				}
				if ($hasil)
				{
					Template::set_message('Berhasil Menyimpan Mapping Komponen SPJ', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_mapping/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id));
				}
				else
				{
					Template::set_message('Gagal Menyimpan Mapping Komponen SPJ', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_mapping/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id));
				}
			}
			else
			{
				Template::set_message('Gagal Menyimpan Mapping Komponen SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_mapping/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id));
			}
		}
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('tanggal_pelaksanaan', $tanggal_pelaksanaan);
		Template::set('tanggal_pelaksanaan_tugas', $tanggal_pelaksanaan_tugas);
		Template::set('toolbar_title', 'Mapping Urutan Komponen SPJ');
		Template::render('wide_simwas');
	}
	
	public function pengajuan_upload()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id  = base64_decode($this->uri->segment(4));
		$spj_id       = base64_decode($this->uri->segment(5));
		$pelaksana_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		if ($detail->start_date == $detail->end_date)
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail->end_date)), true);
		}
		
		$tgl1 = new DateTime($detail->start_date);
		$tgl2 = new DateTime($detail->end_date);
		$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
		Template::set('jumlah_hari', $jumlah_hari);
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as negara_nama", false);
		$this->db->from("z_spj_pelaksana a");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_negara g","d.negara_id = g.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $pelaksana_id);
		$detail_pelaksana = $this->db->get()->row();
		Template::set('detail_pelaksana', $detail_pelaksana);
		
		if ($detail_pelaksana->start_date == $detail_pelaksana->end_date)
		{
			$tanggal_pelaksanaan_tugas = $this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan_tugas = $this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->end_date)), true);
		}
		
		$detail_draft_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('detail_draft_laporan', $detail_draft_laporan);
		
		$detail_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
		Template::set('detail_laporan', $detail_laporan);
		
		$detail_pendukung = $this->spj_model->get_lampiran_penugasan($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('detail_pendukung', $detail_pendukung);
		
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$histori = $this->db->get()->result();
		Template::set('histori', $histori);
		
		if ($detail_laporan)
		{
			$status_laporan       = '<i class="fa fa-check-circle"></i> Tersedia';
			$status_laporan_color = '#28a745';
		}
		else
		{
			if ($detail_draft_laporan)
			{
				$status_laporan       = '<i class="fa fa-info-circle"></i> Draft Tersedia';
				$status_laporan_color = '#ffc107';
			}
			else
			{
				$status_laporan       = '<i class="fa fa-warning"></i> Tidak Tersedia';
				$status_laporan_color = '#dc3545';
			}
		}
		Template::set('status_laporan', $status_laporan);
		Template::set('status_laporan_color', $status_laporan_color);
		
		$transportasi  = $this->spj_model->sum_biaya_spj($spj_id, $pelaksana_id, 1);
		$harian        = $this->spj_model->sum_biaya_spj($spj_id, $pelaksana_id, 2);
		$penginapan    = $this->spj_model->sum_biaya_spj($spj_id, $pelaksana_id, 3);
		$representasi  = $this->spj_model->sum_biaya_spj($spj_id, $pelaksana_id, 4);
		$uangmuka      = $this->spj_model->sum_biaya_spj($spj_id, $pelaksana_id, 5);
		Template::set('transportasi', $transportasi);
		Template::set('harian', $harian);
		Template::set('penginapan', $penginapan);
		Template::set('representasi', $representasi);
		Template::set('uangmuka', $uangmuka);
		
		$daftar_transportasi = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 1);
		$daftar_harian       = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 2);
		$daftar_penginapan   = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 3);
		$daftar_representasi = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 4);
		$daftar_uangmuka     = $this->spj_model->get_biaya_spj($spj_id, $pelaksana_id, 5);
		Template::set('daftar_transportasi', $daftar_transportasi);
		Template::set('daftar_harian', $daftar_harian);
		Template::set('daftar_penginapan', $daftar_penginapan);
		Template::set('daftar_representasi', $daftar_representasi);
		Template::set('daftar_uangmuka', $daftar_uangmuka);
		
		$lampiran_visum = $this->spj_model->get_bukti_visum_pelaksana($internal_id, $spj_id, $pelaksana_id);
		Template::set('lampiran_visum', $lampiran_visum);
		
		$lampiran_all   = $this->spj_model->get_bukti_spj_pelaksana_detail_all($internal_id, $spj_id, $pelaksana_id);
		Template::set('lampiran_all', $lampiran_all);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('tanggal_pelaksanaan', $tanggal_pelaksanaan);
		Template::set('tanggal_pelaksanaan_tugas', $tanggal_pelaksanaan_tugas);
		Template::set('toolbar_title', 'Upload Bukti Pertanggungjawaban');
		Template::render('wide_simwas');
	}
	
	public function pengajuan_monitoring_bukti()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id     = base64_decode($this->uri->segment(4));
		$spj_id          = base64_decode($this->uri->segment(5));
		$pelaksana_id    = base64_decode($this->uri->segment(6));
		$indikator_bukti = base64_decode($this->uri->segment(7));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		if ($detail->start_date == $detail->end_date)
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail->end_date)), true);
		}
		
		$tgl1 = new DateTime($detail->start_date);
		$tgl2 = new DateTime($detail->end_date);
		$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
		Template::set('jumlah_hari', $jumlah_hari);
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as negara_nama", false);
		$this->db->from("z_spj_pelaksana a");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_negara g","d.negara_id = g.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.id", $pelaksana_id);
		}
		$detail_pelaksana = $this->db->get()->result();
		Template::set('detail_pelaksana', $detail_pelaksana);
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi", false);
		$this->db->from("z_spj_pelaksana a");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$detail_pelaksana2 = $this->db->get()->result();
		Template::set('detail_pelaksana2', $detail_pelaksana2);
		
		$list_pelaksana['ALL'] = 'Pilih Semua';
		foreach ($detail_pelaksana2 as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);
		
		$list_indikator_bukti = array(
			'ALL'     => 'Pilih Semua',
			'DONE'    => 'Tersedia',
			'PENDING' => 'Belum Tersedia',
		);
		Template::set('list_indikator_bukti', $list_indikator_bukti);
		
		if ($detail_pelaksana[0]->start_date == $detail_pelaksana[0]->end_date)
		{
			$tanggal_pelaksanaan_tugas = $this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana[0]->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan_tugas = $this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana[0]->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail_pelaksana->end_date)), true);
		}
		
		$detail_draft_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('detail_draft_laporan', $detail_draft_laporan);
		
		$detail_laporan = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
		Template::set('detail_laporan', $detail_laporan);
		
		$detail_pendukung = $this->spj_model->get_lampiran_penugasan($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('detail_pendukung', $detail_pendukung);
		
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$histori = $this->db->get()->result();
		Template::set('histori', $histori);
		
		$daftar_bukti_done   = COUNT($this->spj_model->cek_bukti_fisik($spj_id, $pelaksana_id, 'ALL', 'DONE')) + COUNT($this->spj_model->cek_bukti_fisik_visum($spj_id, $pelaksana_id, 'DONE'));
		$daftar_bukti_all    = COUNT($this->spj_model->cek_bukti_fisik($spj_id, $pelaksana_id, 'ALL', 'ALL')) + COUNT($this->spj_model->cek_bukti_fisik_visum($spj_id, $pelaksana_id, 'ALL'));
		
		if ($daftar_bukti_done > 0)
		{
			if ($daftar_bukti_done == $daftar_bukti_all)
			{
				$status_bukti       = '<i class="fa fa-check-circle"></i> Sudah Lengkap';
				$status_bukti_color = 'alert-success';
			}
			else
			{
				$status_bukti       = '<i class="fa fa-warning"></i> Sudah Sebagian';
				$status_bukti_color = 'alert-yellow';
			}
		}
		else
		{
			$status_bukti       = '<i class="fa fa-info-circle"></i> Belum Diterima';
			$status_bukti_color = 'alert-danger';
		}
		Template::set('status_bukti', $status_bukti);
		Template::set('status_bukti_color', $status_bukti_color);
		
		if ($detail_laporan)
		{
			$status_laporan       = '<i class="fa fa-check-circle"></i> Tersedia';
			$status_laporan_color = '#28a745';
		}
		else
		{
			if ($detail_draft_laporan)
			{
				$status_laporan       = '<i class="fa fa-info-circle"></i> Draft Tersedia';
				$status_laporan_color = '#ffc107';
			}
			else
			{
				$status_laporan       = '<i class="fa fa-warning"></i> Tidak Tersedia';
				$status_laporan_color = '#dc3545';
			}
		}
		Template::set('status_laporan', $status_laporan);
		Template::set('status_laporan_color', $status_laporan_color);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('indikator_bukti', $indikator_bukti);
		Template::set('tanggal_pelaksanaan', $tanggal_pelaksanaan);
		Template::set('tanggal_pelaksanaan_tugas', $tanggal_pelaksanaan_tugas);
		Template::set('toolbar_title', 'Monitoring Penyerahan Bukti Fisik');
		Template::render('wide_simwas');
	}
	
	public function pengajuan_nonperjadin_monitoring_bukti()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id      = base64_decode($this->uri->segment(4));
		$indikator_bukti = base64_decode($this->uri->segment(5));
		
		$header = $this->spj_non_model->get_non_spj($spj_non_id, 'ALL');
		Template::set('header', $header);
		
		$list_indikator_bukti = array(
			'ALL'     => 'Pilih Semua',
			'DONE'    => 'Tersedia',
			'PENDING' => 'Belum Tersedia',
		);
		Template::set('list_indikator_bukti', $list_indikator_bukti);
		
		$daftar_bukti_done   = COUNT($this->spj_non_model->cek_bukti_fisik($spj_non_id, 'DONE'));
		$daftar_bukti_all    = COUNT($this->spj_non_model->cek_bukti_fisik($spj_non_id, 'ALL'));
		
		if ($daftar_bukti_done > 0)
		{
			if ($daftar_bukti_done == $daftar_bukti_all)
			{
				$status_bukti       = '<i class="fa fa-check-circle"></i> Sudah Lengkap';
				$status_bukti_color = 'alert-success';
			}
			else
			{
				$status_bukti       = '<i class="fa fa-warning"></i> Sudah Sebagian';
				$status_bukti_color = 'alert-yellow';
			}
		}
		else
		{
			$status_bukti       = '<i class="fa fa-info-circle"></i> Belum Diterima';
			$status_bukti_color = 'alert-danger';
		}
		Template::set('status_bukti', $status_bukti);
		Template::set('status_bukti_color', $status_bukti_color);
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('indikator_bukti', $indikator_bukti);
		Template::set('toolbar_title', 'Monitoring Penyerahan Bukti Fisik');
		Template::render('wide_simwas');
	}
	
	public function pengajuan_monitoring_bukti_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id     = base64_decode($this->uri->segment(4));
		$spj_id          = base64_decode($this->uri->segment(5));
		$pelaksana_id    = base64_decode($this->uri->segment(6));
		$indikator_bukti = base64_decode($this->uri->segment(7));
		
		$this->db->select("a.*, b.nama as ttd_by_name, b.signature as ttd_img", false);
		$this->db->from("z_spj a");
		$this->db->join("z_manajemen_auditor b","a.pic_bukti_id = b.users_id AND b.deleted = 0 AND b.users_id != 0");
		$this->db->where("a.kategori", 1);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$detail_pelaksana = $this->spj_model->get_bukti_spj_pelaksana($spj_id, $pelaksana_id, $indikator_bukti);
		Template::set('detail_pelaksana', $detail_pelaksana);
		
		$this->db->select("a.*", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("users b","a.users_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.role_id IN ('5','13','14','15','28')");
		$query_pic = $this->db->get()->result();
		$list_pic['0'] = 'Pilih PIC Bukti Fisik';
		foreach ($query_pic as $row) { $list_pic[$row->users_id] = $row->nama; }
		Template::set('list_pic', $list_pic);
		
		$cek_bukti_done     = COUNT($this->spj_model->cek_bukti_fisik($spj_id, $pelaksana_id, 'ALL', 'DONE')) + COUNT($this->spj_model->cek_bukti_fisik_visum($spj_id, $pelaksana_id, 'DONE'));
		$cek_bukti_all      = COUNT($this->spj_model->cek_bukti_fisik($spj_id, $pelaksana_id, 'ALL', 'ALL')) + COUNT($this->spj_model->cek_bukti_fisik_visum($spj_id, $pelaksana_id, 'ALL'));
		$cek_bukti_pic_done = COUNT($this->spj_model->cek_bukti_pic_fisik($spj_id, $pelaksana_id, 'ALL', 'DONE')) + COUNT($this->spj_model->cek_bukti_pic_fisik_visum($spj_id, $pelaksana_id, 'DONE'));
		$cek_bukti_pic_all  = COUNT($this->spj_model->cek_bukti_pic_fisik($spj_id, $pelaksana_id, 'ALL', 'ALL')) + COUNT($this->spj_model->cek_bukti_pic_fisik_visum($spj_id, $pelaksana_id, 'ALL'));
		
		$ttd_pic_bukti = false;
		if ($cek_bukti_done > 0)
		{
			if ($cek_bukti_done == $cek_bukti_all)
			{
				$ttd_pic_bukti = true;
			}
		}
		Template::set('ttd_pic_bukti', $ttd_pic_bukti);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('indikator_bukti', $indikator_bukti);
		Template::set('cek_bukti_done', $cek_bukti_done);
		Template::set('cek_bukti_all', $cek_bukti_all);
		Template::set('cek_bukti_pic_done', $cek_bukti_pic_done);
		Template::set('cek_bukti_pic_all', $cek_bukti_pic_all);
		Template::render();
	}
	
	public function pengajuan_nonperjadin_monitoring_bukti_list()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id      = base64_decode($this->uri->segment(4));
		$indikator_bukti = base64_decode($this->uri->segment(5));
		
		$header = $this->spj_non_model->get_non_spj($spj_non_id, $indikator_bukti);
		Template::set('header', $header);
		
		$detail = $this->spj_non_model->get_bukti_fisik($spj_non_id, $indikator_bukti);
		Template::set('detail', $detail);
		
		$this->db->select("a.*", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("users b","a.users_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.role_id IN ('5','13','14','15','28')");
		$query_pic = $this->db->get()->result();
		$list_pic['0'] = 'Pilih PIC Bukti Fisik';
		foreach ($query_pic as $row) { $list_pic[$row->users_id] = $row->nama; }
		Template::set('list_pic', $list_pic);
		
		$cek_bukti_done      = COUNT($this->spj_non_model->cek_bukti_fisik($spj_non_id, 'DONE'));
		$cek_bukti_all       = COUNT($this->spj_non_model->cek_bukti_fisik($spj_non_id, 'ALL'));
		$cek_bukti_pic_done  = COUNT($this->spj_non_model->cek_bukti_pic_fisik($spj_non_id, 'DONE'));
		$cek_bukti_pic_all   = COUNT($this->spj_non_model->cek_bukti_pic_fisik($spj_non_id, 'ALL'));
		
		if ($cek_bukti_done > 0)
		{
			if ($cek_bukti_done == $cek_bukti_all)
			{
				$status_penyerahan = '<span class="alert-success circle-indicator ml-2"></span>';
			}
			else
			{
				$status_penyerahan = '<span class="alert-yellow circle-indicator ml-2"></span>';
			}
		}
		else
		{
			$status_penyerahan = '<span class="alert-danger circle-indicator ml-2"></span>';
		}
		Template::set('status_penyerahan', $status_penyerahan);
		
		$ttd_pic_bukti = false;
		if ($cek_bukti_done > 0)
		{
			if ($cek_bukti_done == $cek_bukti_all)
			{
				$ttd_pic_bukti = true;
			}
		}
		Template::set('ttd_pic_bukti', $ttd_pic_bukti);
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('indikator_bukti', $indikator_bukti);
		Template::set('cek_bukti_done', $cek_bukti_done);
		Template::set('cek_bukti_all', $cek_bukti_all);
		Template::set('cek_bukti_pic_done', $cek_bukti_pic_done);
		Template::set('cek_bukti_pic_all', $cek_bukti_pic_all);
		Template::render();
	}
	
	public function pengajuan_monitoring_bukti_cetak()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id     = base64_decode($this->uri->segment(4));
		$spj_id          = base64_decode($this->uri->segment(5));
		$pelaksana_id    = base64_decode($this->uri->segment(6));
		$indikator_bukti = base64_decode($this->uri->segment(7));
		
		$this->db->select("a.*, b.nama as pic_bukti_nama, b.signature as ttd_img", false);
		$this->db->from("z_spj a");
		$this->db->join("z_manajemen_auditor b","a.pic_bukti_id = b.users_id AND b.deleted = 0 AND b.users_id != 0","LEFT");
		$this->db->where("a.kategori", 1);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_id);
		$header = $this->db->get()->row();
		$data['header']   = $header;
		
		$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
		$this->db->where("a.internal_id",$internal_id);
		$this->db->where("a.deleted",0);
		$lokasi = $this->db->get()->result();
		$data['lokasi']   = $lokasi;
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		$data['detail']   = $detail;
		
		if ($detail->start_date == $detail->end_date)
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail->end_date)), true);
		}
		
		$detail_pelaksana = $this->spj_model->get_bukti_spj_pelaksana($spj_id, $pelaksana_id, $indikator_bukti);
		$data['detail_pelaksana']    = $detail_pelaksana;
		
		$data['spj_id']              = $spj_id;
		$data['internal_id']         = $internal_id;
		$data['pelaksana_id']        = $pelaksana_id;
		$data['indikator_bukti']     = $indikator_bukti;
		$data['tanggal_pelaksanaan'] = $tanggal_pelaksanaan;
		$data['toolbar_title']       = 'Monitoring Penyerahan Bukti Fisik - '.$detail->nomor_st;
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_monitoring_bukti_cetak', $data, true);
		$this->pdf->createPDF($html, $data['toolbar_title'], false, 'A4', 'portrait');
	}
	
	public function pengajuan_nonperjadin_monitoring_bukti_cetak()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id      = base64_decode($this->uri->segment(4));
		$indikator_bukti = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, b.nama as pic_bukti_nama, b.signature as ttd_img", false);
		$this->db->from("z_spj_non a");
		$this->db->join("z_manajemen_auditor b","a.pic_bukti_id = b.users_id AND b.deleted = 0 AND b.users_id != 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_non_id);
		$header = $this->db->get()->row();
		$data['header']   = $header;
		
		$detail = $this->spj_non_model->get_bukti_fisik($spj_non_id, $indikator_bukti);
		$data['detail']   = $detail;
		
		$data['spj_non_id']          = $spj_non_id;
		$data['indikator_bukti']     = $indikator_bukti;
		$data['toolbar_title']       = 'Monitoring Penyerahan Bukti Fisik - '.$header->kode_pengajuan;
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_nonperjadin_monitoring_bukti_cetak', $data, true);
		$this->pdf->createPDF($html, $data['toolbar_title'], false, 'A4', 'portrait');
	}
	
	public function pengajuan_monitoring_bukti_penerima()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id           = $this->input->post('spj_id');
		$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
		$lampiran_id      = $this->input->post('lampiran_id');
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		$this->db->select("a.*", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("users b","a.users_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.role_id IN ('5','13','14','15','28')");
		$query_penerima = $this->db->get()->result();
		$list_penerima['0'] = 'Pilih Penerima';
		foreach ($query_penerima as $row) { $list_penerima[$row->users_id] = $row->nama; }
		Template::set('list_penerima', $list_penerima);
		
		if ($detail->penerima_by != 0)
		{
			$penerima_by = $detail->penerima_by;
		}
		else
		{
			$penerima_by = $this->auth->user_id();
		}
		Template::set('penerima_by', $penerima_by);
		Template::set('spj_id', $spj_id);
		Template::set('spj_pelaksana_id', $spj_pelaksana_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title', 'Diterima Oleh');
		Template::render();
	}
	
	public function pengajuan_nonperjadin_monitoring_bukti_penerima()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id  = $this->input->post('spj_non_id');
		$lampiran_id = $this->input->post('lampiran_id');
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		$this->db->select("a.*", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("users b","a.users_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.role_id IN ('5','13','14','15','28')");
		$query_penerima = $this->db->get()->result();
		$list_penerima['0'] = 'Pilih Penerima';
		foreach ($query_penerima as $row) { $list_penerima[$row->users_id] = $row->nama; }
		Template::set('list_penerima', $list_penerima);
		
		if ($detail->penerima_by != 0)
		{
			$penerima_by = $detail->penerima_by;
		}
		else
		{
			$penerima_by = $this->auth->user_id();
		}
		Template::set('penerima_by', $penerima_by);
		Template::set('spj_non_id', $spj_non_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title', 'Diterima Oleh');
		Template::render();
	}
	
	public function pengajuan_monitoring_bukti_pic()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id           = $this->input->post('spj_id');
		$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
		$lampiran_id      = $this->input->post('lampiran_id');
		$jenis            = $this->input->post('jenis');
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL') {
			$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		}
		if ($lampiran_id != 'ALL') {
			$this->db->where("id", $lampiran_id);
		}
		$cek = $this->db->get()->row();
		if ($cek)
		{
			if ($jenis == 0)
			{
				$penerima_pic_by = $jenis;
			}
			else
			{
				$penerima_pic_by = $this->auth->user_id();
			}
			
			$data = array(
				'penerima_pic_by' => $penerima_pic_by,
				'penerima_pic_on' => date('Y-m-d H:i:s', time())
			);
			$this->db->where("spj_id", $spj_id);
			if ($spj_pelaksana_id != 'ALL') {
				$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
			}
			if ($lampiran_id != 'ALL') {
				$this->db->where("id", $lampiran_id);
			}
			if ($penerima_pic_by != 0) {
				$this->db->where("penerima_pic_by", 0);
			}
			$hasil = $this->db->update("z_spj_lampiran", $data);
			if ($hasil)
			{
				$result['status']     = 'success';
				$result['msg']        = 'Penyerahan Bukti PIC berhasil disimpan';
			}
			else
			{
				$result['status']     = 'error';
				$result['msg']        = 'Penyerahan Bukti PIC gagal disimpan';
			}
		}
		else
		{
			$result['status']     = 'error';
			$result['msg']        = 'Penyerahan Bukti PIC tidak tersedia';
		}
		die(json_encode($result));
	}
	
	public function pengajuan_nonperjadin_monitoring_bukti_pic()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id  = $this->input->post('spj_non_id');
		$lampiran_id = $this->input->post('lampiran_id');
		$jenis       = $this->input->post('jenis');
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("spj_non_id", $spj_non_id);
		if ($lampiran_id != 'ALL') {
			$this->db->where("id", $lampiran_id);
		}
		$cek = $this->db->get()->row();
		if ($cek)
		{
			if ($jenis == 0)
			{
				$penerima_pic_by = $jenis;
			}
			else
			{
				$penerima_pic_by = $this->auth->user_id();
			}
			
			$data = array(
				'penerima_pic_by' => $penerima_pic_by,
				'penerima_pic_on' => date('Y-m-d H:i:s', time())
			);
			$this->db->where("spj_non_id", $spj_non_id);
			if ($lampiran_id != 'ALL') {
				$this->db->where("id", $lampiran_id);
			}
			if ($penerima_pic_by != 0) {
				$this->db->where("penerima_pic_by", 0);
			}
			$hasil = $this->db->update("z_spj_non_lampiran", $data);
			if ($hasil)
			{
				$result['status']     = 'success';
				$result['msg']        = 'Penyerahan Bukti PIC berhasil disimpan';
			}
			else
			{
				$result['status']     = 'error';
				$result['msg']        = 'Penyerahan Bukti PIC gagal disimpan';
			}
		}
		else
		{
			$result['status']     = 'error';
			$result['msg']        = 'Penyerahan Bukti PIC tidak tersedia';
		}
		die(json_encode($result));
	}
	
	public function pengajuan_monitoring_bukti_ttd()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id     = base64_decode($this->uri->segment(4));
		$spj_id          = base64_decode($this->uri->segment(5));
		$pelaksana_id    = base64_decode($this->uri->segment(6));
		$indikator_bukti = base64_decode($this->uri->segment(7));
		
		$detail_pelaksana = $this->spj_model->get_bukti_spj_pelaksana($spj_id, $pelaksana_id, $indikator_bukti);
		Template::set('detail_pelaksana', $detail_pelaksana);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('indikator_bukti', $indikator_bukti);
		Template::render();
	}
	
	public function pengajuan_upload_form()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id         = base64_decode($this->uri->segment(4));
		$spj_id              = base64_decode($this->uri->segment(5));
		$pelaksana_id        = base64_decode($this->uri->segment(6));
		$pelaksana_detail_id = base64_decode($this->uri->segment(7));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("deleted", 0);
		$this->db->where("id", $pelaksana_detail_id);
		$biaya = $this->db->get()->row();
		if ($biaya)
		{
			$toolbar_title = '<span class="fcorange">Bukti '.$biaya->rincian.'</span><span class="badge badge-success float-right" style="font-size:18px;">Rp. '.rupiah($biaya->total).'</span>';
		}
		else
		{
			if ($pelaksana_detail_id == 'VISUM')
			{
				$toolbar_title = 'Bukti Lampiran Visum';
			}
			else
			{
				$toolbar_title = 'Bukti Biaya Keseluruhan';
			}
		}
		
		if ($pelaksana_detail_id == 'VISUM')
		{
			$jenis = 1;
		}
		else
		{
			$jenis = 0;
		}
		
		if ($this->input->post('upload'))
		{
			$internal_id         = $this->input->post('internal_id');
			$spj_id              = $this->input->post('spj_id');
			$spj_pelaksana_id    = $this->input->post('pelaksana_id');
			$pelaksana_detail_id = $this->input->post('pelaksana_detail_id');
			$jenis               = $this->input->post('jenis');
			$keterangan          = $this->input->post('keterangan');
			$upload              = false;
			$uploaddir           = './uploads/lampiran/espj/';
			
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
					$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
					$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
					$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
					$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
					$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
					$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
					$size_file  = $_FILES['files']['size'][$key];
					$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
					$files[]    = $nama_file;
					$config['file_name'] = $nama_file;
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
								"spj_id"           => $spj_id,
								"spj_pelaksana_id" => $spj_pelaksana_id,
								"internal_id"      => $internal_id,
								"kode"             => $pelaksana_detail_id,
								"kategori"         => 'BUKTI SPJ',
								"file_pendukung"   => $upload['file_name'],
								"file_ukuran"      => $size_file,
								"file_tipe"        => strtolower($ext_file),
								"jenis"       		 => $jenis,
								"keterangan"       => $keterangan,
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
							$this->spj_lampiran_model->insert($data_lampiran);
						}
					}
				}
			}
			
			if ($fileStatus)
			{
				Template::set_message('Berhasil Menyimpan Dokumen Pendukung SPJ', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_upload/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($spj_pelaksana_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Dokumen Pendukung SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_upload/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($spj_pelaksana_id));
			}
		}
		
		$list_jenis_lampiran = array(
			'0' => 'SOFTFILE',
			'1' => 'HARDFILE',
		);
		Template::set('list_jenis_lampiran', $list_jenis_lampiran);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_detail_id', $pelaksana_detail_id);
		Template::set('jenis', $jenis);
		Template::set('toolbar_title', $toolbar_title);
		Template::render();
	}
	
	public function pengajuan_verifikasi_manage()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$spj = $this->spj_model->get_spj($spj_id, 'ALL');
		Template::set('spj', $spj);
		
		if ($this->input->post('submit'))
		{
			$internal_id  	 = $this->input->post('internal_id');
			$spj_id  				 = $this->input->post('spj_id');
			$kategori  			 = $this->input->post('kategori');
			$mak  					 = $this->input->post('mak');
			$akun  					 = $this->input->post('akun');
			$keterangan_lain = $this->input->post('keterangan_lain');
			
			if ($kategori == 2)
			{
				$redirect_link = 'pengajuan_narsum_review';
			}
			else
			{
				$redirect_link = 'pengajuan_review';
			}
			
			$data = array(
				'mak'       				=> $mak,
				'akun'       				=> $akun,
				'keterangan_lain'   => $keterangan_lain,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_id);
			$hasil = $this->db->update("z_spj", $data);
			if ($hasil)
			{
				Template::set_message('Mata Anggaran Berhasil Disesuaikan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/'.$redirect_link.'/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Mata Anggaran Gagal Disesuaikan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/'.$redirect_link.'/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		$list_akun['0'] = 'Pilih Akun';
		$query_akun = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE deleted = 0 ORDER BY akun")->result();
		foreach ($query_akun as $row) { $list_akun[$row->akun] = $row->akun.' - '.$row->nama; }
		Template::set('list_akun', $list_akun);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title', 'Penyesuaian Mata Anggaran');
		Template::render();
	}
	
	public function pengajuan_nonperjadin_verifikasi_manage()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$spj = $this->spj_non_model->get_non_spj($spj_non_id, 'ALL');
		Template::set('spj', $spj);
		
		if ($this->input->post('submit'))
		{
			$spj_non_id  	 	 = $this->input->post('spj_non_id');
			$akun  					 = $this->input->post('akun');
			$keterangan_lain = $this->input->post('keterangan_lain');
			
			$data = array(
				'akun'       				=> $akun,
				'keterangan_lain'   => $keterangan_lain,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_non_id);
			$hasil = $this->db->update("z_spj_non", $data);
			if ($hasil)
			{
				Template::set_message('Akun Berhasil Disesuaikan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('Akun Gagal Disesuaikan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('toolbar_title', 'Penyesuaian Akun');
		Template::render();
	}
	
	public function pengajuan_verifikasi_catatan_ppk()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$spj = $this->db->get()->row();
		Template::set('spj', $spj);
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi", false);
		$this->db->from("z_spj_pelaksana a");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_pelaksana_id);
		$this->db->order_by("a.sort_order");
		$spj_pelaksana = $this->db->get()->row();
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('spj_pelaksana_id', $spj_pelaksana_id);
		Template::set('toolbar_title', 'Tambahkan Catatan SPJ a.n <b class="fw800 fcorange">'.$spj_pelaksana->nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_verifikasi_narsum_catatan_ppk()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 2);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$spj = $this->db->get()->row();
		Template::set('spj', $spj);
		
		$spj_pelaksana = $this->spj_model->get_spj_pelaksana_narsum($spj_pelaksana_id);
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('spj_pelaksana_id', $spj_pelaksana_id);
		Template::set('toolbar_title', 'Tambahkan Catatan SPJ a.n <b class="fw800 fcorange">'.$spj_pelaksana->nama.'</b>');
		Template::render();
	}

	public function pengajuan_verifikasi_sk_catatan_ppk()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id        = base64_decode($this->uri->segment(4));
		$spj_sk_detail_id = base64_decode($this->uri->segment(5));
		
		$spj = $this->spj_sk_model->get_header($spj_sk_id);
		Template::set('spj', $spj);
		
		$spj_pelaksana = $this->spj_sk_detail_model->get_detail_row($spj_sk_detail_id);
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('spj_sk_detail_id', $spj_sk_detail_id);
		Template::set('toolbar_title', 'Tambahkan Catatan SPJ a.n <b class="fw800 fcorange">'.$spj_pelaksana->pegawai_nama.'</b>');
		Template::render();
	}

	public function pengajuan_verifikasi_panjer_catatan_ppk()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id           = base64_decode($this->uri->segment(4));
		$spj_panjer_pelaksana_id = base64_decode($this->uri->segment(5));
		
		$spj = $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		Template::set('spj', $spj);
		
		$spj_pelaksana = $this->spj_panjer_model->get_detail_pelaksana_row($spj_panjer_id, $spj_panjer_pelaksana_id);
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::set('spj_panjer_pelaksana_id', $spj_panjer_pelaksana_id);
		Template::set('toolbar_title', 'Tambahkan Catatan SPJ a.n <b class="fw800 fcorange">'.$spj_pelaksana->nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_kehadiran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id         = base64_decode($this->uri->segment(4));
		$spj_id              = base64_decode($this->uri->segment(5));
		$internal_auditor_id = base64_decode($this->uri->segment(6));
		$status              = base64_decode($this->uri->segment(7));
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_auditor_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'hadir'             => $status,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $internal_auditor_id);
			$hasil = $this->db->update("z_audit_internal_auditor", $data);
			if ($hasil)
			{
				Template::set_message('Kehadiran atas nama '.$cek->eksternal_nama.' berhasil di ubah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Data kehadiran pelaksana gagal diubah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		else
		{
			Template::set_message('Data pelaksana tidak tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('internal_auditor_id', $internal_auditor_id);
		Template::set('status', $status);
		Template::render();
	}
	
	public function pengajuan_pembayaran_catatan_bendahara()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$spj = $this->db->get()->row();
		Template::set('spj', $spj);
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi", false);
		$this->db->from("z_spj_pelaksana a");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_pelaksana_id);
		$this->db->order_by("a.sort_order");
		$spj_pelaksana = $this->db->get()->row();
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('spj_pelaksana_id', $spj_pelaksana_id);
		Template::set('toolbar_title', 'Tambahkan Catatan SPJ a.n <b class="fw800 fcorange">'.$spj_pelaksana->nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_pembayaran_narsum_catatan_bendahara()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 2);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$spj = $this->db->get()->row();
		Template::set('spj', $spj);
		
		$spj_pelaksana = $this->spj_model->get_spj_pelaksana_narsum($spj_pelaksana_id);
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('spj_pelaksana_id', $spj_pelaksana_id);
		Template::set('toolbar_title', 'Tambahkan Catatan SPJ a.n <b class="fw800 fcorange">'.$spj_pelaksana->nama.'</b>');
		Template::render();
	}

	public function pengajuan_pembayaran_sk_catatan_bendahara()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id        = base64_decode($this->uri->segment(4));
		$spj_sk_detail_id = base64_decode($this->uri->segment(5));

		$spj = $this->spj_sk_model->get_header($spj_sk_id);
		Template::set('spj', $spj);
		
		$spj_pelaksana = $this->spj_sk_detail_model->get_detail_row($spj_sk_detail_id);
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('spj_sk_detail_id', $spj_sk_detail_id);
		Template::set('toolbar_title', 'Tambahkan Catatan SPJ a.n <b class="fw800 fcorange">'.$spj_pelaksana->pegawai_nama.'</b>');
		Template::render();
	}

	public function pengajuan_pembayaran_panjer_catatan_bendahara()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id           = base64_decode($this->uri->segment(4));
		$spj_panjer_pelaksana_id = base64_decode($this->uri->segment(5));
		
		$spj = $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		Template::set('spj', $spj);
		
		$spj_pelaksana = $this->spj_panjer_model->get_detail_pelaksana_row($spj_panjer_id, $spj_panjer_pelaksana_id);
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::set('spj_panjer_pelaksana_id', $spj_panjer_pelaksana_id);
		Template::set('toolbar_title', 'Tambahkan Catatan SPJ a.n <b class="fw800 fcorange">'.$spj_pelaksana->nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_nonperjadin_catatan_ppk()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$spj = $this->spj_non_model->get_detail($spj_non_id);
		Template::set('spj', $spj);
		
		if ($this->input->post('submit'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$hasil       = $this->save_spj_nonperjadin_catatan();
			if ($hasil)
			{
				Template::set_message('Catatan Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('Catatan Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('toolbar_title', 'Tambahkan Catatan SPJ Non Perjadin a.n <b class="fw800 fcorange">'.$spj->pegawai_nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_nonperjadin_catatan_bendahara()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$spj = $this->spj_non_model->get_detail($spj_non_id);
		Template::set('spj', $spj);
		
		if ($this->input->post('submit'))
		{
			$spj_non_id  = $this->input->post('spj_non_id');
			$hasil       = $this->save_spj_nonperjadin_catatan();
			if ($hasil)
			{
				Template::set_message('Catatan Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
			else
			{
				Template::set_message('Catatan Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
			}
		}
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('toolbar_title', 'Tambahkan Catatan SPJ Non Perjadin a.n <b class="fw800 fcorange">'.$spj->pegawai_nama.'</b>');
		Template::render();
	}
	
	public function download_lampiran_pelaksana_zip()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id         = base64_decode($this->uri->segment(4));
		$spj_id              = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id    = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_surat_tugas");
		$this->db->where("internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_pelaksana_id);
		$spj_pelaksana = $this->db->get()->row();
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", "BUKTI SPJ");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$cek = $this->db->get()->result();
		if ($cek)
		{
			$this->load->library('zip');
			
			$lampiran_visum        = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $spj_pelaksana_id, 'VISUM');
			$lampiran_transportasi = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $spj_pelaksana_id, '1');
			$lampiran_penginapan   = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $spj_pelaksana_id, '3');
			$lampiran_representasi = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $spj_pelaksana_id, '4');
			$lampiran_uangmuka     = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $spj_pelaksana_id, '5');
			$lampiran_all          = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $spj_pelaksana_id, 'ALL');
			
			if ($lampiran_visum)
			{
				foreach ($lampiran_visum as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					$this->zip->read_file($filepath, 'VISUM/'.$row->file_pendukung);
				}
			}
			
			if ($lampiran_transportasi)
			{
				foreach ($lampiran_transportasi as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					$this->zip->read_file($filepath, 'TRANSPORTASI/'.$row->file_pendukung);
				}
			}
			
			if ($lampiran_penginapan)
			{
				foreach ($lampiran_penginapan as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					$this->zip->read_file($filepath, 'PENGINAPAN/'.$row->file_pendukung);
				}
			}
			
			if ($lampiran_representasi)
			{
				foreach ($lampiran_representasi as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					$this->zip->read_file($filepath, 'REPRESENTASI/'.$row->file_pendukung);
				}
			}
			
			if ($lampiran_uangmuka)
			{
				foreach ($lampiran_uangmuka as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					$this->zip->read_file($filepath, 'UANG MUKA/'.$row->file_pendukung);
				}
			}
			
			if ($lampiran_all)
			{
				foreach ($lampiran_all as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
					$this->zip->read_file($filepath, 'LAIN-LAIN/'.$row->file_pendukung);
				}
			}
			
			// Download
			$filename = "Lampiran SPJ an ".$spj_pelaksana->nama." - ".$surat_tugas->nomor.".zip";
			$this->zip->download($filename);
		}
		else
		{
			Template::set_message('Lampiran SPJ atas nama '.$spj_pelaksana->nama.' tidak tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
	}
	
	public function pengajuan_ubah_anggaran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id         = base64_decode($this->uri->segment(4));
		$spj_id              = base64_decode($this->uri->segment(5));
		$internal_auditor_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("id", $internal_auditor_id);
		$pelaksana = $this->db->get()->row();
		Template::set('pelaksana', $pelaksana);
		
		if ($this->input->post('submit'))
		{
			$internal_auditor_id = $this->input->post('internal_auditor_id');
			$internal_id         = $this->input->post('internal_id');
			$spj_id              = $this->input->post('spj_id');
			$sppd_anggaran       = $this->input->post('sppd_anggaran');
			
			$data = array(
				'sppd_anggaran'     => $sppd_anggaran,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $internal_auditor_id);
			$hasil = $this->db->update("z_audit_internal_auditor", $data);
			if ($hasil)
			{
				Template::set_message('Anggaran pelaksana berhasil diubah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Anggaran pelaksana gagal diubah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		$list_sppd_anggaran = array(
			'' => 'Pilih Anggaran',
			'1' => 'ANGGARAN ITJEN - PERJADIN',
			'2' => 'ANGGARAN ITJEN - NON PERJADIN',
			'3' => 'ANGGARAN NON ITJEN',
			'4' => 'TANPA ANGGARAN'
		);
		Template::set('list_sppd_anggaran', $list_sppd_anggaran);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('internal_auditor_id', $internal_auditor_id);
		Template::set('toolbar_title', 'Form Perubahan Anggaran');
		Template::render();
	}
	
	public function pengajuan_signature_pelaksana()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$spj = $this->spj_model->get_spj($spj_id, 1);
		Template::set('spj', $spj);
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.signature", false);
		$this->db->from("z_spj_pelaksana a");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_manajemen_auditor g","a.auditor_id = g.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_pelaksana_id);
		$this->db->order_by("a.sort_order");
		$spj_pelaksana = $this->db->get()->row();
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('spj_pelaksana_id', $spj_pelaksana_id);
		Template::set('toolbar_title', 'Tanda Tangan Digital a.n <b class="fw800 fcorange">'.$spj_pelaksana->nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_signature_pelaksana_narsum()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$spj = $this->spj_model->get_spj($spj_id, 2);
		Template::set('spj', $spj);
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$this->db->select("a.*", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_pelaksana_id);
		$spj_pelaksana = $this->db->get()->row();
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('spj_pelaksana_id', $spj_pelaksana_id);
		Template::set('toolbar_title', 'Tanda Tangan Digital a.n <b class="fw800 fcorange">'.$spj_pelaksana->nama.'</b>');
		Template::render();
	}

	public function pengajuan_signature_pelaksana_panjer()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      		 = base64_decode($this->uri->segment(4));
		$spj_panjer_id           = base64_decode($this->uri->segment(5));
		$spj_panjer_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$spj   		   = $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		$spj_pelaksana = $this->spj_panjer_model->get_detail_pelaksana_row($spj_panjer_id, $spj_panjer_pelaksana_id);
		$users 		   = $this->spj_model->get_data_users($this->auth->user_id());
		Template::set('spj', $spj);
		Template::set('spj_pelaksana', $spj_pelaksana);
		Template::set('users', $users);
	
		Template::set('internal_id', $internal_id);
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::set('spj_panjer_pelaksana_id', $spj_panjer_pelaksana_id);
		Template::set('toolbar_title', 'Tanda Tangan Digital a.n <b class="fw800 fcorange">'.$spj_pelaksana->nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_signature_pic_bukti()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));
		$spj_id      = base64_decode($this->uri->segment(5));
		$users_id    = base64_decode($this->uri->segment(6));
		
		$spj = $this->spj_model->get_spj($spj_id, 1);
		Template::set('spj', $spj);
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("users_id !=", 0);
		$this->db->where("users_id", $users_id);
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::set('users_id', $users_id);
		Template::set('toolbar_title', 'Tanda Tangan Digital a.n <b class="fw800 fcorange">'.$users->nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_nonperjadin_signature_pic_bukti()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		$users_id   = base64_decode($this->uri->segment(5));
		
		$spj = $this->spj_non_model->get_non_spj($spj_non_id, 'ALL');
		Template::set('spj', $spj);
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("users_id !=", 0);
		$this->db->where("users_id", $users_id);
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('users_id', $users_id);
		Template::set('toolbar_title', 'Tanda Tangan Digital a.n <b class="fw800 fcorange">'.$users->nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_nonperjadin_signature()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$spj = $this->spj_non_model->get_non_spj($spj_non_id, 'ALL');
		Template::set('spj', $spj);
		
		$users = $this->spj_non_model->get_user_pegawai($this->auth->user_id());
		Template::set('users', $users);
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('toolbar_title', 'Tanda Tangan Digital a.n <b class="fw800 fcorange">'.$spj->pegawai_nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_nonperjadin_signature_penerima()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$spj = $this->spj_non_model->get_non_spj($spj_non_id, 'ALL');
		Template::set('spj', $spj);
		
		$users = $this->spj_non_model->get_user_pegawai($this->auth->user_id());
		Template::set('users', $users);
		
		Template::set('spj_non_id', $spj_non_id);
		Template::set('toolbar_title', 'Tanda Tangan Digital a.n <b class="fw800 fcorange">'.$spj->ttd_nama_penerima.'</b>');
		Template::render();
	}

	public function pengajuan_signature_pelaksana_sk()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$sk_master_id     = base64_decode($this->uri->segment(4));
		$spj_sk_id        = base64_decode($this->uri->segment(5));
		$spj_sk_detail_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$header       = $this->spj_sk_model->get_header($spj_sk_id);
		Template::set('header', $header);
		
		// Detail Pelaksana
		$spj_pelaksana = $this->spj_sk_detail_model->get_detail_row($spj_sk_detail_id);
		Template::set('spj_pelaksana', $spj_pelaksana);
		
		Template::set('sk_master_id', $sk_master_id);
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('spj_sk_detail_id', $spj_sk_detail_id);
		Template::set('toolbar_title', 'Tanda Tangan Digital a.n <b class="fw800 fcorange">'.$spj_pelaksana->pegawai_nama.'</b>');
		Template::render();
	}
	
	public function pengajuan_hapus()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id  = base64_decode($this->uri->segment(4));
		$spj_id       = base64_decode($this->uri->segment(5));
		$pelaksana_id = base64_decode($this->uri->segment(6));
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("id", $pelaksana_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data_pelaksana = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $pelaksana_id);
			$this->db->update("z_spj_pelaksana", $data_pelaksana);
			
			// Cek dulu pelaksana detail
			$this->db->select("*", false);
			$this->db->from("z_spj_pelaksana_detail	");
			$this->db->where("deleted", 0);
			$this->db->where("spj_id", $spj_id);
			$this->db->where("spj_pelaksana_id", $pelaksana_id);
			$this->db->where("internal_id", $internal_id);
			$cek_pelaksana_detail = $this->db->get()->result();
			if ($cek_pelaksana_detail)
			{
				foreach ($cek_pelaksana_detail as $row)
				{
					$data_pelaksana_detail = array(
						'deleted'           => 1,
						'modified_by'       => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on'       => date('Y-m-d H:i:s', time())
					);
					$this->db->where("id", $row->id);
					$this->db->update("z_spj_pelaksana_detail", $data_pelaksana_detail);
				}
			}
			
			// Cek dulu lampiran
			$this->db->select("*", false);
			$this->db->from("z_spj_lampiran");
			$this->db->where("deleted", 0);
			$this->db->where("spj_id", $spj_id);
			$this->db->where("spj_pelaksana_id", $pelaksana_id);
			$this->db->where("internal_id", $internal_id);
			$cek_lampiran = $this->db->get()->result();
			if ($cek_lampiran)
			{
				foreach ($cek_lampiran as $row)
				{
					$data_lampiran = array(
						'deleted'           => 1,
						'modified_by'       => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on'       => date('Y-m-d H:i:s', time())
					);
					$this->db->where("id", $row->id);
					$this->db->update("z_spj_lampiran", $data_lampiran);
					
					
					// $dir = './uploads/lampiran/espj/' . $cek->file_pendukung;
					// unlink($dir);
				}
			}
			
			Template::set_message('Berhasil Menghapus SPJ atas nama '.$cek->nama, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus SPJ, dikarenakan data tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
	}
	
	public function pengajuan_narsum_hapus()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id  = base64_decode($this->uri->segment(4));
		$spj_id       = base64_decode($this->uri->segment(5));
		$pelaksana_id = base64_decode($this->uri->segment(6));
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_narsum");
		$this->db->where("deleted", 0);
		$this->db->where("id", $pelaksana_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data_pelaksana = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $pelaksana_id);
			$this->db->update("z_spj_pelaksana_narsum", $data_pelaksana);
			
			Template::set_message('Berhasil Menghapus SPJ atas nama '.$cek->nama, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus SPJ, dikarenakan data tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
	}

	public function pengajuan_panjer_hapus()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id  			 = base64_decode($this->uri->segment(4));
		$spj_panjer_id       	 = base64_decode($this->uri->segment(5));
		$spj_panjer_pelaksana_id = base64_decode($this->uri->segment(6));
		$this->db->select("*", false);
		$this->db->from("z_spj_panjer_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_panjer_pelaksana_id);
		$cek = $this->db->get()->row();
		if ($cek) {
			$data_pelaksana = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_panjer_pelaksana_id);
			$this->db->update("z_spj_panjer_pelaksana", $data_pelaksana);

			$this->db->select("*", false);
			$this->db->from("z_spj_panjer_pelaksana_detail");
			$this->db->where("deleted", 0);
			$this->db->where("spj_panjer_id", $spj_panjer_id);
			$this->db->where("spj_panjer_pelaksana_id", $spj_panjer_pelaksana_id);
			$cek_detail = $this->db->get()->row();
			if ($cek_detail)
			{
				$this->db->where("deleted", 0);
				$this->db->where("spj_panjer_id", $spj_panjer_id);
				$this->db->where("spj_panjer_pelaksana_id", $spj_panjer_pelaksana_id);
				$this->db->update("z_spj_panjer_pelaksana_detail", $data_pelaksana);
			}
			
			Template::set_message('Berhasil Menghapus SPJ atas nama '.$cek->nama, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus SPJ, dikarenakan data tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
		}
	}
	
	public function pengajuan_hapus_lampiran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id  = base64_decode($this->uri->segment(4));
		$spj_id       = base64_decode($this->uri->segment(5));
		$pelaksana_id = base64_decode($this->uri->segment(6));
		$lampiran_id  = base64_decode($this->uri->segment(7));
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $lampiran_id);
			$this->db->update("z_spj_lampiran", $data);
			
			$dir = './uploads/lampiran/espj/' . $cek->file_pendukung;
			unlink($dir);
			
			Template::set_message('Berhasil Menghapus Bukti SPJ', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_upload/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus Bukti SPJ, dikarenakan bukti tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_upload/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id));
		}
	}
	
	public function pengajuan_hapus_bukti()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id  = base64_decode($this->uri->segment(4));
		$spj_id       = base64_decode($this->uri->segment(5));
		$lampiran_id  = base64_decode($this->uri->segment(6));
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $lampiran_id);
			$this->db->update("z_spj_lampiran", $data);
			
			$dir = './uploads/lampiran/espj/' . $cek->file_pendukung;
			unlink($dir);
			
			Template::set_message('Berhasil Menghapus Bukti Lampiran', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus Bukti Lampiran, dikarenakan bukti tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
	}
	
	public function pengajuan_narsum_hapus_bukti()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id  = base64_decode($this->uri->segment(4));
		$spj_id       = base64_decode($this->uri->segment(5));
		$lampiran_id  = base64_decode($this->uri->segment(6));
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $lampiran_id);
			$this->db->update("z_spj_lampiran", $data);
			
			$dir = './uploads/lampiran/espj/' . $cek->file_pendukung;
			unlink($dir);
			
			Template::set_message('Berhasil Menghapus Bukti Lampiran', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus Bukti Lampiran, dikarenakan bukti tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
	}
	
	public function pengajuan_nonperjadin_hapus_bukti()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_non_id  = base64_decode($this->uri->segment(4));
		$lampiran_id = base64_decode($this->uri->segment(5));
		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $lampiran_id);
			$this->db->update("z_spj_non_lampiran", $data);
			
			$dir = './uploads/lampiran/espj/' . $cek->file_pendukung;
			unlink($dir);
			
			Template::set_message('Berhasil Menghapus Bukti Lampiran', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus Bukti Lampiran, dikarenakan bukti tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
		}
	}

	public function pengajuan_belanja_hapus_bukti()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id = base64_decode($this->uri->segment(4));
		$lampiran_id    = base64_decode($this->uri->segment(5));
		$this->db->select("*", false);
		$this->db->from("z_spj_belanja_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $lampiran_id);
			$this->db->update("z_spj_belanja_lampiran", $data);
			
			$dir = './uploads/lampiran/espj/' . $cek->file_pendukung;
			unlink($dir);
			
			Template::set_message('Berhasil Menghapus Bukti Lampiran', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus Bukti Lampiran, dikarenakan bukti tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_belanja_review/'.base64_encode($spj_belanja_id));
		}
	}

	public function pengajuan_kontraktual_hapus_bukti()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_kontraktual_id = base64_decode($this->uri->segment(4));
		$lampiran_id        = base64_decode($this->uri->segment(5));
		$this->db->select("*", false);
		$this->db->from("z_spj_kontraktual_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $lampiran_id);
			$this->db->update("z_spj_kontraktual_lampiran", $data);
			
			$dir = './uploads/lampiran/espj/' . $cek->file_pendukung;
			unlink($dir);
			
			Template::set_message('Berhasil Menghapus Bukti Lampiran', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_kontraktual_review/'.base64_encode($spj_kontraktual_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus Bukti Lampiran, dikarenakan bukti tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_kontraktual_review/'.base64_encode($spj_kontraktual_id));
		}
	}

	public function pengajuan_sk_hapus_bukti()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id   = base64_decode($this->uri->segment(4));
		$lampiran_id = base64_decode($this->uri->segment(5));
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $lampiran_id);
			$this->db->update("z_spj_sk_lampiran", $data);
			
			$dir = './uploads/lampiran/espj/' . $cek->file_pendukung;
			unlink($dir);
			
			Template::set_message('Berhasil Menghapus Bukti Lampiran', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus Bukti Lampiran, dikarenakan bukti tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
		}
	}

	public function pengajuan_panjer_hapus_bukti()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id = base64_decode($this->uri->segment(4));
		$lampiran_id   = base64_decode($this->uri->segment(5));
		$this->db->select("*", false);
		$this->db->from("z_spj_panjer_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $lampiran_id);
			$this->db->update("z_spj_panjer_lampiran", $data);
			
			$dir = './uploads/lampiran/espj/' . $cek->file_pendukung;
			unlink($dir);
			
			Template::set_message('Berhasil Menghapus Bukti Lampiran', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
		}
		else
		{
			Template::set_message('Gagal Menghapus Bukti Lampiran, dikarenakan bukti tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
		}
	}
	
	public function pengajuan_cetak_single()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$header = $this->db->get()->row();
		$data['header'] = $header;
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		$data['detail'] = $detail;
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as kabkota_berangkat, h.nama as negara_nama, i.signature as ttd_pelaksana, x.sppd_pengeluaran, x.sppd_verifikasi, x.kategori as kategori_pelaksana", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id","LEFT");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","x.asal_kabkota_id = g.id","LEFT");
		$this->db->join("z_parameter_satker_negara h","d.negara_id = h.id","LEFT");
		$this->db->join("z_manajemen_auditor i","a.auditor_id = i.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_pelaksana_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana = $this->db->get()->row();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		if ($detail_pelaksana->ttd == 1)
		{
			if ($detail_pelaksana->kategori_pelaksana == 'INTERNAL')
			{
				$signature_pelaksana = $detail_pelaksana->ttd_pelaksana;
			}
			else
			{
				$signature_pelaksana = $detail_pelaksana->ttd_img;
			}
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;
		
		$this->db->select("SUM(total) as total_pengajuan", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("sbm_kategori_id !=", 5);
		$biaya_pengajuan = $this->db->get()->row();
		$data['biaya_pengajuan'] = $biaya_pengajuan;
		
		$transportasi            = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 1);
		$harian                  = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 2);
		$penginapan              = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 3);
		$representasi            = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 4);
		$uangmuka                = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 5);
		$riil                    = $this->spj_model->get_biaya_spj_riil($spj_id, $spj_pelaksana_id);
		$kuitansi                = $this->spj_model->get_biaya_spj_kuitansi($spj_id, $spj_pelaksana_id);
		$kuitansi_result         = $this->spj_model->get_biaya_spj_kuitansi_result($spj_id, $spj_pelaksana_id);
		$data['transportasi']    = $transportasi;
		$data['harian']          = $harian;
		$data['penginapan']      = $penginapan;
		$data['representasi']    = $representasi;
		$data['uangmuka']        = $uangmuka;
		$data['riil']            = $riil;
		$data['kuitansi']        = $kuitansi;
		$data['kuitansi_result'] = $kuitansi_result;
		
		$data_ppk = $this->spj_model->get_data_pegawai($header->ppk_id);
		$data_bendahara = $this->spj_model->get_data_pegawai($header->bendahara_id);
		$data['data_ppk'] = $data_ppk;
		$data['data_bendahara'] = $data_bendahara;
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor_detail");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_auditor_id", $detail_pelaksana->internal_auditor_id);
		$this->db->group_by("tanggal");
		$this->db->order_by("tanggal", "ASC");
		$detail_tanggal = $this->db->get()->result();
		$data['detail_tanggal'] = $detail_tanggal;
		
		if ($detail_tanggal)
		{
			$tgl1                = $detail_tanggal[0]->tanggal;
			$tgl2                = end($detail_tanggal)->tanggal;
			$data['start_date']  = $tgl1;
			$data['end_date']    = $tgl2;
			$data['jumlah_hari'] = COUNT($detail_tanggal);
		}
		else
		{
			$tgl1 = new DateTime($detail->start_date);
			$tgl2 = new DateTime($detail->end_date);
			$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
			$data['start_date']  = $detail->start_date;
			$data['end_date']    = $detail->end_date;
			$data['jumlah_hari'] = $jumlah_hari;
		}
		
		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}
		
		if ($detail_pelaksana->sppd_verifikasi == 1)
		{
			$data['signature_ppk_spd'] = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk_spd'] = null;
		}
		
		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}
		
		$data['internal_id']   = $internal_id;
		$data['spj_id']        = $spj_id;
		$data['toolbar_title'] = 'Pengajuan SPJ a.n '.$detail_pelaksana->nama.'';
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_pdf_single', $data, true);
		$this->pdf->createPDF($html, 'Cetak Pengajuan SPJ', false, 'A4', 'portrait');
	}
	
	public function pengajuan_narsum_cetak_single()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$header = $this->spj_model->get_spj($spj_id, 2);
		$data['header'] = $header;
		
		$detail = $this->spj_model->get_detail_penugasan($internal_id);
		$data['detail'] = $detail;
		
		$this->db->select("a.*, b.sppd_pengeluaran, b.sppd_verifikasi, c.pangkat, c.golongan, c.header as golongan_header", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_golongan_pangkat c","a.pangkat_golongan_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_pelaksana_id);
		$detail_pelaksana = $this->db->get()->row();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		if ($detail_pelaksana->ttd == 1)
		{
			$signature_pelaksana = $detail_pelaksana->ttd_img;
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;
		
		$data_ppk 		= $this->spj_model->get_data_pegawai($header->ppk_id);
		$data_bendahara = $this->spj_model->get_data_pegawai($header->bendahara_id);
		$data['data_ppk'] = $data_ppk;
		$data['data_bendahara'] = $data_bendahara;
		
		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}
		
		if ($detail_pelaksana->sppd_verifikasi == 1)
		{
			$data['signature_ppk_spd'] = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk_spd'] = null;
		}
		
		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}
		
		$data['internal_id']   = $internal_id;
		$data['spj_id']        = $spj_id;
		$data['toolbar_title'] = 'Pengajuan SPJ a.n '.$detail_pelaksana->nama.'';
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_narsum_pdf_single', $data, true);
		$this->pdf->createPDF($html, 'Cetak Pengajuan SPJ', false, 'A4', 'portrait');
	}

	public function pengajuan_panjer_cetak_single()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      		 = base64_decode($this->uri->segment(4));
		$spj_panjer_id	  		 = base64_decode($this->uri->segment(5));
		$spj_panjer_pelaksana_id = base64_decode($this->uri->segment(6));

		$header    		= $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		$data['header'] = $header;
		
		$detail    		= $this->spj_model->get_detail_penugasan2($internal_id);
		$data['detail'] = $detail;

		$detail_pelaksana 		  = $this->spj_panjer_model->get_detail_pelaksana_row($spj_panjer_id, $spj_panjer_pelaksana_id);
		$data['detail_pelaksana'] = $detail_pelaksana;

		$transportasi = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 1, 'ALL', 'ALL');
		$uang_harian  = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 2, 'ALL', 'ALL');
		$penginapan   = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 3, 'ALL', 'ALL');
		$lain         = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 7, 'ALL', 'ALL');
		if ($detail_pelaksana->nominal_ppk > 0) {
			$total    = $detail_pelaksana->nominal_ppk;
		} else {
			$total    = $transportasi->sub_total + $uang_harian->sub_total + $penginapan->sub_total + $lain->sub_total;
		}
		$data['total'] = $total;
		
		if ($detail_pelaksana->ttd == 1)
		{
			$signature_pelaksana = $detail_pelaksana->ttd_img;
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;
		
		$data_ppk 		= $this->spj_model->get_data_pegawai($header->ppk_id);
		$data_bendahara = $this->spj_model->get_data_pegawai($header->bendahara_id);
		$data_pic 		= $this->spj_model->get_data_pegawai($header->pic_id);
		$data['data_ppk'] = $data_ppk;
		$data['data_bendahara'] = $data_bendahara;
		$data['data_pic'] = $data_pic;
		
		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}
		
		if ($detail_pelaksana->sppd_verifikasi == 1)
		{
			$data['signature_ppk_spd'] = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk_spd'] = null;
		}
		
		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}
		
		$data['internal_id']   = $internal_id;
		$data['spj_panjer_id'] = $spj_panjer_id;
		$data['toolbar_title'] = 'Pengajuan SPJ Uang Muka a.n '.$detail_pelaksana->nama.'';
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_panjer_pdf_single', $data, true);
		$this->pdf->createPDF($html, 'Cetak Pengajuan SPJ Uang Muka', false, 'A4', 'portrait');
	}
	
	public function pengajuan_cetak_all()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as kabkota_berangkat, x.sppd_pengeluaran", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id AND x.deleted = 0");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","x.asal_kabkota_id = g.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->order_by("a.sort_order");
		// $this->db->limit(20);
		$detail_pelaksana = $this->db->get()->result();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		if ($this->input->post('submit'))
		{
			$internal_id      = $this->input->post('internal_id');
			$spj_id           = $this->input->post('spj_id');
			$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
			$download         = $this->input->post('download');
			if (COUNT($spj_pelaksana_id) > 0)
			{
				for ($i=0; $i < COUNT($spj_pelaksana_id); $i++)
				{
					if ($download[$i] == 1)
					{
						$arr_pelaksana[] = $spj_pelaksana_id[$i];
					}
				}
				$list_pelaksana_id = implode("','",$arr_pelaksana);
				
				$this->db->select("*", false);
				$this->db->from("z_spj");
				$this->db->where("kategori", 1);
				$this->db->where("deleted", 0);
				$this->db->where("id", $spj_id);
				$header = $this->db->get()->row();
				$data['header'] = $header;
				
				$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
				$this->db->from("z_audit_internal a");
				$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
				$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
				$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
				$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
				$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
				$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
				$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
				$this->db->where("a.deleted", 0);
				$this->db->where("a.id", $internal_id);
				$this->db->group_by("a.id");
				$detail = $this->db->get()->row();
				$data['detail'] = $detail;
				
				$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as kabkota_berangkat, h.nama as negara_nama, x.sppd_pengeluaran, x.sppd_verifikasi", false);
				$this->db->from("z_spj_pelaksana a");
				$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id","LEFT");
				$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
				$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
				$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
				$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
				$this->db->join("z_parameter_satker_kabkota g","x.asal_kabkota_id = g.id","LEFT");
				$this->db->join("z_parameter_satker_negara h","d.negara_id = h.id","LEFT");
				$this->db->where("a.deleted", 0);
				$this->db->where("a.internal_id", $internal_id);
				$this->db->where("a.spj_id", $spj_id);
				$this->db->where("a.id IN('$list_pelaksana_id')");
				$this->db->order_by("a.sort_order");
				$detail_pelaksana = $this->db->get()->result();
				$data['detail_pelaksana'] = $detail_pelaksana;
				
				$this->db->select("*", false);
				$this->db->from("z_manajemen_auditor");
				$this->db->where("deleted", 0);
				$this->db->where("id", $header->ppk_id);
				$data_ppk = $this->db->get()->row();
				$data['data_ppk'] = $data_ppk;
				
				$this->db->select("*", false);
				$this->db->from("z_manajemen_auditor");
				$this->db->where("deleted", 0);
				$this->db->where("id", $header->bendahara_id);
				$data_bendahara = $this->db->get()->row();
				$data['data_bendahara'] = $data_bendahara;
				
				if ($header->status == 3 || $header->status == 5 || $header->status == 6)
				{
					$data['signature_ppk'] = $data_ppk->signature;
				}
				else
				{
					$data['signature_ppk'] = null;
				}
				
				if ($header->status == 5 || $header->status == 6)
				{
					$data['signature_bendahara'] = $data_bendahara->signature;
				}
				else
				{
					$data['signature_bendahara'] = null;
				}
				
				$nama_file             = explode('/', $detail->nomor_st)[0].'-SPD-IJ-KEMENTRANS-'.$detail->tahun;
				$data['internal_id']   = $internal_id;
				$data['spj_id']        = $spj_id;
				$data['toolbar_title'] = 'Pengajuan SPJ ALL PDF';
				$this->load->library('pdf');
				$html = $this->load->view('transaksi/pengajuan_pdf_all', $data, true);
				$this->pdf->createPDF($html, $nama_file, true, 'A4', 'portrait');
			}
			else
			{
				Template::set_message('Silahkan pilih pelaksana terlebih dahulu sebelum mendownload SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('data', $data);
		Template::set_view('transaksi/pengajuan_pdf_list');
		Template::set('toolbar_title', 'Download SPJ Pelaksana Tugas');
		Template::render();
	}
	
	public function pengajuan_narsum_cetak_all()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$detail_pelaksana = $this->spj_model->get_detail_pelaksana_narsum($spj_id);
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		if ($this->input->post('submit'))
		{
			$internal_id      = $this->input->post('internal_id');
			$spj_id           = $this->input->post('spj_id');
			$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
			$download         = $this->input->post('download');
			if (COUNT($spj_pelaksana_id) > 0)
			{
				for ($i=0; $i < COUNT($spj_pelaksana_id); $i++)
				{
					if ($download[$i] == 1)
					{
						$arr_pelaksana[] = $spj_pelaksana_id[$i];
					}
				}
				$list_pelaksana_id = implode("','",$arr_pelaksana);
				
				$header = $this->spj_model->get_spj($spj_id, 2);
				$data['header'] = $header;
				
				$this->db->select("a.*, b.sppd_pengeluaran, b.sppd_verifikasi, c.pangkat, c.golongan, c.header as golongan_header", false);
				$this->db->from("z_spj_pelaksana_narsum a");
				$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0","LEFT");
				$this->db->join("z_parameter_pegawai_golongan_pangkat c","a.pangkat_golongan_id = c.id AND c.deleted = 0","LEFT");
				$this->db->where("a.deleted", 0);
				$this->db->where("a.id IN('$list_pelaksana_id')");
				$detail_pelaksana = $this->db->get()->result();
				$data['detail_pelaksana'] = $detail_pelaksana;
				
				$detail = $this->spj_model->get_detail_penugasan($internal_id);
				$data['detail'] = $detail;
				
				$data_ppk 			    = $this->spj_model->get_data_pegawai($header->ppk_id);
				$data_bendahara 	    = $this->spj_model->get_data_pegawai($header->bendahara_id);
				$data['data_ppk'] 	    = $data_ppk;
				$data['data_bendahara'] = $data_bendahara;
				
				if ($header->status == 3 || $header->status == 5 || $header->status == 6)
				{
					$data['signature_ppk']     = $data_ppk->signature;
				}
				else
				{
					$data['signature_ppk']     = null;
				}
				
				if ($detail_pelaksana->sppd_verifikasi == 1)
				{
					$data['signature_ppk_spd'] = $data_ppk->signature;
				}
				else
				{
					$data['signature_ppk_spd'] = null;
				}
				
				if ($header->status == 5 || $header->status == 6)
				{
					$data['signature_bendahara'] = $data_bendahara->signature;
				}
				else
				{
					$data['signature_bendahara'] = null;
				}
				
				$nama_file             = explode('/', $detail->nomor_st)[0].'-SPD-IJ-KEMENTRANS-'.$detail->tahun;
				$data['internal_id']   = $internal_id;
				$data['spj_id']        = $spj_id;
				$data['toolbar_title'] = 'Pengajuan SPJ Narsum ALL PDF';
				$this->load->library('pdf');
				$html = $this->load->view('transaksi/pengajuan_narsum_pdf_all', $data, true);
				$this->pdf->createPDF($html, $nama_file, true, 'A4', 'portrait');
			}
			else
			{
				Template::set_message('Silahkan pilih pelaksana terlebih dahulu sebelum mendownload SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('data', $data);
		Template::set_view('transaksi/pengajuan_pdf_list');
		Template::set('toolbar_title', 'Download SPJ Pelaksana Tugas');
		Template::render();
	}

	public function pengajuan_sk_cetak_all()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$sk_master_id = base64_decode($this->uri->segment(4));
		$spj_sk_id    = base64_decode($this->uri->segment(5));
		
		$data['master']           = $this->spj_sk_master_model->get_header_detail($sk_master_id);
		$data['pelaksana']        = $this->spj_sk_master_model->get_pelaksana_list($sk_master_id);
		$data['header']           = $this->spj_sk_model->get_header($spj_sk_id);
		$data['detail_pelaksana'] = $this->spj_sk_detail_model->get_list($spj_sk_id, 'ALL', 'ALL', 'ALL');
		$bulan 					  = getRangeBulanTahun($data['header']->periode_awal, $data['header']->periode_akhir);

		$data_ppk 			    = $this->spj_model->get_data_pegawai($data['header']->ppk_id);
		$data_bendahara 	    = $this->spj_model->get_data_pegawai($data['header']->bendahara_id);
		$data['data_ppk'] 	    = $data_ppk;
		$data['data_bendahara'] = $data_bendahara;
		
		$nama_file             = 'HONOR SK TIM '.$data['master']->uraian;
		$data['sk_master_id']  = $sk_master_id;
		$data['spj_sk_id']     = $spj_sk_id;
		$data['bulan']         = $bulan;
		$data['toolbar_title'] = $nama_file;
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_sk_pdf', $data, true);

		$dompdf = new Dompdf();
    	$dompdf->loadHtml($html);
		$dompdf->set_option('isFontSubsettingEnabled', true);
		$dompdf->set_option('isHtml5ParserEnabled', true);
        $dompdf->set_option('isRemoteEnabled', true);
		$dompdf->render();
		$this->pdf->createPDF($html, $nama_file, false, 'A4', 'portrait');
	}
	
	public function download_lampiran_all_pelaksana_zip()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as kabkota_berangkat, x.sppd_pengeluaran", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id AND x.deleted = 0");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","x.asal_kabkota_id = g.id","LEFT");
		// $this->db->join("z_spj_lampiran h","a.id = h.spj_pelaksana_id AND h.deleted = 0 AND h.kategori = 'BUKTI SPJ'");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->order_by("a.sort_order");
		$this->db->group_by("a.id");
		$detail_pelaksana = $this->db->get()->result();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		if ($this->input->post('submit'))
		{
			$this->load->library('zip');

			$internal_id      = $this->input->post('internal_id');
			$spj_id           = $this->input->post('spj_id');
			$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
			$download         = $this->input->post('download');
			if (COUNT($spj_pelaksana_id) > 0)
			{
				for ($i=0; $i < COUNT($spj_pelaksana_id); $i++)
				{
					if ($download[$i] == 1)
					{
						$arr_pelaksana[] = $spj_pelaksana_id[$i];
					}
				}
				$list_pelaksana_id = implode("','",$arr_pelaksana);
				
				$this->db->select("*", false);
				$this->db->from("z_spj");
				$this->db->where("kategori", 1);
				$this->db->where("deleted", 0);
				$this->db->where("id", $spj_id);
				$header = $this->db->get()->row();
				
				$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
				$this->db->from("z_audit_internal a");
				$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
				$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
				$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
				$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
				$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
				$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
				$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
				$this->db->where("a.deleted", 0);
				$this->db->where("a.id", $internal_id);
				$this->db->group_by("a.id");
				$detail = $this->db->get()->row();
				
				$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as kabkota_berangkat, x.sppd_pengeluaran, x.sppd_verifikasi", false);
				$this->db->from("z_spj_pelaksana a");
				$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id","LEFT");
				$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
				$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
				$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
				$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
				$this->db->join("z_parameter_satker_kabkota g","x.asal_kabkota_id = g.id","LEFT");
				$this->db->where("a.deleted", 0);
				$this->db->where("a.internal_id", $internal_id);
				$this->db->where("a.spj_id", $spj_id);
				$this->db->where("a.id IN('$list_pelaksana_id')");
				$this->db->order_by("a.sort_order");
				$detail_pelaksana = $this->db->get()->result();

				// EXCEL
				$PerjadinPegawai = $this->pengajuan_cetak_all_excel($internal_id, $spj_id);
				$this->zip->read_file($PerjadinPegawai['path_file'], $PerjadinPegawai['nama_file']);
				unlink($PerjadinPegawai['path_file']);

				// PDF
				$PengajuanSPJ = $this->pengajuan_cetak_all_pdf($internal_id, $spj_id);
				$this->zip->read_file($PengajuanSPJ['path_file'], $PengajuanSPJ['nama_file']);
				unlink($PengajuanSPJ['path_file']);

				$NominatifSPJ = $this->pengajuan_cetak_nominatif_pdf($internal_id, $spj_id);
				$this->zip->read_file($NominatifSPJ['path_file'], $NominatifSPJ['nama_file']);
				unlink($NominatifSPJ['path_file']);

				$VisumSPJ 	  = $this->pengajuan_cetak_visum_pdf($internal_id, $spj_id);
				$this->zip->read_file($VisumSPJ['path_file'], $VisumSPJ['nama_file']);
				unlink($VisumSPJ['path_file']);

				// Lampiran
				$detail_laporan      = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
				$lampiran_visum_all  = $this->spj_model->get_bukti_visum_pelaksana($internal_id, $spj_id, 'ALL');
				$lampiran_pembayaran = $this->spj_model->get_lampiran_spj($internal_id, $spj_id, 'PEMBAYARAN SPJ');
				$lampiran_kuitansi   = $this->spj_model->get_lampiran_spj($internal_id, $spj_id, 'KUITANSI SPJ');
				$lampiran_pajak      = $this->spj_model->get_lampiran_spj($internal_id, $spj_id, 'BUKTI PAJAK');
				$lampiran_spby       = $this->spj_model->get_lampiran_spj($internal_id, $spj_id, 'BUKTI SPBY');

				$lampiran_spby2      = $this->spby_model->get_list('PERJADIN', $spj_id);
				$lampiran_spm        = $this->spm_model->get_list('PERJADIN', $spj_id);
				$lampiran_sp2d       = $this->sp2d_model->get_list('PERJADIN', $spj_id);
				$lampiran_spp        = $this->spp_model->get_list('PERJADIN', $spj_id);

				if ($detail_laporan) {
					foreach ($detail_laporan as $row) {
						$filepath = FCPATH.'/uploads/lampiran/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'LAPORAN KEGIATAN/'.$row->file_pendukung);
					}
				}

				if ($lampiran_visum_all) {
					foreach ($lampiran_visum_all as $row) {
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'LAMPIRAN VISUM/'.$row->file_pendukung);
					}
				}

				if ($lampiran_pembayaran) {
					foreach ($lampiran_pembayaran as $row) {
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'BUKTI PEMBAYARAN/'.$row->file_pendukung);
					}
				}

				if ($lampiran_kuitansi) {
					foreach ($lampiran_kuitansi as $row) {
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'BUKTI KUITANSI/'.$row->file_pendukung);
					}
				}

				if ($lampiran_pajak) {
					foreach ($lampiran_pajak as $row) {
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'BUKTI POTONG PAJAK/'.$row->file_pendukung);
					}
				}

				if ($lampiran_spby) {
					foreach ($lampiran_spby as $row) {
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'BUKTI SPBY/'.$row->file_pendukung);
					}
				}
				
				// SPBY - folder per nomor
				$this->addNumberedFolderFiles($lampiran_spby2, 'SPBY');

				// SPM - folder per nomor
				$this->addNumberedFolderFiles($lampiran_spm, 'SPM');

				// SP2D - folder per nomor
				$this->addNumberedFolderFiles($lampiran_sp2d, 'SP2D');

				// SPP - folder per nomor
				$this->addNumberedFolderFiles($lampiran_spp, 'SPP');
				
				if ($detail_pelaksana)
				{					
					foreach ($detail_pelaksana as $row_pelaksana)
					{
						// $lampiran_visum        = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, 'VISUM');
						$lampiran_transportasi = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, '1');
						$lampiran_penginapan   = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, '3');
						$lampiran_representasi = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, '4');
						$lampiran_uangmuka     = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, '5');
						$lampiran_all          = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, 'ALL');
						
						if ($lampiran_visum)
						{
							foreach ($lampiran_visum as $row)
							{
								$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
								$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/VISUM/'.$row->file_pendukung);
							}
						}
						
						if ($lampiran_transportasi)
						{
							foreach ($lampiran_transportasi as $row)
							{
								$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
								$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/TRANSPORTASI/'.$row->file_pendukung);
							}
						}
						
						if ($lampiran_penginapan)
						{
							foreach ($lampiran_penginapan as $row)
							{
								$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
								$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/PENGINAPAN/'.$row->file_pendukung);
							}
						}
						
						if ($lampiran_representasi)
						{
							foreach ($lampiran_representasi as $row)
							{
								$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
								$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/REPRESENTASI/'.$row->file_pendukung);
							}
						}
						
						if ($lampiran_uangmuka)
						{
							foreach ($lampiran_uangmuka as $row)
							{
								$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
								$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/UANG MUKA/'.$row->file_pendukung);
							}
						}
						
						if ($lampiran_all)
						{
							foreach ($lampiran_all as $row)
							{
								$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
								$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/LAIN-LAIN/'.$row->file_pendukung);
							}
						}
					}
					
					// Download
					$filename = "Lampiran SPJ ".$detail->nomor_st.".zip";
					$this->zip->download($filename);
				}
				else
				{
					Template::set_message('Data pelaksana tidak tersedia', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
				}
			}
			else
			{
				Template::set_message('Silahkan pilih pelaksana terlebih dahulu sebelum mendownload Lampiran SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('data', $data);
		Template::set_view('transaksi/download_lampiran_all_pelaksana_zip');
		Template::set('toolbar_title', 'Download Lampiran SPJ Pelaksana Tugas');
		Template::render();
	}

	public function download_lampiran_all_zip()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$this->load->library('zip');
		$internal_id = base64_decode($this->uri->segment(4));
		$spj_id      = base64_decode($this->uri->segment(5));
		
		$header 		  = $this->spj_model->get_spj($spj_id, 1);
		$detail 		  = $this->spj_model->get_detail_penugasan($internal_id);
		$detail_pelaksana = $this->spj_model->get_detail_pelaksana($spj_id, 'ALL');

		// EXCEL
		$PerjadinPegawai = $this->pengajuan_cetak_all_excel($internal_id, $spj_id);
		$this->zip->read_file($PerjadinPegawai['path_file'], $PerjadinPegawai['nama_file']);
		unlink($PerjadinPegawai['path_file']);

		// PDF
		$PengajuanSPJ = $this->pengajuan_cetak_all_pdf($internal_id, $spj_id);
		$this->zip->read_file($PengajuanSPJ['path_file'], $PengajuanSPJ['nama_file']);
		unlink($PengajuanSPJ['path_file']);

		$NominatifSPJ = $this->pengajuan_cetak_nominatif_pdf($internal_id, $spj_id);
		$this->zip->read_file($NominatifSPJ['path_file'], $NominatifSPJ['nama_file']);
		unlink($NominatifSPJ['path_file']);

		$VisumSPJ 	  = $this->pengajuan_cetak_visum_pdf($internal_id, $spj_id);
		$this->zip->read_file($VisumSPJ['path_file'], $VisumSPJ['nama_file']);
		unlink($VisumSPJ['path_file']);

		// Lampiran
		$detail_laporan      = $this->spj_model->get_lampiran_penugasan($internal_id, 'LAPORAN PENUGASAN');
		$lampiran_visum_all  = $this->spj_model->get_bukti_visum_pelaksana($internal_id, $spj_id, 'ALL');
		$lampiran_pembayaran = $this->spj_model->get_lampiran_spj($internal_id, $spj_id, 'PEMBAYARAN SPJ');
		$lampiran_kuitansi   = $this->spj_model->get_lampiran_spj($internal_id, $spj_id, 'KUITANSI SPJ');
		$lampiran_pajak      = $this->spj_model->get_lampiran_spj($internal_id, $spj_id, 'BUKTI PAJAK');
		$lampiran_spby       = $this->spj_model->get_lampiran_spj($internal_id, $spj_id, 'BUKTI SPBY');

		if ($detail_laporan) {
			foreach ($detail_laporan as $row) {
				$filepath = FCPATH.'/uploads/lampiran/'.$row->file_pendukung;
				$this->zip->read_file($filepath, 'LAPORAN KEGIATAN/'.$row->file_pendukung);
			}
		}

		if ($lampiran_visum_all) {
			foreach ($lampiran_visum_all as $row) {
				$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
				$this->zip->read_file($filepath, 'LAMPIRAN VISUM/'.$row->file_pendukung);
			}
		}

		if ($lampiran_pembayaran) {
			foreach ($lampiran_pembayaran as $row) {
				$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
				$this->zip->read_file($filepath, 'BUKTI PEMBAYARAN/'.$row->file_pendukung);
			}
		}

		if ($lampiran_kuitansi) {
			foreach ($lampiran_kuitansi as $row) {
				$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
				$this->zip->read_file($filepath, 'BUKTI KUITANSI/'.$row->file_pendukung);
			}
		}

		if ($lampiran_pajak) {
			foreach ($lampiran_pajak as $row) {
				$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
				$this->zip->read_file($filepath, 'BUKTI POTONG PAJAK/'.$row->file_pendukung);
			}
		}

		if ($lampiran_spby) {
			foreach ($lampiran_spby as $row) {
				$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
				$this->zip->read_file($filepath, 'BUKTI SPBY/'.$row->file_pendukung);
			}
		}
		
		if ($detail_pelaksana)
		{					
			foreach ($detail_pelaksana as $row_pelaksana)
			{
				// $lampiran_visum        = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, 'VISUM');
				$lampiran_transportasi = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, '1');
				$lampiran_penginapan   = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, '3');
				$lampiran_representasi = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, '4');
				$lampiran_uangmuka     = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, '5');
				$lampiran_all          = $this->spj_model->get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $row_pelaksana->id, 'ALL');
				
				if ($lampiran_visum)
				{
					foreach ($lampiran_visum as $row)
					{
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/VISUM/'.$row->file_pendukung);
					}
				}
				
				if ($lampiran_transportasi)
				{
					foreach ($lampiran_transportasi as $row)
					{
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/TRANSPORTASI/'.$row->file_pendukung);
					}
				}
				
				if ($lampiran_penginapan)
				{
					foreach ($lampiran_penginapan as $row)
					{
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/PENGINAPAN/'.$row->file_pendukung);
					}
				}
				
				if ($lampiran_representasi)
				{
					foreach ($lampiran_representasi as $row)
					{
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/REPRESENTASI/'.$row->file_pendukung);
					}
				}
				
				if ($lampiran_uangmuka)
				{
					foreach ($lampiran_uangmuka as $row)
					{
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/UANG MUKA/'.$row->file_pendukung);
					}
				}
				
				if ($lampiran_all)
				{
					foreach ($lampiran_all as $row)
					{
						$filepath = FCPATH.'/uploads/lampiran/espj/'.$row->file_pendukung;
						$this->zip->read_file($filepath, 'BUKTI DUKUNG PERJADIN/'.strtoupper($row_pelaksana->nama).'/LAIN-LAIN/'.$row->file_pendukung);
					}
				}
			}
			
			// Download
			$filename = "Lampiran SPJ ".$detail->nomor_st.".zip";
			$this->zip->download($filename);
		}
		else
		{
			Template::set_message('Data pelaksana tidak tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
	}
	
	public function pengajuan_cetak_nominatif()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$header = $this->db->get()->row();
		$data['header'] = $header;
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		$data['detail'] = $detail;
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lokasi");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$lokasi = $this->db->get()->row();
		$data['lokasi'] = $lokasi;
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as kabkota_berangkat, h.nama as negara_nama, i.golongan, x.kategori as kategori_pelaksana", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id AND x.deleted = 0");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","x.asal_kabkota_id = g.id","LEFT");
		$this->db->join("z_parameter_satker_negara h","d.negara_id = h.id","LEFT");
		$this->db->join("z_manajemen_auditor i","a.auditor_id = i.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana = $this->db->get()->result();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->ppk_id);
		$data_ppk = $this->db->get()->row();
		$data['signature_ppk']     = $data_ppk->signature;
		$data['data_ppk'] = $data_ppk;
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->bendahara_id);
		$data_bendahara = $this->db->get()->row();
		$data['signature_bendahara'] = $data_bendahara->signature;
		$data['data_bendahara'] = $data_bendahara;
		
		$data['internal_id']   = $internal_id;
		$data['spj_id']        = $spj_id;
		$data['toolbar_title'] = 'Nominatif '.$detail->nomor_st.'';
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_pdf_nominatif', $data, true);
		$this->pdf->createPDF($html, 'Cetak Nominatif', false, 'A4', 'landscape');
	}

	public function pengajuan_panjer_cetak_lampiran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id   = base64_decode($this->uri->segment(4));
		$spj_panjer_id = base64_decode($this->uri->segment(5));

		$header    = $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		$data['header'] = $header;
		
		$detail    = $this->spj_model->get_detail_penugasan2($header->internal_id);
		$data['detail'] = $detail;

		$detail_pelaksana = $this->spj_panjer_model->get_spj_pelaksana_panjer($spj_panjer_id);
		$data['detail_pelaksana'] = $detail_pelaksana;

		$data_pic 			   = $this->spj_model->get_data_pegawai($header->pic_id);
		$data['data_pic'] 	   = $data_pic;
		$data['signature_pic'] = $data_pic->signature;

		$data_ppk 			   = $this->spj_model->get_data_pegawai($header->ppk_id);
		$data['data_ppk'] 	   = $data_ppk;
		$data['signature_ppk'] = $data_ppk->signature;
		
		$data_bendahara 			 = $this->spj_model->get_data_pegawai($header->bendahara_id);
		$data['data_bendahara'] 	 = $data_bendahara;
		$data['signature_bendahara'] = $data_bendahara->signature;

		$data['internal_id']   = $internal_id;
		$data['spj_panjer_id'] = $spj_panjer_id;
		$data['toolbar_title'] = 'Lampiran Uang Muka No '.$header->nomor_pengajuan.'';
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_panjer_pdf_lampiran', $data, true);
		$this->pdf->createPDF($html, 'Cetak Lampiran', false, 'A4', 'landscape');
	}
	
	public function pengajuan_cetak_visum()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$header = $this->db->get()->row();
		$data['header'] = $header;
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.tanggal as tanggal_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		$data['detail'] = $detail;
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lokasi");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$lokasi = $this->db->get()->row();
		$data['lokasi'] = $lokasi;
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as kabkota_berangkat, h.golongan, x.kategori as kategori_pelaksana", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id AND x.deleted = 0");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","x.asal_kabkota_id = g.id","LEFT");
		$this->db->join("z_manajemen_auditor h","a.auditor_id = h.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana = $this->db->get()->result();
		$data['detail_pelaksana'] = $detail_pelaksana;

		$data_ppk = $this->spj_model->get_data_ppk($header->ppk_id);
		$data['signature_ppk'] = $data_ppk->signature;
		$data['data_ppk']      = $data_ppk;

		$data_bendahara = $this->spj_model->get_data_bendahara($header->bendahara_id);
		$data['signature_bendahara'] = $data_bendahara->signature;
		$data['data_bendahara']      = $data_bendahara;
		
		$data['internal_id']   = $internal_id;
		$data['spj_id']        = $spj_id;
		$data['toolbar_title'] = 'Lampiran Visum '.$detail->nomor_st.'';
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_pdf_visum', $data, true);
		$this->pdf->createPDF($html, 'Cetak Lampiran Visum', false, 'A4', 'landscape');
	}
	
	public function pengajuan_ubah_transportasi_all()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, x.sppd_pengeluaran", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id","LEFT");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana = $this->db->get()->result();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		if ($this->input->post('submit'))
		{
			$internal_id      = $this->input->post('internal_id');
			$spj_id           = $this->input->post('spj_id');
			$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
			$ubah             = $this->input->post('ubah');
			
			// Rincian Biaya
			$rincian                = $this->input->post('rincian');
			$spj_jenis_id           = $this->input->post('spj_jenis_id');
			$spj_kategori_id        = $this->input->post('spj_kategori_id');
			$sbm_kategori_id        = $this->input->post('sbm_kategori_id');
			$sbm_kategori_detail_id = $this->input->post('sbm_kategori_detail_id');
			$jumlah_hari            = $this->input->post('hari');
			$nominal                = $this->input->post('biaya');
			$total                  = $this->input->post('jumlah');
			$riil                   = $this->input->post('biaya_riil');
			$keterangan             = $this->input->post('keterangan');
			$jumlah_biaya           = COUNT($rincian);
			
			if (COUNT($spj_pelaksana_id) > 0)
			{
				for ($i=0; $i < COUNT($spj_pelaksana_id); $i++)
				{
					if ($ubah[$i] == 1)
					{
						if ($jumlah_biaya > 0)
						{
							$this->db->select("*", false);
							$this->db->from("z_spj_pelaksana_detail");
							$this->db->where("deleted", 0);
							$this->db->where("spj_id", $spj_id);
							$this->db->where("internal_id", $internal_id);
							$this->db->where("spj_pelaksana_id", $spj_pelaksana_id[$i]);
							$this->db->where("sbm_kategori_id", 1);
							$cek_pelaksana_detail = $this->db->get()->row();
							if ($cek_pelaksana_detail)
							{
								$data_pelaksana_detail = array(
									'deleted'           => 1,
									'modified_by'       => $this->auth->user_id(),
									'modified_username' => $this->auth->user_name(),
									'modified_on'       => date('Y-m-d H:i:s', time())
								);
								$this->db->where("deleted", 0);
								$this->db->where("spj_id", $spj_id);
								$this->db->where("internal_id", $internal_id);
								$this->db->where("spj_pelaksana_id", $spj_pelaksana_id[$i]);
								$this->db->where("sbm_kategori_id", 1);
								$this->db->update("z_spj_pelaksana_detail", $data_pelaksana_detail);
							}
							
							for ($b=0; $b < $jumlah_biaya; $b++)
							{
								$data_spj_pelaksana_detail = array(
									'spj_id'           		 => $spj_id,
									'spj_pelaksana_id' 		 => $spj_pelaksana_id[$i],
									'spj_jenis_id'     		 => $spj_jenis_id[$b],
									'spj_kategori_id'  		 => $spj_kategori_id[$b],
									'sbm_kategori_id'  		 => $sbm_kategori_id[$b],
									'sbm_kategori_detail_id' => $sbm_kategori_detail_id[$b],
									'internal_id'      		 => $internal_id,
									'rincian'          		 => $rincian[$b],
									'jumlah_hari'      		 => (float)str_replace('.', '', $jumlah_hari[$b]),
									'nominal'          		 => (float)str_replace('.', '', $nominal[$b]),
									'total'            		 => (float)str_replace('.', '', $total[$b]),
									'riil'             		 => $riil[$b],
									'keterangan'       		 => $keterangan[$b],
								);
								
								$data_spj_pelaksana_detail['created_by']       = $this->auth->user_id();
								$data_spj_pelaksana_detail['created_username'] = $this->auth->user_name();
								$data_spj_pelaksana_detail['created_on']       = date('Y-m-d H:i:s', time());
								$hasil = $this->spj_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
							}
						}
					}
				}
				
				if ($hasil)
				{
					Template::set_message('Semua biaya transportasi berhasil diubah', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
				}
				else
				{
					Template::set_message('Semua biaya transportasi gagal diubah', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
				}
			}
			else
			{
				Template::set_message('Silahkan pilih pelaksana terlebih dahulu sebelum mengubah biaya transportasi', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		$list_biaya_riil = array(
			'0' => 'Bukti Riil / At Cost',
			'1' => 'Surat Pernyataan',
			'2' => 'Transport Jabodetabek',
		);
		Template::set('list_biaya_riil', $list_biaya_riil);
		
		$list_lokasi[''] = 'Pilih Kota / Kabupaten';
		$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
		foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = $row->nama_kabkota; }
		Template::set('list_lokasi', $list_lokasi);

		$list_komponen_atcost['0'] = 'Pilih Komponen';
		$query_komponen = $this->db->query("SELECT * FROM z_parameter_sbm_kategori_detail WHERE deleted = 0 AND sbm_kategori_id = '1' AND metode_pengeluaran = '0'")->result();
		foreach ($query_komponen as $row) { $list_komponen_atcost[$row->id] = $row->nama; }
		Template::set('list_komponen_atcost', $list_komponen_atcost);
		
		$internal_lokasi_id = $data['detail_pelaksana'][0]->internal_lokasi_id;
		Template::set('internal_lokasi_id', $internal_lokasi_id);
		
		Template::set('data', $data);
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('toolbar_title', 'Ubah Semua Biaya Transportasi');
		Template::render();
	}
	
	public function pengajuan_ubah_harian_all()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, x.sppd_pengeluaran", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id","LEFT");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana = $this->db->get()->result();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		$data['detail'] = $detail;
		
		$tgl1 = new DateTime($detail->start_date);
		$tgl2 = new DateTime($detail->end_date);
		$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
		Template::set('jumlah_hari', $jumlah_hari);
		
		if ($this->input->post('submit'))
		{
			$internal_id      = $this->input->post('internal_id');
			$spj_id           = $this->input->post('spj_id');
			$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
			$ubah             = $this->input->post('ubah');
			
			// Rincian Biaya
			$rincian             = $this->input->post('rincian');
			$spj_jenis_id        = $this->input->post('spj_jenis_id');
			$spj_kategori_id     = $this->input->post('spj_kategori_id');
			$sbm_kategori_id     = $this->input->post('sbm_kategori_id');
			$jumlah_hari         = $this->input->post('hari');
			$nominal             = $this->input->post('biaya');
			$total               = $this->input->post('jumlah');
			$riil                = $this->input->post('biaya_riil');
			$keterangan          = $this->input->post('keterangan');
			$jumlah_biaya        = COUNT($rincian);
			
			if (COUNT($spj_pelaksana_id) > 0)
			{
				for ($i=0; $i < COUNT($spj_pelaksana_id); $i++)
				{
					if ($ubah[$i] == 1)
					{
						if ($jumlah_biaya > 0)
						{
							$this->db->select("*", false);
							$this->db->from("z_spj_pelaksana_detail");
							$this->db->where("deleted", 0);
							$this->db->where("spj_id", $spj_id);
							$this->db->where("internal_id", $internal_id);
							$this->db->where("spj_pelaksana_id", $spj_pelaksana_id[$i]);
							$this->db->where("sbm_kategori_id", 2);
							$cek_pelaksana_detail = $this->db->get()->row();
							if ($cek_pelaksana_detail)
							{
								$data_pelaksana_detail = array(
									'deleted'           => 1,
									'modified_by'       => $this->auth->user_id(),
									'modified_username' => $this->auth->user_name(),
									'modified_on'       => date('Y-m-d H:i:s', time())
								);
								$this->db->where("deleted", 0);
								$this->db->where("spj_id", $spj_id);
								$this->db->where("internal_id", $internal_id);
								$this->db->where("spj_pelaksana_id", $spj_pelaksana_id[$i]);
								$this->db->where("sbm_kategori_id", 2);
								$this->db->update("z_spj_pelaksana_detail", $data_pelaksana_detail);
							}
							
							for ($b=0; $b < $jumlah_biaya; $b++)
							{
								$data_spj_pelaksana_detail = array(
									'spj_id'           => $spj_id,
									'spj_pelaksana_id' => $spj_pelaksana_id[$i],
									'spj_jenis_id'     => $spj_jenis_id[$b],
									'spj_kategori_id'  => $spj_kategori_id[$b],
									'sbm_kategori_id'  => $sbm_kategori_id[$b],
									'internal_id'      => $internal_id,
									'rincian'          => $rincian[$b],
									'jumlah_hari'      => (float)str_replace('.', '', $jumlah_hari[$b]),
									'nominal'          => (float)str_replace('.', '', $nominal[$b]),
									'total'            => (float)str_replace('.', '', $total[$b]),
									'riil'             => $riil[$b],
									'keterangan'       => $keterangan[$b],
								);
								
								$data_spj_pelaksana_detail['created_by']       = $this->auth->user_id();
								$data_spj_pelaksana_detail['created_username'] = $this->auth->user_name();
								$data_spj_pelaksana_detail['created_on']       = date('Y-m-d H:i:s', time());
								$hasil = $this->spj_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
							}
						}
					}
				}
				
				if ($hasil)
				{
					Template::set_message('Semua uang harian berhasil diubah', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
				}
				else
				{
					Template::set_message('Semua uang harian gagal diubah', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
				}
			}
			else
			{
				Template::set_message('Silahkan pilih pelaksana terlebih dahulu sebelum mengubah uang harian', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		$list_spj_jenis[''] = 'Pilih Jenis SPJ';
		$query_jenis_spj = $this->db->query("SELECT * FROM z_parameter_spj_jenis WHERE deleted = 0")->result();
		foreach ($query_jenis_spj as $row) { $list_spj_jenis[$row->id] = $row->nama; }
		Template::set('list_spj_jenis', $list_spj_jenis);
		
		$list_spj_kategori[''] = 'Pilih Kategori SPJ';
		$query_kategori_spj = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0")->result();
		foreach ($query_kategori_spj as $row) { $list_spj_kategori[$row->id] = $row->nama; }
		Template::set('list_spj_kategori', $list_spj_kategori);
		
		$list_lokasi[''] = 'Pilih Kota / Kabupaten';
		$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
		foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = $row->nama_kabkota; }
		Template::set('list_lokasi', $list_lokasi);
		
		$internal_lokasi_id = $data['detail_pelaksana'][0]->internal_lokasi_id;
		Template::set('internal_lokasi_id', $internal_lokasi_id);
		
		Template::set('data', $data);
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('toolbar_title', 'Ubah Semua Uang Harian');
		Template::render();
	}
	
	public function pengajuan_ubah_judul()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 1);
		$this->db->where("id", $spj_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		Template::set('result', $result);
		
		if ($this->input->post('submit'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$judul       = $this->input->post('judul');
			
			$data = array(
				'uraian'            => $judul,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("deleted", 0);
			$this->db->where("id", $spj_id);
			$hasil = $this->db->update("z_spj", $data);
			if ($hasil)
			{
				Template::set_message('Judul SPJ berhasil diubah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Judul SPJ gagal diubah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('toolbar_title', 'Ubah Judul SPJ');
		Template::render();
	}
	
	public function pengajuan_narsum_ubah_judul()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("kategori", 2);
		$this->db->where("id", $spj_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		Template::set('result', $result);
		
		if ($this->input->post('submit'))
		{
			$internal_id = $this->input->post('internal_id');
			$spj_id      = $this->input->post('spj_id');
			$judul       = $this->input->post('judul');
			
			$data = array(
				'uraian'            => $judul,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("deleted", 0);
			$this->db->where("id", $spj_id);
			$hasil = $this->db->update("z_spj", $data);
			if ($hasil)
			{
				Template::set_message('Judul SPJ berhasil diubah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Judul SPJ gagal diubah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('toolbar_title', 'Ubah Judul SPJ');
		Template::set_view('transaksi/pengajuan_ubah_judul');
		Template::render();
	}

	public function pengajuan_panjer_ubah_judul()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id = base64_decode($this->uri->segment(4));
		
		$result = $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		Template::set('result', $result);
		
		if ($this->input->post('submit'))
		{
			$spj_panjer_id = $this->input->post('spj_panjer_id');
			$judul         = $this->input->post('judul');
			
			$data = array(
				'uraian'            => $judul,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("deleted", 0);
			$this->db->where("id", $spj_panjer_id);
			$hasil = $this->db->update("z_spj_panjer", $data);
			if ($hasil)
			{
				Template::set_message('Judul SPJ berhasil diubah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('Judul SPJ gagal diubah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}
		
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::set('toolbar_title', 'Ubah Judul SPJ');
		Template::render();
	}

	public function pengajuan_sk_ubah_judul()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_sk");
		$this->db->where("id", $spj_sk_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		Template::set('result', $result);
		
		if ($this->input->post('submit'))
		{
			$spj_sk_id = $this->input->post('spj_sk_id');
			$judul     = $this->input->post('judul');
			
			$data = array(
				'uraian'            => $judul,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("deleted", 0);
			$this->db->where("id", $spj_sk_id);
			$hasil = $this->db->update("z_spj_sk", $data);
			if ($hasil)
			{
				Template::set_message('Judul SPJ berhasil diubah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message('Judul SPJ gagal diubah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}
		
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('toolbar_title', 'Ubah Judul SPJ');
		Template::render();
	}

	public function pengajuan_sk_ubah_periode()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_sk");
		$this->db->where("id", $spj_sk_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		Template::set('result', $result);

		$list_bulan = array(
			'' => 'Pilih Bulan', 
			'01' => 'Januari', 
			'02' => 'Februari', 
			'03' => 'Maret', 
			'04' => 'April', 
			'05' => 'Mei', 
			'06' => 'Juni', 
			'07' => 'Juli', 
			'08' => 'Agustus', 
			'09' => 'September', 
			'10' => 'Oktober', 
			'11' => 'November', 
			'12' => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);
		
		if ($this->input->post('submit'))
		{
			$spj_sk_id 	   = $this->input->post('spj_sk_id');
			$periode_awal  = $this->input->post('periode_awal');
			$periode_akhir = $this->input->post('periode_akhir');
			$jangka_waktu  = $this->input->post('jangka_waktu');

			$this->db->select("*", false);
			$this->db->from("z_spj_sk");
			$this->db->where("id", $spj_sk_id);
			$this->db->where("deleted", 0);
			$cek = $this->db->get()->row();
			if ($cek) {
				$tahun_anggaran = $cek->tahun_anggaran;
				$periode_awal   = date($tahun_anggaran.'-'.$periode_awal.'-01');
				$periode_akhir  = date('Y-m-t', strtotime(date($tahun_anggaran.'-'.$periode_akhir.'-01')));

				$data = array(
					'periode_awal' 	    => $periode_awal,
					'periode_akhir'     => $periode_akhir,
					'modified_by'       => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on'       => date('Y-m-d H:i:s', time()),
				);
				$this->db->where("id", $spj_sk_id);
				$hasil = $this->db->update("z_spj_sk", $data);
				if ($hasil) {
					$this->db->select("*", false);
					$this->db->from("z_spj_sk_detail");
					$this->db->where("spj_sk_id", $spj_sk_id);
					$this->db->where("deleted", 0);
					$detail = $this->db->get()->result();
					if ($detail) {
						foreach ($detail as $row) {
							$tarif_pph21  = $row->tarif_pph21 * 1;
							$tarif_honor  = $row->tarif_honor * 1;
							$total_kotor  = $jangka_waktu * $tarif_honor;
							$total_pph21  = ($tarif_pph21 / 100) * $total_kotor;
							$total_bersih = $total_kotor - $total_pph21;

							$data_detail = array(
								'periode_awal' 	      => $periode_awal,
								'periode_akhir' 	  => $periode_akhir,
								'jangka_waktu' 	      => $jangka_waktu,
								'tarif_pph21'         => $tarif_pph21,
								'tarif_honor'         => $tarif_honor,
								'total_kotor'         => $total_kotor,
								'total_pph21'         => $total_pph21,
								'total_bersih'        => $total_bersih,
								'modified_by'         => $this->auth->user_id(),
								'modified_username'   => $this->auth->user_name(),
								'modified_on'         => date('Y-m-d H:i:s', time()),
							);

							$this->db->where("id", $row->id);
							$this->db->update("z_spj_sk_detail", $data_detail);
						}
					}

					Template::set_message('Periode Pengajuan SPJ berhasil diubah', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
				} else {
					Template::set_message('Periode Pengajuan SPJ gagal diubah', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
				}
			} else {
				Template::set_message('Periode Pengajuan SPJ gagal diubah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}
		
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('toolbar_title', 'Ubah Periode Pengajuan SPJ');
		Template::render();
	}
	
	public function pengajuan_hapus_all()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, x.sppd_pengeluaran", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana = $this->db->get()->result();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		if ($this->input->post('submit'))
		{
			$internal_id      = $this->input->post('internal_id');
			$spj_id           = $this->input->post('spj_id');
			$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
			$hapus            = $this->input->post('hapus');
			if (COUNT($spj_pelaksana_id) > 0)
			{
				$data_spj = array(
					'deleted'         => 1,
					'modified_by'       => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on'       => date('Y-m-d H:i:s', time())
				);
				
				for ($i=0; $i < COUNT($spj_pelaksana_id); $i++)
				{
					if ($hapus[$i] == 1)
					{
						$this->db->select("*", false);
						$this->db->from("z_spj_pelaksana");
						$this->db->where("deleted", 0);
						$this->db->where("id", $spj_pelaksana_id[$i]);
						$cek_spj_pelaksana = $this->db->get()->row();
						if ($cek_spj_pelaksana)
						{
							$this->db->where("id", $spj_pelaksana_id[$i]);
							$hasil = $this->db->update("z_spj_pelaksana", $data_spj);
							if ($hasil)
							{
								$this->db->select("*", false);
								$this->db->from("z_spj_pelaksana_detail");
								$this->db->where("deleted", 0);
								$this->db->where("spj_id", $spj_id);
								$this->db->where("spj_pelaksana_id", $spj_pelaksana_id[$i]);
								$cek_spj_pelaksana_detail = $this->db->get()->row();
								if ($cek_spj_pelaksana_detail)
								{
									$this->db->where("deleted", 0);
									$this->db->where("spj_id", $spj_id);
									$this->db->where("spj_pelaksana_id", $spj_pelaksana_id[$i]);
									$hasil2 = $this->db->update("z_spj_pelaksana_detail", $data_spj);
									if ($hasil2)
									{
										$this->db->select("*", false);
										$this->db->from("z_spj_lampiran");
										$this->db->where("deleted", 0);
										$this->db->where("spj_id", $spj_id);
										$this->db->where("spj_pelaksana_id", $spj_pelaksana_id[$i]);
										$cek_spj_lampiran = $this->db->get()->row();
										if ($cek_spj_lampiran)
										{
											$this->db->where("deleted", 0);
											$this->db->where("spj_id", $spj_id);
											$this->db->where("spj_pelaksana_id", $spj_pelaksana_id[$i]);
											$this->db->update("z_spj_lampiran", $data_spj);
										}
									}
								}
							}
						}
					}
				}
				
				Template::set_message('Pengajuan SPJ berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Silahkan pilih pelaksana terlebih dahulu sebelum menghapus SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('data', $data);
		Template::set('toolbar_title', 'Hapus SPJ Pelaksana Tugas');
		Template::render();
	}
	
	public function pengajuan_narsum_hapus_all()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, x.sppd_pengeluaran", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$detail_pelaksana = $this->db->get()->result();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		if ($this->input->post('submit'))
		{
			$internal_id      = $this->input->post('internal_id');
			$spj_id           = $this->input->post('spj_id');
			$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
			$hapus            = $this->input->post('hapus');
			if (COUNT($spj_pelaksana_id) > 0)
			{
				$data_spj = array(
					'deleted'         => 1,
					'modified_by'       => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on'       => date('Y-m-d H:i:s', time())
				);
				
				for ($i=0; $i < COUNT($spj_pelaksana_id); $i++)
				{
					if ($hapus[$i] == 1)
					{
						$this->db->select("*", false);
						$this->db->from("z_spj_pelaksana_narsum");
						$this->db->where("deleted", 0);
						$this->db->where("id", $spj_pelaksana_id[$i]);
						$cek_spj_pelaksana = $this->db->get()->row();
						if ($cek_spj_pelaksana)
						{
							$this->db->where("id", $spj_pelaksana_id[$i]);
							$this->db->update("z_spj_pelaksana_narsum", $data_spj);
						}
					}
				}
				
				Template::set_message('Pengajuan SPJ berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
			else
			{
				Template::set_message('Silahkan pilih pelaksana terlebih dahulu sebelum menghapus SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_id', $spj_id);
		Template::set('data', $data);
		Template::set('toolbar_title', 'Hapus SPJ Pelaksana Tugas');
		Template::set_view('transaksi/pengajuan_hapus_all');
		Template::render();
	}

	public function pengajuan_panjer_hapus_all()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id   = base64_decode($this->uri->segment(4));
		$spj_panjer_id = base64_decode($this->uri->segment(5));
		
		$detail_pelaksana = $this->spj_panjer_model->get_spj_pelaksana_panjer($spj_panjer_id);
		$data['detail_pelaksana'] = $detail_pelaksana;

		if ($this->input->post('submit'))
		{
			$internal_id      		 = $this->input->post('internal_id');
			$spj_panjer_id    		 = $this->input->post('spj_panjer_id');
			$spj_panjer_pelaksana_id = $this->input->post('spj_panjer_pelaksana_id');
			$hapus            		 = $this->input->post('hapus');
			if (COUNT($spj_panjer_pelaksana_id) > 0)
			{
				$data_spj = array(
					'deleted'         => 1,
					'modified_by'       => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on'       => date('Y-m-d H:i:s', time())
				);
				
				for ($i=0; $i < COUNT($spj_panjer_pelaksana_id); $i++)
				{
					if ($hapus[$i] == 1)
					{
						$this->db->select("*", false);
						$this->db->from("z_spj_panjer_pelaksana");
						$this->db->where("deleted", 0);
						$this->db->where("id", $spj_panjer_pelaksana_id[$i]);
						$cek_spj_pelaksana = $this->db->get()->row();
						if ($cek_spj_pelaksana)
						{
							$this->db->where("id", $spj_panjer_pelaksana_id[$i]);
							$hasil = $this->db->update("z_spj_panjer_pelaksana", $data_spj);
							if ($hasil)
							{
								$this->db->select("*", false);
								$this->db->from("z_spj_panjer_pelaksana_detail");
								$this->db->where("deleted", 0);
								$this->db->where("spj_panjer_id", $spj_panjer_id);
								$this->db->where("spj_panjer_pelaksana_id", $spj_panjer_pelaksana_id[$i]);
								$cek_spj_pelaksana_detail = $this->db->get()->row();
								if ($cek_spj_pelaksana_detail)
								{
									$this->db->where("deleted", 0);
									$this->db->where("spj_panjer_id", $spj_panjer_id);
									$this->db->where("spj_panjer_pelaksana_id", $spj_panjer_pelaksana_id[$i]);
									$this->db->update("z_spj_panjer_pelaksana_detail", $data_spj);
								}
							}
						}
					}
				}
				
				Template::set_message('Pengajuan SPJ berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
			else
			{
				Template::set_message('Silahkan pilih pelaksana terlebih dahulu sebelum menghapus SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_panjer_review/'.base64_encode($spj_panjer_id));
			}
		}
		
		Template::set('internal_id', $internal_id);
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::set('data', $data);
		Template::set('toolbar_title', 'Hapus SPJ Pelaksana Tugas');
		Template::render();
	}
	
	public function spd_cetak_single()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));
		$auditor_id  = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		$data['detail'] = $detail;
		
		$this->db->select("a.*, b.nama as angkutan, d.nama as kabkota, e.nama as provinsi, f.golongan_biaya, g.nama as kabkota_berangkat, h.nama as negara_nama", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_sbm_jenis_angkutan b","a.jenis_angkutan = b.id","LEFT");
		$this->db->join("z_audit_internal_lokasi c","a.internal_lokasi_id = c.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota d","c.kabkota_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi e","d.provinsi_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","a.asal_kabkota_id = g.id","LEFT");
		$this->db->join("z_parameter_satker_negara h","c.negara_id = h.id","LEFT");
		$this->db->join("z_manajemen_auditor f","a.auditor_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.auditor_id", $auditor_id);
		$detail_pelaksana = $this->db->get()->row();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor_detail");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_auditor_id", $detail_pelaksana->id);
		$this->db->group_by("tanggal");
		$this->db->order_by("tanggal", "ASC");
		$detail_tanggal = $this->db->get()->result();
		$data['detail_tanggal'] = $detail_tanggal;
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", 23);
		$data_ppk = $this->db->get()->row();
		$data['signature_ppk'] = $data_ppk->signature;
		
		$tgl1                = $detail_tanggal[0]->tanggal;
		$tgl2                = end($detail_tanggal)->tanggal;
		$data['start_date']  = $tgl1;
		$data['end_date']    = $tgl2;
		$data['jumlah_hari'] = COUNT($detail_tanggal);
		
		$data['internal_id']   = $internal_id;
		$data['auditor_id']    = $auditor_id;
		$data['toolbar_title'] = 'SPD a.n '.$detail_pelaksana->eksternal_nama.'';
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/spd_pdf_single', $data, true);
		$this->pdf->createPDF($html, 'Cetak SPD', false, 'A4', 'portrait');
	}
	
	public function penerbitan_sppd()
	{
		$this->auth->restrict('Espj.Transaksi.Penerbitan_sppd');
		$tipe          = 'ALL';
		$tipe_sub      = 'ALL';
		$pelaksana     = 'ALL';
		$tanggal_awal  = date('Y-m-01');
		$tanggal_awal  = date('Y-m-d', strtotime('-1 month', strtotime($tanggal_awal)));
		$tanggal_akhir = date('Y-m-t');
		
		if ($tipe_sub == 'ALL')
		{
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_tipe_sub_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_tipe_sub_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		
		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);
		
		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);
		
		Template::set('tipe', $tipe);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('pelaksana', $pelaksana);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title', 'Penerbitan Pelaksana SPD');
		Template::render();
	}
	
	public function penerbitan_sppd_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id       = base64_decode($this->uri->segment(7));
		$tipe_sub_id   = base64_decode($this->uri->segment(8));
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$this->db->select("a.*, c.nomor as nomor_st, d.nama as tipe_pengawasan, e.nama as sub_tipe_pengawasan, f.nama as pelaksana, g.kode_tujuan as lokasi, h.nama as provinsi", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0 AND b.sppd_anggaran = 1 AND b.sppd_verifikasi = 0");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2 AND c.spd = 1");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub e","a.sub_tipe_id = e.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.pelaksana_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_tujuan g","a.tujuan_id = g.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi h","g.provinsi_id = h.id","LEFT");
		$this->db->join("z_audit_internal_plan i","a.kode = i.kode AND i.revisi = 0 AND i.status != 3","LEFT");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($tipe_id != 'ALL')
		{
			$this->db->where("d.id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("e.id",$tipe_sub_id);
		}
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		if ($this->auth->user_id() == 156) {
			$this->db->where("i.kode_kegiatan", "4491");
			$this->db->where("i.kode_output", "EBA");
			$this->db->where("i.kode_rincian_output", "994");
		}
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		
		Template::set('result', $result);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('tipe_sub_id', $tipe_sub_id);
		Template::render();
	}
	
	public function penerbitan_sppd_review()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('simpan'))
		{
			$internal_id             = $this->input->post('internal_id');
			$nomor_spd               = $this->input->post('nomor_spd');
			$nomor_spd_old           = $this->input->post('nomor_spd_old');
			$kode_spd                = $this->input->post('kode_spd');
			$usulan_mak              = $this->input->post('usulan_mak');
			$tanggal_pengeluaran_spd = $this->input->post('tanggal_pengeluaran_spd');
			
			//ARRAY
			$internal_auditor_id     = $this->input->post('internal_auditor_id');
			$internal_lokasi_id      = $this->input->post('internal_lokasi_id');
			$asal_kabkota_id      	 = $this->input->post('asal_kabkota_id');
			$jenis_angkutan          = $this->input->post('jenis_angkutan');
			$sppd_anggaran           = $this->input->post('sppd_anggaran');
			$sppd_verifikasi         = $this->input->post('sppd_verifikasi');
			$jumlah_pelaksana        = COUNT($internal_auditor_id);
			
			$data = array(
				'nomor_spd'         => $nomor_spd,
				'kode_spd'          => $kode_spd,
				'usulan_mak'        => $usulan_mak,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $internal_id);
			$hasil = $this->db->update("z_audit_internal", $data);
			if ($hasil)
			{
				if ($jumlah_pelaksana > 0)
				{
					for ($i=0; $i < $jumlah_pelaksana; $i++)
					{
						if ($internal_lokasi_id[$i] == '')
						{
							$internal_lokasi_id[$i] = 0;
						}
						
						if ($jenis_angkutan[$i] == '')
						{
							$jenis_angkutan[$i] = 0;
						}
						
						if ($sppd_anggaran[$i] == '')
						{
							$sppd_anggaran[$i] = 0;
						}
						
						$data_pelaksana = array(
							'asal_kabkota_id'    => $asal_kabkota_id[$i],
							'internal_lokasi_id' => $internal_lokasi_id[$i],
							'jenis_angkutan'     => $jenis_angkutan[$i],
							'sppd_anggaran'      => $sppd_anggaran[$i],
							'sppd_verifikasi'    => $sppd_verifikasi[$i],
							'sppd_pengeluaran'   => $tanggal_pengeluaran_spd,
							'modified_by'        => $this->auth->user_id(),
							'modified_username'  => $this->auth->user_name(),
							'modified_on'        => date('Y-m-d H:i:s', time())
						);
						$this->db->where("id", $internal_auditor_id[$i]);
						$this->db->update("z_audit_internal_auditor", $data_pelaksana);
					}
				}
				
				if ($nomor_spd != $nomor_spd_old)
				{
					$this->db->select("*", false);
					$this->db->from("z_audit_internal");
					$this->db->where("id", $internal_id);
					$this->db->where("nomor_spd", $nomor_spd);
					$this->db->where("deleted", 0);
					$cek_nomor_spd = $this->db->get()->row();
					if ($cek_nomor_spd)
					{
						$pengkodean = 'SPPD/PPK/KU.01.05';
						$nospj      = $this->spj_model->ambilnomor($pengkodean);
						$no_spj     = $nospj;
						$update_spj = $no_spj + 1;
						$nomor_spd  = $no_spj.'/'.$pengkodean.'/'.date('m').'/'.date('Y');
						
						$data_internal['nomor_spd'] = $nomor_spd;
						$this->db->where("id", $internal_id);
						$this->db->update("z_audit_internal", $data_internal);
						$this->audit_internal_model->updatenomor($pengkodean, $update_spj);
					}
					else
					{
						$pengkodean     = 'SPPD/PPK/KU.01.05';
						$nospj          = $this->spj_model->ambilnomor($pengkodean);
						$update_spj     = $nospj + 1;
						$this->audit_internal_model->updatenomor($pengkodean, $update_spj);
					}
				}
				
				Template::set_message('Berhasil Menerbitkan SPPD Pelaksana Tugas', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/penerbitan_sppd_review/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menerbitkan SPPD Pelaksana Tugas', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/penerbitan_sppd_review/'.base64_encode($internal_id));
			}
		}
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order", "ASC");
		$detail_sppd_pending = $this->db->get()->result();
		Template::set('detail_sppd_pending', $detail_sppd_pending);
		
		$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker, e.nama as sppd_jenis_angkutan, g.nama as kabkota_nama, h.nama as kabkota_berangkat", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan e","a.jenis_angkutan = e.id","LEFT");
		$this->db->join("z_audit_internal_lokasi f","a.internal_lokasi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","f.kabkota_id = g.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota h","a.asal_kabkota_id = h.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order", "ASC");
		$detail_sppd_terbit = $this->db->get()->result();
		Template::set('detail_sppd_terbit', $detail_sppd_terbit);
		
		$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker, e.nama as sppd_jenis_angkutan, g.nama as kabkota_nama, h.nama as kabkota_berangkat", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan e","a.jenis_angkutan = e.id","LEFT");
		$this->db->join("z_audit_internal_lokasi f","a.internal_lokasi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","f.kabkota_id = g.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota h","a.asal_kabkota_id = h.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.sppd_anggaran !=", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order", "ASC");
		$detail_sppd_non = $this->db->get()->result();
		Template::set('detail_sppd_non', $detail_sppd_non);
		
		$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama", false);
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
		$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$detail_lokasi = $this->db->get()->result();
		Template::set('detail_lokasi', $detail_lokasi);
		
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_tipe_sub");
		$this->db->where("deleted", 0);
		$this->db->where("blocked", 1);
		$ref_subtipe_blokir = $this->db->get()->result();
		Template::set('ref_subtipe_blokir', $ref_subtipe_blokir);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("sppd_anggaran", 1);
		$this->db->where("sppd_verifikasi", 0);
		$cek_user_verifikasi = $this->db->get()->result();
		Template::set('cek_user_verifikasi', $cek_user_verifikasi);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_surat_tugas");
		$this->db->where("internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);
		
		$list_sppd_anggaran = array(
			'0' => 'Pilih Anggaran',
			'1' => 'ANGGARAN ITJEN - PERJADIN',
			'2' => 'ANGGARAN ITJEN - NON PERJADIN',
			'3' => 'ANGGARAN NON ITJEN',
			'4' => 'TANPA ANGGARAN'
		);
		Template::set('list_sppd_anggaran', $list_sppd_anggaran);
		
		$list_lokasi['0'] = 'Pilih Kota';
		foreach ($detail_lokasi as $row) { $list_lokasi[$row->id] = strtoupper($row->kabkota_nama); }
		Template::set('list_lokasi', $list_lokasi);
		
		$list_berangkat[''] = 'Pilih Asal';
		$query_lokasi = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_lokasi as $row) { $list_berangkat[$row->id] = strtoupper($row->nama); }
		Template::set('list_berangkat', $list_berangkat);
		
		$list_angkutan['0'] = 'Pilih Angkutan';
		$query_angkutan = $this->db->query("SELECT * FROM z_parameter_sbm_jenis_angkutan WHERE deleted = 0")->result();
		foreach ($query_angkutan as $row) { $list_angkutan[$row->id] = strtoupper($row->nama); }
		Template::set('list_angkutan', $list_angkutan);
		
		if ($detail->tanggal_pengeluaran_spd != '')
		{
			$tanggal_pengeluaran_spd = $detail->tanggal_pengeluaran_spd;
		}
		else
		{
			if ($surat_tugas->tanggal == null)
			{
				$tanggal_pengeluaran_spd = $detail->start_date;
			}
			else
			{
				$tanggal_pengeluaran_spd = $surat_tugas->tanggal;
			}
		}
		Template::set('tanggal_pengeluaran_spd', $tanggal_pengeluaran_spd);
		
		$start_date = $detail->start_date;
		$end_date   = $detail->end_date;
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		
		$list_tanggal = $this->getDatesFromRange($start_date, $end_date);
		Template::set('list_tanggal', $list_tanggal);
		
		if (trim($detail->nomor_spd) != '')
		{
			$nomor_spd = $detail->nomor_spd;
			$kode_spd  = $detail->kode_spd;
		}
		else
		{
			$pengkodean = 'SPPD/PPK/KU.01.05';
			$nospj      = $this->spj_model->ambilnomor($pengkodean);
			$no_spj     = $nospj;
			$update_spj = $no_spj + 1;
			$nomor_spd  = $no_spj.'/'.$pengkodean.'/'.date('m').'/'.date('Y');
			$kode_spd   = $pengkodean.'/'.date('m').'/'.date('Y');
		}
		Template::set('nomor_spd', $nomor_spd);
		Template::set('kode_spd', $kode_spd);
		
		Template::set('result', $result);
		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title', 'Review SPPD Pelaksana Tugas');
		Template::render('wide_simwas');
	}
	
	public function penerbitan_sppd_batal()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_auditor_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_auditor_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data['sppd_verifikasi'] = 0;
			$this->db->where("id", $internal_auditor_id);
			$hasil = $this->db->update("z_audit_internal_auditor", $data);
			if ($hasil)
			{
				$result['status']     = 'success';
				$result['msg']        = 'SPD berhasil dibatalkan';
			}
			else
			{
				$result['status']     = 'error';
				$result['msg']        = 'SPD gagal dibatalkan';
			}
		}
		else
		{
			$result['status']     = 'error';
			$result['msg']        = 'SPD tidak tersedia';
		}
		die(json_encode($result));
	}
	
	public function get_penugasan_spd()
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$today = date('Y-m-d');
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, d.rincian_output, d.sub_detail_ro, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		$this->db->join("z_audit_internal_auditor j","a.id = j.internal_id AND j.deleted = 0");
		$this->db->join("z_audit_internal_auditor_detail k","j.id = k.internal_auditor_id AND k.deleted = 0");
		$this->db->where("j.auditor_id", $users->id);
		$this->db->where("j.sppd_verifikasi", 1);
		$this->db->where("a.deleted", 0);
		$this->db->where("'$today' BETWEEN a.start_date AND a.end_date");
		$this->db->group_by("a.id");
		$this->db->order_by("a.start_date","DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		Template::render();
	}
	
	public function save_spj()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id         = $this->input->post('internal_id');
		$tahun_anggaran      = $this->input->post('tahun_anggaran');
		$uraian              = $this->input->post('uraian');
		$pelaksana_tugas     = $this->input->post('pelaksana_tugas');
		$internal_auditor_id = $this->input->post('internal_auditor_id');
		$tanggal_penugasan   = $this->input->post('tanggal_penugasan');
		if ($tanggal_penugasan == '') { $tanggal_penugasan = null; }
		$start_date          = $this->input->post('start_date');
		$end_date            = $this->input->post('end_date');
		$jenis_angkutan      = $this->input->post('jenis_angkutan');
		$internal_lokasi_id  = $this->input->post('internal_lokasi_id');
		$instansi            = $this->input->post('instansi');
		$jumlah_pelaksana    = COUNT($internal_auditor_id);
		
		// Rincian Biaya
		$rincian             	= $this->input->post('rincian');
		$spj_jenis_id        	= $this->input->post('spj_jenis_id');
		$spj_kategori_id     	= $this->input->post('spj_kategori_id');
		$sbm_kategori_id     	= $this->input->post('sbm_kategori_id');
		$jumlah_hari         	= $this->input->post('hari');
		$nominal             	= $this->input->post('biaya');
		$total               	= $this->input->post('jumlah');
		$riil                	= $this->input->post('biaya_riil');
		$sbm_kategori_detail_id = $this->input->post('sbm_kategori_detail_id');
		$keterangan          	= $this->input->post('keterangan');
		$jumlah_biaya        	= COUNT($rincian);
		
		// Update
		$status              = $this->input->post('status');
		$metode              = $this->input->post('metode');
		$spj_id              = $this->input->post('spj_id');
		$spj_pelaksana_id    = $this->input->post('pelaksana_id');
		$pelaksana_detail_id = $this->input->post('pelaksana_detail_id');
		
		$ppk_id 		  		 = 63;
		$bendahara_id 			 = 213;
		
		if ($jumlah_pelaksana > 0 && $jumlah_biaya > 0)
		{
			if ($metode == 'SINGLE-UPDATE')
			{
				$data_spj_pelaksana = array(
					'internal_lokasi_id' => $internal_lokasi_id,
					'jenis_angkutan'     => $jenis_angkutan,
					'date'               => $tanggal_penugasan,
					'start_date'         => $start_date,
					'end_date'           => $end_date,
					'modified_by'        => $this->auth->user_id(),
					'modified_username'  => $this->auth->user_name(),
					'modified_on'        => date('Y-m-d H:i:s', time())
				);
				
				if ($status == 0 || $status == 4)
				{
					$data_spj_pelaksana['ttd']     = 0;
				}
				
				$this->db->where("id", $spj_pelaksana_id);
				$hasil_spj_pelaksana = $this->db->update("z_spj_pelaksana", $data_spj_pelaksana);
				if ($hasil_spj_pelaksana)
				{
					$data_delete_spj_pelaksana_detail['deleted'] = 1;
					$this->db->where("spj_id", $spj_id);
					$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
					$this->db->where("internal_id", $internal_id);
					$hapus_pelaksana_detail = $this->db->update("z_spj_pelaksana_detail", $data_delete_spj_pelaksana_detail);
					if ($hapus_pelaksana_detail)
					{
						for ($b=0; $b < $jumlah_biaya; $b++)
						{
							$data_spj_pelaksana_detail = array(
								'spj_id'           		 => $spj_id,
								'spj_pelaksana_id' 		 => $spj_pelaksana_id,
								'spj_jenis_id'     		 => $spj_jenis_id[$b],
								'spj_kategori_id'  		 => $spj_kategori_id[$b],
								'sbm_kategori_id'  		 => $sbm_kategori_id[$b],
								'internal_id'      		 => $internal_id,
								'rincian'          		 => $rincian[$b],
								'jumlah_hari'      		 => (float)str_replace('.', '', $jumlah_hari[$b]),
								'nominal'          		 => (float)str_replace('.', '', $nominal[$b]),
								'total'            		 => (float)str_replace('.', '', $total[$b]),
								'riil'             		 => $riil[$b],
								'sbm_kategori_detail_id' => $sbm_kategori_detail_id[$b],
								'keterangan'       		 => $keterangan[$b],
							);
							
							if ($pelaksana_detail_id[$b] != '')
							{
								$data_spj_pelaksana_detail['modified_by']       = $this->auth->user_id();
								$data_spj_pelaksana_detail['modified_username'] = $this->auth->user_name();
								$data_spj_pelaksana_detail['modified_on']       = date('Y-m-d H:i:s', time());
								$data_spj_pelaksana_detail['deleted'] = 0;
								$this->db->where("id", $pelaksana_detail_id[$b]);
								$this->db->update("z_spj_pelaksana_detail", $data_spj_pelaksana_detail);
							}
							else
							{
								$data_spj_pelaksana_detail['created_by']       = $this->auth->user_id();
								$data_spj_pelaksana_detail['created_username'] = $this->auth->user_name();
								$data_spj_pelaksana_detail['created_on']       = date('Y-m-d H:i:s', time());
								$this->spj_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
							}
						}
						return true;
					}
					else
					{
						return false;
					}
				}
				else
				{
					return false;
				}
			}
			else if ($metode == 'SINGLE-ADD')
			{
				if ($pelaksana_tugas != 'ALL')
				{
					$cek_pelaksana = $this->spj_model->cek_pelaksana_tugas($pelaksana_tugas);
					if ($cek_pelaksana)
					{
						if ($cek_pelaksana->kategori == 'EKSTERNAL')
						{
							$instansi_satker = $cek_pelaksana->eksternal_instansi;
						}
						else
						{
							$instansi_satker = $instansi;
						}
						$cek_spj = $this->spj_model->cek_pelaksana_spj($internal_id, $pelaksana_tugas);
						if (!$cek_spj)
						{
							$data_spj_pelaksana = array(
								'spj_id'              => $spj_id,
								'internal_id'         => $internal_id,
								'internal_lokasi_id'  => $internal_lokasi_id,
								'internal_auditor_id' => $cek_pelaksana->id,
								'auditor_id'          => $cek_pelaksana->auditor_id,
								'nip'                 => $cek_pelaksana->eksternal_nip,
								'nama'                => $cek_pelaksana->eksternal_nama,
								'pangkat_golongan'    => $cek_pelaksana->eksternal_panggol,
								'jabatan'             => $cek_pelaksana->eksternal_jabatan,
								'instansi'            => $instansi_satker,
								'golongan_biaya'      => $cek_pelaksana->golongan_biaya_peserta,
								'jenis_angkutan'      => $jenis_angkutan,
								'date'                => $tanggal_penugasan,
								'start_date'          => $start_date,
								'end_date'            => $end_date,
								'sort_order'          => $cek_pelaksana->sort_order,
								'created_by'          => $this->auth->user_id(),
								'created_username'    => $this->auth->user_name(),
								'created_on'          => date('Y-m-d H:i:s', time())
							);
							$hasil_spj_pelaksana = $this->spj_pelaksana_model->insert($data_spj_pelaksana);
							if ($hasil_spj_pelaksana)
							{
								for ($b=0; $b < $jumlah_biaya; $b++)
								{
									$data_spj_pelaksana_detail = array(
										'spj_id'           		 => $spj_id,
										'spj_pelaksana_id' 		 => $hasil_spj_pelaksana,
										'spj_jenis_id'     		 => $spj_jenis_id[$b],
										'spj_kategori_id'  		 => $spj_kategori_id[$b],
										'sbm_kategori_id'  		 => $sbm_kategori_id[$b],
										'internal_id'      		 => $internal_id,
										'rincian'          		 => $rincian[$b],
										'jumlah_hari'      		 => (float)str_replace('.', '', $jumlah_hari[$b]),
										'nominal'          		 => (float)str_replace('.', '', $nominal[$b]),
										'total'            		 => (float)str_replace('.', '', $total[$b]),
										'riil'             		 => $riil[$b],
										'sbm_kategori_detail_id' => $sbm_kategori_detail_id[$b],
										'keterangan'       		 => $keterangan[$b],
										'created_by'       		 => $this->auth->user_id(),
										'created_username' 		 => $this->auth->user_name(),
										'created_on'       		 => date('Y-m-d H:i:s', time())
									);
									$this->spj_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
								}
								
								return true;
							}
							else
							{
								return false;
							}
						}
						else
						{
							return false;
						}
					}
					else
					{
						return false;
					}
				}
				else
				{
					for ($a=0; $a < $jumlah_pelaksana; $a++)
					{
						$cek_pelaksana = $this->spj_model->cek_pelaksana_tugas($internal_auditor_id[$a]);
						if ($cek_pelaksana)
						{
							if ($cek_pelaksana->kategori == 'EKSTERNAL')
							{
								$instansi_satker = $cek_pelaksana->eksternal_instansi;
							}
							else
							{
								$instansi_satker = $instansi;
							}
							$cek_spj = $this->spj_model->cek_pelaksana_spj($internal_id, $internal_auditor_id[$a]);
							if (!$cek_spj)
							{
								$data_spj_pelaksana = array(
									'spj_id'              => $spj_id,
									'internal_id'         => $internal_id,
									'internal_lokasi_id'  => $internal_lokasi_id,
									'internal_auditor_id' => $cek_pelaksana->id,
									'auditor_id'          => $cek_pelaksana->auditor_id,
									'nip'                 => $cek_pelaksana->eksternal_nip,
									'nama'                => $cek_pelaksana->eksternal_nama,
									'pangkat_golongan'    => $cek_pelaksana->eksternal_panggol,
									'jabatan'             => $cek_pelaksana->eksternal_jabatan,
									'instansi'            => $instansi_satker,
									'golongan_biaya'      => $cek_pelaksana->golongan_biaya_peserta,
									'jenis_angkutan'      => $jenis_angkutan,
									'date'                => $tanggal_penugasan,
									'start_date'          => $start_date,
									'end_date'            => $end_date,
									'sort_order'          => $cek_pelaksana->sort_order,
									'created_by'          => $this->auth->user_id(),
									'created_username'    => $this->auth->user_name(),
									'created_on'          => date('Y-m-d H:i:s', time())
								);
								$hasil_spj_pelaksana = $this->spj_pelaksana_model->insert($data_spj_pelaksana);
								if ($hasil_spj_pelaksana)
								{
									for ($b=0; $b < $jumlah_biaya; $b++)
									{
										$data_spj_pelaksana_detail = array(
											'spj_id'           		 => $spj_id,
											'spj_pelaksana_id' 		 => $hasil_spj_pelaksana,
											'spj_jenis_id'     		 => $spj_jenis_id[$b],
											'spj_kategori_id'  		 => $spj_kategori_id[$b],
											'sbm_kategori_id'  		 => $sbm_kategori_id[$b],
											'internal_id'      		 => $internal_id,
											'rincian'          		 => $rincian[$b],
											'jumlah_hari'      		 => (float)str_replace('.', '', $jumlah_hari[$b]),
											'nominal'          		 => (float)str_replace('.', '', $nominal[$b]),
											'total'            		 => (float)str_replace('.', '', $total[$b]),
											'riil'             		 => $riil[$b],
											'sbm_kategori_detail_id' => $sbm_kategori_detail_id[$b],
											'keterangan'       		 => $keterangan[$b],
											'created_by'       		 => $this->auth->user_id(),
											'created_username' 		 => $this->auth->user_name(),
											'created_on'       		 => date('Y-m-d H:i:s', time())
										);
										$this->spj_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
									}
								}
							}
						}
					}
					return true;
				}
			}
			else
			{
				$pengkodean     = 'P-SPJ';
				$nospj          = $this->spj_model->ambilnomor($pengkodean);
				$no_spj         = $nospj;
				$update_spj     = $no_spj + 1;
				$kode_pengajuan = $pengkodean.'-'.date('Y').date('m').date('d').'-'.$no_spj;
				$this->audit_internal_model->updatenomor($pengkodean, $update_spj);
				
				$data_spj = array(
					'internal_id'       => $internal_id,
					'uraian'            => $uraian,
					'tahun_anggaran'    => $tahun_anggaran,
					'kode_pengajuan'    => $kode_pengajuan,
					'ppk_id'   			=> $ppk_id,
					'bendahara_id'    	=> $bendahara_id,
					'created_by'        => $this->auth->user_id(),
					'created_username'  => $this->auth->user_name(),
					'created_on'        => date('Y-m-d H:i:s', time()),
					'modified_by'       => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on'       => date('Y-m-d H:i:s', time())
				);
				$hasil_spj = $this->spj_model->insert($data_spj);
				if ($hasil_spj)
				{
					if ($pelaksana_tugas != 'ALL')
					{
						$cek_pelaksana = $this->spj_model->cek_pelaksana_tugas($pelaksana_tugas);
						if ($cek_pelaksana)
						{
							if ($cek_pelaksana->kategori == 'EKSTERNAL')
							{
								$instansi_satker = $cek_pelaksana->eksternal_instansi;
							}
							else
							{
								$instansi_satker = $instansi;
							}
							$cek_spj = $this->spj_model->cek_pelaksana_spj($internal_id, $pelaksana_tugas);
							if (!$cek_spj)
							{
								$data_spj_pelaksana = array(
									'spj_id'              => $hasil_spj,
									'internal_id'         => $internal_id,
									'internal_lokasi_id'  => $internal_lokasi_id,
									'internal_auditor_id' => $cek_pelaksana->id,
									'auditor_id'          => $cek_pelaksana->auditor_id,
									'nip'                 => $cek_pelaksana->eksternal_nip,
									'nama'                => $cek_pelaksana->eksternal_nama,
									'pangkat_golongan'    => $cek_pelaksana->eksternal_panggol,
									'jabatan'             => $cek_pelaksana->eksternal_jabatan,
									'instansi'            => $instansi_satker,
									'golongan_biaya'      => $cek_pelaksana->golongan_biaya_peserta,
									'jenis_angkutan'      => $jenis_angkutan,
									'date'                => $tanggal_penugasan,
									'start_date'          => $start_date,
									'end_date'            => $end_date,
									'sort_order'          => $cek_pelaksana->sort_order,
									'created_by'          => $this->auth->user_id(),
									'created_username'    => $this->auth->user_name(),
									'created_on'          => date('Y-m-d H:i:s', time())
								);
								$hasil_spj_pelaksana = $this->spj_pelaksana_model->insert($data_spj_pelaksana);
								if ($hasil_spj_pelaksana)
								{
									for ($b=0; $b < $jumlah_biaya; $b++)
									{
										$data_spj_pelaksana_detail = array(
											'spj_id'           		 => $hasil_spj,
											'spj_pelaksana_id' 		 => $hasil_spj_pelaksana,
											'spj_jenis_id'     		 => $spj_jenis_id[$b],
											'spj_kategori_id'  		 => $spj_kategori_id[$b],
											'sbm_kategori_id'  		 => $sbm_kategori_id[$b],
											'internal_id'      		 => $internal_id,
											'rincian'          		 => $rincian[$b],
											'jumlah_hari'      		 => (float)str_replace('.', '', $jumlah_hari[$b]),
											'nominal'          		 => (float)str_replace('.', '', $nominal[$b]),
											'total'            		 => (float)str_replace('.', '', $total[$b]),
											'riil'             		 => $riil[$b],
											'sbm_kategori_detail_id' => $sbm_kategori_detail_id[$b],
											'keterangan'       		 => $keterangan[$b],
											'created_by'       		 => $this->auth->user_id(),
											'created_username' 		 => $this->auth->user_name(),
											'created_on'       		 => date('Y-m-d H:i:s', time())
										);
										$this->spj_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
									}
								}
							}
						}
					}
					else
					{
						for ($a=0; $a < $jumlah_pelaksana; $a++)
						{
							$cek_pelaksana = $this->spj_model->cek_pelaksana_tugas($internal_auditor_id[$a]);
							if ($cek_pelaksana)
							{
								if ($cek_pelaksana->kategori == 'EKSTERNAL')
								{
									$instansi_satker = $cek_pelaksana->eksternal_instansi;
								}
								else
								{
									$instansi_satker = $instansi;
								}
								$cek_spj = $this->spj_model->cek_pelaksana_spj($internal_id, $internal_auditor_id[$a]);
								if (!$cek_spj)
								{
									$data_spj_pelaksana = array(
										'spj_id'              => $hasil_spj,
										'internal_id'         => $internal_id,
										'internal_lokasi_id'  => $internal_lokasi_id,
										'internal_auditor_id' => $cek_pelaksana->id,
										'auditor_id'          => $cek_pelaksana->auditor_id,
										'nip'                 => $cek_pelaksana->eksternal_nip,
										'nama'                => $cek_pelaksana->eksternal_nama,
										'pangkat_golongan'    => $cek_pelaksana->eksternal_panggol,
										'jabatan'             => $cek_pelaksana->eksternal_jabatan,
										'instansi'        	  => $instansi_satker,
										'golongan_biaya'      => $cek_pelaksana->golongan_biaya_peserta,
										'jenis_angkutan'      => $jenis_angkutan,
										'date'                => $tanggal_penugasan,
										'start_date'          => $start_date,
										'end_date'            => $end_date,
										'sort_order'          => $cek_pelaksana->sort_order,
										'created_by'          => $this->auth->user_id(),
										'created_username'    => $this->auth->user_name(),
										'created_on'          => date('Y-m-d H:i:s', time())
									);
									$hasil_spj_pelaksana = $this->spj_pelaksana_model->insert($data_spj_pelaksana);
									if ($hasil_spj_pelaksana)
									{
										for ($b=0; $b < $jumlah_biaya; $b++)
										{
											$data_spj_pelaksana_detail = array(
												'spj_id'           		 => $hasil_spj,
												'spj_pelaksana_id' 		 => $hasil_spj_pelaksana,
												'spj_jenis_id'     		 => $spj_jenis_id[$b],
												'spj_kategori_id'  		 => $spj_kategori_id[$b],
												'sbm_kategori_id'  		 => $sbm_kategori_id[$b],
												'internal_id'      		 => $internal_id,
												'rincian'          		 => $rincian[$b],
												'jumlah_hari'      		 => (float)str_replace('.', '', $jumlah_hari[$b]),
												'nominal'          		 => (float)str_replace('.', '', $nominal[$b]),
												'total'            		 => (float)str_replace('.', '', $total[$b]),
												'riil'             		 => $riil[$b],
												'sbm_kategori_detail_id' => $sbm_kategori_detail_id[$b],
												'keterangan'       		 => $keterangan[$b],
												'created_by'       		 => $this->auth->user_id(),
												'created_username' 		 => $this->auth->user_name(),
												'created_on'       		 => date('Y-m-d H:i:s', time())
											);
											$this->spj_pelaksana_detail_model->insert($data_spj_pelaksana_detail);
										}
									}
								}
							}
						}
					}
					
					$this->save_spj_log(base64_encode($hasil_spj), base64_encode($internal_id), base64_encode('Draft telah berhasil dibuat'), base64_encode(0), base64_encode(null));
					
					return $hasil_spj;
				}
				else
				{
					return false;
				}
			}
		}
		else
		{
			return false;
		}
	}

	public function delete_spj()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = $this->input->post('internal_id');
		$spj_id      = $this->input->post('spj_id');

		$data = array(
			'deleted' 			=> 1,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $spj_id);
		$hasil = $this->db->update("z_spj", $data);
		if ($hasil) {
			$this->db->select("*", false);
			$this->db->from("z_spj_pelaksana");
			$this->db->where("deleted", 0);
			$this->db->where("internal_id", $internal_id);
			$this->db->where("spj_id", $spj_id);
			$cek_pelaksana = $this->db->get()->row();
			if ($cek_pelaksana) {
				$this->db->where("internal_id", $internal_id);
				$this->db->where("spj_id", $spj_id);
				$this->db->update("z_spj_pelaksana", $data);
			}

			return true;
		} else {
			return false;
		}
	}
	
	public function save_spj_narsum()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id              = $this->input->post('spj_id');
		$internal_id         = $this->input->post('internal_id');
		$internal_auditor_id = $this->input->post('internal_auditor_id');
		$spj_pelaksana_id    = $this->input->post('spj_pelaksana_id');
		$uraian              = $this->input->post('uraian');
		$tahun_anggaran      = $this->input->post('tahun_anggaran');
		
		// Data Narasumber
		$nip                          = $this->input->post('nip');
		$nama                         = $this->input->post('nama');
		$jabatan                      = $this->input->post('jabatan');
		$pangkat_golongan_id          = $this->input->post('pangkat_golongan_id');
		$pangkat_golongan             = $this->input->post('pangkat_golongan');
		$instansi                     = $this->input->post('instansi');
		$npwp                         = $this->input->post('npwp');
		$bank_id                      = $this->input->post('bank_id');
		$rekening_no                  = $this->input->post('rekening_no');
		$rekening_nama                = $this->input->post('rekening_nama');
		$no_telp                      = $this->input->post('no_telp');
		$email                        = $this->input->post('email');
		$sbm_honorarium_narasumber_id = $this->input->post('sbm_honorarium_narasumber_id');
		$tarif_jam                    = $this->input->post('tarif_jam');
		$tarif_nominal                = $this->input->post('tarif_nominal');
		$tarif_pph                    = $this->input->post('tarif_pph');
		$tarif_pph_persentase         = $this->input->post('tarif_pph_persentase');
		$tarif_total                  = $this->input->post('tarif_total');
		
		$ppk_id						  = 63;
		$bendahara_id 			 	  = 213;
		
		if ($pangkat_golongan_id != '')
		{
			$pangkat_golongan_id = $pangkat_golongan_id;
		}
		else
		{
			$pangkat_golongan_id = 0;
		}
		
		if ($spj_id)
		{
			$hasil_spj = $spj_id;
		}
		else
		{
			$cek_spj_narsum = $this->spj_model->cek_spj_narsum($internal_id);
			if ($cek_spj_narsum)
			{
				$hasil_spj = $cek_spj_narsum->id;
			}
			else
			{
				$pengkodean     = 'P-SPJ';
				$nospj          = $this->spj_model->ambilnomor($pengkodean);
				$no_spj         = $nospj;
				$update_spj     = $no_spj + 1;
				$kode_pengajuan = $pengkodean.'-'.date('Y').date('m').date('d').'-'.$no_spj;
				$this->audit_internal_model->updatenomor($pengkodean, $update_spj);
				
				$data_spj = array(
					'internal_id'       => $internal_id,
					'uraian'            => $uraian,
					'tahun_anggaran'    => $tahun_anggaran,
					'kode_pengajuan'    => $kode_pengajuan,
					'kategori'          => 2,
					'ppk_id'   		    => $ppk_id,
					'bendahara_id'    	=> $bendahara_id,
					'created_by'        => $this->auth->user_id(),
					'created_username'  => $this->auth->user_name(),
					'created_on'        => date('Y-m-d H:i:s', time()),
					'modified_by'       => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on'       => date('Y-m-d H:i:s', time())
				);
				$hasil_spj = $this->spj_model->insert($data_spj);
				if ($hasil_spj)
				{
					$this->save_spj_log(base64_encode($hasil_spj), base64_encode($internal_id), base64_encode('Draft telah berhasil dibuat'), base64_encode(0), base64_encode(null));
				}
			}
		}
		
		if ($hasil_spj)
		{
			$data_spj_pelaksana = array(
				'spj_id'                       => $hasil_spj,
				'internal_id'                  => $internal_id,
				'internal_auditor_id'          => $internal_auditor_id,
				'nip'                          => $nip,
				'nama'                         => $nama,
				'pangkat_golongan'             => $pangkat_golongan,
				'pangkat_golongan_id'          => $pangkat_golongan_id,
				'jabatan'                      => $jabatan,
				'instansi'                     => $instansi,
				'npwp'                         => $npwp,
				'bank_id'                      => $bank_id,
				'rekening_no'                  => $rekening_no,
				'rekening_nama'                => $rekening_nama,
				'no_telp'                      => $no_telp,
				'email'                        => $email,
				'sbm_honorarium_narasumber_id' => $sbm_honorarium_narasumber_id,
				'tarif_jam'                    => $tarif_jam,
				'tarif_nominal'                => (float)str_replace('.', '', $tarif_nominal),
				'tarif_pph'                    => (float)str_replace('.', '', $tarif_pph),
				'tarif_pph_persentase'         => $tarif_pph_persentase,
				'tarif_total'                  => (float)str_replace('.', '', $tarif_total),
			);
			
			if ($spj_pelaksana_id != null)
			{
				$cek_spj = $this->spj_model->get_spj_pelaksana_narsum($spj_pelaksana_id);
				if ($cek_spj)
				{
					$data_spj_pelaksana['modified_by']       = $this->auth->user_id();
					$data_spj_pelaksana['modified_username'] = $this->auth->user_name();
					$data_spj_pelaksana['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $spj_pelaksana_id);
					$this->db->update("z_spj_pelaksana_narsum", $data_spj_pelaksana);

					$this->save_peserta_luar(trim($nama), $nip, $jabatan, $pangkat_golongan, $instansi, $npwp, $bank_id, $rekening_no, $rekening_nama, $no_telp, $email);
				}
				else
				{
					return false;
				}
			}
			else
			{
				$cek_spj = $this->spj_model->cek_pelaksana_narsum_spj($internal_id, $internal_auditor_id);
				if (!$cek_spj)
				{
					$data_spj_pelaksana['created_by']       = $this->auth->user_id();
					$data_spj_pelaksana['created_username'] = $this->auth->user_name();
					$data_spj_pelaksana['created_on']       = date('Y-m-d H:i:s', time());
					$this->spj_pelaksana_narsum_model->insert($data_spj_pelaksana);

					$this->save_peserta_luar(trim($nama), $nip, $jabatan, $pangkat_golongan, $instansi, $npwp, $bank_id, $rekening_no, $rekening_nama, $no_telp, $email);
				}
			}
			
			return $hasil_spj;
		}
		else
		{
			return false;
		}
	}
	
	public function save_spj_nonperjadin()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id						       = $this->input->post('spj_non_id');
		$spj_non_detail_id					 = $this->input->post('spj_non_detail_id');
		$internal_id					       = $this->input->post('internal_id');
		$pemeliharaan_kode					       = $this->input->post('pemeliharaan_kode');
		$kategori_nonspj			       = $this->input->post('kategori_nonspj');
		$tahun_anggaran  			       = $this->input->post('tahun_anggaran');
		$pegawai_id  					       = $this->input->post('pegawai_id');
		$satker_id  					       = $this->input->post('satker_id');
		$jenis_belanja_id  		       = $this->input->post('jenis_belanja_id');
		$jenis_belanja_sub_id        = $this->input->post('jenis_belanja_sub_id');
		$jenis_belanja_sub_detail_id = $this->input->post('jenis_belanja_sub_detail_id');
		$pajak_unsur  				       = $this->input->post('pajak_unsur');
		$pajak_dpp  					       = $this->input->post('pajak_dpp');
		$pajak_nominal  		         = $this->input->post('pajak_nominal');
		$jenis_pajak_id  			       = $this->input->post('jenis_pajak_id');
		$jenis_pajak_tarif         	 = $this->input->post('jenis_pajak_tarif');
		$jenis_pajak_nominal         = $this->input->post('jenis_pajak_nominal');
		$uraian  							       = $this->input->post('uraian');
		$tanggal_kuitansi  				 	 = $this->input->post('tanggal_kuitansi');
		$nomor_kuitansi  						 = $this->input->post('nomor_kuitansi');
		$supplier_id  						   = $this->input->post('supplier_id');
		$supplier_nama_alias  			 = $this->input->post('supplier_nama_alias');
		$supplier_nama_perusahaan    = $this->input->post('supplier_nama_perusahaan');
		$supplier_npwp  						 = $this->input->post('supplier_npwp');
		
		// DETAIL NON SPJ
		$kategori  					         = $this->input->post('kategori');
		$kuantitas  			 		       = $this->input->post('kuantitas');
		$harga  							       = $this->input->post('harga');
		$hari  							         = $this->input->post('hari');
		$jumlah  							       = $this->input->post('jumlah');
		$keterangan  							   = $this->input->post('keterangan');
		
		// LAMPIRAN
		$jenis_lampiran  		         = $this->input->post('jenis_lampiran');
		$keterangan_lampiran         = $this->input->post('keterangan_lampiran');
		
		$ppk_id 		             = $this->input->post('ppk_id');
		$bendahara_id                = 213;
		
		if ($supplier_id == '0')
		{
			if ($supplier_nama_alias != '')
			{
				$data_supplier = array(
					"nama_alias"    	=> $supplier_nama_alias,
					"nama_perusahaan" => $supplier_nama_perusahaan,
					"npwp"    				=> $supplier_npwp,
				);
				$supplier_id = $this->manajemen_supplier_model->insert($data_supplier);
			}
		}
		
		if ($internal_id == '') { $internal_id = 0; }
		if ($supplier_id == '') { $supplier_id = 0; }
		if ($pajak_unsur == '') { $pajak_unsur = 0; }
		if ($pajak_dpp == '') { $pajak_dpp = 0; }
		if ($pajak_nominal == '') { $pajak_nominal = 0; }
		if ($tanggal_kuitansi == '') { $tanggal_kuitansi = null; }
		
		$pegawai = $this->spj_non_model->get_manajemen_pegawai($pegawai_id);
		if ($pegawai)
		{
			$pegawai_id   = $pegawai->id;
			$pegawai_nip  = $pegawai->nip;
			$pegawai_nama = $pegawai->nama;
		}
		else
		{
			$pegawai_id   = 0;
			$pegawai_nip  = 0;
			$pegawai_nama = null;
		}
		
		if ($pajak_unsur == 1) {
			if (COUNT($jenis_pajak_id) > 0) {
				for ($i = 0; $i < COUNT($jenis_pajak_id); $i++) {
					$data_pajak[] = array(
						'jenis_pajak_id' 			=> $jenis_pajak_id[$i],
						'jenis_pajak_tarif'   => $jenis_pajak_tarif[$i],
						'jenis_pajak_nominal' => (float)str_replace('.', '', $jenis_pajak_nominal[$i]),
					);
				}
				$pajak_jenis = json_encode($data_pajak);
			} else {
				$pajak_jenis = null;
			}
		} else {
			$pajak_jenis = null;
		}
		
		$data = array(
			'internal_id'                 => $internal_id,
			'kategori'                    => $kategori_nonspj,
			'pegawai_id'    		          => $pegawai_id,
			'pegawai_nip'    		          => $pegawai_nip,
			'pegawai_nama'    	          => $pegawai_nama,
			'satker_id'    			          => $satker_id,
			'jenis_belanja_id'            => $jenis_belanja_id,
			'jenis_belanja_sub_id'        => $jenis_belanja_sub_id,
			'jenis_belanja_sub_detail_id' => $jenis_belanja_sub_detail_id,
			'pajak_unsur'    		          => $pajak_unsur,
			'pajak_dpp'    			          => (float)str_replace('.', '', $pajak_dpp),
			'pajak_jenis'    		          => $pajak_jenis,
			'pajak_nominal'    	          => (float)str_replace('.', '', $pajak_nominal),
			'uraian'    			            => $uraian,
			'tahun_anggaran'              => $tahun_anggaran,
			'tanggal_kuitansi'            => $tanggal_kuitansi,
			'nomor_kuitansi'              => $nomor_kuitansi,
			'supplier_id'                 => $supplier_id,
			'supplier_nama_alias'         => $supplier_nama_alias,
			'supplier_nama_perusahaan'    => $supplier_nama_perusahaan,
			'supplier_npwp'               => $supplier_npwp,
			'ppk_id'               				=> $ppk_id,
			'bendahara_id'               	=> $bendahara_id,
		);
		
		if ($spj_non_id != '')
		{
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $spj_non_id);
			$this->db->update("z_spj_non", $data);
			
			$data_delete_detail['deleted'] = 1;
			$this->db->where("spj_non_id", $spj_non_id);
			$hapus_detail = $this->db->update("z_spj_non_detail", $data_delete_detail);
			if ($hapus_detail)
			{
				for ($i=0; $i < COUNT($kategori); $i++)
				{
					$data_detail = array(
						'spj_non_id' => $spj_non_id,
						'kategori' 	 => $kategori[$i],
						'kuantitas'  => (float)str_replace('.', '', $kuantitas[$i]),
						'harga' 		 => (float)str_replace('.', '', $harga[$i]),
						'hari' 		   => (float)str_replace('.', '', $hari[$i]),
						'jumlah' 		 => (float)str_replace('.', '', $jumlah[$i]),
						'keterangan' => $keterangan[$i],
					);
					
					if ($spj_non_detail_id[$i] != '')
					{
						$data_detail['deleted']           = 0;
						$data_detail['modified_by']       = $this->auth->user_id();
						$data_detail['modified_username'] = $this->auth->user_name();
						$data_detail['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $spj_non_detail_id[$i]);
						$this->db->update("z_spj_non_detail", $data_detail);
					}
					else
					{
						$data_detail['created_by']       = $this->auth->user_id();
						$data_detail['created_username'] = $this->auth->user_name();
						$data_detail['created_on']       = date('Y-m-d H:i:s', time());
						$this->spj_non_detail_model->insert($data_detail);
					}
				}
			}
			
			$hasil = $spj_non_id;
		}
		else
		{
			$pengkodean     = 'P-NON-SPJ';
			$nospj          = $this->spj_non_model->ambilnomor($pengkodean);
			$no_spj         = $nospj;
			$update_spj     = $no_spj + 1;
			$kode_pengajuan = $pengkodean.'-'.date('Y').date('m').date('d').'-'.$no_spj;
			$this->spj_non_model->updatenomor($pengkodean, $update_spj);
			$data['kode_pengajuan']    = $kode_pengajuan;
			if ($supplier_id != '')
			{
				$ttd_id_penerima 	 = 0;
				$ttd_nama_penerima = $supplier_nama_perusahaan;
			}
			else
			{
				$ttd_id_penerima 	 = $pegawai_id;
				$ttd_nama_penerima = $pegawai_nama;
			}
			$data['ttd_id_penerima']   = $ttd_id_penerima;
			$data['ttd_nama_penerima'] = $ttd_nama_penerima;
			$data['created_by']        = $this->auth->user_id();
			$data['created_username']  = $this->auth->user_name();
			$data['created_on']        = date('Y-m-d H:i:s', time());
			
			$hasil = $this->spj_non_model->insert($data);
			if ($hasil)
			{
				for ($i=0; $i < COUNT($kategori); $i++)
				{
					$data_detail = array(
						'spj_non_id'       => $hasil,
						'kategori' 	       => $kategori[$i],
						'kuantitas'        => (float)str_replace('.', '', $kuantitas[$i]),
						'harga' 		       => (float)str_replace('.', '', $harga[$i]),
						'hari' 		         => (float)str_replace('.', '', $hari[$i]),
						'jumlah' 		       => (float)str_replace('.', '', $jumlah[$i]),
						'keterangan' 			 => $keterangan[$i],
						'created_by' 		   => $this->auth->user_id(),
						'created_username' => $this->auth->user_name(),
						'created_on' 		   => date('Y-m-d H:i:s', time()),
					);
					$this->spj_non_detail_model->insert($data_detail);
				}
				
				$fileStatus = false;
				$uploaddir  = './uploads/lampiran/espj/';
				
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
						$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
						$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
						$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
						$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
						$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
						$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
						$size_file  = $_FILES['files']['size'][$key];
						$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
						$files[]    = $nama_file;
						$config['file_name'] = $nama_file;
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
									"kode"             => $hasil,
									"spj_non_id" 	   => $hasil,
									"jenis" 		   => $jenis_lampiran,
									"kategori"         => 'BUKTI NON SPJ',
									"file_pendukung"   => $upload['file_name'],
									"file_ukuran"      => $size_file,
									"file_tipe"        => strtolower($ext_file),
									"keterangan"       => $keterangan_lampiran,
									"created_by"       => $this->auth->user_id(),
									"created_username" => $this->auth->user_name(),
									"created_on"       => date('Y-m-d H:i:s', time()),
								);
								$this->spj_non_lampiran_model->insert($data_lampiran);
							}
						}
					}
				}
				
				// BMN 
				if ($pemeliharaan_kode != '') {
					$this->db->select("*", false);
					$this->db->from("z_bmn_pemeliharaan");
					$this->db->where("deleted", 0);
					$this->db->where("kode_pengajuan", $pemeliharaan_kode);
					$cek_pemeliharaan = $this->db->get()->row();
					if ($cek_pemeliharaan) {
						$data_pemeliharaan = array(
							'ref_nonperjadin_id' => $hasil,
							'modified_by'        => $this->auth->user_id(),
							'modified_username'  => $this->auth->user_name(),
							'modified_on'        => date('Y-m-d H:i:s', time())
						);
						$this->db->where("kode_pengajuan", $pemeliharaan_kode);
						$this->db->update("z_bmn_pemeliharaan", $data_pemeliharaan);
					}
				}
				
				$this->save_spj_nonperjadin_log(base64_encode($hasil), base64_encode('Draft telah berhasil dibuat'), base64_encode(0), base64_encode(null));
			}
		}
		
		if ($hasil)
		{
			return $hasil;
		}
		else
		{
			return false;
		}
	}

	public function save_spj_belanja()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id			 = $this->input->post('spj_belanja_id');
		$tahun_anggaran			 = $this->input->post('tahun_anggaran');
		$pegawai_id				 = $this->input->post('pegawai_id');
		$jenis_belanja_id  		 = $this->input->post('jenis_belanja_id');
		$nomor        			 = $this->input->post('nomor');
		$tanggal 				 = $this->input->post('tanggal');
		$jenis_spp_id  			 = $this->input->post('jenis_spp_id');
		$jenis_spp_sub_id  		 = $this->input->post('jenis_spp_sub_id');
		$jenis_spp_sub_detail_id = $this->input->post('jenis_spp_sub_detail_id');
		$uraian  			     = $this->input->post('uraian');
		$nilai  				 = $this->input->post('nilai');
		$potongan  				 = $this->input->post('potongan');
		$total  				 = $this->input->post('total');
		$satker_id  			 = $this->input->post('satker_id');
		$realisasi_satker_id     = $this->input->post('realisasi_satker_id');
		$ppk_id  				 = $this->input->post('ppk_id');
		$bendahara_id			 = 213;
		
		// DETAIL
		$id_detail				 = $this->input->post('id_detail');
		$kategori_detail		 = $this->input->post('kategori_detail');
		$akun					 = $this->input->post('akun');
		$nominal				 = $this->input->post('nominal');
		
		// LAMPIRAN
		$jenis_lampiran  		 = $this->input->post('jenis_lampiran');
		$keterangan_lampiran     = $this->input->post('keterangan_lampiran');
		
		if ($tanggal == '') { $tanggal = null; }
		
		$pegawai = $this->spj_belanja_model->get_manajemen_pegawai($pegawai_id);
		if ($pegawai) {
			$pegawai_id   = $pegawai->id;
			$pegawai_nip  = $pegawai->nip;
			$pegawai_nama = $pegawai->nama;
		} else {
			$pegawai_id   = 0;
			$pegawai_nip  = 0;
			$pegawai_nama = null;
		}
	
		$data = array(
			'tahun_anggaran'          => $tahun_anggaran,
			'pegawai_id'    		  => $pegawai_id,
			'pegawai_nip'    		  => $pegawai_nip,
			'pegawai_nama'    	      => $pegawai_nama,
			'jenis_belanja_id'        => $jenis_belanja_id,
			'nomor'            		  => $nomor,
			'tanggal'            	  => $tanggal,
			'jenis_spp_id'            => $jenis_spp_id,
			'jenis_spp_sub_id'        => $jenis_spp_sub_id,
			'jenis_spp_sub_detail_id' => $jenis_spp_sub_detail_id,
			'uraian'    			  => $uraian,
			'nilai'    	          	  => (float)str_replace('.', '', $nilai),
			'potongan'    	          => (float)str_replace('.', '', $potongan),
			'total'    	              => (float)str_replace('.', '', $total),
			'satker_id'               => $satker_id,
			'realisasi_satker_id'     => $realisasi_satker_id,
			'ppk_id'                  => $ppk_id,
			'bendahara_id'            => $bendahara_id,
		);
		
		if ($spj_belanja_id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $spj_belanja_id);
			$this->db->update("z_spj_belanja", $data);
			
			$data_delete_detail['deleted'] = 1;
			$this->db->where("spj_belanja_id", $spj_belanja_id);
			$hapus_detail = $this->db->update("z_spj_belanja_detail", $data_delete_detail);
			if ($hapus_detail) {
				for ($i=0; $i < COUNT($akun); $i++) {
					$data_detail = array(
						'spj_belanja_id' => $spj_belanja_id,
						'kategori' 	     => $kategori_detail[$i],
						'akun'           => $akun[$i],
						'nominal'        => (float)str_replace('.', '', $nominal[$i]),
					);
					
					if ($id_detail[$i] != '') {
						$data_detail['deleted']           = 0;
						$data_detail['modified_by']       = $this->auth->user_id();
						$data_detail['modified_username'] = $this->auth->user_name();
						$data_detail['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $id_detail[$i]);
						$this->db->update("z_spj_belanja_detail", $data_detail);
					} else {
						$data_detail['created_by']       = $this->auth->user_id();
						$data_detail['created_username'] = $this->auth->user_name();
						$data_detail['created_on']       = date('Y-m-d H:i:s', time());
						$this->spj_belanja_detail_model->insert($data_detail);
					}
				}
			}
			
			$hasil = $spj_belanja_id;
		} else {
			$data['created_by']        = $this->auth->user_id();
			$data['created_username']  = $this->auth->user_name();
			$data['created_on']        = date('Y-m-d H:i:s', time());
			$hasil = $this->spj_belanja_model->insert($data);
			if ($hasil) {
				for ($i=0; $i < COUNT($akun); $i++) {
					$data_detail = array(
						'spj_belanja_id'   => $hasil,
						'kategori' 	       => $kategori_detail[$i],
						'akun'             => $akun[$i],
						'nominal'          => (float)str_replace('.', '', $nominal[$i]),
						'created_by' 	   => $this->auth->user_id(),
						'created_username' => $this->auth->user_name(),
						'created_on'       => date('Y-m-d H:i:s', time()),
					);
					$this->spj_belanja_detail_model->insert($data_detail);
				}
				
				$fileStatus = false;
				$uploaddir  = './uploads/lampiran/espj/';
				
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
						$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
						$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
						$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
						$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
						$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
						$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
						$size_file  = $_FILES['files']['size'][$key];
						$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
						$files[]    = $nama_file;
						$config['file_name'] = $nama_file;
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
									"kode"             => $hasil,
									"spj_belanja_id"   => $hasil,
									"jenis" 		   => $jenis_lampiran,
									"kategori"         => 'BUKTI SPM',
									"file_pendukung"   => $upload['file_name'],
									"file_ukuran"      => $size_file,
									"file_tipe"        => strtolower($ext_file),
									"keterangan"       => $keterangan_lampiran,
									"created_by"       => $this->auth->user_id(),
									"created_username" => $this->auth->user_name(),
									"created_on"       => date('Y-m-d H:i:s', time()),
								);
								$this->spj_belanja_lampiran_model->insert($data_lampiran);
							}
						}
					}
				}
				
				$this->save_spj_belanja_log(base64_encode($hasil), base64_encode('Draft telah berhasil dibuat'), base64_encode(0), base64_encode(null));
			}
		}
		
		if ($hasil) {
			return $hasil;
		} else {
			return false;
		}
	}

	public function save_spj_kontraktual()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_kontraktual');
		$spj_kontraktual_id		     = $this->input->post('spj_kontraktual_id');
		$tahun_anggaran			     = $this->input->post('tahun_anggaran');
		$pegawai_id				     = $this->input->post('pegawai_id');
		$jenis_belanja_id  		     = $this->input->post('jenis_belanja_id');
		$nomor_kontrak        		 = $this->input->post('nomor_kontrak');
		$tanggal_kontrak        	 = $this->input->post('tanggal_kontrak');
		$tanggal_mulai_kontrak       = $this->input->post('tanggal_mulai_kontrak');
		$tanggal_selesai_kontrak     = $this->input->post('tanggal_selesai_kontrak');
		$jangka_waktu        		 = $this->input->post('jangka_waktu');
		$uraian_kontrak        		 = $this->input->post('uraian_kontrak');
		$nilai_kontrak        		 = $this->input->post('nilai_kontrak');
		$cara_pembayaran        	 = $this->input->post('cara_pembayaran');
		$supplier_id        		 = $this->input->post('supplier_id');
		$supplier_nama        		 = $this->input->post('supplier_nama');
		$supplier_npwp        		 = $this->input->post('supplier_npwp');
		$supplier_alamat        	 = $this->input->post('supplier_alamat');
		$supplier_bank_id        	 = $this->input->post('supplier_bank_id');
		$supplier_bank_nama        	 = $this->input->post('supplier_bank_nama');
		$supplier_bank_rek        	 = $this->input->post('supplier_bank_rek');
		$nilai_bast        			 = $this->input->post('nilai_bast');
		$nilai_bap        			 = $this->input->post('nilai_bap');
		$mak        			 	 = $this->input->post('mak');
		$nama_adendum        	 	 = $this->input->post('nama_adendum');
		$nomor_adendum        	 	 = $this->input->post('nomor_adendum');
		$tanggal_adendum_kontrak     = $this->input->post('tanggal_adendum_kontrak');
		$tanggal_adendum_pelaksanaan = $this->input->post('tanggal_adendum_pelaksanaan');
		$nilai_adendum        		 = $this->input->post('nilai_adendum');
		$nomor_spp        			 = $this->input->post('nomor_spp');
		$tanggal_spp 				 = $this->input->post('tanggal_spp');
		$jenis_spp_id  			 	 = $this->input->post('jenis_spp_id');
		$jenis_spp_sub_id  		     = $this->input->post('jenis_spp_sub_id');
		$jenis_spp_sub_detail_id     = $this->input->post('jenis_spp_sub_detail_id');
		$uraian_spp  			     = $this->input->post('uraian_spp');
		$nilai_spp  				 = $this->input->post('nilai_spp');
		$potongan_spp  				 = $this->input->post('potongan_spp');
		$total_spp  				 = $this->input->post('total_spp');
		$satker_id  			     = $this->input->post('satker_id');
		$realisasi_satker_id         = $this->input->post('realisasi_satker_id');
		$ppk_id  				     = $this->input->post('ppk_id');
		$bendahara_id			     = 213;
		
		// DETAIL
		$id_detail				     = $this->input->post('id_detail');
		$kategori_detail		     = $this->input->post('kategori_detail');
		$tanggal					 = $this->input->post('tanggal');
		$akun					     = $this->input->post('akun');
		$nominal				     = $this->input->post('nominal');
		
		// LAMPIRAN
		$jenis_lampiran  		     = $this->input->post('jenis_lampiran');
		$keterangan_lampiran         = $this->input->post('keterangan_lampiran');
		
		if ($tanggal_kontrak == '') { $tanggal_kontrak = null; }
		if ($tanggal_mulai_kontrak == '') { $tanggal_mulai_kontrak = null; }
		if ($tanggal_selesai_kontrak == '') { $tanggal_selesai_kontrak = null; }
		if ($jangka_waktu == '') { $jangka_waktu = 0; }
		if ($tanggal_adendum_kontrak == '') { $tanggal_adendum_kontrak = null; }
		if ($tanggal_adendum_pelaksanaan == '') { $tanggal_adendum_pelaksanaan = null; }
		if ($tanggal_spp == '') { $tanggal_spp = null; }
		
		$pegawai = $this->spj_kontraktual_model->get_manajemen_pegawai($pegawai_id);
		if ($pegawai) {
			$pegawai_id   = $pegawai->id;
			$pegawai_nip  = $pegawai->nip;
			$pegawai_nama = $pegawai->nama;
		} else {
			$pegawai_id   = 0;
			$pegawai_nip  = 0;
			$pegawai_nama = null;
		}
	
		$data = array(
			'tahun_anggaran'              => $tahun_anggaran,
			'pegawai_id'    		      => $pegawai_id,
			'pegawai_nip'    		      => $pegawai_nip,
			'pegawai_nama'    	          => $pegawai_nama,
			'jenis_belanja_id'            => $jenis_belanja_id,
			'nomor_kontrak'               => $nomor_kontrak,
			'tanggal_kontrak'             => $tanggal_kontrak,
			'tanggal_mulai_kontrak'       => $tanggal_mulai_kontrak,
			'tanggal_selesai_kontrak'     => $tanggal_selesai_kontrak,
			'jangka_waktu'                => $jangka_waktu,
			'uraian_kontrak'              => $uraian_kontrak,
			'nilai_kontrak'               => (float)str_replace('.', '', $nilai_kontrak),
			'cara_pembayaran'             => $cara_pembayaran,
			'supplier_id'                 => $supplier_id,
			'supplier_nama'               => $supplier_nama,
			'supplier_npwp'               => $supplier_npwp,
			'supplier_alamat'             => $supplier_alamat,
			'supplier_bank_id'            => $supplier_bank_id,
			'supplier_bank_nama'          => $supplier_bank_nama,
			'supplier_bank_rek'           => $supplier_bank_rek,
			'nilai_bast'           		  => (float)str_replace('.', '', $nilai_bast),
			'nilai_bap'           		  => (float)str_replace('.', '', $nilai_bap),
			'mak'           			  => $mak,
			'nama_adendum'                => $nama_adendum,
			'nomor_adendum'               => $nomor_adendum,
			'tanggal_adendum_kontrak'     => $tanggal_adendum_kontrak,
			'tanggal_adendum_pelaksanaan' => $tanggal_adendum_pelaksanaan,
			'nilai_adendum'           	  => (float)str_replace('.', '', $nilai_adendum),
			'nomor_spp'            		  => $nomor_spp,
			'tanggal_spp'            	  => $tanggal_spp,
			'jenis_spp_id'                => $jenis_spp_id,
			'jenis_spp_sub_id'            => $jenis_spp_sub_id,
			'jenis_spp_sub_detail_id'     => $jenis_spp_sub_detail_id,
			'uraian_spp'    			  => $uraian_spp,
			'nilai_spp'    	          	  => (float)str_replace('.', '', $nilai_spp),
			'potongan_spp'    	          => (float)str_replace('.', '', $potongan_spp),
			'total_spp'    	              => (float)str_replace('.', '', $total_spp),
			'satker_id'                   => $satker_id,
			'realisasi_satker_id'         => $realisasi_satker_id,
			'ppk_id'                      => $ppk_id,
			'bendahara_id'                => $bendahara_id,
		);
		
		if ($spj_kontraktual_id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $spj_kontraktual_id);
			$this->db->update("z_spj_kontraktual", $data);
			
			$data_delete_detail['deleted'] = 1;
			$this->db->where("spj_kontraktual_id", $spj_kontraktual_id);
			$hapus_detail = $this->db->update("z_spj_kontraktual_detail", $data_delete_detail);
			if ($hapus_detail) {
				for ($i=0; $i < COUNT($akun); $i++) {
					if ($tanggal[$i] == '') { $tanggal_detail = null; } else { $tanggal_detail = $tanggal[$i]; }
					$data_detail = array(
						'spj_kontraktual_id' => $spj_kontraktual_id,
						'kategori' 	     	 => $kategori_detail[$i],
						'tanggal'          	 => $tanggal_detail,
						'nomor'           	 => $akun[$i],
						'nominal'        	 => (float)str_replace('.', '', $nominal[$i]),
					);
					
					if ($id_detail[$i] != '') {
						$data_detail['deleted']           = 0;
						$data_detail['modified_by']       = $this->auth->user_id();
						$data_detail['modified_username'] = $this->auth->user_name();
						$data_detail['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $id_detail[$i]);
						$this->db->update("z_spj_kontraktual_detail", $data_detail);
					} else {
						$data_detail['created_by']       = $this->auth->user_id();
						$data_detail['created_username'] = $this->auth->user_name();
						$data_detail['created_on']       = date('Y-m-d H:i:s', time());
						$this->spj_kontraktual_detail_model->insert($data_detail);
					}
				}
			}
			
			$hasil = $spj_kontraktual_id;
		} else {
			$data['created_by']        = $this->auth->user_id();
			$data['created_username']  = $this->auth->user_name();
			$data['created_on']        = date('Y-m-d H:i:s', time());
			$hasil = $this->spj_kontraktual_model->insert($data);
			if ($hasil) {
				for ($i=0; $i < COUNT($akun); $i++) {
					if ($tanggal[$i] == '') { $tanggal_detail = null; } else { $tanggal_detail = $tanggal[$i]; }
					$data_detail = array(
						'spj_kontraktual_id' => $hasil,
						'kategori' 	         => $kategori_detail[$i],
						'tanggal'          	 => $tanggal_detail,
						'nomor'              => $akun[$i],
						'nominal'            => (float)str_replace('.', '', $nominal[$i]),
						'created_by' 	     => $this->auth->user_id(),
						'created_username'   => $this->auth->user_name(),
						'created_on'         => date('Y-m-d H:i:s', time()),
					);
					$this->spj_kontraktual_detail_model->insert($data_detail);
				}
				
				$fileStatus = false;
				$uploaddir  = './uploads/lampiran/espj/';
				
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
						$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
						$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
						$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
						$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
						$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
						$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
						$size_file  = $_FILES['files']['size'][$key];
						$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
						$files[]    = $nama_file;
						$config['file_name'] = $nama_file;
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
									"kode"               => $hasil,
									"spj_kontraktual_id" => $hasil,
									"jenis" 		   	 => $jenis_lampiran,
									"kategori"         	 => 'BUKTI KONTRAKTUAL',
									"file_pendukung"   	 => $upload['file_name'],
									"file_ukuran"      	 => $size_file,
									"file_tipe"        	 => strtolower($ext_file),
									"keterangan"       	 => $keterangan_lampiran,
									"created_by"       	 => $this->auth->user_id(),
									"created_username" 	 => $this->auth->user_name(),
									"created_on"       	 => date('Y-m-d H:i:s', time()),
								);
								$this->spj_kontraktual_lampiran_model->insert($data_lampiran);
							}
						}
					}
				}
			}
		}
		
		if ($hasil) {
			return $hasil;
		} else {
			return false;
		}
	}
	
	public function save_spj_lampiran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$kode               = $this->input->post('kode');
		$spj_id             = $this->input->post('spj_id');
		$spj_pelaksana_id   = $this->input->post('spj_pelaksana_id');
		$internal_id        = $this->input->post('internal_id');
		$kategori           = $this->input->post('kategori_lampiran');
		$jenis              = $this->input->post('jenis');
		$keterangan         = $this->input->post('keterangan');
		$uploaddir          = './uploads/lampiran/espj/';
		$fileStatus         = false;
		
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
				$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
				$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
				$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
				$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
				$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
				$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
				$size_file  = $_FILES['files']['size'][$key];
				$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
				$files[]    = $nama_file;
				$config['file_name'] = $nama_file;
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
							"spj_id"           => $spj_id,
							"spj_pelaksana_id" => $spj_pelaksana_id,
							"internal_id"      => $internal_id,
							"kode"             => $kode,
							"kategori"         => $kategori,
							"file_pendukung"   => $upload['file_name'],
							"file_ukuran"      => $size_file,
							"file_tipe"        => strtolower($ext_file),
							"keterangan"       => $keterangan,
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
						$this->spj_lampiran_model->insert($data_lampiran);
					}
				}
			}
		}
		
		return $fileStatus;
	}
	
	public function save_spj_nonperjadin_lampiran()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id   = $this->input->post('spj_non_id');
		$jenis        = $this->input->post('jenis');
		$kategori     = $this->input->post('kategori');
		$keterangan   = $this->input->post('keterangan');
		$uploaddir    = './uploads/lampiran/espj/';
		$fileStatus   = false;
		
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
				$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
				$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
				$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
				$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
				$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
				$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
				$size_file  = $_FILES['files']['size'][$key];
				$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
				$files[]    = $nama_file;
				$config['file_name'] = $nama_file;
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
							"kode"             => $spj_non_id,
							"spj_non_id" 	   => $spj_non_id,
							"jenis" 		   => $jenis,
							"kategori"         => $kategori,
							"file_pendukung"   => $upload['file_name'],
							"file_ukuran"      => $size_file,
							"file_tipe"        => strtolower($ext_file),
							"keterangan"       => $keterangan,
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
						$this->spj_non_lampiran_model->insert($data);
					}
				}
			}
		}
		
		return $fileStatus;
	}

	public function save_spj_belanja_lampiran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id = $this->input->post('spj_belanja_id');
		$jenis          = $this->input->post('jenis');
		$kategori       = $this->input->post('kategori');
		$keterangan     = $this->input->post('keterangan');
		$uploaddir      = './uploads/lampiran/espj/';
		$fileStatus     = false;
		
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
				$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
				$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
				$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
				$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
				$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
				$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
				$size_file  = $_FILES['files']['size'][$key];
				$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
				$files[]    = $nama_file;
				$config['file_name'] = $nama_file;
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
							"kode"             => $spj_belanja_id,
							"spj_belanja_id"   => $spj_belanja_id,
							"jenis" 		   => $jenis,
							"kategori"         => $kategori,
							"file_pendukung"   => $upload['file_name'],
							"file_ukuran"      => $size_file,
							"file_tipe"        => strtolower($ext_file),
							"keterangan"       => $keterangan,
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
						$this->spj_belanja_lampiran_model->insert($data);
					}
				}
			}
		}
		
		return $fileStatus;
	}

	public function save_spj_kontraktual_lampiran()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_kontraktual');
		$spj_kontraktual_id = $this->input->post('spj_kontraktual_id');
		$jenis              = $this->input->post('jenis');
		$kategori           = $this->input->post('kategori');
		$keterangan         = $this->input->post('keterangan');
		$uploaddir          = './uploads/lampiran/espj/';
		$fileStatus         = false;
		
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
				$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
				$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
				$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
				$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
				$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
				$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
				$size_file  = $_FILES['files']['size'][$key];
				$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
				$files[]    = $nama_file;
				$config['file_name'] = $nama_file;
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
							"kode"               => $spj_kontraktual_id,
							"spj_kontraktual_id" => $spj_kontraktual_id,
							"jenis" 		     => $jenis,
							"kategori"           => $kategori,
							"file_pendukung"     => $upload['file_name'],
							"file_ukuran"        => $size_file,
							"file_tipe"          => strtolower($ext_file),
							"keterangan"         => $keterangan,
							"created_by"         => $this->auth->user_id(),
							"created_username"   => $this->auth->user_name(),
							"created_on"         => date('Y-m-d H:i:s', time()),
						);
						$this->spj_kontraktual_lampiran_model->insert($data);
					}
				}
			}
		}
		
		return $fileStatus;
	}

	public function save_spj_sk_lampiran()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_sk');
		$spj_sk_id    = $this->input->post('spj_sk_id');
		$sk_master_id = $this->input->post('sk_master_id');
		$jenis        = $this->input->post('jenis');
		$kategori     = $this->input->post('kategori');
		$keterangan   = $this->input->post('keterangan');
		$uploaddir    = './uploads/lampiran/espj/';
		$fileStatus   = false;
		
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
				$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
				$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
				$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
				$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
				$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
				$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
				$size_file  = $_FILES['files']['size'][$key];
				$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
				$files[]    = $nama_file;
				$config['file_name'] = $nama_file;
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
							"spj_sk_id" 	   => $spj_sk_id,
							"sk_master_id" 	   => $sk_master_id,
							"kode"             => $spj_sk_id,
							"jenis" 		   => $jenis,
							"kategori"         => $kategori,
							"file_pendukung"   => $upload['file_name'],
							"file_ukuran"      => $size_file,
							"file_tipe"        => strtolower($ext_file),
							"keterangan"       => $keterangan,
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
						$this->spj_sk_lampiran_model->insert($data);
					}
				}
			}
		}
		
		return $fileStatus;
	}

	public function save_spj_panjer_lampiran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id   		 = $this->input->post('spj_panjer_id');
		$spj_panjer_pelaksana_id = $this->input->post('spj_panjer_pelaksana_id');
		$jenis        			 = $this->input->post('jenis');
		$kategori     			 = $this->input->post('kategori_lampiran');
		$keterangan   			 = $this->input->post('keterangan');
		$uploaddir    			 = './uploads/lampiran/espj/';
		$fileStatus   			 = false;
		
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
				$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
				$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
				$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
				$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
				$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
				$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
				$size_file  = $_FILES['files']['size'][$key];
				$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
				$files[]    = $nama_file;
				$config['file_name'] = $nama_file;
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
							"kode"             		  => $spj_panjer_id,
							"spj_panjer_id"	   		  => $spj_panjer_id,
							"spj_panjer_pelaksana_id" => $spj_panjer_pelaksana_id,
							"jenis" 		   		  => $jenis,
							"kategori"         		  => $kategori,
							"file_pendukung"   		  => $upload['file_name'],
							"file_ukuran"      		  => $size_file,
							"file_tipe"        		  => strtolower($ext_file),
							"keterangan"       		  => $keterangan,
							"created_by"       		  => $this->auth->user_id(),
							"created_username" 		  => $this->auth->user_name(),
							"created_on"       		  => date('Y-m-d H:i:s', time()),
						);
						$this->spj_panjer_lampiran_model->insert($data);
					}
				}
			}
		}
		
		return $fileStatus;
	}
	
	public function save_spj_status($status)
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = $this->input->post('internal_id');
		$spj_id      = $this->input->post('spj_id');
		$data = array(
			'status'            => $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $spj_id);
		$hasil = $this->db->update("z_spj", $data);
		if ($hasil)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	public function save_spj_nonperjadin_status($status)
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = $this->input->post('spj_non_id');
		$data = array(
			'status'            => $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		if ($status == 4 || $status == 7)
		{
			$data['verifikasi'] = 0;
		}
		$this->db->where("id", $spj_non_id);
		$hasil = $this->db->update("z_spj_non", $data);
		if ($hasil)
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	public function save_spj_belanja_status($status)
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id = $this->input->post('spj_belanja_id');

		$data = array(
			'status'            => $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		
		if ($status == 4) {
			$data['verifikasi'] = 0;
			$data['verifikasi_tanggal'] = 0;
			$data['verifikasi_pembebanan'] = 0;
			$data['verifikasi_potongan'] = 0;
			$data['verifikasi_nilai'] = 0;
			$data['verifikasi_uraian'] = 0;
			$data['verifikasi_dokumen'] = 0;
		}

		$this->db->where("id", $spj_belanja_id);
		$hasil = $this->db->update("z_spj_belanja", $data);
		if ($hasil)
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	public function save_spj_sk_status($status)
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_sk');
		$spj_sk_id = $this->input->post('spj_sk_id');
		$data = array(
			'status'            => $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		if ($status == 5) {
			$data['pembayaran_on'] = date('Y-m-d');
		}
		$this->db->where("id", $spj_sk_id);
		$hasil = $this->db->update("z_spj_sk", $data);
		if ($hasil)
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	public function save_spj_panjer_status($status)
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id = $this->input->post('spj_panjer_id');
		$data = array(
			'status'            => $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $spj_panjer_id);
		$hasil = $this->db->update("z_spj_panjer", $data);
		if ($hasil)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	public function save_spj_nonperjadin_penerima()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = $this->input->post('spj_non_id');
		$penerima   = $this->input->post('penerima');
		if ($penerima != '')
		{
			$exPenerima = explode(":", $penerima);
			$data = array(
				'ttd_penerima'      => 0,
				'ttd_id_penerima'   => $exPenerima[0],
				'ttd_nama_penerima' => $exPenerima[1],
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_non_id);
			$hasil = $this->db->update("z_spj_non", $data);
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Penerima berhasil disimpan';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Penerima gagal disimpan';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Penerima gagal disimpan';
		}
		die(json_encode($result));
	}

	public function save_spj_panjer_pic()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id = $this->input->post('spj_panjer_id');
		$pic_id  	   = $this->input->post('pic_id');
		if ($pic_id != '')
		{
			$data = array(
				'pic_id'      		=> $pic_id,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_panjer_id);
			$hasil = $this->db->update("z_spj_panjer", $data);
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'PIC uang muka berhasil disimpan';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'PIC uang muka gagal disimpan';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'PIC uang muka gagal disimpan';
		}
		die(json_encode($result));
	}
	
	public function save_spj_log($spj_id, $internal_id, $keterangan, $status, $catatan)
	{
		$this->auth->restrict('Espj.Espj.Index');
		$data = array(
			'spj_id'           => base64_decode($spj_id),
			'internal_id'      => base64_decode($internal_id),
			'keterangan'       => base64_decode($keterangan),
			'status'           => base64_decode($status),
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s')
		);
		if (base64_decode($catatan) != '')
		{
			$data['catatan'] = base64_decode($catatan);
		}
		$this->spj_log_model->insert($data);
		return true;
	}
	
	public function save_spj_nonperjadin_log($spj_id, $keterangan, $status, $catatan)
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$data = array(
			'spj_non_id'       => base64_decode($spj_id),
			'keterangan'       => base64_decode($keterangan),
			'status'           => base64_decode($status),
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s')
		);
		if (base64_decode($catatan) != '')
		{
			$data['catatan'] = base64_decode($catatan);
		}
		$this->spj_non_log_model->insert($data);
		return true;
	}

	public function save_spj_belanja_log($spj_belanja_id, $keterangan, $status, $catatan)
	{
		$this->auth->restrict('Espj.Espj.Index');
		$data = array(
			'spj_belanja_id'   => base64_decode($spj_belanja_id),
			'keterangan'       => base64_decode($keterangan),
			'status'           => base64_decode($status),
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s')
		);
		if (base64_decode($catatan) != '') {
			$data['catatan'] = base64_decode($catatan);
		}
		$this->spj_belanja_log_model->insert($data);
		return true;
	}

	public function save_spj_sk_log($spj_sk_id, $keterangan, $status, $catatan)
	{
		$this->auth->restrict('Espj.Espj.Index');
		$data = array(
			'spj_sk_id'        => base64_decode($spj_sk_id),
			'keterangan'       => base64_decode($keterangan),
			'status'           => base64_decode($status),
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s')
		);
		if (base64_decode($catatan) != '')
		{
			$data['catatan'] = base64_decode($catatan);
		}
		$this->spj_sk_log_model->insert($data);
		return true;
	}

	public function save_spj_panjer_log($spj_panjer_id, $keterangan, $status, $catatan)
	{
		$this->auth->restrict('Espj.Espj.Index');
		$data = array(
			'spj_panjer_id'    => base64_decode($spj_panjer_id),
			'keterangan'       => base64_decode($keterangan),
			'status'           => base64_decode($status),
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s')
		);
		if (base64_decode($catatan) != '')
		{
			$data['catatan'] = base64_decode($catatan);
		}
		$this->spj_panjer_log_model->insert($data);
		return true;
	}
	
	public function save_verifikasi()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id     = $this->input->post('internal_id');
		$spj_id          = $this->input->post('spj_id');
		$nomor_spj       = $this->input->post('nomor_spj');
		$kode_spj        = $this->input->post('kode_spj');
		$nomor_bukti     = $this->input->post('nomor_bukti');
		$mak             = $this->input->post('mak');
		$akun            = $this->input->post('akun');
		$keterangan_lain = $this->input->post('keterangan_lain');
		
		$data = array(
			'nomor_spj'         => $nomor_spj,
			'kode_spj'          => $kode_spj,
			'nomor_bukti'       => $nomor_bukti,
			'mak'               => $mak,
			'akun'              => $akun,
			'keterangan_lain'   => $keterangan_lain,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $spj_id);
		$hasil = $this->db->update("z_spj", $data);
		if ($hasil)
		{
			$uploaddir 	 = './uploads/lampiran/espj/';
			$fileStatus  = false;
			$fileStatus2 = false;
			$fileStatus3 = false;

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
					$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
					$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
					$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
					$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
					$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
					$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
					$size_file  = $_FILES['files']['size'][$key];
					$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
					$files[]    = $nama_file;
					$config['file_name'] = $nama_file;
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
								"spj_id"           => $spj_id,
								"spj_pelaksana_id" => "ALL",
								"internal_id"      => $internal_id,
								"kode"             => "ALL",
								"kategori"         => 'PEMBAYARAN SPJ',
								"file_pendukung"   => $upload['file_name'],
								"file_ukuran"      => $size_file,
								"file_tipe"        => strtolower($ext_file),
								"keterangan"       => null,
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
							$this->spj_lampiran_model->insert($data_lampiran);
						}
					}
				}
			}

			$config2 = array(
				'upload_path'   => $uploaddir,
				'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
				'remove_spaces' => FALSE,
				'overwrite'     => TRUE, 
			);
			$this->load->library('upload', $config2);
			$files2 = array();
			foreach ($_FILES['files2']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files2[]']['name']        = $_FILES['files2']['name'][$key];
					$_FILES['files2[]']['type']        = $_FILES['files2']['type'][$key];
					$_FILES['files2[]']['tmp_name']    = $_FILES['files2']['tmp_name'][$key];
					$_FILES['files2[]']['error']       = $_FILES['files2']['error'][$key];
					$_FILES['files2[]']['size']        = $_FILES['files2']['size'][$key];
					$nama_file2  = time() . '_' . $_FILES['files2']["name"][$key];
					$size_file2  = $_FILES['files2']['size'][$key];
					$ext_file2   = pathinfo($nama_file2, PATHINFO_EXTENSION);
					$files2[]    = $nama_file2;
					$config2['file_name'] = $nama_file2;
					$this->upload->initialize($config2);
					
					if ($this->upload->do_upload('files2[]')) {
						$upload2 = $this->upload->data();
						// Validasi MIME type dan isi file
						$file_path2 = $upload2['full_path'];
						$result_file2 = check_file_content($file_path2);
						if ($result_file2['status']) {
							$fileStatus2 = true;
						} else {
							$fileStatus2 = false;
							$error = array('error' => $result_file2['error']);
							unlink($file_path2); // Hapus file yang tidak valid
						}
	
						if ($fileStatus2) {
							$data_lampiran = array(
								"spj_id"           => $spj_id,
								"spj_pelaksana_id" => "ALL",
								"internal_id"      => $internal_id,
								"kode"             => "ALL",
								"kategori"         => 'KUITANSI SPJ',
								"file_pendukung"   => $upload2['file_name'],
								"file_ukuran"      => $size_file2,
								"file_tipe"        => strtolower($ext_file2),
								"keterangan"       => null,
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
							$this->spj_lampiran_model->insert($data_lampiran);
						}
					}
				}
			}

			$config3 = array(
				'upload_path'   => $uploaddir,
				'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
				'remove_spaces' => FALSE,
				'overwrite'     => TRUE, 
			);
			$this->load->library('upload', $config3);
			$files3 = array();
			foreach ($_FILES['files3']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files3[]']['name']        = $_FILES['files3']['name'][$key];
					$_FILES['files3[]']['type']        = $_FILES['files3']['type'][$key];
					$_FILES['files3[]']['tmp_name']    = $_FILES['files3']['tmp_name'][$key];
					$_FILES['files3[]']['error']       = $_FILES['files3']['error'][$key];
					$_FILES['files3[]']['size']        = $_FILES['files3']['size'][$key];
					$nama_file3  = time() . '_' . $_FILES['files3']["name"][$key];
					$size_file3  = $_FILES['files3']['size'][$key];
					$ext_file3   = pathinfo($nama_file3, PATHINFO_EXTENSION);
					$files3[]    = $nama_file3;
					$config3['file_name'] = $nama_file3;
					$this->upload->initialize($config3);
					
					if ($this->upload->do_upload('files3[]')) {
						$upload3 = $this->upload->data();
						// Validasi MIME type dan isi file
						$file_path3 = $upload3['full_path'];
						$result_file3 = check_file_content($file_path3);
						if ($result_file3['status']) {
							$fileStatus3 = true;
						} else {
							$fileStatus3 = false;
							$error = array('error' => $result_file3['error']);
							unlink($file_path3); // Hapus file yang tidak valid
						}
	
						if ($fileStatus3) {
							$data_lampiran = array(
								"spj_id"           => $spj_id,
								"spj_pelaksana_id" => "ALL",
								"internal_id"      => $internal_id,
								"kode"             => "ALL",
								"kategori"         => 'BUKTI PAJAK',
								"file_pendukung"   => $upload3['file_name'],
								"file_ukuran"      => $size_file3,
								"file_tipe"        => strtolower($ext_file3),
								"keterangan"       => null,
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
							$this->spj_lampiran_model->insert($data_lampiran);
						}
					}
				}
			}

			return true;
		}
		else
		{
			return false;
		}
	}
	
	public function save_verifikasi_nonperjadin()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id      = $this->input->post('spj_non_id');
		$nomor_bukti     = $this->input->post('nomor_bukti');
		$akun            = $this->input->post('akun');
		$keterangan_lain = $this->input->post('keterangan_lain');
		
		$data = array(
			'nomor_bukti'       => $nomor_bukti,
			'akun'              => $akun,
			'keterangan_lain'   => $keterangan_lain,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $spj_non_id);
		$hasil = $this->db->update("z_spj_non", $data);
		if ($hasil)
		{
			$uploaddir 	 = './uploads/lampiran/espj/';
			$fileStatus	 = false;
			$fileStatus2 = false;
			$fileStatus3 = false;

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
					$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
					$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
					$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
					$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
					$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
					$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
					$size_file  = $_FILES['files']['size'][$key];
					$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
					$files[]    = $nama_file;
					$config['file_name'] = $nama_file;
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
								"kode"             => $spj_non_id,
								"spj_non_id" 	   => $spj_non_id,
								"kategori"         => 'PEMBAYARAN SPJ',
								"file_pendukung"   => $upload['file_name'],
								"file_ukuran"      => $size_file,
								"file_tipe"        => strtolower($ext_file),
								"keterangan"       => null,
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
							$this->spj_non_lampiran_model->insert($data_lampiran);
						}
					}
				}
			}

			$config2 = array(
				'upload_path'   => $uploaddir,
				'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
				'remove_spaces' => FALSE,
				'overwrite'     => TRUE, 
			);
			$this->load->library('upload', $config2);
			$files2 = array();
			foreach ($_FILES['files2']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files2[]']['name']        = $_FILES['files2']['name'][$key];
					$_FILES['files2[]']['type']        = $_FILES['files2']['type'][$key];
					$_FILES['files2[]']['tmp_name']    = $_FILES['files2']['tmp_name'][$key];
					$_FILES['files2[]']['error']       = $_FILES['files2']['error'][$key];
					$_FILES['files2[]']['size']        = $_FILES['files2']['size'][$key];
					$nama_file2  = time() . '_' . $_FILES['files2']["name"][$key];
					$size_file2  = $_FILES['files2']['size'][$key];
					$ext_file2   = pathinfo($nama_file2, PATHINFO_EXTENSION);
					$files2[]    = $nama_file2;
					$config2['file_name'] = $nama_file2;
					$this->upload->initialize($config2);
					
					if ($this->upload->do_upload('files2[]')) {
						$upload2 = $this->upload->data();
						// Validasi MIME type dan isi file
						$file_path2 = $upload2['full_path'];
						$result_file2 = check_file_content($file_path2);
						if ($result_file2['status']) {
							$fileStatus2 = true;
						} else {
							$fileStatus2 = false;
							$error = array('error' => $result_file2['error']);
							unlink($file_path2); // Hapus file yang tidak valid
						}
	
						if ($fileStatus2) {
							$data_lampiran = array(
								"kode"             => $spj_non_id,
								"spj_non_id" 	   => $spj_non_id,
								"kategori"         => 'KUITANSI SPJ',
								"file_pendukung"   => $upload2['file_name'],
								"file_ukuran"      => $size_file2,
								"file_tipe"        => strtolower($ext_file2),
								"keterangan"       => null,
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
							$this->spj_non_lampiran_model->insert($data_lampiran);
						}
					}
				}
			}

			$config3 = array(
				'upload_path'   => $uploaddir,
				'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
				'remove_spaces' => FALSE,
				'overwrite'     => TRUE, 
			);
			$this->load->library('upload', $config3);
			$files3 = array();
			foreach ($_FILES['files3']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files3[]']['name']        = $_FILES['files3']['name'][$key];
					$_FILES['files3[]']['type']        = $_FILES['files3']['type'][$key];
					$_FILES['files3[]']['tmp_name']    = $_FILES['files3']['tmp_name'][$key];
					$_FILES['files3[]']['error']       = $_FILES['files3']['error'][$key];
					$_FILES['files3[]']['size']        = $_FILES['files3']['size'][$key];
					$nama_file3  = time() . '_' . $_FILES['files3']["name"][$key];
					$size_file3  = $_FILES['files3']['size'][$key];
					$ext_file3   = pathinfo($nama_file3, PATHINFO_EXTENSION);
					$files3[]    = $nama_file3;
					$config3['file_name'] = $nama_file3;
					$this->upload->initialize($config3);
					
					if ($this->upload->do_upload('files3[]')) {
						$upload3 = $this->upload->data();
						// Validasi MIME type dan isi file
						$file_path3 = $upload3['full_path'];
						$result_file3 = check_file_content($file_path3);
						if ($result_file3['status']) {
							$fileStatus3 = true;
						} else {
							$fileStatus3 = false;
							$error = array('error' => $result_file3['error']);
							unlink($file_path3); // Hapus file yang tidak valid
						}
	
						if ($fileStatus3) {
							$data_lampiran = array(
								"kode"             => $spj_non_id,
								"spj_non_id" 	   => $spj_non_id,
								"kategori"         => 'BUKTI PAJAK',
								"file_pendukung"   => $upload3['file_name'],
								"file_ukuran"      => $size_file3,
								"file_tipe"        => strtolower($ext_file3),
								"keterangan"       => null,
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
							$this->spj_non_lampiran_model->insert($data_lampiran);
						}
					}
				}
			}
			
			return true;
		}
		else
		{
			return false;
		}
	}

	public function save_verifikasi_belanja()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id  	   = $this->input->post('spj_belanja_id');
		$verifikasi_tanggal    = $this->input->post('verifikasi_tanggal');
		$verifikasi_pembebanan = $this->input->post('verifikasi_pembebanan');
		$verifikasi_potongan   = $this->input->post('verifikasi_potongan');
		$verifikasi_nilai      = $this->input->post('verifikasi_nilai');
		$verifikasi_uraian     = $this->input->post('verifikasi_uraian');
		$verifikasi_dokumen    = $this->input->post('verifikasi_dokumen');
		$verifikasi_catatan    = $this->input->post('verifikasi_catatan');

		if ($verifikasi_tanggal == '') { $verifikasi_tanggal = 0; }
		if ($verifikasi_pembebanan == '') { $verifikasi_pembebanan = 0; }
		if ($verifikasi_potongan == '') { $verifikasi_potongan = 0; }
		if ($verifikasi_nilai == '') { $verifikasi_nilai = 0; }
		if ($verifikasi_uraian == '') { $verifikasi_uraian = 0; }
		if ($verifikasi_dokumen == '') { $verifikasi_dokumen = 0; }
		
		$data = array(
			'verifikasi'   			=> 1,
			'verifikasi_tanggal'   	=> $verifikasi_tanggal,
			'verifikasi_pembebanan' => $verifikasi_pembebanan,
			'verifikasi_potongan'   => $verifikasi_potongan,
			'verifikasi_nilai'      => $verifikasi_nilai,
			'verifikasi_uraian'     => $verifikasi_uraian,
			'verifikasi_dokumen'    => $verifikasi_dokumen,
			'verifikasi_catatan'    => $verifikasi_catatan,
			'modified_by'           => $this->auth->user_id(),
			'modified_username'     => $this->auth->user_name(),
			'modified_on'           => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $spj_belanja_id);
		$hasil = $this->db->update("z_spj_belanja", $data);
		if ($hasil) {
			return true;
		} else {
			return false;
		}
	}

	public function save_verifikasi_sk()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_sk');
		$spj_sk_id       = $this->input->post('spj_sk_id');
		$nomor_bukti     = $this->input->post('nomor_bukti');
		$mak             = $this->input->post('mak');
		$akun            = $this->input->post('akun');
		$keterangan_lain = $this->input->post('keterangan_lain');
		
		$data = array(
			'nomor_bukti'       => $nomor_bukti,
			'mak'       		=> $mak,
			'akun'              => $akun,
			'keterangan_lain'   => $keterangan_lain,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $spj_sk_id);
		$hasil = $this->db->update("z_spj_sk", $data);
		if ($hasil)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	public function update_verifikasi_nonperjadin()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = $this->input->post('spj_non_id');
		$status     = $this->input->post('status');
		
		$data = array(
			'verifikasi'        => $status,
			'verifikasi_by'     => $this->auth->user_id(),
			'verifikasi_on'     => date('Y-m-d H:i:s', time()),
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $spj_non_id);
		$hasil = $this->db->update("z_spj_non", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Verifikasi berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Verifikasi gagal disimpan';
		}
		die(json_encode($result));
	}
	
	public function save_verifikasi_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id            = base64_decode($this->uri->segment(4));
		$internal_id       = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id  = base64_decode($this->uri->segment(6));
		$status            = base64_decode($this->uri->segment(7));
		
		$data = array(
			'verifikasi'    => $status,
			'verifikasi_by' => $this->auth->user_id(),
			'verifikasi_on' => date('Y-m-d H:i:s', time()),
		);
		
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("id", $spj_pelaksana_id);
			$hasil = $this->db->update("z_spj_pelaksana", $data);
		}
		else
		{
			$this->db->where("deleted", 0);
			$this->db->where("spj_id", $spj_id);
			$this->db->where("internal_id", $internal_id);
			$hasil = $this->db->update("z_spj_pelaksana", $data);
		}
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_pelaksana_id);
		$spj_pelaksana = $this->db->get()->row();
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("verifikasi", 0);
		$cek_verifikasi = $this->db->get()->result();
		if ($cek_verifikasi)
		{
			$verifikasi = 0;
		}
		else
		{
			$verifikasi = 1;
		}
		
		if ($spj_pelaksana_id == 'ALL')
		{
			if ($status == 1)
			{
				$message = 'Semua SPJ telah berhasil di verifikasi.';
			}
			else
			{
				$message = 'Semua SPJ telah berhasil di unverifikasi.';
			}
		}
		else
		{
			if ($status == 1)
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di verifikasi.';
			}
			else
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di unverifikasi.';
			}
		}
		
		if ($hasil) {
			$result['status']     = 'success';
			$result['verifikasi'] = $verifikasi;
			$result['msg']        = $message;
		} else {
			$result['status']     = 'error';
			$result['verifikasi'] = $verifikasi;
			$result['msg']        = 'SPJ Gagal di verifikasi';
		}
		die(json_encode($result));
	}
	
	public function save_verifikasi2_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id            = base64_decode($this->uri->segment(4));
		$internal_id       = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id  = base64_decode($this->uri->segment(6));
		$status            = base64_decode($this->uri->segment(7));
		
		$data = array(
			'verifikasi2'    => $status,
			'verifikasi2_by' => $this->auth->user_id(),
			'verifikasi2_on' => date('Y-m-d H:i:s', time()),
		);
		
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("id", $spj_pelaksana_id);
			$hasil = $this->db->update("z_spj_pelaksana", $data);
		}
		else
		{
			$this->db->where("deleted", 0);
			$this->db->where("spj_id", $spj_id);
			$this->db->where("internal_id", $internal_id);
			$hasil = $this->db->update("z_spj_pelaksana", $data);
		}
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_pelaksana_id);
		$spj_pelaksana = $this->db->get()->row();
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("verifikasi2", 0);
		$cek_verifikasi = $this->db->get()->result();
		if ($cek_verifikasi)
		{
			$verifikasi = 0;
		}
		else
		{
			$verifikasi = 1;
		}
		
		if ($spj_pelaksana_id == 'ALL')
		{
			if ($status == 1)
			{
				$message = 'Semua SPJ telah berhasil di verifikasi.';
			}
			else
			{
				$message = 'Semua SPJ telah berhasil di unverifikasi.';
			}
		}
		else
		{
			if ($status == 1)
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di verifikasi.';
			}
			else
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di unverifikasi.';
			}
		}
		
		if ($hasil) {
			$result['status']     = 'success';
			$result['verifikasi'] = $verifikasi;
			$result['msg']        = $message;
		} else {
			$result['status']     = 'error';
			$result['verifikasi'] = $verifikasi;
			$result['msg']        = 'SPJ Gagal di verifikasi';
		}
		die(json_encode($result));
	}
	
	public function save_verifikasi_narsum_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id            = base64_decode($this->uri->segment(4));
		$internal_id       = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id  = base64_decode($this->uri->segment(6));
		$status            = base64_decode($this->uri->segment(7));
		
		$data = array(
			'verifikasi'    => $status,
			'verifikasi_by' => $this->auth->user_id(),
			'verifikasi_on' => date('Y-m-d H:i:s', time()),
		);
		
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("id", $spj_pelaksana_id);
			$hasil = $this->db->update("z_spj_pelaksana_narsum", $data);
		}
		else
		{
			$this->db->where("deleted", 0);
			$this->db->where("spj_id", $spj_id);
			$this->db->where("internal_id", $internal_id);
			$hasil = $this->db->update("z_spj_pelaksana_narsum", $data);
		}
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_narsum");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_pelaksana_id);
		$spj_pelaksana = $this->db->get()->row();
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_narsum");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("verifikasi", 0);
		$cek_verifikasi = $this->db->get()->result();
		if ($cek_verifikasi)
		{
			$verifikasi = 0;
		}
		else
		{
			$verifikasi = 1;
		}
		
		if ($spj_pelaksana_id == 'ALL')
		{
			if ($status == 1)
			{
				$message = 'Semua SPJ telah berhasil di verifikasi.';
			}
			else
			{
				$message = 'Semua SPJ telah berhasil di unverifikasi.';
			}
		}
		else
		{
			if ($status == 1)
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di verifikasi.';
			}
			else
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di unverifikasi.';
			}
		}
		
		if ($hasil) {
			$result['status']     = 'success';
			$result['verifikasi'] = $verifikasi;
			$result['msg']        = $message;
		} else {
			$result['status']     = 'error';
			$result['verifikasi'] = $verifikasi;
			$result['msg']        = 'SPJ Gagal di verifikasi';
		}
		die(json_encode($result));
	}

	public function save_verifikasi_sk_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id         = base64_decode($this->uri->segment(4));
		$spj_sk_detail_id  = base64_decode($this->uri->segment(5));
		$status            = base64_decode($this->uri->segment(6));
		
		$data = array(
			'verifikasi'    => $status,
			'verifikasi_by' => $this->auth->user_id(),
			'verifikasi_on' => date('Y-m-d H:i:s', time()),
		);
		
		if ($spj_sk_detail_id != 'ALL')
		{
			$this->db->where("id", $spj_sk_detail_id);
			$hasil = $this->db->update("z_spj_sk_detail", $data);
		}
		else
		{
			$this->db->where("deleted", 0);
			$this->db->where("spj_sk_id", $spj_sk_id);
			$hasil = $this->db->update("z_spj_sk_detail", $data);
		}
		
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_detail");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_sk_detail_id);
		$spj_pelaksana = $this->db->get()->row();
		
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_detail");
		$this->db->where("deleted", 0);
		$this->db->where("spj_sk_id", $spj_sk_id);
		$this->db->where("verifikasi", 0);
		$cek_verifikasi = $this->db->get()->result();
		if ($cek_verifikasi)
		{
			$verifikasi = 0;
		}
		else
		{
			$verifikasi = 1;
		}
		
		if ($spj_sk_detail_id == 'ALL')
		{
			if ($status == 1)
			{
				$message = 'Semua SPJ telah berhasil di verifikasi.';
			}
			else
			{
				$message = 'Semua SPJ telah berhasil di unverifikasi.';
			}
		}
		else
		{
			if ($status == 1)
			{
				$message = 'SPJ telah berhasil di verifikasi.';
			}
			else
			{
				$message = 'SPJ telah berhasil di unverifikasi.';
			}
		}
		
		if ($hasil) {
			$result['status']     = 'success';
			$result['verifikasi'] = $verifikasi;
			$result['msg']        = $message;
		} else {
			$result['status']     = 'error';
			$result['verifikasi'] = $verifikasi;
			$result['msg']        = 'SPJ Gagal di verifikasi';
		}
		die(json_encode($result));
	}

	public function save_verifikasi_panjer()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id 			 = $this->input->post('spj_panjer_id');
		$spj_panjer_pelaksana_id = $this->input->post('spj_panjer_pelaksana_id');
		$nominal_ppk   			 = $this->input->post('nominal_ppk');
		$jumlah_pelaksana		 = COUNT($spj_panjer_pelaksana_id);

		if ($jumlah_pelaksana > 0) {
			for ($i=0; $i < $jumlah_pelaksana; $i++) { 
				$data = array(
					'nominal_ppk'   	=> (float)str_replace('.', '', $nominal_ppk[$i]),
					'modified_by'       => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on'       => date('Y-m-d H:i:s', time())
				);

				$this->db->where("id", $spj_panjer_pelaksana_id[$i]);
				$this->db->update("z_spj_panjer_pelaksana", $data);
			}
		}
		
		return $spj_panjer_id;
	}

	public function save_verifikasi_panjer_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id	  		 = base64_decode($this->uri->segment(4));
		$spj_panjer_pelaksana_id = base64_decode($this->uri->segment(5));
		$status           		 = base64_decode($this->uri->segment(6));
		
		$data = array(
			'verifikasi'    => $status,
			'verifikasi_by' => $this->auth->user_id(),
			'verifikasi_on' => date('Y-m-d H:i:s', time()),
		);
		
		if ($spj_panjer_pelaksana_id != 'ALL')
		{
			$this->db->where("id", $spj_panjer_pelaksana_id);
			$hasil = $this->db->update("z_spj_panjer_pelaksana", $data);
		}
		else
		{
			$this->db->where("deleted", 0);
			$this->db->where("spj_panjer_id", $spj_panjer_id);
			$hasil = $this->db->update("z_spj_panjer_pelaksana", $data);
		}

		$this->db->select("*", false);
		$this->db->from("z_spj_panjer_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_panjer_pelaksana_id);
		$spj_pelaksana = $this->db->get()->row();
		
		$this->db->select("*", false);
		$this->db->from("z_spj_panjer_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("spj_panjer_id", $spj_panjer_id);
		$this->db->where("verifikasi", 0);
		$cek_verifikasi = $this->db->get()->result();
		if ($cek_verifikasi)
		{
			$verifikasi = 0;
		}
		else
		{
			$verifikasi = 1;
		}
		
		if ($spj_panjer_pelaksana_id == 'ALL')
		{
			if ($status == 1)
			{
				$message = 'Semua SPJ telah berhasil di verifikasi.';
			}
			else
			{
				$message = 'Semua SPJ telah berhasil di unverifikasi.';
			}
		}
		else
		{
			if ($status == 1)
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di verifikasi.';
			}
			else
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di unverifikasi.';
			}
		}
		
		if ($hasil) {
			$result['status']     = 'success';
			$result['verifikasi'] = $verifikasi;
			$result['msg']        = $message;
		} else {
			$result['status']     = 'error';
			$result['verifikasi'] = $verifikasi;
			$result['msg']        = 'SPJ Gagal di verifikasi';
		}
		die(json_encode($result));
	}
	
	public function save_pembayaran_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id            = base64_decode($this->uri->segment(4));
		$internal_id       = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id  = base64_decode($this->uri->segment(6));
		$status            = base64_decode($this->uri->segment(7));
		
		$data = array(
			'bayar'    => $status,
			'bayar_by' => $this->auth->user_id(),
			'bayar_on' => date('Y-m-d H:i:s', time()),
		);
		
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("id", $spj_pelaksana_id);
			$hasil = $this->db->update("z_spj_pelaksana", $data);
			
			$this->db->where("deleted", 0);
			$this->db->where("spj_id", $spj_id);
			$this->db->where("internal_id", $internal_id);
			$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
			$this->db->update("z_spj_pelaksana_detail", $data);
		}
		else
		{
			$this->db->where("deleted", 0);
			$this->db->where("spj_id", $spj_id);
			$this->db->where("internal_id", $internal_id);
			$hasil = $this->db->update("z_spj_pelaksana", $data);
			
			$this->db->where("deleted", 0);
			$this->db->where("spj_id", $spj_id);
			$this->db->where("internal_id", $internal_id);
			$this->db->update("z_spj_pelaksana_detail", $data);
		}
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_pelaksana_id);
		$spj_pelaksana = $this->db->get()->row();
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("bayar", 0);
		$cek_bayar = $this->db->get()->result();
		if ($cek_bayar)
		{
			$bayar = 0;
		}
		else
		{
			$bayar = 1;
		}
		
		if ($spj_pelaksana_id == 'ALL')
		{
			if ($status == 1)
			{
				$message = 'Semua SPJ telah berhasil di bayar.';
			}
			else
			{
				$message = 'Semua SPJ tidak jadi di bayar.';
			}
		}
		else
		{
			if ($status == 1)
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di bayar.';
			}
			else
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' tidak jadi di bayar.';
			}
		}
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['bayar']  = $bayar;
			$result['msg']    = $message;
		} else {
			$result['status'] = 'error';
			$result['bayar']  = $bayar;
			$result['msg']    = 'SPJ Gagal di bayar';
		}
		die(json_encode($result));
	}
	
	public function save_pembayaran_narsum_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id            = base64_decode($this->uri->segment(4));
		$internal_id       = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id  = base64_decode($this->uri->segment(6));
		$status            = base64_decode($this->uri->segment(7));
		
		$data = array(
			'bayar'    => $status,
			'bayar_by' => $this->auth->user_id(),
			'bayar_on' => date('Y-m-d H:i:s', time()),
		);
		
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("id", $spj_pelaksana_id);
			$hasil = $this->db->update("z_spj_pelaksana_narsum", $data);
		}
		else
		{
			$this->db->where("deleted", 0);
			$this->db->where("spj_id", $spj_id);
			$this->db->where("internal_id", $internal_id);
			$hasil = $this->db->update("z_spj_pelaksana_narsum", $data);
		}
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_narsum");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_pelaksana_id);
		$spj_pelaksana = $this->db->get()->row();
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_narsum");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("bayar", 0);
		$cek_bayar = $this->db->get()->result();
		if ($cek_bayar)
		{
			$bayar = 0;
		}
		else
		{
			$bayar = 1;
		}
		
		if ($spj_pelaksana_id == 'ALL')
		{
			if ($status == 1)
			{
				$message = 'Semua SPJ telah berhasil di bayar.';
			}
			else
			{
				$message = 'Semua SPJ tidak jadi di bayar.';
			}
		}
		else
		{
			if ($status == 1)
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di bayar.';
			}
			else
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' tidak jadi di bayar.';
			}
		}
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['bayar']  = $bayar;
			$result['msg']    = $message;
		} else {
			$result['status'] = 'error';
			$result['bayar']  = $bayar;
			$result['msg']    = 'SPJ Gagal di bayar';
		}
		die(json_encode($result));
	}

	public function save_pembayaran_sk_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id        = base64_decode($this->uri->segment(4));
		$spj_sk_detail_id = base64_decode($this->uri->segment(5));
		$status           = base64_decode($this->uri->segment(6));
		
		$data = array(
			'bayar'    => $status,
			'bayar_by' => $this->auth->user_id(),
			'bayar_on' => date('Y-m-d H:i:s', time()),
		);
		
		if ($spj_sk_detail_id != 'ALL') {
			$this->db->where("id", $spj_sk_detail_id);
			$hasil = $this->db->update("z_spj_sk_detail", $data);
		} else {
			$this->db->where("deleted", 0);
			$this->db->where("spj_sk_id", $spj_sk_id);
			$hasil = $this->db->update("z_spj_sk_detail", $data);
		}
	
		$spj_pelaksana = $this->spj_sk_detail_model->get_detail_row($spj_sk_detail_id);
		
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_detail");
		$this->db->where("deleted", 0);
		$this->db->where("spj_sk_id", $spj_sk_id);
		$this->db->where("bayar", 0);
		$cek_bayar = $this->db->get()->result();
		if ($cek_bayar) {
			$bayar = 0;
		} else {
			$bayar = 1;
		}
		
		if ($spj_sk_detail_id == 'ALL') {
			if ($status == 1) {
				$message = 'Semua SPJ telah berhasil di bayar.';
			} else {
				$message = 'Semua SPJ tidak jadi di bayar.';
			}
		} else {
			if ($status == 1) {
				$message = 'SPJ atas nama '.$spj_pelaksana->pegawai_nama.' telah berhasil di bayar.';
			} else {
				$message = 'SPJ atas nama '.$spj_pelaksana->pegawai_nama.' tidak jadi di bayar.';
			}
		}
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['bayar']  = $bayar;
			$result['msg']    = $message;
		} else {
			$result['status'] = 'error';
			$result['bayar']  = $bayar;
			$result['msg']    = 'SPJ Gagal di bayar';
		}
		die(json_encode($result));
	}

	public function save_pembayaran_panjer_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id    		 = base64_decode($this->uri->segment(4));
		$spj_panjer_pelaksana_id = base64_decode($this->uri->segment(5));
		$status           		 = base64_decode($this->uri->segment(6));
		
		$data = array(
			'bayar'    => $status,
			'bayar_by' => $this->auth->user_id(),
			'bayar_on' => date('Y-m-d H:i:s', time()),
		);
		
		if ($spj_panjer_pelaksana_id != 'ALL')
		{
			$this->db->where("id", $spj_panjer_pelaksana_id);
			$hasil = $this->db->update("z_spj_panjer_pelaksana", $data);
		}
		else
		{
			$this->db->where("deleted", 0);
			$this->db->where("spj_panjer_id", $spj_panjer_id);
			$hasil = $this->db->update("z_spj_panjer_pelaksana", $data);
		}
		
		$this->db->select("*", false);
		$this->db->from("z_spj_panjer_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_panjer_pelaksana_id);
		$spj_pelaksana = $this->db->get()->row();
		
		$this->db->select("*", false);
		$this->db->from("z_spj_panjer_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("spj_panjer_id", $spj_panjer_id);
		$this->db->where("bayar", 0);
		$cek_bayar = $this->db->get()->result();
		if ($cek_bayar)
		{
			$bayar = 0;
		}
		else
		{
			$bayar = 1;
		}
		
		if ($spj_panjer_pelaksana_id == 'ALL')
		{
			if ($status == 1)
			{
				$message = 'Semua SPJ telah berhasil di bayar.';
			}
			else
			{
				$message = 'Semua SPJ tidak jadi di bayar.';
			}
		}
		else
		{
			if ($status == 1)
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' telah berhasil di bayar.';
			}
			else
			{
				$message = 'SPJ atas nama '.$spj_pelaksana->nama.' tidak jadi di bayar.';
			}
		}
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['bayar']  = $bayar;
			$result['msg']    = $message;
		} else {
			$result['status'] = 'error';
			$result['bayar']  = $bayar;
			$result['msg']    = 'SPJ Gagal di bayar';
		}
		die(json_encode($result));
	}
	
	public function save_pembayaran_rinci_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id                  = base64_decode($this->uri->segment(4));
		$internal_id             = base64_decode($this->uri->segment(5));
		$sbm_kategori_id         = base64_decode($this->uri->segment(6));
		$spj_pelaksana_id        = base64_decode($this->uri->segment(7));
		$spj_pelaksana_detail_id = base64_decode($this->uri->segment(8));
		$status                  = base64_decode($this->uri->segment(9));
		
		$data = array(
			'bayar'    => $status,
			'bayar_by' => $this->auth->user_id(),
			'bayar_on' => date('Y-m-d H:i:s', time()),
		);
		
		if ($spj_pelaksana_detail_id != 'ALL')
		{
			$this->db->where("id", $spj_pelaksana_detail_id);
			$hasil = $this->db->update("z_spj_pelaksana_detail", $data);
		}
		else
		{
			$this->db->where("deleted", 0);
			$this->db->where("spj_id", $spj_id);
			$this->db->where("internal_id", $internal_id);
			$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
			$this->db->where("sbm_kategori_id", $sbm_kategori_id);
			$hasil = $this->db->update("z_spj_pelaksana_detail", $data);
		}
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("sbm_kategori_id", $sbm_kategori_id);
		$this->db->where("bayar", 0);
		$cek_bayar = $this->db->get()->result();
		if ($cek_bayar)
		{
			$bayar = 0;
		}
		else
		{
			$bayar = 1;
		}
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("sbm_kategori_id !=", 5);
		$this->db->where("bayar", 0);
		$cek_bayar_pelaksana = $this->db->get()->result();
		if ($cek_bayar_pelaksana)
		{
			$this->db->where("id", $spj_pelaksana_id);
			$this->db->update("z_spj_pelaksana", $data);
			$bayar_pelaksana = 0;
		}
		else
		{
			$this->db->where("id", $spj_pelaksana_id);
			$this->db->update("z_spj_pelaksana", $data);
			$bayar_pelaksana = 1;
		}
		
		if ($status == 1)
		{
			$message = 'SPJ telah berhasil di bayar.';
		}
		else
		{
			$message = 'SPJ tidak jadi di bayar.';
		}
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['bayar_pelaksana'] = $bayar_pelaksana;
			$result['bayar']  = $bayar;
			$result['msg']    = $message;
		} else {
			$result['status'] = 'error';
			$result['bayar_pelaksana'] = $bayar_pelaksana;
			$result['bayar']  = $bayar;
			$result['msg']    = 'SPJ Gagal di bayar';
		}
		die(json_encode($result));
	}
	
	public function save_sppd_verifikasi_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id  = base64_decode($this->uri->segment(4));
		$pelaksana_id = base64_decode($this->uri->segment(5));
		$status       = base64_decode($this->uri->segment(6));
		
		$data = array(
			'sppd_verifikasi' => $status,
		);
		
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("id", $pelaksana_id);
			$hasil = $this->db->update("z_audit_internal_auditor", $data);
		}
		else
		{
			$this->db->where("deleted", 0);
			$this->db->where("sppd_anggaran", 1);
			$this->db->where("internal_id", $internal_id);
			$hasil = $this->db->update("z_audit_internal_auditor", $data);
		}
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $pelaksana_id);
		$sppd_pelaksana = $this->db->get()->row();
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("sppd_anggaran", 1);
		$this->db->where("sppd_verifikasi", 0);
		$cek_verifikasi = $this->db->get()->result();
		if ($cek_verifikasi)
		{
			$verifikasi = 0;
		}
		else
		{
			$verifikasi = 1;
		}
		
		if ($hasil) {
			$result['status']     = 'success';
			$result['verifikasi'] = $verifikasi;
		} else {
			$result['status']     = 'error';
			$result['verifikasi'] = $verifikasi;
		}
		die(json_encode($result));
	}
	
	public function save_verifikasi_catatan()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id       = $this->input->post('internal_id');
		$spj_id            = $this->input->post('spj_id');
		$spj_pelaksana_id  = $this->input->post('spj_pelaksana_id');
		$catatan_ppk       = $this->input->post('catatan_ppk');
		$catatan_bendahara = $this->input->post('catatan_bendahara');
		$aktor             = $this->input->post('aktor');
		
		$data = array(
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		
		if ($aktor == 'PPK')
		{
			$data['catatan_ppk'] = $catatan_ppk;
			$message = 'Catatan PPK berhasil di tambahkan.';
		}
		else
		{
			$data['catatan_bendahara'] = $catatan_bendahara;
			$message = 'Catatan Bendahara berhasil di tambahkan.';
		}
		
		$this->db->where("id", $spj_pelaksana_id);
		$hasil = $this->db->update("z_spj_pelaksana", $data);
		
		if ($hasil) {
			$result['status']     = 'success';
			$result['msg']        = $message;
		} else {
			$result['status']     = 'error';
			$result['msg']        = 'Gagal menambahkan catatan';
		}
		die(json_encode($result));
	}
	
	public function save_verifikasi_narsum_catatan()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id       = $this->input->post('internal_id');
		$spj_id            = $this->input->post('spj_id');
		$spj_pelaksana_id  = $this->input->post('spj_pelaksana_id');
		$catatan_ppk       = $this->input->post('catatan_ppk');
		$catatan_bendahara = $this->input->post('catatan_bendahara');
		$aktor             = $this->input->post('aktor');
		
		$data = array(
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		
		if ($aktor == 'PPK')
		{
			$data['catatan_ppk'] = $catatan_ppk;
			$message = 'Catatan PPK berhasil di tambahkan.';
		}
		else
		{
			$data['catatan_bendahara'] = $catatan_bendahara;
			$message = 'Catatan Bendahara berhasil di tambahkan.';
		}
		
		$this->db->where("id", $spj_pelaksana_id);
		$hasil = $this->db->update("z_spj_pelaksana_narsum", $data);
		
		if ($hasil) {
			$result['status']     = 'success';
			$result['msg']        = $message;
		} else {
			$result['status']     = 'error';
			$result['msg']        = 'Gagal menambahkan catatan';
		}
		die(json_encode($result));
	}

	public function save_verifikasi_sk_catatan()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id         = $this->input->post('spj_sk_id');
		$spj_sk_detail_id  = $this->input->post('spj_sk_detail_id');
		$catatan_ppk       = $this->input->post('catatan_ppk');
		$catatan_bendahara = $this->input->post('catatan_bendahara');
		$aktor             = $this->input->post('aktor');
		
		$data = array(
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		
		if ($aktor == 'PPK') {
			$data['catatan_ppk'] = $catatan_ppk;
			$message = 'Catatan PPK berhasil di tambahkan.';
		} else {
			$data['catatan_bendahara'] = $catatan_bendahara;
			$message = 'Catatan Bendahara berhasil di tambahkan.';
		}
		
		$this->db->where("id", $spj_sk_detail_id);
		$hasil = $this->db->update("z_spj_sk_detail", $data);
		
		if ($hasil) {
			$result['status']     = 'success';
			$result['msg']        = $message;
		} else {
			$result['status']     = 'error';
			$result['msg']        = 'Gagal menambahkan catatan';
		}
		die(json_encode($result));
	}
	
	public function save_spj_nonperjadin_catatan()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = $this->input->post('spj_non_id');
		$catatan    = $this->input->post('catatan');
		$aktor      = $this->input->post('aktor');
		
		$data = array(
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		
		if ($aktor == 'PPK')
		{
			$data['catatan_ppk'] = $catatan;
			$message = 'Catatan PPK berhasil di tambahkan.';
		}
		else
		{
			$data['catatan_bendahara'] = $catatan;
			$message = 'Catatan Bendahara berhasil di tambahkan.';
		}
		
		$this->db->where("id", $spj_non_id);
		$hasil = $this->db->update("z_spj_non", $data);
		
		return $hasil;
	}

	public function save_verifikasi_panjer_catatan()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id           = $this->input->post('spj_panjer_id');
		$spj_panjer_pelaksana_id = $this->input->post('spj_panjer_pelaksana_id');
		$catatan_ppk             = $this->input->post('catatan_ppk');
		$catatan_bendahara       = $this->input->post('catatan_bendahara');
		$aktor                   = $this->input->post('aktor');
		
		$data = array(
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		
		if ($aktor == 'PPK')
		{
			$data['catatan_ppk'] = $catatan_ppk;
			$message = 'Catatan PPK berhasil di tambahkan.';
		}
		else
		{
			$data['catatan_bendahara'] = $catatan_bendahara;
			$message = 'Catatan Bendahara berhasil di tambahkan.';
		}
		
		$this->db->where("id", $spj_panjer_pelaksana_id);
		$hasil = $this->db->update("z_spj_panjer_pelaksana", $data);
		
		if ($hasil) {
			$result['status']     = 'success';
			$result['msg']        = $message;
		} else {
			$result['status']     = 'error';
			$result['msg']        = 'Gagal menambahkan catatan';
		}
		die(json_encode($result));
	}
	
	public function save_verifikasi_spby()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id            	 = base64_decode($this->uri->segment(4));
		$realisasi_satker_id = base64_decode($this->uri->segment(5));
		$nomor_spby          = base64_decode($this->uri->segment(6));
		
		if (trim($nomor_spby) == '')
		{
			$nomor_spby = null;
		}
		else
		{
			$nomor_spby = $nomor_spby;
		}
		$data = array(
			'realisasi_satker_id' => $realisasi_satker_id,
			'spby'                => $nomor_spby,
			'spby_by'             => $this->auth->user_id(),
			'spby_on'             => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $spj_id);
		$hasil = $this->db->update("z_spj", $data);
		if ($hasil) {
			$result['status']     = 'success';
			$result['msg']        = 'Berhasil menyimpan nomor SPBy';
		} else {
			$result['status']     = 'error';
			$result['msg']        = 'Gagal menyimpan nomor SPBy';
		}
		die(json_encode($result));
	}
	
	public function save_peta_anggaran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id       	  	  = $this->input->post('id_realisasi');
		$tahun       	  = $this->input->post('tahun');
		$kategori         = $this->input->post('kategori');
		$internal_id      = $this->input->post('internal_id');
		$spj_id       	  = $this->input->post('spj_id');
		$kode_sts_history = $this->input->post('kode_sts_history');
		$kode_program     = 'WA';
		$kode_kegiatan    = $this->input->post('kode_kegiatan');
		$kode_output      = $this->input->post('kode_output');
		$kode_suboutput   = $this->input->post('kode_suboutput');
		$kode_komponen    = $this->input->post('kode_komponen');
		$kode_subkomponen = $this->input->post('kode_subkomponen');
		$kode_akun        = $this->input->post('kode_akun');
		$kode_item        = $this->input->post('kode_item');
		$nilai       	  = $this->input->post('nilai');
		$jumlah           = COUNT($kode_subkomponen);
		if ($jumlah > 0) {
			$data_delete['deleted'] = 1;
			$this->db->where("kategori", $kategori);
			$this->db->where("spj_id", $spj_id);
			$this->db->update("z_spj_realisasi", $data_delete);
			
			for ($i=0; $i < $jumlah; $i++) { 
				$mak  = explode('.', $kode_item[$i]);
				$data = array(
					'tahun' 		   => $tahun, 
					'kategori' 		   => $kategori, 
					'internal_id' 	   => $internal_id, 
					'spj_id' 		   => $spj_id, 
					'kode_sts_history' => $kode_sts_history[$i], 
					'kode_program' 	   => $kode_program, 
					'kode_kegiatan'    => $mak[0], 
					'kode_output' 	   => $mak[1], 
					'kode_suboutput'   => $mak[2], 
					'kode_komponen'    => $mak[3], 
					'kode_subkomponen' => $mak[4], 
					'kode_akun'        => $mak[5], 
					'kode_item'        => $mak[6], 
					'nilai' 		   => (float)str_replace('.', '', $nilai[$i]), 
				);
				
				if ($id[$i] != '') {
					$data['deleted']		   = 0;
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_spj_realisasi", $data);
				} else {
					$data['created_by']        = $this->auth->user_id();
					$data['created_username']  = $this->auth->user_name();
					$data['created_on']        = date('Y-m-d H:i:s', time());
					$hasil = $this->spj_realisasi_model->insert($data);
				}
			}
			
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'Berhasil menyimpan peta anggaran';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'Gagal menyimpan peta anggaran';
			}
		} else {
			$result['status']     = 'error';
			$result['msg']        = 'Gagal menyimpan peta anggaran, pastikan di input dengan benar';
		}
		
		die(json_encode($result));
	}
	
	public function save_verifikasi_nonperjadin_spby()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_non_id          = base64_decode($this->uri->segment(4));
		$realisasi_satker_id = base64_decode($this->uri->segment(5));
		$nomor_spby          = base64_decode($this->uri->segment(6));
		
		if (trim($nomor_spby) == '')
		{
			$nomor_spby = null;
		}
		else
		{
			$nomor_spby = $nomor_spby;
		}
		$data = array(
			'realisasi_satker_id' => $realisasi_satker_id,
			'spby'                => $nomor_spby,
			'spby_by'             => $this->auth->user_id(),
			'spby_on'             => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $spj_non_id);
		$hasil = $this->db->update("z_spj_non", $data);
		if ($hasil) {
			$result['status']     = 'success';
			$result['msg']        = 'Berhasil menyimpan nomor SPBy';
		} else {
			$result['status']     = 'error';
			$result['msg']        = 'Gagal menyimpan nomor SPBy';
		}
		die(json_encode($result));
	}
	
	public function save_signature_pelaksana()
	{
		// $this->auth->restrict('Espj.Espj.Index');
		$internal_id       = $this->input->post('internal_id');
		$spj_id            = $this->input->post('spj_id');
		$spj_pelaksana_id  = $this->input->post('spj_pelaksana_id');
		$ttd_img           = $this->input->post('ttd_img');
		
		if ($ttd_img != '')
		{
			if ($this->auth->user_id() == null)
			{
				$ttd_by = 0;
			}
			else
			{
				$ttd_by = $this->auth->user_id();
			}
			
			$data = array(
				'ttd'     => 1,
				'ttd_img' => $ttd_img,
				'ttd_by'  => $ttd_by,
				'ttd_on'  => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_pelaksana_id);
			$hasil = $this->db->update("z_spj_pelaksana", $data);
			
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'SPJ berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'SPJ gagal di tandatangani';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'SPJ gagal di tandatangani';
		}
		
		die(json_encode($result));
	}

	public function revoke_signature_pelaksana()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("ttd", 1);
		$this->db->where("id", $spj_pelaksana_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'ttd'               => 0,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_pelaksana_id);
			$this->db->update("z_spj_pelaksana", $data);
			
			Template::set_message('Berhasil menghapus tanda tangan atas nama '.$cek->nama, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
		else
		{
			Template::set_message('Gagal menghapus tanda tangan, dikarenakan sudah di hapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
	}

	public function save_signature_pelaksana_panjer()
	{
		// $this->auth->restrict('Espj.Espj.Index');
		$internal_id       		 = $this->input->post('internal_id');
		$spj_panjer_id     		 = $this->input->post('spj_panjer_id');
		$spj_panjer_pelaksana_id = $this->input->post('spj_panjer_pelaksana_id');
		$ttd_img           		 = $this->input->post('ttd_img');
		if ($ttd_img != '') {
			if ($this->auth->user_id() == null) {
				$ttd_by = 0;
			} else {
				$ttd_by = $this->auth->user_id();
			}
			
			$data = array(
				'ttd'     => 1,
				'ttd_img' => $ttd_img,
				'ttd_by'  => $ttd_by,
				'ttd_on'  => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_panjer_pelaksana_id);
			$hasil = $this->db->update("z_spj_panjer_pelaksana", $data);
			
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'SPJ uang muka berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'SPJ uang muka gagal di tandatangani';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'SPJ uang muka gagal di tandatangani';
		}
		
		die(json_encode($result));
	}
	
	public function revoke_signature_pelaksana_panjer()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_pelaksana_id = $this->input->post('spj_panjer_pelaksana_id');

		$this->db->select("*", false);
		$this->db->from("z_spj_panjer_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("ttd", 1);
		$this->db->where("id", $spj_panjer_pelaksana_id);
		$cek = $this->db->get()->row();
		if ($cek) {
			$data = array(
				'ttd'               => 0,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_panjer_pelaksana_id);
			$hasil = $this->db->update("z_spj_panjer_pelaksana", $data);
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'Berhasil menghapus tanda tangan atas nama '.$cek->nama;
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'Gagal menghapus tanda tangan atas nama '.$cek->nama;
			}
		} else {
			$result['status']     = 'error';
			$result['msg']        = 'Gagal menghapus tanda tangan, dikarenakan sudah di hapus sebelumnya';
		}

		die(json_encode($result));
	}

	public function revoke_signature_pelaksana_sk()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id        = base64_decode($this->uri->segment(4));
		$spj_sk_detail_id = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_detail");
		$this->db->where("deleted", 0);
		$this->db->where("ttd", 1);
		$this->db->where("id", $spj_sk_detail_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'ttd'               => 0,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_sk_detail_id);
			$this->db->update("z_spj_sk_detail", $data);
			
			Template::set_message('Berhasil menghapus tanda tangan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
		}
		else
		{
			Template::set_message('Gagal menghapus tanda tangan, dikarenakan sudah di hapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
		}
	}
	
	public function save_signature_pelaksana_narsum()
	{
		// $this->auth->restrict('Espj.Espj.Index');
		$internal_id       = $this->input->post('internal_id');
		$spj_id            = $this->input->post('spj_id');
		$spj_pelaksana_id  = $this->input->post('spj_pelaksana_id');
		$ttd_img           = $this->input->post('ttd_img');
		
		if ($ttd_img != '')
		{
			if ($this->auth->user_id() == null)
			{
				$ttd_by = 0;
			}
			else
			{
				$ttd_by = $this->auth->user_id();
			}
			
			$data = array(
				'ttd'     => 1,
				'ttd_img' => $ttd_img,
				'ttd_by'  => $ttd_by,
				'ttd_on'  => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_pelaksana_id);
			$hasil = $this->db->update("z_spj_pelaksana_narsum", $data);
			
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'SPJ berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'SPJ gagal di tandatangani';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'SPJ gagal di tandatangani';
		}
		
		die(json_encode($result));
	}
	
	public function revoke_signature_pelaksana_narsum()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_narsum");
		$this->db->where("deleted", 0);
		$this->db->where("ttd", 1);
		$this->db->where("id", $spj_pelaksana_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'ttd'               => 0,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_pelaksana_id);
			$this->db->update("z_spj_pelaksana_narsum", $data);
			
			Template::set_message('Berhasil menghapus tanda tangan atas nama '.$cek->nama, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
		else
		{
			Template::set_message('Gagal menghapus tanda tangan, dikarenakan sudah di hapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_narsum_review/'.base64_encode($internal_id).'/'.base64_encode($spj_id));
		}
	}
	
	public function save_signature_nonperjadin()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id        = $this->input->post('spj_non_id');
		$ttd_img           = $this->input->post('ttd_img');
		
		if ($ttd_img != '')
		{
			if ($this->auth->user_id() == null)
			{
				$ttd_by = 0;
			}
			else
			{
				$ttd_by = $this->auth->user_id();
			}
			
			$data = array(
				'ttd'     => 1,
				'ttd_by'  => $ttd_by,
				'ttd_on'  => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_non_id);
			$hasil = $this->db->update("z_spj_non", $data);
			
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'SPJ Non Perjadin berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'SPJ Non Perjadin gagal di tandatangani';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'SPJ Non Perjadin gagal di tandatangani';
		}
		
		die(json_encode($result));
	}
	
	public function save_signature_nonperjadin_penerima()
	{
		// $this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id        = $this->input->post('spj_non_id');
		$ttd_img           = $this->input->post('ttd_img');
		$eksternal         = $this->input->post('eksternal');
		
		if ($ttd_img != '')
		{
			if ($this->auth->user_id() == null)
			{
				$ttd_by  = 0;
				$ttd_img = $ttd_img;
			}
			else
			{
				$ttd_by = $this->auth->user_id();
				if ($eksternal == 'true')
				{
					$ttd_img = $ttd_img;
				}
				else
				{
					$ttd_img = null;
				}
			}
			
			$data = array(
				'ttd_penerima'     => 1,
				'ttd_img_penerima' => $ttd_img,
				'ttd_by_penerima'  => $ttd_by,
				'ttd_on_penerima'  => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_non_id);
			$hasil = $this->db->update("z_spj_non", $data);
			
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'SPJ Non Perjadin berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'SPJ Non Perjadin gagal di tandatangani';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'SPJ Non Perjadin gagal di tandatangani';
		}
		
		die(json_encode($result));
	}
	
	public function revoke_signature_nonperjadin()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non");
		$this->db->where("deleted", 0);
		$this->db->where("ttd", 1);
		$this->db->where("id", $spj_non_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'ttd'               => 0,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_non_id);
			$this->db->update("z_spj_non", $data);
			
			Template::set_message('Berhasil menghapus tanda tangan atas nama '.$cek->pegawai_nama, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
		}
		else
		{
			Template::set_message('Gagal menghapus tanda tangan, dikarenakan sudah di hapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
		}
	}
	
	public function revoke_signature_penerima_nonperjadin()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non");
		$this->db->where("deleted", 0);
		$this->db->where("ttd_penerima", 1);
		$this->db->where("id", $spj_non_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'ttd_penerima'      => 0,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_non_id);
			$this->db->update("z_spj_non", $data);
			
			Template::set_message('Berhasil menghapus tanda tangan atas nama '.$cek->ttd_nama_penerima, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
		}
		else
		{
			Template::set_message('Gagal menghapus tanda tangan, dikarenakan sudah di hapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_nonperjadin_review/'.base64_encode($spj_non_id));
		}
	}
	
	public function save_signature_pic_bukti()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id       = $this->input->post('internal_id');
		$spj_id            = $this->input->post('spj_id');
		$ttd_img           = $this->input->post('ttd_img');
		
		if ($ttd_img != '')
		{
			if ($this->auth->user_id() == null)
			{
				$ttd_by = 0;
			}
			else
			{
				$ttd_by = $this->auth->user_id();
			}
			
			$data = array(
				'pic_bukti_ttd'    => 1,
				'pic_bukti_ttd_on' => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_id);
			$hasil = $this->db->update("z_spj", $data);
			
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'Penyerahan Bukti Fisik berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'Penyerahan Bukti Fisik gagal di tandatangani';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'Penyerahan Bukti Fisik gagal di tandatangani';
		}
		
		die(json_encode($result));
	}
	
	public function save_signature_pic_bukti_nonperjadin()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = $this->input->post('spj_non_id');
		$ttd_img    = $this->input->post('ttd_img');
		
		if ($ttd_img != '')
		{
			if ($this->auth->user_id() == null)
			{
				$ttd_by = 0;
			}
			else
			{
				$ttd_by = $this->auth->user_id();
			}
			
			$data = array(
				'pic_bukti_ttd'    => 1,
				'pic_bukti_ttd_on' => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_non_id);
			$hasil = $this->db->update("z_spj_non", $data);
			
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'Penyerahan Bukti Fisik berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'Penyerahan Bukti Fisik gagal di tandatangani';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'Penyerahan Bukti Fisik gagal di tandatangani';
		}
		
		die(json_encode($result));
	}

	public function save_signature_pelaksana_sk()
	{
		// $this->auth->restrict('Espj.Espj.Index');
		$sk_master_id      = $this->input->post('sk_master_id');
		$spj_sk_id         = $this->input->post('spj_sk_id');
		$spj_sk_detail_id  = $this->input->post('spj_sk_detail_id');
		$ttd_img           = $this->input->post('ttd_img');
		
		if ($ttd_img != '') {
			if ($this->auth->user_id() == null) {
				$ttd_by = 0;
			} else {
				$ttd_by = $this->auth->user_id();
			}
			
			$data = array(
				'ttd'     => 1,
				'ttd_img' => $ttd_img,
				'ttd_by'  => $ttd_by,
				'ttd_on'  => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_sk_detail_id);
			$hasil = $this->db->update("z_spj_sk_detail", $data);
			
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'SPJ SK berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'SPJ SK gagal di tandatangani';
			}
		} else {
			$result['status']     = 'error';
			$result['msg']        = 'SPJ SK gagal di tandatangani';
		}
		
		die(json_encode($result));
	}
	
	public function save_bukti_fisik_penerimaan()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id 		  = $this->input->post('spj_id');
		$spj_pelaksana_id = $this->input->post('spj_pelaksana_id');
		$lampiran_id 	  = $this->input->post('lampiran_id');
		$penerima_by 	  = $this->input->post('penerima_by');
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL') {
			$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		}
		if ($lampiran_id != 'ALL') {
			$this->db->where("id", $lampiran_id);
		}
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'penerima_by' => $penerima_by,
				'penerima_on' => date('Y-m-d H:i:s', time())
			);
			$this->db->where("spj_id", $spj_id);
			if ($spj_pelaksana_id != 'ALL') {
				$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
			}
			if ($lampiran_id != 'ALL') {
				$this->db->where("id", $lampiran_id);
			}
			if ($penerima_by != 0) {
				$this->db->where("penerima_by", 0);
			}
			$hasil = $this->db->update("z_spj_lampiran", $data);
			if ($hasil)
			{
				$this->db->select("*", false);
				$this->db->from("z_manajemen_auditor");
				$this->db->where("deleted", 0);
				$this->db->where("users_id", $penerima_by);
				$penerima = $this->db->get()->row();
				
				if ($penerima_by == 0)
				{
					$data_spj['pic_bukti_ttd'] = 0;
					$this->db->where("id", $cek->spj_id);
					$this->db->update("z_spj", $data_spj);
					
					$result['status'] = 'success';
					$result['msg']    = 'Bukti fisik telah dibuka kembali';
				}
				else
				{
					$result['status'] = 'success';
					$result['msg']    = 'Bukti fisik telah berhasil di terima oleh '.$penerima->nama;
				}
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'Bukti fisik gagal di terima, silahkan coba kembali';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Bukti fisik gagal di terima, silahkan coba kembali';
		}
		
		die(json_encode($result));
	}
	
	public function save_bukti_fisik_penerimaan_nonperjadin()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id  = $this->input->post('spj_non_id');
		$lampiran_id = $this->input->post('lampiran_id');
		$penerima_by = $this->input->post('penerima_by');
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("spj_non_id", $spj_non_id);
		if ($lampiran_id != 'ALL') {
			$this->db->where("id", $lampiran_id);
		}
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'penerima_by' => $penerima_by,
				'penerima_on' => date('Y-m-d H:i:s', time())
			);
			$this->db->where("spj_non_id", $spj_non_id);
			if ($lampiran_id != 'ALL') {
				$this->db->where("id", $lampiran_id);
			}
			$hasil = $this->db->update("z_spj_non_lampiran", $data);
			if ($hasil)
			{
				$this->db->select("*", false);
				$this->db->from("z_manajemen_auditor");
				$this->db->where("deleted", 0);
				$this->db->where("users_id", $penerima_by);
				$penerima = $this->db->get()->row();
				
				if ($penerima_by == 0)
				{
					$data_spj['pic_bukti_ttd'] = 0;
					$this->db->where("id", $cek->spj_non_id);
					$this->db->update("z_spj_non", $data_spj);
					
					$result['status'] = 'success';
					$result['msg']    = 'Bukti fisik telah dibuka kembali';
				}
				else
				{
					$result['status'] = 'success';
					$result['msg']    = 'Bukti fisik telah berhasil di terima oleh '.$penerima->nama;
				}
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'Bukti fisik gagal di terima, silahkan coba kembali';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Bukti fisik gagal di terima, silahkan coba kembali';
		}
		
		die(json_encode($result));
	}
	
	// ABSENSI
	public function daftar_absensi()
	{
		// $this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));
		$tanggal     = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama");
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->where("a.internal_id",$internal_id);
		$this->db->where("a.deleted",0);
		$lokasi_result = $this->db->get()->result();
		Template::set('lokasi_result', $lokasi_result);
		
		$this->db->select("a.*, b.posisi_name", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$pelaksana_result = $this->db->get()->result();
		Template::set('pelaksana_result', $pelaksana_result);
		
		Template::set('tanggal', $tanggal);
		Template::set('tanggal_indo', $this->tanggal_indo(date('Y-m-d', strtotime($tanggal)), true));
		Template::set('internal_id', $internal_id);
		Template::render();
	}
	
	public function pengajuan_signature_absensi()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$method   			 = $this->input->get('method');
		$internal_id         = base64_decode($this->uri->segment(4));
		$internal_auditor_id = base64_decode($this->uri->segment(5));
		$tanggal             = base64_decode($this->uri->segment(6));
		$tanggal_indo        = $this->tanggal_indo(date('Y-m-d', strtotime($tanggal)), true);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("id", $internal_auditor_id);
		$this->db->where("deleted", 0);
		$pelaksana_result = $this->db->get()->row();
		Template::set('pelaksana_result', $pelaksana_result);
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("id",$pelaksana_result->auditor_id);
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		if ($internal_auditor_id == '0')
		{
			$toolbar_title = '';
		}
		else
		{
			$toolbar_title = ' a.n <b class="fw800 fcorange">'.$pelaksana_result->eksternal_nama.'</b>';
		}
		
		Template::set('method', $method);
		Template::set('internal_id', $internal_id);
		Template::set('internal_auditor_id', $internal_auditor_id);
		Template::set('tanggal', $tanggal);
		Template::set('toolbar_title', 'Konfirmasi Kehadiran '.$toolbar_title.'<span class="fw600 float-right"><i class="fa fa-calendar"></i> '.$tanggal_indo.'</span>');
		Template::render();
	}
	
	public function save_signature_absensi()
	{
		// $this->auth->restrict('Espj.Espj.Index');
		$internal_id         = $this->input->post('internal_id');
		$internal_auditor_id = $this->input->post('internal_auditor_id');
		$nama                = $this->input->post('nama');
		$satker_instansi     = $this->input->post('satker_instansi');
		$jabatan             = $this->input->post('jabatan');
		$tanggal             = $this->input->post('tanggal');
		$hadir               = 1;
		$ttd_img             = $this->input->post('ttd_img');
		$lokasi              = $this->input->post('lokasi');
		$latitude            = $this->input->post('latitude');
		$longitude           = $this->input->post('longitude');
		
		if ($ttd_img != '')
		{
			if ($this->auth->user_id() == null)
			{
				$ttd_by = 0;
			}
			else
			{
				$ttd_by = $this->auth->user_id();
			}
			
			$data = array(
				'internal_id'         => $internal_id,
				'internal_auditor_id' => $internal_auditor_id,
				'nama'                => $nama,
				'satker_instansi'     => $satker_instansi,
				'jabatan'             => $jabatan,
				'tanggal'             => $tanggal,
				'hadir'               => $hadir,
				'ttd_img'             => $ttd_img,
				'lokasi'              => $lokasi,
				'latitude'            => $latitude,
				'longitude'           => $longitude,
				'created_by'          => $ttd_by,
				'created_username'    => $this->auth->user_name(),
				'created_on'          => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->audit_internal_absensi_model->insert($data);
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'Absensi berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'Absensi gagal di tandatangani';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'Absensi gagal di tandatangani';
		}
		
		die(json_encode($result));
	}
	
	public function save_signature_notabsensi()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$method   			 = $this->input->get('method');
		$internal_id         = base64_decode($this->uri->segment(4));
		$internal_auditor_id = base64_decode($this->uri->segment(5));
		$tanggal             = base64_decode($this->uri->segment(6));
		
		// Cek data
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_auditor_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$nama            = $cek->eksternal_nama;
			$satker_instansi = $cek->eksternal_instansi;
			$jabatan         = $cek->eksternal_jabatan;
		}
		else
		{
			$nama            = null;
			$satker_instansi = null;
			$jabatan         = null;
		}
		
		$data = array(
			'internal_id'         => $internal_id,
			'internal_auditor_id' => $internal_auditor_id,
			'nama'                => $nama,
			'satker_instansi'     => $satker_instansi,
			'jabatan'             => $jabatan,
			'tanggal'             => $tanggal,
			'hadir'               => 0,
			'ttd_img'             => null,
			'lokasi'              => null,
			'latitude'            => null,
			'longitude'           => null,
			'created_by'          => $this->auth->user_id(),
			'created_username'    => $this->auth->user_name(),
			'created_on'          => date('Y-m-d H:i:s', time())
		);
		$hasil = $this->audit_internal_absensi_model->insert($data);
		if ($hasil)
		{
			Template::set_message('Berhasil Menyimpan Kehadiran', 'success');
			Template::redirect($this->module_path);
		}
		else
		{
			Template::set_message('Gagal Menyimpan Kehadiran', 'error');
			Template::redirect($this->module_path);
		}
	}
	
	public function komentar_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id      = base64_decode($this->uri->segment(4));
		$internal_id = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, b.nama as pengirim", false);
		$this->db->from("z_spj_komentar a");
		$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id AND b.deleted = 0");
		$this->db->where("a.spj_id",$spj_id);
		$this->db->where("a.internal_id",$internal_id);
		$this->db->where("a.deleted",0);
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		Template::set('spj_id', $spj_id);
		Template::set('internal_id', $internal_id);
		Template::render();
	}
	
	public function komentar_nonperjadin_list()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("a.*, b.nama as pengirim", false);
		$this->db->from("z_spj_non_komentar a");
		$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id AND b.deleted = 0");
		$this->db->where("a.spj_non_id",$spj_non_id);
		$this->db->where("a.deleted",0);
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		Template::set_view('transaksi/komentar_list');
		Template::set('spj_non_id', $spj_non_id);
		Template::render();
	}

	public function komentar_belanja_pegawai_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("a.*, b.nama as pengirim", false);
		$this->db->from("z_spj_belanja_komentar a");
		$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id AND b.deleted = 0");
		$this->db->where("a.spj_belanja_id",$spj_belanja_id);
		$this->db->where("a.deleted",0);
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		Template::set_view('transaksi/komentar_list');
		Template::set('spj_belanja_id', $spj_belanja_id);
		Template::render();
	}

	public function komentar_sk_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("a.*, b.nama as pengirim", false);
		$this->db->from("z_spj_sk_komentar a");
		$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id AND b.deleted = 0");
		$this->db->where("a.spj_sk_id",$spj_sk_id);
		$this->db->where("a.deleted",0);
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		Template::set_view('transaksi/komentar_list');
		Template::set('spj_sk_id', $spj_sk_id);
		Template::render();
	}

	public function komentar_panjer_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("a.*, b.nama as pengirim", false);
		$this->db->from("z_spj_panjer_komentar a");
		$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id AND b.deleted = 0");
		$this->db->where("a.spj_panjer_id",$spj_panjer_id);
		$this->db->where("a.deleted",0);
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		
		Template::set_view('transaksi/komentar_list');
		Template::set('spj_panjer_id', $spj_panjer_id);
		Template::render();
	}
	
	public function get_double_spj()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));
		$pegawai_id  = base64_decode($this->uri->segment(5));
		$date        = base64_decode($this->uri->segment(6));
		
		$result = $this->spj_model->cek_double_spj($internal_id, $pegawai_id, $date);
		Template::set('result', $result);
		
		Template::set('internal_id', $internal_id);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('date', $date);
		Template::set('toolbar_title', 'Cek Double SPJ a.n <b>'.$result[0]->nama.'</b>');
		Template::render();
	}

	public function get_double_spj_sk()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$sk_master_id     = $this->input->post("sk_master_id");
		$spj_sk_id        = $this->input->post("spj_sk_id");
		$spj_sk_detail_id = $this->input->post("spj_sk_detail_id");
		$pegawai_id       = $this->input->post("pegawai_id");
		$periode_awal     = $this->input->post("periode_awal");
		$periode_akhir    = $this->input->post("periode_akhir");
		
		$result = $this->spj_sk_detail_model->cek_double_spj($spj_sk_id, $pegawai_id, $periode_awal, $periode_akhir);
		Template::set('result', $result);
		
		Template::set('sk_master_id', $sk_master_id);
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('spj_sk_detail_id', $spj_sk_detail_id);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('periode_awal', $periode_awal);
		Template::set('periode_akhir', $periode_akhir);
		Template::set('toolbar_title', 'Cek Double SPJ a.n <b class="ffSystemUi fw600">'.$result[0]->pegawai_nama.'</b>');
		Template::render();
	}
	
	public function komentar_jumlah()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id      = base64_decode($this->uri->segment(4));
		$internal_id = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_komentar");
		$this->db->where("spj_id",$spj_id);
		$this->db->where("internal_id",$internal_id);
		$this->db->where("deleted",0);
		$hasil = $this->db->get()->result();
		if ($hasil) {
			$result['jumlah'] = COUNT($hasil);
		} else {
			$result['jumlah'] = 0;
		}
		die(json_encode($result));
	}
	
	public function komentar_nonperjadin_jumlah()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non_komentar");
		$this->db->where("spj_non_id",$spj_non_id);
		$this->db->where("deleted",0);
		$hasil = $this->db->get()->result();
		if ($hasil) {
			$result['jumlah'] = COUNT($hasil);
		} else {
			$result['jumlah'] = 0;
		}
		die(json_encode($result));
	}

	public function komentar_belanja_pegawai_jumlah()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_belanja_komentar");
		$this->db->where("spj_belanja_id",$spj_belanja_id);
		$this->db->where("deleted",0);
		$hasil = $this->db->get()->result();
		if ($hasil) {
			$result['jumlah'] = COUNT($hasil);
		} else {
			$result['jumlah'] = 0;
		}
		die(json_encode($result));
	}

	public function komentar_sk_jumlah()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_komentar");
		$this->db->where("spj_sk_id",$spj_sk_id);
		$this->db->where("deleted",0);
		$hasil = $this->db->get()->result();
		if ($hasil) {
			$result['jumlah'] = COUNT($hasil);
		} else {
			$result['jumlah'] = 0;
		}
		die(json_encode($result));
	}

	public function komentar_panjer_jumlah()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_panjer_komentar");
		$this->db->where("spj_panjer_id",$spj_panjer_id);
		$this->db->where("deleted",0);
		$hasil = $this->db->get()->result();
		if ($hasil) {
			$result['jumlah'] = COUNT($hasil);
		} else {
			$result['jumlah'] = 0;
		}
		die(json_encode($result));
	}
	
	public function save_komentar()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id      = $this->input->post("spj_id");
		$internal_id = $this->input->post("internal_id");
		$message     = $this->input->post("message");
		
		$data = array(
			"spj_id"           => $spj_id,
			"internal_id"      => $internal_id,
			"uraian"           => $message,
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s', time()),
		);
		$hasil = $this->spj_komentar_model->insert($data);
		if ($hasil) {
			$result['status']          = 'success';
			$result['msg']             = 'Komentar berhasil dikirim';
		} else {
			$result['status']          = 'error';
			$result['msg']             = 'Komentar gagal dikirim';
		}
		die(json_encode($result));
	}
	
	public function save_spj_nonperjadin_komentar()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id = $this->input->post("spj_non_id");
		$message    = $this->input->post("message");
		
		$data = array(
			"spj_non_id"       => $spj_non_id,
			"uraian"           => $message,
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s', time()),
		);
		$hasil = $this->spj_non_komentar_model->insert($data);
		if ($hasil) {
			$result['status']          = 'success';
			$result['msg']             = 'Komentar berhasil dikirim';
		} else {
			$result['status']          = 'error';
			$result['msg']             = 'Komentar gagal dikirim';
		}
		die(json_encode($result));
	}

	public function save_spj_belanja_pegawai_komentar()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_belanja_id = $this->input->post("spj_belanja_id");
		$message        = $this->input->post("message");
		
		$data = array(
			"spj_belanja_id"   => $spj_belanja_id,
			"uraian"           => $message,
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s', time()),
		);
		$hasil = $this->spj_belanja_komentar_model->insert($data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Komentar berhasil dikirim';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Komentar gagal dikirim';
		}
		die(json_encode($result));
	}

	public function save_spj_sk_komentar()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_sk');
		$spj_sk_id = $this->input->post("spj_sk_id");
		$message   = $this->input->post("message");
		
		$data = array(
			"spj_sk_id"        => $spj_sk_id,
			"uraian"           => $message,
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s', time()),
		);
		$hasil = $this->spj_sk_komentar_model->insert($data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Komentar berhasil dikirim';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Komentar gagal dikirim';
		}
		die(json_encode($result));
	}

	public function save_spj_panjer_komentar()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_panjer_id = $this->input->post("spj_panjer_id");
		$message   = $this->input->post("message");
		
		$data = array(
			"spj_panjer_id"    => $spj_panjer_id,
			"uraian"           => $message,
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s', time()),
		);
		$hasil = $this->spj_panjer_komentar_model->insert($data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Komentar berhasil dikirim';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Komentar gagal dikirim';
		}
		die(json_encode($result));
	}

	public function save_peserta_luar($nama, $nip, $jabatan, $pangkat_golongan, $instansi, $npwp, $bank_id, $rekening_no, $rekening_nama, $telepon_no, $email)
	{
		$this->auth->restrict('Espj.Espj.Index');
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor_eksternal");
		$this->db->where("nama", $nama);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		$data = array(
			"nama"	  		   => $nama,
			"nip"	  		   => $nip,
			"jabatan" 		   => $jabatan,
			"pangkat_golongan" => $pangkat_golongan,
			"instansi" 		   => $instansi,
			"npwp" 		   	   => $npwp,
			"bank_id" 		   => $bank_id,
			"rekening_no" 	   => $rekening_no,
			"rekening_nama"    => $rekening_nama,
			"telepon_no" 	   => $telepon_no,
			"email" 		   => $email,
		);

		$this->db->select("*", false);
		$this->db->from("z_parameter_bank");
		$this->db->where("deleted", 0);
		$this->db->where("id", $bank_id);
		$cek_bank = $this->db->get()->row();
		if ($cek_bank) {
			$data['bank'] 		   = $cek_bank->nama;
			$data['rekening_kode'] = $cek_bank->kode;
		}

		if ($cek) {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $cek->id);
			$this->db->update("z_manajemen_auditor_eksternal", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$this->manajemen_auditor_eksternal_model->insert($data);
		}

		return true;
	}
	
	// public function mapping_tanggal_pelaksana()
	// {
	// 	$this->db->select("*", false);
	// 	$this->db->from("z_spj_pelaksana");
	// 	$this->db->where("deleted", 0);
	// 	$result = $this->db->get()->result();
	// 	if ($result)
	// 	{
	// 		foreach ($result as $row)
	// 		{
	// 			if ($row->start_date != null)
	// 			{
	// 				$list_tanggal = $this->getDatesFromRange2($row->start_date, $row->end_date);
	// 				$data = array(
	// 					'date' => $list_tanggal,
	// 				);
	// 				$this->db->where("id", $row->id);
	// 				$hasil = $this->db->update("z_spj_pelaksana", $data);
	// 			}
	// 		}
	// 	}
	
	// 	die(var_dump($hasil));
	// }
						
	public function change_jenis_lampiran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id    = base64_decode($this->uri->segment(4));
		$jenis = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'jenis' 						=> $jenis,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_spj_lampiran", $data);
			if ($hasil)
			{
				$data_spj['pic_bukti_ttd'] = 0;
				$this->db->where("id", $cek->spj_id);
				$this->db->update("z_spj", $data_spj);
				$result['status']     = 'success';
			}
			else
			{
				$result['status']     = 'error';
			}
		}
		else
		{
			$result['status']     = 'error';
		}
		die(json_encode($result));
	}
	
	public function change_jenis_lampiran_non()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$id    = base64_decode($this->uri->segment(4));
		$jenis = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'jenis' 						=> $jenis,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_spj_non_lampiran", $data);
			if ($hasil)
			{
				$data_spj['pic_bukti_ttd'] = 0;
				$this->db->where("id", $cek->spj_non_id);
				$this->db->update("z_spj_non", $data_spj);
				$result['status']     = 'success';
			}
			else
			{
				$result['status']     = 'error';
			}
		}
		else
		{
			$result['status']     = 'error';
		}
		die(json_encode($result));
	}

	public function change_jenis_lampiran_belanja()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id    = base64_decode($this->uri->segment(4));
		$jenis = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_belanja_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'jenis' 			=> $jenis,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_spj_belanja_lampiran", $data);
			if ($hasil)
			{
				// $data_spj['pic_bukti_ttd'] = 0;
				$this->db->where("id", $cek->spj_belanja_id);
				$this->db->update("z_spj_belanja", $data_spj);
				$result['status']     = 'success';
			}
			else
			{
				$result['status']     = 'error';
			}
		}
		else
		{
			$result['status']     = 'error';
		}
		die(json_encode($result));
	}
	
	public function change_pic_lampiran()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_id       = base64_decode($this->uri->segment(4));
		$pic_bukti_id = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'pic_bukti_id'  => $pic_bukti_id,
				'pic_bukti_ttd' => 0,
			);
			
			$this->db->where("id", $spj_id);
			$hasil = $this->db->update("z_spj", $data);
			if ($hasil)
			{
				$result['status']     = 'success';
				$result['msg']        = 'PIC telah berhasil di tetapkan';
			}
			else
			{
				$result['status']     = 'error';
				$result['msg']        = 'PIC gagal di tetapkan';
			}
		}
		else
		{
			$result['status']     = 'error';
			$result['msg']        = 'PIC gagal di tetapkan';
		}
		die(json_encode($result));
	}
	
	public function change_pic_lampiran_nonperjadin()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		$spj_non_id   = base64_decode($this->uri->segment(4));
		$pic_bukti_id = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_spj_non");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_non_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'pic_bukti_id'  => $pic_bukti_id,
				'pic_bukti_ttd' => 0,
			);
			
			$this->db->where("id", $spj_non_id);
			$hasil = $this->db->update("z_spj_non", $data);
			if ($hasil)
			{
				$result['status']     = 'success';
				$result['msg']        = 'PIC telah berhasil di tetapkan';
			}
			else
			{
				$result['status']     = 'error';
				$result['msg']        = 'PIC gagal di tetapkan';
			}
		}
		else
		{
			$result['status']     = 'error';
			$result['msg']        = 'PIC gagal di tetapkan';
		}
		die(json_encode($result));
	}

	public function excel_cms_perjadin()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
	
		$header 		  = $this->spj_model->get_spj($spj_id, 1);
		$detail 		  = $this->spj_model->get_detail_penugasan($internal_id);
		$detail_pelaksana = $this->spj_model->get_detail_pelaksana($spj_id, 'ALL');

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
	    // Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;
	    // Settingan awal fil excel

		$excel->getActiveSheet()->setCellValue('A1','No');
		$excel->getActiveSheet()->mergeCells('A1:A2');
		$excel->getActiveSheet()->setCellValue('B1','Sender Information');
		$excel->getActiveSheet()->setCellValue('B2','Account Number');
		$excel->getActiveSheet()->setCellValue('C1','Beneficiary Information');
		$excel->getActiveSheet()->mergeCells('C1:E1');
		$excel->getActiveSheet()->setCellValue('C2','Account Number');
		$excel->getActiveSheet()->setCellValue('D2','Account Name');
		$excel->getActiveSheet()->setCellValue('E2','eMail Address');
		$excel->getActiveSheet()->setCellValue('F1','Transaction Information');
		$excel->getActiveSheet()->mergeCells('F1:L1');
		$excel->getActiveSheet()->setCellValue('F2','Amount');
		$excel->getActiveSheet()->setCellValue('G2','Currency');
		$excel->getActiveSheet()->setCellValue('H2','Charge Type');
		$excel->getActiveSheet()->setCellValue('I2','Voucher Code');
		$excel->getActiveSheet()->setCellValue('J2','BI Trx Code');
		$excel->getActiveSheet()->setCellValue('K2','Remark');
		$excel->getActiveSheet()->setCellValue('L2','Ref Number');
		
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);

		$excel->getActiveSheet()->getStyle('A1:L2')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:L2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:L2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A3:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A3:A9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('B3:C9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('B3:C9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('F3:H9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('F3:H9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A1:L9999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getStyle("A1:L9999")->getFont()->setSize(12);
		$styleArrayBorder = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);
		$styleArrayColor = array(
			'fill' => array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'color' => array('rgb' => 'afd9f1')
			)
		);
		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Converter");
		$excel->setActiveSheetIndex(0);

		$jumlah_data = COUNT($detail_pelaksana);
		$no = 1;
		$j  = 3;
		$ttransportasi = 0;
		$tharian       = 0;
		$tpenginapan   = 0;
		$trepresentasi = 0;
		$tuangmuka     = 0;
		$tsubtotal     = 0;
		$tsisa         = 0;
		$tjumlah       = 0;
		for ($i=0; $i < $jumlah_data; $i++) { 
			$transportasi  = $this->spj_model->sum_biaya_spj($spj_id, $detail_pelaksana[$i]->id, 1);
			$harian        = $this->spj_model->sum_biaya_spj($spj_id, $detail_pelaksana[$i]->id, 2);
			$penginapan    = $this->spj_model->sum_biaya_spj($spj_id, $detail_pelaksana[$i]->id, 3);
			$representasi  = $this->spj_model->sum_biaya_spj($spj_id, $detail_pelaksana[$i]->id, 4);
			$uangmuka      = $this->spj_model->sum_biaya_spj($spj_id, $detail_pelaksana[$i]->id, 5);
			$sub_total     = $transportasi->sub_total + $harian->sub_total + $penginapan->sub_total + $representasi->sub_total;
			$sisa          = $sub_total - $uangmuka->sub_total;

			if ($sisa > 0) {
				$ttransportasi += $transportasi->sub_total;
				$tharian       += $harian->sub_total;
				$tpenginapan   += $penginapan->sub_total;
				$trepresentasi += $representasi->sub_total;
				$tuangmuka     += $uangmuka->sub_total;
				$tsubtotal     += $sub_total;
				$tsisa         += $sisa;
				$tjumlah       += 1;
			}

			if ($detail_pelaksana[$i]->kategori_pelaksana == 'EKSTERNAL') {
				$account_bank = $this->spj_model->get_detail_bank_account_eksternal($detail_pelaksana[$i]->nama, $detail_pelaksana[$i]->nip);
				if ($account_bank) {
					$account_number = $account_bank->rekening_no;
					if (trim($account_bank->rekening_nama) == '') {
						$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->nama));
					} else {
						$account_name   = strtoupper(strtolower($account_bank->rekening_nama));
					}
					$email          = $account_bank->email;
					$bank           = $account_bank->bank_nama;
				} else {
					$account_number = 0;
					$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->nama));
					$email          = '';
					$bank           = '';
				}
			} else {
				$account_bank = $this->spj_model->get_detail_bank_account($detail_pelaksana[$i]->auditor_id);
				if ($account_bank) {
					$account_number = $account_bank->account_number;
					$account_name   = $account_bank->account_name;
					$email          = $account_bank->email;
					$bank           = $account_bank->bank_nama;
				} else {
					$account_number = 0;
					$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->nama));
					$email          = '';
					$bank           = '';
				}
			}

			if ($sisa > 0) {
				$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
				$excel->getActiveSheet()->setCellValue('B'.$j,'651036642801000');
				$excel->getActiveSheet()->setCellValue('C'.$j,$account_number);
				$excel->getActiveSheet()->setCellValue('D'.$j,$account_name);
				$excel->getActiveSheet()->setCellValue('E'.$j,$email);
				if ($email != '') {
					$excel->getActiveSheet()->getCell('E'.$j)->getHyperlink()->setUrl('mailto:'.$email);
					$excel->getActiveSheet()->getStyle('E'.$j)->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_BLUE);
					$excel->getActiveSheet()->getStyle('E'.$j)->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
				}
				$excel->getActiveSheet()->setCellValue('F'.$j,$sisa);
				$excel->getActiveSheet()->setCellValue('G'.$j,'IDR');
				$excel->getActiveSheet()->setCellValue('H'.$j,'OUR');
				$excel->getActiveSheet()->setCellValue('I'.$j,'');
				$excel->getActiveSheet()->setCellValue('J'.$j,'');
				$excel->getActiveSheet()->setCellValue('K'.$j,$bank);
				$excel->getActiveSheet()->setCellValue('L'.$j,'');
				
				$j++;
			}
		}

		$excel->getActiveSheet()->setCellValue('A'.$j,'COUNT');
		$excel->getActiveSheet()->setCellValue('B'.$j,$tjumlah);
		$excel->getActiveSheet()->setCellValue('A'.($j + 1),'TOTAL');
		$excel->getActiveSheet()->setCellValue('B'.($j + 1),$tsisa);
		$excel->getActiveSheet()->setCellValue('A'.($j + 2),'DATE');
		$excel->getActiveSheet()->setCellValue('A'.($j + 3),'TIME');
		$excel->getActiveSheet()->getStyle('A'.$j.':A'.($j + 3))->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A'.$j.':B'.($j + 3))->applyFromArray($styleArrayBorder);
		$excel->getActiveSheet()->getStyle('A'.$j.':A'.($j + 3))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('A'.$j.':A'.($j + 3))->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A1:L'.($j - 1))->applyFromArray($styleArrayBorder);
		$excel->getActiveSheet()->getStyle('B2:C'.($j - 1))->getNumberFormat()->setFormatCode('0');

		$fileName = 'Rekap Bahan CMS BRI '.$detail->nomor_st.'.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	public function excel_cms_perjadin2()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
	
		$header 		  = $this->spj_model->get_spj($spj_id, 1);
		$detail 		  = $this->spj_model->get_detail_penugasan($internal_id);
		$detail_pelaksana = $this->spj_model->get_detail_pelaksana($spj_id, 'ALL');

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;
		// Settingan awal file excel

		// Set header kolom dari A2 sampai AJ2, tanpa merge, sesuai permintaan
		$headers = [
			'No', 'CustRefNo', 'InstructionCode', 'ValueDate', 'Debit Account', 'Sender Name', 'BenBankIdentifier',
			'Credit Account', 'Beneficiary Name', 'Beneficiary Address', 'Amount', 'Currency', 'TrxRemark', 'Notification',
			'Charge Type', 'FxCode', 'Rate Voucher Code', 'Sender Address', 'Ben Mobile Number', 'Sender Country Code',
			'Beneficiary Country Code', 'BenBankName', 'BenBankAddress', 'BenBankCountryCode', 'InterBankIdentifier',
			'InterBankName', 'InterBankAddress', 'InterBankCountryCode', 'Beneficiary Category', 'Beneficiary Relation',
			'BI Transaction Code', 'Simodis Info', 'Enrichment Details 1', 'Enrichment Details 2', 'Enrichment Details 3', 'Enrichment Details 4'
		];
		$col = 'A';
		foreach ($headers as $header_text) {
			$excel->getActiveSheet()->setCellValue($col.'2', $header_text);
			$excel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
			$col++;
		}
		$lastCol = PHPExcel_Cell::stringFromColumnIndex(count($headers) - 1); // AJ
		$excel->getActiveSheet()->getStyle('A2:'.$lastCol.'2')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A2:'.$lastCol.'2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A2:'.$lastCol.'2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A2:'.$lastCol.'2')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getStyle("A2:".$lastCol."2")->getFont()->setSize(12);

		$styleArrayBorder = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Transaction Records");
		$excel->setActiveSheetIndex(0);

		$jumlah_data = COUNT($detail_pelaksana);
		$no = 1;
		$j  = 3; // Mulai dari row 3 (setelah header di row 2)
		$ttransportasi = 0;
		$tharian       = 0;
		$tpenginapan   = 0;
		$trepresentasi = 0;
		$tuangmuka     = 0;
		$tsubtotal     = 0;
		$tsisa         = 0;
		$tjumlah       = 0;
		for ($i=0; $i < $jumlah_data; $i++) { 
			$transportasi  = $this->spj_model->sum_biaya_spj($spj_id, $detail_pelaksana[$i]->id, 1);
			$harian        = $this->spj_model->sum_biaya_spj($spj_id, $detail_pelaksana[$i]->id, 2);
			$penginapan    = $this->spj_model->sum_biaya_spj($spj_id, $detail_pelaksana[$i]->id, 3);
			$representasi  = $this->spj_model->sum_biaya_spj($spj_id, $detail_pelaksana[$i]->id, 4);
			$uangmuka      = $this->spj_model->sum_biaya_spj($spj_id, $detail_pelaksana[$i]->id, 5);
			$sub_total     = $transportasi->sub_total + $harian->sub_total + $penginapan->sub_total + $representasi->sub_total;
			$sisa          = $sub_total - $uangmuka->sub_total;

			if ($sisa > 0) {
				$ttransportasi += $transportasi->sub_total;
				$tharian       += $harian->sub_total;
				$tpenginapan   += $penginapan->sub_total;
				$trepresentasi += $representasi->sub_total;
				$tuangmuka     += $uangmuka->sub_total;
				$tsubtotal     += $sub_total;
				$tsisa         += $sisa;
				$tjumlah       += 1;
			}

			if ($detail_pelaksana[$i]->kategori_pelaksana == 'EKSTERNAL') {
				$account_bank = $this->spj_model->get_detail_bank_account_eksternal($detail_pelaksana[$i]->nama, $detail_pelaksana[$i]->nip);
				if ($account_bank) {
					$account_number = $account_bank->rekening_no;
					if (trim($account_bank->rekening_nama) == '') {
						$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->nama));
					} else {
						$account_name   = strtoupper(strtolower($account_bank->rekening_nama));
					}
					$email          = $account_bank->email;
					$bank           = $account_bank->bank_nama;
				} else {
					$account_number = 0;
					$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->nama));
					$email          = '';
					$bank           = '';
				}
			} else {
				$account_bank = $this->spj_model->get_detail_bank_account($detail_pelaksana[$i]->auditor_id);
				if ($account_bank) {
					$account_number = $account_bank->account_number;
					$account_name   = $account_bank->account_name;
					$email          = $account_bank->email;
					$bank           = $account_bank->bank_nama;
				} else {
					$account_number = 0;
					$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->nama));
					$email          = '';
					$bank           = '';
				}
			}

			if ($sisa > 0) {
				$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
				$excel->getActiveSheet()->setCellValue('B'.$j,'');
				$excel->getActiveSheet()->setCellValue('C'.$j,'IFT');
				$excel->getActiveSheet()->setCellValue('D'.$j,'');
				$excel->getActiveSheet()->setCellValueExplicit('E'.$j, '651036642801000', PHPExcel_Cell_DataType::TYPE_STRING);
				$excel->getActiveSheet()->setCellValue('F'.$j,'BPG 018 ITJEN KEMENTRIAN XXX');
				$excel->getActiveSheet()->setCellValue('G'.$j,'BRINIDJA');
				$excel->getActiveSheet()->setCellValue('H'.$j,$account_number);
				$excel->getActiveSheet()->setCellValue('I'.$j,$account_name);
				$excel->getActiveSheet()->setCellValue('J'.$j,'JAKARTA');
				$excel->getActiveSheet()->setCellValue('K'.$j,$sisa);
				$excel->getActiveSheet()->setCellValue('L'.$j,'IDR');
				$excel->getActiveSheet()->setCellValue('M'.$j,$bank);
				$excel->getActiveSheet()->setCellValue('N'.$j,$email);
				if ($email != '') {
					$excel->getActiveSheet()->getCell('N'.$j)->getHyperlink()->setUrl('mailto:'.$email);
					$excel->getActiveSheet()->getStyle('N'.$j)->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_BLUE);
					$excel->getActiveSheet()->getStyle('N'.$j)->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
				}
				$excel->getActiveSheet()->setCellValue('O'.$j,'OUR');
				$excel->getActiveSheet()->setCellValue('P'.$j,'ID');
				$excel->getActiveSheet()->setCellValue('Q'.$j,'');
				$excel->getActiveSheet()->setCellValue('R'.$j,'JAKARTA');
				$excel->getActiveSheet()->setCellValue('S'.$j,'');
				$excel->getActiveSheet()->setCellValue('T'.$j,'');
				$excel->getActiveSheet()->setCellValue('U'.$j,'');
				$excel->getActiveSheet()->setCellValue('V'.$j,'');
				$excel->getActiveSheet()->setCellValue('W'.$j,'');
				$excel->getActiveSheet()->setCellValue('X'.$j,'');
				$excel->getActiveSheet()->setCellValue('Y'.$j,'');
				$excel->getActiveSheet()->setCellValue('Z'.$j,'');
				$excel->getActiveSheet()->setCellValue('AA'.$j,'');
				$excel->getActiveSheet()->setCellValue('AB'.$j,'');
				$excel->getActiveSheet()->setCellValue('AC'.$j,'');
				$excel->getActiveSheet()->setCellValue('AD'.$j,'');
				$excel->getActiveSheet()->setCellValue('AE'.$j,'');
				$excel->getActiveSheet()->setCellValue('AF'.$j,'');
				$excel->getActiveSheet()->setCellValue('AG'.$j,'');
				$excel->getActiveSheet()->setCellValue('AH'.$j,'');
				$excel->getActiveSheet()->setCellValue('AI'.$j,'');
				$excel->getActiveSheet()->setCellValue('AJ'.$j,'');

				$excel->getActiveSheet()->getStyle('L'.$j.':AJ'.$j)
					->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				$excel->getActiveSheet()->getStyle('G'.$j.':J'.$j)
					->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				$excel->getActiveSheet()->getStyle('A'.$j.':D'.$j)
					->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

				$excel->getActiveSheet()->getStyle('L'.$j.':AJ'.$j)
					->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				$excel->getActiveSheet()->getStyle('G'.$j.':J'.$j)
					->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				$excel->getActiveSheet()->getStyle('A'.$j.':D'.$j)
					->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

				// Set E dan K align right
				$excel->getActiveSheet()->getStyle('E'.$j)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
				$excel->getActiveSheet()->getStyle('K'.$j)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

				$j++;
			}
		}

		$excel->getActiveSheet()->mergeCells('A'.$j.':B'.$j);
		$excel->getActiveSheet()->setCellValue('A'.$j,'Total Records');
		$excel->getActiveSheet()->mergeCells('A'.($j + 1).':B'.($j + 1));
		$excel->getActiveSheet()->setCellValue('A'.($j + 1),'Total Amount');
		$excel->getActiveSheet()->getStyle('A'.$j.':C'.($j + 1))->getFont()->setBold(true);
		$excel->getActiveSheet()->setCellValue('C'.$j,$tjumlah);
		$excel->getActiveSheet()->setCellValue('C'.($j + 1),$tsisa);
		$excel->getActiveSheet()->getStyle('A'.$j.':C'.($j + 1))->applyFromArray($styleArrayBorder);
		$excel->getActiveSheet()->getStyle('A2:'.$lastCol.($j - 1))->applyFromArray($styleArrayBorder);

		$fileName = 'Rekap Bahan CMS BRI '.$detail->nomor_st.'.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	public function excel_cms_sk()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$sk_master_id = base64_decode($this->uri->segment(4));
		$spj_sk_id    = base64_decode($this->uri->segment(5));
		
		$master           = $this->spj_sk_master_model->get_header_detail($sk_master_id);
		$pelaksana        = $this->spj_sk_master_model->get_pelaksana_list($sk_master_id);
		$header           = $this->spj_sk_model->get_header($spj_sk_id);
		$detail_pelaksana = $this->spj_sk_detail_model->get_list($spj_sk_id, 'ALL', 'ALL', 'ALL');
		$bulan 					  = getRangeBulanTahun($header->periode_awal, $header->periode_akhir);

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
	    // Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;
	    // Settingan awal fil excel

		$excel->getActiveSheet()->setCellValue('A1','No');
		$excel->getActiveSheet()->mergeCells('A1:A2');
		$excel->getActiveSheet()->setCellValue('B1','Sender Information');
		$excel->getActiveSheet()->setCellValue('B2','Account Number');
		$excel->getActiveSheet()->setCellValue('C1','Beneficiary Information');
		$excel->getActiveSheet()->mergeCells('C1:E1');
		$excel->getActiveSheet()->setCellValue('C2','Account Number');
		$excel->getActiveSheet()->setCellValue('D2','Account Name');
		$excel->getActiveSheet()->setCellValue('E2','eMail Address');
		$excel->getActiveSheet()->setCellValue('F1','Transaction Information');
		$excel->getActiveSheet()->mergeCells('F1:L1');
		$excel->getActiveSheet()->setCellValue('F2','Amount');
		$excel->getActiveSheet()->setCellValue('G2','Currency');
		$excel->getActiveSheet()->setCellValue('H2','Charge Type');
		$excel->getActiveSheet()->setCellValue('I2','Voucher Code');
		$excel->getActiveSheet()->setCellValue('J2','BI Trx Code');
		$excel->getActiveSheet()->setCellValue('K2','Remark');
		$excel->getActiveSheet()->setCellValue('L2','Ref Number');
		
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);

		$excel->getActiveSheet()->getStyle('A1:L2')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:L2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:L2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A3:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A3:A9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('B3:C9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('B3:C9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('F3:H9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('F3:H9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A1:L9999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getStyle("A1:L9999")->getFont()->setSize(12);
		$styleArrayBorder = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);
		$styleArrayColor = array(
			'fill' => array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'color' => array('rgb' => 'afd9f1')
			)
		);
		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Converter");
		$excel->setActiveSheetIndex(0);

		$jumlah_data = COUNT($detail_pelaksana);
		$no      = 1;
		$j       = 3;
		$tsisa   = 0;
		$tjumlah = 0;
		for ($i=0; $i < $jumlah_data; $i++) { 
			$sisa = $detail_pelaksana[$i]->total_bersih * 1;

			if ($sisa > 0) {
				$tsisa         += $sisa;
				$tjumlah       += 1;
			}

			if ($detail_pelaksana[$i]->kategori == 'EKSTERNAL') {
				$account_bank = $this->spj_model->get_detail_bank_account_eksternal($detail_pelaksana[$i]->pegawai_nama, $detail_pelaksana[$i]->pegawai_nip);
				if ($account_bank) {
					$account_number = $account_bank->rekening_no;
					if (trim($account_bank->rekening_nama) == '') {
						$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->pegawai_nama));
					} else {
						$account_name   = strtoupper(strtolower($account_bank->rekening_nama));
					}
					$email          = $account_bank->email;
					$bank           = $account_bank->bank_nama;
				} else {
					$account_number = 0;
					$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->pegawai_nama));
					$email          = '';
					$bank           = '';
				}
			} else {
				$account_bank = $this->spj_model->get_detail_bank_account($detail_pelaksana[$i]->pegawai_id);
				if ($account_bank) {
					$account_number = $account_bank->account_number;
					$account_name   = strtoupper(strtolower($account_bank->account_name));
					$email          = $account_bank->email;
					$bank           = $account_bank->bank_nama;
				} else {
					$account_number = 0;
					$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->pegawai_nama));
					$email          = '';
					$bank           = '';
				}
			}

			if ($sisa > 0) {
				$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
				$excel->getActiveSheet()->setCellValue('B'.$j,'651036642801000');
				$excel->getActiveSheet()->setCellValue('C'.$j,$account_number);
				$excel->getActiveSheet()->setCellValue('D'.$j,$account_name);
				$excel->getActiveSheet()->setCellValue('E'.$j,$email);
				if ($email != '') {
					$excel->getActiveSheet()->getCell('E'.$j)->getHyperlink()->setUrl('mailto:'.$email);
					$excel->getActiveSheet()->getStyle('E'.$j)->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_BLUE);
					$excel->getActiveSheet()->getStyle('E'.$j)->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
				}
				$excel->getActiveSheet()->setCellValue('F'.$j,$sisa);
				$excel->getActiveSheet()->setCellValue('G'.$j,'IDR');
				$excel->getActiveSheet()->setCellValue('H'.$j,'OUR');
				$excel->getActiveSheet()->setCellValue('I'.$j,'');
				$excel->getActiveSheet()->setCellValue('J'.$j,'');
				$excel->getActiveSheet()->setCellValue('K'.$j,$bank);
				$excel->getActiveSheet()->setCellValue('L'.$j,'');
				
				$j++;
			}
		}

		$excel->getActiveSheet()->setCellValue('A'.$j,'COUNT');
		$excel->getActiveSheet()->setCellValue('B'.$j,$tjumlah);
		$excel->getActiveSheet()->setCellValue('A'.($j + 1),'TOTAL');
		$excel->getActiveSheet()->setCellValue('B'.($j + 1),$tsisa);
		$excel->getActiveSheet()->setCellValue('A'.($j + 2),'DATE');
		$excel->getActiveSheet()->setCellValue('A'.($j + 3),'TIME');
		$excel->getActiveSheet()->getStyle('A'.$j.':A'.($j + 3))->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A'.$j.':B'.($j + 3))->applyFromArray($styleArrayBorder);
		$excel->getActiveSheet()->getStyle('A'.$j.':A'.($j + 3))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('A'.$j.':A'.($j + 3))->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A1:L'.($j - 1))->applyFromArray($styleArrayBorder);
		$excel->getActiveSheet()->getStyle('B2:C'.($j - 1))->getNumberFormat()->setFormatCode('0');

		$fileName = 'Rekap Bahan CMS BRI '.$detail->nomor_st.'.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	public function excel_cms_sk2()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$sk_master_id = base64_decode($this->uri->segment(4));
		$spj_sk_id    = base64_decode($this->uri->segment(5));
		
		$master           = $this->spj_sk_master_model->get_header_detail($sk_master_id);
		$pelaksana        = $this->spj_sk_master_model->get_pelaksana_list($sk_master_id);
		$header           = $this->spj_sk_model->get_header($spj_sk_id);
		$detail_pelaksana = $this->spj_sk_detail_model->get_list($spj_sk_id, 'ALL', 'ALL', 'ALL');
		$bulan 					  = getRangeBulanTahun($header->periode_awal, $header->periode_akhir);

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;
		// Settingan awal file excel

		// Set header kolom dari A2 sampai AJ2, tanpa merge, sesuai permintaan
		$headers = [
			'No', 'CustRefNo', 'InstructionCode', 'ValueDate', 'Debit Account', 'Sender Name', 'BenBankIdentifier',
			'Credit Account', 'Beneficiary Name', 'Beneficiary Address', 'Amount', 'Currency', 'TrxRemark', 'Notification',
			'Charge Type', 'FxCode', 'Rate Voucher Code', 'Sender Address', 'Ben Mobile Number', 'Sender Country Code',
			'Beneficiary Country Code', 'BenBankName', 'BenBankAddress', 'BenBankCountryCode', 'InterBankIdentifier',
			'InterBankName', 'InterBankAddress', 'InterBankCountryCode', 'Beneficiary Category', 'Beneficiary Relation',
			'BI Transaction Code', 'Simodis Info', 'Enrichment Details 1', 'Enrichment Details 2', 'Enrichment Details 3', 'Enrichment Details 4'
		];
		$col = 'A';
		foreach ($headers as $header_text) {
			$excel->getActiveSheet()->setCellValue($col.'2', $header_text);
			$excel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
			$col++;
		}
		$lastCol = PHPExcel_Cell::stringFromColumnIndex(count($headers) - 1); // AJ
		$excel->getActiveSheet()->getStyle('A2:'.$lastCol.'2')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A2:'.$lastCol.'2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A2:'.$lastCol.'2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A2:'.$lastCol.'2')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getStyle("A2:".$lastCol."2")->getFont()->setSize(12);

		$styleArrayBorder = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Transaction Records");
		$excel->setActiveSheetIndex(0);

		$jumlah_data = COUNT($detail_pelaksana);
		$no      = 1;
		$j       = 3;
		$tsisa   = 0;
		$tjumlah = 0;
		for ($i=0; $i < $jumlah_data; $i++) { 
			$sisa = $detail_pelaksana[$i]->total_bersih * 1;

			if ($sisa > 0) {
				$tsisa         += $sisa;
				$tjumlah       += 1;
			}

			if ($detail_pelaksana[$i]->kategori == 'EKSTERNAL') {
				$account_bank = $this->spj_model->get_detail_bank_account_eksternal($detail_pelaksana[$i]->pegawai_nama, $detail_pelaksana[$i]->pegawai_nip);
				if ($account_bank) {
					$account_number = $account_bank->rekening_no;
					if (trim($account_bank->rekening_nama) == '') {
						$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->pegawai_nama));
					} else {
						$account_name   = strtoupper(strtolower($account_bank->rekening_nama));
					}
					$email          = $account_bank->email;
					$bank           = $account_bank->bank_nama;
				} else {
					$account_number = 0;
					$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->pegawai_nama));
					$email          = '';
					$bank           = '';
				}
			} else {
				$account_bank = $this->spj_model->get_detail_bank_account($detail_pelaksana[$i]->pegawai_id);
				if ($account_bank) {
					$account_number = $account_bank->account_number;
					$account_name   = strtoupper(strtolower($account_bank->account_name));
					$email          = $account_bank->email;
					$bank           = $account_bank->bank_nama;
				} else {
					$account_number = 0;
					$account_name   = strtoupper(strtolower($detail_pelaksana[$i]->pegawai_nama));
					$email          = '';
					$bank           = '';
				}
			}

			if ($sisa > 0) {
				$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
				$excel->getActiveSheet()->setCellValue('B'.$j,'');
				$excel->getActiveSheet()->setCellValue('C'.$j,'IFT');
				$excel->getActiveSheet()->setCellValue('D'.$j,'');
				$excel->getActiveSheet()->setCellValueExplicit('E'.$j, '651036642801000', PHPExcel_Cell_DataType::TYPE_STRING);
				$excel->getActiveSheet()->setCellValue('F'.$j,'BPG 018 ITJEN KEMENTRIAN XXX');
				$excel->getActiveSheet()->setCellValue('G'.$j,'BRINIDJA');
				$excel->getActiveSheet()->setCellValue('H'.$j,$account_number);
				$excel->getActiveSheet()->setCellValue('I'.$j,$account_name);
				$excel->getActiveSheet()->setCellValue('J'.$j,'JAKARTA');
				$excel->getActiveSheet()->setCellValue('K'.$j,$sisa);
				$excel->getActiveSheet()->setCellValue('L'.$j,'IDR');
				$excel->getActiveSheet()->setCellValue('M'.$j,$bank);
				$excel->getActiveSheet()->setCellValue('N'.$j,$email);
				if ($email != '') {
					$excel->getActiveSheet()->getCell('N'.$j)->getHyperlink()->setUrl('mailto:'.$email);
					$excel->getActiveSheet()->getStyle('N'.$j)->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_BLUE);
					$excel->getActiveSheet()->getStyle('N'.$j)->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
				}
				$excel->getActiveSheet()->setCellValue('O'.$j,'OUR');
				$excel->getActiveSheet()->setCellValue('P'.$j,'ID');
				$excel->getActiveSheet()->setCellValue('Q'.$j,'');
				$excel->getActiveSheet()->setCellValue('R'.$j,'JAKARTA');
				$excel->getActiveSheet()->setCellValue('S'.$j,'');
				$excel->getActiveSheet()->setCellValue('T'.$j,'');
				$excel->getActiveSheet()->setCellValue('U'.$j,'');
				$excel->getActiveSheet()->setCellValue('V'.$j,'');
				$excel->getActiveSheet()->setCellValue('W'.$j,'');
				$excel->getActiveSheet()->setCellValue('X'.$j,'');
				$excel->getActiveSheet()->setCellValue('Y'.$j,'');
				$excel->getActiveSheet()->setCellValue('Z'.$j,'');
				$excel->getActiveSheet()->setCellValue('AA'.$j,'');
				$excel->getActiveSheet()->setCellValue('AB'.$j,'');
				$excel->getActiveSheet()->setCellValue('AC'.$j,'');
				$excel->getActiveSheet()->setCellValue('AD'.$j,'');
				$excel->getActiveSheet()->setCellValue('AE'.$j,'');
				$excel->getActiveSheet()->setCellValue('AF'.$j,'');
				$excel->getActiveSheet()->setCellValue('AG'.$j,'');
				$excel->getActiveSheet()->setCellValue('AH'.$j,'');
				$excel->getActiveSheet()->setCellValue('AI'.$j,'');
				$excel->getActiveSheet()->setCellValue('AJ'.$j,'');

				$excel->getActiveSheet()->getStyle('L'.$j.':AJ'.$j)
					->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				$excel->getActiveSheet()->getStyle('G'.$j.':J'.$j)
					->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				$excel->getActiveSheet()->getStyle('A'.$j.':D'.$j)
					->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

				$excel->getActiveSheet()->getStyle('L'.$j.':AJ'.$j)
					->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				$excel->getActiveSheet()->getStyle('G'.$j.':J'.$j)
					->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				$excel->getActiveSheet()->getStyle('A'.$j.':D'.$j)
					->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

				// Set E dan K align right
				$excel->getActiveSheet()->getStyle('E'.$j)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
				$excel->getActiveSheet()->getStyle('K'.$j)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

				$j++;
			}
		}

		$excel->getActiveSheet()->mergeCells('A'.$j.':B'.$j);
		$excel->getActiveSheet()->setCellValue('A'.$j,'Total Records');
		$excel->getActiveSheet()->mergeCells('A'.($j + 1).':B'.($j + 1));
		$excel->getActiveSheet()->setCellValue('A'.($j + 1),'Total Amount');
		$excel->getActiveSheet()->getStyle('A'.$j.':C'.($j + 1))->getFont()->setBold(true);
		$excel->getActiveSheet()->setCellValue('C'.$j,$tjumlah);
		$excel->getActiveSheet()->setCellValue('C'.($j + 1),$tsisa);
		$excel->getActiveSheet()->getStyle('A'.$j.':C'.($j + 1))->applyFromArray($styleArrayBorder);
		$excel->getActiveSheet()->getStyle('A2:'.$lastCol.($j - 1))->applyFromArray($styleArrayBorder);

		$fileName = 'Rekap Bahan CMS BRI '.$detail->nomor_st.'.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}
	
	public function tanggal_indo($tanggal, $cetak_hari = false){
		$hari = array ( 1 =>    'Senin',
			'Selasa',
			'Rabu',
			'Kamis',
			'Jumat',
			'Sabtu',
			'Minggu'
		);
			
		$bulan = array (1 =>   'Januari',
			'Februari',
			'Maret',
			'April',
			'Mei',
			'Juni',
			'Juli',
			'Agustus',
			'September',
			'Oktober',
			'November',
			'Desember'
		);
		$split    = explode('-', $tanggal);
		$tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];
		
		if ($cetak_hari) {
			$num = date('N', strtotime($tanggal));
			return $hari[$num] . ', ' . $tgl_indo;
		}

		return $tgl_indo;
	}
				
	public function getDatesFromRange($start, $end, $format = 'Y-m-d') {
		$interval = new DateInterval('P1D');
		$realEnd  = new DateTime($end);
		$realEnd->add($interval);
		$period   = new DatePeriod(new DateTime($start), $interval, $realEnd);
		foreach($period as $date) {
			$tanggal[] = $date->format($format);
		}
		$list_tanggal = implode("','",$tanggal);
		return $list_tanggal;
	}
	
	public function getDatesFromRange2($start, $end, $format = 'Y-m-d') {
		$interval = new DateInterval('P1D');
		$realEnd  = new DateTime($end);
		$realEnd->add($interval);
		$period   = new DatePeriod(new DateTime($start), $interval, $realEnd);
		foreach($period as $date) {
			$tanggal[] = $date->format($format);
		}
		$list_tanggal = implode(",",$tanggal);
		return $list_tanggal;
	}
	
	public function getDatesFromRange3($start, $end, $format = 'Y-m-d') {
		$array = array();
		$interval = new DateInterval('P1D');
		
		$realEnd = new DateTime($end);
		$realEnd->add($interval);
		
		$period = new DatePeriod(new DateTime($start), $interval, $realEnd);
		
		foreach($period as $date) {
			$array[] = $date->format($format);
		}
		return $array;
	}
	
	public function get_mak()
	{
		$tahun            = $this->input->post('tahun');
		$mak              = explode('.', $this->input->post('mak'));
		$kode_kegiatan    = $mak[0];
		$kode_output      = $mak[1];
		$kode_suboutput   = $mak[2];
		$kode_komponen    = $mak[3];
		$kode_subkomponen = $mak[4];
		
		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		$this->db->where("tahun", $tahun);
		$this->db->where("kode_kegiatan", $kode_kegiatan);
		$this->db->where("kode_output", $kode_output);
		$this->db->where("kode_suboutput", $kode_suboutput);
		$this->db->where("kode_komponen", $kode_komponen);
		$this->db->where("kode_subkomponen", $kode_subkomponen);
		$data = $this->db->get()->row();
		die(json_encode($data));
	}
	
	public function get_uraian_anggaran()
	{
		$tahun            = $this->input->post('tahun');
		$kode_sts_history = $this->input->post('kode_sts_history');
		$kode_kegiatan    = $this->input->post('kode_kegiatan');
		$kode_output      = $this->input->post('kode_output');
		$kode_suboutput   = $this->input->post('kode_suboutput');
		$kode_komponen    = $this->input->post('kode_komponen');
		$kode_subkomponen = $this->input->post('kode_subkomponen');
		$kode_akun        = $this->input->post('kode_akun');
		$kode_item        = $this->input->post('kode_item');
		$kategori         = $this->input->post('kategori');
		
		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		$this->db->where("tahun", $tahun);
		$this->db->where("kode_sts_history", $kode_sts_history);
		if ($kategori == 'kegiatan' || $kategori == 'output' || $kategori == 'suboutput' || $kategori == 'komponen' || $kategori == 'subkomponen' || $kategori == 'akun' || $kategori == 'item') {
			if ($kode_kegiatan != 'ALL') {
				$this->db->where("kode_kegiatan", $kode_kegiatan);
			}
		}
		if ($kategori == 'output' || $kategori == 'suboutput' || $kategori == 'komponen' || $kategori == 'subkomponen' || $kategori == 'akun' || $kategori == 'item') {
			if ($kode_output != 'ALL') {
				$this->db->where("kode_output", $kode_output);
			}
		}
		if ($kategori == 'suboutput' || $kategori == 'komponen' || $kategori == 'subkomponen' || $kategori == 'akun' || $kategori == 'item') {
			if ($kode_suboutput != 'ALL') {
				$this->db->where("kode_suboutput", $kode_suboutput);
			}
		}
		if ($kategori == 'komponen' || $kategori == 'subkomponen' || $kategori == 'akun' || $kategori == 'item') {
			if ($kode_komponen != 'ALL') {
				$this->db->where("kode_komponen", $kode_komponen);
			}
		}
		if ($kategori == 'subkomponen' || $kategori == 'akun' || $kategori == 'item') {
			if ($kode_subkomponen != 'ALL') {
				$this->db->where("kode_subkomponen", $kode_subkomponen);
			}
		}
		if ($kategori == 'akun' || $kategori == 'item') {
			if ($kode_akun != 'ALL') {
				$this->db->where("kode_akun", $kode_akun);
			}
		}
		if ($kategori == 'item') {
			if ($kode_item != 'ALL') {
				$this->db->where("kode_item", $kode_item);
			}
		}
		$this->db->order_by("kode_kegiatan");
		$this->db->order_by("kode_output");
		$this->db->order_by("kode_suboutput");
		$this->db->order_by("kode_komponen");
		$this->db->order_by("kode_subkomponen");
		$this->db->order_by("kode_akun");
		$this->db->order_by("kode_item");
		if ($kategori == 'kegiatan') {
			$this->db->group_by("kode_kegiatan");
			$this->db->group_by("kode_output");
		} else if ($kategori == 'output') {
			$this->db->group_by("kode_kegiatan");
			$this->db->group_by("kode_output");
			$this->db->group_by("kode_suboutput");
		} else if ($kategori == 'suboutput') {
			$this->db->group_by("kode_kegiatan");
			$this->db->group_by("kode_output");
			$this->db->group_by("kode_suboutput");
			$this->db->group_by("kode_komponen");
		} else if ($kategori == 'komponen') {
			$this->db->group_by("kode_kegiatan");
			$this->db->group_by("kode_output");
			$this->db->group_by("kode_suboutput");
			$this->db->group_by("kode_komponen");
			$this->db->group_by("kode_subkomponen");
		} else if ($kategori == 'subkomponen') {
			$this->db->group_by("kode_kegiatan");
			$this->db->group_by("kode_output");
			$this->db->group_by("kode_suboutput");
			$this->db->group_by("kode_komponen");
			$this->db->group_by("kode_subkomponen");
			$this->db->group_by("kode_akun");
		} else if ($kategori == 'akun') {
			$this->db->group_by("kode_kegiatan");
			$this->db->group_by("kode_output");
			$this->db->group_by("kode_suboutput");
			$this->db->group_by("kode_komponen");
			$this->db->group_by("kode_subkomponen");
			$this->db->group_by("kode_akun");
			$this->db->group_by("kode_item");
		}
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	
	public function pengajuan_cetak_all_excel($internal_id, $spj_id)
	{
		$this->auth->restrict('Espj.Espj.Index');
		$result = $this->spj_model->get_penugasan_perjadin_pegawai2($internal_id, $spj_id);

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Membuat objek PHPExcel
		$objPHPExcel = new PHPExcel();

		// Style
		$thick = array ();
		$thick['borders']=array();
		$thick['borders']['allborders']=array();
		$thick['borders']['allborders']['style']=PHPExcel_Style_Border::BORDER_THIN;

		// Membuat sheet pertama
		$sheet1 = $objPHPExcel->getActiveSheet();
		$sheet1->setTitle('Rekap Perjadin');

		$sheet1->setCellValue('A1','NO');
		$sheet1->setCellValue('A3','1');
		$sheet1->mergeCells('A1:A2');
		$sheet1->getColumnDimension('A')->setWidth(5);

		$sheet1->setCellValue('B1','Surat Tugas Perjalanan Dinas');
		$sheet1->setCellValue('B2','Nomor Surat Tugas');
		$sheet1->setCellValue('B3','2');
		$sheet1->mergeCells('B1:C1');
		$sheet1->getColumnDimension('B')->setWidth(25);

		$sheet1->setCellValue('C2','Tanggal Surat Tugas');
		$sheet1->setCellValue('C3','3');
		$sheet1->getColumnDimension('C')->setWidth(25);

		$sheet1->setCellValue('D1','Judul Kegiatan');
		$sheet1->setCellValue('D3','4');
		$sheet1->mergeCells('D1:D2');
		$sheet1->getColumnDimension('D')->setWidth(80);

		$sheet1->setCellValue('E1',"Satuan Kerja\nPemilik Kegiatan\n(Eselon II)");
		$sheet1->setCellValue('E3','5');
		$sheet1->mergeCells('E1:E2');
		$sheet1->getColumnDimension('E')->setWidth(40);

		$sheet1->setCellValue('F1',"Waktu\n(Mulai-Akhir)");
		$sheet1->setCellValue('F3','6');
		$sheet1->mergeCells('F1:F2');
		$sheet1->getColumnDimension('F')->setWidth(30);

		$sheet1->setCellValue('G1','Jumlah Peserta');
		$sheet1->setCellValue('G3','7');
		$sheet1->mergeCells('G1:G2');
		$sheet1->getColumnDimension('G')->setWidth(15);

		$sheet1->setCellValue('H1','Pelaksana');
		$sheet1->setCellValue('H3','8');
		$sheet1->mergeCells('H1:H2');
		$sheet1->getColumnDimension('H')->setWidth(50);

		$sheet1->setCellValue('I1','Lokasi/Tujuan');
		$sheet1->setCellValue('I3','9');
		$sheet1->mergeCells('I1:I2');
		$sheet1->getColumnDimension('I')->setWidth(30);

		$sheet1->setCellValue('J1','Komponen Biaya');
		$sheet1->mergeCells('J1:M1');
		$sheet1->setCellValue('J2','Biaya Transportasi');
		$sheet1->setCellValue('J3','10');
		$sheet1->getColumnDimension('J')->setWidth(20);
		$sheet1->setCellValue('K2','Uang Harian');
		$sheet1->setCellValue('K3','11');
		$sheet1->getColumnDimension('K')->setWidth(20);
		$sheet1->setCellValue('L2','Biaya Penginapan');
		$sheet1->setCellValue('L3','12');
		$sheet1->getColumnDimension('L')->setWidth(20);
		$sheet1->setCellValue('M2','Uang Representasi');
		$sheet1->setCellValue('M3','13');
		$sheet1->getColumnDimension('M')->setWidth(20);

		$sheet1->setCellValue('N1','Total Biaya');
		$sheet1->setCellValue('N3','14');
		$sheet1->mergeCells('N1:N2');
		$sheet1->getColumnDimension('N')->setWidth(20);

		$sheet1->getStyle('A1:N3')->getFont()->setBold(true);
		$sheet1->getStyle('A1:N3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet1->getStyle('A1:N3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$sheet1->getRowDimension('2')->setRowHeight(50);
		$sheet1->getStyle('A1:N9999')->getAlignment()->setWrapText(true);

		$sheet1->getStyle('A4:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet1->getStyle('G4:G9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet1->getStyle('A4:N9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$no            = 1;
		$ttransportasi = 0;
		$tuangharian   = 0;
		$tpenginapan   = 0;
		$trepresentasi = 0;
		$tuangmuka     = 0;
		$ttotal        = 0;
		$j 			   = 3;
		foreach ($result as $key => $row) 
		{
			$j = $j + 1;
			$biaya_transportasi = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, 'ALL', '1');
			$uang_harian        = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, 'ALL', '2');
			$biaya_penginapan   = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, 'ALL', '3');
			$uang_representasi  = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, 'ALL', '4');
			// $uang_muka       = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, 'ALL', '5');
			$lokasi    			= $this->spj_model->get_lokasi($row->id);
			$detail_pelaksana   = $this->spj_model->get_detail_pelaksana($row->spj_id, 'ALL');

			if ($row->sub_tipe_id == 71) {
				$peserta[$j]   = '-';
			} else {
				if ($row->sub_tipe_id == 50) {
					if (COUNT($detail_pelaksana) > 5) {
						$peserta[$j]   = '-';
					} else {
						$nopeserta[$j] = 1;
						$peserta[$j]   = '';
						foreach ($detail_pelaksana as $row_pelaksana) {
							$peserta[$j] .= $nopeserta[$j]++.'. '.$row_pelaksana->nama."\n";
						}
					}
				} else {
					$nopeserta[$j] = 1;
					$peserta[$j]   = '';
					foreach ($detail_pelaksana as $row_pelaksana) {
						$peserta[$j] .= $nopeserta[$j]++.'. '.$row_pelaksana->nama."\n";
					}
				}
			}

			$biaya_total        = (($biaya_transportasi->jumlah + $uang_harian->jumlah + $biaya_penginapan->jumlah + $uang_representasi->jumlah) - $uang_muka->jumlah) * 1;

			if ($biaya_total > 0)
			{
				$ttransportasi += $biaya_transportasi->jumlah;
				$tuangharian   += $uang_harian->jumlah;
				$tpenginapan   += $biaya_penginapan->jumlah;
				$trepresentasi += $uang_representasi->jumlah;
				$tuangmuka     += $uang_muka->jumlah;
				$ttotal        += $biaya_total;

				if ($row->start_date == $row->end_date) { $tanggal_pelaksanaan = tanggal2($row->start_date); } else { $tanggal_pelaksanaan = tanggal2($row->start_date).' - '.tanggal2($row->end_date); }

				if ($lokasi)
				{
					foreach ($lokasi as $row_lokasi)
					{
						if ($row->jenis_perjadin == 1)
						{
							$lokasi_imp[$key][] = $row_lokasi->negara_nama;
						}
						else
						{
							if ($row_lokasi->kota_nama != '') {
								$lokasi_kota = ' - '.$row_lokasi->kota_nama;
							}
							$lokasi_imp[$key][] = $row_lokasi->provinsi_nama.''.$lokasi_kota;
						}
					}
					$lokasi_value[$key] = implode(", ",$lokasi_imp[$key]);
				}
				else
				{
					$lokasi_value[$key] = '-';
				}

				if ($row->status_spj == '0') {
					$status_spj    = 'Belum Diajukan';
				} else if ($row->status_spj == '1') {
					$status_spj    = 'Menunggu Persetujuan PPK';
				} else if ($row->status_spj == '2') {
					$status_spj    = 'Diterima PPK';
				} else if ($row->status_spj == '3') {
					$status_spj    = 'Menunggu Persetujuan Bendahara';
				} else if ($row->status_spj == '4') {
					$status_spj    = 'Dikembalikan PPK';
				} else if ($row->status_spj == '5') {
					$status_spj    = 'Proses Pembayaran';
				} else if ($row->status_spj == '6') {
					$status_spj    = 'Telah Dibayar';
				} else if ($row->status_spj == '7') {
					$status_spj    = 'Dikembalikan Bendahara';
				} else {
					$status_spj    = '-';
				}

				if ($row->judul != '') {
					$judul_spj = $row->judul;
				} else {
					$judul_spj = $row->tugas;
				}

				$sheet1->setCellValue('A'.$j, $no++);
				$sheet1->setCellValue('B'.$j, $row->nomor_st);
				$sheet1->setCellValue('C'.$j, tanggal2($row->tanggal_st));
				$sheet1->setCellValue('D'.$j, $judul_spj);
				$sheet1->setCellValue('E'.$j, $row->pelaksana);
				$sheet1->setCellValue('F'.$j, $tanggal_pelaksanaan);
				$sheet1->setCellValue('G'.$j, COUNT($detail_pelaksana));
				$sheet1->setCellValue('H'.$j, $peserta[$j]);
				$sheet1->setCellValue('I'.$j, $lokasi_value[$key]);
				$sheet1->setCellValue('J'.$j, $biaya_transportasi->jumlah * 1);
				$sheet1->setCellValue('K'.$j, $uang_harian->jumlah * 1);
				$sheet1->setCellValue('L'.$j, $biaya_penginapan->jumlah * 1);
				$sheet1->setCellValue('M'.$j, $uang_representasi->jumlah * 1);
				$sheet1->setCellValue('N'.$j, $biaya_total * 1);

				$j = $j;
			}
		}	

		$gt = $j + 1;

		$sheet1->getStyle('A'.$gt.':N'.$gt)->getFont()->setBold(true);
		$sheet1->setCellValue('A'.$gt,'Grand Total');
		$sheet1->mergeCells('A'.$gt.':I'.$gt);
		$sheet1->setCellValue('J'.$gt, $ttransportasi * 1);
		$sheet1->setCellValue('K'.$gt, $tuangharian * 1);
		$sheet1->setCellValue('L'.$gt, $tpenginapan * 1);
		$sheet1->setCellValue('M'.$gt, $trepresentasi * 1);
		$sheet1->setCellValue('N'.$gt, $ttotal * 1);

		$sheet1->getStyle('A1:N'.$gt)->applyFromArray($thick);

		// Membuat sheet kedua
		$sheet2 = $objPHPExcel->createSheet();
		$sheet2->setTitle('Rekap Perjadin Rinci');

		$sheet2->setCellValue('A1','NO');
		$sheet2->setCellValue('A3','1');
		$sheet2->mergeCells('A1:A2');
		$sheet2->getColumnDimension('A')->setWidth(5);

		$sheet2->setCellValue('B1','Surat Tugas Perjalanan Dinas');
		$sheet2->setCellValue('B2','Nomor Surat Tugas');
		$sheet2->setCellValue('B3','2');
		$sheet2->mergeCells('B1:C1');
		$sheet2->getColumnDimension('B')->setWidth(25);

		$sheet2->setCellValue('C2','Tanggal Surat Tugas');
		$sheet2->setCellValue('C3','3');
		$sheet2->getColumnDimension('C')->setWidth(25);

		$sheet2->setCellValue('D1','Judul Kegiatan');
		$sheet2->setCellValue('D3','4');
		$sheet2->mergeCells('D1:D2');
		$sheet2->getColumnDimension('D')->setWidth(80);

		$sheet2->setCellValue('E1',"Satuan Kerja\nPemilik Kegiatan\n(Eselon II)");
		$sheet2->setCellValue('E3','5');
		$sheet2->mergeCells('E1:E2');
		$sheet2->getColumnDimension('E')->setWidth(40);

		$sheet2->setCellValue('F1',"Waktu\n(Mulai-Akhir)");
		$sheet2->setCellValue('F3','6');
		$sheet2->mergeCells('F1:F2');
		$sheet2->getColumnDimension('F')->setWidth(35);

		$sheet2->setCellValue('G1','Jumlah Peserta');
		$sheet2->setCellValue('G3','7');
		$sheet2->mergeCells('G1:G2');
		$sheet2->getColumnDimension('G')->setWidth(15);

		$sheet2->setCellValue('H1','Pelaksana');
		$sheet2->setCellValue('H3','8');
		$sheet2->mergeCells('H1:H2');
		$sheet2->getColumnDimension('H')->setWidth(50);

		$sheet2->setCellValue('I1','Lokasi/Tujuan');
		$sheet2->setCellValue('I3','9');
		$sheet2->mergeCells('I1:I2');
		$sheet2->getColumnDimension('I')->setWidth(30);

		$sheet2->setCellValue('J1','Komponen Biaya');
		$sheet2->mergeCells('J1:M1');
		$sheet2->setCellValue('J2','Biaya Transportasi');
		$sheet2->setCellValue('J3','10');
		$sheet2->getColumnDimension('J')->setWidth(20);
		$sheet2->setCellValue('K2','Uang Harian');
		$sheet2->setCellValue('K3','11');
		$sheet2->getColumnDimension('K')->setWidth(20);
		$sheet2->setCellValue('L2','Biaya Penginapan');
		$sheet2->setCellValue('L3','12');
		$sheet2->getColumnDimension('L')->setWidth(20);
		$sheet2->setCellValue('M2','Uang Representasi');
		$sheet2->setCellValue('M3','13');
		$sheet2->getColumnDimension('M')->setWidth(20);

		$sheet2->setCellValue('N1','Total Biaya');
		$sheet2->setCellValue('N3','14');
		$sheet2->mergeCells('N1:N2');
		$sheet2->getColumnDimension('N')->setWidth(20);

		$sheet2->getStyle('A1:N3')->getFont()->setBold(true);
		$sheet2->getStyle('A1:N3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet2->getStyle('A1:N3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$sheet2->getRowDimension('2')->setRowHeight(50);
		$sheet2->getStyle('A1:N9999')->getAlignment()->setWrapText(true);

		$sheet2->getStyle('A4:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet2->getStyle('G4:G9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet2->getStyle('A4:N9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$no 		   = 1;
		$ttransportasi = 0;
		$tuangharian   = 0;
		$tpenginapan   = 0;
		$trepresentasi = 0;
		$tuangmuka     = 0;
		$ttotal        = 0;
		$j2 		   = 3;
		foreach ($result as $key => $row) 
		{
			if ($row->start_date == $row->end_date) { $tanggal_pelaksanaan = tanggal2($row->start_date); } else { $tanggal_pelaksanaan = tanggal2($row->start_date).' - '.tanggal2($row->end_date); }

			if ($row->status_spj == '0') {
				$status_spj    = 'Belum Diajukan';
			} else if ($row->status_spj == '1') {
				$status_spj    = 'Menunggu Persetujuan PPK';
			} else if ($row->status_spj == '2') {
				$status_spj    = 'Diterima PPK';
			} else if ($row->status_spj == '3') {
				$status_spj    = 'Menunggu Persetujuan Bendahara';
			} else if ($row->status_spj == '4') {
				$status_spj    = 'Dikembalikan PPK';
			} else if ($row->status_spj == '5') {
				$status_spj    = 'Proses Pembayaran';
			} else if ($row->status_spj == '6') {
				$status_spj    = 'Telah Dibayar';
			} else if ($row->status_spj == '7') {
				$status_spj    = 'Dikembalikan Bendahara';
			} else {
				$status_spj    = '-';
			}

			if ($row->judul != '') {
				$judul_spj = $row->judul;
			} else {
				$judul_spj = $row->tugas;
			}

			$detail_pelaksana = $this->spj_model->get_detail_pelaksana($row->spj_id, 'ALL');
			foreach ($detail_pelaksana as $row_pelaksana) {
				$biaya_transportasi = $this->spj_model->sum_biaya_spj($row->spj_id, $row_pelaksana->id, 1);
				$uang_harian        = $this->spj_model->sum_biaya_spj($row->spj_id, $row_pelaksana->id, 2);
				$biaya_penginapan   = $this->spj_model->sum_biaya_spj($row->spj_id, $row_pelaksana->id, 3);
				$uang_representasi  = $this->spj_model->sum_biaya_spj($row->spj_id, $row_pelaksana->id, 4);
				$uang_muka          = $this->spj_model->sum_biaya_spj($row->spj_id, $row_pelaksana->id, 5);
				$biaya_total     	= $biaya_transportasi->sub_total + $uang_harian->sub_total + $biaya_penginapan->sub_total + $uang_representasi->sub_total;

				$ttransportasi += $biaya_transportasi->sub_total;
				$tuangharian   += $uang_harian->sub_total;
				$tpenginapan   += $biaya_penginapan->sub_total;
				$trepresentasi += $uang_representasi->sub_total;
				$tuangmuka     += $uang_muka->sub_total;
				$ttotal        += $biaya_total;

				if ($row->jenis_perjadin == 1) {
					$lokasi_peserta = $row_pelaksana->negara_nama;
				} else {
					if ($row_pelaksana->kabkota != '') {
						$kabkota_peserta = ", ".$row_pelaksana->kabkota;
					}
					$lokasi_peserta = $row_pelaksana->provinsi.''.$kabkota_peserta;
				}

				$j2 = $j2 + 1;
				$sheet2->setCellValue('A'.$j2, $no++);
				$sheet2->setCellValue('B'.$j2, $row->nomor_st);
				$sheet2->setCellValue('C'.$j2, tanggal2($row->tanggal_st));
				$sheet2->setCellValue('D'.$j2, $judul_spj);
				$sheet2->setCellValue('E'.$j2, $row->pelaksana);
				$sheet2->setCellValue('F'.$j2, $tanggal_pelaksanaan);
				$sheet2->setCellValue('G'.$j2, COUNT($detail_pelaksana));
				$sheet2->setCellValue('H'.$j2, $row_pelaksana->nama);
				$sheet2->setCellValue('I'.$j2, $lokasi_peserta);
				$sheet2->setCellValue('J'.$j2, $biaya_transportasi->sub_total * 1);
				$sheet2->setCellValue('K'.$j2, $uang_harian->sub_total * 1);
				$sheet2->setCellValue('L'.$j2, $biaya_penginapan->sub_total * 1);
				$sheet2->setCellValue('M'.$j2, $uang_representasi->sub_total * 1);
				$sheet2->setCellValue('N'.$j2, $biaya_total * 1);
			}
		}	

		$gt2 = $j2 + 1;

		$sheet2->getStyle('A'.$gt2.':N'.$gt2)->getFont()->setBold(true);
		$sheet2->setCellValue('A'.$gt2,'Grand Total');
		$sheet2->mergeCells('A'.$gt2.':I'.$gt2);
		$sheet2->setCellValue('J'.$gt2, $ttransportasi * 1);
		$sheet2->setCellValue('K'.$gt2, $tuangharian * 1);
		$sheet2->setCellValue('L'.$gt2, $tpenginapan * 1);
		$sheet2->setCellValue('M'.$gt2, $trepresentasi * 1);
		$sheet2->setCellValue('N'.$gt2, $ttotal * 1);

		$sheet2->getStyle('A1:N'.$gt2)->applyFromArray($thick);

		// Menyimpan ke file Excel
		$nama_file = time().'_REKAP_PERJADIN_PEGAWAI.xls';
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		$pdfFilePath = FCPATH.'/uploads/lampiran/espj/'.$nama_file;
		$objWriter->save($pdfFilePath);
		
		$return['nama_file'] = $nama_file;
		$return['path_file'] = $pdfFilePath;

    	return $return;
	}

	public function pengajuan_cetak_all_pdf($internal_id, $spj_id)
	{
		$this->auth->restrict('Espj.Espj.Index');

		$header = $this->spj_model->get_spj($spj_id, 1);
		$data['header'] = $header;
		
		$detail = $this->spj_model->get_detail_penugasan($internal_id);
		$data['detail'] = $detail;
		
		$detail_pelaksana = $this->spj_model->get_detail_pelaksana($spj_id, 'ALL');
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		$data_ppk = $this->spj_model->get_data_ppk($header->ppk_id);
		$data['data_ppk'] = $data_ppk;
		
		$data_bendahara = $this->spj_model->get_data_bendahara($header->bendahara_id);
		$data['data_bendahara'] = $data_bendahara;
		
		if ($header->status == 3 || $header->status == 5 || $header->status == 6) {
			$data['signature_ppk'] = $data_ppk->signature;
		} else {
			$data['signature_ppk'] = null;
		}
		
		if ($header->status == 5 || $header->status == 6) {
			$data['signature_bendahara'] = $data_bendahara->signature;
		} else {
			$data['signature_bendahara'] = null;
		}

		$options = new Options();
    	$options->set('isHtml5ParserEnabled', true);
   		$dompdf = new Dompdf($options);

		$nama_file             = time().'_SPJ_PERJADIN';
		$data['internal_id']   = $internal_id;
		$data['spj_id']        = $spj_id;
		$data['toolbar_title'] = 'Pengajuan SPJ ALL PDF';
		$html = $this->load->view('transaksi/pengajuan_pdf_all', $data, true);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
    	$dompdf->render();

		$pdfFilePath = FCPATH.'/uploads/lampiran/espj/'.$nama_file.'.pdf';
    	file_put_contents($pdfFilePath, $dompdf->output());
		
		$return['nama_file'] = $nama_file.'.pdf';
		$return['path_file'] = $pdfFilePath;

    	return $return;
	}

	public function pengajuan_cetak_nominatif_pdf($internal_id, $spj_id)
	{
		$this->auth->restrict('Espj.Espj.Index');
		
		$header = $this->spj_model->get_spj($spj_id, 1);
		$data['header'] = $header;
		
		$detail = $this->spj_model->get_detail_penugasan($internal_id);
		$data['detail'] = $detail;
		
		$lokasi = $this->spj_model->get_lokasi_detail($internal_id);
		$data['lokasi'] = $lokasi;

		$detail_pelaksana = $this->spj_model->get_detail_pelaksana($spj_id, 'ALL');
		$data['detail_pelaksana'] = $detail_pelaksana;
	
		$data_ppk = $this->spj_model->get_data_ppk($header->ppk_id);
		$data['signature_ppk']     = $data_ppk->signature;
		
		$data_bendahara = $this->spj_model->get_data_bendahara($header->bendahara_id);
		$data['signature_bendahara'] = $data_bendahara->signature;
		
		$options = new Options();
    	$options->set('isHtml5ParserEnabled', true);
   		$dompdf = new Dompdf($options);

		$nama_file             = time().'_REKAP_NOMINATIF';
		$data['internal_id']   = $internal_id;
		$data['spj_id']        = $spj_id;
		$data['toolbar_title'] = 'Nominatif '.$detail->nomor_st.'';
		$html = $this->load->view('transaksi/pengajuan_pdf_nominatif', $data, true);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'landscape');
    	$dompdf->render();

		$pdfFilePath = FCPATH.'/uploads/lampiran/espj/'.$nama_file.'.pdf';
    	file_put_contents($pdfFilePath, $dompdf->output());
		
		$return['nama_file'] = $nama_file.'.pdf';
		$return['path_file'] = $pdfFilePath;

    	return $return;
	}

	public function pengajuan_cetak_visum_pdf($internal_id, $spj_id)
	{
		$this->auth->restrict('Espj.Espj.Index');
		
		$header = $this->spj_model->get_spj($spj_id, 1);
		$data['header'] = $header;
		
		$detail = $this->spj_model->get_detail_penugasan($internal_id);
		$data['detail'] = $detail;
		
		$lokasi = $this->spj_model->get_lokasi_detail($internal_id);
		$data['lokasi'] = $lokasi;
		
		$detail_pelaksana = $this->spj_model->get_detail_pelaksana($spj_id, 'ALL');
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		$data_ppk = $this->spj_model->get_data_ppk($header->ppk_id);
		$data['signature_ppk']     = $data_ppk->signature;
		
		$data_bendahara = $this->spj_model->get_data_bendahara(213);
		$data['signature_bendahara'] = $data_bendahara->signature;
		
		$options = new Options();
    	$options->set('isHtml5ParserEnabled', true);
   		$dompdf = new Dompdf($options);

		$nama_file             = time().'_REKAP_VISUM_PEGAWAI';
		$data['internal_id']   = $internal_id;
		$data['spj_id']        = $spj_id;
		$data['toolbar_title'] = 'Lampiran Visum '.$detail->nomor_st;
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_pdf_visum', $data, true);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'landscape');
    	$dompdf->render();

		$pdfFilePath = FCPATH.'/uploads/lampiran/espj/'.$nama_file.'.pdf';
    	file_put_contents($pdfFilePath, $dompdf->output());
		
		$return['nama_file'] = $nama_file.'.pdf';
		$return['path_file'] = $pdfFilePath;

    	return $return;
	}

	public function pengajuan_nonperjadin_cetak_pdf($spj_non_id)
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		
		$header = $this->spj_non_model->get_non_spj($spj_non_id, 1);
		$data['header'] = $header;
		
		$detail = $this->spj_non_model->get_detail_non_spj($spj_non_id, 1, 0);
		$data['detail'] = $detail;
		
		$jumlah_biaya = $this->spj_non_model->sum_detail_non_spj($spj_non_id);
		$data['jumlah_biaya'] = $jumlah_biaya;
		
		if ($header->ttd_penerima == 1)
		{
			if ($header->ttd_penerima_img == null)
			{
				$signature_pelaksana = $header->ttd_img_penerima;
			}
			else
			{
				$signature_pelaksana = $header->ttd_penerima_img;
			}
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->ppk_id);
		$data_ppk = $this->db->get()->row();
		$data['ppk'] = $data_ppk;
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->bendahara_id);
		$data_bendahara = $this->db->get()->row();
		$data['bendahara'] = $data_bendahara;
		
		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}
		
		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}
		
		$options = new Options();
    	$options->set('isHtml5ParserEnabled', true);
   		$dompdf = new Dompdf($options);

		$nama_file             = 'Pengajuan SPJ Non Perjadin a.n '.$header->pegawai_nama.'';
		$data['toolbar_title'] = $nama_file;
		$data['spj_non_id']    = $spj_non_id;
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_nonperjadin_pdf', $data, true);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
    	$dompdf->render();

		$pdfFilePath = FCPATH.'/uploads/lampiran/espj/'.$nama_file.'.pdf';
    	file_put_contents($pdfFilePath, $dompdf->output());
		
		$return['nama_file'] = $nama_file.'.pdf';
		$return['path_file'] = $pdfFilePath;

    	return $return;
	}

	public function pengajuan_paket_meeting_cetak_pdf($spj_non_id)
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_nonperjadin');
		
		$header = $this->spj_non_model->get_non_spj($spj_non_id, 2);
		$data['header'] = $header;
		
		$detail = $this->spj_non_model->get_detail_non_spj($spj_non_id, 2, 'ALL');
		$data['detail'] = $detail;
		
		$jumlah_biaya = $this->spj_non_model->sum_detail_non_spj($spj_non_id);
		$data['jumlah_biaya'] = $jumlah_biaya;
		
		if ($header->ttd_penerima == 1)
		{
			if ($header->ttd_penerima_img == null)
			{
				$signature_pelaksana = $header->ttd_img_penerima;
			}
			else
			{
				$signature_pelaksana = $header->ttd_penerima_img;
			}
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;
		
		$data_ppk = $this->spj_model->get_data_pegawai($header->ppk_id);
		$data_bendahara = $this->spj_model->get_data_pegawai($header->bendahara_id);
		$data['data_ppk'] = $data_ppk;
		$data['data_bendahara'] = $data_bendahara;
		
		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}
		
		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}

		$options = new Options();
    	$options->set('isHtml5ParserEnabled', true);
   		$dompdf = new Dompdf($options);

		$nama_file             = 'Pengajuan SPJ Paket Meeting a.n '.$header->pegawai_nama.'';
		$data['toolbar_title'] = $nama_file;
		$data['spj_non_id']    = $spj_non_id;
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_paket_meeting_pdf', $data, true);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
    	$dompdf->render();

		$pdfFilePath = FCPATH.'/uploads/lampiran/espj/'.$nama_file.'.pdf';
    	file_put_contents($pdfFilePath, $dompdf->output());
		
		$return['nama_file'] = $nama_file.'.pdf';
		$return['path_file'] = $pdfFilePath;

    	return $return;
	}

	public function pengajuan_narsum_cetak_pdf($internal_id, $spj_id)
	{
		$this->auth->restrict('Espj.Espj.Index');
		
		$header = $this->spj_model->get_spj($spj_id, 2);
		$data['header'] = $header;
		
		$this->db->select("a.*, b.sppd_pengeluaran, b.sppd_verifikasi, c.pangkat, c.golongan, c.header as golongan_header", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_golongan_pangkat c","a.pangkat_golongan_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$detail_pelaksana = $this->db->get()->result();
		$data['detail_pelaksana'] = $detail_pelaksana;
		
		$detail = $this->spj_model->get_detail_penugasan($internal_id);
		$data['detail'] = $detail;
		
		$data_ppk 			    = $this->spj_model->get_data_pegawai($header->ppk_id);
		$data_bendahara 	    = $this->spj_model->get_data_pegawai($header->bendahara_id);
		$data['data_ppk'] 	    = $data_ppk;
		$data['data_bendahara'] = $data_bendahara;
		
		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}
		
		if ($detail_pelaksana->sppd_verifikasi == 1)
		{
			$data['signature_ppk_spd'] = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk_spd'] = null;
		}
		
		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}
		
		$options = new Options();
    	$options->set('isHtml5ParserEnabled', true);
   		$dompdf = new Dompdf($options);

		$nama_file             = explode('/', $detail->nomor_st)[0].'-SPD-IJ-KEMENTRANS-'.$detail->tahun;
		$data['toolbar_title'] = $nama_file;
		$data['internal_id']   = $internal_id;
		$data['spj_id']        = $spj_id;
		$this->load->library('pdf');
		$html = $this->load->view('transaksi/pengajuan_narsum_pdf_all', $data, true);
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
    	$dompdf->render();

		$pdfFilePath = FCPATH.'/uploads/lampiran/espj/'.$nama_file.'.pdf';
    	file_put_contents($pdfFilePath, $dompdf->output());
		
		$return['nama_file'] = $nama_file.'.pdf';
		$return['path_file'] = $pdfFilePath;

    	return $return;
	}

	public function pengajuan_sk()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_sk');
		$sk_master_id     = base64_decode($this->uri->segment(4));
		$spj_sk_id        = base64_decode($this->uri->segment(5));
		$spj_sk_detail_id = base64_decode($this->uri->segment(6));

		$master    = $this->spj_sk_master_model->get_header_detail($sk_master_id);
		$pelaksana = $this->spj_sk_master_model->get_pelaksana_list($sk_master_id);
		$header    = $this->spj_sk_model->get_header($spj_sk_id);
		$detail    = $this->spj_sk_model->get_detail($spj_sk_id);
		Template::set('master', $master);
		Template::set('pelaksana', $pelaksana);
		Template::set('header', $header);
		Template::set('detail', $detail);

		if ($header) {
			$tahun_anggaran = $header->tahun_anggaran;

			$list_jenis_belanja_sub[''] = 'Pilih Sub Jenis Belanja';
			$query_jenis_belanja_sub = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE deleted = 0 AND jenis_belanja_id = '$header->jenis_belanja_id' ORDER BY akun")->result();
			foreach ($query_jenis_belanja_sub as $row) { $list_jenis_belanja_sub[$row->id] = $row->akun.' - '.$row->nama; }
			Template::set('list_jenis_belanja_sub', $list_jenis_belanja_sub);
			
			$list_jenis_belanja_sub_detail[''] = 'Pilih Sub Detail Jenis Belanja';
			$query_jenis_belanja_sub_detail = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub_detail WHERE deleted = 0 AND jenis_belanja_sub_id = '$header->jenis_belanja_sub_id' ORDER BY nama DESC")->result();
			foreach ($query_jenis_belanja_sub_detail as $row) { $list_jenis_belanja_sub_detail[$row->id] = $row->nama; }
			Template::set('list_jenis_belanja_sub_detail', $list_jenis_belanja_sub_detail);
			
			$jenis_belanja_id            = $header->jenis_belanja_id;
			$jenis_belanja_sub_id        = $header->jenis_belanja_sub_id;
			$jenis_belanja_sub_detail_id = $header->jenis_belanja_sub_detail_id;
		} else {
			$tahun_anggaran = date('Y');

			$list_jenis_belanja_sub[''] = 'Pilih Sub Jenis Belanja';
			Template::set('list_jenis_belanja_sub', $list_jenis_belanja_sub);
			
			$list_jenis_belanja_sub_detail[''] = 'Pilih Sub Detail Jenis Belanja';
			Template::set('list_jenis_belanja_sub_detail', $list_jenis_belanja_sub_detail);
		}
		Template::set('tahun_anggaran', $tahun_anggaran);
		Template::set('jenis_belanja_id', $jenis_belanja_id);
		Template::set('jenis_belanja_sub_id', $jenis_belanja_sub_id);
		Template::set('jenis_belanja_sub_detail_id', $jenis_belanja_sub_detail_id);

		$listmaster = $this->spj_sk_master_model->get_header_list($tahun_anggaran);
		$list_sk[''] = 'Pilih Surat Keputusan';
		foreach ($listmaster as $row) { $list_sk[$row->id] = $row->nomor.' - '.$row->uraian; }
		Template::set('list_sk', $list_sk);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		foreach ($detail_pelaksana as $row) { $list_pelaksana[$row->id] = $row->eksternal_nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_jenis_belanja[''] = 'Pilih Jenis Belanja';
		$query_jenis_belanja = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja WHERE akun IN('51','52','53') AND deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_belanja as $row) { $list_jenis_belanja[$row->id] = $row->nama; }
		Template::set('list_jenis_belanja', $list_jenis_belanja);
		
		$list_ppk[''] = 'Pilih PPK';
		$query_ppk = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE id IN('23','21','63') ORDER BY nama")->result();
		foreach ($query_ppk as $row) { $list_ppk[$row->id] = $row->nama; }
		Template::set('list_ppk', $list_ppk);
		
		$list_tahun_anggaran = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun_anggaran', $list_tahun_anggaran);

		$list_bulan = array(
			'' => 'Pilih Bulan', 
			'01' => 'Januari', 
			'02' => 'Februari', 
			'03' => 'Maret', 
			'04' => 'April', 
			'05' => 'Mei', 
			'06' => 'Juni', 
			'07' => 'Juli', 
			'08' => 'Agustus', 
			'09' => 'September', 
			'10' => 'Oktober', 
			'11' => 'November', 
			'12' => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);
		
		if ($this->input->post('simpan')) {
			$spj_sk_id = $this->save_spj_sk();
			if ($spj_sk_id) {
				Template::set_message('Berhasil Menyimpan SPJ SK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			} else {
				Template::set_message('Gagal Menyimpan SPJ SK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
			}
		}
	
		Template::set('sk_master_id', $sk_master_id);
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('spj_sk_detail_id', $spj_sk_detail_id);
		Template::set('toolbar_title', 'Formulir Pengajuan SK');
		Template::render('wide_simwas');
	}

	public function pengajuan_sk_peserta()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan_sk');
		$sk_master_id 		 = $this->input->post('sk_master_id');
		$sk_master_detail_id = $this->input->post('sk_master_detail_id');
		$spj_sk_id 			 = $this->input->post('spj_sk_id');
		$spj_sk_detail_id    = $this->input->post('spj_sk_detail_id');
		
		$master    	   = $this->spj_sk_master_model->get_header_detail($sk_master_id);
		$master_detail = $this->spj_sk_master_detail_model->get_detail($sk_master_detail_id);
		$pelaksana     = $this->spj_sk_master_model->get_pelaksana_list($sk_master_id);
		$header        = $this->spj_sk_model->get_header($spj_sk_id);
		$detail        = $this->spj_sk_model->get_detail($spj_sk_detail_id);
		Template::set('master', $master);
		Template::set('master_detail', $master_detail);
		Template::set('pelaksana', $pelaksana);
		Template::set('header', $header);
		Template::set('detail', $detail);

		if ($header) {
			$tahun_anggaran = $header->tahun_anggaran;
		} else {
			$tahun_anggaran = date('Y');
		}
		Template::set('tahun_anggaran', $tahun_anggaran);

		// $list_pelaksana['ALL'] = 'Pilih Semua';
		if ($detail) {
			$periode_awal     = date('m', strtotime($detail->periode_awal));
			$periode_akhir    = date('m', strtotime($detail->periode_akhir));
			$detail_pelaksana = $this->spj_sk_detail_model->get_detail($spj_sk_id, $spj_sk_detail_id, 'ALL', 'ALL');
		} else {
			$periode_awal     = date('m', strtotime($header->periode_awal));
			$periode_akhir    = date('m', strtotime($header->periode_akhir));
			$detail_pelaksana = $this->spj_sk_detail_model->get_detail_waiting($sk_master_id, $spj_sk_id);
		}
		foreach ($detail_pelaksana as $row) { $list_pelaksana[$row->id] = $row->pegawai_nama.' - '.$row->sk_jabatan_nama; }
		Template::set('list_pelaksana', $list_pelaksana);
		Template::set('periode_awal', $periode_awal);
		Template::set('periode_akhir', $periode_akhir);

		$list_bulan = array(
			'' => 'Pilih Bulan', 
			'01' => 'Januari', 
			'02' => 'Februari', 
			'03' => 'Maret', 
			'04' => 'April', 
			'05' => 'Mei', 
			'06' => 'Juni', 
			'07' => 'Juli', 
			'08' => 'Agustus', 
			'09' => 'September', 
			'10' => 'Oktober', 
			'11' => 'November', 
			'12' => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);
		
		if ($this->input->post('simpan')) {
			$hasil = $this->save_spj_sk_peserta();
			if ($hasil) {
				$spj_sk_id = $this->input->post('spj_sk_id');
				Template::set_message('Berhasil Menyimpan SPJ SK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			} else {
				Template::set_message('Gagal Menyimpan SPJ SK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
			}
		}
	
		Template::set('sk_master_id', $sk_master_id);
		Template::set('sk_master_detail_id', $sk_master_detail_id);
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('spj_sk_detail_id', $spj_sk_detail_id);
		Template::set('toolbar_title', 'Formulir Pengajuan SK');
		Template::render();
	}

	public function pengajuan_sk_hapus()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_spj_sk");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_sk_id);
		$cek = $this->db->get()->row();
		if ($cek) {
			$data = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_sk_id);
			$this->db->update("z_spj_sk", $data);
			
			Template::set_message('Berhasil Menghapus Pengajuan SPJ SK', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
		} else {
			Template::set_message('Gagal Menghapus Pengajuan SPJ SK, dikarenakan data tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
		}
	}

	public function pengajuan_sk_peserta_hapus()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id  	  = base64_decode($this->uri->segment(4));
		$spj_sk_detail_id = base64_decode($this->uri->segment(5));
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_detail");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_sk_detail_id);
		$cek = $this->db->get()->row();
		if ($cek) {
			$data_pelaksana = array(
				'deleted'           => 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $spj_sk_detail_id);
			$this->db->update("z_spj_sk_detail", $data_pelaksana);
			
			Template::set_message('Berhasil Menghapus Pengajuan SPJ SK', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
		} else {
			Template::set_message('Gagal Menghapus Pengajuan SPJ SK, dikarenakan data tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
		}
	}

	public function pengajuan_sk_review()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$spj_sk_id = base64_decode($this->uri->segment(4));
		
		$header       = $this->spj_sk_model->get_header($spj_sk_id);
		$sk_master_id = $header->sk_master_id;
		$master       = $this->spj_sk_master_model->get_header_detail($sk_master_id);
		$pelaksana    = $this->spj_sk_master_model->get_pelaksana_list($sk_master_id);
		Template::set('header', $header);
		Template::set('master', $master);
		Template::set('pelaksana', $pelaksana);

		if (!$header) {
			Template::set_message('Gagal Mengambil Data SPJ SK, dikarenakan data tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan');
		}

		$detail_pelaksana         = $this->spj_sk_detail_model->get_detail($spj_sk_id, 'ALL', 'ALL', 'ALL');
		$detail_pelaksana_waiting = $this->spj_sk_detail_model->get_detail_waiting($sk_master_id, $spj_sk_id);
		$detail_pelaksana_ttd     = $this->spj_sk_detail_model->get_detail_ttd($spj_sk_id);
		Template::set('detail_pelaksana', $detail_pelaksana);
		Template::set('detail_pelaksana_waiting', $detail_pelaksana_waiting);
		Template::set('detail_pelaksana_ttd', $detail_pelaksana_ttd);
	
		$cek_user_verifikasi = $this->spj_sk_detail_model->get_detail($spj_sk_id, 'ALL', '0', 'ALL');
		Template::set('cek_user_verifikasi', $cek_user_verifikasi);
		
		$cek_user_bayar = $this->spj_sk_detail_model->get_detail($spj_sk_id, 'ALL', 'ALL', '0');
		Template::set('cek_user_bayar', $cek_user_bayar);
		
		$histori = $this->spj_sk_model->get_history($spj_sk_id);
		Template::set('histori', $histori);
		
		$detail_laporan = $this->spj_sk_model->get_lampiran($spj_sk_id, $sk_master_id, 'LAPORAN');
		Template::set('detail_laporan', $detail_laporan);
		
		$detail_pendukung = $this->spj_sk_model->get_lampiran($spj_sk_id, $sk_master_id, 'FILE PENDUKUNG');
		Template::set('detail_pendukung', $detail_pendukung);
		
		$lampiran_pembayaran = $this->spj_sk_model->get_lampiran($spj_sk_id, $sk_master_id, 'PEMBAYARAN SK');
		Template::set('lampiran_pembayaran', $lampiran_pembayaran);
		
		$lampiran_kuitansi = $this->spj_sk_model->get_lampiran($spj_sk_id, $sk_master_id, 'KUITANSI SK');
		Template::set('lampiran_kuitansi', $lampiran_kuitansi);

		$lampiran_pajak = $this->spj_sk_model->get_lampiran($spj_sk_id, $sk_master_id, 'BUKTI PAJAK');
		Template::set('lampiran_pajak', $lampiran_pajak);

		$lampiran_spby = $this->spby_model->get_list('SURAT KEPUTUSAN', $spj_sk_id);
		Template::set('lampiran_spby', $lampiran_spby);

		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15 || $this->auth->user_id() == 156) {
			$akses_ppk = true;
		} else {
			$akses_ppk = false;
		}
		Template::set('akses_ppk', $akses_ppk);

		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 15) {
			$akses_bendahara = true;
		} else {
			$akses_bendahara = false;
		}
		Template::set('akses_bendahara', $akses_bendahara);
		
		if ($detail_laporan) {
			$status_laporan       = '<i class="fa fa-check-circle"></i> Tersedia';
			$status_laporan_color = '#28a745';
		} else {
			$status_laporan       = '<i class="fa fa-warning"></i> Tidak Tersedia';
			$status_laporan_color = '#dc3545';
		}
		Template::set('status_laporan', $status_laporan);
		Template::set('status_laporan_color', $status_laporan_color);
		
		if ($header->status == 1) {
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		} else if ($header->status == 2) {
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14)
			{
				$readonly     = '';
				$disabled     = '';
			}
			else
			{
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		} else if ($header->status == 3) {
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		} else if ($header->status == 4) {
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
			$readonly     = '';
			$disabled     = '';
			$lock         = false;
		} else if ($header->status == 5) {
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
				$readonly     = '';
				$disabled     = '';
			} else {
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		} else if ($header->status == 6) {
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
			$readonly     = 'readonly';
			$disabled     = 'disabled';
			$lock         = false;
		} else if ($header->status == 7) {
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14) {
				$readonly     = '';
				$disabled     = '';
			} else {
				$readonly     = 'readonly';
				$disabled     = 'disabled';
			}
			$lock         = false;
		} else {
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
			$readonly     = '';
			$disabled     = '';
			$lock         = false;
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);
		Template::set('readonly', $readonly);
		Template::set('disabled', $disabled);
		Template::set('lock', $lock);
		
		$verifikasi_all     = COUNT($this->spj_sk_detail_model->get_detail($spj_sk_id, 'ALL', 'ALL', 'ALL'));
		$verifikasi_pending = COUNT($this->spj_sk_detail_model->get_detail($spj_sk_id, 'ALL', '0', 'ALL'));
		$verifikasi_done    = COUNT($this->spj_sk_detail_model->get_detail($spj_sk_id, 'ALL', '1', 'ALL'));
		Template::set('verifikasi_all', $verifikasi_all);
		Template::set('verifikasi_pending', $verifikasi_pending);
		Template::set('verifikasi_done', $verifikasi_done);
		
		if (($verifikasi_pending) > 0) {
			if (($verifikasi_all) == ($verifikasi_pending)) {
				$status_verifikasi = '<span class="fcred fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-warning"></i> Belum Verifikasi</span>';
			} else {
				$status_verifikasi = '<span class="fcorange fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-info-circle"></i> Sudah Verifikasi Sebagian</span>';
			}
		} else {
			$status_verifikasi = '<span class="fcgreen fw800" style="font-family: Source Sans Pro;text-align: -webkit-center;font-size: 20px;"><i class="fa fa-check-circle"></i> Sudah Verifikasi</span>';
		}
		Template::set('status_verifikasi', $status_verifikasi);

		if ($this->input->post('kirim'))
		{
			$spj_sk_id = $this->input->post('spj_sk_id');
			$status    = 1;
			$hasil     = $this->save_spj_sk_status($status);
			if ($hasil)
			{
				$this->save_spj_sk_log(base64_encode($spj_sk_id), base64_encode('Telah berhasil dikirim & diajukan kepada Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ SK Telah Berhasil diajukan & dikirim kepada PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message('SPJ SK Gagal Diajukan & dikirim kepada PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}

		if ($this->input->post('terima'))
		{
			$spj_sk_id = $this->input->post('spj_sk_id');
			$status    = 2;
			$hasil     = $this->save_spj_sk_status($status);
			if ($hasil)
			{
				$this->save_spj_sk_log(base64_encode($spj_sk_id), base64_encode('Telah diterima oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				$this->save_spj_sk_log(base64_encode($spj_sk_id), base64_encode('Sedang Proses Verifikasi oleh Pejabat Pembuat Komitmen'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ SK Telah Berhasil diterima', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message('SPJ SK Gagal diterima', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}
		
		if ($this->input->post('tolak'))
		{
			$spj_sk_id = $this->input->post('spj_sk_id');
			$catatan   = $this->input->post('catatan');
			$status    = 4;
			$hasil     = $this->save_spj_sk_status($status);
			if ($hasil)
			{
				$this->save_spj_sk_log(base64_encode($spj_sk_id), base64_encode('Telah ditolak dan dikembalikan oleh PPK'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ SK Telah Berhasil Ditolak dan Dikembalikan oleh PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message('SPJ SK Gagal Ditolak dan Dikembalikan oleh PPK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}

		if ($this->input->post('kirim_verifikasi'))
		{
			$spj_sk_id = $this->input->post('spj_sk_id');
			$status    = 3;
			$hasil     = $this->save_spj_sk_status($status);
			if ($hasil)
			{
				$this->save_spj_sk_log(base64_encode($spj_sk_id), base64_encode('Telah diverifikasi oleh PPK dan diajukan ke bendahara untuk proses pembayaran'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ SK Telah Berhasil diajukan ke bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message('SPJ SK Gagal Diajukan ke bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}

		if ($this->input->post('proses_pembayaran'))
		{
			$spj_sk_id = $this->input->post('spj_sk_id');
			$status    = 5;
			$hasil     = $this->save_spj_sk_status($status);
			if ($hasil)
			{
				$this->save_spj_sk_log(base64_encode($spj_sk_id), base64_encode('Telah diterima & dalam proses pembayaran oleh bendahara'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ SK Telah Berhasil diproses oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message('SPJ SK Gagal Diproses oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}

		if ($this->input->post('tolak_bendahara'))
		{
			$spj_sk_id = $this->input->post('spj_sk_id');
			$catatan   = $this->input->post('catatan');
			$status    = 7;
			$hasil     = $this->save_spj_sk_status($status);
			if ($hasil)
			{
				$this->save_spj_sk_log(base64_encode($spj_sk_id), base64_encode('Telah ditolak dan dikembalikan oleh Bendahara'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('SPJ SK Telah Berhasil Ditolak dan Dikembalikan oleh Bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message('SPJ SK Gagal Ditolak dan Dikembalikan oleh Bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}

		if ($this->input->post('simpan_pembayaran'))
		{
			$spj_sk_id = $this->input->post('spj_sk_id');
			$hasil     = $this->save_verifikasi_sk();
			if ($hasil)
			{
				Template::set_message('SPJ SK Telah Berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message('SPJ SK Gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}

		if ($this->input->post('pembayaran'))
		{
			$spj_sk_id  = $this->input->post('spj_sk_id');
			$status      = 6;
			$hasil       = $this->save_spj_sk_status($status);
			if ($hasil)
			{
				$this->save_verifikasi_sk();
				$this->save_spj_sk_log(base64_encode($spj_sk_id), base64_encode('Telah selesai dan di bayar oleh bendahara'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ SK Telah Berhasil diselesaikan oleh bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message('SPJ SK Gagal diselesaikan oleh bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}

		if ($this->input->post('buka_pembayaran'))
		{
			$spj_sk_id = $this->input->post('spj_sk_id');
			$status    = 5;
			$hasil     = $this->save_spj_sk_status($status);
			if ($hasil)
			{
				$this->save_spj_sk_log(base64_encode($spj_sk_id), base64_encode('Proses pembayaran telah dibuka kembali'), base64_encode($status), base64_encode(null));
				
				Template::set_message('SPJ SK Telah Berhasil Dibuka Kembali oleh Bendahara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
			else
			{
				Template::set_message('SPJ SK Gagal Dibuka Kembali oleh Bendahara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_sk_review/'.base64_encode($spj_sk_id));
			}
		}
		
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('sk_master_id', $sk_master_id);
		Template::set('toolbar_title', 'Ringkasan Pengajuan Pembayaran SK');
		Template::render('wide_simwas');
	}

	public function pengajuan_sk_detail()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$sk_master_id     = base64_decode($this->uri->segment(4));
		$spj_sk_id        = base64_decode($this->uri->segment(5));
		$spj_sk_detail_id = base64_decode($this->uri->segment(6));
		
		if ($this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 15) {
			$akses_ppk = true;
		} else {
			$akses_ppk = false;
		}
		Template::set('akses_ppk', $akses_ppk);
		
		if ($this->auth->role_id() == 15 || $this->auth->role_id() == 1) {
			$akses_bendahara = true;
		} else {
			$akses_bendahara = false;
		}
		Template::set('akses_bendahara', $akses_bendahara);
		
		$header       = $this->spj_sk_model->get_header($spj_sk_id);
		Template::set('header', $header);
		
		// Detail Pelaksana
		$detail_pelaksana = $this->spj_sk_detail_model->get_detail_row($spj_sk_detail_id);
		Template::set('detail_pelaksana', $detail_pelaksana);
		
		Template::set('sk_master_id', $sk_master_id);
		Template::set('spj_sk_id', $spj_sk_id);
		Template::set('spj_sk_detail_id', $spj_sk_detail_id);
		Template::set_view('transaksi/widget/pengajuan_sk_detail');
		Template::render();
	}

	public function save_spj_sk()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id 			             = $this->input->post('id');
		$tahun_anggaran 			 = $this->input->post('tahun_anggaran');
		$sk_master_id 				 = $this->input->post('sk_master_id');
		$jenis_belanja_id 			 = $this->input->post('jenis_belanja_id');
		$jenis_belanja_sub_id 		 = $this->input->post('jenis_belanja_sub_id');
		$jenis_belanja_sub_detail_id = $this->input->post('jenis_belanja_sub_detail_id');
		$ppk_id 					 = $this->input->post('ppk_id');
		$bendahara_id 			     = 213;
		$uraian 					 = $this->input->post('uraian');
		$periode_awal 				 = $this->input->post('periode_awal');
		$periode_akhir 				 = $this->input->post('periode_akhir');
		$jangka_waktu 				 = $this->input->post('jangka_waktu');
		$pegawai_id 				 = $this->input->post('pegawai_id');
		$sk_master_detail_id 		 = $this->input->post('sk_master_detail_id');
		$jumlah_peserta 			 = COUNT($sk_master_detail_id);

		$periode_awal  = date($tahun_anggaran.'-'.$periode_awal.'-01');
		$periode_akhir = date('Y-m-t', strtotime(date($tahun_anggaran.'-'.$periode_akhir.'-01')));

		$data = array(
			'sk_master_id' 		          => $sk_master_id,
			'tahun_anggaran' 	          => $tahun_anggaran,
			'periode_awal' 	      		  => $periode_awal,
			'periode_akhir' 	  		  => $periode_akhir,
			'jenis_belanja_id' 	          => $jenis_belanja_id,
			'jenis_belanja_sub_id'        => $jenis_belanja_sub_id,
			'jenis_belanja_sub_detail_id' => $jenis_belanja_sub_detail_id,
			'uraian'  	  		          => $uraian,
			'ppk_id'   			          => $ppk_id,
			'bendahara_id'   	          => $bendahara_id,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$this->db->update("z_spj_sk", $data);
			$spj_sk_id = $id;
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$spj_sk_id = $this->spj_sk_model->insert($data);
			if ($spj_sk_id) {
				if ($pegawai_id != 'ALL') {
					# code...
				} else {
					if ($jumlah_peserta > 0) {
						for ($i=0; $i < $jumlah_peserta; $i++) { 
							$master_detail = $this->spj_sk_master_detail_model->get_detail($sk_master_detail_id[$i]);
							if ($master_detail) {
								$tarif_pph21  = $master_detail->tarif_pph21 * 1;
								$tarif_honor  = $master_detail->tarif_honor * 1;
								$total_kotor  = $jangka_waktu * $tarif_honor;
								$total_pph21  = ($tarif_pph21 / 100) * $total_kotor;
								$total_bersih = $total_kotor - $total_pph21;

								$data_detail = array(
									'spj_sk_id' 		  => $spj_sk_id,
									'sk_master_id' 		  => $sk_master_id,
									'sk_master_detail_id' => $sk_master_detail_id[$i],
									'spj_sk_id' 		  => $spj_sk_id,
									'periode_awal' 	      => $periode_awal,
									'periode_akhir' 	  => $periode_akhir,
									'jangka_waktu' 	      => $jangka_waktu,
									'tarif_pph21'         => $tarif_pph21,
									'tarif_honor'         => $tarif_honor,
									'total_kotor'         => $total_kotor,
									'total_pph21'         => $total_pph21,
									'total_bersih'        => $total_bersih,
									'created_by'          => $this->auth->user_id(),
									'created_username'    => $this->auth->user_name(),
									'created_on'          => date('Y-m-d H:i:s', time()),
								);
								$this->spj_sk_detail_model->insert($data_detail);
							}
						}
					}
				}

				$this->save_spj_sk_log(base64_encode($spj_sk_id), base64_encode('Draft telah berhasil dibuat'), base64_encode(0), base64_encode(null));
			}
		}

		return $spj_sk_id;
	}

	public function save_spj_sk_peserta()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tahun_anggaran 	 = $this->input->post('tahun_anggaran');
		$sk_master_id 		 = $this->input->post('sk_master_id');
		$sk_master_detail_id = $this->input->post('sk_master_detail_id');
		$spj_sk_id 		 	 = $this->input->post('spj_sk_id');
		$spj_sk_detail_id 	 = $this->input->post('spj_sk_detail_id');
		$periode_awal 		 = $this->input->post('periode_awal');
		$periode_akhir 		 = $this->input->post('periode_akhir');
		$jangka_waktu 		 = $this->input->post('jangka_waktu');
		$tarif_pph21 		 = $this->input->post('tarif_pph21');
		
		$periode_awal  = date($tahun_anggaran.'-'.$periode_awal.'-01');
		$periode_akhir = date('Y-m-t', strtotime(date($tahun_anggaran.'-'.$periode_akhir.'-01')));
		$master_detail = $this->spj_sk_master_detail_model->get_detail($sk_master_detail_id);
		if ($master_detail) {
			if ($tarif_pph21 == '') {
				$tarif_pph21 = $master_detail->tarif_pph21 * 1;
			} else {
				$tarif_pph21 = $tarif_pph21 * 1;
			}	
			$tarif_honor  = $master_detail->tarif_honor * 1;
			$total_kotor  = $jangka_waktu * $tarif_honor;
			if ($tarif_pph21 == 0) {
				$total_pph21  = 0;
				$total_bersih = $total_kotor;
			} else {
				$total_pph21  = ($tarif_pph21 / 100) * $total_kotor;
				$total_bersih = $total_kotor - $total_pph21;
			}
		}
		$data_detail = array(
			'spj_sk_id' 		  => $spj_sk_id,
			'sk_master_id' 		  => $sk_master_id,
			'sk_master_detail_id' => $sk_master_detail_id,
			'spj_sk_id' 		  => $spj_sk_id,
			'periode_awal' 	      => $periode_awal,
			'periode_akhir' 	  => $periode_akhir,
			'jangka_waktu' 	      => $jangka_waktu,
			'tarif_pph21'         => $tarif_pph21,
			'tarif_honor'         => $tarif_honor,
			'total_kotor'         => $total_kotor,
			'total_pph21'         => $total_pph21,
			'total_bersih'        => $total_bersih,
		);

		if ($spj_sk_detail_id == '' || $spj_sk_detail_id == '0') {
			$data_detail['modified_by']       = $this->auth->user_id();
			$data_detail['modified_username'] = $this->auth->user_name();
			$data_detail['modified_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->spj_sk_detail_model->insert($data_detail);
		} else {
			$data_detail['modified_by']       = $this->auth->user_id();
			$data_detail['modified_username'] = $this->auth->user_name();
			$data_detail['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $spj_sk_detail_id);
			$hasil = $this->db->update("z_spj_sk_detail", $data_detail);
		}

		return $hasil;
	}

	public function get_master_sk()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tahun = $this->input->post('tahun');
		$data = $this->spj_sk_master_model->get_header_list($tahun);
		die(json_encode($data));
	}

	public function get_master_sk_detail()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$sk_master_id = $this->input->post('sk_master_id');
		$data = $this->spj_sk_master_model->get_header_detail($sk_master_id);
		$detail = $this->spj_sk_master_model->get_pelaksana_sk($sk_master_id);
		$result['data']   = $data;
		$result['detail'] = $detail;
		die(json_encode($result));
	}

	public function list_spby()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$kategori = base64_decode($this->uri->segment(4));
		$kode     = base64_decode($this->uri->segment(5));

		$result   = $this->spby_model->get_list($kategori, $kode);
		Template::set('result', $result);

		Template::set('kategori', $kategori);
		Template::set('kode', $kode);
		Template::set_view('transaksi/widget/list_spby');
		Template::render();
	}

	public function list_spm()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$kategori = base64_decode($this->uri->segment(4));
		$kode     = base64_decode($this->uri->segment(5));

		$result   = $this->spm_model->get_list($kategori, $kode);
		Template::set('result', $result);

		Template::set('kategori', $kategori);
		Template::set('kode', $kode);
		Template::set_view('transaksi/widget/list_spm');
		Template::render();
	}

	public function list_sp2d()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$kategori = base64_decode($this->uri->segment(4));
		$kode     = base64_decode($this->uri->segment(5));

		$result   = $this->sp2d_model->get_list($kategori, $kode);
		Template::set('result', $result);

		Template::set('kategori', $kategori);
		Template::set('kode', $kode);
		Template::set_view('transaksi/widget/list_sp2d');
		Template::render();
	}

	public function list_spp()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$kategori = base64_decode($this->uri->segment(4));
		$kode     = base64_decode($this->uri->segment(5));

		$result   = $this->spp_model->get_list($kategori, $kode);
		Template::set('result', $result);

		Template::set('kategori', $kategori);
		Template::set('kode', $kode);
		Template::set_view('transaksi/widget/list_spp');
		Template::render();
	}

	public function list_honor_narsum()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));

		$header = $this->spj_model->cek_honor_narsum($internal_id);
		Template::set('header', $header);

		$detail_pelaksana = $this->spj_model->get_detail_pelaksana_narsum($header->id);
		Template::set('detail_pelaksana', $detail_pelaksana);

		$detail_penugasan = $this->spj_model->get_detail_penugasan($internal_id);
		Template::set('detail_penugasan', $detail_penugasan);

		if ($header->status == 1) {
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
		} else if ($header->status == 2) {
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
		} else if ($header->status == 3) {
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
		} else if ($header->status == 4) {
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
		} else if ($header->status == 5) {
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
		} else if ($header->status == 6) {
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
		} else if ($header->status == 7) {
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
		} else {
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);

		Template::set('internal_id', $internal_id);
		Template::set_view('transaksi/widget/list_honor_narsum');
		Template::render();
	}

	public function list_paket_meeting()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));

		$kategori = 2;
		Template::set('kategori', $kategori);

		$cek    = $this->spj_model->cek_paket_meeting($internal_id);
		$header = $this->spj_non_model->get_non_spj($cek->id, 'ALL');
		Template::set('header', $header);

		$detail_rinci = $this->spj_non_model->get_detail_non_spj($header->id, $header->kategori, 0);
		Template::set('detail_rinci', $detail_rinci);

		$detail_bukti = $this->spj_non_model->get_bukti_non_spj($header->id, 'BUKTI NON SPJ');
		Template::set('detail_bukti', $detail_bukti);

		$detail_penugasan = $this->spj_model->get_detail_penugasan($internal_id);
		Template::set('detail_penugasan', $detail_penugasan);

		if ($header->status == 1) {
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
		} else if ($header->status == 2) {
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
		} else if ($header->status == 3) {
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
		} else if ($header->status == 4) {
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
		} else if ($header->status == 5) {
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
		} else if ($header->status == 6) {
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
		} else if ($header->status == 7) {
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
		} else {
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);

		Template::set('internal_id', $internal_id);
		Template::set_view('transaksi/widget/list_paket_meeting');
		Template::render();
	}

	public function list_nonperjadin()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = base64_decode($this->uri->segment(4));

		$kategori = 1;
		Template::set('kategori', $kategori);

		$cek    = $this->spj_model->cek_nonperjadin($internal_id);
		$header = $this->spj_non_model->get_non_spj($cek->id, 'ALL');
		Template::set('header', $header);

		$detail_rinci = $this->spj_non_model->get_detail_non_spj($header->id, $header->kategori, 0);
		Template::set('detail_rinci', $detail_rinci);

		$detail_bukti = $this->spj_non_model->get_bukti_non_spj($header->id, 'BUKTI NON SPJ');
		Template::set('detail_bukti', $detail_bukti);

		$detail_penugasan = $this->spj_model->get_detail_penugasan($internal_id);
		Template::set('detail_penugasan', $detail_penugasan);

		if ($header->status == 1) {
			$status       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
			$status_color = 'orange';
		} else if ($header->status == 2) {
			$status       = '<i class="fa fa-check-circle"></i> Diterima PPK';
			$status_color = '#3c8dbc';
		} else if ($header->status == 3) {
			$status       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
			$status_color = '#28a745';
		} else if ($header->status == 4) {
			$status       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
			$status_color = '#dc3545';
		} else if ($header->status == 5) {
			$status       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
			$status_color = '#ffc107';
		} else if ($header->status == 6) {
			$status       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
			$status_color = '#28a745';
		} else if ($header->status == 7) {
			$status       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
			$status_color = '#dc3545';
		} else {
			$status       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
			$status_color = '#6c757d';
		}
		Template::set('status', $status);
		Template::set('status_color', $status_color);

		Template::set('internal_id', $internal_id);
		Template::set_view('transaksi/widget/list_paket_meeting');
		Template::render();
	}

	public function manage_spby()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = $this->input->post('internal_id');
		$kategori 	 = $this->input->post('kategori');
		$kode 	     = $this->input->post('kode');
		$nominal 	 = $this->input->post('nominal');
		$satker_id 	 = $this->input->post('satker_id');

		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		$result = $this->spby_model->get_list($kategori, $kode);
		Template::set('result', $result);

		Template::set('internal_id', $internal_id);
		Template::set('kategori', $kategori);
		Template::set('kode', $kode);
		Template::set('nominal', $nominal);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title', 'Form Kelola SPBy');
		Template::set_view('transaksi/widget/manage_spby');
		Template::render();
	}

	public function manage_spm()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = $this->input->post('internal_id');
		$kategori 	 = $this->input->post('kategori');
		$kode 	     = $this->input->post('kode');
		$nominal 	 = $this->input->post('nominal');
		$satker_id 	 = $this->input->post('satker_id');

		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		$result = $this->spm_model->get_list($kategori, $kode);
		Template::set('result', $result);

		Template::set('internal_id', $internal_id);
		Template::set('kategori', $kategori);
		Template::set('kode', $kode);
		Template::set('nominal', $nominal);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title', 'Form Kelola SPM');
		Template::set_view('transaksi/widget/manage_spm');
		Template::render();
	}

	public function manage_spp()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = $this->input->post('internal_id');
		$kategori 	 = $this->input->post('kategori');
		$kode 	     = $this->input->post('kode');
		$nominal 	 = $this->input->post('nominal');
		$satker_id 	 = $this->input->post('satker_id');

		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		$result = $this->spp_model->get_list($kategori, $kode);
		Template::set('result', $result);

		Template::set('internal_id', $internal_id);
		Template::set('kategori', $kategori);
		Template::set('kode', $kode);
		Template::set('nominal', $nominal);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title', 'Form Kelola SPP');
		Template::set_view('transaksi/widget/manage_spp');
		Template::render();
	}

	public function manage_sp2d()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = $this->input->post('internal_id');
		$kategori 	 = $this->input->post('kategori');
		$kode 	     = $this->input->post('kode');
		$nominal 	 = $this->input->post('nominal');
		$satker_id 	 = $this->input->post('satker_id');

		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		$result = $this->sp2d_model->get_list($kategori, $kode);
		Template::set('result', $result);

		Template::set('internal_id', $internal_id);
		Template::set('kategori', $kategori);
		Template::set('kode', $kode);
		Template::set('nominal', $nominal);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title', 'Form Kelola SP2D');
		Template::set_view('transaksi/widget/manage_sp2d');
		Template::render();
	}

	public function save_spby()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id 	     = $this->input->post('id');
		$internal_id = $this->input->post('internal_id');
		$kategori 	 = $this->input->post('kategori');
		$kode 	     = $this->input->post('kode');
		$nomor 	 	 = $this->input->post('nomor');
		$tanggal 	 = $this->input->post('tanggal');
		$satker_id 	 = $this->input->post('satker_id');
		$nominal 	 = $this->input->post('nominal');
		$uploaddir 	 = './uploads/lampiran/espj/';

		if ($internal_id == '') { $internal_id = 0; }
		if ($kategori == '') { $kategori = 0; }
		if ($kode == '') { $kode = 0; }

		$data = array(
			'internal_id' => $internal_id,
			'kategori' 	  => $kategori,
			'kode' 		  => $kode,
			'nomor'  	  => $nomor,
			'tanggal'  	  => $tanggal,
			'satker_id'   => $satker_id,
			'nominal'     => (float)str_replace('.', '', $nominal),
		);

		$config = array(
			'upload_path'   => $uploaddir,
			'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
			'remove_spaces' => FALSE,
			'overwrite'     => TRUE,
		);
		$this->load->library('upload', $config);

		$uploaded_files = array();

		if (isset($_FILES['files']['error']) && is_array($_FILES['files']['error'])) {
			foreach ($_FILES['files']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files[]']['name']     = $_FILES['files']['name'][$key];
					$_FILES['files[]']['type']     = $_FILES['files']['type'][$key];
					$_FILES['files[]']['tmp_name'] = $_FILES['files']['tmp_name'][$key];
					$_FILES['files[]']['error']    = $_FILES['files']['error'][$key];
					$_FILES['files[]']['size']     = $_FILES['files']['size'][$key];

					$nama_file = time() . '_' . $_FILES['files']["name"][$key];
					$config['file_name'] = $nama_file;
					$this->upload->initialize($config);

					if ($this->upload->do_upload('files[]')) {
						$upload = $this->upload->data();
						$file_path = $upload['full_path'];

						// Jika tersedia, lakukan validasi isi file (fungsi check_file_content harus ada)
						$valid = true;
						if (function_exists('check_file_content')) {
							$result_file = check_file_content($file_path);
							if (isset($result_file['status']) && $result_file['status'] === true) {
								$valid = true;
							} else {
								$valid = false;
							}
						}

						if ($valid) {
							$uploaded_files[] = $upload['file_name'];
						} else {
							// hapus file tidak valid
							@unlink($file_path);
						}
					}
				}
			}
		}

		// Simpan field file_pendukung: jika lebih dari 1 -> json array, jika 1 -> string
		if (count($uploaded_files) > 0) {
			if (count($uploaded_files) > 1) {
				$data['file_pendukung'] = json_encode($uploaded_files);
			} else {
				$data['file_pendukung'] = $uploaded_files[0];
			}
		}

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_spby", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->spby_model->insert($data);
		}

		if ($hasil) {
			$result['status']      = 'success';
			$result['msg']         = 'SPBy telah berhasil disimpan';
		} else {
			$result['status']      = 'error';
			$result['msg']         = 'SPBy telah gagal disimpan';
		}

		die(json_encode($result));
	}

	public function save_spm()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id 	     = $this->input->post('id');
		$internal_id = $this->input->post('internal_id');
		$kategori 	 = $this->input->post('kategori');
		$kode 	     = $this->input->post('kode');
		$nomor 	 	 = $this->input->post('nomor');
		$tanggal 	 = $this->input->post('tanggal');
		$satker_id 	 = $this->input->post('satker_id');
		$nominal 	 = $this->input->post('nominal');
		$uploaddir 	 = './uploads/lampiran/espj/';

		if ($internal_id == '') { $internal_id = 0; }
		if ($kategori == '') { $kategori = 0; }
		if ($kode == '') { $kode = 0; }

		$data = array(
			'internal_id' => $internal_id,
			'kategori' 	  => $kategori,
			'kode' 		  => $kode,
			'nomor'  	  => $nomor,
			'tanggal'  	  => $tanggal,
			'satker_id'   => $satker_id,
			'nominal'     => (float)str_replace('.', '', $nominal),
		);

		$config = array(
			'upload_path'   => $uploaddir,
			'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
			'remove_spaces' => FALSE,
			'overwrite'     => TRUE,
		);
		$this->load->library('upload', $config);

		$uploaded_files = array();

		// support multiple files similar to save_spp: collect uploaded file names into $uploaded_files
		if (isset($_FILES['files']['error']) && is_array($_FILES['files']['error'])) {
			foreach ($_FILES['files']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					// prepare single-file array for CI upload library
					$_FILES['files[]']['name']     = $_FILES['files']['name'][$key];
					$_FILES['files[]']['type']     = $_FILES['files']['type'][$key];
					$_FILES['files[]']['tmp_name'] = $_FILES['files']['tmp_name'][$key];
					$_FILES['files[]']['error']    = $_FILES['files']['error'][$key];
					$_FILES['files[]']['size']     = $_FILES['files']['size'][$key];

					$nama_file = time() . '_' . preg_replace('/[^A-Za-z0-9\-_\.]/', '_', $_FILES['files']["name"][$key]);
					$config['file_name'] = $nama_file;
					$this->upload->initialize($config);

					if ($this->upload->do_upload('files[]')) {
						$upload = $this->upload->data();
						// optional: validate file content if helper exists
						$file_path = $upload['full_path'];
						if (function_exists('check_file_content')) {
							$result_file = check_file_content($file_path);
							if (isset($result_file['status']) && $result_file['status']) {
								$uploaded_files[] = $upload['file_name'];
							} else {
								@unlink($file_path); // remove invalid file
							}
						} else {
							// no content check available — accept uploaded file
							$uploaded_files[] = $upload['file_name'];
						}
					}
				}
			}
		}

		// Simpan field file_pendukung: jika lebih dari 1 -> json array, jika 1 -> string
		if (count($uploaded_files) > 0) {
			if (count($uploaded_files) > 1) {
				$data['file_pendukung'] = json_encode($uploaded_files);
			} else {
				$data['file_pendukung'] = $uploaded_files[0];
			}
		}

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_spm", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->spm_model->insert($data);
		}

		if ($hasil) {
			$result['status']      = 'success';
			$result['msg']         = 'SPM telah berhasil disimpan';
		} else {
			$result['status']      = 'error';
			$result['msg']         = 'SPM telah gagal disimpan';
		}

		die(json_encode($result));
	}

	public function save_spp()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id 	     = $this->input->post('id');
		$internal_id = $this->input->post('internal_id');
		$kategori 	 = $this->input->post('kategori');
		$kode 	     = $this->input->post('kode');
		$nomor 	 	 = $this->input->post('nomor');
		$tanggal 	 = $this->input->post('tanggal');
		$satker_id 	 = $this->input->post('satker_id');
		$nominal 	 = $this->input->post('nominal');
		$uploaddir 	 = './uploads/lampiran/espj/';
		$fileStatus  = false;

		if ($internal_id == '') { $internal_id = 0; }
		if ($kategori == '') { $kategori = 0; }
		if ($kode == '') { $kode = 0; }

		$data = array(
			'internal_id' => $internal_id,
			'kategori' 	  => $kategori,
			'kode' 		  => $kode,
			'nomor'  	  => $nomor,
			'tanggal'  	  => $tanggal,
			'satker_id'   => $satker_id,
			'nominal'     => (float)str_replace('.', '', $nominal),
		);

		$config = array(
			'upload_path'   => $uploaddir,
			'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
			'remove_spaces' => FALSE,
			'overwrite'     => TRUE,
		);
		$this->load->library('upload', $config);

		$uploaded_files = array();

		if (isset($_FILES['files']['error']) && is_array($_FILES['files']['error'])) {
			foreach ($_FILES['files']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
					$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
					$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
					$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
					$_FILES['files[]']['size']= $_FILES['files']['size'][$key];

					$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
					$config['file_name'] = $nama_file;
					$this->upload->initialize($config);

					if ($this->upload->do_upload('files[]')) {
						$upload = $this->upload->data();
						// Validasi MIME type dan isi file
						$file_path = $upload['full_path'];
						$result_file = check_file_content($file_path);
						if ($result_file['status']) {
							$fileStatus = true;
							$uploaded_files[] = $upload['file_name'];
						} else {
							// Hapus file yang tidak valid
							@unlink($file_path);
						}
					}
				}
			}
		}

		// Jika ada file yang terupload, simpan ke field file_pendukung.
		// Jika lebih dari satu -> json array, jika satu -> string filename.
		if (count($uploaded_files) > 0) {
			if (count($uploaded_files) > 1) {
				$data['file_pendukung'] = json_encode($uploaded_files);
			} else {
				$data['file_pendukung'] = $uploaded_files[0];
			}
		}

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_spp", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->spp_model->insert($data);
		}

		if ($hasil) {
			$result['status']      = 'success';
			$result['msg']         = 'SPP telah berhasil disimpan';
		} else {
			$result['status']      = 'error';
			$result['msg']         = 'SPP telah gagal disimpan';
		}

		die(json_encode($result));
	}

	public function save_sp2d()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id 	     = $this->input->post('id');
		$internal_id = $this->input->post('internal_id');
		$kategori 	 = $this->input->post('kategori');
		$kode 	     = $this->input->post('kode');
		$nomor 	 	 = $this->input->post('nomor');
		$tanggal 	 = $this->input->post('tanggal');
		$satker_id 	 = $this->input->post('satker_id');
		$nominal 	 = $this->input->post('nominal');
		$uploaddir 	 = './uploads/lampiran/espj/';

		if ($internal_id == '') { $internal_id = 0; }
		if ($kategori == '') { $kategori = 0; }
		if ($kode == '') { $kode = 0; }

		$data = array(
			'internal_id' => $internal_id,
			'kategori' 	  => $kategori,
			'kode' 		  => $kode,
			'nomor'  	  => $nomor,
			'tanggal'  	  => $tanggal,
			'satker_id'   => $satker_id,
			'nominal'     => (float)str_replace('.', '', $nominal),
		);

		$config = array(
			'upload_path'   => $uploaddir,
			'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
			'remove_spaces' => FALSE,
			'overwrite'     => TRUE,
		);
		$this->load->library('upload', $config);

		$uploaded_files = array();

		if (isset($_FILES['files']['error']) && is_array($_FILES['files']['error'])) {
			foreach ($_FILES['files']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
					$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
					$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
					$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
					$_FILES['files[]']['size']= $_FILES['files']['size'][$key];

					$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
					$config['file_name'] = $nama_file;
					$this->upload->initialize($config);

					if ($this->upload->do_upload('files[]')) {
						$upload = $this->upload->data();
						// Validasi MIME type dan isi file
						$file_path = $upload['full_path'];
						$result_file = check_file_content($file_path);
						if ($result_file['status']) {
							$uploaded_files[] = $upload['file_name'];
						} else {
							// hapus file yang tidak valid
							@unlink($file_path);
						}
					}
				}
			}
		}

		// Jika ada file yang terupload, simpan ke field file_pendukung.
		// Jika lebih dari satu -> json array, jika satu -> string filename.
		if (count($uploaded_files) > 0) {
			if (count($uploaded_files) > 1) {
				$data['file_pendukung'] = json_encode($uploaded_files);
			} else {
				$data['file_pendukung'] = $uploaded_files[0];
			}
		}

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_sp2d", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->sp2d_model->insert($data);
		}

		if ($hasil) {
			$result['status']      = 'success';
			$result['msg']         = 'SP2D telah berhasil disimpan';
		} else {
			$result['status']      = 'error';
			$result['msg']         = 'SP2D telah gagal disimpan';
		}

		die(json_encode($result));
	}

	public function delete_spby()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id = $this->input->post('id');
		$data = array(
			'deleted' 			=> 1, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_spby", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'SPBy berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'SPBy gagal dihapus';
		}

		die(json_encode($result));
	}

	public function delete_spm()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id = $this->input->post('id');
		$data = array(
			'deleted' 			=> 1, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_spm", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'SPM berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'SPM gagal dihapus';
		}

		die(json_encode($result));
	}

	public function delete_spp()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id = $this->input->post('id');
		$data = array(
			'deleted' 			=> 1, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_spp", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'SPP berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'SPP gagal dihapus';
		}

		die(json_encode($result));
	}

	public function delete_sp2d()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$id = $this->input->post('id');
		$data = array(
			'deleted' 			=> 1, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_sp2d", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'SP2D berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'SP2D gagal dihapus';
		}

		die(json_encode($result));
	}

	public function ai_varifikasi() {
		$this->auth->restrict('Espj.Espj.Index');
		$internal_id = $this->input->post('internal_id');
		$spj_id      = $this->input->post('spj_id');
		$pegawai_id  = $this->input->post('pegawai_id');

		$detail_pelaksana = $this->spj_model->get_detail_pelaksana($spj_id, $pegawai_id);
		if (!$detail_pelaksana) {
			$result['status'] = 'error';
			$result['msg']    = 'Data pelaksana tidak ditemukan';
			die(json_encode($result));
		}

		$output = array();
		foreach ($detail_pelaksana as $row) {
			// Rincian per komponen untuk pelaksana ini
			$komponen = array();

			// Ambil daftar komponen per jenis
			$daftar_transportasi = $this->spj_model->get_biaya_spj($spj_id, $row->id, 1);
			$daftar_harian       = $this->spj_model->get_biaya_spj($spj_id, $row->id, 2);
			$daftar_penginapan   = $this->spj_model->get_biaya_spj($spj_id, $row->id, 3);
			$daftar_representasi = $this->spj_model->get_biaya_spj($spj_id, $row->id, 4);
			$daftar_uangmuka     = $this->spj_model->get_biaya_spj($spj_id, $row->id, 5);

			// Helper untuk membentuk list bukti pendukung
			$build_bukti = function($pelaksana_detail_id) {
				$lampiran = $this->spj_model->get_bukti_spj_pelaksana_detail($pelaksana_detail_id);
				if (!$lampiran) {
					return array();
				}
				$files = array();
				foreach ($lampiran as $l) {
					if (!empty($l->file_pendukung)) {
						$files[] = 'https://simwas.xxx.go.id/uploads/lampiran/espj/'.$l->file_pendukung;
					}
				}
				return $files;
			};

			// Transportasi
			if ($daftar_transportasi) {
				foreach ($daftar_transportasi as $r) {
					$komponen[] = array(
						'nama'          => $r->rincian,
						'jenis'         => 'Transportasi',
						'keterangan'    => $r->keterangan,
						'nominal_input' => (float) $r->total,
						'bukti_dukung'  => $build_bukti($r->id),
					);
				}
			}

			// Penginapan
			if ($daftar_penginapan) {
				foreach ($daftar_penginapan as $r) {
					$komponen[] = array(
						'nama'          => $r->rincian,
						'jenis'         => 'Penginapan',
						'keterangan'    => $r->keterangan,
						'nominal_input' => (float) $r->total,
						'bukti_dukung'  => $build_bukti($r->id),
					);
				}
			}

			// pegawai_id fallback to pelaksana id if not present
			$pegawai_id = isset($row->auditor_id) && $row->auditor_id != '' ? $row->auditor_id : $row->id;

			$output[] = array(
				'pegawai_id'   => (string)$pegawai_id,
				'pegawai_nama' => $row->nama,
				'komponen'     => $komponen,
			);
		}

		$payload = count($output) === 1 ? $output[0] : $output;

		$n8n_url = 'https://n8n-0kqte4x5y67l.kobalt.sumopod.my.id/webhook/verifikasi-perjadin-ai';
		$json_payload = json_encode($payload);

		$ch = curl_init($n8n_url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $json_payload);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json'
		]);

		$response = curl_exec($ch);
		$error = curl_error($ch);
		curl_close($ch);

		if ($error || !$response) {
			$result = [
				'status' => 'error',
				'msg' => 'Gagal koneksi ke AI: ' . ($error ?: 'Tidak ada respon dari server AI')
			];
		} else {
			$ai_result = json_decode($response, true);

			// --- CEK RESPONSE ERROR DARI N8N ---
			if (
				!$response ||
				$ai_result === null ||
				(isset($ai_result['code']) && $ai_result['code'] >= 400) || // kalau single object error
				(isset($ai_result[0]['code']) && $ai_result[0]['code'] >= 400) // kalau array of error
			) {
				$errorMsg = 'Server AI gagal memproses permintaan.';
				if (isset($ai_result['message'])) {
					$errorMsg .= ' Pesan: ' . $ai_result['message'];
				} elseif (isset($ai_result[0]['message'])) {
					$errorMsg .= ' Pesan: ' . $ai_result[0]['message'];
				}

				$result = [
					'status' => 'error',
					'msg' => $errorMsg
				];
				echo json_encode($result);
				return;
			}

			// --- KALAU VALID, LANJUT ---
			if (isset($ai_result[0]) && is_array($ai_result[0])) {
				$hasil = $ai_result;
			} else {
				$hasil = [$ai_result];
			}

			$result = [
				'status' => 'success',
				'msg'    => 'Analisis selesai',
				'hasil'  => $hasil
			];
		}

		echo json_encode($result);
	}
}			