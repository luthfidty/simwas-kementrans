<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Manajemen extends Cms_Controller {

	var $module_path = '/audit';
	var $controller_path = '/manajemen';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit_internal_model', null, true);
		$this->load->model('audit_internal_lokasi_model', null, true);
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
		$this->load->model('audit_internal_plan_anggaran_model', null, true);

		$this->load->model('audit_internal_schedule_room_model', null, true);
		$this->load->model('audit_internal_schedule_detail_model', null, true);

		$this->load->model('audit_internal_spd_model', null, true);
		$this->load->model('audit_internal_spd_pegawai_model', null, true);
		$this->load->model('audit_internal_spd_detail_model', null, true);

		$this->load->model('audit_internal_laporan_pemantauan_model', null, true);

		$this->load->model('espj/spj_model', null, true);
		$this->load->model('survey/survey_model', null, true);
		$this->load->model('tlhp/audit_internal_tlhp_model', null, true);
		$this->load->model('ewai/manajemen_auditor_eksternal_model', null, true);

		$this->load->model('daftar_hadir_model', null, true);
		$this->load->model('daftar_hadir_waktu_model', null, true);
		$this->load->model('daftar_hadir_pegawai_model', null, true);
		$this->load->model('daftar_hadir_lampiran_model', null, true);

		$this->load->model('audit_tsi_lampiran_model', null, true);
	}

	public function daftar_hadir()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->get('id');
		Template::set('daftar_hadir_id', $daftar_hadir_id);

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('detail', $detail);

		$akses  = $this->daftar_hadir_model->get_daftar_hadir_akses($detail->pelaksana_bidang_id);
		Template::set('akses', $akses);

		$list_pelaksana['ALL'] = 'Satuan Kerja';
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

		$list_tim_kerja['ALL'] = 'Tim Kerja';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query as $row) { $list_tim_kerja[$row->id] = $row->nama; }
		Template::set('list_tim_kerja', $list_tim_kerja);

		$list_kategori_kegiatan = array(
			'ALL' => 'Kategori Kegiatan',
			'1'   => 'Kegiatan (Offline)',
			'2'   => 'Kegiatan (Online)',
			'3'   => 'Kegiatan (Hybrid - Online dan Offline)',
		);
		Template::set('list_kategori_kegiatan', $list_kategori_kegiatan);

		$list_tanda_terima = array(
			'ALL' => 'Tanda Terima',
			'1'   => 'Seminar Kit',
		);
		Template::set('list_tanda_terima', $list_tanda_terima);

		$list_kategori = array(
			'ALL' => 'Kategori',
			'1' => 'Penugasan',
			'2' => 'Pengawasan',
			// '3' => 'Lembur',
			'4' => 'RDK',
		);
		Template::set('list_kategori', $list_kategori);

		$list_pegawai = ['' => "Pilih Pegawai"];
		$query_pegawai = $this->daftar_hadir_pegawai_model->get_all_pegawai();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		Template::set('toolbar_title','Daftar Surat Tugas');
		Template::set_view('manajemen/daftar_hadir/index');
		Template::render('wide_simwas');
	}

	public function get_jabatan_by_pegawai($id)
	{
		$query = $this->daftar_hadir_pegawai_model->get_pegawai_by_id($id);
		if ($query) {
			echo json_encode(['jabatan' => $query->jabatan]);
		} else {
			echo json_encode(['jabatan' => '']);
		}
	}


	public function daftar_hadir_list2()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$pelaksana           = $this->input->post('pelaksana');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$kategori_kegiatan   = $this->input->post('kategori_kegiatan');
		$tanda_terima   	 = $this->input->post('tanda_terima');
		$tanggal             = $this->input->post('tanggal');
		$exTanggal           = explode(' - ', $tanggal);
		$tanggal_awal        = date('Y-m-d', strtotime($exTanggal[0]));
		$tanggal_akhir       = date('Y-m-d', strtotime($exTanggal[1]));
		$result              = $this->daftar_hadir_model->get_list_daftar_hadir($pelaksana, $pelaksana_bidang_id, $kategori_kegiatan, $tanda_terima, $tanggal_awal, $tanggal_akhir);
		Template::set('result',$result);

		Template::set_view('manajemen/daftar_hadir/list');
		Template::render();
	}

	public function surat_tugas()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_plan_id = $this->input->get('plan_id');
		$internal_id 	  = $this->input->get('internal_id');
		Template::set('internal_plan_id', $internal_plan_id);
		Template::set('internal_id', $internal_id);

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

		$list_tim_kerja['ALL'] = 'Semua Tim Kerja';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query as $row) { $list_tim_kerja[$row->id] = $row->nama; }
		Template::set('list_tim_kerja', $list_tim_kerja);

		$list_tipe['ALL'] = 'Tipe Penugasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_sub_tipe['ALL'] = 'Sub Tipe Penugasan';
		Template::set('list_sub_tipe', $list_sub_tipe);

		$list_pegawai['ALL'] = 'Semua Pegawai';
		if ($this->auth->role_id() == 4) {
			$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id = '".$this->auth->user_id()."' ORDER BY nama")->result();
		} else {
			$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		}
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		$list_program_prioritas = array(
			'ALL' => 'Semua Pilihan',
			'1'   => 'Program Prioritas',
			'0'   => 'Bukan Program Prioritas',
		);
		Template::set('list_program_prioritas', $list_program_prioritas);

		$list_sppd_anggaran = array(
			'ALL' => 'Semua Jenis Anggaran',
			'1' => 'Anggaran Inspektorat Jenderal',
			'2' => 'Anggaran Non Inspektorat Jenderal',
			'3' => 'Tanpa Anggaran'
		);
		Template::set('list_sppd_anggaran', $list_sppd_anggaran);

		Template::set('toolbar_title','Daftar Surat Tugas');
		Template::set_view('manajemen/surat_tugas/index');
		Template::render('wide_simwas');
	}

	public function surat_tugas_list()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$pelaksana           = $this->input->post('pelaksana');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$tipe_id             = $this->input->post('tipe_id');
		$tipe_sub_id         = $this->input->post('tipe_sub_id');
		$tanggal             = $this->input->post('tanggal');
		$exTanggal           = explode(' - ', $tanggal);
		$tanggal_awal        = date('Y-m-d', strtotime($exTanggal[0]));
		$tanggal_akhir       = date('Y-m-d', strtotime($exTanggal[1]));
		$search_value        = $this->input->post('search_value');
		$pegawai_id          = $this->input->post('pegawai_id');
		$program_prioritas   = $this->input->post('program_prioritas');
		$jenis_anggaran   	 = $this->input->post('jenis_anggaran');
		$result              = $this->audit_internal_surat_tugas_model->get_list_surat_tugas($pelaksana, $pelaksana_bidang_id, $tipe_id, $tipe_sub_id, $tanggal_awal, $tanggal_akhir, $pegawai_id, $program_prioritas, $jenis_anggaran, $search_value);
		Template::set('result',$result);

		Template::set_view('manajemen/surat_tugas/list');
		Template::render();
	}

	public function surat_tugas_excel()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$pelaksana           = $this->input->post('pelaksana');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$tipe_id             = $this->input->post('tipe_id');
		$tipe_sub_id         = $this->input->post('tipe_sub_id');
		$tanggal             = $this->input->post('tanggal');
		$exTanggal           = explode(' - ', $tanggal);
		$tanggal_awal        = date('Y-m-d', strtotime($exTanggal[0]));
		$tanggal_akhir       = date('Y-m-d', strtotime($exTanggal[1]));
		$search_value        = $this->input->post('search_value');
		$pegawai_id          = $this->input->post('pegawai_id');
		$program_prioritas   = $this->input->post('program_prioritas');
		$jenis_anggaran   	 = $this->input->post('jenis_anggaran');
		$records             = $this->audit_internal_surat_tugas_model->get_list_surat_tugas($pelaksana, $pelaksana_bidang_id, $tipe_id, $tipe_sub_id, $tanggal_awal, $tanggal_akhir, $pegawai_id, $program_prioritas, $jenis_anggaran, $search_value);

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard = new PHPExcel_Helper_HTML;
		
		$excel->getActiveSheet()->setCellValue('A1','MONITORING DAN EVALUASI PROGRAM KERJA');
		$excel->getActiveSheet()->mergeCells('A1:AB1');

		$excel->getActiveSheet()->setCellValue('A2','No.');
		$excel->getActiveSheet()->mergeCells('A2:A3');

		$excel->getActiveSheet()->setCellValue('B2','Satuan Kerja');
		$excel->getActiveSheet()->mergeCells('B2:B3');

		$excel->getActiveSheet()->setCellValue('C2','Tim Kerja');
		$excel->getActiveSheet()->mergeCells('C2:C3');

		$excel->getActiveSheet()->setCellValue('D2','Indikator PK');
		$excel->getActiveSheet()->mergeCells('D2:D3');

		$excel->getActiveSheet()->setCellValue('E2','Resiko Kegiatan');
		$excel->getActiveSheet()->mergeCells('E2:E3');

		$excel->getActiveSheet()->setCellValue('F2','Rincian Output');
		$excel->getActiveSheet()->mergeCells('F2:F3');

		$excel->getActiveSheet()->setCellValue('G2','Indikator RO');
		$excel->getActiveSheet()->mergeCells('G2:G3');

		$excel->getActiveSheet()->setCellValue('H2','Detail RO');
		$excel->getActiveSheet()->mergeCells('H2:H3');

		$excel->getActiveSheet()->setCellValue('I2','Sub Detail RO');
		$excel->getActiveSheet()->mergeCells('I2:I3');

		$excel->getActiveSheet()->setCellValue('J2','Rincian Kegiatan');
		$excel->getActiveSheet()->mergeCells('J2:J3');

		$excel->getActiveSheet()->setCellValue('K2','Tujuan Kegiatan');
		$excel->getActiveSheet()->mergeCells('K2:K3');

		$excel->getActiveSheet()->setCellValue('L2','Anggaran');
		$excel->getActiveSheet()->mergeCells('L2:L3');

		$excel->getActiveSheet()->setCellValue('M2','No. Surat Tugas');
		$excel->getActiveSheet()->mergeCells('M2:M3');

		$excel->getActiveSheet()->setCellValue('N2','Tanggal');
		$excel->getActiveSheet()->mergeCells('N2:N3');

		$excel->getActiveSheet()->setCellValue('O2','Kegiatan');
		$excel->getActiveSheet()->mergeCells('O2:O3');

		$excel->getActiveSheet()->setCellValue('P2','Jenis Kegiatan');
		$excel->getActiveSheet()->mergeCells('P2:P3');

		$excel->getActiveSheet()->setCellValue('Q2','Lokasi');
		$excel->getActiveSheet()->mergeCells('Q2:Q3');

		$excel->getActiveSheet()->setCellValue('R2','Tanggal Kegiatan');
		$excel->getActiveSheet()->mergeCells('R2:V2');

		$excel->getActiveSheet()->setCellValue('R3','Mulai');
		$excel->getActiveSheet()->mergeCells('R3:S3');

		$excel->getActiveSheet()->setCellValue('T3','Berakhir');
		$excel->getActiveSheet()->mergeCells('T3:U3');

		$excel->getActiveSheet()->setCellValue('V3','Waktu (Hari)');

		$excel->getActiveSheet()->setCellValue('W2','Tim');
		$excel->getActiveSheet()->mergeCells('W2:X2');

		$excel->getActiveSheet()->setCellValue('W3','Jumlah Anggota Tim');
		$excel->getActiveSheet()->setCellValue('X3','Pelaksana');

		$excel->getActiveSheet()->setCellValue('Y2','Laporan');
		$excel->getActiveSheet()->mergeCells('Y2:AA2');

		$excel->getActiveSheet()->setCellValue('Y3','Status');

		$excel->getActiveSheet()->setCellValue('Z3','Link Laporan');

		$excel->getActiveSheet()->setCellValue('AA3','Tanggal');

		$excel->getActiveSheet()->setCellValue('AB2','Realisasi Dana');
		$excel->getActiveSheet()->mergeCells('AB2:AC2');

		$excel->getActiveSheet()->setCellValue('AB3','ITJEN');
		$excel->getActiveSheet()->setCellValue('AC3','Non ITJEN');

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
		$excel->getActiveSheet()->setCellValue('U4','21');
		$excel->getActiveSheet()->setCellValue('V4','22');
		$excel->getActiveSheet()->setCellValue('W4','23');
		$excel->getActiveSheet()->setCellValue('X4','24');
		$excel->getActiveSheet()->setCellValue('Y4','25');
		$excel->getActiveSheet()->setCellValue('Z4','26');
		$excel->getActiveSheet()->setCellValue('AA4','27');
		$excel->getActiveSheet()->setCellValue('AB4','28');
		$excel->getActiveSheet()->setCellValue('AC4','29');

		$excel->getActiveSheet()->getStyle('A1:AC4')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:AC4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:AC4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('B5:AC999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('B5:AC999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A5:A999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A5:A999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle("A1:AC1")->getFont()->setSize(22);
		$excel->getActiveSheet()->getStyle('A1:AC999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getStyle('A2:AC3')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('FFC300');
		$excel->getActiveSheet()->getStyle('A4:AC4')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('D5D8DC');

		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(25);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(25);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('X')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('Z')->setWidth(50);

		$jumlah_data= count($records);
		$no = 1;
		for ($i=0; $i < $jumlah_data; $i++)
		{
			$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama");
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
			$this->db->where("a.internal_id", $records[$i]->id);
			$this->db->where("a.deleted",0);
			$lokasi = $this->db->get()->result();
			$lokasi_kegiatan[$i] = '';
			if ($lokasi)
			{
				foreach ($lokasi as $row_lokasi)
				{
					$lokasi_kegiatan[$i] .= $row_lokasi->provinsi_nama.", ".$row_lokasi->kota_nama."\n\n";
				}
			}
			else
			{
				$lokasi_kegiatan[$i] = $records[$i]->provinsi_kegiatan.', '.$records[$i]->tujuan_kegiatan;
			}

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $records[$i]->id);
			$detail_auditor = $this->db->get()->result();
			$peserta[$i] = '';
			foreach ($detail_auditor as $row)
			{
				$peserta[$i] .= $row->nama_peserta.", ";
			}

			$ex_start_date 		= explode('-', $records[$i]->start_date);
			$start_date_tanggal = $ex_start_date[2];
			$start_date_bulan   = date('M', strtotime($records[$i]->start_date));

			$ex_end_date 		= explode('-', $records[$i]->end_date);
			$end_date_tanggal 	= $ex_end_date[2];
			$end_date_bulan   	= date('M', strtotime($records[$i]->end_date));

			$awal         = new DateTime($records[$i]->start_date);
			$akhir        = new DateTime($records[$i]->end_date);
			$interval     = $awal->diff($akhir);
			$jumlah_hari  = $interval->days + 1;

			if ($records[$i]->file_pendukung != '')
			{
				$status_file_pendukung  = 'Ada';
				$tanggal_file_pendukung = $records[$i]->tanggal_upload;

				$this->db->select("*", false);
				$this->db->from("z_audit_internal_lampiran");
				$this->db->where("internal_id", $records[$i]->id);
				$this->db->where("kategori", "LAPORAN PENUGASAN");
				$this->db->where("deleted", 0);
				$lampiran_penugasan = $this->db->get()->result();
				if ($lampiran_penugasan)
				{
					$link_file_pendukung   	= '';
					foreach ($lampiran_penugasan as $row)
					{
						$link_file_pendukung .= base_url().'uploads/lampiran/'.$row->file_pendukung."\n\n";
					}
				}
				else
				{
					$link_file_pendukung   	= '';
				}
			}
			else
			{
				if ($records[$i]->file_pendukung_draft != '')
				{
					$status_file_pendukung  = 'Drafting';
					$link_file_pendukung   	= base_url().'uploads/lampiran/'.$records[$i]->file_pendukung_draft;
					$tanggal_file_pendukung = $records[$i]->tanggal_upload_draft;

					$this->db->select("*", false);
					$this->db->from("z_audit_internal_lampiran");
					$this->db->where("internal_id", $records[$i]->id);
					$this->db->where("kategori", "DRAFT LAPORAN PENUGASAN");
					$this->db->where("deleted", 0);
					$lampiran_penugasan = $this->db->get()->result();
					if ($lampiran_penugasan)
					{
						$link_file_pendukung   	= '';
						foreach ($lampiran_penugasan as $row)
						{
							$link_file_pendukung .= base_url().'uploads/lampiran/'.$row->file_pendukung."\n\n";
						}
					}
					else
					{
						$link_file_pendukung   	= '';
					}
				}
				else
				{
					if (strtotime($records[$i]->end_date) < strtotime(date('Y-m-d')))
					{
						$status_file_pendukung  = 'Belum Ada';
						$link_file_pendukung    = '';
						$tanggal_file_pendukung = '';
					}
					else
					{
						$status_file_pendukung  = 'Dalam Proses';
						$link_file_pendukung    = '';
						$tanggal_file_pendukung = '';
					}
				}
			}

			if ($records[$i]->jenis_anggaran == 1)
			{
				$anggaran_itjen    = 'Ya';
				$anggaran_nonitjen = 'Tidak';
			}
			else
			{
				$anggaran_itjen    = 'Tidak';
				$anggaran_nonitjen = 'Ya';
			}

			if (trim($records[$i]->judul) != '')
			{
				$tugas  = $this->htmlToPlainText($records[$i]->judul);
			}
			else
			{
				$tugas  = $this->htmlToPlainText($records[$i]->tugas);
			}

			$j = $i+5;
			$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
			$excel->getActiveSheet()->setCellValue('B'.$j,$records[$i]->satuan_kerja);
			$excel->getActiveSheet()->setCellValue('C'.$j,$records[$i]->tim_kerja);
			$excel->getActiveSheet()->setCellValue('D'.$j,$records[$i]->indikator_pk);
			$excel->getActiveSheet()->setCellValue('E'.$j,$records[$i]->risiko_kejadian);
			$excel->getActiveSheet()->setCellValue('F'.$j,$records[$i]->rincian_output);
			$excel->getActiveSheet()->setCellValue('G'.$j,$records[$i]->indikator_ro);
			$excel->getActiveSheet()->setCellValue('H'.$j,$records[$i]->detail_ro);
			$excel->getActiveSheet()->setCellValue('I'.$j,$records[$i]->sub_detail_ro);
			$excel->getActiveSheet()->setCellValue('J'.$j,$this->htmlToPlainText($records[$i]->rincian_tahapan));
			$excel->getActiveSheet()->setCellValue('K'.$j,$records[$i]->tujuan);
			$excel->getActiveSheet()->setCellValue('L'.$j,$records[$i]->anggaran_nominal);
			$excel->getActiveSheet()->setCellValue('M'.$j,$records[$i]->st_nomor);
			$excel->getActiveSheet()->setCellValue('N'.$j,tanggal($records[$i]->tanggal_surat_tugas));
			$excel->getActiveSheet()->setCellValue('O'.$j,$tugas);
			$excel->getActiveSheet()->setCellValue('P'.$j,$records[$i]->tipe_pengawasan.' - '.$records[$i]->sub_tipe_pengawasan);
			$excel->getActiveSheet()->setCellValue('Q'.$j,$lokasi_kegiatan[$i]);
			$excel->getActiveSheet()->setCellValue('R'.$j,$start_date_tanggal);
			$excel->getActiveSheet()->setCellValue('S'.$j,$start_date_bulan);
			$excel->getActiveSheet()->setCellValue('T'.$j,$end_date_tanggal);
			$excel->getActiveSheet()->setCellValue('U'.$j,$end_date_bulan);
			$excel->getActiveSheet()->setCellValue('V'.$j,$jumlah_hari);
			$excel->getActiveSheet()->setCellValue('W'.$j,COUNT($detail_auditor));
			$excel->getActiveSheet()->setCellValue('X'.$j,$peserta[$i]);
			$excel->getActiveSheet()->setCellValue('Y'.$j,$status_file_pendukung);
			$excel->getActiveSheet()->setCellValue('Z'.$j,$link_file_pendukung);
			$excel->getActiveSheet()->setCellValue('AA'.$j,$tanggal_file_pendukung);
			$excel->getActiveSheet()->setCellValue('AB'.$j,$anggaran_itjen);
			$excel->getActiveSheet()->setCellValue('AC'.$j,$anggaran_nonitjen);
		}
		ob_start();
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		$xlsData = ob_get_contents();
		ob_end_clean();

		$response['file']    = 'data:application/vnd.ms-excel;base64,'.base64_encode($xlsData);
		$response['status']  = 'success';
		$response['msg']     = 'Penugasan berhasil kerja telah diexport';
		die(json_encode($response));
	}

	public function surat_tugas_lampiran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$kategori    = base64_decode($this->uri->segment(5));

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('header', $header);

		$surat_tugas = $this->audit_internal_surat_tugas_model->get_surat_tugas_detail($internal_id);
		Template::set('surat_tugas', $surat_tugas);

		$lampiran = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'LAPORAN PENUGASAN');
		Template::set('lampiran',$lampiran);

		$serah_terima = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'BUKTI SERAH TERIMA');
		Template::set('serah_terima',$serah_terima);

		$draft_lampiran = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('draft_lampiran',$draft_lampiran);

		$file_notula = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'NOTULA');
		Template::set('file_notula',$file_notula);

		$file_undangan = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'UNDANGAN');
		Template::set('file_undangan',$file_undangan);

		$file_daftarhadir = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'DAFTAR HADIR');
		Template::set('file_daftarhadir',$file_daftarhadir);

		$file_narsum = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'BAHAN NARASUMBER');
		Template::set('file_narsum',$file_narsum);

		$file_pendukung = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('file_pendukung',$file_pendukung);

		Template::set('internal_id',$internal_id);
		Template::set('kategori',$kategori);
		Template::set_view('manajemen/surat_tugas/list_lampiran');
		Template::render();
	}

	public function surat_tugas_opsi_cetak()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		Template::set('internal_id',$internal_id);
		Template::set('toolbar_title', 'Opsi Format Cetak');
		Template::set_view('manajemen/surat_tugas/opsi_cetak');
		Template::render();
	}

	public function surat_tugas_lampiran_form()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$kategori 	 = base64_decode($this->uri->segment(5));

		$database_tl = array(
			''  => 'Pilih',
			'1' => 'YA',
			'0' => 'TIDAK',
		);
		Template::set('database_tl', $database_tl);

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('header', $header);

		Template::set('internal_id',$internal_id);
		Template::set('kategori',$kategori);
		Template::set('toolbar_title','Manage Lampiran - '.ucwords(strtolower($kategori)));
		Template::set_view('manajemen/surat_tugas/form_lampiran');
		Template::render();
	}

	public function form_lampiran_tsi()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');

		Template::set('toolbar_title','Manage Lampiran TSI ');
		Template::set_view('manajemen/surat_tugas/form_lampiran_tsi');
		Template::render();
	}

	public function surat_tugas_lampiran_delete()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		$kategori 	 = $this->input->post('kategori');
		$lampiran_id = $this->input->post('lampiran_id');
		if ($kategori == 'SURAT PENUGASAN') {
			$cek_st = $this->audit_internal_surat_tugas_model->get_surat_tugas_detail($internal_id);
			if ($cek_st)
			{
				$data = array(
					'file_pendukung' 	=> null,
					'modified_by' 	    => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on' 	    => date('Y-m-d H:i:s', time())
				);
				$this->db->where("id", $cek_st->id);
				$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);
			}
		} else {
			$data = array(
				'deleted' 			=> 1, 
				'modified_by' 		=> $this->auth->user_id(), 
				'modified_username' => $this->auth->user_name(), 
				'modified_on' 		=> date('Y-m-d H:i:s', time()), 
			);
			$this->db->where("id", $lampiran_id);
			$hasil = $this->db->update("z_audit_internal_lampiran", $data);
		}
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Lampiran berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Lampiran gagal dihapus';
		}

		die(json_encode($result));
	}

	public function surat_tugas_lampiran_save()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = $this->input->post('internal_id');
		$kategori        = $this->input->post('kategori');
		$keterangan      = $this->input->post('keterangan');
		$tanggal         = $this->input->post('tanggal_serah_terima');
		$database_tl     = $this->input->post('database_tl');
		$tanggal_laporan = $this->input->post('tanggal_laporan');
		$uploaddir 	     = './uploads/lampiran/';
		$fileStatus      = false;

		if ($tanggal_laporan == '') { $tanggal_laporan = null; }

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
				$ext_file 	= pathinfo($nama_file, PATHINFO_EXTENSION);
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
						if ($kategori == 'SURAT PENUGASAN') {
							$data = array(
								'internal_id'    => $internal_id,
								'file_pendukung' => $upload['file_name'],
								'keterangan'     => $keterangan,
							);

							$cek_st = $this->audit_internal_surat_tugas_model->get_surat_tugas_detail($internal_id);
							if ($cek_st)
							{
								$data['modified_by']       = $this->auth->user_id();
								$data['modified_username'] = $this->auth->user_name();
								$data['modified_on']       = date('Y-m-d H:i:s', time());
								$this->db->where("id", $cek_st->id);
								$this->db->update("z_audit_internal_surat_tugas", $data);
							}
							else
							{
								$data['created_by']       = $this->auth->user_id();
								$data['created_username'] = $this->auth->user_name();
								$data['created_on']       = date('Y-m-d H:i:s', time());
								$this->audit_internal_surat_tugas_model->insert($data);
							}
						} else {
							$data = array(
								'kode' 		      => $internal_id,
								'internal_id'     => $internal_id,
								'kategori' 	      => $kategori,
								'tanggal' 		  => $tanggal_laporan,
								'keterangan'      => $keterangan,
							);
							$data['file_pendukung']   = $upload['file_name'];
							$data['file_ukuran']      = $size_file;
							$data['file_tipe']        = strtolower($ext_file);
							$data['created_by']       = $this->auth->user_id();
							$data['created_username'] = $this->auth->user_name();
							if ($kategori == 'BUKTI SERAH TERIMA') {
								$data['created_on']   = $tanggal.' '.date('H:i:s', time());
							} else {
								$data['created_on']   = date('Y-m-d H:i:s', time());
							}
							$this->audit_internal_lampiran_model->insert($data);
						}
					}
				}
			}
        }

		if ($fileStatus) {
			$cek = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
			if ($cek) {
				if ($database_tl != '') {
					if ($cek->tipe_id == 1) {
						$database_tl = 1;
					}
	
					$data_internal = array(
						'database_tl' => $database_tl,
					);
					$this->db->where("id", $cek->id);
					$this->db->update("z_audit_internal", $data_internal);
				}

				if ($kategori == 'LAPORAN PENUGASAN' && $cek->survey == 1) {
					$this->save_share_penugasan_survey_pic();
				}
			}

			$result['internal_id'] = $internal_id;
			$result['kategori']    = $kategori;
			$result['status']      = 'success';
			$result['msg']         = ucwords(strtolower($kategori)).' Berhasil Diunggah';
		} else {
			$result['internal_id'] = $internal_id;
			$result['kategori']    = $kategori;
			$result['status']      = 'error';
			$result['msg']         = ucwords(strtolower($kategori)).' Gagal Diunggah';
		}

		die(json_encode($result));
	}

	public function surat_tugas_database_tl_change()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		$database_tl = $this->input->post('database_tl');

		$cek = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		if ($cek) {
			$data = array(
				"database_tl"     	=> $database_tl,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);

			$this->db->where("id", $internal_id);
			$hasil = $this->db->update("z_audit_internal", $data);
			if ($hasil) {
				$result['status'] = 'success';
				if ($database_tl == 1) {
					$result['msg'] = 'Surat tugas masuk database TL';
				} else {
					$result['msg'] = 'Surat tugas tidak masuk database TL';
				}
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Ada kesalahan, silahkan dicoba kembali';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Surat tugas tidak ditemukan';
		}
		die(json_encode($result));
	}

	public function surat_tugas_pengawasan_change()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		$pengawasan  = $this->input->post('pengawasan');

		$cek = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		if ($cek) {
			$data = array(
				"pengawasan"        => $pengawasan,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);

			$this->db->where("id", $internal_id);
			$hasil = $this->db->update("z_audit_internal", $data);
			if ($hasil) {
				$result['status'] = 'success';
				if ($pengawasan == 1) {
					$result['msg'] = 'Surat tugas di set dokumen pengawasan';
				} else {
					$result['msg'] = 'Surat tugas tidak di set dokumen pengawasan';
				}
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Ada kesalahan, silahkan dicoba kembali';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Surat tugas tidak ditemukan';
		}
		die(json_encode($result));
	}
	
	public function surat_tugas_survey_change()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		$survey 	 = $this->input->post('survey');

		$cek = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		if ($cek) {
			$data = array(
				"survey"     		=> $survey,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);

			$this->db->where("id", $internal_id);
			$hasil = $this->db->update("z_audit_internal", $data);
			if ($hasil) {
				$result['status'] = 'success';
				if ($survey == 1) {
					$result['msg'] = 'Surat tugas di set survey pengawasan';
				} else {
					$result['msg'] = 'Surat tugas tidak di set survey pengawasan';
				}
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Ada kesalahan, silahkan dicoba kembali';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Surat tugas tidak ditemukan';
		}
		die(json_encode($result));
	}

	public function surat_tugas_histori()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$result = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_histori($internal_id, 'KOMENTAR');
		Template::set('result',$result);

		Template::set('internal_id',$internal_id);
		Template::set_view('manajemen/surat_tugas/list_histori');
		Template::render();
	}

	public function surat_tugas_delete()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		$data = array(
			'deleted' 			=> 1, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $internal_id);
		$hasil = $this->db->update("z_audit_internal", $data);
		if ($hasil) {
			$header   = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
			$cek_plan = $this->audit_internal_surat_tugas_model->cek_list_surat_tugas_perencanaan($header->internal_plan_id);
			if ($cek_plan)
			{
				$cek_realisasi = $this->audit_internal_surat_tugas_model->cek_list_surat_tugas_realisasi($header->internal_plan_id);
				if (!$cek_realisasi) {
					$data_plan['realisasi']         = 0;
					$data_plan['modified_by']       = $this->auth->user_id();
					$data_plan['modified_username'] = $this->auth->user_name();
					$data_plan['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $cek_plan->id);
					$this->db->update("z_audit_internal_plan", $data_plan);
				}
			}
			$result['status'] = 'success';
			$result['msg']    = 'Penugasan berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Penugasan gagal dihapus';
		}

		die(json_encode($result));
	}

	public function surat_tugas_perencanaan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('header', $header);

		$pk = $this->audit_internal_surat_tugas_model->get_surat_tugas_perencanaan($header->kode);
		Template::set('pk', $pk);

		Template::set_view('manajemen/surat_tugas/detail_perencanaan');
		Template::render();
	}

	public function surat_tugas_pelaksanaan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		Template::set('internal_id', $internal_id);

		//PKA
		$jumlah_pka_all = $this->audit_internal_model->jumlah_pka_all($internal_id);
		$jumlah_pka_done = $this->audit_internal_model->jumlah_pka_done($internal_id);
		Template::set('jumlah_pka_all', $jumlah_pka_all);
		Template::set('jumlah_pka_done', $jumlah_pka_done);

		//OBRIK
		$jumlah_obrik_all = $this->audit_internal_model->jumlah_obrik_all($internal_id);
		$jumlah_obrik_done = $this->audit_internal_model->jumlah_obrik_done($internal_id);
		Template::set('jumlah_obrik_all', $jumlah_obrik_all);
		Template::set('jumlah_obrik_done', $jumlah_obrik_done);

		//TAO
		$jumlah_tao_all = $this->audit_internal_model->jumlah_tao_all($internal_id);
		$jumlah_tao_done = $this->audit_internal_model->jumlah_tao_done($internal_id);
		Template::set('jumlah_tao_all', $jumlah_tao_all);
		Template::set('jumlah_tao_done', $jumlah_tao_done);

		//KKSAR1
		$jumlah_kksar1_all = $this->audit_internal_model->jumlah_kksar1_all($internal_id);
		$jumlah_kksar1_done = $this->audit_internal_model->jumlah_kksar1_done($internal_id);
		Template::set('jumlah_kksar1_all', $jumlah_kksar1_all);
		Template::set('jumlah_kksar1_done', $jumlah_kksar1_done);

		//KKSAR3
		$jumlah_kksar3_all = $this->audit_internal_model->jumlah_kksar3_all($internal_id);
		$jumlah_kksar3_done = $this->audit_internal_model->jumlah_kksar3_done($internal_id);
		Template::set('jumlah_kksar3_all', $jumlah_kksar3_all);
		Template::set('jumlah_kksar3_done', $jumlah_kksar3_done);

		//Tanggapan
		$jumlah_tanggapan_all = $this->audit_internal_model->jumlah_tanggapan_all($internal_id);
		$jumlah_tanggapan_done = $this->audit_internal_model->jumlah_tanggapan_done($internal_id);
		Template::set('jumlah_tanggapan_all', $jumlah_tanggapan_all);
		Template::set('jumlah_tanggapan_done', $jumlah_tanggapan_done);

		//LHP Konsep
		$jumlah_lhp_konsep_all = $this->audit_internal_model->jumlah_lhp_konsep_all($internal_id);
		$jumlah_lhp_konsep_done = $this->audit_internal_model->jumlah_lhp_konsep_done($internal_id);
		Template::set('jumlah_lhp_konsep_all', $jumlah_lhp_konsep_all);
		Template::set('jumlah_lhp_konsep_done', $jumlah_lhp_konsep_done);

		//LHP Final
		$jumlah_lhp_final_all = $this->audit_internal_model->jumlah_lhp_final_all($internal_id);
		$jumlah_lhp_final_done = $this->audit_internal_model->jumlah_lhp_final_done($internal_id);
		Template::set('jumlah_lhp_final_all', $jumlah_lhp_final_all);
		Template::set('jumlah_lhp_final_done', $jumlah_lhp_final_done);

		Template::set_view('manajemen/surat_tugas/detail_pelaksanaan');
		Template::render();
	}

	public function surat_tugas_perencanaan_anggaran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('header', $header);

		$detail_lokasi = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lokasi($internal_id);
		Template::set('detail_lokasi', $detail_lokasi);

		Template::set('internal_id', $internal_id);
		Template::set_view('manajemen/surat_tugas/form_perencanaan_anggaran');
		Template::render();
	}

	public function surat_tugas_perencanaan_anggaran_manage()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 		= base64_decode($this->uri->segment(4));
		$internal_lokasi_id = base64_decode($this->uri->segment(5));

		$detail 		  = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('detail', $detail);

		$detail_peserta   = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_pelaksana($internal_id, 'ALL');
		Template::set('detail_peserta', $detail_peserta);

		$detail_eksternal = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_pelaksana($internal_id, 'EKSTERNAL');
		Template::set('detail_eksternal', $detail_eksternal);

		$detail_eksternal = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_pelaksana($internal_id, 'EKSTERNAL');
		Template::set('detail_eksternal', $detail_eksternal);

		$detail_lokasi    = $this->audit_internal_surat_tugas_model->get_surat_tugas_lokasi_detail($internal_lokasi_id);
		Template::set('detail_lokasi', $detail_lokasi);

		$daftar_transportasi = $this->audit_internal_surat_tugas_model->get_list_perencanaan_anggaran($internal_id, 1, $detail_lokasi->negara_id, $detail_lokasi->provinsi_id, $detail_lokasi->kabkota_id);
		Template::set('daftar_transportasi', $daftar_transportasi);

		$daftar_harian = $this->audit_internal_surat_tugas_model->get_list_perencanaan_anggaran($internal_id, 2, $detail_lokasi->negara_id, $detail_lokasi->provinsi_id, $detail_lokasi->kabkota_id);
		Template::set('daftar_harian', $daftar_harian);

		$daftar_pmeeting = $this->audit_internal_surat_tugas_model->get_list_perencanaan_anggaran($internal_id, 8, $detail_lokasi->negara_id, $detail_lokasi->provinsi_id, $detail_lokasi->kabkota_id);
		Template::set('daftar_pmeeting', $daftar_pmeeting);

		$daftar_penginapan = $this->audit_internal_surat_tugas_model->get_list_perencanaan_anggaran($internal_id, 3, $detail_lokasi->negara_id, $detail_lokasi->provinsi_id, $detail_lokasi->kabkota_id);
		Template::set('daftar_penginapan', $daftar_penginapan);

		$daftar_representasi = $this->audit_internal_surat_tugas_model->get_list_perencanaan_anggaran($internal_id, 4, $detail_lokasi->negara_id, $detail_lokasi->provinsi_id, $detail_lokasi->kabkota_id);
		Template::set('daftar_representasi', $daftar_representasi);

		$daftar_narsum = $this->audit_internal_surat_tugas_model->get_list_perencanaan_anggaran($internal_id, 6, $detail_lokasi->negara_id, $detail_lokasi->provinsi_id, $detail_lokasi->kabkota_id);
		Template::set('daftar_narsum', $daftar_narsum);

		$daftar_lain = $this->audit_internal_surat_tugas_model->get_list_perencanaan_anggaran($internal_id, 7, $detail_lokasi->negara_id, $detail_lokasi->provinsi_id, $detail_lokasi->kabkota_id);
		Template::set('daftar_lain', $daftar_lain);

		$tahun = $detail->tahun;

		$list_lokasi['0'] = 'Pilih Tujuan';
		$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
		foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = strtoupper($row->nama_kabkota); }
		Template::set('list_lokasi', $list_lokasi);

		$list_transportasi = array(
			'' => 'Pilih Jenis Transportasi',
			'1' => 'JABODETABEK',
			'2' => 'PESAWAT',
			'3' => 'TAXI',
			'4' => 'SEWA',
		);
		Template::set('list_transportasi', $list_transportasi);

		$list_paket_meeting = array(
			'' => 'Pilih Paket Meeting',
			'1' => 'HALFDAY',
			'2' => 'FULLDAY',
			'3' => 'FULLBOARD',
		);
		Template::set('list_paket_meeting', $list_paket_meeting);

		$list_sbm_representasi = array(
			'' => 'Pilih Uang Representasi',
			'Uang Representasi Eselon I' => 'Uang Representasi Eselon I',
			'Uang Representasi Eselon II' => 'Uang Representasi Eselon II',
		);
		Template::set('list_sbm_representasi', $list_sbm_representasi);

		$list_spj_kategori[''] = 'Pilih Kategori SPJ';
		$query_kategori_spj = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0")->result();
		foreach ($query_kategori_spj as $row) { $list_spj_kategori[$row->id] = $row->nama; }
		Template::set('list_spj_kategori', $list_spj_kategori);

		$list_sbm_honorarium_narasumber[''] = 'Pilih Kategori Narasumber';
		$query_sbm_honorarium = $this->db->query("SELECT * FROM z_parameter_sbm_honorarium_narasumber WHERE deleted = 0 AND tahun = '$tahun'")->result();
		foreach ($query_sbm_honorarium as $row) { $list_sbm_honorarium_narasumber[$row->id] = $row->nama; }
		Template::set('list_sbm_honorarium_narasumber', $list_sbm_honorarium_narasumber);

		$list_sbm_lain[''] = 'Pilih Jenis Biaya';
		$query_sbm_lain = $this->db->query("SELECT * FROM z_parameter_sbm_mapping_lain a JOIN z_parameter_sbm_lain b ON a.sbm_lain_id = b.id AND b.deleted = 0 WHERE a.deleted = 0 AND a.tahun = '$tahun'")->result();
		foreach ($query_sbm_lain as $row) { $list_sbm_lain[$row->sbm_lain_id] = $row->nama; }
		Template::set('list_sbm_lain', $list_sbm_lain);

		$tgl1         = new DateTime($detail->start_date);
		$tgl2         = new DateTime($detail->end_date);
		$jumlah_hari  = $tgl2->diff($tgl1)->days + 1;
		Template::set('jumlah_hari', $jumlah_hari);

		Template::set('internal_id', $internal_id);
		Template::set('internal_lokasi_id', $internal_lokasi_id);
		Template::set_view('manajemen/surat_tugas/form_perencanaan_anggaran_manage');
		Template::render();
	}

	public function surat_tugas_perencanaan_anggaran_save()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		$return = $this->save_perencanaan_anggaran();
		if ($return) {
			Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Mapping Perencanaan Anggaran'), base64_encode('Perencanaan anggaran telah simpan'), base64_encode(null));

			$result['internal_id'] = $internal_id;
			$result['status']      = 'success';
			$result['msg']         = 'Perencanaan Anggaran Berhasil Disimpan';
		} else {
			$result['internal_id'] = $internal_id;
			$result['status']      = 'error';
			$result['msg']         = 'Perencanaan Anggaran Gagal Disimpan Silahkan Isi Data Terlebih Dahulu';
		}
		die(json_encode($result));
	}

	public function surat_tugas_save()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id           			= $this->input->post('id');
		$internal_id        	= $this->input->post('internal_id');
		$nomor 					= $this->input->post('nomor');
		$tanggal 				= $this->input->post('tanggal_spt');
		$tembusan 				= $this->input->post('tembusan');
		$auditor_id_ttd 		= $this->input->post('auditor_id_ttd');
		$auditor_jabatan_ttd 	= $this->input->post('auditor_jabatan_ttd');
		if ($tanggal != '') { $tanggal = date('Y-m-d', strtotime($tanggal)); } 

		$data = array(
			"internal_id"	   		 => $internal_id,
			"nomor"	   				 => trim($nomor),
			"tanggal"	   			 => $tanggal,
			"tembusan"       		 => $tembusan,
			"auditor_id_ttd"         => $auditor_id_ttd,
			"auditor_jabatan_ttd" 	 => $auditor_jabatan_ttd,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_surat_tugas_model->insert($data);
		}

		if ($hasil) {
			$result['internal_id'] = $internal_id;
			$result['status']      = 'success';
			$result['msg']         = 'Surat tugas berhasil disimpan';
		} else {
			$result['internal_id'] = $internal_id;
			$result['status']      = 'error';
			$result['msg']         = 'Surat tugas gagal disimpan';
		}

		die(json_encode($result));
	}

	public function surat_tugas_update()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id           			  = $this->input->post('id');
		$internal_id        	  = $this->input->post('internal_id');
		$kategori        	      = $this->input->post('kategori');
		if ($kategori == 'tolak') {
			$data['status']       = 3;
			$data['approve_by']   = $this->auth->user_id();
			$data['approve_date'] = date('Y-m-d');
			$subject 			  = 'Penolakan Surat Tugas';
			$message 			  = 'Pengajuan surat tugas telah ditolak atau tidak di setujui';
			$lanjut				  = true;
		} else if ($kategori == 'terima') {
			$data['status']       = 2;
			$data['lock']         = 1;
			$data['approve_by']   = $this->auth->user_id();
			$data['approve_date'] = date('Y-m-d');
			$subject 			  = 'Persetujuan Surat Tugas';
			$message 			  = 'Pengajuan surat tugas telah di setujui';
			$lanjut				  = true;
		} else if ($kategori == 'unlock') {
			$data['status']       = 4;
			$data['lock']         = 0;
			$subject 			  = 'Perubahan Surat Tugas';
			$message 			  = 'Surat tugas telah di buka kembali (Unlock)';
			$lanjut				  = true;
		} else if ($kategori == 'ajukan') {
			$data['status']       = 1;
			$data['propose_by']   = $this->auth->user_id();
			$data['propose_date'] = date('Y-m-d');
			$subject 			  = 'Pengajuan Surat Tugas';
			$message 			  = 'Surat tugas telah di ajukan';
			$lanjut				  = true;
			$cek_rencana 		  = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
			$cek_anggaran 		  = $this->audit_internal_surat_tugas_model->cek_list_surat_tugas_perencanaan_anggaran($internal_id);
			if ($cek_rencana->kode_rencana == '') {
				$lanjut		      = true;
				// $lanjut		      = false;
				// $message 		  = 'Penugasan tidak berbasis perencanaan, silahkan mapping PKPT/PKPP terlebih dahulu';
			} else if (!$cek_anggaran) {
				$cek_st = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
				if ($cek_st) {
					if ($cek_st->jenis_anggaran == 3) {
						# code...
					} else {
						$lanjut		      = false;
						$message 		  = 'Penugasan tidak berbasis perencanaan anggaran, silahkan mapping perencanaan anggaran terlebih dahulu';
					}
				} else {
					$lanjut		      = false;
					$message 		  = 'Penugasan tidak berbasis perencanaan anggaran, silahkan mapping perencanaan anggaran terlebih dahulu';
				}
			}
		} else if ($kategori == 'ajukan_spd') {
			$data['spd']          = 1;
			$subject 			  = 'Surat Perintah Dinas';
			$message 			  = 'Surat perintah perjalanan dinas telah diajukan';
			$lanjut				  = true;
		} else {
			$lanjut				  = false;
			$message 			  = 'Ada kesalahan dalam menyimpan data, silahkan hubungi administrator';
		}
		
		if ($lanjut) {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);

			if ($hasil) {
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode($subject), base64_encode($message), base64_encode(null));
				if ($kategori == 'terima') {
					Modules::run('api/audit/wa_reminder_penugasan2', $internal_id);
				}

				$result['internal_id'] = $internal_id;
				$result['status']      = 'success';
				$result['msg']         = $message;
			} else {
				$result['internal_id'] = $internal_id;
				$result['status']      = 'error';
				$result['msg']         = $message;
			}
		} else {
			$result['internal_id'] = $internal_id;
			$result['status']      = 'error';
			$result['msg']         = $message;
		}

		die(json_encode($result));
	}

	public function surat_tugas_detail()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$this->db->where("deleted", 0);
		$user_auditor = $this->db->get()->row();
		Template::set('user_auditor', $user_auditor);

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('header', $header);

		$lokasi = $this->audit_internal_surat_tugas_model->get_surat_tugas_lokasi($internal_id);
		Template::set('lokasi', $lokasi);

		$pk = $this->audit_internal_surat_tugas_model->get_surat_tugas_perencanaan($header->kode);
		Template::set('pk', $pk);

		$lampiran = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'LAPORAN PENUGASAN');
		Template::set('lampiran',$lampiran);

		$draft_lampiran = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('draft_lampiran',$draft_lampiran);

		$file_pendukung = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('file_pendukung',$file_pendukung);

		$file_laporan = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'LAPORAN PENUGASAN');
		Template::set('file_laporan',$file_laporan);

		$surat_tugas = $this->audit_internal_surat_tugas_model->get_surat_tugas_detail($internal_id);
		Template::set('surat_tugas', $surat_tugas);

		$cek_spd = $this->audit_internal_surat_tugas_model->cek_list_surat_tugas_spd($internal_id);
		Template::set('cek_spd', $cek_spd);

		$cek_anggaran = $this->audit_internal_surat_tugas_model->cek_list_surat_tugas_perencanaan_anggaran($internal_id);
		Template::set('cek_anggaran', $cek_anggaran);

		$list_peserta = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_pelaksana($internal_id, 'ALL');
		Template::set('list_peserta', $list_peserta);

		Template::set('internal_id',$internal_id);
		Template::set_view('manajemen/surat_tugas/detail');
		Template::render();
	}

	public function surat_tugas_perbandingan_anggaran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id   = base64_decode($this->uri->segment(4));

		// Rencana
		$transportasi  = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran_all($internal_id, 1);
		$uang_harian   = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran_all($internal_id, 2);
		$paket_meeting = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran_all($internal_id, 8);
		$penginapan    = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran_all($internal_id, 3);
		$representasi  = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran_all($internal_id, 4);
		$narasumber    = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran_all($internal_id, 6);
		$lain_lain     = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran_all($internal_id, 7);

		$rencana_perjadin     = $transportasi->total + $uang_harian->total + $penginapan->total + $representasi->total;
		$rencana_paketmeeting = $paket_meeting->total;
		$rencana_nonperjadin  = $lain_lain->total;
		$rencana_narasumber   = $narasumber->total;
		$rencana_total        = $rencana_perjadin + $rencana_paketmeeting + $rencana_nonperjadin + $rencana_narasumber;

		// Realisasi
		$realisasi_perjadin     = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($internal_id, 'ALL', 'ALL')->jumlah - $this->spj_model->get_penugasan_perjadin_pegawai_komponen($internal_id, 'ALL', 5)->jumlah;
		$realisasi_paketmeeting = $this->spj_model->get_penugasan_paket_meeting_nilai_all($internal_id, 2)->total;
		$realisasi_nonperjadin  = $this->spj_model->get_penugasan_paket_meeting_nilai_all($internal_id, 1)->total;
		$realisasi_narasumber   = $this->spj_model->get_penugasan_honorarium_narsum_all($internal_id)->jumlah;
		$realisasi_total        = $realisasi_perjadin + $realisasi_paketmeeting + $realisasi_nonperjadin + $realisasi_narasumber;

		// Persentase
		$persen_perjadin        = ($realisasi_perjadin / $rencana_perjadin) * 100;
		$persen_paketmeeting    = ($realisasi_paketmeeting / $rencana_paketmeeting) * 100;
		$persen_nonperjadin     = ($realisasi_nonperjadin / $rencana_nonperjadin) * 100;
		$persen_narasumber      = ($realisasi_narasumber / $rencana_narasumber) * 100;
		$persen_total      		= ($realisasi_total / $rencana_total) * 100;
		if ($rencana_perjadin == 0 || $realisasi_perjadin == 0) { $persen_perjadin = 0; }
		if ($rencana_paketmeeting == 0 || $realisasi_paketmeeting == 0) { $persen_paketmeeting = 0; }
		if ($rencana_nonperjadin == 0 || $realisasi_nonperjadin == 0) { $persen_nonperjadin = 0; }
		if ($rencana_narasumber == 0 || $realisasi_narasumber == 0) { $persen_narasumber = 0; }
		if ($rencana_total == 0 || $realisasi_total == 0) { $persen_total = 0; }

		if ($rencana_perjadin == 0 && $realisasi_perjadin > 0) { $persen_perjadin = 100; }
		if ($rencana_paketmeeting == 0 && $realisasi_paketmeeting > 0) { $persen_paketmeeting = 100; }
		if ($rencana_nonperjadin == 0 && $realisasi_nonperjadin > 0) { $persen_nonperjadin = 100; }
		if ($rencana_narasumber == 0 && $realisasi_narasumber > 0) { $persen_narasumber = 100; }
		if ($rencana_total == 0 && $realisasi_total > 0) { $persen_total = 100; }

		Template::set('rencana_perjadin',$rencana_perjadin);
		Template::set('rencana_paketmeeting',$rencana_paketmeeting);
		Template::set('rencana_nonperjadin',$rencana_nonperjadin);
		Template::set('rencana_narasumber',$rencana_narasumber);
		Template::set('rencana_total',$rencana_total);
		Template::set('realisasi_perjadin',$realisasi_perjadin);
		Template::set('realisasi_paketmeeting',$realisasi_paketmeeting);
		Template::set('realisasi_nonperjadin',$realisasi_nonperjadin);
		Template::set('realisasi_narasumber',$realisasi_narasumber);
		Template::set('realisasi_total',$realisasi_total);
		Template::set('persen_perjadin',$persen_perjadin);
		Template::set('persen_paketmeeting',$persen_paketmeeting);
		Template::set('persen_nonperjadin',$persen_nonperjadin);
		Template::set('persen_narasumber',$persen_narasumber);
		Template::set('persen_total',$persen_total);

		Template::set('internal_id',$internal_id);
		Template::set_view('manajemen/surat_tugas/detail_perbandingan_anggaran');
		Template::render();
	}

	public function surat_tugas_output()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('header', $header);

		$lokasi = $this->audit_internal_surat_tugas_model->get_surat_tugas_lokasi($id);
		Template::set('lokasi', $lokasi);

		$this->db->select("COUNT(*) as jumlah_auditor", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $internal_id);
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
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.internal_schedule_room_id", 0);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("b.posisi_sort");
		$this->db->group_by("b.id");
		$auditor_posisi = $this->db->get()->result();
		Template::set('auditor_posisi', $auditor_posisi);

		$surat_tugas = $this->audit_internal_surat_tugas_model->get_surat_tugas_detail($internal_id);
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0 AND b.sppd_anggaran = 1");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2 AND c.spd = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$cek_spd = $this->db->get()->row();
		Template::set('cek_spd', $cek_spd);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_schedule_room a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_schedule_room_id");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$room = $this->db->get()->result();
		Template::set('room', $room);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$room_schedule = $this->db->get()->result();
		Template::set('room_schedule', $room_schedule);

		$list_auditor_ttd[''] = '== Pilih Satu ==';
		$query_auditor_ttd = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND ttd_st = '1' ORDER BY nama")->result();
		foreach ($query_auditor_ttd as $row) { $list_auditor_ttd[$row->id] = $row->nama; }
		Template::set('list_auditor_ttd', $list_auditor_ttd);

		Template::set('internal_id',$internal_id);
		Template::set_view('manajemen/surat_tugas/output');
		Template::render();
	}

	public function surat_tugas_share_wa()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$detail = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('detail', $detail);

		$detail_auditor = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_pelaksana($internal_id, 'ALL');
		Template::set('detail_auditor', $detail_auditor);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Share Penugasan Via WhatsApp');
		Template::set_view('manajemen/surat_tugas/form_share_penugasan');
		Template::render();
	}

	public function surat_tugas_akses_share_wa()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$daftar_hadir_id = base64_decode($this->uri->segment(5));

		$detail = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('detail', $detail);

		$detail_auditor = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_pelaksana($internal_id, 'ALL');
		Template::set('detail_auditor', $detail_auditor);

		Template::set('internal_id', $internal_id);
		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('toolbar_title','Share Akses Penugasan Via WhatsApp');
		Template::set_view('manajemen/surat_tugas/form_share_penugasan_akses');
		Template::render();
	}

	public function surat_tugas_konfirmasi_share_wa()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$detail = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('detail', $detail);

		$detail_auditor = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_pelaksana($internal_id, 'ALL');
		Template::set('detail_auditor', $detail_auditor);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Share Konfirmasi Penugasan Via WhatsApp');
		Template::set_view('manajemen/surat_tugas/form_share_penugasan_konfirmasi');
		Template::render();
	}

	public function surat_tugas_survey_share_wa()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$detail = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('detail', $detail);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Share Survey Auditee Via WhatsApp');
		Template::set_view('manajemen/surat_tugas/form_share_penugasan_survey');
		Template::render();
	}

	public function save_share_penugasan_survey()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$hasil = $this->save_share_penugasan_survey_pic();
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'PIC Survey berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'PIC Survey gagal disimpan';
		}

		die(json_encode($result));
	}

	public function save_share_penugasan_survey_pic()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		$nama_arr    = $this->input->post('nama');
		$jabatan_arr = $this->input->post('jabatan');
		$satuan_kerja_arr = $this->input->post('satuan_kerja');
		$no_hp_arr   = $this->input->post('no_hp');
		$send_wa_arr = $this->input->post('send_wa');

		// 1. Ambil data PIC lama
		$existing_pic = $this->db->select('id, nama, no_hp')
			->from('z_audit_internal_survey_pic')
			->where('internal_id', $internal_id)
			->where('deleted', 0)
			->get()->result();

		// 2. Buat array nama+no_hp yang baru
		$new_pic_keys = [];
		if ($nama_arr && $no_hp_arr) {
			foreach ($nama_arr as $i => $nama) {
				$nama = trim($nama);
				$no_hp = isset($no_hp_arr[$i]) ? trim($no_hp_arr[$i]) : '';
				if ($nama !== '' && $no_hp !== '') {
					$new_pic_keys[] = strtolower($nama) . '|' . strtolower($no_hp);
				}
			}
		}

		// 3. Hapus PIC lama yang tidak ada di array baru (deleted=1)
		foreach ($existing_pic as $pic) {
			$key = strtolower($pic->nama) . '|' . strtolower($pic->no_hp);
			if (!in_array($key, $new_pic_keys)) {
				$this->db->where('id', $pic->id)
					->update('z_audit_internal_survey_pic', [
						'deleted' => 1,
						'modified_by' => $this->auth->user_id(),
						'modified_on' => date('Y-m-d H:i:s')
					]);
			}
		}

		// 4. Insert semua data baru
		if ($nama_arr && $jabatan_arr && $satuan_kerja_arr && $no_hp_arr) {
			$st = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
			if ($st->survey == 1) {
				if ($st->tipe_id == 1 || $st->tipe_id == 2 || $st->tipe_id == 3 || $st->tipe_id == 4) {
					$tipe_survey = 1;
				} else {
					if ($st->sub_tipe_id == 14 || $st->sub_tipe_id == 25 || $st->sub_tipe_id == 27) {
						$tipe_survey = 2;
					} else {
						$tipe_survey = 2;
					}
				}
			} else {
				$tipe_survey = 0;
			}
			$link = "api/survey/formulir/" . base64_encode($tipe_survey) . "/" . base64_encode($internal_id);

			foreach ($nama_arr as $i => $nama) {
				$nama = isset($nama_arr[$i]) ? trim($nama_arr[$i]) : '';
				$jabatan = isset($jabatan_arr[$i]) ? trim($jabatan_arr[$i]) : '';
				$satuan_kerja = isset($satuan_kerja_arr[$i]) ? trim($satuan_kerja_arr[$i]) : '';
				$no_hp = isset($no_hp_arr[$i]) ? trim($no_hp_arr[$i]) : '';
				if ($nama !== '' && $no_hp !== '') {
					$data = [
						'internal_id'   => $internal_id,
						'nama'          => $nama,
						'jabatan'       => $jabatan,
						'satuan_kerja'  => $satuan_kerja,
						'no_hp'         => $no_hp,
						'deleted'       => 0,
						'created_by'    => $this->auth->user_id(),
						'created_on'    => date('Y-m-d H:i:s')
					];

					if ($send_wa_arr && in_array($i, $send_wa_arr)) {
						$no_wa         			= $no_hp;
						$message_template_id    = '';
						$channel_integration_id = '';
						$var1   	   			= 'mengundang Bapak/Ibu untuk berpartipasi dalam Survei Kepuasan Auditee  Atas Layanan Pengawasan Internal';
						$var2   	   			= trim($st->st_nomor) != '' && $st->st_nomor ? $st->st_nomor : '-';
						$var3          		    = trim($st->judul) != '' && $st->judul ? $st->judul : 'UNKNOWN';
						$var4   	   			= tanggal6($st->start_date, $st->end_date);
						$var5   	   			= 'survei ini, Bapak/Ibu dapat memberikan penilaian dan masukan terhadap layanan pengawasan yang telah dilaksanakan oleh Tim Auditor Inspektorat Jenderal guna meningkatkan kualitas layanan pengawasan internal';
						$var6   	   			= 'dan jawaban Bapak/Ibu dijamin kerahasiaannya. Silakan mengisi survei melalui tombol di bawah';
						$var7   	   			= 'Survei';
						$var8   	   			= null;
						$var_header             = null;
						$var_header_url         = null;
						$var_header_filename    = null;
						$var_button             = 1;
						$var_button_action      = $link;

						$message = "Yth. Bapak/Ibu Penerima Layanan,\n\n";
						$message .= "Inspektorat Jenderal XXX mengundang Bapak/Ibu untuk berpartipasi dalam Survei Kepuasan Auditee  Atas Layanan Pengawasan Internal, sebagai tindak lanjut atas pelaksanaan pengawasan berdasarkan Surat Tugas Nomor *".$var2."* judul *".$var3."* tanggal *".$var4."* pada unit kerja Bapak/Ibu.\n\n";
						$message .= "Melalui survei ini, Bapak/Ibu dapat memberikan penilaian dan masukan terhadap layanan pengawasan yang telah dilaksanakan oleh Tim Auditor Inspektorat Jenderal guna meningkatkan kualitas layanan pengawasan internal.\n\n";
						$message .= "Seluruh data dan jawaban Bapak/Ibu dijamin kerahasiaannya. Silakan mengisi survei melalui tombol di bawah.\n\n";
						$message .= "Atas partisipasi dan kerja samanya, kami ucapkan terima kasih.\n\n";
						$message .= "Salam,\n";
						$message .= "*Tim Survei Inspektorat Jenderal Kementrans*";

						if ($no_wa > 0) {
							$crm_wa_outbox_id = Modules::run('crm/whatsapp/create_message', base64_encode('SURVEY PENGAWASAN'), base64_encode($no_wa), base64_encode($nama), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode($var6), base64_encode($var7), base64_encode($var8), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
							if ($crm_wa_outbox_id) {
								$data['crm_wa_outbox_id'] = $crm_wa_outbox_id;
							} else {
								$data['crm_wa_outbox_id'] = 0;
							}
						}
					}
					$this->db->insert('z_audit_internal_survey_pic', $data);
				}
			}
		}

		return true;
	}
	
	public function surat_tugas_konfirmasi_share_manage()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 		 = base64_decode($this->uri->segment(4));
		$internal_auditor_id = base64_decode($this->uri->segment(5));

		$detail = $this->audit_internal_surat_tugas_model->get_detail_surat_tugas_pelaksana($internal_id, $internal_auditor_id);
		Template::set('detail', $detail);

		$list_konfirmasi_status = array(
			'0'   => 'Belum Konfirmasi',
			'1'   => 'Hadir',
			'2'   => 'Tidak Hadir',
		);
		Template::set('list_konfirmasi_status', $list_konfirmasi_status);

		Template::set('internal_id', $internal_id);
		Template::set('internal_auditor_id', $internal_auditor_id);
		Template::set('toolbar_title','Form Konfirmasi Penugasan');
		Template::set_view('manajemen/surat_tugas/form_share_penugasan_konfirmasi_manage');
		Template::render();
	}

	public function save_share_penugasan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id         = $this->input->post('internal_id');
		$internal_auditor_id = $this->input->post('internal_auditor_id');
		$share               = $this->input->post('share');
		if (COUNT($internal_auditor_id) > 0) {
			$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
			$lokasi = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lokasi($internal_id);

			// Pengambilan Tanggal Penugasan
			$hari_awal     = explode('|', tanggal3($header->start_date))[0];
			$hari_akhir    = explode('|', tanggal3($header->end_date))[0];
			$tanggal_awal  = date('j', strtotime($header->start_date));
			$tanggal_akhir = date('j', strtotime($header->end_date));
			$bulan_awal    = date('M', strtotime($header->start_date));
			$bulan_akhir   = date('M', strtotime($header->end_date));
			$tahun_awal    = date('Y', strtotime($header->start_date));
			$tahun_akhir   = date('Y', strtotime($header->end_date));

			$lanjut = false;
			for ($i=0; $i < COUNT($internal_auditor_id); $i++) {
				if ($share[$i] == 1) {
					$detail = $this->audit_internal_surat_tugas_model->get_detail_surat_tugas_pelaksana($internal_id, $internal_auditor_id[$i]);
					if ($detail) {
						$lanjut = true;

						if ($detail->negara_id == 62) {
							if (trim($detail->lokasi_detail) != '') {
								$var4 = $detail->lokasi_detail;
							} else {
								if ($lokasi) {
									if (trim($lokasi[0]->lokasi_detail) != '') {
										$var4 = $lokasi[0]->lokasi_detail;
									} else {
										$var4 = 'UNKNOWN';
									}
								} else {
									$var4 = 'UNKNOWN';
								}
							}
						} else {
							if (trim($detail->lokasi_detail) != '') {
								$var4 = $detail->lokasi_detail;
							} else {
								if ($lokasi) {
									if (trim($lokasi[0]->lokasi_detail) != '') {
										$var4 = $lokasi[0]->lokasi_detail;
									} else {
										$var4 = 'UNKNOWN';
									}
								} else {
									$var4 = 'UNKNOWN';
								}
							}
						}

						$no_wa  = $detail->whatsapp;
						$message_template_id    = '';
						$channel_integration_id = '';
						if (trim($detail->eksternal_nama) == '') { $var1 = "Bapak/Ibu\nDitempat"; } else { $var1 = $detail->eksternal_nama; }
						if (trim($header->judul) == '') { $var2 = "UNKNOWN"; } else { $var2 = $header->judul; }
						$var3                = tanggal6($header->start_date, $header->end_date);
						$var_header          = null;
						$var_header_url      = null;
						$var_header_filename = null;
						$var_button          = 1;
						$var_button_action   = 'api/api/surat_tugas/'.base64_encode($internal_id);

						$message = "*SIMWAS | REMINDER PENUGASAN*";
						$message .= "\n";
						$message .= "\n";
						$message .= "Yth. *".$var1."*\n\n";
						$message .= "Berikut disampaikan informasi terkait kegiatan *".$var2."* pada :\n\n";
						$message .= "Hari : *".$var3."*\n";
						$message .= "Tempat : *".$var4."*\n";
						$message .= "\n";
						$message .= "Terima kasih,\n";
						$message .= "ITJEN Kementrans";

						Modules::run('crm/whatsapp/create_message', base64_encode('PENUGASAN'), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
					}
				}
			}

			if ($lanjut) {
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Share Notifikasi WhatsApp'), base64_encode('Reminder penugasan telah di share via WhatsApp'), base64_encode(null));

				$result['status']      = 'success';
				$result['msg']         = 'Penugasan sedang diproses untuk di bagikan melalui WhatsApp...';
			} else {
				$result['status']      = 'error';
				$result['msg']         = 'Penugasan gagal dishare, ada kesalahan. Silahkan hubungi administrator';
			}
		} else {
			$result['status']      = 'error';
			$result['msg']         = 'Penugasan gagal dishare, ada kesalahan. Pastikan peserta sudah dipilih';
		}

		die(json_encode($result));
	}

	public function save_share_penugasan_akses()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id     = $this->input->post('daftar_hadir_id');
		$internal_id         = $this->input->post('internal_id');
		$internal_auditor_id = $this->input->post('internal_auditor_id');
		$share               = $this->input->post('share');
		if (COUNT($internal_auditor_id) > 0) {
			$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
			$lokasi = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lokasi($internal_id);

			$lanjut = false;
			for ($i=0; $i < COUNT($internal_auditor_id); $i++) {
				if ($share[$i] == 1) {
					$detail = $this->audit_internal_surat_tugas_model->get_detail_surat_tugas_pelaksana($internal_id, $internal_auditor_id[$i]);
					if ($detail) {
						$lanjut = true;

						if ($detail->negara_id == 62) {
							if (trim($detail->lokasi_detail) != '') {
								$var4 = $detail->lokasi_detail;
							} else {
								if ($lokasi) {
									if (trim($lokasi[0]->lokasi_detail) != '') {
										$var4 = $lokasi[0]->lokasi_detail;
									} else {
										$var4 = 'UNKNOWN';
									}
								} else {
									$var4 = 'UNKNOWN';
								}
							}
						} else {
							if (trim($detail->lokasi_detail) != '') {
								$var4 = $detail->lokasi_detail;
							} else {
								if ($lokasi) {
									if (trim($lokasi[0]->lokasi_detail) != '') {
										$var4 = $lokasi[0]->lokasi_detail;
									} else {
										$var4 = 'UNKNOWN';
									}
								} else {
									$var4 = 'UNKNOWN';
								}
							}
						}

						$no_wa  = $detail->whatsapp;
						$message_template_id    = '';
						$channel_integration_id = '';
						if (trim($detail->eksternal_nama) == '') { $var1 = "Bapak/Ibu\nDitempat"; } else { $var1 = $detail->eksternal_nama; }
						if (trim($header->judul) == '') { $var2 = "UNKNOWN"; } else { $var2 = $header->judul; }
						$var3                = tanggal6($header->start_date, $header->end_date);
						$var_header          = null;
						$var_header_url      = null;
						$var_header_filename = null;
						$var_button          = 1;
						$var_button_action   = 'api/v1/daftar_hadir/'.base64_encode($daftar_hadir_id);

						$message = "*SIMWAS | REMINDER AKSES PENUGASAN*";
						$message .= "\n";
						$message .= "\n";
						$message .= "Yth. *".$var1."*\n\n";
						$message .= "Informasi penugasan terkait *".$var2."* telah tersedia.\n\n";
						$message .= "Hari, Tanggal : *".$var3."*\n";
						$message .= "Tempat : *".$var4."*\n";
						$message .= "\n";
						$message .= "Silahkan akses informasi penugasan melalui tautan berikut untuk menindaklanjuti.\n";
						$message .= "\n";
						$message .= "Terima kasih,\n";
						$message .= "ITJEN Kementrans";

						Modules::run('crm/whatsapp/create_message', base64_encode('AKSES PENUGASAN'), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
					}
				}
			}

			if ($lanjut) {
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Share Notifikasi WhatsApp'), base64_encode('Reminder penugasan telah di share via WhatsApp'), base64_encode(null));

				$result['status']      = 'success';
				$result['msg']         = 'Penugasan sedang diproses untuk di bagikan melalui WhatsApp...';
			} else {
				$result['status']      = 'error';
				$result['msg']         = 'Penugasan gagal dishare, ada kesalahan. Silahkan hubungi administrator';
			}
		} else {
			$result['status']      = 'error';
			$result['msg']         = 'Penugasan gagal dishare, ada kesalahan. Pastikan peserta sudah dipilih';
		}

		die(json_encode($result));
	}

	public function save_share_penugasan_konfirmasi()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id         = $this->input->post('internal_id');
		$internal_auditor_id = $this->input->post('internal_auditor_id');
		$share               = $this->input->post('share');
		if (COUNT($internal_auditor_id) > 0) {
			$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
			$lokasi = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lokasi($internal_id);

			// Pengambilan Tanggal Penugasan
			$hari_awal     = explode('|', tanggal3($header->start_date))[0];
			$hari_akhir    = explode('|', tanggal3($header->end_date))[0];
			$tanggal_awal  = date('j', strtotime($header->start_date));
			$tanggal_akhir = date('j', strtotime($header->end_date));
			$bulan_awal    = date('M', strtotime($header->start_date));
			$bulan_akhir   = date('M', strtotime($header->end_date));
			$tahun_awal    = date('Y', strtotime($header->start_date));
			$tahun_akhir   = date('Y', strtotime($header->end_date));

			$lanjut = false;
			for ($i=0; $i < COUNT($internal_auditor_id); $i++) {
				if ($share[$i] == 1) {
					$detail = $this->audit_internal_surat_tugas_model->get_detail_surat_tugas_pelaksana($internal_id, $internal_auditor_id[$i]);
					if ($detail) {
						$lanjut = true;

						if ($detail->negara_id == 62) {
							if (trim($detail->lokasi_detail) != '') {
								$var4 = $detail->lokasi_detail;
							} else {
								if ($lokasi) {
									if (trim($lokasi[0]->lokasi_detail) != '') {
										$var4 = $lokasi[0]->lokasi_detail;
									} else {
										$var4 = 'Belum ada lokasi';
									}
								} else {
									$var4 = 'Belum ada lokasi';
								}
							}
						} else {
							if (trim($detail->lokasi_detail) != '') {
								$var4 = $detail->lokasi_detail;
							} else {
								if ($lokasi) {
									if (trim($lokasi[0]->lokasi_detail) != '') {
										$var4 = $lokasi[0]->lokasi_detail;
									} else {
										$var4 = 'Belum ada lokasi';
									}
								} else {
									$var4 = 'Belum ada lokasi';
								}
							}
						}

						$no_wa  = $detail->whatsapp;
						$message_template_id    = '';
						$channel_integration_id = '';
						if (trim($detail->eksternal_nama) == '') { $var1 = "Bapak/Ibu\nDitempat"; } else { $var1 = $detail->eksternal_nama; }
						if (trim($header->judul) == '') { $var2 = "Belum ada judul"; } else { $var2 = $header->judul; }
						$var3                = tanggal6($header->start_date, $header->end_date);
						$var_header          = null;
						$var_header_url      = null;
						$var_header_filename = null;
						$var_button          = 1;
						$var_button_action   = 'api/audit/konfirmasi_kehadiran/'.base64_encode($internal_id).'/'.base64_encode($detail->auditor_id).'/'.base64_encode($detail->users_id);

						$message = "*SIMWAS | KONFIRMASI KEHADIRAN*";
						$message .= "\n";
						$message .= "\n";
						$message .= "Yth. *".$var1."*\n\n";
						$message .= "Konfirmasi kehadiran dalam kegiatan *".$var2."* pada :\n\n";
						$message .= "Hari : *".$var3."*\n";
						$message .= "Tempat : *".$var4."*\n";
						$message .= "\n";
						$message .= "Mohon konfirmasinya dengan menekan tombol link dibawah.\n";
						$message .= "\n";
						$message .= "Terima kasih,\n";
						$message .= "ITJEN Kementrans";

						Modules::run('crm/whatsapp/create_message', base64_encode('KONFIRMASI'), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
					}
				}
			}

			if ($lanjut) {
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Share Notifikasi WhatsApp'), base64_encode('Konfirmasi kehadiran telah di share via WhatsApp'), base64_encode(null));
				$result['status']      = 'success';
				$result['msg']         = 'Konfirmasi kehadiran sedang diproses untuk di bagikan melalui WhatsApp...';
			} else {
				$result['status']      = 'error';
				$result['msg']         = 'Konfirmasi kehadiran gagal dishare, ada kesalahan. Silahkan hubungi administrator';
			}
		} else {
			$result['status']      = 'error';
			$result['msg']         = 'Konfirmasi kehadiran gagal dishare, ada kesalahan. Pastikan peserta sudah dipilih';
		}

		die(json_encode($result));
	}

	public function save_manage_penugasan_konfirmasi()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id           = $this->input->post('internal_id');
		$internal_auditor_id   = $this->input->post('internal_auditor_id');
		$konfirmasi_status     = $this->input->post('konfirmasi_status');
		$konfirmasi_keterangan = $this->input->post('konfirmasi_keterangan');
		
		$data = array(
			"konfirmasi_status"     => $konfirmasi_status, 
			"konfirmasi_keterangan" => $konfirmasi_keterangan, 
			"modified_by"       	=> $this->auth->user_id(),
			"modified_username" 	=> $this->auth->user_name(),
			"modified_on"       	=> date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $internal_auditor_id);
		$hasil = $this->db->update("z_audit_internal_auditor", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Konfirmasi kehadiran telah disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Konfirmasi kehadiran gagal disimpan, ada kesalahan. Silahkan hubungi administrator';
		}

		die(json_encode($result));
	}

	public function surat_tugas_form()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id      = base64_decode($this->uri->segment(4));
		$internal_plan_id = $this->input->get('plan_id');

		if ($internal_id)
		{
			$this->db->select("a.*, b.tipe_id, d.provinsi_id as tujuan_provinsi_id", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_satker_tujuan d","a.tujuan_id = d.id","LEFT");
			$this->db->where("a.id", $internal_id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_lokasi");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("negara_id", 62);
			$this->db->where("deleted", 0);
			$detail_lokasi = $this->db->get()->result();
			Template::set('detail_lokasi', $detail_lokasi);

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_lokasi");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("negara_id !=", 62);
			$this->db->where("deleted", 0);
			$detail_lokasi_ln = $this->db->get()->result();
			Template::set('detail_lokasi_ln', $detail_lokasi_ln);

			$tahun      = $detail->tahun;
			$start_date = $detail->start_date;
			$end_date   = $detail->end_date;
			
			$list_sub_tipe[''] = 'Pilih Jenis Penugasan';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$detail->tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);

			$list_unit_bidang[''] = 'Pilih Koordinator Pelaksana';
			if ($detail->pelaksana_id == 2) {
				$query_unit_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
			} else {
				$query_unit_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND inspektorat_id = '$detail->pelaksana_id' ORDER BY nama")->result();
			}
			foreach ($query_unit_bidang as $row) { $list_unit_bidang[$row->id] = $row->nama; }
			Template::set('list_unit_bidang', $list_unit_bidang);

			$list_auditee_kabkota[''] = 'Pilih Kabupaten / Kota';
			Template::set('list_auditee_kabkota', $list_auditee_kabkota);

			Template::set('internal_plan_id', $detail->internal_plan_id);
		}
		else
		{
			$tahun      = date('Y');
			$start_date = date('Y-m-d');
			$end_date   = date('Y-m-d');
			
			$list_sub_tipe[''] = 'Pilih Sub Jenis Penugasan';
			Template::set('list_sub_tipe', $list_sub_tipe);

			$list_auditee[''] = 'Pilih Satuan Kerja';
			Template::set('list_auditee', $list_auditee);

			$list_unit_bidang[''] = 'Pilih Koordinator Pelaksana';
			Template::set('list_unit_bidang', $list_unit_bidang);

			$list_auditee_kabkota[''] = 'Pilih Kabupaten / Kota';
			Template::set('list_auditee_kabkota', $list_auditee_kabkota);

			Template::set('toolbar_title','Tambah Pelaksanaan Pengawasan');
			Template::set('internal_plan_id', $internal_plan_id);
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("id", $internal_plan_id);
		$this->db->where("deleted", 0);
		$detail_perencanaan = $this->db->get()->row();
		Template::set('detail_perencanaan', $detail_perencanaan);

		if ($detail) {
			$usulan_mak       = $detail->usulan_mak;
			$kode_kegiatan    = $detail->kode_kegiatan;
			$kode_kro         = $detail->kode_kro;
			$kode_ro          = $detail->kode_ro;
			$kode_komponen    = $detail->kode_komponen;
			$kode_subkomponen = $detail->kode_subkomponen;
		} else {
			if ($detail_perencanaan->kode_program != '') {
				$usulan_mak = $detail_perencanaan->kode_kegiatan.'.'.$detail_perencanaan->kode_output.'.'.$detail_perencanaan->kode_rincian_output.'.'.$detail_perencanaan->kode_detail_ro.'.'.$detail_perencanaan->kode_sub_detail_ro;
			} else {
				$usulan_mak = null;
			}

			$kode_kegiatan    = $detail_perencanaan->kode_kegiatan;
			$kode_kro         = $detail_perencanaan->kode_output;
			$kode_ro          = $detail_perencanaan->kode_rincian_output;
			$kode_komponen    = $detail_perencanaan->kode_detail_ro;
			$kode_subkomponen = $detail_perencanaan->kode_sub_detail_ro;

			if ($detail_perencanaan) {
				$tahun = $detail_perencanaan->tahun;
			}
		}
		Template::set('usulan_mak', $usulan_mak);
		Template::set('kode_kegiatan', $kode_kegiatan);
		Template::set('kode_kro', $kode_kro);
		Template::set('kode_ro', $kode_ro);
		Template::set('kode_komponen', $kode_komponen);
		Template::set('kode_subkomponen', $kode_subkomponen);

		$list_unit_kerja[''] = 'Pilih Satuan Kerja';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_tipe[''] = 'Pilih Jenis Penugasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_auditee_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi_satker = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi_satker as $row) { $list_auditee_provinsi[$row->id] = $row->nama; }
		Template::set('list_auditee_provinsi', $list_auditee_provinsi);

		$list_auditee_negara[''] = 'Pilih Negara';
		$query_negara_satker = $this->db->query("SELECT * FROM z_parameter_satker_negara WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_negara_satker as $row) { $list_auditee_negara[$row->id] = $row->nama; }
		Template::set('list_auditee_negara', $list_auditee_negara);

		$list_perencanaan[''] = 'Pilih PKPT / PKPP';
		$query_perencanaan = $this->db->query("SELECT a.*, b.nama as bidang FROM z_audit_internal_plan a LEFT JOIN z_parameter_pegawai_inspektorat_bidang b ON a.pelaksana_bidang_id = b.id WHERE a.deleted = 0 AND a.status = 2 AND a.revisi = 0 AND a.tahun = '$tahun'")->result();
		foreach ($query_perencanaan as $row) { $list_perencanaan[$row->id] = $row->bidang.' : '.$row->indikator_pk.' - '.$row->rincian_tahapan.' - '.rupiah($row->anggaran_nominal); }
		Template::set('query_perencanaan', $query_perencanaan);
		Template::set('list_perencanaan', $list_perencanaan);

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_program_prioritas = array(
			'0' => 'Tidak',
			'1' => 'Ya',
		);
		Template::set('list_program_prioritas', $list_program_prioritas);

		$list_survey = array(
			'0' => 'Tidak Perlu',
			'1' => 'Ya Perlu',
		);
		Template::set('list_survey', $list_survey);

		$list_pengawasan = array(
			'0' => 'Tidak Perlu',
			'1' => 'Ya Perlu',
		);
		Template::set('list_pengawasan', $list_pengawasan);

		Template::set('internal_id', $internal_id);
		Template::set('tahun', $tahun);
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		Template::set_view('manajemen/surat_tugas/form_penugasan');
		Template::render();
	}

	public function surat_tugas_form_peserta()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$detail = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('detail', $detail);

		$detail_auditor = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_pelaksana($internal_id, 'ALL');
		Template::set('detail_auditor', $detail_auditor);

		$detail_lokasi = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lokasi($internal_id);
		Template::set('detail_lokasi', $detail_lokasi);

		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_tipe_sub");
		$this->db->where("deleted", 0);
		$this->db->where("blocked", 1);
		$ref_subtipe_blokir = $this->db->get()->result();
		Template::set('ref_subtipe_blokir', $ref_subtipe_blokir);

		$start_date = $detail->start_date;
		$end_date   = $detail->end_date;
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);

		$list_tanggal = $this->getDatesFromRange($start_date, $end_date);
		Template::set('list_tanggal', $list_tanggal);

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat_bidang");
		$this->db->where("deleted", 0);
		$this->db->order_by("inspektorat_id");
		$bidang = $this->db->get()->result();
		Template::set('bidang', $bidang);

		$daftar_pegawai = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_pegawai($internal_id);
		Template::set('daftar_pegawai', $daftar_pegawai);

		$list_peserta[''] = 'Pilih Peserta';
		$query_peserta = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_peserta as $row) { $list_peserta[$row->id] = $row->nama; }
		Template::set('list_peserta', $list_peserta);

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) { $list_posisi[$row->id] = strtoupper($row->posisi_name); }
		Template::set('list_posisi', $list_posisi);

		$list_lokasi['0'] = 'Pilih Tujuan';
		$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
		foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = strtoupper($row->nama_kabkota); }
		Template::set('list_lokasi', $list_lokasi);

		$list_angkutan['0'] = 'Pilih Angkutan';
		$query_angkutan = $this->db->query("SELECT * FROM z_parameter_sbm_jenis_angkutan WHERE deleted = 0")->result();
		foreach ($query_angkutan as $row) { $list_angkutan[$row->id] = strtoupper($row->nama); }
		Template::set('list_angkutan', $list_angkutan);

		$list_sppd_anggaran = array(
			'0' => 'Pilih Anggaran',
			'1' => 'ANGGARAN ITJEN - PERJADIN',
			'2' => 'ANGGARAN ITJEN - NON PERJADIN',
			'3' => 'ANGGARAN NON ITJEN',
			'4' => 'TANPA ANGGARAN'
		);
		Template::set('list_sppd_anggaran', $list_sppd_anggaran);
		
		Template::set('internal_id', $internal_id);
		Template::set_view('manajemen/surat_tugas/form_peserta');
		Template::set('toolbar_title','Ubah Pelaksanaan Peserta');
		Template::render();
	}

	public function surat_tugas_reminder()
	{
		$internal_id = base64_decode($this->uri->segment(4));

		$header 		 = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		$dokumen_laporan = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'LAPORAN PENUGASAN');
		$cek_spd  	     = $this->audit_internal_surat_tugas_model->cek_list_surat_tugas_spd($internal_id);
		Template::set('header', $header);
		Template::set('dokumen_laporan', $dokumen_laporan);
		Template::set('cek_spd', $cek_spd);

		Template::set('internal_id', $internal_id);
		Template::set_view('manajemen/surat_tugas/reminder');
		Template::render();
	}

	public function surat_tugas_mapping_perencanaan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 		 = base64_decode($this->uri->segment(4));
		$pelaksana_id 		 = base64_decode($this->uri->segment(5));
		$pelaksana_bidang_id = base64_decode($this->uri->segment(6));
		$tahun 				 = base64_decode($this->uri->segment(7));
		if ($pelaksana_id == '') { $pelaksana_id = 'ALL'; }
		if ($pelaksana_bidang_id == '') { $pelaksana_bidang_id = 'ALL'; }

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		$result = $this->audit_internal_surat_tugas_model->get_list_perencanaan_mapping($tahun, $pelaksana_id, $pelaksana_bidang_id);
		Template::set('header', $header);
		Template::set('result', $result);

		$list_pelaksana['ALL'] = 'Semua Satuan Kerja';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_tim_kerja['ALL'] = 'Semua Tim Kerja';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query as $row) { $list_tim_kerja[$row->id] = $row->nama; }
		Template::set('list_tim_kerja', $list_tim_kerja);

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('internal_id', $internal_id);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('tahun', $tahun);
		Template::set_view('manajemen/surat_tugas/form_mapping_perencanaan');
		Template::render();
	}

	public function surat_tugas_mapping_perencanaan_save()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	  = $this->input->post('internal_id');
		$internal_plan_id = $this->input->post('internal_plan_id');

		$return = $this->mapping_program_pengawasan($internal_id, $internal_plan_id);
		if ($return) {
			Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Mapping Rencana Kerja'), base64_encode('Rencana kerja telah dimapping'), base64_encode(null));

			$result['internal_id'] = $internal_id;
			$result['status']      = 'success';
			$result['msg']         = 'Perencanaan Kerja Tahunan Berhasil Di Mapping';
		} else {
			$result['internal_id'] = $internal_id;
			$result['status']      = 'error';
			$result['msg']         = 'Perencanaan Kerja Tahunan Gagal Di Mapping';
		}
		die(json_encode($result));
	}

	public function surat_tugas_perencanaan_anggaran_delete()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	    = $this->input->post('internal_id');
		$internal_lokasi_id = $this->input->post('internal_lokasi_id');

		$cek_lokasi = $this->audit_internal_surat_tugas_model->get_surat_tugas_lokasi_detail($internal_lokasi_id);
		if ($cek_lokasi) {
			$cek_anggaran = $this->audit_internal_surat_tugas_model->get_surat_tugas_perencanaan_anggaran($internal_id, $cek_lokasi->negara_id, $cek_lokasi->provinsi_id, $cek_lokasi->kabkota_id);
			if ($cek_anggaran) {
				$data = array(
					'deleted' 			=> 1, 
					'modified_by' 		=> $this->auth->user_id(), 
					'modified_username' => $this->auth->user_name(), 
					'modified_on' 		=> date('Y-m-d H:i:s', time()), 
				);
				$this->db->where("internal_id", $internal_id);
				$this->db->where("negara_id", $cek_lokasi->negara_id);
				if ($cek_lokasi->provinsi_id == '' || $cek_lokasi->provinsi_id == '0') {
					// code...
				} else {
					$this->db->where("provinsi_id", $cek_lokasi->provinsi_id);
				}
				if ($cek_lokasi->kabkota_id == '' || $cek_lokasi->kabkota_id == '0') {
					// code...
				} else {
					$this->db->where("kabkota_id", $cek_lokasi->kabkota_id);
				}
				$hasil = $this->db->update("z_audit_internal_plan_anggaran", $data);
				if ($hasil) {
					Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Hapus Rencana Anggaran'), base64_encode('Rencana anggaran telah dihapus'), base64_encode(null));

					$result['internal_id'] = $internal_id;
					$result['status']      = 'success';
					$result['msg']         = 'Perencanaan anggaran telah berhasil dihapus';
				} else {
					$result['internal_id'] = $internal_id;
					$result['status']      = 'error';
					$result['msg']         = 'Ada kesalahan pada saat menghapus anggaran, silahkan hubungi administrator';
				}
			} else {
				$result['internal_id'] = $internal_id;
				$result['status']      = 'error';
				$result['msg']         = 'Anggaran pada lokasi tersebut belum tersedia, silahkan tambahkan rencana anggaran terlebih dahulu';
			}
		} else {
			$result['internal_id'] = $internal_id;
			$result['status']      = 'error';
			$result['msg']         = 'Lokasi tidak tersedia, silahkan tambahkan lokasi terlebih dahulu';
		}
		die(json_encode($result));
	}

	public function surat_tugas_mapping_peserta()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order", "ASC");
		$detail_auditor = $this->db->get()->result();
		Template::set('detail_auditor', $detail_auditor);

		$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama, e.nama as negara_nama", false);
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
		$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_negara e","a.negara_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$detail_lokasi = $this->db->get()->result();
		Template::set('detail_lokasi', $detail_lokasi);

		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_tipe_sub");
		$this->db->where("deleted", 0);
		$this->db->where("blocked", 1);
		$ref_subtipe_blokir = $this->db->get()->result();
		Template::set('ref_subtipe_blokir', $ref_subtipe_blokir);

		$start_date = $detail->start_date;
		$end_date   = $detail->end_date;
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);

		$list_berangkat[''] = 'Pilih Asal';
		$query_lokasi_asal = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_lokasi_asal as $row) { $list_berangkat[$row->id] = strtoupper($row->nama); }
		Template::set('list_berangkat', $list_berangkat);

		if ($detail->jenis_perjadin == 1)
		{
			$list_tujuan['0'] = 'Pilih Tujuan';
			$query_lokasi_tujuan = $this->db->query("SELECT a.*, b.nama as nama_negara FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_negara b ON a.negara_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.negara_id ORDER BY b.nama")->result();
			foreach ($query_lokasi_tujuan as $row) { $list_tujuan[$row->id] = strtoupper($row->nama_negara); }
			Template::set('list_tujuan', $list_tujuan);
		}
		else
		{
			$list_tujuan['0'] = 'Pilih Tujuan';
			$query_lokasi_tujuan = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
			foreach ($query_lokasi_tujuan as $row) { $list_tujuan[$row->id] = strtoupper($row->nama_kabkota); }
			Template::set('list_tujuan', $list_tujuan);
		}

		$list_tanggal = $this->getDatesFromRange($start_date, $end_date);
		Template::set('list_tanggal', $list_tanggal);

		Template::set('internal_id', $internal_id);
		Template::set_view('manajemen/surat_tugas/form_mapping_peserta');
		Template::set('toolbar_title','Mapping Tanggal & Pengurutan Peserta');
		Template::render();
	}

	public function surat_tugas_mapping_peserta_anggaran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$this->db->order_by("a.sort_order", "ASC");
		$detail_auditor = $this->db->get()->result();
		Template::set('detail_auditor', $detail_auditor);

		$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama", false);
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
		$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$detail_lokasi = $this->db->get()->result();
		Template::set('detail_lokasi', $detail_lokasi);

		$list_sppd_anggaran = array(
			'0' => 'Pilih Anggaran',
			'1' => 'ANGGARAN ITJEN - PERJADIN',
			'2' => 'ANGGARAN ITJEN - NON PERJADIN',
			'3' => 'ANGGARAN NON ITJEN',
			'4' => 'TANPA ANGGARAN'
		);
		Template::set('list_sppd_anggaran', $list_sppd_anggaran);

		Template::set('internal_id', $internal_id);
		Template::set_view('manajemen/surat_tugas/form_mapping_peserta_anggaran');
		Template::set('toolbar_title','Mapping Anggaran Peserta');
		Template::render();
	}

	public function surat_tugas_susunan_acara()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$room = $this->db->get()->result();
		Template::set('room', $room);

		Template::set('internal_id', $internal_id);
		Template::set_view('manajemen/surat_tugas/form_susunan_acara');
		Template::set('toolbar_title','Formulir Susunan Acara');
		Template::render();
	}

	public function surat_tugas_mapping_peserta_ruangan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$ruangan_lists = $this->db->get()->result();
		Template::set('ruangan_lists', $ruangan_lists);

		Template::set('internal_id', $internal_id);
		Template::set_view('manajemen/surat_tugas/form_mapping_peserta_ruangan');
		Template::set('toolbar_title','Formulir Urutan & Ruangan Peserta');
		Template::render();
	}

	public function audit_terbaik()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$tahun = date('Y');
		Template::set('tahun', $tahun);
		
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun == '2024') {
			$this->db->where("i.nomor IN('213/IJ.2/KP.01.06/08/2024','215/IJ.2/KP.01.06/08/2024','158/IJ.3/KP.01.06/07/2023','185/IJ.3/KP.01.06/07/2024','17/IJ.4/KP.01.06/01/2024','32/IJ.5/KP.01.06/01/2024')");
		} else {
			$this->db->where("i.nomor IN('315/IJ.2/KP.01.06/11/2024','39/IJ.3/KP.01.06/02/2025','293/IJ.3/KP.01.06/10/2024','30/IJ.4/KP.01.06/02/2025','32/IJ.4/KP.01.06/02/2025','34/IJ.5/KP.01.06/02/2025')");
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();

		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Audit Terbaik');
		Template::render();
	}

	public function telaah_sejawat_internal()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$tahun = date('Y');
		Template::set('tahun', $tahun);

		$nomor_st_filter = [
			'68/IJ.4/KP.01.06/04/2024',
			'80/IJ.4/KP.01.06/06/2025'
		];

		$this->db->from("z_audit_internal_surat_tugas i");
		$this->db->where_in("i.nomor", $nomor_st_filter);
		$total_nomor_st = $this->db->count_all_results();
		Template::set('total_nomor_st', $total_nomor_st);
		
		$this->db->select("a.*", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->where_in('a.id', [44, 134, 102, 135]);
		$this->db->where("a.deleted", 0);
		$result_team = $this->db->get()->result();
		Template::set('result_team', $result_team);

		Template::set('toolbar_title','Telaah Sejawat Internal');
		Template::render();
	}

	public function telaah_sejawat_internal_list()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$kategori = $this->input->post('kategori');
		$jenis    = $this->input->post('jenis');
		
		$this->db->select("*", false);
		$this->db->from("z_audit_tsi_lampiran");
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();



		Template::set('result',$result);

		Template::set('kategori', $kategori);
		Template::set('jenis', $jenis);
		Template::render();
	}

	public function telaah_sejawat_internal_list_objek()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');

		$nomor_st_filter = [
			'68/IJ.4/KP.01.06/04/2024',
			'80/IJ.4/KP.01.06/06/2025'
		];

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where_in("i.nomor", $nomor_st_filter);
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();


		$this->db->from("z_audit_internal_surat_tugas i");
		$this->db->where_in("i.nomor", $nomor_st_filter);
		$total_nomor_st = $this->db->count_all_results();

		Template::set('result',$result);
		Template::set('total_nomor_st', $total_nomor_st);
		Template::render();
	}

	public function telaah_sejawat_internal_form()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$kategori = $this->input->post('kategori');
		$jenis    = $this->input->post('jenis');
		$id       = $this->input->post('id');

		Template::set('kategori', $kategori);
		Template::set('jenis', $jenis);
		Template::set('id', $id);

		Template::set('toolbar_title','Manage Lampiran TSI ');
		Template::render();
	}

	public function telaah_sejawat_internal_lampiran_save()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id 		 	= $this->input->post('id');
		$judul 		 	= $this->input->post('judul');
		$jenis 		 	= $this->input->post('jenis');
		$kategori    	= $this->input->post('kategori');
		$keterangan  	= $this->input->post('keterangan');
		$file_pendukung = $this->input->post('file_pendukung');
		$uploaddir 	 = './uploads/lampiran/';
		$fileStatus  = false;

		$data = array(
			'judul' 	  	 => $judul,
			'kategori'    	 => $kategori,
			'jenis' 	  	 => $jenis,
			'keterangan'  	 => $keterangan
		);

		if ($jenis == 'FILE') {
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
					$ext_file 	= pathinfo($nama_file, PATHINFO_EXTENSION);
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
							$data['file_pendukung']   = $upload['file_name'];
							$data['file_ukuran']      = $size_file;
							$data['file_tipe']        = strtolower($ext_file);
							$data['created_by']       = $this->auth->user_id();
							$data['created_username'] = $this->auth->user_name();
							$data['created_on']   = date('Y-m-d H:i:s', time());
							$this->audit_tsi_lampiran_model->insert($data);
						}
					}
				}
			}
		} else {
			$data['file_pendukung']   = $file_pendukung;
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']   = date('Y-m-d H:i:s', time());
			$fileStatus = $this->audit_tsi_lampiran_model->insert($data);
		}

		if ($fileStatus) {
			$result['kategori']    = $kategori;
			$result['status']      = 'success';
			$result['msg']         = ucwords(strtolower($kategori)).' Berhasil Diunggah';
		} else {
			$result['kategori']    = $kategori;
			$result['status']      = 'error';
			$result['msg']         = ucwords(strtolower($kategori)).' Gagal Diunggah';
		}

		die(json_encode($result));
	}
	 
	public function telaah_sejawat_internal_lampiran_delete()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id = $this->input->post('id');
		$kategori = $this->input->post('kategori');
		$jenis = $this->input->post('jenis');

		$cek = $this->audit_tsi_lampiran_model->find($id);
		if ($cek) {
			$data = array(
				'deleted' 			=> 1, 
				'modified_by' 		=> $this->auth->user_id(), 
				'modified_username' => $this->auth->user_name(), 
				'modified_on' 		=> date('Y-m-d H:i:s', time()), 
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_tsi_lampiran", $data);
			if ($hasil) {
				if ($cek->file_pendukung != '' || $cek->file_pendukung != null) {
					$path = './uploads/lampiran/'.$cek->file_pendukung;
					if (file_exists($path)) {
						unlink($path);
					}
				}

				$result['status']      = 'success';
				$result['kategori']    = $kategori;
				$result['jenis']       = $jenis;	
				$result['msg']         = 'Lampiran telah berhasil dihapus';
			} else {
				$result['status']      = 'error';
				$result['kategori']    = $kategori;
				$result['jenis']       = $jenis;
				$result['msg']         = 'Ada kesalahan pada saat menghapus lampiran, silahkan hubungi administrator';
			}
		} else {
			$result['status']      = 'error';
			$result['msg']         = 'Lampiran tidak tersedia, silahkan refresh halaman';
		}
		die(json_encode($result));
	}

	public function perencanaan()
	{
		$this->auth->restrict('Audit.Manajemen.Perencanaan');
		if ($this->input->post('cari'))
		{
			$status        = $this->input->post('status');
			$tipe          = $this->input->post('tipe');
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
		}
		else
		{
			$status        = 'ALL';
			$tipe          = 'ALL';
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
		}

		$this->db->select("a.*, d.nama as tipe_pengawasan, e.display_name as proposed, f.display_name as approved", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->join("users e","a.propose_by = e.id","LEFT");
		$this->db->join("users f","a.approve_by = f.id","LEFT");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($status != 'ALL')
		{
			$this->db->where("a.status",$status);
		}
		if ($tipe != 'ALL')
		{
			$this->db->where("d.id",$tipe);
		}
		$this->db->order_by("start_date","DESC");
		$result = $this->db->get()->result();

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		Template::set('status', $status);
		Template::set('tipe', $tipe);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Perencanaan Pengawasan');
		Template::render('wide_simwas');
	}

	public function pelaksanaan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		Template::redirect($this->module_path.$this->controller_path.'/surat_tugas');
		// if ($this->input->post('cari'))
		// {
		// 	// $status        = $this->input->post('status');
		// 	$tipe          = $this->input->post('tipe');
		// 	$tipe_sub      = $this->input->post('tipe_sub');
		// 	$pelaksana     = $this->input->post('pelaksana');
		// 	$tanggal_awal  = $this->input->post('tanggal_awal');
		// 	$tanggal_akhir = $this->input->post('tanggal_akhir');
		// 	$sort_by 			 = $this->input->post('sort_by');

		// 	$list_sub_tipe['ALL'] = 'Pilih Semua';
		// 	$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
		// 	foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
		// 	Template::set('list_sub_tipe', $list_sub_tipe);
		// }
		// else
		// {
		// 	// $status        = 'ALL';
		// 	$tipe          = 'ALL';
		// 	$tipe_sub      = 'ALL';
		// 	$pelaksana     = 'ALL';
		// 	if ($this->auth->role_id() == 4)
		// 	{
		// 		$tanggal_awal  = date('Y-01-01');
		// 		$tanggal_akhir = date('Y-m-t');
		// 	}
		// 	else
		// 	{
		// 		$tanggal_awal  = date('Y-m-01');
		// 		$tanggal_akhir = date('Y-m-t');
		// 	}
		// 	$sort_by       = 'ALL';

		// 	$list_sub_tipe['ALL'] = 'Pilih Semua';
		// 	Template::set('list_sub_tipe', $list_sub_tipe);
		// }

		// $pelaksana_id = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());

		// $this->db->select("*", false);
		// $this->db->from("z_manajemen_auditor");
		// $this->db->where("users_id",$this->auth->user_id());
		// $users = $this->db->get()->row();
		// Template::set('users', $users);

		// $this->db->select("*", false);
		// $this->db->from("z_parameter_pegawai_inspektorat");
		// $this->db->where("id",$pelaksana_id);
		// $unit = $this->db->get()->row();
		// Template::set('unit', $unit);

		// $this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
		// $this->db->from("z_audit_internal a");
		// $this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		// $this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		// $this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		// $this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		// $this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		// $this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		// if ($this->auth->role_id() == 4)
		// {
		// 	$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0","LEFT");
		// 	$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		// 	$this->db->where("g.auditor_id",$users->id);
		// }
		// else if ($this->auth->role_id() == 8)
		// {
		// 	$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0","LEFT");
		// 	$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		// }
		// $this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		// $this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		// $this->db->where("a.deleted", 0);
		// // if ($status != 'ALL')
		// // {
		// // 	$this->db->where("a.status",$status);
		// // }
		// if ($tipe != 'ALL')
		// {
		// 	$this->db->where("b.id",$tipe);
		// }
		// if ($tipe_sub != 'ALL')
		// {
		// 	$this->db->where("x.id",$tipe_sub);
		// }
		// if ($this->auth->role_id() == 1 || $this->auth->role_id() == 35 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 7 || $this->auth->user_id() == 155 || $this->auth->user_id() == 5 || $this->auth->role_id() == 5)
		// {
		// 	if ($pelaksana != 'ALL')
		// 	{
		// 		$this->db->where("a.pelaksana_id",$pelaksana);
		// 	}
		// }
		// else
		// {
		// 	if ($pelaksana_id != '')
		// 	{
		// 		if ($pelaksana != 'ALL')
		// 		{
		// 			$this->db->where("a.pelaksana_id",$pelaksana);
		// 		}
		// 		else
		// 		{
		// 			if ($this->auth->role_id() == 8 || $this->auth->role_id() == 4)
		// 			{
		// 				$this->db->where("(a.pelaksana_id='$pelaksana_id' OR h.inspektorat_id='$pelaksana_id')");
		// 			}
		// 			else
		// 			{
		// 				$this->db->where("a.pelaksana_id",$pelaksana_id);
		// 			}
		// 		}
		// 	}
		// 	else
		// 	{
		// 		if ($pelaksana != 'ALL')
		// 		{
		// 			$this->db->where("a.pelaksana_id",$pelaksana);
		// 		}
		// 	}
		// }
		// if ($sort_by != 'ALL')
		// {
		// 	if ($sort_by == 'nomor')
		// 	{
		// 		$this->db->order_by("i.nomor");
		// 	}
		// 	else if ($sort_by == 'start_date')
		// 	{
		// 		$this->db->order_by("a.start_date","DESC");
		// 	}
		// }
		// else
		// {
		// 	$this->db->order_by("a.pelaksana_id","ASC");
		// 	$this->db->order_by("a.start_date","DESC");
		// }
		// $this->db->group_by("a.id");
		// $result = $this->db->get()->result();

		// $list_tipe['ALL'] = 'Pilih Semua';
		// $query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		// foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		// Template::set('list_tipe', $list_tipe);

		// $list_pelaksana['ALL'] = 'Pilih Semua';
		// if ($this->auth->role_id() == 1 || $this->auth->role_id() == 35 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 5)
		// {
		// 	$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		// }
		// else
		// {
		// 	if ($pelaksana_id != '')
		// 	{
		// 		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$pelaksana_id' ORDER BY nama")->result();
		// 	}
		// 	else
		// 	{
		// 		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		// 	}
		// }
		// foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		// Template::set('list_pelaksana', $list_pelaksana);

		// // Template::set('status', $status);
		// Template::set('tipe', $tipe);
		// Template::set('tipe_sub', $tipe_sub);
		// Template::set('pelaksana', $pelaksana);
		// Template::set('tanggal_awal', $tanggal_awal);
		// Template::set('tanggal_akhir', $tanggal_akhir);
		// Template::set('result',$result);
		// Template::set('pelaksana_id',$pelaksana_id);
		// Template::set('sort_by',$sort_by);
		// Template::set('toolbar_title','Daftar Pelaksanaan Penugasan');
		// Template::render('wide_simwas');
	}

	public function pelaksanaan_laporan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.foto, b.nama as auditor_nama, b.gelar_depan, b.gelar_belakang, c.posisi_name", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("c.posisi_sort", "ASC");
		$result_team = $this->db->get()->result();
		Template::set('result_team', $result_team);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lampiran a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $internal_id);
		$this->db->where("a.kategori", "DRAFT LAPORAN PENUGASAN");
		$this->db->order_by("a.created_on","DESC");
		$draft_lampiran = $this->db->get()->result();
		Template::set('draft_lampiran', $draft_lampiran);

		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lampiran a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $internal_id);
		$this->db->where("a.kategori", "LAPORAN PENUGASAN");
		$this->db->order_by("a.created_on","DESC");
		$lampiran = $this->db->get()->result();
		Template::set('lampiran', $lampiran);

		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lampiran a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $internal_id);
		$this->db->where("a.kategori", "FILE PENDUKUNG PENUGASAN");
		$this->db->order_by("a.created_on","DESC");
		$file_pendukung = $this->db->get()->result();
		Template::set('file_pendukung', $file_pendukung);

		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_kksar a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.kategori", 3);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.id","DESC");
		$result_databasetl = $this->db->get()->result();
		Template::set('result_databasetl', $result_databasetl);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_kksar_temuan a");
		$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("b.kategori", 3);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->order_by("a.id","ASC");
		$result_temuan = $this->db->get()->result();
		Template::set('result_temuan', $result_temuan);

		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		// if (trim($surat_tugas->nomor) == '213/IJ.2/KP.01.06/08/2024' || trim($surat_tugas->nomor) == '215/IJ.2/KP.01.06/08/2024' || trim($surat_tugas->nomor) == '158/IJ.3/KP.01.06/07/2023' || trim($surat_tugas->nomor) == '185/IJ.3/KP.01.06/07/2024' || trim($surat_tugas->nomor) == '17/IJ.4/KP.01.06/01/2024' || trim($surat_tugas->nomor) == '32/IJ.5/KP.01.06/01/2024') {
		// 	$akses_upload = true;
		// } else {
		// 	$akses_upload = true;
		// }

		if (trim($surat_tugas->nomor) == '315/IJ.2/KP.01.06/11/2024' || trim($surat_tugas->nomor) == '39/IJ.3/KP.01.06/02/2025' || trim($surat_tugas->nomor) == '293/IJ.3/KP.01.06/10/2024' || trim($surat_tugas->nomor) == '30/IJ.4/KP.01.06/02/2025 ' || trim($surat_tugas->nomor) == '32/IJ.4/KP.01.06/02/2025 ' || trim($surat_tugas->nomor) == '34/IJ.5/KP.01.06/02/2025') {
			$akses_upload = false;
		} else {
			$akses_upload = true;
		}
		Template::set('akses_upload', $akses_upload);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Daftar Laporan & File Pendukung Penugasan');
		Template::render();
	}

	public function pelaksanaan_laporan_add()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$kategori 	 = base64_decode($this->uri->segment(5));
		$jenis 	 	 = base64_decode($this->uri->segment(6));
		$id 		 = base64_decode($this->uri->segment(7));

		$this->db->select("*");
		$this->db->from("z_audit_internal");
		$this->db->where("id", $internal_id);
		$this->db->where("deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*");
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id    		 = $this->input->post('id');
			$internal_id = $this->input->post('internal_id');
			$kategori 	 = $this->input->post('kategori');
			$keterangan  = $this->input->post('keterangan');
			$jenis  	 = $this->input->post('jenis');
			$pelaksana_id = $this->input->post('pelaksana_id');
			$tanggal_upload = $this->input->post('tanggal_upload');
			if ($tanggal_upload != '') {
				$on = $tanggal_upload.' '.date('H:i:s');
			} else {
				$on = date('Y-m-d H:i:s', time());
			}

			$lhp_nomor      = $this->input->post('lhp_nomor');
			$lhp_judul      = $this->input->post('lhp_judul');
			$lhp_tanggal    = $this->input->post('lhp_tanggal');

			$file					 = false;
			$config['upload_path']   = './uploads/lampiran/';
			$config['allowed_types'] = 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf';
			$config['max_size']      = 0;
			$new_name 				 = time().'_'.$_FILES["lampiran"]['name'];
			$config['file_name'] 	 = $new_name;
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
			}
			else
			{
				$nama_file = "0";
			}

			$data = array(
				'kode' 		  => $internal_id,
				'internal_id' => $internal_id,
				'kategori' 	  => $kategori,
				'keterangan'  => $keterangan,
			);

			if ($pelaksana_id != 1)
			{
				if ($kategori == 'LAPORAN PENUGASAN')
				{
					$data_internal['lhp_nomor']   = $lhp_nomor;
					$data_internal['lhp_judul']   = $lhp_judul;
					$data_internal['lhp_tanggal'] = $lhp_tanggal;
					$this->db->where("id", $internal_id);
					$this->db->update("z_audit_internal", $data_internal);
				}
			}

			if ($id != '')
			{
				if ($nama_file != "0")
				{
					$data['file_pendukung'] = $nama_file;
					$data['file_ukuran']    = $size_file;
					$data['file_tipe']      = strtolower($ext_file);
				}
				$data['created_on']        = $on;
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = $on;
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_lampiran", $data);
				if($hasil)
				{
					Template::set_message('Berhasil Merubah Dokumen Laporan Penugasan', 'success');
					if ($jenis == 'AUDIT')
					{
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=final');
					}
					else
					{
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
					}
				}
				else
				{
					Template::set_message('Gagal Merubah Dokumen Laporan Penugasan', 'error');
					if ($jenis == 'AUDIT')
					{
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=final');
					}
					else
					{
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
					}
				}
			}
			else
			{
				$data['file_pendukung']   = $nama_file;
				$data['file_ukuran']      = $size_file;
				$data['file_tipe']        = strtolower($ext_file);
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = $on;
				$hasil = $this->audit_internal_lampiran_model->insert($data);
				if($hasil)
				{
					Template::set_message('Berhasil Menambahkan Dokumen Laporan Penugasan', 'success');
					if ($jenis == 'AUDIT')
					{
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=final');
					}
					else
					{
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
					}
				}
				else
				{
					Template::set_message('Gagal Menambahkan Dokumen Laporan Penugasan', 'error');
					if ($jenis == 'AUDIT')
					{
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=final');
					}
					else
					{
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
					}
				}
			}
		}

		Template::set('id', $id);
		Template::set('internal_id', $internal_id);
		Template::set('kategori', $kategori);
		Template::set('jenis', $jenis);
		Template::set('toolbar_title','Upload Lampiran Penugasan');
		Template::render();
	}

	public function pelaksanaan_laporan_hapus()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$jenis     		 = base64_decode($this->uri->segment(5));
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
				Template::set_message('Lampiran Dokumen berhasil dihapus', 'success');
				if ($jenis == 'AUDIT')
				{
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=final');
				}
				else
				{
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
				}
			}
			else
			{
				Template::set_message('Lampiran Dokumen gagal dihapus', 'error');
				if ($jenis == 'AUDIT')
				{
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=final');
				}
				else
				{
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
				}
			}
		}
		else
		{
			Template::set_message('Lampiran Dokumen tidak tersedia atau sudah dihapus sebelumnya', 'error');
			if ($jenis == 'AUDIT')
			{
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=final');
			}
			else
			{
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
			}
		}
	}

	public function pelaksanaan_laporan_databasetl_add()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));

		if ($this->input->post('submit'))
		{
			$internal_id 		= $this->input->post('internal_id');
			$judul 		 		= $this->input->post('judul');
			$nomor_temuan 		= $this->input->post('nomor_temuan');
			$nilai_temuan 		= $this->input->post('nilai_temuan');
			$uraian 			= $this->input->post('uraian');
			$temuan_id 			= $this->input->post('temuan_id');
			$rekomendasi_id 	= $this->input->post('rekomendasi_id');
			$rekomendasi 		= $this->input->post('rekomendasi');
			$nomor_rekomendasi 	= $this->input->post('nomor_rekomendasi');
			$rekomendasi_satker = $this->input->post('rekomendasi_satker');
			$nilai_rekomendasi 	= $this->input->post('nilai_rekomendasi');
			$satker_id 			= $this->input->post('satker_id');
			$satker 			= $this->input->post('satker');
			$jumlah_temuan  	= count($judul);
			$jumlah_rekomendasi = count($rekomendasi);
			$jumlah_satker 	    = count($satker);
			if ($jumlah_temuan > 0)
			{
				$data_kksar = array(
					'internal_id' 	   => $internal_id,
					'tipe' 	   		   => 'INPUT',
					'kategori' 		   => 3,
					'created_by' 	   => $this->auth->user_id(),
					'created_username' => $this->auth->user_name(),
					'created_on' 	   => date('Y-m-d H:i:s', time())
				);
				$hasil_kksar = $this->audit_internal_kksar_model->insert($data_kksar);
				for ($i=0; $i < $jumlah_temuan; $i++)
				{
					$data_temuan = array(
						'internal_id' 		=> $internal_id,
						'internal_kksar_id' => $hasil_kksar,
						'judul_temuan' 	    => $judul[$i],
						'nomor_temuan' 	    => $nomor_temuan[$i],
						'nilai_temuan' 	    => $nilai_temuan[$i],
						'database_tl' 	    => 1,
						'uraian' 	    	=> $uraian[$i],
						'created_by' 	    => $this->auth->user_id(),
						'created_username'  => $this->auth->user_name(),
						'created_on' 	    => date('Y-m-d H:i:s', time())
					);

					$hasil_temuan = $this->audit_internal_kksar_temuan_model->insert($data_temuan);
					if ($jumlah_rekomendasi > 0)
					{
						for ($a=0; $a < $jumlah_rekomendasi; $a++)
						{
							if ($temuan_id[$i] == $rekomendasi_id[$a])
							{
								$data_rekomendasi = array(
									'internal_id' 			   => $internal_id,
									'internal_kksar_id' 	   => $hasil_kksar,
									'internal_kksar_temuan_id' => $hasil_temuan,
									'rekomendasi' 			   => $rekomendasi[$a],
									'nomor_rekomendasi' 	   => $nomor_rekomendasi[$a],
									'nilai_rekomendasi' 	   => $nilai_rekomendasi[$a],
									'satker_id' 	   		   => $rekomendasi_satker[$a],
									'created_by' 	  		   => $this->auth->user_id(),
									'created_username' 		   => $this->auth->user_name(),
									'created_on' 	   		   => date('Y-m-d H:i:s', time())
								);
								$hasil_rekomendasi = $this->audit_internal_kksar_rekomendasi_model->insert($data_rekomendasi);
							}
						}
					}
					if ($jumlah_satker > 0)
					{
						for ($b=0; $b < $jumlah_satker; $b++)
						{
							if ($temuan_id[$i] == $satker_id[$b])
							{
								$data_satker = array(
									'internal_id' 			   => $internal_id,
									'internal_kksar_id' 	   => $hasil_kksar,
									'internal_kksar_temuan_id' => $hasil_temuan,
									'satker_id' 			   => $satker[$b],
									'created_by' 	  		   => $this->auth->user_id(),
									'created_username' 		   => $this->auth->user_name(),
									'created_on' 	   		   => date('Y-m-d H:i:s', time())
								);
								$hasil_satker = $this->audit_internal_kksar_satker_model->insert($data_satker);
							}
						}
					}
				}

				if($hasil_kksar)
				{
					Template::set_message('Berhasil Menyimpan Database TL', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan_databasetl_manage/'.base64_encode($internal_id).'/'.base64_encode($hasil_kksar));
				}
				else
				{
					Template::set_message('Gagal Menyimpan Database TL', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
				}
			}
			else
			{
				Template::set_message('Data TL belum diisi, silahkan lengkapi terlebih dahulu', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan_databasetl_add/'.base64_encode($internal_id));
			}
		}

		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Form Tambah Database TL');
		Template::render('wide_simwas');
	}

	public function pelaksanaan_laporan_databasetl_manage()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$internal_kksar_id = base64_decode($this->uri->segment(5));
		$tipe 			   = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("id", $internal_kksar_id);
		$this->db->where("deleted", 0);
		$kksar = $this->db->get()->row();
		Template::set('kksar', $kksar);

		if (!$kksar)
		{
			Template::set_message('Database TL tidak tersedia atau sudah dihapus', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
		}

		$tentang = 'PENGAJUAN DATABASE TL';
		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_temuan");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_kksar_id", $internal_kksar_id);
		$this->db->where("deleted", 0);
		$temuan = $this->db->get()->result();
		Template::set('temuan', $temuan);

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", $tentang);
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $internal_kksar_id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("tentang", $tentang);
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $internal_kksar_id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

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

		if ($this->input->post('ajukan_inspektur'))
		{
			$this->save_pengajuan_database_tl(10);
		}

		if ($this->input->post('terima_inspektur'))
		{
			$this->save_pengajuan_database_tl(11);
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_kksar_id', $internal_kksar_id);
		Template::set('tipe', $tipe);
		Template::set('toolbar_title','Form Manage Database TL');
		Template::render('wide_simwas');
	}

	public function pelaksanaan_laporan_databasetl_edit()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$kksar_id  		 = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("id", $kksar_id);
		$this->db->where("deleted", 0);
		$kksar = $this->db->get()->row();
		Template::set('kksar', $kksar);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_temuan");
		$this->db->where("internal_kksar_id", $kksar_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$temuan = $this->db->get()->result();
		Template::set('temuan', $temuan);

		if ($this->input->post('submit'))
		{
			$kksar_id 			= $this->input->post('kksar_id');
			$internal_id 		= $this->input->post('internal_id');
			$database_tl 	 	= $this->input->post('database_tl');
			$judul 		 		= $this->input->post('judul');
			$nomor_temuan 		= $this->input->post('nomor_temuan');
			$nilai_temuan 		= $this->input->post('nilai_temuan');
			$uraian 	 		= $this->input->post('uraian');
			$temuan_id 			= $this->input->post('temuan_id');
			$id_temuan 			= $this->input->post('id_temuan');
			$rekomendasi_id 	= $this->input->post('rekomendasi_id');
			$rekomendasi 		= $this->input->post('rekomendasi');
			$rekomendasi_satker = $this->input->post('rekomendasi_satker');
			$nomor_rekomendasi 	= $this->input->post('nomor_rekomendasi');
			$nilai_rekomendasi 	= $this->input->post('nilai_rekomendasi');
			$id_rekomendasi 	= $this->input->post('id_rekomendasi');

			$satker_id 			= $this->input->post('satker_id');
			$satker 			= $this->input->post('satker');
			$id_satker 			= $this->input->post('id_satker');

			$jumlah_temuan  	= count($judul);
			$jumlah_rekomendasi = count($rekomendasi);
			$jumlah_satker 		= count($satker);
			if ($jumlah_temuan > 0)
			{
				$data_kksar = array(
					'modified_by' 	    => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on' 	    => date('Y-m-d H:i:s', time())
				);
				$this->db->where("id", $kksar_id);
				$hasil_kksar = $this->db->update("z_audit_internal_kksar", $data_kksar);

				$data_delete_temuan['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$this->db->where("internal_kksar_id", $kksar_id);
				$hapus_temuan = $this->db->update("z_audit_internal_kksar_temuan", $data_delete_temuan);
				for ($i=0; $i < $jumlah_temuan; $i++)
				{
					$data_temuan = array(
						'internal_id' 		=> $internal_id,
						'internal_kksar_id' => $kksar_id,
						'nomor_temuan' 	    => $nomor_temuan[$i],
						'judul_temuan' 	    => $judul[$i],
						'nilai_temuan' 	    => $nilai_temuan[$i],
						'database_tl' 	    => $database_tl[$i],
						'uraian' 	        => $uraian[$i],
					);

					if ($id_temuan[$i] != '')
					{
						$data_temuan['deleted'] = 0;
						$data_temuan['modified_by']       = $this->auth->user_id();
						$data_temuan['modified_username'] = $this->auth->user_name();
						$data_temuan['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $id_temuan[$i]);
						$hasil_temuan = $this->db->update("z_audit_internal_kksar_temuan", $data_temuan);
						$internal_kksar_temuan_id = $id_temuan[$i];
					}
					else
					{
						$data_temuan['created_by']       = $this->auth->user_id();
						$data_temuan['created_username'] = $this->auth->user_name();
						$data_temuan['created_on']       = date('Y-m-d H:i:s', time());
						$hasil_temuan = $this->audit_internal_kksar_temuan_model->insert($data_temuan);
						$internal_kksar_temuan_id = $hasil_temuan;
					}

					if ($jumlah_rekomendasi > 0)
					{
						$data_delete_rekomendasi['deleted'] = 1;
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_kksar_id", $kksar_id);
						$this->db->where("internal_kksar_temuan_id", $id_temuan[$i]);
						$hapus_rekomendasi = $this->db->update("z_audit_internal_kksar_rekomendasi", $data_delete_rekomendasi);
						for ($a=0; $a < $jumlah_rekomendasi; $a++)
						{
							if ($temuan_id[$i] == $rekomendasi_id[$a])
							{
								$data_rekomendasi = array(
									'internal_id' 			   => $internal_id,
									'internal_kksar_id' 	   => $kksar_id,
									'internal_kksar_temuan_id' => $internal_kksar_temuan_id,
									'nomor_rekomendasi' 	   => $nomor_rekomendasi[$a],
									'rekomendasi' 			   => $rekomendasi[$a],
									'nilai_rekomendasi'  	   => $nilai_rekomendasi[$a],
									'satker_id' 	   		   => $rekomendasi_satker[$a],
								);

								if ($id_rekomendasi[$a] != '')
								{
									$data_rekomendasi['deleted'] = 0;
									$data_rekomendasi['modified_by']       = $this->auth->user_id();
									$data_rekomendasi['modified_username'] = $this->auth->user_name();
									$data_rekomendasi['modified_on']       = date('Y-m-d H:i:s', time());
									$this->db->where("id", $id_rekomendasi[$a]);
									$hasil_rekomendasi = $this->db->update("z_audit_internal_kksar_rekomendasi", $data_rekomendasi);
								}
								else
								{
									$data_rekomendasi['created_by']       = $this->auth->user_id();
									$data_rekomendasi['created_username'] = $this->auth->user_name();
									$data_rekomendasi['created_on']       = date('Y-m-d H:i:s', time());
									$hasil_rekomendasi = $this->audit_internal_kksar_rekomendasi_model->insert($data_rekomendasi);
								}
							}
						}
					}

					if ($jumlah_satker > 0)
					{
						$data_delete_satker['deleted'] = 1;
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_kksar_id", $kksar_id);
						$this->db->where("internal_kksar_temuan_id", $id_temuan[$i]);
						$hapus_satker = $this->db->update("z_audit_internal_kksar_satker", $data_delete_satker);
						for ($b=0; $b < $jumlah_satker; $b++)
						{
							if ($temuan_id[$i] == $satker_id[$b])
							{
								$data_satker = array(
									'internal_id' 			   => $internal_id,
									'internal_kksar_id' 	   => $kksar_id,
									'internal_kksar_temuan_id' => $internal_kksar_temuan_id,
									'satker_id' 			   => $satker[$b],
								);

								if ($id_satker[$b] != '')
								{
									$data_satker['deleted'] = 0;
									$data_satker['modified_by']       = $this->auth->user_id();
									$data_satker['modified_username'] = $this->auth->user_name();
									$data_satker['modified_on']       = date('Y-m-d H:i:s', time());
									$this->db->where("id", $id_satker[$b]);
									$hasil_satker = $this->db->update("z_audit_internal_kksar_satker", $data_satker);
								}
								else
								{
									$data_satker['created_by']       = $this->auth->user_id();
									$data_satker['created_username'] = $this->auth->user_name();
									$data_satker['created_on']       = date('Y-m-d H:i:s', time());
									$hasil_satker = $this->audit_internal_kksar_satker_model->insert($data_satker);
								}
							}
						}
					}
				}

				if($hasil_kksar)
				{
					Template::set_message('Berhasil Menyimpan Database TL', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan_databasetl_manage/'.base64_encode($internal_id).'/'.base64_encode($kksar_id));
				}
				else
				{
					Template::set_message('Gagal Menyimpan Database TL', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
				}
			}
			else
			{
				Template::set_message('Database TL belum diisi, silahkan lengkapi terlebih dahulu', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan_databasetl_edit/'.base64_encode($internal_id).'/'.base64_encode($kksar_id));
			}
		}

		$list_database_tl = array(
			'1' => 'YA',
			'0' => 'TIDAK',
		);
		Template::set('list_database_tl', $list_database_tl);

		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('internal_id', $internal_id);
		Template::set('kksar_id', $kksar_id);
		Template::set('toolbar_title','Form Ubah Database TL');
		Template::render('wide_simwas');
	}

	public function save_pengajuan_database_tl($status)
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	   = $this->input->post('internal_id');
		$internal_kksar_id = $this->input->post('internal_kksar_id');
		$created_by 	   = $this->input->post('created_by');
		$komentar 	 	   = $this->input->post('komentar');

		$tentang = 'PENGAJUAN DATABASE TL';
		$data = array(
			'status'        	=> $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $internal_kksar_id);
		$hasil = $this->db->update("z_audit_internal_kksar", $data);
		if ($hasil)
		{
			if ($status == 10)
			{
				//penanggung jawab
				// $receiver = 7;
				$subject = 'Pengajuan Database TL';
				$isi = 'Pengajuan Database TL berhasil diajukan ke Penanggung Jawab';
				$success = 'Database TL telah berhasil diajukan ke Penanggung Jawab';
				$error = 'Database TL telah Gagal Diajukan Ke Penanggung Jawab';
			}
			else if ($status == 11)
			{
				//ketua tim
				$receiver = 1;
				$subject = 'Penerimaan Database TL Penanggung Jawab';
				$isi = 'Pengajuan Database TL berhasil disetujui Penanggung Jawab';
				$success = 'Database TL telah berhasil disetujui';
				$error = 'Database TL telah Gagal disetujui';
			}

			$this->db->select("a.*, b.users_id", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->where("a.internal_id", $internal_id);
			$this->db->where("a.posisi_id", $receiver);
			$cek_user = $this->db->get()->row();
			$users_id = $cek_user->users_id;

			$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_laporan_databasetl_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id);

			if ($komentar != '')
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_kksar_id), base64_encode('NORMAL'), base64_encode($tentang), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($komentar), base64_encode($url));
			}
			else
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_kksar_id), base64_encode('NORMAL'), base64_encode($tentang), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($isi), base64_encode($url));
			}
			Template::set_message($success, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
		}
		else
		{
			Template::set_message($error, 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_laporan/'.base64_encode($internal_id));
		}
	}

	public function pelaksanaan_delete()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal", $data);
			if($hasil)
			{
				$this->db->select("*", false);
				$this->db->from("z_audit_internal_plan");
				$this->db->where("deleted", 0);
				$this->db->where("id", $cek->internal_plan_id);
				$cek_plan = $this->db->get()->row();
				if ($cek_plan)
				{
					$data_plan['realisasi']         = 0;
					$data_plan['modified_by']       = $this->auth->user_id();
					$data_plan['modified_username'] = $this->auth->user_name();
					$data_plan['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $cek_plan->id);
					$this->db->update("z_audit_internal_plan", $data_plan);
				}
				Template::set_message('Berhasil Menghapus Pelaksanaan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
			}
			else
			{
				Template::set_message('Gagal Menghapus Pelaksanaan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Pelaksanaan Pengawasan dikarenakan tidak terdapat didalam database', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
		}
	}

	public function pelaksanaan_mapping_usulan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek = $this->db->get()->row();

		$this->db->select("a.*, b.nama as unit_kerja, c.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun", $cek->tahun);
		$this->db->where("a.status IN('1','2')");
		$this->db->where("a.tipe_id !=", 0);
		$this->db->where("a.revisi", 0);
		$this->db->where("a.pelaksana_id",$cek->pelaksana_id);
		$this->db->order_by("a.start_date");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		if ($this->input->post('submit'))
		{
			$internal_id 	  = $this->input->post('internal_id');
			$internal_plan_id = $this->input->post('internal_plan_id');

			$return = $this->mapping_program_pengawasan($internal_id, $internal_plan_id);
			if ($return)
			{
				Template::set_message('Berhasil Menyimpan Mapping Usulan PKPT/PKPP', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
			}
			else
			{
				Template::set_message('Gagal Menyimpan Mapping Usulan PKPT/PKPP', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
			}
		}

		Template::set('internal_id', $id);
		Template::set('toolbar_title','Daftar Usulan PKPT/PKPP');
		Template::render();
	}

	public function pelaksanaan_unmapping_usulan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id = base64_decode($this->uri->segment(4));

		$return = $this->unmapping_program_pengawasan($id);
		if ($return)
		{
			Template::set_message('Berhasil Menyimpan data unMapping pelaksanaan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
		}
		else
		{
			Template::set_message('Gagal Menyimpan data unMapping pelaksanaan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
		}
	}

	public function non_pelaksanaan()
	{
		$this->auth->restrict('Audit.Manajemen.Non_pelaksanaan');
		if ($this->input->post('cari'))
		{
			$pelaksana     = $this->input->post('pelaksana');
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
		}
		else
		{
			$pelaksana     = 'ALL';
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
		}

		$this->db->select("a.*, d.nama as tipe_pengawasan, f.nama as pelaksana", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.pelaksana_id = f.id","LEFT");
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("c.tipe_id", 5);
		$this->db->where("a.deleted", 0);
		if ($pelaksana != 'ALL')
		{
			$this->db->where("a.pelaksana_id",$pelaksana);
		}
		$this->db->order_by("start_date","DESC");
		$result = $this->db->get()->result();

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_satker['ALL'] = 'Pilih Semua';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('status', $status);
		Template::set('tipe', $tipe);
		Template::set('pelaksana', $pelaksana);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Pelaksanaan Non Pengawasan');
		Template::render('wide_simwas');
	}

	public function non_pelaksanaan_delete()
	{
		$this->auth->restrict('Audit.Manajemen.Non_pelaksanaan');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal", $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menghapus Pelaksanaan Non Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/non_pelaksanaan');
			}
			else
			{
				Template::set_message('Gagal Menghapus Pelaksanaan Non Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/non_pelaksanaan');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Pelaksanaan Non Pengawasan dikarenakan tidak terdapat didalam database', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/non_pelaksanaan');
		}
	}

	public function pelaksanaan_detail_tim()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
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

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.internal_schedule_room_id", 0);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$room = $this->db->get()->result();
		Template::set('room', $room);

		Template::set('internal_id', $id);
		Template::set('toolbar_title','Rincian Pelaksana Penugasan');
		Template::render();
	}

	public function surat_tugas_modal()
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
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("b.posisi_sort");
		$this->db->group_by("b.id");
		$auditor_posisi = $this->db->get()->result();
		Template::set('auditor_posisi', $auditor_posisi);

		$surat_tugas = $this->audit_internal_surat_tugas_model->get_surat_tugas_detail($id);
		Template::set('surat_tugas', $surat_tugas);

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

		$lokasi_st = $this->spj_model->get_lokasi_penugasan($id);
		Template::set('lokasi_st', $lokasi_st);

		$lampiran = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($id, 'LAPORAN PENUGASAN');
		Template::set('lampiran',$lampiran);

		$draft_lampiran = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($id, 'DRAFT LAPORAN PENUGASAN');
		Template::set('draft_lampiran',$draft_lampiran);

		$file_notula = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($id, 'NOTULA');
		Template::set('file_notula',$file_notula);

		$file_undangan = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($id, 'UNDANGAN');
		Template::set('file_undangan',$file_undangan);

		$file_absensi = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($id, 'DAFTAR HADIR');
		Template::set('file_absensi',$file_absensi);

		$file_narsum = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($id, 'BAHAN NARASUMBER');
		Template::set('file_narsum',$file_narsum);

		$file_pendukung = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('file_pendukung',$file_pendukung);

		$serah_terima = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($id, 'BUKTI SERAH TERIMA');
		Template::set('serah_terima',$serah_terima);

		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lhp a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.kategori", "FINAL");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.id","DESC");
		$lampiran_lhp = $this->db->get()->result();
		Template::set('lampiran_lhp', $lampiran_lhp);

		$this->db->select("a.*, b.nama as unit_kerja, c.nama as tipe_pengawasan, d.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id","LEFT");
		$this->db->where("a.kode", $header->kode);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.revisi", 0);
		$usulan_perencanaan = $this->db->get()->row();
		Template::set('usulan_perencanaan', $usulan_perencanaan);

		if ($header->survey == 1) {
			if ($header->tipe_id == 1 || $header->tipe_id == 2 || $header->tipe_id == 3 || $header->tipe_id == 4) {
				$tipe_survey = 1;
			} else {
				if ($header->sub_tipe_id == 14 || $header->sub_tipe_id == 25 || $header->sub_tipe_id == 27) {
					$tipe_survey = 2;
				} else {
					$tipe_survey = 2;
				}
			}
		} else {
			$tipe_survey = 0;
		}

		$penugasan = $this->survey_model->get_penugasan($id);
		Template::set('penugasan', $penugasan);

		$survey    = $this->survey_model->get_survey($tipe_survey);
		Template::set('survey', $survey);

		Template::set('tipe_survey',$tipe_survey);
		Template::set('internal_id',$id);
		Template::set('toolbar_title','Rincian Penugasan');
		Template::render();
	}

	public function surat_tugas_peserta()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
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

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.internal_schedule_room_id", 0);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$room = $this->db->get()->result();
		Template::set('room', $room);

		Template::set('internal_id', $id);
		Template::set('toolbar_title','Rincian Pelaksana Penugasan');
		Template::set_view('manajemen/surat_tugas/detail_peserta');
		Template::render();
	}

	public function surat_tugas_konfirmasi_list()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.eksternal_nama as nama_pegawai, b.konfirmasi_status, b.konfirmasi_keterangan, c.nama as satuan_kerja, d.nama as tim_kerja, e.lokasi_detail, e.negara_id, f.nama as provinsi_nama, g.nama as kabkota_nama, h.nama as negara_nama", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_lokasi e","b.internal_lokasi_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","e.kabkota_id = g.id AND g.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_negara h","e.negara_id = h.id AND h.deleted = 0","LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		$list_konfirmasi_status = array(
			'ALL' => 'Pilih Semua',
			'0'   => 'Belum Konfirmasi',
			'1'   => 'Hadir',
			'2'   => 'Tidak Hadir',
		);
		Template::set('list_konfirmasi_status', $list_konfirmasi_status);

		Template::set('internal_id', $id);
		Template::set('toolbar_title','Daftar Konfirmasi Kehadiran');
		Template::set_view('manajemen/surat_tugas/list_konfirmasi_kehadiran');
		Template::render();
	}
	
	public function presensi_list()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$daftar_lokasi   = $this->daftar_hadir_model->get_daftar_hadir_st($internal_id);
		Template::set('daftar_lokasi', $daftar_lokasi);

        $akses  = $this->daftar_hadir_model->get_daftar_hadir_akses($daftar_lokasi[0]->pelaksana_bidang_id);
		Template::set('akses', $akses);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Daftar Hadir dan Tanda Terima Seminar Kit');
		Template::set_view('manajemen/surat_tugas/list_presensi');
		Template::render();
	}

	public function presensi_main()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');

		$detail  = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		$waktu   = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
		$peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'ALL');
		Template::set('detail', $detail);
		Template::set('waktu', $waktu);
		Template::set('peserta', $peserta);

		$akses  = $this->daftar_hadir_model->get_daftar_hadir_akses($detail->pelaksana_bidang_id);
		Template::set('akses', $akses);

		if ($detail->kategori_kegiatan == 1) {
			$kategori_kegiatan = 'Kegiatan (Offline)';
		} else if ($detail->kategori_kegiatan == 2) {
			$kategori_kegiatan = 'Kegiatan (Online)';
		} else {
			$kategori_kegiatan = 'Kegiatan (Hybrid - Online dan Offline)';
		}
		Template::set('kategori_kegiatan', $kategori_kegiatan);

		if (!empty($detail->kategori)) {
			if ($detail->kategori == 1) {
				$jenis_kegiatan = 'Penugasan';
			} else if ($detail->kategori == 2) {
				$jenis_kegiatan = 'Pengawasan';
			} else if ($detail->kategori == 3) {
				$jenis_kegiatan = 'Lembur';
			} else if ($detail->kategori == 4) {
				$jenis_kegiatan = 'RDK';
			} else {
				$jenis_kegiatan = '-';
			}
		} else {
			$jenis_kegiatan = '-';
		}
		Template::set('jenis_kegiatan', $jenis_kegiatan);

		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('toolbar_title','Daftar Hadir dan Tanda Terima Seminar Kit');
		Template::set_view('manajemen/daftar_hadir/content_presensi');
		Template::render();
	}

	public function presensi_manage()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$pegawai_nama    = $this->input->post('pegawai_nama');
		$internal_id     = $this->input->post('internal_id');

		$detail = $this->daftar_hadir_pegawai_model->get_presensi_by_name($daftar_hadir_id, 'ALL', $pegawai_nama, 'ALL');
		Template::set('detail', $detail);

		$detail_list = $this->daftar_hadir_pegawai_model->get_list_by_name($daftar_hadir_id, 'ALL', $pegawai_nama, 'ALL');
		Template::set('detail_list', $detail_list);

		$list_peran = array(
            ''  => '--- Pilih Peran ---',
            '1' => 'Peserta Internal',
            '2' => 'Peserta Eksternal',
            '3' => 'Narasumber'
        );
		Template::set('list_peran', $list_peran);

		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('pegawai_nama', $pegawai_nama);
		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Kelola Presensi a.n. <b>'.$pegawai_nama.'</b>');
		Template::set_view('manajemen/daftar_hadir/form_presensi');
		Template::render();
	}

	public function presensi_update()
    {
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
        $daftar_hadir_id = $this->input->post('daftar_hadir_id');
        $pegawai_nama 	 = $this->input->post('pegawai_nama');
        $peran           = $this->input->post('peran');
        $nama            = $this->input->post('nama');
        $jabatan         = $this->input->post('jabatan');
        $organisasi      = $this->input->post('organisasi');
        $email           = $this->input->post('email');
        $no_telp         = $this->input->post('no_telp');
        
        $data = array(
            'peran'      		=> $peran, 
            'nama'       		=> $nama, 
            'jabatan'    		=> $jabatan, 
            'organisasi' 		=> $organisasi, 
            'email'      		=> $email, 
            'no_telp'    		=> $no_telp, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
        );
		$this->db->where("nama", $pegawai_nama);
		$this->db->where("daftar_hadir_id", $daftar_hadir_id);
		$hasil = $this->db->update("z_daftar_hadir_pegawai", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Presensi berhasil diperbaharui';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Presensi gagal diperbaharui';
		}

		die(json_encode($result));
    }

	public function presensi_edit_waktu()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$pegawai_nama    = $this->input->post('pegawai_nama');

		$daftar_hadir = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('daftar_hadir', $daftar_hadir);

		$waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
		Template::set('waktu', $waktu);

		$presensi_list = array();
		foreach ($waktu as $w) {
			$presensi = $this->daftar_hadir_pegawai_model->get_presensi_by_name($daftar_hadir_id, $w->tanggal, $pegawai_nama, 'DAFTAR HADIR');
			if ($presensi) {
				$presensi_list[] = $presensi;
			} else {
				$empty_presensi = new stdClass();
				$empty_presensi->id = null;
				$empty_presensi->tanggal = $w->tanggal;
				$empty_presensi->jam_checkin = '';
				$empty_presensi->jam_checkout = '';
				$presensi_list[] = $empty_presensi;
			}
		}
		Template::set('presensi_list', $presensi_list);

		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('pegawai_nama', $pegawai_nama);
		Template::set('toolbar_title','Edit Jam a.n. <b>'.$pegawai_nama.'</b>');
		Template::set_view('manajemen/daftar_hadir/form_edit_waktu');
		Template::render();
	}

	public function presensi_edit_waktu_update()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$pegawai_nama    = $this->input->post('pegawai_nama');
		$id              = $this->input->post('id');
		$tanggal         = $this->input->post('tanggal');
		$jam_checkin     = $this->input->post('jam_checkin');
		$jam_checkout    = $this->input->post('jam_checkout');

		$check_existing = $this->db->where('daftar_hadir_id', $daftar_hadir_id)
								   ->where('nama', $pegawai_nama)
								   ->where('tanggal', $tanggal)
								   ->where('deleted', 0)
								   ->get('z_daftar_hadir_pegawai')
								   ->row();

		if (!$check_existing) {
			$result['status'] = 'error';
			$result['msg']    = 'Data belum ada, tidak bisa di-edit!';
			die(json_encode($result));
		}

		if (empty($jam_checkin) || $jam_checkin == '00:00:00') {
			$result['status'] = 'error';
			$result['msg']    = 'Check-in tidak boleh kosong!';
			die(json_encode($result));
		}

		$has_original_checkout = !empty($check_existing->jam_checkout) && $check_existing->jam_checkout != '00:00:00';

		if ($has_original_checkout) {
			if (empty($jam_checkout) || $jam_checkout == '00:00:00') {
				$result['status'] = 'error';
				$result['msg']    = 'Check-out tidak boleh kosong jika sudah ada sebelumnya!';
				die(json_encode($result));
			}
		}

		$data = array(
			'jam_checkin'       => $jam_checkin,
			'jam_checkout'      => $jam_checkout,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);

		$this->db->where('id', $check_existing->id);
		$hasil = $this->db->update('z_daftar_hadir_pegawai', $data);

		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Jam berhasil diperbarui';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Jam gagal diperbarui';
		}

		die(json_encode($result));
	}

	public function presensi_delete()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$tanggal 		 = $this->input->post('tanggal');
		$pegawai_nama 	 = $this->input->post('pegawai_nama');
		$kategori 	 	 = $this->input->post('kategori');
		$data = array(
			'deleted' 			=> 1, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		if ($tanggal != 'ALL') {
			$this->db->where("tanggal", $tanggal);
		}
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		// Antisipasi nama null atau kosong (''), agar data dengan nama kosong/null bisa terhapus
		$this->db->group_start();
		if ($pegawai_nama === null || $pegawai_nama === '') {
			// Hapus semua yang nama-nya null atau kosong
			$this->db->where("(nama IS NULL OR nama = '' AND daftar_hadir_id = '$daftar_hadir_id')", null, false);
		} else {
			$this->db->where("nama", $pegawai_nama);
		}
		$this->db->group_end();
		$this->db->where("daftar_hadir_id", $daftar_hadir_id);
		$hasil = $this->db->update("z_daftar_hadir_pegawai", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Presensi berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Presensi gagal dihapus';
		}

		die(json_encode($result));
	}

	public function presensi_delete_detail()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id = $this->input->post('id');
		$data = array(
			'deleted' 			=> 1, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_daftar_hadir_pegawai", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Presensi berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Presensi gagal dihapus';
		}

		die(json_encode($result));
	}

	public function seminarkit_list()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$result          = $this->daftar_hadir_model->get_daftar_hadir_st($internal_id);
		$cek_waktu       = $this->daftar_hadir_waktu_model->get_list($result[0]->id);
		$daftar_hadir_id = $result[0]->id;
		Template::set('result', $result);
		Template::set('daftar_hadir_id', $daftar_hadir_id);

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('detail', $detail);

        $akses  = $this->daftar_hadir_model->get_daftar_hadir_akses($detail->pelaksana_bidang_id);
		Template::set('akses', $akses);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Rincian Seminar Kit');
		Template::set_view('manajemen/surat_tugas/list_seminarkit');
		Template::render();
	}

	public function seminarkit_main()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('detail', $detail);

		$akses  = $this->daftar_hadir_model->get_daftar_hadir_akses($detail->pelaksana_bidang_id);
		Template::set('akses', $akses);

		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('toolbar_title','Rincian Seminar Kit');
		Template::set_view('manajemen/daftar_hadir/content_seminarkit');
		Template::render();
	}

	public function seminarkit_output()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	       = $this->input->post('internal_id');
		$daftar_hadir_id 	   = $this->input->post('daftar_hadir_id');

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('header', $header);

		$daftar_hadir = $this->daftar_hadir_model->get_daftar_hadir_st($internal_id);
		Template::set('daftar_hadir', $daftar_hadir);

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('detail', $detail);

		$result_peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'SEMINAR KIT');
        Template::set('result_peserta', $result_peserta);

		Template::set('internal_id', $internal_id);
		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('toolbar_title','Output Seminar Kit');
		Template::set_view('manajemen/surat_tugas/output_seminarkit');
		Template::render();
	}

	public function seminarkit_update()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$tanda_terima    = $this->input->post('tanda_terima');
		$data = array(
			"tanda_terima"	    => $tanda_terima,
			"modified_by"	    => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"	    => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $daftar_hadir_id);
		$hasil = $this->db->update("z_daftar_hadir", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Tanda terima berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Tanda terima gagal disimpan';
		}

		die(json_encode($result));
	}

	public function daftar_hadir_main()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id 	   = $this->input->post('daftar_hadir_id');
		$cek_waktu             = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
		$daftar_hadir_waktu_id = $cek_waktu[0]->id;
		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('daftar_hadir_waktu_id', $daftar_hadir_waktu_id);

		$daftar_hadir = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		$akses = $this->daftar_hadir_model->get_daftar_hadir_akses($daftar_hadir->pelaksana_bidang_id);
		Template::set('akses', $akses);

		Template::set('toolbar_title','Rincian Daftar Hadir');
		Template::set_view('manajemen/daftar_hadir/main_daftar_hadir');
		Template::render();
	}

	public function daftar_hadir_content()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id   = $this->input->post('daftar_hadir_id');
		$daftar_hadir 	   = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		$waktu_pelaksanaan = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        $lampiran_vb       = $this->daftar_hadir_lampiran_model->get_list($daftar_hadir_id, 'VIRTUAL BACKGROUND');
        $lampiran_materi   = $this->daftar_hadir_lampiran_model->get_list($daftar_hadir_id, 'MATERI');
        $lampiran_deklarasi = $this->daftar_hadir_lampiran_model->get_list($daftar_hadir_id, 'DEKLARASI');
		$akses 	   		   = $this->daftar_hadir_model->get_daftar_hadir_akses($daftar_hadir->pelaksana_bidang_id);
		Template::set('daftar_hadir', $daftar_hadir);
		Template::set('waktu_pelaksanaan', $waktu_pelaksanaan);
		Template::set('lampiran_vb', $lampiran_vb);
		Template::set('lampiran_materi', $lampiran_materi);
		Template::set('lampiran_deklarasi', $lampiran_deklarasi);
		Template::set('akses', $akses);

		if ($daftar_hadir->kategori_kegiatan == 1) {
            $kategori_kegiatan = 'Kegiatan (Offline)';
        } else if ($daftar_hadir->kategori_kegiatan == 2) {
            $kategori_kegiatan = 'Kegiatan (Online)';
        } else {
            $kategori_kegiatan = 'Kegiatan (Hybrid - Online dan Offline)';
        }
		Template::set('kategori_kegiatan', $kategori_kegiatan);

		if (!empty($daftar_hadir->kategori)) {
			if ($daftar_hadir->kategori == 1) {
				$jenis_kegiatan = 'Penugasan';
			} else if ($daftar_hadir->kategori == 2) {
				$jenis_kegiatan = 'Pengawasan';
			} else if ($daftar_hadir->kategori == 3) {
				$jenis_kegiatan = 'Lembur';
			} else if ($daftar_hadir->kategori == 4) {
				$jenis_kegiatan = 'RDK';
			} else {
				$jenis_kegiatan = '-';
			}
		} else {
			$jenis_kegiatan = '-';
		}
		Template::set('jenis_kegiatan', $jenis_kegiatan);

		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('toolbar_title','Rincian Daftar Hadir');
		Template::set_view('manajemen/daftar_hadir/content_daftar_hadir');
		Template::render();
	}

	public function daftar_hadir_list()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$header 			   = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		$cek_header            = $this->daftar_hadir_model->get_daftar_hadir_st($internal_id);
		$cek_waktu             = $this->daftar_hadir_waktu_model->get_list($cek_header[0]->id);
		$daftar_hadir_id       = $cek_header[0]->id;
		$daftar_hadir_waktu_id = $cek_waktu[0]->id;
		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('daftar_hadir_waktu_id', $daftar_hadir_waktu_id);

		$akses = $this->daftar_hadir_model->get_daftar_hadir_akses($header->pelaksana_bidang_id);
		Template::set('akses', $akses);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Rincian Daftar Hadir');
		Template::set_view('manajemen/surat_tugas/list_daftar_hadir');
		Template::render();
	}

	public function daftar_hadir_detail()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('header', $header);

		$daftar_hadir = $this->daftar_hadir_model->get_daftar_hadir_st($internal_id);
		Template::set('daftar_hadir', $daftar_hadir);

		$akses  = $this->daftar_hadir_model->get_daftar_hadir_akses($header->pelaksana_bidang_id);
		Template::set('akses', $akses);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Rincian Daftar Hadir');
		Template::set_view('manajemen/surat_tugas/detail_daftar_hadir');
		Template::render();
	}

	public function daftar_hadir_menu()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = base64_decode($this->uri->segment(4));

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('detail', $detail);

		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('toolbar_title','Rincian Daftar Hadir');
		Template::set_view('manajemen/daftar_hadir/menu');
		Template::render();
	}

	public function daftar_hadir_form()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$internal_id 	 = $this->input->post('internal_id');

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('header', $header);

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('detail', $detail);		

		$ttd_nama = '';
		$ttd_jabatan = '';
		$ttd2_nama = '';
		$ttd2_jabatan = '';

		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		if (!empty($daftar_hadir_id)) {
			$cek_waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
			if (!empty($cek_waktu) && isset($cek_waktu[0])) {
				$ttd_nama = $cek_waktu[0]->ttd_nama ?: '';
				$ttd_jabatan = $cek_waktu[0]->ttd_jabatan ?: '';
				$ttd2_nama = $cek_waktu[0]->ttd2_nama ?: '';
				$ttd2_jabatan = $cek_waktu[0]->ttd2_jabatan ?: '';
			}
		}

		$list_kategori_kegiatan = array(
			'' => 'Pilih Kategori Kegiatan',
			'1' => 'Kegiatan (Offline)',
			'2' => 'Kegiatan (Online)',
			'3' => 'Kegiatan (Hybrid - Online dan Offline)',
		);
		Template::set('list_kategori_kegiatan', $list_kategori_kegiatan);

		$list_kategori = array(
			'ALL' => 'Kategori',
			'1' => 'Penugasan',
			'2' => 'Pengawasan',
			// '3' => 'Lembur',
			'4' => 'RDK',

		);
		Template::set('list_kategori', $list_kategori);

		$list_kabkota[''] = 'Pilih Kota Tujuan';
		$query_kabkota = $this->db->query("SELECT b.* FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY b.id ORDER BY b.nama")->result();
		foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
		Template::set('list_kabkota', $list_kabkota);

		$list_pelaksana[''] = 'Pilih Satuan Kerja';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_pelaksana_bidang[''] = 'Pilih Koordinator Pelaksana';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query as $row) { $list_pelaksana_bidang[$row->id] = $row->nama; }
		Template::set('list_pelaksana_bidang', $list_pelaksana_bidang);

		$list_surat_tugas = ['' => 'Pilih Nomor Surat Tugas'];
		$this->db->select('a.id as internal_id, b.nomor as nomor_st, a.judul');
		$this->db->from('z_audit_internal a');
		$this->db->join('z_audit_internal_surat_tugas b', 'a.id = b.internal_id', 'LEFT');
		$this->db->where('a.deleted', 0);
		$this->db->where('b.status', 2);
		$this->db->where("TRIM(IFNULL(b.nomor,'')) != ''", null, false);
		$start_last_month = date('Y-m-01', strtotime('-1 month'));
		$end_last_month = date('Y-m-t', strtotime('-1 month'));
		$this->db->where("b.tanggal >= '$start_last_month'");
		$this->db->where("b.tanggal <= '$end_last_month'");
		$this->db->order_by('b.tanggal', 'DESC');
		$this->db->order_by('b.nomor', 'DESC');
		$st_rows = $this->db->get()->result();
		foreach ($st_rows as $st) {
			$label = $st->nomor_st;
			if (!empty($st->judul)) {
				$judul_text = $this->htmlToPlainText($st->judul);
				$words = explode(' ', trim($judul_text));
				if (count($words) > 10) {
					$judul_text = implode(' ', array_slice($words, 0, 10)) . '...';
				}
				$label .= ' - ' . $judul_text;
			}
			$list_surat_tugas[$st->internal_id] = $label;
		}
		Template::set('list_surat_tugas', $list_surat_tugas);

		$start_date    	     = date('Y-m-d');
		$start_time    	     = '09:00:00';
		$end_date    	     = date('Y-m-d');
		$end_time    	     = '17:00:00';
		Template::set('start_date', $start_date);
		Template::set('start_time', $start_time);
		Template::set('end_date', $end_date);
		Template::set('end_time', $end_time);

		$list_pegawai = ['' => 'Pilih Pegawai'];
		$query_pegawai = $this->daftar_hadir_pegawai_model->get_all_pegawai();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		Template::set('list_pegawai_with_jabatan', $query_pegawai);

		Template::set('ttd_nama', isset($cek_waktu[0]) ? ($cek_waktu[0]->ttd_nama ?: '') : '');
		Template::set('ttd_jabatan', isset($cek_waktu[0]) ? ($cek_waktu[0]->ttd_jabatan ?: '') : '');
		Template::set('ttd2_nama', isset($cek_waktu[0]) ? ($cek_waktu[0]->ttd2_nama ?: '') : '');
		Template::set('ttd2_jabatan', isset($cek_waktu[0]) ? ($cek_waktu[0]->ttd2_jabatan ?: '') : '');
		
		if ($detail) {
			$cek_waktu           = $this->daftar_hadir_waktu_model->get_list($detail->id);

			$pelaksana_id 		 = $detail->pelaksana_id;
			$pelaksana_bidang_id = $detail->pelaksana_bidang_id;
			$judul    			 = $detail->judul;
			$kabkota_id    	     = $detail->kabkota_id;
			$lokasi_detail    	 = $detail->lokasi_detail;
			$start_date    	     = ($cek_waktu && isset($cek_waktu[0])) ? $detail->tanggal_awal : '';
			$start_time    	     = ($cek_waktu && isset($cek_waktu[0])) ? $cek_waktu[0]->jam_awal : '';
			$end_date    	     = ($cek_waktu && isset($cek_waktu[0])) ? $detail->tanggal_akhir : '';
			$end_time    	     = ($cek_waktu && isset($cek_waktu[0])) ? $cek_waktu[0]->jam_akhir : '';
			
			$pegawai_id = '';
			if (!empty($cek_waktu) && isset($cek_waktu[0])) {
				$ttd_nama 		= $cek_waktu[0]->ttd_nama ?: '';
				$ttd_jabatan 	= $cek_waktu[0]->ttd_jabatan ?: '';
				$ttd2_nama 		= $cek_waktu[0]->ttd2_nama ?: '';
				$ttd2_jabatan 	= $cek_waktu[0]->ttd2_jabatan ?: '';
				
				if (!empty($ttd_nama)) {
					$sql = "SELECT id FROM z_manajemen_auditor WHERE nama = " . $this->db->escape($ttd_nama) . " AND deleted = 0 LIMIT 1";
					$pegawai_search = $this->db->query($sql)->row();

					if (!$pegawai_search) {
						$sql2 = "SELECT id FROM z_parameter_pegawai_inspektorat WHERE nama = " . $this->db->escape($ttd_nama) . " AND deleted = 0 LIMIT 1";
						$pegawai_search = $this->db->query($sql2)->row();
					}

					if ($pegawai_search) {
						$pegawai_id = $pegawai_search->id;
					}
				}
			}
		} else {
			$pelaksana_id 		 = $header->pelaksana_id;
			$pelaksana_bidang_id = $header->pelaksana_bidang_id;
			$judul    			 = $header->judul;
			$kabkota_id    	     = $lokasi_st[0]->kabkota_id;
			$lokasi_detail    	 = $lokasi_st[0]->lokasi_detail;
			$start_date    	     = $header->start_date;
			$start_time    	     = $header->start_time;
			$end_date    	     = $header->end_date;
			$end_time    	     = $header->end_time;
			$pegawai_id = '';
		}
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('judul', $judul);
		Template::set('kabkota_id', $kabkota_id);
		Template::set('lokasi_detail', $lokasi_detail);
		Template::set('start_date', $start_date);
		Template::set('start_time', $start_time);
		Template::set('end_date', $end_date);
		Template::set('end_time', $end_time);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('ttd_nama', $ttd_nama);
		Template::set('ttd_jabatan', $ttd_jabatan);
		Template::set('ttd2_nama', $ttd2_nama);
		Template::set('ttd2_jabatan', $ttd2_jabatan);

		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Form Daftar Hadir');
		Template::set_view('manajemen/surat_tugas/form_daftar_hadir');
		Template::render();
	}

	public function daftar_hadir_form2()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('detail', $detail);		

		$list_kategori_kegiatan = array(
			'' => 'Pilih Kategori Kegiatan',
			'1' => 'Kegiatan (Offline)',
			'2' => 'Kegiatan (Online)',
			'3' => 'Kegiatan (Hybrid - Online dan Offline)',
		);
		Template::set('list_kategori_kegiatan', $list_kategori_kegiatan);

		$list_kabkota[''] = 'Pilih Kota Tujuan';
		$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 GROUP BY id ORDER BY nama")->result();
		foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
		Template::set('list_kabkota', $list_kabkota);

		$list_pelaksana[''] = 'Pilih Satuan Kerja';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_pelaksana_bidang[''] = 'Pilih Koordinator Pelaksana';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query as $row) { $list_pelaksana_bidang[$row->id] = $row->nama; }
		Template::set('list_pelaksana_bidang', $list_pelaksana_bidang);

		$cek_waktu           = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
		$pelaksana_id 		 = $detail->pelaksana_id;
		$pelaksana_bidang_id = $detail->pelaksana_bidang_id;
		$judul    			 = $detail->judul;
		$kabkota_id    	     = $detail->kabkota_id;
		$lokasi_detail    	 = $detail->lokasi_detail;
		$start_date    	     = $detail->tanggal_awal;
		$start_time    	     = $cek_waktu[0]->jam_awal;
		$end_date    	     = $detail->tanggal_akhir;
		$end_time    	     = $cek_waktu[0]->jam_akhir;

		$ttd_nama = '';
		$ttd_jabatan = '';
		$ttd2_nama = '';
		$ttd2_jabatan = '';

		if (!empty($cek_waktu) && isset($cek_waktu[0])) {
			$ttd_nama = $cek_waktu[0]->ttd_nama ?: '';
			$ttd_jabatan = $cek_waktu[0]->ttd_jabatan ?: '';
			$ttd2_nama = $cek_waktu[0]->ttd2_nama ?: '';
			$ttd2_jabatan = $cek_waktu[0]->ttd2_jabatan ?: '';
		}

		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('judul', $judul);
		Template::set('kabkota_id', $kabkota_id);
		Template::set('lokasi_detail', $lokasi_detail);
		Template::set('start_date', $start_date);
		Template::set('start_time', $start_time);
		Template::set('end_date', $end_date);
		Template::set('end_time', $end_time);

		
		$list_kategori = array(
			'' => 'Pilih Jenis Kegiatan',
			'1' => 'Penugasan',
			'2' => 'Pengawasan',
			// '3' => 'Lembur',
			'4' => 'RDK',

		);
		Template::set('list_kategori', $list_kategori);

		$list_surat_tugas = ['' => 'Pilih Nomor Surat Tugas'];
		$this->db->select('a.id as internal_id, b.nomor as nomor_st, a.judul');
		$this->db->from('z_audit_internal a');
		$this->db->join('z_audit_internal_surat_tugas b', 'a.id = b.internal_id', 'LEFT');
		$this->db->where('a.deleted', 0);
		$this->db->where('b.status', 2);
		$this->db->where("TRIM(IFNULL(b.nomor,'')) != ''", null, false);
		$start_last_month = date('Y-m-01', strtotime('-1 month'));
		$end_last_month = date('Y-m-t', strtotime('-1 month'));
		$this->db->where("b.tanggal >= '$start_last_month'");
		$this->db->where("b.tanggal <= '$end_last_month'");
		$this->db->order_by('b.tanggal', 'DESC');
		$this->db->order_by('b.nomor', 'DESC');
		$st_rows = $this->db->get()->result();
		foreach ($st_rows as $st) {
			$label = $st->nomor_st;
			if (!empty($st->judul)) {
				$judul_text = $this->htmlToPlainText($st->judul);
				$words = explode(' ', trim($judul_text));
				if (count($words) > 10) {
					$judul_text = implode(' ', array_slice($words, 0, 10)) . '...';
				}
				$label .= ' - ' . $judul_text;
			}
			$list_surat_tugas[$st->internal_id] = $label;
		}
		Template::set('list_surat_tugas', $list_surat_tugas);

		$list_pegawai = ['' => 'Pilih Pegawai'];
		$query_pegawai = $this->daftar_hadir_pegawai_model->get_all_pegawai();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		Template::set('ttd_nama', $ttd_nama);
		Template::set('ttd_jabatan', $ttd_jabatan);
		Template::set('ttd2_nama', $ttd2_nama);
		Template::set('ttd2_jabatan', $ttd2_jabatan);

		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('toolbar_title','Form Daftar Hadir');
		Template::set_view('manajemen/daftar_hadir/form_daftar_hadir');
		Template::render();
	}

	public function daftar_hadir_form2_modal()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');

		$ttd_nama = '';
		$ttd_jabatan = '';
		$ttd2_nama = '';
		$ttd2_jabatan = '';

		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		if (!empty($daftar_hadir_id)) {
			$cek_waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
			if (!empty($cek_waktu) && isset($cek_waktu[0])) {
				$ttd_nama = $cek_waktu[0]->ttd_nama ?: '';
				$ttd_jabatan = $cek_waktu[0]->ttd_jabatan ?: '';
				$ttd2_nama = $cek_waktu[0]->ttd2_nama ?: '';
				$ttd2_jabatan = $cek_waktu[0]->ttd2_jabatan ?: '';
			}
		}

		$list_kategori_kegiatan = array(
			'' => 'Pilih Kategori Kegiatan',
			'1' => 'Kegiatan (Offline)',
			'2' => 'Kegiatan (Online)',
			'3' => 'Kegiatan (Hybrid - Online dan Offline)',
		);
		Template::set('list_kategori_kegiatan', $list_kategori_kegiatan);

		$list_kategori = array(
			'ALL' => 'Kategori',
			'1' => 'Penugasan',
			'2' => 'Pengawasan',
			// '3' => 'Lembur',
			'4' => 'RDK',

		);
		Template::set('list_kategori', $list_kategori);

		$list_kabkota[''] = 'Pilih Kota Tujuan';
		$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 GROUP BY id ORDER BY nama")->result();
		foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
		Template::set('list_kabkota', $list_kabkota);

		$list_pelaksana[''] = 'Pilih Satuan Kerja';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_pelaksana_bidang[''] = 'Pilih Koordinator Pelaksana';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query as $row) { $list_pelaksana_bidang[$row->id] = $row->nama; }
		Template::set('list_pelaksana_bidang', $list_pelaksana_bidang);

		$list_surat_tugas = ['' => 'Pilih Nomor Surat Tugas'];
		$this->db->select('a.id as internal_id, b.nomor, a.judul');
		$this->db->from('z_audit_internal a');
		$this->db->join('z_audit_internal_surat_tugas b', 'a.id = b.internal_id', 'LEFT');
		$this->db->where('a.deleted', 0);
		$this->db->where('(b.nomor IS NOT NULL AND b.nomor != "")', null, false);
		$start_last_month = date('Y-m-01', strtotime('first day of last month'));
		$end_last_month = date('Y-m-t');
		$this->db->where("b.tanggal >= '$start_last_month'");
		$this->db->where("b.tanggal <= '$end_last_month'");
		$this->db->order_by('b.tanggal', 'DESC');
		$this->db->order_by('b.nomor', 'DESC');
		$query_st = $this->db->get()->result();
		foreach ($query_st as $st) {
			$label = $st->nomor;
			if (!empty($st->judul)) {
				$judul_text = $this->htmlToPlainText($st->judul);
				$words = explode(' ', trim($judul_text));
				if (count($words) > 10) {
					$judul_text = implode(' ', array_slice($words, 0, 10)) . '...';
				}
				$label .= ' - ' . $judul_text;
			}
			$list_surat_tugas[$st->internal_id] = $label;
		}
		Template::set('list_surat_tugas', $list_surat_tugas);

		$start_date    	     = date('Y-m-d');
		$start_time    	     = '09:00:00';
		$end_date    	     = date('Y-m-d');
		$end_time    	     = '17:00:00';
		Template::set('start_date', $start_date);
		Template::set('start_time', $start_time);
		Template::set('end_date', $end_date);
		Template::set('end_time', $end_time);

		$list_pegawai = ['' => 'Pilih Pegawai'];
		$query_pegawai = $this->daftar_hadir_pegawai_model->get_all_pegawai();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		Template::set('list_pegawai_with_jabatan', $query_pegawai);

		Template::set('ttd_nama', isset($cek_waktu[0]) ? ($cek_waktu[0]->ttd_nama ?: '') : '');
		Template::set('ttd_jabatan', isset($cek_waktu[0]) ? ($cek_waktu[0]->ttd_jabatan ?: '') : '');
		Template::set('ttd2_nama', isset($cek_waktu[0]) ? ($cek_waktu[0]->ttd2_nama ?: '') : '');
		Template::set('ttd2_jabatan', isset($cek_waktu[0]) ? ($cek_waktu[0]->ttd2_jabatan ?: '') : '');

		$detail = (object) [
			'kategori' => '',
			'kategori_kegiatan' => '',
			'pegawai_id' => '',
			'internal_id' => '',
			'jabatan' => '',
			'pegawai2_nama' => '',
			'jabatan2_text' => ''
		];
		Template::set('detail', $detail);

		Template::set('toolbar_title','Form Daftar Hadir');
		Template::set_view('manajemen/daftar_hadir/form_daftar_hadir_modal');
		Template::render();
	}

	public function get_surat_tugas_detail()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		
		if (!$internal_id) {
			die(json_encode(['status' => 'error', 'msg' => 'internal_id tidak ada']));
		}

		$this->db->select('a.pelaksana_id, a.pelaksana_bidang_id, a.judul, a.start_date, a.end_date, a.start_time, a.end_time, b.nomor');
		$this->db->from('z_audit_internal a');
		$this->db->join('z_audit_internal_surat_tugas b', 'a.id = b.internal_id', 'LEFT');
		$this->db->where('a.id', $internal_id);
		$this->db->where('a.deleted', 0);
		$detail_st = $this->db->get()->row();

		$this->db->select('kabkota_id, lokasi_detail');
		$this->db->from('z_audit_internal_lokasi');
		$this->db->where('internal_id', $internal_id);
		$this->db->where('deleted', 0);
		$this->db->order_by('id', 'ASC');
		$this->db->limit(1);
		$lokasi = $this->db->get()->row();

		if ($detail_st) {
			$result = [
				'status' => 'success',
				'pelaksana_id' => $detail_st->pelaksana_id,
				'pelaksana_bidang_id' => $detail_st->pelaksana_bidang_id,
				'judul' => $detail_st->judul,
				'start_date' => $detail_st->start_date,
				'end_date' => $detail_st->end_date,
				'start_time' => date('H:i', strtotime($detail_st->start_time)),
				'end_time' => date('H:i', strtotime($detail_st->end_time)),
				'kabkota_id' => $lokasi ? $lokasi->kabkota_id : '',
				'lokasi_detail' => $lokasi ? $lokasi->lokasi_detail : '',
				'nomor_surat' => $detail_st->nomor ?: ''
			];
		} else {
			$result = ['status' => 'error', 'msg' => 'Data surat tugas tidak ditemukan'];
		}

		die(json_encode($result));
	}

	public function daftar_hadir_get_lokasi()
	{
		$lokasi_id = $this->input->post('lokasi_id');
		$this->db->select('a.*');
		$this->db->from('z_audit_internal_lokasi a');
		$this->db->join('z_parameter_satker_kabkota b','a.kabkota_id = b.id','LEFT');
		$this->db->where('a.id', $lokasi_id);
		$this->db->where('a.deleted', 0);
		$this->db->group_by('b.id');
		$this->db->order_by('b.nama');
		$data =  $this->db->get()->row();
		die(json_encode($data));
	}
	
	public function daftar_hadir_lampiran_form()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	 = $this->input->post('internal_id');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$kategori        = $this->input->post('kategori');

		Template::set('internal_id',$internal_id);
		Template::set('daftar_hadir_id',$daftar_hadir_id);
		Template::set('kategori',$kategori);
		Template::set('toolbar_title','Manage Lampiran - '.ucwords(strtolower($kategori)));
		Template::set_view('manajemen/surat_tugas/form_daftar_hadir_lampiran');
		Template::render();
	}

	public function daftar_hadir_lampiran_form2()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$kategori        = $this->input->post('kategori');

		Template::set('daftar_hadir_id',$daftar_hadir_id);
		Template::set('kategori',$kategori);
		Template::set('toolbar_title','Manage Lampiran - '.ucwords(strtolower($kategori)));
		Template::set_view('manajemen/daftar_hadir/form_daftar_hadir_lampiran');
		Template::render();
	}

	public function daftar_hadir_link_form()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	 = $this->input->post('internal_id');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('detail', $detail);

		Template::set('internal_id',$internal_id);
		Template::set('daftar_hadir_id',$daftar_hadir_id);
		Template::set('toolbar_title','Manage Link Zoom');
		Template::set_view('manajemen/surat_tugas/form_daftar_hadir_link');
		Template::render();
	}

	public function daftar_hadir_link_form2()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('detail', $detail);

		Template::set('daftar_hadir_id',$daftar_hadir_id);
		Template::set('toolbar_title','Manage Link Zoom');
		Template::set_view('manajemen/daftar_hadir/form_daftar_hadir_link');
		Template::render();
	}
	
	public function daftar_hadir_waktu_form()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	 	   = $this->input->post('internal_id');
		$daftar_hadir_id 	   = $this->input->post('daftar_hadir_id');
		$daftar_hadir_waktu_id = $this->input->post('daftar_hadir_waktu_id');

		$detail = $this->daftar_hadir_waktu_model->get_detail($daftar_hadir_waktu_id);
		Template::set('detail', $detail);

		Template::set('internal_id',$internal_id);
		Template::set('daftar_hadir_id',$daftar_hadir_id);
		Template::set('daftar_hadir_waktu_id',$daftar_hadir_waktu_id);
		Template::set('toolbar_title','Manage Waktu Pelaksanaan');
		Template::set_view('manajemen/surat_tugas/form_daftar_hadir_waktu');
		Template::render();
	}

	public function daftar_hadir_waktu_form2()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id 	   = $this->input->post('daftar_hadir_id');
		$daftar_hadir_waktu_id = $this->input->post('daftar_hadir_waktu_id');

		$detail = $this->daftar_hadir_waktu_model->get_detail($daftar_hadir_waktu_id);
		Template::set('detail', $detail);

		Template::set('daftar_hadir_id',$daftar_hadir_id);
		Template::set('daftar_hadir_waktu_id',$daftar_hadir_waktu_id);
		Template::set('toolbar_title','Manage Waktu Pelaksanaan');
		Template::set_view('manajemen/daftar_hadir/form_daftar_hadir_waktu');
		Template::render();
	}

	public function daftar_hadir_waktu_delete()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id 	   = $this->input->post('daftar_hadir_id');
		$daftar_hadir_waktu_id = $this->input->post('daftar_hadir_waktu_id');

		$response = array(
			'status' => 'error',
			'msg' => 'Gagal menghapus jadwal'
		);

		if ($daftar_hadir_id && $daftar_hadir_waktu_id) {
			$delete = $this->daftar_hadir_waktu_model->delete($daftar_hadir_waktu_id);

			if ($delete) {
				$response = array(
					'status' => 'success',
					'msg' => 'Jadwal berhasil dihapus'
				);
			}
		}

		echo json_encode($response);
	}

	public function daftar_hadir_output()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	       = $this->input->post('internal_id');
		$daftar_hadir_id 	   = $this->input->post('daftar_hadir_id');
		$daftar_hadir_waktu_id = $this->input->post('daftar_hadir_waktu_id');

		$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		Template::set('header', $header);

		$daftar_hadir = $this->daftar_hadir_model->get_daftar_hadir_st($internal_id);
		Template::set('daftar_hadir', $daftar_hadir);

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		Template::set('detail', $detail);

		$waktu = $this->daftar_hadir_waktu_model->get_detail($daftar_hadir_waktu_id);
		Template::set('waktu', $waktu);

		$kabkota_nama = '';
		if ($detail && !empty($detail->kabkota_id)) {
			$kabkota_query = $this->db->select('nama')->from('z_parameter_satker_kabkota')->where('id', $detail->kabkota_id)->get()->row();
			if ($kabkota_query) {
				$kabkota_nama = $kabkota_query->nama;
			}
		}
		Template::set('kabkota_nama', $kabkota_nama);

		$result_peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, $waktu->tanggal, 'DAFTAR HADIR');
        Template::set('result_peserta', $result_peserta);

		$waktu_pelaksanaan = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
        Template::set('waktu_pelaksanaan', $waktu_pelaksanaan);
		
		$list_tanggal[''] = '--- Pilih Hari Presensi ---';
        $no_tanggal = 1;
		foreach ($waktu_pelaksanaan as $row) { 
            $list_tanggal[$row->id] = tanggal8($row->tanggal)." (Hari Ke-".$no_tanggal.")";
            $no_tanggal++; 
        }
		Template::set('list_tanggal', $list_tanggal);
		
		Template::set('internal_id', $internal_id);
		Template::set('daftar_hadir_id', $daftar_hadir_id);
		Template::set('daftar_hadir_waktu_id', $daftar_hadir_waktu_id);
		Template::set('toolbar_title','Output Daftar Hadir');
		Template::set_view('manajemen/surat_tugas/output_daftar_hadir');
		Template::render();
	}

	public function daftar_hadir_cetak()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id 	   = base64_decode($this->uri->segment(4));
		$daftar_hadir_waktu_id = base64_decode($this->uri->segment(5));
		$hide_jam              = $this->uri->segment(6);

		$detail 		   = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		$waktu 			   = $this->daftar_hadir_waktu_model->get_detail($daftar_hadir_waktu_id);
		$result_peserta    = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, $waktu->tanggal, 'DAFTAR HADIR');

		$kabkota_nama = '';
		if ($detail && !empty($detail->kabkota_id)) {
			$kabkota_query = $this->db->select('nama')->from('z_parameter_satker_kabkota')->where('id', $detail->kabkota_id)->get()->row();
			if ($kabkota_query) {
				$kabkota_nama = $kabkota_query->nama;
			}
		}

		$data['detail'] 	     	   = $detail;
		$data['result_peserta']  	   = $result_peserta;
		$data['waktu']   		 	   = $waktu;
		$data['kabkota_nama']    	   = $kabkota_nama;
		$data['daftar_hadir_id'] 	   = $daftar_hadir_id;
		$data['daftar_hadir_waktu_id'] = $daftar_hadir_waktu_id;
		$data['toolbar_title']   	   = 'Daftar Hadir '.$detail->judul.' - '.tanggal2($waktu->tanggal);
		$data['hide_jam']              = ($hide_jam === 'hide-jam') ? true : false;

		$this->load->library('pdf');
		$html = $this->load->view('manajemen/daftar_hadir/pdf_daftar_hadir', $data, true);
		$this->pdf->createPDF($html, $data['toolbar_title'], false, 'A4', 'portrait');
		Template::render();
	}

	public function seminar_kit_cetak()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id   = base64_decode($this->uri->segment(4));
		$detail 		   = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		$result_peserta    = $this->daftar_hadir_pegawai_model->get_group_by_name($daftar_hadir_id, 'ALL', 'SEMINAR KIT');

		$data['detail'] 	     	   = $detail;
		$data['result_peserta']  	   = $result_peserta;
		$data['daftar_hadir_id'] 	   = $daftar_hadir_id;
		$data['toolbar_title']   	   = 'Tanda Terima Seminar Kit '.$detail->judul;

		$this->load->library('pdf');
		$html = $this->load->view('manajemen/daftar_hadir/pdf_seminar_kit', $data, true);
		$this->pdf->createPDF($html, $data['toolbar_title'], false, 'A4', 'portrait');
		Template::render();
	}

	public function daftar_hadir_save()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id     = $this->input->post('daftar_hadir_id');
		$internal_id         = $this->input->post('internal_id');
		$kategori_kegiatan   = $this->input->post('kategori_kegiatan');
		$kategori			 = $this->input->post('kategori');
		$waktu 			 	 = $this->input->post('waktuCheck');
		$pegawai_id 		 = $this->input->post('pegawai_id');
		$pegawai_nama 		 = $this->input->post('pegawai_nama');
		$jabatan 			 = $this->input->post('jabatan');	
		$jabatan_text		 = $this->input->post('jabatan_text');
		$pegawai2_id 		 = $this->input->post('pegawai2_id');
		$pegawai2_nama 		 = $this->input->post('pegawai2_nama');
		$jabatan2_text 		 = $this->input->post('jabatan2_text');
		$pelaksana_id        = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$judul     			 = $this->input->post('judul');
		$kabkota_id 		 = $this->input->post('kabkota_id');
		$lokasi_detail 		 = $this->input->post('lokasi_detail');
		$start_date 		 = $this->input->post('start_date');
		$end_date 			 = $this->input->post('end_date');
		$start_time 		 = $this->input->post('start_time');
		$end_time 			 = $this->input->post('end_time');
		$link_zoom 			 = $this->input->post('link_zoom');
		$uploaddir 	 		 = './uploads/lampiran/';
		$fileStatus  		 = false;
		$fileStatus2 		 = false;
		$fileStatus3 		 = false;

		if ($internal_id == '') { $internal_id = 0; }
		if ($start_date == '') { $start_date = null; } 
		if ($end_date == '') { $end_date = null; } 

		if ($pelaksana_id == 1) {
			$kop = 'INSPEKTORAT-JENDERAL-2026.png';
		} else if ($pelaksana_id == 3) {
			$kop = 'INSPEKTORAT-JENDERAL-2026.png';
		} else if ($pelaksana_id == 4) {
			$kop = 'INSPEKTORAT-JENDERAL-2026.png';
		} else if ($pelaksana_id == 5) {
			$kop = 'INSPEKTORAT-JENDERAL-2026.png';
		} else if ($pelaksana_id == 6) {
			$kop = 'INSPEKTORAT-JENDERAL-2026.png';
		} else {
			$kop = 'INSPEKTORAT-JENDERAL-2026.png';
		}

		$data = array(
			"internal_id"	      => $internal_id,
			"kategori_kegiatan"	  => $kategori_kegiatan,
			"kategori"			  => $kategori,
			"is_jam"			  => $waktu,
			"pelaksana_id"	   	  => $pelaksana_id,
			"pelaksana_bidang_id" => $pelaksana_bidang_id,
			"judul"       		  => $judul,
			"kabkota_id"          => $kabkota_id,
			"lokasi_detail" 	  => $lokasi_detail,
			"tanggal_awal" 	 	  => $start_date,
			"tanggal_akhir" 	  => $end_date,
			"kop"				  => $kop,
		);
		if ($link_zoom != '') { $data['link_zoom'] = $link_zoom; }

		if ($daftar_hadir_id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $daftar_hadir_id);
			$hasil = $this->db->update("z_daftar_hadir", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->daftar_hadir_model->insert($data);
			$daftar_hadir_id = $hasil;
		}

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
							"daftar_hadir_id"  => $daftar_hadir_id,
							"kategori"         => 'VIRTUAL BACKGROUND',
							"file_pendukung"   => $upload['file_name'],
							"file_ukuran"      => $size_file,
							"file_tipe"        => strtolower($ext_file),
							"keterangan"       => null,
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
						$this->daftar_hadir_lampiran_model->insert($data_lampiran);
					}
				}
			}
		}

		$config2 = array(
			'upload_path'   => $uploaddir,
			'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
			'remove_spaces' => FALSE,
			'overwrite'     => TRUE, 
		);
		$this->load->library('upload', $config2);
		$files2 = array();
		foreach ($_FILES['files2']['error'] as $key => $error) {
			if ($error == UPLOAD_ERR_OK) {
				$_FILES['files2[]']['name']        = $_FILES['files2']['name'][$key];
				$_FILES['files2[]']['type']        = $_FILES['files2']['type'][$key];
				$_FILES['files2[]']['tmp_name']    = $_FILES['files2']['tmp_name'][$key];
				$_FILES['files2[]']['error']       = $_FILES['files2']['error'][$key];
				$_FILES['files2[]']['size']        = $_FILES['files2']['size'][$key];
				$nama_file2  = time() . '_' . $_FILES['files2']["name"][$key];
				$size_file2  = $_FILES['files2']['size'][$key];
				$ext_file2   = pathinfo($nama_file2, PATHINFO_EXTENSION);
				$files2[]    = $nama_file2;
				$config2['file_name'] = $nama_file2;
				$this->upload->initialize($config2);
				
				if ($this->upload->do_upload('files2[]')) {
					$upload2 = $this->upload->data();
					// Validasi MIME type dan isi file
					$file_path2 = $upload2['full_path'];
					$result_file2 = check_file_content($file_path2);
					if ($result_file2['status']) {
						$fileStatus2 = true;
					} else {
						$fileStatus2 = false;
						$error = array('error' => $result_file2['error']);
						unlink($file_path2); // Hapus file yang tidak valid
					}

					if ($fileStatus2) {
						$data_lampiran2 = array(
							"daftar_hadir_id"  => $daftar_hadir_id,
							"kategori"         => 'MATERI',
							"file_pendukung"   => $upload2['file_name'],
							"file_ukuran"      => $size_file2,
							"file_tipe"        => strtolower($ext_file2),
							"keterangan"       => null,
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
						$this->daftar_hadir_lampiran_model->insert($data_lampiran2);
					}
				}
			}
		}

		$config3 = array(
			'upload_path'   => $uploaddir,
			'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
			'remove_spaces' => FALSE,
			'overwrite'     => TRUE, 
		);
		$this->load->library('upload', $config3);
		$files3 = array();
		if (!empty($_FILES['files3']['error'])) {
			foreach ($_FILES['files3']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files3[]']['name']        = $_FILES['files3']['name'][$key];
					$_FILES['files3[]']['type']        = $_FILES['files3']['type'][$key];
					$_FILES['files3[]']['tmp_name']    = $_FILES['files3']['tmp_name'][$key];
					$_FILES['files3[]']['error']       = $_FILES['files3']['error'][$key];
					$_FILES['files3[]']['size']        = $_FILES['files3']['size'][$key];
					$nama_file3  = time() . '_' . $_FILES['files3']["name"][$key];
					$size_file3  = $_FILES['files3']['size'][$key];
					$ext_file3   = pathinfo($nama_file3, PATHINFO_EXTENSION);
					$files3[]    = $nama_file3;
					$config3['file_name'] = $nama_file3;
					$this->upload->initialize($config3);
					
					if ($this->upload->do_upload('files3[]')) {
						$upload3 = $this->upload->data();
						// Validasi MIME type dan isi file
						$file_path3 = $upload3['full_path'];
						$result_file3 = check_file_content($file_path3);
						if ($result_file3['status']) {
							$fileStatus3 = true;
						} else {
							$fileStatus3 = false;
							$error = array('error' => $result_file3['error']);
							unlink($file_path3); // Hapus file yang tidak valid
						}

						if ($fileStatus3) {
							$data_lampiran3 = array(
								"daftar_hadir_id"  => $daftar_hadir_id,
								"kategori"         => 'DEKLARASI',
								"file_pendukung"   => $upload3['file_name'],
								"file_ukuran"      => $size_file3,
								"file_tipe"        => strtolower($ext_file3),
								"keterangan"       => null,
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
							$this->daftar_hadir_lampiran_model->insert($data_lampiran3);
						}
					}
				}
			}
		}

		$ttd_nama     = null; $ttd_jabatan  = null;
		$ttd2_nama    = null; $ttd2_jabatan = null;

		if ($kategori === 'Pengawasan' || $kategori === '2' || $kategori === 2) {
			if (!empty($pegawai_id)) {
				$row1 = $this->db->select('nama, jabatan')
								->from('z_manajemen_auditor')
								->where('id', $pegawai_id)
								->get()->row();
				if ($row1) {
					if (empty($pegawai_nama)) $ttd_nama = $row1->nama;
					if (empty($jabatan))     $ttd_jabatan = $row1->jabatan;
				}
			}
			if (!empty($pegawai_nama))  $ttd_nama    = $pegawai_nama;
			if (!empty($jabatan))       $ttd_jabatan = $jabatan;
			if (!empty($pegawai2_nama)) $ttd2_nama   = $pegawai2_nama;
			if (!empty($jabatan2_text)) $ttd2_jabatan = $jabatan2_text;
		} else {
			$ttd_nama     = $pegawai_nama ?: null;
			$ttd_jabatan  = $jabatan ?: null;  
			$ttd2_nama    = $pegawai2_nama ?: null;
			$ttd2_jabatan = $jabatan2_text ?: null;
		}

		if ($hasil) {
			$interval = new DateInterval('P1D');
			$realEnd  = new DateTime($end_date);
			$realEnd->add($interval);
			$period   = new DatePeriod(new DateTime($start_date), $interval, $realEnd);
			if ($period) {
				$cek_waktu = $this->daftar_hadir_waktu_model->cek_tanggal($daftar_hadir_id, 'ALL');
				if ($cek_waktu) {
					$data_waktu_update['deleted'] = 1;
					$this->db->where("daftar_hadir_id", $daftar_hadir_id);
					$this->db->update("z_daftar_hadir_waktu", $data_waktu_update);
				}

				foreach ($period as $date) {
					$tanggal = $date->format('Y-m-d');
					$data_waktu = array(
						"daftar_hadir_id" => $daftar_hadir_id,
						"tanggal"	      => $tanggal,
					);
					$cek_tanggal = $this->daftar_hadir_waktu_model->cek_tanggal($daftar_hadir_id, $tanggal);
					if ($cek_tanggal) {
						$data_waktu['jam_awal']          = $start_time;
						$data_waktu['jam_akhir']         = $end_time;
						$data_waktu['deleted']           = 0;
						$data_waktu['ttd_nama']      = $ttd_nama;
						$data_waktu['ttd_jabatan']   = $ttd_jabatan;
						$data_waktu['ttd2_nama']     = $ttd2_nama;
						$data_waktu['ttd2_jabatan']  = $ttd2_jabatan;
						// Jika kolom penyimpan ID pegawai tersedia di DB, simpan juga
						if ($this->db->field_exists('ttd_pegawai_id', 'z_daftar_hadir_waktu')) {
							$data_waktu['ttd_pegawai_id'] = !empty($pegawai_id) ? $pegawai_id : null;
						}
						if ($this->db->field_exists('ttd2_pegawai_id', 'z_daftar_hadir_waktu')) {
							$data_waktu['ttd2_pegawai_id'] = !empty($pegawai2_id) ? $pegawai2_id : null;
						}
						$data_waktu['modified_by']       = $this->auth->user_id();
						$data_waktu['modified_username'] = $this->auth->user_name();
						$data_waktu['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("daftar_hadir_id", $daftar_hadir_id);
						$this->db->where("tanggal", $tanggal);
						$this->db->update("z_daftar_hadir_waktu", $data_waktu);
					} else {
						$data_waktu['jam_awal']         = $start_time;
						$data_waktu['jam_akhir']        = $end_time;
						$data_waktu['ttd_nama']     = $ttd_nama;
						$data_waktu['ttd_jabatan']   = $ttd_jabatan;
						$data_waktu['ttd2_nama']    = $ttd2_nama;
						$data_waktu['ttd2_jabatan'] = $ttd2_jabatan;
						// Jika kolom penyimpan ID pegawai tersedia di DB, simpan juga
						if ($this->db->field_exists('ttd_pegawai_id', 'z_daftar_hadir_waktu')) {
							$data_waktu['ttd_pegawai_id'] = !empty($pegawai_id) ? $pegawai_id : null;
						}
						if ($this->db->field_exists('ttd2_pegawai_id', 'z_daftar_hadir_waktu')) {
							$data_waktu['ttd2_pegawai_id'] = !empty($pegawai2_id) ? $pegawai2_id : null;
						}
						$data_waktu['created_by']       = $this->auth->user_id();
						$data_waktu['created_username'] = $this->auth->user_name();
						$data_waktu['created_on']       = date('Y-m-d H:i:s', time());
						$this->daftar_hadir_waktu_model->insert($data_waktu);
					}
				}
			}

			$cek_waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
			$result['daftar_hadir_waktu_id'] = $cek_waktu[0]->id;
			$result['daftar_hadir_id'] 		 = $daftar_hadir_id;
			$result['status'] 		   		 = 'success';
			$result['msg']    		   		 = 'Daftar hadir berhasil disimpan';
		} else {
			$cek_waktu = $this->daftar_hadir_waktu_model->get_list($daftar_hadir_id);
			$result['daftar_hadir_waktu_id'] = $cek_waktu[0]->id;
			$result['daftar_hadir_id'] 		 = $daftar_hadir_id;
			$result['status'] 				 = 'error';
			$result['msg']    				 = 'Daftar hadir gagal disimpan';
		}

		die(json_encode($result));
	}

	public function daftar_hadir_delete()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$data = array(
			'deleted' 			=> 1, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $daftar_hadir_id);
		$hasil = $this->db->update("z_daftar_hadir", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Daftar hadir berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Daftar hadir gagal dihapus';
		}

		die(json_encode($result));
	}

	public function daftar_hadir_lampiran_save()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$kategori        = $this->input->post('kategori');
		$keterangan      = $this->input->post('keterangan');
		$uploaddir 	 	 = './uploads/lampiran/';
		$fileStatus  	 = false;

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
				$ext_file 	= pathinfo($nama_file, PATHINFO_EXTENSION);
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
						$data = array(
							'daftar_hadir_id' => $daftar_hadir_id,
							'kategori' 	      => $kategori,
							'keterangan'      => $keterangan,
						);
						$data['file_pendukung']   = $upload['file_name'];
						$data['file_ukuran']      = $size_file;
						$data['file_tipe']        = strtolower($ext_file);
						$data['created_by']       = $this->auth->user_id();
						$data['created_username'] = $this->auth->user_name();
						$data['created_on']   = date('Y-m-d H:i:s', time());
						$this->daftar_hadir_lampiran_model->insert($data);
					}
				}
			}
        }

		if ($fileStatus) {
			$result['status'] = 'success';
			$result['msg']    = ucwords(strtolower($kategori)).' Berhasil Diunggah';
		} else {
			$result['status'] = 'error';
			$result['msg']    = ucwords(strtolower($kategori)).' Gagal Diunggah';
		}

		die(json_encode($result));
	}

	public function daftar_hadir_link_save()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		$link_zoom       = $this->input->post('link_zoom');

		$data = array(
			'link_zoom' 		=> $link_zoom, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $daftar_hadir_id);
		$hasil = $this->db->update("z_daftar_hadir", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Link zoom berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Link zoom gagal disimpan';
		}

		die(json_encode($result));
	}

	public function daftar_hadir_waktu_save()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id 	   = $this->input->post('daftar_hadir_id');
		$daftar_hadir_waktu_id = $this->input->post('daftar_hadir_waktu_id');
		$start_time 		   = $this->input->post('start_time');
		$end_time   		   = $this->input->post('end_time');

		$data = array(
			'jam_awal' 		    => $start_time, 
			'jam_akhir' 		=> $end_time, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $daftar_hadir_waktu_id);
		$hasil = $this->db->update("z_daftar_hadir_waktu", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Waktu pelaksanaan berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Waktu pelaksanaan gagal disimpan';
		}

		die(json_encode($result));
	}

	public function daftar_hadir_lampiran_delete()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$daftar_hadir_id 		  = $this->input->post('daftar_hadir_id');
		$kategori 	 			  = $this->input->post('kategori');
		$daftar_hadir_lampiran_id = $this->input->post('daftar_hadir_lampiran_id');
		$data = array(
			'deleted' 			=> 1, 
			'modified_by' 		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		$this->db->where("id", $daftar_hadir_lampiran_id);
		$hasil = $this->db->update("z_daftar_hadir_lampiran", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Lampiran berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Lampiran gagal dihapus';
		}

		die(json_encode($result));
	}

	public function surat_tugas_konfirmasi_detail_list()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id 			   = base64_decode($this->uri->segment(4));
		$konfirmasi_status = base64_decode($this->uri->segment(5));

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, c.whatsapp, c.whatsapp_send, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id AND d.deleted = 0","LEFT");
		$this->db->where("a.internal_id", $id);
		if ($konfirmasi_status != 'ALL') {
			$this->db->where("a.konfirmasi_status", $konfirmasi_status);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->distinct();
		$this->db->select("COUNT(*) as jumlah_peserta", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$all = $this->db->get()->row();
		Template::set('all', $all);

		$this->db->distinct();
		$this->db->select("COUNT(*) as jumlah_peserta", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$this->db->where("konfirmasi_status", 0);
		$pending = $this->db->get()->row();
		Template::set('pending', $pending);

		$this->db->distinct();
		$this->db->select("COUNT(*) as jumlah_peserta", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$this->db->where("konfirmasi_status", 1);
		$hadir = $this->db->get()->row();
		Template::set('hadir', $hadir);

		$this->db->distinct();
		$this->db->select("COUNT(*) as jumlah_peserta", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$this->db->where("konfirmasi_status", 2);
		$tidak_hadir = $this->db->get()->row();
		Template::set('tidak_hadir', $tidak_hadir);

		Template::set('internal_id', $id);
		Template::set('toolbar_title','Daftar Konfirmasi Kehadiran');
		Template::set_view('manajemen/surat_tugas/list_konfirmasi_kehadiran_detail');
		Template::render();
	}

	public function surat_tugas_calendar()
	{
		$id   = base64_decode($this->uri->segment(4));
		$exId = explode(':', $id);
		$internal_id1 = $exId[0];
		$internal_id2 = $exId[1];
		$internal_id3 = $exId[2];
		$internal_id4 = $exId[3];
		$internal_id5 = $exId[4];
		$internal_id6 = $exId[5];


		if ($internal_id6 != '')
		{
			$where = "IN('".$internal_id1."','".$internal_id2."','".$internal_id3."','".$internal_id4."','".$internal_id5."','".$internal_id6."')";
		}
		else if ($internal_id5 != '')
		{
			$where = "IN('".$internal_id1."','".$internal_id2."','".$internal_id3."','".$internal_id4."','".$internal_id5."')";
		}
		else if ($internal_id4 != '')
		{
			$where = "IN('".$internal_id1."','".$internal_id2."','".$internal_id3."','".$internal_id4."')";
		}
		else if ($internal_id3 != '')
		{
			$where = "IN('".$internal_id1."','".$internal_id2."','".$internal_id3."')";
		}
		else if ($internal_id2 != '')
		{
			$where = "IN('".$internal_id1."','".$internal_id2."')";
		}
		else
		{
			$where = "= '".$internal_id1."'";
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("id $where");
		$this->db->order_by("start_date","DESC");
		$records = $this->db->get()->result();
		Template::set('records', $records);

		Template::set('toolbar_title','Detail Surat Tugas');
		Template::render();
	}

	public function manage_surat_tugas()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Surat Tugas');
		Template::render();
	}

	public function view_surat_tugas()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("COUNT(*) as jumlah_auditor", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $internal_id);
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
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.internal_schedule_room_id", 0);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("b.posisi_sort");
		$this->db->group_by("b.id");
		$auditor_posisi = $this->db->get()->result();
		Template::set('auditor_posisi', $auditor_posisi);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0 AND b.sppd_anggaran = 1");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2 AND c.spd = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$cek_spd = $this->db->get()->row();
		Template::set('cek_spd', $cek_spd);

		$this->db->distinct();
		$this->db->select("a.auditor_id, b.gelar_depan as auditor_gelar_depan, b.gelar_belakang as auditor_gelar_belakang, b.nama as auditor_name, c.posisi_name, a.start_date as assign_auditor_start_date, a.end_date as assign_auditor_end_date, b.golongan_biaya as auditor_golongan_biaya, a.id as assign_auditor_id, a.jumlah_hari as assign_auditor_day");
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("a.internal_id",$internal_id);
		$this->db->order_by("c.posisi_sort");
		$this->db->order_by("b.nama");
		$result_ro =  $this->db->get()->result();
		Template::set('result_ro', $result_ro);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_schedule_room a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_schedule_room_id");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$room = $this->db->get()->result();
		Template::set('room', $room);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$room_schedule = $this->db->get()->result();
		Template::set('room_schedule', $room_schedule);

		$this->db->select("a.*, b.nama as unit_kerja, c.nama as tipe_pengawasan, d.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id","LEFT");
		$this->db->where("a.kode", $header->kode);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.revisi", 0);
		$usulan_perencanaan = $this->db->get()->row();
		Template::set('usulan_perencanaan', $usulan_perencanaan);

		$list_auditor_ttd[''] = '== Pilih Satu ==';
		$query_auditor_ttd = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND ttd_st = '1' ORDER BY nama")->result();
		foreach ($query_auditor_ttd as $row) { $list_auditor_ttd[$row->id.'|'.$row->jabatan] = $row->gelar_depan.' '.$row->nama.' '.$row->gelar_belakang.' ('.$row->jabatan.')'; }
		Template::set('list_auditor_ttd', $list_auditor_ttd);

		Template::set('internal_id', $internal_id);
		Template::render();
	}

	public function pelaksanaan_surat_tugas()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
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
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("b.posisi_sort");
		$this->db->group_by("b.id");
		$auditor_posisi = $this->db->get()->result();
		Template::set('auditor_posisi', $auditor_posisi);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0 AND b.sppd_anggaran = 1");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2 AND c.spd = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $id);
		$cek_spd = $this->db->get()->row();
		Template::set('cek_spd', $cek_spd);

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

		$this->db->select("a.*, b.nama as unit_kerja, c.nama as tipe_pengawasan, d.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id","LEFT");
		$this->db->where("a.kode", $header->kode);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.revisi", 0);
		$usulan_perencanaan = $this->db->get()->row();
		Template::set('usulan_perencanaan', $usulan_perencanaan);

		$list_auditor_ttd[''] = '== Pilih Satu ==';
		$query_auditor_ttd = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND ttd_st = '1' ORDER BY nama")->result();
		foreach ($query_auditor_ttd as $row) { $list_auditor_ttd[$row->id] = $row->nama; }
		Template::set('list_auditor_ttd', $list_auditor_ttd);

		if ($this->input->post('simpan') || $this->input->post('simpan_ajukan') || $this->input->post('tolak') || $this->input->post('setujui') || $this->input->post('unlock') || $this->input->post('simpan_ajukan_spd'))
		{
			$id           			= $this->input->post('id');
			$sender_id        		= $this->input->post('sender_id');
			$internal_id        	= $this->input->post('internal_id');
			$nomor 					= $this->input->post('nomor');
			$tanggal 				= $this->input->post('tanggal_spt');
			$tanggal_ro 			= $this->input->post('tanggal_ro');
			$tembusan 				= $this->input->post('tembusan');
			$auditor_id_ttd 		= $this->input->post('auditor_id_ttd');
			$auditor_jabatan_ttd 	= $this->input->post('auditor_jabatan_ttd');
			$komentar 				= $this->input->post('komentar');

			if ($this->input->post('tolak'))
			{
				$data['status']       = 3;
				$data['approve_by']   = $this->auth->user_id();
				$data['approve_date'] = date('Y-m-d');
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);
			}
			else if ($this->input->post('setujui'))
			{
				$data['status']       = 2;
				$data['lock']         = 1;
				$data['approve_by']   = $this->auth->user_id();
				$data['approve_date'] = date('Y-m-d');
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);
			}
			else if ($this->input->post('unlock'))
			{
				$data['status']       = 4;
				$data['lock']         = 0;
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);

				// $url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id);
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($sender_id), base64_encode('Unlock Surat Tugas Pelaksanaan Pengawasan'), base64_encode('Surat Tugas dengan nomor '.$nomor.' telah dibuka kembali (unlocked)'), base64_encode($url));
			}
			else if ($this->input->post('simpan_ajukan_spd'))
			{
				$data['spd']               = 1;
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);
			}
			else
			{
				$data = array(
					"internal_id"	   		 => $internal_id,
					"nomor"	   				 => $nomor,
					"tanggal"	   			 => $tanggal,
					"tanggal_ro"             => $tanggal_ro,
					"tembusan"       		 => $tembusan,
					"auditor_id_ttd"         => $auditor_id_ttd,
					"auditor_jabatan_ttd" 	 => $auditor_jabatan_ttd,
				);

				if ($this->input->post('simpan_ajukan'))
				{
					$data['status']       = 1;
					$data['propose_by']   = $this->auth->user_id();
					$data['propose_date'] = date('Y-m-d');
				}

				if ($id != '')
				{
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $id);
					$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);
				}
				else
				{
					$data['created_by']       = $this->auth->user_id();
					$data['created_username'] = $this->auth->user_name();
					$data['created_on']       = date('Y-m-d H:i:s', time());
					$hasil = $this->audit_internal_surat_tugas_model->insert($data);
				}
			}

			if($hasil)
			{
				if ($komentar != '')
				{
					$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id);
					if ($this->input->post('simpan_ajukan'))
					{
						$this->db->select("*");
						$this->db->from("z_manajemen_auditor");
						$this->db->where("users_id !=",0);
						$this->db->where("id",$exAuditor_ttd[0]);
						$cek_user = $this->db->get()->row();
						if ($cek_user)
						{
							$receiver = $cek_user->users_id;
						}
						else
						{
							$receiver = 0;
						}
						Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($receiver), base64_encode('Pengajuan Surat Tugas Pelaksanaan Pengawasan'), base64_encode($komentar), base64_encode($url));
					}
					else if ($this->input->post('setujui'))
					{
						Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($sender_id), base64_encode('Persetujuan Surat Tugas Pelaksanaan Pengawasan'), base64_encode($komentar), base64_encode($url));
					}
					else if ($this->input->post('tolak'))
					{
						Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($sender_id), base64_encode('Penolakan Surat Tugas Pelaksanaan Pengawasan'), base64_encode($komentar), base64_encode($url));
					}
					else
					{
						Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($sender_id), base64_encode('Komentar Surat Tugas Pelaksanaan Pengawasan'), base64_encode($komentar), base64_encode($url));
					}
				}

				Template::set_message('Berhasil Menyimpan Surat Tugas Pelaksanaan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Surat Tugas Pelaksanaan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
		}

		Template::set('internal_id', $id);
		Template::set('toolbar_title','Rincian Surat Tugas');
		Template::render();
	}

	public function pelaksanaan_surat_tugas_export()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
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
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("b.posisi_sort");
		$this->db->group_by("b.id");
		$auditor_posisi = $this->db->get()->result();
		Template::set('auditor_posisi', $auditor_posisi);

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

		$fileName = 'draft_surat_tugas.doc';
		header('Content-Type: application/vnd.ms-word');
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0');
		Template::set('internal_id', $id);
		Template::set('toolbar_title','Rincian Surat Tugas');
		Template::render('print_layout');
		// Template::render();
	}

	public function pelaksanaan_surat_tugas_cetak()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id 	  = base64_decode($this->uri->segment(4));
		$kategori = base64_decode($this->uri->segment(5));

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
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("b.posisi_sort");
		$this->db->group_by("b.id");
		$auditor_posisi = $this->db->get()->result();
		Template::set('auditor_posisi', $auditor_posisi);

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
		Template::set('internal_id', $id);
		Template::set('toolbar_title','Cetak Surat Tugas');

		if ($kategori == 'SRIKANDI') {
			Template::set_view('manajemen/pelaksanaan_surat_tugas_cetak_srikandi');
		} else {
			Template::set_view('manajemen/pelaksanaan_surat_tugas_cetak');
		}
		Template::render('print_layout');
	}

	public function pelaksanaan_surat_tugas_pdf()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $id);
		$header = $this->db->get()->row();
		$data['header'] = $header;

		$this->db->select("COUNT(*) as jumlah_auditor", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$auditor = $this->db->get()->row();
		$data['auditor'] = $auditor;

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$this->db->where("deleted", 0);
		$user_auditor = $this->db->get()->row();
		$data['user_auditor'] = $user_auditor;

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.internal_schedule_room_id", 0);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		$data['auditor_result'] = $auditor_result;

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("b.posisi_sort");
		$this->db->group_by("b.id");
		$auditor_posisi = $this->db->get()->result();
		$data['auditor_posisi'] = $auditor_posisi;

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$surat_tugas = $this->db->get()->row();
		$data['surat_tugas'] = $surat_tugas;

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
		$data['result_ro'] = $result_ro;

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_schedule_room a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_schedule_room_id");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$room = $this->db->get()->result();
		$data['room'] = $room;

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $id);
		$this->db->where("deleted", 0);
		$room_schedule = $this->db->get()->result();
		$data['room_schedule'] = $room_schedule;
		$data['internal_id'] = $id;
		$data['toolbar_title'] = 'Draft Surat Tugas PDF';
		$this->load->library('pdf');
		$html = $this->load->view('manajemen/pelaksanaan_surat_tugas_pdf', $data, true);
		$this->pdf->createPDF($html, 'Draft Surat Tugas PDF', false, 'A4', 'portrait');
	}

	public function pelaksanaan_konfirmasi_pdf()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $id);
		$header = $this->db->get()->row();
		$data['header'] = $header;

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.internal_schedule_room_id", 0);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		$data['auditor_result'] = $auditor_result;

		$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama");
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->where("a.internal_id",$id);
		$this->db->where("a.deleted",0);
		$lokasi = $this->db->get()->result();
		$data['lokasi']   = $lokasi;

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		$data['detail']   = $detail;

		if ($detail->start_date == $detail->end_date)
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($detail->end_date)), true);
		}
		$data['tanggal_pelaksanaan'] = $tanggal_pelaksanaan;

		$data['internal_id'] = $id;
		$data['toolbar_title'] = 'Konfirmasi Kehadiran';
		$this->load->library('pdf');
		$html = $this->load->view('manajemen/pelaksanaan_konfirmasi_pdf', $data, true);
		$this->pdf->createPDF($html, 'Konfirmasi Kehadiran', false, 'A4', 'portrait');
	}

	public function pelaksanaan_surat_tugas_upload()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$id 		 = base64_decode($this->uri->segment(5));

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.id", $id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		if ($this->input->post('submit'))
		{
			$id    		 = $this->input->post('id');
			$internal_id = $this->input->post('internal_id');
			$nomor 		 = $this->input->post('nomor');
			$keterangan  = $this->input->post('keterangan');

			$data = array(
				"nomor"		  => $nomor,
				"internal_id" => $internal_id,
				"keterangan"  => $keterangan,
			);

			$file					 = false;
			$config['upload_path']   = './uploads/lampiran/';
			$config['allowed_types'] = 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf';
			$config['max_size']      = 0;
			$new_name 				 = time().'_'.$_FILES["lampiran"]['name'];
			$config['file_name'] 	 = $new_name;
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
			}
			else
			{
				$nama_file = "0";
			}

			if ($nama_file != "0")
			{
				$data['file_pendukung'] = $nama_file;
			}

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_internal_surat_tugas_model->insert($data);
			}

			if($hasil)
			{
				Template::set_message('Berhasil Menyimpan Surat Tugas Pelaksanaan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Surat Tugas Pelaksanaan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
		}

		Template::set('id', $id);
		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Upload Surat Tugas');
		Template::render();
	}

	public function save_komentar_surat_tugas()
	{
		$internal_id  = $this->input->post('internal_id');
		$sender_id 	  = $this->input->post('sender_id');
		$komentar 	  = $this->input->post('komentar');

		if ($komentar != '')
		{
			$this->db->select("users_id", false);
			$this->db->from("z_manajemen_auditor");
			$this->db->where("users_id", $sender_id);
			$cek_user = $this->db->get()->row();
			if ($cek_user)
			{
				$pengirim = $cek_user->users_id;
			}
			else
			{
				$pengirim = 0;
			}

			$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id);

			$hasil = Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($pengirim), base64_encode('Surat Tugas Pelaksanaan Pengawasan'), base64_encode($komentar), base64_encode($url));
			if ($hasil)
			{
				$result['status'] = 'success';
				$result['msg']    = 'Komentar berhasil disimpan';
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'Komentar gagal disimpan';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Komentar tidak boleh kosong';
		}
		die(json_encode($result));
	}

	public function non_pelaksanaan_surat_tugas()
	{
		$this->auth->restrict('Audit.Manajemen.Non_pelaksanaan');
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

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.posisi_sort");
		$this->db->order_by("c.nama");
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

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", "SURAT TUGAS NON PENGAWASAN");
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("tentang", "SURAT TUGAS NON PENGAWASAN");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		$list_auditor_ttd[''] = '== Pilih Satu ==';
		$query_auditor_ttd = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND ttd_st = '1' ORDER BY nama")->result();
		foreach ($query_auditor_ttd as $row) { $list_auditor_ttd[$row->id.'|'.$row->jabatan] = $row->gelar_depan.' '.$row->nama.' '.$row->gelar_belakang.' ('.$row->jabatan.')'; }
		Template::set('list_auditor_ttd', $list_auditor_ttd);

		if ($this->input->post('simpan') || $this->input->post('simpan_ajukan') || $this->input->post('tolak') || $this->input->post('setujui') || $this->input->post('unlock'))
		{
			$id           			= $this->input->post('id');
			$internal_id        	= $this->input->post('internal_id');
			$nomor 					= $this->input->post('nomor');
			$tanggal 				= $this->input->post('tanggal_spt');
			$tanggal_ro 			= $this->input->post('tanggal_ro');
			$tembusan 				= $this->input->post('tembusan');
			$auditor_id_ttd 		= $this->input->post('auditor_id_ttd');
			$auditor_jabatan_ttd 	= $this->input->post('auditor_jabatan_ttd');
			$auditor_id_ttd_ro 		= $this->input->post('auditor_id_ttd_ro');
			$auditor_jabatan_ttd_ro = $this->input->post('auditor_jabatan_ttd_ro');
			$komentar 				= $this->input->post('komentar');

			$exAuditor_ttd 			= explode('|', $auditor_id_ttd);
			$exAuditor_ro_ttd 		= explode('|', $auditor_id_ttd_ro);

			if ($this->input->post('tolak'))
			{
				$data['status']       = 3;
				$data['approve_by']   = $this->auth->user_id();
				$data['approve_date'] = date('Y-m-d');
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);
			}
			else if ($this->input->post('setujui'))
			{
				$data['status']       = 2;
				$data['lock']         = 1;
				$data['approve_by']   = $this->auth->user_id();
				$data['approve_date'] = date('Y-m-d');
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);
			}
			else if ($this->input->post('unlock'))
			{
				$data['status']       = 4;
				$data['lock']         = 0;
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);

				$url = site_url().$this->module_path.$this->controller_path.'/non_pelaksanaan_surat_tugas/'.base64_encode($internal_id);
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS NON PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Unlock Surat Tugas Pelaksanaan Non Pengawasan'), base64_encode('Surat Tugas dengan nomor '.$nomor.' telah dibuka kembali (unlocked)'), base64_encode($url));
			}
			else
			{
				$data = array(
					"internal_id"	   		 => $internal_id,
					"nomor"	   				 => $nomor,
					"tanggal"	   			 => $tanggal,
					"tanggal_ro"             => $tanggal_ro,
					"tembusan"       		 => $tembusan,
					"auditor_id_ttd"         => $exAuditor_ttd[0],
					"auditor_jabatan_ttd" 	 => $exAuditor_ttd[1],
					"auditor_id_ttd_ro"      => $exAuditor_ro_ttd[0],
					"auditor_jabatan_ttd_ro" => $exAuditor_ro_ttd[1],
				);

				if ($this->input->post('simpan_ajukan'))
				{
					$data['status']       = 1;
					$data['propose_by']   = $this->auth->user_id();
					$data['propose_date'] = date('Y-m-d');
				}

				if ($id != '')
				{
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $id);
					$hasil = $this->db->update("z_audit_internal_surat_tugas", $data);
				}
				else
				{
					$data['created_by']       = $this->auth->user_id();
					$data['created_username'] = $this->auth->user_name();
					$data['created_on']       = date('Y-m-d H:i:s', time());
					$hasil = $this->audit_internal_surat_tugas_model->insert($data);
				}
			}

			if($hasil)
			{
				if ($komentar != '')
				{
					$url = site_url().$this->module_path.$this->controller_path.'/non_pelaksanaan_surat_tugas/'.base64_encode($internal_id);
					if ($this->input->post('simpan_ajukan'))
					{
						Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS NON PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Pengajuan Surat Tugas Pelaksanaan Non Pengawasan'), base64_encode($komentar), base64_encode($url));
					}
					else if ($this->input->post('setujui'))
					{
						Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS NON PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Persetujuan Surat Tugas Pelaksanaan Non Pengawasan'), base64_encode($komentar), base64_encode($url));
					}
					else if ($this->input->post('tolak'))
					{
						Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS NON PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Penolakan Surat Tugas Pelaksanaan Non Pengawasan'), base64_encode($komentar), base64_encode($url));
					}
					else
					{
						Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS NON PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Komentar Surat Tugas Pelaksanaan Non Pengawasan'), base64_encode($komentar), base64_encode($url));
					}
				}

				Template::set_message('Berhasil Menyimpan Surat Tugas Pelaksanaan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/non_pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Surat Tugas Pelaksanaan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/non_pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
		}

		Template::set('internal_id', $id);
		Template::set('toolbar_title','Rincian Surat Tugas Non Pengawasan');
		Template::render();
	}

	public function perencanaan_add()
	{
		$this->auth->restrict('Audit.Manajemen.Perencanaan');
		$id = base64_decode($this->uri->segment(4));
		if ($id)
		{
			$this->db->select("a.*, b.tipe_id, d.provinsi_id as tujuan_provinsi_id", false);
			$this->db->from("z_audit_internal_plan a");
			$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_satker_tujuan d","a.tujuan_id = d.id","LEFT");
			$this->db->where("a.id", $id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$start_date = $detail->start_date;
			$end_date   = $detail->end_date;
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			$list_sub_tipe[''] = 'Pilih Jenis Penugasan';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$detail->tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);

			$list_auditee[''] = 'Pilih Satuan Kerja';
			$query_auditee = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND provinsi_id = '$detail->auditee_provinsi_id' ORDER BY nama")->result();
			foreach ($query_auditee as $row) { $list_auditee[$row->id] = $row->nama; }
			Template::set('list_auditee', $list_auditee);

			$list_tujuan[''] = 'Pilih Tujuan / Lokasi';
			$query_tujuan = $this->db->query("SELECT * FROM z_parameter_satker_tujuan WHERE deleted = 0 AND provinsi_id = '$detail->tujuan_provinsi_id'")->result();
			foreach ($query_tujuan as $row) { $list_tujuan[$row->id] = $row->kode_tujuan; }
			Template::set('list_tujuan', $list_tujuan);

			Template::set('toolbar_title','Ubah Perencanaan Pengawasan');
		}
		else
		{
			$start_date = date('Y-m-d');
			$end_date   = date('Y-m-d');
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			$list_sub_tipe[''] = 'Pilih Sub Jenis Penugasan';
			Template::set('list_sub_tipe', $list_sub_tipe);

			$list_auditee[''] = 'Pilih Satuan Kerja';
			Template::set('list_auditee', $list_auditee);

			$list_tujuan[''] = 'Pilih Tujuan / Lokasi';
			Template::set('list_tujuan', $list_tujuan);

			Template::set('toolbar_title','Tambah Perencanaan Pengawasan');
		}

		if ($this->input->post('submit_tim'))
		{
			$this->save_perencanaan(1);
		}

		if ($this->input->post('submit'))
		{
			$this->save_perencanaan(0);
		}

		$list_unit_kerja[''] = 'Pilih Unit Kerja';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_tipe[''] = 'Pilih Jenis Penugasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_auditee_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi_satker = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi_satker as $row) { $list_auditee_provinsi[$row->id] = $row->nama; }
		Template::set('list_auditee_provinsi', $list_auditee_provinsi);

		Template::render();
	}

	public function pelaksanaan_add_modal()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$tanggal = base64_decode($this->uri->segment(4));
		$start_date = $tanggal;
		$end_date   = $tanggal;
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);

		$list_sub_tipe[''] = 'Pilih Sub Jenis Penugasan';
		Template::set('list_sub_tipe', $list_sub_tipe);

		$list_auditee[''] = 'Pilih Satuan Kerja';
		Template::set('list_auditee', $list_auditee);

		$list_tujuan[''] = 'Pilih Tujuan / Lokasi';
		Template::set('list_tujuan', $list_tujuan);

		Template::set('toolbar_title','Tambah Pelaksanaan Pengawasan');

		if ($this->input->post('submit'))
		{
			$this->save_pelaksanaan();
		}

		$list_unit_kerja[''] = 'Pilih Unit Kerja';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_tipe[''] = 'Pilih Jenis Penugasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_auditee_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi_satker = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi_satker as $row) { $list_auditee_provinsi[$row->id] = $row->nama; }
		Template::set('list_auditee_provinsi', $list_auditee_provinsi);

		$list_peserta[''] = 'Pilih Peserta';
		$query_peserta = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_peserta as $row) { $list_peserta[$row->id] = $row->nama; }
		Template::set('list_peserta', $list_peserta);

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) { $list_posisi[$row->id] = $row->posisi_name; }
		Template::set('list_posisi', $list_posisi);

		Template::render();
	}

	public function pelaksanaan_add()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id = base64_decode($this->uri->segment(4));
		if ($id)
		{
			$this->db->select("a.*, b.tipe_id, d.provinsi_id as tujuan_provinsi_id", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_satker_tujuan d","a.tujuan_id = d.id","LEFT");
			$this->db->where("a.id", $id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.kategori", "INTERNAL");
			$this->db->where("a.internal_id", $id);
			$detail_auditor_internal = $this->db->get()->result();
			Template::set('detail_auditor_internal', $detail_auditor_internal);

			$this->db->select("a.*, b.posisi_name as posisi_peserta", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.kategori", "EKSTERNAL");
			$this->db->where("a.internal_id", $id);
			$detail_auditor_eksternal = $this->db->get()->result();
			Template::set('detail_auditor_eksternal', $detail_auditor_eksternal);

			$start_date = $detail->start_date;
			$end_date   = $detail->end_date;
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			$list_sub_tipe[''] = 'Pilih Jenis Penugasan';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$detail->tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);

			$list_auditee[''] = 'Pilih Satuan Kerja';
			$query_auditee = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND provinsi_id = '$detail->auditee_provinsi_id' ORDER BY nama")->result();
			foreach ($query_auditee as $row) { $list_auditee[$row->id] = $row->nama; }
			Template::set('list_auditee', $list_auditee);

			$list_tujuan[''] = 'Pilih Tujuan / Lokasi';
			$query_tujuan = $this->db->query("SELECT * FROM z_parameter_satker_tujuan WHERE deleted = 0 AND provinsi_id = '$detail->tujuan_provinsi_id'")->result();
			foreach ($query_tujuan as $row) { $list_tujuan[$row->id] = $row->kode_tujuan; }
			Template::set('list_tujuan', $list_tujuan);

			Template::set('toolbar_title','Ubah Pelaksanaan Pengawasan');
		}
		else
		{
			$start_date = date('Y-m-d');
			$end_date   = date('Y-m-d');
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			$list_sub_tipe[''] = 'Pilih Sub Jenis Penugasan';
			Template::set('list_sub_tipe', $list_sub_tipe);

			$list_auditee[''] = 'Pilih Satuan Kerja';
			Template::set('list_auditee', $list_auditee);

			$list_tujuan[''] = 'Pilih Tujuan / Lokasi';
			Template::set('list_tujuan', $list_tujuan);

			Template::set('toolbar_title','Tambah Pelaksanaan Pengawasan');
		}

		if ($this->input->post('submit'))
		{
			$this->save_pelaksanaan();
		}

		$list_unit_kerja[''] = 'Pilih Satuan Kerja';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_tipe[''] = 'Pilih Jenis Penugasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_auditee_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi_satker = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi_satker as $row) { $list_auditee_provinsi[$row->id] = $row->nama; }
		Template::set('list_auditee_provinsi', $list_auditee_provinsi);

		$list_peserta[''] = 'Pilih Peserta';
		$query_peserta = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_peserta as $row) { $list_peserta[$row->id] = $row->nama; }
		Template::set('list_peserta', $list_peserta);

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) { $list_posisi[$row->id] = $row->posisi_name; }
		Template::set('list_posisi', $list_posisi);

		Template::render();
	}

	// public function non_pelaksanaan_add()
	// {
	// 	$this->auth->restrict('Audit.Manajemen.Non_pelaksanaan');
	// 	$id = base64_decode($this->uri->segment(4));
	// 	if ($id)
	// 	{
	// 		$this->db->select("a.*, b.tipe_id, d.provinsi_id as tujuan_provinsi_id", false);
	// 		$this->db->from("z_audit_internal a");
	// 		$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id","LEFT");
	// 		$this->db->join("z_parameter_satker_tujuan d","a.tujuan_id = d.id","LEFT");
	// 		$this->db->where("a.id", $id);
	// 		$this->db->where("a.deleted", 0);
	// 		$detail = $this->db->get()->row();
	// 		Template::set('detail', $detail);

	// 		$start_date = $detail->start_date;
	// 		$end_date   = $detail->end_date;
	// 		Template::set('start_date', $start_date);
	// 		Template::set('end_date', $end_date);

	// 		$list_sub_tipe[''] = 'Pilih Jenis Penugasan';
	// 		$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$detail->tipe_id' ORDER BY nama")->result();
	// 		foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
	// 		Template::set('list_sub_tipe', $list_sub_tipe);

	// 		$list_auditee[''] = 'Pilih Satuan Kerja';
	// 		$query_auditee = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND provinsi_id = '$detail->auditee_provinsi_id' ORDER BY nama")->result();
	// 		foreach ($query_auditee as $row) { $list_auditee[$row->id] = $row->nama; }
	// 		Template::set('list_auditee', $list_auditee);

	// 		$list_tujuan[''] = 'Pilih Tujuan / Lokasi';
	// 		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_satker_tujuan WHERE deleted = 0 AND provinsi_id = '$detail->tujuan_provinsi_id'")->result();
	// 		foreach ($query_tujuan as $row) { $list_tujuan[$row->id] = $row->kode_tujuan; }
	// 		Template::set('list_tujuan', $list_tujuan);

	// 		Template::set('toolbar_title','Ubah Pelaksanaan Non Pengawasan');
	// 	}
	// 	else
	// 	{
	// 		$start_date = date('Y-m-d');
	// 		$end_date   = date('Y-m-d');
	// 		Template::set('start_date', $start_date);
	// 		Template::set('end_date', $end_date);

	// 		$list_sub_tipe[''] = 'Pilih Sub Jenis Penugasan';
	// 		Template::set('list_sub_tipe', $list_sub_tipe);

	// 		$list_auditee[''] = 'Pilih Satuan Kerja';
	// 		Template::set('list_auditee', $list_auditee);

	// 		$list_tujuan[''] = 'Pilih Tujuan / Lokasi';
	// 		Template::set('list_tujuan', $list_tujuan);

	// 		Template::set('toolbar_title','Tambah Pelaksanaan Non Pengawasan');
	// 	}

	// 	if ($this->input->post('submit_tim'))
	// 	{
	// 		$this->save_pelaksanaan(1);
	// 	}

	// 	if ($this->input->post('submit'))
	// 	{
	// 		$this->save_pelaksanaan(0);
	// 	}

	// 	$list_unit_kerja[''] = 'Pilih Unit Kerja';
	// 	$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
	// 	foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
	// 	Template::set('list_unit_kerja', $list_unit_kerja);

	// 	$list_tipe[''] = 'Pilih Jenis Penugasan';
	// 	$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted  = 0 AND id = 5 ORDER BY nama")->result();
	// 	foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
	// 	Template::set('list_tipe', $list_tipe);

	// 	$list_auditee_provinsi[''] = 'Pilih Provinsi';
	// 	$query_provinsi_satker = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
	// 	foreach ($query_provinsi_satker as $row) { $list_auditee_provinsi[$row->id] = $row->nama; }
	// 	Template::set('list_auditee_provinsi', $list_auditee_provinsi);

	// 	Template::render();
	// }

	public function perencanaan_auditor()
	{
		$this->auth->restrict('Audit.Manajemen.Perencanaan');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$this->db->select("a.*, SUM(b.total) as jumlah_biaya, c.nama as auditor_nama, d.posisi_name as posisi_nama, ", false);
		$this->db->from("z_audit_internal_plan_auditor a");
		$this->db->join("z_audit_internal_plan_auditor_detail b","a.id = b.internal_auditor_id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi d","a.posisi_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("d.posisi_sort");
		$this->db->order_by("c.nama");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('id', $id);
		Template::set('toolbar_title','Daftar Susunan Tim');
		Template::render();
	}

	public function pelaksanaan_auditor()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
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

		$this->db->select("a.*, c.nama as sub_tipe_pengawasan, d.nama as tipe_pengawasan, d.id as tipe_pengawasan_id", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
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

		$this->db->select("a.*, SUM(b.total) as jumlah_biaya, c.nama as auditor_nama, d.posisi_name as posisi_nama, c.nip", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_audit_internal_auditor_detail b","a.id = b.internal_auditor_id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi d","a.posisi_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("a.sort_order");
		$this->db->order_by("d.posisi_sort");
		$this->db->order_by("c.nama");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		if ($this->input->post('simpan'))
		{
			$internal_id 	   = $this->input->post('internal_id');
			$tanggal_pengajuan = $this->input->post('tanggal_pengajuan');
			$keterangan 	   = $this->input->post('keterangan');
			$data = array(
				"internal_id" 		=> $internal_id,
				"tanggal_pengajuan" => $tanggal_pengajuan,
				"keterangan" 	    => $keterangan,
				"created_by"        => $this->auth->user_id(),
				"created_username"  => $this->auth->user_name(),
				"created_on"        => date('Y-m-d H:i:s', time()),
			);
			$hasil = $this->audit_internal_spd_model->insert($data);
			if($hasil)
			{
				Template::set_message('Berhasil Menyimpan Pengajuan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Pengajuan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
		}

		if ($this->input->post('ubah'))
		{
			$internal_id 	   = $this->input->post('internal_id');
			$spd_id 	   	   = $this->input->post('spd_id');
			$tanggal_pengajuan = $this->input->post('tanggal_pengajuan');
			$keterangan 	   = $this->input->post('keterangan');
			$data = array(
				"tanggal_pengajuan" => $tanggal_pengajuan,
				"keterangan" 	    => $keterangan,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $spd_id);
			$hasil = $this->db->update("z_audit_internal_spd", $data);
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Pengajuan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Merubah Pengajuan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
		}

		if ($this->input->post('ajukan'))
		{
			$tanggal_pengajuan = $this->input->post('tanggal_pengajuan');
			$internal_id 	   = $this->input->post('internal_id');
			$spd_id 	 	   = $this->input->post('spd_id');
			$data = array(
				"status" 			=> 1,
				"propose_by" 	    => $this->auth->user_id(),
				"tanggal_pengajuan" => $tanggal_pengajuan,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $spd_id);
			$hasil = $this->db->update("z_audit_internal_spd", $data);
			if($hasil)
			{
				Template::set_message('SPJ Berhasil diajukan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('SPJ Gagal diajukan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
		}

		Template::set('id', $id);
		Template::set('toolbar_title','Daftar Pelaksana Penugasan (SBM)');
		Template::render();
	}

	// public function perencanaan_auditor_add()
	// {
	// 	$this->auth->restrict('Audit.Manajemen.Perencanaan');
	// 	$internal_id = base64_decode($this->uri->segment(4));
	// 	$type 		 = base64_decode($this->uri->segment(5));
	// 	$id 		 = base64_decode($this->uri->segment(6));

	// 	$this->db->select("a.*, d.nama as tipe_pengawasan", false);
	// 	$this->db->from("z_audit_internal_plan a");
	// 	$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
	// 	$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
	// 	$this->db->where("a.id", $internal_id);
	// 	$this->db->where("a.deleted", 0);
	// 	$header = $this->db->get()->row();
	// 	Template::set('header', $header);

	// 	if ($type=='edit' && $id || $type=='detail' && $id)
	// 	{
	// 		$this->db->select("a.*, b.golongan_biaya as golongan", false);
	// 		$this->db->from("z_audit_internal_plan_auditor a");
	// 		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
	// 		$this->db->where("a.id", $id);
	// 		$this->db->where("a.deleted", 0);
	// 		$detail_auditor = $this->db->get()->row();
	// 		Template::set('detail_auditor', $detail_auditor);

	// 		$this->db->select("a.*, b.nama as nama_sbu", false);
	// 		$this->db->from("z_audit_internal_plan_auditor_detail a");
	// 		$this->db->join("z_manajemen_sbu b","a.kode_sbu = b.kode","LEFT");
	// 		$this->db->where("a.internal_auditor_id", $id);
	// 		$this->db->where("a.deleted", 0);
	// 		$this->db->order_by("b.urutan");
	// 		$detail_biaya = $this->db->get()->result();
	// 		Template::set('detail_biaya', $detail_biaya);

	// 		$start_date = $detail_auditor->start_date;
	// 		$end_date   = $detail_auditor->end_date;
	// 		Template::set('start_date', $start_date);
	// 		Template::set('end_date', $end_date);
	// 		Template::set('toolbar_title','Ubah Auditor');
	// 	}
	// 	else
	// 	{
	// 		$start_date = $header->start_date;
	// 		$end_date   = $header->end_date;
	// 		Template::set('start_date', $start_date);
	// 		Template::set('end_date', $end_date);
	// 		Template::set('toolbar_title','Tambah Auditor');
	// 	}

	// 	if ($this->input->post('submit'))
	// 	{
	// 		$this->save_perencanaan_auditor();
	// 	}

	// 	$list_auditor[''] = 'Pilih Auditor';
	// 	$query_tujuan = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
	// 	foreach ($query_tujuan as $row) { $list_auditor[$row->id] = $row->nama; }
	// 	Template::set('list_auditor', $list_auditor);

	// 	$list_posisi[''] = 'Pilih Posisi';
	// 	$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
	// 	foreach ($query_tujuan as $row) { $list_posisi[$row->id] = $row->posisi_name; }
	// 	Template::set('list_posisi', $list_posisi);

	// 	Template::set('type', $type);
	// 	Template::set('internal_id', $internal_id);
	// 	Template::set('id', $id);
	// 	Template::render();
	// }

	public function pelaksanaan_auditor_add()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$type 		 = base64_decode($this->uri->segment(5));
		$id 		 = base64_decode($this->uri->segment(6));

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		if ($type=='edit' && $id || $type=='detail' && $id)
		{
			$this->db->select("a.*, b.golongan_biaya as golongan", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->where("a.id", $id);
			$this->db->where("a.deleted", 0);
			$detail_auditor = $this->db->get()->row();
			Template::set('detail_auditor', $detail_auditor);

			$this->db->select("a.*, b.nama as nama_sbu", false);
			$this->db->from("z_audit_internal_auditor_detail a");
			$this->db->join("z_manajemen_sbu b","a.kode_sbu = b.kode","LEFT");
			$this->db->where("a.internal_auditor_id", $id);
			$this->db->where("a.deleted", 0);
			$this->db->order_by("b.urutan");
			$detail_biaya = $this->db->get()->result();
			Template::set('detail_biaya', $detail_biaya);

			if ($detail_auditor->start_date != '')
			{
				$start_date = $detail_auditor->start_date;
			}
			else
			{
				$start_date = $header->start_date;
			}

			if ($detail_auditor->end_date != '')
			{
				$end_date = $detail_auditor->end_date;
			}
			else
			{
				$end_date = $header->end_date;
			}
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);
			Template::set('toolbar_title','Manage SBM Pelaksana Penugasan');
		}
		else
		{
			$start_date = $header->start_date;
			$end_date   = $header->end_date;
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);
			Template::set('toolbar_title','Manage SBM Pelaksana Penugasan');
		}

		if ($this->input->post('submit'))
		{
			$this->save_pelaksanaan_auditor();
		}

		$list_auditor[''] = 'Pilih Auditor';
		$query_tujuan = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tujuan as $row) { $list_auditor[$row->id] = $row->nama; }
		Template::set('list_auditor', $list_auditor);

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) { $list_posisi[$row->id] = $row->posisi_name; }
		Template::set('list_posisi', $list_posisi);

		Template::set('type', $type);
		Template::set('internal_id', $internal_id);
		Template::set('id', $id);
		Template::render();
	}

	public function pelaksanaan_auditor_add_all()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_spd_detail");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$this->db->group_by("sbu_id");
		$detail = $this->db->get()->result();
		Template::set('detail', $detail);

		$start_date = $header->start_date;
		$end_date   = $header->end_date;
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		Template::set('toolbar_title','Manage SBM Pelaksana Penugasan Keseluruhan');

		if ($this->input->post('simpan'))
		{
			$this->save_pelaksanaan_spd();
		}

		if ($this->input->post('ubah'))
		{
			$this->save_pelaksanaan_spd();
		}

		$list_sbm[''] = 'Pilih SBM';
		$query = $this->db->query("SELECT * FROM z_manajemen_sbu WHERE deleted = 0 GROUP BY nama ORDER BY nama")->result();
		foreach ($query as $row) { $list_sbm[$row->id] = $row->nama; }
		Template::set('list_sbm', $list_sbm);

		$awal         = new DateTime($header->start_date);
		$akhir        = new DateTime($header->end_date);
		$interval     = $awal->diff($akhir);
		$jumlah_hari  = $interval->days + 1;

		Template::set('internal_id', $internal_id);
		Template::set('jumlah_hari', $jumlah_hari);
		Template::render();
	}

	public function save_pelaksanaan_spd()
	{
		$internal_id  = $this->input->post('internal_id');
		$start_date   = $this->input->post('start_date');
		$end_date     = $this->input->post('end_date');
		$sbu_id 	  = $this->input->post('sbu_id');
		$jumlah_hari  = $this->input->post('jumlah_hari');
		$nilai_rupiah = $this->input->post('nilai_rupiah');
		$total 		  = $this->input->post('total');
		$jumlah_sbu	  = COUNT($sbu_id);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_spd_pegawai");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("jenis", "SPJ");
		$this->db->where("deleted", 0);
		$data_pegawai = $this->db->get()->result_array();
		if ($data_pegawai)
		{
			if ($jumlah_sbu > 0)
			{
				for ($i=0; $i < COUNT($data_pegawai); $i++)
				{
					$data_pegawai_result = array(
						'start_date' 		=> $start_date,
						'end_date' 			=> $end_date,
						'modified_by'       => $this->auth->user_id(),
						'modified_username' => $this->auth->user_name(),
						'modified_on'       => date('Y-m-d H:i:s', time()),
					);
					$this->db->where("id", $data_pegawai[$i]['id']);
					$hasil = $this->db->update("z_audit_internal_spd_pegawai", $data_pegawai_result);
					if ($hasil)
					{
						$data_detail_update['deleted'] = 1;
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_spd_pegawai_id", $data_pegawai[$i]['id']);
						$this->db->update("z_audit_internal_spd_detail", $data_detail_update);

						for ($a=0; $a < $jumlah_sbu; $a++)
						{
							$data_detail = array(
								'internal_id' 		  => $internal_id,
								'internal_spd_pegawai_id' => $data_pegawai[$i]['id'],
								'sbu_id' 		      => $sbu_id[$a],
								'jumlah_hari' 	      => $jumlah_hari[$a],
								'nominal' 		      => $nilai_rupiah[$a],
								'total' 		      => $total[$a],
							);

							$this->db->select("*", false);
							$this->db->from("z_audit_internal_spd_detail");
							$this->db->where("internal_id", $internal_id);
							$this->db->where("internal_spd_pegawai_id", $data_pegawai[$i]['id']);
							$this->db->where("sbu_id", $sbu_id[$a]);
							$cek_detail = $this->db->get()->row();

							if ($cek_detail)
							{
								$data_detail['deleted']       	  = 0;
								$data_detail['modified_by']       = $this->auth->user_id();
								$data_detail['modified_username'] = $this->auth->user_name();
								$data_detail['modified_on']       = date('Y-m-d H:i:s', time());
								$this->db->where("id", $cek_detail->id);
								$this->db->update("z_audit_internal_spd_detail", $data_detail);
							}
							else
							{
								$data_detail['created_by']       = $this->auth->user_id();
								$data_detail['created_username'] = $this->auth->user_name();
								$data_detail['created_on']       = date('Y-m-d H:i:s', time());
								$this->audit_internal_spd_detail_model->insert($data_detail);
							}
						}
					}
				}
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Rincian SBM', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
				}
				else
				{
					Template::set_message('Gagal Merubah Rincian SBM', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
				}
			}
			else
			{
				Template::set_message('Gagal Merubah Rincian SBM dikarenakan data SBM tidak diisi', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
		}
		else
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_auditor");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("deleted", 0);
			$records = $this->db->get()->result_array();
			if ($records)
			{
				if ($jumlah_sbu > 0)
				{
					for ($i=0; $i < COUNT($records); $i++)
					{
						$this->db->select("*", false);
						$this->db->from("z_manajemen_auditor");
						$this->db->where("id", $records[$i]['auditor_id']);
						$cek_master_pegawai = $this->db->get()->row();
						if ($records[$i]['kategori'] == 'INTERNAL')
						{
							$nip = $cek_master_pegawai->nip;
							$nama = $cek_master_pegawai->gelar_depan.' '.$cek_master_pegawai->nama.' '.$cek_master_pegawai->gelar_belakang;
							$pangkat_golongan = $cek_master_pegawai->pangkat.' / '.$cek_master_pegawai->golongan;
							$jabatan = $cek_master_pegawai->jabatan;
							$instansi = 'Inspektorat Jenderal Kem. Transmigrasi';
							$golongan_biaya = $cek_master_pegawai->golongan_biaya;
						}
						else
						{
							$nip = $records[$i]['eksternal_nip'];
							$nama = $records[$i]['eksternal_nama'];
							$pangkat_golongan = '';
							$jabatan = $records[$i]['eksternal_jabatan'];
							$instansi = $records[$i]['eksternal_instansi'];
							$golongan_biaya = 'C';
						}

						$data_pegawai = array(
							'internal_id' => $internal_id,
							'kategori' => $records[$i]['kategori'],
							'jenis' => 'SPJ',
							'auditor_id' => $records[$i]['auditor_id'],
							'nip' => $nip,
							'nama' => $nama,
							'pangkat_golongan' => $pangkat_golongan,
							'jabatan' => $jabatan,
							'instansi' => $instansi,
							'golongan_biaya' => $golongan_biaya,
							'start_date' => $start_date,
							'end_date' => $end_date,
							'sort_order' => $records[$i]['sort_order'],
							'created_by'          => $this->auth->user_id(),
							'created_username'    => $this->auth->user_name(),
							'created_on'          => date('Y-m-d H:i:s', time()),
						);
						$hasil_pegawai = $this->audit_internal_spd_pegawai_model->insert($data_pegawai);
						if ($hasil_pegawai)
						{
							for ($a=0; $a < $jumlah_sbu; $a++)
							{
								$data[] = array(
									'internal_id' 		  => $internal_id,
									'internal_spd_pegawai_id' => $hasil_pegawai,
									'sbu_id' 		      => $sbu_id[$a],
									'jumlah_hari' 	      => $jumlah_hari[$a],
									'nominal' 		      => $nilai_rupiah[$a],
									'total' 		      => $total[$a],
									'created_by'          => $this->auth->user_id(),
									'created_username'    => $this->auth->user_name(),
									'created_on'          => date('Y-m-d H:i:s', time()),
								);
							}
						}
					}
					$hasil = $this->audit_internal_spd_detail_model->insert_batch($data);
					if ($hasil)
					{
						Template::set_message('Berhasil Menyimpan Rincian SBM', 'success');
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
					}
					else
					{
						Template::set_message('Gagal Menyimpan Rincian SBM dikarenakan data SBM tidak diisi', 'error');
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
					}
				}
				else
				{
					Template::set_message('Gagal Menyimpan Rincian SBM dikarenakan data SBM tidak diisi', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
				}
			}
			else
			{
				Template::set_message('Gagal Menyimpan SBM dikarenakan data Pelaksana tidak tersedia', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
		}
	}
	// public function perencanaan_auditor_delete()
	// {
	// 	$this->auth->restrict('Audit.Manajemen.Perencanaan');
	// 	$internal_id = base64_decode($this->uri->segment(4));
	// 	$id 		 = base64_decode($this->uri->segment(5));

	// 	$this->db->select("*", false);
	// 	$this->db->from("z_audit_internal_plan_auditor");
	// 	$this->db->where("internal_id", $internal_id);
	// 	$this->db->where("id", $id);
	// 	$this->db->where("deleted", 0);
	// 	$cek = $this->db->get()->row();
	// 	if ($cek)
	// 	{
	// 		$data['deleted']           = 1;
	// 		$data['modified_by']       = $this->auth->user_id();
	// 		$data['modified_username'] = $this->auth->user_name();
	// 		$data['modified_on']       = date('Y-m-d H:i:s', time());
	// 		$this->db->where("id", $id);
	// 		$hasil = $this->db->update("z_audit_internal_plan_auditor", $data);
	// 		if($hasil)
	// 		{
	// 			Template::set_message('Berhasil Menghapus Tim Pengawasan', 'success');
	// 			Template::redirect($this->module_path.$this->controller_path.'/perencanaan_auditor/'.base64_encode($internal_id));
	// 		}
	// 		else
	// 		{
	// 			Template::set_message('Gagal Menghapus Tim Pengawasan', 'error');
	// 			Template::redirect($this->module_path.$this->controller_path.'/perencanaan_auditor/'.base64_encode($internal_id));
	// 		}
	// 	}
	// 	else
	// 	{
	// 		Template::set_message('Gagal Menghapus Tim Pengawasan dikarenakan tidak terdapat didalam database', 'error');
	// 		Template::redirect($this->module_path.$this->controller_path.'/perencanaan_auditor/'.base64_encode($internal_id));
	// 	}
	// }

	// public function pelaksanaan_auditor_delete()
	// {
	// 	$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
	// 	$internal_id = base64_decode($this->uri->segment(4));
	// 	$id 		 = base64_decode($this->uri->segment(5));

	// 	$this->db->select("*", false);
	// 	$this->db->from("z_audit_internal_auditor");
	// 	$this->db->where("internal_id", $internal_id);
	// 	$this->db->where("id", $id);
	// 	$this->db->where("deleted", 0);
	// 	$cek = $this->db->get()->row();
	// 	if ($cek)
	// 	{
	// 		$data['deleted']           = 1;
	// 		$data['modified_by']       = $this->auth->user_id();
	// 		$data['modified_username'] = $this->auth->user_name();
	// 		$data['modified_on']       = date('Y-m-d H:i:s', time());
	// 		$this->db->where("id", $id);
	// 		$hasil = $this->db->update("z_audit_internal_auditor", $data);
	// 		if($hasil)
	// 		{
	// 			Template::set_message('Berhasil Menghapus Tim Pengawasan', 'success');
	// 			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
	// 		}
	// 		else
	// 		{
	// 			Template::set_message('Gagal Menghapus Tim Pengawasan', 'error');
	// 			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
	// 		}
	// 	}
	// 	else
	// 	{
	// 		Template::set_message('Gagal Menghapus Tim Pengawasan dikarenakan tidak terdapat didalam database', 'error');
	// 		Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
	// 	}
	// }

	// public function save_perencanaan($tim)
	// {
	// 	$this->auth->restrict('Audit.Manajemen.Perencanaan');
	// 	$id           = $this->input->post('id');
	// 	$tahun        = $this->input->post('tahun');
	// 	$pelaksana_id = $this->input->post('pelaksana_id');
	// 	$sub_tipe_id  = $this->input->post('sub_tipe_id');
	// 	$tujuan_id    = $this->input->post('tujuan_id');
	// 	$periode      = $this->input->post('periode');
	// 	$start_date   = $this->input->post('start_date');
	// 	$end_date     = $this->input->post('end_date');
	// 	$dasar        = $this->input->post('dasar');
	// 	$tugas        = $this->input->post('tugas');
	// 	$sasaran      = $this->input->post('sasaran');
	// 	$biaya        = $this->input->post('biaya');

	// 	$awal         = new DateTime($start_date);
	// 	$akhir        = new DateTime($end_date);
	// 	$interval     = $awal->diff($akhir);
	// 	$jumlah_hari  = $interval->days + 1;

	// 	$data = array(
	// 		"sub_tipe_id"	   => $sub_tipe_id,
	// 		"pelaksana_id"	   => $pelaksana_id,
	// 		"tahun"            => $tahun,
	// 		"start_date"       => $start_date,
	// 		"end_date"         => $end_date,
	// 		"dasar"            => $dasar,
	// 		"tugas"            => $tugas,
	// 		"sasaran"          => $sasaran,
	// 		"periode"          => $periode,
	// 		"hari"             => $jumlah_hari,
	// 		"biaya"            => $biaya,
	// 		"tujuan_id"        => $tujuan_id
	// 	);

	// 	if ($id != '')
	// 	{
	// 		$data['modified_by']       = $this->auth->user_id();
	// 		$data['modified_username'] = $this->auth->user_name();
	// 		$data['modified_on']       = date('Y-m-d H:i:s', time());
	// 		$this->db->where("id", $id);
	// 		$hasil = $this->db->update("z_audit_internal_plan", $data);
	// 		if($hasil)
	// 		{
	// 			Template::set_message('Berhasil Merubah Rencana Pengawasan', 'success');
	// 			Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
	// 		}
	// 		else
	// 		{
	// 			Template::set_message('Gagal Merubah Rencana Pengawasan', 'error');
	// 			Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
	// 		}
	// 	}
	// 	else
	// 	{
	// 		$pengkodean        = 'PKPT';
	// 		$nopengawasan      = $this->audit_internal_plan_model->ambilnomor($pengkodean);
	// 		$no_pengawasan     = $nopengawasan;
	// 		$update_pengawasan = $no_pengawasan + 1;
	// 		$kode_pengawasan   = $pengkodean.'-'.$no_pengawasan;
	// 		$this->audit_internal_plan_model->updatenomor($pengkodean, $update_pengawasan);

	// 		$data['kode']             = $kode_pengawasan;
	// 		$data['created_by']       = $this->auth->user_id();
	// 		$data['created_username'] = $this->auth->user_name();
	// 		$data['created_on']       = date('Y-m-d H:i:s', time());
	// 		$hasil = $this->audit_internal_plan_model->insert($data);
	// 		if($hasil)
	// 		{
	// 			if ($tim == 0)
	// 			{
	// 				Template::set_message('Berhasil Menambahkan Rencana Pengawasan', 'success');
	// 				Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
	// 			}
	// 			else
	// 			{
	// 				Template::set_message('Berhasil Menambahkan Rencana Pengawasan', 'success');
	// 				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_auditor/'.base64_encode($hasil));
	// 			}
	// 		}
	// 		else
	// 		{
	// 			Template::set_message('Gagal Menambahkan Rencana Pengawasan', 'error');
	// 			Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
	// 		}
	// 	}
	// }

	public function save_pelaksanaan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$tahun        	= $this->input->post('tahun');
		$tipe_id  		= $this->input->post('tipe_id');
		$sub_tipe_id  	= $this->input->post('sub_tipe_id');
		$tujuan_id  	= $this->input->post('tujuan_id');
		$periode  		= $this->input->post('periode');
		$start_date   	= $this->input->post('start_date');
		$end_date     	= $this->input->post('end_date');
		$menimbang  	= $this->input->post('menimbang');
		$dasar  		= $this->input->post('dasar');
		$tugas  		= $this->input->post('tugas');
		$jenis_anggaran = $this->input->post('jenis_anggaran');
		$biaya  		= $this->input->post('biaya');
		$periode  		= $this->input->post('periode');

		$internal_id        = $this->input->post('internal_id');
		$pelaksana_id 		= $this->input->post('pelaksana_id');

		$id_auditor_internal = $this->input->post('id_auditor_internal');
		$kategori			 = $this->input->post('kategori');
		$auditor_id   		 = $this->input->post('auditor_id');
		$posisi_id   		 = $this->input->post('posisi_id');

		$id_auditor_eksternal = $this->input->post('id_auditor_eksternal');
		$eksternal_kategori	  = $this->input->post('eksternal_kategori');
		$eksternal_nama   	  = $this->input->post('eksternal_nama');
		$eksternal_nip   	  = $this->input->post('eksternal_nip');
		$eksternal_jabatan    = $this->input->post('eksternal_jabatan');
		$eksternal_instansi   = $this->input->post('eksternal_instansi');
		$eksternal_posisi_id  = $this->input->post('eksternal_posisi_id');

		$jumlah_auditor_internal  = COUNT($auditor_id);
		$jumlah_auditor_eksternal = COUNT($eksternal_nama);

		if ($pelaksana_id == 1)
		{
			$kategori_usulan = 'PKPP';
			$format_st 		 = 2;
		}
		else
		{
			$kategori_usulan = 'PKPT';
			$format_st 		 = 2;
		}

		if ($pelaksana_id == 1)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}
		else if ($pelaksana_id == 3)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}
		else if ($pelaksana_id == 4)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}
		else if ($pelaksana_id == 5)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}
		else if ($pelaksana_id == 6)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}
		else
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}

		$data = array(
			"tipe_id"	   	   => $tipe_id,
			"sub_tipe_id"	   => $sub_tipe_id,
			"pelaksana_id"	   => $pelaksana_id,
			"tahun"	   		   => $tahun,
			"start_date"       => $start_date,
			"end_date"         => $end_date,
			"dasar"        	   => $dasar,
			"menimbang"        => $menimbang,
			"tugas"        	   => $tugas,
			"periode"          => $periode,
			"biaya"        	   => $biaya,
			"tujuan_id"        => $tujuan_id,
			"jenis_anggaran"   => $jenis_anggaran,
			"kop_st"   		   => $kop_st,
		);

		if ($internal_id != '')
		{
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $internal_id);
			$hasil = $this->db->update("z_audit_internal", $data);
			if($hasil)
			{
				$this->db->select("*", false);
				$this->db->from("z_audit_internal_auditor");
				$this->db->where("internal_id", $internal_id);
				$this->db->where("kategori", "INTERNAL");
				$this->db->where("deleted", 0);
				$cek_auditor_internal = $this->db->get()->row();
				if ($cek_auditor_internal)
				{
					$data_delete_auditor_internal['deleted'] = 1;
					$this->db->where("internal_id", $internal_id);
					$this->db->where("kategori", "INTERNAL");
					$hapus_auditor_internal = $this->db->update("z_audit_internal_auditor", $data_delete_auditor_internal);
					if ($hapus_auditor_internal)
					{
						if ($jumlah_auditor_internal > 0)
						{
							for ($i=0; $i < $jumlah_auditor_internal; $i++)
							{
								$data_auditor_internal = array(
									"internal_id"      => $internal_id,
									"auditor_id"	   => $auditor_id[$i],
									"posisi_id"        => $posisi_id[$i],
									"kategori"         => $kategori[$i],
									"start_date"   	   => $start_date,
									"end_date"         => $end_date,
								);

								if ($id_auditor_internal[$i] != '')
								{
									$data_auditor_internal['modified_by']       = $this->auth->user_id();
									$data_auditor_internal['modified_username'] = $this->auth->user_name();
									$data_auditor_internal['modified_on']       = date('Y-m-d H:i:s', time());
									$data_auditor_internal['deleted'] = 0;
									$this->db->where("id", $id_auditor_internal[$i]);
									$this->db->update("z_audit_internal_auditor", $data_auditor_internal);
								}
								else
								{
									$data_auditor_internal['created_by']       = $this->auth->user_id();
									$data_auditor_internal['created_username'] = $this->auth->user_name();
									$data_auditor_internal['created_on']       = date('Y-m-d H:i:s', time());
									$this->audit_internal_auditor_model->insert($data_auditor_internal);
								}
							}
						}
					}
				}
				else
				{
					if ($jumlah_auditor_internal > 0)
					{
						for ($i=0; $i < $jumlah_auditor_internal; $i++)
						{
							$data_auditor_internal[] = array(
								"internal_id"      => $internal_id,
								"auditor_id"	   => $auditor_id[$i],
								"posisi_id"        => $posisi_id[$i],
								"kategori"         => $kategori[$i],
								"start_date"   	   => $start_date,
								"end_date"         => $end_date,
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
						}
						$this->audit_internal_auditor_model->insert_batch($data_auditor_internal);
					}
				}

				$this->db->select("*", false);
				$this->db->from("z_audit_internal_auditor");
				$this->db->where("internal_id", $internal_id);
				$this->db->where("kategori", "EKSTERNAL");
				$this->db->where("deleted", 0);
				$cek_auditor_eksternal = $this->db->get()->row();
				if ($cek_auditor_eksternal)
				{
					$data_delete_auditor_eksternal['deleted'] = 1;
					$this->db->where("internal_id", $internal_id);
					$this->db->where("kategori", "EKSTERNAL");
					$hapus_auditor_eksternal = $this->db->update("z_audit_internal_auditor", $data_delete_auditor_eksternal);
					if ($hapus_auditor_eksternal)
					{
						if ($jumlah_auditor_eksternal > 0)
						{
							for ($a=0; $a < $jumlah_auditor_eksternal; $a++)
							{
								$data_auditor_eksternal = array(
									"internal_id"        => $internal_id,
									"posisi_id"          => $eksternal_posisi_id[$a],
									"eksternal_nama"	 => $eksternal_nama[$a],
									"eksternal_nip"	 	 => $eksternal_nip[$a],
									"kategori" 			 => $eksternal_kategori[$a],
									"start_date"   	     => $start_date,
									"end_date"           => $end_date,
									"eksternal_jabatan"  => $eksternal_jabatan[$a],
									"eksternal_instansi" => $eksternal_instansi[$a],
								);

								if ($id_auditor_eksternal[$a] != '')
								{
									$data_auditor_eksternal['modified_by']       = $this->auth->user_id();
									$data_auditor_eksternal['modified_username'] = $this->auth->user_name();
									$data_auditor_eksternal['modified_on']       = date('Y-m-d H:i:s', time());
									$data_auditor_eksternal['deleted'] = 0;
									$this->db->where("id", $id_auditor_eksternal[$a]);
									$this->db->update("z_audit_internal_auditor", $data_auditor_eksternal);
								}
								else
								{
									$data_auditor_eksternal['created_by']       = $this->auth->user_id();
									$data_auditor_eksternal['created_username'] = $this->auth->user_name();
									$data_auditor_eksternal['created_on']       = date('Y-m-d H:i:s', time());
									$this->audit_internal_auditor_model->insert($data_auditor_eksternal);
								}
							}
						}
					}
				}
				else
				{
					if ($jumlah_auditor_eksternal > 0)
					{
						for ($a=0; $a < $jumlah_auditor_eksternal; $a++)
						{
							$data_auditor_eksternal[] = array(
								"internal_id"        => $internal_id,
								"posisi_id"          => $eksternal_posisi_id[$a],
								"eksternal_nama"	 => $eksternal_nama[$a],
								"eksternal_nip"	 	 => $eksternal_nip[$a],
								"kategori" 			 => $eksternal_kategori[$a],
								"start_date"   	     => $start_date,
								"end_date"           => $end_date,
								"eksternal_jabatan"  => $eksternal_jabatan[$a],
								"eksternal_instansi" => $eksternal_instansi[$a],
								"created_by"         => $this->auth->user_id(),
								"created_username"   => $this->auth->user_name(),
								"created_on"         => date('Y-m-d H:i:s', time()),
							);
						}
						$this->audit_internal_auditor_model->insert_batch($data_auditor_eksternal);
					}
				}

				Template::set_message('Berhasil Merubah Pelaksanaan Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Merubah Pelaksanaan Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
			}
		}
		else
		{
			$pengkodean        = 'N'.$kategori_usulan;
			$nopengawasan      = $this->audit_internal_model->ambilnomor($pengkodean);
			$no_pengawasan     = $nopengawasan;
			$update_pengawasan = $no_pengawasan + 1;
			$kode_pengawasan   = $pengkodean.'-'.$no_pengawasan;
			$this->audit_internal_model->updatenomor($pengkodean, $update_pengawasan);

			$data['format_st']        = $format_st;
			$data['non']  		      = 1;
			$data['kategori']  		  = 'NON '.$kategori_usulan;
			$data['kode']             = $kode_pengawasan;
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_model->insert($data);
			if($hasil)
			{
				if ($jumlah_auditor_internal > 0)
				{
					for ($i=0; $i < $jumlah_auditor_internal; $i++)
					{
						$data_auditor_internal[] = array(
							"internal_id"      => $hasil,
							"auditor_id"	   => $auditor_id[$i],
							"posisi_id"        => $posisi_id[$i],
							"kategori"         => $kategori[$i],
							"start_date"   	   => $start_date,
							"end_date"         => $end_date,
							"created_by"       => $this->auth->user_id(),
							"created_username" => $this->auth->user_name(),
							"created_on"       => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_auditor_model->insert_batch($data_auditor_internal);
				}
				if ($jumlah_auditor_eksternal > 0)
				{
					for ($a=0; $a < $jumlah_auditor_eksternal; $a++)
					{
						$data_auditor_eksternal[] = array(
							"internal_id"        => $hasil,
							"posisi_id"          => $eksternal_posisi_id[$a],
							"eksternal_nama"	 => $eksternal_nama[$a],
							"eksternal_nip"	 	 => $eksternal_nip[$a],
							"kategori" 			 => $eksternal_kategori[$a],
							"start_date"   	     => $start_date,
							"end_date"           => $end_date,
							"eksternal_jabatan"  => $eksternal_jabatan[$a],
							"eksternal_instansi" => $eksternal_instansi[$a],
							"created_by"         => $this->auth->user_id(),
							"created_username"   => $this->auth->user_name(),
							"created_on"         => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_auditor_model->insert_batch($data_auditor_eksternal);
				}

				Template::set_message('Berhasil Menambahkan Pelaksanaan Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($hasil));
			}
			else
			{
				Template::set_message('Gagal Menambahkan Pelaksanaan Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
			}
		}
	}

	public function save_perencanaan_auditor()
	{
		$this->auth->restrict('Audit.Manajemen.Perencanaan');
		$id           = $this->input->post('id');
		$internal_id  = $this->input->post('internal_id');
		$auditor_id   = $this->input->post('auditor_id');
		$tujuan_id    = $this->input->post('tujuan_id');
		$posisi_id    = $this->input->post('posisi_id');
		$start_date   = $this->input->post('start_date');
		$end_date     = $this->input->post('end_date');

		$awal         = new DateTime($start_date);
		$akhir        = new DateTime($end_date);
		$interval     = $awal->diff($akhir);
		$awal_akhir   = $interval->days + 1;

		$this->db->select('*');
		$this->db->from('z_parameter_satker_tujuan');
		$this->db->where('id', $tujuan_id);
		$tujuan =  $this->db->get()->row();

		if($tujuan->lokasi == 'Pusat')
		{
			$this->db->select('count(*) as jumlah');
			$this->db->from('z_parameter_pengawasan_hari_libur');
			$this->db->where("tanggal BETWEEN '$start_date' AND '$end_date'");
			$harilibur =  $this->db->get()->row();
			$count_weekend = $harilibur->jumlah;
		}
		else
		{
			$count_weekend = 0;
		}

		$hari_kerja = $awal_akhir - $count_weekend;

		$idsbu       = $this->input->post('idsbu');
		$jml_hari    = str_replace('.','',$this->input->post('jml_hari'));
		$nilai       = str_replace('.','',$this->input->post('nilai'));
		$total_biaya = str_replace('.','',$this->input->post('total_biaya'));
		$jumlah_sbu  = count($idsbu);

		$data = array(
			"internal_id"	=> $internal_id,
			"auditor_id"	=> $auditor_id,
			"jumlah_hari"	=> $hari_kerja,
			"posisi_id"     => $posisi_id,
			"start_date"    => $start_date,
			"end_date"      => $end_date,
		);

		if ($id != '')
		{
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_plan_auditor", $data);
			if($hasil)
			{
				if ($jumlah_sbu > 0)
				{
					$this->db->select("*", false);
					$this->db->from("z_audit_internal_plan_auditor_detail");
					$this->db->where("internal_id", $internal_id);
					$this->db->where("internal_auditor_id", $id);
					$cek_detail = $this->db->get()->row();
					if ($cek_detail)
					{
						$hapus = $this->db->delete('z_audit_internal_plan_auditor_detail', array('internal_id' => $internal_id, 'internal_auditor_id' => $id));
						if ($hapus)
						{
							for ($i=0; $i < $jumlah_sbu; $i++)
							{
								$data_detail[] = array(
									"internal_id"		  => $internal_id,
									"internal_auditor_id" => $id,
									"kode_sbu"		      => $idsbu[$i],
									"jumlah_hari"	      => $jml_hari[$i],
									"nominal"    	      => $nilai[$i],
									"total"               => $total_biaya[$i],
									"created_by"          => $this->auth->user_id(),
									"created_username"    => $this->auth->user_name(),
									"created_on"          => date('Y-m-d H:i:s', time()),
								);
							}
							$this->audit_internal_plan_auditor_detail_model->insert_batch($data_detail);
						}
					}
				}

				Template::set_message('Berhasil Merubah Auditor Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_auditor/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Merubah Auditor Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_auditor/'.base64_encode($internal_id));
			}
		}
		else
		{
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_plan_auditor_model->insert($data);
			if($hasil)
			{
				if ($jumlah_sbu > 0)
				{
					for ($i=0; $i < $jumlah_sbu; $i++)
					{
						$data_detail[] = array(
							"internal_id"		  => $internal_id,
							"internal_auditor_id" => $hasil,
							"kode_sbu"		      => $idsbu[$i],
							"jumlah_hari"	      => $jml_hari[$i],
							"nominal"    	      => $nilai[$i],
							"total"               => $total_biaya[$i],
							"created_by"          => $this->auth->user_id(),
							"created_username"    => $this->auth->user_name(),
							"created_on"          => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_plan_auditor_detail_model->insert_batch($data_detail);
				}

				Template::set_message('Berhasil Menambahkan Auditor Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_auditor/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menambahkan Auditor Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_auditor/'.base64_encode($internal_id));
			}
		}
	}

	public function save_pelaksanaan_auditor()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id           = $this->input->post('id');
		$internal_id  = $this->input->post('internal_id');
		$auditor_id   = $this->input->post('auditor_id');
		$tujuan_id    = $this->input->post('tujuan_id');
		$posisi_id    = $this->input->post('posisi_id');
		$start_date   = $this->input->post('start_date');
		$end_date     = $this->input->post('end_date');

		$awal         = new DateTime($start_date);
		$akhir        = new DateTime($end_date);
		$interval     = $awal->diff($akhir);
		$awal_akhir   = $interval->days + 1;

		$this->db->select('*');
		$this->db->from('z_parameter_satker_tujuan');
		$this->db->where('id', $tujuan_id);
		$tujuan =  $this->db->get()->row();

		if($tujuan->lokasi == 'Pusat')
		{
			$this->db->select('count(*) as jumlah');
			$this->db->from('z_parameter_pengawasan_hari_libur');
			$this->db->where("tanggal BETWEEN '$start_date' AND '$end_date'");
			$harilibur =  $this->db->get()->row();
			$count_weekend = $harilibur->jumlah;
		}
		else
		{
			$count_weekend = 0;
		}

		$hari_kerja = $awal_akhir - $count_weekend;

		$idsbu       = $this->input->post('idsbu');
		$jml_hari    = str_replace('.','',$this->input->post('jml_hari'));
		$nilai       = str_replace('.','',$this->input->post('nilai'));
		$total_biaya = str_replace('.','',$this->input->post('total_biaya'));
		$jumlah_sbu  = count($idsbu);

		$data = array(
			"internal_id"	=> $internal_id,
			"jumlah_hari"	=> $hari_kerja,
			"start_date"    => $start_date,
			"end_date"      => $end_date,
		);

		if ($id != '')
		{
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_auditor", $data);
			if($hasil)
			{
				if ($jumlah_sbu > 0)
				{
					$this->db->select("*", false);
					$this->db->from("z_audit_internal_auditor_detail");
					$this->db->where("internal_id", $internal_id);
					$this->db->where("internal_auditor_id", $id);
					$this->db->where("deleted", 0);
					$cek_detail = $this->db->get()->row();
					if ($cek_detail)
					{
						$hapus = $this->db->delete('z_audit_internal_auditor_detail', array('internal_id' => $internal_id, 'internal_auditor_id' => $id));
						if ($hapus)
						{
							for ($i=0; $i < $jumlah_sbu; $i++)
							{
								$data_detail[] = array(
									"internal_id"		  => $internal_id,
									"internal_auditor_id" => $id,
									"kode_sbu"		      => $idsbu[$i],
									"jumlah_hari"	      => $jml_hari[$i],
									"nominal"    	      => $nilai[$i],
									"total"               => $total_biaya[$i],
									"created_by"          => $this->auth->user_id(),
									"created_username"    => $this->auth->user_name(),
									"created_on"          => date('Y-m-d H:i:s', time()),
								);
							}
							$this->audit_internal_auditor_detail_model->insert_batch($data_detail);
						}
					}
					else
					{
						for ($i=0; $i < $jumlah_sbu; $i++)
						{
							$data_detail[] = array(
								"internal_id"		  => $internal_id,
								"internal_auditor_id" => $id,
								"kode_sbu"		      => $idsbu[$i],
								"jumlah_hari"	      => $jml_hari[$i],
								"nominal"    	      => $nilai[$i],
								"total"               => $total_biaya[$i],
								"created_by"          => $this->auth->user_id(),
								"created_username"    => $this->auth->user_name(),
								"created_on"          => date('Y-m-d H:i:s', time()),
							);
						}
						$this->audit_internal_auditor_detail_model->insert_batch($data_detail);
					}
				}

				Template::set_message('Berhasil Menyimpan Perubahan SBM Pelaksana Penugasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Perubahan SBM Pelaksana Penugasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
		}
		else
		{
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_auditor_model->insert($data);
			if($hasil)
			{
				if ($jumlah_sbu > 0)
				{
					for ($i=0; $i < $jumlah_sbu; $i++)
					{
						$data_detail[] = array(
							"internal_id"		  => $internal_id,
							"internal_auditor_id" => $hasil,
							"kode_sbu"		      => $idsbu[$i],
							"jumlah_hari"	      => $jml_hari[$i],
							"nominal"    	      => $nilai[$i],
							"total"               => $total_biaya[$i],
							"created_by"          => $this->auth->user_id(),
							"created_username"    => $this->auth->user_name(),
							"created_on"          => date('Y-m-d H:i:s', time()),
						);
					}
					$this->audit_internal_auditor_detail_model->insert_batch($data_detail);
				}

				Template::set_message('Berhasil Menambahkan Auditor Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menambahkan Auditor Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_auditor/'.base64_encode($internal_id));
			}
		}
	}

	public function perencanaan_pengajuan()
	{
		$this->auth->restrict('Audit.Manajemen.Perencanaan');
		$id   = $this->uri->segment(4);
		$type = $this->uri->segment(5);

		$this->db->select("a.*, b.nama as sub_tipe_pengawasan, c.nama as tipe_pengawasan, d.nama as unit_kerja, f.kode_tujuan as tujuan, g.nama as provinsi, h.display_name as proposed, i.display_name as approved");
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe c","b.tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_tujuan f","a.tujuan_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi g","f.provinsi_id = g.id","LEFT");
		$this->db->join("users h","a.propose_by = h.id","LEFT");
		$this->db->join("users i","a.approve_by = i.id","LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$detail =  $this->db->get()->row();
		Template::set('detail',$detail);

		$this->db->select("COUNT(*) as jumlah_auditor");
		$this->db->from("z_audit_internal_plan_auditor");
		$this->db->where("internal_id",$id);
		$this->db->where("deleted",0);
		$this->db->group_by("internal_id");
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		$this->db->select("a.*, SUM(b.total) as jumlah_biaya, c.nama as auditor_nama, c.foto, d.posisi_name as posisi_nama, ", false);
		$this->db->from("z_audit_internal_plan_auditor a");
		$this->db->join("z_audit_internal_plan_auditor_detail b","a.id = b.internal_auditor_id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi d","a.posisi_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->order_by("d.posisi_sort");
		$this->db->order_by("c.nama");
		$result_auditor = $this->db->get()->result();
		Template::set('result_auditor', $result_auditor);

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", "RENCANA PENGAWASAN");
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("a.tentang", "RENCANA PENGAWASAN");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		if ($this->input->post('submit'))
		{
			$this->save_pengajuan_perencanaan_pengawasan('insert');
		}

		if ($this->input->post('terima'))
		{
			$this->save_pengajuan_perencanaan_pengawasan('terima');
		}

		if ($this->input->post('tolak'))
		{
			$this->save_pengajuan_perencanaan_pengawasan('tolak');
		}

		if ($this->input->post('ajukan'))
		{
			$this->save_pengajuan_perencanaan_pengawasan('ajukan');
		}

		Template::set('id', $id);
		Template::set('type', $type);
		Template::set('toolbar_title','Pengajuan Rencana Pengawasan');
		Template::render();
	}

	public function save_pengajuan_perencanaan_pengawasan($type)
	{
		$this->auth->restrict('Audit.Manajemen.Perencanaan');
		$internal_id = $this->input->post('internal_id');
		$komentar 	 = $this->input->post('note');
		$data = array(
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);

		if ($type == 'insert')
		{
			$data['status']     = '1';
			$data['propose_by'] = $this->auth->user_id();
		}
		else if ($type == 'terima')
		{
			$data['status']     = '2';
			$data['approve_by'] = $this->auth->user_id();
		}
		else if ($type == 'tolak')
		{
			$data['status']     = '3';
			$data['approve_by'] = $this->auth->user_id();
		}
		else if ($type == 'ajukan')
		{
			$data['status']     = '1';
			$data['propose_by'] = $this->auth->user_id();
		}

		$this->db->where("id", $internal_id);
		$hasil = $this->db->update("z_audit_internal_plan", $data);
		if ($hasil)
		{
			$url = site_url().$this->module_path.$this->controller_path.'/perencanaan_pengajuan/'.$internal_id;
			if ($type == 'insert')
			{
				if ($komentar != '')
				{
					Modules::run('notification/notification/save_komentar_perencanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('RENCANA PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Perencanaan Pengawasan'), base64_encode($komentar), base64_encode($url));
				}
				Template::set_message('Perencanaan Pengawasan telah berhasil diajukan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
			}
			else if ($type == 'terima')
			{
				if ($komentar != '')
				{
					Modules::run('notification/notification/save_komentar_perencanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('RENCANA PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Penerimaan Pengajuan Perencanaan Pengawasan'), base64_encode($komentar), base64_encode($url));
				}

				$this->save_pengajuan_pengawasan($internal_id);
				Template::set_message('Perencanaan Pengawasan telah berhasil disetujui', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
			}
			else if ($type == 'tolak')
			{
				if ($komentar != '')
				{
					Modules::run('notification/notification/save_komentar_perencanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('RENCANA PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Penolakan Pengajuan Perencanaan Pengawasan'), base64_encode($komentar), base64_encode($url));
				}
				Template::set_message('Perencanaan Pengawasan telah berhasil ditolak', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
			}
			else if ($type == 'ajukan')
			{
				if ($komentar != '')
				{
					Modules::run('notification/notification/save_komentar_perencanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('RENCANA PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Kembali Perencanaan Pengawasan'), base64_encode($komentar), base64_encode($url));
				}
				Template::set_message('Perencanaan Pengawasan telah berhasil diajukan kembali', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
			}
		}
		else
		{
			Template::set_message('Perencanaan Pengawasan telah gagal disimpan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
		}
	}

	public function save_pengajuan_pengawasan($internal_id)
	{
		$this->auth->restrict('Audit.Manajemen.Perencanaan');

		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("internal_plan_id", $internal_id);
		$this->db->where("deleted", 0);
		$cek_audit = $this->db->get()->row();
		if ($cek_audit)
		{
			Template::set_message('Pelaksanaan Pengawasan telah gagal disimpan dikarenakan sudah tersedia didalam pelaksanaan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
		}
		else
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_plan");
			$this->db->where("id", $internal_id);
			$this->db->where("deleted", 0);
			$cek_rencana = $this->db->get()->row();
			if ($cek_rencana)
			{
				if ($cek_rencana->pelaksana_id == 1)
				{
					$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
				}
				else if ($cek_rencana->pelaksana_id == 3)
				{
					$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
				}
				else if ($cek_rencana->pelaksana_id == 4)
				{
					$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
				}
				else if ($cek_rencana->pelaksana_id == 5)
				{
					$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
				}
				else if ($cek_rencana->pelaksana_id == 6)
				{
					$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
				}
				else
				{
					$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
				}

				$data = array(
					"internal_plan_id" => $cek_rencana->id,
					"kode"	   		   => $cek_rencana->kode,
					"sub_tipe_id"	   => $cek_rencana->sub_tipe_id,
					"pelaksana_id"	   => $cek_rencana->pelaksana_id,
					"tahun"            => $cek_rencana->tahun,
					"start_date"       => $cek_rencana->start_date,
					"end_date"         => $cek_rencana->end_date,
					"dasar"            => $cek_rencana->dasar,
					"tugas"            => $cek_rencana->tugas,
					"sasaran"          => $cek_rencana->sasaran,
					"periode"          => $cek_rencana->periode,
					"hari"             => $cek_rencana->hari,
					"biaya"            => $cek_rencana->biaya,
					"tujuan_id"        => $cek_rencana->tujuan_id,
					"kop_st"           => $kop_st,
					"created_by"       => $this->auth->user_id(),
					"created_username" => $this->auth->user_name(),
					"created_on"       => date('Y-m-d H:i:s', time()),
				);
				$hasil = $this->audit_internal_model->insert($data);
				if($hasil)
				{
					$this->db->select("*", false);
					$this->db->from("z_audit_internal_plan_auditor");
					$this->db->where("internal_id", $internal_id);
					$this->db->where("deleted", 0);
					$cek_auditor = $this->db->get()->result();
					if ($cek_auditor)
					{
						foreach ($cek_auditor as $row_auditor)
						{
							$data_auditor = array(
								"internal_id" 	   => $hasil,
								"auditor_id"	   => $row_auditor->auditor_id,
								"jumlah_hari"	   => $row_auditor->jumlah_hari,
								"posisi_id"	   	   => $row_auditor->posisi_id,
								"start_date"	   => $row_auditor->start_date,
								"end_date"         => $row_auditor->end_date,
								"deleted"          => $row_auditor->deleted,
								"created_by"       => $this->auth->user_id(),
								"created_username" => $this->auth->user_name(),
								"created_on"       => date('Y-m-d H:i:s', time()),
							);
							$hasil_auditor = $this->audit_internal_auditor_model->insert($data_auditor);
							if ($hasil_auditor)
							{
								$this->db->select("*", false);
								$this->db->from("z_audit_internal_plan_auditor_detail");
								$this->db->where("internal_id", $internal_id);
								$this->db->where("internal_auditor_id", $row_auditor->id);
								$this->db->where("deleted", 0);
								$cek_auditor_detail = $this->db->get()->result();
								if ($cek_auditor_detail)
								{
									foreach ($cek_auditor_detail as $row_auditor_detail)
									{
										$data_auditor_detail = array(
											"internal_id" 	   	  => $hasil,
											"internal_auditor_id" => $hasil_auditor,
											"kode_sbu"	   		  => $row_auditor_detail->kode_sbu,
											"jumlah_hari"	   	  => $row_auditor_detail->jumlah_hari,
											"nominal"	   		  => $row_auditor_detail->nominal,
											"total"         	  => $row_auditor_detail->total,
											"deleted"             => $row_auditor_detail->deleted,
											"created_by"          => $this->auth->user_id(),
											"created_username"    => $this->auth->user_name(),
											"created_on"          => date('Y-m-d H:i:s', time()),
										);
										$this->audit_internal_auditor_detail_model->insert($data_auditor_detail);
									}
								}
							}
						}
					}
				}

				return true;
			}
			else
			{
				Template::set_message('Pelaksanaan Pengawasan telah gagal disimpan dikarenakan sudah tidak tersedia didalam perencanaan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan');
			}
		}
	}

	public function add_penugasan_pegawai()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat_bidang");
		$this->db->where("deleted", 0);
		$this->db->order_by("inspektorat_id");
		$bidang = $this->db->get()->result();
		Template::set('bidang', $bidang);

		$this->db->select("a.*, b.id as internal_auditor_id, c.nama as satuan_kerja, d.nama as tim_kerja", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.auditor_id AND b.deleted = 0 AND b.internal_id = '$internal_id'","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.inspektorat_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.inspektorat_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.users_id !=", 0);
		$this->db->where("a.nip !=", 0);
		$this->db->where("a.inspektorat_bidang_id !=", 0);
		$this->db->order_by("a.inspektorat_id", "ASC");
		$this->db->order_by("a.inspektorat_bidang_id", "DESC");
		$this->db->order_by("a.status_pegawai", "ASC");
		$this->db->order_by("a.golongan", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		Template::set('toolbar_title', 'Manage Pegawai Internal');
		Template::render();
	}

	public function get_sub_tipe()
	{
		$tipe_id = $this->input->post('tipe_id');
		$this->db->select('*');
		$this->db->from('z_parameter_pengawasan_tipe_sub');
		$this->db->where('tipe_id', $tipe_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		Template::set('data',$data);
		Template::render('ajax');
	}

	public function get_pelaksana_bidang()
	{
		$pelaksana_id = $this->input->post('pelaksana_id');
		$this->db->select('*');
		$this->db->from('z_parameter_pegawai_inspektorat_bidang');
		if ($pelaksana_id != 2) {
			$this->db->where('inspektorat_id', $pelaksana_id);
		}
		$this->db->where('deleted', 0);
		$this->db->where('id !=', 10);
		$data =  $this->db->get()->result();
		Template::set('data',$data);
		Template::render('ajax');
	}

	public function getlast_satker()
	{
		$auditee_id = $this->input->post('auditee_id');
		$this->db->select('a.auditee_id, b.nama as auditee_name, a.start_date, a.end_date');
		$this->db->from('z_audit_internal_plan a');
		$this->db->join('z_manajemen_auditee b','a.auditee_id = b.id','LEFT');
		$this->db->where('a.auditee_id', $auditee_id);
		$this->db->where('a.deleted', 0);
		$this->db->order_by('a.start_date','DESC');
		$this->db->limit(1);
		$row =  $this->db->get()->row();

		$data["nama_satker"] = $row->auditee_name;
		$data["tanggal"] = tanggal($row->start_date)." s.d ".tanggal($row->end_date);
		Template::set('data',$data);
		Template::render('ajax');
	}

	public function get_auditee()
	{
		$auditee_provinsi_id = $this->input->post('auditee_provinsi_id');
		$this->db->select('*');
		$this->db->from('z_manajemen_auditee');
		$this->db->where('provinsi_id', $auditee_provinsi_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		Template::set('data',$data);
		Template::render('ajax');
	}

	public function get_tujuan()
	{
		$tujuan_provinsi_id = $this->input->post('tujuan_provinsi_id');
		$this->db->select('*');
		$this->db->from('z_parameter_satker_tujuan');
		$this->db->where('provinsi_id', $tujuan_provinsi_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		Template::set('data',$data);
		Template::render('ajax');
	}

	public function get_kabkota()
	{
		$tujuan_provinsi_id = $this->input->post('tujuan_provinsi_id');
		$this->db->select('*');
		$this->db->from('z_parameter_satker_kabkota');
		$this->db->where('provinsi_id', $tujuan_provinsi_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		die(json_encode($data));
	}

	public function getgol_auditor()
	{
		$auditor_id = $this->input->post('auditor_id');
		$this->db->select('a.*, b.nama as inspektorat_nama');
		$this->db->from('z_manajemen_auditor a');
		$this->db->join('z_parameter_pegawai_inspektorat b','a.inspektorat_id = b.id','LEFT');
		$this->db->where('a.id', $auditor_id);
		$data =  $this->db->get()->row();
		die(json_encode($data->golongan_biaya));
	}

	public function getsbu_rinci()
	{
		$idtujuan   = $this->input->post('idtujuan');
		$golongan   = $this->input->post('golongan');
		$start_date = $this->input->post('start_date');
		$end_date   = $this->input->post('end_date');

		$awal         = new DateTime($start_date);
		$akhir        = new DateTime($end_date);
		$interval     = $awal->diff($akhir);
		$awal_akhir   = $interval->days + 1;

		$this->db->select('*');
		$this->db->from('z_parameter_satker_tujuan');
		$this->db->where('id', $idtujuan);
		$tujuan =  $this->db->get()->row();

		if($tujuan->lokasi == 'Pusat')
		{
			$this->db->select('count(*) as jumlah');
			$this->db->from('z_parameter_pengawasan_hari_libur');
			$this->db->where("tanggal BETWEEN '$start_date' AND '$end_date'");
			$harilibur =  $this->db->get()->row();
			$count_weekend = $harilibur->jumlah;
		}
		else
		{
			$count_weekend = 0;
		}

		$hari_kerja = $awal_akhir - $count_weekend;

		$this->db->distinct();
		$this->db->select("a.id as sbu_rinci_id, b.kode as sbu_kode, b.nama as sbu_nama, a.ammount as sbu_rinci_amount, b.status as sbu_status");
		$this->db->from("z_manajemen_sbu_rinci a");
		$this->db->join("z_manajemen_sbu b","a.sbu_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditee c","a.provinsi_id = c.provinsi_id","LEFT");
		$this->db->where("a.tujuan_id", $idtujuan);
		$this->db->where("a.golongan IN ('','".$golongan."')");
		$this->db->where("a.deleted",0);
		$this->db->where("a.ammount !=",0);
		$records =  $this->db->get()->result();

		$data = array ();
		foreach ($records as $row)
		{
			$data ["sbu_rinci"] [] = array (
				'sbu'		 => $row->sbu_kode,
				'sbu_nama'	 => $row->sbu_nama,
				'amount' 	 => $row->sbu_rinci_amount * 1,
				'status'	 => $row->sbu_status,
				'awal_akhir' => $hari_kerja
			);
		}

		die(json_encode($data));
	}

	public function get_list_perencanaan()
	{
		$tahun        = $this->input->post('tahun');
		$pelaksana_id = $this->input->post('pelaksana_id');
		$this->db->select('a.*, b.nama as bidang');
		$this->db->from('z_audit_internal_plan a');
		$this->db->join('z_parameter_pegawai_inspektorat_bidang b','a.pelaksana_bidang_id = b.id','LEFT');
		$this->db->where('a.deleted', 0);
		$this->db->where('a.status', 2);
		$this->db->where('a.revisi', 0);
		$this->db->where('a.tahun', $tahun);
		$this->db->where('a.pelaksana_id', $pelaksana_id);
		$data =  $this->db->get()->result();
		if (!$data) {
			$this->db->select('a.*, b.nama as bidang');
			$this->db->from('z_audit_internal_plan a');
			$this->db->join('z_parameter_pegawai_inspektorat_bidang b','a.pelaksana_bidang_id = b.id','LEFT');
			$this->db->where('a.deleted', 0);
			$this->db->where('a.status', 2);
			$this->db->where('a.revisi', 0);
			$this->db->where('a.tahun', $tahun);
			$data =  $this->db->get()->result();
		}
		die(json_encode($data));
	}

	public function get_surat_tugas()
	{
		$nomor_st = $this->input->post('nomor_st');
		$this->db->select('b.*');
		$this->db->from('z_audit_internal_surat_tugas a');
		$this->db->join('z_audit_internal b','a.internal_id = b.id AND b.deleted = 0');
		$this->db->like('nomor', $nomor_st);
		$hasil =  $this->db->get()->row();
		if ($hasil)
		{
			$result['data']       = $hasil;
			$result['status']     = 'success';
			$result['msg']        = 'Data penugasan telah ditemukan';
		}
		else
		{
			$result['data']       = null;
			$result['status']     = 'error';
			$result['msg']        = 'Data penugasan tidak ditemukan';
		}
		die(json_encode($result));
	}

	public function get_mapping_survey()
	{
		$tipe_id     = $this->input->post('tipe_id');
		$sub_tipe_id = $this->input->post('sub_tipe_id');

		if ($tipe_id == 1 || $tipe_id == 2 || $tipe_id == 3 || $tipe_id == 4) {
			$survey_pengawasan = 1;
		} else {
			if ($sub_tipe_id == 14 || $sub_tipe_id == 25 || $sub_tipe_id == 27) {
				$survey_pengawasan = 1;
			} else {
				$survey_pengawasan = 0;
			}
		}

		$result['survey'] = $survey_pengawasan;
		die(json_encode($result));
	}

	public function pelaksanaan_detail_modal()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as sub_tipe_pengawasan, c.nama as tipe_pengawasan, d.nama as unit_kerja, f.kode_tujuan as tujuan, g.nama as provinsi");
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe c","b.tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_tujuan f","a.tujuan_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi g","f.provinsi_id = g.id","LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$detail =  $this->db->get()->row();
		Template::set('detail',$detail);

		$this->db->select("COUNT(*) as jumlah_auditor");
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id",$id);
		$this->db->where("deleted",0);
		$this->db->group_by("internal_id");
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		$this->db->select("a.*, SUM(b.total) as jumlah_biaya, c.nama as auditor_nama, c.foto, d.posisi_name as posisi_nama, ", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_audit_internal_auditor_detail b","a.id = b.internal_auditor_id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi d","a.posisi_id = d.id","LEFT");
		$this->db->where("a.internal_id", $id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		// $this->db->order_by("d.posisi_sort");
		// $this->db->order_by("c.nama");
		$result_auditor = $this->db->get()->result();
		Template::set('result_auditor', $result_auditor);

		Template::set('id', $id);
		Template::set('toolbar_title','Detail Pelaksanaan Pengawasan');
		Template::render();
	}

	public function pelaksanaan_detail()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$tabs 		 = $this->input->get('tabs');

		//cek surat tugas
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_surat_tugas");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("status", 2);
		$this->db->where("lock", 1);
		$cek_surat_tugas = $this->db->get()->row();
		if(!$cek_surat_tugas)
		{
			Template::set_message('Surat tugas belum terbit / belum disetujui, tidak bisa melaksanakan pengawasan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
		}

		//cek dalnis
		$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($internal_id, 3);
		Template::set('cek_posisi_dalnis', $cek_posisi_dalnis);

		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		//cek intruksi KT
		$intruksi_kksar1 = $this->audit_internal_model->cek_intruksi_kksar($internal_id, $this->auth->user_id(), 1);
		Template::set('intruksi_kksar1', $intruksi_kksar1);

		//cek intruksi KT
		$intruksi_kksar3 = $this->audit_internal_model->cek_intruksi_kksar($internal_id, $this->auth->user_id(), 3);
		Template::set('intruksi_kksar3', $intruksi_kksar3);

		//cek intruksi KT
		$intruksi_obrik = $this->audit_internal_model->cek_intruksi_kksar($internal_id, $this->auth->user_id(), 4);
		Template::set('intruksi_obrik', $intruksi_obrik);

		//PKA
		$jumlah_pka_all = $this->audit_internal_model->jumlah_pka_all($internal_id);
		$jumlah_pka_done = $this->audit_internal_model->jumlah_pka_done($internal_id);
		Template::set('jumlah_pka_all', $jumlah_pka_all);
		Template::set('jumlah_pka_done', $jumlah_pka_done);

		//OBRIK
		$jumlah_obrik_all = $this->audit_internal_model->jumlah_obrik_all($internal_id);
		$jumlah_obrik_done = $this->audit_internal_model->jumlah_obrik_done($internal_id);
		Template::set('jumlah_obrik_all', $jumlah_obrik_all);
		Template::set('jumlah_obrik_done', $jumlah_obrik_done);

		//TAO
		$jumlah_tao_all = $this->audit_internal_model->jumlah_tao_all($internal_id);
		$jumlah_tao_done = $this->audit_internal_model->jumlah_tao_done($internal_id);
		Template::set('jumlah_tao_all', $jumlah_tao_all);
		Template::set('jumlah_tao_done', $jumlah_tao_done);

		//KKSAR1
		$jumlah_kksar1_all = $this->audit_internal_model->jumlah_kksar1_all($internal_id);
		$jumlah_kksar1_done = $this->audit_internal_model->jumlah_kksar1_done($internal_id);
		Template::set('jumlah_kksar1_all', $jumlah_kksar1_all);
		Template::set('jumlah_kksar1_done', $jumlah_kksar1_done);

		//KKSAR2
		// $jumlah_kksar2_all = $this->audit_internal_model->jumlah_kksar2_all($internal_id);
		// $jumlah_kksar2_done = $this->audit_internal_model->jumlah_kksar2_done($internal_id);
		// Template::set('jumlah_kksar2_all', $jumlah_kksar2_all);
		// Template::set('jumlah_kksar2_done', $jumlah_kksar2_done);

		//KKSAR3
		$jumlah_kksar3_all = $this->audit_internal_model->jumlah_kksar3_all($internal_id);
		$jumlah_kksar3_done = $this->audit_internal_model->jumlah_kksar3_done($internal_id);
		Template::set('jumlah_kksar3_all', $jumlah_kksar3_all);
		Template::set('jumlah_kksar3_done', $jumlah_kksar3_done);

		//Tanggapan
		$jumlah_tanggapan_all = $this->audit_internal_model->jumlah_tanggapan_all($internal_id);
		$jumlah_tanggapan_done = $this->audit_internal_model->jumlah_tanggapan_done($internal_id);
		Template::set('jumlah_tanggapan_all', $jumlah_tanggapan_all);
		Template::set('jumlah_tanggapan_done', $jumlah_tanggapan_done);

		//LHP Konsep
		$jumlah_lhp_konsep_all = $this->audit_internal_model->jumlah_lhp_konsep_all($internal_id);
		$jumlah_lhp_konsep_done = $this->audit_internal_model->jumlah_lhp_konsep_done($internal_id);
		Template::set('jumlah_lhp_konsep_all', $jumlah_lhp_konsep_all);
		Template::set('jumlah_lhp_konsep_done', $jumlah_lhp_konsep_done);

		//LHP Final
		$jumlah_lhp_final_all = $this->audit_internal_model->jumlah_lhp_final_all($internal_id);
		$jumlah_lhp_final_done = $this->audit_internal_model->jumlah_lhp_final_done($internal_id);
		Template::set('jumlah_lhp_final_all', $jumlah_lhp_final_all);
		Template::set('jumlah_lhp_final_done', $jumlah_lhp_final_done);

		$total_all = $jumlah_pka_all + $jumlah_obrik_all + $jumlah_tao_all + $jumlah_kksar1_all + $jumlah_kksar2_all + $jumlah_kksar3_all + $jumlah_tanggapan_all + $jumlah_lhp_konsep_all + $jumlah_lhp_final_all;
		$total_done = $jumlah_pka_done + $jumlah_obrik_done + $jumlah_tao_done + $jumlah_kksar1_done + $jumlah_kksar2_done + $jumlah_kksar3_done + $jumlah_tanggapan_done + $jumlah_lhp_konsep_done + $jumlah_lhp_final_done;
		$persentase = ($total_done / $total_all) * 100;
		Template::set('total_all', $total_all);
		Template::set('total_done', $total_done);
		Template::set('persentase', $persentase);

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.foto, b.nama as auditor_nama, b.gelar_depan, b.gelar_belakang, c.posisi_name", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("c.posisi_sort", "ASC");
		$result_team = $this->db->get()->result();
		Template::set('result_team', $result_team);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		//pka
		$this->db->select("a.*, b.nama as auditor_nama", false);
		$this->db->from("z_audit_internal_pka a");
		$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.id","DESC");
		$result_pka = $this->db->get()->result();
		Template::set('result_pka', $result_pka);

		//obrik
		$this->db->select("a.*, b.nama as auditor_nama, b.foto", false);
		$this->db->from("z_audit_internal_instruksi a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.kategori", 4);
		$this->db->where("a.deleted", 0);
		$result_instruksi4 = $this->db->get()->result();
		Template::set('result_instruksi4', $result_instruksi4);

		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_obrik a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.id","DESC");
		$result_obrik = $this->db->get()->result();
		Template::set('result_obrik', $result_obrik);

		$intruksi_obrik = $this->audit_internal_model->cek_intruksi_kksar($internal_id, $this->auth->user_id(), 4);
		Template::set('intruksi_obrik', $intruksi_obrik);

		//kka
		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_kka a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.id","DESC");
		$result_kka = $this->db->get()->result();
		Template::set('result_kka', $result_kka);

		//sebelum tanggapan
		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_kksar a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.kategori", 1);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.id","DESC");
		$result_kksar1 = $this->db->get()->result();
		Template::set('result_kksar1', $result_kksar1);

		$this->db->select("a.*, b.nama as auditor_nama, b.foto", false);
		$this->db->from("z_audit_internal_instruksi a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.kategori", 1);
		$this->db->where("a.deleted", 0);
		$result_instruksi = $this->db->get()->result();
		Template::set('result_instruksi', $result_instruksi);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_kksar_temuan a");
		$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("b.kategori", 1);
		$this->db->where("b.status", 11); // sudah acc inspektur
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->order_by("a.id","ASC");
		$result_temuan1 = $this->db->get()->result();
		Template::set('result_temuan1', $result_temuan1);

		//tanggapan
		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_kksar_tanggapan a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted",0);
		$this->db->order_by("a.id","DESC");
		$result_tanggapan = $this->db->get()->result();
		Template::set('result_tanggapan', $result_tanggapan);

		// $this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		// $this->db->from("z_audit_internal_kksar_rtl a");
		// $this->db->join("users b","a.created_by = b.id","LEFT");
		// $this->db->join("users c","a.modified_by = c.id","LEFT");
		// $this->db->join("z_audit_internal_kksar d","a.internal_kksar_id = d.id","LEFT");
		// $this->db->where("a.internal_id", $internal_id);
		// $this->db->where("d.kategori", 1);
		// $this->db->order_by("a.id","DESC");
		// $result_rtl1 = $this->db->get()->result();
		// Template::set('result_rtl1', $result_rtl1);

		// $this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		// $this->db->from("z_audit_internal_kksar_rtl a");
		// $this->db->join("users b","a.created_by = b.id","LEFT");
		// $this->db->join("users c","a.modified_by = c.id","LEFT");
		// $this->db->join("z_audit_internal_kksar d","a.internal_kksar_id = d.id","LEFT");
		// $this->db->where("a.internal_id", $internal_id);
		// $this->db->where("d.kategori", 2);
		// $this->db->order_by("a.id","DESC");
		// $result_rtl2 = $this->db->get()->result();
		// Template::set('result_rtl2', $result_rtl2);

		// $this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		// $this->db->from("z_audit_internal_kksar_rtl a");
		// $this->db->join("users b","a.created_by = b.id","LEFT");
		// $this->db->join("users c","a.modified_by = c.id","LEFT");
		// $this->db->join("z_audit_internal_kksar d","a.internal_kksar_id = d.id","LEFT");
		// $this->db->where("a.internal_id", $internal_id);
		// $this->db->where("d.kategori", 3);
		// $this->db->order_by("a.id","DESC");
		// $result_rtl3 = $this->db->get()->result();
		// Template::set('result_rtl3', $result_rtl3);

		//sesudah tanggapan
		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_kksar a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.kategori", 2);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.id","DESC");
		$result_kksar2 = $this->db->get()->result();
		Template::set('result_kksar2', $result_kksar2);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_kksar_temuan a");
		$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("b.kategori", 2);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->order_by("a.id","ASC");
		$result_temuan2 = $this->db->get()->result();
		Template::set('result_temuan2', $result_temuan2);

		//final setelah tanggapan
		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_kksar a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.kategori", 3);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.id","DESC");
		$result_kksar3 = $this->db->get()->result();
		Template::set('result_kksar3', $result_kksar3);

		$this->db->select("a.*, b.nama as auditor_nama, b.foto", false);
		$this->db->from("z_audit_internal_instruksi a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.kategori", 3);
		$this->db->where("a.deleted", 0);
		$result_instruksi3 = $this->db->get()->result();
		Template::set('result_instruksi3', $result_instruksi3);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_kksar_temuan a");
		$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("b.kategori", 3);
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->order_by("a.id","ASC");
		$result_temuan3 = $this->db->get()->result();
		Template::set('result_temuan3', $result_temuan3);

		//konsep lhp
		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lhp a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.kategori", "KONSEP");
		$this->db->order_by("a.id","DESC");
		$result_konsep_lhp = $this->db->get()->result();
		Template::set('result_konsep_lhp', $result_konsep_lhp);

		//final lhp
		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lhp a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.kategori", "FINAL");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.id","DESC");
		$result_lhp_final = $this->db->get()->result();
		Template::set('result_lhp_final', $result_lhp_final);

		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lampiran a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.kode", $internal_id);
		$this->db->where("a.kategori", "LAPORAN PENUGASAN");
		$this->db->order_by("a.created_on","DESC");
		$lampiran_laporan = $this->db->get()->result();
		Template::set('lampiran_laporan', $lampiran_laporan);

		$file_pendukung = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, 'FILE PENDUKUNG PENUGASAN');
		Template::set('file_pendukung',$file_pendukung);

		// if (trim($surat_tugas->nomor) == '213/IJ.2/KP.01.06/08/2024' || trim($surat_tugas->nomor) == '215/IJ.2/KP.01.06/08/2024' || trim($surat_tugas->nomor) == '158/IJ.3/KP.01.06/07/2023' || trim($surat_tugas->nomor) == '185/IJ.3/KP.01.06/07/2024' || trim($surat_tugas->nomor) == '17/IJ.4/KP.01.06/01/2024' || trim($surat_tugas->nomor) == '32/IJ.5/KP.01.06/01/2024') {
		// 	$akses_upload = true;
		// } else {
		// 	$akses_upload = true;
		// }
		if (trim($surat_tugas->nomor) == '315/IJ.2/KP.01.06/11/2024' || trim($surat_tugas->nomor) == '39/IJ.3/KP.01.06/02/2025' || trim($surat_tugas->nomor) == '293/IJ.3/KP.01.06/10/2024' || trim($surat_tugas->nomor) == '30/IJ.4/KP.01.06/02/2025 ' || trim($surat_tugas->nomor) == '32/IJ.4/KP.01.06/02/2025 ' || trim($surat_tugas->nomor) == '34/IJ.5/KP.01.06/02/2025') {
			$akses_upload = false;
		} else {
			$akses_upload = true;
		}
		Template::set('akses_upload', $akses_upload);

		Template::set('internal_id', $internal_id);
		Template::set('tabs', $tabs);
		Template::set('toolbar_title','Detail Pelaksanaan Pengawasan');
		Template::render('wide_simwas');
	}

	public function pelaksanaan_detail_pka()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$tipe 		 = base64_decode($this->uri->segment(5));

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_pka");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$this->db->where("revisi", 0);
		$pka = $this->db->get()->row();
		Template::set('pka', $pka);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tao");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_pka_id", $pka->id);
		$this->db->where("deleted", 0);
		$tao = $this->db->get()->result();
		Template::set('tao', $tao);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kka");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_pka_id", $pka->id);
		$this->db->where("deleted", 0);
		$procedure = $this->db->get()->result();
		Template::set('procedure', $procedure);

		if ($this->input->post('submit'))
		{
			$internal_id   = $this->input->post('internal_id');
			$tipe   	   = $this->input->post('tipe');
			$nomor 		   = $this->input->post('nomor');
			$tujuan 	   = $this->input->post('tujuan');
			$ruang_lingkup = $this->input->post('ruang_lingkup');

			$tao 		   = $this->input->post('tao');
			$fao           = $this->input->post('fao');
			$tao_id 	   = $this->input->post('tao_id');
			$kka_id 	   = $this->input->post('kka_id');
			$kka 		   = $this->input->post('kka');
			$auditor_id    = $this->input->post('auditor_id');
			$start_date    = $this->input->post('start_date');
			$end_date 	   = $this->input->post('end_date');
			$urutan 	   = $this->input->post('urutan');
			$jumlah_tao    = count($tao);
			$jumlah_kka    = count($kka);
			if ($jumlah_tao > 0)
			{
				$data = array(
					"internal_id"	=> $internal_id,
					"nomor"		    => $nomor,
					"tujuan"		=> $tujuan,
					"ruang_lingkup" => $ruang_lingkup,
					"tipe"    		=> $tipe,
				);
				$hasil = $this->audit_internal_pka_model->insert($data);

				for ($i=0; $i < $jumlah_tao; $i++)
				{
					$data_tao = array(
						"internal_id"		  => $internal_id,
						"internal_pka_id"	  => $hasil,
						"judul"	  			  => $tao[$i],
						"judul_fao"    		  => $fao[$i],
						"created_by"          => $this->auth->user_id(),
						"created_username"    => $this->auth->user_name(),
						"created_on"          => date('Y-m-d H:i:s', time()),
					);
					$hasil_tao = $this->audit_internal_tao_model->insert($data_tao);
					if ($jumlah_kka > 0)
					{
						for ($a=0; $a < $jumlah_kka; $a++)
						{
							if ($tao_id[$i] == $kka_id[$a])
							{
								$data_kka = array(
									"internal_id"		  => $internal_id,
									"internal_pka_id"	  => $hasil,
									"internal_tao_id"	  => $hasil_tao,
									"langkah_kerja"	      => $kka[$a],
									"auditor_id"	      => $auditor_id[$a],
									"start_date"	  	  => $start_date[$a],
									"end_date"	  	  	  => $end_date[$a],
									'urutan' 		      => $urutan[$a],
									"tipe"	  			  => $tipe,
									"created_by"          => $this->auth->user_id(),
									"created_username"    => $this->auth->user_name(),
									"created_on"          => date('Y-m-d H:i:s', time()),
								);
								$hasil_kka = $this->audit_internal_kka_model->insert($data_kka);
							}
						}
					}
				}

				if($hasil)
				{
					Template::set_message('Berhasil Menyimpan PKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($hasil));
				}
				else
				{
					Template::set_message('Gagal Menyimpan PKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
				}
			}
			else
			{
				Template::set_message('Data TAO belum diisi, silahkan lengkapi terlebih dahulu', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka/'.base64_encode($internal_id).'/'.base64_encode($tipe));
			}
		}

		if ($this->input->post('upload'))
		{
			$id     	 = $this->input->post('id');
			$tipe        = $this->input->post('tipe');
			$internal_id = $this->input->post('internal_id');
			$nomor 		 = $this->input->post('nomor');
			$keterangan  = $this->input->post('keterangan');

			$file					 = false;
			$config['upload_path']   = './uploads/lampiran/';
			$config['allowed_types'] = 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf';
			$config['max_size']      = 0;
			$new_name 				 = time().'_'.$_FILES["lampiran"]['name'];
			$config['file_name'] 	 = $new_name;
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
			}
			else
			{
				$nama_file = "0";
			}

			$data = array(
				"internal_id"      => $internal_id,
				"nomor"	   	       => $nomor,
				"tipe"             => $tipe,
				"file_pendukung"   => $nama_file,
				"keterangan"       => $keterangan,
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time()),
			);
			$hasil = $this->audit_internal_pka_model->insert($data);
			if ($hasil) {
				Template::set_message('PKA berhasil di upload', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($hasil));
			}
			else
			{
				Template::set_message('PKA gagal di upload', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
			}
		}

		$list_auditor[''] = 'Pilih Auditor';
		$query_auditor = $this->db->query("SELECT a.*, b.nama as auditor_nama, c.posisi_name FROM z_audit_internal_auditor a LEFT JOIN z_manajemen_auditor b ON a.auditor_id = b.id LEFT JOIN z_parameter_pengawasan_posisi c ON a.posisi_id = c.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' AND a.posisi_id = 4 ORDER BY b.nama")->result();
		foreach ($query_auditor as $row) { $list_auditor[$row->auditor_id] = $row->auditor_nama.' ('.$row->posisi_name.')'; }
		Template::set('list_auditor', $list_auditor);

		Template::set('internal_id', $internal_id);
		Template::set('tipe', $tipe);
		Template::set('toolbar_title','Form Tambah PKA Metode '.$tipe);
		Template::render('wide_simwas');
	}

	public function pelaksanaan_detail_pka_edit()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$pka_id  		 = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_pka");
		$this->db->where("id", $pka_id);
		$this->db->where("deleted", 0);
		$pka = $this->db->get()->row();
		Template::set('pka', $pka);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tao");
		$this->db->where("internal_pka_id", $pka_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$tao = $this->db->get()->result();
		Template::set('tao', $tao);

		if ($this->input->post('submit'))
		{
			$pka_id 			= $this->input->post('pka_id');
			$internal_id 		= $this->input->post('internal_id');
			$tipe 	 		    = $this->input->post('tipe');

			$nomor 		 		= $this->input->post('nomor');
			$tujuan 	 		= $this->input->post('tujuan');
			$ruang_lingkup 	 	= $this->input->post('ruang_lingkup');

			$tao 		   = $this->input->post('tao');
			$fao 	       = $this->input->post('fao');
			$tao_id 	   = $this->input->post('tao_id');
			$id_tao        = $this->input->post('id_tao');
			$kka_id 	   = $this->input->post('kka_id');
			$id_kka 	   = $this->input->post('id_kka');
			$kka 		   = $this->input->post('kka');
			$auditor_id    = $this->input->post('auditor_id');
			$start_date    = $this->input->post('start_date');
			$end_date 	   = $this->input->post('end_date');
			$urutan    	   = $this->input->post('urutan');
			$jumlah_tao    = count($tao);
			$jumlah_kka    = count($kka);
			if ($jumlah_tao > 0)
			{
				$data_pka = array(
					'nomor' 	        => $nomor,
					'tujuan' 	        => $tujuan,
					'ruang_lingkup'     => $ruang_lingkup,
					'modified_by' 	    => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on' 	    => date('Y-m-d H:i:s', time())
				);
				$this->db->where("id", $pka_id);
				$hasil = $this->db->update("z_audit_internal_pka", $data_pka);

				$data_delete_tao['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$this->db->where("internal_pka_id", $pka_id);
				$hapus_tao = $this->db->update("z_audit_internal_tao", $data_delete_tao);
				for ($i=0; $i < $jumlah_tao; $i++)
				{
					$data_tao = array(
						'internal_id' 		=> $internal_id,
						'internal_pka_id'   => $pka_id,
						'judul' 	        => $tao[$i],
						'judul_fao' 	    => $fao[$i],
					);

					if ($id_tao[$i] != '')
					{
						$data_tao['modified_by']       = $this->auth->user_id();
						$data_tao['modified_username'] = $this->auth->user_name();
						$data_tao['modified_on']       = date('Y-m-d H:i:s', time());
						$data_tao['deleted'] = 0;
						$this->db->where("id", $id_tao[$i]);
						$hasil_tao = $this->db->update("z_audit_internal_tao", $data_tao);
						$internal_tao_id = $id_tao[$i];
					}
					else
					{
						$data_tao['created_by']       = $this->auth->user_id();
						$data_tao['created_username'] = $this->auth->user_name();
						$data_tao['created_on']       = date('Y-m-d H:i:s', time());
						$hasil_tao = $this->audit_internal_tao_model->insert($data_tao);
						$internal_tao_id = $hasil_tao;
					}

					if ($jumlah_kka > 0)
					{
						$data_delete_kka['deleted'] = 1;
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_pka_id", $pka_id);
						$this->db->where("internal_tao_id", $id_tao[$i]);
						$hapus_kka = $this->db->update("z_audit_internal_kka", $data_delete_kka);
						for ($a=0; $a < $jumlah_kka; $a++)
						{
							if ($tao_id[$i] == $kka_id[$a])
							{
								$data_kka = array(
									'internal_id' 			   => $internal_id,
									'internal_pka_id' 	       => $pka_id,
									'internal_tao_id'		   => $internal_tao_id,
									'langkah_kerja' 		   => $kka[$a],
									'auditor_id' 		       => $auditor_id[$a],
									'start_date' 		       => $start_date[$a],
									'end_date' 		           => $end_date[$a],
									'urutan' 		           => $urutan[$a],
									'tipe' 		               => $tipe,
								);

								if ($id_kka[$a] != '')
								{
									$data_kka['modified_by']       = $this->auth->user_id();
									$data_kka['modified_username'] = $this->auth->user_name();
									$data_kka['modified_on']       = date('Y-m-d H:i:s', time());
									$data_kka['deleted'] = 0;
									$this->db->where("id", $id_kka[$a]);
									$hasil_kka = $this->db->update("z_audit_internal_kka", $data_kka);
								}
								else
								{
									$data_kka['created_by']       = $this->auth->user_id();
									$data_kka['created_username'] = $this->auth->user_name();
									$data_kka['created_on']       = date('Y-m-d H:i:s', time());
									$hasil_kka = $this->audit_internal_kka_model->insert($data_kka);
								}
							}
						}
					}
				}

				if($hasil)
				{
					Template::set_message('Berhasil Merubah PKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($pka_id));
				}
				else
				{
					Template::set_message('Gagal Merubah PKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($pka_id));
				}
			}
			else
			{
				Template::set_message('Data TAO belum diisi, silahkan lengkapi terlebih dahulu', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_edit/'.base64_encode($internal_id).'/'.base64_encode($pka_id));
			}
		}

		if ($this->input->post('upload'))
		{
			$id     	 = $this->input->post('pka_id');
			$tipe        = $this->input->post('tipe');
			$internal_id = $this->input->post('internal_id');
			$nomor 		 = $this->input->post('nomor');
			$keterangan  = $this->input->post('keterangan');

			$file					 = false;
			$config['upload_path']   = './uploads/lampiran/';
			$config['allowed_types'] = 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf';
			$config['max_size']      = 0;
			$new_name 				 = time().'_'.$_FILES["lampiran"]['name'];
			$config['file_name'] 	 = $new_name;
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
			}
			else
			{
				$nama_file = "0";
			}

			$data = array(
				"internal_id"       => $internal_id,
				"nomor"	   	        => $nomor,
				"tipe"              => $tipe,
				"keterangan"        => $keterangan,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);

			if ($nama_file != "0")
			{
				$data['file_pendukung'] = $nama_file;
			}
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_pka", $data);
			if ($hasil) {
				Template::set_message('PKA berhasil di ubah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($id));
			}
			else
			{
				Template::set_message('PKA gagal di ubah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
			}
		}

		$list_auditor[''] = 'Pilih Auditor';
		$query_auditor = $this->db->query("SELECT a.*, b.nama as auditor_nama, c.posisi_name FROM z_audit_internal_auditor a LEFT JOIN z_manajemen_auditor b ON a.auditor_id = b.id LEFT JOIN z_parameter_pengawasan_posisi c ON a.posisi_id = c.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' AND a.posisi_id = 4 ORDER BY b.nama")->result();
		foreach ($query_auditor as $row) { $list_auditor[$row->auditor_id] = $row->auditor_nama.' ('.$row->posisi_name.')'; }
		Template::set('list_auditor', $list_auditor);

		Template::set('internal_id', $internal_id);
		Template::set('pka_id', $pka_id);
		Template::set('toolbar_title','Form Ubah PKA');
		Template::render('wide_simwas');
	}

	// public function pelaksanaan_detail_pka()
	// {
	// 	$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
	// 	$internal_id = base64_decode($this->uri->segment(4));
	// 	$tipe 		 = base64_decode($this->uri->segment(5));

	// 	$this->db->select("a.*, b.nama as satker, d.nama as tipe_pengawasan", false);
	// 	$this->db->from("z_audit_internal a");
	// 	$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
	// 	$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
	// 	$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
	// 	$this->db->where("a.id", $internal_id);
	// 	$this->db->where("a.deleted", 0);
	// 	$header = $this->db->get()->row();
	// 	Template::set('header', $header);

	// 	$this->db->select("*", false);
	// 	$this->db->from("z_audit_internal_pka");
	// 	$this->db->where("internal_id", $internal_id);
	// 	$this->db->where("deleted", 0);
	// 	$this->db->where("revisi", 0);
	// 	$pka = $this->db->get()->row();
	// 	Template::set('pka', $pka);

	// 	$this->db->select("*", false);
	// 	$this->db->from("z_audit_internal_tao");
	// 	$this->db->where("internal_id", $internal_id);
	// 	$this->db->where("internal_pka_id", $pka->id);
	// 	$this->db->where("deleted", 0);
	// 	$tao = $this->db->get()->result();
	// 	Template::set('tao', $tao);

	// 	$this->db->select("*", false);
	// 	$this->db->from("z_audit_internal_kka");
	// 	$this->db->where("internal_id", $internal_id);
	// 	$this->db->where("internal_pka_id", $pka->id);
	// 	$this->db->where("deleted", 0);
	// 	$procedure = $this->db->get()->result();
	// 	Template::set('procedure', $procedure);

	// 	if ($this->input->post('submit'))
	// 	{
	// 		$id   		   = $this->input->post('id');
	// 		$tao_id   	   = $this->input->post('tao_id');
	// 		$internal_id   = $this->input->post('internal_id');
	// 		$tipe   	   = $this->input->post('tipe');
	// 		$nomor 		   = $this->input->post('nomor');
	// 		$tujuan 	   = $this->input->post('tujuan');
	// 		$ruang_lingkup = $this->input->post('ruang_lingkup');
	// 		$deskripsi_tao = $this->input->post('deskripsi_tao');
	// 		$fao           = $this->input->post('fao');

	// 		if ($tipe == 'input')
	// 		{
	// 			$data = array(
	// 				"internal_id"	=> $internal_id,
	// 				"nomor"		    => $nomor,
	// 				"tujuan"		=> $tujuan,
	// 				"ruang_lingkup" => $ruang_lingkup,
	// 				"fao"    		=> $fao,
	// 				"tipe"    		=> 'INPUT',
	// 			);

	// 			if ($id != '')
	// 			{
	// 				$data['modified_by']       = $this->auth->user_id();
	// 				$data['modified_username'] = $this->auth->user_name();
	// 				$data['modified_on']       = date('Y-m-d H:i:s', time());
	// 				$this->db->where("id", $id);
	// 				$hasil = $this->db->update("z_audit_internal_pka", $data);
	// 				if ($hasil)
	// 				{
	// 					if (count($deskripsi_tao) > 0)
	// 					{
	// 						$data_tao_delete['deleted'] = 1;
	// 						$this->db->where("internal_id", $internal_id);
	// 						$this->db->where("internal_pka_id", $id);
	// 						$hapus = $this->db->update("z_audit_internal_tao", $data_tao_delete);
	// 						if ($hapus)
	// 						{
	// 							for ($i=0; $i < count($deskripsi_tao); $i++)
	// 							{
	// 								if ($tao_id[$i] != '')
	// 								{
	// 									$data_tao = array(
	// 										"judul"	  			   => $deskripsi_tao[$i],
	// 										"deleted"	  		   => 0,
	// 										"modified_by"          => $this->auth->user_id(),
	// 										"modified_username"    => $this->auth->user_name(),
	// 										"modified_on"          => date('Y-m-d H:i:s', time()),
	// 									);
	// 									$this->db->where("id", $tao_id[$i]);
	// 									$this->db->update("z_audit_internal_tao", $data_tao);
	// 								}
	// 								else
	// 								{
	// 									$data_tao = array(
	// 										"internal_id"		  => $internal_id,
	// 										"internal_pka_id"	  => $id,
	// 										"judul"	  			  => $deskripsi_tao[$i],
	// 										"created_by"          => $this->auth->user_id(),
	// 										"created_username"    => $this->auth->user_name(),
	// 										"created_on"          => date('Y-m-d H:i:s', time()),
	// 									);
	// 									$this->audit_internal_tao_model->insert($data_tao);
	// 								}
	// 							}
	// 						}
	// 					}

	// 					Template::set_message('Berhasil Merubah PKA', 'success');
	// 					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka/'.base64_encode($internal_id).'/'.base64_encode($tipe));
	// 				}
	// 				else
	// 				{
	// 					Template::set_message('Gagal Merubah PKA', 'error');
	// 					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka/'.base64_encode($internal_id).'/'.base64_encode($tipe));
	// 				}
	// 			}
	// 			else
	// 			{
	// 				$data['created_by']       = $this->auth->user_id();
	// 				$data['created_username'] = $this->auth->user_name();
	// 				$data['created_on']       = date('Y-m-d H:i:s', time());
	// 				$hasil = $this->audit_internal_pka_model->insert($data);
	// 				if ($hasil)
	// 				{
	// 					if (count($deskripsi_tao) > 0)
	// 					{
	// 						for ($i=0; $i < count($deskripsi_tao); $i++)
	// 						{
	// 							$data_tao[] = array(
	// 								"internal_id"		  => $internal_id,
	// 								"internal_pka_id"	  => $hasil,
	// 								"judul"	  			  => $deskripsi_tao[$i],
	// 								"created_by"          => $this->auth->user_id(),
	// 								"created_username"    => $this->auth->user_name(),
	// 								"created_on"          => date('Y-m-d H:i:s', time()),
	// 							);
	// 						}
	// 						$this->audit_internal_tao_model->insert_batch($data_tao);
	// 					}

	// 					Template::set_message('Berhasil Menyimpan PKA', 'success');
	// 					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka/'.base64_encode($internal_id).'/'.base64_encode($tipe));
	// 				}
	// 				else
	// 				{
	// 					Template::set_message('Gagal Menyimpan PKA', 'error');
	// 					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka/'.base64_encode($internal_id).'/'.base64_encode($tipe));
	// 				}
	// 			}
	// 		}
	// 		else
	// 		{
	// 			$data = array(
	// 				"internal_id"	 => $internal_id,
	// 				"nomor"			 => $nomor,
	// 				"file_pendukung" => $file_pendukung,
	// 				"tipe"    		 => 'UPLOAD',
	// 			);
	// 		}
	// 	}

	// 	if ($this->input->post('submit_kka'))
	// 	{
	// 		$internal_pka_id = $this->input->post('id');
	// 		$internal_tao_id = $this->input->post('internal_tao_id');
	// 		$kka_id   	   = $this->input->post('kka_id');
	// 		$internal_id   = $this->input->post('internal_id');
	// 		$tipe   	   = $this->input->post('tipe');
	// 		$langkah_kerja = $this->input->post('langkah_kerja');
	// 		$auditor_id    = $this->input->post('auditor_id');
	// 		$waktu   	   = $this->input->post('waktu');
	// 		if (count($langkah_kerja) > 0)
	// 		{
	// 			for ($i=0; $i < count($langkah_kerja); $i++)
	// 			{
	// 				$data[] = array(
	// 					"internal_id"		  => $internal_id,
	// 					"internal_pka_id"	  => $internal_pka_id,
	// 					"internal_tao_id"	  => $internal_tao_id[$i],
	// 					"langkah_kerja"	      => $langkah_kerja[$i],
	// 					"auditor_id"	      => $auditor_id[$i],
	// 					"waktu"	  			  => $waktu[$i],
	// 					"tipe"	  			  => 'INPUT',
	// 					"created_by"          => $this->auth->user_id(),
	// 					"created_username"    => $this->auth->user_name(),
	// 					"created_on"          => date('Y-m-d H:i:s', time()),
	// 				);
	// 			}
	// 			$hasil = $this->audit_internal_kka_model->insert_batch($data);
	// 		}

	// 		if ($hasil)
	// 		{
	// 			Template::set_message('Berhasil Menyimpan Langkah Kerja', 'success');
	// 			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka/'.base64_encode($internal_id).'/'.base64_encode($tipe));
	// 		}
	// 		else
	// 		{
	// 			Template::set_message('Gagal Merubah Langkah Kerja', 'error');
	// 			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka/'.base64_encode($internal_id).'/'.base64_encode($tipe));
	// 		}
	// 	}

	// 	if ($this->input->post('update_kka'))
	// 	{
	// 		$internal_pka_id = $this->input->post('id');
	// 		$internal_tao_id = $this->input->post('internal_tao_id');
	// 		$kka_id   	   = $this->input->post('kka_id');
	// 		$internal_id   = $this->input->post('internal_id');
	// 		$tipe   	   = $this->input->post('tipe');
	// 		$langkah_kerja = $this->input->post('langkah_kerja');
	// 		$auditor_id    = $this->input->post('auditor_id');
	// 		$waktu   	   = $this->input->post('waktu');
	// 		if (count($internal_tao_id) > 0)
	// 		{
	// 			$data_kka_delete['deleted'] = 1;
	// 			$this->db->where("internal_id", $internal_id);
	// 			$this->db->where("internal_pka_id", $internal_pka_id);
	// 			$hapus = $this->db->update("z_audit_internal_kka", $data_kka_delete);
	// 			if ($hapus)
	// 			{
	// 				for ($i=0; $i < count($internal_tao_id); $i++)
	// 				{
	// 					if ($kka_id[$i] != '')
	// 					{
	// 						$data = array(
	// 							"internal_tao_id"	   => $internal_tao_id[$i],
	// 							"langkah_kerja"	 	   => $langkah_kerja[$i],
	// 							"waktu"	  			   => $waktu[$i],
	// 							"auditor_id"	  	   => $auditor_id[$i],
	// 							"deleted"	  		   => 0,
	// 							"modified_by"          => $this->auth->user_id(),
	// 							"modified_username"    => $this->auth->user_name(),
	// 							"modified_on"          => date('Y-m-d H:i:s', time()),
	// 						);
	// 						$this->db->where("id", $kka_id[$i]);
	// 						$hasil = $this->db->update("z_audit_internal_kka", $data);
	// 					}
	// 					else
	// 					{
	// 						$data = array(
	// 							"internal_id"		  => $internal_id,
	// 							"internal_pka_id"	  => $internal_pka_id,
	// 							"internal_tao_id"	  => $internal_tao_id[$i],
	// 							"langkah_kerja"	      => $langkah_kerja[$i],
	// 							"auditor_id"	      => $auditor_id[$i],
	// 							"waktu"	  			  => $waktu[$i],
	// 							"tipe"	  			  => 'INPUT',
	// 							"created_by"          => $this->auth->user_id(),
	// 							"created_username"    => $this->auth->user_name(),
	// 							"created_on"          => date('Y-m-d H:i:s', time()),
	// 						);
	// 						$hasil = $this->audit_internal_kka_model->insert($data);
	// 					}
	// 				}
	// 			}
	// 		}

	// 		if ($hasil)
	// 		{
	// 			Template::set_message('Berhasil Merubah Langkah Kerja', 'success');
	// 			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka/'.base64_encode($internal_id).'/'.base64_encode($tipe));
	// 		}
	// 		else
	// 		{
	// 			Template::set_message('Gagal Merubah Langkah Kerja', 'error');
	// 			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka/'.base64_encode($internal_id).'/'.base64_encode($tipe));
	// 		}
	// 	}

	// 	$list_auditor[''] = 'Pilih Auditor';
	// 	$query_auditor = $this->db->query("SELECT a.*, b.nama as auditor_nama, c.posisi_name FROM z_audit_internal_auditor a LEFT JOIN z_manajemen_auditor b ON a.auditor_id = b.id LEFT JOIN z_parameter_pengawasan_posisi c ON a.posisi_id = c.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' ORDER BY b.nama")->result();
	// 	foreach ($query_auditor as $row) { $list_auditor[$row->auditor_id] = $row->auditor_nama.' ('.$row->posisi_name.')'; }
	// 	Template::set('list_auditor', $list_auditor);

	// 	Template::set('internal_id', $internal_id);
	// 	Template::set('tipe', $tipe);
	// 	Template::set('toolbar_title','Form Tambah PKA Metode '.$tipe);
	// 	Template::render('wide_simwas');
	// }

	public function pelaksanaan_detail_pka_manage()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$tipe 	= base64_decode($this->uri->segment(4));
		$pka_id = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_pka");
		$this->db->where("id", $pka_id);
		$pka = $this->db->get()->row();
		Template::set('pka', $pka);
		if (!$pka)
		{
			Template::set_message('PKA tidak tersedia atau sudah dihapus', 'error');
			Template::redirect($this->module_path);
		}

		if ($tipe == 'lihat')
		{
			$toolbar_title = 'Rincian PKA '.$pka->nomor;
		}
		else if ($tipe == 'manage')
		{
			$toolbar_title = 'Manage PKA '.$pka->nomor;
		}
		else if ($tipe == 'approval')
		{
			$toolbar_title = 'Approval PKA '.$pka->nomor;
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tao");
		$this->db->where("internal_id", $pka->internal_id);
		$this->db->where("internal_pka_id", $pka->id);
		$this->db->where("deleted", 0);
		$tao = $this->db->get()->result();
		Template::set('tao', $tao);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kka");
		$this->db->where("internal_id", $pka->internal_id);
		$this->db->where("internal_pka_id", $pka->id);
		$this->db->where("deleted", 0);
		$procedure = $this->db->get()->result();
		Template::set('procedure', $procedure);

		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($pka->internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		//cek daltu
		$cek_posisi_daltu = $this->audit_internal_model->cek_posisi($pka->internal_id, 2);
		Template::set('cek_posisi_daltu', $cek_posisi_daltu);

		//cek dalnis
		$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($pka->internal_id, 3);
		Template::set('cek_posisi_dalnis', $cek_posisi_dalnis);

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $pka->internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $pka->internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lampiran a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.kode", $pka_id);
		$this->db->where("a.kategori", "PKA KOREKSI");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on","DESC");
		$lampiran_koreksi = $this->db->get()->result();
		Template::set('lampiran_koreksi', $lampiran_koreksi);

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", "PENGAJUAN PKA");
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $pka->internal_id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("a.tentang", "PENGAJUAN PKA");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $pka->internal_id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		if ($this->input->post('ajukan'))
		{
			$this->save_pengajuan_pka(1);
		}

		if ($this->input->post('ajukan_dalnis'))
		{
			$this->save_pengajuan_pka(2);
		}

		if ($this->input->post('tolak_dalnis'))
		{
			$this->save_pengajuan_pka(3);
		}

		if ($this->input->post('terima_daltu'))
		{
			$this->save_pengajuan_pka(4);
		}

		if ($this->input->post('tolak_daltu'))
		{
			$this->save_pengajuan_pka(5);
		}

		Template::set('tipe', $tipe);
		Template::set('pka_id', $pka_id);
		Template::set('internal_id', $pka->internal_id);
		Template::set('toolbar_title', $toolbar_title);
		Template::render('wide_simwas');
	}

	public function pelaksanaan_detail_pka_cetak()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	 = base64_decode($this->uri->segment(4));
		$internal_pka_id = base64_decode($this->uri->segment(5));
		Template::set('internal_id', $internal_id);
		Template::set('internal_pka_id', $internal_pka_id);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_pka");
		$this->db->where("id", $internal_pka_id);
		$pka = $this->db->get()->row();
		Template::set('pka', $pka);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tao");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_pka_id", $internal_pka_id);
		$this->db->where("deleted", 0);
		$tao = $this->db->get()->result();
		Template::set('tao', $tao);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kka");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_pka_id", $internal_pka_id);
		$this->db->where("deleted", 0);
		$procedure = $this->db->get()->result();
		Template::set('procedure', $procedure);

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

		$fileName = 'laporan_pka.doc';
		header('Content-Type: application/vnd.ms-word');
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0');
		Template::render('print_layout');
	}

	public function save_pengajuan_pka($status)
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		$pka_id 	 = $this->input->post('pka_id');
		$ketua_tim 	 = $this->input->post('ketua_tim');
		$tipe 	 	 = $this->input->post('tipe');
		$komentar 	 = $this->input->post('komentar');
		$data = array(
			'status'        	=> $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $pka_id);
		$hasil = $this->db->update("z_audit_internal_pka", $data);
		if ($hasil)
		{
			if ($status == 1)
			{
				//cek dalnis
				$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($internal_id, 3);
				if ($cek_posisi_dalnis)
				{
					//pengendali teknis
					$receiver = 3;
					$subject = 'Pengajuan PKA Ketua Tim';
					$isi = 'Pengajuan PKA berhasil diajukan ke Pengendali Teknis';
					$success = 'PKA telah berhasil diajukan ke Pengendali Teknis';
					$error = 'PKA telah Gagal Diajukan Ke Pengendali Teknis';
				}
				else
				{
					//pengendali teknis
					$receiver = 2;
					$subject = 'Pengajuan PKA Ketua Tim';
					$isi = 'Pengajuan PKA berhasil diajukan ke Pengendali Mutu';
					$success = 'PKA telah berhasil diajukan ke Pengendali Mutu';
					$error = 'PKA telah Gagal Diajukan Ke Pengendali Mutu';
				}
			}
			else if ($status == 2)
			{
				//pengendali mutu
				$receiver = 2;
				$subject = 'Pengajuan PKA Pengendali Teknis';
				$isi = 'Pengajuan PKA berhasil diajukan ke Pengendali Mutu';
				$success = 'PKA telah berhasil diajukan ke Pengendali Mutu';
				$error = 'PKA telah gagal diajukan ke Pengendali Mutu';
			}
			else if ($status == 3)
			{
				//pengendali mutu
				$receiver = 2;
				$subject = 'Penolakan PKA Pengendali Teknis';
				$isi = 'Pengajuan PKA telah ditolak oleh Pengendali Mutu';
				$success = 'PKA telah berhasil ditolak';
				$error = 'PKA telah gagal ditolak';
			}
			else if ($status == 4)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penerimaan PKA Pengendali Mutu';
				$isi = 'Pengajuan PKA berhasil disetujui';
				$success = 'PKA telah berhasil disetujui';
				$error = 'PKA telah gagal disetujui';
			}
			else if ($status == 5)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penolakan PKA Pengendali Mutu';
				$isi = 'Penolakan PKA Pengendali Mutu';
				$success = 'PKA telah berhasil ditolak';
				$error = 'PKA telah gagal ditolak';
			}

			$this->db->select("a.*, b.users_id", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->where("a.internal_id", $internal_id);
			$this->db->where("a.posisi_id", $receiver);
			$cek_user = $this->db->get()->row();

			if ($status == 4 || $status == 5)
			{
				$users_id = $ketua_tim;
			}
			else
			{
				$users_id = $cek_user->users_id;
			}

			$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode($tipe).'/'.base64_encode($pka_id);

			if ($komentar != '')
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('PENGAJUAN PKA'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($komentar), base64_encode($url));
			}
			else
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('PENGAJUAN PKA'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($isi), base64_encode($url));
			}
			Template::set_message($success, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
		}
		else
		{
			Template::set_message($error, 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
		}
	}

	public function pelaksanaan_detail_pka_revisi()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$internal_pka_id = base64_decode($this->uri->segment(5));
		$tipe 			 = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_pka");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_pka_id);
		$pka = $this->db->get()->row();
		if ($pka)
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_pka");
			$this->db->where("deleted", 0);
			$this->db->where("internal_id", $internal_id);
			$pka_awal = $this->db->get()->row();

			$data_pka['revisi']       	   = 1;
			$data_pka['modified_by']       = $this->auth->user_id();
			$data_pka['modified_username'] = $this->auth->user_name();
			$data_pka['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $internal_pka_id);
			$hasil_revisi = $this->db->update("z_audit_internal_pka", $data_pka);
			if ($hasil_revisi)
			{
				$this->db->select("COUNT(id) as jumlah_revisi", false);
				$this->db->from("z_audit_internal_pka");
				$this->db->where("deleted", 0);
				$this->db->where("revisi", 1);
				$this->db->where("internal_id", $internal_id);
				$result_revisi = $this->db->get()->row();
				if ($result_revisi)
				{
					$penomoran_revisi = 'REV-'.$result_revisi->jumlah_revisi;
				}
				else
				{
					$penomoran_revisi = 'REV';
				}
			}
			else
			{
				$penomoran_revisi = 'REV';
			}

			if ($tipe == 'INPUT')
			{
				$data = array(
					"internal_id"	   => $internal_id,
					"nomor"		       => $pka_awal->nomor.'/'.$penomoran_revisi,
					"tujuan"		   => $pka->tujuan,
					"ruang_lingkup"    => $pka->ruang_lingkup,
					"fao"    		   => $pka->fao,
					"tipe"    		   => $pka->tipe,
					"created_by"       => $this->auth->user_id(),
					"created_username" => $this->auth->user_name(),
					"created_on"       => date('Y-m-d H:i:s', time()),
				);
				$hasil = $this->audit_internal_pka_model->insert($data);
				if ($hasil)
				{
					$this->db->select("*", false);
					$this->db->from("z_audit_internal_tao");
					$this->db->where("internal_id", $internal_id);
					$this->db->where("internal_pka_id", $internal_pka_id);
					$this->db->where("deleted", 0);
					$tao = $this->db->get()->result_array();
					if (count($tao) > 0)
					{
						for ($i=0; $i < count($tao); $i++)
						{
							$data_tao = array(
								"internal_id"		  => $internal_id,
								"internal_pka_id"	  => $hasil,
								"judul"	  			  => $tao[$i]['judul'],
								"judul_fao"	  		  => $tao[$i]['judul_fao'],
								"kesimpulan"	  	  => $tao[$i]['kesimpulan'],
								"created_by"          => $this->auth->user_id(),
								"created_username"    => $this->auth->user_name(),
								"created_on"          => date('Y-m-d H:i:s', time()),
							);
							$hasil_tao = $this->audit_internal_tao_model->insert($data_tao);
							if ($hasil_tao)
							{
								$this->db->select("*", false);
								$this->db->from("z_audit_internal_kka");
								$this->db->where("internal_id", $internal_id);
								$this->db->where("internal_pka_id", $internal_pka_id);
								$this->db->where("internal_tao_id", $tao[$i]['id']);
								$this->db->where("deleted", 0);
								$procedure = $this->db->get()->result_array();
								if (count($procedure) > 0)
								{
									for ($a=0; $a < count($procedure); $a++)
									{
										$data_kka = array(
											"internal_id"		  => $internal_id,
											"internal_pka_id"	  => $hasil,
											"internal_tao_id"	  => $hasil_tao,
											"langkah_kerja"	      => $procedure[$a]['langkah_kerja'],
											"langkah_jawaban"	  => $procedure[$a]['langkah_jawaban'],
											"auditor_id"	      => $procedure[$a]['auditor_id'],
											"start_date"	  	  => $procedure[$a]['start_date'],
											"end_date"	  	      => $procedure[$a]['end_date'],
											"status"	  		  => $procedure[$a]['status'],
											"file_pendukung"	  => $procedure[$a]['file_pendukung'],
											"urutan"	  		  => $procedure[$a]['urutan'],
											"tipe"	  			  => $tipe,
											"created_by"          => $this->auth->user_id(),
											"created_username"    => $this->auth->user_name(),
											"created_on"          => date('Y-m-d H:i:s', time()),
										);
										$hasil_kka = $this->audit_internal_kka_model->insert($data_kka);
									}
								}
							}
						}
					}

					$this->db->select("a.*, b.users_id", false);
					$this->db->from("z_audit_internal_auditor a");
					$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
					$this->db->where("a.internal_id", $internal_id);
					$this->db->where("a.posisi_id", 1);
					$cek_user = $this->db->get()->row();
					$users_id = $cek_user->users_id;

					Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('PENGAJUAN PKA'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode('Revisi PKA'), base64_encode('PKA Telah Direvisi'), base64_encode($url));

					Template::set_message('Berhasil Menyimpan Revisi PKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_edit/'.base64_encode($internal_id).'/'.base64_encode($hasil));
				}
				else
				{
					Template::set_message('Gagal Menyimpan Revisi PKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
				}
			}
			else
			{
				$data = array(
					"internal_id"      => $internal_id,
					"nomor"		       => $pka_awal->nomor.'/'.$penomoran_revisi,
					"tipe"             => $pka->tipe,
					"keterangan"       => $pka->keterangan,
					"file_pendukung"   => $pka->file_pendukung,
					"created_by"       => $this->auth->user_id(),
					"created_username" => $this->auth->user_name(),
					"created_on"       => date('Y-m-d H:i:s', time()),
				);
				$hasil = $this->audit_internal_pka_model->insert($data);
				if ($hasil)
				{
					$this->db->select("a.*, b.users_id", false);
					$this->db->from("z_audit_internal_auditor a");
					$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
					$this->db->where("a.internal_id", $internal_id);
					$this->db->where("a.posisi_id", 1);
					$cek_user = $this->db->get()->row();
					$users_id = $cek_user->users_id;

					Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('PENGAJUAN PKA'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode('Revisi PKA'), base64_encode('PKA Telah Direvisi'), base64_encode($url));

					Template::set_message('Berhasil Menyimpan Revisi PKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_edit/'.base64_encode($internal_id).'/'.base64_encode($hasil));
				}
				else
				{
					Template::set_message('Gagal Menyimpan Revisi PKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
				}
			}
		}
		else
		{
			Template::set_message('Ada Kesalahan, Gagal Menyimpan Revisi PKA', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
		}
	}

	public function pelaksanaan_detail_pka_upload_koreksi()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$internal_pka_id = base64_decode($this->uri->segment(5));
		$lampiran_id  	   = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$internal_id	   = $this->input->post('internal_id');
			$internal_pka_id   = $this->input->post('internal_pka_id');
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
				'kode' 		  => $internal_pka_id,
				'internal_id' => $internal_id,
				'kategori' 	  => 'PKA KOREKSI',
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
					Template::set_message('Berhasil Merubah Dokumen Koreksi PKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
				}
				else
				{
					Template::set_message('Gagal Merubah Dokumen Koreksi PKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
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
					Template::set_message('Berhasil Menambahkan Dokumen Koreksi PKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
				}
				else
				{
					Template::set_message('Gagal Menambahkan Dokumen Koreksi PKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
				}
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_pka_id', $internal_pka_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title','Upload File Koreksi PKA');
		Template::render();
	}

	public function pelaksanaan_detail_pka_hapus_koreksi()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$internal_pka_id = base64_decode($this->uri->segment(5));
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
				Template::set_message('Lampiran koreksi berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
			}
			else
			{
				Template::set_message('Lampiran koreksi gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
			}
		}
		else
		{
			Template::set_message('Lampiran koreksi tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
		}
	}

	public function pelaksanaan_detail_obrik()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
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

		if ($this->input->post('submit'))
		{
			$id   			 = $this->input->post('id');
			$obrik_id   	 = $this->input->post('obrik_id');
			$internal_id  	 = $this->input->post('internal_id');
			$satker_id   	 = $this->input->post('satker_id');
			$jalan   		 = $this->input->post('jalan');
			$desa   		 = $this->input->post('desa');
			$kelurahan   	 = $this->input->post('kelurahan');
			$kecamatan   	 = $this->input->post('kecamatan');
			$kode_pos   	 = $this->input->post('kode_pos');
			$kab_kota   	 = $this->input->post('kab_kota');
			$telepon   		 = $this->input->post('telepon');
			$fax   			 = $this->input->post('fax');
			$email   		 = $this->input->post('email');
			$nama   		 = $this->input->post('nama');
			$nip   			 = $this->input->post('nip');
			$kpa   			 = $this->input->post('kpa');
			$ppk   			 = $this->input->post('ppk');
			$ppspm   		 = $this->input->post('ppspm');
			$bendahara   	 = $this->input->post('bendahara');
			$staf   		 = $this->input->post('staf');
			$data_umum_lainnya = $this->input->post('data_umum_lainnya');

			$lainnya_id   	 = $this->input->post('lainnya_id');
			$jabatan_lainnya = $this->input->post('jabatan_lainnya');
			$nip_lainnya     = $this->input->post('nip_lainnya');
			$nama_lainnya    = $this->input->post('nama_lainnya');

			$jumlah_obrik   = count($satker_id);
			$jumlah_lainnya = count($nama_lainnya);
			if ($jumlah_obrik > 0)
			{
				$pengkodean   = 'POBRIK';
				$noobrik      = $this->audit_internal_obrik_model->ambilnomor($pengkodean);
				$no_obrik     = $noobrik;
				$update_obrik = $no_obrik + 1;
				$nomor   	  = $pengkodean.'/'.date('m').'/'.date('Y').'/'.$no_obrik;
				$this->audit_internal_obrik_model->updatenomor($pengkodean, $update_obrik);

				//cek posisi auditor
				$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
				if ($posisi_auditor == 1)
				{
					$status = 2;
				}
				else
				{
					$status = 0;
				}

				$data = array(
					"internal_id"	   => $internal_id,
					"nomor"		       => $nomor,
					"status"		   => $status,
					"revisi"		   => 0,
					"created_by"       => $this->auth->user_id(),
					"created_username" => $this->auth->user_name(),
					"created_on"       => date('Y-m-d H:i:s', time()),
				);
				$hasil = $this->audit_internal_obrik_model->insert($data);

				for ($i=0; $i < $jumlah_obrik; $i++)
				{
					$data_obrik = array(
						"internal_id"	    => $internal_id,
						"internal_obrik_id" => $hasil,
						"satker_id"	  		=> $satker_id[$i],
						"jalan"	  		    => $jalan[$i],
						"desa"	  		    => $desa[$i],
						"kelurahan"	  		=> $kelurahan[$i],
						"kecamatan"	  		=> $kecamatan[$i],
						"kode_pos"	  		=> $kode_pos[$i],
						"kab_kota"	  		=> $kab_kota[$i],
						"telepon"	  		=> $telepon[$i],
						"fax"	  		    => $fax[$i],
						"email"	  		    => $email[$i],
						"nama"	  		    => $nama[$i],
						"nip"	  		    => $nip[$i],
						"kpa"	  		    => $kpa[$i],
						"ppk"	  		    => $ppk[$i],
						"ppspm"	  		    => $ppspm[$i],
						"bendahara"	  		=> $bendahara[$i],
						"staf"	  		  	=> $staf[$i],
						"data_umum_lainnya"	=> $data_umum_lainnya[$i],
						"created_by"        => $this->auth->user_id(),
						"created_username"  => $this->auth->user_name(),
						"created_on"        => date('Y-m-d H:i:s', time()),
					);
					$hasil_obrik = $this->audit_internal_obrik_detail_model->insert($data_obrik);
					if ($jumlah_lainnya > 0)
					{
						for ($a=0; $a < $jumlah_lainnya; $a++)
						{
							if ($obrik_id[$i] == $lainnya_id[$a])
							{
								$data_lainnya = array(
									"internal_id"		  	   => $internal_id,
									"internal_obrik_id"	  	   => $hasil,
									"internal_obrik_detail_id" => $hasil_obrik,
									"jabatan"	      		   => $jabatan_lainnya[$a],
									"nama"	             	   => $nama_lainnya[$a],
									"nip"	  			  	   => $nip_lainnya[$a],
									"created_by"          	   => $this->auth->user_id(),
									"created_username"    	   => $this->auth->user_name(),
									"created_on"          	   => date('Y-m-d H:i:s', time()),
								);
								$hasil_lainnya = $this->audit_internal_obrik_detail_lain_model->insert($data_lainnya);
							}
						}
					}
				}

				if($hasil)
				{
					Template::set_message('Berhasil Menyimpan Data Obrik', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_manage/'.base64_encode('manage').'/'.base64_encode($internal_id).'/'.base64_encode($hasil));
				}
				else
				{
					Template::set_message('Gagal Menyimpan Data Obrik', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=obrik');
				}
			}
			else
			{
				Template::set_message('Data Obrik belum diisi, silahkan lengkapi terlebih dahulu', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik/'.base64_encode($internal_id));
			}
		}

		$list_satker[''] = 'Pilih Satker';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('internal_id', $internal_id);
		Template::set('id', $id);
		Template::set('toolbar_title','Form Tambah Data Obrik');
		Template::render('wide_simwas');
	}

	public function pelaksanaan_detail_obrik_edit()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	   = base64_decode($this->uri->segment(4));
		$internal_obrik_id = base64_decode($this->uri->segment(5));

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_obrik");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("id", $internal_obrik_id);
		$this->db->where("deleted", 0);
		$obrik = $this->db->get()->row();
		Template::set('obrik', $obrik);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_obrik_detail");
		$this->db->where("internal_obrik_id", $internal_obrik_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$obrik_detail = $this->db->get()->result();
		Template::set('obrik_detail', $obrik_detail);

		if ($this->input->post('submit'))
		{
			$internal_obrik_id = $this->input->post('internal_obrik_id');
			$obrik_id   	 = $this->input->post('obrik_id');
			$id_obrik   	 = $this->input->post('id_obrik');
			$internal_id  	 = $this->input->post('internal_id');
			$satker_id   	 = $this->input->post('satker_id');
			$jalan   		 = $this->input->post('jalan');
			$desa   		 = $this->input->post('desa');
			$kelurahan   	 = $this->input->post('kelurahan');
			$kecamatan   	 = $this->input->post('kecamatan');
			$kode_pos   	 = $this->input->post('kode_pos');
			$kab_kota   	 = $this->input->post('kab_kota');
			$telepon   		 = $this->input->post('telepon');
			$fax   			 = $this->input->post('fax');
			$email   		 = $this->input->post('email');
			$nama   		 = $this->input->post('nama');
			$nip   			 = $this->input->post('nip');
			$kpa   			 = $this->input->post('kpa');
			$ppk   			 = $this->input->post('ppk');
			$ppspm   		 = $this->input->post('ppspm');
			$bendahara   	 = $this->input->post('bendahara');
			$staf   		 = $this->input->post('staf');
			$data_umum_lainnya = $this->input->post('data_umum_lainnya');

			$lainnya_id   	 = $this->input->post('lainnya_id');
			$id_lainnya   	 = $this->input->post('id_lainnya');
			$jabatan_lainnya = $this->input->post('jabatan_lainnya');
			$nip_lainnya     = $this->input->post('nip_lainnya');
			$nama_lainnya    = $this->input->post('nama_lainnya');

			$jumlah_obrik   = count($satker_id);
			$jumlah_lainnya = count($nama_lainnya);
			if ($jumlah_obrik > 0)
			{
				$data = array(
					"revisi"			=> 0,
					"modified_by"       => $this->auth->user_id(),
					"modified_username" => $this->auth->user_name(),
					"modified_on"       => date('Y-m-d H:i:s', time()),
				);
				$this->db->where("id", $internal_obrik_id);
				$hasil = $this->db->update("z_audit_internal_obrik", $data);

				$data_delete_obrik['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$this->db->where("internal_obrik_id", $internal_obrik_id);
				$hapus_obrik = $this->db->update("z_audit_internal_obrik_detail", $data_delete_obrik);
				for ($i=0; $i < $jumlah_obrik; $i++)
				{
					$data_obrik = array(
						"internal_id"	    => $internal_id,
						"internal_obrik_id" => $internal_obrik_id,
						"satker_id"	  		=> $satker_id[$i],
						"jalan"	  		    => $jalan[$i],
						"desa"	  		    => $desa[$i],
						"kelurahan"	  		=> $kelurahan[$i],
						"kecamatan"	  		=> $kecamatan[$i],
						"kode_pos"	  		=> $kode_pos[$i],
						"kab_kota"	  		=> $kab_kota[$i],
						"telepon"	  		=> $telepon[$i],
						"fax"	  		    => $fax[$i],
						"email"	  		    => $email[$i],
						"nama"	  		    => $nama[$i],
						"nip"	  		    => $nip[$i],
						"kpa"	  		    => $kpa[$i],
						"ppk"	  		    => $ppk[$i],
						"ppspm"	  		    => $ppspm[$i],
						"bendahara"	  		=> $bendahara[$i],
						"staf"	  		  	=> $staf[$i],
						"data_umum_lainnya"	=> $data_umum_lainnya[$i],
					);

					if ($id_obrik[$i] != '')
					{
						$data_obrik['deleted'] 			 = 0;
						$data_obrik['modified_by']       = $this->auth->user_id();
						$data_obrik['modified_username'] = $this->auth->user_name();
						$data_obrik['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $id_obrik[$i]);
						$hasil_obrik = $this->db->update("z_audit_internal_obrik_detail", $data_obrik);
						$internal_obrik_detail_id = $id_obrik[$i];
					}
					else
					{
						$data_obrik['created_by']       = $this->auth->user_id();
						$data_obrik['created_username'] = $this->auth->user_name();
						$data_obrik['created_on']       = date('Y-m-d H:i:s', time());
						$hasil_obrik = $this->audit_internal_obrik_detail_model->insert($data_obrik);
						$internal_obrik_detail_id = $hasil_obrik;
					}

					if ($jumlah_lainnya > 0)
					{
						$data_delete_lainnya['deleted'] = 1;
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_obrik_id", $internal_obrik_id);
						$this->db->where("internal_obrik_detail_id", $id_lainnya[$i]);
						$hapus_lainnya = $this->db->update("z_audit_internal_obrik_detail_lain", $data_delete_lainnya);
						for ($a=0; $a < $jumlah_lainnya; $a++)
						{
							if ($obrik_id[$i] == $lainnya_id[$a])
							{
								$data_lainnya = array(
									"internal_id"		  	   => $internal_id,
									"internal_obrik_id"	  	   => $internal_obrik_id,
									"internal_obrik_detail_id" => $internal_obrik_detail_id,
									"jabatan"	      		   => $jabatan_lainnya[$a],
									"nama"	             	   => $nama_lainnya[$a],
									"nip"	  			  	   => $nip_lainnya[$a],
								);

								if ($id_lainnya[$a] != '')
								{
									$data_lainnya['deleted'] 		   = 0;
									$data_lainnya['modified_by']       = $this->auth->user_id();
									$data_lainnya['modified_username'] = $this->auth->user_name();
									$data_lainnya['modified_on']       = date('Y-m-d H:i:s', time());
									$this->db->where("id", $id_lainnya[$a]);
									$hasil_lainnya = $this->db->update("z_audit_internal_obrik_detail_lain", $data_lainnya);
								}
								else
								{
									$data_lainnya['created_by']       = $this->auth->user_id();
									$data_lainnya['created_username'] = $this->auth->user_name();
									$data_lainnya['created_on']       = date('Y-m-d H:i:s', time());
									$hasil_lainnya = $this->audit_internal_obrik_detail_lain_model->insert($data_lainnya);
								}
							}
						}
					}
				}

				if($hasil)
				{
					Template::set_message('Berhasil Menyimpan Data Obrik', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_manage/'.base64_encode('manage').'/'.base64_encode($internal_id).'/'.base64_encode($internal_obrik_id));
				}
				else
				{
					Template::set_message('Gagal Menyimpan Data Obrik', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=obrik');
				}
			}
			else
			{
				Template::set_message('Data Obrik belum diisi, silahkan lengkapi terlebih dahulu', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_edit/'.base64_encode($internal_id).'/'.base64_encode($internal_obrik_id));
			}
		}

		$list_satker[''] = 'Pilih Satker';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('internal_id', $internal_id);
		Template::set('internal_obrik_id', $internal_obrik_id);
		Template::set('toolbar_title','Form Ubah Data Obrik');
		Template::render('wide_simwas');
	}

	public function pelaksanaan_detail_obrik_manage()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$tipe 	           = base64_decode($this->uri->segment(4));
		$internal_id 	   = base64_decode($this->uri->segment(5));
		$internal_obrik_id = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_obrik");
		$this->db->where("id", $internal_obrik_id);
		$obrik = $this->db->get()->row();
		Template::set('obrik', $obrik);
		if (!$obrik)
		{
			Template::set_message('Data Obrik tidak tersedia atau sudah dihapus', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=obrik');
		}

		if ($tipe == 'lihat')
		{
			$toolbar_title = 'Rincian Data Obrik '.$obrik->nomor;
		}
		else if ($tipe == 'manage')
		{
			$toolbar_title = 'Manage Data Obrik '.$obrik->nomor;
		}
		else if ($tipe == 'approval')
		{
			$toolbar_title = 'Approval Data Obrik '.$obrik->nomor;
		}

		$this->db->select("a.*, b.nama as satker", false);
		$this->db->from("z_audit_internal_obrik_detail a");
		$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
		$this->db->where("a.internal_id", $obrik->internal_id);
		$this->db->where("a.internal_obrik_id", $obrik->id);
		$this->db->where("a.deleted", 0);
		$obrik_detail = $this->db->get()->result();
		Template::set('obrik_detail', $obrik_detail);

		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($obrik->internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $obrik->internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $obrik->internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", "PENGAJUAN DATA OBRIK");
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $obrik->id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("tentang", "PENGAJUAN DATA OBRIK");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $obrik->id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		if ($this->input->post('ajukan'))
		{
			$this->save_pengajuan_data_obrik(1);
		}

		if ($this->input->post('setuju'))
		{
			$this->save_pengajuan_data_obrik(2);
		}

		if ($this->input->post('tolak'))
		{
			$this->save_pengajuan_data_obrik(3);
		}

		Template::set('tipe', $tipe);
		Template::set('internal_id', $obrik->internal_id);
		Template::set('internal_obrik_id', $internal_obrik_id);
		Template::set('toolbar_title', $toolbar_title);
		Template::render();
	}

	public function pelaksanaan_detail_obrik_lampiran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$internal_obrik_id = base64_decode($this->uri->segment(5));
		$internal_obrik_detail_id = base64_decode($this->uri->segment(6));
		$lampiran_id  	   = base64_decode($this->uri->segment(7));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$internal_id	   = $this->input->post('internal_id');
			$internal_obrik_id = $this->input->post('internal_obrik_id');
			$internal_obrik_detail_id = $this->input->post('internal_obrik_detail_id');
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
				'kode' 		  => $internal_obrik_detail_id,
				'internal_id' => $internal_id,
				'kategori' 	  => 'LAMPIRAN DATA OBRIK',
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
					Template::set_message('Berhasil Merubah Dokumen Data Obrik', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_manage/'.base64_encode('manage').'/'.base64_encode($internal_id).'/'.base64_encode($internal_obrik_id));
				}
				else
				{
					Template::set_message('Gagal Merubah Dokumen Data Obrik', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_manage/'.base64_encode('manage').'/'.base64_encode($internal_id).'/'.base64_encode($internal_obrik_id));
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
					Template::set_message('Berhasil Menambahkan Dokumen Data Obrik', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_manage/'.base64_encode('manage').'/'.base64_encode($internal_id).'/'.base64_encode($internal_obrik_id));
				}
				else
				{
					Template::set_message('Gagal Menambahkan Dokumen Data Obrik', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_manage/'.base64_encode('manage').'/'.base64_encode($internal_id).'/'.base64_encode($internal_obrik_id));
				}
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_obrik_id', $internal_obrik_id);
		Template::set('internal_obrik_detail_id', $internal_obrik_detail_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title','Upload File Pedukung Data Obrik');
		Template::render();
	}

	public function pelaksanaan_detail_obrik_lampiran_hapus()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$internal_obrik_id = base64_decode($this->uri->segment(5));
		$lampiran_id  	   = base64_decode($this->uri->segment(6));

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
				Template::set_message('Lampiran berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_manage/'.base64_encode('manage').'/'.base64_encode($internal_id).'/'.base64_encode($internal_obrik_id));
			}
			else
			{
				Template::set_message('Lampiran gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_manage/'.base64_encode('manage').'/'.base64_encode($internal_id).'/'.base64_encode($internal_obrik_id));
			}
		}
		else
		{
			Template::set_message('Lampiran tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_obrik_id));
		}
	}

	public function save_pengajuan_data_obrik($status)
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = $this->input->post('internal_id');
		$internal_obrik_id = $this->input->post('internal_obrik_id');
		$created_by        = $this->input->post('created_by');
		$komentar 	       = $this->input->post('komentar');

		if ($status == 3)
		{
			$revisi = 1;
		}
		else
		{
			$revisi = 0;
		}

		$data = array(
			'revisi'        	=> $revisi,
			'status'        	=> $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $internal_obrik_id);
		$hasil = $this->db->update("z_audit_internal_obrik", $data);
		if ($hasil)
		{
			if ($status == 1)
			{
				//ketua tim
				$receiver = 1;
				$subject = 'Pengajuan Data Obrik Anggota Tim';
				$isi = 'Pengajuan Data Obrik berhasil diajukan ke Ketua Tim';
				$success = 'Data Obrik telah berhasil diajukan ke Ketua Tim';
				$error = 'Data Obrik telah Gagal Diajukan Ke Ketua Tim';
			}
			else if ($status == 2)
			{
				//pengendali mutu
				$receiver = 0;
				$subject = 'Approval Data Obrik Ketua Tim';
				$isi = 'Pengajuan Data Obrik berhasil disetujui oleh Ketua Tim';
				$success = 'Data Obrik telah berhasil disetujui oleh Ketua Tim';
				$error = 'Data Obrik telah gagal disetujui oleh Ketua Tim';
			}
			else if ($status == 3)
			{
				//pengendali mutu
				$receiver = 0;
				$subject = 'Approval Data Obrik Ketua Tim';
				$isi = 'Pengajuan Data Obrik berhasil ditolak oleh Ketua Tim';
				$success = 'Data Obrik telah berhasil ditolak oleh Ketua Tim';
				$error = 'Data Obrik telah gagal ditolak oleh Ketua Tim';
			}

			$this->db->select("a.*, b.users_id", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->where("a.internal_id", $internal_id);
			$this->db->where("a.posisi_id", $receiver);
			$cek_user = $this->db->get()->row();

			if ($status == 2 || $status == 3)
			{
				$users_id = $created_by;
			}
			else
			{
				$users_id = $cek_user->users_id;
			}

			$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail_obrik_manage/'.base64_encode('approval').'/'.base64_encode($internal_id).'/'.base64_encode($internal_obrik_id);

			if ($komentar != '')
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_obrik_id), base64_encode('NORMAL'), base64_encode("PENGAJUAN DATA OBRIK"), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($komentar), base64_encode($url));
			}
			else
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_obrik_id), base64_encode('NORMAL'), base64_encode("PENGAJUAN DATA OBRIK"), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($isi), base64_encode($url));
			}
			Template::set_message($success, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=obrik');
		}
		else
		{
			Template::set_message($error, 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=obrik');
		}
	}

	public function pelaksanaan_detail_kka()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$internal_pka_id = base64_decode($this->uri->segment(5));
		$assign          = base64_decode($this->uri->segment(6));

		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_pka");
		$this->db->where("id", $internal_pka_id);
		$this->db->where("deleted", 0);
		$pka = $this->db->get()->row();
		Template::set('pka', $pka);

		$this->db->select("a.*, b.nama as auditor_created_by, c.nama as auditor_modified_by", false);
		$this->db->from("z_audit_internal_tao a");
		$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.modified_by = c.users_id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.internal_pka_id", $internal_pka_id);
		$this->db->where("a.deleted", 0);
		$tao = $this->db->get()->result();
		Template::set('tao', $tao);

		$this->db->select("*, b.nama as auditor_nama, b.foto, b.gelar_depan, b.gelar_belakang, d.posisi_name", false);
		$this->db->from("z_audit_internal_kka a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
		$this->db->join("z_audit_internal_auditor c","a.auditor_id = c.auditor_id AND c.internal_id = '$internal_id'","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi d","c.posisi_id = d.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.internal_pka_id", $internal_pka_id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.auditor_id");
		$procedure_auditor = $this->db->get()->result();
		Template::set('procedure_auditor', $procedure_auditor);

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

		$list_assign['ALL'] = 'Tampilkan Semua';
		foreach ($procedure_auditor as $row) { $list_assign[$row->auditor_id] = $row->auditor_nama.' ('.$row->posisi_name.')'; }
		Template::set('list_assign', $list_assign);

		Template::set('internal_id', $internal_id);
		Template::set('internal_pka_id', $internal_pka_id);
		Template::set('assign', $assign);
		Template::set('toolbar_title','Rincian KKA');
		Template::render('wide_simwas');
	}

	public function pelaksanaan_detail_kka_add()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$internal_pka_id = base64_decode($this->uri->segment(5));
		$internal_tao_id = base64_decode($this->uri->segment(6));
		$internal_kka_id = base64_decode($this->uri->segment(7));

		if ($this->input->post('submit'))
		{
			$internal_kka_id      = $this->input->post('internal_kka_id');
			$internal_id          = $this->input->post('internal_id');
			$internal_pka_id      = $this->input->post('internal_pka_id');
			$internal_tao_id      = $this->input->post('internal_tao_id');
			$internal_kka_id      = $this->input->post('internal_kka_id');
			$auditor_id           = $this->input->post('auditor_id');
			$langkah_kerja        = $this->input->post('langkah_kerja');
			$langkah_jawaban      = $this->input->post('langkah_jawaban');
			$start_date           = $this->input->post('start_date');
			$end_date             = $this->input->post('end_date');

			$data = array(
				"internal_id"     => $internal_id,
				"internal_pka_id" => $internal_pka_id,
				"internal_tao_id" => $internal_tao_id,
				"langkah_kerja"   => $langkah_kerja,
				"langkah_jawaban" => $langkah_jawaban,
				"auditor_id"      => $auditor_id,
				"start_date"      => $start_date,
				"end_date"        => $end_date,
				"single"     	  => 1,
			);

			if ($internal_kka_id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $internal_kka_id);
				$hasil = $this->db->update("z_audit_internal_kka", $data);
				if ($hasil) {
					Template::set_message('Langkah kerja berhasil di ubah', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka/'.base64_encode($internal_id).'/'.base64_encode($internal_pka_id));
				}
				else
				{
					Template::set_message('Langkah kerja gagal di ubah', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka/'.base64_encode($internal_id).'/'.base64_encode($internal_pka_id));
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_internal_kka_model->insert($data);
				if ($hasil) {
					Template::set_message('Langkah kerja berhasil di simpan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka/'.base64_encode($internal_id).'/'.base64_encode($internal_pka_id));
				}
				else
				{
					Template::set_message('Langkah kerja gagal di simpan', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka/'.base64_encode($internal_id).'/'.base64_encode($internal_pka_id));
				}
			}
		}

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kka");
		$this->db->where("id", $internal_kka_id);
		$this->db->where("deleted", 0);
		$kka = $this->db->get()->row();
		Template::set('kka', $kka);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tao");
		$this->db->where("id", $internal_tao_id);
		$this->db->where("deleted", 0);
		$tao = $this->db->get()->row();
		Template::set('tao', $tao);

		Template::set('internal_id', $internal_id);
		Template::set('internal_pka_id', $internal_pka_id);
		Template::set('internal_tao_id', $internal_tao_id);
		Template::set('internal_kka_id', $internal_kka_id);
		Template::set('toolbar_title','Form Manage Langkah Kerja');
		Template::render();
	}

	public function pelaksanaan_detail_kka_upload()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$kka_id      = base64_decode($this->uri->segment(5));

		if ($this->input->post('submit'))
		{
			$id     		= $this->input->post('id');
			$internal_id    = $this->input->post('internal_id');
			$keterangan     = $this->input->post('keterangan');

			$file					 = false;
			$config['upload_path']   = './uploads/lampiran/';
			$config['allowed_types'] = 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf';
			$config['max_size']      = 0;
			$new_name 				 = time().'_'.$_FILES["lampiran"]['name'];
			$config['file_name'] 	 = $new_name;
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
			}
			else
			{
				$nama_file = "0";
			}

			$data = array(
				"internal_id" => $internal_id,
				"tipe"        => "UPLOAD",
				"keterangan"  => $keterangan,
			);

			if ($kka_id != '')
			{
				if ($nama_file != "0")
				{
					$data['file_pendukung'] = $nama_file;
				}
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $kka_id);
				$hasil = $this->db->update("z_audit_internal_kka", $data);
				if ($hasil) {
					Template::set_message('KKA berhasil di ubah', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka_board/'.base64_encode($internal_id));
				}
				else
				{
					Template::set_message('KKA gagal di ubah', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=kka');
				}
			}
			else
			{
				$data['file_pendukung']   = $nama_file;
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_internal_kka_model->insert($data);
				if ($hasil) {
					Template::set_message('KKA berhasil di upload', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka_board/'.base64_encode($internal_id));
				}
				else
				{
					Template::set_message('KKA gagal di upload', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=kka');
				}
			}
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kka");
		$this->db->where("id", $kka_id);
		$this->db->where("deleted", 0);
		$kka = $this->db->get()->row();
		Template::set('kka', $kka);

		Template::set('internal_id', $internal_id);
		Template::set('kka_id', $kka_id);
		Template::set('toolbar_title','Form Manage KKA');
		Template::render();
	}

	public function pelaksanaan_detail_kka_manage()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$internal_kka_id   = base64_decode($this->uri->segment(5));
		$tipe   		   = base64_decode($this->uri->segment(6));

		if ($tipe == 'lihat')
		{
			$toolbar_title = 'Form Rincian KKA';
		}
		else if ($tipe == 'manage')
		{
			$toolbar_title = 'Form Manage KKA';
		}
		else if ($tipe == 'approval')
		{
			$toolbar_title = 'Form Approval KKA';
		}

		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		//cek daltu
		$cek_posisi_daltu = $this->audit_internal_model->cek_posisi($internal_id, 2);
		Template::set('cek_posisi_daltu', $cek_posisi_daltu);

		//cek dalnis
		$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($internal_id, 3);
		Template::set('cek_posisi_dalnis', $cek_posisi_dalnis);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kka");
		$this->db->where("id", $internal_kka_id);
		$this->db->where("deleted", 0);
		$kka = $this->db->get()->row();
		Template::set('kka', $kka);

		if (!$kka)
		{
			Template::set_message('KKA tidak tersedia atau sudah dihapus', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=kka');
		}

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", "PENGAJUAN KKA");
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $internal_kka_id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("tentang", "PENGAJUAN KKA");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $internal_kka_id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		if ($this->input->post('ajukan'))
		{
			$this->save_pengajuan_kka(6);
		}

		if ($this->input->post('ajukan_kt'))
		{
			$this->save_pengajuan_kka(1);
		}

		if ($this->input->post('tolak_kt'))
		{
			$this->save_pengajuan_kka(7);
		}

		if ($this->input->post('ajukan_dalnis'))
		{
			$this->save_pengajuan_kka(2);
		}

		if ($this->input->post('tolak_dalnis'))
		{
			$this->save_pengajuan_kka(3);
		}

		if ($this->input->post('terima_daltu'))
		{
			$this->save_pengajuan_kka(4);
		}

		if ($this->input->post('tolak_daltu'))
		{
			$this->save_pengajuan_kka(5);
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_kka_id', $internal_kka_id);
		Template::set('tipe', $tipe);
		Template::set('toolbar_title', $toolbar_title);
		Template::render();
	}

	public function pelaksanaan_detail_kka_pengajuan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		if ($this->input->post('ajukan'))
		{
			$this->save_pengajuan_kka_upload(6);
		}

		if ($this->input->post('ajukan_kt'))
		{
			$this->save_pengajuan_kka_upload(1);
		}

		if ($this->input->post('tolak_kt'))
		{
			$this->save_pengajuan_kka_upload(7);
		}

		if ($this->input->post('ajukan_dalnis'))
		{
			$this->save_pengajuan_kka_upload(2);
		}

		if ($this->input->post('tolak_dalnis'))
		{
			$this->save_pengajuan_kka_upload(3);
		}

		if ($this->input->post('terima_daltu'))
		{
			$this->save_pengajuan_kka_upload(4);
		}

		if ($this->input->post('tolak_daltu'))
		{
			$this->save_pengajuan_kka_upload(5);
		}
	}

	public function pelaksanaan_detail_kka_board()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$assign          = base64_decode($this->uri->segment(5));

		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		//cek daltu
		$cek_posisi_daltu = $this->audit_internal_model->cek_posisi($internal_id, 2);
		Template::set('cek_posisi_daltu', $cek_posisi_daltu);

		//cek dalnis
		$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($internal_id, 3);
		Template::set('cek_posisi_dalnis', $cek_posisi_dalnis);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		$this->db->select("*, b.nama as auditor_nama, b.foto, b.gelar_depan, b.gelar_belakang, d.posisi_name", false);
		$this->db->from("z_audit_internal_kka a");
		$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id");
		$this->db->join("z_audit_internal_auditor c","b.id = c.auditor_id AND c.internal_id = '$internal_id'","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi d","c.posisi_id = d.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.tipe", "UPLOAD");
		$this->db->where("a.deleted", 0);
		$langkah_kerja = $this->db->get()->result();
		Template::set('langkah_kerja', $langkah_kerja);

		$this->db->select("a.*, b.nama as auditor_nama, b.foto, b.gelar_depan, b.gelar_belakang, d.posisi_name", false);
		$this->db->from("z_audit_internal_kka a");
		$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id");
		$this->db->join("z_audit_internal_auditor c","b.id = c.auditor_id AND c.internal_id = '$internal_id'","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi d","c.posisi_id = d.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.created_by");
		$procedure_auditor = $this->db->get()->result();
		Template::set('procedure_auditor', $procedure_auditor);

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

		$list_assign['ALL'] = 'Tampilkan Semua';
		foreach ($procedure_auditor as $row) { $list_assign[$row->created_by] = $row->auditor_nama.' ('.$row->posisi_name.')'; }
		Template::set('list_assign', $list_assign);

		Template::set('internal_id', $internal_id);
		Template::set('internal_pka_id', $internal_pka_id);
		Template::set('assign', $assign);
		Template::set('toolbar_title','Manage Kertas Kerja');
		Template::render('wide_simwas');
	}

	public function save_pengajuan_kka($status)
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	   = $this->input->post('internal_id');
		$internal_kka_id   = $this->input->post('internal_kka_id');
		$created_by 	   = $this->input->post('created_by');
		$komentar 	 	   = $this->input->post('komentar');

		$data = array(
			'status'        	=> $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $internal_kka_id);
		$hasil = $this->db->update("z_audit_internal_kka", $data);
		if ($hasil)
		{
			if ($status == 6)
			{
				//ketua tim
				$receiver = 1;
				$subject = 'Pengajuan KKA Anggota Tim';
				$isi = 'Pengajuan KKA berhasil diajukan ke Ketua Tim';
				$success = 'KKA telah berhasil diajukan ke Ketua Tim';
				$error = 'KKA telah Gagal Diajukan Ke Pe Ketua Tim';
			}
			else if ($status == 7)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penolakan KKA Anggota Tim';
				$isi = 'Penolakan KKA berhasil ditolak';
				$success = 'KKA telah berhasil ditolak';
				$error = 'KKA telah Gagal Ditolak';
			}
			else if ($status == 1)
			{
				//cek dalnis
				$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($internal_id, 3);
				if ($cek_posisi_dalnis)
				{
					//pengendali teknis
					$receiver = 3;
					$subject = 'Pengajuan KKA Ketua Tim';
					$isi = 'Pengajuan KKA berhasil diajukan ke Pengendali Teknis';
					$success = 'KKA telah berhasil diajukan ke Pengendali Teknis';
					$error = 'KKA telah Gagal Diajukan Ke Pengendali Teknis';
				}
				else
				{
					//pengendali mutu
					$receiver = 2;
					$subject = 'Pengajuan KKA Ketua Tim';
					$isi = 'Pengajuan KKA berhasil diajukan ke Pengendali Mutu';
					$success = 'KKA telah berhasil diajukan ke Pengendali Mutu';
					$error = 'KKA telah Gagal Diajukan Ke Pengendali Mutu';
				}
			}
			else if ($status == 2)
			{
				//pengendali mutu
				$receiver = 2;
				$subject = 'Pengajuan KKA Pengendali Teknis';
				$isi = 'Pengajuan KKA berhasil diajukan ke Pengendali Mutu';
				$success = 'KKA telah berhasil diajukan ke Pengendali Mutu';
				$error = 'KKA telah gagal diajukan ke Pengendali Mutu';
			}
			else if ($status == 3)
			{
				//pengendali mutu
				$receiver = 2;
				$subject = 'Penolakan KKA Pengendali Teknis';
				$isi = 'Pengajuan KKA telah ditolak oleh Pengendali Mutu';
				$success = 'KKA telah berhasil ditolak';
				$error = 'KKA telah gagal ditolak';
			}
			else if ($status == 4)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penerimaan KKA Pengendali Mutu';
				$isi = 'Pengajuan KKA berhasil disetujui';
				$success = 'KKA telah berhasil disetujui';
				$error = 'KKA telah gagal disetujui';
			}
			else if ($status == 5)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penolakan KKA Pengendali Mutu';
				$isi = 'Penolakan KKA Pengendali Mutu';
				$success = 'KKA telah berhasil ditolak';
				$error = 'KKA telah gagal ditolak';
			}

			$this->db->select("a.*, b.users_id", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->where("a.internal_id", $internal_id);
			$this->db->where("a.posisi_id", $receiver);
			$cek_user = $this->db->get()->row();

			if ($status == 4 || $status == 5  || $status == 7)
			{
				$users_id = $created_by;
			}
			else
			{
				$users_id = $cek_user->users_id;
			}

			$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail_kka_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kka_id).'/'.base64_encode($internal_kka_id).'/'.base64_encode('approval');

			if ($komentar != '')
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_kka_id), base64_encode('NORMAL'), base64_encode("PENGAJUAN KKA"), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($komentar), base64_encode($url));
			}
			else
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_kka_id), base64_encode('NORMAL'), base64_encode("PENGAJUAN KKA"), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($isi), base64_encode($url));
			}
			Template::set_message($success, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=kka');
		}
		else
		{
			Template::set_message($error, 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=kka');
		}
	}

	public function save_pengajuan_kka_upload()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	   = $this->input->post('internal_id');
		$internal_kka_id   = $this->input->post('internal_kka_id');
		$created_by 	   = $this->input->post('created_by');
		$status 	   	   = $this->input->post('status');

		$data = array(
			'status'        	=> $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $internal_kka_id);
		$hasil = $this->db->update("z_audit_internal_kka", $data);
		if ($hasil)
		{
			if ($status == 6)
			{
				//ketua tim
				$receiver = 1;
				$subject = 'Pengajuan KKA Anggota Tim';
				$isi = 'Pengajuan KKA berhasil diajukan ke Ketua Tim';
				$success = 'KKA telah berhasil diajukan ke Ketua Tim';
				$error = 'KKA telah Gagal Diajukan Ke Pe Ketua Tim';
			}
			else if ($status == 7)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penolakan KKA Anggota Tim';
				$isi = 'Penolakan KKA berhasil ditolak';
				$success = 'KKA telah berhasil ditolak';
				$error = 'KKA telah Gagal Ditolak';
			}
			else if ($status == 1)
			{
				//cek dalnis
				$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($internal_id, 3);
				if ($cek_posisi_dalnis)
				{
					//pengendali teknis
					$receiver = 3;
					$subject = 'Pengajuan KKA Ketua Tim';
					$isi = 'Pengajuan KKA berhasil diajukan ke Pengendali Teknis';
					$success = 'KKA telah berhasil diajukan ke Pengendali Teknis';
					$error = 'KKA telah Gagal Diajukan Ke Pengendali Teknis';
				}
				else
				{
					//pengendali mutu
					$receiver = 2;
					$subject = 'Pengajuan KKA Ketua Tim';
					$isi = 'Pengajuan KKA berhasil diajukan ke Pengendali Mutu';
					$success = 'KKA telah berhasil diajukan ke Pengendali Mutu';
					$error = 'KKA telah Gagal Diajukan Ke Pengendali Mutu';
				}
			}
			else if ($status == 2)
			{
				//pengendali mutu
				$receiver = 2;
				$subject = 'Pengajuan KKA Pengendali Teknis';
				$isi = 'Pengajuan KKA berhasil diajukan ke Pengendali Mutu';
				$success = 'KKA telah berhasil diajukan ke Pengendali Mutu';
				$error = 'KKA telah gagal diajukan ke Pengendali Mutu';
			}
			else if ($status == 3)
			{
				//pengendali mutu
				$receiver = 2;
				$subject = 'Penolakan KKA Pengendali Teknis';
				$isi = 'Pengajuan KKA telah ditolak oleh Pengendali Mutu';
				$success = 'KKA telah berhasil ditolak';
				$error = 'KKA telah gagal ditolak';
			}
			else if ($status == 4)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penerimaan KKA Pengendali Mutu';
				$isi = 'Pengajuan KKA berhasil disetujui';
				$success = 'KKA telah berhasil disetujui';
				$error = 'KKA telah gagal disetujui';
			}
			else if ($status == 5)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penolakan KKA Pengendali Mutu';
				$isi = 'Penolakan KKA Pengendali Mutu';
				$success = 'KKA telah berhasil ditolak';
				$error = 'KKA telah gagal ditolak';
			}

			$this->db->select("a.*, b.users_id", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->where("a.internal_id", $internal_id);
			$this->db->where("a.posisi_id", $receiver);
			$cek_user = $this->db->get()->row();

			if ($status == 4 || $status == 5  || $status == 7)
			{
				$users_id = $created_by;
			}
			else
			{
				$users_id = $cek_user->users_id;
			}

			$result['status'] = 'success';
			$result['msg']    = 'KKA berhasil disimpan';
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'KKA gagal disimpan';
		}
		die(json_encode($result));
	}

	public function pelaksanaan_detail_kka_hapus()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$id       		   = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kka");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data['deleted']      	   = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_kka", $data);
			if ($hasil) {
				Template::set_message('KKA berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=kka');
			}
			else
			{
				Template::set_message('KKA gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=kka');
			}
		}
		else
		{
			Template::set_message('KKA tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=kka');
		}
	}

	public function save_jawaban_kka()
	{
		$kka_id    		 = $this->input->post('kka_id');
		$langkah_jawaban = $this->input->post('langkah_jawaban');
		if ($langkah_jawaban != '')
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_kka");
			$this->db->where("id", $kka_id);
			$this->db->where("deleted", 0);
			$cek_kka = $this->db->get()->row();
			if ($cek_kka)
			{
				$data['langkah_jawaban']   = $langkah_jawaban;
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $kka_id);
				$hasil = $this->db->update("z_audit_internal_kka", $data);
				if ($hasil)
				{
					$result['status'] = 'success';
					$result['msg']    = 'Langkah jawaban berhasil disimpan';
				}
				else
				{
					$result['status'] = 'error';
					$result['msg']    = 'Langkah jawaban gagal disimpan';
				}
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'KKA tidak tersedia';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Langkah jawaban tidak boleh kosong';
		}
		die(json_encode($result));
	}

	public function save_jawaban_file_kka()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$internal_pka_id = base64_decode($this->uri->segment(5));
		$kka_id 		 = base64_decode($this->uri->segment(6));
		$lampiran_id 	 = base64_decode($this->uri->segment(7));

		$this->db->select("a.*, b.judul as tao, b.judul_fao as fao", false);
		$this->db->from("z_audit_internal_kka a");
		$this->db->join("z_audit_internal_tao b","a.internal_tao_id = b.id","LEFT");
		$this->db->where("a.id", $kka_id);
		$this->db->where("a.deleted", 0);
		$kka = $this->db->get()->row();
		Template::set('kka', $kka);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$kka_id 		 = $this->input->post('kka_id');
			$internal_id	 = $this->input->post('internal_id');
			$internal_pka_id = $this->input->post('internal_pka_id');
			$lampiran_id     = $this->input->post('lampiran_id');
			$keterangan      = $this->input->post('keterangan');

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
				'kode' 		  => $kka_id,
				'internal_id' => $internal_id,
				'kategori' 	  => 'KKA',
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
					Template::set_message('Berhasil Merubah Dokumen Pendukung KKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka/'.base64_encode($internal_id).'/'.base64_encode($internal_pka_id));
				}
				else
				{
					Template::set_message('Gagal Merubah Dokumen Pendukung KKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka/'.base64_encode($internal_id).'/'.base64_encode($internal_pka_id));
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
					Template::set_message('Berhasil Menambahkan Dokumen Pendukung KKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka/'.base64_encode($internal_id).'/'.base64_encode($internal_pka_id));
				}
				else
				{
					Template::set_message('Gagal Menambahkan Dokumen Pendukung KKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka/'.base64_encode($internal_id).'/'.base64_encode($internal_pka_id));
				}
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_pka_id', $internal_pka_id);
		Template::set('kka_id', $kka_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title','Upload File Pendukung KKA');
		Template::set_view('manajemen/pelaksanaan_detail_kka_file');
		Template::render();
	}

	public function save_jawaban_file_kka_kt()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$internal_pka_id = base64_decode($this->uri->segment(5));
		$kka_id 		 = base64_decode($this->uri->segment(6));
		$lampiran_id 	 = base64_decode($this->uri->segment(7));

		$this->db->select("a.*, b.judul as tao, b.judul_fao as fao", false);
		$this->db->from("z_audit_internal_kka a");
		$this->db->join("z_audit_internal_tao b","a.internal_tao_id = b.id","LEFT");
		$this->db->where("a.id", $kka_id);
		$this->db->where("a.deleted", 0);
		$kka = $this->db->get()->row();
		Template::set('kka', $kka);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$kka_id 		 = $this->input->post('kka_id');
			$internal_id	 = $this->input->post('internal_id');
			$internal_pka_id = $this->input->post('internal_pka_id');
			$lampiran_id     = $this->input->post('lampiran_id');
			$keterangan      = $this->input->post('keterangan');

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
				'kode' 		  => $kka_id,
				'internal_id' => $internal_id,
				'kategori' 	  => 'KKA KT',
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
					Template::set_message('Berhasil Merubah Dokumen Pendukung KKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
				}
				else
				{
					Template::set_message('Gagal Merubah Dokumen Pendukung KKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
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
					Template::set_message('Berhasil Menambahkan Dokumen Pendukung KKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
				}
				else
				{
					Template::set_message('Gagal Menambahkan Dokumen Pendukung KKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_pka_manage/'.base64_encode('manage').'/'.base64_encode($internal_pka_id));
				}
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_pka_id', $internal_pka_id);
		Template::set('kka_id', $kka_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title','Upload File Pendukung KKA');
		Template::set_view('manajemen/pelaksanaan_detail_kka_file');
		Template::render();
	}

	public function save_jawaban_file_kka_board()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$kka_id 		 = base64_decode($this->uri->segment(5));
		$lampiran_id 	 = base64_decode($this->uri->segment(6));

		$this->db->select("a.*, b.judul as tao, b.judul_fao as fao", false);
		$this->db->from("z_audit_internal_kka a");
		$this->db->join("z_audit_internal_tao b","a.internal_tao_id = b.id","LEFT");
		$this->db->where("a.id", $kka_id);
		$this->db->where("a.deleted", 0);
		$kka = $this->db->get()->row();
		Template::set('kka', $kka);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$kka_id 		 = $this->input->post('kka_id');
			$internal_id	 = $this->input->post('internal_id');
			$internal_pka_id = $this->input->post('internal_pka_id');
			$lampiran_id     = $this->input->post('lampiran_id');
			$keterangan      = $this->input->post('keterangan');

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
				'kode' 		  => $kka_id,
				'internal_id' => $internal_id,
				'kategori' 	  => 'KKA',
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
					Template::set_message('Berhasil Merubah Dokumen Pendukung KKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka_board/'.base64_encode($internal_id));
				}
				else
				{
					Template::set_message('Gagal Merubah Dokumen Pendukung KKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka_board/'.base64_encode($internal_id));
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
					Template::set_message('Berhasil Menambahkan Dokumen Pendukung KKA', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka_board/'.base64_encode($internal_id));
				}
				else
				{
					Template::set_message('Gagal Menambahkan Dokumen Pendukung KKA', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kka_board/'.base64_encode($internal_id));
				}
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('kka_id', $kka_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title','Upload File Pendukung KKA');
		Template::set_view('manajemen/pelaksanaan_detail_kka_file_board');
		Template::render();
	}

	public function save_komentar_kka()
	{
		$kka_id    		 = $this->input->post('kka_id');
		$internal_id 	 = $this->input->post('internal_id');
		$internal_pka_id = $this->input->post('internal_pka_id');
		$komentar 		 = $this->input->post('komentar');
		$auditor_id 	 = $this->input->post('auditor_id');

		if ($komentar != '')
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_kka");
			$this->db->where("id", $kka_id);
			$this->db->where("deleted", 0);
			$cek_kka = $this->db->get()->row();
			if ($cek_kka)
			{
				$this->db->select("users_id", false);
				$this->db->from("z_manajemen_auditor");
				$this->db->where("id", $auditor_id);
				$cek_user = $this->db->get()->row();

				$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail_kka/'.base64_encode($internal_id).'/'.base64_encode($internal_pka_id);
				$hasil = Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($kka_id), base64_encode('NORMAL'), base64_encode('KOMENTAR KKA'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($cek_user->users_id), base64_encode('Komentar KKA'), base64_encode($komentar), base64_encode($url));

				if ($hasil)
				{
					$result['status'] = 'success';
					$result['msg']    = 'Komentar berhasil disimpan';
				}
				else
				{
					$result['status'] = 'error';
					$result['msg']    = 'Komentar gagal disimpan';
				}
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'KKA tidak tersedia';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Komentar tidak boleh kosong';
		}
		die(json_encode($result));
	}

	public function save_komentar_kka_upload()
	{
		$kka_id    		 = $this->input->post('kka_id');
		$internal_id 	 = $this->input->post('internal_id');
		$komentar 		 = $this->input->post('komentar');
		$auditor_id 	 = $this->input->post('auditor_id');

		if ($komentar != '')
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_kka");
			$this->db->where("id", $kka_id);
			$this->db->where("deleted", 0);
			$cek_kka = $this->db->get()->row();
			if ($cek_kka)
			{
				$this->db->select("users_id", false);
				$this->db->from("z_manajemen_auditor");
				$this->db->where("id", $auditor_id);
				$cek_user = $this->db->get()->row();

				$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail_kka_board/'.base64_encode($internal_id);
				$hasil = Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($kka_id), base64_encode('NORMAL'), base64_encode('PENGAJUAN KKA'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($cek_user->users_id), base64_encode('Komentar Pengajuan KKA'), base64_encode($komentar), base64_encode($url));

				if ($hasil)
				{
					$result['status'] = 'success';
					$result['msg']    = 'Komentar berhasil disimpan';
				}
				else
				{
					$result['status'] = 'error';
					$result['msg']    = 'Komentar gagal disimpan';
				}
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'KKA tidak tersedia';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Komentar tidak boleh kosong';
		}
		die(json_encode($result));
	}

	public function save_lock_kka()
	{
		$kka_id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kka");
		$this->db->where("id", $kka_id);
		$this->db->where("deleted", 0);
		$cek_kka = $this->db->get()->row();
		if ($cek_kka)
		{
			$data['locked']   		   = 1;
			$data['status']   		   = 2;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $kka_id);
			$hasil = $this->db->update("z_audit_internal_kka", $data);
			if ($hasil)
			{
				$result['status'] = 'success';
				$result['msg']    = 'Langkah jawaban berhasil dikunci';
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'Langkah jawaban gagal dikunci';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'KKA tidak tersedia';
		}
		die(json_encode($result));
	}

	public function save_unlock_kka()
	{
		$kka_id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kka");
		$this->db->where("id", $kka_id);
		$this->db->where("deleted", 0);
		$cek_kka = $this->db->get()->row();
		if ($cek_kka)
		{
			$data['locked']   		   = 0;
			$data['status']   		   = 0;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $kka_id);
			$hasil = $this->db->update("z_audit_internal_kka", $data);
			if ($hasil)
			{
				$result['status'] = 'success';
				$result['msg']    = 'Langkah jawaban berhasil dibuka kembali';
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'Langkah jawaban gagal dibuka kembali';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'KKA tidak tersedia';
		}
		die(json_encode($result));
	}

	public function save_lock_tao()
	{
		$tao_id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tao");
		$this->db->where("id", $tao_id);
		$this->db->where("deleted", 0);
		$cek_tao = $this->db->get()->row();
		if ($cek_tao)
		{
			$data['locked']   		   = 1;
			$data['locked_created_on'] = date('Y-m-d H:i:s', time());
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $tao_id);
			$hasil = $this->db->update("z_audit_internal_tao", $data);
			if ($hasil)
			{
				$result['status'] = 'success';
				$result['msg']    = 'Langkah kerja berhasil dikunci';
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'Langkah kerja gagal dikunci';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'TAO tidak tersedia';
		}
		die(json_encode($result));
	}

	public function save_unlock_tao()
	{
		$tao_id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_tao");
		$this->db->where("id", $tao_id);
		$this->db->where("deleted", 0);
		$cek_tao = $this->db->get()->row();
		if ($cek_tao)
		{
			$data['locked']   		   = 0;
			$data['locked_modified_on']= date('Y-m-d H:i:s', time());
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $tao_id);
			$hasil = $this->db->update("z_audit_internal_tao", $data);
			if ($hasil)
			{
				$result['status'] = 'success';
				$result['msg']    = 'Langkah kerja berhasil dibuka kembali';
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'Langkah kerja gagal dibuka kembali';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'TAO tidak tersedia';
		}
		die(json_encode($result));
	}

	public function save_kesimpulan_tao()
	{
		$tao_id    	= $this->input->post('tao_id');
		$kesimpulan = $this->input->post('kesimpulan');
		if ($kesimpulan != '')
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_tao");
			$this->db->where("id", $tao_id);
			$this->db->where("deleted", 0);
			$cek_tao = $this->db->get()->row();
			if ($cek_tao)
			{
				$data['kesimpulan']   	   = $kesimpulan;
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $tao_id);
				$hasil = $this->db->update("z_audit_internal_tao", $data);
				if ($hasil)
				{
					$result['status'] = 'success';
					$result['msg']    = 'Kesimpulan berhasil disimpan';
				}
				else
				{
					$result['status'] = 'error';
					$result['msg']    = 'Kesimpulan gagal disimpan';
				}
			}
			else
			{
				$result['status'] = 'error';
				$result['msg']    = 'TAO tidak tersedia';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Kesimpulan tidak boleh kosong';
		}
		die(json_encode($result));
	}

	public function pelaksanaan_detail_kka_komentar()
	{
		$kka_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("tentang", "KOMENTAR KKA");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $kka_id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);
		Template::render();
	}

	public function pelaksanaan_detail_kka_upload_komentar()
	{
		$kka_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("a.tentang", "PENGAJUAN KKA");
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $kka_id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);
		Template::set_view('manajemen/pelaksanaan_detail_kka_komentar');
		Template::render();
	}

	public function pelaksanaan_detail_kksar()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$kksar_kategori  = base64_decode($this->uri->segment(5));
		$kksar_id  		 = base64_decode($this->uri->segment(6));
		if ($kksar_kategori == 1)
		{
			$kategori = 'Sebelum Tanggapan';
			$tabs = 'kksar1';
		}
		else if ($kksar_kategori == 2)
		{
			$kategori = 'Sesudah Tanggapan';
			$tabs = 'kksar2';
		}
		else if ($kksar_kategori == 3)
		{
			$kategori = 'Final';
			$tabs = 'kksar3';
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("id", $kksar_id);
		$this->db->where("deleted", 0);
		$kksar = $this->db->get()->row();
		Template::set('kksar', $kksar);

		if ($this->input->post('submit'))
		{
			$internal_id 		= $this->input->post('internal_id');
			$kategori 	 		= $this->input->post('kategori');
			$database_tl 		= $this->input->post('database_tl');
			$judul 		 		= $this->input->post('judul');
			$nomor_temuan 		= $this->input->post('nomor_temuan');
			$nilai_temuan 		= $this->input->post('nilai_temuan');
			$kondisi 	 		= $this->input->post('kondisi');
			$kriteria 	 		= $this->input->post('kriteria');
			$sebab 		 		= $this->input->post('sebab');
			$akibat		 		= $this->input->post('akibat');
			$temuan_id 			= $this->input->post('temuan_id');
			$rekomendasi_id 	= $this->input->post('rekomendasi_id');
			$rekomendasi 		= $this->input->post('rekomendasi');
			$rekomendasi_satker = $this->input->post('rekomendasi_satker');
			$nomor_rekomendasi 	= $this->input->post('nomor_rekomendasi');
			$nilai_rekomendasi 	= $this->input->post('nilai_rekomendasi');
			$satker_id 			= $this->input->post('satker_id');
			$satker 			= $this->input->post('satker');
			$satker_nilai 		= $this->input->post('satker_nilai');
			$jumlah_temuan  	= count($judul);
			$jumlah_rekomendasi = count($rekomendasi);
			$jumlah_satker 	    = count($satker);
			if ($jumlah_temuan > 0)
			{
				$data_kksar = array(
					'internal_id' 		=> $internal_id,
					'tipe' 	   		   => 'INPUT',
					'kategori' 		   => $kategori,
					'created_by' 	   => $this->auth->user_id(),
					'created_username' => $this->auth->user_name(),
					'created_on' 	   => date('Y-m-d H:i:s', time())
				);
				if ($kategori == 3)
				{
					$data_kksar['status'] = 11;
				}
				$hasil_kksar = $this->audit_internal_kksar_model->insert($data_kksar);
				for ($i=0; $i < $jumlah_temuan; $i++)
				{
					$data_temuan = array(
						'internal_id' 		=> $internal_id,
						'internal_kksar_id' => $hasil_kksar,
						'judul_temuan' 	    => $judul[$i],
						'nomor_temuan' 	    => $nomor_temuan[$i],
						'created_by' 	    => $this->auth->user_id(),
						'created_username'  => $this->auth->user_name(),
						'created_on' 	    => date('Y-m-d H:i:s', time())
					);

					if ($kategori == 3 || $kategori == 2)
					{
						if ($kategori == 3)
						{
							$data_temuan['database_tl'] = $database_tl[$i];
							$data_temuan['nilai_temuan'] = $nilai_temuan[$i];
						}
						else
						{
							$data_temuan['nilai_temuan'] = $nilai_temuan[$i];
							$data_temuan['kondisi']  = $kondisi[$i];
							$data_temuan['kriteria'] = $kriteria[$i];
							$data_temuan['sebab']    = $sebab[$i];
							$data_temuan['akibat']   = $akibat[$i];
						}
					}
					else
					{
						$data_temuan['kondisi']  = $kondisi[$i];
						$data_temuan['kriteria'] = $kriteria[$i];
						$data_temuan['sebab']    = $sebab[$i];
						$data_temuan['akibat']   = $akibat[$i];
					}

					$hasil_temuan = $this->audit_internal_kksar_temuan_model->insert($data_temuan);
					if ($jumlah_rekomendasi > 0)
					{
						for ($a=0; $a < $jumlah_rekomendasi; $a++)
						{
							if ($temuan_id[$i] == $rekomendasi_id[$a])
							{
								$data_rekomendasi = array(
									'internal_id' 			   => $internal_id,
									'internal_kksar_id' 	   => $hasil_kksar,
									'internal_kksar_temuan_id' => $hasil_temuan,
									'nomor_rekomendasi' 	   => $nomor_rekomendasi[$a],
									'rekomendasi' 			   => $rekomendasi[$a],
									'created_by' 	  		   => $this->auth->user_id(),
									'created_username' 		   => $this->auth->user_name(),
									'created_on' 	   		   => date('Y-m-d H:i:s', time())
								);
								if ($kategori == 3)
								{
									$data_rekomendasi['satker_id'] = $rekomendasi_satker[$a];
								}
								if ($kategori == 3 || $kategori == 2)
								{
									$data_rekomendasi['nilai_rekomendasi'] = $nilai_rekomendasi[$a];
								}
								$hasil_rekomendasi = $this->audit_internal_kksar_rekomendasi_model->insert($data_rekomendasi);
							}
						}
					}

					if ($kategori == 3)
					{
						if ($jumlah_satker > 0)
						{
							for ($b=0; $b < $jumlah_satker; $b++)
							{
								if ($temuan_id[$i] == $satker_id[$b])
								{
									$data_satker = array(
										'internal_id' 			   => $internal_id,
										'internal_kksar_id' 	   => $hasil_kksar,
										'internal_kksar_temuan_id' => $hasil_temuan,
										'satker_id' 			   => $satker[$b],
										'nilai' 			   	   => $satker_nilai[$b],
										'created_by' 	  		   => $this->auth->user_id(),
										'created_username' 		   => $this->auth->user_name(),
										'created_on' 	   		   => date('Y-m-d H:i:s', time())
									);
									$hasil_satker = $this->audit_internal_kksar_satker_model->insert($data_satker);
								}
							}
						}
					}
				}

				if($hasil_kksar)
				{
					Template::set_message('Berhasil Menyimpan KKSAR', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($hasil_kksar));
				}
				else
				{
					Template::set_message('Gagal Menyimpan KKSAR', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
				}
			}
			else
			{
				Template::set_message('Data temuan belum diisi, silahkan lengkapi terlebih dahulu', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar/'.base64_encode($internal_id).'/'.base64_encode($kategori));
			}
		}

		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT a.*, b.nama as nama_satker FROM z_audit_internal_obrik_detail a JOIN z_manajemen_auditee b ON a.satker_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.satker_id ORDER BY b.nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->satker_id] = $row->nama_satker; }
		Template::set('list_satker', $list_satker);

		$list_database_tl = array(
			'1' => 'YA',
			'0' => 'TIDAK',
		);
		Template::set('list_database_tl', $list_database_tl);

		Template::set('internal_id', $internal_id);
		Template::set('kksar_kategori', $kksar_kategori);
		Template::set('toolbar_title','Form Tambah KKSAR '.$kategori);
		Template::render('wide_simwas');
	}

	public function pelaksanaan_detail_kksar_upload_lampiran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id        = base64_decode($this->uri->segment(4));
		$internal_kksar_id  = base64_decode($this->uri->segment(5));
		$internal_temuan_id = base64_decode($this->uri->segment(6));
		$lampiran_id  	    = base64_decode($this->uri->segment(7));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$kka_id 		    = $this->input->post('kka_id');
			$internal_id	    = $this->input->post('internal_id');
			$internal_kksar_id  = $this->input->post('internal_kksar_id');
			$internal_temuan_id = $this->input->post('internal_temuan_id');
			$lampiran_id        = $this->input->post('lampiran_id');
			$keterangan         = $this->input->post('keterangan');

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
				'kode' 		  => $internal_temuan_id,
				'internal_id' => $internal_id,
				'kategori' 	  => 'KKSAR LAMPIRAN',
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
					Template::set_message('Berhasil Merubah Dokumen Lampiran KKSAR', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
				}
				else
				{
					Template::set_message('Gagal Merubah Dokumen Lampiran KKSAR', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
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
					Template::set_message('Berhasil Menambahkan Dokumen Lampiran KKSAR', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
				}
				else
				{
					Template::set_message('Gagal Menambahkan Dokumen Lampiran KKSAR', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
				}
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_kksar_id', $internal_kksar_id);
		Template::set('internal_temuan_id', $internal_temuan_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title','Upload File Pendukung KKSAR');
		Template::render();
	}

	public function pelaksanaan_detail_kksar_hapus_lampiran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$internal_kksar_id = base64_decode($this->uri->segment(5));
		$lampiran_id  	   = base64_decode($this->uri->segment(6));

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
				Template::set_message('Lampiran berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
			}
			else
			{
				Template::set_message('Lampiran gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
			}
		}
		else
		{
			Template::set_message('Lampiran tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
		}
	}

	public function pelaksanaan_detail_kksar_upload_koreksi()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$internal_kksar_id = base64_decode($this->uri->segment(5));
		$lampiran_id  	   = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("id", $lampiran_id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$kka_id 		   = $this->input->post('kka_id');
			$internal_id	   = $this->input->post('internal_id');
			$internal_kksar_id = $this->input->post('internal_kksar_id');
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
				'kode' 		  => $internal_kksar_id,
				'internal_id' => $internal_id,
				'kategori' 	  => 'KKSAR KOREKSI',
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
					Template::set_message('Berhasil Merubah Dokumen Koreksi KKSAR', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
				}
				else
				{
					Template::set_message('Gagal Merubah Dokumen Koreksi KKSAR', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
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
					Template::set_message('Berhasil Menambahkan Dokumen Koreksi KKSAR', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
				}
				else
				{
					Template::set_message('Gagal Menambahkan Dokumen Koreksi KKSAR', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
				}
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_kksar_id', $internal_kksar_id);
		Template::set('lampiran_id', $lampiran_id);
		Template::set('toolbar_title','Upload File Koreksi KKSAR');
		Template::render();
	}

	public function pelaksanaan_detail_kksar_hapus_koreksi()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$internal_kksar_id = base64_decode($this->uri->segment(5));
		$lampiran_id  	   = base64_decode($this->uri->segment(6));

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
				Template::set_message('Lampiran koreksi berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
			}
			else
			{
				Template::set_message('Lampiran koreksi gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
			}
		}
		else
		{
			Template::set_message('Lampiran koreksi tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id));
		}
	}

	public function pelaksanaan_detail_kksar_upload()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$kksar_kategori  = base64_decode($this->uri->segment(5));
		$kksar_id  		 = base64_decode($this->uri->segment(6));
		if ($kksar_kategori == 1)
		{
			$kategori = 'Sebelum Tanggapan';
			$tabs = 'kksar1';
		}
		else if ($kksar_kategori == 2)
		{
			$kategori = 'Sesudah Tanggapan';
			$tabs = 'kksar2';
		}
		else if ($kksar_kategori == 3)
		{
			$kategori = 'Final';
			$tabs = 'kksar3';
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("id", $kksar_id);
		$this->db->where("deleted", 0);
		$kksar = $this->db->get()->row();
		Template::set('kksar', $kksar);

		if ($this->input->post('submit'))
		{
			$internal_id = $this->input->post('internal_id');
			$kategori 	 = $this->input->post('kategori');
			$keterangan  = $this->input->post('keterangan');
			$kksar_id 	 = $this->input->post('kksar_id');

			//cek posisi auditor
			$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
			if ($posisi_auditor == 4)
			{
				$status = 0;
			}
			else
			{
				$status = 6;
			}

			$file					 = false;
			$config['upload_path']   = './uploads/lampiran/';
			$config['allowed_types'] = 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf';
			$config['max_size']      = 0;
			$new_name 				 = time().'_'.$_FILES["lampiran"]['name'];
			$config['file_name'] 	 = $new_name;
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
			}
			else
			{
				$nama_file = "0";
			}

			$data = array(
				'internal_id' => $internal_id,
				'tipe' 	   	  => 'UPLOAD',
				'status' 	  => $status,
				'kategori' 	  => $kategori,
				'keterangan'  => $keterangan,
			);

			if ($kksar_id != '')
			{
				if ($nama_file != "0")
				{
					$data['file_pendukung'] = $nama_file;
				}
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $kksar_id);
				$hasil = $this->db->update("z_audit_internal_kksar", $data);
				if($hasil)
				{
					Template::set_message('Berhasil Menyimpan KKSAR', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($kksar_id));
				}
				else
				{
					Template::set_message('Gagal Menyimpan KKSAR', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
				}
			}
			else
			{
				$data['file_pendukung']   = $nama_file;
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_internal_kksar_model->insert($data);
				if($hasil)
				{
					Template::set_message('Berhasil Menyimpan KKSAR', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($hasil));
				}
				else
				{
					Template::set_message('Gagal Menyimpan KKSAR', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
				}
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('kksar_kategori', $kksar_kategori);
		Template::set('kksar_id', $kksar_id);
		Template::set('toolbar_title','Form Tambah KKSAR '.$kategori);
		Template::render();
	}

	public function pelaksanaan_detail_kksar_hapus()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$id       		   = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			if ($cek->kategori == 1)
			{
				$tabs = 'kksar1';
			}
			else if ($cek->kategori == 2)
			{
				$tabs = 'kksar2';
			}
			else if ($cek->kategori == 3)
			{
				$tabs = 'kksar3';
			}

			$data['deleted']      	   = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_kksar", $data);
			if ($hasil) {
				Template::set_message('KKSAR berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
			}
			else
			{
				Template::set_message('KKSAR gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
			}
		}
		else
		{
			Template::set_message('KKSAR tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
		}
	}

	public function pelaksanaan_detail_kksar_edit()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$kksar_kategori  = base64_decode($this->uri->segment(5));
		$kksar_id  		 = base64_decode($this->uri->segment(6));
		if ($kksar_kategori == 1)
		{
			$kategori = 'Sebelum Tanggapan';
		}
		else if ($kksar_kategori == 2)
		{
			$kategori = 'Sesudah Tanggapan';
		}
		else if ($kksar_kategori == 3)
		{
			$kategori = 'Final';
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("id", $kksar_id);
		$this->db->where("deleted", 0);
		$kksar = $this->db->get()->row();
		Template::set('kksar', $kksar);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_temuan");
		$this->db->where("internal_kksar_id", $kksar_id);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$temuan = $this->db->get()->result();
		Template::set('temuan', $temuan);

		if ($this->input->post('submit'))
		{
			$kksar_id 			= $this->input->post('kksar_id');
			$internal_id 		= $this->input->post('internal_id');
			$kategori 	 		= $this->input->post('kategori');
			$database_tl 	 	= $this->input->post('database_tl');
			$judul 		 		= $this->input->post('judul');
			$nomor_temuan 		= $this->input->post('nomor_temuan');
			$nilai_temuan 		= $this->input->post('nilai_temuan');
			$kondisi 	 		= $this->input->post('kondisi');
			$kriteria 	 		= $this->input->post('kriteria');
			$sebab 		 		= $this->input->post('sebab');
			$akibat		 		= $this->input->post('akibat');
			$temuan_id 			= $this->input->post('temuan_id');
			$id_temuan 			= $this->input->post('id_temuan');
			$rekomendasi_id 	= $this->input->post('rekomendasi_id');
			$rekomendasi 		= $this->input->post('rekomendasi');
			$nomor_rekomendasi 	= $this->input->post('nomor_rekomendasi');
			$nilai_rekomendasi 	= $this->input->post('nilai_rekomendasi');
			$rekomendasi_satker = $this->input->post('rekomendasi_satker');
			$id_rekomendasi 	= $this->input->post('id_rekomendasi');

			$satker_id 			= $this->input->post('satker_id');
			$satker 			= $this->input->post('satker');
			$satker_nilai 		= $this->input->post('satker_nilai');
			$id_satker 			= $this->input->post('id_satker');

			$jumlah_temuan  	= count($judul);
			$jumlah_rekomendasi = count($rekomendasi);
			$jumlah_satker 		= count($satker);
			if ($jumlah_temuan > 0)
			{
				$data_kksar = array(
					'modified_by' 	    => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on' 	    => date('Y-m-d H:i:s', time())
				);
				$this->db->where("id", $kksar_id);
				$hasil_kksar = $this->db->update("z_audit_internal_kksar", $data_kksar);

				$data_delete_temuan['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$this->db->where("internal_kksar_id", $kksar_id);
				$hapus_temuan = $this->db->update("z_audit_internal_kksar_temuan", $data_delete_temuan);
				for ($i=0; $i < $jumlah_temuan; $i++)
				{
					$data_temuan = array(
						'internal_id' 		=> $internal_id,
						'internal_kksar_id' => $kksar_id,
						'judul_temuan' 	    => $judul[$i],
						'nomor_temuan' 	    => $nomor_temuan[$i],
					);

					if ($kategori == 3 || $kategori == 2)
					{
						if ($kategori == 3)
						{
							$data_temuan['database_tl'] = $database_tl[$i];
							$data_temuan['nilai_temuan'] = $nilai_temuan[$i];
						}
						else
						{
							$data_temuan['nilai_temuan'] = $nilai_temuan[$i];
							$data_temuan['kondisi']  = $kondisi[$i];
							$data_temuan['kriteria'] = $kriteria[$i];
							$data_temuan['sebab']    = $sebab[$i];
							$data_temuan['akibat']   = $akibat[$i];
						}
					}
					else
					{
						$data_temuan['kondisi']  = $kondisi[$i];
						$data_temuan['kriteria'] = $kriteria[$i];
						$data_temuan['sebab']    = $sebab[$i];
						$data_temuan['akibat']   = $akibat[$i];
					}

					if ($id_temuan[$i] != '')
					{
						$data_temuan['deleted'] = 0;
						$data_temuan['modified_by']       = $this->auth->user_id();
						$data_temuan['modified_username'] = $this->auth->user_name();
						$data_temuan['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $id_temuan[$i]);
						$hasil_temuan = $this->db->update("z_audit_internal_kksar_temuan", $data_temuan);
						$internal_kksar_temuan_id = $id_temuan[$i];
					}
					else
					{
						$data_temuan['created_by']       = $this->auth->user_id();
						$data_temuan['created_username'] = $this->auth->user_name();
						$data_temuan['created_on']       = date('Y-m-d H:i:s', time());
						$hasil_temuan = $this->audit_internal_kksar_temuan_model->insert($data_temuan);
						$internal_kksar_temuan_id = $hasil_temuan;
					}

					if ($jumlah_rekomendasi > 0)
					{
						$data_delete_rekomendasi['deleted'] = 1;
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_kksar_id", $kksar_id);
						$this->db->where("internal_kksar_temuan_id", $id_temuan[$i]);
						$hapus_rekomendasi = $this->db->update("z_audit_internal_kksar_rekomendasi", $data_delete_rekomendasi);
						for ($a=0; $a < $jumlah_rekomendasi; $a++)
						{
							if ($temuan_id[$i] == $rekomendasi_id[$a])
							{
								$data_rekomendasi = array(
									'internal_id' 			   => $internal_id,
									'internal_kksar_id' 	   => $kksar_id,
									'internal_kksar_temuan_id' => $internal_kksar_temuan_id,
									'nomor_rekomendasi' 	   => $nomor_rekomendasi[$a],
									'rekomendasi' 			   => $rekomendasi[$a],
								);

								if ($kategori == 3 || $kategori == 2)
								{
									$data_rekomendasi['nilai_rekomendasi'] = $nilai_rekomendasi[$a];
								}

								if ($kategori == 3)
								{
									$data_rekomendasi['satker_id'] = $rekomendasi_satker[$a];
								}

								if ($id_rekomendasi[$a] != '')
								{
									$data_rekomendasi['deleted'] = 0;
									$data_rekomendasi['modified_by']       = $this->auth->user_id();
									$data_rekomendasi['modified_username'] = $this->auth->user_name();
									$data_rekomendasi['modified_on']       = date('Y-m-d H:i:s', time());
									$this->db->where("id", $id_rekomendasi[$a]);
									$hasil_rekomendasi = $this->db->update("z_audit_internal_kksar_rekomendasi", $data_rekomendasi);
								}
								else
								{
									$data_rekomendasi['created_by']       = $this->auth->user_id();
									$data_rekomendasi['created_username'] = $this->auth->user_name();
									$data_rekomendasi['created_on']       = date('Y-m-d H:i:s', time());
									$hasil_rekomendasi = $this->audit_internal_kksar_rekomendasi_model->insert($data_rekomendasi);
								}
							}
						}
					}

					if ($kategori == 3)
					{
						if ($jumlah_satker > 0)
						{
							$this->db->select("*", false);
							$this->db->from("z_audit_internal_kksar_satker");
							$this->db->where("internal_id", $internal_id);
							$this->db->where("internal_kksar_id", $kksar_id);
							$this->db->where("internal_kksar_temuan_id", $id_temuan[$i]);
							$this->db->where("deleted", 0);
							$cek_satker = $this->db->get()->row();
							if ($cek_satker)
							{
								$data_delete_satker['deleted'] = 1;
								$this->db->where("internal_id", $internal_id);
								$this->db->where("internal_kksar_id", $kksar_id);
								$this->db->where("internal_kksar_temuan_id", $id_temuan[$i]);
								$hapus_satker = $this->db->update("z_audit_internal_kksar_satker", $data_delete_satker);
								for ($b=0; $b < $jumlah_satker; $b++)
								{
									if ($temuan_id[$i] == $satker_id[$b])
									{
										$data_satker = array(
											'internal_id' 			   => $internal_id,
											'internal_kksar_id' 	   => $kksar_id,
											'internal_kksar_temuan_id' => $internal_kksar_temuan_id,
											'satker_id' 			   => $satker[$b],
											'nilai' 			   	   => $satker_nilai[$b],
										);

										if ($id_satker[$b] != '')
										{
											$data_satker['deleted'] = 0;
											$data_satker['modified_by']       = $this->auth->user_id();
											$data_satker['modified_username'] = $this->auth->user_name();
											$data_satker['modified_on']       = date('Y-m-d H:i:s', time());
											$this->db->where("id", $id_satker[$b]);
											$hasil_satker = $this->db->update("z_audit_internal_kksar_satker", $data_satker);
										}
										else
										{
											$data_satker['created_by']       = $this->auth->user_id();
											$data_satker['created_username'] = $this->auth->user_name();
											$data_satker['created_on']       = date('Y-m-d H:i:s', time());
											$hasil_satker = $this->audit_internal_kksar_satker_model->insert($data_satker);
										}
									}
								}
							}
							else
							{
								for ($b=0; $b < $jumlah_satker; $b++)
								{
									if ($temuan_id[$i] == $satker_id[$b])
									{
										$data_satker = array(
											'internal_id' 			   => $internal_id,
											'internal_kksar_id' 	   => $kksar_id,
											'internal_kksar_temuan_id' => $internal_kksar_temuan_id,
											'satker_id' 			   => $satker[$b],
											'nilai' 			   	   => $satker_nilai[$b],
											'created_by' 	  		   => $this->auth->user_id(),
											'created_username' 		   => $this->auth->user_name(),
											'created_on' 	   		   => date('Y-m-d H:i:s', time())
										);
										$hasil_satker = $this->audit_internal_kksar_satker_model->insert($data_satker);
									}
								}
							}
						}
					}
				}

				if($hasil_kksar)
				{
					Template::set_message('Berhasil Menyimpan KKSAR', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($kksar_id));
				}
				else
				{
					Template::set_message('Gagal Menyimpan KKSAR', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
				}
			}
			else
			{
				Template::set_message('Data temuan belum diisi, silahkan lengkapi terlebih dahulu', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_edit/'.base64_encode($internal_id).'/'.base64_encode($kategori).'/'.base64_encode($kksar_id));
			}
		}

		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT a.*, b.nama as nama_satker FROM z_audit_internal_obrik_detail a JOIN z_manajemen_auditee b ON a.satker_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.satker_id ORDER BY b.nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->satker_id] = $row->nama_satker; }
		Template::set('list_satker', $list_satker);

		$list_database_tl = array(
			'1' => 'YA',
			'0' => 'TIDAK',
		);
		Template::set('list_database_tl', $list_database_tl);

		Template::set('internal_id', $internal_id);
		Template::set('kksar_kategori', $kksar_kategori);
		Template::set('kksar_id', $kksar_id);
		Template::set('toolbar_title','Form Ubah KKSAR '.$kategori);
		Template::render('wide_simwas');
	}

	public function pelaksanaan_detail_kksar_reinput()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id     = base64_decode($this->uri->segment(4));
		$kksar_kategori  = base64_decode($this->uri->segment(5));

		if ($kksar_kategori == 3)
		{
			$status = 0;
		}
		else if ($kksar_kategori == 2)
		{
			$status = 0;
		}
		else
		{
			//cek posisi auditor
			$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
			if ($posisi_auditor == 4)
			{
				$status = 0;
			}
			else
			{
				$status = 6;
			}
		}

		if ($kksar_kategori == 1)
		{
			$tabs = 'kksar1';
		}
		else if ($kksar_kategori == 2)
		{
			$tabs = 'kksar2';
		}
		else if ($kksar_kategori == 3)
		{
			$tabs = 'kksar3';
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$this->db->where("kategori", 1);
		$this->db->where("status IN ('2','4','11')");
		$this->db->order_by("id","DESC");
		$kksar = $this->db->get()->result_array();
		$jumlah_kksar = count($kksar);
		if ($jumlah_kksar > 0)
		{
			if ($kksar[0]['tipe'] == 'INPUT')
			{
				$data_kksar = array(
					'internal_id' 		=> $internal_id,
					'tipe' 	   		   => 'INPUT',
					'kategori' 		   => $kksar_kategori,
					'created_by' 	   => $this->auth->user_id(),
					'created_username' => $this->auth->user_name(),
					'created_on' 	   => date('Y-m-d H:i:s', time())
				);
				if ($kksar_kategori == 3)
				{
					$data_kksar['status'] = 11;
				}
				else
				{
					$data_kksar['status'] = $status;
				}
				$hasil_kksar = $this->audit_internal_kksar_model->insert($data_kksar);
			}
			else
			{
				if ($kksar_kategori == 3)
				{
					Template::set_message('KKSAR berupa data yang di upload, Silahkan isi data KKSAR Final', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar/'.base64_encode($internal_id).'/'.base64_encode(3));
				}
				else
				{
					Template::set_message('KKSAR berupa data yang di upload, Silahkan isi data KKSAR Setelah Tanggapan', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar/'.base64_encode($internal_id).'/'.base64_encode(2));
				}
			}

			for ($x=0; $x < $jumlah_kksar; $x++)
			{
				if ($kksar[$x]['tipe'] == 'UPLOAD')
				{
					$data_kksar = array(
						'internal_id' 	   => $internal_id,
						'tipe' 	   		   => $kksar[$x]['tipe'],
						'kategori' 		   => $kksar_kategori,
						'status' 		   => $status,
						'file_pendukung'   => $kksar[$x]['file_pendukung'],
						'keterangan'       => $kksar[$x]['keterangan'],
						'created_by' 	   => $this->auth->user_id(),
						'created_username' => $this->auth->user_name(),
						'created_on' 	   => date('Y-m-d H:i:s', time())
					);
					$hasil_kksar = $this->audit_internal_kksar_model->insert($data_kksar);
				}

				$this->db->select("*", false);
				$this->db->from("z_audit_internal_kksar_temuan");
				$this->db->where("internal_kksar_id", $kksar[$x]['id']);
				$this->db->where("internal_id", $internal_id);
				$this->db->where("deleted", 0);
				$temuan = $this->db->get()->result_array();
				$jumlah_temuan = count($temuan);
				if ($jumlah_temuan > 0)
				{
					for ($i=0; $i < $jumlah_temuan; $i++)
					{
						$data_temuan = array(
							'internal_id' 		=> $internal_id,
							'internal_kksar_id' => $hasil_kksar,
							'judul_temuan' 	    => $temuan[$i]['judul_temuan'],
							'nilai_temuan' 	    => $temuan[$i]['nilai_temuan'],
							'kondisi' 		    => $temuan[$i]['kondisi'],
							'kriteria' 		    => $temuan[$i]['kriteria'],
							'sebab' 		    => $temuan[$i]['sebab'],
							'akibat' 		    => $temuan[$i]['akibat'],
							'created_by' 	    => $this->auth->user_id(),
							'created_username'  => $this->auth->user_name(),
							'created_on' 	    => date('Y-m-d H:i:s', time())
						);
						$hasil_temuan = $this->audit_internal_kksar_temuan_model->insert($data_temuan);

						$this->db->select("*", false);
						$this->db->from("z_audit_internal_kksar_rekomendasi");
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_kksar_id", $kksar[$x]['id']);
						$this->db->where("internal_kksar_temuan_id", $temuan[$i]['id']);
						$this->db->where("deleted", 0);
						$rekomendasi = $this->db->get()->result_array();
						$jumlah_rekomendasi = count($rekomendasi);
						if ($jumlah_rekomendasi > 0)
						{
							for ($a=0; $a < $jumlah_rekomendasi; $a++)
							{
								$data_rekomendasi = array(
									'internal_id' 			   => $internal_id,
									'internal_kksar_id' 	   => $hasil_kksar,
									'internal_kksar_temuan_id' => $hasil_temuan,
									'rekomendasi' 			   => $rekomendasi[$a]['rekomendasi'],
									'nilai_rekomendasi' 	   => $rekomendasi[$a]['nilai_rekomendasi'],
									'created_by' 	  		   => $this->auth->user_id(),
									'created_username' 		   => $this->auth->user_name(),
									'created_on' 	   		   => date('Y-m-d H:i:s', time())
								);
								$hasil_rekomendasi = $this->audit_internal_kksar_rekomendasi_model->insert($data_rekomendasi);
							}
						}

						// $this->db->select("*", false);
						// $this->db->from("z_audit_internal_kksar_tanggapan");
						// $this->db->where("internal_id", $internal_id);
						// $this->db->where("internal_kksar_id", $kksar[$x]['id']);
						// $this->db->where("internal_kksar_temuan_id", $temuan[$i]['id']);
						// $this->db->where("deleted", 0);
						// $tanggapan = $this->db->get()->result_array();
						// $jumlah_tanggapan = count($tanggapan);
						// if ($jumlah_tanggapan > 0)
						// {
						// 	for ($b=0; $b < $jumlah_tanggapan; $b++)
						// 	{
						// 		$data_tanggapan = array(
						// 			'internal_id' 			   => $internal_id,
						// 			'internal_kksar_id' 	   => $hasil_kksar,
						// 			'internal_kksar_temuan_id' => $hasil_temuan,
						// 			'tipe' 			           => $tanggapan[$b]['tipe'],
						// 			'file_pendukung' 		   => $tanggapan[$b]['file_pendukung'],
						// 			'keterangan' 			   => $tanggapan[$b]['keterangan'],
						// 			'status' 	   			   => $tanggapan[$b]['status'],
						// 			'created_by' 	  		   => $this->auth->user_id(),
						// 			'created_username' 		   => $this->auth->user_name(),
						// 			'created_on' 	   		   => date('Y-m-d H:i:s', time())
						// 		);
						// 		$hasil_tanggapan = $this->audit_internal_kksar_tanggapan_model->insert($data_tanggapan);
						// 	}
						// }

						// $this->db->select("*", false);
						// $this->db->from("z_audit_internal_kksar_tanggapan");
						// $this->db->where("internal_id", $internal_id);
						// $this->db->where("internal_kksar_id", $kksar[$x]['id']);
						// $this->db->where("internal_kksar_temuan_id", 0);
						// $this->db->where("deleted", 0);
						// $tanggapan_upload = $this->db->get()->result_array();
						// $jumlah_tanggapan_upload = count($tanggapan_upload);
						// if ($jumlah_tanggapan_upload > 0)
						// {
						// 	for ($b=0; $b < $jumlah_tanggapan_upload; $b++)
						// 	{
						// 		$data_tanggapan_upload = array(
						// 			'internal_id' 			   => $internal_id,
						// 			'internal_kksar_id' 	   => $hasil_kksar,
						// 			'internal_kksar_temuan_id' => 0,
						// 			'tipe' 			           => $tanggapan_upload[$b]['tipe'],
						// 			'file_pendukung' 		   => $tanggapan_upload[$b]['file_pendukung'],
						// 			'keterangan' 			   => $tanggapan_upload[$b]['keterangan'],
						// 			'status' 	   			   => $tanggapan_upload[$b]['status'],
						// 			'created_by' 	  		   => $this->auth->user_id(),
						// 			'created_username' 		   => $this->auth->user_name(),
						// 			'created_on' 	   		   => date('Y-m-d H:i:s', time())
						// 		);
						// 		$hasil_tanggapan_upload = $this->audit_internal_kksar_tanggapan_model->insert($data_tanggapan_upload);
						// 	}
						// }

						// $this->db->select("*", false);
						// $this->db->from("z_audit_internal_kksar_rtl");
						// $this->db->where("internal_id", $internal_id);
						// $this->db->where("internal_kksar_id", $kksar[$x]['id']);
						// $this->db->where("internal_kksar_temuan_id", $temuan[$i]['id']);
						// $this->db->where("deleted", 0);
						// $rtl = $this->db->get()->result_array();
						// $jumlah_rtl = count($rtl);
						// if ($jumlah_rtl > 0)
						// {
						// 	for ($c=0; $c < $jumlah_rtl; $c++)
						// 	{
						// 		$data_rtl = array(
						// 			'internal_id' 			   => $internal_id,
						// 			'internal_kksar_id' 	   => $hasil_kksar,
						// 			'internal_kksar_temuan_id' => $hasil_temuan,
						// 			'uraian' 			       => $rtl[$c]['uraian'],
						// 			'pic' 		   			   => $rtl[$c]['pic'],
						// 			'deadline' 			   	   => $rtl[$c]['deadline'],
						// 			'status' 	   			   => $rtl[$c]['status'],
						// 			'created_by' 	  		   => $this->auth->user_id(),
						// 			'created_username' 		   => $this->auth->user_name(),
						// 			'created_on' 	   		   => date('Y-m-d H:i:s', time())
						// 		);
						// 		$hasil_rtl = $this->audit_internal_kksar_rtl_model->insert($data_rtl);
						// 	}
						// }
					}
				}
			}

			if($hasil_kksar)
			{
				Template::set_message('Berhasil Menyimpan KKSAR', 'success');
				if ($kksar[0]['tipe'] == 'INPUT')
				{
					if ($kksar_kategori == 3 || $kksar_kategori == 2)
					{
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_edit/'.base64_encode($internal_id).'/'.base64_encode($kksar_kategori).'/'.base64_encode($hasil_kksar));
					}
					else
					{
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($hasil_kksar));
					}
				}
				else
				{
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
				}
			}
			else
			{
				Template::set_message('Gagal Menyimpan KKSAR', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
			}
		}
		else
		{
			Template::set_message('Data tidak tersedia atau belum approval Dalnis dan Daltu', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
		}
	}

	public function pelaksanaan_detail_kksar_manage()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$internal_kksar_id = base64_decode($this->uri->segment(5));
		$tipe 			   = base64_decode($this->uri->segment(6));

		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		//cek intruksi KT
		$intruksi_kksar1 = $this->audit_internal_model->cek_intruksi_kksar($internal_id, $this->auth->user_id(), 1);
		Template::set('intruksi_kksar1', $intruksi_kksar1);

		//cek intruksi KT
		$intruksi_kksar3 = $this->audit_internal_model->cek_intruksi_kksar($internal_id, $this->auth->user_id(), 3);
		Template::set('intruksi_kksar3', $intruksi_kksar3);

		//cek daltu
		$cek_posisi_daltu = $this->audit_internal_model->cek_posisi($internal_id, 2);
		Template::set('cek_posisi_daltu', $cek_posisi_daltu);

		//cek dalnis
		$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($internal_id, 3);
		Template::set('cek_posisi_dalnis', $cek_posisi_dalnis);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("id", $internal_kksar_id);
		$this->db->where("deleted", 0);
		$kksar = $this->db->get()->row();
		Template::set('kksar', $kksar);

		if (!$kksar)
		{
			Template::set_message('KKSAR tidak tersedia atau sudah dihapus', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
		}

		if ($kksar->kategori == 1)
		{
			$kategori = 'Sebelum Tanggapan';
			$tentang = 'PENGAJUAN KKSAR1';
		}
		else if ($kksar->kategori == 2)
		{
			$kategori = 'Setelah Tanggapan';
			$tentang = 'PENGAJUAN KKSAR2';
		}
		else if ($kksar->kategori == 3)
		{
			$kategori = 'Final';
			$tentang = 'PENGAJUAN KKSAR3';
		}

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_temuan");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_kksar_id", $internal_kksar_id);
		$this->db->where("deleted", 0);
		$temuan = $this->db->get()->result();
		Template::set('temuan', $temuan);

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", $tentang);
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $internal_kksar_id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("tentang", $tentang);
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $internal_kksar_id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_audit_internal_lampiran a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.kode", $internal_kksar_id);
		$this->db->where("a.kategori", "KKSAR KOREKSI");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on","DESC");
		$lampiran_koreksi = $this->db->get()->result();
		Template::set('lampiran_koreksi', $lampiran_koreksi);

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

		if ($this->input->post('ajukan'))
		{
			$this->save_pengajuan_kksar(6);
		}

		if ($this->input->post('ajukan_kt'))
		{
			$this->save_pengajuan_kksar(1);
		}

		if ($this->input->post('ajukan_dalnis'))
		{
			$this->save_pengajuan_kksar(2);
		}

		if ($this->input->post('tolak_dalnis'))
		{
			$this->save_pengajuan_kksar(3);
		}

		if ($this->input->post('terima_daltu'))
		{
			$this->save_pengajuan_kksar(4);
		}

		if ($this->input->post('tolak_daltu'))
		{
			$this->save_pengajuan_kksar(5);
		}

		if ($this->input->post('ajukan_inspektur'))
		{
			$this->save_pengajuan_kksar(10);
		}

		if ($this->input->post('terima_inspektur'))
		{
			$this->save_pengajuan_kksar(11);
		}

		if ($this->input->post('tidak_setuju_dalnis'))
		{
			$this->save_pengajuan_kksar(8);
		}

		if ($this->input->post('tidak_setuju_daltu'))
		{
			$this->save_pengajuan_kksar(9);
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_kksar_id', $internal_kksar_id);
		Template::set('tipe', $tipe);
		Template::set('toolbar_title','Form Manage KKSAR '.$kategori);
		Template::render('wide_simwas');
	}

	public function pelaksanaan_detail_kksar_intruksi()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$kategori 		   = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_instruksi");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", $kategori);
		$this->db->where("deleted", 0);
		$kksar_instruksi = $this->db->get()->result();
		Template::set('kksar_instruksi', $kksar_instruksi);

		if ($kategori == 1)
		{
			$kategori_kksar = 'Sebelum Tanggapan';
			$tabs = 'kksar1';
		}
		else if ($kategori == 2)
		{
			$kategori_kksar = 'Sesudah Tanggapan';
			$tabs = 'kksar2';
		}
		else if ($kategori == 3)
		{
			$kategori_kksar = 'Final';
			$tabs = 'kksar3';
		}
		else if ($kategori == 4)
		{
			$kategori_kksar = 'Obrik';
			$tabs = 'obrik';
		}

		if ($this->input->post('submit'))
		{
			$id     		= $this->input->post('id');
			$internal_id    = $this->input->post('internal_id');
			$kategori       = $this->input->post('kategori');
			$auditor_id     = $this->input->post('auditor_id');
			$jumlah_auditor = count($auditor_id);
			if ($jumlah_auditor > 0)
			{
				$data_delete['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$this->db->where("kategori", $kategori);
				$hapus = $this->db->update("z_audit_internal_instruksi", $data_delete);
				if ($hapus)
				{
					for ($i=0; $i < $jumlah_auditor; $i++)
					{
						if ($id[$i] != '')
						{
							$data = array(
								"internal_id"          => $internal_id,
								"auditor_id"	       => $auditor_id[$i],
								"kategori"		   	   => $kategori,
								"deleted"	  		   => 0,
								"modified_by"          => $this->auth->user_id(),
								"modified_username"    => $this->auth->user_name(),
								"modified_on"          => date('Y-m-d H:i:s', time()),
							);
							$this->db->where("id", $id[$i]);
							$hasil = $this->db->update("z_audit_internal_instruksi", $data);

							$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs;

							$this->db->select("users_id", false);
							$this->db->from("z_manajemen_auditor");
							$this->db->where("id", $auditor_id[$i]);
							$cek_user = $this->db->get()->row();

							Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('PENAMBAHAN INSTRUKSI'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($cek_user->users_id), base64_encode('Penambahan Instruksi KKSAR'), base64_encode('Anda telah di instruksikan oleh KT untuk menginput KKSAR, Terimakasih'), base64_encode($url));
						}
						else
						{
							$data = array(
								"internal_id"         => $internal_id,
								"auditor_id"	      => $auditor_id[$i],
								"kategori"		      => $kategori,
								"created_by"          => $this->auth->user_id(),
								"created_username"    => $this->auth->user_name(),
								"created_on"          => date('Y-m-d H:i:s', time()),
							);
							$hasil = $this->audit_internal_instruksi_model->insert($data);
						}
					}
					if ($hasil)
					{
						Template::set_message('Instruksi berhasil disimpan', 'success');
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
					}
					else
					{
						Template::set_message('Instruksi gagal disimpan', 'error');
						Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
					}
				}
			}
			else
			{
				Template::set_message('Instruksi gagal disimpan, silahkan tambah auditor terlebih dahulu', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
			}

		}

		$list_auditor[''] = 'Pilih Auditor';
		$query_auditor = $this->db->query("SELECT a.*, b.nama as auditor_nama, c.posisi_name FROM z_audit_internal_auditor a LEFT JOIN z_manajemen_auditor b ON a.auditor_id = b.id LEFT JOIN z_parameter_pengawasan_posisi c ON a.posisi_id = c.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' AND a.posisi_id = 4 ORDER BY b.nama")->result();
		foreach ($query_auditor as $row) { $list_auditor[$row->auditor_id] = $row->auditor_nama.' ('.$row->posisi_name.')'; }
		Template::set('list_auditor', $list_auditor);

		Template::set('internal_id', $internal_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Form Manage Instruksi '.$kategori_kksar);
		Template::render();
	}

	public function save_pengajuan_kksar($status)
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	   = $this->input->post('internal_id');
		$internal_kksar_id = $this->input->post('internal_kksar_id');
		$created_by 	   = $this->input->post('created_by');
		$kategori 	   	   = $this->input->post('kategori');
		$komentar 	 	   = $this->input->post('komentar');

		if ($kategori == 1)
		{
			$tentang = 'PENGAJUAN KKSAR1';
			$tabs = 'kksar1';
		}
		else if ($kategori == 2)
		{
			$tentang = 'PENGAJUAN KKSAR2';
			$tabs = 'kksar2';
		}
		else
		{
			$tentang = 'PENGAJUAN KKSAR3';
			$tabs = 'kksar3';
		}

		$data = array(
			'status'        	=> $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $internal_kksar_id);
		$hasil = $this->db->update("z_audit_internal_kksar", $data);
		if ($hasil)
		{
			if ($status == 6)
			{
				//ketua tim
				$receiver = 1;
				$subject = 'Pengajuan KKSAR Anggota Tim';
				$isi = 'Pengajuan KKSAR berhasil diajukan ke Ketua Tim';
				$success = 'KKSAR telah berhasil diajukan ke Ketua Tim';
				$error = 'KKSAR telah Gagal Diajukan Ke Pe Ketua Tim';
			}
			else if ($status == 7)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penolakan KKSAR Anggota Tim';
				$isi = 'Penolakan KKSAR berhasil ditolak';
				$success = 'KKSAR telah berhasil ditolak';
				$error = 'KKSAR telah Gagal Ditolak';
			}
			else if ($status == 1)
			{
				//cek dalnis
				$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($internal_id, 3);
				if ($cek_posisi_dalnis)
				{
					//pengendali teknis
					$receiver = 3;
					$subject = 'Pengajuan KKSAR Ketua Tim';
					$isi = 'Pengajuan KKSAR berhasil diajukan ke Pengendali Mutu';
					$success = 'KKSAR telah berhasil diajukan ke Pengendali Mutu';
					$error = 'KKSAR telah Gagal Diajukan Ke Pengendali Mutu';
				}
				else
				{
					//pengendali mutu
					$receiver = 2;
					$subject = 'Pengajuan KKSAR Ketua Tim';
					$isi = 'Pengajuan KKSAR berhasil diajukan ke Pengendali Mutu';
					$success = 'KKSAR telah berhasil diajukan ke Pengendali Mutu';
					$error = 'KKSAR telah Gagal Diajukan Ke Pengendali Mutu';
				}
			}
			else if ($status == 2)
			{
				//pengendali mutu
				$receiver = 2;
				$subject = 'Pengajuan KKSAR Pengendali Teknis';
				$isi = 'Pengajuan KKSAR berhasil diajukan ke Pengendali Mutu';
				$success = 'KKSAR telah berhasil diajukan ke Pengendali Mutu';
				$error = 'KKSAR telah gagal diajukan ke Pengendali Mutu';
			}
			else if ($status == 3)
			{
				//pengendali mutu
				$receiver = 1;
				$subject = 'Penolakan KKSAR Pengendali Teknis';
				$isi = 'Pengajuan KKSAR telah ditolak oleh Pengendali Teknis';
				$success = 'KKSAR telah berhasil ditolak';
				$error = 'KKSAR telah gagal ditolak';
			}
			else if ($status == 4)
			{
				//ketua tim
				$receiver = 1;
				$subject = 'Penerimaan KKSAR Pengendali Mutu';
				$isi = 'Pengajuan KKSAR berhasil disetujui';
				$success = 'KKSAR telah berhasil disetujui';
				$error = 'KKSAR telah gagal disetujui';
			}
			else if ($status == 5)
			{
				//ketua tim
				$receiver = 1;
				$subject = 'Penolakan KKSAR Pengendali Mutu';
				$isi = 'Penolakan KKSAR Pengendali Mutu';
				$success = 'KKSAR telah berhasil ditolak';
				$error = 'KKSAR telah gagal ditolak';
			}
			else if ($status == 8)
			{
				//penanggung jawab
				$receiver = 7;
				$subject = 'Pengajuan KKSAR Ketua Tim, Tidak Setuju Dengan Dalnis';
				$isi = 'Pengajuan KKSAR berhasil diajukan ke Penanggung Jawab';
				$success = 'KKSAR telah berhasil diajukan ke Penanggung Jawab';
				$error = 'KKSAR telah Gagal Diajukan Ke Penanggung Jawab';
			}
			else if ($status == 9)
			{
				//penanggung jawab
				$receiver = 7;
				$subject = 'Pengajuan KKSAR Ketua Tim, Tidak Setuju Dengan Daltu';
				$isi = 'Pengajuan KKSAR berhasil diajukan ke Penanggung Jawab';
				$success = 'KKSAR telah berhasil diajukan ke Penanggung Jawab';
				$error = 'KKSAR telah Gagal Diajukan Ke Penanggung Jawab';
			}
			else if ($status == 10)
			{
				//penanggung jawab
				$receiver = 7;
				$subject = 'Pengajuan KKSAR';
				$isi = 'Pengajuan KKSAR berhasil diajukan ke Penanggung Jawab';
				$success = 'KKSAR telah berhasil diajukan ke Penanggung Jawab';
				$error = 'KKSAR telah Gagal Diajukan Ke Penanggung Jawab';
			}
			else if ($status == 11)
			{
				//ketua tim
				$receiver = 1;
				$subject = 'Penerimaan KKSAR Penanggung Jawab';
				$isi = 'Pengajuan KKSAR berhasil disetujui Penanggung Jawab';
				$success = 'KKSAR telah berhasil disetujui';
				$error = 'KKSAR telah Gagal disetujui';
			}

			$this->db->select("a.*, b.users_id", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->where("a.internal_id", $internal_id);
			$this->db->where("a.posisi_id", $receiver);
			$cek_user = $this->db->get()->row();
			$users_id = $cek_user->users_id;

			$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_manage/'.base64_encode($internal_id).'/'.base64_encode($internal_kksar_id);

			if ($komentar != '')
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_kksar_id), base64_encode('NORMAL'), base64_encode($tentang), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($komentar), base64_encode($url));
			}
			else
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_kksar_id), base64_encode('NORMAL'), base64_encode($tentang), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($isi), base64_encode($url));
			}
			Template::set_message($success, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
		}
		else
		{
			Template::set_message($error, 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.$tabs);
		}
	}

	public function pelaksanaan_detail_kksar_cetak()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	   = base64_decode($this->uri->segment(4));
		$internal_kksar_id = base64_decode($this->uri->segment(5));

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal a");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_surat_tugas");
		$this->db->where("internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("id", $internal_kksar_id);
		$this->db->where("deleted", 0);
		$kksar = $this->db->get()->row();
		Template::set('kksar', $kksar);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_temuan");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_kksar_id", $internal_kksar_id);
		$this->db->where("deleted", 0);
		$temuan = $this->db->get()->result();
		Template::set('temuan', $temuan);

		if ($kategori == 1)
		{
			$kategori_kksar = 'Sebelum Tanggapan';
		}
		else if ($kategori == 2)
		{
			$kategori_kksar = 'Sesudah Tanggapan';
		}
		else if ($kategori == 3)
		{
			$kategori_kksar = 'Final';
		}

		$fileName = 'laporan_dhp.doc';
		header('Content-Type: application/vnd.ms-word');
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0');
		Template::set('kategori_kksar', $kategori_kksar);
		Template::render('print_layout');
	}

	public function pelaksanaan_detail_kksar_cetak_all()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$tipe        = base64_decode($this->uri->segment(5));

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal a");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_surat_tugas");
		$this->db->where("internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_kksar_temuan a");
		$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id");
		$this->db->where("a.internal_id", $internal_id);
		if ($tipe == 'kksar1')
		{
			$this->db->where("b.kategori", "1");
		}
		else if ($tipe == 'kksar2')
		{
			$this->db->where("b.kategori", "2");
		}
		else if ($tipe == 'kksar3')
		{
			$this->db->where("b.kategori", "3");
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$temuan = $this->db->get()->result();
		Template::set('temuan', $temuan);

		$this->db->select("a.*, b.nama as auditor_nama, c.posisi_name", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("c.posisi_sort");
		$this->db->order_by("b.nama");
		$susunan_tim = $this->db->get()->result();
		Template::set('susunan_tim', $susunan_tim);

		$this->db->select("a.*, b.nama as satker", false);
		$this->db->from("z_audit_internal_obrik_detail a");
		$this->db->join("z_manajemen_auditee b","a.satker_id = b.id");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$obrik = $this->db->get()->result();
		Template::set('obrik', $obrik);

		if ($tipe == 'kksar1')
		{
			$kategori_kksar = 'Sebelum Tanggapan';
			$fileName = 'laporan_dhp_all.doc';
		}
		else if ($tipe == 'kksar2')
		{
			$kategori_kksar = 'Sesudah Tanggapan';
			$fileName = 'laporan_draft_kksar.doc';
		}
		else if ($tipe == 'kksar3')
		{
			$kategori_kksar = 'Final';
			$fileName = 'laporan_final_kksar.doc';
		}

		header('Content-Type: application/vnd.ms-word');
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0');
		Template::set('internal_id', $internal_id);
		Template::set('kategori_kksar', $kategori_kksar);
		if ($tipe == 'kksar1')
		{
			Template::set_view('manajemen/pelaksanaan_detail_kksar1_cetak_all');
		}
		else if ($tipe == 'kksar2')
		{
			Template::set_view('manajemen/pelaksanaan_detail_kksar2_cetak_all');
		}
		else if ($tipe == 'kksar3')
		{
			Template::set_view('manajemen/pelaksanaan_detail_kksar3_cetak_all');
		}
		Template::render('print_layout');
	}

	public function pelaksanaan_detail_kksar_tanggapan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id  = base64_decode($this->uri->segment(4));
		$tipe 		  = base64_decode($this->uri->segment(5));
		$kategori     = base64_decode($this->uri->segment(6));
		$tanggapan_id = base64_decode($this->uri->segment(7));

		if ($tanggapan_id)
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_kksar_tanggapan");
			$this->db->where("id", $tanggapan_id);
			$this->db->where("deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);
		}

		if ($this->input->post('submit') || $this->input->post('kirim'))
		{
			$status = 0;

			if ($this->input->post('submit'))
			{
				$status = 0;
			}

			if ($this->input->post('kirim'))
			{
				$status = 1;
			}

			$tanggapan_id     		  = $this->input->post('tanggapan_id');
			$internal_id    		  = $this->input->post('internal_id');
			$tipe    				  = $this->input->post('tipe');
			$internal_kksar_temuan_id = $this->input->post('internal_kksar_temuan_id');
			$keterangan     		  = $this->input->post('keterangan');

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_kksar_temuan");
			$this->db->where("id", $internal_kksar_temuan_id);
			$this->db->where("deleted", 0);
			$cek_temuan = $this->db->get()->row();
			if ($cek_temuan)
			{
				$internal_kksar_id = $cek_temuan->internal_kksar_id;
			}
			else
			{
				$internal_kksar_id = 0;
			}

			if ($tipe == 'UPLOAD')
			{
				$file					 = false;
				$config['upload_path']   = './uploads/lampiran/';
				$config['allowed_types'] = 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf';
				$config['max_size']      = 0;
				$new_name 				 = time().'_'.$_FILES["lampiran"]['name'];
				$config['file_name'] 	 = $new_name;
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
				}
				else
				{
					$nama_file = "0";
				}

				$data = array(
					"internal_id"         => $internal_id,
					"file_pendukung"	  => $nama_file,
					"tipe"	              => $tipe,
					"keterangan"	      => $keterangan,
					"status"	          => $status,
					"internal_kksar_id"   => $internal_kksar_id,
					"created_by"          => $this->auth->user_id(),
					"created_username"    => $this->auth->user_name(),
					"created_on"          => date('Y-m-d H:i:s', time()),
				);
				$hasil = $this->audit_internal_kksar_tanggapan_model->insert($data);
			}
			else
			{
				$data = array(
					"internal_id"         	   => $internal_id,
					"internal_kksar_id"        => $internal_kksar_id,
					"internal_kksar_temuan_id" => $internal_kksar_temuan_id,
					"file_pendukung"	       => 0,
					"tipe"	              	   => $tipe,
					"keterangan"	      	   => $keterangan,
					"status"	               => $status,
				);

				if ($tanggapan_id != '')
				{
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $tanggapan_id);
					$hasil = $this->db->update("z_audit_internal_kksar_tanggapan", $data);
				}
				else
				{
					$data['created_by']       = $this->auth->user_id();
					$data['created_username'] = $this->auth->user_name();
					$data['created_on']       = date('Y-m-d H:i:s', time());
					$hasil = $this->audit_internal_kksar_tanggapan_model->insert($data);
				}
			}

			if ($hasil) {
				if ($status == 1)
				{
					$this->db->select("a.*, b.users_id", false);
					$this->db->from("z_audit_internal_auditor a");
					$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
					$this->db->where("a.internal_id", $internal_id);
					$this->db->where("a.posisi_id", 1);
					$cek_user = $this->db->get()->row();
					if ($cek_user)
					{
						$users_id = $cek_user->users_id;
						$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan';

						Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('TANGGAPAN SATKER'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode('Pengiriman Tanggapan Satker'), base64_encode('Ada tanggapan masuk yang sudah dikirim oleh satker'), base64_encode($url));
					}
				}

				Template::set_message('Tanggapan berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
			else
			{
				Template::set_message('Tanggapan gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
		}

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_kksar_temuan a");
		$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("b.kategori", $kategori);
		// $this->db->where("b.status", 11); // sudah acc inspektur
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->order_by("a.id","ASC");
		$result_temuan1 = $this->db->get()->result();

		$list_temuan['ALL'] = 'Pilih Temuan';
		foreach ($result_temuan1 as $row) { $list_temuan[$row->id] = $row->judul_temuan; }
		Template::set('list_temuan', $list_temuan);

		Template::set('internal_id', $internal_id);
		Template::set('tanggapan_id', $tanggapan_id);
		Template::set('tipe', $tipe);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Form Manage Tanggapan');
		Template::render();
	}

	public function pelaksanaan_detail_kksar_gettanggapan()
	{
		$internal_kksar_temuan_id = $this->input->post('internal_kksar_temuan_id');

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_temuan");
		$this->db->where("id", $internal_kksar_temuan_id);
		$this->db->where("deleted", 0);
		$temuan = $this->db->get()->row();

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_rekomendasi");
		$this->db->where("internal_kksar_temuan_id", $internal_kksar_temuan_id);
		$this->db->where("deleted", 0);
		$rekomendasi = $this->db->get()->result();

		Template::set('temuan', $temuan);
		Template::set('rekomendasi', $rekomendasi);
		Template::render();
	}

	public function pelaksanaan_detail_kksar_tanggapan_kirim()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$id       		   = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_tanggapan");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data['status']      	   = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_kksar_tanggapan", $data);
			if ($hasil) {

				$this->db->select("a.*, b.users_id", false);
				$this->db->from("z_audit_internal_auditor a");
				$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
				$this->db->where("a.internal_id", $internal_id);
				$this->db->where("a.posisi_id", 1);
				$cek_user = $this->db->get()->row();
				if ($cek_user)
				{
					$users_id = $cek_user->users_id;
					$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan';

					Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('TANGGAPAN SATKER'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode('Pengiriman Tanggapan Satker'), base64_encode('Ada tanggapan masuk yang sudah dikirim oleh satker'), base64_encode($url));
				}

				Template::set_message('Tanggapan berhasil dikirim', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
			else
			{
				Template::set_message('Tanggapan gagal dikirim', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
		}
		else
		{
			Template::set_message('Tanggapan tidak tersedia atau sudah dikirim sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
		}
	}

	public function pelaksanaan_detail_kksar_tanggapan_hapus()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$id       		   = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_tanggapan");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data['deleted']      	   = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_kksar_tanggapan", $data);
			if ($hasil) {
				Template::set_message('Tanggapan berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
			else
			{
				Template::set_message('Tanggapan gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
		}
		else
		{
			Template::set_message('Tanggapan tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
		}
	}

	public function pelaksanaan_detail_kksar_tanggapan_akses()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 	   = base64_decode($this->uri->segment(4));

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal a");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_surat_tugas");
		$this->db->where("internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$fileName = 'Template_permintaan_akses_satker.doc';
		header('Content-Type: application/vnd.ms-word');
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0');
		Template::render('print_layout');
	}

	public function pelaksanaan_detail_kksar_rtl()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$kategori    = base64_decode($this->uri->segment(5));
		$rtl_id 	 = base64_decode($this->uri->segment(6));

		if ($rtl_id)
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_kksar_rtl");
			$this->db->where("id", $rtl_id);
			$this->db->where("deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);
			$deadline = $detail->deadline;
		}
		else
		{
			$deadline = date('Y-m-d');
		}

		if ($this->input->post('submit') || $this->input->post('kirim'))
		{
			$status = 0;

			if ($this->input->post('submit'))
			{
				$status = 0;
			}

			if ($this->input->post('kirim'))
			{
				$status = 1;
			}

			$rtl_id     		      = $this->input->post('rtl_id');
			$internal_id    		  = $this->input->post('internal_id');
			$internal_kksar_temuan_id = $this->input->post('internal_kksar_temuan_id');
			$uraian     		      = $this->input->post('uraian');
			$pic     		          = $this->input->post('pic');
			$deadline     		      = $this->input->post('deadline');

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_kksar_temuan");
			$this->db->where("id", $internal_kksar_temuan_id);
			$this->db->where("deleted", 0);
			$cek_temuan = $this->db->get()->row();
			if ($cek_temuan)
			{
				$internal_kksar_id = $cek_temuan->internal_kksar_id;
			}
			else
			{
				$internal_kksar_id = 0;
			}

			$data = array(
				"internal_id"         	   => $internal_id,
				"internal_kksar_id" 	   => $internal_kksar_id,
				"internal_kksar_temuan_id" => $internal_kksar_temuan_id,
				"uraian"	               => $uraian,
				"pic"	              	   => $pic,
				"deadline"	      	       => $deadline,
				"status"	               => $status,
			);

			if ($rtl_id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $rtl_id);
				$hasil = $this->db->update("z_audit_internal_kksar_rtl", $data);
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_internal_kksar_rtl_model->insert($data);
			}

			if ($hasil) {
				if ($status == 1)
				{
					$this->db->select("a.*, b.users_id", false);
					$this->db->from("z_audit_internal_auditor a");
					$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
					$this->db->where("a.internal_id", $internal_id);
					$this->db->where("a.posisi_id", 1);
					$cek_user = $this->db->get()->row();
					if ($cek_user)
					{
						$users_id = $cek_user->users_id;
						$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan';

						Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('RTL SATKER'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode('Pengiriman Rencana Tindaklanjut Satker'), base64_encode('Ada rencana tindaklanjut masuk yang sudah dikirim oleh satker'), base64_encode($url));
					}
				}
				Template::set_message('Rencana tindaklanjut berhasil disimpan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
			else
			{
				Template::set_message('Rencana tindaklanjut gagal disimpan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
		}

		$this->db->select("a.*", false);
		$this->db->from("z_audit_internal_kksar_temuan a");
		$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("b.kategori", $kategori);
		// $this->db->where("b.status", 11); // sudah acc inspektur
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->order_by("a.id","ASC");
		$result_temuan1 = $this->db->get()->result();

		$list_temuan['ALL'] = 'Pilih Temuan';
		foreach ($result_temuan1 as $row) { $list_temuan[$row->id] = $row->judul_temuan; }
		Template::set('list_temuan', $list_temuan);

		Template::set('deadline', $deadline);
		Template::set('internal_id', $internal_id);
		Template::set('kategori', $kategori);
		Template::set('rtl_id', $rtl_id);
		Template::set('toolbar_title','Form Manage Rencana Tindaklanjut');
		Template::render();
	}

	public function pelaksanaan_detail_kksar_rtl_kirim()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$id       		   = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_rtl");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data['status']      	   = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_kksar_rtl", $data);
			if ($hasil) {

				$this->db->select("a.*, b.users_id", false);
				$this->db->from("z_audit_internal_auditor a");
				$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
				$this->db->where("a.internal_id", $internal_id);
				$this->db->where("a.posisi_id", 1);
				$cek_user = $this->db->get()->row();
				if ($cek_user)
				{
					$users_id = $cek_user->users_id;
					$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan';

					Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('RTL SATKER'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode('Pengiriman Rencana Tindaklanjut Satker'), base64_encode('Ada rencana tindaklanjut masuk yang sudah dikirim oleh satker'), base64_encode($url));
				}

				Template::set_message('Rencana Tindaklanjut berhasil dikirim', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
			else
			{
				Template::set_message('Rencana Tindaklanjut gagal dikirim', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
		}
		else
		{
			Template::set_message('Rencana Tindaklanjut tidak tersedia atau sudah dikirim sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
		}
	}

	public function pelaksanaan_detail_kksar_rtl_hapus()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$id       		   = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_kksar_rtl");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data['deleted']      	   = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_kksar_rtl", $data);
			if ($hasil) {
				Template::set_message('Rencana Tindaklanjut berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
			else
			{
				Template::set_message('Rencana Tindaklanjut gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
			}
		}
		else
		{
			Template::set_message('Rencana Tindaklanjut tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs=tanggapan');
		}
	}

	public function pelaksanaan_detail_kksar_request_akses()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kode", $internal_id);
		$this->db->where("kategori", "AKSES TANGGAPAN 1");
		$this->db->where("deleted", 0);
		$detail1 = $this->db->get()->row();
		Template::set('detail1', $detail1);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kode", $internal_id);
		$this->db->where("kategori", "AKSES TANGGAPAN 2");
		$this->db->where("deleted", 0);
		$detail2 = $this->db->get()->row();
		Template::set('detail2', $detail2);

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", 'AKSES TANGGAPAN');
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $internal_id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("tentang", 'AKSES TANGGAPAN');
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $internal_id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		if ($this->input->post('submit1') || $this->input->post('submit2'))
		{
			if ($this->input->post('submit1'))
			{
				$internal_id = $this->input->post('internal_id');
				$keterangan  = $this->input->post('keterangan1');
				$lampiran    = 'lampiran1';
				$lampiran_id = $this->input->post('lampiran1_id');
				$kategori    = 'AKSES TANGGAPAN 1';
			}
			else
			{
				$internal_id = $this->input->post('internal_id');
				$keterangan  = $this->input->post('keterangan2');
				$lampiran    = 'lampiran2';
				$lampiran_id = $this->input->post('lampiran2_id');
				$kategori    = 'AKSES TANGGAPAN 2';
			}

			$file					 = false;
			$config['upload_path']   = './uploads/lampiran/';
			$config['allowed_types'] = 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf';
			$config['max_size']      = 0;
			$new_name 				 = $_FILES[$lampiran]['name'];
			$size                    = $_FILES[$lampiran]['size'];
			$ext 					 = pathinfo($new_name, PATHINFO_EXTENSION);
			$config['file_name'] 	 = $new_name;
			$config['file_size'] 	 = $size;
			$config['file_ext'] 	 = $ext;
			$this->load->library('upload', $config);

			if ( ! $this->upload->do_upload($lampiran)) {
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
				'kode' 		  => $internal_id,
				'internal_id' => $internal_id,
				'kategori' 	  => $kategori,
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
					Template::set_message('Berhasil Mengubah Dokumen Pendukung Akses Tanggapan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_request_akses/'.base64_encode($internal_id));
				}
				else
				{
					Template::set_message('Gagal Mengubah Dokumen Pendukung Akses Tanggapan', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_request_akses/'.base64_encode($internal_id));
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
					Template::set_message('Berhasil Menyimpan Dokumen Pendukung Akses Tanggapan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_request_akses/'.base64_encode($internal_id));
				}
				else
				{
					Template::set_message('Gagal Menyimpan Dokumen Pendukung Akses Tanggapan', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_request_akses/'.base64_encode($internal_id));
				}
			}
		}

		if ($this->input->post('kirim_komentar'))
		{
			$internal_id = $this->input->post('internal_id');
			$komentar    = $this->input->post('komentar');
			$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_request_akses/'.base64_encode($internal_id);

			$hasil = Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('AKSES TANGGAPAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode("Komentar Permintaan Akses Tanggapan"), base64_encode($komentar), base64_encode($url));
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Komentar Akses Tanggapan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_request_akses/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menambahkan Komentar Akses Tanggapan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail_kksar_request_akses/'.base64_encode($internal_id));
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Form Request Akses Tanggapan');
		Template::render();
	}

	public function pelaksanaan_detail_lhp()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$kategori    = base64_decode($this->uri->segment(5));
		$lhp_id      = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("id", $internal_id);
		$this->db->where("deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		if ($lhp_id)
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_lhp");
			$this->db->where("id", $lhp_id);
			$this->db->where("deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);
		}

		if ($kategori == 'KONSEP')
		{
			$toolbar_title = 'Form Manage Konsep LHP';
		}
		else
		{
			$toolbar_title = 'Form Manage LHP Final';
		}

		if ($this->input->post('submit'))
		{
			$id     		= $this->input->post('lhp_id');
			$internal_id    = $this->input->post('internal_id');
			$kategori       = $this->input->post('kategori');
			$keterangan     = $this->input->post('keterangan');

			$lhp_nomor      = $this->input->post('lhp_nomor');
			$lhp_judul      = $this->input->post('lhp_judul');
			$lhp_tanggal    = $this->input->post('lhp_tanggal');

			$header = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);

			$file					 = false;
			$config['upload_path']   = './uploads/lampiran/';
			$config['allowed_types'] = 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf';
			$config['max_size']      = 0;
			$new_name 				 = time().'_'.$_FILES["lampiran"]['name'];
			$config['file_name'] 	 = $new_name;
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
				$size_file = $data_file['file_size'];
				$ext_file  = $data_file['file_ext'];
				$nama_file = $data_file['file_name'];
			}
			else
			{
				$size_file = "0";
				$ext_file  = "0";
				$nama_file = "0";
			}

			$data = array(
				"internal_id"         => $internal_id,
				"kategori"	      	  => $kategori,
				"keterangan"	      => $keterangan,
			);

			$data_internal['database_tl'] = 1;
			if ($kategori == 'FINAL')
			{
				$data_internal['lhp_nomor']   = $lhp_nomor;
				$data_internal['lhp_judul']   = $lhp_judul;
				$data_internal['lhp_tanggal'] = $lhp_tanggal;
				$this->db->where("id", $internal_id);
				$this->db->update("z_audit_internal", $data_internal);
			}

			if ($id != '')
			{
				if ($nama_file != "0")
				{
					$data['file_pendukung'] = $nama_file;
				}
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_internal_lhp", $data);
				if ($hasil) {
					if ($kategori == 'FINAL')
					{
						$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
						$this->db->from("z_audit_internal_lampiran a");
						$this->db->join("users b","a.created_by = b.id","LEFT");
						$this->db->join("users c","a.modified_by = c.id","LEFT");
						$this->db->where("a.kode", $internal_id);
						$this->db->where("a.kategori", "LAPORAN PENUGASAN");
						$this->db->order_by("a.created_on","DESC");
						$cek_lampiran = $this->db->get()->row();
						if ($cek_lampiran)
						{
							$update_lampiran['deleted'] = 1;
							$this->db->where("kode", $internal_id);
							$this->db->where("kategori", "LAPORAN PENUGASAN");
							$this->db->update("z_audit_internal_lampiran", $update_lampiran);
						}

						$data_lampiran = array(
							'kode' 		  => $internal_id,
							'internal_id' => $internal_id,
							'kategori' 	  => "LAPORAN PENUGASAN",
							'tanggal'     => $lhp_tanggal,
							'keterangan'  => $keterangan,
						);

						$data_lampiran['file_pendukung']   = $nama_file;
						$data_lampiran['file_ukuran']      = $size_file;
						$data_lampiran['file_tipe']        = strtolower($ext_file);
						$data_lampiran['created_by']       = $this->auth->user_id();
						$data_lampiran['created_username'] = $this->auth->user_name();
						$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
						$this->audit_internal_lampiran_model->insert($data_lampiran);

						if ($header->survey == 1) {
							$this->save_share_penugasan_survey_pic();
						}
					}
					else
					{
						$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
						$this->db->from("z_audit_internal_lampiran a");
						$this->db->join("users b","a.created_by = b.id","LEFT");
						$this->db->join("users c","a.modified_by = c.id","LEFT");
						$this->db->where("a.kode", $internal_id);
						$this->db->where("a.kategori", "DRAFT LAPORAN PENUGASAN");
						$this->db->order_by("a.created_on","DESC");
						$cek_lampiran = $this->db->get()->row();
						if ($cek_lampiran)
						{
							$update_lampiran['deleted'] = 1;
							$this->db->where("kode", $internal_id);
							$this->db->where("kategori", "DRAFT LAPORAN PENUGASAN");
							$this->db->update("z_audit_internal_lampiran", $update_lampiran);
						}

						$data_lampiran = array(
							'kode' 		  => $internal_id,
							'internal_id' => $internal_id,
							'kategori' 	  => "DRAFT LAPORAN PENUGASAN",
							'keterangan'  => $keterangan,
						);

						$data_lampiran['file_pendukung']   = $nama_file;
						$data_lampiran['file_ukuran']      = $size_file;
						$data_lampiran['file_tipe']        = strtolower($ext_file);
						$data_lampiran['created_by']       = $this->auth->user_id();
						$data_lampiran['created_username'] = $this->auth->user_name();
						$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
						$this->audit_internal_lampiran_model->insert($data_lampiran);
					}

					Template::set_message($kategori.' LHP berhasil di ubah', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.strtolower($kategori));
				}
				else
				{
					Template::set_message($kategori.' LHP gagal di ubah', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.strtolower($kategori));
				}
			}
			else
			{
				$data['file_pendukung']   = $nama_file;
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_internal_lhp_model->insert($data);
				if ($hasil) {
					if ($kategori == 'FINAL')
					{
						$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
						$this->db->from("z_audit_internal_lampiran a");
						$this->db->join("users b","a.created_by = b.id","LEFT");
						$this->db->join("users c","a.modified_by = c.id","LEFT");
						$this->db->where("a.kode", $internal_id);
						$this->db->where("a.kategori", "LAPORAN PENUGASAN");
						$this->db->order_by("a.created_on","DESC");
						$cek_lampiran = $this->db->get()->row();
						if ($cek_lampiran)
						{
							$update_lampiran['deleted'] = 1;
							$this->db->where("kode", $internal_id);
							$this->db->where("kategori", "LAPORAN PENUGASAN");
							$this->db->update("z_audit_internal_lampiran", $update_lampiran);
						}

						$data_lampiran = array(
							'kode' 		  => $internal_id,
							'internal_id' => $internal_id,
							'kategori' 	  => "LAPORAN PENUGASAN",
							'tanggal'     => $lhp_tanggal,
							'keterangan'  => $keterangan,
						);

						$data_lampiran['file_pendukung']   = $nama_file;
						$data_lampiran['file_ukuran']      = $size_file;
						$data_lampiran['file_tipe']        = strtolower($ext_file);
						$data_lampiran['created_by']       = $this->auth->user_id();
						$data_lampiran['created_username'] = $this->auth->user_name();
						$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
						$this->audit_internal_lampiran_model->insert($data_lampiran);

						if ($header->survey == 1) {
							$this->save_share_penugasan_survey_pic();
						}
					}
					else
					{
						$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
						$this->db->from("z_audit_internal_lampiran a");
						$this->db->join("users b","a.created_by = b.id","LEFT");
						$this->db->join("users c","a.modified_by = c.id","LEFT");
						$this->db->where("a.kode", $internal_id);
						$this->db->where("a.kategori", "DRAFT LAPORAN PENUGASAN");
						$this->db->order_by("a.created_on","DESC");
						$cek_lampiran = $this->db->get()->row();
						if ($cek_lampiran)
						{
							$update_lampiran['deleted'] = 1;
							$this->db->where("kode", $internal_id);
							$this->db->where("kategori", "DRAFT LAPORAN PENUGASAN");
							$this->db->update("z_audit_internal_lampiran", $update_lampiran);
						}

						$data_lampiran = array(
							'kode' 		  => $internal_id,
							'internal_id' => $internal_id,
							'kategori' 	  => "DRAFT LAPORAN PENUGASAN",
							'keterangan'  => $keterangan,
						);

						$data_lampiran['file_pendukung']   = $nama_file;
						$data_lampiran['file_ukuran']      = $size_file;
						$data_lampiran['file_tipe']        = strtolower($ext_file);
						$data_lampiran['created_by']       = $this->auth->user_id();
						$data_lampiran['created_username'] = $this->auth->user_name();
						$data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
						$this->audit_internal_lampiran_model->insert($data_lampiran);
					}

					Template::set_message($kategori.' LHP berhasil di upload', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.strtolower($kategori));
				}
				else
				{
					Template::set_message($kategori.' LHP gagal di upload', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.strtolower($kategori));
				}
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('kategori', $kategori);
		Template::set('lhp_id', $lhp_id);
		Template::set('toolbar_title',$toolbar_title);
		Template::render();
	}

	public function pelaksanaan_detail_lhp_hapus()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id       = base64_decode($this->uri->segment(4));
		$id       		   = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lhp");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data['deleted']      	   = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_audit_internal_lhp", $data);
			if ($hasil) {

				$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
				$this->db->from("z_audit_internal_lampiran a");
				$this->db->join("users b","a.created_by = b.id","LEFT");
				$this->db->join("users c","a.modified_by = c.id","LEFT");
				$this->db->where("a.kode", $internal_id);
				$this->db->where("a.kategori", "DRAFT LAPORAN PENUGASAN");
				$this->db->order_by("a.created_on","DESC");
				$cek_lampiran = $this->db->get()->row();
				if ($cek_lampiran)
				{
					$update_lampiran['deleted'] = 1;
					$this->db->where("kode", $internal_id);
					$this->db->where("kategori", "DRAFT LAPORAN PENUGASAN");
					$this->db->update("z_audit_internal_lampiran", $update_lampiran);
				}

				$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
				$this->db->from("z_audit_internal_lampiran a");
				$this->db->join("users b","a.created_by = b.id","LEFT");
				$this->db->join("users c","a.modified_by = c.id","LEFT");
				$this->db->where("a.kode", $internal_id);
				$this->db->where("a.kategori", "LAPORAN PENUGASAN");
				$this->db->order_by("a.created_on","DESC");
				$cek_lampiran = $this->db->get()->row();
				if ($cek_lampiran)
				{
					$update_lampiran['deleted'] = 1;
					$this->db->where("kode", $internal_id);
					$this->db->where("kategori", "LAPORAN PENUGASAN");
					$this->db->update("z_audit_internal_lampiran", $update_lampiran);
				}

				Template::set_message('LHP berhasil dihapus', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.strtolower($cek->kategori));
			}
			else
			{
				Template::set_message('LHP gagal dihapus', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.strtolower($cek->kategori));
			}
		}
		else
		{
			Template::set_message('LHP tidak tersedia atau sudah dihapus sebelumnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id));
		}
	}

	public function pelaksanaan_detail_lhp_manage()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$tipe   = base64_decode($this->uri->segment(4));
		$lhp_id = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lhp");
		$this->db->where("id", $lhp_id);
		$this->db->where("deleted", 0);
		$lhp = $this->db->get()->row();
		Template::set('lhp', $lhp);
		if (!$lhp)
		{
			Template::set_message('LHP tidak tersedia atau sudah dihapus', 'error');
			Template::redirect($this->module_path);
		}

		//cek posisi auditor
		$posisi_auditor = $this->audit_internal_model->cek_posisi_auditor($lhp->internal_id, $this->auth->user_id());
		Template::set('posisi_auditor', $posisi_auditor);

		//cek daltu
		$cek_posisi_daltu = $this->audit_internal_model->cek_posisi($lhp->internal_id, 2);
		Template::set('cek_posisi_daltu', $cek_posisi_daltu);

		//cek dalnis
		$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($lhp->internal_id, 3);
		Template::set('cek_posisi_dalnis', $cek_posisi_dalnis);

		if ($lhp->kategori == 'KONSEP')
		{
			$kategori = 'Konsep LHP';
			$tentang = 'PENGAJUAN LHP KONSEP';
		}
		else if ($lhp->kategori == 'FINAL')
		{
			$kategori = 'LHP Final';
			$tentang = 'PENGAJUAN LHP FINAL';
		}

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", $tentang);
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $lhp_id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("tentang", $tentang);
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $lhp_id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		$this->db->select("a.*, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","a.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.id", $lhp->internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $lhp->internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		if ($this->input->post('ajukan'))
		{
			$this->save_pengajuan_lhp(1);
		}

		if ($this->input->post('ajukan_dalnis'))
		{
			$this->save_pengajuan_lhp(2);
		}

		if ($this->input->post('tolak_dalnis'))
		{
			$this->save_pengajuan_lhp(3);
		}

		if ($this->input->post('terima_daltu'))
		{
			$this->save_pengajuan_lhp(4);
		}

		if ($this->input->post('tolak_daltu'))
		{
			$this->save_pengajuan_lhp(5);
		}

		if ($this->input->post('ajukan_inspektur'))
		{
			$this->save_pengajuan_lhp(6);
		}

		if ($this->input->post('terima_inspektur'))
		{
			$this->save_pengajuan_lhp(7);
		}

		if ($this->input->post('tolak_inspektur'))
		{
			$this->save_pengajuan_lhp(8);
		}

		Template::set('tipe', $tipe);
		Template::set('lhp_id', $lhp_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Form Manage '.$kategori);
		Template::render();
	}

	public function save_pengajuan_lhp($status)
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		$lhp_id 	 = $this->input->post('lhp_id');
		$ketua_tim 	 = $this->input->post('ketua_tim');
		$tipe 	 	 = $this->input->post('tipe');
		$komentar 	 = $this->input->post('komentar');
		$kategori 	 = $this->input->post('kategori');
		$data = array(
			'status'        	=> $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $lhp_id);
		$hasil = $this->db->update("z_audit_internal_lhp", $data);
		if ($hasil)
		{
			if ($status == 1)
			{
				//cek dalnis
				$cek_posisi_dalnis = $this->audit_internal_model->cek_posisi($internal_id, 3);
				if ($cek_posisi_dalnis)
				{
					//pengendali teknis
					$receiver = 3;
					$subject = 'Pengajuan LHP '.$kategori.' Ketua Tim';
					$isi = 'Pengajuan LHP '.$kategori.' berhasil diajukan ke Pengendali Teknis';
					$success = 'LHP '.$kategori.' telah berhasil diajukan ke Pengendali Teknis';
					$error = 'LHP '.$kategori.' telah Gagal Diajukan Ke Pengendali Teknis';
				}
				else
				{
					//pengendali mutu
					$receiver = 2;
					$subject = 'Pengajuan LHP '.$kategori.' Ketua Tim';
					$isi = 'Pengajuan LHP '.$kategori.' berhasil diajukan ke Pengendali Mutu';
					$success = 'LHP '.$kategori.' telah berhasil diajukan ke Pengendali Mutu';
					$error = 'LHP '.$kategori.' telah Gagal Diajukan Ke Pengendali Mutu';
				}
			}
			else if ($status == 2)
			{
				//pengendali mutu
				$receiver = 2;
				$subject = 'Pengajuan LHP '.$kategori.' Pengendali Teknis';
				$isi = 'Pengajuan LHP '.$kategori.' berhasil diajukan ke Pengendali Mutu';
				$success = 'LHP '.$kategori.' telah berhasil diajukan ke Pengendali Mutu';
				$error = 'LHP '.$kategori.' telah gagal diajukan ke Pengendali Mutu';
			}
			else if ($status == 3)
			{
				//pengendali mutu
				$receiver = 2;
				$subject = 'Penolakan LHP '.$kategori.' Pengendali Teknis';
				$isi = 'Pengajuan LHP '.$kategori.' telah ditolak oleh Pengendali Teknis';
				$success = 'LHP '.$kategori.' telah berhasil ditolak';
				$error = 'LHP '.$kategori.' telah gagal ditolak';
			}
			else if ($status == 4)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penerimaan LHP '.$kategori.' Pengendali Mutu';
				$isi = 'Pengajuan LHP '.$kategori.' berhasil disetujui Pengendali Mutu';
				$success = 'LHP '.$kategori.' telah berhasil disetujui Pengendali Mutu';
				$error = 'LHP '.$kategori.' telah gagal disetujui';
			}
			else if ($status == 5)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penolakan LHP '.$kategori.' Pengendali Mutu';
				$isi = 'Penolakan LHP '.$kategori.' Pengendali Mutu';
				$success = 'LHP '.$kategori.' telah berhasil ditolak';
				$error = 'LHP '.$kategori.' telah gagal ditolak';
			}
			else if ($status == 6)
			{
				//penanggung jawab
				$receiver = 7;
				$subject = 'Pengajuan LHP '.$kategori.' Pengendali Teknis / Pengendali Mutu';
				$isi = 'Pengajuan LHP '.$kategori.' Pengendali Teknis / Pengendali Mutu';
				$success = 'Pengajuan LHP '.$kategori.' telah berhasil diajukan';
				$error = 'Pengajuan LHP '.$kategori.' telah gagal diajukan';
			}
			else if ($status == 7)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penerimaan LHP '.$kategori.' Inspektur';
				$isi = 'Pengajuan LHP '.$kategori.' berhasil disetujui Inspektur';
				$success = 'LHP '.$kategori.' telah berhasil disetujui Inspektur';
				$error = 'LHP '.$kategori.' telah gagal disetujui';
			}
			else if ($status == 8)
			{
				//ketua tim
				$receiver = 0;
				$subject = 'Penolakan LHP '.$kategori.' Inspektur';
				$isi = 'Penolakan LHP '.$kategori.' Inspektur';
				$success = 'LHP '.$kategori.' telah berhasil ditolak';
				$error = 'LHP '.$kategori.' telah gagal ditolak';
			}

			$this->db->select("a.*, b.users_id", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->where("a.internal_id", $internal_id);
			$this->db->where("a.posisi_id", $receiver);
			$cek_user = $this->db->get()->row();

			if ($status == 4 || $status == 5 || $status == 7 || $status == 8)
			{
				$users_id = $ketua_tim;
			}
			else
			{
				$users_id = $cek_user->users_id;
			}

			if ($kategori == 'KONSEP')
			{
				$tentang = 'PENGAJUAN LHP KONSEP';
			}
			else if ($kategori == 'FINAL')
			{
				$tentang = 'PENGAJUAN LHP FINAL';
			}

			$url = site_url().$this->module_path.$this->controller_path.'/pelaksanaan_detail_lhp_manage/'.base64_encode($tipe).'/'.base64_encode($lhp_id);

			if ($komentar != '')
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($lhp_id), base64_encode('NORMAL'), base64_encode($tentang), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($komentar), base64_encode($url));
			}
			else
			{
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($lhp_id), base64_encode('NORMAL'), base64_encode($tentang), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode($users_id), base64_encode($subject), base64_encode($isi), base64_encode($url));
			}
			Template::set_message($success, 'success');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.strtolower($kategori));
		}
		else
		{
			Template::set_message($error, 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_detail/'.base64_encode($internal_id).'/?tabs='.strtolower($kategori));
		}
	}

	public function pelaksanaan_detail_komentar()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$tentang = base64_decode($this->uri->segment(4));
		$id      = base64_decode($this->uri->segment(5));

		$this->db->select("COUNT(*) as jumlah_komentar", false);
		$this->db->from("z_notifications");
		$this->db->where("tentang", $tentang);
		$this->db->where("kategori", "KOMENTAR");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $id);
		$komentar = $this->db->get()->row();
		Template::set('komentar', $komentar);

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("a.tentang", $tentang);
		$this->db->where("a.kategori", "KOMENTAR");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $id);
		$this->db->order_by("a.created_on", "DESC");
		$komentar_result = $this->db->get()->result();
		Template::set('komentar_result', $komentar_result);

		Template::set('tentang', $tentang);
		Template::set('id', $id);
		Template::set('toolbar_title', 'Detail Komentar '.$tentang);
		Template::render();
	}

	public function pelaksanaan_rundown_acara()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$room = $this->db->get()->result();
		Template::set('room', $room);

		$list_auditor[''] = 'Pilih Pembicara';
		foreach ($auditor_result as $row)
		{
			if ($row->kategori == 'EKSTERNAL')
			{
				$list_auditor[$row->eksternal_nama] = $row->eksternal_nama;
			}
			else
			{
				$list_auditor[$row->auditor_name] = $row->auditor_name;
			}
		}
		Template::set('list_auditor', $list_auditor);

		if ($this->input->post('submit'))
		{
			$internal_id = $this->input->post('internal_id');
			$return      = $this->save_pelaksanaan_rundown_acara();
			if($return)
			{
				Template::set_message('Berhasil Menyimpan Ruangan & Susunan Acara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Ruangan & Susunan Acara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Manage Susunan Acara');
		Template::render();
	}

	public function save_pelaksanaan_rundown_acara()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$json 			 = $this->input->post('json');
		$internal_id 	 = $this->input->post('internal_id');

		$nama 		     = $this->input->post('nama');
		$pembahasan      = $this->input->post('pembahasan');
		$room_id 	     = $this->input->post('room_id');
		$id_room         = $this->input->post('id_room');
		$schedule_id     = $this->input->post('schedule_id');
		$id_schedule     = $this->input->post('id_schedule');
		$tanggal 		 = $this->input->post('tanggal');
		$waktu 		     = $this->input->post('waktu');
		$acara    	     = $this->input->post('acara');
		$pembicara       = $this->input->post('pembicara');
		$keterangan      = $this->input->post('keterangan');
		$jumlah_room     = count($nama);
		$jumlah_schedule = count($acara);
		if ($jumlah_room > 0)
		{
			$this->db->select("*");
			$this->db->from("z_audit_internal_schedule_room");
			$this->db->where("internal_id",$internal_id);
			$this->db->where("deleted",0);
			$cek_room = $this->db->get()->row();
			if ($cek_room)
			{
				$data_delete_room['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$hasil = $this->db->update("z_audit_internal_schedule_room", $data_delete_room);
				for ($i=0; $i < $jumlah_room; $i++)
				{
					$data_room = array(
						'internal_id' => $internal_id,
						'nama' 	      => $nama[$i],
						'pembahasan'  => $pembahasan[$i],
					);

					if ($id_room[$i] != '')
					{
						$data_room['modified_by']       = $this->auth->user_id();
						$data_room['modified_username'] = $this->auth->user_name();
						$data_room['modified_on']       = date('Y-m-d H:i:s', time());
						$data_room['deleted'] = 0;
						$this->db->where("id", $id_room[$i]);
						$hasil_room = $this->db->update("z_audit_internal_schedule_room", $data_room);
						$internal_room_id = $id_room[$i];
					}
					else
					{
						$data_room['created_by']       = $this->auth->user_id();
						$data_room['created_username'] = $this->auth->user_name();
						$data_room['created_on']       = date('Y-m-d H:i:s', time());
						$hasil_room = $this->audit_internal_schedule_room_model->insert($data_room);
						$internal_room_id = $hasil_room;
					}

					if ($jumlah_schedule > 0)
					{
						$data_delete_schedule['deleted'] = 1;
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_schedule_room_id", $id_room[$i]);
						$this->db->update("z_audit_internal_schedule_detail", $data_delete_schedule);
						for ($a=0; $a < $jumlah_schedule; $a++)
						{
							if ($room_id[$i] == $schedule_id[$a])
							{
								$data_schedule = array(
									'internal_id' 	   => $internal_id,
									'internal_schedule_room_id' => $internal_room_id,
									'tanggal' 		   => $tanggal[$a],
									'waktu' 		   => $waktu[$a],
									'acara' 		   => $acara[$a],
									'pembicara' 	   => $pembicara[$a],
									'keterangan' 	   => $keterangan[$a],
								);

								if ($id_schedule[$a] != '')
								{
									$data_schedule['modified_by']       = $this->auth->user_id();
									$data_schedule['modified_username'] = $this->auth->user_name();
									$data_schedule['modified_on']       = date('Y-m-d H:i:s', time());
									$data_schedule['deleted'] = 0;
									$this->db->where("id", $id_schedule[$a]);
									$this->db->update("z_audit_internal_schedule_detail", $data_schedule);
								}
								else
								{
									$data_schedule['created_by']       = $this->auth->user_id();
									$data_schedule['created_username'] = $this->auth->user_name();
									$data_schedule['created_on']       = date('Y-m-d H:i:s', time());
									$this->audit_internal_schedule_detail_model->insert($data_schedule);
								}
							}
						}
					}
				}

				if($hasil)
				{
					if ($json == 'true') {
						$result['internal_id'] = $internal_id;
						$result['status']      = 'success';
						$result['msg']         = 'Susunan Acara Berhasil Disimpan';
						die(json_encode($result));
					} else {
						return true;
					}
				}
				else
				{
					if ($json == 'true') {
						$result['internal_id'] = $internal_id;
						$result['status']      = 'error';
						$result['msg']         = 'Susunan Acara Gagal Disimpan';
						die(json_encode($result));
					} else {
						return false;
					}
				}
			}
			else
			{
				for ($i=0; $i < $jumlah_room; $i++)
				{
					$data_room = array(
						"internal_id"		  => $internal_id,
						"nama"	  			  => $nama[$i],
						"pembahasan"    	  => $pembahasan[$i],
						"created_by"          => $this->auth->user_id(),
						"created_username"    => $this->auth->user_name(),
						"created_on"          => date('Y-m-d H:i:s', time()),
					);
					$hasil_room = $this->audit_internal_schedule_room_model->insert($data_room);
					if ($jumlah_schedule > 0)
					{
						for ($a=0; $a < $jumlah_schedule; $a++)
						{
							if ($room_id[$i] == $schedule_id[$a])
							{
								$data_schedule = array(
									"internal_id"		  		=> $internal_id,
									"internal_schedule_room_id" => $hasil_room,
									'tanggal' 		   			=> $tanggal[$a],
									"waktu"	      				=> $waktu[$a],
									"acara"	      				=> $acara[$a],
									"pembicara"	  	  			=> $pembicara[$a],
									"keterangan"	  	  	    => $keterangan[$a],
									"created_by"          		=> $this->auth->user_id(),
									"created_username"    		=> $this->auth->user_name(),
									"created_on"          		=> date('Y-m-d H:i:s', time()),
								);
								$hasil_schedule = $this->audit_internal_schedule_detail_model->insert($data_schedule);
							}
						}
					}
				}

				if($hasil_room)
				{
					if ($json == 'true') {
						$result['internal_id'] = $internal_id;
						$result['status']      = 'success';
						$result['msg']         = 'Susunan Acara Berhasil Disimpan';
						die(json_encode($result));
					} else {
						return true;
					}
				}
				else
				{
					if ($json == 'true') {
						$result['internal_id'] = $internal_id;
						$result['status']      = 'error';
						$result['msg']         = 'Susunan Acara Gagal Disimpan';
						die(json_encode($result));
					} else {
						return false;
					}
				}
			}
		}
		else
		{
			$this->db->select("*");
			$this->db->from("z_audit_internal_schedule_room");
			$this->db->where("internal_id",$internal_id);
			$this->db->where("deleted",0);
			$cek_room = $this->db->get()->row();
			if ($cek_room) {
				$data_delete_room['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$hasil = $this->db->update("z_audit_internal_schedule_room", $data_delete_room);
				if($hasil) {
					if ($json == 'true') {
						$result['internal_id'] = $internal_id;
						$result['status']      = 'success';
						$result['msg']         = 'Susunan Acara Berhasil Disimpan';
						die(json_encode($result));
					} else {
						return true;
					}
				} else {
					if ($json == 'true') {
						$result['internal_id'] = $internal_id;
						$result['status']      = 'error';
						$result['msg']         = 'Susunan Acara Gagal Disimpan';
						die(json_encode($result));
					} else {
						return false;
					}
				}
			} else {
				if ($json == 'true') {
					$result['internal_id'] = $internal_id;
					$result['status']      = 'error';
					$result['msg']         = 'Susunan Acara Gagal Disimpan';
					die(json_encode($result));
				} else {
					return false;
				}
			}
		}
	}

	public function pelaksanaan_mapping_peserta()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$room = $this->db->get()->result();
		Template::set('room', $room);

		if ($this->input->post('submit'))
		{
			$this->save_pelaksanaan_mapping_peserta();
		}

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Mapping Ruangan Peserta');
		Template::render();
	}

	public function save_pelaksanaan_mapping_peserta()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = $this->input->post('internal_id');
		$auditor_id  = $this->input->post('auditor_id');
		if (COUNT($auditor_id) > 0)
		{
			for ($b=0; $b < COUNT($auditor_id); $b++)
			{
				$ruangan = $this->input->post("ruangan_".$auditor_id[$b]);
				$data = array(
					"internal_schedule_room_id" => $ruangan,
					"modified_by"       		=> $this->auth->user_id(),
					"modified_username" 		=> $this->auth->user_name(),
					"modified_on"       		=> date('Y-m-d H:i:s', time())
				);
				$this->db->where("id", $auditor_id[$b]);
				$hasil = $this->db->update("z_audit_internal_auditor", $data);
			}

			if($hasil)
			{
				Template::set_message('Berhasil Menyimpan Mapping Ruangan Peserta', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Mapping Ruangan Peserta', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
		}
		else
		{
			Template::set_message('Data Mapping Peserta belum diisi, silahkan lengkapi terlebih dahulu', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
		}
	}

	public function pelaksanaan_mapping_peserta_urutan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as inspektorat_name", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("a.*, b.ttd_img, b.nip as auditor_nip_ttd, b.nama as auditor_nama_ttd, b.gelar_depan as auditor_gelar_depan_ttd, b.gelar_belakang as auditor_gelar_belakang_ttd, c.nip as auditor_nip_ttd_ro, c.nama as auditor_nama_ttd_ro, c.gelar_depan as auditor_gelar_depan_ttd_ro, c.gelar_belakang as auditor_gelar_belakang_ttd_ro", false);
		$this->db->from("z_audit_internal_surat_tugas a");
		$this->db->join("z_manajemen_auditor b","a.auditor_id_ttd = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id_ttd_ro = c.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();
		Template::set('surat_tugas', $surat_tugas);

		$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
		$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("a.sort_order");
		$this->db->order_by("a.id");
		$auditor_result = $this->db->get()->result();
		Template::set('auditor_result', $auditor_result);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_schedule_room");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$ruangan_lists = $this->db->get()->result();
		Template::set('ruangan_lists', $ruangan_lists);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Mapping Ruangan Peserta');
		Template::render('wide_simwas');
	}

	public function sort_pesertalist()
	{
		$internal_id 	= $this->input->post("internal_id");
		$lists 			= $this->input->post("lists");
		$lists_data		= str_replace("list[]=", "", $lists);
		$lists_array	= explode("&", $lists_data);
		$lists_jumlah	= count($lists_array);
		for ($a = 0; $a < $lists_jumlah; $a++) {
			$sort = array("sort_order" => $a);
			// $this->pm_task_lists_model->update_where('id', $lists_array[$a], $sort);
		}
	}

	public function sort_peserta()
	{
		$room_id 		= $this->input->post("room_id");
		$items 			= $this->input->post("items");
		$items_data		= str_replace("task[]=", "", $items);
		$items_array	= explode("&", $items_data);
		$items_jumlah	= count($items_array);
		for ($a = 0; $a < $items_jumlah; $a++) {
			$sort = array(
				"internal_schedule_room_id" => $room_id,
				"sort_order" => $a
			);
			$this->audit_internal_auditor_model->update_where('id', $items_array[$a], $sort);
		}
	}

	public function get_double_penugasan()
	{
		$auditor_id = $this->input->post('auditor_id');
		$start_date = $this->input->post('start_date');
		$end_date   = $this->input->post('end_date');
		$sub_tipe_id = $this->input->post('sub_tipe_id');
		$records = $this->db->query("SELECT a.start_date, a.end_date, a.id, a.sub_tipe_id FROM z_audit_internal a JOIN z_audit_internal_auditor b ON a.id = b.internal_id WHERE (a.start_date BETWEEN '$start_date'AND '$end_date' AND a.deleted = 0 AND b.deleted = 0 AND b.auditor_id = '$auditor_id') OR (a.end_date BETWEEN '$start_date'AND '$end_date' AND a.deleted = 0 AND b.deleted = 0 AND b.auditor_id = '$auditor_id') OR (a.start_date <= '$start_date' AND a.end_date >= '$end_date' AND a.deleted = 0 AND b.deleted = 0 AND b.auditor_id = '$auditor_id')")->result();

		$lock = 0;
		foreach ($records as $row) {
			$data['union'][] = $row->id;
			if ($row->sub_tipe_id == 49 || $row->sub_tipe_id == 26 || $row->sub_tipe_id == 77 || $row->sub_tipe_id == 93 || $row->sub_tipe_id == 99 || $row->sub_tipe_id == 100) {
				$lock = 1;
			}
		}
		$impId = "'" . implode("', '", $data['union']) . "'";

		if ($records) {
			$this->db->select("*", false);
			$this->db->from("z_manajemen_auditor");
			$this->db->where("id", $auditor_id);
			$auditor = $this->db->get()->row();

			// if ($sub_tipe_id == 49) {
			// 	$lock = 1;
			// }
			$result['internal_id'] = $impId;
			$result['pelaksana_nama'] = $auditor->nama;
			$result['lock'] = $lock;
		} else {
			$result['internal_id'] = '';
			$result['pelaksana_nama'] = '';
			$result['lock'] = 0;
		}
		die(json_encode($result));
	}

	public function get_double_penugasan_modal()
	{
		$internal_id = base64_decode($this->uri->segment(4));
		$auditor_id  = base64_decode($this->uri->segment(5));

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status = 2","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->where("a.id IN($internal_id)");
		$this->db->order_by("a.pelaksana_id","ASC");
		$this->db->order_by("a.start_date","DESC");
		$results = $this->db->get()->result();
		Template::set('results', $results);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("id", $auditor_id);
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		Template::set('toolbar_title','Pelaksana Double Penugasan');
		Template::render();
	}

	public function get_double_penugasan_sidebar()
	{
		$internal_id = base64_decode($this->uri->segment(4));
		$auditor_id  = base64_decode($this->uri->segment(5));
		$start_date  = base64_decode($this->uri->segment(6));
		$end_date    = base64_decode($this->uri->segment(7));

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		$this->db->join("z_audit_internal_auditor j","a.id = j.internal_id AND j.deleted = 0");
		$this->db->join("z_audit_internal_auditor_detail k","j.id = k.internal_auditor_id AND k.deleted = 0");
		if ($internal_id != 'ALL')
		{
			$this->db->where("a.id !=", $internal_id);
		}
		$this->db->where("j.auditor_id", $auditor_id);
		$this->db->where("j.kategori", "INTERNAL");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(k.tanggal) BETWEEN '$start_date' AND '$end_date'");
		$this->db->group_by("a.id");
		$this->db->order_by("a.start_date","DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("id", $auditor_id);
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		Template::set('auditor_id', $auditor_id);
		Template::set('toolbar_title','Pelaksana Double Penugasan');
		Template::render();
	}

	public function get_double_penugasan_table()
	{
		$internal_id = base64_decode($this->uri->segment(4));
		$auditor_id  = base64_decode($this->uri->segment(5));
		$start_date  = base64_decode($this->uri->segment(6));
		$end_date    = base64_decode($this->uri->segment(7));
		$result      = $this->audit_internal_model->get_data_penugasan_duplicate($internal_id, $auditor_id, $start_date, $end_date);
		Template::set('result', $result);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("id", $auditor_id);
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		Template::set('auditor_id', $auditor_id);
		Template::set('toolbar_title','Pelaksana Double Penugasan');
		Template::render();
	}

	public function change_format_st()
	{
		$internal_id  = $this->input->post('internal_id');
		$format_st 	  = $this->input->post('format_st');
		$data_internal['format_st'] = $format_st;
		$this->db->where("id", $internal_id);
		$hasil = $this->db->update("z_audit_internal", $data_internal);
		if ($hasil)
		{
			$result['status'] = 'success';
			$result['msg']    = 'Format Surat Tugas berhasil diubah';
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Format Surat Tugas gagal diubah';
		}
		die(json_encode($result));
	}

	public function change_format_st_gelar()
	{
		$internal_id     = $this->input->post('internal_id');
		$format_st_gelar = $this->input->post('format_st_gelar');
		$data_internal['format_st_gelar'] = $format_st_gelar;
		$this->db->where("id", $internal_id);
		$hasil = $this->db->update("z_audit_internal", $data_internal);
		if ($hasil)
		{
			$result['status'] = 'success';
			$result['msg']    = 'Format Surat Tugas berhasil diubah';
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Format Surat Tugas gagal diubah';
		}
		die(json_encode($result));
	}

	public function change_format_st_peran()
	{
		$internal_id     = $this->input->post('internal_id');
		$format_st_peran = $this->input->post('format_st_peran');
		$data_internal['format_st_peran'] = $format_st_peran;
		$this->db->where("id", $internal_id);
		$hasil = $this->db->update("z_audit_internal", $data_internal);
		if ($hasil)
		{
			$result['status'] = 'success';
			$result['msg']    = 'Format Surat Tugas berhasil diubah';
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Format Surat Tugas gagal diubah';
		}
		die(json_encode($result));
	}

	public function get_sbu_rinci()
	{
		$sbu_id    = $this->input->post('sbu_id');
		$tujuan_id = $this->input->post('tujuan_id');

		$this->db->select("a.*, b.status", false);
		$this->db->from("z_manajemen_sbu_rinci a");
		$this->db->join("z_manajemen_sbu b","a.sbu_id = b.id");
		$this->db->where("a.sbu_id", $sbu_id);
		$this->db->where("a.tujuan_id", $tujuan_id);
		$this->db->where("a.golongan IN ('C', '')");
		$this->db->where("a.ammount > 0");
		$data = $this->db->get()->row();
		die(json_encode($data));
	}

	public function get_data_pegawai()
	{
		$auditor_id = $this->input->post('auditor_id');
		$this->db->select("a.nama as nama_peserta, a.nip, a.jabatan, a.pangkat, a.golongan, b.nama as satker, c.npwp_no", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
		$this->db->join("z_parameter_spj_npwp c","a.id = c.pegawai_id AND c.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $auditor_id);
		$data = $this->db->get()->row();
		if ($data) {
			$golongan = explode("/", $data->golongan)[0];
			$result['golongan'] = $golongan;
			$result['status'] = 'success';
			$result['result'] = $data;
		} else {
			$result['status'] = 'error';
			$result['result'] = null;
		}
		die(json_encode($result));
	}

	public function get_data_pegawai_eksternal() {
        $term = $this->input->get('term');

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor_eksternal");
		$this->db->where("deleted", 0);
		$this->db->like("nama", $term);
		$result = $this->db->get()->result();
		
		foreach ($result as $row) {
			$return[] = array(
				'label' 		   => $row->nama,
				'value' 		   => $row->nama,
				'nip'   		   => $row->nip,
				'jabatan' 		   => $row->jabatan,
				'pangkat_golongan' => $row->pangkat_golongan,
				'instansi' 		   => $row->instansi,
			);
		}
		die(json_encode($return));
    }

	public function get_data_pegawai_penugasan()
	{
		$auditor_id  = $this->input->post('auditor_id');
		$start_date  = $this->input->post('start_date');
		$end_date    = $this->input->post('end_date');
		$internal_id = $this->input->post('internal_id');

		$this->db->select("a.tanggal", false);
		$this->db->from("z_audit_internal_auditor_detail a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_parameter_pengawasan_tipe_sub d","c.sub_tipe_id = d.id AND d.deleted = 0 AND d.blocked = 1");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.auditor_id", $auditor_id);
		if ($internal_id != '')
		{
			$this->db->where("c.id !=", $internal_id);
		}
		$this->db->where("DATE(a.tanggal) BETWEEN '$start_date' AND '$end_date'");
		$this->db->group_by("a.tanggal");
		$data = $this->db->get()->result();

		$this->db->select("a.tanggal", false);
		$this->db->from("z_audit_internal_auditor_detail a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_parameter_pengawasan_tipe_sub d","c.sub_tipe_id = d.id AND d.deleted = 0 AND d.blocked = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.auditor_id", $auditor_id);
		if ($internal_id != '')
		{
			$this->db->where("c.id !=", $internal_id);
		}
		$this->db->where("DATE(a.tanggal) BETWEEN '$start_date' AND '$end_date'");
		$this->db->group_by("a.tanggal");
		$data2 = $this->db->get()->result();

		if ($data)
		{
			// BLOCK DATE
			foreach($data as $row)
			{
				$tanggal1[] = $row->tanggal;
			}
			$dateblock = $tanggal1;

			// AVAILABLE DATE
			$interval = new DateInterval('P1D');
			$realEnd  = new DateTime($end_date);
			$realEnd->add($interval);
			$period = new DatePeriod(new DateTime($start_date), $interval, $realEnd);
			foreach($period as $date)
			{
				$tanggal2[] = $date->format('Y-m-d');
			}
			$currentdate = $tanggal2;

			if (COUNT($dateblock) > 0)
			{
				// Cari tanggal yang sama
				$arraydiff = array_diff($currentdate, $dateblock);
				foreach ($arraydiff as $key => $value)
				{
					$result[] = $value;
				}
			}
			else
			{
				$result = $currentdate;
			}

			$dateavailable = $result;
			$result['status']        = 'success';
			$result['dateblock']     = $dateblock;
			$result['dateavailable'] = $dateavailable;
			$result['datadouble']    = false;
			$result['showtugas']     = true;
		}
		else
		{
			// AVAILABLE DATE
			$interval = new DateInterval('P1D');
			$realEnd  = new DateTime($end_date);
			$realEnd->add($interval);
			$period   = new DatePeriod(new DateTime($start_date), $interval, $realEnd);
			foreach($period as $date)
			{
				$result[] = $date->format('Y-m-d');
			}
			$dateavailable = $result;

			$result['status']        = 'error';
			$result['dateblock']     = null;
			$result['dateavailable'] = $dateavailable;
			if ($data2)
			{
				$result['datadouble']    = true;
				$result['showtugas']     = true;
			}
			else
			{
				$result['datadouble']    = false;
				$result['showtugas']     = false;
			}
		}
		die(json_encode($result));
	}

	// Update 20 September 2021

	public function pelaksanaan_step1_add()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id      = base64_decode($this->uri->segment(4));
		$internal_plan_id = $this->input->get('plan_id');
		if ($internal_id)
		{
			$this->db->select("a.*, b.tipe_id, d.provinsi_id as tujuan_provinsi_id", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub b","a.sub_tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_satker_tujuan d","a.tujuan_id = d.id","LEFT");
			$this->db->where("a.id", $internal_id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_lokasi");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("negara_id", 62);
			$this->db->where("deleted", 0);
			$detail_lokasi = $this->db->get()->result();
			Template::set('detail_lokasi', $detail_lokasi);

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_lokasi");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("negara_id !=", 62);
			$this->db->where("deleted", 0);
			$detail_lokasi_ln = $this->db->get()->result();
			Template::set('detail_lokasi_ln', $detail_lokasi_ln);

			$start_date = $detail->start_date;
			$end_date   = $detail->end_date;
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			$list_sub_tipe[''] = 'Pilih Jenis Penugasan';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$detail->tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);

			$list_unit_bidang[''] = 'Pilih Koordinator Pelaksana';
			$query_unit_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND inspektorat_id = '$detail->pelaksana_id' ORDER BY nama")->result();
			foreach ($query_unit_bidang as $row) { $list_unit_bidang[$row->id] = $row->nama; }
			Template::set('list_unit_bidang', $list_unit_bidang);

			$list_auditee_kabkota[''] = 'Pilih Kabupaten / Kota';
			Template::set('list_auditee_kabkota', $list_auditee_kabkota);

			Template::set('toolbar_title','Ubah Pelaksanaan Pengawasan');
			Template::set('internal_plan_id', $detail->internal_plan_id);
		}
		else
		{
			$start_date = date('Y-m-d');
			$end_date   = date('Y-m-d');
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			$list_sub_tipe[''] = 'Pilih Sub Jenis Penugasan';
			Template::set('list_sub_tipe', $list_sub_tipe);

			$list_auditee[''] = 'Pilih Satuan Kerja';
			Template::set('list_auditee', $list_auditee);

			$list_unit_bidang[''] = 'Pilih Koordinator Pelaksana';
			Template::set('list_unit_bidang', $list_unit_bidang);

			$list_auditee_kabkota[''] = 'Pilih Kabupaten / Kota';
			Template::set('list_auditee_kabkota', $list_auditee_kabkota);

			Template::set('toolbar_title','Tambah Pelaksanaan Pengawasan');
			Template::set('internal_plan_id', $internal_plan_id);
		}

		if ($this->input->post('simpan'))
		{
			$internal_id = $this->input->post('internal_id');
			$return = $this->save_pelaksanaan_step1();
			if ($return)
			{
				Template::set_message('Berhasil Menyimpan Pelaksanaan Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($return));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Pelaksanaan Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step1_add/'.base64_encode($internal_id));
			}
		}

		if ($this->input->post('next'))
		{
			$internal_id = $this->input->post('internal_id');
			$return = $this->save_pelaksanaan_step1();
			if ($return)
			{
				Template::set_message('Berhasil Menyimpan Pelaksanaan Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step2_add/'.base64_encode($return));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Pelaksanaan Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step1_add/'.base64_encode($internal_id));
			}
		}

		$tahun = date('Y');

		$list_unit_kerja[''] = 'Pilih Satuan Kerja';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_tipe[''] = 'Pilih Jenis Penugasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_auditee_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi_satker = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi_satker as $row) { $list_auditee_provinsi[$row->id] = $row->nama; }
		Template::set('list_auditee_provinsi', $list_auditee_provinsi);

		$list_auditee_negara[''] = 'Pilih Negara';
		$query_negara_satker = $this->db->query("SELECT * FROM z_parameter_satker_negara WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_negara_satker as $row) { $list_auditee_negara[$row->id] = $row->nama; }
		Template::set('list_auditee_negara', $list_auditee_negara);

		$list_perencanaan['0'] = 'Non PKPT / PKPP';
		$query_perencanaan = $this->db->query("SELECT a.*, b.nama as bidang FROM z_audit_internal_plan a LEFT JOIN z_parameter_pegawai_inspektorat_bidang b ON a.pelaksana_bidang_id = b.id WHERE a.deleted = 0 AND a.status = 2 AND a.revisi = 0 AND a.tahun = '$tahun'")->result();
		foreach ($query_perencanaan as $row) { $list_perencanaan[$row->id] = $row->bidang.' : '.$row->indikator_pk.' - '.$row->rincian_tahapan.' - '.rupiah($row->anggaran_nominal); }
		Template::set('list_perencanaan', $list_perencanaan);

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_program_prioritas = array(
			'0' => 'Tidak',
			'1' => 'Ya',
		);
		Template::set('list_program_prioritas', $list_program_prioritas);

		Template::set('internal_id', $internal_id);
		Template::render('wide_simwas');
	}

	public function pelaksanaan_step2_add()
	{
		$internal_id = base64_decode($this->uri->segment(4));
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		if ($internal_id)
		{
			$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
			$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
			$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
			$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
			$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
			$this->db->where("a.id", $internal_id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
			$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$this->db->order_by("a.sort_order", "ASC");
			$detail_auditor = $this->db->get()->result();
			Template::set('detail_auditor', $detail_auditor);

			$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama", false);
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
			$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$detail_lokasi = $this->db->get()->result();
			Template::set('detail_lokasi', $detail_lokasi);

			$this->db->select("*", false);
			$this->db->from("z_parameter_pengawasan_tipe_sub");
			$this->db->where("deleted", 0);
			$this->db->where("blocked", 1);
			$ref_subtipe_blokir = $this->db->get()->result();
			Template::set('ref_subtipe_blokir', $ref_subtipe_blokir);

			$start_date = $detail->start_date;
			$end_date   = $detail->end_date;
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			$list_tanggal = $this->getDatesFromRange($start_date, $end_date);
			Template::set('list_tanggal', $list_tanggal);

			Template::set('toolbar_title','Ubah Pelaksanaan Pengawasan');
		}
		else
		{
			$start_date = date('Y-m-d');
			$end_date   = date('Y-m-d');
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			Template::set('toolbar_title','Tambah Pelaksanaan Pengawasan');
		}

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat_bidang");
		$this->db->where("deleted", 0);
		$this->db->order_by("inspektorat_id");
		$bidang = $this->db->get()->result();
		Template::set('bidang', $bidang);

		$this->db->select("a.*, b.id as internal_auditor_id, c.nama as satuan_kerja, d.nama as tim_kerja", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.auditor_id AND b.deleted = 0 AND b.internal_id = '$internal_id'","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.inspektorat_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.inspektorat_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.users_id !=", 0);
		$this->db->where("a.nip !=", 0);
		$this->db->where("a.inspektorat_bidang_id !=", 0);
		$this->db->order_by("a.inspektorat_id", "ASC");
		$this->db->order_by("a.inspektorat_bidang_id", "DESC");
		$this->db->order_by("a.status_pegawai", "ASC");
		$this->db->order_by("a.golongan", "DESC");
		$daftar_pegawai = $this->db->get()->result();
		Template::set('daftar_pegawai', $daftar_pegawai);

		if ($this->input->post('simpan'))
		{
			$internal_id = $this->input->post('internal_id');
			$auditor_id  = $this->input->post('auditor_id');
			$return = $this->save_pelaksanaan_step2();
			if ($return)
			{
				Template::set_message('Berhasil Menyimpan Pelaksana Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_anggaran/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Pelaksana Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step2_add/'.base64_encode($internal_id));
			}
		}

		if ($this->input->post('reset_tanggal'))
		{
			$internal_id = $this->input->post('internal_id');
			$start_date  = $this->input->post('start_date');
			$end_date    = $this->input->post('end_date');
			$return      = $this->ubah_tanggal_pelaksana($internal_id, $start_date, $end_date);
			if ($return)
			{
				// $this->save_pelaksanaan_step2();
				Template::set_message('Berhasil Mereset Tanggal Pelaksana', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step2_add/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Mereset Tanggal Pelaksana', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step2_add/'.base64_encode($internal_id));
			}
		}

		$list_peserta[''] = 'Pilih Peserta';
		$query_peserta = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_peserta as $row) { $list_peserta[$row->id] = $row->nama; }
		Template::set('list_peserta', $list_peserta);

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) { $list_posisi[$row->id] = strtoupper($row->posisi_name); }
		Template::set('list_posisi', $list_posisi);

		$list_lokasi['0'] = 'Pilih Tujuan';
		$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
		foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = strtoupper($row->nama_kabkota); }
		Template::set('list_lokasi', $list_lokasi);

		$list_angkutan['0'] = 'Pilih Angkutan';
		$query_angkutan = $this->db->query("SELECT * FROM z_parameter_sbm_jenis_angkutan WHERE deleted = 0")->result();
		foreach ($query_angkutan as $row) { $list_angkutan[$row->id] = strtoupper($row->nama); }
		Template::set('list_angkutan', $list_angkutan);

		$list_sppd_anggaran = array(
			'0' => 'Pilih Anggaran',
			'1' => 'ANGGARAN ITJEN - PERJADIN',
			'2' => 'ANGGARAN ITJEN - NON PERJADIN',
			'3' => 'ANGGARAN NON ITJEN',
			'4' => 'TANPA ANGGARAN'
		);
		Template::set('list_sppd_anggaran', $list_sppd_anggaran);

		Template::set('internal_id', $internal_id);
		Template::render('wide_simwas');
	}

	public function pelaksanaan_step2_add_tes()
	{
		$internal_id = base64_decode($this->uri->segment(4));
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		if ($internal_id)
		{
			$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
			$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
			$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
			$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
			$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
			$this->db->where("a.id", $internal_id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
			$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$this->db->order_by("a.sort_order", "ASC");
			$detail_auditor = $this->db->get()->result();
			Template::set('detail_auditor', $detail_auditor);

			$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama", false);
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
			$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$detail_lokasi = $this->db->get()->result();
			Template::set('detail_lokasi', $detail_lokasi);

			$this->db->select("*", false);
			$this->db->from("z_parameter_pengawasan_tipe_sub");
			$this->db->where("deleted", 0);
			$this->db->where("blocked", 1);
			$ref_subtipe_blokir = $this->db->get()->result();
			Template::set('ref_subtipe_blokir', $ref_subtipe_blokir);

			$start_date = $detail->start_date;
			$end_date   = $detail->end_date;
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			$list_tanggal = $this->getDatesFromRange($start_date, $end_date);
			Template::set('list_tanggal', $list_tanggal);

			Template::set('toolbar_title','Ubah Pelaksanaan Pengawasan');
		}
		else
		{
			$start_date = date('Y-m-d');
			$end_date   = date('Y-m-d');
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			Template::set('toolbar_title','Tambah Pelaksanaan Pengawasan');
		}

		if ($this->input->post('simpan'))
		{
			$internal_id = $this->input->post('internal_id');
			$auditor_id  = $this->input->post('auditor_id');
			$return = $this->save_pelaksanaan_step2();
			if ($return)
			{
				Template::set_message('Berhasil Menyimpan Pelaksana Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step3_add/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Pelaksana Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step2_add/'.base64_encode($internal_id));
			}
		}

		if ($this->input->post('reset_tanggal'))
		{
			$internal_id = $this->input->post('internal_id');
			$start_date  = $this->input->post('start_date');
			$end_date    = $this->input->post('end_date');
			$return      = $this->ubah_tanggal_pelaksana($internal_id, $start_date, $end_date);
			if ($return)
			{
				// $this->save_pelaksanaan_step2();
				Template::set_message('Berhasil Mereset Tanggal Pelaksana', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step2_add/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Mereset Tanggal Pelaksana', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step2_add/'.base64_encode($internal_id));
			}
		}

		$list_peserta[''] = 'Pilih Peserta';
		$query_peserta = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_peserta as $row) { $list_peserta[$row->id] = $row->nama; }
		Template::set('list_peserta', $list_peserta);

		$list_posisi[''] = 'Pilih Posisi';
		$query_tujuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_tujuan as $row) { $list_posisi[$row->id] = strtoupper($row->posisi_name); }
		Template::set('list_posisi', $list_posisi);

		$list_lokasi['0'] = 'Pilih Tujuan';
		$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
		foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = strtoupper($row->nama_kabkota); }
		Template::set('list_lokasi', $list_lokasi);

		$list_angkutan['0'] = 'Pilih Angkutan';
		$query_angkutan = $this->db->query("SELECT * FROM z_parameter_sbm_jenis_angkutan WHERE deleted = 0")->result();
		foreach ($query_angkutan as $row) { $list_angkutan[$row->id] = strtoupper($row->nama); }
		Template::set('list_angkutan', $list_angkutan);

		$list_sppd_anggaran = array(
			'0' => 'Pilih Anggaran',
			'1' => 'ANGGARAN ITJEN - PERJADIN',
			'2' => 'ANGGARAN ITJEN - NON PERJADIN',
			'3' => 'ANGGARAN NON ITJEN',
			'4' => 'TANPA ANGGARAN'
		);
		Template::set('list_sppd_anggaran', $list_sppd_anggaran);

		Template::set('internal_id', $internal_id);
		Template::render('wide_simwas');
	}

	public function perencanaan_anggaran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 		= base64_decode($this->uri->segment(4));
		if ($internal_id)
		{
			$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
			$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
			$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
			$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
			$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
			$this->db->where("a.id", $internal_id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama, e.nama as negara_nama", false);
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
			$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
			$this->db->join("z_parameter_satker_negara e","a.negara_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$this->db->group_by("a.provinsi_id");
			$detail_lokasi = $this->db->get()->result();
			Template::set('detail_lokasi', $detail_lokasi);

			// if ($detail_lokasi) {
			// 	$this->db->select("*", false);
			// 	$this->db->from("z_audit_internal_plan_anggaran");
			// 	$this->db->where("deleted", 0);
			// 	$this->db->where("internal_id", $internal_id);
			// 	$this->db->where("provinsi_id", $detail_lokasi[0]->provinsi_id);
			// 	$cek_perencanaan = $this->db->get()->row();
			// 	if (!$cek_perencanaan) {
			// 		Template::set_message('Berhasil menyimpan data', 'success');
			// 		Template::redirect($this->module_path.$this->controller_path.'/perencanaan_anggaran_manage/'.base64_encode($internal_id).'/'.base64_encode($detail_lokasi[0]->id));
			// 	}
			// }

			Template::set('toolbar_title','Mapping Perencanaan Anggaran');
		}
		else
		{
			Template::set_message('Data tidak ditemukan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
		}

		Template::set('internal_id', $internal_id);
		Template::render();
	}

	public function perencanaan_anggaran_manage()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id 		= base64_decode($this->uri->segment(4));
		$internal_lokasi_id = base64_decode($this->uri->segment(5));
		$tahun              = date('Y');
		if ($internal_id)
		{
			$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
			$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
			$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
			$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
			$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
			$this->db->where("a.id", $internal_id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
			$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$this->db->order_by("a.sort_order", "ASC");
			$detail_auditor = $this->db->get()->result();
			Template::set('detail_auditor', $detail_auditor);

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
			$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.kategori", "EKSTERNAL");
			$this->db->where("a.internal_id", $internal_id);
			$this->db->order_by("a.sort_order", "ASC");
			$detail_eksternal = $this->db->get()->result();
			Template::set('detail_eksternal', $detail_eksternal);

			$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama, e.nama as negara_nama", false);
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
			$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
			$this->db->join("z_parameter_satker_negara e","a.negara_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.id", $internal_lokasi_id);
			$detail_lokasi = $this->db->get()->row();
			Template::set('detail_lokasi', $detail_lokasi);

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_plan_anggaran");
			$this->db->where("deleted", 0);
			$this->db->where("sbm_kategori_id", 1);
			$this->db->where("internal_id", $internal_id);
			$this->db->where("provinsi_id", $detail_lokasi->provinsi_id);
			$this->db->order_by("jenis_transportasi");
			$daftar_transportasi = $this->db->get()->result();
			Template::set('daftar_transportasi', $daftar_transportasi);

			$this->db->select("a.*, b.nama as spj_kategori_nama", false);
			$this->db->from("z_audit_internal_plan_anggaran a");
			$this->db->join("z_parameter_spj_kategori b","a.spj_kategori_id = b.id AND b.deleted = 0","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.sbm_kategori_id", 2);
			$this->db->where("a.internal_id", $internal_id);
			$this->db->where("a.provinsi_id", $detail_lokasi->provinsi_id);
			$daftar_harian = $this->db->get()->result();
			Template::set('daftar_harian', $daftar_harian);

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_plan_anggaran");
			$this->db->where("deleted", 0);
			$this->db->where("sbm_kategori_id", 8);
			$this->db->where("internal_id", $internal_id);
			$this->db->where("provinsi_id", $detail_lokasi->provinsi_id);
			$daftar_pmeeting = $this->db->get()->result();
			Template::set('daftar_pmeeting', $daftar_pmeeting);

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_plan_anggaran");
			$this->db->where("deleted", 0);
			$this->db->where("sbm_kategori_id", 3);
			$this->db->where("internal_id", $internal_id);
			$this->db->where("provinsi_id", $detail_lokasi->provinsi_id);
			$daftar_penginapan = $this->db->get()->result();
			Template::set('daftar_penginapan', $daftar_penginapan);

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_plan_anggaran");
			$this->db->where("deleted", 0);
			$this->db->where("sbm_kategori_id", 4);
			$this->db->where("internal_id", $internal_id);
			$this->db->where("provinsi_id", $detail_lokasi->provinsi_id);
			$daftar_representasi = $this->db->get()->result();
			Template::set('daftar_representasi', $daftar_representasi);

			$this->db->select("a.*, b.nama as narsum_kategori", false);
			$this->db->from("z_audit_internal_plan_anggaran a");
			$this->db->join("z_parameter_sbm_honorarium_narasumber b","a.sbm_honorarium_narasumber_id = b.id AND b.deleted = 0","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.sbm_kategori_id", 6);
			$this->db->where("a.internal_id", $internal_id);
			$this->db->where("a.provinsi_id", $detail_lokasi->provinsi_id);
			$daftar_narsum = $this->db->get()->result();
			Template::set('daftar_narsum', $daftar_narsum);

			$this->db->select("a.*, b.nama as biaya_lain_nama", false);
			$this->db->from("z_audit_internal_plan_anggaran a");
			$this->db->join("z_parameter_sbm_lain b","a.sbm_lain_id = b.id AND b.deleted = 0","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.sbm_kategori_id", 7);
			$this->db->where("a.internal_id", $internal_id);
			$this->db->where("a.provinsi_id", $detail_lokasi->provinsi_id);
			$daftar_lain = $this->db->get()->result();
			Template::set('daftar_lain', $daftar_lain);

			Template::set('toolbar_title','Mapping Perencanaan Anggaran');
		}
		else
		{
			Template::set_message('Data tidak ditemukan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
		}

		if ($this->input->post('simpan'))
		{
			$internal_id = $this->input->post('internal_id');
			$return = $this->save_perencanaan_anggaran();
			if ($return)
			{
				Template::set_message('Berhasil Menyimpan Perencanaan Anggaran', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_anggaran/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Perencanaan Anggaran', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/perencanaan_anggaran/'.base64_encode($internal_id));
			}
		}

		$list_lokasi['0'] = 'Pilih Tujuan';
		$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
		foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = strtoupper($row->nama_kabkota); }
		Template::set('list_lokasi', $list_lokasi);

		$list_transportasi = array(
			'' => 'Pilih Jenis Transportasi',
			'1' => 'JABODETABEK',
			'2' => 'PESAWAT',
			'3' => 'TAXI',
			'4' => 'SEWA',
		);
		Template::set('list_transportasi', $list_transportasi);

		$list_paket_meeting = array(
			'' => 'Pilih Paket Meeting',
			'1' => 'HALFDAY',
			'2' => 'FULLDAY',
			'3' => 'FULLBOARD',
		);
		Template::set('list_paket_meeting', $list_paket_meeting);

		$list_spj_kategori[''] = 'Pilih Kategori SPJ';
		$query_kategori_spj = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0")->result();
		foreach ($query_kategori_spj as $row) { $list_spj_kategori[$row->id] = $row->nama; }
		Template::set('list_spj_kategori', $list_spj_kategori);

		$list_sbm_honorarium_narasumber[''] = 'Pilih Kategori Narasumber';
		$query_sbm_honorarium = $this->db->query("SELECT * FROM z_parameter_sbm_honorarium_narasumber WHERE deleted = 0 AND tahun = '$tahun'")->result();
		foreach ($query_sbm_honorarium as $row) { $list_sbm_honorarium_narasumber[$row->id] = $row->nama; }
		Template::set('list_sbm_honorarium_narasumber', $list_sbm_honorarium_narasumber);

		$list_sbm_lain[''] = 'Pilih Jenis Biaya';
		$query_sbm_lain = $this->db->query("SELECT * FROM z_parameter_sbm_lain WHERE deleted = 0")->result();
		foreach ($query_sbm_lain as $row) { $list_sbm_lain[$row->id] = $row->nama; }
		Template::set('list_sbm_lain', $list_sbm_lain);

		$tgl1         = new DateTime($detail->start_date);
		$tgl2         = new DateTime($detail->end_date);
		$jumlah_hari  = $tgl2->diff($tgl1)->days + 1;
		Template::set('jumlah_hari', $jumlah_hari);

		Template::set('internal_id', $internal_id);
		Template::set('internal_lokasi_id', $internal_lokasi_id);
		Template::render();
	}

	public function pelaksanaan_step3_add()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		$from        = $this->input->get('from');
		if ($internal_id)
		{
			$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
			$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
			$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
			$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
			$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
			$this->db->where("a.id", $internal_id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
			$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$this->db->order_by("a.sort_order", "ASC");
			$detail_auditor = $this->db->get()->result();
			Template::set('detail_auditor', $detail_auditor);

			$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama, e.nama as negara_nama", false);
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
			$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
			$this->db->join("z_parameter_satker_negara e","a.negara_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$detail_lokasi = $this->db->get()->result();
			Template::set('detail_lokasi', $detail_lokasi);

			$this->db->select("*", false);
			$this->db->from("z_parameter_pengawasan_tipe_sub");
			$this->db->where("deleted", 0);
			$this->db->where("blocked", 1);
			$ref_subtipe_blokir = $this->db->get()->result();
			Template::set('ref_subtipe_blokir', $ref_subtipe_blokir);

			$start_date = $detail->start_date;
			$end_date   = $detail->end_date;
			Template::set('start_date', $start_date);
			Template::set('end_date', $end_date);

			$list_berangkat[''] = 'Pilih Asal';
			$query_lokasi_asal = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 ORDER BY nama")->result();
			foreach ($query_lokasi_asal as $row) { $list_berangkat[$row->id] = strtoupper($row->nama); }
			Template::set('list_berangkat', $list_berangkat);

			if ($detail->jenis_perjadin == 1)
			{
				$list_tujuan['0'] = 'Pilih Tujuan';
				$query_lokasi_tujuan = $this->db->query("SELECT a.*, b.nama as nama_negara FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_negara b ON a.negara_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.negara_id ORDER BY b.nama")->result();
				foreach ($query_lokasi_tujuan as $row) { $list_tujuan[$row->id] = strtoupper($row->nama_negara); }
				Template::set('list_tujuan', $list_tujuan);
			}
			else
			{
				$list_tujuan['0'] = 'Pilih Tujuan';
				$query_lokasi_tujuan = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
				foreach ($query_lokasi_tujuan as $row) { $list_tujuan[$row->id] = strtoupper($row->nama_kabkota); }
				Template::set('list_tujuan', $list_tujuan);
			}

			$list_tanggal = $this->getDatesFromRange($start_date, $end_date);
			Template::set('list_tanggal', $list_tanggal);

			Template::set('toolbar_title','Mapping Tanggal & Pengurutan Pelaksana');
		}
		else
		{
			Template::set_message('Data tidak ditemukan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
		}

		if ($this->input->post('simpan'))
		{
			$internal_id = $this->input->post('internal_id');
			$auditor_id  = $this->input->post('auditor_id');
			$return = $this->save_pelaksanaan_step3();
			if ($return)
			{
				Template::set_message('Berhasil Menyimpan Pelaksana Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Pelaksana Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step3_add/'.base64_encode($internal_id));
			}
		}

		if ($this->input->post('reset_tanggal'))
		{
			$internal_id = $this->input->post('internal_id');
			$start_date  = $this->input->post('start_date');
			$end_date    = $this->input->post('end_date');
			$return      = $this->ubah_tanggal_pelaksana($internal_id, $start_date, $end_date);
			if ($return)
			{
				// $this->save_pelaksanaan_step2();
				Template::set_message('Berhasil Mereset Tanggal Pelaksana', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step3_add/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Mereset Tanggal Pelaksana', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step3_add/'.base64_encode($internal_id));
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('from', $from);
		Template::render('wide_simwas');
	}

	public function pelaksanaan_step4_add()
	{
		$internal_id = base64_decode($this->uri->segment(4));
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		if ($internal_id)
		{
			$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
			$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
			$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
			$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
			$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
			$this->db->where("a.id", $internal_id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama", false);
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
			$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$detail_lokasi = $this->db->get()->result();
			Template::set('detail_lokasi', $detail_lokasi);

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_schedule_room");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("deleted", 0);
			$room = $this->db->get()->result();
			Template::set('room', $room);

			$list_auditor[''] = 'Pilih Pembicara';
			foreach ($auditor_result as $row)
			{
				if ($row->kategori == 'EKSTERNAL')
				{
					$list_auditor[$row->eksternal_nama] = $row->eksternal_nama;
				}
				else
				{
					$list_auditor[$row->auditor_name] = $row->auditor_name;
				}
			}
			Template::set('list_auditor', $list_auditor);
			Template::set('toolbar_title','Manage Susunan Acara');
		}
		else
		{
			Template::set_message('Data tidak ditemukan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
		}

		if ($this->input->post('simpan'))
		{
			$internal_id = $this->input->post('internal_id');
			$return      = $this->save_pelaksanaan_rundown_acara();
			if($return)
			{
				Template::set_message('Berhasil Menyimpan Ruangan & Susunan Acara', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step5_add/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Ruangan & Susunan Acara', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step4_add/'.base64_encode($internal_id));
			}
		}

		Template::set('internal_id', $internal_id);
		Template::render('wide_simwas');
	}

	public function pelaksanaan_mapping_peserta_anggaran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));
		if ($internal_id)
		{
			$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
			$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
			$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
			$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
			$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
			$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
			$this->db->where("a.id", $internal_id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
			$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$this->db->order_by("a.sort_order", "ASC");
			$detail_auditor = $this->db->get()->result();
			Template::set('detail_auditor', $detail_auditor);

			$this->db->select("a.*, c.nama as provinsi_nama, d.nama as kabkota_nama", false);
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
			$this->db->join("z_parameter_satker_provinsi c","a.provinsi_id = c.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota d","a.kabkota_id = d.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $internal_id);
			$detail_lokasi = $this->db->get()->result();
			Template::set('detail_lokasi', $detail_lokasi);

			$list_sppd_anggaran = array(
				'0' => 'Pilih Anggaran',
				'1' => 'ANGGARAN ITJEN - PERJADIN',
				'2' => 'ANGGARAN ITJEN - NON PERJADIN',
				'3' => 'ANGGARAN NON ITJEN',
				'4' => 'TANPA ANGGARAN'
			);
			Template::set('list_sppd_anggaran', $list_sppd_anggaran);

			Template::set('toolbar_title','Mapping Anggaran Pelaksana');
		}
		else
		{
			Template::set_message('Data tidak ditemukan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
		}

		if ($this->input->post('simpan'))
		{
			$internal_id = $this->input->post('internal_id');
			$return = $this->save_pelaksanaan_mapping_anggaran();
			if ($return)
			{
				Template::set_message('Berhasil Menyimpan Pelaksana Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_surat_tugas/'.base64_encode($internal_id));
			}
			else
			{
				Template::set_message('Gagal Menyimpan Pelaksana Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan_step3_add/'.base64_encode($internal_id));
			}
		}

		Template::set('internal_id', $internal_id);
		Template::render('wide_simwas');
	}

	public function save_perencanaan_anggaran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id              			  = $this->input->post('id');
		$internal_id                  = $this->input->post('internal_id');
		$negara_id                    = $this->input->post('negara_id');
		$provinsi_id                  = $this->input->post('provinsi_id');
		$kabkota_id                   = $this->input->post('kabkota_id');
		$sbm_kategori_id              = $this->input->post('sbm_kategori_id');
		$spj_kategori_id              = $this->input->post('spj_kategori_id');
		$jenis_transportasi           = $this->input->post('jenis_transportasi');
		$jenis_paket_meeting          = $this->input->post('jenis_paket_meeting');
		$sbm_honorarium_narasumber_id = $this->input->post('sbm_honorarium_narasumber_id');
		$sbm_lain_id         		  = $this->input->post('sbm_lain_id');
		$rincian         			  = $this->input->post('rincian');
		$jumlah_pax         		  = $this->input->post('pax');
		$jumlah_pengkali         	  = $this->input->post('hari');
		$nominal         			  = $this->input->post('biaya');
		$total         				  = $this->input->post('jumlah');
		$keterangan         		  = $this->input->post('keterangan');

		$jumlah_biaya        		  = COUNT($rincian);
		if ($jumlah_biaya > 0) {
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_plan_anggaran");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("negara_id", $negara_id);
			$this->db->where("provinsi_id", $provinsi_id);
			$this->db->where("kabkota_id", $kabkota_id);
			$this->db->where("deleted", 0);
			$cek = $this->db->get()->row();
			if ($cek) {
				$data_delete['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$this->db->where("negara_id", $negara_id);
				$this->db->where("provinsi_id", $provinsi_id);
				$this->db->where("kabkota_id", $kabkota_id);
				$this->db->update("z_audit_internal_plan_anggaran", $data_delete);
			}

			for ($i=0; $i < $jumlah_biaya; $i++)
			{
				$data = array(
					'internal_id'           	   => $internal_id,
					'negara_id' 	 			   => $negara_id,
					'provinsi_id' 	 			   => $provinsi_id,
					'kabkota_id'     			   => $kabkota_id,
					'sbm_kategori_id'  			   => $sbm_kategori_id[$i],
					'spj_kategori_id'  			   => $spj_kategori_id[$i],
					'jenis_transportasi'      	   => $jenis_transportasi[$i],
					'jenis_paket_meeting'      	   => $jenis_paket_meeting[$i],
					'sbm_honorarium_narasumber_id' => $sbm_honorarium_narasumber_id[$i],
					'sbm_lain_id'      			   => $sbm_lain_id[$i],
					'rincian'      				   => $rincian[$i],
					'jumlah_pax'      			   => (float)str_replace('.', '', $jumlah_pax[$i]),
					'jumlah_pengkali'      		   => (float)str_replace('.', '', $jumlah_pengkali[$i]),
					'nominal'      				   => (float)str_replace('.', '', $nominal[$i]),
					'total'      				   => (float)str_replace('.', '', $total[$i]),
					'keterangan'      			   => $keterangan[$i],
				);

				if ($id[$i] != '')
				{
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$data['deleted'] = 0;
					$this->db->where("id", $id[$i]);
					$this->db->update("z_audit_internal_plan_anggaran", $data);
				}
				else
				{
					$data['created_by']       = $this->auth->user_id();
					$data['created_username'] = $this->auth->user_name();
					$data['created_on']       = date('Y-m-d H:i:s', time());
					$this->audit_internal_plan_anggaran_model->insert($data);
				}
			}
			return true;
		} else {
			return false;
		}
	}

	public function save_pelaksanaan_step1()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$json 				 = $this->input->post('json');
		$internal_id         = $this->input->post('internal_id');

		$tahun               = $this->input->post('tahun');
		$pelaksana_id        = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$tipe_id             = $this->input->post('tipe_id');
		$sub_tipe_id         = $this->input->post('sub_tipe_id');
		$survey              = $this->input->post('survey');
		$pengawasan          = $this->input->post('pengawasan');
		$program_prioritas   = $this->input->post('program_prioritas');
		$periode             = $this->input->post('periode', TRUE);
		$judul               = $this->input->post('judul', TRUE);
		$start_date          = $this->input->post('start_date');
		$start_date_sebelum  = $this->input->post('start_date_sebelum');
		$end_date            = $this->input->post('end_date');
		$end_date_sebelum    = $this->input->post('end_date_sebelum');
		$start_time          = $this->input->post('start_time');
		$end_time            = $this->input->post('end_time');
		$menimbang           = $this->input->post('menimbang');
		$dasar               = $this->input->post('dasar');
		$tugas               = $this->input->post('tugas');
		$jenis_anggaran      = $this->input->post('jenis_anggaran');
		$jenis_perjadin      = $this->input->post('jenis_perjadin');
		$biaya               = $this->input->post('biaya', TRUE);

		$kode_kegiatan       = $this->input->post('kode_kegiatan');
		$kode_kro            = $this->input->post('kode_kro');
		$kode_ro             = $this->input->post('kode_ro');
		$kode_komponen       = $this->input->post('kode_komponen');
		$kode_subkomponen    = $this->input->post('kode_subkomponen');
		$usulan_mak          = $this->input->post('usulan_mak', TRUE);

		// Detail Lokasi (Array)
		$lokasi_id 		     = $this->input->post('lokasi_id');
		$tujuan_negara_id 	 = $this->input->post('tujuan_negara_id');
		$tujuan_provinsi_id  = $this->input->post('tujuan_provinsi_id');
		$tujuan_kabkota_id   = $this->input->post('tujuan_kabkota_id');
		$lokasi_detail       = $this->input->post('lokasi_detail');
		$latlng              = $this->input->post('latlng');
		$latitude            = $this->input->post('latitude');
		$longitude           = $this->input->post('longitude');
		$alamat              = $this->input->post('alamat');
		$negara              = $this->input->post('negara');
		$provinsi            = $this->input->post('provinsi');
		$kabkota             = $this->input->post('kabkota');
		$kecamatan           = $this->input->post('kecamatan');
		$kelurahan           = $this->input->post('kelurahan');
		$kode_pos            = $this->input->post('kode_pos');
		
		if ($survey != '') {
			$survey = $survey;
		} else {
			$survey = 0;
		}

		if ($pengawasan != '') {
			$pengawasan = $pengawasan;
		} else {
			$pengawasan = 0;
		}

		if ($jenis_perjadin == 1)
		{
			$jumlah_lokasi    = COUNT($tujuan_negara_id);
		}
		else
		{
			$jumlah_lokasi    = COUNT($tujuan_provinsi_id);
		}

		// Perencanaan PKPT / PKPP
		$internal_plan_id   = $this->input->post('internal_plan_id');

		if ($pelaksana_id == 1)
		{
			$kategori_usulan = 'PKPP';
			$format_st 		 = 8;
		}
		else
		{
			$kategori_usulan = 'PKPT';
			$format_st 		 = 8;
		}

		if ($pelaksana_id == 1)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}
		else if ($pelaksana_id == 3)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}
		else if ($pelaksana_id == 4)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}
		else if ($pelaksana_id == 5)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}
		else if ($pelaksana_id == 6)
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}
		else
		{
			$kop_st = 'INSPEKTORAT-JENDERAL-2026.png';
		}

		if (trim($start_time == ''))
		{
			$start_time = null;
		}

		if (trim($end_time == ''))
		{
			$end_time = null;
		}

		$data = array(
			"tahun"               => $tahun,
			"pelaksana_id"        => $pelaksana_id,
			"pelaksana_bidang_id" => $pelaksana_bidang_id,
			"tipe_id"             => $tipe_id,
			"sub_tipe_id"         => $sub_tipe_id,
			"survey"              => $survey,
			"pengawasan"          => $pengawasan,
			"program_prioritas"   => $program_prioritas,
			"periode"             => $periode,
			"judul"               => $judul,
			"start_date"          => $start_date,
			"end_date"            => $end_date,
			"start_time"          => $start_time,
			"end_time"            => $end_time,
			"menimbang"           => $menimbang,
			"dasar"               => $dasar,
			"tugas"               => $tugas,
			"jenis_anggaran"      => $jenis_anggaran,
			"jenis_perjadin"      => $jenis_perjadin,
			"biaya"               => $biaya,
			"kode_kegiatan"       => $kode_kegiatan,
			"kode_kro"            => $kode_kro,
			"kode_ro"             => $kode_ro,
			"kode_komponen"       => $kode_komponen,
			"kode_subkomponen"    => $kode_subkomponen,
			"usulan_mak"          => $usulan_mak,
			"kop_st"              => $kop_st,
		);

		if ($internal_id != '')
		{
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $internal_id);
			$hasil = $this->db->update("z_audit_internal", $data);
			if($hasil)
			{
				// Insert Log
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Perubahan Penugasan'), base64_encode('Penugasan telah diubah'), base64_encode(null));

				$this->db->select("*", false);
				$this->db->from("z_audit_internal_lokasi");
				$this->db->where("internal_id", $internal_id);
				$this->db->where("deleted", 0);
				$cek_lokasi = $this->db->get()->row();
				if ($cek_lokasi)
				{
					$data_delete_lokasi['deleted'] = 1;
					$this->db->where("internal_id", $internal_id);
					$hapus_lokasi = $this->db->update("z_audit_internal_lokasi", $data_delete_lokasi);
					if ($hapus_lokasi)
					{
						if ($jumlah_lokasi > 0)
						{
							for ($i=0; $i < $jumlah_lokasi; $i++)
							{
								$data_lokasi = array(
									'internal_id'      => $internal_id,
									'negara_id'		     => $tujuan_negara_id[$i],
									'provinsi_id'      => $tujuan_provinsi_id[$i],
									'kabkota_id'       => $tujuan_kabkota_id[$i],
									'lokasi_detail'    => $lokasi_detail[$i],
									'latlng'           => $latlng[$i],
									'latitude'         => $latitude[$i],
									'longitude'        => $longitude[$i],
									'alamat'           => $alamat[$i],
									'negara'           => $negara[$i],
									'provinsi'         => $provinsi[$i],
									'kabkota'          => $kabkota[$i],
									'kecamatan'        => $kecamatan[$i],
									'kelurahan'        => $kelurahan[$i],
									'kode_pos'         => $kode_pos[$i]
								);

								if ($lokasi_id[$i] != '')
								{
									$data_lokasi['modified_by']       = $this->auth->user_id();
									$data_lokasi['modified_username'] = $this->auth->user_name();
									$data_lokasi['modified_on']       = date('Y-m-d H:i:s', time());
									$data_lokasi['deleted'] = 0;
									$this->db->where("id", $lokasi_id[$i]);
									$this->db->update("z_audit_internal_lokasi", $data_lokasi);
								}
								else
								{
									$data_lokasi['created_by']       = $this->auth->user_id();
									$data_lokasi['created_username'] = $this->auth->user_name();
									$data_lokasi['created_on']       = date('Y-m-d H:i:s', time());
									$this->audit_internal_lokasi_model->insert($data_lokasi);
								}
							}
						}
					}
				}
				else
				{
					if ($jumlah_lokasi > 0)
					{
						for ($i=0; $i < $jumlah_lokasi; $i++)
						{
							$data_lokasi[] = array(
								'internal_id'      => $internal_id,
								'negara_id'		     => $tujuan_negara_id[$i],
								'provinsi_id'      => $tujuan_provinsi_id[$i],
								'kabkota_id'       => $tujuan_kabkota_id[$i],
								'lokasi_detail'    => $lokasi_detail[$i],
								'latlng'           => $latlng[$i],
								'latitude'         => $latitude[$i],
								'longitude'        => $longitude[$i],
								'alamat'           => $alamat[$i],
								'negara'           => $negara[$i],
								'provinsi'         => $provinsi[$i],
								'kabkota'          => $kabkota[$i],
								'kecamatan'        => $kecamatan[$i],
								'kelurahan'        => $kelurahan[$i],
								'kode_pos'         => $kode_pos[$i],
								'created_by'       => $this->auth->user_id(),
								'created_username' => $this->auth->user_name(),
								'created_on'       => date('Y-m-d H:i:s', time())
							);
						}
						$this->audit_internal_lokasi_model->insert_batch($data_lokasi);
					}
				}

				// Cek SPJ
				$this->db->select("*", false);
				$this->db->from("z_spj");
				$this->db->where("internal_id", $internal_id);
				$this->db->where("deleted", 0);
				$cek_spj = $this->db->get()->row();
				if ($cek_spj)
				{
					if (trim($judul) != '')
					{
						$data_spj = array(
							"uraian" => $judul,
						);

						$this->db->where("internal_id", $internal_id);
						$this->db->where("deleted", 0);
						$this->db->update("z_spj", $data_spj);
					}
				}

				// Cek Perubahan Tanggal
				if ($start_date_sebelum != $start_date || $end_date_sebelum != $end_date)
				{
					$this->ubah_tanggal_pelaksana($internal_id, $start_date, $end_date);
				}

				// Cek Perencanaan
				$this->cek_perencanaan_program_pengawasan($internal_plan_id, $internal_id);
				if ($json == 'true') {
					$result['internal_id'] = $internal_id;
					$result['status']      = 'success';
					$result['msg']         = 'Surat Tugas Berhasil Disimpan';
					die(json_encode($result));
				} else {
					return $internal_id;
				}
			}
			else
			{
				if ($json == 'true') {
					$result['internal_id'] = $internal_id;
					$result['status']      = 'error';
					$result['msg']         = 'Surat Tugas Gagal Disimpan';
					die(json_encode($result));
				} else {
					return false;
				}
			}
		}
		else
		{
			$pengkodean        = 'N'.$kategori_usulan;
			$nopengawasan      = $this->audit_internal_model->ambilnomor($pengkodean);
			$no_pengawasan     = $nopengawasan;
			$update_pengawasan = $no_pengawasan + 1;
			$kode_pengawasan   = $pengkodean.'-'.$no_pengawasan;
			$this->audit_internal_model->updatenomor($pengkodean, $update_pengawasan);

			if ($tipe_id == 1) {
				$data['database_tl'] = 1;
			}

			$data['format_st']        = $format_st;
			$data['non']  		      = 1;
			$data['kategori']  		  = 'NON '.$kategori_usulan;
			$data['kode']             = $kode_pengawasan;
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->audit_internal_model->insert($data);
			if($hasil)
			{
				// Insert Log
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($hasil), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Draft Penugasan'), base64_encode('Draft penugasan telah dibuat'), base64_encode(null));

				if ($jumlah_lokasi > 0)
				{
					for ($i=0; $i < $jumlah_lokasi; $i++)
					{
						$data_lokasi[] = array(
							'internal_id'      => $hasil,
							'negara_id'		     => $tujuan_negara_id[$i],
							'provinsi_id'      => $tujuan_provinsi_id[$i],
							'kabkota_id'       => $tujuan_kabkota_id[$i],
							'lokasi_detail'    => $lokasi_detail[$i],
							'latlng'           => $latlng[$i],
							'latitude'         => $latitude[$i],
							'longitude'        => $longitude[$i],
							'alamat'           => $alamat[$i],
							'negara'           => $negara[$i],
							'provinsi'         => $provinsi[$i],
							'kabkota'          => $kabkota[$i],
							'kecamatan'        => $kecamatan[$i],
							'kelurahan'        => $kelurahan[$i],
							'kode_pos'         => $kode_pos[$i],
							'created_by'       => $this->auth->user_id(),
							'created_username' => $this->auth->user_name(),
							'created_on'       => date('Y-m-d H:i:s', time())
						);
					}
					$this->audit_internal_lokasi_model->insert_batch($data_lokasi);
				}

				// Cek Perencanaan
				$this->cek_perencanaan_program_pengawasan($internal_plan_id, $hasil);
				if ($json == 'true') {
					$result['internal_id'] = $hasil;
					$result['status']      = 'success';
					$result['msg']         = 'Surat Tugas Berhasil Disimpan';
					die(json_encode($result));
				} else {
					return $hasil;
				}
			}
			else
			{
				if ($json == 'true') {
					$result['internal_id'] = null;
					$result['status']      = 'error';
					$result['msg']         = 'Surat Tugas Gagal Disimpan';
					die(json_encode($result));
				} else {
					return false;
				}
			}
		}
	}

	public function save_pelaksanaan_step2()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$json 				      = $this->input->post('json');
		$internal_id              = $this->input->post('internal_id');
		$start_date               = $this->input->post('start_date');
		$end_date                 = $this->input->post('end_date');

		$id_auditor_internal      = $this->input->post('id_auditor_internal');
		$internal_jabatan      	  = $this->input->post('internal_jabatan');
		$auditor_id               = $this->input->post('auditor_id');
		$posisi_id                = $this->input->post('posisi_id');
		$internal_jenis_angkutan  = $this->input->post('internal_jenis_angkutan');
		$internal_sppd_anggaran   = $this->input->post('internal_sppd_anggaran');

		$id_auditor_eksternal     = $this->input->post('id_auditor_eksternal');
		$eksternal_nama           = $this->input->post('eksternal_nama');
		$eksternal_nip            = $this->input->post('eksternal_nip');
		$eksternal_jabatan        = $this->input->post('eksternal_jabatan');
		$eksternal_panggol        = $this->input->post('eksternal_panggol');
		$eksternal_instansi       = $this->input->post('eksternal_instansi');
		$eksternal_posisi_id      = $this->input->post('eksternal_posisi_id');
		$eksternal_jenis_angkutan = $this->input->post('eksternal_jenis_angkutan');
		$eksternal_sppd_anggaran  = $this->input->post('eksternal_sppd_anggaran');

		$jumlah_auditor_internal  = COUNT($auditor_id);
		$jumlah_auditor_eksternal = COUNT($eksternal_nama);

		if ($jumlah_auditor_internal > 0 || $jumlah_auditor_eksternal > 0)
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_lokasi");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("deleted", 0);
			$lokasi_tujuan = $this->db->get()->row();

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_auditor");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("kategori", "INTERNAL");
			$this->db->where("deleted", 0);
			$cek_auditor_internal = $this->db->get()->row();
			if ($cek_auditor_internal)
			{
				$deleted['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$this->db->where("kategori", "INTERNAL");
				$hapus_auditor_internal = $this->db->update("z_audit_internal_auditor", $deleted);
				if ($hapus_auditor_internal)
				{
					if ($jumlah_auditor_internal > 0)
					{
						for ($i=0; $i < $jumlah_auditor_internal; $i++)
						{
							$this->db->select("a.*, b.nama as satker", false);
							$this->db->from("z_manajemen_auditor a");
							$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
							$this->db->where("a.id", $auditor_id[$i]);
							$cek_master_pegawai = $this->db->get()->row();
							if ($cek_master_pegawai)
							{
								$internal_nama     = $cek_master_pegawai->nama;
								$internal_nip      = $cek_master_pegawai->nip;
								// $internal_jabatan  = $cek_master_pegawai->jabatan;
								$internal_panggol  = $cek_master_pegawai->pangkat.' - '.$cek_master_pegawai->golongan;
								$internal_instansi = $cek_master_pegawai->satker;
							}
							else
							{
								$internal_nama     = null;
								$internal_nip      = 0;
								// $internal_jabatan  = '-';
								$internal_panggol  = '-';
								$internal_instansi = '-';
							}

							if ($internal_jabatan[$i] == '') { $internal_jabatan[$i] = '-'; }

							$data_auditor_internal = array(
								"internal_id"        => $internal_id,
								"auditor_id"         => $auditor_id[$i],
								"posisi_id"          => $posisi_id[$i],
								"kategori"           => "INTERNAL",
								"start_date"         => $start_date,
								"end_date"           => $end_date,
								"eksternal_nama"     => $internal_nama,
								"eksternal_nip"      => $internal_nip,
								"eksternal_jabatan"  => $internal_jabatan[$i],
								"eksternal_panggol"  => $internal_panggol,
								"eksternal_instansi" => $internal_instansi,
								'jenis_angkutan'     => $internal_jenis_angkutan[$i],
							);
							if ($internal_sppd_anggaran[$i] != '') { $data_auditor_internal['sppd_anggaran'] = $internal_sppd_anggaran[$i]; }

							if ($id_auditor_internal[$i] != '')
							{
								$data_auditor_internal['modified_by']       = $this->auth->user_id();
								$data_auditor_internal['modified_username'] = $this->auth->user_name();
								$data_auditor_internal['modified_on']       = date('Y-m-d H:i:s', time());
								$data_auditor_internal['deleted'] = 0;
								$this->db->where("id", $id_auditor_internal[$i]);
								$hasil = $this->db->update("z_audit_internal_auditor", $data_auditor_internal);

								$this->db->select("*", false);
								$this->db->from("z_spj_pelaksana");
								$this->db->where("internal_id", $internal_id);
								$this->db->where("internal_auditor_id", $id_auditor_internal[$i]);
								$cek_spj = $this->db->get()->row();
								if ($cek_spj)
								{
									$data_spj_pelaksana = array(
										"auditor_id"       => $auditor_id[$i],
										"nip"              => $internal_nip,
										"nama"             => $internal_nama,
										"pangkat_golongan" => $internal_panggol,
										"jabatan"          => $internal_jabatan[$i],
										"instansi"         => 'Inspektorat Jenderal Kem. Transmigrasi',
									);

									$this->db->where("id", $cek_spj->id);
									$this->db->update("z_spj_pelaksana", $data_spj_pelaksana);
								}
							}
							else
							{
								if ($lokasi_tujuan)
								{
									$data_auditor_internal['internal_lokasi_id'] = $lokasi_tujuan->id;
								}
								else
								{
									$data_auditor_internal['internal_lokasi_id'] = 0;
								}

								$data_auditor_internal['created_by']       = $this->auth->user_id();
								$data_auditor_internal['created_username'] = $this->auth->user_name();
								$data_auditor_internal['created_on']       = date('Y-m-d H:i:s', time());
								$hasil = $this->audit_internal_auditor_model->insert($data_auditor_internal);
								if ($hasil)
								{
									$this->save_pelaksanaan_tanggal($internal_id, $hasil, $start_date, $end_date);
								}
							}
						}
					}
				}
			}
			else
			{
				if ($jumlah_auditor_internal > 0)
				{
					for ($i=0; $i < $jumlah_auditor_internal; $i++)
					{
						$this->db->select("a.*, b.nama as satker", false);
						$this->db->from("z_manajemen_auditor a");
						$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
						$this->db->where("a.id", $auditor_id[$i]);
						$cek_master_pegawai = $this->db->get()->row();
						if ($cek_master_pegawai)
						{
							$internal_nama     = $cek_master_pegawai->nama;
							$internal_nip      = $cek_master_pegawai->nip;
							// $internal_jabatan  = $cek_master_pegawai->jabatan;
							$internal_panggol  = $cek_master_pegawai->pangkat.' - '.$cek_master_pegawai->golongan;
							$internal_instansi = $cek_master_pegawai->satker;
						}
						else
						{
							$internal_nama     = null;
							$internal_nip      = 0;
							// $internal_jabatan  = '-';
							$internal_panggol  = '-';
							$internal_instansi = '-';
						}

						if ($internal_jabatan[$i] == '') { $internal_jabatan[$i] = '-';}

						$data_auditor_internal = array(
							"internal_id"        => $internal_id,
							"auditor_id"         => $auditor_id[$i],
							"posisi_id"          => $posisi_id[$i],
							"kategori"           => "INTERNAL",
							"start_date"         => $start_date,
							"end_date"           => $end_date,
							"eksternal_nama"     => $internal_nama,
							"eksternal_nip"      => $internal_nip,
							"eksternal_jabatan"  => $internal_jabatan[$i],
							"eksternal_panggol"  => $internal_panggol,
							"eksternal_instansi" => $internal_instansi,
							'jenis_angkutan'     => $internal_jenis_angkutan[$i],
							"created_by"         => $this->auth->user_id(),
							"created_username"   => $this->auth->user_name(),
							"created_on"         => date('Y-m-d H:i:s', time()),
						);
						if ($internal_sppd_anggaran[$i] != '') { $data_auditor_internal['sppd_anggaran'] = $internal_sppd_anggaran[$i]; }

						if ($lokasi_tujuan)
						{
							$data_auditor_internal['internal_lokasi_id'] = $lokasi_tujuan->id;
						}
						else
						{
							$data_auditor_internal['internal_lokasi_id'] = 0;
						}

						$hasil = $this->audit_internal_auditor_model->insert($data_auditor_internal);
						if ($hasil)
						{
							$this->save_pelaksanaan_tanggal($internal_id, $hasil, $start_date, $end_date);
						}
					}
				}
			}

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_auditor");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("kategori", "EKSTERNAL");
			$this->db->where("deleted", 0);
			$cek_auditor_eksternal = $this->db->get()->row();
			if ($cek_auditor_eksternal)
			{
				$deleted['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$this->db->where("kategori", "EKSTERNAL");
				$hapus_auditor_eksternal = $this->db->update("z_audit_internal_auditor", $deleted);
				if ($hapus_auditor_eksternal)
				{
					if ($jumlah_auditor_eksternal > 0)
					{
						for ($a=0; $a < $jumlah_auditor_eksternal; $a++)
						{
							$data_auditor_eksternal = array(
								"internal_id"        => $internal_id,
								"posisi_id"          => $eksternal_posisi_id[$a],
								"eksternal_nama"	 => trim($eksternal_nama[$a]),
								"eksternal_nip"	 	 => $eksternal_nip[$a],
								"kategori" 			 => "EKSTERNAL",
								"start_date"   	     => $start_date,
								"end_date"           => $end_date,
								"eksternal_jabatan"  => $eksternal_jabatan[$a],
								"eksternal_panggol"  => $eksternal_panggol[$a],
								"eksternal_instansi" => $eksternal_instansi[$a],
								"jenis_angkutan"     => $eksternal_jenis_angkutan[$a],
							);
							if ($eksternal_sppd_anggaran[$a] != '') { $data_auditor_eksternal['sppd_anggaran'] = $eksternal_sppd_anggaran[$a]; }

							if ($id_auditor_eksternal[$a] != '')
							{
								$data_auditor_eksternal['modified_by']       = $this->auth->user_id();
								$data_auditor_eksternal['modified_username'] = $this->auth->user_name();
								$data_auditor_eksternal['modified_on']       = date('Y-m-d H:i:s', time());
								$data_auditor_eksternal['deleted'] = 0;
								$this->db->where("id", $id_auditor_eksternal[$a]);
								$hasil = $this->db->update("z_audit_internal_auditor", $data_auditor_eksternal);

								$this->db->select("*", false);
								$this->db->from("z_spj_pelaksana");
								$this->db->where("internal_id", $internal_id);
								$this->db->where("internal_auditor_id", $id_auditor_eksternal[$a]);
								$cek_spj = $this->db->get()->row();
								if ($cek_spj)
								{
									$data_spj_pelaksana = array(
										"nip"              => $eksternal_nip[$a],
										"nama"             => trim($eksternal_nama[$a]),
										"pangkat_golongan" => $eksternal_panggol[$a],
										"jabatan"          => $eksternal_jabatan[$a],
										"instansi"         => $eksternal_instansi[$a],
									);

									$this->db->where("id", $cek_spj->id);
									$this->db->update("z_spj_pelaksana", $data_spj_pelaksana);
								}

								$this->save_peserta_luar(trim($eksternal_nama[$a]), $eksternal_nip[$a], $eksternal_jabatan[$a], $eksternal_panggol[$a], $eksternal_instansi[$a]);
							}
							else
							{
								if ($lokasi_tujuan)
								{
									$data_auditor_eksternal['internal_lokasi_id'] = $lokasi_tujuan->id;
								}
								else
								{
									$data_auditor_eksternal['internal_lokasi_id'] = 0;
								}

								$data_auditor_eksternal['created_by']       = $this->auth->user_id();
								$data_auditor_eksternal['created_username'] = $this->auth->user_name();
								$data_auditor_eksternal['created_on']       = date('Y-m-d H:i:s', time());
								$hasil = $this->audit_internal_auditor_model->insert($data_auditor_eksternal);
								if ($hasil)
								{
									$this->save_pelaksanaan_tanggal($internal_id, $hasil, $start_date, $end_date);
									$this->save_peserta_luar(trim($eksternal_nama[$a]), $eksternal_nip[$a], $eksternal_jabatan[$a], $eksternal_panggol[$a], $eksternal_instansi[$a]);
								}
							}
						}
					}
				}
			}
			else
			{
				if ($jumlah_auditor_eksternal > 0)
				{
					for ($a=0; $a < $jumlah_auditor_eksternal; $a++)
					{
						$data_auditor_eksternal = array(
							"internal_id"        => $internal_id,
							"posisi_id"          => $eksternal_posisi_id[$a],
							"eksternal_nama"	 => trim($eksternal_nama[$a]),
							"eksternal_nip"	 	 => $eksternal_nip[$a],
							"kategori" 			 => "EKSTERNAL",
							"start_date"   	     => $start_date,
							"end_date"           => $end_date,
							"eksternal_jabatan"  => $eksternal_jabatan[$a],
							"eksternal_panggol"  => $eksternal_panggol[$a],
							"eksternal_instansi" => $eksternal_instansi[$a],
							"jenis_angkutan"     => $eksternal_jenis_angkutan[$a],
							"created_by"         => $this->auth->user_id(),
							"created_username"   => $this->auth->user_name(),
							"created_on"         => date('Y-m-d H:i:s', time()),
						);
						if ($eksternal_sppd_anggaran[$a] != '') { $data_auditor_eksternal['sppd_anggaran'] = $eksternal_sppd_anggaran[$a]; }

						if ($lokasi_tujuan)
						{
							$data_auditor_eksternal['internal_lokasi_id'] = $lokasi_tujuan->id;
						}
						else
						{
							$data_auditor_eksternal['internal_lokasi_id'] = 0;
						}

						$hasil = $this->audit_internal_auditor_model->insert($data_auditor_eksternal);
						if ($hasil)
						{
							$this->save_pelaksanaan_tanggal($internal_id, $hasil, $start_date, $end_date);
							$this->save_peserta_luar(trim($eksternal_nama[$a]), $eksternal_nip[$a], $eksternal_jabatan[$a], $eksternal_panggol[$a], $eksternal_instansi[$a]);
						}
					}
				}
			}

			// Insert Log
			Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Manage Peserta'), base64_encode('Manage peserta penugasan telah disimpan'), base64_encode(null));

			if ($json == 'true') {
				$result['internal_id'] = $internal_id;
				$result['status']      = 'success';
				$result['msg']         = 'Peserta Berhasil Disimpan';
				die(json_encode($result));
			} else {
				return $internal_id;
			}
		}
		else
		{
			if ($json == 'true') {
				$result['internal_id'] = $internal_id;
				$result['status']      = 'error';
				$result['msg']         = 'Peserta Gagal Disimpan';
				die(json_encode($result));
			} else {
				return false;
			}
		}
	}

	public function save_pelaksanaan_step2_tes()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id              = $this->input->post('internal_id');
		$start_date               = $this->input->post('start_date');
		$end_date                 = $this->input->post('end_date');

		$id_auditor_internal      = $this->input->post('id_auditor_internal');
		$auditor_id               = $this->input->post('auditor_id');
		$internal_lokasi_id       = $this->input->post('internal_lokasi_id');
		$posisi_id                = $this->input->post('posisi_id');
		$internal_jenis_angkutan  = $this->input->post('internal_jenis_angkutan');
		$internal_sppd_anggaran   = $this->input->post('internal_sppd_anggaran');
		// $internal_sort_order      = $this->input->post('internal_sort_order');

		$id_auditor_eksternal     = $this->input->post('id_auditor_eksternal');
		$eksternal_nama           = $this->input->post('eksternal_nama');
		$eksternal_nip            = $this->input->post('eksternal_nip');
		$eksternal_jabatan        = $this->input->post('eksternal_jabatan');
		$eksternal_panggol        = $this->input->post('eksternal_panggol');
		$eksternal_instansi       = $this->input->post('eksternal_instansi');
		$eksternal_lokasi_id      = $this->input->post('eksternal_lokasi_id');
		$eksternal_posisi_id      = $this->input->post('eksternal_posisi_id');
		$eksternal_jenis_angkutan = $this->input->post('eksternal_jenis_angkutan');
		$eksternal_sppd_anggaran  = $this->input->post('eksternal_sppd_anggaran');
		// $eksternal_sort_order     = $this->input->post('eksternal_sort_order');

		$jumlah_auditor_internal  = COUNT($auditor_id);
		$jumlah_auditor_eksternal = COUNT($eksternal_nama);

		if ($jumlah_auditor_internal > 0 || $jumlah_auditor_eksternal > 0)
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_auditor");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("kategori", "INTERNAL");
			$this->db->where("deleted", 0);
			$cek_auditor_internal = $this->db->get()->row();
			if ($cek_auditor_internal)
			{
				$deleted['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$this->db->where("kategori", "INTERNAL");
				$hapus_auditor_internal = $this->db->update("z_audit_internal_auditor", $deleted);
				if ($hapus_auditor_internal)
				{
					if ($jumlah_auditor_internal > 0)
					{
						for ($i=0; $i < $jumlah_auditor_internal; $i++)
						{
							$this->db->select("a.*, b.nama as satker", false);
							$this->db->from("z_manajemen_auditor a");
							$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
							$this->db->where("a.id", $auditor_id[$i]);
							$cek_master_pegawai = $this->db->get()->row();
							if ($cek_master_pegawai)
							{
								$internal_nama     = $cek_master_pegawai->nama;
								$internal_nip      = $cek_master_pegawai->nip;
								$internal_jabatan  = $cek_master_pegawai->jabatan;
								$internal_panggol  = $cek_master_pegawai->pangkat.' - '.$cek_master_pegawai->golongan;
								$internal_instansi = $cek_master_pegawai->satker;
							}
							else
							{
								$internal_nama     = null;
								$internal_nip      = 0;
								$internal_jabatan  = '-';
								$internal_panggol  = '-';
								$internal_instansi = '-';
							}

							if ($internal_lokasi_id[$i] == '')
							{
								$lokasi_id = 0;
							}
							else
							{
								$lokasi_id = $internal_lokasi_id[$i];
							}

							$data_auditor_internal = array(
								"internal_id"        => $internal_id,
								"auditor_id"         => $auditor_id[$i],
								"internal_lokasi_id" => $lokasi_id,
								"posisi_id"          => $posisi_id[$i],
								"kategori"           => "INTERNAL",
								"start_date"         => $start_date,
								"end_date"           => $end_date,
								"eksternal_nama"     => $internal_nama,
								"eksternal_nip"      => $internal_nip,
								"eksternal_jabatan"  => $internal_jabatan,
								"eksternal_panggol"  => $internal_panggol,
								"eksternal_instansi" => $internal_instansi,
								'jenis_angkutan'     => $internal_jenis_angkutan[$i],
								"sppd_anggaran"      => $internal_sppd_anggaran[$i],
								// "sort_order"         => $internal_sort_order[$i],
							);

							if ($id_auditor_internal[$i] != '')
							{
								$data_auditor_internal['modified_by']       = $this->auth->user_id();
								$data_auditor_internal['modified_username'] = $this->auth->user_name();
								$data_auditor_internal['modified_on']       = date('Y-m-d H:i:s', time());
								$data_auditor_internal['deleted'] = 0;
								$this->db->where("id", $id_auditor_internal[$i]);
								$hasil = $this->db->update("z_audit_internal_auditor", $data_auditor_internal);

								$this->db->select("*", false);
								$this->db->from("z_spj_pelaksana");
								$this->db->where("internal_id", $internal_id);
								$this->db->where("internal_auditor_id", $id_auditor_internal[$i]);
								$cek_spj = $this->db->get()->row();
								if ($cek_spj)
								{
									$data_spj_pelaksana = array(
										"nip"              => $internal_nip,
										"nama"             => $internal_nama,
										"pangkat_golongan" => $internal_panggol,
										"jabatan"          => $internal_jabatan,
										"instansi"         => 'Inspektorat Jenderal Kem. Transmigrasi',
									);

									$this->db->where("id", $cek_spj->id);
									$this->db->update("z_spj_pelaksana", $data_spj_pelaksana);
								}
							}
							else
							{
								$data_auditor_internal['created_by']       = $this->auth->user_id();
								$data_auditor_internal['created_username'] = $this->auth->user_name();
								$data_auditor_internal['created_on']       = date('Y-m-d H:i:s', time());
								$hasil = $this->audit_internal_auditor_model->insert($data_auditor_internal);
								if ($hasil)
								{
									$this->save_pelaksanaan_tanggal($internal_id, $hasil, $start_date, $end_date);
								}
							}
						}
					}
				}
			}
			else
			{
				if ($jumlah_auditor_internal > 0)
				{
					for ($i=0; $i < $jumlah_auditor_internal; $i++)
					{
						$this->db->select("a.*, b.nama as satker", false);
						$this->db->from("z_manajemen_auditor a");
						$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
						$this->db->where("a.id", $auditor_id[$i]);
						$cek_master_pegawai = $this->db->get()->row();
						if ($cek_master_pegawai)
						{
							$internal_nama     = $cek_master_pegawai->nama;
							$internal_nip      = $cek_master_pegawai->nip;
							$internal_jabatan  = $cek_master_pegawai->jabatan;
							$internal_panggol  = $cek_master_pegawai->pangkat.' - '.$cek_master_pegawai->golongan;
							$internal_instansi = $cek_master_pegawai->satker;
						}
						else
						{
							$internal_nama     = null;
							$internal_nip      = 0;
							$internal_jabatan  = '-';
							$internal_panggol  = '-';
							$internal_instansi = '-';
						}

						if ($internal_lokasi_id[$i] == '')
						{
							$lokasi_id = 0;
						}
						else
						{
							$lokasi_id = $internal_lokasi_id[$i];
						}

						$data_auditor_internal = array(
							"internal_id"        => $internal_id,
							"auditor_id"         => $auditor_id[$i],
							"internal_lokasi_id" => $lokasi_id,
							"posisi_id"          => $posisi_id[$i],
							"kategori"           => "INTERNAL",
							"start_date"         => $start_date,
							"end_date"           => $end_date,
							"eksternal_nama"     => $internal_nama,
							"eksternal_nip"      => $internal_nip,
							"eksternal_jabatan"  => $internal_jabatan,
							"eksternal_panggol"  => $internal_panggol,
							"eksternal_instansi" => $internal_instansi,
							'jenis_angkutan'     => $internal_jenis_angkutan[$i],
							"sppd_anggaran"      => $internal_sppd_anggaran[$i],
							// "sort_order"         => $internal_sort_order[$i],
							"created_by"         => $this->auth->user_id(),
							"created_username"   => $this->auth->user_name(),
							"created_on"         => date('Y-m-d H:i:s', time()),
						);
						$hasil = $this->audit_internal_auditor_model->insert($data_auditor_internal);
						if ($hasil)
						{
							$this->save_pelaksanaan_tanggal($internal_id, $hasil, $start_date, $end_date);
						}
					}
				}
			}

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_auditor");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("kategori", "EKSTERNAL");
			$this->db->where("deleted", 0);
			$cek_auditor_eksternal = $this->db->get()->row();
			if ($cek_auditor_eksternal)
			{
				$deleted['deleted'] = 1;
				$this->db->where("internal_id", $internal_id);
				$this->db->where("kategori", "EKSTERNAL");
				$hapus_auditor_eksternal = $this->db->update("z_audit_internal_auditor", $deleted);
				if ($hapus_auditor_eksternal)
				{
					if ($jumlah_auditor_eksternal > 0)
					{
						for ($a=0; $a < $jumlah_auditor_eksternal; $a++)
						{
							if ($eksternal_lokasi_id[$a] == '')
							{
								$lokasi_id = 0;
							}
							else
							{
								$lokasi_id = $eksternal_lokasi_id[$a];
							}

							$data_auditor_eksternal = array(
								"internal_id"        => $internal_id,
								"internal_lokasi_id" => $lokasi_id,
								"posisi_id"          => $eksternal_posisi_id[$a],
								"eksternal_nama"	 => $eksternal_nama[$a],
								"eksternal_nip"	 	 => $eksternal_nip[$a],
								"kategori" 			 => "EKSTERNAL",
								"start_date"   	     => $start_date,
								"end_date"           => $end_date,
								"eksternal_jabatan"  => $eksternal_jabatan[$a],
								"eksternal_panggol"  => $eksternal_panggol[$a],
								"eksternal_instansi" => $eksternal_instansi[$a],
								"jenis_angkutan"     => $eksternal_jenis_angkutan[$a],
								"sppd_anggaran"      => $eksternal_sppd_anggaran[$a],
								// "sort_order"         => $eksternal_sort_order[$a],
							);

							if ($id_auditor_eksternal[$a] != '')
							{
								$data_auditor_eksternal['modified_by']       = $this->auth->user_id();
								$data_auditor_eksternal['modified_username'] = $this->auth->user_name();
								$data_auditor_eksternal['modified_on']       = date('Y-m-d H:i:s', time());
								$data_auditor_eksternal['deleted'] = 0;
								$this->db->where("id", $id_auditor_eksternal[$a]);
								$hasil = $this->db->update("z_audit_internal_auditor", $data_auditor_eksternal);

								$this->db->select("*", false);
								$this->db->from("z_spj_pelaksana");
								$this->db->where("internal_id", $internal_id);
								$this->db->where("internal_auditor_id", $id_auditor_eksternal[$a]);
								$cek_spj = $this->db->get()->row();
								if ($cek_spj)
								{
									$data_spj_pelaksana = array(
										"nip"              => $eksternal_nip[$a],
										"nama"             => $eksternal_nama[$a],
										"pangkat_golongan" => $eksternal_panggol[$a],
										"jabatan"          => $eksternal_jabatan[$a],
										"instansi"         => $eksternal_instansi[$a],
									);

									$this->db->where("id", $cek_spj->id);
									$this->db->update("z_spj_pelaksana", $data_spj_pelaksana);
								}
							}
							else
							{
								$data_auditor_eksternal['created_by']       = $this->auth->user_id();
								$data_auditor_eksternal['created_username'] = $this->auth->user_name();
								$data_auditor_eksternal['created_on']       = date('Y-m-d H:i:s', time());
								$hasil = $this->audit_internal_auditor_model->insert($data_auditor_eksternal);
								if ($hasil)
								{
									$this->save_pelaksanaan_tanggal($internal_id, $hasil, $start_date, $end_date);
								}
							}
						}
					}
				}
			}
			else
			{
				if ($jumlah_auditor_eksternal > 0)
				{
					for ($a=0; $a < $jumlah_auditor_eksternal; $a++)
					{
						if ($eksternal_lokasi_id[$a] == '')
						{
							$lokasi_id = 0;
						}
						else
						{
							$lokasi_id = $eksternal_lokasi_id[$a];
						}

						$data_auditor_eksternal = array(
							"internal_id"        => $internal_id,
							"internal_lokasi_id" => $lokasi_id,
							"posisi_id"          => $eksternal_posisi_id[$a],
							"eksternal_nama"	 => $eksternal_nama[$a],
							"eksternal_nip"	 	 => $eksternal_nip[$a],
							"kategori" 			 => "EKSTERNAL",
							"start_date"   	     => $start_date,
							"end_date"           => $end_date,
							"eksternal_jabatan"  => $eksternal_jabatan[$a],
							"eksternal_instansi" => $eksternal_instansi[$a],
							"jenis_angkutan"     => $eksternal_jenis_angkutan[$a],
							"sppd_anggaran"      => $eksternal_sppd_anggaran[$a],
							// "sort_order"         => $eksternal_sort_order[$a],
							"created_by"         => $this->auth->user_id(),
							"created_username"   => $this->auth->user_name(),
							"created_on"         => date('Y-m-d H:i:s', time()),
						);
						$hasil = $this->audit_internal_auditor_model->insert($data_auditor_eksternal);
						if ($hasil)
						{
							$this->save_pelaksanaan_tanggal($internal_id, $hasil, $start_date, $end_date);
						}
					}
				}
			}
			return $internal_id;
		}
		else
		{
			return false;
		}
	}

	public function save_pelaksanaan_step3()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$json 			   = $this->input->post('json');
		$internal_id       = $this->input->post('internal_id');
		$start_date        = $this->input->post('start_date');
		$end_date          = $this->input->post('end_date');
		$sort_order        = $this->input->post('sort_order');

		$id                = $this->input->post('id');
		$tanggal_penugasan = $this->input->post('tanggal_penugasan');
		$asal_kabkota_id   = $this->input->post('asal_kabkota_id');
		$tujuan_kabkota_id = $this->input->post('tujuan_kabkota_id');

		$jumlah_auditor    = COUNT($id);
		if ($jumlah_auditor > 0)
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_auditor");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("deleted", 0);
			$cek_auditor = $this->db->get()->row();
			if ($cek_auditor)
			{
				$deleted['deleted'] = 1;

				for ($i=0; $i < $jumlah_auditor; $i++)
				{
					$this->db->select("*", false);
					$this->db->from("z_audit_internal_auditor");
					$this->db->where("id", $id[$i]);
					$this->db->where("deleted", 0);
					$cek_auditor2 = $this->db->get()->row();
					if ($cek_auditor2)
					{
						$data = array(
							'asal_kabkota_id'    => $asal_kabkota_id[$i],
							'internal_lokasi_id' => $tujuan_kabkota_id[$i],
							'sort_order'         => $sort_order[$i],
						);
						$this->db->where("id", $cek_auditor2->id);
						$this->db->update("z_audit_internal_auditor", $data);
					}

					$this->db->select("*", false);
					$this->db->from("z_audit_internal_auditor_detail");
					$this->db->where("internal_id", $internal_id);
					$this->db->where("internal_auditor_id", $id[$i]);
					$this->db->where("deleted", 0);
					$cek_auditor_detail = $this->db->get()->row();
					if ($cek_auditor_detail)
					{
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_auditor_id", $id[$i]);
						$hapus_auditor_detail = $this->db->update("z_audit_internal_auditor_detail", $deleted);
						if ($hapus_auditor_detail)
						{
							$tanggal        = explode(',', $tanggal_penugasan[$i]);
							$tanggal_jumlah = COUNT($tanggal);
							if ($tanggal_penugasan[$i] != '' AND $tanggal_jumlah > 0)
							{
								for ($x=0; $x < $tanggal_jumlah; $x++)
								{
									$this->db->select("*", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_id", $internal_id);
									$this->db->where("internal_auditor_id", $id[$i]);
									$this->db->where("tanggal", $tanggal[$x]);
									$this->db->where("deleted", 1);
									$cek_tanggal = $this->db->get()->row();
									if ($cek_tanggal)
									{
										$data_auditor_detail['modified_by']       = $this->auth->user_id();
										$data_auditor_detail['modified_username'] = $this->auth->user_name();
										$data_auditor_detail['modified_on']       = date('Y-m-d H:i:s', time());
										$data_auditor_detail['deleted'] = 0;
										$this->db->where("id", $cek_tanggal->id);
										$this->db->update("z_audit_internal_auditor_detail", $data_auditor_detail);
									}
									else
									{
										$data_auditor_detail = array(
											"internal_id"         => $internal_id,
											"internal_auditor_id" => $id[$i],
											"tanggal"             => $tanggal[$x],
											"created_by"          => $this->auth->user_id(),
											"created_username"    => $this->auth->user_name(),
											"created_on"          => date('Y-m-d H:i:s', time()),
										);
										$this->audit_internal_auditor_detail_model->insert($data_auditor_detail);
									}
								}
							}
						}
					}
					else
					{
						$tanggal        = explode(',', $tanggal_penugasan[$i]);
						$tanggal_jumlah = COUNT($tanggal);
						if ($tanggal_penugasan[$i] != '' AND $tanggal_jumlah > 0)
						{
							for ($x=0; $x < $tanggal_jumlah; $x++)
							{
								$this->db->select("*", false);
								$this->db->from("z_audit_internal_auditor_detail");
								$this->db->where("internal_id", $internal_id);
								$this->db->where("internal_auditor_id", $id[$i]);
								$this->db->where("tanggal", $tanggal[$x]);
								$this->db->where("deleted", 1);
								$cek_tanggal = $this->db->get()->row();
								if ($cek_tanggal)
								{
									$data_auditor_detail['modified_by']       = $this->auth->user_id();
									$data_auditor_detail['modified_username'] = $this->auth->user_name();
									$data_auditor_detail['modified_on']       = date('Y-m-d H:i:s', time());
									$data_auditor_detail['deleted'] = 0;
									$this->db->where("id", $cek_tanggal->id);
									$this->db->update("z_audit_internal_auditor_detail", $data_auditor_detail);
								}
								else
								{
									$data_auditor_detail = array(
										"internal_id"         => $internal_id,
										"internal_auditor_id" => $id[$i],
										"tanggal"             => $tanggal[$x],
										"created_by"          => $this->auth->user_id(),
										"created_username"    => $this->auth->user_name(),
										"created_on"          => date('Y-m-d H:i:s', time()),
									);
									$this->audit_internal_auditor_detail_model->insert($data_auditor_detail);
								}
							}
						}
					}
				}

				// Insert Log
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Mapping Peserta'), base64_encode('Mapping peserta penugasan telah disimpan'), base64_encode(null));

				if ($json == 'true') {
					$result['internal_id'] = $internal_id;
					$result['status']      = 'success';
					$result['msg']         = 'Mapping Peserta Berhasil Disimpan';
					die(json_encode($result));
				} else {
					return $internal_id;
				}
			}
			else
			{
				if ($json == 'true') {
					$result['internal_id'] = $internal_id;
					$result['status']      = 'error';
					$result['msg']         = 'Mapping Peserta Gagal Disimpan';
					die(json_encode($result));
				} else {
					return false;
				}
			}
		}
		else
		{
			if ($json == 'true') {
				$result['internal_id'] = $internal_id;
				$result['status']      = 'error';
				$result['msg']         = 'Mapping Peserta Gagal Disimpan';
				die(json_encode($result));
			} else {
				return false;
			}
		}
	}

	public function save_pelaksanaan_mapping_anggaran()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$id            = $this->input->post('id');
		$json          = $this->input->post('json');
		$internal_id   = $this->input->post('internal_id');
		$sppd_anggaran = $this->input->post('sppd_anggaran');

		$jumlah_auditor    = COUNT($id);
		if ($jumlah_auditor > 0)
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal_auditor");
			$this->db->where("internal_id", $internal_id);
			$this->db->where("deleted", 0);
			$cek_auditor = $this->db->get()->row();
			if ($cek_auditor)
			{
				for ($i=0; $i < $jumlah_auditor; $i++)
				{
					$this->db->select("*", false);
					$this->db->from("z_audit_internal_auditor");
					$this->db->where("id", $id[$i]);
					$this->db->where("deleted", 0);
					$cek_auditor = $this->db->get()->row();
					if ($cek_auditor)
					{
						$data = array(
							'sppd_anggaran' => $sppd_anggaran[$i],
						);
						$this->db->where("id", $cek_auditor->id);
						$this->db->update("z_audit_internal_auditor", $data);
					}
				}

				// Insert Log
				Modules::run('notification/notification/save_komentar_pelaksanaan_pengawasan', base64_encode($internal_id), base64_encode('NORMAL'), base64_encode('SURAT TUGAS PENGAWASAN'), base64_encode('KOMENTAR'), base64_encode('REDIRECT'), base64_encode(0), base64_encode('Mapping Anggaran Peserta'), base64_encode('Mapping anggaran peserta penugasan telah disimpan'), base64_encode(null));

				if ($json == 'true') {
					$result['internal_id'] = $internal_id;
					$result['status']      = 'success';
					$result['msg']         = 'Mapping Anggaran Peserta Berhasil Disimpan';
					die(json_encode($result));
				} else {
					return $internal_id;
				}
			}
			else
			{
				if ($json == 'true') {
					$result['internal_id'] = $internal_id;
					$result['status']      = 'error';
					$result['msg']         = 'Mapping Anggaran Peserta Gagal Disimpan';
					die(json_encode($result));
				} else {
					return false;
				}
			}
		}
		else
		{
			if ($json == 'true') {
				$result['internal_id'] = $internal_id;
				$result['status']      = 'error';
				$result['msg']         = 'Mapping Anggaran Peserta Gagal Disimpan';
				die(json_encode($result));
			} else {
				return false;
			}
		}
	}

	public function save_pelaksanaan_tanggal($internal_id, $internal_auditor_id, $start_date, $end_date)
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$format   = 'Y-m-d';
		$interval = new DateInterval('P1D');
		$realEnd  = new DateTime($end_date);
		$realEnd->add($interval);
		$period   = new DatePeriod(new DateTime($start_date), $interval, $realEnd);
		foreach($period as $date) {
			$tanggal = $date->format($format);
			$data_auditor_detail = array(
				"internal_id"         => $internal_id,
				"internal_auditor_id" => $internal_auditor_id,
				"tanggal"             => $tanggal,
				"created_by"          => $this->auth->user_id(),
				"created_username"    => $this->auth->user_name(),
				"created_on"          => date('Y-m-d H:i:s', time()),
			);
			$this->audit_internal_auditor_detail_model->insert($data_auditor_detail);
		}

		return true;
	}

	public function save_peserta_luar($nama, $nip, $jabatan, $pangkat_golongan, $instansi)
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor_eksternal");
		$this->db->where("nama", $nama);
		$this->db->where("deleted", 0);
		$cek = $this->db->get()->row();
		$data = array(
			"nama"	  		   => $nama,
			"nip"	  		   => $nip,
			"jabatan" 		   => $jabatan,
			"pangkat_golongan" => $pangkat_golongan,
			"instansi" 		   => $instansi,
		);

		if ($cek) {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $cek->id);
			$this->db->update("z_manajemen_auditor_eksternal", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$this->manajemen_auditor_eksternal_model->insert($data);
		}
		return true;
	}

	public function cek_perencanaan_program_pengawasan($internal_plan_id, $internal_id)
	{
		if ($internal_plan_id != '')
		{
			$this->db->select("*", false);
			$this->db->from("z_audit_internal");
			$this->db->where("deleted", 0);
			$this->db->where("id", $internal_id);
			$cek = $this->db->get()->row();
			if ($cek)
			{
				if ($cek->internal_plan_id != $internal_plan_id)
				{
					if ($internal_plan_id == '0')
					{
						$this->unmapping_program_pengawasan($internal_id);
					}
					else
					{
						$this->unmapping_program_pengawasan($internal_id);
						$this->mapping_program_pengawasan($internal_id, $internal_plan_id);
					}
				}
			}
		}
		return true;
	}

	public function mapping_program_pengawasan($internal_id, $internal_plan_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_plan");
		$this->db->where("deleted", 0);
		$this->db->where("revisi", 0);
		$this->db->where("status !=", 3);
		$this->db->where("id", $internal_plan_id);
		$cek_plan = $this->db->get()->row();
		if ($cek_plan)
		{
			$data_plan = array(
				"realisasi"	  => 1,
			);
			$data_plan['modified_by']       = $this->auth->user_id();
			$data_plan['modified_username'] = $this->auth->user_name();
			$data_plan['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $internal_plan_id);
			$hasil = $this->db->update("z_audit_internal_plan", $data_plan);
			if ($hasil)
			{
				$data_realisasi = array(
					"non"	  		   => 0,
					"internal_plan_id" => $internal_plan_id,
					"kode"	  		   => $cek_plan->kode,
					"kategori"	       => $cek_plan->kategori,
				);
				$data_realisasi['modified_by']       = $this->auth->user_id();
				$data_realisasi['modified_username'] = $this->auth->user_name();
				$data_realisasi['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $internal_id);
				$this->db->update("z_audit_internal", $data_realisasi);

				return true;
			}
			else
			{
				return false;
			}
		}
		else
		{
			return false;
		}
	}

	public function unmapping_program_pengawasan($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_id);
		$cek = $this->db->get()->row();
		if ($cek)
		{
			if ($cek->pelaksana_id == 1)
			{
				$kategori_usulan = 'PKPP';
			}
			else
			{
				$kategori_usulan = 'PKPT';
			}
			$pengkodean        = 'N'.$kategori_usulan;
			$nopengawasan      = $this->audit_internal_model->ambilnomor($pengkodean);
			$no_pengawasan     = $nopengawasan;
			$update_pengawasan = $no_pengawasan + 1;
			$kode_pengawasan   = $pengkodean.'-'.$no_pengawasan;
			$this->audit_internal_model->updatenomor($pengkodean, $update_pengawasan);

			$data = array(
				"internal_plan_id" => 0,
				"non" 			   => 1,
				"kode"	  		   => $kode_pengawasan,
				"kategori"	       => 'NON '.$kategori_usulan,
			);
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $cek->id);
			$hasil = $this->db->update("z_audit_internal", $data);
			if ($hasil)
			{
				$this->db->select("*", false);
				$this->db->from("z_audit_internal");
				$this->db->where("deleted", 0);
				$this->db->where("kode", $cek->kode);
				$cek_plan = $this->db->get()->row();
				if (!$cek_plan)
				{
					$data_plan = array(
						"realisasi"	=> 0,
					);
					$data_plan['modified_by']       = $this->auth->user_id();
					$data_plan['modified_username'] = $this->auth->user_name();
					$data_plan['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $cek->internal_plan_id);
					$this->db->update("z_audit_internal_plan", $data_plan);
				}
				return true;
			}
			else
			{
				return false;
			}
		}
		else
		{
			return false;
		}
	}

	public function mapping_tanggal_pelaksana()
	{
		$start_date = '2021-11-01';
		$end_date   = '2021-11-30';
		$this->db->select("a.internal_id, b.start_date as tanggal_awal, b.end_date as tanggal_akhir", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
		$this->db->where("DATE(b.start_date) BETWEEN '$start_date' AND '$end_date'");
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.internal_id");
		$this->db->group_by("a.id");
		$tugas = $this->db->get()->result_array();
		if ($tugas)
		{
			for ($i=0; $i < COUNT($tugas); $i++)
			{
				$hasil = $this->ubah_tanggal_pelaksana($tugas[$i]['internal_id'], $tugas[$i]['tanggal_awal'], $tugas[$i]['tanggal_akhir']);
			}
		}
		die(var_dump($hasil));
	}

	public function ubah_tanggal_pelaksana($internal_id, $start_date, $end_date)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$pelaksana = $this->db->get()->result_array();
		if ($pelaksana)
		{
			$deleted['deleted'] = 1;
			$interval = new DateInterval('P1D');
			$realEnd  = new DateTime($end_date);
			$realEnd->add($interval);
			$period   = new DatePeriod(new DateTime($start_date), $interval, $realEnd);
			for ($i=0; $i < COUNT($pelaksana); $i++)
			{
				$this->db->select("*", false);
				$this->db->from("z_audit_internal_auditor_detail");
				$this->db->where("internal_id", $internal_id);
				$this->db->where("internal_auditor_id", $pelaksana[$i]['id']);
				$this->db->where("deleted", 0);
				$cek_pelaksana_detail = $this->db->get()->row();
				if ($cek_pelaksana_detail)
				{
					$this->db->where("internal_id", $internal_id);
					$this->db->where("internal_auditor_id", $pelaksana[$i]['id']);
					$hapus_pelaksana_detail = $this->db->update("z_audit_internal_auditor_detail", $deleted);
					if ($hapus_pelaksana_detail)
					{
						foreach($period as $date)
						{
							$this->db->select("*", false);
							$this->db->from("z_audit_internal_auditor_detail");
							$this->db->where("internal_id", $internal_id);
							$this->db->where("internal_auditor_id", $pelaksana[$i]['id']);
							$this->db->where("tanggal", $date->format('Y-m-d'));
							$this->db->where("deleted", 1);
							$cek_tanggal = $this->db->get()->row();
							if ($cek_tanggal)
							{
								$data_pelaksana_detail['modified_by']       = $this->auth->user_id();
								$data_pelaksana_detail['modified_username'] = $this->auth->user_name();
								$data_pelaksana_detail['modified_on']       = date('Y-m-d H:i:s', time());
								$data_pelaksana_detail['deleted'] = 0;
								$this->db->where("id", $cek_tanggal->id);
								$this->db->update("z_audit_internal_auditor_detail", $data_pelaksana_detail);
							}
							else
							{
								$data_pelaksana_detail2 = array(
									"internal_id"         => $internal_id,
									"internal_auditor_id" => $pelaksana[$i]['id'],
									"tanggal"             => $date->format('Y-m-d'),
									"created_by"          => $this->auth->user_id(),
									"created_username"    => $this->auth->user_name(),
									"created_on"          => date('Y-m-d H:i:s', time()),
								);
								$this->audit_internal_auditor_detail_model->insert($data_pelaksana_detail2);
							}
						}
					}
				}
				else
				{
					foreach($period as $date)
					{
						$this->db->select("*", false);
						$this->db->from("z_audit_internal_auditor_detail");
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_auditor_id", $pelaksana[$i]['id']);
						$this->db->where("tanggal", $date->format('Y-m-d'));
						$this->db->where("deleted", 1);
						$cek_tanggal = $this->db->get()->row();
						if ($cek_tanggal)
						{
							$data_pelaksana_detai3['modified_by']       = $this->auth->user_id();
							$data_pelaksana_detai3['modified_username'] = $this->auth->user_name();
							$data_pelaksana_detai3['modified_on']       = date('Y-m-d H:i:s', time());
							$data_pelaksana_detai3['deleted'] = 0;
							$this->db->where("id", $cek_tanggal->id);
							$this->db->update("z_audit_internal_auditor_detail", $data_pelaksana_detai3);
						}
						else
						{
							$data_pelaksana_detail4 = array(
								"internal_id"         => $internal_id,
								"internal_auditor_id" => $pelaksana[$i]['id'],
								"tanggal"             => $date->format('Y-m-d'),
								"created_by"          => $this->auth->user_id(),
								"created_username"    => $this->auth->user_name(),
								"created_on"          => date('Y-m-d H:i:s', time()),
							);
							$this->audit_internal_auditor_detail_model->insert($data_pelaksana_detail4);
						}
					}
				}
			}
		}

		return true;
	}

	public function download_lampiran_all()
	{
		$this->auth->restrict('Espj.Transaksi.Pengajuan');
		$internal_id         = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("kategori","DRAFT LAPORAN PENUGASAN");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$draft = $this->db->get()->result();

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("kategori","LAPORAN PENUGASAN");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$laporan = $this->db->get()->result();

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("kategori","FILE PENDUKUNG PENUGASAN");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$pendukung = $this->db->get()->result();

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_surat_tugas");
		$this->db->where("internal_id", $internal_id);
		$surat_tugas = $this->db->get()->row();

		if ($draft || $laporan || $pendukung)
		{
			$this->load->library('zip');
			if ($draft)
			{
				foreach ($draft as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/'.$row->file_pendukung;
					$this->zip->read_file($filepath, 'DRAFT LAPORAN/'.$row->file_pendukung);
				}
			}

			if ($laporan)
			{
				foreach ($laporan as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/'.$row->file_pendukung;
					$this->zip->read_file($filepath, 'LAPORAN/'.$row->file_pendukung);
				}
			}

			if ($pendukung)
			{
				foreach ($pendukung as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/'.$row->file_pendukung;
					$this->zip->read_file($filepath, 'PENDUKUNG/'.$row->file_pendukung);
				}
			}

			if ($surat_tugas->file_pendukung != '')
			{
				$filepath = FCPATH.'/uploads/lampiran/'.$surat_tugas->file_pendukung;
				$this->zip->read_file($filepath, 'SURAT TUGAS/'.$surat_tugas->file_pendukung);
			}

            // Download
			$filename = "Lampiran Penugasan - ".$surat_tugas->nomor.".zip";
			$this->zip->download($filename);
		}
		else
		{
			Template::set_message('Lampiran tidak tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pelaksanaan');
		}
	}

	public function perencanaan_info()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_plan_id = base64_decode($this->uri->segment(4));
		$this->db->select("a.*, b.nama as unit_kerja, c.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id","LEFT");
		$this->db->where("a.id", $internal_plan_id);
		$this->db->where("a.deleted", 0);
		$pk = $this->db->get()->row();
		Template::set('pk',$pk);

		Template::set('internal_plan_id', $internal_plan_id);
		Template::render();
	}

	public function perencanaan_mak()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_plan_id = base64_decode($this->uri->segment(4));
		$this->db->select("a.*, b.nama as unit_kerja, c.nama as unit_bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id","LEFT");
		$this->db->where("a.id", $internal_plan_id);
		$this->db->where("a.deleted", 0);
		$pk = $this->db->get()->row();
		if ($pk) {
			$result['status'] = 'success';
			if ($pk->kode_sub_detail_ro != '') {
				$result['mak'] = $pk->kode_kegiatan.'.'.$pk->kode_output.'.'.$pk->kode_rincian_output.'.'.$pk->kode_detail_ro.'.'.$pk->kode_sub_detail_ro;
				$result['result'] = $pk;
			} else {
				$result['mak'] = '';
				$result['result'] = $pk;
			}
		} else {
			$result['status'] = 'error';
			$result['mak']    = '';
			$result['result'] = '';
		}
		die(json_encode($result));
	}

	public function pelaksanaan_serah_terima_upload()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", "BUKTI SERAH TERIMA");
		$this->db->order_by("created_on","DESC");
		$lampiran = $this->db->get()->result();
		Template::set('lampiran', $lampiran);

		if ($this->input->post('submit'))
		{
			$id            = $this->input->post('id');
			$internal_id   = $this->input->post('internal_id');
			$tanggal       = $this->input->post('tanggal');

			$uploaddir     = './uploads/lampiran/';
			$fileStatus    = false;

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
							$data = array(
								'kode' 		  => $internal_id,
								'internal_id' => $internal_id,
								'kategori' 	  => 'BUKTI SERAH TERIMA',
							);
							$data['file_pendukung']   = $upload['file_name'];
							$data['file_ukuran']      = $size_file;
							$data['file_tipe']        = strtolower($ext_file);
							$data['created_by']       = $this->auth->user_id();
							$data['created_username'] = $this->auth->user_name();
							$data['created_on']       = $tanggal.' '.date('H:i:s', time());
							$this->audit_internal_lampiran_model->insert($data);
						}
					}
				}
			}

			if ($fileStatus) {
				Template::set_message('Bukti serah terima berhasil di upload', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/pelaksanaan');
			} else {
				Template::set_message('Bukti serah terima gagal di upload', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/pelaksanaan');
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Upload Bukti Serah Terima');
		Template::render();
	}

	public function pelaksanaan_serah_terima_hapus()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$lampiran_id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $lampiran_id);
		$cek_lampiran = $this->db->get()->row();
		if ($cek_lampiran)
		{
			$data = array(
				"deleted"		        => 1,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("id", $lampiran_id);
			$hasil = $this->db->update("z_audit_internal_lampiran", $data);
			if ($hasil) {
				$dir = './uploads/lampiran/' . $cek_lampiran->file_pendukung;
				unlink($dir);

				$result['status'] = 'success';
				$result['msg']    = 'Bukti serah terima berhasil dihapus';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Bukti serah terima gagal dihapus';
			}
		}
		else
		{
			$result['status'] = 'error';
			$result['msg']    = 'Bukti serah terima tidak tersedia';
		}

		die(json_encode($result));
	}

	public function generate_laporan_pemantauan()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$internal_id    = base64_decode($this->uri->segment(4));

		$result_laporan = $this->audit_internal_laporan_pemantauan_model->get_laporan_pemantauan($internal_id);
		$result         = $this->audit_internal_model->get_ba_pemantauan($internal_id);
		Template::set('result',$result);

		if (!$result_laporan) 
		{
			$data = array(
				'internal_id' 		=> $internal_id, 
				'users_id_ttd' 		=> $result[0]->users_id_ttd, 
				'users_jabatan_ttd' => $result[0]->users_jabatan_ttd, 
			);
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$this->audit_internal_laporan_pemantauan_model->insert($data);

			$result_laporan = $this->audit_internal_laporan_pemantauan_model->get_laporan_pemantauan($internal_id);
		}
		Template::set('toolbar_title', 'Laporan Pemantauan Nomor '.$result[0]->st_nomor);
		Template::set('result_laporan', $result_laporan);
		Template::set('internal_id', $internal_id);
		Template::render('front');
	}

	public function generate_laporan_pemantauan_signature()
	{
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
		$laporan_id = $this->input->post('laporan_id');
		$ttd_img    = $this->input->post('ttd_img');

		if ($ttd_img != '')
		{
			if ($this->auth->user_id() == null)
			{
				$ttd_by = 0;
			}
			else
			{
				$ttd_by = $this->auth->user_id();
			}

			$data = array(
				'ttd'    => 1,
				'ttd_on' => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $laporan_id);
			$hasil = $this->db->update("z_audit_internal_laporan_pemantauan", $data);

			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'Laporan pemantauan berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'Laporan pemantauan gagal di tandatangani';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'Laporan pemantauan gagal di tandatangani';
		}

		die(json_encode($result));
	}

	public function get_data_pic_survey() {
		$this->auth->restrict('Audit.Manajemen.Pelaksanaan');
        $term            = $this->input->get('term');
        $internal_id     = $this->input->get('internal_id');

        $this->db->select('*');
        $this->db->from('z_audit_internal_survey_pic');
        $this->db->where('deleted', 0);
        $this->db->like("nama", $term);
        $this->db->order_by('nama');
        $this->db->group_by('nama');
        $this->db->group_by('no_hp');
        $result = $this->db->get()->result();
        
        $return_map = [];
    
        foreach ($result as $row) {
            $label = $row->nama.' - '.$row->satuan_kerja;
            if (!isset($return_map[$label])) {
                $return_map[$label] = [
                    'label'        => $label,
                    'value'        => $row->nama,
                    'jabatan'      => $row->jabatan,
                    'satuan_kerja' => $row->satuan_kerja,
                    'no_hp' 	   => $row->no_hp,
                ];
            }
        }
    
        $return = array_values($return_map);
        die(json_encode($return));
    }

	public function getDatesFromRange($start, $end, $format = 'Y-m-d') {
		$interval = new DateInterval('P1D');
		$realEnd  = new DateTime($end);
		$realEnd->add($interval);
		$period   = new DatePeriod(new DateTime($start), $interval, $realEnd);
		foreach($period as $date) {
			$tanggal[] = $date->format($format);
		}
		$list_tanggal = implode("','",$tanggal);
		return $list_tanggal;
	}

	public function htmlToPlainText($str) {
		$str = str_replace('&nbsp;', ' ', $str);
		$str = html_entity_decode($str, ENT_QUOTES | ENT_COMPAT , 'UTF-8');
		$str = html_entity_decode($str, ENT_HTML5, 'UTF-8');
		$str = html_entity_decode($str);
		$str = htmlspecialchars_decode($str);
		$str = strip_tags($str);
		return $str;
	}

	public function tanggal_indo($tanggal, $cetak_hari = false){
		$hari = array ( 1 =>    'Senin',
			'Selasa',
			'Rabu',
			'Kamis',
			'Jumat',
			'Sabtu',
			'Minggu'
		);

		$bulan = array (1 =>   'Januari',
			'Februari',
			'Maret',
			'April',
			'Mei',
			'Juni',
			'Juli',
			'Agustus',
			'September',
			'Oktober',
			'November',
			'Desember'
		);
		$split    = explode('-', $tanggal);
		$tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];

		if ($cetak_hari) {
			$num = date('N', strtotime($tanggal));
			return $hari[$num] . ', ' . $tgl_indo;
		}
		return $tgl_indo;
	}

	public function generate_gcalendar()
    {
        $title 		 = $this->input->post('title');
        $start 		 = $this->input->post('start');
        $end   		 = $this->input->post('end');
		$location    = $this->input->post('location');

        if (!$title || !$start || !$end) {
			return $this->output->set_content_type('application/json')
				->set_output(json_encode(['success' => false]));
		}

		$start = date('Ymd\THis', strtotime($start));
		$end   = date('Ymd\THis', strtotime($end));
		$url = "https://www.google.com/calendar/render?action=TEMPLATE"
			. "&text=" . urlencode($title)
			. "&dates={$start}/{$end}"
			. "&location=" . urlencode($location); // bisa HTML <br>

		echo json_encode(['success' => true, 'url' => $url]);
    }

    public function generate_ics()
    {
        $title       = $this->input->post('title');
		$start       = $this->input->post('start');
		$end         = $this->input->post('end');
		$location    = $this->input->post('location') ?? '';

		if (!$title || !$start || !$end) {
			return $this->output->set_content_type('application/json')
				->set_output(json_encode(['success' => false, 'message' => 'Data tidak lengkap']));
		}

		// Convert waktu ke UTC dengan "Z"
		$startDT = gmdate('Ymd\THis\Z', strtotime($start));
		$endDT   = gmdate('Ymd\THis\Z', strtotime($end));

		// Fungsi escape karakter ICS
		$esc = function($text) {
			$text = str_replace('\\', '\\\\', $text);
			$text = str_replace(';', '\;', $text);
			$text = str_replace(',', '\,', $text);
			$text = str_replace(["\r\n", "\n", "\r"], '\\n', $text);
			return $text;
		};

		// Bangun isi file ICS
		$ics = "BEGIN:VCALENDAR\r\n";
		$ics .= "VERSION:2.0\r\n";
		$ics .= "PRODID:-//YourApp//EN\r\n";
		$ics .= "CALSCALE:GREGORIAN\r\n";
		$ics .= "BEGIN:VEVENT\r\n";
		$ics .= "UID:" . uniqid() . "@yourdomain.com\r\n";
		$ics .= "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\n";
		$ics .= "DTSTART:$startDT\r\n";
		$ics .= "DTEND:$endDT\r\n";
		$ics .= "SUMMARY:" . $esc($title) . "\r\n";
		$ics .= "LOCATION:" . $esc($location) . "\r\n";
		$ics .= "END:VEVENT\r\n";
		$ics .= "END:VCALENDAR\r\n";

		// Kirim sebagai JSON agar diolah oleh JS
		return $this->output->set_content_type('application/json')
			->set_output(json_encode([
				'success' => true,
				'data'    => $ics
			]));
    }

	/**
	 * Get nomor surat tugas untuk daftar hadir
	 * @return JSON
	 */
	public function get_surat_tugas_no()
	{
		$daftar_hadir_id = $this->input->post('daftar_hadir_id');
		
		if (empty($daftar_hadir_id)) {
			return $this->output->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'error',
					'msg'    => 'ID daftar hadir tidak ditemukan'
				]));
		}

		$detail = $this->daftar_hadir_model->get_daftar_hadir_detail($daftar_hadir_id);
		
		if (empty($detail)) {
			return $this->output->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'error',
					'msg'    => 'Data daftar hadir tidak ditemukan'
				]));
		}

		$internal_id = $detail->internal_id;
		
		if (empty($internal_id)) {
			return $this->output->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'error',
					'msg'    => 'Internal ID tidak ditemukan'
				]));
		}

		$surat_tugas = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($internal_id);
		
		if (empty($surat_tugas) || empty($surat_tugas->st_nomor)) {
			return $this->output->set_content_type('application/json')
				->set_output(json_encode([
					'status' => 'error',
					'msg'    => 'Surat tugas belum diterbitkan'
				]));
		}

		return $this->output->set_content_type('application/json')
			->set_output(json_encode([
				'status'         => 'success',
				'surat_tugas_no' => $surat_tugas->st_nomor
			]));
	}
}
