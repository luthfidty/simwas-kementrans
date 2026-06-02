<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Transaksi extends Cms_Controller {

	var $module_path = '/survey';
	var $controller_path = '/transaksi';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('survey_model', null, true);
	}

	public function survey_response() 
	{
		// $this->auth->restrict('Survey.Transaksi.Survey_response');
		$survey_id = base64_decode($this->uri->segment(4));

		$header           = $this->survey_model->get_survey($survey_id);
		$question         = $this->survey_model->get_survey_question($survey_id);
		$question2        = $this->survey_model->get_survey_question2($survey_id);
		$detail_responden = $this->survey_model->get_survey_response($survey_id);
		Template::set('header', $header);
		Template::set('question', $question);
		Template::set('question2', $question2);
		Template::set('detail_responden', $detail_responden);

		Template::set('survey_id', $survey_id);
		Template::set('toolbar_title', 'Rincian Reponden');
		Template::render();
	}

	public function create() 
	{
		// $this->auth->restrict('Survey.Transaksi.Create');

		Template::set('toolbar_title', 'Tambah Survey');
		Template::render();
	}
}