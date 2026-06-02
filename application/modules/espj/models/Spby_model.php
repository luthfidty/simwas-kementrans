<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spby_model extends BF_Model
{
	protected $table_name 	= 'z_spby';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($kategori, $kode)
	{
		$this->db->select("a.*, b.nama as satker_nama, c.nama as created_name", false);
		$this->db->from("z_spby a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.satker_id = b.id AND b.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditor c","a.created_by = c.users_id AND c.deleted = 0", "LEFT");
		$this->db->where("a.deleted", 0);
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		if ($kode != 'ALL') {
			$this->db->where("a.kode", $kode);
		}
		$this->db->order_by("a.tanggal");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail($id)
	{
		$this->db->select("a.*, b.nama as satker_nama, c.nama as created_name", false);
		$this->db->from("z_spby a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.satker_id = b.id AND b.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditor c","a.created_by = c.users_id AND c.deleted = 0", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $id);
		$result = $this->db->get()->row();
		return $result;
	}
}