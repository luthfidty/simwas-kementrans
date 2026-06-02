<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_belanja_model extends BF_Model
{
	protected $table_name 	= 'z_spj_belanja';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_user_pegawai($users_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$users_id);
		$this->db->where("deleted",0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_belanja_spj($spj_belanja_id)
	{
		$this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja", false);
		$this->db->from("z_spj_belanja a");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.id", $spj_belanja_id);
		$this->db->where("a.deleted",0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_belanja_spj($tanggal_awal, $tanggal_akhir, $pelaksana_id)
	{
		$this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja", false);
		$this->db->from("z_spj_belanja a");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($pelaksana_id != 'ALL') {
			$this->db->where("a.satker_id", $pelaksana_id);
		}
		$this->db->where("a.deleted",0);
		$this->db->order_by("a.tanggal");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_belanja_spj_list($monitoring, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("users b","a.users_id = b.id");
		$this->db->where("a.users_id", $this->auth->user_id());
		$users = $this->db->get()->row();
		$user_pelaksana = $users->inspektorat_id;

		$this->db->select("a.*, b.nama as jenis_belanja, c.kode as kode_spp, c.nama as nama_spp, d.kode as kode_spp_sub, d.nama as nama_spp_sub, e.kode as kode_spp_sub_detail, e.nama as nama_spp_sub_detail, f.nama as satuan_kerja", false);
		$this->db->from("z_spj_belanja a");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp c","a.jenis_spp_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub d","a.jenis_spp_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spp_sub_detail e","a.jenis_spp_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
		if ($status_bukti != 'ALL')
		{
			if ($status_bukti == 'DONE')
			{
				$this->db->join("z_spj_belanja_lampiran h","a.id = h.spj_belanja_id AND h.deleted = 0 AND h.jenis = 1");
			}
			else
			{
				$this->db->join("z_spj_belanja_lampiran h","a.id = h.spj_belanja_id AND h.deleted = 0 AND h.jenis = 0");
			}
		}
		$this->db->where("DATE(a.tanggal) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($monitoring == true)
		{
			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 8 || $this->auth->role_id() == 21 || $this->auth->user_id() == 318)
			{
				// code...
			}
			else
			{
				if ($this->auth->user_id() != 156)
				{
					$this->db->where("a.pegawai_id", $users->id);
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
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->user_id() == 318)
		{
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("a.satker_id", $pelaksana_id);
			}
		}
		else
		{
			if ($user_pelaksana != '')
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.satker_id", $pelaksana_id);
				}
				else
				{
					if ($monitoring == true)
					{
						if ($this->auth->role_id() == 8)
						{
							$this->db->where("(a.satker_id='$user_pelaksana' OR i.inspektorat_id='$user_pelaksana')");
						}
						else
						{
							$this->db->where("a.satker_id",$user_pelaksana);
						}
					}
					else
					{
						$this->db->where("a.satker_id",$user_pelaksana);
					}
				}
			}
			else
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.satker_id",$pelaksana_id);
				}
			}
		}
		if ($this->auth->user_id() == 156)
		{
			$this->db->where("a.ppk_id = '$users->id' OR a.pegawai_id = '$users->id'");
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_manajemen_pegawai($pegawai_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("id",$pegawai_id);
		$this->db->where("deleted",0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_belanja_spj($spj_belanja_id, $kategori)
	{
		$this->db->select("a.*, b.nama as akun_nama", false);
		$this->db->from("z_spj_belanja_detail a");
		$this->db->join("z_parameter_spj_jenis_belanja_sub b","a.akun = b.akun AND b.deleted = 0","LEFT");
		$this->db->where("a.spj_belanja_id", $spj_belanja_id);
		if ($kategori != 'ALL') {
			$this->db->where("a.kategori", $kategori);
		}
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.akun");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_bukti_belanja_spj($spj_belanja_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_belanja_lampiran");
		$this->db->where("spj_belanja_id", $spj_belanja_id);
		$this->db->where("deleted", 0);
		if ($kategori != 'ALL') {
			$this->db->where("kategori", $kategori);
		}
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_histori_belanja_spj($spj_belanja_id)
	{
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_belanja_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id AND b.users_id != 0", "LEFT");
		$this->db->where("a.spj_belanja_id", $spj_belanja_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$result = $this->db->get()->result();
		return $result;
	}
}