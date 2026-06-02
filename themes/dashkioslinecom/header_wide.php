<?php
$this->output->set_header('Last-Modified:'.gmdate('D, d M Y H:i:s').'GMT');
$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
$this->output->set_header('Cache-Control: post-check=0, pre-check=0',false);
$this->output->set_header('Pragma: no-cache');

Assets::add_css(
					array(
						'font-awesome.min.css',
						'hoe.css',
						'jChat.css',
						'easy-autocomplete.themes.min.css',
						'easy-autocomplete.min.css'
						)
				);

Assets::add_js(
					array(
						'1.11.2.jquery.min.js',
						'bootstrap.min.js',
						'hoe.js',
						'moment.js',
						'jquery.easy-autocomplete.min.js',
						'meio.js'
						)
				);
?>

<!doctype html>
<head>
    <meta charset="utf-8">
    <title><?php
        echo isset($page_title) ? "{$page_title} : " : '';
        e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom');
    ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?> </title>
	
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php e(isset($meta_description) ? $meta_description : ''); ?>">
    <meta name="author" content="<?php e(isset($meta_author) ? $meta_author : ''); ?>">
    <?php echo Assets::js(); ?>
	<?php echo Assets::js('datepicker/datepicker.js'); ?>
    <?php echo Assets::css(); ?>
	<?php echo Assets::css('datepicker/datepicker.css'); ?>
	<link href="http://fonts.googleapis.com/css?family=Lato:100italic,100,300italic,300,400italic,400,700italic,700,900italic,900" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="<?php echo base_url(); ?>favicon.ico">
	<style type="text/css">
		.tanggal-picker { position: relative; }
		.tanggal-picker i {
			position: absolute; bottom: 10px; right: 24px; top: auto; cursor: pointer;
		}
	</style>
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.13/b-1.2.4/b-flash-1.2.4/b-html5-1.2.4/datatables.min.css"/>

	<script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.13/b-1.2.4/b-flash-1.2.4/b-html5-1.2.4/datatables.min.js"></script>

	<!-- SELECT2 -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/3.5.0/select2.css" rel="stylesheet" />
	<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/3.5.0/select2.js"></script>

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.css" />
</head>
<?php
	$type = "vertical-compact";
?>

<body hoe-navigation-type="<?=$type?>" theme-layout="wide-layout" theme-bg="bg1">
    <div id="hoeapp-wrapper" class="hoe-hide-lpanel" hoe-device-type="desktop">
        <header id="hoe-header" hoe-lpanel-effect="push" hoe-color-type="logo-bg5" style="min-height:50px;max-height:50px;background-color:#9c0001 !important;">
        <a href="<?=site_url()?>"><img src="<?= base_url('uploads/logo-kementrans.png') ?>" style="height:30px;margin-left:10px;margin-top:10px"></a>
		</header>
        <header id="hoe-header" hoe-lpanel-effect="push" hoe-color-type="logo-bg7">
            <div class="subnavbar">
                <div class="subnavbar-inner">
                    <div class="container">
                        <ul class="mainnav">
							<?php if (!empty($current_user)) : ?>
								<li <?php echo check_segment(1,''); ?>><a href="<?php echo site_url(); ?><?=$this->session->userdata('login_destination')?>"><i class="fa fa-home"></i><span>home</span> </a></li>
							<?php endif; ?>
							<?php 
							$module_menu   = modules::run('navigation/menu_module');
							foreach ($module_menu as $menu) :
							?>      
							<li <?php echo check_segment(1,strtolower($menu->name)); ?>><a href="<?php echo site_url(); ?><?php echo strtolower($menu->name); ?>"><i class="<?php echo strtolower($menu->icon); ?>"></i><span><?php echo strtolower($menu->name); ?></span> </a></li>
							<?php endforeach; ?>
							<li>&nbsp;</li>                        
						</ul>
                    </div>
                </div>
            </div>
            <div class="hoe-left-header">
                <a href="#"><i class="fa fa-graduation-cap"></i> <span>Navigation Menu</span></a>
                <span class="hoe-sidebar-toggle"><a href="#"></a></span>
            </div>
            <div class="hoe-right-header" hoe-position-type="relative">
                <ul class="left-navbar">
                    <span class="hoe-sidebar-toggle"><a href="#"></a></span>
					<li>
                       &nbsp;
                    </li>
                </ul>
				<?php if (!empty($current_user)) : ?>
                <ul class="right-navbar">
                    <li class="dropdown hoe-rheader-submenu hoe-header-profile">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <span><strong><?=$current_user->display_name?></strong> <i class=" fa fa-angle-down"></i></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="<?php echo site_url('users/profile'); ?>"><i class="fa fa-user"></i>My Profile</a>
                            </li>
                            <li><a href="<?php echo site_url('logout'); ?>"><i class="fa fa-power-off"></i>Logout</a>
                            </li>
                        </ul>
                    </li>
                </ul>
				<?php endif; ?>
            </div>
        </header>
        <div id="hoeapp-container" hoe-color-type="lpanel-bg2" hoe-lpanel-effect="push">
            <section id="main-content">