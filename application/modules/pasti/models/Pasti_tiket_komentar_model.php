<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti_tiket_komentar_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pasti_tiket_komentar';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($tiket_id)
	{
		$this->db->select('a.*, b.nama as nama_pegawai, b.foto as foto_pegawai');
		$this->db->from('z_pasti_tiket_komentar a');
		$this->db->join('z_manajemen_auditor b', 'a.pegawai_id = b.id AND b.deleted = 0', 'LEFT');
		$this->db->where('a.tiket_id', $tiket_id);
		$this->db->where('a.deleted', 0);
		$this->db->order_by('a.created_on', 'ASC');
		$return = $this->db->get()->result();
		return $return;
	}
}
