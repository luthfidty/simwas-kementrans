<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ticketing_order_details_model extends BF_Model {

    protected $table_name 	= 'z_ticketing_order_details';
	protected $set_created	= false;
	protected $set_modified	= false;	
	public function __construct()
	{
		parent::__construct();
	}
	
	public function insert_banyak($data)
	{
		$status = $this->db->insert_batch("z_ticketing_order_details", $data);
		return $status;
	}
	
	public function update_details($where, $data)
	{
		foreach($where as $field => $value) 
		{
			$this->db->where($field,$value);
		}	
		$this->db->update($this->table_name, $data);
	}	
		
}
