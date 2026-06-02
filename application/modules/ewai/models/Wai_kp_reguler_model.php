<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_kp_reguler_model extends BF_Model
{
	protected $table_name 	= 'z_wai_kp_reguler';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($satker_id)
	{
		$this->db->select("a.*, b.nama, b.jabatan, c.nama as jenjang", false);
		$this->db->from("z_wai_kp_reguler a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_nip = b.nip AND b.deleted = 0","LEFT");
		$this->db->join("z_wai_ak_jenjang c","a.jenjang_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($satker_id != 'ALL') {
			$this->db->where("b.inspektorat_id", $satker_id);
		}
        $this->db->order_by("b.nama");
        $result = $this->db->get()->result();
		return $result;
	}

    public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_kp_reguler");
		$this->db->where("deleted", 0);
        $this->db->where("id", $id);
        $result = $this->db->get()->row();
		return $result;
	}
}
