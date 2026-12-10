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
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/orgchart/jquery.orgchart.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/placeholder-loading/0.7.0/placeholder-loading.min.css">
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
	    /* Mengatasi Dropdown Navbar Tertutup Konten di Halaman Audit */
    .main-header, .navbar {
        z-index: 1050 !important;
    }
    .content-wrapper, .app-content, .content {
        z-index: 1 !important;
        overflow: visible !important;
    }
    .dropdown-menu {
        z-index: 9999 !important;
    }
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
		color: <?=$this->settings_lib->item('header.iconColor')?> !important;
		font-weight: 800 !important;
	}
	.navbar-light .navbar-nav .active>.nav-link, .navbar-light .navbar-nav .nav-link.active, .navbar-light .navbar-nav .nav-link.show, .navbar-light .navbar-nav .show>.nav-link {
		color: <?=$this->settings_lib->item('header.iconActiveColor')?> !important;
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
	
	.brand-link {
		background: <?=$this->settings_lib->item('sidebar.brandColor')?> !important;
	}
	.brand-text {
		color: white !important;
	}
	.main-sidebar {
		background: <?=$this->settings_lib->item('sidebar.mainColor')?> !important;
		font-size: 14px;
		font-family: 'Roboto';
	}
	.user-panel {
		padding-bottom: 0.5rem !important;
		margin-bottom: 0.15rem !important;
	}
	.bottom-menu { display: none; }
.bottom-nav {
    display: flex;
    align-items: stretch;
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    height: 60px;
    background-color: #ffffff;
    border-top: 1px solid #e2e8f0;
    z-index: 1060;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.08);
    padding-bottom: env(safe-area-inset-bottom);
}
.bottom-nav-item {
    flex: 1 1 0;
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #64748b !important;
    text-decoration: none !important;
    position: relative;
    padding: 4px 2px;
    transition: color 0.15s ease;
}
.bottom-nav-item i {
    font-size: 17px;
    line-height: 1;
    margin-bottom: 4px;
}
.bottom-nav-item span {
    font-size: 10.5px;
    font-weight: 600;
    line-height: 1.1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
}
.bottom-nav-item.active {
    color: #323d90 !important;
}
.bottom-nav-item.active::before {
    content: "";
    position: absolute;
    top: 0;
    left: 18%;
    right: 18%;
    height: 3px;
    background-color: #323d90;
    border-radius: 0 0 3px 3px;
}

@media (max-width: 575.98px) {
    .bottom-menu { display: block; }
    .content-wrapper { padding-bottom: 72px !important; }
    .main-footer { display: none !important; }

    .main-header.navbar {
        margin-left: 0 !important;
        min-height: 56px !important;
        height: auto !important;
        padding: 6px 12px !important;
        display: flex !important;
        align-items: center !important;
        flex-wrap: nowrap !important;
    }
    .main-header .nav-header {
        flex: 1 1 auto !important;
        min-width: 0 !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px;
        text-align: left !important;
    }
    .main-header .nav-header .brand-image {
        width: 34px !important;
        height: 34px !important;
        margin: 0 !important;
        flex-shrink: 0;
    }
    .nav-header-title {
        line-height: 1.2 !important;
        text-align: left !important;
        min-width: 0 !important;
        padding-right: 6px;
        margin: 0 !important;
    }
    /* Hilangkan celah kosong 1 baris akibat tag <br> */
    .nav-header-title br {
        display: none !important;
    }
    .nav-header-title .fw800 {
        font-size: 12.5px !important;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .nav-header-title .fw200 {
        font-size: 10.5px !important;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    /* Rapikan posisi avatar kanan di HP */
    .main-header .navbar-nav.ml-auto {
        flex-shrink: 0 !important;
        margin-left: 4px !important;
    }
    .main-header .user-menu > .nav-link {
        padding: 0 2px !important;
        display: flex !important;
        align-items: center !important;
    }
    .main-header .user-menu > .nav-link img {
        margin-top: 0 !important;
        width: 32px !important;
        height: 32px !important;
    }
    .open-task-sidebar { display: none; }
    .audit-time { text-align: center; font-size: 12px; }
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
$this->db->select("a.*, b.nama as nama_satker, b.referensi_id, c.nama as nama_referensi", false);
$this->db->from("z_manajemen_auditor a");
$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id AND b.deleted = 0","LEFT");
$this->db->join("z_manajemen_auditee c","b.referensi_id = c.id AND c.deleted = 0","LEFT");
$this->db->where("a.users_id", $this->auth->user_id());
$users = $this->db->get()->row();
if (empty($users) || $users->foto == '0' || $users->foto == '') {
    $foto_user = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
} else {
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
<body class="hold-transition sidebar-mini sidebar-collapse layout-navbar-fixed">
	<div class="wrapper">
		<!-- Navbar -->
		<nav class="main-header navbar navbar-expand navbar-white navbar-light" style="z-index: 9999 !important;">
			<!-- Left navbar links -->
			<ul class="navbar-nav nav-header">
				<?php
                            $hdr_seg1 = strtolower((string) $this->uri->segment(1));
                            $hdr_seg2 = strtolower((string) $this->uri->segment(2));
                            $hdr_seg3 = strtolower((string) $this->uri->segment(3));
                            $is_tlrhp_portal = ($hdr_seg1 === 'tlhp' && ($hdr_seg2 === '' || $hdr_seg2 === 'index' || ($hdr_seg2 === 'tlhp' && ($hdr_seg3 === '' || $hdr_seg3 === 'index'))));
							$is_audit_mt     = ($hdr_seg1 === 'audit' && $hdr_seg3 === 'maintenance');
							if (($hdr_seg1 == 'profil' && $hdr_seg2 == 'dashboard') || $hdr_seg1 == 'board' || $is_tlrhp_portal || $is_audit_mt || !empty($hide_sidebar)) {
                                    ?>
                                    <li class="nav-item">
                                            <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image mr-1 mt-1" style="margin-top: 0px;width:40px;">
                                    </li>
                                    <?php
                            } else {
					?>
					<!-- <li class="nav-item">
						<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
					</li> -->
					<?php
				}
				?>
				<li class="nav-item d-sm-inline-block nav-header-title">
					<span class="fw800">Sistem Informasi Manajemen Pengawasan</span>
					<br>
					<span class="fw200">Kementerian Transmigrasi Republik Indonesia</span>
				</li>
			</ul>

			<!-- SEARCH FORM -->
			<?php
			if ($this->uri->segment(1) == 'tlhp' && $this->uri->segment(2) == 'eksternal' && $this->uri->segment(3) == 'matriks') 
			{
				?>
				<div class="form-inline ml-3">
					<div class="input-group input-group-sm">
						<input class="form-control form-control-navbar" id="search" type="search" placeholder="Search" aria-label="Search">
						<div class="input-group-append">
							<button class="btn btn-navbar" type="btn">
								<i class="fas fa-search"></i>
							</button>
						</div>
					</div>
				</div>
				<?php
			}
			?>

			<!-- Right navbar links -->
			<ul class="navbar-nav ml-auto">
				<?php
				if ($this->auth->role_id() == 11 || $this->auth->role_id() == 12) {
					if ($users->nama_satker != '') {
						?>
						<div class="btn-group ffRoboto">
							<button type="button" class="btn btn-default btn-sm fw200 bg-white fs14"><i class="fas fa-bank mr-1"></i><?=$users->nama_satker?></button>
							<?php
							if ($users->nama_referensi != '') {
								?>
								<button type="button" class="btn btn-default btn-sm fw200 dropdown-toggle dropdown-icon bg-white" data-toggle="dropdown" aria-expanded="false">
									<span class="sr-only">Toggle Dropdown</span>
								</button>
								<div class="dropdown-menu" role="menu" style="">
									<a class="dropdown-item fs14" href="#">Ganti Satuan Kerja :</a>
									<div class="dropdown-divider my-0"></div>
									<a class="dropdown-item fs14 ffSystemUi fw800 switch-satker" id="<?=$users->referensi_id?>:<?=$users->nama_referensi?>" href="#" style="text-wrap:auto;"><i class="fa fa-angle-double-right mr-1"></i><?=$users->nama_referensi?></a>
								</div>
								<?php
							}
							?>
						</div>
						<?php
					}
				}
				?>
				<?php
                $module_menu   = modules::run('navigation/menu_module');
                $segment = $this->uri->segment(1);
                
                // ==========================================
                // 1. TAMPILKAN SEMUA MENU NORMAL
                // ==========================================
                foreach ($module_menu as $menu) {
					// Sembunyikan e-BMN, Audit, dan Renval dari header.
					if (in_array(strtolower($menu->name), array('ebmn', 'pepka'), true)) {
						continue;
					}

                    $active = ($segment == strtolower($menu->name)) ? 'active' : '';
                    $url = (strtolower($menu->name) == 'dashboard') ? site_url().''.strtolower($menu->name).'/dashboard/tlhp_bpk' : site_url().''.strtolower($menu->name);

                    if ($this->auth->role_id() != 20) {
                        ?>
                        <li class="nav-item d-none d-sm-inline-block <?=$active?>">
                            <a href="<?php echo $url; ?>" class="nav-link icon-menu" title="<?php echo $menu->caption; ?>" data-toggle="tooltip" data-placement="bottom" style="text-align-last: center;padding: 0px 10px;">
                                <i class="<?php echo strtolower($menu->icon); ?>" style="display: block;"></i>
                                <span class="header_menu_caption">&nbsp;&nbsp;<?php echo $menu->caption; ?></span>
                            </a>
                        </li>
                        <?php 
                    }
                } 

                // ==========================================
                // 2. TAMPILKAN E-BMN (BYPASS FILTER ROLE)
                // ==========================================
                /* if ($this->auth->role_id() != 20) {
                    // Tarik paksa data e-BMN langsung dari database
                    $ebmn_menu = $this->db->get_where('menu_module', ['name' => 'ebmn'])->row();
                    
                    if ($ebmn_menu) {
                        // Role 1 (Admin) otomatis true, role lain dicek permission-nya
                        $hasAccess = ($this->auth->role_id() == 1 || $this->auth->has_permission('Ebmn.Master.Barang'));
                        $active_ebmn = ($segment == 'ebmn') ? 'active' : '';
                        ?>
                        <li class="nav-item d-none d-sm-inline-block <?php echo $hasAccess ? 'dropdown' : ''; ?> <?=$active_ebmn?>">
                            <a href="<?php echo $hasAccess ? '#' : site_url('ebmn'); ?>" 
                               class="nav-link icon-menu <?php echo $hasAccess ? 'dropdown-toggle' : ''; ?>" 
                               <?php echo $hasAccess ? 'data-toggle="dropdown"' : ''; ?> 
                               title="<?php echo $ebmn_menu->caption; ?>" 
                               style="text-align-last: center;padding: 0px 10px; color: #f96d01;">
                                
                                <i class="<?php echo strtolower($ebmn_menu->icon); ?>" style="display: block;"></i>
                                <span class="header_menu_caption">&nbsp;&nbsp;<?php echo $ebmn_menu->caption; ?></span>
                            </a>

                            <?php if ($hasAccess): ?>
                            <ul class="dropdown-menu" style="left: auto; right: 0;">
								<li><a class="dropdown-item" href="<?=site_url('ebmn')?>"><i class="fa fa-exchange"></i> Peminjaman</a></li>
								<li><a class="dropdown-item" href="<?=site_url('ebmn/master/aset_tik_manage')?>"><i class="fa fa-plus-circle"></i> Input Aset TIK</a></li>
								<li><a class="dropdown-item" href="<?=site_url('ebmn/master/aset_non_tik_manage')?>"><i class="fa fa-plus-circle"></i> Input Aset non TIK</a></li>
								<li><a class="dropdown-item" href="<?=site_url('ebmn/master/aset_alat_angkutan_manage')?>"><i class="fa fa-car"></i> Input Kendaraan</a></li>
								
								<!-- Garis Pemisah -->
								<div class="dropdown-divider"></div>

								<li><a class="dropdown-item" href="<?=site_url('ebmn/approval/verifikasi_pesanan')?>"><i class="fa fa-check-circle"></i> Verifikasi Peminjaman</a></li>
								<li><a class="dropdown-item" href="<?=site_url('ebmn/approval/validasi_pesanan')?>"><i class="fa fa-check-square-o"></i> Validasi Sub-Koordinator</a></li>
								<li><a class="dropdown-item" href="<?=site_url('ebmn/approval/peminjaman')?>"><i class="fa fa-thumbs-up"></i> Persetujuan Peminjaman</a></li>
								<a class="dropdown-item" href="<?=site_url('ebmn/transaksi/pengembalian')?>">
									<i class="fa fa-undo"></i> Pengembalian Barang
								</a>
							</ul>
                            <?php endif; ?>
                        </li>
                        <?php
                    }
                }*/
                ?>

				<!-- ========================================== -->
				<!-- 3. TAMPILKAN MENU MONEVA (SSO)             -->
				<!-- ========================================== -->
				<li class="nav-item d-none d-sm-inline-block">
					<a href="<?php echo site_url('moneva_sso'); ?>" 
					class="nav-link icon-menu" 
					title="Monitoring dan Evaluasi (MONEVA)" 
					style="text-align-last: center;padding: 0px 10px; color: #17a2b8;">
						<i class="fa fa-bar-chart" style="display: block;"></i>
						<span class="header_menu_caption">&nbsp;&nbsp;MONEVA</span>
					</a>
				</li>

				<!-- <?php
				if ($this->session->userdata('role_id') == 35) 
				{
					?>
					<li class="nav-item d-none d-sm-inline-block">
						<a href="<?php echo site_url(); ?>dashboard/dashboard/tlhp_bpk" class="nav-link icon-menu" title="Dashboard Pimpinan" data-toggle="tooltip" data-placement="bottom" style="text-align-last: center;padding: 0px 10px;"><i class="fa fa-line-chart" style="display: block;"></i><span class="header_menu_caption">&nbsp;&nbsp;Dashboard</span></a>
					</li>
					<?php
				}
				?> -->
				<?php
				$this->db->select("COUNT(*) as jumlah_notification", false);
				$this->db->from("z_notifications");
				$this->db->where("received_id", $this->auth->user_id());
				$this->db->where("read", 0);
				$notification = $this->db->get()->row();
				?>
				<?php
				if ($this->session->userdata('role_id') == 10 || $this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 32 || $this->session->userdata('role_id') == 33 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 20 || $this->session->userdata('role_id') == 34) {
					# code...
				} else {
					?>
					<?php $active_home = ($segment == 'profil') ? 'active' : ''; ?>
					<li class="nav-item d-none d-sm-inline-block <?=$active_home?>">
						<a href="<?=site_url()?>profil/dashboard" class="nav-link icon-menu" title="Home" data-toggle="tooltip" data-placement="bottom" style="text-align-last: center;padding: 0px 10px;color:#ff4d48 !important;"><i class="fas fa-home" style="display: block;"></i><span class="header_menu_caption">&nbsp;&nbsp;Home</span></a>
					</li>
					<?php
				}
				?>
				<!-- <li class="nav-item dropdown">
                    <a class="nav-link open-notification-sidebar" style="cursor: pointer;">
                        <?php if ($notification->jumlah_notification > 0): ?>
                            
                            <i class="bell fa fa-bell-o"></i>
                            <span class="badge badge-danger navbar-badge bg-red fs12 fw800" style="margin-top: -8px;">
                                <?=$notification->jumlah_notification?>
                            </span>
                        <?php else: ?>
                            
                            <i class="fa fa-bell-o" style="display:block; font-size: large;"></i>
                        <?php endif; ?>
                    </a>
                </li> -->
				<li class="dropdown user user-menu d-flex align-items-center">
					<a class="nav-link" data-toggle="dropdown" href="#">
						<img src="<?=$foto_user?>" class="img-circle" alt="User Image" style="width: 35px;height: 35px;margin-top: -7px;object-fit: cover;">
						<!-- <span class="hidden-xs fs14 fw400"><?=$current_user->display_name?></span> -->
					</a>
					<ul class="dropdown-menu">
						<li class="user-header">
							<img src="<?=$foto_user?>" class="img-circle" alt="User Image" style="object-fit: cover;">
							<p class="ffRoboto">
								<b><?=$current_user->display_name?></b>
								<small>Member of SIMWAS</small>
							</p>
						</li>
						<li class="user-footer">
							<div class="pull-left" style="float: left;">
								<a href="<?php echo site_url().'profil';?>" class="btn btn-default btn-flat fs14 ffRoboto">Profile</a>
							</div>
							<div class="pull-right" style="float: right;">
								<a href="<?php echo site_url('logout'); ?>" class="btn btn-default btn-flat fs14 ffRoboto">Sign out</a>
							</div>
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

			$('.switch-satker').bind('click', function(e) {
				var satker_id   = $(this).attr('id').split(':')[0];
				var satker_nama = $(this).attr('id').split(':')[1];
				var conf = confirm('Anda yakin ingin mengganti satuan kerja menjadi ' + satker_nama + '?');
				if (conf == true) {
					$.ajax({
						type: "POST",
						url : "<?php echo site_url('/profil/profil/switch_satker/')?>",
						data : {
							satker_id: satker_id, 
							pegawai_id: '<?=$users->id?>'
						},
						dataType: 'json',
						success: function (data) {
							if (data.status == 'success') {
								window.location.reload();
							}
						}
					});	
				}
				e.preventDefault();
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