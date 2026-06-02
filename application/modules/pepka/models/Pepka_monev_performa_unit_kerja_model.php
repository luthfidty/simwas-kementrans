<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pepka_monev_performa_unit_kerja_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_renval_performa_generik';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}
