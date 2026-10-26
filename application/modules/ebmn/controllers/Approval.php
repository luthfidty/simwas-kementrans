<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Approval extends Cms_Controller {
	
	var $module_path = '/ebmn';
	var $controller_path = '/approval';
	
	//--------------------------------------------------------------------
	
	public function __construct() 
	{
		parent::__construct();
		$this->load->model('bmn_model', null, true);
		$this->load->model('bmn_aset_tik_model', null, true);
		$this->load->model('bmn_aset_non_tik_model', null, true);
		$this->load->model('bmn_aset_alat_angkutan_model', null, true);
		$this->load->model('bmn_peminjaman_model', null, true);
		$this->load->model('bmn_pengembalian_model', null, true);
		$this->load->model('bmn_pemeliharaan_model', null, true);
		$this->load->model('bmn_pengembalian_gambar_model', null, true);
		$this->load->model('bmn_pemeliharaan_gambar_model', null, true);
		$this->load->model('espj/spj_non_model', null, true);
		$this->load->model('crm/crm_wa_receiver_model', null, true);
	}
	
	public function penyerahan_pesanan()
	{
		$this->auth->restrict('Ebmn.Approval.Penyerahan_pesanan');
		$tanggal_awal  = date('Y-m-01');
		$tanggal_awal  = date('Y-m-d', strtotime('-1 month', strtotime($tanggal_awal)));
		$tanggal_akhir = date('Y-m-t');
		$pegawai_id    = 'ALL';
		
		$list_pegawai['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pegawai_id',$pegawai_id);
		
		Template::set('toolbar_title', 'Penyerahan Aset');
		Template::render();
	}
	
	public function penyerahan_pesanan_content()
	{
		$this->auth->restrict('Ebmn.Approval.Penyerahan_pesanan');
		$tanggal_awal     = base64_decode($this->uri->segment(4));
		$tanggal_akhir    = base64_decode($this->uri->segment(5));
		$pegawai_id       = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("tanggal_peminjaman BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("pegawai_id", $pegawai_id);
		}
		$this->db->where("pengajuan_status = '7'");
		$this->db->where("penyerahan = '0'");
		$this->db->order_by("tanggal_peminjaman","ASC");
		$this->db->order_by("kode_pengajuan","DESC");
		$this->db->group_by("kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::set('tanggal_awal',$tanggal_awal);
		Template::set('tanggal_akhir',$tanggal_akhir);
		Template::set('pegawai_id',$pegawai_id);
		Template::render();
	}
	
	public function penyerahan_pesanan_proses()
	{
		$this->auth->restrict('Ebmn.Approval.Penyerahan_pesanan');
		$peminjaman_id = base64_decode($this->uri->segment(4));
		
		$data_peminjaman = $this->bmn_peminjaman_model->get_detail($peminjaman_id);
		Template::set('data_peminjaman', $data_peminjaman);
		
		$detail = Modules::run('ebmn/ebmn/get_aset', $data_peminjaman->aset_kategori, $data_peminjaman->aset_id);
		Template::set('detail', $detail);
		
		Template::set('toolbar_title', 'Penyerahan Aset');
		Template::set('peminjaman_id',$peminjaman_id);
		Template::render();
	}
	
	public function penyerahan_pesanan_save()
	{
		$this->auth->restrict('Ebmn.Approval.Penyerahan_pesanan');
		$peminjaman_id    = $this->input->post('peminjaman_id');
		$jenis            = $this->input->post('jenis');
		$keterangan       = $this->input->post('keterangan');
		$fileStatus       = false;
		$uploaddir        = './uploads/lampiran/ebmn/';
		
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
							"peminjaman_id"   => $peminjaman_id,
							"kategori"        => 'PEMINJAMAN',
							"keterangan"      => $keterangan,
						);
						$data['file_pendukung']   = $nama_file;
						$data['file_ukuran']      = $size_file;
						$data['file_tipe']        = strtolower($ext_file);
						$data['created_by']       = $this->auth->user_id();
						$data['created_username'] = $this->auth->user_name();
						$data['created_on']       = date('Y-m-d H:i:s', time());
						$hasil = $this->bmn_pengembalian_gambar_model->insert($data);
					}
				}
			}
		}
		
		if ($hasil) {
			if (COUNT($jenis) > 0) {
				for ($i=0; $i < COUNT($jenis); $i++) { 
					$data_checklist = array(
						'peminjaman_id'     => $peminjaman_id, 
						'kategori'     		=> 'PEMINJAMAN', 
						'jenis'             => $jenis[$i], 
						'created_by'        => $this->auth->user_id(), 
						'created_username'  => $this->auth->user_name(), 
						'created_on'        => date('Y-m-d H:i:s', time()), 
					);
					$this->db->insert("z_bmn_checklist", $data_checklist);
				}
			}

			$data2['penyerahan']    = 1;
			$data2['penyerahan_by'] = $this->auth->user_id();
			$data2['penyerahan_on'] = date('Y-m-d H:i:s', time());
			$this->db->where("id", $peminjaman_id);
			$this->db->update("z_bmn_peminjaman", $data2);
			
			$result['status'] = 'success';
			$result['msg']    = 'Aset telah berhasil diserahkan.';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Aset telah gagal diserahkan.';
		}
		die(json_encode($result));
	}
	
	public function verifikasi_pesanan() 
	{
		$this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$tabs = $this->input->get('tabs');
		
		$pegawai_id    = 'ALL';
		$tanggal_awal  = date('Y-m-01');
		$tanggal_akhir = date('Y-m-t');
		
		$list_pegawai['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pegawai_id',$pegawai_id);
		Template::set('tabs',$tabs);
		Template::set('toolbar_title','Verifikasi Pesanan');
		Template::render('wide_simwas');
	}
	
	public function validasi_pesanan() 
	{
		$this->auth->restrict('Ebmn.Approval.Validasi_pesanan');
		$tabs = $this->input->get('tabs');
		
		$pegawai_id    = 'ALL';
		$tanggal_awal  = date('Y-01-01');
		$tanggal_akhir = date('Y-m-t');
		
		$list_pegawai['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pegawai_id',$pegawai_id);
		Template::set('tabs',$tabs);
		Template::set('toolbar_title','Validasi Pesanan');
		Template::render();
	}
	
	public function validasi_pesanan_content() 
	{
		$this->auth->restrict('Ebmn.Approval.Validasi_pesanan');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pegawai_id    = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("pengajuan_status", 4);
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("pegawai_id", $pegawai_id);
		}
		$this->db->order_by("tanggal_peminjaman","ASC");
		$this->db->order_by("kode_pengajuan","DESC");
		$this->db->group_by("kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::render();
	}
	
	public function validasi_pesanan_content_pengembalian() 
	{
		$this->auth->restrict('Ebmn.Approval.Validasi_pesanan');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pegawai_id    = base64_decode($this->uri->segment(6));
		
		$this->db->select("a.*, b.internal_id, b.aset_kategori, b.aset_id, b.tanggal_peminjaman, b.tanggal_pengembalian, a.tanggal as tanggal_penyerahan, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan", false);
		$this->db->from("z_bmn_pengembalian a");
		$this->db->join("z_bmn_peminjaman b","a.peminjaman_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pengajuan_status", 4);
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("b.pegawai_id", $pegawai_id);
		}
		$this->db->order_by("a.tanggal","ASC");
		$this->db->order_by("a.kode","DESC");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::render();
	}
	
	public function validasi_pesanan_proses() 
	{
		$this->auth->restrict('Ebmn.Approval.Validasi_pesanan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('submit')) 
		{
			$id                    = $this->input->post('id');
			$validasi              = $this->input->post('validasi');
			$nomor                 = $this->input->post('nomor');
			$keterangan   		   = $this->input->post('keterangan');
			$keterangan_tambahan2  = $this->input->post('keterangan_tambahan2');
			$tanggal_pengambilan   = $this->input->post('tanggal_pengambilan');
			$aset_id 			   = $this->input->post('aset_id');
			$aset_kategori 		   = $this->input->post('aset_kategori');
			$jumlah_unit           = COUNT($id);
			if ($jumlah_unit > 0) 
			{
				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$data = array(
						'nomor'                => $nomor, 
						'tanggal_pengambilan'  => $tanggal_pengambilan[$i], 
						'keterangan'           => $keterangan, 
						'keterangan_tambahan2' => $keterangan_tambahan2[$i], 
					);
					
					// 1. CEK DULU APAKAH INI PERPANJANGAN
					$cek_peminjaman = $this->db->get_where('z_bmn_peminjaman', ['id' => $id[$i]])->row();
					$is_perpanjangan = $cek_peminjaman ? $cek_peminjaman->perpanjangan : 0;

					if ($validasi[$i] != '') 
					{
						$status_validasi = $validasi[$i];
						if ($status_validasi == 5) { // DITERIMA
							$data['status_master'] = 1;
							$data['pengajuan_status'] = $status_validasi;
						} else if ($status_validasi == 6) { // JIKA DITOLAK
							if ($is_perpanjangan == 1) {
								// Khusus perpanjangan ditolak: kembalikan ke tab Disetujui
								$data['status_master'] = 1;
								$data['pengajuan_status'] = 7;
								$data['perpanjangan'] = 2; // Tanda perpanjangan ditolak
							} else {
								// Penolakan normal
								$data['status_master'] = 0;
								$data['pengajuan_status'] = $status_validasi;
							}
						}
					}
					else
					{
						$data['status_master'] = 0;
						$data['pengajuan_status'] = 4;
					}
					
					// 2. SET DATA WAKTU VALIDASI
					if ($validasi[$i] != '') 
					{
						$data['validasi']        = 1;
						$data['validasi_by']     = $this->auth->user_id();
						$data['validasi_on']     = date('Y-m-d H:i:s', time());
					}
					else
					{
						$data['validasi']        = 0;
						$data['validasi_by']     = null;
						$data['validasi_on']     = null;
					}
					
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					
					// 3. BARU KITA UPDATE KE DATABASE
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_bmn_peminjaman", $data);

					// Kirim WhatsApp
					if ($validasi[$i] == 5) {
						$this->kirim_wa_peminjaman($id[$i], 'PERSETUJUAN BMN');
					}
				}
				if ($hasil) 
				{
					Template::set_message('Pengajuan berhasil disimpan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/validasi_pesanan');
				}
				else 
				{
					Template::set_message('Pengajuan gagal disimpan, silahkan hubungi Administrator', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/validasi_pesanan');
				}
			}
			else
			{
				Template::set_message('Pengajuan gagal disimpan, pastikan data unit tersedia', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/validasi_pesanan');
			}
		}
		
		$this->db->select("a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		$this->db->where("a.pengajuan_status", 4);
		$result = $this->db->get()->result();
		Template::set('result',$result);

		$data_penugasan  = $this->bmn_peminjaman_model->get_st_detail($result[0]->internal_id);
		Template::set('data_penugasan', $data_penugasan);
		
		if ($result[0]->tanggal_pengembalian == null) 
		{
			$tanggal_pengembalian = '-';
			$jumlah_hari          = '-';
		}
		else
		{
			$tanggal_pengembalian = tanggal($result[0]->tanggal_pengembalian);
			
			$awal         = new DateTime($result[0]->tanggal_peminjaman);
			$akhir        = new DateTime($result[0]->tanggal_pengembalian);
			$interval     = $awal->diff($akhir);
			$jumlah_hari  = ($interval->days + 1)." Hari";
		}
		Template::set('jumlah_hari',$jumlah_hari);
		Template::set('tanggal_pengembalian',$tanggal_pengembalian);
		
		if ($result[0]->metode == 1) 
		{
			$metode = 'Pemakaian';
		}
		else
		{
			$metode = 'Peminjaman';
		}
		Template::set('metode',$metode);
		
		$list_validasi = array(
			'' => 'Pilih', 
			'5' => 'Setujui', 
			'6' => 'Tolak', 
		);
		Template::set('list_validasi', $list_validasi);
		Template::render();
	}

	public function validasi_pesanan_save()
	{
		$this->auth->restrict('Ebmn.Approval.Validasi_pesanan');
		$kode_pengajuan       = $this->input->post('kode_pengajuan');
		$pengajuan_status     = $this->input->post('pengajuan_status');
		$keterangan_tambahan2 = $this->input->post('keterangan_tambahan2');
		$jumlah_pengajuan     = COUNT($kode_pengajuan);
		
		if ($jumlah_pengajuan > 0) {
			for ($i=0; $i < $jumlah_pengajuan; $i++) { 
				$data = array(
					'validasi'             => 1, 
					'validasi_by'          => $this->auth->user_id(), 
					'validasi_on'          => date('Y-m-d H:i:s', time()), 
					'keterangan_tambahan2' => $keterangan_tambahan2, 
				);
			
				// LOGIKA VALIDASI & PERPANJANGAN (BULK)
				$cek_peminjaman = $this->db->get_where('z_bmn_peminjaman', ['kode_pengajuan' => $kode_pengajuan[$i]])->row();
				$is_perpanjangan = $cek_peminjaman ? $cek_peminjaman->perpanjangan : 0;

				if ($pengajuan_status == 5) {
					$data['status_master'] = 1;
					$data['pengajuan_status'] = 5;
				} else if ($pengajuan_status == 6) { // JIKA DITOLAK
					if ($is_perpanjangan == 1) {
						$data['status_master'] = 1;
						$data['pengajuan_status'] = 7;
						$data['perpanjangan'] = 2; // Tanda perpanjangan ditolak
					} else {
						$data['status_master'] = 0;
						$data['pengajuan_status'] = 6;
					}
				}

				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("kode_pengajuan", $kode_pengajuan[$i]);
				$hasil = $this->db->update("z_bmn_peminjaman", $data);

				// Kirim WhatsApp
				if ($pengajuan_status == 5 && $cek_peminjaman) {
					$this->kirim_wa_peminjaman($cek_peminjaman->id, 'PERSETUJUAN BMN');
				}

				// LOGIKA NOTIFIKASI VALIDASI (BULK)
				if ($cek_peminjaman) {
					$subject = ''; $message = ''; $tab_url = '';
					
					if ($pengajuan_status == 5) { 
						$subject = 'Pengajuan Divalidasi';
						$message = 'Pengajuan peminjaman aset Anda telah divalidasi dan diteruskan ke tahap persetujuan akhir.';
						$tab_url = 'ebmn/manajemen/pesanan?tab=proses';
					} else if ($pengajuan_status == 6) { 
						$subject = 'Pengajuan Ditolak Validator';
						if ($is_perpanjangan == 1) {
							$message = 'Pengajuan PERPANJANGAN peminjaman aset Anda ditolak pada tahap Validasi. Data telah dikembalikan ke tab Disetujui.';
							$tab_url = 'ebmn/manajemen/pesanan?tab=disetujui';
						} else {
							$message = 'Mohon maaf, pengajuan peminjaman aset Anda telah ditolak pada tahap Validasi.';
							$tab_url = 'ebmn/manajemen/pesanan?tab=ditolak';
						}
					}
					
					if ($subject != '') {
						$data_notif = array(
							'received_id'      => $cek_peminjaman->created_by,
							'subject'          => $subject,
							'message'          => $message,
							'url'              => $tab_url,
							'read'             => 0,
							'created_by'       => $this->auth->user_id(),
							'created_username' => $this->auth->user_name(),
							'created_on'       => date('Y-m-d H:i:s')
						);
						$this->db->insert('z_notifications', $data_notif);
					}
				}
			}

			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Pengajuan berhasil di Validasi';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Pengajuan gagal di Validasi, silahkan hubungi Administrator';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pengajuan gagal di Validasi, pastikan data unit tersedia';
		}

		die(json_encode($result));
	}
	
	public function validasi_pesanan_proses_pengembalian() 
	{
		$this->auth->restrict('Ebmn.Approval.Validasi_pesanan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('submit')) 
		{
			$id              = $this->input->post('id');
			$nomor           = $this->input->post('nomor');
			$tanggal     	 = $this->input->post('tanggal');
			$aset_id 		 = $this->input->post('aset_id');
			$aset_kategori 	 = $this->input->post('aset_kategori');
			$status_validasi = 5;
			$jumlah_unit     = COUNT($id);
			if ($jumlah_unit > 0) 
			{
				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$data = array(
						'nomor'             => $nomor, 
						'tanggal'    		=> $tanggal[$i], 
						'pengajuan_status' 	=> $status_validasi, 
						'validasi' 			=> 1, 
						'validasi_by'  		=> $this->auth->user_id(), 
						'validasi_on' 		=> date('Y-m-d H:i:s', time()), 
						'modified_by'  		=> $this->auth->user_id(), 
						'modified_username' => $this->auth->user_name(), 
						'modified_on' 		=> date('Y-m-d H:i:s', time()), 
					);
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_bmn_pengembalian", $data);

					// Kirim WhatsApp
					$this->kirim_wa_pengembalian($id[$i], 'PERSETUJUAN BMN');
				}
				if ($hasil) 
				{
					Template::set_message('Pengajuan berhasil disimpan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/validasi_pesanan/?tabs=pengembalian');
				}
				else 
				{
					Template::set_message('Pengajuan gagal disimpan, silahkan hubungi Administrator', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/validasi_pesanan/?tabs=pengembalian');
				}
			}
			else
			{
				Template::set_message('Pengajuan gagal disimpan, pastikan data unit tersedia', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/validasi_pesanan/?tabs=pengembalian');
			}
		}
		
		$this->db->select("a.*, b.internal_id, b.aset_kategori, b.aset_id, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan, c.signature as signature_pemakai, d.signature as signature_memvalidasi, d.nama as nama_memvalidasi, e.signature as signature_menyetujui, e.nama as nama_menyetujui, f.signature as signature_mengetahui, f.nama as nama_mengetahui, f.nip as nip_mengetahui, g.signature as signature_menerima, g.nama as nama_menerima, g.nip as nip_menerima", false);
		$this->db->from("z_bmn_pengembalian a");
		$this->db->join("z_bmn_peminjaman b","a.peminjaman_id = b.id AND b.deleted = 0");
		$this->db->join("z_manajemen_auditor c","b.pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.memvalidasi_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.menyetujui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor f","a.mengetahui_pegawai_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor g","a.menerima_pegawai_id = g.id AND g.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $kode_pengajuan);
		$this->db->where("a.pengajuan_status", 4);
		$result = $this->db->get()->result();
		Template::set('result',$result);

		$data_penugasan  = $this->bmn_peminjaman_model->get_st_detail($result[0]->internal_id);
		Template::set('data_penugasan', $data_penugasan);
		
		$metode = 'Pengembalian';
		Template::set('metode',$metode);
		Template::render();
	}

	public function validasi_pesanan_pengembalian_save()
	{
		$this->auth->restrict('Ebmn.Approval.Validasi_pesanan');
		$kode_pengajuan       = $this->input->post('kode_pengajuan');
		$pengajuan_status     = $this->input->post('pengajuan_status');
		$jumlah_pengajuan     = COUNT($kode_pengajuan);
		if ($jumlah_pengajuan > 0) {
			for ($i=0; $i < $jumlah_pengajuan; $i++) { 
				$data = array(
					'validasi'             => 1, 
					'validasi_by'          => $this->auth->user_id(), 
					'validasi_on'          => date('Y-m-d H:i:s', time()), 
					'pengajuan_status'     => $pengajuan_status, 
				);

				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("kode", $kode_pengajuan[$i]);
				$hasil = $this->db->update("z_bmn_pengembalian", $data);

				// Kirim WhatsApp
				if ($pengajuan_status == 5) {
					$this->db->select("*", false);
					$this->db->from("z_bmn_pengembalian");
					$this->db->where("deleted", 0);
					$this->db->where("kode", $kode_pengajuan[$i]);
					$cek_pengajuan = $this->db->get()->result();
					if ($cek_pengajuan) {
						foreach ($cek_pengajuan as $row_pengajuan) {
							$this->kirim_wa_pengembalian($row_pengajuan->id, 'PERSETUJUAN BMN');
						}
					}
				}
			}

			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Pengajuan pengembalian berhasil di Validasi';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Pengajuan pengembalian gagal di Validasi, silahkan hubungi Administrator';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pengajuan pengembalian gagal di Validasi, pastikan data unit tersedia';
		}

		die(json_encode($result));
	}
	
	public function verifikasi_pesanan_content() 
	{
		$this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pegawai_id    = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("pengajuan_status IN ('1','2')");
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("pegawai_id", $pegawai_id);
		}
		$this->db->order_by("tanggal_peminjaman","ASC");
		$this->db->order_by("kode_pengajuan","DESC");
		$this->db->group_by("kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::render();
	}
	
	public function verifikasi_pesanan_content_pengembalian() 
	{
		$this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pegawai_id    = base64_decode($this->uri->segment(6));
		
		$this->db->select("a.*, b.internal_id, b.aset_kategori, b.aset_id, b.tanggal_peminjaman, b.tanggal_pengembalian, a.tanggal as tanggal_penyerahan, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan", false);
		$this->db->from("z_bmn_pengembalian a");
		$this->db->join("z_bmn_peminjaman b","a.peminjaman_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pengajuan_status IN ('1','2')");
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("b.pegawai_id", $pegawai_id);
		}
		$this->db->order_by("a.tanggal","ASC");
		$this->db->order_by("a.kode","DESC");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::render();
	}
	
	public function verifikasi_pesanan_content_pemeliharaan() 
	{
		$this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pegawai_id    = base64_decode($this->uri->segment(6));
		
		$this->db->select("a.*, b.nomor as nomor_peminjaman, b.kode_pengajuan as kode_pengajuan_peminjaman");
		$this->db->from("z_bmn_pemeliharaan a");
		$this->db->join("z_bmn_peminjaman b","a.ref_peminjaman_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pengajuan_status IN ('1','2','4','7','8')");
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		$this->db->order_by("a.tanggal_pengajuan","ASC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::render();
	}
	
	public function verifikasi_pesanan_proses_pemeliharaan()
	{
		// $this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('pengecekan')) 
		{
			$pemeliharaan_id 	 = $this->input->post('pemeliharaan_id');
			$kode_pengajuan 	 = $this->input->post('kode_pengajuan');
			$keterangan_tambahan = $this->input->post('keterangan_tambahan');
			$data = array(
				'keterangan_tambahan'        => $keterangan_tambahan, 
				'pengajuan_status' 		     => 2, 
				'verifikasi' 			     => 1, 
				'verifikasi_by'  		     => $this->auth->user_id(), 
				'verifikasi_on' 		     => date('Y-m-d H:i:s', time()), 
				'modified_by'  		 	     => $this->auth->user_id(), 
				'modified_username'  	     => $this->auth->user_name(), 
				'modified_on' 		 	     => date('Y-m-d H:i:s', time()), 
			);
			
			$this->db->where("kode_pengajuan", $kode_pengajuan);
			$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
			if ($hasil) 
			{
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Sedang proses pengecekan oleh bagian Rumah Tangga', $keterangan_tambahan);
				Template::set_message('Pengajuan berhasil diproses', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
			else 
			{
				Template::set_message('Pengajuan gagal diproses, silahkan hubungi Administrator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
		}
		
		if ($this->input->post('tolak')) 
		{
			$pemeliharaan_id 	 = $this->input->post('pemeliharaan_id');
			$kode_pengajuan 	 = $this->input->post('kode_pengajuan');
			$keterangan_tambahan = $this->input->post('keterangan_tambahan');
			$data = array(
				'pengajuan_status' 		     => 3, 
				'verifikasi' 			     => 1, 
				'verifikasi_by'  		     => $this->auth->user_id(), 
				'verifikasi_on' 		     => date('Y-m-d H:i:s', time()), 
				'modified_by'  		 	     => $this->auth->user_id(), 
				'modified_username'  	     => $this->auth->user_name(), 
				'modified_on' 		 	     => date('Y-m-d H:i:s', time()), 
			);
			
			$this->db->where("kode_pengajuan", $kode_pengajuan);
			$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
			if ($hasil) 
			{
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan anda telah ditolak verifikator', $keterangan_tambahan);
				Template::set_message('Pengajuan berhasil dikembalikan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
			else 
			{
				Template::set_message('Pengajuan gagal dikembalikan, silahkan hubungi Administrator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
		}
		
		if ($this->input->post('ajukan_ppk')) 
		{
			$pemeliharaan_id 	 = $this->input->post('pemeliharaan_id');
			$kode_pengajuan 	 = $this->input->post('kode_pengajuan');
			$perkiraan_biaya 	 = $this->input->post('perkiraan_biaya');
			$keterangan_tambahan = $this->input->post('keterangan_tambahan');
			$data = array(
				'pengajuan_status'  => 5, 
				'perkiraan_biaya'   => $perkiraan_biaya, 
				'modified_by'  		=> $this->auth->user_id(), 
				'modified_username' => $this->auth->user_name(), 
				'modified_on' 		=> date('Y-m-d H:i:s', time()), 
			);

			// Kirim WhatsApp
			$this->kirim_wa_pemeliharaan($kode_pengajuan, 'PPK PEMELIHARAAN');
			
			$this->db->where("kode_pengajuan", $kode_pengajuan);
			$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
			if ($hasil) 
			{
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan telah berhasil diajukan ke PPK', $keterangan_tambahan);
				Template::set_message('Pengajuan berhasil diajukan ke PPK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
			else 
			{
				Template::set_message('Pengajuan gagal diajukan ke PPK, silahkan hubungi Administrator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
		}
		
		if ($this->input->post('perbaiki')) 
		{
			$pemeliharaan_id 	 = $this->input->post('pemeliharaan_id');
			$kode_pengajuan 	 = $this->input->post('kode_pengajuan');
			$perkiraan_biaya 	 = $this->input->post('perkiraan_biaya');
			$keterangan_tambahan = $this->input->post('keterangan_tambahan');
			$data = array(
				'pengajuan_status'  => 4, 
				'perkiraan_biaya'   => $perkiraan_biaya, 
				'modified_by'  		=> $this->auth->user_id(), 
				'modified_username' => $this->auth->user_name(), 
				'modified_on' 		=> date('Y-m-d H:i:s', time()), 
			);
			
			$this->db->where("kode_pengajuan", $kode_pengajuan);
			$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
			if ($hasil) 
			{
				Modules::run('ebmn/ebmn/update_status_aset', 'PEMELIHARAAN', $kode_pengajuan, 3);
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Sedang diperbaiki langsung oleh bagian Rumah Tangga', $keterangan_tambahan);
				Template::set_message('Pengajuan berhasil diperbaiki oleh RT', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
			else 
			{
				Template::set_message('Pengajuan gagal diperbaiki oleh RT, silahkan hubungi Administrator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
		}
		
		if ($this->input->post('perbaiki_vendor')) 
		{
			$pemeliharaan_id 	 = $this->input->post('pemeliharaan_id');
			$kode_pengajuan 	 = $this->input->post('kode_pengajuan');
			$keterangan_tambahan = $this->input->post('keterangan_tambahan');
			$data = array(
				'pengajuan_status'  => 8, 
				'modified_by'  		=> $this->auth->user_id(), 
				'modified_username' => $this->auth->user_name(), 
				'modified_on' 		=> date('Y-m-d H:i:s', time()), 
			);
			
			$this->db->where("kode_pengajuan", $kode_pengajuan);
			$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
			if ($hasil) 
			{
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan telah dikirim ke Vendor untuk diproses perbaikan / pemeliharaan', $keterangan_tambahan);
				Template::set_message('Pengajuan telah dikirim ke Vendor untuk diproses perbaikan / pemeliharaan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
			else 
			{
				Template::set_message('Pengajuan gagal dikirim ke Vendor, silahkan hubungi Administrator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
		}
		
		if ($this->input->post('selesai')) 
		{
			$pemeliharaan_id 	 = $this->input->post('pemeliharaan_id');
			$kode_pengajuan 	 = $this->input->post('kode_pengajuan');
			$keterangan_tambahan = $this->input->post('keterangan_tambahan');
			$tanggal_pengambilan = $this->input->post('tanggal_pengambilan');
			$data = array(
				'pengajuan_status'    => 9, 
				'tanggal_pengambilan' => $tanggal_pengambilan, 
				'modified_by'  		  => $this->auth->user_id(), 
				'modified_username'   => $this->auth->user_name(), 
				'modified_on' 		  => date('Y-m-d H:i:s', time()), 
			);
			
			$this->db->where("kode_pengajuan", $kode_pengajuan);
			$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
			if ($hasil) 
			{
				$fileStatus = false;
				$uploaddir 	= './uploads/lampiran/ebmn/';
				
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
								$data_pendukung = array(
									"pemeliharaan_id" => $pemeliharaan_id,
									"kategori"        => 'PEMELIHARAAN SELESAI',
								);
								$data_pendukung['file_pendukung']   = $nama_file;
								$data_pendukung['file_ukuran']      = $size_file;
								$data_pendukung['file_tipe']        = strtolower($ext_file);
								$data_pendukung['created_by']       = $this->auth->user_id();
								$data_pendukung['created_username'] = $this->auth->user_name();
								$data_pendukung['created_on']       = date('Y-m-d H:i:s', time());
								$this->bmn_pemeliharaan_gambar_model->insert($data_pendukung);
							}
						}
					}
				}
				
				Modules::run('ebmn/ebmn/update_status_aset', 'PEMELIHARAAN', $kode_pengajuan, 0);
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan telah selesai', $keterangan_tambahan);
				Template::set_message('Pengajuan telah selesai', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
			else 
			{
				Template::set_message('Pengajuan gagal diperbaiki, silahkan hubungi Administrator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pemeliharaan');
			}
		}
		
		if ($this->input->post('setujui')) 
		{
			$pemeliharaan_id 	 = $this->input->post('pemeliharaan_id');
			$kode_pengajuan 	 = $this->input->post('kode_pengajuan');
			$keterangan_tambahan = $this->input->post('keterangan_tambahan');
			$data = array(
				'pengajuan_status'  => 7, 
				'modified_by'  		=> $this->auth->user_id(), 
				'modified_username' => $this->auth->user_name(), 
				'modified_on' 		=> date('Y-m-d H:i:s', time()), 
			);
			
			$this->db->where("kode_pengajuan", $kode_pengajuan);
			$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
			if ($hasil) 
			{
				Modules::run('ebmn/ebmn/update_status_aset', 'PEMELIHARAAN', $kode_pengajuan, 3);
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan telah disetujui PPK', $keterangan_tambahan);
				Template::set_message('Pengajuan telah berhasil disetujui', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/peminjaman/?tabs=pemeliharaan');
			}
			else 
			{
				Template::set_message('Pengajuan gagal disetujui, silahkan hubungi Administrator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/peminjaman/?tabs=pemeliharaan');
			}
		}
		
		if ($this->input->post('tolak_ppk')) 
		{
			$pemeliharaan_id 	 = $this->input->post('pemeliharaan_id');
			$kode_pengajuan 	 = $this->input->post('kode_pengajuan');
			$keterangan_tambahan = $this->input->post('keterangan_tambahan');
			$data = array(
				'pengajuan_status' 		     => 6, 
				'modified_by'  		 	     => $this->auth->user_id(), 
				'modified_username'  	     => $this->auth->user_name(), 
				'modified_on' 		 	     => date('Y-m-d H:i:s', time()), 
			);
			
			$this->db->where("kode_pengajuan", $kode_pengajuan);
			$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
			if ($hasil) 
			{
				Modules::run('ebmn/ebmn/update_status_aset', 'PEMELIHARAAN', $kode_pengajuan, 0);
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan anda telah ditolak oleh PPK', $keterangan_tambahan);
				Template::set_message('Pengajuan berhasil dikembalikan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/peminjaman/?tabs=pemeliharaan');
			}
			else 
			{
				Template::set_message('Pengajuan gagal dikembalikan, silahkan hubungi Administrator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/peminjaman/?tabs=pemeliharaan');
			}
		}
		
		$this->db->select("a.*, b.nomor as nomor_peminjaman, b.kode_pengajuan as kode_pengajuan_peminjaman");
		$this->db->from("z_bmn_pemeliharaan a");
		$this->db->join("z_bmn_peminjaman b","a.ref_peminjaman_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		// $this->db->where("a.pengajuan_status IN ('1','2','4')");
		$this->db->order_by("a.tanggal_pengajuan","ASC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		if ($result[0]->metode == 1) 
		{
			$metode = 'Rumah Tangga';
		}
		else
		{
			$metode = 'Mandiri';
		}
		Template::set('metode',$metode);
		
		if ($result[0]->nomor_peminjaman == '') {
			$ref_peminjaman = '-';
		} else {
			$ref_peminjaman = '<b class="fcgreen detail-surat-peminjaman" id="'.$result[0]->kode_pengajuan_peminjaman.'">'.$result[0]->nomor_peminjaman.'</b>';
		}
		Template::set('ref_peminjaman',$ref_peminjaman);
		
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_bmn_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("a.kategori", "PEMELIHARAAN");
		$this->db->where("a.pemeliharaan_kode", $kode_pengajuan);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$histori = $this->db->get()->result();
		Template::set('histori', $histori);
		
		$bukti = Modules::run('ebmn/transaksi/pemeliharaan_image_list', $result[0]->id, 'PEMELIHARAAN');
		Template::set('bukti',$bukti);
		
		Template::render();
	}

	public function verifikasi_pesanan_proses_pemeliharaan_save()
	{
		$this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$kode_pengajuan       = $this->input->post('kode_pengajuan');
		$pengajuan_status     = $this->input->post('pengajuan_status');
		$keterangan_tambahan  = $this->input->post('keterangan_tambahan');
		$jumlah_pengajuan     = COUNT($kode_pengajuan);
		if ($jumlah_pengajuan > 0) {
			for ($i=0; $i < $jumlah_pengajuan; $i++) { 
				$data = array(
					'pengajuan_status' => $pengajuan_status, 
				);

				if ($pengajuan_status == 7) {
					$pengajuan_message = 'di setujui';
				} else if ($pengajuan_status == 6) {
					$pengajuan_message = 'di tolak';
				}

				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("kode_pengajuan", $kode_pengajuan[$i]);
				$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
				if ($hasil) {
					if ($pengajuan_status == 7) {
						Modules::run('ebmn/ebmn/update_status_aset', 'PEMELIHARAAN', $kode_pengajuan[$i], 3);
					} else if ($pengajuan_status == 6) {
						Modules::run('ebmn/ebmn/update_status_aset', 'PEMELIHARAAN', $kode_pengajuan[$i], 0);
					}
					Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan[$i], 'Pengajuan telah '.$pengajuan_message.' PPK', $keterangan_tambahan);
				}
			}
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Pengajuan berhasil di '.$pengajuan_message.'';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Pengajuan gagal di '.$pengajuan_message.', silahkan hubungi Administrator';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pengajuan gagal di setujui, pastikan data unit tersedia';
		}

		die(json_encode($result));
	}
	
	public function verifikasi_pesanan_detail_pemeliharaan()
	{
		// $this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		
		$this->db->select("a.*, b.nomor as nomor_peminjaman, b.kode_pengajuan as kode_pengajuan_peminjaman");
		$this->db->from("z_bmn_pemeliharaan a");
		$this->db->join("z_bmn_peminjaman b","a.ref_peminjaman_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		// $this->db->where("a.pengajuan_status IN ('1','2','4')");
		$this->db->order_by("a.tanggal_pengajuan","ASC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		if ($result[0]->metode == 1) 
		{
			$metode = 'Rumah Tangga';
		}
		else
		{
			$metode = 'Mandiri';
		}
		Template::set('metode',$metode);
		
		if ($result[0]->nomor_peminjaman == '') {
			$ref_peminjaman = '-';
		} else {
			$ref_peminjaman = '<b class="fcgreen detail-surat-peminjaman" id="'.$result[0]->kode_pengajuan_peminjaman.'">'.$result[0]->nomor_peminjaman.'</b>';
		}
		Template::set('ref_peminjaman',$ref_peminjaman);
		
		$this->db->select("a.*, b.nama as created_nama", false);
		$this->db->from("z_bmn_log a");
		$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
		$this->db->where("a.kategori", "PEMELIHARAAN");
		$this->db->where("a.pemeliharaan_kode", $kode_pengajuan);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->order_by("a.id","DESC");
		$histori = $this->db->get()->result();
		Template::set('histori', $histori);
		
		$spj_nonperjadin = $this->spj_non_model->get_non_spj($result[0]->ref_nonperjadin_id, 'ALL');
		Template::set('spj_nonperjadin', $spj_nonperjadin);
		
		$detail_rinci = $this->spj_non_model->get_detail_non_spj($result[0]->ref_nonperjadin_id, $spj_nonperjadin->kategori, 0);
		Template::set('detail_rinci', $detail_rinci);
		
		$detail_bukti = $this->spj_non_model->get_bukti_non_spj($result[0]->ref_nonperjadin_id, 'BUKTI NON SPJ');
		Template::set('detail_bukti', $detail_bukti);
		
		$bukti = Modules::run('ebmn/transaksi/pemeliharaan_image_list', $result[0]->id, 'PEMELIHARAAN');
		Template::set('bukti',$bukti);
		
		$bukti_sesudah = Modules::run('ebmn/transaksi/pemeliharaan_image_list', $result[0]->id, 'PEMELIHARAAN SELESAI');
		Template::set('bukti_sesudah',$bukti_sesudah);
		
		Template::render();
	}
	
	public function verifikasi_pesanan_proses_pengembalian()
	{
		$this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('submit')) 
		{
			$id                         = $this->input->post('id');
			$peminjaman_id              = $this->input->post('peminjaman_id');
			$nomor                      = $this->input->post('nomor');
			$tanggal                    = $this->input->post('tanggal');
			$aset_id                    = $this->input->post('aset_id');
			$aset_kategori              = $this->input->post('aset_kategori');
			$menerima_pegawai_id        = $this->input->post('menerima_pegawai_id');
			$mengetahui_pegawai_id      = $this->input->post('mengetahui_pegawai_id');
			$mengetahui_pegawai_jabatan = $this->input->post('mengetahui_pegawai_jabatan');
			
            // Proteksi jika dikosongkan
            if (empty($nomor)) { $nomor = '-'; }
            if (empty($mengetahui_pegawai_id)) { $mengetahui_pegawai_id = 0; }
			if (empty($mengetahui_pegawai_jabatan)) { $mengetahui_pegawai_jabatan = null; }

			$status_verifikasi          = 4; // KEMBALI KE 4 (Alur Normal Berjenjang)
			$jumlah_unit                = COUNT($id);
			if ($jumlah_unit > 0) 
			{
				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$data = array(
						'nomor'                      => $nomor, 
						'tanggal'                    => !empty($tanggal[$i]) ? $tanggal[$i] : date('Y-m-d'), 
						'menerima_pegawai_id'        => $menerima_pegawai_id, 
						'pengajuan_status'           => $status_verifikasi, 
						'mengetahui_pegawai_id'      => $mengetahui_pegawai_id, 
						'mengetahui_pegawai_jabatan' => $mengetahui_pegawai_jabatan, 
						'verifikasi'                 => 1, 
						'verifikasi_by'              => $this->auth->user_id(), 
						'verifikasi_on'              => date('Y-m-d H:i:s', time()), 
						'modified_by'                => $this->auth->user_id(), 
						'modified_username'          => $this->auth->user_name(), 
						'modified_on'                => date('Y-m-d H:i:s', time()), 
					);
					
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_bmn_pengembalian", $data);
					
					$data2['status_master'] = 2;
					$this->db->where("id", $peminjaman_id[$i]);
					$this->db->update("z_bmn_peminjaman", $data2);

					// Kirim WhatsApp
					$this->kirim_wa_pengembalian($id[$i], 'VALIDASI BMN');
				}
				if ($hasil) 
				{
					Template::set_message('Pengajuan berhasil disimpan (Menunggu Validasi Sub-Koor)', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pengembalian');
				}
				else 
				{
					Template::set_message('Pengajuan gagal disimpan, silahkan hubungi Administrator', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pengembalian');
				}
			}
		}

		if ($this->input->post('tolak')) 
		{
			$id              = $this->input->post('id');
			$jumlah_unit     = COUNT($id);

			if ($jumlah_unit > 0) 
			{
				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$data = array(
						'pengajuan_status'   => 3, 
						'verifikasi'         => 1, 
						'verifikasi_by'      => $this->auth->user_id(), 
						'verifikasi_on'      => date('Y-m-d H:i:s', time()), 
						'modified_by'        => $this->auth->user_id(), 
						'modified_username'  => $this->auth->user_name(), 
						'modified_on'        => date('Y-m-d H:i:s', time()), 
					);
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_bmn_pengembalian", $data);
				}
				if ($hasil) {
					Template::set_message('Pengembalian berhasil ditolak', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan/?tabs=pengembalian');
				}
			}
		}
		
		$this->db->select("a.*, b.aset_kategori, b.aset_id, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan, c.signature as signature_pemakai, d.signature as signature_memvalidasi, d.nama as nama_memvalidasi, e.signature as signature_menyetujui, e.nama as nama_menyetujui, f.signature as signature_mengetahui, f.nama as nama_mengetahui", false);
		$this->db->from("z_bmn_pengembalian a");
		$this->db->join("z_bmn_peminjaman b","a.peminjaman_id = b.id AND b.deleted = 0");
		$this->db->join("z_manajemen_auditor c","b.pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.memvalidasi_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.menyetujui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor f","a.mengetahui_pegawai_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $kode_pengajuan);
		$this->db->where("a.pengajuan_status IN ('1','2')");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		$metode = 'Pengembalian';
		Template::set('metode',$metode);
		
		$list_pegawai[''] = 'Pilih Penerima';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		$list_mengetahui[''] = '== Pilih Satu ==';
		$query = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query as $row) { $list_mengetahui[$row->id] = $row->nama; }
		Template::set('list_mengetahui', $list_mengetahui);
		
		Template::render();
	}

	// FUNGSI BARU KHUSUS SHORTCUT JALAN TOL
	public function verifikasi_cepat_pengembalian()
	{
		$this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('submit')) 
		{
			$id                         = $this->input->post('id');
			$peminjaman_id              = $this->input->post('peminjaman_id');
			$nomor                      = $this->input->post('nomor'); 
			$tanggal                    = $this->input->post('tanggal');
			$aset_id                    = $this->input->post('aset_id');
			$aset_kategori              = $this->input->post('aset_kategori');
			$menerima_pegawai_id        = $this->input->post('menerima_pegawai_id');
			
			$nomor_surat = (!empty($nomor)) ? $nomor : '-';

			// JALAN TOL: Langsung set ke Status 7 (Selesai)
			$status_verifikasi          = 7; 
			$jumlah_unit                = COUNT($id);
            
			if ($jumlah_unit > 0) 
			{
				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$data = array(
						'nomor'                      => $nomor_surat, 
						'tanggal'                    => !empty($tanggal[$i]) ? $tanggal[$i] : date('Y-m-d'), 
						'menerima_pegawai_id'        => $menerima_pegawai_id, 
						'pengajuan_status'           => $status_verifikasi, 
						'mengetahui_pegawai_id'      => 0, 
						'mengetahui_pegawai_jabatan' => null, 
						'verifikasi'                 => 1, 
						'verifikasi_by'              => $this->auth->user_id(), 
						'verifikasi_on'              => date('Y-m-d H:i:s', time()), 
						'approval'                   => 1, 
						'approval_by'                => $this->auth->user_id(), 
						'approval_on'                => date('Y-m-d H:i:s', time()), 
						'modified_by'                => $this->auth->user_id(), 
						'modified_username'          => $this->auth->user_name(), 
						'modified_on'                => date('Y-m-d H:i:s', time()), 
					);
					
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_bmn_pengembalian", $data);
					
					// Tutup Peminjaman
					$data2['status_master'] = 2; 
					$this->db->where("id", $peminjaman_id[$i]);
					$this->db->update("z_bmn_peminjaman", $data2);

					// Buka Gembok Aset
					$tabel_aset = '';
					if ($aset_kategori[$i] == 1) $tabel_aset = 'z_bmn_aset_tik';
					else if ($aset_kategori[$i] == 2) $tabel_aset = 'z_bmn_aset_non_tik';
					else if ($aset_kategori[$i] == 3) $tabel_aset = 'z_bmn_aset_alat_angkutan';

					if ($tabel_aset != '') {
						$this->db->where('id', $aset_id[$i]);
						$this->db->update($tabel_aset, ['status' => 0]); 
					}
				}

				if ($hasil) {
					Template::set_message('Barang diterima. Aset kembali tersedia di Gudang.', 'success');
					// Redirect kembali ke tab manajemen
					Template::redirect('/ebmn/manajemen/pesanan/?tabs=pengembalian');
				}
			}
		}

		if ($this->input->post('tolak')) 
		{
			$id              = $this->input->post('id');
			$jumlah_unit     = COUNT($id);

			if ($jumlah_unit > 0) 
			{
				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$data = array(
						'pengajuan_status'   => 3, 
						'verifikasi'         => 1, 
						'verifikasi_by'      => $this->auth->user_id(), 
						'verifikasi_on'      => date('Y-m-d H:i:s', time()), 
						'modified_by'        => $this->auth->user_id(), 
						'modified_username'  => $this->auth->user_name(), 
						'modified_on'        => date('Y-m-d H:i:s', time()), 
					);
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_bmn_pengembalian", $data);
				}
				if ($hasil) {
					Template::set_message('Pengembalian berhasil ditolak', 'success');
					Template::redirect('/ebmn/manajemen/pesanan/?tabs=pengembalian');
				}
			}
		}
		
		// Tarik data untuk view form
		$this->db->select("a.*, b.aset_kategori, b.aset_id, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan, c.signature as signature_pemakai, d.signature as signature_memvalidasi, d.nama as nama_memvalidasi, e.signature as signature_menyetujui, e.nama as nama_menyetujui, f.signature as signature_mengetahui, f.nama as nama_mengetahui", false);
		$this->db->from("z_bmn_pengembalian a");
		$this->db->join("z_bmn_peminjaman b","a.peminjaman_id = b.id AND b.deleted = 0");
		$this->db->join("z_manajemen_auditor c","b.pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.memvalidasi_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.menyetujui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor f","a.mengetahui_pegawai_id = f.id AND f.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $kode_pengajuan);
		$this->db->where("a.pengajuan_status IN ('1','2')");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		$metode = 'Pengembalian';
		Template::set('metode',$metode);
		
		$list_pegawai[''] = 'Pilih Penerima';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		$list_mengetahui[''] = '== Pilih Satu ==';
		$query = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query as $row) { $list_mengetahui[$row->id] = $row->nama; }
		Template::set('list_mengetahui', $list_mengetahui);
		
		// KUNCI: Kita panggil file View form aslinya agar tidak perlu bikin file view baru
		Template::set_view('verifikasi_pesanan_proses_pengembalian');
		Template::render();
	}
	
	public function verifikasi_pesanan_pengajuan() 
	{
		$this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pegawai_id    = base64_decode($this->uri->segment(6));
		
		$this->db->select("a.*, b.nama as verifikator, c.nama as memvalidasi_nama, d.nama as menyetujui_nama, e.nama as pejabat_nama", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_manajemen_auditor b","a.verifikasi_by = b.users_id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pengajuan_status IN ('4','5')");
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		$this->db->order_by("a.tanggal_peminjaman","ASC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$this->db->group_by("a.nomor");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::render();
	}
	
	public function verifikasi_pesanan_proses() 
	{
		$this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('submit')) 
		{
			$id                         = $this->input->post('id');
			$verifikasi                 = $this->input->post('verifikasi');
			$nomor                      = $this->input->post('nomor');
			$internal_id                = $this->input->post('internal_id');
			$keterangan   		        = $this->input->post('keterangan');
			$keterangan_tambahan        = $this->input->post('keterangan_tambahan');
			$tanggal_peminjaman         = $this->input->post('tanggal_peminjaman');
			$tanggal_pengembalian       = $this->input->post('tanggal_pengembalian');
			$tanggal_pengambilan        = $this->input->post('tanggal_pengambilan');
			$aset_id 			        = $this->input->post('aset_id');
			$aset_kategori 		        = $this->input->post('aset_kategori');
			$menyetujui_pegawai_id      = $this->input->post('menyetujui_pegawai_id');
			$mengetahui_pegawai_id 	    = $this->input->post('mengetahui_pegawai_id');
			$mengetahui_pegawai_jabatan = $this->input->post('mengetahui_pegawai_jabatan');
			if ($menyetujui_pegawai_id == '') { $menyetujui_pegawai_id = 0; }
			if ($mengetahui_pegawai_id == '') { $mengetahui_pegawai_id = 0; }
			if ($mengetahui_pegawai_jabatan == '') { $mengetahui_pegawai_jabatan = null; }
			$jumlah_unit                = COUNT($id);
			if ($jumlah_unit > 0) 
			{
				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					// PASTIKAN 'tanggal_pengembalian' TIDAK ADA DI DALAM ARRAY INI!
					$data = array(
						'nomor'                      => $nomor, 
						'internal_id'                => $internal_id, 
						'tanggal_peminjaman'         => $tanggal_peminjaman[$i], 
						'tanggal_pengambilan'        => $tanggal_pengambilan[$i], 
						'keterangan'                 => $keterangan, 
						'keterangan_tambahan'        => $keterangan_tambahan[$i], 
						'memvalidasi_pegawai_id'     => 31, 
						'menyetujui_pegawai_id'      => $menyetujui_pegawai_id, 
						'mengetahui_pegawai_id'      => $mengetahui_pegawai_id, 
						'mengetahui_pegawai_jabatan' => $mengetahui_pegawai_jabatan, 
					);
					
					// 1. CEK STATUS PERPANJANGAN & BUKA BRANKAS TANGGAL
					$cek_peminjaman = $this->db->get_where('z_bmn_peminjaman', ['id' => $id[$i]])->row();
					$is_perpanjangan = $cek_peminjaman ? $cek_peminjaman->perpanjangan : 0;
					$old_date_stash = $cek_peminjaman ? $cek_peminjaman->keterangan_tambahan3 : NULL;

					if ($verifikasi[$i] != '') 
					{
						$status_verifikasi = $verifikasi[$i];
						if ($status_verifikasi == 4) { // JIKA DITERIMA
							$data['status_master'] = 1;
							$data['pengajuan_status'] = $status_verifikasi;
							$data['tanggal_pengembalian'] = !empty($tanggal_pengembalian[$i]) ? $tanggal_pengembalian[$i] : NULL; 
						} else if ($status_verifikasi == 3) { // JIKA DITOLAK
							if ($is_perpanjangan == 1) {
								$data['status_master'] = 1; 
								$data['pengajuan_status'] = 7; 
								$data['perpanjangan'] = 2; // Tanda ditolak
								
								// KUNCI UTAMA: KEMBALIKAN TANGGAL DARI BRANKAS RAHASIA!
								if (!empty($old_date_stash) && $old_date_stash != '0000-00-00') {
									$data['tanggal_pengembalian'] = $old_date_stash;
								} else {
									$data['tanggal_pengembalian'] = !empty($cek_peminjaman->tanggal_pengembalian) ? $cek_peminjaman->tanggal_pengembalian : NULL;
								}
								$data['keterangan_tambahan3'] = NULL; // Bersihkan brankas
							} else {
								// Penolakan normal (bukan perpanjangan)
								$data['status_master'] = 0;
								$data['pengajuan_status'] = $status_verifikasi;
								$data['tanggal_pengembalian'] = !empty($tanggal_pengembalian[$i]) ? $tanggal_pengembalian[$i] : NULL;
							}
						}
					}
					else
					{
						$data['status_master'] = 0;
						$data['pengajuan_status'] = 1;
						$data['tanggal_pengembalian'] = !empty($tanggal_pengembalian[$i]) ? $tanggal_pengembalian[$i] : NULL;
					}
					
					// 2. SET DATA WAKTU VERIFIKASI
					if ($verifikasi[$i] != '') 
					{
						$data['verifikasi']        = 1;
						$data['verifikasi_by']     = $this->auth->user_id();
						$data['verifikasi_on']     = date('Y-m-d H:i:s', time());
					}
					else
					{
						$data['verifikasi']        = 0;
						$data['verifikasi_by']     = null;
						$data['verifikasi_on']     = null;
					}
					
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					
					// 3. BARU KITA UPDATE KE DATABASE SETELAH SEMUA LOGIKA SELESAI
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_bmn_peminjaman", $data);

					// Kirim WhatsApp
					if ($verifikasi[$i] == 4) {
						$this->kirim_wa_peminjaman($id[$i], 'VALIDASI BMN');
					}
				}
				if ($hasil) 
				{
					Template::set_message('Pengajuan berhasil disimpan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan');
				}
				else 
				{
					Template::set_message('Pengajuan gagal disimpan, silahkan hubungi Administrator', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan');
				}
			}
			else
			{
				Template::set_message('Pengajuan gagal disimpan, pastikan data unit tersedia', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan');
			}
		}
		
		$this->db->select("a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		$this->db->where("a.pengajuan_status IN ('1','2')");
		$result = $this->db->get()->result();
		Template::set('result',$result);

		$penugasan = $this->bmn_model->get_penugasan($result[0]->internal_id);
		Template::set('penugasan', $penugasan);
		
		if ($result[0]->tanggal_pengembalian == null) 
		{
			$tanggal_pengembalian = '-';
			$jumlah_hari          = '-';
		}
		else
		{
			$tanggal_pengembalian = tanggal($result[0]->tanggal_pengembalian);
			
			$awal         = new DateTime($result[0]->tanggal_peminjaman);
			$akhir        = new DateTime($result[0]->tanggal_pengembalian);
			$interval     = $awal->diff($akhir);
			$jumlah_hari  = ($interval->days + 1)." Hari";
		}
		Template::set('jumlah_hari',$jumlah_hari);
		Template::set('tanggal_pengembalian',$tanggal_pengembalian);
		
		if ($result[0]->metode == 1) 
		{
			$metode = 'Pemakaian';
		}
		else
		{
			$metode = 'Peminjaman';
		}
		Template::set('metode',$metode);
		
		$list_verifikasi = array(
			'' => 'Pilih', 
			'4' => 'Terima & Ajukan', 
			'3' => 'Tolak', 
		);
		Template::set('list_verifikasi', $list_verifikasi);
		
		$list_menyetujui[''] = '== Pilih Satu ==';
		$query_menyetujui = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_menyetujui as $row) { $list_menyetujui[$row->id] = $row->nama; }
		Template::set('list_menyetujui', $list_menyetujui);

		$list_mengetahui[''] = '== Pilih Satu ==';
		$query = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query as $row) { $list_mengetahui[$row->id] = $row->nama; }
		Template::set('list_mengetahui', $list_mengetahui);
		
		$start_date   = date('Y-01-01');
		$end_date     = date('Y-m-t', strtotime('+12 month', strtotime($start_date)));
		$list_st['0'] = 'Tanpa Surat Tugas';
		$query_st = $this->db->query("SELECT a.*, b.nomor as nomor_st, c.nama as satuan_kerja FROM z_audit_internal a LEFT JOIN z_audit_internal_surat_tugas b ON a.id = b.internal_id LEFT JOIN z_parameter_pegawai_inspektorat c ON a.pelaksana_id = c.id WHERE a.deleted = 0 AND a.start_date BETWEEN '$start_date' AND '$end_date' ORDER BY a.start_date ASC")->result();
		foreach ($query_st as $row) { $list_st[$row->id] = $row->nomor_st.' - '.$row->judul; }
		Template::set('list_st', $list_st);

		Template::render();
	}
	
	public function verifikasi_pesanan_ubah() 
	{
		$this->auth->restrict('Ebmn.Approval.Verifikasi_pesanan');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		$nomor 			= base64_decode($this->uri->segment(5));
		if ($this->input->post('submit')) 
		{
			$id                    = $this->input->post('id');
			$verifikasi            = $this->input->post('verifikasi');
			$nomor                 = $this->input->post('nomor');
			$keterangan   		   = $this->input->post('keterangan');
			$keterangan_tambahan   = $this->input->post('keterangan_tambahan');
			$tanggal_pengambilan   = $this->input->post('tanggal_pengambilan');
			$aset_id 			   = $this->input->post('aset_id');
			$aset_kategori 		   = $this->input->post('aset_kategori');
			$jumlah_unit         = COUNT($id);
			if ($jumlah_unit > 0) 
			{
				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$menyetujui_pegawai_id = $this->input->post('menyetujui_pegawai_id');
					if ($menyetujui_pegawai_id == '') { $menyetujui_pegawai_id = 0; }
					
					$data = array(
						'nomor'                  => $nomor, 
						'tanggal_pengambilan'    => $tanggal_pengambilan[$i], 
						'keterangan'   			 => $keterangan, 
						'keterangan_tambahan'    => $keterangan_tambahan[$i], 
						'memvalidasi_pegawai_id' => 31, 
						'menyetujui_pegawai_id'  => $menyetujui_pegawai_id, 
					);
					
					if ($verifikasi[$i] != '') 
					{
						$status_verifikasi = $verifikasi[$i];
						if ($status_verifikasi == 4) {
							$data['status_master'] = 1;
						} else if ($status_verifikasi == 3) {
							$data['status_master'] = 0;
						}
					}
					else
					{
						$status_verifikasi = 1;
						$data['status_master'] = 0;
					}
					
					$data['pengajuan_status'] = $status_verifikasi;
					
					if ($verifikasi[$i] != '') 
					{
						$data['verifikasi']        = 1;
						$data['verifikasi_by']     = $this->auth->user_id();
						$data['verifikasi_on']     = date('Y-m-d H:i:s', time());
					}
					else
					{
						$data['verifikasi']        = 0;
						$data['verifikasi_by']     = null;
						$data['verifikasi_on']     = null;
					}
					
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_bmn_peminjaman", $data);
				}
				if ($hasil) 
				{
					Template::set_message('Pengajuan berhasil disimpan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan');
				}
				else 
				{
					Template::set_message('Pengajuan gagal disimpan, silahkan hubungi Administrator', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan');
				}
			}
			else
			{
				Template::set_message('Pengajuan gagal disimpan, pastikan data unit tersedia', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/verifikasi_pesanan');
			}
		}
		
		$this->db->select("a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		if ($nomor != '') {
			$this->db->where("a.nomor", $nomor);
		}
		$this->db->where("a.pengajuan_status IN ('4','5')");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		if ($result[0]->tanggal_pengembalian == null) 
		{
			$tanggal_pengembalian = '-';
			$jumlah_hari          = '-';
		}
		else
		{
			$tanggal_pengembalian = tanggal($result[0]->tanggal_pengembalian);
			
			$awal         = new DateTime($result[0]->tanggal_peminjaman);
			$akhir        = new DateTime($result[0]->tanggal_pengembalian);
			$interval     = $awal->diff($akhir);
			$jumlah_hari  = ($interval->days + 1)." Hari";
		}
		Template::set('jumlah_hari',$jumlah_hari);
		Template::set('tanggal_pengembalian',$tanggal_pengembalian);
		
		if ($result[0]->metode == 1) 
		{
			$metode = 'Pemakaian';
		}
		else
		{
			$metode = 'Peminjaman';
		}
		Template::set('metode',$metode);
		
		$list_verifikasi = array(
			'' => 'Pilih', 
			'4' => 'Terima & Ajukan', 
			'3' => 'Tolak', 
		);
		Template::set('list_verifikasi', $list_verifikasi);
		Template::render();
	}
	
	public function peminjaman() 
	{
		$this->auth->restrict('Ebmn.Approval.Peminjaman');
		$tabs = $this->input->get('tabs');
		
		$tanggal_awal  = date('Y-m-01');
		$tanggal_akhir = date('Y-m-t');
		$pegawai_id    = 'ALL';
		
		$list_pegawai['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('tabs', $tabs);
		Template::set('toolbar_title','Persetujuan Pesanan');
		Template::render();
	}
	
	public function peminjaman_content() 
	{
		$this->auth->restrict('Ebmn.Approval.Peminjaman');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pegawai_id    = base64_decode($this->uri->segment(6));
		
		$this->db->select("*", false);
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("pengajuan_status", 5);
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("pegawai_id", $pegawai_id);
		}
		$this->db->order_by("tanggal_peminjaman","ASC");
		$this->db->order_by("kode_pengajuan","DESC");
		$this->db->group_by("kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::render();
	}
	
	public function peminjaman_content_pengembalian() 
	{
		$this->auth->restrict('Ebmn.Approval.Peminjaman');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pegawai_id    = base64_decode($this->uri->segment(6));
		
		$this->db->select("a.*, b.internal_id, b.aset_kategori, b.aset_id, b.tanggal_peminjaman, b.tanggal_pengembalian, a.tanggal as tanggal_penyerahan, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan", false);
		$this->db->from("z_bmn_pengembalian a");
		$this->db->join("z_bmn_peminjaman b","a.peminjaman_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pengajuan_status", 5);
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("b.pegawai_id", $pegawai_id);
		}
		$this->db->order_by("a.tanggal","ASC");
		$this->db->order_by("a.kode","DESC");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::render();
	}
	
	public function peminjaman_content_pemeliharaan() 
	{
		$this->auth->restrict('Ebmn.Approval.Peminjaman');
		$tanggal_awal  = base64_decode($this->uri->segment(4));
		$tanggal_akhir = base64_decode($this->uri->segment(5));
		$pegawai_id    = base64_decode($this->uri->segment(6));
		
		$this->db->select("a.*, b.nomor as nomor_peminjaman, b.kode_pengajuan as kode_pengajuan_peminjaman");
		$this->db->from("z_bmn_pemeliharaan a");
		$this->db->join("z_bmn_peminjaman b","a.ref_peminjaman_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pengajuan_status", 5);
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		$this->db->order_by("a.tanggal_pengajuan","ASC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::render();
	}
	
	public function peminjaman_proses() 
	{
		$this->auth->restrict('Ebmn.Approval.Peminjaman');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('submit')) 
		{
			$id                    = $this->input->post('id');
			$approval              = $this->input->post('approval');
			$nomor                 = $this->input->post('nomor');
			$keterangan            = $this->input->post('keterangan');
			$keterangan_tambahan3  = $this->input->post('keterangan_tambahan3');
			$tanggal_pengambilan   = $this->input->post('tanggal_pengambilan');
			$aset_id               = $this->input->post('aset_id');
			$aset_kategori         = $this->input->post('aset_kategori');
			$jumlah_unit           = COUNT($id);
			if ($jumlah_unit > 0) 
			{
				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$data = array(
						'nomor'                => $nomor, 
						'tanggal_pengambilan'  => $tanggal_pengambilan[$i], 
						'keterangan'           => $keterangan, 
						'keterangan_tambahan3' => $keterangan_tambahan3[$i], 
					);
					
					// LOGIKA APPROVAL & PERPANJANGAN
					$cek_peminjaman = $this->db->get_where('z_bmn_peminjaman', ['id' => $id[$i]])->row();
					$is_perpanjangan = $cek_peminjaman ? $cek_peminjaman->perpanjangan : 0;

					if ($approval[$i] != '') 
					{
						$status_approval = $approval[$i];
						if ($status_approval == 7) {
							$data['status_master'] = 1;
							$data['pengajuan_status'] = $status_approval;
						} else if ($status_approval == 8) { // JIKA DITOLAK
							if ($is_perpanjangan == 1) {
								$data['status_master'] = 1;
								$data['pengajuan_status'] = 7;
								$data['perpanjangan'] = 2;
							} else {
								$data['status_master'] = 0;
								$data['pengajuan_status'] = $status_approval;
							}
						}
					}
					else
					{
						$data['status_master'] = 0;
						$data['pengajuan_status'] = 5;
					}
					
					if ($approval[$i] != '') 
					{
						$data['approval']        = 1;
						$data['approval_by']     = $this->auth->user_id();
						$data['approval_on']     = date('Y-m-d H:i:s', time());
					}
					else
					{
						$data['approval']        = 0;
						$data['approval_by']     = null;
						$data['approval_on']     = null;
					}
					
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_bmn_peminjaman", $data);

					// LOGIKA NOTIFIKASI
					if ($approval[$i] != '') {
						$pengajuan = $this->db->get_where('z_bmn_peminjaman', ['id' => $id[$i]])->row();
						if ($pengajuan) {
							$subject = ''; $message = ''; $tab_url = '';
							
							if ($approval[$i] == 7) { // Setuju
								$subject = 'Pengajuan Disetujui';
								$message = ($is_perpanjangan == 1) ? 'Pengajuan PERPANJANGAN peminjaman aset Anda telah disetujui.' : 'Pengajuan peminjaman aset Anda telah disetujui.';
								$tab_url = 'ebmn/manajemen/pesanan?tab=disetujui';
							} else if ($approval[$i] == 8) { // Tolak
								$subject = 'Pengajuan Ditolak';
								if ($is_perpanjangan == 1) {
									$message = 'Pengajuan PERPANJANGAN peminjaman aset Anda ditolak. Data telah dikembalikan ke tab Disetujui, harap segera lakukan Pengembalian Barang.';
									$tab_url = 'ebmn/manajemen/pesanan?tab=disetujui';
								} else {
									$message = 'Mohon maaf, pengajuan peminjaman aset Anda tidak disetujui.';
									$tab_url = 'ebmn/manajemen/pesanan?tab=ditolak';
								}
							}
							
							if ($subject != '') {
								$data_notif = array(
									'received_id'      => $pengajuan->created_by,
									'subject'          => $subject,
									'message'          => $message,
									'url'              => $tab_url,
									'read'             => 0,
									'created_by'       => $this->auth->user_id(),
									'created_username' => $this->auth->user_name(),
									'created_on'       => date('Y-m-d H:i:s')
								);
								$this->db->insert('z_notifications', $data_notif);
							}
						}
					}
				}
				if ($hasil) 
				{
					Template::set_message('Pengajuan berhasil disimpan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/peminjaman');
				}
				else 
				{
					Template::set_message('Pengajuan gagal disimpan, silahkan hubungi Administrator', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/peminjaman');
				}
			}
			else
			{
				Template::set_message('Pengajuan gagal disimpan, pastikan data unit tersedia', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/peminjaman');
			}
		}
		
		$this->db->select("a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		$this->db->where("a.pengajuan_status", 5);
		$result = $this->db->get()->result();
		Template::set('result',$result);

		$data_penugasan  = $this->bmn_peminjaman_model->get_st_detail($result[0]->internal_id);
		Template::set('data_penugasan', $data_penugasan);
		
		if ($result[0]->tanggal_pengembalian == null) 
		{
			$tanggal_pengembalian = '-';
			$jumlah_hari          = '-';
		}
		else
		{
			$tanggal_pengembalian = tanggal($result[0]->tanggal_pengembalian);
			
			$awal         = new DateTime($result[0]->tanggal_peminjaman);
			$akhir        = new DateTime($result[0]->tanggal_pengembalian);
			$interval     = $awal->diff($akhir);
			$jumlah_hari  = ($interval->days + 1)." Hari";
		}
		Template::set('jumlah_hari',$jumlah_hari);
		Template::set('tanggal_pengembalian',$tanggal_pengembalian);
		
		if ($result[0]->metode == 1) 
		{
			$metode = 'Pemakaian';
		}
		else
		{
			$metode = 'Peminjaman';
		}
		Template::set('metode',$metode);
		
		$list_approval = array(
			'' => 'Pilih', 
			'7' => 'Setujui', 
			'8' => 'Tolak', 
		);
		Template::set('list_approval', $list_approval);
		Template::render();
	}
	
	public function peminjaman_proses_pengembalian() 
	{
		$this->auth->restrict('Ebmn.Approval.Peminjaman');
		$kode_pengajuan = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('submit')) 
		{
			$id              = $this->input->post('id');
			$nomor           = $this->input->post('nomor');
			$tanggal         = $this->input->post('tanggal');
			$aset_id         = $this->input->post('aset_id');
			$aset_kategori   = $this->input->post('aset_kategori');
			$status_approval = 7;
			$jumlah_unit     = COUNT($id);
            
			if ($jumlah_unit > 0) 
			{
				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$data = array(
						'nomor'             => $nomor, 
						'tanggal'           => $tanggal[$i], 
						'pengajuan_status'  => $status_approval, 
						'approval'          => 1, 
						'approval_by'       => $this->auth->user_id(), 
						'approval_on'       => date('Y-m-d H:i:s', time()), 
						'modified_by'       => $this->auth->user_id(), 
						'modified_username' => $this->auth->user_name(), 
						'modified_on'       => date('Y-m-d H:i:s', time()), 
					);
					$this->db->where("id", $id[$i]);
					$hasil = $this->db->update("z_bmn_pengembalian", $data);

					// ==============================================================
					// LOGIKA BUKA GEMBOK ASET & NOTIFIKASI
					// ==============================================================
					$pengembalian = $this->db->get_where('z_bmn_pengembalian', ['id' => $id[$i]])->row();
					if ($pengembalian) {
						
						// 1. Tutup buku peminjaman agar tidak menahan antrean
						$data_peminjaman['status_master'] = 2;
						$this->db->where('id', $pengembalian->peminjaman_id);
						$this->db->update('z_bmn_peminjaman', $data_peminjaman);

						$peminjaman = $this->db->get_where('z_bmn_peminjaman', ['id' => $pengembalian->peminjaman_id])->row();
						if ($peminjaman) {

							// 2. Bebaskan fisik barang (Ubah status aset jadi 0 / Tersedia)
							$tabel_aset = '';
							if ($peminjaman->aset_kategori == 1) $tabel_aset = 'z_bmn_aset_tik';
							else if ($peminjaman->aset_kategori == 2) $tabel_aset = 'z_bmn_aset_non_tik';
							else if ($peminjaman->aset_kategori == 3) $tabel_aset = 'z_bmn_aset_alat_angkutan';

							if ($tabel_aset != '') {
								$this->db->where('id', $peminjaman->aset_id);
								$this->db->update($tabel_aset, ['status' => 0]); 
							}

							// 3. Kirim Notifikasi Selesai
							$data_notif = array(
								'received_id'      => $peminjaman->created_by,
								'subject'          => 'Peminjaman Selesai',
								'message'          => 'Aset telah dikembalikan dan proses peminjaman dinyatakan selesai.',
								'url'              => 'ebmn/manajemen/pesanan?tab=selesai',
								'read'             => 0,
								'created_by'       => $this->auth->user_id(),
								'created_username' => $this->auth->user_name(),
								'created_on'       => date('Y-m-d H:i:s')
							);
							$this->db->insert('z_notifications', $data_notif);
						}
					}
					// ==============================================================
				}
				if ($hasil) 
				{
					Template::set_message('Pengajuan berhasil disimpan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/peminjaman/?tabs=pengembalian');
				}
				else 
				{
					Template::set_message('Pengajuan gagal disimpan, silahkan hubungi Administrator', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/peminjaman/?tabs=pengembalian');
				}
			}
			else
			{
				Template::set_message('Pengajuan gagal disimpan, pastikan data unit tersedia', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/peminjaman/?tabs=pengembalian');
			}
		}
		
		$this->db->select("a.*, b.internal_id, b.aset_kategori, b.aset_id, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan, c.signature as signature_pemakai, d.signature as signature_memvalidasi, d.nama as nama_memvalidasi, e.signature as signature_menyetujui, e.nama as nama_menyetujui, f.signature as signature_mengetahui, f.nama as nama_mengetahui, f.nip as nip_mengetahui, g.signature as signature_menerima, g.nama as nama_menerima, g.nip as nip_menerima", false);
		$this->db->from("z_bmn_pengembalian a");
		$this->db->join("z_bmn_peminjaman b","a.peminjaman_id = b.id AND b.deleted = 0");
		$this->db->join("z_manajemen_auditor c","b.pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.memvalidasi_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.menyetujui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor f","a.mengetahui_pegawai_id = f.id AND f.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor g","a.menerima_pegawai_id = g.id AND g.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode", $kode_pengajuan);
		$this->db->where("a.pengajuan_status", 5);
		$result = $this->db->get()->result();
		Template::set('result',$result);

		$data_penugasan  = $this->bmn_peminjaman_model->get_st_detail($result[0]->internal_id);
		Template::set('data_penugasan', $data_penugasan);
		
		$metode = 'Pengembalian';
		Template::set('metode',$metode);
		Template::render();
	}

	public function peminjaman_proses_save()
	{
		$this->auth->restrict('Ebmn.Approval.Peminjaman');
		$kode_pengajuan       = $this->input->post('kode_pengajuan');
		$pengajuan_status     = $this->input->post('pengajuan_status');
		$keterangan_tambahan3 = $this->input->post('keterangan_tambahan3');
		$jumlah_pengajuan     = COUNT($kode_pengajuan);
		
		if ($jumlah_pengajuan > 0) {
			for ($i=0; $i < $jumlah_pengajuan; $i++) { 
				$data = array(
					'approval'             => 1, 
					'approval_by'          => $this->auth->user_id(), 
					'approval_on'          => date('Y-m-d H:i:s', time()), 
					'keterangan_tambahan3' => $keterangan_tambahan3, 
				);

				// LOGIKA APPROVAL & PERPANJANGAN (BULK)
				$cek_peminjaman = $this->db->get_where('z_bmn_peminjaman', ['kode_pengajuan' => $kode_pengajuan[$i]])->row();
				$is_perpanjangan = $cek_peminjaman ? $cek_peminjaman->perpanjangan : 0;

				if ($pengajuan_status == 7) {
					$data['status_master'] = 1;
					$data['pengajuan_status'] = 7;
				} else if ($pengajuan_status == 8) { // DITOLAK
					if ($is_perpanjangan == 1) {
						$data['status_master'] = 1;
						$data['pengajuan_status'] = 7;
						$data['perpanjangan'] = 2; 
					} else {
						$data['status_master'] = 0;
						$data['pengajuan_status'] = 8;
					}
				}

				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("kode_pengajuan", $kode_pengajuan[$i]);
				$hasil = $this->db->update("z_bmn_peminjaman", $data);

				// LOGIKA NOTIFIKASI APPROVAL (BULK)
				if ($cek_peminjaman) {
					$subject = ''; $message = ''; $tab_url = '';
					
					if ($pengajuan_status == 7) { 
						$subject = 'Pengajuan Disetujui';
						$message = ($is_perpanjangan == 1) ? 'Pengajuan PERPANJANGAN peminjaman aset Anda telah disetujui.' : 'Pengajuan peminjaman aset Anda telah disetujui.';
						$tab_url = 'ebmn/manajemen/pesanan?tab=disetujui';
					} else if ($pengajuan_status == 8) { 
						$subject = 'Pengajuan Ditolak';
						if ($is_perpanjangan == 1) {
							$message = 'Pengajuan PERPANJANGAN peminjaman aset Anda ditolak. Data telah dikembalikan ke tab Disetujui, harap segera lakukan Pengembalian Barang.';
							$tab_url = 'ebmn/manajemen/pesanan?tab=disetujui';
						} else {
							$message = 'Mohon maaf, pengajuan peminjaman aset Anda tidak disetujui.';
							$tab_url = 'ebmn/manajemen/pesanan?tab=ditolak';
						}
					}
					
					if ($subject != '') {
						$data_notif = array(
							'received_id'      => $cek_peminjaman->created_by,
							'subject'          => $subject,
							'message'          => $message,
							'url'              => $tab_url,
							'read'             => 0,
							'created_by'       => $this->auth->user_id(),
							'created_username' => $this->auth->user_name(),
							'created_on'       => date('Y-m-d H:i:s')
						);
						$this->db->insert('z_notifications', $data_notif);
					}
				}
			}

			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Pengajuan berhasil di setujui';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Pengajuan gagal di setujui, silahkan hubungi Administrator';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pengajuan gagal di setujui, pastikan data unit tersedia';
		}

		die(json_encode($result));
	}

	public function peminjaman_pesanan_pengembalian_save()
	{
		$this->auth->restrict('Ebmn.Approval.Peminjaman');
		$kode_pengajuan       = $this->input->post('kode_pengajuan');
		$pengajuan_status     = $this->input->post('pengajuan_status');
		$jumlah_pengajuan     = COUNT($kode_pengajuan);
		if ($jumlah_pengajuan > 0) {
			for ($i=0; $i < $jumlah_pengajuan; $i++) { 
				$data = array(
					'approval'             => 1, 
					'approval_by'          => $this->auth->user_id(), 
					'approval_on'          => date('Y-m-d H:i:s', time()), 
					'pengajuan_status'     => $pengajuan_status, 
				);

				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("kode", $kode_pengajuan[$i]);
				$hasil = $this->db->update("z_bmn_pengembalian", $data);
			}

			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Pengajuan pengembalian berhasil di setujui';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Pengajuan pengembalian gagal di setujui, silahkan hubungi Administrator';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pengajuan pengembalian gagal di setujui, pastikan data unit tersedia';
		}

		die(json_encode($result));
	}

	public function nonperjadin_list() 
	{
		$this->auth->restrict('Ebmn.Approval.Nonperjadin_list');
		if ($this->input->post('cari')) {
			$tanggal_awal  = $this->input->post('tanggal_awal');
			$tanggal_akhir = $this->input->post('tanggal_akhir');
		} else {
			$tanggal_awal  = date('Y-01-01');
			$tanggal_akhir = date('Y-m-t');
		}
		
		$this->db->select("a.*, b.nomor as nomor_peminjaman, b.kode_pengajuan as kode_pengajuan_peminjaman");
		$this->db->from("z_bmn_pemeliharaan a");
		$this->db->join("z_bmn_peminjaman b","a.ref_peminjaman_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_spj_non c","a.ref_nonperjadin_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pengajuan_status IN ('7','8','9')");
		$this->db->where("a.tanggal_pengajuan BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		$this->db->where("c.id", null);
		$this->db->order_by("a.tanggal_pengajuan","ASC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::set('tanggal_awal',$tanggal_awal);
		Template::set('tanggal_akhir',$tanggal_akhir);
		Template::set('toolbar_title','Pengajuan SPJ Pemeliharaan & Perbaikan');
		Template::render();
	}

	public function kirim_wa_peminjaman($peminjaman_id, $kategori)
	{
		$this->auth->restrict('Ebmn.Ebmn.Index');

		$data_peminjaman = $this->bmn_peminjaman_model->get_detail($peminjaman_id);
		$data_receiver   = $this->crm_wa_receiver_model->get_list_receiver($kategori);
		$data_aset 		 = $this->get_aset($data_peminjaman->aset_kategori, $data_peminjaman->aset_id);

		if ($data_peminjaman && $data_receiver && $data_aset) {
			foreach ($data_receiver as $row) {
				$no_wa         			= $row->whatsapp;
				$message_template_id    = '';
				$channel_integration_id = '';
				$var1   	   			= $row->nama;
				if ($data_peminjaman->metode == 1) { $var2 = 'Pemakaian'; } else { $var2 = 'Peminjaman'; }
				$var3          		 = $data_peminjaman->pegawai_nama;
				$var4          		 = $data_aset->nama_barang.' - '.$data_aset->merk;
				$var5          		 = tanggal2($data_peminjaman->tanggal_peminjaman);
				$var6          		 = tanggal2($data_peminjaman->tanggal_pengembalian);
				$var7          		 = $var2;
				$var_header          = null;
				$var_header_url      = null;
				$var_header_filename = null;
				$var_button          = 1;
				$var_button_action   = 'api/ebmn/approval_peminjaman/'.base64_encode($peminjaman_id).'/'.base64_encode($row->users_id);

				$message = "*SIMWAS | e-BMN*";
				$message .= "\n";
				$message .= "\n";
				$message .= "Yth. *".$var1."*,\n\n";
				$message .= "Berikut kami sampaikan surat pengajuan *".$var2."* dengan rincian sebagai berikut : \n";
				$message .= "\n";
				$message .= "Nama : *".$var3."* \n";
				$message .= "Nama Barang : *".$var4."* \n";
				$message .= "Tanggal Peminjaman : *".$var5."* \n";
				$message .= "Tanggal Pengembalian : *".$var6."* \n";
				$message .= "\n";
				$message .= "Dimohon agar segera memberikan persetujuan atas *".$var7."* pegawai melalui tombol link dibawah.\n";
				$message .= "\n";
				$message .= "Terima kasih,\n";
				$message .= "ITJEN Kementrans";

				if ($no_wa > 0) {
					$hasil = Modules::run('crm/whatsapp/create_message', base64_encode($kategori), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode($var6), base64_encode($var7), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
				}
			}
		}

		return true;
	}

	public function kirim_wa_pengembalian($pengembalian_id, $kategori)
	{
		$this->auth->restrict('Ebmn.Ebmn.Index');

		$data_pengembalian = $this->bmn_pengembalian_model->get_detail($pengembalian_id);
		$data_peminjaman   = $this->bmn_peminjaman_model->get_detail($data_pengembalian->peminjaman_id);
		$data_receiver     = $this->crm_wa_receiver_model->get_list_receiver($kategori);
		$data_aset 		   = $this->get_aset($data_peminjaman->aset_kategori, $data_peminjaman->aset_id);

		if ($data_pengembalian && $data_peminjaman && $data_receiver && $data_aset) {
			foreach ($data_receiver as $row) {
				$no_wa         			= $row->whatsapp;
				$message_template_id    = '';
				$channel_integration_id = '';
				$var1   	   			= $row->nama;
				$var2   	   			= 'Pengembalian';
				$var3          		 	= $data_peminjaman->pegawai_nama;
				$var4          		 	= $data_aset->nama_barang.' - '.$data_aset->merk;
				$var5          		 	= tanggal2($data_peminjaman->tanggal_peminjaman);
				$var6          		 	= tanggal2($data_peminjaman->tanggal_pengembalian);
				$var7          		 	= $var2;
				$var_header          	= null;
				$var_header_url      	= null;
				$var_header_filename 	= null;
				$var_button          	= 1;
				$var_button_action   	= 'api/ebmn/approval_pengembalian/'.base64_encode($pengembalian_id).'/'.base64_encode($row->users_id);

				$message = "*SIMWAS | e-BMN*";
				$message .= "\n";
				$message .= "\n";
				$message .= "Yth. *".$var1."*,\n\n";
				$message .= "Berikut kami sampaikan surat pengajuan *".$var2."* dengan rincian sebagai berikut : \n";
				$message .= "\n";
				$message .= "Nama : *".$var3."* \n";
				$message .= "Nama Barang : *".$var4."* \n";
				$message .= "Tanggal Peminjaman : *".$var5."* \n";
				$message .= "Tanggal Pengembalian : *".$var6."* \n";
				$message .= "\n";
				$message .= "Dimohon agar segera memberikan persetujuan atas *".$var7."* pegawai melalui tombol link dibawah.\n";
				$message .= "\n";
				$message .= "Terima kasih,\n";
				$message .= "ITJEN Kementrans";

				if ($no_wa > 0) {
					$hasil = Modules::run('crm/whatsapp/create_message', base64_encode($kategori), base64_encode($no_wa), base64_encode($var1), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode($var6), base64_encode($var7), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
				}
			}
		}

		return true;
	}

	public function kirim_wa_pemeliharaan($kode_pengajuan, $kategori)
	{
		$this->auth->restrict('Ebmn.Ebmn.Index');

		$data_pemeliharaan = $this->bmn_pemeliharaan_model->get_detail_by_kode($kode_pengajuan);
		$data_receiver     = $this->crm_wa_receiver_model->get_list_receiver($kategori);
		$data_aset 		   = $this->get_aset($data_pemeliharaan->aset_kategori, $data_pemeliharaan->aset_id);

		if ($data_pemeliharaan && $data_receiver && $data_aset) {
			foreach ($data_receiver as $row) {
				$no_wa         			= $row->whatsapp;
				$message_template_id    = '';
				$channel_integration_id = '';
				$name   	   			= $row->nama;
				$var1   	   			= "Pejabat Pembuat Komitmen";
				$var2   	   			= $data_pemeliharaan->pegawai_nama;
				if ($data_pemeliharaan->aset_kategori == 3) {
					if ($data_aset->type != '') {
						$var3          	= $data_aset->nama_barang.' - '.$data_aset->merk.' '.$data_aset->type;
					} else {
						$var3          	= $data_aset->nama_barang.' - '.$data_aset->merk;
					}
				} else {
					$var3          		= $data_aset->nama_barang.' - '.$data_aset->merk;
				}
				if ($data_aset->tahun != '') {
					$var4          		 = $data_aset->tahun;
				} else {
					$var4          		 = '-';
				}
				$var5          		 = $data_pemeliharaan->keterangan;
				if ($data_pemeliharaan->perkiraan_biaya != '') {
					$var6          		 = $data_pemeliharaan->perkiraan_biaya;
				} else {
					$var6          		 = '-';
				}
				$var_header          = null;
				$var_header_url      = null;
				$var_header_filename = null;
				$var_button          = 1;
				$var_button_action   = 'api/ebmn/approval_pemeliharaan/'.base64_encode($kode_pengajuan).'/'.base64_encode($row->users_id);

				$message = "*SIMWAS | e-BMN*";
				$message .= "\n";
				$message .= "\n";
				$message .= "Yth. *".$var1."*,\n\n";
				$message .= "Berikut Pengajuan Pemeliharaan Barang Milik Negara dengan rincian sebagai berikut : \n";
				$message .= "\n";
				$message .= "Nama : *".$var2."* \n";
				$message .= "Nama Barang : *".$var3."* \n";
				$message .= "Tahun Perolehan : *".$var4."* \n";
				$message .= "Kerusakan : *".$var5."* \n";
				$message .= "Estimasi Biaya : *".$var6."* \n";
				$message .= "\n";
				$message .= "Dimohon agar segera dapat ditindaklanjuti pengajuan Pemeliharaan Barang Milik Negara, Terima Kasih.\n";
				$message .= "\n";
				$message .= "Salam,\n";
				$message .= "ITJEN Kementrans";

				if ($no_wa > 0) {
					$hasil = Modules::run('crm/whatsapp/create_message', base64_encode($kategori), base64_encode($no_wa), base64_encode($name), base64_encode($message), base64_encode($message_template_id), base64_encode($channel_integration_id), base64_encode($var1), base64_encode($var2), base64_encode($var3), base64_encode($var4), base64_encode($var5), base64_encode($var6), base64_encode(null), base64_encode(null), base64_encode($var_header), base64_encode($var_header_url), base64_encode($var_header_filename), base64_encode($var_button), base64_encode($var_button_action));
				}
			}
		}

		return true;
	}

	public function get_aset($aset_kategori, $aset_id)
	{
		if ($aset_kategori == 1) {
			$aset = $this->bmn_aset_tik_model->get_detail($aset_id);
		} else if ($aset_kategori == 2) {
			$aset = $this->bmn_aset_non_tik_model->get_detail($aset_id);
		} else if ($aset_kategori == 3) {
			$aset = $this->bmn_aset_alat_angkutan_model->get_detail($aset_id);
		}

		return $aset;
	}
}