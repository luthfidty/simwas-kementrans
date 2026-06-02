<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Survey_model extends BF_Model
{
	protected $table_name 	= 'z_survey';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_survey($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_survey");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_survey_all()
	{
		$this->db->select("*", false);
		$this->db->from("z_survey");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_question($survey_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_survey_question");
		$this->db->where("deleted", 0);
		$this->db->where("tingkat", 1);
		$this->db->where("survey_id", $survey_id);
		$this->db->order_by("sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_question2($survey_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_survey_question");
		$this->db->where("deleted", 0);
		$this->db->where("tingkat", 2);
		$this->db->where("survey_id", $survey_id);
		$this->db->order_by("sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_question_summary($tanggal, $aspek, $tingkat)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_survey_question a");
		$this->db->join("z_survey b","a.survey_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("'$tanggal' BETWEEN b.periode_awal AND b.periode_akhir");
		$this->db->where("b.aspek", $aspek);
		$this->db->where("a.tingkat", $tingkat);
		$this->db->order_by("a.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_sugestion($survey_id, $survey_question_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_survey_sugestion");
		$this->db->where("deleted", 0);
		$this->db->where("survey_id", $survey_id);
		$this->db->where("survey_question_id", $survey_question_id);
		$this->db->order_by("sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_sugestion_group($survey_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_survey_sugestion");
		$this->db->where("deleted", 0);
		$this->db->where("survey_id", $survey_id);
		$this->db->group_by("label");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_sugestion_detail($id)
	{
		$this->db->select("*", false);
		$this->db->from("z_survey_sugestion");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_survey_response($survey_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_survey_response");
		$this->db->where("deleted", 0);
		$this->db->where("survey_id", $survey_id);
		$this->db->order_by("created_on");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_response_answer($survey_id, $survey_question_id, $survey_response_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_survey_response_answer");
		$this->db->where("deleted", 0);
		$this->db->where("survey_id", $survey_id);
		$this->db->where("survey_question_id", $survey_question_id);
		$this->db->where("survey_response_id", $survey_response_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_survey_response_answer_group($survey_id, $answer)
	{
		$this->db->select("*", false);
		$this->db->from("z_survey_response_answer");
		$this->db->where("deleted", 0);
		$this->db->where("survey_sugestion_id !=", 0);
		$this->db->where("survey_id", $survey_id);
		if ($answer != 'ALL') 
		{
			$this->db->where("answer", $answer);
		}
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_penugasan($internal_id)
	{
		$this->db->select("a.*, b.nomor as nomor_st, b.file_pendukung, c.nama as tipe_pengawasan, d.nama as sub_tipe_pengawasan, e.nama as pelaksana, f.kode_tujuan as lokasi, g.nama as provinsi", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id");
		$this->db->join("z_parameter_pengawasan_tipe c","a.tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub d","a.sub_tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat e","a.pelaksana_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_tujuan f","a.tujuan_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi g","f.provinsi_id = g.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_penugasan_kepuasan_auditan($kategori, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $user_pelaksana)
	{
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.nomor as nomor_st, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas d","a.id = d.internal_id AND d.status = 2");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 36) {
			# code...
		} else {
			$this->db->join("z_audit_internal_auditor g","a.id = g.internal_id AND g.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditor h","g.auditor_id = h.id","LEFT");
		}
		$this->db->where("DATE(a.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.survey", 1);
		if ($kategori != 'ALL') 
		{
			if ($kategori == '1') 
			{
				$this->db->where("a.tipe_id IN ('1','2','3','4')");
			}
			else if ($kategori == '2') 
			{
				$this->db->where("a.sub_tipe_id IN ('14','25','27')");
			}
		}
		else
		{
			$this->db->where("(a.tipe_id IN ('1','2','3','4') OR a.sub_tipe_id IN ('14','25','27'))");
		}
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 36) 
		{
			if ($pelaksana_id != 'ALL') 
			{
				$this->db->where("a.pelaksana_id", $pelaksana_id);
			}
		}
		else
		{
			if ($user_pelaksana != '') 
			{
				if ($pelaksana_id != 'ALL') 
				{
					$this->db->where("a.pelaksana_id", $pelaksana_id);
				}
				else
				{
					if ($this->auth->role_id() == 8 || $this->auth->role_id() == 4) 
					{
						if ($this->auth->role_id() == 8) 
						{
							$this->db->where("a.pelaksana_id", $user_pelaksana);
						}
						else
						{
							$this->db->where("h.inspektorat_id", $user_pelaksana);
						}
						// $this->db->where("(a.pelaksana_id='$user_pelaksana' OR h.inspektorat_id='$user_pelaksana')");
					}
					else
					{
						$this->db->where("a.pelaksana_id", $user_pelaksana);
					}
				}
			}
			else
			{
				if ($pelaksana_id != 'ALL') 
				{
					$this->db->where("a.pelaksana_id", $pelaksana_id);
				}
			}
		}
		$this->db->order_by("start_date","DESC");
		$this->db->order_by("a.pelaksana_id","ASC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_response_auditan($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_survey_response");
		$this->db->where("deleted", 0);
		$this->db->where("kode", $internal_id);
		$this->db->order_by("start_time","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_sugestion_auditan($internal_id, $survey_response_id, $answer)
	{
		$this->db->select("a.*", false);
		$this->db->from("z_survey_response_answer a");
		$this->db->join("z_survey_response b","a.survey_response_id = b.id AND b.deleted = 0");
		$this->db->join("z_survey_question c","a.survey_question_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.answer", $answer);
		$this->db->where("b.kode", $internal_id);
		if ($survey_response_id != 'ALL') 
		{
			$this->db->where("b.id", $survey_response_id);
		}
		$this->db->order_by("b.created_on");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_sugestion_auditan_group($internal_id, $answer)
	{
		$this->db->select("COUNT(a.id) as jumlah_responden, a.id, a.survey_question_id, c.group_name, c.judul, c.deskripsi", false);
		$this->db->from("z_survey_response_answer a");
		$this->db->join("z_survey_response b","a.survey_response_id = b.id AND b.deleted = 0");
		$this->db->join("z_survey_question c","a.survey_question_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.answer", $answer);
		$this->db->where("b.kode", $internal_id);
		$this->db->group_by("a.survey_question_id");
		$this->db->order_by("c.sort_order");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_responden_auditan_group($internal_id, $survey_question_id, $answer)
	{
		$this->db->select("b.*", false);
		$this->db->from("z_survey_response_answer a");
		$this->db->join("z_survey_response b","a.survey_response_id = b.id AND b.deleted = 0");
		$this->db->join("z_survey_question c","a.survey_question_id = c.id AND c.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.answer", $answer);
		$this->db->where("b.kode", $internal_id);
		$this->db->where("c.id", $survey_question_id);
		$this->db->group_by("a.survey_question_id");
		$this->db->group_by("a.survey_response_id");
		$this->db->order_by("b.start_time", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_responden_all($internal_id, $aspek, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $user_pelaksana)
	{
		$this->db->select("a.*, c.id as internal_id, c.judul, c.tipe_id, c.sub_tipe_id, c.start_date, c.end_date, d.nama as tipe_pengawasan, e.nama as sub_tipe_pengawasan, f.nama as pelaksana, g.nomor as nomor_st, h.kode_tujuan as lokasi, i.nama as provinsi", false);
		$this->db->from("z_survey_response a");
		$this->db->join("z_survey b","a.survey_id = b.id AND b.deleted = 0");

		$this->db->join("z_audit_internal c","a.kode = c.id AND c.deleted = 0");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub e","c.sub_tipe_id = e.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat f","c.pelaksana_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","c.id = g.internal_id AND g.status = 2");
		$this->db->join("z_parameter_satker_tujuan h","c.tujuan_id = h.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi i","h.provinsi_id = i.id","LEFT");
		if ($this->auth->role_id() != 1) 
		{
			$this->db->join("z_audit_internal_auditor j","c.id = j.internal_id AND j.deleted = 0","LEFT");
			$this->db->join("z_manajemen_auditor k","j.auditor_id = k.id","LEFT");
		}
		$this->db->where("DATE(c.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.deleted", 0);
		if ($internal_id != 'ALL') 
		{
			$this->db->where("c.id", $internal_id);
		}
		if ($aspek != 'ALL') 
		{
			if ($aspek == 'ASSURANCE') 
			{
				$this->db->where("c.tipe_id IN ('1','2','3','4')");
			}
			else if ($aspek == 'CONSULTING') 
			{
				$this->db->where("c.sub_tipe_id IN ('14','25','27')");
			}
		}
		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 36) 
		{
			if ($pelaksana_id != 'ALL') 
			{
				$this->db->where("c.pelaksana_id", $pelaksana_id);
			}
		}
		else
		{
			if ($user_pelaksana != '') 
			{
				if ($pelaksana_id != 'ALL') 
				{
					$this->db->where("c.pelaksana_id", $pelaksana_id);
				}
				else
				{
					if ($this->auth->role_id() == 8 || $this->auth->role_id() == 4) 
					{
						$this->db->where("(c.pelaksana_id='$user_pelaksana' OR k.inspektorat_id='$user_pelaksana')");
					}
					else
					{
						$this->db->where("c.pelaksana_id", $user_pelaksana);
					}
				}
			}
			else
			{
				if ($pelaksana_id != 'ALL') 
				{
					$this->db->where("c.pelaksana_id", $pelaksana_id);
				}
			}
		}
		$this->db->order_by("c.start_date", "DESC");
		$this->db->order_by("c.pelaksana_id", "DESC");
		$this->db->order_by("c.id", "DESC");
		$this->db->group_by("a.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_survey_responden_value($internal_id, $survey_question_id, $survey_response_id)
	{
		$this->db->select("d.value, a.answer", false);
		$this->db->from("z_survey_response_answer a");
		$this->db->join("z_survey_response b","a.survey_response_id = b.id AND b.deleted = 0");
		$this->db->join("z_survey_question c","a.survey_question_id = c.id AND c.deleted = 0");
		$this->db->join("z_survey_sugestion d","a.survey_sugestion_id = d.id AND d.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($internal_id != 'ALL') 
		{
			$this->db->where("b.kode", $internal_id);
		}
		if ($survey_question_id != 'ALL') 
		{
			$this->db->where("c.id", $survey_question_id);
		}
		if ($survey_response_id != 'ALL') 
		{
			$this->db->where("b.id", $survey_response_id);
		}
		$this->db->group_by("a.id");
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $survey_question_id, $survey_response_id)
	{
		$this->db->select("SUM(d.value) as jumlah_value", false);
		$this->db->from("z_survey_response_answer a");
		$this->db->join("z_survey_response b","a.survey_response_id = b.id AND b.deleted = 0");
		$this->db->join("z_survey_question c","a.survey_question_id = c.id AND c.deleted = 0");
		$this->db->join("z_survey_sugestion d","a.survey_sugestion_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_survey e","a.survey_id = e.id AND e.deleted = 0");
		$this->db->join("z_audit_internal f","b.kode = f.id AND f.deleted = 0");
		$this->db->join("z_audit_internal_surat_tugas g","f.id = g.internal_id AND g.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(f.start_date) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($internal_id != 'ALL') 
		{
			$this->db->where("f.id", $internal_id);
		}
		if ($pelaksana_id != 'ALL') 
		{
			$this->db->where("f.pelaksana_id", $pelaksana_id);
		}
		if ($aspek != 'ALL') 
		{
			if ($aspek == 'ASSURANCE') 
			{
				$this->db->where("f.tipe_id IN ('1','2','3','4')");
			}
			else if ($aspek == 'CONSULTING') 
			{
				$this->db->where("f.sub_tipe_id IN ('14','25','27')");
			}
		}
		else
		{
			$this->db->where("(f.tipe_id IN ('1','2','3','4') OR f.sub_tipe_id IN ('14','25','27'))");
		}
		// if ($aspek != 'ALL') 
		// {
		// 	$this->db->where("e.aspek", $aspek);
		// }
		if ($survey_question_id != 'ALL') 
		{
			$this->db->where("c.id", $survey_question_id);
		}
		if ($survey_response_id != 'ALL') 
		{
			$this->db->where("b.id", $survey_response_id);
		}
		$result = $this->db->get()->row();
		return $result;
	}
}