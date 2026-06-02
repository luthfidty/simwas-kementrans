<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bmn_peminjaman_model extends BF_Model
{
	protected $table_name 	= 'z_bmn_peminjaman';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_st_detail($id)
	{
		$this->db->select("a.*, b.nomor as nomor_st");
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function check_duplicate($peminjaman_id, $aset_kategori, $aset_id, $tanggal_peminjaman, $tanggal_pengembalian)
	{
		$this->db->select("*", false);
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("(deleted = 0 AND id != '$peminjaman_id' AND pengajuan_status IN('0','1','2') AND aset_id = '$aset_id' AND aset_kategori = '$aset_kategori' AND tanggal_peminjaman BETWEEN '$tanggal_peminjaman' AND '$tanggal_pengembalian') OR (deleted = 0 AND id != '$peminjaman_id' AND pengajuan_status IN('0','1','2') AND aset_id = '$aset_id' AND aset_kategori = '$aset_kategori' AND tanggal_pengembalian BETWEEN '$tanggal_peminjaman' AND '$tanggal_pengembalian') OR (deleted = 0 AND id != '$peminjaman_id' AND pengajuan_status IN('0','1','2') AND aset_id = '$aset_id' AND aset_kategori = '$aset_kategori' AND tanggal_peminjaman <= '$tanggal_peminjaman' AND tanggal_pengembalian >= '$tanggal_pengembalian')");
		$this->db->order_by("tanggal_peminjaman","ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_peminjaman_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pegawai_id, $status_pengajuan, $waktu_pengembalian)
	{
        $today = date('Y-m-d');

		$this->db->select("a.*, b.id as pengembalian_id, b.kode as kode_pengembalian, b.nomor as nomor_pengembalian", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_bmn_pengembalian b","a.id = b.peminjaman_id AND b.deleted = 0","LEFT");
		if ($waktu_pengembalian != 'ALL') 
		{
			$this->db->where("a.pengajuan_status = '7'");
			$this->db->where("a.tanggal_pengembalian < '$today'");
			$this->db->where("b.id", null);
		} else {
			if ($status_pengajuan != 'ALL') 
			{
				$this->db->where("a.pengajuan_status", $status_pengajuan);
			}
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tanggal_peminjaman BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($pelaksana_id != 'ALL') 
		{
			$this->db->where("a.pelaksana_id", $pelaksana_id);
		}
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		$this->db->order_by("a.tanggal_peminjaman","DESC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_pengembalian_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pegawai_id, $status_pengajuan, $perpanjangan)
	{
        $today = date('Y-m-d');

		$this->db->select("a.*, b.id as pengembalian_id, b.kode as kode_pengembalian, b.nomor as nomor_pengembalian, b.tanggal as tanggal_kembali, b.perpanjangan as perpanjangan_pengembalian, b.pengajuan_status as pengajuan_status_pengembalian", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_bmn_pengembalian b","a.id = b.peminjaman_id AND b.deleted = 0");
		if ($status_pengajuan != 'ALL') 
		{
			$this->db->where("b.pengajuan_status", $status_pengajuan);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tanggal_peminjaman BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($pelaksana_id != 'ALL') 
		{
			$this->db->where("a.pelaksana_id", $pelaksana_id);
		}
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		if ($perpanjangan != 'ALL') 
		{
			if ($perpanjangan == '1') {
				$this->db->where("b.perpanjangan", 1);
			} else {
				$this->db->where("b.perpanjangan", 0);
			}
		}
		$this->db->order_by("a.tanggal_peminjaman","DESC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$result = $this->db->get()->result();
		return $result;
	}
}