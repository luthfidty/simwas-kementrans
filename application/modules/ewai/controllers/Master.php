<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Master extends Cms_Controller {

	var $module_path = '/ewai';
	var $controller_path = '/master';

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
	}

	public function satker()
	{
		$this->auth->restrict('Ewai.Master.Satker');
		$this->db->select("a.*, b.kode as unit_kerja, c.nama as inspektorat", false);
		$this->db->from("z_manajemen_auditee a");
		$this->db->join("z_manajemen_auditee b","a.esselon_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat c","a.inspektorat_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.nama","ASC");
		$result = $this->db->get()->result();
		Template::set('result',$result);

		$list_unit_kerja['ALL'] = 'Pilih Semua Unit Kerja';
		$unit_kerja = $this->manajemen_auditee_model->get_unit_kerja();
		foreach ($unit_kerja as $row) { $list_unit_kerja[$row->id] = $row->kode; }
		Template::set('list_unit_kerja',$list_unit_kerja);

		Template::set('toolbar_title','Daftar Satuan Kerja');
		Template::render('materialize');
	}

	public function satker_list()
	{
		$this->auth->restrict('Ewai.Master.Satker');
		$eselon_id = $this->input->post('eselon_id');
		$active    = $this->input->post('active');

		$result = $this->manajemen_auditee_model->get_list($eselon_id, $active);
		Template::set('result',$result);

		Template::set('eselon_id',$eselon_id);
		Template::set('active',$active);
		Template::render();
	}

	public function satker_manage()
	{
		$this->auth->restrict('Ewai.Master.Satker');
		$id = $this->input->post('id');

		$detail = $this->manajemen_auditee_model->get_detail($id);
		Template::set('detail', $detail);

		$list_eselon['0'] = 'Pilih Unit Eselon I';
		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE esselon = 'Eselon 1' AND deleted = 0 ORDER BY nama")->result();
		foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->nama; }
		Template::set('list_eselon', $list_eselon);

		$list_inspektorat[''] = 'Pilih Inspektorat';
		$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE id IN('3','4','5','6') AND deleted = 0 ORDER BY nama")->result();
		foreach ($query_inspektorat as $row) { $list_inspektorat[$row->id] = $row->nama; }
		Template::set('list_inspektorat', $list_inspektorat);

		$list_referensi['0'] = 'Pilih Referensi Satker';
		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE active = '1' AND deleted = 0 ORDER BY nama")->result();
		foreach ($query_eselon as $row) { $list_referensi[$row->id] = $row->nama; }
		Template::set('list_referensi', $list_referensi);

		$list_eselon_param = array(
			'' => 'Pilih Eselon',
			'Eselon 1' => 'Eselon 1',
			'Eselon 2' => 'Eselon 2',
			'Eselon 3' => 'Eselon 3',
			'Eselon 4' => 'Eselon 4',
		);
		Template::set('list_eselon_param', $list_eselon_param);

		$list_lokasi_param = array(
			'' => 'Pilih Lokasi',
			'KP' => 'Kantor Pusat',
			'KD' => 'Kantor Daerah',
		);
		Template::set('list_lokasi_param', $list_lokasi_param);

		Template::set('id', $id);
		Template::set('toolbar_title','Manage Satuan Kerja');
		Template::render();
	}

	public function peserta_luar()
	{
		$this->auth->restrict('Ewai.Master.Peserta_luar');
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor_eksternal");
		$this->db->where("deleted", 0);
		$this->db->order_by("nama");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Peserta Luar');
		Template::render('materialize');
	}

	public function peserta_luar_table()
	{
		$this->auth->restrict('Ewai.Master.Peserta_luar');
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor_eksternal");
		$this->db->where("deleted", 0);
		$this->db->order_by("nama");
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Peserta Luar');
		Template::render('materialize');
	}

	public function peserta_luar_add()
	{
		$this->auth->restrict('Ewai.Master.Peserta_luar');
		$id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor_eksternal");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		// if ($this->input->post('submit')) {
		// 	$this->peserta_luar_save();
		// }

		$list_bank['0'] = 'Pilih Bank';
		$query_bank = $this->db->query("SELECT * FROM z_parameter_bank WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_bank as $row) { $list_bank[$row->id] = $row->kode.' - '.$row->nama; }
		Template::set('list_bank', $list_bank);

		Template::set('id', $id);
		Template::set('toolbar_title','Manage Data Peserta Luar');
		Template::render();
	}

	public function peserta_luar_save()
	{
		$this->auth->restrict('Ewai.Master.Peserta_luar');
		$id                 = $this->input->post('id');
		$nip                = $this->input->post('nip');
		$nama               = $this->input->post('nama');
		$jabatan            = $this->input->post('jabatan');
		$pangkat_golongan   = $this->input->post('pangkat_golongan');
		$instansi           = $this->input->post('instansi');
		$unit_kerja         = $this->input->post('unit_kerja');
		$npwp               = $this->input->post('npwp');
		$bank_id            = $this->input->post('bank_id');
		$rekening_no        = $this->input->post('rekening_no');
		$rekening_nama      = $this->input->post('rekening_nama');
		$telepon_no         = $this->input->post('telepon_no');
		$email              = $this->input->post('email');

		$data = array(
			"nip"            	=> trim($nip),
			"nama"           	=> trim($nama),
			"jabatan"      		=> $jabatan,
			"pangkat_golongan"  => $pangkat_golongan,
			"instansi"          => $instansi,
			"unit_kerja"        => $unit_kerja,
			"npwp"        		=> $npwp,
			"bank_id"        	=> $bank_id,
			"rekening_no"       => $rekening_no,
			"rekening_nama"     => $rekening_nama,
			"telepon_no" 		=> $telepon_no,
			"email" 			=> $email,
		);

		$this->db->select("*", false);
		$this->db->from("z_parameter_bank");
		$this->db->where("deleted", 0);
		$this->db->where("id", $bank_id);
		$cek_bank = $this->db->get()->row();
		if ($cek_bank) {
			$data['bank'] 		   = $cek_bank->nama;
			$data['rekening_kode'] = $cek_bank->kode;
		}

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_manajemen_auditor_eksternal", $data);
			// if($hasil) {
			// 	Template::set_message('Berhasil Merubah Data Peserta Luar', 'success');
			// 	Template::redirect($this->module_path.$this->controller_path.'/peserta_luar');
			// } else {
			// 	Template::set_message('Gagal Merubah Data Peserta Luar', 'error');
			// 	Template::redirect($this->module_path.$this->controller_path.'/peserta_luar');
			// }
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Berhasil Merubah Data Peserta Luar';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Gagal Merubah Data Peserta Luar';
			}
		}
		else
		{
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->manajemen_auditor_eksternal_model->insert($data);
			// if($hasil)
			// {
			// 	Template::set_message('Berhasil Menambahkan Data Peserta Luar', 'success');
			// 	Template::redirect($this->module_path.$this->controller_path.'/peserta_luar');
			// }
			// else
			// {
			// 	Template::set_message('Gagal Menambahkan Data Peserta Luar', 'error');
			// 	Template::redirect($this->module_path.$this->controller_path.'/peserta_luar');
			// }
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Berhasil Menambahkan Data Peserta Luar';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Gagal Menambahkan Data Peserta Luar';
			}
		}

		die(json_encode($result));
	}

	public function peserta_luar_delete()
	{
		$this->auth->restrict('Ewai.Master.Peserta_luar');
		$id = base64_decode($this->uri->segment(4));
		$data['deleted']           = 1;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_manajemen_auditor_eksternal", $data);
		// if($hasil)
		// {
		// 	Template::set_message('Berhasil Menghapus Data Peserta Luar', 'success');
		// 	Template::redirect($this->module_path.$this->controller_path.'/peserta_luar');
		// }
		// else
		// {
		// 	Template::set_message('Gagal Menghapus Data Peserta Luar', 'error');
		// 	Template::redirect($this->module_path.$this->controller_path.'/peserta_luar');
		// }

		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Berhasil Menghapus Data Peserta Luar';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Gagal Menghapus Data Peserta Luar';
		}

		die(json_encode($result));
	}

	public function pegawai()
	{
		$this->auth->restrict('Ewai.Master.Pegawai');

		$this->db->select('sort_order', false);
		$this->db->from('z_manajemen_auditor');
		$this->db->where("deleted", 0);
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->order_by("sort_order", "DESC");
		$this->db->limit(1);
		$cek_order = $this->db->get()->row(); 

		$this->db->select("a.*, b.nama as unit_nama, c.nama as bagian_nama, d.nama as satker_nama", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","a.auditee_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		if($cek_order->sort_order == null){
			$this->db->order_by("a.golongan", "DESC");
		}else{
			$this->db->order_by("a.sort_order");
		}
		$result = $this->db->get()->result();
		Template::set('result',$result);

		$list_satker_internal['ALL'] = 'Pilih Semua Satker';
		$query_satker_internal = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE esselon_id = 10 and deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker_internal as $row) { $list_satker_internal[$row->id] = $row->nama; }
		Template::set('list_satker_internal', $list_satker_internal);

		$list_satker_eksternal['ALL'] = 'Pilih Semua Satker';
		$query_satker_eksternal = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE esselon_id != 10 and deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker_eksternal as $row) { $list_satker_eksternal[$row->id] = $row->nama; }
		Template::set('list_satker_eksternal', $list_satker_eksternal);

		$list_active['1'] = 'Active';
		$list_active['0'] = 'Non Active';
		Template::set('list_active', $list_active);

		Template::set('toolbar_title','Daftar Pegawai');
		Template::render('materialize');
	}

	public function pegawai_list()
	{
		$this->auth->restrict('Ewai.Master.Pegawai');
		$satker_id = $this->input->post('satker_id');
		$internal  = $this->input->post('internal');
		$active    = $this->input->post('active');

		$this->db->select('sort_order', false);
		$this->db->from('z_manajemen_auditor');
		$this->db->where("deleted", 0);
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->order_by("sort_order", "DESC");
		$this->db->limit(1);
		$cek_order = $this->db->get()->row(); 
		
		$this->db->select("a.*, b.nama as unit_nama, c.nama as bagian_nama, d.nama as satker_nama", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","a.auditee_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($satker_id != 'ALL') {
			$this->db->where("a.auditee_id", $satker_id);
		}
		if ($internal != 'ALL') {
			$this->db->where("a.internal", $internal);
		}
		if ($active != 'ALL') {
			$this->db->where("a.active", $active);
		}
		$this->db->order_by("a.active","DESC");
		if ($internal == 1) {
			if($cek_order->sort_order == null){
				$this->db->order_by("a.golongan", "DESC");
			}else{
				$this->db->order_by("a.sort_order");
			}
		}else{
			$this->db->order_by("a.nama");
		}
		
		$result = $this->db->get()->result();
		Template::set('result',$result);
		if ($internal == '1') {
			Template::set_view('master/pegawai_list_internal');
		} else {
			Template::set_view('master/pegawai_list_eksternal');
		}
		Template::render();
	}

	public function pegawai_sort()
	{
		$this->auth->restrict('Ewai.Master.Pegawai');

		$internal  = $this->input->post('internal');

		$this->db->select('sort_order', false);
		$this->db->from('z_manajemen_auditor');
		$this->db->where("deleted", 0);
		$this->db->where("active", 1);
		$this->db->where("internal", 1);
		$this->db->order_by("sort_order", "DESC");
		$this->db->limit(1);
		$cek_order = $this->db->get()->row(); 
		
		$this->db->select("a.*, b.nama as unit_nama, c.nama as bagian_nama, d.nama as satker_nama", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","a.auditee_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.active", 1);
		$this->db->where("a.internal", 1);
		if($cek_order->sort_order == null){
			$this->db->order_by("a.golongan", "DESC");
		}else{
			$this->db->order_by("a.sort_order");
		}
		$result = $this->db->get()->result();
		Template::set('result',$result);

		Template::set_view('master/pegawai_sort');
		Template::render();
	}

	public function pegawai_sort_save()
	{
		$sorted_data = $this->input->post('sorted_data');
		
		foreach ($sorted_data as $item) {
			$this->db->where('id', $item['id']);
			$this->db->update('z_manajemen_auditor', ['sort_order' => $item['sort']]);
		}

		$result['status'] = 'success';
		$result['msg']    = 'Urutan Data Pegawai berhasil disimpan!';

		die(json_encode($result));
	}

	public function pegawai_active()
	{
		$this->auth->restrict('Ewai.Master.Pegawai');
		$id     = base64_decode($this->uri->segment(4));
		$active = base64_decode($this->uri->segment(5));
		
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek_pegawai = $this->db->get()->row();
		if ($cek_pegawai) {
			if ($active == 1) {
				$msg = 'aktifkan';
			} else {
				$msg = 'non aktifkan';
			}
			
			$data_pegawai['active']            = $active;
			$data_pegawai['modified_by']       = $this->auth->user_id();
			$data_pegawai['modified_username'] = $this->auth->user_name();
			$data_pegawai['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_manajemen_auditor", $data_pegawai);
			if ($hasil) {
				$this->db->select("*", false);
				$this->db->from("users");
				$this->db->where("deleted", 0);
				$this->db->where("id", $cek_pegawai->users_id);
				$cek_akun = $this->db->get()->row();
				if ($cek_akun) {
					$data_akun['active'] = $active;
					$this->db->where("id", $cek_akun->id);
					$this->db->update("users", $data_akun);
				}
	
				$result['status'] = 'success';
				$result['msg']    = 'Data pegawai berhasil di '.$msg;
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Data pegawai gagal di '.$msg;
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data pegawai tidak tersedia atau sudah dihapus';
		}
		
		die(json_encode($result));
	}

	public function pegawai_internal()
	{
		$this->auth->restrict('Ewai.Master.Pegawai');
		$id       = base64_decode($this->uri->segment(4));
		$internal = base64_decode($this->uri->segment(5));
	
		$data['internal']          = $internal;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_manajemen_auditor", $data);
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Data pegawai berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data pegawai gagal disimpan';
		}
		die(json_encode($result));
	}

	public function user()
	{
		$this->auth->restrict('Ewai.Master.User');
		$this->db->select("a.*, b.role_name", false);
		$this->db->from("users a");
		$this->db->join("roles b","a.role_id = b.role_id","LEFT");
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar User');
		Template::render('materialize');
	}

	public function user_table()
	{
		$this->auth->restrict('Ewai.Master.User');
		$this->db->select("a.*, b.role_name", false);
		$this->db->from("users a");
		$this->db->join("roles b","a.role_id = b.role_id","LEFT");
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar User');
		Template::render('materialize');
	}

	public function pengajuan_akun()
	{
		$this->auth->restrict('Ewai.Master.Pengajuan_akun');
		$this->db->select("a.*, b.nama as satker_name, c.role_name, d.display_name as created_name", false);
		$this->db->from("users_pengajuan a");
		$this->db->join("z_manajemen_auditee b","a.satker_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("roles c","a.role_id = c.role_id","LEFT");
		$this->db->join("users d","a.created_by = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Pengajuan Akun');
		Template::render('materialize');
	}

	public function pengajuan_akun_add()
	{
		$this->auth->restrict('Ewai.Master.Pengajuan_akun');
		$id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("users_pengajuan");
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($detail) {
			$password = $detail->password;
		} else {
			$password = $this->generateRandomString(10);
		}
		Template::set('password', $password);

		// if ($this->input->post('submit')) {
		// 	$this->save_pengajuan_akun();
		// }

		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		$list_pelaksana[''] = 'Pilih Pelaksana Pelayanan';
		$query_pelaksana = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pelaksana as $row) { $list_pelaksana[$row->nama] = $row->nama; }
		Template::set('list_pelaksana', $list_pelaksana);

		$list_role['0'] = 'Pilih Role';
		$query_role = $this->db->query("SELECT * FROM roles WHERE deleted = 0 ORDER BY role_name")->result();
		foreach ($query_role as $row) { $list_role[$row->role_id] = $row->role_name; }
		Template::set('list_role', $list_role);

		Template::set('id', $id);
		Template::set('toolbar_title','Manage Data Pengajuan Akun');
		Template::render('materialize');
	}

	public function pengajuan_akun_detail()
	{
		$this->auth->restrict('Ewai.Master.Pengajuan_akun');
		$id = base64_decode($this->uri->segment(4));
		
		$this->db->select("a.*, b.nama as satker_name, c.role_name, d.display_name as created_name", false);
		$this->db->from("users_pengajuan a");
		$this->db->join("z_manajemen_auditee b","a.satker_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("roles c","a.role_id = c.role_id","LEFT");
		$this->db->join("users d","a.created_by = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		Template::set('toolbar_title','Rincian Data Pengajuan Akun');
		Template::render();
	}

	public function pengajuan_akun_generate()
	{
		$this->auth->restrict('Ewai.Master.Pengajuan_akun');
		$id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("users_pengajuan");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail) {
			if ($detail->status_akun == 0) {
				$password_hash = $this->auth->hash_password($detail->password);
				$data_users = array(
					"role_id"        => $detail->role_id,
					"email"          => $detail->email,
					"username"       => $detail->username,
					"password_hash"  => $password_hash['hash'],
					"password_reset" => 0,
					"last_ip"        => 0,
					"created_on"     => date('Y-m-d H:i:s', time()),
					"display_name"   => $detail->nama,
					"active"         => 1,
					"verifikasi"     => 1,
				);
				$users_id = $this->users_model->insert($data_users);
				if ($users_id) {
					$data_pegawai = array(
						"users_id"         => $users_id,
						"auditee_id"       => $detail->satker_id,
						"nip"       	   => $detail->nip,
						"nama"       	   => $detail->nama,
						"mobile"       	   => $detail->no_telp,
						"telp"       	   => $detail->no_telp,
						"email"       	   => $detail->email,
						"active"           => 1,
						"created_by"       => $this->auth->user_id(),
						"created_username" => $this->auth->user_name(),
						"created_on"       => date('Y-m-d H:i:s', time()),
					);
					$hasil = $this->manajemen_auditor_model->insert($data_pegawai);
					if($hasil) {
						$data_pengajuan['status_akun'] = 1;
						$this->db->where("id", $id);
						$this->db->update("users_pengajuan", $data_pengajuan);
						
						Template::set_message('Berhasil Menambahkan Data Akun', 'success');
						Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
					} else {
						Template::set_message('Gagal Menambahkan Data Akun', 'error');
						Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
					}
				} else {
					Template::set_message('Gagal Menambahkan Data Akun', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
				}
			} else {
				Template::set_message('Akun Sudah Pernah Dibuat, Silahkan Cek Kembali', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
			}
		} else {
			Template::set_message('Pengajuan Akun Tidak Tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
		}
	}

	public function pengajuan_akun_email()
	{
		$this->auth->restrict('Ewai.Master.Pengajuan_akun');
		$id = base64_decode($this->uri->segment(4));
		
		$this->db->select("*", false);
		$this->db->from("users_pengajuan");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail) {
			$data = array(
				"kategori"    => "PASSWORD",
				"nama"        => $detail->nama,
				"email"       => $detail->email,
				"subjek"      => "ACCOUNT USER LOGIN SIMWAS",
				"pesan"       => $detail->template_email,
				"status"      => "WAITING",
				"modified_on" => date('Y-m-d H:i:s', time()),
			);
			$hasil = $this->db->insert('z_crm_email_outbox',$data);
			if($hasil) {
				$data_pengajuan['status_email'] = 1;
				$this->db->where("id", $id);
				$this->db->update("users_pengajuan", $data_pengajuan);
				
				Template::set_message('Berhasil Mengirimkan Akun Melalui Email', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
			} else {
				Template::set_message('Gagal Mengirimkan Akun', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
			}
		} else {
			Template::set_message('Akun Tidak Tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
		}
	}

	public function save_pengajuan_akun()
	{
		$this->auth->restrict('Ewai.Master.Pengajuan_akun');
		$id           = $this->input->post('id');
		$nip          = $this->input->post('nip');
		$nama         = $this->input->post('nama');
		$satker_id    = $this->input->post('satker_id');
		$no_telp      = $this->input->post('no_telp');
		$email        = $this->input->post('email');
		$role_id      = $this->input->post('role_id');
		$pelaksana    = $this->input->post('pelaksana');
		$username     = $this->input->post('username');
		$password     = $this->input->post('password');

		$template_email = '';
		$template_email .= 'Bersama ini kami sampaikan akun SIMWAS atas nama '.$nama.' :';
		$template_email .= '<br>';
		$template_email .= 'Username : <b>'.$username.'</b>';
		$template_email .= '<br>';
		$template_email .= 'Password : <b>'.$password.'</b>';
		$template_email .= '<br>';
		$template_email .= 'Peringatan Jangan bagikan password anda kepada siapa pun.';
		$template_email .= '<br>';
		$template_email .= 'Dimohon untuk mengganti password pada kesempatan pertama.';
		$template_email .= '<br>';
		$template_email .= 'Penggantian password dapat dilakukan dengan cara klik tombol profile yang berada di ujung kanan atas (dengan syarat harus sudah login kedalam sistem).';
		$template_email .= '<br>';
		$template_email .= 'Untuk cara mengaksesnya silahkan klik link https://simwas.xxx.go.id';
		$template_email .= '<br>';
		$template_email .= 'Jika terdapat pertanyaan silahkan kirim pesan melalui WA Helpdesk Support ke nomor 08xxx';
		$template_email .= '<br>';
		$template_email .= '<br>';
		$template_email .= 'Terimakasih';
		$template_email .= '<br>';
		$template_email .= '<br>';
		$template_email .= 'Admin';

		$data = array(
			"nip"            => $nip,
			"nama"           => $nama,
			"satker_id"      => $satker_id,
			"no_telp"        => $no_telp,
			"email"          => $email,
			"role_id"        => $role_id,
			"pelaksana"      => $pelaksana,
			"username"       => $username,
			"password"       => $password,
			"template_email" => $template_email,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("users_pengajuan", $data);
			// if($hasil) {
			// 	Template::set_message('Berhasil Merubah Data Pengajuan Akun', 'success');
			// 	Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
			// } else {
			// 	Template::set_message('Gagal Merubah Data Pengajuan Akun', 'error');
			// 	Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
			// }
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Berhasil Merubah Data Pengajuan Akun';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Gagal Merubah Data Pengajuan Akun';
			}
		}
		else
		{
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->users_pengajuan_model->insert($data);
			// if($hasil)
			// {
			// 	Template::set_message('Berhasil Menambahkan Data Pengajuan Akun', 'success');
			// 	Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
			// }
			// else
			// {
			// 	Template::set_message('Gagal Menambahkan Data Pengajuan Akun', 'error');
			// 	Template::redirect($this->module_path.$this->controller_path.'/pengajuan_akun');
			// }
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Berhasil Menambahkan Data Pengajuan Akun';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Gagal Menambahkan Data Pengajuan Akun';
			}
		}

		die(json_encode($result));
	}

	public function satker_add()
	{
		$this->auth->restrict('Ewai.Master.Satker');
		$satker_id = base64_decode($this->uri->segment(4));
		if ($satker_id)
		{
			$this->db->select("*", false);
			$this->db->from("z_manajemen_auditee");
			$this->db->where("id", $satker_id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);
			Template::set('toolbar_title','Ubah Data Satuan Kerja');
		}
		else
		{
			Template::set('toolbar_title','Tambah Data Satuan Kerja');
		}

		if ($this->input->post('submit'))
		{
			$this->save_satker();
		}

		$list_eselon[''] = 'Pilih Unit Eselon I';
		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE esselon = 'Eselon 1' AND deleted = 0 ORDER BY nama")->result();
		foreach ($query_eselon as $row) { $list_eselon[$row->id] = $row->nama; }
		Template::set('list_eselon', $list_eselon);

		$list_inspektorat[''] = 'Pilih Inspektorat';
		$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE id IN('3','4','5','6') AND deleted = 0 ORDER BY nama")->result();
		foreach ($query_inspektorat as $row) { $list_inspektorat[$row->id] = $row->nama; }
		Template::set('list_inspektorat', $list_inspektorat);

		Template::set('satker_id', $satker_id);
		Template::render();
	}

	public function pegawai_add()
	{
		$this->auth->restrict('Ewai.Master.Pegawai');
		$auditor_id = base64_decode($this->uri->segment(4));
		if ($auditor_id != 'undefined')
		{
			$this->db->select("*", false);
			$this->db->from("z_manajemen_auditor");
			$this->db->where("id", $auditor_id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);

			$tgl_lahir		= $detail->tgl_lahir;
			$tahun_lulus	= $detail->tahun_lulus;
			$tmt_cpns		= $detail->tmt_cpns;
			$tmt_pangkat	= $detail->tmt_pangkat;
			$tmt_jabatan	= $detail->tmt_jabatan;
			$bup			= $detail->bup;
			Template::set('tgl_lahir', $tgl_lahir);
			Template::set('tahun_lulus', $tahun_lulus);
			Template::set('tmt_cpns', $tmt_cpns);
			Template::set('tmt_pangkat', $tmt_pangkat);
			Template::set('tmt_jabatan', $tmt_jabatan);
			Template::set('bup', $bup);
			Template::set('toolbar_title','Ubah Data Pegawai');
		}
		else
		{
			$tgl_lahir = date('Y-m-d');
			Template::set('tgl_lahir', $tgl_lahir);
			Template::set('toolbar_title','Tambah Data Pegawai');
		}

		$list_inspektorat['0'] = 'Pilih Inspektorat';
		$query_unit_kerja = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_kerja as $row) { $list_inspektorat[$row->id] = $row->nama; }
		Template::set('list_inspektorat', $list_inspektorat);

		$list_bidang['0'] = 'Pilih Bagian';
		$query_unit_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 AND inspektorat_id = '$detail->inspektorat_id' ORDER BY nama")->result();
		foreach ($query_unit_bidang as $row) { $list_bidang[$row->id] = $row->nama; }
		Template::set('list_bidang', $list_bidang);

		$list_jabatan_auditor['0'] = 'Pilih Jabatan Auditor';
		$query_jabatan_auditor = $this->db->query("SELECT * FROM z_parameter_pegawai_jabatan WHERE deleted = 0 AND jenis = 'Fungsional' AND jenis_auditor != '' ORDER BY urutan")->result();
		foreach ($query_jabatan_auditor as $row) { $list_jabatan_auditor[$row->id] = $row->nama; }
		Template::set('list_jabatan_auditor', $list_jabatan_auditor);

		$list_satker[''] = 'Pilih Satuan Kerja';
		$query_unit_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_unit_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		$list_users[''] = 'Pilih User Login';
		$query_users = $this->db->query("SELECT * FROM users WHERE deleted = 0 ORDER BY display_name")->result();
		foreach ($query_users as $row) { $list_users[$row->id] = $row->username; }
		Template::set('list_users', $list_users);

		Template::set('auditor_id', $auditor_id);
		Template::render();
	}

	public function pegawai_save()
    {
        $this->auth->restrict('Ewai.Master.Pegawai');
        $id                    = $this->input->post('id');
        $auditee_id            = $this->input->post('auditee_id');
        $nip                   = $this->input->post('nip');
        $gelar_belakang        = $this->input->post('gelar_belakang');
        $gelar_depan           = $this->input->post('gelar_depan');
        $nama                  = $this->input->post('nama');
        $tempat_lahir          = $this->input->post('tempat_lahir');
        $tgl_lahir             = $this->input->post('tgl_lahir');
        $alamat                = $this->input->post('alamat');
        $tmt_cpns              = $this->input->post('tmt_cpns');
        $inspektorat_id        = $this->input->post('inspektorat_id');
        $inspektorat_bidang_id = $this->input->post('inspektorat_bidang_id');
        $golongan              = $this->input->post('golongan');
        $pangkat               = $this->input->post('pangkat');
        $jabatan               = $this->input->post('jabatan');
        $jabatan_simpatik      = $this->input->post('jabatan_simpatik');
        $jabatan_auditor_id    = $this->input->post('jabatan_auditor_id');
        $status_pegawai        = $this->input->post('status_pegawai');
        $ttd_st                = $this->input->post('ttd_st');
        $golongan_biaya        = $this->input->post('golongan_biaya');
        $mobile                = $this->input->post('mobile');
        $telp                  = $this->input->post('telp');
        $whatsapp              = $this->input->post('whatsapp');
        $whatsapp_send         = $this->input->post('whatsapp_send');
        $email                 = $this->input->post('email');
        $users_id              = $this->input->post('users_id');
        $tmt_pangkat           = $this->input->post('tmt_pangkat');
        $tmt_jabatan           = $this->input->post('tmt_jabatan');
        $tmt_pensiun           = $this->input->post('tmt_pensiun');
        $kelas                 = $this->input->post('kelas');
        $keterangan            = $this->input->post('keterangan');
        $jenis_kelamin         = $this->input->post('jenis_kelamin');
        $pendidikan            = $this->input->post('pendidikan');
        $kelas_jabatan         = $this->input->post('kelas_jabatan');
        $tugas                 = $this->input->post('tugas');
        $bup                   = $this->input->post('bup');
        $universitas           = $this->input->post('universitas');
        $tahun_lulus           = $this->input->post('tahun_lulus');
        $jurusan               = $this->input->post('jurusan');

        // --- TANGKAP NILAI CEKLIS (1 Jika dicentang, 0 jika dilepas) ---
        $verifikasi_status = ($this->input->post('verifikasi_admin') == 1) ? 1 : 0;

        if ($users_id != '') {
            $users_id = $this->input->post('users_id');
        } else {
            $users_id = 0;
        }

        if ($whatsapp == '') { $whatsapp = 0; }
        if ($whatsapp_send == '') { $whatsapp_send = 0; }

        $data = array(
            "users_id"              => $users_id,
            "auditee_id"            => $auditee_id,
            "nip"                   => $nip,
            "nama"                  => $nama,
            "gelar_depan"           => $gelar_depan,
            "gelar_belakang"        => $gelar_belakang,
            "inspektorat_id"        => $inspektorat_id,
            "inspektorat_bidang_id" => $inspektorat_bidang_id,
            "golongan"              => $golongan,
            "pangkat"               => $pangkat,
            "jabatan"               => $jabatan,
            "jabatan_simpatik"      => $jabatan_simpatik,
            "jabatan_auditor_id"    => $jabatan_auditor_id,
            "status_pegawai"        => $status_pegawai,
            "ttd_st"                => $ttd_st,
            "golongan_biaya"        => $golongan_biaya,
            "tempat_lahir"          => $tempat_lahir,
            "tgl_lahir"             => $tgl_lahir,
            "alamat"                => $alamat,
            "tmt_cpns"              => $tmt_cpns === ""? null : $tmt_cpns,
            "mobile"                => $mobile,
            "telp"                  => $telp,
            "whatsapp"              => $whatsapp,
            "whatsapp_send"         => $whatsapp_send,
            "email"                 => $email,
            "tmt_pangkat"           => $tmt_pangkat === ""? null : $tmt_pangkat,
            "tmt_jabatan"           => $tmt_jabatan === ""? null : $tmt_jabatan,
            "tmt_pensiun"           => $tmt_pensiun === ""? null : $tmt_pensiun,
            "kelas"                 => $kelas === ""? null : $kelas,
            "keterangan"            => $keterangan,
            "jenis_kelamin"         => $jenis_kelamin,
            "pendidikan"            => $pendidikan,
            "kelas_jabatan"         => $kelas_jabatan,
            "tugas"                 => $tugas,
            "bup"                   => $bup === ""? null : $bup,
            "universitas"           => $universitas,
            "tahun_lulus"           => $tahun_lulus,
            "jurusan"               => $jurusan
        );

        if ($id != '') { // PROSES UBAH DATA PEGAWAI
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_manajemen_auditor", $data);
            
            // --- UPDATE STATUS VERIFIKASI ---
            if (!empty($users_id) && $users_id != 0) {
                $this->db->where("id", $users_id);
                $this->db->update("users", array("verifikasi" => $verifikasi_status));
            }
            
            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Pegawai berhasil diubah';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Pegawai gagal diubah';
            }
        } else { // PROSES TAMBAH DATA PEGAWAI BARU
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->manajemen_auditor_model->insert($data);
            
            // --- UPDATE STATUS VERIFIKASI ---
            if ($hasil && !empty($users_id) && $users_id != 0) {
                $this->db->where("id", $users_id);
                $this->db->update("users", array("verifikasi" => $verifikasi_status));
            }

            if ($hasil) {
                $result['status'] = 'success';
                $result['msg']    = 'Pegawai berhasil ditambahkan';
            } else {
                $result['status'] = 'error';
                $result['msg']    = 'Pegawai gagal ditambahkan';
            }
        }

        die(json_encode($result));
    }

	public function user_add()
	{
		$this->auth->restrict('Ewai.Master.User');
		$users_id = base64_decode($this->uri->segment(4));
		if ($users_id)
		{
			$this->db->select("*", false);
			$this->db->from("users");
			$this->db->where("id", $users_id);
			$detail = $this->db->get()->row();
			Template::set('detail', $detail);
			Template::set('toolbar_title','Ubah Data User');
		}
		else
		{
			Template::set('toolbar_title','Tambah Data User');
		}

		// if ($this->input->post('submit'))
		// {
		// 	$this->save_pengguna();
		// }

		$list_role[''] = 'Pilih Role';
		$query_role = $this->db->query("SELECT * FROM roles WHERE deleted = 0")->result();
		foreach ($query_role as $row) { $list_role[$row->role_id] = $row->role_name; }
		Template::set('list_role', $list_role);

		Template::set('users_id', $users_id);
		Template::render('materialize');
	}

	public function save_satker()
	{
		$this->auth->restrict('Ewai.Master.Satker');
		$satker_id      = $this->input->post('satker_id');
		$kode           = $this->input->post('kode');
		$nama           = $this->input->post('nama');
		$eselon         = $this->input->post('eselon');
		$eselon_id      = $this->input->post('eselon_id');
		$inspektorat_id = $this->input->post('inspektorat_id');
		$alamat         = $this->input->post('alamat');
		$lokasi         = $this->input->post('lokasi');
		$telp           = $this->input->post('telp');
		$fax            = $this->input->post('fax');

		$data = array(
			"kode"           => $kode,
			"nama"           => $nama,
			"esselon"        => $eselon,
			"esselon_id"     => $eselon_id,
			"inspektorat_id" => $inspektorat_id,
			"alamat"         => $alamat,
			"lokasi"         => $lokasi,
			"telp"           => $telp,
			"fax"            => $fax,
		);

		if ($satker_id != '')
		{
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $satker_id);
			$hasil = $this->db->update("z_manajemen_auditee", $data);
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Satuan Kerja', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/satker');
			}
			else
			{
				Template::set_message('Gagal Merubah Data Satuan Kerja', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/satker');
			}
		}
		else
		{
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->manajemen_auditee_model->insert($data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Satuan Kerja', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/satker');
			}
			else
			{
				Template::set_message('Gagal Menambahkan Data Satuan Kerja', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/satker');
			}
		}
	}

	public function satker_save()
	{
		$this->auth->restrict('Ewai.Master.Satker');
		$id      		= $this->input->post('id');
		$kode           = $this->input->post('kode');
		$nama           = $this->input->post('nama');
		$eselon         = $this->input->post('eselon');
		$eselon_id      = $this->input->post('eselon_id');
		$referensi_id   = $this->input->post('referensi_id');
		$inspektorat_id = $this->input->post('inspektorat_id');
		$alamat         = $this->input->post('alamat');
		$lokasi         = $this->input->post('lokasi');
		$telp           = $this->input->post('telp');
		$fax            = $this->input->post('fax');

		$data = array(
			"kode"           => $kode,
			"nama"           => $nama,
			"esselon"        => $eselon,
			"esselon_id"     => $eselon_id,
			"referensi_id"   => $referensi_id,
			"inspektorat_id" => $inspektorat_id,
			"alamat"         => $alamat,
			"lokasi"         => $lokasi,
			"telp"           => $telp,
			"fax"            => $fax,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_manajemen_auditee", $data);
		} else {
			$data['active']       = 1;
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->manajemen_auditee_model->insert($data);
		}

		if ($hasil) { 
			$return['status'] = 'success';
			$return['msg']    = 'Data Satuan Kerja berhasil disimpan';
		} else {
			$return['status'] = 'error';
			$return['msg']    = 'Data Satuan Kerja gagal disimpan';
		}

		die(json_encode($return));
	}
	
	public function satker_active()
	{
		$this->auth->restrict('Ewai.Master.Pegawai');
		$id     = $this->input->post('id');
		$active = $this->input->post('active');
		
		$cek_satker = $this->manajemen_auditee_model->get_detail($id);
		if ($cek_satker) {
			if ($active == 1) {
				$msg = 'aktifkan';
			} else {
				$msg = 'non aktifkan';
			}
			
			$data_satker['active']            = $active;
			$data_satker['modified_by']       = $this->auth->user_id();
			$data_satker['modified_username'] = $this->auth->user_name();
			$data_satker['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_manajemen_auditee", $data_satker);
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Data satker berhasil di '.$msg;
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Data satker gagal di '.$msg;
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Data satker tidak tersedia atau sudah dihapus';
		}
		
		die(json_encode($result));
	}

	// public function save_pegawai()
	// {
	// 	$this->auth->restrict('Ewai.Master.Pegawai');
	// 	$auditor_id            = $this->input->post('auditor_id');
	// 	$auditee_id            = $this->input->post('auditee_id');
	// 	$nip                   = $this->input->post('nip');
	// 	$gelar_belakang        = $this->input->post('gelar_belakang');
	// 	$gelar_depan           = $this->input->post('gelar_depan');
	// 	$nama                  = $this->input->post('nama');
	// 	$tempat_lahir          = $this->input->post('tempat_lahir');
	// 	$tgl_lahir             = $this->input->post('tgl_lahir');
	// 	$inspektorat_id        = $this->input->post('inspektorat_id');
	// 	$inspektorat_bidang_id = $this->input->post('inspektorat_bidang_id');
	// 	$golongan              = $this->input->post('golongan');
	// 	$pangkat               = $this->input->post('pangkat');
	// 	$jabatan               = $this->input->post('jabatan');
	// 	$jabatan_auditor_id    = $this->input->post('jabatan_auditor_id');
	// 	$status_pegawai        = $this->input->post('status_pegawai');
	// 	$ttd_st                = $this->input->post('ttd_st');
	// 	$golongan_biaya        = $this->input->post('golongan_biaya');
	// 	$mobile                = $this->input->post('mobile');
	// 	$telp                  = $this->input->post('telp');
	// 	$email                 = $this->input->post('email');
	// 	$users_id              = $this->input->post('users_id');

	// 	if ($users_id != '')
	// 	{
	// 		$users_id = $this->input->post('users_id');
	// 	}
	// 	else
	// 	{
	// 		$users_id = 0;
	// 	}

	// 	$data = array(
	// 		"users_id"              => $users_id,
	// 		"auditee_id"            => $auditee_id,
	// 		"nip"                   => $nip,
	// 		"nama"                  => $nama,
	// 		"gelar_depan"           => $gelar_depan,
	// 		"gelar_belakang"        => $gelar_belakang,
	// 		"inspektorat_id"        => $inspektorat_id,
	// 		"inspektorat_bidang_id" => $inspektorat_bidang_id,
	// 		"golongan"              => $golongan,
	// 		"pangkat"               => $pangkat,
	// 		"jabatan"               => $jabatan,
	// 		"jabatan_auditor_id"    => $jabatan_auditor_id,
	// 		"status_pegawai"        => $status_pegawai,
	// 		"ttd_st"                => $ttd_st,
	// 		"golongan_biaya"        => $golongan_biaya,
	// 		"tempat_lahir"          => $tempat_lahir,
	// 		"tgl_lahir"             => $tgl_lahir,
	// 		"mobile"                => $mobile,
	// 		"telp"                  => $telp,
	// 		"email"                 => $email,
	// 	);

	// 	if ($auditor_id != '')
	// 	{
	// 		$data['modified_by']       = $this->auth->user_id();
	// 		$data['modified_username'] = $this->auth->user_name();
	// 		$data['modified_on']       = date('Y-m-d H:i:s', time());
	// 		$this->db->where("id", $auditor_id);
	// 		$hasil = $this->db->update("z_manajemen_auditor", $data);
	// 		if($hasil)
	// 		{
	// 			Template::set_message('Berhasil Merubah Data Pegawai', 'success');
	// 			Template::redirect($this->module_path.$this->controller_path.'/pegawai');
	// 		}
	// 		else
	// 		{
	// 			Template::set_message('Gagal Merubah Data Pegawai', 'error');
	// 			Template::redirect($this->module_path.$this->controller_path.'/pegawai');
	// 		}
	// 	}
	// 	else
	// 	{
	// 		$data['created_by']       = $this->auth->user_id();
	// 		$data['created_username'] = $this->auth->user_name();
	// 		$data['created_on']       = date('Y-m-d H:i:s', time());
	// 		$hasil = $this->manajemen_auditor_model->insert($data);
	// 		if($hasil)
	// 		{
	// 			if ($users_id != '')
	// 			{
	// 				$data_users = array(
	// 					"verifikasi" => 1,
	// 				);
	// 				$this->db->where("id", $users_id);
	// 				$this->db->update("users", $data_users);
	// 			}
	// 			Template::set_message('Berhasil Menambahkan Data Pegawai', 'success');
	// 			Template::redirect($this->module_path.$this->controller_path.'/pegawai');
	// 		}
	// 		else
	// 		{
	// 			Template::set_message('Gagal Menambahkan Data Pegawai', 'error');
	// 			Template::redirect($this->module_path.$this->controller_path.'/pegawai');
	// 		}
	// 	}
	// }

	public function save_pengguna()
	{
		$this->auth->restrict('Ewai.Master.User');
		$users_id      = $this->input->post('users_id');
		$username      = $this->input->post('username');
		$email         = $this->input->post('email');
		$password_hash = $this->input->post('password_hash');
		$password_confirm = $this->input->post('password_confirm');
		$role_id  	   = $this->input->post('role_id');
		$display_name  = $this->input->post('display_name');


		$data = array(
			"role_id"	   	 => $role_id,
			"email"	   		 => $email,
			"username"	   => $username,
			"display_name" => $display_name,
			"last_ip" 		 => 0,
			"active" 		   => 1,
			"line" 			   => 1,
		);

		if ($password_hash != 'xxxxxxxx')
		{
			if ($password_hash != $password_confirm)
			{
				Template::set_message('Password Konfirmasi tidak sesuai, silahkan dicoba kembali', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/user_add/'.base64_encode($users_id));
			}
			else
			{
				$password = $this->auth->hash_password($password_confirm);
				$data['password_hash'] = $password['hash'];
			}
		}

		if ($users_id != '')
		{
			$this->db->where("id", $users_id);
			$hasil = $this->db->update("users", $data);
			// if($hasil)
			// {
			// 	Template::set_message('Berhasil Merubah Data User', 'success');
			// 	Template::redirect($this->module_path.$this->controller_path.'/user');
			// }
			// else
			// {
			// 	Template::set_message('Gagal Merubah Data User', 'error');
			// 	Template::redirect($this->module_path.$this->controller_path.'/user');
			// }
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Berhasil Merubah Data User';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Gagal Merubah Data User';
			}
		}
		else
		{
			$data['password_reset'] = 1;
			$data['created_on']     = date('Y-m-d H:i:s', time());
			$hasil = $this->users_model->insert($data);
			// if($hasil)
			// {
			// 	Template::set_message('Berhasil Menambahkan Data User', 'success');
			// 	Template::redirect($this->module_path.$this->controller_path.'/user');
			// }
			// else
			// {
			// 	Template::set_message('Gagal Menambahkan Data User', 'error');
			// 	Template::redirect($this->module_path.$this->controller_path.'/user');
			// }
			if ($hasil) {
				$result['status'] = 'success';
				$result['msg']    = 'Berhasil Menambahkan Data User';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Gagal Menambahkan Data User';
			}
		}

		die(json_encode($result));
	}

	public function satker_delete()
	{
		$this->auth->restrict('Ewai.Master.Satker');
		$satker_id  			         = base64_decode($this->uri->segment(4));
		$data['deleted']           = 1;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $satker_id);
		$hasil = $this->db->update("z_manajemen_auditee", $data);
		if ($hasil) {
			echo json_encode([
				'status' => 'success',
				'msg' => 'Berhasil Menghapus Data satuan Kerja'
			]);
		} else {
			echo json_encode([
				'status' => 'error',
				'msg' => 'Gagal Menghapus Data satuan Kerja'
			]);
		}
	}

	public function pegawai_delete()
	{
		$this->auth->restrict('Ewai.Master.Pegawai');
		$id = $this->input->post('id');
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek_pegawai = $this->db->get()->row();
		if ($cek_pegawai) {
			$data_pegawai = array(
				'active' 			=> 0, 
				'deleted' 			=> 1, 
				'modified_by' 		=> $this->auth->user_id(), 
				'modified_username' => $this->auth->user_name(), 
				'modified_on' 		=> date('Y-m-d H:i:s', time()), 
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_manajemen_auditor", $data_pegawai);
			if ($hasil) {
				$this->db->select("*", false);
				$this->db->from("users");
				$this->db->where("deleted", 0);
				$this->db->where("id", $cek_pegawai->users_id);
				$cek_akun = $this->db->get()->row();
				if ($cek_akun) {
					$data_akun['deleted'] = 1;
					$this->db->where("id", $cek_akun->id);
					$this->db->update("users", $data_akun);
				}
				$result['status'] = 'success';
				$result['msg']    = 'Pegawai berhasil dihapus';
			} else {
				$result['status'] = 'error';
				$result['msg']    = 'Pegawai gagal dihapus';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Pegawai sudah dihapus sebelumnya';
		}

		die(json_encode($result));
	}

	public function user_delete()
	{
		$this->auth->restrict('Ewai.Master.User');
		$users_id                  = $this->uri->segment(4);
		$data['deleted']           = 1;
		// $data['modified_by']       = $this->auth->user_id();
		// $data['modified_username'] = $this->auth->user_name();
		// $data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $users_id);
		$hasil = $this->db->update("users", $data);
		// if($hasil)
		// {
		// 	Template::set_message('Berhasil Menghapus Data User', 'success');
		// 	Template::redirect($this->module_path.$this->controller_path.'/user');
		// }
		// else
		// {
		// 	Template::set_message('Gagal Menghapus Data User', 'error');
		// 	Template::redirect($this->module_path.$this->controller_path.'/user');
		// }
		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Berhasil Menghapus Data User';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Gagal Menghapus Data User';
		}

		die(json_encode($result));
	}

	public function mapping_parameter_pegawai_st()
	{
		$auditor_id = $this->uri->segment(4);
		$start_date = $this->uri->segment(5);
		$end_date   = $this->uri->segment(6);
		$die        = $this->uri->segment(7);
		$field_tb   = $this->uri->segment(8);
		$field_isi  = base64_decode($this->uri->segment(9));

		$this->auth->restrict('Ewai.Master.User');
		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("auditor_id", $auditor_id);
		$this->db->where("start_date BETWEEN '$start_date' AND '$end_date'");
		$cek = $this->db->get()->result();
		if ($cek)
		{
			$data[$field_tb] = $field_isi;
			if ($die == 'true')
			{
				die(var_dump($data));
			}
			else
			{
				$this->db->where("deleted", 0);
				$this->db->where("auditor_id", $auditor_id);
				$this->db->where("start_date BETWEEN '$start_date' AND '$end_date'");
				$hasil = $this->db->update("z_audit_internal_auditor", $data);
			}
		}
		else
		{
			$hasil = false;
		}
		die(var_dump($hasil));
	}

	public function mapping_parameter_pegawai_st_all()
	{
		$this->auth->restrict('Ewai.Master.User');
		$internal_id = $this->uri->segment(4);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("kategori", "INTERNAL");
		$cek_peserta = $this->db->get()->result();
		if ($cek_peserta)
		{
			foreach ($cek_peserta as $row) {
				$this->db->select("*", false);
				$this->db->from("z_manajemen_auditor");
				$this->db->where("deleted", 0);
				$this->db->where("id", $row->auditor_id);
				$cek_pegawai = $this->db->get()->row();
				if ($cek_pegawai) {
					$data = array(
						'eksternal_jabatan' => $cek_pegawai->jabatan, 
					);
					$this->db->where("id", $row->id);
					$hasil = $this->db->update("z_audit_internal_auditor", $data);
				}
			}
		}
		else
		{
			$hasil = false;
		}
		die(var_dump($hasil));
	}

	public function mapping_parameter_pegawai_spj()
	{
		$auditor_id = $this->uri->segment(4);
		$start_date = $this->uri->segment(5);
		$end_date   = $this->uri->segment(6);
		$die        = $this->uri->segment(7);
		$field_tb   = $this->uri->segment(8);
		$field_isi  = base64_decode($this->uri->segment(9));

		$this->auth->restrict('Ewai.Master.User');
		$this->db->select("*", false);
		$this->db->from("z_spj_pelaksana");
		$this->db->where("deleted", 0);
		$this->db->where("auditor_id", $auditor_id);
		$this->db->where("start_date BETWEEN '$start_date' AND '$end_date'");
		$cek = $this->db->get()->result();
		if ($cek)
		{
			$data[$field_tb] = $field_isi;
			if ($die == 'true')
			{
				die(var_dump($data));
			}
			else
			{
				$this->db->where("deleted", 0);
				$this->db->where("auditor_id", $auditor_id);
				$this->db->where("start_date BETWEEN '$start_date' AND '$end_date'");
				$hasil = $this->db->update("z_spj_pelaksana", $data);
			}
		}
		else
		{
			$hasil = false;
		}
		die(var_dump($hasil));
	}

	public function generateRandomString($length = 8) {
		$this->auth->restrict('Ewai.Master.Pengajuan_akun');
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%&';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[random_int(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	public function struktur_organisasi()
	{
		$this->auth->restrict('Ewai.Master.Struktur_organisasi');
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

	public function struktur_organisasi_chart()
	{
		$this->auth->restrict('Ewai.Master.Struktur_organisasi');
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
		Template::set_view('master/struktur_organisasi_chart');
		Template::render();
	}

	public function struktur_organisasi_add()
	{
		$this->auth->restrict('Ewai.Master.Struktur_organisasi');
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

		Template::render('materialize');
	}

	public function struktur_organisasi_save()
	{
		$this->auth->restrict('Ewai.Master.Struktur_organisasi');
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

	public function struktur_organisasi_delete()
	{
		$this->auth->restrict('Ewai.Master.Struktur_organisasi');
		$id = base64_decode($this->uri->segment(4));
		$data['active']				= 0;
		$data['modified_by']		= $this->auth->user_id();
		$data['modified_username']	= $this->auth->user_name();
		$data['modified_on']		= date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_wai_struktur_organisasi", $data);
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Struktur Organisasi', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/struktur_organisasi');
		}
		else
		{
			Template::set_message('Gagal Menghapus Data Struktur Organisasi', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/struktur_organisasi');
		}
	}

	public function get_tugas()
	{
		$this->auth->restrict('Ewai.Master.Struktur_organisasi');
		$id = $this->input->post('id');
		$this->db->select("*");
		$this->db->from("z_manajemen_auditor");
		$this->db->where("id", $id);
		$data = $this->db->get()->row_array();
		
		if ($data) {
			$response = [
				"status" => "success",
				"data" => $data
			];
		} else {
			$response = [
				"status" => "error",
				"message" => "Data tidak ditemukan"
			];
		}
	
		echo json_encode($response);
	}

	// --- FUNGSI UNTUK MENGAMBIL DROPDOWN BAGIAN ---
    public function get_unit_bidang()
    {
        $unit_id = $this->input->post('unit_id');
        
        // Asumsi nama tabel bidangnya adalah z_parameter_pegawai_inspektorat_bidang
        // Sesuaikan jika nama tabel di database-mu berbeda
        $this->db->select('id, nama');
        $this->db->where('inspektorat_id', $unit_id);
        $this->db->where('deleted', 0); // Mengambil yang belum dihapus
        $this->db->order_by('nama', 'ASC');
        $query = $this->db->get('z_parameter_pegawai_inspektorat_bidang')->result();

        echo json_encode($query);
    }
}
