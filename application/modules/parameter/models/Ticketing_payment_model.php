<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ticketing_payment_model extends BF_Model
{
    protected $table_name 	= 'z_ticketing_payment';
	protected $set_created	= false;
	protected $set_modified	= false;
	
    public function __construct()
    {
        parent::__construct();
    }
	
	public function insert_single($data)
	{
		$status = $this->db->insert("z_ticketing_payment", $data);
		return $status;
	}	
	
	public function update_payment($where, $closing_id)
	{
		foreach($where as $field => $value) 
		{
			$this->db->where($field,$value);
		}	
		$this->db->update('z_ticketing_payment', array('closing_id' => $closing_id));
	}	
	
	public function update_payment_akunting($akun, $tanggal)
	{	
		$sql = "update z_ticketing_payment set akun_id = '".$akun."' where akun_id = 0 AND ticketing_order_kode in(select a.ticketing_order_kode from z_ticketing_order a, z_ticketing_jadwal b where a.ticketing_kode = b.ticketing_kode AND b.ticketing_tanggal = '".$tanggal."')";
		$this->db->query($sql);
	}
	
	public function update_order($kode, $data)
	{
		$this->db->where('ticketing_order_kode', $kode);
		if ($this->db->update('z_ticketing_order', $data))
		{
			return true;
		}
		else
		{
			return false;
		}	
	}	
	
	public function update_details($kode, $data)
	{
		$this->db->where('ticketing_order_kode', $kode);
		if ($this->db->update('z_ticketing_order_details', $data))
		{
			return true;
		}
		else
		{
			return false;
		}	
	}
	
	public function update_details_tiket($kode, $data)
	{
		$this->db->where('ticketing_details_kode', $kode);
		if ($this->db->update('z_ticketing_order_details', $data))
		{
			return true;
		}
		else
		{
			return false;
		}	
	}
}
