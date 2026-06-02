<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_gap_kompetensi_model extends BF_Model
{
	protected $table_name 	= 'z_wai_gap_kompetensi';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

    public function get_list(){
        $this->db->select("*", false);
		$this->db->from("z_wai_gap_kompetensi");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_list_pegawai($tahun){
        $this->db->select("a.*, b.nama as nama_pegawai", false);
		$this->db->from("z_wai_gap_kompetensi a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		$this->db->where("a.tahun", $tahun);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.nip");
		$this->db->order_by("b.sort_order");
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_detail($id)
	{
		$this->db->select("a.*, b.nama as nama_pegawai", false);
		$this->db->from("z_wai_gap_kompetensi a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
        $this->db->where("a.id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_by_pegawai($tahun, $nip)
	{
		$this->db->select("a.*, b.nama as nama_pegawai", false);
		$this->db->from("z_wai_gap_kompetensi a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
        $this->db->where("a.tahun", $tahun);
        $this->db->where("a.nip", $nip);
		$result = $this->db->get()->row();
		return $result;
	}
}
