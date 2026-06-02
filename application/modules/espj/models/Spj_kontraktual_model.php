<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_kontraktual_model extends BF_Model
{
	protected $table_name 	= 'z_spj_kontraktual';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

    public function get_manajemen_pegawai($pegawai_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("id",$pegawai_id);
		$this->db->where("deleted",0);
		$result = $this->db->get()->row();
		return $result;
	}

    public function get_user_pegawai($users_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$users_id);
		$this->db->where("deleted",0);
		$result = $this->db->get()->row();
		return $result;
	}

    public function get_kontraktual_spj($spj_kontraktual_id)
	{
		$this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja", false);
		$this->db->from("z_spj_kontraktual a");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.id", $spj_kontraktual_id);
		$this->db->where("a.deleted",0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_kontraktual_spj($tanggal_awal, $tanggal_akhir, $pelaksana_id)
	{
		$this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja", false);
		$this->db->from("z_spj_kontraktual a");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.tanggal_mulai_kontrak BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.satker_id", $pelaksana_id);
		}
		$this->db->where("a.deleted",0);
		$this->db->order_by("a.tanggal_mulai_kontrak");
		$result = $this->db->get()->result();
		return $result;
	}

    public function get_detail_kontraktual_spj($spj_kontraktual_id, $kategori)
	{
		$this->db->select("a.*, b.nama as akun_nama", false);
		$this->db->from("z_spj_kontraktual_detail a");
		$this->db->join("z_parameter_spj_jenis_belanja_sub b","a.nomor = b.akun AND b.deleted = 0","LEFT");
		$this->db->where("a.spj_kontraktual_id", $spj_kontraktual_id);
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.nomor");
		$result = $this->db->get()->result();
		return $result;
	}

    public function get_bukti_kontraktual_spj($spj_kontraktual_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_kontraktual_lampiran");
		$this->db->where("spj_kontraktual_id", $spj_kontraktual_id);
		$this->db->where("deleted", 0);
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$result = $this->db->get()->result();
		return $result;
	}
}