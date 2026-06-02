<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Report_dumas extends Cms_Controller {

	var $module_path = '/tlhp';
	var $controller_path = '/report_dumas';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('dumas_model', null, true);
	}

	public function dashboard() 
	{
		$this->auth->restrict('Tlhp.Report_dumas.Dashboard');

		$this->db->select("b.*", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.users_id", $this->auth->user_id());
		$eselon_user = $this->db->get()->row();
		Template::set('eselon_user', $eselon_user);

		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 6 || $this->auth->role_id() == 4) 
		{
			$satker_id = 'ALL';
			$eselon_id = 'ALL';

			$this->db->select("*", false);
			$this->db->from("z_manajemen_auditee");
			$this->db->where("deleted", 0);
			$this->db->where("esselon", "Eselon 1");
			$this->db->where("id !=", 147);
			$this->db->order_by("kode", "ESC");
			$eselon = $this->db->get()->result();
			Template::set('eselon', $eselon);
		}
		else
		{
			$satker_id = $eselon_user->id;
			$eselon_id = $eselon_user->esselon_id;

			$this->db->select("*", false);
			$this->db->from("z_manajemen_auditee");
			$this->db->where("deleted", 0);
			$this->db->where("esselon", "Eselon 1");
			$this->db->where("id", $eselon_id);
			$this->db->order_by("kode", "ESC");
			$eselon = $this->db->get()->result();
			Template::set('eselon', $eselon);
		}

		if ($this->input->post('cari')) 
		{
			$tahun = $this->input->post('tahun');
			$bulan = $this->input->post('bulan');
		}
		else
		{
			$tahun = date('Y');
			$bulan = date('m');
		}

		Template::set('tahun', $tahun);
		Template::set('bulan', $bulan);
		Template::set('satker_id', $satker_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('toolbar_title','Pengaduan Masyarakat');
		Template::render();
	}

	public function matriks() 
	{
		$this->auth->restrict('Tlhp.Report_dumas.Matriks');

		$this->db->select("b.*", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.users_id", $this->auth->user_id());
		$eselon_user = $this->db->get()->row();
		Template::set('eselon_user', $eselon_user);

		if ($this->input->post('cari')) 
		{
			$tanggal_awal      = $this->input->post('tanggal_awal');
			$tanggal_akhir     = $this->input->post('tanggal_akhir');
			$jenis_aduan_id    = $this->input->post('jenis_aduan_id');
			$kategori_aduan_id = $this->input->post('kategori_aduan_id');
			$status_aduan      = $this->input->post('status_aduan');
			$eselon_id         = $this->input->post('eselon_id');
			$satker_id         = $this->input->post('satker_id');

			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 6 || $this->auth->role_id() == 4) 
			{
				$list_satker['ALL'] = 'Pilih Semua';
				$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
				foreach ($query_satker as $row) {
					$list_satker[$row->id] = $row->nama;
				}
				Template::set('list_satker', $list_satker);
			} 
			else
			{
				if ($eselon_user->esselon_id == $eselon_user->id) 
				{
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
				else
				{
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND id = '$satker_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			}
		}
		else
		{
			$tanggal_awal      = date('Y-m-01');
			$tanggal_akhir     = date('Y-m-t');
			$jenis_aduan_id    = 'ALL';
			$kategori_aduan_id = 'ALL';
			$status_aduan      = 'ALL';

			if ($this->auth->role_id() == 1 || $this->auth->role_id() == 6 || $this->auth->role_id() == 4) 
			{
				$satker_id = 'ALL';
				$eselon_id = 'ALL';

				$list_satker['ALL'] = 'Pilih Semua';
				Template::set('list_satker', $list_satker);
			}
			else
			{
				$satker_id = $eselon_user->id;
				$eselon_id = $eselon_user->esselon_id;

				if ($eselon_id == $satker_id) 
				{
					$satker_id = 'ALL';
					$list_satker['ALL'] = 'Pilih Semua';
					Template::set('list_satker', $list_satker);
				}
			}
		}

		if ($this->auth->role_id() == 1 || $this->auth->role_id() == 6 || $this->auth->role_id() == 4) 
		{
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} 
		else 
		{
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$eselon_id' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);

			if ($eselon_user->esselon_id == $eselon_user->id) 
			{
				$list_satker['ALL'] = 'Pilih Semua';
				$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
				foreach ($query_satker as $row) {
					$list_satker[$row->id] = $row->nama;
				}
				Template::set('list_satker', $list_satker);
			}
			else
			{
				$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND id = '$satker_id' ORDER BY nama")->result();
				foreach ($query_satker as $row) {
					$list_satker[$row->id] = $row->nama;
				}
				Template::set('list_satker', $list_satker);
			}
		}

		$this->db->select("a.*, b.nama as jenis_aduan, c.nama as kategori_aduan, d.nama as satker", false);
		$this->db->from("z_dumas_aduan a");
		$this->db->join("z_parameter_dumas_jenis_aduan b","a.jenis_aduan_id = b.id","LEFT");
		$this->db->join("z_parameter_dumas_kategori_aduan c","a.kategori_aduan_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tanggal_aduan BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
		if ($eselon_id != 'ALL') 
		{
			$this->db->where("a.eselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL') 
		{
			$this->db->where("a.satker_id", $satker_id);
		}
		if ($jenis_aduan_id != "ALL") 
		{
			$this->db->where("a.jenis_aduan_id", $jenis_aduan_id);
		}
		if ($kategori_aduan_id != "ALL") 
		{
			$this->db->where("a.kategori_aduan_id", $kategori_aduan_id);
		}
		if ($status_aduan != "ALL") 
		{
			$this->db->where("a.status_aduan", $status_aduan);
		}
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_jenis['ALL'] = 'Pilih Semua';
		$query_jenis = $this->db->query("SELECT * FROM z_parameter_dumas_jenis_aduan WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis as $row) { $list_jenis[$row->id] = $row->nama; }
		Template::set('list_jenis', $list_jenis);

		$list_kategori['ALL'] = 'Pilih Semua';
		$query_kategori = $this->db->query("SELECT * FROM z_parameter_dumas_kategori_aduan WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_kategori as $row) { $list_kategori[$row->id] = $row->nama; }
		Template::set('list_kategori', $list_kategori);

		$list_status = array(
			'ALL' => 'Pilih Semua', 
			'0'   => 'Belum Ditindaklanjuti', 
			'1'   => 'Dalam Proses', 
			'2'   => 'Selesai', 
		);
		Template::set('list_status', $list_status);

		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('jenis_aduan', $jenis_aduan);
		Template::set('kategori_aduan', $kategori_aduan);
		Template::set('status_aduan', $status_aduan);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title','Matriks Pengaduan Masyarakat');
		Template::render('wide_simwas');
	}

	public function matriks_detail() 
	{
		$this->auth->restrict('Tlhp.Report_dumas.Matriks');
		$tahun             = base64_decode($this->uri->segment(4));
		$bulan             = base64_decode($this->uri->segment(5));
		$eselon_id         = base64_decode($this->uri->segment(6));
		$satker_id         = base64_decode($this->uri->segment(7));
		$jenis_aduan_id    = base64_decode($this->uri->segment(8));
		$kategori_aduan_id = base64_decode($this->uri->segment(9));
		$status_aduan      = base64_decode($this->uri->segment(10));

		$result = $this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $eselon_id, $satker_id, $jenis_aduan_id, $kategori_aduan_id, $status_aduan);
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('bulan', $bulan);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('jenis_aduan_id', $jenis_aduan_id);
		Template::set('kategori_aduan_id', $kategori_aduan_id);
		Template::set('status_aduan', $status_aduan);
		Template::set('toolbar_title','Detail Matriks Pengaduan Masyarakat');
		Template::render();
	}

	public function matriks_add() 
	{
		$this->auth->restrict('Tlhp.Report_dumas.Matriks');

		$list_jenis[''] = 'Pilih Jenis Aduan';
		$query_jenis = $this->db->query("SELECT * FROM z_parameter_dumas_jenis_aduan WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis as $row) { $list_jenis[$row->id] = $row->nama; }
		Template::set('list_jenis', $list_jenis);

		$list_kategori[''] = 'Pilih Kategori Aduan';
		$query_kategori = $this->db->query("SELECT * FROM z_parameter_dumas_kategori_aduan WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_kategori as $row) { $list_kategori[$row->id] = $row->nama; }
		Template::set('list_kategori', $list_kategori);

		$list_status = array(
			''  => 'Pilih Status Aduan', 
			'0' => 'Belum Ditindaklanjuti', 
			'1' => 'Dalam Proses', 
			'2' => 'Selesai', 
		);
		Template::set('list_status', $list_status);

		$this->db->select("b.id as satker_id, b.esselon_id as eselon_id", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.users_id", $this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);

		if ($this->input->post('submit')) 
		{
			$id_aduan          = $this->input->post('id_aduan');
			$eselon_id         = $this->input->post('eselon_id');
			$satker_id         = $this->input->post('satker_id');
			$tanggal_aduan     = $this->input->post('tanggal_aduan');
			$materi_aduan      = $this->input->post('materi_aduan');
			$penyebab_aduan    = $this->input->post('penyebab_aduan');
			$jenis_aduan_id    = $this->input->post('jenis_aduan_id');
			$kategori_aduan_id = $this->input->post('kategori_aduan_id');
			$status_aduan      = $this->input->post('status_aduan');
			$hasil_penanganan  = $this->input->post('hasil_penanganan');
			$tanggapan_pengadu = $this->input->post('tanggapan_pengadu');
			$jumlah_pengaduan  = COUNT($materi_aduan);
			if ($jumlah_pengaduan > 0) 
			{
				for ($i=0; $i < $jumlah_pengaduan; $i++) 
				{ 
					$data[] = array(
						"eselon_id"         => $eselon_id, 
						"satker_id"         => $satker_id, 
						"tanggal_aduan"     => $tanggal_aduan[$i], 
						"materi_aduan"      => $materi_aduan[$i], 
						"penyebab_aduan"    => $penyebab_aduan[$i], 
						"jenis_aduan_id"    => $jenis_aduan_id[$i], 
						"kategori_aduan_id" => $kategori_aduan_id[$i], 
						"status_aduan"      => $status_aduan[$i], 
						"hasil_penanganan"  => $hasil_penanganan[$i], 
						"tanggapan_pengadu" => $tanggapan_pengadu[$i], 
						"created_by"        => $this->auth->user_id(),
						"created_username"  => $this->auth->user_name(),
						"created_on"        => date('Y-m-d H:i:s', time()),
					);
				}
				$hasil = $this->dumas_model->insert_batch($data);
				if ($hasil) 
				{
					Template::set_message('Berhasil Menambahkan Pengaduan Masyarakat', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/matriks');
				}
				else
				{
					Template::set_message('Gagal Menambahkan Pengaduan Masyarakat', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/matriks');
				}
			}
			else
			{
				Template::set_message('Gagal Menambahkan Pengaduan Masyarakat', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/matriks');
			}
		}

		Template::set('toolbar_title','Manage Matriks Pengaduan Masyarakat');
		Template::render('wide_simwas');
	}

	public function matriks_single_add() 
	{
		$this->auth->restrict('Tlhp.Report_dumas.Matriks');
		$id = base64_decode($this->uri->segment(4));

		$list_jenis[''] = 'Pilih Jenis Aduan';
		$query_jenis = $this->db->query("SELECT * FROM z_parameter_dumas_jenis_aduan WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis as $row) { $list_jenis[$row->id] = $row->nama; }
		Template::set('list_jenis', $list_jenis);

		$list_kategori[''] = 'Pilih Kategori Aduan';
		$query_kategori = $this->db->query("SELECT * FROM z_parameter_dumas_kategori_aduan WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_kategori as $row) { $list_kategori[$row->id] = $row->nama; }
		Template::set('list_kategori', $list_kategori);

		$list_status = array(
			''  => 'Pilih Status Aduan', 
			'0' => 'Belum Ditindaklanjuti', 
			'1' => 'Dalam Proses', 
			'2' => 'Selesai', 
		);
		Template::set('list_status', $list_status);

		$this->db->select("b.id as satker_id, b.esselon_id as eselon_id", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.users_id", $this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);

		$this->db->select("*", false);
		$this->db->from("z_dumas_aduan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) 
		{
			$id_aduan          = $this->input->post('id_aduan');
			$eselon_id         = $this->input->post('eselon_id');
			$satker_id         = $this->input->post('satker_id');
			$tanggal_aduan     = $this->input->post('tanggal_aduan');
			$materi_aduan      = $this->input->post('materi_aduan');
			$penyebab_aduan    = $this->input->post('penyebab_aduan');
			$jenis_aduan_id    = $this->input->post('jenis_aduan_id');
			$kategori_aduan_id = $this->input->post('kategori_aduan_id');
			$status_aduan      = $this->input->post('status_aduan');
			$hasil_penanganan  = $this->input->post('hasil_penanganan');
			$tanggapan_pengadu = $this->input->post('tanggapan_pengadu');

			$data = array(
				"eselon_id"         => $eselon_id, 
				"satker_id"         => $satker_id, 
				"tanggal_aduan"     => $tanggal_aduan, 
				"materi_aduan"      => $materi_aduan, 
				"penyebab_aduan"    => $penyebab_aduan, 
				"jenis_aduan_id"    => $jenis_aduan_id, 
				"kategori_aduan_id" => $kategori_aduan_id, 
				"status_aduan"      => $status_aduan, 
				"hasil_penanganan"  => $hasil_penanganan, 
				"tanggapan_pengadu" => $tanggapan_pengadu, 
			);

			if ($id_aduan != '') 
			{
				$data['modified_by'] = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on'] = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id_aduan);
				$hasil = $this->db->update("z_dumas_aduan", $data);
				if ($hasil) 
				{
					Template::set_message('Berhasil Merubah Pengaduan Masyarakat', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/matriks');
				}
				else
				{
					Template::set_message('Gagal Merubah Pengaduan Masyarakat', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/matriks');
				}
			}
			else
			{
				$data['created_by'] = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on'] = date('Y-m-d H:i:s', time());
				$hasil = $this->dumas_model->insert($data);
				if ($hasil) 
				{
					Template::set_message('Berhasil Menambahkan Pengaduan Masyarakat', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/matriks');
				}
				else
				{
					Template::set_message('Gagal Menambahkan Pengaduan Masyarakat', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/matriks');
				}
			}
		}

		Template::set('toolbar_title','Manage Matriks Pengaduan Masyarakat');
		Template::render();
	}

	public function matriks_delete() 
	{
		$this->auth->restrict('Tlhp.Report_dumas.Matriks');
		$id = base64_decode($this->uri->segment(4));

		$data['deleted']      	   = 1;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_dumas_aduan", $data);
		if ($hasil) {
			Template::set_message('Berhasil Menghapus Pengaduan Masyarakat', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/matriks');
		}
		else
		{
			Template::set_message('Gagal Menghapus Pengaduan Masyarakat', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/matriks');
		}
	}
}