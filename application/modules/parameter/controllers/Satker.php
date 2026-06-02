<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Satker extends Cms_Controller {

	var $module_path = '/parameter';
	var $controller_path = '/satker';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
	}
	
	//--------------------------------------------------------------------

	public function index() 
	{
		Template::render();
		Template::set('toolbar_title','Dashboard');
	}

	public function provinsi() 
	{
		$this->auth->restrict('Parameter.Satker.Provinsi');
		$this->db->select("*", false);
		$this->db->from("z_parameter_satker_provinsi");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Provinsi');
		Template::render();
	}

	public function provinsi_add() 
	{
		$this->auth->restrict('Parameter.Satker.Provinsi');
		if ($this->input->post('submit')) 
		{
			$nama = $this->input->post('nama');
			$data = array(
				"nama" => $nama, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_satker_provinsi', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Provinsi', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/provinsi');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Provinsi', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/provinsi');
			}
		}
		Template::set('toolbar_title','Tambah Data Provinsi');
		Template::render();
	}

	public function provinsi_edit() 
	{
		$this->auth->restrict('Parameter.Satker.Provinsi');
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
			$hasil = $this->db->update("z_parameter_satker_provinsi", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Provinsi', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/provinsi');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Provinsi', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/provinsi');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_satker_provinsi");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Provinsi');
		Template::render();
	}

	public function provinsi_delete() 
	{
		$this->auth->restrict('Parameter.Satker.Provinsi');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_satker_provinsi", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Provinsi', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/provinsi');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Provinsi', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/provinsi');
		}
	}

	public function kabupaten_kota() 
	{
		$this->auth->restrict('Parameter.Satker.Kabupaten_kota');
		$this->db->select("a.*, b.nama as nama_provinsi", false);
		$this->db->from("z_parameter_satker_kabkota a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id");
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Kabupaten / Kota');
		Template::render();
	}

	public function kabupaten_kota_add() 
	{
		$this->auth->restrict('Parameter.Satker.Kabupaten_kota');
		if ($this->input->post('submit')) 
		{
			$provinsi_id = $this->input->post('provinsi_id');
			$nama = $this->input->post('nama');
			$data = array(
				"provinsi_id" => $provinsi_id, 
				"nama" => $nama, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_satker_kabkota', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Kabupaten / Kota', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/kabupaten_kota');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Kabupaten / Kota', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/kabupaten_kota');
			}
		}
		$list_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);
		Template::set('toolbar_title','Tambah Data Kabupaten / Kota');
		Template::render();
	}

	public function kabupaten_kota_edit() 
	{
		$this->auth->restrict('Parameter.Satker.Kabupaten_kota');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$provinsi_id = $this->input->post('provinsi_id');
			$nama = $this->input->post('nama');
			$data = array(
				"provinsi_id" => $provinsi_id, 
				"nama" => $nama, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_satker_kabkota", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Kabupaten / Kota', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/kabupaten_kota');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Kabupaten / Kota', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/kabupaten_kota');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_satker_kabkota");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);

		$list_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		Template::set('toolbar_title','Ubah Data Kabupaten / Kota');
		Template::render();
	}

	public function kabupaten_kota_delete() 
	{
		$this->auth->restrict('Parameter.Satker.Kabupaten_kota');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_satker_kabkota", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Kabupaten / Kota', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/kabupaten_kota');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Kabupaten / Kota', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/kabupaten_kota');
		}
	}

	public function tujuan() 
	{
		$this->auth->restrict('Parameter.Satker.Tujuan');
		$this->db->select("a.*, b.nama as nama_provinsi, c.nama as kabkota", false);
		$this->db->from("z_parameter_satker_tujuan a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Tujuan');
		Template::render();
	}

	public function tujuan_add() 
	{
		$this->auth->restrict('Parameter.Satker.Tujuan');
		if ($this->input->post('submit')) 
		{
			$provinsi_id = $this->input->post('provinsi_id');
			$kabkota_id  = $this->input->post('kabkota_id');
			$kode_tujuan = $this->input->post('kode_tujuan');
			$lokasi = $this->input->post('lokasi');
			$data = array(
				"provinsi_id" => $provinsi_id, 
				"kabkota_id"  => $kabkota_id, 
				"kode_tujuan" => $kode_tujuan, 
				"lokasi" 	  => $lokasi, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_satker_tujuan', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Tujuan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/tujuan');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Tujuan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/tujuan');
			}
		}
		$list_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		$list_kabkota['0'] = 'Pilih Kab/Kota';
		Template::set('list_kabkota', $list_kabkota);

		// $list_kabkota[''] = 'Pilih Kab/Kota';
		// $query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 ORDER BY nama")->result();
		// foreach ($query_provinsi as $row) { $list_kabkota[$row->id] = $row->nama; }
		// Template::set('list_kabkota', $list_kabkota);

		$list_lokasi = array(
			'' => 'Pilih Lokasi', 
			'Daerah' => 'Daerah', 
			'Pusat' => 'Pusat', 
		);
		Template::set('list_lokasi', $list_lokasi);
		Template::set('toolbar_title','Tambah Data Tujuan');
		Template::render();
	}

	public function tujuan_edit() 
	{
		$this->auth->restrict('Parameter.Satker.Tujuan');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$provinsi_id = $this->input->post('provinsi_id');
			$kabkota_id  = $this->input->post('kabkota_id');
			$kode_tujuan = $this->input->post('kode_tujuan');
			$lokasi = $this->input->post('lokasi');
			$data = array(
				"provinsi_id" => $provinsi_id, 
				"kabkota_id"  => $kabkota_id, 
				"kode_tujuan" => $kode_tujuan, 
				"lokasi" 	  => $lokasi, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_satker_tujuan", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Tujuan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/tujuan');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Tujuan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/tujuan');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_satker_tujuan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);

		$list_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		$list_kabkota[''] = 'Pilih Kab/Kota';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$detail->provinsi_id' ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_kabkota[$row->id] = $row->nama; }
		Template::set('list_kabkota', $list_kabkota);

		$list_lokasi = array(
			'' => 'Pilih Lokasi', 
			'Daerah' => 'Daerah', 
			'Pusat' => 'Pusat', 
		);
		Template::set('list_lokasi', $list_lokasi);

		Template::set('toolbar_title','Ubah Data Tujuan');
		Template::render();
	}

	public function tujuan_delete() 
	{
		$this->auth->restrict('Parameter.Satker.Tujuan');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_satker_tujuan", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Tujuan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/tujuan');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Tujuan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/tujuan');
		}
	}

	public function get_kabkota()
	{
		$provinsi_id = $this->input->post('provinsi_id');
		$this->db->select('*');
		$this->db->from('z_parameter_satker_kabkota');
		$this->db->where('provinsi_id', $provinsi_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		Template::set('data',$data);
		die(json_encode($data));
	}

	public function jabatan() 
	{
		$this->auth->restrict('Parameter.Satker.Jabatan');
		$this->db->select("*", false);
		$this->db->from("z_parameter_satker_jabatan");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Jabatan Satuan Kerja');
		Template::render();
	}

	public function jabatan_add() 
	{
		$this->auth->restrict('Parameter.Satker.Jabatan');
		if ($this->input->post('submit')) 
		{
			$nama = $this->input->post('nama');
			$urutan = $this->input->post('urutan');
			$data = array(
				"nama" => $nama, 
				"urutan" => $urutan, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_satker_jabatan', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Jabatan Satker', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jabatan');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Jabatan Satker', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jabatan');
			}
		}
		Template::set('toolbar_title','Tambah Data Jabatan Satker');
		Template::render();
	}

	public function jabatan_edit() 
	{
		$this->auth->restrict('Parameter.Satker.Jabatan');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$nama = $this->input->post('nama');
			$urutan = $this->input->post('urutan');
			$data = array(
				"nama" => $nama, 
				"urutan" => $urutan, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_satker_jabatan", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Jabatan Satker', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jabatan');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Jabatan Satker', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jabatan');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_satker_jabatan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Jabatan Satuan Kerja');
		Template::render();
	}

	public function jabatan_delete() 
	{
		$this->auth->restrict('Parameter.Satker.Jabatan');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_satker_jabatan", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Jabatan Satker', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/jabatan');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Jabatan Satker', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/jabatan');
		}
	}

	public function unit_eselon_i() 
	{
		$this->auth->restrict('Parameter.Satker.Unit_eselon_i');
		$this->db->select("*", false);
		$this->db->from("z_parameter_satker_unit_eselon1");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Unit Eselon I');
		Template::render();
	}

	public function unit_eselon_i_add() 
	{
		$this->auth->restrict('Parameter.Satker.Unit_eselon_i');
		if ($this->input->post('submit')) 
		{
			$nama = $this->input->post('nama');
			$data = array(
				"nama" => $nama, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_satker_unit_eselon1', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Unit Eselon I', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/unit_eselon_i');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Unit Eselon I', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/unit_eselon_i');
			}
		}
		Template::set('toolbar_title','Tambah Data Unit Eselon I');
		Template::render();
	}

	public function unit_eselon_i_edit() 
	{
		$this->auth->restrict('Parameter.Satker.Unit_eselon_i');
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
			$hasil = $this->db->update("z_parameter_satker_unit_eselon1", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Unit Eselon I', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/unit_eselon_i');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Unit Eselon I', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/unit_eselon_i');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_satker_unit_eselon1");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Unit Eselon I');
		Template::render();
	}

	public function unit_eselon_i_delete() 
	{
		$this->auth->restrict('Parameter.Satker.Unit_eselon_i');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_satker_unit_eselon1", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Unit Eselon I', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/unit_eselon_i');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Unit Eselon I', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/unit_eselon_i');
		}
	}

}