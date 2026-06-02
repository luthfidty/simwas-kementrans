<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Sticky_note_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_sticky_note';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_note_pegawai($pegawai_id, $close, $search)
	{
		$this->db->select("*", false);
		$this->db->from("z_sticky_note");
		$this->db->where("pegawai_id", $pegawai_id);
		if ($close != 'ALL') {
			$this->db->where("close", $close);
		}
		if (trim($search) != '') {
			$this->db->where("description LIKE '%$search%'");
		}
		$this->db->where("deleted", 0);
		$this->db->order_by("pin", "DESC");
		$this->db->order_by("created_on", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_note_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_sticky_note");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}
}