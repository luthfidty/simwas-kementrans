<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bangkom extends Cms_Controller {

	var $module_path = '/ewai';
	var $controller_path = '/bangkom';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('users_model', null, true);
		$this->load->model('users_pengajuan_model', null, true);
		$this->load->model('manajemen_auditor_model', null, true);
		$this->load->model('manajemen_auditor_eksternal_model', null, true);
		$this->load->model('manajemen_auditee_model', null, true);
		$this->load->model('wai_struktur_organisasi_model', null, true);
		$this->load->model('wai_ak_model', null, true);
		$this->load->model('wai_ak_detail_model', null, true);
		$this->load->model('wai_ak_kenaikan_model', null, true);
		$this->load->model('wai_ak_forecasting_model', null, true);
		$this->load->model('wai_peta_jabatan_model', null, true);
		$this->load->model('wai_kp_reguler_model', null, true);
		$this->load->model('wai_diklat_model', null, true);

		$this->load->model('wai_kategori_kompetensi_model', null, true);
		$this->load->model('wai_subkategori_kompetensi_model', null, true);
		$this->load->model('wai_jenis_kompetensi_model', null, true);
		$this->load->model('wai_subjenis_kompetensi_model', null, true);
		$this->load->model('wai_kompetensi_model', null, true);
		$this->load->model('wai_saran_kompetensi_model', null, true);

		$this->load->model('wai_kelompok_kompetensi_model', null, true);
		$this->load->model('wai_subkelompok_kompetensi_model', null, true);
		$this->load->model('wai_gap_kompetensi_model', null, true);
		$this->load->model('wai_gap_kompetensi_detail_model', null, true);
	}

    public function statistik_diklat()
	{
		$this->auth->restrict('Ewai.Bangkom.Statistik_diklat');

        $list_status_pegawai['ALL'] = 'Pilih Semua';
        $query = $this->db->query("SELECT * FROM z_manajemen_auditor_api WHERE deleted = 0 AND pendidikan != '' AND users_id != 0 GROUP BY status_pegawai ORDER BY status_pegawai")->result();
		foreach ($query as $row) { $list_status_pegawai[$row->status_pegawai] = $row->status_pegawai; }

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y',strtotime('-25 years')) => date('Y',strtotime('-25 years')),
			date('Y',strtotime('-24 years')) => date('Y',strtotime('-24 years')),
			date('Y',strtotime('-23 years')) => date('Y',strtotime('-23 years')),
			date('Y',strtotime('-22 years')) => date('Y',strtotime('-22 years')),
			date('Y',strtotime('-21 years')) => date('Y',strtotime('-21 years')),
			date('Y',strtotime('-20 years')) => date('Y',strtotime('-20 years')),
			date('Y',strtotime('-19 years')) => date('Y',strtotime('-19 years')),
			date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
			date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
			date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
			date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
			date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
			date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
			date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
			date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
			date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
			date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
			date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
			date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
			date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
			date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
			date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('list_status_pegawai', $list_status_pegawai);
		Template::set('toolbar_title', 'Statistik Diklat Perkategori');
		Template::render('materialize');
	}

    public function statistik_diklat_kategori()
	{
		$this->auth->restrict('Ewai.Bangkom.Statistik_diklat');

		$status_pegawai = $this->input->post('status_pegawai');
		$tahun 			= $this->input->post('tahun');

		$this->db->select("a.kategori, COUNT(distinct a.id) as jumlah, SUM(a.jumlah_jam) as jam_pelajaran", false);
		$this->db->from("z_wai_diklat a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		if ($status_pegawai != 'ALL') {
			$this->db->where("b.status_pegawai", $status_pegawai);
		}
		if ($tahun != 'ALL') {
			$this->db->where("YEAR(a.tgl_mulai)", $tahun);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tgl_mulai !=", null);
		$this->db->group_by("a.kategori");
		$per_kategori = $this->db->get()->result();
		Template::set('per_kategori', $per_kategori);

		Template::set_view('ewai/bangkom/statistik_diklat_kategori');
		Template::render();
	}


    public function statistik_diklat_satker()
	{
		$this->auth->restrict('Ewai.Bangkom.Statistik_diklat');

		$status_pegawai = $this->input->post('status_pegawai');
		$tahun 			= $this->input->post('tahun');

		$this->db->select("c.nama as satuan_kerja, COUNT(distinct a.id) as jumlah, SUM(a.jumlah_jam) as jam_pelajaran", false);
		$this->db->from("z_wai_diklat a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.inspektorat_id = c.id AND c.deleted = 0");
		if ($status_pegawai != 'ALL') {
			$this->db->where("b.status_pegawai", $status_pegawai);
		}
		if ($tahun != 'ALL') {
			$this->db->where("YEAR(a.tgl_mulai)", $tahun);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tgl_mulai !=", null);
		$this->db->group_by("c.id");
		$per_satker = $this->db->get()->result();
		Template::set('per_satker', $per_satker);

		Template::set_view('ewai/bangkom/statistik_diklat_satker');
		Template::render();
	}
	
	public function riwayat_kompetensi() 
	{
		$this->auth->restrict('Ewai.Bangkom.Riwayat_kompetensi');
		$users_id = $this->uri->segment(4);

		$this->db->select("a.*, b.nama as satker, c.nama as timker", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id AND c.deleted = 0","LEFT");
		if ($users_id != '') {
			$this->db->where("a.users_id", $users_id);
		} else {
			$this->db->where("a.users_id", $this->auth->user_id());
		}
		$users = $this->db->get()->row();
		Template::set('users', $users);

		Template::set('users_id', $users_id);
		Template::set('toolbar_title', 'Riwayat Kompetensi a.n. <b style="color:#8c52ff;">'.$users->nama.'</b>');
		Template::render('materialize');
	}
	
	public function riwayat_kompetensi_cascading() 
	{
		$this->auth->restrict('Ewai.Bangkom.Riwayat_kompetensi');
		$nip = $this->input->post('nip');

        $result = $this->wai_kategori_kompetensi_model->get_list();
        Template::set('result', $result);

        Template::set('nip', $nip);
		Template::render();
	}

	public function riwayat_kompetensi_detail() 
	{
		$this->auth->restrict('Ewai.Bangkom.Riwayat_kompetensi');
		$nip 		   = $this->input->post('nip');
		$kompetensi_id = $this->input->post('kompetensi_id');

		$result = $this->wai_diklat_model->get_kompetensi_pegawai($nip, $kompetensi_id);
        Template::set('result', $result);

		$kompetensi = $this->wai_kompetensi_model->get_detail($kompetensi_id);
		Template::set('kompetensi', $kompetensi);

		$kategori = $this->wai_kategori_kompetensi_model->get_detail($kompetensi->kategori_id);
		Template::set('kategori', $kategori);

		$subkategori = $this->wai_subkategori_kompetensi_model->get_detail($kompetensi->subkategori_id);
		Template::set('subkategori', $subkategori);

		$jenis = $this->wai_jenis_kompetensi_model->get_detail($kompetensi->jenis_id);
		Template::set('jenis', $jenis);

		$subjenis = $this->wai_subjenis_kompetensi_model->get_detail($kompetensi->subjenis_id);
		Template::set('subjenis', $subjenis);

        Template::set('nip', $nip);
        Template::set('kompetensi_id', $kompetensi_id);
		Template::render();
	}

	public function penilaian_kompetensi() {
		$this->auth->restrict('Ewai.Bangkom.Penilaian_kompetensi');
		$users_id = $this->uri->segment(4);
		$tahun    = date('Y');

		$this->db->select("a.*, b.nama as satker, c.nama as timker", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id AND c.deleted = 0","LEFT");
		if ($users_id != '') {
			$this->db->where("a.users_id", $users_id);
		} else {
			$this->db->where("a.users_id", $this->auth->user_id());
		}
		$users = $this->db->get()->row();
		Template::set('users', $users);

		$list_tahun = array(
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
		);
		Template::set('list_tahun', $list_tahun);

        $kelompok = $this->wai_kelompok_kompetensi_model->get_list();
		foreach ($kelompok as $row) { $list_kelompok[$row->id] = $row->nama; }
		Template::set('list_kelompok', $list_kelompok);

		Template::set('users_id', $users_id);
		Template::set('tahun', $tahun);
		Template::set('toolbar_title', 'Penilaian Kompetensi a.n. <b style="color:#8c52ff;">'.$users->nama.'</b>');
		Template::render('materialize');
	}

	public function penilaian_kompetensi_content() {
		$this->auth->restrict('Ewai.Bangkom.Penilaian_kompetensi');
		$tahun 	  	 = $this->input->post('tahun');
		$kelompok_id = $this->input->post('kelompok_id');
		$nip    	 = $this->input->post('nip');
		$nama    	 = $this->input->post('nama');
		$jabatan   	 = $this->input->post('jabatan');

        $kelompok = $this->wai_kelompok_kompetensi_model->get_detail($kelompok_id);
		Template::set('kelompok', $kelompok);

		$header = $this->wai_gap_kompetensi_model->get_detail_by_pegawai($tahun, $nip);
		Template::set('header', $header);

		$target = $this->wai_gap_kompetensi_detail_model->get_list_by_matriks($header->id, $kelompok_id, '0', 'TARGET');
		Template::set('target', $target);

		$subkelompok = $this->wai_subkelompok_kompetensi_model->get_list_by_kelompok_jabatan($kelompok_id, $header->jabatan_id);
		Template::set('subkelompok', $subkelompok);
		
		Template::set('tahun', $tahun);
		Template::set('kelompok_id', $kelompok_id);
		Template::set('nip', $nip);
		Template::set('nama', $nama);
		Template::set('jabatan', $jabatan);
		Template::render();
	}

	public function penilaian_kompetensi_saran() {
		$this->auth->restrict('Ewai.Bangkom.Penilaian_kompetensi');
		$nip = $this->input->post('nip');

        $result_sdm = $this->wai_saran_kompetensi_model->get_list(2, $nip, 'ALL');
		Template::set('result_sdm', $result_sdm);

		$result_pegawai = $this->wai_saran_kompetensi_model->get_list(1, $nip, 'ALL');
		Template::set('result_pegawai', $result_pegawai);
		
		Template::set('nip', $nip);
		Template::render();
	}
	
	public function penilaian_kompetensi_saran_form() 
	{
		$this->auth->restrict('Ewai.Bangkom.Penilaian_kompetensi');

		$id       = $this->input->post('id');
		$nip      = $this->input->post('nip');
		$kategori = 1;
		$detail   = $this->wai_saran_kompetensi_model->get_detail($id);
		Template::set('id', $id);
		Template::set('nip', $nip);
		Template::set('kategori', $kategori);
		Template::set('detail', $detail);

        Template::set('toolbar_title', 'Ajukan Saran Pengembangan Kompetensi');
		Template::render();
	}

	public function penilaian_kompetensi_saran_save() 
	{
		$this->auth->restrict('Ewai.Bangkom.Penilaian_kompetensi');
		$id                   = $this->input->post('id');
		$nip                  = $this->input->post('nip');
		$kategori             = $this->input->post('kategori');
		$program_pengembangan = $this->input->post('program_pengembangan');
		$provider             = $this->input->post('provider');
		$link_tautan          = $this->input->post('link_tautan');

        $data = array(
            'nip'                  => $nip,
            'kategori'             => $kategori,
            'program_pengembangan' => $program_pengembangan,
            'provider'             => $provider,
            'link_tautan'          => $link_tautan
        );

        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_saran_kompetensi", $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_saran_kompetensi_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data saran kompetensi berhasil diajukan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data saran kompetensi gagal diajukan';
        }

        die(json_encode($result));
	}

	public function penilaian_kompetensi_saran_delete()
    {
		$this->auth->restrict('Ewai.Bangkom.Penilaian_kompetensi');
		$id  = $this->input->post('id');
		$cek = $this->wai_saran_kompetensi_model->get_detail($id);
        if ($cek) {
            $data['deleted']           = 1;
            $data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_saran_kompetensi", $data);
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Data saran kompetensi berhasil dihapus';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data saran kompetensi gagal dihapus';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data saran kompetensi tidak tersedia atau sudah dihapus';
        }

        die(json_encode($result));
    }
	// Fungsi untuk menampilkan halaman form input
    public function form_diklat() 
    {
        $this->auth->restrict('Ewai.Bangkom.Riwayat_kompetensi');

        // --- KUNCI KEAMANAN ROLE ---
        $allowed_roles = array(1, 4, 6); 
        if (!in_array($this->auth->role_id(), $allowed_roles)) {
            Template::set_message('Akses Ditolak! Anda tidak memiliki izin untuk membuka halaman ini.', 'error');
            Template::redirect('/ewai/bangkom/statistik_diklat');
        }
        // ---------------------------

        // 1. MENGAMBIL DATA PEGAWAI DARI DATABASE
        $this->db->select('nip, nama');
        $this->db->from('z_manajemen_auditor');
        // Jangan tampilkan data yang sudah dihapus (opsional jika ada kolom deleted)
        // $this->db->where('deleted', 0); 
        $this->db->order_by('nama', 'ASC'); // Urutkan berdasarkan nama abjad A-Z
        $list_pegawai = $this->db->get()->result();
        
        // 2. KIRIM DATA KE VIEW
        Template::set('list_pegawai', $list_pegawai);

        Template::set('toolbar_title', 'Input Riwayat Diklat Baru');
        Template::render('materialize'); 
    }

    // Fungsi untuk memproses penyimpanan ke database
    public function save_diklat() 
    {
        $this->auth->restrict('Ewai.Bangkom.Riwayat_kompetensi');

		// --- KUNCI KEAMANAN ROLE ---
        $allowed_roles = array(1, 4, 6); 
        if (!in_array($this->auth->role_id(), $allowed_roles)) {
            Template::set_message('Akses Ditolak! Anda tidak memiliki izin untuk menyimpan data.', 'error');
            Template::redirect('/ewai/bangkom/statistik_diklat');
        }
        // ---------------------------

        // Menangkap data dari form input
        $nip         = $this->input->post('nip');
        $kategori    = $this->input->post('kategori');
        $jumlah_jam  = $this->input->post('jumlah_jam');
        $tgl_mulai   = $this->input->post('tgl_mulai');
        $tgl_selesai = $this->input->post('tgl_selesai');

        // Menyusun array untuk diinsert ke database
        $data = array(
            'nip'              => $nip,
            'kategori'         => $kategori,
            'jumlah_jam'       => $jumlah_jam,
            'tgl_mulai'        => $tgl_mulai,
            'tgl_selesai'      => $tgl_selesai,
            'deleted'          => 0,
            'created_by'       => $this->auth->user_id(),
            'created_on'       => date('Y-m-d H:i:s', time())
        );

        // Menyimpan ke tabel z_wai_diklat
        $hasil = $this->db->insert('z_wai_diklat', $data);

        if ($hasil) {
            Template::set_message('Data riwayat diklat berhasil ditambahkan!', 'success');
        } else {
            Template::set_message('Gagal menyimpan data. Silakan coba lagi.', 'error');
        }

        // Kembali ke halaman statistik atau halaman riwayat
        Template::redirect('/ewai/bangkom/statistik_diklat'); 
    }

	public function statistik_diklat_saya()
    {
        // Menggunakan hak akses umum yang dimiliki semua auditor
        $this->auth->restrict('Ewai.Bangkom.Riwayat_kompetensi'); 

        // Ambil data diri user (NIP dan Nama) yang sedang login
        $this->db->select("nip, nama");
        $this->db->where("users_id", $this->auth->user_id());
        $pegawai = $this->db->get("z_manajemen_auditor")->row();
        Template::set('pegawai', $pegawai);

        Template::set('toolbar_title', 'Statistik Diklat Saya');
        Template::render('materialize');
    }

    public function statistik_diklat_saya_kategori()
    {
        $tahun = $this->input->post('tahun');
        $nip   = $this->input->post('nip');

        $this->db->select("kategori, COUNT(distinct id) as jumlah, SUM(jumlah_jam) as jam_pelajaran", false);
        $this->db->from("z_wai_diklat");
        $this->db->where("nip", $nip); // Filter khusus NIP user login
        $this->db->where("deleted", 0);
        
        if ($tahun != 'ALL') {
            $this->db->where("YEAR(tgl_mulai)", $tahun);
        }
        $this->db->group_by("kategori");
        $per_kategori = $this->db->get()->result();
        
        Template::set('per_kategori', $per_kategori);
        
        // Kita "reuse" (pakai ulang) view chart bawaan yang sudah ada agar hemat kodingan!
        Template::set_view('ewai/bangkom/statistik_diklat_kategori'); 
        Template::render();
    }
}
