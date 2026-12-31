<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pengawasan extends Cms_Controller {

	var $module_path = '/parameter';
	var $controller_path = '/pengawasan';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
	}
	
	//--------------------------------------------------------------------

	public function index() 
	{
		Template::render();
	}

	public function tipe_pengawasan() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Tipe_pengawasan');
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_tipe");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Tipe Pengawasan');
		Template::render();
	}

	public function tipe_pengawasan_add() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Tipe_pengawasan');
		if ($this->input->post('submit')) 
		{
			$nama = $this->input->post('nama');
			$keterangan = $this->input->post('keterangan');
			$data = array(
				"nama" => $nama, 
				"keterangan" => $keterangan, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pengawasan_tipe', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Tipe Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/tipe_pengawasan');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Tipe Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/tipe_pengawasan');
			}
		}
		Template::set('toolbar_title','Tambah Data Tipe Pengawasan');
		Template::render();
	}

	public function tipe_pengawasan_edit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Tipe_pengawasan');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$nama = $this->input->post('nama');
			$keterangan = $this->input->post('keterangan');
			$data = array(
				"nama" => $nama, 
				"keterangan" => $keterangan, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pengawasan_tipe", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Tipe Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/tipe_pengawasan');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Tipe Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/tipe_pengawasan');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_tipe");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Tipe Pengawasan');
		Template::render();
	}

	public function tipe_pengawasan_delete() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Tipe_pengawasan');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pengawasan_tipe", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Tipe Pengawasan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/tipe_pengawasan');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Tipe Pengawasan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/tipe_pengawasan');
		}
	}

	public function sub_tipe_pengawasan() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Sub_tipe_pengawasan');
		$this->db->select("a.*, b.nama as tipe_pengawasan", false);
		$this->db->from("z_parameter_pengawasan_tipe_sub a");
		$this->db->join("z_parameter_pengawasan_tipe b","a.tipe_id = b.id");
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Sub Tipe Pengawasan');
		Template::render();
	}

	public function sub_tipe_pengawasan_add() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Sub_tipe_pengawasan');
		if ($this->input->post('submit')) 
		{
			$tipe_id = $this->input->post('tipe_id');
			$kode = $this->input->post('kode');
			$nama = $this->input->post('nama');
			$data = array(
				"tipe_id" => $tipe_id, 
				"kode" => $kode, 
				"nama" => $nama, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pengawasan_tipe_sub', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Sub Tipe Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/sub_tipe_pengawasan');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Sub Tipe Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/sub_tipe_pengawasan');
			}
		}
		$list_tipe_pengawasan[''] = 'Pilih Tipe Pengawasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe_pengawasan[$row->id] = $row->nama; }
		Template::set('list_tipe_pengawasan', $list_tipe_pengawasan);
		Template::set('toolbar_title','Tambah Data Sub Tipe Pengawasan');
		Template::render();
	}

	public function sub_tipe_pengawasan_edit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Sub_tipe_pengawasan');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$tipe_id = $this->input->post('tipe_id');
			$kode = $this->input->post('kode');
			$nama = $this->input->post('nama');
			$data = array(
				"tipe_id" => $tipe_id, 
				"kode" => $kode, 
				"nama" => $nama, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pengawasan_tipe_sub", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Sub Tipe Pengawasan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/sub_tipe_pengawasan');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Sub Tipe Pengawasan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/sub_tipe_pengawasan');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_tipe_sub");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		$list_tipe_pengawasan[''] = 'Pilih Tipe Pengawasan';
		$query_tipe_pengawasan = $this->db->query("SELECT * FROM z_parameter_pengawasan_tipe WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_tipe_pengawasan as $row) { $list_tipe_pengawasan[$row->id] = $row->nama; }
		Template::set('list_tipe_pengawasan', $list_tipe_pengawasan);
		Template::set('toolbar_title','Ubah Data Sub Tipe Pengawasan');
		Template::render();
	}

	public function sub_tipe_pengawasan_delete() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Sub_tipe_pengawasan');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pengawasan_tipe_sub", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Sub Tipe Pengawasan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/sub_tipe_pengawasan');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Sub Tipe Pengawasan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/sub_tipe_pengawasan');
		}
	}

	public function kelompok_temuan() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kelompok_temuan');
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_kelompok_temuan");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Kelompok Temuan');
		Template::render();
	}

	public function kelompok_temuan_add() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kelompok_temuan');
		if ($this->input->post('submit')) 
		{
			$kode = $this->input->post('kode');
			$nama = $this->input->post('nama');
			$kategori = $this->input->post('kategori');
			$data = array(
				"kode" => $kode, 
				"nama" => $nama, 
				"kategori" => $kategori,
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pengawasan_kelompok_temuan', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Kelompok Temuan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/kelompok_temuan');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Kelompok Temuan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/kelompok_temuan');
			}
		}
		Template::set('toolbar_title','Tambah Data Kelompok Temuan');
		Template::render();
	}

	public function kelompok_temuan_edit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kelompok_temuan');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$kode = $this->input->post('kode');
			$nama = $this->input->post('nama');
			$kategori = $this->input->post('kategori');
			$data = array(
				"kode" => $kode, 
				"nama" => $nama, 
				"kategori" => $kategori,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pengawasan_kelompok_temuan", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Kelompok Temuan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/kelompok_temuan');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Kelompok Temuan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/kelompok_temuan');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_kelompok_temuan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Kelompok Temuan');
		Template::render();
	}

	public function kelompok_temuan_delete() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kelompok_temuan');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pengawasan_kelompok_temuan", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Kelompok Temuan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/kelompok_temuan');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Kelompok Temuan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/kelompok_temuan');
		}
	}

	public function sub_kelompok_temuan() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Sub_kelompok_temuan');
		$this->db->select("a.*, b.nama as kelompok_temuan", false);
        $this->db->from("z_parameter_pengawasan_kelompok_temuan_sub a");
        $this->db->join("z_parameter_pengawasan_kelompok_temuan b", "a.kode_kelompok = b.kode AND a.kategori = b.kategori AND b.deleted = 0", "LEFT");
        $this->db->where("a.deleted", 0);
        $this->db->order_by("a.kategori DESC, a.kode_kelompok ASC, a.kode ASC");
        $result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Sub Kelompok Temuan');
		Template::render();
	}

	public function sub_kelompok_temuan_add() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Sub_kelompok_temuan');
		if ($this->input->post('submit')) 
		{
			$kode_kelompok = $this->input->post('kode_kelompok');
			$kode = $this->input->post('kode');
			$nama = $this->input->post('nama');
			$kategori = $this->input->post('kategori');
			$data = array(
				"kode_kelompok" => $kode_kelompok, 
				"kode" => $kode, 
				"nama" => $nama, 
				"kategori" => $kategori,
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pengawasan_kelompok_temuan_sub', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Sub Kelompok Temuan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/sub_kelompok_temuan');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Sub Kelompok Temuan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/sub_kelompok_temuan');
			}
		}
		$list_kelompok_temuan[''] = 'Pilih Kelompok Temuan';
		$query_kelompok_temuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_kelompok_temuan as $row) { $list_kelompok_temuan[$row->id] = $row->nama; }
		Template::set('list_kelompok_temuan', $list_kelompok_temuan);
		Template::set('toolbar_title','Tambah Data Sub Kelompok Temuan');
		Template::render();
	}

	public function sub_kelompok_temuan_edit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Sub_kelompok_temuan');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$kode_kelompok = $this->input->post('kode_kelompok');
			$kode = $this->input->post('kode');
			$nama = $this->input->post('nama');
			$kategori = $this->input->post('kategori');
			$data = array(
				"kode_kelompok" => $kode_kelompok, 
				"kode" => $kode, 
				"nama" => $nama, 
				"kategori" => $kategori,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pengawasan_kelompok_temuan_sub", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Sub Kelompok Temuan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/sub_kelompok_temuan');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Sub Kelompok Temuan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/sub_kelompok_temuan');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_kelompok_temuan_sub");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		$list_kelompok_temuan[''] = 'Pilih Kelompok Temuan';
		$query_kelompok_temuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_kelompok_temuan as $row) { $list_kelompok_temuan[$row->id] = $row->nama; }
		Template::set('list_kelompok_temuan', $list_kelompok_temuan);
		Template::set('toolbar_title','Ubah Data Sub Kelompok Temuan');
		Template::render();
	}

	public function sub_kelompok_temuan_delete() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Sub_kelompok_temuan');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pengawasan_kelompok_temuan_sub", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Sub Kelompok Temuan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/sub_kelompok_temuan');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Sub Kelompok Temuan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/sub_kelompok_temuan');
		}
	}

	public function jenis_temuan() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Jenis_temuan');
		$this->db->select("a.*, b.nama as kelompok_temuan, c.nama as kelompok_sub_temuan", false);
        $this->db->from("z_parameter_pengawasan_kelompok_temuan_jenis a");
        $this->db->join("z_parameter_pengawasan_kelompok_temuan b", "a.kode_kelompok = b.kode AND a.kategori = b.kategori AND b.deleted = 0", "LEFT");
        $this->db->join("z_parameter_pengawasan_kelompok_temuan_sub c", "a.kode_kelompok = c.kode_kelompok AND a.kode_sub_kelompok = c.kode AND a.kategori = c.kategori AND c.deleted = 0", "LEFT");
        $this->db->where("a.deleted", 0);
        $this->db->group_by("a.id");
        $this->db->order_by("a.kategori DESC, a.kode_kelompok ASC, a.kode_sub_kelompok ASC, a.kode ASC");
        $result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Jenis Temuan');
		Template::render();
	}

	public function jenis_temuan_add() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Jenis_temuan');
		if ($this->input->post('submit')) 
		{
			$kode_kelompok = $this->input->post('kode_kelompok');
			$kode_sub_kelompok = $this->input->post('kode_sub_kelompok');
			$kode = $this->input->post('kode');
			$nama = $this->input->post('nama');
			$kategori = $this->input->post('kategori');
			$data = array(
				"kode_kelompok" => $kode_kelompok, 
				"kode_sub_kelompok" => $kode_sub_kelompok, 
				"kode" => $kode, 
				"nama" => $nama, 
				"kategori" => $kategori,
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pengawasan_kelompok_temuan_jenis', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Jenis Temuan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_temuan');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Jenis Temuan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_temuan');
			}
		}
		$list_kelompok_temuan[''] = 'Pilih Kelompok Temuan';
		$query_kelompok_temuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_kelompok_temuan as $row) { $list_kelompok_temuan[$row->id] = $row->nama; }
		Template::set('list_kelompok_temuan', $list_kelompok_temuan);
		$list_sub_kelompok_temuan[''] = 'Pilih Sub Kelompok Temuan';
		Template::set('list_sub_kelompok_temuan', $list_sub_kelompok_temuan);
		Template::set('toolbar_title','Tambah Data Jenis Temuan');
		Template::render();
	}

	public function jenis_temuan_edit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Jenis_temuan');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$kode_kelompok = $this->input->post('kode_kelompok');
			$kode_sub_kelompok = $this->input->post('kode_sub_kelompok');
			$kode = $this->input->post('kode');
			$nama = $this->input->post('nama');
			$kategori = $this->input->post('kategori');
			$data = array(
				"kode_kelompok" => $kode_kelompok, 
				"kode_sub_kelompok" => $kode_sub_kelompok, 
				"kode" => $kode, 
				"nama" => $nama, 
				"kategori" => $kategori,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pengawasan_kelompok_temuan_jenis", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Jenis Temuan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_temuan');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Jenis Temuan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_temuan');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_kelompok_temuan_jenis");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		$list_kelompok_temuan[''] = 'Pilih Kelompok Temuan';
		$query_kelompok_temuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_kelompok_temuan as $row) { $list_kelompok_temuan[$row->id] = $row->nama; }
		Template::set('list_kelompok_temuan', $list_kelompok_temuan);

		$list_sub_kelompok_temuan[''] = 'Pilih Sub Kelompok Temuan';
		$query_sub_kelompok_temuan = $this->db->query("SELECT * FROM z_parameter_pengawasan_kelompok_temuan_sub WHERE deleted = 0 AND kode_kelompok = '$detail->kode_kelompok' ORDER BY nama")->result();
		foreach ($query_sub_kelompok_temuan as $row) { $list_sub_kelompok_temuan[$row->id] = $row->nama; }
		Template::set('list_sub_kelompok_temuan', $list_sub_kelompok_temuan);

		Template::set('toolbar_title','Ubah Data Jenis Temuan');
		Template::render();
	}

	public function jenis_temuan_delete() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Jenis_temuan');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pengawasan_kelompok_temuan_jenis", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Jenis Temuan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_temuan');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Jenis Temuan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_temuan');
		}
	}

	public function get_sub_kelompok_temuan()
	{
		$kode_kelompok = $this->input->post('kode_kelompok');
		$this->db->select('*');
		$this->db->from('z_parameter_pengawasan_kelompok_temuan_sub');
		$this->db->where('kode_kelompok', $kode_kelompok);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		Template::set('data',$data);
		Template::render('ajax');
	}

	public function kode_penyebab() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kode_penyebab');
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_penyebab");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Kode Penyebab');
		Template::render();
	}

	public function kode_penyebab_add() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kode_penyebab');
		if ($this->input->post('submit')) 
		{
			$kode = $this->input->post('kode');
			$keterangan = $this->input->post('keterangan');
			$data = array(
				"kode" => $kode, 
				"keterangan" => $keterangan, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pengawasan_penyebab', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Kode Penyebab', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/kode_penyebab');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Kode Penyebab', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/kode_penyebab');
			}
		}
		Template::set('toolbar_title','Tambah Data Kode Penyebab');
		Template::render();
	}

	public function kode_penyebab_edit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kode_penyebab');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$kode = $this->input->post('kode');
			$keterangan = $this->input->post('keterangan');
			$data = array(
				"kode" => $kode, 
				"keterangan" => $keterangan, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pengawasan_penyebab", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Kode Penyebab', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/kode_penyebab');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Kode Penyebab', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/kode_penyebab');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_penyebab");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Kode Penyebab');
		Template::render();
	}

	public function kode_penyebab_delete() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kode_penyebab');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pengawasan_penyebab", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Kode Penyebab', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/kode_penyebab');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Kode Penyebab', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/kode_penyebab');
		}
	}

	public function kelompok_rekomendasi() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kelompok_rekomendasi');
        $this->db->select("*", false);
        $this->db->from("z_parameter_pengawasan_kelompok_rekomendasi");
        $this->db->where("deleted", 0);
        $this->db->order_by("kategori DESC, kode ASC");
        $result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Kelompok Rekomendasi');
		Template::render();
	}

	public function kelompok_rekomendasi_add() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kelompok_rekomendasi');
		if ($this->input->post('submit')) 
		{
			$kode = $this->input->post('kode');
			$keterangan = $this->input->post('keterangan');
			$kategori = $this->input->post('kategori');
			$data = array(
				"kode" => $kode, 
				"keterangan" => $keterangan, 
				"kategori" => $kategori,
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pengawasan_kelompok_rekomendasi', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Kelompok Rekomendasi', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/kelompok_rekomendasi');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Kelompok Rekomendasi', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/kelompok_rekomendasi');
			}
		}
		Template::set('toolbar_title','Tambah Data Kelompok Rekomendasi');
		Template::render();
	}

	public function kelompok_rekomendasi_edit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kelompok_rekomendasi');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$kode = $this->input->post('kode');
			$keterangan = $this->input->post('keterangan');
			$kategori = $this->input->post('kategori');
			$data = array(
				"kode" => $kode, 
				"keterangan" => $keterangan, 
				"kategori" => $kategori,
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pengawasan_kelompok_rekomendasi", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Kelompok Rekomendasi', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/kelompok_rekomendasi');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Kelompok Rekomendasi', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/kelompok_rekomendasi');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_kelompok_rekomendasi");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Kelompok Rekomendasi');
		Template::render();
	}

	public function kelompok_rekomendasi_delete() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kelompok_rekomendasi');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pengawasan_kelompok_rekomendasi", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Kelompok Rekomendasi', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/kelompok_rekomendasi');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Kelompok Rekomendasi', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/kelompok_rekomendasi');
		}
	}

	public function kategori_referensi_audit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kategori_referensi_audit');
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_kategori_ref_audit");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Kategori Ref Audit');
		Template::render();
	}

	public function kategori_referensi_audit_add() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kategori_referensi_audit');
		if ($this->input->post('submit')) 
		{
			$nama = $this->input->post('nama');
			$data = array(
				"nama" => $nama, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pengawasan_kategori_ref_audit', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Kategori Ref Audit', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/kategori_referensi_audit');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Kategori Ref Audit', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/kategori_referensi_audit');
			}
		}
		Template::set('toolbar_title','Tambah Data Kategori Ref Audit');
		Template::render();
	}

	public function kategori_referensi_audit_edit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kategori_referensi_audit');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$nama = $this->input->post('nama');
			$data = array(
				"nama" => $nama, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pengawasan_kategori_ref_audit", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Kategori Ref Audit', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/kategori_referensi_audit');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Kategori Ref Audit', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/kategori_referensi_audit');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_kategori_ref_audit");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Kategori Ref Audit');
		Template::render();
	}

	public function kategori_referensi_audit_delete() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Kategori_referensi_audit');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pengawasan_kategori_ref_audit", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Kategori Ref Audit', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/kategori_referensi_audit');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Kategori Ref Audit', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/kategori_referensi_audit');
		}
	}

	public function status_tindak_lanjut() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Status_tindak_lanjut');
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_kategori_status_tl");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Status TL');
		Template::render();
	}

	public function status_tindak_lanjut_add() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Status_tindak_lanjut');
		if ($this->input->post('submit')) 
		{
			$nama = $this->input->post('nama');
			$data = array(
				"nama" => $nama, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pengawasan_kategori_status_tl', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Status TL', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/status_tindak_lanjut');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Status TL', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/status_tindak_lanjut');
			}
		}
		Template::set('toolbar_title','Tambah Data Status TL');
		Template::render();
	}

	public function status_tindak_lanjut_edit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Status_tindak_lanjut');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$nama = $this->input->post('nama');
			$data = array(
				"nama" => $nama, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pengawasan_kategori_status_tl", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Status TL', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/status_tindak_lanjut');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Status TL', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/status_tindak_lanjut');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_kategori_status_tl");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Status TL');
		Template::render();
	}

	public function status_tindak_lanjut_delete() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Status_tindak_lanjut');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pengawasan_kategori_status_tl", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Status TL', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/status_tindak_lanjut');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Status TL', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/status_tindak_lanjut');
		}
	}

	public function hari_libur() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Hari_libur');
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_hari_libur");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Hari Libur');
		Template::render();
	}

	public function hari_libur_add() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Hari_libur');
		if ($this->input->post('submit')) 
		{
			$tanggal = $this->input->post('tanggal');
			$keterangan = $this->input->post('keterangan');
			$data = array(
				"tanggal" => $tanggal, 
				"keterangan" => $keterangan, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pengawasan_hari_libur', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Hari Libur', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/hari_libur');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Hari Libur', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/hari_libur');
			}
		}
		Template::set('toolbar_title','Tambah Data Hari Libur');
		Template::render();
	}

	public function hari_libur_edit() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Hari_libur');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$tanggal = $this->input->post('tanggal');
			$keterangan = $this->input->post('keterangan');
			$data = array(
				"tanggal" => $tanggal, 
				"keterangan" => $keterangan, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pengawasan_hari_libur", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Hari Libur', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/hari_libur');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Hari Libur', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/hari_libur');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pengawasan_hari_libur");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Hari Libur');
		Template::render();
	}

	public function hari_libur_delete() 
	{
		$this->auth->restrict('Parameter.Pengawasan.Hari_libur');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pengawasan_hari_libur", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Hari Libur', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/hari_libur');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Hari Libur', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/hari_libur');
		}
	}
}