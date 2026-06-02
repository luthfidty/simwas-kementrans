<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit_internal_laporan_pemantauan_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_audit_internal_laporan_pemantauan';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_laporan_pemantauan($internal_id)
	{
		$this->db->select("a.*, b.signature, b.users_id, b.nama as users_nama_ttd", false);
		$this->db->from("z_audit_internal_laporan_pemantauan a");
		$this->db->join("z_manajemen_auditor b","a.users_id_ttd = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.internal_id", $internal_id);
		$result = $this->db->get()->row();
		return $result;
	}
}
