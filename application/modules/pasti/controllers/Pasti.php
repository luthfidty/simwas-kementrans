<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti extends Cms_Controller {

	var $module_path = '/pasti';
	var $controller_path = '/pasti';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
	}

	public function index() 
	{
		$this->auth->restrict('Pasti.Pasti.Index');

		Template::redirect($this->module_path.'/dashboard/index');

		Template::set('toolbar_title', 'Pusat Informasi Dan Solusi Seputar Sistem Informasi');
		Template::render('wide_simwas');
	}
}