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
<!-- datepicker -->
<link rel="stylesheet" href="https://unpkg.com/bootstrap-datepicker@1.9.0/dist/css/bootstrap-datepicker3.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery-ui/jquery-ui.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css">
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
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/slick/slick.css">
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/slick/slick-theme.css">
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

		.main-sidebar {
			font-size: 14px;
			font-family: 'Roboto';
		}
		.user-panel {
			padding-bottom: 0.5rem !important;
			margin-bottom: 0.15rem !important;
		}
		.info a {
			color: #001f3f !important;
			margin-top: 0.15rem;
		}
		[class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link {
			color: #001f3f !important;
		}
		[class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link.active, [class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link.active:hover {
			background-color: #ffd967 !important;
			color: #042749 !important;
		}
    .sidebar-dark-dark .nav-sidebar>.nav-item>.nav-link.active, .sidebar-light-dark .nav-sidebar>.nav-item>.nav-link.active {
    background-color: #ffffff;
    color: #001f3f;
    }
    .nav-sidebar .nav-item>.nav-link {
    border: 1px solid #ccc;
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
  .fs14 {
    font-size: 14px !important;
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
<body class="hold-transition sidebar-mini layout-navbar-fixed layout-fixed">
	<div class="wrapper">
		<!-- Navbar -->
		<nav class="main-header navbar navbar-expand navbar-white navbar-light" style="z-index: 999;background: white;">
			<ul class="navbar-nav nav-header">
				<li class="nav-item">
					<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
				</li>
				<li class="nav-item d-sm-inline-block nav-header-title">
					<span style="font-weight: 800;color: #001f3f;">Wadah Integrasi Pengaduan</span>
					<br>
					<span style="font-weight: 300;color: #001f3f;">Kementerian Transmigrasi Republik Indonesia</span>
				</li>
			</ul>
			<ul class="navbar-nav ml-auto">
				<?php
				$module_menu   = modules::run('navigation/menu_module');
				$segment = $this->uri->segment(1);
				foreach ($module_menu as $menu) :
					if ($segment == strtolower($menu->name))
					{
						$active = 'active';
					}
					else
					{
						$active = '';
					}
					?>
					<li class="nav-item d-none d-sm-inline-block <?=$active?>">
						<a href="<?php echo site_url(); ?><?php echo strtolower($menu->name); ?>" class="nav-link icon-menu" title="<?php echo $menu->name; ?>" data-toggle="tooltip" data-placement="bottom" style="text-align-last: center;padding: 0px 10px;"><i class="<?php echo strtolower($menu->icon); ?>" style="display: block;"></i><span class="header_menu_caption">&nbsp;&nbsp;<?php echo $menu->caption; ?></span></a>
					</li>
				<?php endforeach; ?>
				<?php
				$this->db->select("COUNT(*) as jumlah_notification", false);
				$this->db->from("z_notifications");
				$this->db->where("received_id", $this->auth->user_id());
				$this->db->where("read", 0);
				$notification = $this->db->get()->row();
				?>
				<li class="nav-item dropdown">
                    <a class="nav-link open-notification-sidebar" style="cursor: pointer;">
                        <?php if ($notification->jumlah_notification > 0): ?>
                            <!-- Lonceng bergoyang & angka merah muncul jika ada notif baru -->
                            <i class="bell fa fa-bell-o"></i>
                            <span class="badge badge-danger navbar-badge bg-red fs12 fw800" style="margin-top: -8px;">
                                <?=$notification->jumlah_notification?>
                            </span>
                        <?php else: ?>
                            <!-- Lonceng diam & angka merah hilang jika kosong -->
                            <i class="fa fa-bell-o" style="display:block; font-size: large;"></i>
                        <?php endif; ?>
                    </a>
                </li>
				<li class="dropdown d-none d-sm-inline-block user user-menu">
					<a class="nav-link" data-toggle="dropdown" href="#">
						<img src="<?=$foto_user?>" class="img-circle" alt="User Image" style="width: 35px;height: 35px;margin-top: -7px;object-fit: cover;">
						<!-- <span class="hidden-xs fs14 fw400"><?=$current_user->display_name?></span> -->
					</a>
					<ul class="dropdown-menu" style="border: 1px solid rgb(244 246 249);">
						<li class="user-header" style="background: #323d90;color: white;">
							<img src="<?=$foto_user?>" class="img-circle" alt="User Image" style="object-fit: cover;">
							<p class="ffRoboto">
								<b><?=$current_user->display_name?></b>
								<small>Member of SIMWAS</small>
							</p>
						</li>
						<li class="user-footer">
							<div class="pull-left" style="float: left;">
								<a href="<?php echo site_url().'profil';?>" class="btn btn-default btn-flat ffRoboto">Profile</a>
							</div>
							<div class="pull-right" style="float: right;">
								<a href="<?php echo site_url('logout'); ?>" class="btn btn-default btn-flat ffRoboto">Sign out</a>
							</div>
						</li>
					</ul>
				</li>
			</ul>
		</nav>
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
		<script type="text/javascript">
            $(document).ready(function() {
                // Ketika lonceng notifikasi diklik
                $('.open-notification-sidebar').bind('click', function(e) {
                    
                    // 1. Secara visual, langsung hilangkan angka merah & hentikan lonceng bergoyang
                    var bell_icon = $(this).find('i.fa-bell-o');
                    var badge_red = $(this).find('.navbar-badge');
                    
                    bell_icon.removeClass('bell'); // Hentikan goyangan
                    badge_red.fadeOut(200);        // Hilangkan angka merah secara halus

                    // 2. Kirim perintah rahasia ke server untuk menandai semua notif jadi 'read = 1'
                    $.ajax({
                        type: "POST",
                        url : "<?php echo site_url('/notification/notification/read_all_notification')?>",
                        dataType: "json",
                        success: function(json) {    
                            console.log('Semua notifikasi telah ditandai sudah dibaca.');
                        }
                    });
                });
            });
        </script>
