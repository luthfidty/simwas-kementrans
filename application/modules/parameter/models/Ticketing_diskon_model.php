<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ticketing_diskon_model extends BF_Model
{
    /** @var string Name of the users table. */
    protected $table_name 	= 'z_ticketing_diskon';
	protected $set_created	= false;
	protected $set_modified	= false;
	
    public function __construct()
    {
        parent::__construct();
    }
	
}
