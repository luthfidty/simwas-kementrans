<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit_internal_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_audit_internal';
	protected $set_created	= false;
	protected $set_modified	= false;

	public function __construct()
	{
		parent::__construct();
	}

	public function cek_inspektorat_id($users_id)
	{
		$this->db->select("a.inspektorat_id", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("users b","a.users_id = b.id");
		$this->db->where("a.users_id", $users_id);
		$result = $this->db->get()->row();
		return $result->inspektorat_id;
	}

	public function cek_posisi_auditor($internal_id, $users_id)
	{
		$this->db->select("c.posisi_id", false);
		$this->db->from("users a");
		$this->db->join("z_manajemen_auditor b","a.id = b.users_id");
		$this->db->join("z_audit_internal_auditor c","b.id = c.auditor_id");
		$this->db->join("z_audit_internal d","c.internal_id = d.id");
		$this->db->where("d.id", $internal_id);
		$this->db->where("c.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->where("a.id", $users_id);
		$result = $this->db->get()->row();
		return $result->posisi_id;
	}

	public function cek_posisi($internal_id, $posisi_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$this->db->where("posisi_id", $posisi_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function cek_intruksi_kksar($internal_id, $users_id, $kategori)
	{
		$this->db->select("a.*", false);
		$this->db->from("users a");
		$this->db->join("z_manajemen_auditor b","a.id = b.users_id");
		$this->db->join("z_audit_internal_instruksi c","b.id = c.auditor_id");
		$this->db->join("z_audit_internal d","c.internal_id = d.id");
		$this->db->where("d.id", $internal_id);
		$this->db->where("c.kategori", $kategori);
		$this->db->where("c.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->where("a.id", $users_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function jumlah_pka_all($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_pka");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("revisi", 0);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		if ($result->jumlah == 0) { $jumlah = 1; } else { $jumlah = $result->jumlah; }
		return $jumlah;
	}

	public function jumlah_pka_done($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_pka");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("status IN('2','4')");
		$this->db->where("revisi", 0);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result->jumlah;
	}

	public function jumlah_obrik_all($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_obrik");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		if ($result->jumlah == 0) { $jumlah = 1; } else { $jumlah = $result->jumlah; }
		return $jumlah;
	}

	public function jumlah_obrik_done($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_obrik");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("status IN('2')");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result->jumlah;
	}

	public function jumlah_tao_all($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_pka");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$cek_pka = $this->db->get()->row();
		if ($cek_pka)
		{
			if ($cek_pka->tipe == 'UPLOAD')
			{
				$this->db->select("COUNT(id) as jumlah", false);
				$this->db->from("z_audit_internal_kka");
				$this->db->where("internal_id", $internal_id);
				$this->db->where("deleted", 0);
				$result = $this->db->get()->row();
				if ($result->jumlah == 0) { $jumlah = 1; } else { $jumlah = $result->jumlah; }
			}
			else
			{
				$this->db->select("COUNT(a.id) as jumlah", false);
				$this->db->from("z_audit_internal_tao a");
				$this->db->join("z_audit_internal_pka b","a.internal_pka_id = b.id","LEFT");
				$this->db->where("a.internal_id", $internal_id);
				$this->db->where("a.deleted", 0);
				$this->db->where("b.revisi", 0);
				$result = $this->db->get()->row();
				if ($result->jumlah == 0) { $jumlah = 1; } else { $jumlah = $result->jumlah; }
			}
		}
		else
		{
			$jumlah = 1;
		}

		return $jumlah;
	}

	public function jumlah_tao_done($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_pka");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$cek_pka = $this->db->get()->row();
		if ($cek_pka)
		{
			if ($cek_pka->tipe == 'UPLOAD')
			{
				$this->db->select("COUNT(id) as jumlah", false);
				$this->db->from("z_audit_internal_kka");
				$this->db->where("internal_id", $internal_id);
				// $this->db->where("status IN ('2','4')");
				$this->db->where("deleted", 0);
				$this->db->where("locked",1);
				$result = $this->db->get()->row();
				$jumlah = $result->jumlah;
			}
			else
			{
				$this->db->select("COUNT(a.id) as jumlah", false);
				$this->db->from("z_audit_internal_tao a");
				$this->db->join("z_audit_internal_pka b","a.internal_pka_id = b.id","LEFT");
				$this->db->where("a.internal_id", $internal_id);
				$this->db->where("a.locked",1);
				$this->db->where("a.deleted", 0);
				$this->db->where("b.revisi", 0);
				$result = $this->db->get()->row();
				$jumlah = $result->jumlah;
			}
		}
		else
		{
			$jumlah = 0;
		}

		return $jumlah;
	}

	public function jumlah_kksar1_all($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 1);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		if ($result->jumlah == 0) { $jumlah = 1; } else { $jumlah = $result->jumlah; }
		return $jumlah;
	}

	public function jumlah_kksar1_done($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 1);
		$this->db->where("status IN('11')");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result->jumlah;
	}

	public function jumlah_kksar2_all($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 2);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		if ($result->jumlah == 0) { $jumlah = 1; } else { $jumlah = $result->jumlah; }
		return $jumlah;
	}

	public function jumlah_kksar2_done($internal_id)
	{
		$cek_daltu = $this->cek_posisi($internal_id, 2);
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 2);
		if ($cek_daltu)
		{
			$this->db->where("status IN('4')");
		}
		else
		{
			$this->db->where("status IN('2','4')");
		}
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result->jumlah;
	}

	public function jumlah_kksar3_all($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 3);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		if ($result->jumlah == 0) { $jumlah = 1; } else { $jumlah = $result->jumlah; }
		return $jumlah;
	}

	public function jumlah_kksar3_done($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_kksar");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 3);
		$this->db->where("status IN('11')");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result->jumlah;
	}

	public function jumlah_tanggapan_all($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_kksar_tanggapan");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		if ($result->jumlah == 0) { $jumlah = 1; } else { $jumlah = 1; }
		return $jumlah;
	}

	public function jumlah_tanggapan_done($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_kksar_tanggapan");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		if ($result->jumlah == 0) { $jumlah = 0; } else { $jumlah = 1; }
		return $jumlah;
	}

	public function jumlah_lhp_konsep_all($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_lhp");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 'KONSEP');
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		if ($result->jumlah == 0) { $jumlah = 1; } else { $jumlah = $result->jumlah; }
		return $jumlah;
	}

	public function jumlah_lhp_konsep_done($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_lhp");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 'KONSEP');
		$this->db->where("status", 7);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result->jumlah;
	}

	public function jumlah_lhp_final_all($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_lhp");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 'FINAL');
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		if ($result->jumlah == 0) { $jumlah = 1; } else { $jumlah = $result->jumlah; }
		return $jumlah;
	}

	public function jumlah_lhp_final_done($internal_id)
	{
		$this->db->select("COUNT(id) as jumlah", false);
		$this->db->from("z_audit_internal_lhp");
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", 'FINAL');
		// $this->db->where("status IN('2','4')");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result->jumlah;
	}

	public function get_data_penugasan($start_date, $end_date, $internal_id, $auditor_id)
	{
		$this->db->select("a.tanggal", false);
		$this->db->from("z_audit_internal_auditor_detail a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_parameter_pengawasan_tipe_sub d","c.sub_tipe_id = d.id AND d.deleted = 0 AND d.blocked = 1");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.auditor_id", $auditor_id);
		if ($internal_id != '')
		{
			$this->db->where("c.id !=", $internal_id);
		}
		$this->db->where("DATE(a.tanggal) BETWEEN '$start_date' AND '$end_date'");
		$this->db->group_by("a.tanggal");
		$data = $this->db->get()->result();

		$this->db->select("a.tanggal", false);
		$this->db->from("z_audit_internal_auditor_detail a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","a.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_parameter_pengawasan_tipe_sub d","c.sub_tipe_id = d.id AND d.deleted = 0 AND d.blocked = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.auditor_id", $auditor_id);
		if ($internal_id != '')
		{
			$this->db->where("c.id !=", $internal_id);
		}
		$this->db->where("DATE(a.tanggal) BETWEEN '$start_date' AND '$end_date'");
		$this->db->group_by("a.tanggal");
		$data2 = $this->db->get()->result();

		if ($data)
		{
			// BLOCK DATE
			foreach($data as $row)
			{
				$tanggal1[] = $row->tanggal;
			}
			$dateblock = $tanggal1;

			// AVAILABLE DATE
			$interval = new DateInterval('P1D');
			$realEnd  = new DateTime($end_date);
			$realEnd->add($interval);
			$period = new DatePeriod(new DateTime($start_date), $interval, $realEnd);
			foreach($period as $date)
			{
				$tanggal2[] = $date->format('Y-m-d');
			}
			$currentdate = $tanggal2;

			if (COUNT($dateblock) > 0)
			{
				// Cari tanggal yang sama
				$arraydiff = array_diff($currentdate, $dateblock);
				foreach ($arraydiff as $key => $value)
				{
					$result[] = $value;
				}
			}
			else
			{
				$result = $currentdate;
			}

			$dateavailable           = $result;
			$result['status']        = 'success';
			$result['data']          = $data;
			$result['data2']         = $data2;
			$result['dateblock']     = $dateblock;
			$result['dateavailable'] = $dateavailable;
			$result['datadouble']    = false;
			$result['showtugas']     = true;
		}
		else
		{
			// AVAILABLE DATE
			$interval = new DateInterval('P1D');
			$realEnd  = new DateTime($end_date);
			$realEnd->add($interval);
			$period   = new DatePeriod(new DateTime($start_date), $interval, $realEnd);
			foreach($period as $date)
			{
				$result[] = $date->format('Y-m-d');
			}
			$dateavailable = $result;

			$result['status']        = 'error';
			$result['data']          = $data;
			$result['data2']         = $data2;
			$result['dateblock']     = null;
			$result['dateavailable'] = $dateavailable;
			if ($data2)
			{
				$result['datadouble']    = true;
				$result['showtugas']     = true;
			}
			else
			{
				$result['datadouble']    = false;
				$result['showtugas']     = false;
			}
		}
		return $result;
	}

	public function get_data_penugasan_duplicate($internal_id, $auditor_id, $start_date, $end_date)
	{
		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id","LEFT");
		$this->db->join("z_audit_internal_auditor j","a.id = j.internal_id AND j.deleted = 0");
		$this->db->join("z_audit_internal_auditor_detail k","j.id = k.internal_auditor_id AND k.deleted = 0");
		if ($internal_id != 'ALL')
		{
			$this->db->where("a.id !=", $internal_id);
		}
		$this->db->where("j.auditor_id", $auditor_id);
		$this->db->where("j.kategori", "INTERNAL");
		$this->db->where("a.deleted", 0);
		$this->db->where("DATE(k.tanggal) BETWEEN '$start_date' AND '$end_date'");
		$this->db->group_by("a.id");
		$this->db->order_by("a.start_date","DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_surat_tugas($internal_id)
	{
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_surat_tugas");
		$this->db->where("internal_id", $internal_id);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_konfirmasi_kehadiran($pegawai_id)
	{
		$tanggal_awal   = date('Y-m-d');
		$tanggal_akhir  = date('Y-m-d', strtotime('+1 days', strtotime($tanggal_awal)));

		$this->db->select("b.*, a.id as internal_auditor_id", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_surat_tugas c","a.internal_id = c.internal_id");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.konfirmasi", 0);
		$this->db->where("a.auditor_id", $pegawai_id);
		$this->db->where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->group_by("a.internal_id");
		$this->db->order_by("b.start_date");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_ba_pemantauan($internal_id)
	{
		$this->db->select("e.*, f.tanggal as st_tanggal, f.nomor as st_nomor, f.auditor_id_ttd as users_id_ttd, f.auditor_jabatan_ttd as users_jabatan_ttd", false);
		$this->db->from("z_audit_internal_tlhp a");
		$this->db->join("z_audit_internal_tlhp_temuan b","a.id = b.internal_tlhp_id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","b.id = c.internal_tlhp_temuan_id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_tindaklanjut d","c.id = d.internal_tlhp_rekomendasi_id AND d.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_ba e","d.internal_tlhp_ba_kode = e.kode AND e.deleted = 0 AND e.status = 1");
		$this->db->join("z_audit_internal_surat_tugas f","d.internal_st_id = f.internal_id");
		$this->db->where("a.deleted", 0);
		$this->db->where("d.internal_st_id",$internal_id);
		$this->db->group_by("e.id");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_status_survey($start_date, $end_date, $pegawai_id)
	{
		$this->db->select("a.id, a.judul, a.start_date, a.end_date, a.tipe_id, a.sub_tipe_id, COUNT(c.id) as jumlah_responden", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0");
		$this->db->join("z_survey_response c","a.id = c.kode AND c.deleted = 0", "LEFT");
		$this->db->join("z_survey d","c.survey_id = d.id AND d.deleted = 0", "LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.survey", 1);
		$this->db->where("a.end_date BETWEEN '$start_date' AND '$end_date'");
		if ($pegawai_id != 'ALL') {
			$this->db->where("b.auditor_id", $pegawai_id);
		}
		$this->db->where("(a.tipe_id IN ('1','2','3','4') OR a.sub_tipe_id IN ('14','25','27'))");
		$this->db->group_by("a.id");
		$this->db->order_by("a.start_date", "DESC");
		$this->db->having("COUNT(c.id) < 1");
		$result = $this->db->get()->result();
		return $result;
	}
}
