<?php
$this->db->select("a.*, b.nama as nama_satker, b.referensi_id, c.nama as nama_referensi", false);
$this->db->from("z_manajemen_auditor a");
$this->db->join("z_manajemen_auditee b", "a.auditee_id = b.id AND b.deleted = 0", "LEFT");
$this->db->join("z_manajemen_auditee c", "b.referensi_id = c.id AND c.deleted = 0", "LEFT");
$this->db->where("a.users_id", $this->auth->user_id());
$users = $this->db->get()->row();
if (empty($users) || $users->foto == '0' || $users->foto == '') {
    $foto_user = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
} else {
    $foto_user = $users->foto;
}

// Ambil display_name user yang sedang login
$display_name = '';
if (!empty($current_user) && !empty($current_user->display_name)) {
    $display_name = $current_user->display_name;
} else {
    $user_row = $this->db->select('display_name, username')->get_where('users', ['id' => $this->auth->user_id()])->row();
    if ($user_row) {
        $display_name = !empty($user_row->display_name) ? $user_row->display_name : $user_row->username;
    }
}
if (empty($display_name)) {
    $display_name = $this->session->userdata('auth_custom') ?: ($this->session->userdata('identity') ?: 'Pengguna');
}

$menu_kat         = modules::run('navigation/menu_kategori');
$menu_module      = $this->uri->segment(1);
$menu_controller  = $this->uri->segment(2);
$menu_function    = $this->uri->segment(3);
$menu_content     = $this->uri->segment(4);
?>
<!doctype html>

<html
  lang="en"
  class="light-style layout-navbar-fixed layout-menu-fixed layout-wide"
  dir="ltr"
  data-theme="theme-bordered"
  data-assets-path="<?=base_url()?>assets/materialize/"
  data-template="vertical-menu-template">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title><?php
	echo isset($page_title) ? "{$page_title} : " : '';
	e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom');
?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo base_url(); ?>uploads/logo-kementrans.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&ampdisplay=swap"
      rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/fonts/materialdesignicons.css" />
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/fonts/flag-icons.css" />

    <!-- Menu waves for no-customizer fix -->
    <!-- <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/node-waves/node-waves.css" /> -->

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/flatpickr/flatpickr.css" />
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css" />
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/select2/select2.css" />
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/dropzone/dropzone.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/css/pages/page-profile.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/placeholder-loading/0.7.0/placeholder-loading.min.css">
    <link rel="stylesheet" type="text/css" href="<?=base_url()?>assets/simwas-assets/dist/css/custom.css">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
    <!-- Font Awesome 5 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons (wajib agar ikon modul seperti Parameter / e-WAI tampil) -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Font Awesome 4.7 -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/toastr/toastr.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/orgchart/jquery.orgchart.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/toastr/toastr.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/animate-css/animate.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/flatpickr/flatpickr.css" />
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/css/pages/front-page.css" />
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/css/pages/front-page-landing.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery-ui/jquery-ui.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.1.2/css/fixedHeader.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.2.2/css/buttons.bootstrap.min.css">

    <!-- Helpers -->
    <script src="<?=base_url()?>assets/materialize/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <!-- <script src="<?=base_url()?>assets/materialize/vendor/js/template-customizer.js"></script> -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?=base_url()?>assets/materialize/js/config.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/jquery/jquery.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/series-label.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script src="https://code.highcharts.com/highcharts-3d.js"></script>

    <style>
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
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }
        .menu-vertical .menu-item .menu-link {
            font-size: 15px;
            letter-spacing: 0.15px;
        }
        .menu-vertical .menu-inner .menu-item {
            margin: 0;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .btn-group > .btn:not(:last-child):not(.dropdown-toggle),
        .btn-group > .btn.dropdown-toggle-split:first-child,
        .btn-group > .btn-group:not(:last-child) > .btn {
            box-shadow: none !important;
            border: 1px solid #f2f2f3 !important;
        }
        .btn-group > :not(.btn-check:first-child) + .btn,
        .btn-group > .btn-group:not(:first-child) {
            box-shadow: none !important;
            border: 1px solid #f2f2f3 !important;
        }
        .mix-color-1 {
            color: #5c73cb !important;
        }
        .float-right {
            float: right !important;
        }

        /* ========================================================= */
        /* 1. HEADER / NAVBAR SERAGAM SIMWAS & ANTI-NABRAK SIDEBAR   */
        /* ========================================================= */
        #layout-navbar.layout-navbar {
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            left: 0 !important;
            z-index: 1050 !important;
            background-color: #ffffff !important;
            width: auto !important;
            max-width: none !important;
            height: 65px !important;
            min-height: 65px !important;
            margin: 0 !important;
            padding: 0 1.25rem !important;
            border-radius: 0 !important;
            border-bottom: 1px solid #dee2e6 !important;
            box-shadow: none !important;
            transition: left 0.25s ease-in-out !important;
        }

        #layout-navbar .navbar-nav-right {
            flex: 1 1 auto !important;
            width: auto !important;
            min-width: 0 !important;
        }
        #layout-navbar .simwas-hamburger-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 38px;
            height: 38px;
            padding: 0 !important;
            border-radius: 6px;
            color: #1f2d3d !important;
            transition: background-color 0.18s ease, color 0.18s ease;
        }
        #layout-navbar .simwas-hamburger-btn:hover {
            background-color: #f1f5f9;
            color: #000000 !important;
        }

        /* Geser navbar mengikuti lebar sidebar di desktop (terbuka / collapse / hover) */
        @media (min-width: 1200px) {
            #layout-navbar.layout-navbar {
            left: 16.25rem !important; /* 260px saat sidebar terbuka atau di-hover */
            }
            html.layout-menu-collapsed:not(.layout-menu-hover) #layout-navbar.layout-navbar {
            left: 5.25rem !important; /* 84px saat sidebar mini/collapsed */
            }
        }

        #layout-navbar .nav-header-title {
            line-height: 1.25;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        #layout-navbar .nav-header-title .fw800 {
            font-weight: 800;
            font-size: 15.5px;
            color: #1f2d3d;
        }
        #layout-navbar .nav-header-title .fw200 {
            font-weight: 400;
            font-size: 13px;
            color: #6c757d;
        }

        /* Menu ikon kanan: vertikal (ikon atas, teks bawah) seperti SIMWAS & MONEVA */
        #layout-navbar .simwas-icon-menu {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            padding: 4px 12px !important;
            line-height: 1.2 !important;
            color: <?= $this->settings_lib->item('header.iconColor') ?: '#111827' ?> !important;
            font-weight: 800 !important;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
            text-decoration: none !important;
            transition: color 0.18s ease !important;
        }
        #layout-navbar .simwas-icon-menu i {
            display: block !important;
            font-size: 16px !important;
            line-height: 18px !important;
            height: 18px !important;
            margin: 0 0 3px 0 !important;
        }
        #layout-navbar .simwas-icon-menu .header_menu_caption {
            font-size: 12.5px !important;
            white-space: nowrap !important;
        }
        #layout-navbar .nav-item.active > .simwas-icon-menu,
        #layout-navbar .simwas-icon-menu.active,
        #layout-navbar .simwas-icon-menu:hover {
            color: <?= $this->settings_lib->item('header.iconActiveColor') ?: '#f5a40c' ?> !important;
        }
        #layout-navbar .simwas-icon-menu.menu-home,
        #layout-navbar .simwas-icon-menu.menu-home:hover {
            color: #ff4d48 !important;
        }

        /* ========================================================= */
        /* 2. SIDEBAR SERAGAM SIMWAS (#323d90 / #131d6a / #ffd967)   */
        /* ========================================================= */
        #layout-menu, .layout-menu, .bg-menu-theme {
            background-color: #323d90 !important;
            color: #ffffff !important;
            box-shadow: 2px 0 14px rgba(0, 0, 0, 0.2) !important;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
        }

        /* Brand logo sejajar tingginya (65px) dengan garis bawah navbar */
        #layout-menu .app-brand, .bg-menu-theme .app-brand {
            height: 65px !important;
            min-height: 65px !important;
            padding: 0 12px 0 14px !important;
            background-color: #323d90 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.18) !important;
        }
        #layout-menu .app-brand .brand-image {
            width: 36px !important;
            height: 36px !important;
            object-fit: cover !important;
            border-radius: 50% !important;
            background: #ffffff;
            padding: 2px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
        }
        #layout-menu .simwas-brand-text {
            display: flex !important;
            flex-direction: column !important;
            justify-content: center;
            line-height: 1.15 !important;
            min-width: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
        }
        #layout-menu .simwas-brand-title {
            font-size: 14.5px !important;
            font-weight: 800 !important;
            letter-spacing: 0.4px;
            color: #ffffff !important;
            white-space: nowrap;
        }
        #layout-menu .simwas-brand-subtitle {
            font-size: 10.5px !important;
            font-weight: 700 !important;
            letter-spacing: 1px;
            color: #ffd967 !important;
            text-transform: uppercase;
            white-space: nowrap;
            margin-top: 2px;
        }
        #layout-menu .layout-menu-toggle i,
        #layout-menu .layout-menu-toggle svg {
            color: rgba(255, 255, 255, 0.85) !important;
        }
        #layout-menu .layout-menu-toggle:hover svg {
            color: #ffd967 !important;
        }

        /* Sembunyikan teks brand saat sidebar mini/collapsed */
        html.layout-menu-collapsed:not(.layout-menu-hover) #layout-menu .simwas-brand-text {
            display: none !important;
        }

        /* Gradasi bayangan di bawah brand */
        #layout-menu .menu-inner-shadow, .bg-menu-theme .menu-inner-shadow {
            background: linear-gradient(to bottom, rgba(19, 29, 106, 0.85), rgba(50, 61, 144, 0)) !important;
        }

        /* Padding & spacing menu inner */
        #layout-menu .menu-inner {
            padding: 10px 10px 40px 10px !important;
        }
        #layout-menu .menu-inner > .menu-item {
            margin: 0 0 6px 0 !important;
            width: 100% !important;
        }

        /* Teks & ikon menu default putih */
        #layout-menu .menu-link,
        #layout-menu .menu-link i,
        #layout-menu .menu-link div,
        #layout-menu .menu-header {
            color: rgba(255, 255, 255, 0.93) !important;
        }
        #layout-menu .menu-link,
        #layout-menu .menu-link div,
        #layout-menu .menu-header {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
            letter-spacing: normal !important;
        }
        #layout-menu .simwas-signout-btn i.fas {
            font-family: "Font Awesome 5 Free" !important;
            font-weight: 900 !important;
            font-size: 14px !important;
        }

        /* Parent Menu (Grup) — selalu berbentuk kotak biru tua seperti sidebar_simwas.php */
        #layout-menu .menu-inner > .menu-item > .menu-link.menu-toggle {
            margin: 0 !important;
            padding: 9px 12px !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            background-color: rgba(19, 29, 106, 0.65) !important;
            color: #ffffff !important;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.14) !important;
            transition: background-color 0.2s ease, box-shadow 0.2s ease !important;
        }
        #layout-menu .menu-inner > .menu-item.open > .menu-link.menu-toggle,
        #layout-menu .menu-inner > .menu-item.active > .menu-link.menu-toggle,
        #layout-menu .menu-inner > .menu-item > .menu-link.menu-toggle:hover {
            background-color: #131d6a !important;
            color: #ffffff !important;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.26) !important;
        }
        #layout-menu .menu-inner > .menu-item > .menu-link:not(.menu-toggle):not(.simwas-signout-btn) {
            margin: 0 !important;
            padding: 9px 12px !important;
            font-size: 13.5px !important;
            border-radius: 8px !important;
        }
        #layout-menu .menu-inner > .menu-item > .menu-link:not(.menu-toggle):not(.simwas-signout-btn):hover {
            background-color: rgba(255, 255, 255, 0.14) !important;
            transform: translateX(2px);
        }

        /* Container Sub-menu dengan garis hierarki kiri & ikon >> */
        #layout-menu .menu-sub {
            margin: 4px 0 !important;
            padding: 0 0 0 10px !important;
        }
        #layout-menu .menu-sub > .menu-item {
            margin: 0 0 2px 0 !important;
        }
        #layout-menu .menu-sub > .menu-item > .menu-link {
            margin: 0 !important;
            padding: 7.5px 10px 7.5px 12px !important;
            font-size: 13px !important;
            border-left: 2px solid rgba(255, 255, 255, 0.18) !important;
            border-radius: 0 7px 7px 0 !important;
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.18s ease, border-color 0.2s ease !important;
        }
        #layout-menu .menu-sub > .menu-item > .menu-link::before {
            position: static !important;
            left: auto !important;
            top: auto !important;
            width: auto !important;
            height: auto !important;
            background: transparent !important;
            border: none !important;
            border-radius: 0 !important;
            transform: none !important;
            display: inline-block !important;
            font-family: "Font Awesome 5 Free" !important;
            font-weight: 900 !important;
            content: "\f101" !important;
            font-size: 11px !important;
            margin-right: 8px !important;
            color: inherit !important;
        }
        #layout-menu .menu-sub > .menu-item:not(.active) > .menu-link:hover {
            background-color: rgba(255, 255, 255, 0.14) !important;
            border-left-color: #ffd967 !important;
            color: #ffffff !important;
            transform: translateX(3px);
        }

        /* Sub-menu & menu tunggal aktif (Kuning Emas #ffd967 + Teks Hitam) */
        #layout-menu .menu-item.active:not(.open) > .menu-link:not(.menu-toggle):not(.simwas-signout-btn),
        #layout-menu .menu-sub > .menu-item.active > .menu-link {
            background: #ffd967 !important;
            color: #000000 !important;
            font-weight: 700 !important;
            border-left: 3px solid #f59e0b !important;
            border-radius: 7px !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.22) !important;
            transform: none !important;
        }
        #layout-menu .menu-item.active:not(.open) > .menu-link:not(.menu-toggle):not(.simwas-signout-btn) i,
        #layout-menu .menu-item.active:not(.open) > .menu-link:not(.menu-toggle):not(.simwas-signout-btn) div,
        #layout-menu .menu-sub > .menu-item.active > .menu-link i,
        #layout-menu .menu-sub > .menu-item.active > .menu-link div {
            color: #000000 !important;
        }

        /* Mode mini/collapsed: logo & ikon 100% rata tengah */
        html.layout-menu-collapsed:not(.layout-menu-hover) #layout-menu .app-brand {
            justify-content: center !important;
            padding: 0 !important;
        }
        html.layout-menu-collapsed:not(.layout-menu-hover) #layout-menu .app-brand .layout-menu-toggle {
            display: none !important;
        }
        html.layout-menu-collapsed:not(.layout-menu-hover) #layout-menu .menu-inner > .menu-item > .menu-link {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0 !important;
            padding: 10px 0 !important;
        }
        html.layout-menu-collapsed:not(.layout-menu-hover) #layout-menu .menu-inner > .menu-item > .menu-link > div,
        html.layout-menu-collapsed:not(.layout-menu-hover) #layout-menu .menu-inner > .menu-item > .menu-link.menu-toggle::after,
        html.layout-menu-collapsed:not(.layout-menu-hover) #layout-menu .menu-sub {
            display: none !important;
        }
        html.layout-menu-collapsed:not(.layout-menu-hover) #layout-menu .menu-inner > .menu-item > .menu-link .menu-icon {
            margin: 0 !important;
            width: auto !important;
        }

        /* Tombol Sign Out (seragam dengan sidebar_simwas.php) */
        #layout-menu .simwas-signout-item {
            margin-top: 18px !important;
            padding-top: 14px !important;
            border-top: 1px solid rgba(255, 255, 255, 0.14) !important;
        }
        #layout-menu .simwas-signout-btn {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px;
            margin: 0 !important;
            padding: 9px 12px !important;
            border-radius: 8px !important;
            background-color: #ff4d49 !important;
            color: #ffffff !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            box-shadow: 0 2px 6px rgba(255, 77, 73, 0.35) !important;
            transition: background-color 0.2s ease, transform 0.18s ease, box-shadow 0.2s ease !important;
        }
        #layout-menu .simwas-signout-btn:hover {
            background-color: #e63935 !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(255, 77, 73, 0.45) !important;
        }
        #layout-menu .simwas-signout-btn i,
        #layout-menu .simwas-signout-btn div {
            color: #ffffff !important;
            margin: 0 !important;
        }
        #layout-menu .menu-item.active:not(.open) > .menu-link:not(.menu-toggle):not(.bg-danger) div,
        #layout-menu .menu-sub > .menu-item.active > .menu-link i,
        #layout-menu .menu-sub > .menu-item.active > .menu-link div {
            color: #000000 !important;
        }
        /* ========================================================= */
        /* 3. POP-UP USER ACCOUNT SERAGAM SIMWAS & MONEVA            */
        /* ========================================================= */
        #layout-navbar .dropdown-user .dropdown-menu.simwas-user-dropdown {
            width: 280px !important;
            min-width: 280px !important;
            padding: 0 !important;
            margin-top: 10px !important;
            background-color: #ffffff !important;
            border: 1px solid rgba(0, 0, 0, 0.14) !important;
            border-radius: 3px !important;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.14) !important;
            overflow: hidden !important;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
        }
        .simwas-user-header {
            background-color: #ffffff;
            padding: 20px 16px 18px;
            text-align: center;
        }
        .simwas-user-avatar-lg {
            width: 90px;
            height: 90px;
            border-radius: 9999px;
            object-fit: cover;
            margin: 0 auto;
            display: block;
        }
        .simwas-user-role {
            margin-top: 12px;
            font-size: 17px;
            font-weight: 500;
            color: #212529;
            line-height: 1.3;
        }
        .simwas-user-sub {
            margin-top: 3px;
            font-size: 12.5px;
            font-weight: 400;
            color: #6c757d;
        }
        .simwas-user-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #f8f9fa;
            border-top: 1px solid #eeeeee;
            padding: 10px 12px;
        }
        .simwas-btn-flat {
            display: inline-block;
            padding: 6px 14px;
            font-size: 13.5px;
            font-weight: 400;
            color: #555555 !important;
            background-color: #f8f9fa;
            border: 1px solid #dcdcdc;
            border-radius: 2px;
            text-decoration: none !important;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }
        .simwas-btn-flat:hover {
            background-color: #e9ecef;
            color: #212529 !important;
            border-color: #c8c8c8;
        }
        /* ========================================================= */
  /* 4. RESPONSIF MOBILE & BOTTOM NAVBAR (e-WAI)               */
  /* ========================================================= */
  .simwas-bottom-nav {
    display: none;
  }

  @media (max-width: 575.98px) {
    #layout-navbar.layout-navbar {
      height: auto !important;
      min-height: 56px !important;
      padding: 6px 10px !important;
    }
    #layout-navbar .nav-header-title {
      line-height: 1.2 !important;
    }
    #layout-navbar .nav-header-title .fw800 {
      font-size: 12.5px !important;
    }
    #layout-navbar .nav-header-title .fw200 {
      font-size: 10.5px !important;
    }
    .layout-navbar-fixed .layout-page {
      padding-top: 66px !important;
    }
    .content-wrapper {
      padding-bottom: 74px !important;
    }
    .content-footer {
      display: none !important;
    }

    .simwas-bottom-nav {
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
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }
    .simwas-bottom-nav-item {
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
    }
    .simwas-bottom-nav-item i {
      font-size: 17px;
      line-height: 1;
      margin-bottom: 4px;
    }
    .simwas-bottom-nav-item span {
      font-size: 10.5px;
      font-weight: 600;
      line-height: 1.1;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 100%;
    }
    .simwas-bottom-nav-item.active {
      color: #323d90 !important;
    }
    .simwas-bottom-nav-item.active::before {
      content: "";
      position: absolute;
      top: 0;
      left: 18%;
      right: 18%;
      height: 3px;
      background-color: #323d90;
      border-radius: 0 0 3px 3px;
    }
  }

  /* ========================================================= */
  /* 5. FIX HEADER TABEL DATATABLES / FIXEDHEADER DI MOBILE    */
  /* ========================================================= */
  @media (max-width: 991.98px) {
    /* Matikan header tabel mengambang di mobile agar tidak meleset saat scroll horizontal */
    table.fixedHeader-floating,
    table.fixedHeader-locked {
      display: none !important;
    }

    /* Pastikan pembungkus tabel bisa di-scroll mulus ke kiri-kanan */
    .card-datatable,
    .table-responsive,
    .dataTables_wrapper {
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch;
    }

    /* Jika halaman memakai class .fixedHeader sticky custom, matikan posisi sticky-nya di mobile */
    .fixedHeader,
    table thead.fixedHeader,
    table thead tr.fixedHeader th {
      position: static !important;
      top: auto !important;
      z-index: auto !important;
    }

    /* Cegah judul kolom tabel terpotong aneh di HP */
    .table thead th,
    table.dataTable thead th {
      white-space: nowrap !important;
      vertical-align: middle !important;
    }
  }
        </style>
  </head>
  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="<?= site_url($this->uri->segment(1)) ?>" class="app-brand-link">
                <span class="app-brand-logo demo">
                    <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image" alt="Logo">
                </span>
                <span class="app-brand-text demo menu-text simwas-brand-text ms-2">
                    <span class="simwas-brand-title">SIMWAS</span>
                    <span class="simwas-brand-subtitle">
                        <?php if ($this->uri->segment(1) == 'pepka') {
                            echo 'RENVAL';
                        } elseif ($this->uri->segment(1) == 'tlhp' || $this->uri->segment(1) == '') {
                            echo 'TLRHP';
                        } else {
                            echo strtoupper(str_replace('_', ' ', (string) $this->uri->segment(1)));
                        } ?>
                    </span>
                </span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M11.4854 4.88844C11.0081 4.41121 10.2344 4.41121 9.75715 4.88844L4.51028 10.1353C4.03297 10.6126 4.03297 11.3865 4.51028 11.8638L9.75715 17.1107C10.2344 17.5879 11.0081 17.5879 11.4854 17.1107C11.9626 16.6334 11.9626 15.8597 11.4854 15.3824L7.96672 11.8638C7.48942 11.3865 7.48942 10.6126 7.96672 10.1353L11.4854 6.61667C11.9626 6.13943 11.9626 5.36568 11.4854 4.88844Z"
                  fill="currentColor"
                  fill-opacity="0.6" />
                <path
                  d="M15.8683 4.88844L10.6214 10.1353C10.1441 10.6126 10.1441 11.3865 10.6214 11.8638L15.8683 17.1107C16.3455 17.5879 17.1192 17.5879 17.5965 17.1107C18.0737 16.6334 18.0737 15.8597 17.5965 15.3824L14.0778 11.8638C13.6005 11.3865 13.6005 10.6126 14.0778 10.1353L17.5965 6.61667C18.0737 6.13943 18.0737 5.36568 17.5965 4.88844C17.1192 4.41121 16.3455 4.41121 15.8683 4.88844Z"
                  fill="currentColor"
                  fill-opacity="0.38" />
              </svg>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

            <?php if(is_array($menu_kat) && !empty($menu_kat)):?>
                <ul class="menu-inner py-1">
                  <?php
                  if ($this->uri->segment(1) == 'ewai') {
                    ?>
                    <!-- <li class="menu-item">
                        <a href="<?=site_url()?>ewai/ewai/index2" class="menu-link">
                            <i class="menu-icon tf-icons mdi mdi-view-dashboard"></i>
                            <div>Dashboard</div>
                        </a>
                    </li>
                    <li class="menu-header fw-medium">
                      <span class="menu-header-text" title="Dashboard">Dashboard</span>
                    </li> -->
                    <!-- <li class="menu-item active open">
                      <a href="javascript:void(0);" class="menu-link menu-toggle">
                          <i class="menu-icon mdi mdi-sitemap"></i>
                          <div title="Struktur Organisasi">Struktur Organisasi</div>
                      </a>
                      <ul class="menu-sub">
                          <li class="menu-item">
                              <a href="<?=site_url()?>ewai/sotk/struktur_organisasi" class="menu-link">
                                  <div title="SOTK">SOTK</div>
                              </a>
                          </li>
                          <li class="menu-item">
                              <a href="<?=site_url()?>ewai/sotk/statistik_pegawai" class="menu-link">
                                  <div title="Statistik Pegawai">Statistik Pegawai</div>
                              </a>
                          </li>
                          <li class="menu-item">
                              <a href="<?=site_url()?>ewai/sotk/peta_jabatan" class="menu-link">
                                  <div title="Peta Jabatan">Peta Jabatan</div>
                              </a>
                          </li>
                      </ul>
                    </li> -->
                    <!-- <li class="menu-item active open">
                      <a href="javascript:void(0);" class="menu-link menu-toggle">
                          <i class="menu-icon mdi mdi-database"></i>
                          <div title="Pengembangan Karier">Pengembangan Karier</div>
                      </a>
                      <ul class="menu-sub">
                          <li class="menu-item">
                              <a href="<?=site_url()?>ewai/bangkar/monitoring_angka_kredit" class="menu-link">
                                  <div title="Monitoring Angka Kredit">Monitoring Angka Kredit</div>
                              </a>
                          </li>
                      </ul>
                    </li> -->
                    <!-- <li class="menu-item active open">
                      <a href="javascript:void(0);" class="menu-link menu-toggle">
                          <i class="menu-icon mdi mdi-finance"></i>
                          <div title="Pengembangan Kompetensi">Pengembangan Kompetensi</div>
                      </a>
                      <ul class="menu-sub">
                          <li class="menu-item">
                              <a href="<?=site_url()?>ewai/bangkom/penilaian_kompetensi" class="menu-link">
                                  <div title="Penilaian Kompetensi">Penilaian Kompetensi</div>
                              </a>
                          </li>
                          <li class="menu-item">
                              <a href="<?=site_url()?>ewai/bangkom/riwayat_kompetensi" class="menu-link">
                                  <div title="Riwayat Pengembangan Kompetensi">Riwayat Pengembangan Kompetensi</div>
                              </a>
                          </li>
                          <li class="menu-item">
                              <a href="<?=site_url()?>ewai/bangkom/statistik_diklat" class="menu-link">
                                  <div title="Statistik Diklat">Statistik Diklat</div>
                              </a>
                          </li>
                      </ul>
                    </li> -->
                    <!-- <li class="menu-header fw-medium">
                      <span class="menu-header-text" title="Master">Master</span>
                    </li> -->
                    <?php
                  }
                  ?>
                    <?php 
                    // Ambil segment URL
                    $segment = $this->uri->segment(2);
                    $segment_sub = $this->uri->segment(3);

                    foreach ($menu_kat as $kat) :
                        // 1. Logika Penentuan Class Active & Open
                        // Hanya berikan class jika segment URL cocok dengan nama kategori menu
                        if ($segment == strtolower($kat['name'])) {
                            // Kita gabungkan classnya: 'active' untuk warna, 'open' untuk melar
                            $active = 'active open menu-open'; 
                        } else {
                            $active = '';
                        }

                        // 2. Logika Visibility berdasarkan Role (Role 19)
                        // Kita simpan ke variabel $show agar lebih rapi
                        $show = true;
                        if ($this->auth->role_id() == 19) {
                            if ($kat['caption'] == 'Laporan TLHP Internal' || $kat['caption'] == 'Laporan TLHP Eksternal') {
                                $show = false;
                            }
                        }
                        // 3. Logika Khusus Role 20 (Biasanya Auditor/User Biasa)
                        if ($this->auth->role_id() == 20 && $kat['caption'] == 'Dashboard') {
                            $show = false; // Sembunyikan jika memang tidak perlu
                        }
                        // 4. Khusus modul e-WAI: hanya tampilkan menu Dashboard dan Master
                        if (strtolower((string) $this->uri->segment(1)) == 'ewai') {
                            $allowed_ewai_menus = array('dashboard', 'master');
                            if (!in_array(strtolower(trim($kat['caption'])), $allowed_ewai_menus, true)) {
                                $show = false;
                            }
                        }
                        // Render HTML jika $show bernilai true
                        if ($show === true) :
                            // Tentukan ikon default jika di database kosong / bukan format mdi-*
                            $kat_caption_lower = strtolower(trim($kat['caption']));
                            $kat_icon = trim((string) (isset($kat['icon']) ? $kat['icon'] : ''));

                            if ($kat_caption_lower == 'dashboard') {
                                $kat_icon = 'mdi-view-dashboard-outline';
                            } elseif ($kat_caption_lower == 'master') {
                                $kat_icon = 'mdi-database-cog-outline';
                            } elseif ($kat_icon == '' || strpos($kat_icon, 'mdi-') !== 0) {
                                $kat_icon = 'mdi-folder-outline';
                            }
                ?>
                        <li class="menu-item <?=$active?>">
                            <a href="javascript:void(0);" class="menu-link menu-toggle" title="<?php echo htmlspecialchars($kat['caption']); ?>">
                                <i class="menu-icon tf-icons mdi <?=$kat_icon?>"></i>
                                <div data-i18n="<?php echo $kat['caption']; ?>"><?php echo $kat['caption']; ?></div>
                            </a>
                            <ul class="menu-sub">
                                <?php
                                // ==============================================================
                                // INJECT MENU MANUAL: INPUT DIKLAT BARU
                                // ==============================================================
                                if ($kat['caption'] == 'Pengembangan Kompetensi') {
                                    
                                    // Masukkan ID Role Administrator dan Kepegawaian di sini
                                    // (Misal: 1 = Admin, 4 = Kepegawaian, silakan sesuaikan dengan tabel 'roles' di database)
                                    $allowed_roles = array(1, 4, 6); 
                                    
                                    if (in_array($this->auth->role_id(), $allowed_roles)) {
                                        $active_manual = ($this->uri->segment(3) == 'form_diklat') ? 'active' : '';
                                        ?>
                                        <li class="menu-item <?=$active_manual?>">
                                            <a href="<?=site_url('ewai/bangkom/form_diklat')?>" class="menu-link">
                                                <div data-i18n="Input Diklat Baru">Input Diklat Baru</div>
                                            </a>
                                        </li>
                                        <?php
                                    }
                                }
                                // ==============================================================
                                ?>

                                <?php 
                                foreach ($kat['submenu'] as $sub) : 
                                    // Cek apakah submenu ini yang sedang aktif
                                    $active_sub = '';
                                    if ($segment_sub == strtolower($sub['name_sub']) && $segment == strtolower($kat['name'])) {
                                        $active_sub = 'active';
                                    }

                                    // Pisahkan caption jika mengandung titik
                                    $exCaption = explode('.', $sub['caption']);
                                    $strCaption = isset($exCaption[1]) ? trim($exCaption[1]) : trim($exCaption[0]);
                                    $prefixCaption = isset($exCaption[1]) ? $exCaption[0] : '';
                                    
                                    // =========================================================
                                    // 1. KUNCI MENU "STATISTIK DIKLAT" KESELURUHAN
                                    // =========================================================
                                    $tampilkan_menu = true;
                                    if ($strCaption == 'Statistik Diklat') {
                                        $allowed_roles = array(1, 4, 6, 22); // Hanya Admin & Kepegawaian
                                        if (!in_array($this->auth->role_id(), $allowed_roles)) {
                                            $tampilkan_menu = false; // Sembunyikan untuk user biasa
                                        }
                                    }

                                    if ($tampilkan_menu):
                                ?>
                                    <li class="menu-item <?=$active_sub?>">
                                        <a href="<?=$sub['uri']?>" class="menu-link">
                                            <div data-i18n="<?=$prefixCaption?> <?=$strCaption?>">
                                                <?=$prefixCaption?> <?=$strCaption?>
                                            </div>
                                        </a>
                                    </li>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>

                                <?php
                                // =========================================================
                                // 2. INJECT MENU "STATISTIK DIKLAT SAYA" UNTUK SEMUA ORANG
                                // =========================================================
                                if ($kat['caption'] == 'Pengembangan Kompetensi') {
                                    $active_saya = ($this->uri->segment(3) == 'statistik_diklat_saya') ? 'active' : '';
                                    ?>
                                    <li class="menu-item <?=$active_saya?>">
                                        <a href="<?=site_url('ewai/bangkom/statistik_diklat_saya')?>" class="menu-link">
                                            <div data-i18n="Statistik Diklat Saya">Statistik Diklat Saya</div>
                                        </a>
                                    </li>
                                    <?php
                                }
                                // =========================================================
                                ?>
                            </ul>
                        </li>
                <?php 
                        endif; // End if $show
                    endforeach; 
                ?>
                    <li class="menu-item simwas-signout-item">
                        <a href="<?php echo site_url('logout'); ?>" class="menu-link simwas-signout-btn" title="Sign Out">
                            <i class="menu-icon tf-icons fas fa-sign-out-alt"></i>
                            <div>Sign Out</div>
                        </a>
                    </li>
                </ul>
		    <?php endif;?>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
          <nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
                <div class="layout-menu-toggle navbar-nav d-flex align-items-center flex-shrink-0 me-2">
                    <a class="nav-item nav-link simwas-hamburger-btn" href="javascript:void(0)" title="Toggle Sidebar" aria-label="Toggle Sidebar">
                        <i class="mdi mdi-menu mdi-24px"></i>
                    </a>
                </div>

              <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                  <!-- Judul Header -->
                  <div class="navbar-nav align-items-center">
                      <div class="nav-item nav-header-title mb-0">
                            <span class="fw800">Sistem Informasi Manajemen Pengawasan</span>
                          <br>
                          <span class="fw200">Kementerian Transmigrasi Republik Indonesia</span>
                      </div>
                  </div>
                  <!-- /Judul Header -->

                  <ul class="navbar-nav flex-row align-items-center ms-auto">
                      <!-- Switch Satker untuk Role 11 & 12 -->
                      <?php if (($this->auth->role_id() == 11 || $this->auth->role_id() == 12) && !empty($users) && $users->nama_satker != '') { ?>
                          <li class="nav-item me-2">
                              <div class="btn-group">
                                  <button type="button" class="btn btn-outline-secondary btn-sm bg-white text-dark">
                                      <i class="fas fa-bank me-1"></i><?= $users->nama_satker ?>
                                  </button>
                                  <?php if ($users->nama_referensi != '') { ?>
                                      <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle dropdown-toggle-split bg-white text-dark" data-bs-toggle="dropdown" aria-expanded="false">
                                          <span class="visually-hidden">Toggle Dropdown</span>
                                      </button>
                                      <ul class="dropdown-menu dropdown-menu-end">
                                          <li><span class="dropdown-item-text small text-muted">Ganti Satuan Kerja :</span></li>
                                          <li><hr class="dropdown-divider my-1"></li>
                                          <li>
                                              <a class="dropdown-item fw-bold switch-satker" id="<?= $users->referensi_id ?>:<?= $users->nama_referensi ?>" href="javascript:void(0);">
                                                  <i class="fa fa-angle-double-right me-1"></i><?= $users->nama_referensi ?>
                                              </a>
                                          </li>
                                      </ul>
                                  <?php } ?>
                              </div>
                          </li>
                      <?php } ?>

                      <?php
                      $module_menu = modules::run('navigation/menu_module');
                      $segment = strtolower((string) $this->uri->segment(1));

                      // 1. Menu Modul Normal (sembunyikan ebmn, audit, pepka)
                      if (is_array($module_menu) && $this->auth->role_id() != 20) {
                          foreach ($module_menu as $menu) {
                              if (in_array(strtolower($menu->name), array('ebmn', 'pepka'), true)) {
                                    continue;
                                }

                              $active = ($segment == strtolower($menu->name)) ? 'active' : '';
                              $url = (strtolower($menu->name) == 'dashboard')
                                  ? site_url() . strtolower($menu->name) . '/dashboard/tlhp_bpk'
                                  : site_url() . strtolower($menu->name);
                      ?>
                          <li class="nav-item d-none d-sm-inline-block <?= $active ?>">
                              <a href="<?= $url ?>" class="nav-link simwas-icon-menu" title="<?= $menu->caption ?>">
                                  <i class="<?= strtolower($menu->icon) ?>"></i>
                                  <span class="header_menu_caption"><?= $menu->caption ?></span>
                              </a>
                          </li>
                      <?php
                          }
                      }
                      ?>

                      <!-- 2. Menu MONEVA (SSO) -->
                      <li class="nav-item d-none d-sm-inline-block">
                          <a href="<?= site_url('moneva_sso') ?>" class="nav-link simwas-icon-menu" title="Monitoring dan Evaluasi (MONEVA)">
                              <i class="fa fa-bar-chart"></i>
                              <span class="header_menu_caption">MONEVA</span>
                          </a>
                      </li>

                      <!-- 3. Menu Home -->
                      <?php
                      $hide_home_roles = array(10, 11, 12, 31, 32, 33, 19, 20, 34);
                      if (!in_array((int) $this->session->userdata('role_id'), $hide_home_roles, true)) {
                          $active_home = ($segment == 'profil') ? 'active' : '';
                      ?>
                          <li class="nav-item d-none d-sm-inline-block <?= $active_home ?>">
                              <a href="<?= site_url() ?>profil/dashboard" class="nav-link simwas-icon-menu menu-home" title="Home">
                                  <i class="fas fa-home"></i>
                                  <span class="header_menu_caption">Home</span>
                              </a>
                          </li>
                      <?php } ?>

                      <!-- 4. User Profile -->
                        <li class="nav-item navbar-dropdown dropdown-user dropdown ms-2">
                            <a class="nav-link dropdown-toggle hide-arrow p-0 d-flex align-items-center" href="javascript:void(0);" data-bs-toggle="dropdown">
                                <img src="<?= $foto_user ?>" alt="User Image" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;" />
                            </a>
                            <div class="dropdown-menu dropdown-menu-end simwas-user-dropdown">
                                <div class="simwas-user-header">
                                    <img src="<?= $foto_user ?>" alt="<?= htmlspecialchars($display_name, ENT_QUOTES, 'UTF-8') ?>" class="simwas-user-avatar-lg" />
                                    <div class="simwas-user-role"><?= htmlspecialchars($display_name, ENT_QUOTES, 'UTF-8') ?></div>
                                    <div class="simwas-user-sub">Member of SIMWAS</div>
                                </div>
                                <div class="simwas-user-footer">
                                    <a href="<?= site_url('profil') ?>" class="simwas-btn-flat">Profile</a>
                                    <a href="<?= site_url('logout') ?>" class="simwas-btn-flat">Sign out</a>
                                </div>
                            </div>
                        </li>
                        <!--/ User -->
                  </ul>
              </div>
          </nav>
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
                <h4 class="py-0 mb-4 breadcrumb-wrapper"><span class="text-muted fw-light">Dashboard/</span> <?=$toolbar_title?></h4>

              <!-- Basic Layout & Basic with Icons -->
		        <?php echo isset($content) ? $content : Template::content();?>
            </div>
            <!-- / Content -->

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl">
                <div
                  class="footer-container d-flex align-items-center justify-content-between py-3 flex-md-row flex-column">
                  <div class="mb-2 mb-md-0 w-100">
                    <strong>Copyright &copy; <?=date('Y')?> <a href="#">SIMWAS</a>. Kementerian Transmigrasi</strong>
                    All rights reserved.
                    <div class="float-end d-none d-sm-inline-block">
                        <b>Version</b> 1.0
                    </div>
                  </div>
                </div>
              </div>
            </footer>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>

      <!-- Drag Target Area To SlideIn Menu On Small Screens -->
      <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->
    <!-- Mobile Bottom Navbar (Seragam SIMWAS) -->
<?php
$bm_segment    = strtolower((string) $this->uri->segment(1));
$bm_hide_home  = array(10, 11, 12, 31, 32, 33, 19, 20, 34);
$bm_show_home  = !in_array((int) $this->session->userdata('role_id'), $bm_hide_home, true);
?>
<nav class="simwas-bottom-nav" aria-label="Navigasi Mobile">
    <?php if ($bm_show_home): ?>
        <a href="<?= site_url('profil/dashboard') ?>" class="simwas-bottom-nav-item <?= ($bm_segment == 'profil') ? 'active' : '' ?>">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
    <?php endif; ?>

    <?php
    if (is_array($module_menu) && $this->auth->role_id() != 20) {
        foreach ($module_menu as $m) {
            $mName = strtolower($m->name);
            if (!in_array($mName, array('parameter', 'tlhp', 'audit', 'ewai'), true)) {
                continue;
            }
            $mActive  = ($bm_segment == $mName) ? 'active' : '';
            $mCaption = ($mName == 'tlhp') ? 'TLRHP' : $m->caption;
    ?>
        <a href="<?= site_url($mName) ?>" class="simwas-bottom-nav-item <?= $mActive ?>">
            <i class="<?= strtolower($m->icon) ?>"></i>
            <span><?= htmlspecialchars($mCaption) ?></span>
        </a>
    <?php
        }
    }
    ?>

    <a href="<?= site_url('moneva_sso') ?>" class="simwas-bottom-nav-item">
        <i class="fa fa-bar-chart"></i>
        <span>MONEVA</span>
    </a>
</nav>
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="<?=base_url()?>assets/materialize/vendor/libs/jquery/jquery.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/popper/popper.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/js/bootstrap.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/node-waves/node-waves.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/hammer/hammer.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/i18n/i18n.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="<?=base_url()?>assets/materialize/vendor/libs/cleavejs/cleave.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/cleavejs/cleave-phone.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/moment/moment.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/flatpickr/flatpickr.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/dropzone/dropzone.js"></script>

    <script src="<?=base_url()?>assets/materialize/vendor/libs/select2/select2.js"></script>

    <!-- Main JS -->
    <script src="<?=base_url()?>assets/materialize/js/main.js"></script>

    <!-- Page JS -->
    <script src="<?=base_url()?>assets/materialize/js/form-layouts.js"></script>

    <!-- DataTables -->
    <script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery-ui/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
    <script src="https://cdn.datatables.net/fixedheader/3.1.2/js/dataTables.fixedHeader.min.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/4.0.2/js/dataTables.fixedColumns.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/xxx/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
      
    
    <!-- Toastr -->
    <script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/toastr/toastr.min.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/toastr/toastr.js"></script>
    <script src="<?=base_url()?>assets/materialize/vendor/libs/flatpickr/flatpickr.js"></script>
    <script src="<?=base_url()?>assets/materialize/js/ui-toasts.js"></script>
    <script>
    $(document).ready(function() {
        $('.switch-satker').on('click', function(e) {
            e.preventDefault();
            var parts = $(this).attr('id').split(':');
            var satker_id = parts[0];
            var satker_nama = parts[1];
            if (confirm('Anda yakin ingin mengganti satuan kerja menjadi ' + satker_nama + '?')) {
                $.ajax({
                    type: "POST",
                    url: "<?= site_url('/profil/profil/switch_satker/') ?>",
                    data: { satker_id: satker_id, pegawai_id: '<?= !empty($users) ? $users->id : '' ?>' },
                    dataType: 'json',
                    success: function(dt) {
                        if (dt.status == 'success') {
                            window.location.reload();
                        }
                    }
                });
            }
        });
    });
    </script>

    <script>
      function showToast(message, type) {
        const toastContainer = document.querySelector('.toast-container') || createToastContainer();

        const toastEl = document.createElement('div');
        toastEl.className = 'toast';
        toastEl.setAttribute('role', 'alert');
        toastEl.setAttribute('aria-live', 'assertive');
        toastEl.setAttribute('aria-atomic', 'true');
        if (type == 'error') {
          var icon = 'fa fa-info-circle text-danger me-2';
        } else {
          var icon = 'fa fa-check-circle text-success me-2';
        }
        toastEl.innerHTML = `
          <div class="toast-header">
          <i class="${icon}"></i>
          <strong class="me-auto">Notifikasi</strong>
          <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
          </div>
          <div class="toast-body">${message}</div>
        `;

        toastContainer.appendChild(toastEl);
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();

        toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
        }

        function createToastContainer() {
        const div = document.createElement('div');
        div.className = 'toast-container position-fixed top-0 end-0 p-3';
        div.style.zIndex = '9999';
        document.body.appendChild(div);
        return div;
      }
    </script>
  </body>
</html>
