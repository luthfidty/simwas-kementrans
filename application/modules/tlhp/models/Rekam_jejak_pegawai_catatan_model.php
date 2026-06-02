<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Rekam_jejak_pegawai_catatan_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_rekam_jejak_pegawai_catatan';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

    public function get_list()
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_pegawai_catatan");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
    }

    public function get_detail($id)
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_pegawai_catatan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
    }

	public function get_list_pemantauan($kategori, $pegawai_id)
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_pegawai_catatan");
		$this->db->where("deleted", 0);
        if ($pegawai_id != 'ALL') {
            $this->db->where("master_id", $pegawai_id);
        }
        if ($kategori != 'ALL') {
		    $this->db->where("kategori", $kategori);
        }
		$this->db->order_by("periode");
		$this->db->order_by("nama");
		$result = $this->db->get()->result();
		return $result;
    }

	public function cek_kewajaran($kategori, $pegawai_id)
    {
        $this->db->select("*", false);
		$this->db->from("z_rekam_jejak_pegawai_catatan");
		$this->db->where("deleted", 0);
		$this->db->where("status", 2);
        if ($pegawai_id != 'ALL') {
            $this->db->where("master_id", $pegawai_id);
        }
        if ($kategori != 'ALL') {
		    $this->db->where("kategori", $kategori);
        }
		$result = $this->db->get()->row();
		return $result;
    }
}
