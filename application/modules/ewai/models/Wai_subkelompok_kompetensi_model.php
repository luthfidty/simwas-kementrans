<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_subkelompok_kompetensi_model extends BF_Model
{
	protected $table_name 	= 'z_wai_subkelompok_kompetensi';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

    public function get_list(){
        $this->db->select("*", false);
		$this->db->from("z_wai_subkelompok_kompetensi");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_subkelompok_kompetensi");
		$this->db->where("deleted", 0);
        $this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_by_kelompok($kelompok_id){
        $this->db->select("a.*, b.nama as jabatan_nama", false);
		$this->db->from("z_wai_subkelompok_kompetensi a");
		$this->db->join("z_wai_master_jabatan b","a.jabatan_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.kelompok_id", $kelompok_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_list_by_kelompok_jabatan($kelompok_id, $jabatan_id){
        $this->db->select("a.*, b.nama as jabatan_nama", false);
		$this->db->from("z_wai_subkelompok_kompetensi a");
		$this->db->join("z_wai_master_jabatan b","a.jabatan_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.kelompok_id", $kelompok_id);
		$this->db->where("a.jabatan_id", $jabatan_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		if (!$result) {
			$this->db->select("a.*, b.nama as jabatan_nama", false);
			$this->db->from("z_wai_subkelompok_kompetensi a");
			$this->db->join("z_wai_master_jabatan b","a.jabatan_id = b.id AND b.deleted = 0","LEFT");
			$this->db->where("a.kelompok_id", $kelompok_id);
			$this->db->where("a.jabatan_id", 0);
			$this->db->where("a.deleted", 0);
			$result = $this->db->get()->result();
		}
		return $result;
    }
}
