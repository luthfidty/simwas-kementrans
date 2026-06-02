
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wai_saran_kompetensi_model extends BF_Model
{
	protected $table_name 	= 'z_wai_saran_kompetensi';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($kategori, $nip, $satker)
	{
		$this->db->select("a.*, b.nama as nama_pegawai, c.nama as nama_satker", false);
		$this->db->from("z_wai_saran_kompetensi a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.inspektorat_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
        if ($kategori != 'ALL') {
            $this->db->where("a.kategori", $kategori);
        }
        if ($nip != 'ALL') {
            $this->db->where("a.nip", $nip);
        }
		if ($satker != 'ALL') {
			$this->db->where("b.inspektorat_id", $satker);
		}
		$result = $this->db->get()->result();
		return $result;
	}

    public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_wai_saran_kompetensi");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}
}
