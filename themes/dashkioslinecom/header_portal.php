<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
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
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/placeholder-loading/0.7.0/placeholder-loading.min.css">
</head>
<!-- jQuery -->
<!-- <script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery/jquery-3.5.0.min.js"></script> -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
<style type="text/css">
  .container, .container-lg, .container-md, .container-sm, .container-xl {
    max-width: initial;
  }
  .content-wrapper {
    background: white;
  }

  .menu-grid {
    margin-bottom: 10px;
    padding-top: 10px;
    border-radius: 10px;
    cursor: pointer;
  }

  .menu-grid:hover {
    background-color: aliceblue;
  }

  ::-webkit-scrollbar {
    width: 5px;
  }

  ::-webkit-scrollbar-track {
    background-color: #ebebeb;
    -webkit-border-radius: 10px;
    border-radius: 10px;
  }

  ::-webkit-scrollbar-thumb {
    -webkit-border-radius: 10px;
    border-radius: 10px;
    background: #ffca55; 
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

$this->db->select("*", false);
$this->db->from("users");
$this->db->where("id", $this->auth->user_id());
$this->db->where("deleted", 0);
$this->db->where("verifikasi", 0);
$cek_user_verifikasi = $this->db->get()->row();
if ($cek_user_verifikasi) 
{
  ?>
  <script type="text/javascript">
    $(document).ready(function () {
      $.ajax({
        url : "<?php echo site_url('/notification/notification/verifikasi_user/'.$this->auth->user_id())?>",
        dataType: 'html',
        beforeSend: function() {
          $.blockUI({ css: { 
            border: 'none', 
            backgroundColor: '#000', 
            '-webkit-border-radius': '10px', 
            '-moz-border-radius': '10px', 
            opacity: .5, 
            color: '#fff'
          } }); 
        },
        success: function (data) {
          setTimeout(function(){ 
            $.unblockUI();
            $('#modal-notification').html(data);
          }, 500);
        }
      });                   
    });
  </script>
  <?php
}
?>
<body class="hold-transition layout-top-nav layout-navbar-fixed">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-white" style="z-index: 999;">
      <div class="container">
        <a href="#" class="navbar-brand">
          <img src="<?php echo base_url(); ?>logo-kementrans.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
          style="opacity: .8">
          <!-- <span class="brand-text font-weight-light">AdminLTE 3</span> -->
        </a>

        <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse order-3" id="navbarCollapse">
          <!-- Left navbar links -->
          <ul class="navbar-nav">
            <li class="nav-item d-none d-sm-inline-block">
              <span style="font-weight: 800;color: #336aa5;">Sistem Informasi Inspektorat Jenderal</span>
              <br>
              <span style="font-weight: 300;color: #336aa5;">Kementerian Transmigrasi Republik Indonesia</span>
            </li>
          </ul>
        </div>

        <!-- Right navbar links -->
        <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
          <li class="dropdown user user-menu">
            <a class="nav-link" data-toggle="dropdown" href="#">
              <i class="fas fa-th"></i>
            </a>
            <ul class="dropdown-menu" style="border: 1px solid rgb(244 246 249);border-radius: 10px;width: 320px;max-height: 400px;overflow-y: visible;overflow-x: hidden;">
              <li class="user-header" style="display: contents;">
                <div class="row">
                  <div class="col-lg-12 col-sm-12" style="padding: 15px 30px;">
                    <div class="row">
                      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 menu-grid">
                        <center>
                          <img src="<?php echo base_url(); ?>uploads/icon/audit.png" class="img-circle" alt="User Image" style="width: 80%;height: 80%;">
                          <h6 style="margin-top: 10px;font-size: 10pt;color: #2d2d2d;font-family: system-ui;">Pengawasan</h6>
                        </center>
                      </div>

                      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 menu-grid">
                        <center>
                          <img src="<?php echo base_url(); ?>uploads/icon/kepegawaian.png" class="img-circle" alt="User Image" style="width: 80%;height: 80%;">
                          <h6 style="margin-top: 10px;font-size: 10pt;color: #2d2d2d;font-family: system-ui;">Kepegawaian</h6>
                        </center>
                      </div>

                      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 menu-grid">
                        <center>
                          <img src="<?php echo base_url(); ?>uploads/icon/keuangan.png" class="img-circle" alt="User Image" style="width: 80%;height: 80%;">
                          <h6 style="margin-top: 10px;font-size: 10pt;color: #2d2d2d;font-family: system-ui;">Keuangan</h6>
                        </center>
                      </div>

                      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 menu-grid">
                        <center>
                          <img src="<?php echo base_url(); ?>uploads/icon/progrev.png" class="img-circle" alt="User Image" style="width: 80%;height: 80%;">
                          <h6 style="margin-top: 10px;font-size: 10pt;color: #2d2d2d;font-family: system-ui;">Progrev</h6>
                        </center>
                      </div>

                      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 menu-grid">
                        <center>
                          <img src="<?php echo base_url(); ?>uploads/icon/helpdesk.png" class="img-circle" alt="User Image" style="width: 80%;height: 80%;">
                          <h6 style="margin-top: 10px;font-size: 10pt;color: #2d2d2d;font-family: system-ui;">Helpdesk</h6>
                        </center>
                      </div>
                    </div>
                  </div>
                </div>

              </li>
            </ul>
          </li>
          <li class="dropdown user user-menu">
            <a class="nav-link" data-toggle="dropdown" href="#">
              <img src="<?=$foto_user?>" class="img-circle" alt="User Image" style="width: 25px;height: 25px;margin-top: -3px;">
              <span class="hidden-xs" style="font-size: 14px;font-weight: 400;"><?=$current_user->display_name?></span>
            </a>
            <ul class="dropdown-menu" style="border: 1px solid rgb(244 246 249);">
              <li class="user-header" style="background-image: -webkit-linear-gradient(top,#001f3f,#000913);color: #cecece;">
                <img src="<?=$foto_user?>" class="img-circle" alt="User Image">
                <p>
                  <?=$current_user->display_name?>
                  <small>Member of SIMWAS</small>
                </p>
              </li>
              <li class="user-footer">
                <div class="pull-left" style="float: left;">
                  <a id="manage-profile" class="btn btn-default btn-flat">Profile</a>
                </div>
                <div class="pull-right" style="float: right;">
                  <a href="<?php echo site_url('logout'); ?>" class="btn btn-default btn-flat">Sign out</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
    <!-- /.navbar -->
    <div class="content-wrapper">

      <div class="content-header">
        <div class="container">
          <div class="row mb-2">
            <div class="col-sm-6">
              <!-- <h1 class="m-0 text-dark"> Top Navigation <small>Example 3.0</small></h1> -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
      </div>

      <div id="modal-notification"></div>
      <script type="text/javascript">
        $('#manage-profile').bind('click', function(e) {
          e.preventDefault();
          $.ajax({
            url : "<?php echo site_url('/manajemen/pengguna/profile/'.$this->auth->user_id())?>",
            dataType: 'html',
            beforeSend: function() {
              $.blockUI({ css: { 
                border: 'none', 
                backgroundColor: '#000', 
                '-webkit-border-radius': '10px', 
                '-moz-border-radius': '10px', 
                opacity: .5, 
                color: '#fff'
              } }); 
            },
            success: function (data) {
              setTimeout(function(){ 
                $.unblockUI();
                $('#modal-notification').html(data);
              }, 500);
            }
          }); 
        }); 
      </script>