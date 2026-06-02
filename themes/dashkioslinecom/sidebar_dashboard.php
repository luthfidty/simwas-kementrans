<?php
$type = "vertical-compact";
$menu_kat = modules::run('navigation/menu_kategori');
if(is_array($menu_kat) && !empty($menu_kat)){
	$type = "vertical";
}

$menu_module      = $this->uri->segment(1);
$menu_controller  = $this->uri->segment(2);
$menu_function    = $this->uri->segment(3);
$menu_content     = $this->uri->segment(4);
?>
<style type="text/css">
	article.breadcrumbs {
		float: left;
		padding: 0 10px;
		border: 1px solid #ccc;
		-webkit-border-radius: 5px;
		-moz-border-radius: 5px;
		border-radius: 5px;
		-webkit-box-shadow: 0 1px 0 #fff;
		-moz-box-shadow: 0 1px 0 #fff;
		box-shadow: 0 1px 0 #fff;
		height: 25px;
		margin: 5px 0% 0px 1%;
		background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);
		font-size: 14px;
	}
	.breadcrumb_divider {
		display: inline-block;
		width: 12px;
		height: 24px;
		background: url(<?=base_url()?>/breadcrumb_divider.png) no-repeat;
		float: left;
		margin: 0 5px;
	}
	.breadcrumbs a:link, .breadcrumbs a:visited {
		color: #44474F;
		text-decoration: none;
		text-shadow: 0 1px 0 #fff;
		font-weight: bold;
	}
	.breadcrumbs a.current, .breadcrumbs a.current:hover {
		color: #9E9E9E;
		font-weight: bold;
		text-shadow: 0 1px 0 #fff;
		text-decoration: none;
	}
	.breadcrumbs a {
		display: inline-block;
		float: left;
		height: 24px;
		line-height: 23px;
	}
	.ffSystemUi {
		font-family:system-ui;
	}
</style>
<!-- Main Sidebar Container -->
<aside class="main-sidebar elevation-4 sidebar-light-navy mt-2" style="z-index: 999;">
	<!-- Brand Logo -->
	<a href="#" class="brand-link" style="background: white;line-height: 1.9;height: calc(3.5rem + 9px);">
		<img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image" style="margin-top: 0px;">
		<span class="brand-text font-weight-light" style="color: #000a16;font-weight: 800 !important;">SIMWAS</span>
	</a>

	<!-- Sidebar -->
	<div class="sidebar os-host os-host-overflow os-host-overflow-y os-host-resize-disabled os-host-scrollbar-horizontal-hidden os-host-transition os-theme-dark">
		<!-- Sidebar Menu -->
		<nav class="mt-2">
			<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
				<li class="nav-item has-treeview menu-open mb-2">
					<a href="<?=site_url()?>dashboard/tlhp_bpk" class="nav-link fs14 ffRoboto <?php if ($menu_controller == 'tlhp_bpk') { echo 'active'; } ?>">
						<i class="nav-icon fa fa-chart-bar"></i>
						<p>Dashboard TLHP BPK</p>
					</a>
				</li>
				<?php
				if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 35) {
					?>
					<li class="nav-item has-treeview menu-open mb-2">
						<a href="<?=site_url()?>dashboard/tlhp_apip" class="nav-link fs14 ffRoboto">
							<i class="nav-icon fa fa-chart-bar"></i>
							<p>Dashboard TLHP APIP</p>
						</a>
					</li>
					<li class="nav-item has-treeview menu-open mb-2">
						<a href="<?=site_url()?>dashboard/area_prioritas" class="nav-link fs14 ffRoboto <?php if ($menu_controller == 'area_prioritas') { echo 'active'; } ?>">
							<i class="nav-icon fa fa-chart-bar"></i>
							<p>Dashboard Prioritas</p>
						</a>
					</li>
					<li class="nav-item has-treeview menu-open mb-2">
						<a href="<?=site_url()?>dashboard/prestasi_kinerja" class="nav-link fs14 ffRoboto <?php if ($menu_controller == 'prestasi_kinerja') { echo 'active'; } ?>">
							<i class="nav-icon fa fa-chart-bar"></i>
							<p>Dashboard Prestasi Kinerja</p>
						</a>
					</li>
					<li class="nav-item has-treeview menu-open mb-2">
						<a href="<?=site_url()?>dashboard/manajemen_risiko" class="nav-link fs14 ffRoboto <?php if ($menu_controller == 'manajemen_risiko') { echo 'active'; } ?>">
							<i class="nav-icon fa fa-chart-bar"></i>
							<p>Dashboard MR</p>
						</a>
					</li>
					<li class="nav-item has-treeview menu-open mb-2">
						<a href="<?=site_url()?>dashboard/gis" class="nav-link fs14 ffRoboto <?php if ($menu_controller == 'gis') { echo 'active'; } ?>">
							<i class="nav-icon fa fa-chart-bar"></i>
							<p>Dashboard GIS</p>
						</a>
					</li>
					<?php
				}
				?>
			</ul>
		</nav>
		<!-- /.sidebar-menu -->
	</div>
	<!-- /.sidebar -->
</aside>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" id="element">
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-2" style="margin-bottom: 0 !important;">
				<div class="col-sm-6">
					<article class="breadcrumbs">
						<a href="<?=site_url().$menu_module?>">Dashboard</a> 
						<div class="breadcrumb_divider"></div> 
						<a class="current"><?=$toolbar_title?></a>
					</article>
				</div><!-- /.col -->
			</div><!-- /.row -->
		</div><!-- /.container-fluid -->
	</div>