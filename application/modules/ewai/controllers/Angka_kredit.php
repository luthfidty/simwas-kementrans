<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Angka_kredit extends Cms_Controller {

	var $module_path = '/ewai';
	var $controller_path = '/angka_kredit';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
    $this->load->model('ak_model', null, true);
    $this->load->model('parameter_ak_unsur_model', null, true);
    $this->load->model('parameter_ak_unsur_sub_model', null, true);
		$this->load->model('parameter_ak_unsur_sub_butir_model', null, true);
    $this->load->model('parameter_ak_unsur_sub_butir_mapping_model', null, true);
    $this->load->model('parameter_ak_satuan_output_model', null, true);
	}

  public function manage()
  {
    $this->auth->restrict('Ewai.Angka_kredit.Manage');

    // $this->db->select("*", false);
		// $this->db->from("z_manajemen_auditor");
		// $this->db->where("users_id",$this->auth->user_id());
		// $users = $this->db->get()->row();
		// Template::set('users', $users);

    // $auditor_id    = $users->id;
    $auditor_id    = 64;
    $tanggal_awal  = date('Y-01-01');
    $tanggal_akhir = date('Y-12-t');
    $tipe_id       = 'ALL';
		$sub_tipe_id   = 'ALL';

    $this->db->select("a.*, a.nama as auditor_nama, b.nama as jabatan_nama", false);
    $this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_jabatan b","a.jabatan_auditor_id = b.id","LEFT");
		$this->db->where("a.id", $auditor_id);
		$users = $this->db->get()->row();
		Template::set('users', $users);

		$list_tipe['ALL'] = 'Pilih Semua';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe[$row->id] = $row->nama; }
		Template::set('list_tipe', $list_tipe);

    $list_sub_tipe['ALL'] = 'Pilih Semua';
    Template::set('list_sub_tipe', $list_sub_tipe);

    Template::set('auditor_id', $auditor_id);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('tipe_id', $tipe_id);
    Template::set('sub_tipe_id', $sub_tipe_id);
    Template::set('toolbar_title','Pengelolaan Angka Kredit');
		Template::render('wide_simwas');
  }

  public function manage_list()
  {
    $this->auth->restrict('Ewai.Angka_kredit.Manage');
    $auditor_id    = base64_decode($this->uri->segment(4));
    $tanggal_awal  = base64_decode($this->uri->segment(5));
    $tanggal_akhir = base64_decode($this->uri->segment(6));
    $tipe_id       = base64_decode($this->uri->segment(7));
    $sub_tipe_id   = base64_decode($this->uri->segment(8));

    $result = $this->ak_model->get_penugasan_list($auditor_id, $tanggal_awal, $tanggal_akhir, $tipe_id, $sub_tipe_id);
    Template::set('result', $result);

    Template::set('auditor_id', $auditor_id);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('tipe_id', $tipe_id);
    Template::set('sub_tipe_id', $sub_tipe_id);
		Template::render();
  }

  public function manage_add()
  {
    $this->auth->restrict('Ewai.Angka_kredit.Manage');
    $internal_id        = base64_decode($this->uri->segment(4));
    $auditor_id         = base64_decode($this->uri->segment(5));
    $unsur_sub_butir_id = base64_decode($this->uri->segment(6));

    $result = $this->ak_model->get_penugasan_detail($internal_id, $auditor_id);
    Template::set('result', $result);

    Template::set('internal_id', $internal_id);
    Template::set('auditor_id', $auditor_id);
    Template::set('unsur_sub_butir_id', $unsur_sub_butir_id);
    Template::set('toolbar_title','Pengajuan Usulan Penetapan Angka Kredit');
		Template::render();
  }

  public function manage_list_butir()
  {
    $this->auth->restrict('Ewai.Angka_kredit.Manage');
    $internal_id        = base64_decode($this->uri->segment(4));
    $auditor_id         = base64_decode($this->uri->segment(5));
    $unsur_sub_butir_id = base64_decode($this->uri->segment(6));
    $action             = base64_decode($this->uri->segment(7));

    $result = $this->ak_model->get_penugasan_detail($internal_id, $auditor_id);
    Template::set('result', $result);

    $posisi_id = $result->posisi_id;
    Template::set('posisi_id', $posisi_id);

    $jabatan_id = $result->jabatan_id;
    Template::set('jabatan_id', $jabatan_id);

    $butir_kegiatan = $this->ak_model->get_butir_penugasan($jabatan_id, $posisi_id, $unsur_sub_butir_id);
    Template::set('butir_kegiatan', $butir_kegiatan);

    Template::set('internal_id', $internal_id);
    Template::set('auditor_id', $auditor_id);
    Template::set('unsur_sub_butir_id', $unsur_sub_butir_id);
    Template::set('action', $action);
		Template::render();
  }

  public function manage_change_butir()
  {
    $this->auth->restrict('Ewai.Angka_kredit.Manage');
    $unsur_sub_butir_id = base64_decode($this->uri->segment(4));

    $hasil = $this->parameter_ak_unsur_sub_butir_model->get_detail($unsur_sub_butir_id);

    if ($hasil) {
      $result['unsur_id']            = $hasil->unsur_id;
      $result['unsur_sub_id']        = $hasil->unsur_sub_id;
      $result['unsur_sub_butir_id']  = $hasil->id;
			$result['satuan_angka_kredit'] = $hasil->angka_kredit * 1;
		} else {
      $result['unsur_id']            = 0;
      $result['unsur_sub_id']        = 0;
			$result['unsur_sub_butir_id']  = 0;
      $result['satuan_angka_kredit'] = 0;
		}

		die(json_encode($result));
  }

  public function manage_form()
  {
    $this->auth->restrict('Ewai.Angka_kredit.Manage');
    $internal_id        = base64_decode($this->uri->segment(4));
    $auditor_id         = base64_decode($this->uri->segment(5));
    $unsur_sub_butir_id = base64_decode($this->uri->segment(6));

    $result = $this->ak_model->get_penugasan_detail($internal_id, $auditor_id);
    Template::set('result', $result);

    $posisi_id = $result->posisi_id;
    Template::set('posisi_id', $posisi_id);

    $jabatan_id = $result->jabatan_id;
    Template::set('jabatan_id', $jabatan_id);

    $butir_kegiatan = $this->ak_model->get_butir_penugasan($jabatan_id, $posisi_id, $unsur_sub_butir_id);
    Template::set('butir_kegiatan', $butir_kegiatan);

    $list_atasan_langsung[''] = 'Pilih Atasan Langsung';
		$query_atasan_langsung = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 ORDER BY nama")->result();
		foreach ($query_atasan_langsung as $row) { $list_atasan_langsung[$row->nip] = $row->nama; }
		Template::set('list_atasan_langsung', $list_atasan_langsung);

    $persentase = 100;
    Template::set('persentase', $persentase);

    $list_jenis = array(
    	'0' => 'Pilih Satu',
    	'1' => 'REGULER',
    	'2' => 'RDK',
    );
    Template::set('list_jenis', $list_jenis);

    Template::set('internal_id', $internal_id);
    Template::set('auditor_id', $auditor_id);
    Template::set('unsur_sub_butir_id', $unsur_sub_butir_id);
		Template::render();
  }
}
