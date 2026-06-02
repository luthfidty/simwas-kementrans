<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_kgb_pegawai_model extends BF_Model
{
	protected $table_name 	= 'z_wai_kgb_pegawai';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function cek_by_nip_tahun($nip, $tahun)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_kgb_pegawai");
        $this->db->where("deleted", 0);
        $this->db->where("tahun", $tahun);
        $this->db->where("nip", $nip);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list($tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_kgb_pegawai");
		$this->db->where("deleted", 0);
		$this->db->where("next_tmt >=", $tanggal_awal);
		$this->db->where("next_tmt <=", $tanggal_akhir);
		$this->db->order_by("next_tmt", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}
}
