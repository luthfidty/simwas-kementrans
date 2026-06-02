<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php
  echo isset($page_title) ? "{$page_title} : " : '';
  e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom');
?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>
<!-- Tell the browser to be responsive to screen width -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="shortcut icon" href="<?php echo base_url(); ?>logo-kementrans.png">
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
<link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.1.2/css/fixedHeader.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.2.2/css/buttons.bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/simwas-assets/dist/css/custom.css">
<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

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
  .main-sidebar {
    border-right: 1px solid #ccc;
    box-shadow: none !important;
  }
  .content-wrapper {
    background: white;
  }
  .card {
    box-shadow: 0 0 10px rgb(0 0 0 / 10%), 0 1px 3px rgb(0 0 0 / 20%);
  }
  .navbar-light .navbar-nav .nav-link {
    color: #001f3f !important;
    font-weight: 800 !important;
  }
  .navbar-light .navbar-nav .active>.nav-link, .navbar-light .navbar-nav .nav-link.active, .navbar-light .navbar-nav .nav-link.show, .navbar-light .navbar-nav .show>.nav-link {
    color: rgb(255 200 34) !important;
    font-weight: 800 !important;
  }

  .bell{
    display:block;
    font-size: large;
    -webkit-animation: ring 4s .7s ease-in-out infinite;
    -webkit-transform-origin: 50% 4px;
    -moz-animation: ring 4s .7s ease-in-out infinite;
    -moz-transform-origin: 50% 4px;
    animation: ring 4s .7s ease-in-out infinite;
    transform-origin: 50% 4px;
  }

  @-webkit-keyframes ring {
    0% { -webkit-transform: rotateZ(0); }
    1% { -webkit-transform: rotateZ(30deg); }
    3% { -webkit-transform: rotateZ(-28deg); }
    5% { -webkit-transform: rotateZ(34deg); }
    7% { -webkit-transform: rotateZ(-32deg); }
    9% { -webkit-transform: rotateZ(30deg); }
    11% { -webkit-transform: rotateZ(-28deg); }
    13% { -webkit-transform: rotateZ(26deg); }
    15% { -webkit-transform: rotateZ(-24deg); }
    17% { -webkit-transform: rotateZ(22deg); }
    19% { -webkit-transform: rotateZ(-20deg); }
    21% { -webkit-transform: rotateZ(18deg); }
    23% { -webkit-transform: rotateZ(-16deg); }
    25% { -webkit-transform: rotateZ(14deg); }
    27% { -webkit-transform: rotateZ(-12deg); }
    29% { -webkit-transform: rotateZ(10deg); }
    31% { -webkit-transform: rotateZ(-8deg); }
    33% { -webkit-transform: rotateZ(6deg); }
    35% { -webkit-transform: rotateZ(-4deg); }
    37% { -webkit-transform: rotateZ(2deg); }
    39% { -webkit-transform: rotateZ(-1deg); }
    41% { -webkit-transform: rotateZ(1deg); }

    43% { -webkit-transform: rotateZ(0); }
    100% { -webkit-transform: rotateZ(0); }
  }

  @-moz-keyframes ring {
    0% { -moz-transform: rotate(0); }
    1% { -moz-transform: rotate(30deg); }
    3% { -moz-transform: rotate(-28deg); }
    5% { -moz-transform: rotate(34deg); }
    7% { -moz-transform: rotate(-32deg); }
    9% { -moz-transform: rotate(30deg); }
    11% { -moz-transform: rotate(-28deg); }
    13% { -moz-transform: rotate(26deg); }
    15% { -moz-transform: rotate(-24deg); }
    17% { -moz-transform: rotate(22deg); }
    19% { -moz-transform: rotate(-20deg); }
    21% { -moz-transform: rotate(18deg); }
    23% { -moz-transform: rotate(-16deg); }
    25% { -moz-transform: rotate(14deg); }
    27% { -moz-transform: rotate(-12deg); }
    29% { -moz-transform: rotate(10deg); }
    31% { -moz-transform: rotate(-8deg); }
    33% { -moz-transform: rotate(6deg); }
    35% { -moz-transform: rotate(-4deg); }
    37% { -moz-transform: rotate(2deg); }
    39% { -moz-transform: rotate(-1deg); }
    41% { -moz-transform: rotate(1deg); }

    43% { -moz-transform: rotate(0); }
    100% { -moz-transform: rotate(0); }
  }

  @keyframes ring {
    0% { transform: rotate(0); }
    1% { transform: rotate(30deg); }
    3% { transform: rotate(-28deg); }
    5% { transform: rotate(34deg); }
    7% { transform: rotate(-32deg); }
    9% { transform: rotate(30deg); }
    11% { transform: rotate(-28deg); }
    13% { transform: rotate(26deg); }
    15% { transform: rotate(-24deg); }
    17% { transform: rotate(22deg); }
    19% { transform: rotate(-20deg); }
    21% { transform: rotate(18deg); }
    23% { transform: rotate(-16deg); }
    25% { transform: rotate(14deg); }
    27% { transform: rotate(-12deg); }
    29% { transform: rotate(10deg); }
    31% { transform: rotate(-8deg); }
    33% { transform: rotate(6deg); }
    35% { transform: rotate(-4deg); }
    37% { transform: rotate(2deg); }
    39% { transform: rotate(-1deg); }
    41% { transform: rotate(1deg); }

    43% { transform: rotate(0); }
    100% { transform: rotate(0); }
  }
  @media (max-width: 1024px)
  {
    .icon-menu {
      padding-top: 12px !important;
    }
  }

  .bottom-nav {
    display: flex;
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 0.5rem 0;
    background-color: white;
    z-index: 998;
    will-change: transform;
    transform: translateZ(0);
    box-shadow: rgb(3 18 26 / 15%) 0px 0px 10px;
  }
  .bottom-nav-item {
    cursor: pointer;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    justify-content: center;
    text-align: center;
    font-size: 0.8rem;
    color: #687176;
  }
  .bottom-nav-link {
    font-size: 4vw;
    display: flex;
    flex-direction: column;
  }
  .bottom-nav-link span {
    font-size: 3vw;
  }
  .bottom-nav .active {
    color: #1ba0e2;
  }
  .bottom-menu {
    display: none;
  }
  @media (max-width: 480px)
  {
    .bottom-menu {
      display: inline-block;
    }
    .main-footer {
      padding: 0.75rem;
    }
    .title-footer {
      display: none;
    }
    .nav-header-title {
      font-size: 3.5vw !important;
      text-align: center;
      width: 100%;
    }
    .open-task-sidebar {
      display: none;
    }
    .nav-header {
      width: 100%;
      text-align: center;
    }
    .audit-time {
      text-align: center;
      font-size: 3.75vw;
    }
  }

  .select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #001f3f;
    border: 1px solid #001f3f;
    border-radius: 4px;
    cursor: default;
    float: left;
    margin-right: 5px;
    margin-top: 5px;
    padding: 0 5px;
  }
</style>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/series-label.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/highcharts-3d.js"></script>

<script src="https://maps.googleapis.com/maps/api/js?key=xxx"></script>
<style type="text/css">
  .highcharts-figure,
  .highcharts-data-table table {
    min-width: 310px;
    max-width: 800px;
    margin: 1em auto;
  }

  #container {
    height: 400px;
  }

  .highcharts-data-table table {
    font-family: Verdana, sans-serif;
    border-collapse: collapse;
    border: 1px solid #ebebeb;
    margin: 10px auto;
    text-align: center;
    width: 100%;
    max-width: 500px;
  }

  .highcharts-data-table caption {
    padding: 1em 0;
    font-size: 1.2em;
    color: #555;
  }

  .highcharts-data-table th {
    font-weight: 600;
    padding: 0.5em;
  }

  .highcharts-data-table td,
  .highcharts-data-table th,
  .highcharts-data-table caption {
    padding: 0.5em;
  }

  .highcharts-data-table thead tr,
  .highcharts-data-table tr:nth-child(even) {
    background: #f8f8f8;
  }

  .highcharts-data-table tr:hover {
    background: #f1f7ff;
  }
  
  .wa-pasti-wrapper {
		position: fixed;
		bottom: -13px;
		right: 20px;
		z-index: 998;
		width: 100px;
		height: 160px;
	}

	.wa-pasti {
		display: inline-block;
		width: 100%;
		height: 100%;
	}

	.wa-pasti img {
		width: 100%;
		height: 100%;
		object-fit: contain;
		transition: transform 0.2s ease;
	}

	.wa-pasti img:hover {
		transform: scale(1.1);
	}

	.wa-close {
		position: absolute;
		top: 30px;
		right: -8px;
		background: #f44336;
		color: white;
		border-radius: 50%;
		width: 18px;
		height: 18px;
		text-align: center;
		font-size: 14px;
		line-height: 18px;
		cursor: pointer;
		z-index: 999;
		font-weight: bold;
		box-shadow: 0 1px 3px rgba(0,0,0,0.3);
	}
</style>
<?php
$this->db->select("*", false);
$this->db->from("z_manajemen_auditor");
$this->db->where("users_id", $this->auth->user_id());
$users = $this->db->get()->row();
if ($users->foto == '0' || $users->foto == '')
{
  $foto_user = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
}
else
{
  $foto_user = $users->foto;
}
?>
<body class="hold-transition sidebar-mini layout-navbar-fixed">
  <div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light" style="z-index: 999;background: white;">
      <ul class="navbar-nav nav-header">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-sm-inline-block nav-header-title">
          <span style="font-weight: 800;color: #001f3f;">Dashboard Inspektorat Jenderal</span>
          <br>
          <span style="font-weight: 300;color: #001f3f;">Kementerian Transmigrasi Republik Indonesia</span>
        </li>
      </ul>

      <ul class="navbar-nav ml-auto">
        <li id="fsExpand">
          <a onclick="openFullscreen(); $('#fsCompress').show(); $('#fsExpand').hide();" class="board-btn fs18 fw700 pl-3 text-dark" title="Full Screen" style="vertical-align: -webkit-baseline-middle;font-size: 24px;"><i class="fas fa-expand"></i></a>
        </li>
        <li id="fsCompress" style="display:none;">
          <a onclick="closeFullscreen(); $('#fsCompress').hide(); $('#fsExpand').show();" class="board-btn fs18 fw700 pl-3 text-dark" title="Exit Full Screen" style="vertical-align: -webkit-baseline-middle;font-size: 24px;"><i class="fas fa-compress"></i></a>
        </li>
        <?php
        if ($this->session->userdata('role_id') != '34') 
        {
          ?>
          <li>
            <a href="<?=site_url();?>" class="board-btn fs18 fw700 pl-3 text-dark" title="Home SIMWAS" style="vertical-align: -webkit-baseline-middle;font-size: 24px;"><i class="fas fa-home"></i></a>
          </li>
          <?php
        }
        ?>
        <li class="dropdown d-none d-sm-inline-block user user-menu">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <img src="<?=$foto_user?>" class="img-circle" alt="User Image" style="width: 35px;height: 35px;margin-top: -7px;object-fit: cover;">
            <!-- <span class="hidden-xs fs14 fw400"><?=$current_user->display_name?></span> -->
          </a>
          <ul class="dropdown-menu" style="border: 1px solid rgb(244 246 249);">
            <li class="user-header">
              <img src="<?=$foto_user?>" class="img-circle" alt="User Image" style="object-fit: cover;">
              <p class="ffRoboto">
                <b><?=$current_user->display_name?></b>
                <small>Member of SIMWAS</small>
              </p>
            </li>
            <li class="user-footer">
              <a href="<?php echo site_url('logout'); ?>" class="btn btn-default btn-block btn-flat ffRoboto">Sign out</a>
            </li>
          </ul>
        </li>

        <!-- <li class="nav-item">
          <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
            <i class="fas fa-th-large"></i>
          </a>
        </li> -->
      </ul>
    </nav>
