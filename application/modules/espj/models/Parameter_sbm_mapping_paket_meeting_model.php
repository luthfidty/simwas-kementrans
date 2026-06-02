<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter_sbm_mapping_paket_meeting_model extends BF_Model
{
	protected $table_name 	= 'z_parameter_sbm_mapping_paket_meeting';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_data_mapping($tahun, $provinsi_id, $kabkota_id)
	{
		$this->db->select("a.*, b.nama as provinsi, c.nama as kabkota", false);
		$this->db->from("z_parameter_sbm_mapping_paket_meeting a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun != 'ALL')
		{
			$this->db->where("a.tahun", $tahun);
		}
		if ($provinsi_id != 'ALL')
		{
			$this->db->where("a.provinsi_id", $provinsi_id);
		}
		if ($kabkota_id != 'ALL')
		{
			$this->db->where("a.kabkota_id", $kabkota_id);
		}
		$this->db->order_by("b.nama");
		$result = $this->db->get()->result();
		return $result;
	}
}