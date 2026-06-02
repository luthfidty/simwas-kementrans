<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Manajemen_supplier_model extends BF_Model
{
	protected $table_name 	= 'z_manajemen_supplier';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}
}
