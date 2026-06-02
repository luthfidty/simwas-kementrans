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
	.sidebar-dark-navy .nav-sidebar>.nav-item>.nav-link.active, .sidebar-light-navy .nav-sidebar>.nav-item>.nav-link.active {
		background-image: -webkit-linear-gradient(top,#001f3f,#000913);
		color: #fff;
	}
	[class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link.active, [class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link.active:hover {
		background-color: rgb(255 194 14 / 39%);
		color: #212529;
		font-weight: 800;
	}
	/* [class*=sidebar-light-] .nav-sidebar>.nav-item.menu-open>.nav-link, [class*=sidebar-light-] .nav-sidebar>.nav-item:hover>.nav-link {
    background-color: rgba(0,0,0,.1);
    color: yellow;
	} */
	/* .nav-sidebar .nav-item>.nav-link {
    border: 1px solid #ccc;
    color: white;
    background-image: linear-gradient(to right, #1a237e , #e8eaf6);
	} */
	<?php
	if ($this->uri->segment(1) == 'tlhp' || $this->uri->segment(1) == 'helpdesk')
	{
		?>
		[class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link.active, [class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link.active:hover {
			background-color: rgb(233 243 253) !important;
			color: #212529;
		}
		<?php
	}
	?>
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
<!-- Main Sidebar Container -->
<aside class="main-sidebar elevation-4 sidebar-light-dark" style="z-index: 999;">
	<!-- Brand Logo -->
	<a href="#" class="brand-link" style="line-height: 1.9;height: calc(3.5rem + 9px);">

			<img src="<?php echo base_url(); ?>uploads/logo-win.png" class="brand-image" style="margin-top: 0px;">

		<span class="brand-text font-weight-light" style="color: #000a16;font-weight: 800 !important;">WIN</span>
	</a>

	<!-- Sidebar -->
	<div class="sidebar">
		<!-- Sidebar user panel (optional) -->
		<div class="user-panel mt-3 pb-3 mb-3 d-flex" style="border-bottom: 1px solid #c5c5c5;">
			<div class="image">
				<img src="<?=$foto_user?>" class="img-circle" alt="User Image" style="width: 35px;height: 35px;object-fit: cover;">
			</div>
			<div class="info">
				<a href="#" class="d-block"><?=$current_user->display_name?></a>
			</div>
		</div>

		<!-- Sidebar Menu -->
		<nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="<?=site_url()?>win" class="nav-link">
            <i class="nav-icon fa fa-home"></i>
            <p>
              Beranda
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?=site_url()?>win/transaksi/website_kominfo" class="nav-link">
            <i class="nav-icon fa fa-globe"></i>
            <p>
              Website KEMENTRANS
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?=site_url()?>win/transaksi/website_itjen" class="nav-link">
            <i class="nav-icon fas fa-globe fs14"></i>
            <p>
              Website ITJEN
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?=site_url()?>win/transaksi/span_lapor" class="nav-link">
            <i class="nav-icon fa fa-rss fs14"></i>
            <p>
              SP4N LAPOR!
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?=site_url()?>win/transaksi/wbs" class="nav-link">
            <i class="nav-icon fa fa-bullhorn fs14"></i>
            <p>
              WBS
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?=site_url()?>win/transaksi/email" class="nav-link">
            <i class="nav-icon fa fa-envelope-o fs14"></i>
            <p>
              Surat Elektronik
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?=site_url()?>win/transaksi/tatap_muka" class="nav-link">
            <i class="nav-icon fa fa-users fs14"></i>
            <p>
              Tatap Muka
            </p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?=site_url()?>win/transaksi/lainnya" class="nav-link">
            <i class="nav-icon fa fa-th fs14"></i>
            <p>
              Pengaduan Lainnya
            </p>
          </a>
        </li>
			</ul>
			<br>
			<!-- <img src="https://previews.123rf.com/images/nendrawahyu/nendrawahyu2010/nendrawahyu201000016/157576171-vector-illustration-of-customer-complaint-service-suitable-for-design-elements-of-online-assistance-.jpg" style="width: 100%;"> -->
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
            <a href="<?=site_url().$menu_module?>">Beranda</a>
            <div class="breadcrumb_divider"></div>
            <a class="current"><?=$toolbar_title?></a>
          </article>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
	</div>
	<script type="text/javascript">
		$(document).ready(function () {
			$('.select2').select2();
		});
	</script>
