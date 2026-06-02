<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti_layanan_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pasti_layanan';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function soft_delete($id)
	{
		$data = array(
			'deleted' 			=> 1,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where('id', $id);
		$result = $this->db->update('z_pasti_layanan', $data);
		return $result;
	}

	public function get_list()
	{
		$this->db->select('*');
		$this->db->from('z_pasti_layanan');
		$this->db->where('deleted', 0);
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_detail($id)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_layanan');
		$this->db->where('id', $id);
		$this->db->where('deleted', 0);
		$return = $this->db->get()->row();
		return $return;
	}

	public function get_data_pegawai($users_id)
	{
		$this->db->select("a.*, b.nama as satuan_kerja");
		$this->db->from("z_manajemen_auditor a");
        $this->db->join("z_manajemen_auditee b","a.auditee_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.users_id", $users_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_data_pegawai_by_id($pegawai_id)
	{
		$this->db->select("a.*, b.nama as satuan_kerja, c.nama as tim_kerja, d.role_id,d.token as fcm_token, d.username", false);
        $this->db->from("z_manajemen_auditor a");
        $this->db->join("z_manajemen_auditee b","a.auditee_id = b.id AND b.deleted = 0","LEFT");
        $this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id AND c.deleted = 0","LEFT");
        $this->db->join("users d","a.users_id = d.id AND d.deleted = 0","LEFT");
        $this->db->where("a.id", $pegawai_id);
        $result = $this->db->get()->row();
		return $result;
	}
}
