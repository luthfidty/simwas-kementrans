<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti_tiket_lampiran_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pasti_tiket_lampiran';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($id)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_tiket_lampiran');
		$this->db->where('id', $id);
		$this->db->where('deleted', 0);
		$return = $this->db->get()->row();
		return $return;
	}

	public function get_list($tiket_id, $kode, $kategori)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_tiket_lampiran');
		$this->db->where('tiket_id', $tiket_id);
		if ($kode != 'ALL') {
			$this->db->where('kode', $kode);		
		}
		if ($kategori != 'ALL') {
			$this->db->where('kategori', $kategori);
		}
		$this->db->where('deleted', 0);
		$return = $this->db->get()->result();
		return $return;
	}
}
