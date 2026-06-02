<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan extends Cms_Controller {

	var $module_path = '/ewai';
	var $controller_path = '/laporan';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('wai_diklat_model', null, true);
		$this->load->model('wai_kgb_pegawai_model', null, true);
		$this->load->model('wai_penghargaan_pegawai_model', null, true);
	}

	public function monitoring_jp()
	{
		$this->auth->restrict('Ewai.Laporan.Monitoring_jp');

		$tanggal_awal  = date('Y-01-01');
		$tanggal_akhir = date('Y-m-t');
		$kategori      = 'ALL';
		$nip           = 'ALL';
		$satker        = 'ALL';
		$status        = 'ALL';

		$list_kategori = array(
			'ALL' 		 => 'Pilih Semua',
			'FUNGSIONAL' => 'Diklat Fungsional',
			'STRUKTURAL' => 'Diklat Struktural',
			'TEKNIS'     => 'Diklat Teknis',
		);
		Template::set('list_kategori', $list_kategori);

		$list_pegawai['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->nip] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		$list_satker['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		$list_status = array(
			'ALL' => 'Pilih Semua',
			'1'   => 'Tercapai',
			'0'   => 'Tidak Tercapai',
		);
		Template::set('list_status', $list_status);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori', $kategori);
		Template::set('nip', $nip);
		Template::set('satker', $satker);
		Template::set('status', $status);
		Template::set('toolbar_title','Monitoring Jam Pelajaran');
		Template::render('materialize');
	}

	public function monitoring_jp_list()
	{
		$this->auth->restrict('Ewai.Laporan.Monitoring_jp');

		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');
		$kategori      = $this->input->post('kategori');
		$nip           = $this->input->post('nip');
		$satker        = $this->input->post('satker');
		$status        = $this->input->post('status');

		$result = $this->wai_diklat_model->get_pegawai($nip, $satker);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori', $kategori);
		Template::set('nip', $nip);
		Template::set('satker', $satker);
		Template::set('status', $status);
		Template::set('toolbar_title','Monitoring Jam Pelajaran');
		Template::render();
	}

	public function monitoring_jp_detail()
	{
		$this->auth->restrict('Ewai.Laporan.Monitoring_jp');

		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');
		$kategori      = $this->input->post('kategori');
		$nip           = $this->input->post('nip');
		$nama_pegawai  = $this->input->post('nama_pegawai');
		$satker        = $this->input->post('satker');
		$status        = $this->input->post('status');

		$result = $this->wai_diklat_model->get_list_jp($tanggal_awal, $tanggal_akhir, $kategori, $nip, $satker);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori', $kategori);
		Template::set('nip', $nip);
		Template::set('satker', $satker);
		Template::set('status', $status);
		Template::set('toolbar_title','Rincian Diklat Periode '.tanggal2($tanggal_awal).' s.d. '.tanggal2($tanggal_akhir).' - <b>'.$nama_pegawai.'</b>');
		Template::render();
	}

	public function rekap_diklat()
	{
		$this->auth->restrict('Ewai.Laporan.Rekap_diklat');

		$tanggal_awal  = date('Y-01-01');
		$tanggal_akhir = date('Y-m-t');
		$kategori      = 'ALL';
		$nip           = 'ALL';
		$satker        = 'ALL';

		$list_kategori = array(
			'ALL' 		 => 'Pilih Semua',
			'FUNGSIONAL' => 'Diklat Fungsional',
			'STRUKTURAL' => 'Diklat Struktural',
			'TEKNIS'     => 'Diklat Teknis',
			'KURSUS'     => 'Diklat Kursus',
		);
		Template::set('list_kategori', $list_kategori);

		$list_pegawai['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->nip] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		$list_satker['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori', $kategori);
		Template::set('nip', $nip);
		Template::set('satker', $satker);
		Template::set('toolbar_title','Rekapitulasi Diklat Pegawai');
		// Template::render('wide_simwas');
		Template::render('materialize');
	}

	public function rekap_diklat_list()
	{
		$this->auth->restrict('Ewai.Laporan.Rekap_diklat');

		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');
		$kategori      = $this->input->post('kategori');
		$nip           = $this->input->post('nip');
		$satker        = $this->input->post('satker');
		
		$result = $this->wai_diklat_model->get_list_jp($tanggal_awal, $tanggal_akhir, $kategori, $nip, $satker);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori', $kategori);
		Template::set('nip', $nip);
		Template::set('satker', $satker);
		Template::set('toolbar_title','Monitoring Jam Pelajaran');
		Template::render();
	}

	public function monitoring_kgb()
	{
		$this->auth->restrict('Ewai.Laporan.Monitoring_kgb');

		$tanggal_awal  = date('Y-01-01');
		$tanggal_akhir = date('Y-12-31');

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title','Monitoring Kenaikan Gaji Berkala');
		Template::render('materialize');
	}

	public function monitoring_kgb_list()
	{
		$this->auth->restrict('Ewai.Laporan.Monitoring_kgb');

		$tanggal_awal  = $this->input->post('tanggal_awal');
		$tanggal_akhir = $this->input->post('tanggal_akhir');
		
		$result = $this->wai_kgb_pegawai_model->get_list($tanggal_awal, $tanggal_akhir);
		Template::set('result', $result);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::render();
	}

	public function rekap_penghargaan()
	{
		$this->auth->restrict('Ewai.Laporan.rekap_penghargaan');
		$tahun  = 'ALL';
		Template::set('tahun', $tahun);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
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
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('toolbar_title','Rekap Penghargaan Pegawai');
		Template::render('materialize');
	}

	public function rekap_penghargaan_list()
	{
		$this->auth->restrict('Ewai.Laporan.Rekap_penghargaan');

		$tahun  = $this->input->post('tahun');

		$result = $this->wai_penghargaan_pegawai_model->get_list($tahun);
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::render();
	}
}
