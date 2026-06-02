<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_jenis_kompetensi_model extends BF_Model
{
	protected $table_name 	= 'z_wai_jenis_kompetensi';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

    public function get_list(){
        $this->db->select("*", false);
		$this->db->from("z_wai_jenis_kompetensi");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_jenis_kompetensi");
		$this->db->where("deleted", 0);
        $this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_jenis_by_subkategori($subkategori_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_jenis_kompetensi");
		$this->db->where("deleted", 0);
		$this->db->where("subkategori_id", $subkategori_id);
		$result = $this->db->get()->result();
		return $result;
	}
}
