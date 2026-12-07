<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends Cms_Controller {

	var $module_path = '/profil';
	var $controller_path = '/dashboard';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('espj_model', null, true);
		$this->load->model('ewai_model', null, true);
		$this->load->model('audit_model', null, true);
		$this->load->model('sticky_note_model', null, true);
		$this->load->model('menu_shortcut_model', null, true);
		$this->load->model('espj/spj_model', null, true);
		$this->load->model('espj/spj_non_model', null, true);
		$this->load->model('ebmn/bmn_model', null, true);
		$this->load->model('ebmn/bmn_aset_tik_model', null, true);
		$this->load->model('ebmn/bmn_aset_non_tik_model', null, true);
		$this->load->model('ebmn/bmn_aset_alat_angkutan_model', null, true);
		$this->load->model('audit/audit_internal_model', null, true);
		$this->load->model('audit/audit_internal_surat_tugas_model', null, true);
		$this->load->model('tlhp/audit_internal_tlhp_model', null, true);
		$this->load->model('pepka/pepka_program_kerja_model', null, true);
		$this->load->model('crm/crm_posts_model', null, true);
		$this->load->model('crm/crm_posts_view_model', null, true);
		$this->load->model('crm/crm_posts_modal_model', null, true);
	}

	public function index() 
    {
        $this->auth->restrict('Profil.Profil.Index');
        $pegawai_id = $this->input->get('id');
        $tahun      = date('Y');
        $bulan      = date('m');

        $this->db->select("a.*, b.nama as satuan_kerja, c.nama as tim_kerja, d.role_id", false);
        $this->db->from("z_manajemen_auditor a");
        $this->db->join("z_manajemen_auditee b","a.auditee_id = b.id AND b.deleted = 0","LEFT");
        $this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id AND c.deleted = 0","LEFT");
        $this->db->join("users d","a.users_id = d.id AND d.deleted = 0","LEFT");
        if ($pegawai_id != '') {
            $this->db->where("a.id", $pegawai_id);
        } else {
            $this->db->where("a.users_id", $this->auth->user_id());
        }
        $users = $this->db->get()->row();
        Template::set('users', $users);

        $users_id = $users->users_id;
        $role_id  = $users->role_id;
        Template::set('users_id', $users_id);
        Template::set('role_id', $role_id);

        // PENUGASAN
        $tanggal_awal1  = date('Y-m-d');
        $tanggal_akhir1 = date('Y-m-d');
        $tanggal_awal2  = date('Y-m-d', strtotime('+1 day'));
        $tanggal_akhir2 = date('Y-m-d', strtotime($tanggal_awal2 . ' +2 month'));
        $tanggal_awal3  = date($tahun.'-'.$bulan.'-01');
        $tanggal_akhir3 = date('Y-m-t', strtotime($tanggal_awal3));
        $penugasan1 = COUNT($this->audit_model->get_penugasan_dashboard($users->id, 1, $tanggal_awal1, $tanggal_akhir1));
        $penugasan2 = COUNT($this->audit_model->get_penugasan_dashboard($users->id, 2, $tanggal_awal2, $tanggal_akhir2));
        $penugasan3 = COUNT($this->audit_model->get_penugasan_dashboard($users->id, 3, $tanggal_awal3, $tanggal_akhir3));
        $penugasan4 = COUNT($this->audit_model->get_penugasan_dashboard($users->id, 4, $tanggal_awal3, $tanggal_akhir3));
        Template::set('penugasan1', $penugasan1);
        Template::set('penugasan2', $penugasan2);
        Template::set('penugasan3', $penugasan3);
        Template::set('penugasan4', $penugasan4);

        // POST CONTENT
        $post_modal = $this->crm_posts_model->get_list_posts_modal($users->id);
        Template::set('post_modal', $post_modal);
        $tahun_sekarang = date('Y');
        $list_tahun = array();
        for ($i = $tahun_sekarang - 2; $i <= $tahun_sekarang + 5; $i++) {
            $list_tahun[$i] = $i;
        }
        Template::set('list_tahun', $list_tahun);
        
        $list_bulan = array(
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        );
        Template::set('list_bulan', $list_bulan);
        
        $this->db->select("*", false);
        $this->db->from("z_parameter_pengawasan_tipe");
        $this->db->where("deleted", 0);
        $list_tipe_pengawasan = $this->db->get()->result();
        Template::set('list_tipe_pengawasan', $list_tipe_pengawasan);

        // =========================================================
        // --- TAMBAHAN FITUR KALENDER ULANG TAHUN PEGAWAI ---
        // =========================================================
        // PERBAIKAN: Ganti 'tanggal_lahir' menjadi 'tgl_lahir'
        $this->db->select('gelar_depan, nama, gelar_belakang, tgl_lahir');
		$this->db->from('z_manajemen_auditor');
		$this->db->where('deleted', 0);
		$this->db->where('active', 1);
        $pegawai_ultah = $this->db->get()->result();

        $event_ultah = array();
        $tahun_ini = date('Y'); // Supaya muncul di kalender tahun ini

        foreach($pegawai_ultah as $p) {
            // PERBAIKAN: Pakai $p->tgl_lahir
            if(!empty($p->tgl_lahir) && $p->tgl_lahir != '0000-00-00' && $p->tgl_lahir != '1970-01-01') {
                // Ambil bulan dan tanggal lahirnya (Format: mm-dd)
                $bulan_tanggal = date('m-d', strtotime($p->tgl_lahir));
                
                // Gabungkan dengan tahun ini (Format: YYYY-mm-dd)
                $tanggal_event = $tahun_ini . '-' . $bulan_tanggal;

                // Rangkai nama lengkap dengan gelar
                $nama_lengkap = trim($p->gelar_depan . ' ' . $p->nama . ' ' . $p->gelar_belakang);

                $event_ultah[] = array(
                    'title'           => '🎂 Ultah: ' . $nama_lengkap,
                    'start'           => $tanggal_event,
                    'allDay'          => true,
                    'backgroundColor' => '#FF69B4', // Warna Pink ceria
                    'borderColor'     => '#FF1493', // Border Pink Tua
                    'textColor'       => '#ffffff',
                    'description'     => 'Hari ini ' . $nama_lengkap . ' Ulang Tahun!'
                );
            }
        }
        
        // Kirim datanya ke View
        Template::set('event_ultah_json', json_encode($event_ultah));
        // =========================================================


        Template::set('pegawai_id', $users->id);
        Template::set('tahun', $tahun);
        Template::set('bulan', $bulan);
        Template::set('toolbar_title', 'Dashboard Personal');
        Template::render('wide_simwas');
    }

    public function calendar_penugasan()
    {
		$this->auth->restrict('Profil.Profil.Index');
		$tahun         = $this->input->post('tahun');
		$bulan         = $this->input->post('bulan');
		$pegawai_id    = $this->input->post('pegawai_id');
        $tanggal_awal  = date($tahun.'-'.$bulan.'-01');
        $tanggal_akhir = date('Y-m-t', strtotime($tanggal_awal));
        $start_date    = $tanggal_awal.' 00:00:00';
		$end_date      = $tanggal_akhir.' 24:00:00';

        $this->db->distinct();
		$this->db->select("a.*, b.kode, b.judul, b.tugas, b.start_date as start_date_header, b.end_date as end_date_header, b.jenis_perjadin, d.nama as tipe_pengawasan, d.id as tipe_pengawasan_id", false);
		$this->db->from("z_audit_internal_auditor a");
		$this->db->join("z_audit_internal b","a.internal_id = b.id");
		$this->db->join("z_parameter_pengawasan_tipe_sub c","b.sub_tipe_id = c.id","LEFT");
		$this->db->join("z_parameter_pengawasan_tipe d","c.tipe_id = d.id","LEFT");
		$this->db->where("a.auditor_id",$pegawai_id);
		$this->db->where("a.deleted",0);
		$this->db->where("b.deleted",0);
		$this->db->where("b.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.auditor_id = '$pegawai_id' AND a.deleted = 0 AND b.deleted = 0 OR b.end_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir' AND a.auditor_id = '$pegawai_id' AND a.deleted = 0 AND b.deleted = 0 OR '$tanggal_awal' BETWEEN b.start_date AND b.end_date AND a.auditor_id = '$pegawai_id' AND a.deleted = 0 AND b.deleted = 0");
		$this->db->order_by("b.start_date", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

        Template::set('tahun', $tahun);
        Template::set('bulan', $bulan);
        Template::set('pegawai_id', $pegawai_id);
        Template::set('tanggal_awal', $tanggal_awal);
        Template::set('tanggal_akhir', $tanggal_akhir);
        Template::set('start_date', $start_date);
        Template::set('end_date', $end_date);
        Template::set_view('dashboard/component/calendar_penugasan');
		Template::render();
    }

	public function daftar_penugasan()
    {
		$this->auth->restrict('Profil.Profil.Index');
		$tahun         = $this->input->post('tahun');
		$bulan         = $this->input->post('bulan');
		$pegawai_id    = $this->input->post('pegawai_id');
		$kategori      = $this->input->post('kategori');

		if ($kategori == 1) {
			$tanggal_awal  = date('Y-m-d');
			$tanggal_akhir = date('Y-m-d');
		} else if ($kategori == 2) {
			$tanggal_awal = date('Y-m-d', strtotime('+1 day'));
       		$tanggal_akhir = date('Y-m-d', strtotime($tanggal_awal . ' +2 month'));
		} else {
			$tanggal_awal  = date($tahun.'-'.$bulan.'-01');
			$tanggal_akhir = date('Y-m-t', strtotime($tanggal_awal));
		}

		$result = $this->audit_model->get_penugasan_dashboard($pegawai_id, $kategori, $tanggal_awal, $tanggal_akhir);
        Template::set('result', $result);

        Template::set('pegawai_id', $pegawai_id);
        Template::set('kategori', $kategori);
        Template::set('tanggal_awal', $tanggal_awal);
        Template::set('tanggal_akhir', $tanggal_akhir);
        Template::set_view('dashboard/component/daftar_penugasan');
		Template::render();
    }

    public function portal_berita()
    {
		$this->auth->restrict('Profil.Profil.Index');
		$tahun         = $this->input->post('tahun');
		$bulan         = $this->input->post('bulan');
		$tipe          = $this->input->post('tipe');
		$status        = $this->input->post('status');
		$offset        = $this->input->post('offset');
		$limit         = $this->input->post('limit');
		
		$news = $this->crm_posts_model->get_list_posts_pages($bulan, $tahun, $tipe, $status, $offset, $limit);
        // Template::set('result', $result);

		$data = [];
		foreach ($news as $row) {
			$thumbnail = $this->crm_posts_model->get_list_posts_file($row->id, 1);
			$data[] = [
				'id' 		   => $row->id,
				'title' 	   => $row->title,
				'published_at' => hitungWaktuLalu($row->published_at),
				'thumbnail'    => $thumbnail ? base_url() . 'uploads/lampiran/posts/' . $thumbnail[0]->file_pendukung : base_url() . 'uploads/no-image.jpg',
			];
		}

		die(json_encode($data));
		
		// Template::set('tahun', $tahun);
		// Template::set('bulan', $bulan);
		// Template::set('tipe', $tipe);
		// Template::set('status', $status);
        // Template::set_view('dashboard/component/portal_berita');
		// Template::render();
    }

	public function portal_berita_content()
    {
		$this->auth->restrict('Profil.Profil.Index');
		$post_id = $this->input->post('post_id');
        Template::set('post_id', $post_id);

		$detail  = $this->crm_posts_model->get_detail_posts($post_id);
		Template::set('detail', $detail);

        $file = $this->crm_posts_model->get_list_posts_file($post_id, '0');
		Template::set('file', $file);

        $thumbnail = $this->crm_posts_model->get_list_posts_file($post_id, '1');
		Template::set('thumbnail', $thumbnail);		

		$this->posts_view_save($post_id);
		
        Template::set_view('dashboard/component/portal_berita_content');
		Template::render();
    }

	public function portal_berita_content_modal()
    {
		$this->auth->restrict('Profil.Profil.Index');
		$post_id = $this->input->post('post_id');
        Template::set('post_id', $post_id);

		$detail  = $this->crm_posts_model->get_detail_posts($post_id);
		Template::set('detail', $detail);

        $file = $this->crm_posts_model->get_list_posts_file($post_id, '0');
		Template::set('file', $file);

        $thumbnail = $this->crm_posts_model->get_list_posts_file($post_id, '1');
		Template::set('thumbnail', $thumbnail);		

		$this->posts_view_save($post_id);
		
        Template::set_view('dashboard/component/portal_berita_content_modal');
		Template::render();
    }

	public function posts_view_save($post_id)
	{
		$this->auth->restrict('Profil.Profil.Index');
		$header = $this->crm_posts_model->get_detail_posts($post_id);

		$this->db->select("*", false);
        $this->db->from("z_manajemen_auditor");
        $this->db->where("users_id", $this->auth->user_id());
        $this->db->where("deleted", 0);
        $pegawai  = $this->db->get()->row();
		$cek_view = $this->crm_posts_model->cek_detail_posts_view($post_id, $pegawai->id);
		if ($cek_view) {
			$data['seen_count']        = $cek_view->seen_count + 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $cek_view->id);
			$this->db->update("z_crm_posts_view", $data);
		} else {
			$data = array(
				'post_id'    => $post_id,
				'seen_by'    => $pegawai->id,
				'seen_name'  => $pegawai->nama,
				'seen_count' => 1,
			);

			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$this->crm_posts_view_model->insert($data);
   			$this->crm_posts_model->update_post_views($post_id);
		}

		return true;
	}

	public function modal_close_post_view()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$post_id = $this->input->post('post_id');
		
		if ($post_id) {
			$result_save = $this->posts_view_save($post_id);
			
			if ($result_save) {
				$result = [
					'status' => 'success',
					'msg' => 'Post view berhasil disimpan'
				];
			} else {
				$result = [
					'status' => 'error',
					'msg' => 'Post view gagal disimpan'
				];
			}
		} else {
			$result = [
				'status' => 'error',
				'msg' => 'Post ID tidak ditemukan'
			];
		}
		
		// If AJAX request, return JSON
		if ($this->input->is_ajax_request()) {
			$this->output->set_content_type('application/json');
			echo json_encode($result);
			exit();
		}
		
		// For regular requests, return the result
		return $result;
	}

	public function post_content_modal()
    {
		$this->auth->restrict('Profil.Profil.Index');
		$post_id 	= $this->input->post('post_id');
		$pegawai_id = $this->input->post('pegawai_id');
        Template::set('post_id', $post_id);
        Template::set('pegawai_id', $pegawai_id);

		$detail  = $this->crm_posts_model->get_detail_posts($post_id);
		Template::set('detail', $detail);

        $file = $this->crm_posts_model->get_list_posts_file($post_id, '0');
		Template::set('file', $file);

        $thumbnail = $this->crm_posts_model->get_list_posts_file($post_id, '1');
		Template::set('thumbnail', $thumbnail);		

        Template::set_view('dashboard/component/post_content_modal');
		Template::render();
    }

	public function post_content_modal_save()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$post_id 	= $this->input->post('post_id');
		$pegawai_id = $this->input->post('pegawai_id');

		// Cek apakah sudah ada log untuk hari ini dengan post_id dan pegawai_id ini
		$today = date('Y-m-d');
		$today_start = $today . ' 00:00:00';
		$today_end = $today . ' 23:59:59';
		
		$this->db->select('id, created_on');
		$this->db->from('z_crm_posts_modal');
		$this->db->where('post_id', $post_id);
		$this->db->where('pegawai_id', $pegawai_id);
		$this->db->where('created_on >=', $today_start);
		$this->db->where('created_on <=', $today_end);
		$this->db->where('deleted', 0);
		$existing = $this->db->get()->row();

		if ($existing) {
			
			$result = [
				'status' => 'info',
				'msg' => 'Post modal sudah pernah dilihat hari ini'
			];
		} else {
			$data = array(
				'post_id'    => $post_id,
				'pegawai_id' => $pegawai_id,
			);

			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			
			$hasil = $this->crm_posts_modal_model->insert($data);
			if ($hasil) {
				$this->posts_view_save($post_id);
				
				$result = [
					'status' => 'success',
					'msg' => 'Log post modal telah berhasil disimpan'
				];
			} else {
				$result = [
					'status' => 'error',
					'msg' => 'Log post modal telah gagal disimpan'
				];
			}
		}
		
		die(json_encode($result));
	}
	
	public function peminjaman_bmn()
    {
		$this->auth->restrict('Profil.Profil.Index');

		$pegawai_id = $this->input->post("pegawai_id");
		$result = $this->bmn_model->get_data_pengembalian($pegawai_id, 'ALL');
		Template::set('result', $result);
		
        Template::set_view('dashboard/component/peminjaman_bmn');
		Template::render();
    }

    public function presensi()
    {
        $this->auth->restrict('Profil.Profil.Index');
		$pegawai_id = $this->input->post('pegawai_id');

        Template::set('pegawai_id', $pegawai_id);
        Template::set_view('dashboard/component/presensi');
		Template::render();
    }

	public function sticky_note()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$pegawai_id = $this->input->post('pegawai_id');
		$search     = $this->input->post('search');
		$close      = $this->input->post('close');
		$result = $this->sticky_note_model->get_note_pegawai($pegawai_id, $close, $search);
        Template::set('result', $result);
        Template::set('pegawai_id', $pegawai_id);
        Template::set_view('dashboard/component/sticky_note');
		Template::render();
	}

	public function sticky_note_form()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$pegawai_id = base64_decode($this->uri->segment(4));
		$id 		= base64_decode($this->uri->segment(5));

		$detail = $this->sticky_note_model->get_note_detail($id);
        Template::set('detail', $detail);

        Template::set('pegawai_id', $pegawai_id);
        Template::set('id', $id);
        Template::set_view('dashboard/component/sticky_note_form');
		Template::render();
	}

	public function sticky_note_save()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$id  		 = $this->input->post('id');
		$pegawai_id  = $this->input->post('pegawai_id');
		$description = $this->input->post('description');
		$background  = $this->input->post('background');

		$data = array(
			'pegawai_id'  => $pegawai_id,
			'description' => $description,
			'background'  => $background,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_sticky_note", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->sticky_note_model->insert($data);
		}
		
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Note telah berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Note telah gagal disimpan';
		}
		
		die(json_encode($result));
	}

	public function sticky_note_delete()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$id = $this->input->post('id');
		$data['deleted']           = 1;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_sticky_note", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Note telah berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Note telah gagal dihapus';
		}
		die(json_encode($result));
	}

	public function sticky_note_close()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$id    = $this->input->post('id');
		$close = $this->input->post('close');
		$data['close']             = $close;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_sticky_note", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Note telah berhasil simpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Note telah gagal simpan';
		}
		die(json_encode($result));
	}

	public function sticky_note_pin()
	{
		$this->auth->restrict('Profil.Profil.Index');
		$id  = $this->input->post('id');
		$pin = $this->input->post('pin');
		$data['pin']               = $pin;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_sticky_note", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Note telah berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Note telah gagal disimpan';
		}
		die(json_encode($result));
	}

    public function reminder()
    {
		$this->auth->restrict('Profil.Profil.Index');
		$pegawai_id = $this->input->post('pegawai_id');

        $reminder_laporan           = $this->reminder_laporan($pegawai_id);
        $reminder_ttd_perjadin      = $this->reminder_ttd_perjadin($pegawai_id);
        $reminder_nonperjadin       = $this->reminder_ttd_nonperjadin($pegawai_id);
        $reminder_pengembalian_aset = $this->reminder_pengembalian_aset($pegawai_id);
        $reminder_survey_pengawasan = $this->reminder_survey_pengawasan($pegawai_id);
        $reminder_ttd_ba            = $this->reminder_ttd_ba($pegawai_id);

        $result = $this->mergeAndSortArray($reminder_laporan, $reminder_ttd_perjadin, $reminder_nonperjadin, $reminder_pengembalian_aset, $reminder_survey_pengawasan, $reminder_ttd_ba, 'DESC');
        Template::set('result', $result);

        Template::set('pegawai_id', $pegawai_id);
        Template::set_view('dashboard/component/reminder');
		Template::render();
    }

    public function reminder_laporan($pegawai_id)
    {
		$this->auth->restrict('Profil.Profil.Index');
        $cut_off = '2021-07-01';
		$result  = $this->audit_model->get_penugasan_pegawai($pegawai_id);

		foreach ($result as $row) {
			if ($this->auth->role_id() != 4) {
				if ($row->status_st == 2) {
					if (trim($row->judul) != '') {
						$judul = $row->judul;
					} else {
						$judul = $row->tugas;
					}

                    if ($row->start_date != $row->end_date) {
                        $tanggal_st = tanggal2($row->start_date).' s.d. '.tanggal2($row->end_date);
                    } else {
                        $tanggal_st = tanggal2($row->start_date);
                    }

		            $dokumen_laporan = $this->audit_model->get_lampiran_penugasan_jumlah($row->id, 'LAPORAN PENUGASAN');
					if (strtotime($row->start_date) > strtotime($cut_off)) {
						if (!$dokumen_laporan) {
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

							if ($row->sub_tipe_id == 71) {
								$batas_laporan = 2;
								if ($a > 0) {
									$bgColor    = '#ffe3e2';
									$fontColor  = 'red';
									if ($a == 1) {
										$keterangan_deadline = 'Hari Ini Terakhir';
									} else if ($a > 1) {
										$keterangan_deadline = 'Sudah Melewati Batas Waktu';
									}

									$alert_laporan[] = array(
										'id'               => $row->id,
										'icon'             => 'fas fa fa-ioxhost',
										'header'           => 'Pelaporan Penugasan',
										'deskripsi'        => $judul,
										'pelaksana'        => $row->pelaksana,
										'waktu'            => tanggal2($row->start_date),
					                    'waktu2'           => $row->start_date,
										'tanggal'          => $tanggal_st,
										'keterangan'       => $keterangan_deadline,
										'bgColor'          => $bgColor,
										'fontColor'        => $fontColor,
									);
								}
							} else {
								$batas_laporan = 5;
								if ($a > 0) {
									$bgColor    = '#fff8cb';
									$fontColor  = '#c18300';
									if ($a > 2) {
										$bgColor    = '#ffe3e2';
										$fontColor  = 'red';
									}

									if ($a > 5) {
										$keterangan_deadline = 'Sudah Melewati Batas Waktu';
									} else if ($a == 0) {
										$keterangan_deadline = '4 Hari lagi';
									} else if ($a == 1) {
										$keterangan_deadline = '3 Hari lagi';
									} else if ($a == 2) {
										$keterangan_deadline = '2 Hari lagi';
									} else if ($a == 3) {
										$keterangan_deadline = '1 Hari lagi';
									} else if ($a == 4) {
										$keterangan_deadline = 'Hari Ini Terakhir';
									}

									$alert_laporan[] = array(
										'id'               => $row->id,
										'icon'             => 'fas fa fa-ioxhost',
										'header'           => 'Pelaporan Penugasan',
										'deskripsi'        => $judul,
										'pelaksana'        => $row->pelaksana,
										'waktu'            => tanggal2($row->start_date),
					                    'waktu2'           => $row->start_date,
                                        'tanggal'          => $tanggal_st,
										'keterangan'       => $keterangan_deadline,
										'bgColor'          => $bgColor,
										'fontColor'        => $fontColor,
									);
								}
							}
						}
					}
				}
			}
		}

        return $alert_laporan;
    }

    public function reminder_ttd_perjadin($pegawai_id)
    {
		$this->auth->restrict('Profil.Profil.Index');
        $result = $this->spj_model->get_status('PENDING', 'TTD', $pegawai_id);
		$today = date('Y-m-d');
		$time  = date('G');
		foreach ($result as $row) {
			if ($row->status_spj == '0' && $row->ttd == '0' || $row->status_spj == '4' && $row->ttd == '0') {
				if ($row->tipe_id == '5') {
					if ($row->end_date == $today) {
						if ($time >= '12') {
							$ttd = true;
						} else {
							$ttd = false;
						}
					} else if ($row->end_date < $today) {
						$ttd = true;
					} else {
						$ttd = false;
					}
				} else {
					$ttd = true;
				}
			} else {
				$ttd = false;
			}

			if ($ttd == true) {
                if ($row->start_date != $row->end_date) {
					$tanggal_st = tanggal2($row->start_date).' s.d. '.tanggal2($row->end_date);
				} else {
					$tanggal_st = tanggal2($row->start_date);
				}

				$alert_perjadin[] = array(
					'id'               => $row->id,
					'spj_id'           => $row->spj_id,
					'spj_pelaksana_id' => $row->spj_pelaksana_id,
					'icon'             => 'fa fa-plane',
					'header'           => 'TTD Perjadin Pegawai',
					'deskripsi'        => $row->judul,
					'pelaksana'        => $row->pelaksana,
					'waktu'            => tanggal2($row->start_date),
					'waktu2'           => $row->start_date,
					'tanggal'          => $tanggal_st,
				);
			}
		}

        return $alert_perjadin;
    }

    public function reminder_ttd_nonperjadin($pegawai_id)
    {
		$this->auth->restrict('Profil.Profil.Index');
        $result_pengaju  = $this->spj_non_model->get_status('PENGAJU', 'TTD', $pegawai_id);
		$result_penerima = $this->spj_non_model->get_status('PENERIMA', 'TTD', $pegawai_id);

		foreach ($result_pengaju as $row)
		{
            if ($row->kategori == 1) {
                $kategori = 'Non Perjadin';
            } else {
                $kategori = 'Paket Meeting';
            }
			$alert_nonperjadin[] = array(
                'id'        => $row->id,
                'icon'      => 'fa fa-plane',
                'header'    => 'TTD N.Perjadin / P.Meeting',
                'deskripsi' => $row->uraian,
                'waktu'     => tanggal2($row->created_on),
                'waktu2'    => $row->created_on,
                'tanggal'   => $kategori,
			);
		}
		foreach ($result_penerima as $row)
		{
            if ($row->kategori == 1) {
                $kategori = 'Non Perjadin';
            } else {
                $kategori = 'Paket Meeting';
            }
			$alert_nonperjadin[] = array(
				'id'        => $row->id,
                'icon'      => 'fa fa-plane',
                'header'    => 'TTD N.Perjadin / P.Meeting',
                'deskripsi' => $row->uraian,
                'waktu'     => tanggal2($row->created_on),
                'waktu2'    => $row->created_on,
                'tanggal'   => $kategori,
			);
		}
        return $alert_nonperjadin;
    }

    public function reminder_pengembalian_aset($pegawai_id)
    {
		$this->auth->restrict('Profil.Profil.Index');
        $result = $this->bmn_model->get_data_pengembalian_overdue($pegawai_id);
		foreach ($result as $row)
		{
			$aset = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
            $deskripsi = '';
            $deskripsi .= 'Kode Barang : '.$aset->kode_barang;
            $deskripsi .= '<br>Nama Barang : '.$aset->nama_barang;
            $deskripsi .= '<br>Merk Barang : '.$aset->merk;
            $deskripsi .= '<br>Tanggal Peminjaman : '.tanggal2($row->tanggal_peminjaman);
            $deskripsi .= '<br>Tanggal Pengembalian : '.tanggal2($row->tanggal_pengembalian);

			$alert_pengembalian[] = array(
				'id'        => $row->id,
                'icon'      => 'fa fa-ravelry',
                'header'    => 'Pengembalian Aset BMN',
                'deskripsi' => $deskripsi,
                'waktu'     => tanggal2($row->tanggal_pengembalian),
                'waktu2'    => $row->tanggal_pengembalian,
			);
		}
        return $alert_pengembalian;
    }

    public function reminder_survey_pengawasan($pegawai_id)
    {
		$this->auth->restrict('Profil.Profil.Index');
        $tanggal_awal  = '2023-01-01';
		$tanggal_akhir = date('Y-m-d');
		$result        = $this->audit_internal_model->get_status_survey($tanggal_awal, $tanggal_akhir, $pegawai_id);
		foreach ($result as $row) {
			if ($row->tipe_id == 1 || $row->tipe_id == 2 || $row->tipe_id == 3 || $row->tipe_id == 4) {
				$tipe_survey = 1;
			} else {
				if ($row->sub_tipe_id == 14 || $row->sub_tipe_id == 25 || $row->sub_tipe_id == 27) {
					$tipe_survey = 2;
				} else {
					$tipe_survey = 2;
				}
			}
			$alert_survey[] = array(
				'id'               => $row->id,
                'icon'             => 'fa fa-ioxhost',
                'header'           => 'Survey Pengawasan',
				'deskripsi'        => $row->judul,
                'waktu'            => tanggal2($row->start_date),
                'waktu2'           => $row->start_date,
				'tipe_survey'      => $tipe_survey,
			);
		}
        return $alert_survey;
    }

    public function reminder_ttd_ba($pegawai_id)
    {
		$this->auth->restrict('Profil.Profil.Index');
        $result = $this->audit_internal_tlhp_model->get_ba_ttd($pegawai_id);
		foreach ($result as $row) {
			$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut_ba_list($row->id, 'ALL', false);
			$jumlah_tl = COUNT($tindaklanjut);

            $deskripsi = '';
            $deskripsi .= 'Berita acara tanggal '.tanggal2($row->tanggal).' kode '.$row->kode.' dengan jumlah '.$jumlah_tl.' tindak lanjut.';
			$alert_ttd_ba[] = array(
				'id'          => $row->id,
                'icon'        => 'fa fa-balance-scale',
                'header'      => 'TTD Berita Acara TL',
				'deskripsi'   => $deskripsi,
				'waktu'       => tanggal2($row->tanggal),
                'waktu2'      => $row->tanggal,
			);
		}
        return $alert_ttd_ba;
    }

    public function mergeAndSortArray($array1, $array2, $array3, $array4, $array5, $array6, $order = 'ASC') {
        if (is_null($array1)) $array1 = array();
        if (is_null($array2)) $array2 = array();
        if (is_null($array3)) $array3 = array();
        if (is_null($array4)) $array4 = array();
        if (is_null($array5)) $array5 = array();
        if (is_null($array6)) $array6 = array();
        
        $mergedArray = array_merge($array1, $array2, $array3, $array4, $array5, $array6);
        
        usort($mergedArray, function($a, $b) use ($order) {
            $dateA = strtotime($a['waktu2']);
            $dateB = strtotime($b['waktu2']);
            
            if ($order === 'ASC') {
                return $dateA - $dateB;
            } else {
                return $dateB - $dateA;
            }
        });
        
        return $mergedArray;
    }

    public function wallet()
    {
		$this->auth->restrict('Profil.Profil.Index');
		$tahun         = $this->input->post('tahun');
		$bulan         = $this->input->post('bulan');
		$pegawai_id    = $this->input->post('pegawai_id');
        $tanggal_awal  = date($tahun.'-'.$bulan.'-01');
        $tanggal_akhir = date('Y-m-t', strtotime($tanggal_awal));

        $nominal_wallet = $this->espj_model->get_summary_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pegawai_id, '2', 'ALL');
        Template::set('nominal_wallet', $nominal_wallet);

        $sudah_bayar = $this->espj_model->get_summary_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pegawai_id, '2', 'DONE');
        $belum_bayar = $this->espj_model->get_summary_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pegawai_id, '2', 'PENDING');
        Template::set('sudah_bayar', $sudah_bayar);
        Template::set('belum_bayar', $belum_bayar);

        $biaya_transportasi = $this->espj_model->get_summary_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pegawai_id, '1', 'ALL');
        $uang_harian        = $this->espj_model->get_summary_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pegawai_id, '2', 'ALL');
        $biaya_penginapan   = $this->espj_model->get_summary_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pegawai_id, '3', 'ALL');
        $uang_representasi  = $this->espj_model->get_summary_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $pegawai_id, '4', 'ALL');
        Template::set('biaya_transportasi', $biaya_transportasi);
        Template::set('uang_harian', $uang_harian);
        Template::set('biaya_penginapan', $biaya_penginapan);
        Template::set('uang_representasi', $uang_representasi);

        Template::set('tahun', $tahun);
        Template::set('bulan', $bulan);
        Template::set('pegawai_id', $pegawai_id);
        Template::set('tanggal_awal', $tanggal_awal);
        Template::set('tanggal_akhir', $tanggal_akhir);
        Template::set_view('dashboard/component/wallet');
		Template::render();
    }

    public function anggaran()
    {
		$this->auth->restrict('Profil.Profil.Index');
		$tahun                = $this->input->post('tahun');
        $kode_sts_history     = $this->pepka_program_kerja_model->get_anggaran_status($tahun)->kode_sts_history;
        $satker_id            = 2;
        $satuan_kerja         = $this->pepka_program_kerja_model->get_satuan_kerja($satker_id);
		if ($satker_id == 2) { $satker_id = 'ALL'; }
		$pagu                 = $this->pepka_program_kerja_model->get_anggaran_summary_pagu($tahun, $kode_sts_history, $satker_id);
		$realisasi            = $this->pepka_program_kerja_model->get_anggaran_summary_realisasi($tahun, $satker_id);
		$sisa                 = $pagu->nilai_anggaran - $realisasi->nilai_anggaran;
		$persentase_realisasi = round(($realisasi->nilai_anggaran / $pagu->nilai_anggaran) * 100, 2);
		$persentase_sisa      = round(($sisa / $pagu->nilai_anggaran) * 100, 2);

		Template::set('pagu', $pagu);
		Template::set('realisasi', $realisasi);
		Template::set('sisa', $sisa);
		Template::set('persentase_realisasi', $persentase_realisasi);
		Template::set('persentase_sisa', $persentase_sisa);
		Template::set('satuan_kerja', $satuan_kerja);
		Template::set('tahun', $tahun);

        Template::set_view('dashboard/component/anggaran');
		Template::render();
    }

    public function diklat()
    {
        $this->auth->restrict('Profil.Profil.Index');
		$tahun      = $this->input->post('tahun');
		$pegawai_id = $this->input->post('pegawai_id');

		$all        = $this->ewai_model->get_summary_diklat($tahun, $pegawai_id, 'ALL');
		$teknis     = $this->ewai_model->get_summary_diklat($tahun, $pegawai_id, 'TEKNIS');
		$fungsional = $this->ewai_model->get_summary_diklat($tahun, $pegawai_id, 'FUNGSIONAL');
		$struktural = $this->ewai_model->get_summary_diklat($tahun, $pegawai_id, 'STRUKTURAL');
		Template::set('all', $all);
		Template::set('teknis', $teknis);
		Template::set('fungsional', $fungsional);
		Template::set('struktural', $struktural);

        if ($all->jumlah_jam >= 20) {
            $persentase_diklat = 100;
        } else if ($all->jumlah_jam == 0) {
            $persentase_diklat = 0;
        } else {
            $target_diklat     = 20;
            $persentase_diklat = ($all->jumlah_jam / $target_diklat) * 100;
        }
		Template::set('persentase_diklat', $persentase_diklat);
       
		Template::set('tahun', $tahun);
		Template::set('pegawai_id', $pegawai_id);
        Template::set_view('dashboard/component/diklat');
		Template::render();
    }

    public function diklat_detail()
    {
        $this->auth->restrict('Profil.Profil.Index');
		$tahun      = base64_decode($this->uri->segment(4));
		$pegawai_id = base64_decode($this->uri->segment(5));
		$kategori   = base64_decode($this->uri->segment(6));

		$user       = $this->ewai_model->get_data_pegawai($pegawai_id);
		$result     = $this->ewai_model->get_list_diklat($tahun, $pegawai_id, $kategori);
		Template::set('user', $user);
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('kategori', $kategori);
		Template::set('toolbar_title', 'Rincian Diklat '.ucwords(strtolower($kategori)).' TA '.$tahun.' a.n <b class="text-success">'.$user->nama.'</b>');
        Template::set_view('dashboard/component/diklat_detail');
		Template::render();
    }

	public function shortcut()
    {
        $this->auth->restrict('Profil.Profil.Index');
		$users_id   = $this->input->post('users_id');
		$pegawai_id = $this->input->post('pegawai_id');

		$detail = $this->menu_shortcut_model->get_detail($users_id, $pegawai_id);
		Template::set('detail', $detail);

		$shorcut = json_decode($detail->permission_id, true);
		Template::set('shorcut', $shorcut);

		for ($i=0; $i < COUNT($shorcut); $i++) { 
			$this->db->select('*');
			$this->db->from('permissions');
			$this->db->where('permission_id', $shorcut[$i]['permission_id']);
			$permission = $this->db->get()->row();

			$namelow   = strtolower($permission->name);
			$exCaption = explode('.', $permission->description);
			if ($exCaption[1] != '') {
				$caption_menu = $exCaption[1];
			} else {
				$caption_menu = $permission->description;
			}
			$submenu[] = array(
				'uri'         => site_url().str_replace('.', '/', $namelow),
				'caption'     => $caption_menu,
			);
		}
		Template::set('submenu', $submenu);

		Template::set('users_id', $users_id);
		Template::set('pegawai_id', $pegawai_id);
        Template::set_view('dashboard/component/shortcut');
		Template::render();
    }

	public function shortcut_manage()
    {
        $this->auth->restrict('Profil.Profil.Index');
		$users_id   = $this->input->post('users_id');
		$pegawai_id = $this->input->post('pegawai_id');
		$role_id    = $this->input->post('role_id');

		$detail = $this->menu_shortcut_model->get_detail($users_id, $pegawai_id);
		Template::set('detail', $detail);

		Template::set('users_id', $users_id);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('role_id', $role_id);

		Template::set('toolbar_title', 'Manage Shortcut');
        Template::set_view('dashboard/component/shortcut_manage');
		Template::render();
    }

	public function shortcut_manage_save()
    {
        $this->auth->restrict('Profil.Profil.Index');
		$id      	   = $this->input->post('id');
		$users_id      = $this->input->post('users_id');
		$pegawai_id    = $this->input->post('pegawai_id');
		$permission_id = $this->input->post('permission_id');
		$jumlah        = COUNT($permission_id);

		if ($jumlah > 0) {
			$jsonArray = [];
			for ($i=0; $i < $jumlah; $i++) { 
				$jsonArray[] = [
					'permission_id' => $permission_id[$i],
				];
			}
			$jsonPermission = json_encode($jsonArray);

			$data = array(
				'users_id'      => $users_id,
				'pegawai_id'    => $pegawai_id,
				'permission_id' => $jsonPermission,
			);
	
			if ($id != '') {
				$this->db->where("id", $id);
				$hasil = $this->db->update("menu_shortcut", $data);
			} else {
				$hasil = $this->menu_shortcut_model->insert($data);
			}
			
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Shortcut telah berhasil disimpan';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Shortcut telah gagal disimpan';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Silahkan checklist terlebih dahulu menu yang akan anda jadikan shortcut';
		}
		
		die(json_encode($result));
    }

	public function log_perubahan()
    {
        $this->auth->restrict('Profil.Profil.Index');
		$tahun  = $this->input->post('tahun');
		$bulan  = $this->input->post('bulan');
		$tipe   = $this->input->post('tipe');
		$status = $this->input->post('status');

		$result = $this->crm_posts_model->get_list_posts_filter($bulan, $tahun, $tipe, $status);
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('bulan', $bulan);
		Template::set('tipe', $tipe);
		Template::set('status', $status);
        Template::set_view('dashboard/component/log_perubahan');
		Template::render();
    }

	public function pengumuman()
    {
        $this->auth->restrict('Profil.Profil.Index');
		$tahun  = $this->input->post('tahun');
		$bulan  = $this->input->post('bulan');
		$tipe   = $this->input->post('tipe');
		$status = $this->input->post('status');

		$result = $this->crm_posts_model->get_list_posts_filter($bulan, $tahun, $tipe, $status);
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('bulan', $bulan);
		Template::set('tipe', $tipe);
		Template::set('status', $status);
        Template::set_view('dashboard/component/pengumuman');
		Template::render();
    }

	// =========================================================================
    // FUNGSI KHUSUS ADMIN: Menarik Hari Libur dari API ke Database
    // =========================================================================
    public function tarik_hari_libur($tahun = null) 
    {
        // 1. Jika tahun tidak diisi di URL, gunakan tahun saat ini
        if ($tahun == null) {
            $tahun = date('Y'); 
        }

        // 2. URL API Nager.Date (Gratis & Tidak butuh API Key)
        $url = "https://date.nager.at/api/v3/PublicHolidays/" . $tahun . "/ID";
        
        // 3. Proses CURL untuk mengambil data
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        // Mematikan verifikasi SSL sementara jika di localhost sering error
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
        $response = curl_exec($ch);
        curl_close($ch);

        $holidays = json_decode($response);

        // 4. Masukkan ke Database jika API berhasil merespon
        if ($holidays) {
            $jumlah_masuk = 0;
            foreach ($holidays as $h) {
                // Cek agar tidak ada data ganda (Duplikat)
                $exists = $this->db->get_where('z_parameter_hari_libur', ['tanggal' => $h->date])->num_rows();
                
                if (!$exists) {
                    $data = array(
                        'tanggal'    => $h->date,
                        'keterangan' => $h->localName // Menggunakan nama libur versi Bahasa Indonesia
                    );
                    $this->db->insert('z_parameter_hari_libur', $data);
                    $jumlah_masuk++;
                }
            }
            echo "<h2><b style='color:green;'>SUKSES!</b></h2>";
            echo "Berhasil menarik API. <b>$jumlah_masuk</b> data libur baru untuk tahun <b>$tahun</b> telah disimpan ke database.";
            echo "<br><br><a href='".site_url('profil/dashboard')."'>Kembali ke Dashboard</a>";
        } else {
            echo "<h2><b style='color:red;'>GAGAL</b></h2>";
            echo "Gagal terhubung ke API. Pastikan internet lancar atau coba tahun yang lain.";
        }
    }

	public function moneva_summary()
    {
        if (!$this->input->is_ajax_request() && stripos((string) $this->input->get_request_header('Accept', true), 'text/html') !== false) {
            $this->session->keep_flashdata('message');
            redirect('profil/dashboard');
            return;
        }

        $this->output->set_content_type('application/json');

        $tahun  = $this->input->get('tahun', true);
        $bulan  = $this->input->get('bulan', true);
        $minggu = $this->input->get('minggu', true);

        $is_local    = in_array($_SERVER['HTTP_HOST'], array('localhost', '127.0.0.1'));
        $base_moneva = $is_local ? 'http://127.0.0.1:8000' : rtrim(base_url(), '/') . '/moneva';

        if (!empty($tahun) && !empty($bulan)) {
            $m_param = !empty($minggu) ? $minggu : 'ALL';
            $url     = $base_moneva . '/api/dashboard-moneva/' . rawurlencode($m_param) . '/' . rawurlencode($bulan) . '/' . rawurlencode($tahun) . '?format=json';
        } else {
            $url = $base_moneva . '/api/dashboard-moneva?format=json';
        }

        // Harus sama dengan $secret di Moneva_sso.php & SIMWAS_SSO_SECRET di .env MONEVA
        $secret = $is_local ? 'rahasia-lokal-untuk-tes' : 'Kementrans123!MonevaRahasia';

        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER     => array(
                'Accept: application/json',
                'X-Simwas-Key: ' . $secret,
            ),
        ));
        $response  = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_err  = curl_error($ch);
        curl_close($ch);

        if ($response === false || $http_code !== 200) {
            echo json_encode(array(
                'status'  => 'error',
                'message' => 'Gagal memuat data MONEVA' . ($curl_err ? ' (' . $curl_err . ')' : ' (HTTP ' . $http_code . ')'),
            ));
            return;
        }

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            echo json_encode(array(
                'status'  => 'error',
                'message' => 'Respons MONEVA bukan JSON valid (kemungkinan masih mengembalikan HTML). Cek posisi blok ?format=json di MonevaController.php.',
            ));
            return;
        }

        echo $response;
    }

    public function tlrhp_summary()
    {
        if (!$this->input->is_ajax_request() && stripos((string) $this->input->get_request_header('Accept', true), 'text/html') !== false) {
            $this->session->keep_flashdata('message');
            redirect('profil/dashboard');
            return;
        }

        $this->output->set_content_type('application/json');
        $kategori = strtolower((string) $this->input->get('kategori', true));
        if ($kategori === '') {
            $kategori = 'eksternal_bpk';
        }

        if ($kategori === 'eksternal_bpk') {
            $this->load->model('tlhp/audit_eksternal_model', 'audit_eksternal_model');
            $tahun_awal  = '2003';
            $tahun_akhir = date('Y') + 1;
            $eselon_id   = 'ALL';
            $satker_id   = 'ALL';

            $j_all = (int) $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', $eselon_id, $satker_id);
            $j_s1  = (int) $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 4, 'ALL', $eselon_id, $satker_id); // Sesuai
            $j_s2  = (int) $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 2, 'ALL', $eselon_id, $satker_id); // Belum Sesuai
            $j_s3  = (int) $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 1, 'ALL', $eselon_id, $satker_id); // Belum Di TL
            $j_s4  = (int) $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 3, 'ALL', $eselon_id, $satker_id); // TPTD

            $n_all = (float) $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', $eselon_id, $satker_id);
            $n_s1  = (float) $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 4, 'ALL', $eselon_id, $satker_id);
            $n_s2  = (float) $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 2, 'ALL', $eselon_id, $satker_id);
            $n_s3  = (float) $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 1, 'ALL', $eselon_id, $satker_id);
            $n_s4  = (float) $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 3, 'ALL', $eselon_id, $satker_id);

            $selesai = $j_s1 + $j_s4;
            $persen  = $j_all > 0 ? round(($selesai / $j_all) * 100, 2) : 0;

            echo json_encode(array(
                'status'       => 'ok',
                'kategori'     => 'eksternal_bpk',
                'label'        => 'Eksternal — BPK RI',
                'detail_url'   => site_url('tlhp/tlhp/bpk'),
                'has_data'     => ($j_all > 0),
                'persentase'   => $persen,
                'selesai'      => $selesai,
                'total_jumlah' => $j_all,
                'total_nilai'  => $n_all,
                'sesuai'       => array('jumlah' => $j_s1, 'nilai' => $n_s1),
                'belum_sesuai' => array('jumlah' => $j_s2, 'nilai' => $n_s2),
                'belum_tl'     => array('jumlah' => $j_s3, 'nilai' => $n_s3),
                'tptd'         => array('jumlah' => $j_s4, 'nilai' => $n_s4),
            ));
            return;
        }

        if ($kategori === 'internal') {
            $rows = $this->db->select("status, COUNT(id) AS jumlah, COALESCE(SUM(nilai), 0) AS nilai", false)
                ->from('z_audit_internal_tlhp_rekomendasi_satker')
                ->where('deleted', 0)
                ->group_by('status')
                ->get()
                ->result();

            $map = array(
                1 => array('jumlah' => 0, 'nilai' => 0.0),
                2 => array('jumlah' => 0, 'nilai' => 0.0),
                3 => array('jumlah' => 0, 'nilai' => 0.0),
                4 => array('jumlah' => 0, 'nilai' => 0.0),
            );
            $j_all = 0;
            $n_all = 0.0;
            foreach ($rows as $r) {
                $st = (int) $r->status;
                $j  = (int) $r->jumlah;
                $n  = (float) $r->nilai;
                $j_all += $j;
                $n_all += $n;
                if (isset($map[$st])) {
                    $map[$st]['jumlah'] += $j;
                    $map[$st]['nilai']  += $n;
                }
            }

            $selesai = $map[4]['jumlah'] + $map[3]['jumlah'];
            $persen  = $j_all > 0 ? round(($selesai / $j_all) * 100, 2) : 0;

            echo json_encode(array(
                'status'       => 'ok',
                'kategori'     => 'internal',
                'label'        => 'Internal — Inspektorat I & II',
                'detail_url'   => site_url('tlhp/tlhp/internal'),
                'has_data'     => ($j_all > 0),
                'empty_msg'    => 'Data rekapitulasi TLRHP Internal (Inspektorat I & II) belum tersedia atau sedang dalam tahap penyiapan.',
                'persentase'   => $persen,
                'selesai'      => $selesai,
                'total_jumlah' => $j_all,
                'total_nilai'  => $n_all,
                'sesuai'       => $map[4],
                'belum_sesuai' => $map[2],
                'belum_tl'     => $map[1],
                'tptd'         => $map[3],
            ));
            return;
        }

        echo json_encode(array(
            'status'       => 'ok',
            'kategori'     => 'eksternal_bpkp',
            'label'        => 'Eksternal — BPKP',
            'detail_url'   => site_url('tlhp/tlhp/bpkp'),
            'has_data'     => false,
            'empty_msg'    => 'Data rekapitulasi TLRHP Eksternal BPKP sedang dalam tahap penyiapan.',
            'persentase'   => 0,
            'selesai'      => 0,
            'total_jumlah' => 0,
            'total_nilai'  => 0,
            'sesuai'       => array('jumlah' => 0, 'nilai' => 0),
            'belum_sesuai' => array('jumlah' => 0, 'nilai' => 0),
            'belum_tl'     => array('jumlah' => 0, 'nilai' => 0),
            'tptd'         => array('jumlah' => 0, 'nilai' => 0),
        ));
    }
}