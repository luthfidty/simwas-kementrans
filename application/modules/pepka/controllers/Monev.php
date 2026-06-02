<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Monev extends Cms_Controller {

	var $module_path = '/pepka';
	var $controller_path = '/monev';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('audit/audit_internal_model', null, true);
		$this->load->model('audit/audit_internal_plan_model', null, true);
		$this->load->model('audit/audit_internal_plan_auditor_model', null, true);
		$this->load->model('audit/audit_internal_plan_submission_model', null, true);
		$this->load->model('audit/audit_internal_plan_realisasi_model', null, true);
		$this->load->model('audit/audit_internal_plan_realisasi_lampiran_model', null, true);
		$this->load->model('tlhp/audit_eksternal_model', null, true);
		$this->load->model('tlhp/audit_eksternal_capaian_kinerja_persen_model', null, true);
		$this->load->model('pepka_program_kerja_model', null, true);
		$this->load->model('pepka_monev_rekomendasi_model', null, true);
		$this->load->model('pepka_monev_performa_unit_kerja_model', null, true);
		$this->load->model('anggaran_model', null, true);
	}

	public function program_kerja()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja');
		if ($this->input->post('cari'))
		{
			$tahun        		 = $this->input->post('tahun');
			$bulan_awal  		 = $this->input->post('bulan_awal');
			$bulan_akhir  		 = $this->input->post('bulan_akhir');
			$tanggal_awal  		 = $tahun . '-' . $bulan_awal . '-01';
			$tanggal_akhir 		 = date('Y-m-t', strtotime($tahun . '-' . $bulan_akhir . '-01'));
			$pelaksana_id  		 = $this->input->post('pelaksana_id');
			$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
			$tipe_id       		 = $this->input->post('tipe_id');
			$tipe_sub_id   		 = $this->input->post('tipe_sub_id');
			$laporan       		 = $this->input->post('laporan');
			$pembanding_awal     = $this->input->post('pembanding_awal');
			$pembanding_akhir    = $this->input->post('pembanding_akhir');
			$kode_sts_history    = $this->input->post('kode_sts_history');
			$komponen    		 = $this->input->post('komponen');
			$subkomponen         = $this->input->post('subkomponen');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$tahun        		 = date('Y');
			$bulan_awal  		 = date('m');
			$bulan_akhir  		 = date('m');
			$tanggal_awal  		 = $tahun . '-' . $bulan_awal . '-01';
			$tanggal_akhir 		 = date('Y-m-t', strtotime($tahun . '-' . $bulan_akhir . '-01'));
			$pelaksana_id  		 = 'ALL';
			$pelaksana_bidang_id = 'ALL';
			$tipe_id       	     = 'ALL';
			$tipe_sub_id   	     = 'ALL';
			$laporan       	     = 'ALL';
			$pembanding_awal     = 'ALL';
			$pembanding_akhir    = 'ALL';
			$komponen    		 = 'ALL';
			$subkomponen    	 = 'ALL';

			$this->db->select("*", false);
			$this->db->from("z_anggaran_status");
			$this->db->where("tahun", $tahun);
			$this->db->order_by("id_api", "DESC");
			$sts_history = $this->db->get()->row();
			$kode_sts_history     = $sts_history->kode_sts_history;

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		$this->db->where("tahun",$tahun);
		$this->db->where("kode_sts_history",$kode_sts_history);
		$this->db->group_by("kode_program");
		$this->db->group_by("kode_kegiatan");
		$this->db->group_by("kode_output");
		$this->db->group_by("kode_suboutput");
		$this->db->group_by("kode_komponen");
		$this->db->order_by("kode_program");
		$this->db->order_by("kode_kegiatan");
		$this->db->order_by("kode_output");
		$this->db->order_by("kode_suboutput");
		$this->db->order_by("kode_komponen");
		$query_komponen = $this->db->get()->result();
		$list_komponen['ALL'] = 'Pilih Semua';
		foreach ($query_komponen as $row) { $list_komponen[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.' - '.$row->uraian_komponen; }
		Template::set('list_komponen', $list_komponen);

		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		$this->db->where("tahun",$tahun);
		$this->db->where("kode_sts_history",$kode_sts_history);
		$this->db->group_by("kode_program");
		$this->db->group_by("kode_kegiatan");
		$this->db->group_by("kode_output");
		$this->db->group_by("kode_suboutput");
		$this->db->group_by("kode_komponen");
		$this->db->group_by("kode_subkomponen");
		$this->db->order_by("kode_program");
		$this->db->order_by("kode_kegiatan");
		$this->db->order_by("kode_output");
		$this->db->order_by("kode_suboutput");
		$this->db->order_by("kode_komponen");
		$this->db->order_by("kode_subkomponen");
		$query_subkomponen = $this->db->get()->result();
		$list_subkomponen['ALL'] = 'Pilih Semua';
		foreach ($query_subkomponen as $row) { $list_subkomponen[$row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen] = $row->kode_kegiatan.'.'.$row->kode_output.'.'.$row->kode_suboutput.'.'.$row->kode_komponen.'.'.$row->kode_subkomponen.' - '.$row->uraian_subkomponen; }
		Template::set('list_subkomponen', $list_subkomponen);

		$user_pelaksana_id = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());

		$this->db->select("a.*, b.kode as kode_pk, b.indikator_pk, b.rincian_output, b.indikator_ro, b.detail_ro, b.sub_detail_ro, b.rincian_tahapan, b.anggaran_nominal, b.kode_program, b.kode_kegiatan, b.kode_output, b.kode_rincian_output, b.kode_detail_ro, b.kode_sub_detail_ro, c.nomor as nomor_surat_tugas, d.nama as pelaksana, e.nama as tim_kerja, f.file_pendukung, g.nama as tipe_penugasan, h.nama as sub_tipe_penugasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_plan b","a.kode = b.kode AND b.revisi = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang e","a.pelaksana_bidang_id = e.id","LEFT");
		$this->db->join("z_audit_internal_lampiran f","a.id = f.internal_id AND f.kategori = 'LAPORAN PENUGASAN'","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe g","a.tipe_id = g.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub h","a.sub_tipe_id = h.id","LEFT");
		// $this->db->where("c.status", 2);
		$this->db->where("a.deleted", 0);
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 35 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$pelaksana_id);
			}
		}
		else
		{
			if ($user_pelaksana_id != '')
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("(a.pelaksana_id='$pelaksana_id' OR h.inspektorat_id='$pelaksana_id')");
				}
				else
				{
					$this->db->where("a.pelaksana_id",$user_pelaksana_id);
				}
			}
			else
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
			}
		}
		if ($pelaksana_bidang_id != 'ALL')
		{
			$this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
		}
		if ($tipe_id != 'ALL')
		{
			$this->db->where("a.tipe_id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$tipe_sub_id);
		}
		if ($laporan != 'ALL')
		{
			if ($laporan == 1)
			{
				$this->db->where("f.file_pendukung !=",NULL);
			}
			else
			{
				$this->db->where("f.file_pendukung =",NULL);
			}
		}
		if ($komponen != 'ALL')
		{
			$this->db->where("b.kode_kegiatan",explode('.', $komponen)[0]);
			$this->db->where("b.kode_output",explode('.', $komponen)[1]);
			$this->db->where("b.kode_rincian_output",explode('.', $komponen)[2]);
			$this->db->where("b.kode_detail_ro",explode('.', $komponen)[3]);
		}
		if ($subkomponen != 'ALL')
		{
			$this->db->where("b.kode_kegiatan",explode('.', $subkomponen)[0]);
			$this->db->where("b.kode_output",explode('.', $subkomponen)[1]);
			$this->db->where("b.kode_rincian_output",explode('.', $subkomponen)[2]);
			$this->db->where("b.kode_detail_ro",explode('.', $subkomponen)[3]);
			$this->db->where("b.kode_sub_detail_ro",explode('.', $subkomponen)[4]);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("b.detail_ro","DESC");
		$this->db->order_by("b.kode","DESC");
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 35 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		}
		else
		{
			if ($pelaksana_id != '')
			{
				$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$pelaksana_id' ORDER BY nama")->result();
			}
			else
			{
				$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
			}
		}
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_tim_kerja['ALL'] = 'Pilih Semua';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY urutan ASC")->result();
		foreach ($query as $row) { $list_tim_kerja[$row->id] = $row->nama; }
		Template::set('list_tim_kerja', $list_tim_kerja);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_bulan = array(
			'' => 'Pilih Bulan', 
			'01' => 'Januari', 
			'02' => 'Februari', 
			'03' => 'Maret', 
			'04' => 'April', 
			'05' => 'Mei', 
			'06' => 'Juni', 
			'07' => 'Juli', 
			'08' => 'Agustus', 
			'09' => 'September', 
			'10' => 'Oktober', 
			'11' => 'November', 
			'12' => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_pembanding = array(
			'ALL'    				=> 'Tampilkan Semua', 
			'RPD'    				=> 'RPD', 
			'PKPT/PKPP'   			=> 'PKPT/PKPP', 
			'Perencanaan Penugasan' => 'Perencanaan Penugasan', 
			'Pelaksanaan Penugasan' => 'Pelaksanaan Penugasan', 
		);
		Template::set('list_pembanding', $list_pembanding);

		$result_bulan = array(
			'01' => 'JAN', 
			'02' => 'FEB', 
			'03' => 'MAR', 
			'04' => 'APR', 
			'05' => 'MEI', 
			'06' => 'JUN', 
			'07' => 'JUL', 
			'08' => 'AGU', 
			'09' => 'SEP', 
			'10' => 'OKT', 
			'11' => 'NOV', 
			'12' => 'DES', 
		);
		Template::set('result_bulan', $result_bulan);

		$this->db->select("*", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("tahun", $tahun);
		$this->db->order_by("revisi_ke","DESC");
		$this->db->order_by("kode_sts_history","DESC");
		$status_history = $this->db->get()->result();
		Template::set('status_history', $status_history);

		$list_sts_history[''] = 'Pilih Status History';
		foreach ($status_history as $row) { $list_sts_history[$row->kode_sts_history] = $row->kode_sts_history.' - '.$row->jenis_revisi; }
		Template::set('list_sts_history', $list_sts_history);

		$this->db->select("a.*, b.uraian_komponen", false);
		$this->db->from("z_anggaran a");
		$this->db->join("z_anggaran_uraian b","a.tahun = b.tahun AND a.kode_sts_history = b.kode_sts_history AND a.kode_program = b.kode_program AND  a.kode_kegiatan = b.kode_kegiatan AND a.kode_output = b.kode_output AND a.kode_suboutput = b.kode_suboutput AND a.kode_komponen = b.kode_komponen AND a.kode_subkomponen = b.kode_subkomponen","LEFT");
		$this->db->where("a.tahun",$tahun);
		$this->db->where("a.kode_sts_history",$kode_sts_history);
		$this->db->group_by("a.kode_program");
		$this->db->group_by("a.kode_kegiatan");
		$this->db->group_by("a.kode_output");
		$this->db->group_by("a.kode_suboutput");
		$this->db->group_by("a.kode_komponen");
		$this->db->order_by("a.kode_program");
		$this->db->order_by("a.kode_kegiatan");
		$this->db->order_by("a.kode_output");
		$this->db->order_by("a.kode_suboutput");
		$this->db->order_by("a.kode_komponen");
		$result_anggaran = $this->db->get()->result();
		Template::set('result_anggaran', $result_anggaran);

		Template::set('bulan_awal', $bulan_awal);
		Template::set('bulan_akhir', $bulan_akhir);
		Template::set('tahun', $tahun);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('tipe_sub_id', $tipe_sub_id);
		Template::set('laporan', $laporan);
		Template::set('pembanding_awal', $pembanding_awal);
		Template::set('pembanding_akhir', $pembanding_akhir);
		Template::set('kode_sts_history', $kode_sts_history);
		Template::set('komponen', $komponen);
		Template::set('toolbar_title', 'Monitoring & Evaluasi Program Kerja');
		Template::render('wide_simwas');
	}

	public function program_kerja_excel()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja');
		$tanggal_awal 		 = base64_decode($this->uri->segment(4));
		$tanggal_akhir 		 = base64_decode($this->uri->segment(5));
		$pelaksana_id 		 = base64_decode($this->uri->segment(6));
		$pelaksana_bidang_id = base64_decode($this->uri->segment(7));
		$tipe_id 		     = base64_decode($this->uri->segment(8));
		$tipe_sub_id 	     = base64_decode($this->uri->segment(9));
		$laporan 			 = base64_decode($this->uri->segment(10));

		$user_pelaksana_id   = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());

		$this->db->select("a.*, b.indikator_pk, b.rincian_output, b.indikator_ro, b.detail_ro, b.sub_detail_ro, b.rincian_tahapan, b.anggaran_nominal, c.nomor as nomor_surat_tugas, d.nama as pelaksana, e.nama as tim_kerja, f.file_pendukung, g.nama as tipe_penugasan, h.nama as sub_tipe_penugasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_plan b","a.kode = b.kode AND b.revisi = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang e","a.pelaksana_bidang_id = e.id","LEFT");
		$this->db->join("z_audit_internal_lampiran f","a.id = f.internal_id AND f.kategori = 'LAPORAN PENUGASAN'","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe g","a.tipe_id = g.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub h","a.sub_tipe_id = h.id","LEFT");
		$this->db->where("c.status", 2);
		$this->db->where("a.deleted", 0);
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 35 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$pelaksana_id);
			}
		}
		else
		{
			if ($user_pelaksana_id != '')
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("(a.pelaksana_id='$pelaksana_id' OR h.inspektorat_id='$pelaksana_id')");
				}
				else
				{
					$this->db->where("a.pelaksana_id",$user_pelaksana_id);
				}
			}
			else
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
			}
		}
		if ($pelaksana_bidang_id != 'ALL')
		{
			$this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
		}
		if ($tipe_id != 'ALL')
		{
			$this->db->where("a.tipe_id",$tipe_id);
		}
		if ($tipe_sub_id != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$tipe_sub_id);
		}
		if ($laporan != 'ALL')
		{
			if ($laporan == 1)
			{
				$this->db->where("f.file_pendukung !=",NULL);
			}
			else
			{
				$this->db->where("f.file_pendukung =",NULL);
			}
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("a.start_date","DESC");
		$this->db->order_by("a.pelaksana_id","DESC");
		$this->db->group_by("a.id");
		$records = $this->db->get()->result_array();
		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
	    // Panggil class PHPExcel nya
		$excel  = new PHPExcel();
		$wizard = new PHPExcel_Helper_HTML;
	    // Settingan awal fil excel
		$excel->getProperties()->setCreator('My Notes Code')
		->setLastModifiedBy('My Notes Code')
		->setTitle("Rekap Monitoring Dan Evaluasi Program Kerja")
		->setSubject("Laporan Monev")
		->setDescription("Laporan Monitoring Dan Evaluasi Program Kerja")
		->setKeywords("Rekap Monitoring Dan Evaluasi Program Kerja");

		$excel->getActiveSheet()->setCellValue('A1','MONITORING DAN EVALUASI PROGRAM KERJA');
		$excel->getActiveSheet()->mergeCells('A1:T1');

		$excel->getActiveSheet()->setCellValue('A2','No.');
		$excel->getActiveSheet()->mergeCells('A2:A3');

		$excel->getActiveSheet()->setCellValue('B2','Periode');
		$excel->getActiveSheet()->mergeCells('B2:B3');

		$excel->getActiveSheet()->setCellValue('C2','Satuan Kerja');
		$excel->getActiveSheet()->mergeCells('C2:C3');

		$excel->getActiveSheet()->setCellValue('D2','Indikator PK');
		$excel->getActiveSheet()->mergeCells('D2:D3');

		$excel->getActiveSheet()->setCellValue('E2','Rincian Output');
		$excel->getActiveSheet()->mergeCells('E2:E3');

		$excel->getActiveSheet()->setCellValue('F2','Indikator RO');
		$excel->getActiveSheet()->mergeCells('F2:F3');

		$excel->getActiveSheet()->setCellValue('G2','Detail RO / Komponen');
		$excel->getActiveSheet()->mergeCells('G2:G3');

		$excel->getActiveSheet()->setCellValue('H2','Sub Detail RO');
		$excel->getActiveSheet()->mergeCells('H2:H3');

		$excel->getActiveSheet()->setCellValue('I2','Rincian Kegiatan');
		$excel->getActiveSheet()->mergeCells('I2:I3');

		$excel->getActiveSheet()->setCellValue('J2','Realisasi Kegiatan');
		$excel->getActiveSheet()->mergeCells('J2:J3');

		$excel->getActiveSheet()->setCellValue('K2','Jenis Kegiatan');
		$excel->getActiveSheet()->mergeCells('K2:K3');

		$excel->getActiveSheet()->setCellValue('L2','Tanggal Kegiatan');
		$excel->getActiveSheet()->mergeCells('L2:O2');

		$excel->getActiveSheet()->setCellValue('L3','Mulai');
		$excel->getActiveSheet()->mergeCells('L3:M3');

		$excel->getActiveSheet()->setCellValue('N3','Berakhir');
		$excel->getActiveSheet()->mergeCells('N3:O3');

		$excel->getActiveSheet()->setCellValue('P2','Status Laporan');
		$excel->getActiveSheet()->mergeCells('P2:P3');

		$excel->getActiveSheet()->setCellValue('Q2','Anggaran');
		$excel->getActiveSheet()->mergeCells('Q2:T2');

		$excel->getActiveSheet()->setCellValue('Q3','RPD');
		$excel->getActiveSheet()->setCellValue('R3','PKPT/PKPP');
		$excel->getActiveSheet()->setCellValue('S3','Perencanaan Penugasan');
		$excel->getActiveSheet()->setCellValue('T3','Pelaksanaan Penugasan');

		$excel->getActiveSheet()->setCellValue('A4','1');
		$excel->getActiveSheet()->setCellValue('B4','2');
		$excel->getActiveSheet()->setCellValue('C4','3');
		$excel->getActiveSheet()->setCellValue('D4','4');
		$excel->getActiveSheet()->setCellValue('E4','5');
		$excel->getActiveSheet()->setCellValue('F4','6');
		$excel->getActiveSheet()->setCellValue('G4','7');
		$excel->getActiveSheet()->setCellValue('H4','8');
		$excel->getActiveSheet()->setCellValue('I4','9');
		$excel->getActiveSheet()->setCellValue('J4','10');
		$excel->getActiveSheet()->setCellValue('K4','11');
		$excel->getActiveSheet()->setCellValue('L4','12');
		$excel->getActiveSheet()->setCellValue('M4','13');
		$excel->getActiveSheet()->setCellValue('N4','14');
		$excel->getActiveSheet()->setCellValue('O4','15');
		$excel->getActiveSheet()->setCellValue('P4','16');
		$excel->getActiveSheet()->setCellValue('Q4','17');
		$excel->getActiveSheet()->setCellValue('R4','18');
		$excel->getActiveSheet()->setCellValue('S4','19');
		$excel->getActiveSheet()->setCellValue('T4','20');

		$excel->getActiveSheet()->getStyle('A1:T4')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:T4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:T4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('B5:P999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('P5:T999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('B5:T999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A5:A999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A5:A999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle("A1:T1")->getFont()->setSize(22);
		$excel->getActiveSheet()->getStyle('A1:T999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getStyle('A2:T3')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('FFC300');
		$excel->getActiveSheet()->getStyle('A4:T4')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('D5D8DC');

		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('P')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('Q')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('R')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('S')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('T')->setWidth(20);

		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$jumlah_data= count($records);
		$no 			   = 1;
		$total_realisasi   = 0;
		$total_perencanaan = 0;
		for ($i=0; $i < $jumlah_data; $i++)
		{
			$this->db->select("SUM(a.total) as jumlah_realisasi");
			$this->db->from("z_spj_pelaksana_detail a");
			$this->db->join("z_spj_pelaksana b","a.spj_id = b.spj_id AND a.spj_pelaksana_id = b.id AND b.deleted = 0");
			$this->db->join("z_spj c","a.spj_id = c.id AND b.spj_id = c.id AND c.deleted = 0");
			$this->db->join("z_audit_internal_auditor d","b.internal_auditor_id = d.id AND d.deleted = 0");
			$this->db->where("a.deleted",0);
			$this->db->where("c.kategori",1);
			$this->db->where("d.internal_id",$records[$i]['id']);
			$this->db->group_by("d.internal_id");
			$spj_peserta = $this->db->get()->row();

			$this->db->select("SUM(a.tarif_total) as jumlah_realisasi");
			$this->db->from("z_spj_pelaksana_narsum a");
			$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0");
			$this->db->join("z_audit_internal_auditor c","a.internal_auditor_id = c.id AND c.deleted = 0");
			$this->db->where("a.deleted",0);
			$this->db->where("b.kategori",2);
			$this->db->where("c.internal_id",$records[$i]['id']);
			$this->db->group_by("c.internal_id");
			$spj_narsum = $this->db->get()->row();

			$this->db->select("SUM(a.jumlah) as jumlah_realisasi");
			$this->db->from("z_spj_non_detail a");
			$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
			$this->db->where("a.deleted",0);
			$this->db->where("b.kategori",1);
			$this->db->where("b.internal_id",$records[$i]['id']);
			$this->db->group_by("b.internal_id");
			$non_perjadin = $this->db->get()->row();

			$this->db->select("SUM(a.jumlah) as jumlah_realisasi");
			$this->db->from("z_spj_non_detail a");
			$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
			$this->db->where("a.deleted",0);
			$this->db->where("b.kategori",2);
			$this->db->where("b.internal_id",$records[$i]['id']);
			$this->db->group_by("b.internal_id");
			$paket_meeting = $this->db->get()->row();

			$this->db->select("SUM(a.total) as jumlah_perencanaan");
			$this->db->from("z_audit_internal_plan_anggaran a");
			$this->db->join("z_audit_internal_lokasi b","a.internal_id = b.internal_id AND a.provinsi_id = b.provinsi_id AND b.deleted = 0");
			$this->db->join("z_audit_internal c","a.internal_id = c.id AND b.internal_id = c.id AND c.deleted = 0");
			$this->db->where("a.deleted",0);
			$this->db->where("a.internal_id",$records[$i]['id']);
			$this->db->group_by("b.internal_id");
			$rencana_anggaran = $this->db->get()->row();

			$this->db->select("COUNT(distinct id) as jumlah_proker");
			$this->db->from("z_audit_internal_plan");
			$this->db->where("tahun",date('Y', strtotime($tanggal_awal)));
			$this->db->where("deleted",0);
			$this->db->where("status",2);
			$this->db->where("revisi",0);
			$this->db->where("detail_ro",$records[$i]['detail_ro']);
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("pelaksana_id",$pelaksana_id);
			}
			if ($pelaksana_bidang_id != 'ALL')
			{
				$this->db->where("pelaksana_bidang_id", $pelaksana_bidang_id);
			}
			$rencana_kerja = $this->db->get()->row();

			if ($records[$i]['anggaran_nominal'] > 0) {
				if ($rencana_kerja->jumlah_proker > 0) {
					$jumlah_rpd = $records[$i]['anggaran_nominal'] / $rencana_kerja->jumlah_proker;
				} else {
					$jumlah_rpd = $records[$i]['anggaran_nominal'];
				}
			} else {
				$jumlah_rpd = 0;
			}

			$jumlah_perencanaan = $rencana_anggaran->jumlah_perencanaan;
			$jumlah_realisasi   = $spj_peserta->jumlah_realisasi + $spj_narsum->jumlah_realisasi + $non_perjadin->jumlah_realisasi + $paket_meeting->jumlah_realisasi;

			$total_perencanaan += $jumlah_perencanaan;
			$total_realisasi   += $jumlah_realisasi;

			$j = $i+5;
			$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
			$excel->getActiveSheet()->setCellValue('B'.$j,date('F', strtotime($records[$i]['start_date'])));
			$excel->getActiveSheet()->setCellValue('C'.$j,$records[$i]['pelaksana']);
			$excel->getActiveSheet()->setCellValue('D'.$j,$records[$i]['indikator_pk']);
			$excel->getActiveSheet()->setCellValue('E'.$j,$records[$i]['rincian_output']);
			$excel->getActiveSheet()->setCellValue('F'.$j,$records[$i]['indikator_ro']);
			$excel->getActiveSheet()->setCellValue('G'.$j,$records[$i]['detail_ro']);
			$excel->getActiveSheet()->setCellValue('H'.$j,$records[$i]['sub_detail_ro']);
			$excel->getActiveSheet()->setCellValue('I'.$j,$records[$i]['rincian_tahapan']);
			$excel->getActiveSheet()->setCellValue('J'.$j,$records[$i]['judul']);
			$excel->getActiveSheet()->setCellValue('K'.$j,$records[$i]['tipe_penugasan'].' - '.$records[$i]['sub_tipe_penugasan']);
			$excel->getActiveSheet()->setCellValue('L'.$j,date('d', strtotime($records[$i]['start_date'])));
			$excel->getActiveSheet()->setCellValue('M'.$j,date('F', strtotime($records[$i]['start_date'])));
			$excel->getActiveSheet()->setCellValue('N'.$j,date('d', strtotime($records[$i]['end_date'])));
			$excel->getActiveSheet()->setCellValue('O'.$j,date('F', strtotime($records[$i]['end_date'])));
			$excel->getActiveSheet()->setCellValue('P'.$j,$laporan);
			$excel->getActiveSheet()->setCellValue('Q'.$j,$jumlah_rpd * 1);
			$excel->getActiveSheet()->setCellValue('R'.$j,$records[$i]['anggaran_nominal']);
			$excel->getActiveSheet()->setCellValue('S'.$j,$jumlah_perencanaan * 1);
			$excel->getActiveSheet()->setCellValue('T'.$j,$jumlah_realisasi * 1);
		}

		$jrow = $j+1;

		$excel->getActiveSheet()->getStyle('A2:T'.$jrow)->applyFromArray($styleArray);
		$excel->getActiveSheet()->setCellValue('A'.$jrow,'Total');
		$excel->getActiveSheet()->mergeCells('A'.$jrow.':R'.$jrow);
		$excel->getActiveSheet()->setCellValue('S'.$jrow,$total_perencanaan * 1);
		$excel->getActiveSheet()->setCellValue('T'.$jrow,$total_realisasi * 1);

		if ($tanggal_awal == $tanggal_akhir) {
			$periode = $tanggal_awal;
		} else {
			$periode = $tanggal_awal.' s.d. '.$tanggal_akhir;
		}

		$fileName = 'Rekap Monitoring Dan Evaluasi Program Kerja Periode '.$periode.'.xlsx';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$objWriter->save('php://output');
		exit();
	}

	public function program_kerja_realisasi_spj()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("SUM(a.total) as jumlah_realisasi");
		$this->db->from("z_spj_pelaksana_detail a");
		$this->db->join("z_spj_pelaksana b","a.spj_id = b.spj_id AND a.spj_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj c","a.spj_id = c.id AND b.spj_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","b.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted",0);
		$this->db->where("a.sbm_kategori_id !=", 5);
		$this->db->where("c.kategori",1);
		$this->db->where("d.internal_id",$internal_id);
		$this->db->group_by("d.internal_id");
		$spj_peserta = $this->db->get()->row();
		Template::set('spj_peserta', $spj_peserta);

		$this->db->select("SUM(a.tarif_total) as jumlah_realisasi");
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_auditor c","a.internal_auditor_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted",0);
		$this->db->where("b.kategori",2);
		$this->db->where("c.internal_id",$internal_id);
		$this->db->group_by("c.internal_id");
		$spj_narsum = $this->db->get()->row();
		Template::set('spj_narsum', $spj_narsum);

		$this->db->select("SUM(a.jumlah) as jumlah_realisasi");
		$this->db->from("z_spj_non_detail a");
		$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted",0);
		$this->db->where("b.kategori",1);
		$this->db->where("b.internal_id",$internal_id);
		$this->db->group_by("b.internal_id");
		$non_perjadin = $this->db->get()->row();
		Template::set('non_perjadin', $non_perjadin);

		$this->db->select("SUM(a.jumlah) as jumlah_realisasi");
		$this->db->from("z_spj_non_detail a");
		$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted",0);
		$this->db->where("b.kategori",2);
		$this->db->where("b.internal_id",$internal_id);
		$this->db->group_by("b.internal_id");
		$paket_meeting = $this->db->get()->row();
		Template::set('paket_meeting', $paket_meeting);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title', 'Rincian Realisasi Anggaran');
		Template::render();
	}

	public function program_kerja_capaian()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  = date('Y-m-01');
		$tanggal_akhir = date('Y-m-t');
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title', 'Target & Realisasi PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_all()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->where("id NOT IN('2')");
		$this->db->order_by("kode","ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat_bidang");
		$this->db->where("deleted", 0);
		$this->db->where("inspektorat_id", 1);
		if ($tanggal_awal < '2025-02-01') {
			# code...
		} else {
			$this->db->where("nama NOT IN('Keuangan dan Rumah Tangga', 'Perencanaan dan Evaluasi Program Kerja','Kepegawaian, Organisasi, dan Tata Usaha')");
		}
		// $this->db->where("id NOT IN('9')");
		$this->db->order_by("urutan","ASC");
		$result2 = $this->db->get()->result();
		Template::set('result2', $result2);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::render();
	}

	public function program_kerja_capaian_sdm()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');

		$target            = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL');
		$realisasi_in      = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IN');
		$realisasi_in2     = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana2($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IN');
		$realisasi_out     = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'OUT');
		$realisasi_out2    = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana2($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'OUT');
		$realisasi_st      = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana_st($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$realisasi_st_non  = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana_st_non($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$laporan_pending   = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana_st_laporan($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		
		Template::set('target', $target);
		Template::set('realisasi_in', $realisasi_in);
		Template::set('realisasi_in2', $realisasi_in2);
		Template::set('realisasi_out', $realisasi_out);
		Template::set('realisasi_out2', $realisasi_out2);
		Template::set('realisasi_st', $realisasi_st);
		Template::set('realisasi_st_non', $realisasi_st_non);
		Template::set('laporan_pending', $laporan_pending);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::render();
	}

	public function program_kerja_capaian_takel()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');
		// RB
		$target_rb            = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'RB Itjen');
		$realisasi_in_rb      = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IN', 'RB Itjen');
		$realisasi_in_rb2     = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana2($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IN', 'RB Itjen');
		$realisasi_out_rb     = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'OUT', 'RB Itjen');
		$realisasi_out_rb2    = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana2($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'OUT', 'RB Itjen');
		$realisasi_st_rb      = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'RB Itjen');
		$realisasi_st_non_rb  = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_non($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'RB Itjen');
		$laporan_pending_rb   = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_laporan($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'RB Itjen');
		Template::set('target_rb', $target_rb);
		Template::set('realisasi_in_rb', $realisasi_in_rb);
		Template::set('realisasi_in_rb2', $realisasi_in_rb2);
		Template::set('realisasi_out_rb', $realisasi_out_rb);
		Template::set('realisasi_out_rb2', $realisasi_out_rb2);
		Template::set('realisasi_st_rb', $realisasi_st_rb);
		Template::set('realisasi_st_non_rb', $realisasi_st_non_rb);
		Template::set('laporan_pending_rb', $laporan_pending_rb);
		// AKIP
		$target_akip            = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'AKIP Itjen');
		$realisasi_in_akip      = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IN', 'AKIP Itjen');
		$realisasi_in_akip2     = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana2($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IN', 'AKIP Itjen');
		$realisasi_out_akip     = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'OUT', 'AKIP Itjen');
		$realisasi_out_akip2    = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana2($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'OUT', 'AKIP Itjen');
		$realisasi_st_akip      = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'AKIP Itjen');
		$realisasi_st_non_akip  = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_non($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'AKIP Itjen');
		$laporan_pending_akip   = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_laporan($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'AKIP Itjen');
		Template::set('target_akip', $target_akip);
		Template::set('realisasi_in_akip', $realisasi_in_akip);
		Template::set('realisasi_in_akip2', $realisasi_in_akip2);
		Template::set('realisasi_out_akip', $realisasi_out_akip);
		Template::set('realisasi_out_akip2', $realisasi_out_akip2);
		Template::set('realisasi_st_akip', $realisasi_st_akip);
		Template::set('realisasi_st_non_akip', $realisasi_st_non_akip);
		Template::set('laporan_pending_akip', $laporan_pending_akip);
		// SPIP
		$target_spip            = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'SPIP Itjen');
		$realisasi_in_spip      = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IN', 'SPIP Itjen');
		$realisasi_in_spip2     = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana2($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IN', 'SPIP Itjen');
		$realisasi_out_spip     = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'OUT', 'SPIP Itjen');
		$realisasi_out_spip2    = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana2($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'OUT', 'SPIP Itjen');
		$realisasi_st_spip      = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'SPIP Itjen');
		$realisasi_st_non_spip  = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_non($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'SPIP Itjen');
		$laporan_pending_spip   = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_laporan($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'SPIP Itjen');
		Template::set('target_spip', $target_spip);
		Template::set('realisasi_in_spip', $realisasi_in_spip);
		Template::set('realisasi_in_spip2', $realisasi_in_spip2);
		Template::set('realisasi_out_spip', $realisasi_out_spip);
		Template::set('realisasi_out_spip2', $realisasi_out_spip2);
		Template::set('realisasi_st_spip', $realisasi_st_spip);
		Template::set('realisasi_st_non_spip', $realisasi_st_non_spip);
		Template::set('laporan_pending_spip', $laporan_pending_spip);
		// IACM
		$target_iacm            = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IACM');
		$realisasi_in_iacm      = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IN', 'IACM');
		$realisasi_in_iacm2     = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana2($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'IN', 'IACM');
		$realisasi_out_iacm     = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'OUT', 'IACM');
		$realisasi_out_iacm2    = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana2($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'OUT', 'IACM');
		$realisasi_st_iacm      = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'IACM');
		$realisasi_st_non_iacm  = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_non($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'IACM');
		$laporan_pending_iacm   = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_laporan($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'IACM');
		Template::set('target_iacm', $target_iacm);
		Template::set('realisasi_in_iacm', $realisasi_in_iacm);
		Template::set('realisasi_in_iacm2', $realisasi_in_iacm2);
		Template::set('realisasi_out_iacm', $realisasi_out_iacm);
		Template::set('realisasi_out_iacm2', $realisasi_out_iacm2);
		Template::set('realisasi_st_iacm', $realisasi_st_iacm);
		Template::set('realisasi_st_non_iacm', $realisasi_st_non_iacm);
		Template::set('laporan_pending_iacm', $laporan_pending_iacm);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::render();
	}

	public function program_kerja_capaian_detail_target()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('toolbar_title', 'Rincian Target PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_target_list()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('toolbar_title', 'Rincian Target PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_target_realisasi()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$id   = $this->input->post('id');
		$kode = $this->input->post('kode');

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan_realisasi");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		Template::set('id', $id);
		Template::set('kode', $kode);
		Template::set('toolbar_title', 'Realisasi Target Tanpa ST');
		Template::render();
	}

	public function program_kerja_capaian_detail_target_realisasi_save()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$id 			   = $this->input->post('id');
		$kode 			   = $this->input->post('kode');
		$tanggal_realisasi = $this->input->post('tanggal_realisasi');
		$exTanggal         = explode(' - ', $tanggal_realisasi);
		$start_date        = date('Y-m-d', strtotime($exTanggal[0]));
		$end_date          = date('Y-m-d', strtotime($exTanggal[1]));
		$keterangan        = $this->input->post('keterangan');
		$uploaddir 	 	   = './uploads/lampiran/';
		$fileStatus		   = false;

		$data_realisasi = array(
			"kode"       => $kode,
			"start_date" => $start_date,
			"end_date"   => $end_date,
			"keterangan" => $keterangan,
		);

		if ($id != '') {
			$data_realisasi['modified_by']       = $this->auth->user_id();
			$data_realisasi['modified_username'] = $this->auth->user_name();
			$data_realisasi['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_plan_realisasi", $data_realisasi);
			$realisasi_id = $id;
		} else {
			$data_realisasi['created_by']       = $this->auth->user_id();
			$data_realisasi['created_username'] = $this->auth->user_name();
			$data_realisasi['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_plan_realisasi_model->insert($data_realisasi);
			$realisasi_id = $hasil;
		}

		if ($hasil) {
			$config = array(
				'upload_path'   => $uploaddir,
				'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
				'remove_spaces' => FALSE,
				'overwrite'     => TRUE, 
			);
			$this->load->library('upload', $config);
			$files = array();
			foreach ($_FILES['files']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files[]']['name']= $_FILES['files']['name'][$key];
					$_FILES['files[]']['type']= $_FILES['files']['type'][$key];
					$_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
					$_FILES['files[]']['error']= $_FILES['files']['error'][$key];
					$_FILES['files[]']['size']= $_FILES['files']['size'][$key];
					$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
					$size_file  = $_FILES['files']['size'][$key];
					$ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
					$files[]    = $nama_file;
					$config['file_name'] = $nama_file;
					$this->upload->initialize($config);
					
					if ($this->upload->do_upload('files[]')) {
						$upload = $this->upload->data();
						// Validasi MIME type dan isi file
						$file_path = $upload['full_path'];
						$result_file = check_file_content($file_path);
						if ($result_file['status']) {
							$fileStatus = true;
						} else {
							$fileStatus = false;
							$error = array('error' => $result_file['error']);
							unlink($file_path); // Hapus file yang tidak valid
						}
						if ($fileStatus) {
							$data_lampiran = array(
								"realisasi_id"     => $realisasi_id,
								"file_pendukung"   => $upload['file_name'],
								"file_ukuran"      => $size_file,
								"file_tipe"        => strtolower($ext_file),
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
							$this->audit_internal_plan_realisasi_lampiran_model->insert($data_lampiran);
						}
					}
				}
			}

			$result['status'] = 'success';
			$result['msg']    = 'PKPT berhasil direalisasikan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'PKPT gagal direalisasikan';
		}
		
		die(json_encode($result));
	}

	public function program_kerja_capaian_detail_target_realisasi_delete()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$id = $this->input->post('id');
		$data['deleted']           = 1;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_internal_plan_realisasi", $data);
		if ($hasil) {
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_plan_realisasi_lampiran");
			$this->db->where("deleted", 0);
			$this->db->where("realisasi_id", $id);
			$cek_lampiran = $this->db->get()->row();
			if ($cek_lampiran) {
				$this->db->where("realisasi_id", $id);
				$this->db->update("z_audit_internal_plan_realisasi_lampiran", $data);
			}

			$result['status'] = 'success';
			$result['msg']    = 'Realisasi berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Realisasi gagal dihapus';
		}
		
		die(json_encode($result));
	}

	public function program_kerja_capaian_detail_target_sdm()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('toolbar_title', 'Rincian Target PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_target_sdm_list()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('toolbar_title', 'Rincian Target PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_target_takel()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$sub_detail_ro 		 = $this->input->post('sub_detail_ro');

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $sub_detail_ro);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('sub_detail_ro', $sub_detail_ro);
		Template::set('toolbar_title', 'Rincian Target PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_target_takel_list()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$sub_detail_ro 		 = $this->input->post('sub_detail_ro');

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $sub_detail_ro);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('sub_detail_ro', $sub_detail_ro);
		Template::set('toolbar_title', 'Rincian Target PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_target_subkomponen()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$subkomponen 		 = $this->input->post('subkomponen');

		$result    	   		 = $this->pepka_program_kerja_model->get_list_program_kerja_target_subkomponen($tanggal_awal, $tanggal_akhir, $subkomponen);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('subkomponen', $subkomponen);
		Template::set('toolbar_title', 'Rincian Target '.$subkomponen);
		Template::set_view('monev/program_kerja_capaian_detail_target');
		Template::render();
	}

	public function program_kerja_capaian_detail_realisasi_subkomponen()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$subkomponen 		 = $this->input->post('subkomponen');

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_subkomponen($tanggal_awal, $tanggal_akhir, $subkomponen);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('subkomponen', $subkomponen);
		Template::set('toolbar_title', 'Rincian Realisasi '.$subkomponen);
		Template::set_view('monev/program_kerja_capaian_detail_realisasi');
		Template::render();
	}

	public function program_kerja_capaian_detail_realisasi_rencana()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$kategori 			 = $this->input->post('kategori');

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori);
		Template::set('result', $result);

		$result2 = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana2($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori);
		Template::set('result2', $result2);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Rincian Realisasi PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_sdm_rencana()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$kategori 			 = $this->input->post('kategori');

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori);
		Template::set('result', $result);

		$result2 = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana2($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori);
		Template::set('result2', $result2);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Rincian Realisasi PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_takel_rencana()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$kategori 			 = $this->input->post('kategori');
		$sub_detail_ro 		 = $this->input->post('sub_detail_ro');

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $sub_detail_ro);
		Template::set('result', $result);

		$result2 = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana2($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $sub_detail_ro);
		Template::set('result2', $result2);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('kategori', $kategori);
		Template::set('sub_detail_ro', $sub_detail_ro);
		Template::set('toolbar_title', 'Rincian Realisasi PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_realisasi_st()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$kategori 			 = $this->input->post('kategori');
		$kode_pkpt 			 = $this->input->post('kode_pkpt');
		$tipe 			     = $this->input->post('tipe');

		if ($tipe == 'ST') {
			$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_st($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt);
		} else if ($tipe == 'NON') {
			$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_st_non($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt);
		} else if ($tipe == 'LAPORAN') {
			$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_st_laporan($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt);
		}
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('kategori', $kategori);
		Template::set('kode_pkpt', $kode_pkpt);
		Template::set('tipe', $tipe);
		Template::set('toolbar_title', 'Rincian Realisasi ST PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_sdm_st()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$kategori 			 = $this->input->post('kategori');
		$kode_pkpt 			 = $this->input->post('kode_pkpt');
		$tipe 			     = $this->input->post('tipe');

		if ($tipe == 'ST') {
			$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana_st($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt);
		} else if ($tipe == 'NON') {
			$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana_st_non($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt);
		} else if ($tipe == 'LAPORAN') {
			$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_sdm_rencana_st_laporan($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt);
		}
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('kategori', $kategori);
		Template::set('kode_pkpt', $kode_pkpt);
		Template::set('tipe', $tipe);
		Template::set('toolbar_title', 'Rincian Realisasi ST PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_detail_takel_st()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id 		 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$kategori 			 = $this->input->post('kategori');
		$kode_pkpt 			 = $this->input->post('kode_pkpt');
		$sub_detail_ro 		 = $this->input->post('sub_detail_ro');
		$tipe 			     = $this->input->post('tipe');

		if ($tipe == 'ST') {
			$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt, $sub_detail_ro);
		} else if ($tipe == 'NON') {
			$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_non($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt, $sub_detail_ro);
		} else if ($tipe == 'LAPORAN') {
			$result = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_laporan($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $kode_pkpt, $sub_detail_ro);
		}
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('kategori', $kategori);
		Template::set('kode_pkpt', $kode_pkpt);
		Template::set('sub_detail_ro', $sub_detail_ro);
		Template::set('tipe', $tipe);
		Template::set('toolbar_title', 'Rincian Realisasi ST PKPT/PKPP');
		Template::render();
	}

	public function program_kerja_capaian_pk()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian_pk');
		$bulan = 12;
		$tahun = date('Y');
		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);

		$list_tahun = array(
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);
		
		$list_bulan = array(
			'1'  => 'Januari', 
			'2'  => 'Februari', 
			'3'  => 'Maret', 
			'4'  => 'April', 
			'5'  => 'Mei', 
			'6'  => 'Juni', 
			'7'  => 'Juli', 
			'8'  => 'Agustus', 
			'9'  => 'September', 
			'10' => 'Oktober', 
			'11' => 'November', 
			'12' => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);

		$list_kategori = array(
			'2'  => 'Capaian Tahunan', 
			'1'  => 'Capaian Bulanan', 
		);
		Template::set('list_kategori', $list_kategori);

		Template::set('toolbar_title', 'Target & Capaian PK');
		Template::render('wide_simwas');
	}

	public function program_kerja_capaian_pk_list()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian_pk');
		$bulan     = $this->input->post('bulan');
		$tahun     = $this->input->post('tahun');
		$kategori  = $this->input->post('kategori');
		$eselon    = $this->input->post('eselon');
		$satker    = $this->input->post('satker');

		$result    = $this->pepka_program_kerja_model->get_list_program_kerja_pk($bulan, $tahun, $kategori, $eselon, $satker);
		Template::set('result', $result);
		
		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
		Template::set('kategori', $kategori);
		Template::set('eselon', $eselon);
		Template::set('satker', $satker);
		Template::render();
	}
	
	public function program_kerja_capaian_pk_peta()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian_pk');
		$bulan     = $this->input->post('bulan');
		$tahun     = $this->input->post('tahun');
		$kategori  = $this->input->post('kategori');

		// ITJEN
		$result_itjen = $this->pepka_program_kerja_model->get_list_program_kerja_pk($bulan, $tahun, $kategori, 'INSPEKTORAT JENDERAL', '');
		Template::set('result_itjen', $result_itjen);

		// INSPEKTORAT
		$result_ir1 = $this->pepka_program_kerja_model->get_list_program_kerja_pk($bulan, $tahun, $kategori, 'INSPEKTORAT JENDERAL', 'INSPEKTORAT I');
		Template::set('result_ir1', $result_ir1);

		$result_ir2 = $this->pepka_program_kerja_model->get_list_program_kerja_pk($bulan, $tahun, $kategori, 'INSPEKTORAT JENDERAL', 'INSPEKTORAT II');
		Template::set('result_ir2', $result_ir2);

		$result_ir3 = $this->pepka_program_kerja_model->get_list_program_kerja_pk($bulan, $tahun, $kategori, 'INSPEKTORAT JENDERAL', 'INSPEKTORAT III');
		Template::set('result_ir3', $result_ir3);

		$result_ir4 = $this->pepka_program_kerja_model->get_list_program_kerja_pk($bulan, $tahun, $kategori, 'INSPEKTORAT JENDERAL', 'INSPEKTORAT IV');
		Template::set('result_ir4', $result_ir4);

		$result_ses = $this->pepka_program_kerja_model->get_list_program_kerja_pk($bulan, $tahun, $kategori, 'INSPEKTORAT JENDERAL', 'SEKRETARIAT INSPEKTORAT JENDERAL');
		Template::set('result_ses', $result_ses);
		
		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
		Template::set('kategori', $kategori);
		Template::render();
	}

	public function program_kerja_anggaran()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_anggaran');
		$tahun = date('Y');
		$bulan = date('m');
		Template::set('tahun', $tahun);
		Template::set('bulan', $bulan);

		$status_anggaran = $this->pepka_program_kerja_model->get_anggaran_status($tahun);
		Template::set('status_anggaran', $status_anggaran);

		$list_tahun = array(
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_bulan = array(
			'01' => 'Januari', 
			'02' => 'Februari', 
			'03' => 'Maret', 
			'04' => 'April', 
			'05' => 'Mei',
			'06' => 'Juni', 
			'07' => 'Juli', 
			'08' => 'Agustus', 
			'09' => 'September', 
			'10' => 'Oktober', 
			'11' => 'November', 
			'12' => 'Desember',
		);
		Template::set('list_bulan', $list_bulan);

		$list_pelaksana[''] = 'Pilih Satuan Kerja';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY kode")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_status_histori[''] = 'Pilih Status History';
		$query_status_histori = $this->db->query("SELECT * FROM z_anggaran_status WHERE tahun = '$tahun' GROUP BY kode_sts_history ORDER BY kode_sts_history")->result();
		foreach ($query_status_histori as $row) { $list_status_histori[$row->kode_sts_history] = $row->kode_sts_history.' - '.str_replace("_", " ", $row->jenis_revisi); }
		Template::set('list_status_histori', $list_status_histori);
		
		$list_kategori = array(
			'tgl_sp2d' => 'Berdasarkan Tanggal SP2D', 
			'tgl_spm'  => 'Berdasarkan Tanggal SPM', 
			'tgl_spp'  => 'Berdasarkan Tanggal SPP', 
		);
		Template::set('list_kategori', $list_kategori);

		Template::set('toolbar_title', 'Pelaksanaan Anggaran');
		Template::render();
	}

	public function program_kerja_anggaran_header()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_anggaran');
		$tahun                = $this->input->post('tahun');
		$kode_sts_history     = $this->input->post('kode_sts_history');
		
		$pagu                 = $this->pepka_program_kerja_model->get_anggaran_summary_pagu($tahun, $kode_sts_history, 'ALL');
		$realisasi            = $this->pepka_program_kerja_model->get_anggaran_summary_realisasi($tahun, 'ALL');
		$belanja_barang       = $this->pepka_program_kerja_model->get_anggaran_summary_belanja($tahun, '52', $kode_sts_history);
		$belanja_modal        = $this->pepka_program_kerja_model->get_anggaran_summary_belanja($tahun, '53', $kode_sts_history);
		$belanja_pegawai      = $this->pepka_program_kerja_model->get_anggaran_summary_belanja($tahun, '51', $kode_sts_history);
		$sisa                 = $pagu->nilai_anggaran - $realisasi->nilai_anggaran;
		$persentase_realisasi = round(($realisasi->nilai_anggaran / $pagu->nilai_anggaran) * 100, 2);
		$persentase_sisa      = round(($sisa / $pagu->nilai_anggaran) * 100, 2);
		Template::set('pagu', $pagu);
		Template::set('realisasi', $realisasi);
		Template::set('belanja_barang', $belanja_barang);
		Template::set('belanja_modal', $belanja_modal);
		Template::set('belanja_pegawai', $belanja_pegawai);
		Template::set('sisa', $sisa);
		Template::set('persentase_realisasi', $persentase_realisasi);
		Template::set('persentase_sisa', $persentase_sisa);
		Template::set('tahun', $tahun);
		Template::render();
	}

	public function program_kerja_anggaran_detail()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_anggaran');
		$tahun                = $this->input->post('tahun');
		$kode_sts_history     = $this->input->post('kode_sts_history');
		$satker_id            = $this->input->post('satker_id');
		$satuan_kerja         = $this->pepka_program_kerja_model->get_satuan_kerja($satker_id);
		if ($satker_id == 2) { $satker_id = 'ALL'; }
		
		$pagu                 = $this->pepka_program_kerja_model->get_anggaran_summary_pagu($tahun, $kode_sts_history, $satker_id);
		$realisasi            = $this->pepka_program_kerja_model->get_anggaran_summary_realisasi($tahun, $satker_id);
		$sisa                 = $pagu->nilai_anggaran - $realisasi->nilai_anggaran;
		$persentase_realisasi = round(($realisasi->nilai_anggaran / $pagu->nilai_anggaran) * 100, 2);
		$persentase_sisa      = round(($sisa / $pagu->nilai_anggaran) * 100, 2);

		Template::set('pagu', $pagu);
		Template::set('realisasi', $realisasi);
		Template::set('sisa', $sisa);
		Template::set('persentase_realisasi', $persentase_realisasi);
		Template::set('persentase_sisa', $persentase_sisa);
		Template::set('satuan_kerja', $satuan_kerja);
		Template::set('tahun', $tahun);
		Template::set('kode_sts_history', $kode_sts_history);
		Template::set('satker_id', $satker_id);
		Template::render();
	}

	public function program_kerja_anggaran_vs()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_anggaran');
		$tahun                = $this->input->post('tahun');
		$bulan     			  = $this->input->post('bulan');
		$kode_sts_history     = $this->input->post('kode_sts_history');
		$status_tanggal       = $this->input->post('status_tanggal');
		$satuan_kerja 		  = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND kode != 'IJ' ORDER BY kode")->result();
		$tanggal_awal  		  = $tahun . '-01-01';
		$tanggal_akhir 		  = date("Y-m-t", strtotime("$tahun-$bulan-01"));

		if ($bulan == '01') {
			$nama_bulan = 'Januari';
		} elseif ($bulan == '02') {
			$nama_bulan = 'Februari';
		} elseif ($bulan == '03') {
			$nama_bulan = 'Maret';
		} elseif ($bulan == '04') {
			$nama_bulan = 'April';
		} elseif ($bulan == '05') {
			$nama_bulan = 'Mei';
		} elseif ($bulan == '06') {
			$nama_bulan = 'Juni';
		} elseif ($bulan == '07') {
			$nama_bulan = 'Juli';
		} elseif ($bulan == '08') {
			$nama_bulan = 'Agustus';
		} elseif ($bulan == '09') {
			$nama_bulan = 'September';
		} elseif ($bulan == '10') {
			$nama_bulan = 'Oktober';
		} elseif ($bulan == '11') {
			$nama_bulan = 'November';
		} elseif ($bulan == '12') {
			$nama_bulan = 'Desember';
		}
		Template::set('nama_bulan', $nama_bulan);

		Template::set('satuan_kerja', $satuan_kerja);
		Template::set('tahun', $tahun);
		Template::set('bulan', $bulan);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kode_sts_history', $kode_sts_history);
		Template::set('status_tanggal', $status_tanggal);
		Template::render();
	}

	public function program_kerja_rekomendasi()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_rekomendasi');
		$bulan = date('m');
		$tahun = date('Y');
		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);

		$list_bulan = array(
			'01' => 'Januari', 
			'02' => 'Februari', 
			'03' => 'Maret', 
			'04' => 'April', 
			'05' => 'Mei', 
			'06' => 'Juni', 
			'07' => 'Juli', 
			'08' => 'Agustus', 
			'09' => 'September', 
			'10' => 'Oktober', 
			'11' => 'November', 
			'12' => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);

		$list_tahun = array(
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('toolbar_title', 'Rekomendasi & Tindak Lanjut Atas Monev B'.$bulan.' TA '.$tahun);
		Template::render();
	}

	public function program_kerja_rekomendasi_list()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_rekomendasi');
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');
		
		if ($bulan == '01') {
			$bulan_sebelum = '12';
			$tahun_sebelum = date('Y', strtotime('-1 year', strtotime($tahun.'-01-01')));
		} else if ($bulan == '02') {
			$bulan_sebelum = '01';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '03') {
			$bulan_sebelum = '02';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '04') {
			$bulan_sebelum = '03';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '05') {
			$bulan_sebelum = '04';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '06') {
			$bulan_sebelum = '05';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '07') {
			$bulan_sebelum = '06';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '08') {
			$bulan_sebelum = '07';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '09') {
			$bulan_sebelum = '08';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '10') {
			$bulan_sebelum = '09';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '11') {
			$bulan_sebelum = '10';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '12') {
			$bulan_sebelum = '11';
			$tahun_sebelum = $tahun;
		} else {
			$bulan_sebelum = '0';
			$tahun_sebelum = $tahun;
		}
		
		$rekomendasi = $this->pepka_program_kerja_model->get_monev_rekomendasi_tl($bulan_sebelum, $tahun_sebelum);
		Template::set('rekomendasi', $rekomendasi);

		$recent = $this->pepka_program_kerja_model->get_monev_rekomendasi_tl($bulan, $tahun);
		Template::set('recent', $recent);

		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
		Template::set('bulan_sebelum', $bulan_sebelum);
		Template::set('tahun_sebelum', $tahun_sebelum);
		Template::render();
	}

	public function program_kerja_rekomendasi_manage()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_rekomendasi');
		$bulan  = $this->input->post('bulan');
		$tahun  = $this->input->post('tahun');

		if ($bulan == '01') {
			$bulan_sebelum = '12';
			$tahun_sebelum = date('Y', strtotime('-1 year', strtotime($tahun.'-01-01')));
		} else if ($bulan == '02') {
			$bulan_sebelum = '01';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '03') {
			$bulan_sebelum = '02';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '04') {
			$bulan_sebelum = '03';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '05') {
			$bulan_sebelum = '04';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '06') {
			$bulan_sebelum = '05';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '07') {
			$bulan_sebelum = '06';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '08') {
			$bulan_sebelum = '07';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '09') {
			$bulan_sebelum = '08';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '10') {
			$bulan_sebelum = '09';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '11') {
			$bulan_sebelum = '10';
			$tahun_sebelum = $tahun;
		} else if ($bulan == '12') {
			$bulan_sebelum = '11';
			$tahun_sebelum = $tahun;
		} else {
			$bulan_sebelum = '0';
			$tahun_sebelum = $tahun;
		}
		
		$rekomendasi = $this->pepka_program_kerja_model->get_monev_rekomendasi_tl($bulan_sebelum, $tahun_sebelum);
		Template::set('rekomendasi', $rekomendasi);

		$recent = $this->pepka_program_kerja_model->get_monev_rekomendasi_tl($bulan, $tahun);
		Template::set('recent', $recent);

		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
		Template::set('bulan_sebelum', $bulan_sebelum);
		Template::set('tahun_sebelum', $tahun_sebelum);
		Template::render();
	}

	public function program_kerja_rekomendasi_save()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_rekomendasi');
		$bulan  	  = $this->input->post('bulan');
		$tahun  	  = $this->input->post('tahun');
		$tindaklanjut = $this->input->post('tindaklanjut');
		$rekomendasi  = $this->input->post('rekomendasi');

		$cek_rekomendasi = $this->pepka_program_kerja_model->get_monev_rekomendasi_tl($bulan, $tahun);
		$data = array(
			"bulan"		   => $bulan,
			"tahun"        => $tahun,
			"tindaklanjut" => $tindaklanjut,
			"rekomendasi"  => $rekomendasi,
		);

		if ($cek_rekomendasi) {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("bulan", $bulan);
			$this->db->where("tahun", $tahun);
			$hasil = $this->db->update("z_renval_monev_rekomendasi", $data);
		} else {
			$data['created_by']        = $this->auth->user_id();
			$data['created_username']  = $this->auth->user_name();
			$data['created_on']        = date('Y-m-d H:i:s', time());
			$hasil = $this->pepka_monev_rekomendasi_model->insert($data);
		}

		if ($hasil) {
			$result['status']  = 'success';
			$result['msg']     = 'Tindak lanjut dan rekomendasi berhasil disimpan';
		} else {
			$result['status']  = 'error';
			$result['msg']     = 'Tindak lanjut dan rekomendasi gagal disimpan, silahkan hubungi administrator';
		}

		die(json_encode($result));
	}

	public function program_kerja_capaian_tl()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian_tl');
		$tahun = date('Y');
		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Monev Capaian Kinerja TLHP');
		Template::render();
	}

	public function program_kerja_capaian_tl_list()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian_tl');
		$tahun         = $this->input->post('tahun');
		$action        = $this->input->post('action');
		$tanggal_awal  = date($tahun.'-01-01');
		$tanggal_akhir = date($tahun.'-12-t');
		$status        = 'ALL';
		$eselon_id     = 'ALL';
		$lhp_id 	   = 'ALL';

		$this->db->select("e.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun < 2025) {
			$this->db->where("e.kode IN ('APTIKA','IKP','PPI','SDPPI','ITJEN','SETJEN','BAKTI','BPSDM','BLSDM')");
		} else {
			$this->db->where("e.kode IN ('DJID','DJKPM','DJED','DJPRD','ITJEN','SETJEN','BAKTI','BPSDMKD','DJTPD')");
		}
		if ($eselon_id != 'ALL')
		{
			if ($eselon_id == '')
			{
				$this->db->where("c.eselon_id", '0');
			}
			else
			{
				$this->db->where("e.id", $eselon_id);
			}
		}
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$unit_kerja = $this->db->get()->result();
		Template::set('unit_kerja', $unit_kerja);

		Template::set('tahun', $tahun);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('eselon_id', $eselon_id);
		Template::set('status', $status);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('lhp_id', $lhp_id);
		Template::set('action', $action);
		Template::render();
	}

	public function program_kerja_capaian_tl_save()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian_tl');
		$id_30  	      = $this->input->post('id_30');
		$id_70  	      = $this->input->post('id_70');
		$tahun  	      = $this->input->post('tahun');
		$eselon_id_30     = $this->input->post('eselon_id_30');
		$eselon_id_70     = $this->input->post('eselon_id_70');
		$persentase_30    = $this->input->post('persentase_30');
		$persentase_70    = $this->input->post('persentase_70');
		$jumlah30         = COUNT($id_30);
		$jumlah70         = COUNT($id_70);

		if ($jumlah30 > 0) {
			for ($a=0; $a < $jumlah30; $a++) { 
				$data30 = array(
					'tahun'     		=> $tahun, 
					'eselon_id'         => $eselon_id_30[$a], 
					'persentase_target' => 30, 
					'persentase_value'  => $persentase_30[$a], 
				);

				if ($id_30[$a] != '') {
					$data30['modified_by']       = $this->auth->user_id();
					$data30['modified_username'] = $this->auth->user_name();
					$data30['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $id_30[$a]);
					$hasil = $this->db->update("z_audit_eksternal_capaian_kinerja_persen", $data30);
				} else {
					$data30['created_by']       = $this->auth->user_id();
					$data30['created_username'] = $this->auth->user_name();
					$data30['created_on']       = date('Y-m-d H:i:s', time());
					$hasil = $this->audit_eksternal_capaian_kinerja_persen_model->insert($data30);
				}
			}
		}

		if ($jumlah70 > 0) {
			for ($b=0; $b < $jumlah70; $b++) { 
				$data70 = array(
					'tahun'     		=> $tahun, 
					'eselon_id'         => $eselon_id_70[$b], 
					'persentase_target' => 70, 
					'persentase_value'  => $persentase_70[$b], 
				);

				if ($id_70[$b] != '') {
					$data70['modified_by']       = $this->auth->user_id();
					$data70['modified_username'] = $this->auth->user_name();
					$data70['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $id_70[$b]);
					$hasil = $this->db->update("z_audit_eksternal_capaian_kinerja_persen", $data70);
				} else {
					$data70['created_by']       = $this->auth->user_id();
					$data70['created_username'] = $this->auth->user_name();
					$data70['created_on']       = date('Y-m-d H:i:s', time());
					$hasil = $this->audit_eksternal_capaian_kinerja_persen_model->insert($data70);
				}
			}
		}

		if ($hasil) {
			$result['status']  = 'success';
			$result['msg']     = 'Capaian kinerja TLHP berhasil disimpan';
		} else {
			$result['status']  = 'error';
			$result['msg']     = 'Capaian kinerja TLHP gagal disimpan, silahkan hubungi administrator';
		}

		die(json_encode($result));
	}

	public function program_kerja_capaian_tl2()
	{
		$this->auth->restrict('Pepka.Monev.Program_kerja_capaian_tl2');
		if ($this->input->post('cari'))
		{
			$eselon_id     = $this->input->post('eselon_id');
			$eksternal_id  = $this->input->post('eksternal_id');
		}
		else
		{
			$eselon_id     = 'ALL';
			$eksternal_id  = '';
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal");
		$this->db->where("id", $eksternal_id);
		$lhp = $this->db->get()->row();
		if ($lhp)
		{
			$tahun = $lhp->tahun_anggaran;
		}
		else
		{
			$tahun = null;
		}

		$this->db->select("e.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$query_unit_kerja = $this->db->get()->result();
		$list_unit_kerja['ALL'] = 'Pilih Semua';
		foreach ($query_unit_kerja as $row) { if ($row->id != '') { $list_unit_kerja[$row->id] = $row->kode; } }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_lhp[''] = 'Pilih LHP';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 AND judul LIKE '%LK%' ORDER BY tahun_audit DESC")->result();
		foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
		Template::set('list_lhp', $list_lhp);

		$this->db->select("e.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($eselon_id != 'ALL')
		{
			if ($eselon_id == '')
			{
				$this->db->where("c.esselon_id", '0');
			}
			else
			{
				$this->db->where("e.id", $eselon_id);
			}
		}
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$unit_kerja = $this->db->get()->result();
		Template::set('unit_kerja', $unit_kerja);

		Template::set('lhp', $lhp);
		Template::set('tahun', $tahun);
		Template::set('eselon_id', $eselon_id);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('toolbar_title','Rekap Laporan Capaian Target 1%');
		Template::render();
	}

	public function performa_unit_kerja()
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$tahun = date('Y');
		$tipe  = 'skor';
		Template::set('tahun', $tahun);
		Template::set('tipe', $tipe);

		$list_tahun = array(
			// date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_tipe = array(
			'skor' => 'Skor',
			'realisasi' => 'Realisasi'
		);
		Template::set('list_tipe', $list_tipe);

		Template::set('toolbar_title', 'Performa Unit Kerja');
		Template::render();
	}

	public function performa_unit_kerja_parameter()
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		
		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
			date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_unit_kerja[''] = 'Pilih Unit Kerja';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND kode != 'POSTEL' ORDER BY kode")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->kode; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_kategori = array(
			''     => 'Pilih Kategori',
			'RB'   => 'RB',
			'SPIP' => 'SPIP',
			'AKIP' => 'AKIP',
		);
		Template::set('list_kategori', $list_kategori);

		$tahun = date('Y');
		Template::set('tahun', $tahun);

		Template::set('toolbar_title', 'Parameter Performa Unit Kerja Generik');
		Template::render();
	}

	public function performa_unit_kerja_parameter_get()
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$tahun     = $this->input->post('tahun');
		$eselon_id = $this->input->post('eselon_id');
		$kategori  = $this->input->post('kategori');

		$this->db->select("*", false);
		$this->db->from("z_renval_performa_generik");
		$this->db->where("tahun", $tahun);
		$this->db->where("eselon_id", $eselon_id);
		$this->db->where("kategori", $kategori);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek) {
			$result['data']   = $cek;
			$result['status'] = 'success';
		} else {
			$result['data']   = null;
			$result['status'] = 'error';
		}
		
		die(json_encode($result));
	}

	public function performa_unit_kerja_parameter_save()
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$id  	   = $this->input->post('id');
		$tahun     = $this->input->post('tahun');
		$eselon_id = $this->input->post('eselon_id');
		$kategori  = $this->input->post('kategori');
		$target    = $this->input->post('target');
		$realisasi = $this->input->post('realisasi');

		$data = array(
			"tahun"     => $tahun,
			"eselon_id" => $eselon_id,
			"kategori"  => $kategori,
			"target"    => $target,
			"realisasi" => $realisasi,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_renval_performa_generik", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->pepka_monev_performa_unit_kerja_model->insert($data);
		}
		
		if ($hasil) {
			$result['msg']    = 'Parameter berhasil disimpan';
			$result['status'] = 'success';
		} else {
			$result['msg']    = 'Parameter gagal disimpan';
			$result['status'] = 'error';
		}
		
		die(json_encode($result));
	}

	public function performa_target_realisasi_tlhp1()
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$tahun = $this->input->post('tahun');
		$tipe  = $this->input->post('tipe');
		$lhp   = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 AND judul LIKE '%LK%' AND tahun_audit = '$tahun'")->row();

		$unit_kerja = $this->audit_eksternal_model->get_unit_kerja($tahun);
		foreach ($unit_kerja as $row) {
			$result_parameter = $this->audit_eksternal_model->get_parameter_capaian_1persen($lhp->tahun_anggaran, $row->id);
			$result_nilai     = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_1persen($tahun, $row->id, $lhp->id);
			$nilai_temuan     = $result_nilai->nilai * 1;
			if ($result_parameter) {
				$nilai_anggaran            = $result_parameter->realisasi_anggaran * 1;
				$nilai_anggaran_persentase = ($nilai_anggaran * 1) / 100;
			} else {
				$nilai_anggaran            = 0;
				$nilai_anggaran_persentase = 0;
			}

			if ($nilai_temuan > 0) {
				$persentase = ($nilai_temuan / $nilai_anggaran) * 100;
			} else {
				$persentase = 0;
			}

			$persentase_global = (($persentase * 1) / 1) * 100;

			if ($persentase > 1) {
				$color_realisasi = '#e0666a';
			} else {
				$color_realisasi = '#7d8f7a';
			}

			$realisasi = round($persentase, 3);

			if ($realisasi == 0 || $realisasi < 0.1) {
				$skor = 100;
			} else if ($realisasi >= 0.1 && $realisasi < 0.2) {
				$skor = 95;
			} else if ($realisasi >= 0.2 && $realisasi < 0.3) {
				$skor = 90;
			} else if ($realisasi >= 0.3 && $realisasi < 0.4) {
				$skor = 85;
			} else if ($realisasi >= 0.4 && $realisasi < 0.5) {
				$skor = 80;
			} else if ($realisasi >= 0.5 && $realisasi < 0.6) {
				$skor = 75;
			} else if ($realisasi >= 0.6 && $realisasi < 0.7) {
				$skor = 70;
			} else if ($realisasi >= 0.7 && $realisasi < 0.8) {
				$skor = 65;
			} else if ($realisasi >= 0.8 && $realisasi < 0.9) {
				$skor = 60;
			} else if ($realisasi >= 0.9 && $realisasi < 1) {
				$skor = 55;
			} else if ($realisasi >= 1 && $realisasi < 1.1) {
				$skor = 50;
			} else if ($realisasi >= 1.1 && $realisasi < 1.2) {
				$skor = 45;
			} else if ($realisasi >= 1.2 && $realisasi < 1.3) {
				$skor = 40;
			} else if ($realisasi >= 1.3 && $realisasi < 1.4) {
				$skor = 35;
			} else if ($realisasi >= 1.4 && $realisasi < 1.5) {
				$skor = 30;
			} else if ($realisasi >= 1.5 && $realisasi < 1.6) {
				$skor = 25;
			} else if ($realisasi >= 1.6 && $realisasi < 1.7) {
				$skor = 20;
			} else if ($realisasi >= 1.7 && $realisasi < 1.8) {
				$skor = 15;
			} else if ($realisasi >= 1.8 && $realisasi < 1.9) {
				$skor = 10;
			} else if ($realisasi >= 1.9 && $realisasi < 2) {
				$skor = 5;
			} else {
				$skor = 0;
			}
			$data[] = array(
				'icon'    	        => '', 
				'unit_kerja'        => $row->kode, 
				'target'            => 1, 
				'realisasi'         => round($persentase, 3), 
				'skor'        		=> $skor, 
				'color_realisasi'   => $color_realisasi, 
			);
		}

		usort($data, function($a, $b) {
			// Bandingkan 'skor' terlebih dahulu
			if ($a['skor'] > $b['skor']) {
				return -1; // Urutan menurun untuk skor
			} elseif ($a['skor'] < $b['skor']) {
				return 1;
			} else {
				// Jika 'skor' sama, bandingkan 'realisasi'
				if ($a['realisasi'] < $b['realisasi']) {
					return -1; // Urutan menurun untuk realisasi
				} elseif ($a['realisasi'] > $b['realisasi']) {
					return 1;
				} else {
					return 0; // Jika keduanya sama, tidak ada perubahan urutan
				}
			}
		});

		Template::set('data', $data);
		Template::set('tahun', $tahun);
		Template::set('tipe', $tipe);
		Template::render();
	}

	public function performa_target_realisasi_tlhp70()
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$tahun 		   = $this->input->post('tahun');
		$tanggal_awal  = $tahun.'-01-01';
		$tanggal_akhir = $tahun.'-12-31';
		$tipe  		   = $this->input->post('tipe');
	
		$unit_kerja = $this->audit_eksternal_model->get_unit_kerja($tahun);
		foreach ($unit_kerja as $row) {
			// PARAMETER CAPAIAN KINERJA RENVAL
			$result_parameter_renval = $this->pepka_program_kerja_model->get_parameter_capaian_kinerja($tahun, $row->id, 70);

			// PARAMETER CAPAIAN KINERJA
			$result_parameter = $this->audit_eksternal_model->get_parameter_capaian_kinerja($tahun, $row->id);
			if ($result_parameter) {
				$param_jumlah = $result_parameter->belum_tl_jumlah + $result_parameter->belum_sesuai_jumlah;
				$param_nilai  = $result_parameter->belum_tl_nilai + $result_parameter->belum_sesuai_nilai;
				$target1      = $result_parameter->persentase_target * 1;
				$target2      = $result_parameter->persentase_target2 * 1;
			} else {
				$param_jumlah = 0;
				$param_nilai  = 0;
				$target1      = 0;
				$target2      = 0;
			}

			//CAPAIAN 30% LHP TAHUN SEBELUM YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
			$result_jumlah_sebelum     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sebelum($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sebelum      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sebelum($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sebelum            = $result_jumlah_sebelum->jumlah_rekomendasi;
			$nilai_sebelum             = $result_nilai_sebelum->nilai_rekomendasi;
			if ($jumlah_sebelum == 0 || $param_jumlah == 0) {
				if ($param_jumlah && $jumlah_sebelum == 0) {
					$jumlah_persentase_sebelum = 0;
				} else {
					$jumlah_persentase_sebelum = 100;
				}
			} else {
				$jumlah_persentase_sebelum = ($jumlah_sebelum / $param_jumlah) * 100;
			}
			
			if ($nilai_sebelum == 0 || $param_nilai == 0) {
				$nilai_persentase_sebelum = 0;
			} else {
				$nilai_persentase_sebelum = ($nilai_sebelum / $param_nilai) * 100;
			}

			//CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (BELUM SESUAI & BELUM DI TL)
			$result_jumlah_sesudah     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sesudah      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sesudah            = $result_jumlah_sesudah->jumlah_rekomendasi;
			$nilai_sesudah             = $result_nilai_sesudah->nilai_rekomendasi;

			//CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
			$result_jumlah_sesudah2     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah2($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sesudah2      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah2($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sesudah2            = $result_jumlah_sesudah2->jumlah_rekomendasi;
			$nilai_sesudah2             = $result_nilai_sesudah2->nilai_rekomendasi;

			$nilai_sesudah_all          = $nilai_sesudah;
			if ($jumlah_sesudah2 == 0 && $jumlah_sesudah == 0 || $jumlah_sesudah == 0) {
				$jumlah_persentase_sesudah = 100;
			} else {
				$jumlah_persentase_sesudah = ($jumlah_sesudah2 / ($jumlah_sesudah)) * 100;
			}
			
			if ($nilai_sesudah2 == 0 || $nilai_sesudah == 0) {
				$nilai_persentase_sesudah = 0;
			} else {
				$nilai_persentase_sesudah = ($nilai_sesudah2 / ($nilai_sesudah)) * 100;
			}

			if ($jumlah_persentase_sebelum > 0 && $nilai_persentase_sebelum > 0 || $jumlah_persentase_sebelum > 0 && $param_nilai > 0) {
				$persentase_all_sebelum    = (($jumlah_persentase_sebelum + $nilai_persentase_sebelum) / 2);
			} else {
				if ($jumlah_persentase_sebelum == 0)  {
					$persentase_all_sebelum    = $nilai_persentase_sebelum;
				} else {
					$persentase_all_sebelum    = $jumlah_persentase_sebelum;
				}
			}

			if ($tahun >= date('Y')) {
				if ($jumlah_persentase_sesudah > 0 && $nilai_persentase_sesudah > 0 || $jumlah_persentase_sesudah > 0 && $nilai_sesudah_all > 0) {
					$persentase_all_sesudah    = (($jumlah_persentase_sesudah + $nilai_persentase_sesudah) / 2);
				} else {
					if ($jumlah_persentase_sesudah == 0) {
						$persentase_all_sesudah    = $nilai_persentase_sesudah;
					} else {
						$persentase_all_sesudah    = $jumlah_persentase_sesudah;
					}
				}

				$skor 	   = round($persentase_all_sesudah, 3);
				$realisasi = round($persentase_all_sesudah, 3);
			} else {
				if ($result_parameter_renval) {
					$persentase_all_sesudah    = $result_parameter_renval->persentase_value;
				} else {
					$persentase_all_sesudah    = 0;
				}

				$skor 	   = $persentase_all_sesudah;
				$realisasi = $persentase_all_sesudah;
			}

			if ($persentase_all_sesudah < $target2) {
				$color_realisasi = '#e0666a';
			} else {
				$color_realisasi = '#7d8f7a';
			}

			$data[] = array(
				'icon'    	        => '', 
				'unit_kerja'        => $row->kode, 
				'target'            => $target2, 
				'realisasi'         => $realisasi, 
				'skor'        		=> $skor, 
				'color_realisasi'   => $color_realisasi, 
			);
		}

		usort($data, function($a, $b) {
			// Bandingkan 'skor' terlebih dahulu
			if ($a['skor'] > $b['skor']) {
				return -1; // Urutan menurun untuk skor
			} elseif ($a['skor'] < $b['skor']) {
				return 1;
			} else {
				// Jika 'skor' sama, bandingkan 'realisasi'
				if ($a['realisasi'] < $b['realisasi']) {
					return -1; // Urutan menurun untuk realisasi
				} elseif ($a['realisasi'] > $b['realisasi']) {
					return 1;
				} else {
					return 0; // Jika keduanya sama, tidak ada perubahan urutan
				}
			}
		});

		Template::set('data', $data);
		Template::set('tahun', $tahun);
		Template::set('tipe', $tipe);
		Template::render();
	}

	public function performa_target_realisasi_tlhp30()
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$tahun 		   = $this->input->post('tahun');
		$tanggal_awal  = $tahun.'-01-01';
		$tanggal_akhir = $tahun.'-12-31';
		$tipe  		   = $this->input->post('tipe');
		
		$unit_kerja = $this->audit_eksternal_model->get_unit_kerja($tahun);
		foreach ($unit_kerja as $row) {
			// PARAMETER CAPAIAN KINERJA RENVAL
			$result_parameter_renval = $this->pepka_program_kerja_model->get_parameter_capaian_kinerja($tahun, $row->id, 30);

			// PARAMETER CAPAIAN KINERJA
			$result_parameter = $this->audit_eksternal_model->get_parameter_capaian_kinerja($tahun, $row->id);
			if ($result_parameter) {
				$param_jumlah = $result_parameter->belum_tl_jumlah + $result_parameter->belum_sesuai_jumlah;
				$param_nilai  = $result_parameter->belum_tl_nilai + $result_parameter->belum_sesuai_nilai;
				$target1      = $result_parameter->persentase_target * 1;
				$target2      = $result_parameter->persentase_target2 * 1;
			} else {
				$param_jumlah = 0;
				$param_nilai  = 0;
				$target1      = 0;
				$target2      = 0;
			}

			//CAPAIAN 30% LHP TAHUN SEBELUM YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
			$result_jumlah_sebelum     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sebelum($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sebelum      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sebelum($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sebelum            = $result_jumlah_sebelum->jumlah_rekomendasi;
			$nilai_sebelum             = $result_nilai_sebelum->nilai_rekomendasi;
			if ($jumlah_sebelum == 0 || $param_jumlah == 0) {
				if ($param_jumlah && $jumlah_sebelum == 0) {
					$jumlah_persentase_sebelum = 0;
				} else {
					$jumlah_persentase_sebelum = 100;
				}
			} else {
				$jumlah_persentase_sebelum = ($jumlah_sebelum / $param_jumlah) * 100;
			}
			
			if ($nilai_sebelum == 0 || $param_nilai == 0) {
				$nilai_persentase_sebelum = 0;
			} else {
				$nilai_persentase_sebelum = ($nilai_sebelum / $param_nilai) * 100;
			}

			//CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (BELUM SESUAI & BELUM DI TL)
			$result_jumlah_sesudah     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sesudah      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sesudah            = $result_jumlah_sesudah->jumlah_rekomendasi;
			$nilai_sesudah             = $result_nilai_sesudah->nilai_rekomendasi;

			//CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
			$result_jumlah_sesudah2     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah2($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sesudah2      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah2($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sesudah2            = $result_jumlah_sesudah2->jumlah_rekomendasi;
			$nilai_sesudah2             = $result_nilai_sesudah2->nilai_rekomendasi;

			$nilai_sesudah_all          = $nilai_sesudah;
			if ($jumlah_sesudah2 == 0 && $jumlah_sesudah == 0 || $jumlah_sesudah == 0) {
				$jumlah_persentase_sesudah = 100;
			} else {
				$jumlah_persentase_sesudah = ($jumlah_sesudah2 / ($jumlah_sesudah)) * 100;
			}
			
			if ($nilai_sesudah2 == 0 || $nilai_sesudah == 0) {
				$nilai_persentase_sesudah = 0;
			} else {
				$nilai_persentase_sesudah = ($nilai_sesudah2 / ($nilai_sesudah)) * 100;
			}

			if ($tahun > date('Y')) {
				if ($jumlah_persentase_sebelum > 0 && $nilai_persentase_sebelum > 0 || $jumlah_persentase_sebelum > 0 && $param_nilai > 0) {
					$persentase_all_sebelum    = (($jumlah_persentase_sebelum + $nilai_persentase_sebelum) / 2);
				} else {
					if ($jumlah_persentase_sebelum == 0)  {
						$persentase_all_sebelum    = $nilai_persentase_sebelum;
					} else {
						$persentase_all_sebelum    = $jumlah_persentase_sebelum;
					}
				}

				$skor 	   = round($persentase_all_sebelum, 3);
				$realisasi = round($persentase_all_sebelum, 3);
			} else {
				if ($result_parameter_renval) {
					$persentase_all_sebelum    = $result_parameter_renval->persentase_value;
				} else {
					$persentase_all_sebelum    = 0;
				}

				$skor 	   = $persentase_all_sebelum;
				$realisasi = $persentase_all_sebelum;
			}

			if ($jumlah_persentase_sesudah > 0 && $nilai_persentase_sesudah > 0 || $jumlah_persentase_sesudah > 0 && $nilai_sesudah_all > 0) {
				$persentase_all_sesudah    = (($jumlah_persentase_sesudah + $nilai_persentase_sesudah) / 2);
			} else {
				if ($jumlah_persentase_sesudah == 0) {
					$persentase_all_sesudah    = $nilai_persentase_sesudah;
				} else {
					$persentase_all_sesudah    = $jumlah_persentase_sesudah;
				}
			}

			if ($persentase_all_sebelum < $target1) {
				$color_realisasi = '#e0666a';
			} else {
				$color_realisasi = '#7d8f7a';
			}

			$data[] = array(
				'icon'    	        => '', 
				'unit_kerja'        => $row->kode, 
				'target'            => $target1, 
				'realisasi'         => $realisasi, 
				'skor'        		=> $skor, 
				'color_realisasi'   => $color_realisasi, 
			);
		}

		usort($data, function($a, $b) {
			// Bandingkan 'skor' terlebih dahulu
			if ($a['skor'] > $b['skor']) {
				return -1; // Urutan menurun untuk skor
			} elseif ($a['skor'] < $b['skor']) {
				return 1;
			} else {
				// Jika 'skor' sama, bandingkan 'realisasi'
				if ($a['realisasi'] < $b['realisasi']) {
					return -1; // Urutan menurun untuk realisasi
				} elseif ($a['realisasi'] > $b['realisasi']) {
					return 1;
				} else {
					return 0; // Jika keduanya sama, tidak ada perubahan urutan
				}
			}
		});

		Template::set('data', $data);
		Template::set('tahun', $tahun);
		Template::set('tipe', $tipe);
		Template::render();
	}

	public function performa_target_realisasi_generik()
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$tahun    = $this->input->post('tahun');
		$kategori = $this->input->post('kategori');
		$tipe  	  = $this->input->post('tipe');

		$unit_kerja = $this->audit_eksternal_model->get_unit_kerja($tahun);
		foreach ($unit_kerja as $row) {
			$this->db->select("*", false);
			$this->db->from("z_renval_performa_generik");
			$this->db->where("kategori", $kategori);
			$this->db->where("eselon_id", $row->id);
			$this->db->where("tahun", $tahun);
			$this->db->where("deleted", 0);
			$param = $this->db->get()->row();
			if ($param) {
				if ($kategori == 'SPIP') {
					$skor = $param->realisasi * 20;
				} else {
					$skor = $param->realisasi;
				}
	
				if ($param->realisasi >= $param->target) {
					$color_realisasi = '#7d8f7a';
				} else {
					$color_realisasi = '#e0666a';
				}
	
				$data[] = array(
					'icon'    	        => '', 
					'unit_kerja'        => $row->kode, 
					'target'            => $param->target, 
					'realisasi'         => $param->realisasi, 
					'skor'        		=> $skor, 
					'color_realisasi'   => $color_realisasi, 
				);
			}
		}

		usort($data, function($a, $b) {
			// Bandingkan 'skor' terlebih dahulu
			if ($a['skor'] > $b['skor']) {
				return -1; // Urutan menurun untuk skor
			} elseif ($a['skor'] < $b['skor']) {
				return 1;
			} else {
				// Jika 'skor' sama, bandingkan 'realisasi'
				if ($a['realisasi'] < $b['realisasi']) {
					return -1; // Urutan menurun untuk realisasi
				} elseif ($a['realisasi'] > $b['realisasi']) {
					return 1;
				} else {
					return 0; // Jika keduanya sama, tidak ada perubahan urutan
				}
			}
		});

		Template::set('data', $data);
		Template::set('tahun', $tahun);
		Template::set('tipe', $tipe);
		Template::render();
	}

	public function performa_target_realisasi_rank()
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$tahun    = $this->input->post('tahun');

		$unit_kerja = $this->audit_eksternal_model->get_unit_kerja($tahun);
		foreach ($unit_kerja as $row) {
			if ($tahun == 2024) {
				if ($row->id == 6) {
					// APTIKA
					$total_skor = 72.72;
				} else if ($row->id == 7) {
					// IKP
					$total_skor = 85.21;
				} else if ($row->id == 8) {
					// PPI
					$total_skor = 84.26;
				} else if ($row->id == 9) {
					// SDPPI
					$total_skor = 80.51;
				} else if ($row->id == 10) {
					// ITJEN
					$total_skor = 87.15;
				} else if ($row->id == 11) {
					// SETJEN
					$total_skor = 73.98;
				} else if ($row->id == 60) {
					// BAKTI
					$total_skor = 60.02;
				} else if ($row->id == 95) {
					// BPSDM
					$total_skor = 84.97;
				}
			} else {
				$skor1 = $this->skor_tlhp1($tahun, $row->id);
				$skor2 = $this->skor_tlhp70($tahun, $row->id);
				$skor3 = $this->skor_tlhp30($tahun, $row->id);
				$skor4 = $this->skor_generik($tahun, $row->id, 'RB');
				$skor5 = $this->skor_generik($tahun, $row->id, 'SPIP');
				$skor6 = $this->skor_generik($tahun, $row->id, 'AKIP');
				$total_skor = ($skor1 + $skor2 + $skor3 + $skor4 + $skor5 + $skor6) / 6;
			}


			$data[] = array(
				'icon'    	        => '', 
				'unit_kerja'        => $row->kode, 
				'skor'        		=> round($total_skor, 2), 
			);
		}

		usort($data, function($a, $b) {
			return $b['skor'] <=> $a['skor']; // Menggunakan operator spaceship untuk perbandingan numerik
		});

		Template::set('data', $data);
		Template::set('tahun', $tahun);
		Template::render();
	}

	public function skor_tlhp1($tahun, $eselon_id)
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$lhp   = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 AND judul LIKE '%LK%' AND tahun_anggaran = '$tahun'")->row();

		$this->db->select("id, kode", false);
		$this->db->from("z_manajemen_auditee");
		$this->db->where("id", $eselon_id);
		$this->db->where("deleted", 0);
		$unit_kerja = $this->db->get()->result();
		foreach ($unit_kerja as $row) {
			$result_parameter = $this->audit_eksternal_model->get_parameter_capaian_1persen($tahun, $row->id);
			$result_nilai     = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_1persen($tahun, $row->id, $lhp->id);
			$nilai_temuan     = $result_nilai->nilai * 1;
			if ($result_parameter) {
				$nilai_anggaran            = $result_parameter->realisasi_anggaran * 1;
				$nilai_anggaran_persentase = ($nilai_anggaran * 1) / 100;
			} else {
				$nilai_anggaran            = 0;
				$nilai_anggaran_persentase = 0;
			}

			if ($nilai_temuan > 0) {
				$persentase = ($nilai_temuan / $nilai_anggaran) * 100;
			} else {
				$persentase = 0;
			}

			$persentase_global = (($persentase * 1) / 1) * 100;

			if ($persentase > 1) {
				$color_realisasi = '#e0666a';
			} else {
				$color_realisasi = '#7d8f7a';
			}

			$realisasi = round($persentase, 3);

			if ($realisasi == 0 || $realisasi < 0.1) {
				$skor = 100;
			} else if ($realisasi >= 0.1 && $realisasi < 0.2) {
				$skor = 95;
			} else if ($realisasi >= 0.2 && $realisasi < 0.3) {
				$skor = 90;
			} else if ($realisasi >= 0.3 && $realisasi < 0.4) {
				$skor = 85;
			} else if ($realisasi >= 0.4 && $realisasi < 0.5) {
				$skor = 80;
			} else if ($realisasi >= 0.5 && $realisasi < 0.6) {
				$skor = 75;
			} else if ($realisasi >= 0.6 && $realisasi < 0.7) {
				$skor = 70;
			} else if ($realisasi >= 0.7 && $realisasi < 0.8) {
				$skor = 65;
			} else if ($realisasi >= 0.8 && $realisasi < 0.9) {
				$skor = 60;
			} else if ($realisasi >= 0.9 && $realisasi < 1) {
				$skor = 55;
			} else if ($realisasi >= 1 && $realisasi < 1.1) {
				$skor = 50;
			} else if ($realisasi >= 1.1 && $realisasi < 1.2) {
				$skor = 45;
			} else if ($realisasi >= 1.2 && $realisasi < 1.3) {
				$skor = 40;
			} else if ($realisasi >= 1.3 && $realisasi < 1.4) {
				$skor = 35;
			} else if ($realisasi >= 1.4 && $realisasi < 1.5) {
				$skor = 30;
			} else if ($realisasi >= 1.5 && $realisasi < 1.6) {
				$skor = 25;
			} else if ($realisasi >= 1.6 && $realisasi < 1.7) {
				$skor = 20;
			} else if ($realisasi >= 1.7 && $realisasi < 1.8) {
				$skor = 15;
			} else if ($realisasi >= 1.8 && $realisasi < 1.9) {
				$skor = 10;
			} else if ($realisasi >= 1.9 && $realisasi < 2) {
				$skor = 5;
			} else {
				$skor = 0;
			}
		}

		return $skor;
	}

	public function skor_tlhp70($tahun, $eselon_id)
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$tanggal_awal  = $tahun.'-01-01';
		$tanggal_akhir = $tahun.'-12-31';
		
		$this->db->select("id, kode", false);
		$this->db->from("z_manajemen_auditee");
		$this->db->where("id", $eselon_id);
		$this->db->where("deleted", 0);
		$unit_kerja = $this->db->get()->result();
		foreach ($unit_kerja as $row) {
			// PARAMETER CAPAIAN KINERJA RENVAL
			$result_parameter_renval = $this->pepka_program_kerja_model->get_parameter_capaian_kinerja($tahun, $row->id, 70);

			// PARAMETER CAPAIAN KINERJA
			$result_parameter = $this->audit_eksternal_model->get_parameter_capaian_kinerja($tahun, $row->id);
			if ($result_parameter) {
				$param_jumlah = $result_parameter->belum_tl_jumlah + $result_parameter->belum_sesuai_jumlah;
				$param_nilai  = $result_parameter->belum_tl_nilai + $result_parameter->belum_sesuai_nilai;
				$target1      = $result_parameter->persentase_target * 1;
				$target2      = $result_parameter->persentase_target2 * 1;
			} else {
				$param_jumlah = 0;
				$param_nilai  = 0;
				$target1      = 0;
				$target2      = 0;
			}

			//CAPAIAN 30% LHP TAHUN SEBELUM YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
			$result_jumlah_sebelum     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sebelum($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sebelum      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sebelum($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sebelum            = $result_jumlah_sebelum->jumlah_rekomendasi;
			$nilai_sebelum             = $result_nilai_sebelum->nilai_rekomendasi;
			if ($jumlah_sebelum == 0 || $param_jumlah == 0) {
				if ($param_jumlah && $jumlah_sebelum == 0) {
					$jumlah_persentase_sebelum = 0;
				} else {
					$jumlah_persentase_sebelum = 100;
				}
			} else {
				$jumlah_persentase_sebelum = ($jumlah_sebelum / $param_jumlah) * 100;
			}
			
			if ($nilai_sebelum == 0 || $param_nilai == 0) {
				$nilai_persentase_sebelum = 0;
			} else {
				$nilai_persentase_sebelum = ($nilai_sebelum / $param_nilai) * 100;
			}

			//CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (BELUM SESUAI & BELUM DI TL)
			$result_jumlah_sesudah     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sesudah      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sesudah            = $result_jumlah_sesudah->jumlah_rekomendasi;
			$nilai_sesudah             = $result_nilai_sesudah->nilai_rekomendasi;

			//CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
			$result_jumlah_sesudah2     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah2($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sesudah2      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah2($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sesudah2            = $result_jumlah_sesudah2->jumlah_rekomendasi;
			$nilai_sesudah2             = $result_nilai_sesudah2->nilai_rekomendasi;

			$nilai_sesudah_all          = $nilai_sesudah;
			if ($jumlah_sesudah2 == 0 && $jumlah_sesudah == 0 || $jumlah_sesudah == 0) {
				$jumlah_persentase_sesudah = 100;
			} else {
				$jumlah_persentase_sesudah = ($jumlah_sesudah2 / ($jumlah_sesudah)) * 100;
			}
			
			if ($nilai_sesudah2 == 0 || $nilai_sesudah == 0) {
				$nilai_persentase_sesudah = 0;
			} else {
				$nilai_persentase_sesudah = ($nilai_sesudah2 / ($nilai_sesudah)) * 100;
			}

			if ($jumlah_persentase_sebelum > 0 && $nilai_persentase_sebelum > 0 || $jumlah_persentase_sebelum > 0 && $param_nilai > 0) {
				$persentase_all_sebelum    = (($jumlah_persentase_sebelum + $nilai_persentase_sebelum) / 2);
			} else {
				if ($jumlah_persentase_sebelum == 0)  {
					$persentase_all_sebelum    = $nilai_persentase_sebelum;
				} else {
					$persentase_all_sebelum    = $jumlah_persentase_sebelum;
				}
			}

			if ($tahun >= date('Y')) {
				if ($jumlah_persentase_sesudah > 0 && $nilai_persentase_sesudah > 0 || $jumlah_persentase_sesudah > 0 && $nilai_sesudah_all > 0) {
					$persentase_all_sesudah    = (($jumlah_persentase_sesudah + $nilai_persentase_sesudah) / 2);
				} else {
					if ($jumlah_persentase_sesudah == 0) {
						$persentase_all_sesudah    = $nilai_persentase_sesudah;
					} else {
						$persentase_all_sesudah    = $jumlah_persentase_sesudah;
					}
				}

				$skor = $persentase_all_sesudah;
			} else {
				if ($result_parameter_renval) {
					$persentase_all_sesudah    = $result_parameter_renval->persentase_value;
				} else {
					$persentase_all_sesudah    = 0;
				}

				$skor = $persentase_all_sesudah;
			}

			if ($persentase_all_sesudah < $target2) {
				$color_realisasi = '#e0666a';
			} else {
				$color_realisasi = '#7d8f7a';
			}
		}

		return $skor;
	}

	public function skor_tlhp30($tahun, $eselon_id)
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');
		$tanggal_awal  = $tahun.'-01-01';
		$tanggal_akhir = $tahun.'-12-31';
		
		$this->db->select("id, kode", false);
		$this->db->from("z_manajemen_auditee");
		$this->db->where("id", $eselon_id);
		$this->db->where("deleted", 0);
		$unit_kerja = $this->db->get()->result();
		foreach ($unit_kerja as $row) {
			// PARAMETER CAPAIAN KINERJA RENVAL
			$result_parameter_renval = $this->pepka_program_kerja_model->get_parameter_capaian_kinerja($tahun, $row->id, 30);

			// PARAMETER CAPAIAN KINERJA
			$result_parameter = $this->audit_eksternal_model->get_parameter_capaian_kinerja($tahun, $row->id);
			if ($result_parameter) {
				$param_jumlah = $result_parameter->belum_tl_jumlah + $result_parameter->belum_sesuai_jumlah;
				$param_nilai  = $result_parameter->belum_tl_nilai + $result_parameter->belum_sesuai_nilai;
				$target1      = $result_parameter->persentase_target * 1;
				$target2      = $result_parameter->persentase_target2 * 1;
			} else {
				$param_jumlah = 0;
				$param_nilai  = 0;
				$target1      = 0;
				$target2      = 0;
			}

			//CAPAIAN 30% LHP TAHUN SEBELUM YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
			$result_jumlah_sebelum     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sebelum($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sebelum      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sebelum($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sebelum            = $result_jumlah_sebelum->jumlah_rekomendasi;
			$nilai_sebelum             = $result_nilai_sebelum->nilai_rekomendasi;
			if ($jumlah_sebelum == 0 || $param_jumlah == 0) {
				if ($param_jumlah && $jumlah_sebelum == 0) {
					$jumlah_persentase_sebelum = 0;
				} else {
					$jumlah_persentase_sebelum = 100;
				}
			} else {
				$jumlah_persentase_sebelum = ($jumlah_sebelum / $param_jumlah) * 100;
			}
			
			if ($nilai_sebelum == 0 || $param_nilai == 0) {
				$nilai_persentase_sebelum = 0;
			} else {
				$nilai_persentase_sebelum = ($nilai_sebelum / $param_nilai) * 100;
			}

			//CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (BELUM SESUAI & BELUM DI TL)
			$result_jumlah_sesudah     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sesudah      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sesudah            = $result_jumlah_sesudah->jumlah_rekomendasi;
			$nilai_sesudah             = $result_nilai_sesudah->nilai_rekomendasi;

			//CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
			$result_jumlah_sesudah2     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah2($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$result_nilai_sesudah2      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah2($tahun, $row->id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', null, null);
			$jumlah_sesudah2            = $result_jumlah_sesudah2->jumlah_rekomendasi;
			$nilai_sesudah2             = $result_nilai_sesudah2->nilai_rekomendasi;

			$nilai_sesudah_all          = $nilai_sesudah;
			if ($jumlah_sesudah2 == 0 && $jumlah_sesudah == 0 || $jumlah_sesudah == 0) {
				$jumlah_persentase_sesudah = 100;
			} else {
				$jumlah_persentase_sesudah = ($jumlah_sesudah2 / ($jumlah_sesudah)) * 100;
			}
			
			if ($nilai_sesudah2 == 0 || $nilai_sesudah == 0) {
				$nilai_persentase_sesudah = 0;
			} else {
				$nilai_persentase_sesudah = ($nilai_sesudah2 / ($nilai_sesudah)) * 100;
			}

			if ($tahun > date('Y')) {
				if ($jumlah_persentase_sebelum > 0 && $nilai_persentase_sebelum > 0 || $jumlah_persentase_sebelum > 0 && $param_nilai > 0) {
					$persentase_all_sebelum    = (($jumlah_persentase_sebelum + $nilai_persentase_sebelum) / 2);
				} else {
					if ($jumlah_persentase_sebelum == 0)  {
						$persentase_all_sebelum    = $nilai_persentase_sebelum;
					} else {
						$persentase_all_sebelum    = $jumlah_persentase_sebelum;
					}
				}

				$skor = $persentase_all_sebelum;
			} else {
				if ($result_parameter_renval) {
					$persentase_all_sebelum    = $result_parameter_renval->persentase_value;
				} else {
					$persentase_all_sebelum    = 0;
				}

				$skor 	   = $persentase_all_sebelum;
			}

			if ($jumlah_persentase_sesudah > 0 && $nilai_persentase_sesudah > 0 || $jumlah_persentase_sesudah > 0 && $nilai_sesudah_all > 0) {
				$persentase_all_sesudah    = (($jumlah_persentase_sesudah + $nilai_persentase_sesudah) / 2);
			} else {
				if ($jumlah_persentase_sesudah == 0) {
					$persentase_all_sesudah    = $nilai_persentase_sesudah;
				} else {
					$persentase_all_sesudah    = $jumlah_persentase_sesudah;
				}
			}

			if ($persentase_all_sebelum < $target1) {
				$color_realisasi = '#e0666a';
			} else {
				$color_realisasi = '#7d8f7a';
			}
		}

		return $skor;
	}

	public function skor_generik($tahun, $eselon_id, $kategori)
	{
		$this->auth->restrict('Pepka.Monev.Performa_unit_kerja');

		$this->db->select("id, kode", false);
		$this->db->from("z_manajemen_auditee");
		$this->db->where("id", $eselon_id);
		$this->db->where("deleted", 0);
		$unit_kerja = $this->db->get()->result();
		foreach ($unit_kerja as $row) {
			$this->db->select("*", false);
			$this->db->from("z_renval_performa_generik");
			$this->db->where("kategori", $kategori);
			$this->db->where("eselon_id", $row->id);
			$this->db->where("tahun", $tahun);
			$this->db->where("deleted", 0);
			$param = $this->db->get()->row();
			if ($param) {
				if ($kategori == 'SPIP') {
					$skor = $param->realisasi * 20;
				} else {
					$skor = $param->realisasi;
				}
	
				if ($param->realisasi >= $param->target) {
					$color_realisasi = '#7d8f7a';
				} else {
					$color_realisasi = '#e0666a';
				}
			} else {
				$skor = 0;
			}
		}

		return $skor;
	}
}	