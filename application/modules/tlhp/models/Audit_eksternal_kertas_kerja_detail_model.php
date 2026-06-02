<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit_eksternal_kertas_kerja_detail_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_audit_eksternal_kertas_kerja_detail';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}
