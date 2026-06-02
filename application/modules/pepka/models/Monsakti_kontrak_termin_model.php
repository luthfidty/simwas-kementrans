<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Monsakti_kontrak_termin_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'tbl_monsakti_kontrak_termin';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}
