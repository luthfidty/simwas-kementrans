<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_panjer_non_model extends BF_Model
{
	protected $table_name 	= 'z_spj_panjer_non';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}