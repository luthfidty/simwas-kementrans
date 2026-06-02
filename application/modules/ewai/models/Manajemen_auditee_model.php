<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Manajemen_auditee_model extends BF_Model
{
	protected $table_name 	= 'z_manajemen_auditee';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($eselon_id, $active)
	{
		$this->db->select("a.*, b.kode as unit_kerja, c.nama as nama_referensi, d.nama as inspektorat", false);
		$this->db->from("z_manajemen_auditee a");
		$this->db->join("z_manajemen_auditee b","a.esselon_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee c","a.referensi_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.inspektorat_id = d.id AND d.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($eselon_id != 'ALL') {
			$this->db->where("a.esselon_id", $eselon_id);
		}
		$this->db->where("a.active", $active);
		$this->db->order_by("a.esselon");
		$this->db->order_by("a.nama","ASC");
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditee");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$return = $this->db->get()->row();
		return $return;
	}

	public function get_unit_kerja()
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditee");
		$this->db->where("esselon", "Eselon 1");
		$this->db->where("active", 1);
		$this->db->where("deleted", 0);
		$this->db->order_by("kode","ASC");
		$return = $this->db->get()->result();
		return $return;
	}
}
