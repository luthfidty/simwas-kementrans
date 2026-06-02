<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spj_non_model extends BF_Model
{
	protected $table_name 	= 'z_spj_non';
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

	public function get_detail($spj_non_id)
	{
		$this->db->select("a.*, b.nomor as nomor_st, c.judul as judul_st", false);
		$this->db->from("z_spj_non a");
		$this->db->join("z_audit_internal_surat_tugas b","a.internal_id = b.internal_id","LEFT");
		$this->db->join("z_audit_internal c","a.internal_id = c.id","LEFT");
		$this->db->where("a.id",$spj_non_id);
		$this->db->where("a.deleted",0);
		$result = $this->db->get()->row();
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

	public function get_non_spj($spj_non_id, $kategori)
	{
		$this->db->select("a.*, b.nama as jenis_belanja, c.akun as jenis_belanja_sub_akun, c.nama as jenis_belanja_sub, d.nama as jenis_belanja_sub_detail, e.nama as satuan_kerja, f.nama as ttd_by_name_pelaksana, g.users_id as my_user, g.signature as ttd_pelaksana, h.nama as ttd_by_name, h.signature as ttd_img, i.users_id as my_user_penerima, i.signature as ttd_penerima_img, j.nama as ttd_by_name_penerima, k.nama as verifikasi_by_name", false);
		$this->db->from("z_spj_non a");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub c","a.jenis_belanja_sub_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub_detail d","a.jenis_belanja_sub_detail_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.satker_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor f","a.ttd_by = f.users_id AND f.deleted = 0 AND f.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor g","a.pegawai_id = g.id AND g.deleted = 0 AND g.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor h","a.pic_bukti_id = h.users_id AND h.deleted = 0 AND h.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor i","a.ttd_id_penerima = i.id AND i.deleted = 0 AND i.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor j","a.ttd_by_penerima = j.users_id AND j.deleted = 0 AND j.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor k","a.verifikasi_by = k.users_id AND k.deleted = 0 AND k.users_id != 0","LEFT");
		if ($kategori != 'ALL')
		{
			$this->db->where("a.kategori", $kategori);
		}
		if ($spj_non_id != 'ALL')
		{
			$this->db->where("a.id", $spj_non_id);
		}
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_non_spj_pelaksanaan($internal_id, $kategori)
	{
		$this->db->select("a.*, b.nama as jenis_belanja, c.akun as jenis_belanja_sub_akun, c.nama as jenis_belanja_sub, d.nama as jenis_belanja_sub_detail, e.nama as satuan_kerja, f.nama as ttd_by_name_pelaksana, g.users_id as my_user, g.signature as ttd_pelaksana, h.nama as ttd_by_name, h.signature as ttd_img, i.users_id as my_user_penerima, i.signature as ttd_penerima_img, j.nama as ttd_by_name_penerima", false);
		$this->db->from("z_spj_non a");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub c","a.jenis_belanja_sub_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub_detail d","a.jenis_belanja_sub_detail_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.satker_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor f","a.ttd_by = f.users_id AND f.deleted = 0 AND f.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor g","a.pegawai_id = g.id AND g.deleted = 0 AND g.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor h","a.pic_bukti_id = h.users_id AND h.deleted = 0 AND h.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor i","a.ttd_id_penerima = i.id AND i.deleted = 0 AND i.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor j","a.ttd_by_penerima = j.users_id AND j.deleted = 0 AND j.users_id != 0","LEFT");
		$this->db->where("a.internal_id", $internal_id);
		if ($kategori != 'ALL')
		{
			$this->db->where("a.kategori", $kategori);
		}
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_non_spj_list($kategori, $monitoring, $tanggal_awal, $tanggal_akhir, $pelaksana_id, $status, $status_bukti, $spby, $akun)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("users b","a.users_id = b.id");
		$this->db->where("a.users_id", $this->auth->user_id());
		$users = $this->db->get()->row();
		$user_pelaksana = $users->inspektorat_id;

		$this->db->select("a.*, b.nomor as nomor_st, c.akun as jenis_belanja_akun, c.nama as jenis_belanja, d.akun as jenis_belanja_sub_akun, d.nama as jenis_belanja_sub, e.nama as jenis_belanja_sub_detail, f.nama as pelaksana, g.nama as spby_by_name", false);
		$this->db->from("z_spj_non a");
		$this->db->join("z_audit_internal x","a.internal_id = x.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas b","a.internal_id = b.internal_id","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja c","a.jenis_belanja_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub d","a.jenis_belanja_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub_detail e","a.jenis_belanja_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor g","a.spby_by = g.users_id","LEFT");
		$this->db->join("z_manajemen_auditor i","a.pegawai_id = i.id","LEFT");
		$this->db->join("z_spby j","a.id = j.kode AND j.deleted = 0 AND j.kategori IN ('NON PERJADIN','PAKET MEETING')","LEFT");
		if ($status_bukti != 'ALL')
		{
			if ($status_bukti == 'DONE')
			{
				$this->db->join("z_spj_non_lampiran h","a.id = h.spj_non_id AND h.deleted = 0 AND h.jenis = 1");
			}
			else
			{
				$this->db->join("z_spj_non_lampiran h","a.id = h.spj_non_id AND h.deleted = 0 AND h.jenis = 0");
			}
		}
		$this->db->where("DATE(a.created_on) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kategori", $kategori);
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
					$this->db->where("a.pegawai_id",$users->id);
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
				$this->db->where("j.id !=", null);
			}
			else
			{
				$this->db->where("j.id", null);
			}
		}
		if ($akun != 'ALL')
		{
			$this->db->where("d.akun", $akun);
		}
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
		{
			if ($pelaksana_id != 'ALL')
			{
				$this->db->where("a.satker_id",$pelaksana_id);
			}
		}
		else
		{
			if ($user_pelaksana != '')
			{
				if ($pelaksana_id != 'ALL')
				{
					$this->db->where("a.satker_id",$pelaksana_id);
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
			if ($status != 'ALL') {
				$this->db->where("a.ppk_id = '$users->id' AND a.deleted = 0 OR a.pegawai_id = '$users->id' AND a.deleted = 0 AND a.status $status AND a.kategori = '$kategori'");
			} else {
				$this->db->where("a.ppk_id = '$users->id' AND a.deleted = 0 OR a.pegawai_id = '$users->id' AND a.deleted = 0 AND a.kategori = '$kategori'");
			}
		}
		if ($kategori == 2) {
			$this->db->order_by("a.status","ASC");
			$this->db->order_by("x.start_date","DESC");
		} else {
			$this->db->order_by("a.status","ASC");
			$this->db->order_by("a.created_on","DESC");
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_non_spj_mylist($kategori)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("users b","a.users_id = b.id");
		$this->db->where("a.users_id", $this->auth->user_id());
		$users = $this->db->get()->row();

		$this->db->select("a.*, b.nomor as nomor_st, c.akun as jenis_belanja_akun, c.nama as jenis_belanja, d.akun as jenis_belanja_sub_akun, d.nama as jenis_belanja_sub, e.nama as jenis_belanja_sub_detail, f.nama as pelaksana, g.nama as spby_by_name", false);
		$this->db->from("z_spj_non a");
		$this->db->join("z_audit_internal_surat_tugas b","a.internal_id = b.internal_id","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja c","a.jenis_belanja_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub d","a.jenis_belanja_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub_detail e","a.jenis_belanja_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","a.satker_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor g","a.spby_by = g.users_id","LEFT");
		$this->db->join("z_manajemen_auditor i","a.pegawai_id = i.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.status !=", 6);
		$this->db->where("a.kategori", $kategori);
		$this->db->where("a.pegawai_id",$users->id);
		$this->db->order_by("a.status","ASC");
		$this->db->order_by("a.created_on","DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_non_spj($spj_non_id, $kategori_nonspj, $kategori_detail)
	{
		$this->db->select("a.*, c.nama as jenis_belanja, d.akun as jenis_belanja_sub_akun, d.nama as jenis_belanja_sub, e.nama as jenis_belanja_sub_detail", false);
		$this->db->from("z_spj_non_detail a");
		$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
		$this->db->join("z_parameter_spj_jenis_belanja c","b.jenis_belanja_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub d","b.jenis_belanja_sub_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_parameter_spj_jenis_belanja_sub_detail e","b.jenis_belanja_sub_detail_id = e.id AND e.deleted = 0","LEFT");
		if ($kategori_nonspj != 'ALL')
		{
			$this->db->where("b.kategori", $kategori_nonspj);
		}
		if ($kategori_detail != 'ALL')
		{
			$this->db->where("a.kategori", $kategori_detail);
		}
		if ($spj_non_id != 'ALL')
		{
			$this->db->where("a.spj_non_id", $spj_non_id);
		}
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function sum_detail_non_spj($spj_non_id)
	{
		$this->db->select("SUM(a.jumlah) as total", false);
		$this->db->from("z_spj_non_detail a");
		$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
		$this->db->where("a.spj_non_id", $spj_non_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_detail_penugasan($internal_id)
	{
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.file_pendukung", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_non_spj_histori($spj_non_id)
	{
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_spj_non_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id AND b.users_id != 0", "LEFT");
		$this->db->where("a.spj_non_id", $spj_non_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_jenis_pajak($jenis_pajak_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_jenis_pajak");
		$this->db->where("id", $jenis_pajak_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_bukti_non_spj($spj_non_id, $kategori)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_non_lampiran");
		$this->db->where("spj_non_id", $spj_non_id);
		$this->db->where("deleted", 0);
		if ($kategori != 'ALL')
		{
			$this->db->where("kategori", $kategori);
		}
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_bukti_fisik($spj_non_id, $indikator_bukti)
	{
		$this->db->select("a.*, c.nama as penerima_nama, d.nama as pic_nama", false);
		$this->db->from("z_spj_non_lampiran a");
		$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
		$this->db->join("z_manajemen_auditor c","a.penerima_by = c.users_id AND c.deleted = 0 AND c.users_id != 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.penerima_pic_by = d.users_id AND d.deleted = 0 AND d.users_id != 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.jenis", 1);
		$this->db->where("a.spj_non_id", $spj_non_id);
		if ($indikator_bukti != 'ALL')
		{
			if ($indikator_bukti == 'DONE')
			{
				$this->db->where("a.penerima_by !=", 0);
			}
			else
			{
				$this->db->where("a.penerima_by", 0);
			}
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_bukti_fisik($spj_non_id, $status_bukti)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_non_lampiran a");
		$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.jenis", 1);
		$this->db->where("a.spj_non_id", $spj_non_id);
		if ($status_bukti != 'ALL')
		{
			if ($status_bukti == 'DONE')
			{
				$this->db->where("a.penerima_by !=", 0);
			}
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_bukti_pic_fisik($spj_non_id, $status_bukti)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_spj_non_lampiran a");
		$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.jenis", 1);
		$this->db->where("a.spj_non_id", $spj_non_id);
		if ($status_bukti != 'ALL')
		{
			if ($status_bukti == 'DONE')
			{
				$this->db->where("a.penerima_pic_by !=", 0);
			}
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_verifikasi($spj_non_id, $status_verifikasi)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_non");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_non_id);
		if ($status_verifikasi != 'ALL')
		{
			$this->db->where("verifikasi", $status_verifikasi);
		}
		$this->db->group_by("id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_status($kategori, $status, $pegawai_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_spj_non");
		$this->db->where("deleted", 0);
		if ($kategori == 'PENERIMA')
		{
			$this->db->where("ttd_id_penerima", $pegawai_id);
		}
		else
		{
			$this->db->where("pegawai_id", $pegawai_id);
		}
		if ($status != 'ALL')
		{
			if ($status == 'TTD')
			{
				if ($kategori == 'PENERIMA')
				{
					$this->db->where("ttd_penerima", 0);
				}
				else
				{
					$this->db->where("ttd", 0);
				}
			}
			else
			{
				$this->db->where("status", $status);
			}
		}
		$this->db->group_by("id");
		$this->db->order_by("kode_pengajuan","ASC");
		$result = $this->db->get()->result();
		return $result;
	}
}
