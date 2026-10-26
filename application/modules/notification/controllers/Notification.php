<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Notification extends Cms_Controller {

	var $module_path = '/notification';
	var $controller_path = '/notification';

	public function __construct()
	{
		parent::__construct();
	}

	public function save_komentar($kode,$prioritas,$tentang,$kategori,$type,$received_id,$subject,$message,$url)
	{
		$data = array(
			'kode'             => base64_decode($kode),
			'prioritas'        => base64_decode($prioritas),
			'tentang'          => base64_decode($tentang),
			'kategori'         => base64_decode($kategori),
			'type'         	   => base64_decode($type),
			'received_id'      => base64_decode($received_id),
			'subject'          => base64_decode($subject),
			'message'          => base64_decode($message),
			'url'              => base64_decode($url),
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s')
		);
		$this->db->insert("z_notifications", $data);
		return true;
	}

	public function save_komentar_tindaklanjut($kode,$prioritas,$tentang,$kategori,$type,$received_id,$subject,$message,$url)
	{
		$data = array(
			'kode'             => base64_decode($kode),
			'prioritas'        => base64_decode($prioritas),
			'tentang'          => base64_decode($tentang),
			'kategori'         => base64_decode($kategori),
			'type'         	   => base64_decode($type),
			'received_id'      => base64_decode($received_id),
			'subject'          => base64_decode($subject),
			'message'          => base64_decode($message),
			'url'              => base64_decode($url),
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s')
		);
		$this->db->insert("z_notifications", $data);
		return true;
	}

	public function save_komentar_perencanaan_pengawasan($kode,$prioritas,$tentang,$kategori,$type,$received_id,$subject,$message,$url)
	{
		$data = array(
			'kode'             => base64_decode($kode),
			'prioritas'        => base64_decode($prioritas),
			'tentang'          => base64_decode($tentang),
			'kategori'         => base64_decode($kategori),
			'type'         	   => base64_decode($type),
			'received_id'      => base64_decode($received_id),
			'subject'          => base64_decode($subject),
			'message'          => base64_decode($message),
			'url'              => base64_decode($url),
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s')
		);
		$this->db->insert("z_notifications", $data);
		return true;
	}

	public function save_komentar_pelaksanaan_pengawasan($kode,$prioritas,$tentang,$kategori,$type,$received_id,$subject,$message,$url)
	{
		$data = array(
			'kode'             => base64_decode($kode),
			'prioritas'        => base64_decode($prioritas),
			'tentang'          => base64_decode($tentang),
			'kategori'         => base64_decode($kategori),
			'type'         	   => base64_decode($type),
			'received_id'      => base64_decode($received_id),
			'subject'          => base64_decode($subject),
			'message'          => base64_decode($message),
			'url'              => base64_decode($url),
			"created_by"       => $this->auth->user_id(),
			"created_username" => $this->auth->user_name(),
			"created_on"       => date('Y-m-d H:i:s')
		);
		$this->db->insert("z_notifications", $data);
		return true;
	}

	public function read_notification()
	{
		$notification_id = $this->input->post('notification_id');
		$data = array(
			'read'              => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $notification_id);
		
		// PASTIKAN BARIS INI AKTIF (TIDAK DI-KOMENTAR)
		$hasil = $this->db->update("z_notifications", $data);
		
		if ($hasil) {
			$result['status'] = 'success';
		} else {
			$result['status'] = 'error';
		}
		die(json_encode($result));
	}

	public function verifikasi_user()
    {
        $user_id = $this->uri->segment(4);
        $role_id = $this->auth->role_id();
        $this->db->select("a.*, b.login_destination", false);
        $this->db->from("users a");
        $this->db->join("roles b","a.role_id = b.role_id","LEFT");
        $this->db->where("a.id", $user_id);
        $this->db->where("a.deleted", 0);
        $this->db->where("a.verifikasi", 0);
        $detail = $this->db->get()->row();

        $list_auditor[''] = 'Pilih Pegawai';
        
        // --- PERBAIKAN DI SINI: Tambahkan izin untuk memanggil pegawai milik user ini ---
        $query_tujuan = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND (users_id = 0 OR users_id = '" . $user_id . "') ORDER BY nama")->result();
        // ---------------------------------------------------------------------------------
        
        foreach ($query_tujuan as $row) { $list_auditor[$row->id] = $row->gelar_depan.' '.$row->nama.' '.$row->gelar_belakang; }
        Template::set('list_auditor', $list_auditor);

        $list_auditee[''] = 'Pilih Satuan Kerja';
        $query_auditee = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
        foreach ($query_auditee as $row) { $list_auditee[$row->id] = $row->nama; }
        Template::set('list_auditee', $list_auditee);

        if ($this->input->post('submit'))
        {
            $auditor_id = $this->input->post('auditor_id');
            $auditee_id = $this->input->post('auditee_id');
            $nama_user  = $this->input->post('nama_user');
            $email_user = $this->input->post('email_user');
            $login_destination = $this->input->post('login_destination');

            $data_auditor['users_id']   = $this->auth->user_id();
            $data_auditor['auditee_id'] = $auditee_id;
            $this->db->where("id", $auditor_id);
            $hasil = $this->db->update("z_manajemen_auditor", $data_auditor);
            if($hasil)
            {
                $data_user['verifikasi']   = 1;
                if(!empty($nama_user) && $nama_user != '') {
                    $data_user['display_name'] = $nama_user;
                }
                
                // (Perbaikan agar email tidak terhapus sudah aman di sini)
                if (!empty($email_user) && $email_user != '') {
                    $data_user['email'] = $email_user;
                }
                
                $this->db->where("id", $this->auth->user_id());
                $this->db->update("users", $data_user);

                Template::set_message('User login berhasil di verifikasi', 'success');
                Template::redirect($login_destination);
            }
            else
            {
                Template::set_message('User login gagal di verifikasi', 'error');
                Template::redirect($login_destination);
            }
        }

        Template::set('user_id', $user_id);
        Template::set('detail', $detail);
        Template::set('toolbar_title','Verifikasi Mapping User');
        Template::render();
    }

	public function get_auditor()
	{
		$auditor_id = $this->input->post('auditor_id');
		$this->db->select('*');
		$this->db->from('z_manajemen_auditor');
		$this->db->where('id', $auditor_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
		die(json_encode($data));
	}

	public function get_notification_sidebar()
	{
		$this->db->select("COUNT(*) as jumlah_notification", false);
		$this->db->from("z_notifications");
		$this->db->where("received_id", $this->auth->user_id());
		$this->db->where("read", 0);
		$notification = $this->db->get()->row();

		$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
		$this->db->from("z_notifications a");
		$this->db->join("users b","a.created_by = b.id","LEFT");
		$this->db->join("z_manajemen_auditor c","b.id = c.users_id","LEFT");
		$this->db->where("a.received_id", $this->auth->user_id());
		// $this->db->where("a.read", 0);
		$this->db->order_by("a.created_on", "DESC");
		$notification_result = $this->db->get()->result();

		Template::set('notification', $notification);
		Template::set('notification_result', $notification_result);
		Template::render();
	}

	public function read_all_notification()
    {
        // Fungsi untuk menganggap SEMUA notifikasi user ini sudah dibaca
        $data = array(
            'read'              => '1',
            'modified_by'       => $this->auth->user_id(),
            'modified_username' => $this->auth->user_name(),
            'modified_on'       => date('Y-m-d H:i:s', time()),
        );
        
        // Cari semua notifikasi milik user ini yang belum dibaca
        $this->db->where("received_id", $this->auth->user_id());
        $this->db->where("read", 0);
        $hasil = $this->db->update("z_notifications", $data);
        
        if ($hasil) {
            $result['status'] = 'success';
        } else {
            $result['status'] = 'error';
        }
        die(json_encode($result));
    }
}
