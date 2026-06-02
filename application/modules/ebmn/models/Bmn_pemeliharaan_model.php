<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bmn_pemeliharaan_model extends BF_Model
{
	protected $table_name 	= 'z_bmn_pemeliharaan';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_pemeliharaan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_by_kode($kode_pengajuan)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_pemeliharaan");
		$this->db->where("deleted", 0);
		$this->db->where("kode_pengajuan", $kode_pengajuan);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_by_spj($ref_nonperjadin_id)
	{
		if ($ref_nonperjadin_id != '') {
			$this->db->select("*");
			$this->db->from("z_bmn_pemeliharaan");
			$this->db->where("deleted", 0);
			$this->db->where("ref_nonperjadin_id", $ref_nonperjadin_id);
			$result = $this->db->get()->row();
		}
		return $result;
	}

	public function get_list_aset($kategori)
	{
		$this->db->select("a.*");
		if ($kategori == 1) {
			$this->db->from("z_bmn_aset_tik a");
		} else if ($kategori == 2) {
			$this->db->from("z_bmn_aset_non_tik a");
		} else if ($kategori == 3) {
			$this->db->from("z_bmn_aset_alat_angkutan a");
		}
		$this->db->join("z_bmn_peminjaman b", "a.id = b.aset_id AND b.aset_kategori = '$kategori' AND b.deleted = 0", "LEFT");
		$this->db->join("z_bmn_pengembalian c", "b.id = c.peminjaman_id AND c.deleted = 0", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.status !=", 3);
		$this->db->where("a.kategori", $kategori);
		$this->db->group_by("a.id");
		$this->db->order_by("a.nup", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}
}