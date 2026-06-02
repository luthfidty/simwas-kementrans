<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_audit_internal';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

    public function get_penugasan_pegawai($pegawai_id)
	{
		$this->db->select("a.*, c.nama as pelaksana, d.nomor as nomor_st, e.nama as sub_tipe_pelaksanaan, g.status as status_st");
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas d","a.id = d.internal_id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub e", "a.sub_tipe_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditor f", "b.auditor_id = f.id", "LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","a.id = g.internal_id","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("b.auditor_id", $pegawai_id);
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_dashboard($pegawai_id, $kategori, $tanggal_awal, $tanggal_akhir)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		if ($pegawai_id != '')
		{
			$this->db->where("id",$pegawai_id);
		}
		else
		{
			$this->db->where("users_id",$this->auth->user_id());
		}
		$users = $this->db->get()->row();

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as satuan_kerja, d.indikator_pk, d.risiko_kejadian, d.rincian_output, d.indikator_ro, d.detail_ro, d.sub_detail_ro, d.rincian_tahapan, d.tujuan, d.anggaran_nominal, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, i.status as st_status, i.nomor as st_nomor, i.tanggal as tanggal_surat_tugas, x.nama as sub_tipe_pengawasan, y.nama as tim_kerja", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang y","a.pelaksana_bidang_id = y.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		if ($kategori == 1) {
			$this->db->where("'$tanggal_awal' BETWEEN a.start_date AND a.end_date");
			$this->db->where("g.auditor_id", $pegawai_id);
		} else if ($kategori == 2) {
			$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
			$this->db->where("g.auditor_id", $pegawai_id);
		} else if ($kategori == 3) {
			$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND g.auditor_id = '$pegawai_id' AND a.deleted = 0 AND g.deleted = 0 OR a.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND g.auditor_id = '$pegawai_id' AND a.deleted = 0 AND g.deleted = 0 OR '$tanggal_awal' BETWEEN a.start_date AND a.end_date AND g.auditor_id = '$pegawai_id' AND a.deleted = 0 AND g.deleted = 0");
			$this->db->where("g.auditor_id", $pegawai_id);
		} else if ($kategori == 4) {
			// Persetujuan ST
			$this->db->where("i.status",1);
			if ($this->auth->role_id() == 6 || $this->auth->role_id() == 9 || $this->auth->user_id() == 192 || $this->auth->user_id() == 193)
			{
				$this->db->where("i.auditor_id_ttd", $users->id);
			}
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

    public function get_lampiran_penugasan_jumlah($internal_id, $kategori)
    {
        $this->db->select("COUNT(*) as jumlah");
        $this->db->from("z_audit_internal_lampiran");
        $this->db->where("internal_id", $internal_id);
        if ($kategori != 'ALL') {
            $this->db->where("kategori", $kategori);
        }
        $this->db->where("deleted", 0);
        $this->db->group_by("internal_id");
        $result = $this->db->get()->row();
		return $result;
    }
}