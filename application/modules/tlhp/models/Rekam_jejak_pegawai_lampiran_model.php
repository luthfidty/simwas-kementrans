<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Rekam_jejak_pegawai_lampiran_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_rekam_jejak_pegawai_lampiran';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

    public function get_list($rekam_jejak_id, $kategori)
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_pegawai_lampiran");
		$this->db->where("deleted", 0);
		if ($rekam_jejak_id != 'ALL') {
			$this->db->where("rekam_jejak_id", $rekam_jejak_id);
		}
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$result = $this->db->get()->result();
		return $result;
    }

    public function get_detail($id)
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_pegawai_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
    }
}
