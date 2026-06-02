<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit_eksternal_pemantauan_model extends BF_Model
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
		$this->db->where("d.nilai >", 0);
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
		$this->db->where("d.nilai >", 0);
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
		$this->db->where("d.nilai >", 0);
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
        $this->db->where("d.nilai >", 0);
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
        $this->db->where("d.nilai >", 0);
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
}
