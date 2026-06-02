<?php defined('BASEPATH') || exit('No direct script access allowed');

class Email extends Front_Controller {

	var $module_path = '/api';
	var $controller_path = '/email';

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('crm_email_outbox_model');
		$this->output->enable_profiler(false);
	}

	public function cek_email()
	{
		$this->db->select("*");
		$this->db->from("z_crm_email_outbox");
		$this->db->where("status","WAITING");
		$this->db->limit(10);
		$records = $this->db->get()->result();	
		if($records)
		{
			foreach($records as $row)
			{
				$id 					= $row->id;
				$kategori				= $row->kategori;
				$nama 					= $row->nama;
				$email 					= $row->email;
				$subjek					= $row->subjek;
				$pesan 					= $row->pesan;
				$status					= $this->send_email($kategori, $nama, $email, $subjek, $pesan);
				if($status=="OK")
				{
					$this->crm_email_outbox_model->update($id, array("status" => "SENT"));
				}
				else
				{
					$this->crm_email_outbox_model->update($id, array("status" => "FAILED", "keterangan" => $status));
				}
			}
		}
	}

	public function send_email($kategori, $nama, $email, $subjek, $pesan)
	{
		require_once(APPPATH.'libraries/email/Exception.php');		
		require_once(APPPATH.'libraries/email/PHPMailer.php');		
		require_once(APPPATH.'libraries/email/SMTP.php');		
		$mail = new PHPMailer\PHPMailer\PHPMailer(true);
		try 
		{
			$subject = $subjek;
			//Server settings
			$mail->SMTPDebug 	= 2;
			$mail->isSMTP();										// Set mailer to use SMTP
			$mail->Host 		= 'smtp.xxxx.go.id';					// Specify main and backup SMTP servers
			$mail->SMTPAuth 	= true;		
			$mail->Username 	= 'itjen@mail.xxx.go.id';		// SMTP username
			$mail->Password 	= 'xxxxxxx';						// Enable SMTP authentication
			$mail->SMTPSecure 	= 'tls';							// Enable TLS encryption, `ssl` also accepted
			$mail->Port 		= 587;								// TCP port to connect to
			//Recipients
			$mail->setFrom('itjen@mail.xxx.go.id','SIMWAS XXX');
			$mail->addAddress($email, $nama);
			$mail->addReplyTo('itjen@mail.xxx.go.id','SIMWAS XXX');
			//Content
			$mail->isHTML(true);                                  // Set email format to HTML
			$mail->Subject 		= $subject;
			$mail->Body    		= $pesan;
			$mail->send();
			$message_id = $mail->getLastMessageID();
			if($message_id)
			{
				// $header 	= array(
				// 	"date" => time(),
				// 	"sender" => $email,
				// 	"sender_name" => $nama,
				// 	"message_id" => $message_id
				// );
				// $email_id 	= $this->crm_email_model->insert($header);
				// if($email_id)
				// {
				// 	$details 	= array(
				// 		"email_id" => $email_id,
				// 		"message_id" => $message_id,
				// 		"date" => time(),
				// 		"subject" => $subject,
				// 		"messages" => $pesan,
				// 		"type" => "OUTBOX",
				// 		"status" => "READ"
				// 	);	
				// 	$this->crm_email_details_model->insert($details);
				// }				
				return "OK";
			}
			else
			{
				return $mail->ErrorInfo;
			}
		} catch (Exception $e) {
			return false;
		}	
	}

	public function send_email_otp($email, $name)
	{
		require_once(APPPATH.'libraries/email/Exception.php');		
		require_once(APPPATH.'libraries/email/PHPMailer.php');		
		require_once(APPPATH.'libraries/email/SMTP.php');		
		$mail = new PHPMailer\PHPMailer\PHPMailer(true);
		try 
		{
			// $logoPath = FCPATH . 'uploads/logo-kementrans.png';
			// if (file_exists($logoPath)) {
			// 	$logoData = base64_encode(file_get_contents($logoPath));
			// 	$logoSrc = 'data:image/png;base64,' . $logoData;
			// } else {
			// 	$logoSrc = 'https://simwas.xxx.go.id/uploads/logo-kementrans.png'; // URL fallback jika file tidak ditemukan
			// }
			$otpCode  = rand(100000, 999999); // Membuat kode OTP 6 digit
			$timeSent = date("H:i T"); // Sesuaikan zona waktu jika diperlukan
			$pesan = '
			<div style="background-color: rgb(255, 255, 255); margin: 32px auto; max-width: 600px; width: 100%; text-align: left;border: 1px solid #ccc;border-radius: 20px;">
				<div style="margin-left: 32px; margin-right: 32px; display: inline-block;">
					
					<h3 style="margin-top: 32px; margin-bottom: 32px;">Kode verifikasi OTP</h3>
					<hr style="height: 1px; border: none; color: rgb(226, 226, 226); background-color: rgb(226, 226, 226); margin-bottom: 32px;">
					
					<p style="font-size: 14px; font-weight: bold;">Halo ' . $name . ',</p>
					<p style="font-size: 14px; margin-top: 16px;">Silahkan gunakan kode OTP berikut untuk verifikasi:</p>
					
					<div>
						<h1>' . $otpCode . '</h1>
					</div>
					
					<p style="font-size: 14px; margin-top: 16px;">Jika Anda tidak meminta OTP, segera hubungi tim dukungan kami (<a target="_blank" href="https://wa.me/62xxx">https://wa.me/62xxx</a>) untuk mengamankan akun Anda.</p>
					
					<p style="font-size: 14px; margin-top: 32px; color: rgb(119, 119, 119);">
						Catatan: OTP ini dikirim pada ' . $timeSent . '. OTP bersifat rahasia, mohon untuk tidak membagikan kode ini ke siapa pun.
					</p>

					<p style="font-size: 14px; margin-top: 24px;">Hormat kami, </p>
					<p style="font-size: 14px; margin-top: 32px; margin-bottom: 32px;">ITJEN xxx</p>
				</div>
			</div>';

			$subject = $subjek;
			//Server settings
			$mail->SMTPDebug 	= 2;
			$mail->isSMTP();										// Set mailer to use SMTP
			$mail->Host 		= 'smtp.xxx.go.id';					// Specify main and backup SMTP servers
			$mail->SMTPAuth 	= true;								// Enable SMTP authentication
			$mail->Username 	= 'itjen@mail.xxx.go.id';		// SMTP username
			$mail->Password 	= 'xxxxxxx';						// SMTP password
			$mail->SMTPSecure 	= 'tls';							// Enable TLS encryption, `ssl` also accepted
			$mail->Port 		= 587;								// TCP port to connect to
			//Recipients
			$mail->setFrom('itjen@mail.xxx.go.id','SIMWAS XXX');
			$mail->addAddress($email, $name);
			$mail->addReplyTo('itjen@mail.xxx.go.id','SIMWAS XXX');
			//Content
			$mail->isHTML(true);                                  // Set email format to HTML
			$mail->Subject 		= 'Kode Verifikasi OTP';
			$mail->Body    		= $pesan;
			$mail->send();
			$message_id = $mail->getLastMessageID();
			if($message_id)
			{			
				return $otpCode;
			}
			else
			{
				return null;
			}
		} catch (Exception $e) {
			return null;
		}	
	}

	// public function sementara($kategori, $nama, $email, $subjek, $pesan)
	// {
	// 	$this->db->select("*", false);
	// 	$this->db->from("z_audit_internal_plan");
	// 	$this->db->where("pelaksana_id", 1);
	// 	$this->db->where("tahun", 2021);
	// 	// $this->db->where("kategori", "PKPT");
	// 	$this->db->where("deleted", 0);
	// 	$unit_kerja = $this->db->get()->result();
	// 	foreach ($unit_kerja as $row) 
	// 	{
	// 		$data_internal = array(
	// 			"kode_pengajuan"    => 0, 
	// 			"status"        	=> 0, 
	// 		);
	// 		$this->db->where("id", $row->id);
	// 		$hasil = $this->db->update("z_audit_internal_plan", $data_internal); 
	// 	}
	// 	die(var_dump($hasil));
	// }
	
}