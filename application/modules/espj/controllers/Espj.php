<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Espj extends Cms_Controller {

	var $module_path = '/espj';
	var $controller_path = '/espj';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('spj_model', null, true);
		$this->load->model('spj_non_model', null, true);
		$this->load->model('ebmn/bmn_model', null, true);
	}

	public function index()
	{
		$this->auth->restrict('Espj.Espj.Index');

		$list_tahun = array(
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y')
		);
		Template::set('list_tahun', $list_tahun);

		$list_jenis_biaya = array(
			'ALL' => 'Pilih Semua',
			'1'   => 'Belanja Barang',
			'2'   => 'Belanja Modal',
			'3'   => 'Belanja Pegawai',
		);
		Template::set('list_jenis_biaya', $list_jenis_biaya);

		$list_satker['ALL'] = 'Pilih Semua';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		$tahun = date('Y');
		Template::set('tahun', $tahun);

		if ($this->input->post('cari_spj_pegawai'))
		{
			$nomor_st = $this->input->post('nomor_st');

			$this->db->select("a.id as internal_id, d.id as spj_id", false);
			$this->db->from("z_audit_internal a");
			$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0");
			$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2");
			$this->db->join("z_spj d","a.id = d.internal_id AND d.deleted = 0 AND d.kategori = 1","LEFT");
			$this->db->where("c.nomor", $nomor_st);
			$this->db->where("b.sppd_verifikasi", 1);
			$this->db->where("a.deleted", 0);
			$this->db->group_by("a.id");
			$surat_tugas = $this->db->get()->row();
			if ($surat_tugas)
			{
				if ($surat_tugas->spj_id != null)
				{
					Template::redirect($this->module_path.'/transaksi/pengajuan_review/'.base64_encode($surat_tugas->internal_id).'/'.base64_encode($surat_tugas->spj_id));
				}
				else
				{
					Template::redirect($this->module_path.'/transaksi/pengajuan_detail/'.base64_encode($surat_tugas->internal_id));
				}
			}
			else
			{
				Template::set_message('Surat tugas tidak ditemukan / belum terbit / belum verifikasi SPD / bukan anggaran ITJEN Perjadin', 'error');
				Template::redirect($this->module_path);
			}

		}

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);

		$today = date('Y-m-d');
		$time  = date('G');

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$this->db->where("signature", NULL);
		$cekttd = $this->db->get()->row();
		Template::set('cekttd', $cekttd);

		$cek_kehadiran = $this->spj_model->get_konfirmasi_kehadiran($users->id);
		Template::set('cek_kehadiran', $cek_kehadiran);

		// $status_spj_ttd      = $this->spj_model->get_status('PENDING', 'TTD', $users->id);
		// $status_belum_terbit = $this->spj_model->get_status('PENDING', '0', $users->id);
		// $status_terbit       = $this->spj_model->get_status('PENDING', '1', $users->id);
		// $status_spj_0        = $this->spj_model->get_status('PUBLISH', '0', $users->id);
		// $status_spj_1        = $this->spj_model->get_status('PUBLISH', '1', $users->id);
		// $status_spj_2        = $this->spj_model->get_status('PUBLISH', '2', $users->id);
		// $status_spj_3        = $this->spj_model->get_status('PUBLISH', '3', $users->id);
		// $status_spj_4        = $this->spj_model->get_status('PUBLISH', '4', $users->id);
		// $status_spj_5        = $this->spj_model->get_status('PUBLISH', '5', $users->id);
		// $status_spj_6        = $this->spj_model->get_status('PUBLISH', '6', $users->id);
		// $status_spj_7        = $this->spj_model->get_status('PUBLISH', '7', $users->id);
		// Template::set('status_spj_ttd', $status_spj_ttd);
		// Template::set('status_belum_terbit', $status_belum_terbit);
		// Template::set('status_terbit', $status_terbit);
		// Template::set('status_spj_0', $status_spj_0);
		// Template::set('status_spj_1', $status_spj_1);
		// Template::set('status_spj_2', $status_spj_2);
		// Template::set('status_spj_3', $status_spj_3);
		// Template::set('status_spj_4', $status_spj_4);
		// Template::set('status_spj_5', $status_spj_5);
		// Template::set('status_spj_6', $status_spj_6);
		// Template::set('status_spj_7', $status_spj_7);

		// $status_spj_all = COUNT($status_belum_terbit) + COUNT($status_terbit) + COUNT($status_spj_0) + COUNT($status_spj_1) + COUNT($status_spj_2) + COUNT($status_spj_3) + COUNT($status_spj_4) + COUNT($status_spj_5) + COUNT($status_spj_6) + COUNT($status_spj_7);
		// Template::set('status_spj_all', $status_spj_all);

		// TTD PERJADIN PEGAWAI
		$records_ttd_spj = $this->spj_model->get_status('PENDING', 'TTD', $users->id);
		foreach ($records_ttd_spj as $row)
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

		Template::set('toolbar_title', 'Dashboard e-SPJ');
		Template::render();
	}

	public function perjadin_pegawai_list()
	{
		$this->auth->restrict('Espj.Espj.Index');

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);

		$this->db->select("a.*, b.nama as tipe_pengawasan, c.nama as pelaksana, d.indikator_pk, d.rincian_tahapan, d.kode as internal_plan_kode, e.kode_tujuan as lokasi, f.nama as provinsi, x.nama as sub_tipe_pengawasan, i.nomor as nomor_st, i.file_pendukung, j.sppd_verifikasi, l.status as status_spj, l.id as spj_id, l.uraian as judul_spj, m.ttd, m.ttd_img, m.id as spj_pelaksana_id", false);
		$this->db->from("z_audit_internal a");
		$this->db->join("z_parameter_pengawasan_tipe_sub x","a.sub_tipe_id = x.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe b","x.tipe_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.pelaksana_id = c.id","LEFT");
		$this->db->join("z_audit_internal_plan d","a.kode = d.kode AND d.revisi = 0 AND d.status != 3","LEFT");
		$this->db->join("z_parameter_satker_tujuan e","a.tujuan_id = e.id","LEFT");
		$this->db->join("z_parameter_satker_provinsi f","e.provinsi_id = f.id","LEFT");
		$this->db->join("z_audit_internal_surat_tugas i","a.id = i.internal_id AND i.status = 2");
		$this->db->join("z_audit_internal_auditor j","a.id = j.internal_id AND j.deleted = 0 AND j.auditor_id = '$users->id' AND j.sppd_anggaran = 1");
		$this->db->join("z_audit_internal_auditor_detail k","j.id = k.internal_auditor_id AND k.deleted = 0");
		$this->db->join("z_spj l","a.id = l.internal_id AND l.deleted = 0 AND l.kategori = 1","LEFT");
		$this->db->join("z_spj_pelaksana m","a.id = m.internal_id AND m.deleted = 0 AND m.auditor_id = '$users->id'","LEFT");
		// $this->db->where("j.sppd_verifikasi", 1);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tahun !=", "2021");
		// $this->db->where("'$today' BETWEEN a.start_date AND a.end_date");
		$this->db->group_by("a.id");
		$this->db->order_by("m.ttd","ASC");
		$this->db->order_by("l.status","ASC");
		$this->db->order_by("a.start_date","DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::render();
	}

	public function nonperjadin_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$result 			 = $this->spj_non_model->get_non_spj_mylist(1);
		Template::set('result', $result);
		Template::render();
	}

	public function paket_meeting_list()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$result 			 = $this->spj_non_model->get_non_spj_mylist(2);
		Template::set('result', $result);
		Template::set_view('nonperjadin_list');
		Template::render();
	}

	public function pengajuan_status()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$auditor_id = base64_decode($this->uri->segment(4));
		$kategori   = base64_decode($this->uri->segment(5));
		$status     = base64_decode($this->uri->segment(6));
		$result     = $this->spj_model->get_status($kategori, $status, $auditor_id);
		Template::set('auditor_id', $auditor_id);
		Template::set('kategori', $kategori);
		Template::set('status', $status);
		Template::set('result', $result);
		Template::set('toolbar_title', 'Daftar Penugasan');
		Template::render();
	}

	public function signature()
	{
		$this->auth->restrict('Espj.Espj.Index');
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$data = $this->db->get()->row();
		Template::set('data', $data);

		Template::set('toolbar_title','Syarat & Ketentuan');
		Template::set_view('transaksi/signature');
		Template::render();
	}

	public function save_signature()
	{
		// $this->auth->restrict('Espj.Espj.Index');
		$id        = $this->input->post('id');
		$signature = $this->input->post('signature');
		if ($signature != '')
		{
			$data = array(
				'signature' => $signature,
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_manajemen_auditor", $data);
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'Berhasil menyetujui syarat dan ketentuan';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'Gagal menyetujui syarat dan ketentuan';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'Gagal menyetujui syarat dan ketentuan';
		}

		die(json_encode($result));
	}

	public function delete_signature()
	{
		// $this->auth->restrict('Espj.Espj.Index');
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$cek = $this->db->get()->row();
		if ($cek)
		{
			$data = array(
				'signature' => null,
			);
			$this->db->where("id", $cek->id);
			$hasil = $this->db->update("z_manajemen_auditor", $data);
			if ($hasil) {
				$result['status']     = 'success';
				$result['msg']        = 'Berhasil menghapus tanda tangan master';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'Gagal menghapus tanda tangan master';
			}
		}
		else
		{
			$result['status']     = 'error';
			$result['msg']        = 'Gagal menghapus tanda tangan master';
		}


		die(json_encode($result));
	}

	public function video_pengajuan()
	{
		Template::set('toolbar_title','Video Panduan Proses Pengajuan');
		Template::set_view('panduan/video_pengajuan');
		Template::render();
	}

	public function video_verifikasi()
	{
		Template::set('toolbar_title','Video Panduan Proses Verifikasi');
		Template::set_view('panduan/video_verifikasi');
		Template::render();
	}

	public function video_persetujuan()
	{
		Template::set('toolbar_title','Video Panduan Proses Persetujuan');
		Template::set_view('panduan/video_persetujuan');
		Template::render();
	}

	public function video_pembayaran()
	{
		Template::set('toolbar_title','Video Panduan Proses Pembayaran');
		Template::set_view('panduan/video_pembayaran');
		Template::render();
	}

	public function video_monitoring()
	{
		Template::set('toolbar_title','Video Panduan Proses Monitoring');
		Template::set_view('panduan/video_monitoring');
		Template::render();
	}
}
