<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Espj_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_spj';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

    public function get_summary_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $auditor_id, $sbm_kategori_id, $status)
	{
		$this->db->select("SUM(a.total) as jumlah", false);
		$this->db->from("z_spj_pelaksana_detail a");
		$this->db->join("z_spj_pelaksana b","a.spj_pelaksana_id = b.id AND b.deleted = 0");
		$this->db->join("z_spj c","a.spj_id = c.id AND c.kategori = 1 AND c.deleted = 0");
		$this->db->join("z_audit_internal d","c.internal_id = d.id AND d.deleted = 0");
		$this->db->join("z_audit_internal_auditor e","d.id = e.internal_id AND b.internal_auditor_id = e.id AND e.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("d.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($auditor_id != 'ALL') {
			$this->db->where("b.auditor_id", $auditor_id);
		}
		if ($sbm_kategori_id != 'ALL') {
			$this->db->where("a.sbm_kategori_id", $sbm_kategori_id);
		}
        if ($status == 'PENDING') {
			$this->db->where("c.status !=", 6);
        } else if ($status == 'DONE') {
			$this->db->where("c.status", 6);
        }
		$result = $this->db->get()->row();
		return $result;
	}
}