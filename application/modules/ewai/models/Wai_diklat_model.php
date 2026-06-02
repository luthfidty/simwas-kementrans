<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_diklat_model extends BF_Model
{
	protected $table_name 	= 'z_wai_diklat';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_pegawai($nip, $satker)
	{
		$this->db->select("a.*, b.nama as satuan_kerja", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id AND b.deleted = 0 AND a.users_id != 0");
		$this->db->join("z_manajemen_auditee c","a.auditee_id = c.id AND c.deleted = 0");
		if ($nip != 'ALL')
		{
			$this->db->where("a.nip", $nip);
		}
		if ($satker != 'ALL')
		{
			$this->db->where("a.inspektorat_id", $satker);
		}
		$this->db->where("c.esselon_id", 10);
		$this->db->where("a.nip >", 0);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.nip");
		$this->db->order_by("a.nama");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_jumlah_jp($tanggal_awal, $tanggal_akhir, $kategori, $nip)
	{
		$this->db->select("SUM(a.jumlah_jam) as jam_pelajaran", false);
		$this->db->from("z_wai_diklat a");
		$this->db->where("a.tgl_mulai BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($kategori != 'ALL')
		{
			$this->db->where("a.kategori", $kategori);
		}
		if ($nip != 'ALL')
		{
			$this->db->where("a.nip", $nip);
		}
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.nip");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_jp($tanggal_awal, $tanggal_akhir, $kategori, $nip, $satker)
	{
		$this->db->select("a.*, b.nip, b.nama as nama_pegawai, c.nama as satuan_kerja", false);
		$this->db->from("z_wai_diklat a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.inspektorat_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.tgl_mulai BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($kategori != 'ALL')
		{
			$this->db->where("a.kategori", $kategori);
		}
		if ($nip != 'ALL')
		{
			$this->db->where("a.nip", $nip);
		}
		if ($satker != 'ALL')
		{
			$this->db->where("b.inspektorat_id", $satker);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.kategori");
		$this->db->order_by("a.tgl_mulai");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_kompetensi_pegawai($nip, $kompetensi_id)
	{
		$this->db->select("a.*, b.nip, b.nama as nama_pegawai, c.nama as satuan_kerja", false);
		$this->db->from("z_wai_diklat a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.inspektorat_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.nip", $nip);
		$this->db->where("a.kompetensi_id", $kompetensi_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.kategori");
		$this->db->order_by("a.tgl_mulai");
		$result = $this->db->get()->result();
		return $result;
	}
}
