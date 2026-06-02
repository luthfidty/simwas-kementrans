<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Crm_wa_receiver_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_crm_wa_receiver';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_list_receiver($category)
	{
		$this->db->select("b.*");
		$this->db->from("z_crm_wa_receiver a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.category", $category);
		$this->db->group_by("a.pegawai_id");
		$result = $this->db->get()->result();
        return $result;
	}
}
