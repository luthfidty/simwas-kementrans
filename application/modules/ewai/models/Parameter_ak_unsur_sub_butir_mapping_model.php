<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter_ak_unsur_sub_butir_mapping_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_parameter_ak_unsur_sub_butir_mapping';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($unsur_sub_butir_id, $jabatan_id)
	{
		$this->db->select("a.*, b.nama as jabatan_nama", false);
		$this->db->from("z_parameter_ak_unsur_sub_butir_mapping a");
		$this->db->join("z_parameter_pegawai_jabatan b","a.jabatan_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.unsur_sub_butir_id", $unsur_sub_butir_id);
		if ($jabatan_id != 'ALL')
		{
			$this->db->where("a.jabatan_id", $jabatan_id);
		}
		$this->db->order_by("b.urutan");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_mapping($unsur_sub_butir_id, $jabatan_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_ak_unsur_sub_butir_mapping");
		$this->db->where("deleted", 0);
		$this->db->where("unsur_sub_butir_id", $unsur_sub_butir_id);
		if ($jabatan_id != 'ALL')
		{
			$this->db->where("jabatan_id", $jabatan_id);
		}
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_mapping($unsur_sub_butir_id, $jabatan_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_ak_unsur_sub_butir_mapping");
		// $this->db->where("deleted", 0);
		$this->db->where("unsur_sub_butir_id", $unsur_sub_butir_id);
    $this->db->where("jabatan_id", $jabatan_id);
		$result = $this->db->get()->row();
		return $result;
	}
}
