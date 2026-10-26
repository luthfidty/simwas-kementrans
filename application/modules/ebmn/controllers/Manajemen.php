<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Manajemen extends Cms_Controller {

	var $module_path = '/ebmn';
	var $controller_path = '/manajemen';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('bmn_model', null, true);
		$this->load->model('bmn_aset_tik_model', null, true);
		$this->load->model('bmn_aset_non_tik_model', null, true);
		$this->load->model('bmn_aset_alat_angkutan_model', null, true);
		$this->load->model('bmn_peminjaman_model', null, true);
	}

	public function pesanan() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');
		$tabs = $this->input->get('tabs');

		$result = $this->bmn_model->get_data_pesanan($this->auth->user_id());
		Template::set('result', $result);

		$result_proses = $this->bmn_model->get_data_pesanan_proses($this->auth->user_id());
		Template::set('result_proses', $result_proses);

		$result_terima = $this->bmn_model->get_data_pesanan_terima($this->auth->user_id());
		Template::set('result_terima', $result_terima);

		$result_tolak = $this->bmn_model->get_data_pesanan_tolak($this->auth->user_id());
		Template::set('result_tolak', $result_tolak);

		$result_pengembalian = $this->bmn_model->get_data_pesanan_pengembalian($this->auth->user_id());
		Template::set('result_pengembalian', $result_pengembalian);

		$result_selesai = $this->bmn_model->get_data_pesanan_selesai($this->auth->user_id());
		Template::set('result_selesai', $result_selesai);

		$data_peminjam = $this->bmn_model->get_data_peminjam($this->auth->user_id());
		Template::set('data_peminjam', $data_peminjam);

		if ($this->input->post('ajukan')) 
		{
			$checklist            = $this->input->post('checklist');
			$jumlah_unit		  = COUNT($checklist);
			if ($jumlah_unit > 0) 
			{
				$pengkodean        = 'P-BMN';
				$nopeminjaman      = $this->bmn_model->ambilnomor($pengkodean);
				$no_peminjaman     = $nopeminjaman;
				$update_peminjaman = $no_peminjaman + 1;
				$kode_pengajuan    = $pengkodean.'-'.$no_peminjaman;
				$this->bmn_model->updatenomor($pengkodean, $update_peminjaman);

				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$data_pinjaman = $this->bmn_model->get_data_transaksi_peminjaman($checklist[$i]);
					if ($data_pinjaman) 
					{
						$param = array(
							'kode_pengajuan'        => $kode_pengajuan, 
							'pengajuan'             => 1, 
							'pengajuan_by'          => $this->auth->user_id(), 
							'pengajuan_on'          => date('Y-m-d H:i:s', time()), 
							'pengajuan_status'      => 1, 
							'modified_by'           => $this->auth->user_id(), 
							'modified_username'     => $this->auth->user_name(), 
							'modified_on'           => date('Y-m-d H:i:s', time()) 
						);
						$this->db->where("id", $data_pinjaman->id);
						$hasil = $this->db->update("z_bmn_peminjaman", $param);
					}
				}
				if ($hasil) 
				{
					Template::set_message('Unit berhasil diajukan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pesanan/?tabs=proses');
				}
				else
				{
					Template::set_message('Unit gagal diajukan, silahkan hubungi administrator', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pesanan');
				}
			}
			else
			{
				Template::set_message('Silahkan checklist terlebih dahulu unit yang akan dipinjam', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pesanan');
			}
		}

		Template::set('tabs', $tabs);
		Template::set('toolbar_title','Pesanan Saya');
		Template::render('wide_simwas');
	}

	public function pesanan_content() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_content_proses() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan_proses($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_content_terima() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan_terima($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_content_tolak() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan_tolak($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_content_pengembalian() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan_pengembalian($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_content_selesai() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan_selesai($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_batal() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');
		$id     = base64_decode($this->uri->segment(4));

		$data['deleted']      	   = 1;
		$data['status_master']     = 0;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_bmn_peminjaman", $data);
		if ($hasil) 
		{
			$result['status']    = 'success';
			$result['msg']       = 'Unit pesanan telah berhasil dibatalkan';
		}
		else 
		{
			$result['status']    = 'error';
			$result['msg']       = '';
		}

		die(json_encode($result));
	}

	public function ajukan_ulang_pengembalian() 
    {
        $this->auth->restrict('Ebmn.Manajemen.Pesanan');
        $kode = base64_decode($this->uri->segment(4));

        // --- BAGIAN YANG DIUBAH ---
        // Kita ubah nilainya menjadi deleted = 1 agar riwayat penolakan lama ini dihapus (Soft Delete)[cite: 1]
        // Sehingga barang akan kembali masuk ke halaman "Form Pengembalian"
        $data['deleted']  = 1; 
        // --------------------------
        
        $data['modified_by']       = $this->auth->user_id();
        $data['modified_username'] = $this->auth->user_name();
        $data['modified_on']       = date('Y-m-d H:i:s', time());
        
        $this->db->where("kode", $kode);
        $this->db->where("deleted", 0);
        $hasil = $this->db->update("z_bmn_pengembalian", $data);
        
        if ($hasil) {
            $result['status']    = 'success';
            $result['msg']       = 'Riwayat ditolak berhasil direset! Silakan ajukan ulang melalui menu Form Pengembalian.';
        } else {
            $result['status']    = 'error';
            $result['msg']       = 'Gagal mereset pengajuan. Silakan coba lagi.';
        }

        die(json_encode($result));
    }
	public function upload_scan_surat()
    {
        $this->auth->restrict('Ebmn.Manajemen.Pesanan');
        $peminjaman_id = $this->input->post('peminjaman_id');

        // Setting lokasi penyimpanan (Pastikan folder ini ada!)
        $config['upload_path']   = FCPATH . 'uploads/lampiran/ebmn/scan/'; 
        $config['allowed_types'] = 'pdf';
        $config['max_size']      = 5120; // Maksimal 5MB
        $config['encrypt_name']  = TRUE; // Mengubah nama file acak agar tidak bentrok

        $this->load->library('upload', $config);

        // Jika folder 'scan' belum ada, buat otomatis
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        if (!$this->upload->do_upload('file_scan')) 
        {
            // Jika gagal upload
            $error = $this->upload->display_errors('','');
            Template::set_message('Gagal mengupload dokumen: ' . $error, 'error');
        } 
        else 
        {
            // Jika sukses, simpan nama filenya ke database
            $uploadData = $this->upload->data();
            $fileName   = $uploadData['file_name'];

            $this->db->where('id', $peminjaman_id);
            $this->db->update('z_bmn_peminjaman', array('file_scan_surat' => $fileName));

            Template::set_message('Dokumen TTD Basah berhasil diupload!', 'success');
        }

        // Arahkan kembali ke tab Disetujui
        Template::redirect('/ebmn/manajemen/pesanan/?tabs=terima');
    }

	public function upload_scan_pengembalian()
    {
        $this->auth->restrict('Ebmn.Manajemen.Pesanan');
        $peminjaman_id = $this->input->post('peminjaman_id');

        // Kita satukan foldernya agar tidak repot
        $config['upload_path']   = FCPATH . 'uploads/lampiran/ebmn/scan/'; 
        $config['allowed_types'] = 'pdf';
        $config['max_size']      = 5120; // 5MB
        $config['encrypt_name']  = TRUE; 

        $this->load->library('upload', $config);
        
        // Agar class upload reset state untuk multiple uploads
        $this->upload->initialize($config);

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        if (!$this->upload->do_upload('file_scan')) 
        {
            $error = $this->upload->display_errors('','');
            Template::set_message('Gagal mengupload dokumen: ' . $error, 'error');
        } 
        else 
        {
            $uploadData = $this->upload->data();
            $fileName   = $uploadData['file_name'];

            // Simpan ke kolom file_scan_pengembalian
            $this->db->where('id', $peminjaman_id);
            $this->db->update('z_bmn_peminjaman', array('file_scan_pengembalian' => $fileName));

            Template::set_message('Dokumen TTD Basah Pengembalian berhasil diupload!', 'success');
        }

        // Kembali ke tab Selesai
        Template::redirect('/ebmn/manajemen/pesanan/?tabs=selesai');
    }

	public function dokumen()
    {
        $this->auth->restrict('Ebmn.Manajemen.Pesanan');
        $tabs = $this->input->get('tabs');
        if (empty($tabs)) {
            $tabs = 'peminjaman'; // Tab default saat halaman dibuka
        }

        // Ambil data dari model
        $result_peminjaman = $this->bmn_model->get_dokumen_peminjaman($this->auth->user_id());
        Template::set('result_peminjaman', $result_peminjaman);

        $result_pengembalian = $this->bmn_model->get_dokumen_pengembalian($this->auth->user_id());
        Template::set('result_pengembalian', $result_pengembalian);

        Template::set('tabs', $tabs);
        Template::set('toolbar_title', 'Arsip Dokumen PDF');
        Template::render('wide_simwas'); 
    }

	public function upload_scan_peminjaman_selesai()
    {
        $this->auth->restrict('Ebmn.Manajemen.Pesanan');
        $peminjaman_id = $this->input->post('peminjaman_id');

        $config['upload_path']   = FCPATH . 'uploads/lampiran/ebmn/scan/'; 
        $config['allowed_types'] = 'pdf';
        $config['max_size']      = 5120; // 5MB
        $config['encrypt_name']  = TRUE; 

        $this->load->library('upload', $config);
        // Reset inisialisasi upload
        $this->upload->initialize($config);

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        if (!$this->upload->do_upload('file_scan')) 
        {
            $error = $this->upload->display_errors('','');
            Template::set_message('Gagal mengupload dokumen peminjaman: ' . $error, 'error');
        } 
        else 
        {
            $uploadData = $this->upload->data();
            $fileName   = $uploadData['file_name'];

            // Simpan nama file ke kolom file_scan_surat di tabel z_bmn_peminjaman
            $this->db->where('id', $peminjaman_id);
            $this->db->update('z_bmn_peminjaman', array('file_scan_surat' => $fileName));

            Template::set_message('Dokumen TTD Basah Peminjaman berhasil diupload!', 'success');
        }

        // Arahkan kembali ke tab Selesai
        Template::redirect('/ebmn/manajemen/pesanan/?tabs=selesai');
    }

	// FUNGSI JALAN TOL VERIFIKASI CEPAT
    public function proses_verifikasi_cepat_tol()
    {
        // Cek apakah ada ID yang dikirim dari form modal
        if ($this->input->post('id')) 
        {
            $id                     = $this->input->post('id');
            $peminjaman_id          = $this->input->post('peminjaman_id');
            $aset_id                = $this->input->post('aset_id');
            $aset_kategori          = $this->input->post('aset_kategori');
            
            // 1. TANGKAP KETIGA INPUT PEGAWAI DARI MODAL
            $menerima_pegawai_id    = $this->input->post('menerima_pegawai_id');
            $memvalidasi_pegawai_id = $this->input->post('memvalidasi_pegawai_id');
            $menyetujui_pegawai_id  = $this->input->post('menyetujui_pegawai_id');
            
            // 2. Data yang akan diupdate ke tabel z_bmn_pengembalian
            $data = array(
                'menerima_pegawai_id'    => $menerima_pegawai_id, 
                'memvalidasi_pegawai_id' => $memvalidasi_pegawai_id, // Diperbarui: Menangkap Pejabat Validasi
                'menyetujui_pegawai_id'  => $menyetujui_pegawai_id,  // Diperbarui: Menangkap Pejabat Approval
                
                'pengajuan_status'       => 7, // 🚨 INI YANG BIKIN PINDAH KE TAB SELESAI (Status 7)
                
                // Auto-Set Verifikasi
                'verifikasi'             => 1, 
                'verifikasi_by'          => $this->auth->user_id(), 
                'verifikasi_on'          => date('Y-m-d H:i:s', time()), 
                
                // Diperbarui: Auto-Set Validasi (Agar datanya lengkap di DB seperti status Selesai normal)
                'validasi'               => 1, 
                'validasi_by'            => $this->auth->user_id(), 
                'validasi_on'            => date('Y-m-d H:i:s', time()), 
                
                // Diperbarui: Auto-Set Approval
                'approval'               => 1, 
                'approval_by'            => $this->auth->user_id(), 
                'approval_on'            => date('Y-m-d H:i:s', time()), 
                
                'modified_by'            => $this->auth->user_id(), 
                'modified_username'      => $this->auth->user_name(), 
                'modified_on'            => date('Y-m-d H:i:s', time()), 
            );
            
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_bmn_pengembalian", $data);
            
            if ($hasil) {
                // 1. Ubah status peminjaman jadi selesai
                $this->db->where("id", $peminjaman_id);
                $this->db->update("z_bmn_peminjaman", ['status_master' => 2]);

                // 2. Buka gembok aset fisik agar tersedia lagi di gudang (status 0)
                $tabel_aset = '';
                if ($aset_kategori == 1) $tabel_aset = 'z_bmn_aset_tik';
                else if ($aset_kategori == 2) $tabel_aset = 'z_bmn_aset_non_tik';
                else if ($aset_kategori == 3) $tabel_aset = 'z_bmn_aset_alat_angkutan';

                if ($tabel_aset != '') {
                    $this->db->where('id', $aset_id);
                    $this->db->update($tabel_aset, ['status' => 0]); 
                }

                Template::set_message('Barang berhasil diterima! Data dipindahkan ke tab Selesai.', 'success');
            } else {
                Template::set_message('Gagal memperbarui data pengembalian.', 'error');
            }
            // Redirect kembali ke tab pengembalian
            redirect('ebmn/manajemen/pesanan/?tabs=pengembalian');
        } else {
            // Jika form kosong (error JS)
            Template::set_message('Akses ditolak atau Data ID tidak terbaca.', 'error');
            redirect('ebmn/manajemen/pesanan/?tabs=pengembalian');
        }
    }
	
	// FUNGSI UPDATE DATA SURAT DI TAB SELESAI (PINDAH KE MANAJEMEN)
	public function update_surat_pengembalian()
	{
		if ($this->input->post('id')) 
		{
			$id = $this->input->post('id');
			$data = array(
				'nomor'                      => $this->input->post('nomor'),
				'mengetahui_pegawai_id'      => $this->input->post('mengetahui_pegawai_id'),
				'mengetahui_pegawai_jabatan' => $this->input->post('mengetahui_pegawai_jabatan'),
				'modified_by'                => $this->auth->user_id(), 
				'modified_username'          => $this->auth->user_name(), 
				'modified_on'                => date('Y-m-d H:i:s', time()),
			);
			
			$this->db->where("id", $id);
			$this->db->update("z_bmn_pengembalian", $data);
			
			Template::set_message('Data Surat Pengembalian berhasil diperbarui.', 'success');
			redirect('ebmn/manajemen/pesanan/?tabs=selesai'); 
		}
	}
}