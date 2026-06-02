<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter extends Cms_Controller {

	var $module_path = '/parameter';
	var $controller_path = '/parameter';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
	}
	
	//--------------------------------------------------------------------

	/*
		Method: index()
		
		Displays a list of form data.
	*/
	public function index() 
	{
		$this->view();
	}

	public function view() 
	{
		// $this->auth->restrict('Parameter.Parameter.Index');
		Template::set('toolbar_title','Dashboard Parameter');
		Template::render();
	}

}