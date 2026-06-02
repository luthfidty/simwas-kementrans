<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti_master_kategori_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pasti_master_kategori';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function soft_delete($id)
	{
		$data = array(
			'deleted' 			=> 1,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where('id', $id);
		$result = $this->db->update('z_pasti_master_kategori', $data);
		return $result;
	}

	public function get_list($layanan_id)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_master_kategori');
		if ($layanan_id != 'ALL') {
			$this->db->where('layanan_id', $layanan_id);
		}
		$this->db->where('deleted', 0);
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_detail($id)
	{
		$this->db->select('a.*, b.nama as layanan_nama', false);
		$this->db->from('z_pasti_master_kategori a');
		$this->db->join('z_pasti_layanan b', 'a.layanan_id = b.id AND b.deleted = 0', 'LEFT');
		$this->db->where('a.id', $id);
		$this->db->where('a.deleted', 0);
		$return = $this->db->get()->row();
		return $return;
	}
}
