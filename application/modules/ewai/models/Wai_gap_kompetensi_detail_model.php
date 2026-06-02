<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_gap_kompetensi_detail_model extends BF_Model
{
	protected $table_name 	= 'z_wai_gap_kompetensi_detail';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

    public function get_list(){
        $this->db->select("*", false);
		$this->db->from("z_wai_gap_kompetensi_detail");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_gap_kompetensi_detail");
		$this->db->where("deleted", 0);
        $this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_by_gap($gap_kompetensi_id){
        $this->db->select("*", false);
		$this->db->from("z_wai_gap_kompetensi_detail");
		$this->db->where("deleted", 0);
		$this->db->where("gap_kompetensi_id", $gap_kompetensi_id);
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_list_by_matriks($gap_kompetensi_id, $kelompok_kompetensi_id, $subkelompok_kompetensi_id, $kategori){
        $this->db->select("*", false);
		$this->db->from("z_wai_gap_kompetensi_detail");
		$this->db->where("deleted", 0);
		$this->db->where("gap_kompetensi_id", $gap_kompetensi_id);
		$this->db->where("kelompok_kompetensi_id", $kelompok_kompetensi_id);
		$this->db->where("subkelompok_kompetensi_id", $subkelompok_kompetensi_id);
		$this->db->where("kategori", $kategori);
		$result = $this->db->get()->row();
		return $result;
    }

	public function delete_by_gap_kompetensi($gap_kompetensi_id){
        $this->db->select("*", false);
		$this->db->from("z_wai_gap_kompetensi_detail");
		$this->db->where("deleted", 0);
		$this->db->where("gap_kompetensi_id", $gap_kompetensi_id);
		$result = $this->db->get()->result();
		if ($result) {
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("gap_kompetensi_id", $gap_kompetensi_id);
			$this->db->update("z_wai_gap_kompetensi_detail", $data);
		}

		return true;
    }
}
