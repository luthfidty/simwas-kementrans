<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter_sbm_mapping_transportasi_model extends BF_Model
{
	protected $table_name 	= 'z_parameter_sbm_mapping_transportasi';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_data_mapping($tahun, $provinsi_id_asal, $provinsi_id, $kabkota_id_asal, $kabkota_id, $jenis)
	{
		$this->db->select("a.*, b.nama as provinsi, c.nama as kabkota, d.nama as provinsi_asal, e.nama as kabkota_asal", false);
		$this->db->from("z_parameter_sbm_mapping_transportasi a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi d","a.provinsi_id_asal = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","a.kabkota_id_asal = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun != 'ALL')
		{
			$this->db->where("a.tahun", $tahun);
		}
		if ($provinsi_id_asal != 'ALL')
		{
			$this->db->where("a.provinsi_id_asal", $provinsi_id_asal);
		}
		if ($provinsi_id != 'ALL')
		{
			$this->db->where("a.provinsi_id", $provinsi_id);
		}
		if ($kabkota_id_asal != 'ALL')
		{
			$this->db->where("a.kabkota_id_asal", $kabkota_id_asal);
		}
		if ($kabkota_id != 'ALL')
		{
			$this->db->where("a.kabkota_id", $kabkota_id);
		}
		if ($jenis != 'ALL')
		{
			$this->db->where("a.jenis", $jenis);
		}
		$this->db->order_by("b.nama");
		$result = $this->db->get()->result();
		return $result;
	}
}