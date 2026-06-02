<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Admin extends Cms_Controller {

	var $module_path = '/pasti';
	var $controller_path = '/admin';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('pasti_layanan_model', null, true);
        $this->load->model('pasti_layanan_agen_model', null, true);
        $this->load->model('pasti_master_kategori_model', null, true);
        $this->load->model('pasti_master_kategori_sub_model', null, true);
        $this->load->model('pasti_master_prioritas_model', null, true);
        $this->load->model('pasti_master_status_model', null, true);
        $this->load->model('pasti_tiket_model', null, true);
        $this->load->model('pasti_tiket_assignment_model', null, true);
        $this->load->model('pasti_tiket_komentar_model', null, true);
        $this->load->model('pasti_tiket_lampiran_model', null, true);
        $this->load->model('pasti_tiket_log_model', null, true);
        $this->load->model('pasti_tiket_rating_model', null, true);
	}

	public function index() 
	{
		$this->auth->restrict('Pasti.Pasti.Index');

        Template::redirect($this->module_path.$this->controller_path.'/layanan');
		Template::set('toolbar_title', 'Pusat Informasi Dan Solusi Seputar Sistem Informasi');
		Template::render('wide_simwas');
	}

    public function layanan() 
	{
		$this->auth->restrict('Pasti.Admin.layanan');

        Template::set('toolbar_title', 'Kelola Layanan PASTI');
		Template::render();
	}
    
    public function layanan_list() 
	{
		$this->auth->restrict('Pasti.Admin.layanan');

        $result = $this->pasti_layanan_model->get_list();
        Template::set('result', $result);
        
        Template::set('toolbar_title', 'Daftar Layanan Pusat Informasi Dan Solusi Seputar Sistem Informasi');
		Template::render();
	}

    public function layanan_form() 
	{
		$this->auth->restrict('Pasti.Admin.layanan');
		$id = $this->input->post('id');

        $detail = $this->pasti_layanan_model->get_detail($id);
        Template::set('detail', $detail);
        
        Template::set('id', $id);
        Template::set('toolbar_title', 'Kelola Layanan PASTI');
		Template::render();
	} 

    public function layanan_save()
    {
        $this->auth->restrict('Pasti.Admin.layanan');
        $id        = $this->input->post('id');
        $nama      = $this->input->post('nama');
        $deskripsi = $this->input->post('deskripsi');

        $data = array(
            'nama'      => $nama,
            'deskripsi' => $deskripsi,
        );

        if ($id != null) {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_layanan_model->update($id, $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_layanan_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data layanan berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data layanan gagal disimpan';
        }

        die(json_encode($result));
    }

    public function layanan_delete()
    {
        $this->auth->restrict('Pasti.Admin.layanan');
        $id    = $this->input->post('id');
        $hasil = $this->pasti_layanan_model->soft_delete($id);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data layanan berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data layanan gagal dihapus';
        }

        die(json_encode($result));
    }

    public function layanan_user() 
	{
		$this->auth->restrict('Pasti.Admin.Layanan_user');

        Template::set('toolbar_title', 'Kelola User PASTI');
		Template::render();
	}
    
    public function layanan_user_list() 
	{
		$this->auth->restrict('Pasti.Admin.Layanan_user');

        $result = $this->pasti_layanan_model->get_list();
        Template::set('result', $result);
        
        Template::set('toolbar_title', 'Daftar User Pusat Informasi Dan Solusi Seputar Sistem Informasi');
		Template::render();
	}

    public function layanan_user_form() 
	{
		$this->auth->restrict('Pasti.Admin.Layanan_user');
		$layanan_id = $this->input->post('layanan_id');
		$id         = $this->input->post('id');

        $detail = $this->pasti_layanan_agen_model->get_detail($id);
        Template::set('detail', $detail);

        $list_pegawai[''] = 'Pilih User';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_pegawai[$row->id] = $row->nama; }
		Template::set('list_pegawai', $list_pegawai);

        $list_role = array(
            ''  => 'Pilih Role',
            '1' => 'Admin',
            '2' => 'Supervisor',
            '3' => 'Agent',
        );
        Template::set('list_role', $list_role);
        
        Template::set('layanan_id', $layanan_id);
        Template::set('id', $id);
        Template::set('toolbar_title', 'Kelola User PASTI');
		Template::render();
	} 

    public function layanan_user_save() 
    {
        $this->auth->restrict('Pasti.Admin.Layanan_user');
        $id         = $this->input->post('id');
        $layanan_id = $this->input->post('layanan_id');
        $pegawai_id = $this->input->post('pegawai_id');
        $role       = $this->input->post('role');

        $data = array(
            'layanan_id' => $layanan_id,
            'pegawai_id' => $pegawai_id,
            'role'       => $role,
        );
        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_layanan_agen_model->update($id, $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_layanan_agen_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data user berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data user gagal disimpan';
        }

        die(json_encode($result));
    }

    public function layanan_user_delete() 
    {
        $this->auth->restrict('Pasti.Admin.Layanan_user');
        $id    = $this->input->post('id');
        $hasil = $this->pasti_layanan_agen_model->soft_delete($id);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data user berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data user gagal dihapus';
        }

        die(json_encode($result));
    }

    public function layanan_kategori() 
	{
		$this->auth->restrict('Pasti.Admin.Layanan_kategori');

        Template::set('toolbar_title', 'Kelola Kategori Layanan PASTI');
		Template::render();
	}

    public function layanan_kategori_list() 
	{
		$this->auth->restrict('Pasti.Admin.Layanan_kategori');

        $result = $this->pasti_layanan_model->get_list();
        Template::set('result', $result);
        
        Template::set('toolbar_title', 'Daftar Kategori Layanan Pusat Informasi Dan Solusi Seputar Sistem Informasi');
		Template::render();
	}

    public function layanan_kategori_form() 
	{
		$this->auth->restrict('Pasti.Admin.Layanan_kategori');
		$layanan_id = $this->input->post('layanan_id');
		$id         = $this->input->post('id');

        $detail = $this->pasti_master_kategori_model->get_detail($id);
        Template::set('detail', $detail);

        Template::set('layanan_id', $layanan_id);
        Template::set('id', $id);
        Template::set('toolbar_title', 'Kelola Kategori Layanan PASTI');
		Template::render();
	} 

    public function layanan_kategori_sub_form() 
	{
		$this->auth->restrict('Pasti.Admin.Layanan_kategori');
		$kategori_id = $this->input->post('kategori_id');
		$id          = $this->input->post('id');

        $kategori = $this->pasti_master_kategori_model->get_detail($kategori_id);
        Template::set('kategori', $kategori);

        $detail = $this->pasti_master_kategori_sub_model->get_detail($id);
        Template::set('detail', $detail);

        $list_approval = array(
            '0' => 'Tidak',
            '1' => 'Ya',
        );
        Template::set('list_approval', $list_approval);

        Template::set('kategori_id', $kategori_id);
        Template::set('id', $id);
        Template::set('toolbar_title', 'Kelola Sub Kategori Layanan PASTI');
		Template::render();
	} 

    public function layanan_kategori_save() 
    {
        $this->auth->restrict('Pasti.Admin.Layanan_kategori');
        $id         = $this->input->post('id');
        $layanan_id = $this->input->post('layanan_id');
        $nama       = $this->input->post('nama');

        $data = array(
            'layanan_id' => $layanan_id,
            'nama'       => $nama,
        );
        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_master_kategori_model->update($id, $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_master_kategori_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data kategori berhasil disimpan';    
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kategori gagal disimpan';
        }

        die(json_encode($result));
    }

    function layanan_kategori_sub_save() 
    {
        $this->auth->restrict('Pasti.Admin.Layanan_kategori');
        $id               = $this->input->post('id');
        $kategori_id      = $this->input->post('kategori_id');
        $nama             = $this->input->post('nama');
        $approval         = $this->input->post('approval');
        $data = array(
            'kategori_id' => $kategori_id,
            'nama'        => $nama,
            'approval'    => $approval,
        );
        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_master_kategori_sub_model->update($id, $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_master_kategori_sub_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data sub kategori berhasil disimpan';    
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data sub kategori gagal disimpan';
        }    

        die(json_encode($result));
    }

    public function layanan_kategori_delete() 
    {
        $this->auth->restrict('Pasti.Admin.Layanan_kategori');
        $id    = $this->input->post('id');
        $hasil = $this->pasti_master_kategori_model->soft_delete($id);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data kategori berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data kategori gagal dihapus';
        }    

        die(json_encode($result));
    }

    public function layanan_kategori_sub_delete() 
    {
        $this->auth->restrict('Pasti.Admin.Layanan_kategori');
        $id    = $this->input->post('id');
        $hasil = $this->pasti_master_kategori_sub_model->soft_delete($id);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data sub kategori berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data sub kategori gagal dihapus';
        }        

        die(json_encode($result));
    }

    public function layanan_parameter()
    {
        $this->auth->restrict('Pasti.Admin.Layanan_parameter');

        Template::set('toolbar_title', 'Kelola Parameter Layanan PASTI');
		Template::render();
    }

    public function layanan_parameter_prioritas_list()
    {
        $this->auth->restrict('Pasti.Admin.Layanan_parameter');

        $result = $this->pasti_master_prioritas_model->get_list();
        Template::set('result', $result);

        Template::set('toolbar_title', 'Daftar Parameter Prioritas Layanan');
        Template::render();
    }

    public function layanan_parameter_status_list()
    {
        $this->auth->restrict('Pasti.Admin.Layanan_parameter');

        $result = $this->pasti_master_status_model->get_list();
        Template::set('result', $result);

        Template::set('toolbar_title', 'Daftar Parameter Status Layanan');
        Template::render();
    }

    public function layanan_parameter_prioritas_form()
    {
        $this->auth->restrict('Pasti.Admin.Layanan_parameter');
		$id = $this->input->post('id');
        
        $detail = $this->pasti_master_prioritas_model->get_detail($id);
        Template::set('detail', $detail);

        Template::set('id', $id);
        Template::set('toolbar_title', 'Kelola Parameter Layanan PASTI');
        Template::render();
    }

    public function layanan_parameter_status_form()
    {
        $this->auth->restrict('Pasti.Admin.Layanan_parameter');
		$id = $this->input->post('id');
        
        $detail = $this->pasti_master_status_model->get_detail($id);
        Template::set('detail', $detail);

        Template::set('id', $id);
        Template::set('toolbar_title', 'Kelola Parameter Layanan PASTI');
        Template::render();
    }

    public function layanan_parameter_prioritas_save() 
    {
        $this->auth->restrict('Pasti.Admin.Layanan_parameter');
        $id   = $this->input->post('id');
        $nama = $this->input->post('nama');
        $data = array(
            'nama' => $nama,
        );
        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_master_prioritas_model->update($id, $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_master_prioritas_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data parameter prioritas berhasil disimpan';    
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data parameter prioritas gagal disimpan';
        }    

        die(json_encode($result));
    }

    public function layanan_parameter_status_save() 
    {
        $this->auth->restrict('Pasti.Admin.Layanan_parameter');
        $id   = $this->input->post('id');
        $nama = $this->input->post('nama');
        $data = array(
            'nama' => $nama,
        );
        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_master_status_model->update($id, $data);
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->pasti_master_status_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data parameter status berhasil disimpan';    
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data parameter status gagal disimpan';
        }    

        die(json_encode($result));
    }

    public function layanan_parameter_prioritas_delete() 
    {
        $this->auth->restrict('Pasti.Admin.Layanan_parameter');
        $id    = $this->input->post('id');
        $hasil = $this->pasti_master_prioritas_model->soft_delete($id);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data parameter prioritas berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data parameter prioritas gagal dihapus';
        }    

        die(json_encode($result));
    }

    public function layanan_parameter_status_delete() 
    {
        $this->auth->restrict('Pasti.Admin.Layanan_parameter');
        $id    = $this->input->post('id');
        $hasil = $this->pasti_master_status_model->soft_delete($id);
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data parameter status berhasil dihapus';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data parameter status gagal dihapus';
        }    

        die(json_encode($result));
    }
}