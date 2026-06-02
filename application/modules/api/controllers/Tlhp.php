<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Tlhp extends Front_Controller
{

	var $module_path = '/api';
	var $controller_path = '/tlhp';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('tlhp/audit_internal_tlhp_model', null, true);
		$this->load->model('tlhp/audit_eksternal_model');
	}

	public function internal_lhp_ba_detail()
	{
		$internal_tlhp_ba_id 		 = base64_decode($this->uri->segment(4));
		$internal_tlhp_ba_ttd_id = base64_decode($this->uri->segment(5));

    $this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
    $this->db->where("users_id", $this->auth->user_id());
		$this->db->where("deleted", 0);
		$users = $this->db->get()->row();
    $data['users'] = $users;

    $header         = $this->audit_internal_tlhp_model->get_ba_detail($internal_tlhp_ba_id);
    $data['header'] = $header;

    $detail_ba         = $this->audit_internal_tlhp_model->get_tindaklanjut_ba_list($internal_tlhp_ba_id, 'ALL', true);
    $data['detail_ba'] = $detail_ba;

    $detail_ttd         = $this->audit_internal_tlhp_model->get_ba_ttd_list($internal_tlhp_ba_id, 'ALL', 'TTD');
    $data['detail_ttd'] = $detail_ttd;
    $data['jumlah_ttd'] = COUNT($detail_ttd);

		$detail_paraf         = $this->audit_internal_tlhp_model->get_ba_ttd_list($internal_tlhp_ba_id, 'ALL', 'PARAF');
    $data['detail_paraf'] = $detail_paraf;
    $data['jumlah_paraf'] = COUNT($detail_paraf);

		$data['internal_tlhp_ba_id'] = $internal_tlhp_ba_id;
		$data['internal_tlhp_ba_ttd_id'] = $internal_tlhp_ba_ttd_id;
		$data['toolbar_title']       = 'Berita Acara - '.$header->kode;
		Template::set('data', $data);
		Template::set('toolbar_title', $data['toolbar_title']);
		Template::set_view('api/tlhp/internal_lhp_ba_detail');
		Template::render('front');
	}

  public function internal_lhp_ba_pdf()
	{
		$internal_tlhp_ba_id = base64_decode($this->uri->segment(4));

    $this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
    $this->db->where("users_id", $this->auth->user_id());
		$this->db->where("deleted", 0);
		$users = $this->db->get()->row();
    $data['users'] = $users;

    $header         = $this->audit_internal_tlhp_model->get_ba_detail($internal_tlhp_ba_id);
    $data['header'] = $header;

    $detail_ba         = $this->audit_internal_tlhp_model->get_tindaklanjut_ba_list($internal_tlhp_ba_id, 'ALL', true);
    $data['detail_ba'] = $detail_ba;

    $detail_ttd         = $this->audit_internal_tlhp_model->get_ba_ttd_list($internal_tlhp_ba_id, 'ALL', 'TTD');
    $data['detail_ttd'] = $detail_ttd;
    $data['jumlah_ttd'] = COUNT($detail_ttd);

		$detail_paraf         = $this->audit_internal_tlhp_model->get_ba_ttd_list($internal_tlhp_ba_id, 'ALL', 'PARAF');
    $data['detail_paraf'] = $detail_paraf;
    $data['jumlah_paraf'] = COUNT($detail_paraf);

		$data['internal_tlhp_ba_id'] = $internal_tlhp_ba_id;
		$data['toolbar_title']       = 'Berita Acara : '.$header->kode;
		$this->load->library('pdf');
		$html = $this->load->view('api/tlhp/internal_lhp_ba_pdf', $data, true);
		$this->pdf->createPDF($html, $data['toolbar_title'], false, 'A4', 'landscape');
	}

  public function internal_lhp_ba_signature()
  {
    $internal_tlhp_ba_id     = base64_decode($this->uri->segment(4));
    $internal_tlhp_ba_ttd_id = base64_decode($this->uri->segment(5));

    $users_ttd = $this->audit_internal_tlhp_model->get_ba_ttd_users($internal_tlhp_ba_ttd_id);
    Template::set('users_ttd', $users_ttd);

    Template::set('internal_tlhp_ba_id', $internal_tlhp_ba_id);
    Template::set('internal_tlhp_ba_ttd_id', $internal_tlhp_ba_ttd_id);
    Template::set('toolbar_title', 'Tanda Tangan Berita Acara');
    Template::set_view('api/tlhp/internal_lhp_ba_signature');
    Template::render();
  }

	public function internal_lhp_ba_paraf()
  {
    $internal_tlhp_ba_id     = base64_decode($this->uri->segment(4));
    $internal_tlhp_ba_ttd_id = base64_decode($this->uri->segment(5));

    $users_ttd = $this->audit_internal_tlhp_model->get_ba_ttd_users($internal_tlhp_ba_ttd_id);
    Template::set('users_ttd', $users_ttd);

    Template::set('internal_tlhp_ba_id', $internal_tlhp_ba_id);
    Template::set('internal_tlhp_ba_ttd_id', $internal_tlhp_ba_ttd_id);
    Template::set('toolbar_title', 'Paraf Berita Acara');
    Template::set_view('api/tlhp/internal_lhp_ba_paraf');
    Template::render();
  }

  public function save_signature_ba()
	{
    $internal_tlhp_ba_id      = $this->input->post('internal_tlhp_ba_id');
		$internal_tlhp_ba_ttd_id  = $this->input->post('internal_tlhp_ba_ttd_id');
		$ttd_img                  = $this->input->post('ttd_img');

		if ($ttd_img != '')
		{
			if ($this->auth->user_id() == null)
			{
				$ttd_by = 0;
			}
			else
			{
				$ttd_by = $this->auth->user_id();
			}

      $this->db->select("*", false);
  		$this->db->from("z_audit_internal_tlhp_ba_ttd");
      $this->db->where("id", $internal_tlhp_ba_ttd_id);
  		$this->db->where("deleted", 0);
  		$cek_ba = $this->db->get()->row();
      if ($cek_ba->pegawai_kategori == 'INTERNAL')
      {
        $ttd_img = null;
      }

			$data = array(
				'ttd'     => 1,
				'ttd_img' => $ttd_img,
				'ttd_by'  => $ttd_by,
				'ttd_on'  => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $internal_tlhp_ba_ttd_id);
			$hasil = $this->db->update("z_audit_internal_tlhp_ba_ttd", $data);

			if ($hasil) {
        $this->db->select("*", false);
    		$this->db->from("z_audit_internal_tlhp_ba_ttd");
        $this->db->where("internal_tlhp_ba_id", $internal_tlhp_ba_id);
        $this->db->where("ttd", 0);
    		$this->db->where("deleted", 0);
    		$cek_ba_ttd = $this->db->get()->row();
        if (!$cek_ba_ttd)
        {
          // Update BA
          $data_ba = array(
    				'status'            => 1,
            'modified_by'       => $this->auth->user_id(),
      			'modified_username' => $this->auth->user_name(),
      			'modified_on'       => date('Y-m-d H:i:s', time()),
    			);
    			$this->db->where("id", $internal_tlhp_ba_id);
    			$this->db->update("z_audit_internal_tlhp_ba", $data_ba);
        }

				$result['status']     = 'success';
				$result['msg']        = 'Berita acara berhasil di tandatangani';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'Berita acara gagal di tandatangani';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'Berita acara gagal di tandatangani';
		}

		die(json_encode($result));
	}

	public function save_paraf_ba()
	{
    $internal_tlhp_ba_id      = $this->input->post('internal_tlhp_ba_id');
		$internal_tlhp_ba_ttd_id  = $this->input->post('internal_tlhp_ba_ttd_id');
		$ttd_img                  = $this->input->post('ttd_img');

		if ($ttd_img != '')
		{
			if ($this->auth->user_id() == null)
			{
				$ttd_by = 0;
			}
			else
			{
				$ttd_by = $this->auth->user_id();
			}

			$data = array(
				'ttd'     => 1,
				'ttd_img' => $ttd_img,
				'ttd_by'  => $ttd_by,
				'ttd_on'  => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $internal_tlhp_ba_ttd_id);
			$hasil = $this->db->update("z_audit_internal_tlhp_ba_ttd", $data);

			if ($hasil) {
        $this->db->select("*", false);
    		$this->db->from("z_audit_internal_tlhp_ba_ttd");
        $this->db->where("internal_tlhp_ba_id", $internal_tlhp_ba_id);
        $this->db->where("ttd", 0);
    		$this->db->where("deleted", 0);
    		$cek_ba_ttd = $this->db->get()->row();
        if (!$cek_ba_ttd)
        {
          // Update BA
          $data_ba = array(
    				'status'            => 1,
            'modified_by'       => $this->auth->user_id(),
      			'modified_username' => $this->auth->user_name(),
      			'modified_on'       => date('Y-m-d H:i:s', time()),
    			);
    			$this->db->where("id", $internal_tlhp_ba_id);
    			$this->db->update("z_audit_internal_tlhp_ba", $data_ba);
        }

				$result['status']     = 'success';
				$result['msg']        = 'Berita acara berhasil di paraf';
			} else {
				$result['status']     = 'error';
				$result['msg']        = 'Berita acara gagal di paraf';
			}
		}
		else {
			$result['status']     = 'error';
			$result['msg']        = 'Berita acara gagal di paraf';
		}

		die(json_encode($result));
	}

	public function get_data_7030()
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
	        return $this->_sendResponse(null, "ERROR", "Invalid method", 405);
	    }

	    $input = $this->input->get();
	    if (!$input || !isset($input['tahun'], $input['pelaksana_id'])) {
	        return $this->_sendResponse(null, "ERROR", "Invalid input", 400);
	    }

	    $tahun   	   = $input['tahun'];
	    $pelaksana_id  = $input['pelaksana_id'];
		$tanggal_awal  = date($tahun.'-01-01');
		$tanggal_akhir = date($tahun.'-12-31');

		$this->db->select("e.*", false);
		$this->db->from("z_audit_eksternal a");
		$this->db->join("z_audit_eksternal_temuan b","a.id = b.eksternal_id AND b.deleted = 0","LEFT");
		$this->db->join("z_audit_eksternal_satker_rekomendasi c","a.id = c.eksternal_id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditee d","c.satker_id = d.id","LEFT");
		$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun < 2025) {
			$this->db->where("e.kode IN ('APTIKA','IKP','PPI','SDPPI','ITJEN','SETJEN','BAKTI','BPSDM','BLSDM')");
		} else {
			$this->db->where("e.kode IN ('DJID','DJKPM','DJED','DJPRD','ITJEN','SETJEN','BAKTI','BPSDMKD','DJTPD')");
		}
		if ($pelaksana_id != 'ALL') {
			$this->db->where("e.inspektorat_id", $pelaksana_id);
		}
		$this->db->order_by("e.kode", "ASC");
		$this->db->group_by("e.id");
		$data = $this->db->get()->result();
		if ($data) 
		{
			$data_return = [];
			foreach ($data as $row) {
				$val_eselon_id = $row->id;
				// Ambil parameter capaian kinerja
				$result_parameter = $this->audit_eksternal_model->get_parameter_capaian_kinerja($tahun, $val_eselon_id);
				if ($result_parameter) {
					$param_jumlah = $result_parameter->belum_tl_jumlah + $result_parameter->belum_sesuai_jumlah;
					$param_nilai  = $result_parameter->belum_tl_nilai + $result_parameter->belum_sesuai_nilai;
				} else {
					$param_jumlah = 0;
					$param_nilai  = 0;
				}

				// 30%: Temuan BPK < Tahun berjalan
				$result_jumlah_sebelum = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sebelum($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', [], '');
				$result_nilai_sebelum  = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sebelum($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', [], '');
				$jumlah_sebelum = $result_jumlah_sebelum ? $result_jumlah_sebelum->jumlah_rekomendasi : 0;
				$nilai_sebelum  = $result_nilai_sebelum ? $result_nilai_sebelum->nilai_rekomendasi : 0;
				if ($jumlah_sebelum == 0 || $param_jumlah == 0) {
					if ($param_jumlah && $jumlah_sebelum == 0) {
						$jumlah_persentase_sebelum = 0;
					} else {
						$jumlah_persentase_sebelum = 100;
					}
				} else {
					$jumlah_persentase_sebelum = ($jumlah_sebelum / $param_jumlah) * 100;
				}
				if ($nilai_sebelum == 0 || $param_nilai == 0) {
					$nilai_persentase_sebelum = 0;
				} else {
					$nilai_persentase_sebelum = ($nilai_sebelum / $param_nilai) * 100;
				}
				if ($jumlah_persentase_sebelum > 0 && $nilai_persentase_sebelum > 0 || $jumlah_persentase_sebelum > 0 && $param_nilai > 0) {
					$val_30 = (($jumlah_persentase_sebelum + $nilai_persentase_sebelum) / 2);
				} else {
					if ($jumlah_persentase_sebelum == 0) {
						$val_30 = $nilai_persentase_sebelum;
					} else {
						$val_30 = $jumlah_persentase_sebelum;
					}
				}

				// 70%: Temuan BPK Tahun berjalan
				$result_jumlah_sesudah  = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', [], '');
				$result_nilai_sesudah   = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', [], '');
				$result_jumlah_sesudah2 = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah2($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', [], '');
				$result_nilai_sesudah2  = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah2($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, 'ALL', 'ALL', [], '');
				$jumlah_sesudah  = $result_jumlah_sesudah ? $result_jumlah_sesudah->jumlah_rekomendasi : 0;
				$nilai_sesudah   = $result_nilai_sesudah ? $result_nilai_sesudah->nilai_rekomendasi : 0;
				$jumlah_sesudah2 = $result_jumlah_sesudah2 ? $result_jumlah_sesudah2->jumlah_rekomendasi : 0;
				$nilai_sesudah2  = $result_nilai_sesudah2 ? $result_nilai_sesudah2->nilai_rekomendasi : 0;
				$nilai_sesudah_all = $nilai_sesudah;
				if (($jumlah_sesudah2 == 0 && $jumlah_sesudah == 0) || $jumlah_sesudah == 0) {
					$jumlah_persentase_sesudah = 100;
				} else {
					$jumlah_persentase_sesudah = ($jumlah_sesudah2 / ($jumlah_sesudah)) * 100;
				}
				if ($nilai_sesudah2 == 0 || $nilai_sesudah == 0) {
					$nilai_persentase_sesudah = 0;
				} else {
					$nilai_persentase_sesudah = ($nilai_sesudah2 / ($nilai_sesudah)) * 100;
				}
				if ($jumlah_persentase_sesudah > 0 && $nilai_persentase_sesudah > 0 || $jumlah_persentase_sesudah > 0 && $nilai_sesudah_all > 0) {
					$val_70 = (($jumlah_persentase_sesudah + $nilai_persentase_sesudah) / 2);
				} else {
					if ($jumlah_persentase_sesudah == 0) {
						$val_70 = $nilai_persentase_sesudah;
					} else {
						$val_70 = $jumlah_persentase_sesudah;
					}
				}

				$data_return[] = [
					'unit_kerja' => $row->kode,
					'val_70'     => round($val_70, 2),
					'val_30'     => round($val_30, 2),
				];
			}
			return $this->_sendResponse($data_return, "SUCCESS", "Data ditemukan");
		} 
		else 
		{
			return $this->_sendResponse([], "SUCCESS", "Tidak ada data pada rentang waktu ini");
		}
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
