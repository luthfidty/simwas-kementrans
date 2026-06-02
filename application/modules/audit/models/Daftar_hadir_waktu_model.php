<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Daftar_hadir_waktu_model extends BF_Model
{
	protected $table_name 	= 'z_daftar_hadir_waktu';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function cek_tanggal($daftar_hadir_id, $tanggal)
	{
		$this->db->select('*');
        $this->db->from('z_daftar_hadir_waktu');
        $this->db->where('daftar_hadir_id', $daftar_hadir_id);
		if ($tanggal != 'ALL') {
        	$this->db->where('tanggal', $tanggal);
		}
        $result = $this->db->get()->row();
		return $result;
	}

	public function get_list($daftar_hadir_id)
	{
		$this->db->select('*');
        $this->db->from('z_daftar_hadir_waktu');
        $this->db->where('daftar_hadir_id', $daftar_hadir_id);
        $this->db->where('deleted', 0);
        $this->db->order_by('tanggal');
        $this->db->order_by('jam_awal');
        $this->db->group_by('tanggal');
        $result = $this->db->get()->result();
		return $result;
	}

	public function get_detail($id)
	{
		$this->db->select('*');
        $this->db->from('z_daftar_hadir_waktu');
        $this->db->where('id', $id);
        $this->db->where('deleted', 0);
        $result = $this->db->get()->row();
		return $result;
	}
}
