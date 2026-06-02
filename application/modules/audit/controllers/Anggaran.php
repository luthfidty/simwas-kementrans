<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Anggaran extends Cms_Controller {

	var $module_path = '/audit';
	var $controller_path = '/anggaran';

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('audit_internal_model', null, true);
		$this->load->model('audit_internal_auditor_model', null, true);
		$this->load->model('audit_internal_auditor_detail_model', null, true);
		$this->load->model('audit_internal_surat_tugas_model', null, true);
		$this->load->model('audit_internal_pka_model', null, true);
		$this->load->model('audit_internal_tao_model', null, true);
		$this->load->model('audit_internal_kka_model', null, true);
		$this->load->model('audit_internal_kksar_model', null, true);
		$this->load->model('audit_internal_kksar_temuan_model', null, true);
		$this->load->model('audit_internal_kksar_rekomendasi_model', null, true);
		$this->load->model('audit_internal_kksar_satker_model', null, true);
		$this->load->model('audit_internal_kksar_tanggapan_model', null, true);
		$this->load->model('audit_internal_instruksi_model', null, true);
		$this->load->model('audit_internal_lhp_model', null, true);
		$this->load->model('audit_internal_lampiran_model', null, true);
		$this->load->model('audit_internal_kksar_rtl_model', null, true);
		$this->load->model('audit_internal_obrik_model', null, true);
		$this->load->model('audit_internal_obrik_detail_model', null, true);
		$this->load->model('audit_internal_obrik_detail_lain_model', null, true);

		$this->load->model('audit_internal_plan_model', null, true);
		$this->load->model('audit_internal_plan_auditor_model', null, true);
		$this->load->model('audit_internal_plan_auditor_detail_model', null, true);

		$this->load->model('audit_internal_schedule_room_model', null, true);
		$this->load->model('audit_internal_schedule_detail_model', null, true);

		$this->load->model('audit_internal_spd_model', null, true);
		$this->load->model('audit_internal_spd_detail_model', null, true);
	}
	
	public function verifikasi_sbm() 
	{
		$this->auth->restrict('Audit.Anggaran.Verifikasi_sbm');
		if ($this->input->post('cari')) 
		{
			$tipe          = $this->input->post('tipe');
			$tipe_sub      = $this->input->post('tipe_sub');
			$pelaksana     = $this->input->post('pelaksana');
			$status        = $this->input->post('status');
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$tipe          = 'ALL';
			$tipe_sub      = 'ALL';
			$pelaksana     = 'ALL';
			$status        = 'ALL';
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, y.nomor as nomor_st, g.status as status_pengajuan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas y","a.id = y.internal_id AND y.status = 2");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_spd g","a.id = g.internal_id AND g.deleted = 0","LEFT");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($tipe != 'ALL') 
		{
			$this->db->where("b.id",$tipe);
		}
		if ($tipe_sub != 'ALL') 
		{
			$this->db->where("x.id",$tipe_sub);
		}
		if ($pelaksana != 'ALL') 
		{
			$this->db->where("a.pelaksana_id",$pelaksana);
		}
		if ($status != 'ALL') 
		{
			$this->db->where("g.status",$status);
		}
		$this->db->order_by("a.pelaksana_id","ASC");
		$this->db->order_by("start_date","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		Template::set('tipe', $tipe);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('pelaksana', $pelaksana);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Pelaksanaan Penugasan');
		Template::render('wide_simwas');
	}

	public function verifikasi_sbm_detail() 
	{
		$this->auth->restrict('Audit.Anggaran.Verifikasi_sbm');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*, c.nama as sub_tipe_pengawasan, d.nama as tipe_pengawasan, d.id as tipe_pengawasan_id, e.nama as pelaksana, f.kode_tujuan as lokasi, g.nama as provinsi", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.pelaksana_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_tujuan f","a.tujuan_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi g","f.provinsi_id = g.id","LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.nama as proposed", false);
		$this->db->from("z_audit_internal_spd a");
		$this->db->join("z_manajemen_auditor b","a.propose_by = b.users_id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$header_spd = $this->db->get()->row();
		Template::set('header_spd', $header_spd);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_spd_detail a");
		$this->db->join("z_audit_internal_auditor b","a.internal_id = b.internal_id AND a.internal_auditor_id = b.id");
		$this->db->join("z_manajemen_auditor c","b.auditor_id = c.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$detail_spd = $this->db->get()->result();
		Template::set('detail_spd', $detail_spd);

		$this->db->select("a.*, b.foto", false);
		$this->db->from("z_audit_internal_spd_pegawai a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("SUM(a.total) as total", false);
		$this->db->from("z_audit_internal_spd_detail a");
		$this->db->join("z_audit_internal_spd_pegawai b","a.internal_spd_pegawai_id = b.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->group_by("a.internal_id");
		$result_anggaran = $this->db->get()->row();
		Template::set('result_anggaran', $result_anggaran);

		Template::set('id', $id);
		Template::set('toolbar_title','Verifikasi SBM Pelaksana Penugasan');
		Template::render('wide_simwas');
	}

	public function close_verifikasi()
	{	
		$this->output->enable_profiler(false);
		$id         = $this->uri->segment(4);
		$update		= array(
			"verifikasi"    => 1,
			"verifikasi_by" => $this->auth->user_id(),
			"verifikasi_on" => date('Y-m-d H:i:s', time())
		);	
		$this->db->where('id', $id);
		$hasil = $this->db->update('z_audit_internal_spd_pegawai', $update);
		if ($hasil) 
		{
			$result['status'] = 'OK';
		}
		else
		{
			$result['status'] = 'error';
		}
		die(json_encode($result));		
	}

	public function open_verifikasi()
	{	
		$this->output->enable_profiler(false);
		$id         = $this->uri->segment(4);
		$update		= array(
			"verifikasi"    => 0,
			"verifikasi_by" => $this->auth->user_id(),
			"verifikasi_on" => date('Y-m-d H:i:s', time())
		);	
		$this->db->where('id', $id);
		$hasil = $this->db->update('z_audit_internal_spd_pegawai', $update);
		if ($hasil) 
		{
			$result['status'] = 'OK';
		}
		else
		{
			$result['status'] = 'error';
		}
		die(json_encode($result));		
	}

	public function verifikasi_sbm_ubah() 
	{
		$this->auth->restrict('Audit.Anggaran.Verifikasi_sbm');
		$internal_id = base64_decode($this->uri->segment(4));
		$id 		 = base64_decode($this->uri->segment(5));

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*, c.nama as sub_tipe_pengawasan, d.nama as tipe_pengawasan, d.id as tipe_pengawasan_id, e.nama as pelaksana, f.kode_tujuan as lokasi, g.nama as provinsi", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.pelaksana_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_tujuan f","a.tujuan_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi g","f.provinsi_id = g.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.nama as proposed", false);
		$this->db->from("z_audit_internal_spd a");
		$this->db->join("z_manajemen_auditor b","a.propose_by = b.users_id","LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$header_spd = $this->db->get()->row();
		Template::set('header_spd', $header_spd);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_spd_detail a");
		$this->db->join("z_audit_internal_auditor b","a.internal_id = b.internal_id AND a.internal_auditor_id = b.id");
		$this->db->join("z_manajemen_auditor c","b.auditor_id = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$detail_spd = $this->db->get()->result();
		Template::set('detail_spd', $detail_spd);

		$this->db->select("a.*, b.foto", false);
		$this->db->from("z_audit_internal_spd_pegawai a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("SUM(a.total) as total", false);
		$this->db->from("z_audit_internal_spd_detail a");
		$this->db->join("z_audit_internal_spd_pegawai b","a.internal_spd_pegawai_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->group_by("a.internal_id");
		$result_anggaran = $this->db->get()->row();
		Template::set('result_anggaran', $result_anggaran);

		if ($this->input->post('submit')) 
		{
			$id    		 	= $this->input->post('id');
			$internal_id 	= $this->input->post('internal_id');
			$tahun_anggaran = $this->input->post('tahun_anggaran');
			$keterangan  	= $this->input->post('keterangan');
			$kode_spd  	 	= $this->input->post('kode_spd');
			$nomor_spd 		= $this->input->post('nomor_spd');
			$mak 			= $this->input->post('mak');

			$data = array(
				'tahun_anggaran' => $tahun_anggaran, 
				'keterangan' 	 => $keterangan, 
				'kode_spd' 	  	 => $kode_spd, 
				'nomor_spd'  	 => $nomor_spd, 
				'mak'  			 => $mak,
				'modified_by' 	    => $this->auth->user_id(), 
				'modified_username' => $this->auth->user_name(), 
				'modified_on' 	    => date('Y-m-d H:i:s', time()) 
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_spd", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Header SPJ', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_sbm_detail/'.base64_encode($internal_id));
			}	
			else
			{
				Template::set_message('Gagal Merubah Header SPJ', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_sbm_detail/'.base64_encode($internal_id));
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('id', $id);
		Template::set('toolbar_title','Ubah Header SBM Pelaksana Penugasan');
		Template::render();
	}

	public function verifikasi_sbm_cetak_single() 
	{
		$this->auth->restrict('Audit.Anggaran.Verifikasi_sbm');
		$internal_id = base64_decode($this->uri->segment(4));
		$id 		 = base64_decode($this->uri->segment(5));

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*, c.nama as sub_tipe_pengawasan, d.nama as tipe_pengawasan, d.id as tipe_pengawasan_id, e.nama as pelaksana, f.kode_tujuan as lokasi, g.nama as provinsi, h.nama as kota", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.pelaksana_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_tujuan f","a.tujuan_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi g","f.provinsi_id = g.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota h","f.kabkota_id = h.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.nama as proposed", false);
		$this->db->from("z_audit_internal_spd a");
		$this->db->join("z_manajemen_auditor b","a.propose_by = b.users_id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header_spd = $this->db->get()->row();
		Template::set('header_spd', $header_spd);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_spd_detail a");
		$this->db->join("z_audit_internal_auditor b","a.internal_id = b.internal_id AND a.internal_auditor_id = b.id");
		$this->db->join("z_manajemen_auditor c","b.auditor_id = c.id","LEFT");
		$this->db->where("a.internal_spd_pegawai_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$detail_spd = $this->db->get()->result();
		Template::set('detail_spd', $detail_spd);

		$this->db->select("a.*, b.foto", false);
		$this->db->from("z_audit_internal_spd_pegawai a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip","LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$result = $this->db->get()->row();
		Template::set('result', $result);

		$this->db->select("SUM(a.total) as total", false);
		$this->db->from("z_audit_internal_spd_detail a");
		$this->db->join("z_audit_internal_spd_pegawai b","a.internal_spd_pegawai_id = b.id","LEFT");
		$this->db->where("b.id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->group_by("b.id");
		$result_anggaran = $this->db->get()->row();
		Template::set('result_anggaran', $result_anggaran);

		$this->db->select("a.*, b.kategori_id");
		$this->db->from("z_audit_internal_spd_detail a");
		$this->db->join("z_manajemen_sbu b","a.sbu_id = b.id","LEFT");
		$this->db->where("a.internal_spd_pegawai_id",$id);
		$this->db->where("a.deleted",0);
		$this->db->group_by("b.kategori_id");
		$this->db->order_by("b.kategori_id");
		$master_sbm = $this->db->get()->result();
		Template::set('master_sbm', $master_sbm);

		Template::set('internal_id', $internal_id);
		Template::set('id', $id);
		Template::set('toolbar_title','Cetak Surat Perjalanan Dinas');
		Template::render('print_layout');
	}

	public function verifikasi_sbm_bukti() 
	{
		$this->auth->restrict('Audit.Anggaran.Verifikasi_sbm');
		$internal_id 	 = base64_decode($this->uri->segment(4));
		$internal_spd_id = base64_decode($this->uri->segment(5));
		$lampiran_id 	 = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) 
		{
			$internal_id	   = $this->input->post('internal_id');
			$internal_spd_id   = $this->input->post('internal_spd_id');
			$lampiran_id       = $this->input->post('lampiran_id');
			$keterangan        = $this->input->post('keterangan');

			$file					 = false;
			$config['upload_path']   = './uploads/lampiran/';
			$config['allowed_types'] = 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf';
			$config['max_size']      = 0;
			$new_name 				 = time().'_'.$_FILES["lampiran"]['name'];
			$size                    = $_FILES['lampiran']['size'];
			$ext 					 = pathinfo($new_name, PATHINFO_EXTENSION);
			$config['file_name'] 	 = $new_name;		
			$config['file_size'] 	 = $size;		
			$config['file_ext'] 	 = $ext;		
			$this->load->library('upload', $config);

			if ( ! $this->upload->do_upload('lampiran')) {
				$error = array('error' => $this->upload->display_errors());
			} else {
				$data_file = $this->upload->data();
			
				// Validasi MIME type dan isi file
				$file_path = $data_file['full_path'];
				$result_file = check_file_content($file_path);
				if ($result_file['status']) {
					$file = true;
				} else {
					$file = false;
					$error = array('error' => $result_file['error']);
					unlink($file_path); // Hapus file yang tidak valid
				}
			}

			if($file)
			{
				$nama_file = $data_file['file_name'];
				$size_file = $data_file['file_size'];
				$ext_file  = $data_file['file_ext'];
			}
			else
			{
				$nama_file = "0";
				$size_file = "0";
				$ext_file  = "0";
			}

			$data = array(
				'kode' 		  => $internal_spd_id, 
				'internal_id' => $internal_id, 
				'kategori' 	  => 'BUKTI SPD', 
				'keterangan'  => $keterangan, 
			); 

			if ($lampiran_id != '') 
			{
				if ($nama_file != "0") 
				{
					$data['file_pendukung'] = $nama_file;
					$data['file_ukuran']    = $size_file;
					$data['file_tipe']      = strtolower($ext_file);
				}
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $lampiran_id);
				$hasil = $this->db->update("z_audit_internal_lampiran", $data); 
				if($hasil)
				{
					Template::set_message('Berhasil Merubah Bukti SPD', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_sbm_detail/'.base64_encode($internal_id));
				}	
				else
				{
					Template::set_message('Gagal Merubah Bukti SPD', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_sbm_detail/'.base64_encode($internal_id));
				}
			}
			else
			{
				$data['file_pendukung']   = $nama_file;
				$data['file_ukuran']      = $size_file;
				$data['file_tipe']        = strtolower($ext_file);
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_internal_lampiran_model->insert($data);
				if($hasil)
				{
					Template::set_message('Berhasil Menambahkan Bukti SPD', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_sbm_detail/'.base64_encode($internal_id));
				}	
				else
				{
					Template::set_message('Gagal Menambahkan Bukti SPD', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_sbm_detail/'.base64_encode($internal_id));
				}
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_spd_id', $internal_spd_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title','Upload Bukti SPD');
		Template::render();
	}

	public function verifikasi_sbm_bukti_hapus() 
	{
		$this->auth->restrict('Audit.Anggaran.Verifikasi_sbm');
		$internal_id     = base64_decode($this->uri->segment(4));
		$internal_spd_id = base64_decode($this->uri->segment(5));
		$lampiran_id  	 = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek) 
		{
			$data['deleted']      	   = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $lampiran_id);
			$hasil = $this->db->update("z_audit_internal_lampiran", $data);
			if ($hasil) {
				Template::set_message('Bukti lampiran SPD berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_sbm_detail/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Bukti lampiran SPD gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_sbm_detail/'.base64_encode($internal_id));
			}
		}
		else
		{
			Template::set_message('Bukti lampiran SPD tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/verifikasi_sbm_detail/'.base64_encode($internal_id));
		}
	}
}