<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ebmn extends Front_Controller
{
	var $module_path = '/api';
	var $controller_path = '/ebmn';

	var $username	= 'username';
	var $password	= 'xxx';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('ebmn/bmn_aset_tik_model', null, true);
		$this->load->model('ebmn/bmn_aset_non_tik_model', null, true);
		$this->load->model('ebmn/bmn_aset_alat_angkutan_model', null, true);
		$this->load->model('ebmn/bmn_peminjaman_model', null, true);
		$this->load->model('ebmn/bmn_pengembalian_model', null, true);
		$this->load->model('ebmn/bmn_pemeliharaan_model', null, true);
		$this->load->model('ebmn/bmn_model', null, true);
	}

	public function approval_peminjaman()
	{
		$peminjaman_id = base64_decode($this->uri->segment(4));
	
		$data_peminjaman = $this->bmn_peminjaman_model->get_detail($peminjaman_id);
		$data_aset 		 = $this->get_master_aset($data_peminjaman->aset_kategori, $data_peminjaman->aset_id);
		$data_penugasan  = $this->bmn_peminjaman_model->get_st_detail($data_peminjaman->internal_id);
		Template::set('data_peminjaman', $data_peminjaman);
		Template::set('data_aset', $data_aset);
		Template::set('data_penugasan', $data_penugasan);

		$data_verifikator = $this->bmn_model->get_data_user($data_peminjaman->verifikasi_by);
		$data_validator   = $this->bmn_model->get_data_pegawai($data_peminjaman->memvalidasi_pegawai_id);
		$data_approval    = $this->bmn_model->get_data_pegawai($data_peminjaman->menyetujui_pegawai_id);
		Template::set('data_verifikator', $data_verifikator);
		Template::set('data_validator', $data_validator);
		Template::set('data_approval', $data_approval);

		if ($data_peminjaman->pengajuan_status == 4) {
			$title = 'Validasi';
		} else {
			$title = 'Persetujuan';
		}

		if ($data_validator->users_id == $this->auth->user_id() || $this->auth->role_id() == 1) {
			$akses_validator = true;
		} else {
			$akses_validator = false;
		}
		Template::set('akses_validator', $akses_validator);

		if ($data_approval->users_id == $this->auth->user_id() || $this->auth->role_id() == 1) {
			$akses_approval = true;
		} else {
			$akses_approval = false;
		}
		Template::set('akses_approval', $akses_approval);

		Template::set('peminjaman_id', $peminjaman_id);
		Template::set('toolbar_title', $title.' Peminjaman Aset BMN');
		Template::render('front');
	}

	public function approval_pengembalian()
	{
		$pengembalian_id = base64_decode($this->uri->segment(4));

		$data_pengembalian = $this->bmn_pengembalian_model->get_detail($pengembalian_id);
		$data_peminjaman   = $this->bmn_peminjaman_model->get_detail($data_pengembalian->peminjaman_id);
		$data_aset 		   = $this->get_master_aset($data_peminjaman->aset_kategori, $data_peminjaman->aset_id);
		Template::set('data_pengembalian', $data_pengembalian);
		Template::set('data_peminjaman', $data_peminjaman);
		Template::set('data_aset', $data_aset);

		$data_verifikator = $this->bmn_model->get_data_user($data_pengembalian->verifikasi_by);
		$data_validator   = $this->bmn_model->get_data_pegawai($data_pengembalian->memvalidasi_pegawai_id);
		$data_approval    = $this->bmn_model->get_data_pegawai($data_pengembalian->menyetujui_pegawai_id);
		Template::set('data_verifikator', $data_verifikator);
		Template::set('data_validator', $data_validator);
		Template::set('data_approval', $data_approval);

		$foto_kondisi = Modules::run('ebmn/transaksi/pengembalian_image_list', $data_pengembalian->peminjaman_id, 'PENGEMBALIAN');
		Template::set('foto_kondisi', $foto_kondisi);

		if ($data_pengembalian->pengajuan_status == 4) {
			$title = 'Validasi';
		} else {
			$title = 'Persetujuan';
		}

		if ($data_validator->users_id == $this->auth->user_id() || $this->auth->role_id() == 1) {
			$akses_validator = true;
		} else {
			$akses_validator = false;
		}
		Template::set('akses_validator', $akses_validator);

		if ($data_approval->users_id == $this->auth->user_id() || $this->auth->role_id() == 1) {
			$akses_approval = true;
		} else {
			$akses_approval = false;
		}
		Template::set('akses_approval', $akses_approval);

		Template::set('pengembalian_id', $pengembalian_id);
		Template::set('toolbar_title', $title.' Pengembalian Aset BMN');
		Template::render('front');
	}

	public function approval_pemeliharaan()
	{
		$kode_pengajuan = base64_decode($this->uri->segment(4));
	
		$data_pemeliharaan = $this->bmn_pemeliharaan_model->get_detail_by_kode($kode_pengajuan);
		$data_aset 		   = $this->get_master_aset($data_pemeliharaan->aset_kategori, $data_pemeliharaan->aset_id);
		Template::set('data_pemeliharaan', $data_pemeliharaan);
		Template::set('data_aset', $data_aset);

		$data_verifikator = $this->bmn_model->get_data_user($data_pemeliharaan->verifikasi_by);
		Template::set('data_verifikator', $data_verifikator);

		if ($data_pemeliharaan->pengajuan_status == 1) {
			$status = '<span class="badge badge-warning fs12">Menunggu Verifikasi</span>';
		} else if ($data_pemeliharaan->pengajuan_status == 2) {
			$status = '<span class="badge badge-info fs12">Proses Pengecekan</span>';
		} else if ($data_pemeliharaan->pengajuan_status == 3) {
			$status = '<span class="badge badge-danger fs12">Dikembalikan Verifikator</span>';
		} else if ($data_pemeliharaan->pengajuan_status == 4) {
			$status = '<span class="badge badge-warning fs12">Diperbaiki Rumah Tangga</span>';
		} else if ($data_pemeliharaan->pengajuan_status == 5) {
			$status = '<span class="badge badge-warning fs12">Menunggu Persetujuan PPK</span>';
		} else if ($data_pemeliharaan->pengajuan_status == 6) {
			$status = '<span class="badge badge-danger fs12">Dikembalikan PPK</span>';
		} else if ($data_pemeliharaan->pengajuan_status == 7) {
			$status = '<span class="badge badge-success fs12">Disetujui PPK</span>';
		} else if ($data_pemeliharaan->pengajuan_status == 8) {
			$status = '<span class="badge badge-info fs12">Proses Perbaikan Vendor</span>';
		} else if ($data_pemeliharaan->pengajuan_status == 9) {
			$status = '<span class="badge badge-success fs12">Selesai Diperbaiki</span>';
		} else {
			$status = '<span class="badge badge-secondary fs12">Belum Diajukan</span>';
		}
		Template::set('status', $status);

		Template::set('kode_pengajuan', $kode_pengajuan);
		Template::set('toolbar_title', 'Persetujuan Pemeliharaan Aset');
		Template::render('front');
	}

	public function approval_peminjaman_save()
	{
		$this->auth->restrict('Ebmn.Ebmn.Index');
		$peminjaman_id    = $this->input->post('peminjaman_id');
		$catatan          = $this->input->post('catatan');
		$status_pengajuan = $this->input->post('status_pengajuan');
		if (trim($catatan) == '') { $catatan = null; }
		
		$data = array(
			'pengajuan_status'  => $status_pengajuan,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);

		if ($status_pengajuan == 5 || $status_pengajuan == 6) {
			if ($status_pengajuan == 5) {
				$data['status_master'] = 1;
			} else if ($status_pengajuan == 6) {
				$data['status_master'] = 0;
			}
			
			$data['keterangan_tambahan2'] = $catatan;
			$data['validasi'] 		      = 1;
			$data['validasi_by'] 		  = $this->auth->user_id();
			$data['validasi_on'] 		  = date('Y-m-d H:i:s', time());
		}

		if ($status_pengajuan == 7 || $status_pengajuan == 8) {
			if ($status_pengajuan == 7) {
				$data['status_master'] = 1;
			} else if ($status_pengajuan == 8) {
				$data['status_master'] = 0;
			}

			$data['keterangan_tambahan3'] = $catatan;
			$data['approval'] 		      = 1;
			$data['approval_by'] 		  = $this->auth->user_id();
			$data['approval_on'] 		  = date('Y-m-d H:i:s', time());
		}
		$this->db->where("id", $peminjaman_id);
		$hasil = $this->db->update("z_bmn_peminjaman", $data);
		if ($hasil) {
			// Kirim WhatsApp
			if ($status_pengajuan == 5) {
				Modules::run('ebmn/approval/kirim_wa_peminjaman', $peminjaman_id, 'PERSETUJUAN BMN');
			}

			$result['status'] = 'success';
			$result['msg']    = 'Pengajuan berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pengajuan gagal disimpan';
		}
		die(json_encode($result));
	}

	public function approval_pengembalian_save()
	{
		$this->auth->restrict('Ebmn.Ebmn.Index');
		$pengembalian_id  = $this->input->post('pengembalian_id');
		$status_pengajuan = $this->input->post('status_pengajuan');
		
		$data = array(
			'pengajuan_status'  => $status_pengajuan,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);

		if ($status_pengajuan == 5 || $status_pengajuan == 6) {
			$data['validasi'] 		      = 1;
			$data['validasi_by'] 		  = $this->auth->user_id();
			$data['validasi_on'] 		  = date('Y-m-d H:i:s', time());
		}

		if ($status_pengajuan == 7 || $status_pengajuan == 8) {
			$data['approval'] 		      = 1;
			$data['approval_by'] 		  = $this->auth->user_id();
			$data['approval_on'] 		  = date('Y-m-d H:i:s', time());
		}
		$this->db->where("id", $pengembalian_id);
		$hasil = $this->db->update("z_bmn_pengembalian", $data);
		if ($hasil) {
			// Kirim WhatsApp
			if ($status_pengajuan == 5) {
				Modules::run('ebmn/approval/kirim_wa_pengembalian', $pengembalian_id, 'PERSETUJUAN BMN');
			}

			$result['status'] = 'success';
			$result['msg']    = 'Pengajuan berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pengajuan gagal disimpan';
		}
		die(json_encode($result));
	}

	public function approval_pemeliharaan_save()
	{
		$this->auth->restrict('Ebmn.Ebmn.Index');
		$kode_pengajuan   = $this->input->post('kode_pengajuan');
		$catatan          = $this->input->post('catatan');
		$status_pengajuan = $this->input->post('status_pengajuan');
		if (trim($catatan) == '') { $catatan = null; }
		
		$data = array(
			'pengajuan_status'  => $status_pengajuan,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);

		if ($status_pengajuan == 7) {
			Modules::run('ebmn/ebmn/update_status_aset', 'PEMELIHARAAN', $kode_pengajuan, 3);
			Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan telah disetujui PPK', $catatan);
		}

		if ($status_pengajuan == 6) {
			Modules::run('ebmn/ebmn/update_status_aset', 'PEMELIHARAAN', $kode_pengajuan, 0);
			Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan anda telah ditolak oleh PPK', $catatan);
		}

		$this->db->where("kode_pengajuan", $kode_pengajuan);
		$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Pengajuan berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pengajuan gagal disimpan';
		}
		die(json_encode($result));
	}

	public function get_master_aset($aset_kategori, $aset_id)
	{
		if ($aset_kategori == 1) {
			$aset = $this->bmn_aset_tik_model->get_detail($aset_id);
		} else if ($aset_kategori == 2) {
			$aset = $this->bmn_aset_non_tik_model->get_detail($aset_id);
		} else if ($aset_kategori == 3) {
			$aset = $this->bmn_aset_alat_angkutan_model->get_detail($aset_id);
		}

		return $aset;
	}

	public function get_token(){
		$url = "xxx";
		$params = array(
			"username" => $this->username,
			"password" => $this->password,
		);
		$headers = [
			'Content-Type: application/json',
			'Accept: application/json'
		];
		$returndata = $this->sendCURL($url, $params, $headers);
		$data = json_decode($returndata);
		return $data;
	}

	public function sendCURL($url, $params, $headers) {
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT,60);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		$returndata = curl_exec($ch);
		curl_close($ch);

		return $returndata;
	}

	public function getCURL($url, $headers) {
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT,60);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

		$returndata = curl_exec($ch);
		curl_close($ch);

		return $returndata;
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
