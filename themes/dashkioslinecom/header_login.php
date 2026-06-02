<?php
$this->output->set_header('Last-Modified:'.gmdate('D, d M Y H:i:s').'GMT');
$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
$this->output->set_header('Cache-Control: post-check=0, pre-check=0',false);
$this->output->set_header('Pragma: no-cache');
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta name="description" content="Aplikasi SIMWAS (Sistem Informasi. Manajemen Pengawasan) merupakan aplikasi pengelolaan aktivitas pengawasan dan pendukung pengawasan.">
	<meta name="keywords" content="Aplikasi SIMWAS (Sistem Informasi. Manajemen Pengawasan) merupakan aplikasi pengelolaan aktivitas pengawasan dan pendukung pengawasan">
	<meta name="author" content="PIXINVENT">
	<link rel="shortcut icon" href="<?php echo base_url(); ?>uploads/logo-kementrans.png">
	<title>Login Page - Sistem Pengawasan
	</title>
	<link rel="apple-touch-icon" href="<?=img_path()."/ico/apple-icon-120.png"?>">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%25257CQuicksand:300,400,500,700" integrity="sha384-4tZ+NQJYr2TM4yQ+aIj9NrQUnqAjdpL+Vv6piZin5i0v/T8oW0VniN/tPVI2eMtO" crossorigin="anonymous">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" integrity="sha384-8UyNff6d/VDHF9wus5cpgDzgvO8je5fIRQYcKO0M5WQ8wp8+avtYWS/UBaDs+oH9" crossorigin="anonymous">
	<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" integrity="sha384-4r9SMzlCiUSd92w9v1wROFY7DlBc5sDYaEBhcCJR7Pm2nuzIIGKVRtYWlf6w+GG4" crossorigin="anonymous">
	<!-- Toastr -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/toastr/toastr.min.css">
	<!-- SweetAlert2 -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/slick/slick.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/slick/slick-theme.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/fontawesome-free/css/all.min.css">
  	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/dist/css/adminlte.min.css">
</head>

<style>
        /* Mengatur transparansi kotak form login AdminLTE */
        .login-box .card, 
        .login-card-body {
            /* Angka 0.90 berarti 90% warna putih solid (hanya sedikit transparan). 
               Ubah menjadi 0.95 atau 1.0 jika ingin benar-benar pekat. */
            background-color: rgba(255, 255, 255, 0.90) !important; 
            
            /* Sedikit efek glassmorphism agar background di belakangnya sedikit blur */
            backdrop-filter: blur(5px) !important; 
            -webkit-backdrop-filter: blur(5px) !important;
            
            /* Estetika tambahan agar lebih modern */
            border-radius: 12px !important; 
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15) !important;
            border: 1px solid rgba(255, 255, 255, 0.5) !important;
        }
        
        /* Memastikan teks tetap kontras dan mudah dibaca */
        .login-box .card-body p, 
        .login-box .card-body label {
            color: #333333 !important;
            font-weight: 500;
        }
    </style>
</head> ```
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/slick/slick.js" type="text/javascript" charset="utf-8"></script>
<body class="hold-transition login-page" style="background-image: url('<?php echo base_url(); ?>uploads/background_default.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
