<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_ak_kenaikan_model extends BF_Model
{
	protected $table_name 	= 'z_wai_ak_kenaikan';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($pegawai_nip, $tahun, $bulan)
	{
		$this->db->select("a.*, b.jabatan_eksisting, b.jabatan_target", false);
		$this->db->from("z_wai_ak_kenaikan a");
		$this->db->join("z_wai_ak_jenjang b","a.jenjang_id = b.id AND b.deleted = 0","LEFT");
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

	public function get_kenaikan_pegawai($kategori, $pegawai_nip, $tahun, $bulan)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_ak_kenaikan");
		$this->db->where("deleted", 0);
		$this->db->where("pegawai_nip", $pegawai_nip);
		$this->db->where("tahun", $tahun);
		if ($bulan != 'ALL') {
			$this->db->where("bulan", $bulan);
		}
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$result = $this->db->get()->row();
		return $result;
	}
}
