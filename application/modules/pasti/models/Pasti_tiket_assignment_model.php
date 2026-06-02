<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti_tiket_assignment_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pasti_tiket_assignment';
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
		$result = $this->db->update('z_pasti_tiket_assignment', $data);
		return $result;
	}

	public function get_list($tiket_id, $kategori)
	{
		$this->db->select('a.*, b.nama as assign_from_name, b.foto as assign_from_foto, b.whatsapp as assign_from_whatsapp, b.jabatan as assign_from_jabatan, c.nama as assign_to_name, c.foto as assign_to_foto, c.whatsapp as assign_to_whatsapp, c.jabatan as assign_to_jabatan, d.role as assign_to_role');
		$this->db->from('z_pasti_tiket_assignment a');
		$this->db->join('z_manajemen_auditor b', 'a.assign_from = b.id AND b.deleted = 0', 'LEFT');
		$this->db->join('z_manajemen_auditor c', 'a.assign_to = c.id AND c.deleted = 0', 'LEFT');
		$this->db->join('z_pasti_layanan_agen d', 'c.id = d.pegawai_id AND d.deleted = 0', 'LEFT');
		$this->db->where('a.deleted', 0);
		$this->db->where('a.tiket_id', $tiket_id);
		if ($kategori != 'ALL') {
			$this->db->where('a.kategori', $kategori);
		}
		$this->db->order_by('a.kategori');
		$this->db->order_by('d.role');
		$this->db->order_by('c.nama');
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_detail($id)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_tiket_assignment');
		$this->db->where('id', $id);
		$this->db->where('deleted', 0);
		$return = $this->db->get()->row();
		return $return;
	}
}
