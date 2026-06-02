<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_sk_detail_model extends BF_Model
{
	protected $table_name 	= 'z_spj_sk_detail';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($spj_sk_id, $spj_sk_detail_id, $status_verifikasi, $status_bayar)
	{
		$this->db->select("a.*, c.kategori, c.pegawai_id, c.pegawai_nip, c.pegawai_npwp, c.pegawai_nama, c.pegawai_golongan, c.pegawai_instansi, c.sk_jabatan_nama, f.nama as ttd_by_name, g.users_id as my_user, g.signature as ttd_pelaksana, g.golongan, g.whatsapp, g.whatsapp_send, h.nama as verifikator", false);
		$this->db->from("z_spj_sk_detail a");
		$this->db->join("z_spj_sk b", "a.spj_sk_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj_sk_master_detail c", "a.sk_master_detail_id = c.id AND c.deleted = 0");
		$this->db->join("z_spj_sk_master d", "a.sk_master_id = d.id AND d.deleted = 0");
		$this->db->join("z_parameter_sk_jabatan e", "c.sk_jabatan_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditor f","a.ttd_by = f.users_id AND f.deleted = 0 AND f.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor g","c.pegawai_id = g.id","LEFT");
		$this->db->join("z_manajemen_auditor h","a.verifikasi_by = h.users_id AND a.verifikasi = 1","LEFT");
		$this->db->where("a.spj_sk_id", $spj_sk_id);
		if ($spj_sk_detail_id != 'ALL') {
			$this->db->where("a.id", $spj_sk_detail_id);
		}
		if ($status_verifikasi != 'ALL') {
			$this->db->where("a.verifikasi", $status_verifikasi);
		}
		if ($status_bayar != 'ALL') {
			$this->db->where("a.bayar", $status_bayar);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.ttd");
		$this->db->order_by("e.urutan");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list($spj_sk_id, $spj_sk_detail_id, $status_verifikasi, $status_bayar)
	{
		$this->db->select("a.*, c.kategori, c.pegawai_id, c.pegawai_nip, c.pegawai_npwp, c.pegawai_nama, c.pegawai_golongan, c.pegawai_instansi, c.sk_jabatan_nama, f.nama as ttd_by_name, g.users_id as my_user, g.signature as ttd_pelaksana, g.golongan, g.whatsapp, g.whatsapp_send, h.nama as verifikator", false);
		$this->db->from("z_spj_sk_detail a");
		$this->db->join("z_spj_sk b", "a.spj_sk_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj_sk_master_detail c", "a.sk_master_detail_id = c.id AND c.deleted = 0");
		$this->db->join("z_spj_sk_master d", "a.sk_master_id = d.id AND d.deleted = 0");
		$this->db->join("z_parameter_sk_jabatan e", "c.sk_jabatan_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditor f","a.ttd_by = f.users_id AND f.deleted = 0 AND f.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor g","c.pegawai_id = g.id","LEFT");
		$this->db->join("z_manajemen_auditor h","a.verifikasi_by = h.users_id AND a.verifikasi = 1","LEFT");
		$this->db->where("a.spj_sk_id", $spj_sk_id);
		if ($spj_sk_detail_id != 'ALL') {
			$this->db->where("a.id", $spj_sk_detail_id);
		}
		if ($status_verifikasi != 'ALL') {
			$this->db->where("a.verifikasi", $status_verifikasi);
		}
		if ($status_bayar != 'ALL') {
			$this->db->where("a.bayar", $status_bayar);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("e.urutan");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_ttd($spj_sk_id)
	{
		$this->db->select("a.*, c.kategori, c.pegawai_id, c.pegawai_nip, c.pegawai_npwp, c.pegawai_nama, c.pegawai_golongan, c.pegawai_instansi, c.sk_jabatan_nama, f.nama as ttd_by_name, g.users_id as my_user, g.signature as ttd_pelaksana, g.golongan, g.whatsapp, g.whatsapp_send, h.nama as verifikator", false);
		$this->db->from("z_spj_sk_detail a");
		$this->db->join("z_spj_sk b", "a.spj_sk_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj_sk_master_detail c", "a.sk_master_detail_id = c.id AND c.deleted = 0");
		$this->db->join("z_spj_sk_master d", "a.sk_master_id = d.id AND d.deleted = 0");
		$this->db->join("z_parameter_sk_jabatan e", "c.sk_jabatan_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditor f","a.ttd_by = f.users_id AND f.deleted = 0 AND f.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor g","c.pegawai_id = g.id","LEFT");
		$this->db->join("z_manajemen_auditor h","a.verifikasi_by = h.users_id AND a.verifikasi = 1","LEFT");
		$this->db->where("a.spj_sk_id", $spj_sk_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.ttd", 0);
		$this->db->order_by("a.ttd");
		$this->db->order_by("e.urutan");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_waiting($sk_master_id, $spj_sk_id = 'ALL')
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_sk_master_detail a");
		$this->db->join("z_spj_sk_master b", "a.sk_master_id = b.id AND b.deleted = 0");
		$this->db->join("z_parameter_sk_jabatan c", "a.sk_jabatan_id = c.id AND c.deleted = 0", "LEFT");
		$this->db->where("a.sk_master_id", $sk_master_id);
		$this->db->where("a.deleted", 0);

		// Subquery untuk cek yang belum ada di z_spj_sk_detail
		$this->db->where("NOT EXISTS (SELECT 1 FROM z_spj_sk_detail d WHERE d.sk_master_detail_id = a.id AND d.spj_sk_id = " . $this->db->escape($spj_sk_id) . " AND d.deleted = 0)", null, false);

		$this->db->order_by("c.urutan");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_row($spj_sk_detail_id)
	{
		$this->db->select("a.*, c.kategori, c.pegawai_id, c.pegawai_nip, c.pegawai_npwp, c.pegawai_nama, c.pegawai_golongan, c.pegawai_instansi, c.sk_jabatan_nama, f.nama as ttd_by_name, g.users_id as my_user, g.signature as ttd_pelaksana, g.golongan, g.whatsapp, g.whatsapp_send, h.nama as verifikator", false);
		$this->db->from("z_spj_sk_detail a");
		$this->db->join("z_spj_sk b", "a.spj_sk_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj_sk_master_detail c", "a.sk_master_detail_id = c.id AND c.deleted = 0");
		$this->db->join("z_spj_sk_master d", "a.sk_master_id = d.id AND d.deleted = 0");
		$this->db->join("z_parameter_sk_jabatan e", "c.sk_jabatan_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditor f","a.ttd_by = f.users_id AND f.deleted = 0 AND f.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor g","c.pegawai_id = g.id","LEFT");
		$this->db->join("z_manajemen_auditor h","a.verifikasi_by = h.users_id AND a.verifikasi = 1","LEFT");
		$this->db->where("a.id", $spj_sk_detail_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_double_spj($spj_sk_id, $pegawai_id, $periode_awal, $periode_akhir)
	{
		$this->db->select("a.*, b.tahun_anggaran, d.nomor as nomor_sk, b.status as status_spj, c.kategori, c.pegawai_id, c.pegawai_nip, c.pegawai_npwp, c.pegawai_nama, c.pegawai_golongan, c.pegawai_instansi, c.sk_jabatan_nama, f.nama as ttd_by_name, g.users_id as my_user, g.signature as ttd_pelaksana, g.golongan, g.whatsapp, g.whatsapp_send, h.nama as verifikator", false);
		$this->db->from("z_spj_sk_detail a");
		$this->db->join("z_spj_sk b", "a.spj_sk_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj_sk_master_detail c", "a.sk_master_detail_id = c.id AND c.deleted = 0");
		$this->db->join("z_spj_sk_master d", "a.sk_master_id = d.id AND d.deleted = 0");
		$this->db->join("z_parameter_sk_jabatan e", "c.sk_jabatan_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditor f","a.ttd_by = f.users_id AND f.deleted = 0 AND f.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor g","c.pegawai_id = g.id","LEFT");
		$this->db->join("z_manajemen_auditor h","a.verifikasi_by = h.users_id AND a.verifikasi = 1","LEFT");
		$this->db->where("a.periode_awal BETWEEN '$periode_awal' AND '$periode_akhir' AND a.deleted = 0 AND b.id != '$spj_sk_id' AND c.pegawai_id = '$pegawai_id' AND c.pegawai_id != '0'");
		$this->db->or_where("a.periode_akhir BETWEEN '$periode_awal' AND '$periode_akhir' AND a.deleted = 0 AND b.id != '$spj_sk_id' AND c.pegawai_id = '$pegawai_id' AND c.pegawai_id != '0'");
		$this->db->group_by("d.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function sum_detail($spj_sk_id)
	{
		$this->db->select("SUM(a.total_bersih) as total", false);
		$this->db->from("z_spj_sk_detail a");
		$this->db->join("z_spj_sk b", "a.spj_sk_id = b.id AND b.deleted = 0");
		$this->db->where("a.spj_sk_id", $spj_sk_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}
}