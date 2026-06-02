<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Espj extends Front_Controller
{

	var $module_path = '/api';
	var $controller_path = '/espj';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit/audit_internal_lokasi_model', null, true);
		$this->load->model('espj/spj_model', null, true);
		$this->load->model('espj/spj_non_model', null, true);
		$this->load->model('espj/spj_sk_model', null, true);
		$this->load->model('espj/spj_sk_detail_model', null, true);
		$this->load->model('espj/spj_sk_master_model', null, true);
		$this->load->model('espj/spj_panjer_model', null, true);
	}

	public function spj_pelaksana_ttd()
	{
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$header = $this->db->get()->row();
		$data['header'] = $header;

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st", false);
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
		$data['detail'] = $detail;

		$this->db->select("a.*, c.nama as angkutan, e.nama as kabkota, f.nama as provinsi, g.nama as kabkota_berangkat, x.sppd_pengeluaran, x.sppd_verifikasi, x.kategori as kategori_pelaksana, y.signature", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_audit_internal_auditor x","a.internal_auditor_id = x.id AND x.deleted = 0","LEFT");
		// $this->db->join("z_parameter_spj_jenis b","a.spj_jenis_id = b.id","LEFT");
		$this->db->join("z_parameter_sbm_jenis_angkutan c","a.jenis_angkutan = c.id","LEFT");
		$this->db->join("z_audit_internal_lokasi d","a.internal_lokasi_id = d.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota e","d.kabkota_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota g","x.asal_kabkota_id = g.id","LEFT");
		$this->db->join("z_manajemen_auditor y","a.auditor_id = y.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_pelaksana_id);
		$this->db->order_by("a.sort_order");
		$detail_pelaksana = $this->db->get()->row();
		$data['detail_pelaksana'] = $detail_pelaksana;

		if ($detail_pelaksana->ttd == 1)
		{
			if ($detail_pelaksana->kategori_pelaksana == 'INTERNAL')
			{
				$signature_pelaksana = $detail_pelaksana->signature;
			}
			else
			{
				$signature_pelaksana = $detail_pelaksana->ttd_img;
			}
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;

		$this->db->select("SUM(total) as total_pengajuan", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("spj_pelaksana_id", $spj_pelaksana_id);
		$this->db->where("sbm_kategori_id !=", 5);
		$biaya_pengajuan = $this->db->get()->row();
		$data['biaya_pengajuan'] = $biaya_pengajuan;

		$transportasi            = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 1);
		$harian                  = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 2);
		$penginapan              = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 3);
		$representasi            = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 4);
		$uangmuka                = $this->spj_model->get_biaya_spj($spj_id, $spj_pelaksana_id, 5);
		$riil                    = $this->spj_model->get_biaya_spj_riil($spj_id, $spj_pelaksana_id);
		$kuitansi                = $this->spj_model->get_biaya_spj_kuitansi($spj_id, $spj_pelaksana_id);
		$kuitansi_result         = $this->spj_model->get_biaya_spj_kuitansi_result($spj_id, $spj_pelaksana_id);
		$data['transportasi']    = $transportasi;
		$data['harian']          = $harian;
		$data['penginapan']      = $penginapan;
		$data['representasi']    = $representasi;
		$data['uangmuka']        = $uangmuka;
		$data['riil']            = $riil;
		$data['kuitansi']        = $kuitansi;
		$data['kuitansi_result'] = $kuitansi_result;

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->ppk_id);
		$data_ppk = $this->db->get()->row();
		$data['data_ppk'] = $data_ppk;

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->bendahara_id);
		$data_bendahara = $this->db->get()->row();
		$data['data_bendahara'] = $data_bendahara;

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor_detail");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_auditor_id", $detail_pelaksana->internal_auditor_id);
		$this->db->group_by("tanggal");
		$this->db->order_by("tanggal", "ASC");
		$detail_tanggal = $this->db->get()->result();
		$data['detail_tanggal'] = $detail_tanggal;

		if ($detail_tanggal)
		{
			$tgl1                = $detail_tanggal[0]->tanggal;
			$tgl2                = end($detail_tanggal)->tanggal;
			$data['start_date']  = $tgl1;
			$data['end_date']    = $tgl2;
			$data['jumlah_hari'] = COUNT($detail_tanggal);
		}
		else
		{
			$tgl1 = new DateTime($detail->start_date);
			$tgl2 = new DateTime($detail->end_date);
			$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
			$data['start_date']  = $detail->start_date;
			$data['end_date']    = $detail->end_date;
			$data['jumlah_hari'] = $jumlah_hari;
		}

		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}

		if ($detail_pelaksana->sppd_verifikasi == 1)
		{
			$data['signature_ppk_spd'] = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk_spd'] = null;
		}

		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}

		$data['internal_id']      = $internal_id;
		$data['spj_id']           = $spj_id;
		$data['spj_pelaksana_id'] = $spj_pelaksana_id;
		$data['toolbar_title']    = 'Pengajuan SPJ a.n '.$detail_pelaksana->nama.'';
		Template::set('data', $data);
		Template::set('toolbar_title', $data['toolbar_title']);
		Template::set_view('api/espj/spj_pelaksana_ttd');
		Template::render('front');
	}

	public function spj_pelaksana_narsum_ttd()
	{
		$internal_id      = base64_decode($this->uri->segment(4));
		$spj_id           = base64_decode($this->uri->segment(5));
		$spj_pelaksana_id = base64_decode($this->uri->segment(6));

		$this->db->select("*", false);
		$this->db->from("z_spj");
		$this->db->where("deleted", 0);
		$this->db->where("id", $spj_id);
		$header = $this->db->get()->row();
		$data['header'] = $header;

		$detail = $this->spj_model->get_detail_penugasan($internal_id);
		$data['detail'] = $detail;

		$this->db->select("a.*, b.sppd_pengeluaran, b.sppd_verifikasi, c.pangkat, c.golongan, c.header as golongan_header", false);
		$this->db->from("z_spj_pelaksana_narsum a");
		$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_golongan_pangkat c","a.pangkat_golongan_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $spj_pelaksana_id);
		$detail_pelaksana = $this->db->get()->row();
		$data['detail_pelaksana'] = $detail_pelaksana;

		if ($detail_pelaksana->ttd == 1)
		{
			$signature_pelaksana = $detail_pelaksana->ttd_img;
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->ppk_id);
		$data_ppk = $this->db->get()->row();
		$data['data_ppk'] = $data_ppk;
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->bendahara_id);
		$data_bendahara = $this->db->get()->row();
		$data['data_bendahara'] = $data_bendahara;

		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}

		if ($detail_pelaksana->sppd_verifikasi == 1)
		{
			$data['signature_ppk_spd'] = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk_spd'] = null;
		}

		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}

		$data['internal_id']      = $internal_id;
		$data['spj_id']           = $spj_id;
		$data['spj_pelaksana_id'] = $spj_pelaksana_id;
		$data['toolbar_title']    = 'Pengajuan SPJ a.n '.$detail_pelaksana->nama.'';
		Template::set('data', $data);
		Template::set('toolbar_title', $data['toolbar_title']);
		Template::set_view('api/espj/spj_pelaksana_narsum_ttd');
		Template::render('front');
	}

	public function spj_nonperjadin_ttd()
	{
		$spj_non_id = base64_decode($this->uri->segment(4));

		$header = $this->spj_non_model->get_non_spj($spj_non_id, 'ALL');
		$data['header'] = $header;

		$detail = $this->spj_non_model->get_detail_non_spj($spj_non_id, 'ALL', 0);
		$data['detail'] = $detail;

		$jumlah_biaya = $this->spj_non_model->sum_detail_non_spj($spj_non_id);
		$data['jumlah_biaya'] = $jumlah_biaya;

		if ($header->ttd_penerima == 1)
		{
			if ($header->ttd_penerima_img == null)
			{
				$signature_pelaksana = $header->ttd_img_penerima;
			}
			else
			{
				$signature_pelaksana = $header->ttd_penerima_img;
			}
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->ppk_id);
		$data_ppk = $this->db->get()->row();
		$data['data_ppk'] = $data_ppk;

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $header->bendahara_id);
		$data_bendahara = $this->db->get()->row();
		$data['data_bendahara'] = $data_bendahara;

		if ($header->status == 3 || $header->status == 5 || $header->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}

		if ($header->status == 5 || $header->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}

		$data['spj_non_id']    = $spj_non_id;
		$data['toolbar_title'] = 'Pengajuan SPJ Non Perjadin a.n '.$header->pegawai_nama.'';
		Template::set('data', $data);
		Template::set('toolbar_title', $data['toolbar_title']);
		Template::set_view('api/espj/spj_nonperjadin_ttd');
		Template::render('front');
	}

	public function spj_pelaksana_sk_ttd()
	{
		$sk_master_id     = base64_decode($this->uri->segment(4));
		$spj_sk_id        = base64_decode($this->uri->segment(5));
		$spj_sk_detail_id = base64_decode($this->uri->segment(6));

		$data['master']           = $this->spj_sk_master_model->get_header_detail($sk_master_id);
		$data['header']           = $this->spj_sk_model->get_header($spj_sk_id);
		$data['detail_pelaksana'] = $this->spj_sk_detail_model->get_detail_row($spj_sk_detail_id);
		$bulan 					  = getRangeBulanTahun($data['detail_pelaksana']->periode_awal, $data['detail_pelaksana']->periode_akhir);

		if ($data['detail_pelaksana']->ttd == 1)
		{
			if ($data['detail_pelaksana']->kategori == 'INTERNAL')
			{
				$signature_pelaksana = $data['detail_pelaksana']->ttd_pelaksana;
			}
			else
			{
				$signature_pelaksana = $data['detail_pelaksana']->ttd_img;
			}
		}
		else
		{
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $data['header']->ppk_id);
		$data_ppk = $this->db->get()->row();
		$data['data_ppk'] = $data_ppk;
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $data['header']->bendahara_id);
		$data_bendahara = $this->db->get()->row();
		$data['data_bendahara'] = $data_bendahara;

		if ($data['header']->status == 3 || $data['header']->status == 5 || $data['header']->status == 6)
		{
			$data['signature_ppk']     = $data_ppk->signature;
		}
		else
		{
			$data['signature_ppk']     = null;
		}

		if ($data['header']->status == 5 || $data['header']->status == 6)
		{
			$data['signature_bendahara'] = $data_bendahara->signature;
		}
		else
		{
			$data['signature_bendahara'] = null;
		}

		$nama_file                = 'HONOR SK TIM '.$data['master']->uraian;
		$data['sk_master_id']     = $sk_master_id;
		$data['spj_sk_id']        = $spj_sk_id;
		$data['spj_sk_detail_id'] = $spj_sk_detail_id;
		$data['bulan']            = $bulan;
		$data['toolbar_title']    = $nama_file;
		Template::set('data', $data);
		Template::set('toolbar_title', $data['toolbar_title']);
		Template::set_view('api/espj/spj_pelaksana_sk_ttd');
		Template::render('front');
	}

	public function spj_pelaksana_panjer_ttd()
	{
		$internal_id      		 = base64_decode($this->uri->segment(4));
		$spj_panjer_id    		 = base64_decode($this->uri->segment(5));
		$spj_panjer_pelaksana_id = base64_decode($this->uri->segment(6));
	
		$header  	    = $this->spj_panjer_model->get_spj_header($spj_panjer_id);
		$data['header'] = $header;

		$detail         = $this->spj_model->get_detail_penugasan2($internal_id);
		$data['detail'] = $detail;

		$detail_pelaksana 		  = $this->spj_panjer_model->get_detail_pelaksana_row($spj_panjer_id, $spj_panjer_pelaksana_id);
		$data['detail_pelaksana'] = $detail_pelaksana;

		if ($detail_pelaksana->ttd == 1) {
			if ($detail_pelaksana->kategori_pelaksana == 'INTERNAL') {
				$signature_pelaksana = $detail_pelaksana->signature;
			} else {
				$signature_pelaksana = $detail_pelaksana->ttd_img;
			}
		} else {
			$signature_pelaksana = null;
		}
		$data['signature_pelaksana'] = $signature_pelaksana;

		$transportasi = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 1, 'ALL', 'ALL');
		$uang_harian  = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 2, 'ALL', 'ALL');
		$penginapan   = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 3, 'ALL', 'ALL');
		$lain         = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $spj_panjer_pelaksana_id, 7, 'ALL', 'ALL');
		if ($detail_pelaksana->nominal_ppk > 0) {
			$total    = $detail_pelaksana->nominal_ppk;
		} else {
			$total    = $transportasi->sub_total + $uang_harian->sub_total + $penginapan->sub_total + $lain->sub_total;
		}
		$data['total'] = $total;

		$data_ppk 				= $this->spj_model->get_data_pegawai($header->ppk_id);
		$data_bendahara 		= $this->spj_model->get_data_pegawai($header->bendahara_id);
		$data_pic 				= $this->spj_model->get_data_pegawai($header->pic_id);
		$data['data_ppk']       = $data_ppk;
		$data['data_bendahara'] = $data_bendahara;
		$data['data_pic'] 		= $data_pic;

		if ($header->status == 3 || $header->status == 5 || $header->status == 6) {
			$data['signature_ppk']     = $data_ppk->signature;
		} else {
			$data['signature_ppk']     = null;
		}

		if ($header->status == 5 || $header->status == 6) {
			$data['signature_bendahara'] = $data_bendahara->signature;
		} else {
			$data['signature_bendahara'] = null;
		}

		$data['internal_id']      		 = $internal_id;
		$data['spj_panjer_id']           = $spj_panjer_id;
		$data['spj_panjer_pelaksana_id'] = $spj_panjer_pelaksana_id;
		$data['toolbar_title']    		 = 'Pengajuan SPJ Uang Muka a.n '.$detail_pelaksana->nama;
		Template::set('data', $data);
		Template::set('toolbar_title', $data['toolbar_title']);
		Template::set_view('api/espj/spj_pelaksana_panjer_ttd');
		Template::render('front');
	}

	public function wa_reminder_perjadin_internal()
	{
		// Setiap Jam 9 Besoknya
		$tanggal_awal  = '2024-02-01';
		$tanggal_akhir = date('Y-m-d');

		$this->db->select("a.*, c.judul, c.start_date as tanggal_mulai, c.end_date as tanggal_selesai, e.whatsapp, e.users_id", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_spj b","a.spj_id = b.id AND a.internal_id = b.internal_id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","a.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditor e","a.auditor_id = e.id AND e.deleted = 0");
		$this->db->where("a.deleted", 0);
		// $this->db->where("a.ttd_img", null);
		$this->db->where("a.ttd", 0);
		$this->db->where("c.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("e.whatsapp_send", 1);
		$this->db->order_by("a.sort_order");
		$this->db->group_by("a.internal_id");
		$this->db->group_by("a.auditor_id");
		$result = $this->db->get()->result();
		if ($result) {
			foreach ($result as $row) {
				if ($row->tanggal_selesai <= $tanggal_akhir) {
					$tgl1 = new DateTime($row->tanggal_selesai);
					$tgl2 = new DateTime($tanggal_akhir);
					$jumlah_hari = $tgl2->diff($tgl1)->days;
					if ($jumlah_hari > 0) {
						$no_wa         			= $row->whatsapp;
						$message_template_id    = '';
						$channel_integration_id = '';
						$var1   	   			= $row->nama;
						if (trim($row->judul) == '') { $var2 = "UNKNOWN"; } else { $var2 = $row->judul; }
						$var3          		 = tanggal6($row->tanggal_mulai, $row->tanggal_selesai);
						$var_header          = null;
						$var_header_url      = null;
						$var_header_filename = null;
						$var_button          = 1;
						$var_button_action   = 'api/espj/spj_pelaksana_ttd/'.base64_encode($row->internal_id).'/'.base64_encode($row->spj_id).'/'.base64_encode($row->id).'/'.base64_encode($row->users_id);

						$message = "*SIMWAS | REMINDER ESPJ*";
						$message .= "\n";
						$message .= "\n";
						$message .= "Yth. *".$var1."*,\n\n";
						$message .= "Berikut kami sampaikan reminder untuk penandatanganan Perjadin terkait kegiatan *".$var2."* yang dilaksanakan pada hari *".$var3."*\n";
						$message .= "\n";
						$message .= "\n";
						$message .= "Dimohon agar segera ditandatangani melalui tombol link dibawah.\n";
						$message .= "\n";
						$message .= "\n";
						$message .= "Terima kasih,\n";
						$message .= "ITJEN Kementrans";

						if ($no_wa > 0) {
							$hasil = Modules::run('crm/whatsapp/create_message', base64_encode('TTD PERJADIN'), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
						}
					}
				}
			}
		}
		die($hasil);
	}

	public function wa_reminder_perjadin_internal2()
	{
		// Setiap Jam 12 Siang
		$today = date('Y-m-d');
		$this->db->select("a.*, c.judul, c.start_date as tanggal_mulai, c.end_date as tanggal_selesai, e.whatsapp, e.users_id", false);
		$this->db->from("z_spj_pelaksana a");
		$this->db->join("z_spj b","a.spj_id = b.id AND a.internal_id = b.internal_id AND b.deleted = 0");
		$this->db->join("z_audit_internal c","b.internal_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_auditor d","a.internal_auditor_id = d.id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditor e","a.auditor_id = e.id AND e.deleted = 0");
		$this->db->where("a.deleted", 0);
		// $this->db->where("a.ttd_img", null);
		$this->db->where("a.ttd", 0);
		$this->db->where("c.end_date", $today);
		$this->db->where("e.whatsapp_send", 1);
		$this->db->order_by("a.sort_order");
		$this->db->group_by("a.internal_id");
		$this->db->group_by("a.auditor_id");
		$result = $this->db->get()->result();
		if ($result) {
			foreach ($result as $row) {
				$no_wa         			= $row->whatsapp;
				$message_template_id    = '';
				$channel_integration_id = '';
				$var1   	   			= $row->nama;
				if (trim($row->judul) == '') { $var2 = "UNKNOWN"; } else { $var2 = $row->judul; }
				$var3          		 = tanggal6($row->tanggal_mulai, $row->tanggal_selesai);
				$var_header          = null;
				$var_header_url      = null;
				$var_header_filename = null;
				$var_button          = 1;
				$var_button_action   = 'api/espj/spj_pelaksana_ttd/'.base64_encode($row->internal_id).'/'.base64_encode($row->spj_id).'/'.base64_encode($row->id).'/'.base64_encode($row->users_id);

				$message = "*SIMWAS | REMINDER ESPJ*";
				$message .= "\n";
				$message .= "\n";
				$message .= "Yth. *".$var1."*,\n\n";
				$message .= "Berikut kami sampaikan reminder untuk penandatanganan Perjadin terkait kegiatan *".$var2."* yang dilaksanakan pada hari *".$var3."*\n";
				$message .= "\n";
				$message .= "\n";
				$message .= "Dimohon agar segera ditandatangani melalui tombol link dibawah.\n";
				$message .= "\n";
				$message .= "\n";
				$message .= "Terima kasih,\n";
				$message .= "ITJEN Kementrans";

				if ($no_wa > 0) {
					$hasil = Modules::run('crm/whatsapp/create_message', base64_encode('TTD PERJADIN'), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
				}
			}
		}
		die($hasil);
	}
}
