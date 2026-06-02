<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Admin extends Cms_Controller {

	var $module_path = '/crm';
	var $controller_path = '/admin';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('crm_posts_model', null, true);
		$this->load->model('crm_posts_file_model', null, true);
	}

	public function post() 
	{
		$this->auth->restrict('Crm.Admin.Post');
		$result_berita     = $this->crm_posts_model->get_list_posts('BERITA');
		$result_pengumuman = $this->crm_posts_model->get_list_posts('PENGUMUMAN');
		$result_perubahan  = $this->crm_posts_model->get_list_posts('LOG PERUBAHAN');
		Template::set('result_berita', $result_berita);
		Template::set('result_pengumuman', $result_pengumuman);
		Template::set('result_perubahan', $result_perubahan);
		Template::set('toolbar_title', 'Daftar Postingan');
		Template::render();
	}

    public function post_manage() 
	{
		$this->auth->restrict('Crm.Admin.Post_manage');
		$id     = base64_decode($this->uri->segment(4));
		$detail = $this->crm_posts_model->get_detail_posts($id);
        $file   = $this->crm_posts_model->get_list_posts_file($id, 'ALL');
		Template::set('id', $id);
		Template::set('detail', $detail);
		Template::set('file', $file);

        $list_type = array(
			''              => 'Pilih',
			'BERITA'        => 'BERITA',
			'PENGUMUMAN'    => 'PENGUMUMAN',
			'LOG PERUBAHAN' => 'LOG PERUBAHAN',
		);
		Template::set('list_type', $list_type);

		$list_popup = array(
			'0' => 'TIDAK',
			'1' => 'YA',
		);
		Template::set('list_popup', $list_popup);

        $list_status = array(
			'0' => 'DRAFT',
			'1' => 'PUBLISH',
		);
		Template::set('list_status', $list_status);

        $list_author[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_manajemen_auditor WHERE deleted = 0 AND users_id != 0 AND active = 1 AND internal = 1 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) { $list_author[$row->id] = $row->nama; }
		Template::set('list_author', $list_author);

		$users = $this->crm_posts_model->get_data_pegawai($this->auth->user_id());
        if ($detail) {
            $author = $detail->author;
        } else {
            $author = $users->id;
        }
		Template::set('author', $author);

        if ($this->input->post('submit')) {
			$return = $this->post_save();
            if ($return) {
                Template::set_message('Berhasil menyimpan konten', 'success');
                Template::redirect($this->module_path . $this->controller_path . '/post');
            } else {
                Template::set_message('Gagal menyimpan konten', 'error');
                Template::redirect($this->module_path . $this->controller_path . '/post');
            }
		}

		Template::set('toolbar_title', 'Kelola Postingan');
		Template::render();
	}

    public function post_preview()
	{
		$this->auth->restrict('Crm.Admin.Post');
		$post_id = base64_decode($this->uri->segment(4));
		$detail  = $this->crm_posts_model->get_detail_posts($post_id);
		Template::set('detail', $detail);

        $file = $this->crm_posts_model->get_list_posts_file($post_id, '0');
		Template::set('file', $file);

        $thumbnail = $this->crm_posts_model->get_list_posts_file($post_id, '1');
		Template::set('thumbnail', $thumbnail);

        Template::set('toolbar_title', 'Preview Konten');
		Template::render();
	}

	public function post_view()
	{
		$this->auth->restrict('Crm.Admin.Post');
		$post_id = base64_decode($this->uri->segment(4));
		
		$detail  = $this->crm_posts_model->get_detail_posts($post_id);
		Template::set('detail', $detail);

		$views     = $this->crm_posts_model->get_list_posts_view($post_id);
		Template::set('views', $views);

        Template::set('toolbar_title', $detail->title);
		Template::render();
	}

    public function post_thumbnail()
	{
		$this->auth->restrict('Crm.Admin.Post');
		$post_id = base64_decode($this->uri->segment(4));
		$detail  = $this->crm_posts_model->get_detail_posts($post_id);
		Template::set('detail', $detail);

        $file = $this->crm_posts_model->get_list_posts_file_thumbnail($post_id);
		Template::set('file', $file);

        Template::set('toolbar_title', 'Set Thumbnail');
		Template::render();
	}

    public function post_save() 
	{
		$this->auth->restrict('Crm.Admin.Post_manage');

        $id           = $this->input->post('id');
		$title        = $this->input->post('title');
		$content      = $this->input->post('content');
		$author       = $this->input->post('author');
		$type         = $this->input->post('type');
		$category_id  = $this->input->post('category_id');
		$popup  	  = $this->input->post('popup');
		$status       = $this->input->post('status');
		$published_at = $this->input->post('published_at');
		$expired_at   = $this->input->post('expired_at');
		
		if ($published_at != '') {
			$published_at = $published_at;
		} else {
			$published_at = null;
		}

        if ($expired_at != '') {
			$expired_at = $expired_at;
		} else {
			$expired_at = null;
		}

		$data = array(
			"title"        => $title,
			"content"      => $content,
			"author"       => $author,
			"type"         => $type,
			"category_id"  => $category_id,
			"popup"  	   => $popup,
			"status"       => $status,
			"published_at" => $published_at,
			"expired_at"   => $expired_at,
		);

        if ($id != '') {
            $data['modified_by']       = $this->auth->user_id();
            $data['modified_username'] = $this->auth->user_name();
            $data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $this->db->update("z_crm_posts", $data);
            $post_id = $id;
        } else {
            $data['created_by']       = $this->auth->user_id();
            $data['created_username'] = $this->auth->user_name();
            $data['created_on']       = date('Y-m-d H:i:s', time());
            $post_id = $this->crm_posts_model->insert($data);
        }

        $uploaddir 	= './uploads/lampiran/posts/';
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
                $_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
                $_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
                $_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
                $_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
                $_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
                $nama_file              = time() . '_' . $_FILES['files']["name"][$key];
                $size_file              = $_FILES['files']['size'][$key];
                $ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
                $files[]                = $nama_file;
                $config['file_name']    = $nama_file;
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
                        $data_file = array(
                            "post_id"    => $post_id,
                            "keterangan" => $keterangan,
                        );
                        $data_file['file_pendukung']   = $upload['file_name'];
                        $data_file['file_ukuran']      = $size_file;
                        $data_file['file_tipe']        = strtolower($ext_file);
                        $data_file['created_by']       = $this->auth->user_id();
                        $data_file['created_username'] = $this->auth->user_name();
                        $data_file['created_on']       = date('Y-m-d H:i:s', time());
                        $this->crm_posts_file_model->insert($data_file);
                    }
                }
            }
        }

        return $post_id;
	}

    public function post_delete()
	{
		$this->auth->restrict('Crm.Admin.Post_manage');
		$id  = base64_decode($this->uri->segment(4));
		$cek = $this->crm_posts_model->get_detail_posts($id);
		if ($cek) {
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_crm_posts", $data);
			if($hasil) {
				Template::set_message('Berhasil menghapus konten', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/post');
			} else {
				Template::set_message('Gagal menghapus konten', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/post');
			}
		} else {
			Template::set_message('Gagal menghapus konten dikarenakan tidak terdapat didalam database', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/post');
		}
	}

    public function post_file_delete()
	{
		$this->auth->restrict('Crm.Admin.Post_manage');
		$post_id = base64_decode($this->uri->segment(4));
		$id      = base64_decode($this->uri->segment(5));
		$cek     = $this->crm_posts_model->get_detail_posts_file($id);
		if ($cek) {
			$data['deleted']           = 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_crm_posts_file", $data);
			if($hasil) {
                $dir = './uploads/lampiran/post/' . $cek->file_pendukung;
				unlink($dir);

				Template::set_message('Berhasil menghapus file konten', 'success');
				Template::redirect($this->module_path.$this->controller_path.'/post_manage/'.base64_encode($post_id));
			} else {
				Template::set_message('Gagal menghapus file konten', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/post_manage/'.base64_encode($post_id));
			}
		} else {
			Template::set_message('Gagal menghapus file konten dikarenakan tidak terdapat didalam database', 'error');
			Template::redirect($this->module_path.$this->controller_path.'/post_manage/'.base64_encode($post_id));
		}
	}

    public function post_file_thumbnail_save()
	{
		$this->auth->restrict('Crm.Admin.Post_manage');
		$post_id   = base64_decode($this->uri->segment(4));
		$id        = base64_decode($this->uri->segment(5));
		$thumbnail = base64_decode($this->uri->segment(6));
		$redirect  = base64_decode($this->uri->segment(7));

        if ($redirect == 'post') {
            $url = $this->module_path.$this->controller_path.'/post';
        } else {
            $url = $this->module_path.$this->controller_path.'/post_manage/'.base64_encode($post_id);
        }

		$cek       = $this->crm_posts_model->get_detail_posts_file($id);
		if ($cek) {
			$data2['thumbnail'] = 0;
            $this->db->where("post_id", $post_id);
			$this->db->update("z_crm_posts_file", $data2);
            
			$data['thumbnail']         = $thumbnail;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $id);
			$hasil = $this->db->update("z_crm_posts_file", $data);
			if($hasil) {
				Template::set_message('Berhasil menyimpan thumbnail konten', 'success');
				Template::redirect($url);
			} else {
				Template::set_message('Gagal menyimpan thumbnail konten', 'error');
				Template::redirect($url);
			}
		} else {
			Template::set_message('Gagal menyimpan thumbnail konten dikarenakan tidak terdapat didalam database', 'error');
			Template::redirect($url);
		}
	}
}