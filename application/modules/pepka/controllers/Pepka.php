<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pepka extends Cms_Controller {

	var $module_path = '/pepka';
	var $controller_path = '/pepka';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
	}

	public function index() 
	{
		$this->auth->restrict('Pepka.Pepka.Index');
		// Template::redirect($this->module_path.'/manajemen/program_kerja');

		$current_module = $this->uri->segment(1);
		$this->db->select('*');
		$this->db->from('permissions');
		$this->db->join('role_permissions', 'role_permissions.permission_id = permissions.permission_id');
		$this->db->where('permissions.status', 'active');
		$this->db->where('role_id = '.$this->session->userdata('role_id'));
		$this->db->where('name LIKE "'.$current_module.'%" AND status = "active"');
		$this->db->where('type_id = "24"');
		$this->db->order_by('permissions.urutan');
		$this->db->order_by('permissions.permission_id');
		$permission_perencanaan = $this->db->get()->result();
		Template::set('permission_perencanaan',$permission_perencanaan);

		$this->db->select('*');
		$this->db->from('permissions');
		$this->db->join('role_permissions', 'role_permissions.permission_id = permissions.permission_id');
		$this->db->where('permissions.status', 'active');
		$this->db->where('role_id = '.$this->session->userdata('role_id'));
		$this->db->where('name LIKE "'.$current_module.'%" AND status = "active"');
		$this->db->where('type_id = "25"');
		$this->db->order_by('permissions.urutan');
		$this->db->order_by('permissions.permission_id');
		$permission_monev = $this->db->get()->result();
		Template::set('permission_monev',$permission_monev);

		$this->db->select('*');
		$this->db->from('permissions');
		$this->db->join('role_permissions', 'role_permissions.permission_id = permissions.permission_id');
		$this->db->where('permissions.status', 'active');
		$this->db->where('role_id = '.$this->session->userdata('role_id'));
		$this->db->where('name LIKE "'.$current_module.'%" AND status = "active"');
		$this->db->where('type_id = "2"');
		$this->db->order_by('permissions.urutan');
		$this->db->order_by('permissions.permission_id');
		$permission_pelaporan = $this->db->get()->result();
		Template::set('permission_pelaporan',$permission_pelaporan);

		Template::set('toolbar_title','Dashboard Perencanaan & Evaluasi Program Kerja & Angggaran');
		Template::render('wide_simwas');
	}
}