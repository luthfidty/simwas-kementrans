<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ticketing_log_keberangkatan_details_model extends BF_Model
{
    /** @var string Name of the users table. */
    protected $table_name 	= 'z_ticketing_log_keberangkatan_details';
	protected $set_created	= false;
	protected $set_modified	= false;
	protected $soft_deletes	= true;
	
    public function __construct()
    {
        parent::__construct();
    }
		
}
