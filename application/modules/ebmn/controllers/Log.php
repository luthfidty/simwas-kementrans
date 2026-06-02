<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Log extends Cms_Controller {

	var $module_path = '/ebmn';
	var $controller_path = '/log';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('bmn_model', null, true);
		$this->load->model('bmn_log_model', null, true);
	}

	public function save_bmn_log($kategori, $peminjaman_kode, $pengembalian_kode, $pemeliharaan_kode, $keterangan, $catatan)
	{
		$data = array(
			'kategori'          => $kategori,
			'peminjaman_kode'   => $peminjaman_kode,
			'pengembalian_kode' => $pengembalian_kode,
			'pemeliharaan_kode' => $pemeliharaan_kode,
			'keterangan'        => $keterangan,
			'catatan'           => $catatan,
			"created_by"        => $this->auth->user_id(),
			"created_username"  => $this->auth->user_name(),
			"created_on"        => date('Y-m-d H:i:s')
		);
		
		$this->bmn_log_model->insert($data);
		return true;
	}
}