<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti_tiket_log_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_pasti_tiket_log';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_list($tiket_id)
	{
		$this->db->select('a.*, b.nama as status_nama, c.nama as nama_pegawai');
		$this->db->from('z_pasti_tiket_log a');
		$this->db->join('z_pasti_master_status b','a.status = b.id AND b.deleted = 0', 'LEFT');
		$this->db->join('z_manajemen_auditor c','a.created_by = c.users_id AND c.deleted = 0 AND c.users_id != 0', 'LEFT');
		$this->db->where('a.tiket_id', $tiket_id);		
		$this->db->where('a.deleted', 0);		
		$this->db->order_by('a.created_on', 'DESC');		
		$return = $this->db->get()->result();
		return $return;
	}

	public function get_response_time($tiket_id) {
        $this->db->select("
			tiket_id,

			-- Hitung Response Time dari status 1 ke 2
			CONCAT(
				FLOOR(TIMESTAMPDIFF(SECOND, 
					MIN(CASE WHEN status = 1 THEN created_on END), 
					MIN(CASE WHEN status = 2 THEN created_on END)
				) / 86400), ' hari ',
				FLOOR(MOD(TIMESTAMPDIFF(SECOND, 
					MIN(CASE WHEN status = 1 THEN created_on END), 
					MIN(CASE WHEN status = 2 THEN created_on END)
				), 86400) / 3600), ' jam ',
				FLOOR(MOD(TIMESTAMPDIFF(SECOND, 
					MIN(CASE WHEN status = 1 THEN created_on END), 
					MIN(CASE WHEN status = 2 THEN created_on END)
				), 3600) / 60), ' menit ',
				MOD(TIMESTAMPDIFF(SECOND, 
					MIN(CASE WHEN status = 1 THEN created_on END), 
					MIN(CASE WHEN status = 2 THEN created_on END)
				), 60), ' detik'
			) AS response_time,

			-- Hitung Completion Time dari status 7 ke 10, mengabaikan status 9
			CONCAT(
				FLOOR(TIMESTAMPDIFF(SECOND, 
					MAX(CASE WHEN status = 7 THEN created_on END), 
					MIN(CASE WHEN status = 10 THEN created_on END)
				) / 86400), ' hari ',
				FLOOR(MOD(TIMESTAMPDIFF(SECOND, 
					MAX(CASE WHEN status = 7 THEN created_on END), 
					MIN(CASE WHEN status = 10 THEN created_on END)
				), 86400) / 3600), ' jam ',
				FLOOR(MOD(TIMESTAMPDIFF(SECOND, 
					MAX(CASE WHEN status = 7 THEN created_on END), 
					MIN(CASE WHEN status = 10 THEN created_on END)
				), 3600) / 60), ' menit ',
				MOD(TIMESTAMPDIFF(SECOND, 
					MAX(CASE WHEN status = 7 THEN created_on END), 
					MIN(CASE WHEN status = 10 THEN created_on END)
				), 60), ' detik'
			) AS completion_time,

			-- Hitung Total Time dari status 1 ke 10
			CONCAT(
				FLOOR(TIMESTAMPDIFF(SECOND, 
					MIN(CASE WHEN status = 1 THEN created_on END), 
					MIN(CASE WHEN status = 10 THEN created_on END)
				) / 86400), ' hari ',
				FLOOR(MOD(TIMESTAMPDIFF(SECOND, 
					MIN(CASE WHEN status = 1 THEN created_on END), 
					MIN(CASE WHEN status = 10 THEN created_on END)
				), 86400) / 3600), ' jam ',
				FLOOR(MOD(TIMESTAMPDIFF(SECOND, 
					MIN(CASE WHEN status = 1 THEN created_on END), 
					MIN(CASE WHEN status = 10 THEN created_on END)
				), 3600) / 60), ' menit ',
				MOD(TIMESTAMPDIFF(SECOND, 
					MIN(CASE WHEN status = 1 THEN created_on END), 
					MIN(CASE WHEN status = 10 THEN created_on END)
				), 60), ' detik'
			) AS total_time
		", false);
		$this->db->from('z_pasti_tiket_log');
		$this->db->where('tiket_id', $tiket_id);
		$this->db->group_by('tiket_id');
		$result = $this->db->get()->row();
        return $result;
    }
}
