<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti_master_kategori_sub_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pasti_master_kategori_sub';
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
		$result = $this->db->update('z_pasti_master_kategori_sub', $data);
		return $result;
	}

	public function get_list($kategori_id)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_master_kategori_sub');
		if ($kategori_id != 'ALL') {
			$this->db->where('kategori_id', $kategori_id);
		}
		$this->db->where('deleted', 0);
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_detail($id)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_master_kategori_sub');
		$this->db->where('id', $id);
		$this->db->where('deleted', 0);
		$return = $this->db->get()->row();
		return $return;
	}	
}
