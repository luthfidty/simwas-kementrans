<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_sk_model extends BF_Model
{
	protected $table_name 	= 'z_spj_sk';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_header($id)
	{
		$this->db->select("a.*, b.akun as jenis_belanja_akun, b.nama as jenis_belanja, c.akun as jenis_belanja_sub_akun, c.nama as jenis_belanja_sub, d.nama as jenis_belanja_sub_detail", false);
		$this->db->from("z_spj_sk a");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub c","a.jenis_belanja_sub_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub_detail d","a.jenis_belanja_sub_detail_id = d.id AND d.deleted = 0","LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_sk_detail");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_history($spj_sk_id)
	{
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_sk_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("a.spj_sk_id", $spj_sk_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_lampiran($spj_sk_id, $sk_master_id, $kategori)
	{
		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
		$this->db->from("z_spj_sk_lampiran a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("users c","a.modified_by = c.id","LEFT");
		$this->db->where("a.spj_sk_id", $spj_sk_id);
		if ($sk_master_id != 'ALL') {
			$this->db->where("a.sk_master_id", $sk_master_id);
		}
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_sk_list($monitoring, $tanggal_awal, $tanggal_akhir, $status, $spby)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		
		$this->db->select("a.*, c.nomor as nomor_sk, e.akun as jenis_belanja_akun, e.nama as jenis_belanja, f.akun as jenis_belanja_sub_akun, f.nama as jenis_belanja_sub, g.nama as jenis_belanja_sub_detail", false);
		$this->db->from("z_spj_sk a");
		$this->db->join("z_spj_sk_detail b","a.id = b.spj_sk_id AND b.deleted = 0");
		$this->db->join("z_spj_sk_master c","a.sk_master_id = c.id AND c.deleted = 0");
		$this->db->join("z_spj_sk_master_detail d","c.id = d.sk_master_id AND d.deleted = 0");
		$this->db->join("z_parameter_spj_jenis_belanja e","a.jenis_belanja_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub f","a.jenis_belanja_sub_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub_detail g","a.jenis_belanja_sub_detail_id = g.id AND g.deleted = 0","LEFT");
		$this->db->join("z_spby h","a.id = h.kode AND h.deleted = 0 AND h.kategori = 'SURAT KEPUTUSAN'","LEFT");
		$this->db->where("a.periode_awal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($monitoring == true)
		{
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 8 || $this->auth->role_id() == 21)
			{
				// code...
			}
			else
			{
				if ($this->auth->user_id() != 156)
				{
					$this->db->where("d.pegawai_id", $users->id);
				}
			}
			if ($status != 'ALL')
			{
				$this->db->where("a.status", $status);
			}
		}
		else
		{
			if ($status != 'ALL')
			{
				$this->db->where("a.status $status");
			}
		}
		if ($spby != 'ALL')
		{
			if ($spby == 'TRUE')
			{
				$this->db->where("h.id !=", null);
			}
			else
			{
				$this->db->where("h.id", null);
			}
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}
}