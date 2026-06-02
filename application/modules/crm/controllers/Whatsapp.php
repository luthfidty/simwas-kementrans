<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Whatsapp extends Cms_Controller {

	var $module_path = '/crm';
	var $controller_path = '/whatsapp';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('crm_wa_outbox_model', null, true);
	}

	public function create_message($category, $no_wa, $name, $message, $message_template_id, $channel_integration_id, $var1, $var2, $var3, $var4, $var5, $var6, $var7, $var8, $header, $header_url, $header_filename, $button, $button_action) 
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
			'no_wa' 				 => $this->hp(base64_decode($no_wa)), 
			'name' 					 => base64_decode($name), 
			'message' 				 => base64_decode($message), 
			'message_template_id' 	 => base64_decode($message_template_id), 
			'channel_integration_id' => base64_decode($channel_integration_id), 
			'var1' 					 => base64_decode($var1), 
			'var2' 					 => base64_decode($var2), 
			'var3' 					 => base64_decode($var3), 
			'var4' 					 => base64_decode($var4), 
			'var5' 					 => base64_decode($var5), 
			'var6' 					 => base64_decode($var6), 
			'var7' 					 => base64_decode($var7), 
			'var8' 					 => base64_decode($var8), 
			'header' 				 => base64_decode($header), 
			'header_url' 		     => base64_decode($header_url), 
			'header_filename' 		 => base64_decode($header_filename), 
			'button' 				 => base64_decode($button), 
			'button_action' 		 => base64_decode($button_action), 
			'status' 		 		 => 'WAITING', 
			'created_by' 		     => $created_by, 
			'created_username' 		 => $created_username, 
			'created_on' 		     => date('Y-m-d H:i:s', time()), 
		);
		$id = $this->crm_wa_outbox_model->insert($data);
		return $id;
	}

	private function hp($nohp) 
	{
		// kadang ada penulisan no hp 0811 239 345
		$nohp = str_replace(" ","",$nohp);
		// kadang ada penulisan no hp (0274) 778787
		$nohp = str_replace("(","",$nohp);
		// kadang ada penulisan no hp (0274) 778787
		$nohp = str_replace(")","",$nohp);
		// kadang ada penulisan no hp 0811.239.345
		$nohp = str_replace(".","",$nohp);
		// kadang ada penulisan no hp 0811.239.345
		$nohp = str_replace("-","",$nohp);
		// cek apakah no hp mengandung karakter + dan 0-9
		if(!preg_match('/[^+0-9]/',trim($nohp)))
		{
			// cek apakah no hp karakter 1 adalah 0
			if(substr(trim($nohp), 0, 1)=='0')
			{
				$hp = '62'.substr(trim($nohp), 1);
			}
			else if(substr(trim($nohp), 0, 1)=='8')
			{
				$hp = '62'.trim($nohp);
			}
		}
		return $hp;
	}	
}