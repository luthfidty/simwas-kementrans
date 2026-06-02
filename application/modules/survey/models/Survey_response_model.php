<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Survey_response_model extends BF_Model
{
	protected $table_name 	= 'z_survey_response';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}