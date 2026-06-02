<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_belanja_komentar_model extends BF_Model
{
	protected $table_name 	= 'z_spj_belanja_komentar';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}