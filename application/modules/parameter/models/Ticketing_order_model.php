<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ticketing_order_model extends BF_Model {

    /** @var string Name of the users table. */
    protected $table_name 	= 'z_ticketing_order';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}
	
	public function insert_single($data)
	{
		$status = $this->db->insert("z_ticketing_order", $data);
		return $status;
	}
	
	public function update_paycode($where, $paycode)
	{
		foreach($where as $field => $value) 
		{
			$this->db->where($field,$value);
		}	
		$this->db->update('z_ticketing_order', array('tiketux_paycode' => $paycode));
	}

	public function update_order($where, $data)
	{
		foreach($where as $field => $value) 
		{
			$this->db->where($field,$value);
		}	
		$this->db->update($this->table_name, $data);
	}	
		
}
