<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Crm_flutter_notification_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_crm_flutter_notification';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
}
