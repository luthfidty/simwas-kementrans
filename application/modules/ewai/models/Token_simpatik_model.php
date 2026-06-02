<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Token_simpatik_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'token_simpatik';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function cek_token_simpatik()
	{
		$this->db->select("*", false);
		$this->db->from("token_simpatik");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}
}
