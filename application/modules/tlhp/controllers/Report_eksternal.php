<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Report_eksternal extends Cms_Controller {

	var $module_path = '/tlhp';
	var $controller_path = '/report_eksternal';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit_eksternal_model', null, true);
		$this->load->model('audit_eksternal_capaian_kinerja_model', null, true);
		$this->load->model('audit_eksternal_capaian_1persen_model', null, true);
		$this->load->model('audit_eksternal_opini_bpk_model', null, true);
		$this->load->model('pepka/pepka_program_kerja_model', null, true);
		// $this->load->model('dashboard/dashboard_tlhp_bpk_model', null, true);
	}

	public function eksternal_a()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_a');

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal");
		$this->db->where("deleted", 0);
		$this->db->group_by("tahun_audit");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Laporan Eksternal A');
		Template::render();
	}

	public function eksternal_b()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_b');
		if ($this->input->post('cari'))
		{
			$tahun = $this->input->post('tahun');
		}
		else
		{
			$tahun = date('Y');
		}

		$this->db->select("a.*, b.nama as satker", false);
		$this->db->from("z_audit_eksternal_satker a");
		$this->db->join("z_manajemen_auditee b","a.satker_id = b.id");
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.satker_id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Laporan Eksternal B');
		Template::render();
	}

	public function eksternal_rekap()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_rekap');
		if ($this->input->post('cari'))
		{
			$tahun 		    = $this->input->post('tahun[]');
			$eksternal_id   = $this->input->post('eksternal_id[]');
			$inspektorat_id = $this->input->post('inspektorat_id[]');
			$eselon_id      = $this->input->post('eselon_id[]');
			$satker_id      = $this->input->post('satker_id[]');
			$kategori       = $this->input->post('kategori');
		}
		else
		{
			$kategori       = 'ALL';
		}

		if(count($tahun) > 0)
		{
			$where_tahun = '(';
			for($i=0; $i<count($tahun); $i++)
			{
				if($i == count($tahun)-1)
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] ";
				}
				else
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] OR ";
				}
			}
			$where_tahun .= ')';
		}

		if(count($eksternal_id) > 0)
		{
			$where_eksternal_id = '(';
			for($i=0; $i<count($eksternal_id); $i++)
			{
				if($i == count($eksternal_id)-1)
				{
					$where_eksternal_id .= "a.id = $eksternal_id[$i] ";
				}
				else
				{
					$where_eksternal_id .= "a.id = $eksternal_id[$i] OR ";
				}
			}
			$where_eksternal_id .= ')';
		}

		if(count($inspektorat_id) > 0)
		{
			$where_inspektorat_id = '(';
			for($i=0; $i<count($inspektorat_id); $i++)
			{
				if($i == count($inspektorat_id)-1)
				{
					$where_inspektorat_id .= "e.inspektorat_id = $inspektorat_id[$i] ";
				}
				else
				{
					$where_inspektorat_id .= "e.inspektorat_id = $inspektorat_id[$i] OR ";
				}
			}
			$where_inspektorat_id .= ')';
		}

		if(count($eselon_id) > 0)
		{
			$where_eselon_id = '(';
			for($i=0; $i<count($eselon_id); $i++)
			{
				if($i == count($eselon_id)-1)
				{
					$where_eselon_id .= "f.id = $eselon_id[$i] ";
				}
				else
				{
					$where_eselon_id .= "f.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		if(count($satker_id) > 0)
		{
			$where_satker_id = '(';
			for($i=0; $i<count($satker_id); $i++)
			{
				if($i == count($satker_id)-1)
				{
					$where_satker_id .= "e.id = $satker_id[$i] ";
				}
				else
				{
					$where_satker_id .= "e.id = $satker_id[$i] OR ";
				}
			}
			$where_satker_id .= ')';
		}

		$this->db->select("a.*, f.id as eselon_id, f.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi c","a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d","a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e","d.satker_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if (count($tahun) > 0)
		{
			$this->db->where($where_tahun);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where($where_eksternal_id);
		}
		if (count($inspektorat_id) > 0)
		{
			$this->db->where($where_inspektorat_id);
		}
		if (count($eselon_id) > 0)
		{
			$this->db->where($where_eselon_id);
		}
		if (count($satker_id) > 0)
		{
			$this->db->where($where_satker_id);
		}
		$this->db->order_by("f.kode", "ASC");
		$this->db->order_by("a.judul", "ASC");
		$this->db->order_by("a.tahun_audit", "ASC");
		$this->db->group_by("a.id");
		$this->db->group_by("f.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
		Template::set('list_lhp', $list_lhp);

		$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id IN('3','4','5','6') ORDER BY nama")->result();
		foreach ($query_inspektorat as $row) {
			$list_inspektorat[$row->id] = $row->nama;
		}
		Template::set('list_inspektorat', $list_inspektorat);

		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode ASC")->result();
		foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->kode; }
		Template::set('list_eselon', $list_eselon);

		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon != 'Eselon 1' ORDER BY kode ASC")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('tahun', $tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rekap Laporan Eksternal');
		Template::render('wide_simwas');
	}

	public function eksternal_rekap_excel()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_rekap');
		$tahun 		    = $this->input->post('tahun[]');
		$eksternal_id   = $this->input->post('eksternal_id[]');
		$inspektorat_id = $this->input->post('inspektorat_id[]');
		$eselon_id      = $this->input->post('eselon_id[]');
		$satker_id      = $this->input->post('satker_id[]');
		$kategori       = $this->input->post('kategori');

		if(count($tahun) > 0)
		{
			$where_tahun = '(';
			for($i=0; $i<count($tahun); $i++)
			{
				if($i == count($tahun)-1)
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] ";
				}
				else
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] OR ";
				}
			}
			$where_tahun .= ')';
		}

		if(count($eksternal_id) > 0)
		{
			$where_eksternal_id = '(';
			for($i=0; $i<count($eksternal_id); $i++)
			{
				if($i == count($eksternal_id)-1)
				{
					$where_eksternal_id .= "a.id = $eksternal_id[$i] ";
				}
				else
				{
					$where_eksternal_id .= "a.id = $eksternal_id[$i] OR ";
				}
			}
			$where_eksternal_id .= ')';
		}

		if(count($inspektorat_id) > 0)
		{
			$where_inspektorat_id = '(';
			for($i=0; $i<count($inspektorat_id); $i++)
			{
				if($i == count($inspektorat_id)-1)
				{
					$where_inspektorat_id .= "e.inspektorat_id = $inspektorat_id[$i] ";
				}
				else
				{
					$where_inspektorat_id .= "e.inspektorat_id = $inspektorat_id[$i] OR ";
				}
			}
			$where_inspektorat_id .= ')';
		}

		if(count($eselon_id) > 0)
		{
			$where_eselon_id = '(';
			for($i=0; $i<count($eselon_id); $i++)
			{
				if($i == count($eselon_id)-1)
				{
					$where_eselon_id .= "f.id = $eselon_id[$i] ";
				}
				else
				{
					$where_eselon_id .= "f.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		if(count($satker_id) > 0)
		{
			$where_satker_id = '(';
			for($i=0; $i<count($satker_id); $i++)
			{
				if($i == count($satker_id)-1)
				{
					$where_satker_id .= "e.id = $satker_id[$i] ";
				}
				else
				{
					$where_satker_id .= "e.id = $satker_id[$i] OR ";
				}
			}
			$where_satker_id .= ')';
		}

		$this->db->select("a.*, f.id as eselon_id, f.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi c","a.id = c.eksternal_id AND b.id = c.eksternal_temuan_id AND c.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi d","a.id = d.eksternal_id AND b.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee e","d.satker_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if (count($tahun) > 0)
		{
			$this->db->where($where_tahun);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where($where_eksternal_id);
		}
		if (count($inspektorat_id) > 0)
		{
			$this->db->where($where_inspektorat_id);
		}
		if (count($eselon_id) > 0)
		{
			$this->db->where($where_eselon_id);
		}
		if (count($satker_id) > 0)
		{
			$this->db->where($where_satker_id);
		}
		$this->db->order_by("f.kode", "ASC");
		$this->db->order_by("a.judul", "ASC");
		$this->db->order_by("a.tahun_audit", "ASC");
		$this->db->group_by("a.id");
		$this->db->group_by("f.id");
		$records = $this->db->get()->result_array();

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
	    // Panggil class PHPExcel nya
		$excel = new PHPExcel();

		// table header
		$excel->getActiveSheet()->setCellValue('A1','NO');
		$excel->getActiveSheet()->mergeCells('A1:A3');
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);

		$excel->getActiveSheet()->setCellValue('B1','Tahun');
		$excel->getActiveSheet()->mergeCells('B1:B3');
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(10);

		$excel->getActiveSheet()->setCellValue('C1','Judul LHP');
		$excel->getActiveSheet()->mergeCells('C1:C3');
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);

		$excel->getActiveSheet()->setCellValue('D1','Eselon I');
		$excel->getActiveSheet()->mergeCells('D1:D3');
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);

		$excel->getActiveSheet()->setCellValue('E1','Status');
		$excel->getActiveSheet()->mergeCells('E1:E3');
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);

		$excel->getActiveSheet()->setCellValue('F1','Rekomendasi');
		$excel->getActiveSheet()->mergeCells('F1:G2');
		$excel->getActiveSheet()->setCellValue('F3','Jml');
		$excel->getActiveSheet()->setCellValue('G3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);

		$excel->getActiveSheet()->setCellValue('H1','Tindak Lanjut Hasil Pengawasan');
		$excel->getActiveSheet()->mergeCells('H1:O1');
		$excel->getActiveSheet()->setCellValue('H2','Sesuai');
		$excel->getActiveSheet()->mergeCells('H2:I2');
		$excel->getActiveSheet()->setCellValue('H3','Jml');
		$excel->getActiveSheet()->setCellValue('I3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('J2','Belum Sesuai');
		$excel->getActiveSheet()->mergeCells('J2:K2');
		$excel->getActiveSheet()->setCellValue('J3','Jml');
		$excel->getActiveSheet()->setCellValue('K3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('L2','Belum TL');
		$excel->getActiveSheet()->mergeCells('L2:M2');
		$excel->getActiveSheet()->setCellValue('L3','Jml');
		$excel->getActiveSheet()->setCellValue('M3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('N2','Tidak Dapat TL');
		$excel->getActiveSheet()->mergeCells('N2:O2');
		$excel->getActiveSheet()->setCellValue('N3','Jml');
		$excel->getActiveSheet()->setCellValue('O3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
		// end table header

		$excel->getActiveSheet()->getStyle('A1:O3')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:O3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:O3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:O9999')->getAlignment()->setWrapText(true);

		$excel->getActiveSheet()->getStyle('A4:A9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A4:A9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('B4:B9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('B4:B9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('C4:C9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('C4:C9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('D4:D9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('D4:D9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('E4:E9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('E4:E9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('F4:F9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('F4:F9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('G4:G9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('G4:G9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('H4:H9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('H4:H9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('I4:I9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('I4:I9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('J4:J9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('J4:J9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('K4:K9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('K4:K9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('L4:L9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('L4:L9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('M4:M9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('M4:M9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('N4:N9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('N4:N9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('O4:O9999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('O4:O9999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$jumlah_data						   = count($records);
		$no                           	   	   = 1;

		$t_temuan_jumlah 			   	   	   = 0;
		$t_temuan_nilai  			   	   	   = 0;
		$t_rekomendasi_jumlah 			   	   = 0;
		$t_rekomendasi_nilai  			   	   = 0;
		$t_rekomendasi_sesuai_jumlah 	   	   = 0;
		$t_rekomendasi_sesuai_nilai        	   = 0;
		$t_rekomendasi_belum_sesuai_jumlah 	   = 0;
		$t_rekomendasi_belum_sesuai_nilai  	   = 0;
		$t_rekomendasi_belum_tl_jumlah     	   = 0;
		$t_rekomendasi_belum_tl_nilai      	   = 0;
		$t_rekomendasi_tidak_tl_jumlah     	   = 0;
		$t_rekomendasi_tidak_tl_nilai      	   = 0;

		$t_temuan_bpk_jumlah 				   = 0;
		$t_temuan_bpk_nilai  				   = 0;
		$t_rekomendasi_bpk_jumlah 			   = 0;
		$t_rekomendasi_bpk_nilai  			   = 0;
		$t_rekomendasi_bpk_sesuai_jumlah       = 0;
		$t_rekomendasi_bpk_sesuai_nilai        = 0;
		$t_rekomendasi_bpk_belum_sesuai_jumlah = 0;
		$t_rekomendasi_bpk_belum_sesuai_nilai  = 0;
		$t_rekomendasi_bpk_belum_tl_jumlah     = 0;
		$t_rekomendasi_bpk_belum_tl_nilai      = 0;
		$t_rekomendasi_bpk_tidak_tl_jumlah     = 0;
		$t_rekomendasi_bpk_tidak_tl_nilai      = 0;

		$j = 4;
		for ($i=0; $i < $jumlah_data; $i++)
		{
			//ITJEN
			$this->db->select("COUNT(distinct a.id) as jumlah_temuan, SUM(distinct a.nilai) as nilai_temuan", false);
			$this->db->from("z_audit_eksternal_temuan a");
			$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.eksternal_temuan_id AND b.deleted = 0");
			$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
			$this->db->join("z_audit_eksternal_rekomendasi d", "b.rekomendasi_id = d.id AND d.deleted = 0");
			$this->db->where("a.eksternal_id", $records[$i]['id']);
			$this->db->where("b.esselon_id", $records[$i]['eselon_id']);
			$this->db->where("a.deleted", 0);
			$temuan = $this->db->get()->row();

			if ($records[$i]['eselon_kode'] != '') {
				$rekomendasi = $this->audit_eksternal_model->get_rekomendasi_apip_all('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL');
				$rekomendasi_sesuai = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', 'ITJEN', '4');
				$rekomendasi_belum_sesuai = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', 'ITJEN', '2');
				$rekomendasi_belum_tl = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', 'ITJEN', '0');
				$rekomendasi_tidak_tl = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', 'ITJEN', '3');
			} else {
				$rekomendasi = $this->audit_eksternal_model->get_rekomendasi_apip_all('ALL', $records[$i]['id'], 'ALL', '0', 'ALL');
				$rekomendasi_sesuai = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', 'ITJEN', '4');
				$rekomendasi_belum_sesuai = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', 'ITJEN', '2');
				$rekomendasi_belum_tl = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', 'ITJEN', '0');
				$rekomendasi_tidak_tl = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', 'ITJEN', '3');
			}

			$t_temuan_jumlah 				   += $temuan->jumlah_temuan * 1;
			$t_temuan_nilai  				   += $temuan->nilai_temuan * 1;
			$t_rekomendasi_jumlah 			   += $rekomendasi->jumlah_rekomendasi * 1;
			$t_rekomendasi_nilai  			   += $rekomendasi->nilai_rekomendasi * 1;
			$t_rekomendasi_sesuai_jumlah 	   += $rekomendasi_sesuai->jumlah_rekomendasi * 1;
			$t_rekomendasi_sesuai_nilai 	   += $rekomendasi->sesuai_itjen * 1;
			$t_rekomendasi_belum_sesuai_jumlah += $rekomendasi_belum_sesuai->jumlah_rekomendasi * 1;
			$t_rekomendasi_belum_sesuai_nilai  += $rekomendasi->belum_sesuai_itjen * 1;
			$t_rekomendasi_belum_tl_jumlah 	   += $rekomendasi_belum_tl->jumlah_rekomendasi * 1;
			$t_rekomendasi_belum_tl_nilai 	   += $rekomendasi->belum_tl_itjen * 1;
			$t_rekomendasi_tidak_tl_jumlah 	   += $rekomendasi_tidak_tl->jumlah_rekomendasi * 1;
			$t_rekomendasi_tidak_tl_nilai 	   += $rekomendasi->tidak_dapat_tl_itjen * 1;

			//BPK
			$this->db->select("COUNT(distinct a.id) as jumlah_temuan, SUM(distinct a.nilai) as nilai_temuan", false);
			$this->db->from("z_audit_eksternal_temuan a");
			$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.eksternal_temuan_id AND b.deleted = 0");
			$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
			$this->db->join("z_audit_eksternal_rekomendasi d", "b.rekomendasi_id = d.id AND d.deleted = 0");
			$this->db->where("a.eksternal_id", $records[$i]['id']);
			$this->db->where("b.esselon_id", $records[$i]['eselon_id']);
			$this->db->where("a.deleted", 0);
			$temuan_bpk = $this->db->get()->row();

			if ($records[$i]['eselon_kode'] != '') {
				$rekomendasi_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_all('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL');
				$rekomendasi_sesuai_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', 'BPK', '4');
				$rekomendasi_belum_sesuai_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', 'BPK', '2');
				$rekomendasi_belum_tl_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', 'BPK', '0');
				$rekomendasi_tidak_tl_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', $records[$i]['eselon_id'], 'ALL', 'BPK', '3');
			} else {
				$rekomendasi_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_all('ALL', $records[$i]['id'], 'ALL', '0', 'ALL');
				$rekomendasi_sesuai_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', 'BPK', '4');
				$rekomendasi_belum_sesuai_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', 'BPK', '2');
				$rekomendasi_belum_tl_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', 'BPK', '0');
				$rekomendasi_tidak_tl_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $records[$i]['id'], 'ALL', '0', 'ALL', 'BPK', '3');
			}

			$t_temuan_bpk_jumlah 	   			   += $temuan_bpk->jumlah_temuan * 1;
			$t_temuan_bpk_nilai  	   			   += $temuan_bpk->nilai_temuan * 1;
			$t_rekomendasi_bpk_jumlah 	   		   += $rekomendasi_bpk->jumlah_rekomendasi * 1;
			$t_rekomendasi_bpk_nilai  	   		   += $rekomendasi_bpk->nilai_rekomendasi * 1;
			$t_rekomendasi_bpk_sesuai_jumlah 	   += $rekomendasi_sesuai_bpk->jumlah_rekomendasi * 1;
			$t_rekomendasi_bpk_sesuai_nilai 	   += $rekomendasi_bpk->sesuai_bpk * 1;
			$t_rekomendasi_bpk_belum_sesuai_jumlah += $rekomendasi_belum_sesuai_bpk->jumlah_rekomendasi * 1;
			$t_rekomendasi_bpk_belum_sesuai_nilai  += $rekomendasi_bpk->belum_sesuai_bpk * 1;
			$t_rekomendasi_bpk_belum_tl_jumlah 	   += $rekomendasi_belum_tl_bpk->jumlah_rekomendasi * 1;
			$t_rekomendasi_bpk_belum_tl_nilai 	   += $rekomendasi_bpk->belum_tl_bpk * 1;
			$t_rekomendasi_bpk_tidak_tl_jumlah 	   += $rekomendasi_tidak_tl_bpk->jumlah_rekomendasi * 1;
			$t_rekomendasi_bpk_tidak_tl_nilai 	   += $rekomendasi_bpk->tidak_dapat_tl_bpk * 1;

			if ($kategori == 'ITJEN') {
				$show_itjen = true;
				$show_bpk   = false;
			} else if ($kategori == 'BPK') {
				$show_itjen = false;
				$show_bpk   = true;
			} else {
				$show_itjen = true;
				$show_bpk   = true;
			}

			if (trim($records[$i]['eselon_kode']) != '') {
				$eselon_kode = $records[$i]['eselon_kode'];
			} else {
				$eselon_kode = "BLANK";
			}

			if ($show_itjen == true) {
				$excel->getActiveSheet()->setCellValue('A'.$j,$no);
				$excel->getActiveSheet()->setCellValue('B'.$j,$records[$i]['tahun_audit']);
				$excel->getActiveSheet()->setCellValue('C'.$j,$records[$i]['judul']);
				$excel->getActiveSheet()->setCellValue('D'.$j,$eselon_kode);
				$excel->getActiveSheet()->setCellValue('E'.$j,'ITJEN');
				$excel->getActiveSheet()->setCellValue('F'.$j,$rekomendasi->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('G'.$j,$rekomendasi->nilai_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('H'.$j,$rekomendasi_sesuai->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('I'.$j,$rekomendasi->sesuai_itjen * 1);
				$excel->getActiveSheet()->setCellValue('J'.$j,$rekomendasi_belum_sesuai->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('K'.$j,$rekomendasi->belum_sesuai_itjen * 1);
				$excel->getActiveSheet()->setCellValue('L'.$j,$rekomendasi_belum_tl->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('M'.$j,$rekomendasi->belum_tl_itjen * 1);
				$excel->getActiveSheet()->setCellValue('N'.$j,$rekomendasi_tidak_tl->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('O'.$j,$rekomendasi->tidak_dapat_tl_itjen * 1);
				$j = $j + 1;
			}

			if ($show_bpk == true) {
				if ($show_itjen == true) {
					$excel->getActiveSheet()->setCellValue('A'.$j,'');
					$excel->getActiveSheet()->setCellValue('B'.$j,'');
					$excel->getActiveSheet()->setCellValue('C'.$j,'');
					$excel->getActiveSheet()->setCellValue('D'.$j,'');
				} else {
					$excel->getActiveSheet()->setCellValue('A'.$j,$no);
					$excel->getActiveSheet()->setCellValue('B'.$j,$records[$i]['tahun_audit']);
					$excel->getActiveSheet()->setCellValue('C'.$j,$records[$i]['judul']);
					$excel->getActiveSheet()->setCellValue('D'.$j,$eselon_kode);
				}
				$excel->getActiveSheet()->setCellValue('E'.$j,'BPK');
				$excel->getActiveSheet()->setCellValue('F'.$j,$rekomendasi_bpk->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('G'.$j,$rekomendasi_bpk->nilai_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('H'.$j,$rekomendasi_sesuai_bpk->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('I'.$j,$rekomendasi_bpk->sesuai_bpk * 1);
				$excel->getActiveSheet()->setCellValue('J'.$j,$rekomendasi_belum_sesuai_bpk->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('K'.$j,$rekomendasi_bpk->belum_sesuai_bpk * 1);
				$excel->getActiveSheet()->setCellValue('L'.$j,$rekomendasi_belum_tl_bpk->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('M'.$j,$rekomendasi_bpk->belum_tl_bpk * 1);
				$excel->getActiveSheet()->setCellValue('N'.$j,$rekomendasi_tidak_tl_bpk->jumlah_rekomendasi * 1);
				$excel->getActiveSheet()->setCellValue('O'.$j,$rekomendasi_bpk->tidak_dapat_tl_bpk * 1);
				$j = $j + 1;
			}

			$no++;
		}

		$jrow = $j - 1;
		$excel->getActiveSheet()->getStyle('A1:O'.$jrow)->applyFromArray($styleArray);

		ob_start();
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		$xlsData = ob_get_contents();
		ob_end_clean();

		$response['file']    = 'data:application/vnd.ms-excel;base64,'.base64_encode($xlsData);
		$response['status']  = 'success';
		$response['msg']     = 'Rekap Data Tindak Lanjut Rekomendasi Per LHP Unit Kerja telah diexport';
		die(json_encode($response));
	}

	public function eksternal_rekap_pemantauan()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_rekap_pemantauan');
		if ($this->input->post('cari'))
		{
			$tahun 		  = $this->input->post('tahun[]');
			$eksternal_id = $this->input->post('eksternal_id[]');
			$eselon_id    = $this->input->post('eselon_id[]');
		}

		if ($this->input->post('cetak'))
		{
			$this->eksternal_rekap_pemantauan_excel();
		}

		if(count($tahun) > 0)
		{
			$where_tahun = '(';
			for($i=0; $i<count($tahun); $i++)
			{
				if($i == count($tahun)-1)
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] ";
				}
				else
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] OR ";
				}
			}
			$where_tahun .= ')';
		}

		if(count($eksternal_id) > 0)
		{
			$where_eksternal_id = '(';
			for($i=0; $i<count($eksternal_id); $i++)
			{
				if($i == count($eksternal_id)-1)
				{
					$where_eksternal_id .= "a.id = $eksternal_id[$i] ";
				}
				else
				{
					$where_eksternal_id .= "a.id = $eksternal_id[$i] OR ";
				}
			}
			$where_eksternal_id .= ')';
		}

		if(count($eselon_id) > 0)
		{
			$where_eselon_id = '(';
			for($i=0; $i<count($eselon_id); $i++)
			{
				if($i == count($eselon_id)-1)
				{
					$where_eselon_id .= "e.id = $eselon_id[$i] ";
				}
				else
				{
					$where_eselon_id .= "e.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		$this->db->select("a.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, c.id as rekomendasi_satker_id, c.rekomendasi_deskripsi, c.nilai as nilai_rekomendasi, c.sesuai_itjen, c.belum_sesuai_itjen, c.belum_tl_itjen, c.tidak_dapat_tl_itjen, c.sesuai_bpk, c.belum_sesuai_bpk, c.belum_tl_bpk, c.tidak_dapat_tl_bpk, c.status as status_itjen, c.status_bpk, e.id as eselon_id, e.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","c.eksternal_temuan_id = b.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi x","c.rekomendasi_id = x.id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		if (count($tahun) > 0)
		{
			$this->db->where($where_tahun);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where($where_eksternal_id);
		}
		if (count($eselon_id) > 0)
		{
			$this->db->where($where_eselon_id);
		}
		// $this->db->where("b.judul != 'BLANK'");
		$this->db->order_by("e.kode", "ASC");
		$this->db->order_by("a.judul", "ASC");
		$this->db->order_by("a.tahun_audit", "ASC");
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("c.nomor", "ASC");
		$this->db->group_by("c.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
		Template::set('list_lhp', $list_lhp);

		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode ASC")->result();
		foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->kode; }
		Template::set('list_eselon', $list_eselon);

		Template::set('tahun', $tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('toolbar_title','Rekap Laporan Eksternal BPK');
		Template::render('wide_simwas');
	}

	public function laporan_konsep_tp()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Laporan_konsep_tp');
		if ($this->input->post('cari')) {
			$eksternal_id 	   = $this->input->post('eksternal_id');
			$eselon_id    	   = $this->input->post('eselon_id[]');
			$pernyataan   	   = $this->input->post('pernyataan[]');
			$catatan_bpk 	   = $this->input->post('catatan_bpk');
			$tanggal_awal      = $this->input->post('tanggal_awal');
			$tanggal_akhir     = $this->input->post('tanggal_akhir');
			$tanggal_tanggapan = $this->input->post('tanggal_tanggapan');
		} else {
			$tanggal_awal      = date('Y-01-01');
			$tanggal_akhir     = date('Y-12-t');
			$tanggal_tanggapan = 'ALL';
		}

		if(count($eselon_id) > 0) {
			$where_eselon_id = '(';
			for($i=0; $i<count($eselon_id); $i++) {
				if($i == count($eselon_id)-1) {
					$where_eselon_id .= "d.id = $eselon_id[$i] ";
				} else {
					$where_eselon_id .= "d.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		$this->db->select("a.judul as judul_lhp, a.dasar_pemeriksaan as dasar_penugasan, a.tahun_audit as tahun_pemeriksaan, a.instansi_pemeriksaan, b.id as id_temuan, b.judul as judul_temuan, b.nomor as nomor_temuan, b.nilai as nilai_temuan, b.kondisi, b.kriteria, b.sebab, b.akibat, b.nilai as nilai_temuan, c.eselon_id, c.satker_id, d.kode as unit_kerja, e.nama as satuan_kerja", false);
		$this->db->from("z_audit_eksternal_konsep a");
		$this->db->join("z_audit_eksternal_konsep_temuan b","a.id = b.eksternal_konsep_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_konsep_temuan_satker c","b.id = c.eksternal_konsep_temuan_id AND c.deleted = 0");
		$this->db->join("z_manajemen_auditee d","c.eselon_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","c.satker_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $eksternal_id);
		if (count($eselon_id) > 0) {
			$this->db->where($where_eselon_id);
		}
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("d.kode", "ASC");
		$this->db->order_by("e.nama", "ASC");
		$this->db->group_by("b.id");
		$this->db->group_by("c.eselon_id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_lhp[''] = 'Pilih LHP';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal_konsep WHERE deleted = 0 ORDER BY tahun_audit DESC")->result();
		foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
		Template::set('list_lhp', $list_lhp);

		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode ASC")->result();
		foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->kode; }
		Template::set('list_eselon', $list_eselon);

		$list_catatan_bpk = array(
			'ALL' => 'Pilih Semua',
			'1'   => 'Ada Catatan',
			'0'   => 'Belum Ada Catatan',
		);
		Template::set('list_catatan_bpk', $list_catatan_bpk);

		$list_pernyataan = array(
			'0' => 'Belum Ada Pernyataan',
			'1' => 'Sepakat',
			'2' => 'Tidak Sepenuhnya Sepakat',
			'3' => 'Tidak Sepakat',
		);
		Template::set('list_pernyataan', $list_pernyataan);

		Template::set('tahun', $tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('pernyataan', $pernyataan);
		Template::set('catatan_bpk', $catatan_bpk);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('tanggal_tanggapan', $tanggal_tanggapan);
		Template::set('toolbar_title','Rekap Laporan Konsep Temuan Pemeriksaan');
		Template::render('wide_simwas');
	}

	public function eksternal_rekap_pemantauan_excel()
	{
		$tahun 		  = $this->input->post('tahun[]');
		$eksternal_id = $this->input->post('eksternal_id[]');
		$eselon_id    = $this->input->post('eselon_id[]');

		if(count($tahun) > 0)
		{
			$where_tahun = '(';
			for($i=0; $i<count($tahun); $i++)
			{
				if($i == count($tahun)-1)
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] ";
				}
				else
				{
					$where_tahun .= "a.tahun_audit = $tahun[$i] OR ";
				}
			}
			$where_tahun .= ')';
		}

		if(count($eksternal_id) > 0)
		{
			$where_eksternal_id = '(';
			for($i=0; $i<count($eksternal_id); $i++)
			{
				if($i == count($eksternal_id)-1)
				{
					$where_eksternal_id .= "a.id = $eksternal_id[$i] ";
				}
				else
				{
					$where_eksternal_id .= "a.id = $eksternal_id[$i] OR ";
				}
			}
			$where_eksternal_id .= ')';
		}

		if(count($eselon_id) > 0)
		{
			$where_eselon_id = '(';
			for($i=0; $i<count($eselon_id); $i++)
			{
				if($i == count($eselon_id)-1)
				{
					$where_eselon_id .= "e.id = $eselon_id[$i] ";
				}
				else
				{
					$where_eselon_id .= "e.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		$this->db->select("a.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, c.id as rekomendasi_satker_id, c.rekomendasi_deskripsi, c.nilai as nilai_rekomendasi, c.sesuai_itjen, c.belum_sesuai_itjen, c.belum_tl_itjen, c.tidak_dapat_tl_itjen, c.sesuai_bpk, c.belum_sesuai_bpk, c.belum_tl_bpk, c.tidak_dapat_tl_bpk, c.status as status_itjen, c.status_bpk, e.id as eselon_id, e.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","c.eksternal_temuan_id = b.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi x","c.rekomendasi_id = x.id AND x.deleted = 0");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		if (count($tahun) > 0)
		{
			$this->db->where($where_tahun);
		}
		if (count($eksternal_id) > 0)
		{
			$this->db->where($where_eksternal_id);
		}
		if (count($eselon_id) > 0)
		{
			$this->db->where($where_eselon_id);
		}
		// $this->db->where("b.judul != 'BLANK'");
		$this->db->order_by("e.kode", "ASC");
		$this->db->order_by("a.judul", "ASC");
		$this->db->order_by("a.tahun_audit", "ASC");
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("c.nomor", "ASC");
		$this->db->group_by("c.id");
		$result = $this->db->get()->result_array();

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;
		// Settingan awal fil excel
		$excel->getProperties()->setCreator('My Notes Code')
		->setLastModifiedBy('My Notes Code')
		->setTitle("Laporan TLHP Rinci")
		->setDescription("Laporan TLHP Rinci")
		->setKeywords("Laporan TLHP Rinci");

		// table header
		$excel->getActiveSheet()->setCellValue('A1','NO');
		$excel->getActiveSheet()->mergeCells('A1:A3');
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);

		$excel->getActiveSheet()->setCellValue('B1','Eselon I');
		$excel->getActiveSheet()->mergeCells('B1:B3');
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('C1','Temuan Pemeriksaan');
		$excel->getActiveSheet()->mergeCells('C1:E2');
		$excel->getActiveSheet()->setCellValue('C3','Judul');
		$excel->getActiveSheet()->setCellValue('D3','Jml');
		$excel->getActiveSheet()->setCellValue('E3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('F1','Rekomendasi');
		$excel->getActiveSheet()->mergeCells('F1:H2');
		$excel->getActiveSheet()->setCellValue('F3','Uraian');
		$excel->getActiveSheet()->setCellValue('G3','Jml');
		$excel->getActiveSheet()->setCellValue('H3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('I1','Tindak Lanjut Entitas yang Diperiksa');
		$excel->getActiveSheet()->mergeCells('I1:I3');
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(50);

		$excel->getActiveSheet()->setCellValue('J1','Hasil Pemantauan Tindak Lanjut');
		$excel->getActiveSheet()->mergeCells('J1:Q1');
		$excel->getActiveSheet()->setCellValue('J2','Sesuai dengan Rekomendasi');
		$excel->getActiveSheet()->mergeCells('J2:K2');
		$excel->getActiveSheet()->setCellValue('L2','Belum Sesuai dan dalam Proses Tindak Lanjut');
		$excel->getActiveSheet()->mergeCells('L2:M2');
		$excel->getActiveSheet()->setCellValue('N2','Belum Ditindaklanjuti');
		$excel->getActiveSheet()->mergeCells('N2:O2');
		$excel->getActiveSheet()->setCellValue('P2','Tidak Dapat Ditindaklanjuti dgn Alasan yang Sah');
		$excel->getActiveSheet()->mergeCells('P2:Q2');
		$excel->getActiveSheet()->setCellValue('J3','Jml');
		$excel->getActiveSheet()->setCellValue('K3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('L3','Jml');
		$excel->getActiveSheet()->setCellValue('M3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('N3','Jml');
		$excel->getActiveSheet()->setCellValue('O3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('P3','Jml');
		$excel->getActiveSheet()->setCellValue('Q3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('P')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('Q')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('R1','Kesimpulan');
		$excel->getActiveSheet()->mergeCells('R1:R3');
		$excel->getActiveSheet()->getColumnDimension('R')->setWidth(30);

		$excel->getActiveSheet()->setCellValue('S1','Nilai Penyerahan Aset atau Penyetoran Uang ke Kas Negara / Daerah / Perusahaan');
		$excel->getActiveSheet()->mergeCells('S1:S3');
		$excel->getActiveSheet()->getColumnDimension('S')->setWidth(20);
		// end table header

		$excel->getActiveSheet()->getStyle('A1:S3')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:S3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:S3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:S999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getRowDimension('2')->setRowHeight(50);

		$excel->getActiveSheet()->getStyle('A4:A999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A4:A999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('B4:B999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('B4:B999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('C4:C999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('C4:C999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('D4:D999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('D4:D999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('E4:E999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('E4:E999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('F4:F999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('F4:F999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('G4:G999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('G4:G999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('H4:H999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('H4:H999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('I4:I999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('I4:I999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('J4:J999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('J4:J999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('K4:K999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('K4:K999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('L4:L999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('L4:L999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('M4:M999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('M4:M999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('N4:N999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('N4:N999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('O4:O999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('O4:O999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('P4:P999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('P4:P999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('Q4:Q999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('Q4:Q999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('R4:R999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('R4:R999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('S4:S999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('S4:S999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$jumlah_data= count($result);
		$no                           = 1;
		$eselon_kode                  = '';
		$judul_lhp                    = '';
		$judul_temuan                 = '';
		$rekomendasi_deskripsi        = '';

		$t_jml_rekomendasi            = 0;
		$t_nilai_rekomendasi          = 0;
		$t_jml_sesuai_itjen           = 0;
		$t_nilai_sesuai_itjen         = 0;
		$t_jml_belum_sesuai_itjen     = 0;
		$t_nilai_belum_sesuai_itjen   = 0;
		$t_jml_belum_tl_itjen         = 0;
		$t_nilai_belum_tl_itjen       = 0;
		$t_jml_tidak_dapat_tl_itjen   = 0;
		$t_nilai_tidak_dapat_tl_itjen = 0;
		$t_nilai_aset                 = 0;
		$j = 4;

		for ($i=0; $i < $jumlah_data; $i++)
		{
			if ($result[$i]['status_itjen'] == 4)
			{
				$status_sesuai_itjen         = 1;
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = '';
			}
			else if ($result[$i]['status_itjen'] == 2)
			{
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = 1;
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = '';
			}
			else if ($result[$i]['status_itjen'] == 3)
			{
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = 1;
			}
			else
			{
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = 1;
				$status_tidak_dapat_tl_itjen = '';
			}

			$this->db->select("*");
			$this->db->from("z_audit_eksternal_tindak_lanjut");
			$this->db->where("rekomendasi_satker_id",$result[$i]['rekomendasi_satker_id']);
			$this->db->where("deleted",0);
			$this->db->order_by("tanggal","DESC");
			$tindaklanjut = $this->db->get()->result();

			$t_jml_rekomendasi            += 1;
			$t_nilai_rekomendasi          += $result[$i]['nilai_rekomendasi'];
			$t_jml_sesuai_itjen           += $status_sesuai_itjen;
			$t_nilai_sesuai_itjen         += $result[$i]['sesuai_itjen'];
			$t_jml_belum_sesuai_itjen     += $status_belum_sesuai_itjen;
			$t_nilai_belum_sesuai_itjen   += $result[$i]['belum_sesuai_itjen'];
			$t_jml_belum_tl_itjen         += $status_belum_tl_itjen;
			$t_nilai_belum_tl_itjen       += $result[$i]['belum_tl_itjen'];
			$t_jml_tidak_dapat_tl_itjen   += $status_tidak_dapat_tl_itjen;
			$t_nilai_tidak_dapat_tl_itjen += $result[$i]['tidak_dapat_tl_itjen'];
			$t_nilai_aset                 += $result[$i]['sesuai_itjen'];

			if ($judul_lhp != $result[$i]['judul_lhp'])
			{
				if ($i > 0)
				{
					$j = $j + 1;
				}

				$excel->getActiveSheet()->setCellValue('B'.$j, $result[$i]['judul_lhp']);
				$excel->getActiveSheet()->mergeCells('B'.$j.':S'.$j);

				$j = $j + 1;
			}
			else
			{
				$j = $j + 1;
			}

			if ($judul_temuan != $result[$i]['judul_temuan'])
			{
				$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
			}
			if ($judul_temuan != $result[$i]['judul_temuan'])
			{
				$excel->getActiveSheet()->setCellValue('B'.$j,$result[$i]['eselon_kode']);
			}
			if ($judul_temuan != $result[$i]['judul_temuan'])
			{
				$excel->getActiveSheet()->setCellValue('C'.$j,$result[$i]['judul_temuan']);
			}
			if ($judul_temuan != $result[$i]['judul_temuan'])
			{
				$excel->getActiveSheet()->setCellValue('D'.$j,'1');
			}
			if ($judul_temuan != $result[$i]['judul_temuan'])
			{
				$excel->getActiveSheet()->setCellValue('E'.$j,rupiah($result[$i]['nilai_temuan']));
			}

			if (trim($result[$i]['rekomendasi_deskripsi']) != '')
			{
				$uraian_rekomendasi = $wizard_html->toRichTextObject($result[$i]['rekomendasi_deskripsi'].'<br>');
			}
			else
			{
				$uraian_rekomendasi = "\n";
			}
			$excel->getActiveSheet()->setCellValue('F'.$j,$uraian_rekomendasi);

			$excel->getActiveSheet()->setCellValue('G'.$j,rupiah(1));

			$excel->getActiveSheet()->setCellValue('H'.$j,rupiah($result[$i]['nilai_rekomendasi']));

			$uraian_tl = '';
			foreach ($tindaklanjut as $row_tl)
			{
				if (trim($row_tl->deskripsi) != '')
				{
					$uraian_tl .= $wizard_html->toRichTextObject($row_tl->deskripsi);
					$uraian_tl .= "\n";
					$uraian_tl .= "\n";
				}
				else
				{
					$uraian_tl .= "\n";
				}
			}

			$excel->getActiveSheet()->setCellValue('I'.$j,$uraian_tl);
			$excel->getActiveSheet()->setCellValue('J'.$j,$status_sesuai_itjen);
			$excel->getActiveSheet()->setCellValue('K'.$j,rupiah($result[$i]['sesuai_itjen']));
			$excel->getActiveSheet()->setCellValue('L'.$j,$status_belum_sesuai_itjen);
			$excel->getActiveSheet()->setCellValue('M'.$j,rupiah($result[$i]['belum_sesuai_itjen']));
			$excel->getActiveSheet()->setCellValue('N'.$j,$status_belum_tl_itjen);
			$excel->getActiveSheet()->setCellValue('O'.$j,rupiah($result[$i]['belum_tl_itjen']));
			$excel->getActiveSheet()->setCellValue('P'.$j,$status_tidak_dapat_tl_itjen);
			$excel->getActiveSheet()->setCellValue('Q'.$j,rupiah($result[$i]['tidak_dapat_tl_itjen']));
			$excel->getActiveSheet()->setCellValue('R'.$j,'');
			$excel->getActiveSheet()->setCellValue('S'.$j,rupiah($result[$i]['sesuai_itjen']));

			$eselon_kode           = $result[$i]['eselon_kode'];
			$judul_lhp             = $result[$i]['judul_lhp'];
			$judul_temuan          = $result[$i]['judul_temuan'];
			$rekomendasi_deskripsi = $result[$i]['rekomendasi_deskripsi'];
			$j = $j;
		}
		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Laporan TLHP Rinci");
		$excel->setActiveSheetIndex(0);
		$fileName = 'Laporan TLHP Rinci.xlsx';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
		$objWriter->save('php://output');
		exit();
	}

	public function eksternal_rekap_pemantauan_bpk()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_rekap_pemantauan_bpk');
		if ($this->input->post('cari'))
		{
			$eksternal_id = $this->input->post('eksternal_id');
			$status_tl    = $this->input->post('status_tl');
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
		}
		else
		{
			$tanggal_awal  = date('Y-01-01');
			$tanggal_akhir = date('Y-12-t');
		}

		if ($this->input->post('cetak'))
		{
			$eksternal_id = $this->input->post('eksternal_id');
			$status_tl    = $this->input->post('status_tl');
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			Template::redirect($this->module_path.'/eksternal/eksternal_rekap_pemantauan_bpk_excel/'.$eksternal_id.'/'.$status_tl.'/'.$tanggal_awal.'/'.$tanggal_akhir);
		}

		$this->db->select("a.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, c.id as rekomendasi_satker_id, c.rekomendasi_deskripsi, SUM(c.nilai) as nilai_rekomendasi, SUM(c.sesuai_itjen) as sesuai_itjen, SUM(c.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(c.belum_tl_itjen) as belum_tl_itjen, SUM(c.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(c.sesuai_bpk) as sesuai_bpk, SUM(c.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(c.belum_tl_bpk) as belum_tl_bpk, SUM(c.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk, d.id as rekomendasi_id, c.status as status_itjen, c.status_bpk, d.deskripsi as rekomendasi_deskripsi_bpk, e.id as eselon_id, e.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","c.eksternal_temuan_id = b.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d","c.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","c.satker_id = e.id","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x","c.id = x.rekomendasi_satker_id AND x.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $eksternal_id);
		if ($status_tl != 'ALL')
		{
			$this->db->where("x.status", $status_tl);
		}
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("c.nomor", "ASC");
		$this->db->group_by("d.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_lhp[''] = 'Pilih LHP';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
		Template::set('list_lhp', $list_lhp);

		$list_status_tl['ALL'] = 'Pilih Semua';
		$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND deleted = 0 ORDER BY status")->result();
		foreach ($query_status as $row) {
			$list_status_tl[$row->status] = $row->nama;
		}
		Template::set('list_status_tl', $list_status_tl);

		Template::set('eksternal_id', $eksternal_id);
		Template::set('status_tl', $status_tl);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title','Rekapitulasi Laporan Pemantauan TLHP BPK');
		Template::render('wide_simwas');
	}

	public function eksternal_rekap_pemantauan_bpk_excel()
	{
		$eksternal_id  = $this->input->post('eksternal_id');
		$status_tl     = $this->input->post('status_tl');
		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');

		$this->db->select("a.judul as judul_lhp, b.judul as judul_temuan, b.nilai as nilai_temuan, c.id as rekomendasi_satker_id, c.rekomendasi_deskripsi, SUM(c.nilai) as nilai_rekomendasi, SUM(c.sesuai_itjen) as sesuai_itjen, SUM(c.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(c.belum_tl_itjen) as belum_tl_itjen, SUM(c.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(c.sesuai_bpk) as sesuai_bpk, SUM(c.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(c.belum_tl_bpk) as belum_tl_bpk, SUM(c.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk, d.id as rekomendasi_id, c.status as status_itjen, c.status_bpk, d.deskripsi as rekomendasi_deskripsi_bpk, e.id as eselon_id, e.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","c.eksternal_temuan_id = b.id AND c.deleted = 0");
		$this->db->join("z_audit_eksternal_rekomendasi d","c.rekomendasi_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","c.satker_id = e.id","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT");
		$this->db->join("z_audit_eksternal_tindak_lanjut x","c.id = x.rekomendasi_satker_id AND x.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $eksternal_id);
		if ($status_tl != 'ALL')
		{
			$this->db->where("x.status", $status_tl);
		}
		$this->db->order_by("b.nomor", "ASC");
		$this->db->order_by("c.nomor", "ASC");
		$this->db->group_by("d.id");
		$result = $this->db->get()->result_array();

		include APPPATH.'third_party/PHPExcel/PHPExcel.php';
		// Panggil class PHPExcel nya
		$excel = new PHPExcel();
		$wizard_html = new PHPExcel_Helper_HTML;

		// table header
		$excel->getActiveSheet()->setCellValue('A1','NO');
		$excel->getActiveSheet()->mergeCells('A1:A3');
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);

		$excel->getActiveSheet()->setCellValue('B1','Temuan Pemeriksaan');
		$excel->getActiveSheet()->mergeCells('B1:D2');
		$excel->getActiveSheet()->setCellValue('B3','Judul');
		$excel->getActiveSheet()->setCellValue('C3','Jml');
		$excel->getActiveSheet()->setCellValue('D3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('C')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('E1','Rekomendasi');
		$excel->getActiveSheet()->mergeCells('E1:G2');
		$excel->getActiveSheet()->setCellValue('E3','Uraian');
		$excel->getActiveSheet()->setCellValue('F3','Jml');
		$excel->getActiveSheet()->setCellValue('G3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('E')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('F')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('H1','Tindak Lanjut Entitas yang Diperiksa');
		$excel->getActiveSheet()->mergeCells('H1:H3');
		$excel->getActiveSheet()->getColumnDimension('H')->setWidth(50);

		$excel->getActiveSheet()->setCellValue('I1','Hasil Pemantauan Tindak Lanjut');
		$excel->getActiveSheet()->mergeCells('I1:P1');
		$excel->getActiveSheet()->setCellValue('I2','Sesuai dengan Rekomendasi');
		$excel->getActiveSheet()->mergeCells('I2:J2');
		$excel->getActiveSheet()->setCellValue('K2','Belum Sesuai dan dalam Proses Tindak Lanjut');
		$excel->getActiveSheet()->mergeCells('K2:L2');
		$excel->getActiveSheet()->setCellValue('M2','Belum Ditindaklanjuti');
		$excel->getActiveSheet()->mergeCells('M2:N2');
		$excel->getActiveSheet()->setCellValue('O2','Tidak Dapat Ditindaklanjuti dgn Alasan yang Sah');
		$excel->getActiveSheet()->mergeCells('O2:P2');
		$excel->getActiveSheet()->setCellValue('I3','Jml');
		$excel->getActiveSheet()->setCellValue('J3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('K3','Jml');
		$excel->getActiveSheet()->setCellValue('L3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('M3','Jml');
		$excel->getActiveSheet()->setCellValue('N3','Nilai (Rp)');
		$excel->getActiveSheet()->setCellValue('O3','Jml');
		$excel->getActiveSheet()->setCellValue('P3','Nilai (Rp)');
		$excel->getActiveSheet()->getColumnDimension('I')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('K')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('M')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('N')->setWidth(20);
		$excel->getActiveSheet()->getColumnDimension('O')->setWidth(5);
		$excel->getActiveSheet()->getColumnDimension('P')->setWidth(20);

		$excel->getActiveSheet()->setCellValue('Q1','Kesimpulan');
		$excel->getActiveSheet()->mergeCells('Q1:Q3');
		$excel->getActiveSheet()->getColumnDimension('Q')->setWidth(30);

		$excel->getActiveSheet()->setCellValue('R1','Nilai Penyerahan Aset atau Penyetoran Uang ke Kas Negara / Daerah / Perusahaan');
		$excel->getActiveSheet()->mergeCells('R1:R3');
		$excel->getActiveSheet()->getColumnDimension('R')->setWidth(20);


		// end table header
		$excel->getActiveSheet()->getStyle('A1:R3')->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle('A1:R3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:R3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$excel->getActiveSheet()->getStyle('A1:R999')->getAlignment()->setWrapText(true);
		$excel->getActiveSheet()->getRowDimension('2')->setRowHeight(50);

		$excel->getActiveSheet()->getStyle('H4:H999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('H4:H999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('I4:I999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('I4:I999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('J4:J999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('J4:J999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('K4:K999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('K4:K999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('L4:L999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('L4:L999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('M4:M999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('M4:M999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('N4:N999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('N4:N999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('O4:O999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$excel->getActiveSheet()->getStyle('O4:O999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('P4:P999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('P4:P999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('Q4:Q999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$excel->getActiveSheet()->getStyle('Q4:Q999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
		$excel->getActiveSheet()->getStyle('R4:R999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$excel->getActiveSheet()->getStyle('R4:R999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$jumlah_data= count($result);
		$no                           = 1;
		$judul_lhp                    = '';
		$judul_temuan                 = '';
		$rekomendasi_deskripsi        = '';

		$t_jml_rekomendasi            = 0;
		$t_nilai_rekomendasi          = 0;
		$t_jml_sesuai_itjen           = 0;
		$t_nilai_sesuai_itjen         = 0;
		$t_jml_belum_sesuai_itjen     = 0;
		$t_nilai_belum_sesuai_itjen   = 0;
		$t_jml_belum_tl_itjen         = 0;
		$t_nilai_belum_tl_itjen       = 0;
		$t_jml_tidak_dapat_tl_itjen   = 0;
		$t_nilai_tidak_dapat_tl_itjen = 0;
		$t_nilai_aset                 = 0;
		for ($i=0; $i < $jumlah_data; $i++)
		{
			$j = $i+4;

			if ($result[$i]['status_itjen'] == 4)
			{
				$status_sesuai_itjen         = 1;
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = '';
			}
			else if ($result[$i]['status_itjen'] == 2)
			{
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = 1;
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = '';
			}
			else if ($result[$i]['status_itjen'] == 3)
			{
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = '';
				$status_tidak_dapat_tl_itjen = 1;
			}
			else
			{
				$status_sesuai_itjen         = '';
				$status_belum_sesuai_itjen   = '';
				$status_belum_tl_itjen       = 1;
				$status_tidak_dapat_tl_itjen = '';
			}

			$this->db->select("b.*, e.kode as eselon_kode");
			$this->db->from("z_audit_eksternal_satker_rekomendasi a");
			$this->db->join("z_audit_eksternal_tindak_lanjut b","b.rekomendasi_satker_id = a.id AND b.deleted = 0");
			$this->db->join("z_audit_eksternal_rekomendasi c","a.rekomendasi_id = c.id AND c.deleted = 0");
			$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.rekomendasi_id",$result[$i]['rekomendasi_id']);
			$this->db->where("a.deleted",0);
			if ($status_tl != 'ALL')
			{
				$this->db->where("b.status", $status_tl);
			}
			$this->db->where("b.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
			$this->db->order_by("tanggal", "DESC");
			$this->db->order_by("e.kode");
			$tindaklanjut = $this->db->get()->result();

			if ($judul_lhp != $result[$i]['judul_lhp'])
			{
				if ($i > 0)
				{
					$j = $j + 1;
				}

				$excel->getActiveSheet()->setCellValue('B'.$j, $result[$i]['judul_lhp']);
				$excel->getActiveSheet()->mergeCells('B'.$j.':R'.$j);

				$j = $j + 1;
			}
			else
			{
				$j = $j + 1;
			}

			if ($tindaklanjut)
			{
				$t_jml_rekomendasi            += 1;
				$t_nilai_rekomendasi          += $result[$i]['nilai_rekomendasi'];
				$t_jml_sesuai_itjen           += $status_sesuai_itjen;
				$t_nilai_sesuai_itjen         += $result[$i]['sesuai_itjen'];
				$t_jml_belum_sesuai_itjen     += $status_belum_sesuai_itjen;
				$t_nilai_belum_sesuai_itjen   += $result[$i]['belum_sesuai_itjen'];
				$t_jml_belum_tl_itjen         += $status_belum_tl_itjen;
				$t_nilai_belum_tl_itjen       += $result[$i]['belum_tl_itjen'];
				$t_jml_tidak_dapat_tl_itjen   += $status_tidak_dapat_tl_itjen;
				$t_nilai_tidak_dapat_tl_itjen += $result[$i]['tidak_dapat_tl_itjen'];
				$t_nilai_aset                 += $result[$i]['sesuai_itjen'];

				if ($judul_temuan != $result[$i]['judul_temuan'])
				{
					$excel->getActiveSheet()->setCellValue('A'.$j,$no++);
					$excel->getActiveSheet()->getStyle('A4:A999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$excel->getActiveSheet()->getStyle('A4:A999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
				}
				if ($judul_temuan != $result[$i]['judul_temuan'])
				{
					$excel->getActiveSheet()->setCellValue('B'.$j,$result[$i]['judul_temuan']);
					$excel->getActiveSheet()->getStyle('B4:B999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					$excel->getActiveSheet()->getStyle('B4:B999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
				}
				if ($judul_temuan != $result[$i]['judul_temuan'])
				{
					$excel->getActiveSheet()->setCellValue('C'.$j,'1');
					$excel->getActiveSheet()->getStyle('C4:C999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$excel->getActiveSheet()->getStyle('C4:C999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
				}
				if ($judul_temuan != $result[$i]['judul_temuan'])
				{
					$excel->getActiveSheet()->setCellValue('D'.$j,rupiah($result[$i]['nilai_temuan']));
					$excel->getActiveSheet()->getStyle('D4:D999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
					$excel->getActiveSheet()->getStyle('D4:D999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
				}
				$excel->getActiveSheet()->setCellValue('E'.$j,$result[$i]['rekomendasi_deskripsi']);
				$excel->getActiveSheet()->getStyle('E4:E999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$excel->getActiveSheet()->getStyle('E4:E999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

				$excel->getActiveSheet()->setCellValue('F'.$j,rupiah(1));
				$excel->getActiveSheet()->getStyle('F4:F999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				$excel->getActiveSheet()->getStyle('F4:F999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

				$excel->getActiveSheet()->setCellValue('G'.$j,rupiah($result[$i]['nilai_rekomendasi']));
				$excel->getActiveSheet()->getStyle('G4:G999')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
				$excel->getActiveSheet()->getStyle('G4:G999')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

				$uraian_tl = '';
				$eselon_kode = '';
				foreach ($tindaklanjut as $row_tl)
				{
					if ($eselon_kode != $row_tl->eselon_kode)
					{
						$uraian_tl .= $row_tl->eselon_kode."\n";
					}
					$uraian_tl .= tanggal($row_tl->tanggal)."\n";
					if (trim($row_tl->deskripsi) != '')
					{
						$uraian_tl .= $wizard_html->toRichTextObject($row_tl->deskripsi.'<br>');
					}
					else
					{
						$uraian_tl .= "\n";
					}
					$uraian_tl .= $wizard_html->toRichTextObject('<br>');
					$eselon_kode = $result[$i]['eselon_kode'];
				}

				$excel->getActiveSheet()->setCellValue('H'.$j,$uraian_tl);
				$excel->getActiveSheet()->setCellValue('I'.$j,$status_sesuai_itjen);
				$excel->getActiveSheet()->setCellValue('J'.$j,rupiah($result[$i]['sesuai_itjen']));
				$excel->getActiveSheet()->setCellValue('K'.$j,$status_belum_sesuai_itjen);
				$excel->getActiveSheet()->setCellValue('L'.$j,rupiah($result[$i]['belum_sesuai_itjen']));
				$excel->getActiveSheet()->setCellValue('M'.$j,$status_belum_tl_itjen);
				$excel->getActiveSheet()->setCellValue('N'.$j,rupiah($result[$i]['belum_tl_itjen']));
				$excel->getActiveSheet()->setCellValue('O'.$j,$status_tidak_dapat_tl_itjen);
				$excel->getActiveSheet()->setCellValue('P'.$j,rupiah($result[$i]['tidak_dapat_tl_itjen']));
				$excel->getActiveSheet()->setCellValue('Q'.$j,'');
				$excel->getActiveSheet()->setCellValue('R'.$j,rupiah($result[$i]['sesuai_itjen']));

				$judul_lhp             = $result[$i]['judul_lhp'];
				$judul_temuan          = $result[$i]['judul_temuan'];
				$rekomendasi_deskripsi = $result[$i]['rekomendasi_deskripsi'];
				$j = $j;
			}
		}
		// Set judul file excel nya
		$excel->getActiveSheet(0)->setTitle("Rekap Pemantauan TLHP BPK");
		$excel->setActiveSheetIndex(0);
		$fileName = 'Rekapitulasi Laporan Pemantauan TLHP BPK.xls';
		header('Content-Type: application/vnd.ms-excel'); //mime type
		header('Content-Disposition: attachment;filename="'.$fileName.'"');
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$objWriter->save('php://output');
		exit();
	}

	public function eksternal_rekap_tahunan()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_rekap_tahunan');
		if ($this->input->post('cari'))
		{
			$tingkat = $this->input->post('tingkat');
			$status  = $this->input->post('status');
		}
		else
		{
			$tingkat = 0;
			$status  = 'ALL';
		}

		if ($this->session->userdata('role_id') == 1)
		{
			// USER ADMIN
			$inspektorat_id = 'ALL';
			$eselon_id      = 'ALL';
			$satker_id      = 'ALL';
		}
		else if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 8)
		{
			// USER INSPEKTORAT
			$inspektorat_id = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
			$eselon_id      = 'ALL';
			$satker_id      = 'ALL';
		}
		else if ($this->session->userdata('role_id') == 11)
		{
			// USER ESELON 1
			$inspektorat_id = 'ALL';
			$eselon_id      = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
			$satker_id      = 'ALL';
		}
		else if ($this->session->userdata('role_id') == 12)
		{
			// USER OBRIK
			$inspektorat_id = 'ALL';
			$eselon_id      = 'ALL';
			$satker_id      = $this->audit_eksternal_model->cek_obrik($this->auth->user_id());
		}
		else
		{
			$inspektorat_id = 'ALL';
			$eselon_id      = 'ALL';
			$satker_id      = 'ALL';
		}

		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);

		$this->db->select("SUM(a.nilai) as nilai_temuan, COUNT(distinct a.id) as jumlah_temuan, b.tahun_audit", false);
		$this->db->from("z_audit_eksternal_temuan a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.tahun_audit", "DESC");
		$this->db->group_by("b.tahun_audit");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('tingkat', $tingkat);
		Template::set('status', $status);
		Template::set('toolbar_title','Rekapitulasi Tahunan Matriks Pemantauan TLHP');
		Template::render('wide_simwas');
	}

	public function eksternal_rekap_detail_temuan()
	{
		// $this->auth->restrict('Tlhp.Report_eksternal.Eksternal_rekap_tahunan');
		$tahun   = base64_decode($this->uri->segment(4));
		$tingkat = base64_decode($this->uri->segment(5));
		$lhp     = base64_decode($this->uri->segment(6));

		$this->db->select("a.*, b.judul as judul_lhp", false);
		$this->db->from("z_audit_eksternal_temuan a");
		$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		if ($lhp != 'ALL')
		{
			$this->db->where("b.id", $lhp);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.judul","ASC");
		$this->db->order_by("a.nomor","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		if ($tingkat == 1)
		{
			$tingkat_title = '(Tingkat Kementerian)';
		}
		else
		{
			$tingkat_title = '(Tingkat UPT)';
		}

		Template::set('tahun', $tahun);
		Template::set('tingkat', $tingkat);
		Template::set('toolbar_title','Detail Rekapitulasi Matriks Pemantauan TLHP Tahun <b>'.$tahun.'</b> '.$tingkat_title);
		Template::set_view('report_eksternal/detail/eksternal_rekap_temuan');
		Template::render();
	}

	public function eksternal_rekap_detail_rekomendasi()
	{
		// $this->auth->restrict('Tlhp.Report_eksternal.Eksternal_rekap_tahunan');
		$tahun          = base64_decode($this->uri->segment(4));
		$tingkat        = base64_decode($this->uri->segment(5));
		$lhp            = base64_decode($this->uri->segment(6));
		$inspektorat_id = base64_decode($this->uri->segment(7));
		$eselon_id      = base64_decode($this->uri->segment(8));
		$satker_id      = base64_decode($this->uri->segment(9));
		$status_itjen   = base64_decode($this->uri->segment(10));
		$status_bpk     = base64_decode($this->uri->segment(11));

		if ($tingkat == 1)
		{
			$tingkat_title = '(Tingkat Kementerian)';

			$this->db->select("a.*, b.kode as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.nomor_laporan as nomor_laporan, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
			$this->db->from("z_audit_eksternal_satker_rekomendasi a");
			$this->db->join("z_manajemen_auditee b", "a.esselon_id = b.id", "LEFT");
			$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
			$this->db->join("z_audit_eksternal d", "a.eksternal_id = d.id AND d.deleted = 0");
			$this->db->join("z_audit_eksternal_temuan e", "a.eksternal_temuan_id = e.id AND e.deleted = 0");
			$this->db->join("z_audit_eksternal_rekomendasi f", "a.rekomendasi_id = f.id AND f.deleted = 0");
			if ($tahun != 'ALL')
			{
				$this->db->where("d.tahun_audit", $tahun);
			}
			if ($lhp != 'ALL')
			{
				$this->db->where("d.id", $lhp);
			}
			if ($inspektorat_id != 'ALL')
			{
				$this->db->where("c.inspektorat_id", $inspektorat_id);
			}
			if ($eselon_id != 'ALL')
			{
				$this->db->where("a.esselon_id", $eselon_id);
			}
			if ($satker_id != 'ALL')
			{
				$this->db->where("a.satker_id", $satker_id);
			}
			if ($status_itjen != 'ALL')
			{
				$this->db->where("a.status", $status_itjen);
			}
			if ($status_bpk != 'ALL')
			{
				$this->db->where("a.status_bpk", $status_bpk);
			}
			$this->db->where("a.deleted", 0);
			$this->db->group_by("a.rekomendasi_id");
			$this->db->order_by("d.judul", "ASC");
			$this->db->order_by("e.judul", "ASC");
			$this->db->order_by("a.rekomendasi_deskripsi", "ASC");
			$result = $this->db->get()->result();
			Template::set('result', $result);
		}
		else
		{
			$tingkat_title = '(Tingkat UPT)';

			$this->db->select("a.*, b.kode as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.nomor_laporan as nomor_laporan, e.judul as judul_temuan, e.nilai as nilai_temuan", false);
			$this->db->from("z_audit_eksternal_satker_rekomendasi a");
			$this->db->join("z_manajemen_auditee b", "a.esselon_id = b.id", "LEFT");
			$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
			$this->db->join("z_audit_eksternal d", "a.eksternal_id = d.id AND d.deleted = 0");
			$this->db->join("z_audit_eksternal_temuan e", "a.eksternal_temuan_id = e.id AND e.deleted = 0");
			$this->db->join("z_audit_eksternal_rekomendasi f", "a.rekomendasi_id = f.id AND f.deleted = 0");
			if ($tahun != 'ALL')
			{
				$this->db->where("d.tahun_audit", $tahun);
			}
			if ($lhp != 'ALL')
			{
				$this->db->where("d.id", $lhp);
			}
			if ($inspektorat_id != 'ALL')
			{
				$this->db->where("c.inspektorat_id", $inspektorat_id);
			}
			if ($eselon_id != 'ALL')
			{
				$this->db->where("a.esselon_id", $eselon_id);
			}
			if ($satker_id != 'ALL')
			{
				$this->db->where("a.satker_id", $satker_id);
			}
			if ($status_itjen != 'ALL')
			{
				$this->db->where("a.status", $status_itjen);
			}
			if ($status_bpk != 'ALL')
			{
				$this->db->where("a.status_bpk", $status_bpk);
			}
			$this->db->where("a.deleted", 0);
			$this->db->group_by("a.id");
			$this->db->order_by("d.judul", "ASC");
			$this->db->order_by("e.judul", "ASC");
			$this->db->order_by("a.rekomendasi_deskripsi", "ASC");
			$result = $this->db->get()->result();
			Template::set('result', $result);
		}

		Template::set('tahun', $tahun);
		Template::set('tingkat', $tingkat);
		Template::set('toolbar_title','Detail Rekapitulasi Matriks Pemantauan TLHP Tahun <b>'.$tahun.'</b> '.$tingkat_title);
		Template::set_view('report_eksternal/detail/eksternal_rekap_rekomendasi');
		Template::render();
	}

	public function eksternal_rekap_lhp()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_rekap_lhp');
		if ($this->input->post('cari'))
		{
			$tingkat  = $this->input->post('tingkat');
			$tahun    = $this->input->post('tahun');
			$kategori = $this->input->post('kategori');
		}
		else
		{
			$tingkat  = 0;
			$tahun    = 'ALL';
			$kategori = 'ALL';
		}

		if ($this->session->userdata('role_id') == 1)
		{
			// USER ADMIN
			$inspektorat_id = 'ALL';
			$eselon_id      = 'ALL';
			$satker_id      = 'ALL';
		}
		else if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 8)
		{
			// USER INSPEKTORAT
			$inspektorat_id = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
			$eselon_id      = 'ALL';
			$satker_id      = 'ALL';
		}
		else if ($this->session->userdata('role_id') == 11)
		{
			// USER ESELON 1
			$inspektorat_id = 'ALL';
			$eselon_id      = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
			$satker_id      = 'ALL';
		}
		else if ($this->session->userdata('role_id') == 12)
		{
			// USER OBRIK
			$inspektorat_id = 'ALL';
			$eselon_id      = 'ALL';
			$satker_id      = $this->audit_eksternal_model->cek_obrik($this->auth->user_id());
		}
		else
		{
			$inspektorat_id = 'ALL';
			$eselon_id      = 'ALL';
			$satker_id      = 'ALL';
		}

		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);

		$this->db->select("SUM(a.nilai) as nilai_temuan, COUNT(distinct a.id) as jumlah_temuan, a.eksternal_id, b.tahun_audit, b.judul as judul_lhp", false);
		$this->db->from("z_audit_eksternal_temuan a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		$this->db->order_by("b.tahun_audit", "DESC");
		$this->db->order_by("b.judul", "DESC");
		$this->db->group_by("b.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('tingkat', $tingkat);
		Template::set('tahun', $tahun);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Rekapitulasi LHP Matriks Pemantauan TLHP');
		Template::render('wide_simwas');
	}

	public function eksternal_summary_rekap()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_summary_rekap');
		if ($this->input->post('cari'))
		{
			$tahun 		  = $this->input->post('tahun[]');
			$eksternal_id = $this->input->post('eksternal_id[]');
			$eselon_id    = $this->input->post('eselon_id[]');
			$kategori     = $this->input->post('kategori');
		}
		else
		{
			$kategori     = 'ALL';
		}

		if(count($tahun) > 0)
		{
			$where_tahun = '(';
			for($i=0; $i<count($tahun); $i++)
			{
				if($i == count($tahun)-1)
				{
					$where_tahun .= "x.tahun_audit = $tahun[$i] ";
				}
				else
				{
					$where_tahun .= "x.tahun_audit = $tahun[$i] OR ";
				}
			}
			$where_tahun .= ')';
		}

		if(count($eksternal_id) > 0)
		{
			$where_eksternal_id = '(';
			for($i=0; $i<count($eksternal_id); $i++)
			{
				if($i == count($eksternal_id)-1)
				{
					$where_eksternal_id .= "x.id = $eksternal_id[$i] ";
				}
				else
				{
					$where_eksternal_id .= "x.id = $eksternal_id[$i] OR ";
				}
			}
			$where_eksternal_id .= ')';
		}

		if(count($eselon_id) > 0)
		{
			$where_eselon_id = '(';
			for($i=0; $i<count($eselon_id); $i++)
			{
				if($i == count($eselon_id)-1)
				{
					$where_eselon_id .= "e.id = $eselon_id[$i] ";
				}
				else
				{
					$where_eselon_id .= "e.id = $eselon_id[$i] OR ";
				}
			}
			$where_eselon_id .= ')';
		}

		$this->db->select("a.*, e.id as eselon_id, e.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		if (count($eselon_id) > 0)
		{
			$this->db->where($where_eselon_id);
		}
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
		Template::set('list_lhp', $list_lhp);

		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode ASC")->result();
		foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->kode; }
		Template::set('list_eselon', $list_eselon);

		Template::set('tahun', $tahun);
		Template::set('where_tahun', $where_tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('where_eksternal_id', $where_eksternal_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('where_eselon_id', $where_eselon_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Ringkasan Data TLHP BPK');
		Template::render('wide_simwas');
	}

	public function eksternal_eselon1()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_eselon1');
		if ($this->input->post('cari'))
		{
			$tahun = $this->input->post('tahun');
		}
		else
		{
			$tahun = date('Y');
		}

		$this->db->select("a.*, c.judul, c.id as eksternal_id, c.tahun_audit, d.nama as satker", false);
		$this->db->from("z_audit_eksternal_satker a");
		$this->db->join("z_audit_eksternal_temuan b","a.temuan_id = b.id");
		$this->db->join("z_audit_eksternal c","b.eksternal_id = c.id");
		$this->db->join("z_manajemen_auditee d","a.satker_id = d.id");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($tahun != 'ALL')
		{
			$this->db->where("c.tahun_audit", $tahun);
		}
		$this->db->group_by("a.satker_id");
		$this->db->group_by("c.id");
		$this->db->order_by("satker");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Rekap Laporan Eselon I');
		Template::render('wide_simwas');
	}

	public function eksternal_obrik()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_obrik');
		if ($this->input->post('cari'))
		{
			$tahun = $this->input->post('tahun');
		}
		else
		{
			$tahun = date('Y');
		}

		$this->db->select("a.*, b.judul, b.id as eksternal_id, b.tahun_audit, c.nama as satker", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id");
		$this->db->join("z_manajemen_auditee c","a.satker_id = c.id");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		$this->db->group_by("a.satker_id");
		$this->db->group_by("b.id");
		$this->db->order_by("satker");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Rekap Laporan Obrik');
		Template::render('wide_simwas');
	}

	public function eksternal_capaian_kinerja()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_capaian_kinerja');
		if ($this->input->post('cari'))
		{
			$tahun         = $this->input->post('tahun');
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
			$eselon_id     = $this->input->post('eselon_id');
			$status        = $this->input->post('status');
			$eksternal_id  = $this->input->post('eksternal_id[]');
			$lhp_id 	   = $this->input->post('lhp_id');
		}
		else
		{
			$tahun         = date('');
			$tanggal_awal  = date('Y-01-01');
			$tanggal_akhir = date('Y-12-t');
			$status        = 'ALL';
			$eselon_id     = 'ALL';
			$lhp_id 	   = 'ALL';
		}

		if ($this->session->userdata('role_id') == 11)
		{
			$eselon_id = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
			$this->db->select("e.*", false);
			$this->db->from("z_audit_eksternal a");
			$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
			$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("d.esselon_id", $eselon_id);
			$this->db->order_by("e.kode", "ASC");
			$this->db->group_by("e.id");
			$query_unit_kerja = $this->db->get()->result();
			foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->kode; }
			Template::set('list_unit_kerja', $list_unit_kerja);

			$this->db->select("a.*", false);
			$this->db->from("z_audit_eksternal a");
			$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
			$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("d.esselon_id", $eselon_id);
			$this->db->order_by("a.tahun_audit", "DESC");
			$this->db->group_by("a.id");
			$query_lhp = $this->db->get()->result();
			foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
			Template::set('list_lhp', $list_lhp);

			$this->db->select("a.*", false);
			$this->db->from("z_audit_eksternal a");
			$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
			$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("d.esselon_id", $eselon_id);
			$this->db->order_by("a.tahun_audit", "DESC");
			$this->db->group_by("a.id");
			$query_lhp2 = $this->db->get()->result();
			$list_lhp2['ALL'] = 'Pilih Semua';
			foreach ($query_lhp2 as $row) { $list_lhp2[$row->id] = $row->judul; }
			Template::set('list_lhp2', $list_lhp2);
		} else if ($this->session->userdata('role_id') == 4) {
			$inspektorat_id = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
			$this->db->select("e.*", false);
			$this->db->from("z_audit_eksternal a");
			$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
			$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			// $this->db->where("d.esselon_id", $eselon_id);
			$this->db->where("e.inspektorat_id", $inspektorat_id);
			$this->db->order_by("e.kode", "ASC");
			$this->db->group_by("e.id");
			$query_unit_kerja = $this->db->get()->result();
			$list_unit_kerja['ALL'] = 'Pilih Semua';
			foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->kode; }
			Template::set('list_unit_kerja', $list_unit_kerja);

			$this->db->select("a.*", false);
			$this->db->from("z_audit_eksternal a");
			$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
			$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			// $this->db->where("d.esselon_id", $eselon_id);
			$this->db->where("e.inspektorat_id", $inspektorat_id);
			$this->db->order_by("a.tahun_audit", "DESC");
			$this->db->group_by("a.id");
			$query_lhp = $this->db->get()->result();
			foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
			Template::set('list_lhp', $list_lhp);

			$this->db->select("a.*", false);
			$this->db->from("z_audit_eksternal a");
			$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
			$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
			$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
			$this->db->where("a.deleted", 0);
			// $this->db->where("d.esselon_id", $eselon_id);
			$this->db->where("e.inspektorat_id", $inspektorat_id);
			$this->db->order_by("a.tahun_audit", "DESC");
			$this->db->group_by("a.id");
			$query_lhp2 = $this->db->get()->result();
			$list_lhp2['ALL'] = 'Pilih Semua';
			foreach ($query_lhp2 as $row) { $list_lhp2[$row->id] = $row->judul; }
			Template::set('list_lhp2', $list_lhp2);
		}
		else
		{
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
			foreach ($query_unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->kode; }
			Template::set('list_unit_kerja', $list_unit_kerja);

			$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
			foreach ($query_lhp as $row) { $list_lhp[$row->id] = $row->judul; }
			Template::set('list_lhp', $list_lhp);

			$list_lhp2['ALL'] = 'Pilih Semua';
			$query_lhp2 = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
			foreach ($query_lhp2 as $row) { $list_lhp2[$row->id] = $row->judul; }
			Template::set('list_lhp2', $list_lhp2);
		}

		$inspektorat_id = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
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
		if ($this->session->userdata('role_id') == 4) {
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL') {
			if ($eselon_id == '') {
				$this->db->where("c.eselon_id", '0');
			} else {
				$this->db->where("e.id", $eselon_id);
			}
		}
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$unit_kerja = $this->db->get()->result();
		Template::set('unit_kerja', $unit_kerja);

		$list_status = array(
			'0' => 'ITJEN',
			'1' => 'BPK',
		);
		Template::set('list_status', $list_status);

		Template::set('tahun', $tahun);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('eselon_id', $eselon_id);
		Template::set('status', $status);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('lhp_id', $lhp_id);
		Template::set('toolbar_title','Rekap Laporan Capaian Kinerja');
		Template::render();
	}

	public function eksternal_capaian_kinerja_detail()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_capaian_kinerja');
		$kategori           = base64_decode($this->uri->segment(4));
		$tahun              = base64_decode($this->uri->segment(5));
		$val_eselon_id      = base64_decode($this->uri->segment(6));
		$tanggal_awal       = base64_decode($this->uri->segment(7));
		$tanggal_akhir      = base64_decode($this->uri->segment(8));
		$status             = base64_decode($this->uri->segment(9));
		$lhp_id       		= base64_decode($this->uri->segment(10));
		$eksternal_id       = base64_decode($this->uri->segment(11));
		$where_eksternal_id = base64_decode($this->uri->segment(12));

		if ($kategori == 'sebelum')
		{
			$result = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sebelum_result($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id);
			Template::set_view('report_eksternal/detail/eksternal_capaian_kinerja_sesudah');
		}
		else if ($kategori == 'sesudah')
		{
			$result = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah_result($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id);
			Template::set_view('report_eksternal/detail/eksternal_capaian_kinerja_sesudah');
		}
		else if ($kategori == 'sesudah2')
		{
			$result = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah2_result($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id);
			Template::set_view('report_eksternal/detail/eksternal_capaian_kinerja_sesudah');
		}
		Template::set('result', $result);
		Template::set('toolbar_title','Rincian Laporan Capaian Kinerja');
		Template::render();
	}

	public function eksternal_capaian_kinerja_parameter()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_capaian_kinerja');

		$this->db->select("a.*, b.kode as unit_kerja", false);
		$this->db->from("z_audit_eksternal_capaian_kinerja a");
		$this->db->join("z_manajemen_auditee b","a.eselon_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tahun", "ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("e.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$unit_kerja = $this->db->get()->result();
		Template::set('unit_kerja', $unit_kerja);

		if ($this->input->post('simpan_parameter'))
		{
			$capaian_id            = $this->input->post('capaian_id');
			$tahun_capaian         = $this->input->post('tahun_capaian');
			$eselon_id             = $this->input->post('eselon_id');
			$belum_sesuai_jumlah   = $this->input->post('belum_sesuai_jumlah');
			$belum_sesuai_nilai    = $this->input->post('belum_sesuai_nilai');
			$belum_tl_jumlah       = $this->input->post('belum_tl_jumlah');
			$belum_tl_nilai        = $this->input->post('belum_tl_nilai');
			$persentase_target     = $this->input->post('persentase_target');
			$persentase_target2    = $this->input->post('persentase_target2');

			$jumlah = COUNT($eselon_id);
			if ($jumlah > 0)
			{
				for ($i=0; $i < $jumlah; $i++)
				{
					if ($eselon_id[$i] == '')
					{
						$eselon_id_val = 0;
					}
					else
					{
						$eselon_id_val = $eselon_id[$i];
					}

					$data = array(
						"tahun"                 => $tahun_capaian,
						"eselon_id"             => $eselon_id_val,
						"belum_sesuai_jumlah"   => (float)str_replace('.', '', $belum_sesuai_jumlah[$i]),
						"belum_sesuai_nilai"    => (float)str_replace('.', '', $belum_sesuai_nilai[$i]),
						"belum_tl_jumlah"       => (float)str_replace('.', '', $belum_tl_jumlah[$i]),
						"belum_tl_nilai"        => (float)str_replace('.', '', $belum_tl_nilai[$i]),
						"persentase_target"     => (float)str_replace('.', '', $persentase_target[$i]),
						"persentase_target2"    => (float)str_replace('.', '', $persentase_target2[$i]),
					);

					if ($capaian_id[$i] != '')
					{
						$data['modified_by']       = $this->auth->user_id();
						$data['modified_username'] = $this->auth->user_name();
						$data['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $capaian_id[$i]);
						$hasil = $this->db->update("z_audit_eksternal_capaian_kinerja", $data);
					}
					else
					{
						$data['created_by']       = $this->auth->user_id();
						$data['created_username'] = $this->auth->user_name();
						$data['created_on']       = date('Y-m-d H:i:s', time());
						$hasil = $this->audit_eksternal_capaian_kinerja_model->insert($data);
					}
				}
				if ($hasil)
				{
					Template::set_message('Berhasil Menyimpan Parameter Capaian Kinerja', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/eksternal_capaian_kinerja');
				}
				else
				{
					Template::set_message('Gagal Menyimpan Parameter Capaian Kinerja', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/eksternal_capaian_kinerja');
				}
			}
			else
			{
				Template::set_message('Gagal Menambahkan Parameter Capaian Kinerja', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/eksternal_capaian_kinerja');
			}
		}

		Template::set('toolbar_title','Parameter Capaian Kinerja');
		Template::render();
	}

	public function get_capaian_kinerja_parameter()
	{
		$tahun = $this->input->post('tahun');
		$this->db->select('*');
		$this->db->from('z_audit_eksternal_capaian_kinerja');
		$this->db->where('tahun', $tahun);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']    = $data;
		}
		else
		{
			$result['status'] = 'error';
			$result['data']    = null;
		}
		die(json_encode($result));
	}

	public function eksternal_capaian_1persen()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_capaian_1persen');
		if ($this->input->post('cari'))
		{
			$eselon_id    = $this->input->post('eselon_id');
			$eksternal_id = $this->input->post('eksternal_id');
		}
		else
		{
			if ($this->auth->role_id() == 11) {
				$eselon_id = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
			} else {
				$eselon_id = 'ALL';
			}
			$eksternal_id = '';
		}

		$unit_id = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal");
		$this->db->where("id", $eksternal_id);
		$lhp = $this->db->get()->row();
		if ($lhp)
		{
			$tahun = !empty($lhp->tahun_anggaran) ? $lhp->tahun_anggaran : $lhp->tahun_audit;
		}
		else
		{
			$tahun = null;
		}

		// 1. Ambil daftar Unit Kerja (Eselon I) yang memiliki data LHP
		$this->db->select("e.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c", "a.id = c.eksternal_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee d", "c.satker_id = d.id", "LEFT");
		$this->db->join("z_manajemen_auditee e", "d.esselon_id = e.id", "LEFT");
		$this->db->where("a.deleted", 0);
		if ($this->auth->role_id() == 11) {
			$this->db->where("d.esselon_id", $unit_id);
		}
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$query_unit_kerja = $this->db->get()->result();
		$list_unit_kerja['ALL'] = 'Pilih Semua';
		foreach ($query_unit_kerja as $row) {
			if ($row->id != '') {
				$list_unit_kerja[$row->id] = $row->kode;
			}
		}
		Template::set('list_unit_kerja', $list_unit_kerja);

		// 2. Ambil daftar LHP sesuai Unit Kerja ($eselon_id) yang dipilih
		$list_lhp[''] = 'Pilih LHP';
		$this->db->select("a.id, a.judul, a.tahun_audit", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c", "a.id = c.eksternal_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee d", "c.satker_id = d.id", "LEFT");
		$this->db->join("z_manajemen_auditee e", "d.esselon_id = e.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("c.id IS NOT NULL", null, false); // Hanya LHP yang memiliki rekomendasi pada satker

		if ($eselon_id != 'ALL' && $eselon_id != '') {
			$this->db->where("e.id", $eselon_id);
		} else if ($this->auth->role_id() == 11) {
			$this->db->where("d.esselon_id", $unit_id);
		}

		$this->db->group_by("a.id");
		$this->db->order_by("a.tahun_audit", "DESC");
		$this->db->order_by("a.id", "DESC");
		$query_lhp = $this->db->get()->result();

		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		// 3. Query untuk menampilkan baris tabel Unit Kerja
		$this->db->select("e.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c", "a.id = c.eksternal_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee d", "c.satker_id = d.id", "LEFT");
		$this->db->join("z_manajemen_auditee e", "d.esselon_id = e.id", "LEFT");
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
		} else {
			if ($this->auth->role_id() == 11) {
				$this->db->where("d.esselon_id", $unit_id);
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
		Template::set('toolbar_title', 'Rekap Laporan Capaian Target 1%');
		Template::render();
	}

	// Fungsi AJAX untuk memfilter dropdown LHP berdasarkan Unit Kerja yang dipilih
	public function get_lhp_by_eselon()
	{
		$eselon_id = $this->input->post('eselon_id');
		$unit_id   = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());

		$this->db->select("a.id, a.judul, a.tahun_audit", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b", "a.id = b.eksternal_id AND b.deleted = 0", "LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c", "a.id = c.eksternal_id AND c.deleted = 0", "LEFT");
		$this->db->join("z_manajemen_auditee d", "c.satker_id = d.id", "LEFT");
		$this->db->join("z_manajemen_auditee e", "d.esselon_id = e.id", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("c.id IS NOT NULL", null, false);

		if ($eselon_id != 'ALL' && $eselon_id != '') {
			$this->db->where("e.id", $eselon_id);
		} else if ($this->auth->role_id() == 11) {
			$this->db->where("d.esselon_id", $unit_id);
		}

		$this->db->group_by("a.id");
		$this->db->order_by("a.tahun_audit", "DESC");
		$this->db->order_by("a.id", "DESC");
		$result = $this->db->get()->result();

		echo json_encode($result);
	}

	public function get_lhp_by_tahun() {
        $tahun = $this->input->post('tahun');
        
        $this->db->select("id, judul");
        $this->db->from("z_audit_eksternal");
        $this->db->where("deleted", 0);
        
        // Filter berdasarkan tahun jika tahun tidak kosong / bukan "Pilih Tahun"
        if (!empty($tahun)) {
            $this->db->where("tahun_audit", $tahun); 
        }
        
        $this->db->order_by("id", "DESC");
        $query = $this->db->get()->result();

        if ($query) {
            echo json_encode(['status' => 'success', 'data' => $query]);
        } else {
            echo json_encode(['status' => 'error', 'data' => []]);
        }
    }

	public function eksternal_capaian_1persen_parameter()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Eksternal_capaian_1persen');

		$this->db->select("a.*, b.kode as unit_kerja", false);
		$this->db->from("z_audit_eksternal_capaian_1persen a");
		$this->db->join("z_manajemen_auditee b","a.eselon_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.tahun", "ASC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("e.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$unit_kerja = $this->db->get()->result();
		Template::set('unit_kerja', $unit_kerja);

		if ($this->input->post('simpan_parameter'))
		{
			$capaian_id            = $this->input->post('capaian_id');
			$tahun_capaian         = $this->input->post('tahun_capaian');
			$eselon_id             = $this->input->post('eselon_id');
			$realisasi_anggaran    = $this->input->post('realisasi_anggaran');

			$jumlah = COUNT($eselon_id);
			if ($jumlah > 0)
			{
				for ($i=0; $i < $jumlah; $i++)
				{
					if ($eselon_id[$i] == '')
					{
						$eselon_id_val = 0;
					}
					else
					{
						$eselon_id_val = $eselon_id[$i];
					}

					$data = array(
						"tahun"                 => $tahun_capaian,
						"eselon_id"             => $eselon_id_val,
						"realisasi_anggaran"    => $realisasi_anggaran[$i] * 1,
					);

					if ($capaian_id[$i] != '')
					{
						$data['modified_by']       = $this->auth->user_id();
						$data['modified_username'] = $this->auth->user_name();
						$data['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $capaian_id[$i]);
						$hasil = $this->db->update("z_audit_eksternal_capaian_1persen", $data);
					}
					else
					{
						$data['created_by']       = $this->auth->user_id();
						$data['created_username'] = $this->auth->user_name();
						$data['created_on']       = date('Y-m-d H:i:s', time());
						$hasil = $this->audit_eksternal_capaian_1persen_model->insert($data);
					}
				}
				if ($hasil)
				{
					Template::set_message('Berhasil Menyimpan Parameter Realisasi Anggaran', 'success');
					Template::redirect($this->module_path . $this->controller_path . '/eksternal_capaian_1persen');
				}
				else
				{
					Template::set_message('Gagal Menyimpan Parameter Realisasi Anggaran', 'error');
					Template::redirect($this->module_path . $this->controller_path . '/eksternal_capaian_1persen');
				}
			}
			else
			{
				Template::set_message('Gagal Menambahkan Parameter Realisasi Anggaran', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/eksternal_capaian_1persen');
			}
		}

		Template::set('toolbar_title','Parameter Realisasi Anggaran');
		Template::render();
	}

	public function laporan_penyelesaian_tl()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Laporan_penyelesaian_tl');

		$tahun  	  = date('Y');
		$eksternal_id = 'ALL';
		$eselon_id    = 'ALL';
		$status       = 'ALL';
		$status_bpk   = 'ALL';

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
			date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
			date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
			date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
			date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
			date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
			date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
			date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
			date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
			date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
			date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
			date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
			date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
			date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
			date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
				$cek_obrik   = $this->audit_eksternal_model->cek_obrik($this->auth->user_id());
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				if ($this->session->userdata('role_id') == 11) {
					$eselon_id = $cek_auditee;
					if ($eselon_id != '' || $eselon_id != '0') {
						$list_satker['ALL'] = 'Pilih Semua';
						$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
						foreach ($query_satker as $row) {
							$list_satker[$row->id] = $row->nama;
						}
						Template::set('list_satker', $list_satker);
					}
				} else {
					$satker = $cek_obrik;
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND id = '$satker' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$list_lhp['ALL'] = 'Pilih Semua';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		$list_status = array(
			'ALL' => 'Pilih Semua',
			'0' => 'Belum Ditindaklanjuti',
			'2' => 'Belum Sesuai',
			'3' => 'Tidak Dapat Ditindaklanjuti',
			'4' => 'Sesuai',
		);
		Template::set('list_status', $list_status);

		Template::set('tahun', $tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('status', $status);
		Template::set('status_bpk', $status_bpk);

		Template::set('toolbar_title','Laporan Penyelesaian Tindak Lanjut');
		Template::render();
	}

	public function laporan_penyelesaian_tl_rekomendasi()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Laporan_penyelesaian_tl');
		$tahun        = $this->input->post('tahun');
		$eksternal_id = $this->input->post('eksternal_id');
		$eselon_id    = $this->input->post('eselon_id');
		$status       = $this->input->post('status');
		$status_bpk   = $this->input->post('status_bpk');

		$result = $this->audit_eksternal_model->get_penyelesaian_rekomendasi($tahun, $eksternal_id, $eselon_id, $status, $status_bpk, 'ALL');
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('status', $status);
		Template::set('status_bpk', $status_bpk);

		Template::set_view('report_eksternal/widget/laporan_penyelesaian_tl_rekomendasi');
		Template::render();
	}

	public function laporan_penyelesaian_tl_unit_kerja()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Laporan_penyelesaian_tl');
		$tahun        = $this->input->post('tahun');
		$eksternal_id = $this->input->post('eksternal_id');
		$eselon_id    = $this->input->post('eselon_id');
		$status       = $this->input->post('status');
		$status_bpk   = $this->input->post('status_bpk');

		$result = $this->audit_eksternal_model->get_penyelesaian_unit_kerja($tahun, $eksternal_id, $eselon_id, $status, $status_bpk, 'ALL');
		Template::set('result', $result);

		if ($status != 'ALL' && $status_bpk != 'ALL') {
			$status_nama 	 = $this->mapping_status($status)['status'];
			$status_bpk_nama = $this->mapping_status($status_bpk)['status'];
			$status_rekomendasi = array(
				$status 	=> $status_nama, 
				$status_bpk => $status_bpk_nama, 
			);
		} else if ($status != 'ALL' && $status_bpk == 'ALL') {
			$status_nama 	 = $this->mapping_status($status)['status'];
			$status_rekomendasi = array(
				$status 	=> $status_nama, 
			);
		} else if ($status == 'ALL' && $status_bpk != 'ALL') {
			$status_bpk_nama = $this->mapping_status($status_bpk)['status'];
			$status_rekomendasi = array(
				$status_bpk => $status_bpk_nama, 
			);
		} else {
			$status_rekomendasi = array(
				'4' => 'Sesuai', 
				'2' => 'Belum Sesuai', 
				'0' => 'Belum Ditindaklanjuti', 
				'3' => 'Tidak Dapat Ditindaklanjuti', 
			);
		}
		Template::set('status_rekomendasi', $status_rekomendasi);

		Template::set('tahun', $tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('status', $status);
		Template::set('status_bpk', $status_bpk);

		Template::set_view('report_eksternal/widget/laporan_penyelesaian_tl_unit_kerja');
		Template::render();
	}

	public function laporan_penyelesaian_tl_lhp()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Laporan_penyelesaian_tl');
		$tahun        = $this->input->post('tahun');
		$eksternal_id = $this->input->post('eksternal_id');
		$eselon_id    = $this->input->post('eselon_id');
		$status       = $this->input->post('status');
		$status_bpk   = $this->input->post('status_bpk');

		$result = $this->audit_eksternal_model->get_penyelesaian_lhp($tahun, $eksternal_id, $eselon_id, $status, $status_bpk, 'ALL');
		Template::set('result', $result);

		if ($status != 'ALL' && $status_bpk != 'ALL') {
			$status_nama 	 = $this->mapping_status($status)['status'];
			$status_bpk_nama = $this->mapping_status($status_bpk)['status'];
			$status_rekomendasi = array(
				$status 	=> $status_nama, 
				$status_bpk => $status_bpk_nama, 
			);
		} else if ($status != 'ALL' && $status_bpk == 'ALL') {
			$status_nama 	 = $this->mapping_status($status)['status'];
			$status_rekomendasi = array(
				$status 	=> $status_nama, 
			);
		} else if ($status == 'ALL' && $status_bpk != 'ALL') {
			$status_bpk_nama = $this->mapping_status($status_bpk)['status'];
			$status_rekomendasi = array(
				$status_bpk => $status_bpk_nama, 
			);
		} else {
			$status_rekomendasi = array(
				'4' => 'Sesuai', 
				'2' => 'Belum Sesuai', 
				'0' => 'Belum Ditindaklanjuti', 
				'3' => 'Tidak Dapat Ditindaklanjuti', 
			);
		}
		Template::set('status_rekomendasi', $status_rekomendasi);

		Template::set('tahun', $tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('status', $status);
		Template::set('status_bpk', $status_bpk);

		Template::set_view('report_eksternal/widget/laporan_penyelesaian_tl_lhp');
		Template::render();
	}

	public function laporan_opini_bpk()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Laporan_opini_bpk');

		$tahun  	= date('Y');
		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
			date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
			date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
			date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
			date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
			date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
			date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
			date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
			date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
			date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
			date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
			date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
			date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
			date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
			date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_opini_bpk");
		$this->db->where("deleted", 0);
		$this->db->order_by("tahun");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Daftar Perolehan Opini BPK atas Laporan Keuangan Kementerian Transmigrasi');
		Template::render();
	}

	public function laporan_opini_bpk_manage()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Laporan_opini_bpk');
		$id = base64_decode($this->uri->segment(4));

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
			date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
			date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
			date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
			date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
			date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
			date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
			date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
			date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
			date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
			date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
			date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
			date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
			date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
			date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_opini = array(
			'' 	  => 'Pilih Opini', 
			'WTP' => 'Wajar Tanpa Pengecualian', 
			'WDP' => 'Wajar Dengan Pengecualian', 
			'TMP' => 'Tidak Memberikan Pendapat', 
			'TW'  => 'Tidak Wajar', 
		);
		Template::set('list_opini', $list_opini);

		$this->db->select("*", false);
		$this->db->from("z_audit_eksternal_opini_bpk");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		                if ($this->input->post('submit'))
                {
                        $id         = $this->input->post('id');
                        $tahun      = $this->input->post('tahun');
                        $opini      = $this->input->post('opini');
                        $keterangan = $this->input->post('keterangan');

                        // Cegah duplikat tahun yang sama (kecuali baris yang sedang diedit)
                        $this->db->from("z_audit_eksternal_opini_bpk");
                        $this->db->where("tahun", $tahun);
                        $this->db->where("deleted", 0);
                        if ($id != '') {
                                $this->db->where("id !=", $id);
                        }
                        if ($this->db->count_all_results() > 0) {
                                Template::set_message('Data Opini BPK tahun ' . $tahun . ' sudah ada. Silakan ubah data tahun tersebut.', 'error');
                                Template::redirect($this->module_path . $this->controller_path . '/laporan_opini_bpk');
                        }

                        $data = array(
                                "tahun"      => $tahun,
                                "opini"      => $opini,
                                "keterangan" => $keterangan,
                        );


			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_audit_eksternal_opini_bpk", $data);
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->audit_eksternal_opini_bpk_model->insert($data);
			}

			if ($hasil)
			{
				Template::set_message('Berhasil Menyimpan Opini BPK', 'success');
				Template::redirect($this->module_path . $this->controller_path . '/laporan_opini_bpk');
			}
			else
			{
				Template::set_message('Gagal Menyimpan Opini BPK', 'error');
				Template::redirect($this->module_path . $this->controller_path . '/laporan_opini_bpk');
			}
		}

		Template::set('id', $id);
		Template::set('toolbar_title','Manage Perolehan Opini BPK');
		Template::set_view('report_eksternal/widget/laporan_opini_bpk_manage');
		Template::render();
	}

	public function laporan_opini_bpk_delete()
	{
		$this->auth->restrict('Tlhp.Report_eksternal.Laporan_opini_bpk');
		$id = base64_decode($this->uri->segment(4));

		$data['deleted']           = 1;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_audit_eksternal_opini_bpk", $data);
		if ($hasil)
		{
			Template::set_message('Berhasil Menghapus Opini BPK', 'success');
			Template::redirect($this->module_path . $this->controller_path . '/laporan_opini_bpk');
		}
		else
		{
			Template::set_message('Gagal Menghapus Opini BPK', 'error');
			Template::redirect($this->module_path . $this->controller_path . '/laporan_opini_bpk');
		}
	}

	public function get_capaian_1persen_parameter()
	{
		$tahun = $this->input->post('tahun');
		$this->db->select('*');
		$this->db->from('z_audit_eksternal_capaian_1persen');
		$this->db->where('tahun', $tahun);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']    = $data;
		}
		else
		{
			$result['status'] = 'error';
			$result['data']    = null;
		}
		die(json_encode($result));
	}

	public function mapping_status($status)
	{
		if($status == 1){
			$data['status'] = "On Progress";
			$data['background'] = "#efb300";
		}else if($status == 2){
			$data['status'] = "Belum Sesuai";
			$data['background'] = "#dc3545";
		}else if($status == 3){
			$data['status'] = "Tidak Dapat Ditindak Lanjuti";
			$data['background'] = "#17a2b8";
		}else if($status == 4){
			$data['status'] = "Sesuai";
			$data['background'] = "#28a745";
		}else{
			$data['status'] = "Belum Ditindaklanjuti";
			$data['background'] = "#808080";
		}

		return $data;
	}
}
