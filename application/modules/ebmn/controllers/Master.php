<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Master extends Cms_Controller {
  
  var $module_path = '/ebmn';
  var $controller_path = '/master';
  
  //--------------------------------------------------------------------
  
  public function __construct()
  {
    parent::__construct();
    $this->load->model('bmn_model', null, true);
    $this->load->model('bmn_master_barang_model', null, true);
    $this->load->model('bmn_master_gambar_model', null, true);
    $this->load->model('bmn_aset_tik_model', null, true);
    $this->load->model('bmn_aset_non_tik_model', null, true);
    $this->load->model('bmn_aset_alat_angkutan_model', null, true);
    $this->load->model('bmn_aset_image_model', null, true);
    $this->load->model('bmn_aset_dokumen_model', null, true);
  }
  
  public function barang()
  {
    $this->auth->restrict('Ebmn.Master.Barang');
    
    if ($this->input->post('cari'))
    {
      $kondisi       = $this->input->post('kondisi');
      $merek         = $this->input->post('merek');
      $tanggal_awal  = $this->input->post('tanggal_awal');
      $tanggal_akhir = $this->input->post('tanggal_akhir');
      $kategori      = $this->input->post('kategori');
      $status        = $this->input->post('status');
    }
    else
    {
      $kondisi       = 'ALL';
      $merek         = 'ALL';
      $tanggal_awal  = '2000-01-01';
      $tanggal_akhir = date('Y-m-t');
      $kategori      = 'ALL';
      $status        = 'ALL';
    }
    
    Template::set('kondisi', $kondisi);
    Template::set('merek', $merek);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('kategori', $kategori);
    Template::set('status', $status);
    
    $result = $this->bmn_master_barang_model->get_barang_list($kondisi, $merek, $tanggal_awal, $tanggal_akhir, $kategori, $status);
    Template::set('result', $result);
    
    $list_kondisi = array(
      'ALL'          => 'Pilih Semua',
      'Baik'         => 'Baik',
      'Rusak Ringan' => 'Rusak Ringan',
      'Rusak Berat'  => 'Rusak Berat',
    );
    Template::set('list_kondisi', $list_kondisi);
    
    $list_kategori = array(
      'ALL' => 'Pilih Semua',
      '0'   => 'TIK',
      '1'   => 'NON TIK',
    );
    Template::set('list_kategori', $list_kategori);
    
    $list_status = array(
      'ALL' => 'Pilih Semua',
      '0'  => 'Tersedia',
      '1'  => 'Dipinjam',
      '2'  => 'Perawatan',
    );
    Template::set('list_status', $list_status);
    
    $list_merek['ALL'] = 'Pilih Semua';
    $query_merek = $this->bmn_master_barang_model->get_barang_group('merek');
    foreach ($query_merek as $row) {
      $list_merek[$row->merek] = $row->merek;
    }
    Template::set('list_merek', $list_merek);
    
    Template::set('toolbar_title','Data Master Barang');
    Template::render('wide_simwas');
  }
  
  public function barang_add()
  {
    $this->auth->restrict('Ebmn.Master.Barang');
    $id = base64_decode($this->uri->segment(4));
    
    $detail = $this->bmn_master_barang_model->get_barang_detail($id);
    Template::set('detail', $detail);
    
    if ($detail)
    {
      $tanggal_perolehan = $detail->tanggal_perolehan;
    }
    else
    {
      $tanggal_perolehan = date('Y-m-d');
    }
    Template::set('tanggal_perolehan', $tanggal_perolehan);
    
    if ($this->input->post('submit'))
    {
      $return = $this->barang_save();
      if ($return)
      {
        Template::set_message('Data master barang berhasil disimpan', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/barang');
      }
      else
      {
        Template::set_message('Data master barang gagal disimpan', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/barang');
      }
    }
    
    $list_kondisi = array(
      ''             => 'Pilih Kondisi',
      'Baik'         => 'Baik',
      'Rusak Ringan' => 'Rusak Ringan',
      'Rusak Berat'  => 'Rusak Berat',
    );
    Template::set('list_kondisi', $list_kondisi);
    
    $list_kategori = array(
      ''  => 'Pilih Kategori',
      '0' => 'TIK',
      '1' => 'NON TIK',
    );
    Template::set('list_kategori', $list_kategori);
    
    $list_status = array(
      ''  => 'Pilih Status',
      '0' => 'Tersedia',
      '1' => 'Dipinjam',
      '2' => 'Perawatan',
    );
    Template::set('list_status', $list_status);
    
    Template::set('toolbar_title','Manage Data Master Barang');
    Template::render();
  }
  
  public function barang_image()
  {
    $this->auth->restrict('Ebmn.Master.Barang');
    $id = base64_decode($this->uri->segment(4));
    
    $detail = $this->bmn_master_barang_model->get_barang_detail($id);
    Template::set('detail', $detail);
    
    $detail_gambar = $this->bmn_model->get_gambar_list($id, 'BARANG');
    Template::set('detail_gambar', $detail_gambar);
    
    Template::set('id', $id);
    Template::set('toolbar_title','Manage Gambar Master Barang');
    Template::render();
  }
  
  public function barang_image_add()
  {
    $this->auth->restrict('Ebmn.Master.Barang');
    $bmn_master_id       = base64_decode($this->uri->segment(4));
    $bmn_master_kategori = base64_decode($this->uri->segment(5));
    
    if ($this->input->post('submit'))
    {
      $bmn_master_id = $this->input->post('bmn_master_id');
      $return        = $this->image_save();
      if ($return)
      {
        Template::set_message('Foto berhasil disimpan', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/barang_image/'.base64_encode($bmn_master_id));
      }
      else
      {
        Template::set_message('Foto gagal disimpan', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/barang_image/'.base64_encode($bmn_master_id));
      }
    }
    
    Template::set('bmn_master_id', $bmn_master_id);
    Template::set('bmn_master_kategori', $bmn_master_kategori);
    Template::set('toolbar_title','Tambah Foto Barang');
    Template::set_view('master/image_add');
    Template::render();
  }
  
  public function image_save()
  {
    $bmn_master_id          = $this->input->post('bmn_master_id');
    $bmn_master_kategori    = $this->input->post('bmn_master_kategori');
    $keterangan             = $this->input->post('keterangan');
    $fileStatus             = false;
    $uploaddir              = './uploads/lampiran/ebmn/master/';
    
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
        $_FILES['files[]']['name']= $_FILES['files']['name'][$key];
        $_FILES['files[]']['type']= $_FILES['files']['type'][$key];
        $_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
        $_FILES['files[]']['error']= $_FILES['files']['error'][$key];
        $_FILES['files[]']['size']= $_FILES['files']['size'][$key];
        $nama_file  = time() . '_' . $_FILES['files']["name"][$key];
        $size_file  = $_FILES['files']['size'][$key];
        $ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
        $files[]    = $nama_file;
        $config['file_name'] = $nama_file;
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
						$data = array(
              "bmn_master_id"       => $bmn_master_id,
              "bmn_master_kategori" => $bmn_master_kategori,
              "keterangan"          => $keterangan,
            );
            $data['file_pendukung']   = $nama_file;
            $data['file_ukuran']      = $size_file;
            $data['file_tipe']        = strtolower($ext_file);
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $this->bmn_master_gambar_model->insert($data);
					}
				}
      }
    }
    
    return $fileStatus;
  }
  
  public function barang_save()
  {
    $this->auth->restrict('Ebmn.Master.Barang');
    $id                = $this->input->post('id');
    $kode              = $this->input->post('kode');
    $nup               = $this->input->post('nup');
    $nama              = $this->input->post('nama');
    $kondisi           = $this->input->post('kondisi');
    $merek             = $this->input->post('merek');
    $tipe              = $this->input->post('tipe');
    $tanggal_perolehan = $this->input->post('tanggal_perolehan');
    $kategori          = $this->input->post('kategori');
    $status            = $this->input->post('status');
    $deskripsi         = $this->input->post('deskripsi');
    
    if ($tanggal_perolehan == '')
    {
      $tanggal_perolehan = null;
    }
    
    $data = array(
      "kode"              => $kode,
      "nup"               => $nup,
      "nama"              => $nama,
      "kondisi"           => $kondisi,
      "merek"             => $merek,
      "tipe"              => $tipe,
      "tanggal_perolehan" => $tanggal_perolehan,
      "kategori"          => $kategori,
      "status"            => $status,
      "deskripsi"         => $deskripsi,
    );
    
    if ($id != '')
    {
      $data['modified_by']       = $this->auth->user_id();
      $data['modified_username'] = $this->auth->user_name();
      $data['modified_on']       = date('Y-m-d H:i:s', time());
      $this->db->where("id", $id);
      $hasil = $this->db->update("z_bmn_master_barang", $data);
    }
    else
    {
      $data['created_by']       = $this->auth->user_id();
      $data['created_username'] = $this->auth->user_name();
      $data['created_on']       = date('Y-m-d H:i:s', time());
      $hasil = $this->bmn_master_barang_model->insert($data);
    }
    
    return $hasil;
  }
  
  public function image_delete()
  {
    $this->auth->restrict('Ebmn.Master.Barang');
    $bmn_master_id = base64_decode($this->uri->segment(4));
    $id            = base64_decode($this->uri->segment(5));
    $detail        = $this->bmn_model->get_gambar_detail($id);
    if ($detail)
    {
      $data['deleted']           = 1;
      $data['modified_by']       = $this->auth->user_id();
      $data['modified_username'] = $this->auth->user_name();
      $data['modified_on']       = date('Y-m-d H:i:s', time());
      $this->db->where("id", $id);
      $hasil = $this->db->update("z_bmn_master_gambar", $data);
      if ($hasil)
      {
        $dir = './uploads/lampiran/ebmn/master/' . $detail->file_pendukung;
        unlink($dir);
        
        Template::set_message('Gambar berhasil dihapus', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/barang_image/'.base64_encode($bmn_master_id));
      }
      else
      {
        Template::set_message('Gambar gagal dihapus', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/barang_image/'.base64_encode($bmn_master_id));
      }
    }
    else
    {
      Template::set_message('Gambar tidak tersedia', 'error');
      Template::redirect($this->module_path.$this->controller_path.'/barang_image/'.base64_encode($bmn_master_id));
    }
  }
  
  public function image_thumbnail()
  {
    $this->auth->restrict('Ebmn.Master.Barang');
    $bmn_master_id       = base64_decode($this->uri->segment(4));
    $bmn_master_kategori = base64_decode($this->uri->segment(5));
    $id                  = base64_decode($this->uri->segment(6));
    $detail              = $this->bmn_model->get_gambar_detail($id);
    if ($detail)
    {
      $reset_thumbnail['thumbnail'] = 0;
      $this->db->where("bmn_master_kategori", $bmn_master_kategori);
      $this->db->where("bmn_master_id", $bmn_master_id);
      $this->db->update("z_bmn_master_gambar", $reset_thumbnail);
      
      $data['thumbnail']         = 1;
      $data['modified_by']       = $this->auth->user_id();
      $data['modified_username'] = $this->auth->user_name();
      $data['modified_on']       = date('Y-m-d H:i:s', time());
      $this->db->where("id", $id);
      $hasil = $this->db->update("z_bmn_master_gambar", $data);
      if ($hasil)
      {
        Template::set_message('Gambar berhasil dijadikan Thumbnail', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/barang_image/'.base64_encode($bmn_master_id));
      }
      else
      {
        Template::set_message('Gambar gagal dijadikan Thumbnail', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/barang_image/'.base64_encode($bmn_master_id));
      }
    }
    else
    {
      Template::set_message('Gambar tidak tersedia', 'error');
      Template::redirect($this->module_path.$this->controller_path.'/barang_image/'.base64_encode($bmn_master_id));
    }
  }
  
  public function barang_delete()
  {
    $this->auth->restrict('Ebmn.Master.Barang');
    $id = base64_decode($this->uri->segment(4));
    $detail = $this->bmn_master_barang_model->get_barang_detail($id);
    if ($detail)
    {
      $data['deleted']           = 1;
      $data['modified_by']       = $this->auth->user_id();
      $data['modified_username'] = $this->auth->user_name();
      $data['modified_on']       = date('Y-m-d H:i:s', time());
      $this->db->where("id", $id);
      $hasil = $this->db->update("z_bmn_master_barang", $data);
      if ($hasil)
      {
        Template::set_message('Data master barang berhasil dihapus', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/barang');
      }
      else
      {
        Template::set_message('Data master barang gagal dihapus', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/barang');
      }
    }
    else
    {
      Template::set_message('Data master barang tidak tersedia', 'error');
      Template::redirect($this->module_path.$this->controller_path.'/barang');
    }
  }
  
  public function aset_tik()
  {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    
    if ($this->input->post('cari'))
    {
      $kondisi         = $this->input->post('kondisi');
      $kelompok        = $this->input->post('kelompok');
      $merek           = $this->input->post('merek');
      $active          = $this->input->post('active');
      $filter_tanggal  = $this->input->post('filter_tanggal') ? 1 : 0;
      $tanggal_awal    = $this->input->post('tanggal_awal') ?? '2000-01-01';
      $tanggal_akhir   = $this->input->post('tanggal_akhir') ?? date('Y-m-t');
      $status_pinjam   = $this->input->post('status_pinjam');
    }
    else
    {
      $kondisi         = 'ALL';
      $kelompok        = 'ALL';
      $merek           = 'ALL';
      $active          = '1';
      $filter_tanggal  = 0; // default tidak pakai filter tanggal
      $tanggal_awal    = '2000-01-01';
      $tanggal_akhir   = date('Y-m-t');
      $status_pinjam   = 'ALL';
    }
    
    Template::set('kondisi', $kondisi);
    Template::set('kelompok', $kelompok);
    Template::set('merek', $merek);
    Template::set('active', $active);
    Template::set('filter_tanggal', $filter_tanggal);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('status_pinjam', $status_pinjam);

    $list_kondisi = array(
      'ALL'          => 'Pilih Semua',
      'Baik'         => 'Baik',
      'Rusak Ringan' => 'Rusak Ringan',
      'Rusak Berat'  => 'Rusak Berat',
    );
    Template::set('list_kondisi', $list_kondisi);
    
    $list_kelompok['ALL'] = 'Pilih Semua';
    $query_kelompok = $this->bmn_aset_tik_model->get_group('kelompok');
    foreach ($query_kelompok as $row) {
      $list_kelompok[$row->kelompok] = $row->kelompok;
    }
    Template::set('list_kelompok', $list_kelompok);
    
    $list_merek['ALL'] = 'Pilih Semua';
    $query_merek = $this->bmn_aset_tik_model->get_group('merk');
    foreach ($query_merek as $row) {
      $list_merek[$row->merk] = $row->merk;
    }
    Template::set('list_merek', $list_merek);
    
    $list_active = array(
      'ALL' => 'Pilih Semua', 
      '1' => 'Active', 
      '0' => 'Non Active', 
    );
    Template::set('list_active', $list_active);

    $list_status_pinjam = array(
      'ALL' => 'Pilih Semua', 
      '1' => 'Sedang Dipinjam', 
      '0' => 'Tersedia', 
    );
    Template::set('list_status_pinjam', $list_status_pinjam);
    
    $use_date_filter = $filter_tanggal == 1 ? true : false;
    $result = $this->bmn_aset_tik_model->get_list($kondisi, $kelompok, $merek, $active, $tanggal_awal, $tanggal_akhir, $use_date_filter, $status_pinjam);
    Template::set('result', $result);
    
    Template::set('toolbar_title','Data Aset TIK');
    Template::render('wide_simwas');
  }
  
  public function aset_tik_active()
  {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    $id     = base64_decode($this->uri->segment(4));
    $active = base64_decode($this->uri->segment(5));
    
    if ($active == 1) {
      $msg = 'aktifkan';
    } else {
      $msg = 'non aktifkan';
    }
    
    $data['active']            = $active;
    $data['modified_by']       = $this->auth->user_id();
    $data['modified_username'] = $this->auth->user_name();
    $data['modified_on']       = date('Y-m-d H:i:s', time());
    $this->db->where("id", $id);
    $hasil = $this->db->update("z_bmn_aset_tik", $data);
    if ($hasil)
    {
      $result['status'] = 'success';
      $result['msg']    = 'Data aset berhasil di '.$msg;
    }
    else
    {
      $result['status'] = 'error';
      $result['msg']    = 'Data aset gagal di '.$msg;
    }
    die(json_encode($result));
  }

  public function aset_tik_manage()
  {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    $id = base64_decode($this->uri->segment(4));

    $detail = $this->bmn_aset_tik_model->get_detail($id);
    Template::set('detail', $detail);

    $list_jenis_bmn = array(
      '0' => 'ASET BMN',
      '1' => 'NON BMN',
    );
    Template::set('list_jenis_bmn', $list_jenis_bmn);

    $list_tahun = array(
      '' => 'Pilih Tahun',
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

    $list_kondisi = array(
      'Baik'         => 'Baik',
      'Rusak Ringan' => 'Rusak Ringan',
      'Rusak Berat'  => 'Rusak Berat',
    );
    Template::set('list_kondisi', $list_kondisi);
    
    $list_kelompok['ALL'] = 'Pilih Semua';
    $query_kelompok = $this->bmn_aset_tik_model->get_group('kelompok');
    foreach ($query_kelompok as $row) {
      $list_kelompok[$row->kelompok] = $row->kelompok;
    }
    Template::set('list_kelompok', $list_kelompok);

    $list_sub_kelompok['ALL'] = 'Pilih Semua';
    $query_subkelompok = $this->bmn_aset_tik_model->get_group('sub_kelompok');
    foreach ($query_subkelompok as $row) {
      $list_sub_kelompok[$row->sub_kelompok] = $row->sub_kelompok;
    }
    Template::set('list_sub_kelompok', $list_sub_kelompok);

    if ($this->input->post('submit')) {
      $return = $this->aset_tik_save();
      if ($return) {
        Template::set_message('Data aset TIK berhasil disimpan', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/aset_tik');
      } else {
        Template::set_message('Data aset TIK gagal disimpan', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/aset_tik');
      }
    }
        
    Template::set('id', $id);
    Template::set('toolbar_title','Manage Aset TIK');
    Template::render();
  }

  public function aset_tik_save()
  {
    $id                      = $this->input->post('id');
    $non_bmn                 = $this->input->post('non_bmn');
    $nup                     = $this->input->post('nup');
    $kode_barang             = $this->input->post('kode_barang');
    $tahun                   = $this->input->post('tahun');
    $kelompok                = $this->input->post('kelompok');
    $sub_kelompok            = $this->input->post('sub_kelompok');
    $nama_barang             = $this->input->post('nama_barang');
    $tanggal                 = $this->input->post('tanggal');
    $tanggal_perolehan       = $this->input->post('tanggal_perolehan');
    $tgl_buku                = $this->input->post('tgl_buku');
    $tgl_rekam               = $this->input->post('tgl_rekam');
    $tgl_rekam_pertama       = $this->input->post('tgl_rekam_pertama');
    $nilai_perolehan_pertama = $this->input->post('nilai_perolehan_pertama');
    $nilai_mutasi            = $this->input->post('nilai_mutasi');
    $nilai_perolehan         = $this->input->post('nilai_perolehan');
    $nilai_penyusutan        = $this->input->post('nilai_penyusutan');
    $nilai_buku              = $this->input->post('nilai_buku');
    $kondisi                 = $this->input->post('kondisi');
    $merk                    = $this->input->post('merk');
    $kuantitas               = $this->input->post('kuantitas');
    $tgl_tarik               = $this->input->post('tgl_tarik');
    $nomor_kontrak           = $this->input->post('nomor_kontrak');
    $tanggal_kontrak         = $this->input->post('tanggal_kontrak');
    $serial_number           = $this->input->post('serial_number');
    $service_tag             = $this->input->post('service_tag');
    $deskripsi_barang        = $this->input->post('deskripsi_barang');

    if ($tanggal == '') { $tanggal = null; }
    if ($tanggal_perolehan == '') { $tanggal_perolehan = null; }
    if ($tgl_buku == '') { $tgl_buku = null; }
    if ($tgl_rekam == '') { $tgl_rekam = null; }
    if ($tgl_rekam_pertama == '') { $tgl_rekam_pertama = null; }
    if ($tgl_tarik == '') { $tgl_tarik = null; }
    if ($tanggal_kontrak == '') { $tanggal_kontrak = null; }

    if ($nilai_perolehan_pertama == '') { $nilai_perolehan_pertama = 0; }
    if ($nilai_mutasi == '') { $nilai_mutasi = 0; }
    if ($nilai_perolehan == '') { $nilai_perolehan = 0; }
    if ($nilai_penyusutan == '') { $nilai_penyusutan = 0; }
    if ($nilai_buku == '') { $nilai_buku = 0; }

    $data = array(
        "non_bmn"                 => $non_bmn,
        "nup"                     => $nup,
        "kode_barang"             => $kode_barang,
        "tahun"                   => $tahun,
        "kelompok"                => $kelompok,
        "sub_kelompok"            => $sub_kelompok,
        "nama_barang"             => $nama_barang,
        "tanggal"                 => $tanggal,
        "tanggal_perolehan"       => $tanggal_perolehan,
        "tgl_buku"                => $tgl_buku,
        "tgl_rekam"               => $tgl_rekam,
        "tgl_rekam_pertama"       => $tgl_rekam_pertama,
        "nilai_perolehan_pertama" => $nilai_perolehan_pertama,
        "nilai_mutasi"            => $nilai_mutasi,
        "nilai_perolehan"         => $nilai_perolehan,
        "nilai_penyusutan"        => $nilai_penyusutan,
        "nilai_buku"              => $nilai_buku,
        "kondisi"                 => $kondisi,
        "merk"                    => $merk,
        "kuantitas"               => $kuantitas,
        "tgl_tarik"               => $tgl_tarik,
        "nomor_kontrak"           => $nomor_kontrak,
        "tanggal_kontrak"         => $tanggal_kontrak,
        "serial_number"           => $serial_number,
        "service_tag"             => $service_tag,
        "deskripsi_barang"        => $deskripsi_barang
    );

    if ($id != '') {
        $data['modified_by']       = $this->auth->user_id();
        $data['modified_username'] = $this->auth->user_name();
        $data['modified_on']       = date('Y-m-d H:i:s', time());
        $this->db->where("id", $id);
        $hasil = $this->db->update("z_bmn_aset_tik", $data);
    } else {
        $data['created_by']       = $this->auth->user_id();
        $data['created_username'] = $this->auth->user_name();
        $data['created_on']       = date('Y-m-d H:i:s', time());
        $hasil = $this->db->insert("z_bmn_aset_tik", $data);
    }
    return $hasil;
  }

  public function aset_tik_delete($id_encoded = null)
  {
      $this->auth->restrict('Ebmn.Master.Aset_tik');
      
      // Jika $id_encoded kosong, coba ambil dari segment 4
      if (empty($id_encoded)) {
          $id_encoded = $this->uri->segment(4);
      }
      
      $id = base64_decode($id_encoded);

      if ($id) {
        // ========================================================
        // 1. CARI SIAPA SAJA YANG PESANANNYA AKAN DIBATALKAN
        // ========================================================
        $this->db->where('aset_id', $id);
        $this->db->where('aset_kategori', 1); // 1 = TIK
        $this->db->where('pengajuan_status', 1); // 1 = Diajukan/Menunggu
        $pesanan_terdampak = $this->db->get('z_bmn_peminjaman')->result();

        // Jika ada pesanan yang terdampak, buatkan notifikasi ke z_notifications
        if (!empty($pesanan_terdampak)) {
            foreach ($pesanan_terdampak as $pesanan) {
                $data_notif = array(
                    'received_id'      => $pesanan->created_by, // ID user yang mengajukan pinjaman
                    'subject'          => 'Peminjaman Dibatalkan',
                    'message'          => 'Pengajuan peminjaman aset Anda otomatis dibatalkan karena data barang ditarik/dihapus oleh Admin.',
                    'url'              => 'ebmn/manajemen/pesanan?tab=ditolak',
                    'read'             => 0, // 0 = Belum dibaca (akan muncul badge merah)
                    'created_by'       => $this->auth->user_id(), // Admin yang melakukan penghapusan
                    'created_username' => $this->auth->user_name(),
                    'created_on'       => date('Y-m-d H:i:s')
                );
                
                // Insert ke tabel notifikasi yang benar
                $this->db->insert('z_notifications', $data_notif); 
            }
        }

        // ========================================================
        // 2. LOGIKA PEMBATALAN OTOMATIS
        // ========================================================
        $data_batal = array(
            'pengajuan_status' => 9, // PASTIKAN ANGKA INI ADALAH STATUS DITOLAK DI SISTEMMU
            'keterangan'       => 'Sistem: Pengajuan dibatalkan otomatis karena data aset telah ditarik/dihapus oleh Administrator.' 
        );
        
        $this->db->where('aset_id', $id);
        $this->db->where('aset_kategori', 1); 
        $this->db->where('pengajuan_status', 1); 
        $this->db->update('z_bmn_peminjaman', $data_batal);


          // ========================================================
          // 2. LOGIKA HAPUS MASTER BARANG
          // ========================================================
          $this->db->where('id', $id);
          $delete = $this->db->delete('z_bmn_aset_tik');

          if ($delete) {
              Template::set_message('Data Aset berhasil dihapus dan pengajuan peminjaman terkait telah dibatalkan otomatis.', 'success');
          } else {
              Template::set_message('Gagal menghapus data aset.', 'error');
          }
      } else {
          Template::set_message('ID Aset tidak valid.', 'error');
      }

      redirect('ebmn/master/aset_tik');
  }
  
  public function aset_non_tik()
  {
    $this->auth->restrict('Ebmn.Master.Aset_non_tik');

    if ($this->input->post('cari'))
    {
      $kondisi       = $this->input->post('kondisi');
      $kelompok      = $this->input->post('kelompok');
      $merek         = $this->input->post('merek');
      $active        = $this->input->post('active');
      $filter_tanggal = $this->input->post('filter_tanggal');
      $tanggal_awal  = $this->input->post('tanggal_awal') ?? '2000-01-01';
      $tanggal_akhir = $this->input->post('tanggal_akhir') ?? date('Y-m-t');
      $status_pinjam = $this->input->post('status_pinjam');
    }
    else
    {
      $kondisi       = 'ALL';
      $kelompok      = 'ALL';
      $merek         = 'ALL';
      $active        = '1';
      $filter_tanggal = 0;
      $tanggal_awal  = '2000-01-01';
      $tanggal_akhir = date('Y-m-t');
      $status_pinjam = 'ALL';
    }

    Template::set('kondisi', $kondisi);
    Template::set('kelompok', $kelompok);
    Template::set('merek', $merek);
    Template::set('active', $active);
    Template::set('filter_tanggal', $filter_tanggal);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('status_pinjam', $status_pinjam);

    $list_kondisi = array(
      'ALL'          => 'Pilih Semua',
      'Baik'         => 'Baik',
      'Rusak Ringan' => 'Rusak Ringan',
      'Rusak Berat'  => 'Rusak Berat',
    );
    Template::set('list_kondisi', $list_kondisi);

    $list_kelompok['ALL'] = 'Pilih Semua';
    $query_kelompok = $this->bmn_aset_non_tik_model->get_group('kelompok');
    foreach ($query_kelompok as $row) {
      $list_kelompok[$row->kelompok] = $row->kelompok;
    }
    Template::set('list_kelompok', $list_kelompok);

    $list_merek['ALL'] = 'Pilih Semua';
    $query_merek = $this->bmn_aset_non_tik_model->get_group('merk');
    foreach ($query_merek as $row) {
      $list_merek[$row->merk] = $row->merk;
    }
    Template::set('list_merek', $list_merek);

    $list_active = array(
      'ALL' => 'Pilih Semua', 
      '1' => 'Active', 
      '0' => 'Non Active', 
    );
    Template::set('list_active', $list_active);

    $list_status_pinjam = array(
      'ALL' => 'Pilih Semua', 
      '1' => 'Dipinjam', 
      '0' => 'Tersedia', 
    );
    Template::set('list_status_pinjam', $list_status_pinjam);

    $use_date_filter = $filter_tanggal == 1 ? true : false;
    $result = $this->bmn_aset_non_tik_model->get_list($kondisi, $kelompok, $merek, $active, $tanggal_awal, $tanggal_akhir, $use_date_filter, $status_pinjam);
    Template::set('result', $result);

    Template::set('toolbar_title','Data Aset Non TIK');
    Template::render('wide_simwas');
  }
  
  public function aset_non_tik_active()
  {
    $this->auth->restrict('Ebmn.Master.Aset_non_tik');
    $id     = base64_decode($this->uri->segment(4));
    $active = base64_decode($this->uri->segment(5));
    
    if ($active == 1) {
      $msg = 'aktifkan';
    } else {
      $msg = 'non aktifkan';
    }
    
    $data['active']            = $active;
    $data['modified_by']       = $this->auth->user_id();
    $data['modified_username'] = $this->auth->user_name();
    $data['modified_on']       = date('Y-m-d H:i:s', time());
    $this->db->where("id", $id);
    $hasil = $this->db->update("z_bmn_aset_non_tik", $data);
    if ($hasil)
    {
      $result['status'] = 'success';
      $result['msg']    = 'Data aset berhasil di '.$msg;
    }
    else
    {
      $result['status'] = 'error';
      $result['msg']    = 'Data aset gagal di '.$msg;
    }
    die(json_encode($result));
  }
  
  public function aset_non_tik_manage($encoded_id = null)
  {
    $this->auth->restrict('Ebmn.Master.Aset_non_tik');
    if (empty($encoded_id)) {
        $encoded_id = $this->uri->segment(4);
    }

    $id = $encoded_id ? base64_decode($encoded_id) : null;
    
    // Ambil data untuk Edit
    $detail = null;
    if ($id) {
        $detail = $this->bmn_aset_non_tik_model->get_detail($id);
    }
    Template::set('detail', $detail);

    $list_jenis_bmn = array(
      '0' => 'ASET BMN',
      '1' => 'NON BMN',
    );
    Template::set('list_jenis_bmn', $list_jenis_bmn);

    $list_tahun = array(
      '' => 'Pilih Tahun',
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

    $list_kondisi = array(
      'Baik'         => 'Baik',
      'Rusak Ringan' => 'Rusak Ringan',
      'Rusak Berat'  => 'Rusak Berat',
    );
    Template::set('list_kondisi', $list_kondisi);
    
    $list_kelompok['ALL'] = 'Pilih Semua';
    $query_kelompok = $this->bmn_aset_non_tik_model->get_group('kelompok');
    foreach ($query_kelompok as $row) {
      $list_kelompok[$row->kelompok] = $row->kelompok;
    }
    Template::set('list_kelompok', $list_kelompok);

    $list_sub_kelompok['ALL'] = 'Pilih Semua';
    $query_subkelompok = $this->bmn_aset_non_tik_model->get_group('sub_kelompok');
    foreach ($query_subkelompok as $row) {
      $list_sub_kelompok[$row->sub_kelompok] = $row->sub_kelompok;
    }
    Template::set('list_sub_kelompok', $list_sub_kelompok);

    if ($this->input->post('submit')) {
      $return = $this->aset_non_tik_save();
      if ($return) {
        Template::set_message('Data aset Non-TIK berhasil disimpan', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/aset_non_tik');
      } else {
        Template::set_message('Data aset Non-TIK gagal disimpan', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/aset_non_tik');
      }
    }
        
    Template::set('toolbar_title', ($id ? 'Edit Aset Non-TIK' : 'Tambah Aset Non-TIK'));
    Template::render();
  }

  public function aset_non_tik_save()
  {
    $this->auth->restrict('Ebmn.Master.Aset_non_tik');
    
    $id                      = $this->input->post('id');
    $non_bmn                 = $this->input->post('non_bmn');
    $nup                     = $this->input->post('nup');
    $kode_barang             = $this->input->post('kode_barang');
    $tahun                   = $this->input->post('tahun');
    $kelompok                = $this->input->post('kelompok');
    $sub_kelompok            = $this->input->post('sub_kelompok');
    $nama_barang             = $this->input->post('nama_barang');
    $tanggal                 = $this->input->post('tanggal');
    $tanggal_perolehan       = $this->input->post('tanggal_perolehan');
    $tgl_buku                = $this->input->post('tgl_buku');
    $tgl_rekam               = $this->input->post('tgl_rekam');
    $tgl_rekam_pertama       = $this->input->post('tgl_rekam_pertama');
    $nilai_perolehan_pertama = $this->input->post('nilai_perolehan_pertama');
    $nilai_mutasi            = $this->input->post('nilai_mutasi');
    $nilai_perolehan         = $this->input->post('nilai_perolehan');
    $nilai_penyusutan        = $this->input->post('nilai_penyusutan');
    $nilai_buku              = $this->input->post('nilai_buku');
    $kondisi                 = $this->input->post('kondisi');
    $merk                    = $this->input->post('merk');
    $kuantitas               = $this->input->post('kuantitas');
    $tgl_tarik               = $this->input->post('tgl_tarik');
    $deskripsi_barang        = $this->input->post('deskripsi_barang');

    if ($tanggal == '') { $tanggal = null; }
    if ($tanggal_perolehan == '') { $tanggal_perolehan = null; }
    if ($tgl_buku == '') { $tgl_buku = null; }
    if ($tgl_rekam == '') { $tgl_rekam = null; }
    if ($tgl_rekam_pertama == '') { $tgl_rekam_pertama = null; }
    if ($tgl_tarik == '') { $tgl_tarik = null; }

    if ($nilai_perolehan_pertama == '') { $nilai_perolehan_pertama = 0; }
    if ($nilai_mutasi == '') { $nilai_mutasi = 0; }
    if ($nilai_perolehan == '') { $nilai_perolehan = 0; }
    if ($nilai_penyusutan == '') { $nilai_penyusutan = 0; }
    if ($nilai_buku == '') { $nilai_buku = 0; }

    // Array data yang disesuaikan dengan struktur tabel Non-TIK
    $data = array(
        "non_bmn"                 => $non_bmn,
        "nup"                     => $nup,
        "kode_barang"             => $kode_barang,
        "tahun"                   => $tahun,
        "kelompok"                => $kelompok,
        "sub_kelompok"            => $sub_kelompok,
        "nama_barang"             => $nama_barang,
        "tanggal"                 => $tanggal,
        "tanggal_perolehan"       => $tanggal_perolehan,
        "tgl_buku"                => $tgl_buku,
        "tgl_rekam"               => $tgl_rekam,
        "tgl_rekam_pertama"       => $tgl_rekam_pertama,
        "nilai_perolehan_pertama" => $nilai_perolehan_pertama,
        "nilai_mutasi"            => $nilai_mutasi,
        "nilai_perolehan"         => $nilai_perolehan,
        "nilai_penyusutan"        => $nilai_penyusutan,
        "nilai_buku"              => $nilai_buku,
        "kondisi"                 => $kondisi,
        "merk"                    => $merk,
        "kuantitas"               => $kuantitas,
        "tgl_tarik"               => $tgl_tarik,
        "deskripsi_barang"        => $deskripsi_barang
    );

    if (!empty($id)) {
        // Mode UPDATE (Karena ada ID)
        $data['modified_by']       = $this->auth->user_id();
        $data['modified_on']       = date('Y-m-d H:i:s');
        $this->db->where("id", $id);
        $hasil = $this->db->update("z_bmn_aset_non_tik", $data);
    } else {
        // Mode INSERT (Data Baru)
        $data['created_by']        = $this->auth->user_id();
        $data['created_on']        = date('Y-m-d H:i:s');
        $hasil = $this->db->insert("z_bmn_aset_non_tik", $data);
    }

    if ($hasil) {
        Template::set_message('Data berhasil disimpan', 'success');
        redirect('ebmn/master/aset_non_tik');
    } else {
        Template::set_message('Data gagal disimpan', 'error');
        redirect('ebmn/master/aset_non_tik');
    }
    return $hasil;
  }

  public function aset_non_tik_delete($id_encoded = null)
  {
      $this->auth->restrict('Ebmn.Master.Aset_non_tik');

      // Jika ID dari URL kosong, ambil dari segment 4 (cara cadangan)
      if (empty($id_encoded)) {
          $id_encoded = $this->uri->segment(4);
      }

      $id = base64_decode($id_encoded);

      if ($id) {
          // Hapus data dari database
          $this->db->where('id', $id);
          $delete = $this->db->delete('z_bmn_aset_non_tik');

          if ($delete) {
              Template::set_message('Data aset berhasil dihapus', 'success');
          } else {
              Template::set_message('Data gagal dihapus', 'error');
          }
      } else {
          Template::set_message('ID tidak valid', 'error');
      }

      // Redirect kembali ke halaman list
      redirect('ebmn/master/aset_non_tik');
  }

  public function aset_alat_angkutan()
  {
    $this->auth->restrict('Ebmn.Master.Aset_alat_angkutan');

    if ($this->input->post('cari'))
    {
      $kondisi       = $this->input->post('kondisi');
      $kelompok      = $this->input->post('kelompok');
      $merek         = $this->input->post('merek');
      $active        = $this->input->post('active');
      $filter_tanggal = $this->input->post('filter_tanggal');
      $tanggal_awal  = $this->input->post('tanggal_awal') ?? '2000-01-01';
      $tanggal_akhir = $this->input->post('tanggal_akhir') ?? date('Y-m-t');
      $status_pinjam = $this->input->post('status_pinjam');
    }
    else
    {
      $kondisi       = 'ALL';
      $kelompok      = 'ALL';
      $merek         = 'ALL';
      $active        = '1';
      $filter_tanggal = 0;
      $tanggal_awal  = '2000-01-01';
      $tanggal_akhir = date('Y-m-t');
      $status_pinjam = 'ALL';
    }

    Template::set('kondisi', $kondisi);
    Template::set('kelompok', $kelompok);
    Template::set('merek', $merek);
    Template::set('active', $active);
    Template::set('filter_tanggal', $filter_tanggal);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('status_pinjam', $status_pinjam);

    $list_kondisi = array(
      'ALL'          => 'Pilih Semua',
      'Baik'         => 'Baik',
      'Rusak Ringan' => 'Rusak Ringan',
      'Rusak Berat'  => 'Rusak Berat',
    );
    Template::set('list_kondisi', $list_kondisi);

    $list_kelompok['ALL'] = 'Pilih Semua';
    $query_kelompok = $this->bmn_aset_alat_angkutan_model->get_group('kelompok');
    foreach ($query_kelompok as $row) {
      $list_kelompok[$row->kelompok] = $row->kelompok;
    }
    Template::set('list_kelompok', $list_kelompok);

    $list_merek['ALL'] = 'Pilih Semua';
    $query_merek = $this->bmn_aset_alat_angkutan_model->get_group('merk');
    foreach ($query_merek as $row) {
      $list_merek[$row->merk] = $row->merk;
    }
    Template::set('list_merek', $list_merek);

    $list_active = array(
      'ALL' => 'Pilih Semua', 
      '1' => 'Active', 
      '0' => 'Non Active', 
    );
    Template::set('list_active', $list_active);

    $list_status_pinjam = array(
      'ALL' => 'Pilih Semua', 
      '1' => 'Dipinjam', 
      '0' => 'Tersedia', 
    );
    Template::set('list_status_pinjam', $list_status_pinjam);

    $use_date_filter = $filter_tanggal == 1 ? true : false;
    $result = $this->bmn_aset_alat_angkutan_model->get_list($kondisi, $kelompok, $merek, $active, $tanggal_awal, $tanggal_akhir, $use_date_filter, $status_pinjam);
    Template::set('result', $result);

    Template::set('toolbar_title','Data Aset Non TIK');
    Template::render('wide_simwas');
  }

  public function aset_alat_angkutan_manage()
  {
    $this->auth->restrict('Ebmn.Master.Aset_alat_angkutan');
    $id = base64_decode($this->uri->segment(4));

    $detail = $this->bmn_aset_alat_angkutan_model->get_detail($id);
    Template::set('detail', $detail);

    $list_nama_barang = array(
      '' => 'Pilih Nama Barang',
      'Kendaraan Roda 4' => 'Kendaraan Roda 4',
      'Kendaraan Roda 2' => 'Kendaraan Roda 2',
    );
    Template::set('list_nama_barang', $list_nama_barang);

    $list_tahun = array(
      '' => 'Pilih Tahun',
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

    $list_bahan_bakar = array(
      '' => 'Pilih Bahan Bakar',
      'Bensin' => 'Bensin',
      'Solar'  => 'Solar',
      'Diesel' => 'Diesel',
    );
    Template::set('list_bahan_bakar', $list_bahan_bakar);

    $list_kondisi = array(
      'Baik'         => 'Baik',
      'Rusak Ringan' => 'Rusak Ringan',
      'Rusak Berat'  => 'Rusak Berat',
    );
    Template::set('list_kondisi', $list_kondisi);
    
    $list_kelompok['ALL'] = 'Pilih Semua';
    $query_kelompok = $this->bmn_aset_alat_angkutan_model->get_group('kelompok');
    foreach ($query_kelompok as $row) {
      $list_kelompok[$row->kelompok] = $row->kelompok;
    }
    Template::set('list_kelompok', $list_kelompok);

    $list_sub_kelompok['ALL'] = 'Pilih Semua';
    $query_subkelompok = $this->bmn_aset_alat_angkutan_model->get_group('sub_kelompok');
    foreach ($query_subkelompok as $row) {
      $list_sub_kelompok[$row->sub_kelompok] = $row->sub_kelompok;
    }
    Template::set('list_sub_kelompok', $list_sub_kelompok);

    $list_tim_kerja[''] = 'Pilih Tim Kerja';
    $query_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
    foreach ($query_bidang as $row) { $list_tim_kerja[$row->id] = $row->nama; }
    Template::set('list_tim_kerja', $list_tim_kerja);
    
    if ($this->input->post('submit')) {
      $return = $this->aset_alat_angkutan_save();
      if ($return) {
        Template::set_message('Data aset kendaraan berhasil disimpan', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/aset_alat_angkutan');
      } else {
        Template::set_message('Data aset kendaraan gagal disimpan', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/aset_alat_angkutan');
      }
    }
        
    Template::set('id', $id);
    Template::set('toolbar_title','Manage Aset Kendaraan');
    Template::render();
  }

  public function aset_alat_angkutan_save()
  {
    $this->auth->restrict('Ebmn.Master.Aset_alat_angkutan');
    $id           = $this->input->post('id');
    $nup          = $this->input->post('nup');
    $kode_barang  = $this->input->post('kode_barang');
    $tim_kerja    = $this->input->post('tim_kerja');
    $nama_barang  = $this->input->post('nama_barang');
    $tahun        = $this->input->post('tahun');
    $kelompok     = $this->input->post('kelompok');
    $sub_kelompok = $this->input->post('sub_kelompok');
    $merk         = $this->input->post('merk');
    $type         = $this->input->post('type');
    $no_rangka    = $this->input->post('no_rangka');
    $no_mesin     = $this->input->post('no_mesin');
    $no_bpkb      = $this->input->post('no_bpkb');
    $no_stnk      = $this->input->post('no_stnk');
    $tanggal_stnk = $this->input->post('tanggal_stnk');
    $no_polisi    = $this->input->post('no_polisi');
    $no_spk       = $this->input->post('no_spk');
    $tanggal_spk  = $this->input->post('tanggal_spk');
    $warna        = $this->input->post('warna');
    $bahan_bakar  = $this->input->post('bahan_bakar');
    $kondisi      = $this->input->post('kondisi');

    if ($tanggal_stnk == '') { $tanggal_stnk = null; }
    if ($tanggal_spk == '') { $tanggal_spk = null; }

    $data = array(
      "non_bmn"      => 1,
      "nup"          => $nup,
      "kode_barang"  => $kode_barang,
      "tim_kerja"    => $tim_kerja,
      "nama_barang"  => $nama_barang,
      "tahun"        => $tahun,
      "kelompok"     => $kelompok,
      "sub_kelompok" => $sub_kelompok,
      "merk"         => $merk,
      "type"         => $type,
      "no_rangka"    => $no_rangka,
      "no_mesin"     => $no_mesin,
      "no_bpkb"      => $no_bpkb,
      "no_stnk"      => $no_stnk,
      "no_polisi"    => $no_polisi,
      "no_spk"       => $no_spk,
      "tanggal_spk"  => $tanggal_spk,
      "tanggal_stnk" => $tanggal_stnk,
      "warna"        => $warna,
      "bahan_bakar"  => $bahan_bakar,
      "kondisi"      => $kondisi
    );

    if ($id != '') {
      $data['modified_by']       = $this->auth->user_id();
      $data['modified_username'] = $this->auth->user_name();
      $data['modified_on']       = date('Y-m-d H:i:s', time());
      $this->db->where("id", $id);
      $hasil = $this->db->update("z_bmn_aset_alat_angkutan", $data);
    } else {
      $data['created_by']       = $this->auth->user_id();
      $data['created_username'] = $this->auth->user_name();
      $data['created_on']       = date('Y-m-d H:i:s', time());
      $hasil = $this->db->insert("z_bmn_aset_alat_angkutan", $data);
    }

    return $hasil;
  }
  
  public function aset_alat_angkutan_active()
  {
    $this->auth->restrict('Ebmn.Master.Aset_alat_angkutan');
    $id     = base64_decode($this->uri->segment(4));
    $active = base64_decode($this->uri->segment(5));
    
    if ($active == 1) {
      $msg = 'aktifkan';
    } else {
      $msg = 'non aktifkan';
    }
    
    $data['active']            = $active;
    $data['modified_by']       = $this->auth->user_id();
    $data['modified_username'] = $this->auth->user_name();
    $data['modified_on']       = date('Y-m-d H:i:s', time());
    $this->db->where("id", $id);
    $hasil = $this->db->update("z_bmn_aset_alat_angkutan", $data);
    if ($hasil)
    {
      $result['status'] = 'success';
      $result['msg']    = 'Data aset berhasil di '.$msg;
    }
    else
    {
      $result['status'] = 'error';
      $result['msg']    = 'Data aset gagal di '.$msg;
    }
    die(json_encode($result));
  }
  public function aset_alat_angkutan_delete($id_encoded = null)
  {
      $this->auth->restrict('Ebmn.Master.Aset_alat_angkutan');
      $id = base64_decode($id_encoded);

      if ($id) {
          $this->db->where('id', $id);
          $this->db->delete('z_bmn_aset_alat_angkutan'); // Sesuaikan nama tabel
          Template::set_message('Data Alat Angkutan berhasil dihapus', 'success');
      }
      redirect('ebmn/master/aset_alat_angkutan');
  }

  public function aset_image()
  {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    $kategori = base64_decode($this->uri->segment(4));
    $id       = base64_decode($this->uri->segment(5));
    
    if ($kategori == 1) {
      $detail = $this->bmn_aset_tik_model->get_detail($id);
    } else if ($kategori == 2) {
      $detail = $this->bmn_aset_non_tik_model->get_detail($id);
    } else if ($kategori == 3) {
      $detail = $this->bmn_aset_alat_angkutan_model->get_detail($id);
    } 
    Template::set('detail', $detail);
    
    $detail_gambar = $this->bmn_model->get_aset_image_list($kategori, $id);
    Template::set('detail_gambar', $detail_gambar);

    Template::set('kategori', $kategori);
    Template::set('id', $id);
    Template::set('toolbar_title','Manage Gambar Master Aset '.$kategori);
    Template::render();
  }
  
  public function aset_deskripsi()
  {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    $id       = base64_decode($this->uri->segment(4));
    $kategori = base64_decode($this->uri->segment(5));
    
    if ($this->input->post('submit'))
    {
      $id        = $this->input->post('id');
      $kategori  = $this->input->post('kategori');
      $deskripsi = $this->input->post('deskripsi');
      
      $data['deskripsi_barang']  = $deskripsi;
      $data['modified_by']       = $this->auth->user_id();
      $data['modified_username'] = $this->auth->user_name();
      $data['modified_on']       = date('Y-m-d H:i:s', time());
      
      $this->db->where("id", $id);
      if ($kategori == 1) {
        $hasil    = $this->db->update("z_bmn_aset_tik", $data);
        $redirect = 'aset_tik';
      } else if ($kategori == 2) {
        $hasil    = $this->db->update("z_bmn_aset_non_tik", $data);
        $redirect = 'aset_non_tik';
      } else if ($kategori == 3) {
        $hasil    = $this->db->update("z_bmn_aset_alat_angkutan", $data);
        $redirect = 'aset_alat_angkutan';
      } else {
        $hasil    = false;
        $redirect = 'aset_aset';
      }
      
      if ($hasil)
      {
        Template::set_message('Deskripsi berhasil disimpan', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/'.$redirect);
      }
      else
      {
        Template::set_message('Deskripsi gagal disimpan', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/'.$redirect);
      }
    }
    
    if ($kategori == 1) {
      $detail = $this->bmn_aset_tik_model->get_detail($id);
    } else if ($kategori == 2) {
      $detail = $this->bmn_aset_non_tik_model->get_detail($id);
    } else if ($kategori == 3) {
      $detail = $this->bmn_aset_alat_angkutan_model->get_detail($id);
    } 
    Template::set('detail', $detail);
    
    Template::set('kategori', $kategori);
    Template::set('id', $id);
    Template::set('toolbar_title','Manage Deskripsi Master Aset');
    Template::render();
  }

  public function aset_dokumen()
  {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    $kategori = base64_decode($this->uri->segment(4));
    $id       = base64_decode($this->uri->segment(5));
    
    if ($kategori == 1) {
      $detail = $this->bmn_aset_tik_model->get_detail($id);
    } else if ($kategori == 2) {
      $detail = $this->bmn_aset_non_tik_model->get_detail($id);
    } else if ($kategori == 3) {
      $detail = $this->bmn_aset_alat_angkutan_model->get_detail($id);
    } 
    Template::set('detail', $detail);

    $detail_gambar = $this->bmn_model->get_aset_image_list($kategori, $id);
    Template::set('detail_gambar', $detail_gambar);
    
    Template::set('kategori', $kategori);
    Template::set('id', $id);
    Template::set('toolbar_title','Manage Dokumen Master Aset');
    Template::render();
  }

  public function aset_dokumen_list()
  {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    $kategori = $this->input->post('kategori');
    $id       = $this->input->post('id');
    
    $result = $this->bmn_model->get_aset_dokumen_list($kategori, $id);
    Template::set('result', $result);
    
    Template::set('kategori', $kategori);
    Template::set('id', $id);
    Template::render();
  }

  public function aset_dokumen_save()
  {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    $bmn_aset_kategori    = $this->input->post('bmn_aset_kategori');
    $bmn_aset_id          = $this->input->post('bmn_aset_id');
    $keterangan           = $this->input->post('keterangan');
    $fileStatus           = false;
    $uploaddir            = './uploads/lampiran/ebmn/master/';
    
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
        $_FILES['files[]']['name']= $_FILES['files']['name'][$key];
        $_FILES['files[]']['type']= $_FILES['files']['type'][$key];
        $_FILES['files[]']['tmp_name']= $_FILES['files']['tmp_name'][$key];
        $_FILES['files[]']['error']= $_FILES['files']['error'][$key];
        $_FILES['files[]']['size']= $_FILES['files']['size'][$key];
        $nama_file  = time() . '_' . $_FILES['files']["name"][$key];
        $size_file  = $_FILES['files']['size'][$key];
        $ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
        $files[]    = $nama_file;
        $config['file_name'] = $nama_file;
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
						$data = array(
              "bmn_aset_kategori" => $bmn_aset_kategori,
              "bmn_aset_id"       => $bmn_aset_id,
              "keterangan"        => $keterangan,
            );
            $data['file_pendukung']   = $nama_file;
            $data['file_ukuran']      = $size_file;
            $data['file_tipe']        = strtolower($ext_file);
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->bmn_aset_dokumen_model->insert($data);
					}
				}
      }
    }

    if ($hasil) {
      $result['status'] = 'success';
      $result['msg']    = 'Dokumen berhasil diunggah';
    } else {
      $result['status'] = 'error';
      $result['msg']    = 'Dokumen gagal diunggah';
    }
    
    die(json_encode($result));
  }

  public function aset_dokumen_delete() {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    $id  = $this->input->post('id');
    $cek = $this->bmn_aset_dokumen_model->get_detail($id);
    if ($cek) {
      $data['deleted']           = 1;
      $data['modified_by']       = $this->auth->user_id(); 
      $data['modified_username'] = $this->auth->user_name();
      $data['modified_on']       = date('Y-m-d H:i:s', time());
      $this->db->where("id", $id);
      $hasil = $this->db->update("z_bmn_aset_dokumen", $data);
      if ($hasil) {
        $result['status'] = 'success';
        $result['msg']    = 'Dokumen berhasil dihapus';
      } else {
        $result['status'] = 'error';
        $result['msg']    = 'Dokumen gagal dihapus';
      }
    } else {
      $result['status'] = 'error';
      $result['msg']    = 'Dokumen tidak ditemukan';
    }

    die(json_encode($result));
  }
  
  // GANTI FUNGSI INI DI MASTER.PHP
public function aset_image_add()
{
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    
    // Ambil ID dari URL (Sangat Aman)
    $bmn_aset_kategori = base64_decode($this->uri->segment(4));
    $bmn_aset_id       = base64_decode($this->uri->segment(5));
    
    if ($this->input->post('submit'))
    {
        // Kirim ID langsung sebagai parameter, jangan ambil dari POST
        $return = $this->aset_image_save($bmn_aset_kategori, $bmn_aset_id);
        
        if ($return)
        {
            Template::set_message('Foto berhasil disimpan', 'success');
            Template::redirect($this->module_path.$this->controller_path.'/aset_image/'.base64_encode($bmn_aset_kategori).'/'.base64_encode($bmn_aset_id));
        }
        else
        {
            Template::set_message('Foto gagal disimpan', 'error');
            Template::redirect($this->module_path.$this->controller_path.'/aset_image/'.base64_encode($bmn_aset_kategori).'/'.base64_encode($bmn_aset_id));
        }
    }
    
    Template::set('bmn_aset_kategori', $bmn_aset_kategori);
    Template::set('bmn_aset_id', $bmn_aset_id);
    Template::set('toolbar_title','Tambah Foto Barang');
    Template::render();
}

public function aset_image_save($kategori_param = 0, $id_param = 0)
{
    // Mengambil nilai, jika parameter kosong, ambil dari URL segment
    $bmn_aset_kategori = !empty($kategori_param) ? (int)$kategori_param : (int)base64_decode($this->uri->segment(4));
    $bmn_aset_id       = !empty($id_param) ? (int)$id_param : (int)base64_decode($this->uri->segment(5));
    
    $keterangan        = $this->input->post('keterangan');
    $fileStatus        = false;
    $uploaddir         = './uploads/lampiran/ebmn/master/';
    
    $config = array(
      'upload_path'   => $uploaddir,
      'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
      'remove_spaces' => FALSE,
      'overwrite'     => TRUE, 
    );
    $this->load->library('upload', $config);
    
    if(isset($_FILES['files']['error'])) {
        foreach ($_FILES['files']['error'] as $key => $error) {
          if ($error == UPLOAD_ERR_OK) {
            $_FILES['files[]']['name']     = $_FILES['files']['name'][$key];
            $_FILES['files[]']['type']     = $_FILES['files']['type'][$key];
            $_FILES['files[]']['tmp_name'] = $_FILES['files']['tmp_name'][$key];
            $_FILES['files[]']['error']    = $_FILES['files']['error'][$key];
            $_FILES['files[]']['size']     = $_FILES['files']['size'][$key];
            $nama_file  = time() . '_' . $_FILES['files']["name"][$key];
            $size_file  = $_FILES['files']['size'][$key];
            $ext_file   = pathinfo($nama_file, PATHINFO_EXTENSION);
            $config['file_name'] = $nama_file;
            $this->upload->initialize($config);

            if ($this->upload->do_upload('files[]')) {
              $upload = $this->upload->data();
              $file_path = $upload['full_path'];
              $result_file = check_file_content($file_path);
              
              if ($result_file['status']) {
                $fileStatus = true;
                
                $data = array(
                  "bmn_aset_kategori" => $bmn_aset_kategori,
                  "bmn_aset_id"       => $bmn_aset_id,
                  "keterangan"        => $keterangan,
                  "file_pendukung"    => $nama_file,
                  "file_ukuran"       => $size_file,
                  "file_tipe"         => strtolower($ext_file),
                  "created_by"        => $this->auth->user_id(),
                  "created_username"  => $this->auth->user_name(),
                  "created_on"        => date('Y-m-d H:i:s', time())
                );
                
                $this->bmn_aset_image_model->insert($data);
              } else {
                $fileStatus = false;
                unlink($file_path);
              }
            }
          }
        }
    }
    return $fileStatus;
}
  
  public function aset_image_thumbnail()
  {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    $bmn_aset_kategori = base64_decode($this->uri->segment(4));
    $bmn_aset_id       = base64_decode($this->uri->segment(5));
    $id                = base64_decode($this->uri->segment(6));
    $detail            = $this->bmn_model->get_aset_image_detail($id);
    if ($detail)
    {
      $reset_thumbnail['thumbnail'] = 0;
      $this->db->where("bmn_aset_kategori", $bmn_aset_kategori);
      $this->db->where("bmn_aset_id", $bmn_aset_id);
      $this->db->update("z_bmn_aset_image", $reset_thumbnail);
      
      $data['thumbnail']         = 1;
      $data['modified_by']       = $this->auth->user_id();
      $data['modified_username'] = $this->auth->user_name();
      $data['modified_on']       = date('Y-m-d H:i:s', time());
      $this->db->where("id", $id);
      $hasil = $this->db->update("z_bmn_aset_image", $data);
      if ($hasil)
      {
        Template::set_message('Gambar berhasil dijadikan Thumbnail', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/aset_image/'.base64_encode($bmn_aset_kategori).'/'.base64_encode($bmn_aset_id));
      }
      else
      {
        Template::set_message('Gambar gagal dijadikan Thumbnail', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/aset_image/'.base64_encode($bmn_aset_kategori).'/'.base64_encode($bmn_aset_id));
      }
    }
    else
    {
      Template::set_message('Gambar tidak tersedia', 'error');
      Template::redirect($this->module_path.$this->controller_path.'/aset_image/'.base64_encode($bmn_aset_kategori).'/'.base64_encode($bmn_aset_id));
    }
  }
  
  public function aset_image_delete()
  {
    $this->auth->restrict('Ebmn.Master.Aset_tik');
    $bmn_aset_kategori = base64_decode($this->uri->segment(4));
    $bmn_aset_id       = base64_decode($this->uri->segment(5));
    $id                = base64_decode($this->uri->segment(6));
    $detail            = $this->bmn_model->get_aset_image_detail($id);
    if ($detail)
    {
      $data['deleted']           = 1;
      $data['modified_by']       = $this->auth->user_id();
      $data['modified_username'] = $this->auth->user_name();
      $data['modified_on']       = date('Y-m-d H:i:s', time());
      $this->db->where("id", $id);
      $hasil = $this->db->update("z_bmn_aset_image", $data);
      if ($hasil)
      {
        $dir = './uploads/lampiran/ebmn/master/' . $detail->file_pendukung;
        unlink($dir);
        
        Template::set_message('Gambar berhasil dihapus', 'success');
        Template::redirect($this->module_path.$this->controller_path.'/aset_image/'.base64_encode($bmn_aset_kategori).'/'.base64_encode($bmn_aset_id));
      }
      else
      {
        Template::set_message('Gambar gagal dihapus', 'error');
        Template::redirect($this->module_path.$this->controller_path.'/aset_image/'.base64_encode($bmn_aset_kategori).'/'.base64_encode($bmn_aset_id));
      }
    }
    else
    {
      Template::set_message('Gambar tidak tersedia', 'error');
      Template::redirect($this->module_path.$this->controller_path.'/aset_image/'.base64_encode($bmn_aset_kategori).'/'.base64_encode($bmn_aset_id));
    }
  }
}
