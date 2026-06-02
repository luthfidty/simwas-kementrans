<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bmn_pengembalian_model extends BF_Model
{
	protected $table_name 	= 'z_bmn_pengembalian';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_pengembalian");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_by_kode($kode)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_pengembalian");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $kode);
		$result = $this->db->get()->row();
		return $result;
	}
}