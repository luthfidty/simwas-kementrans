<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bmn_aset_dokumen_model extends BF_Model
{
	protected $table_name 	= 'z_bmn_aset_dokumen';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($id) {
		$this->db->select("*");
		$this->db->from("z_bmn_aset_dokumen");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}
}
