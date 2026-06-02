<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Daftar_hadir_pegawai_model extends BF_Model
{
	protected $table_name 	= 'z_daftar_hadir_pegawai';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($id)
	{
		$this->db->select('*');
        $this->db->from('z_daftar_hadir_pegawai');
        $this->db->where('id', $id);
        $this->db->where('deleted', 0);
        $result = $this->db->get()->row();
		return $result;
	}

	public function get_group_by_name($daftar_hadir_id, $tanggal, $kategori)
	{
		$this->db->select('*, jam_checkin as jam_masuk, jam_checkout as jam_keluar');
        $this->db->from('z_daftar_hadir_pegawai');
		if ($daftar_hadir_id != 'ALL') {
			$this->db->where('daftar_hadir_id', $daftar_hadir_id);
		}
		if ($tanggal != 'ALL') {
        	$this->db->where('tanggal', $tanggal);
		}
		if ($kategori != 'ALL') {
			$this->db->where('kategori', $kategori);
		}
        $this->db->where('deleted', 0);
        $this->db->order_by('nama');
        $this->db->group_by('nama');
        $result = $this->db->get()->result();
		return $result;
	}

	public function get_presensi_by_name($daftar_hadir_id, $tanggal, $nama, $kategori)
	{
		$this->db->select('*');
        $this->db->from('z_daftar_hadir_pegawai');
        $this->db->where('daftar_hadir_id', $daftar_hadir_id);
		if ($tanggal != 'ALL') {
			$this->db->where('tanggal', $tanggal);
		}
		if ($kategori != 'ALL') {
			$this->db->where('kategori', $kategori);
		}
        $this->db->where('nama', $nama);
        $this->db->where('deleted', 0);
        $result = $this->db->get()->row();
		return $result;
	}

	public function get_presensi_by_name2($daftar_hadir_id, $tanggal, $nama, $kategori)
    {
        $this->db->select('p.*');
        $this->db->from('z_daftar_hadir_pegawai p');
        $this->db->join('z_daftar_hadir_waktu w', 'p.daftar_hadir_id = w.daftar_hadir_id AND p.tanggal = w.tanggal', 'inner');
        $this->db->where('w.daftar_hadir_id', $daftar_hadir_id);
        if ($tanggal != 'ALL') {
            $this->db->where('w.tanggal', $tanggal);
        }
        if ($kategori != 'ALL') {
            $this->db->where('p.kategori', $kategori);
        }
        $this->db->where('p.nama', $nama);
        $this->db->where('p.deleted', 0);
        $this->db->where('w.deleted', 0);
        return $this->db->get()->row();
    }

	public function get_list_by_name($daftar_hadir_id, $tanggal, $nama, $kategori)
	{
		$this->db->select('*');
        $this->db->from('z_daftar_hadir_pegawai');
		$this->db->where('daftar_hadir_id', $daftar_hadir_id);
		if ($tanggal != 'ALL') {
        	$this->db->where('tanggal', $tanggal);
		}
		if ($kategori != 'ALL') {
			$this->db->where('kategori', $kategori);
		}
        $this->db->where('nama', $nama);
        $this->db->where('deleted', 0);
        $this->db->order_by('kategori');
        $this->db->order_by('tanggal');
        $result = $this->db->get()->result();
		return $result;
	}

	public function get_all_pegawai()
	{
		$this->db->select('a.id, a.nama, a.jabatan_simpatik as jabatan');
        $this->db->from('z_manajemen_auditor a');
        $this->db->where('a.deleted', 0);
        $this->db->where('a.users_id !=', 0);
        $this->db->where('a.active', 1);
        $this->db->where('a.internal', 1);
        $this->db->order_by('a.nama');
        return $this->db->get()->result();
	}

	public function get_pegawai_by_id($pegawai_id)
	{
		$this->db->select('a.id, a.nama, a.jabatan_simpatik as jabatan');
		$this->db->from('z_manajemen_auditor a');
		$this->db->where('a.deleted', 0);
		$this->db->where('a.id', $pegawai_id);
		return $this->db->get()->row();
	}

}
