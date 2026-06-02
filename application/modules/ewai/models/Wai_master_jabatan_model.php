<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_master_jabatan_model extends BF_Model
{
	protected $table_name 	= 'z_wai_master_jabatan';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

    public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_master_jabatan");
		$this->db->where("deleted", 0);
        $this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}
}
