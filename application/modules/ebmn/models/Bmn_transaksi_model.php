<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bmn_transaksi_model extends BF_Model
{
	protected $table_name 	= 'z_bmn_transaksi';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}
}
