<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Crm_email_details_model extends BF_Model
{
    /** @var string Name of the users table. */
    protected $table_name 	= 'z_crm_email_details';
	protected $set_created	= false;
	protected $set_modified	= false;
	
    public function __construct()
    {
        parent::__construct();
    }
}
