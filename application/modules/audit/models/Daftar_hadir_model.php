<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Daftar_hadir_model extends BF_Model
{
	protected $table_name 	= 'z_daftar_hadir';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

    
    public function get_list_daftar_hadir($pelaksana, $pelaksana_bidang_id, $kategori_kegiatan, $tanda_terima, $tanggal_awal, $tanggal_akhir)
    {
        $this->db->select('a.*, b.nama as kabkota, c.nama as provinsi, d.nama as satuan_kerja, e.nama as tim_kerja');
        $this->db->from('z_daftar_hadir a');
        $this->db->join('z_parameter_satker_kabkota b','a.kabkota_id = b.id','LEFT');
        $this->db->join('z_parameter_satker_provinsi c','b.provinsi_id = c.id','LEFT');
        $this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang e","a.pelaksana_bidang_id = e.id","LEFT");
        if ($pelaksana != 'ALL') {
            $this->db->where('a.pelaksana_id', $pelaksana);
        }
        if ($pelaksana_bidang_id != 'ALL') {
            $this->db->where('a.pelaksana_bidang_id', $pelaksana_bidang_id);
        }
        if ($kategori_kegiatan != 'ALL') {
            $this->db->where('a.kategori_kegiatan', $kategori_kegiatan);
        }
        if ($tanda_terima != 'ALL') {
            $this->db->where('a.tanda_terima', $tanda_terima);
        }
		$this->db->where("DATE(a.tanggal_awal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where('a.deleted', 0);
        $result = $this->db->get()->result();
		return $result;
    }
    
    public function get_daftar_hadir_st($internal_id)
    {
        $this->db->select('a.*, b.nama as kabkota, c.nama as provinsi');
        $this->db->from('z_daftar_hadir a');
        $this->db->join('z_parameter_satker_kabkota b','a.kabkota_id = b.id','LEFT');
        $this->db->join('z_parameter_satker_provinsi c','b.provinsi_id = c.id','LEFT');
        $this->db->where('a.internal_id', $internal_id);
        $this->db->where('a.deleted', 0);
        $result = $this->db->get()->result();
		return $result;
    }

    public function get_seminarkit_st($internal_id)
    {
        $this->db->select('a.*, b.nama as kabkota, c.nama as provinsi');
        $this->db->from('z_daftar_hadir a');
        $this->db->join('z_parameter_satker_kabkota b','a.kabkota_id = b.id','LEFT');
        $this->db->join('z_parameter_satker_provinsi c','b.provinsi_id = c.id','LEFT');
        $this->db->where('a.internal_id', $internal_id);
        $this->db->where('a.tanda_terima', 1);
        $this->db->where('a.deleted', 0);
        $result = $this->db->get()->result();
		return $result;
    }

    public function get_daftar_hadir_detail($id)
    {
        $this->db->select('a.*, b.nama as kabkota, c.nama as provinsi, d.nama as pelaksana, e.nama as tim_kerja');
        $this->db->from('z_daftar_hadir a');
        $this->db->join('z_parameter_satker_kabkota b','a.kabkota_id = b.id','LEFT');
        $this->db->join('z_parameter_satker_provinsi c','b.provinsi_id = c.id','LEFT');
        $this->db->join('z_parameter_pegawai_inspektorat d','a.pelaksana_id = d.id','LEFT');
        $this->db->join('z_parameter_pegawai_inspektorat_bidang e','a.pelaksana_bidang_id = e.id','LEFT');
        $this->db->where('a.id', $id);
        $this->db->where('a.deleted', 0);
        $result = $this->db->get()->row();
		return $result;
    }

    public function get_daftar_hadir_akses($pelaksana_bidang_id)
    {
        $this->db->select('*');
        $this->db->from('z_daftar_hadir_akses');
        $this->db->where('pelaksana_bidang_id', $pelaksana_bidang_id);
        $this->db->where('users_id', $this->auth->user_id());
        $this->db->where('deleted', 0);
        $result = $this->db->get()->row();
        if ($result) {
            return true;
        } else {
            return false;
        }
    }
}
