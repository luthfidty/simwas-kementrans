<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit_eksternal_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_audit_eksternal';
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

	public function cek_satker($satker_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditee");
		$this->db->where("id", $satker_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_nilai_temuan($satker_id)
	{
		$this->db->distinct();
		$this->db->select("a.*, SUM(a.nilai) as nilai_temuan", false);
		$this->db->from("z_audit_eksternal_temuan a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
		$this->db->join("z_audit_eksternal_satker c","a.id = c.temuan_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($satker_id != 'ALL')
		{
			$this->db->where("c.satker_id", $satker_id);
		}
		$this->db->group_by("a.id");
		$this->db->order_by("nilai_temuan","DESC");
		$this->db->limit(5);
		$temuan_all = $this->db->get()->result();
		return $temuan_all;
	}

	public function get_lhp_rekomendasi($unit, $satker_id)
	{
		$this->db->select("a.*, b.judul, b.id as eksternal_id, b.tahun_audit, c.nama as satker, d.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditee c","a.satker_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","c.esselon_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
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
		if ($unit != 'OBRIK')
		{
			$this->db->group_by("b.id");
			$this->db->group_by("a.satker_id");
		}
		else
		{
			$this->db->group_by("b.id");
		}
		$records = $this->db->get()->result();
		return $records;
	}

	public function get_jumlah_rekomendasi($unit, $tahun_awal, $tahun_akhir, $status, $inspektorat_id, $eselon_id, $satker_id)
	{
		// Hitung ID unik dari tabel induk rekomendasi (b.id)
		$this->db->select("COUNT(DISTINCT b.id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal_rekomendasi b", "a.rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal d", "a.eksternal_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.satker_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id", "LEFT");
		$this->db->where("a.deleted", 0);

		if ($tahun_awal != '' && $tahun_akhir != '') {
			$this->db->where("d.tahun_audit >= '$tahun_awal' AND d.tahun_audit <= '$tahun_akhir'");
		}
		if ($status != 'ALL') {
			if ($status == 1) {
				$this->db->where("b.status IN ('0','1')"); // Menggunakan b.status (tabel induk)
			} else {
				$this->db->where("b.status", $status);     // Menggunakan b.status (tabel induk)
			}
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL') {
			$this->db->where("a.satker_id", $satker_id);
		}

		$result = $this->db->get()->row();
		return $result ? $result->jumlah_rekomendasi : 0;
	}

	public function get_nilai_rekomendasi($unit, $tahun_awal, $tahun_akhir, $status, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->distinct();
		$this->db->select("SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai_itjen) as nilai_sesuai_itjen, SUM(a.belum_sesuai_itjen) as nilai_belum_sesuai_itjen, SUM(a.belum_tl_itjen) as nilai_belum_tl_itjen, SUM(a.tidak_dapat_tl_itjen) as nilai_tidak_dapat_tl_itjen");
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal d","a.eksternal_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun_awal != '' AND $tahun_akhir != '')
		{
			$this->db->where("d.tahun_audit >= '$tahun_awal' AND d.tahun_audit <= '$tahun_akhir'");
		}
		// if ($status != 'ALL')
		// {
		// 	if ($status == 1)
		// 	{
		// 		$this->db->where("a.status IN ('0','1')");
		// 	}
		// 	else
		// 	{
		// 		$this->db->where("a.status", $status);
		// 	}
		// }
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
			if ($status == '2') {
				return $result->nilai_belum_sesuai_itjen;
			} else if ($status == '3') {
				return $result->nilai_tidak_dapat_tl_itjen;
			} else if ($status == '4') {
				return $result->nilai_sesuai_itjen;
			} else if ($status == '0' || $status == '1') {
				return $result->nilai_belum_tl_itjen;
			} else {
				return $result->nilai_rekomendasi;
			}
		}
		else
		{
			return 0;
		}
	}

	public function get_tindaklanjut($status, $satker_id, $unit)
	{
		$this->db->select("a.*, b.rekomendasi_deskripsi, b.nilai as rekomendasi_nilai, c.judul as temuan_deskripsi, c.nilai as temuan_nilai, d.nama as obrik, e.nama as eselon1, e.kode as eselon1_kode, g.nama as status_label, g.class_label, x.judul as lhp_judul");
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b","a.rekomendasi_satker_id = b.id","LEFT");
		$this->db->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","b.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->join("z_parameter_tlhp_status_pengajuan g","a.status = g.status AND g.kategori = 'EKSTERNAL' AND g.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal x","a.eksternal_id = x.id","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("b.deleted",0);
		$this->db->where("c.deleted",0);
		if ($status == 5 || $status == 10)
		{
			$this->db->where("a.status IN ('5','10')");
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
		$this->db->order_by("a.eksternal_temuan_id","DESC");
		$this->db->order_by("a.rekomendasi_satker_id","DESC");
		$this->db->order_by("a.tanggal","DESC");
		$tindaklanjut = $this->db->get()->result();
		return $tindaklanjut;
	}

	public function get_tindaklanjut_status($status, $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, $unit)
	{
		$this->db->select("a.*, b.rekomendasi_deskripsi, b.nilai as rekomendasi_nilai, c.judul as temuan_deskripsi, c.nilai as temuan_nilai, d.judul as lhp_judul, e.nama as obrik, f.nama as eselon1, f.kode as eselon1_kode, g.nama as status_label, g.class_label");
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b","a.rekomendasi_satker_id = b.id","LEFT");
		$this->db->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT");
		$this->db->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","b.satker_id = e.id","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT");
		$this->db->join("z_parameter_tlhp_status_pengajuan g","a.status = g.status AND g.kategori = 'EKSTERNAL' AND g.deleted = 0","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("b.deleted",0);
		$this->db->where("c.deleted",0);
		$this->db->where("d.deleted",0);
		if ($status != 'ALL')
		{
			if ($status == 'ALL-TL')
			{
				$this->db->where("a.status !=", 11);
			}
			else
			{
				$this->db->where("a.status",$status);
			}
		}
		if ($tahun_awal != '' AND $tahun_akhir != '')
		{
			$this->db->where("d.tahun_audit >= '$tahun_awal' AND d.tahun_audit <= '$tahun_akhir'");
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
			$this->db->where("b.satker_id", $satker_id);
			// if ($unit == 'OBRIK')
			// {
			// 	$this->db->where("b.satker_id", $satker_id);
			// }
			// else if ($unit == 'IR')
			// {
			// 	$this->db->where("e.inspektorat_id", $satker_id);
			// }
			// else if ($unit == 'ESELON1')
			// {
			// 	$this->db->where("e.esselon_id", $satker_id);
			// }
		}
		$this->db->group_by("a.id");
		$this->db->order_by("a.tanggal","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_tindaklanjut_status_group($tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, $unit)
	{
		$this->db->select("COUNT(a.id) as jumlah, a.status, g.nama as status_label");
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b","a.rekomendasi_satker_id = b.id","LEFT");
		$this->db->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT");
		$this->db->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","b.satker_id = e.id","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT");
		$this->db->join("z_parameter_tlhp_status_pengajuan g","a.status = g.status AND g.kategori = 'EKSTERNAL' AND g.deleted = 0","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("b.deleted",0);
		$this->db->where("c.deleted",0);
		$this->db->where("d.deleted",0);
		if ($tahun_awal != '' AND $tahun_akhir != '')
		{
			$this->db->where("d.tahun_audit >= '$tahun_awal' AND d.tahun_audit <= '$tahun_akhir'");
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
			$this->db->where("b.satker_id", $satker_id);
			// if ($unit == 'OBRIK')
			// {
			// 	$this->db->where("b.satker_id", $satker_id);
			// }
			// else if ($unit == 'IR')
			// {
			// 	$this->db->where("e.inspektorat_id", $satker_id);
			// }
			// else if ($unit == 'ESELON1')
			// {
			// 	$this->db->where("e.esselon_id", $satker_id);
			// }
		}
		$this->db->group_by("a.status");
		$result = $this->db->get()->result();
		return $result;
	}

	// Get Rekomendasi Tampilan Dashboard Rekap Data Kementerian
	public function get_jumlah_rekomendasi_status($tahun, $status, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai_itjen) as sesuai_itjen, SUM(a.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(a.belum_tl_itjen) as belum_tl_itjen, SUM(a.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(a.sesuai_bpk) as sesuai_bpk, SUM(a.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(a.belum_tl_bpk) as belum_tl_bpk, SUM(a.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal d","a.eksternal_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("d.tahun_audit", $tahun);
		if ($status != 'ALL')
		{
			if ($status == 'PENDING')
			{
				$this->db->where("a.status IN('0','1','2')");
			}
			else if ($status == 'DONE')
			{
				$this->db->where("a.status IN('3','4')");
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
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_nilai_rekomendasi_status($tahun, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->select("SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai_itjen) as sesuai_itjen, SUM(a.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(a.belum_tl_itjen) as belum_tl_itjen, SUM(a.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(a.sesuai_bpk) as sesuai_bpk, SUM(a.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(a.belum_tl_bpk) as belum_tl_bpk, SUM(a.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal d","a.eksternal_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("d.tahun_audit", $tahun);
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
		return $result;
	}

	// Get LHP Tampilan Dashboard Rekap Data Kementerian
	public function get_jumlah_lhp($tahun, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi");
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d","a.id = d.eksternal_id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","d.satker_id = e.id","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT");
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


	//Capaian Kinerja
	public function get_rekomendasi_jumlah_satker_sebelum($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		$this->db->select("COUNT(distinct a.rekomendasi_satker_id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b","a.rekomendasi_satker_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan d", "a.eksternal_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi e", "a.rekomendasi_id = e.id AND e.deleted = 0");
		$this->db->join("z_manajemen_auditee f", "b.esselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("b.esselon_id", $eselon_id);
		$this->db->where("c.tahun_audit >= '2005' AND c.tahun_audit < '$tahun'");
		if ($status == '1')
		{
			$this->db->where("b.status_bpk IN ('3','4')");
		}
		else
		{
			$this->db->where("b.status IN ('3','4')");
		}
		if ($lhp_id != 'ALL')
		{
			$this->db->where("c.id", $lhp_id);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where("c.id NOT IN $where_eksternal_id");
		}
		$this->db->order_by("a.tanggal","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_jumlah_satker_sebelum_result($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		$this->db->select("a.*, b.kode as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.nomor_laporan as nomor_laporan, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b", "a.esselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_eksternal d", "a.eksternal_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan e", "a.eksternal_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi f", "a.rekomendasi_id = f.id AND f.deleted = 0");
		$this->db->join("z_audit_eksternal_tindak_lanjut g", "a.id = g.rekomendasi_satker_id AND g.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(g.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.esselon_id", $eselon_id);
		$this->db->where("d.tahun_audit >= '2005' AND d.tahun_audit < '$tahun'");
		if ($status == '1')
		{
			$this->db->where("a.status_bpk IN ('3','4')");
		}
		else
		{
			$this->db->where("a.status IN ('3','4')");
		}
		if ($lhp_id != 'ALL')
		{
			$this->db->where("d.id", $lhp_id);
		}
		if ($eksternal_id != '')
		{
			if (count($eksternal_id) > 0)
			{
				$this->db->where("d.id NOT IN $where_eksternal_id");
			}
		}
		$this->db->group_by("a.rekomendasi_id");
		$this->db->order_by("d.judul", "ASC");
		$this->db->order_by("e.judul", "ASC");
		$this->db->order_by("a.rekomendasi_deskripsi", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_rekomendasi_nilai_satker_sebelum($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		if ($status == '1')
		{
			$this->db->select("SUM(a.sesuai_bpk + a.tidak_dapat_tl_bpk) as nilai_rekomendasi", false);
		}
		else
		{
			$this->db->select("SUM(a.sesuai_itjen + a.tidak_dapat_tl_itjen) as nilai_rekomendasi", false);
		}
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b","a.rekomendasi_satker_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan d", "a.eksternal_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi e", "a.rekomendasi_id = e.id AND e.deleted = 0");
		$this->db->join("z_manajemen_auditee f", "b.esselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("b.esselon_id", $eselon_id);
		$this->db->where("c.tahun_audit >= '2005' AND c.tahun_audit < '$tahun'");
		if ($lhp_id != 'ALL')
		{
			$this->db->where("c.id", $lhp_id);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where("c.id NOT IN $where_eksternal_id");
		}
		$this->db->order_by("a.tanggal","DESC");
		$result = $this->db->get()->row();
		return $result;

		// if (count($eksternal_id) > 0)
		// {
		// 	$where = "AND c.id NOT IN ".$where_eksternal_id;
		// }

		// $result = $this->db->query("SELECT SUM(x.sesuai_itjen + x.tidak_dapat_tl_itjen) AS nilai_rekomendasi FROM (SELECT b.sesuai_itjen, b.tidak_dapat_tl_itjen FROM z_audit_eksternal_tindak_lanjut a JOIN z_audit_eksternal_satker_rekomendasi b ON a.rekomendasi_satker_id = b.id AND b.deleted = 0 JOIN z_audit_eksternal c ON a.eksternal_id = c.id AND c.deleted = 0 JOIN z_audit_eksternal_temuan d ON a.eksternal_temuan_id = d.id AND d.deleted = 0 JOIN z_audit_eksternal_rekomendasi e ON a.rekomendasi_id = e.id AND e.deleted = 0 LEFT JOIN z_manajemen_auditee f ON b.esselon_id = f.id WHERE a.deleted = 0 AND DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND b.esselon_id = '$eselon_id' AND c.tahun_audit >= '2005' AND c.tahun_audit < '$tahun' $where GROUP BY a.rekomendasi_satker_id) as x")->row();
		// return $result;
	}

	public function get_rekomendasi_jumlah_satker_sesudah($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		$this->db->select("COUNT(a.id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.esselon_id", $eselon_id);
		$this->db->where("b.tahun_audit", $tahun);
		// $this->db->where("b.status IN ('0','2')");
		if ($lhp_id != 'ALL')
		{
			$this->db->where("b.id", $lhp_id);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where("b.id NOT IN $where_eksternal_id");
		}
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_jumlah_satker_sesudah_result($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		$this->db->select("a.*, b.kode as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.nomor_laporan as nomor_laporan, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b", "a.esselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_eksternal d", "a.eksternal_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan e", "a.eksternal_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi f", "a.rekomendasi_id = f.id AND f.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.esselon_id", $eselon_id);
		$this->db->where("d.tahun_audit", $tahun);
		if ($lhp_id != 'ALL')
		{
			$this->db->where("d.id", $lhp_id);
		}
		if ($eksternal_id != '')
		{
			if (count($eksternal_id) > 0)
			{
				$this->db->where("d.id NOT IN $where_eksternal_id");
			}
		}
		// $this->db->group_by("a.rekomendasi_id");
		$this->db->order_by("d.judul", "ASC");
		$this->db->order_by("e.judul", "ASC");
		$this->db->order_by("a.rekomendasi_deskripsi", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_rekomendasi_nilai_satker_sesudah($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		$this->db->select("SUM(a.nilai) as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan d", "a.eksternal_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi e", "a.rekomendasi_id = e.id AND e.deleted = 0");
		$this->db->join("z_manajemen_auditee f", "a.esselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.esselon_id", $eselon_id);
		$this->db->where("c.tahun_audit", $tahun);
		// $this->db->where("a.status IN ('0','2')");
		if ($lhp_id != 'ALL')
		{
			$this->db->where("c.id", $lhp_id);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where("c.id NOT IN $where_eksternal_id");
		}
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_jumlah_satker_sesudah2($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		$this->db->select("COUNT(distinct a.rekomendasi_satker_id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_eksternal_tindak_lanjut a");
		$this->db->join("z_audit_eksternal_satker_rekomendasi b","a.rekomendasi_satker_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan d", "a.eksternal_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi e", "a.rekomendasi_id = e.id AND e.deleted = 0");
		$this->db->join("z_manajemen_auditee f", "b.esselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("b.esselon_id", $eselon_id);
		$this->db->where("c.tahun_audit", $tahun);
		if ($status == '1')
		{
			$this->db->where("b.status_bpk IN ('3','4')");
		}
		else
		{
			$this->db->where("b.status IN ('3','4')");
		}
		if ($lhp_id != 'ALL')
		{
			$this->db->where("c.id", $lhp_id);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where("c.id NOT IN $where_eksternal_id");
		}
		$this->db->order_by("a.tanggal","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_jumlah_satker_sesudah2_result($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		$this->db->select("a.*, b.kode as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.nomor_laporan as nomor_laporan, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b", "a.esselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_eksternal d", "a.eksternal_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan e", "a.eksternal_temuan_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi f", "a.rekomendasi_id = f.id AND f.deleted = 0");
		$this->db->join("z_audit_eksternal_tindak_lanjut g", "a.id = g.rekomendasi_satker_id AND g.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(g.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.esselon_id", $eselon_id);
		$this->db->where("d.tahun_audit", $tahun);
		if ($status == '1')
		{
			$this->db->where("a.status_bpk IN ('3','4')");
		}
		else
		{
			$this->db->where("a.status IN ('3','4')");
		}
		if ($lhp_id != 'ALL')
		{
			$this->db->where("d.id", $lhp_id);
		}
		if ($eksternal_id != '')
		{
			if (count($eksternal_id) > 0)
			{
				$this->db->where("d.id NOT IN $where_eksternal_id");
			}
		}
		$this->db->group_by("a.rekomendasi_id");
		$this->db->order_by("d.judul", "ASC");
		$this->db->order_by("e.judul", "ASC");
		$this->db->order_by("a.rekomendasi_deskripsi", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_rekomendasi_nilai_satker_sesudah2($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		// $this->db->select("SUM(a.sesuai_itjen + a.tidak_dapat_tl_itjen) as nilai_rekomendasi", false);
		// $this->db->from("z_audit_eksternal_tindak_lanjut a");
		// $this->db->join("z_audit_eksternal_satker_rekomendasi b","a.rekomendasi_satker_id = b.id AND b.deleted = 0");
		// $this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
		// $this->db->join("z_audit_eksternal_temuan d", "a.eksternal_temuan_id = d.id AND d.deleted = 0");
		// $this->db->join("z_audit_eksternal_rekomendasi e", "a.rekomendasi_id = e.id AND e.deleted = 0");
		// $this->db->join("z_manajemen_auditee f", "b.esselon_id = f.id","LEFT");
		// $this->db->where("a.deleted", 0);
		// $this->db->where("DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		// $this->db->where("b.esselon_id", $eselon_id);
		// $this->db->where("c.tahun_audit", $tahun);
		// if (count($eksternal_id) > 0)
		// {
		// 	$this->db->where("c.id NOT IN $where_eksternal_id");
		// }
		// $this->db->order_by("a.tanggal","DESC");
		// $result = $this->db->get()->row();
		// return $result;


		if (count($eksternal_id) > 0)
		{
			if ($lhp_id != 'ALL')
			{
				$where = "AND c.id = ".$lhp_id." AND c.id NOT IN ".$where_eksternal_id;
			}
			else
			{
				$where = "AND c.id NOT IN ".$where_eksternal_id;
			}
		}
		else
		{
			if ($lhp_id != 'ALL')
			{
				$where = "AND c.id = ".$lhp_id;
			}
		}

		if ($status == '1')
		{
			$result = $this->db->query("SELECT SUM(x.sesuai_bpk + x.tidak_dapat_tl_bpk) AS nilai_rekomendasi FROM (SELECT b.sesuai_bpk, b.tidak_dapat_tl_bpk FROM z_audit_eksternal_tindak_lanjut a JOIN z_audit_eksternal_satker_rekomendasi b ON a.rekomendasi_satker_id = b.id AND b.deleted = 0 JOIN z_audit_eksternal c ON a.eksternal_id = c.id AND c.deleted = 0 JOIN z_audit_eksternal_temuan d ON a.eksternal_temuan_id = d.id AND d.deleted = 0 JOIN z_audit_eksternal_rekomendasi e ON a.rekomendasi_id = e.id AND e.deleted = 0 LEFT JOIN z_manajemen_auditee f ON b.esselon_id = f.id WHERE a.deleted = 0 AND DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND b.esselon_id = '$eselon_id' AND c.tahun_audit = '$tahun' $where GROUP BY a.rekomendasi_satker_id) as x")->row();
		}
		else
		{
			$result = $this->db->query("SELECT SUM(x.sesuai_itjen + x.tidak_dapat_tl_itjen) AS nilai_rekomendasi FROM (SELECT b.sesuai_itjen, b.tidak_dapat_tl_itjen FROM z_audit_eksternal_tindak_lanjut a JOIN z_audit_eksternal_satker_rekomendasi b ON a.rekomendasi_satker_id = b.id AND b.deleted = 0 JOIN z_audit_eksternal c ON a.eksternal_id = c.id AND c.deleted = 0 JOIN z_audit_eksternal_temuan d ON a.eksternal_temuan_id = d.id AND d.deleted = 0 JOIN z_audit_eksternal_rekomendasi e ON a.rekomendasi_id = e.id AND e.deleted = 0 LEFT JOIN z_manajemen_auditee f ON b.esselon_id = f.id WHERE a.deleted = 0 AND DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND b.esselon_id = '$eselon_id' AND c.tahun_audit = '$tahun' $where GROUP BY a.rekomendasi_satker_id) as x")->row();
		}

		return $result;
	}

	public function get_rekomendasi_jumlah_satker_notl_sesudah($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal_tindak_lanjut b","a.id = b.rekomendasi_satker_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan d", "a.eksternal_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi e", "a.rekomendasi_id = e.id AND e.deleted = 0");
		$this->db->join("z_manajemen_auditee f", "a.esselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.id", NULL);
		$this->db->where("a.esselon_id", $eselon_id);
		$this->db->where("c.tahun_audit", $tahun);
		// $this->db->where("a.status IN ('0','2')");
		if ($lhp_id != 'ALL')
		{
			$this->db->where("c.id", $lhp_id);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where("c.id NOT IN $where_eksternal_id");
		}
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_nilai_satker_notl_sesudah($tahun, $eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id)
	{
		$this->db->select("SUM(a.nilai) as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal_tindak_lanjut b","a.id = b.rekomendasi_satker_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan d", "a.eksternal_temuan_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi e", "a.rekomendasi_id = e.id AND e.deleted = 0");
		$this->db->join("z_manajemen_auditee f", "a.esselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.id", NULL);
		$this->db->where("a.esselon_id", $eselon_id);
		$this->db->where("c.tahun_audit", $tahun);
		// $this->db->where("a.status IN ('0','2')");
		if ($lhp_id != 'ALL')
		{
			$this->db->where("c.id", $lhp_id);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where("c.id NOT IN $where_eksternal_id");
		}
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_parameter_capaian_kinerja($tahun, $eselon_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_capaian_kinerja");
		$this->db->where("deleted", 0);
		$this->db->where("eselon_id", $eselon_id);
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_parameter_capaian_1persen($tahun, $eselon_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_capaian_1persen");
		$this->db->where("deleted", 0);
		$this->db->where("eselon_id", $eselon_id);
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->row();
		return $result;
	}

	// REPORT TAHUNAN & LHP
	public function get_rekomendasi_kementerian_all($tahun, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai_itjen) as sesuai_itjen, SUM(a.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(a.belum_tl_itjen) as belum_tl_itjen, SUM(a.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(a.sesuai_bpk) as sesuai_bpk, SUM(a.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(a.belum_tl_bpk) as belum_tl_bpk, SUM(a.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.satker_id = e.id", "LEFT");
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("b.id", $eksternal_id);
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

	public function get_rekomendasi_kementerian_jumlah($tahun, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_eksternal_rekomendasi a");
		$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.rekomendasi_id","LEFT");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id", "LEFT");
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("b.id", $eksternal_id);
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

	public function get_rekomendasi_kementerian_status($tahun, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id, $penetapan, $status)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_eksternal_rekomendasi a");
		$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.rekomendasi_id","LEFT");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id", "LEFT");
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("b.id", $eksternal_id);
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
			if ($penetapan == 'BPK')
			{
				$this->db->where("a.status_bpk", $status);
			}
			else
			{
				$this->db->where("a.status", $status);
			}
		}
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_apip_all($tahun, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai_itjen) as sesuai_itjen, SUM(a.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(a.belum_tl_itjen) as belum_tl_itjen, SUM(a.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(a.sesuai_bpk) as sesuai_bpk, SUM(a.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(a.belum_tl_bpk) as belum_tl_bpk, SUM(a.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.satker_id = e.id", "LEFT");
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("b.id", $eksternal_id);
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

	public function get_rekomendasi_apip_status($tahun, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id, $penetapan, $status)
	{
		$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.satker_id = e.id", "LEFT");
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("b.id", $eksternal_id);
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
			if ($penetapan == 'BPK')
			{
				$this->db->where("a.status_bpk", $status);
			}
			else
			{
				$this->db->where("a.status", $status);
			}
		}
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_rekomendasi_nilai_satker_1persen($tahun, $eselon_id, $eksternal_id)
	{
		$this->db->select("SUM(a.nilai_tgr + a.nilai_nontgr) as nilai", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "a.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.esselon_id", $eselon_id);
		if ($eksternal_id != '')
		{
			$this->db->where("b.id", $eksternal_id);
		}
		$result = $this->db->get()->row();
		return $result;
	}

	// Daftar LHP Pemantauan
	public function get_eksternal($tahun_audit, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_tl2, $status, $status_bpk, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("a.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_tl2 != 'ALL') {
			if ($status_tl2 == 'DONE') {
				$this->db->where("x.status", 11);
			} else {
				$this->db->where("x.status != ", 11);
			}
		}
		if ($status != 'ALL') {
			$this->db->where("d.status", $status);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("d.status_bpk", $status_bpk);
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.tahun_audit", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_eksternal_temuan($tahun_audit, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id, $status_by, $status_tl, $status_tl2, $status, $status_bpk, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("b.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			} else if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
				$this->db->where("e.esselon_id", $cek_auditee);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_tl2 != 'ALL') {
			if ($status_tl2 == 'DONE') {
				$this->db->where("x.status", 11);
			} else {
				$this->db->where("x.status != ", 11);
			}
		}
		if ($status != 'ALL') {
			$this->db->where("d.status", $status);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("d.status_bpk", $status_bpk);
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("b.nomor_laporan", "ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_eksternal_rekomendasi($tahun_audit, $eksternal_id, $eksternal_temuan_id, $inspektorat_id, $eselon_id, $satker_id, $status_by, $status_tl, $status_tl2, $status, $status_bpk, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("c.*, c.status as status_itjen, c.status_bpk, SUM(distinct d.nilai) as nilai_rekomendasi, SUM(distinct d.sesuai_itjen) as sesuai_itjen, SUM(distinct d.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(distinct d.belum_tl_itjen) as belum_tl_itjen, SUM(distinct d.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(distinct d.sesuai_bpk) as sesuai_bpk, SUM(distinct d.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(distinct d.belum_tl_bpk) as belum_tl_bpk, SUM(distinct d.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($eksternal_temuan_id != 'ALL') {
			$this->db->where("b.id", $eksternal_temuan_id);
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			} else if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
				$this->db->where("e.esselon_id", $cek_auditee);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_tl2 != 'ALL') {
			if ($status_tl2 == 'DONE') {
				$this->db->where("x.status", 11);
			} else {
				$this->db->where("x.status != ", 11);
			}
		}
		if ($status != 'ALL') {
			$this->db->where("d.status", $status);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("d.status_bpk", $status_bpk);
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("d.nomor", "ASC");
		$this->db->group_by("d.rekomendasi_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_eksternal_eselon($tahun_audit, $eksternal_id, $eksternal_temuan_id, $eksternal_rekomendasi_id, $inspektorat_id, $eselon_id, $satker_id, $status_by, $status_tl, $status_tl2, $status, $status_bpk, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("d.status as status_itjen, d.status_bpk, SUM(distinct d.nilai) as nilai_rekomendasi, SUM(distinct d.sesuai_itjen) as sesuai_itjen, SUM(distinct d.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(distinct d.belum_tl_itjen) as belum_tl_itjen, SUM(distinct d.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(distinct d.sesuai_bpk) as sesuai_bpk, SUM(distinct d.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(distinct d.belum_tl_bpk) as belum_tl_bpk, SUM(distinct d.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk, f.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($eksternal_temuan_id != 'ALL') {
			$this->db->where("b.id", $eksternal_temuan_id);
		}
		if ($eksternal_rekomendasi_id != 'ALL') {
			$this->db->where("c.id", $eksternal_rekomendasi_id);
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			} else if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
				$this->db->where("e.esselon_id", $cek_auditee);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_tl2 != 'ALL') {
			if ($status_tl2 == 'DONE') {
				$this->db->where("x.status", 11);
			} else {
				$this->db->where("x.status != ", 11);
			}
		}
		if ($status != 'ALL') {
			$this->db->where("d.status", $status);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("d.status_bpk", $status_bpk);
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("f.kode", "ASC");
		$this->db->group_by("f.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_eksternal_satker($tahun_audit, $eksternal_id, $eksternal_temuan_id, $eksternal_rekomendasi_id, $eselon_id, $satker_id, $status_by)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("c.status as status_itjen, c.status_bpk, SUM(d.nilai) as nilai_rekomendasi, SUM(d.sesuai_itjen) as sesuai_itjen, SUM(d.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(d.belum_tl_itjen) as belum_tl_itjen, SUM(d.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(d.sesuai_bpk) as sesuai_bpk, SUM(d.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(d.belum_tl_bpk) as belum_tl_bpk, SUM(d.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk, e.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($tahun_audit != 'ALL')
		{
			$this->db->where("a.tahun_audit", $tahun_audit);
		}
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("a.id", $eksternal_id);
		}
		if ($eksternal_temuan_id != 'ALL')
		{
			$this->db->where("b.id", $eksternal_temuan_id);
		}
		if ($eksternal_rekomendasi_id != 'ALL')
		{
			$this->db->where("c.id", $eksternal_rekomendasi_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("e.esselon_id", $eselon_id);
		}
		else
		{
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6)
			{
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			}
			else if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12)
			{
				$this->db->where("e.esselon_id", $cek_auditee);
			}
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("e.id", $satker_id);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("d.nomor", "ASC");
		$this->db->group_by("e.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_eksternal_tindaklanjut($tahun_audit, $eksternal_id, $eksternal_temuan_id, $eksternal_rekomendasi_id, $eselon_id, $satker_id, $status_by, $status_tl, $status_tl2, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("x.*, d.satker_id, e.nama as satker_nama, g.nama as status_label, g.class_label,", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		$this->db->join("z_parameter_tlhp_status_pengajuan g", "x.status = g.status AND g.kategori = 'EKSTERNAL' AND g.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($eksternal_temuan_id != 'ALL') {
			$this->db->where("b.id", $eksternal_temuan_id);
		}
		if ($eksternal_rekomendasi_id != 'ALL') {
			$this->db->where("c.id", $eksternal_rekomendasi_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			} else if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
				$this->db->where("e.esselon_id", $cek_auditee);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_tl2 != 'ALL') {
			if ($status_tl2 == 'DONE') {
				$this->db->where("x.status", 11);
			} else {
				$this->db->where("x.status != ", 11);
			}
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("e.nama", "ASC");
		$this->db->order_by("x.tanggal", "ASC");
		$this->db->group_by("x.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penyelesaian_rekomendasi($tahun_audit, $eksternal_id, $eselon_id, $status, $status_bpk, $limit)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("a.*, a.judul as lhp", false);
		$this->db->select("b.judul as temuan", false);
		$this->db->select("d.id as rekomendasi_id, d.rekomendasi_deskripsi as rekomendasi, d.status as status_itjen, d.status_bpk, d.esselon_id as eselon_id, d.satker_id, d.progress_satker, d.progress_itjen", false);
		$this->db->select("COUNT(e.id) as jumlah_tindak_lanjut", false);
		$this->db->select("f.nama as satuan_kerja", false);
		$this->db->select("g.kode as unit_kerja", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_tindak_lanjut e", "a.id = e.eksternal_id AND b.id = e.eksternal_temuan_id AND c.id = e.rekomendasi_id AND d.id = e.rekomendasi_satker_id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f", "d.satker_id = f.id AND f.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee g", "d.esselon_id = g.id AND g.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("a.id", $eksternal_id);
		}
		else
		{
			if ($tahun_audit != 'ALL')
			{
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("d.esselon_id", $eselon_id);
		}
		else
		{
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6)
			{
				$this->db->where("f.inspektorat_id", $cek_inspektorat);
			}
			else if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12)
			{
				$this->db->where("d.esselon_id", $cek_auditee);
			}
		}
		if ($status != 'ALL') 
		{
			$this->db->where("d.status", $status);
		}
		if ($status_bpk != 'ALL') 
		{
			$this->db->where("d.status_bpk", $status_bpk);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tahun_audit", "DESC");
		$this->db->order_by("a.judul", "DESC");
		$this->db->order_by("f.kode", "DESC");
		$this->db->order_by("b.nomor");
		$this->db->order_by("d.nomor");
		$this->db->group_by("d.id");
		if ($limit != 'ALL') 
		{
			$this->db->limit($limit);
		}
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penyelesaian_unit_kerja($tahun_audit, $eksternal_id, $eselon_id, $status, $status_bpk, $limit)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("a.*, a.judul as lhp", false);
		$this->db->select("COUNT(b.id) as jumlah_temuan", false);
		$this->db->select("COUNT(d.id) as jumlah_rekomendasi", false);
		$this->db->select("COUNT(e.id) as jumlah_tindak_lanjut", false);
		$this->db->select("g.id as eselon_id, g.kode as unit_kerja", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_tindak_lanjut e", "a.id = e.eksternal_id AND b.id = e.eksternal_temuan_id AND c.id = e.rekomendasi_id AND d.id = e.rekomendasi_satker_id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f", "d.satker_id = f.id AND f.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee g", "d.esselon_id = g.id AND g.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("a.id", $eksternal_id);
		}
		else
		{
			if ($tahun_audit != 'ALL')
			{
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("d.esselon_id", $eselon_id);
		}
		else
		{
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6)
			{
				$this->db->where("f.inspektorat_id", $cek_inspektorat);
			}
			else if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12)
			{
				$this->db->where("d.esselon_id", $cek_auditee);
			}
		}
		// if ($status != 'ALL') 
		// {
		// 	$this->db->where("d.status", $status);
		// }
		// if ($status_bpk != 'ALL') 
		// {
		// 	$this->db->where("d.status_bpk", $status_bpk);
		// }
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tahun_audit", "DESC");
		$this->db->order_by("a.judul", "DESC");
		$this->db->order_by("f.kode", "DESC");
		$this->db->order_by("b.nomor");
		$this->db->order_by("d.nomor");
		$this->db->group_by("g.id");
		$this->db->group_by("a.tahun_audit");
		$this->db->group_by("a.id");
		if ($limit != 'ALL') 
		{
			$this->db->limit($limit);
		}
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penyelesaian_lhp($tahun_audit, $eksternal_id, $eselon_id, $status, $status_bpk, $limit)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("a.*, a.judul as lhp", false);
		$this->db->select("COUNT(b.id) as jumlah_temuan", false);
		$this->db->select("COUNT(d.id) as jumlah_rekomendasi", false);
		$this->db->select("COUNT(e.id) as jumlah_tindak_lanjut", false);
		$this->db->select("g.id as eselon_id, g.kode as unit_kerja", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_tindak_lanjut e", "a.id = e.eksternal_id AND b.id = e.eksternal_temuan_id AND c.id = e.rekomendasi_id AND d.id = e.rekomendasi_satker_id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f", "d.satker_id = f.id AND f.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee g", "d.esselon_id = g.id AND g.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("a.id", $eksternal_id);
		}
		else
		{
			if ($tahun_audit != 'ALL')
			{
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("d.esselon_id", $eselon_id);
		}
		else
		{
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6)
			{
				$this->db->where("f.inspektorat_id", $cek_inspektorat);
			}
			else if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12)
			{
				$this->db->where("d.esselon_id", $cek_auditee);
			}
		}
		// if ($status != 'ALL') 
		// {
		// 	$this->db->where("d.status", $status);
		// }
		// if ($status_bpk != 'ALL') 
		// {
		// 	$this->db->where("d.status_bpk", $status_bpk);
		// }
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tahun_audit", "DESC");
		$this->db->order_by("a.judul", "DESC");
		$this->db->order_by("f.kode", "DESC");
		$this->db->order_by("b.nomor");
		$this->db->order_by("d.nomor");
		$this->db->group_by("a.tahun_audit");
		$this->db->group_by("a.id");
		if ($limit != 'ALL') 
		{
			$this->db->limit($limit);
		}
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penyelesaian_unit_kerja_temuan($eksternal_id, $eselon_id, $status)
	{
		$this->db->select("b.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_tindak_lanjut e", "a.id = e.eksternal_id AND b.id = e.eksternal_temuan_id AND c.id = e.rekomendasi_id AND d.id = e.rekomendasi_satker_id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f", "d.satker_id = f.id AND f.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee g", "d.esselon_id = g.id AND g.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("a.id", $eksternal_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("d.esselon_id", $eselon_id);
		}
		if ($status != 'ALL')
		{
			$this->db->where("d.status", $status);
		}
		else 
		{
			if ($status == '0') 
			{
				$this->db->where("d.status", $status);
			}
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tahun_audit", "DESC");
		$this->db->order_by("a.judul", "DESC");
		$this->db->order_by("f.kode", "DESC");
		$this->db->order_by("b.nomor");
		$this->db->order_by("d.nomor");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penyelesaian_unit_kerja_rekomendasi($eksternal_id, $eselon_id, $status, $status_field)
	{
		$this->db->select("d.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0");
		$this->db->join("z_audit_eksternal_tindak_lanjut e", "a.id = e.eksternal_id AND b.id = e.eksternal_temuan_id AND c.id = e.rekomendasi_id AND d.id = e.rekomendasi_satker_id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f", "d.satker_id = f.id AND f.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee g", "d.esselon_id = g.id AND g.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("a.id", $eksternal_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("d.esselon_id", $eselon_id);
		}
		$this->db->where("d.$status_field", $status);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tahun_audit", "DESC");
		$this->db->order_by("a.judul", "DESC");
		$this->db->order_by("f.kode", "DESC");
		$this->db->order_by("b.nomor");
		$this->db->order_by("d.nomor");
		$this->db->group_by("d.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_arsip_eksternal($tahun_audit, $eksternal_id, $eksternal_temuan_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("a.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($eksternal_temuan_id != 'ALL') {
			$this->db->where("b.id", $eksternal_temuan_id);
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_itjen != 'ALL') {
			$this->db->where("d.status", $status_itjen);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("d.status_bpk", $status_bpk);
		}
		$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.tahun_audit");
		$this->db->order_by("a.judul");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_arsip_eksternal_temuan($tahun_audit, $eksternal_id, $eksternal_temuan_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("b.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($eksternal_temuan_id != 'ALL') {
			$this->db->where("b.id", $eksternal_temuan_id);
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_itjen != 'ALL') {
			$this->db->where("d.status", $status_itjen);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("d.status_bpk", $status_bpk);
		}
		$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->group_by("b.id");
		$this->db->order_by("b.nomor");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_arsip_eksternal_rekomendasi($tahun_audit, $eksternal_id, $eksternal_temuan_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("c.*, d.nomor as nomor_rekomendasi", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_itjen != 'ALL') {
			$this->db->where("d.status", $status_itjen);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("d.status_bpk", $status_bpk);
		}
		if ($eksternal_temuan_id != 'ALL') {
			$this->db->where("c.eksternal_temuan_id", $eksternal_temuan_id);
		}
		$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->group_by("c.id");
		$this->db->order_by("d.nomor");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_arsip_eksternal_tindaklanjut($tahun_audit, $eksternal_id, $eksternal_temuan_id, $rekomendasi_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("x.*, f.kode as unit_kerja", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_itjen != 'ALL') {
			$this->db->where("d.status", $status_itjen);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("d.status_bpk", $status_bpk);
		}
		if ($eksternal_temuan_id != 'ALL') {
			$this->db->where("d.eksternal_temuan_id", $eksternal_temuan_id);
		}
		if ($rekomendasi_id != 'ALL') {
			$this->db->where("x.rekomendasi_id", $rekomendasi_id);
		}
		$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->group_by("x.id");
		$this->db->order_by("d.esselon_id");
		$this->db->order_by("x.tanggal");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_arsip_eksternal_lampiran($tindaklanjut_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_lampiran");
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("kode", $tindaklanjut_id);
		$this->db->where("deleted", 0);
		$this->db->order_by("created_on");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_header_matriks_bpk($tahun_audit, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("a.tahun_audit, a.judul as judul_lhp, b.judul as judul_temuan, c.id as id_rekomendasi, c.deskripsi as uraian_rekomendasi, c.nilai as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_itjen != 'ALL') {
			$this->db->where("d.status", $status_itjen);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("d.status_bpk", $status_bpk);
		}
		$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->group_by("c.id");
		$this->db->order_by("a.tahun_audit");
		$this->db->order_by("a.judul");
		$this->db->order_by("b.nomor");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_tl_matriks_bpk($tahun_audit, $eksternal_id, $rekomendasi_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("x.*, e.nama as satker_nama, e.id as satker_id", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi c", "a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d", "a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x", "a.id = x.eksternal_id AND b.id = x.eksternal_temuan_id AND c.id = x.rekomendasi_id AND d.id = x.rekomendasi_satker_id AND x.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($eksternal_id != 'ALL') {
			$this->db->where("a.id", $eksternal_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
		if ($inspektorat_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			$this->db->where("e.esselon_id", $eselon_id);
		} else {
			if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) {
				$this->db->where("e.inspektorat_id", $cek_inspektorat);
			}
		}
		if ($satker_id != 'ALL') {
			$this->db->where("e.id", $satker_id);
		}
		if ($status_tl != 'ALL') {
			$this->db->where("x.status", $status_tl);
		} else {
			if ($this->session->userdata('role_id') == 31) {
				$this->db->where("x.status IN ('9','12')");
			}
		}
		if ($status_itjen != 'ALL') {
			$this->db->where("d.status", $status_itjen);
		}
		if ($status_bpk != 'ALL') {
			$this->db->where("d.status_bpk", $status_bpk);
		}
		$this->db->where("DATE(x.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("c.id", $rekomendasi_id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("x.id");
		$this->db->order_by("f.kode");
		$this->db->order_by("x.tanggal");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_unit_kerja($tahun)
	{
		$this->db->select("id, kode", false);
		$this->db->from("z_manajemen_auditee");
		$this->db->where("esselon", "Eselon 1");
		$this->db->where("deleted", 0);
		if ($tahun < 2025) {
			$this->db->where("kode IN ('APTIKA','IKP','PPI','SDPPI','ITJEN','SETJEN','BAKTI','BPSDM','BLSDM')");
		} else {
			$this->db->where("kode IN ('DJID','DJKPM','DJED','DJPRD','ITJEN','SETJEN','BAKTI','BPSDMKD','DJTPD')");
		}
		$this->db->order_by("kode", "ASC");
		$this->db->group_by("id");
		$result = $this->db->get()->result();
		return $result;
	}
}
