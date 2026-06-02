<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit extends Front_Controller {

	var $module_path = '/api';
	var $controller_path = '/audit';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit/audit_internal_surat_tugas_model', null, true);
	}

	public function daftar_hadir()
	{
		$internal_id = base64_decode($this->uri->segment(4));

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.file_pendukung", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $internal_id);
		$this->db->group_by("a.id");
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$result_tanggal = $this->getDatesFromRange($detail->start_date, $detail->end_date);
		Template::set('result_tanggal', $result_tanggal);

		Template::set('internal_id', $internal_id);
		Template::set('toolbar_title','Daftar Hadir Kegiatan');
		Template::render('front');
	}

	public function pengajuan_signature_absensi()
	{
		$internal_id         = base64_decode($this->uri->segment(4));
		$internal_auditor_id = base64_decode($this->uri->segment(5));
		$tanggal             = base64_decode($this->uri->segment(6));
		$tanggal_indo        = $this->tanggal_indo(date('Y-m-d', strtotime($tanggal)), true);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("deleted", 0);
		$this->db->where("id", $internal_id);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("id", $internal_auditor_id);
		$this->db->where("deleted", 0);
		$pelaksana_result = $this->db->get()->row();
		Template::set('pelaksana_result', $pelaksana_result);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("id",$pelaksana_result->auditor_id);
		$users = $this->db->get()->row();
		Template::set('users', $users);

		if ($internal_auditor_id == '0')
		{
			$toolbar_title = '';
		}
		else
		{
			$toolbar_title = ' a.n <b class="fw800 fcorange">'.$pelaksana_result->eksternal_nama.'</b>';
		}

		Template::set('internal_id', $internal_id);
		Template::set('internal_auditor_id', $internal_auditor_id);
		Template::set('tanggal', $tanggal);
		Template::set('toolbar_title', 'Konfirmasi Kehadiran '.$toolbar_title.'<span class="fw600 float-right"><i class="fa fa-calendar"></i> '.$tanggal_indo.'</span>');
		Template::render();
	}

	public function getDatesFromRange($start, $end, $format = 'Y-m-d') {
		$array = array();
		$interval = new DateInterval('P1D');

		$realEnd = new DateTime($end);
		$realEnd->add($interval);

		$period = new DatePeriod(new DateTime($start), $interval, $realEnd);

		foreach($period as $date) {
			$array[] = $date->format($format);
		}
		return $array;
	}

	function tanggal_indo($tanggal, $cetak_hari = false){
		$hari = array ( 1 =>    'Senin',
			'Selasa',
			'Rabu',
			'Kamis',
			'Jumat',
			'Sabtu',
			'Minggu'
		);

		$bulan = array (1 =>   'Januari',
			'Februari',
			'Maret',
			'April',
			'Mei',
			'Juni',
			'Juli',
			'Agustus',
			'September',
			'Oktober',
			'November',
			'Desember'
		);
		$split    = explode('-', $tanggal);
		$tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];

		if ($cetak_hari) {
			$num = date('N', strtotime($tanggal));
			return $hari[$num] . ', ' . $tgl_indo;
		}
		return $tgl_indo;
	}

	public function set_konfirmasi_kehadiran()
	{
		$internal_id         = base64_decode($this->uri->segment(4));
		$internal_auditor_id = base64_decode($this->uri->segment(5));
		$konfirmasi          = base64_decode($this->uri->segment(6));
		$data = array(
			'konfirmasi' => $konfirmasi,
		);
		$this->db->where("id", $internal_auditor_id);
		$hasil = $this->db->update("z_audit_internal_auditor", $data);
		if ($hasil)
		{
			Template::set_message('Konfirmasi telah berhasil disimpan', 'success');
			Template::redirect($this->controller_path);
		}
		else
		{
			Template::set_message('Konfirmasi gagal disimpan', 'error');
			Template::redirect($this->controller_path);
		}
	}

	public function konfirmasi_kehadiran()
	{
		$internal_id = base64_decode($this->uri->segment(4));
		$pegawai_id  = base64_decode($this->uri->segment(5));
	
		$this->db->select("a.*, b.eksternal_nama as nama_pegawai, b.konfirmasi_status, b.konfirmasi_keterangan, c.nama as satuan_kerja, d.nama as tim_kerja, e.lokasi_detail, e.negara_id, f.nama as provinsi_nama, g.nama as kabkota_nama, h.nama as negara_nama", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_audit_internal_lokasi e","b.internal_lokasi_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","e.kabkota_id = g.id AND g.deleted = 0","LEFT");
		$this->db->join("z_parameter_satker_negara h","e.negara_id = h.id AND h.deleted = 0","LEFT");
		$this->db->where("b.auditor_id", $pegawai_id);
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$this->db->group_by("a.id");
		$this->db->group_by("b.auditor_id");
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);
		
		$lokasi = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lokasi($internal_id);
		Template::set('lokasi', $lokasi);

		Template::set('internal_id', $internal_id);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('users_id', $users_id);
		Template::set('toolbar_title','Konfirmasi Kehadiran');
		Template::render('blank');
	}

	public function konfirmasi_kehadiran_form()
	{
		$internal_id = base64_decode($this->uri->segment(4));
		$pegawai_id  = base64_decode($this->uri->segment(5));
		$status  	 = base64_decode($this->uri->segment(6));

		if ($this->input->post('submit')) {
			$internal_id 		   = $this->input->post('internal_id');
			$pegawai_id  		   = $this->input->post('pegawai_id');
			$konfirmasi_status     = $this->input->post('konfirmasi_status');
			$konfirmasi_keterangan = $this->input->post('konfirmasi_keterangan');

			$data = array(
				"konfirmasi_status"     => $konfirmasi_status, 
				"konfirmasi_keterangan" => $konfirmasi_keterangan, 
				"created_by"       		=> $this->auth->user_id(),
				"created_username" 		=> $this->auth->user_name(),
				"created_on"       		=> date('Y-m-d H:i:s', time())
			);
			$this->db->where("internal_id", $internal_id);
			$this->db->where("auditor_id", $pegawai_id);
			$hasil = $this->db->update("z_audit_internal_auditor", $data); 
			if ($hasil) {
				// Kirim WA
				$this->db->select("a.*, b.eksternal_nama as nama_pegawai, b.konfirmasi_status, b.konfirmasi_keterangan, c.nama as satuan_kerja, d.nama as tim_kerja, e.lokasi_detail, e.negara_id, f.nama as provinsi_nama, g.nama as kabkota_nama, h.nama as negara_nama, i.whatsapp, i.whatsapp_send", false);
				$this->db->from("z_audit_internal a");
				$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0");
				$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id AND c.deleted = 0","LEFT");
				$this->db->join("z_parameter_pegawai_inspektorat_bidang d","a.pelaksana_bidang_id = d.id AND d.deleted = 0","LEFT");
				$this->db->join("z_audit_internal_lokasi e","b.internal_lokasi_id = e.id AND e.deleted = 0","LEFT");
				$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id AND f.deleted = 0","LEFT");
				$this->db->join("z_parameter_satker_kabkota g","e.kabkota_id = g.id AND g.deleted = 0","LEFT");
				$this->db->join("z_parameter_satker_negara h","e.negara_id = h.id AND h.deleted = 0","LEFT");
				$this->db->join("z_manajemen_auditor i","b.auditor_id = i.id AND i.deleted = 0 AND whatsapp_send = 1");
				$this->db->where("b.auditor_id", $pegawai_id);
				$this->db->where("a.id", $internal_id);
				$this->db->where("a.deleted", 0);
				$this->db->group_by("a.id");
				$this->db->group_by("b.auditor_id");
				$detail = $this->db->get()->row();
				if ($detail) {
					if ($detail->whatsapp > 0) {
						if ($detail->judul != '') {
							$judul = $detail->judul;
						} else {
							$judul = 'Belum Ada Judul';
						}
						Modules::run('api/qontak/send_konfirmasi_penugasan_feedback', base64_encode($detail->whatsapp), base64_encode($detail->nama_pegawai), base64_encode($judul));
					}
				}

				Template::set_message('Terimakasih atas konfirmasinya', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/konfirmasi_kehadiran/'.base64_encode($internal_id).'/'.base64_encode($pegawai_id));
			} else {
				Template::set_message('Konfirmasi gagal disimpan, silahkan hubungi administrator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/konfirmasi_kehadiran/'.base64_encode($internal_id).'/'.base64_encode($pegawai_id));
			}
		}

		Template::set('internal_id', $internal_id);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('status', $status);
		Template::set('toolbar_title','Konfirmasi Kehadiran Penugasan');
		Template::render();
	}

	public function wa_reminder_penugasan()
	{
		$currentDate = new DateTime();
		$currentDate->modify('+1 day');
		$tomorow = $currentDate->format('Y-m-d');
		$today   = date('Y-m-d');

		$this->db->select("a.*, b.nama as satuan_kerja, c.nama as tim_kerja, d.nama as tipe_penugasan, e.nama as sub_tipe_penugasan, f.kode as kode_rencana, f.tahun as tahun_rencana, f.anggaran_nominal, f.indikator_pk, f.rincian_tahapan, f.start_date as start_date_rencana, f.end_date as end_date_rencana, f.kode as internal_plan_kode, f.kode_program, f.uraian_program, f.kode_kegiatan, f.uraian_kegiatan, f.kode_output, f.uraian_output, f.kode_rincian_output as kode_suboutput, f.rincian_output as uraian_suboutput, f.kode_detail_ro as kode_komponen, f.detail_ro as uraian_komponen, f.kode_sub_detail_ro as kode_subkomponen, f.sub_detail_ro as uraian_subkomponen, g.status as st_status, h.nama as satuan_kerja_rencana, i.nama as tim_kerja_rencana", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub e","a.sub_tipe_id = e.id","LEFT");
		$this->db->join("z_audit_internal_plan f","a.kode = f.kode AND f.revisi = 0 AND f.status != 3","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","a.id = g.internal_id AND g.status = 2","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat h","f.pelaksana_id = h.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang i","f.pelaksana_bidang_id = i.id","LEFT");
		$this->db->where("a.start_date", $tomorow);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->result();
		foreach ($header as $row) {
			$this->db->select("a.*, b.nama as nama_peserta, b.whatsapp, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker, e.lokasi_detail, e.negara_id, f.nama as provinsi_nama, g.nama as kabkota_nama, h.nama as negara_nama", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
			$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
			$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
			$this->db->join("z_audit_internal_lokasi e","a.internal_lokasi_id = e.id AND e.deleted = 0","LEFT");
			$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id AND f.deleted = 0","LEFT");
			$this->db->join("z_parameter_satker_kabkota g","e.kabkota_id = g.id AND g.deleted = 0","LEFT");
			$this->db->join("z_parameter_satker_negara h","e.negara_id = h.id AND h.deleted = 0","LEFT");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.internal_id", $row->id);
			$this->db->where("b.whatsapp_send", 1);
			$detail_pelaksana = $this->db->get()->result();
			if ($detail_pelaksana) {
				$lokasi = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lokasi($row->id);
				// Pengambilan Tanggal Penugasan
				$hari_awal     = explode('|', tanggal3($row->start_date))[0];
				$hari_akhir    = explode('|', tanggal3($row->end_date))[0];
				$tanggal_awal  = date('j', strtotime($row->start_date));
				$tanggal_akhir = date('j', strtotime($row->end_date));
				$bulan_awal    = date('M', strtotime($row->start_date));
				$bulan_akhir   = date('M', strtotime($row->end_date));
				$tahun_awal    = date('Y', strtotime($row->start_date));
				$tahun_akhir   = date('Y', strtotime($row->end_date));
				foreach ($detail_pelaksana as $row_pelaksana) {
					if ($row_pelaksana->konfirmasi_status == 0 || $row_pelaksana->konfirmasi_status == 1) {
						if ($row_pelaksana->negara_id == 62) {
							if (trim($row_pelaksana->lokasi_detail) != '') {
								$var4 = $row_pelaksana->lokasi_detail;
							} else {
								if ($lokasi) {
									if (trim($lokasi[0]->lokasi_detail) != '') {
										$var4 = $lokasi[0]->lokasi_detail;
									} else {
										$var4 = 'UNKNOWN';
									}
								} else {
									$var4 = 'UNKNOWN';
								}
							}
						} else {
							if (trim($row_pelaksana->lokasi_detail) != '') {
								$var4 = $row_pelaksana->lokasi_detail;
							} else {
								if ($lokasi) {
									if (trim($lokasi[0]->lokasi_detail) != '') {
										$var4 = $lokasi[0]->lokasi_detail;
									} else {
										$var4 = 'UNKNOWN';
									}
								} else {
									$var4 = 'UNKNOWN';
								}
							}
						}
	
						$no_wa  = $row_pelaksana->whatsapp;
						$message_template_id    = '';
						$channel_integration_id = '';
						if (trim($row_pelaksana->eksternal_nama) == '') { $var1 = "Bapak/Ibu\nDitempat"; } else { $var1 = $row_pelaksana->eksternal_nama; }
						if (trim($row->judul) == '') { $var2 = "UNKNOWN"; } else { $var2 = $row->judul; }
						$var3                = tanggal6($row->start_date, $row->end_date);
						$var_header          = null;
						$var_header_url      = null;
						$var_header_filename = null;
						$var_button          = 1;
						$var_button_action   = 'api/api/surat_tugas/'.base64_encode($row->id);
		
						$message = "*SIMWAS | REMINDER PENUGASAN*";
						$message .= "\n";
						$message .= "\n";
						$message .= "Yth. *".$var1."*\n\n";
						$message .= "Berikut disampaikan informasi terkait kegiatan kegiatan *".$var2."* pada :\n\n";
						$message .= "Hari : *".$var3."*\n";
						$message .= "Tempat : *".$var4."*\n";
						$message .= "\n";
						$message .= "\n";
						$message .= "Terima kasih,\n";
						$message .= "ITJEN Kementrans";
						
						if ($no_wa > 0) {
							$hasil = Modules::run('crm/whatsapp/create_message', base64_encode('PENUGASAN'), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
						}
					}
				}
			}
		}
		
		die($hasil);
	}

	public function wa_reminder_penugasan2($internal_id)
	{
		$today = date('Y-m-d');
		$this->db->select("a.*, b.nama as satuan_kerja, c.nama as tim_kerja, d.nama as tipe_penugasan, e.nama as sub_tipe_penugasan, f.kode as kode_rencana, f.tahun as tahun_rencana, f.anggaran_nominal, f.indikator_pk, f.rincian_tahapan, f.risiko_kejadian, f.start_date as start_date_rencana, f.end_date as end_date_rencana, f.kode as internal_plan_kode, f.kode_program, f.uraian_program, f.kode_kegiatan, f.uraian_kegiatan, f.kode_output, f.uraian_output, f.kode_rincian_output as kode_suboutput, f.rincian_output as uraian_suboutput, f.kode_detail_ro as kode_komponen, f.detail_ro as uraian_komponen, f.kode_sub_detail_ro as kode_subkomponen, f.sub_detail_ro as uraian_subkomponen, g.status as st_status, h.nama as satuan_kerja_rencana, i.nama as tim_kerja_rencana", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub e","a.sub_tipe_id = e.id","LEFT");
		$this->db->join("z_audit_internal_plan f","a.kode = f.kode AND f.revisi = 0 AND f.status != 3","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","a.id = g.internal_id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat h","f.pelaksana_id = h.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang i","f.pelaksana_bidang_id = i.id","LEFT");
		$this->db->where("a.id", $internal_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->result();
		foreach ($header as $row) {
			if ($row->start_date >= $today) {
				$this->db->select("a.*, b.nama as nama_peserta, b.whatsapp, c.posisi_name as posisi_peserta, b.nip, b.jabatan, b.pangkat, b.golongan, d.nama as satker, e.lokasi_detail, e.negara_id, f.nama as provinsi_nama, g.nama as kabkota_nama, h.nama as negara_nama", false);
				$this->db->from("z_audit_internal_auditor a");
				$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
				$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
				$this->db->join("z_manajemen_auditee d","b.auditee_id = d.id","LEFT");
				$this->db->join("z_audit_internal_lokasi e","a.internal_lokasi_id = e.id AND e.deleted = 0","LEFT");
				$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id AND f.deleted = 0","LEFT");
				$this->db->join("z_parameter_satker_kabkota g","e.kabkota_id = g.id AND g.deleted = 0","LEFT");
				$this->db->join("z_parameter_satker_negara h","e.negara_id = h.id AND h.deleted = 0","LEFT");
				$this->db->where("a.deleted", 0);
				$this->db->where("a.internal_id", $row->id);
				$this->db->where("b.whatsapp_send", 1);
				$detail_pelaksana = $this->db->get()->result();
				if ($detail_pelaksana) {
					$lokasi = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lokasi($row->id);
					// Pengambilan Tanggal Penugasan
					$hari_awal     = explode('|', tanggal3($row->start_date))[0];
					$hari_akhir    = explode('|', tanggal3($row->end_date))[0];
					$tanggal_awal  = date('j', strtotime($row->start_date));
					$tanggal_akhir = date('j', strtotime($row->end_date));
					$bulan_awal    = date('M', strtotime($row->start_date));
					$bulan_akhir   = date('M', strtotime($row->end_date));
					$tahun_awal    = date('Y', strtotime($row->start_date));
					$tahun_akhir   = date('Y', strtotime($row->end_date));
					foreach ($detail_pelaksana as $row_pelaksana) {
						if ($row_pelaksana->konfirmasi_status == 0 || $row_pelaksana->konfirmasi_status == 1) {
							if ($row_pelaksana->negara_id == 62) {
								if (trim($row_pelaksana->lokasi_detail) != '') {
									$var4 = $row_pelaksana->lokasi_detail;
								} else {
									if ($lokasi) {
										if (trim($lokasi[0]->lokasi_detail) != '') {
											$var4 = $lokasi[0]->lokasi_detail;
										} else {
											$var4 = 'UNKNOWN';
										}
									} else {
										$var4 = 'UNKNOWN';
									}
								}
							} else {
								if (trim($row_pelaksana->lokasi_detail) != '') {
									$var4 = $row_pelaksana->lokasi_detail;
								} else {
									if ($lokasi) {
										if (trim($lokasi[0]->lokasi_detail) != '') {
											$var4 = $lokasi[0]->lokasi_detail;
										} else {
											$var4 = 'UNKNOWN';
										}
									} else {
										$var4 = 'UNKNOWN';
									}
								}
							}
	
							$no_wa  = $row_pelaksana->whatsapp;
							$message_template_id    = '';
							$channel_integration_id = '';
							if (trim($row_pelaksana->eksternal_nama) == '') { $var1 = "Bapak/Ibu\nDitempat"; } else { $var1 = $row_pelaksana->eksternal_nama; }
							if (trim($row->judul) == '') { $var2 = "UNKNOWN"; } else { $var2 = $row->judul; }
							$var3                = tanggal6($row->start_date, $row->end_date);
							$var_header          = null;
							$var_header_url      = null;
							$var_header_filename = null;
							$var_button          = 1;
							$var_button_action   = 'api/api/surat_tugas/'.base64_encode($row->id);
			
							$message = "*SIMWAS | REMINDER PENUGASAN*";
							$message .= "\n";
							$message .= "\n";
							$message .= "Yth. *".$var1."*\n\n";
							$message .= "Berikut disampaikan informasi terkait kegiatan kegiatan *".$var2."* pada :\n\n";
							$message .= "Hari : *".$var3."*\n";
							$message .= "Tempat : *".$var4."*\n";
							$message .= "\n";
							$message .= "\n";
							$message .= "Terima kasih,\n";
							$message .= "ITJEN Kementrans";
							
							if ($no_wa > 0) {
								$hasil = Modules::run('crm/whatsapp/create_message', base64_encode('PENUGASAN'), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
							}
						}
					}
				}
			}
		}
		
		return true;
	}

	public function sync_st()
	{
		$tanggal_awal  = $this->uri->segment(4);
		$tanggal_akhir = $this->uri->segment(5);
		$pelaksana_id  = $this->uri->segment(6);
		$tipe_id  	   = $this->uri->segment(7);

		$this->db->select("a.*, b.nama as satuan_kerja, c.nama as tim_kerja, d.nama as tipe_penugasan, e.nama as sub_tipe_penugasan, g.nomor as st_nomor, g.status as st_status", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.pelaksana_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.pelaksana_bidang_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","a.tipe_id = d.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe_sub e","a.sub_tipe_id = e.id","LEFT");
		$this->db->join("z_audit_internal_plan f","a.kode = f.kode AND f.revisi = 0 AND f.status != 3","LEFT");
		$this->db->join("z_audit_internal_surat_tugas g","a.id = g.internal_id","LEFT");
		$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("a.pelaksana_id", $pelaksana_id);
		if ($tipe_id != 'ALL') {
			$this->db->where("a.tipe_id", $tipe_id);
		}
		$this->db->where("a.pengawasan", 1);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->result();
		foreach ($header as $row) {
			$this->db->select("a.*, b.posisi_name as posisi_nama", false);
			$this->db->from("z_audit_internal_auditor a");
			$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
			$this->db->where("a.internal_id", $row->id);
			$this->db->where("a.deleted", 0);
			$detail = $this->db->get()->result();
			foreach ($detail as $row_detail) {
				$peserta[$row->id][] = array(
					'kategori' 	  		=> $row_detail->kategori,
					'nama' 		  		=> $row_detail->eksternal_nama,
					'nip' 	      		=> $row_detail->eksternal_nip,
					'jabatan' 	  		=> $row_detail->eksternal_jabatan,
					'panggol'     		=> $row_detail->eksternal_panggol,
					'instansi'    		=> $row_detail->eksternal_instansi,
					'posisi_id'   		=> $row_detail->posisi_id,
					'posisi_nama' 		=> $row_detail->posisi_nama,
					'created_username'  => $row_detail->created_username,
					'created_on' 		=> $row_detail->created_on,
					'modified_username' => $row_detail->modified_username,
					'modified_on' 		=> $row_detail->modified_on,
				);
			}

			$data[] = array(
				'internal_id' 	  	  => $row->id,
				'nomor' 		  	  => $row->st_nomor,
				'pelaksana_id'    	  => $row->pelaksana_id,
				'pelaksana_bidang_id' => $row->pelaksana_bidang_id,
				'tipe_id' 		  	  => $row->tipe_id,
				'tipe_nama' 	  	  => $row->tipe_penugasan,
				'sub_tipe_id' 	  	  => $row->sub_tipe_id,
				'sub_tipe_nama'   	  => $row->sub_tipe_penugasan,
				'tanggal_mulai'   	  => $row->start_date,
				'tanggal_selesai' 	  => $row->end_date,
				'judul' 		  	  => $row->judul,
				'dasar' 		  	  => $row->dasar,
				'peserta' 		  	  => $peserta[$row->id],
				'created_username'    => $row->created_username,
				'created_on' 		  => $row->created_on,
				'modified_username'   => $row->modified_username,
				'modified_on' 		  => $row->modified_on,
			);
		}

		$this->output->set_header("HTTP/1.1 200 OK");
        $this->output->set_header("Content-type: application/json");
        $this->output->set_output(json_encode($data));
	}

	public function get_data_survey_auditan()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
	        return $this->_sendResponse(null, "ERROR", "Invalid method", 405);
	    }

	    $input = $this->input->get();
	    if (!$input || !isset($input['tahun'], $input['pelaksana_id'])) {
	        return $this->_sendResponse(null, "ERROR", "Invalid input", 400);
	    }

	    $tahun   	   = $input['tahun'];
	    $bulan   	   = isset($input['bulan']) ? $input['bulan'] : null;
	    $pelaksana_id  = $input['pelaksana_id'];

		// 1. Total responden
		$this->db->select('COUNT(DISTINCT a.id) as total_responden', false);
		$this->db->from('z_survey_response a');
		$this->db->join('z_audit_internal d', 'a.kode = d.id AND d.deleted = 0');
		$this->db->where('a.deleted', 0);
		$this->db->where('YEAR(d.start_date)', $tahun);
		if ($bulan && $bulan != '' && $bulan != 'null') {
			$this->db->where('MONTH(d.start_date)', $bulan);
		}
		$this->db->where('d.pelaksana_id', $pelaksana_id);
		$total_responden = $this->db->get()->row('total_responden') ?? 0;

		// 2. Summary per aspek (tingkat)
		// Inisialisasi counter
		$aspek_kepuasan = [
			'Sangat Tidak Puas' => 0,
			'Kurang Puas' => 0,
			'Puas' => 0,
			'Sangat Puas' => 0,
		];
		$aspek_kepentingan = [
			'Sangat Tidak Penting' => 0,
			'Kurang Penting' => 0,
			'Penting' => 0,
			'Sangat Penting' => 0,
		];

		// Ambil semua responden
		$this->db->select('a.id as response_id');
		$this->db->from('z_survey_response a');
		$this->db->join('z_audit_internal d', 'a.kode = d.id AND d.deleted = 0');
		$this->db->where('a.deleted', 0);
		$this->db->where('YEAR(d.start_date)', $tahun);
		if ($bulan && $bulan != '' && $bulan != 'null') {
			$this->db->where('MONTH(d.start_date)', $bulan);
		}
		$this->db->where('d.pelaksana_id', $pelaksana_id);
		$responden = $this->db->get()->result();

		if ($responden) {
			$total_nilai_kepuasan = 0; // Akumulasi SUM(b.value) untuk tingkat kepuasan saja
			foreach ($responden as $resp) {
				$found_kepuasan = false;
				$found_kepentingan = false;

				$this->db->select('q.tingkat, SUM(b.value) as total_nilai, COUNT(b.id) as total_jawaban');
				$this->db->from('z_survey_response_answer a');
				$this->db->join('z_survey_sugestion b', 'a.survey_sugestion_id = b.id AND b.deleted = 0');
				$this->db->join('z_survey_question q', 'a.survey_question_id = q.id AND q.deleted = 0');
				$this->db->where('a.survey_response_id', $resp->response_id);
				$this->db->where('a.deleted', 0);
				$this->db->group_by('q.tingkat');
				$aspek = $this->db->get()->result();
				foreach ($aspek as $row) {
					$skor = $row->total_jawaban > 0 ? ($row->total_nilai / $row->total_jawaban) : 0;
					if ($row->tingkat == 1) {
						$found_kepuasan = true;
						$total_nilai_kepuasan += $row->total_nilai; // Akumulasi nilai kepuasan
						if ($skor >= 1.00 && $skor <= 2.5996) {
							$aspek_kepuasan['Sangat Tidak Puas']++;
						} elseif ($skor > 2.5996 && $skor <= 3.064) {
							$aspek_kepuasan['Kurang Puas']++;
						} elseif ($skor > 3.064 && $skor <= 3.532) {
							$aspek_kepuasan['Puas']++;
						} elseif ($skor > 3.532 && $skor <= 4.00) {
							$aspek_kepuasan['Sangat Puas']++;
						}
					} elseif ($row->tingkat == 2) {
						$found_kepentingan = true;
						if ($skor >= 1.00 && $skor <= 2.5996) {
							$aspek_kepentingan['Sangat Tidak Penting']++;
						} elseif ($skor > 2.5996 && $skor <= 3.064) {
							$aspek_kepentingan['Kurang Penting']++;
						} elseif ($skor > 3.064 && $skor <= 3.532) {
							$aspek_kepentingan['Penting']++;
						} elseif ($skor > 3.532 && $skor <= 4.00) {
							$aspek_kepentingan['Sangat Penting']++;
						}
					}
				}
				if (!$found_kepuasan) {
					$aspek_kepuasan['Sangat Tidak Puas']++;
				}
				if (!$found_kepentingan) {
					$aspek_kepentingan['Sangat Tidak Penting']++;
				}
			}
		}

		// Nilai = total SUM(b.value) aspek kepuasan / total_responden * 0.09
		$nilai = $total_responden > 0 ? round(($total_nilai_kepuasan / $total_responden) * 0.09, 2) : 0;

		$data_return = [
			'aspek_kepuasan' => [
				['komponen' => 'Sangat Tidak Puas', 'value' => $aspek_kepuasan['Sangat Tidak Puas']],
				['komponen' => 'Kurang Puas',        'value' => $aspek_kepuasan['Kurang Puas']],
				['komponen' => 'Puas',              'value' => $aspek_kepuasan['Puas']],
				['komponen' => 'Sangat Puas',       'value' => $aspek_kepuasan['Sangat Puas']],
			],
			'aspek_kepentingan' => [
				['komponen' => 'Sangat Tidak Penting', 'value' => $aspek_kepentingan['Sangat Tidak Penting']],
				['komponen' => 'Kurang Penting',       'value' => $aspek_kepentingan['Kurang Penting']],
				['komponen' => 'Penting',              'value' => $aspek_kepentingan['Penting']],
				['komponen' => 'Sangat Penting',       'value' => $aspek_kepentingan['Sangat Penting']],
			],
			'total_responden' => (int)$total_responden,
			'nilai' => $nilai
		];

		return $this->_sendResponse($data_return, "SUCCESS", "Data ditemukan");
	}

	private function _sendResponse($data, $status, $msg, $httpCode = 200)
	{
	    $response = [
	        'status'       => $status,
	        'status_code'  => $status === "SUCCESS" ? 0 : 1,
	        'message'      => $msg,
	        'data'         => $data,
	    ];

	    $this->output
	        ->set_status_header($httpCode)
	        ->set_content_type('application/json')
	        ->set_output(json_encode($response));
	}
}
