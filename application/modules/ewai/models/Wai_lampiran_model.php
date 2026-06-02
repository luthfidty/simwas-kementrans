<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_lampiran_model extends BF_Model
{
	protected $table_name 	= 'z_wai_lampiran';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function getLampiranKGB($kode, $pegawai_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_lampiran");
		$this->db->where("deleted", 0);
		if ($kode != 'ALL')
		{
			$this->db->where("kode", $kode);
		}
		if ($pegawai_id != 'ALL')
		{
			$this->db->where("pegawai_id", $pegawai_id);
		}
		if ($kategori != 'ALL')
		{
			$this->db->where("kategori", $kategori);
		}
		$result = $this->db->get()->row();
		return $result;
	}
}
