<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Anggaran_indikator_pk_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_anggaran_indikator_pk';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}
