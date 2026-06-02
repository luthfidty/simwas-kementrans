<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_sk_master_detail_model extends BF_Model
{
	protected $table_name 	= 'z_spj_sk_master_detail';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_master_detail");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}
}