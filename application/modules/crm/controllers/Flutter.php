<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Flutter extends Cms_Controller {

	var $module_path = '/crm';
	var $controller_path = '/flutter';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('crm_flutter_notification_model', null, true);
	}

	public function create_notification($category,$username, $name, $fcm_token, $title, $body, $page_id, $detail_page, $read, $date, $time) 
	{
		if ($this->auth->user_id() != '') {
			$created_by       = $this->auth->user_id();
			$created_username = $this->auth->user_name();
		} else {
			$created_by       = 0;
			$created_username = 'SYSTEM';
		}
		
		$data = array(
			'category' 				 => base64_decode($category), 
            'username'                => base64_decode($username),
			'name' 					 => base64_decode($name), 
			'fcm_token'				 => base64_decode($fcm_token), 
			'title' 	             => base64_decode($title), 
			'body'                   => base64_decode($body), 
			'page_id' 				 => base64_decode($page_id), 
			'detail_page' 			 => base64_decode($detail_page), 
			'read' 					 => base64_decode($read), 
			'status' 				 => 'WAITING', 
			'date' 					 => base64_decode($date), 
			'time' 					 => base64_decode($time), 
			'created_by' 		     => $created_by, 
			'created_username' 		 => $created_username, 
			'created_on' 		     => date('Y-m-d H:i:s', time()), 
		);
		$id = $this->crm_flutter_notification_model->insert($data);
		return $id;
	}
	
}