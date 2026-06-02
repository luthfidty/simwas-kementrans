<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_ak_forecasting_model extends BF_Model
{
	protected $table_name 	= 'z_wai_ak_forecasting';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

    public function get_list($satker_id)
    {
        $this->db->select("a.*, b.nama as satuan_kerja", false);
		$this->db->from("z_wai_ak_forecasting a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.satker_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
        if ($satker_id != 'ALL') {
		    $this->db->where("a.satker_id", $satker_id);
        }
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_ak_forecasting");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}
}
