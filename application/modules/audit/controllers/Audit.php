<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit extends Cms_Controller {

	var $module_path = '/audit';
	var $controller_path = '/audit';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit_internal_model', null, true);
		$this->load->model('espj/spj_model', null, true);
		$this->load->model('espj/spj_non_model', null, true);
		$this->load->model('tlhp/audit_internal_tlhp_model', null, true);
		$this->load->model('ebmn/bmn_model', null, true);
	}

    public function index()
    {
        redirect('audit/audit/maintenance');
        return;
                // Sementara dialihkan ke halaman maintenance (aktifkan kembali baris di bawah jika sudah siap)
                // Template::redirect('audit/manajemen/pelaksanaan');
    }

    public function maintenance()
    {
        if (!$this->auth->is_logged_in()) {
            redirect('login');
            return;
        }

        Template::set('hide_sidebar', true);
        Template::set('toolbar_title', 'SIMWAS Audit - Under Maintenance');
        Template::render('wide_simwas');
    }


	public function view()
	{
		$this->auth->restrict('Audit.Audit.Index');
		$users_id = base64_decode($this->uri->segment(4));
		if ($this->input->post('cari'))
		{
			$bulan 		   = $this->input->post('bulan');
			$tahun 		   = $this->input->post('tahun');
			$tanggal_awal  = $tahun.'-'.$bulan.'-01';
			$tanggal_akhir = date('Y-m-t', strtotime($tanggal_awal));
			$start_date    = $tanggal_awal.' 00:00:00';
			$end_date      = $tanggal_akhir.' 24:00:00';
			$hari_ini 	   = date('Y-m-d');
		}
		else
		{
			$bulan 		   = date('m');
			$tahun 		   = date('Y');
			$tanggal_awal  = $tahun.'-'.$bulan.'-01';
			$tanggal_akhir = date('Y-m-t', strtotime($tanggal_awal));
			$start_date    = date('Y-m-01 00:00:00');
			$end_date 	   = date('Y-m-t 24:00:00');
			$hari_ini 	   = date('Y-m-d');
		}

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		if ($users_id != '')
		{
			$this->db->where("users_id",$users_id);
		}
		else
		{
			$this->db->where("users_id",$this->auth->user_id());
		}
		$users = $this->db->get()->row();
		Template::set('users', $users);

		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_tipe");
		$this->db->where("deleted",0);
		$records_tipe_pengawasan = $this->db->get()->result();
		Template::set('records_tipe_pengawasan', $records_tipe_pengawasan);

		$this->db->select("a.*, b.id as internal_plan_id, b.kode, b.tugas, b.indikator_pk, b.rincian_tahapan, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal_plan_auditor a");
		$this->db->join("z_audit_internal_plan b","a.internal_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","b.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.auditor_id",$users->id);
		$this->db->where("a.deleted",0);
		$this->db->where("b.deleted",0);
		$this->db->where("MONTH(b.start_date) = '$bulan'");
		$this->db->where("YEAR(b.start_date) = '$tahun'");
		$this->db->order_by("b.start_date", "DESC");
		$records_perencanaan_audit = $this->db->get()->result();
		Template::set('records_perencanaan_audit', $records_perencanaan_audit);

		$this->db->distinct();
		$this->db->select("a.*, b.kode, b.judul, b.tugas, b.start_date as start_date_header, b.end_date as end_date_header, b.jenis_perjadin, d.nama as tipe_pengawasan, d.id as tipe_pengawasan_id", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","b.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.auditor_id",$users->id);
		$this->db->where("a.deleted",0);
		$this->db->where("b.deleted",0);
		$this->db->where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.auditor_id = '$users->id' AND a.deleted = 0 AND b.deleted = 0 OR b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.auditor_id = '$users->id' AND a.deleted = 0 AND b.deleted = 0 OR '$tanggal_awal' BETWEEN b.start_date AND b.end_date AND a.auditor_id = '$users->id' AND a.deleted = 0 AND b.deleted = 0");
		$this->db->order_by("b.start_date", "DESC");
		$records_pelaksanaan_audit = $this->db->get()->result();
		Template::set('records_pelaksanaan_audit', $records_pelaksanaan_audit);

		// Persetujuan Eselon II
		$this->db->select("a.*, c.foto, c.nama as propose_name, b.propose_date, b.nomor, b.tanggal as tanggal_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id");
		$this->db->join("z_manajemen_auditor c","b.propose_by = c.users_id","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("b.status",1);
		if ($this->auth->role_id() == 6 || $this->auth->role_id() == 9 || $this->auth->user_id() == 192 || $this->auth->user_id() == 193)
		{
			$this->db->where("b.auditor_id_ttd",$users->id);
		}
		$this->db->order_by("a.start_date", "DESC");
		$result_st_approval = $this->db->get()->result();
		Template::set('result_st_approval', $result_st_approval);

		$this->db->select("a.*, b.display_name as auditor_nama, d.nomor", false);
		$this->db->from("z_audit_internal_kksar a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_audit_internal c","a.internal_id = c.id");
		$this->db->join("z_audit_internal_surat_tugas d","c.id = d.internal_id","LEFT");
		$this->db->where("a.status", 10);
		$this->db->where("a.kategori", 1);
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($this->auth->role_id() == 6 || $this->auth->role_id() == 9)
		{
			$this->db->where("c.pelaksana_id",$users->inspektorat_id);
		}
		$this->db->order_by("c.start_date", "DESC");
		$result_kksar1 = $this->db->get()->result();
		Template::set('result_kksar1', $result_kksar1);

		$this->db->select("a.*, b.display_name as auditor_nama, d.nomor", false);
		$this->db->from("z_audit_internal_kksar a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_audit_internal c","a.internal_id = c.id");
		$this->db->join("z_audit_internal_surat_tugas d","c.id = d.internal_id","LEFT");
		$this->db->where("a.status", 10);
		$this->db->where("a.kategori", 3);
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($this->auth->role_id() == 6 || $this->auth->role_id() == 9)
		{
			$this->db->where("c.pelaksana_id",$users->inspektorat_id);
		}
		$this->db->order_by("c.start_date", "DESC");
		$result_kksar3 = $this->db->get()->result();
		Template::set('result_kksar3', $result_kksar3);

		$this->db->select("a.*, b.display_name as auditor_nama, d.nomor", false);
		$this->db->from("z_audit_internal_lhp a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_audit_internal c","a.internal_id = c.id");
		$this->db->join("z_audit_internal_surat_tugas d","c.id = d.internal_id","LEFT");
		$this->db->where("a.status", 6);
		$this->db->where("a.kategori", "KONSEP");
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($this->auth->role_id() == 6 || $this->auth->role_id() == 9)
		{
			$this->db->where("c.pelaksana_id",$users->inspektorat_id);
		}
		$this->db->order_by("c.start_date", "DESC");
		$result_konsep_lhp = $this->db->get()->result();
		Template::set('result_konsep_lhp', $result_konsep_lhp);

		// request jasmine terkait alert masa upload pelaporan
		$auditor_id      = $users->id;
		$cut_off         = '2021-07-01';
		$alert_laporan   = array();
		$this->db->select("a.*, c.nama as pelaksana, d.nomor as nomor_st, e.nama as sub_tipe_pelaksanaan, g.status as status_st");
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas d","a.id = d.internal_id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub e", "a.sub_tipe_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditor f", "b.auditor_id = f.id", "LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","a.id = g.internal_id","LEFT");
		$this->db->where("a.deleted",0);
		// $this->db->where("a.pelaksana_id",1);
		$this->db->where("b.auditor_id",$auditor_id);
		// $this->db->where("f.inspektorat_id",1);
		$this->db->group_by("a.id");
		$records_laporan = $this->db->get()->result();
		foreach ($records_laporan as $row)
		{
			if ($this->auth->role_id() != 4)
			{
				if ($row->status_st == 2)
				{
					if ($row->start_date == $row->end_date)
					{
						$waktu_pelaksana = tanggal($row->start_date);
					}
					else
					{
						$waktu_pelaksana = tanggal($row->start_date).' s/d '.tanggal($row->end_date);
					}

					if (trim($row->judul) != '')
					{
						$judul = $row->judul;
					}
					else
					{
						$judul = $row->tugas;
					}

					$this->db->select("COUNT(*) as jumlah");
					$this->db->from("z_audit_internal_lampiran");
					$this->db->where("internal_id",$row->id);
					$this->db->where("kategori","LAPORAN PENUGASAN");
					$this->db->where("deleted",0);
					$this->db->group_by("internal_id");
					$dokumen_laporan = $this->db->get()->row();
					if (strtotime($row->start_date) > strtotime($cut_off))
					{
						if (!$dokumen_laporan)
						{
							date_default_timezone_set("Asia/Jakarta");
							$time   = date('Y-m-d H:i:s');
							$durasi = (strtotime($time) - strtotime($row->end_date));
							$a      = floor($durasi / 86400);
							$sisa   = $durasi % 86400;
							$b      = floor($sisa / 3600);
							$sisa   = $sisa % 3600;
							$c      = floor($sisa / 60);
							$sisa   = $sisa % 60;
							$d      = floor($sisa / 1);

							$upload_laporan = true;
							if ($row->sub_tipe_id == 71)
							{
								$batas_laporan = 2;
								if ($a > 0)
								{
									$bgColor    = 'red';
									$bgBtnColor = '#b20000 linear-gradient(180deg,#b20000,#890000) repeat-x!important';
									$fontColor  = 'white';
									$fontColor2 = 'red';
									if ($a == 1)
									{
										$keterangan_deadline = 'Hari Ini Terakhir';
									}
									else if ($a > 1)
									{
										$keterangan_deadline = 'Sudah Melewati Batas Waktu';
										$upload_laporan      = false;
									}
									$alert_laporan[] = array(
										'id'                   => $row->id,
										'tugas'                => $row->tugas,
										'judul'                => $judul,
										'pelaksana'            => $row->pelaksana,
										'waktu_pelaksana'      => $waktu_pelaksana,
										'nomor_st'             => $row->nomor_st,
										'sub_tipe_pelaksanaan' => $row->sub_tipe_pelaksanaan,
										'batas_laporan'        => $batas_laporan,
										'upload_laporan'       => $upload_laporan,
										'keterangan_deadline'  => $keterangan_deadline,
										'bgColor'              => $bgColor,
										'bgBtnColor'           => $bgBtnColor,
										'fontColor'            => $fontColor,
										'fontColor2'           => $fontColor2,
									);
								}
							}
							else
							{
								$batas_laporan = 5;
								if ($a > 0)
								{
									$bgColor    = 'yellow';
									$bgBtnColor = '#dca500 linear-gradient(180deg,#be8e00,#836200) repeat-x!important';
									$fontColor  = '#c15800';
									$fontColor2 = '#fd7e14';
									if ($a > 2)
									{
										$bgColor    = 'red';
										$bgBtnColor = '#b20000 linear-gradient(180deg,#b20000,#890000) repeat-x!important';
										$fontColor  = 'white';
										$fontColor2 = 'red';
									}

									if ($a > 5)
									{
										$keterangan_deadline = 'Sudah Melewati Batas Waktu';
										$upload_laporan      = false;
									}
									else if ($a == 0)
									{
										$keterangan_deadline = '4 Hari lagi';
									}
									else if ($a == 1)
									{
										$keterangan_deadline = '3 Hari lagi';
									}
									else if ($a == 2)
									{
										$keterangan_deadline = '2 Hari lagi';
									}
									else if ($a == 3)
									{
										$keterangan_deadline = '1 Hari lagi';
									}
									else if ($a == 4)
									{
										$keterangan_deadline = 'Hari Ini Terakhir';
									}
									$alert_laporan[] = array(
										'id'                   => $row->id,
										'tugas'                => $row->tugas,
										'judul'                => $judul,
										'pelaksana'            => $row->pelaksana,
										'waktu_pelaksana'      => $waktu_pelaksana,
										'nomor_st'             => $row->nomor_st,
										'sub_tipe_pelaksanaan' => $row->sub_tipe_pelaksanaan,
										'batas_laporan'        => $batas_laporan,
										'upload_laporan'       => $upload_laporan,
										'keterangan_deadline'  => $keterangan_deadline,
										'bgColor'              => $bgColor,
										'bgBtnColor'           => $bgBtnColor,
										'fontColor'            => $fontColor,
										'fontColor2'           => $fontColor2,
									);
								}
							}
						}
					}
				}
			}
		}
		Template::set('alert_laporan', $alert_laporan);

		// TTD PERJADIN PEGAWAI
		$records_spj = $this->spj_model->get_status('PENDING', 'TTD', $users->id);
		$today = date('Y-m-d');
		$time  = date('G');
		foreach ($records_spj as $row)
		{
			if ($row->status_spj == '0' && $row->ttd == '0' || $row->status_spj == '4' && $row->ttd == '0')
			{
				if ($row->tipe_id == '5')
				{
					if ($row->end_date == $today)
					{
						if ($time >= '12')
						{
							$ttd = true;
						}
						else
						{
							$ttd = false;
						}
					}
					else if ($row->end_date < $today)
					{
						$ttd = true;
					}
					else
					{
						$ttd = false;
					}
				}
				else
				{
					$ttd = true;
				}
			}
			else
			{
				$ttd = false;
			}

			if ($ttd == true)
			{
				if ($row->start_date != $row->end_date) {
					$tanggal_st = tanggal2($row->start_date).' s.d. '.tanggal2($row->end_date);
				} else {
					$tanggal_st = tanggal2($row->start_date);
				}
				
				$alert_spj[] = array(
					'id'                  => $row->id,
					'spj_id'              => $row->spj_id,
					'spj_pelaksana_id'    => $row->spj_pelaksana_id,
					'judul'               => $row->judul,
					'tanggal_pelaksanaan' => $tanggal_st,
				);
			}
		}
		Template::set('alert_spj', $alert_spj);

		// KONFIRMASI KEHADIRAN
		// if ($this->auth->user_id() == 1 || $users->status_pegawai == 'CPNS')
		// {
		// 	$records_konfirmasi = $this->audit_internal_model->get_konfirmasi_kehadiran($users->id);
		// 	foreach ($records_konfirmasi as $row)
		// 	{
		// 		if ($today == $row->start_date)
		// 		{
		// 			$konfirmasi = false;
		// 		}
		// 		else
		// 		{
		// 			if ($time < '16')
		// 			{
		// 				$konfirmasi = true;
		// 			}
		// 			else
		// 			{
		// 				$konfirmasi = false;
		// 			}
		// 		}

		// 		if ($konfirmasi == true)
		// 		{
		// 			$alert_konfirmasi[] = array(
		// 				'id'                  => $row->id,
		// 				'internal_auditor_id' => $row->internal_auditor_id,
		// 				'judul'               => $row->judul,
		// 			);
		// 		}
		// 	}
		// 	Template::set('alert_konfirmasi', $alert_konfirmasi);
		// }

		// TTD Berita Acara TL
		$records_ba = $this->audit_internal_tlhp_model->get_ba_ttd($users->id);
		foreach ($records_ba as $row)
		{
			$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut_ba_list($row->id, 'ALL', false);
			$jumlah_tl = COUNT($tindaklanjut);
			$alert_ba[] = array(
				'id'          => $row->id,
				'eselon_nama' => $row->eselon_nama,
				'satker_nama' => $row->satker_nama,
				'kode_ba'     => $row->kode,
				'tanggal_ba'  => $row->tanggal,
				'jumlah_tl'   => $jumlah_tl,
			);
		}
		Template::set('alert_ba', $alert_ba);

		// TTD NONPERJADIN & PAKET MEETING
		$records_ttd_spj_nonperjadin_pengaju  = $this->spj_non_model->get_status('PENGAJU', 'TTD', $users->id);
		$records_ttd_spj_nonperjadin_penerima = $this->spj_non_model->get_status('PENERIMA', 'TTD', $users->id);
		foreach ($records_ttd_spj_nonperjadin_pengaju as $row)
		{
			$alert_spj_nonperjadin[] = array(
				'id'       => $row->id,
				'kategori' => $row->kategori,
				'judul'    => $row->uraian,
			);
		}
		foreach ($records_ttd_spj_nonperjadin_penerima as $row)
		{
			$alert_spj_nonperjadin[] = array(
				'id'    	 => $row->id,
				'kategori' => $row->kategori,
				'judul'    => $row->uraian,
			);
		}
		Template::set('alert_spj_nonperjadin', $alert_spj_nonperjadin);

		// KONFIRMASI LINK SURVEY
		$start_date_survey = '2023-01-01';
		$end_date_survey   = date('Y-m-d');
		$records_survey    = $this->audit_internal_model->get_status_survey($start_date_survey, $end_date_survey, $users->id);
		foreach ($records_survey as $row)
		{
			if ($row->tipe_id == 1 || $row->tipe_id == 2 || $row->tipe_id == 3 || $row->tipe_id == 4)
			{
				$tipe_survey = 1;
			}
			else
			{
				if ($row->sub_tipe_id == 14 || $row->sub_tipe_id == 25 || $row->sub_tipe_id == 27)
				{
					$tipe_survey = 2;
				}
				else
				{
					$tipe_survey = 2;
				}
			}
			$alert_survey[] = array(
				'id'               => $row->id,
				'judul'            => $row->judul,
				'start_date'       => $row->start_date,
				'end_date'         => $row->end_date,
				'tipe_survey'      => $tipe_survey,
				'jumlah_responden' => $row->jumlah_responden,
			);
		}
		Template::set('alert_survey', $alert_survey);

		// REMINDER PENGEMBALIAN ASET BMN
		$records_pengembalian = $this->bmn_model->get_data_pengembalian_overdue($users->id);
		foreach ($records_pengembalian as $row)
		{
			$aset = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
			$alert_pengembalian[] = array(
				'id'               	   => $row->id,
				'kode_barang'          => $aset->kode_barang,
				'nup'            	   => $aset->nup,
				'nama_barang'          => $aset->nama_barang,
				'merk'                 => $aset->merk,
				'tanggal_peminjaman'   => $row->tanggal_peminjaman,
				'tanggal_pengembalian' => $row->tanggal_pengembalian,
			);
		}
		Template::set('alert_pengembalian', $alert_pengembalian);
	
		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		Template::set('toolbar_title','Dashboard Penugasan');
		Template::render('wide_simwas');
	}

	public function index_tes()
	{
		$this->auth->restrict('Audit.Audit.Index');
		if ($this->input->post('cari'))
		{
			$bulan 		   = $this->input->post('bulan');
			$tahun 		   = $this->input->post('tahun');
			$tanggal_awal  = $tahun.'-'.$bulan.'-01';
			$tanggal_akhir = date('Y-m-t', strtotime($tanggal_awal));
			$start_date    = $tanggal_awal.' 00:00:00';
			$end_date      = $tanggal_akhir.' 24:00:00';
			$hari_ini 	   = date('Y-m-d');
		}
		else
		{
			$bulan 		   = date('m');
			$tahun 		   = date('Y');
			$tanggal_awal  = $tahun.'-'.$bulan.'-01';
			$tanggal_akhir = date('Y-m-t', strtotime($tanggal_awal));
			$start_date    = date('Y-m-01 00:00:00');
			$end_date 	   = date('Y-m-t 24:00:00');
			$hari_ini 	   = date('Y-m-d');
		}

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);

		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_tipe");
		$this->db->where("deleted",0);
		$records_tipe_pengawasan = $this->db->get()->result();
		Template::set('records_tipe_pengawasan', $records_tipe_pengawasan);

		$this->db->select("a.*, b.id as internal_plan_id, b.kode, b.tugas, b.indikator_pk, d.nama as tipe_pengawasan", false);
		$this->db->from("z_audit_internal_plan_auditor a");
		$this->db->join("z_audit_internal_plan b","a.internal_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","b.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.auditor_id",$users->id);
		$this->db->where("a.deleted",0);
		$this->db->where("b.deleted",0);
		$this->db->where("MONTH(b.start_date) = '$bulan'");
		$this->db->where("YEAR(b.start_date) = '$tahun'");
		$this->db->order_by("b.start_date", "DESC");
		$records_perencanaan_audit = $this->db->get()->result();
		Template::set('records_perencanaan_audit', $records_perencanaan_audit);

		$this->db->select("a.*, b.kode, b.tugas, b.start_date as start_date_header, b.end_date as end_date_header, b.jenis_perjadin, d.nama as tipe_pengawasan, d.id as tipe_pengawasan_id", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","b.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.auditor_id",$users->id);
		$this->db->where("a.deleted",0);
		$this->db->where("b.deleted",0);
		$this->db->where("MONTH(b.start_date) = '$bulan'");
		$this->db->where("YEAR(b.start_date) = '$tahun'");
		$this->db->order_by("b.start_date", "DESC");
		$records_pelaksanaan_audit = $this->db->get()->result();
		Template::set('records_pelaksanaan_audit', $records_pelaksanaan_audit);

		// Persetujuan Eselon II
		$this->db->select("a.*, c.foto, c.nama as propose_name, b.propose_date, b.nomor, b.tanggal as tanggal_st", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id");
		$this->db->join("z_manajemen_auditor c","b.propose_by = c.users_id","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("b.status",1);
		if ($this->auth->role_id() == 6 || $this->auth->role_id() == 9)
		{
			$this->db->where("b.auditor_id_ttd",$users->id);
		}
		$this->db->order_by("a.start_date", "DESC");
		$result_st_approval = $this->db->get()->result();
		Template::set('result_st_approval', $result_st_approval);

		$this->db->select("a.*, b.display_name as auditor_nama, d.nomor", false);
		$this->db->from("z_audit_internal_kksar a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_audit_internal c","a.internal_id = c.id");
		$this->db->join("z_audit_internal_surat_tugas d","c.id = d.internal_id","LEFT");
		$this->db->where("a.status", 10);
		$this->db->where("a.kategori", 1);
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($this->auth->role_id() == 6 || $this->auth->role_id() == 9)
		{
			$this->db->where("c.pelaksana_id",$users->inspektorat_id);
		}
		$this->db->order_by("c.start_date", "DESC");
		$result_kksar1 = $this->db->get()->result();
		Template::set('result_kksar1', $result_kksar1);

		$this->db->select("a.*, b.display_name as auditor_nama, d.nomor", false);
		$this->db->from("z_audit_internal_kksar a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_audit_internal c","a.internal_id = c.id");
		$this->db->join("z_audit_internal_surat_tugas d","c.id = d.internal_id","LEFT");
		$this->db->where("a.status", 10);
		$this->db->where("a.kategori", 3);
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($this->auth->role_id() == 6 || $this->auth->role_id() == 9)
		{
			$this->db->where("c.pelaksana_id",$users->inspektorat_id);
		}
		$this->db->order_by("c.start_date", "DESC");
		$result_kksar3 = $this->db->get()->result();
		Template::set('result_kksar3', $result_kksar3);

		$this->db->select("a.*, b.display_name as auditor_nama, d.nomor", false);
		$this->db->from("z_audit_internal_lhp a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_audit_internal c","a.internal_id = c.id");
		$this->db->join("z_audit_internal_surat_tugas d","c.id = d.internal_id","LEFT");
		$this->db->where("a.status", 6);
		$this->db->where("a.kategori", "KONSEP");
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($this->auth->role_id() == 6 || $this->auth->role_id() == 9)
		{
			$this->db->where("c.pelaksana_id",$users->inspektorat_id);
		}
		$this->db->order_by("c.start_date", "DESC");
		$result_konsep_lhp = $this->db->get()->result();
		Template::set('result_konsep_lhp', $result_konsep_lhp);

		// request jasmine terkait alert masa upload pelaporan
		$auditor_id      = $users->id;
		$cut_off         = '2021-07-01';
		$alert_laporan   = array();
		$this->db->select("a.*, c.nama as pelaksana, d.nomor as nomor_st, e.nama as sub_tipe_pelaksanaan, g.status as status_st");
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas d","a.id = d.internal_id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub e", "a.sub_tipe_id = e.id", "LEFT");
		$this->db->join("z_manajemen_auditor f", "b.auditor_id = f.id", "LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","a.id = g.internal_id","LEFT");
		$this->db->where("a.deleted",0);
		$this->db->where("a.pelaksana_id",1);
		$this->db->where("b.auditor_id",$auditor_id);
		$this->db->where("f.inspektorat_id",1);
		$this->db->group_by("a.id");
		$records_laporan = $this->db->get()->result();
		foreach ($records_laporan as $row)
		{
			if ($row->status_st == 2)
			{
				if ($row->start_date == $row->end_date)
				{
					$waktu_pelaksana = tanggal($row->start_date);
				}
				else
				{
					$waktu_pelaksana = tanggal($row->start_date).' s/d '.tanggal($row->end_date);
				}

				$this->db->select("COUNT(*) as jumlah");
				$this->db->from("z_audit_internal_lampiran");
				$this->db->where("internal_id",$row->id);
				$this->db->where("kategori","LAPORAN PENUGASAN");
				$this->db->where("deleted",0);
				$this->db->group_by("internal_id");
				$dokumen_laporan = $this->db->get()->row();
				if (strtotime($row->start_date) > strtotime($cut_off))
				{
					if (!$dokumen_laporan)
					{
						date_default_timezone_set("Asia/Jakarta");
						$time   = date('Y-m-d H:i:s');
						$durasi = (strtotime($time) - strtotime($row->end_date));
						$a      = floor($durasi / 86400);
						$sisa   = $durasi % 86400;
						$b      = floor($sisa / 3600);
						$sisa   = $sisa % 3600;
						$c      = floor($sisa / 60);
						$sisa   = $sisa % 60;
						$d      = floor($sisa / 1);

						$upload_laporan = true;
						if ($row->sub_tipe_id == 71)
						{
							$batas_laporan = 2;
							if ($a > 0)
							{
								$bgColor    = 'red';
								$bgBtnColor = '#b20000 linear-gradient(180deg,#b20000,#890000) repeat-x!important';
								$fontColor  = 'white';
								$fontColor2 = 'red';
								if ($a == 1)
								{
									$keterangan_deadline = 'Hari Ini Terakhir';
								}
								else if ($a > 1)
								{
									$keterangan_deadline = 'Sudah Melewati Batas Waktu';
									$upload_laporan      = false;
								}
								$alert_laporan[] = array(
									'id'                   => $row->id,
									'tugas'                => $row->tugas,
									'judul'                => $row->judul,
									'pelaksana'            => $row->pelaksana,
									'waktu_pelaksana'      => $waktu_pelaksana,
									'nomor_st'             => $row->nomor_st,
									'sub_tipe_pelaksanaan' => $row->sub_tipe_pelaksanaan,
									'batas_laporan'        => $batas_laporan,
									'upload_laporan'       => $upload_laporan,
									'keterangan_deadline'  => $keterangan_deadline,
									'bgColor'              => $bgColor,
									'bgBtnColor'           => $bgBtnColor,
									'fontColor'            => $fontColor,
									'fontColor2'           => $fontColor2,
								);
							}
						}
						else
						{
							$batas_laporan = 5;
							if ($a > 0)
							{
								$bgColor    = 'yellow';
								$bgBtnColor = '#dca500 linear-gradient(180deg,#be8e00,#836200) repeat-x!important';
								$fontColor  = '#c15800';
								$fontColor2 = '#fd7e14';
								if ($a > 2)
								{
									$bgColor    = 'red';
									$bgBtnColor = '#b20000 linear-gradient(180deg,#b20000,#890000) repeat-x!important';
									$fontColor  = 'white';
									$fontColor2 = 'red';
								}

								if ($a > 5)
								{
									$keterangan_deadline = 'Sudah Melewati Batas Waktu';
									$upload_laporan      = false;
								}
								else if ($a == 0)
								{
									$keterangan_deadline = '4 Hari lagi';
								}
								else if ($a == 1)
								{
									$keterangan_deadline = '3 Hari lagi';
								}
								else if ($a == 2)
								{
									$keterangan_deadline = '2 Hari lagi';
								}
								else if ($a == 3)
								{
									$keterangan_deadline = '1 Hari lagi';
								}
								else if ($a == 4)
								{
									$keterangan_deadline = 'Hari Ini Terakhir';
								}
								$alert_laporan[] = array(
									'id'                   => $row->id,
									'tugas'                => $row->tugas,
									'judul'                => $row->judul,
									'pelaksana'            => $row->pelaksana,
									'waktu_pelaksana'      => $waktu_pelaksana,
									'nomor_st'             => $row->nomor_st,
									'sub_tipe_pelaksanaan' => $row->sub_tipe_pelaksanaan,
									'batas_laporan'        => $batas_laporan,
									'upload_laporan'       => $upload_laporan,
									'keterangan_deadline'  => $keterangan_deadline,
									'bgColor'              => $bgColor,
									'bgBtnColor'           => $bgBtnColor,
									'fontColor'            => $fontColor,
									'fontColor2'           => $fontColor2,
								);
							}
						}
					}
				}
			}
		}
		Template::set('alert_laporan', $alert_laporan);

		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
		Template::set('start_date', $start_date);
		Template::set('end_date', $end_date);
		Template::set('toolbar_title','Dashboard Penugasan');
		Template::render();
	}

	// public function mapping_survey_pengawasan()
	// {
	// 	$this->auth->restrict('Audit.Audit.Index');
	// 	$start_date = '2023-01-01';
	// 	$end_date   = date('Y-m-d');

	// 	$this->db->select("*", false);
	// 	$this->db->from("z_audit_internal");
	// 	$this->db->where("start_date BETWEEN '$start_date' AND '$end_date'");
	// 	$this->db->where("tipe_id IN('1','2','3','4')");
	// 	$records_audit = $this->db->get()->result();
	// 	foreach ($records_audit as $row)
	// 	{
	// 		$data_audit = array(
	// 			'survey' => 1,
	// 		);
	// 		$this->db->where("id", $row->id);
	// 		$this->db->update("z_audit_internal", $data_audit);
	// 	}

	// 	$this->db->select("*", false);
	// 	$this->db->from("z_audit_internal");
	// 	$this->db->where("start_date BETWEEN '$start_date' AND '$end_date'");
	// 	$this->db->where("sub_tipe_id IN('14','25','27')");
	// 	$records_nonaudit = $this->db->get()->result();
	// 	foreach ($records_nonaudit as $rownon)
	// 	{
	// 		$data_nonaudit = array(
	// 			'survey' => 1,
	// 		);
	// 		$this->db->where("id", $rownon->id);
	// 		$this->db->update("z_audit_internal", $data_nonaudit);
	// 	}

	// 	die('OK');
	// }
}
