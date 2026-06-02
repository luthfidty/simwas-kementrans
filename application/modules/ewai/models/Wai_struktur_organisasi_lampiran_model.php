<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_struktur_organisasi_lampiran_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_wai_struktur_organisasi_lampiran';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}
}
