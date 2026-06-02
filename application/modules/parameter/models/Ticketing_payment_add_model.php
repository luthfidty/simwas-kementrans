<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ticketing_payment_add_model extends BF_Model
{
    /** @var string Name of the users table. */
    protected $table_name 	= 'z_ticketing_payment_add';
	protected $set_created	= false;
	protected $set_modified	= false;
	
    public function __construct()
    {
        parent::__construct();
    }
	
	public function update_details($kode, $data)
	{
		$this->db->where('ticketing_order_kode', $kode);
		if ($this->db->update('z_ticketing_payment_add', $data))
		{
			return true;
		}
		else
		{
			return false;
		}	
	}	
}
