<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ticketing_jurusan_model extends BF_Model {

    protected $table_name 	= 'z_ticketing_jurusan';
	protected $set_created	= false;
	protected $set_modified	= false;	
	public function __construct()
	{
		parent::__construct();
	}
		
}
