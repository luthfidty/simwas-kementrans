<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Transaksi extends Cms_Controller {
	
	var $module_path = '/ebmn';
	var $controller_path = '/transaksi';
	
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
	
	public function katalog_group()
	{
		Template::render();
	}
	
	public function katalog_group_tik()
	{
		$limit = base64_decode($this->uri->segment(4));
		$this->db->select("*");
		$this->db->from("z_bmn_master_barang");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", 0);
		$this->db->where("nama != ''");
		$this->db->group_by("nama");
		$this->db->order_by("nama");
		if ($limit != 'ALL')
		{
			$this->db->limit($limit);
		}
		$barang_tik = $this->db->get()->result();
		Template::set('barang_tik', $barang_tik);
		Template::render();
	}
	
	public function katalog_group_nontik()
	{
		$limit = base64_decode($this->uri->segment(4));
		$this->db->select("*");
		$this->db->from("z_bmn_master_barang");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", 1);
		$this->db->where("nama != ''");
		$this->db->group_by("nama");
		$this->db->order_by("nama");
		if ($limit != 'ALL')
		{
			$this->db->limit($limit);
		}
		$barang_nontik = $this->db->get()->result();
		Template::set('barang_nontik', $barang_nontik);
		Template::render();
	}
	
	public function katalog_group_merek()
	{
		$nama             = $this->input->post("nama");
		$kategori         = $this->input->post("kategori");
		$kategori_content = $this->input->post("kategori_content");
		$this->db->select("*");
		$this->db->from("z_bmn_master_barang");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", $kategori);
		$this->db->where("nama", $nama);
		$this->db->where("merek != ''");
		$this->db->order_by("merek");
		$this->db->group_by("merek");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		Template::set('kategori_content', $kategori_content);
		Template::render();
	}
	
	public function katalog_group_tipe()
	{
		$nama     = $this->input->post("nama");
		$merek    = $this->input->post("merek");
		$kategori = $this->input->post("kategori");
		
		$this->db->select("*");
		$this->db->from("z_bmn_master_barang");
		$this->db->where("deleted", 0);
		$this->db->where("kategori", $kategori);
		$this->db->where("nama", $nama);
		$this->db->where("merek", $merek);
		$this->db->order_by("kode");
		$this->db->order_by("nup");
		$result = $this->db->get()->result();
		Template::set('result', $result);
		Template::render();
	}
	
	public function peminjaman()
	{
		$this->auth->restrict('Ebmn.Transaksi.Peminjaman');
		$search   = $this->input->get('search');
		$tanggal  = $this->input->get('tanggal');
		$kategori = $this->input->get('kategori');
		Template::set('search', $search);
		Template::set('tanggal', $tanggal);
		Template::set('kategori', $kategori);

		// Filter Jenis
		$this->db->select("*");
		$this->db->from("z_bmn_aset_tik");
		if ($kategori != '') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("active", 1);
		$this->db->where("deleted", 0);
		$this->db->where("nama_barang != ''");
		$this->db->group_by("nama_barang");
		$this->db->order_by("nama_barang");
		$ft_jenis_tik = $this->db->get()->result();
		Template::set('ft_jenis_tik', $ft_jenis_tik);
		
		$this->db->select("*");
		$this->db->from("z_bmn_aset_non_tik");
		if ($kategori != '') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("active", 1);
		$this->db->where("deleted", 0);
		$this->db->where("nama_barang != ''");
		$this->db->group_by("nama_barang");
		$this->db->order_by("nama_barang");
		$ft_jenis_nontik = $this->db->get()->result();
		Template::set('ft_jenis_nontik', $ft_jenis_nontik);
		
		$this->db->select("*");
		$this->db->from("z_bmn_aset_alat_angkutan");
		if ($kategori != '') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("active", 1);
		$this->db->where("deleted", 0);
		$this->db->where("nama_barang != ''");
		$this->db->group_by("nama_barang");
		$this->db->order_by("nama_barang");
		$ft_jenis_kendaraan = $this->db->get()->result();
		Template::set('ft_jenis_kendaraan', $ft_jenis_kendaraan);
		
		// Filter Kategori
		$this->db->select("*");
		$this->db->from("z_bmn_aset_tik");
		if ($kategori != '') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("active", 1);
		$this->db->where("deleted", 0);
		$this->db->where("merk != ''");
		$this->db->group_by("merk");
		$this->db->order_by("merk");
		$ft_merek_tik = $this->db->get()->result();
		Template::set('ft_merek_tik', $ft_merek_tik);
		
		$this->db->select("*");
		$this->db->from("z_bmn_aset_non_tik");
		if ($kategori != '') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("active", 1);
		$this->db->where("deleted", 0);
		$this->db->where("merk != ''");
		$this->db->group_by("merk");
		$this->db->order_by("merk");
		$ft_merek_nontik = $this->db->get()->result();
		Template::set('ft_merek_nontik', $ft_merek_nontik);
		
		$this->db->select("*");
		$this->db->from("z_bmn_aset_alat_angkutan");
		if ($kategori != '') {
			$this->db->where("kategori", $kategori);
		}
		$this->db->where("active", 1);
		$this->db->where("deleted", 0);
		$this->db->where("merk != ''");
		$this->db->group_by("merk");
		$this->db->order_by("merk");
		$ft_merek_kendaraan = $this->db->get()->result();
		Template::set('ft_merek_kendaraan', $ft_merek_kendaraan);
		
		$tahun_perolehan = array(
			'2001' => '2001',
			'2002' => '2002',
			'2003' => '2003',
			'2004' => '2004',
			'2005' => '2005',
			'2006' => '2006',
			'2007' => '2007',
			'2008' => '2008',
			'2009' => '2009',
			'2010' => '2010',
			'2011' => '2011',
			'2012' => '2012',
			'2013' => '2013',
			'2014' => '2014',
			'2015' => '2015',
			'2016' => '2016',
			'2017' => '2017',
			'2018' => '2018',
			'2019' => '2019',
			'2020' => '2020',
			'2021' => '2021',
			'2022' => '2022',
			'2023' => '2023',
		);
		Template::set('tahun_perolehan', $tahun_perolehan);
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$result_overdue = $this->bmn_model->get_data_pengembalian_overdue($users->id);
		Template::set('result_overdue', $result_overdue);
		
		Template::set('toolbar_title','Peminjaman');
		Template::render('wide_simwas');
	}
	
	public function peminjaman_content()
	{
		$this->auth->restrict('Ebmn.Transaksi.Peminjaman');

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		
		$kategori        = $this->input->post("kategori");
		$jenis           = $this->input->post("jenis");
		$merek           = $this->input->post("merek");
		$tahun_perolehan = $this->input->post("tahun_perolehan");
		$status          = $this->input->post("status");
		$search_value    = $this->input->post("search_value");
		$sort_nup        = $this->input->post("sort_nup");
		$tanggal_pinjam	 = $this->input->post("tanggal_pinjam");

		$result_tik           = $this->bmn_aset_tik_model->get_list_filter($kategori, $jenis, $merek, $tahun_perolehan, $search_value, $sort_nup, $tanggal_pinjam);
		$result_non_tik       = $this->bmn_aset_non_tik_model->get_list_filter($kategori, $jenis, $merek, $tahun_perolehan, $search_value, $sort_nup, $tanggal_pinjam);
		$result_alat_angkutan = $this->bmn_aset_alat_angkutan_model->get_list_filter($kategori, $jenis, $merek, $tahun_perolehan, $search_value, $sort_nup, $tanggal_pinjam);
		
		foreach ($result_tik as $row) {
			if ($row->deleted == 0 && $row->active == 1) {
				$data[] = array(
					'id'          => $row->id, 
					'status'      => $row->status, 
					'kategori'    => $row->kategori, 
					'nama_barang' => $row->nama_barang, 
					'merk'        => $row->merk, 
					'nup'         => $row->nup, 
				);
			}
		}
		
		foreach ($result_non_tik as $row) {
			if ($row->deleted == 0 && $row->active == 1) {
				$data[] = array(
					'id'          => $row->id, 
					'status'      => $row->status, 
					'kategori'    => $row->kategori, 
					'nama_barang' => $row->nama_barang, 
					'merk'        => $row->merk, 
					'nup'         => $row->nup, 
				);
			}
		}
		
		foreach ($result_alat_angkutan as $row) {
			if ($row->deleted == 0 && $row->active == 1) {
				$show = true;
				// if ($this->auth->role_id() == 1 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 21) {
				// 	$show = true;
				// } else {
				// 	if ($users->inspektorat_bidang_id == $row->tim_kerja) {
				// 		$show = true;
				// 	} else {
				// 		$show = false;
				// 	}
				// }
			} else {
				$show = false;
			}

			if ($show) {
				$data[] = array(
					'id'          => $row->id, 
					'status'      => $row->status, 
					'kategori'    => $row->kategori, 
					'nama_barang' => $row->nama_barang, 
					'merk'        => $row->merk, 
					'nup'         => $row->nup, 
					'no_polisi'   => $row->no_polisi, 
					'type'        => $row->type, 
				);
			}
		}
		
		Template::set('data', $data);
		Template::render();
	}
	
	public function peminjaman_content_detail()
	{
		$this->auth->restrict('Ebmn.Transaksi.Peminjaman');
		$id 	       = base64_decode($this->uri->segment(4));
		$kategori      = base64_decode($this->uri->segment(5));
		$peminjaman_id = base64_decode($this->uri->segment(6));
		$form 	       = $this->input->get('form');

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		
		$data_peminjaman = $this->bmn_peminjaman_model->get_detail($peminjaman_id);
		Template::set('data_peminjaman', $data_peminjaman);
		
		$data_st = $this->bmn_peminjaman_model->get_st_detail($data_peminjaman->internal_id);
		Template::set('data_st', $data_st);
		
		$detail = Modules::run('ebmn/ebmn/get_aset', $kategori, $id);
		Template::set('detail', $detail);
		
		$detail_gambar = $this->bmn_model->get_aset_image_list($kategori, $id);
		Template::set('detail_gambar', $detail_gambar);
		
		$cek_pesanan = $this->bmn_model->check_order($kategori, $id);
		Template::set('cek_pesanan', $cek_pesanan);
		
		$data_history = $this->bmn_model->get_data_history($kategori, $id);
		Template::set('data_history', $data_history);
		
		$data_pemeliharaan = $this->bmn_model->get_data_pemeliharaan_aset($kategori, $id);
		Template::set('data_pemeliharaan', $data_pemeliharaan);

		$data_block = $this->bmn_model->get_data_peminjaman_block($users->id, $kategori);
		Template::set('data_block', $data_block);
		
		$list_pegawai[''] = 'Pilih Pegawai';
		if ($this->auth->role_id() == 21 || $this->auth->user_id() == 273) {
			$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		} else {
			$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 AND users_id = '".$this->auth->user_id()."' ORDER BY nama")->result();
		}
		foreach ($query_pegawai as $row) { $list_pegawai[$row->users_id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		if ($detail->status == 3) 
		{
			$label_status = 'Pemeliharaan';
			$label_class  = 'bg-warning';
		}
		else
		{
			$label_status = 'Tersedia';
			$label_class  = 'bg-success';
		}
		
		$start_date   = date('Y-01-01');
		$end_date     = date('Y-m-t', strtotime('+12 month', strtotime($start_date)));;
		$list_st['0'] = 'Tanpa Surat Tugas';
		$query_st = $this->db->query("SELECT a.*, b.nomor as nomor_st, c.nama as satuan_kerja FROM z_audit_internal a LEFT JOIN z_audit_internal_surat_tugas b ON a.id = b.internal_id LEFT JOIN z_parameter_pegawai_inspektorat c ON a.pelaksana_id = c.id WHERE a.deleted = 0 AND a.start_date BETWEEN '$start_date' AND '$end_date' ORDER BY a.start_date ASC")->result();
		foreach ($query_st as $row) { $list_st[$row->id] = $row->nomor_st.' - '.$row->judul; }
		Template::set('list_st', $list_st);
		
		if ($data_peminjaman) {
			$pegawai_users_id = $data_peminjaman->pegawai_users_id;
		} else {
			$pegawai_users_id = $this->auth->user_id();
		}
		Template::set('pegawai_users_id', $pegawai_users_id);

		if ($kategori == 3) {
			$list_keterangan_ops = array(
				'Penunjang tugas Operasional' => 'Penunjang tugas Operasional',
				'Lain-lain' => 'Lain-lain',
			);
		} else {
			$list_keterangan_ops = array(
				'Pelaksanaan tugas pokok dan fungsi' => 'Pelaksanaan tugas pokok dan fungsi',
				'Lain-lain' => 'Lain-lain',
			);
		}
		Template::set('list_keterangan_ops', $list_keterangan_ops);
		
		Template::set('id', $id);
		Template::set('kategori', $kategori);
		Template::set('peminjaman_id', $peminjaman_id);
		Template::set('label_status', $label_status);
		Template::set('label_class', $label_class);
		Template::set('form', $form);
		Template::render();
	}
	
	public function peminjaman_order_content()
	{
		$this->auth->restrict('Ebmn.Transaksi.Peminjaman');
		$jumlah_pesanan = COUNT($this->bmn_model->get_data_pesanan($this->auth->user_id()));
		$html = '(<b>'.rupiah($jumlah_pesanan).'</b>)';
		die($html);
	}
	
	public function monitoring()
	{
		$this->auth->restrict('Ebmn.Transaksi.Monitoring');
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id",$this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);
		
		$tanggal_awal  = date('Y-01-01');
		$tanggal_akhir = date('Y-12-31');
		$kategori      = 'ALL';
		$pelaksana_id  = 'ALL';
		if ($this->auth->role_id() == 21) {
			$pegawai_id = 'ALL';
		} else {
			$pegawai_id = $users->id;
		}
		$status              = 'ALL';
		$status_pemeliharaan = 'ALL';
		$status_st 			 = 'ALL';
		$waktu_pengembalian  = 'ALL';
		
		$list_pelaksana['ALL'] = 'Pilih Semua';
		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);
		
		$list_pegawai['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		$result_tik           = $this->bmn_aset_tik_model->get_data();
		$result_non_tik       = $this->bmn_aset_non_tik_model->get_data();
		$result_alat_angkutan = $this->bmn_aset_alat_angkutan_model->get_data();
		Template::set('result_tik', $result_tik);
		Template::set('result_non_tik', $result_non_tik);
		Template::set('result_alat_angkutan', $result_alat_angkutan);
		
		$list_aset['ALL'] = 'Pilih Semua';
		foreach ($result_tik as $row) { $list_aset[$row->kategori.'-'.$row->id] = $row->nup.' - '.$row->merk; }
		foreach ($result_non_tik as $row) { $list_aset[$row->kategori.'-'.$row->id] = $row->nup.' - '.$row->merk; }
		foreach ($result_alat_angkutan as $row) { $list_aset[$row->kategori.'-'.$row->id] = $row->nup.' - '.$row->merk; }
		Template::set('list_aset', $list_aset);
		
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
		
		$list_status_pemeliharaan = array(
			'ALL' => 'Pilih Semua',
			'0' => 'Belum Diajukan',
			'1' => 'Menunggu Verifikasi',
			'2' => 'Proses Pengecekan',
			'3' => 'Dikembalikan Verifikator',
			'4' => 'Diperbaiki Rumah Tangga',
			'5' => 'Menunggu Persetujuan PPK',
			'6' => 'Dikembalikan PPK',
			'7' => 'Disetujui PPK',
			'8' => 'Proses Perbaikan Vendor',
			'9' => 'Selesai Diperbaiki',
		);
		Template::set('list_status_pemeliharaan', $list_status_pemeliharaan);
		
		$list_waktu_pengembalian = array(
			'ALL' => 'Tampil Semua', 
			'1'   => 'Melebihi Batas Waktu', 
		);
		Template::set('list_waktu_pengembalian', $list_waktu_pengembalian);

		$list_kategori = array(
			'ALL' => 'Tampil Semua', 
			'1'   => 'Aset TIK', 
			'2'   => 'Aset Non TIK', 
			'3'   => 'Kendaraan Dinas', 
		);
		Template::set('list_kategori', $list_kategori);

		$list_status_st = array(
			'ALL' => 'Tampil Semua', 
			'1'   => 'Ada', 
			'0'   => 'Tidak Ada', 
		);
		Template::set('list_status_st', $list_status_st);
		
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('kategori',$kategori);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('pegawai_id',$pegawai_id);
		Template::set('status',$status);
		Template::set('status_st',$status_st);
		Template::set('status_pemeliharaan',$status_pemeliharaan);
		Template::set('waktu_pengembalian',$waktu_pengembalian);
		
		Template::set('toolbar_title', 'Monitoring Pengajuan');
		Template::render('wide_simwas');
	}
	
	public function monitoring_list()
	{
		$this->auth->restrict('Ebmn.Transaksi.Monitoring');
		$today				= date('Y-m-d');

		$tanggal_awal       = $this->input->post('tanggal_awal');
		$tanggal_akhir      = $this->input->post('tanggal_akhir');
		$kategori       	= $this->input->post('kategori');
		$pelaksana_id       = $this->input->post('pelaksana_id');
		$pegawai_id         = $this->input->post('pegawai_id');
		$status_pengajuan   = $this->input->post('status');
		$status_st   		= $this->input->post('status_st');
		$waktu_pengembalian = $this->input->post('waktu_pengembalian');
		
		$this->db->select("a.*", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_bmn_pengembalian b","a.id = b.peminjaman_id","LEFT");
		if ($waktu_pengembalian != 'ALL') 
		{
			$this->db->where("a.pengajuan_status = '7'");
			$this->db->where("a.tanggal_pengembalian < '$today'");
			$this->db->where("b.id", null);
		} else {
			if ($status_pengajuan != 'ALL') 
			{
				$this->db->where("a.pengajuan_status", $status_pengajuan);
			}
		}
		$this->db->where("a.deleted", 0);
		if ($pelaksana_id != 'ALL') 
		{
			$this->db->where("a.pelaksana_id", $pelaksana_id);
		}
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		if ($kategori != 'ALL') {
			$this->db->where("a.aset_kategori", $kategori);
		}
		if ($status_st != 'ALL') {
			if ($status_st == '1') {
				$this->db->where("a.internal_id >", 0);
			} else {
				$this->db->where("a.internal_id", "0");
			}
		}
		$this->db->where("a.tanggal_peminjaman <= '$tanggal_akhir'");
		$this->db->where("(a.tanggal_pengembalian IS NULL OR a.tanggal_pengembalian >= '$tanggal_awal')");
		$this->db->order_by("a.tanggal_peminjaman","DESC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::set('today',$today);
		Template::set('tanggal_awal',$tanggal_awal);
		Template::set('tanggal_akhir',$tanggal_akhir);
		Template::set('kategori',$kategori);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('pegawai_id',$pegawai_id);
		Template::set('status_pengajuan',$status_pengajuan);
		Template::set('status_st',$status_st);
		Template::set('waktu_pengembalian',$waktu_pengembalian);
		Template::render();
	}
	
	public function monitoring_pengembalian_list()
	{
		$this->auth->restrict('Ebmn.Transaksi.Monitoring');
		$tanggal_awal       = $this->input->post('tanggal_awal');
		$tanggal_akhir      = $this->input->post('tanggal_akhir');
		$kategori       	= $this->input->post('kategori');
		$pelaksana_id       = $this->input->post('pelaksana_id');
		$pegawai_id         = $this->input->post('pegawai_id');
		$status_pengajuan   = $this->input->post('status');
		$status_st   		= $this->input->post('status_st');
		
		$this->db->select("a.*, b.aset_kategori, b.aset_id, b.tanggal_peminjaman, b.tanggal_pengembalian, a.tanggal as tanggal_penyerahan, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan", false);
		$this->db->from("z_bmn_pengembalian a");
		$this->db->join("z_bmn_peminjaman b","a.peminjaman_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($pelaksana_id != 'ALL') 
		{
			$this->db->where("b.pelaksana_id", $pelaksana_id);
		}
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("b.pegawai_id", $pegawai_id);
		}
		if ($status_pengajuan != 'ALL') 
		{
			$this->db->where("a.pengajuan_status", $status_pengajuan);
		}
		if ($status_st != 'ALL') {
			if ($status_st == '1') {
				$this->db->where("b.internal_id >", 0);
			} else {
				$this->db->where("b.internal_id", "0");
			}
		}
		if ($kategori != 'ALL') {
			$this->db->where("b.aset_kategori", $kategori);
		}
		$this->db->order_by("a.tanggal","DESC");
		$this->db->order_by("a.kode","DESC");
		$this->db->group_by("a.kode");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::set('tanggal_awal',$tanggal_awal);
		Template::set('tanggal_akhir',$tanggal_akhir);
		Template::set('kategori',$kategori);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('pegawai_id',$pegawai_id);
		Template::set('status_pengajuan',$status_pengajuan);
		Template::set('status_st',$status_st);
		Template::render();
	}
	
	public function monitoring_pemeliharaan_list()
	{
		$this->auth->restrict('Ebmn.Transaksi.Monitoring');
		$tanggal_awal       = $this->input->post('tanggal_awal');
		$tanggal_akhir      = $this->input->post('tanggal_akhir');
		$kategori       	= $this->input->post('kategori');
		$pelaksana_id       = $this->input->post('pelaksana_id');
		$pegawai_id         = $this->input->post('pegawai_id');
		$status_pengajuan   = $this->input->post('status_pemeliharaan');

		$this->db->select("a.*, b.nomor as nomor_peminjaman, b.kode_pengajuan as kode_pengajuan_peminjaman");
		$this->db->from("z_bmn_pemeliharaan a");
		$this->db->join("z_bmn_peminjaman b","a.ref_peminjaman_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tanggal_pengajuan BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($pelaksana_id != 'ALL') 
		{
			$this->db->where("a.pelaksana_id", $pelaksana_id);
		}
		if ($pegawai_id != 'ALL') 
		{
			$this->db->where("a.pegawai_id", $pegawai_id);
		}
		if ($status_pengajuan != 'ALL') 
		{
			$this->db->where("a.pengajuan_status", $status_pengajuan);
		}
		if ($kategori != 'ALL') {
			$this->db->where("a.aset_kategori", $kategori);
		}
		$this->db->order_by("a.tanggal_pengajuan","ASC");
		$this->db->order_by("a.kode_pengajuan","DESC");
		$this->db->group_by("a.kode_pengajuan");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		
		Template::set('tanggal_awal',$tanggal_awal);
		Template::set('tanggal_akhir',$tanggal_akhir);
		Template::set('kategori',$kategori);
		Template::set('pelaksana_id',$pelaksana_id);
		Template::set('pegawai_id',$pegawai_id);
		Template::set('status_pengajuan',$status_pengajuan);
		Template::render();
	}
	
	public function add_order()
    {
        $this->auth->restrict('Ebmn.Transaksi.Peminjaman');
        $pegawai_users_id     = $this->input->post('pegawai_users_id');
        $metode               = $this->input->post('metode');
        $tanggal_peminjaman   = $this->input->post('tanggal_peminjaman');
        $tanggal_pengembalian = $this->input->post('tanggal_pengembalian');
        $tanggal_pengambilan  = $this->input->post('tanggal_pengambilan');
        $keterangan           = $this->input->post('keterangan');
        $aset_id              = $this->input->post('aset_id');
        $aset_kategori        = $this->input->post('aset_kategori');
        $pengajuan            = $this->input->post('pengajuan');
        $internal_id          = $this->input->post('internal_id');
        $peminjaman_id        = $this->input->post('peminjaman_id');
        
        // Menangkap Input Peminjam Manual
        $manual_nip           = $this->input->post('manual_nip');
        $manual_jabatan       = $this->input->post('manual_jabatan');
        $manual_unit_kerja    = $this->input->post('manual_unit_kerja');
        
        $memvalidasi_pegawai_id = 31;
        $menyetujui_pegawai_id  = 56;
        $mengetahui_pegawai_id  = 122;
        
        $cek_master = Modules::run('ebmn/ebmn/get_aset', $aset_kategori, $aset_id);
        if ($cek_master)
        {
            $data_peminjam = false;
            
            // =========================================================
            // PERBAIKAN BUG: Cek Angka vs Huruf
            // =========================================================
            // Jika inputannya ANGKA dan lebih dari 0, cari ke database master pegawai
            if (is_numeric($pegawai_users_id) && $pegawai_users_id > 0) {
                $data_peminjam = $this->bmn_model->get_data_peminjam($pegawai_users_id);
            }
            
            // Jika inputannya HURUF (teks manual), atau data tidak ditemukan di database
            if (!$data_peminjam) 
            {
                // Ambil data admin yang sedang login untuk dijadikan "Induk/Pemilik" pesanan
                $admin = $this->bmn_model->get_data_peminjam($this->auth->user_id());
                
                $data_peminjam = new stdClass();
                $data_peminjam->inspektorat_id = $admin ? $admin->inspektorat_id : 0;
                
                // KUNCI UTAMA: Pakai ID Pegawai Admin agar pesanan muncul di tab "Proses"
                $data_peminjam->id             = $admin ? $admin->id : 0; 
                
                $data_peminjam->nip            = $manual_nip;
                $data_peminjam->nama           = $pegawai_users_id; // Simpan Teks Nama Eksternal (Contoh: "Coba")
                $data_peminjam->jabatan        = $manual_jabatan;
                $data_peminjam->users_id       = $this->auth->user_id(); 
            }
            // =========================================================

            if ($peminjaman_id != '' && $pengajuan == 2) {
                $data = array(
                    'internal_id'          => $internal_id,
                    'pelaksana_id'         => $data_peminjam->inspektorat_id,
                    'pegawai_id'           => $data_peminjam->id,
                    'pegawai_nip'          => $data_peminjam->nip,
                    'pegawai_nama'         => $data_peminjam->nama,
                    'pegawai_jabatan'      => $data_peminjam->jabatan,
                    'pegawai_users_id'     => $data_peminjam->users_id,
                    'manual_nip'           => $manual_nip,
                    'manual_jabatan'       => $manual_jabatan,
                    'manual_unit_kerja'    => $manual_unit_kerja,
                    'metode'               => $metode,
                    'tanggal_peminjaman'   => $tanggal_peminjaman,
                    'tanggal_pengembalian' => $tanggal_pengembalian,
                    'tanggal_pengambilan'  => $tanggal_pengambilan,
                    'keterangan'           => $keterangan,
                    'modified_by'          => $this->auth->user_id(),
                    'modified_username'    => $this->auth->user_name(),
                    'modified_on'          => date('Y-m-d H:i:s', time()),
                );
                
                $this->db->where("id", $peminjaman_id);
                $hasil = $this->db->update("z_bmn_peminjaman", $data);
                if ($hasil)
                {
                    $result['status']    = 'success';
                    $result['msg']       = $cek_master->merk.' telah diubah';
                }
                else
                {
                    $result['status']    = 'error';
                    $result['msg']       = $cek_master->merk.' gagal diubah';
                }
            } else {
                $data_kopsurat = $this->bmn_model->get_data_kop_surat();

                if ($data_peminjam)
                {
                    if ($tanggal_peminjaman == '') { $tanggal_peminjaman = null; }
                    if ($tanggal_pengembalian == '') { $tanggal_pengembalian = null; }
                    if ($tanggal_pengambilan == '') { $tanggal_pengambilan = null; }
                    
                    $data = array(
                        'internal_id'            => $internal_id,
                        'pelaksana_id'           => $data_peminjam->inspektorat_id,
                        'pegawai_id'             => $data_peminjam->id,
                        'pegawai_nip'            => $data_peminjam->nip,
                        'pegawai_nama'           => $data_peminjam->nama,
                        'pegawai_jabatan'        => $data_peminjam->jabatan,
                        'pegawai_users_id'       => $data_peminjam->users_id,
                        'manual_nip'             => $manual_nip,
                        'manual_jabatan'         => $manual_jabatan,
                        'manual_unit_kerja'      => $manual_unit_kerja,
                        'aset_kategori'          => $aset_kategori,
                        'aset_id'                => $aset_id,
                        'metode'                 => $metode,
                        'tanggal_peminjaman'     => $tanggal_peminjaman,
                        'tanggal_pengembalian'   => $tanggal_pengembalian,
                        'tanggal_pengambilan'    => $tanggal_pengambilan,
                        'keterangan'             => $keterangan,
                        'memvalidasi_pegawai_id' => $memvalidasi_pegawai_id, 
                        'menyetujui_pegawai_id'  => $menyetujui_pegawai_id, 
                        'mengetahui_pegawai_id'  => $mengetahui_pegawai_id, 
                        'mengetahui_pegawai_jabatan' => 'Kuasa Pengguna Barang', 
                        'kop_surat'              => $data_kopsurat->kop_surat,
                        'created_by'             => $this->auth->user_id(),
                        'created_username'       => $this->auth->user_name(),
                        'created_on'             => date('Y-m-d H:i:s', time()),
                    );
                    
                    if ($pengajuan == 1) {
                        $pengkodean        = 'P-BMN';
                        $nopeminjaman      = $this->bmn_model->ambilnomor($pengkodean);
                        $no_peminjaman     = $nopeminjaman;
                        $update_peminjaman = $no_peminjaman + 1;
                        $kode_pengajuan    = $pengkodean.'-'.$no_peminjaman;
                        $this->bmn_model->updatenomor($pengkodean, $update_peminjaman);
                        
                        $data['kode_pengajuan']   = $kode_pengajuan;
                        $data['pengajuan']        = $pengajuan;
                        $data['pengajuan_by']     = $this->auth->user_id();
                        $data['pengajuan_on']     = date('Y-m-d H:i:s', time());
                        $data['pengajuan_status'] = 1;
                    }
                    
                    $hasil = $this->bmn_peminjaman_model->insert($data);
                    if ($hasil)
                    {
                        $result['status']    = 'success';
                        $result['msg']       = $cek_master->merk.' telah ditambahkan ke pesanan';
                    }
                    else
                    {
                        $result['status']    = 'error';
                        $result['msg']       = $cek_master->merk.' gagal ditambahkan ke pesanan';
                    }
                }
                else
                {
                    $result['status']    = 'error';
                    $result['msg']       = 'Pastikan user sudah login dan mapping akun ke data pegawai, silahkan hubungi administrator.';
                }
            }
        }
        else
        {
            $result['status']    = 'error';
            $result['msg']       = 'Data master tidak tersedia';
        }
        die(json_encode($result));
    }
	
	public function add_maintenance()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pemeliharaan');
		$pegawai_users_id  	  = $this->input->post('pegawai_users_id');
		$metode  	   		  = $this->input->post('metode');
		$tanggal_pengajuan    = $this->input->post('tanggal_pengajuan');
		$tanggal_penyerahan   = $this->input->post('tanggal_penyerahan');
		$perkiraan_biaya   	  = $this->input->post('perkiraan_biaya');
		$keterangan  	      = $this->input->post('keterangan');
		$aset_id  	   		  = $this->input->post('aset_id');
		$aset_kategori  	  = $this->input->post('aset_kategori');
		$peminjaman_id  	  = $this->input->post('peminjaman_id');
		
		$data_peminjam = $this->bmn_model->get_data_peminjam($pegawai_users_id);
		$data_kopsurat = $this->bmn_model->get_data_kop_surat();
		if ($data_peminjam)
		{
			if ($tanggal_pengajuan == '') { $tanggal_pengajuan = null; }
			if ($tanggal_penyerahan == '') { $tanggal_penyerahan = null; }
			
			$data = array(
				'ref_peminjaman_id'      => $peminjaman_id,
				'pelaksana_id'           => $data_peminjam->inspektorat_id,
				'pegawai_id'             => $data_peminjam->id,
				'pegawai_nip'            => $data_peminjam->nip,
				'pegawai_nama'           => $data_peminjam->nama,
				'pegawai_jabatan'        => $data_peminjam->jabatan,
				'pegawai_users_id'       => $data_peminjam->users_id,
				'aset_kategori'          => $aset_kategori,
				'aset_id'                => $aset_id,
				'metode'          	     => $metode,
				'tanggal_pengajuan'      => $tanggal_pengajuan,
				'tanggal_penyerahan'     => $tanggal_penyerahan,
				'keterangan'             => $keterangan,
				'perkiraan_biaya'        => $perkiraan_biaya,
				'pengajuan' 			 => 1, 
				'pengajuan_by'  		 => $this->auth->user_id(), 
				'pengajuan_on' 		     => date('Y-m-d H:i:s', time()),
				'created_by'             => $this->auth->user_id(),
				'created_username'       => $this->auth->user_name(),
				'created_on'             => date('Y-m-d H:i:s', time()),
			);
			
			$pengkodean          = 'M-BMN';
			$nopemeliharaan      = $this->bmn_model->ambilnomor($pengkodean);
			$no_pemeliharaan     = $nopemeliharaan;
			$update_pemeliharaan = $no_pemeliharaan + 1;
			$kode_pengajuan      = $pengkodean.'-'.$no_pemeliharaan;
			$this->bmn_model->updatenomor($pengkodean, $update_pemeliharaan);
			
			$data['kode_pengajuan']   = $kode_pengajuan;
			$data['pengajuan_status'] = 1;
			$hasil = $this->bmn_pemeliharaan_model->insert($data);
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
									"pemeliharaan_id" => $hasil,
									"kategori"        => 'PEMELIHARAAN',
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
				
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan perbaikan / pemeliharaan telah diajukan', '');
				
				$result['status']    = 'success';
				$result['msg']       = 'Aset telah berhasil diajukan untuk pemeliharaan / perbaikan';
			}
			else
			{
				$result['status']    = 'error';
				$result['msg']       = 'Aset gagal diajukan';
			}
		}
		else
		{
			$result['status']    = 'error';
			$result['msg']       = 'Pastikan user sudah login dan mapping akun ke data pegawai, silahkan hubungi administrator.';
		}
		die(json_encode($result));
	}
	
	public function deleteExpired()
	{
		// Cek Expired
		$time = date('Y-m-d H:i:s');
		$this->db->select("*");
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("pengajuan_status", 0);
		$this->db->where("expired_on <",$time);
		$data_expired = $this->db->get()->result();
		if ($data_expired)
		{
			$param = array(
				'deleted' => 1,
			);
			foreach ($data_expired as $row)
			{
				$this->db->where("id", $row->id);
				$hasil = $this->db->update("z_bmn_peminjaman", $param);
			}
		}
		die(var_dump($hasil));
	}
	
	public function get_aset_booked()
	{
		$aset_id  	   = $this->input->post('aset_id');
		$aset_kategori = $this->input->post('aset_kategori');
		
		$this->db->select("a.*, b.id as pengembalian_id", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_bmn_pengembalian b","a.id = b.peminjaman_id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.verifikasi", 1);
		$this->db->where("a.pengajuan_status NOT IN ('0','1','3','6','8')");
		$this->db->where("a.aset_id", $aset_id);
		$this->db->where("a.aset_kategori", $aset_kategori);
		$data = $this->db->get()->result();
		if ($data)
		{
			foreach($data as $row)
			{
				if ($row->pengembalian_id == null) {
					$interval = new DateInterval('P1D');
					$realEnd  = new DateTime($row->tanggal_pengembalian);
					$realEnd->add($interval);
					$period   = new DatePeriod(new DateTime($row->tanggal_peminjaman), $interval, $realEnd);
					
					foreach($period as $date) {                 
						$tanggal[] = $date->format('Y-m-d'); 
					}
				}
			}

			if (COUNT($tanggal) > 0) {
				$dateblock 			 = $tanggal;
				$result['status']    = 'success';
				$result['dateblock'] = $dateblock;
			} else {
				$result['status']    = 'error';
				$result['dateblock'] = null;
			}
		}
		else
		{
			$result['status']    = 'error';
			$result['dateblock'] = null;
		}
		die(json_encode($result));
	}
	
	public function cek_aset_booked()
	{
		$aset_id  	   		  = $this->input->post('aset_id');
		$aset_kategori 		  = $this->input->post('aset_kategori');
		$tanggal_peminjaman   = $this->input->post('tanggal_peminjaman');
		$tanggal_pengembalian = $this->input->post('tanggal_pengembalian');
		
		$this->db->select("a.*", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_bmn_pengembalian b","a.id = b.peminjaman_id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted = 0 AND a.verifikasi = 1 AND a.pengajuan_status NOT IN('0','1','3','6','8') AND a.aset_id = '$aset_id' AND a.aset_kategori = '$aset_kategori' AND a.tanggal_peminjaman BETWEEN '$tanggal_peminjaman' AND '$tanggal_pengembalian' AND b.id IS NULL");
		$this->db->or_where("a.deleted = 0 AND a.verifikasi = 1 AND a.pengajuan_status NOT IN('0','1','3','6','8') AND a.aset_id = '$aset_id' AND a.aset_kategori = '$aset_kategori' AND a.tanggal_pengembalian BETWEEN '$tanggal_peminjaman' AND '$tanggal_pengembalian' AND b.id IS NULL");
		$this->db->or_where("a.deleted = 0 AND a.verifikasi = 1 AND a.pengajuan_status NOT IN('0','1','3','6','8') AND a.aset_id = '$aset_id' AND a.aset_kategori = '$aset_kategori' AND a.tanggal_peminjaman <= '$tanggal_peminjaman' AND a.tanggal_pengembalian >= '$tanggal_pengembalian' AND b.id IS NULL");
		$data = $this->db->get()->result();
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']   = $data;
		}
		else
		{
			$result['status'] = 'error';
			$result['data']   = null;
		}
		die(json_encode($result));
	}
	
	public function get_surat_tugas()
	{
		$internal_id = $this->input->post('internal_id');
		
		$this->db->select("*", false);
		$this->db->from("z_audit_internal");
		$this->db->where("id", $internal_id);
		$data = $this->db->get()->row();
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']   = $data;
		}
		else
		{
			$result['status'] = 'error';
			$result['data']   = null;
		}
		die(json_encode($result));
	}
	
	public function pengembalian()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pengembalian');
		
		if ($this->auth->role_id() == 21 || $this->auth->user_id() == 582) {
			$list_pegawai['ALL'] = 'Pilih Semua';
			$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		} else {
			$list_pegawai[''] = 'Pilih Pegawai';
			$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 AND internal = 1 AND users_id = ".$this->auth->user_id()." ORDER BY nama")->result();
		}
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);
		
		$data_peminjam = $this->bmn_model->get_data_peminjam($this->auth->user_id());
		Template::set('data_peminjam', $data_peminjam);

		$list_waktu_pengembalian = array(
			'ALL' => 'Tampil Semua', 
			'2'   => 'Hari Ini', 
			'1'   => 'Melebihi Batas Waktu', 
		);
		Template::set('list_waktu_pengembalian', $list_waktu_pengembalian);
	
		Template::set('toolbar_title','Pengembalian');
		Template::render('wide_simwas');
	}

	public function pengembalian_form() 
	{
		$this->auth->restrict('Ebmn.Transaksi.Pengembalian');
		$kode_pengajuan = $this->input->post("kode_pengajuan");
		$aset_id 		= $this->input->post("aset_id");
		$aset_kategori  = $this->input->post("aset_kategori");
		
		$this->db->select("a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui", false);
		$this->db->from("z_bmn_peminjaman a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor c","a.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor d","a.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
		$this->db->join("z_manajemen_auditor e","a.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.kode_pengajuan", $kode_pengajuan);
		$this->db->where("a.aset_id", $aset_id);
		$this->db->where("a.aset_kategori", $aset_kategori);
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
		
		$list_kondisi = array(
			'' 			   => 'Pilih Kondisi', 
			'Baik' 		   => 'Baik', 
			'Rusak Ringan' => 'Rusak Ringan', 
			'Rusak Berat'  => 'Rusak Berat', 
		);
		Template::set('list_kondisi', $list_kondisi);

		if ($this->input->post('submit')) 
		{
			$peminjaman_id 		  = $this->input->post('peminjaman_id');
			$tanggal_pengembalian = $this->input->post('tanggal_pengembalian');
			$kondisi              = $this->input->post('kondisi');
			$kondisi_keterangan   = $this->input->post('kondisi_keterangan');

			$memvalidasi_pegawai_id = 31;
			$menyetujui_pegawai_id  = 56;
			$mengetahui_pegawai_id  = 122;
			
			$pengkodean          = 'R-BMN';
			$nopengembalian      = $this->bmn_model->ambilnomor($pengkodean);
			$no_pengembalian     = $nopengembalian;
			$update_pengembalian = $no_pengembalian + 1;
			$kode_pengajuan      = $no_pengembalian.'/'.$pengkodean.'/'.date('m').'/'.date('Y');
			
			$data_pengembalian = array(
				'peminjaman_id'          => $peminjaman_id, 
				'kode'    				 => $kode_pengajuan, 
				'tanggal'   			 => $tanggal_pengembalian, 
				'kondisi'   			 => $kondisi, 
				'kondisi_keterangan'   	 => $kondisi_keterangan, 
				'memvalidasi_pegawai_id' => $memvalidasi_pegawai_id, 
				'menyetujui_pegawai_id'  => $menyetujui_pegawai_id, 
				'mengetahui_pegawai_id'  => $mengetahui_pegawai_id, 
				'mengetahui_pegawai_jabatan' => 'Kuasa Pengguna Barang', 
				'pengajuan_status'       => 1, 
				'created_by'             => $this->auth->user_id(), 
				'created_username'       => $this->auth->user_name(), 
				'created_on'             => date('Y-m-d H:i:s', time()) 
			);
			$hasil = $this->bmn_pengembalian_model->insert($data_pengembalian);
			if ($hasil) 
			{
				$fileStatus = false;
				$uploaddir  = './uploads/lampiran/ebmn/';
				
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
									"kategori"        => 'PENGEMBALIAN',
								);
								$data['file_pendukung']   = $nama_file;
								$data['file_ukuran']      = $size_file;
								$data['file_tipe']        = strtolower($ext_file);
								$data['created_by']       = $this->auth->user_id();
								$data['created_username'] = $this->auth->user_name();
								$data['created_on']       = date('Y-m-d H:i:s', time());
								$this->bmn_pengembalian_gambar_model->insert($data);
							}
						}
					}
				}

				$this->bmn_model->updatenomor($pengkodean, $update_pengembalian);

				// Update Status Master
				$data_peminjaman['status_master'] = 2;
				$this->db->where("id", $peminjaman_id);
				$this->db->update("z_bmn_peminjaman", $data_peminjaman);
				
				Template::set_message('Pengembalian berhasil diajukan', 'success');
				Template::redirect($this->module_path.'/manajemen/pesanan/?tabs=pengembalian');
			}
			else
			{
				Template::set_message('Pengembalian gagal diajukan, silahkan hubungi administrator', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengembalian');
			}
		}

		Template::render();
	}

	public function perpanjangan_form() 
    {
        $this->auth->restrict('Ebmn.Transaksi.Pengembalian');
        $kode_pengajuan = $this->input->post("kode_pengajuan");
        $aset_id        = $this->input->post("aset_id");
        $aset_kategori  = $this->input->post("aset_kategori");
        
        $this->db->select("a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui", false);
        $this->db->from("z_bmn_peminjaman a");
        $this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
        $this->db->join("z_manajemen_auditor c","a.memvalidasi_pegawai_id = c.id AND c.deleted = 0","LEFT");
        $this->db->join("z_manajemen_auditor d","a.menyetujui_pegawai_id = d.id AND d.deleted = 0","LEFT");
        $this->db->join("z_manajemen_auditor e","a.mengetahui_pegawai_id = e.id AND e.deleted = 0","LEFT");
        $this->db->where("a.deleted", 0);
        $this->db->where("a.kode_pengajuan", $kode_pengajuan);
        $this->db->where("a.aset_id", $aset_id);
        $this->db->where("a.aset_kategori", $aset_kategori);
        $result = $this->db->get()->result();
        Template::set('result',$result);

        $list_pegawai[''] = ''; // Kosongkan string default agar placeholder Select2 jalan
        // Hapus filter role_id agar semua pegawai aktif terbaca
        $query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND active = 1 ORDER BY nama")->result();
        foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
        Template::set('list_pegawai', $list_pegawai);
        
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

        // =========================================================================
		// BLOK SUBMIT YANG BARU (Hanya Update Data Lama, Tidak Bikin Pengembalian)
		// =========================================================================
		if ($this->input->post('submit')) 
		{
			$peminjaman_id        = $this->input->post('peminjaman_id');
			$tanggal_pengembalian = $this->input->post('tanggal_pengembalian');
			$keterangan           = $this->input->post('keterangan');

			// 1. AMBIL TANGGAL LAMA LANGSUNG DARI DATABASE SAAT ITU JUGA!
			$cek_old = $this->db->get_where('z_bmn_peminjaman', ['id' => $peminjaman_id])->row();
			$old_date = $cek_old ? $cek_old->tanggal_pengembalian : NULL;

			// UPDATE pesanan yang sudah ada: kembalikan ke Proses (1) agar diverifikasi ulang
			$data_perpanjang = array(
				'tanggal_pengembalian' => $tanggal_pengembalian,
				'keterangan'           => $keterangan,
				'keterangan_tambahan3' => $old_date, // <--- BRANKAS RAHASIA KINI PASTI TERISI!
				'pengajuan_status'     => 1, // 1 = Kembali ke tab Proses
				'verifikasi'           => 0, // Reset status persetujuan ke 0
				'verifikasi_by'        => null,
				'verifikasi_on'        => null,
				'validasi'             => 0,
				'validasi_by'          => null,
				'validasi_on'          => null,
				'approval'             => 0,
				'approval_by'          => null,
				'approval_on'          => null,
				'perpanjangan'         => 1, // Penanda bahwa ini adalah perpanjangan
				'modified_by'          => $this->auth->user_id(),
				'modified_username'    => $this->auth->user_name(),
				'modified_on'          => date('Y-m-d H:i:s')
			);
			
			$this->db->where("id", $peminjaman_id);
			$hasil = $this->db->update("z_bmn_peminjaman", $data_perpanjang);
            
            if ($hasil) 
            {
                Template::set_message('Perpanjangan berhasil diajukan', 'success');
                Template::redirect($this->module_path.'/manajemen/pesanan/?tabs=proses');
            }
            else
            {
                Template::set_message('Perpanjangan gagal diajukan, silahkan hubungi administrator', 'error');
                Template::redirect($this->module_path.'/manajemen/pesanan');
            }
        }
        // =========================================================================

        Template::render();
    }
	
	public function pengembalian_list()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pengembalian');
		$pegawai_id 		= $this->input->post("pegawai_id");
		$waktu_pengembalian = $this->input->post("waktu_pengembalian");
		
		$result = $this->bmn_model->get_data_pengembalian($pegawai_id, $waktu_pengembalian);
		Template::set('result', $result);
		
		Template::render();
	}
	
	public function pengembalian_image()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pengembalian');
		$pengembalian_id = base64_decode($this->uri->segment(4));
		
		// if ($this->input->post('submit'))
		// {
		// 	$pengembalian_id = $this->input->post('pengembalian_id');
		// 	$return          = $this->image_save();
		// 	if ($return)
		// 	{
		// 		Template::set_message('Foto terakhir berhasil disimpan', 'success');
		// 		Template::redirect($this->module_path.$this->controller_path.'/pengembalian');
		// 	}
		// 	else
		// 	{
		// 		Template::set_message('Foto terakhir gagal disimpan', 'error');
		// 		Template::redirect($this->module_path.$this->controller_path.'/pengembalian');
		// 	}
		// }
		
		Template::set('pengembalian_id', $pengembalian_id);
		Template::set('toolbar_title','Foto Kondisi Terakhir');
		Template::render();
	}
	
	public function pengembalian_image_list($peminjaman_id, $kategori)
	{
		$this->auth->restrict('Ebmn.Transaksi.Pengembalian');
		$result = $this->bmn_pengembalian_gambar_model->get_list($peminjaman_id, $kategori);
		return $result;
	}
	
	public function pemeliharaan_image_list($pemeliharaan_id, $kategori)
	{
		$this->auth->restrict('Ebmn.Transaksi.Pemeliharaan');
		$result = $this->bmn_pemeliharaan_gambar_model->get_list($pemeliharaan_id, $kategori);
		return $result;
	}
	
	public function pengembalian_image_save()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pengembalian');
		$pengembalian_id    = $this->input->post('pengembalian_id');
		$keterangan         = $this->input->post('keterangan');
		$fileStatus         = false;
		$uploaddir          = './uploads/lampiran/ebmn/';
		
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
							"peminjaman_id"   => $pengembalian_id,
							"kategori"        => 'PENGEMBALIAN',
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
			$result['status'] = 'success';
			$result['msg']    = 'Foto terakhir berhasil disimpan.';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Foto terakhir gagal disimpan.';
		}
		die(json_encode($result));
	}
	
	public function pengembalian_image_delete()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pengembalian');
		$id = base64_decode($this->uri->segment(4));
		
		$data = array(
			'deleted'           => '1',
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_bmn_pengembalian_gambar", $data);
		if ($hasil) {
			$this->db->select("*", false);
			$this->db->from("z_bmn_pengembalian_gambar");
			$this->db->where("id", $id);
			$cek_lampiran = $this->db->get()->row();
			if ($cek_lampiran) {
				$dir = './uploads/lampiran/ebmn/' . $cek_lampiran->file_pendukung;
				unlink($dir);
			}
			
			$result['status'] = 'success';
			$result['msg']    = 'Foto terakhir berhasil dihapus.';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Foto terakhir gagal dihapus.';
		}
		die(json_encode($result));
	}
	
	public function pemeliharaan()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pemeliharaan');
		
		$data_peminjam = $this->bmn_model->get_data_peminjam($this->auth->user_id());
		Template::set('data_peminjam', $data_peminjam);
		
		Template::set('toolbar_title','Pemeliharaan / Perbaikan');
		Template::render();
	}
	
	public function pemeliharaan_list()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pemeliharaan');
		$pegawai_id = $this->input->post("pegawai_id");
		
		$data_peminjam = $this->bmn_model->get_data_pengembalian($pegawai_id, 'ALL');
		Template::set('data_peminjam', $data_peminjam);
		
		$result_tik           = $this->bmn_pemeliharaan_model->get_list_aset(1);
		$result_non_tik       = $this->bmn_pemeliharaan_model->get_list_aset(2);
		$result_alat_angkutan = $this->bmn_pemeliharaan_model->get_list_aset(3);
		
		foreach ($result_tik as $row) {
			$data_aset[] = array(
				'id'          => $row->id, 
				'kategori'    => $row->kategori, 
				'kode_barang' => $row->kode_barang, 
				'nama_barang' => $row->nama_barang, 
				'merk'        => $row->merk, 
				'nup'         => $row->nup, 
			);
		}
		
		foreach ($result_non_tik as $row) {
			$data_aset[] = array(
				'id'          => $row->id, 
				'kategori'    => $row->kategori, 
				'kode_barang' => $row->kode_barang, 
				'nama_barang' => $row->nama_barang, 
				'merk'        => $row->merk, 
				'nup'         => $row->nup, 
			);
		}
		
		foreach ($result_alat_angkutan as $row) {
			$data_aset[] = array(
				'id'          => $row->id, 
				'kategori'    => $row->kategori, 
				'kode_barang' => $row->kode_barang, 
				'nama_barang' => $row->nama_barang, 
				'merk'        => $row->merk, 
				'nup'         => $row->nup, 
			);
		}
		
		Template::set('data_aset', $data_aset);
		
		Template::render();
	}
	
	public function pemeliharaan_pengajuan_list()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pemeliharaan');
		$pegawai_id = $this->input->post("pegawai_id");
		
		$data_pengajuan = $this->bmn_model->get_data_pemeliharaan($pegawai_id);
		Template::set('data_pengajuan', $data_pengajuan);
		
		Template::render();
	}
	
	public function pemeliharaan_form()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pemeliharaan');
		$id 	       = base64_decode($this->uri->segment(4));
		$kategori      = base64_decode($this->uri->segment(5));
		$peminjaman_id = base64_decode($this->uri->segment(6));
		
		$detail = Modules::run('ebmn/ebmn/get_aset', $kategori, $id);
		Template::set('detail', $detail);
		
		$detail_gambar = $this->bmn_model->get_aset_image_list($kategori, $id);
		Template::set('detail_gambar', $detail_gambar);
		
		$data_history = $this->bmn_model->get_data_history($kategori, $id);
		Template::set('data_history', $data_history);
		
		$data_peminjam = $this->bmn_model->get_data_peminjam($this->auth->user_id());
		Template::set('data_peminjam', $data_peminjam);
		
		Template::set('id', $id);
		Template::set('kategori', $kategori);
		Template::set('peminjaman_id', $peminjaman_id);
		Template::set('toolbar_title', 'Form Pemeliharaan / Perbaikan');
		Template::render();
	}
	
	public function pemeliharaan_mandiri_save()
	{
		$this->auth->restrict('Ebmn.Transaksi.Pemeliharaan');
		$kode_pengajuan 	 = $this->input->post('kode_pengajuan');
		$status_pengajuan 	 = $this->input->post('status_pengajuan');
		$keterangan_tambahan = $this->input->post('keterangan_tambahan');
		$data = array(
			'pengajuan_status'  => $status_pengajuan, 
			'modified_by'  		=> $this->auth->user_id(), 
			'modified_username' => $this->auth->user_name(), 
			'modified_on' 		=> date('Y-m-d H:i:s', time()), 
		);
		
		if ($status_pengajuan == 9) {
			$data['tanggal_pengambilan'] = date('Y-m-d');
		}
		
		$this->db->where("kode_pengajuan", $kode_pengajuan);
		$hasil = $this->db->update("z_bmn_pemeliharaan", $data);
		if ($hasil) 
		{
			if ($status_pengajuan == 8) {
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan telah dikirim ke Vendor untuk diproses perbaikan / pemeliharaan', $keterangan_tambahan);
			} else if ($status_pengajuan == 9) {
				Modules::run('ebmn/ebmn/update_status_aset', 'PEMELIHARAAN', $kode_pengajuan, 0);
				Modules::run('ebmn/log/save_bmn_log', 'PEMELIHARAAN', 0, 0, $kode_pengajuan, 'Pengajuan telah selesai', $keterangan_tambahan);
			}
			
			$result['status']     = 'success';
			$result['msg']        = 'Pengajuan telah disimpan';
		}
		else 
		{
			$result['status']     = 'error';
			$result['msg']        = 'Pengajuan gagal, silahkan hubungi Administrator';
		}
		die(json_encode($result));
	}
	
	public function get_data_peminjam()
	{
		$pegawai_id = $this->input->post('pegawai_id');
		
		$data = $this->bmn_model->get_data_pegawai($pegawai_id);
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']   = $data;
		}
		else
		{
			$result['status'] = 'error';
			$result['data']   = null;
		}
		die(json_encode($result));
	}
}
