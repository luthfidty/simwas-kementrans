<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ewai_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_wai';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_summary_diklat($tahun, $pegawai_id, $kategori)
	{
		$this->db->select("SUM(a.jumlah_jam) as jumlah_jam", false);
		$this->db->from("z_wai_diklat a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		$this->db->where("a.tahun", $tahun);
		if ($pegawai_id != 'ALL') {
			$this->db->where("b.id", $pegawai_id);
		}
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		$this->db->where("a.deleted", 0);
        $this->db->order_by("a.tgl_mulai");
		$result = $this->db->get()->row();
		return $result;
	}

    public function get_list_diklat($tahun, $pegawai_id, $kategori)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_wai_diklat a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		$this->db->where("a.tahun", $tahun);
		if ($pegawai_id != 'ALL') {
			$this->db->where("b.id", $pegawai_id);
		}
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		$this->db->where("a.deleted", 0);
        $this->db->order_by("a.tgl_mulai");
		$result = $this->db->get()->result();
		return $result;
	}

    public function get_data_pegawai($pegawai_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("id", $pegawai_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}
}
