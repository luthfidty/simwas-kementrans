<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_kompetensi_model extends BF_Model
{
	protected $table_name 	= 'z_wai_kompetensi';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

    function get_list(){
        $this->db->select("*", false);
		$this->db->from("z_wai_kompetensi");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
    }

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_kompetensi");
		$this->db->where("deleted", 0);
        $this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	function get_kompetensi($tahun, $kategori_id, $subkategori_id, $jenis_id, $subjenis_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_kompetensi");
		$this->db->where("deleted", 0);
		if ($tahun != '') {
			$this->db->where("tahun", $tahun);
		}
		$this->db->where("kategori_id", $kategori_id);
		$this->db->where("subkategori_id", $subkategori_id);
		$this->db->where("jenis_id", $jenis_id);
		$this->db->where("subjenis_id", $subjenis_id);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_mapping($tanggal_awal, $tanggal_akhir, $kategori, $nip, $satker, $kompetensi, $status)
	{
		$this->db->select("a.*, b.nip, b.nama as nama_pegawai, c.nama as satuan_kerja, d.nama as kompetensi", false);
		$this->db->from("z_wai_diklat a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.inspektorat_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_wai_kompetensi d","a.kompetensi_id = d.id AND d.deleted = 0","LEFT");
		$this->db->where("a.tgl_mulai BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		if ($nip != 'ALL') {
			$this->db->where("a.nip", $nip);
		}
		if ($satker != 'ALL') {
			$this->db->where("b.inspektorat_id", $satker);
		}
		if ($kompetensi != 'ALL') {
			$this->db->where("a.kompetensi_id", $kompetensi);
		}
		if ($status != 'ALL') {
			if ($status == '1') {
				$this->db->where("a.kompetensi_id !=", 0);
			} else {
				$this->db->where("a.kompetensi_id", 0);
			}
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.kategori");
		$this->db->order_by("a.tgl_mulai");
		$result = $this->db->get()->result();
		return $result;
	}
}
