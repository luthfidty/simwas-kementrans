<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Transaksi extends Cms_Controller {
  
  var $module_path = '/ewai';
  var $controller_path = '/transaksi';
  
  //--------------------------------------------------------------------
  
  public function __construct()
  {
    parent::__construct();
    $this->load->model('wai_kgb_model', null, true);
    $this->load->model('wai_lampiran_model', null, true);
  }
  
  public function index()
  {
    Template::redirect($this->module_path.$this->controller_path.'/pengajuan_kgb');
  }
  
  public function pengajuan_kgb()
  {
    $this->auth->restrict('Ewai.Transaksi.Pengajuan_kgb');
    
    $list_satker['ALL'] = 'Pilih Semua';
    $query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
    foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
    Template::set('list_satker', $list_satker);
    
    $list_tipe_pengajuan = array(
      '0' => 'Pengajuan Pertama',
      '1' => 'Pengajuan Berikutnya',
    );
    Template::set('list_tipe_pengajuan', $list_tipe_pengajuan);
    
    $list_status_usulan = array(
      'ALL' => 'Pilih Semua',
      '0'   => 'Belum Diusulkan',
      '1'   => 'Sudah Diusulkan',
    );
    Template::set('list_status_usulan', $list_status_usulan);
    
    $satker_id      = 'ALL';
    $tipe_pengajuan = 0;
    $status_usulan  = 'ALL';
    Template::set('satker_id', $satker_id);
    Template::set('tipe_pengajuan', $tipe_pengajuan);
    Template::set('status_usulan', $status_usulan);
    Template::set('toolbar_title', 'Pengajuan KGB');
    Template::render('wide_simwas');
  }
  
  public function pengajuan_kgb_list()
  {
    $this->auth->restrict('Ewai.Transaksi.Pengajuan_kgb');
    $satker_id      = base64_decode($this->uri->segment(4));
    $tipe_pengajuan = base64_decode($this->uri->segment(5));
    $status_usulan  = base64_decode($this->uri->segment(6));
    
    $this->db->select("a.*, b.nama as unit_nama, c.nama as bagian_nama, d.nama as satker_nama, x.id as kgb_id, x.tipe as tipe_pengajuan", false);
    $this->db->from("z_manajemen_auditor a");
    $this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id","LEFT");
    $this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id","LEFT");
    $this->db->join("z_manajemen_auditee d","a.auditee_id = d.id","LEFT");
    $this->db->join("z_wai_kgb x","a.id = x.pegawai_id AND x.tipe = '$tipe_pengajuan' AND x.deleted = 0","LEFT");
    $this->db->where("a.status_pegawai", "PNS");
    $this->db->where("a.deleted", 0);
    $this->db->where("a.users_id !=", 0);
    $this->db->where("a.nip !=", 0);
    if ($satker_id != 'ALL')
    {
      $this->db->where("a.inspektorat_id", $satker_id);
    }
    $this->db->order_by("a.inspektorat_id","ASC");
    $this->db->order_by("a.golongan","DESC");
    $this->db->order_by("a.jabatan","ASC");
    $this->db->order_by("a.nama","ASC");
    $this->db->group_by("a.id");
    $result = $this->db->get()->result();
    Template::set('result',$result);
    
    Template::set('satker_id', $satker_id);
    Template::set('tipe_pengajuan', $tipe_pengajuan);
    Template::set('status_usulan', $status_usulan);
    Template::render();
  }
  
  public function pengajuan_kgb_form()
  {
    $this->auth->restrict('Ewai.Transaksi.Pengajuan_kgb');
    $pegawai_id     = base64_decode($this->uri->segment(4));
    $tipe_pengajuan = base64_decode($this->uri->segment(5));
    $id             = base64_decode($this->uri->segment(6));
    
    $header = $this->wai_kgb_model->get_header($pegawai_id);
    Template::set('header',$header);
    
    $histori = $this->wai_kgb_model->get_list_kgb_histori($pegawai_id, $id);
    Template::set('histori',$histori);
    
    $detail = $this->wai_kgb_model->get_detail_kgb($id);
    Template::set('detail',$detail);
    
    if ($detail)
    {
      $kop_surat = $detail->kop_surat;
    }
    else
    {
      if ($header->inspektorat_id == 1)
      {
        $kop_surat = 'SEKRETARIAT-INSPEKTORAT-JENDERAL-NEW.jpg';
      }
      else if ($header->inspektorat_id == 3)
      {
        $kop_surat = 'INSPEKTORAT-I-NEW.jpg';
      }
      else if ($header->inspektorat_id == 4)
      {
        $kop_surat = 'INSPEKTORAT-II-NEW.jpg';
      }
      else if ($header->inspektorat_id == 5)
      {
        $kop_surat = 'INSPEKTORAT-III-NEW.jpg';
      }
      else if ($header->inspektorat_id == 6)
      {
        $kop_surat = 'INSPEKTORAT-IV-NEW.jpg';
      }
      else
      {
        $kop_surat = 'INSPEKTORAT-JENDERAL-NEW.jpg';
      }
    }
    Template::set('kop_surat', $kop_surat);
    
    $list_golongan = array(
      ''      => 'Pilih Golongan',
      'I/a'   => 'I/a',
      'I/b'   => 'I/b',
      'I/c'   => 'I/c',
      'I/d'   => 'I/d',
      'II/a'  => 'II/a',
      'II/b'  => 'II/b',
      'II/c'  => 'II/c',
      'II/d'  => 'II/d',
      'III/a' => 'III/a',
      'III/b' => 'III/b',
      'III/c' => 'III/c',
      'III/d' => 'III/d',
      'IV/a'  => 'IV/a',
      'IV/b'  => 'IV/b',
      'IV/c'  => 'IV/c',
      'IV/d'  => 'IV/d',
      'IV/e'  => 'IV/e',
    );
    Template::set('list_golongan', $list_golongan);
    
    Template::set('pegawai_id', $pegawai_id);
    Template::set('tipe_pengajuan', $tipe_pengajuan);
    Template::set('id', $id);
    Template::render();
  }
  
  public function pengajuan_kgb_lampiran_list()
  {
    $this->auth->restrict('Ewai.Transaksi.Pengajuan_kgb');
    $kgb_id     = base64_decode($this->uri->segment(4));
    $pegawai_id = base64_decode($this->uri->segment(5));
    $detail              = $this->wai_kgb_model->get_detail_kgb($kgb_id);
    $sk_cpns             = $this->wai_lampiran_model->getLampiranKGB(0, $pegawai_id, 'SK CPNS');
    $sk_pns              = $this->wai_lampiran_model->getLampiranKGB(0, $pegawai_id, 'SK PNS');
    $sk_pangkat_terakhir = $this->wai_lampiran_model->getLampiranKGB($kgb_id, $pegawai_id, 'SK PANGKAT TERAKHIR');
    $surat_kgb_terakhir  = $this->wai_lampiran_model->getLampiranKGB($kgb_id, $pegawai_id, 'SURAT KGB TERAKHIR');
    $skp_terakhir        = $this->wai_lampiran_model->getLampiranKGB($kgb_id, $pegawai_id, 'SKP TERAKHIR');
    $sk_humdis           = $this->wai_lampiran_model->getLampiranKGB($kgb_id, $pegawai_id, 'SK HUKUMAN DISIPLIN');
    Template::set('kgb_id', $kgb_id);
    Template::set('pegawai_id', $pegawai_id);
    Template::set('detail', $detail);
    Template::set('sk_cpns', $sk_cpns);
    Template::set('sk_pns', $sk_pns);
    Template::set('sk_pangkat_terakhir', $sk_pangkat_terakhir);
    Template::set('surat_kgb_terakhir', $surat_kgb_terakhir);
    Template::set('skp_terakhir', $skp_terakhir);
    Template::set('sk_humdis', $sk_humdis);
    Template::render();
  }
  
  public function pengajuan_kgb_form_lampiran()
  {
    $this->auth->restrict('Ewai.Transaksi.Pengajuan_kgb');
    $kode       = base64_decode($this->uri->segment(4));
    $pegawai_id = base64_decode($this->uri->segment(5));
    $kategori   = base64_decode($this->uri->segment(6));
    
    if ($kategori == 'SK CPNS' || $kategori == 'SK PNS')
    {
      $kode = 'ALL';
    }
    
    Template::set('kode', $kode);
    Template::set('pegawai_id', $pegawai_id);
    Template::set('kategori', $kategori);
    Template::set('toolbar_title', 'Upload Berkas <b class="fcorange">'.$kategori.'</b>');
    Template::render();
  }
  
  public function pengajuan_kgb_preview()
  {
    $this->auth->restrict('Ewai.Transaksi.Pengajuan_kgb');
    $kgb_id = base64_decode($this->uri->segment(4));
    $data['detail']        = $this->wai_kgb_model->get_detail_kgb($kgb_id);
    $data['toolbar_title'] = 'Preview Surat KGB Nomor '.$data['detail']->nomor;
    $this->load->library('pdf');
    $html = $this->load->view('ewai/transaksi/pengajuan_kgb_preview', $data, true);
    $this->pdf->createPDF($html, $data['toolbar_title'], false, 'A4', 'potrait');
  }
  
  public function pengajuan_kgb_reject()
  {
    $this->auth->restrict('Ewai.Transaksi.Pengajuan_kgb');
    $kgb_id = base64_decode($this->uri->segment(4));
    $status = base64_decode($this->uri->segment(5));
    
    Template::set('kgb_id', $kgb_id);
    Template::set('status', $status);
    Template::set('toolbar_title', 'Alasan Dikembalikan');
    Template::render();
  }
  
  public function save_kgb()
  {
    $this->auth->restrict('Ewai.Transaksi.Pengajuan_kgb');
    $id 			                  = $this->input->post('id');
    $tipe 	                    = $this->input->post('tipe');
    $tanggal_sk 	              = $this->input->post('tanggal_sk');
    $pegawai_id 	              = $this->input->post('pegawai_id');
    $satker_id 	                = $this->input->post('satker_id');
    $nomor 	                    = $this->input->post('nomor');
    $nama 	                    = $this->input->post('nama');
    $nip 	                      = $this->input->post('nip');
    $pangkat_golongan 	        = $this->input->post('pangkat_golongan');
    $jabatan 	                  = $this->input->post('jabatan');
    $gapok_terakhir             = (float)str_replace('.', '', $this->input->post('gapok_terakhir'));
    $jabatan_penetapan_terakhir = $this->input->post('jabatan_penetapan_terakhir');
    $tanggal_sk_terakhir 	      = $this->input->post('tanggal_sk_terakhir');
    $nomor_sk_terakhir 	        = $this->input->post('nomor_sk_terakhir');
    $tmt_terakhir 	            = $this->input->post('tmt_terakhir');
    $masa_kerja_terakhir 	      = $this->input->post('masa_kerja_terakhir');
    $gapok_baru                 = (float)str_replace('.', '', $this->input->post('gapok_baru'));
    $masa_kerja_baru 	          = $this->input->post('masa_kerja_baru');
    $golongan 	                = $this->input->post('golongan');
    $tmt_baru 	                = $this->input->post('tmt_baru');
    $jabatan_penetapan 	        = $this->input->post('jabatan_penetapan');
    $nama_penetapan 	          = $this->input->post('nama_penetapan');
    $tembusan 	                = $this->input->post('tembusan');
    $kop_surat 	                = $this->input->post('kop_surat');
    $perpres_kgb 	              = $this->input->post('perpres_kgb');
    $perpres_kgb_tanggal 	      = $this->input->post('perpres_kgb_tanggal');
    
    if (trim($tanggal_sk) == '') { $tanggal_sk = null; }
    if (trim($tanggal_sk_terakhir) == '') { $tanggal_sk_terakhir = null; }
    if (trim($tmt_terakhir) == '') { $tmt_terakhir = null; }
    if (trim($tmt_baru) == '') { $tmt_baru = null; }
    
    if (count($tembusan) > 0) {
      for ($i = 0; $i < count($tembusan); $i++) {
        $data_tembusan[] = $tembusan[$i];
      }
      $list_tembusan = json_encode($data_tembusan);
    }
    else {
      $list_tembusan = null;
    }
    
    $data = array(
      'tipe' 		                   => $tipe,
      'nomor' 		                 => $nomor,
      'tanggal' 		               => $tanggal_sk,
      'pegawai_id' 		             => $pegawai_id,
      'satker_id' 		             => $satker_id,
      'nama' 		                   => $nama,
      'nip' 		                   => $nip,
      'pangkat_golongan' 		       => $pangkat_golongan,
      'jabatan' 		               => $jabatan,
      'gapok_terakhir' 		         => $gapok_terakhir,
      'jabatan_penetapan_terakhir' => $jabatan_penetapan_terakhir,
      'tanggal_sk_terakhir'        => $tanggal_sk_terakhir,
      'nomor_sk_terakhir'          => $nomor_sk_terakhir,
      'tmt_terakhir' 		           => $tmt_terakhir,
      'masa_kerja_terakhir' 		   => $masa_kerja_terakhir,
      'gapok_baru' 		             => $gapok_baru,
      'masa_kerja_baru' 	         => $masa_kerja_baru,
      'golongan' 	                 => $golongan,
      'tmt_baru' 		               => $tmt_baru,
      'pegawai_penetapan_id'       => 0,
      'jabatan_penetapan' 		     => $jabatan_penetapan,
      'nama_penetapan' 		         => $nama_penetapan,
      'tembusan' 		               => $list_tembusan,
      'kop_surat' 		             => $kop_surat,
      'perpres_kgb' 		           => $perpres_kgb,
      'perpres_kgb_tanggal' 		   => $perpres_kgb_tanggal,
    );
    
    if ($id != '') {
      $data['modified_by']       = $this->auth->user_id();
      $data['modified_username'] = $this->auth->user_name();
      $data['modified_on']       = date('Y-m-d H:i:s', time());
      $this->db->where("id", $id);
      $hasil = $this->db->update("z_wai_kgb", $data);
      
      $result['kgb_id'] = $id;
    } else {
      $data['created_by']       = $this->auth->user_id();
      $data['created_username'] = $this->auth->user_name();
      $data['created_on']       = date('Y-m-d H:i:s', time());
      $hasil = $this->wai_kgb_model->insert($data);
      
      $result['kgb_id'] = $hasil;
    }
    
    $result['pegawai_id'] = $pegawai_id;
    $result['tipe']       = $tipe;
    
    if ($hasil) {
      $result['status'] = 'success';
      $result['msg']    = 'KGB berhasil disimpan';
    } else {
      $result['status'] = 'error';
      $result['msg']    = 'KGB gagal disimpan';
    }
    die(json_encode($result));
  }
  
  public function save_kgb_lampiran()
  {
    $this->auth->restrict('Ewai.Transaksi.Pengajuan_kgb');
    $kode 		  = $this->input->post('kode');
    $pegawai_id = $this->input->post('pegawai_id');
    $kategori 	= $this->input->post('kategori');
    $keterangan = $this->input->post('keterangan');
    $uploaddir 	= './uploads/lampiran/ewai/kgb/';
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
            $data_lampiran = array(
              "kode"       => $kode,
              "pegawai_id" => $pegawai_id,
              "kategori"   => $kategori,
              "keterangan" => $keterangan,
            );
            $data_lampiran['file_pendukung']   = $upload['file_name'];
            $data_lampiran['file_ukuran']      = $size_file;
            $data_lampiran['file_tipe']        = strtolower($ext_file);
            $data_lampiran['created_by']       = $this->auth->user_id();
            $data_lampiran['created_username'] = $this->auth->user_name();
            $data_lampiran['created_on']       = date('Y-m-d H:i:s', time());
            $this->wai_lampiran_model->insert($data_lampiran);
          }
        }
      }
    }
    
    $result['kgb_id']     = $kode;
    $result['pegawai_id'] = $pegawai_id;
    
    if ($upload) {
      $result['status'] = 'success';
      $result['msg']    = 'Berkas '.$kategori.' berhasil diupload';
    } else {
      $result['status'] = 'error';
      $result['msg']    = 'Berkas '.$kategori.' gagal diupload';
    }
    die(json_encode($result));
  }
  
  public function save_kgb_status()
  {
    $this->auth->restrict('Ewai.Transaksi.Pengajuan_kgb');
    $kgb_id  = $this->input->post('kgb_id');
    $status  = $this->input->post('status');
    $catatan = $this->input->post('catatan');
    
    $cek = $this->wai_kgb_model->get_detail_kgb($kgb_id);
    if ($cek)
    {
      if ($status == 1)
      {
        $msg = 'KGB telah berhasil diajukan';
      }
      else if ($status == 2)
      {
        $msg = 'KGB telah berhasil diverifikasi';
      }
      else if ($status == 3)
      {
        if (trim($catatan) != '')
        {
          $msg = 'KGB telah dikembalikan ('.$catatan.')';
        }
        else
        {
          $msg = 'KGB telah dikembalikan';
        }
      }
      else if ($status == 4)
      {
        $msg = 'KGB telah berhasil diajukan ke PPABP';
      }
      else if ($status == 5)
      {
        $msg = 'KGB telah berhasil diproses oleh PPABP';
      }
      else
      {
        $msg = '-';
      }
      
      $data = array(
        'status' 		        => $status,
        'modified_by' 		  => $this->auth->user_id(),
        'modified_username' => $this->auth->user_name(),
        'modified_on' 		  => date('Y-m-d H:i:s', time()),
      );
      
      if (trim($catatan) != '')
      {
        $data['catatan'] = $catatan;
      }
      
      $this->db->where("id", $kgb_id);
      $hasil = $this->db->update("z_wai_kgb", $data);
      
      $result['kgb_id']       = $cek->id;
      $result['pegawai_id']   = $cek->pegawai_id;
      $result['pegawai_nama'] = $cek->nama;
      $result['tipe']         = $cek->tipe;
      
      if ($hasil) {
        Modules::run('notification/notification/save_komentar', base64_encode($kgb_id), base64_encode('NORMAL'), base64_encode('KGB EWAI'), base64_encode('KOMENTAR'), base64_encode('MODAL'), base64_encode(0), base64_encode('Pengajuan Kenaikan Gaji Berkala'), base64_encode($msg), base64_encode(''));
        
        $result['status'] = 'success';
        $result['msg']    = $msg;
      } else {
        $result['status'] = 'error';
        $result['msg']    = 'KGB gagal disimpan';
      }
    }
    else
    {
      $result['status'] = 'error';
      $result['msg']    = 'Data KGB tidak tersedia';
    }
    
    die(json_encode($result));
  }
  
  public function verifikasi_kgb()
  {
    $this->auth->restrict('Ewai.Transaksi.Verifikasi_kgb');
    
    $list_satker['ALL'] = 'Pilih Semua';
    $query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
    foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
    Template::set('list_satker', $list_satker);
    
    $list_status = array(
      'ALL' => 'Pilih Semua',
      '1'   => 'Belum Di Verifikasi',
      '2'   => 'Sudah Di Verifikasi',
    );
    Template::set('list_status', $list_status);
    
    $satker_id     = 'ALL';
    $status        = 'ALL';
    $tanggal_awal  = date('Y-m-01');
    $tanggal_akhir = date('Y-m-t');
    $kgb_id        = 'ALL';
    Template::set('satker_id', $satker_id);
    Template::set('status', $status);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('kgb_id', $kgb_id);
    Template::set('toolbar_title', 'Verifikasi KGB');
    Template::render('wide_simwas');
  }
  
  public function verifikasi_kgb_list()
  {
    $this->auth->restrict('Ewai.Transaksi.Verifikasi_kgb');
    $satker_id     = base64_decode($this->uri->segment(4));
    $status        = base64_decode($this->uri->segment(5));
    $tanggal_awal  = base64_decode($this->uri->segment(6));
    $tanggal_akhir = base64_decode($this->uri->segment(7));
    $kgb_id        = base64_decode($this->uri->segment(8));
    
    $result = $this->wai_kgb_model->get_list_kgb_verifikasi($satker_id, $status, $tanggal_awal, $tanggal_akhir, $kgb_id);
    Template::set('result',$result);
    
    $jml_verifikasi1 = $this->wai_kgb_model->get_list_kgb_verifikasi($satker_id, 1, $tanggal_awal, $tanggal_akhir, $kgb_id);
    Template::set('jml_verifikasi1', $jml_verifikasi1);
    
    $jml_verifikasi2 = $this->wai_kgb_model->get_list_kgb_verifikasi($satker_id, 2, $tanggal_awal, $tanggal_akhir, $kgb_id);
    Template::set('jml_verifikasi2', $jml_verifikasi2);
    
    Template::set('satker_id', $satker_id);
    Template::set('status', $status);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('kgb_id', $kgb_id);
    Template::render();
  }
  
  public function ppabp_kgb()
  {
    $this->auth->restrict('Ewai.Transaksi.Ppabp_kgb');
    
    $list_satker['ALL'] = 'Pilih Semua';
    $query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
    foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
    Template::set('list_satker', $list_satker);
    
    $list_status = array(
      'ALL' => 'Pilih Semua',
      '4'   => 'Belum Di Proses',
      '5'   => 'Sudah Di Proses',
    );
    Template::set('list_status', $list_status);
    
    $satker_id     = 'ALL';
    $status        = 'ALL';
    $tanggal_awal  = date('Y-m-01');
    $tanggal_akhir = date('Y-m-t');
    $kgb_id        = 'ALL';
    Template::set('satker_id', $satker_id);
    Template::set('status', $status);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('kgb_id', $kgb_id);
    Template::set('toolbar_title', 'Verifikasi KGB');
    Template::render('wide_simwas');
  }
  
  public function ppabp_kgb_list()
  {
    $this->auth->restrict('Ewai.Transaksi.Ppabp_kgb');
    $satker_id     = base64_decode($this->uri->segment(4));
    $status        = base64_decode($this->uri->segment(5));
    $tanggal_awal  = base64_decode($this->uri->segment(6));
    $tanggal_akhir = base64_decode($this->uri->segment(7));
    $kgb_id        = base64_decode($this->uri->segment(8));
    
    $result = $this->wai_kgb_model->get_list_kgb_ppabp($satker_id, $status, $tanggal_awal, $tanggal_akhir, $kgb_id);
    Template::set('result',$result);
    
    $jml_proses1 = $this->wai_kgb_model->get_list_kgb_ppabp($satker_id, 4, $tanggal_awal, $tanggal_akhir, $kgb_id);
    Template::set('jml_proses1', $jml_proses1);
    
    $jml_proses2 = $this->wai_kgb_model->get_list_kgb_ppabp($satker_id, 5, $tanggal_awal, $tanggal_akhir, $kgb_id);
    Template::set('jml_proses2', $jml_proses2);
    
    Template::set('satker_id', $satker_id);
    Template::set('status', $status);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('kgb_id', $kgb_id);
    Template::render();
  }
  
  public function monitoring_kgb()
  {
    $this->auth->restrict('Ewai.Transaksi.Monitoring_kgb');
    
    $list_satker['ALL'] = 'Pilih Semua';
    $query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
    foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
    Template::set('list_satker', $list_satker);
    
    $list_status = array(
      'ALL' => 'Pilih Semua',
      '0'   => 'Draft',
      '1'   => 'Diajukan',
      '2'   => 'Diverifikasi',
      '3'   => 'Dikembalikan',
      '4'   => 'Diajukan Ke PPABP',
      '5'   => 'Sudah Diproses PPABP',
    );
    Template::set('list_status', $list_status);
    
    $satker_id     = 'ALL';
    $status        = 'ALL';
    $tanggal_awal  = date('Y-m-01');
    $tanggal_akhir = date('Y-m-t');
    $kgb_id        = 'ALL';
    Template::set('satker_id', $satker_id);
    Template::set('status', $status);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('kgb_id', $kgb_id);
    Template::set('toolbar_title', 'Monitoring KGB');
    Template::render('wide_simwas');
  }
  
  public function monitoring_kgb_list()
  {
    $this->auth->restrict('Ewai.Transaksi.Monitoring_kgb');
    $satker_id     = base64_decode($this->uri->segment(4));
    $status        = base64_decode($this->uri->segment(5));
    $tanggal_awal  = base64_decode($this->uri->segment(6));
    $tanggal_akhir = base64_decode($this->uri->segment(7));
    $kgb_id        = base64_decode($this->uri->segment(8));
    
    $result = $this->wai_kgb_model->get_list_kgb_monitoring($satker_id, $status, $tanggal_awal, $tanggal_akhir, $kgb_id);
    Template::set('result',$result);
    
    Template::set('satker_id', $satker_id);
    Template::set('status', $status);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::set('kgb_id', $kgb_id);
    Template::render();
  }
}
