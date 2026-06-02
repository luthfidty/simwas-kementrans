<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Crm extends Cms_Controller {

	var $module_path = '/crm';
	var $controller_path = '/crm';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
	}

	public function index() 
	{
		$this->auth->restrict('Crm.Crm.Index');

		Template::set('toolbar_title', 'CRM');
		Template::render();
	}
}