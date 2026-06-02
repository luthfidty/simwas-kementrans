<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit_internal_surat_tugas_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_audit_internal_surat_tugas';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_list_surat_tugas($pelaksana, $pelaksana_bidang_id, $tipe_id, $tipe_sub_id, $tanggal_awal, $tanggal_akhir, $pegawai_id, $program_prioritas, $jenis_anggaran, $search_value)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();

		$pelaksana_id = $users->inspektorat_id;

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as satuan_kerja, d.indikator_pk, d.risiko_kejadian, d.rincian_output, d.indikator_ro, d.detail_ro, d.sub_detail_ro, d.rincian_tahapan, d.tujuan, d.anggaran_nominal, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, i.status as st_status, i.nomor as st_nomor, i.tanggal as tanggal_surat_tugas, x.nama as sub_tipe_pengawasan, y.nama as tim_kerja, z.file_pendukung, z.created_on as tanggal_upload, zz.file_pendukung as file_pendukung_draft, zz.created_on as tanggal_upload_draft", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang y","a.pelaksana_bidang_id = y.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0","LEFT");
		if ($this->auth->role_id() == 4 || $this->auth->role_id() == 22) {
			$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
			$this->db->where("g.auditor_id",$users->id);
		} else if ($this->auth->role_id() == 8) {
			$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		}
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		$this->db->join("z_audit_internal_lampiran z","a.id = z.internal_id AND z.kategori = 'LAPORAN PENUGASAN' AND z.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_lampiran zz","a.id = zz.internal_id AND zz.kategori = 'DRAFT LAPORAN PENUGASAN' AND zz.deleted = 0","LEFT");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($search_value != '') {
			$this->db->like("a.judul", $search_value);
		}
		if ($tipe_id != 'ALL')
		{
			$this->db->where("b.id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("x.id",$tipe_sub_id);
		}
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 35 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 7 || $this->auth->user_id() == 155 || $this->auth->user_id() == 5 || $this->auth->role_id() == 37 || $this->auth->role_id() == 39)
		{
			if ($pelaksana != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$pelaksana);
			}
		}
		else
		{
			if ($pelaksana_id != '')
			{
				if ($pelaksana != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana);
				}
				else
				{
					if ($this->auth->role_id() == 8 || $this->auth->role_id() == 4 || $this->auth->role_id() == 22)
					{
						$this->db->where("(a.pelaksana_id='$pelaksana_id' OR h.inspektorat_id='$pelaksana_id')");
					}
					else
					{
						$this->db->where("a.pelaksana_id",$pelaksana_id);
					}
				}
			}
			else
			{
				if ($pelaksana != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana);
				}
			}
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
		}
		if ($pegawai_id != 'ALL') {
			$this->db->where("g.auditor_id", $pegawai_id);
		}
		if ($program_prioritas != 'ALL') {
			$this->db->where("a.program_prioritas", $program_prioritas);
		}
		if ($jenis_anggaran != 'ALL') {
			$this->db->where("a.jenis_anggaran", $jenis_anggaran);
		}
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_surat_tugas_monitoring($pelaksana_id, $tanggal_awal, $tanggal_akhir, $pegawai_id)
	{
		if ($pelaksana_id != 'ALL') {
			$pelaksana = " AND a.pelaksana_id = '$pelaksana_id' ";
		}

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as satuan_kerja, d.indikator_pk, d.risiko_kejadian, d.rincian_output, d.indikator_ro, d.detail_ro, d.sub_detail_ro, d.rincian_tahapan, d.tujuan, d.anggaran_nominal, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, i.status as st_status, i.nomor as st_nomor, i.tanggal as tanggal_surat_tugas, x.nama as sub_tipe_pengawasan, y.nama as tim_kerja, z.file_pendukung, z.created_on as tanggal_upload, zz.file_pendukung as file_pendukung_draft, zz.created_on as tanggal_upload_draft", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang y","a.pelaksana_bidang_id = y.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		$this->db->join("z_audit_internal_lampiran z","a.id = z.internal_id AND z.kategori = 'LAPORAN PENUGASAN' AND z.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_lampiran zz","a.id = zz.internal_id AND zz.kategori = 'DRAFT LAPORAN PENUGASAN' AND zz.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("g.auditor_id", $pegawai_id);
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND g.auditor_id = '$pegawai_id' AND g.deleted = 0 $pelaksana AND a.deleted = 0 OR a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND g.auditor_id = '$pegawai_id' AND g.deleted = 0 $pelaksana AND a.deleted = 0 OR '$tanggal_awal' BETWEEN a.start_date AND a.end_date AND g.auditor_id = '$pegawai_id' AND g.deleted = 0 $pelaksana AND a.deleted = 0");
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_surat_tugas_lokasi($internal_id)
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

	public function get_surat_tugas_lokasi_detail($internal_lokasi_id)
	{
		$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama, e.nama as negara_nama", false);
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
		$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_negara e","a.negara_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_lokasi_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_surat_tugas_perencanaan_anggaran($internal_id, $negara_id, $provinsi_id, $kabkota_id = 'ALL')
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_anggaran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("negara_id", $negara_id);
		if ($provinsi_id == '' || $provinsi_id == '0') {
			// code...
		} else {
			$this->db->where("provinsi_id", $provinsi_id);
		}
		if ($kabkota_id != 'ALL') {
			$this->db->where("kabkota_id", $kabkota_id);
		}
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_surat_tugas_pelaksana_jumlah($internal_id)
	{
		$this->db->select("COUNT(*) as jumlah");
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id",$internal_id);
		$this->db->where("deleted",0);
		$this->db->group_by("internal_id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_surat_tugas_pelaksana($internal_id, $kategori)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.whatsapp, b.whatsapp_send, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		$this->db->order_by("a.sort_order", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_surat_tugas_pelaksana($internal_id, $internal_auditor_id)
	{
		$this->db->select("a.*, b.nama as nama_peserta, b.whatsapp, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, b.users_id, d.nama as satker, e.lokasi_detail, e.negara_id, f.nama as provinsi_nama, g.nama as kabkota_nama, h.nama as negara_nama", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
		$this->db->join("z_audit_internal_lokasi e","a.internal_lokasi_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","e.kabkota_id = g.id AND g.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_negara h","e.negara_id = h.id AND h.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.id", $internal_auditor_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_surat_tugas_lampiran($internal_id, $kategori)
	{
		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lampiran a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $internal_id);
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_surat_tugas_ruangan($internal_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_schedule_room a");
		$this->db->join("z_audit_internal_schedule_detail b","a.id = b.internal_schedule_room_id AND b.deleted = 0");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_surat_tugas_susunan_acara($internal_id, $room_id)
	{
		$this->db->select("b.*", false);
		$this->db->from("z_audit_internal_schedule_room a");
		$this->db->join("z_audit_internal_schedule_detail b","a.id = b.internal_schedule_room_id AND b.deleted = 0");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.id", $room_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.tanggal");
		$this->db->order_by("b.waktu");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_surat_tugas_detail($internal_id)
	{
		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_surat_tugas_perencanaan($internal_plan_kode)
	{
		$this->db->select("a.*, b.nama as unit_kerja, c.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id","LEFT");
		$this->db->where("a.kode", $internal_plan_kode);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_surat_tugas_header($internal_id)
	{
		$this->db->select("a.*, b.nama as satuan_kerja, c.nama as tim_kerja, d.nama as tipe_penugasan, e.nama as sub_tipe_penugasan, f.kode as kode_rencana, f.tahun as tahun_rencana, f.anggaran_nominal, f.indikator_pk, f.rincian_tahapan, f.risiko_kejadian, f.start_date as start_date_rencana, f.end_date as end_date_rencana, f.kode as internal_plan_kode, f.kode_program, f.uraian_program, f.kode_kegiatan, f.uraian_kegiatan, f.kode_output, f.uraian_output, f.kode_rincian_output as kode_suboutput, f.rincian_output as uraian_suboutput, f.kode_detail_ro as kode_komponen, f.detail_ro as uraian_komponen, f.kode_sub_detail_ro as kode_subkomponen, f.sub_detail_ro as uraian_subkomponen, g.status as st_status, g.nomor as st_nomor, h.nama as satuan_kerja_rencana, i.nama as tim_kerja_rencana", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub e","a.sub_tipe_id = e.id","LEFT");
		$this->db->join("z_audit_internal_plan f","a.kode = f.kode AND f.revisi = 0 AND f.status != 3","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","a.id = g.internal_id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat h","f.pelaksana_id = h.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang i","f.pelaksana_bidang_id = i.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_surat_tugas_histori($internal_id, $kategori)
	{
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("a.kode", $internal_id);
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_surat_tugas_lokasi($internal_id)
	{
		$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama, e.nama as negara_nama", false);
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
		$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_negara e","a.negara_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->group_by("a.negara_id");
		$this->db->group_by("a.provinsi_id");
		$this->db->group_by("a.kabkota_id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_surat_tugas_pegawai($internal_id)
	{
		$this->db->select("a.*, b.id as internal_auditor_id, c.nama as satuan_kerja, d.nama as tim_kerja", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.auditor_id AND b.deleted = 0 AND b.internal_id = '$internal_id'","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.inspektorat_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.inspektorat_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.active", 1);
		$this->db->where("a.internal", 1);
		$this->db->where("a.users_id !=", 0);
		$this->db->where("a.nip !=", 0);
		$this->db->where("a.inspektorat_bidang_id !=", 0);
		$this->db->order_by("a.inspektorat_id", "ASC");
		$this->db->order_by("a.inspektorat_bidang_id", "DESC");
		$this->db->order_by("a.status_pegawai", "ASC");
		$this->db->order_by("a.golongan", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_sum_perencanaan_anggaran($internal_id, $sbm_kategori_id, $negara_id, $provinsi_id, $kabkota_id = 'ALL')
	{
		$this->db->select("SUM(total) as total", false);
		$this->db->from("z_audit_internal_plan_anggaran");
		$this->db->where("deleted", 0);
		if ($sbm_kategori_id != 'ALL') {
			$this->db->where("sbm_kategori_id", $sbm_kategori_id);
		}
		$this->db->where("internal_id", $internal_id);
		$this->db->where("negara_id", $negara_id);
		if ($provinsi_id == '' || $provinsi_id == '0') {
			// code...
		} else {
			$this->db->where("provinsi_id", $provinsi_id);
		}
		if ($kabkota_id != 'ALL') {
			$this->db->where("kabkota_id", $kabkota_id);
		}
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_sum_perencanaan_anggaran_all($internal_id, $sbm_kategori_id)
	{
		$this->db->select("SUM(a.total) as total", false);
		$this->db->from("z_audit_internal_plan_anggaran a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
		// $this->db->join("z_audit_internal_lokasi c","a.internal_id = c.internal_id AND b.id = c.internal_id AND a.negara_id = c.negara_id AND a.provinsi_id = c.provinsi_id AND c.deleted = 0");
		if ($sbm_kategori_id != 'ALL') {
			$this->db->where("a.sbm_kategori_id", $sbm_kategori_id);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_perencanaan_anggaran($internal_id, $sbm_kategori_id, $negara_id, $provinsi_id, $kabkota_id = 'ALL')
	{
		$this->db->select("a.*, b.nama as spj_kategori_nama", false);
		$this->db->from("z_audit_internal_plan_anggaran a");
		$this->db->join("z_parameter_spj_kategori b","a.spj_kategori_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($sbm_kategori_id != 'ALL') {
			$this->db->where("a.sbm_kategori_id", $sbm_kategori_id);
		}
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.negara_id", $negara_id);
		if ($provinsi_id == '' || $provinsi_id == '0') {
			// code...
		} else {
			$this->db->where("a.provinsi_id", $provinsi_id);
		}
		if ($kabkota_id != 'ALL') {
			$this->db->where("a.kabkota_id", $kabkota_id);
		}
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_perencanaan_mapping($tahun, $pelaksana_id, $pelaksana_bidang_id)
	{
		$this->db->select("a.*, b.nama as unit_kerja, c.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun", $tahun);
		$this->db->where("a.status IN('1','2')");
		$this->db->where("a.tipe_id !=", 0);
		$this->db->where("a.revisi", 0);
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$this->db->where("a.pelaksana_bidang_id",$pelaksana_bidang_id);
		}
		$this->db->order_by("a.kode_program");
		$this->db->order_by("a.kode_kegiatan");
		$this->db->order_by("a.kode_output");
		$this->db->order_by("a.kode_rincian_output");
		$this->db->order_by("a.kode_detail_ro");
		$this->db->order_by("a.kode_sub_detail_ro");
		$this->db->order_by("a.start_date");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_list_surat_tugas_spd($internal_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0 AND b.sppd_anggaran = 1");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2 AND c.spd = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id",$internal_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_list_surat_tugas_perencanaan($internal_plan_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_plan_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_list_surat_tugas_perencanaan_anggaran($internal_id)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_plan_anggaran a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_lokasi c","a.internal_id = c.internal_id AND b.id = c.internal_id AND a.negara_id = c.negara_id AND a.provinsi_id = c.provinsi_id AND c.deleted = 0");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_list_surat_tugas_realisasi($internal_plan_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("deleted", 0);
		$this->db->where("internal_plan_id", $internal_plan_id);
		$result = $this->db->get()->result();
		return $result;
	}
}
