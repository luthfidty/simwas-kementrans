<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pantau_propri_detail_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'tbl_pantau_propi_detail';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}
