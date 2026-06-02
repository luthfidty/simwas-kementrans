<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pengawasan extends Cms_Controller {

	var $module_path = '/espj';
	var $controller_path = '/pengawasan';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('spj_model', null, true);
		$this->load->model('spj_non_model', null, true);
		$this->load->model('audit/audit_internal_surat_tugas_model', null, true);
	}

    public function pertanggung_jawaban()
	{
		$this->auth->restrict('Espj.Pengawasan.Pertanggung_jawaban');
		$tanggal_awal  = '2023-01-01';
        $tanggal_akhir = '2023-12-31';

		$result = $this->spj_model->get_penugasan_perjadin_pegawai($tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', 'ALL', 'ALL', 'ALL');
		Template::set('result',$result);

		Template::set('tanggal_awal',$tanggal_awal);
		Template::set('tanggal_akhir',$tanggal_akhir);
		Template::set('toolbar_title','Pertanggung Jawaban Perjalanan Dinas');
		Template::render('wide_simwas');
	}
}
