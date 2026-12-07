<?php
$type = "vertical-compact";
$menu_kat = modules::run('navigation/menu_kategori');
if (is_array($menu_kat) && !empty($menu_kat)) {
    $type = "vertical";
}
$menu_module     = $this->uri->segment(1);
$menu_controller = $this->uri->segment(2);
$menu_function   = $this->uri->segment(3);
$menu_content    = $this->uri->segment(4);

$tlrhp_mode = '';
if (strtolower((string) $menu_module) === 'tlhp') {
    $seg2 = strtolower((string) $menu_controller);
    $seg3 = strtolower((string) $menu_function);

    if ($seg2 === '' || $seg2 === 'index' || ($seg2 === 'tlhp' && ($seg3 === '' || $seg3 === 'index'))) {
        $tlrhp_mode = 'portal';
    } elseif ($seg2 === 'tlhp' && $seg3 === 'internal') {
        $tlrhp_mode = 'internal';
    } elseif ($seg2 === 'tlhp' && $seg3 === 'bpkp') {
        $tlrhp_mode = 'bpkp';
    } else {
        $tlrhp_mode = 'bpk';
    }
}
?>

<style type="text/css">
/* FIX LEBAR DROPDOWN SELECT2 DI E-BMN AGAR RAPI */
<?php if ($this->uri->segment(1) == 'ebmn'): ?>
.select2-container { width: 100% !important; }
.form-group .select2-container { max-width: 100%; }
<?php endif; ?>

.main-header {
    background: <?= $this->settings_lib->item('header.mainColor') ?> !important;
}
.main-header .navbar-nav .nav-item {
    margin: 0;
    color: <?= $this->settings_lib->item('header.iconColor') ?>;
}
.info a {
    color: <?= $this->settings_lib->item('sidebar.navDisplaynameColor') ?> !important;
    margin-top: 0.15rem;
}

/* ========================================================= */
/* 1. CONTAINER SIDEBAR (SERAGAM MATERIALIZE + SERVER)       */
/* ========================================================= */
.main-sidebar {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    bottom: 0 !important;
    height: 100vh !important;
    max-height: 100vh !important;
    display: flex !important;
    flex-direction: column !important;
    overflow: hidden !important;
    z-index: 1050 !important;
    background-color: #323d90 !important;
    box-shadow: 2px 0 14px rgba(0, 0, 0, 0.2) !important;
    transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

/* ========================================================= */
/* 2. BRAND LOGO + TOMBOL PIN/COLLAPSE (GAYA MATERIALIZE)    */
/* ========================================================= */
.main-sidebar .brand-link {
    position: relative !important;
    flex: 0 0 auto !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 8px !important;
    height: 65px !important;
    min-height: 65px !important;
    padding: 0 12px 0 14px !important;
    background: #323d90 !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.18) !important;
    overflow: hidden !important;
    text-decoration: none !important;
}
.main-sidebar .brand-link .brand-main {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    min-width: 0;
    flex: 1 1 auto;
    text-decoration: none !important;
}
.main-sidebar .brand-link .brand-image {
    float: none !important;
    margin: 0 !important;
    width: 36px !important;
    height: 36px !important;
    max-height: 36px !important;
    object-fit: cover !important;
    border-radius: 50% !important;
    background: #ffffff;
    padding: 2px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
    flex-shrink: 0;
    transition: transform 0.25s ease;
}
.main-sidebar .brand-link .brand-main:hover .brand-image {
    transform: scale(1.06);
}
.main-sidebar .brand-link .brand-text {
    display: flex !important;
    flex-direction: column;
    justify-content: center;
    line-height: 1.15 !important;
    min-width: 0;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
}
.main-sidebar .brand-link .brand-title {
    font-size: 14.5px;
    font-weight: 800;
    letter-spacing: 0.4px;
    color: #ffffff;
    white-space: nowrap;
}
.main-sidebar .brand-link .brand-subtitle {
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 1px;
    color: #ffd967;
    text-transform: uppercase;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-top: 2px;
}

/* Tombol Pin / Collapse << >> ala Materialize */
.sidebar-pin-toggle {
    flex-shrink: 0;
    width: 30px;
    height: 30px;
    border: none;
    border-radius: 8px;
    background: transparent;
    color: rgba(255, 255, 255, 0.85);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
    transition: background-color 0.2s ease, color 0.2s ease, transform 0.28s ease;
}
.sidebar-pin-toggle:hover {
    background-color: rgba(255, 255, 255, 0.16);
    color: #ffd967;
}
.sidebar-pin-toggle svg {
    transition: transform 0.28s ease;
}
body.sidebar-collapse .sidebar-pin-toggle svg {
    transform: rotate(180deg);
}

/* Bayangan halus saat daftar menu di-scroll (seperti .menu-inner-shadow Materialize) */
.sidebar-scroll-shadow {
    position: relative;
    height: 0;
    z-index: 5;
    pointer-events: none;
}
.sidebar-scroll-shadow::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 22px;
    background: linear-gradient(to bottom, rgba(19, 29, 106, 0.85), rgba(50, 61, 144, 0));
    opacity: 0;
    transition: opacity 0.25s ease;
}
.sidebar-scroll-shadow.is-scrolled::after {
    opacity: 1;
}

/* Area Scroll Sidebar */
.main-sidebar .sidebar {
    flex: 1 1 auto !important;
    min-height: 0 !important;
    height: auto !important;
    padding: 8px 10px 0 10px !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    overscroll-behavior: contain;
}
.main-sidebar .sidebar .os-viewport {
    overflow-y: auto !important;
}
.main-sidebar .sidebar > nav {
    padding-bottom: 40px !important;
}
.main-sidebar .sidebar::-webkit-scrollbar { width: 5px; }
.main-sidebar .sidebar::-webkit-scrollbar-track { background: transparent; }
.main-sidebar .sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.26);
    border-radius: 10px;
}
.main-sidebar .sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}

.ffSystemUi { font-family: system-ui; }
.dnone { display: none; }
.bg-aliceblue { background: aliceblue; }

/* ========================================================= */
/* 3. INTERAKTIVITAS & STYLING MENU SIDEBAR                  */
/* ========================================================= */
.nav-sidebar > .nav-item {
    margin-bottom: 6px !important;
    width: 100% !important;
}

.nav-sidebar .nav-item .nav-link,
.nav-sidebar .nav-item .nav-link p,
.nav-sidebar .nav-item .nav-link i,
.nav-header {
    color: rgba(255, 255, 255, 0.93) !important;
}

.nav-sidebar .nav-link {
    border-radius: 8px !important;
    padding: 9px 12px !important;
    font-size: 13.5px;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    transition: background-color 0.2s ease, color 0.2s ease, transform 0.18s ease, box-shadow 0.2s ease !important;
}

/* Parent Menu (Grup) */
.nav-sidebar .nav-item.has-treeview > .nav-link.active {
    background-color: rgba(19, 29, 106, 0.65) !important;
    color: #ffffff !important;
    font-weight: 600;
    border-left: none !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.14);
}
.nav-sidebar .nav-item.has-treeview.menu-open > .nav-link.active,
.nav-sidebar .nav-item.has-treeview > .nav-link.active:hover {
    background-color: #131d6a !important;
    color: #ffffff !important;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.26);
}
.nav-sidebar .nav-item.has-treeview > .nav-link.active p,
.nav-sidebar .nav-item.has-treeview > .nav-link.active i {
    color: #ffffff !important;
}

/* Rotasi panah mulus saat dibuka/ditutup */
.nav-sidebar .nav-link .right {
    transition: transform 0.25s ease !important;
}

/* Container Sub-menu dengan garis hierarki */
.nav-sidebar .nav-treeview {
    margin-top: 4px !important;
    margin-bottom: 4px !important;
    padding-left: 10px !important;
}
.nav-sidebar .nav-treeview > .nav-item {
    margin-bottom: 2px !important;
}
.nav-sidebar .nav-treeview > .nav-item > .nav-link {
    padding: 7.5px 10px 7.5px 12px !important;
    font-size: 13px !important;
    border-left: 2px solid rgba(255, 255, 255, 0.18);
    border-radius: 0 7px 7px 0 !important;
}

/* Hover interaktif pada sub-menu & menu tunggal */
.nav-sidebar .nav-treeview > .nav-item > .nav-link:not(.active):hover {
    background-color: rgba(255, 255, 255, 0.14) !important;
    border-left-color: #ffd967;
    transform: translateX(3px);
}
.nav-sidebar > .nav-item:not(.has-treeview) > .nav-link:not(.active):hover {
    background-color: rgba(255, 255, 255, 0.14) !important;
    transform: translateX(2px);
}

/* Sub-menu & Menu Tunggal Aktif (Kuning Emas + Teks Hitam) */
.nav-treeview > .nav-item > .nav-link.active,
.nav-treeview > .nav-item > .nav-link.active:hover,
.nav-sidebar > .nav-item:not(.has-treeview) > .nav-link.active,
.nav-sidebar > .nav-item:not(.has-treeview) > .nav-link.active:hover,
.ebmn-nav-link.active {
    background-color: #ffd967 !important;
    color: #000000 !important;
    font-weight: 700 !important;
    border-left: 3px solid #f59e0b !important;
    border-radius: 7px !important;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.22);
    transform: none !important;
}
.nav-treeview > .nav-item > .nav-link.active p,
.nav-treeview > .nav-item > .nav-link.active i,
.nav-sidebar > .nav-item:not(.has-treeview) > .nav-link.active p,
.nav-sidebar > .nav-item:not(.has-treeview) > .nav-link.active i,
.ebmn-nav-link.active p,
.ebmn-nav-link.active i {
    color: #000000 !important;
}

/* Tombol Ganti Mode di atas menu khusus TLRHP */
.sidebar-switch-mode {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px;
    width: 100%;
    margin-bottom: 12px;
    padding: 8px 12px !important;
    border-radius: 8px !important;
    background: rgba(255, 217, 103, 0.16) !important;
    border: 1px solid rgba(255, 217, 103, 0.45) !important;
    color: #ffd967 !important;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: background-color 0.2s ease, transform 0.18s ease !important;
}
.sidebar-switch-mode:hover {
    background: rgba(255, 217, 103, 0.28) !important;
    color: #ffffff !important;
    transform: translateY(-1px);
}
body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .sidebar-switch-mode {
    padding: 9px 0 !important;
}
body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .sidebar-switch-mode span {
    display: none !important;
}

/* Tombol Sign Out di Bawah Menu (Sama seperti Materialize) */
.sidebar-signout-wrap {
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid rgba(255, 255, 255, 0.14);
}
.sidebar-signout-btn {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px;
    width: 100%;
    padding: 9px 12px !important;
    border-radius: 8px !important;
    background-color: #ff4d49 !important;
    color: #ffffff !important;
    font-size: 13.5px;
    font-weight: 600;
    font-family: system-ui, -apple-system, sans-serif;
    text-decoration: none !important;
    box-shadow: 0 2px 6px rgba(255, 77, 73, 0.35);
    transition: background-color 0.2s ease, transform 0.18s ease, box-shadow 0.2s ease !important;
}
.sidebar-signout-btn:hover {
    background-color: #e63935 !important;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(255, 77, 73, 0.45);
}

/* ========================================================= */
/* 4. MODE MINI / COLLAPSED & HOVER-EXPAND (ALA MATERIALIZE) */
/* ========================================================= */
@media (min-width: 768px) {
    /* Teks menu panjang wrap rapi saat terbuka/di-hover */
    body:not(.sidebar-collapse) .nav-sidebar .nav-link,
    body.sidebar-collapse.sidebar-is-hovered .nav-sidebar .nav-link,
    body.sidebar-collapse:has(.main-sidebar:hover) .nav-sidebar .nav-link {
        display: flex !important;
        align-items: center !important;
    }
    body:not(.sidebar-collapse) .nav-sidebar .nav-link > .nav-icon,
    body.sidebar-collapse.sidebar-is-hovered .nav-sidebar .nav-link > .nav-icon,
    body.sidebar-collapse:has(.main-sidebar:hover) .nav-sidebar .nav-link > .nav-icon {
        flex-shrink: 0;
        margin-right: 9px !important;
    }
    body:not(.sidebar-collapse) .nav-sidebar .nav-link > p,
    body.sidebar-collapse.sidebar-is-hovered .nav-sidebar .nav-link > p,
    body.sidebar-collapse:has(.main-sidebar:hover) .nav-sidebar .nav-link > p {
        flex: 1 1 auto;
        white-space: normal !important;
        line-height: 1.3 !important;
        padding-right: 16px;
    }

    /* Kondisi mini (collapsed & tidak sedang di-hover): ikon 100% di tengah */
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) {
        width: 73px !important;
        min-width: 73px !important;
    }
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .sidebar {
        padding-left: 10px !important;
        padding-right: 10px !important;
    }
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .brand-link {
        justify-content: center !important;
        padding: 0 !important;
    }
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .brand-link .brand-main {
        justify-content: center !important;
        gap: 0 !important;
        flex: 0 0 auto !important;
    }
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .brand-link .brand-text,
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .sidebar-pin-toggle,
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .nav-sidebar .nav-treeview,
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .nav-sidebar .nav-header,
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .nav-sidebar .nav-link .right,
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .nav-sidebar .nav-link > p,
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .sidebar-signout-btn span {
        display: none !important;
    }
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .nav-sidebar > .nav-item > .nav-link {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 100% !important;
        padding: 10px 0 !important;
    }
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .nav-sidebar > .nav-item > .nav-link > .nav-icon {
        float: none !important;
        width: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        font-size: 16px !important;
    }
    body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .sidebar-signout-btn {
        justify-content: center !important;
        padding: 10px 0 !important;
    }

    /* Dorong Header, Konten & Footer 250px ke kanan saat terbuka / di-hover */
    body:not(.sidebar-collapse) .main-header,
    body:not(.sidebar-collapse) .content-wrapper,
    body:not(.sidebar-collapse) .main-footer,
    body.sidebar-collapse.sidebar-is-hovered .main-header,
    body.sidebar-collapse.sidebar-is-hovered .content-wrapper,
    body.sidebar-collapse.sidebar-is-hovered .main-footer,
    body.sidebar-collapse:has(.main-sidebar:hover) .main-header,
    body.sidebar-collapse:has(.main-sidebar:hover) .content-wrapper,
    body.sidebar-collapse:has(.main-sidebar:hover) .main-footer,
    body.sidebar-collapse:has(.main-sidebar.sidebar-focused) .main-header,
    body.sidebar-collapse:has(.main-sidebar.sidebar-focused) .content-wrapper,
    body.sidebar-collapse:has(.main-sidebar.sidebar-focused) .main-footer {
        margin-left: 250px !important;
    }
}

.main-header, .content-wrapper, .main-footer {
    transition: margin-left 0.28s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

/* ========================================================= */
/* 5. OVERRIDE KHUSUS MODUL PEPKA & PASTI (BAWAAN SISTEM)    */
/* ========================================================= */
<?php if ($this->uri->segment(1) == 'pepka') { ?>
.select2-container { width: auto !important; }
.badge-default { background: #eeeeee; font-weight: 400; font-size: 12px; padding: 4px 6px; border: 1px solid #898989; }
td .judul { width: auto; min-width: 0; max-width: 200px; display: inline-block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.table td, .table th { border-top: 1px solid #808080; }
.table-list { border-top: 1px solid #808080; border-bottom: 1px solid #808080; }
.cpointer { cursor: pointer; }
.fixedHeader { background: white !important; position: sticky; top: 65px; z-index: 999; }
.content-wrapper > .content { padding: 0; }
.ffSystemUi { font-family: system-ui; }
.bg-aliceblue { background: aliceblue; }
<?php } else if ($this->uri->segment(1) == 'pasti') { ?>
.main-header { background: #ffffff !important; border-bottom: 1px solid #cccccc; }
.main-sidebar { background: #ffffff !important; }
[class*=sidebar-light-] .nav-treeview > .nav-item > .nav-link { color: #001f3f !important; }
.sidebar-dark-dark .nav-sidebar > .nav-item > .nav-link.active,
.sidebar-light-dark .nav-sidebar > .nav-item > .nav-link.active { background-color: #ffffff !important; color: #001f3f !important; }
.info a { color: #001f3f !important; }
.brand-link { background: #ffffff !important; }
.brand-text, .brand-title { color: #001f3f !important; }
.content-wrapper { background: #ffffff; }
.main-footer { background: #ffffff; border-top: 1px solid #cccccc; }
.select2-container { width: auto !important; }
.select2-selection--single { height: 100% !important; padding-bottom: 0 !important; }
.select2-selection__rendered { word-wrap: break-word !important; text-overflow: inherit !important; white-space: normal !important; }
.select2-results__option[aria-selected] { border-top: 1px solid #ccc; }
.select2-container--default .select2-results > .select2-results__options { max-height: 400px; }
.table td, .table th { border-top: 1px solid #808080; }
.table-list { border-top: 1px solid #808080; border-bottom: 1px solid #808080; }
.fixedHeader { background: white !important; position: sticky; top: 65px; z-index: 999; }
.card-body.p-0 .table tbody > tr > td:last-of-type, .card-body.p-0 .table tbody > tr > th:last-of-type, .card-body.p-0 .table thead > tr > td:last-of-type, .card-body.p-0 .table thead > tr > th:last-of-type { padding-right: 0.3rem; }
.card-body.p-0 .table tbody > tr > td:first-of-type, .card-body.p-0 .table tbody > tr > th:first-of-type, .card-body.p-0 .table thead > tr > td:first-of-type, .card-body.p-0 .table thead > tr > th:first-of-type { padding-left: 0.3rem; }
.card-body.p-0 #list-content .table tbody > tr > td:last-of-type, .card-body.p-0 #list-content .table tbody > tr > th:last-of-type, .card-body.p-0 #list-content .table thead > tr > td:last-of-type, .card-body.p-0 #list-content .table thead > tr > th:last-of-type { padding-right: 0.7rem; }
.card-body.p-0 #list-content .table tbody > tr > td:first-of-type, .card-body.p-0 #list-content .table tbody > tr > th:first-of-type, .card-body.p-0 #list-content .table thead > tr > td:first-of-type, .card-body.p-0 #list-content .table thead > tr > th:first-of-type { padding-left: 0.7rem; }
<?php } ?>

article.breadcrumbs {
    float: left;
    padding: 0 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-shadow: 0 1px 0 #fff;
    height: 25px;
    margin: 5px 0% 0px 1%;
    background-image: -webkit-linear-gradient(top, #ffffff, #e0e0e0);
    font-size: 14px;
}
.breadcrumb_divider {
    display: inline-block;
    width: 12px;
    height: 24px;
    background: url(<?= base_url() ?>/breadcrumb_divider.png) no-repeat;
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
.breadcrumbs a { display: inline-block; float: left; height: 24px; line-height: 23px; }

.sidebar-mt-badge {
    margin-left: auto;
    padding: 2px 6px;
    border-radius: 4px;
    background: rgba(255, 217, 103, 0.2);
    color: #ffd967;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.4px;
}
.nav-link.active .sidebar-mt-badge {
    background: rgba(0, 0, 0, 0.14);
    color: #000000;
}
body.sidebar-collapse:not(.sidebar-is-hovered) .main-sidebar:not(:hover) .sidebar-mt-badge {
    display: none !important;
}
<?php if ($tlrhp_mode === 'portal'): ?>
html body.sidebar-mini .wrapper .main-header,
html body.sidebar-mini .wrapper .content-wrapper,
html body.sidebar-mini .wrapper .main-footer,
html body.sidebar-mini.sidebar-collapse .wrapper .main-header,
html body.sidebar-mini.sidebar-collapse .wrapper .content-wrapper,
html body.sidebar-mini.sidebar-collapse .wrapper .main-footer,
html body.sidebar-mini:not(.sidebar-collapse) .wrapper .main-header,
html body.sidebar-mini:not(.sidebar-collapse) .wrapper .content-wrapper,
html body.sidebar-mini:not(.sidebar-collapse) .wrapper .main-footer {
    margin-left: 0 !important;
    left: 0 !important;
}
<?php endif; ?>
</style>

<?php
$this->db->select("*", false);
$this->db->from("z_manajemen_auditor");
$this->db->where("users_id", $this->auth->user_id());
$users = $this->db->get()->row();
if (empty($users) || $users->foto == '0' || $users->foto == '') {
    $foto_user = base_url() . '/assets/simwas-assets/dist/img/user2-160x160.jpg';
} else {
    $foto_user = $users->foto;
}
?>

<?php if ($tlrhp_mode !== 'portal'): ?>
<!-- Main Sidebar Container -->
<aside class="main-sidebar elevation-4 sidebar-dark-primary" style="background-color: #323d90 !important; background-image: url('<?php echo base_url(); ?><?= $this->settings_lib->item('sidebar.backgroundImage') ?>') !important;">
    <!-- Brand Logo + Tombol Pin/Collapse ala Materialize -->
    <div class="brand-link">
        <a href="<?= site_url() . $menu_module ?>" class="brand-main">
            <img src="<?php echo base_url(); ?><?= $this->settings_lib->item('sidebar.logo') ?>" class="brand-image img-circle" alt="Logo">
            <span class="brand-text">
                <span class="brand-title">SIMWAS</span>
                <span class="brand-subtitle">
                    <?php if ($this->uri->segment(1) == 'pepka') {
                        echo 'RENVAL';
                    } elseif ($tlrhp_mode === 'internal') {
                        echo 'TLRHP &bull; INTERNAL';
                    } elseif ($tlrhp_mode === 'bpkp') {
                        echo 'TLRHP &bull; BPKP';
                    } elseif ($this->uri->segment(1) == 'tlhp' || $this->uri->segment(1) == '') {
                        echo 'TLRHP &bull; BPK';
                    } else {
                        echo strtoupper(str_replace('_', ' ', (string) $this->uri->segment(1)));
                    } ?>
                </span>
            </span>
        </a>

        <button type="button" id="sidebar-pin-toggle" class="sidebar-pin-toggle d-none d-md-inline-flex" title="Kecilkan / Kunci Sidebar" aria-label="Toggle Sidebar">
            <svg width="20" height="20" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11.4854 4.88844C11.0081 4.41121 10.2344 4.41121 9.75715 4.88844L4.51028 10.1353C4.03297 10.6126 4.03297 11.3865 4.51028 11.8638L9.75715 17.1107C10.2344 17.5879 11.0081 17.5879 11.4854 17.1107C11.9626 16.6334 11.9626 15.8597 11.4854 15.3824L7.96672 11.8638C7.48942 11.3865 7.48942 10.6126 7.96672 10.1353L11.4854 6.61667C11.9626 6.13943 11.9626 5.36568 11.4854 4.88844Z" fill="currentColor" fill-opacity="0.85" />
                <path d="M15.8683 4.88844L10.6214 10.1353C10.1441 10.6126 10.1441 11.3865 10.6214 11.8638L15.8683 17.1107C16.3455 17.5879 17.1192 17.5879 17.5965 17.1107C18.0737 16.6334 18.0737 15.8597 17.5965 15.3824L14.0778 11.8638C13.6005 11.3865 13.6005 10.6126 14.0778 10.1353L17.5965 6.61667C18.0737 6.13943 18.0737 5.36568 17.5965 4.88844C17.1192 4.41121 16.3455 4.41121 15.8683 4.88844Z" fill="currentColor" fill-opacity="0.45" />
            </svg>
        </button>
    </div>

    <!-- Bayangan halus saat scroll -->
    <div class="sidebar-scroll-shadow" id="sidebar-scroll-shadow"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="simwas-sidebar-scroll">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <?php if ($this->uri->segment(1) == 'tlhp'): ?>
                <a href="<?= site_url('tlhp') ?>" class="sidebar-switch-mode" title="Kembali ke Portal Internal / Eksternal">
                    <i class="fas fa-th-large"></i>
                    <span>Portal TLRHP</span>
                </a>
            <?php endif; ?>

           <?php if ($tlrhp_mode === 'internal'): ?>
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    <li class="nav-item">
                        <a href="<?= site_url('tlhp/tlhp/internal') ?>" class="nav-link active" title="Dashboard Internal">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Dashboard Internal</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('tlhp/tlhp/internal') ?>" class="nav-link" title="Internal">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>Internal</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('tlhp/tlhp/internal') ?>" class="nav-link" title="Laporan TLHP Internal">
                            <i class="nav-icon fas fa-folder-open"></i>
                            <p>Laporan TLHP Internal</p>
                        </a>
                    </li>
                </ul>
            <?php elseif ($tlrhp_mode === 'bpkp'): ?>
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    <li class="nav-item">
                        <a href="<?= site_url('tlhp/tlhp/bpkp') ?>" class="nav-link active" title="Dashboard BPKP">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Dashboard BPKP</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('tlhp/tlhp/bpkp') ?>" class="nav-link" title="Eksternal BPKP">
                            <i class="nav-icon fas fa-sign-in-alt"></i>
                            <p>Eksternal BPKP</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('tlhp/tlhp/bpkp') ?>" class="nav-link" title="Laporan TLHP BPKP">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>Laporan TLHP BPKP</p>
                        </a>
                    </li>
                </ul>
            <?php elseif ($tlrhp_mode === 'bpkp'): ?>
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    <li class="nav-header" style="font-size: 11px; letter-spacing: 0.8px; opacity: 0.75; padding: 4px 10px 6px;">EKSTERNAL &bull; BPKP</li>
                    <li class="nav-item">
                        <a href="<?= site_url('tlhp/tlhp/bpkp') ?>" class="nav-link active" title="Dashboard BPKP">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Dashboard BPKP <span class="sidebar-mt-badge">MT</span></p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('tlhp/tlhp/bpkp') ?>" class="nav-link" title="Input LHP BPKP">
                            <i class="nav-icon fas fa-sign-in-alt"></i>
                            <p>Eksternal BPKP <span class="sidebar-mt-badge">MT</span></p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('tlhp/tlhp/bpkp') ?>" class="nav-link" title="Laporan TLHP BPKP">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>Laporan TLHP BPKP <span class="sidebar-mt-badge">MT</span></p>
                        </a>
                    </li>
                </ul>
            <?php elseif (is_array($menu_kat) && !empty($menu_kat)):
                // --- MULA: KODE TAMBAHAN UNTUK MERUBAH URUTAN MENU ---
                $eksternalMenu = null;
                $eksternalKey = null;
                foreach ($menu_kat as $key => $kat) {
                    if ($kat['caption'] == 'Laporan TLHP Eksternal') {
                        $eksternalMenu = $kat;
                        $eksternalKey = $key;
                        break;
                    }
                }
                if ($eksternalMenu) {
                    unset($menu_kat[$eksternalKey]);
                    $menu_kat = array_values($menu_kat);
                    $internalIndex = 0;
                    foreach ($menu_kat as $key => $kat) {
                        if ($kat['caption'] == 'Laporan TLHP Internal') {
                            $internalIndex = $key;
                            break;
                        }
                    }
                    array_splice($menu_kat, $internalIndex + 1, 0, array($eksternalMenu));
                }
                // --- SELESAI: KODE TAMBAHAN ---
            ?>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="true">
                <?php
                $segment     = $this->uri->segment(2);
                $segment_sub = $this->uri->segment(3);
                foreach ($menu_kat as $kat) :
                    if ($segment == strtolower($kat['name'])) {
                        $active = 'menu-open';
                    } else {
                        $active = '';
                    }
                    if ($this->uri->segment(1) != 'tlhp') {
                        $active = 'menu-open';
                    }

                    // --- MULA: LOGIKA AWAL BAWAAN SISTEM ---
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
                    // --- SELESAI: LOGIKA AWAL BAWAAN SISTEM ---

                    // 1. SEMBUNYIKAN MENU UTAMA (PARENT MENU)
                    $hidden_parents = array(
                        'Internal',
                        'Laporan TLHP Internal',
                        'Laporan TL Dumas'
                    );
                    if (in_array($kat['caption'], $hidden_parents)) {
                        $show = false;
                    }

                    // Sembunyikan menu Pegawai (Akses Daftar Hadir) khusus di modul Parameter
                    if (strtolower((string) $this->uri->segment(1)) === 'parameter' && strtolower(trim((string) $kat['caption'])) === 'pegawai') {
                        $show = false;
                    }

                    if ($this->auth->role_id() == 20 && $kat['caption'] == 'Dashboard') {
                    } else {
                        if ($show == true) {
                ?>
                <li class="nav-item has-treeview <?= $active ?>">
                    <a href="#" class="nav-link active" title="<?= htmlspecialchars($kat['caption']) ?>">
                        <i class="nav-icon <?= $kat['icon'] ?>"></i>
                        <p>
                            <?php echo $kat['caption']; ?>
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <?php
                        $no_menu = 1;
                        foreach ($kat['submenu'] as $sub) :
                            if ($segment_sub == strtolower($sub['name_sub']) && $segment == strtolower($kat['name'])) {
                                $active_sub = 'active';
                            } else {
                                $active_sub = '';
                            }
                            $exCaption  = explode('.', $sub['caption']);
                            $strCaption = isset($exCaption[1]) ? trim($exCaption[1]) : trim($sub['caption']);

                            // 2. SEMBUNYIKAN SUB-MENU TERTENTU
                            $hidden_subs = array(
                                'Dashboard Rekam Jejak',
                                'Pemantauan TLHP APIP'
                            );
                            if (in_array($strCaption, $hidden_subs)) {
                                continue;
                            }
                        ?>
                        <li class="nav-item" title="<?= htmlspecialchars($strCaption) ?>">
                            <a href="<?= $sub['uri'] ?>" class="nav-link <?= $active_sub ?>">
                                <i class="fa fa-angle-double-right nav-icon"></i>
                                <p><?= isset($exCaption[0]) && isset($exCaption[1]) ? $exCaption[0] . '.' : '' ?> <?= $strCaption ?></p>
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

                <?php if ($this->uri->segment(1) == 'espj' && $this->auth->role_id() != 20) { ?>
                <li class="nav-item has-treeview menu-open">
                    <a href="#" class="nav-link active" title="Video Panduan">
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
                <?php } else if ($this->uri->segment(1) == 'audit') {
                    if ($this->auth->role_id() == 1 || $this->auth->role_id() == 36 || $this->auth->user_id() == 201 || $this->auth->user_id() == 182 || $this->auth->user_id() == 202 || $this->auth->user_id() == 164 || $this->auth->user_id() == 208 || $this->auth->user_id() == 193 || $this->auth->user_id() == 163 || $this->auth->user_id() == 190 || $this->auth->user_id() == 203 || $this->auth->user_id() == 205) { ?>
                <li class="nav-item has-treeview menu-open">
                    <a href="<?= site_url() ?>audit/manajemen/audit_terbaik" class="nav-link active" title="Audit Terbaik">
                        <i class="nav-icon fa fa-thumbs-o-up"></i>
                        <p>Audit Terbaik</p>
                    </a>
                </li>
                <?php }
                    if ($this->auth->user_id() == 201 || $this->auth->user_id() == 216 || $this->auth->user_id() == 247 || $this->auth->user_id() == 248 || $this->auth->user_id() == 474 || $this->auth->user_id() == 582) { ?>
                <li class="nav-item has-treeview menu-open">
                    <a href="<?= site_url() ?>audit/manajemen/telaah_sejawat_internal" class="nav-link active" title="Telaah Sejawat Internal">
                        <i class="nav-icon fa fa-search"></i>
                        <p>Telaah Sejawat Internal</p>
                    </a>
                </li>
                <?php }
                } ?>
            </ul>
            <?php endif; ?>

            <!-- ========================================== -->
            <!-- MENU KHUSUS SIDEBAR E-BMN                  -->
            <!-- ========================================== -->
            <?php if ($this->uri->segment(1) == 'ebmn'): ?>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <?php $isAdmin = ($this->auth->role_id() == 1 || $this->auth->has_permission('Ebmn.Master.Barang')); ?>
                <li class="nav-header" style="color: #ffffff; padding-left: 15px; margin-top: 15px; font-weight: bold; text-transform: uppercase;">Transaksi e-BMN</li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn') ?>" class="nav-link ebmn-nav-link <?= ($this->uri->segment(2) == '' || $this->uri->segment(2) == 'transaksi') && $this->uri->segment(3) != 'pengembalian' ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-exchange"></i>
                        <p>Peminjaman</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/transaksi/pengembalian') ?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'pengembalian' ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-undo"></i>
                        <p>Pengembalian Barang</p>
                    </a>
                </li>

                <?php if ($isAdmin): ?>
                <li class="nav-header" style="color: #ffffff; padding-left: 15px; margin-top: 10px; font-size: 12px; text-transform: uppercase;">Master Data</li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/master/aset_tik_manage') ?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_tik_manage' ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-plus-circle"></i>
                        <p>Input Aset TIK</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/master/aset_non_tik_manage') ?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_non_tik_manage' ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-plus-circle"></i>
                        <p>Input Aset Non-TIK</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/master/aset_alat_angkutan_manage') ?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_alat_angkutan_manage' ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-plus-circle"></i>
                        <p>Input Kendaraan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/master/aset_tik') ?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_tik' ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-list"></i>
                        <p>Aset TIK</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/master/aset_non_tik') ?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_non_tik' ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-list"></i>
                        <p>Aset Non-TIK</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/master/aset_alat_angkutan') ?>" class="nav-link ebmn-nav-link <?= $this->uri->segment(3) == 'aset_alat_angkutan' ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-list"></i>
                        <p>Aset Alat Angkutan</p>
                    </a>
                </li>
                <li class="nav-header" style="color: #ffffff; padding-left: 15px; margin-top: 10px; font-size: 12px; text-transform: uppercase;">Approval</li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/approval/verifikasi_pesanan') ?>" class="nav-link ebmn-nav-link <?= strpos($this->uri->segment(3), 'verifikasi_pesanan') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-check-circle"></i>
                        <p>Verifikasi Peminjaman</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/approval/validasi_pesanan') ?>" class="nav-link ebmn-nav-link <?= strpos($this->uri->segment(3), 'validasi_pesanan') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-check-square-o"></i>
                        <p>Validasi Sub-Koor</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/approval/peminjaman') ?>" class="nav-link ebmn-nav-link <?= strpos($this->uri->segment(3), 'peminjaman') !== false && $this->uri->segment(2) == 'approval' ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-thumbs-up"></i>
                        <p>Persetujuan Pinjam</p>
                    </a>
                </li>
                <li class="nav-header" style="color: #ffffff; padding-left: 15px; margin-top: 10px; font-size: 12px; text-transform: uppercase;">Arsip Dokumen</li>
                <li class="nav-item">
                    <a href="<?= site_url('ebmn/manajemen/dokumen') ?>" class="nav-link ebmn-nav-link <?= ($this->uri->segment(2) == 'manajemen' && $this->uri->segment(3) == 'dokumen') ? 'active' : '' ?>">
                        <i class="nav-icon fa fa-folder-open"></i>
                        <p>Dokumen TTD</p>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            <?php endif; ?>

            <!-- Tombol Sign Out (seragam dengan materialize.php) -->
            <div class="sidebar-signout-wrap">
                <a href="<?php echo site_url('logout'); ?>" class="sidebar-signout-btn" title="Sign Out">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Sign Out</span>
                </a>
            </div>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

</aside>
<?php endif; ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" id="element">
    <div class="content-header">
        <?php if ($this->uri->segment(1) == 'board' || $tlrhp_mode === 'portal') {
        } else { ?>
        <div class="container-fluid">
            <div class="row mb-2" style="margin-bottom: 0 !important;">
                <?php if ($menu_module == 'tlhp' && $menu_controller == '') {
                    $list_tahun = array(
                        '' => 'Pilih Tahun',
                        date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
                        date('Y') => date('Y'),
                        date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
                    );
                } ?>
                <div class="col-sm-6">
                    <article class="breadcrumbs">
                        <a href="<?= site_url() . $menu_module ?>">Dashboard</a>
                        <div class="breadcrumb_divider"></div>
                        <a class="current"><?= $toolbar_title ?></a>
                    </article>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
        <?php } ?>
    </div>

<!-- SCRIPT INTERAKTIF SIDEBAR (GAYA MATERIALIZE) -->
<script type="text/javascript">
document.addEventListener("DOMContentLoaded", function () {
    if (window.jQuery && $.fn.select2) {
        $('.select2').select2();
    }

    var sidebar       = document.querySelector('.main-sidebar');
    var sidebarScroll = document.getElementById('simwas-sidebar-scroll');
    var scrollShadow  = document.getElementById('sidebar-scroll-shadow');
    var pinBtn        = document.getElementById('sidebar-pin-toggle');
    var body          = document.body;
    var STORAGE_KEY   = 'simwas_sidebar_collapsed';

    // 1. Pulihkan status collapse/terbuka terakhir di desktop
    if (window.innerWidth >= 768 && localStorage.getItem(STORAGE_KEY) === '1') {
        body.classList.add('sidebar-collapse');
    }

    // 2. Tombol Pin / Collapse << >> di samping logo brand
    if (pinBtn) {
        pinBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            var isCollapsed = body.classList.toggle('sidebar-collapse');
            body.classList.remove('sidebar-is-hovered');
            if (sidebar) {
                sidebar.classList.remove('sidebar-focused');
            }
            localStorage.setItem(STORAGE_KEY, isCollapsed ? '1' : '0');
            pinBtn.setAttribute('title', isCollapsed ? 'Kunci Sidebar Terbuka' : 'Kecilkan Sidebar');
        });
    }

    // 3. Sinkronkan localStorage saat tombol hamburger bawaan navbar diklik
    document.querySelectorAll('[data-widget="pushmenu"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            setTimeout(function () {
                if (window.innerWidth >= 768) {
                    localStorage.setItem(STORAGE_KEY, body.classList.contains('sidebar-collapse') ? '1' : '0');
                }
            }, 60);
        });
    });

    // 4. Bayangan gradasi halus saat daftar menu di-scroll
    if (sidebarScroll && scrollShadow) {
        sidebarScroll.addEventListener('scroll', function () {
            if (sidebarScroll.scrollTop > 6) {
                scrollShadow.classList.add('is-scrolled');
            } else {
                scrollShadow.classList.remove('is-scrolled');
            }
        });
    }

    // 5. Auto-scroll lembut ke sub-menu yang sedang aktif
    var activeLink = document.querySelector('.main-sidebar .nav-treeview .nav-link.active, .main-sidebar .ebmn-nav-link.active');
    if (activeLink) {
        activeLink.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // 6. Efek hover-expand mulus saat sidebar dalam kondisi mini
    if (sidebar) {
        if (sidebar.matches(':hover')) {
            body.classList.add('sidebar-is-hovered');
        }
        sidebar.addEventListener('mouseenter', function () {
            body.classList.add('sidebar-is-hovered');
        });
        sidebar.addEventListener('mouseleave', function () {
            body.classList.remove('sidebar-is-hovered');
            sidebar.classList.remove('sidebar-focused');
        });
    }
});
</script>