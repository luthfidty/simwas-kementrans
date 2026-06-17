<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qontak extends Front_Controller
{
	var $module_path     = '/api';
	var $controller_path = '/qontak';
	var $url_api	     = 'https://service-chat.qontak.com/api/open/v1/broadcasts/whatsapp/direct';

	public function __construct()
	{
		parent::__construct();
	}

	public function send_message()
	{
		$this->db->select("*");
		$this->db->from("z_crm_wa_outbox");
		$this->db->where("status","WAITING");
		$this->db->limit(20);
		$records = $this->db->get()->result();	
		if ($records) {
			$headers = array();
			$body = array();
			$buttons = array();
			foreach ($records as $row) {
				if ($row->var1 != '') {
					$body[] = array(
						'key' => '1', 
						'value_text' => $row->var1, 
						'value' => 'var1'
					);
				}

				if ($row->var2 != '') {
					$body[] = array(
						'key' => '2', 
						'value_text' => $row->var2, 
						'value' => 'var2'
					);
				}

				if ($row->var3 != '') {
					$body[] = array(
						'key' => '3', 
						'value_text' => $row->var3, 
						'value' => 'var3'
					);
				}

				if ($row->var4 != '') {
					$body[] = array(
						'key' => '4', 
						'value_text' => $row->var4, 
						'value' => 'var4'
					);
				}

				if ($row->var5 != '') {
					$body[] = array(
						'key' => '5', 
						'value_text' => $row->var5, 
						'value' => 'var5'
					);
				}

				if ($row->var6 != '') {
					$body[] = array(
						'key' => '6', 
						'value_text' => $row->var6, 
						'value' => 'var6'
					);
				}

				if ($row->var7 != '') {
					$body[] = array(
						'key' => '7', 
						'value_text' => $row->var7, 
						'value' => 'var7'
					);
				}

				if ($row->var8 != '') {
					$body[] = array(
						'key' => '8', 
						'value_text' => $row->var8, 
						'value' => 'var8'
					);
				}

				if ($row->button == '1') {
					$buttons[] = array(
						'index' => '0', 
						'type' => 'url', 
						'value_text' => $row->button_action, 
						'value' => $row->button_action
					);
				}

				if ($row->header != '') {
					$headers_param = array(
						'key'   => 'url', 
						'value' => $row->header_url, 
					);
					$headers[] = array(
						'format' => $row->header, 
						'params' => $headers_param, 
					);
				}

				$curl = curl_init();
				curl_setopt_array($curl, [
					CURLOPT_URL => $this->url_api,
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_ENCODING => "",
					CURLOPT_MAXREDIRS => 10,
					CURLOPT_TIMEOUT => 30,
					CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					CURLOPT_CUSTOMREQUEST => "POST",
					CURLOPT_POSTFIELDS => json_encode([
						'to_name' => $row->name,
						'to_number' => $row->no_wa,
						'message_template_id' => $row->message_template_id,
						'channel_integration_id' => $row->channel_integration_id,
						'language' => [
							'code' => 'id'
						],
						'parameters' => [
							// 'header'  => $headers,
							'body'    => $body,
							'buttons' => $buttons
						]
					]),
					CURLOPT_HTTPHEADER => [
						"Authorization: Bearer xxx",
						"Content-Type: application/json"
					],
				]);
		
				$response = curl_exec($curl);
				$err = curl_error($curl);
		
				curl_close($curl);

				if (json_decode($response)->status == 'success') {
					if ($row->message_template_id == 'xxxxxx') {
						$update['status']     = 'SUCCESS';
						$update['keterangan'] = '';
					} else {
						$update['status']     = 'SUCCESS';
						$update['keterangan'] = $response;
					}
				} else if (json_decode($response)->status == 'error') {
					$update['status']     = 'FAILED';
					$update['keterangan'] = $response.' - '.$err;
				} else {
					$update['status']     = 'PENDING';
					$update['keterangan'] = $response.' - '.$err;
				}

				$this->db->where("id", $row->id);
				$hasil = $this->db->update("z_crm_wa_outbox", $update);
				$headers = null;
				$body    = null;
				$buttons = null;
			}
		}

		die($hasil);
		
	}

	public function send_welcome_message($whatsapp, $name)
	{
		$nomor_wa = $this->hp($whatsapp);
		$body[] = array(
			'key' => '1', 
			'value_text' => $name, 
			'value' => 'var1'
		);

		$curl = curl_init();
		curl_setopt_array($curl, [
			CURLOPT_URL => $this->url_api,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => json_encode([
				'to_name' => $name,
				'to_number' => $nomor_wa,
				'message_template_id' => '',
				'channel_integration_id' => '',
				'language' => [
					'code' => 'id'
				],
				'parameters' => [
					'body'    => $body,
				]
			]),
			CURLOPT_HTTPHEADER => [
				"Authorization: Bearer xxx",
				"Content-Type: application/json"
			],
		]);

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);
		return true;
	}

	public function send_otp_message($whatsapp, $name)
	{
		$nomor_wa = $this->hp($whatsapp);
		$otpCode  = rand(100000, 999999); // Membuat kode OTP 6 digit
		$body = [
			"to_number" => $nomor_wa,
			"to_name" => $name,
			"message_template_id" => "ISI_DENGAN_ID_TEMPLATE_OTP_ANDA", // <- Wajib Diisi
			"channel_integration_id" => "ISI_DENGAN_ID_CHANNEL_WA_ANDA", // <- Wajib Diisi
			"language" => ["code" => "id"],
			"parameters" => [
				"body"    => $body,
				"buttons" => $buttons,
			]
		];

		$buttons[] = array(
			'index' => '0', 
			'type' => 'url', 
			'value' => "$otpCode"
		);
		// Format body dengan benar
		$body = [
			"to_number" => $nomor_wa,
			"to_name" => $name,
			"message_template_id" => "",
			"channel_integration_id" => "",
			"language" => ["code" => "id"],
			"parameters" => [
				"body"    => $body,
				"buttons" => $buttons,
			]
		];

		$headers = [
			"Authorization: Bearer ISI_DENGAN_TOKEN_API_QONTAK_ANDA", // <- Ganti 'xxx' dengan token asli
			"Content-Type: application/json"
		];

		// Inisialisasi cURL untuk mengirimkan permintaan
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $this->url_api);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body)); // Kirimkan body dalam format JSON
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

		// Eksekusi cURL dan tangkap respons
		$response = curl_exec($ch);
		if (json_decode($response)->status == 'success') {
			$return = $otpCode;
		} else {
			$return = null;
		}
		return $return;
	}

	public function send_konfirmasi_penugasan_feedback($whatsapp, $nama, $judul)
	{
		$var0 = base64_decode($whatsapp);
		$var1 = base64_decode($nama);
		$var2 = base64_decode($judul);
		$nomor_wa = $this->hp($var0);
		$body[] = array(
			'key' => '1', 
			'value_text' => $var1, 
			'value' => 'var1'
		);
		$body[] = array(
			'key' => '2', 
			'value_text' => $var2, 
			'value' => 'var2'
		);
	
		$curl = curl_init();
		curl_setopt_array($curl, [
			CURLOPT_URL => $this->url_api,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => json_encode([
				'to_name' => $var1,
				'to_number' => $nomor_wa,
				'message_template_id' => '',
				'channel_integration_id' => '',
				'language' => [
					'code' => 'id'
				],
				'parameters' => [
					'body'    => $body,
				]
			]),
			CURLOPT_HTTPHEADER => [
				"Authorization: Bearer xxx",
				"Content-Type: application/json"
			],
		]);

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);
		return true;
	}

	public function sendCURL($url, $params, $headers) {
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT,60);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		$returndata = curl_exec($ch);
		curl_close($ch);

		return $returndata;
	}

	public function getCURL($url, $headers) {
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT,60);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

		$returndata = curl_exec($ch);
		curl_close($ch);

		return $returndata;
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
