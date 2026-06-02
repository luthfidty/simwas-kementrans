<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>
		<?php
		echo isset($page_title) ? "{$page_title} : " : '';
		e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom');
		?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?>
	</title>
	<!-- Tell the browser to be responsive to screen width -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- <meta name="viewport" content="initial-scale=1.0, target-densitydpi=device-dpi" />
	<meta name="viewport" content="initial-scale=1.0, width=device-height"> -->

	<link rel="shortcut icon" href="<?php echo base_url(); ?>uploads/logo-kementrans.png">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/fontawesome-free/css/all.min.css">
	<!-- Ionicons -->
	<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
	<!-- Tempusdominus Bbootstrap 4 -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
	<!-- iCheck -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
	<!-- SweetAlert2 -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
	<!-- summernote -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/summernote/summernote-bs4.css">
	<!-- Toastr -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/toastr/toastr.min.css">
	<!-- Theme style -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/dist/css/adminlte.min.css">
	<!-- overlayScrollbars -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
	<!-- Daterange picker -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/daterangepicker/daterangepicker.css">
	<!-- summernote -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/summernote/summernote-bs4.css">
	<!-- Select2 -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/select2/css/select2.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
	<!-- DataTables -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
	<!-- Google Font: Source Sans Pro -->
	<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/simwas-assets/dist/css/custom.css">
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
	<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery-ui/jquery-ui.css">
</head>
<!-- jQuery -->
<!-- <script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery/jquery-3.5.0.min.js"></script> -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/slick/slick.js" type="text/javascript" charset="utf-8"></script>
<!-- Copy Clipboard -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/clipboard/clipboard.min.js"></script>
<style type="text/css">
	#sidebar-overlay {
		z-index: 100;
	}
	.navbar-dark .navbar-nav .active>.nav-link, .navbar-dark .navbar-nav .nav-link.active, .navbar-dark .navbar-nav .nav-link.show, .navbar-dark .navbar-nav .show>.nav-link {
		color: #ffc107;
		font-weight: 800;
	}
	#popup{
		display: none;
		border: 1px solid black;
	}

	.cell-which-triggers-popup{
		cursor: pointer;
	}

	.cell-which-triggers-popup:hover{
		background-color: yellow;
	}
	#floatmenu {
		border-radius: 5px 0px 0px 5px;
		position: fixed;
		display: inline-block;
		z-index: 1000;
		padding: 5px;
		top: 40%;
		right: 0;
	}
	#floatmenu .btn {
		margin-bottom: 5px;
	}
	.label-inverse, .badge-inverse {
		background-color: #001123;
	}
	.btn-success {
		background-color: #5bb75b;
		background-color: #51a351;
		background-image: -ms-linear-gradient(top,#62c462,#51a351);
		background-image: -webkit-gradient(linear,0 0,0 100%,from(#62c462),to(#51a351));
		background-image: -webkit-linear-gradient(top,#62c462,#51a351);
		background-image: -o-linear-gradient(top,#62c462,#51a351);
		background-image: -moz-linear-gradient(top,#62c462,#51a351);
		background-image: linear-gradient(top,#62c462,#51a351);
		background-repeat: repeat-x;
		border-color: #51a351 #51a351 #387038;
		border-color: rgba(0,0,0,0.1) rgba(0,0,0,0.1) rgba(0,0,0,0.25);
		filter: progid:dximagetransform.microsoft.gradient(startColorstr='#62c462',endColorstr='#51a351',GradientType=0);
		filter: progid:dximagetransform.microsoft.gradient(enabled=false);
	}
	.icon-plus {
		background-position: -408px -96px;
	}
	.table>tbody>tr.active>td, .table>tbody>tr.active>th, .table>tbody>tr>td.active, .table>tbody>tr>th.active, .table>tfoot>tr.active>td, .table>tfoot>tr.active>th, .table>tfoot>tr>td.active, .table>tfoot>tr>th.active, .table>thead>tr.active>td, .table>thead>tr.active>th, .table>thead>tr>td.active, .table>thead>tr>th.active {
		background-color: #337ab7;
		color: white;
	}
	.navbar-light .navbar-nav .nav-link {
		color: rgb(255 255 255);font-weight: 800;
	}
	.navbar-light .navbar-nav .nav-link.active:hover {
		color: red;
	}
	.navbar-light .navbar-nav .active>.nav-link, .navbar-light .navbar-nav .nav-link.active, .navbar-light .navbar-nav .nav-link.show, .navbar-light .navbar-nav .show>.nav-link {
		color: rgb(255 200 34);
		font-weight: 800;
	}

	.dropdown-menu.show {
		display: block;
		padding: 0px;
		width: 280px;
		left: inherit;
		right: 0;
	}

	.tb-header-bg {
		font-weight: 800;
		background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);
	}

	table.fixedHeader-floating.no-footer {
		top: 60px !important;
	}

	table.fixedHeader-floating {
		top: 60px !important;
	}

	@media only screen and (max-width: 1200px) {
		.header_menu_caption {
			display: none;
		}
	}
</style>
