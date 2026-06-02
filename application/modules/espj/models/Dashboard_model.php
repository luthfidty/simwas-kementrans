<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard_model extends BF_Model
{
	protected $table_name 	= 'z_spj';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

  public function get_summary_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("SUM(a.total) as total_biaya", false);
		$this->db->from("z_spj_pelaksana_detail a");
		$this->db->join("z_spj_pelaksana b","a.spj_pelaksana_id = b.id AND b.deleted = 0");
    $this->db->join("z_spj c","a.spj_id = c.id AND c.deleted = 0");
    $this->db->join("z_audit_internal d","a.internal_id = d.id AND d.deleted = 0");
    $this->db->join("z_parameter_spj_jenis_belanja_sub e","c.akun = e.akun AND e.deleted = 0","LEFT");
    $this->db->where("a.deleted", 0);
    $this->db->where("a.sbm_kategori_id !=", 5);
    $this->db->where("d.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($satker_id != 'ALL') { $this->db->where("d.pelaksana_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("c.realisasi_satker_id", $realisasi_satker_id); }
		if ($jenis_belanja_id != 'ALL') { $this->db->where("e.jenis_belanja_id", $jenis_belanja_id); }
		$result = $this->db->get()->row();
		return $result;
  }

  public function get_nilai_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("SUM(a.nominal) as total_biaya", false);
	$this->db->from("z_spby a");
    $this->db->join("z_spj b","a.kode = b.id AND b.deleted = 0");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
    $this->db->join("z_parameter_spj_jenis_belanja_sub d","b.akun = d.akun AND d.deleted = 0","LEFT");
    $this->db->where("a.deleted", 0);
    $this->db->where("a.kategori", "PERJADIN");
    $this->db->where("c.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($satker_id != 'ALL') { $this->db->where("a.satker_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("a.satker_id", $realisasi_satker_id); }
	// if ($jenis_belanja_id != 'ALL') { $this->db->where("d.jenis_belanja_id", $jenis_belanja_id); }
	$result = $this->db->get()->row();
	return $result;
  }

  public function get_summary_honorarium_narsum($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("SUM(a.tarif_total - a.tarif_pph) as total_biaya", false);
		$this->db->from("z_spj_pelaksana_narsum a");
    $this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0");
    $this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
    $this->db->join("z_parameter_spj_jenis_belanja_sub d","b.akun = d.akun AND d.deleted = 0","LEFT");
    $this->db->where("a.deleted", 0);
    $this->db->where("c.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($satker_id != 'ALL') { $this->db->where("c.pelaksana_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("b.realisasi_satker_id", $realisasi_satker_id); }
    if ($jenis_belanja_id != 'ALL') { $this->db->where("d.jenis_belanja_id", $jenis_belanja_id); }
		$result = $this->db->get()->row();
		return $result;
  }

  public function get_nilai_honorarium_narsum($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("SUM(a.nominal) as total_biaya", false);
	$this->db->from("z_spby a");
    $this->db->join("z_spj b","a.kode = b.id AND b.deleted = 0");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
    $this->db->join("z_parameter_spj_jenis_belanja_sub d","b.akun = d.akun AND d.deleted = 0","LEFT");
    $this->db->where("a.deleted", 0);
    $this->db->where("a.kategori", "NARASUMBER");
    $this->db->where("c.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($satker_id != 'ALL') { $this->db->where("a.satker_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("a.satker_id", $realisasi_satker_id); }
	// if ($jenis_belanja_id != 'ALL') { $this->db->where("d.jenis_belanja_id", $jenis_belanja_id); }
	$result = $this->db->get()->row();
	return $result;
  }

  public function get_summary_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("SUM(a.jumlah) as total_biaya", false);
		$this->db->from("z_spj_non_detail a");
    $this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0 AND b.kategori = '2'");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0","LEFT");
    $this->db->join("z_manajemen_auditor d","b.pegawai_id = d.id AND d.deleted = 0","LEFT");
    $this->db->where("a.deleted", 0);
    $this->db->where("b.tanggal_kuitansi BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($satker_id != 'ALL') { $this->db->where("d.inspektorat_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("b.realisasi_satker_id", $realisasi_satker_id); }
    if ($jenis_belanja_id != 'ALL') { $this->db->where("b.jenis_belanja_id", $jenis_belanja_id); }
		$result = $this->db->get()->row();
		return $result;
  }

  public function get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("SUM(a.nominal) as total_biaya", false);
	$this->db->from("z_spby a");
    $this->db->join("z_spj_non b","a.kode = b.id AND b.deleted = 0");
    $this->db->where("a.deleted", 0);
    $this->db->where("a.kategori", "PAKET MEETING");
    $this->db->where("b.tanggal_kuitansi BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($satker_id != 'ALL') { $this->db->where("a.satker_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("a.satker_id", $realisasi_satker_id); }
	if ($jenis_belanja_id != 'ALL') { $this->db->where("b.jenis_belanja_id", $jenis_belanja_id); }
	$result = $this->db->get()->row();
	return $result;
  }

  public function get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("SUM(a.nominal) as total_biaya", false);
	$this->db->from("z_spj_belanja_detail a");
    $this->db->join("z_spj_belanja b","a.spj_belanja_id = b.id AND b.deleted = 0");
    $this->db->where("a.deleted", 0);
    $this->db->where("a.kategori", "PENGELUARAN");
    $this->db->where("b.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
	if ($satker_id != 'ALL') { $this->db->where("b.satker_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("b.realisasi_satker_id", $realisasi_satker_id); }
    if ($jenis_belanja_id != 'ALL') { $this->db->where("b.jenis_belanja_id", $jenis_belanja_id); }
	$result = $this->db->get()->row();
	return $result;
  }

  public function get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("SUM(a.nominal) as total_biaya", false);
	$this->db->from("z_spj_kontraktual_detail a");
    $this->db->join("z_spj_kontraktual b","a.spj_kontraktual_id = b.id AND b.deleted = 0");
    $this->db->where("a.deleted", 0);
    $this->db->where("a.kategori", "PENGELUARAN");
    $this->db->where("b.tanggal_kontrak BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
	if ($satker_id != 'ALL') { $this->db->where("b.satker_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("b.realisasi_satker_id", $realisasi_satker_id); }
    if ($jenis_belanja_id != 'ALL') { $this->db->where("b.jenis_belanja_id", $jenis_belanja_id); }
	$result = $this->db->get()->row();
	return $result;
  }

  public function get_summary_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("(SUM(a.jumlah) - b.pajak_dpp) as total_biaya", false);
		$this->db->from("z_spj_non_detail a");
    $this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0 AND b.kategori = '1'");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0","LEFT");
    $this->db->join("z_manajemen_auditor d","b.pegawai_id = d.id AND d.deleted = 0","LEFT");
    $this->db->where("a.deleted", 0);
    $this->db->where("b.tanggal_kuitansi BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($satker_id != 'ALL') { $this->db->where("d.inspektorat_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("b.realisasi_satker_id", $realisasi_satker_id); }
    if ($jenis_belanja_id != 'ALL') { $this->db->where("b.jenis_belanja_id", $jenis_belanja_id); }
		$result = $this->db->get()->row();
		return $result;
  }

  public function get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("SUM(a.nominal) as total_biaya", false);
	$this->db->from("z_spby a");
    $this->db->join("z_spj_non b","a.kode = b.id AND b.deleted = 0");
    $this->db->where("a.deleted", 0);
    $this->db->where("a.kategori", "NON PERJADIN");
    $this->db->where("b.tanggal_kuitansi BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($satker_id != 'ALL') { $this->db->where("a.satker_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("a.satker_id", $realisasi_satker_id); }
	if ($jenis_belanja_id != 'ALL') { $this->db->where("b.jenis_belanja_id", $jenis_belanja_id); }
	$result = $this->db->get()->row();
	return $result;
  }

  public function get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, $jenis_belanja_id)
  {
    $this->db->select("SUM(a.nominal) as total_biaya", false);
	$this->db->from("z_spby a");
    $this->db->join("z_spj_sk b","a.kode = b.id AND b.deleted = 0");
    $this->db->where("a.deleted", 0);
    $this->db->where("a.kategori", "SURAT KEPUTUSAN");
    $this->db->where("b.periode_awal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($satker_id != 'ALL') { $this->db->where("a.satker_id", $satker_id); }
    if ($realisasi_satker_id != 'ALL') { $this->db->where("a.satker_id", $realisasi_satker_id); }
	if ($jenis_belanja_id != 'ALL') { $this->db->where("b.jenis_belanja_id", $jenis_belanja_id); }
	$result = $this->db->get()->row();
	return $result;
  }

  public function get_pengajuan_status($kategori, $status, $pegawai_id, $tahun)
	{
		$this->db->select("a.*, b.nomor as nomor_st, b.file_pendukung, c.sppd_verifikasi, e.kode_tujuan as lokasi, f.nama as provinsi, g.nama as tipe_pengawasan, h.nama as sub_tipe_pengawasan, i.nama as pelaksana, j.status as status_spj, j.id as spj_id, j.uraian as judul_spj, k.ttd, k.ttd_img, k.id as spj_pelaksana_id", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id AND b.status = 2");
		$this->db->join("z_audit_internal_auditor c","a.id = c.internal_id AND c.deleted = 0 AND c.sppd_anggaran = 1");
		$this->db->join("z_audit_internal_auditor_detail d","c.id = d.internal_auditor_id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe g","a.tipe_id = g.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub h","a.sub_tipe_id = h.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat i","a.pelaksana_id = i.id","LEFT");
		$this->db->join("z_spj j","a.id = j.internal_id AND j.deleted = 0 AND j.kategori = 1","LEFT");
		$this->db->join("z_spj_pelaksana k","a.id = k.internal_id AND k.deleted = 0 AND k.internal_auditor_id = c.id AND k.auditor_id = '$pegawai_id'");
		if ($kategori == 'PENDING')
		{
			if ($status != 'ALL')
			{
				if ($status == 'TTD')
				{
					$this->db->where("k.ttd", 0);
				}
				else if ($status == '0')
				{
					$this->db->where("c.sppd_verifikasi", $status);
					$this->db->where("j.id", null);
				}
				else
				{
					$this->db->where("c.sppd_verifikasi", $status);
					$this->db->where("j.id", null);
				}
			}
		}
		else if ($kategori == 'PUBLISH')
		{
			if ($status != 'ALL')
			{
				$this->db->where("j.status", $status);
			}
		}
    if ($tahun != 'ALL')
    {
      $this->db->where("YEAR(a.start_date)", $tahun);
    }
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun !=", "2021");
		$this->db->group_by("a.id");
		$this->db->order_by("a.start_date","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

  public function get_rpd($tahun, $kode_sts_history, $kode_belanja)
  {
    $this->db->select("SUM(pok_nilai_1) as b01, SUM(pok_nilai_2) as b02, SUM(pok_nilai_3) as b03, SUM(pok_nilai_4) as b04, SUM(pok_nilai_5) as b05, SUM(pok_nilai_6) as b06, SUM(pok_nilai_7) as b07, SUM(pok_nilai_8) as b08, SUM(pok_nilai_9) as b09, SUM(pok_nilai_10) as b10, SUM(pok_nilai_11) as b11, SUM(pok_nilai_12) as b12", false);
    $this->db->from("z_anggaran");
    $this->db->where("tahun", $tahun);
    $this->db->where("kode_sts_history", $kode_sts_history);

    if ($kode_belanja !== null && trim((string)$kode_belanja) !== '' && strtoupper((string)$kode_belanja) !== 'ALL') {
      $kode_belanja = trim((string)$kode_belanja);
      $this->db->where("LEFT(kode_akun,2) = " . $this->db->escape($kode_belanja), NULL, FALSE);
    }

    $result = $this->db->get()->row();
    return $result;
  }

  public function get_summary_pembayaran_perjadin($tanggal_awal, $tanggal_akhir, $table, $return_details = true)
  {
    $this->db->select("b.id as spj_id, c.id, c.judul, c.start_date, c.end_date, c.jenis_perjadin, e.nama as pelaksana, f.nama as tim_kerja, d.nomor as nomor_st, b.status, SUM(a.nominal) as total_nominal", false);
    $this->db->from("$table a");
    $this->db->join("z_spj b","a.kode = b.id AND b.kategori = 1 AND b.deleted = 0");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
    $this->db->join("z_audit_internal_surat_tugas d","c.id = d.internal_id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat e","c.pelaksana_id = e.id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat_bidang f","c.pelaksana_bidang_id = f.id","LEFT");
    if ($table == 'z_spby') {
        $this->db->join("z_sp2d sp2d","b.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'PERJADIN' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("sp2d.id", null);
    }
    $this->db->where("a.deleted", 0);
    $this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("a.kategori", "PERJADIN");
    $this->db->group_by("c.id");
    $this->db->order_by("c.start_date", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;        
    $summary->total_pengajuan = 0;      
    $summary->details = [];      

    foreach ($rows as $r) {
      $nominal = (float)$r->total_nominal;
      $summary->total_nominal += $nominal;
      $summary->total_pengajuan++;
      if ($return_details) {
          $summary->details[] = $r;
      }
    }

    return $summary;
  }

  public function get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, $table, $akun, $return_details = true)
  {
    $this->db->select("b.*, b.status, c.judul, c.start_date, c.end_date, c.jenis_perjadin, d.nama as pelaksana, e.nama as tim_kerja, f.nama_alias, f.alamat, g.nama as nama_ppk, h.nomor as nomor_st, SUM(a.nominal) as total_nominal", false);
    $this->db->from("$table a");
    $this->db->join("z_spj_non b","a.kode = b.id AND b.deleted = 0");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
    $this->db->join("z_audit_internal_surat_tugas h","c.id = h.internal_id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat d","c.pelaksana_id = d.id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat_bidang e","c.pelaksana_bidang_id = e.id","LEFT");
    $this->db->join("z_manajemen_supplier f","b.supplier_id = f.id AND f.deleted = 0","LEFT");
    $this->db->join("z_manajemen_auditor g","b.ppk_id = g.id AND g.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja jb","b.jenis_belanja_id = jb.id AND jb.deleted = 0","LEFT");
    if ($table == 'z_spby') {
        $this->db->join("z_sp2d sp2d","b.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'PAKET MEETING' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("sp2d.id", null);
    }
    if ($akun != 'ALL') {
        $this->db->where("jb.akun", $akun);
    }
    $this->db->where("a.deleted", 0);
    $this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("a.kategori", "PAKET MEETING");
    $this->db->where("b.kategori", "2");
    $this->db->group_by("b.id");
    $this->db->order_by("c.start_date", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    foreach ($rows as $r) {
      $nominal = (float)$r->total_nominal;
      $summary->total_nominal += $nominal;
      $summary->total_pengajuan++;
      if ($return_details) {
          $summary->details[] = $r;
      }
    }

    return $summary;
  }

  public function get_summary_pembayaran_narsum($tanggal_awal, $tanggal_akhir, $table, $return_details = true)
  {
    $this->db->select("a.*, x.id as pembayaran_id, c.id as internal_id, c.judul, c.start_date, c.end_date, c.start_time, c.end_time, e.nama as nama_ppk, f.nama as pelaksana, g.nama as tim_kerja, h.nomor as nomor_st, b.status, SUM(x.nominal) as total_nominal", false);
    $this->db->from("$table x");
    $this->db->join("z_spj_pelaksana_narsum a","a.spj_id = x.kode AND a.deleted = 0");
    $this->db->join("z_spj b","a.spj_id = b.id AND b.kategori = 2 AND b.deleted = 0");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
    $this->db->join("z_audit_internal_surat_tugas h","c.id = h.internal_id","LEFT");
    $this->db->join("z_audit_internal_auditor d","a.internal_auditor_id = d.id AND c.id = d.internal_id AND d.deleted = 0");
    $this->db->join("z_manajemen_auditor e","b.ppk_id = e.id AND e.deleted = 0","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat f","c.pelaksana_id = f.id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat_bidang g","c.pelaksana_bidang_id = g.id","LEFT");
    if ($table == 'z_spby') {
        $this->db->join("z_sp2d sp2d","b.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'NARASUMBER' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("sp2d.id", null);
    }
    $this->db->where("x.deleted", 0);
    $this->db->where("x.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("x.kategori", "NARASUMBER");
    $this->db->group_by("a.internal_auditor_id, x.id");
    $this->db->order_by("c.start_date", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    $seen_pairs = [];         // track unique internal_id + pembayaran_id pairs for nominal
    $seen_internal_ids = [];  // track unique internal_id for pengajuan

    foreach ($rows as $r) {
      $nominal = (float)$r->total_nominal;

      $internal_id = isset($r->internal_id) ? $r->internal_id : '';
      $pembayaran_id = isset($r->pembayaran_id) ? $r->pembayaran_id : '';

      $pair_key = $internal_id . '_' . $pembayaran_id;

      // Add nominal only once per (internal_id, pembayaran_id) pair
      if (!in_array($pair_key, $seen_pairs, true)) {
          $summary->total_nominal += $nominal;
          $seen_pairs[] = $pair_key;
      }

      // Count pengajuan only once per internal_id
      if ($internal_id !== '' && !in_array($internal_id, $seen_internal_ids, true)) {
          $summary->total_pengajuan++;
          $seen_internal_ids[] = $internal_id;
      }

      if ($return_details) {
          $summary->details[] = $r;
      }
    }

    return $summary;
  }

  public function get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, $table, $akun, $return_details = true)
  {
    $this->db->select("b.*, b.status, d.nama as nama_pegawai, e.nama as nama_ppk, f.nama as pelaksana, SUM(a.nominal) as total_nominal", false);
    $this->db->from("$table a");
    $this->db->join("z_spj_non b","a.kode = b.id AND b.deleted = 0");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0","LEFT");
    $this->db->join("z_manajemen_auditor d","b.pegawai_id = d.id AND d.deleted = 0","LEFT");
    $this->db->join("z_manajemen_auditor e","b.ppk_id = e.id AND e.deleted = 0","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat f","d.inspektorat_id = f.id","LEFT");
    $this->db->join("z_manajemen_supplier g","b.supplier_id = g.id AND g.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja jb","b.jenis_belanja_id = jb.id AND jb.deleted = 0","LEFT");
    if ($table == 'z_spby') {
        $this->db->join("z_sp2d sp2d","b.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'NON PERJADIN' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("sp2d.id", null);
    }
    if ($akun != 'ALL') {
        $this->db->where("jb.akun", $akun);
    }
    $this->db->where("a.deleted", 0);
    $this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("a.kategori", "NON PERJADIN");
    $this->db->where("b.kategori", "1");
    $this->db->group_by("b.id");
    $this->db->order_by("b.tanggal_kuitansi", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    foreach ($rows as $r) {
      $nominal = (float)$r->total_nominal;
      $summary->total_nominal += $nominal;
      $summary->total_pengajuan++;
      if ($return_details) {
          $summary->details[] = $r;
      }
    }

    return $summary;
  }

  public function get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, $table, $akun, $return_details = true)
  {
    $this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja, SUM(x.nominal) as total_nominal", false);
    $this->db->from("$table x");
    $this->db->join("z_spj_belanja a","a.id = x.kode AND a.deleted = 0");
    $this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja jb","a.jenis_belanja_id = jb.id AND jb.deleted = 0","LEFT");
    if ($table == 'z_spby') {
        $this->db->join("z_sp2d sp2d","a.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'BELANJA PEGAWAI' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("sp2d.id", null);
    }
    if ($akun != 'ALL') {
        $this->db->where("jb.akun", $akun);
    }
    $this->db->where("x.deleted", 0);
    $this->db->where("x.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("x.kategori", "BELANJA PEGAWAI");
    $this->db->group_by("a.id");
    $this->db->order_by("a.tanggal", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    foreach ($rows as $r) {
      $nominal = (float)$r->total_nominal;
      $summary->total_nominal += $nominal;
      $summary->total_pengajuan++;
      if ($return_details) {
          $summary->details[] = $r;
      }
    }

    return $summary;
  }

  public function get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, $table, $akun, $return_details = true)
  {
    $this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja, SUM(x.nominal) as total_nominal", false);
    $this->db->from("$table x");
    $this->db->join("z_spj_kontraktual a","a.id = x.kode AND a.deleted = 0");
    $this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja jb","a.jenis_belanja_id = jb.id AND jb.deleted = 0","LEFT");
    if ($table == 'z_spby') {
        $this->db->join("z_sp2d sp2d","a.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'KONTRAKTUAL' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("sp2d.id", null);
    }
    if ($akun != 'ALL') {
        $this->db->where("jb.akun", $akun);
    }
    $this->db->where("x.deleted", 0);
    $this->db->where("x.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("x.kategori", "KONTRAKTUAL");
    $this->db->group_by("a.id");
    $this->db->order_by("a.tanggal_mulai_kontrak", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    foreach ($rows as $r) {
      $nominal = (float)$r->total_nominal;
      $summary->total_nominal += $nominal;
      $summary->total_pengajuan++;
      if ($return_details) {
          $summary->details[] = $r;
      }
    }

    return $summary;
  }

  function get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, $table, $akun, $return_details = true)
  {
    $this->db->select("a.*, c.jenis_sk, c.nomor as nomor_sk, c.uraian as sk_master_uraian, c.tanggal as sk_master_tanggal, x.id as pembayaran_id, SUM(x.nominal) as total_nominal", false);
    $this->db->from("$table x");
    $this->db->join("z_spj_sk a","a.id = x.kode AND a.deleted = 0");
    // $this->db->join("z_spj_sk_detail b","a.id = b.spj_sk_id AND b.deleted = 0");
    $this->db->join("z_spj_sk_master c","a.sk_master_id = c.id AND c.deleted = 0");
    // $this->db->join("z_spj_sk_master_detail d","c.id = d.sk_master_id AND d.deleted = 0");
    $this->db->join("z_parameter_spj_jenis_belanja e","a.jenis_belanja_id = e.id AND e.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja_sub f","a.jenis_belanja_sub_id = f.id AND f.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja_sub_detail g","a.jenis_belanja_sub_detail_id = g.id AND g.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja jb","a.jenis_belanja_id = jb.id AND jb.deleted = 0","LEFT");
    $this->db->join("z_spby h","a.id = h.kode AND h.deleted = 0 AND h.kategori = 'SURAT KEPUTUSAN'","LEFT");
    if ($table == 'z_spby') {
        $this->db->join("z_sp2d sp2d","a.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'SURAT KEPUTUSAN' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("sp2d.id", null);
    }
    if ($akun != 'ALL') {
        $this->db->where("jb.akun", $akun);
    }
    $this->db->where("x.deleted", 0);
    $this->db->where("x.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("x.kategori", "SURAT KEPUTUSAN");
    $this->db->group_by("a.id, x.id");
    $this->db->order_by("a.periode_awal", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    $seen_pairs = [];         
    $seen_spj_ids = [];     

    foreach ($rows as $r) {
      $spj_id = $r->id; 
      $nominal = (float)$r->total_nominal;

      $spj_id        = isset($r->id) ? $r->id : '';
      $pembayaran_id = isset($r->pembayaran_id) ? $r->pembayaran_id : '';

      $pair_key = $spj_id . '_' . $pembayaran_id;

      // Add nominal only once per (spj_id, pembayaran_id) pair
      if (!in_array($pair_key, $seen_pairs, true)) {
          $summary->total_nominal += $nominal;
          $seen_pairs[] = $pair_key;
      }

      // Count pengajuan only once per spj_id
      if ($spj_id !== '' && !in_array($spj_id, $seen_spj_ids, true)) {
          $summary->total_pengajuan++;
          $seen_spj_ids[] = $spj_id;
      }

      if ($return_details) {
          $summary->details[] = $r;
      }
    }

    return $summary;
  }

  public function get_summary_perjadin_outstanding($tanggal_awal, $tanggal_akhir, $return_details = true)
  {
    $this->db->select("c.id as spj_id, e.id, e.judul, e.start_date, e.end_date, e.jenis_perjadin, f.nama as pelaksana, g.nama as tim_kerja, h.nomor as nomor_st, c.status, SUM(a.total) as total_nominal", false);
    $this->db->from("z_spj_pelaksana_detail a");
    $this->db->join("z_spj_pelaksana b","a.spj_pelaksana_id = b.id AND b.deleted = 0");
    $this->db->join("z_audit_internal_auditor d","b.internal_auditor_id = d.id AND d.deleted = 0");
    $this->db->join("z_spj c","a.spj_id = c.id AND c.kategori = 1 AND c.deleted = 0");
    $this->db->join("z_audit_internal e","c.internal_id = e.id AND e.deleted = 0");
    $this->db->join("z_audit_internal_surat_tugas h","e.id = h.internal_id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat f","e.pelaksana_id = f.id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat_bidang g","e.pelaksana_bidang_id = g.id","LEFT");
    $this->db->join("z_sp2d sp2d","c.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'PERJADIN' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->join("z_spby spby","c.id = spby.kode AND spby.deleted = 0 AND spby.kategori = 'PERJADIN' AND spby.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->where("sp2d.id", null);
    $this->db->where("spby.id", null);
    $this->db->where("a.deleted", 0);
    $this->db->where("e.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("a.sbm_kategori_id != '5'");
    // $this->db->where("c.status", $status);
    $this->db->group_by("e.id");
    $this->db->order_by("e.start_date", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;        
    $summary->total_pengajuan = 0;      
    $summary->details = [];      

    foreach ($rows as $r) {
        $nominal = (float)$r->total_nominal;
        $summary->total_nominal += $nominal;
        $summary->total_pengajuan++;
        if ($return_details) {
            $summary->details[] = $r;
        }
    }

    return $summary;
  }

  public function get_summary_paket_meeting_outstanding($tanggal_awal, $tanggal_akhir, $akun, $return_details = true)
  {
    $this->db->select("b.*, b.status, c.judul, c.start_date, c.end_date, c.jenis_perjadin, d.nama as pelaksana, e.nama as tim_kerja, f.nama_alias, f.alamat, g.nama as nama_ppk, h.nomor as nomor_st, SUM(a.jumlah) as total_nominal", false);
    $this->db->from("z_spj_non_detail a");
    $this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
    $this->db->join("z_audit_internal_surat_tugas h","c.id = h.internal_id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat d","c.pelaksana_id = d.id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat_bidang e","c.pelaksana_bidang_id = e.id","LEFT");
    $this->db->join("z_manajemen_supplier f","b.supplier_id = f.id AND f.deleted = 0","LEFT");
    $this->db->join("z_manajemen_auditor g","b.ppk_id = g.id AND g.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja jb","b.jenis_belanja_id = jb.id AND jb.deleted = 0","LEFT");
    $this->db->join("z_sp2d sp2d","b.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'PAKET MEETING' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->join("z_spby spby","b.id = spby.kode AND spby.deleted = 0 AND spby.kategori = 'PAKET MEETING' AND spby.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->where("sp2d.id", null);
    $this->db->where("spby.id", null);
    $this->db->where("a.deleted", 0);
    $this->db->where("c.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("b.kategori", "2");
    if ($akun != 'ALL') {
        $this->db->where("jb.akun", $akun);
    }
    $this->db->group_by("b.id");
    $this->db->order_by("c.start_date", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    foreach ($rows as $r) {
        $nominal = (float)$r->total_nominal;
        $summary->total_nominal += $nominal;
        $summary->total_pengajuan++;
        if ($return_details) {
            $summary->details[] = $r;
        }
    }

    return $summary;
  }

  public function get_summary_narsum_outstanding($tanggal_awal, $tanggal_akhir, $return_details = true)
  {
    $this->db->select("a.*, b.id as spj_id, c.id as internal_id, c.judul, c.start_date, c.end_date, c.start_time, c.end_time, e.nama as nama_ppk, f.nama as pelaksana, g.nama as tim_kerja, h.nomor as nomor_st, b.status, SUM(a.tarif_total) as total_nominal", false);
    $this->db->from("z_spj_pelaksana_narsum a");
    $this->db->join("z_spj b","a.spj_id = b.id AND b.kategori = 2 AND b.deleted = 0");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
    $this->db->join("z_audit_internal_surat_tugas h","c.id = h.internal_id","LEFT");
    $this->db->join("z_audit_internal_auditor d","a.internal_auditor_id = d.id AND c.id = d.internal_id AND d.deleted = 0");
    $this->db->join("z_manajemen_auditor e","b.ppk_id = e.id AND e.deleted = 0","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat f","c.pelaksana_id = f.id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat_bidang g","c.pelaksana_bidang_id = g.id","LEFT");
    $this->db->join("z_sp2d sp2d","b.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'NARASUMBER' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->join("z_spby spby","b.id = spby.kode AND spby.deleted = 0 AND spby.kategori = 'NARASUMBER' AND spby.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->where("sp2d.id", null);
    $this->db->where("spby.id", null);
    $this->db->where("a.deleted", 0);
    $this->db->where("c.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->group_by("a.internal_auditor_id");
    $this->db->order_by("c.start_date", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    $seen_internal_ids = [];

    foreach ($rows as $r) {
        $nominal = (float)$r->total_nominal;
        $summary->total_nominal += $nominal;

        if (!in_array($r->internal_id, $seen_internal_ids, true)) {
            $summary->total_pengajuan++;
            $seen_internal_ids[] = $r->internal_id;
        }

        if ($return_details) {
            $summary->details[] = $r;
        }
    }

    return $summary;
  }
  
  public function get_summary_nonperjadin_outstanding($tanggal_awal, $tanggal_akhir, $akun, $return_details = true)
  {
    $this->db->select("b.*, b.status, d.nama as nama_pegawai, e.nama as nama_ppk, f.nama as pelaksana, SUM(a.jumlah) as total_nominal", false);
    $this->db->from("z_spj_non_detail a");
    $this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
    $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0","LEFT");
    $this->db->join("z_manajemen_auditor d","b.pegawai_id = d.id AND d.deleted = 0","LEFT");
    $this->db->join("z_manajemen_auditor e","b.ppk_id = e.id AND e.deleted = 0","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat f","d.inspektorat_id = f.id","LEFT");
    $this->db->join("z_manajemen_supplier g","b.supplier_id = g.id AND g.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja jb","b.jenis_belanja_id = jb.id AND jb.deleted = 0","LEFT");
    $this->db->join("z_sp2d sp2d","b.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'NON PERJADIN' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->join("z_spby spby","b.id = spby.kode AND spby.deleted = 0 AND spby.kategori = 'NON PERJADIN' AND spby.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->where("sp2d.id", null);
    $this->db->where("spby.id", null);
    $this->db->where("a.deleted", 0);
    $this->db->where("b.tanggal_kuitansi BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("b.kategori", "1");
    if ($akun != 'ALL') {
        $this->db->where("jb.akun", $akun);
    }
    $this->db->group_by("b.id");
    $this->db->order_by("b.tanggal_kuitansi", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    foreach ($rows as $r) {
        $nominal = (float)$r->total_nominal;
        $summary->total_nominal += $nominal;
        $summary->total_pengajuan++;
        if ($return_details) {
            $summary->details[] = $r;
        }
    }

    return $summary;
  }

  public function get_summary_belanja_pegawai_outstanding($tanggal_awal, $tanggal_akhir, $akun, $return_details = true)
  {
    $this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja, SUM(a.total) as total_nominal", false);
    $this->db->from("z_spj_belanja a");
    $this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja jb","a.jenis_belanja_id = jb.id AND jb.deleted = 0","LEFT");
    $this->db->join("z_sp2d sp2d","a.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'BELANJA PEGAWAI' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->join("z_spby spby","a.id = spby.kode AND spby.deleted = 0 AND spby.kategori = 'BELANJA PEGAWAI' AND spby.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->where("sp2d.id", null);
    $this->db->where("spby.id", null);
    $this->db->where("a.deleted", 0);
    $this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($akun != 'ALL') {
        $this->db->where("jb.akun", $akun);
    }
    $this->db->group_by("a.id");
    $this->db->order_by("a.tanggal", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    foreach ($rows as $r) {
        $nominal = (float)$r->total_nominal;
        $summary->total_nominal += $nominal;
        $summary->total_pengajuan++;
        if ($return_details) {
            $summary->details[] = $r;
        }
    }

    return $summary;
  }

  public function get_summary_kontraktual_outstanding($tanggal_awal, $tanggal_akhir, $akun, $return_details = true)
  {
    $this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja, SUM(a.nilai_kontrak) as total_nominal", false);
    $this->db->from("z_spj_kontraktual a");
    $this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
    $this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja jb","a.jenis_belanja_id = jb.id AND jb.deleted = 0","LEFT");
    $this->db->join("z_sp2d sp2d","a.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'KONTRAKTUAL' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->join("z_spby spby","a.id = spby.kode AND spby.deleted = 0 AND spby.kategori = 'KONTRAKTUAL' AND spby.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->where("sp2d.id", null);
    $this->db->where("spby.id", null);
    $this->db->where("a.deleted", 0);
    $this->db->where("a.tanggal_mulai_kontrak BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    if ($akun != 'ALL') {
        $this->db->where("jb.akun", $akun);
    }
    $this->db->group_by("a.id");
    $this->db->order_by("a.tanggal_mulai_kontrak", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    foreach ($rows as $r) {
        $nominal = (float)$r->total_nominal;
        $summary->total_nominal += $nominal;
        $summary->total_pengajuan++;
        if ($return_details) {
            $summary->details[] = $r;
        }
    }

    return $summary;
  }

  function get_summary_sk_outstanding($tanggal_awal, $tanggal_akhir, $akun, $return_details = true)
  {
    $this->db->select("a.*, c.jenis_sk, c.nomor as nomor_sk, c.uraian as sk_master_uraian, c.tanggal as sk_master_tanggal, SUM(b.total_kotor) as total_nominal", false);
    $this->db->from("z_spj_sk a");
    $this->db->join("z_spj_sk_detail b","a.id = b.spj_sk_id AND b.deleted = 0");
    $this->db->join("z_spj_sk_master c","a.sk_master_id = c.id AND c.deleted = 0");
    // $this->db->join("z_spj_sk_master_detail d","c.id = d.sk_master_id AND d.deleted = 0");
    $this->db->join("z_parameter_spj_jenis_belanja e","a.jenis_belanja_id = e.id AND e.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja_sub f","a.jenis_belanja_sub_id = f.id AND f.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja_sub_detail g","a.jenis_belanja_sub_detail_id = g.id AND g.deleted = 0","LEFT");
    $this->db->join("z_parameter_spj_jenis_belanja jb","a.jenis_belanja_id = jb.id AND jb.deleted = 0","LEFT");
    $this->db->join("z_spby h","a.id = h.kode AND h.deleted = 0 AND h.kategori = 'SURAT KEPUTUSAN'","LEFT");
    $this->db->join("z_sp2d sp2d","a.id = sp2d.kode AND sp2d.deleted = 0 AND sp2d.kategori = 'SURAT KEPUTUSAN' AND sp2d.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->join("z_spby spby","a.id = spby.kode AND spby.deleted = 0 AND spby.kategori = 'SURAT KEPUTUSAN' AND spby.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
    $this->db->where("sp2d.id", null);
    $this->db->where("spby.id", null);
    $this->db->where("a.periode_awal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
    $this->db->where("a.deleted", 0);
    if ($akun != 'ALL') {
        $this->db->where("jb.akun", $akun);
    }
    $this->db->group_by("a.id");
    $this->db->order_by("a.periode_awal", "ASC");
    $rows = $this->db->get()->result();

    $summary = new stdClass();
    $summary->total_nominal = 0;
    $summary->total_pengajuan = 0;
    $summary->details = [];

    foreach ($rows as $r) {
      $nominal = (float)$r->total_nominal;
      $summary->total_nominal += $nominal;
      $summary->total_pengajuan++;
      if ($return_details) {
          $summary->details[] = $r;
      }
    }

    return $summary;
  }
}
