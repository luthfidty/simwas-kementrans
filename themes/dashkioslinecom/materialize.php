<?php
$this->db->select("*", false);
$this->db->from("z_manajemen_auditor");
$this->db->where("users_id", $this->auth->user_id());
$users = $this->db->get()->row();
if ($users->foto == '0' || $users->foto == '') {
	$foto_user = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
} else {
	$foto_user = $users->foto;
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
    <link rel="stylesheet" href="<?=base_url()?>assets/materialize/vendor/libs/node-waves/node-waves.css" />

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
    <script src="<?=base_url()?>assets/materialize/vendor/js/template-customizer.js"></script>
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
          box-shadow: 0 1px 3px rgba(0,0,0,0.3);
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

        .btn-group > .btn:not(:last-child):not(.dropdown-toggle), .btn-group > .btn.dropdown-toggle-split:first-child, .btn-group > .btn-group:not(:last-child) > .btn {
            box-shadow: none !important;
            border: 1px solid #f2f2f3 !important; 
        }

        .btn-group > :not(.btn-check:first-child) + .btn, .btn-group > .btn-group:not(:first-child) {
            box-shadow: none !important;
            border: 1px solid #f2f2f3 !important; 
        }
        .mix-color-1 {
          color: #5c73cb !important;
        }

        .float-right {
          float: right !important;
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
                <span style="color: var(--bs-primary)">
                  <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image" style="margin-top: 0px;width:40px;">
                </span>
              </span>
              <span class="app-brand-text demo menu-text fw-bold ms-2">SIMWAS <?php if ($this->uri->segment(1) == 'pepka') { echo strtoupper('renval'); } else { echo strtoupper($this->uri->segment(1)); } ?></span>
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

                        // Render HTML jika $show bernilai true
                        if ($show === true) :
                        ?>
                        <li class="menu-item <?=$active?>">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <i class="menu-icon mdi <?=$kat['icon']?>"></i>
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
                    <li class="mt-4">
                        
                    </li>
                    <li class="menu-item">
                        <a href="<?php echo site_url('logout'); ?>" class="menu-link bg-danger text-center text-white">
                            <i class="menu-icon tf-icons mdi mdi-logout"></i>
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

          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="mdi mdi-menu mdi-24px"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item navbar-search-wrapper mb-0">
                    <span class="fw-bolder">Sistem Informasi Manajemen Pengawasan</span>
					<br>
					<span class="">Kementerian Transmigrasi Republik Indonesia</span>
                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Style Switcher -->
                <li class="nav-item dropdown-style-switcher dropdown me-1 me-xl-0">
                  <a
                    class="nav-link btn btn-text-secondary rounded-pill btn-icon dropdown-toggle hide-arrow"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown">
                    <i class="mdi mdi-24px"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
                    <li>
                      <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                        <span class="align-middle"><i class="mdi mdi-weather-sunny me-2"></i>Light</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                        <span class="align-middle"><i class="mdi mdi-weather-night me-2"></i>Dark</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="javascript:void(0);" data-theme="system">
                        <span class="align-middle"><i class="mdi mdi-monitor me-2"></i>System</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!-- / Style Switcher-->

                <!-- Quick links  -->
                <li class="nav-item dropdown-shortcuts navbar-dropdown dropdown me-1 me-xl-0">
                  <a
                    class="nav-link btn btn-text-secondary rounded-pill btn-icon dropdown-toggle hide-arrow"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false">
                    <i class="mdi mdi-view-grid-plus-outline mdi-24px"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end py-0">
                    <div class="dropdown-menu-header border-bottom">
                      <div class="dropdown-header d-flex align-items-center py-3">
                        <h5 class="text-body mb-0 me-auto">Shortcuts Menu</h5>
                        <a
                          href="javascript:void(0)"
                          class="dropdown-shortcuts-add text-muted"
                          data-bs-toggle="tooltip"
                          data-bs-placement="top"
                          title="Add shortcuts"
                          ><i class="mdi mdi-view-grid-plus-outline mdi-24px"></i
                        ></a>
                      </div>
                    </div>
                    <div class="dropdown-shortcuts-list scrollable-container">
                    <?php
                    $module_menu = modules::run('navigation/menu_module');
                    
                    if ($this->auth->role_id() == 20) {
                        // Tidak ada menu untuk role 20
                    } else {
                        
                        // =========================================================
                        // BYPASS: AMBIL DATA E-BMN DARI DATABASE DAN MASUKKAN KE ARRAY
                        // =========================================================
                        $ebmn_menu = $this->db->get_where('menu_module', ['name' => 'ebmn'])->row();
                        if ($ebmn_menu) {
                            $is_exist = false;
                            // Cek dulu apakah e-BMN sudah terbawa oleh sistem
                            foreach ($module_menu as $m) {
                                if (strtolower($m->name) == 'ebmn') {
                                    $is_exist = true;
                                    break;
                                }
                            }
                            // Jika tidak ada (karena filter role), paksa masuk ke array paling belakang!
                            if (!$is_exist) {
                                $module_menu[] = $ebmn_menu;
                            }
                        }
                        // =========================================================

                        for ($i = 0; $i < count($module_menu); $i += 2) {
                            echo '<div class="row row-bordered overflow-visible g-0">';
                            for ($j = 0; $j < 2; $j++) {
                                if (isset($module_menu[$i + $j])) {
                                    if (strtolower($module_menu[$i + $j]->name) == 'dashboard') {
                                        $url = site_url().''.strtolower($module_menu[$i + $j]->name).'/dashboard/tlhp_bpk';
                                    } else {
                                        $url = site_url().''.strtolower($module_menu[$i + $j]->name);
                                    }
                                    ?>
                                    <div class="dropdown-shortcuts-item col">
                                      <span class="dropdown-shortcuts-icon bg-label-secondary rounded-circle mb-2">
                                          <?php 
                                          // Ambil nama class icon dari database
                                          $icon_class = strtolower($module_menu[$i + $j]->icon);
                                          
                                          // Bypass khusus e-BMN: Gunakan icon FA4 yang didukung oleh tema ini
                                          if (strtolower($module_menu[$i + $j]->name) == 'ebmn') {
                                              $icon_class = 'fa fa-archive'; // Bisa juga diganti 'fa fa-cubes'
                                          }
                                          ?>
                                          <i class="<?= $icon_class ?> fs-4"></i>
                                      </span>
                                      <a href="<?= $url ?>" class="stretched-link"><?= $module_menu[$i + $j]->caption ?></a>
                                      <small class="text-muted mb-0"><?= isset($module_menu[$i + $j]->desc) ? $module_menu[$i + $j]->desc : 'e-BMN' ?></small>
                                  </div>
                                    <?php
                                }
                            }
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
                  </div>
                </li>
                <!-- Quick links -->

                <!-- Home -->
                <?php
                if ($this->session->userdata('role_id') == 10 || $this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 32 || $this->session->userdata('role_id') == 33 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 20 || $this->session->userdata('role_id') == 34) {
                  # code...
                } else {
                  ?>
                  <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-2 me-xl-1">
                    <a
                      class="nav-link btn btn-text-secondary rounded-pill btn-icon dropdown-toggle hide-arrow"
                      href="<?=site_url()?>profil/dashboard">
                      <i class="mdi mdi-home-outline mdi-24px"></i>
                    </a>
                  </li>
                  <?php
                }
                ?>
                <!--/ Home -->

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      <img src="<?=$foto_user?>" alt class="w-px-40 h-px-40 object-fit-cover rounded-circle objectfit-cover" />
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="<?= site_url('profil') ?>">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                              <img src="<?=$foto_user?>" alt class="w-px-40 h-px-40 object-fit-cover rounded-circle" />
                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <span class="fw-medium d-block"><?=$current_user->display_name?></span>
                            <small class="text-muted">Member of SIMWAS</small>
                          </div>
                        </div>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="<?php echo site_url().'profil';?>">
                        <i class="mdi mdi-account-outline me-2"></i>
                        <span class="align-middle">My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="<?php echo site_url('logout'); ?>">
                        <i class="mdi mdi-logout me-2"></i>
                        <span class="align-middle">Sign Out</span>
                      </a>
                    </li>
                  </ul>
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
    <script src="<?=base_url()?>assets/materialize/vendor/libs/flatpickr/flatpickr.js" />
    <script src="<?=base_url()?>assets/materialize/js/ui-toasts.js"></script>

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
