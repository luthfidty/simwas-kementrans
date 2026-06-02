<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Survey extends Cms_Controller {

	var $module_path = '/survey';
	var $controller_path = '/survey';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('survey_model', null, true);
	}

	public function index() 
	{
		$this->auth->restrict('Survey.Survey.Index');
		$result = $this->survey_model->get_survey_all();
		Template::set('result', $result);
		Template::set('toolbar_title', 'Dashboard Survey Online');
		Template::render();
	}
}