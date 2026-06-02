<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Transaksi extends Cms_Controller {

	var $module_path = '/pasti';
	var $controller_path = '/transaksi';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('pasti_layanan_model', null, true);
        $this->load->model('pasti_layanan_agen_model', null, true);
        $this->load->model('pasti_master_kategori_model', null, true);
        $this->load->model('pasti_master_kategori_sub_model', null, true);
        $this->load->model('pasti_master_prioritas_model', null, true);
        $this->load->model('pasti_master_status_model', null, true);
        $this->load->model('pasti_tiket_model', null, true);
        $this->load->model('pasti_tiket_assignment_model', null, true);
        $this->load->model('pasti_tiket_komentar_model', null, true);
        $this->load->model('pasti_tiket_lampiran_model', null, true);
        $this->load->model('pasti_tiket_log_model', null, true);
        $this->load->model('pasti_tiket_rating_model', null, true);
	}

	public function formulir() 
	{
		$this->auth->restrict('Pasti.Pasti.Index');
        $layanan_id      = base64_decode($this->uri->segment(4));
        $kategori_id     = base64_decode($this->uri->segment(5));
        $kategori_sub_id = base64_decode($this->uri->segment(6));

        $pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        Template::set('pegawai', $pegawai);

        $layanan = $this->pasti_layanan_model->get_detail($layanan_id);
        Template::set('layanan', $layanan);
        
        $kategori = $this->pasti_master_kategori_model->get_detail($kategori_id);
        Template::set('kategori', $kategori);

        $kategori_sub = $this->pasti_master_kategori_sub_model->get_detail($kategori_sub_id);
        Template::set('kategori_sub', $kategori_sub);

        $list_kategori[''] = 'Pilih Kategori';
        $kategori = $this->pasti_master_kategori_model->get_list($layanan_id);
        foreach ($kategori as $row) { $list_kategori[$row->id] = $row->nama; }
        Template::set('list_kategori', $list_kategori);

        $list_kategori_sub[''] = 'Pilih Sub Kategori';
        $kategori_sub = $this->pasti_master_kategori_sub_model->get_list($kategori_id);
        foreach ($kategori_sub as $row) { $list_kategori_sub[$row->id] = $row->nama; }
        Template::set('list_kategori_sub', $list_kategori_sub);

        $list_prioritas[''] = 'Pilih Prioritas';
        $prioritas = $this->pasti_master_prioritas_model->get_list();
		foreach ($prioritas as $row) { $list_prioritas[$row->id] = $row->nama; }
		Template::set('list_prioritas', $list_prioritas);

        $list_pegawai[''] = 'Pilih Pegawai';
        $query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 ORDER BY nama")->result();
        foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
        Template::set('list_pegawai', $list_pegawai);

        $list_satker[''] = 'Pilih Satker';
        $query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
        foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
        Template::set('list_satker', $list_satker);

        $akses_admin      = $this->pasti_layanan_agen_model->get_akses_layanan($layanan_id, $pegawai->id, 1);
        $akses_supervisor = $this->pasti_layanan_agen_model->get_akses_layanan($layanan_id, $pegawai->id, 2);
        Template::set('akses_admin', $akses_admin);
        Template::set('akses_supervisor', $akses_supervisor);

        if (!$layanan || !$kategori || !$kategori_sub) {
			Template::set_message('Maaf, Layanan, Kategori, atau Sub Kategori tidak ditemukan.', 'error');
            Template::redirect($this->module_path);
        }

        Template::set('layanan_id', $layanan_id);
        Template::set('kategori_id', $kategori_id);
        Template::set('kategori_sub_id', $kategori_sub_id);
        Template::set('toolbar_title', 'Layanan PASTI');
		Template::render();
	}

    public function get_kategori_sub()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $kategori_id  = $this->input->post('kategori_id');
        $html         = '<option value="">Pilih Sub Kategori</option>';
        $kategori_sub = $this->pasti_master_kategori_sub_model->get_list($kategori_id);
        foreach ($kategori_sub as $row) {
            $html .= '<option value="' . $row->id . '">' . $row->nama . '</option>';
        }

        echo $html;
    }

    public function tiket_save()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $id                = $this->input->post('id');
        $kode_tiket        = $this->input->post('kode_tiket');
        $eksternal         = $this->input->post('eksternal');
        $pengaju_id        = $this->input->post('pengaju_id');
        $pengaju_nama      = $this->input->post('pengaju_nama');
        $pengaju_satker    = $this->input->post('pengaju_satker');
        $pengaju_satker_id = $this->input->post('pengaju_satker_id');
        
        $pengaju_telp      = $this->input->post('pengaju_telp');
        $kategori_id       = $this->input->post('kategori_id');
        $kategori_sub_id   = $this->input->post('kategori_sub_id');
        $layanan_id        = $this->input->post('layanan_id');
        $judul             = $this->input->post('judul');
        $deskripsi         = $this->input->post('deskripsi');
        $status            = $this->input->post('status');
        $prioritas_id      = $this->input->post('prioritas_id');
        $access_code       = $this->generateSessionPin();
        $approval          = $this->pasti_master_kategori_sub_model->get_detail($kategori_sub_id);

        if ($pengaju_id == '') { $pengaju_id = 0; }

        $data = array(
            'pengaju_id'        => $pengaju_id,
            'pengaju_nama'      => $pengaju_nama,
            'pengaju_satker_id' => $pengaju_satker_id,
            'pengaju_satker'    => $pengaju_satker,
            'pengaju_telp'      => $pengaju_telp,
            'kategori_id'       => $kategori_id,
            'kategori_sub_id'   => $kategori_sub_id,
            'layanan_id'        => $layanan_id,
            'judul'             => $judul,
            'deskripsi'         => $deskripsi,
            'status'            => $status,
            'prioritas_id'      => $prioritas_id,
            'approval'          => $approval->approval,
        );

        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_tiket_model->update($id, $data);
            $tiket_id = $id;
        } else {
            $pengkodean   = 'IJ-PASTI';
            $notiket      = $this->pasti_tiket_model->ambilnomor($pengkodean);
            $no_tiket     = $notiket;
            $update_tiket = $no_tiket + 1;
            $kode_tiket   = $pengkodean.'-'.date('Ymd').'-'.$no_tiket;
            $this->pasti_tiket_model->updatenomor($pengkodean, $update_tiket);

            $data['kode_tiket']        = $kode_tiket;
            $data['eksternal']         = $eksternal;
            $data['access_code']       = $access_code;
            $data['tanggal_pengajuan'] = date('Y-m-d H:i:s', time());
            $data['created_by']        = $this->auth->user_id();
            $data['created_username']  = $this->auth->user_name();
            $data['created_on']        = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_tiket_model->insert($data);
            $tiket_id = $hasil;
        }
        
        if ($hasil) {
            $uploaddir 	= './uploads/lampiran/pasti/';
            $fileStatus = false;

            $config = array(
                'upload_path'   => $uploaddir,
                'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
                'remove_spaces' => FALSE,
                'overwrite'     => TRUE,
            );
            $this->load->library('upload', $config);
            $files = array();
            foreach ($_FILES['files']['error'] as $key => $error) {
                if ($error == UPLOAD_ERR_OK) {
                    $_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
                    $_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
                    $_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
                    $_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
                    $_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
                    $nama_file              = time() . '_' . $_FILES['files']["name"][$key];
                    $size_file              = $_FILES['files']['size'][$key];
                    $ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
                    $files[]                = $nama_file;
                    $config['file_name']    = $nama_file;
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('files[]')) {
                        $upload = $this->upload->data();
                        // Validasi MIME type dan isi file
                        $file_path = $upload['full_path'];
                        $result_file = check_file_content($file_path);
                        if ($result_file['status']) {
                            $fileStatus = true;
                        } else {
                            $fileStatus = false;
                            $error = array('error' => $result_file['error']);
                            unlink($file_path); // Hapus file yang tidak valid
                        }
                        if ($fileStatus) {
                            $data_file = array(
                                "tiket_id"  => $tiket_id,
                                "kode"      => $tiket_id,
                                "kategori"  => 'LAMPIRAN TIKET',
                            );
                            $data_file['file_pendukung']   = $upload['file_name'];
                            $data_file['file_ukuran']      = $size_file;
                            $data_file['file_tipe']        = strtolower($ext_file);
                            $data_file['created_by']       = $this->auth->user_id();
                            $data_file['created_username'] = $this->auth->user_name();
                            $data_file['created_on']       = date('Y-m-d H:i:s', time());
                            $this->pasti_tiket_lampiran_model->insert($data_file);
                        }
                    }
                }
            }

			$this->tiket_log_save(base64_encode($tiket_id), base64_encode('Pengajuan tiket berhasil dikirim dan menunggu proses verifikasi.'), base64_encode($status), base64_encode(null));

            // Kirim WA Ke Admin & Supervisor
            $get_agen = $this->pasti_layanan_agen_model->get_akses_layanan2($layanan_id);
            if ($get_agen) {
                foreach ($get_agen as $row_agen) {
                    $username       	    = $row_agen->username;
                    $token_fcm      		= $row_agen->fcm_token;
                    $get_prioritas          = $this->pasti_master_prioritas_model->get_detail($prioritas_id);
                    $no_wa         			= $row_agen->whatsapp;
                    $message_template_id    = '';
                    $channel_integration_id = '';
                    $var1   	   			= 'PASTI ITJEN';
                    $var2          		    = $row_agen->nama_pegawai;
                    $var3   	   			= $kode_tiket;
                    $var4   	   			= $pengaju_nama;
                    $var5   	   			= $judul;
                    $var6   	   			= $get_prioritas->nama;
                    $var7   	   			= 'respon';
                    $var_header             = null;
                    $var_header_url         = null;
                    $var_header_filename    = null;
                    $var_button             = 1;
                    $var_button_action      = 'api/pasti/tiket/'.base64_encode($tiket_id).'/'.base64_encode($row_agen->users_id);

                    $message = "*".$var1."*";
                    $message .= "\n";
                    $message .= "\n";
                    $message .= "Yth. *".$var2."*,\n\n";
                    $message .= "Berikut kami sampaikan pengajuan tiket dengan nomor *".$var3."* beserta rincian berikut :\n";
                    $message .= "\n";
                    $message .= "Pemohon : *".$var4."*\n";
                    $message .= "Judul : *".$var5."*\n";   
                    $message .= "Prioritas : *".$var6."*\n";
                    $message .= "\n";
                    $message .= "Dimohon untuk segera memberikan ".$var7." melalui tautan dibawah ini.\n";
                    $message .= "\n";
                    $message .= "Terima kasih,\n";
                    $message .= "ITJEN Kementrans";

                    if ($no_wa > 0) {
                        Modules::run('crm/whatsapp/create_message', base64_encode('PENGAJUAN PASTI'), base64_encode($no_wa), base64_encode($var2), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode($var6), base64_encode($var7), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
                        Modules::run('crm/flutter/create_notification', base64_encode('PASTI'),base64_encode($username), base64_encode($var1),base64_encode($token_fcm),base64_encode('TIKET PASTI'), base64_encode($message), base64_encode($tiket_id), base64_encode('pasti_detail'), base64_encode(0), base64_encode(date('Y-m-d')), base64_encode(date('H:i:s')) );
                    }
                }
            }

            $result['tiket_id'] = $tiket_id;
            $result['status']   = 'success';
            $result['msg']      = 'Data tiket berhasil disimpan';
        } else {
            $result['tiket_id'] = null;
            $result['status']   = 'error';
            $result['msg']      = 'Data tiket gagal disimpan';
        }    

        die(json_encode($result));
    }

    public function tiket_klasifikasi_save()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $tiket_id        = $this->input->post('tiket_id');
        $kategori_id     = $this->input->post('kategori_id');
        $kategori_sub_id = $this->input->post('kategori_sub_id');
        $judul           = $this->input->post('judul');
        $deskripsi       = $this->input->post('deskripsi');
        $prioritas_id    = $this->input->post('prioritas_id');
        $approval        = $this->input->post('approval');
        $tags            = $this->input->post('tags');

        $data = array(
            'kategori_id'       => $kategori_id,
            'kategori_sub_id'   => $kategori_sub_id,
            'judul'             => $judul,
            'deskripsi'         => $deskripsi,
            'prioritas_id'      => $prioritas_id,
            'approval'          => $approval,
            'tags'              => $tags,
            'modified_by'       => $this->auth->user_id(),
            'modified_username' => $this->auth->user_name(),
            'modified_on'       => date('Y-m-d H:i:s', time())
        );
        $hasil = $this->pasti_tiket_model->update($tiket_id, $data);        
        if ($hasil) {
            $uploaddir 	= './uploads/lampiran/pasti/';
            $fileStatus = false;

            $config = array(
                'upload_path'   => $uploaddir,
                'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
                'remove_spaces' => FALSE,
                'overwrite'     => TRUE,
            );
            $this->load->library('upload', $config);
            $files = array();
            foreach ($_FILES['files']['error'] as $key => $error) {
                if ($error == UPLOAD_ERR_OK) {
                    $_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
                    $_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
                    $_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
                    $_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
                    $_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
                    $nama_file              = time() . '_' . $_FILES['files']["name"][$key];
                    $size_file              = $_FILES['files']['size'][$key];
                    $ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
                    $files[]                = $nama_file;
                    $config['file_name']    = $nama_file;
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('files[]')) {
                        $upload = $this->upload->data();
                        // Validasi MIME type dan isi file
                        $file_path = $upload['full_path'];
                        $result_file = check_file_content($file_path);
                        if ($result_file['status']) {
                            $fileStatus = true;
                        } else {
                            $fileStatus = false;
                            $error = array('error' => $result_file['error']);
                            unlink($file_path); // Hapus file yang tidak valid
                        }
                        if ($fileStatus) {
                            $data_file = array(
                                "tiket_id"  => $tiket_id,
                                "kode"      => $tiket_id,
                                "kategori"  => 'LAMPIRAN TIKET',
                            );
                            $data_file['file_pendukung']   = $upload['file_name'];
                            $data_file['file_ukuran']      = $size_file;
                            $data_file['file_tipe']        = strtolower($ext_file);
                            $data_file['created_by']       = $this->auth->user_id();
                            $data_file['created_username'] = $this->auth->user_name();
                            $data_file['created_on']       = date('Y-m-d H:i:s', time());
                            $this->pasti_tiket_lampiran_model->insert($data_file);
                        }
                    }
                }
            }

            return true;
        } else {
            return false;
        }    
    }

    public function tiket()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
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

        $pemohon = $this->pasti_layanan_model->get_data_pegawai_by_id($detail->pengaju_id);
        Template::set('pemohon', $pemohon);

        $sla = $this->pasti_tiket_log_model->get_response_time($tiket_id);
        Template::set('sla', $sla);
        
        // Akses Layanan
        $pegawai          = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        $akses_admin      = $this->pasti_layanan_agen_model->get_akses_layanan($detail->layanan_id, $pegawai->id, 1);
        $akses_supervisor = $this->pasti_layanan_agen_model->get_akses_layanan($detail->layanan_id, $pegawai->id, 2);
        $akses_agen       = $this->pasti_layanan_agen_model->get_akses_layanan($detail->layanan_id, $pegawai->id, 3);
        $akses_assignment = $this->pasti_layanan_agen_model->get_akses_assignment($tiket_id, $pegawai->id, 'ASSIGN');
        $akses_approval   = $this->pasti_layanan_agen_model->get_akses_assignment($tiket_id, $pegawai->id, 'APPROVAL');
        Template::set('pegawai', $pegawai);
        Template::set('akses_admin', $akses_admin);
        Template::set('akses_supervisor', $akses_supervisor);
        Template::set('akses_agen', $akses_agen);
        Template::set('akses_assignment', $akses_assignment);
        Template::set('akses_approval', $akses_approval);

        // Rating
        $rating = $this->pasti_tiket_rating_model->get_rating($tiket_id);
        Template::set('rating', $rating);

        $list_prioritas[''] = 'Pilih Prioritas';
        $prioritas = $this->pasti_master_prioritas_model->get_list();
		foreach ($prioritas as $row) { $list_prioritas[$row->id] = $row->nama; }
		Template::set('list_prioritas', $list_prioritas);

        if (!$detail) {
            Template::set_message('Data tiket tidak ditemukan', 'error');
            Template::redirect($this->module_path);
        }
 
        $username                = $pemohon->username;
        $token_fcm              = $pemohon->fcm_token;    

        if ($this->input->post('terima')) {
            $tiket_id = $this->input->post('tiket_id');
			$status   = 2;
			$hasil    = $this->tiket_status_save($status);
			if ($hasil) {
				$this->tiket_log_save(base64_encode($tiket_id), base64_encode('Telah diterima oleh verifikator'), base64_encode($status), base64_encode(null));
				$this->tiket_log_save(base64_encode($tiket_id), base64_encode('Sedang proses klasifikasi pengajuan tiket oleh verifikator'), base64_encode($status), base64_encode(null));
				
                // Kirim WA
                $tiket                  = $this->pasti_tiket_model->get_detail($tiket_id);
                $no_wa         			= $tiket->pengaju_telp;
                $message_template_id    = '';
                $channel_integration_id = '';
                $var1   	   			= 'PASTI ITJEN';
                $var2          		    = $tiket->pengaju_nama;
                $var3   	   			= $tiket->kode_tiket;
                $var4   	   			= $tiket->kategori_sub_nama;
                $var5   	   			= $tiket->access_code;
                $var_header             = null;
                $var_header_url         = null;
                $var_header_filename    = null;
                $var_button             = 0;
                $var_button_action      = null;

                $message = "*".$var1."*";
                $message .= "\n";
                $message .= "\n";
                $message .= "Yth. *".$var2."*,\n\n";
                $message .= "Terima kasih telah mengajukan tiket dengan nomor *".$var3."* terkait *".$var4."*. Pengajuan anda telah kami terima dan akan segera diproses oleh tim terkait.";
                $message .= "\n";
                $message .= "\n";
                $message .= "Untuk mengakses lampiran, Anda diharuskan memasukkan kode PIN berikut:";
                $message .= "\n";
                $message .= "\n";
                $message .= "*".$var5."*";
                $message .= "\n";
                $message .= "\n";
                $message .= "Harap simpan kode ini dengan baik dan jangan dibagikan kepada pihak lain.";
                $message .= "\n";
                $message .= "\n";
                $message .= "Salam,\n";
                $message .= "ITJEN Kementrans";

                $messageFlutter = "*".$var1."*";
                $messageFlutter .= "\n";
                $messageFlutter .= "\n";
                $messageFlutter .= "Yth. *".$var2."*,\n\n";
                $messageFlutter .= "Terima kasih telah mengajukan tiket dengan nomor *".$var3."* terkait *".$var4."*. Pengajuan anda telah kami terima dan akan segera diproses oleh tim terkait.";
                $messageFlutter .= "\n";
                $messageFlutter .= "\n";
                $messageFlutter .= "Salam,\n";
                $messageFlutter .= "ITJEN Kementrans";

                if ($no_wa > 0) {
                    Modules::run('crm/whatsapp/create_message', base64_encode('PENGAJUAN PASTI'), base64_encode($no_wa), base64_encode($var2), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
                    Modules::run('crm/flutter/create_notification', base64_encode('PASTI'),base64_encode($username), base64_encode($var1),base64_encode($token_fcm),base64_encode('TIKET PASTI'), base64_encode($messageFlutter), base64_encode($tiket_id), base64_encode('pasti_detail'), base64_encode(0), base64_encode(date('Y-m-d')), base64_encode(date('H:i:s')) );
                }

				Template::set_message('Tiket telah berhasil diterima', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			} else {
				Template::set_message('Tiket gagal diterima', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			}
        }

        if ($this->input->post('kembalikan')) {
			$tiket_id = $this->input->post('tiket_id');
			$catatan  = $this->input->post('catatan');
			$status   = 3;
			$hasil    = $this->tiket_status_save($status);
			if ($hasil) {
				$this->tiket_log_save(base64_encode($tiket_id), base64_encode('Telah dikembalikan oleh verifikator'), base64_encode($status), base64_encode($catatan));
				
                // Kirim WA
                $tiket                  = $this->pasti_tiket_model->get_detail($tiket_id);
                $no_wa         			= $tiket->pengaju_telp;
                $message_template_id    = '';
                $channel_integration_id = '';
                $var1   	   			= 'PASTI ITJEN';
                $var2          		    = $tiket->pengaju_nama;
                $var3   	   			= $tiket->kode_tiket;
                $var4   	   			= $tiket->kategori_sub_nama;
                $var5   	   			= $catatan;
                $var_header             = null;
                $var_header_url         = null;
                $var_header_filename    = null;
                $var_button             = 0;
                $var_button_action      = null;

                $message = "*".$var1."*";
                $message .= "\n";
                $message .= "\n";
                $message .= "Yth. *".$var2."*,\n\n";
                $message .= "Pengajuan tiket Anda dengan nomor *".$var3."* terkait *".$var4."* telah dikembalikan karena *".$var5."*.";
                $message .= "\n";
                $message .= "\n";
                $message .= "Silakan periksa kembali dan ajukan ulang jika masih diperlukan. Jika ada pertanyaan, jangan ragu untuk menghubungi kami.";
                $message .= "\n";
                $message .= "\n";
                $message .= "Salam,\n";
                $message .= "ITJEN Kementrans";

                if ($no_wa > 0) {
                    Modules::run('crm/whatsapp/create_message', base64_encode('PENGAJUAN PASTI'), base64_encode($no_wa), base64_encode($var2), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
                    Modules::run('crm/flutter/create_notification', base64_encode('PASTI'),base64_encode($username), base64_encode($var1),base64_encode($token_fcm),base64_encode('TIKET PASTI'), base64_encode($message), base64_encode($tiket_id), base64_encode('pasti_detail'), base64_encode(0), base64_encode(date('Y-m-d')), base64_encode(date('H:i:s')) );
                }

				Template::set_message('Tiket pengajuan telah berhasil dikembalikan oleh verifikator', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			} else {
				Template::set_message('Tiket pengajuan gagal dikembalikan oleh verifikator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			}
		}

        if ($this->input->post('ajukan')) {
			$tiket_id = $this->input->post('tiket_id');
            // Cek Sudah Di Assign atau Belum
            $cek      = $this->pasti_layanan_agen_model->get_akses_assignment($tiket_id, 'ALL', 'APPROVAL');
            if ($cek) {
			    $status = 4;
                $hasil  = $this->tiket_status_save($status);
                if ($hasil) {
                    $this->tiket_log_save(base64_encode($tiket_id), base64_encode('Verifikator telah menyelesaikan klasifikasi dan mengajukan tiket kepada business owner untuk persetujuan.'), base64_encode($status), base64_encode($catatan));
                    
                    // Kirim WA
                    $tiket        = $this->pasti_tiket_model->get_detail($tiket_id);
                    $get_approval = $this->pasti_layanan_agen_model->get_akses_business_owner($tiket_id, 'APPROVAL');
                    if ($get_approval && $tiket) {
                        foreach ($get_approval as $row_approval) {
                            $no_wa         			= $row_approval->whatsapp;
                            $message_template_id    = '';
                            $channel_integration_id = '';
                            $var1   	   			= 'PASTI ITJEN';
                            $var2          		    = $row_approval->nama_pegawai;
                            $var3   	   			= $tiket->kode_tiket;
                            $var4   	   			= $tiket->pengaju_nama;
                            $var5   	   			= $tiket->judul;
                            $var6   	   			= $tiket->prioritas_nama;
                            $var7   	   			= 'persetujuan';
                            $var_header             = null;
                            $var_header_url         = null;
                            $var_header_filename    = null;
                            $var_button             = 1;
                            $var_button_action      = 'api/pasti/tiket/'.base64_encode($tiket_id).'/'.base64_encode($row_approval->users_id);

                            $message = "*".$var1."*";
                            $message .= "\n";
                            $message .= "\n";
                            $message .= "Yth. *".$var2."*,\n\n";
                            $message .= "Berikut kami sampaikan pengajuan tiket dengan nomor *".$var3."* beserta rincian berikut :\n";
                            $message .= "\n";
                            $message .= "Pemohon : *".$var4."*\n";
                            $message .= "Judul : *".$var5."*\n";
                            $message .= "Prioritas : *".$var6."*\n";
                            $message .= "\n";
                            $message .= "Dimohon untuk segera memberikan ".$var7." melalui tautan dibawah ini.\n";
                            $message .= "\n";
                            $message .= "Terima kasih,\n";
                            $message .= "ITJEN Kementrans";

                            if ($no_wa > 0) {
                                Modules::run('crm/whatsapp/create_message', base64_encode('PENGAJUAN PASTI'), base64_encode($no_wa), base64_encode($var2), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode($var6), base64_encode($var7), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
                                Modules::run('crm/flutter/create_notification', base64_encode('PASTI'),base64_encode($username), base64_encode($var1),base64_encode($token_fcm),base64_encode('TIKET PASTI'), base64_encode($message), base64_encode($tiket_id), base64_encode('pasti_detail'), base64_encode(0), base64_encode(date('Y-m-d')), base64_encode(date('H:i:s')) );
                            }
                        }
                    }

                    Template::set_message('Tiket pengajuan telah berhasil diajukan oleh verifikator', 'success');
                    Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
                } else {
                    Template::set_message('Tiket pengajuan tagal diajukan oleh verifikator', 'error');
                    Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
                }
            } else {
                Template::set_message('Tiket belum dilakukan assignment business owner', 'error');
                Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
            }
		}

        if ($this->input->post('setujui')) {
            $tiket_id     = $this->input->post('tiket_id');
            $prioritas_id = $this->input->post('prioritas_id');
			$status       = 5;
			$hasil        = $this->tiket_status_save($status);
			if ($hasil) {

                // Update Prioritas
                $data_tiket = array(
                    'prioritas_id'      => $prioritas_id,
                    'modified_by'       => $this->auth->user_id(),
                    'modified_username' => $this->auth->user_name(),
                    'modified_on'       => date('Y-m-d H:i:s', time())
                );
                $this->db->where("id", $tiket_id);
                $this->db->update("z_pasti_tiket", $data_tiket);

				$this->tiket_log_save(base64_encode($tiket_id), base64_encode('Business owner telah menyetujui tiket. Tiket akan segera diteruskan ke tahap pengerjaan.'), base64_encode($status), base64_encode(null));
				
				Template::set_message('Tiket telah berhasil disetujui', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			} else {
				Template::set_message('Tiket gagal disetujui', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			}
        }

        if ($this->input->post('tolak')) {
			$tiket_id = $this->input->post('tiket_id');
			$catatan  = $this->input->post('catatan');
			$status   = 6;
			$hasil    = $this->tiket_status_save($status);
			if ($hasil) {
				$this->tiket_log_save(base64_encode($tiket_id), base64_encode('Telah ditolak oleh business owner'), base64_encode($status), base64_encode($catatan));
				
				Template::set_message('Tiket pengajuan telah berhasil ditolak oleh business owner', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			} else {
				Template::set_message('Tiket pengajuan gagal ditolak oleh business owner', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			}
		}

        if ($this->input->post('proses_pengerjaan')) {
            $tiket_id     = $this->input->post('tiket_id');
            // Cek Sudah Di Assign atau Belum
            $cek          = $this->pasti_layanan_agen_model->get_akses_assignment($tiket_id, 'ALL', 'ASSIGN');
            if ($cek) {
                $status = 7;
                $hasil  = $this->tiket_status_save($status);
                if ($hasil) {
                    $this->tiket_log_save(base64_encode($tiket_id), base64_encode('Saat ini tiket sedang dalam tahap pengerjaan dan akan segera diselesaikan.'), base64_encode($status), base64_encode(null));
                    
                    // Kirim WA
                    $tiket = $this->pasti_tiket_model->get_detail($tiket_id);
                    if ($tiket) {
                        $no_wa         			= $tiket->pengaju_telp;
                        $message_template_id    = '';
                        $channel_integration_id = '';
                        $var1   	   			= 'PASTI ITJEN';
                        $var2          		    = $tiket->pengaju_nama;
                        $var3   	   			= $tiket->kode_tiket;
                        $var4   	   			= 'sedang dalam pengerjaan';
                        $var5   	   			= 'pantau progres tiket Anda';
                        $var_header             = null;
                        $var_header_url         = null;
                        $var_header_filename    = null;
                        $var_button             = 1;
                        $var_button_action      = 'api/pasti/tiket_pantau/'.base64_encode($tiket_id);

                        $message = "*".$var1."*";
                        $message .= "\n";
                        $message .= "\n";
                        $message .= "Yth. *".$var2."*,\n\n";
                        $message .= "Tiket dengan nomor *".$var3."* ".$var4.". Silakan ".$var5." melalui tautan dibawah ini.\n";
                        $message .= "\n";
                        $message .= "Terima kasih,\n";
                        $message .= "ITJEN Kementrans";

                        if ($no_wa > 0) {
                            Modules::run('crm/whatsapp/create_message', base64_encode('PENGERJAAN PASTI'), base64_encode($no_wa), base64_encode($var2), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
                            Modules::run('crm/flutter/create_notification', base64_encode('PASTI'),base64_encode($username), base64_encode($var1),base64_encode($token_fcm),base64_encode('TIKET PASTI'), base64_encode($message), base64_encode($tiket_id), base64_encode('pasti_detail'), base64_encode(0), base64_encode(date('Y-m-d')), base64_encode(date('H:i:s')) );
                        }
                    }

                    Template::set_message('Tiket telah berhasil diproses', 'success');
                    Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
                } else {
                    Template::set_message('Tiket gagal diproses', 'error');
                    Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
                }
            } else {
                Template::set_message('Tiket belum dilakukan assignment', 'error');
                Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
            }
        }

        if ($this->input->post('reviu')) {
            $tiket_id     = $this->input->post('tiket_id');
            $status       = 9;
            $hasil        = $this->tiket_status_save($status);
            if ($hasil) {
                $this->tiket_log_save(base64_encode($tiket_id), base64_encode('Tiket sedang dalam tahap reviu oleh Business Owner.'), base64_encode($status), base64_encode(null));
                
                Template::set_message('Tiket telah berhasil diajukan reviu Business Owner', 'success');
                Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
            } else {
                Template::set_message('Tiket gagal diajukan reviu Business Owner', 'error');
                Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
            }
        }

        if ($this->input->post('selesai')) {
            $tiket_id     = $this->input->post('tiket_id');
            $status       = 10;
            $hasil        = $this->tiket_status_save($status);
            if ($hasil) {
                $this->tiket_log_save(base64_encode($tiket_id), base64_encode('Tiket telah selesai diproses.'), base64_encode($status), base64_encode(null));
                
                // Kirim WA
                $tiket = $this->pasti_tiket_model->get_detail($tiket_id);
                if ($tiket) {
                    $no_wa         			= $tiket->pengaju_telp;
                    $message_template_id    = '';
                    $channel_integration_id = '';
                    $var1   	   			= 'PASTI ITJEN';
                    $var2          		    = $tiket->pengaju_nama;
                    $var3   	   			= $tiket->kode_tiket;
                    $var4   	   			= 'telah selesai';
                    $var5   	   			= 'berikan rating untuk tiket Anda guna meningkatkan layanan kami';
                    $var_header             = null;
                    $var_header_url         = null;
                    $var_header_filename    = null;
                    $var_button             = 1;
                    if ($tiket->users_id == '' || $tiket->users_id == '0') {
                        $var_button_action      = 'api/pasti/tiket_rating/'.base64_encode($tiket_id);
                    } else {
                        if ($tiket->eksternal == '0') {
                            $var_button_action      = 'api/pasti/tiket_rating/'.base64_encode($tiket_id).'/'.base64_encode($tiket->users_id);
                        } else {
                            $var_button_action      = 'api/pasti/tiket_rating/'.base64_encode($tiket_id);
                        }
                    }

                    $message = "*".$var1."*";
                    $message .= "\n";
                    $message .= "\n";
                    $message .= "Yth. *".$var2."*,\n\n";
                    $message .= "Tiket dengan nomor *".$var3."* ".$var4.". Silakan ".$var5." melalui tautan dibawah ini.\n";
                    $message .= "\n";
                    $message .= "Terima kasih,\n";
                    $message .= "ITJEN Kementrans";

                    if ($no_wa > 0) {
                        Modules::run('crm/whatsapp/create_message', base64_encode('PENYELESAIAN PASTI'), base64_encode($no_wa), base64_encode($var2), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
                        Modules::run('crm/flutter/create_notification', base64_encode('PASTI'),base64_encode($username), base64_encode($var1),base64_encode($token_fcm),base64_encode('TIKET PASTI'), base64_encode($message), base64_encode($tiket_id), base64_encode('pasti_detail'), base64_encode(0), base64_encode(date('Y-m-d')), base64_encode(date('H:i:s')) );
                    }
                }

                Template::set_message('Tiket telah berhasil diselesaikan', 'success');
                Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
            } else {
                Template::set_message('Tiket gagal diselesaikan', 'error');
                Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
            }
        }

        Template::set('tiket_id', $tiket_id);
        Template::set('toolbar_title', 'Rincian Tiket PASTI - '.$detail->kode_tiket);
        Template::render();
    }

    public function tiket_komentar()
    {
        $this->auth->restrict('Pasti.Pasti.Index');
        $tiket_id = base64_decode($this->uri->segment(4));

        $result = $this->pasti_tiket_komentar_model->get_list($tiket_id);
        Template::set('result', $result);

        $pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        Template::set('pegawai', $pegawai);

        Template::set('tiket_id', $tiket_id);
        Template::render();
    }

    public function tiket_log()
    {
        $this->auth->restrict('Pasti.Pasti.Index');
        $tiket_id = base64_decode($this->uri->segment(4));

        $result = $this->pasti_tiket_log_model->get_list($tiket_id);
        Template::set('result', $result);

        Template::set('tiket_id', $tiket_id);
        Template::render();
    }

    public function tiket_tags()
    {
        $this->auth->restrict('Pasti.Pasti.Index');
        $tiket_id = base64_decode($this->uri->segment(4));

        $result = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('result', $result);

        Template::set('tiket_id', $tiket_id);
        Template::render();
    }

    public function tiket_tags_form()
    {
        $this->auth->restrict('Pasti.Pasti.Index');
		$tiket_id = $this->input->post('tiket_id');

        $detail = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('detail', $detail);

        $list_tags = $this->pasti_tiket_model->get_list_tags(); 
		Template::set('list_tags', $list_tags);

        Template::set('tiket_id', $tiket_id);
        Template::set('toolbar_title', 'Tags Tiket PASTI - '.$detail->kode_tiket);
        Template::render();
    }

    public function tiket_tags_save()
    {
        $this->auth->restrict('Pasti.Pasti.Index');
        $tiket_id = $this->input->post('tiket_id');
        $tags     = $this->input->post('tags');

        $data = array(
            'tags'              => $tags,
            'modified_by'       => $this->auth->user_id(),
            'modified_username' => $this->auth->user_name(),
            'modified_on'       => date('Y-m-d H:i:s', time())
        );
        $hasil = $this->pasti_tiket_model->update($tiket_id, $data);        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data tags berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data tags gagal disimpan';
        } 

        die(json_encode($result));
    }

    public function tiket_komentar_save()
    {
        $this->auth->restrict('Pasti.Pasti.Index');
        $tiket_id = $this->input->post('tiket_id');
        $pesan    = $this->input->post('pesan');
        $pegawai  = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());

        $data = array(
            'tiket_id'         => $tiket_id,
            'pegawai_id'       => $pegawai->id,
            'pesan'            => $pesan,
            "created_by"       => $this->auth->user_id(),
            "created_username" => $this->auth->user_name(),
            "created_on"       => date('Y-m-d H:i:s')
        );

        $hasil = $this->pasti_tiket_komentar_model->insert($data);
        if ($hasil) {
            $uploaddir 	= './uploads/lampiran/pasti/';
            $fileStatus = false;

            $config = array(
                'upload_path'   => $uploaddir,
                'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
                'remove_spaces' => FALSE,
                'overwrite'     => TRUE,
            );
            $this->load->library('upload', $config);
            $files = array();
            foreach ($_FILES['files']['error'] as $key => $error) {
                if ($error == UPLOAD_ERR_OK) {
                    $_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
                    $_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
                    $_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
                    $_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
                    $_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
                    $nama_file              = time() . '_' . $_FILES['files']["name"][$key];
                    $size_file              = $_FILES['files']['size'][$key];
                    $ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
                    $files[]                = $nama_file;
                    $config['file_name']    = $nama_file;
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('files[]')) {
                        $upload = $this->upload->data();
                        // Validasi MIME type dan isi file
                        $file_path = $upload['full_path'];
                        $result_file = check_file_content($file_path);
                        if ($result_file['status']) {
                            $fileStatus = true;
                        } else {
                            $fileStatus = false;
                            $error = array('error' => $result_file['error']);
                            unlink($file_path); // Hapus file yang tidak valid
                        }
                        if ($fileStatus) {
                            $data_file = array(
                                "tiket_id"  => $tiket_id,
                                "kode"      => $hasil,
                                "kategori"  => 'LAMPIRAN KOMENTAR',
                            );
                            $data_file['file_pendukung']   = $upload['file_name'];
                            $data_file['file_ukuran']      = $size_file;
                            $data_file['file_tipe']        = strtolower($ext_file);
                            $data_file['created_by']       = $this->auth->user_id();
                            $data_file['created_username'] = $this->auth->user_name();
                            $data_file['created_on']       = date('Y-m-d H:i:s', time());
                            $this->pasti_tiket_lampiran_model->insert($data_file);
                        }
                    }
                }
            }

            $result['status'] = 'success';
            $result['msg']    = 'Data komentar berhasil dikirim';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data komentar gagal dikirim';
        }

        die(json_encode($result));
    }

    public function tiket_log_save($tiket_id, $keterangan, $status, $catatan)
	{
		$this->auth->restrict('Pasti.Pasti.Index');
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

    public function tiket_status_save($status)
	{
		$this->auth->restrict('Pasti.Pasti.Index');
		$tiket_id = $this->input->post('tiket_id');
		$data = array(
			'status'            => $status,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
        if ($status == 10) {
            $data['tanggal_selesai'] = date('Y-m-d H:i:s', time());
        }
		$this->db->where("id", $tiket_id);
        $hasil = $this->pasti_tiket_model->update($tiket_id, $data);
		if ($hasil) {
			return true;
		} else {
			return false;
		}
	}

    public function tiket_assignment()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $tiket_id = base64_decode($this->uri->segment(4));

        $detail = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('detail', $detail);

        $result_approval = $this->pasti_tiket_assignment_model->get_list($tiket_id,'APPROVAL');
        Template::set('result_approval', $result_approval);

        $result_assign = $this->pasti_tiket_assignment_model->get_list($tiket_id,'ASSIGN');
        Template::set('result_assign', $result_assign);

        // Akses Layanan
        $pegawai          = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        $akses_admin      = $this->pasti_layanan_agen_model->get_akses_layanan($detail->layanan_id, $pegawai->id, 1);
        $akses_supervisor = $this->pasti_layanan_agen_model->get_akses_layanan($detail->layanan_id, $pegawai->id, 2);
        $akses_agen       = $this->pasti_layanan_agen_model->get_akses_layanan($detail->layanan_id, $pegawai->id, 3);
        $akses_assignment = $this->pasti_layanan_agen_model->get_akses_assignment($tiket_id, $pegawai->id, 'ASSIGN');
        $akses_approval   = $this->pasti_layanan_agen_model->get_akses_assignment($tiket_id, $pegawai->id, 'APPROVAL');
        Template::set('pegawai', $pegawai);
        Template::set('akses_admin', $akses_admin);
        Template::set('akses_supervisor', $akses_supervisor);
        Template::set('akses_agen', $akses_agen);
        Template::set('akses_assignment', $akses_assignment);
        Template::set('akses_approval', $akses_approval);

        Template::set('tiket_id', $tiket_id);
        Template::set('toolbar_title', 'Daftar Tiket Assignment');
        Template::render();
    }

    public function tiket_assignment_form()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
		$id       = $this->input->post('id');
		$tiket_id = $this->input->post('tiket_id');

        $tiket = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('tiket', $tiket);

        $detail = $this->pasti_tiket_assignment_model->get_detail($id);
        Template::set('detail', $detail);

        $pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        Template::set('pegawai', $pegawai);

        if ($detail->kategori == 'APPROVAL') {
            $list_pegawai[''] = 'Pilih Pegawai';
            $query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
            foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
            Template::set('list_pegawai', $list_pegawai);
        } else if ($detail->kategori == 'ASSIGN') {
            $list_pegawai[''] = 'Pilih Pegawai';
            $agen = $this->pasti_layanan_agen_model->get_list($tiket->layanan_id);
            foreach ($agen as $row) { $list_pegawai[$row->pegawai_id] = $row->nama_pegawai; }
            Template::set('list_pegawai', $list_pegawai);
        } else {
            $list_pegawai[''] = 'Pilih Pegawai';
            $query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
            foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
            Template::set('list_pegawai', $list_pegawai);
        }

        $list_role = array(
            ''  => 'Pilih Role',
            'APPROVAL' => 'BUSINESS OWNER',
            'ASSIGN'   => 'ASSIGN',
        );
        Template::set('list_role', $list_role);
        
        Template::set('id', $id);
        Template::set('tiket_id', $tiket_id);
        Template::set('layanan_id', $tiket->layanan_id);
        Template::set('toolbar_title', 'Kelola Assigment Tiket PASTI');
		Template::render();
    }

    public function tiket_assignment_save()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $id          = $this->input->post('id');
        $tiket_id    = $this->input->post('tiket_id');
        $kategori    = $this->input->post('kategori');
        $assign_from = $this->input->post('assign_from');
        $assign_to   = $this->input->post('assign_to');

        $data = array(
            'tiket_id'    => $tiket_id,
            'kategori'    => $kategori,
            'assign_from' => $assign_from,
            'assign_to'   => $assign_to,
        );

        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_tiket_assignment_model->update($id, $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_tiket_assignment_model->insert($data);
        }

        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data assignment berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data assignment gagal disimpan';
        }

        die(json_encode($result));
    }

    public function tiket_assignment_self()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $tiket_id    = $this->input->post('tiket_id');
        $kategori    = $this->input->post('kategori');
        $assign_from = $this->input->post('assign_from');
        $assign_to   = $this->input->post('assign_to');

        $data = array(
            'tiket_id'    => $tiket_id,
            'kategori'    => $kategori,
            'assign_from' => $assign_from,
            'assign_to'   => $assign_to,
        );

        $data['created_by']       = $this->auth->user_id();
        $data['created_username'] = $this->auth->user_name();
        $data['created_on']       = date('Y-m-d H:i:s', time());
        $hasil = $this->pasti_tiket_assignment_model->insert($data);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data assignment berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data assignment gagal disimpan';
        }

        die(json_encode($result));
    }

    public function tiket_assignment_delete() 
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $id    = $this->input->post('id');
        $hasil = $this->pasti_tiket_assignment_model->soft_delete($id);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data assignment berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data assignment gagal dihapus';
        }

        die(json_encode($result));
    }

    public function get_pegawai_agen()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $kategori   = $this->input->post('kategori');
        $layanan_id = $this->input->post('layanan_id');
        
        $html       = '<option value="">Pilih Pegawai</option>';
        if ($kategori == 'APPROVAL') {
		    $pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
            foreach ($pegawai as $row) {
                $html .= '<option value="' . $row->id . '">' . $row->nama . '</option>';
            }
        } else {
            $pegawai = $this->pasti_layanan_agen_model->get_list($layanan_id);
            foreach ($pegawai as $row) {
                if ($row->role == 1) {
                    $role = 'Admin';
                } else if ($row->role == 2) {
                    $role = 'Supervisor';
                } else {
                    $role = 'Agent';
                }
                $html .= '<option value="' . $row->pegawai_id . '">' . $row->nama_pegawai . ' - ' . $role . '</option>';
            }
        }

        echo $html;
    }

    public function tiket_hold_form()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
		$tiket_id = $this->input->post('tiket_id');

        $detail = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('detail', $detail);

        if ($this->input->post('pending')) {
			$tiket_id = $this->input->post('tiket_id');
			$status   = 8;
			$hasil    = $this->tiket_status_save($status);
			if ($hasil) {
                $this->tiket_pending_save();
				$this->tiket_log_save(base64_encode($tiket_id), base64_encode('Tiket mengalami penundaan hingga ada keputusan lebih lanjut.'), base64_encode($status), base64_encode(null));
				
				Template::set_message('Tiket pengajuan telah berhasil ditunda', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			} else {
				Template::set_message('Tiket pengajuan gagal ditunda', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			}
		}

        Template::set('tiket_id', $tiket_id);
        Template::set('toolbar_title', 'Alasan Pengajuan Tiket Ditunda');
		Template::render();
    }

    public function tiket_close_form()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
		$tiket_id = $this->input->post('tiket_id');

        $detail = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('detail', $detail);

        $lampiran = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN TIKET');
        Template::set('lampiran', $lampiran);

        $pemohon = $this->pasti_layanan_model->get_data_pegawai_by_id($detail->pengaju_id);
        Template::set('pemohon', $pemohon);
        $username = $pemohon->username;
        $fcm_token = $pemohon->fcm_token;
        if ($this->input->post('close')) {
			$tiket_id = $this->input->post('tiket_id');
			$status   = 10;
			$hasil    = $this->tiket_status_save($status);
			if ($hasil) {
                $this->tiket_close_save();
				$this->tiket_log_save(base64_encode($tiket_id), base64_encode('Tiket telah selesai diproses.'), base64_encode($status), base64_encode(null));
				
                // Kirim WA
                $tiket = $this->pasti_tiket_model->get_detail($tiket_id);
                if ($tiket) {
                    $no_wa         			= $tiket->pengaju_telp;
                    $message_template_id    = '';
                    $channel_integration_id = '';
                    $var1   	   			= 'PASTI ITJEN';
                    $var2          		    = $tiket->pengaju_nama;
                    $var3   	   			= $tiket->kode_tiket;
                    $var4   	   			= 'telah selesai';
                    $var5   	   			= 'berikan rating untuk tiket Anda guna meningkatkan layanan kami';
                    $var_header             = null;
                    $var_header_url         = null;
                    $var_header_filename    = null;
                    $var_button             = 1;
                    if ($tiket->users_id == '' || $tiket->users_id == '0') {
                        $var_button_action      = 'api/pasti/tiket_rating/'.base64_encode($tiket_id);
                    } else {
                        if ($tiket->eksternal == '0') {
                            $var_button_action      = 'api/pasti/tiket_rating/'.base64_encode($tiket_id).'/'.base64_encode($tiket->users_id);
                        } else {
                            $var_button_action      = 'api/pasti/tiket_rating/'.base64_encode($tiket_id);
                        }
                    }

                    $message = "*".$var1."*";
                    $message .= "\n";
                    $message .= "\n";
                    $message .= "Yth. *".$var2."*,\n\n";
                    $message .= "Tiket dengan nomor *".$var3."* ".$var4.". Silakan ".$var5." melalui tautan dibawah ini.\n";
                    $message .= "\n";
                    $message .= "Terima kasih,\n";
                    $message .= "ITJEN Kementrans";

                    if ($no_wa > 0) {
                        Modules::run('crm/whatsapp/create_message', base64_encode('PENYELESAIAN PASTI'), base64_encode($no_wa), base64_encode($var2), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
                        Modules::run('crm/flutter/create_notification', base64_encode('PASTI'),base64_encode($username), base64_encode($var1),base64_encode($fcm_token),base64_encode('TIKET PASTI'), base64_encode($message), base64_encode($tiket_id), base64_encode('pasti_detail'), base64_encode(0), base64_encode(date('Y-m-d')), base64_encode(date('H:i:s')) );
                    }
                }
                
				Template::set_message('Tiket pengajuan telah berhasil diselesaikan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			} else {
				Template::set_message('Tiket pengajuan gagal diselesaikan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
			}
		}

        Template::set('tiket_id', $tiket_id);
        Template::set('toolbar_title', 'Proses Penyelesaian Tiket');
		Template::render();
    }

    public function tiket_reviu_form()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
		$tiket_id = $this->input->post('tiket_id');

        $detail = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('detail', $detail);

        $lampiran = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN TIKET');
        Template::set('lampiran', $lampiran);

        if ($this->input->post('close')) {
			$tiket_id = $this->input->post('tiket_id');
			$status   = 9;
			$hasil    = $this->tiket_status_save($status);
            if ($hasil) {
                $this->tiket_close_save();
                $this->tiket_log_save(base64_encode($tiket_id), base64_encode('Tiket sedang dalam tahap reviu oleh Business Owner.'), base64_encode($status), base64_encode(null));
                
                // Kirim WA
                $tiket        = $this->pasti_tiket_model->get_detail($tiket_id);
                $get_approval = $this->pasti_layanan_agen_model->get_akses_business_owner($tiket_id, 'APPROVAL');
                if ($get_approval && $tiket) {
                    foreach ($get_approval as $row_approval) {
                        $no_wa         			= $row_approval->whatsapp;
                        $message_template_id    = '';
                        $channel_integration_id = '';
                        $var1   	   			= 'PASTI ITJEN';
                        $var2          		    = $row_approval->nama_pegawai;
                        $var3   	   			= $tiket->kode_tiket;
                        $var4   	   			= $tiket->pengaju_nama;
                        $var5   	   			= $tiket->judul;
                        $var6   	   			= $tiket->prioritas_nama;
                        $var7   	   			= 'reviu';
                        $var_header             = null;
                        $var_header_url         = null;
                        $var_header_filename    = null;
                        $var_button             = 1;
                        $var_button_action      = 'api/pasti/tiket/'.base64_encode($tiket_id).'/'.base64_encode($row_approval->users_id);

                        $message = "*".$var1."*";
                        $message .= "\n";
                        $message .= "\n";
                        $message .= "Yth. *".$var2."*,\n\n";
                        $message .= "Berikut kami sampaikan pengajuan tiket dengan nomor *".$var3."* beserta rincian berikut :\n";
                        $message .= "\n";
                        $message .= "Pemohon : *".$var4."*\n";
                        $message .= "Judul : *".$var5."*\n";
                        $message .= "Prioritas : *".$var6."*\n";
                        $message .= "\n";
                        $message .= "Dimohon untuk segera memberikan ".$var7." melalui tautan dibawah ini.\n";
                        $message .= "\n";
                        $message .= "Terima kasih,\n";
                        $message .= "ITJEN Kementrans";

                        if ($no_wa > 0) {
                            Modules::run('crm/whatsapp/create_message', base64_encode('REVIU PASTI'), base64_encode($no_wa), base64_encode($var2), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode($var6), base64_encode($var7), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
                            Modules::run('crm/flutter/create_notification', base64_encode('PASTI'),base64_encode($row_approval->username), base64_encode($var1),base64_encode($row_approval->fcm_token),base64_encode('TIKET PASTI'), base64_encode($message), base64_encode($tiket_id), base64_encode('pasti_detail'), base64_encode(0), base64_encode(date('Y-m-d')), base64_encode(date('H:i:s')) );
                        }
                    }
                }

                Template::set_message('Tiket telah berhasil diajukan reviu Business Owner', 'success');
                Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
            } else {
                Template::set_message('Tiket gagal diajukan reviu Business Owner', 'error');
                Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
            }
		}

        Template::set('tiket_id', $tiket_id);
        Template::set_view('transaksi/tiket_close_form');
        Template::set('toolbar_title', 'Ajukan Reviu Ke Business Owner');
		Template::render();
    }

    public function tiket_pending_save()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
		$tiket_id          = $this->input->post('tiket_id');
		$deskripsi_pending = $this->input->post('deskripsi_pending');
		$data = array(
			'deskripsi_pending' => $deskripsi_pending,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $tiket_id);
        $hasil = $this->pasti_tiket_model->update($tiket_id, $data);
		if ($hasil) {
            $uploaddir 	= './uploads/lampiran/pasti/';
            $fileStatus = false;

            $config = array(
                'upload_path'   => $uploaddir,
                'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
                'remove_spaces' => FALSE,
                'overwrite'     => TRUE,
            );
            $this->load->library('upload', $config);
            $files = array();
            foreach ($_FILES['files']['error'] as $key => $error) {
                if ($error == UPLOAD_ERR_OK) {
                    $_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
                    $_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
                    $_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
                    $_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
                    $_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
                    $nama_file              = time() . '_' . $_FILES['files']["name"][$key];
                    $size_file              = $_FILES['files']['size'][$key];
                    $ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
                    $files[]                = $nama_file;
                    $config['file_name']    = $nama_file;
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('files[]')) {
                        $upload = $this->upload->data();
                        // Validasi MIME type dan isi file
                        $file_path = $upload['full_path'];
                        $result_file = check_file_content($file_path);
                        if ($result_file['status']) {
                            $fileStatus = true;
                        } else {
                            $fileStatus = false;
                            $error = array('error' => $result_file['error']);
                            unlink($file_path); // Hapus file yang tidak valid
                        }
                        if ($fileStatus) {
                            $data_file = array(
                                "tiket_id"  => $tiket_id,
                                "kode"      => $tiket_id,
                                "kategori"  => 'LAMPIRAN PENDING',
                            );
                            $data_file['file_pendukung']   = $upload['file_name'];
                            $data_file['file_ukuran']      = $size_file;
                            $data_file['file_tipe']        = strtolower($ext_file);
                            $data_file['created_by']       = $this->auth->user_id();
                            $data_file['created_username'] = $this->auth->user_name();
                            $data_file['created_on']       = date('Y-m-d H:i:s', time());
                            $this->pasti_tiket_lampiran_model->insert($data_file);
                        }
                    }
                }
            }

			return true;
		} else {
			return false;
		}
    }

    public function tiket_close_save()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
		$tiket_id          = $this->input->post('tiket_id');
		$deskripsi_selesai = $this->input->post('deskripsi_selesai');
		$data = array(
			'deskripsi_selesai' => $deskripsi_selesai,
            'tanggal_selesai'   => date('Y-m-d H:i:s', time()),
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $tiket_id);
        $hasil = $this->pasti_tiket_model->update($tiket_id, $data);
		if ($hasil) {
            $uploaddir 	= './uploads/lampiran/pasti/';
            $fileStatus = false;

            $config = array(
                'upload_path'   => $uploaddir,
                'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
                'remove_spaces' => FALSE,
                'overwrite'     => TRUE,
            );
            $this->load->library('upload', $config);
            $files = array();
            foreach ($_FILES['files']['error'] as $key => $error) {
                if ($error == UPLOAD_ERR_OK) {
                    $_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
                    $_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
                    $_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
                    $_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
                    $_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
                    $nama_file              = time() . '_' . $_FILES['files']["name"][$key];
                    $size_file              = $_FILES['files']['size'][$key];
                    $ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
                    $files[]                = $nama_file;
                    $config['file_name']    = $nama_file;
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('files[]')) {
                        $upload = $this->upload->data();
                        // Validasi MIME type dan isi file
                        $file_path = $upload['full_path'];
                        $result_file = check_file_content($file_path);
                        if ($result_file['status']) {
                            $fileStatus = true;
                        } else {
                            $fileStatus = false;
                            $error = array('error' => $result_file['error']);
                            unlink($file_path); // Hapus file yang tidak valid
                        }
                        if ($fileStatus) {
                            $data_file = array(
                                "tiket_id"  => $tiket_id,
                                "kode"      => $tiket_id,
                                "kategori"  => 'LAMPIRAN SELESAI',
                            );
                            $data_file['file_pendukung']   = $upload['file_name'];
                            $data_file['file_ukuran']      = $size_file;
                            $data_file['file_tipe']        = strtolower($ext_file);
                            $data_file['created_by']       = $this->auth->user_id();
                            $data_file['created_username'] = $this->auth->user_name();
                            $data_file['created_on']       = date('Y-m-d H:i:s', time());
                            $this->pasti_tiket_lampiran_model->insert($data_file);
                        }
                    }
                }
            }

			return true;
		} else {
			return false;
		}
    }

    public function tiket_rating_form()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
		$tiket_id   = $this->input->post('tiket_id');
		$pengaju_id = $this->input->post('pengaju_id');

        $detail = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('detail', $detail);

        $lampiran = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN TIKET');
        Template::set('lampiran', $lampiran);

        $lampiran_pending = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN PENDING');
        Template::set('lampiran_pending', $lampiran_pending);

        $lampiran_selesai = $this->pasti_tiket_lampiran_model->get_list($tiket_id, 'ALL', 'LAMPIRAN SELESAI');
        Template::set('lampiran_selesai', $lampiran_selesai);

        Template::set('tiket_id', $tiket_id);
        Template::set('pengaju_id', $pengaju_id);
        Template::set('toolbar_title', 'Rating Tiket <b>#'.$detail->kode_tiket.'</b>');
        Template::render();
    }

    public function tiket_rating_save()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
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
                    Modules::run('crm/flutter/create_notification', base64_encode('PASTI'),base64_encode($tiket->pengaju_username), base64_encode($var1),base64_encode($tiket->pengaju_fcm_token),base64_encode('TIKET PASTI'), base64_encode($message), base64_encode($tiket_id), base64_encode('pasti_detail'), base64_encode(0), base64_encode(date('Y-m-d')), base64_encode(date('H:i:s')) );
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

    public function tiket_klasifikasi_form() 
	{
		$this->auth->restrict('Pasti.Pasti.Index');
        $tiket_id = $this->input->post('tiket_id');

        $detail   = $this->pasti_tiket_model->get_detail($tiket_id);
        Template::set('detail', $detail);

        $list_kategori[''] = 'Pilih Kategori';
        $kategori = $this->pasti_master_kategori_model->get_list($detail->layanan_id);
        foreach ($kategori as $row) { $list_kategori[$row->id] = $row->nama; }
        Template::set('list_kategori', $list_kategori);

        $list_kategori_sub[''] = 'Pilih Sub Kategori';
        $kategori_sub = $this->pasti_master_kategori_sub_model->get_list($detail->kategori_id);
        foreach ($kategori_sub as $row) { $list_kategori_sub[$row->id] = $row->nama; }
        Template::set('list_kategori_sub', $list_kategori_sub);

        $list_prioritas[''] = 'Pilih Prioritas';
        $prioritas = $this->pasti_master_prioritas_model->get_list();
		foreach ($prioritas as $row) { $list_prioritas[$row->id] = $row->nama; }
		Template::set('list_prioritas', $list_prioritas);

        $list_tags = $this->pasti_tiket_model->get_list_tags(); 
		Template::set('list_tags', $list_tags);

        $list_approval = array(
            ''  => 'Pilih',
            '1' => 'Ya',
            '0' => 'Tidak',
        );
        Template::set('list_approval', $list_approval);

        if ($this->input->post('submit')) {
            $tiket_id = $this->input->post('tiket_id');
            $hasil    = $this->tiket_klasifikasi_save();
            if ($hasil) {
                Template::set_message('Tiket telah berhasil disesuaikan', 'success');
                Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
            } else {
                Template::set_message('Tiket gagal disesuaikan', 'error');
                Template::redirect($this->module_path.$this->controller_path.'/tiket/'.base64_encode($tiket_id));
            }
        }

        Template::set('tiket_id', $tiket_id);
        Template::set('toolbar_title', 'Klasifikasi Tiket');
		Template::render();
	}

    public function generateSessionPin() {
        $digits = '123456789';
        $pin = '';
    
        for ($i = 0; $i < 6; $i++) {
            $pin .= $digits[rand(0, strlen($digits) - 1)];
        }
    
        return $pin;
    }

    public function get_data_pegawai()
	{
		$this->auth->restrict('Pasti.Pasti.Index');

		$pegawai_id = $this->input->post('pegawai_id');

		$this->db->select("a.*, b.nama as satker", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $pegawai_id);
		$data = $this->db->get()->row();
		if ($data) {
			$result['status'] = 'success';
			$result['result'] = $data;
		} else {
			$result['status'] = 'error';
			$result['result'] = null;
		}
		die(json_encode($result));
	}

    public function get_tags_suggestions()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $search = $this->input->get('search', true);
        $query = $this->db->select('tags')
                        ->from('z_pasti_tiket')
                        ->where('tags IS NOT NULL', null, false)
                        ->get();

        $result = [];
        foreach ($query->result() as $row) {
            $tags = json_decode($row->tags, true);
            if (is_array($tags)) {
                foreach ($tags as $tag) {
                    if (isset($tag['value']) && stripos($tag['value'], $search) !== false) {
                        $result[] = $tag['value'];
                    }
                }
            }
        }

        // Buat unik dan maksimal 20
        $result = array_values(array_unique($result));
        $result = array_map(function($val) {
            return ['value' => $val];
        }, $result);
        $result = array_slice($result, 0, 20);

		die(json_encode($result));
    }
}