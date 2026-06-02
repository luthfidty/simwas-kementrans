<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ticketing_survey_model extends BF_Model
{
    /** @var string Name of the users table. */
    protected $table_name 	= 'z_ticketing_survey';
	// protected $set_created	= false;
	// protected $set_modified	= false;
	 protected $date_format  = 'datetime';
    // protected $log_user     = true;
    protected $set_created  = true;
    protected $set_modified = true;
    protected $set_created_by  = true;
    protected $set_modified_by = true;
	
    public function __construct()
    {
        parent::__construct();
    }
}
