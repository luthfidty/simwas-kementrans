<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Manajemen extends Cms_Controller {

	var $module_path = '/pepka';
	var $controller_path = '/manajemen';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('pepka_program_kerja_model', null, true);
		$this->load->model('audit/audit_internal_plan_model', null, true);
		$this->load->model('audit/audit_internal_plan_auditor_model', null, true);
		$this->load->model('audit/audit_internal_plan_submission_model', null, true);
		$this->load->model('audit/audit_internal_plan_model', null, true);
		$this->load->model('audit/audit_internal_plan_log_model', null, true);
		$this->load->model('audit/audit_internal_surat_tugas_model', null, true);
		$this->load->model('audit/audit_internal_plan_setting_model', null, true);
	}

	public function program_kerja() 
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');

		// $tahun = '2025';
		$tahun = date('Y');
		Template::set('tahun', $tahun);

		// Revisi Ke
		$date  = date('Y-m-d');
		$bulan = date('n', strtotime($date));
		if ($bulan >= 1 && $bulan <= 3) {
			$revisi_ke = 1; // Triwulan 1 (Januari - Maret)
		} elseif ($bulan >= 4 && $bulan <= 6) {
			$revisi_ke = 2; // Triwulan 2 (April - Juni)
		} elseif ($bulan >= 7 && $bulan <= 9) {
			$revisi_ke = 3; // Triwulan 3 (Juli - September)
		} elseif ($bulan >= 10 && $bulan <= 12) {
			$revisi_ke = 4; // Triwulan 4 (Oktober - Desember)
		} else {
			$revisi_ke = 0;
		}
		Template::set('revisi_ke', $revisi_ke);

		$list_pelaksana['ALL'] = 'Semua Satuan Kerja';
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 35 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 5)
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

		$list_pelaksana2[''] = 'Pilih Satuan Kerja';
		$query_pelaksana2 = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana2 as $row) { $list_pelaksana2[$row->id] = $row->nama; }
		Template::set('list_pelaksana2', $list_pelaksana2);

		$list_tim_kerja['ALL'] = 'Semua Tim Kerja';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND id != 10 ORDER BY urutan ASC")->result();
		foreach ($query as $row) { $list_tim_kerja[$row->id] = $row->nama; }
		Template::set('list_tim_kerja', $list_tim_kerja);

		$list_tipe['ALL'] = 'Semua Tipe Penugasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_tahun = array(
			// 'ALL' => 'Semua Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$kode_sts_history = $this->get_status_history_recent($tahun);
		if ($kode_sts_history == '') { $kode_sts_history = 'ALL'; }
		$list_program['ALL'] = 'Semua Program';
		$query_program = $this->db->query("SELECT * FROM z_anggaran_uraian WHERE tahun = '$tahun' AND kode_sts_history = '$kode_sts_history' GROUP BY kode_program ORDER BY kode_program")->result();
		foreach ($query_program as $row) { $list_program[$row->kode_program] = $row->kode_program.' - '.$row->uraian_program; }
		Template::set('list_program', $list_program);

		$list_kegiatan = array('ALL' => 'Semua Kegiatan');
		Template::set('list_kegiatan', $list_kegiatan);

		$list_output = array('ALL' => 'Semua KRO');
		Template::set('list_output', $list_output);

		$list_suboutput = array('ALL' => 'Semua RO');
		Template::set('list_suboutput', $list_suboutput);

		$list_komponen = array('ALL' => 'Semua Komponen');
		Template::set('list_komponen', $list_komponen);

		$list_subkomponen = array('ALL' => 'Semua Sub Komponen');
		Template::set('list_subkomponen', $list_subkomponen);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$this->db->where("deleted", 0);
		$user = $this->db->get()->row();
		Template::set('user',$user);

		if ($user->inspektorat_id == 1) {
			$kategori = 'PKPP';
			$list_kategori = array(
				'PKPT' => 'PKPT',
				'PKPP' => 'PKPP',
			);
		} else {
			$kategori = 'PKPT';
			$list_kategori = array(
				'PKPT' => 'PKPT',
			);
		}
		Template::set('kategori', $kategori);
		Template::set('list_kategori', $list_kategori);

		$list_realisasi = array(
			'ALL' => 'Pilih Semua',
			'0'   => 'Belum Terealisasi',
			'1'   => 'Sudah Terealisasi',
		);
		Template::set('list_realisasi', $list_realisasi);

		Template::set('kode_sts_history', $kode_sts_history);
		Template::set('toolbar_title','Perencanaan Program Kerja Tahunan');
		Template::render('wide_simwas');
	}

	public function program_kerja_list() 
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$pelaksana_id        = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$tipe_id             = $this->input->post('tipe_id');
		$tahun             	 = $this->input->post('tahun');
		$tanggal             = $this->input->post('tanggal');
		$exTanggal           = explode(' - ', $tanggal);
		$tanggal_awal        = date('Y-m-d', strtotime($exTanggal[0]));
		$tanggal_akhir       = date('Y-m-d', strtotime($exTanggal[1]));
		$search_value        = $this->input->post('search_value');
		$program        	 = $this->input->post('program');
		$kegiatan        	 = $this->input->post('kegiatan');
		$output        		 = $this->input->post('output');
		$suboutput        	 = $this->input->post('suboutput');
		$komponen        	 = $this->input->post('komponen');
		$subkomponen         = $this->input->post('subkomponen');
		$periode_revisi      = $this->input->post('periode_revisi');
		$realisasi           = $this->input->post('realisasi');
		if ($periode_revisi == '') { $periode_revisi = 'ALL'; }

		$result = $this->pepka_program_kerja_model->get_list_program_kerja($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $tahun, $program, $kegiatan, $output, $suboutput, $komponen, $subkomponen, $periode_revisi);
		$cek_periode_revisi = $this->pepka_program_kerja_model->cek_list_program_kerja_setting(date('Y-m-d'));

		$kode_sts_history = $this->get_status_history_recent($tahun);
		Template::set('kode_sts_history',$kode_sts_history);

		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('pelaksana_bidang_id',$pelaksana_bidang_id);
		Template::set('tipe_id',$tipe_id);
		Template::set('tahun',$tahun);
		Template::set('tanggal_awal',$tanggal_awal);
		Template::set('tanggal_akhir',$tanggal_akhir);
		Template::set('periode_revisi',$periode_revisi);
		Template::set('realisasi',$realisasi);
		Template::set('result',$result);
		Template::set('cek_periode_revisi',$cek_periode_revisi);
		Template::render();
	}

	public function program_kerja_list_excel() 
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$pelaksana_id        = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$tipe_id             = $this->input->post('tipe_id');
		$tahun             	 = $this->input->post('tahun');
		$tanggal             = $this->input->post('tanggal');
		$exTanggal           = explode(' - ', $tanggal);
		$tanggal_awal        = date('Y-m-d', strtotime($exTanggal[0]));
		$tanggal_akhir       = date('Y-m-d', strtotime($exTanggal[1]));
		$search_value        = $this->input->post('search_value');
		$program        	 = $this->input->post('program');
		$kegiatan        	 = $this->input->post('kegiatan');
		$output        		 = $this->input->post('output');
		$suboutput        	 = $this->input->post('suboutput');
		$komponen        	 = $this->input->post('komponen');
		$subkomponen         = $this->input->post('subkomponen');
		$periode_revisi      = $this->input->post('periode_revisi');
		$realisasi           = $this->input->post('realisasi');
		if ($periode_revisi == '') { $periode_revisi = 'ALL'; }

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $tahun, $tanggal_awal, $tanggal_akhir, $program, $kegiatan, $output, $suboutput, $komponen, $subkomponen, $periode_revisi, $realisasi);

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
	    // Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;
	    // Settingan awal fil excel

		$excel->getActiveSheet()->setCellValue('A1','PROGRAM KERJA PENDUKUNG PENGAWASAN (PKPP) INSPEKTORAT JENDERAL KEMENTRANS TAHUN ANGGARAN '.$tahun);
		$excel->getActiveSheet()->mergeCells('A1:P1');

		$excel->getActiveSheet()->setCellValue('A2','NO');
		$excel->getActiveSheet()->setCellValue('B2','INDIKATOR PK');
		$excel->getActiveSheet()->setCellValue('C2','RISIKO');
		$excel->getActiveSheet()->setCellValue('D2','RINCIAN OUTPUT');
		$excel->getActiveSheet()->setCellValue('E2','INDIKATOR RO');
		$excel->getActiveSheet()->setCellValue('F2','DETAIL RO/KOMPONEN');
		$excel->getActiveSheet()->setCellValue('G2','SUB DETAIL RO/SUB KOMPONEN');
		$excel->getActiveSheet()->setCellValue('H2','OUTPUT/PRODUK/HASIL');
		$excel->getActiveSheet()->setCellValue('I2','RINCIAN/TAHAPAN');
		$excel->getActiveSheet()->setCellValue('J2','TUJUAN');
		$excel->getActiveSheet()->setCellValue('K2','JENIS KEGIATAN');
		$excel->getActiveSheet()->setCellValue('L2','PENANGGUNG JAWAB');
		$excel->getActiveSheet()->setCellValue('M2','PEMBAHAS/PESERTA/TIM');
		$excel->getActiveSheet()->setCellValue('N2','ANGGARAN');
		$excel->getActiveSheet()->setCellValue('O2','RMP (RENCANA MULAI PENUGASAN)');
		$excel->getActiveSheet()->setCellValue('P2','RPL (RENCANA PENERBITAN LAPORAN)');

		$excel->getActiveSheet()->setCellValue('A3','(1)');
		$excel->getActiveSheet()->setCellValue('B3','(2)');
		$excel->getActiveSheet()->setCellValue('C3','(3)');
		$excel->getActiveSheet()->setCellValue('D3','(4)');
		$excel->getActiveSheet()->setCellValue('E3','(5)');
		$excel->getActiveSheet()->setCellValue('F3','(6)');
		$excel->getActiveSheet()->setCellValue('G3','(7)');
		$excel->getActiveSheet()->setCellValue('H3','(8)');
		$excel->getActiveSheet()->setCellValue('I3','(9)');
		$excel->getActiveSheet()->setCellValue('J3','(10)');
		$excel->getActiveSheet()->setCellValue('K3','(11)');
		$excel->getActiveSheet()->setCellValue('L3','(12)');
		$excel->getActiveSheet()->setCellValue('M3','(13)');
		$excel->getActiveSheet()->setCellValue('N3','(14)');
		$excel->getActiveSheet()->setCellValue('O3','(15)');
		$excel->getActiveSheet()->setCellValue('P3','(16)');

		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('P')->setWidth(30);

		$excel->getActiveSheet()->getStyle('A1:P3')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:A9999')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:P3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:P3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A1:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:A9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('B4:P9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('B4:P9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('N4:N9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('N4:N9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A1:P9999')->getAlignment()->setWrapText(true);
		$styleArrayBorder = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);
		$styleArrayColor = array(
			'fill' => array(
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'color' => array('rgb' => 'afd9f1')
			)
		);
		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("PKPT PKPP TA ".$tahun);
		$excel->setActiveSheetIndex(0);

		$jumlah_data = COUNT($result);
		$no = 1;
		$j  = 4;
		$ro = '';
		for ($i=0; $i < $jumlah_data; $i++) { 
			if ($ro != $result[$i]->kode_kegiatan.'.'.$result[$i]->kode_output.'.'.$result[$i]->kode_rincian_output.'.'.$result[$i]->kode_detail_ro) {
				$excel->getActiveSheet()->getStyle('A'.$j.':P'.$j)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$excel->getActiveSheet()->mergeCells('A'.$j.':P'.$j);
				$excel->getActiveSheet()->setCellValue('A'.$j,$result[$i]->detail_ro);
				$excel->getActiveSheet()->getStyle('A'.$j.':P'.$j)->applyFromArray($styleArrayColor);
				$j++;
			}

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta", false);
			$this->db->from("z_audit_internal_plan_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $result[$i]->id);
			$detail_auditor = $this->db->get()->result();
			$peserta[$i] = '';
			foreach ($detail_auditor as $row) {
				$peserta[$i] .= $row->posisi_peserta.':'.$row->nama_peserta."\n";
			}

			$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
			
			$excel->getActiveSheet()->setCellValue('B'.$j,$result[$i]->indikator_pk);
			$excel->getActiveSheet()->setCellValue('C'.$j,'Kejadian : '.$result[$i]->risiko_kejadian."\n\n".'Penyebab : '.$result[$i]->risiko_penyebab."\n\n".'Penanganan : '.$result[$i]->risiko_penanganan);
			$excel->getActiveSheet()->setCellValue('D'.$j,$result[$i]->rincian_output);
			$excel->getActiveSheet()->setCellValue('E'.$j,$result[$i]->indikator_ro);
			$excel->getActiveSheet()->setCellValue('F'.$j,$result[$i]->detail_ro);
			$excel->getActiveSheet()->setCellValue('G'.$j,$result[$i]->sub_detail_ro);
			$excel->getActiveSheet()->setCellValue('H'.$j,$result[$i]->output);
			$excel->getActiveSheet()->setCellValue('I'.$j,$wizard_html->toRichTextObject($result[$i]->rincian_tahapan));
			$excel->getActiveSheet()->setCellValue('J'.$j,$result[$i]->tujuan);
			$excel->getActiveSheet()->setCellValue('K'.$j,$result[$i]->tipe_penugasan);
			$excel->getActiveSheet()->setCellValue('L'.$j,$result[$i]->tim_kerja);
			$excel->getActiveSheet()->setCellValue('M'.$j,$peserta[$i]);
			$excel->getActiveSheet()->setCellValue('N'.$j,$result[$i]->anggaran_nominal * 1);
			$excel->getActiveSheet()->setCellValue('O'.$j,tanggal($result[$i]->start_date).' s/d '.tanggal($result[$i]->end_date));
			$excel->getActiveSheet()->setCellValue('P'.$j,tanggal($result[$i]->start_date_laporan).' s/d '.tanggal($result[$i]->end_date_laporan));
			$ro = $result[$i]->kode_kegiatan.'.'.$result[$i]->kode_output.'.'.$result[$i]->kode_rincian_output.'.'.$result[$i]->kode_detail_ro;
			$j++;
		}
		$excel->getActiveSheet()->getStyle('A1:P'.($j - 1))->applyFromArray($styleArrayBorder);
		// $fileName = 'Rekap Usulan PKPT/PKPP TA 2021.xls';
		// header('Content-Type: application/vnd.ms-excel'); //mime type
		// header('Content-Disposition: attachment;filename="'.$fileName.'"');
		// header('Cache-Control: max-age=0'); //no cache
		ob_start();
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$objWriter->save('php://output');
		$xlsData = ob_get_contents();
		ob_end_clean();

		$response['file']    = 'data:application/vnd.ms-excel;base64,'.base64_encode($xlsData);
		$response['status']  = 'success';
		$response['msg']     = 'Rencana kerja telah diexport';
		die(json_encode($response));
	}

	public function program_kerja_pemetaan_list() 
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$pelaksana_id        = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$tipe_id             = $this->input->post('tipe_id');
		$tahun             	 = $this->input->post('tahun');
		$tanggal             = $this->input->post('tanggal');
		$exTanggal           = explode(' - ', $tanggal);
		$tanggal_awal        = date('Y-m-d', strtotime($exTanggal[0]));
		$tanggal_akhir       = date('Y-m-d', strtotime($exTanggal[1]));
		$search_value        = $this->input->post('search_value');
		$program        	 = $this->input->post('program');
		$kegiatan        	 = $this->input->post('kegiatan');
		$output        		 = $this->input->post('output');
		$suboutput        	 = $this->input->post('suboutput');
		$komponen        	 = $this->input->post('komponen');
		$subkomponen         = $this->input->post('subkomponen');
		$periode_revisi      = $this->input->post('periode_revisi');
		$realisasi           = $this->input->post('realisasi');
		if ($periode_revisi == '') { $periode_revisi = 'ALL'; }

		$non_mapping = $this->pepka_program_kerja_model->get_list_program_kerja_non($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $tahun);
		$result      = $this->pepka_program_kerja_model->get_list_program_kerja($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $tahun, $program, $kegiatan, $output, $suboutput, $komponen, $subkomponen, $periode_revisi);

		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('pelaksana_bidang_id',$pelaksana_bidang_id);
		Template::set('tipe_id',$tipe_id);
		Template::set('tanggal_awal',$tanggal_awal);
		Template::set('tanggal_akhir',$tanggal_akhir);
		Template::set('periode_revisi',$periode_revisi);
		Template::set('realisasi',$realisasi);
		Template::set('non_mapping',$non_mapping);
		Template::set('result',$result);
		Template::render();
	}

	public function program_kerja_pemetaan_save()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$uraian_id 		  = $this->input->post("uraian_id");
		$internal_plan_id = $this->input->post("internal_plan_id");
		$cek_uraian 	  = $this->pepka_program_kerja_model->get_uraian_anggaran($uraian_id);
		$cek_perencanaan  = $this->pepka_program_kerja_model->get_detail_program_kerja_perencanaan($internal_plan_id);
		if ($cek_uraian && $cek_perencanaan) {
			$data = array(
				'kode_program' 		  => $cek_uraian->kode_program, 
				'kode_kegiatan' 	  => $cek_uraian->kode_kegiatan, 
				'kode_output' 		  => $cek_uraian->kode_output, 
				'kode_rincian_output' => $cek_uraian->kode_suboutput, 
				'kode_detail_ro'      => $cek_uraian->kode_komponen, 
				'kode_sub_detail_ro'  => $cek_uraian->kode_subkomponen, 
				'modified_by'         => $this->auth->user_id(),
				'modified_username'   => $this->auth->user_name(),
				'modified_on'         => date('Y-m-d H:i:s', time()),
			);
			if ($cek_perencanaan->tahun == '2022' || $cek_perencanaan->tahun == '2023') {
				// code...
			} else {
				$data['uraian_program']  = $cek_uraian->uraian_program;
				$data['uraian_kegiatan'] = $cek_uraian->uraian_kegiatan;
				$data['uraian_output']   = $cek_uraian->uraian_output;
				$data['rincian_output']  = $cek_uraian->uraian_suboutput;
				$data['detail_ro']       = $cek_uraian->uraian_komponen;
				$data['sub_detail_ro']   = $cek_uraian->uraian_subkomponen;
			}
			$hasil = $this->audit_internal_plan_model->update_where('id', $internal_plan_id, $data);
			if ($hasil) {
				$result['status']  = 'success';
				$result['msg']     = 'Rencana kerja berhasil dipetakan';
			} else {
				$result['status']  = 'error';
				$result['msg']     = 'Rencana kerja gagal dipetakan';
			}
		} else {
			$result['status']  = 'error';
			$result['msg']     = 'Rencana kerja gagal dipetakan';
		}

		die(json_encode($result));
	}

	public function program_kerja_detail_list()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$pelaksana_id      	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$tipe_id      		 = $this->input->post('tipe_id');
		$tahun      		 = $this->input->post('tahun');
		$tanggal      		 = $this->input->post('tanggal');
		$exTanggal           = explode(' - ', $tanggal);
		$tanggal_awal        = date('Y-m-d', strtotime($exTanggal[0]));
		$tanggal_akhir       = date('Y-m-d', strtotime($exTanggal[1]));
		$program     		 = $this->input->post('program');
		$kegiatan     		 = $this->input->post('kegiatan');
		$output      		 = $this->input->post('output');
		$suboutput   		 = $this->input->post('suboutput');
		$komponen   		 = $this->input->post('komponen');
		$subkomponen  		 = $this->input->post('subkomponen');
		$periode_revisi      = $this->input->post('periode_revisi');
		$realisasi           = $this->input->post('realisasi');
		if ($periode_revisi == '') { $periode_revisi = 'ALL'; }
		if ($realisasi == '') { $realisasi = 'ALL'; }
		if ($tanggal_awal == '') { $tanggal_awal = date($tahun.'-01-01'); }
		if ($tanggal_akhir == '') { $tanggal_akhir = date($tahun.'-12-31'); }
		$result_perencanaan  = $this->pepka_program_kerja_model->get_list_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $tahun, $tanggal_awal, $tanggal_akhir, $program, $kegiatan, $output, $suboutput, $komponen, $subkomponen, $periode_revisi, $realisasi);
		$cek_periode_revisi = $this->pepka_program_kerja_model->cek_list_program_kerja_setting(date('Y-m-d'));
		Template::set('periode_revisi',$periode_revisi);
		Template::set('result_perencanaan',$result_perencanaan);
		Template::set('cek_periode_revisi',$cek_periode_revisi);
		Template::render();
	}

	public function program_kerja_realisasi_list()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$kode_perencanaan = base64_decode($this->uri->segment(4));
		$result  = $this->pepka_program_kerja_model->get_list_program_kerja_realisasi($kode_perencanaan);
		Template::set('kode_perencanaan',$kode_perencanaan);
		Template::set('result',$result);
		Template::render();
	}

	public function program_kerja_setting()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');

		$result_setting = $this->pepka_program_kerja_model->get_list_program_kerja_setting('REVISI');
		Template::set('result_setting', $result_setting);

		Template::set('toolbar_title', 'Setting Program Kerja');
		Template::render();
	}

	public function program_kerja_setting_save()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$id 		   = $this->input->post('id');
		$kategori 	   = $this->input->post('kategori');
		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');
		$keterangan    = $this->input->post('keterangan');
		$jumlah        = COUNT($kategori);
		if ($jumlah > 0) {
			$deleted['deleted'] = 1;
			$hapus = $this->db->update("z_audit_internal_plan_setting", $deleted);
			if ($hapus) {
				for ($i=0; $i < $jumlah; $i++) { 

					$data = array(
						"kategori"      => $kategori[$i],
						"tanggal_awal"	=> $tanggal_awal[$i],
						"tanggal_akhir" => $tanggal_akhir[$i],
						"keterangan"    => $keterangan[$i],
					);

					if ($id[$i] != '') {
						$data['modified_by']       = $this->auth->user_id();
						$data['modified_username'] = $this->auth->user_name();
						$data['modified_on']       = date('Y-m-d H:i:s', time());
						$data['deleted'] 		   = 0;
						$this->db->where("id", $id[$i]);
						$hasil = $this->db->update("z_audit_internal_plan_setting", $data);
					} else {
						$data['created_by']        = $this->auth->user_id();
						$data['created_username']  = $this->auth->user_name();
						$data['created_on']        = date('Y-m-d H:i:s', time());
						$hasil = $this->audit_internal_plan_setting_model->insert($data);
					}
				}
			}

			if ($hasil) {
				$result['status']  = 'success';
				$result['msg']     = 'Setting program kerja berhasil disimpan';
			} else {
				$result['status']  = 'error';
				$result['msg']     = 'Setting program kerja gagal disimpan, silahkan hubungi administrator';
			}
		} else {
			$result['status']  = 'error';
			$result['msg']     = 'Setting program kerja gagal disimpan, pastikan periode diisi dengan benar';
		}
		
		die(json_encode($result));
	}

	public function program_kerja_pengajuan()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$tahun  	        = $this->input->post('tahun');
		$pelaksana_id       = $this->input->post('pelaksana_id');

		$result_pengajuan = $this->pepka_program_kerja_model->get_list_program_kerja_perencanaan_pengajuan($tahun, $pelaksana_id, 'ALL');
		Template::set('result_pengajuan', $result_pengajuan);

		$result_perencanaan = $this->pepka_program_kerja_model->get_list_program_kerja_perencanaan_draft($tahun, $pelaksana_id);
		Template::set('result_perencanaan',$result_perencanaan);

		$list_status = array(
			''  => 'Tidak Diajukan', 
			'1' => 'Ajukan', 
		);
		Template::set('list_status', $list_status);

		Template::set('tahun', $tahun);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('kategori', $kategori);
		Template::render();
	}

	public function program_kerja_pengajuan_detail()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$kode_pengajuan = base64_decode($this->uri->segment(4));

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_usulan($kode_pengajuan);
		Template::set('result', $result);

		Template::set('toolbar_title', 'Daftar Usulan Perencanaan ('.$kode_pengajuan.')');
		Template::render();
	}

	public function program_kerja_approval_manage()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$kode_pengajuan = base64_decode($this->uri->segment(4));

		$header = $this->pepka_program_kerja_model->get_detail_program_kerja_perencanaan_pengajuan($kode_pengajuan);
		Template::set('header', $header);

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_usulan($kode_pengajuan);
		Template::set('result', $result);

		if ($this->input->post('setuju')) {
			$this->program_kerja_approval_save(2);
		}

		if ($this->input->post('tolak')) {
			$this->program_kerja_approval_save(3);
		}

		Template::set('kode_pengajuan', $kode_pengajuan);
		Template::set('toolbar_title', 'Persetujuan Usulan Perencanaan ('.$kode_pengajuan.')');
		Template::render();
	}

	public function program_kerja_approval_save($status)
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$tahun   		= $this->input->post('tahun');
		$pelaksana_id   = $this->input->post('pelaksana_id');
		$kode_pengajuan = $this->input->post('kode_pengajuan');
		$pengajuan_id   = $this->input->post('pengajuan_id');
		$revisi_ke      = $this->input->post('revisi_ke');

		// Update Perencanaan
		$data_perencanaan = array(
			"status" 			=> $status,
			"revisi_ke" 		=> $revisi_ke,
			"approve_by" 		=> $this->auth->user_id(),
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time()),
		);

		$this->db->where("kode_pengajuan", $kode_pengajuan);
		$hasil = $this->db->update("z_audit_internal_plan", $data_perencanaan);
		if ($hasil) {

			// Update Pengajuan
			$data_submission = array(
				"status" 			=> $status,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $pengajuan_id);
			$this->db->update("z_audit_internal_plan_submission", $data_submission);

			// Insert Perencanaan Log
			if ($status == 2) {
				$cek = $this->pepka_program_kerja_model->get_pengajuan_program_kerja_duplicate($tahun, $pelaksana_id, $status);
				if ($cek) {
					foreach ($cek as $row) {
						if ($row->kode_pengajuan == $kode_pengajuan) {
							$revisi_flag = 1;
						} else {
							$revisi_flag = 0;
						}

						$data_log[] = array(
							"kode" 				  => $row->kode,
							"kode_pengajuan" 	  => $row->kode_pengajuan,
							"kategori" 			  => $row->kategori,
							"tipe_id" 			  => $row->tipe_id,
							"sub_tipe_id" 		  => $row->sub_tipe_id,
							"pelaksana_id" 		  => $row->pelaksana_id,
							"pelaksana_bidang_id" => $row->pelaksana_bidang_id,
							"auditee_id" 		  => $row->auditee_id,
							"tahun" 			  => $row->tahun,
							"indikator_pk" 		  => $row->indikator_pk,
							"risiko" 			  => $row->risiko,
							"risiko_kejadian" 	  => $row->risiko_kejadian,
							"risiko_penyebab" 	  => $row->risiko_penyebab,
							"risiko_penanganan"   => $row->risiko_penanganan,
							"kode_program" 		  => $row->kode_program,
							"uraian_program" 	  => $row->uraian_program,
							"kode_kegiatan" 	  => $row->kode_kegiatan,
							"uraian_kegiatan" 	  => $row->uraian_kegiatan,
							"kode_output" 		  => $row->kode_output,
							"uraian_output" 	  => $row->uraian_output,
							"kode_rincian_output" => $row->kode_rincian_output,
							"rincian_output" 	  => $row->rincian_output,
							"indikator_ro" 		  => $row->indikator_ro,
							"kode_detail_ro" 	  => $row->kode_detail_ro,
							"detail_ro" 		  => $row->detail_ro,
							"kode_sub_detail_ro"  => $row->kode_sub_detail_ro,
							"sub_detail_ro" 	  => $row->sub_detail_ro,
							"rincian_tahapan" 	  => $row->rincian_tahapan,
							"tujuan" 			  => $row->tujuan,
							"output" 			  => $row->output,
							"anggaran_nominal" 	  => $row->anggaran_nominal,
							"start_date" 		  => $row->start_date,
							"end_date" 			  => $row->end_date,
							"start_date_laporan"  => $row->start_date_laporan,
							"end_date_laporan" 	  => $row->end_date_laporan,
							"revisi" 			  => $row->revisi,
							"revisi_ke" 		  => $revisi_ke,
							"revisi_flag" 		  => $revisi_flag,
							"realisasi" 		  => $row->realisasi,
							"dasar" 			  => $row->dasar,
							"tugas" 			  => $row->tugas,
							"sasaran" 			  => $row->sasaran,
							"periode" 			  => $row->periode,
							"hari" 				  => $row->hari,
							"biaya" 			  => $row->biaya,
							"tujuan_id" 		  => $row->tujuan_id,
							"status" 			  => $row->status,
							"deleted" 			  => $row->deleted,
							"propose_by" 		  => $row->propose_by,
							"approve_by" 		  => $row->approve_by,
							"created_by"          => $this->auth->user_id(),
							"created_username"    => $this->auth->user_name(),
							"created_on"          => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_plan_log_model->insert_batch($data_log);
				}
			}

			Template::set_message('Persetujuan rencana usulan kerja berhasil disimpan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/program_kerja_approval');
		} else {
			Template::set_message('Persetujuan rencana usulan kerja gagal disimpan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/program_kerja_approval');
		}
	}

	public function program_kerja_pengajuan_save()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$tahun 			   = $this->input->post('tahun');
		$revisi_ke 		   = $this->input->post('revisi_ke');
		$kategori 		   = $this->input->post('kategori');
		$unit_id 		   = $this->input->post('unit_id');
		$tanggal_pengajuan = $this->input->post('tanggal_pengajuan');
		$keterangan 	   = $this->input->post('keterangan');
		$status_pengajuan  = $this->input->post('status_pengajuan');
		$internal_plan_id  = $this->input->post('internal_plan_id');
		$jumlah_usulan     = COUNT($status_pengajuan);
		$jumlah_rencana    = COUNT($internal_plan_id);

		if ($jumlah_usulan > 0) {
			$pengkodean       = 'TP-'.$kategori;
			$nopengajuan      = $this->audit_internal_plan_submission_model->ambilnomor($pengkodean);
			$no_pengajuan     = $nopengajuan;
			$update_pengajuan = $no_pengajuan + 1;
			$kode_pengajuan   = $pengkodean.'-'.$no_pengajuan;
			$this->audit_internal_plan_model->updatenomor($pengkodean, $update_pengajuan);

			$data = array(
				"kode"	     	   => $kode_pengajuan,
				"tanggal"	 	   => $tanggal_pengajuan,
				"revisi_ke"  	   => $revisi_ke,
				"keterangan"  	   => $keterangan,
				"unit_id"  	       => $unit_id,
				"tahun"  	       => $tahun,
				"created_by" 	   => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on" 	   => date('Y-m-d H:i:s', time()),
			);

			$hasil = $this->audit_internal_plan_submission_model->insert($data);
			if ($hasil) {
				if ($jumlah_rencana > 0)
				{
					for ($i=0; $i < $jumlah_rencana; $i++)
					{
						if ($status_pengajuan[$i] == '1')
						{
							$data_plan = array(
								"kode_pengajuan"    => $kode_pengajuan,
								"status"        	=> $status_pengajuan[$i],
								"propose_by"        => $this->auth->user_id(),
								"modified_by"       => $this->auth->user_id(),
								"modified_username" => $this->auth->user_name(),
								"modified_on"       => date('Y-m-d H:i:s', time()),
							);
							$this->db->where("id", $internal_plan_id[$i]);
							$hasil = $this->db->update("z_audit_internal_plan", $data_plan);
						}
					}
				}

				$result['status']  = 'success';
				$result['msg']     = 'Rencana kerja tahunan berhasil diajukan';
				$result['tahun']   = $tahun;
				$result['unit_id'] = $unit_id;
			} else {
				$result['status']  = 'error';
				$result['msg']     = 'Rencana kerja tahunan gagal diajukan';
				$result['tahun']   = $tahun;
				$result['unit_id'] = $unit_id;
			}
		} else {
			$result['status']  = 'error';
			$result['msg']     = 'Rencana kerja tahunan gagal diajukan, pastikan status pengajuan dipilih untuk diajukan';
			$result['tahun']   = $tahun;
			$result['unit_id'] = $unit_id;
		}
		
		die(json_encode($result));
	}

	public function program_kerja_approval()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja_approval');
		if ($this->input->post('cari')) {
			$tahun   	  = $this->input->post('tahun');
			$pelaksana_id = $this->input->post('pelaksana_id');
			$status  	  = $this->input->post('status');
		} else {
			$tahun        = date('Y');
			$pelaksana_id = 'ALL';
			$status       = 'ALL';
		}

		$result = $this->pepka_program_kerja_model->get_list_program_kerja_perencanaan_pengajuan($tahun, $pelaksana_id, $status);
		Template::set('result', $result);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_status = array(
			'ALL' => 'Pilih Semua', 
			'1' => 'Sedang Diajukan', 
			'2' => 'Telah Disetujui', 
			'3' => 'Telah Ditolak', 
		);
		Template::set('list_status', $list_status);

		Template::set('tahun', $tahun);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Persetujuan Usulan Perencanaan PKPP/PKPT');
		Template::render();
	}

	public function program_kerja_detail_anggaran()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$pelaksana_id      	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$tipe_id      		 = $this->input->post('tipe_id');
		$tahun      		 = $this->input->post('tahun');
		$tanggal      	     = $this->input->post('tanggal');
		$exTanggal           = explode(' - ', $tanggal);
		$tanggal_awal        = date('Y-m-d', strtotime($exTanggal[0]));
		$tanggal_akhir       = date('Y-m-d', strtotime($exTanggal[1]));
		$program     		 = $this->input->post('program');
		$kegiatan     		 = $this->input->post('kegiatan');
		$output      		 = $this->input->post('output');
		$suboutput   		 = $this->input->post('suboutput');
		$komponen   		 = $this->input->post('komponen');
		$subkomponen  		 = $this->input->post('subkomponen');
		$periode_revisi      = $this->input->post('periode_revisi');
		$realisasi           = $this->input->post('realisasi');
		if ($periode_revisi == '') { $periode_revisi = 'ALL'; }
		if ($realisasi == '') { $realisasi = 'ALL'; }
		if ($tanggal_awal == '') { $tanggal_awal = date($tahun.'-01-01'); }
		if ($tanggal_akhir == '') { $tanggal_akhir = date($tahun.'-12-31'); }
		$anggaran_subkomponen  = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $tahun, $tanggal_awal, $tanggal_akhir, $program, $kegiatan, $output, $suboutput, $komponen, $subkomponen, $periode_revisi, $realisasi);
		die(rupiah2($anggaran_subkomponen));
	}

	public function program_kerja_add() 
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$id      			= $this->input->post('id');
		$action      		= $this->input->post('action');
		$tahun      		= $this->input->post('tahun');
		$kode_program     	= trim($this->input->post('kode_program'));
		$uraian_program   	= trim($this->input->post('uraian_program'));
		$kode_kegiatan     	= trim($this->input->post('kode_kegiatan'));
		$uraian_kegiatan   	= trim($this->input->post('uraian_kegiatan'));
		$kode_output      	= trim($this->input->post('kode_output'));
		$uraian_output    	= trim($this->input->post('uraian_output'));
		$kode_suboutput   	= trim($this->input->post('kode_suboutput'));
		$uraian_suboutput   = trim($this->input->post('uraian_suboutput'));
		$kode_komponen   	= trim($this->input->post('kode_komponen'));
		$uraian_komponen   	= trim($this->input->post('uraian_komponen'));
		$kode_subkomponen  	= trim($this->input->post('kode_subkomponen'));
		$uraian_subkomponen = trim($this->input->post('uraian_subkomponen'));

		$detail  			= $this->pepka_program_kerja_model->get_detail_program_kerja_perencanaan($id);
		$detail_auditor  	= $this->pepka_program_kerja_model->get_peserta_program_kerja_perencanaan($id);
		Template::set('detail', $detail);
		Template::set('detail_auditor', $detail_auditor);

		$list_pelaksana[''] = 'Pilih Satuan Kerja';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_tim_kerja[''] = 'Pilih Tim Kerja';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND id != 10 ORDER BY urutan ASC")->result();
		foreach ($query as $row) { $list_tim_kerja[$row->id] = $row->nama; }
		Template::set('list_tim_kerja', $list_tim_kerja);

		$list_tipe[''] = 'Pilih Tipe Penugasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_peserta[''] = 'Pilih Pelaksana';
		$query_peserta = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_peserta as $row) { $list_peserta[$row->id] = $row->nama; }
		Template::set('list_peserta', $list_peserta);

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) { $list_posisi[$row->id] = $row->posisi_name; }
		Template::set('list_posisi', $list_posisi);

		// $list_indikator_ro[''] = 'Pilih Indikator RO';
		// $query_indikator_ro = $this->db->query("SELECT * FROM z_anggaran_indikator_ro WHERE deleted = 0 AND tahun = '$tahun' AND kode_program = '$kode_program' AND kode_kegiatan = '$kode_kegiatan' AND kode_output = '$kode_output' AND kode_suboutput = '$kode_suboutput'")->result();
		// foreach ($query_indikator_ro as $row) { $list_indikator_ro[$row->uraian] = $row->uraian; }
		// Template::set('list_indikator_ro', $list_indikator_ro);

		$list_kategori = array(
			'' 	   => 'Pilih Kategori',
			'PKPT' => 'PKPT',
			'PKPP' => 'PKPP',
		);
		Template::set('list_kategori', $list_kategori);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$this->db->where("deleted", 0);
		$user = $this->db->get()->row();
		Template::set('user',$user);

		if ($detail) {
			$pelaksana_id 		 = $detail->pelaksana_id;
			$pelaksana_bidang_id = $detail->pelaksana_bidang_id;
			$kategori 			 = $detail->kategori;
		} else {
			$pelaksana_id 		 = $user->inspektorat_id;
			$pelaksana_bidang_id = $user->inspektorat_bidang_id;

			if ($pelaksana_id == 1 || $pelaksana_id == 2) {
				$kategori = 'PKPP';
			} else {
				$kategori = 'PKPT';
			}
		}
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('pelaksana_bidang_id',$pelaksana_bidang_id);
		Template::set('kategori',$kategori);

		$list_indikator_pk[''] = 'Pilih Indikator PK';
		$query_indikator_pk = $this->db->query("SELECT * FROM z_anggaran_indikator_pk WHERE deleted = 0 AND tahun = '$tahun' AND pelaksana_id = '$pelaksana_id' ORDER BY indikator_no")->result();
		foreach ($query_indikator_pk as $row) { $list_indikator_pk[$row->indikator] = $row->indikator; }
		Template::set('list_indikator_pk', $list_indikator_pk);

		$list_risiko_mitra['0'] = 'Pilih Risiko';
		$this->db->select("a.*, b.kode as unit_kerja", false);
		$this->db->from("z_manajemen_risiko a");
		$this->db->join("z_manajemen_auditee b","a.eselon_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditee c","a.satker_id = c.id","LEFT");
		$this->db->where("a.tahun",$tahun);
		$this->db->where("b.inspektorat_id",$pelaksana_id);
		$this->db->where("c.esselon","Eselon 1");
		$this->db->order_by("a.eselon_id");
		$this->db->order_by("a.risiko_level", "DESC");
		$query_risiko_mitra = $this->db->get()->result();
		foreach ($query_risiko_mitra as $row) { $list_risiko_mitra[$row->risiko_id] = '['.$row->unit_kerja.'] '.$row->risiko_nama.' - '.$row->risiko_uraian; }
		Template::set('list_risiko_mitra', $list_risiko_mitra);

		if ($pelaksana_id == 1) {
			$satker_id = 126;
		} else if ($pelaksana_id == 2) {
			$satker_id = 10;
		} else if ($pelaksana_id == 3) {
			$satker_id = 127;
		} else if ($pelaksana_id == 4) {
			$satker_id = 130;
		} else if ($pelaksana_id == 5) {
			$satker_id = 128;
		} else if ($pelaksana_id == 6) {
			$satker_id = 129;
		} else {
			$satker_id = '';
		}
		$list_risiko_satker['0'] = 'Pilih Risiko';
		$this->db->select("a.*, b.nama as satuan_kerja", false);
		$this->db->from("z_manajemen_risiko a");
		$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
		$this->db->where("a.tahun",$tahun);
		$this->db->where("b.id",$satker_id);
		$this->db->order_by("a.eselon_id");
		$this->db->order_by("a.risiko_level", "DESC");
		$query_risiko_satker = $this->db->get()->result();
		foreach ($query_risiko_satker as $row) { 
			if ($row->risiko_nama == 'Sangat Tinggi') {
				$emoji = '&#11035;';
			} else if ($row->risiko_nama == 'Tinggi') {
				$emoji = '&#128997;';
			} else if ($row->risiko_nama == 'Sedang') {
				$emoji = '&#129000;';
			} else if ($row->risiko_nama == 'Rendah') {
				$emoji = '&#129001;';
			} else {
				$emoji = '';
			}
			$list_risiko_satker[$row->risiko_id] = '['.$row->satuan_kerja.'] '.$emoji.' '.$row->risiko_nama.' - '.$row->risiko_uraian; 
		}
		Template::set('list_risiko_satker', $list_risiko_satker);

		Template::set('action',$action);
		Template::set('tahun',$tahun);
		Template::set('kode_program',$kode_program);
		Template::set('uraian_program',$uraian_program);
		Template::set('kode_kegiatan',$kode_kegiatan);
		Template::set('uraian_kegiatan',$uraian_kegiatan);
		Template::set('kode_output',$kode_output);
		Template::set('uraian_output',$uraian_output);
		Template::set('kode_suboutput',$kode_suboutput);
		Template::set('uraian_suboutput',$uraian_suboutput);
		Template::set('kode_komponen',$kode_komponen);
		Template::set('uraian_komponen',$uraian_komponen);
		Template::set('kode_subkomponen',$kode_subkomponen);
		Template::set('uraian_subkomponen',$uraian_subkomponen);
		if ($action == 'revisi') {
			Template::set('toolbar_title','Formulir Revisi Program Kerja Tahunan');
		} else {
			Template::set('toolbar_title','Formulir Perencanaan Program Kerja Tahunan');
		}
		Template::render();
	}

	public function program_kerja_delete() 
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$id   = $this->input->post('id');
		$data = array(
			'deleted' 			=> 1, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_internal_plan", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Perencanaan berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Perencanaan gagal dihapus';
		}
		die(json_encode($result));
	}

	public function program_kerja_save()
	{
		$this->auth->restrict('Pepka.Manajemen.Program_kerja');
		$id 		 		  = $this->input->post('id');
		$kode_perencanaan     = $this->input->post('kode_perencanaan');
		$tahun      		  = $this->input->post('tahun');
		$kode_program     	  = trim($this->input->post('kode_program'));
		$uraian_program   	  = trim($this->input->post('uraian_program'));
		$kode_kegiatan     	  = trim($this->input->post('kode_kegiatan'));
		$uraian_kegiatan   	  = trim($this->input->post('uraian_kegiatan'));
		$kode_output      	  = trim($this->input->post('kode_output'));
		$uraian_output    	  = trim($this->input->post('uraian_output'));
		$kode_suboutput   	  = trim($this->input->post('kode_suboutput'));
		$uraian_suboutput     = trim($this->input->post('uraian_suboutput'));
		$kode_komponen   	  = trim($this->input->post('kode_komponen'));
		$uraian_komponen   	  = trim($this->input->post('uraian_komponen'));
		$kode_subkomponen  	  = trim($this->input->post('kode_subkomponen'));
		$uraian_subkomponen   = trim($this->input->post('uraian_subkomponen'));
		$output  			  = trim($this->input->post('output'));

		$pelaksana_id 		  = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id  = $this->input->post('pelaksana_bidang_id');
		$kategori 			  = $this->input->post('kategori');
		$tipe_id  			  = $this->input->post('tipe_id');
		$indikator_pk  		  = $this->input->post('indikator_pk');
		$risiko_id     		  = $this->input->post('risiko_id');
		$risiko_kejadian      = $this->input->post('risiko_kejadian');
		$risiko_penyebab      = $this->input->post('risiko_penyebab');
		$risiko_penanganan    = $this->input->post('risiko_penanganan');
		$risiko_mitra_id      = $this->input->post('risiko_mitra_id');
		$risiko_mitra_uraian  = $this->input->post('risiko_mitra_uraian');
		$risiko_mitra_potensi = $this->input->post('risiko_mitra_potensi');
		// $indikator_ro  		  = $this->input->post('indikator_ro');
		$rincian_tahapan      = $this->input->post('rincian_tahapan');
		$tujuan 		      = $this->input->post('tujuan');
		$anggaran_nominal     = $this->input->post('anggaran_nominal');
		$start_date   		  = $this->input->post('start_date');
		$end_date     		  = $this->input->post('end_date');
		$start_date_laporan   = $this->input->post('start_date_laporan');
		$end_date_laporan     = $this->input->post('end_date_laporan');

		$auditor_id   		  = $this->input->post('auditor_id');
		$posisi_id   		  = $this->input->post('posisi_id');
		$internal_auditor_id  = $this->input->post('internal_auditor_id');
		$jumlah_auditor   	  = COUNT($auditor_id);

		if ($start_date == '') { $start_date = null; } 
		if ($end_date == '') { $end_date = null; } 
		if ($start_date_laporan == '') { $start_date_laporan = null; } 
		if ($end_date_laporan == '') { $end_date_laporan = null; } 
		if ($anggaran_nominal == '') { $anggaran_nominal = 0; } 

		$data = array(
			"tahun"	   		       => $tahun,
			"pelaksana_id"	   	   => $pelaksana_id,
			"pelaksana_bidang_id"  => $pelaksana_bidang_id,
			"kategori"			   => $kategori,
			"tipe_id"	   		   => $tipe_id,
			"indikator_pk"	       => $indikator_pk,
			"risiko_id"     	   => $risiko_id,
			"risiko_kejadian"      => $risiko_kejadian,
			"risiko_penyebab"      => $risiko_penyebab,
			"risiko_penanganan"    => $risiko_penanganan,
			"risiko_mitra_id"      => $risiko_mitra_id,
			"risiko_mitra_uraian"  => $risiko_mitra_uraian,
			"risiko_mitra_potensi" => $risiko_mitra_potensi,
			"indikator_ro"         => $uraian_suboutput,
			"kode_program"         => $kode_program,
			"uraian_program"       => $uraian_program,
			"kode_kegiatan"        => $kode_kegiatan,
			"uraian_kegiatan"      => $uraian_kegiatan,
			"kode_output"          => $kode_output,
			"uraian_output"        => $uraian_output,
			"kode_rincian_output"  => $kode_suboutput,
			"rincian_output"       => $uraian_suboutput,
			"kode_detail_ro"       => $kode_komponen,
			"detail_ro"            => $uraian_komponen,
			"kode_sub_detail_ro"   => $kode_subkomponen,
			"sub_detail_ro"        => $uraian_subkomponen,
			"rincian_tahapan"      => $rincian_tahapan,
			"tujuan"        	   => $tujuan,
			"output"        	   => $output,
			"anggaran_nominal"     => $anggaran_nominal,
			"start_date"           => $start_date,
			"end_date"        	   => $end_date,
			"start_date_laporan"   => $start_date_laporan,
			"end_date_laporan"     => $end_date_laporan,
		);

		if ($id != '' && $kode_perencanaan == '')
		{
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_plan", $data);
			if($hasil)
			{
				if ($jumlah_auditor > 0)
				{
					$data_delete_auditor['deleted'] = 1;
					$this->db->where("internal_id", $id);
					$hapus_auditor = $this->db->update("z_audit_internal_plan_auditor", $data_delete_auditor);
					for ($a=0; $a < $jumlah_auditor; $a++)
					{
						$data_auditor = array(
							"internal_id"      => $id,
							"auditor_id"	   => $auditor_id[$a],
							"posisi_id"        => $posisi_id[$a],
						);

						if ($internal_auditor_id[$a] != '')
						{
							$data_auditor['modified_by']       = $this->auth->user_id();
							$data_auditor['modified_username'] = $this->auth->user_name();
							$data_auditor['modified_on']       = date('Y-m-d H:i:s', time());
							$data_auditor['deleted'] = 0;
							$this->db->where("id", $internal_auditor_id[$a]);
							$this->db->update("z_audit_internal_plan_auditor", $data_auditor);
						}
						else
						{
							$data_auditor['created_by']       = $this->auth->user_id();
							$data_auditor['created_username'] = $this->auth->user_name();
							$data_auditor['created_on']       = date('Y-m-d H:i:s', time());
							$this->audit_internal_plan_auditor_model->insert($data_auditor);
						}
					}
				}

				$result['status']      = 'success';
				$result['msg']         = 'Berhasil Merubah Rencana Usulan';
			}
			else
			{
				$result['status']      = 'error';
				$result['msg']         = 'Gagal Merubah Rencana Usulan '.$kategori;
			}
		}
		else
		{
			if ($kode_perencanaan != '') {
				$data['kode'] = $kode_perencanaan;
				if ($id != '') {
					$data_revisi['revisi']            = 1;
					$data_revisi['modified_by']       = $this->auth->user_id();
					$data_revisi['modified_username'] = $this->auth->user_name();
					$data_revisi['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $id);
					$this->db->update("z_audit_internal_plan", $data_revisi);
				}
			} else {
				$pengkodean        = $kategori;
				$nopengawasan      = $this->audit_internal_plan_model->ambilnomor($pengkodean);
				$no_pengawasan     = $nopengawasan;
				$update_pengawasan = $no_pengawasan + 1;
				$kode_pengawasan   = $pengkodean.'-'.$no_pengawasan;
				$this->audit_internal_plan_model->updatenomor($pengkodean, $update_pengawasan);

				$data['kode']             = $kode_pengawasan;
			}
			
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_plan_model->insert($data);
			if($hasil)
			{
				if ($jumlah_auditor > 0)
				{
					for ($i=0; $i < $jumlah_auditor; $i++)
					{
						$data_auditor[] = array(
							"internal_id"      => $hasil,
							"auditor_id"	   => $auditor_id[$i],
							"posisi_id"        => $posisi_id[$i],
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_plan_auditor_model->insert_batch($data_auditor);
				}

				$result['status']      = 'success';
				$result['msg']         = 'Berhasil Menambahkan Rencana Usulan '.$kategori;
			}
			else
			{
				$result['status']      = 'error';
				$result['msg']         = 'Gagal Menambahkan Rencana Usulan '.$kategori;
			}
		}

		$result['pelaksana_id'] 	   = $pelaksana_id;
		$result['pelaksana_bidang_id'] = $pelaksana_bidang_id;
		$result['tipe_id'] 	   		   = $tipe_id;
		$result['tahun'] 	   		   = $tahun;
		$result['program'] 	   		   = $kode_program;
		$result['kegiatan']    		   = $kode_kegiatan;
		$result['output'] 	   		   = $kode_output;
		$result['suboutput']   		   = $kode_suboutput;
		$result['komponen']    		   = $kode_komponen;
		$result['subkomponen'] 		   = $kode_subkomponen;
		die(json_encode($result));
	}

	public function potensi_pkpt()
	{
		$this->auth->restrict('Pepka.Manajemen.Potensi_pkpt');
		$tahun = date('Y');
		$level = 'ALL';
		Template::set('tahun', $tahun);
		Template::set('level', $level);

		$list_tahun = array(
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_level = array(
			'ALL' => 'Pilih Semua',
			'5'   => 'Sangat Tinggi',
			'4'   => 'Tinggi',
			'3'   => 'Sedang',
			'2'   => 'Rendah',
			'1'   => 'Sangat Rendah',
		);
		Template::set('list_level', $list_level);

		$list_unit_risiko = array(
			'mitra'  => 'Risiko Mitra',
			'satker' => 'Risiko Satker',
		);
		Template::set('list_unit_risiko', $list_unit_risiko);

		$this->db->select("a.*, b.nama as mitra_kerja", false);
		$this->db->from("z_manajemen_auditee a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.esselon", "Eselon 1");
		$this->db->where("a.kode != 'POSTEL'");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.nama");
		$eselon = $this->db->get()->result();
		Template::set('eselon', $eselon);
		
		Template::set('toolbar_title', 'Potensi PKPT');
		Template::render();
	}

	public function potensi_pkpt_unit()
	{
		$this->auth->restrict('Pepka.Manajemen.Potensi_pkpt');
		$unit_risiko = $this->input->post('unit_risiko');
		$tahun       = $this->input->post('tahun');
		$level 	     = $this->input->post('level');

		Template::set('unit_risiko', $unit_risiko);
		Template::set('tahun', $tahun);
		Template::set('level', $level);

		$this->db->select("a.*, b.nama as mitra_kerja", false);
		$this->db->from("z_manajemen_auditee a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($unit_risiko == 'satker') {
			$this->db->where("a.esselon_id", 10);
			$this->db->order_by("a.esselon", "ASC");
			$this->db->order_by("a.kode", "ASC");
		} else {
			$this->db->where("a.esselon", "Eselon 1");
			$this->db->where("a.kode != 'POSTEL'");
			$this->db->order_by("b.nama");
		}
		$eselon = $this->db->get()->result();
		Template::set('eselon', $eselon);
		
		Template::render();
	}

	public function potensi_pkpt_list()
	{
		$this->auth->restrict('Pepka.Manajemen.Potensi_pkpt');
		$eselon_id   = $this->input->post('eselon_id');
		$satker_id   = $this->input->post('satker_id');
		$unit_risiko = $this->input->post('unit_risiko');
		$tahun       = $this->input->post('tahun');
		$level 	     = $this->input->post('level');

		$this->db->select("*", false);
		$this->db->from("z_manajemen_risiko");
		$this->db->where("tahun", "$tahun");
		$this->db->where("satker_id", "$satker_id");
		if ($level != 'ALL') {
			$this->db->where("risiko_level", $level);
		}
		$this->db->order_by("risiko_level", "DESC");
		$data = $this->db->get()->result();
		
		Template::set('result', $data);
		Template::set('toolbar_title', 'Potensi PKPT');
		Template::render();
	}

	public function get_program()
	{
		$tahun   		  = $this->input->post('tahun');
		$kode_sts_history = $this->input->post('kode_sts_history');
		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		if ($tahun != 'ALL') {
			$this->db->where("tahun",$tahun);
		}
		if ($kode_sts_history != 'ALL') {
			$this->db->where("kode_sts_history",$kode_sts_history);
		}
		$this->db->group_by("kode_program");
		$this->db->order_by("kode_program");
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_program_kegiatan()
	{
		$tahun   		  = $this->input->post('tahun');
		$kode_sts_history = $this->input->post('kode_sts_history');
		$program 		  = $this->input->post('program');
		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		if ($tahun != 'ALL') {
			$this->db->where("tahun",$tahun);
		}
		if ($kode_sts_history != 'ALL') {
			$this->db->where("kode_sts_history",$kode_sts_history);
		}
		if ($program != 'ALL') {
			$this->db->where("kode_program",$program);
		}
		$this->db->group_by("kode_program");
		$this->db->group_by("kode_kegiatan");
		$this->db->order_by("kode_program");
		$this->db->order_by("kode_kegiatan");
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_program_output()
	{
		$tahun    		  = $this->input->post('tahun');
		$kode_sts_history = $this->input->post('kode_sts_history');
		$program   		  = $this->input->post('program');
		$kegiatan  		  = $this->input->post('kegiatan');
		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		if ($tahun != 'ALL') {
			$this->db->where("tahun",$tahun);
		}
		if ($kode_sts_history != 'ALL') {
			$this->db->where("kode_sts_history",$kode_sts_history);
		}
		if ($program != 'ALL') {
			$this->db->where("kode_program",$program);
		}
		if ($kegiatan != 'ALL') {
			$this->db->where("kode_kegiatan",$kegiatan);
		}
		$this->db->group_by("kode_program");
		$this->db->group_by("kode_kegiatan");
		$this->db->group_by("kode_output");
		$this->db->order_by("kode_program");
		$this->db->order_by("kode_kegiatan");
		$this->db->order_by("kode_output");
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_program_suboutput()
	{
		$tahun    		  = $this->input->post('tahun');
		$kode_sts_history = $this->input->post('kode_sts_history');
		$program  		  = $this->input->post('program');
		$kegiatan 		  = $this->input->post('kegiatan');
		$output   		  = $this->input->post('output');
		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		if ($tahun != 'ALL') {
			$this->db->where("tahun",$tahun);
		}
		if ($kode_sts_history != 'ALL') {
			$this->db->where("kode_sts_history",$kode_sts_history);
		}
		if ($program != 'ALL') {
			$this->db->where("kode_program",$program);
		}
		if ($kegiatan != 'ALL') {
			$this->db->where("kode_kegiatan",$kegiatan);
		}
		if ($output != 'ALL') {
			$this->db->where("kode_output",$output);
		}
		$this->db->group_by("kode_program");
		$this->db->group_by("kode_kegiatan");
		$this->db->group_by("kode_output");
		$this->db->group_by("kode_suboutput");
		$this->db->order_by("kode_program");
		$this->db->order_by("kode_kegiatan");
		$this->db->order_by("kode_output");
		$this->db->order_by("kode_suboutput");
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_program_komponen()
	{
		$tahun     		  = $this->input->post('tahun');
		$kode_sts_history = $this->input->post('kode_sts_history');
		$program   		  = $this->input->post('program');
		$kegiatan  		  = $this->input->post('kegiatan');
		$output    		  = $this->input->post('output');
		$suboutput 		  = $this->input->post('suboutput');
		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		if ($tahun != 'ALL') {
			$this->db->where("tahun",$tahun);
		}
		if ($kode_sts_history != 'ALL') {
			$this->db->where("kode_sts_history",$kode_sts_history);
		}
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
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_program_subkomponen()
	{
		$tahun     		  = $this->input->post('tahun');
		$kode_sts_history = $this->input->post('kode_sts_history');
		$program   		  = $this->input->post('program');
		$kegiatan  		  = $this->input->post('kegiatan');
		$output    		  = $this->input->post('output');
		$suboutput 		  = $this->input->post('suboutput');
		$komponen  		  = $this->input->post('komponen');
		$this->db->select("*", false);
		$this->db->from("z_anggaran_uraian");
		if ($tahun != 'ALL') {
			$this->db->where("tahun",$tahun);
		}
		if ($kode_sts_history != 'ALL') {
			$this->db->where("kode_sts_history",$kode_sts_history);
		}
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
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_indikator_ro()
	{
		$tahun     		= $this->input->post('tahun');
		$kode_program   = $this->input->post('kode_program');
		$kode_kegiatan  = $this->input->post('kode_kegiatan');
		$kode_output    = $this->input->post('kode_output');
		$kode_suboutput = $this->input->post('kode_suboutput');
		$this->db->select("*", false);
		$this->db->from("z_anggaran_indikator_ro");
		$this->db->where("deleted",0);
		$this->db->where("tahun",$tahun);
		$this->db->where("kode_program",$kode_program);
		$this->db->where("kode_kegiatan",$kode_kegiatan);
		$this->db->where("kode_output",$kode_output);
		$this->db->where("kode_suboutput",$kode_suboutput);
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_indikator_pk()
	{
		$tahun     	  = $this->input->post('tahun');
		$pelaksana_id = $this->input->post('pelaksana_id');
		$this->db->select("*", false);
		$this->db->from("z_anggaran_indikator_pk");
		$this->db->where("deleted",0);
		$this->db->where("tahun",$tahun);
		$this->db->where("pelaksana_id",$pelaksana_id);
		$this->db->order_by("indikator_no");
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_status_history()
	{
		$tahun = $this->input->post('tahun');
		$this->db->select("*", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("tahun", $tahun);
		$this->db->order_by("kode_sts_history");
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_status_history_recent($tahun)
	{
		$this->db->select("kode_sts_history", false);
		$this->db->from("z_anggaran_status");
		$this->db->where("tahun", $tahun);
		$this->db->order_by("id_api", "DESC");
		$status_history = $this->db->get()->row();
		return $status_history->kode_sts_history;
	}

	public function get_risiko_detail()
	{
		$risiko_mitra_id = $this->input->post('risiko_mitra_id');
		$this->db->select("*", false);
		$this->db->from("z_manajemen_risiko");
		$this->db->where("risiko_id",$risiko_mitra_id);
		$data = $this->db->get()->row();
		die(json_encode($data));
	}

	public function get_risiko_mitra()
	{
		$tahun 		  = $this->input->post('tahun');
		$pelaksana_id = $this->input->post('pelaksana_id');
		$this->db->select("a.*, b.kode as unit_kerja", false);
		$this->db->from("z_manajemen_risiko a");
		$this->db->join("z_manajemen_auditee b","a.eselon_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditee c","a.satker_id = c.id","LEFT");
		$this->db->where("a.tahun",$tahun);
		$this->db->where("b.inspektorat_id",$pelaksana_id);
		$this->db->where("c.esselon","Eselon 1");
		$this->db->order_by("a.eselon_id");
		$this->db->order_by("a.risiko_level", "DESC");
		$data = $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_risiko_satker()
	{
		$tahun 		  = $this->input->post('tahun');
		$pelaksana_id = $this->input->post('pelaksana_id');
		if ($pelaksana_id == 1) {
			$satker_id = 126;
		} else if ($pelaksana_id == 2) {
			$satker_id = 10;
		} else if ($pelaksana_id == 3) {
			$satker_id = 127;
		} else if ($pelaksana_id == 4) {
			$satker_id = 130;
		} else if ($pelaksana_id == 5) {
			$satker_id = 128;
		} else if ($pelaksana_id == 6) {
			$satker_id = 129;
		} else {
			$satker_id = '';
		}
		$this->db->select("a.*, b.nama as satuan_kerja", false);
		$this->db->from("z_manajemen_risiko a");
		$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
		$this->db->where("a.tahun",$tahun);
		$this->db->where("b.id",$satker_id);
		$this->db->order_by("a.eselon_id");
		$this->db->order_by("a.risiko_level", "DESC");
		$data = $this->db->get()->result();
		die(json_encode($data));
	}
}