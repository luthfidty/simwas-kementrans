<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti_layanan_agen_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pasti_layanan_agen';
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
		$result = $this->db->update('z_pasti_layanan_agen', $data);
		return $result;
	}

	public function get_list($layanan_id)
	{
		$this->db->select('a.*, b.users_id, b.nama as nama_pegawai, b.whatsapp, b.telp, b.mobile, b.email');
		$this->db->from('z_pasti_layanan_agen a');
		$this->db->join('z_manajemen_auditor b','a.pegawai_id = b.id AND b.deleted = 0','LEFT');
		$this->db->where('a.layanan_id', $layanan_id);
		$this->db->where('a.deleted', 0);
		$this->db->order_by('a.role');
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_detail($id)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_layanan_agen');
		$this->db->where('id', $id);
		$this->db->where('deleted', 0);
		$return = $this->db->get()->row();
		return $return;
	}

	public function get_akses_layanan($layanan_id, $pegawai_id, $role)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_layanan_agen');
		$this->db->where('layanan_id', $layanan_id);
		$this->db->where('pegawai_id', $pegawai_id);
		$this->db->where('role', $role);
		$this->db->where('deleted', 0);
		$return = $this->db->get()->row();
		return $return;
	}

	public function get_akses_layanan2($layanan_id)
	{
		$this->db->select('a.*, b.users_id, b.nama as nama_pegawai, b.whatsapp, b.telp, b.mobile, b.email, c.token as fcm_token , c.username');
		$this->db->from('z_pasti_layanan_agen a');
		$this->db->join('z_manajemen_auditor b','a.pegawai_id = b.id AND b.deleted = 0','LEFT');
		$this->db->join('users c', 'c.id = b.users_id','LEFT');
		$this->db->where('a.layanan_id', $layanan_id);
		$this->db->where("a.role IN('1','2')");
		$this->db->where('a.deleted', 0);
		$this->db->order_by('a.role');
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_akses_assignment($tiket_id, $pegawai_id, $kategori)
	{
		$this->db->select('*');
		$this->db->from('z_pasti_tiket_assignment');
		$this->db->where('tiket_id', $tiket_id);
		if ($pegawai_id != 'ALL') {
			$this->db->where('assign_to', $pegawai_id);
		}
		if ($kategori != 'ALL') {
			$this->db->where('kategori', $kategori);
		}
		$this->db->where('deleted', 0);
		$return = $this->db->get()->row();
		return $return;
	}

	public function get_akses_business_owner($tiket_id, $kategori)
	{
		$this->db->select('a.*, b.users_id, b.nama as nama_pegawai, b.whatsapp, c.username, c.token as fcm_token');
		$this->db->from('z_pasti_tiket_assignment a');
		$this->db->join('z_manajemen_auditor b','a.assign_to = b.id AND b.deleted = 0','LEFT');
		$this->db->join('users c', 'c.id = b.users_id','LEFT');
		$this->db->where('a.tiket_id', $tiket_id);
		if ($kategori != 'ALL') {
			$this->db->where('a.kategori', $kategori);
		}
		$this->db->where('a.deleted', 0);
		$return = $this->db->get()->result();
		return $return;
	}
}
