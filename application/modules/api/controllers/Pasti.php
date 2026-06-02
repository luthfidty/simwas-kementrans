<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pasti extends Front_Controller
{
	var $module_path = '/api';
	var $controller_path = '/pasti';

	public function __construct()
	{
		parent::__construct();
        $this->load->model('pasti/pasti_layanan_model', null, true);
        $this->load->model('pasti/pasti_layanan_agen_model', null, true);
        $this->load->model('pasti/pasti_master_kategori_model', null, true);
        $this->load->model('pasti/pasti_master_kategori_sub_model', null, true);
        $this->load->model('pasti/pasti_master_prioritas_model', null, true);
        $this->load->model('pasti/pasti_master_status_model', null, true);
        $this->load->model('pasti/pasti_tiket_model', null, true);
        $this->load->model('pasti/pasti_tiket_assignment_model', null, true);
        $this->load->model('pasti/pasti_tiket_komentar_model', null, true);
        $this->load->model('pasti/pasti_tiket_lampiran_model', null, true);
        $this->load->model('pasti/pasti_tiket_log_model', null, true);
        $this->load->model('pasti/pasti_tiket_rating_model', null, true);
	}

	public function tiket_pantau()
	{
		$tiket_id = base64_decode($this->uri->segment(4));

        $detail = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('detail', $detail);

        $lampiran = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN TIKET');
        Template::set('lampiran', $lampiran);

        $lampiran_pending = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN PENDING');
        Template::set('lampiran_pending', $lampiran_pending);

        $lampiran_selesai = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN SELESAI');
        Template::set('lampiran_selesai', $lampiran_selesai);

        $log = $this->pasti_tiket_log_model->get_list($tiket_id);
        Template::set('log', $log);

        if (!$detail) {
            Template::set_message('Tiket tidak ditemukan', 'error');
            Template::redirect('login');
        }

		Template::set('tiket_id', $tiket_id);
		Template::set('toolbar_title', 'Tiket Nomor <b>'.$detail->kode_tiket.'</b>');
		Template::render('front');
	}

    public function tiket_rating()
	{
		$tiket_id = base64_decode($this->uri->segment(4));

        $rating = $this->pasti_tiket_rating_model->get_rating($tiket_id);
        Template::set('rating', $rating);

        $detail = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('detail', $detail);

        $pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        Template::set('pegawai', $pegawai);

        $lampiran = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN TIKET');
        Template::set('lampiran', $lampiran);

        $lampiran_pending = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN PENDING');
        Template::set('lampiran_pending', $lampiran_pending);

        $lampiran_selesai = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN SELESAI');
        Template::set('lampiran_selesai', $lampiran_selesai);

        $log = $this->pasti_tiket_log_model->get_list($tiket_id);
        Template::set('log', $log);

        if (!$detail) {
            Template::set_message('Tiket tidak ditemukan', 'error');
            Template::redirect('login');
        }

		Template::set('tiket_id', $tiket_id);
		Template::set('toolbar_title', 'Rating Tiket Nomor <b>'.$detail->kode_tiket.'</b>');
		Template::render('front');
	}

    public function tiket_rating_save()
    {
        $tiket_id   = $this->input->post('tiket_id');
		$pengaju_id = $this->input->post('pengaju_id');
		$rating     = $this->input->post('rating');
		$feedback   = $this->input->post('feedback');
        if ($rating == '') { $rating = 0; }

        $data = array(
            'tiket_id'         => $tiket_id,
            'pengaju_id'       => $pengaju_id,
            'rating'           => $rating,
            'feedback'         => $feedback,
            'created_by'       => $this->auth->user_id(),
            'created_username' => $this->auth->user_name(),
            'created_on'       => date('Y-m-d H:i:s', time()),
        );
        $hasil = $this->pasti_tiket_rating_model->insert($data);
        if ($hasil) {
            $this->tiket_log_save(base64_encode($tiket_id), base64_encode('Tiket telah diberi rating.'), base64_encode('0'), base64_encode(null));
            
            // Kirim WA
            $tiket = $this->pasti_tiket_model->get_detail($tiket_id);
            if ($tiket) {
                $no_wa         			= $tiket->pengaju_telp;
                $message_template_id    = '';
                $channel_integration_id = '';
                $var1   	   			= 'PASTI ITJEN';
                $var2          		    = $tiket->pengaju_nama;
                $var3   	   			= $tiket->kode_tiket;
                $var_header             = null;
                $var_header_url         = null;
                $var_header_filename    = null;
                $var_button             = 0;
                $var_button_action      = null;

                $message = "*".$var1."*";
                $message .= "\n";
                $message .= "\n";
                $message .= "Yth. *".$var2."*,\n\n";
                $message .= "Terima kasih telah memberikan rating untuk tiket *".$var3."*. Masukan Anda sangat berharga bagi kami untuk terus meningkatkan layanan.";
                $message .= "\n";
                $message .= "\n";
                $message .= "Jika masih ada hal yang perlu dibantu, jangan ragu untuk menghubungi kami.";
                $message .= "\n";
                $message .= "\n";
                $message .= "Salam,\n";
                $message .= "ITJEN Kementrans";

                if ($no_wa > 0) {
                    Modules::run('crm/whatsapp/create_message', base64_encode('RATING PASTI'), base64_encode($no_wa), base64_encode($var2), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
                }
            }

            $result['status'] = 'success';
            $result['msg']    = 'Tiket telah berhasil diberi rating, terima kasih atas dukungan anda';
            $result['data']   = $data;
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Tiket gagal diberi rating';
            $result['data']   = null;
        }

        die(json_encode($result));
    }

    public function tiket()
	{
		$tiket_id = base64_decode($this->uri->segment(4));

        if ($this->auth->user_id() == '') {
            Template::redirect('api/pasti/tiket_pantau/'.base64_encode($tiket_id));
        } else {
            $tiket = $this->pasti_tiket_model->get_detail($tiket_id);
            if ($tiket->status == 1 || $tiket->status == 4 || $tiket->status == 9) {
                Template::redirect('pasti/transaksi/tiket/'.base64_encode($tiket_id));
            } else {
                Template::redirect('api/pasti/tiket_pantau/'.base64_encode($tiket_id));
            }
        }
	}

    public function tiket_lampiran()
    {
        $id = $this->input->post('id');

        $result = $this->pasti_tiket_lampiran_model->get_detail($id);
		Template::set('result', $result);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Akses Lampiran');
		Template::render();
    }

    public function tiket_lampiran_akses()
    {
        $id   = $this->input->post('id');
        $code = $this->input->post('code');
        $data = $this->pasti_tiket_lampiran_model->get_detail($id);
        if ($data) {
            $tiket = $this->pasti_tiket_model->get_detail($data->tiket_id);
            if ($tiket) {
                if ($tiket->access_code != $code) {
                    $result['status'] = 'error';
                    $result['msg']    = 'Kode akses salah';
                    $result['data']   = null;
                } else {
                    $result['status'] = 'success';
                    $result['msg']    = 'Kode akses benar';
                    $result['data']   = $data;
                }
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data tidak tersedia';
                $result['data']   = null;
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data tidak tersedia';
            $result['data']   = null;
        }

        die(json_encode($result));
    }

    public function tiket_log_save($tiket_id, $keterangan, $status, $catatan)
	{
		$data = array(
			'tiket_id'         => base64_decode($tiket_id),
			'keterangan'       => base64_decode($keterangan),
			'status'           => base64_decode($status),
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s')
		);
		if (base64_decode($catatan) != '') {
			$data['catatan'] = base64_decode($catatan);
		}
		$this->pasti_tiket_log_model->insert($data);
		return true;
	}

    public function auto_rating()
    {
        $cek_rating = $this->pasti_tiket_rating_model->cek_rating_pegawai('ALL', 'ALL');
        if ($cek_rating) {
            foreach ($cek_rating as $row) {
                if (!empty($row->tanggal_selesai) && strtotime($row->tanggal_selesai) <= strtotime('-3 days')) {
                    $hasil = $this->pasti_tiket_rating_model->insert(array(
                        'tiket_id'   => $row->id,
                        'pengaju_id' => $row->pengaju_id,
                        'rating'     => 5,
                        'created_on' => date('Y-m-d H:i:s')
                    ));

                    if ($hasil) {
                        $this->tiket_log_save(base64_encode($row->id), base64_encode('Tiket telah diberi rating otomatis dari sistem.'), base64_encode('0'), base64_encode(null));
                    }
                }
            }
        }
        die(var_dump($hasil));
    }

    public function get_access()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $whatsapp = $_GET["whatsapp"];
            
            $this->db->select('*');
            $this->db->from('z_manajemen_auditor');
            $this->db->where('whatsapp', $whatsapp);
            $this->db->where('deleted', 0);
            $result = $this->db->get()->row();
            if ($result) {
                $return = array(
                    'status'  => 'success',
                    'message' => 'Proses berhasil', 
                );
            } else {
                $return = array(
                    'status'  => 'error',
                    'message' => 'Anda tidak dapat akses ke PASTI', 
                );
            }
        } else {
            $return = array(
                'status'  => 'error',
                'message' => 'method yang anda masukan salah', 
            );
        }

        $this->output->set_header("HTTP/1.1 200 OK");
        $this->output->set_header("Content-type: application/json");
        $this->output->set_output(json_encode($return));
    }

    private function _sendResponse($data, $status, $msg, $httpCode = 200)
	{
	    $response = [
	        'status'       => $status,
	        'status_code'  => $httpCode,
	        'message'      => $msg,
	        'data'         => $data,
	    ];

	    $this->output
	        ->set_status_header($httpCode)
	        ->set_content_type('application/json')
	        ->set_output(json_encode($response));
	}
}
