<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends Cms_Controller {

	var $module_path = '/pasti';
	var $controller_path = '/dashboard';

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

    public function index()
    {
        $this->auth->restrict('Pasti.Pasti.Index');

        $pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        Template::set('pegawai', $pegawai);
        
        $query_layanan = $this->db->query("SELECT * FROM z_pasti_layanan WHERE deleted = 0 ORDER BY id")->result();
        foreach ($query_layanan as $row) { $list_layanan[$row->id] = $row->nama; }
        Template::set('list_layanan', $list_layanan);

        $list_bulan = array(
			'ALL' => 'Semua Bulan', 
			'01'  => 'Januari', 
			'02'  => 'Februari', 
			'03'  => 'Maret', 
			'04'  => 'April', 
			'05'  => 'Mei', 
			'06'  => 'Juni', 
			'07'  => 'Juli', 
			'08'  => 'Agustus', 
			'09'  => 'September', 
			'10'  => 'Oktober', 
			'11'  => 'November', 
			'12'  => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);

		$list_tahun = array(
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);
        
		Template::set('toolbar_title', 'Dashboard PASTI ITJEN');
		Template::render();
    }

    public function bantuan() 
	{
		$this->auth->restrict('Pasti.Pasti.Index');

        $result = $this->pasti_layanan_model->get_list();
        Template::set('result', $result);

        $pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        Template::set('pegawai', $pegawai);

        // Rating
        $cek_rating = $this->pasti_tiket_rating_model->cek_rating_pegawai($pegawai->id, '0');
        Template::set('cek_rating', $cek_rating);

		Template::set('toolbar_title', 'Pusat Informasi Dan Solusi Seputar Sistem Informasi');
		Template::render();
	}

    public function tiket() 
	{
		$this->auth->restrict('Pasti.Pasti.Index');

        $pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        Template::set('pegawai', $pegawai);

        $list_status['ALL'] = 'Pilih Semua';
        $query_status = $this->db->query("SELECT * FROM z_pasti_master_status WHERE deleted = 0 ORDER BY id")->result();
        foreach ($query_status as $row) { $list_status[$row->id] = $row->nama; }
        Template::set('list_status', $list_status);
       
		Template::set('toolbar_title', 'Tiket Saya');
		Template::render('wide_simwas');
	}

    public function tiket_list() 
	{
		$this->auth->restrict('Pasti.Pasti.Index');
        $pegawai_id    = $this->input->post('pegawai_id');
        $tanggal_awal  = $this->input->post('tanggal_awal');
        $tanggal_akhir = $this->input->post('tanggal_akhir');
        $status        = $this->input->post('status');
        $status_tiket  = $this->input->post('status_tiket');
        $respon        = $this->input->post('respon');
        $prioritas     = $this->input->post('prioritas');
        $assign        = $this->input->post('assign');

        $result = $this->pasti_tiket_model->get_my_list($pegawai_id, $tanggal_awal, $tanggal_akhir, $status, $status_tiket, $respon, $prioritas, $assign);
        Template::set('result', $result);
       
        Template::set('status_tiket', $status_tiket);
		Template::set('toolbar_title', 'Tiket Saya');
		Template::render();
	}

    public function statistik() 
	{
		$this->auth->restrict('Pasti.Pasti.Index');

        $pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        Template::set('pegawai', $pegawai);
        
        $query_layanan = $this->db->query("SELECT * FROM z_pasti_layanan WHERE deleted = 0 ORDER BY id")->result();
        foreach ($query_layanan as $row) { $list_layanan[$row->id] = $row->nama; }
        Template::set('list_layanan', $list_layanan);

        $list_bulan = array(
			'ALL' => 'Semua Bulan', 
			'01'  => 'Januari', 
			'02'  => 'Februari', 
			'03'  => 'Maret', 
			'04'  => 'April', 
			'05'  => 'Mei', 
			'06'  => 'Juni', 
			'07'  => 'Juli', 
			'08'  => 'Agustus', 
			'09'  => 'September', 
			'10'  => 'Oktober', 
			'11'  => 'November', 
			'12'  => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);

		$list_tahun = array(
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);
        
		Template::set('toolbar_title', 'Data Statistik');
		Template::render('wide_simwas');
	}

    public function statistik_status()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $layanan_id = $this->input->post('layanan_id');
        $bulan      = $this->input->post('bulan');
        $tahun      = $this->input->post('tahun');

        $result_all     = $this->pasti_tiket_model->get_statistik_tiket_status($layanan_id, $bulan, $tahun, 'ALL', 'ALL');
        $result_pending = $this->pasti_tiket_model->get_statistik_tiket_status($layanan_id, $bulan, $tahun, 'PENDING', 'ALL');
        $result_proses  = $this->pasti_tiket_model->get_statistik_tiket_status($layanan_id, $bulan, $tahun, 'PROSES', 'ALL');
        $result_selesai = $this->pasti_tiket_model->get_statistik_tiket_status($layanan_id, $bulan, $tahun, 'SELESAI', 'ALL');
        Template::set('result_all', $result_all);
        Template::set('result_pending', $result_pending);
        Template::set('result_proses', $result_proses);
        Template::set('result_selesai', $result_selesai);

        $result = array(
            'all'     => COUNT($result_all),
            'pending' => COUNT($result_pending),
            'proses'  => COUNT($result_proses),
            'selesai' => COUNT($result_selesai),
        );
		Template::set('result', $result);

		Template::set('layanan_id', $layanan_id);
		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
        Template::set_view('dashboard/statistik/statistik_status');
		Template::render();
    }

    public function statistik_kategori()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $layanan_id = $this->input->post('layanan_id');
        $bulan      = $this->input->post('bulan');
        $tahun      = $this->input->post('tahun');

        $kategori   = $this->pasti_master_kategori_model->get_list($layanan_id);
		Template::set('kategori', $kategori);

		Template::set('layanan_id', $layanan_id);
		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
        Template::set_view('dashboard/statistik/statistik_kategori');
		Template::render();
    }

    public function statistik_tahun()
    {
        $this->auth->restrict('Pasti.Pasti.Index');
        $layanan_id = $this->input->post('layanan_id');
        $tahun      = $this->input->post('tahun');

        $list_bulan = array(
			'01'  => 'Januari', 
			'02'  => 'Februari', 
			'03'  => 'Maret', 
			'04'  => 'April', 
			'05'  => 'Mei', 
			'06'  => 'Juni', 
			'07'  => 'Juli', 
			'08'  => 'Agustus', 
			'09'  => 'September', 
			'10'  => 'Oktober', 
			'11'  => 'November', 
			'12'  => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);

        Template::set('layanan_id', $layanan_id);
        Template::set('tahun', $tahun);
        Template::set_view('dashboard/statistik/statistik_tahun');
        Template::render();
    }

    public function statistik_rating_layanan()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $layanan_id = $this->input->post('layanan_id');
        $bulan      = $this->input->post('bulan');
        $tahun      = $this->input->post('tahun');

        $result     = $this->pasti_tiket_model->get_statistik_rating_layanan($layanan_id, $bulan, $tahun);
		Template::set('result', $result);

        $ratings = [
            5 => 0,
            4 => 0,
            3 => 0,
            2 => 0,
            1 => 0,
        ];

        foreach ($result as $row) {
            $rating = (int) $row['rating'];
            $total  = (int) $row['total'];
            if (isset($ratings[$rating])) {
                $ratings[$rating] = $total;
            }
        }
		Template::set('ratings', $ratings);
        
        // Total review
        $total_reviews = array_sum($ratings);
		Template::set('total_reviews', $total_reviews);
        
        // Hitung rata-rata
        $total_score = 0;
        foreach ($ratings as $rate => $count) {
            $total_score += $rate * $count;
        }
        $average_rating = $total_reviews > 0 ? round($total_score / $total_reviews, 1) : 0;
		Template::set('average_rating', $average_rating);

		Template::set('layanan_id', $layanan_id);
		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
        Template::set_view('dashboard/statistik/statistik_rating_layanan');
		Template::render();
    }

    public function statistik_rating_agen()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $layanan_id = $this->input->post('layanan_id');
        $bulan      = $this->input->post('bulan');
        $tahun      = $this->input->post('tahun');

        $result     = $this->pasti_tiket_model->get_statistik_rating_agen($layanan_id, $bulan, $tahun);
		Template::set('result', $result);

		Template::set('layanan_id', $layanan_id);
		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
        Template::set_view('dashboard/statistik/statistik_rating_agen');
		Template::render();
    }

    public function statistik_pelapor()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $layanan_id = $this->input->post('layanan_id');
        $bulan      = $this->input->post('bulan');
        $tahun      = $this->input->post('tahun');

        $result     = $this->pasti_tiket_model->get_statistik_pelapor($layanan_id, $bulan, $tahun);
		Template::set('result', $result);

		Template::set('layanan_id', $layanan_id);
		Template::set('bulan', $bulan);
		Template::set('tahun', $tahun);
        Template::set_view('dashboard/statistik/statistik_pelapor');
		Template::render();
    }

    public function statistik_proses()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $layanan_id = $this->input->post('layanan_id');
        $status     = $this->input->post('status');
        $result     = $this->pasti_tiket_model->get_statistik_proses($layanan_id, 'ALL', $status);
        Template::set('result', $result);
        Template::set('layanan_id', $layanan_id);
        Template::set('status', $status);
        Template::set_view('dashboard/statistik/statistik_proses');
		Template::render();
    }

    public function statistik_myticket()
    {
		$this->auth->restrict('Pasti.Pasti.Index');
        $layanan_id = $this->input->post('layanan_id');
        $pegawai_id = $this->input->post('pegawai_id');
        $status     = $this->input->post('status');
        $result     = $this->pasti_tiket_model->get_statistik_proses($layanan_id, $pegawai_id, $status);
        Template::set('result', $result);
        Template::set('layanan_id', $layanan_id);
        Template::set('pegawai_id', $pegawai_id);
        Template::set('status', $status);
        Template::set_view('dashboard/statistik/statistik_myticket');
		Template::render();
    }
}