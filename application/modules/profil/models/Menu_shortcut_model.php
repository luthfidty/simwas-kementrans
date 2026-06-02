<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Menu_shortcut_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'menu_shortcut';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($users_id, $pegawai_id)
	{
		$this->db->select("*", false);
		$this->db->from("menu_shortcut");
		$this->db->where("users_id", $users_id);
		$this->db->where("pegawai_id", $pegawai_id);
		$result = $this->db->get()->row();
		return $result;
	}
}