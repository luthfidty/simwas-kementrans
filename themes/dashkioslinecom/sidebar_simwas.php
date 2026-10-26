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
	/* FIX LEBAR DROPDOWN SELECT2 DI E-BMN AGAR RAPI */
    <?php if ($this->uri->segment(1) == 'ebmn'): ?>
    .select2-container {
        width: 100% !important;
    }
    .form-group .select2-container {
        max-width: 100%;
    }
    <?php endif; ?>
	
    .main-header {
        background: <?=$this->settings_lib->item('header.mainColor')?> !important;
    }
    .main-header .navbar-nav .nav-item {
        margin: 0;
        color: <?=$this->settings_lib->item('header.iconColor')?>;
    }
    .sidebar-dark-navy .nav-sidebar>.nav-item>.nav-link.active, .sidebar-light-navy .nav-sidebar>.nav-item>.nav-link.active {
        background-image: -webkit-linear-gradient(top,#001f3f,#000913);
        color: #fff;
    }
    .nav-sidebar>.nav-item {
        margin-bottom: 0;
        width: -webkit-fill-available !important;
    }
    .info a {
        color: <?=$this->settings_lib->item('sidebar.navDisplaynameColor')?> !important;
        margin-top: 0.15rem;
    }
    [class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link {
        color: <?=$this->settings_lib->item('sidebar.navLinkColor')?> !important;
    }
    .sidebar-dark-dark .nav-sidebar>.nav-item>.nav-link.active, .sidebar-light-dark .nav-sidebar>.nav-item>.nav-link.active {
        background-color: <?=$this->settings_lib->item('sidebar.navColor')?> !important;
        color: <?=$this->settings_lib->item('sidebar.navFontColor')?> !important;
    }
    [class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link.active, [class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link.active:hover {
        background-color: <?=$this->settings_lib->item('sidebar.navActiveColor')?>;
        font-weight: 600;
        font-family: system-ui;
        color: <?=$this->settings_lib->item('sidebar.navActiveFontColor')?> !important;
    }
    :not(.layout-fixed) .main-sidebar {
        height: 100%;
    }
    .sidebar {
        height: 100%;
    }
    .ffSystemUi {
        font-family:system-ui;
    }
    .dnone {
        display:none;
    }
    .bg-aliceblue {
        background: aliceblue;
    }

    /* ========================================================= */
    /* CSS KHUSUS MENU & EFEK SLIDE/GESER OTOMATIS               */
    /* ========================================================= */
    
    /* 1. Paksa SEMUA teks dan ikon di sidebar menjadi PUTIH */
    .nav-sidebar .nav-item .nav-link, 
    .nav-sidebar .nav-item .nav-link p, 
    .nav-sidebar .nav-item .nav-link i,
    .nav-header {
        color: #ffffff !important; 
    }

    /* 2. Efek hover transparan elegan */
    .nav-sidebar .nav-item .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.15) !important; 
        color: #ffffff !important;
        border-radius: 4px;
    }

    /* ========================================================= */
    /* 3. PERBAIKAN KONSISTENSI SIDEBAR MENU AKTIF               */
    /* ========================================================= */

    /* A. KEMBALIKAN PARENT MENU AGAR TETAP GELAP
        Jika menu punya anak (.has-treeview), jangan jadikan putih 
        meskipun sedang aktif/terbuka. */
    .nav-sidebar .nav-item.has-treeview > .nav-link.active {
        background-color: rgba(255, 255, 255, 0.1) !important; /* Efek highlight transparan tipis */
        color: #ffffff !important;
        border-left: none !important;
    }
    .nav-sidebar .nav-item.has-treeview > .nav-link.active p,
    .nav-sidebar .nav-item.has-treeview > .nav-link.active i {
        color: #ffffff !important;
    }

    /* B. TERAPKAN PUTIH & ORANYE KHUSUS SUB-MENU ATAU MENU TUNGGAL */
    .nav-treeview > .nav-item > .nav-link.active,
    .nav-sidebar > .nav-item:not(.has-treeview) > .nav-link.active,
    .ebmn-nav-link.active {
        background-color: #ffffff !important;
        color: #001f3f !important;
        font-weight: bold;
        border-left: 3px solid #f96d01 !important;
        border-radius: 4px;
    }

    /* C. PASTIKAN TEKS SUB-MENU AKTIF TETAP GELAP AGAR TERBACA */
    .nav-treeview > .nav-item > .nav-link.active p,
    .nav-treeview > .nav-item > .nav-link.active i,
    .nav-sidebar > .nav-item:not(.has-treeview) > .nav-link.active p,
    .nav-sidebar > .nav-item:not(.has-treeview) > .nav-link.active i,
    .ebmn-nav-link.active p,
    .ebmn-nav-link.active i {
        color: #001f3f !important;
    }

    /* 4. Transisi mulus agar saat Navbar & Konten bergeser tidak patah-patah */
    .main-header, .content-wrapper {
        transition: margin-left 0.3s ease-in-out !important;
    }

    /* 5. Saat sidebar di-hover, Header & Konten didorong sejauh 250px ke kanan */
    body.sidebar-collapse.sidebar-is-hovered .main-header,
    body.sidebar-collapse.sidebar-is-hovered .content-wrapper {
        margin-left: 250px !important;
    }
    /* ========================================================= */

    <?php
    if ($this->uri->segment(1) == 'pepka') {
        ?>
        .select2-container {
            width: auto !important;
        }
        .badge-default {
            background: #eeeeee;
            font-weight: 400;
            font-size: 12px;
            padding: 4px 6px;
            border: 1px solid #898989;
        }
        td .judul{
            width: auto;
            min-width: 0;
            max-width: 200px;
            display: inline-block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .table td, .table th {
            border-top: 1px solid #808080;
        }
        .table-list {
            border-top: 1px solid #808080;
            border-bottom: 1px solid #808080;
        }
        .cpointer {
            cursor: pointer;
        }
        .fixedHeader {
            background: white !important;
            position:sticky;
            top:65px;
            z-index: 999;
        }
        .content-wrapper>.content {
            padding: 0;
        }
        .ffSystemUi {
            font-family: system-ui;
        }
        .bg-aliceblue {
            background: aliceblue;
        }
        <?php
    } else if ($this->uri->segment(1) == 'pasti') {
        ?>
        .main-header {
            background: #ffffff !important;
            border-bottom: 1px solid #cccccc;
        }
        .main-sidebar {
            background: #ffffff !important;
        }
        [class*=sidebar-light-] .nav-treeview>.nav-item>.nav-link {
            color: #001f3f !important;
        }
        .sidebar-dark-dark .nav-sidebar>.nav-item>.nav-link.active, .sidebar-light-dark .nav-sidebar>.nav-item>.nav-link.active {
            background-color: #ffffff !important;
            color: #001f3f !important;
        }
        .info a {
            color: #001f3f !important;
        }
        .brand-link {
            background: #ffffff !important;
        }
        .brand-text {
            color: #001f3f !important;
        }
        .content-wrapper {
            background: #ffffff;
        }
        .main-footer {
            background: #ffffff;
            border-top: 1px solid #cccccc;
        }
        .select2-container {
            width: auto !important;
        }
        .select2-selection--single {
            height: 100% !important;
            padding-bottom: 0 !important;
        }
        .select2-selection__rendered{
            word-wrap: break-word !important;
            text-overflow: inherit !important;
            white-space: normal !important;
        }
        .select2-results__option[aria-selected] {
            border-top: 1px solid #ccc;
        }
        .select2-container--default .select2-results>.select2-results__options {
            max-height: 400px;
        }
        .table td, .table th {
            border-top: 1px solid #808080;
        }
        .table-list {
            border-top: 1px solid #808080;
            border-bottom: 1px solid #808080;
        }
        .fixedHeader {
            background: white !important;
            position:sticky;
            top:65px;
            z-index: 999;
        }
        .card-body.p-0 .table tbody>tr>td:last-of-type, .card-body.p-0 .table tbody>tr>th:last-of-type, .card-body.p-0 .table thead>tr>td:last-of-type, .card-body.p-0 .table thead>tr>th:last-of-type {
            padding-right: 0.3rem;
        }
        .card-body.p-0 .table tbody>tr>td:first-of-type, .card-body.p-0 .table tbody>tr>th:first-of-type, .card-body.p-0 .table thead>tr>td:first-of-type, .card-body.p-0 .table thead>tr>th:first-of-type {
            padding-left: 0.3rem;
        }
        .card-body.p-0 #list-content .table tbody>tr>td:last-of-type, .card-body.p-0 #list-content .table tbody>tr>th:last-of-type, .card-body.p-0 #list-content .table thead>tr>td:last-of-type, .card-body.p-0 #list-content .table thead>tr>th:last-of-type {
            padding-right: 0.7rem;
        }
        .card-body.p-0 #list-content .table tbody>tr>td:first-of-type, .card-body.p-0 #list-content .table tbody>tr>th:first-of-type, .card-body.p-0 #list-content .table thead>tr>td:first-of-type, .card-body.p-0 #list-content .table thead>tr>th:first-of-type {
            padding-left: 0.7rem;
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
<aside class="main-sidebar elevation-4 sidebar-dark-primary" style="background-color: #242b45 !important; background-image: url('<?php echo base_url(); ?><?=$this->settings_lib->item('sidebar.backgroundImage')?>') !important;">
    <!-- Brand Logo -->
    <a href="<?= site_url() . $menu_module ?>" class="brand-link" style="line-height: 1.9; height: calc(3.5rem + 9px);">
        <img src="<?php echo base_url(); ?><?=$this->settings_lib->item('sidebar.logo')?>" class="brand-image" style="margin-top: 0px;">
        <span class="brand-text font-weight-light" style="color: <?=$this->settings_lib->item('sidebar.logoFontColor')?>;font-weight: 800 !important;font-family: system-ui;">SIMWAS <?php if ($this->uri->segment(1) == 'pepka') { echo strtoupper('renval'); } else { echo strtoupper($this->uri->segment(1)); } ?></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex" style="border-bottom: 1px solid #c5c5c5;">
            <div class="image">
                <img src="<?=$foto_user?>" class="img-circle" alt="User Image" style="width: 35px;height: 35px;object-fit: cover;">
            </div>
            <div class="info">
                <a href="#" class="d-block" style="color:#ffffff !important;"><?=$current_user->display_name?></a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <?php if(is_array($menu_kat) && !empty($menu_kat)):
                
                // --- MULA: KODE TAMBAHAN UNTUK MERUBAH URUTAN MENU ---
                $eksternalMenu = null;
                $eksternalKey = null;

                // 1. Cari data menu Eksternal, lalu hapus sementara dari urutan paling bawah
                foreach ($menu_kat as $key => $kat) {
                    if ($kat['caption'] == 'Laporan TLHP Eksternal') {
                        $eksternalMenu = $kat;
                        $eksternalKey = $key;
                        break;
                    }
                }

                if ($eksternalMenu) {
                    unset($menu_kat[$eksternalKey]);
                    $menu_kat = array_values($menu_kat); // Reset ulang nomor index array

                    // 2. Cari posisi index menu Laporan TLHP Internal
                    $internalIndex = 0;
                    foreach ($menu_kat as $key => $kat) {
                        if ($kat['caption'] == 'Laporan TLHP Internal') {
                            $internalIndex = $key;
                            break;
                        }
                    }

                    // 3. Sisipkan menu Eksternal tepat di bawah Internal (index Internal + 1)
                    array_splice($menu_kat, $internalIndex + 1, 0, array($eksternalMenu));
                }
                // --- SELESAI: KODE TAMBAHAN ---
            ?>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <?php 
                $segment = $this->uri->segment(2);
                $segment_sub = $this->uri->segment(3);
                foreach ($menu_kat as $kat) :
                    if ($segment == strtolower($kat['name'])) 
                    {
                        $active = 'menu-open';
                    }
                    else
                    {
                        $active = '';
                    }

                    if ($this->uri->segment(1) != 'tlhp') 
                    {
                        $active = 'menu-open';
                    }

                    if ($this->auth->role_id() == 19) {
                        if ($kat['caption'] == 'Laporan TLHP Internal' || $kat['caption'] == 'Laporan TLHP Eksternal') {
                            $show = false;
                        } else {
                            $show = true;
                        }
                    } else {
                        $show = true;
                    }

                    if ($kat['caption'] == 'Laporan TLHP Eksternal') {
                        $show = true;
                    }

                    if ($this->auth->role_id() == 20 && $kat['caption'] == 'Dashboard') {
                    } else {
                        if ($show == true) {
                            ?>
                            <li class="nav-item has-treeview <?=$active?>">
                                <a href="#" class="nav-link active">
                                    <i class="nav-icon <?=$kat['icon']?>"></i>
                                    <p>
                                        <?php echo $kat['caption']; ?>
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <?php 
                                    $no_menu = 1;
                                    foreach ($kat['submenu'] as $sub) : 
                                        if ($segment_sub == strtolower($sub['name_sub']) && $segment == strtolower($kat['name'])) 
                                        {
                                            $active_sub = 'active';
                                        }
                                        else
                                        {
                                            $active_sub = '';
                                        }

                                        $exCaption = explode('.', $sub['caption']);
                                        $strCaption = $exCaption[1];
                                        ?>
                                        <li class="nav-item" title="<?=$exCaption[1]?>">
                                            <a href="<?=$sub['uri']?>" class="nav-link <?=$active_sub?>">
                                                <i class="fa fa-angle-double-right nav-icon"></i>
                                                <p><?=$exCaption[0]?> <?=$strCaption?></p>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                            <?php 
                        }
                    }
                endforeach; 
                ?>
                
                <?php
                if ($this->uri->segment(1) == 'espj' && $this->auth->role_id() != 20) 
                {
                    ?>
                    <li class="nav-item has-treeview menu-open">
                        <a href="#" class="nav-link active">
                            <i class="nav-icon fa fa-lightbulb-o"></i>
                            <p>
                                Video Panduan
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="#" class="espj-video-pengajuan nav-link">
                                    <i class="fa fa-youtube-play nav-icon"></i>
                                    <p>Pengajuan SPJ</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="espj-video-verifikasi nav-link">
                                    <i class="fa fa-youtube-play nav-icon"></i>
                                    <p>Verifikasi SPJ</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="espj-video-persetujuan nav-link">
                                    <i class="fa fa-youtube-play nav-icon"></i>
                                    <p>Persetujuan SPJ</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="espj-video-pembayaran nav-link">
                                    <i class="fa fa-youtube-play nav-icon"></i>
                                    <p>Pembayaran SPJ</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="espj-video-monitoring nav-link">
                                    <i class="fa fa-youtube-play nav-icon"></i>
                                    <p>Monitoring SPJ</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <?php
                } else if ($this->uri->segment(1) == 'audit') {
                    if ($this->auth->role_id() == 1 || $this->auth->role_id() == 36 || $this->auth->user_id() == 201 || $this->auth->user_id() == 182 || $this->auth->user_id() == 202 || $this->auth->user_id() == 164 || $this->auth->user_id() == 208 || $this->auth->user_id() == 193 || $this->auth->user_id() == 163 || $this->auth->user_id() == 190 || $this->auth->user_id() == 203 || $this->auth->user_id() == 205) {
                        ?>
                        <li class="nav-item has-treeview menu-open">
                            <a href="<?=site_url()?>audit/manajemen/audit_terbaik" class="nav-link active">
                                <i class="nav-icon fa fa-thumbs-o-up"></i>
                                <p>Audit Terbaik</p>
                            </a>
                        </li>
                        <?php
                    }
                    
                    if ($this->auth->user_id() == 201 || $this->auth->user_id() == 216 || $this->auth->user_id() == 247 || $this->auth->user_id() == 248 || $this->auth->user_id() == 474 || $this->auth->user_id() == 582) 
                    { 
                        ?>
                        <li class="nav-item has-treeview menu-open">
                            <a href="<?= site_url() ?>audit/manajemen/telaah_sejawat_internal" class="nav-link active">
                                <i class="nav-icon fa fa-search"></i>
                                <p>Telaah Sejawat Internal</p>
                            </a>
                        </li>
                        <?php 
                    } 
                }
                ?>
            </ul>
        <?php endif;?>

        <!-- ========================================== -->
        <!-- MENU KHUSUS SIDEBAR E-BMN                  -->
        <!-- ========================================== -->
        <?php if ($this->uri->segment(1) == 'ebmn'): ?>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <?php $isAdmin = ($this->auth->role_id() == 1 || $this->auth->has_permission('Ebmn.Master.Barang')); ?>
                
                <li class="nav-header" style="color: #ffffff; padding-left: 15px; margin-top: 15px; font-weight: bold; text-transform: uppercase;">Transaksi e-BMN</li>

                <!-- 1. Menu Umum (Selalu Muncul) -->
                <li class="nav-item">
                    <a href="<?=site_url('ebmn')?>" class="nav-link ebmn-nav-link <?=($this->uri->segment(2) == '' || $this->uri->segment(2) == 'transaksi') && $this->uri->segment(3) != 'pengembalian' ? 'active' : ''?>">
                        <i class="nav-icon fa fa-exchange"></i>
                        <p>Peminjaman</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?=site_url('ebmn/transaksi/pengembalian')?>" class="nav-link ebmn-nav-link <?=$this->uri->segment(3) == 'pengembalian' ? 'active' : ''?>">
                        <i class="nav-icon fa fa-undo"></i>
                        <p>Pengembalian Barang</p>
                    </a>
                </li>

                <!-- 2. Menu Admin (Hanya Muncul Jika Admin) -->
                <?php if ($isAdmin): ?>
                    <li class="nav-header" style="color: #ffffff; padding-left: 15px; margin-top: 10px; font-size: 12px; text-transform: uppercase;">Master Data</li>
                    
                    <li class="nav-item">
						<a href="<?=site_url('ebmn/master/aset_tik_manage')?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_tik_manage' ? 'active' : '' ?>">
							<i class="nav-icon fa fa-plus-circle"></i>
							<p>Input Aset TIK</p>
						</a>
					</li>
					<li class="nav-item">
						<a href="<?=site_url('ebmn/master/aset_non_tik_manage')?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_non_tik_manage' ? 'active' : '' ?>">
							<i class="nav-icon fa fa-plus-circle"></i>
							<p>Input Aset Non-TIK</p>
						</a>
					</li>
					<li class="nav-item">
						<a href="<?=site_url('ebmn/master/aset_alat_angkutan_manage')?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_alat_angkutan_manage' ? 'active' : '' ?>">
							<i class="nav-icon fa fa-plus-circle"></i>
							<p>Input Kendaraan</p>
						</a>
					</li>

					<li class="nav-item">
						<a href="<?=site_url('ebmn/master/aset_tik')?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_tik' ? 'active' : '' ?>">
							<i class="nav-icon fa fa-list"></i>
							<p>Aset TIK</p>
						</a>
					</li>
					<li class="nav-item">
						<a href="<?=site_url('ebmn/master/aset_non_tik')?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_non_tik' ? 'active' : '' ?>">
							<i class="nav-icon fa fa-list"></i>
							<p>Aset Non-TIK</p>
						</a>
					</li>
					<li class="nav-item">
						<a href="<?=site_url('ebmn/master/aset_alat_angkutan')?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_alat_angkutan' ? 'active' : '' ?>">
							<i class="nav-icon fa fa-list"></i>
							<p>Aset Alat Angkutan</p>
						</a>
					</li>

                    
                    <li class="nav-header" style="color: #ffffff; padding-left: 15px; margin-top: 10px; font-size: 12px; text-transform: uppercase;">Approval</li>

                    <li class="nav-item">
                        <a href="<?=site_url('ebmn/approval/verifikasi_pesanan')?>" class="nav-link ebmn-nav-link <?=strpos($this->uri->segment(3), 'verifikasi_pesanan') !== false ? 'active' : ''?>">
                            <i class="nav-icon fa fa-check-circle"></i>
                            <p>Verifikasi Peminjaman</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?=site_url('ebmn/approval/validasi_pesanan')?>" class="nav-link ebmn-nav-link <?=strpos($this->uri->segment(3), 'validasi_pesanan') !== false ? 'active' : ''?>">
                            <i class="nav-icon fa fa-check-square-o"></i>
                            <p>Validasi Sub-Koor</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?=site_url('ebmn/approval/peminjaman')?>" class="nav-link ebmn-nav-link <?=strpos($this->uri->segment(3), 'peminjaman') !== false && $this->uri->segment(2) == 'approval' ? 'active' : ''?>">
                            <i class="nav-icon fa fa-thumbs-up"></i>
                            <p>Persetujuan Pinjam</p>
                        </a>
                    </li>
                    <li class="nav-header" style="color: #ffffff; padding-left: 15px; margin-top: 10px; font-size: 12px; text-transform: uppercase;">Arsip Dokumen</li>
                    <li class="nav-item">
                        <a href="<?=site_url('ebmn/manajemen/dokumen')?>" class="nav-link ebmn-nav-link <?= ($this->uri->segment(2) == 'manajemen' && $this->uri->segment(3) == 'dokumen') ? 'active' : '' ?>">
                            <i class="nav-icon fa fa-folder-open"></i>
                            <p>Dokumen TTD</p>
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        <?php endif; ?>

    </nav>
    <!-- /.sidebar-menu -->
</div>
<!-- /.sidebar -->
</aside>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" id="element">
    <div class="content-header">
        <?php
        if ($this->uri->segment(1) == 'board') 
        {
            
        }
        else
        {
            ?>
            <div class="container-fluid">
                <div class="row mb-2" style="margin-bottom: 0 !important;">
                    <?php
                    if ($menu_module == 'tlhp' && $menu_controller == '') 
                    {
                        $list_tahun = array(
                            '' => 'Pilih Tahun',
                            date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
                            date('Y') => date('Y'),
                            date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
                        );
                    }
                    ?>
                    <div class="col-sm-6">
                        <article class="breadcrumbs">
                            <a href="<?=site_url().$menu_module?>">Dashboard</a> 
                            <div class="breadcrumb_divider"></div> 
                            <a class="current"><?=$toolbar_title?></a>
                        </article>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
            <?php
        }
        ?>
        
    </div>
    
    <!-- SCRIPT BARU: Menggeser Header saat kursor mengarah ke sidebar mini -->
    <script type="text/javascript">
        $(document).ready(function () {
            $('.select2').select2();

            // Event saat mouse masuk ke area sidebar
            $('.main-sidebar').on('mouseenter', function() {
                $('body').addClass('sidebar-is-hovered');
            }).on('mouseleave', function() {
                $('body').removeClass('sidebar-is-hovered');
            });
        }); 
    </script>