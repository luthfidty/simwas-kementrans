<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Krisna_rincian_output_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'tbl_krisna_rincian_output';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}
