<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Crm_posts_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_crm_posts';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_data_pegawai($users_id)
	{
		$this->db->select("*");
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $users_id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function update_post_views($post_id)
	{
    $this->db->set('views', 'views + 1', FALSE);
    $this->db->set('modified_on', date('Y-m-d H:i:s', time()));
    $this->db->where('id', $post_id);
    $this->db->where('deleted', 0);
    return $this->db->update('z_crm_posts');
	}

	public function get_list_posts($tipe)
	{
		$this->db->select("a.*, b.nama as author_name");
		$this->db->from("z_crm_posts a");
		$this->db->join("z_manajemen_auditor b","a.author = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tipe != 'ALL') {
			$this->db->where("a.type", $tipe);
		}
		$this->db->order_by("a.published_at", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_posts_ewai($tanggal_awal, $tanggal_akhir, $tipe, $status)
	{
		$this->db->select("a.*, b.nama as author_name");
		$this->db->from("z_crm_posts a");
		$this->db->join("z_manajemen_auditor b","a.author = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tanggal_awal != 'ALL') {
			$this->db->where("DATE(a.published_at) >=", $tanggal_awal);
			$this->db->where("DATE(a.published_at) <=", $tanggal_akhir);
		}
		if ($tipe != 'ALL') {
			$this->db->where("a.type", $tipe);
		} else {
			$this->db->where("a.type IN('BEASISWA', 'DIKLAT', 'SELEKSI JPT')");
		}
		if ($status != 'ALL') {
			$this->db->where("a.status", $status);
		}
		$this->db->order_by("a.published_at", "DESC");
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_posts($id)
	{
		$this->db->select("a.*, b.nama as author_name");
		$this->db->from("z_crm_posts a");
		$this->db->join("z_manajemen_auditor b","a.author = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.id", $id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_posts_view($post_id)
	{
		$this->db->select("a.*, b.foto");
		$this->db->from("z_crm_posts_view a");
		$this->db->join("z_manajemen_auditor b","a.seen_by = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.post_id", $post_id);
		$this->db->where("a.deleted", 0);
		$this->db->order_by("a.created_on", "DESC");
		$this->db->group_by("a.seen_by");
		$result = $this->db->get()->result();
		return $result;
	}

	public function cek_detail_posts_view($post_id, $pegawai_id)
	{
		$this->db->select("a.*");
		$this->db->from("z_crm_posts_view a");
		$this->db->join("z_manajemen_auditor b","a.seen_by = b.id AND b.deleted = 0");
		$this->db->where("a.post_id", $post_id);
		$this->db->where("a.seen_by", $pegawai_id);
		$this->db->where("a.deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_posts_file($id, $thumbnail)
	{
		$this->db->select("*");
		$this->db->from("z_crm_posts_file");
		$this->db->where("post_id", $id);
		if ($thumbnail != 'ALL') {
			$this->db->where("thumbnail", $thumbnail);
		}
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_posts_file_thumbnail($id)
	{
		$this->db->select("*");
		$this->db->from("z_crm_posts_file");
		$this->db->where("post_id", $id);
		$this->db->where("file_tipe IN ('jpg','jpeg','png')");
		$this->db->where("deleted", 0);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_detail_posts_file($id)
	{
		$this->db->select("*");
		$this->db->from("z_crm_posts_file");
		$this->db->where("id", $id);
		$this->db->where("deleted", 0);
		$result = $this->db->get()->row();
		return $result;
	}

	public function get_list_posts_filter($bulan, $tahun, $tipe, $status)
	{
		$this->db->select("a.*, b.nama as author_name");
		$this->db->from("z_crm_posts a");
		$this->db->join("z_manajemen_auditor b","a.author = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tipe == 'PENGUMUMAN') {
			$this->db->where("a.type IN('PENGUMUMAN', 'DIKLAT', 'BEASISWA', 'SELEKSI JPT')");
		} else {
			$this->db->where("a.type", $tipe);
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
		return $result;
	}

	public function get_list_posts_pages($bulan, $tahun, $tipe, $status, $offset, $limit)
	{
		$this->db->select("a.*, b.nama as author_name");
		$this->db->from("z_crm_posts a");
		$this->db->join("z_manajemen_auditor b","a.author = b.id AND b.deleted = 0","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.type", $tipe);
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
		$this->db->limit($limit, $offset);
		$result = $this->db->get()->result();
		return $result;
	}

	public function get_list_posts_modal($pegawai_id)
	{
		$today = date('Y-m-d');
		$this->db->select("a.*");
		$this->db->from("z_crm_posts a");
		$this->db->join(
			"z_crm_posts_modal b", 
			"a.id = b.post_id AND b.pegawai_id = '$pegawai_id' AND b.created_on >= '$today 00:00:00' AND b.created_on <= '$today 23:59:59' AND b.deleted = 0", 
			"LEFT"
		);
		$this->db->where("a.deleted", 0);
		$this->db->where("a.status", 1); 
		$this->db->where("a.popup", 1);
		$this->db->where("a.published_at <=", $today . ' 23:59:59');
		$this->db->group_start();
		$this->db->where("a.expired_at IS NULL", null, false);
		$this->db->or_where("a.expired_at >=", $today . ' 23:59:59');
		$this->db->group_end();
		$this->db->where("b.id IS NULL", null, false);
		$this->db->order_by("a.published_at", "DESC");
		$this->db->limit(1);
		
		$result = $this->db->get()->row();
		return $result;
	}
}
