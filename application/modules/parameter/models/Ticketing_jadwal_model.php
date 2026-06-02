<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ticketing_jadwal_model extends BF_Model
{
    /** @var string Name of the users table. */
    protected $table_name 	= 'z_ticketing_jadwal';
	protected $set_created	= false;
	protected $set_modified	= false;
	
    public function __construct()
    {
        parent::__construct();
    }
	
	public function insert_banyak($data)
	{

		$status = $this->db->insert_batch("z_ticketing_jadwal", $data);
		return $status;
	}
	
	public function update_ticketing($kode, $data)
	{
		$this->db->where('ticketing_kode', $kode);
		if ($this->db->update('z_ticketing_jadwal', $data))
		{
			return true;
		}
		else
		{
			return false;
		}	
	}
		
}
