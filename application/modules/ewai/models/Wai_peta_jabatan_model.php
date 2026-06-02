<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_peta_jabatan_model extends BF_Model
{
	protected $table_name 	= 'z_wai_peta_jabatan';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($tahun, $satker_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_wai_peta_jabatan a");
		$this->db->join("z_wai_master_jabatan b","a.jabatan_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun", $tahun);
		$this->db->where("a.satker_id", $satker_id);
		$this->db->order_by("b.group");
		$this->db->order_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_group($tahun)
	{
		$this->db->select("a.*, b.group as group_jabatan", false);
		$this->db->from("z_wai_peta_jabatan a");
		$this->db->join("z_wai_master_jabatan b","a.jabatan_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun", $tahun);
		$this->db->group_by("b.group");
		$this->db->order_by("b.group");
		$this->db->order_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_jabatan($tahun, $group_jabatan)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_wai_peta_jabatan a");
		$this->db->join("z_wai_master_jabatan b","a.jabatan_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun", $tahun);
		$this->db->where("b.group", $group_jabatan);
		$this->db->group_by("b.id");
		$this->db->order_by("b.group");
		$this->db->order_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_peta_jabatan($tahun, $satker_id, $jabatan_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_wai_peta_jabatan a");
		$this->db->join("z_wai_master_jabatan b","a.jabatan_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun", $tahun);
		$this->db->where("a.satker_id", $satker_id);
		$this->db->where("a.jabatan_id", $jabatan_id);
		$this->db->order_by("b.group");
		$this->db->order_by("b.id");
		$result = $this->db->get()->row();
		return $result;
	}

    public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_peta_jabatan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_jabatan_master($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_master_jabatan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_satker($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}
}
