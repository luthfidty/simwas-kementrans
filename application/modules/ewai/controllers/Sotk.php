<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Sotk extends Cms_Controller {

	var $module_path = '/ewai';
	var $controller_path = '/sotk';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('users_model', null, true);
		$this->load->model('users_pengajuan_model', null, true);
		$this->load->model('manajemen_auditor_model', null, true);
		$this->load->model('manajemen_auditor_eksternal_model', null, true);
		$this->load->model('manajemen_auditee_model', null, true);
		$this->load->model('wai_struktur_organisasi_model', null, true);
		$this->load->model('wai_struktur_organisasi_lampiran_model', null, true);
		$this->load->model('wai_ak_model', null, true);
		$this->load->model('wai_ak_detail_model', null, true);
		$this->load->model('wai_ak_kenaikan_model', null, true);
		$this->load->model('wai_ak_forecasting_model', null, true);
		$this->load->model('wai_peta_jabatan_model', null, true);
		$this->load->model('wai_kp_reguler_model', null, true);
	}

	public function struktur_organisasi()
	{
		$this->auth->restrict('Ewai.Sotk.Struktur_organisasi');
		$this->db->select("a.*, b.nama as nama_pegawai, b.foto as foto, c.id as id_parent, c.level_struktur as id_parent_level_struktur, d.nama as parent_nama_pegawai, d.tugas as parent_tugas", false);
		$this->db->from("z_wai_struktur_organisasi a");
		$this->db->join("z_manajemen_auditor b", "a.id_pegawai = b.id", "LEFT");
		$this->db->join("z_wai_struktur_organisasi c", "a.parent_level_struktur = c.id", "LEFT");
		$this->db->join("z_manajemen_auditor d", "c.id_pegawai = d.id", "LEFT");
		$this->db->where("a.active", 1);
		$this->db->order_by("a.level_struktur", "ASC");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('result_count', count($result));
		Template::set('toolbar_title','Data Struktur Organisasi');
		Template::render('materialize');
	}

	public function struktur_organisasi_list()
	{
		$this->auth->restrict('Ewai.Sotk.Struktur_organisasi');
		$id = $this->input->post('id');

		$this->db->select("*", false);
		$this->db->from("z_wai_struktur_organisasi_lampiran");
		$this->db->where("deleted", 0);
		$this->db->order_by("urutan");
		$result = $this->db->get()->result();
		Template::set('result',$result);

		if ($id == null) {
			$id = $result[0]->id;
		}
		
		Template::set('id', $id);
		Template::set('toolbar_title','Data Struktur Organisasi');
		Template::render('materialize');
	}

	public function struktur_organisasi_detail()
	{
		$this->auth->restrict('Ewai.Sotk.Struktur_organisasi');
		$id = $this->input->post('id');

		$this->db->select("*", false);
		$this->db->from("z_wai_struktur_organisasi_lampiran");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		
		Template::set('toolbar_title', $detail->nama);
		Template::render('materialize');
	}
	
	public function struktur_organisasi_manage()
	{
		$this->auth->restrict('Ewai.Sotk.Struktur_organisasi');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_wai_struktur_organisasi_lampiran");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();

		Template::set('id', $id);
		Template::set('detail', $detail);
		Template::set('toolbar_title','Kelola Struktur Organisasi');
		Template::render();
	}

	public function struktur_organisasi_table()
	{
		$this->auth->restrict('Ewai.Sotk.Struktur_organisasi');
		$this->db->select("a.*, b.nama as nama_pegawai, b.foto as foto, c.id as id_parent, c.level_struktur as id_parent_level_struktur, d.nama as parent_nama_pegawai, d.tugas as parent_tugas", false);
		$this->db->from("z_wai_struktur_organisasi a");
		$this->db->join("z_manajemen_auditor b", "a.id_pegawai = b.id", "LEFT");
		$this->db->join("z_wai_struktur_organisasi c", "a.parent_level_struktur = c.id", "LEFT");
		$this->db->join("z_manajemen_auditor d", "c.id_pegawai = d.id", "LEFT");
		$this->db->where("a.active", 1);
		$this->db->order_by("a.level_struktur", "ASC");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('result_count', count($result));
		Template::set('toolbar_title','Data Struktur Organisasi');
		Template::render('materialize');
	}

	public function statistik_pegawai()
	{
		$this->auth->restrict('Ewai.Sotk.Statistik_pegawai');
		Template::set('toolbar_title','Data Statistik Pegawai');
		Template::render('materialize');
	}

	private function apply_status_pegawai_filter($kategori)
	{
	if ($kategori == 'ASN') {
		$this->db->where_in("status_pegawai", array('PNS', 'PPPK', 'CPNS'));
	} elseif ($kategori == 'Non-ASN') {
		$this->db->where_not_in("status_pegawai", array('PNS', 'PPPK', 'CPNS'));
	}
	}

	public function get_statistik_by_status_pegawai()
	{
		$this->auth->restrict('Ewai.Sotk.Statistik_pegawai');
		$kategori = $this->input->post('kategori'); 
		
		$this->db->select("status_pegawai, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->where("deleted", 0);
		
		$this->apply_status_pegawai_filter($kategori);
		
		$this->db->order_by("status_pegawai", "ASC");
		$this->db->group_by("status_pegawai");
		$result = $this->db->get()->result();
		
		$response = array(
			'status' => 'success',
			'kategori' => $kategori,
			'data' => $result,
			'total' => count($result)
		);
		
		die(json_encode($response));
	}

	public function statistik_pegawai_pendidikan()
	{
		$this->auth->restrict('Ewai.Sotk.Statistik_pegawai');
		$kategori = $this->input->get('kategori', true);
		
		$this->db->select("pendidikan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->where("deleted", 0);
		
		$this->apply_status_pegawai_filter($kategori);
		
		$this->db->order_by("pendidikan","ASC");
		$this->db->group_by("pendidikan");
		$result = $this->db->get()->result();

		Template::set('result', $result);
		Template::set('toolbar_title','Data Statistik Pegawai Pendidikan');
		Template::render('materialize');
	}

	public function statistik_pegawai_jabatan()
	{
		$this->auth->restrict('Ewai.Sotk.Statistik_pegawai');
		$kategori = $this->input->get('kategori', true);
		
		$this->db->select("jabatan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->where("deleted", 0);
		
		$this->apply_status_pegawai_filter($kategori);
		
		$this->db->order_by("ttd_st","DESC");
		$this->db->order_by("jabatan","ASC");
		$this->db->group_by("jabatan");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Data Statistik Pegawai Jabatan');
		Template::set_view('sotk/statistik_pegawai_jabatan');
		Template::render();
	}

	public function statistik_pegawai_golongan()
	{
		$this->auth->restrict('Ewai.Sotk.Statistik_pegawai');
		$kategori = $this->input->get('kategori', true);
		
		$this->db->select("golongan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->where("deleted", 0);
		
		$this->apply_status_pegawai_filter($kategori);
		
		$this->db->order_by("golongan","DESC");
		$this->db->group_by("golongan");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Data Statistik Pegawai Golongan');
		Template::set_view('sotk/statistik_pegawai_golongan');
		Template::render();
	}

	public function statistik_pegawai_jenis_kelamin()
	{
		$this->auth->restrict('Ewai.Sotk.Statistik_pegawai');
		$kategori = $this->input->get('kategori', true);
		
		$this->db->select("jenis_kelamin, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->where("deleted", 0);
		
		$this->apply_status_pegawai_filter($kategori);
		
		$this->db->order_by("jenis_kelamin","ASC");
		$this->db->group_by("jenis_kelamin");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Data Statistik Pegawai Jenis Kelamin');
		Template::set_view('sotk/statistik_pegawai_jenis_kelamin');
		Template::render();
	}

	public function statistik_pegawai_kelas_jabatan()
	{
		$this->auth->restrict('Ewai.Sotk.Statistik_pegawai');
		$kategori = $this->input->get('kategori', true);
		
		$this->db->select("kelas_jabatan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->where("deleted", 0);
		
		$this->apply_status_pegawai_filter($kategori);
		
		$this->db->order_by("kelas_jabatan","DESC");
		$this->db->group_by("kelas_jabatan");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Data Statistik Pegawai Kelas Jabatan');
		Template::set_view('sotk/statistik_pegawai_kelas_jabatan');
		Template::render();
	}
	
	public function statistik_pegawai_kelas_jurusan()
	{
		$this->auth->restrict('Ewai.Sotk.Statistik_pegawai');
		$kategori = $this->input->get('kategori', true);
		
		$this->db->select("jurusan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->where("deleted", 0);
		
		$this->apply_status_pegawai_filter($kategori);
		
		$this->db->order_by("jurusan","DESC");
		$this->db->group_by("jurusan");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Data Statistik Pegawai Jurusan');
		Template::set_view('sotk/statistik_pegawai_kelas_jurusan');
		Template::render();
	}

	public function statistik_pegawai_jabatan_struktural()
	{
		$this->auth->restrict('Ewai.Sotk.Statistik_pegawai');
		$status_filter = $this->input->get('kategori', true);
		
		$this->db->select("kelas_jabatan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->where("deleted", 0);
		
		$this->apply_status_pegawai_filter($status_filter);
		
		$this->db->order_by("kelas_jabatan","ASC");
		$this->db->group_by("kelas_jabatan");
		$result = $this->db->get()->result();
		
		$kategori = array(
			'ESELON I' => 0,
			'ESELON II' => 0,
			'ESELON III' => 0,
			'ESELON IV' => 0,
			'Jabatan Fungsional Auditor' => 0,
			'Jabatan Fungsional Lainnya' => 0,
			'Jabatan Pelaksana' => 0
		);
		
		if ($result) {
			foreach ($result as $row) {
				$kj = trim($row->kelas_jabatan);
				$jumlah = $row->jumlah;
				
				if (preg_match('/\bES\s*IV\b/i', $kj)) {
					$kategori['ESELON IV'] += $jumlah;
				} elseif (preg_match('/\bES\s*III\b/i', $kj)) {
					$kategori['ESELON III'] += $jumlah;
				} elseif (preg_match('/\bES\s*II\b/i', $kj)) {
					$kategori['ESELON II'] += $jumlah;
				} elseif (preg_match('/\bES\s*I(\b|$)/i', $kj) || preg_match('/\bES\s*I\.A\b/i', $kj)) {
					$kategori['ESELON I'] += $jumlah;
				} elseif (preg_match('/\bFUNGSIONAL\s+AUDITOR\b/i', $kj) || preg_match('/\bAUDITOR\b/i', $kj) || strtoupper($kj) === 'A') {
					$kategori['Jabatan Fungsional Auditor'] += $jumlah;
				} elseif (preg_match('/\bJF\s*L\b/i', $kj) || (preg_match('/\bFUNGSIONAL\b/i', $kj) && !preg_match('/\bAUDITOR\b/i', $kj))) {
					$kategori['Jabatan Fungsional Lainnya'] += $jumlah;
				} elseif (preg_match('/\bPELAKSANA\b/i', $kj)) {
					$kategori['Jabatan Pelaksana'] += $jumlah;
				} else {
					$kategori['Jabatan Pelaksana'] += $jumlah;
				}
			}
		}
		
		Template::set('kategori', $kategori);
		Template::set('toolbar_title','Data Statistik Pegawai Jabatan');
		Template::set_view('sotk/statistik_pegawai_jabatan_kategori');
		Template::render();
	}

	public function struktur_organisasi_chart()
	{
		$this->auth->restrict('Ewai.Sotk.Statistik_pegawai');
		$this->db->select("a.*, b.nama as nama_pegawai, b.foto as foto, c.id as id_parent, c.level_struktur as id_parent_level_struktur, d.nama as parent_nama_pegawai, d.tugas as parent_tugas", false);
		$this->db->from("z_wai_struktur_organisasi a");
		$this->db->join("z_manajemen_auditor b", "a.id_pegawai = b.id", "LEFT");
		$this->db->join("z_wai_struktur_organisasi c", "a.parent_level_struktur = c.id", "LEFT");
		$this->db->join("z_manajemen_auditor d", "c.id_pegawai = d.id", "LEFT");
		$this->db->where("a.active", 1);
		$this->db->order_by("a.level_struktur", "ASC");
		$result = $this->db->get()->result();
		Template::set('result',$result);

		$tree = [];
		foreach ($result as $row) {
			if ($row->parent_level_struktur === null) {

				$url 		= $row->foto;
				$old_url 	= "https://simwas.xxx.go.id/";

				$new_url	= str_replace($old_url, base_url(), $row->foto);                         


				if (filter_var($new_url, FILTER_VALIDATE_URL)) {
					$path = str_replace(base_url(), FCPATH, $new_url); 
				} else {
					$path = FCPATH . 'uploads/profile/' . $new_url;
				}

				if (file_exists($path) && !empty($new_url)) {
					$foto = $new_url;
				} else {
					$foto = base_url('assets/simwas-assets/dist/img/user_blank.png');
				}

				$tree[] = [
					'nama' 	=> $row->nama_pegawai,
					'tugas' => !empty($row->tugas) ? $row->tugas : '-',
					'tim' 	=> $row->tim,
					'foto' 	=> $foto,
					'id'	=> $row->id,
					'id_parent' => $row->parent_level_struktur,
					'children' => []
				];
			}
		}
		
		function addChildren(&$parent, $row) {
			foreach ($parent['children'] as &$child) {
				if ($child['id'] === $row->id_parent) {

					$url 		= $row->foto;
					$old_url 	= "https://simwas.xxx.go.id/";

					$new_url	= str_replace($old_url, base_url(), $row->foto);                         


					if (filter_var($new_url, FILTER_VALIDATE_URL)) {
						$path = str_replace(base_url(), FCPATH, $new_url); 
					} else {
						$path = FCPATH . 'uploads/profile/' . $new_url;
					}

					if (file_exists($path) && !empty($new_url)) {
						$foto = $new_url;
					} else {
						$foto = base_url('assets/simwas-assets/dist/img/user_blank.png');
					}

					$child['children'][] = [
						'nama' 	=> $row->nama_pegawai,
						'tugas' => !empty($row->tugas) ? $row->tugas : '-',
						'tim' 	=> $row->tim,
						'foto' 	=> $foto,
						'id'	=> $row->id,
						'id_parent' => $row->id_parent_level_struktur,
						'children' => []
					];
					return true;
				} else {
					if (addChildren($child, $row)) {
						return true;
					}
				}
			}
			return false;
		}
		
		foreach ($result as $row) {
			if ($row->parent_level_struktur !== null) {
				foreach ($tree as &$parent) {
					if ($parent['id'] === $row->id_parent) {

						$url 		= $row->foto;
						$old_url 	= "https://simwas.xxx.go.id/";

						$new_url	= str_replace($old_url, base_url(), $row->foto);                         


						if (filter_var($new_url, FILTER_VALIDATE_URL)) {
							$path = str_replace(base_url(), FCPATH, $new_url); 
						} else {
							$path = FCPATH . 'uploads/profile/' . $new_url;
						}

						if (file_exists($path) && !empty($new_url)) {
							$foto = $new_url;
						} else {
							$foto = base_url('assets/simwas-assets/dist/img/user_blank.png');
						}

						$parent['children'][] = [
							'nama' 	=> $row->nama_pegawai,
							'tugas' => !empty($row->tugas) ? $row->tugas : '-',
							'tim' 	=> $row->tim,
							'foto' 	=> $foto,
							'id'	=> $row->id,
							'id_parent' => $row->id_parent_level_struktur,
							'children' => []
						];
						break;
					}
				}
			}
		}
		
		foreach ($result as $row) {
			if ($row->parent_level_struktur !== null) {
				foreach ($tree as &$parent) {
					if (addChildren($parent, $row)) {
						break;
					}
				}
			}
		}

		Template::set('tree', $tree);
		Template::render();
	}

	public function struktur_organisasi_add()
	{
		$this->auth->restrict('Ewai.Sotk.Struktur_organisasi');
		$id_struktur_organisasi = base64_decode($this->uri->segment(4));
		if ($id_struktur_organisasi != 'undefined')
		{
			$this->db->select("*", false);
			$this->db->from("z_wai_struktur_organisasi");
			$this->db->where("id", $id_struktur_organisasi);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);
			Template::set('toolbar_title','Ubah Struktur Organisasi');
		}
		else
		{
			Template::set('toolbar_title','Tambah Struktur Organisasi');
		}

		$list_pegawai['0'] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 and active = 1 and internal = 1 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		$list_struktur_organisasi['0'] = 'Pilih Parent';
		$query_struktur_organisasi = $this->db->query("SELECT a.*, b.nama as nama_pegawai, b.tugas as tugas FROM z_wai_struktur_organisasi a join z_manajemen_auditor b on a.id_pegawai = b.id WHERE a.active = 1 ORDER BY a.level_struktur")->result();
		foreach ($query_struktur_organisasi as $row) { $list_struktur_organisasi[$row->id] = $row->level_struktur.' - '.$row->nama_pegawai.' - '.$row->tim; }
		Template::set('list_struktur_organisasi', $list_struktur_organisasi);

		Template::render();
	}

	public function struktur_organisasi_save()
	{
		$this->auth->restrict('Ewai.Sotk.Struktur_organisasi');
		$id						= $this->input->post('id');
		$level_struktur			= $this->input->post('level_struktur');
		$tim					= $this->input->post('tim');
		$id_pegawai				= $this->input->post('id_pegawai');
		$tugas					= $this->input->post('tugas');
		$parent_level_struktur	= $this->input->post('parent_level_struktur');

		if($parent_level_struktur == 0){
			$parent = null;
		}else{
			$parent = $parent_level_struktur;
		}

		$data = array(
			"level_struktur"		=> $level_struktur,
			"id_pegawai"            => $id_pegawai,
			"tugas"					=> $tugas,
			"parent_level_struktur"	=> $parent,
			"tim"					=> $tim
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_wai_struktur_organisasi", $data);
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Struktur Organisasi berhasil diubah';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Struktur Organisasi gagal diubah';
			}
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->wai_struktur_organisasi_model->insert($data);
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Struktur Organisasi berhasil ditambahkan';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Struktur Organisasi gagal ditambahkan';
			}
		}

		die(json_encode($result));
	}

	public function struktur_organisasi_save2()
	{
		$this->auth->restrict('Ewai.Sotk.Struktur_organisasi');
		$id     = $this->input->post('id');
		$nama   = $this->input->post('nama');
		$urutan = $this->input->post('urutan');

		$uploaddir = './uploads/lampiran/ewai/';
		$config = array(
			'upload_path'   => $uploaddir,
			'allowed_types' => 'jpeg|jpg|png',
			'remove_spaces' => FALSE,
			'overwrite'     => TRUE,
		);
		$this->load->library('upload', $config);
		$files = array();
		foreach ($_FILES['files']['error'] as $key => $error) {
			if ($error == UPLOAD_ERR_OK) {
				$_FILES['files[]']['name']       = $_FILES['files']['name'][$key];
				$_FILES['files[]']['type']       = $_FILES['files']['type'][$key];
				$_FILES['files[]']['tmp_name']   = $_FILES['files']['tmp_name'][$key];
				$_FILES['files[]']['error']      = $_FILES['files']['error'][$key];
				$_FILES['files[]']['size']       = $_FILES['files']['size'][$key];
				$nama_file  = time() . '_' . $_FILES['files']["name"][$key];
				$size_file  = $_FILES['files']['size'][$key];
				$ext_file 	= pathinfo($nama_file, PATHINFO_EXTENSION);
				$files[] = $nama_file;
				$config['file_name']  = $nama_file;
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
						$file_pendukung = $upload['file_name'];
					}
				}
			}
		}

		$data = array(
			"nama"   => $nama,
			"urutan" => $urutan,
		);

		if ($id != '') {
			if ($file_pendukung != 0) {
				$data['file_pendukung'] = $file_pendukung;
			}

			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_wai_struktur_organisasi_lampiran", $data);
			if ($hasil) {
				$result['id']	  = $id;
				$result['status'] = 'success';
				$result['msg']    = 'Struktur Organisasi berhasil diubah';
			} else {
				$result['id']	  = $id;
				$result['status'] = 'error';
				$result['msg']    = 'Struktur Organisasi gagal diubah';
			}
		} else {
			$data['file_pendukung']   = $file_pendukung;
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->wai_struktur_organisasi_lampiran_model->insert($data);
			if ($hasil) {
				$result['id']	  = $hasil;
				$result['status'] = 'success';
				$result['msg']    = 'Struktur Organisasi berhasil ditambahkan';
			} else {
				$result['id']	  = null;
				$result['status'] = 'error';
				$result['msg']    = 'Struktur Organisasi gagal ditambahkan';
			}
		}

		die(json_encode($result));
	}

	public function struktur_organisasi_delete2()
	{
		$this->auth->restrict('Ewai.Sotk.Struktur_organisasi');
		$id = $this->input->post('id');

		$data['deleted']       	   = 1;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_wai_struktur_organisasi_lampiran", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Struktur Organisasi berhasil diubah';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Struktur Organisasi gagal diubah';
		}

		die(json_encode($result));
	}

	public function struktur_organisasi_delete()
	{
		$this->auth->restrict('Ewai.Sotk.Struktur_organisasi');
		$id = base64_decode($this->uri->segment(4));
		$data['active']				= 0;
		$data['modified_by']		= $this->auth->user_id();
		$data['modified_username']	= $this->auth->user_name();
		$data['modified_on']		= date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_wai_struktur_organisasi", $data);
		// if($hasil)
		// {
		// 	Template::set_message('Berhasil Menghapus Data Struktur Organisasi', 'success');
		// 	Template::redirect($this->module_path.$this->controller_path.'/struktur_organisasi');
		// }
		// else
		// {
		// 	Template::set_message('Gagal Menghapus Data Struktur Organisasi', 'error');
		// 	Template::redirect($this->module_path.$this->controller_path.'/struktur_organisasi');
		// }
		if ($hasil) {
			echo json_encode([
				'status' => 'success',
				'msg' => 'Berhasil Menghapus Data Struktur Organisasi'
			]);
		} else {
			echo json_encode([
				'status' => 'error',
				'msg' => 'Gagal Menghapus Data Struktur Organisasi'
			]);
		}
	}

	public function peta_jabatan()
	{
		$this->auth->restrict('Ewai.Sotk.Peta_jabatan');

		$query_pelaksana = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id != 2 ORDER BY kode")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->id] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

        $list_tahun = array(
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
		);
		Template::set('list_tahun', $list_tahun);

		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$this->db->where("deleted",0);
		$pegawai = $this->db->get()->row();
		Template::set('pegawai', $pegawai);

        Template::set('tahun', date('Y'));
		Template::set('toolbar_title','Peta Jabatan');
		Template::render('materialize');
	}
	
	public function peta_jabatan_list()
	{
		$this->auth->restrict('Ewai.Sotk.Peta_jabatan');
        $tahun     = $this->input->post('tahun');
		$satker_id = $this->input->post('satker_id');

		$result = $this->wai_peta_jabatan_model->get_list($tahun, $satker_id);
        Template::set('result', $result);

		$satker = $this->wai_peta_jabatan_model->get_satker($satker_id);
        Template::set('satker', $satker);

        Template::set('tahun', $tahun);
        Template::set('satker_id', $satker_id);
		Template::render();
    }

	public function peta_jabatan_form()
	{
		$this->auth->restrict('Ewai.Sotk.Peta_jabatan');
		$tahun     = $this->input->post('tahun');
		$satker_id = $this->input->post('satker_id');
		$id        = $this->input->post('id');

		$detail = $this->wai_peta_jabatan_model->get_detail($id);
		Template::set('detail', $detail);

        $list_jabatan[''] = 'Pilih Jabatan';
        $query_jabatan = $this->db->query("SELECT * FROM z_wai_master_jabatan WHERE deleted = 0")->result();
        foreach ($query_jabatan as $row) { $list_jabatan[$row->id] = $row->nama; }
		Template::set('list_jabatan', $list_jabatan);

        $list_tahun = array(
			'' => 'Pilih Tahun', 
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years')),
		);
		Template::set('list_tahun', $list_tahun);

        if ($detail) { $tahun = $detail->tahun; }

		Template::set('tahun', $tahun);
		Template::set('satker_id', $satker_id);
		Template::set('id', $id);
		Template::set('toolbar_title', 'Form Peta Jabatan');
		Template::render();
	}

	public function peta_jabatan_save()
    {
		$this->auth->restrict('Ewai.Sotk.Peta_jabatan');
		$id                 = $this->input->post('id');
		$tahun              = $this->input->post('tahun');
		$satker_id          = $this->input->post('satker_id');
		$jabatan_id         = $this->input->post('jabatan_id');
		$abk                = $this->input->post('abk');
		$bezetting          = $this->input->post('bezetting');
		$pns                = $this->input->post('pns');
		$cpns               = $this->input->post('cpns');
		$pppk               = $this->input->post('pppk');
		$peruntukan_formasi = $this->input->post('peruntukan_formasi');
		$keterangan_pegawai = $this->input->post('keterangan_pegawai');
        $jabatan            = $this->wai_peta_jabatan_model->get_jabatan_master($jabatan_id);
        $data = array(
            'tahun'              => $tahun, 
            'satker_id'          => $satker_id, 
            'jabatan_id'         => $jabatan->id, 
            'jabatan_nama'       => $jabatan->nama, 
            'abk'                => $abk, 
            'bezetting'          => $bezetting, 
            'pns'                => $pns, 
            'cpns'               => $cpns, 
            'pppk'               => $pppk, 
            'peruntukan_formasi' => $peruntukan_formasi, 
            'keterangan_pegawai' => $keterangan_pegawai, 
        );

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_peta_jabatan", $data);
        } else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->wai_peta_jabatan_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data peta jabatan berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data peta jabatan gagal disimpan';
        }

        die(json_encode($result));
    }

	public function peta_jabatan_delete()
    {
        $this->auth->restrict('Ewai.Sotk.Peta_jabatan');
		$id  = $this->input->post('id');
		$cek = $this->wai_peta_jabatan_model->get_detail($id);
        if ($cek) {
            $data['deleted']           = 1;
            $data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_wai_peta_jabatan", $data);
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Data jabatan berhasil dihapus';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Data jabatan gagal dihapus';
            }
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data jabatan tidak tersedia atau sudah dihapus';
        }

        die(json_encode($result));
    }

	public function peta_jabatan_rekap()
	{
		$this->auth->restrict('Ewai.Sotk.Peta_jabatan');
        $tahun     = $this->input->post('tahun');

		$result = $this->wai_peta_jabatan_model->get_list_group($tahun);
        Template::set('result', $result);

		$list_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id != 2 ORDER BY kode")->result();
        Template::set('list_satker', $list_satker);

        Template::set('tahun', $tahun);
		Template::render();
    }

	
}
