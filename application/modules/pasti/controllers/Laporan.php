<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan extends Cms_Controller {

	var $module_path = '/pasti';
	var $controller_path = '/laporan';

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

    public function rating() 
	{
		$this->auth->restrict('Pasti.Laporan.Rating');

        $list_status['ALL'] = 'Pilih Semua';
        $query_status = $this->db->query("SELECT * FROM z_pasti_master_status WHERE deleted = 0 ORDER BY id")->result();
        foreach ($query_status as $row) { $list_status[$row->id] = $row->nama; }
        Template::set('list_status', $list_status);

        $list_pegawai['ALL'] = 'Pilih Semua';
        $query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 ORDER BY nama")->result();
        foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
        Template::set('list_pegawai', $list_pegawai);

        $list_inspektorat['ALL'] = 'Pilih Semua';
        $query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY kode")->result();
        foreach ($query_inspektorat as $row) { $list_inspektorat[$row->id] = $row->nama; }
        Template::set('list_inspektorat', $list_inspektorat);

        $list_prioritas['ALL'] = 'Pilih Semua';
        $query_prioritas = $this->db->query("SELECT * FROM z_pasti_master_prioritas WHERE deleted = 0 ORDER BY id")->result();
        foreach ($query_prioritas as $row) { $list_prioritas[$row->id] = $row->nama; }
        Template::set('list_prioritas', $list_prioritas);

        $pegawai = $this->pasti_layanan_model->get_data_pegawai($this->auth->user_id());
        Template::set('pegawai', $pegawai);
       
		Template::set('toolbar_title', 'Rekap Rating Tiket');
		Template::render('wide_simwas');
	}

    public function rating_list() 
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
        $satker_id     = $this->input->post('satker_id');
        $tags          = $this->input->post('tags');
        
        $result = $this->pasti_tiket_model->get_monitoring_list($pegawai_id, $tanggal_awal, $tanggal_akhir, $status, $status_tiket, $respon, $prioritas, $assign, $satker_id, $tags);
        Template::set('result', $result);
       
        Template::set('status_tiket', $status_tiket);
		Template::render();
	}
}