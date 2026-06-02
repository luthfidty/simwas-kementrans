<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter_ak_unsur_sub_butir_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_parameter_ak_unsur_sub_butir';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($jabatan_id)
	{
		$this->db->select("a.*, b.nama as unsur_nama, c.keterangan as unsur_sub_nama, d.nama as satuan_output", false);
		$this->db->from("z_parameter_ak_unsur_sub_butir a");
		$this->db->join("z_parameter_ak_unsur b","a.unsur_id = b.id AND b.deleted = 0");
		$this->db->join("z_parameter_ak_unsur_sub c","a.unsur_sub_id = c.id AND c.deleted = 0");
		$this->db->join("z_parameter_ak_satuan_output d","a.satuan_output_id = d.id AND d.deleted = 0");
		if ($jabatan_id != 'ALL')
		{
			$this->db->join("z_parameter_ak_unsur_sub_butir_mapping e","a.id = e.unsur_sub_butir_id AND e.deleted = 0");
			$this->db->where("e.jabatan_id", $jabatan_id);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.urutan");
		$this->db->order_by("c.urutan");
		$this->db->order_by("a.urutan");
		$this->db->order_by("a.id");
    $this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_ak_unsur_sub_butir");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}
}
