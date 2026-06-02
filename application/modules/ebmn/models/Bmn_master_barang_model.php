<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bmn_master_barang_model extends BF_Model
{
	protected $table_name 	= 'z_bmn_master_barang';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

  public function get_barang_list($kondisi, $merek, $tanggal_awal, $tanggal_akhir, $kategori, $status)
  {
    $this->db->select("*");
    $this->db->from("z_bmn_master_barang");
		$this->db->where("deleted", 0);
		$this->db->where("tanggal_perolehan BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($kondisi != 'ALL')
		{
			$this->db->where("kondisi", $kondisi);
		}
		if ($merek != 'ALL')
		{
			$this->db->where("merek", $merek);
		}
		if ($kategori != 'ALL')
		{
			$this->db->where("kategori", $kategori);
		}
		if ($status != 'ALL')
		{
			$this->db->where("status", $status);
		}
		$this->db->order_by("kode", "ASC");
		$this->db->order_by("nup", "ASC");
    $result = $this->db->get()->result();
    return $result;
  }

  public function get_barang_detail($id)
  {
    $this->db->select("*");
    $this->db->from("z_bmn_master_barang");
    $this->db->where("deleted", 0);
    $this->db->where("id", $id);
    $result = $this->db->get()->row();
    return $result;
  }

	public function get_barang_group($field)
	{
		$this->db->select("*");
    $this->db->from("z_bmn_master_barang");
		$this->db->where("deleted", 0);
		$this->db->group_by($field);
		$this->db->order_by("nama", "ASC");
    $result = $this->db->get()->result();
		return $result;
	}
}
