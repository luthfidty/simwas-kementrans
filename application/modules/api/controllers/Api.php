<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Api extends Front_Controller {

	var $module_path = '/api';
	var $controller_path = '/api';

	public function __construct() 
	{
		parent::__construct();
	}

	public function surat_tugas() 
	{
		$id = base64_decode($this->uri->segment(4));
		
		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("COUNT(*) as jumlah_auditor", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$this->db->where("deleted", 0);
		$user_auditor = $this->db->get()->row();
		Template::set('user_auditor', $user_auditor);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.internal_schedule_room_id", 0);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->distinct();
		$this->db->select("a.auditor_id, b.gelar_depan as auditor_gelar_depan, b.gelar_belakang as auditor_gelar_belakang, b.nama as auditor_name, c.posisi_name, a.start_date as assign_auditor_start_date, a.end_date as assign_auditor_end_date, b.golongan_biaya as auditor_golongan_biaya, a.id as assign_auditor_id, a.jumlah_hari as assign_auditor_day");
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("a.internal_id",$id);
		$this->db->order_by("c.posisi_sort");
		$this->db->order_by("b.nama");
		$result_ro =  $this->db->get()->result();
		Template::set('result_ro', $result_ro);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_schedule_room a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_schedule_room_id");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$room = $this->db->get()->result();
		Template::set('room', $room);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$room_schedule = $this->db->get()->result();
		Template::set('room_schedule', $room_schedule);

		$list_auditor_ttd[''] = '== Pilih Satu ==';
		$query_auditor_ttd = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND ttd_st = '1' ORDER BY nama")->result();
		foreach ($query_auditor_ttd as $row) { $list_auditor_ttd[$row->id.'|'.$row->jabatan] = $row->gelar_depan.' '.$row->nama.' '.$row->gelar_belakang.' ('.$row->jabatan.')'; }
		Template::set('list_auditor_ttd', $list_auditor_ttd);

		Template::set('internal_id', $id);
		Template::set('toolbar_title','Surat Tugas');
		if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') 
		{
			Template::set_view('api/api/surat_tugas');
			Template::render('front');
		}
		else
		{
			Template::redirect(base_url().'uploads/lampiran/'.$surat_tugas->file_pendukung);
		}
	}

	public function surat_tugas_absensi() 
	{
		$id = base64_decode($this->uri->segment(4));
		
		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("COUNT(*) as jumlah_auditor", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$this->db->where("deleted", 0);
		$user_auditor = $this->db->get()->row();
		Template::set('user_auditor', $user_auditor);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$list_auditor_ttd[''] = '== Pilih Satu ==';
		$query_auditor_ttd = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND ttd_st = '1' ORDER BY nama")->result();
		foreach ($query_auditor_ttd as $row) { $list_auditor_ttd[$row->id.'|'.$row->jabatan] = $row->gelar_depan.' '.$row->nama.' '.$row->gelar_belakang.' ('.$row->jabatan.')'; }
		Template::set('list_auditor_ttd', $list_auditor_ttd);

		Template::set('internal_id', $id);
		Template::set('toolbar_title','Surat Tugas');
		Template::set_view('api/api/surat_tugas_absensi');
		Template::render('front');
	}

	public function surat_tugas_absensi_modal() 
	{
		$internal_id 		 = base64_decode($this->uri->segment(4));
		$internal_auditor_id = base64_decode($this->uri->segment(5));
		
		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.id", $internal_auditor_id);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		Template::set('internal_id', $internal_id);
		Template::set('internal_auditor_id', $internal_auditor_id);
		Template::set('toolbar_title','e-Signature Absensi SIMWAS');
		Template::set_view('api/api/surat_tugas_absensi_modal');
		Template::render('front');
	}
}