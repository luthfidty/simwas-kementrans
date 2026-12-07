<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pegawai extends Cms_Controller {

	var $module_path = '/parameter';
	var $controller_path = '/pegawai';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		redirect('parameter');
	}
	
	//--------------------------------------------------------------------

	public function index() 
	{
		Template::render();
	}

	public function akses_daftar_hadir() 
	{
		$this->auth->restrict('Parameter.Pegawai.Akses_daftar_hadir');
		$this->db->select("a.*, b.nama, c.nama as bidang", false);
		$this->db->from("z_daftar_hadir_akses a");
		$this->db->join("z_manajemen_auditor b", "a.users_id = b.users_id AND b.deleted = 0 AND b.users_id != 0");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c", "a.pelaksana_bidang_id = c.id AND c.deleted = 0", "LEFT");
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Akses Daftar Hadir');
		Template::render();
	}

	public function akses_daftar_hadir_manage() 
	{
		$this->auth->restrict('Parameter.Pegawai.Akses_daftar_hadir');
		$id = $this->uri->segment(4);

		$this->db->select("*", false);
		$this->db->from("z_daftar_hadir_akses");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);

		$list_pegawai[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->users_id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		$list_bidang[''] = 'Pilih Bagian';
		$query_bidang = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat_bidang WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_bidang as $row) { $list_bidang[$row->id] = $row->nama; }
		Template::set('list_bidang', $list_bidang);

		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$pelaksana_bidang_id = $this->input->post('pelaksana_bidang_id');
			$users_id = $this->input->post('users_id');
			$data = array(
				"pelaksana_bidang_id" => $pelaksana_bidang_id, 
				"users_id" => $users_id, 
			);
			if ($id != '') {
				$data['modified_by'] = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on'] = date('Y-m-d H:i:s', time());

				$this->db->where("id", $id);
				$hasil = $this->db->update('z_daftar_hadir_akses', $data);
			} else {
				$data['created_by'] = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on'] = date('Y-m-d H:i:s', time());

				$hasil = $this->db->insert('z_daftar_hadir_akses', $data);
			}

			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Akses Daftar Hadir', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/akses_daftar_hadir');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Akses Daftar Hadir', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/akses_daftar_hadir');
			}
		}
		Template::set('toolbar_title','Kelola Akses Daftar Hadir');
		Template::render();
	}

	public function akses_daftar_hadir_delete() 
	{
		$this->auth->restrict('Parameter.Pegawai.Akses_daftar_hadir');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_daftar_hadir_akses", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Akses Daftar Hadir', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/akses_daftar_hadir');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Akses Daftar Hadir', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/akses_daftar_hadir');
		}
	}

	public function jenis_pelatihan() 
	{
		$this->auth->restrict('Parameter.Pegawai.Jenis_pelatihan');
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_jenis_pelatihan");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Jenis Pelatihan');
		Template::render();
	}

	public function jenis_pelatihan_add() 
	{
		$this->auth->restrict('Parameter.Pegawai.Jenis_pelatihan');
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
			$hasil = $this->db->insert('z_parameter_pegawai_jenis_pelatihan', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Jenis Pelatihan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_pelatihan');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Jenis Pelatihan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_pelatihan');
			}
		}
		Template::set('toolbar_title','Tambah Data Jenis Pelatihan');
		Template::render();
	}

	public function jenis_pelatihan_edit() 
	{
		$this->auth->restrict('Parameter.Pegawai.Jenis_pelatihan');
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
			$hasil = $this->db->update("z_parameter_pegawai_jenis_pelatihan", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Jenis Pelatihan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_pelatihan');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Jenis Pelatihan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_pelatihan');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_jenis_pelatihan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Jenis Pelatihan');
		Template::render();
	}

	public function jenis_pelatihan_delete() 
	{
		$this->auth->restrict('Parameter.Pegawai.Jenis_pelatihan');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pegawai_jenis_pelatihan", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Jenis Pelatihan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_pelatihan');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Jenis Pelatihan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_pelatihan');
		}
	}

	public function inspektorat() 
	{
		$this->auth->restrict('Parameter.Pegawai.Inspektorat');
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Inspektorat');
		Template::render();
	}

	public function inspektorat_add() 
	{
		$this->auth->restrict('Parameter.Pegawai.Inspektorat');
		if ($this->input->post('submit')) 
		{
			$kode = $this->input->post('kode');
			$nama = $this->input->post('nama');
			$data = array(
				"kode" => $kode, 
				"nama" => $nama, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pegawai_inspektorat', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Inspektorat', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/inspektorat');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Inspektorat', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/inspektorat');
			}
		}
		Template::set('toolbar_title','Tambah Data Inspektorat');
		Template::render();
	}

	public function inspektorat_edit() 
	{
		$this->auth->restrict('Parameter.Pegawai.Inspektorat');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$kode = $this->input->post('kode');
			$nama = $this->input->post('nama');
			$data = array(
				"kode" => $kode, 
				"nama" => $nama, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pegawai_inspektorat", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Inspektorat', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/inspektorat');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Inspektorat', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/inspektorat');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Inspektorat');
		Template::render();
	}

	public function inspektorat_delete() 
	{
		$this->auth->restrict('Parameter.Pegawai.Inspektorat');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pegawai_inspektorat", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Inspektorat', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/inspektorat');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Inspektorat', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/inspektorat');
		}
	}

	public function golongan_pangkat() 
	{
		$this->auth->restrict('Parameter.Pegawai.Golongan_pangkat');
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_golongan_pangkat");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Golongan / Pangkat');
		Template::render();
	}

	public function golongan_pangkat_add() 
	{
		$this->auth->restrict('Parameter.Pegawai.Golongan_pangkat');
		if ($this->input->post('submit')) 
		{
			$golongan = $this->input->post('golongan');
			$pangkat = $this->input->post('pangkat');
			$data = array(
				"golongan" => $golongan, 
				"pangkat" => $pangkat, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pegawai_golongan_pangkat', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Golongan / Pangkat', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/golongan_pangkat');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Golongan / Pangkat', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/golongan_pangkat');
			}
		}
		Template::set('toolbar_title','Tambah Data Golongan / Pangkat');
		Template::render();
	}

	public function golongan_pangkat_edit() 
	{
		$this->auth->restrict('Parameter.Pegawai.Golongan_pangkat');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$golongan = $this->input->post('golongan');
			$pangkat = $this->input->post('pangkat');
			$data = array(
				"golongan" => $golongan, 
				"pangkat" => $pangkat, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pegawai_golongan_pangkat", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Golongan / Pangkat', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/golongan_pangkat');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Golongan / Pangkat', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/golongan_pangkat');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_golongan_pangkat");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);
		Template::set('toolbar_title','Ubah Data Golongan / Pangkat');
		Template::render();
	}

	public function golongan_pangkat_delete() 
	{
		$this->auth->restrict('Parameter.Pegawai.Golongan_pangkat');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pegawai_golongan_pangkat", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Golongan / Pangkat', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/golongan_pangkat');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Golongan / Pangkat', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/golongan_pangkat');
		}
	}

	public function jenis_jabatan() 
	{
		$this->auth->restrict('Parameter.Pegawai.Jenis_jabatan');
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_jabatan");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result',$result);
		Template::set('toolbar_title','Daftar Jenis Jabatan');
		Template::render();
	}

	public function jenis_jabatan_add() 
	{
		$this->auth->restrict('Parameter.Pegawai.Jenis_jabatan');
		if ($this->input->post('submit')) 
		{
			$jenis = $this->input->post('jenis');
			$nama = $this->input->post('nama');
			$urutan = $this->input->post('urutan');
			$data = array(
				"jenis" => $jenis, 
				"nama" => $nama, 
				"urutan" => $urutan, 
				"created_by"       => $this->auth->user_id(),
				"created_username" => $this->auth->user_name(),
				"created_on"       => date('Y-m-d H:i:s', time())
			);
			$hasil = $this->db->insert('z_parameter_pegawai_jabatan', $data);
			if($hasil)
			{
				Template::set_message('Berhasil Menambahkan Data Parameter Jenis Jabatan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_jabatan');
			}	
			else
			{
				Template::set_message('Gagal Menambahkan Data Parameter Jenis Jabatan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_jabatan');
			}
		}
		$list_jenis = array(
			'' => 'Pilih Jenis', 
			'Struktural' => 'Struktural', 
			'Fungsional' => 'Fungsional', 
		);
		Template::set('list_jenis', $list_jenis);
		Template::set('toolbar_title','Tambah Data Jenis Jabatan');
		Template::render();
	}

	public function jenis_jabatan_edit() 
	{
		$this->auth->restrict('Parameter.Pegawai.Jenis_jabatan');
		if ($this->input->post('submit')) 
		{
			$id = $this->input->post('id');
			$jenis = $this->input->post('jenis');
			$nama = $this->input->post('nama');
			$urutan = $this->input->post('urutan');
			$data = array(
				"jenis" => $jenis, 
				"nama" => $nama, 
				"urutan" => $urutan, 
				"modified_by"       => $this->auth->user_id(),
				"modified_username" => $this->auth->user_name(),
				"modified_on"       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_pegawai_jabatan", $data); 
			if($hasil)
			{
				Template::set_message('Berhasil Merubah Data Parameter Jenis Jabatan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_jabatan');
			}	
			else
			{
				Template::set_message('Gagal Merubah Data Parameter Jenis Jabatan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_jabatan');
			}
		}
		$id = $this->uri->segment(4);
		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_jabatan");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$detail = $this->db->get()->row();
		Template::set('detail',$detail);

		$list_jenis = array(
			'' => 'Pilih Jenis', 
			'Struktural' => 'Struktural', 
			'Fungsional' => 'Fungsional', 
		);
		Template::set('list_jenis', $list_jenis);

		Template::set('toolbar_title','Ubah Data Jenis Jabatan');
		Template::render();
	}

	public function jenis_jabatan_delete() 
	{
		$this->auth->restrict('Parameter.Pegawai.Jenis_jabatan');
		$id = $this->uri->segment(4);
		$data = array(
			"deleted" => 1, 
			"modified_by"       => $this->auth->user_id(),
			"modified_username" => $this->auth->user_name(),
			"modified_on"       => date('Y-m-d H:i:s', time())
		);
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_pegawai_jabatan", $data); 
		if($hasil)
		{
			Template::set_message('Berhasil Menghapus Data Parameter Jenis Jabatan', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_jabatan');
		}	
		else
		{
			Template::set_message('Gagal Menghapus Data Parameter Jenis Jabatan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_jabatan');
		}
	}
}