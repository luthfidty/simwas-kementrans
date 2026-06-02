<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Dumas_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_dumas_aduan';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_data_jumlah_aduan($tahun, $bulan, $eselon_id, $satker_id, $jenis_aduan_id, $kategori_aduan_id, $status_aduan)
	{
		if ($eselon_id == $satker_id) 
		{
			$satker_id = 'ALL';
		}

		$this->db->select("a.*, b.nama as jenis_aduan, c.nama as kategori_aduan, d.nama as satker", false);
		$this->db->from("z_dumas_aduan a");
		$this->db->join("z_parameter_dumas_jenis_aduan b","a.jenis_aduan_id = b.id","LEFT");
		$this->db->join("z_parameter_dumas_kategori_aduan c","a.kategori_aduan_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun != 'ALL') 
		{
			$this->db->where("YEAR(a.tanggal_aduan)", $tahun);
		}
		if ($bulan != 'ALL') 
		{
			$this->db->where("MONTH(a.tanggal_aduan)", $bulan);
		}
		if ($eselon_id != 'ALL') 
		{
			$this->db->where("a.eselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL') 
		{
			$this->db->where("a.satker_id", $satker_id);
		}
		if ($jenis_aduan_id != 'ALL') 
		{
			if ($jenis_aduan_id == 'DUMAS') 
			{
				$this->db->where("a.jenis_aduan_id IN ('1','2')");
			}
			else
			{
				$this->db->where("a.jenis_aduan_id", $jenis_aduan_id);
			}
		}
		if ($kategori_aduan_id != 'ALL') 
		{
			$this->db->where("a.kategori_aduan_id", $kategori_aduan_id);
		}
		if ($status_aduan != 'ALL') 
		{
			$this->db->where("a.status_aduan", $status_aduan);
		}
		$this->db->order_by("a.tanggal_aduan", "ASC");
		$result = $this->db->get()->result();
		return $result;
	}
}
