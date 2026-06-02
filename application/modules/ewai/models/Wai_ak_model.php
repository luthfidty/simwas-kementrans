<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_ak_model extends BF_Model
{
	protected $table_name 	= 'z_wai_ak';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_ak");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_by_nip($pegawai_nip, $tahun)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_ak");
		$this->db->where("deleted", 0);
		$this->db->where("pegawai_nip", $pegawai_nip);
		if ($tahun != 'ALL') {
			$this->db->where("tahun", $tahun);
		}
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list($satker_id, $tahun)
	{
		$this->db->select("a.*, c.nama as satuan_kerja, d.nama as koefisien_nama, e.jabatan_eksisting, e.jabatan_target", false);
		$this->db->from("z_wai_ak a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_nip = b.nip AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.inspektorat_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_wai_ak_koefisien d","a.koefisien_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_wai_ak_jenjang e","a.jenjang_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($satker_id != 'ALL') {
			$this->db->where("b.inspektorat_id", $satker_id);
		}
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun", $tahun);
		}
		$this->db->order_by("b.inspektorat_id");
		$this->db->order_by("a.pegawai_nama");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_master_pegawai_by_id($pegawai_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $pegawai_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_master_pegawai_by_nip($pegawai_nip)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("nip", $pegawai_nip);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_master_jenjang($jenjang_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_ak_jenjang");
		$this->db->where("deleted", 0);
		$this->db->where("id", $jenjang_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_master_koefisien($koefisien_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_ak_koefisien");
		$this->db->where("deleted", 0);
		$this->db->where("id", $koefisien_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_master_penilaian($penilaian_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_ak_penilaian");
		$this->db->where("deleted", 0);
		$this->db->where("id", $penilaian_id);
		$result = $this->db->get()->row();
		return $result;
	}
}
