<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_model extends BF_Model
{
	protected $table_name 	= 'z_spj';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_data_users()
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data_master_satker()
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->order_by("nama");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_pelaksana_tugas($internal_auditor_id)
	{
		$this->db->select("a.*, b.nip as nip_peserta, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta, b.golongan_biaya as golongan_biaya_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_auditor_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_pelaksana_spj($internal_id, $internal_auditor_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0 AND b.kategori = 1","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.internal_auditor_id", $internal_auditor_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_pelaksana_narsum_spj($internal_id, $internal_auditor_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0 AND b.kategori = 2","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.internal_auditor_id", $internal_auditor_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function sum_biaya_spj($spj_id, $spj_pelaksana_id, $sbm_kategori_id)
	{
		$this->db->select("SUM(a.total) as sub_total", false);
		$this->db->from("z_spj_pelaksana_detail a");
		$this->db->join("z_spj_pelaksana b","a.spj_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_auditor c","b.internal_auditor_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		}
		$this->db->where("a.sbm_kategori_id", $sbm_kategori_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function sum_biaya_transport_spj($spj_id, $spj_pelaksana_id, $biaya_riil, $sbm_kategori_detail_id)
	{
		$this->db->select("SUM(a.total) as sub_total", false);
		$this->db->from("z_spj_pelaksana_detail a");
		$this->db->join("z_spj_pelaksana b","a.spj_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_auditor c","b.internal_auditor_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL') {
			$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		}
		if ($biaya_riil != 'ALL') {
			$this->db->where("a.riil", $biaya_riil);
		}
		if ($sbm_kategori_detail_id != 'ALL') {
			$this->db->where("a.sbm_kategori_detail_id", $sbm_kategori_detail_id);
		}
		$this->db->where("a.sbm_kategori_id", 1);
		$result = $this->db->get()->row();
		return $result;
	}

	public function sum_uang_harian_spj($spj_id, $spj_pelaksana_id, $spj_kategori_id)
	{
		$this->db->select("SUM(a.total) as sub_total, SUM(a.jumlah_hari) as sub_jumlah", false);
		$this->db->from("z_spj_pelaksana_detail a");
		$this->db->join("z_spj_pelaksana b","a.spj_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_auditor c","b.internal_auditor_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL') {
			$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		}
		if ($spj_kategori_id != 'ALL') {
			$this->db->where("a.spj_kategori_id", $spj_kategori_id);
		}
		$this->db->where("a.sbm_kategori_id", 2);
		$result = $this->db->get()->row();
		return $result;
	}

	public function sum_biaya_narsum_spj($spj_id)
	{
		$this->db->select("SUM(a.tarif_total) as total", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_biaya_spj($spj_id, $spj_pelaksana_id, $sbm_kategori_id)
	{
		$this->db->select("a.*, b.nama as jenis_spj, c.nama as kategori_spj, d.nama as komponen_nama", false);
		$this->db->from("z_spj_pelaksana_detail a");
		$this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_spj_kategori c","a.spj_kategori_id = c.id","LEFT");
		$this->db->join("z_parameter_sbm_kategori_detail d","a.sbm_kategori_detail_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("a.sbm_kategori_id", $sbm_kategori_id);
		$this->db->order_by("a.sort_order", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_biaya_spj_riil($spj_id, $spj_pelaksana_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("riil", 1);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_biaya_spj_kuitansi($spj_id, $spj_pelaksana_id)
	{
		$this->db->select("SUM(total) as total_pengajuan", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("riil", 2);
		$this->db->where("sbm_kategori_id", 1);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_biaya_spj_kuitansi_result($spj_id, $spj_pelaksana_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("riil", 2);
		$this->db->where("sbm_kategori_id", 1);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_bukti_spj_pelaksana($spj_id, $pelaksana_id, $indikator_bukti)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_spj_pelaksana_detail b","a.id = b.spj_pelaksana_id AND b.deleted = 0");
		$this->db->join("z_spj_lampiran c","a.id = c.spj_pelaksana_id AND c.deleted = 0 AND c.jenis = 1");
		$this->db->join("z_audit_internal_auditor d","a.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.id", $pelaksana_id);
		}
		if ($indikator_bukti != 'ALL')
		{
			if ($indikator_bukti == 'DONE')
			{
				$this->db->where("c.penerima_by !=", 0);
			}
			else
			{
				$this->db->where("c.penerima_by", 0);
			}
		}
		$this->db->order_by("d.sort_order");
		$this->db->group_by("a.internal_auditor_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_bukti_spj_pelaksana_detail($pelaksana_detail_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", "BUKTI SPJ");
		$this->db->where("kode", $pelaksana_detail_id);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_bukti_spj_pelaksana_detail_kategori($internal_id, $spj_id, $spj_pelaksana_id, $kategori)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_lampiran a");
		$this->db->join("z_spj_pelaksana_detail b","a.kode = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", "BUKTI SPJ");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		if ($kategori == 'VISUM' || $kategori == 'ALL')
		{
			$this->db->where("a.kode", $kategori);
		}
		else
		{
			$this->db->where("b.sbm_kategori_id", $kategori);
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_bukti_spj_pelaksana_detail_all($internal_id, $spj_id, $spj_pelaksana_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", "BUKTI SPJ");
		$this->db->where("kode", "ALL");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_bukti_spj_pelaksana_all($internal_id, $spj_id, $spj_pelaksana_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", "BUKTI SPJ");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_bukti_visum_pelaksana($internal_id, $spj_id, $spj_pelaksana_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", "BUKTI SPJ");
		$this->db->where("kode", "VISUM");
		$this->db->where("internal_id", $internal_id);
		if ($spj_id != 'ALL') {
			$this->db->where("spj_id", $spj_id);
		}
		if ($spj_pelaksana_id != 'ALL') {
			$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		}
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_bukti_narsum($internal_id, $spj_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		if ($kategori != 'ALL')
		{
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_spj($spj_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj");
		if ($kategori != 'ALL')
		{
			$this->db->where("kategori", $kategori);
		}
		if ($spj_id != 'ALL')
		{
			$this->db->where("id", $spj_id);
		}
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_spj_pelaksana_narsum($pelaksana_id)
	{
		$this->db->select("a.*, b.header as golongan, b.pangkat, c.kode as kode_bank", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_parameter_pegawai_golongan_pangkat b","a.pangkat_golongan_id = b.id","LEFT");
		$this->db->join("z_parameter_bank c","a.bank_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $pelaksana_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_spj_pelaksana_narsum_detail($internal_id, $metode='SINGLE-ADD')
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		if ($metode == 'SINGLE-ADD')
		{
			$this->db->join("z_spj_pelaksana_narsum c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
			$this->db->where("c.id", null);
		}
		$this->db->where("a.kategori", "EKSTERNAL");
		$this->db->where("a.deleted", 0);
		// $this->db->where("a.hadir", 1);
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_penugasan($internal_id)
	{
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.file_pendukung, i.tanggal as tanggal_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_penugasan2($internal_id)
	{
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.file_pendukung, i.tanggal as tanggal_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_spj_status($status, $pegawai_id)
	{
		$this->db->select("a.id");
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0 AND b.kategori = 1");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted" ,0);
		$this->db->where("a.auditor_id", $pegawai_id);
		if ($status != 'ALL')
		{
			$this->db->where("b.status",$status);
		}
		$this->db->where("c.tahun !=", '2021');
		$this->db->group_by("a.id");
		$this->db->group_by("a.internal_id");
		$this->db->group_by("a.auditor_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_spj_histori($internal_id, $spj_id)
	{
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_lampiran_penugasan($internal_id, $kategori)
	{
		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lampiran a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.kode", $internal_id);
		$this->db->where("a.kategori", $kategori);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_lampiran_spj($internal_id, $spj_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_lampiran");
		$this->db->where("internal_id", $internal_id);
		if ($spj_id != 'ALL') {
			$this->db->where("spj_id", $spj_id);
		}
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_lokasi_penugasan($internal_id)
	{
		$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama");
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->where("a.internal_id",$internal_id);
		$this->db->where("a.deleted",0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_status($kategori, $status, $pegawai_id)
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
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun !=", "2021");
		$this->db->group_by("a.id");
		$this->db->order_by("a.start_date","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana($spj_id, $pegawai_id)
	{
		$this->db->select("a.*, c.nama as angkutan,p.token as fcm_token,p.username, e.nama as kabkota, f.nama as provinsi, g.nama as negara_nama, h.nama as kabkota_berangkat, x.nama as ttd_by_name, y.users_id as my_user, y.signature as ttd_pelaksana, y.golongan, y.whatsapp, y.whatsapp_send, z.kategori as kategori_pelaksana, z.sppd_pengeluaran, z.sppd_verifikasi, r.nama as verifikator, s.nama as verifikator2", false);
		$this->db->from("z_spj_pelaksana a");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_audit_internal_auditor z","a.internal_auditor_id = z.id AND z.deleted = 0");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_negara g","d.negara_id = g.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota h","z.asal_kabkota_id = h.id","LEFT");
		$this->db->join("z_manajemen_auditor x","a.ttd_by = x.users_id AND x.deleted = 0 AND x.users_id != 0","LEFT");
		$this->db->join("users p"," p.id= x.users_id AND p.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor y","a.auditor_id = y.id","LEFT");
		$this->db->join("z_manajemen_auditor r","a.verifikasi_by = r.users_id AND a.verifikasi = 1","LEFT");
		$this->db->join("z_manajemen_auditor s","a.verifikasi2_by = s.users_id AND a.verifikasi2 = 1","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		if ($pegawai_id != 'ALL')
		{
			$this->db->where("a.auditor_id", $pegawai_id);
		}
		$this->db->order_by("a.ttd");
		$this->db->order_by("a.sort_order");
		$this->db->group_by("a.internal_auditor_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_bank_account($pegawai_id)
	{
		$this->db->select("b.*, c.nama as bank_nama", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_spj_bank_account b","a.users_id = b.users_id AND b.deleted = 0");
		$this->db->join("z_parameter_bank c","b.bank_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $pegawai_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_bank_account_eksternal($nama, $nip)
	{
		$this->db->select("a.*, b.nama bank_nama", false);
		$this->db->from("z_manajemen_auditor_eksternal a");
		$this->db->join("z_parameter_bank b","a.bank_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.nama", $nama);
		$this->db->where("a.nip", $nip);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_penugasan_spj($internal_id)
	{
		$this->db->select("*, b.id as spj_id", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_spj b","a.id = b.internal_id AND b.deleted = 0 AND b.kategori = 1");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_pelaksana_row($spj_id, $spj_pelaksana_id)
	{
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as negara_nama, x.nama as ttd_by_name, y.users_id as my_user, y.signature as ttd_pelaksana, z.kategori as kategori_pelaksana, r.nama as verifikator, s.nama as verifikator2", false);
		$this->db->from("z_spj_pelaksana a");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_audit_internal_auditor z","a.internal_auditor_id = z.id AND z.deleted = 0");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_negara g","d.negara_id = g.id","LEFT");
		$this->db->join("z_manajemen_auditor x","a.ttd_by = x.users_id AND x.deleted = 0 AND x.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor y","a.auditor_id = y.id","LEFT");
		$this->db->join("z_manajemen_auditor r","a.verifikasi_by = r.users_id AND a.verifikasi = 1","LEFT");
		$this->db->join("z_manajemen_auditor s","a.verifikasi2_by = s.users_id AND a.verifikasi2 = 1","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.id", $spj_pelaksana_id);
		$this->db->order_by("a.ttd");
		$this->db->order_by("a.sort_order");
		$this->db->group_by("a.internal_auditor_id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_pelaksana_waiting($internal_id)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_spj_pelaksana c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
		$this->db->where("c.id", null);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana_waiting2($internal_id)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_spj_pelaksana c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
		$this->db->where("c.id", null);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana_waiting3($internal_id)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_spj_pelaksana c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
		$this->db->where("c.id", null);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.hadir", 1);
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana_non($internal_id)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.sppd_anggaran !=", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana_ttd($spj_id)
	{
		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, x.nama as ttd_by_name", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_audit_internal_auditor z","a.internal_auditor_id = z.id AND z.deleted = 0");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_manajemen_auditor x","a.ttd_by = x.users_id AND x.deleted = 0 AND x.users_id != 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.ttd", 0);
		// $this->db->where("a.ttd_img", null);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_jumlah_pelaksana_tugas($internal_id, $spj_id)
	{
		$this->db->select("COUNT(*) as jumlah");
		$this->db->from("z_spj_pelaksana");
		$this->db->where("internal_id",$internal_id);
		$this->db->where("spj_id",$spj_id);
		$this->db->where("deleted",0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_pelaksana_narsum($spj_id)
	{
		$this->db->select("a.*, b.kategori as kategori_pelaksana, c.nama as ttd_by_name, d.kode as bank_kode, d.nama as bank_nama, e.nama as sbm_honorarium_nama, f.header as golongan_header, g.nama as verifikator", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
		$this->db->join("z_manajemen_auditor c","a.ttd_by = c.users_id AND c.deleted = 0 AND c.users_id != 0","LEFT");
		$this->db->join("z_parameter_bank d","a.bank_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_sbm_honorarium_narasumber e","a.sbm_honorarium_narasumber_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_golongan_pangkat f","a.pangkat_golongan_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor g","a.verifikasi_by = g.users_id AND g.deleted = 0 AND g.users_id != 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.kategori", "EKSTERNAL");
		$this->db->where("a.spj_id", $spj_id);
		$this->db->order_by("a.ttd");
		$this->db->group_by("a.internal_auditor_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana_narsum_waiting($internal_id)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_spj_pelaksana_narsum c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
		$this->db->where("c.id", null);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", "EKSTERNAL");
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana_narsum_waiting2($internal_id)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_spj_pelaksana_narsum c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
		$this->db->where("c.id", null);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", "EKSTERNAL");
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana_narsum_waiting3($internal_id)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_spj_pelaksana_narsum c","a.id = c.internal_auditor_id AND c.deleted = 0","LEFT");
		$this->db->where("c.id", null);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", "EKSTERNAL");
		$this->db->where("a.hadir", 1);
		$this->db->where("a.sppd_anggaran", 1);
		$this->db->where("a.sppd_verifikasi", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana_narsum_non($internal_id)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.jabatan as jabatan_peserta, b.pangkat as pangkat_peserta, b.golongan as golongan_peserta", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", "EKSTERNAL");
		$this->db->where("a.sppd_anggaran !=", 1);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_pelaksana_narsum_ttd($spj_id)
	{
		$this->db->select("a.*, x.nama as ttd_by_name", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_audit_internal_auditor z","a.internal_auditor_id = z.id AND z.deleted = 0");
		$this->db->join("z_manajemen_auditor x","a.ttd_by = x.users_id AND x.deleted = 0 AND x.users_id != 0","LEFT");
		$this->db->where("z.kategori", "EKSTERNAL");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.ttd", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_jumlah_pelaksana_narsum_tugas($internal_id, $spj_id)
	{
		$this->db->select("COUNT(*) as jumlah");
		$this->db->from("z_spj_pelaksana_narsum");
		$this->db->where("internal_id",$internal_id);
		$this->db->where("spj_id",$spj_id);
		$this->db->where("deleted",0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_biaya_sbm_kategori($internal_id, $spj_id, $spj_pelaksana_id, $sbm_kategori_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("sbm_kategori_id", $sbm_kategori_id);
		$this->db->where("bayar", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_double_penugasan($start_date, $end_date, $internal_id, $pegawai_id)
	{
		$this->db->select("a.tanggal", false);
		$this->db->from("z_audit_internal_auditor_detail a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_parameter_pengawasan_tipe_sub d","c.sub_tipe_id = d.id AND d.deleted = 0 AND d.blocked = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id !=", $internal_id);
		$this->db->where("b.auditor_id", $pegawai_id);
		$this->db->where("b.kategori", "INTERNAL");
		$this->db->where("DATE(a.tanggal) BETWEEN '$start_date' AND '$end_date'");
		$this->db->group_by("a.tanggal");
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_double_penugasan1_block($start_date, $end_date, $internal_id, $pegawai_id)
	{
		$this->db->select("a.tanggal", false);
		$this->db->from("z_audit_internal_auditor_detail a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_parameter_pengawasan_tipe_sub d","c.sub_tipe_id = d.id AND d.deleted = 0 AND d.blocked = 1");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id !=", $internal_id);
		$this->db->where("b.auditor_id", $pegawai_id);
		$this->db->where("b.kategori", "INTERNAL");
		$this->db->where("DATE(a.tanggal) BETWEEN '$start_date' AND '$end_date'");
		$this->db->group_by("a.tanggal");
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_double_spj($internal_id, $pegawai_id, $date)
	{
		if ($date != '')
		{
			$exDate = explode(',', $date);
			for ($i=0; $i < COUNT($exDate); $i++)
			{
				$arrDate[] = $exDate[$i];
			}
			$tanggal = implode("|",$arrDate);

			$this->db->select("a.*, b.uraian as judul, e.nomor as nomor_st, b.status as status_spj", false);
			$this->db->from("z_spj_pelaksana a");
			$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0");
			$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
			$this->db->join("z_audit_internal_auditor d","a.internal_auditor_id = d.id AND d.deleted = 0");
			$this->db->join("z_audit_internal_surat_tugas e","c.id = e.internal_id");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id !=", $internal_id);
			$this->db->where("d.auditor_id", $pegawai_id);
			$this->db->where("d.kategori", "INTERNAL");
			$this->db->where("a.date REGEXP '$tanggal'");
			$this->db->group_by("a.id");
			$result = $this->db->get()->result();
		}
		else
		{
			$result = false;
		}
		return $result;
	}

	public function get_konfirmasi_kehadiran($pegawai_id)
	{
		$today = date('Y-m-d');

		$this->db->select("c.*, b.id as internal_auditor_id, d.id as absensi_id", false);
		$this->db->from("z_audit_internal_auditor_detail a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_absensi d","a.internal_id = d.internal_id AND a.internal_auditor_id = d.internal_auditor_id AND a.tanggal = d.tanggal AND d.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tanggal", $today);
		$this->db->where("b.auditor_id", $pegawai_id);
		$this->db->where("c.tahun !=", "2021");
		$this->db->where("d.id", null);
		$this->db->group_by("a.tanggal");
		$this->db->group_by("a.internal_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_konfirmasi_kehadiran($internal_id, $internal_auditor_id, $tanggal)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_absensi");
		$this->db->where("deleted", 0);
		$this->db->where("hadir", 1);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_auditor_id", $internal_auditor_id);
		$this->db->where("tanggal", $tanggal);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_surat_tugas($nomor)
	{
		$this->db->select("a.*, d.id as spj_id", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0 AND b.kategori = 'EKSTERNAL' AND b.sppd_anggaran IN('1','2') AND b.sppd_verifikasi = 1");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2");
		$this->db->join("z_spj d","a.id = d.internal_id AND d.deleted = 0 AND d.kategori = 2","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->like("c.nomor", $nomor);
		$this->db->group_by("a.id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_surat_tugas($nomor)
	{
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id");
		$this->db->like("i.nomor", $nomor);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_spj_pegawai($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", 1);
		$this->db->where("internal_id", $internal_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_spj_narsum($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", 2);
		$this->db->where("internal_id", $internal_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_pelaksana_tanggal($internal_id, $internal_auditor_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor_detail");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_auditor_id", $internal_auditor_id);
		$this->db->group_by("tanggal");
		$this->db->order_by("tanggal", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_sum_jumlah_hari($spj_pelaksana_id)
	{
		$this->db->select("SUM(jumlah_hari) as jumlah", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("sbm_kategori_id", 2);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_sum_uangharian($spj_pelaksana_id, $spj_kategori_id)
	{
		$this->db->select("SUM(total) as jumlah", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("spj_kategori_id", $spj_kategori_id);
		$this->db->where("sbm_kategori_id", 2);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_sum_uangrepresentasi($spj_pelaksana_id)
	{
		$this->db->select("SUM(total) as jumlah", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("sbm_kategori_id", 4);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_sum_biayapenginapan($spj_pelaksana_id)
	{
		$this->db->select("SUM(total) as jumlah", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("sbm_kategori_id", 3);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_sum_transport($spj_pelaksana_id, $riil)
	{
		$this->db->select("SUM(total) as jumlah", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("riil", $riil);
		$this->db->where("sbm_kategori_id", 1);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penugasan_uangmuka($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id, $sub_tipe_id)
	{
		$this->db->select("a.*, b.nomor as nomor_st, c.id as spj_id, d.nama as pelaksana", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id");
		$this->db->join("z_spj c","a.id = c.internal_id AND c.kategori = 1 AND c.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id","LEFT");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		if ($tipe_id != 'ALL')
		{
			$this->db->where("a.tipe_id",$tipe_id);
		}
		if ($sub_tipe_id != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$sub_tipe_id);
		}
		$this->db->order_by("start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_uangmuka_jenis($internal_id, $spj_id, $spj_pelaksana_id, $jenis)
	{
		$this->db->select("SUM(a.total) as jumlah", false);
		$this->db->from("z_spj_pelaksana_detail a");
		$this->db->join("z_spj_pelaksana b","a.spj_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj c","a.spj_id = c.id AND c.kategori = 1 AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		}
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.spj_id", $spj_id);
		$this->db->where("a.rincian", $jenis);
		$this->db->where("a.sbm_kategori_id", 5);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penugasan_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $tipe_id, $sub_tipe_id, $pegawai_id)
	{
		$this->db->select("a.*, b.nomor as nomor_st, b.tanggal as tanggal_st, c.status as status_spj, c.id as spj_id, d.nama as pelaksana, x.nama as tim_kerja, COUNT(distinct e.id) as jumlah_peserta", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id");
		$this->db->join("z_spj c","a.id = c.internal_id AND c.kategori = 1 AND c.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang x","a.pelaksana_bidang_id = x.id AND x.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_auditor e","a.id = e.internal_id AND e.deleted = 0","LEFT");
		$this->db->join("z_spj_pelaksana f","c.id = f.spj_id AND e.id = f.internal_auditor_id AND f.deleted = 0","LEFT");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		if ($pelaksana_bidang_id != 'ALL')
		{
			$this->db->where("a.pelaksana_bidang_id",$pelaksana_bidang_id);
		}
		if ($tipe_id != 'ALL')
		{
			$this->db->where("a.tipe_id",$tipe_id);
		}
		if ($sub_tipe_id != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$sub_tipe_id);
		}
		if ($pegawai_id != 'ALL')
		{
			$this->db->where("e.auditor_id",$pegawai_id);
		}
		$this->db->order_by("start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_perjadin_pegawai2($internal_id, $spj_id)
	{
		$this->db->select("a.*, b.nomor as nomor_st, b.tanggal as tanggal_st, c.status as status_spj, c.id as spj_id, d.nama as pelaksana, COUNT(distinct e.id) as jumlah_peserta", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id");
		$this->db->join("z_spj c","a.id = c.internal_id AND c.kategori = 1 AND c.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id","LEFT");
		$this->db->join("z_audit_internal_auditor e","a.id = e.internal_id AND e.deleted = 0","LEFT");
		$this->db->join("z_spj_pelaksana f","c.id = f.spj_id AND e.id = f.internal_auditor_id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id",$internal_id);
		$this->db->where("c.id",$spj_id);
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_perjadin_pegawai_komponen($internal_id, $auditor_id, $sbm_kategori_id)
	{
		$this->db->select("SUM(a.total) as jumlah", false);
		$this->db->from("z_spj_pelaksana_detail a");
		$this->db->join("z_spj_pelaksana b","a.spj_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","b.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->join("z_spj c","a.spj_id = c.id AND c.kategori = 1 AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		if ($auditor_id != 'ALL')
		{
			$this->db->where("b.auditor_id", $auditor_id);
		}
		if ($sbm_kategori_id != 'ALL')
		{
			$this->db->where("a.sbm_kategori_id", $sbm_kategori_id);
		}
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penugasan_nonperjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $supplier_id, $jenis_belanja_sub_id)
	{
		$this->db->select("a.*, d.nip as nip_pegawai, d.nama as nama_pegawai, g.nama as nama_ppk, e.nama as pelaksana, h.akun as kode_akun, h.nama as nama_akun", false);
		$this->db->from("z_spj_non a");
		$this->db->join("z_spj_non_detail b","a.id = b.spj_non_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor g","a.ppk_id = g.id AND g.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","d.inspektorat_id = e.id","LEFT");
		$this->db->join("z_manajemen_supplier f","a.supplier_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub h","a.jenis_belanja_sub_id = h.id","LEFT");
		$this->db->where("DATE(a.tanggal_kuitansi) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", 1);
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.satker_id",$pelaksana_id);
		}
		if ($supplier_id != 'ALL')
		{
			$this->db->where("a.supplier_id",$supplier_id);
		}
		if ($jenis_belanja_sub_id != 'ALL')
		{
			$this->db->where("a.jenis_belanja_sub_id",$jenis_belanja_sub_id);
		}
		$this->db->order_by("a.satker_id","ASC");
		$this->db->order_by("a.tanggal_kuitansi","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_paket_meeting($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id, $sub_tipe_id, $supplier_id)
	{
		$this->db->select("a.id as spj_non_id, c.*, COUNT(distinct d.id) as jumlah_peserta, e.nama as pelaksana, f.nama_alias, f.alamat, g.nama as nama_ppk", false);
		$this->db->from("z_spj_non a");
		$this->db->join("z_spj_non_detail b","a.id = b.spj_non_id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","a.internal_id = d.internal_id AND d.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat e","c.pelaksana_id = e.id","LEFT");
		$this->db->join("z_manajemen_supplier f","a.supplier_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor g","a.ppk_id = g.id AND g.deleted = 0","LEFT");
		$this->db->where("DATE(c.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", 2);
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("c.pelaksana_id",$pelaksana_id);
		}
		if ($tipe_id != 'ALL')
		{
			$this->db->where("c.tipe_id",$tipe_id);
		}
		if ($sub_tipe_id != 'ALL')
		{
			$this->db->where("c.sub_tipe_id",$sub_tipe_id);
		}
		if ($supplier_id != 'ALL')
		{
			$this->db->where("a.supplier_id",$supplier_id);
		}
		// $this->db->order_by("c.pelaksana_id","ASC");
		$this->db->order_by("c.start_date","ASC");
		$this->db->group_by("b.spj_non_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_nonperjadin_lampiran($spj_non_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("spj_non_id", $spj_non_id);
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_paket_meeting_nilai($spj_non_id)
	{
		$this->db->select("SUM(jumlah) as nilai", false);
		$this->db->from("z_spj_non_detail");
		$this->db->where("spj_non_id", $spj_non_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penugasan_paket_meeting_summary($spj_non_id, $kategori)
	{
		$this->db->select("SUM(kuantitas * hari) as jumlah_pax, SUM(harga) as jumlah_harga, SUM(jumlah) as total_harga", false);
		$this->db->from("z_spj_non_detail");
		$this->db->where("spj_non_id", $spj_non_id);
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penugasan_paket_meeting_nilai_all($internal_id, $kategori)
	{
		$this->db->select("SUM(a.jumlah) as total", false);
		$this->db->from("z_spj_non_detail a");
		$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
		$this->db->where("c.id", $internal_id);
		if ($kategori != 'ALL') {
			$this->db->where("b.kategori", $kategori);
		}
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penugasan_paket_meeting_fullboard($spj_non_id)
	{
		$this->db->select("SUM(kuantitas) as jumlah", false);
		$this->db->from("z_spj_non_detail");
		$this->db->where("spj_non_id", $spj_non_id);
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penugasan_honorarium_narsum($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id, $sub_tipe_id)
	{
		$this->db->select("a.uraian, b.*, c.judul, c.start_date, c.end_date, c.start_time, c.end_time, e.lokasi_detail, f.nama as nama_ppk", false);
		$this->db->from("z_spj a");
		$this->db->join("z_spj_pelaksana_narsum b","a.id = b.spj_id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","b.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_lokasi e","a.internal_id = e.internal_id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor f","a.ppk_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("DATE(c.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", 2);
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("c.pelaksana_id",$pelaksana_id);
		}
		if ($tipe_id != 'ALL')
		{
			$this->db->where("c.tipe_id",$tipe_id);
		}
		if ($sub_tipe_id != 'ALL')
		{
			$this->db->where("c.sub_tipe_id",$sub_tipe_id);
		}
		$this->db->order_by("c.start_date","ASC");
		$this->db->order_by("c.id","DESC");
		$this->db->order_by("d.sort_order","ASC");
		$this->db->group_by("b.internal_auditor_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_honorarium_narsum_detail($internal_id)
	{
		$this->db->select("a.uraian, b.*, c.judul, c.start_date, c.end_date, c.start_time, c.end_time, e.lokasi_detail, f.nama as nama_ppk", false);
		$this->db->from("z_spj a");
		$this->db->join("z_spj_pelaksana_narsum b","a.id = b.spj_id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","b.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_lokasi e","a.internal_id = e.internal_id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor f","a.ppk_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", 2);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("d.sort_order","ASC");
		$this->db->group_by("b.internal_auditor_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_honorarium_narsum_all($internal_id)
	{
		$this->db->select("SUM(b.tarif_total) as jumlah", false);
		$this->db->from("z_spj a");
		$this->db->join("z_spj_pelaksana_narsum b","a.id = b.spj_id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","b.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", 2);
		$this->db->where("a.internal_id", $internal_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_lokasi($internal_id)
	{
		$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
		$this->db->where("a.internal_id",$internal_id);
		$this->db->where("a.deleted",0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_lokasi_detail($internal_id)
	{
		$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
		$this->db->where("a.internal_id",$internal_id);
		$this->db->where("a.deleted",0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_bukti_fisik($spj_id, $spj_pelaksana_id, $sbm_kategori_id, $indikator_bukti)
	{
		$this->db->select("a.*, b.sbm_kategori_id, b.keterangan as keterangan_komponen, b.rincian as komponen_spj, b.jumlah_hari, b.keterangan as keterangan_komponen, b.deleted as deleted_detail, c.id as spj_pelaksana_id, c.nama as nama_pelaksana, e.nama as penerima_nama, f.nama as pic_nama", false);
		$this->db->from("z_spj_lampiran a");
		$this->db->join("z_spj_pelaksana_detail b","a.kode = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_spj_pelaksana c","a.spj_pelaksana_id = c.id AND c.deleted = 0");
		$this->db->join("z_spj d","a.spj_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditor e","a.penerima_by = e.users_id AND e.deleted = 0 AND e.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor f","d.pic_bukti_id = f.users_id AND f.deleted = 0 AND f.users_id != 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.jenis", 1);
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		}
		if ($sbm_kategori_id != 'ALL')
		{
			if ($sbm_kategori_id == 'VISUM')
			{
				$this->db->where("a.kode", $sbm_kategori_id);
			}
			else
			{
				$this->db->where("b.sbm_kategori_id", $sbm_kategori_id);
			}
		}
		if ($indikator_bukti != 'ALL')
		{
			if ($indikator_bukti == 'DONE')
			{
				$this->db->where("a.penerima_by !=", 0);
			}
			else
			{
				$this->db->where("a.penerima_by", 0);
			}
		}
		$this->db->order_by("c.nama", "ASC");
		$this->db->order_by("b.sort_order", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_bukti_fisik($spj_id, $spj_pelaksana_id, $sbm_kategori_id, $status_bukti)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_lampiran a");
		$this->db->join("z_spj_pelaksana_detail b","a.kode = b.id AND b.deleted = 0");
		$this->db->join("z_spj_pelaksana c","a.spj_pelaksana_id = c.id AND c.deleted = 0");
		$this->db->join("z_spj d","a.spj_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.jenis", 1);
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		}
		if ($sbm_kategori_id != 'ALL')
		{
			$this->db->where("b.sbm_kategori_id", $sbm_kategori_id);
		}
		if ($status_bukti != 'ALL')
		{
			if ($status_bukti == 'DONE')
			{
				$this->db->where("a.penerima_by !=", 0);
			}
			else
			{
				$this->db->where("a.penerima_by", 0);
			}
		}
		$this->db->order_by("b.sort_order", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_bukti_pic_fisik($spj_id, $spj_pelaksana_id, $sbm_kategori_id, $status_bukti)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_lampiran a");
		$this->db->join("z_spj_pelaksana_detail b","a.kode = b.id AND b.deleted = 0");
		$this->db->join("z_spj_pelaksana c","a.spj_pelaksana_id = c.id AND c.deleted = 0");
		$this->db->join("z_spj d","a.spj_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.jenis", 1);
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		}
		if ($sbm_kategori_id != 'ALL')
		{
			$this->db->where("b.sbm_kategori_id", $sbm_kategori_id);
		}
		if ($status_bukti != 'ALL')
		{
			if ($status_bukti == 'DONE')
			{
				$this->db->where("a.penerima_pic_by !=", 0);
			}
			else
			{
				$this->db->where("a.penerima_pic_by", 0);
			}
		}
		$this->db->order_by("b.sort_order", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_bukti_fisik_visum($spj_id, $spj_pelaksana_id, $status_bukti)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_lampiran a");
		$this->db->join("z_spj_pelaksana b","a.spj_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj c","a.spj_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.jenis", 1);
		$this->db->where("a.kode", "VISUM");
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		}
		if ($status_bukti != 'ALL')
		{
			if ($status_bukti == 'DONE')
			{
				$this->db->where("a.penerima_by !=", 0);
			}
			else
			{
				$this->db->where("a.penerima_by", 0);
			}
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_bukti_pic_fisik_visum($spj_id, $spj_pelaksana_id, $status_bukti)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_lampiran a");
		$this->db->join("z_spj_pelaksana b","a.spj_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj c","a.spj_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.jenis", 1);
		$this->db->where("a.kode", "VISUM");
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("a.spj_pelaksana_id", $spj_pelaksana_id);
		}
		if ($status_bukti != 'ALL')
		{
			if ($status_bukti == 'DONE')
			{
				$this->db->where("a.penerima_pic_by !=", 0);
			}
			else
			{
				$this->db->where("a.penerima_pic_by", 0);
			}
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_verifikasi($spj_id, $spj_pelaksana_id, $status_verifikasi)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","b.internal_id = d.internal_id AND a.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("a.id", $spj_pelaksana_id);
		}
		if ($status_verifikasi != 'ALL')
		{
			$this->db->where("a.verifikasi", $status_verifikasi);
		}
		$this->db->order_by("a.sort_order", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_verifikasi2($spj_id, $spj_pelaksana_id, $status_verifikasi)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","b.internal_id = d.internal_id AND a.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("a.id", $spj_pelaksana_id);
		}
		if ($status_verifikasi != 'ALL')
		{
			$this->db->where("a.verifikasi2", $status_verifikasi);
		}
		$this->db->order_by("a.sort_order", "ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_verifikasi_narsum($spj_id, $spj_pelaksana_id, $status_verifikasi)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0 AND b.kategori = 2");
		$this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","b.internal_id = d.internal_id AND a.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.spj_id", $spj_id);
		if ($spj_pelaksana_id != 'ALL')
		{
			$this->db->where("a.id", $spj_pelaksana_id);
		}
		if ($status_verifikasi != 'ALL')
		{
			$this->db->where("a.verifikasi", $status_verifikasi);
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_master_pegawai($inspektorat_id, $inspektorat_bidang_id, $status_pegawai)
	{
		$this->db->select("a.*, b.nama as satuan_kerja", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id AND b.deleted = 0");
		if ($inspektorat_id != 'ALL')
		{
			$this->db->where("a.inspektorat_id", $inspektorat_id);
		}
		if ($inspektorat_bidang_id != 'ALL')
		{
			$this->db->where("a.inspektorat_bidang_id", $inspektorat_bidang_id);
		}
		if ($status_pegawai != 'ALL')
		{
			$this->db->where("a.status_pegawai", $status_pegawai);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.signature !=", NULL);
		$this->db->order_by("a.golongan","DESC");
		$this->db->order_by("a.jabatan","DESC");
		$this->db->order_by("a.nama");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_realisasi_pegawai($auditor_id, $tanggal_awal, $tanggal_akhir, $tipe_id, $sub_tipe_id, $kategori)
	{
		$this->db->select("a.*, c.nomor as nomor_st, d.nama as nama_pelaksana, g.nama as pelaksana", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.kategori = 'INTERNAL' AND b.deleted = 0");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id");
		$this->db->join("z_manajemen_auditor d","b.auditor_id = d.id AND d.deleted = 0");
		if ($kategori == 'SPJ')
		{
			$this->db->join("z_spj e","a.id = e.internal_id AND e.deleted = 0 AND e.kategori = 1");
			$this->db->join("z_spj_pelaksana f","e.id = f.spj_id AND f.deleted = 0 AND f.auditor_id = '$auditor_id'");
		}
		$this->db->join("z_parameter_pegawai_inspektorat g","a.pelaksana_id = g.id AND g.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($auditor_id != 'ALL')
		{
			$this->db->where("b.auditor_id", $auditor_id);
		}
		if ($tipe_id != 'ALL')
		{
			$this->db->where("a.tipe_id", $tipe_id);
		}
		if ($sub_tipe_id != 'ALL')
		{
			$this->db->where("a.sub_tipe_id", $sub_tipe_id);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_realisasi_harian($auditor_id, $tanggal_awal, $tanggal_akhir, $tipe_id, $sub_tipe_id, $kategori)
	{
		if ($kategori == 'JUMLAH') {
			$this->db->select("SUM(g.jumlah_hari) as nominal", false);
		} else {
			$this->db->select("SUM(g.total) as nominal", false);
		}
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.kategori = 'INTERNAL' AND b.deleted = 0");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id");
		$this->db->join("z_manajemen_auditor d","b.auditor_id = d.id AND d.deleted = 0");
		$this->db->join("z_spj e","a.id = e.internal_id AND e.deleted = 0 AND e.kategori = 1");
		$this->db->join("z_spj_pelaksana f","e.id = f.spj_id AND f.deleted = 0 AND f.auditor_id = '$auditor_id'");
		$this->db->join("z_spj_pelaksana_detail g","f.id = g.spj_pelaksana_id AND g.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat h","a.pelaksana_id = h.id AND h.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($auditor_id != 'ALL')
		{
			$this->db->where("b.auditor_id", $auditor_id);
		}
		if ($tipe_id != 'ALL')
		{
			$this->db->where("a.tipe_id", $tipe_id);
		}
		if ($sub_tipe_id != 'ALL')
		{
			$this->db->where("a.sub_tipe_id", $sub_tipe_id);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("g.sbm_kategori_id", 2);
		$this->db->order_by("a.start_date","DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penugasan_bukti_fisik($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id, $sub_tipe_id, $status_bukti, $surat_tugas)
	{
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, g.id as internal_auditor_id, g.sppd_verifikasi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, j.id as spj_id, j.nomor_spj, j.status as status_spj, j.uraian as judul_spj, j.spby, j.spby_on, k.nama as spby_by_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0 AND g.sppd_anggaran = 1");
		$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_spj j","a.id = j.internal_id AND j.deleted = 0 AND j.kategori = 1","LEFT");
		$this->db->join("z_manajemen_auditor k","j.spby_by = k.users_id","LEFT");
		$this->db->join("z_spj_lampiran l","j.id = l.spj_id AND l.deleted = 0 AND l.jenis = 1");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun !=", "2021");
		if (trim($surat_tugas) != '')
		{
			$this->db->like("i.nomor", $surat_tugas);
		}
		else
		{
			if ($tipe_id != 'ALL')
			{
				$this->db->where("b.id",$tipe_id);
			}
			if ($sub_tipe_id != 'ALL')
			{
				$this->db->where("x.id",$sub_tipe_id);
			}
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$pelaksana_id);
			}
			if ($status_bukti != 'ALL')
			{
				if ($status_bukti == 'DONE')
				{
					$this->db->where("l.penerima_by !=", 0);
				}
				else
				{
					$this->db->where("l.penerima_by", 0);
				}
			}
		}
		$this->db->order_by("a.pelaksana_id","ASC");
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_bukti_dukung($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $tipe_id, $sub_tipe_id, $surat_tugas)
	{
		$this->db->select("a.*, b.nomor as nomor_st, c.nama as pelaksana", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id AND b.status = 2");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if (trim($surat_tugas) != '')
		{
			$this->db->like("b.nomor", $surat_tugas);
		}
		else
		{
			if ($tipe_id != 'ALL')
			{
				$this->db->where("a.tipe_id",$tipe_id);
			}
			if ($sub_tipe_id != 'ALL')
			{
				$this->db->where("a.sub_tipe_id",$sub_tipe_id);
			}
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$pelaksana_id);
			}
			if ($pelaksana_bidang_id != 'ALL')
			{
				$this->db->where("a.pelaksana_bidang_id",$pelaksana_bidang_id);
			}
		}
		$this->db->order_by("a.pelaksana_id","ASC");
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_summary_supplier($tanggal_awal, $tanggal_akhir, $kategori, $supplier_id)
	{
		$this->db->select("a.*, SUM(b.jumlah) as jumlah_tagihan, c.nama_alias as nama_supplier, c.alamat as alamat_supplier, c.nama_perusahaan", false);
		$this->db->from("z_spj_non a");
		$this->db->join("z_spj_non_detail b","a.id = b.spj_non_id AND b.deleted = 0");
		$this->db->join("z_manajemen_supplier c","a.supplier_id = c.id AND c.deleted = 0");
		$this->db->where("DATE(a.tanggal_kuitansi) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		if ($supplier_id != 'ALL') {
			$this->db->where("a.supplier_id", $supplier_id);
		}
		$this->db->order_by("jumlah_tagihan","DESC");
		$this->db->group_by("a.supplier_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_summary_supplier_detail($tanggal_awal, $tanggal_akhir, $kategori, $supplier_id)
	{
		$this->db->select("a.*, SUM(b.jumlah) as jumlah_tagihan, c.nama_alias as nama_supplier, c.alamat as alamat_supplier", false);
		$this->db->from("z_spj_non a");
		$this->db->join("z_spj_non_detail b","a.id = b.spj_non_id AND b.deleted = 0");
		$this->db->join("z_manajemen_supplier c","a.supplier_id = c.id AND c.deleted = 0");
		$this->db->where("DATE(a.tanggal_kuitansi) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		if ($supplier_id != 'ALL') {
			$this->db->where("a.supplier_id", $supplier_id);
		}
		$this->db->order_by("tanggal_kuitansi","ASC");
		$this->db->group_by("b.spj_non_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_data_ppk($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data_bendahara($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data_pegawai($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_honor_narsum($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 2);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_paket_meeting($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_non");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 2);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_nonperjadin($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_non");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 1);
		$result = $this->db->get()->row();
		return $result;
	}
}
