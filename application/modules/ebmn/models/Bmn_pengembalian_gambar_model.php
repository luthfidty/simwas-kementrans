<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bmn_pengembalian_gambar_model extends BF_Model
{
	protected $table_name 	= 'z_bmn_pengembalian_gambar';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($peminjaman_id, $kategori)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_pengembalian_gambar");
		$this->db->where("deleted", 0);
		if ($peminjaman_id != 'ALL') {
			$this->db->where("peminjaman_id", $peminjaman_id);
		}
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$result = $this->db->get()->result();
		return $result;
	}
}
