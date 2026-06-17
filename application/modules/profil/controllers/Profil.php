<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Profil extends Cms_Controller {

	var $module_path = '/profil';
	var $controller_path = '/profil';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
	}

	public function index() 
	{
		$this->auth->restrict('Profil.Profil.Index');
		$this->db->select("a.*, b.username, c.role_name, d.nama as satker_nama", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("users b","a.users_id = b.id","LEFT");
		$this->db->join("roles c","b.role_id = c.role_id","LEFT");
		$this->db->join("z_manajemen_auditee d","a.auditee_id = d.id","LEFT");
		$this->db->where("a.users_id", $this->auth->user_id());
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		Template::set('result', $result);

		if ($this->input->post('submit')) 
		{
			$user_id 		  = $this->input->post('user_id');
			$auditor_id 	  = $this->input->post('auditor_id');
			$password_hash    = $this->input->post('password_hash');
			$password_confirm = $this->input->post('password_confirm');
			$ubah_foto 		  = $this->input->post('ubah_foto');

			if ($password_hash != 'xxxxxxxx') 
			{
				if ($password_hash != $password_confirm) 
				{
					Template::set_message('Password Konfirmasi tidak sesuai, silahkan dicoba kembali', 'error');
					Template::redirect($this->module_path);
				}
				else
				{
					$password = $this->auth->hash_password($password_confirm);
					$data['password_hash'] = $password['hash'];
				}

				$this->db->where("id", $user_id);
				$hasil = $this->db->update("users", $data); 
			}

			$file					 = false;
			$config['upload_path']   = './uploads/profile/';
			$config['allowed_types'] = 'jpeg|jpg|png';
			$config['max_size']      = 0;
			$new_name 				 = $_FILES["foto"]['name'];
			$config['file_name'] 	 = $new_name;		
			$this->load->library('upload', $config);

			if ( ! $this->upload->do_upload('foto')) {
				$error = array('error' => $this->upload->display_errors());
			} else {
				$data_file = $this->upload->data();
			
				// Validasi MIME type dan isi file
				$file_path = $data_file['full_path'];
				$result_file = check_file_content($file_path);
				if ($result_file['status']) {
					$file = true;
				} else {
					$file = false;
					$error = array('error' => $result_file['error']);
					unlink($file_path); // Hapus file yang tidak valid
				}
			}

			if($file)
			{
				$nama_file = $data_file['file_name'];
				$data['foto'] = base_url().'/uploads/profile/'.$nama_file;
				$this->db->where("id", $auditor_id);
				$hasil = $this->db->update("z_manajemen_auditor", $data);
			}

			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Profil', 'success');
				Template::redirect($this->module_path);
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Profil', 'error');
				Template::redirect($this->module_path);
			}
		}

		Template::set('toolbar_title', 'Profil Ku');
		Template::render();
	}

	public function save_reset_password()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$password_hash    = $this->input->post('password_hash');
		$password_confirm = $this->input->post('password_confirm');

		if ($password_hash != $password_confirm) {
			$result['status'] = 'error';
			$result['msg']    = 'Password Konfirmasi tidak sesuai, silahkan dicoba kembali';
		} else {
			$password = $this->auth->hash_password($password_confirm);
			$data['password_hash'] = $password['hash'];

			$data['password_reset'] = 1;
			$data['password_temp']  = null;
			$this->db->where("id", $this->auth->user_id());
			$hasil = $this->db->update("users", $data); 
			if($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Berhasil Mereset Password';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Gagal Mereset Password';
			}
		}

		die(json_encode($result));
	}

	public function form_nomor_wa()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$whatsapp_verifikasi = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		
		if ($whatsapp_verifikasi == '') {
			$this->db->where("whatsapp_verifikasi", 0);
			$this->db->where("internal", 1);
		}
		
		$alert_nomor_wa = $this->db->get()->row();
		$nomor_whatsapp = ''; // Nilai default

		// PERBAIKAN 1: Pengecekan agar tidak error "Trying to get property of non-object"
		if ($alert_nomor_wa) {
			if ($alert_nomor_wa->whatsapp > 0) {
				$nomor_whatsapp = $alert_nomor_wa->whatsapp;
			} else {
				if ($alert_nomor_wa->mobile > 0) {
					$dua_huruf_pertama = substr($alert_nomor_wa->mobile, 0, 2);
					if ($dua_huruf_pertama == '62') {
						// PERBAIKAN 2: Menghapus titik koma ganda (;;)
						$nomor_whatsapp = substr_replace($alert_nomor_wa->mobile, '0', 0, 2);
					} else {
						$nomor_whatsapp = $alert_nomor_wa->mobile;
					}
				}
			}
		}

		Template::set('alert_nomor_wa', $alert_nomor_wa);
		Template::set('nomor_whatsapp', $nomor_whatsapp);
		Template::set('toolbar_title', 'Notifikasi Via WhatsApp');
		Template::set_view('widget/form_konfirmasi_wa');
		Template::render();
	}

	// 1. FUNGSI BARU: Untuk Generate dan Kirim OTP
    public function send_otp_wa()
    {
        $this->auth->restrict('Profil.Profil.Index');
        $whatsapp = $this->input->post('whatsapp');

        if (empty($whatsapp)) {
            die(json_encode(['status' => 'error', 'msg' => 'Nomor WA kosong']));
        }

        // 1. BUAT OTP DUMMY UNTUK TESTING
        $otp_dummy = rand(100000, 999999);

        // 2. SIMPAN KE SESSION SEPERTI BIASA
        $this->session->set_userdata('wa_otp_' . $this->auth->user_id(), $otp_dummy);

        // 3. BYPASS: JANGAN TEMBAK QONTAK DULU (Di-comment)
        // $otp_dari_qontak = Modules::run('api/qontak/send_otp_message', $whatsapp, $pegawai_nama);

        // 4. BALASAN FAKE UNTUK JAVASCRIPT
        $result = [
            'status' => 'success', 
            'msg'    => 'OTP DUMMY berhasil dikirim',
            'bocoran_otp' => $otp_dummy // <-- Nanti Anda intip kode ini di Inspect Element
        ];
        
        die(json_encode($result));
    }


    // 2. MODIFIKASI FUNGSI LAMA: save_nomor_wa
    public function save_nomor_wa()
    {
        $this->auth->restrict('Profil.Profil.Index');
        
        $whatsapp      = $this->input->post('whatsapp');
        $whatsapp_send = $this->input->post('whatsapp_send'); // Akan berisi '1' atau '0'
        $otp_input     = $this->input->post('otp_code'); 
        
        if (empty($whatsapp)) { $whatsapp = '0'; }
        
        // 1. Validasi OTP (Hanya jika menghidupkan notif)
        if ($whatsapp_send == '1' && $whatsapp !== '0') {
            $session_otp = $this->session->userdata('wa_otp_' . $this->auth->user_id());
            
            // Jika OTP tidak cocok atau kosong
            if (empty($session_otp) || $session_otp != $otp_input) {
                $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error', 'msg' => 'Kode OTP salah atau kedaluwarsa!']));
                return;
            }
        }

        // 2. Proses Penyiapan Data (Pastikan formatnya Integer agar database tidak menolak)
        $data['whatsapp']            = $whatsapp;
        $data['whatsapp_verifikasi'] = ($whatsapp_send == '1') ? 1 : 0; 
        $data['whatsapp_send']       = (int) $whatsapp_send;
        
        // Mencegah logika error (mencentang WA tapi nomor dihapus)
        if ($whatsapp_send == '1' && $whatsapp === '0') {
            $data['whatsapp_send']       = 0;
            $data['whatsapp_verifikasi'] = 0;
        }

        // 3. Eksekusi Update Database MENGGUNAKAN SESSION LOGIN (Pasti Pas 100%)
        // Kita tidak lagi menggunakan id/pegawai_id dari HTML
        $this->db->where("users_id", $this->auth->user_id());
        $this->db->update("z_manajemen_auditor", $data);
        
        // Cek apakah query berhasil dieksekusi (trans_status FALSE jika gagal/error di MySQL)
        if ($this->db->trans_status() !== FALSE) {
            // Bersihkan memori OTP
            $this->session->unset_userdata('wa_otp_' . $this->auth->user_id());
            
            $result = [
                'status' => 'success', 
                'msg'    => 'Preferensi WA berhasil disimpan!'
            ];
        } else {
            $result = [
                'status' => 'error', 
                'msg'    => 'Sistem gagal menyimpan perubahan ke database.'
            ];
        }

        // Kirim format balasan murni JSON ke Javascript
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($result));
    }

	public function unset_nomor_wa()
	{
		$this->auth->restrict('Profil.Profil.Index');
		
		$pegawai_id            = $this->input->post('pegawai_id');
		$data['whatsapp_send'] = 0;
		
		// PERBAIKAN 3: Validasi Keamanan Lapis Dua
		$this->db->where("id", $pegawai_id);
		$this->db->where("users_id", $this->auth->user_id()); // Kunci tambahan
		
		$hasil = $this->db->update("z_manajemen_auditor", $data);
		
		if($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Berhasil disimpan, terimakasih atas konfirmasinya.';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Gagal diproses, silahkan hubungi administrator.';
		}
		
		// Best practice CI3
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($result));
	}

	public function reset_password()
	{
		$users_id = base64_decode($this->uri->segment(4));
		$this->auth->restrict('Profil.Profil.Index');
		$this->db->select("a.*, b.nama, b.active, b.internal, b.whatsapp", false);
		$this->db->from("users a");
		$this->db->join("z_manajemen_auditor b", "a.id = b.users_id AND b.deleted = 0", "LEFT");
		// $this->db->where("a.deleted", 0);
		if ($users_id != '') {
			$this->db->where("a.id", $users_id);
		}
		$users = $this->db->get()->result();
		if ($users) {
			foreach ($users as $row) {
				$rand     = $this->generate_random_string(20);
				$password = $this->auth->hash_password($rand);
				$data = array(
					"password_reset"   => 0,
					"password_hash"    => $password['hash'],
				);
				if ($row->deleted == 0) {
					$data['password_temp'] = $rand;
				}
				$this->db->where("id", $row->id);
				$hasil = $this->db->update("users", $data); 
				if ($hasil) {
					// Kirim Email
					if ($row->deleted == 1) {
						# code...
					} else {
						if ($row->active == 1) {
							$template_email = '';
							$template_email .= 'Demi alasan keamanan, kami sampaikan reset password akun SIMWAS anda :';
							$template_email .= '<br>';
							$template_email .= 'Username : <b>'.$row->username.'</b>';
							$template_email .= '<br>';
							$template_email .= 'Password Baru : <b>'.$rand.'</b>';
							$template_email .= '<br>';
							$template_email .= 'Peringatan Jangan bagikan password anda kepada siapa pun.';
							$template_email .= '<br>';
							$template_email .= 'Dimohon untuk mengganti password pada kesempatan pertama.';
							$template_email .= '<br>';
							$template_email .= 'Penggantian password dapat dilakukan dengan cara klik tombol profile yang berada di ujung kanan atas (dengan syarat harus sudah login kedalam sistem).';
							$template_email .= '<br>';
							$template_email .= 'Untuk cara mengaksesnya silahkan klik link https://simwas.xxx.go.id';
							$template_email .= '<br>';
							$template_email .= 'Jika terdapat pertanyaan silahkan kirim pesan melalui WA Helpdesk Support ke nomor 08xxx';
							$template_email .= '<br>';
							$template_email .= '<br>';
							$template_email .= 'Terimakasih';
							$template_email .= '<br>';
							$template_email .= '<br>';
							$template_email .= 'Admin';

							$data_email = array(
								"kategori"    => "PASSWORD",
								"nama"        => $row->display_name,
								"email"       => $row->email,
								"subjek"      => "RESET AKUN LOGIN SIMWAS",
								"pesan"       => $template_email,
								"status"      => "WAITING",
								"modified_on" => date('Y-m-d H:i:s', time()),
							);
							$this->db->insert('z_crm_email_outbox',$data_email);
						}

						// Kirim WA
						if ($row->internal == 1 && $row->active == 1) {
							$no_wa         			= $row->whatsapp;
							$message_template_id    = '';
							$channel_integration_id = '';
							$var1   	   			= $row->nama;
							$var2          		    = $row->username;
							$var3   	   			= $rand;
							$var_header             = null;
							$var_header_url         = null;
							$var_header_filename    = null;
							$var_button             = 1;
							$var_button_action      = 'login';

							$message = "*SIMWAS | KEAMANAN*";
							$message .= "\n";
							$message .= "\n";
							$message .= "Yth. *".$var1."*,\n\n";
							$message .= "Demi alasan keamanan, kami sampaikan password baru akun SIMWAS anda :\n";
							$message .= "Username : *".$var2."*\n";
							$message .= "Password Baru : *".$var3."*\n";
							$message .= "Peringatan Jangan bagikan password anda kepada siapa pun.\n";
							$message .= "Silahkan klik tombol link dibawah untuk login kedalam aplikasi.\n";
							$message .= "Dimohon untuk mengganti password pada kesempatan pertama.\n";
							$message .= "\n";
							$message .= "Terima kasih,\n";
							$message .= "ITJEN xxx";

							if ($no_wa > 0) {
								Modules::run('crm/whatsapp/create_message', base64_encode('RESET PASSWORD'), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
							}
						}
					}
				}
			}

			if ($users_id != '') {
				if($hasil) {
					Template::set_message('Berhasil Merubah Data User', 'success');
					Template::redirect('ewai/master/user');
				} else {
					Template::set_message('Gagal Merubah Data User', 'error');
					Template::redirect('ewai/master/user');
				}
			} else {
				die(var_dump($hasil));
			}
		}
	}

	public function generate_random_string($length = 10)
	{
		$this->auth->restrict('Profil.Profil.Index');
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%&()-_=<>?';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[mt_rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	public function switch_satker()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$satker_id  = $this->input->post('satker_id');
		$pegawai_id = $this->input->post('pegawai_id');

		$data['auditee_id'] = $satker_id;
		$this->db->where("id", $pegawai_id);
		$hasil = $this->db->update("z_manajemen_auditor", $data); 
		if($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Berhasil Merubah Satuan Kerja';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Gagal Merubah Satuan Kerja';
		}

		die(json_encode($result));
	}
}