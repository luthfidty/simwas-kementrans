<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit_internal_pemantauan_model extends BF_Model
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

    public function get_lhp($tahun_audit, $internal_tlhp_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b", "a.id = b.internal_tlhp_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.id = c.internal_tlhp_id AND b.id = c.internal_tlhp_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut d", "a.id = d.internal_tlhp_id AND b.id = d.internal_tlhp_temuan_id AND c.id = d.internal_tlhp_rekomendasi_id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "c.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($internal_tlhp_id != 'ALL') {
			$this->db->where("a.id", $internal_tlhp_id);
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
			$this->db->where("d.status", $status_tl);
		}
		if ($status != 'ALL') {
			$this->db->where("c.status", $status);
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(d.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("c.nilai >", 0);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.tahun_audit", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

    public function get_lhp_temuan($tahun_audit, $internal_tlhp_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("b.*", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b", "a.id = b.internal_tlhp_id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.id = c.internal_tlhp_id AND b.id = c.internal_tlhp_temuan_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut d", "a.id = d.internal_tlhp_id AND b.id = d.internal_tlhp_temuan_id AND c.id = d.internal_tlhp_rekomendasi_id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "c.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($internal_tlhp_id != 'ALL') {
			$this->db->where("a.id", $internal_tlhp_id);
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
			$this->db->where("d.status", $status_tl);
		}
		if ($status != 'ALL') {
			$this->db->where("c.status", $status);
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(d.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("c.nilai >", 0);
		$this->db->where("a.deleted", 0);
        $this->db->order_by("b.nomor", "ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

    public function get_lhp_rekomendasi($tahun_audit, $internal_tlhp_id, $internal_tlhp_temuan_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("c.*, c.status as status_itjen, SUM(distinct c.nilai) as nilai_rekomendasi, SUM(distinct c.sesuai) as sesuai_itjen, SUM(distinct c.belum_sesuai) as belum_sesuai_itjen, SUM(distinct c.belum_tl) as belum_tl_itjen, SUM(distinct c.tidak_dapat_tl) as tidak_dapat_tl_itjen", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b", "a.id = b.internal_tlhp_id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.id = c.internal_tlhp_id AND b.id = c.internal_tlhp_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut d", "a.id = d.internal_tlhp_id AND b.id = d.internal_tlhp_temuan_id AND c.id = d.internal_tlhp_rekomendasi_id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "c.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($internal_tlhp_id != 'ALL') {
			$this->db->where("a.id", $internal_tlhp_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
        if ($internal_tlhp_temuan_id != 'ALL') {
			$this->db->where("b.id", $internal_tlhp_temuan_id);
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
			$this->db->where("d.status", $status_tl);
		}
		if ($status != 'ALL') {
			$this->db->where("c.status", $status);
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(d.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("c.nilai >", 0);
		$this->db->where("a.deleted", 0);
        $this->db->order_by("c.nomor", "ASC");
		$this->db->group_by("c.id");
		$result = $this->db->get()->result();
		return $result;
	}

    public function get_lhp_eselon($tahun_audit, $internal_tlhp_id, $internal_tlhp_temuan_id, $internal_tlhp_rekomendasi_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("f.*, c.status as status_itjen, SUM(distinct c.nilai) as nilai_rekomendasi, SUM(distinct c.sesuai) as sesuai_itjen, SUM(distinct c.belum_sesuai) as belum_sesuai_itjen, SUM(distinct c.belum_tl) as belum_tl_itjen, SUM(distinct c.tidak_dapat_tl) as tidak_dapat_tl_itjen", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b", "a.id = b.internal_tlhp_id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.id = c.internal_tlhp_id AND b.id = c.internal_tlhp_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut d", "a.id = d.internal_tlhp_id AND b.id = d.internal_tlhp_temuan_id AND c.id = d.internal_tlhp_rekomendasi_id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "c.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($internal_tlhp_id != 'ALL') {
			$this->db->where("a.id", $internal_tlhp_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
        if ($internal_tlhp_temuan_id != 'ALL') {
			$this->db->where("b.id", $internal_tlhp_temuan_id);
		}
        if ($internal_tlhp_rekomendasi_id != 'ALL') {
			$this->db->where("c.id", $internal_tlhp_rekomendasi_id);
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
			$this->db->where("d.status", $status_tl);
		}
		if ($status != 'ALL') {
			$this->db->where("c.status", $status);
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(d.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("c.nilai >", 0);
		$this->db->where("a.deleted", 0);
        $this->db->order_by("f.kode", "ASC");
		$this->db->group_by("f.id");
		$result = $this->db->get()->result();
		return $result;
	}

    public function get_lhp_satker($tahun_audit, $internal_tlhp_id, $internal_tlhp_temuan_id, $internal_tlhp_rekomendasi_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("e.*, c.status as status_itjen, SUM(distinct c.nilai) as nilai_rekomendasi, SUM(distinct c.sesuai) as sesuai_itjen, SUM(distinct c.belum_sesuai) as belum_sesuai_itjen, SUM(distinct c.belum_tl) as belum_tl_itjen, SUM(distinct c.tidak_dapat_tl) as tidak_dapat_tl_itjen", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b", "a.id = b.internal_tlhp_id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.id = c.internal_tlhp_id AND b.id = c.internal_tlhp_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut d", "a.id = d.internal_tlhp_id AND b.id = d.internal_tlhp_temuan_id AND c.id = d.internal_tlhp_rekomendasi_id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e", "c.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		if ($internal_tlhp_id != 'ALL') {
			$this->db->where("a.id", $internal_tlhp_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
        if ($internal_tlhp_temuan_id != 'ALL') {
			$this->db->where("b.id", $internal_tlhp_temuan_id);
		}
        if ($internal_tlhp_rekomendasi_id != 'ALL') {
			$this->db->where("c.id", $internal_tlhp_rekomendasi_id);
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
			$this->db->where("d.status", $status_tl);
		}
		if ($status != 'ALL') {
			$this->db->where("c.status", $status);
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(d.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("c.nilai >", 0);
		$this->db->where("a.deleted", 0);
        $this->db->order_by("c.nomor", "ASC");
		$this->db->group_by("e.id");
		$result = $this->db->get()->result();
		return $result;
	}

    public function get_lhp_tindaklanjut($tahun_audit, $internal_tlhp_id, $internal_tlhp_temuan_id, $internal_tlhp_rekomendasi_id, $eselon_id, $satker_id, $status_tl, $status, $tanggal_tl, $tanggal_awal, $tanggal_akhir)
	{
		$cek_auditee     = $this->cek_auditee($this->auth->user_id());
		$cek_inspektorat = $this->cek_inspektorat($this->auth->user_id());

		$this->db->select("d.*, c.satker_id, e.nama as satker_nama, g.status as internal_tlhp_ba_status", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b", "a.id = b.internal_tlhp_id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c", "a.id = c.internal_tlhp_id AND b.id = c.internal_tlhp_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut d", "a.id = d.internal_tlhp_id AND b.id = d.internal_tlhp_temuan_id AND c.id = d.internal_tlhp_rekomendasi_id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e", "c.satker_id = e.id AND e.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee f", "e.esselon_id = f.id AND f.deleted = 0", "LEFT");
		$this->db->join("z_audit_internal_tlhp_ba g", "d.internal_tlhp_ba_kode = g.kode AND g.deleted = 0", "LEFT");
		if ($internal_tlhp_id != 'ALL') {
			$this->db->where("a.id", $internal_tlhp_id);
		} else {
			if ($tahun_audit != 'ALL') {
				$this->db->where("a.tahun_audit", $tahun_audit);
			}
		}
        if ($internal_tlhp_temuan_id != 'ALL') {
			$this->db->where("b.id", $internal_tlhp_temuan_id);
		}
        if ($internal_tlhp_rekomendasi_id != 'ALL') {
			$this->db->where("c.id", $internal_tlhp_rekomendasi_id);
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
			$this->db->where("d.status", $status_tl);
		}
		if ($status != 'ALL') {
			$this->db->where("c.status", $status);
		}
		if ($tanggal_tl != 'ALL')
		{
			$this->db->where("DATE(d.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->where("c.nilai >", 0);
		$this->db->where("a.deleted", 0);
        $this->db->order_by("e.nama", "ASC");
		$this->db->order_by("d.tanggal", "ASC");
		$this->db->group_by("d.id");
		$result = $this->db->get()->result();
		return $result;
	}
}
