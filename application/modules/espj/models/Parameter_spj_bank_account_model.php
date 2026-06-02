<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter_spj_bank_account_model extends BF_Model
{
	protected $table_name 	= 'z_parameter_spj_bank_account';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}
}
