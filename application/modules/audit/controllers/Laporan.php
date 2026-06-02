<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan extends Cms_Controller {

	var $module_path = '/audit';
	var $controller_path = '/laporan';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit_internal_model', null, true);
		$this->load->model('audit_internal_plan_model', null, true);
		$this->load->model('audit_internal_plan_auditor_model', null, true);
		$this->load->model('audit_internal_plan_submission_model', null, true);
		$this->load->model('audit_internal_surat_tugas_model', null, true);
	}

	public function index()
	{
		$this->perencanaan();
	}

	public function perencanaan()
	{
		$this->auth->restrict('Audit.Laporan.Perencanaan');
		if ($this->input->post('cari'))
		{
			$pelaksana_id 		 = $this->input->post('pelaksana_id');
			$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
			$jenis 				 = $this->input->post('jenis');
			$tahun 		 		 = $this->input->post('tahun');
			$kategori   		 = $this->input->post('kategori');
			$status   			 = $this->input->post('status');

		}
		else
		{
			$pelaksana_id 		 = 'ALL';
			$pelaksana_bidang_id = 'ALL';
			$jenis 				 = 'ALL';
			$tahun 		 		 = date('Y');
			$kategori   		 = 'ALL';
			$status   		     = 'ALL';
		}

		$this->db->select("a.*, b.nama as bidang", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang b","a.pelaksana_bidang_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.revisi", 0);
		$this->db->where("a.tahun", $tahun);
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.pelaksana_id", $pelaksana_id);
		}
		if ($pelaksana_bidang_id != 'ALL')
		{
			$this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
		}
		if ($jenis != 'ALL')
		{
			$this->db->where("a.tipe_id", $jenis);
		}
		else
		{
			$this->db->where("a.tipe_id !=", 0);
		}
		if ($kategori != 'ALL')
		{
			$this->db->where("a.kategori", $kategori);
		}
		if ($status != 'ALL')
		{
			$this->db->where("a.status", $status);
		}
		$this->db->order_by("a.pelaksana_id");
		$this->db->order_by("a.pelaksana_bidang_id");
		$result_pkpt = $this->db->get()->result();
		Template::set('result_pkpt', $result_pkpt);

		$list_jenis['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_jenis[$row->id] = $row->nama; }
		Template::set('list_jenis', $list_jenis);

		$list_unit_kerja['ALL'] = 'Pilih Semua';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_unit_bidang['ALL'] = 'Pilih Semua';
		$query_unit_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_bidang as $row) { $list_unit_bidang[$row->id] = $row->nama; }
		Template::set('list_unit_bidang', $list_unit_bidang);

		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pelaksana_bidang_id', $pelaksana_bidang_id);
		Template::set('jenis', $jenis);
		Template::set('tahun', $tahun);
		Template::set('status', $status);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Rekap Usulan Perencanaan TA PKPT/PKPP '.$tahun);
		Template::render('wide_simwas');
	}

	public function perencanaan_excel()
	{
		$this->auth->restrict('Audit.Laporan.Perencanaan');
		$pelaksana_id 		 = base64_decode($this->uri->segment(4));
		$pelaksana_bidang_id = base64_decode($this->uri->segment(5));
		$jenis 				 = base64_decode($this->uri->segment(6));
		$tahun 				 = base64_decode($this->uri->segment(7));
		$kategori 			 = base64_decode($this->uri->segment(8));
		$status 			 = base64_decode($this->uri->segment(9));

		$this->db->select("a.*, b.nama as pelaksana, c.nama as jenis", false);
		$this->db->from("z_audit_internal_plan a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.revisi", 0);
		$this->db->where("a.tahun", $tahun);
		if ($pelaksana_id != 'ALL')
		{
			$this->db->where("a.pelaksana_id", $pelaksana_id);
		}
		if ($pelaksana_bidang_id != 'ALL')
		{
			$this->db->where("a.pelaksana_bidang_id", $pelaksana_bidang_id);
		}
		if ($jenis != 'ALL')
		{
			$this->db->where("a.tipe_id", $jenis);
		}
		else
		{
			$this->db->where("a.tipe_id !=", 0);
		}
		if ($kategori != 'ALL')
		{
			$this->db->where("a.kategori", $kategori);
		}
		if ($status != 'ALL')
		{
			$this->db->where("a.status", $status);
		}
		$this->db->order_by("a.pelaksana_id");
		$this->db->order_by("a.pelaksana_bidang_id");
		$records = $this->db->get()->result_array();
		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
	    // Panggil class PHPExcel nya
		$excel = new PHPExcel();
	    // Settingan awal fil excel
		$excel->getProperties()->setCreator('My Notes Code')
		->setLastModifiedBy('My Notes Code')
		->setTitle("Rekap Usulan PKPT PKPP TA 2021")
		->setSubject("Laporan Penumpang")
		->setDescription("Laporan Semua Rekap Usulan PKPT PKPP TA 2021")
		->setKeywords("Rekap Usulan PKPT PKPP TA 2021");

		$excel->getActiveSheet()->setCellValue('A1','NO');
		$excel->getActiveSheet()->setCellValue('B1','INDIKATOR PK');
		$excel->getActiveSheet()->setCellValue('C1','Kejadian Risiko');
		$excel->getActiveSheet()->setCellValue('D1','Penyebab Risiko');
		$excel->getActiveSheet()->setCellValue('E1','Rencana Penanganan Risiko');
		$excel->getActiveSheet()->setCellValue('F1','Rincian Output');
		$excel->getActiveSheet()->setCellValue('G1','Indikator RO');
		$excel->getActiveSheet()->setCellValue('H1','Detail RO');
		$excel->getActiveSheet()->setCellValue('I1','Sub Detail RO');
		$excel->getActiveSheet()->setCellValue('J1','RINCIAN / TAHAPAN / BENTUK KEGIATAN (SUB KOMPONEN)');
		$excel->getActiveSheet()->setCellValue('K1','TUJUAN');
		$excel->getActiveSheet()->setCellValue('L1','JENIS KEGIATAN');
		$excel->getActiveSheet()->setCellValue('M1','PENANGGUNG JAWAB');
		$excel->getActiveSheet()->setCellValue('N1','PEMBAHAS/ PESERTA / TIM');
		$excel->getActiveSheet()->setCellValue('O1','ANGGARAN');
		$excel->getActiveSheet()->setCellValue('P1','RMP (Rencana Mulai Penugasan)');
		$excel->getActiveSheet()->setCellValue('Q1','RPL (Rencana Penerbitan Laporan)');
		$excel->getActiveSheet()->getStyle('A1:Q1')->getFont()->setBold(true);
		$jumlah_data= count($records);
		$no = 1;
		for ($i=0; $i < $jumlah_data; $i++)
		{
			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta", false);
			$this->db->from("z_audit_internal_plan_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $records[$i]['id']);
			$detail_auditor = $this->db->get()->result();
			$peserta[$i] = '';
			foreach ($detail_auditor as $row)
			{
				$peserta[$i] .= $row->posisi_peserta.':'.$row->nama_peserta."\n";
			}

			$j = $i+2;
			$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
			$excel->getActiveSheet()->getStyle('A')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('B'.$j,$records[$i]['indikator_pk']);
			$excel->getActiveSheet()->getStyle('B')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('C'.$j,$records[$i]['risiko_kejadian']);
			$excel->getActiveSheet()->getStyle('C')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('D'.$j,$records[$i]['risiko_penyebab']);
			$excel->getActiveSheet()->getStyle('D')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('E'.$j,$records[$i]['risiko_penanganan']);
			$excel->getActiveSheet()->getStyle('E')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('F'.$j,$records[$i]['rincian_output']);
			$excel->getActiveSheet()->getStyle('F')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('G'.$j,$records[$i]['indikator_ro']);
			$excel->getActiveSheet()->getStyle('G')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('H'.$j,$records[$i]['detail_ro']);
			$excel->getActiveSheet()->getStyle('H')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('I'.$j,$records[$i]['sub_detail_ro']);
			$excel->getActiveSheet()->getStyle('I')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('J'.$j,$records[$i]['rincian_tahapan']);
			$excel->getActiveSheet()->getStyle('J')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('K'.$j,$records[$i]['tujuan']);
			$excel->getActiveSheet()->getStyle('K')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('L'.$j,$records[$i]['jenis']);
			$excel->getActiveSheet()->getStyle('L')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('M'.$j,$records[$i]['pelaksana']);
			$excel->getActiveSheet()->getStyle('M')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('N'.$j,$peserta[$i]);
			$excel->getActiveSheet()->getStyle('N')->getAlignment()->setWrapText(true);
			$excel->getActiveSheet()->getStyle('N')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->getColumnDimension('N')->setWidth(50);
			$excel->getActiveSheet()->setCellValue('O'.$j,$records[$i]['anggaran_nominal'] * 1);
			$excel->getActiveSheet()->getStyle('O')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('P'.$j,tanggal($records[$i]['start_date']).' s/d '.tanggal($records[$i]['end_date']));
			$excel->getActiveSheet()->getStyle('P')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$excel->getActiveSheet()->setCellValue('Q'.$j,tanggal($records[$i]['start_date_laporan']).' s/d '.tanggal($records[$i]['end_date_laporan']));
			$excel->getActiveSheet()->getStyle('Q')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		}
		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Rekap Usulan PKPT PKPP TA 2021");
		$excel->setActiveSheetIndex(0);
		$fileName = 'Rekap Usulan PKPT/PKPP TA 2021.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	public function kegiatan_pegawai()
	{
		$this->auth->restrict('Audit.Laporan.Kegiatan_pegawai');
		$seg_tgl_awal     = base64_decode($this->uri->segment(4));
		$seg_tgl_akhir    = base64_decode($this->uri->segment(5));
		$seg_pelaksana_id = base64_decode($this->uri->segment(6));
		$seg_auditor_id   = base64_decode($this->uri->segment(7));
		$seg_tipe 		  = base64_decode($this->uri->segment(8));
		$seg_tipe_sub 	  = base64_decode($this->uri->segment(9));

		if ($this->input->post('cari'))
		{
			$unit_kerja 		 = $this->input->post('unit_kerja');
			$tanggal_awal 		 = $this->input->post('tanggal_awal');
			$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
			$auditor_id 		 = $this->input->post('auditor_id');
			$tipe          		 = $this->input->post('tipe');
			$tipe_sub      		 = $this->input->post('tipe_sub');
			$peran      		 = $this->input->post('peran');
			$pelaksana_id      	 = $this->input->post('pelaksana_id');
			$posisi_id 		 	 = $this->input->post('posisi_id');
		}
		else
		{
			if ($seg_pelaksana_id)
			{
				if ($seg_pelaksana_id != 'ALL') {
					parse_str($seg_pelaksana_id, $pelaksana_id);
				}
			}

			if ($seg_tipe)
			{
				if ($seg_tipe != 'ALL') {
					parse_str($seg_tipe, $tipe);
				}
			}

			if ($seg_tgl_awal)
			{
				$tanggal_awal = $seg_tgl_awal;
			}
			else
			{
				$tanggal_awal = date('Y-m-01');
			}
			if ($seg_tgl_akhir)
			{
				$tanggal_akhir = $seg_tgl_akhir;
			}
			else
			{
				$tanggal_akhir = date('Y-m-t');
			}
			if ($seg_auditor_id)
			{
				$auditor_id = $seg_auditor_id;
			}
			else
			{
				$this->db->select("*");
				$this->db->from("z_manajemen_auditor");
				$this->db->where("deleted",0);
				$this->db->where("users_id",$this->auth->user_id());
				$users = $this->db->get()->row();
				if ($users) {
					$auditor_id = $users->id;
				} else {
					$auditor_id = 'ALL';
				}
			}

			if ($seg_tipe_sub)
			{
				$tipe_sub = $seg_tipe_sub;
			}
			else
			{
				$tipe_sub = 'ALL';
			}

			$unit_kerja = 'ALL';
			$peran 		= 'ALL';
			$posisi_id  = 'ALL';
		}

		if(count($pelaksana_id) > 0)
		{
			$where_pelaksana_id = '(';
			for($i=0; $i<count($pelaksana_id); $i++)
			{
				if($i == count($pelaksana_id)-1)
				{
					$where_pelaksana_id .= "a.pelaksana_id = $pelaksana_id[$i] ";
				}
				else
				{
					$where_pelaksana_id .= "a.pelaksana_id = $pelaksana_id[$i] OR ";
				}
			}
			$where_pelaksana_id .= ')';
		}

		if(count($tipe) > 0)
		{
			$where_tipe = '(';
			for($i=0; $i<count($tipe); $i++)
			{
				if($i == count($tipe)-1)
				{
					$where_tipe .= "a.tipe_id = $tipe[$i] ";
				}
				else
				{
					$where_tipe .= "a.tipe_id = $tipe[$i] OR ";
				}
			}
			$where_tipe .= ')';
		}

		$this->db->select("a.*, e.nama as unit_kerja, b.auditor_id, d.nama as nama_auditor, f.nama as nama_pejabat_ttd, c.nomor as nomor_surat_tugas, g.posisi_name as peran, h.nama as tipe_penugasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.kategori = 'INTERNAL'","LEFT");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id","LEFT");
		$this->db->join("z_manajemen_auditor d","b.auditor_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditor f","c.auditor_id_ttd = f.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.pelaksana_id = e.id","LEFT");
		$this->db->join("z_parameter_pengawasan_posisi g","b.posisi_id = g.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe h","a.tipe_id = h.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		if ($unit_kerja != 'ALL')
		{
			$this->db->where("d.inspektorat_id", $unit_kerja);
		}
		if (count($pelaksana_id) > 0)
		{
			$this->db->where($where_pelaksana_id);
		}
		if (count($tipe) > 0)
		{
			$this->db->where($where_tipe);
		}
		if ($tipe_sub != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$tipe_sub);
		}
		if ($posisi_id != 'ALL')
		{
			$this->db->where("b.posisi_id",$posisi_id);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($auditor_id != 'ALL')
		{
			if ($peran != 'ALL')
			{
				$this->db->where("c.auditor_id_ttd",$auditor_id);
				$this->db->group_by("a.id");
			}
			else
			{
				$this->db->where("b.auditor_id", $auditor_id);
				$this->db->group_by("d.id");
				$this->db->group_by("a.id");
			}
		}
		else
		{
			$this->db->group_by("d.id");
			$this->db->group_by("a.id");
		}
		$this->db->order_by("d.nama");
		$this->db->order_by("a.start_date","DESC");
		$this->db->order_by("a.pelaksana_id","DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_unit_kerja['ALL'] = 'Pilih Semua';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_auditor['ALL'] = 'Pilih Semua';
		$query_tujuan = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tujuan as $row) { $list_auditor[$row->id] = $row->nama; }
		Template::set('list_auditor', $list_auditor);

		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_sub_tipe['ALL'] = 'Pilih Semua';
		$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
		Template::set('list_sub_tipe', $list_sub_tipe);

		$list_posisi['ALL'] = 'Pilih Semua';
		$query_posisi_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_posisi WHERE deleted = 0 ORDER BY posisi_sort")->result();
		foreach ($query_posisi_pengawasan as $row) { $list_posisi[$row->id] = $row->posisi_name; }
		Template::set('list_posisi', $list_posisi);

		Template::set('unit_kerja', $unit_kerja);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('auditor_id', $auditor_id);
		Template::set('tipe', $tipe);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('peran', $peran);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('posisi_id', $posisi_id);
		Template::set('toolbar_title', 'Rekap Kegiatan Pegawai Per '.tanggal($tanggal_awal).' - '.tanggal($tanggal_akhir));
		Template::render('wide_simwas');
	}

	public function kegiatan_pegawai_summary()
	{
		$this->auth->restrict('Audit.Laporan.kegiatan_pegawai_summary');
		if ($this->input->post('cari'))
		{
			$unit_kerja 		 = $this->input->post('unit_kerja');
			$tanggal_awal 		 = $this->input->post('tanggal_awal');
			$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
			$tipe          		 = $this->input->post('tipe');
			$tipe_sub      		 = $this->input->post('tipe_sub');
		}
		else
		{
			$tanggal_awal 		 = date('Y-m-01');
			$tanggal_akhir 		 = date('Y-m-t');
			$tipe_sub      		 = 'ALL';
		}

		if(count($unit_kerja) > 0)
		{
			$where_unit_kerja = '(';
			for($i=0; $i<count($unit_kerja); $i++)
			{
				if($i == count($unit_kerja)-1)
				{
					$where_unit_kerja .= "a.pelaksana_id = $unit_kerja[$i] ";
				}
				else
				{
					$where_unit_kerja .= "a.pelaksana_id = $unit_kerja[$i] OR ";
				}
			}
			$where_unit_kerja .= ')';
		}

		if(count($tipe) > 0)
		{
			$where_tipe = '(';
			for($i=0; $i<count($tipe); $i++)
			{
				if($i == count($tipe)-1)
				{
					$where_tipe .= "a.tipe_id = $tipe[$i] ";
				}
				else
				{
					$where_tipe .= "a.tipe_id = $tipe[$i] OR ";
				}
			}
			$where_tipe .= ')';
		}

		$this->db->select("COUNT(a.id) as jumlah_kegiatan, a.*, e.nama as unit_kerja, b.auditor_id, d.nama as nama_auditor, c.nomor as nomor_surat_tugas", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.kategori = 'INTERNAL'","LEFT");
		$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id","LEFT");
		$this->db->join("z_manajemen_auditor d","b.auditor_id = d.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.pelaksana_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		if (count($unit_kerja) > 0)
		{
			$this->db->where($where_unit_kerja);
		}
		if (count($tipe) > 0)
		{
			$this->db->where($where_tipe);
		}
		if ($tipe_sub != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$tipe_sub);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("d.nama");
		$this->db->order_by("a.start_date","DESC");
		$this->db->order_by("a.pelaksana_id","DESC");
		$this->db->group_by("d.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_sub_tipe['ALL'] = 'Pilih Semua';
		$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
		Template::set('list_sub_tipe', $list_sub_tipe);

		if (count($unit_kerja) > 0) {
			$unit_kerja_array = http_build_query($unit_kerja);
		} else {
			$unit_kerja_array = 'ALL';
		}
		if (count($tipe) > 0) {
			$tipe_array 	  = http_build_query($tipe);
		} else {
			$tipe_array		  = 'ALL';
		}

		Template::set('unit_kerja', $unit_kerja);
		Template::set('unit_kerja_array', $unit_kerja_array);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('tipe', $tipe);
		Template::set('tipe_array', $tipe_array);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('toolbar_title', 'Summary Kegiatan Pegawai Per '.tanggal($tanggal_awal).' - '.tanggal($tanggal_akhir));
		Template::render();
	}

	public function kegiatan_laporan()
	{
		$this->auth->restrict('Audit.Laporan.Kegiatan_laporan');
		if ($this->input->post('cari'))
		{
			$unit_kerja 		 = $this->input->post('unit_kerja');
			$tim_kerja 		     = $this->input->post('tim_kerja');
			$tanggal_awal 		 = $this->input->post('tanggal_awal');
			$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
			$auditor_id 		 = $this->input->post('auditor_id');
			$tipe          		 = $this->input->post('tipe');
			$tipe_sub      		 = $this->input->post('tipe_sub');
			$laporan      		 = $this->input->post('laporan');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);

		}
		else
		{
			$unit_kerja 		 = 'ALL';
			$tim_kerja 		     = 'ALL';
			$tanggal_awal 		 = date('Y-m-01');
			$tanggal_akhir 		 = date('Y-m-t');
			$auditor_id 		 = 'ALL';
			$tipe          		 = 'ALL';
			$tipe_sub      		 = 'ALL';
			$laporan      		 = 'ALL';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$pelaksana_id = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());

		$this->db->select("a.*, b.nomor as nomor_surat_tugas, c.nama as unit_kerja, d.file_pendukung, i.nama as tim_kerja", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor x","a.id = x.internal_id AND x.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang i","a.pelaksana_bidang_id = i.id","LEFT");
		$this->db->join("z_audit_internal_lampiran d","a.id = d.internal_id AND d.kategori = 'LAPORAN PENUGASAN'","LEFT");
		$this->db->join("z_manajemen_auditor h","x.auditor_id = h.id","LEFT");
		$this->db->where("b.status", 2);
		$this->db->where("a.deleted", 0);
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 35 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			if ($unit_kerja != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$unit_kerja);
			}
		}
		else
		{
			if ($pelaksana_id != '')
			{
				if ($unit_kerja != 'ALL')
				{
					$this->db->where("(a.pelaksana_id='$unit_kerja' OR h.inspektorat_id='$unit_kerja')");
					// $this->db->where("a.pelaksana_id",$unit_kerja);
				}
				else
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
			}
			else
			{
				if ($unit_kerja != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$unit_kerja);
				}
			}
		}
		if ($tim_kerja != 'ALL')
		{
			$this->db->where("a.pelaksana_bidang_id", $tim_kerja);
		}
		if ($tipe != 'ALL')
		{
			$this->db->where("a.tipe_id",$tipe);
		}
		if ($tipe_sub != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$tipe_sub);
		}
		if ($laporan != 'ALL')
		{
			if ($laporan == 1)
			{
				$this->db->where("d.file_pendukung !=",NULL);
			}
			else
			{
				$this->db->where("d.file_pendukung =",NULL);
			}
		}
		if ($auditor_id != 'ALL')
		{
			$this->db->where("x.auditor_id", $auditor_id);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("a.start_date","DESC");
		$this->db->order_by("a.pelaksana_id","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_unit_kerja['ALL'] = 'Pilih Semua';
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
		foreach ($query_pelaksana as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		$list_auditor['ALL'] = 'Pilih Semua';
		$query_tujuan = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tujuan as $row) { $list_auditor[$row->id] = $row->nama; }
		Template::set('list_auditor', $list_auditor);

		$list_tim_kerja['ALL'] = 'Pilih Semua';
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query as $row) { $list_tim_kerja[$row->id] = $row->nama; }
		Template::set('list_tim_kerja', $list_tim_kerja);

		Template::set('unit_kerja', $unit_kerja);
		Template::set('tim_kerja', $tim_kerja);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('auditor_id', $auditor_id);
		Template::set('tipe', $tipe);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('laporan', $laporan);
		Template::set('toolbar_title', 'Laporan Tugas Kegiatan');
		Template::render();
	}

	public function monev()
	{
		$this->auth->restrict('Audit.Laporan.Monev');
		if ($this->input->post('cari'))
		{
			$bulan  		 	 = $this->input->post('bulan');
			$tahun 		 		 = $this->input->post('tahun');
			$tanggal_awal        = date($tahun.'-'.$bulan.'-01');
			$tanggal_akhir       = date('Y-m-t', strtotime($tanggal_awal));
			$pelaksana_id  		 = $this->input->post('pelaksana_id');
			$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
			$tipe_id       		 = $this->input->post('tipe_id');
			$tipe_sub_id   		 = $this->input->post('tipe_sub_id');
			$laporan       		 = $this->input->post('laporan');
			$pembanding_awal     = $this->input->post('pembanding_awal');
			$pembanding_akhir    = $this->input->post('pembanding_akhir');
			$komponen    		 = $this->input->post('komponen');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);
		}
		else
		{
			$bulan  		     = date('m');
			$tahun 		 		 = date('Y');
			$tanggal_awal        = date($tahun.'-'.$bulan.'-01');
			$tanggal_akhir       = date($tahun.'-'.$bulan.'-t');
			$pelaksana_id  		 = 'ALL';
			$pelaksana_bidang_id = 'ALL';
			$tipe_id       	     = 'ALL';
			$tipe_sub_id   	     = 'ALL';
			$laporan       	     = 'ALL';
			$pembanding_awal     = 'ALL';
			$pembanding_akhir    = 'ALL';
			$komponen    		 = 'ALL';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$list_komponen['ALL'] = 'Pilih Semua';
		$query_komponen = $this->db->query("SELECT * FROM z_audit_internal_plan WHERE deleted = 0 AND status = 2 AND revisi = 0 AND tahun = '$tahun' AND detail_ro != '' GROUP BY detail_ro ORDER BY detail_ro")->result();
		foreach ($query_komponen as $row) { $list_komponen[trim($row->detail_ro)] = $row->detail_ro; }
		Template::set('list_komponen', $list_komponen);

		$user_pelaksana_id = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());

		$this->db->select("a.*, b.kode as kode_pk, b.indikator_pk, b.rincian_output, b.indikator_ro, b.detail_ro, b.sub_detail_ro, b.rincian_tahapan, b.anggaran_nominal, c.nomor as nomor_surat_tugas, d.nama as pelaksana, e.nama as tim_kerja, f.file_pendukung, g.nama as tipe_penugasan, h.nama as sub_tipe_penugasan", false);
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
			$this->db->like("b.detail_ro",$komponen);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("b.detail_ro","DESC");
		$this->db->order_by("b.kode","DESC");
		$this->db->order_by("a.start_date","DESC");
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
		$query = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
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

		$this->db->select("a.*, b.nama as satuan_kerja", false);
		$this->db->from("z_parameter_rpd a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		if ($tahun != '') {
			$this->db->where("a.tahun",$tahun);
		}
		$this->db->order_by("a.pelaksana_id","ASC");
		$this->db->group_by("a.komponen");
		$this->db->group_by("a.pelaksana_id");
		$result_rpd = $this->db->get()->result();
		Template::set('result_rpd', $result_rpd);

		Template::set('bulan', $bulan);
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
		Template::set('komponen', $komponen);
		Template::set('toolbar_title', 'Monitoring & Evaluasi Program Kerja');
		Template::render('wide_simwas');
	}

	public function monev_excel()
	{
		$this->auth->restrict('Audit.Laporan.Monev');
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

	public function monev_explode_nominal()
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_rpd");
		$result = $this->db->get()->result();
		foreach ($result as $row) {
			$nominal = str_replace(".", "", $row->nominal);
			$data = array(
				'nominal' => $nominal, 
			);

			$this->db->where("id", $row->id);
			$hasil = $this->db->update("z_parameter_rpd", $data);
		}

		die(var_dump($data));
	}

	public function kegiatan_laporan_excel()
	{
		$this->auth->restrict('Audit.Laporan.Kegiatan_laporan');
		$unit_kerja 		 = base64_decode($this->uri->segment(4));
		$tim_kerja 		     = base64_decode($this->uri->segment(5));
		$tanggal_awal 		 = base64_decode($this->uri->segment(6));
		$tanggal_akhir 		 = base64_decode($this->uri->segment(7));
		$tipe 				 = base64_decode($this->uri->segment(8));
		$tipe_sub 			 = base64_decode($this->uri->segment(9));
		$laporan 			 = base64_decode($this->uri->segment(10));

		$pelaksana_id = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());

		$this->db->select("a.*, b.nomor as nomor_surat_tugas, b.tanggal as tanggal_surat_tugas, c.nama as unit_kerja, d.file_pendukung, d.created_on as tanggal_upload, x.file_pendukung as file_pendukung_draft, x.created_on as tanggal_upload_draft, e.indikator_pk, e.risiko_kejadian, e.rincian_output, e.indikator_ro, e.detail_ro, e.sub_detail_ro, e.rincian_tahapan, e.tujuan, e.anggaran_nominal, f.nama as jenis_kegiatan, g.kode_tujuan as tujuan_kegiatan, h.nama as provinsi_kegiatan, i.nama as jenis_sub_kegiatan, l.nama as tim_kerja", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang l","a.pelaksana_bidang_id = l.id","LEFT");
		$this->db->join("z_audit_internal_lampiran d","a.id = d.internal_id AND d.kategori = 'LAPORAN PENUGASAN'","LEFT");
		$this->db->join("z_audit_internal_lampiran x","a.id = x.internal_id AND x.kategori = 'DRAFT LAPORAN PENUGASAN'","LEFT");
		$this->db->join("z_audit_internal_plan e","a.kode = e.kode AND e.revisi = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe f","a.tipe_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_tujuan g","a.tujuan_id = g.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi h","g.provinsi_id = h.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub i","a.sub_tipe_id = i.id","LEFT");
		$this->db->join("z_audit_internal_auditor j","a.id = j.internal_id AND j.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor k","j.auditor_id = k.id","LEFT");
		$this->db->where("b.status", 2);
		$this->db->where("a.deleted", 0);
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 35 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			if ($unit_kerja != 'ALL')
			{
				$this->db->where("a.pelaksana_id",$unit_kerja);
			}
		}
		else
		{
			if ($pelaksana_id != '')
			{
				if ($unit_kerja != 'ALL')
				{
					$this->db->where("(a.pelaksana_id='$unit_kerja' OR k.inspektorat_id='$unit_kerja')");
					// $this->db->where("a.pelaksana_id",$unit_kerja);
				}
				else
				{
					$this->db->where("a.pelaksana_id",$pelaksana_id);
				}
			}
			else
			{
				if ($unit_kerja != 'ALL')
				{
					$this->db->where("a.pelaksana_id",$unit_kerja);
				}
			}
		}
		if ($tim_kerja != 'ALL')
		{
			$this->db->where("a.pelaksana_bidang_id",$tim_kerja);
		}
		if ($tipe != 'ALL')
		{
			$this->db->where("a.tipe_id",$tipe);
		}
		if ($tipe_sub != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$tipe_sub);
		}
		if ($laporan != 'ALL')
		{
			if ($laporan == 1)
			{
				$this->db->where("d.file_pendukung !=",NULL);
			}
			else
			{
				$this->db->where("d.file_pendukung =",NULL);
			}
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		// $this->db->order_by("b.nomor","ASC");
		$this->db->order_by("a.pelaksana_id","ASC");
		$this->db->order_by("a.start_date","ASC");
		$this->db->group_by("a.id");
		$records = $this->db->get()->result_array();
		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard = new PHPExcel_Helper_HTML;
		// Settingan awal fil excel
		$excel->getProperties()->setCreator('My Notes Code')
		->setLastModifiedBy('My Notes Code')
		->setTitle("Rekap Monitoring Dan Evaluasi Program Kerja")
		->setSubject("Laporan Monev")
		->setDescription("Laporan Monitoring Dan Evaluasi Program Kerja")
		->setKeywords("Rekap Monitoring Dan Evaluasi Program Kerja");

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
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(50);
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
			$this->db->where("a.internal_id", $records[$i]['id']);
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
				$lokasi_kegiatan[$i] = $records[$i]['provinsi_kegiatan'].', '.$records[$i]['tujuan_kegiatan'];
			}

			$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $records[$i]['id']);
			$detail_auditor = $this->db->get()->result();
			$peserta[$i] = '';
			foreach ($detail_auditor as $row)
			{
				$peserta[$i] .= $row->nama_peserta.", ";
			}

			$ex_start_date 		= explode('-', $records[$i]['start_date']);
			$start_date_tanggal = $ex_start_date[2];
			$start_date_bulan   = date('M', strtotime($records[$i]['start_date']));

			$ex_end_date 		= explode('-', $records[$i]['end_date']);
			$end_date_tanggal 	= $ex_end_date[2];
			$end_date_bulan   	= date('M', strtotime($records[$i]['end_date']));

			$awal         = new DateTime($records[$i]['start_date']);
			$akhir        = new DateTime($records[$i]['end_date']);
			$interval     = $awal->diff($akhir);
			$jumlah_hari  = $interval->days + 1;

			if ($records[$i]['file_pendukung'] != '')
			{
				$status_file_pendukung  = 'Ada';
				$tanggal_file_pendukung = $records[$i]['tanggal_upload'];

				$this->db->select("*", false);
				$this->db->from("z_audit_internal_lampiran");
				$this->db->where("internal_id", $records[$i]['id']);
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
				if ($records[$i]['file_pendukung_draft'] != '')
				{
					$status_file_pendukung  = 'Drafting';
					$link_file_pendukung   	= base_url().'uploads/lampiran/'.$records[$i]['file_pendukung_draft'];
					$tanggal_file_pendukung = $records[$i]['tanggal_upload_draft'];

					$this->db->select("*", false);
					$this->db->from("z_audit_internal_lampiran");
					$this->db->where("internal_id", $records[$i]['id']);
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
					if (strtotime($records[$i]['end_date']) < strtotime(date('Y-m-d')))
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

			if ($records[$i]['jenis_anggaran'] == 1)
			{
				$anggaran_itjen    = 'Ya';
				$anggaran_nonitjen = 'Tidak';
			}
			else
			{
				$anggaran_itjen    = 'Tidak';
				$anggaran_nonitjen = 'Ya';
			}

			if (trim($records[$i]['judul']) != '')
			{
				$tugas  = $this->htmlToPlainText($records[$i]['judul']);
			}
			else
			{
				$tugas  = $this->htmlToPlainText($records[$i]['tugas']);
			}

			$j = $i+5;
			$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
			$excel->getActiveSheet()->setCellValue('B'.$j,$records[$i]['unit_kerja']);
			$excel->getActiveSheet()->setCellValue('C'.$j,$records[$i]['tim_kerja']);
			$excel->getActiveSheet()->setCellValue('D'.$j,$records[$i]['indikator_pk']);
			$excel->getActiveSheet()->setCellValue('E'.$j,$records[$i]['risiko_kejadian']);
			$excel->getActiveSheet()->setCellValue('F'.$j,$records[$i]['rincian_output']);
			$excel->getActiveSheet()->setCellValue('G'.$j,$records[$i]['indikator_ro']);
			$excel->getActiveSheet()->setCellValue('H'.$j,$records[$i]['detail_ro']);
			$excel->getActiveSheet()->setCellValue('I'.$j,$records[$i]['sub_detail_ro']);
			$excel->getActiveSheet()->setCellValue('J'.$j,$records[$i]['rincian_tahapan']);
			$excel->getActiveSheet()->setCellValue('K'.$j,$records[$i]['tujuan']);
			$excel->getActiveSheet()->setCellValue('L'.$j,$records[$i]['anggaran_nominal']);
			$excel->getActiveSheet()->setCellValue('M'.$j,$records[$i]['nomor_surat_tugas']);
			$excel->getActiveSheet()->setCellValue('N'.$j,tanggal($records[$i]['tanggal_surat_tugas']));
			$excel->getActiveSheet()->setCellValue('O'.$j,$tugas);
			$excel->getActiveSheet()->setCellValue('P'.$j,$records[$i]['jenis_kegiatan'].' - '.$records[$i]['jenis_sub_kegiatan']);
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
		// Set judul file excel nya
		// $excel->getActiveSheet(0)->setTitle("Rekap Monitoring Dan Evaluasi Program Kerja");
		// $excel->setActiveSheetIndex(0);
		$fileName = 'Rekap Monitoring Dan Evaluasi Program Kerja.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	public function kegiatan_laporan_download()
	{
		$this->auth->restrict('Audit.Laporan.Kegiatan_laporan');
		$unit_kerja 		 = base64_decode($this->uri->segment(4));
		$tim_kerja 		     = base64_decode($this->uri->segment(5));
		$tanggal_awal 		 = base64_decode($this->uri->segment(6));
		$tanggal_akhir 		 = base64_decode($this->uri->segment(7));
		$tipe 				 = base64_decode($this->uri->segment(8));
		$tipe_sub 			 = base64_decode($this->uri->segment(9));
		$laporan 			 = base64_decode($this->uri->segment(10));

		$this->db->select("a.*, b.nomor as nomor_surat_tugas, b.tanggal as tanggal_surat_tugas, b.file_pendukung as st, c.nama as unit_kerja, d.file_pendukung, d.created_on as tanggal_upload, x.file_pendukung as file_pendukung_draft, x.created_on as tanggal_upload_draft, e.indikator_pk, e.risiko_kejadian, e.rincian_output, e.sub_detail_ro, e.rincian_tahapan, e.tujuan, e.anggaran_nominal, f.nama as jenis_kegiatan, g.kode_tujuan as tujuan_kegiatan, h.nama as provinsi_kegiatan, i.nama as jenis_sub_kegiatan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_lampiran d","a.id = d.internal_id AND d.kategori = 'LAPORAN PENUGASAN'","LEFT");
		$this->db->join("z_audit_internal_lampiran x","a.id = x.internal_id AND x.kategori = 'DRAFT LAPORAN PENUGASAN'","LEFT");
		$this->db->join("z_audit_internal_plan e","a.kode = e.kode AND e.revisi = 0","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe f","a.tipe_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_tujuan g","a.tujuan_id = g.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi h","g.provinsi_id = h.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub i","a.sub_tipe_id = i.id","LEFT");
		$this->db->where("b.status", 2);
		$this->db->where("a.deleted", 0);
		if ($unit_kerja != 'ALL')
		{
			$this->db->where("a.pelaksana_id",$unit_kerja);
		}
		if ($tim_kerja != 'ALL')
		{
			$this->db->where("a.pelaksana_bidang_id",$tim_kerja);
		}
		if ($tipe != 'ALL')
		{
			$this->db->where("a.tipe_id",$tipe);
		}
		if ($tipe_sub != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$tipe_sub);
		}
		if ($laporan != 'ALL')
		{
			if ($laporan == 1)
			{
				$this->db->where("d.file_pendukung !=",NULL);
			}
			else
			{
				$this->db->where("d.file_pendukung =",NULL);
			}
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("b.nomor","ASC");
		// $this->db->order_by("a.start_date","ASC");
		$this->db->order_by("a.pelaksana_id","DESC");
		$this->db->group_by("a.id");
		$records = $this->db->get()->result_array();
		if ($records)
		{
			$jumlah_data= count($records);
			$no = 1;
			for ($i=0; $i < $jumlah_data; $i++)
			{
				$this->db->select("*", false);
				$this->db->from("z_audit_internal_lampiran");
				$this->db->where("kategori","DRAFT LAPORAN PENUGASAN");
				$this->db->where("deleted", 0);
				$this->db->where("internal_id", $records[$i]['id']);
				$draft = $this->db->get()->result();

				$this->db->select("*", false);
				$this->db->from("z_audit_internal_lampiran");
				$this->db->where("kategori","LAPORAN PENUGASAN");
				$this->db->where("deleted", 0);
				$this->db->where("internal_id", $records[$i]['id']);
				$laporan = $this->db->get()->result();

				$this->db->select("*", false);
				$this->db->from("z_audit_internal_lampiran");
				$this->db->where("kategori","FILE PENDUKUNG PENUGASAN");
				$this->db->where("deleted", 0);
				$this->db->where("internal_id", $records[$i]['id']);
				$pendukung = $this->db->get()->result();

				if ($draft || $laporan || $pendukung)
				{
					$this->load->library('zip');
					if ($draft)
					{
						foreach ($draft as $row)
						{
							$filepath = FCPATH.'/uploads/lampiran/'.$row->file_pendukung;
							$this->zip->read_file($filepath, $no.'/DRAFT LAPORAN/'.$row->file_pendukung);
						}
					}

					if ($laporan)
					{
						foreach ($laporan as $row)
						{
							$filepath = FCPATH.'/uploads/lampiran/'.$row->file_pendukung;
							$this->zip->read_file($filepath, $no.'/LAPORAN/'.$row->file_pendukung);
						}
					}

					if ($pendukung)
					{
						foreach ($pendukung as $row)
						{
							$filepath = FCPATH.'/uploads/lampiran/'.$row->file_pendukung;
							$this->zip->read_file($filepath, $no.'/PENDUKUNG/'.$row->file_pendukung);
						}
					}
				}

				if ($records[$i]['st'] != '')
				{
					$filepath = FCPATH.'/uploads/lampiran/'.$records[$i]['st'];
					$this->zip->read_file($filepath, $no.'/SURAT TUGAS/'.$records[$i]['st']);
				}
				$no++;
			}
			// Download
			$filename = "Lampiran - ".date('YmdHis').".zip";
			$this->zip->download($filename);
			die();
		}
		else
		{
			Template::set_message('Gagal Mendownload Lampiran', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/kegiatan_laporan');
		}
	}

	public function kegiatan_laporan_download_single()
	{
		$this->auth->restrict('Audit.Laporan.Kegiatan_laporan');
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

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_lampiran");
		$this->db->where("kategori","BUKTI SERAH TERIMA");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$serah_terima = $this->db->get()->result();

		if ($draft || $laporan || $pendukung || $serah_terima)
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

			if ($serah_terima)
			{
				foreach ($serah_terima as $row)
				{
					$filepath = FCPATH.'/uploads/lampiran/'.$row->file_pendukung;
					$this->zip->read_file($filepath, 'BUKTI SERAH TERIMA/'.$row->file_pendukung);
				}
			}
			// Download
			$filename = "Lampiran - ".$surat_tugas->nomor.".zip";
			$this->zip->download($filename);
		}
		else
		{
			Template::set_message('Lampiran tidak tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/kegiatan_laporan');
		}
	}

	public function kegiatan_calendar()
	{
		// $this->auth->restrict('Audit.Laporan.Kegiatan_calendar');
		if ($this->input->post('cari'))
		{
			$bulan 		= $this->input->post('bulan');
			$tahun 		= $this->input->post('tahun');
			$unit_kerja = $this->input->post('unit_kerja');
		}
		else
		{
			$bulan = date('m');
			$tahun = date('Y');
			$unit_kerja = '';
		}

		$pelaksana_id = $this->audit_internal_model->cek_inspektorat_id($this->auth->user_id());

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("users_id !=", 0);
		$this->db->where("nip !=", 0);
		$this->db->where("inspektorat_id", $unit_kerja);
		$this->db->order_by("golongan","DESC");
		$this->db->order_by("jabatan","ASC");
		$this->db->order_by("nama","ASC");
		$result = $this->db->get()->result_array();
		Template::set('result', $result);

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("id", $unit_kerja);
		$unit = $this->db->get()->row();
		Template::set('unit', $unit);

		$list_unit_kerja[''] = 'Pilih Satuan Kerja';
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
		foreach ($query_pelaksana as $row) { $list_unit_kerja[$row->id] = $row->nama; }
		Template::set('list_unit_kerja', $list_unit_kerja);

		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
		Template::set('unit_kerja', $unit_kerja);
		Template::set('toolbar_title', 'Rekap Kegiatan Pegawai Per Bulan');
		Template::render('wide_simwas');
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

	public function kegiatan_all_summary()
	{
		$this->auth->restrict('Audit.Laporan.Kegiatan_all_summary');
		if ($this->input->post('cari'))
		{
			$tanggal_awal 		 = $this->input->post('tanggal_awal');
			$tanggal_akhir 		 = $this->input->post('tanggal_akhir');
			$tipe          		 = $this->input->post('tipe');
			$tipe_sub      		 = $this->input->post('tipe_sub');

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			$query_sub_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe_sub WHERE deleted = 0 AND tipe_id = '$tipe' ORDER BY nama")->result();
			foreach ($query_sub_tipe_pengawasan as $row) { $list_sub_tipe[$row->id] = $row->nama; }
			Template::set('list_sub_tipe', $list_sub_tipe);

		}
		else
		{
			$tanggal_awal 		 = date('Y-m-01');
			$tanggal_akhir 		 = date('Y-m-t');
			$tipe          		 = 'ALL';
			$tipe_sub      		 = 'ALL';

			$list_sub_tipe['ALL'] = 'Pilih Semua';
			Template::set('list_sub_tipe', $list_sub_tipe);
		}

		$this->db->select("COUNT(a.id) as jumlah_kegiatan, a.pelaksana_id, c.nama as unit_kerja", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->where("b.status", 2);
		$this->db->where("a.deleted", 0);
		if ($tipe != 'ALL')
		{
			$this->db->where("a.tipe_id",$tipe);
		}
		if ($tipe_sub != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$tipe_sub);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("a.pelaksana_id","ASC");
		$this->db->group_by("a.pelaksana_id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('tipe', $tipe);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('toolbar_title', 'Summary Penugasan Satuan Kerja');
		Template::render();
	}

	public function kegiatan_laporan_detail_all()
	{
		$this->auth->restrict('Audit.Laporan.Kegiatan_all_summary');
		$action  	   = base64_decode($this->uri->segment(4));
		$pelaksana_id  = base64_decode($this->uri->segment(5));
		$tanggal_awal  = base64_decode($this->uri->segment(6));
		$tanggal_akhir = base64_decode($this->uri->segment(7));
		$tipe 		   = base64_decode($this->uri->segment(8));
		$tipe_sub 	   = base64_decode($this->uri->segment(9));

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("id", $pelaksana_id);
		$unit_kerja = $this->db->get()->row();

		$this->db->select("a.*, b.nomor as nomor_surat_tugas, c.nama as unit_kerja, d.file_pendukung", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_lampiran d","a.id = d.internal_id AND d.kategori = 'LAPORAN PENUGASAN'","LEFT");
		$this->db->where("b.status", 2);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pelaksana_id",$pelaksana_id);
		if ($tipe != 'ALL')
		{
			$this->db->where("a.tipe_id",$tipe);
		}
		if ($tipe_sub != 'ALL')
		{
			$this->db->where("a.sub_tipe_id",$tipe_sub);
		}
		if ($action == 'DONE')
		{
			$this->db->where("d.file_pendukung !=",NULL);
		}
		if ($action == 'PROGRESS' || $action == 'PENDING')
		{
			$this->db->where("d.file_pendukung =",NULL);
		}
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->order_by("a.start_date","DESC");
		$this->db->order_by("a.pelaksana_id","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('unit_kerja', $unit_kerja);
		Template::set('action', $action);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('tipe', $tipe);
		Template::set('tipe_sub', $tipe_sub);
		Template::set('toolbar_title', 'Detail Penugasan Satuan Kerja');
		Template::set_view('laporan/detail/kegiatan_laporan_detail_all');
		Template::render();
	}

	public function Monitoring_beban_penugasan()
	{
		$this->auth->restrict('Audit.Laporan.Monitoring_beban_penugasan');

		$this->db->select("a.inspektorat_id, b.nama", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_jabatan b","a.jabatan_auditor_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.users_id", $this->auth->user_id());
		$jabatan = $this->db->get()->row();
		Template::set('jabatan', $jabatan);

		if ($this->input->post('cari')) {
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$pelaksana_id  = $this->input->post('pelaksana_id');
		} else {
			$tanggal_awal  = date('Y-m-01');
			$tanggal_akhir = date('Y-m-t');
			$pelaksana_id  = $jabatan->inspektorat_id;
		}

		$this->db->select("a.*, b.nama as jabatan_auditor, c.nama as satker", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_jabatan b","a.jabatan_auditor_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.inspektorat_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("users d","a.users_id = d.id AND d.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.users_id !=", null);
		$this->db->where("a.internal", "1");
		$this->db->where("a.active", "1");
		if ($jabatan->nama == 'Auditor Utama') {
			$this->db->where("b.nama IN('Auditor Utama','Auditor Madya','Auditor Muda','Auditor Pertama','Auditor Penyelia','Auditor Pelaksana')");
		} else if ($jabatan->nama == 'Auditor Madya') {
			$this->db->where("b.nama IN('Auditor Madya','Auditor Muda','Auditor Pertama','Auditor Penyelia','Auditor Pelaksana')");
		} else if ($jabatan->nama == 'Auditor Muda') {
			$this->db->where("b.nama IN('Auditor Muda','Auditor Pertama','Auditor Penyelia','Auditor Pelaksana')");
		} else if ($jabatan->nama == 'Auditor Pertama') {
			$this->db->where("b.nama IN('Auditor Pertama','Auditor Penyelia','Auditor Pelaksana')");
		} else if ($jabatan->nama == 'Auditor Penyelia') {
			$this->db->where("b.nama IN('Auditor Penyelia','Auditor Pelaksana')");
		} else if ($jabatan->nama == 'Auditor Pelaksana') {
			$this->db->where("b.nama IN('Auditor Pelaksana')");
		}
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.inspektorat_id", $pelaksana_id);
		}
		$this->db->order_by("b.urutan");
		$this->db->order_by("a.inspektorat_id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		// if ($this->auth->role_id() == 1 || $this->auth->role_id() == 4 || $this->auth->role_id() == 6 || $this->auth->role_id() == 22) {
		// 	$this->db->where("id", $jabatan->inspektorat_id);
		// }
		$this->db->where("deleted", 0);
		$this->db->order_by("nama","ASC");
		$list_satker = $this->db->get()->result();
		Template::set('list_satker', $list_satker);

		$list_pelaksana[''] = 'Pilih Satuan Kerja';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE id='$jabatan->inspektorat_id' AND deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('toolbar_title', 'Monitoring Beban Penugasan');
		Template::render('wide_simwas');
	}

	public function Monitoring_beban_penugasan_detail()
	{
		$this->auth->restrict('Audit.Laporan.Monitoring_beban_penugasan');
		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');
		$satker_id     = $this->input->post('satker_id');
		$pegawai_id    = $this->input->post('pegawai_id');

		$result        = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_monitoring($satker_id, $tanggal_awal, $tanggal_akhir, $pegawai_id);
		Template::set('result', $result);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $pegawai_id);
		$pegawai = $this->db->get()->row();

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('toolbar_title', 'Rincian Penugasan - <b class="fw600 ffSystemUi">'.$pegawai->nama.'</b> ('.$pegawai->jabatan.')');
		Template::render();
	}
}
