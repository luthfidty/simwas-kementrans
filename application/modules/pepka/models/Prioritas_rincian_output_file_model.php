<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Prioritas_rincian_output_file_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'tbl_prioritas_rincian_output_file';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}
