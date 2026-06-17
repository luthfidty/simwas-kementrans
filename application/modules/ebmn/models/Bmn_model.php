<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bmn_model extends BF_Model
{
	protected $table_name 	= 'z_bmn';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_gambar_list($bmn_master_id, $bmn_master_kategori)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_master_gambar");
		$this->db->where("deleted", 0);
		$this->db->where("bmn_master_id", $bmn_master_id);
		$this->db->where("bmn_master_kategori", $bmn_master_kategori);
		$this->db->order_by("thumbnail", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_gambar_detail($id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_master_gambar");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_aset_image_list($bmn_aset_kategori, $bmn_aset_id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_aset_image");
		$this->db->where("deleted", 0);
		$this->db->where("bmn_aset_kategori", $bmn_aset_kategori);
		$this->db->where("bmn_aset_id", $bmn_aset_id);
		$this->db->order_by("thumbnail", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_aset_dokumen_list($bmn_aset_kategori, $bmn_aset_id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_aset_dokumen");
		$this->db->where("deleted", 0);
		$this->db->where("bmn_aset_kategori", $bmn_aset_kategori);
		$this->db->where("bmn_aset_id", $bmn_aset_id);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_aset_image_detail($id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_aset_image");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_aset_detail($id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_aset_image");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_master($id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_master");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function check_order($kategori, $id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("aset_kategori", $kategori);
		$this->db->where("aset_id", $id);
		$this->db->where("status_master IN ('1','3')");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data_peminjam($users_id)
	{
		$this->db->select("a.*, b.nama as satuan_kerja");
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.users_id", $users_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data_pegawai($pegawai_id)
	{
		$this->db->select("a.*, b.nama as satuan_kerja");
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $pegawai_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data_kop_surat()
	{
		$this->db->select("*");
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->where("id", 1);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data_pesanan($users_id)
    {
        $this->db->select("*");
        $this->db->from("z_bmn_peminjaman");
        $this->db->where("deleted", 0);
        $this->db->where("created_by", $users_id); // Diubah menjadi created_by
        $this->db->where("pengajuan_status", 0);
        $this->db->order_by("created_on","DESC");
        $result = $this->db->get()->result();
        return $result;
    }

	public function get_data_pesanan_proses($users_id)
    {
        $this->db->select("*");
        $this->db->from("z_bmn_peminjaman");
        $this->db->where("deleted", 0);
        $this->db->where("created_by", $users_id); // Diubah menjadi created_by
        $this->db->where("pengajuan_status IN ('1','2','4','5')");
        $this->db->order_by("kode_pengajuan","DESC");
        $result = $this->db->get()->result();
        return $result;
    }

	public function get_data_pesanan_terima($users_id)
    {
        $this->db->select("*");
        $this->db->from("z_bmn_peminjaman");
        $this->db->where("deleted", 0);
        $this->db->where("created_by", $users_id); // Diubah menjadi created_by
        $this->db->where("pengajuan_status", 7);
        $this->db->where("status_master", 1);
        $this->db->order_by("kode_pengajuan","DESC");
        $result = $this->db->get()->result();
        return $result;
    }

	public function get_data_pesanan_tolak($users_id)
    {
        $this->db->select("*");
        $this->db->from("z_bmn_peminjaman");
        $this->db->where("deleted", 0);
        $this->db->where("created_by", $users_id); // Diubah menjadi created_by
        $this->db->where("pengajuan_status IN ('3','6','8')");
        $this->db->order_by("kode_pengajuan","DESC");
        $result = $this->db->get()->result();
        return $result;
    }

	public function get_data_pesanan_pengembalian($users_id)
    {
        $this->db->select("a.*, b.kode, b.tanggal as tanggal_kembali, b.kondisi, b.pengajuan_status as pengajuan_status_pengembalian, b.kondisi as kondisi_pengembalian");
        $this->db->from("z_bmn_peminjaman a");
        $this->db->join("z_bmn_pengembalian b","a.id = b.peminjaman_id AND b.deleted = 0");
        $this->db->where("a.deleted", 0);
        $this->db->where("a.created_by", $users_id); // Diubah menjadi created_by
        $this->db->where("a.pengajuan_status", 7);
        $this->db->where("b.pengajuan_status !=", 7);
        $this->db->where("a.status_master", 2);
        $this->db->order_by("b.tanggal","ASC");
        $result = $this->db->get()->result();
        return $result;
    }

	public function get_data_pesanan_selesai($users_id)
    {
        // PERHATIKAN BARIS INI: Kita panggil paksa a.file_scan_surat dan a.file_scan_pengembalian
        $this->db->select("a.*, a.file_scan_surat, a.file_scan_pengembalian, b.kode, b.tanggal as tanggal_kembali, b.kondisi, b.pengajuan_status as pengajuan_status_pengembalian, b.kondisi as kondisi_pengembalian", FALSE);
        $this->db->from("z_bmn_peminjaman a");
        $this->db->join("z_bmn_pengembalian b","a.id = b.peminjaman_id AND b.deleted = 0");
        $this->db->where("a.deleted", 0);
        $this->db->where("a.created_by", $users_id); // Diubah menjadi created_by
        $this->db->where("b.pengajuan_status", 7);
        $this->db->where("a.status_master", 2);
        $this->db->order_by("b.kode","DESC");
        $result = $this->db->get()->result();
        return $result;
    }
	public function get_data_transaksi_peminjaman($id)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data_history($aset_kategori, $aset_id)
	{
		$this->db->select("a.*, b.id as pengembalian_id, b.kondisi as kondisi_pengembalian, b.pengajuan_status as pengajuan_status_pengembalian, b.tanggal as tanggal_pengembalian2");
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_bmn_pengembalian b","a.id = b.peminjaman_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.aset_kategori", $aset_kategori);
		$this->db->where("a.aset_id", $aset_id);
		$this->db->order_by("a.tanggal_peminjaman","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_pengembalian($pegawai_id, $waktu_pengembalian)
	{
		$today = date('Y-m-d');
		$this->db->select("*");
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		if ($pegawai_id != 'ALL') {
			$this->db->where("pegawai_id", $pegawai_id);
		}
		if ($waktu_pengembalian != 'ALL') {
			if ($waktu_pengembalian == 1) {
				$this->db->where("tanggal_pengembalian < '$today'");
			} else if ($waktu_pengembalian == 2) {
				$this->db->where("tanggal_pengembalian", $today);
			}
		}
		$this->db->where("pengajuan_status", 7);
		$this->db->where("status_master", 1);
		$this->db->order_by("tanggal_pengembalian","ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_pengembalian_overdue($pegawai_id)
	{
		$today = date('Y-m-d');

		$this->db->select("*");
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("pegawai_id", $pegawai_id);
		$this->db->where("pengajuan_status", 7);
		$this->db->where("status_master", 1);
		$this->db->where("tanggal_pengembalian < ", $today);
		$this->db->order_by("tanggal_pengembalian","ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_pemeliharaan($pegawai_id)
	{
		$this->db->select("a.*, b.nomor as nomor_peminjaman, b.kode_pengajuan as kode_pengajuan_peminjaman");
		$this->db->from("z_bmn_pemeliharaan a");
		$this->db->join("z_bmn_peminjaman b","a.ref_peminjaman_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pegawai_id", $pegawai_id);
		$this->db->order_by("a.tanggal_pengajuan");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_pemeliharaan_aset($kategori, $id)
	{
		$this->db->select("a.*, b.nomor as nomor_peminjaman, b.kode_pengajuan as kode_pengajuan_peminjaman");
		$this->db->from("z_bmn_pemeliharaan a");
		$this->db->join("z_bmn_peminjaman b","a.ref_peminjaman_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.aset_kategori", $kategori);
		$this->db->where("a.aset_id", $id);
		$this->db->order_by("a.tanggal_pengajuan");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_peminjaman_block($pegawai_id, $kategori)
	{
		$today = date('Y-m-d');
		$this->db->select("*");
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("pegawai_id", $pegawai_id);
		$this->db->where("aset_kategori", $kategori);
		$this->db->where("pengajuan_status", 7);
		$this->db->where("tanggal_pengembalian <", $today);
		$this->db->where("status_master", 1);
		$this->db->order_by("tanggal_pengembalian","ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_user($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("users_id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penugasan($internal_id)
	{
		$this->db->select("a.*, b.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_dokumen_peminjaman($users_id)
    {
        // Langsung panggil a.pegawai_nama karena kolomnya ada di tabel z_bmn_peminjaman
        $this->db->select("a.*, a.pegawai_nama as nama_peminjam");
        $this->db->from("z_bmn_peminjaman a");
        $this->db->where("a.deleted", 0);
        $this->db->where("a.file_scan_surat !=", "");
        $this->db->where("a.file_scan_surat IS NOT NULL");
        $this->db->order_by("a.id", "DESC");
        return $this->db->get()->result();
    }

    public function get_dokumen_pengembalian($users_id)
    {
        // Langsung panggil a.pegawai_nama dan join ke tabel pengembalian
        $this->db->select("a.*, a.pegawai_nama as nama_peminjam, b.tanggal as tanggal_kembali");
        $this->db->from("z_bmn_peminjaman a");
        $this->db->join("z_bmn_pengembalian b", "a.id = b.peminjaman_id AND b.deleted = 0", "left");
        $this->db->where("a.deleted", 0);
        $this->db->where("a.file_scan_pengembalian !=", "");
        $this->db->where("a.file_scan_pengembalian IS NOT NULL");
        $this->db->order_by("a.id", "DESC");
        return $this->db->get()->result();
    }
}
