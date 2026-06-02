<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_panjer_model extends BF_Model
{
	protected $table_name 	= 'z_spj_panjer';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

    public function cek_surat_tugas($nomor)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("c.nomor", $nomor);
		$this->db->group_by("a.id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_pelaksana_spj($internal_id, $internal_auditor_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_panjer_pelaksana a");
		$this->db->join("z_spj_panjer b","a.spj_panjer_id = b.id AND b.deleted = 0 AND b.kategori = 1","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.internal_id", $internal_id);
		$this->db->where("a.internal_auditor_id", $internal_auditor_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_header_panjer_perjadin($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_panjer");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_spj_header($spj_panjer_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_panjer");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_panjer_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_spj_header_pelaksana($spj_panjer_pelaksana_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_panjer_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_panjer_pelaksana_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_spj_pelaksana_panjer($spj_panjer_id)
	{
		$this->db->select("a.*, c.kategori as kategori_pelaksana, d.nama as ttd_by_name, e.nama as verifikator, f.users_id as my_user", false);
		$this->db->from("z_spj_panjer_pelaksana a");
		$this->db->join("z_spj_panjer b","a.spj_panjer_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_auditor c","a.internal_auditor_id = c.id AND c.deleted = 0");
		$this->db->join("z_manajemen_auditor d","a.ttd_by = d.users_id AND d.deleted = 0 AND d.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.verifikasi_by = e.users_id AND e.deleted = 0 AND e.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor f","a.auditor_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_panjer_id", $spj_panjer_id);
		$this->db->order_by("c.sort_order");
		$this->db->order_by("a.ttd");
		$this->db->group_by("a.internal_auditor_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_spj_pelaksana_panjer_ttd($spj_panjer_id)
	{
		$this->db->select("a.*, c.kategori as kategori_pelaksana, d.nama as ttd_by_name, e.nama as verifikator, f.users_id as my_user", false);
		$this->db->from("z_spj_panjer_pelaksana a");
		$this->db->join("z_spj_panjer b","a.spj_panjer_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_auditor c","a.internal_auditor_id = c.id AND c.deleted = 0");
		$this->db->join("z_manajemen_auditor d","a.ttd_by = d.users_id AND d.deleted = 0 AND d.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.verifikasi_by = e.users_id AND e.deleted = 0 AND e.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor f","a.auditor_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_panjer_id", $spj_panjer_id);
		$this->db->where("a.ttd", 0);
		$this->db->order_by("c.sort_order");
		$this->db->order_by("a.ttd");
		$this->db->group_by("a.internal_auditor_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_spj_pelaksana_panjer_waiting($internal_id)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_spj_panjer_pelaksana c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
		$this->db->where("c.id", null);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_verifikasi_panjer($spj_panjer_id, $spj_panjer_pelaksana_id, $status_verifikasi)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_panjer_pelaksana a");
		$this->db->join("z_spj_panjer b","a.spj_panjer_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","b.internal_id = d.internal_id AND a.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_panjer_id", $spj_panjer_id);
		if ($spj_panjer_pelaksana_id != 'ALL')
		{
			$this->db->where("a.id", $spj_panjer_pelaksana_id);
		}
		if ($status_verifikasi != 'ALL')
		{
			$this->db->where("a.verifikasi", $status_verifikasi);
		}
		$this->db->order_by("d.sort_order", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_bayar_panjer($spj_panjer_id, $spj_panjer_pelaksana_id, $status_bayar)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_panjer_pelaksana a");
		$this->db->join("z_spj_panjer b","a.spj_panjer_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","b.internal_id = d.internal_id AND a.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_panjer_id", $spj_panjer_id);
		if ($spj_panjer_pelaksana_id != 'ALL')
		{
			$this->db->where("a.id", $spj_panjer_pelaksana_id);
		}
		if ($status_bayar != 'ALL')
		{
			$this->db->where("a.bayar", $status_bayar);
		}
		$this->db->order_by("d.sort_order", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_spj_histori($spj_panjer_id)
	{
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_panjer_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("a.spj_panjer_id", $spj_panjer_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_lampiran_spj($spj_panjer_id, $spj_panjer_pelaksana_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_panjer_lampiran");
		$this->db->where("spj_panjer_id", $spj_panjer_id);
		if ($spj_panjer_pelaksana_id != 'ALL') {
			$this->db->where("spj_panjer_pelaksana_id", $spj_panjer_pelaksana_id);
		}
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function sum_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, $sbm_kategori_id, $spj_kategori_id, $jenis_transport)
	{
		$this->db->select("SUM(a.total) as sub_total", false);
		$this->db->from("z_spj_panjer_pelaksana_detail a");
		$this->db->join("z_spj_panjer_pelaksana b","a.spj_panjer_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_auditor c","b.internal_auditor_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_panjer_id", $spj_panjer_id);
		if ($spj_panjer_pelaksana_id != 'ALL')
		{
			$this->db->where("a.spj_panjer_pelaksana_id", $spj_panjer_pelaksana_id);
		}
		if ($sbm_kategori_id != 'ALL')
		{
			$this->db->where("a.sbm_kategori_id", $sbm_kategori_id);
		}
		if ($spj_kategori_id != 'ALL')
		{
			$this->db->where("a.spj_kategori_id", $spj_kategori_id);
		}
		if ($jenis_transport != 'ALL')
		{
			$this->db->where("a.jenis_transport", $jenis_transport);
		}
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, $sbm_kategori_id)
	{
		$this->db->select("a.*, d.nama as kategori_spj", false);
		$this->db->from("z_spj_panjer_pelaksana_detail a");
		$this->db->join("z_spj_panjer_pelaksana b","a.spj_panjer_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_auditor c","b.internal_auditor_id = c.id AND c.deleted = 0");
		$this->db->join("z_parameter_spj_kategori d","a.spj_kategori_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_panjer_id", $spj_panjer_id);
		if ($spj_panjer_pelaksana_id != 'ALL')
		{
			$this->db->where("a.spj_panjer_pelaksana_id", $spj_panjer_pelaksana_id);
		}
		if ($sbm_kategori_id != 'ALL')
		{
			$this->db->where("a.sbm_kategori_id", $sbm_kategori_id);
		}
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana_row($spj_panjer_id, $spj_panjer_pelaksana_id)
	{
		$this->db->select("a.*, b.kategori as kategori_pelaksana, e.nama as kabkota, f.nama as provinsi, g.nama as negara_nama, x.nama as ttd_by_name, y.users_id as my_user, y.signature as ttd_pelaksana, b.kategori as kategori_pelaksana, r.nama as verifikator", false);
		$this->db->from("z_spj_panjer_pelaksana a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_negara g","d.negara_id = g.id","LEFT");
		$this->db->join("z_manajemen_auditor x","a.ttd_by = x.users_id AND x.deleted = 0 AND x.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor y","a.auditor_id = y.id","LEFT");
		$this->db->join("z_manajemen_auditor r","a.verifikasi_by = r.users_id AND a.verifikasi = 1","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_panjer_id", $spj_panjer_id);
		$this->db->where("a.id", $spj_panjer_pelaksana_id);
		$this->db->order_by("a.ttd");
		$this->db->order_by("b.sort_order");
		$this->db->group_by("a.internal_auditor_id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_panjer_list($monitoring, $tanggal_awal, $tanggal_akhir, $status, $spby)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();

		$this->db->select("a.*, c.start_date, c.end_date, c.jenis_perjadin, e.nama as sub_tipe_pengawasan, f.nama as tipe_pengawasan, g.nama as pelaksana, h.nomor as nomor_st", false);
		$this->db->from("z_spj_panjer a");
		$this->db->join("z_spj_panjer_pelaksana b","a.id = b.spj_panjer_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_spby d","a.id = d.kode AND d.deleted = 0 AND d.kategori = 'PANJER'","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub e","c.sub_tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe f","e.tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat g","c.pelaksana_id = g.id AND g.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas h","c.id = h.internal_id","LEFT");
		$this->db->where("c.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($monitoring == true)
		{
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 8 || $this->auth->role_id() == 21)
			{
				// code...
			}
			else
			{
				if ($this->auth->user_id() != 156)
				{
					$this->db->where("b.auditor_id", $users->id);
				}
			}
			if ($status != 'ALL')
			{
				$this->db->where("a.status", $status);
			}
		}
		else
		{
			if ($status != 'ALL')
			{
				$this->db->where("a.status $status");
			}
		}
		if ($spby != 'ALL')
		{
			if ($spby == 'TRUE')
			{
				$this->db->where("d.id !=", null);
			}
			else
			{
				$this->db->where("d.id", null);
			}
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}
}