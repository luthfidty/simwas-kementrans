<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Daftar_hadir_lampiran_model extends BF_Model
{
	protected $table_name 	= 'z_daftar_hadir_lampiran';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($daftar_hadir_id, $kategori)
	{
		$this->db->select('*');
		$this->db->from('z_daftar_hadir_lampiran');
		$this->db->where('daftar_hadir_id', $daftar_hadir_id);
		if ($kategori != 'ALL') {
			$this->db->where('kategori', $kategori);
		}
		$this->db->where('deleted', 0);
		$result = $this->db->get()->result();
		return $result;
	}
}
