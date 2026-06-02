<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Anggaran_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_anggaran';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	function getPokNilai($tahun, $kode_sts_history, $r_anggaran, $bulan_awal, $bulan_akhir) {
		// Daftar bulan dalam bentuk kolom
		$pok_nilai_columns = [];
		for ($i = $bulan_awal; $i <= $bulan_akhir; $i++) {
			// Hilangkan awalan nol pada angka
			$index = ltrim($i, '0');
			$pok_nilai_columns[] = "SUM(pok_nilai_$index) as pok_nilai_$index";
		}
	
		// Tambahkan kolom total
		$pok_nilai_columns[] = "SUM(total) as total";
	
		// Gabungkan kolom menjadi string untuk SELECT
		$select_columns = implode(", ", $pok_nilai_columns);
	
		// Query ke database
		$this->db->select($select_columns, false);
		$this->db->from("z_anggaran");
		$this->db->where("tahun", $tahun);
		$this->db->where("kode_sts_history", $kode_sts_history);
		$this->db->where("kode_kegiatan", $r_anggaran->kode_kegiatan);
		$this->db->where("kode_output", $r_anggaran->kode_output);
		$this->db->where("kode_suboutput", $r_anggaran->kode_rincian_output);
		$this->db->where("kode_komponen", $r_anggaran->kode_detail_ro);
	
		$anggaran_rpd = $this->db->get()->row();
	
		// Hitung summary nilai pok_nilai
		$pok_nilai_summary = 0;
		for ($i = $bulan_awal; $i <= $bulan_akhir; $i++) {
			$column = "pok_nilai_" . ltrim($i, '0'); // Hilangkan awalan nol
			$pok_nilai_summary += isset($anggaran_rpd->$column) ? $anggaran_rpd->$column : 0;
		}
	
		// Tambahkan summary ke hasil
		$anggaran_rpd->pok_nilai_summary = $pok_nilai_summary;
	
		return $anggaran_rpd;
	}
}
