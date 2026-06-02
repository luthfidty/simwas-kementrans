<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Survey extends Cms_Controller {

	var $module_path = '/audit';
	var $controller_path = '/survey';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('audit_internal_model', null, true);
		$this->load->model('survey/survey_model', null, true);
		$this->load->model('espj/spj_model', null, true);
	}
	
	public function index() 
	{
		$this->rekap_auditan();
	}

	public function rekap_auditan() 
	{
		$this->auth->restrict('Audit.Survey.Rekap_auditan');

		if ($this->input->post('cari')) 
		{
			$kategori      = $this->input->post('kategori');
			$pelaksana_id  = $this->input->post('pelaksana_id');
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$status 	   = $this->input->post('status');
		}
		else
		{
			$kategori      = 'ALL';
			$pelaksana_id  = 'ALL';
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
			$status        = 'ALL';
		}

		$user_pelaksana = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());
		$result = $this->survey_model->get_penugasan_kepuasan_auditan($kategori, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $user_pelaksana);
		Template::set('result', $result);

		$list_kategori['ALL'] = 'Pilih Semua';
		$list_kategori['1']   = 'Assurance';
		$list_kategori['2']   = 'Consulting';
		Template::set('list_kategori', $list_kategori);

		$list_status['ALL'] = 'Pilih Semua';
		$list_status['0']   = 'Belum Tersedia';
		$list_status['1']   = 'Tersedia';
		Template::set('list_status', $list_status);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 36) 
		{
			$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		}
		else
		{
			if ($user_pelaksana != '') 
			{
				$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$user_pelaksana' ORDER BY nama")->result();
			}
			else
			{
				$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
			}
		}
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		Template::set('kategori', $kategori);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('status', $status);
		Template::set('toolbar_title', 'Rekap Survey Kepuasan Auditan');
		Template::render('wide_simwas');
	}

	public function rekap_auditan_excel()
	{
		$this->auth->restrict('Audit.Survey.Rekap_auditan');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$kategori 	   = base64_decode($this->uri->segment(7));
		$status 	   = base64_decode($this->uri->segment(8));

		$user_pelaksana = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());
		$result = $this->survey_model->get_penugasan_kepuasan_auditan($kategori, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $user_pelaksana);
		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;
		// Settingan awal fil excel
		$excel->getProperties()->setCreator('My Notes Code')
		->setLastModifiedBy('My Notes Code')
		->setTitle("Rekap Survey Kepuasan Auditan Periode ".tanggal2($tanggal_awal)." s.d. ".tanggal2($tanggal_akhir))
		->setDescription("Rekap Survey Kepuasan Auditan Periode ".tanggal2($tanggal_awal)." s.d. ".tanggal2($tanggal_akhir))
		->setKeywords("Rekap Survey Kepuasan Auditan Periode ".tanggal2($tanggal_awal)." s.d. ".tanggal2($tanggal_akhir));

		// table header
		$excel->getActiveSheet()->setCellValue('A1','NO');
		$excel->getActiveSheet()->mergeCells('A1:A2');
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);

		$excel->getActiveSheet()->setCellValue('B1','PELAKSANA');
		$excel->getActiveSheet()->mergeCells('B1:B2');
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('C1','NOMOR ST');
		$excel->getActiveSheet()->mergeCells('C1:C2');
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);

		$excel->getActiveSheet()->setCellValue('D1','JUDUL');
		$excel->getActiveSheet()->mergeCells('D1:D2');
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(70);

		$excel->getActiveSheet()->setCellValue('E1','KATEGORI');
		$excel->getActiveSheet()->mergeCells('E1:E2');
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(25);

		$excel->getActiveSheet()->setCellValue('F1','SUB TIPE PENGAWASAN');
		$excel->getActiveSheet()->mergeCells('F1:F2');
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(35);

		$excel->getActiveSheet()->setCellValue('G1','TIM');
		$excel->getActiveSheet()->mergeCells('G1:G2');
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(40);

		$excel->getActiveSheet()->setCellValue('H1','RESPONDEN');
		$excel->getActiveSheet()->mergeCells('H1:H2');
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('I1','TINGKAT KEPUASAN');
		$excel->getActiveSheet()->mergeCells('I1:L1');
		$excel->getActiveSheet()->setCellValue('I2','SANGAT TIDAK PUAS');
		$excel->getActiveSheet()->setCellValue('J2','KURANG PUAS');
		$excel->getActiveSheet()->setCellValue('K2','PUAS');
		$excel->getActiveSheet()->setCellValue('L2','SANGAT PUAS');
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('M1','TINGKAT KEPENTINGAN');
		$excel->getActiveSheet()->mergeCells('M1:P1');
		$excel->getActiveSheet()->setCellValue('M2','SANGAT TIDAK PENTING');
		$excel->getActiveSheet()->setCellValue('N2','KURANG PENTING');
		$excel->getActiveSheet()->setCellValue('O2','PENTING');
		$excel->getActiveSheet()->setCellValue('P2','SANGAT PENTING');
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('P')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('Q1','LINK SURVEY');
		$excel->getActiveSheet()->mergeCells('Q1:Q2');
		$excel->getActiveSheet()->getColumnDimension('Q')->setWidth(75);
		// end table header

		$excel->getActiveSheet()->getStyle('A1:Q2')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:Q2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:Q2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:Q999')->getAlignment()->setWrapText(true);

		$excel->getActiveSheet()->getStyle('A3:A999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A3:A999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('B3:G999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('B3:G999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('H3:P999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('H3:P999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('Q3:Q999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('Q3:Q999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$j 			 = 3;
		$no          = 1;
		$tresponden  = 0;
		$tsugestion1 = 0;
		$tsugestion2 = 0;
		$tsugestion3 = 0;
		$tsugestion4 = 0;
		$tsugestion5 = 0;
		$tsugestion6 = 0;
		$tsugestion7 = 0;
		$tsugestion8 = 0;
		for ($i=0; $i < COUNT($result); $i++) {
			$lokasi = $this->spj_model->get_lokasi($result[$i]->id);
			if ($result[$i]->tipe_id == 1 || $result[$i]->tipe_id == 2 || $result[$i]->tipe_id == 3 || $result[$i]->tipe_id == 4)
			{
				$kategori_survey = 'Assurance';
			}
			else
			{
				if ($result[$i]->sub_tipe_id == 14 || $result[$i]->sub_tipe_id == 25 || $result[$i]->sub_tipe_id == 27)
				{
					$kategori_survey = 'Consulting';
				}
				else
				{
					$kategori_survey = 'NaN';
				}
			}

			if ($result[$i]->tipe_id == 1 || $result[$i]->tipe_id == 2 || $result[$i]->tipe_id == 3 || $result[$i]->tipe_id == 4)
			{
				$tipe_survey = 1;
			}
			else
			{
				if ($result[$i]->sub_tipe_id == 14 || $result[$i]->sub_tipe_id == 25 || $result[$i]->sub_tipe_id == 27)
				{
					$tipe_survey = 2;
				}
				else
				{
					$tipe_survey = 2;
				}
			}

			$responden      = $this->survey_model->get_survey_response_auditan($result[$i]->id);
			$sugestion1     = $this->survey_model->get_survey_sugestion_auditan($result[$i]->id, 'ALL', 'Sangat Tidak Puas');
			$sugestion2     = $this->survey_model->get_survey_sugestion_auditan($result[$i]->id, 'ALL', 'Kurang Puas');
			$sugestion3     = $this->survey_model->get_survey_sugestion_auditan($result[$i]->id, 'ALL', 'Puas');
			$sugestion4     = $this->survey_model->get_survey_sugestion_auditan($result[$i]->id, 'ALL', 'Sangat Puas');

			$sugestion5     = $this->survey_model->get_survey_sugestion_auditan($result[$i]->id, 'ALL', 'Sangat Tidak Penting');
			$sugestion6     = $this->survey_model->get_survey_sugestion_auditan($result[$i]->id, 'ALL', 'Kurang Penting');
			$sugestion7     = $this->survey_model->get_survey_sugestion_auditan($result[$i]->id, 'ALL', 'Penting');
			$sugestion8     = $this->survey_model->get_survey_sugestion_auditan($result[$i]->id, 'ALL', 'Sangat Penting');

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $result[$i]->id);
			$detail_auditor = $this->db->get()->result();
			$peserta[$i] = '';
			foreach ($detail_auditor as $row)
			{
				$peserta[$i] .= $row->posisi_peserta.':'.$row->nama_peserta."\n";
			}

			if ($status == '0')
			{
				if (!$responden)
				{
					$show = true;
				}
				else
				{
					$show = false;
				}
			}
			else if ($status == '1')
			{
				if ($responden)
				{
					$show = true;
				}
				else
				{
					$show = false;
				}
			}
			else
			{
				$show = true;
			}

			if ($show == true)
			{
				$jresponden     = COUNT($responden);
				$jsugestion1    = COUNT($sugestion1);
				$jsugestion2    = COUNT($sugestion2);
				$jsugestion3    = COUNT($sugestion3);
				$jsugestion4    = COUNT($sugestion4);
				$jsugestion5    = COUNT($sugestion5);
				$jsugestion6    = COUNT($sugestion6);
				$jsugestion7    = COUNT($sugestion7);
				$jsugestion8    = COUNT($sugestion8);

				$jsugestion_all = $jsugestion1 + $jsugestion2 + $jsugestion3 + $jsugestion4 + $jsugestion5 + $jsugestion6 + $jsugestion7 + $jsugestion8;
				if ($jsugestion_all > 0)
				{
					$jpsugestion1   = ($jsugestion1 / $jsugestion_all) * 100;
					$jpsugestion2   = ($jsugestion2 / $jsugestion_all) * 100;
					$jpsugestion3   = ($jsugestion3 / $jsugestion_all) * 100;
					$jpsugestion4   = ($jsugestion4 / $jsugestion_all) * 100;
					$jpsugestion5   = ($jsugestion5 / $jsugestion_all) * 100;
					$jpsugestion6   = ($jsugestion6 / $jsugestion_all) * 100;
					$jpsugestion7   = ($jsugestion7 / $jsugestion_all) * 100;
					$jpsugestion8   = ($jsugestion8 / $jsugestion_all) * 100;
				}
				else
				{
					$jpsugestion1   = 0;
					$jpsugestion2   = 0;
					$jpsugestion3   = 0;
					$jpsugestion4   = 0;
					$jpsugestion5   = 0;
					$jpsugestion6   = 0;
					$jpsugestion7   = 0;
					$jpsugestion8   = 0;
				}

				$tresponden     += $jresponden;
				$tsugestion1    += $jsugestion1;
				$tsugestion2    += $jsugestion2;
				$tsugestion3    += $jsugestion3;
				$tsugestion4    += $jsugestion4;
				$tsugestion5    += $jsugestion5;
				$tsugestion6    += $jsugestion6;
				$tsugestion7    += $jsugestion7;
				$tsugestion8    += $jsugestion8;

				$link_survey = site_url().'api/survey/formulir/'.base64_encode($tipe_survey).'/'.base64_encode($result[$i]->id);

				$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
				$excel->getActiveSheet()->setCellValue('B'.$j,$result[$i]->pelaksana);
				$excel->getActiveSheet()->setCellValue('C'.$j,$result[$i]->nomor_st);
				$excel->getActiveSheet()->setCellValue('D'.$j,$result[$i]->judul);
				$excel->getActiveSheet()->setCellValue('E'.$j,$kategori_survey);
				$excel->getActiveSheet()->setCellValue('F'.$j,$result[$i]->sub_tipe_pengawasan);
				$excel->getActiveSheet()->setCellValue('G'.$j,$peserta[$i]);
				$excel->getActiveSheet()->setCellValue('H'.$j,$jresponden);
				$excel->getActiveSheet()->setCellValue('I'.$j,round($jpsugestion1, 2).'% ('.$jsugestion1.')');
				$excel->getActiveSheet()->setCellValue('J'.$j,round($jpsugestion2, 2).'% ('.$jsugestion2.')');
				$excel->getActiveSheet()->setCellValue('K'.$j,round($jpsugestion3, 2).'% ('.$jsugestion3.')');
				$excel->getActiveSheet()->setCellValue('L'.$j,round($jpsugestion4, 2).'% ('.$jsugestion4.')');
				$excel->getActiveSheet()->setCellValue('M'.$j,round($jpsugestion5, 2).'% ('.$jsugestion5.')');
				$excel->getActiveSheet()->setCellValue('N'.$j,round($jpsugestion6, 2).'% ('.$jsugestion6.')');
				$excel->getActiveSheet()->setCellValue('O'.$j,round($jpsugestion7, 2).'% ('.$jsugestion7.')');
				$excel->getActiveSheet()->setCellValue('P'.$j,round($jpsugestion8, 2).'% ('.$jsugestion8.')');
				$excel->getActiveSheet()->setCellValue('Q'.$j,$link_survey);
				$j = $j + 1;
			}

			$j = $j;
		}

		$tsugestion_all = $tsugestion1 + $tsugestion2 + $tsugestion3 + $tsugestion4 + $tsugestion5 + $tsugestion6 + $tsugestion7 + $tsugestion8;
		if ($tsugestion_all > 0)
		{
			$tpsugestion1   = ($tsugestion1 / $tsugestion_all) * 100;
			$tpsugestion2   = ($tsugestion2 / $tsugestion_all) * 100;
			$tpsugestion3   = ($tsugestion3 / $tsugestion_all) * 100;
			$tpsugestion4   = ($tsugestion4 / $tsugestion_all) * 100;
			$tpsugestion5   = ($tsugestion5 / $tsugestion_all) * 100;
			$tpsugestion6   = ($tsugestion6 / $tsugestion_all) * 100;
			$tpsugestion7   = ($tsugestion7 / $tsugestion_all) * 100;
			$tpsugestion8   = ($tsugestion8 / $tsugestion_all) * 100;
		}
		else
		{
			$tpsugestion1   = 0;
			$tpsugestion2   = 0;
			$tpsugestion3   = 0;
			$tpsugestion4   = 0;
			$tpsugestion5   = 0;
			$tpsugestion6   = 0;
			$tpsugestion7   = 0;
			$tpsugestion8   = 0;
		}
		$excel->getActiveSheet()->setCellValue('A'.$j,'Total');
		$excel->getActiveSheet()->mergeCells('A'.$j.':G'.$j);
		$excel->getActiveSheet()->getStyle('A'.$j.':G'.$j)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A'.$j.':G'.$j)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A'.$j.':Q'.$j)->getFont()->setBold(true);

		$excel->getActiveSheet()->setCellValue('A'.$j,'TOTAL');
		$excel->getActiveSheet()->setCellValue('H'.$j,$tresponden);
		$excel->getActiveSheet()->setCellValue('I'.$j,round($tpsugestion1, 2).'% ('.$tsugestion1.')');
		$excel->getActiveSheet()->setCellValue('J'.$j,round($tpsugestion2, 2).'% ('.$tsugestion2.')');
		$excel->getActiveSheet()->setCellValue('K'.$j,round($tpsugestion3, 2).'% ('.$tsugestion3.')');
		$excel->getActiveSheet()->setCellValue('L'.$j,round($tpsugestion4, 2).'% ('.$tsugestion4.')');
		$excel->getActiveSheet()->setCellValue('M'.$j,round($tpsugestion5, 2).'% ('.$tsugestion5.')');
		$excel->getActiveSheet()->setCellValue('N'.$j,round($tpsugestion6, 2).'% ('.$tsugestion6.')');
		$excel->getActiveSheet()->setCellValue('O'.$j,round($tpsugestion7, 2).'% ('.$tsugestion7.')');
		$excel->getActiveSheet()->setCellValue('P'.$j,round($tpsugestion8, 2).'% ('.$tsugestion8.')');
		$excel->getActiveSheet()->setCellValue('Q'.$j,'');

		$excel->getActiveSheet()->getStyle('A1:Q'.$j)->applyFromArray($styleArray);

		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Rekap Survey Kepuasan Auditan");
		$excel->setActiveSheetIndex(0);
		$fileName = "Rekap Survey Kepuasan Auditan Periode ".tanggal2($tanggal_awal)." - ".tanggal2($tanggal_akhir).".xlsx";
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$objWriter->save('php://output');
		exit();
	}

	public function rekap_summary() 
	{
		$this->auth->restrict('Audit.Survey.Rekap_summary');

		if ($this->input->post('cari')) 
		{
			$pelaksana_id  = $this->input->post('pelaksana_id');
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$internal_id   = $this->input->post('internal_id');
			$aspek         = $this->input->post('aspek');
		}
		else
		{
			$pelaksana_id  = 'ALL';
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
			$internal_id   = 'ALL';
			$aspek         = 'ASSURANCE';
		}

		$user_pelaksana = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());
		$result_all        = $this->survey_model->get_survey_responden_all($internal_id, 'ALL', $pelaksana_id, $tanggal_awal, $tanggal_akhir, $user_pelaksana);
		$result_assurance  = $this->survey_model->get_survey_responden_all($internal_id, $aspek, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $user_pelaksana);
		$result_consulting = $this->survey_model->get_survey_responden_all($internal_id, $aspek, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $user_pelaksana);
		Template::set('result_assurance', $result_assurance);
		Template::set('result_consulting', $result_consulting);

		$kepuasan_assurance = $this->survey_model->get_survey_question_summary($tanggal_awal, 'ASSURANCE', '1');
		$kepuasan_consulting = $this->survey_model->get_survey_question_summary($tanggal_awal, 'CONSULTING', '1');
		Template::set('kepuasan_assurance', $kepuasan_assurance);
		Template::set('kepuasan_consulting', $kepuasan_consulting);

		$kepentingan_assurance = $this->survey_model->get_survey_question_summary($tanggal_awal, 'ASSURANCE', '2');
		$kepentingan_consulting = $this->survey_model->get_survey_question_summary($tanggal_awal, 'CONSULTING', '2');
		Template::set('kepentingan_assurance', $kepentingan_assurance);
		Template::set('kepentingan_consulting', $kepentingan_consulting);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 36) 
		{
			$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		}
		else
		{
			if ($user_pelaksana != '') 
			{
				$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$user_pelaksana' ORDER BY nama")->result();
			}
			else
			{
				$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
			}
		}
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_st['ALL'] = 'Pilih Semua';
		foreach ($result_all as $row) { $list_st[$row->internal_id] = $row->nomor_st.' - '.$row->judul; }
		Template::set('list_st', $list_st);

		$list_aspek['ASSURANCE']   = 'Assurance';
		$list_aspek['CONSULTING']   = 'Consulting';
		Template::set('list_aspek', $list_aspek);

		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('internal_id', $internal_id);
		Template::set('aspek', $aspek);
		Template::set('toolbar_title', 'Rekap Survey Summary Responden');
		Template::render('wide_simwas');
	}

	public function detail_responden() 
	{
		$this->auth->restrict('Audit.Survey.Rekap_auditan');
		$internal_id = base64_decode($this->uri->segment(4));
		
		$penugasan = $this->survey_model->get_penugasan($internal_id);
		Template::set('penugasan', $penugasan);

		$responden = $this->survey_model->get_survey_response_auditan($internal_id);
		Template::set('responden', $responden);		

		$header = $this->survey_model->get_survey($responden[0]->survey_id);
		Template::set('header', $header);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title', 'Detail Survey Responden Penugasan');
		Template::render();
	}

	public function detail_sugestion() 
	{
		$this->auth->restrict('Audit.Survey.Rekap_auditan');
		$internal_id = base64_decode($this->uri->segment(4));
		$sugestion   = base64_decode($this->uri->segment(5));
		$persentase  = base64_decode($this->uri->segment(6));
		$tingkat     = base64_decode($this->uri->segment(7));
		
		$penugasan = $this->survey_model->get_penugasan($internal_id);
		Template::set('penugasan', $penugasan);

		$responden = $this->survey_model->get_survey_response_auditan($internal_id);
		Template::set('responden', $responden);		

		$header = $this->survey_model->get_survey($responden[0]->survey_id);
		Template::set('header', $header);

		$sugestion_answer = $this->survey_model->get_survey_sugestion_auditan_group($internal_id, $sugestion);
		Template::set('sugestion_answer', $sugestion_answer);

		Template::set('internal_id', $internal_id);
		Template::set('sugestion', $sugestion);
		Template::set('persentase', $persentase);
		Template::set('tingkat', $tingkat);
		Template::set('toolbar_title', 'Detail Jawaban Responden');
		Template::render();
	}
}