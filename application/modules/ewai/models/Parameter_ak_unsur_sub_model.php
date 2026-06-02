<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter_ak_unsur_sub_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_parameter_ak_unsur_sub';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

  public function get_list($unsur_id)
	{
		$this->db->select("a.*, b.nama as unsur_nama", false);
    $this->db->from("z_parameter_ak_unsur_sub a");
		$this->db->join("z_parameter_ak_unsur b","a.unsur_id = b.id AND b.deleted = 0");
    $this->db->where("a.deleted", 0);
		if ($unsur_id != 'ALL')
		{
			$this->db->where("a.unsur_id", $unsur_id);
		}
    $this->db->order_by("b.urutan");
    $this->db->order_by("a.urutan");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_ak_unsur_sub");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}
}
