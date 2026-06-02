<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pepka_program_kerja_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_audit_internal_plan';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_list_program_kerja($pelaksana_id, $pelaksana_bidang_id, $tipe_penugasan, $tahun, $program, $kegiatan, $output, $suboutput, $komponen, $subkomponen, $periode_revisi)
	{
		$this->db->select("kode_sts_history", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("tahun", $tahun);
		$this->db->order_by("id_api", "DESC");
		$status_history = $this->db->get()->row();

		$this->db->select("a.*", false);
		$this->db->from("z_anggaran_uraian a");
		if ($periode_revisi == 'ALL' || $periode_revisi == 'MAP') {
			$this->db->join("z_audit_internal_plan b","a.kode_program = b.kode_program AND a.kode_kegiatan = b.kode_kegiatan AND a.kode_output = b.kode_output AND a.kode_suboutput = b.kode_rincian_output AND a.kode_komponen = b.kode_detail_ro AND a.kode_subkomponen = b.kode_sub_detail_ro AND b.deleted = 0 AND b.revisi = 0","LEFT");
		} else {
			$this->db->join("z_audit_internal_plan_log b","a.kode_program = b.kode_program AND a.kode_kegiatan = b.kode_kegiatan AND a.kode_output = b.kode_output AND a.kode_suboutput = b.kode_rincian_output AND a.kode_komponen = b.kode_detail_ro AND a.kode_subkomponen = b.kode_sub_detail_ro AND b.deleted = 0 AND b.revisi_ke = '$periode_revisi'","LEFT");
		}
		if ($periode_revisi != 'MAP') {
			if ($pelaksana_id != 'ALL') {
				$this->db->where("b.pelaksana_id",$pelaksana_id);
			}
			if ($pelaksana_bidang_id != 'ALL') {
				$this->db->where("b.pelaksana_bidang_id",$pelaksana_bidang_id);
			}
		}
		if ($tipe_penugasan != 'ALL') {
			$this->db->where("b.tipe_id",$tipe_penugasan);
		}
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun",$tahun);
		}
		if ($program != 'ALL') {
			$this->db->where("a.kode_program",$program);
		}
		if ($kegiatan != 'ALL') {
			$this->db->where("a.kode_kegiatan",$kegiatan);
		}
		if ($output != 'ALL') {
			$this->db->where("a.kode_output",$output);
		}
		if ($suboutput != 'ALL') {
			$this->db->where("a.kode_suboutput",$suboutput);
		}
		if ($komponen != 'ALL') {
			$this->db->where("a.kode_komponen",$komponen);
		}
		if ($subkomponen != 'ALL') {
			$this->db->where("a.kode_subkomponen",$subkomponen);
		}
		if ($periode_revisi == 'ALL' || $periode_revisi == 'MAP') {
			$this->db->where("a.kode_sts_history",$status_history->kode_sts_history);
		}
		$this->db->group_by("a.kode_program");
		$this->db->group_by("a.kode_kegiatan");
		$this->db->group_by("a.kode_output");
		$this->db->group_by("a.kode_suboutput");
		$this->db->group_by("a.kode_komponen");
		$this->db->group_by("a.kode_subkomponen");
		$this->db->order_by("a.kode_program");
		$this->db->order_by("a.kode_kegiatan");
		$this->db->order_by("a.kode_output");
		$this->db->order_by("a.kode_suboutput");
		$this->db->order_by("a.kode_komponen");
		$this->db->order_by("a.kode_subkomponen");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_non($pelaksana_id, $pelaksana_bidang_id, $tipe_penugasan, $tahun)
	{
		$this->db->select("kode_sts_history", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("tahun", $tahun);
		$this->db->order_by("id_api", "DESC");
		$status_history = $this->db->get()->row();

		$this->db->select("a.*, c.nama as satuan_kerja, d.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_anggaran_uraian b","a.kode_program = b.kode_program AND a.kode_kegiatan = b.kode_kegiatan AND a.kode_output = b.kode_output AND a.kode_rincian_output = b.kode_suboutput AND a.kode_detail_ro = b.kode_komponen AND a.kode_sub_detail_ro = b.kode_subkomponen AND b.tahun = '$tahun' AND b.kode_sts_history = '$status_history->kode_sts_history'","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$this->db->where("a.pelaksana_bidang_id",$pelaksana_bidang_id);
		}
		if ($tipe_penugasan != 'ALL') {
			$this->db->where("a.tipe_id",$tipe_penugasan);
		}
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun",$tahun);
		}
		$this->db->where("a.deleted",0);
		$this->db->where("a.revisi",0);
		$this->db->where("b.id",null);
		$this->db->group_by("a.id");
		$this->db->order_by("a.pelaksana_id");
		$this->db->order_by("a.pelaksana_bidang_id");
		$this->db->order_by("a.start_date");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_penugasan, $tahun, $tanggal_awal, $tanggal_akhir, $program, $kegiatan, $output, $suboutput, $komponen, $subkomponen, $periode_revisi, $realisasi)
	{
		$this->db->select("a.*, b.nama as satuan_kerja, c.nama as tim_kerja, d.nama as tipe_penugasan, COUNT(e.kode) as jumlah_realisasi", false);
		if ($periode_revisi == 'ALL' || $periode_revisi == 'MAP') {
			$this->db->from("z_audit_internal_plan a");
		} else {
			$subquery = "(SELECT MAX(id) as max_id 
                      FROM z_audit_internal_plan_log 
                      WHERE deleted = 0 
                      AND revisi_ke = '$periode_revisi' 
                      GROUP BY kode) sub_a";
        
			$this->db->from("z_audit_internal_plan_log a");
			$this->db->join($subquery, "a.id = sub_a.max_id", "inner");
		}
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_audit_internal e","a.kode = e.kode AND e.deleted = 0","LEFT");
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$this->db->where("a.pelaksana_bidang_id",$pelaksana_bidang_id);
		}
		if ($tipe_penugasan != 'ALL') {
			$this->db->where("a.tipe_id",$tipe_penugasan);
		}
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun",$tahun);
		}
		if ($program != 'ALL') {
			$this->db->where("a.kode_program",$program);
		}
		if ($kegiatan != 'ALL') {
			$this->db->where("a.kode_kegiatan",$kegiatan);
		}
		if ($output != 'ALL') {
			$this->db->where("a.kode_output",$output);
		}
		if ($suboutput != 'ALL') {
			$this->db->where("a.kode_rincian_output",$suboutput);
		}
		if ($komponen != 'ALL') {
			$this->db->where("a.kode_detail_ro",$komponen);
		}
		if ($subkomponen != 'ALL') {
			$this->db->where("a.kode_sub_detail_ro",$subkomponen);
		}
		if ($periode_revisi == 'ALL' || $periode_revisi == 'MAP') {
			$this->db->where("a.revisi",0);
		} else {
			$this->db->where("a.revisi_ke",$periode_revisi);
		}
		if ($realisasi != 'ALL') {
			if ($realisasi == '1') {
				$this->db->where("e.id !=",null);
			} else {
				$this->db->where("e.id",null);
			}
		}
		$this->db->where("a.deleted",0);
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("a.kode_kegiatan");
		$this->db->order_by("a.kode_output");
		$this->db->order_by("a.kode_rincian_output");
		$this->db->order_by("a.kode_detail_ro");
		$this->db->order_by("a.kode_sub_detail_ro");
		$this->db->order_by("a.pelaksana_id");
		$this->db->order_by("a.pelaksana_bidang_id");
		$this->db->order_by("a.start_date");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_perencanaan_draft($tahun, $pelaksana_id)
	{
		$this->db->select("a.*, b.nama as satuan_kerja, c.nama as tim_kerja, d.nama as tipe_penugasan", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id AND d.deleted = 0","LEFT");
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun",$tahun);
		}
		$this->db->where("a.deleted",0);
		$this->db->where("a.kode_pengajuan", 0);
		$this->db->where("a.status", 0);
		$this->db->where("a.revisi", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_perencanaan_pengajuan($tahun, $pelaksana_id, $status='ALL')
	{
		$this->db->select("a.*, SUM(b.anggaran_nominal) as jumlah_anggaran, c.nama as satuan_kerja", false);
		$this->db->from("z_audit_internal_plan_submission a");
		$this->db->join("z_audit_internal_plan b","a.kode = b.kode_pengajuan AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.unit_id = c.id");
		$this->db->where("a.deleted", 0);
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun", $tahun);
		}
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.unit_id", $pelaksana_id);
		}
		if ($status != 'ALL') {
			$this->db->where("a.status", $status);
		}
		$this->db->order_by("a.unit_id");
		$this->db->order_by("a.tanggal");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_program_kerja_perencanaan_pengajuan($kode_pengajuan)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_submission");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $kode_pengajuan);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_program_kerja_usulan($kode_pengajuan)
	{
		$this->db->select("a.*, b.nama as satuan_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		$this->db->order_by("a.pelaksana_id");
		$this->db->order_by("a.start_date");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_setting($kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_setting");
		$this->db->where("deleted", 0);
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->order_by("tanggal_awal");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_list_program_kerja_setting($tanggal)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_setting");
		$this->db->where("deleted", 0);
		$this->db->where("'$tanggal' BETWEEN tanggal_awal AND tanggal_akhir");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_penugasan, $tahun, $tanggal_awal, $tanggal_akhir, $program, $kegiatan, $output, $suboutput, $komponen, $subkomponen, $periode_revisi, $realisasi)
	{
		$this->db->select("a.*", false);
		if ($periode_revisi == 'ALL' || $periode_revisi == 'MAP') {
			$this->db->from("z_audit_internal_plan a");
		} else {
			$this->db->from("z_audit_internal_plan_log a");
		}
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_audit_internal e","a.kode = e.kode AND e.deleted = 0","LEFT");
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.pelaksana_id",$pelaksana_id);
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$this->db->where("a.pelaksana_bidang_id",$pelaksana_bidang_id);
		}
		if ($tipe_penugasan != 'ALL') {
			$this->db->where("a.tipe_id",$tipe_penugasan);
		}
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun",$tahun);
		}
		if ($program != 'ALL') {
			$this->db->where("a.kode_program",$program);
		}
		if ($kegiatan != 'ALL') {
			$this->db->where("a.kode_kegiatan",$kegiatan);
		}
		if ($output != 'ALL') {
			$this->db->where("a.kode_output",$output);
		}
		if ($suboutput != 'ALL') {
			$this->db->where("a.kode_rincian_output",$suboutput);
		}
		if ($komponen != 'ALL') {
			$this->db->where("a.kode_detail_ro",$komponen);
		}
		if ($subkomponen != 'ALL') {
			$this->db->where("a.kode_sub_detail_ro",$subkomponen);
		}
		if ($periode_revisi == 'ALL' || $periode_revisi == 'MAP') {
			$this->db->where("a.revisi",0);
		} else {
			$this->db->where("a.revisi_ke",$periode_revisi);
		}
		if ($realisasi != 'ALL') {
			if ($realisasi == '1') {
				$this->db->where("e.id !=",null);
			} else {
				$this->db->where("e.id",null);
			}
		}
		$this->db->where("a.deleted",0);
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->group_by("a.kode");
		$bahan = $this->db->get()->result();
		if ($bahan) {
			$anggaran_nominal = array_sum(array_column($bahan, 'anggaran_nominal'));
		} else {
			$anggaran_nominal = 0;
		}

		return $anggaran_nominal;
	}

	public function get_pagu_program_kerja_perencanaan($kode_sts_history, $tahun, $program, $kegiatan, $output, $suboutput, $komponen, $subkomponen)
	{
		$this->db->select("SUM(total) as pagu", false);
		$this->db->from("z_anggaran");
		$this->db->where("kode_sts_history",$kode_sts_history);
		$this->db->where("tahun",$tahun);
		if ($program != 'ALL') {
			$this->db->where("kode_program",$program);
		}
		if ($kegiatan != 'ALL') {
			$this->db->where("kode_kegiatan",$kegiatan);
		}
		if ($output != 'ALL') {
			$this->db->where("kode_output",$output);
		}
		if ($suboutput != 'ALL') {
			$this->db->where("kode_suboutput",$suboutput);
		}
		if ($komponen != 'ALL') {
			$this->db->where("kode_komponen",$komponen);
		}
		if ($subkomponen != 'ALL') {
			$this->db->where("kode_subkomponen",$subkomponen);
		}
		$data = $this->db->get()->row();
		if ($data) {
			$pagu_nominal = $data->pagu;
		} else {
			$pagu_nominal = 0;
		}

		return $pagu_nominal;
	}

	public function get_list_program_kerja_realisasi($kode_perencanaan)
	{
		$this->db->select("a.*, b.status as st_status, b.nomor as st_nomor, c.nama as sub_tipe_pengawasan, d.nama as tipe_pengawasan, e.nama as satuan_kerja, f.nama as tim_kerja", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.pelaksana_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang f","a.pelaksana_bidang_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $kode_perencanaan);
		$this->db->order_by("a.start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_subkomponen($tanggal_awal, $tanggal_akhir, $subkomponen)
	{
		if ($subkomponen != 'ALL') {
			if ($subkomponen == 'Peningkatan Kualitas SDM') {
				$where_subkomponen = "AND TRIM(a.detail_ro) LIKE '$subkomponen%'";
			} else if ($subkomponen == 'IACM') {
				$where_subkomponen = "AND TRIM(a.sub_detail_ro) LIKE '%$subkomponen%'";
			} else {
				$where_subkomponen = "AND TRIM(a.sub_detail_ro) LIKE '$subkomponen%'";
			}
		}

		$this->db->select("a.*, d.nama as satuan_kerja, e.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang e","a.pelaksana_bidang_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_subkomponen OR a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_subkomponen OR '$tanggal_awal' BETWEEN a.start_date AND a.end_date AND a.deleted = 0 AND a.revisi = 0 $where_subkomponen");
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}

		$where_detail_ro = "";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("a.*, d.nama as satuan_kerja, e.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang e","a.pelaksana_bidang_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_sdm($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Peningkatan Kualitas SDM Itjen')";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("a.*, d.nama as satuan_kerja, e.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang e","a.pelaksana_bidang_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_takel($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $sub_detail_ro)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Penatakelolaan Pengawasan')";
		$where_sub_detail_ro = "AND a.sub_detail_ro LIKE '%$sub_detail_ro%'";

		$this->db->select("a.*, d.nama as satuan_kerja, e.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang e","a.pelaksana_bidang_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi_rencana($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}

		$where_detail_ro = "";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";
		
		$this->db->select("a.*, c.nama as satuan_kerja, d.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas e","b.id = e.internal_id AND e.status = 2");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		}
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi_rencana2($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}

		$where_detail_ro = "";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";
		
		$this->db->select("a.*, c.nama as satuan_kerja, d.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal_plan_realisasi b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		}
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_sdm_rencana($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Peningkatan Kualitas SDM Itjen')";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";
		
		$this->db->select("a.*, c.nama as satuan_kerja, d.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas e","b.id = e.internal_id AND e.status = 2");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		}
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_sdm_rencana2($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Peningkatan Kualitas SDM Itjen')";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";
		
		$this->db->select("a.*, c.nama as satuan_kerja, d.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal_plan_realisasi b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		}
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_takel_rencana($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $sub_detail_ro)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Penatakelolaan Pengawasan')";
		$where_sub_detail_ro = "AND a.sub_detail_ro LIKE '%$sub_detail_ro%'";

		$this->db->select("a.*, c.nama as satuan_kerja, d.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas e","b.id = e.internal_id AND e.status = 2");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		}
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_takel_rencana2($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $sub_detail_ro)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Penatakelolaan Pengawasan')";
		$where_sub_detail_ro = "AND a.sub_detail_ro LIKE '%$sub_detail_ro%'";

		$this->db->select("a.*, c.nama as satuan_kerja, d.nama as tim_kerja", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal_plan_realisasi b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id");
		}
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi_rencana_st($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");

			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi_rencana_st_detail($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		$this->db->where("a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi_rencana_nonst($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("a.start_date as start_date_plan, a.end_date as end_date_plan, b.*", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal_plan_realisasi b","a.kode = b.kode AND b.deleted = 0");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");

			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi_rencana_nonst_detail($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("a.start_date as start_date_plan, a.end_date as end_date_plan, b.*", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal_plan_realisasi b","a.kode = b.kode AND b.deleted = 0");
		$this->db->where("a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi_rencana_nonst_lampiran($realisasi_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_realisasi_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("realisasi_id", $realisasi_id);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_sdm_rencana_st($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Peningkatan Kualitas SDM Itjen')";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");

			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_sdm_rencana_st_detail($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Peningkatan Kualitas SDM Itjen')";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		$this->db->where("a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_sdm_rencana_nonst($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Peningkatan Kualitas SDM Itjen')";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("a.start_date as start_date_plan, a.end_date as end_date_plan, b.*", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal_plan_realisasi b","a.kode = b.kode AND b.deleted = 0");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");

			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_sdm_rencana_nonst_detail($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Peningkatan Kualitas SDM Itjen')";
		$where_sub_detail_ro = "AND a.sub_detail_ro != 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("a.start_date as start_date_plan, a.end_date as end_date_plan, b.*", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal_plan_realisasi b","a.kode = b.kode AND b.deleted = 0");
		$this->db->where("a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_takel_rencana_st($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt, $sub_detail_ro)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Penatakelolaan Pengawasan')";
		$where_sub_detail_ro = "AND a.sub_detail_ro LIKE '%$sub_detail_ro%'";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");

			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_takel_rencana_st_detail($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt, $sub_detail_ro)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Penatakelolaan Pengawasan')";
		$where_sub_detail_ro = "AND a.sub_detail_ro LIKE '%$sub_detail_ro%'";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		$this->db->where("a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_takel_rencana_nonst($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt, $sub_detail_ro)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Penatakelolaan Pengawasan')";
		$where_sub_detail_ro = "AND a.sub_detail_ro LIKE '%$sub_detail_ro%'";

		$this->db->select("a.start_date as start_date_plan, a.end_date as end_date_plan, b.*", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal_plan_realisasi b","a.kode = b.kode AND b.deleted = 0");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");

			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_takel_rencana_nonst_detail($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt, $sub_detail_ro)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Penatakelolaan Pengawasan')";
		$where_sub_detail_ro = "AND a.sub_detail_ro LIKE '%$sub_detail_ro%'";

		$this->db->select("a.start_date as start_date_plan, a.end_date as end_date_plan, b.*", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal_plan_realisasi b","a.kode = b.kode AND b.deleted = 0");
		$this->db->where("a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi_rencana_st_non($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "";
		$where_sub_detail_ro = "AND a.sub_detail_ro = 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");

			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_sdm_rencana_st_non($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Peningkatan Kualitas SDM Itjen')";
		$where_sub_detail_ro = "AND a.sub_detail_ro = 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");

			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_takel_rencana_st_non($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt, $sub_detail_ro)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$where_detail_ro = "AND a.detail_ro IN ('Penatakelolaan Pengawasan')";
		$where_sub_detail_ro = "AND a.sub_detail_ro LIKE '%$sub_detail_ro%' AND a.sub_detail_ro = 'Penyelenggaraan Aktivitas Terkait'";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		} else {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");

			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi_rencana_st_laporan($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		$tanggal_awal  = date('Y', strtotime($tanggal_awal)).'-01-01';
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$today = date('Y-m-d');
		// $where_lampiran  = "AND h.id IS NULL AND b.end_date < '$today'";
		$where_lampiran  = "AND h.id IS NULL";
		$where_detail_ro = "";
		$where_sub_detail_ro = "";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		$this->db->join("z_audit_internal_lampiran h","b.id = h.internal_id AND h.kategori = 'LAPORAN PENUGASAN' AND h.deleted = 0","LEFT");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
		} else {
			$this->db->where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_sdm_rencana_st_laporan($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt)
	{
		$tanggal_awal  = date('Y', strtotime($tanggal_awal)).'-01-01';
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$today = date('Y-m-d');
		// $where_lampiran  = "AND h.id IS NULL AND b.end_date < '$today'";
		$where_lampiran  = "AND h.id IS NULL";
		$where_detail_ro = "AND a.detail_ro IN ('Peningkatan Kualitas SDM Itjen')";
		$where_sub_detail_ro = "";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		$this->db->join("z_audit_internal_lampiran h","b.id = h.internal_id AND h.kategori = 'LAPORAN PENUGASAN' AND h.deleted = 0","LEFT");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
		} else {
			$this->db->where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_takel_rencana_st_laporan($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt, $sub_detail_ro)
	{
		$tanggal_awal  = date('Y', strtotime($tanggal_awal)).'-01-01';
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}
		if ($kode_pkpt != 'ALL') {
			$where_kode_pkpt = "AND a.kode = '$kode_pkpt'";
		}

		$today = date('Y-m-d');
		// $where_lampiran  = "AND h.id IS NULL AND b.end_date < '$today'";
		$where_lampiran  = "AND h.id IS NULL";
		$where_detail_ro = "AND a.detail_ro IN ('Penatakelolaan Pengawasan')";
		$where_sub_detail_ro = "AND a.sub_detail_ro LIKE '%$sub_detail_ro%'";

		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		$this->db->join("z_audit_internal_lampiran h","b.id = h.internal_id AND h.kategori = 'LAPORAN PENUGASAN' AND h.deleted = 0","LEFT");
		if ($kategori == 'IN') {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) >= MONTH('$tanggal_awal') AND MONTH(b.end_date) <= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN a.start_date AND a.end_date AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) >= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) >= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) <= MONTH(a.start_date) AND MONTH(b.end_date) <= MONTH(a.end_date) AND MONTH(b.start_date) <= MONTH('$tanggal_awal') AND MONTH(b.end_date) >= MONTH('$tanggal_akhir') AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
		} else if ($kategori == 'OUT') {
			$this->db->where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) > MONTH(a.end_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_awal' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("'$tanggal_akhir' BETWEEN b.start_date AND b.end_date AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
			$this->db->or_where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND MONTH(b.start_date) < MONTH(a.start_date) AND MONTH(b.end_date) < MONTH(a.start_date) AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
		} else {
			$this->db->where("b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND a.revisi = 0 $where_detail_ro $where_sub_detail_ro $where_pelaksana_id $where_pelaksana_bidang_id $where_kode_pkpt $where_lampiran");
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_realisasi_subkomponen($tanggal_awal, $tanggal_akhir, $subkomponen)
	{
		if ($subkomponen != 'ALL') {
			if ($subkomponen == 'Peningkatan Kualitas SDM') {
				$where_subkomponen = "AND TRIM(b.detail_ro) LIKE '$subkomponen%'";
			} else {
				$where_subkomponen = "AND TRIM(b.sub_detail_ro) LIKE '$subkomponen%'";
			}
		}
		$this->db->select("a.*, b.rincian_tahapan, b.start_date as start_date_plan, b.end_date as end_date_plan, c.nama as sub_tipe_penugasan, d.nama as tipe_penugasan, e.nama as satuan_kerja, f.nama as tim_kerja", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_plan b","a.kode = b.kode AND b.deleted = 0 AND b.revisi = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.pelaksana_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang f","a.pelaksana_bidang_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 $where_subkomponen OR a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 $where_subkomponen OR '$tanggal_awal' BETWEEN a.start_date AND a.end_date AND a.deleted = 0 $where_subkomponen");
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_target_laporan($tanggal_awal, $tanggal_akhir, $kategori, $pelaksana_id, $pelaksana_bidang_id)
	{
		if ($pelaksana_id != 'ALL') {
			$where_pelaksana_id = "AND a.pelaksana_id = '$pelaksana_id'";
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$where_pelaksana_bidang_id = "AND a.pelaksana_bidang_id = '$pelaksana_bidang_id'";
		}

		$this->db->select("a.*, b.rincian_tahapan, b.start_date as start_date_plan, b.end_date as end_date_plan, c.nama as sub_tipe_penugasan, d.nama as tipe_penugasan, e.nama as satuan_kerja, f.nama as tim_kerja", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_plan b","a.kode = b.kode AND b.deleted = 0 AND b.revisi = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.pelaksana_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang f","a.pelaksana_bidang_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_lampiran g","a.id = g.internal_id AND g.kategori = 'LAPORAN PENUGASAN'","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("g.id", null);
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.pelaksana_id", $pelaksana_id);
		}
		if ($pelaksana_bidang_id != 'ALL') {
			$this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND g.id IS NULL $where_pelaksana_id $where_pelaksana_bidang_id OR a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.deleted = 0 AND g.id IS NULL $where_pelaksana_id $where_pelaksana_bidang_id OR '$tanggal_awal' BETWEEN a.start_date AND a.end_date AND a.deleted = 0 AND g.id IS NULL $where_pelaksana_id $where_pelaksana_bidang_id");
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_program_kerja_pk($bulan, $tahun, $kategori, $eselon, $satker)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_pantau_detail a");
		if ($bulan != 'ALL') {
			$this->db->where("a.bulan", $bulan);
		}
		if ($tahun != 'ALL') {
			$this->db->where("a.tahun", $tahun);
		}
		if ($eselon != 'ALL') {
			$this->db->where("a.nama_eselon_1", $eselon);
		}
		if ($satker != 'ALL') {
			if ($satker == '') {
				$this->db->where("a.nama_eselon_2_upt", null);
			} else {
				$this->db->where("a.nama_eselon_2_upt", $satker);
			}
		}
		$this->db->order_by("a.bulan");
		$this->db->order_by("a.tahun");
		$this->db->order_by("a.nama_eselon_2_upt");
		$this->db->order_by("a.sasaran");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_program_kerja_perencanaan($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_pengajuan_program_kerja_perencanaan($kode_pengajuan)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("kode_pengajuan", $kode_pengajuan);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_pengajuan_program_kerja_duplicate($tahun, $pelaksana_id, $status)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("deleted", 0);
		$this->db->where("tahun", $tahun);
		$this->db->where("pelaksana_id", $pelaksana_id);
		$this->db->where("status", $status);
		$this->db->where("revisi", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_peserta_program_kerja_perencanaan($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $id);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_uraian_anggaran($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_anggaran_status($tahun)
	{
		$this->db->select("*", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("tahun", $tahun);
		$this->db->order_by("id_api", "DESC");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_anggaran_rpd_satker($tahun, $kode_sts_history, $satker_id)
	{
		// Step 1: Ambil data anggaran utama
		$this->db->select("
			a.tahun,
			a.kode_sts_history,
			a.kode_program,
			a.kode_kegiatan,
			a.kode_output,
			a.kode_suboutput,
			a.kode_komponen,
			a.kode_subkomponen,
			a.pok_nilai_1,
			a.pok_nilai_2,
			a.pok_nilai_3,
			a.pok_nilai_4,
			a.pok_nilai_5,
			a.pok_nilai_6,
			a.pok_nilai_7,
			a.pok_nilai_8,
			a.pok_nilai_9,
			a.pok_nilai_10,
			a.pok_nilai_11,
			a.pok_nilai_12,
			a.total
		", false);
		$this->db->from("z_anggaran a");
		$this->db->where("a.tahun", $this->db->escape_str($tahun));
		$this->db->where("a.kode_sts_history", $this->db->escape_str($kode_sts_history));
		
		// Jika satker_id bukan 'ALL', tambahkan filter berdasarkan subquery
		if ($satker_id != 'ALL') {
			$this->db->where("EXISTS (
				SELECT 1 FROM z_audit_internal_plan c 
				WHERE a.tahun = c.tahun 
				AND a.kode_program = c.kode_program 
				AND a.kode_kegiatan = c.kode_kegiatan 
				AND a.kode_output = c.kode_output 
				AND a.kode_suboutput = c.kode_rincian_output 
				AND a.kode_komponen = c.kode_detail_ro 
				AND a.kode_subkomponen = c.kode_sub_detail_ro 
				AND c.deleted = 0 
				AND c.revisi = 0
				AND c.pelaksana_id = '".$this->db->escape_str($satker_id)."'
			)");
		}
		
		// Kompilasi query utama
		$query = $this->db->get_compiled_select();
		
		// Step 2: Buat query untuk menghitung total
		$this->db->reset_query();
		$result = $this->db->query("
			SELECT 
				SUM(pok_nilai_1) as pok_nilai_1,
				SUM(pok_nilai_2) as pok_nilai_2,
				SUM(pok_nilai_3) as pok_nilai_3,
				SUM(pok_nilai_4) as pok_nilai_4,
				SUM(pok_nilai_5) as pok_nilai_5,
				SUM(pok_nilai_6) as pok_nilai_6,
				SUM(pok_nilai_7) as pok_nilai_7,
				SUM(pok_nilai_8) as pok_nilai_8,
				SUM(pok_nilai_9) as pok_nilai_9,
				SUM(pok_nilai_10) as pok_nilai_10,
				SUM(pok_nilai_11) as pok_nilai_11,
				SUM(pok_nilai_12) as pok_nilai_12,
				SUM(total) as total 
			FROM ($query) as datas
		")->row();
		
		return $result;
	}

	public function get_anggaran_summary_pagu($tahun, $kode_sts_history, $satker_id)
	{
		$this->db->select("SUM(a.total) as nilai_anggaran, SUM(a.nilai_blokir) as nilai_blokir", false);
		$this->db->from("z_anggaran a");
		$this->db->join("z_anggaran_mapping_satker b","a.kode_program = b.kode_program AND a.kode_kegiatan = b.kode_kegiatan AND a.kode_output = b.kode_output AND a.kode_suboutput = b.kode_suboutput","LEFT");
		$this->db->where("a.tahun", $tahun);
		$this->db->where("b.tahun", $tahun);
		if ($satker_id != 'ALL') {
			$this->db->where("b.pelaksana_id", $satker_id);
		}
		$this->db->where("a.kode_sts_history", $kode_sts_history);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_anggaran_summary_realisasi($tahun, $satker_id)
	{
		$this->db->select("SUM(a.nilai_rupiah) as nilai_anggaran", false);
		$this->db->from("z_anggaran_realisasi_sakti a");
		$this->db->join("z_anggaran_mapping_satker b","a.kode_program = b.kode_program AND a.kode_kegiatan = b.kode_kegiatan AND a.kode_output = b.kode_output AND a.kode_suboutput = b.kode_suboutput","LEFT");
		$this->db->where("a.tahun", $tahun);
		$this->db->where("b.tahun", $tahun);
		if ($satker_id != 'ALL') {
			$this->db->where("b.pelaksana_id", $satker_id);
		}
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_anggaran_summary_realisasi_periode($tanggal_awal, $tanggal_akhir, $status_tanggal, $satker_id)
	{
		$this->db->select("SUM(a.nilai_rupiah) as nilai_anggaran", false);
		$this->db->from("z_anggaran_realisasi_sakti a");
		$this->db->join("z_anggaran_mapping_satker b","a.kode_program = b.kode_program AND a.kode_kegiatan = b.kode_kegiatan AND a.kode_output = b.kode_output AND a.kode_suboutput = b.kode_suboutput","LEFT");
		$this->db->where("a.$status_tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("b.tahun", date('Y', strtotime($tanggal_akhir)));
		if ($satker_id != 'ALL') {
			$this->db->where("b.pelaksana_id", $satker_id);
		}
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_anggaran_summary_belanja($tahun, $kategori, $kode_sts_history)
	{
		$this->db->select("SUM(total) as nilai_anggaran", false);
		$this->db->from("z_anggaran");
		$this->db->where("tahun", $tahun);
		$this->db->where("kode_sts_history", $kode_sts_history);
		$this->db->where("kode_akun LIKE '$kategori%'");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_monev_rekomendasi_tl($bulan, $tahun)
	{
		$this->db->select("*", false);
		$this->db->from("z_renval_monev_rekomendasi");
		$this->db->where("deleted", 0);
		$this->db->where("bulan", $bulan);
		$this->db->where("tahun", $tahun);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_satuan_kerja($satker_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->where("id", $satker_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_aktivitas_pengawasan($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id)
	{
		$this->db->select("b.*, a.rincian_tahapan, a.start_date as start_date_plan, a.end_date as end_date_plan, c.nama as satuan_kerja, d.nama as tim_kerja, e.nama as tipe_penugasan, f.nama as sub_tipe_penugasan, g.nomor as nomor_st", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_audit_internal b","a.kode = b.kode AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","b.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe e","b.tipe_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub f","b.sub_tipe_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","b.id = g.internal_id AND g.status = 2");
		$this->db->where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($pelaksana_id != 'ALL') {
			$this->db->where("b.pelaksana_id", $pelaksana_id);
		}
		if ($tipe_id != 'ALL') {
			if ($tipe_id == 6) {
				$this->db->where("b.tipe_id IN('5','6')");
				if ($pelaksana_id == 1) {
					$this->db->where("b.sub_tipe_id NOT IN('100','71')");
				} else {
					$this->db->where("b.sub_tipe_id NOT IN('100')");
				}
			} else {
				$this->db->where("b.tipe_id", $tipe_id);
			}
		}
		$this->db->order_by("b.start_date","ASC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_parameter_capaian_kinerja($tahun, $eselon_id, $persentase_target)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_capaian_kinerja_persen");
		$this->db->where("deleted", 0);
		$this->db->where("eselon_id", $eselon_id);
		$this->db->where("tahun", $tahun);
		$this->db->where("persentase_target", $persentase_target);
		$result = $this->db->get()->row();
		return $result;
	}
}
