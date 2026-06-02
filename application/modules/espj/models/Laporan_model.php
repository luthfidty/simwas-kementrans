<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_model extends BF_Model
{
	protected $table_name 	= 'z_spj';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

    public function get_summary_perjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status, $return_details = true)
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
		$this->db->join("z_spp spp","c.id = spp.kode AND spp.deleted = 0 AND spp.kategori = 'PERJADIN' AND spp.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
		$this->db->join("z_spm spm","c.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'PERJADIN' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("spp.id", null);
        $this->db->where("spm.id", null);
        $this->db->where("a.deleted", 0);
        $this->db->where("e.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("a.sbm_kategori_id != '5'");
        if ($status != 'ALL') {
            $this->db->where("c.status", $status);
        }
        if ($pelaksana_id != 'ALL') {
            $this->db->where("e.pelaksana_id", $pelaksana_id);
        }
        if ($pelaksana_bidang_id != 'ALL') {
            $this->db->where("e.pelaksana_bidang_id", $pelaksana_bidang_id);
        }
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

    public function get_summary_paket_meeting_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status, $return_details = true)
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
		$this->db->join("z_spp spp","b.id = spp.kode AND spp.deleted = 0 AND spp.kategori = 'PAKET MEETING' AND spp.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->join("z_spm spm","b.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'PAKET MEETING' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("spp.id", null);
        $this->db->where("spm.id", null);
        $this->db->where("a.deleted", 0);
        $this->db->where("c.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("b.kategori", "2");
        if ($status != 'ALL') {
            $this->db->where("b.status", $status);
        }
        if ($pelaksana_id != 'ALL') {
            $this->db->where("c.pelaksana_id", $pelaksana_id);
        }
        if ($pelaksana_bidang_id != 'ALL') {
            $this->db->where("c.pelaksana_bidang_id", $pelaksana_bidang_id);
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

    public function get_summary_narsum_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status, $return_details = true)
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
		$this->db->join("z_spp spp","b.id = spp.kode AND spp.deleted = 0 AND spp.kategori = 'NARASUMBER' AND spp.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->join("z_spm spm","b.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'NARASUMBER' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("spp.id", null);
        $this->db->where("spm.id", null);
        $this->db->where("a.deleted", 0);
        $this->db->where("c.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        if ($status != 'ALL') {
            $this->db->where("b.status", $status);
        }
        if ($pelaksana_id != 'ALL') {
            $this->db->where("c.pelaksana_id", $pelaksana_id);
        }
        if ($pelaksana_bidang_id != 'ALL') {
            $this->db->where("c.pelaksana_bidang_id", $pelaksana_bidang_id);
        }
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

    public function get_summary_nonperjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status, $return_details = true)
    {
        $this->db->select("b.*, b.status, d.nama as nama_pegawai, e.nama as nama_ppk, f.nama as pelaksana, SUM(a.jumlah) as total_nominal", false);
        $this->db->from("z_spj_non_detail a");
        $this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","b.pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","b.ppk_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","d.inspektorat_id = f.id","LEFT");
		$this->db->join("z_manajemen_supplier g","b.supplier_id = g.id AND g.deleted = 0","LEFT");
		$this->db->join("z_spp spp","b.id = spp.kode AND spp.deleted = 0 AND spp.kategori = 'NON PERJADIN' AND spp.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->join("z_spm spm","b.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'NON PERJADIN' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("spp.id", null);
        $this->db->where("spm.id", null);
        $this->db->where("a.deleted", 0);
        $this->db->where("b.tanggal_kuitansi BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("b.kategori", "1");
        if ($status != 'ALL') {
            $this->db->where("b.status", $status);
        }
        if ($pelaksana_id != 'ALL') {
            $this->db->where("b.satker_id", $pelaksana_id);
        }
        // if ($pelaksana_bidang_id != 'ALL') {
        //     $this->db->where("c.pelaksana_bidang_id", $pelaksana_bidang_id);
        // }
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

    public function get_summary_belanja_pegawai_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status, $return_details = true)
    {
        $this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja, SUM(a.total) as total_nominal", false);
        $this->db->from("z_spj_belanja a");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
        $this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_spp spp","a.id = spp.kode AND spp.deleted = 0 AND spp.kategori = 'BELANJA PEGAWAI' AND spp.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->join("z_spm spm","a.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'BELANJA PEGAWAI' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("spp.id", null);
        $this->db->where("spm.id", null);
        $this->db->where("a.deleted", 0);
        $this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        if ($status != 'ALL') {
            $this->db->where("a.status", $status);
        }
        if ($pelaksana_id != 'ALL') {
            $this->db->where("a.satker_id", $pelaksana_id);
        }
        // if ($pelaksana_bidang_id != 'ALL') {
        //     $this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
        // }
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

    public function get_summary_kontraktual_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status, $return_details = true)
    {
        $this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja, SUM(a.nilai_kontrak) as total_nominal", false);
        $this->db->from("z_spj_kontraktual a");
        $this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_spp spp","a.id = spp.kode AND spp.deleted = 0 AND spp.kategori = 'KONTRAKTUAL' AND spp.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->join("z_spm spm","a.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'KONTRAKTUAL' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("spp.id", null);
        $this->db->where("spm.id", null);
        $this->db->where("a.deleted", 0);
        $this->db->where("a.tanggal_mulai_kontrak BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        if ($status != 'ALL') {
            $this->db->where("a.status", $status);
        }
        if ($pelaksana_id != 'ALL') {
            $this->db->where("a.satker_id", $pelaksana_id);
        }
        // if ($pelaksana_bidang_id != 'ALL') {
        //     $this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
        // }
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

    function get_summary_sk_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status, $return_details = true)
    {
        $this->db->select("a.*, c.jenis_sk, c.nomor as nomor_sk, c.uraian as sk_master_uraian, c.tanggal as sk_master_tanggal, SUM(b.total_kotor) as total_nominal", false);
		$this->db->from("z_spj_sk a");
		$this->db->join("z_spj_sk_detail b","a.id = b.spj_sk_id AND b.deleted = 0");
		$this->db->join("z_spj_sk_master c","a.sk_master_id = c.id AND c.deleted = 0");
		// $this->db->join("z_spj_sk_master_detail d","c.id = d.sk_master_id AND d.deleted = 0");
		$this->db->join("z_parameter_spj_jenis_belanja e","a.jenis_belanja_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub f","a.jenis_belanja_sub_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub_detail g","a.jenis_belanja_sub_detail_id = g.id AND g.deleted = 0","LEFT");
		$this->db->join("z_spby h","a.id = h.kode AND h.deleted = 0 AND h.kategori = 'SURAT KEPUTUSAN'","LEFT");
		$this->db->join("z_spp spp","a.id = spp.kode AND spp.deleted = 0 AND spp.kategori = 'SURAT KEPUTUSAN' AND spp.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->join("z_spm spm","a.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'SURAT KEPUTUSAN' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
        $this->db->where("spp.id", null);
        $this->db->where("spm.id", null);
		$this->db->where("a.periode_awal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
        if ($status != 'ALL') {
            $this->db->where("a.status", $status);
        }
        // if ($pelaksana_id != 'ALL') {
        //     $this->db->where("a.satker_id", $pelaksana_id);
        // }
        // if ($pelaksana_bidang_id != 'ALL') {
        //     $this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
        // }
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

    function get_summary_belum_buat_spj($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status, $return_details = true)
    {
        // aggregate plan amounts per internal_id first to avoid multiplication by auditor joins
        $sub = $this->db
            ->select("internal_id, SUM(total) as total_nominal", false)
            ->from("z_audit_internal_plan_anggaran")
            ->where("deleted", 0)
            ->group_by("internal_id")
            ->get_compiled_select();

        $this->db->select("a.*, c.nomor as nomor_st, d.nama as tipe_pengawasan, e.nama as sub_tipe_pengawasan, f.nama as pelaksana, k.nama as tim_kerja, g.kode_tujuan as lokasi, h.nama as provinsi, IFNULL(i.total_nominal, 0) as total_nominal", false);
        $this->db->from("z_audit_internal a");
        $this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0 AND b.sppd_anggaran = 1 AND b.sppd_verifikasi = $status");
        $this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.spd = 1");
        $this->db->join("($sub) i","a.id = i.internal_id","LEFT");
        $this->db->join("z_spj j","a.id = j.internal_id AND j.kategori = 1 AND j.deleted = 0","LEFT");
        $this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id","LEFT");
        $this->db->join("z_parameter_pengawasan_tipe_sub e","a.sub_tipe_id = e.id","LEFT");
        $this->db->join("z_parameter_pegawai_inspektorat f","a.pelaksana_id = f.id","LEFT");
        $this->db->join("z_parameter_pegawai_inspektorat_bidang k","a.pelaksana_bidang_id = k.id","LEFT");
        $this->db->join("z_parameter_satker_tujuan g","a.tujuan_id = g.id","LEFT");
        $this->db->join("z_parameter_satker_provinsi h","g.provinsi_id = h.id","LEFT");
        $this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("a.deleted", 0);
        $this->db->where("j.id", null);
        if ($pelaksana_id != 'ALL') {
            $this->db->where("a.pelaksana_id", $pelaksana_id);
        }
        if ($pelaksana_bidang_id != 'ALL') {
            $this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
        }
        $this->db->group_by("a.id");
        $this->db->order_by("a.start_date", "ASC");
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

    public function get_summary_pembayaran_perjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $table, $return_details = true)
    {
        $this->db->select("b.id as spj_id, c.id, c.judul, c.start_date, c.end_date, c.jenis_perjadin, e.nama as pelaksana, f.nama as tim_kerja, d.nomor as nomor_st, b.status, SUM(a.nominal) as total_nominal", false);
        $this->db->from("$table a");
        $this->db->join("z_spj b","a.kode = b.id AND b.kategori = 1 AND b.deleted = 0");
        $this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
        $this->db->join("z_audit_internal_surat_tugas d","c.id = d.internal_id","LEFT");
        $this->db->join("z_parameter_pegawai_inspektorat e","c.pelaksana_id = e.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang f","c.pelaksana_bidang_id = f.id","LEFT");
        if ($table == 'z_spp') {
            $this->db->join("z_spm spm","b.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'PERJADIN' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
            $this->db->where("spm.id", null);
        }
        $this->db->where("a.deleted", 0);
        $this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("a.kategori", "PERJADIN");
        if ($pelaksana_id != 'ALL') {
            $this->db->where("c.pelaksana_id", $pelaksana_id);
        }
        if ($pelaksana_bidang_id != 'ALL') {
            $this->db->where("c.pelaksana_bidang_id", $pelaksana_bidang_id);
        }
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

    public function get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $table, $return_details = true)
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
		if ($table == 'z_spp') {
            $this->db->join("z_spm spm","b.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'PAKET MEETING' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
            $this->db->where("spm.id", null);
        }
        $this->db->where("a.deleted", 0);
        $this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("a.kategori", "PAKET MEETING");
        $this->db->where("b.kategori", "2");
        if ($pelaksana_id != 'ALL') {
            $this->db->where("c.pelaksana_id", $pelaksana_id);
        }
        if ($pelaksana_bidang_id != 'ALL') {
            $this->db->where("c.pelaksana_bidang_id", $pelaksana_bidang_id);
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

    public function get_summary_pembayaran_narsum($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $table, $return_details = true)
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
        if ($table == 'z_spp') {
            $this->db->join("z_spm spm","b.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'NARASUMBER' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
            $this->db->where("spm.id", null);
        }
        $this->db->where("x.deleted", 0);
        $this->db->where("x.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("x.kategori", "NARASUMBER");
        if ($pelaksana_id != 'ALL') {
            $this->db->where("c.pelaksana_id", $pelaksana_id);
        }
        if ($pelaksana_bidang_id != 'ALL') {
            $this->db->where("c.pelaksana_bidang_id", $pelaksana_bidang_id);
        }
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

    public function get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $table, $return_details = true)
    {
        $this->db->select("b.*, b.status, d.nama as nama_pegawai, e.nama as nama_ppk, f.nama as pelaksana, SUM(a.nominal) as total_nominal", false);
        $this->db->from("$table a");
        $this->db->join("z_spj_non b","a.kode = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","b.pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","b.ppk_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","d.inspektorat_id = f.id","LEFT");
		$this->db->join("z_manajemen_supplier g","b.supplier_id = g.id AND g.deleted = 0","LEFT");
		if ($table == 'z_spp') {
            $this->db->join("z_spm spm","b.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'NON PERJADIN' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
            $this->db->where("spm.id", null);
        }
        $this->db->where("a.deleted", 0);
        $this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("a.kategori", "NON PERJADIN");
        $this->db->where("b.kategori", "1");
        if ($pelaksana_id != 'ALL') {
            $this->db->where("b.satker_id", $pelaksana_id);
        }
        // if ($pelaksana_bidang_id != 'ALL') {
        //     $this->db->where("c.pelaksana_bidang_id", $pelaksana_bidang_id);
        // }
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

    public function get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $table, $return_details = true)
    {
        $this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja, SUM(x.nominal) as total_nominal", false);
        $this->db->from("$table x");
		$this->db->join("z_spj_belanja a","a.id = x.kode AND a.deleted = 0");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
        $this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
		if ($table == 'z_spp') {
            $this->db->join("z_spm spm","a.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'BELANJA PEGAWAI' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
            $this->db->where("spm.id", null);
        }
        $this->db->where("x.deleted", 0);
        $this->db->where("x.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("x.kategori", "BELANJA PEGAWAI");
        if ($pelaksana_id != 'ALL') {
            $this->db->where("a.satker_id", $pelaksana_id);
        }
        // if ($pelaksana_bidang_id != 'ALL') {
        //     $this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
        // }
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

    public function get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $table, $return_details = true)
    {
        $this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja, SUM(x.nominal) as total_nominal", false);
        $this->db->from("$table x");
        $this->db->join("z_spj_kontraktual a","a.id = x.kode AND a.deleted = 0");
        $this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
        if ($table == 'z_spp') {
            $this->db->join("z_spm spm","a.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'KONTRAKTUAL' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
            $this->db->where("spm.id", null);
        }
        $this->db->where("x.deleted", 0);
        $this->db->where("x.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("x.kategori", "KONTRAKTUAL");
        if ($pelaksana_id != 'ALL') {
            $this->db->where("a.satker_id", $pelaksana_id);
        }
        // if ($pelaksana_bidang_id != 'ALL') {
        //     $this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
        // }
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

    function get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $table, $return_details = true)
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
        $this->db->join("z_spby h","a.id = h.kode AND h.deleted = 0 AND h.kategori = 'SURAT KEPUTUSAN'","LEFT");
        if ($table == 'z_spp') {
            $this->db->join("z_spm spm","a.id = spm.kode AND spm.deleted = 0 AND spm.kategori = 'SURAT KEPUTUSAN' AND spm.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'","LEFT");
            $this->db->where("spm.id", null);
        }
        $this->db->where("x.deleted", 0);
        $this->db->where("x.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
        $this->db->where("x.kategori", "SURAT KEPUTUSAN");
        // if ($pelaksana_id != 'ALL') {
        //     $this->db->where("a.satker_id", $pelaksana_id);
        // }
        // if ($pelaksana_bidang_id != 'ALL') {
        //     $this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
        // }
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

    function get_total_pph21_sk($spj_sk_id) {
        $this->db->select("SUM(total_pph21) as total_pph21", false);
        $this->db->from("z_spj_sk_detail");
        $this->db->where("spj_sk_id", $spj_sk_id);
        $this->db->where("deleted", 0);
        $row = $this->db->get()->row();
        return isset($row->total_pph21) ? (float)$row->total_pph21 : 0;
    }

    function get_total_bersih_sk($spj_sk_id) {
        $this->db->select("SUM(total_bersih) as total_bersih", false);
        $this->db->from("z_spj_sk_detail");
        $this->db->where("spj_sk_id", $spj_sk_id);
        $this->db->where("deleted", 0);
        $row = $this->db->get()->row();
        return isset($row->total_bersih) ? (float)$row->total_bersih : 0;
    }
}
