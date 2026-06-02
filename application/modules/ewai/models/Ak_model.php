<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ak_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_ak';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_penugasan_list($auditor_id, $tanggal_awal, $tanggal_akhir, $tipe_id, $sub_tipe_id)
	{
		$this->db->select("a.*, b.tanggal as tanggal_terbit, b.nomor as nomor_st, c.posisi_id, d.posisi_name, e.nama as auditor_nama, e.gelar_depan, e.gelar_belakang, e.pangkat, e.golongan, e.nip, e.tempat_lahir, e.tgl_lahir, f.id as jabatan_id, f.nama as jabatan_nama, g.nama as tipe_nama, h.nama as sub_tipe_nama", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id AND b.status = 2");
		$this->db->join("z_audit_internal_auditor c","a.id = c.internal_id AND c.deleted = 0 AND c.auditor_id = '$auditor_id'");
		$this->db->join("z_parameter_pengawasan_posisi d","c.posisi_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","c.auditor_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_jabatan f","e.jabatan_auditor_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe g","a.tipe_id = g.id AND g.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub h","a.sub_tipe_id = h.id AND h.deleted = 0","LEFT");
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($tipe_id != 'ALL')
		{
			$this->db->where("a.tipe_id", $tipe_id);
		}
		if ($sub_tipe_id != 'ALL')
		{
			$this->db->where("a.sub_tipe_id", $sub_tipe_id);
		}
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
    $this->db->order_by("a.start_date");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan_detail($internal_id, $auditor_id)
	{
		$this->db->select("a.*, b.tanggal as tanggal_terbit, b.nomor as nomor_st, c.posisi_id, d.posisi_name, e.nama as auditor_nama, e.gelar_depan, e.gelar_belakang, e.pangkat, e.golongan, e.nip, e.tempat_lahir, e.tgl_lahir, f.id as jabatan_id, f.nama as jabatan_nama, g.nama as tipe_nama, h.nama as sub_tipe_nama", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id AND b.status = 2");
		$this->db->join("z_audit_internal_auditor c","a.id = c.internal_id AND c.deleted = 0 AND c.auditor_id = '$auditor_id'");
		$this->db->join("z_parameter_pengawasan_posisi d","c.posisi_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","c.auditor_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_jabatan f","e.jabatan_auditor_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe g","a.tipe_id = g.id AND g.deleted = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub h","a.sub_tipe_id = h.id AND h.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_butir_penugasan($jabatan_id, $posisi_id, $unsur_sub_butir_id)
	{
		$this->db->select("a.*, b.nama as unsur_nama, c.keterangan as unsur_sub_nama, d.nama as satuan_output", false);
		$this->db->from("z_parameter_ak_unsur_sub_butir a");
		$this->db->join("z_parameter_ak_unsur b","a.unsur_id = b.id AND b.deleted = 0");
		$this->db->join("z_parameter_ak_unsur_sub c","a.unsur_sub_id = c.id AND c.deleted = 0");
		$this->db->join("z_parameter_ak_satuan_output d","a.satuan_output_id = d.id AND d.deleted = 0");
		$this->db->join("z_parameter_ak_unsur_sub_butir_mapping e","a.id = e.unsur_sub_butir_id AND e.deleted = 0");
		$this->db->join("z_parameter_pegawai_jabatan f","e.jabatan_id = f.id AND f.deleted = 0");
		if ($unsur_sub_butir_id != 'ALL')
		{
			$this->db->where("a.id", $unsur_sub_butir_id);
		}
		else
		{
			$this->db->where("e.jabatan_id = '$jabatan_id' OR f.posisi_id = '$posisi_id'");
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.urutan");
		$this->db->order_by("c.urutan");
		$this->db->order_by("a.urutan");
		$this->db->order_by("a.id");
    $this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}
}
