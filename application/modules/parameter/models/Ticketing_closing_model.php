<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ticketing_closing_model extends BF_Model
{
    /** @var string Name of the users table. */
    protected $table_name 	= 'z_ticketing_closing';
	protected $set_created	= false;
	protected $set_modified	= false;
	
    public function __construct()
    {
        parent::__construct();
    }
	
	public function insert_single($data)
	{
		$status = $this->db->insert("z_ticketing_closing", $data);
		if($status)
		{
			$id = $this->db->insert_id();
			return $id;
		}
		else
		{
			return $status;
		}
	}	
	
	public function insert_single_akunting($data)
	{
		$status = $this->db->insert("z_ticketing_closing_akun", $data);
		if($status)
		{
			$id = $this->db->insert_id();
			return $id;
		}
		else
		{
			return $status;
		}
	}	
	
	public function insert_banyak($data)
	{

		$status = $this->db->insert_batch("z_ticketing_jadwal", $data);
		return $status;
	}
	
	public function ambil_closing()
	{
		$tahun = date('Y');
		$sql 	= "SELECT DATE_FORMAT(created_on, '%d/%m/%Y') as created_on FROM z_ticketing_closing WHERE closing_id = 0 and created_by = '{$this->auth->user_id()}' order by created_on";
		$query  = $this->db->query($sql);
		if ($query->num_rows())
		{
			$populate = array(
				'closing' => $query->result()
			);
			//Get contents
			return $populate;
		}
		else
		{
			return false;
		}
	}	
	
	public function ambil_closing_patas($tanggal)
	{
		$prefix = $this->db->dbprefix;
		$sql 	= "SELECT sum(setoran_manual) as jumlahsetoran, sum(wajib) as jumlahwajib, sum(dana) as jumlahdana, sum(terminal) as jumlahterminal, sum(audio) as jumlahaudio, sum(gps) as jumlahgps, sum(administrasi) as jumlahadm, sum(tambahan) as jumlahtambahan FROM setoran_patas WHERE date(created_on) = '{$tanggal}' and closing_id = 0 and created_by = '{$this->auth->user_id()}'";
		$query	= $this->db->query($sql);	
		if ($query->num_rows())
		{
			return $query->row();
		}
		else
		{
			return false;
		}
	}	
	
		
}
