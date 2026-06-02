<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit_internal_tlhp_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_audit_internal_tlhp';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function cek_auditee($users_id)
	{
		$this->db->select("a.*, b.esselon_id", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id");
		$this->db->where("a.users_id", $users_id);
		$result = $this->db->get()->row();
		if ($result)
		{
			return $result->esselon_id;
		}
		else
		{
			return 0;
		}
	}

	public function cek_obrik($users_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $users_id);
		$result = $this->db->get()->row();
		if ($result)
		{
			return $result->auditee_id;
		}
		else
		{
			return 0;
		}
	}

	public function cek_inspektorat($users_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $users_id);
		$result = $this->db->get()->row();
		if ($result)
		{
			return $result->inspektorat_id;
		}
		else
		{
			return 0;
		}
	}

	// public function get_jumlah_rekomendasi($unit, $status, $satker_id)
	// {
	// 	$this->db->distinct();
	// 	$this->db->select("COUNT(a.status_tl) as jumlah_rekomendasi", false);
	// 	$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
	// 	$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id","LEFT");
	// 	$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id","LEFT");
	// 	$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
	// 	$this->db->where("a.deleted", 0);
	// 	$this->db->where("b.deleted", 0);
	// 	$this->db->where("c.deleted", 0);
	// 	if ($status != 'ALL')
	// 	{
	// 		$this->db->where("a.status_tl", $status);
	// 	}
	// 	if ($satker_id != 'ALL')
	// 	{
	// 		if ($unit == 'OBRIK')
	// 		{
	// 			$this->db->where("a.satker_id", $satker_id);
	// 		}
	// 		else if ($unit == 'IR')
	// 		{
	// 			$this->db->where("d.inspektorat_id", $satker_id);
	// 		}
	// 		else if ($unit == 'ESELON1')
	// 		{
	// 			$this->db->where("d.esselon_id", $satker_id);
	// 		}
	// 	}
	// 	$records = $this->db->get()->row();
	// 	if ($records)
	// 	{
	// 		return $records->jumlah_rekomendasi;
	// 	}
	// 	else
	// 	{
	// 		return 0;
	// 	}
	// }
	//
	// public function get_nilai_rekomendasi($unit, $satker_id)
	// {
	// 	$this->db->distinct();
	// 	$this->db->select("SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai) as nilai_sesuai, SUM(a.belum_sesuai) as nilai_belum_sesuai, SUM(a.belum_tl) as nilai_belum_tl, SUM(a.tidak_dapat_tl) as nilai_tidak_dapat_tl", false);
	// 	$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
	// 	$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id","LEFT");
	// 	$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id","LEFT");
	// 	$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
	// 	$this->db->where("a.deleted", 0);
	// 	$this->db->where("b.deleted", 0);
	// 	$this->db->where("c.deleted", 0);
	// 	if ($satker_id != 'ALL')
	// 	{
	// 		if ($unit == 'OBRIK')
	// 		{
	// 			$this->db->where("a.satker_id", $satker_id);
	// 		}
	// 		else if ($unit == 'IR')
	// 		{
	// 			$this->db->where("d.inspektorat_id", $satker_id);
	// 		}
	// 		else if ($unit == 'ESELON1')
	// 		{
	// 			$this->db->where("d.esselon_id", $satker_id);
	// 		}
	// 	}
	// 	$records = $this->db->get()->row();
	// 	if ($records)
	// 	{
	// 		return $records;
	// 	}
	// 	else
	// 	{
	// 		return 0;
	// 	}
	// }

	public function get_lhp_rekomendasi($unit, $satker_id)
	{
		$this->db->select("b.*, a.satker_id");
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp b","a.internal_tlhp_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditee c","a.satker_id = c.id","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("b.deleted",0);
		if ($satker_id != 'ALL')
		{
			if ($unit == 'OBRIK')
			{
				$this->db->where("a.satker_id",$satker_id);
			}
			else if ($unit == 'IR')
			{
				$this->db->where("c.inspektorat_id",$satker_id);
			}
			else if ($unit == 'ESELON1')
			{
				$this->db->where("c.esselon_id", $satker_id);
			}
		}
		$this->db->order_by("b.tanggal","DESC");
		if ($unit != 'OBRIK')
		{
			$this->db->group_by("b.nomor");
			$this->db->group_by("a.satker_id");
		}
		else
		{
			$this->db->group_by("b.nomor");
		}
		$records = $this->db->get()->result();
		return $records;
	}

	public function get_tindaklanjut($status, $satker_id, $unit)
	{
		$this->db->select("a.*, b.rekomendasi_deskripsi, b.nilai as rekomendasi_nilai, c.judul as temuan_deskripsi, c.nilai as temuan_nilai, d.nama as obrik");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b","a.internal_tlhp_rekomendasi_id = b.id","LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan c","a.internal_tlhp_temuan_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","b.satker_id = d.id","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("a.closing",0);
		if ($status == 1)
		{
			$this->db->where("a.status IN('1','4')");
		}
		else
		{
			$this->db->where("a.status",$status);
		}
		if ($satker_id != 'ALL')
		{
			if ($unit == 'OBRIK')
			{
				$this->db->where("b.satker_id", $satker_id);
			}
			else if ($unit == 'IR')
			{
				$this->db->where("d.inspektorat_id", $satker_id);
			}
			else if ($unit == 'ESELON1')
			{
				$this->db->where("d.esselon_id", $satker_id);
			}
		}
		$this->db->order_by("d.nama","DESC");
		$this->db->order_by("a.internal_tlhp_temuan_id","DESC");
		$this->db->order_by("a.internal_tlhp_rekomendasi_id","DESC");
		$this->db->order_by("a.tanggal","DESC");
		$tindaklanjut = $this->db->get()->result();
		return $tindaklanjut;
	}

	public function get_tindaklanjut_closing($satker_id, $unit)
	{
		$this->db->select("a.*, b.rekomendasi_deskripsi, b.nilai as rekomendasi_nilai, c.judul as temuan_deskripsi, c.nilai as temuan_nilai, d.nama as obrik");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b","a.internal_tlhp_rekomendasi_id = b.id","LEFT");
		$this->db->join("z_audit_internal_tlhp_temuan c","a.internal_tlhp_temuan_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","b.satker_id = d.id","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("a.closing",1);
		if ($satker_id != 'ALL')
		{
			if ($unit == 'OBRIK')
			{
				$this->db->where("b.satker_id", $satker_id);
			}
			else if ($unit == 'IR')
			{
				$this->db->where("d.inspektorat_id", $satker_id);
			}
			else if ($unit == 'ESELON1')
			{
				$this->db->where("d.esselon_id", $satker_id);
			}
		}
		$this->db->order_by("d.nama","DESC");
		$this->db->order_by("a.internal_tlhp_temuan_id","DESC");
		$this->db->order_by("a.internal_tlhp_rekomendasi_id","DESC");
		$this->db->order_by("a.tanggal","DESC");
		$tindaklanjut = $this->db->get()->result();
		return $tindaklanjut;
	}

	// 02082022
	public function get_header_detail($internal_tlhp_id)
	{
		$this->db->select("a.*, b.judul as judul_penugasan, c.nama as tipe_penugasan, d.nama as sub_tipe_penugasan", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal b", "a.internal_id = b.id", "LEFT");
		$this->db->join("z_parameter_pengawasan_tipe c", "a.tipe_id = c.id", "LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub d", "a.sub_tipe_id = d.id", "LEFT");
		$this->db->where("a.id", $internal_tlhp_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_satker_list($internal_tlhp_id)
	{
		$this->db->select("a.*, c.nama as eselon_nama, d.nama as satker_nama");
		$this->db->from("z_audit_internal_tlhp_satker a");
		$this->db->join("z_audit_internal_tlhp b", "a.internal_tlhp_id = b.id AND b.deleted = 0");
		$this->db->join("z_manajemen_auditee c", "a.eselon_id = c.id", "LEFT");
		$this->db->join("z_manajemen_auditee d", "a.satker_id = d.id", "LEFT");
		$this->db->where("a.internal_tlhp_id", $internal_tlhp_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("d.nama", "DESC");
		$this->db->group_by("a.satker_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_satker_detail($internal_tlhp_satker_id)
	{
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_satker");
		$this->db->where("id", $internal_tlhp_satker_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_temuan_list($internal_tlhp_id)
	{
		$this->db->select("a.*, c.nama as kelompok_nama, d.nama as kelompok_sub_nama, e.nama as kelompok_jenis_nama");
		$this->db->from("z_audit_internal_tlhp_temuan a");
		$this->db->join("z_audit_internal_tlhp b", "a.internal_tlhp_id = b.id AND b.deleted = 0");
		$this->db->join("z_parameter_pengawasan_kelompok_temuan c", "a.kode_kelompok = c.kode AND c.kategori = 'INTERNAL' AND c.deleted = 0", "LEFT");
		$this->db->join("z_parameter_pengawasan_kelompok_temuan_sub d", "a.kode_kelompok = d.kode_kelompok AND a.kode_kelompok_sub = d.kode AND d.kategori = 'INTERNAL' AND d.deleted = 0", "LEFT");
		$this->db->join("z_parameter_pengawasan_kelompok_temuan_jenis e", "a.kode_kelompok = e.kode_kelompok AND a.kode_kelompok_sub = e.kode_sub_kelompok AND a.kode_kelompok_sub_jenis = e.kode AND e.kategori = 'INTERNAL' AND e.deleted = 0", "LEFT");
		$this->db->where("a.internal_tlhp_id", $internal_tlhp_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.nomor", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_temuan_kksa_list($internal_tlhp_id, $internal_tlhp_temuan_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_temuan_kksa");
		$this->db->where("internal_tlhp_id", $internal_tlhp_id);
		$this->db->where("internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
		$this->db->where("kategori", $kategori);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_rekomendasi_kksa_list($internal_tlhp_rekomendasi_id, $kategori)
	{
		$this->db->select("a.*, b.deskripsi", false);
		$this->db->from("z_audit_internal_tlhp_rekam_jejak a");
		$this->db->join("z_audit_internal_tlhp_temuan_kksa b","a.internal_tlhp_kksa_id = b.id","LEFT");
		$this->db->where("a.internal_tlhp_rekomendasi_id", $internal_tlhp_rekomendasi_id);
		$this->db->where("a.kategori", $kategori);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.internal_tlhp_kksa_id");
		$this->db->order_by("a.tanggal_awal");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_temuan_detail($internal_tlhp_temuan_id)
	{
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_temuan");
		$this->db->where("id", $internal_tlhp_temuan_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_list($internal_tlhp_id, $internal_tlhp_temuan_id)
	{
		$this->db->select("a.*, a.nilai as nilai_rekomendasi, b.judul as judul_temuan, b.nilai as nilai_temuan, d.kode as eselon_kode, d.nama as eselon_nama, e.nama as satker_nama, f.keterangan as kelompok_nama");
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp_temuan b", "a.internal_tlhp_temuan_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp c", "a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker x", "a.satker_id = x.satker_id AND c.id = x.internal_tlhp_id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee d", "a.eselon_id = d.id", "LEFT");
		$this->db->join("z_manajemen_auditee e", "a.satker_id = e.id", "LEFT");
		$this->db->join("z_parameter_pengawasan_kelompok_rekomendasi f", "a.kode_kelompok = f.kode AND f.kategori = 'INTERNAL' AND f.deleted = 0", "LEFT");
		$this->db->where("a.internal_tlhp_id", $internal_tlhp_id);
		if ($internal_tlhp_temuan_id != 'ALL')
		{
			$this->db->where("a.internal_tlhp_temuan_id", $internal_tlhp_temuan_id);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("a.nomor", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_rekomendasi_detail($id)
	{
		$this->db->select("a.*, a.nilai as nilai_rekomendasi, a.status as status_rekomendasi, b.judul as judul_temuan, b.nilai as nilai_temuan, b.status as status_temuan, c.nomor as nomor_lhp, c.judul as judul_lhp, c.tahun_audit, d.kode as eselon_kode, d.nama as eselon_nama, e.nama as satker_nama, e.inspektorat_id, f.keterangan as kelompok_nama");
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp_temuan b", "a.internal_tlhp_temuan_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp c", "a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker x", "a.satker_id = x.satker_id AND c.id = x.internal_tlhp_id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee d", "a.eselon_id = d.id", "LEFT");
		$this->db->join("z_manajemen_auditee e", "a.satker_id = e.id", "LEFT");
		$this->db->join("z_parameter_pengawasan_kelompok_rekomendasi f", "a.kode_kelompok = f.kode AND f.kategori = 'INTERNAL' AND f.deleted = 0", "LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.nomor", "ASC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_tindaklanjut_list($internal_tlhp_rekomendasi_id)
	{
		$this->db->select("a.*, b.rekomendasi_deskripsi, b.nilai as nilai_rekomendasi, c.judul as judul_temuan, c.nilai as nilai_temuan, e.nama as eselon_nama, f.nama as satker_nama, g.id as internal_tlhp_ba_id, g.status as internal_tlhp_ba_status, g.metode, g.file_pendukung as lampiran_ba");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b", "a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "b.eselon_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditee f", "b.satker_id = f.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_ba g", "a.internal_tlhp_ba_kode = g.kode AND g.deleted = 0", "LEFT");
		$this->db->where("a.internal_tlhp_rekomendasi_id", $internal_tlhp_rekomendasi_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tanggal", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_tindaklanjut_list_prev($internal_tlhp_rekomendasi_id, $internal_tlhp_tindaklanjut_id)
	{
		$this->db->select("a.*, b.rekomendasi_deskripsi, b.nilai as nilai_rekomendasi, c.judul as judul_temuan, c.nilai as nilai_temuan, e.nama as eselon_nama, f.nama as satker_nama, g.id as internal_tlhp_ba_id, g.status as internal_tlhp_ba_status");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b", "a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "b.eselon_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditee f", "b.satker_id = f.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_ba g", "a.internal_tlhp_ba_kode = g.kode AND g.deleted = 0", "LEFT");
		$this->db->where("a.internal_tlhp_rekomendasi_id", $internal_tlhp_rekomendasi_id);
		$this->db->where("a.id !=", $internal_tlhp_tindaklanjut_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tanggal", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_tindaklanjut_detail($internal_tlhp_tindaklanjut_id)
	{
		$this->db->select("a.*, b.rekomendasi_deskripsi, b.nilai as nilai_rekomendasi, c.judul as judul_temuan, c.nilai as nilai_temuan, e.nama as eselon_nama, f.nama as satker_nama, g.id as internal_tlhp_ba_id, g.status as internal_tlhp_ba_status");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b", "a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "b.eselon_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditee f", "b.satker_id = f.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_ba g", "a.internal_tlhp_ba_kode = g.kode AND g.deleted = 0", "LEFT");
		$this->db->where("a.id", $internal_tlhp_tindaklanjut_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_tindaklanjut_summary($internal_tlhp_rekomendasi_id)
	{
		$this->db->select("SUM(a.sesuai) as sesuai, SUM(a.belum_sesuai) as belum_sesuai, SUM(a.belum_tl) as belum_tl, SUM(a.tidak_dapat_tl) as tidak_dapat_tl");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b", "a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "b.eselon_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditee f", "b.satker_id = f.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp_ba g", "a.internal_tlhp_ba_kode = g.kode AND g.deleted = 0", "LEFT");
		$this->db->where("a.internal_tlhp_rekomendasi_id", $internal_tlhp_rekomendasi_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_tindaklanjut_komentar($internal_tlhp_tindaklanjut_id)
	{
		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b", "a.created_by = b.id", "LEFT");
		$this->db->join("z_manajemen_auditor c", "b.id = c.users_id AND c.users_id != 0", "LEFT");
		$this->db->where("a.tentang", "DETAIL TINDAKLANJUT INTERNAL");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $internal_tlhp_tindaklanjut_id);
		$this->db->order_by("a.created_on", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_surat_tugas_pemantauan($pelaksana_id)
	{
		$this->db->select("a.*, b.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b", "a.id = b.internal_id");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tipe_id", 4);
		$this->db->where("a.pelaksana_id", $pelaksana_id);
		$this->db->order_by("a.start_date", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_lampiran_list($kode, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", $kategori);
		$this->db->where("kode", $kode);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_lampiran_detail($lampiran_id)
	{
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_tindaklanjut_ba($satker_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("a.*, b.rekomendasi_deskripsi, b.nilai as nilai_rekomendasi, c.judul as judul_temuan, c.nilai as nilai_temuan, d.nomor as nomor_lhp, d.judul as judul_lhp, e.nama as eselon_nama, f.nama as satker_nama");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b", "a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker x", "d.id = x.internal_tlhp_id AND b.satker_id = x.satker_id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "b.eselon_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditee f", "b.satker_id = f.id", "LEFT");
		$this->db->where("DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.internal_tlhp_ba_kode", NULL);
		$this->db->where("a.status", 4);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.satker_id", $satker_id);
		$this->db->order_by("d.tahun_anggaran", "DESC");
		$this->db->order_by("c.id", "ASC");
		$this->db->order_by("b.id", "ASC");
		$this->db->order_by("a.tanggal", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_tindaklanjut_ba_list($internal_tlhp_ba_id, $internal_tlhp_id, $group)
	{
		$this->db->select("a.*, b.rekomendasi_deskripsi, b.nilai as nilai_rekomendasi, c.judul as judul_temuan, c.nilai as nilai_temuan, d.nomor as nomor_lhp, d.judul as judul_lhp, d.tahun_anggaran, e.nama as eselon_nama, f.nama as satker_nama");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_ba x", "a.internal_tlhp_ba_kode = x.kode AND x.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b", "a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker y", "d.id = y.internal_tlhp_id AND b.satker_id = y.satker_id AND y.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "b.eselon_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditee f", "b.satker_id = f.id", "LEFT");
		$this->db->where("x.id", $internal_tlhp_ba_id);
		if ($internal_tlhp_id != 'ALL')
		{
			$this->db->where("a.internal_tlhp_id", $internal_tlhp_id);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("d.tahun_anggaran", "DESC");
		$this->db->order_by("c.id", "ASC");
		$this->db->order_by("b.id", "ASC");
		$this->db->order_by("a.tanggal", "ASC");
		if ($group == true) {
			$this->db->group_by("a.internal_tlhp_id");
		} else {
			$this->db->group_by("a.id");
		}
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_tindaklanjut_rinci_detail($internal_tlhp_tindaklanjut_detail_id)
	{
		$this->db->select("a.*");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail a");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut b", "a.internal_tlhp_tindaklanjut_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.internal_tlhp_rekomendasi_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan d", "a.internal_tlhp_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp e", "a.internal_tlhp_id = e.id AND e.deleted = 0");
		$this->db->where("a.id", $internal_tlhp_tindaklanjut_detail_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penetapan_status_detail($internal_tlhp_tindaklanjut_id, $pengawasan_posisi_id)
	{
		$this->db->select("a.*");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail a");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut b", "a.internal_tlhp_tindaklanjut_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.internal_tlhp_rekomendasi_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan d", "a.internal_tlhp_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp e", "a.internal_tlhp_id = e.id AND e.deleted = 0");
		$this->db->where("a.internal_tlhp_tindaklanjut_id", $internal_tlhp_tindaklanjut_id);
		$this->db->where("a.pengawasan_posisi_id", $pengawasan_posisi_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_ba_detail($id)
	{
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_ba");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_ba_detail_ttd($id)
	{
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_ba_ttd");
		$this->db->where("internal_tlhp_ba_id", $id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_ba_detail_tindaklanjut($kode_ba)
	{
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut");
		$this->db->where("internal_tlhp_ba_kode", $kode_ba);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_ba_ttd($pegawai_id)
	{
		$this->db->select("b.*, h.nama as satker_nama, i.nama as eselon_nama");
		$this->db->from("z_audit_internal_tlhp_ba_ttd a");
		$this->db->join("z_audit_internal_tlhp_ba b","a.internal_tlhp_ba_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut c","b.kode = c.internal_tlhp_ba_kode AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker d","c.internal_tlhp_rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan e","c.internal_tlhp_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_internal_tlhp f","c.internal_tlhp_id = f.id AND f.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker g","c.internal_tlhp_id = g.internal_tlhp_id AND d.satker_id = g.satker_id AND g.deleted = 0");
		$this->db->join("z_manajemen_auditee h","d.satker_id = h.id AND h.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee i","d.eselon_id = i.id AND i.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor j","a.pegawai_id = j.id AND j.deleted = 0 AND j.users_id != 0");
		$this->db->where("j.id", $pegawai_id);
		$this->db->where("a.ttd", 0);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.tanggal","DESC");
		$this->db->group_by("a.internal_tlhp_ba_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_ba_ttd_list($internal_tlhp_ba_id, $pegawai_kategori, $tipe)
	{
		$this->db->select("a.*, j.signature");
		$this->db->from("z_audit_internal_tlhp_ba_ttd a");
		$this->db->join("z_audit_internal_tlhp_ba b","a.internal_tlhp_ba_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut c","b.kode = c.internal_tlhp_ba_kode AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker d","c.internal_tlhp_rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan e","c.internal_tlhp_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_internal_tlhp f","c.internal_tlhp_id = f.id AND f.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker g","c.internal_tlhp_id = g.internal_tlhp_id AND d.satker_id = g.satker_id AND g.deleted = 0");
		$this->db->join("z_manajemen_auditee h","d.satker_id = h.id AND h.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee i","d.eselon_id = i.id AND i.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor j","a.pegawai_id = j.id AND j.deleted = 0 AND j.users_id != 0","LEFT");
		$this->db->where("a.internal_tlhp_ba_id", $internal_tlhp_ba_id);
		if ($pegawai_kategori != 'ALL')
		{
			$this->db->where("a.pegawai_kategori", $pegawai_kategori);
		}
		if ($tipe != 'ALL')
		{
			$this->db->where("a.tipe", $tipe);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.pegawai_kategori","DESC");
		$this->db->order_by("a.id","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_ba_ttd_users($internal_tlhp_ba_ttd_id)
	{
		$this->db->select("a.*, b.signature", false);
		$this->db->from("z_audit_internal_tlhp_ba_ttd a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_tlhp_ba_ttd_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_tindaklanjut_status($status, $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->select("a.*, b.rekomendasi_deskripsi, b.nilai as rekomendasi_nilai, b.status as status_rekomendasi, c.judul as judul_temuan, c.nilai as temuan_nilai, d.nomor as lhp_nomor, d.tahun_audit, d.judul as lhp_judul, f.nama as satker_nama, g.nama as eselon_nama, g.kode as eselon_kode");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b","a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan c","a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp d","a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker e","b.satker_id = e.satker_id AND d.id = e.internal_tlhp_id AND e.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_ba x","a.internal_tlhp_ba_kode = x.kode AND x.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f","b.satker_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee g","f.esselon_id = g.id AND g.deleted = 0","LEFT");
		$this->db->where("a.deleted",0);
		if ($status != 'ALL')
		{
			if ($status == 'ALL-TL')
			{
				$this->db->where("a.status !=", 5);
			}
			else if ($status == 'BA-NONE')
			{
				$this->db->where("a.status", 4);
				$this->db->where("x.id", NULL);
			}
			else if ($status == 'BA-DRAFT')
			{
				$this->db->where("a.status", 4);
				$this->db->where("x.status", 0);
			}
			else if ($status == 'BA-FINAL')
			{
				$this->db->where("a.status", 4);
				$this->db->where("x.status", 1);
			}
			else
			{
				$this->db->where("a.status", $status);
			}
		}
		if ($tahun_awal != 'ALL' AND $tahun_akhir != 'ALL')
		{
			$this->db->where("d.tahun_audit >= '$tahun_awal' AND d.tahun_audit <= '$tahun_akhir'");
		}
		if ($inspektorat_id != 'ALL')
		{
			$this->db->where("f.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("f.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("b.satker_id", $satker_id);
		}
		$this->db->group_by("a.id");
		$this->db->order_by("a.tanggal","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, $status, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->distinct();
		$this->db->select("COUNT(*) as jumlah_rekomendasi");
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker d","a.satker_id = d.satker_id AND c.id = d.internal_tlhp_id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","a.satker_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun_awal != 'ALL' AND $tahun_akhir != 'ALL')
		{
			$this->db->where("c.tahun_audit >= '$tahun_awal' AND c.tahun_audit <= '$tahun_akhir'");
		}
		if ($status != 'ALL')
		{
			$this->db->where("a.status", $status);
		}
		if ($inspektorat_id != 'ALL')
		{
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("e.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("a.satker_id", $satker_id);
		}
		$result = $this->db->get()->row();
		if ($result)
		{
			return $result->jumlah_rekomendasi;
		}
		else
		{
			return 0;
		}
	}

	public function get_nilai_rekomendasi($tahun_awal, $tahun_akhir, $status, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->distinct();
		$this->db->select("SUM(a.nilai) as nilai_rekomendasi");
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker d","a.satker_id = d.satker_id AND c.id = d.internal_tlhp_id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","a.satker_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun_awal != 'ALL' AND $tahun_akhir != 'ALL')
		{
			$this->db->where("c.tahun_audit >= '$tahun_awal' AND c.tahun_audit <= '$tahun_akhir'");
		}
		if ($status != 'ALL')
		{
			$this->db->where("a.status", $status);
		}
		if ($inspektorat_id != 'ALL')
		{
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("e.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("a.satker_id", $satker_id);
		}
		$result = $this->db->get()->row();
		if ($result)
		{
			return $result->nilai_rekomendasi;
		}
		else
		{
			return 0;
		}
	}

	public function get_jumlah_lhp($tahun, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_lhp");
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","a.id = c.internal_tlhp_id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker d","a.id = d.internal_tlhp_id AND c.satker_id = d.satker_id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","c.satker_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun_audit", $tahun);
		if ($inspektorat_id != 'ALL')
		{
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("e.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("d.satker_id", $satker_id);
		}
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_jumlah_rekomendasi_status($tahun, $status, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi");
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker d","a.satker_id = d.satker_id AND c.id = d.internal_tlhp_id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","a.satker_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("c.tahun_audit", $tahun);
		if ($status != 'ALL')
		{
			if ($status == 'PENDING')
			{
				$this->db->where("a.status IN('2','3')");
			}
			else if ($status == 'DONE')
			{
				$this->db->where("a.status IN('1','4')");
			}
			else
			{
				$this->db->where("a.status", $status);
			}
		}
		if ($inspektorat_id != 'ALL')
		{
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("e.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("a.satker_id", $satker_id);
		}
		$this->db->group_by("c.tahun_audit");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_tindaklanjut_tim_pemantau($internal_id, $posisi_id, $users_id)
	{
		$this->db->select("a.*, b.eksternal_nama, b.eksternal_instansi, c.nomor as nomor_st, d.posisi_name as posisi", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b", "a.id = b.internal_id AND b.deleted = 0");
		$this->db->join("z_audit_internal_surat_tugas c", "a.id = c.internal_id");
		$this->db->join("z_parameter_pengawasan_posisi d", "b.posisi_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e", "b.auditor_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.id", $internal_id);
		if ($posisi_id != 'ALL') {
			$this->db->where("b.posisi_id", $posisi_id);
		}
		if ($users_id != 'ALL') {
			$this->db->where("e.users_id", $users_id);
		}
		$this->db->where("a.deleted", 0);
		$this->db->group_by("b.auditor_id");
		$this->db->order_by("d.posisi_sort");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_tindaklanjut_histori_review($internal_tlhp_tindaklanjut_id)
	{
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id AND b.deleted = 0 AND b.users_id != 0","LEFT");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.tentang", "REVIEW TINDAKLANJUT INTERNAL");
		$this->db->where("a.kode", $internal_tlhp_tindaklanjut_id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.created_on", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_tindaklanjut_histori_tl($internal_tlhp_tindaklanjut_id)
	{
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id AND b.deleted = 0 AND b.users_id != 0","LEFT");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.tentang", "TINDAKLANJUT INTERNAL");
		$this->db->where("a.kode", $internal_tlhp_tindaklanjut_id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.created_on", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	//Capaian Kinerja
	public function get_rekomendasi_jumlah_satker_sebelum($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("COUNT(distinct a.internal_tlhp_rekomendasi_id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b","a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp c", "a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan d", "a.internal_tlhp_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "b.eselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("b.eselon_id", $eselon_id);
		$this->db->where("c.tahun_audit >= '2005' AND c.tahun_audit < '$tahun'");
		$this->db->where("b.status IN ('1','4')");
		$this->db->order_by("a.tanggal","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_jumlah_satker_sebelum_result($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("a.*, b.kode as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_manajemen_auditee b", "a.eselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan e", "a.internal_tlhp_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut f", "a.id = f.internal_tlhp_rekomendasi_id AND f.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(f.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.eselon_id", $eselon_id);
		$this->db->where("d.tahun_audit >= '2005' AND d.tahun_audit < '$tahun'");
		$this->db->where("a.status IN ('1','4')");
		$this->db->group_by("a.id");
		$this->db->order_by("d.judul", "ASC");
		$this->db->order_by("e.judul", "ASC");
		$this->db->order_by("a.rekomendasi_deskripsi", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_rekomendasi_nilai_satker_sebelum($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("SUM(a.sesuai + a.tidak_dapat_tl) as nilai_rekomendasi", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b","a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp c", "a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan d", "a.internal_tlhp_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "b.eselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("b.eselon_id", $eselon_id);
		$this->db->where("c.tahun_audit >= '2005' AND c.tahun_audit < '$tahun'");
		$this->db->order_by("a.tanggal","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_jumlah_satker_notl_sesudah($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut b","a.id = b.internal_tlhp_rekomendasi_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal_tlhp c", "a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan d", "a.internal_tlhp_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.eselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.id", NULL);
		$this->db->where("a.eselon_id", $eselon_id);
		$this->db->where("c.tahun_audit", $tahun);
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_nilai_satker_notl_sesudah($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("SUM(a.nilai) as nilai_rekomendasi", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut b","a.id = b.internal_tlhp_rekomendasi_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal_tlhp c", "a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan d", "a.internal_tlhp_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.eselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.id", NULL);
		$this->db->where("a.eselon_id", $eselon_id);
		$this->db->where("c.tahun_audit", $tahun);
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_jumlah_satker_sesudah($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("COUNT(distinct a.internal_tlhp_rekomendasi_id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b","a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp c", "a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan d", "a.internal_tlhp_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "b.eselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.eselon_id", $eselon_id);
		$this->db->where("c.tahun_audit", $tahun);
		$this->db->order_by("a.tanggal","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_jumlah_satker_sesudah_result($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("a.*, b.kode as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_manajemen_auditee b", "a.eselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan e", "a.internal_tlhp_temuan_id = e.id AND e.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.eselon_id", $eselon_id);
		$this->db->where("d.tahun_audit", $tahun);
		$this->db->order_by("d.judul", "ASC");
		$this->db->order_by("e.judul", "ASC");
		$this->db->order_by("a.rekomendasi_deskripsi", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_rekomendasi_nilai_satker_sesudah($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("SUM(a.nilai) as nilai_rekomendasi", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp c", "a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan d", "a.internal_tlhp_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.eselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.eselon_id", $eselon_id);
		$this->db->where("c.tahun_audit", $tahun);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_jumlah_satker_sesudah2($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("COUNT(distinct a.internal_tlhp_rekomendasi_id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker b","a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp c", "a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan d", "a.internal_tlhp_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "b.eselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("b.eselon_id", $eselon_id);
		$this->db->where("c.tahun_audit", $tahun);
		$this->db->where("b.status IN ('1','4')");
		$this->db->order_by("a.tanggal","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_jumlah_satker_sesudah2_result($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("a.*, b.kode as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_manajemen_auditee b", "a.eselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_internal_tlhp d", "a.internal_tlhp_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan e", "a.internal_tlhp_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut g", "a.id = g.internal_tlhp_rekomendasi_id AND g.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(g.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.eselon_id", $eselon_id);
		$this->db->where("d.tahun_audit", $tahun);
		$this->db->where("a.status IN ('1','4')");
		$this->db->group_by("a.id");
		$this->db->order_by("d.judul", "ASC");
		$this->db->order_by("e.judul", "ASC");
		$this->db->order_by("a.rekomendasi_deskripsi", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_rekomendasi_nilai_satker_sesudah2($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir)
	{
		$result = $this->db->query("SELECT SUM(x.sesuai + x.tidak_dapat_tl) AS nilai_rekomendasi FROM (SELECT b.sesuai, b.tidak_dapat_tl FROM z_audit_internal_tlhp_tindaklanjut a JOIN z_audit_internal_tlhp_rekomendasi_satker b ON a.internal_tlhp_rekomendasi_id = b.id AND b.deleted = 0 JOIN z_audit_internal_tlhp c ON a.internal_tlhp_id = c.id AND c.deleted = 0 JOIN z_audit_internal_tlhp_temuan d ON a.internal_tlhp_temuan_id = d.id AND d.deleted = 0 LEFT JOIN z_manajemen_auditee e ON b.eselon_id = e.id WHERE a.deleted = 0 AND DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND b.eselon_id = '$eselon_id' AND c.tahun_audit = '$tahun' GROUP BY a.internal_tlhp_rekomendasi_id) as x")->row();

		return $result;
	}

	public function get_rekomendasi_nilai_satker_1persen($tahun, $eselon_id)
	{
		$this->db->select("SUM(a.nilai) as nilai", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp b", "a.internal_tlhp_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_manajemen_auditee f", "a.eselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.tahun_audit", $tahun);
		$this->db->where("a.eselon_id", $eselon_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_parameter_capaian_1persen($tahun, $eselon_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_capaian_1persen");
		$this->db->where("deleted", 0);
		$this->db->where("eselon_id", $eselon_id);
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_parameter_capaian_kinerja($tahun, $eselon_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tlhp_capaian_kinerja");
		$this->db->where("deleted", 0);
		$this->db->where("eselon_id", $eselon_id);
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_apip_all($tahun, $internal_tlhp_id, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai) as sesuai, SUM(a.belum_sesuai) as belum_sesuai, SUM(a.belum_tl) as belum_tl, SUM(a.tidak_dapat_tl) as tidak_dapat_tl", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp b", "a.internal_tlhp_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.satker_id = e.id", "LEFT");
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		if ($internal_tlhp_id != 'ALL')
		{
			$this->db->where("b.id", $internal_tlhp_id);
		}
		if ($inspektorat_id != 'ALL')
		{
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("e.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("e.id", $satker_id);
		}
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_apip_status($tahun, $internal_tlhp_id, $inspektorat_id, $eselon_id, $satker_id, $status)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp b", "a.internal_tlhp_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_temuan c", "a.internal_tlhp_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.satker_id = e.id", "LEFT");
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		if ($internal_tlhp_id != 'ALL')
		{
			$this->db->where("b.id", $internal_tlhp_id);
		}
		if ($inspektorat_id != 'ALL')
		{
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("e.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("e.id", $satker_id);
		}
		if ($status != 'ALL')
		{
			$this->db->where("a.status", $status);
		}
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_tindaklanjut_penyetoran($internal_tlhp_tindaklanjut_id)
	{
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_penyetoran");
		$this->db->where("internal_tlhp_tindaklanjut_id", $internal_tlhp_tindaklanjut_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_tindaklanjut_penyetoran_lampiran($lampiran_id)
	{
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_tindaklanjut_penyetoran_bukti($internal_tlhp_tindaklanjut_id)
	{
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_penyetoran");
		$this->db->where("internal_tlhp_tindaklanjut_id", $internal_tlhp_tindaklanjut_id);
		$this->db->where("bukti_dukung", 0);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_tindaklanjut_penyetoran_detail($penyetoran_id)
	{
		$this->db->select("*");
		$this->db->from("z_audit_internal_tlhp_tindaklanjut_penyetoran");
		$this->db->where("id", $penyetoran_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_jawaban_60_hari($internal_tlhp_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut b", "a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_tlhp_satker c", "a.id = c.internal_tlhp_id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tanggal_expired !=", null);
		$this->db->where("a.id", $internal_tlhp_id);
		$this->db->where("b.id", null);
		$result = $this->db->get()->row();
		return $result;
	}
}
