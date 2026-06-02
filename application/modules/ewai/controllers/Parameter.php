<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Parameter extends Cms_Controller {

	var $module_path = '/ewai';
	var $controller_path = '/parameter';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
    $this->load->model('parameter_ak_unsur_model', null, true);
    $this->load->model('parameter_ak_unsur_sub_model', null, true);
		$this->load->model('parameter_ak_unsur_sub_butir_model', null, true);
    $this->load->model('parameter_ak_unsur_sub_butir_mapping_model', null, true);
    $this->load->model('parameter_ak_satuan_output_model', null, true);
	}

  public function angka_kredit()
	{
    $this->auth->restrict('Ewai.Parameter.Angka_kredit');

		$list_jabatan['ALL'] = 'Pilih Semua';
		$list_jabatan['0']   = 'Semua Jenjang';
		$query_jabatan = $this->db->query("SELECT * FROM z_parameter_pegawai_jabatan WHERE jenis_auditor IN('Ahli','Terampil') AND deleted = 0 ORDER BY urutan")->result();
		foreach ($query_jabatan as $row) { $list_jabatan[$row->id] = $row->nama; }
		Template::set('list_jabatan', $list_jabatan);

		Template::set('toolbar_title','Parameter Angka Kredit');
		Template::render('wide_simwas');
	}

  public function angka_kredit_unsur_list()
	{
    $this->auth->restrict('Ewai.Parameter.Angka_kredit');
    $result = $this->parameter_ak_unsur_model->get_list();
    Template::set('result', $result);
		Template::render();
	}

	public function angka_kredit_unsur_add()
	{
    $this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id = base64_decode($this->uri->segment(4));
    $detail = $this->parameter_ak_unsur_model->get_detail($id);
		Template::set('detail', $detail);
    Template::set('id', $id);
		Template::set('toolbar_title','Manage Unsur Angka Kredit');
		Template::render();
	}

	public function angka_kredit_unsur_save()
	{
		$this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id 	  = $this->input->post('id');
		$nama   = $this->input->post('nama');
		$urutan	= $this->input->post('urutan');

		if ($urutan == '') { $urutan = 0; }

		$data = array(
			'nama'   => $nama,
			'urutan' => $urutan,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_ak_unsur", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->parameter_ak_unsur_model->insert($data);
		}

		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Unsur angka kredit berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Unsur angka kredit gagal disimpan';
		}

		die(json_encode($result));
	}

	public function angka_kredit_unsur_delete()
	{
		$this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id = base64_decode($this->uri->segment(4));

		$data = array(
			'deleted'   				=> 1,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);

		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_ak_unsur", $data);

		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Unsur angka kredit berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Unsur angka kredit gagal dihapus';
		}

		die(json_encode($result));
	}

  public function angka_kredit_unsur_sub_list()
	{
    $this->auth->restrict('Ewai.Parameter.Angka_kredit');
    $result = $this->parameter_ak_unsur_sub_model->get_list('ALL');
    Template::set('result', $result);
		Template::render();
	}

	public function angka_kredit_unsur_sub_add()
	{
    $this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id = base64_decode($this->uri->segment(4));

    $detail = $this->parameter_ak_unsur_sub_model->get_detail($id);
		Template::set('detail', $detail);

		$list_unsur['0'] = 'Pilih Unsur';
		$query_unsur = $this->parameter_ak_unsur_model->get_list();
		foreach ($query_unsur as $row) {
			$list_unsur[$row->id] = $row->nama;
		}
		Template::set('list_unsur', $list_unsur);

    Template::set('id', $id);
		Template::set('toolbar_title','Manage Sub Unsur Angka Kredit');
		Template::render();
	}

	public function angka_kredit_unsur_sub_save()
	{
		$this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id 	  		= $this->input->post('id');
		$unsur_id   = $this->input->post('unsur_id');
		$keterangan	= $this->input->post('keterangan');
		$urutan			= $this->input->post('urutan');

		if ($urutan == '') { $urutan = 0; }

		$data = array(
			'unsur_id'   => $unsur_id,
			'keterangan' => $keterangan,
			'urutan' 		 => $urutan,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_ak_unsur_sub", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->parameter_ak_unsur_sub_model->insert($data);
		}

		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Sub unsur angka kredit berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Sub unsur angka kredit gagal disimpan';
		}

		die(json_encode($result));
	}

	public function angka_kredit_unsur_sub_delete()
	{
		$this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id = base64_decode($this->uri->segment(4));

		$data = array(
			'deleted'   				=> 1,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);

		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_ak_unsur_sub", $data);

		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Sub unsur angka kredit berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Sub unsur angka kredit gagal dihapus';
		}

		die(json_encode($result));
	}

	public function angka_kredit_unsur_sub_butir_list()
	{
		$jabatan_id = base64_decode($this->uri->segment(4));
    $this->auth->restrict('Ewai.Parameter.Angka_kredit');
    $result = $this->parameter_ak_unsur_sub_butir_model->get_list($jabatan_id);
		Template::set('jabatan_id', $jabatan_id);
    Template::set('result', $result);
		Template::render();
	}

	public function angka_kredit_unsur_sub_butir_mapping()
	{
		$jabatan_id = base64_decode($this->uri->segment(4));
    $this->auth->restrict('Ewai.Parameter.Angka_kredit');
    $result  = $this->parameter_ak_unsur_sub_butir_model->get_list($jabatan_id);
		$jabatan = $this->db->query("SELECT * FROM z_parameter_pegawai_jabatan WHERE jenis_auditor IN('Ahli','Terampil') AND deleted = 0 ORDER BY urutan")->result();

		Template::set('jabatan_id', $jabatan_id);
		Template::set('result', $result);
    Template::set('jabatan', $jabatan);
		Template::render();
	}

	public function angka_kredit_unsur_sub_butir_mapping_save()
	{
		$this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$unsur_id   			  = $this->input->post('unsur_id');
		$unsur_sub_id   	  = $this->input->post('unsur_sub_id');
		$unsur_sub_butir_id = $this->input->post('unsur_sub_butir_id');
		$jabatan_id			    = $this->input->post('jabatan_id');
		$status			        = $this->input->post('status');

		$data = array(
			'unsur_id'   			   => $unsur_id,
			'unsur_sub_id'   	   => $unsur_sub_id,
			'unsur_sub_butir_id' => $unsur_sub_butir_id,
		);

		if ($jabatan_id == '0')
		{
			if ($status == 1)
			{
				$list_jabatan = $this->db->query("SELECT * FROM z_parameter_pegawai_jabatan WHERE jenis_auditor IN('Ahli','Terampil') AND deleted = 0 ORDER BY urutan")->result();
				foreach ($list_jabatan as $row)
				{
					$cek_mapping = $this->parameter_ak_unsur_sub_butir_mapping_model->cek_mapping($unsur_sub_butir_id, $row->id);
					if ($cek_mapping)
					{
						$data['jabatan_id'] 			 = $row->id;
						$data['deleted'] 			 		 = 0;
						$data['modified_by']       = $this->auth->user_id();
						$data['modified_username'] = $this->auth->user_name();
						$data['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $cek_mapping->id);
						$hasil = $this->db->update("z_parameter_ak_unsur_sub_butir_mapping", $data);
					}
					else
					{
						$data['jabatan_id'] 		  = $row->id;
						$data['created_by']       = $this->auth->user_id();
						$data['created_username'] = $this->auth->user_name();
						$data['created_on']       = date('Y-m-d H:i:s', time());
						$hasil = $this->parameter_ak_unsur_sub_butir_mapping_model->insert($data);
					}
				}

				// Semua Jenjang
				$cek_mapping_0 = $this->parameter_ak_unsur_sub_butir_mapping_model->cek_mapping($unsur_sub_butir_id, '0');
				if ($cek_mapping_0)
				{
					$data['jabatan_id'] 			 = 0;
					$data['deleted'] 			 		 = 0;
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $cek_mapping_0->id);
					$hasil = $this->db->update("z_parameter_ak_unsur_sub_butir_mapping", $data);
				}
				else
				{
					$data['jabatan_id'] 			= 0;
					$data['created_by']       = $this->auth->user_id();
					$data['created_username'] = $this->auth->user_name();
					$data['created_on']       = date('Y-m-d H:i:s', time());
					$hasil = $this->parameter_ak_unsur_sub_butir_mapping_model->insert($data);
				}
			}
			else
			{
				$get_mapping = $this->parameter_ak_unsur_sub_butir_mapping_model->get_mapping($unsur_sub_butir_id, 'ALL');
				if ($get_mapping)
				{
					$data['deleted'] 			 		 = 1;
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("unsur_sub_butir_id", $unsur_sub_butir_id);
					$hasil = $this->db->update("z_parameter_ak_unsur_sub_butir_mapping", $data);
				}
			}
		}
		else
		{
			if ($status == 1)
			{
				$cek_mapping = $this->parameter_ak_unsur_sub_butir_mapping_model->cek_mapping($unsur_sub_butir_id, $jabatan_id);
				if ($cek_mapping)
				{
					$data['jabatan_id'] 			 = $jabatan_id;
					$data['deleted'] 			 		 = 0;
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $cek_mapping->id);
					$hasil = $this->db->update("z_parameter_ak_unsur_sub_butir_mapping", $data);
				}
				else
				{
					$data['jabatan_id'] 			= $jabatan_id;
					$data['created_by']       = $this->auth->user_id();
					$data['created_username'] = $this->auth->user_name();
					$data['created_on']       = date('Y-m-d H:i:s', time());
					$hasil = $this->parameter_ak_unsur_sub_butir_mapping_model->insert($data);
				}
			}
			else
			{
				$get_mapping = $this->parameter_ak_unsur_sub_butir_mapping_model->get_mapping($unsur_sub_butir_id, $jabatan_id);
				if ($get_mapping)
				{
					$data['deleted'] 			 		 = 1;
					$data['modified_by']       = $this->auth->user_id();
					$data['modified_username'] = $this->auth->user_name();
					$data['modified_on']       = date('Y-m-d H:i:s', time());
					$this->db->where("id", $get_mapping->id);
					$hasil = $this->db->update("z_parameter_ak_unsur_sub_butir_mapping", $data);
				}
			}

			$this->angka_kredit_unsur_sub_butir_mapping_update($unsur_id, $unsur_sub_id, $unsur_sub_butir_id);
		}

		if ($hasil) {
			$result['status'] = 'success';
			if ($status == 1) {
				$result['msg']    = 'Butir kegiatan berhasil dimapping';
			}
			else {
				$result['msg']    = 'Butir kegiatan dilepas dari mapping';
			}
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Butir kegiatan gagal disimpan';
		}

		die(json_encode($result));
	}

	public function angka_kredit_unsur_sub_butir_mapping_update($unsur_id, $unsur_sub_id, $unsur_sub_butir_id)
	{
		$this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$do_update = true;
		$list_jabatan = $this->db->query("SELECT * FROM z_parameter_pegawai_jabatan WHERE jenis_auditor IN('Ahli','Terampil') AND deleted = 0 ORDER BY urutan")->result();
		foreach ($list_jabatan as $row)
		{
			$cek_jabatan = $this->parameter_ak_unsur_sub_butir_mapping_model->get_mapping($unsur_sub_butir_id, $row->id);
			if (!$cek_jabatan)
			{
				$do_update = false;
			}
		}

		$data = array(
			'unsur_id'   			   => $unsur_id,
			'unsur_sub_id'   	   => $unsur_sub_id,
			'unsur_sub_butir_id' => $unsur_sub_butir_id,
		);

		$cek_mapping = $this->parameter_ak_unsur_sub_butir_mapping_model->cek_mapping($unsur_sub_butir_id, '0');
		if ($do_update)
		{
			if ($cek_mapping)
			{
				$data['jabatan_id'] 			 = 0;
				$data['deleted'] 					 = 0;
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $cek_mapping->id);
				$this->db->update("z_parameter_ak_unsur_sub_butir_mapping", $data);
			}
			else
			{
				$data['jabatan_id'] 			= 0;
				$data['created_by']       = $this->auth->user_id();
				$data['created_username'] = $this->auth->user_name();
				$data['created_on']       = date('Y-m-d H:i:s', time());
				$this->parameter_ak_unsur_sub_butir_mapping_model->insert($data);
			}
		}
		else
		{
			if ($cek_mapping)
			{
				$data['jabatan_id'] 			 = 0;
				$data['deleted'] 					 = 1;
				$data['modified_by']       = $this->auth->user_id();
				$data['modified_username'] = $this->auth->user_name();
				$data['modified_on']       = date('Y-m-d H:i:s', time());
				$this->db->where("id", $cek_mapping->id);
				$this->db->update("z_parameter_ak_unsur_sub_butir_mapping", $data);
			}
		}

		return true;
	}

	public function angka_kredit_unsur_sub_butir_add()
	{
    $this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id = base64_decode($this->uri->segment(4));

    $detail = $this->parameter_ak_unsur_sub_butir_model->get_detail($id);
		Template::set('detail', $detail);

		$get_detail = $this->parameter_ak_unsur_sub_butir_mapping_model->get_detail($id, 'ALL');
		if ($get_detail)
		{
			foreach ($get_detail as $row)
			{
				$jabatan_id[] = $row->jabatan_id;
			}
		}
		Template::set('jabatan_id', $jabatan_id);

		$list_unsur['0'] = 'Pilih Unsur';
		$query_unsur = $this->parameter_ak_unsur_model->get_list();
		foreach ($query_unsur as $row) { $list_unsur[$row->id] = $row->nama; }
		Template::set('list_unsur', $list_unsur);

		$list_satuan_output['0'] = 'Pilih Satuan Output';
		$query_satuan = $this->parameter_ak_satuan_output_model->get_list();
		foreach ($query_satuan as $row) { $list_satuan_output[$row->id] = $row->nama; }
		Template::set('list_satuan_output', $list_satuan_output);

		$list_jabatan['0'] = 'Semua Jenjang';
		$query_jabatan = $this->db->query("SELECT * FROM z_parameter_pegawai_jabatan WHERE jenis_auditor IN('Ahli','Terampil') AND deleted = 0 ORDER BY urutan")->result();
		foreach ($query_jabatan as $row) { $list_jabatan[$row->id] = $row->nama; }
		Template::set('list_jabatan', $list_jabatan);

		if ($detail)
		{
			$list_unsur_sub['0'] = 'Pilih Sub Unsur';
			$query_unsur_sub = $this->parameter_ak_unsur_sub_model->get_list($detail->unsur_id);
			foreach ($query_unsur_sub as $row) { $list_unsur_sub[$row->id] = $row->keterangan; }
			Template::set('list_unsur_sub', $list_unsur_sub);
		}
		else
		{
			$list_unsur_sub['0'] = 'Pilih Sub Unsur';
			Template::set('list_unsur_sub', $list_unsur_sub);
		}

    Template::set('id', $id);
		Template::set('toolbar_title','Manage Butir Kegiatan');
		Template::render();
	}

	public function angka_kredit_unsur_sub_butir_save()
	{
		$this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id 	  					= $this->input->post('id');
		$unsur_id   			= $this->input->post('unsur_id');
		$unsur_sub_id   	= $this->input->post('unsur_sub_id');
		$header						= $this->input->post('header');
		$keterangan				= $this->input->post('keterangan');
		$satuan_output_id	= $this->input->post('satuan_output_id');
		$angka_kredit			= $this->input->post('angka_kredit');
		$urutan						= $this->input->post('urutan');
		$jabatan_id			  = $this->input->post('jabatan_id');

		if ($urutan == '') { $urutan = 0; }

		$data = array(
			'unsur_id'   			 => $unsur_id,
			'unsur_sub_id'   	 => $unsur_sub_id,
			'header' 			 		 => $header,
			'keterangan' 			 => $keterangan,
			'satuan_output_id' => $satuan_output_id,
			'angka_kredit'   	 => $angka_kredit,
			'urutan' 		 			 => $urutan,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_ak_unsur_sub_butir", $data);
			$unsur_sub_butir_id = $id;
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->parameter_ak_unsur_sub_butir_model->insert($data);
			$unsur_sub_butir_id = $hasil;
		}

		if ($hasil) {

			if (count($jabatan_id) > 0) {
				$get_detail = $this->parameter_ak_unsur_sub_butir_mapping_model->get_detail($unsur_sub_butir_id, 'ALL');
				if ($get_detail)
				{
					$deleted['deleted'] = 1;
					$this->db->where("unsur_sub_butir_id", $unsur_sub_butir_id);
					$this->db->update("z_parameter_ak_unsur_sub_butir_mapping", $deleted);
				}

				for ($i = 0; $i < count($jabatan_id); $i++) {
					$data_mapping = array(
						'unsur_id'   			   => $unsur_id,
						'unsur_sub_id'   	   => $unsur_sub_id,
						'unsur_sub_butir_id' => $unsur_sub_butir_id,
						'jabatan_id' 				 => $jabatan_id[$i],
					);

					$cek_mapping = $this->parameter_ak_unsur_sub_butir_mapping_model->cek_mapping($unsur_sub_butir_id, $jabatan_id[$i]);
					if ($cek_mapping)
					{
						$data_mapping['deleted']       	   = 0;
						$data_mapping['modified_by']       = $this->auth->user_id();
						$data_mapping['modified_username'] = $this->auth->user_name();
						$data_mapping['modified_on']       = date('Y-m-d H:i:s', time());
						$this->db->where("id", $cek_mapping->id);
						$this->db->update("z_parameter_ak_unsur_sub_butir_mapping", $data_mapping);
					}
					else
					{
						$data_mapping['created_by']       = $this->auth->user_id();
						$data_mapping['created_username'] = $this->auth->user_name();
						$data_mapping['created_on']       = date('Y-m-d H:i:s', time());
						$this->parameter_ak_unsur_sub_butir_mapping_model->insert($data_mapping);
					}
				}

				// Update Mapping Jika Semua Jenjang
				$this->angka_kredit_unsur_sub_butir_mapping_update($unsur_id, $unsur_sub_id, $unsur_sub_butir_id);
			}

			$result['status'] = 'success';
			$result['msg']    = 'Butir kegiatan berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Butir kegiatan gagal disimpan';
		}

		die(json_encode($result));
	}

	public function angka_kredit_unsur_sub_butir_delete()
	{
		$this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id = base64_decode($this->uri->segment(4));

		$data = array(
			'deleted'   				=> 1,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);

		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_ak_unsur_sub_butir", $data);

		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Butir kegiatan berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Butir kegiatan gagal dihapus';
		}

		die(json_encode($result));
	}

  public function angka_kredit_satuan_output_list()
  {
    $this->auth->restrict('Ewai.Parameter.Angka_kredit');
    $result = $this->parameter_ak_satuan_output_model->get_list();
    Template::set('result', $result);
    Template::render();
  }

	public function angka_kredit_satuan_output_add()
	{
    $this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id = base64_decode($this->uri->segment(4));
    $detail = $this->parameter_ak_satuan_output_model->get_detail($id);
		Template::set('detail', $detail);
    Template::set('id', $id);
		Template::set('toolbar_title','Manage Satuan Output Angka Kredit');
		Template::render();
	}

	public function angka_kredit_satuan_output_save()
	{
		$this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id 	  = $this->input->post('id');
		$nama   = $this->input->post('nama');

		$data = array(
			'nama'   => $nama,
		);

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_parameter_ak_satuan_output", $data);
		} else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$hasil = $this->parameter_ak_satuan_output_model->insert($data);
		}

		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Satuan output angka kredit berhasil disimpan';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Satuan output angka kredit gagal disimpan';
		}

		die(json_encode($result));
	}

	public function angka_kredit_satuan_output_delete()
	{
		$this->auth->restrict('Ewai.Parameter.Angka_kredit');
		$id = base64_decode($this->uri->segment(4));

		$data = array(
			'deleted'   				=> 1,
			'modified_by'       => $this->auth->user_id(),
			'modified_username' => $this->auth->user_name(),
			'modified_on'       => date('Y-m-d H:i:s', time()),
		);

		$this->db->where("id", $id);
		$hasil = $this->db->update("z_parameter_ak_satuan_output", $data);

		if ($hasil) {
			$result['status'] = 'success';
			$result['msg']    = 'Satuan output angka kredit berhasil dihapus';
		} else {
			$result['status'] = 'error';
			$result['msg']    = 'Satuan output angka kredit gagal dihapus';
		}

		die(json_encode($result));
	}

	public function get_sub_unsur()
	{
		$unsur_id = $this->input->post('unsur_id');
		$data = $this->parameter_ak_unsur_sub_model->get_list($unsur_id);
		Template::set('data',$data);
		die(json_encode($data));
	}
}
