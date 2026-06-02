<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_subjenis_kompetensi_model extends BF_Model
{
	protected $table_name 	= 'z_wai_subjenis_kompetensi';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

    public function get_list(){
        $this->db->select("*", false);
		$this->db->from("z_wai_subjenis_kompetensi");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_subjenis_kompetensi");
		$this->db->where("deleted", 0);
        $this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_subjenis_by_jenis($jenis_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_subjenis_kompetensi");
		$this->db->where("deleted", 0);
		$this->db->where("jenis_id", $jenis_id);
		$result = $this->db->get()->result();
		return $result;
	}
}
