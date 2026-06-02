<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Manajemen_auditor_eksternal_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_manajemen_auditor_eksternal';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}
}
