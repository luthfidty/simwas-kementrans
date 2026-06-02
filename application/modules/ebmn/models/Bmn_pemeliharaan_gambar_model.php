<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bmn_pemeliharaan_gambar_model extends BF_Model
{
	protected $table_name 	= 'z_bmn_pemeliharaan_gambar';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($pemeliharaan_id, $kategori)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_pemeliharaan_gambar");
		$this->db->where("deleted", 0);
		if ($pemeliharaan_id != 'ALL') {
			$this->db->where("pemeliharaan_id", $pemeliharaan_id);
		}
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$result = $this->db->get()->result();
		return $result;
	}
}
