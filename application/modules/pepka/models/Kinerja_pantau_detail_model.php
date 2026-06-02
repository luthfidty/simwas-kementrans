<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Kinerja_pantau_detail_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pantau_detail';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}
