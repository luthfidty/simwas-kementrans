<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan extends Cms_Controller {

	var $module_path = '/espj';
	var $controller_path = '/laporan';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('spm_model', null, true);
		$this->load->model('sp2d_model', null, true);
		$this->load->model('spby_model', null, true);
		$this->load->model('spj_model', null, true);
		$this->load->model('spj_non_model', null, true);
		$this->load->model('spj_belanja_model', null, true);
		$this->load->model('spj_kontraktual_model', null, true);
		$this->load->model('laporan_model', null, true);
		$this->load->model('audit/audit_internal_surat_tugas_model', null, true);
	}

	public function uang_muka()
	{
		$this->auth->restrict('Espj.Laporan.Uang_muka');
		if ($this->input->post('cari'))
		{
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$pelaksana_id  = $this->input->post('pelaksana_id');
			$tipe_id       = $this->input->post('tipe_id');
			$sub_tipe_id   = $this->input->post('sub_tipe_id');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
			$pelaksana_id  = 'ALL';
			$tipe_id       = 'ALL';
			$sub_tipe_id   = 'ALL';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$result = $this->spj_model->get_penugasan_uangmuka($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id, $sub_tipe_id);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('sub_tipe_id', $sub_tipe_id);
		Template::set('result',$result);
		Template::set('toolbar_title','Laporan Uang Muka Perjalanan Dinas');
		Template::render('wide_simwas');
	}

	public function uang_muka_detail()
	{
		$internal_id = base64_decode($this->uri->segment(4));
		$spj_id      = base64_decode($this->uri->segment(5));

		$result = $this->spj_model->get_detail_pelaksana($spj_id, 'ALL');

		Template::set('internal_id',$internal_id);
		Template::set('spj_id',$spj_id);
		Template::set('result',$result);
		Template::set('toolbar_title','Rincian Uang Muka Perjalanan Dinas');
		Template::render();
	}

	public function realisasi_pegawai()
	{
		$this->auth->restrict('Espj.Laporan.Realisasi_pegawai');
		if ($this->input->post('cari'))
		{
			$tanggal_awal   = $this->input->post('tanggal_awal');
			$tanggal_akhir  = $this->input->post('tanggal_akhir');
			$pelaksana_id   = $this->input->post('pelaksana_id');
			$bidang_id      = $this->input->post('bidang_id');
			$tipe_id        = $this->input->post('tipe_id');
			$sub_tipe_id    = $this->input->post('sub_tipe_id');
			$status_pegawai = $this->input->post('status_pegawai');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);

			$list_bidang['ALL'] = 'Pilih Semua';
			$query_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND inspektorat_id = '$pelaksana_id' ORDER BY nama")->result();
			foreach ($query_bidang as $row) { $list_bidang[$row->id] = $row->nama; }
			Template::set('list_bidang', $list_bidang);
		}
		else
		{
			$tanggal_awal   = date('Y-m-01');
			$tanggal_akhir  = date('Y-m-t');
			$pelaksana_id   = 'ALL';
			$bidang_id      = 'ALL';
			$tipe_id        = 'ALL';
			$sub_tipe_id    = 'ALL';
			$status_pegawai = 'ALL';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);

			$list_bidang['ALL'] = 'Pilih Semua';
			Template::set('list_bidang', $list_bidang);
		}

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_status_pegawai = array(
			'ALL'   => 'Pilih Semua',
			'PNS'   => 'PNS',
			'PPPK'  => 'PPPK',
			'CPNS'  => 'CPNS',
			'PPNPN' => 'PPNPN',
		);
		$list_status_pegawai['ALL'] = 'Pilih Semua';
		Template::set('list_status_pegawai', $list_status_pegawai);

		$result = $this->spj_model->get_master_pegawai($pelaksana_id, $bidang_id, $status_pegawai);
		Template::set('result',$result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('bidang_id', $bidang_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('sub_tipe_id', $sub_tipe_id);
		Template::set('status_pegawai', $status_pegawai);
		Template::set('toolbar_title','Realisasi Summary Perjalanan Dinas');
		Template::render();
	}

	public function realisasi_pegawai_detail()
	{
		$this->auth->restrict('Espj.Laporan.Realisasi_pegawai');
		$auditor_id    = base64_decode($this->uri->segment(4));
		$tanggal_awal  = base64_decode($this->uri->segment(5));
		$tanggal_akhir = base64_decode($this->uri->segment(6));
		$tipe_id       = base64_decode($this->uri->segment(7));
		$sub_tipe_id   = base64_decode($this->uri->segment(8));
		$kategori      = base64_decode($this->uri->segment(9));

		$result = $this->spj_model->get_realisasi_pegawai($auditor_id, $tanggal_awal, $tanggal_akhir, $tipe_id, $sub_tipe_id, $kategori);
		Template::set('result',$result);

		if ($kategori == 'SPJ')
		{
			$kategori_deskripsi = 'Realisasi SPJ ';
		}

		Template::set('auditor_id', $auditor_id);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('tipe_id', $tipe_id);
		Template::set('sub_tipe_id', $sub_tipe_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rincian '.$kategori_deskripsi.'Kegiatan');
		Template::render();
	}

	public function rekap_perjadin_pegawai()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_perjadin_pegawai');
		if ($this->input->post('cari'))
		{
			$tanggal_awal        = $this->input->post('tanggal_awal');
			$tanggal_akhir       = $this->input->post('tanggal_akhir');
			$pelaksana_id        = $this->input->post('pelaksana_id');
			$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
			$tipe_id       		 = $this->input->post('tipe_id');
			$sub_tipe_id   		 = $this->input->post('sub_tipe_id');
			$pegawai_id    		 = $this->input->post('pegawai_id');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			if ($this->auth->role_id() == 20) {
				$tanggal_awal  = date('2022-01-01');
				$tanggal_akhir = date('2022-m-t');
			} else {
				$tanggal_awal  = date('Y-m-01');
				$tanggal_akhir = date('Y-m-t');
			}
			$pelaksana_id  		 = 'ALL';
			$pelaksana_bidang_id = 'ALL';
			$tipe_id       		 = 'ALL';
			$sub_tipe_id   		 = 'ALL';
			$pegawai_id    		 = 'ALL';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$result = $this->spj_model->get_penugasan_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $tipe_id, $sub_tipe_id, $pegawai_id);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_pelaksana_bidang['ALL'] = 'Pilih Semua';
		$query_pelaksana_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana_bidang as $row) { $list_pelaksana_bidang[$row->id] = $row->nama; }
		Template::set('list_pelaksana_bidang', $list_pelaksana_bidang);

		$list_pegawai['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('sub_tipe_id', $sub_tipe_id);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('result',$result);
		Template::set('toolbar_title','Rekapitulasi Perjalanan Dinas Pegawai');
		Template::render('wide_simwas');
	}

	public function rekap_perjadin_pegawai_excel()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$tanggal_awal  		 = base64_decode($this->uri->segment(4));
		$tanggal_akhir 		 = base64_decode($this->uri->segment(5));
		$pelaksana_id  		 = base64_decode($this->uri->segment(6));
		$pelaksana_bidang_id = base64_decode($this->uri->segment(7));
		$tipe_id       		 = base64_decode($this->uri->segment(8));
		$sub_tipe_id   		 = base64_decode($this->uri->segment(9));
		$pegawai_id    		 = base64_decode($this->uri->segment(10));
		$result 	   		 = $this->spj_model->get_penugasan_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $tipe_id, $sub_tipe_id, $pegawai_id);

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Membuat objek PHPExcel
		$objPHPExcel = new PHPExcel();

		// Style
		$thick = array ();
		$thick['borders']=array();
		$thick['borders']['allborders']=array();
		$thick['borders']['allborders']['style']=PHPExcel_Style_Border::BORDER_THIN;

		// Membuat sheet pertama
		$sheet1 = $objPHPExcel->getActiveSheet();
		$sheet1->setTitle('Rekap Perjadin');

		$sheet1->setCellValue('A1','NO');
		$sheet1->setCellValue('A3','1');
		$sheet1->mergeCells('A1:A2');
		$sheet1->getColumnDimension('A')->setWidth(5);

		$sheet1->setCellValue('B1','Surat Tugas Perjalanan Dinas');
		$sheet1->setCellValue('B2','Nomor Surat Tugas');
		$sheet1->setCellValue('B3','2');
		$sheet1->mergeCells('B1:C1');
		$sheet1->getColumnDimension('B')->setWidth(25);

		$sheet1->setCellValue('C2','Tanggal Surat Tugas');
		$sheet1->setCellValue('C3','3');
		$sheet1->getColumnDimension('C')->setWidth(25);

		$sheet1->setCellValue('D1','Judul Kegiatan');
		$sheet1->setCellValue('D3','4');
		$sheet1->mergeCells('D1:D2');
		$sheet1->getColumnDimension('D')->setWidth(80);

		$sheet1->setCellValue('E1',"Satuan Kerja\nPemilik Kegiatan\n(Eselon II)");
		$sheet1->setCellValue('E3','5');
		$sheet1->mergeCells('E1:E2');
		$sheet1->getColumnDimension('E')->setWidth(40);

		$sheet1->setCellValue('F1',"Waktu\n(Mulai-Akhir)");
		$sheet1->setCellValue('F3','6');
		$sheet1->mergeCells('F1:F2');
		$sheet1->getColumnDimension('F')->setWidth(30);

		$sheet1->setCellValue('G1','Jumlah Peserta');
		$sheet1->setCellValue('G3','7');
		$sheet1->mergeCells('G1:G2');
		$sheet1->getColumnDimension('G')->setWidth(15);

		$sheet1->setCellValue('H1','Pelaksana');
		$sheet1->setCellValue('H3','8');
		$sheet1->mergeCells('H1:H2');
		$sheet1->getColumnDimension('H')->setWidth(50);

		$sheet1->setCellValue('I1','Lokasi/Tujuan');
		$sheet1->setCellValue('I3','9');
		$sheet1->mergeCells('I1:I2');
		$sheet1->getColumnDimension('I')->setWidth(30);

		$sheet1->setCellValue('J1','Komponen Biaya');
		$sheet1->mergeCells('J1:M1');
		$sheet1->setCellValue('J2','Biaya Transportasi');
		$sheet1->setCellValue('J3','10');
		$sheet1->getColumnDimension('J')->setWidth(20);
		$sheet1->setCellValue('K2','Uang Harian');
		$sheet1->setCellValue('K3','11');
		$sheet1->getColumnDimension('K')->setWidth(20);
		$sheet1->setCellValue('L2','Biaya Penginapan');
		$sheet1->setCellValue('L3','12');
		$sheet1->getColumnDimension('L')->setWidth(20);
		$sheet1->setCellValue('M2','Uang Representasi');
		$sheet1->setCellValue('M3','13');
		$sheet1->getColumnDimension('M')->setWidth(20);

		$sheet1->setCellValue('N1','Total Biaya');
		$sheet1->setCellValue('N3','14');
		$sheet1->mergeCells('N1:N2');
		$sheet1->getColumnDimension('N')->setWidth(20);

		$sheet1->getStyle('A1:O3')->getFont()->setBold(true);
		$sheet1->getStyle('A1:O3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet1->getStyle('A1:O3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$sheet1->getRowDimension('2')->setRowHeight(50);
		$sheet1->getStyle('A1:O9999')->getAlignment()->setWrapText(true);

		$sheet1->getStyle('A4:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet1->getStyle('G4:G9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet1->getStyle('A4:O9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$no            = 1;
		$ttransportasi = 0;
		$tuangharian   = 0;
		$tpenginapan   = 0;
		$trepresentasi = 0;
		$tuangmuka     = 0;
		$ttotal        = 0;
		$j 			   = 3;
		foreach ($result as $key => $row) 
		{
			$j = $j + 1;
			$biaya_transportasi = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '1');
			$uang_harian        = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '2');
			$biaya_penginapan   = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '3');
			$uang_representasi  = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '4');
			// $uang_muka       = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '5');
			$lokasi    			= $this->spj_model->get_lokasi($row->id);
			$detail_pelaksana   = $this->spj_model->get_detail_pelaksana($row->spj_id, $pegawai_id);

			if ($row->sub_tipe_id == 71) {
				$peserta[$j]   = '-';
			} else {
				if ($row->sub_tipe_id == 50) {
					if (COUNT($detail_pelaksana) > 5) {
						$peserta[$j]   = '-';
					} else {
						$nopeserta[$j] = 1;
						$peserta[$j]   = '';
						foreach ($detail_pelaksana as $row_pelaksana) {
							$peserta[$j] .= $nopeserta[$j]++.'. '.$row_pelaksana->nama."\n";
						}
					}
				} else {
					$nopeserta[$j] = 1;
					$peserta[$j]   = '';
					foreach ($detail_pelaksana as $row_pelaksana) {
						$peserta[$j] .= $nopeserta[$j]++.'. '.$row_pelaksana->nama."\n";
					}
				}
			}

			$biaya_total        = (($biaya_transportasi->jumlah + $uang_harian->jumlah + $biaya_penginapan->jumlah + $uang_representasi->jumlah) - $uang_muka->jumlah) * 1;

			if ($biaya_total > 0)
			{
				$ttransportasi += $biaya_transportasi->jumlah;
				$tuangharian   += $uang_harian->jumlah;
				$tpenginapan   += $biaya_penginapan->jumlah;
				$trepresentasi += $uang_representasi->jumlah;
				$tuangmuka     += $uang_muka->jumlah;
				$ttotal        += $biaya_total;

				if ($row->start_date == $row->end_date) { $tanggal_pelaksanaan = tanggal2($row->start_date); } else { $tanggal_pelaksanaan = tanggal2($row->start_date).' - '.tanggal2($row->end_date); }

				if ($lokasi)
				{
					foreach ($lokasi as $row_lokasi)
					{
						if ($row->jenis_perjadin == 1)
						{
							$lokasi_imp[$key][] = $row_lokasi->negara_nama;
						}
						else
						{
							if ($row_lokasi->kota_nama != '') {
								$lokasi_kota = ' - '.$row_lokasi->kota_nama;
							}
							$lokasi_imp[$key][] = $row_lokasi->provinsi_nama.''.$lokasi_kota;
						}
					}
					$lokasi_value[$key] = implode(", ",$lokasi_imp[$key]);
				}
				else
				{
					$lokasi_value[$key] = '-';
				}

				if ($row->status_spj == '0') {
					$status_spj    = 'Belum Diajukan';
				} else if ($row->status_spj == '1') {
					$status_spj    = 'Menunggu Persetujuan PPK';
				} else if ($row->status_spj == '2') {
					$status_spj    = 'Diterima PPK';
				} else if ($row->status_spj == '3') {
					$status_spj    = 'Menunggu Persetujuan Bendahara';
				} else if ($row->status_spj == '4') {
					$status_spj    = 'Dikembalikan PPK';
				} else if ($row->status_spj == '5') {
					$status_spj    = 'Proses Pembayaran';
				} else if ($row->status_spj == '6') {
					$status_spj    = 'Telah Dibayar';
				} else if ($row->status_spj == '7') {
					$status_spj    = 'Dikembalikan Bendahara';
				} else {
					$status_spj    = '-';
				}

				if ($row->judul != '') {
					$judul_spj = $row->judul;
				} else {
					$judul_spj = $row->tugas;
				}

				$sheet1->setCellValue('A'.$j, $no++);
				$sheet1->setCellValue('B'.$j, $row->nomor_st);
				$sheet1->setCellValue('C'.$j, tanggal2($row->tanggal_st));
				$sheet1->setCellValue('D'.$j, $judul_spj);
				$sheet1->setCellValue('E'.$j, $row->pelaksana);
				$sheet1->setCellValue('F'.$j, $tanggal_pelaksanaan);
				$sheet1->setCellValue('G'.$j, COUNT($detail_pelaksana));
				$sheet1->setCellValue('H'.$j, $peserta[$j]);
				$sheet1->setCellValue('I'.$j, $lokasi_value[$key]);
				$sheet1->setCellValue('J'.$j, $biaya_transportasi->jumlah * 1);
				$sheet1->setCellValue('K'.$j, $uang_harian->jumlah * 1);
				$sheet1->setCellValue('L'.$j, $biaya_penginapan->jumlah * 1);
				$sheet1->setCellValue('M'.$j, $uang_representasi->jumlah * 1);
				$sheet1->setCellValue('N'.$j, $biaya_total * 1);
				// $sheet1->setCellValue('O'.$j, $status_spj);

				$j = $j;
			}
		}	

		$gt = $j + 1;

		$sheet1->getStyle('A'.$gt.':O'.$gt)->getFont()->setBold(true);
		$sheet1->setCellValue('A'.$gt,'Grand Total');
		$sheet1->mergeCells('A'.$gt.':I'.$gt);
		$sheet1->setCellValue('J'.$gt, $ttransportasi * 1);
		$sheet1->setCellValue('K'.$gt, $tuangharian * 1);
		$sheet1->setCellValue('L'.$gt, $tpenginapan * 1);
		$sheet1->setCellValue('M'.$gt, $trepresentasi * 1);
		$sheet1->setCellValue('N'.$gt, $ttotal * 1);

		$sheet1->getStyle('A1:N'.$gt)->applyFromArray($thick);

		// Membuat sheet kedua
		$sheet2 = $objPHPExcel->createSheet();
		$sheet2->setTitle('Rekap Perjadin Rinci');


		$sheet2->setCellValue('A1','NO');
		$sheet2->setCellValue('A5','1');
		$sheet2->mergeCells('A1:A4');
		$sheet2->getColumnDimension('A')->setWidth(5);

		$sheet2->setCellValue('B1','SURAT TUGAS PERJALANAN DINAS');
		$sheet2->setCellValue('B4','NOMOR SURAT TUGAS');
		$sheet2->setCellValue('B5','2');
		$sheet2->mergeCells('B1:C3');
		$sheet2->getColumnDimension('B')->setWidth(25);

		$sheet2->setCellValue('C4','TANGGAL SURAT TUGAS');
		$sheet2->setCellValue('C5','3');
		$sheet2->getColumnDimension('C')->setWidth(25);

		$sheet2->setCellValue('D1','JUDUL KEGIATAN');
		$sheet2->setCellValue('D5','4');
		$sheet2->mergeCells('D1:D4');
		$sheet2->getColumnDimension('D')->setWidth(120);

		$sheet2->setCellValue('E1',"SATUAN KERJA\nPEMILIK KEGIATAN\n(ESELON II)");
		$sheet2->setCellValue('E5','5');
		$sheet2->mergeCells('E1:E4');
		$sheet2->getColumnDimension('E')->setWidth(40);

		$sheet2->setCellValue('F1',"WAKTU\n(MULAI-AKHIR)");
		$sheet2->setCellValue('F5','6');
		$sheet2->mergeCells('F1:F4');
		$sheet2->getColumnDimension('F')->setWidth(35);

		$sheet2->setCellValue('G1','JUMLAH PESERTA');
		$sheet2->setCellValue('G5','7');
		$sheet2->mergeCells('G1:G4');
		$sheet2->getColumnDimension('G')->setWidth(15);

		$sheet2->setCellValue('H1','PELAKSANA');
		$sheet2->setCellValue('H5','8');
		$sheet2->mergeCells('H1:H4');
		$sheet2->getColumnDimension('H')->setWidth(50);

		$sheet2->setCellValue('I1','LOKASI/TUJUAN');
		$sheet2->setCellValue('I5','9');
		$sheet2->mergeCells('I1:I4');
		$sheet2->getColumnDimension('I')->setWidth(30);

		$sheet2->setCellValue('J1','KOMPONEN BIAYA');
		$sheet2->mergeCells('J1:AD1');
		$sheet2->setCellValue('J2','BIAYA TRANSPORTASI');
		$sheet2->mergeCells('J2:O3');
		$sheet2->setCellValue('J4','PESAWAT/KERETA/TRAVEL (PP)');
		$sheet2->setCellValue('J5','10');
		$sheet2->getColumnDimension('J')->setWidth(20);

		$sheet2->setCellValue('K4','TRANSPORTASI TEMPAT KEDUDUKAN KE BANDARA/STASIUN (PP)');
		$sheet2->setCellValue('K5','11');
		$sheet2->getColumnDimension('K')->setWidth(20);

		$sheet2->setCellValue('L4','TRANSPORTASI DARI BANDARA/STASIUN KE HOTEL (PP)');
		$sheet2->setCellValue('L5','12');
		$sheet2->getColumnDimension('L')->setWidth(20);

		$sheet2->setCellValue('M4','BIAYA LAIN-LAIN');
		$sheet2->setCellValue('M5','13');
		$sheet2->getColumnDimension('M')->setWidth(20);

		$sheet2->setCellValue('N4','TRANSPORT JABODETABEK (LUMPSUM)');
		$sheet2->setCellValue('N5','14');
		$sheet2->getColumnDimension('N')->setWidth(20);

		$sheet2->setCellValue('O4','TOTAL BIAYA TRANSPORTASI');
		$sheet2->setCellValue('O5','15');
		$sheet2->getColumnDimension('O')->setWidth(20);

		$sheet2->setCellValue('P2','UANG HARIAN');
		$sheet2->mergeCells('P2:AB2');
		$sheet2->setCellValue('P3','UH FULL');
		$sheet2->mergeCells('P3:Q3');
		$sheet2->setCellValue('R3','UH FULLBOARD');
		$sheet2->mergeCells('R3:S3');
		$sheet2->setCellValue('T3','UH FULLDAY');
		$sheet2->mergeCells('T3:U3');
		$sheet2->setCellValue('V3','UH DIKLAT');
		$sheet2->mergeCells('V3:W3');
		$sheet2->setCellValue('X3','UH LUMPSUM 100%');
		$sheet2->mergeCells('X3:Y3');
		$sheet2->setCellValue('Z3','UH LUMPSUM 40%');
		$sheet2->mergeCells('Z3:AA3');

		$sheet2->setCellValue('P4','JUMLAH HARI');
		$sheet2->setCellValue('P5','16');
		$sheet2->getColumnDimension('P')->setWidth(20);
		$sheet2->setCellValue('Q4','NOMINAL');
		$sheet2->setCellValue('Q5','17');
		$sheet2->getColumnDimension('Q')->setWidth(20);
		$sheet2->setCellValue('R4','JUMLAH HARI');
		$sheet2->setCellValue('R5','18');
		$sheet2->getColumnDimension('R')->setWidth(20);
		$sheet2->setCellValue('S4','NOMINAL');
		$sheet2->setCellValue('S5','19');
		$sheet2->getColumnDimension('S')->setWidth(20);
		$sheet2->setCellValue('T4','JUMLAH HARI');
		$sheet2->setCellValue('T5','20');
		$sheet2->getColumnDimension('T')->setWidth(20);
		$sheet2->setCellValue('U4','NOMINAL');
		$sheet2->setCellValue('U5','21');
		$sheet2->getColumnDimension('U')->setWidth(20);
		$sheet2->setCellValue('V4','JUMLAH HARI');
		$sheet2->setCellValue('V5','22');
		$sheet2->getColumnDimension('V')->setWidth(20);
		$sheet2->setCellValue('W4','NOMINAL');
		$sheet2->setCellValue('W5','23');
		$sheet2->getColumnDimension('W')->setWidth(20);
		$sheet2->setCellValue('X4','JUMLAH HARI');
		$sheet2->setCellValue('X5','24');
		$sheet2->getColumnDimension('X')->setWidth(20);
		$sheet2->setCellValue('Y4','NOMINAL');
		$sheet2->setCellValue('Y5','25');
		$sheet2->getColumnDimension('Y')->setWidth(20);
		$sheet2->setCellValue('Z4','JUMLAH HARI');
		$sheet2->setCellValue('Z5','26');
		$sheet2->getColumnDimension('Z')->setWidth(20);
		$sheet2->setCellValue('AA4','NOMINAL');
		$sheet2->setCellValue('AA5','27');
		$sheet2->getColumnDimension('AA')->setWidth(20);
		$sheet2->setCellValue('AB3','TOTAL UANG HARIAN');
		$sheet2->setCellValue('AB5','28');
		$sheet2->mergeCells('AB3:AB4');
		$sheet2->getColumnDimension('AB')->setWidth(20);

		$sheet2->setCellValue('AC2','BIAYA PENGINAPAN');
		$sheet2->setCellValue('AC5','29');
		$sheet2->mergeCells('AC2:AC4');
		$sheet2->getColumnDimension('AC')->setWidth(20);

		$sheet2->setCellValue('AD2','UANG REPRESENTASI');
		$sheet2->setCellValue('AD5','30');
		$sheet2->mergeCells('AD2:AD4');
		$sheet2->getColumnDimension('AD')->setWidth(20);

		$sheet2->setCellValue('AE1','TOTAL SPJ');
		$sheet2->setCellValue('AE5','31');
		$sheet2->mergeCells('AE1:AE4');
		$sheet2->getColumnDimension('AE')->setWidth(20);

		$sheet2->getStyle('A1:AE5')->getFont()->setBold(true);
		$sheet2->getStyle('A1:AE5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet2->getStyle('A1:AE5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$sheet2->getStyle('A1:AE9999')->getAlignment()->setWrapText(true);

		$sheet2->getStyle('A6:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet2->getStyle('G6:G9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet2->getStyle('A6:AE9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$no 		   = 1;
		$ttransportasi = 0;
		$tuangharian   = 0;
		$tpenginapan   = 0;
		$trepresentasi = 0;
		$tuangmuka     = 0;
		$ttotal        = 0;
		$j2 		   = 5;
		foreach ($result as $key => $row) 
		{
			if ($row->start_date == $row->end_date) { $tanggal_pelaksanaan = tanggal2($row->start_date); } else { $tanggal_pelaksanaan = tanggal2($row->start_date).' - '.tanggal2($row->end_date); }

			if ($row->status_spj == '0') {
				$status_spj    = 'Belum Diajukan';
			} else if ($row->status_spj == '1') {
				$status_spj    = 'Menunggu Persetujuan PPK';
			} else if ($row->status_spj == '2') {
				$status_spj    = 'Diterima PPK';
			} else if ($row->status_spj == '3') {
				$status_spj    = 'Menunggu Persetujuan Bendahara';
			} else if ($row->status_spj == '4') {
				$status_spj    = 'Dikembalikan PPK';
			} else if ($row->status_spj == '5') {
				$status_spj    = 'Proses Pembayaran';
			} else if ($row->status_spj == '6') {
				$status_spj    = 'Telah Dibayar';
			} else if ($row->status_spj == '7') {
				$status_spj    = 'Dikembalikan Bendahara';
			} else {
				$status_spj    = '-';
			}

			if ($row->judul != '') {
				$judul_spj = $row->judul;
			} else {
				$judul_spj = $row->tugas;
			}

			$detail_pelaksana = $this->spj_model->get_detail_pelaksana($row->spj_id, $pegawai_id);
			foreach ($detail_pelaksana as $row_pelaksana) {
				// TRANSPORTASI TEMPAT KEDUDUKAN KE BANDARA/STASIUN (PP)
				$transport1 = $this->spj_model->sum_biaya_transport_spj($row->spj_id, $row_pelaksana->id, 'ALL', 1);
				// TRANSPORTASI DARI BANDARA/STASIUN KE HOTEL (PP)
				$transport2 = $this->spj_model->sum_biaya_transport_spj($row->spj_id, $row_pelaksana->id, 'ALL', 2);
				// PESAWAT/KERETA/TRAVEL (PP)
				$transport3 = $this->spj_model->sum_biaya_transport_spj($row->spj_id, $row_pelaksana->id, 'ALL', 3);
				// BIAYA LAIN-LAIN
				$transport4 = $this->spj_model->sum_biaya_transport_spj($row->spj_id, $row_pelaksana->id, 'ALL', 4);
				// TRANSPORT JABODETABEK (LUMPSUM)
				$transport5 = $this->spj_model->sum_biaya_transport_spj($row->spj_id, $row_pelaksana->id, 2, 'ALL');
				
				$ttransport1 += $transport1->sub_total;
				$ttransport2 += $transport2->sub_total;
				$ttransport3 += $transport3->sub_total;
				$ttransport4 += $transport4->sub_total;
				$ttransport5 += $transport5->sub_total;

				// UH FULL
				$uang_harian1 = $this->spj_model->sum_uang_harian_spj($row->spj_id, $row_pelaksana->id, 3);
				// UH FULLBOARD
				$uang_harian2 = $this->spj_model->sum_uang_harian_spj($row->spj_id, $row_pelaksana->id, 2);
				// UH FULLDAY
				$uang_harian3 = $this->spj_model->sum_uang_harian_spj($row->spj_id, $row_pelaksana->id, 1);
				// UH DIKLAT
				$uang_harian4 = $this->spj_model->sum_uang_harian_spj($row->spj_id, $row_pelaksana->id, 4);
				// UH LUMPSUM 100%
				$uang_harian5 = $this->spj_model->sum_uang_harian_spj($row->spj_id, $row_pelaksana->id, 6);
				// UH LUMPSUM 40%
				$uang_harian6 = $this->spj_model->sum_uang_harian_spj($row->spj_id, $row_pelaksana->id, 7);

				$tuang_harian1 += $uang_harian1->sub_total;
				$tuang_harian2 += $uang_harian2->sub_total;
				$tuang_harian3 += $uang_harian3->sub_total;
				$tuang_harian4 += $uang_harian4->sub_total;
				$tuang_harian5 += $uang_harian5->sub_total;

				$biaya_transportasi = $this->spj_model->sum_biaya_spj($row->spj_id, $row_pelaksana->id, 1);
				$uang_harian        = $this->spj_model->sum_biaya_spj($row->spj_id, $row_pelaksana->id, 2);
				$biaya_penginapan   = $this->spj_model->sum_biaya_spj($row->spj_id, $row_pelaksana->id, 3);
				$uang_representasi  = $this->spj_model->sum_biaya_spj($row->spj_id, $row_pelaksana->id, 4);
				$uang_muka          = $this->spj_model->sum_biaya_spj($row->spj_id, $row_pelaksana->id, 5);
				$biaya_total     	= $biaya_transportasi->sub_total + $uang_harian->sub_total + $biaya_penginapan->sub_total + $uang_representasi->sub_total;

				$ttransportasi += $biaya_transportasi->sub_total;
				$tuangharian   += $uang_harian->sub_total;
				$tpenginapan   += $biaya_penginapan->sub_total;
				$trepresentasi += $uang_representasi->sub_total;
				$tuangmuka     += $uang_muka->sub_total;
				$ttotal        += $biaya_total;

				if ($row->jenis_perjadin == 1) {
					$lokasi_peserta = $row_pelaksana->negara_nama;
				} else {
					if ($row_pelaksana->kabkota != '') {
						$kabkota_peserta = ", ".$row_pelaksana->kabkota;
					}
					$lokasi_peserta = $row_pelaksana->provinsi.''.$kabkota_peserta;
				}

				$j2 = $j2 + 1;
				$sheet2->setCellValue('A'.$j2, $no++);
				$sheet2->setCellValue('B'.$j2, $row->nomor_st);
				$sheet2->setCellValue('C'.$j2, tanggal2($row->tanggal_st));
				$sheet2->setCellValue('D'.$j2, $judul_spj);
				$sheet2->setCellValue('E'.$j2, $row->pelaksana);
				$sheet2->setCellValue('F'.$j2, $tanggal_pelaksanaan);
				$sheet2->setCellValue('G'.$j2, COUNT($detail_pelaksana));
				$sheet2->setCellValue('H'.$j2, $row_pelaksana->nama);
				$sheet2->setCellValue('I'.$j2, $lokasi_peserta);
				$sheet2->setCellValue('J'.$j2, $transport3->sub_total * 1);
				$sheet2->setCellValue('K'.$j2, $transport1->sub_total * 1);
				$sheet2->setCellValue('L'.$j2, $transport2->sub_total * 1);
				$sheet2->setCellValue('M'.$j2, $transport4->sub_total * 1);
				$sheet2->setCellValue('N'.$j2, $transport5->sub_total * 1);
				$sheet2->setCellValue('O'.$j2, $biaya_transportasi->sub_total * 1);
				$sheet2->setCellValue('P'.$j2, $uang_harian1->sub_jumlah * 1);
				$sheet2->setCellValue('Q'.$j2, $uang_harian1->sub_total * 1);
				$sheet2->setCellValue('R'.$j2, $uang_harian2->sub_jumlah * 1);
				$sheet2->setCellValue('S'.$j2, $uang_harian2->sub_total * 1);
				$sheet2->setCellValue('T'.$j2, $uang_harian3->sub_jumlah * 1);
				$sheet2->setCellValue('U'.$j2, $uang_harian3->sub_total * 1);
				$sheet2->setCellValue('V'.$j2, $uang_harian4->sub_jumlah * 1);
				$sheet2->setCellValue('W'.$j2, $uang_harian4->sub_total * 1);
				$sheet2->setCellValue('X'.$j2, $uang_harian5->sub_jumlah * 1);
				$sheet2->setCellValue('Y'.$j2, $uang_harian5->sub_total * 1);
				$sheet2->setCellValue('Z'.$j2, $uang_harian6->sub_jumlah * 1);
				$sheet2->setCellValue('AA'.$j2, $uang_harian6->sub_total * 1);
				$sheet2->setCellValue('AB'.$j2, $uang_harian->sub_total * 1);
				$sheet2->setCellValue('AC'.$j2, $biaya_penginapan->sub_total * 1);
				$sheet2->setCellValue('AD'.$j2, $uang_representasi->sub_total * 1);
				$sheet2->setCellValue('AE'.$j2, $biaya_total * 1);
			}
		}	

		$gt2 = $j2 + 1;

		$sheet2->getStyle('A'.$gt2.':AE'.$gt2)->getFont()->setBold(true);
		$sheet2->setCellValue('A'.$gt2,'GRAND TOTAL');
		$sheet2->mergeCells('A'.$gt2.':I'.$gt2);
		$sheet2->setCellValue('J'.$gt2, $ttransport3 * 1);
		$sheet2->setCellValue('K'.$gt2, $ttransport1 * 1);
		$sheet2->setCellValue('L'.$gt2, $ttransport2 * 1);
		$sheet2->setCellValue('M'.$gt2, $ttransport4 * 1);
		$sheet2->setCellValue('N'.$gt2, $ttransport5 * 1);
		$sheet2->setCellValue('O'.$gt2, $ttransportasi * 1);
		$sheet2->setCellValue('Q'.$gt2, $tuang_harian1 * 1);
		$sheet2->setCellValue('S'.$gt2, $tuang_harian2 * 1);
		$sheet2->setCellValue('U'.$gt2, $tuang_harian3 * 1);
		$sheet2->setCellValue('W'.$gt2, $tuang_harian4 * 1);
		$sheet2->setCellValue('Y'.$gt2, $tuang_harian5 * 1);
		$sheet2->setCellValue('AA'.$gt2, $tuang_harian6 * 1);
		$sheet2->setCellValue('AB'.$gt2, $tuangharian * 1);
		$sheet2->setCellValue('AC'.$gt2, $tpenginapan * 1);
		$sheet2->setCellValue('AD'.$gt2, $trepresentasi * 1);
		$sheet2->setCellValue('AE'.$gt2, $ttotal * 1);

		$sheet2->getStyle('A1:AE'.$gt2)->applyFromArray($thick);

		// Menyimpan ke file Excel
		$fileName = 'Rekapitulasi Perjalanan Dinas Pegawai.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	// public function rekap_perjadin_pegawai_excel()
	// {
	// 	$this->auth->restrict('Espj.Laporan.Rekap_perjadin_pegawai');
	// 	$tanggal_awal  		 = base64_decode($this->uri->segment(4));
	// 	$tanggal_akhir 		 = base64_decode($this->uri->segment(5));
	// 	$pelaksana_id  		 = base64_decode($this->uri->segment(6));
	// 	$pelaksana_bidang_id = base64_decode($this->uri->segment(7));
	// 	$tipe_id       		 = base64_decode($this->uri->segment(8));
	// 	$sub_tipe_id   		 = base64_decode($this->uri->segment(9));
	// 	$pegawai_id    		 = base64_decode($this->uri->segment(10));

	// 	$result = $this->spj_model->get_penugasan_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $tipe_id, $sub_tipe_id, $pegawai_id);

	// 	$list_tipe['ALL'] = 'Pilih Semua';
	// 	$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
	// 	foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
	// 	Template::set('list_tipe', $list_tipe);

	// 	$list_pelaksana['ALL'] = 'Pilih Semua';
	// 	$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
	// 	foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
	// 	Template::set('list_pelaksana', $list_pelaksana);

	// 	$list_pegawai['ALL'] = 'Pilih Semua';
	// 	$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
	// 	foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
	// 	Template::set('list_pegawai', $list_pegawai);

	// 	include APPPATH.'third_party/PHPExcel/PHPExcel.php';
	//     // Panggil class PHPExcel nya
	// 	$excel = new PHPExcel();
	//     // Settingan awal fil excel
	// 	$excel->getProperties()->setCreator('My Notes Code')
	// 	->setLastModifiedBy('My Notes Code')
	// 	->setTitle("Rekapitulasi Perjalanan Dinas Pegawai")
	// 	->setDescription("Rekapitulasi Perjalanan Dinas Pegawai")
	// 	->setKeywords("Rekapitulasi Perjalanan Dinas Pegawai");

	// 	// table header
	// 	$excel->getActiveSheet()->setCellValue('A1','NO');
	// 	$excel->getActiveSheet()->setCellValue('A3','1');
	// 	$excel->getActiveSheet()->mergeCells('A1:A2');
	// 	$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);

	// 	$excel->getActiveSheet()->setCellValue('B1','Surat Tugas Perjalanan Dinas');
	// 	$excel->getActiveSheet()->setCellValue('B2','Nomor Surat Tugas');
	// 	$excel->getActiveSheet()->setCellValue('B3','2');
	// 	$excel->getActiveSheet()->mergeCells('B1:C1');
	// 	$excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);

	// 	$excel->getActiveSheet()->setCellValue('C2','Tanggal Surat Tugas');
	// 	$excel->getActiveSheet()->setCellValue('C3','3');
	// 	$excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);

	// 	$excel->getActiveSheet()->setCellValue('D1','Judul Kegiatan');
	// 	$excel->getActiveSheet()->setCellValue('D3','4');
	// 	$excel->getActiveSheet()->mergeCells('D1:D2');
	// 	$excel->getActiveSheet()->getColumnDimension('D')->setWidth(80);

	// 	$excel->getActiveSheet()->setCellValue('E1',"Satuan Kerja\nPemilik Kegiatan\n(Eselon II)");
	// 	$excel->getActiveSheet()->setCellValue('E3','5');
	// 	$excel->getActiveSheet()->mergeCells('E1:E2');
	// 	$excel->getActiveSheet()->getColumnDimension('E')->setWidth(40);

	// 	$excel->getActiveSheet()->setCellValue('F1',"Waktu\n(Mulai-Akhir)");
	// 	$excel->getActiveSheet()->setCellValue('F3','6');
	// 	$excel->getActiveSheet()->mergeCells('F1:F2');
	// 	$excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);

	// 	$excel->getActiveSheet()->setCellValue('G1','Jumlah Peserta');
	// 	$excel->getActiveSheet()->setCellValue('G3','7');
	// 	$excel->getActiveSheet()->mergeCells('G1:G2');
	// 	$excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);

	// 	$excel->getActiveSheet()->setCellValue('H1','Pelaksana');
	// 	$excel->getActiveSheet()->setCellValue('H3','8');
	// 	$excel->getActiveSheet()->mergeCells('H1:H2');
	// 	$excel->getActiveSheet()->getColumnDimension('H')->setWidth(50);

	// 	$excel->getActiveSheet()->setCellValue('I1','Lokasi/Tujuan');
	// 	$excel->getActiveSheet()->setCellValue('I3','9');
	// 	$excel->getActiveSheet()->mergeCells('I1:I2');
	// 	$excel->getActiveSheet()->getColumnDimension('I')->setWidth(30);

	// 	$excel->getActiveSheet()->setCellValue('J1','Komponen Biaya');
	// 	$excel->getActiveSheet()->mergeCells('J1:M1');
	// 	$excel->getActiveSheet()->setCellValue('J2','Biaya Transportasi');
	// 	$excel->getActiveSheet()->setCellValue('J3','10');
	// 	$excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
	// 	$excel->getActiveSheet()->setCellValue('K2','Uang Harian');
	// 	$excel->getActiveSheet()->setCellValue('K3','11');
	// 	$excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
	// 	$excel->getActiveSheet()->setCellValue('L2','Biaya Penginapan');
	// 	$excel->getActiveSheet()->setCellValue('L3','12');
	// 	$excel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
	// 	$excel->getActiveSheet()->setCellValue('M2','Uang Representasi');
	// 	$excel->getActiveSheet()->setCellValue('M3','13');
	// 	$excel->getActiveSheet()->getColumnDimension('M')->setWidth(20);

	// 	$excel->getActiveSheet()->setCellValue('N1','Total Biaya');
	// 	$excel->getActiveSheet()->setCellValue('N3','14');
	// 	$excel->getActiveSheet()->mergeCells('N1:N2');
	// 	$excel->getActiveSheet()->getColumnDimension('N')->setWidth(20);

	// 	$excel->getActiveSheet()->setCellValue('O1','Status Pengajuan');
	// 	$excel->getActiveSheet()->setCellValue('O3','15');
	// 	$excel->getActiveSheet()->mergeCells('O1:O2');
	// 	$excel->getActiveSheet()->getColumnDimension('O')->setWidth(20);

	// 	$excel->getActiveSheet()->getStyle('A1:O3')->getFont()->setBold(true);
	// 	$excel->getActiveSheet()->getStyle('A1:O3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	// 	$excel->getActiveSheet()->getStyle('A1:O3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
	// 	$excel->getActiveSheet()->getRowDimension('2')->setRowHeight(50);
	// 	$excel->getActiveSheet()->getStyle('A1:O9999')->getAlignment()->setWrapText(true);

	// 	$excel->getActiveSheet()->getStyle('A4:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	// 	$excel->getActiveSheet()->getStyle('G4:G9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	// 	$excel->getActiveSheet()->getStyle('A4:O9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

	// 	$thick = array ();
	// 	$thick['borders']=array();
	// 	$thick['borders']['allborders']=array();
	// 	$thick['borders']['allborders']['style']=PHPExcel_Style_Border::BORDER_THIN ;

	// 	$no            = 1;
	// 	$ttransportasi = 0;
	// 	$tuangharian   = 0;
	// 	$tpenginapan   = 0;
	// 	$trepresentasi = 0;
	// 	$tuangmuka     = 0;
	// 	$ttotal        = 0;
	// 	$j 			   = 3;
	// 	foreach ($result as $key => $row) 
	// 	{
	// 		$j = $j + 1;
	// 		$biaya_transportasi = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '1');
	// 		$uang_harian        = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '2');
	// 		$biaya_penginapan   = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '3');
	// 		$uang_representasi  = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '4');
	// 		// $uang_muka       = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '5');
	// 		$lokasi    			= $this->spj_model->get_lokasi($row->id);
	// 		$detail_pelaksana   = $this->spj_model->get_detail_pelaksana($row->spj_id, 'ALL');

	// 		if ($row->sub_tipe_id == 71) {
	// 			$peserta[$j]   = '-';
	// 		} else {
	// 			if ($row->sub_tipe_id == 50) {
	// 				if (COUNT($detail_pelaksana) > 5) {
	// 					$peserta[$j]   = '-';
	// 				} else {
	// 					$nopeserta[$j] = 1;
	// 					$peserta[$j]   = '';
	// 					foreach ($detail_pelaksana as $row_pelaksana) {
	// 						$peserta[$j] .= $nopeserta[$j]++.'. '.$row_pelaksana->nama."\n";
	// 					}
	// 				}
	// 			} else {
	// 				$nopeserta[$j] = 1;
	// 				$peserta[$j]   = '';
	// 				foreach ($detail_pelaksana as $row_pelaksana) {
	// 					$peserta[$j] .= $nopeserta[$j]++.'. '.$row_pelaksana->nama."\n";
	// 				}
	// 			}
	// 		}

	// 		$biaya_total        = (($biaya_transportasi->jumlah + $uang_harian->jumlah + $biaya_penginapan->jumlah + $uang_representasi->jumlah) - $uang_muka->jumlah) * 1;

	// 		if ($biaya_total > 0)
	// 		{
	// 			$ttransportasi += $biaya_transportasi->jumlah;
	// 			$tuangharian   += $uang_harian->jumlah;
	// 			$tpenginapan   += $biaya_penginapan->jumlah;
	// 			$trepresentasi += $uang_representasi->jumlah;
	// 			$tuangmuka     += $uang_muka->jumlah;
	// 			$ttotal        += $biaya_total;

	// 			if ($row->start_date == $row->end_date) { $tanggal_pelaksanaan = tanggal2($row->start_date); } else { $tanggal_pelaksanaan = tanggal2($row->start_date).' - '.tanggal2($row->end_date); }

	// 			if ($lokasi)
	// 			{
	// 				foreach ($lokasi as $row_lokasi)
	// 				{
	// 					if ($row->jenis_perjadin == 1)
	// 					{
	// 						$lokasi_imp[$key][] = $row_lokasi->negara_nama;
	// 					}
	// 					else
	// 					{
	// 						if ($row_lokasi->kota_nama != '') {
	// 							$lokasi_kota = ' - '.$row_lokasi->kota_nama;
	// 						}
	// 						$lokasi_imp[$key][] = $row_lokasi->provinsi_nama.''.$lokasi_kota;
	// 					}
	// 				}
	// 				$lokasi_value[$key] = implode(", ",$lokasi_imp[$key]);
	// 			}
	// 			else
	// 			{
	// 				$lokasi_value[$key] = '-';
	// 			}

	// 			if ($row->status_spj == '0') {
	// 				$status_spj    = 'Belum Diajukan';
	// 			} else if ($row->status_spj == '1') {
	// 				$status_spj    = 'Menunggu Persetujuan PPK';
	// 			} else if ($row->status_spj == '2') {
	// 				$status_spj    = 'Diterima PPK';
	// 			} else if ($row->status_spj == '3') {
	// 				$status_spj    = 'Menunggu Persetujuan Bendahara';
	// 			} else if ($row->status_spj == '4') {
	// 				$status_spj    = 'Dikembalikan PPK';
	// 			} else if ($row->status_spj == '5') {
	// 				$status_spj    = 'Proses Pembayaran';
	// 			} else if ($row->status_spj == '6') {
	// 				$status_spj    = 'Telah Dibayar';
	// 			} else if ($row->status_spj == '7') {
	// 				$status_spj    = 'Dikembalikan Bendahara';
	// 			} else {
	// 				$status_spj    = '-';
	// 			}

	// 			if ($row->judul != '') {
	// 				$judul_spj = $row->judul;
	// 			} else {
	// 				$judul_spj = $row->tugas;
	// 			}

	// 			$excel->getActiveSheet()->setCellValue('A'.$j, $no++);
	// 			$excel->getActiveSheet()->setCellValue('B'.$j, $row->nomor_st);
	// 			$excel->getActiveSheet()->setCellValue('C'.$j, tanggal2($row->tanggal_st));
	// 			$excel->getActiveSheet()->setCellValue('D'.$j, $judul_spj);
	// 			$excel->getActiveSheet()->setCellValue('E'.$j, $row->pelaksana);
	// 			$excel->getActiveSheet()->setCellValue('F'.$j, $tanggal_pelaksanaan);
	// 			$excel->getActiveSheet()->setCellValue('G'.$j, COUNT($detail_pelaksana));
	// 			$excel->getActiveSheet()->setCellValue('H'.$j, $peserta[$j]);
	// 			$excel->getActiveSheet()->setCellValue('I'.$j, $lokasi_value[$key]);
	// 			$excel->getActiveSheet()->setCellValue('J'.$j, $biaya_transportasi->jumlah * 1);
	// 			$excel->getActiveSheet()->setCellValue('K'.$j, $uang_harian->jumlah * 1);
	// 			$excel->getActiveSheet()->setCellValue('L'.$j, $biaya_penginapan->jumlah * 1);
	// 			$excel->getActiveSheet()->setCellValue('M'.$j, $uang_representasi->jumlah * 1);
	// 			$excel->getActiveSheet()->setCellValue('N'.$j, $biaya_total * 1);
	// 			$excel->getActiveSheet()->setCellValue('O'.$j, $status_spj);

	// 			$j = $j;
	// 		}
	// 	}	

	// 	$gt = $j + 1;

	// 	$excel->getActiveSheet()->getStyle('A'.$gt.':O'.$gt)->getFont()->setBold(true);
	// 	$excel->getActiveSheet()->setCellValue('A'.$gt,'Grand Total');
	// 	$excel->getActiveSheet()->mergeCells('A'.$gt.':I'.$gt);
	// 	$excel->getActiveSheet()->setCellValue('J'.$gt, $ttransportasi * 1);
	// 	$excel->getActiveSheet()->setCellValue('K'.$gt, $tuangharian * 1);
	// 	$excel->getActiveSheet()->setCellValue('L'.$gt, $tpenginapan * 1);
	// 	$excel->getActiveSheet()->setCellValue('M'.$gt, $trepresentasi * 1);
	// 	$excel->getActiveSheet()->setCellValue('N'.$gt, $ttotal * 1);

	// 	$excel->getActiveSheet()->getStyle('A1:O'.$gt)->applyFromArray($thick);
	// 	// Set judul file excel nya
	// 	$excel->getActiveSheet(0)->setTitle("Laporan Perjadin Pegawai");
	// 	$excel->setActiveSheetIndex(0);
	// 	$fileName = 'Rekapitulasi Perjalanan Dinas Pegawai.xls';
	// 	header('Content-Type: application/vnd.ms-excel'); //mime type
	// 	header('Content-Disposition: attachment;filename="'.$fileName.'"');
	// 	header('Cache-Control: max-age=0'); //no cache
	// 	$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
	// 	$objWriter->save('php://output');
	// 	exit();
	// }

	public function rekap_perjadin_pegawai_detail()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_perjadin_pegawai');
		$internal_id = base64_decode($this->uri->segment(4));
		$spj_id      = base64_decode($this->uri->segment(5));
		$pegawai_id  = base64_decode($this->uri->segment(6));

		$result = $this->spj_model->get_detail_pelaksana($spj_id, $pegawai_id);

		Template::set('internal_id',$internal_id);
		Template::set('spj_id',$spj_id);
		Template::set('pegawai_id',$pegawai_id);
		Template::set('result',$result);
		Template::set('toolbar_title','Rincian Biaya Perjadin Pegawai');
		Template::render();
	}

	public function rekap_perjadin_pegawai_detail_all()
	{
		// $this->auth->restrict('Espj.Laporan.Rekap_perjadin_pegawai');
		$internal_id = base64_decode($this->uri->segment(4));

		$header = $this->spj_model->get_detail_penugasan_spj($internal_id);
		$result = $this->spj_model->get_detail_pelaksana($header->spj_id, 'ALL');

		Template::set('internal_id',$internal_id);
		Template::set('spj_id',$header->spj_id);
		Template::set('pegawai_id',$pegawai_id);
		Template::set('result',$result);
		Template::set('toolbar_title','Rincian Biaya Perjadin Pegawai');
		Template::set_view('laporan/rekap_perjadin_pegawai_detail');
		Template::render();
	}

	public function rekap_paket_meeting_detail()
	{
		// $this->auth->restrict('Espj.Laporan.Rekap_perjadin_pegawai');
		$internal_id = base64_decode($this->uri->segment(4));

		$header = $this->spj_non_model->get_non_spj_pelaksanaan($internal_id, 2);
		Template::set('header', $header);

		$detail_rinci = $this->spj_non_model->get_detail_non_spj($header->id, $header->kategori, 0);
		Template::set('detail_rinci', $detail_rinci);

		Template::set('internal_id',$internal_id);
		Template::set('result',$result);
		Template::set('toolbar_title','Rincian Biaya Paket Meeting');
		Template::render();
	}

	public function rekap_nonperjadin_detail()
	{
		// $this->auth->restrict('Espj.Laporan.Rekap_perjadin_pegawai');
		$internal_id = base64_decode($this->uri->segment(4));

		$header = $this->spj_non_model->get_non_spj_pelaksanaan($internal_id, 1);
		Template::set('header', $header);

		$detail_rinci = $this->spj_non_model->get_detail_non_spj($header->id, $header->kategori, 0);
		Template::set('detail_rinci', $detail_rinci);

		Template::set('internal_id',$internal_id);
		Template::set_view('laporan/rekap_paket_meeting_detail');
		Template::set('toolbar_title','Rincian Biaya Non Perjadin');
		Template::render();
	}

	public function rekap_nonperjadin_detail2()
	{
		// $this->auth->restrict('Espj.Laporan.Rekap_perjadin_pegawai');
		$spj_non_id = base64_decode($this->uri->segment(4));
		$kategori   = base64_decode($this->uri->segment(5));

		$header = $this->spj_non_model->get_non_spj($spj_non_id, $kategori);
		Template::set('header', $header);

		$detail_rinci = $this->spj_non_model->get_detail_non_spj($header->id, $header->kategori, 0);
		Template::set('detail_rinci', $detail_rinci);

		Template::set('spj_non_id',$spj_non_id);
		Template::set('kategori',$kategori);
		Template::set_view('laporan/rekap_paket_meeting_detail');
		if ($kategori == 1) {
			Template::set('toolbar_title','Rincian Biaya Non Perjadin');
		} else {
			Template::set('toolbar_title','Rincian Biaya Paket Meeting');
		}
		Template::render();
	}

	public function rekap_nonperjadin_lampiran()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_nonperjadin');
		$spj_non_id = base64_decode($this->uri->segment(4));
		$kategori   = base64_decode($this->uri->segment(5));
		$result     = $this->spj_model->get_penugasan_nonperjadin_lampiran($spj_non_id, $kategori);
		Template::set('result', $result);
		Template::set('spj_non_id', $spj_non_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rincian Bukti Dukung');
		Template::render();
	}

	public function rekap_honorarium_narsum_detail()
	{
		// $this->auth->restrict('Espj.Laporan.Rekap_perjadin_pegawai');
		$internal_id = base64_decode($this->uri->segment(4));

		$result = $this->spj_model->get_penugasan_honorarium_narsum_detail($internal_id);
		Template::set('result', $result);

		Template::set('internal_id',$internal_id);
		Template::set('toolbar_title','Rincian Biaya Honorarium Narasumber');
		Template::render();
	}

	public function rekap_bukti_fisik()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_bukti_fisik');
		if ($this->input->post('cari'))
		{
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$pelaksana_id  = $this->input->post('pelaksana_id');
			$tipe_id       = $this->input->post('tipe_id');
			$sub_tipe_id   = $this->input->post('sub_tipe_id');
			$status_bukti  = $this->input->post('status_bukti');
			$surat_tugas   = $this->input->post('surat_tugas');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
			$pelaksana_id  = 'ALL';
			$tipe_id       = 'ALL';
			$sub_tipe_id   = 'ALL';
			$status_bukti  = 'ALL';
			$surat_tugas   = '';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$result = $this->spj_model->get_penugasan_bukti_fisik($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id, $sub_tipe_id, $status_bukti, $surat_tugas);
		Template::set('result', $result);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_status_bukti = array(
			'ALL'     => 'Pilih Semua',
			'DONE'    => 'Tersedia',
			'PENDING' => 'Tidak Tersedia',
		);
		Template::set('list_status_bukti', $list_status_bukti);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('sub_tipe_id', $sub_tipe_id);
		Template::set('status_bukti', $status_bukti);
		Template::set('surat_tugas', $surat_tugas);
		Template::set('toolbar_title','Rekapitulasi Penerimaan Bukti Fisik Perjalanan Dinas');
		Template::render('wide_simwas');
	}

	public function rekap_bukti_dukung()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_bukti_dukung');
		if ($this->input->post('cari'))
		{
			$tanggal_awal        = $this->input->post('tanggal_awal');
			$tanggal_akhir       = $this->input->post('tanggal_akhir');
			$pelaksana_id        = $this->input->post('pelaksana_id');
			$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
			$tipe_id             = $this->input->post('tipe_id');
			$sub_tipe_id         = $this->input->post('sub_tipe_id');
			$status_lampiran     = $this->input->post('status_lampiran');
			$kategori_lampiran   = $this->input->post('kategori_lampiran');
			$surat_tugas         = $this->input->post('surat_tugas');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$tanggal_awal  	     = date('Y-m-01');
			$tanggal_akhir 	     = date('Y-m-t');
			$pelaksana_id  	     = 'ALL';
			$pelaksana_bidang_id = 'ALL';
			$tipe_id       	     = 'ALL';
			$sub_tipe_id   	     = 'ALL';
			$status_lampiran     = 'ALL';
			$kategori_lampiran   = 'ALL';
			$surat_tugas   	     = '';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$result = $this->spj_model->get_penugasan_bukti_dukung($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $tipe_id, $sub_tipe_id, $surat_tugas);
		Template::set('result', $result);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_tim_kerja['ALL'] = 'Pilih Semua';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query as $row) { $list_tim_kerja[$row->id] = $row->nama; }
		Template::set('list_tim_kerja', $list_tim_kerja);

		$list_status_lampiran = array(
			'ALL'     => 'Pilih Semua',
			'DONE'    => 'Tersedia',
			'PENDING' => 'Tidak Tersedia',
		);
		Template::set('list_status_lampiran', $list_status_lampiran);

		$list_kategori_lampiran = array(
			'ALL'     				   => 'Pilih Semua',
			'SURAT PENUGASAN' 		   => 'Surat Penugasan',
			'LAPORAN PENUGASAN' 	   => 'Laporan Penugasan',
			'VISUM' 	   			   => 'Visum',
			'SUSUNAN ACARA' 	   	   => 'Susunan Acara',
			'DRAFT LAPORAN PENUGASAN'  => 'Draft Laporan Penugasan',
			'NOTULA'  				   => 'Notula',
			'UNDANGAN'  			   => 'Undangan',
			'BAHAN NARASUMBER' 		   => 'Bahan Narasumber',
			'DAFTAR HADIR' 			   => 'Daftar Hadir',
			'FILE PENDUKUNG PENUGASAN' => 'File Pendukung Lainnya',
		);
		Template::set('list_kategori_lampiran', $list_kategori_lampiran);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('sub_tipe_id', $sub_tipe_id);
		Template::set('status_lampiran', $status_lampiran);
		Template::set('kategori_lampiran', $kategori_lampiran);
		Template::set('surat_tugas', $surat_tugas);
		Template::set('toolbar_title','Rekapitulasi Bukti Dukung Penugasan');
		Template::render('wide_simwas');
	}

	public function rekap_bukti_dukung_excel()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_bukti_dukung');
		$tanggal_awal        = base64_decode($this->uri->segment(4));
		$tanggal_akhir       = base64_decode($this->uri->segment(5));
		$pelaksana_id        = base64_decode($this->uri->segment(6));
		$pelaksana_bidang_id = base64_decode($this->uri->segment(7));
		$tipe_id             = base64_decode($this->uri->segment(8));
		$sub_tipe_id         = base64_decode($this->uri->segment(9));
		$kategori_lampiran   = base64_decode($this->uri->segment(10));
		$status_lampiran     = base64_decode($this->uri->segment(11));
		$surat_tugas_nomor   = base64_decode($this->uri->segment(12));

		$records = $this->spj_model->get_penugasan_bukti_dukung($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $tipe_id, $sub_tipe_id, $surat_tugas_nomor);
		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		// Settingan awal fil excel
		$excel->getProperties()->setCreator('My Notes Code')
		->setLastModifiedBy('My Notes Code')
		->setTitle("Rekap Bukti Dukung")
		->setSubject("Laporan Monev")
		->setDescription("Rekap Bukti Dukung")
		->setKeywords("Rekap Bukti Dukung");

		$excel->getActiveSheet()->setCellValue('A1','REKAP BUKTI DUKUNG PERIODE '.strtoupper(tanggal2($tanggal_awal)).' s.d. '.strtoupper(tanggal2($tanggal_akhir)));
		$excel->getActiveSheet()->mergeCells('A1:N1');

		$excel->getActiveSheet()->setCellValue('A2','NOMOR ST');
		$excel->getActiveSheet()->mergeCells('A2:A3');
		$excel->getActiveSheet()->setCellValue('B2','JUDUL');
		$excel->getActiveSheet()->mergeCells('B2:B3');
		$excel->getActiveSheet()->setCellValue('C2','TANGGAL PELAKSANAAN');
		$excel->getActiveSheet()->mergeCells('C2:C3');
		$excel->getActiveSheet()->setCellValue('D2','SATUAN KERJA');
		$excel->getActiveSheet()->mergeCells('D2:D3');
		$excel->getActiveSheet()->setCellValue('E2','KATEGORI BUKTI DUKUNG');
		$excel->getActiveSheet()->mergeCells('E2:N2');
		$excel->getActiveSheet()->setCellValue('E3','SURAT TUGAS');
		$excel->getActiveSheet()->setCellValue('F3','LAPORAN FINAL');
		$excel->getActiveSheet()->setCellValue('G3','VISUM');
		$excel->getActiveSheet()->setCellValue('H3','SUSUNAN ACARA');
		$excel->getActiveSheet()->setCellValue('I3','DRAFT LAPORAN');
		$excel->getActiveSheet()->setCellValue('J3','NOTULA');
		$excel->getActiveSheet()->setCellValue('K3','UNDANGAN');
		$excel->getActiveSheet()->setCellValue('L3','DATA DUKUNG NARASUMBER');
		$excel->getActiveSheet()->setCellValue('M3','DAFTAR HADIR');
		$excel->getActiveSheet()->setCellValue('N3','PENDUKUNG LAINNYA');

		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(70);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(70);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(70);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(70);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(70);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(70);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(70);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(70);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(70);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(70);

		$excel->getActiveSheet()->getStyle('A1:N3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:N3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A4:N999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('A4:N999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A4:N999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getStyle('A1:N1')->getFont()->setSize(18);
		$excel->getActiveSheet()->getStyle('A1:N3')->getFont()->setBold(true);

		$thick = array ();
		$thick['borders']=array();
		$thick['borders']['allborders']=array();
		$thick['borders']['allborders']['style']=PHPExcel_Style_Border::BORDER_THIN ;

		$no = 1;
		foreach ($records as $row)
		{
			$surat_tugas      = $this->audit_internal_surat_tugas_model->get_surat_tugas_detail($row->id);
			$laporan          = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'LAPORAN PENUGASAN');
			$visum            = $this->spj_model->get_bukti_visum_pelaksana($row->id, 'ALL', 'ALL');
			$susunan_acara    = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_ruangan($row->id);
			$draft_laporan    = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'DRAFT LAPORAN PENUGASAN');
			$notula    		  = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'NOTULA');
			$undangan    	  = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'UNDANGAN');
			$narsum           = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'BAHAN NARASUMBER');
			$daftarhadir      = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'DAFTAR HADIR');
			$pendukung        = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'FILE PENDUKUNG PENUGASAN');

			if ($kategori_lampiran == 'ALL' || $status_lampiran == 'ALL') {
				$tampil = true;
			} else {
				if ($kategori_lampiran == 'SURAT PENUGASAN' && $status_lampiran == 'DONE') {
					if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') {
						$tampil = false;
					} else {
						$tampil = true;
					}
				} else if ($kategori_lampiran == 'SURAT PENUGASAN' && $status_lampiran == 'PENDING') {
					if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') {
						$tampil = true;
					} else {
						$tampil = false;
					}
				} else if ($kategori_lampiran == 'LAPORAN PENUGASAN' && $status_lampiran == 'DONE') {
					if (!$laporan) {
						$tampil = false;
					} else {
						$tampil = true;
					}
				} else if ($kategori_lampiran == 'LAPORAN PENUGASAN' && $status_lampiran == 'PENDING') {
					if (!$laporan) {
						$tampil = true;
					} else {
						$tampil = false;
					}
				} else if ($kategori_lampiran == 'VISUM' && $status_lampiran == 'DONE') {
					if (!$visum) {
						$tampil = false;
					} else {
						$tampil = true;
					}
				} else if ($kategori_lampiran == 'VISUM' && $status_lampiran == 'PENDING') {
					if (!$visum) {
						$tampil = true;
					} else {
						$tampil = false;
					}
				} else if ($kategori_lampiran == 'SUSUNAN ACARA' && $status_lampiran == 'DONE') {
					if (!$susunan_acara) {
						$tampil = false;
					} else {
						$tampil = true;
					}
				} else if ($kategori_lampiran == 'SUSUNAN ACARA' && $status_lampiran == 'PENDING') {
					if (!$susunan_acara) {
						$tampil = true;
					} else {
						$tampil = false;
					}
				} else if ($kategori_lampiran == 'DRAFT LAPORAN PENUGASAN' && $status_lampiran == 'DONE') {
					if (!$draft_laporan) {
						$tampil = false;
					} else {
						$tampil = true;
					}
				} else if ($kategori_lampiran == 'DRAFT LAPORAN PENUGASAN' && $status_lampiran == 'PENDING') {
					if (!$draft_laporan) {
						$tampil = true;
					} else {
						$tampil = false;
					}
				} else if ($kategori_lampiran == 'NOTULA' && $status_lampiran == 'DONE') {
					if (!$notula) {
						$tampil = false;
					} else {
						$tampil = true;
					}
				} else if ($kategori_lampiran == 'NOTULA' && $status_lampiran == 'PENDING') {
					if (!$notula) {
						$tampil = true;
					} else {
						$tampil = false;
					}
				} else if ($kategori_lampiran == 'UNDANGAN' && $status_lampiran == 'DONE') {
					if (!$undangan) {
						$tampil = false;
					} else {
						$tampil = true;
					}
				} else if ($kategori_lampiran == 'UNDANGAN' && $status_lampiran == 'PENDING') {
					if (!$undangan) {
						$tampil = true;
					} else {
						$tampil = false;
					}
				} else if ($kategori_lampiran == 'BAHAN NARASUMBER' && $status_lampiran == 'DONE') {
					if (!$narsum) {
						$tampil = false;
					} else {
						$tampil = true;
					}
				} else if ($kategori_lampiran == 'BAHAN NARASUMBER' && $status_lampiran == 'PENDING') {
					if (!$narsum) {
						$tampil = true;
					} else {
						$tampil = false;
					}
				} else if ($kategori_lampiran == 'DAFTAR HADIR' && $status_lampiran == 'DONE') {
					if (!$daftarhadir) {
						$tampil = false;
					} else {
						$tampil = true;
					}
				} else if ($kategori_lampiran == 'DAFTAR HADIR' && $status_lampiran == 'PENDING') {
					if (!$daftarhadir) {
						$tampil = true;
					} else {
						$tampil = false;
					}
				} else if ($kategori_lampiran == 'FILE PENDUKUNG PENUGASAN' && $status_lampiran == 'DONE') {
					if (!$pendukung) {
						$tampil = false;
					} else {
						$tampil = true;
					}
				} else if ($kategori_lampiran == 'FILE PENDUKUNG PENUGASAN' && $status_lampiran == 'PENDING') {
					if (!$pendukung) {
						$tampil = true;
					} else {
						$tampil = false;
					}
				} else {
					$tampil = true;
				}
			}

			if ($tampil) {
				if ($row->start_date == $row->end_date) { 
					$tanggal_pelaksanaan = tanggal2($row->start_date); 
				} else { 
					$tanggal_pelaksanaan = tanggal2($row->start_date).' s.d. '.tanggal2($row->end_date); 
				}

				if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') {
					$val_surat_tugas = '-';
				} else {
					$val_surat_tugas = base_url().'uploads/lampiran/'.$surat_tugas->file_pendukung;
				}

				if ($laporan) {
					$val_laporan   	= '';
					foreach ($laporan as $row_bukti) {
						$val_laporan .= base_url().'uploads/lampiran/'.$row_bukti->file_pendukung."\n\n";
					}
				} else {
					$val_laporan   	= '-';
				}

				if ($visum) {
					$val_visum   	= '';
					foreach ($visum as $row_bukti) {
						$val_visum .= base_url().'uploads/lampiran/espj/'.$row_bukti->file_pendukung."\n\n";
					}
				} else {
					$val_visum   	= '-';
				}

				if ($susunan_acara) {
					$val_susunan_acara = 'Tersedia';
				} else {
					$val_susunan_acara = '-';
				}

				if ($draft_laporan) {
					$val_draft_laporan   	= '';
					foreach ($draft_laporan as $row_bukti) {
						$val_draft_laporan .= base_url().'uploads/lampiran/'.$row_bukti->file_pendukung."\n\n";
					}
				} else {
					$val_draft_laporan   	= '-';
				}

				if ($notula) {
					$val_notula   	= '';
					foreach ($notula as $row_bukti) {
						$val_notula .= base_url().'uploads/lampiran/'.$row_bukti->file_pendukung."\n\n";
					}
				} else {
					$val_notula   	= '-';
				}

				if ($undangan) {
					$val_undangan   	= '';
					foreach ($undangan as $row_bukti) {
						$val_undangan .= base_url().'uploads/lampiran/'.$row_bukti->file_pendukung."\n\n";
					}
				} else {
					$val_undangan   	= '-';
				}

				if ($narsum) {
					$val_narsum   	= '';
					foreach ($narsum as $row_bukti) {
						$val_narsum .= base_url().'uploads/lampiran/'.$row_bukti->file_pendukung."\n\n";
					}
				} else {
					$val_narsum   	= '-';
				}

				if ($daftarhadir) {
					$val_daftarhadir   	= '';
					foreach ($daftarhadir as $row_bukti) {
						$val_daftarhadir .= base_url().'uploads/lampiran/'.$row_bukti->file_pendukung."\n\n";
					}
				} else {
					$val_daftarhadir   	= '-';
				}

				if ($pendukung) {
					$val_pendukung   	= '';
					foreach ($pendukung as $row_bukti) {
						$val_pendukung .= base_url().'uploads/lampiran/'.$row_bukti->file_pendukung."\n\n";
					}
				} else {
					$val_pendukung   	= '-';
				}

				$j = $no+3;
				$excel->getActiveSheet()->setCellValue('A'.$j,$row->nomor_st);
				$excel->getActiveSheet()->setCellValue('B'.$j,$row->judul);
				$excel->getActiveSheet()->setCellValue('C'.$j,$tanggal_pelaksanaan);
				$excel->getActiveSheet()->setCellValue('D'.$j,$row->pelaksana);
				$excel->getActiveSheet()->setCellValue('E'.$j,$val_surat_tugas);
				$excel->getActiveSheet()->setCellValue('F'.$j,$val_laporan);
				$excel->getActiveSheet()->setCellValue('G'.$j,$val_visum);
				$excel->getActiveSheet()->setCellValue('H'.$j,$val_susunan_acara);
				$excel->getActiveSheet()->setCellValue('I'.$j,$val_draft_laporan);
				$excel->getActiveSheet()->setCellValue('J'.$j,$val_notula);
				$excel->getActiveSheet()->setCellValue('K'.$j,$val_undangan);
				$excel->getActiveSheet()->setCellValue('L'.$j,$val_narsum);
				$excel->getActiveSheet()->setCellValue('M'.$j,$val_daftarhadir);
				$excel->getActiveSheet()->setCellValue('N'.$j,$val_pendukung);

				$no++;
			}
		}

		$excel->getActiveSheet()->getStyle( 'A1:N'.$j )->applyFromArray($thick);
		
		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Penugasan");
		$excel->setActiveSheetIndex(0);
		$fileName = 'Rekap Bukti Dukung Periode '.tanggal2($tanggal_awal).' s.d. '.tanggal2($tanggal_akhir).'.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	public function rekap_bukti_dukung_detail()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_bukti_dukung');
		$internal_id = base64_decode($this->uri->segment(4));
		$kategori    = base64_decode($this->uri->segment(5));

		if ($kategori == 'SURAT PENUGASAN') {
			$result = $this->audit_internal_surat_tugas_model->get_surat_tugas_detail($internal_id);
		} else if ($kategori == 'LAPORAN PENUGASAN' || $kategori == 'DRAFT LAPORAN PENUGASAN' || $kategori == 'BAHAN NARASUMBER' || $kategori == 'DAFTAR HADIR' || $kategori == 'FILE PENDUKUNG PENUGASAN') {
			$result = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($internal_id, $kategori);
		} else if ($kategori == 'VISUM') {
			$result = $this->spj_model->get_bukti_visum_pelaksana($internal_id, 'ALL', 'ALL');
		} else if ($kategori == 'SUSUNAN ACARA') {
			$result = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_ruangan($internal_id);
		}

		Template::set('result', $result);
		Template::set('internal_id', $internal_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rincian Bukti Dukung Penugasan <b>('.$kategori.')</b>');
		Template::render();
	}

	public function rekap_paket_meeting()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_paket_meeting');
		if ($this->input->post('cari'))
		{
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$pelaksana_id  = $this->input->post('pelaksana_id');
			$tipe_id       = $this->input->post('tipe_id');
			$sub_tipe_id   = $this->input->post('sub_tipe_id');
			$supplier_id   = $this->input->post('supplier_id');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
			$pelaksana_id  = 'ALL';
			$tipe_id       = 'ALL';
			$sub_tipe_id   = 'ALL';
			$supplier_id   = 'ALL';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$result = $this->spj_model->get_penugasan_paket_meeting($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id, $sub_tipe_id, $supplier_id);
		Template::set('result', $result);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_supplier['ALL'] = 'Pilih Semua';
		$query_supplier = $this->db->query("SELECT * FROM z_manajemen_supplier WHERE deleted = 0")->result();
		foreach ($query_supplier as $row) { $list_supplier[$row->id] = $row->nama_alias; }
		Template::set('list_supplier', $list_supplier);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('sub_tipe_id', $sub_tipe_id);
		Template::set('supplier_id', $supplier_id);
		Template::set('toolbar_title','Rekapitulasi Paket Meeting');
		Template::render('wide_simwas');
	}

	public function rekap_nonperjadin()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_nonperjadin');
		if ($this->input->post('cari'))
		{
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$pelaksana_id  = $this->input->post('pelaksana_id');
			$supplier_id   = $this->input->post('supplier_id');
			$jenis_belanja_sub_id = $this->input->post('jenis_belanja_sub_id');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
			$pelaksana_id  = 'ALL';
			$supplier_id   = 'ALL';
			$jenis_belanja_sub_id = 'ALL';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$result = $this->spj_model->get_penugasan_nonperjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $supplier_id, $jenis_belanja_sub_id);
		Template::set('result', $result);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_supplier['ALL'] = 'Pilih Semua';
		$query_supplier = $this->db->query("SELECT * FROM z_manajemen_supplier WHERE deleted = 0")->result();
		foreach ($query_supplier as $row) { $list_supplier[$row->id] = $row->nama_alias; }
		Template::set('list_supplier', $list_supplier);

		$list_akun['ALL'] = 'Pilih Semua';
		$query_akun = $this->db->query("SELECT * FROM z_parameter_spj_jenis_belanja_sub WHERE deleted = 0")->result();
		foreach ($query_akun as $row) { $list_akun[$row->id] = $row->akun.' - '.$row->nama; }
		Template::set('list_akun', $list_akun);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('supplier_id', $supplier_id);
		Template::set('jenis_belanja_sub_id', $jenis_belanja_sub_id);
		Template::set('toolbar_title','Rekapitulasi Non Perjadin');
		Template::render('wide_simwas');
	}

	public function rekap_nonperjadin_excel()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_nonperjadin');
		$tanggal_awal         = base64_decode($this->uri->segment(4));
		$tanggal_akhir        = base64_decode($this->uri->segment(5));
		$pelaksana_id         = base64_decode($this->uri->segment(6));
		$supplier_id          = base64_decode($this->uri->segment(7));
		$jenis_belanja_sub_id = base64_decode($this->uri->segment(8));
		$result               = $this->spj_model->get_penugasan_nonperjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $supplier_id, $jenis_belanja_sub_id);

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		$objPHPExcel = new PHPExcel();

		// Style border tipis ala rekap_perjadin_pegawai_excel
		$thick = array ();
		$thick['borders']=array();
		$thick['borders']['allborders']=array();
		$thick['borders']['allborders']['style']=PHPExcel_Style_Border::BORDER_THIN;

		$sheet = $objPHPExcel->getActiveSheet();
		$sheet->setTitle('Rekap Non Perjadin');

		// Header sesuai tabel view
		$sheet->setCellValue('A1','NO');
		$sheet->mergeCells('A1:A2');
		$sheet->getColumnDimension('A')->setWidth(5);

		$sheet->setCellValue('B1','URAIAN');
		$sheet->mergeCells('B1:B2');
		$sheet->getColumnDimension('B')->setWidth(60);

		$sheet->setCellValue('C1','NAMA PEGAWAI');
		$sheet->mergeCells('C1:C2');
		$sheet->getColumnDimension('C')->setWidth(25);

		$sheet->setCellValue('D1','SATUAN KERJA');
		$sheet->mergeCells('D1:D2');
		$sheet->getColumnDimension('D')->setWidth(30);

		$sheet->setCellValue('E1','TANGGAL KUITANSI');
		$sheet->mergeCells('E1:E2');
		$sheet->getColumnDimension('E')->setWidth(20);

		$sheet->setCellValue('F1','NAMA SUPPLIER');
		$sheet->mergeCells('F1:F2');
		$sheet->getColumnDimension('F')->setWidth(30);

		$sheet->setCellValue('G1','NAMA PPK');
		$sheet->mergeCells('G1:G2');
		$sheet->getColumnDimension('G')->setWidth(25);

		$sheet->setCellValue('H1','AKUN');
		$sheet->mergeCells('H1:H2');
		$sheet->getColumnDimension('H')->setWidth(35);

		$sheet->setCellValue('I1','NILAI TAGIHAN/REALISASI');
		$sheet->mergeCells('I1:I2');
		$sheet->getColumnDimension('I')->setWidth(25);

		$sheet->setCellValue('J1','BUKTI DUKUNG');
		$sheet->mergeCells('J1:J2');
		$sheet->getColumnDimension('J')->setWidth(20);

		// Penomoran kecil di baris 3 (opsional seperti perjadin)
		$sheet->setCellValue('A3','1');
		$sheet->setCellValue('B3','2');
		$sheet->setCellValue('C3','3');
		$sheet->setCellValue('D3','4');
		$sheet->setCellValue('E3','5');
		$sheet->setCellValue('F3','6');
		$sheet->setCellValue('G3','7');
		$sheet->setCellValue('H3','8');
		$sheet->setCellValue('I3','9');
		$sheet->setCellValue('J3','10');

		// Styling header
		$sheet->getStyle('A1:J3')->getFont()->setBold(true);
		$sheet->getStyle('A1:J3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet->getStyle('A1:J3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$sheet->getRowDimension('2')->setRowHeight(40);
		$sheet->getStyle('A1:J9999')->getAlignment()->setWrapText(true);

		$sheet->getStyle('A4:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet->getStyle('E4:E9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$sheet->getStyle('I4:I9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$sheet->getStyle('A4:J9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		// Isi data
		$no = 1;
		$j  = 3; // baris terakhir header nomor kecil
		$tnilai = 0;
		foreach ($result as $row) {
			$j = $j + 1;
			$jumlah_tagihan = $this->spj_model->get_penugasan_paket_meeting_nilai($row->id);
			$bukti_dukung   = $this->spj_model->get_penugasan_nonperjadin_lampiran($row->id, 'BUKTI NON SPJ');
			$nilai          = isset($jumlah_tagihan->nilai) ? ($jumlah_tagihan->nilai * 1) : 0;
			$tnilai        += $nilai;

			$sheet->setCellValue('A'.$j, $no++);
			$sheet->setCellValue('B'.$j, $row->uraian);
			$sheet->setCellValue('C'.$j, $row->nama_pegawai);
			$sheet->setCellValue('D'.$j, $row->pelaksana);
			$sheet->setCellValue('E'.$j, tanggal2($row->tanggal_kuitansi));
			$sheet->setCellValue('F'.$j, $row->supplier_nama_alias);
			$sheet->setCellValue('G'.$j, $row->nama_ppk);
			$sheet->setCellValue('H'.$j, ($row->kode_akun ? $row->kode_akun.' - '.$row->nama_akun : '-'));
			$sheet->setCellValue('I'.$j, $nilai);
			$sheet->setCellValue('J'.$j, ($bukti_dukung ? 'Ada' : 'Tidak Ada'));
		}

		$gt = $j + 1;
		$sheet->getStyle('A'.$gt.':J'.$gt)->getFont()->setBold(true);
		$sheet->setCellValue('A'.$gt, 'Total');
		$sheet->mergeCells('A'.$gt.':H'.$gt);
		$sheet->setCellValue('I'.$gt, $tnilai * 1);
		$sheet->setCellValue('J'.$gt, '');

		$sheet->getStyle('A1:J'.$gt)->applyFromArray($thick);

		// Output
		$fileName = 'Rekapitulasi Nonperjadin '.tanggal2($tanggal_awal).' s.d '.tanggal2($tanggal_akhir).'.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	public function rekap_honorarium_narsum()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_honorarium_narsum');
		if ($this->input->post('cari'))
		{
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$pelaksana_id  = $this->input->post('pelaksana_id');
			$tipe_id       = $this->input->post('tipe_id');
			$sub_tipe_id   = $this->input->post('sub_tipe_id');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe_id' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
			$pelaksana_id  = 'ALL';
			$tipe_id       = 'ALL';
			$sub_tipe_id   = 'ALL';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$result = $this->spj_model->get_penugasan_honorarium_narsum($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id, $sub_tipe_id);
		Template::set('result', $result);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('tipe_id', $tipe_id);
		Template::set('sub_tipe_id', $sub_tipe_id);
		Template::set('toolbar_title','Rekapitulasi Honorarium Narasumber');
		Template::render('wide_simwas');
	}

	public function rekap_kontraktual()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_kontraktual');
		if ($this->input->post('cari'))
		{
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$pelaksana_id  = $this->input->post('pelaksana_id');
		}
		else
		{
			$tanggal_awal  = date('Y-01-01');
			$tanggal_akhir = date('Y-m-t');
			$pelaksana_id  = 'ALL';
		}

		$result = $this->spj_kontraktual_model->get_list_kontraktual_spj($tanggal_awal, $tanggal_akhir, $pelaksana_id);
		Template::set('result', $result);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('toolbar_title','Rekapitulasi Kontraktual');
		Template::render('wide_simwas');
	}

	public function rekap_belanja_pegawai()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_belanja_pegawai');
		if ($this->input->post('cari'))
		{
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$pelaksana_id  = $this->input->post('pelaksana_id');
		}
		else
		{
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
			$pelaksana_id  = 'ALL';
		}

		$result = $this->spj_belanja_model->get_list_belanja_spj($tanggal_awal, $tanggal_akhir, $pelaksana_id);
		Template::set('result', $result);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('toolbar_title','Rekapitulasi Belanja Pegawai');
		Template::render('wide_simwas');
	}

	public function rekap_paket_meeting_excel()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_paket_meeting');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id 	   = base64_decode($this->uri->segment(7));
		$sub_tipe_id   = base64_decode($this->uri->segment(8));
		$supplier_id   = base64_decode($this->uri->segment(9));

		$records = $this->spj_model->get_penugasan_paket_meeting($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id, $sub_tipe_id, $supplier_id);
		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		// Settingan awal fil excel
		$excel->getProperties()->setCreator('My Notes Code')
		->setLastModifiedBy('My Notes Code')
		->setTitle("Rekap Monitoring dan Evaluasi Paket Meeting")
		->setSubject("Laporan Monev")
		->setDescription("Rekap Monitoring dan Evaluasi Paket Meeting")
		->setKeywords("Rekap Monitoring dan Evaluasi Paket Meeting");

		$excel->getActiveSheet()->setCellValue('A2','DAFTAR KEGIATAN DILUAR KANTOR PAKET MEETING/FULL BOARD/HOTEL/RESORT');
		$excel->getActiveSheet()->setCellValue('A3','TAHUN ANGGARAN '.date('Y', strtotime($tanggal_awal)));
		$excel->getActiveSheet()->setCellValue('A5','NAMA KL : Kementerian xxx');
		$excel->getActiveSheet()->setCellValue('A6','Unit Kerja setingkat Eselon I : Inspektorat Jenderal');
		$excel->getActiveSheet()->setCellValue('A7','Unit Kerja setingkat Eselon II : (Jika PPK dipisah berdasarkan Unit kerja eselon II)');
		$excel->getActiveSheet()->setCellValue('A8','Unit Kerja setingkat Eselon III : (Jika PPK dipisah berdasarkan Unit kerja eselon III)');

		$excel->getActiveSheet()->setCellValue('A11','No');
		$excel->getActiveSheet()->mergeCells('A11:A12');
		$excel->getActiveSheet()->setCellValue('B11','Nama Kegiatan');
		$excel->getActiveSheet()->mergeCells('B11:B12');
		$excel->getActiveSheet()->setCellValue('C11','Unit Organisasi');
		$excel->getActiveSheet()->mergeCells('C11:C12');
		$excel->getActiveSheet()->setCellValue('D11','Tanggal Mulai Kegiatan');
		$excel->getActiveSheet()->mergeCells('D11:D12');
		$excel->getActiveSheet()->setCellValue('E11','Tanggal Selesai Kegiatan');
		$excel->getActiveSheet()->mergeCells('E11:E12');
		$excel->getActiveSheet()->setCellValue('F11','Jumlah Peserta');
		$excel->getActiveSheet()->mergeCells('F11:F12');
		$excel->getActiveSheet()->setCellValue('G11','Jumlah Menginap');
		$excel->getActiveSheet()->mergeCells('G11:G12');
		$excel->getActiveSheet()->setCellValue('H11','Room Only');
		$excel->getActiveSheet()->mergeCells('H11:H12');
		$excel->getActiveSheet()->setCellValue('I11','Halfday');
		$excel->getActiveSheet()->mergeCells('I11:I12');
		$excel->getActiveSheet()->setCellValue('J11','Fullday');
		$excel->getActiveSheet()->mergeCells('J11:J12');
		$excel->getActiveSheet()->setCellValue('K11','Fullboard');
		$excel->getActiveSheet()->mergeCells('K11:K12');
		$excel->getActiveSheet()->setCellValue('L11','Additional');
		$excel->getActiveSheet()->mergeCells('L11:L12');
		$excel->getActiveSheet()->setCellValue('M11','Total Nilai Tagihan/Realisasi');
		$excel->getActiveSheet()->mergeCells('M11:M12');
		$excel->getActiveSheet()->setCellValue('N11','Nama Penginapan');
		$excel->getActiveSheet()->mergeCells('N11:N12');
		$excel->getActiveSheet()->setCellValue('O11','Alamat');
		$excel->getActiveSheet()->mergeCells('O11:O12');
		$excel->getActiveSheet()->setCellValue('P11','Nama PPK');
		$excel->getActiveSheet()->mergeCells('P11:P12');
		$excel->getActiveSheet()->setCellValue('Q11','Keterangan');
		$excel->getActiveSheet()->mergeCells('Q11:Q12');

		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(70);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(10);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('P')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('Q')->setWidth(20);

		$excel->getActiveSheet()->getStyle('A11:Q12')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A11:Q12')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A13:A999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A13:Q999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('A11:Q999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getStyle('A11:Q12')->getFont()->setBold(true);

		$thick = array ();
		$thick['borders']=array();
		$thick['borders']['allborders']=array();
		$thick['borders']['allborders']['style']=PHPExcel_Style_Border::BORDER_THIN ;

		$no = 1;
		foreach ($records as $row)
		{
			$jumlah_tagihan = $this->spj_model->get_penugasan_paket_meeting_nilai($row->spj_non_id);
			$jumlah_fullboard = $this->spj_model->get_penugasan_paket_meeting_fullboard($row->spj_non_id);

			$room_only  = $this->spj_model->get_penugasan_paket_meeting_summary($row->spj_non_id, 4);
			$halfday    = $this->spj_model->get_penugasan_paket_meeting_summary($row->spj_non_id, 3);
			$fullday    = $this->spj_model->get_penugasan_paket_meeting_summary($row->spj_non_id, 2);
			$fullboard  = $this->spj_model->get_penugasan_paket_meeting_summary($row->spj_non_id, 1);
			$additional = $this->spj_model->get_penugasan_paket_meeting_summary($row->spj_non_id, 5);

			$j = $no+12;
			$excel->getActiveSheet()->setCellValue('A'.$j,$no);
			$excel->getActiveSheet()->setCellValue('B'.$j,$row->judul);
			$excel->getActiveSheet()->setCellValue('C'.$j,'Inspektorat Jenderal');
			$excel->getActiveSheet()->setCellValue('D'.$j,tanggal2($row->start_date));
			$excel->getActiveSheet()->setCellValue('E'.$j,tanggal2($row->end_date));
			$excel->getActiveSheet()->setCellValue('F'.$j,$row->jumlah_peserta * 1);
			$excel->getActiveSheet()->setCellValue('G'.$j,$jumlah_fullboard->jumlah * 1);
			$excel->getActiveSheet()->setCellValue('H'.$j,$room_only->total_harga * 1);
			$excel->getActiveSheet()->setCellValue('I'.$j,$halfday->total_harga * 1);
			$excel->getActiveSheet()->setCellValue('J'.$j,$fullday->total_harga * 1);
			$excel->getActiveSheet()->setCellValue('K'.$j,$fullboard->total_harga * 1);
			$excel->getActiveSheet()->setCellValue('L'.$j,$additional->total_harga * 1);
			$excel->getActiveSheet()->setCellValue('M'.$j,$jumlah_tagihan->nilai * 1);
			$excel->getActiveSheet()->setCellValue('N'.$j,$row->nama_alias);
			$excel->getActiveSheet()->setCellValue('O'.$j,$row->alamat);
			$excel->getActiveSheet()->setCellValue('P'.$j,$row->nama_ppk);
			$excel->getActiveSheet()->setCellValue('Q'.$j,'');

			$no++;
		}

		$excel->getActiveSheet()->getStyle( 'A11:Q'.$j )->applyFromArray($thick);
		// $excel->getActiveSheet()->setCellValue('J'.($j+3),'Kuasa Pengguna Anggaran');
		// $excel->getActiveSheet()->setCellValue('J'.($j+6),'Cecep Ahmed Feisal, S.H.');
		// $excel->getActiveSheet()->setCellValue('J'.($j+7),'NIP. 196309251989031001');
		// $excel->getActiveSheet()->getStyle('J'.($j+3))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		// $excel->getActiveSheet()->getStyle('J'.($j+6))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		// $excel->getActiveSheet()->getStyle('J'.($j+7))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Paket Metting");
		$excel->setActiveSheetIndex(0);
		$fileName = 'Rekap Monitoring dan Evaluasi Paket Meeting Periode '.tanggal2($tanggal_awal).' s.d. '.tanggal2($tanggal_akhir).'.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	public function rekap_honorarium_narsum_excel()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_honorarium_narsum');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pelaksana_id  = base64_decode($this->uri->segment(6));
		$tipe_id 			 = base64_decode($this->uri->segment(7));
		$sub_tipe_id 	 = base64_decode($this->uri->segment(8));

		$records = $this->spj_model->get_penugasan_honorarium_narsum($tanggal_awal, $tanggal_akhir, $pelaksana_id, $tipe_id, $sub_tipe_id);
		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		// Settingan awal fil excel
		$excel->getProperties()->setCreator('My Notes Code')
		->setLastModifiedBy('My Notes Code')
		->setTitle("Rekap Honorarium Narasumber")
		->setSubject("Laporan Monev")
		->setDescription("Rekap Honorarium Narasumber")
		->setKeywords("Rekap Honorarium Narasumber");

		$excel->getActiveSheet()->setCellValue('A2','HONORARIUM NARASUMBER PADA INSPEKTORAT JENDERAL');
		$excel->getActiveSheet()->setCellValue('A3','KEMENTRANS PER '.tanggal2($tanggal_awal).' S.D. '.tanggal2($tanggal_akhir));
		$excel->getActiveSheet()->setCellValue('A5','Nama Satker : Inspektorat Jenderal');
		$excel->getActiveSheet()->setCellValue('A6','Nama Unit Kerja Eselon I : Inspektorat Jenderal');

		$excel->getActiveSheet()->setCellValue('A8','No');
		$excel->getActiveSheet()->mergeCells('A8:A9');
		$excel->getActiveSheet()->setCellValue('B8','Nama Kegiatan');
		$excel->getActiveSheet()->mergeCells('B8:B9');
		$excel->getActiveSheet()->setCellValue('C8','Waktu Pelaksanaan');
		$excel->getActiveSheet()->mergeCells('C8:E8');
		$excel->getActiveSheet()->setCellValue('C9','Mulai');
		$excel->getActiveSheet()->setCellValue('D9','Selesai');
		$excel->getActiveSheet()->setCellValue('E9','Pukul');
		$excel->getActiveSheet()->setCellValue('F8','Tempat Pelaksanaan');
		$excel->getActiveSheet()->mergeCells('F8:F9');
		$excel->getActiveSheet()->setCellValue('G8','Uraian Kegiatan');
		$excel->getActiveSheet()->mergeCells('G8:H9');
		$excel->getActiveSheet()->setCellValue('I8','Nama Penerima Honor');
		$excel->getActiveSheet()->mergeCells('I8:I9');
		$excel->getActiveSheet()->setCellValue('J8','Jabatan Penerima Honor');
		$excel->getActiveSheet()->mergeCells('J8:J9');
		$excel->getActiveSheet()->setCellValue('K8','Unit Kerja');
		$excel->getActiveSheet()->mergeCells('K8:K9');
		$excel->getActiveSheet()->setCellValue('L8','Jumlah Honor (Rp)');
		$excel->getActiveSheet()->mergeCells('L8:L9');
		$excel->getActiveSheet()->setCellValue('M8','PPh (Rp)');
		$excel->getActiveSheet()->mergeCells('M8:M9');
		$excel->getActiveSheet()->setCellValue('N8','Jumlah Dibayarkan (Rp)');
		$excel->getActiveSheet()->mergeCells('N8:N9');
		$excel->getActiveSheet()->setCellValue('O8','Kelengkapan Dokumen (v)');
		$excel->getActiveSheet()->mergeCells('O8:S8');
		$excel->getActiveSheet()->setCellValue('O9','Undangan');
		$excel->getActiveSheet()->setCellValue('P9','Materi');
		$excel->getActiveSheet()->setCellValue('Q9','Jadwal / Rundown');
		$excel->getActiveSheet()->setCellValue('R9','Notulensi');
		$excel->getActiveSheet()->setCellValue('S9','Daftar Hadir');

		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(60);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(13);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(13);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(60);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(30);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(40);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('R')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('S')->setWidth(15);

		$excel->getActiveSheet()->getStyle('A8:AA9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A8:AA9')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A8:AA9999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getStyle('A10:AA9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$thick = array ();
		$thick['borders']=array();
		$thick['borders']['allborders']=array();
		$thick['borders']['allborders']['style']=PHPExcel_Style_Border::BORDER_THIN;

		$tbackground = array ();
		$tbackground['fill']=array();
		$tbackground['fill']['type']=PHPExcel_Style_Fill::FILL_SOLID;
		$tbackground['fill']['color']=array();
		$tbackground['fill']['color']['rgb']='4CAF50';

		$nomor          = 1;
		$nomor_penerima = 1;
		$jnomor         = 1;
		$internal_id    = '';
		$bulan_pemisah  = '';
		foreach ($records as $row)
		{
			$j 								 = $jnomor+9;
			$bulan 						 = date('m', strtotime($row->start_date));
			$jumlah_honor      = $row->tarif_total * 1;
			$jumlah_pph        = $row->tarif_pph * 1;
			$jumlah_dibayarkan = $jumlah_honor - $jumlah_pph;

			if ($bulan_pemisah != $bulan)
			{
				if ($nomor == 1)
				{
					$show_pemisah = false;
				}
				else
				{
					$show_pemisah = true;
				}
			}
			else
			{
				$show_pemisah = false;
			}

			if ($row->start_time != '')
			{
				$waktu_mulai   = date('H:i', strtotime($row->start_time));
				$waktu_selesai = date('H:i', strtotime($row->end_time));
			}
			else
			{
				$waktu_mulai   = date('H:i', strtotime('09:00:00'));
				$waktu_selesai = date('H:i', strtotime('+7 hours', strtotime($row->start_date.' 09:00:00')));
			}

			if ($internal_id != $row->internal_id)
			{
				$no              = $nomor;
				$nomor_penerima  = 1;
				$nama_kegiatan   = $row->judul;
				$uraian_kegiatan = $row->uraian;
				$tanggal_mulai   = date('d/m/Y', strtotime($row->start_date));
				$tanggal_selesai = date('d/m/Y', strtotime($row->end_date));
				$tanggal_pukul   = $waktu_mulai.' - '.$waktu_selesai;
				$tempat_kegiatan = $row->lokasi_detail;
			}
			else
			{
				$no              = '';
				$nomor_penerima++;
				$nama_kegiatan   = '';
				$uraian_kegiatan = '';
				$tanggal_mulai   = '';
				$tanggal_selesai = '';
				$tanggal_pukul   = '';
				$tempat_kegiatan = '';
			}

			if ($show_pemisah == true)
			{
				$excel->getActiveSheet()->setCellValue('A'.$j,'');
				$excel->getActiveSheet()->mergeCells('A'.$j.':S'.$j);
				$excel->getActiveSheet()->getStyle( 'A'.$j.':S'.$j )->applyFromArray($tbackground);
				$jnomor++;
				$j = $jnomor+9;
			}

			$excel->getActiveSheet()->setCellValue('A'.$j,$no);
			$excel->getActiveSheet()->setCellValue('B'.$j,$nama_kegiatan);
			$excel->getActiveSheet()->setCellValue('C'.$j,$tanggal_mulai);
			$excel->getActiveSheet()->setCellValue('D'.$j,$tanggal_selesai);
			$excel->getActiveSheet()->setCellValue('E'.$j,$tanggal_pukul);
			$excel->getActiveSheet()->setCellValue('F'.$j,$tempat_kegiatan);
			$excel->getActiveSheet()->setCellValue('G'.$j,$uraian_kegiatan);
			$excel->getActiveSheet()->setCellValue('H'.$j,$nomor_penerima);
			$excel->getActiveSheet()->setCellValue('I'.$j,$row->nama);
			$excel->getActiveSheet()->setCellValue('J'.$j,$row->jabatan);
			$excel->getActiveSheet()->setCellValue('K'.$j,$row->instansi);
			$excel->getActiveSheet()->setCellValue('L'.$j,$jumlah_honor);
			$excel->getActiveSheet()->setCellValue('M'.$j,$jumlah_pph);
			$excel->getActiveSheet()->setCellValue('N'.$j,$jumlah_dibayarkan);
			$excel->getActiveSheet()->setCellValue('O'.$j,'');
			$excel->getActiveSheet()->setCellValue('P'.$j,'');
			$excel->getActiveSheet()->setCellValue('Q'.$j,'');
			$excel->getActiveSheet()->setCellValue('R'.$j,'');
			$excel->getActiveSheet()->setCellValue('S'.$j,'');

			if ($internal_id != $row->internal_id)
			{
				$nomor++;
			}

			$internal_id    = $row->internal_id;
			$bulan_pemisah  = $bulan;
			$jnomor++;
		}

		$excel->getActiveSheet()->getStyle('A10:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('C10:E9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('H10:H9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A8:S'.$j)->applyFromArray($thick);

		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("On Board");
		$excel->setActiveSheetIndex(0);
		$fileName = 'Rekap Honorarium Narasumber Periode '.tanggal2($tanggal_awal).' s.d. '.tanggal2($tanggal_akhir).'.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	public function rekap_supplier()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_supplier');
		$tanggal_awal  = date('Y-01-01');
		$tanggal_akhir = date('Y-m-t');
		$kategori      = 'ALL';
		$supplier_id   = 'ALL';

		$list_kategori = array(
			'ALL' => 'Pilih Semua', 
			'1'   => 'Non Perjadin', 
			'2'   => 'Paket Meeting', 
		);
		Template::set('list_kategori', $list_kategori);

		$list_supplier['ALL'] = 'Pilih Semua';
		$query_supplier = $this->db->query("SELECT * FROM z_manajemen_supplier WHERE deleted = 0")->result();
		foreach ($query_supplier as $row) { $list_supplier[$row->id] = $row->nama_alias; }
		Template::set('list_supplier', $list_supplier);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori', $kategori);
		Template::set('supplier_id', $supplier_id);
		Template::set('toolbar_title','Rekapitulasi Supplier');
		Template::render();
	}

	public function rekap_supplier_summary()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_supplier');
		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');
		$kategori      = $this->input->post('kategori');
		$supplier_id   = $this->input->post('supplier_id');

		$result = $this->spj_model->get_summary_supplier($tanggal_awal, $tanggal_akhir, $kategori, $supplier_id);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori', $kategori);
		Template::set('supplier_id', $supplier_id);
		Template::set('toolbar_title','Rekapitulasi Supplier');
		Template::render();
	}

	public function rekap_supplier_detail()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_supplier');
		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');
		$kategori      = $this->input->post('kategori');
		$supplier_id   = $this->input->post('supplier_id');

		$result = $this->spj_model->get_summary_supplier_detail($tanggal_awal, $tanggal_akhir, $kategori, $supplier_id);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori', $kategori);
		Template::set('supplier_id', $supplier_id);
		Template::set('toolbar_title','Rekapitulasi Supplier');
		Template::render();
	}

	public function rekap_status()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  = date('Y-m-01');
		$tanggal_akhir = date('Y-m-t');
		$pelaksana_id  		 = 'ALL';
		$pelaksana_bidang_id = 'ALL';

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_pelaksana_bidang['ALL'] = 'Pilih Semua';
		$query_pelaksana_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana_bidang as $row) { $list_pelaksana_bidang[$row->id] = $row->nama; }
		Template::set('list_pelaksana_bidang', $list_pelaksana_bidang);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('toolbar_title','Rekapitulasi Jumlah Pengajuan Pertanggung Jawaban Keuangan');
		Template::render('wide_simwas');
	}

	public function rekap_status_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');

		// Belum Terbit SPD
		$perjadin_belum_terbit_spd = $this->laporan_model->get_summary_belum_buat_spj($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '0');
		$perjadin_belum_terbit_spd_total = array(
			'total_pengajuan' => $perjadin_belum_terbit_spd->total_pengajuan,
			'total_nominal'   => $perjadin_belum_terbit_spd->total_nominal,
		);
		Template::set('perjadin_belum_terbit_spd', $perjadin_belum_terbit_spd);
		Template::set('perjadin_belum_terbit_spd_total', $perjadin_belum_terbit_spd_total);

		// Belum Buat SPJ
		$perjadin_belum_buat_spj = $this->laporan_model->get_summary_belum_buat_spj($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '1');
		$perjadin_belum_buat_spj_total = array(
			'total_pengajuan' => $perjadin_belum_buat_spj->total_pengajuan,
			'total_nominal'   => $perjadin_belum_buat_spj->total_nominal,
		);
		Template::set('perjadin_belum_buat_spj', $perjadin_belum_buat_spj);
		Template::set('perjadin_belum_buat_spj_total', $perjadin_belum_buat_spj_total);

		// Perjadin
		$perjadin_belum_diajukan = $this->laporan_model->get_summary_perjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '0');
		$perjadin_menunggu_ppk = $this->laporan_model->get_summary_perjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '1');
		$perjadin_dikembalikan_ppk = $this->laporan_model->get_summary_perjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '4');
		$perjadin_diterima_ppk = $this->laporan_model->get_summary_perjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '2');
		$perjadin_menunggu_bendahara = $this->laporan_model->get_summary_perjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '3');
		$perjadin_dikembalikan_bendahara = $this->laporan_model->get_summary_perjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '7');
		$perjadin_diproses_bendahara = $this->laporan_model->get_summary_perjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '5');
		$perjadin_dibayar_bendahara = $this->laporan_model->get_summary_perjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '6');
		$perjadin_spp = $this->laporan_model->get_summary_pembayaran_perjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp');
		$perjadin_spm = $this->laporan_model->get_summary_pembayaran_perjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm');
		$perjadin_total = array(
			'total_pengajuan' => $perjadin_belum_diajukan->total_pengajuan + $perjadin_menunggu_ppk->total_pengajuan + $perjadin_dikembalikan_ppk->total_pengajuan + $perjadin_diterima_ppk->total_pengajuan + $perjadin_menunggu_bendahara->total_pengajuan + $perjadin_dikembalikan_bendahara->total_pengajuan + $perjadin_diproses_bendahara->total_pengajuan + $perjadin_dibayar_bendahara->total_pengajuan + $perjadin_spp->total_pengajuan + $perjadin_spm->total_pengajuan,
			'total_nominal'   => $perjadin_belum_diajukan->total_nominal + $perjadin_menunggu_ppk->total_nominal + $perjadin_dikembalikan_ppk->total_nominal + $perjadin_diterima_ppk->total_nominal + $perjadin_menunggu_bendahara->total_nominal + $perjadin_dikembalikan_bendahara->total_nominal + $perjadin_diproses_bendahara->total_nominal + $perjadin_dibayar_bendahara->total_nominal + $perjadin_spp->total_nominal + $perjadin_spm->total_nominal,
		);
		Template::set('perjadin_belum_diajukan', $perjadin_belum_diajukan);
		Template::set('perjadin_menunggu_ppk', $perjadin_menunggu_ppk);
		Template::set('perjadin_dikembalikan_ppk', $perjadin_dikembalikan_ppk);
		Template::set('perjadin_diterima_ppk', $perjadin_diterima_ppk);
		Template::set('perjadin_menunggu_bendahara', $perjadin_menunggu_bendahara);
		Template::set('perjadin_dikembalikan_bendahara', $perjadin_dikembalikan_bendahara);
		Template::set('perjadin_diproses_bendahara', $perjadin_diproses_bendahara);
		Template::set('perjadin_dibayar_bendahara', $perjadin_dibayar_bendahara);
		Template::set('perjadin_spp', $perjadin_spp);
		Template::set('perjadin_spm', $perjadin_spm);
		Template::set('perjadin_total', $perjadin_total);

		// Paket Meeting
		$paket_meeting_belum_diajukan = $this->laporan_model->get_summary_paket_meeting_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '0');
		$paket_meeting_menunggu_ppk = $this->laporan_model->get_summary_paket_meeting_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '1');
		$paket_meeting_dikembalikan_ppk = $this->laporan_model->get_summary_paket_meeting_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '4');
		$paket_meeting_diterima_ppk = $this->laporan_model->get_summary_paket_meeting_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '2');
		$paket_meeting_menunggu_bendahara = $this->laporan_model->get_summary_paket_meeting_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '3');
		$paket_meeting_dikembalikan_bendahara = $this->laporan_model->get_summary_paket_meeting_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '7');
		$paket_meeting_diproses_bendahara = $this->laporan_model->get_summary_paket_meeting_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '5');
		$paket_meeting_dibayar_bendahara = $this->laporan_model->get_summary_paket_meeting_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '6');
		$paket_meeting_spp = $this->laporan_model->get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp');
		$paket_meeting_spm = $this->laporan_model->get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm');
		$paket_meeting_total = array(
			'total_pengajuan' => $paket_meeting_belum_diajukan->total_pengajuan + $paket_meeting_menunggu_ppk->total_pengajuan + $paket_meeting_dikembalikan_ppk->total_pengajuan + $paket_meeting_diterima_ppk->total_pengajuan + $paket_meeting_menunggu_bendahara->total_pengajuan + $paket_meeting_dikembalikan_bendahara->total_pengajuan + $paket_meeting_diproses_bendahara->total_pengajuan + $paket_meeting_dibayar_bendahara->total_pengajuan + $paket_meeting_spp->total_pengajuan + $paket_meeting_spm->total_pengajuan,
			'total_nominal'   => $paket_meeting_belum_diajukan->total_nominal + $paket_meeting_menunggu_ppk->total_nominal + $paket_meeting_dikembalikan_ppk->total_nominal + $paket_meeting_diterima_ppk->total_nominal + $paket_meeting_menunggu_bendahara->total_nominal + $paket_meeting_dikembalikan_bendahara->total_nominal + $paket_meeting_diproses_bendahara->total_nominal + $paket_meeting_dibayar_bendahara->total_nominal + $paket_meeting_spp->total_nominal + $paket_meeting_spm->total_nominal,
		);
		Template::set('paket_meeting_belum_diajukan', $paket_meeting_belum_diajukan);
		Template::set('paket_meeting_menunggu_ppk', $paket_meeting_menunggu_ppk);
		Template::set('paket_meeting_dikembalikan_ppk', $paket_meeting_dikembalikan_ppk);
		Template::set('paket_meeting_diterima_ppk', $paket_meeting_diterima_ppk);
		Template::set('paket_meeting_menunggu_bendahara', $paket_meeting_menunggu_bendahara);
		Template::set('paket_meeting_dikembalikan_bendahara', $paket_meeting_dikembalikan_bendahara);
		Template::set('paket_meeting_diproses_bendahara', $paket_meeting_diproses_bendahara);
		Template::set('paket_meeting_dibayar_bendahara', $paket_meeting_dibayar_bendahara);
		Template::set('paket_meeting_spp', $paket_meeting_spp);
		Template::set('paket_meeting_spm', $paket_meeting_spm);
		Template::set('paket_meeting_total', $paket_meeting_total);

		// Narsum
		$narsum_belum_diajukan = $this->laporan_model->get_summary_narsum_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '0');
		$narsum_menunggu_ppk = $this->laporan_model->get_summary_narsum_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '1');
		$narsum_dikembalikan_ppk = $this->laporan_model->get_summary_narsum_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '4');
		$narsum_diterima_ppk = $this->laporan_model->get_summary_narsum_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '2');
		$narsum_menunggu_bendahara = $this->laporan_model->get_summary_narsum_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '3');
		$narsum_dikembalikan_bendahara = $this->laporan_model->get_summary_narsum_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '7');
		$narsum_diproses_bendahara = $this->laporan_model->get_summary_narsum_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '5');
		$narsum_dibayar_bendahara = $this->laporan_model->get_summary_narsum_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '6');
		$narsum_spp = $this->laporan_model->get_summary_pembayaran_narsum($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp');
		$narsum_spm = $this->laporan_model->get_summary_pembayaran_narsum($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm');
		$narsum_total = array(
			'total_pengajuan' => $narsum_belum_diajukan->total_pengajuan + $narsum_menunggu_ppk->total_pengajuan + $narsum_dikembalikan_ppk->total_pengajuan + $narsum_diterima_ppk->total_pengajuan + $narsum_menunggu_bendahara->total_pengajuan + $narsum_dikembalikan_bendahara->total_pengajuan + $narsum_diproses_bendahara->total_pengajuan + $narsum_dibayar_bendahara->total_pengajuan + $narsum_spp->total_pengajuan + $narsum_spm->total_pengajuan,
			'total_nominal'   => $narsum_belum_diajukan->total_nominal + $narsum_menunggu_ppk->total_nominal + $narsum_dikembalikan_ppk->total_nominal + $narsum_diterima_ppk->total_nominal + $narsum_menunggu_bendahara->total_nominal + $narsum_dikembalikan_bendahara->total_nominal + $narsum_diproses_bendahara->total_nominal + $narsum_dibayar_bendahara->total_nominal + $narsum_spp->total_nominal + $narsum_spm->total_nominal,
		);
		Template::set('narsum_belum_diajukan', $narsum_belum_diajukan);
		Template::set('narsum_menunggu_ppk', $narsum_menunggu_ppk);
		Template::set('narsum_dikembalikan_ppk', $narsum_dikembalikan_ppk);
		Template::set('narsum_diterima_ppk', $narsum_diterima_ppk);
		Template::set('narsum_menunggu_bendahara', $narsum_menunggu_bendahara);
		Template::set('narsum_dikembalikan_bendahara', $narsum_dikembalikan_bendahara);
		Template::set('narsum_diproses_bendahara', $narsum_diproses_bendahara);
		Template::set('narsum_dibayar_bendahara', $narsum_dibayar_bendahara);
		Template::set('narsum_spp', $narsum_spp);
		Template::set('narsum_spm', $narsum_spm);
		Template::set('narsum_total', $narsum_total);

		// Non Perjadin
		$nonperjadin_belum_diajukan = $this->laporan_model->get_summary_nonperjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '0');
		$nonperjadin_menunggu_ppk = $this->laporan_model->get_summary_nonperjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '1');
		$nonperjadin_dikembalikan_ppk = $this->laporan_model->get_summary_nonperjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '4');
		$nonperjadin_diterima_ppk = $this->laporan_model->get_summary_nonperjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '2');
		$nonperjadin_menunggu_bendahara = $this->laporan_model->get_summary_nonperjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '3');
		$nonperjadin_dikembalikan_bendahara = $this->laporan_model->get_summary_nonperjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '7');
		$nonperjadin_diproses_bendahara = $this->laporan_model->get_summary_nonperjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '5');
		$nonperjadin_dibayar_bendahara = $this->laporan_model->get_summary_nonperjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '6');
		$nonperjadin_spp = $this->laporan_model->get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp');
		$nonperjadin_spm = $this->laporan_model->get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm');
		$nonperjadin_total = array(
			'total_pengajuan' => $nonperjadin_belum_diajukan->total_pengajuan + $nonperjadin_menunggu_ppk->total_pengajuan + $nonperjadin_dikembalikan_ppk->total_pengajuan + $nonperjadin_diterima_ppk->total_pengajuan + $nonperjadin_menunggu_bendahara->total_pengajuan + $nonperjadin_dikembalikan_bendahara->total_pengajuan + $nonperjadin_diproses_bendahara->total_pengajuan + $nonperjadin_dibayar_bendahara->total_pengajuan + $nonperjadin_spp->total_pengajuan + $nonperjadin_spm->total_pengajuan,
			'total_nominal'   => $nonperjadin_belum_diajukan->total_nominal + $nonperjadin_menunggu_ppk->total_nominal + $nonperjadin_dikembalikan_ppk->total_nominal + $nonperjadin_diterima_ppk->total_nominal + $nonperjadin_menunggu_bendahara->total_nominal + $nonperjadin_dikembalikan_bendahara->total_nominal + $nonperjadin_diproses_bendahara->total_nominal + $nonperjadin_dibayar_bendahara->total_nominal + $nonperjadin_spp->total_nominal + $nonperjadin_spm->total_nominal,
		);
		Template::set('nonperjadin_belum_diajukan', $nonperjadin_belum_diajukan);
		Template::set('nonperjadin_menunggu_ppk', $nonperjadin_menunggu_ppk);
		Template::set('nonperjadin_dikembalikan_ppk', $nonperjadin_dikembalikan_ppk);
		Template::set('nonperjadin_diterima_ppk', $nonperjadin_diterima_ppk);
		Template::set('nonperjadin_menunggu_bendahara', $nonperjadin_menunggu_bendahara);
		Template::set('nonperjadin_dikembalikan_bendahara', $nonperjadin_dikembalikan_bendahara);
		Template::set('nonperjadin_diproses_bendahara', $nonperjadin_diproses_bendahara);
		Template::set('nonperjadin_dibayar_bendahara', $nonperjadin_dibayar_bendahara);
		Template::set('nonperjadin_spp', $nonperjadin_spp);
		Template::set('nonperjadin_spm', $nonperjadin_spm);
		Template::set('nonperjadin_total', $nonperjadin_total);

		// Belanja Pegawai
		$belanja_pegawai_belum_diajukan = $this->laporan_model->get_summary_belanja_pegawai_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '0');
		$belanja_pegawai_menunggu_ppk = $this->laporan_model->get_summary_belanja_pegawai_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '1');
		$belanja_pegawai_dikembalikan_ppk = $this->laporan_model->get_summary_belanja_pegawai_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '4');
		$belanja_pegawai_diterima_ppk = $this->laporan_model->get_summary_belanja_pegawai_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '2');
		$belanja_pegawai_menunggu_bendahara = $this->laporan_model->get_summary_belanja_pegawai_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '3');
		$belanja_pegawai_dikembalikan_bendahara = $this->laporan_model->get_summary_belanja_pegawai_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '7');
		$belanja_pegawai_diproses_bendahara = $this->laporan_model->get_summary_belanja_pegawai_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '5');
		$belanja_pegawai_dibayar_bendahara = $this->laporan_model->get_summary_belanja_pegawai_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '6');
		$belanja_pegawai_spp = $this->laporan_model->get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp');
		$belanja_pegawai_spm = $this->laporan_model->get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm');
		$belanja_pegawai_total = array(
			'total_pengajuan' => $belanja_pegawai_belum_diajukan->total_pengajuan + $belanja_pegawai_menunggu_ppk->total_pengajuan + $belanja_pegawai_dikembalikan_ppk->total_pengajuan + $belanja_pegawai_diterima_ppk->total_pengajuan + $belanja_pegawai_menunggu_bendahara->total_pengajuan + $belanja_pegawai_dikembalikan_bendahara->total_pengajuan + $belanja_pegawai_diproses_bendahara->total_pengajuan + $belanja_pegawai_dibayar_bendahara->total_pengajuan + $belanja_pegawai_spp->total_pengajuan + $belanja_pegawai_spm->total_pengajuan,
			'total_nominal'   => $belanja_pegawai_belum_diajukan->total_nominal + $belanja_pegawai_menunggu_ppk->total_nominal + $belanja_pegawai_dikembalikan_ppk->total_nominal + $belanja_pegawai_diterima_ppk->total_nominal + $belanja_pegawai_menunggu_bendahara->total_nominal + $belanja_pegawai_dikembalikan_bendahara->total_nominal + $belanja_pegawai_diproses_bendahara->total_nominal + $belanja_pegawai_dibayar_bendahara->total_nominal + $belanja_pegawai_spp->total_nominal + $belanja_pegawai_spm->total_nominal,
		);
		Template::set('belanja_pegawai_belum_diajukan', $belanja_pegawai_belum_diajukan);
		Template::set('belanja_pegawai_menunggu_ppk', $belanja_pegawai_menunggu_ppk);
		Template::set('belanja_pegawai_dikembalikan_ppk', $belanja_pegawai_dikembalikan_ppk);
		Template::set('belanja_pegawai_diterima_ppk', $belanja_pegawai_diterima_ppk);
		Template::set('belanja_pegawai_menunggu_bendahara', $belanja_pegawai_menunggu_bendahara);
		Template::set('belanja_pegawai_dikembalikan_bendahara', $belanja_pegawai_dikembalikan_bendahara);
		Template::set('belanja_pegawai_diproses_bendahara', $belanja_pegawai_diproses_bendahara);
		Template::set('belanja_pegawai_dibayar_bendahara', $belanja_pegawai_dibayar_bendahara);
		Template::set('belanja_pegawai_spp', $belanja_pegawai_spp);
		Template::set('belanja_pegawai_spm', $belanja_pegawai_spm);
		Template::set('belanja_pegawai_total', $belanja_pegawai_total);

		// Kontraktual
		$kontraktual_dibayar_bendahara = $this->laporan_model->get_summary_kontraktual_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'ALL');
		$kontraktual_spp = $this->laporan_model->get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp');
		$kontraktual_spm = $this->laporan_model->get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm');
		$kontraktual_total = array(
			'total_pengajuan' => $kontraktual_dibayar_bendahara->total_pengajuan + $kontraktual_spp->total_pengajuan + $kontraktual_spm->total_pengajuan,
			'total_nominal'   => $kontraktual_dibayar_bendahara->total_nominal + $kontraktual_spp->total_nominal + $kontraktual_spm->total_nominal,
		);
		Template::set('kontraktual_dibayar_bendahara', $kontraktual_dibayar_bendahara);
		Template::set('kontraktual_spp', $kontraktual_spp);
		Template::set('kontraktual_spm', $kontraktual_spm);
		Template::set('kontraktual_total', $kontraktual_total);

		// Surat Keputusan
		$sk_belum_diajukan = $this->laporan_model->get_summary_sk_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '0');
		$sk_menunggu_ppk = $this->laporan_model->get_summary_sk_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '1');
		$sk_dikembalikan_ppk = $this->laporan_model->get_summary_sk_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '4');
		$sk_diterima_ppk = $this->laporan_model->get_summary_sk_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '2');
		$sk_menunggu_bendahara = $this->laporan_model->get_summary_sk_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '3');
		$sk_dikembalikan_bendahara = $this->laporan_model->get_summary_sk_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '7');
		$sk_diproses_bendahara = $this->laporan_model->get_summary_sk_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '5');
		$sk_dibayar_bendahara = $this->laporan_model->get_summary_sk_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, '6');
		$sk_spp = $this->laporan_model->get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp');
		$sk_spm = $this->laporan_model->get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm');
		$sk_total = array(
			'total_pengajuan' => $sk_belum_diajukan->total_pengajuan + $sk_menunggu_ppk->total_pengajuan + $sk_dikembalikan_ppk->total_pengajuan + $sk_diterima_ppk->total_pengajuan + $sk_menunggu_bendahara->total_pengajuan + $sk_dikembalikan_bendahara->total_pengajuan + $sk_diproses_bendahara->total_pengajuan + $sk_dibayar_bendahara->total_pengajuan + $sk_spp->total_pengajuan + $sk_spm->total_pengajuan,
			'total_nominal'   => $sk_belum_diajukan->total_nominal + $sk_menunggu_ppk->total_nominal + $sk_dikembalikan_ppk->total_nominal + $sk_diterima_ppk->total_nominal + $sk_menunggu_bendahara->total_nominal + $sk_dikembalikan_bendahara->total_nominal + $sk_diproses_bendahara->total_nominal + $sk_dibayar_bendahara->total_nominal + $sk_spp->total_nominal + $sk_spm->total_nominal,
		);
		Template::set('sk_belum_diajukan', $sk_belum_diajukan);
		Template::set('sk_menunggu_ppk', $sk_menunggu_ppk);
		Template::set('sk_dikembalikan_ppk', $sk_dikembalikan_ppk);
		Template::set('sk_diterima_ppk', $sk_diterima_ppk);
		Template::set('sk_menunggu_bendahara', $sk_menunggu_bendahara);
		Template::set('sk_dikembalikan_bendahara', $sk_dikembalikan_bendahara);
		Template::set('sk_diproses_bendahara', $sk_diproses_bendahara);
		Template::set('sk_dibayar_bendahara', $sk_dibayar_bendahara);
		Template::set('sk_spp', $sk_spp);
		Template::set('sk_spm', $sk_spm);
		Template::set('sk_total', $sk_total);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::render();
	}

	public function rekap_status_belum_buat_spj_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');

		$result = $this->laporan_model->get_summary_belum_buat_spj($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status)->details;
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Rekapitulasi Penugasan Pegawai');
		Template::render();
	}
	
	public function rekap_status_perjadin_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');

		$result = $this->laporan_model->get_summary_perjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status)->details;
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Rekapitulasi Perjalanan Dinas Pegawai');
		Template::render();
	}

	public function rekap_status_perjadin_pembayaran_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');
		$kategori 			 = $this->input->post('kategori');

		if ($kategori == 'spp') {
			$result = $this->laporan_model->get_summary_pembayaran_perjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp')->details;
		} else {
			$result = $this->laporan_model->get_summary_pembayaran_perjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm')->details;
		}
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rekapitulasi Perjalanan Dinas Pegawai');
		Template::set_view('laporan/rekap_status_perjadin_content');
		Template::render();
	}

	public function rekap_status_paket_meeting_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');

		$result = $this->laporan_model->get_summary_paket_meeting_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status)->details;
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Rekapitulasi Paket Meeting');
		Template::render();
	}

	public function rekap_status_paket_meeting_pembayaran_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');
		$kategori 			 = $this->input->post('kategori');

		if ($kategori == 'spp') {
			$result = $this->laporan_model->get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp')->details;
		} else {
			$result = $this->laporan_model->get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm')->details;
		}
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rekapitulasi Paket Meeting');
		Template::set_view('laporan/rekap_status_paket_meeting_content');
		Template::render();
	}

	public function rekap_status_narsum_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');

		$result = $this->laporan_model->get_summary_narsum_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status)->details;
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Rekapitulasi Honorarium Narasumber');
		Template::render();
	}

	public function rekap_status_narsum_pembayaran_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');
		$kategori 			 = $this->input->post('kategori');

		if ($kategori == 'spp') {
			$result = $this->laporan_model->get_summary_pembayaran_narsum($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp')->details;
		} else {
			$result = $this->laporan_model->get_summary_pembayaran_narsum($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm')->details;
		}
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rekapitulasi Honorarium Narasumber');
		Template::set_view('laporan/rekap_status_narsum_content');
		Template::render();
	}

	public function rekap_status_nonperjadin_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');

		$result = $this->laporan_model->get_summary_nonperjadin_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status)->details;
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Rekapitulasi Non Perjalanan Dinas');
		Template::render();
	}

	public function rekap_status_nonperjadin_pembayaran_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');
		$kategori 			 = $this->input->post('kategori');

		if ($kategori == 'spp') {
			$result = $this->laporan_model->get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp')->details;
		} else {
			$result = $this->laporan_model->get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm')->details;
		}
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rekapitulasi Non Perjalanan Dinas');
		Template::set_view('laporan/rekap_status_nonperjadin_content');
		Template::render();
	}

	public function rekap_status_belanja_pegawai_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');

		$result = $this->laporan_model->get_summary_belanja_pegawai_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status)->details;
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Rekapitulasi Belanja Pegawai');
		Template::render();
	}

	public function rekap_status_belanja_pegawai_pembayaran_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');
		$kategori 			 = $this->input->post('kategori');

		if ($kategori == 'spp') {
			$result = $this->laporan_model->get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp')->details;
		} else {
			$result = $this->laporan_model->get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm')->details;
		}
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rekapitulasi Belanja Pegawai');
		Template::set_view('laporan/rekap_status_belanja_pegawai_content');
		Template::render();
	}

	public function rekap_status_kontraktual_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');

		$result = $this->laporan_model->get_summary_kontraktual_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'ALL')->details;
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Rekapitulasi Kontraktual');
		Template::render();
	}

	public function rekap_status_kontraktual_pembayaran_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');
		$kategori 			 = $this->input->post('kategori');

		if ($kategori == 'spp') {
			$result = $this->laporan_model->get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp')->details;
		} else {
			$result = $this->laporan_model->get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm')->details;
		}
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rekapitulasi Kontraktual');
		Template::set_view('laporan/rekap_status_kontraktual_content');
		Template::render();
	}

	public function rekap_status_sk_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');

		$result = $this->laporan_model->get_summary_sk_status($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $status)->details;
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Rekapitulasi SK');
		Template::render();
	}

	public function rekap_status_sk_pembayaran_content()
	{
		$this->auth->restrict('Espj.Laporan.Rekap_status');
		$tanggal_awal  		 = $this->input->post('tanggal_awal');
		$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
		$pelaksana_id   	 = $this->input->post('pelaksana_id');
		$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
		$status 			 = $this->input->post('status');
		$kategori 			 = $this->input->post('kategori');

		if ($kategori == 'spp') {
			$result = $this->laporan_model->get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spp')->details;
		} else {
			$result = $this->laporan_model->get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'z_spm')->details;
		}
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('status', $status);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rekapitulasi SK');
		Template::set_view('laporan/rekap_status_sk_content');
		Template::render();
	}
}
