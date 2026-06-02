<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Portal extends Cms_Controller {

	var $module_path = '/portal';
	var $controller_path = '/portal';

	public function __construct() 
	{
		parent::__construct();
	}

	public function index()
	{
		$this->auth->restrict('Portal.Portal.Index');
		Template::set('toolbar_title', 'Portal Inspektorat Jenderal');
		Template::render('portal');
	}
}