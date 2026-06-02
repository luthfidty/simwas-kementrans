<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_sk_master_model extends BF_Model
{
	protected $table_name 	= 'z_spj_sk_master';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_header_detail($sk_master_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_master");
		$this->db->where("id", $sk_master_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_header_list($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_master");
		if ($tahun != 'ALL') {
			$this->db->where("periode_tahun", $tahun);
		}
		$this->db->where("deleted", 0);
		$this->db->where("revisi", 0);
		$this->db->order_by("tanggal");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_pelaksana_list($sk_master_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_sk_master_detail a");
		$this->db->join("z_parameter_sk_jabatan b","a.sk_jabatan_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.sk_master_id", $sk_master_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.urutan");
		$this->db->order_by("a.pegawai_golongan", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_summary($sk_master_id, $field)
	{
		$this->db->select("SUM($field) as total", false);
		$this->db->from("z_spj_sk_master_detail");
		$this->db->where("sk_master_id", $sk_master_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_pelaksana_sk($sk_master_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_sk_master_detail a");
		$this->db->join("z_spj_sk_master b","a.sk_master_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj_sk_detail c","a.sk_master_id = c.sk_master_id AND a.id = c.sk_master_detail_id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_sk_jabatan d","a.sk_jabatan_id = d.id AND d.deleted = 0","LEFT");
		$this->db->where("a.sk_master_id", $sk_master_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("d.urutan");
		$this->db->order_by("a.pegawai_golongan", "DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}	
}