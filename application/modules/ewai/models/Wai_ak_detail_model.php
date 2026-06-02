<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_ak_detail_model extends BF_Model
{
	protected $table_name 	= 'z_wai_ak_detail';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($pegawai_nip, $tahun, $bulan)
	{
		$this->db->select("a.*, b.nama as koefisien_nama, c.jabatan_eksisting, c.jabatan_target", false);
		$this->db->from("z_wai_ak_detail a");
		$this->db->join("z_wai_ak_koefisien b","a.koefisien_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_wai_ak_jenjang c","a.jenjang_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pegawai_nip", $pegawai_nip);
		$this->db->where("a.tahun", $tahun);
		if ($bulan != 'ALL') {
			$this->db->where("a.bulan", $bulan);
		}
		$this->db->order_by("a.bulan", "DESC");
		$result = $this->db->get()->row();
		return $result;
	}
}
