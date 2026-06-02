<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter_ak_satuan_output_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_parameter_ak_satuan_output';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

  public function get_list()
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_ak_satuan_output");
    $this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_ak_satuan_output");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}
}
