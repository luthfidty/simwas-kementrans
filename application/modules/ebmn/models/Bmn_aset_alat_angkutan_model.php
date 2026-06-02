<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bmn_aset_alat_angkutan_model extends BF_Model
{
	protected $table_name 	= 'z_bmn_aset_alat_angkutan';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function cek_data($kode_barang, $nup)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_aset_alat_angkutan");
		$this->db->where("deleted", 0);
		$this->db->where("kode_barang", $kode_barang);
		$this->db->where("nup", $nup);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data()
	{
		$this->db->select("*");
		$this->db->from("z_bmn_aset_alat_angkutan");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_group($field)
	{
		$this->db->select("*");
		$this->db->from("z_bmn_aset_alat_angkutan");
		$this->db->where("deleted", 0);
		$this->db->group_by($field);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list($kondisi, $kelompok, $merek, $active, $tanggal_awal, $tanggal_akhir, $use_date_filter = true, $status_pinjam = 'ALL')
	{
		$this->db->select("a.*, b.nama as timker");
		$this->db->from("z_bmn_aset_alat_angkutan a");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang b", "a.tim_kerja = b.id AND b.deleted = 0", "LEFT");
		$this->db->where("a.deleted", 0);
		if ($kondisi != 'ALL') {
			$this->db->where("a.kondisi", $kondisi);
		}
		if ($kelompok != 'ALL') {
			$this->db->where("a.kelompok", $kelompok);
		}
		if ($merek != 'ALL') {
			$this->db->where("a.merk", $merek);
		}
		if ($active != 'ALL') {
			$this->db->where("a.active", $active);
		}
		if ($use_date_filter && !empty($tanggal_awal) && !empty($tanggal_akhir)) {
			$this->db->where("a.tanggal_perolehan BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		}

		// Filter status peminjaman (Aset Alat Angkutan) - aset_kategori = 3
		if ($status_pinjam !== 'ALL' && $status_pinjam !== null && $status_pinjam !== '') {
			$status_pinjam = (string) $status_pinjam;

			$activeLoanSubquery = "EXISTS (
				SELECT 1
				FROM z_bmn_peminjaman b2
				LEFT JOIN z_bmn_pengembalian c2 ON b2.id = c2.peminjaman_id AND c2.deleted = 0
				WHERE b2.aset_id = a.id
				  AND b2.aset_kategori = 3
				  AND b2.deleted = 0
				  AND b2.pengajuan_status IN (2,4,5,7)
				  AND c2.id IS NULL
			)";

			if ($status_pinjam === '1') {
				$this->db->where($activeLoanSubquery, null, false);
			} elseif ($status_pinjam === '0') {
				$this->db->where("NOT " . $activeLoanSubquery, null, false);
			}
		}

		$this->db->order_by("a.active", "DESC");
		$this->db->order_by("a.id", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_filter($kategori, $jenis, $merek, $tahun_perolehan, $search_value, $sort_nup, $tanggal_pinjam)
	{
		$this->db->select("a.*, b.id as peminjaman_id, c.id as pengembalian_id");
		$this->db->from("z_bmn_aset_alat_angkutan a");
		
		// Join dengan tabel peminjaman dan pengembalian
		$this->db->join("z_bmn_peminjaman b", "a.id = b.aset_id AND b.aset_kategori = 3 AND b.deleted = 0", "LEFT");
		$this->db->join("z_bmn_pengembalian c", "b.id = c.peminjaman_id AND c.deleted = 0", "LEFT");

		if ($tanggal_pinjam != null) {
			// Hilangkan aset yang masih dipinjam dalam rentang tanggal filter DAN belum dikembalikan
			$this->db->where("NOT EXISTS (
				SELECT 1
				FROM z_bmn_peminjaman b2
				WHERE b2.aset_id = a.id
				  AND b2.aset_kategori = 3
				  AND b2.tanggal_peminjaman <= '$tanggal_pinjam'
				  AND (b2.tanggal_pengembalian IS NULL OR b2.tanggal_pengembalian >= '$tanggal_pinjam')
				  AND b2.pengajuan_status NOT IN (3, 6, 8)
				  AND b2.deleted = 0
				  AND NOT EXISTS (
					  SELECT 1
					  FROM z_bmn_pengembalian c2
					  WHERE c2.peminjaman_id = b2.id
						AND c2.deleted = 0
				  )
			)");
		}

		$this->db->where("a.deleted", 0);
		$this->db->where("a.active", 1);
		$this->db->where("a.status !=", 3);

		// Filter berdasarkan pencarian
		if (trim($search_value) != '') {
			$this->db->group_start(); // Mulai grup pencarian
			$this->db->like("a.nama_barang", $search_value);
			$this->db->or_like('a.merk', $search_value);
			$this->db->or_like('a.nup', $search_value);
			$this->db->group_end();
		} else {
			// Filter kategori, jenis, merek, dan tahun perolehan
			if ($kategori != null) {
				for ($i = 0; $i < count($kategori); $i++) {
					$filter['kategori'][] = $kategori[$i];
				}
				$impkategori = "'" . implode("', '", $filter['kategori']) . "'";
				$this->db->where("a.kategori IN ($impkategori)");
			}
			if ($jenis != null) {
				for ($i = 0; $i < count($jenis); $i++) {
					$filter['jenis'][] = $jenis[$i];
				}
				$impjenis = "'" . implode("', '", $filter['jenis']) . "'";
				$this->db->where("a.nama_barang IN ($impjenis)");
			}
			if ($merek != null) {
				for ($i = 0; $i < count($merek); $i++) {
					$filter['merek'][] = $merek[$i];
				}
				$impmerek = "'" . implode("', '", $filter['merek']) . "'";
				$this->db->where("a.merk IN ($impmerek)");
			}
			if ($tahun_perolehan != null) {
				for ($i = 0; $i < count($tahun_perolehan); $i++) {
					$filter['tahun_perolehan'][] = $tahun_perolehan[$i];
				}
				$imptahun_perolehan = "'" . implode("', '", $filter['tahun_perolehan']) . "'";
				$this->db->where("YEAR(a.tanggal_perolehan) IN ($imptahun_perolehan)");
			}
		}

		// Menghindari duplikasi row dengan GROUP BY
		$this->db->group_by("a.id");

		// Sorting berdasarkan NUP
		if ($sort_nup != '') {
			$this->db->order_by("a.nup", "ASC");
		} else {
			$this->db->order_by("a.nup", "DESC");
		}
		
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail($id)
	{
		$this->db->select("a.*, b.nama as timker");
		$this->db->from("z_bmn_aset_alat_angkutan a");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang b","a.tim_kerja = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $id);
		$result = $this->db->get()->row();
		return $result;
	}
}
