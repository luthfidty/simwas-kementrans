<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti_tiket_rating_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pasti_tiket_rating';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_rating($tiket_id)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_tiket_rating');
		$this->db->where('tiket_id', $tiket_id);
		$this->db->where('deleted', 0);
		$return = $this->db->get()->row();
		return $return;
	}

	public function cek_rating_pegawai($pegawai_id, $eksternal)
	{
		$this->db->select('a.*, b.id as id_rating');
		$this->db->from('z_pasti_tiket a');
		$this->db->join('z_pasti_tiket_rating b', 'a.id = b.tiket_id AND b.deleted = 0', 'LEFT');
		$this->db->where('a.status', 10);
		if ($pegawai_id != 'ALL') {
			$this->db->where('a.pengaju_id', $pegawai_id);
		}
		if ($eksternal != 'ALL') {
			$this->db->where('a.eksternal', $eksternal);
		}
		$this->db->where('a.deleted', 0);
		$this->db->where('b.id IS NULL');
		$this->db->group_by('a.id');
		$return = $this->db->get()->result();
		return $return;
	}
}
