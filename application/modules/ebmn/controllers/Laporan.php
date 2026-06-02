<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan extends Cms_Controller {

	var $module_path = '/ebmn';
	var $controller_path = '/laporan';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
        $this->load->model('bmn_model', null, true);
		$this->load->model('bmn_peminjaman_model', null, true);
		$this->load->model('bmn_pemeliharaan_model', null, true);
		$this->load->model('bmn_pengembalian_model', null, true);
		$this->load->model('bmn_pengembalian_gambar_model', null, true);
		$this->load->model('bmn_pemeliharaan_gambar_model', null, true);
		$this->load->model('bmn_aset_tik_model', null, true);
		$this->load->model('bmn_aset_non_tik_model', null, true);
		$this->load->model('bmn_aset_alat_angkutan_model', null, true);
	}

    public function peminjaman()
	{
		$this->auth->restrict('Ebmn.Laporan.Peminjaman');
		if ($this->input->post('cari'))
		{
			$tanggal_awal       = $this->input->post('tanggal_awal');
			$tanggal_akhir      = $this->input->post('tanggal_akhir');
			$pelaksana_id       = $this->input->post('pelaksana_id');
			$pegawai_id         = $this->input->post('pegawai_id');
			$status_pengajuan   = $this->input->post('status_pengajuan');
			$waktu_pengembalian = $this->input->post('waktu_pengembalian');
            
		}
		else
		{
			$tanggal_awal       = date('Y-01-01');
			$tanggal_akhir      = date('Y-m-t');
			$pelaksana_id       = 'ALL';
			$pegawai_id         = 'ALL';
			$status_pengajuan   = 'ALL';
			$waktu_pengembalian = 'ALL';
		}

		$result = $this->bmn_peminjaman_model->get_list_peminjaman_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pegawai_id, $status_pengajuan, $waktu_pengembalian);
		Template::set('result', $result);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

        $list_pegawai['ALL'] = 'Semua Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

        $list_status = array(
			'ALL' => 'Pilih Semua',
			'0' => 'Belum Diajukan',
			'1' => 'Menunggu Verifikasi',
			'2' => 'Proses Verifikasi',
			'3' => 'Ditolak Verifikator',
			'4' => 'Menunggu Persetujuan Validator',
			'5' => 'Menunggu Persetujuan Approval',
			'6' => 'Ditolak Validator',
			'7' => 'Disetujui Approval',
			'8' => 'Ditolak Approval',
		);
		Template::set('list_status', $list_status);
		
		$list_waktu_pengembalian = array(
			'ALL' => 'Tampil Semua', 
			'1'   => 'Melebihi Batas Waktu', 
		);
		Template::set('list_waktu_pengembalian', $list_waktu_pengembalian);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('status_pengajuan', $status_pengajuan);
		Template::set('waktu_pengembalian', $waktu_pengembalian);
		Template::set('toolbar_title','Rekap Peminjaman Pegawai');
		Template::render('wide_simwas');
	}

	public function peminjaman_download_surat()
	{
		$this->auth->restrict('Ebmn.Laporan.Peminjaman');
		$tanggal_awal 		= base64_decode($this->uri->segment(4));
		$tanggal_akhir 		= base64_decode($this->uri->segment(5));
		$pelaksana_id 		= base64_decode($this->uri->segment(6));
		$pegawai_id 		= base64_decode($this->uri->segment(7));
		$status_pengajuan 	= base64_decode($this->uri->segment(8));
		$waktu_pengembalian = base64_decode($this->uri->segment(9));

		$result = $this->bmn_peminjaman_model->get_list_peminjaman_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pegawai_id, $status_pengajuan, $waktu_pengembalian);
		if ($result) {
			$this->load->library('zip');
			foreach ($result as $row) {
				// PDF
				if (trim($row->nomor) != '') {
					$data[] = $row->nomor;
					$arsipPeminjaman = Modules::run('ebmn/ebmn/surat_pengajuan_pdf2', base64_encode($row->kode_pengajuan), base64_encode($row->pengajuan_status), base64_encode($row->nomor));
					$this->zip->read_file($arsipPeminjaman['path_file'], 'Surat Peminjaman/'.$arsipPeminjaman['nama_file']);
					unlink($arsipPeminjaman['path_file']);
				}

				if (trim($row->nomor_pengembalian) != '') {
					$data[] = $row->nomor_pengembalian;
					$arsipPengembalian = Modules::run('ebmn/ebmn/surat_pengembalian_pdf2', base64_encode($row->kode_pengembalian));
					$this->zip->read_file($arsipPengembalian['path_file'], 'Surat Pengembalian/'.$arsipPengembalian['nama_file']);
					unlink($arsipPengembalian['path_file']);
				}
			}

			if ($data) {
				// Download
				$filename = time()." - Arsip Peminjaman & Pengembalian Periode ".tanggal2($tanggal_awal)." s.d ".tanggal2($tanggal_akhir).".zip";
				$this->zip->download($filename);
			} else {
				Template::set_message('Tidak ada data untuk diunduh', 'error');
				redirect('ebmn/laporan/peminjaman');
			}
		}
	}

	public function pengembalian()
	{
		$this->auth->restrict('Ebmn.Laporan.Pengembalian');
		if ($this->input->post('cari'))
		{
			$tanggal_awal       = $this->input->post('tanggal_awal');
			$tanggal_akhir      = $this->input->post('tanggal_akhir');
			$pelaksana_id       = $this->input->post('pelaksana_id');
			$pegawai_id         = $this->input->post('pegawai_id');
			$status_pengajuan   = $this->input->post('status_pengajuan');
			$perpanjangan       = $this->input->post('perpanjangan');

		}
		else
		{
			$tanggal_awal       = date('Y-01-01');
			$tanggal_akhir      = date('Y-m-t');
			$pelaksana_id       = 'ALL';
			$pegawai_id         = 'ALL';
			$status_pengajuan   = 'ALL';
			$perpanjangan       = 'ALL';
		}

		$result = $this->bmn_peminjaman_model->get_list_pengembalian_pegawai($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pegawai_id, $status_pengajuan, $perpanjangan);
		Template::set('result', $result);

		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

        $list_pegawai['ALL'] = 'Semua Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

        $list_status = array(
			'ALL' => 'Pilih Semua',
			'0' => 'Belum Diajukan',
			'1' => 'Menunggu Verifikasi',
			'2' => 'Proses Verifikasi',
			'3' => 'Ditolak Verifikator',
			'4' => 'Menunggu Persetujuan Validator',
			'5' => 'Menunggu Persetujuan Approval',
			'6' => 'Ditolak Validator',
			'7' => 'Disetujui Approval',
			'8' => 'Ditolak Approval',
		);
		Template::set('list_status', $list_status);
		
		$list_perpanjangan = array(
			'ALL' => 'Tampil Semua', 
			'1'   => 'Ya', 
			'0'   => 'Tidak',
		);
		Template::set('list_perpanjangan', $list_perpanjangan);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('pelaksana_id', $pelaksana_id);
		Template::set('pegawai_id', $pegawai_id);
		Template::set('status_pengajuan', $status_pengajuan);
		Template::set('perpanjangan', $perpanjangan);
		Template::set('toolbar_title','Rekap Pengembalian Pegawai');
		Template::render('wide_simwas');
	}

	public function pengembalian_nomor()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pengembalian');
		$pengembalian_kode = base64_decode($this->uri->segment(4));

		$detail = $this->bmn_pengembalian_model->get_detail_by_kode($pengembalian_kode);
		Template::set('detail', $detail);
		
		if ($this->input->post('submit'))
		{
			$pengembalian_kode = $this->input->post('pengembalian_kode');
			$nomor 			   = $this->input->post('nomor');

			$data = array(
				'nomor'           	=> $nomor,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time()),
			);
			$this->db->where("kode", $pengembalian_kode);
			$hasil = $this->db->update("z_bmn_pengembalian", $data);
			if ($hasil)
			{
				Template::set_message('Nomor pengembalian berhasil disesuaikan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengembalian');
			}
			else
			{
				Template::set_message('Nomor pengembalian gagal disesuaikan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengembalian');
			}
		}

		Template::set('pengembalian_kode', $pengembalian_kode);
		Template::set('toolbar_title','Penyesuaian Nomor Surat');
		Template::render();
	}
}
