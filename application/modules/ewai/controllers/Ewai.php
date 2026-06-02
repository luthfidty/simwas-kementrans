<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ewai extends Cms_Controller {

	var $module_path = '/ewai';
	var $controller_path = '/ewai';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('wai_kgb_model', null, true);
		$this->load->model('profil/ewai_model', null, true);
		$this->load->model('crm/crm_posts_model', null, true);
		$this->load->model('crm/crm_posts_view_model', null, true);
	}

	public function index()
	{
		$this->auth->restrict('Ewai.Ewai.Index');

		Template::redirect($this->module_path.$this->controller_path.'/index2/');

		$list_status_pegawai['ALL'] = 'Pilih Semua';
		$query = $this->db->query("SELECT * FROM z_manajemen_auditor_api WHERE deleted = 0 AND pendidikan != '' AND users_id != 0 GROUP BY status_pegawai ORDER BY status_pegawai")->result();
		foreach ($query as $row) { $list_status_pegawai[$row->status_pegawai] = $row->status_pegawai; }
		Template::set('list_status_pegawai', $list_status_pegawai);

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y',strtotime('-25 years')) => date('Y',strtotime('-25 years')),
			date('Y',strtotime('-24 years')) => date('Y',strtotime('-24 years')),
			date('Y',strtotime('-23 years')) => date('Y',strtotime('-23 years')),
			date('Y',strtotime('-22 years')) => date('Y',strtotime('-22 years')),
			date('Y',strtotime('-21 years')) => date('Y',strtotime('-21 years')),
			date('Y',strtotime('-20 years')) => date('Y',strtotime('-20 years')),
			date('Y',strtotime('-19 years')) => date('Y',strtotime('-19 years')),
			date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
			date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
			date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
			date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
			date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
			date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
			date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
			date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
			date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
			date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
			date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
			date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
			date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
			date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
			date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('toolbar_title','Dashboard');
		Template::render('wide_simwas');
	}

	public function index2()
	{
		$this->auth->restrict('Ewai.Ewai.Index');
		$users_id = $this->uri->segment(4);

		$this->db->select("a.*, b.nama as satker, c.nama as timker", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_parameter_pegawai_inspektorat b","a.inspektorat_id = b.id AND b.deleted = 0","LEFT");
		$this->db->join("z_parameter_pegawai_inspektorat_bidang c","a.inspektorat_bidang_id = c.id AND c.deleted = 0","LEFT");
		if ($users_id != '') {
			$this->db->where("a.users_id", $users_id);
		} else {
			$this->db->where("a.users_id", $this->auth->user_id());
		}
		$users = $this->db->get()->row();
		Template::set('users', $users);

		$this->db->select("*", false);
		$this->db->from("z_wai_kgb_pegawai");
		$this->db->where("nip", $users->nip);
		$this->db->where("deleted", 0);
		$this->db->order_by("tahun", "DESC");
		$this->db->limit(1);
		$kgb = $this->db->get()->row();
		Template::set('kgb', $kgb);

		$this->db->select("*", false);
		$this->db->from("z_wai_penghargaan_pegawai");
		$this->db->where("nip", $users->nip);
		$this->db->where("deleted", 0);
		$this->db->order_by("tahun", "DESC");
		$penghargaan = $this->db->get()->result();
		Template::set('penghargaan', $penghargaan);

		$this->db->select("SUM(a.bezetting) as jumlah, b.group as jabatan", false);
		$this->db->from("z_wai_peta_jabatan a");
		$this->db->join("z_wai_master_jabatan b","a.jabatan_id = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.tahun", date('Y'));
		$this->db->where("a.deleted", 0);
		$this->db->order_by("b.group", "ASC");
		$this->db->group_by("b.group");
		$summary_jabatan = $this->db->get()->result();
		Template::set('summary_jabatan', $summary_jabatan);

		if ($users->foto == '0' || $users->foto == '') {
			$foto_user = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
		} else {
			$foto_user = $users->foto;
		}
		Template::set('foto_user', $foto_user);

		$list_tahun = array(
			date('Y', strtotime('-10 years')) => date('Y', strtotime('-10 years')),
			date('Y', strtotime('-9 years')) => date('Y', strtotime('-9 years')),
			date('Y', strtotime('-8 years')) => date('Y', strtotime('-8 years')),
			date('Y', strtotime('-7 years')) => date('Y', strtotime('-7 years')),
			date('Y', strtotime('-6 years')) => date('Y', strtotime('-6 years')),
			date('Y', strtotime('-5 years')) => date('Y', strtotime('-5 years')),
			date('Y', strtotime('-4 years')) => date('Y', strtotime('-4 years')),
			date('Y', strtotime('-3 years')) => date('Y', strtotime('-3 years')),
			date('Y', strtotime('-2 years')) => date('Y', strtotime('-2 years')),
			date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		Template::set('users_id', $users_id);
		Template::set('toolbar_title','Dashboard');
		Template::render('materialize');
	}

	public function diklat_kategori()
	{
		$this->auth->restrict('Ewai.Ewai.Index');
		$status_pegawai = $this->input->post('status_pegawai');
		$tahun 			= $this->input->post('tahun');

		$this->db->select("a.kategori, COUNT(distinct a.id) as jumlah, SUM(a.jumlah_jam) as jam_pelajaran", false);
		$this->db->from("z_wai_diklat a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		if ($status_pegawai != 'ALL') {
			$this->db->where("b.status_pegawai", $status_pegawai);
		}
		if ($tahun != 'ALL') {
			$this->db->where("YEAR(a.tgl_mulai)", $tahun);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tgl_mulai !=", null);
		$this->db->group_by("a.kategori");
		$per_kategori = $this->db->get()->result();
		Template::set('per_kategori', $per_kategori);

		Template::set('status_pegawai', $status_pegawai);
		Template::set('tahun', $tahun);
		Template::set_view('ewai/widget/diklat_kategori');
		Template::render();
	}

	public function diklat_satker()
	{
		$this->auth->restrict('Ewai.Ewai.Index');
		$status_pegawai = $this->input->post('status_pegawai');
		$tahun 			= $this->input->post('tahun');

		$this->db->select("c.nama as satuan_kerja, COUNT(distinct a.id) as jumlah, SUM(a.jumlah_jam) as jam_pelajaran", false);
		$this->db->from("z_wai_diklat a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.inspektorat_id = c.id AND c.deleted = 0");
		if ($status_pegawai != 'ALL') {
			$this->db->where("b.status_pegawai", $status_pegawai);
		}
		if ($tahun != 'ALL') {
			$this->db->where("YEAR(a.tgl_mulai)", $tahun);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tgl_mulai !=", null);
		$this->db->group_by("c.id");
		$per_satker = $this->db->get()->result();
		Template::set('per_satker', $per_satker);

		Template::set('status_pegawai', $status_pegawai);
		Template::set('tahun', $tahun);
		Template::set_view('ewai/widget/diklat_satker');
		Template::render();
	}

	public function diklat_tahun()
	{
		$this->auth->restrict('Ewai.Ewai.Index');
		$status_pegawai = $this->input->post('status_pegawai');
		$tahun 			= $this->input->post('tahun');

		$this->db->select("YEAR(a.tgl_mulai) as tahun, COUNT(distinct a.id) as jumlah, SUM(a.jumlah_jam) as jam_pelajaran", false);
		$this->db->from("z_wai_diklat a");
		$this->db->join("z_manajemen_auditor b","a.nip = b.nip AND b.deleted = 0");
		$this->db->join("z_parameter_pegawai_inspektorat c","b.inspektorat_id = c.id AND c.deleted = 0");
		if ($status_pegawai != 'ALL') {
			$this->db->where("b.status_pegawai", $status_pegawai);
		}
		if ($tahun != 'ALL') {
			$this->db->where("YEAR(a.tgl_mulai)", $tahun);
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("a.tgl_mulai !=", null);
		$this->db->group_by("YEAR(a.tgl_mulai)");
		$this->db->order_by("YEAR(a.tgl_mulai)");
		$per_tahun = $this->db->get()->result();
		Template::set('per_tahun', $per_tahun);

		Template::set('status_pegawai', $status_pegawai);
		Template::set('tahun', $tahun);
		Template::set_view('ewai/widget/diklat_tahun');
		Template::render();
	}

	public function pendidikan()
	{
		$this->auth->restrict('Ewai.Ewai.Index');
		$status_pegawai = $this->input->post('status_pegawai');

		$this->db->select("pendidikan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor_api");
		if ($status_pegawai != 'ALL') {
			$this->db->where("status_pegawai", $status_pegawai);
		}
		$this->db->where("pendidikan !=", null);
		$this->db->where("jabatan !=", null);
		$this->db->where("golongan !=", null);
		$this->db->where("kelamin !=", null);
		$this->db->where("kelas_jabatan !=", null);
		$this->db->where("users_id !=", 0);
		$this->db->where("auditee_id IN('10','130','129','128','127','126')");
		$this->db->where("inspektorat_id IN('1','2','3','4','5','6')");
		$this->db->where("inspektorat_bidang_id IN('1','2','3','4','5','6','7','8','9','10','11')");
		$this->db->where("deleted", 0);
		$this->db->order_by("pendidikan","ASC");
		$this->db->group_by("pendidikan");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('status_pegawai', $status_pegawai);
		Template::set_view('sotk/statistik_pegawai_pendidikan');
		Template::render();
	}

	public function jabatan()
	{
		$this->auth->restrict('Ewai.Ewai.Index');
		$status_pegawai = $this->input->post('status_pegawai');

		$this->db->select("jabatan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor_api");
		if ($status_pegawai != 'ALL') {
			$this->db->where("status_pegawai", $status_pegawai);
		}
		$this->db->where("pendidikan !=", null);
		$this->db->where("jabatan !=", null);
		$this->db->where("golongan !=", null);
		$this->db->where("kelamin !=", null);
		$this->db->where("kelas_jabatan !=", null);
		$this->db->where("users_id !=", 0);
		$this->db->where("auditee_id IN('10','130','129','128','127','126')");
		$this->db->where("inspektorat_id IN('1','2','3','4','5','6')");
		$this->db->where("inspektorat_bidang_id IN('1','2','3','4','5','6','7','8','9','10','11')");
		$this->db->where("deleted", 0);
		$this->db->order_by("ttd_st","DESC");
		$this->db->order_by("jabatan","ASC");
		$this->db->group_by("jabatan");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('status_pegawai', $status_pegawai);
		Template::set_view('ewai/widget/jabatan');
		Template::render();
	}

	public function golongan()
	{
		$this->auth->restrict('Ewai.Ewai.Index');
		$status_pegawai = $this->input->post('status_pegawai');

		$this->db->select("golongan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor_api");
		if ($status_pegawai != 'ALL') {
			$this->db->where("status_pegawai", $status_pegawai);
		}
		$this->db->where("pendidikan !=", null);
		$this->db->where("jabatan !=", null);
		$this->db->where("golongan !=", null);
		$this->db->where("kelamin !=", null);
		$this->db->where("kelas_jabatan !=", null);
		$this->db->where("users_id !=", 0);
		$this->db->where("auditee_id IN('10','130','129','128','127','126')");
		$this->db->where("inspektorat_id IN('1','2','3','4','5','6')");
		$this->db->where("inspektorat_bidang_id IN('1','2','3','4','5','6','7','8','9','10','11')");
		$this->db->where("deleted", 0);
		$this->db->order_by("ttd_st","DESC");
		$this->db->order_by("golongan","DESC");
		$this->db->group_by("golongan");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('status_pegawai', $status_pegawai);
		Template::set_view('ewai/widget/golongan');
		Template::render();
	}

	public function kelamin()
	{
		$this->auth->restrict('Ewai.Ewai.Index');
		$status_pegawai = $this->input->post('status_pegawai');

		$this->db->select("kelamin, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor_api");
		if ($status_pegawai != 'ALL') {
			$this->db->where("status_pegawai", $status_pegawai);
		}
		$this->db->where("pendidikan !=", null);
		$this->db->where("jabatan !=", null);
		$this->db->where("golongan !=", null);
		$this->db->where("kelamin !=", null);
		$this->db->where("kelas_jabatan !=", null);
		$this->db->where("users_id !=", 0);
		$this->db->where("auditee_id IN('10','130','129','128','127','126')");
		$this->db->where("inspektorat_id IN('1','2','3','4','5','6')");
		$this->db->where("inspektorat_bidang_id IN('1','2','3','4','5','6','7','8','9','10','11')");
		$this->db->where("deleted", 0);
		$this->db->order_by("kelamin","ASC");
		$this->db->group_by("kelamin");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('status_pegawai', $status_pegawai);
		Template::set_view('ewai/widget/kelamin');
		Template::render();
	}

	public function kelas_jabatan()
	{
		$this->auth->restrict('Ewai.Ewai.Index');
		$status_pegawai = $this->input->post('status_pegawai');

		$this->db->select("kelas_jabatan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor_api");
		if ($status_pegawai != 'ALL') {
			$this->db->where("status_pegawai", $status_pegawai);
		}
		$this->db->where("pendidikan !=", null);
		$this->db->where("jabatan !=", null);
		$this->db->where("golongan !=", null);
		$this->db->where("kelamin !=", null);
		$this->db->where("kelas_jabatan !=", null);
		$this->db->where("users_id !=", 0);
		$this->db->where("auditee_id IN('10','130','129','128','127','126')");
		$this->db->where("inspektorat_id IN('1','2','3','4','5','6')");
		$this->db->where("inspektorat_bidang_id IN('1','2','3','4','5','6','7','8','9','10','11')");
		$this->db->where("deleted", 0);
		$this->db->order_by("kelas_jabatan","DESC");
		$this->db->group_by("kelas_jabatan");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('status_pegawai', $status_pegawai);
		Template::set_view('ewai/widget/kelas_jabatan');
		Template::render();
	}

	public function jurusan()
	{
		$this->auth->restrict('Ewai.Ewai.Index');
		$status_pegawai = $this->input->post('status_pegawai');

		$this->db->select("pendidikan_jurusan, COUNT(distinct id) as jumlah", false);
		$this->db->from("z_manajemen_auditor_api");
		if ($status_pegawai != 'ALL') {
			$this->db->where("status_pegawai", $status_pegawai);
		}
		$this->db->where("pendidikan !=", null);
		$this->db->where("jabatan !=", null);
		$this->db->where("golongan !=", null);
		$this->db->where("kelamin !=", null);
		$this->db->where("kelas_jabatan !=", null);
		$this->db->where("users_id !=", 0);
		$this->db->where("auditee_id IN('10','130','129','128','127','126')");
		$this->db->where("inspektorat_id IN('1','2','3','4','5','6')");
		$this->db->where("inspektorat_bidang_id IN('1','2','3','4','5','6','7','8','9','10','11')");
		$this->db->where("deleted", 0);
		$this->db->order_by("pendidikan_jurusan","DESC");
		$this->db->group_by("pendidikan_jurusan");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('status_pegawai', $status_pegawai);
		Template::set_view('ewai/widget/jurusan');
		Template::render();
	}
	
	public function dashboard_diklat()
    {
		$this->auth->restrict('Ewai.Ewai.Index');
		$tahun      = $this->input->post('tahun');
		$pegawai_id = $this->input->post('pegawai_id');

		$all        = $this->ewai_model->get_summary_diklat($tahun, $pegawai_id, 'ALL');
		$teknis     = $this->ewai_model->get_summary_diklat($tahun, $pegawai_id, 'TEKNIS');
		$fungsional = $this->ewai_model->get_summary_diklat($tahun, $pegawai_id, 'FUNGSIONAL');
		$struktural = $this->ewai_model->get_summary_diklat($tahun, $pegawai_id, 'STRUKTURAL');
		Template::set('all', $all);
		Template::set('teknis', $teknis);
		Template::set('fungsional', $fungsional);
		Template::set('struktural', $struktural);

        if ($all->jumlah_jam >= 20) {
            $persentase_diklat = 100;
        } else if ($all->jumlah_jam == 0) {
            $persentase_diklat = 0;
        } else {
            $target_diklat     = 20;
            $persentase_diklat = ($all->jumlah_jam / $target_diklat) * 100;
        }
		Template::set('persentase_diklat', $persentase_diklat);
       
		Template::set('tahun', $tahun);
		Template::set('pegawai_id', $pegawai_id);
        Template::set_view('widget/dashboard_diklat');
		Template::render();
    }
	
	public function pengumuman()
    {
		$this->auth->restrict('Ewai.Ewai.Index');
		$tahun  = $this->input->post('tahun');
		$bulan  = $this->input->post('bulan');
		$tipe   = $this->input->post('tipe');
		$status = $this->input->post('status');

		$this->db->select("a.*, b.nama as author_name");
		$this->db->from("z_crm_posts a");
		$this->db->join("z_manajemen_auditor b","a.author = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tipe != 'ALL') {
			$this->db->where("a.type", $tipe);
		} else {
			$this->db->where("a.type IN('DIKLAT', 'BEASISWA', 'SELEKSI JPT')");
		}
		if ($bulan != 'ALL') {
			$this->db->where("MONTH(a.published_at)", $bulan);
			$this->db->where("YEAR(a.published_at)", $tahun);
		}
		if ($tahun != 'ALL') {
			$this->db->where("YEAR(a.published_at)", $tahun);
		}
		if ($status != 'ALL') {
			$this->db->where("a.status", $status);
		}
		$this->db->order_by("a.published_at", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('tahun', $tahun);
		Template::set('bulan', $bulan);
		Template::set('tipe', $tipe);
		Template::set('status', $status);
        Template::set_view('widget/dashboard_pengumuman');
		Template::render();
    }

	public function pengumungan_detail()
    {
		$this->auth->restrict('Ewai.Ewai.Index');
		$post_id = $this->input->post('post_id');
        Template::set('post_id', $post_id);

		$detail  = $this->crm_posts_model->get_detail_posts($post_id);
		Template::set('detail', $detail);

        $file = $this->crm_posts_model->get_list_posts_file($post_id, '0');
		Template::set('file', $file);

        $thumbnail = $this->crm_posts_model->get_list_posts_file($post_id, '1');
		Template::set('thumbnail', $thumbnail);		

		$this->posts_view_save($post_id);
		
        Template::set_view('ewai/widget/dashboard_pengumuman_detail');
		Template::render();
    }

	public function posts_view_save($post_id)
	{
		$this->auth->restrict('Ewai.Ewai.Index');

		$this->db->select("*", false);
        $this->db->from("z_manajemen_auditor");
        $this->db->where("users_id", $this->auth->user_id());
        $this->db->where("deleted", 0);
        $pegawai  = $this->db->get()->row();
		$cek_view = $this->crm_posts_model->cek_detail_posts_view($post_id, $pegawai->id);
		if ($cek_view) {
			$data['seen_count']        = $cek_view->seen_count + 1;
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
			$this->db->where("id", $cek_view->id);
			$this->db->update("z_crm_posts_view", $data);
		} else {
			$data = array(
				'post_id'    => $post_id,
				'seen_by'    => $pegawai->id,
				'seen_name'  => $pegawai->nama,
				'seen_count' => 1,
			);

			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
			$this->crm_posts_view_model->insert($data);
		}

		return true;
	}
}
