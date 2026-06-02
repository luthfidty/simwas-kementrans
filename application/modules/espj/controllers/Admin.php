<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Admin extends Cms_Controller {

	var $module_path = '/espj';
	var $controller_path = '/admin';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('spj_model', null, true);
		$this->load->model('spj_sk_master_model', null, true);
		$this->load->model('spj_sk_master_detail_model', null, true);
		$this->load->model('parameter_sbm_mapping_harian_model', null, true);
		$this->load->model('parameter_sbm_mapping_transportasi_model', null, true);
		$this->load->model('parameter_sbm_mapping_paket_meeting_model', null, true);
		$this->load->model('parameter_sbm_mapping_penginapan_model', null, true);
		$this->load->model('parameter_sbm_mapping_lain_model', null, true);
		$this->load->model('parameter_sbm_honorarium_narasumber_model', null, true);
		$this->load->model('ebmn/bmn_model', null, true);
		$this->load->model('ebmn/bmn_pemeliharaan_model', null, true);
		$this->load->model('audit/audit_internal_surat_tugas_model', null, true);
	}

	public function mapping_harian()
	{
		$this->auth->restrict('Espj.Admin.Mapping_harian');
		if ($this->input->post('cari'))
		{
			$tahun     		 = $this->input->post('tahun');
			$provinsi_id     = $this->input->post('provinsi_id');
			$kabkota_id      = $this->input->post('kabkota_id');
			$spj_jenis_id    = $this->input->post('spj_jenis_id');
			$spj_kategori_id = $this->input->post('spj_kategori_id');

			$list_kabkota['ALL'] = 'Pilih Semua';
			$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$provinsi_id'")->result();
			foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
			Template::set('list_kabkota', $list_kabkota);

			$list_kategori_spj['ALL'] = 'Pilih Semua';
			$query_kategori_spj = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0 AND spj_jenis_id = '$spj_jenis_id'")->result();
			foreach ($query_kategori_spj as $row) { $list_kategori_spj[$row->id] = $row->nama; }
			Template::set('list_kategori_spj', $list_kategori_spj);
		}
		else
		{
			$tahun           = date('Y');
			$provinsi_id     = 'ALL';
			$kabkota_id      = 'ALL';
			$spj_jenis_id    = 'ALL';
			$spj_kategori_id = 'ALL';

			$list_kabkota['ALL'] = 'Pilih Semua';
			Template::set('list_kabkota', $list_kabkota);

			$list_kategori_spj[''] = 'Pilih Semua';
			Template::set('list_kategori_spj', $list_kategori_spj);
		}

		$this->db->select("a.*, b.nama as provinsi, c.nama as kabkota, d.nama as jenis_spj, e.nama as kategori_spj", false);
		$this->db->from("z_parameter_sbm_mapping_harian a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->join("z_parameter_spj_jenis d","a.spj_jenis_id = d.id","LEFT");
		$this->db->join("z_parameter_spj_kategori e","a.spj_kategori_id = e.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun != 'ALL')
		{
			$this->db->where("a.tahun", $tahun);
		}
		if ($provinsi_id != 'ALL')
		{
			$this->db->where("a.provinsi_id", $provinsi_id);
		}
		if ($kabkota_id != 'ALL')
		{
			$this->db->where("a.kabkota_id", $kabkota_id);
		}
		if ($spj_jenis_id != 'ALL')
		{
			$this->db->where("a.spj_jenis_id", $spj_jenis_id);
		}
		if ($spj_kategori_id != 'ALL')
		{
			$this->db->where("a.spj_kategori_id", $spj_kategori_id);
		}
		$this->db->order_by("b.nama");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_provinsi['ALL'] = 'Pilih Semua';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		$list_jenis_spj['ALL'] = 'Pilih Semua';
		$query_jenis_spj = $this->db->query("SELECT * FROM z_parameter_spj_jenis WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_spj as $row) { $list_jenis_spj[$row->id] = $row->nama; }
		Template::set('list_jenis_spj', $list_jenis_spj);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('tahun', $tahun);
		Template::set('provinsi_id', $provinsi_id);
		Template::set('kabkota_id', $kabkota_id);
		Template::set('spj_jenis_id', $spj_jenis_id);
		Template::set('spj_kategori_id', $spj_kategori_id);
		Template::set('toolbar_title','Mapping Uang Harian');
		Template::render('wide_simwas');
	}

	public function mapping_harian_add()
	{
		$this->auth->restrict('Espj.Admin.Mapping_harian');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_harian");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id              = $this->input->post('id');
			$sbm_kategori_id = 2;
			$tahun           = $this->input->post('tahun');
			$provinsi_id     = $this->input->post('provinsi_id');
			$kabkota_id      = $this->input->post('kabkota_id');
			$spj_jenis_id    = $this->input->post('spj_jenis_id');
			$spj_kategori_id = $this->input->post('spj_kategori_id');
			$nominal         = (float)str_replace('.', '', $this->input->post('nominal'));

			$data = array(
				"tahun"           => $tahun,
				"sbm_kategori_id" => $sbm_kategori_id,
				"provinsi_id"     => $provinsi_id,
				"kabkota_id"      => $kabkota_id,
				"spj_jenis_id"    => $spj_jenis_id,
				"spj_kategori_id" => $spj_kategori_id,
				"nominal"         => $nominal,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_sbm_mapping_harian", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Mapping Harian', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_harian');
				}
				else
				{
					Template::set_message('Gagal Merubah Mapping Harian', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_harian');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_sbm_mapping_harian_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Mapping Harian', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_harian');
				}
				else
				{
					Template::set_message('Gagal Menambah Mapping Harian', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_harian');
				}
			}
		}

		if ($detail)
		{
			$list_kabkota['ALL'] = 'Pilih Semua Kabupaten/Kota';
			$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$detail->provinsi_id'")->result();
			foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
			Template::set('list_kabkota', $list_kabkota);

			$list_kategori_spj[''] = 'Pilih Kategori SPJ';
			$query_kategori_spj = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0 AND spj_jenis_id = '$detail->spj_jenis_id'")->result();
			foreach ($query_kategori_spj as $row) { $list_kategori_spj[$row->id] = $row->nama; }
			Template::set('list_kategori_spj', $list_kategori_spj);

			$tahun = $detail->tahun;
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Ubah Mapping Uang Harian');
		}
		else
		{
			$list_kabkota['ALL'] = 'Pilih Semua Kabupaten/Kota';
			Template::set('list_kabkota', $list_kabkota);

			$list_kategori_spj[''] = 'Pilih Kategori SPJ';
			Template::set('list_kategori_spj', $list_kategori_spj);

			$tahun = date('Y');
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Tambah Mapping Uang Harian');
		}

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		$list_jenis_spj[''] = 'Pilih Jenis SPJ';
		$query_jenis_spj = $this->db->query("SELECT * FROM z_parameter_spj_jenis WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_jenis_spj as $row) { $list_jenis_spj[$row->id] = $row->nama; }
		Template::set('list_jenis_spj', $list_jenis_spj);

		Template::render();
	}

	public function mapping_harian_delete()
	{
		$this->auth->restrict('Espj.Admin.Mapping_harian');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_harian");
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
			$hasil = $this->db->update("z_parameter_sbm_mapping_harian", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Mapping Harian', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_harian');
			}
			else
			{
				Template::set_message('Gagal Menghapus Mapping Harian', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_harian');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Mapping Harian', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/mapping_harian');
		}
	}

	public function mapping_lain()
	{
		$this->auth->restrict('Espj.Admin.Mapping_lain');
		if ($this->input->post('cari'))
		{
			$tahun = $this->input->post('tahun');
		}
		else
		{
			$tahun = date('Y');
		}

		$this->db->select("a.*, b.nama as sbm_nama", false);
		$this->db->from("z_parameter_sbm_mapping_lain a");
		$this->db->join("z_parameter_sbm_lain b","a.sbm_lain_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun != 'ALL')
		{
			$this->db->where("a.tahun", $tahun);
		}
		$this->db->order_by("b.nama");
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
		Template::set('toolbar_title','Mapping Biaya Lain - Lain');
		Template::render();
	}

	public function mapping_lain_add()
	{
		$this->auth->restrict('Espj.Admin.Mapping_lain');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_lain");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id          = $this->input->post('id');
			$tahun       = $this->input->post('tahun');
			$sbm_lain_id = $this->input->post('sbm_lain_id');
			$nominal     = (float)str_replace('.', '', $this->input->post('nominal'));

			$data = array(
				"tahun"       => $tahun,
				"sbm_lain_id" => $sbm_lain_id,
				"nominal"     => $nominal,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_sbm_mapping_lain", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Mapping Biaya Lainnya', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_lain');
				}
				else
				{
					Template::set_message('Gagal Merubah Mapping Biaya Lainnya', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_lain');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_sbm_mapping_lain_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Mapping Biaya Lainnya', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_lain');
				}
				else
				{
					Template::set_message('Gagal Menambah Mapping Biaya Lainnya', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_lain');
				}
			}
		}

		if ($detail)
		{
			$tahun = $detail->tahun;
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Ubah Mapping Biaya Lainnya');
		}
		else
		{
			$tahun = date('Y');
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Tambah Mapping Biaya Lainnya');
		}

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_sbm_lain[''] = 'Pilih Nama Biaya';
		$query_lain = $this->db->query("SELECT * FROM z_parameter_sbm_lain WHERE deleted = 0")->result();
		foreach ($query_lain as $row_lain) { $list_sbm_lain[$row_lain->id] = $row_lain->nama; }
		Template::set('list_sbm_lain', $list_sbm_lain);

		Template::render();
	}

	public function mapping_lain_delete()
	{
		$this->auth->restrict('Espj.Admin.Mapping_lain');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_lain");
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
			$hasil = $this->db->update("z_parameter_sbm_mapping_lain", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Mapping Biaya Lainnya', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_lain');
			}
			else
			{
				Template::set_message('Gagal Menghapus Mapping Biaya Lainnya', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_lain');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Mapping Biaya Lainnya', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/mapping_lain');
		}
	}

	public function mapping_transportasi()
	{
		$this->auth->restrict('Espj.Admin.Mapping_transportasi');
		if ($this->input->post('cari'))
		{
			$tahun     		  = $this->input->post('tahun');
			$provinsi_id_asal = $this->input->post('provinsi_id_asal');
			$kabkota_id_asal  = $this->input->post('kabkota_id_asal');
			$provinsi_id      = $this->input->post('provinsi_id');
			$kabkota_id       = $this->input->post('kabkota_id');

			$list_kabkota_asal['ALL'] = 'Pilih Semua';
			$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$provinsi_id_asal'")->result();
			foreach ($query_kabkota as $row_kabkota) { $list_kabkota_asal[$row_kabkota->id] = $row_kabkota->nama; }
			Template::set('list_kabkota_asal', $list_kabkota_asal);

			$list_kabkota['ALL'] = 'Pilih Semua';
			$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$provinsi_id'")->result();
			foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
			Template::set('list_kabkota', $list_kabkota);
		}
		else
		{
			$tahun            = date('Y');
			$provinsi_id_asal = 'ALL';
			$kabkota_id_asal  = 'ALL';
			$provinsi_id      = 'ALL';
			$kabkota_id       = 'ALL';

			$list_kabkota_asal['ALL'] = 'Pilih Semua';
			Template::set('list_kabkota_asal', $list_kabkota_asal);

			$list_kabkota['ALL'] = 'Pilih Semua';
			Template::set('list_kabkota', $list_kabkota);
		}

		$result_jabodetabek = $this->parameter_sbm_mapping_transportasi_model->get_data_mapping($tahun, $provinsi_id_asal, $provinsi_id, $kabkota_id_asal, $kabkota_id, 1);
		$result_pesawat     = $this->parameter_sbm_mapping_transportasi_model->get_data_mapping($tahun, $provinsi_id_asal, $provinsi_id, $kabkota_id_asal, $kabkota_id, 2);
		$result_taxi        = $this->parameter_sbm_mapping_transportasi_model->get_data_mapping($tahun, $provinsi_id_asal, $provinsi_id, $kabkota_id_asal, $kabkota_id, 3);
		$result_sewa        = $this->parameter_sbm_mapping_transportasi_model->get_data_mapping($tahun, $provinsi_id_asal, $provinsi_id, $kabkota_id_asal, $kabkota_id, 4);
		Template::set('result_jabodetabek', $result_jabodetabek);
		Template::set('result_pesawat', $result_pesawat);
		Template::set('result_taxi', $result_taxi);
		Template::set('result_sewa', $result_sewa);

		$list_provinsi['ALL'] = 'Pilih Semua';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		$list_provinsi_asal['ALL'] = 'Pilih Semua';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi_asal[$row->id] = $row->nama; }
		Template::set('list_provinsi_asal', $list_provinsi_asal);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('tahun', $tahun);
		Template::set('provinsi_id_asal', $provinsi_id_asal);
		Template::set('kabkota_id_asal', $kabkota_id_asal);
		Template::set('provinsi_id', $provinsi_id);
		Template::set('kabkota_id', $kabkota_id);
		Template::set('toolbar_title','Mapping Biaya Bransportasi');
		Template::render('wide_simwas');
	}

	public function mapping_transportasi_add()
	{
		$this->auth->restrict('Espj.Admin.Mapping_transportasi');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_transportasi");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id                 = $this->input->post('id');
			$metode_pengeluaran = 2;
			$tahun              = $this->input->post('tahun');
			$jenis   			= $this->input->post('jenis');
			$provinsi_id_asal   = $this->input->post('provinsi_id_asal');
			$kabkota_id_asal    = $this->input->post('kabkota_id_asal');
			$provinsi_id        = $this->input->post('provinsi_id');
			$kabkota_id         = $this->input->post('kabkota_id');
			$keterangan         = $this->input->post('keterangan');
			$kelas         		= $this->input->post('kelas');
			$nominal            = (float)str_replace('.', '', $this->input->post('nominal'));

			$data = array(
				"tahun"              => $tahun,
				"metode_pengeluaran" => $metode_pengeluaran,
				"jenis"   			 => $jenis,
				"provinsi_id_asal"   => $provinsi_id_asal,
				"kabkota_id_asal"    => $kabkota_id_asal,
				"provinsi_id"        => $provinsi_id,
				"kabkota_id"         => $kabkota_id,
				"keterangan"         => $keterangan,
				"nominal"            => $nominal,
			);

			if ($jenis == '2') {
				$data['kelas'] = $kelas;
			} else if ($jenis == '4') {
				$data['kelas'] = 'MOBIL';
			}

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_sbm_mapping_transportasi", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Mapping Transportasi', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_transportasi');
				}
				else
				{
					Template::set_message('Gagal Merubah Mapping Transportasi', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_transportasi');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_sbm_mapping_transportasi_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Mapping Transportasi', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_transportasi');
				}
				else
				{
					Template::set_message('Gagal Menambah Mapping Transportasi', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_transportasi');
				}
			}
		}

		if ($detail)
		{
			$list_kabkota_asal['ALL'] = 'Pilih Semua Kabupaten/Kota';
			$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$detail->provinsi_id_asal'")->result();
			foreach ($query_kabkota as $row_kabkota) { $list_kabkota_asal[$row_kabkota->id] = $row_kabkota->nama; }
			Template::set('list_kabkota_asal', $list_kabkota_asal);

			$list_kabkota['ALL'] = 'Pilih Semua Kabupaten/Kota';
			$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$detail->provinsi_id'")->result();
			foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
			Template::set('list_kabkota', $list_kabkota);

			$tahun = $detail->tahun;
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Ubah Mapping Biaya Transportasi');
		}
		else
		{
			$list_kabkota_asal['ALL'] = 'Pilih Semua Kabupaten/Kota';
			Template::set('list_kabkota_asal', $list_kabkota_asal);

			$list_kabkota['ALL'] = 'Pilih Semua Kabupaten/Kota';
			Template::set('list_kabkota', $list_kabkota);

			$tahun = date('Y');
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Tambah Mapping Biaya Transportasi');
		}

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_jenis = array(
			''  => 'Pilih Jenis',
			'1' => 'JABODETABEK',
			'2' => 'PESAWAT',
			'3' => 'TAXI',
			'4' => 'SEWA',
		);
		Template::set('list_jenis', $list_jenis);

		$list_kelas = array(
			''  => 'Pilih Kelas',
			'EKONOMI' => 'EKONOMI',
			'BISNIS' => 'BISNIS',
		);
		Template::set('list_kelas', $list_kelas);

		$list_provinsi_asal[''] = 'Pilih Provinsi';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi_asal[$row->id] = $row->nama; }
		Template::set('list_provinsi_asal', $list_provinsi_asal);

		$list_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		Template::render();
	}

	public function mapping_transportasi_delete()
	{
		$this->auth->restrict('Espj.Admin.Mapping_transportasi');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_transportasi");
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
			$hasil = $this->db->update("z_parameter_sbm_mapping_transportasi", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Mapping Transportasi', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_transportasi');
			}
			else
			{
				Template::set_message('Gagal Menghapus Mapping Transportasi', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_transportasi');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Mapping Transportasi', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/mapping_transportasi');
		}
	}

	public function mapping_penginapan()
	{
		$this->auth->restrict('Espj.Admin.Mapping_penginapan');
		if ($this->input->post('cari'))
		{
			$tahun     		 = $this->input->post('tahun');
			$provinsi_id     = $this->input->post('provinsi_id');
			$kabkota_id      = $this->input->post('kabkota_id');

			$list_kabkota['ALL'] = 'Pilih Semua';
			$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$provinsi_id'")->result();
			foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
			Template::set('list_kabkota', $list_kabkota);
		}
		else
		{
			$tahun           = date('Y');
			$provinsi_id     = 'ALL';
			$kabkota_id      = 'ALL';

			$list_kabkota['ALL'] = 'Pilih Semua';
			Template::set('list_kabkota', $list_kabkota);
		}

		$this->db->select("a.*, b.nama as provinsi, c.nama as kabkota", false);
		$this->db->from("z_parameter_sbm_mapping_penginapan a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun != 'ALL')
		{
			$this->db->where("a.tahun", $tahun);
		}
		if ($provinsi_id != 'ALL')
		{
			$this->db->where("a.provinsi_id", $provinsi_id);
		}
		if ($kabkota_id != 'ALL')
		{
			$this->db->where("a.kabkota_id", $kabkota_id);
		}
		$this->db->order_by("b.nama");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		$list_provinsi['ALL'] = 'Pilih Semua';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('tahun', $tahun);
		Template::set('provinsi_id', $provinsi_id);
		Template::set('kabkota_id', $kabkota_id);
		Template::set('toolbar_title','Mapping Biaya Penginapan');
		Template::render('wide_simwas');
	}

	public function mapping_penginapan_add()
	{
		$this->auth->restrict('Espj.Admin.Mapping_penginapan');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_penginapan");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id          = $this->input->post('id');
			$tahun       = $this->input->post('tahun');
			$provinsi_id = $this->input->post('provinsi_id');
			$kabkota_id  = $this->input->post('kabkota_id');
			$keterangan  = $this->input->post('keterangan');
			$nominal_a   = (float)str_replace('.', '', $this->input->post('nominal_a'));
			$nominal_b   = (float)str_replace('.', '', $this->input->post('nominal_b'));
			$nominal_c   = (float)str_replace('.', '', $this->input->post('nominal_c'));
			$nominal_d   = (float)str_replace('.', '', $this->input->post('nominal_d'));

			$data = array(
				"tahun"       => $tahun,
				"provinsi_id" => $provinsi_id,
				"kabkota_id"  => $kabkota_id,
				"keterangan"  => $keterangan,
				"nominal_a"   => $nominal_a,
				"nominal_b"   => $nominal_b,
				"nominal_c"   => $nominal_c,
				"nominal_d"   => $nominal_d,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_sbm_mapping_penginapan", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Mapping Biaya Penginapan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_penginapan');
				}
				else
				{
					Template::set_message('Gagal Merubah Mapping Biaya Penginapan', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_penginapan');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_sbm_mapping_penginapan_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Mapping Biaya Penginapan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_penginapan');
				}
				else
				{
					Template::set_message('Gagal Menambah Mapping Biaya Penginapan', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_penginapan');
				}
			}
		}

		if ($detail)
		{
			$list_kabkota['ALL'] = 'Pilih Semua Kabupaten/Kota';
			$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$detail->provinsi_id'")->result();
			foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
			Template::set('list_kabkota', $list_kabkota);

			$tahun = $detail->tahun;
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Ubah Mapping Biaya Penginapan');
		}
		else
		{
			$list_kabkota['ALL'] = 'Pilih Semua Kabupaten/Kota';
			Template::set('list_kabkota', $list_kabkota);

			$tahun = date('Y');
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Tambah Mapping Biaya Penginapan');
		}

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		Template::render();
	}

	public function mapping_penginapan_delete()
	{
		$this->auth->restrict('Espj.Admin.Mapping_penginapan');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_penginapan");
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
			$hasil = $this->db->update("z_parameter_sbm_mapping_penginapan", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Mapping Penginapan', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_penginapan');
			}
			else
			{
				Template::set_message('Gagal Menghapus Mapping Penginapan', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_penginapan');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Mapping Penginapan', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/mapping_penginapan');
		}
	}

	public function mapping_paket_meeting()
	{
		$this->auth->restrict('Espj.Admin.Mapping_paket_meeting');
		if ($this->input->post('cari'))
		{
			$tahun     		  = $this->input->post('tahun');
			$provinsi_id      = $this->input->post('provinsi_id');
			$kabkota_id       = $this->input->post('kabkota_id');

			$list_kabkota['ALL'] = 'Pilih Semua';
			$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$provinsi_id'")->result();
			foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
			Template::set('list_kabkota', $list_kabkota);
		}
		else
		{
			$tahun            = date('Y');
			$provinsi_id      = 'ALL';
			$kabkota_id       = 'ALL';

			$list_kabkota['ALL'] = 'Pilih Semua';
			Template::set('list_kabkota', $list_kabkota);
		}

		$result = $this->parameter_sbm_mapping_paket_meeting_model->get_data_mapping($tahun, $provinsi_id, $kabkota_id);
		Template::set('result', $result);

		$list_provinsi['ALL'] = 'Pilih Semua';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('tahun', $tahun);
		Template::set('provinsi_id', $provinsi_id);
		Template::set('kabkota_id', $kabkota_id);
		Template::set('toolbar_title','Mapping Biaya Paket Meeting');
		Template::render('wide_simwas');
	}

	public function mapping_paket_meeting_add()
	{
		$this->auth->restrict('Espj.Admin.Mapping_paket_meeting');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_paket_meeting");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$detail = $this->db->get()->row();
		Template::set('detail', $detail);

		if ($this->input->post('submit'))
		{
			$id                 = $this->input->post('id');
			$tahun              = $this->input->post('tahun');
			$provinsi_id        = $this->input->post('provinsi_id');
			$kabkota_id         = $this->input->post('kabkota_id');
			$nominal_halfday    = (float)str_replace('.', '', $this->input->post('nominal_halfday'));
			$nominal_fullday    = (float)str_replace('.', '', $this->input->post('nominal_fullday'));
			$nominal_fullboard  = (float)str_replace('.', '', $this->input->post('nominal_fullboard'));

			$data = array(
				"tahun"              => $tahun,
				"provinsi_id"        => $provinsi_id,
				"kabkota_id"         => $kabkota_id,
				"nominal_halfday"    => $nominal_halfday,
				"nominal_fullday"    => $nominal_fullday,
				"nominal_fullboard"  => $nominal_fullboard,
			);

			if ($id != '')
			{
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $id);
				$hasil = $this->db->update("z_parameter_sbm_mapping_paket_meeting", $data);
				if ($hasil)
				{
					Template::set_message('Berhasil Merubah Mapping Paket Meeting', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_paket_meeting');
				}
				else
				{
					Template::set_message('Gagal Merubah Mapping Paket Meeting', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_paket_meeting');
				}
			}
			else
			{
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$hasil = $this->parameter_sbm_mapping_paket_meeting_model->insert($data);
				if ($hasil)
				{
					Template::set_message('Berhasil Menambah Mapping Paket Meeting', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_paket_meeting');
				}
				else
				{
					Template::set_message('Gagal Menambah Mapping Paket Meeting', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/mapping_paket_meeting');
				}
			}
		}

		if ($detail)
		{
			$list_kabkota['ALL'] = 'Pilih Semua Kabupaten/Kota';
			$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$detail->provinsi_id'")->result();
			foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }
			Template::set('list_kabkota', $list_kabkota);

			$tahun = $detail->tahun;
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Ubah Mapping Paket Meeting');
		}
		else
		{
			$list_kabkota['ALL'] = 'Pilih Semua Kabupaten/Kota';
			Template::set('list_kabkota', $list_kabkota);

			$tahun = date('Y');
			Template::set('tahun', $tahun);

			Template::set('toolbar_title','Tambah Mapping Paket Meeting');
		}

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_provinsi[''] = 'Pilih Provinsi';
		$query_provinsi = $this->db->query("SELECT * FROM z_parameter_satker_provinsi WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_provinsi as $row) { $list_provinsi[$row->id] = $row->nama; }
		Template::set('list_provinsi', $list_provinsi);

		Template::render();
	}

	public function mapping_paket_meeting_delete()
	{
		$this->auth->restrict('Espj.Admin.Mapping_paket_meeting');
		$id = base64_decode($this->uri->segment(4));
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_paket_meeting");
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
			$hasil = $this->db->update("z_parameter_sbm_mapping_paket_meeting", $data);
			if ($hasil)
			{
				Template::set_message('Berhasil Menghapus Mapping Paket Meeting', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_paket_meeting');
			}
			else
			{
				Template::set_message('Gagal Menghapus Mapping Paket Meeting', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/mapping_paket_meeting');
			}
		}
		else
		{
			Template::set_message('Gagal Menghapus Mapping Paket Meeting', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/mapping_paket_meeting');
		}
	}

	public function master_sk()
	{
		$this->auth->restrict('Espj.Admin.Master_sk');
		if ($this->input->post('cari')) {
			$tahun = $this->input->post('tahun');
		} else {
			$tahun = date('Y');
		}

		$result = $this->spj_sk_master_model->get_header_list($tahun);
		Template::set('result', $result);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Master Surat Keputusan');
		Template::render('wide_simwas');
	}

	public function master_sk_add()
	{
		$this->auth->restrict('Espj.Admin.Master_sk');
		$id = base64_decode($this->uri->segment(4));

		if ($this->input->post('simpan')) {
			$sk_id = $this->master_sk_save();
			if ($sk_id) {
				Template::set_message('Berhasil Menyimpan Master SK', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/master_sk_detail/'.base64_encode($sk_id));
			} else {
				Template::set_message('Gagal Menyimpan Master SK', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/master_sk');
			}
		}

		$detail = $this->spj_sk_master_model->get_header_detail($id);
		Template::set('detail', $detail);

		$susunan_pegawai = $this->spj_sk_master_model->get_pelaksana_list($id);
		Template::set('susunan_pegawai', $susunan_pegawai);

		$total_kotor = $this->spj_sk_master_model->get_summary($id, 'total_kotor');
		Template::set('total_kotor', $total_kotor);

		$list_tahun = array(
			'' => 'Pilih Tahun',
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_bulan = array(
			'' => 'Pilih Bulan', 
			'01' => 'Januari', 
			'02' => 'Februari', 
			'03' => 'Maret', 
			'04' => 'April', 
			'05' => 'Mei', 
			'06' => 'Juni', 
			'07' => 'Juli', 
			'08' => 'Agustus', 
			'09' => 'September', 
			'10' => 'Oktober', 
			'11' => 'November', 
			'12' => 'Desember', 
		);
		Template::set('list_bulan', $list_bulan);

		$list_jenis_sk = array(
			'' => 'Pilih Jenis SK', 
			'SK MENTERI KOMUNIKASI DAN DIGITAL' => 'SK MENTERI KOMUNIKASI DAN DIGITAL', 
			'SK INSPEKTUR JENDERAL KEMENTERIAN KOMUNIKASI DAN DIGITAL' => 'SK INSPEKTUR JENDERAL KEMENTERIAN KOMUNIKASI DAN DIGITAL', 
			'SK SEKRETARIS INSPEKTORAT JENDERAL KEMENTERIAN KOMUNIKASI DAN INFORMATIKA SELAKU KUASA PENGGUNA ANGGARAN' => 'SK SEKRETARIS INSPEKTORAT JENDERAL KEMENTERIAN KOMUNIKASI DAN INFORMATIKA SELAKU KUASA PENGGUNA ANGGARAN', 
		);
		Template::set('list_jenis_sk', $list_jenis_sk);

		$this->db->select("*", false);
		$this->db->from("z_parameter_pegawai_inspektorat_bidang");
		$this->db->where("deleted", 0);
		$this->db->order_by("inspektorat_id");
		$bidang = $this->db->get()->result();
		Template::set('bidang', $bidang);
		
		$this->db->select("a.*", false);
		$this->db->from("z_spj_sk_master_detail a");
		$this->db->join("z_parameter_sk_jabatan b","a.sk_jabatan_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.sk_master_id", $id);
		$this->db->order_by("b.urutan", "ASC");
		$susunan_pegawai = $this->db->get()->result();
		Template::set('susunan_pegawai', $susunan_pegawai);

		$this->db->select("a.*, b.nama as satuan_kerja, c.nama as tim_kerja, d.pegawai_id", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id AND c.deleted = 0","LEFT");
		$this->db->join("z_spj_sk_master_detail d","a.id = d.pegawai_id AND d.deleted = 0 AND d.sk_master_id = '$id'","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.active", 1);
		$this->db->where("a.internal", 1);
		$this->db->where("a.users_id !=", 0);
		$this->db->where("a.nip !=", 0);
		$this->db->where("a.inspektorat_bidang_id !=", 0);
		$this->db->order_by("a.inspektorat_id", "ASC");
		$this->db->order_by("a.inspektorat_bidang_id", "DESC");
		$this->db->order_by("a.status_pegawai", "ASC");
		$this->db->order_by("a.golongan", "DESC");
		$daftar_pegawai = $this->db->get()->result();
		Template::set('daftar_pegawai', $daftar_pegawai);

		$list_peserta[''] = 'Pilih Peserta';
		$query_peserta = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_peserta as $row) { $list_peserta[$row->id] = $row->nama; }
		Template::set('list_peserta', $list_peserta);

		$list_golongan[''] = 'Pilih Golongan';
		$query_golongan = $this->db->query("SELECT * FROM z_parameter_pegawai_golongan_pangkat WHERE deleted = 0 GROUP BY header")->result();
		foreach ($query_golongan as $row) { $list_golongan[$row->header] = strtoupper($row->header); }
		Template::set('list_golongan', $list_golongan);

		$list_jabatan[''] = 'Pilih Jabatan';
		$query_jabatan = $this->db->query("SELECT * FROM z_parameter_sk_jabatan WHERE deleted = 0 ORDER BY urutan")->result();
		foreach ($query_jabatan as $row) { $list_jabatan[$row->id] = strtoupper($row->nama); }
		Template::set('list_jabatan', $list_jabatan);

		$list_lokasi['0'] = 'Pilih Tujuan';
		$query_lokasi = $this->db->query("SELECT a.*, b.nama as nama_kabkota FROM z_audit_internal_lokasi a LEFT JOIN z_parameter_satker_kabkota b ON a.kabkota_id = b.id WHERE a.deleted = 0 AND a.internal_id = '$internal_id' GROUP BY a.kabkota_id ORDER BY b.nama")->result();
		foreach ($query_lokasi as $row) { $list_lokasi[$row->id] = strtoupper($row->nama_kabkota); }
		Template::set('list_lokasi', $list_lokasi);

		$list_angkutan['0'] = 'Pilih Angkutan';
		$query_angkutan = $this->db->query("SELECT * FROM z_parameter_sbm_jenis_angkutan WHERE deleted = 0")->result();
		foreach ($query_angkutan as $row) { $list_angkutan[$row->id] = strtoupper($row->nama); }
		Template::set('list_angkutan', $list_angkutan);

		$list_sppd_anggaran = array(
			'0' => 'Pilih Anggaran',
			'1' => 'ANGGARAN ITJEN - PERJADIN',
			'2' => 'ANGGARAN ITJEN - NON PERJADIN',
			'3' => 'ANGGARAN NON ITJEN',
			'4' => 'TANPA ANGGARAN'
		);
		Template::set('list_sppd_anggaran', $list_sppd_anggaran);

		if ($detail) {
			$periode_tahun = $detail->periode_tahun;
			$periode_awal  = date('m', strtotime($detail->periode_awal));
			$periode_akhir = date('m', strtotime($detail->periode_akhir));
		} else {
			$periode_tahun = date('Y');
			$periode_awal  = '01';
			$periode_akhir = '12';
		}
		Template::set('periode_tahun', $periode_tahun);
		Template::set('periode_awal', $periode_awal);
		Template::set('periode_akhir', $periode_akhir);
		Template::set('toolbar_title','Kelola Surat Keputusan');
		Template::render('wide_simwas');
	}

	public function master_sk_detail()
	{
		$this->auth->restrict('Espj.Admin.Master_sk');
		$sk_master_id = base64_decode($this->uri->segment(4));

		$header = $this->spj_sk_master_model->get_header_detail($sk_master_id);
		Template::set('header', $header);

		$detail = $this->spj_sk_master_model->get_pelaksana_list($sk_master_id);
		Template::set('detail', $detail);

		if (!$header) {
			Template::set_message('Surat keputusan tidak tersedia', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/master_sk');
		}

		Template::set('sk_master_id', $sk_master_id);
		Template::set('toolbar_title','Detail Surat Keputusan');
		Template::render('wide_simwas');
	}

	public function master_sk_lampiran()
	{
		$this->auth->restrict('Espj.Admin.Master_sk');
		$id = base64_decode($this->uri->segment(4));
		
		if ($this->input->post('upload')) {
			$id    		= $this->input->post('id');
			$uploaddir  = './uploads/lampiran/espj/';
			$fileStatus = false;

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
								"file_pendukung"    => $upload['file_name'],
								"modified_by"       => $this->auth->user_id(),
								"modified_username" => $this->auth->user_name(),
								"modified_on"       => date('Y-m-d H:i:s', time()),
							);

							$this->db->where("id", $id);
							$this->db->update("z_spj_sk_master", $data);
						}
					}
				}
			}

			if ($fileStatus) {
				Template::set_message($kategori.' Telah Berhasil Diunggah', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/master_sk_detail/'.base64_encode($id));
			} else {
				Template::set_message($kategori.' Gagal Diunggah', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/master_sk_detail/'.base64_encode($id));
			}
		}
		
		Template::set('id', $id);
		Template::set('toolbar_title', 'Form Unggah Lampiran Surat Keputusan');
		Template::render();
	}

	public function master_sk_save()
	{
		$this->auth->restrict('Espj.Admin.Master_sk');
		$sk_master_id          = $this->input->post('sk_master_id');
		$periode_tahun         = $this->input->post('periode_tahun');
		$periode_bulan         = $this->input->post('periode_bulan');
		$periode_awal          = $this->input->post('periode_awal');
		$periode_akhir         = $this->input->post('periode_akhir');
		$nomor                 = $this->input->post('nomor');
		$jenis_sk              = $this->input->post('jenis_sk');
		$tanggal               = $this->input->post('tanggal');
		$uraian                = $this->input->post('uraian');
		
		$id_auditor_internal   = $this->input->post('id_auditor_internal');
		$auditor_id            = $this->input->post('auditor_id');
		$internal_npwp         = $this->input->post('internal_npwp');
		$internal_golongan     = $this->input->post('internal_golongan');
		$internal_tarif_pph21  = $this->input->post('internal_tarif_pph21');
		$internal_jabatan_id   = $this->input->post('internal_jabatan_id');
		$internal_honor   	   = $this->input->post('internal_honor');
		
		$id_auditor_eksternal  = $this->input->post('id_auditor_eksternal');
		$eksternal_nama        = $this->input->post('eksternal_nama');
		$eksternal_nip         = $this->input->post('eksternal_nip');
		$eksternal_npwp        = $this->input->post('eksternal_npwp');
		$eksternal_instansi    = $this->input->post('eksternal_instansi');
		$eksternal_golongan    = $this->input->post('eksternal_golongan');
		$eksternal_tarif_pph21 = $this->input->post('eksternal_tarif_pph21');
		$eksternal_jabatan_id  = $this->input->post('eksternal_jabatan_id');
		$eksternal_honor  	   = $this->input->post('eksternal_honor');

		$jumlah_auditor_internal  = COUNT($auditor_id);
		$jumlah_auditor_eksternal = COUNT($eksternal_nama);

		$periode_awal  = date($periode_tahun.'-'.$periode_awal.'-01');
		$periode_akhir = date('Y-m-t', strtotime(date($periode_tahun.'-'.$periode_akhir.'-01')));

		$data = array(
			"nomor"       	=> $nomor,
			"jenis_sk"      => $jenis_sk,
			"uraian"        => $uraian,
			"tanggal"       => $tanggal,
			"periode_tahun" => $periode_tahun,
			"periode_bulan" => $periode_bulan,
			"periode_awal"  => $periode_awal,
			"periode_akhir"	=> $periode_akhir,
		);
		if ($sk_master_id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $sk_master_id);
			$this->db->update("z_spj_sk_master", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());

			$uploaddir     = './uploads/lampiran/espj/';
			$upload        = false;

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
							$data['file_pendukung']   = $upload['file_name'];
						}
					}
				}
			}

			$sk_master_id = $this->spj_sk_master_model->insert($data);
		}

		if ($jumlah_auditor_internal > 0 || $jumlah_auditor_eksternal > 0) {
			$this->db->select("*", false);
			$this->db->from("z_spj_sk_master_detail");
			$this->db->where("sk_master_id", $sk_master_id);
			$this->db->where("kategori", "INTERNAL");
			$this->db->where("deleted", 0);
			$cek_auditor_internal = $this->db->get()->row();
			if ($cek_auditor_internal) {
				$deleted['deleted'] = 1;
				$this->db->where("sk_master_id", $sk_master_id);
				$this->db->where("kategori", "INTERNAL");
				$hapus_auditor_internal = $this->db->update("z_spj_sk_master_detail", $deleted);
				if ($hapus_auditor_internal) {
					if ($jumlah_auditor_internal > 0) {
						for ($i=0; $i < $jumlah_auditor_internal; $i++) {
							$this->db->select("a.*, b.nama as satker", false);
							$this->db->from("z_manajemen_auditor a");
							$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
							$this->db->where("a.id", $auditor_id[$i]);
							$cek_master_pegawai = $this->db->get()->row();
							if ($cek_master_pegawai) {
								$internal_nama     = $cek_master_pegawai->nama;
								$internal_nip      = $cek_master_pegawai->nip;
								$internal_instansi = $cek_master_pegawai->satker;
							} else {
								$internal_nama     = null;
								$internal_nip      = 0;
								$internal_instansi = '-';
							}

							$this->db->select("*", false);
							$this->db->from("z_parameter_sk_jabatan");
							$this->db->where("id", $internal_jabatan_id[$i]);
							$cek_master_jabatan = $this->db->get()->row();
							if ($cek_master_jabatan) {
								$internal_jabatan_nama = $cek_master_jabatan->nama;
							} else {
								$internal_jabatan_nama = null;
							}

							$tarif_pph21  = $internal_tarif_pph21[$i] * 1;
							$tarif_honor  = (float)str_replace('.', '', $internal_honor[$i]);
							$total_kotor  = $periode_bulan * $tarif_honor;
							$total_pph21  = ($tarif_pph21 / 100) * $total_kotor;
							$total_bersih = $total_kotor - $total_pph21;

							$data_auditor_internal = array(
								"sk_master_id"       => $sk_master_id,
								"kategori"           => "INTERNAL",
								"pegawai_id"         => $auditor_id[$i],
								"pegawai_nip"        => $internal_nip,
								"pegawai_npwp"       => $internal_npwp[$i],
								"pegawai_nama"       => $internal_nama,
								"pegawai_golongan"   => $internal_golongan[$i],
								"pegawai_instansi"   => $internal_instansi,
								"sk_jabatan_id"      => $internal_jabatan_id[$i],
								"sk_jabatan_nama"    => $internal_jabatan_nama,
								"tarif_pph21"        => $tarif_pph21,
								"tarif_honor"        => $tarif_honor,
								"total_kotor"        => $total_kotor,
								"total_pph21"        => $total_pph21,
								"total_bersih"       => $total_bersih,
							);

							if ($id_auditor_internal[$i] != '') {
								$data_auditor_internal['modified_by']       = $this->auth->user_id();
								$data_auditor_internal['modified_username'] = $this->auth->user_name();
								$data_auditor_internal['modified_on']       = date('Y-m-d H:i:s', time());
								$data_auditor_internal['deleted'] = 0;
								$this->db->where("id", $id_auditor_internal[$i]);
								$hasil = $this->db->update("z_spj_sk_master_detail", $data_auditor_internal);
							} else {
								$data_auditor_internal['created_by']       = $this->auth->user_id();
								$data_auditor_internal['created_username'] = $this->auth->user_name();
								$data_auditor_internal['created_on']       = date('Y-m-d H:i:s', time());
								$hasil = $this->spj_sk_master_detail_model->insert($data_auditor_internal);
							}
						}
					}
				}
			} else {
				if ($jumlah_auditor_internal > 0) {
					for ($i=0; $i < $jumlah_auditor_internal; $i++) {
						$this->db->select("a.*, b.nama as satker", false);
						$this->db->from("z_manajemen_auditor a");
						$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
						$this->db->where("a.id", $auditor_id[$i]);
						$cek_master_pegawai = $this->db->get()->row();
						if ($cek_master_pegawai) {
							$internal_nama     = $cek_master_pegawai->nama;
							$internal_nip      = $cek_master_pegawai->nip;
							$internal_instansi = $cek_master_pegawai->satker;
						} else {
							$internal_nama     = null;
							$internal_nip      = 0;
							$internal_instansi = '-';
						}

						$this->db->select("*", false);
						$this->db->from("z_parameter_sk_jabatan");
						$this->db->where("id", $internal_jabatan_id[$i]);
						$cek_master_jabatan = $this->db->get()->row();
						if ($cek_master_jabatan) {
							$internal_jabatan_nama = $cek_master_jabatan->nama;
						} else {
							$internal_jabatan_nama = null;
						}

						$tarif_pph21  = $internal_tarif_pph21[$i] * 1;
						$tarif_honor  = (float)str_replace('.', '', $internal_honor[$i]) * 1;
						$total_kotor  = $periode_bulan * $tarif_honor;
						$total_pph21  = ($tarif_pph21 / 100) * $total_kotor;
						$total_bersih = $total_kotor - $total_pph21;

						$data_auditor_internal = array(
							"sk_master_id"       => $sk_master_id,
							"kategori"           => "INTERNAL",
							"pegawai_id"         => $auditor_id[$i],
							"pegawai_nip"        => $internal_nip,
							"pegawai_npwp"       => $internal_npwp[$i],
							"pegawai_nama"       => $internal_nama,
							"pegawai_golongan"   => $internal_golongan[$i],
							"pegawai_instansi"   => $internal_instansi,
							"sk_jabatan_id"      => $internal_jabatan_id[$i],
							"sk_jabatan_nama"    => $internal_jabatan_nama,
							"tarif_pph21"        => $tarif_pph21,
							"tarif_honor"        => $tarif_honor,
							"total_kotor"        => $total_kotor,
							"total_pph21"        => $total_pph21,
							"total_bersih"       => $total_bersih,
							"created_by"         => $this->auth->user_id(),
							"created_username"   => $this->auth->user_name(),
							"created_on"         => date('Y-m-d H:i:s', time()),
						);
						$hasil = $this->spj_sk_master_detail_model->insert($data_auditor_internal);
					}
				}
			}

			$this->db->select("*", false);
			$this->db->from("z_spj_sk_master_detail");
			$this->db->where("sk_master_id", $sk_master_id);
			$this->db->where("kategori", "EKSTERNAL");
			$this->db->where("deleted", 0);
			$cek_auditor_eksternal = $this->db->get()->row();
			if ($cek_auditor_eksternal) {
				$deleted['deleted'] = 1;
				$this->db->where("sk_master_id", $sk_master_id);
				$this->db->where("kategori", "EKSTERNAL");
				$hapus_auditor_eksternal = $this->db->update("z_spj_sk_master_detail", $deleted);
				if ($hapus_auditor_eksternal) {
					if ($jumlah_auditor_eksternal > 0) {
						for ($a=0; $a < $jumlah_auditor_eksternal; $a++) {
							$this->db->select("*", false);
							$this->db->from("z_parameter_sk_jabatan");
							$this->db->where("id", $eksternal_jabatan_id[$a]);
							$cek_master_jabatan = $this->db->get()->row();
							if ($cek_master_jabatan) {
								$eksternal_jabatan_nama = $cek_master_jabatan->nama;
							} else {
								$eksternal_jabatan_nama = null;
							}

							$tarif_pph21  = $eksternal_tarif_pph21[$a] * 1;
							$tarif_honor  = (float)str_replace('.', '', $eksternal_honor[$a]) * 1;
							$total_kotor  = $periode_bulan * $tarif_honor;
							$total_pph21  = ($tarif_pph21 / 100) * $total_kotor;
							$total_bersih = $total_kotor - $total_pph21;
							
							$data_auditor_eksternal = array(
								"sk_master_id"       => $sk_master_id,
								"kategori"           => "EKSTERNAL",
								"pegawai_id"         => 0,
								"pegawai_nip"        => $eksternal_nip[$a],
								"pegawai_npwp"       => $eksternal_npwp[$a],
								"pegawai_nama"       => $eksternal_nama[$a],
								"pegawai_golongan"   => $eksternal_golongan[$a],
								"pegawai_instansi"   => $eksternal_instansi[$a],
								"sk_jabatan_id"      => $eksternal_jabatan_id[$a],
								"sk_jabatan_nama"    => $eksternal_jabatan_nama,
								"tarif_pph21"        => $tarif_pph21,
								"tarif_honor"        => $tarif_honor,
								"total_kotor"        => $total_kotor,
								"total_pph21"        => $total_pph21,
								"total_bersih"       => $total_bersih,
							);

							if ($id_auditor_eksternal[$a] != '') {
								$data_auditor_eksternal['modified_by']       = $this->auth->user_id();
								$data_auditor_eksternal['modified_username'] = $this->auth->user_name();
								$data_auditor_eksternal['modified_on']       = date('Y-m-d H:i:s', time());
								$data_auditor_eksternal['deleted'] = 0;
								$this->db->where("id", $id_auditor_eksternal[$a]);
								$hasil = $this->db->update("z_spj_sk_master_detail", $data_auditor_eksternal);
							} else {
								$data_auditor_eksternal['created_by']       = $this->auth->user_id();
								$data_auditor_eksternal['created_username'] = $this->auth->user_name();
								$data_auditor_eksternal['created_on']       = date('Y-m-d H:i:s', time());
								$hasil = $this->spj_sk_master_detail_model->insert($data_auditor_eksternal);
							}
						}
					}
				}
			} else {
				if ($jumlah_auditor_eksternal > 0) {
					for ($a=0; $a < $jumlah_auditor_eksternal; $a++) {
						$this->db->select("*", false);
						$this->db->from("z_parameter_sk_jabatan");
						$this->db->where("id", $eksternal_jabatan_id[$a]);
						$cek_master_jabatan = $this->db->get()->row();
						if ($cek_master_jabatan) {
							$eksternal_jabatan_nama = $cek_master_jabatan->nama;
						} else {
							$eksternal_jabatan_nama = null;
						}

						$tarif_pph21  = $eksternal_tarif_pph21[$a] * 1;
						$tarif_honor  = (float)str_replace('.', '', $eksternal_honor[$a]) * 1;
						$total_kotor  = $periode_bulan * $tarif_honor;
						$total_pph21  = ($tarif_pph21 / 100) * $total_kotor;
						$total_bersih = $total_kotor - $total_pph21;
						
						$data_auditor_eksternal = array(
							"sk_master_id"       => $sk_master_id,
							"kategori"           => "EKSTERNAL",
							"pegawai_id"         => 0,
							"pegawai_nip"        => $eksternal_nip[$a],
							"pegawai_npwp"       => $eksternal_npwp[$a],
							"pegawai_nama"       => $eksternal_nama[$a],
							"pegawai_golongan"   => $eksternal_golongan[$a],
							"pegawai_instansi"   => $eksternal_instansi[$a],
							"sk_jabatan_id"      => $eksternal_jabatan_id[$a],
							"sk_jabatan_nama"    => $eksternal_jabatan_nama,
							"tarif_pph21"        => $tarif_pph21,
							"tarif_honor"        => $tarif_honor,
							"total_kotor"        => $total_kotor,
							"total_pph21"        => $total_pph21,
							"total_bersih"       => $total_bersih,
							"created_by"         => $this->auth->user_id(),
							"created_username"   => $this->auth->user_name(),
							"created_on"         => date('Y-m-d H:i:s', time()),
						);
						$hasil = $this->spj_sk_master_detail_model->insert($data_auditor_eksternal);
					}
				}
			}

			return $sk_master_id;
		} else {
			return false;
		}
	}

	public function master_sk_delete()
	{
		$this->auth->restrict('Espj.Admin.Master_sk');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_spj_sk_master");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek = $this->db->get()->row();
		if ($cek) {
			$data = array(
				'deleted'    		=> 1,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$this->db->update("z_spj_sk_master", $data);

			// Cek dulu detail
			$this->db->select("*", false);
			$this->db->from("z_spj_sk_master_detail");
			$this->db->where("sk_master_id", $id);
			$this->db->where("deleted", 0);
			$cek_detail = $this->db->get()->result();
			if ($cek_detail) {
				$data_detail = array(
					'deleted'           => 1,
					'modified_by'       => $this->auth->user_id(),
					'modified_username' => $this->auth->user_name(),
					'modified_on'       => date('Y-m-d H:i:s', time())
				);
				$this->db->where("sk_master_id", $id);
				$this->db->update("z_spj_sk_master_detail", $data_detail);
			}
			
			Template::set_message('Berhasil Menghapus SK', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/master_sk');
		} else {
			Template::set_message('Gagal Menghapus SK, dikarenakan tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/master_sk');
		}
	}

	public function master_sk_delete_lampiran()
	{
		$this->auth->restrict('Espj.Admin.Master_sk');
		$id = base64_decode($this->uri->segment(4));

		$this->db->select("*", false);
		$this->db->from("z_spj_sk_master");
		$this->db->where("deleted", 0);
		$this->db->where("id", $id);
		$cek = $this->db->get()->row();
		if ($cek) {
			$data = array(
				'file_pendukung'    => null,
				'modified_by'       => $this->auth->user_id(),
				'modified_username' => $this->auth->user_name(),
				'modified_on'       => date('Y-m-d H:i:s', time())
			);
			$this->db->where("id", $id);
			$this->db->update("z_spj_sk_master", $data);
			
			$dir = './uploads/lampiran/espj/' . $cek->file_pendukung;
			unlink($dir);
			
			Template::set_message('Berhasil Menghapus Bukti Lampiran', 'success');
			Template::redirect($this->module_path.$this->controller_path.'/master_sk_detail/'.base64_encode($id));
		} else {
			Template::set_message('Gagal Menghapus Bukti Lampiran, dikarenakan bukti tidak tersedia / sudah di hapus.', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/master_sk_detail/'.base64_encode($id));
		}
	}

	public function get_kategori_spj()
	{
		$spj_jenis_id = $this->input->post('spj_jenis_id');
		$this->db->select('*');
		$this->db->from('z_parameter_spj_kategori');
		if ($spj_jenis_id == 2) {
			$this->db->where("spj_jenis_id IN('1','2')");
		} else {
			$this->db->where('spj_jenis_id', $spj_jenis_id);
		}
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		die(json_encode($data));
	}

	public function get_mapping_harian()
	{
		$kabkota_id      = $this->input->post('kabkota_id');
		$spj_jenis_id    = $this->input->post('spj_jenis_id');
		$spj_kategori_id = $this->input->post('spj_kategori_id');
		$tahun 			 = $this->input->post('tahun');

		$this->db->select('*');
		$this->db->from('z_audit_internal_lokasi');
		$this->db->where('id', $kabkota_id);
		$this->db->where('deleted', 0);
		$cek_kabkota = $this->db->get()->row();

		$this->db->select('*');
		$this->db->from('z_parameter_sbm_mapping_harian');
		if ($tahun != '') {
			$this->db->where('tahun', $tahun);
		} else {
			$this->db->where('tahun', date('Y'));
		}
		$this->db->where('kabkota_id', $cek_kabkota->kabkota_id);
		if ($spj_jenis_id != 'ALL') {
			if ($spj_jenis_id == 2) {
				$this->db->where("spj_jenis_id IN('1','2')");
			} else {
				$this->db->where('spj_jenis_id', $spj_jenis_id);
			}
		}
		$this->db->where('spj_kategori_id', $spj_kategori_id);
		$this->db->where('sbm_kategori_id', 2);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']   = $data;
		}
		else
		{
			$this->db->select('*');
			$this->db->from('z_parameter_satker_kabkota');
			$this->db->where('id', $cek_kabkota->kabkota_id);
			$this->db->where('deleted', 0);
			$getProvinsi =  $this->db->get()->row();

			$this->db->select('*');
			$this->db->from('z_parameter_sbm_mapping_harian');
			$this->db->where('sbm_kategori_id', 2);
			$this->db->where('provinsi_id', $getProvinsi->provinsi_id);
			if ($spj_jenis_id != 'ALL') {
				$this->db->where('spj_jenis_id', $spj_jenis_id);
			}
			$this->db->where('spj_kategori_id', $spj_kategori_id);
			if ($tahun != '') {
				$this->db->where('tahun', $tahun);
			} else {
				$this->db->where('tahun', date('Y'));
			}
			$this->db->where('deleted', 0);
			$data2 =  $this->db->get()->row();
			if ($data2)
			{
				$result['status'] = 'success';
				$result['data']   = $data2;
			}
			else
			{
				$result['status'] = 'error';
				$result['data']   = null;
			}
		}
		die(json_encode($result));
	}

	public function get_mapping_harian2()
	{
		$spj_kategori_id = $this->input->post('spj_kategori_id');
		$provinsi_id     = $this->input->post('provinsi_id');
		$kabkota_id      = $this->input->post('kabkota_id');
		$tahun      	 = $this->input->post('tahun');

		$this->db->select('*');
		$this->db->from('z_parameter_spj_kategori');
		$this->db->where('id', $spj_kategori_id);
		$this->db->where('deleted', 0);
		$spj_kategori = $this->db->get()->row();
		
		$this->db->select('*');
		$this->db->from('z_parameter_sbm_mapping_harian');
		if ($tahun != '') {
			$this->db->where('tahun', $tahun);
		} else {
			$this->db->where('tahun', date('Y'));
		}
		$this->db->where('provinsi_id', $provinsi_id);
		$this->db->where('kabkota_id', $kabkota_id);
		if ($spj_kategori) {
			$this->db->where('spj_jenis_id', $spj_kategori->spj_jenis_id);
		}
		$this->db->where('spj_kategori_id', $spj_kategori_id);
		$this->db->where('sbm_kategori_id', 2);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']   = $data;
		}
		else
		{
			$this->db->select('*');
			$this->db->from('z_parameter_sbm_mapping_harian');
			if ($tahun != '') {
				$this->db->where('tahun', $tahun);
			} else {
				$this->db->where('tahun', date('Y'));
			}
			$this->db->where('provinsi_id', $provinsi_id);
			$this->db->where('kabkota_id', 'ALL');
			if ($spj_kategori) {
				$this->db->where('spj_jenis_id', $spj_kategori->spj_jenis_id);
			}
			$this->db->where('spj_kategori_id', $spj_kategori_id);
			$this->db->where('sbm_kategori_id', 2);
			$this->db->where('deleted', 0);
			$data2 =  $this->db->get()->row();
			if ($data2) 
			{
				$result['status'] = 'success';
				$result['data']   = $data2;
			}
			else 
			{
				$result['status'] = 'error';
				$result['data']   = null;
			}
		}
		die(json_encode($result));
	}

	public function get_mapping_transportasi()
	{
		$kabkota_id         = $this->input->post('kabkota_id');
		$metode_pengeluaran = $this->input->post('metode_pengeluaran');
		$tahun 				= $this->input->post('tahun');

		$this->db->select('*');
		$this->db->from('z_audit_internal_lokasi');
		$this->db->where('id', $kabkota_id);
		$this->db->where('deleted', 0);
		$lokasi =  $this->db->get()->row();

		$this->db->select('*');
		$this->db->from('z_parameter_sbm_mapping_transportasi');
		if ($tahun != '') {
			$this->db->where('tahun', $tahun);
		} else {
			$this->db->where('tahun', date('Y'));
		}
		$this->db->where('kabkota_id', $lokasi->kabkota_id);
		$this->db->where('metode_pengeluaran', $metode_pengeluaran);
		$this->db->where('jenis', 1);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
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

	public function get_mapping_transportasi2()
	{
		$provinsi_id = $this->input->post('provinsi_id');
		$kabkota_id  = $this->input->post('kabkota_id');
		$jenis       = $this->input->post('jenis');
		$tahun       = $this->input->post('tahun');

		$this->db->select('*');
		$this->db->from('z_parameter_sbm_mapping_transportasi');
		if ($tahun != '') {
			$this->db->where('tahun', $tahun);
		} else {
			$this->db->where('tahun', date('Y'));
		}
		$this->db->where('provinsi_id', $provinsi_id);
		$this->db->where('kabkota_id', $kabkota_id);
		$this->db->where('jenis', $jenis);
		if ($jenis == 2) {
			$this->db->where('kelas', 'EKONOMI');
		}
		$this->db->where('deleted', 0);
		$data = $this->db->get()->row();
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']   = $data;
		}
		else
		{
			$this->db->select('*');
			$this->db->from('z_parameter_sbm_mapping_transportasi');
			if ($tahun != '') {
				$this->db->where('tahun', $tahun);
			} else {
				$this->db->where('tahun', date('Y'));
			}
			$this->db->where('provinsi_id', $provinsi_id);
			$this->db->where('jenis', $jenis);
			if ($jenis == 2) {
				$this->db->where('kelas', 'EKONOMI');
			}
			$this->db->where('deleted', 0);
			$data2 = $this->db->get()->row();
			if ($data2) 
			{
				$result['status'] = 'success';
				$result['data']   = $data2;
			}
			else
			{
				$result['status'] = 'error';
				$result['data']   = null;
			}
		}
		die(json_encode($result));
	}

	public function get_mapping_narsum()
	{
		$sbm_honorarium_narasumber_id = $this->input->post('sbm_honorarium_narasumber_id');
		$tahun 						  = $this->input->post('tahun');

		$this->db->select('*');
		$this->db->from('z_parameter_sbm_honorarium_narasumber');
		if ($tahun != '') {
			$this->db->where('tahun', $tahun);
		} else {
			$this->db->where('tahun', date('Y'));
		}
		$this->db->where('id', $sbm_honorarium_narasumber_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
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

	public function get_mapping_lain()
	{
		$sbm_lain_id = $this->input->post('sbm_lain_id');
		$tahun 		 = $this->input->post('tahun');

		$this->db->select('*');
		$this->db->from('z_parameter_sbm_mapping_lain');
		if ($tahun != '') {
			$this->db->where('tahun', $tahun);
		} else {
			$this->db->where('tahun', date('Y'));
		}
		$this->db->where('sbm_lain_id', $sbm_lain_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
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

	public function get_mapping_pmeeting()
	{
		$provinsi_id 		 = $this->input->post('provinsi_id');
		$kabkota_id  		 = $this->input->post('kabkota_id');
		$jenis_paket_meeting = $this->input->post('jenis_paket_meeting');
		$tahun 				 = $this->input->post('tahun');

		$this->db->select('*');
		$this->db->from('z_parameter_sbm_mapping_paket_meeting');
		if ($tahun != '') {
			$this->db->where('tahun', $tahun);
		} else {
			$this->db->where('tahun', date('Y'));
		}
		$this->db->where('provinsi_id', $provinsi_id);
		$this->db->where('kabkota_id', $kabkota_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
		if ($data)
		{
			if ($jenis_paket_meeting == 1) {
				$nominal = $data->nominal_halfday * 1;
			} else if ($jenis_paket_meeting == 2) {
				$nominal = $data->nominal_fullday * 1;
			} else {
				$nominal = $data->nominal_fullboard * 1;
			}

			$result['status'] = 'success';
			$result['data']   = $nominal;
		}
		else
		{
			$this->db->select('*');
			$this->db->from('z_parameter_sbm_mapping_paket_meeting');
			if ($tahun != '') {
				$this->db->where('tahun', $tahun);
			} else {
				$this->db->where('tahun', date('Y'));
			}
			$this->db->where('provinsi_id', $provinsi_id);
			$this->db->where('deleted', 0);
			$data2 =  $this->db->get()->row();
			if ($data2)
			{
				if ($jenis_paket_meeting == 1) {
					$nominal = $data2->nominal_halfday * 1;
				} else if ($jenis_paket_meeting == 2) {
					$nominal = $data2->nominal_fullday * 1;
				} else {
					$nominal = $data2->nominal_fullboard * 1;
				}

				$result['status'] = 'success';
				$result['data']   = $nominal;
			}
			else
			{
				$result['status'] = 'error';
				$result['data']   = null;
			}
		}
		die(json_encode($result));
	}

	public function get_mapping_penginapan()
	{
		$provinsi_id = $this->input->post('provinsi_id');
		$kabkota_id  = $this->input->post('kabkota_id');
		$tahun  	 = $this->input->post('tahun');

		$this->db->select('*');
		$this->db->from('z_parameter_sbm_mapping_penginapan');
		if ($tahun != '') {
			$this->db->where('tahun', $tahun);
		} else {
			$this->db->where('tahun', date('Y'));
		}
		$this->db->where('provinsi_id', $provinsi_id);
		$this->db->where('kabkota_id', $kabkota_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
		if ($data)
		{
			$result['status'] = 'success';
			$result['data']   = $data->nominal_c;
		}
		else
		{
			$this->db->select('*');
			$this->db->from('z_parameter_sbm_mapping_penginapan');
			if ($tahun != '') {
				$this->db->where('tahun', $tahun);
			} else {
				$this->db->where('tahun', date('Y'));
			}
			$this->db->where('provinsi_id', $provinsi_id);
			$this->db->where('deleted', 0);
			$data2 =  $this->db->get()->row();
			if ($data2)
			{
				$result['status'] = 'success';
				$result['data']   = $data2->nominal_c;
			}
			else
			{
				$result['status'] = 'error';
				$result['data']   = null;
			}
		}
		die(json_encode($result));
	}

	public function get_data_pph21()
	{
		$golongan = $this->input->post('golongan');
		$this->db->select('*');
		$this->db->from('z_parameter_pegawai_golongan_pangkat');
		$this->db->where('header', $golongan);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
		if ($data)
		{
			$result['status'] = 'success';
			$result['result'] = $data;
		}
		else
		{
			$result['status'] = 'error';
			$result['result'] = null;
		}
		die(json_encode($result));
	}

	public function get_data_tarif_sk()
	{
		$tahun   = $this->input->post('tahun');
		if ($tahun == '') { $tahun = date('Y'); }
		$jabatan = $this->input->post('jabatan');
		$this->db->select('*');
		$this->db->from('z_parameter_sbm_honorarium_sk');
		$this->db->where('tahun', $tahun);
		$this->db->where('sk_jabatan_id', $jabatan);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
		if ($data)
		{
			$result['status'] = 'success';
			$result['result'] = $data;
		}
		else
		{
			$result['status'] = 'error';
			$result['result'] = null;
		}
		die(json_encode($result));
	}

	public function get_data_pegawai()
	{
		$pegawai_id = $this->input->post('pegawai_id');
		$this->db->select('*');
		$this->db->from('z_manajemen_auditor');
		$this->db->where('id', $pegawai_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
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

	public function get_data_narasumber()
	{
		$internal_auditor_id = $this->input->post('internal_auditor_id');
		$this->db->select('*');
		$this->db->from('z_audit_internal_auditor');
		$this->db->where('id', $internal_auditor_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
		if ($data)
		{
			$this->db->select('*');
			$this->db->from('z_manajemen_auditor_eksternal');
			$this->db->where('nama', $data->eksternal_nama);
			$this->db->where('deleted', 0);
			$master =  $this->db->get()->row();

			$result['status'] = 'success';
			$result['data']   = $data;
			$result['master'] = $master;
		}
		else
		{
			$result['status'] = 'error';
			$result['data']   = null;
			$result['master'] = null;
		}
		die(json_encode($result));
	}

	public function get_data_supplier()
	{
		$supplier_id = $this->input->post('supplier_id');
		$this->db->select('*');
		$this->db->from('z_manajemen_supplier');
		$this->db->where('id', $supplier_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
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

	public function get_data_sub_belanja()
	{
		$jenis_belanja_id = $this->input->post('jenis_belanja_id');
		$this->db->select('*');
		$this->db->from('z_parameter_spj_jenis_belanja_sub');
		$this->db->where('jenis_belanja_id', $jenis_belanja_id);
		$this->db->where('deleted', 0);
		$result =  $this->db->get()->result();
		die(json_encode($result));
	}

	public function get_data_sub_detail_belanja()
	{
		$jenis_belanja_sub_id = $this->input->post('jenis_belanja_sub_id');
		$this->db->select('*');
		$this->db->from('z_parameter_spj_jenis_belanja_sub_detail');
		$this->db->where('jenis_belanja_sub_id', $jenis_belanja_sub_id);
		$this->db->where('deleted', 0);
		$result =  $this->db->get()->result();
		die(json_encode($result));
	}

	public function get_data_sub_spp()
	{
		$spp_id = $this->input->post('spp_id');
		$this->db->select('*');
		$this->db->from('z_parameter_spp_sub');
		$this->db->where('spp_id', $spp_id);
		$this->db->where('deleted', 0);
		$result =  $this->db->get()->result();
		die(json_encode($result));
	}

	public function get_data_sub_detail_spp()
	{
		$spp_sub_id = $this->input->post('spp_sub_id');
		$this->db->select('*');
		$this->db->from('z_parameter_spp_sub_detail');
		$this->db->where('spp_sub_id', $spp_sub_id);
		$this->db->where('deleted', 0);
		$result =  $this->db->get()->result();
		die(json_encode($result));
	}

	public function get_data_sub_detail_ppk()
	{
		$jenis_belanja_sub_detail_id = $this->input->post('jenis_belanja_sub_detail_id');
		$this->db->select('*');
		$this->db->from('z_parameter_spj_jenis_belanja_sub_detail');
		$this->db->where('id', $jenis_belanja_sub_detail_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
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

	public function get_data_panggol()
	{
		$pangkat_golongan_id = $this->input->post('pangkat_golongan_id');
		$this->db->select('*');
		$this->db->from('z_parameter_pegawai_golongan_pangkat');
		$this->db->where('id', $pangkat_golongan_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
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

	public function get_data_bank()
	{
		$bank_id = $this->input->post('bank_id');
		$this->db->select('*');
		$this->db->from('z_parameter_bank');
		$this->db->where('id', $bank_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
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

	public function get_data_honorarium_narasumber()
	{
		$sbm_honorarium_narasumber_id = $this->input->post('sbm_honorarium_narasumber_id');
		$this->db->select('*');
		$this->db->from('z_parameter_sbm_honorarium_narasumber');
		$this->db->where('id', $sbm_honorarium_narasumber_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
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

	public function get_data_surat_tugas()
	{
		$nomor_st = base64_decode($this->uri->segment(4));
		$result = $this->spj_model->get_surat_tugas($nomor_st);
		Template::set('result', $result);

		if ($result)
		{
			$internal_id = $result->id;
		}
		else
		{
			$internal_id = 0;
		}
		Template::set('internal_id', $internal_id);

		$this->db->select("COUNT(*) as jumlah");
		$this->db->from("z_audit_internal_auditor");
		$this->db->where("internal_id",$result->id);
		$this->db->where("deleted",0);
		$this->db->group_by("internal_id");
		$auditor = $this->db->get()->row();
		Template::set('auditor', $auditor);

		$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama");
		$this->db->from("z_audit_internal_lokasi a");
		$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
		$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
		$this->db->where("a.internal_id",$result->id);
		$this->db->where("a.deleted",0);
		$lokasi = $this->db->get()->result();
		Template::set('lokasi', $lokasi);

		if ($result->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($result->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($result->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($result->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($result->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($result->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }
		Template::set('bg_tipe', $bg_tipe);

		if ($result->start_date == $result->end_date)
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($result->start_date)), true);
		}
		else
		{
			$tanggal_pelaksanaan = $this->tanggal_indo(date('Y-m-d', strtotime($result->start_date)), true).' s.d '.$this->tanggal_indo(date('Y-m-d', strtotime($result->end_date)), true);
		}
		Template::set('tanggal_pelaksanaan', $tanggal_pelaksanaan);
		Template::render();
	}

	public function get_data_surat_tugas_value()
	{
		$nomor_st = base64_decode($this->uri->segment(4));
		$data = $this->spj_model->get_surat_tugas($nomor_st);
		if ($data)
		{
			$cek_spj = $this->spj_model->cek_spj_pegawai($data->id);
			if ($cek_spj)
			{
				$judul = $cek_spj->uraian;
			}
			else
			{
				$judul = $data->judul;
			}
			$result['status'] = 'success';
			$result['judul']  = $judul;
			$result['data']   = $data;
		}
		else
		{
			$result['status'] = 'error';
			$result['judul']  = null;
			$result['data']   = null;
		}
		die(json_encode($result));
	}

	public function get_data_pemeliharaan()
	{
		$pemeliharaan_kode = base64_decode($this->uri->segment(4));
		$result = $this->bmn_pemeliharaan_model->get_detail_by_kode($pemeliharaan_kode);
		Template::set('result', $result);
		Template::render();
	}

	public function get_data_pemeliharaan_value()
	{
		$pemeliharaan_kode = base64_decode($this->uri->segment(4));
		$data = $this->bmn_pemeliharaan_model->get_detail_by_kode($pemeliharaan_kode);
		if ($data)
		{
			$result['status']     = 'success';
			$result['keterangan'] = $data->keterangan;
			$result['data']       = $data;
		}
		else
		{
			$result['status']     = 'error';
			$result['keterangan'] = null;
			$result['data']       = null;
		}
		die(json_encode($result));
	}

	public function get_data_jenis_pajak()
	{
		$jenis_pajak_id = $this->input->post('jenis_pajak_id');
		$this->db->select('*');
		$this->db->from('z_parameter_spj_jenis_pajak');
		$this->db->where('id', $jenis_pajak_id);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->row();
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

	public function tanggal_indo($tanggal, $cetak_hari = false){
		$hari = array ( 1 =>    'Senin',
			'Selasa',
			'Rabu',
			'Kamis',
			'Jumat',
			'Sabtu',
			'Minggu'
		);

		$bulan = array (1 =>   'Januari',
			'Februari',
			'Maret',
			'April',
			'Mei',
			'Juni',
			'Juli',
			'Agustus',
			'September',
			'Oktober',
			'November',
			'Desember'
		);
		$split    = explode('-', $tanggal);
		$tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];

		if ($cetak_hari) {
			$num = date('N', strtotime($tanggal));
			return $hari[$num] . ', ' . $tgl_indo;
		}
		return $tgl_indo;
	}

	public function mapping_transportasi_duplicate()
	{
		$this->auth->restrict('Espj.Admin.Mapping_transportasi');
		$tahun_sebelum = $this->uri->segment(4);
		$tahun_sesudah = $this->uri->segment(5);
		
		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_transportasi");
		$this->db->where("tahun", $tahun_sebelum);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		
		if ($result && $tahun_sebelum != $tahun_sesudah)
		{
			foreach ($result as $row)
			{
				$data = array(
					"tahun"              => $tahun_sesudah,
					"metode_pengeluaran" => $row->metode_pengeluaran,
					"keterangan"         => $row->keterangan,
					"jenis"              => $row->jenis,
					"kelas"              => $row->kelas,
					"provinsi_id_asal"   => $row->provinsi_id_asal,
					"kabkota_id_asal"    => $row->kabkota_id_asal,
					"provinsi_id"        => $row->provinsi_id,
					"kabkota_id"         => $row->kabkota_id,
					"nominal"            => $row->nominal,
					"created_by"         => $this->auth->user_id(),
					"created_username"   => $this->auth->user_name(),
					"created_on"         => date('Y-m-d H:i:s', time()),
				);
		
				$hasil = $this->parameter_sbm_mapping_transportasi_model->insert($data);
			}
		}

		die(var_dump($hasil));
	}

	public function mapping_harian_duplicate()
	{
		$this->auth->restrict('Espj.Admin.Mapping_harian');
		$tahun_sebelum = $this->uri->segment(4);
		$tahun_sesudah = $this->uri->segment(5);

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_harian");
		$this->db->where("tahun", $tahun_sebelum);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();

		if ($result && $tahun_sebelum != $tahun_sesudah)
		{
			foreach ($result as $row)
			{
				$data = array(
					"tahun"            => $tahun_sesudah,
					"sbm_kategori_id"  => $row->sbm_kategori_id,
					"provinsi_id"      => $row->provinsi_id,
					"kabkota_id"       => $row->kabkota_id,
					"spj_jenis_id"     => $row->spj_jenis_id,
					"spj_kategori_id"  => $row->spj_kategori_id,
					"nominal"          => $row->nominal,
					"created_by"       => $this->auth->user_id(),
					"created_username" => $this->auth->user_name(),
					"created_on"       => date('Y-m-d H:i:s', time()),
				);

				$hasil = $this->parameter_sbm_mapping_harian_model->insert($data);
			}
		}

		die(var_dump($hasil));
	}

	public function mapping_paket_meeting_duplicate()
	{
		$this->auth->restrict('Espj.Admin.Mapping_paket_meeting');
		$tahun_sebelum = $this->uri->segment(4);
		$tahun_sesudah = $this->uri->segment(5);

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_paket_meeting");
		$this->db->where("tahun", $tahun_sebelum);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();

		if ($result && $tahun_sebelum != $tahun_sesudah)
		{
			foreach ($result as $row)
			{
				$data = array(
					"tahun"             => $tahun_sesudah,
					"provinsi_id"       => $row->provinsi_id,
					"kabkota_id"        => $row->kabkota_id,
					"nominal_halfday"   => $row->nominal_halfday,
					"nominal_fullday"   => $row->nominal_fullday,
					"nominal_fullboard" => $row->nominal_fullboard,
					"created_by"        => $this->auth->user_id(),
					"created_username"  => $this->auth->user_name(),
					"created_on"        => date('Y-m-d H:i:s', time()),
				);

				$hasil = $this->parameter_sbm_mapping_paket_meeting_model->insert($data);
			}
		}

		die(var_dump($hasil));
	}

	public function mapping_penginapan_duplicate()
	{
		$this->auth->restrict('Espj.Admin.Mapping_penginapan');
		$tahun_sebelum = $this->uri->segment(4);
		$tahun_sesudah = $this->uri->segment(5);

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_penginapan");
		$this->db->where("tahun", $tahun_sebelum);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();

		if ($result && $tahun_sebelum != $tahun_sesudah)
		{
			foreach ($result as $row)
			{
				$data = array(
					"tahun"             => $tahun_sesudah,
					"keterangan"        => $row->keterangan,
					"provinsi_id"       => $row->provinsi_id,
					"kabkota_id"        => $row->kabkota_id,
					"nominal_a"   		=> $row->nominal_a,
					"nominal_b"   		=> $row->nominal_b,
					"nominal_c" 		=> $row->nominal_c,
					"nominal_d" 		=> $row->nominal_d,
					"created_by"        => $this->auth->user_id(),
					"created_username"  => $this->auth->user_name(),
					"created_on"        => date('Y-m-d H:i:s', time()),
				);

				$hasil = $this->parameter_sbm_mapping_penginapan_model->insert($data);
			}
		}

		die(var_dump($hasil));
	}

	public function mapping_lain_duplicate()
	{
		$this->auth->restrict('Espj.Admin.Mapping_lain');
		$tahun_sebelum = $this->uri->segment(4);
		$tahun_sesudah = $this->uri->segment(5);

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_mapping_lain");
		$this->db->where("tahun", $tahun_sebelum);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();

		if ($result && $tahun_sebelum != $tahun_sesudah)
		{
			foreach ($result as $row)
			{
				$data = array(
					"tahun"             => $tahun_sesudah,
					"sbm_lain_id"       => $row->sbm_lain_id,
					"nominal"           => $row->nominal,
					"created_by"        => $this->auth->user_id(),
					"created_username"  => $this->auth->user_name(),
					"created_on"        => date('Y-m-d H:i:s', time()),
				);

				$hasil = $this->parameter_sbm_mapping_lain_model->insert($data);
			}
		}

		die(var_dump($hasil));
	}

	public function mapping_honorarium_duplicate()
	{
		$this->auth->restrict('Espj.Parameter.Honorarium_narasumber');
		$tahun_sebelum = $this->uri->segment(4);
		$tahun_sesudah = $this->uri->segment(5);

		$this->db->select("*", false);
		$this->db->from("z_parameter_sbm_honorarium_narasumber");
		$this->db->where("tahun", $tahun_sebelum);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();

		if ($result && $tahun_sebelum != $tahun_sesudah)
		{
			foreach ($result as $row)
			{
				$data = array(
					"tahun"             => $tahun_sesudah,
					"nama"              => $row->nama,
					"tarif"             => $row->tarif,
					"created_by"        => $this->auth->user_id(),
					"created_username"  => $this->auth->user_name(),
					"created_on"        => date('Y-m-d H:i:s', time()),
				);

				$hasil = $this->parameter_sbm_honorarium_narasumber_model->insert($data);
			}
		}

		die(var_dump($hasil));
	}

	public function get_kategori_sbm_detail()
	{
		$metode_pengeluaran = $this->input->post('metode_pengeluaran');
		$sbm_kategori_id    = $this->input->post('sbm_kategori_id');
		
		$this->db->select('*');
		$this->db->from('z_parameter_sbm_kategori_detail');
		$this->db->where("sbm_kategori_id", $sbm_kategori_id);
		$this->db->where("metode_pengeluaran", $metode_pengeluaran);
		$this->db->where('deleted', 0);
		$data =  $this->db->get()->result();
		die(json_encode($data));
	}
}
