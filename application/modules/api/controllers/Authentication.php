<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once(APPPATH . 'helpers/jwt_helper.php');

class Authentication extends Front_Controller {

	var $module_path = '/api';
	var $controller_path = '/authentication';

	var $secret_key	= 'xxx';

	public function __construct()
	{
		parent::__construct();
	}

    public function sso_login()
	{
	    $token 		= $this->input->get('token');
	    $module 	= $this->input->get('module');

	    $payload = verify_jwt($token, $this->secret_key);
	    if (!$payload) {
	    	$this->auth->logout();
	        show_error('Token tidak valid'); return;
	    }

	    $username = $payload->username;
	    $this->db->select("*", false);
		$this->db->from("users");
		$this->db->where("username", $username);
		$this->db->where("deleted", 0);
		$user = $this->db->get()->row(); 
	    if (!$user) {
	    	$this->auth->logout();
	        show_error('User tidak ditemukan'); return;
	    }

	    $this->auth->login_user(
			$username,
		);

	    // redirect('/'.$module);

	    echo '
		    <!DOCTYPE html>
		    <html lang="id">
		    <head>
		        <meta charset="UTF-8">
		        <title>Menghubungkan...</title>
		        <meta name="viewport" content="width=device-width, initial-scale=1.0">
		        <style>
		            body {
		                margin: 0;
		                padding: 0;
		                background: #ffffff;
		                height: 100vh;
		                display: flex;
		                flex-direction: column;
		                align-items: center;
		                justify-content: center;
		                font-family: "Segoe UI", sans-serif;
		                color: #333;
		            }

		            .container {
		                text-align: center;
		                max-width: 480px;
		                padding: 30px 20px;
		                background: white;
		                border-radius: 16px;
		                animation: fadeIn 0.8s ease-in-out;
		            }

		            @keyframes fadeIn {
		                from { opacity: 0; transform: translateY(20px); }
		                to { opacity: 1; transform: translateY(0); }
		            }

		            .illustration {
		                width: 100px;
		                max-width: 300px;
		                height: auto;
		                margin-bottom: 25px;
		            }

		            h1 {
		                font-size: 22px;
		                margin-bottom: 10px;
		            }

		            p {
		                font-size: 15px;
		                color: #555;
		                margin-bottom: 20px;
		            }

		            .spinner {
		                width: 30px;
		                height: 30px;
		                border: 4px solid #ccc;
		                border-top: 4px solid #007bff;
		                border-radius: 50%;
		                animation: spin 1s linear infinite;
		                margin: 0 auto;
		            }

		            @keyframes spin {
		                0% { transform: rotate(0deg); }
		                100% { transform: rotate(360deg); }
		            }
		        </style>
		    </head>
		    <body>
		        <div class="container">
		            <img src="https://simwas.kementrans.go.id/uploads/logo-kementrans.png" alt="Login Illustration" class="illustration">
		            <h1>Menghubungkan ke Aplikasi</h1>
		            <p>Silakan tunggu sebentar, sedang masuk sebagai <b>' . htmlspecialchars($user->username) . '</b></p>
		            <div class="spinner"></div>
		        </div>

		        <script>
		            history.replaceState(null, "", "/'.$module.'");
		            setTimeout(function () {
		                window.location.href = "/'.$module.'";
		            }, 1500);
		        </script>
		    </body>
		    </html>
	    ';
	    exit;
	}

	public function sso_validate()
	{
		$headers    = $this->getAuthorizationHeader();
		$token      = str_replace('Bearer ', '', $headers ?? '');
	    $payload    = verify_jwt($token, $this->secret_key);

	    if (!$payload) {
	    	die(json_encode([
	            'success' => false,
	            'message' => 'Token tidak valid',
	        ]));
	    }

	    $username = $payload->username;
	    $this->db->select("*", false);
		$this->db->from("users");
		$this->db->where("username", $username);
		$this->db->where("deleted", 0);
		$user = $this->db->get()->row();  
	    if (!$user) {
	    	die(json_encode([
	            'success' => false,
	            'message' => 'User tidak ditemukan',
	        ]));
	    }

	    die(json_encode([
            'success' => true,
            'message' => 'Berhasil login!',
        ]));
	}

	private function getAuthorizationHeader()
	{
		$headers = null;
		if (isset($_SERVER['Authorization'])) {
			$headers = trim($_SERVER["Authorization"]);
		}
        else if (isset($_SERVER['HTTP_AUTHORIZATION'])) { //Nginx or fast CGI
        	$headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
        } elseif (function_exists('apache_request_headers')) {
        	$requestHeaders = apache_request_headers();
            // Server-side fix for bug in old Android versions (a nice side-effect of this fix means we don't care about capitalization for Authorization)
        	$requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
            //print_r($requestHeaders);
        	if (isset($requestHeaders['Authorization'])) {
        		$headers = trim($requestHeaders['Authorization']);
        	}
        }
        return $headers;
    }
}
