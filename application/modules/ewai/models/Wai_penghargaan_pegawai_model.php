<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_penghargaan_pegawai_model extends BF_Model
{
	protected $table_name 	= 'z_wai_penghargaan_pegawai';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_penghargaan_pegawai");
		$this->db->where("deleted", 0);
		if ($tahun != 'ALL') {
			$this->db->where("tahun", $tahun);
		}
		$this->db->order_by("tahun", "DESC");
		return $this->db->get()->result();
	}
}
