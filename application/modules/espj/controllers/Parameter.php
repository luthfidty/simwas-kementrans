<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter extends Cms_Controller {

	var $module_path = '/espj';
	var $controller_path = '/parameter';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('parameter_sbm_honorarium_narasumber_model', null, true);
		$this->load->model('parameter_sbm_honorarium_sk_model', null, true);
		$this->load->model('parameter_sbm_kategori_model', null, true);
		$this->load->model('parameter_sbm_kategori_detail_model', null, true);
		$this->load->model('parameter_master_bank_model', null, true);
		$this->load->model('parameter_spj_bank_account_model', null, true);
		$this->load->model('parameter_spj_npwp_model', null, true);
		$this->load->model('parameter_spj_jenis_belanja_model', null, true);
		$this->load->model('parameter_spj_jenis_belanja_sub_model', null, true);
		$this->load->model('parameter_spj_jenis_belanja_sub_detail_model', null, true);
		$this->load->model('parameter_spp_model', null, true);
		$this->load->model('parameter_spp_sub_model', null, true);
		$this->load->model('parameter_spp_sub_detail_model', null, true);
		$this->load->model('manajemen_supplier_model', null, true);
	}

	public function bank()
	{
		$this->auth->restrict('Espj.Parameter.Bank');

		$this->db->select("*", false);
		$this->db->from("z_parameter_bank");
		$this->db->where("deleted", 0);
		$this->db->order_by("kode");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Parameter Bank');
		Template::render();
	}

	public function bank_add()
	{
		$this->auth->restrict('Espj.Parameter.Bank');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_bank");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id      = $this->input->post('id');
			$kode    = $this->input->post('kode');
			$nama    = $this->input->post('nama');
			$alamat  = $this->input->post('alamat');
			$no_telp = $this->input->post('no_telp');
			$no_fax  = $this->input->post('no_fax');
			$website = $this->input->post('website');

			$data = array(
				"kode"    => $kode,
				"nama"    => $nama,
				"alamat"  => $alamat,
				"no_telp" => $no_telp,
				"no_fax"  => $no_fax,
				"website" => $website,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_bank", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Parameter Bank', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/bank');
				}
				else
				{
					Template::set_message('Gagal Merubah Parameter Bank', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/bank');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_master_bank_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Parameter Bank', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/bank');
				}
				else
				{
					Template::set_message('Gagal Menambah Parameter Bank', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/bank');
				}
			}
		}

		if ($detail)
		{
			Template::set('toolbar_title','Ubah Parameter Bank');
		}
		else
		{
			Template::set('toolbar_title','Tambah Parameter Bank');
		}
		Template::render();
	}

	public function bank_delete()
	{
		$this->auth->restrict('Espj.Parameter.Bank');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_bank");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_bank", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Parameter Bank', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/bank');
			}
			else
			{
				Template::set_message('Gagal Menghapus Parameter Bank', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/bank');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Parameter Bank', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/bank');
		}
	}

	public function bank_account()
	{
		$this->auth->restrict('Espj.Parameter.Bank_account');

		$this->db->select("a.*, b.nama as user_nama, c.nama as bank_nama", false);
		$this->db->from("z_parameter_spj_bank_account a");
		$this->db->join("z_manajemen_auditor b","a.users_id = b.users_id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_bank c","a.bank_id = c.id AND c.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.account_name");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Master Bank Pegawai');
		Template::render();
	}

	public function bank_account_add()
	{
		$this->auth->restrict('Espj.Parameter.Bank_account');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_bank_account");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$list_pegawai['0'] = 'Pilih User Simwas';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->users_id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		$list_bank[''] = 'Pilih Bank';
		$query_bank = $this->db->query("SELECT * FROM z_parameter_bank WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_bank as $row) { $list_bank[$row->id] = $row->nama; }
		Template::set('list_bank', $list_bank);

		if ($this->input->post('submit'))
		{
			$id                = $this->input->post('id');
			$users_id          = $this->input->post('users_id');
			$bank_id           = $this->input->post('bank_id');
			$account_number    = $this->input->post('account_number');
			$account_name      = $this->input->post('account_name');
			$email             = $this->input->post('email');
			
			$data = array(
				"users_id"    	 => $users_id,
				"bank_id"    	 => $bank_id,
				"account_number" => $account_number,
				"account_name" 	 => $account_name,
				"email"  		 => $email,
			);

			if ($id != '') {
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_spj_bank_account", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Master Bank Pegawai', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/bank_account');
				}
				else
				{
					Template::set_message('Gagal Merubah Master Bank Pegawai', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/bank_account');
				}
			} else {
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_spj_bank_account_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Master Bank Pegawai', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/bank_account');
				}
				else
				{
					Template::set_message('Gagal Menambah Master Bank Pegawai', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/bank_account');
				}
			}
		}

		if ($detail) {
			Template::set('toolbar_title','Ubah Master Bank Pegawai');
		} else {
			Template::set('toolbar_title','Tambah Master Bank Pegawai');
		}
		Template::render();
	}

	public function bank_account_delete()
	{
		$this->auth->restrict('Espj.Parameter.Bank_account');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_bank_account");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_spj_bank_account", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Master Bank Pegawai', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/bank_account');
			}
			else
			{
				Template::set_message('Gagal Menghapus Master Bank Pegawai', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/bank_account');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Master Bank Pegawai', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/bank_account');
		}
	}

	public function npwp()
	{
		$this->auth->restrict('Espj.Parameter.Npwp');

		$this->db->select("a.*, b.nama as pegawai_nama", false);
		$this->db->from("z_parameter_spj_npwp a");
		$this->db->join("z_manajemen_auditor b","a.pegawai_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.nama");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Master NPWP Pegawai');
		Template::render();
	}

	public function npwp_add()
	{
		$this->auth->restrict('Espj.Parameter.Npwp');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_npwp");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$list_pegawai[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT id, nama FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

		if ($this->input->post('submit'))
		{
			$id          = $this->input->post('id');
			$pegawai_id  = $this->input->post('pegawai_id');
			$npwp_no     = $this->input->post('npwp_no');
			$npwp_nama   = $this->input->post('npwp_nama'); // hidden: diisi otomatis dari pilihan pegawai

			$data = array(
				"pegawai_id" => $pegawai_id,
				"npwp_no"    => $npwp_no,
				"npwp_nama"  => $npwp_nama,
			);

			if ($id != '') {
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_spj_npwp", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Master NPWP Pegawai', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/npwp');
				}
				else
				{
					Template::set_message('Gagal Merubah Master NPWP Pegawai', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/npwp');
				}
			} else {
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_spj_npwp_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Master NPWP Pegawai', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/npwp');
				}
				else
				{
					Template::set_message('Gagal Menambah Master NPWP Pegawai', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/npwp');
				}
			}
		}

		if ($detail) {
			Template::set('toolbar_title','Ubah Master NPWP Pegawai');
		} else {
			Template::set('toolbar_title','Tambah Master NPWP Pegawai');
		}
		Template::render();
	}

	public function npwp_delete()
	{
		$this->auth->restrict('Espj.Parameter.Npwp');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_npwp");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_spj_npwp", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Master NPWP Pegawai', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/npwp');
			}
			else
			{
				Template::set_message('Gagal Menghapus Master NPWP Pegawai', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/npwp');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Master NPWP Pegawai', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/npwp');
		}
	}

	public function sbm_kategori()
	{
		$this->auth->restrict('Espj.Parameter.Sbm_kategori');
		
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_kategori");
		$this->db->where("deleted", 0);
		$this->db->order_by("urutan");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$this->db->select("a.*, b.nama as sbm_kategori_nama", false);
		$this->db->from("z_parameter_sbm_kategori_detail a");
		$this->db->join("z_parameter_sbm_kategori b","a.sbm_kategori_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$result_detail = $this->db->get()->result();
		Template::set('result_detail', $result_detail);

		Template::set('toolbar_title','Parameter Komponen SBM');
		Template::render();
	}

	public function sbm_kategori_add()
	{
		$this->auth->restrict('Espj.Parameter.Sbm_kategori');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_kategori");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id     = $this->input->post('id');
			$nama   = $this->input->post('nama');
			$plan   = $this->input->post('plan');
			$urutan = $this->input->post('urutan');
			if ($plan == '') { $plan = 0; }

			$data = array(
				"nama"   => $nama,
				"plan"   => $plan,
				"urutan" => $urutan,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_sbm_kategori", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Parameter Komponen SBM', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
				}
				else
				{
					Template::set_message('Gagal Merubah Parameter Komponen SBM', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_sbm_kategori_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Parameter Komponen SBM', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
				}
				else
				{
					Template::set_message('Gagal Menambah Parameter Komponen SBM', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
				}
			}
		}

		Template::set('toolbar_title','Kelola Parameter Komponen SBM');
		Template::render();
	}

	public function sbm_kategori_delete()
	{
		$this->auth->restrict('Espj.Parameter.Sbm_kategori');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_kategori");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_sbm_kategori", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Parameter Komponen SBM', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
			}
			else
			{
				Template::set_message('Gagal Menghapus Parameter Komponen SBM', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Parameter Komponen SBM', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
		}
	}

	public function sbm_kategori_detail_add()
	{
		$this->auth->restrict('Espj.Parameter.Sbm_kategori');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_kategori_detail");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id     		 = $this->input->post('id');
			$nama   		 = $this->input->post('nama');
			$sbm_kategori_id = $this->input->post('sbm_kategori_id');

			$data = array(
				"nama"   		  => $nama,
				"sbm_kategori_id" => $sbm_kategori_id,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_sbm_kategori_detail", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Parameter Komponen SBM Rinci', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
				}
				else
				{
					Template::set_message('Gagal Merubah Parameter Komponen SBM Rinci', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_sbm_kategori_detail_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Parameter Komponen SBM Rinci', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
				}
				else
				{
					Template::set_message('Gagal Menambah Parameter Komponen SBM Rinci', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
				}
			}
		}

		$list_komponen['0'] = 'Pilih Komponen SBM';
		$query_komponen = $this->db->query("SELECT * FROM z_parameter_sbm_kategori WHERE deleted = 0 ORDER BY urutan")->result();
		foreach ($query_komponen as $row) { $list_komponen[$row->id] = $row->nama; }
		Template::set('list_komponen', $list_komponen);

		Template::set('toolbar_title','Kelola Parameter Komponen SBM Rinci');
		Template::render();
	}

	public function sbm_kategori_detail_delete()
	{
		$this->auth->restrict('Espj.Parameter.Sbm_kategori');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_kategori_detail");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_sbm_kategori_detail", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Parameter Komponen SBM Rinci', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
			}
			else
			{
				Template::set_message('Gagal Menghapus Parameter Komponen SBM Rinci', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Parameter Komponen SBM Rinci', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/sbm_kategori');
		}
	}

	public function honorarium_narasumber()
	{
		$this->auth->restrict('Espj.Parameter.Honorarium_narasumber');
		if ($this->input->post('cari'))
		{
			$tahun     		 = $this->input->post('tahun');
		}
		else
		{
			$tahun           = date('Y');
		}

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_honorarium_narasumber");
		$this->db->where("deleted", 0);
		if ($tahun != 'ALL')
		{
			$this->db->where("tahun", $tahun);
		}
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Parameter Honorarium Narasumber');
		Template::render();
	}

	public function honorarium_narasumber_add()
	{
		$this->auth->restrict('Espj.Parameter.Honorarium_narasumber');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_honorarium_narasumber");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id    = $this->input->post('id');
			$tahun = $this->input->post('tahun');
			$nama  = $this->input->post('nama');
			$tarif = (float)str_replace('.', '', $this->input->post('tarif'));

			$data = array(
				"tahun" => $tahun,
				"nama"  => $nama,
				"tarif" => $tarif,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_sbm_honorarium_narasumber", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Parameter Honorarium Narasumber', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/honorarium_narasumber');
				}
				else
				{
					Template::set_message('Gagal Merubah Parameter Honorarium Narasumber', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/honorarium_narasumber');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_sbm_honorarium_narasumber_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Parameter Honorarium Narasumber', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/honorarium_narasumber');
				}
				else
				{
					Template::set_message('Gagal Menambah Parameter Honorarium Narasumber', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/honorarium_narasumber');
				}
			}
		}

		if ($detail)
		{
			$tahun = $detail->tahun;
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Ubah Parameter Honorarium Narasumber');
		}
		else
		{
			$tahun = date('Y');
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Tambah Parameter Honorarium Narasumber');
		}

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::render();
	}

	public function honorarium_narasumber_delete()
	{
		$this->auth->restrict('Espj.Parameter.Honorarium_narasumber');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_honorarium_narasumber");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_sbm_honorarium_narasumber", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Parameter Honorarium Narasumber', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/honorarium_narasumber');
			}
			else
			{
				Template::set_message('Gagal Menghapus Parameter Honorarium Narasumber', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/honorarium_narasumber');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Parameter Honorarium Narasumber', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/honorarium_narasumber');
		}
	}

	public function honorarium_sk()
	{
		$this->auth->restrict('Espj.Parameter.Honorarium_sk');
		if ($this->input->post('cari')) {
			$tahun     		 = $this->input->post('tahun');
		} else {
			$tahun           = date('Y');
		}

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_honorarium_sk");
		$this->db->where("deleted", 0);
		if ($tahun != 'ALL') {
			$this->db->where("tahun", $tahun);
		}
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Parameter Honorarium SK');
		Template::render();
	}

	public function honorarium_sk_add()
	{
		$this->auth->restrict('Espj.Parameter.Honorarium_sk');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_honorarium_sk");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit')) {
			$id    			 = $this->input->post('id');
			$tahun 			 = $this->input->post('tahun');
			$sk_jabatan_id   = $this->input->post('sk_jabatan_id');
			$sk_jabatan_nama = $this->input->post('sk_jabatan_nama');
			$tarif 			 = (float)str_replace('.', '', $this->input->post('tarif'));

			$data = array(
				"tahun"			  => $tahun,
				"sk_jabatan_id"   => $sk_jabatan_id,
				"sk_jabatan_nama" => $sk_jabatan_nama,
				"tarif" 		  => $tarif,
			);

			if ($id != '') {
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_sbm_honorarium_sk", $data);
				if ($hasil) {
					Template::set_message('Berhasil Merubah Parameter Honorarium SK', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/honorarium_sk');
				} else {
					Template::set_message('Gagal Merubah Parameter Honorarium SK', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/honorarium_sk');
				}
			} else {
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_sbm_honorarium_sk_model->insert($data);
				if ($hasil) {
					Template::set_message('Berhasil Menambah Parameter Honorarium SK', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/honorarium_sk');
				} else {
					Template::set_message('Gagal Menambah Parameter Honorarium SK', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/honorarium_sk');
				}
			}
		}

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_sk_jabatan[''] = 'Pilih Jabatan';
		$query_sk_jabatan = $this->db->query("SELECT * FROM z_parameter_sk_jabatan WHERE deleted = 0 ORDER BY urutan")->result();
		foreach ($query_sk_jabatan as $row) { $list_sk_jabatan[$row->id] = $row->nama; }
		Template::set('list_sk_jabatan', $list_sk_jabatan);

		if ($detail) {
			$tahun = $detail->tahun;
		} else {
			$tahun = date('Y');
		}
		Template::set('tahun', $tahun);

		Template::set('toolbar_title','Kelola Parameter Honorarium SK');
		Template::render();
	}

	public function honorarium_sk_delete()
	{
		$this->auth->restrict('Espj.Parameter.Honorarium_sk');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_honorarium_sk");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail) {
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_sbm_honorarium_sk", $data);
			if ($hasil) {
				Template::set_message('Berhasil Menghapus Parameter Honorarium SK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/honorarium_sk');
			} else {
				Template::set_message('Gagal Menghapus Parameter Honorarium SK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/honorarium_sk');
			}
		} else {
			Template::set_message('Gagal Menghapus Parameter Honorarium SK', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/honorarium_sk');
		}
	}

	public function jenis_belanja()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_belanja');

		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_jenis_belanja");
		$this->db->where("deleted", 0);
		$this->db->order_by("akun");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Jenis Belanja');
		Template::render();
	}

	public function jenis_belanja_add()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_belanja');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_jenis_belanja");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id         = $this->input->post('id');
			$akun       = $this->input->post('akun');
			$nama       = $this->input->post('nama');
			$keterangan = $this->input->post('keterangan');

			$data = array(
				"akun"    	 => $akun,
				"nama"    	 => $nama,
				"keterangan" => $keterangan,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_spj_jenis_belanja", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Jenis Belanja', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
				else
				{
					Template::set_message('Gagal Merubah Jenis Belanja', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_spj_jenis_belanja_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Jenis Belanja', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
				else
				{
					Template::set_message('Gagal Menambah Jenis Belanja', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
			}
		}

		if ($detail)
		{
			Template::set('toolbar_title','Ubah Jenis Belanja');
		}
		else
		{
			Template::set('toolbar_title','Tambah Jenis Belanja');
		}
		Template::render();
	}

	public function jenis_belanja_sub_add()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_belanja');
		$jenis_belanja_id = base64_decode($this->uri->segment(4));
		$id 							= base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_jenis_belanja");
		$this->db->where("id", $jenis_belanja_id);
		$this->db->where("deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_jenis_belanja_sub");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$list_tipe_akun = array(
			'0' => 'Pilih Tipe Akun',
			'1' => 'AKUN PENGELUARAN',
			'2' => 'AKUN POTONGAN',
			'3' => 'AKUN PENGELUARAN & POTONGAN',
		);
		Template::set('list_tipe_akun', $list_tipe_akun);

		if ($this->input->post('submit'))
		{
			$id               = $this->input->post('id');
			$akun             = $this->input->post('akun');
			$nama             = $this->input->post('nama');
			$tipe             = $this->input->post('tipe');
			$keterangan       = $this->input->post('keterangan');
			$jenis_belanja_id = $this->input->post('jenis_belanja_id');

			$data = array(
				"akun"    	       => $akun,
				"nama"    	       => $nama,
				"tipe"    	       => $tipe,
				"keterangan"       => $keterangan,
				"jenis_belanja_id" => $jenis_belanja_id,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_spj_jenis_belanja_sub", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Sub Jenis Belanja', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
				else
				{
					Template::set_message('Gagal Merubah Sub Jenis Belanja', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_spj_jenis_belanja_sub_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Sub Jenis Belanja', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
				else
				{
					Template::set_message('Gagal Menambah Sub Jenis Belanja', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
			}
		}

		if ($detail)
		{
			Template::set('toolbar_title','Ubah Sub Jenis Belanja');
		}
		else
		{
			Template::set('toolbar_title','Tambah Sub Jenis Belanja');
		}
		Template::render();
	}

	public function jenis_belanja_sub_detail_add()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_belanja');
		$jenis_belanja_sub_id = base64_decode($this->uri->segment(4));
		$id 								  = base64_decode($this->uri->segment(5));

		$this->db->select("a.*, b.nama as jenis_belanja", false);
		$this->db->from("z_parameter_spj_jenis_belanja_sub a");
		$this->db->join("z_parameter_spj_jenis_belanja b","a.jenis_belanja_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.id", $jenis_belanja_sub_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_jenis_belanja_sub_detail");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		$list_ppk['0'] = 'Pilih PPK';
		$query_ppk = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 ORDER BY nama")->result();
		foreach ($query_ppk as $row) { $list_ppk[$row->id] = $row->nama; }
		Template::set('list_ppk', $list_ppk);

		if ($this->input->post('submit'))
		{
			$id                   = $this->input->post('id');
			$nama                 = $this->input->post('nama');
			$keterangan           = $this->input->post('keterangan');
			$jenis_belanja_id     = $this->input->post('jenis_belanja_id');
			$jenis_belanja_sub_id = $this->input->post('jenis_belanja_sub_id');
			$ppk_id 							= $this->input->post('ppk_id');

			$data = array(
				"nama"    	           => $nama,
				"keterangan"           => $keterangan,
				"jenis_belanja_id"     => $jenis_belanja_id,
				"jenis_belanja_sub_id" => $jenis_belanja_sub_id,
				"ppk_id"							 => $ppk_id,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_spj_jenis_belanja_sub_detail", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Sub Detail Jenis Belanja', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
				else
				{
					Template::set_message('Gagal Merubah Sub Detail Jenis Belanja', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_spj_jenis_belanja_sub_detail_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Sub Detail Jenis Belanja', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
				else
				{
					Template::set_message('Gagal Menambah Sub Detail Jenis Belanja', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
				}
			}
		}

		if ($detail)
		{
			Template::set('toolbar_title','Ubah Sub Detail Jenis Belanja');
		}
		else
		{
			Template::set('toolbar_title','Tambah Sub Detail Jenis Belanja');
		}
		Template::render();
	}

	public function jenis_belanja_delete()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_belanja');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_jenis_belanja");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_spj_jenis_belanja", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Parameter Jenis Belanja', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
			}
			else
			{
				Template::set_message('Gagal Menghapus Parameter Jenis Belanja', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Parameter Jenis Belanja', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
		}
	}

	public function jenis_belanja_sub_delete()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_belanja');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_jenis_belanja_sub");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_spj_jenis_belanja_sub", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Parameter Sub Jenis Belanja', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
			}
			else
			{
				Template::set_message('Gagal Menghapus Parameter Sub Jenis Belanja', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Parameter Sub Jenis Belanja', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
		}
	}

	public function jenis_belanja_sub_detail_delete()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_belanja');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_spj_jenis_belanja_sub_detail");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_spj_jenis_belanja_sub_detail", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Parameter Sub Detail Jenis Belanja', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
			}
			else
			{
				Template::set_message('Gagal Menghapus Parameter Sub Detail Jenis Belanja', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Parameter Sub Detail Jenis Belanja', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_belanja');
		}
	}

	public function jenis_spp()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_spp');

		$this->db->select("*", false);
		$this->db->from("z_parameter_spp");
		$this->db->where("deleted", 0);
		$this->db->order_by("kode");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Jenis SPP');
		Template::render();
	}

	public function jenis_spp_add()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_spp');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_spp");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id         = $this->input->post('id');
			$kode       = $this->input->post('kode');
			$nama       = $this->input->post('nama');

			$data = array(
				"kode"    	 => $kode,
				"nama"    	 => $nama,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_spp", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Jenis SPP', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
				else
				{
					Template::set_message('Gagal Merubah Jenis SPP', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_spp_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Jenis SPP', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
				else
				{
					Template::set_message('Gagal Menambah Jenis SPP', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
			}
		}

		if ($detail)
		{
			Template::set('toolbar_title','Ubah Jenis SPP');
		}
		else
		{
			Template::set('toolbar_title','Tambah Jenis SPP');
		}
		Template::render();
	}

	public function jenis_spp_sub_add()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_spp');
		$spp_id = base64_decode($this->uri->segment(4));
		$id     = base64_decode($this->uri->segment(5));

		$this->db->select("*", false);
		$this->db->from("z_parameter_spp");
		$this->db->where("id", $spp_id);
		$this->db->where("deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_parameter_spp_sub");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id     = $this->input->post('id');
			$kode   = $this->input->post('kode');
			$nama   = $this->input->post('nama');
			$spp_id = $this->input->post('spp_id');

			$data = array(
				"kode"   => $kode,
				"nama"   => $nama,
				"spp_id" => $spp_id,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_spp_sub", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Sub Jenis SPP', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
				else
				{
					Template::set_message('Gagal Merubah Sub Jenis SPP', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_spp_sub_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Sub Jenis SPP', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
				else
				{
					Template::set_message('Gagal Menambah Sub Jenis SPP', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
			}
		}

		if ($detail)
		{
			Template::set('toolbar_title','Ubah Sub Jenis SPP');
		}
		else
		{
			Template::set('toolbar_title','Tambah Sub Jenis SPP');
		}
		Template::render();
	}

	public function jenis_spp_sub_detail_add()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_spp');
		$spp_sub_id = base64_decode($this->uri->segment(4));
		$id		    = base64_decode($this->uri->segment(5));

		$this->db->select("a.*, b.nama as jenis_spp", false);
		$this->db->from("z_parameter_spp_sub a");
		$this->db->join("z_parameter_spp b","a.spp_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.id", $spp_sub_id);
		$this->db->where("a.deleted", 0);
		$header = $this->db->get()->row();
		Template::set('header', $header);

		$this->db->select("*", false);
		$this->db->from("z_parameter_spp_sub_detail");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id         = $this->input->post('id');
			$kode       = $this->input->post('kode');
			$nama       = $this->input->post('nama');
			$spp_id     = $this->input->post('spp_id');
			$spp_sub_id = $this->input->post('spp_sub_id');

			$data = array(
				"kode"    	 => $kode,
				"nama"    	 => $nama,
				"spp_id"     => $spp_id,
				"spp_sub_id" => $spp_sub_id,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_spp_sub_detail", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Sub Detail Jenis SPP', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
				else
				{
					Template::set_message('Gagal Merubah Sub Detail Jenis SPP', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_spp_sub_detail_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Sub Detail Jenis SPP', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
				else
				{
					Template::set_message('Gagal Menambah Sub Detail Jenis SPP', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
				}
			}
		}

		if ($detail)
		{
			Template::set('toolbar_title','Ubah Sub Detail Jenis SPP');
		}
		else
		{
			Template::set('toolbar_title','Tambah Sub Detail Jenis SPP');
		}
		Template::render();
	}

	public function jenis_spp_delete()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_spp');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_spp");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_spp", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Parameter Jenis SPP', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
			}
			else
			{
				Template::set_message('Gagal Menghapus Parameter Jenis SPP', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Parameter Jenis SPP', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
		}
	}

	public function jenis_spp_sub_delete()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_spp');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_spp_sub");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_spp_sub", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Parameter Sub Jenis SPP', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
			}
			else
			{
				Template::set_message('Gagal Menghapus Parameter Sub Jenis SPP', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Parameter Sub Jenis SPP', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
		}
	}

	public function jenis_spp_sub_detail_delete()
	{
		$this->auth->restrict('Espj.Parameter.Jenis_spp');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_spp_sub_detail");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_spp_sub_detail", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Parameter Sub Detail Jenis SPP', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
			}
			else
			{
				Template::set_message('Gagal Menghapus Parameter Sub Detail Jenis SPP', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Parameter Sub Detail Jenis SPP', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/jenis_spp');
		}
	}

	public function supplier()
	{
		$this->auth->restrict('Espj.Parameter.Supplier');

		$this->db->select("*", false);
		$this->db->from("z_manajemen_supplier");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title','Data Master Supplier');
		Template::render();
	}

	public function supplier_add()
	{
		$this->auth->restrict('Espj.Parameter.Supplier');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_manajemen_supplier");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id      				 = $this->input->post('id');
			$nama_alias    	 = $this->input->post('nama_alias');
			$nama_perusahaan = $this->input->post('nama_perusahaan');
			$alamat 				 = $this->input->post('alamat');
			$npwp 					 = $this->input->post('npwp');
			$rekening_nomor  = $this->input->post('rekening_nomor');
			$bank_nama 			 = $this->input->post('bank_nama');
			$keterangan 		 = $this->input->post('keterangan');

			$data = array(
				"nama_alias"    	=> $nama_alias,
				"nama_perusahaan" => $nama_perusahaan,
				"alamat" 					=> $alamat,
				"npwp"    				=> $npwp,
				"rekening_nomor" 	=> $rekening_nomor,
				"bank_nama"    		=> $bank_nama,
				"keterangan"    	=> $keterangan,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_manajemen_supplier", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Data Master Supplier', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/supplier');
				}
				else
				{
					Template::set_message('Gagal Merubah Data Master Supplier', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/supplier');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->manajemen_supplier_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Data Master Supplier', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/supplier');
				}
				else
				{
					Template::set_message('Gagal Menambah Data Master Supplier', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/supplier');
				}
			}
		}

		if ($detail)
		{
			Template::set('toolbar_title','Ubah Data Master Supplier');
		}
		else
		{
			Template::set('toolbar_title','Tambah Data Master Supplier');
		}
		Template::render();
	}

	public function supplier_delete()
	{
		$this->auth->restrict('Espj.Parameter.Supplier');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_manajemen_supplier");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		if ($detail)
		{
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_manajemen_supplier", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Data Master Supplier', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/supplier');
			}
			else
			{
				Template::set_message('Gagal Menghapus Data Master Supplier', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/supplier');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Data Master Supplier', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/supplier');
		}
	}
}
