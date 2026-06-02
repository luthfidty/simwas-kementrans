<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_kgb_model extends BF_Model
{
	protected $table_name 	= 'z_wai_kgb';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_header($pegawai_id)
	{
		$this->db->select("a.*, b.nama as unit_nama, c.nama as bagian_nama, d.nama as satker_nama", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","a.auditee_id = d.id","LEFT");
    $this->db->where("a.status_pegawai", "PNS");
    $this->db->where("a.deleted", 0);
    $this->db->where("a.users_id !=", 0);
		$this->db->where("a.nip !=", 0);
    $this->db->where("a.id", $pegawai_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_kgb($kgb_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_kgb");
		$this->db->where("deleted", 0);
		$this->db->where("id", $kgb_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_kgb_verifikasi($satker_id, $status, $tanggal_awal, $tanggal_akhir, $kgb_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_kgb");
    $this->db->where("deleted", 0);
    if ($status != 'ALL')
    {
      $this->db->where("status", $status);
    }
    else
    {
      $this->db->where("status IN ('1','2')");
    }
    // $this->db->where("tmt_terakhir BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($satker_id != 'ALL')
    {
      $this->db->where("satker_id", $satker_id);
    }
    if ($kgb_id != 'ALL')
    {
      $this->db->where("id", $kgb_id);
    }
    $this->db->order_by("satker_id","ASC");
    $this->db->order_by("golongan","DESC");
		$this->db->order_by("jabatan","ASC");
		$this->db->order_by("nama","ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_kgb_ppabp($satker_id, $status, $tanggal_awal, $tanggal_akhir, $kgb_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_kgb");
    $this->db->where("deleted", 0);
    if ($status != 'ALL')
    {
      $this->db->where("status", $status);
    }
    else
    {
      $this->db->where("status IN ('4','5')");
    }
    // $this->db->where("tmt_terakhir BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($satker_id != 'ALL')
    {
      $this->db->where("satker_id", $satker_id);
    }
    if ($kgb_id != 'ALL')
    {
      $this->db->where("id", $kgb_id);
    }
    $this->db->order_by("satker_id","ASC");
    $this->db->order_by("golongan","DESC");
		$this->db->order_by("jabatan","ASC");
		$this->db->order_by("nama","ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_kgb_monitoring($satker_id, $status, $tanggal_awal, $tanggal_akhir, $kgb_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_kgb");
    $this->db->where("deleted", 0);
    if ($status != 'ALL')
    {
      $this->db->where("status", $status);
    }
    // $this->db->where("tmt_terakhir BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($satker_id != 'ALL')
    {
      $this->db->where("satker_id", $satker_id);
    }
    if ($kgb_id != 'ALL')
    {
      $this->db->where("id", $kgb_id);
    }
    $this->db->order_by("satker_id","ASC");
    $this->db->order_by("golongan","DESC");
		$this->db->order_by("jabatan","ASC");
		$this->db->order_by("nama","ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_kgb_pegawai($pegawai_id)
	{
		$this->db->select("a.*, b.nama as satker_nama", false);
		$this->db->from("z_wai_kgb a");
		$this->db->from("z_parameter_pegawai_inspektorat b","a.satker_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pegawai_id", $pegawai_id);
		$this->db->order_by("a.satker_id","ASC");
		$this->db->order_by("a.pangkat_golongan","DESC");
		$this->db->order_by("a.jabatan","ASC");
		$this->db->order_by("a.nama","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_kgb_histori($pegawai_id, $kgb_id)
	{
		$this->db->select("a.*, b.nama as satker_nama", false);
		$this->db->from("z_wai_kgb a");
		$this->db->from("z_parameter_pegawai_inspektorat b","a.satker_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pegawai_id", $pegawai_id);
		if ($kgb_id != null)
		{
			$this->db->where("a.id !=", $kgb_id);
		}
		$this->db->order_by("a.tmt_baru","DESC");
		$this->db->order_by("a.satker_id","ASC");
		$this->db->order_by("a.pangkat_golongan","DESC");
		$this->db->order_by("a.jabatan","ASC");
		$this->db->order_by("a.nama","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_kgb_pengajuan($pegawai_id, $status)
	{
		$tanggal_awal  = date('Y-m-01');
		$tanggal_akhir = date('Y-m-t');

		$tanggal_awal_next  = date('Y-m-01', strtotime('+1 month', strtotime($tanggal_awal)));
		$tanggal_akhir_next = date('Y-m-t', strtotime('+1 month', strtotime($tanggal_akhir)));

		$this->db->select("a.*, b.nama as satker_nama, c.foto", false);
		$this->db->from("z_wai_kgb a");
		$this->db->from("z_parameter_pegawai_inspektorat b","a.satker_id = b.id AND b.deleted = 0","LEFT");
		$this->db->from("z_manajemen_auditor c","a.pegawai_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		if ($pegawai_id != 'ALL')
		{
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		if ($status == 1)
		{
			$this->db->where("a.tmt_baru BETWEEN '$tanggal_awal_next' AND '$tanggal_akhir_next'");
		}
		else
		{
			$this->db->where("a.tmt_baru BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}
		$this->db->order_by("a.tmt_baru","DESC");
		$this->db->order_by("a.satker_id","ASC");
		$this->db->order_by("a.pangkat_golongan","DESC");
		$this->db->order_by("a.jabatan","ASC");
		$this->db->order_by("a.nama","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}
}
