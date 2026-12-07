
<link rel="stylesheet" href="<?php echo base_url();?>assets/simwas-assets/fullcalendar/dist/fullcalendar.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/simwas-assets/fullcalendar/dist/fullcalendar.print.min.css" media="print">
<script src="<?php echo base_url();?>assets/simwas-assets/moment/moment.js"></script>
<script src="<?php echo base_url();?>assets/simwas-assets/fullcalendar/dist/fullcalendar.min.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<style type="text/css">

	select option {
        color: #333333 !important; 
        background-color: #ffffff !important; 
    }
    /* -------------------------- */

    body {
        background: white;
    }
    .dnone {
        display: none;
    }

    body {
        background: white;
    }
	.dnone {
		display: none;
	}
	.img-circle-sm {
		width: 32px;height: 32px;border-radius: 10px;
	}
    .main-sidebar {
        background: #ffffff !important;
    }
    .brand-link {
        background: #ffffff !important;
    }
	.alert-danger {
		color: white;
		-webkit-animation: danger 1000ms infinite;
		-moz-animation: danger 1000ms infinite;
		-o-animation: danger 1000ms infinite;
		animation: danger 1000ms infinite;
	}
    .img-fluid {
        max-width: 100%;
        height: 100px;
        object-fit: cover;
    }
    .box-alert {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: block;
    }
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	ol li {
		padding-left: 0px;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
	@-webkit-keyframes danger {
		0% { background-color: #f86d7a; -webkit-box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; -webkit-box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; -webkit-box-shadow: 0 0 3px #f86d7a; }
	}
	@-moz-keyframes danger {
		0% { background-color: #f86d7a; -moz-box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; -moz-box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; -moz-box-shadow: 0 0 3px #f86d7a; }
	}
	@-o-keyframes danger {
		0% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
	}
	@keyframes danger {
		0% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
	}
	.alert-warning {
		color: white;
		-webkit-animation: warning 1000ms infinite;
		-moz-animation: warning 1000ms infinite;
		-o-animation: warning 1000ms infinite;
		animation: warning 1000ms infinite;
	}
	@-webkit-keyframes warning {
		0% { background-color: #ffd660; -webkit-box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; -webkit-box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; -webkit-box-shadow: 0 0 3px #ffd660; }
	}
	@-moz-keyframes warning {
		0% { background-color: #ffd660; -moz-box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; -moz-box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; -moz-box-shadow: 0 0 3px #ffd660; }
	}
	@-o-keyframes warning {
		0% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
	}
	@keyframes warning {
		0% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
	}
	.ffSystemUi {
		font-family: system-ui;
	}
    .breadcrumbs {
        display:none;
    }
    .main-header {
        border-bottom: 1px solid white;
    }
    .rounded-xl {
        border-radius: 0.7rem!important;
    }
    .char-image {
        width: auto;
        height: 200px;
        margin-left: -6px;
        margin-top: -20px;
        margin-bottom: 10px;
        -webkit-transform: scaleX(-1) !important;
    }
    /* Sembunyikan paksa Sidebar & Tombol Hamburger khusus di halaman Dashboard */
	.main-sidebar,
	aside.main-sidebar,
	.nav-link[data-widget="pushmenu"],
	[data-widget="pushmenu"] {
		display: none !important;
		width: 0 !important;
	}

	.main-footer {
		display: none !important;
	}

	/* Buat Header dan Konten Dashboard melebar penuh (Full Width) ke kiri */
	body .wrapper .content-wrapper,
	body .wrapper .main-header,
	body .wrapper .main-footer,
	body.sidebar-mini .wrapper .content-wrapper,
	body.sidebar-mini .wrapper .main-header,
	body.sidebar-mini .wrapper .main-footer,
	.content-wrapper,
	.main-header {
		margin-left: 0 !important;
		left: 0 !important;
		width: 100% !important;
		background: white;
	}

	.main-header {
		background: white !important;
		border-bottom: 1px solid white;
	}
    .card {
        box-shadow:0 0.125rem 0.625rem 0 rgba(76,78,100,.22);
    }
    .fc-center h2 {
        font-weight:600;
        font-family:system-ui;
        font-size: 1.5rem;
        color:#828393;
    }
    .fc-header-toolbar {
        margin-bottom:0px !important;
    }
    .fc-view {
        border:1px solid #eaeaec;
        color:#828393;
    }
    .fc-unthemed .fc-content, .fc-unthemed .fc-divider, .fc-unthemed .fc-list-heading td, .fc-unthemed .fc-list-view, .fc-unthemed .fc-popover, .fc-unthemed .fc-row, .fc-unthemed tbody, .fc-unthemed td, .fc-unthemed th, .fc-unthemed thead {
        border-color: #eaeaec;
    }
    .fc th, .fc-basic-view td.fc-week-number, .fc-icon, .fc-toolbar {
        font-weight: 400;
    }
    .fc-state-default {
        background: white;
    }
    .fc-day-number {
        font-size: 14px;
		font-family: 'Roboto';
    }
    .fc-toolbar.fc-header-toolbar {
        padding-top: 0;
        padding-bottom:10px;
    }
    .progress-bar {
        background-color: #666cff;
    }
    .bg-reminder {
        color: #ff4d49;
        background-color: #ffe4e3!important;
    }
    .bt-reminder {
        border-top: 2px solid #ff4d49;
    }
    .bg-primary2 {
        background:#666cff;
        color:white;
    }
    .bt-primary2 {
        border-top:2px solid #666cff;
    }
    .profile-user-img {
        border: none;
        border-radius: 15px;
        margin-left:0px;
        width: 115px;
        height:154px;
        object-fit:cover;
    }
    .card-header {
        border-top-left-radius: 0.7rem;
        border-top-right-radius: 0.7rem;
    }
    ::-webkit-scrollbar-thumb {
        background-image: linear-gradient(#666cff, #ebebeb);
        border-radius: 6px;
    }
    .bg-notes-header {
        background: #ffeb83;
    }
    .bg-notes-body {
        background: #fff3ab;
    }
    .shortcut-link {
		border-radius: 10px;
		padding: 0.5rem;
	}
	.bg-darkblue {
		background: #323d90;
	}
    .cpointer {
        cursor:pointer;
    }
    .list-group-item:hover {
        background: #f6f6f6;
    }
	.btn-action {
		border: none;
		background: #eeeeee;
		color: #444;
	}
	.btn-action:hover {
		background: #d1d1d1;
	}
	.format-st-selected {
		background: #ccffee !important;
		border: 1px solid green !important;
	}
	.badge-default {
		background: #eeeeee;
		font-weight: 400;
		font-size: 12px;
		padding: 4px 6px;
		border: 1px solid #898989;
	}
	.scroll-to-top {
		display: none; /* Hidden by default */
		position: fixed;
		bottom: 20px;
		right: 20px;
		z-index: 100;
		background-color: #666cff;
		color: white;
		border: none;
		outline: none;
		font-size: 20px;
		width: 40px;
		height: 40px;
		border-radius: 50%;
		cursor: pointer;
		box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.3);
		transition: background-color 0.3s;
	}
	.scroll-to-top:hover {
		background-color: #3e418e;
	}

	@media (min-width: 320px) and (max-width: 767px){
        .scroll-to-top {
			bottom: 60px;
		}
    }

	.products-list>.item {
		padding: 0;
		margin-bottom: 0.75rem;
	}

	.products-list .product-img {
		float: left;
	}

	.products-list .product-title {
		color: #172b4d;
		font-weight: 800;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}

	.products-list .product-info {
		margin-left: 130px;
	}

	.item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9, 30, 66, .04);
		margin-right: 15px;
		font-family: sans-serif;
	}

	.product-grid .product-image {
		position: relative;
		transition: all 0.3s ease 0s;
		padding: 10px;
	}
	.product-grid .product-image a {
		display: block;
	}
	.product-grid .product-image img {
		width: 100%;
		height: 140px;
		object-fit: cover;
	}
	.product-grid .pic-1 {
		opacity: 1;
		transition: all 0.3s ease-out 0s;
	}
	.product-grid:hover .pic-1 {
		opacity: 1;
	}
	.product-grid .pic-2 {
		opacity: 0;
		position: absolute;
		top: 0;
		left: 0;
		transition: all 0.3s ease-out 0s;
	}
	.product-grid:hover .pic-2 {
		opacity: 1;
	}
	.product-grid .social {
		width: 150px;
		padding: 0;
		margin: 0;
		list-style: none;
		cursor: pointer;
		opacity: 0;
		transform: translateY(-50%) translateX(-50%);
		position: absolute;
		top: 60%;
		left: 50%;
		z-index: 1;
		transition: all 0.3s ease 0s;
	}
	.product-grid:hover .social {
		opacity: 1;
		top: 70%;
	}
	.product-grid .social li {
		display: inline-block;
	}
	.product-grid .social li a {
		color: #fff;
		background-color: #333;
		font-size: 16px;
		line-height: 40px;
		text-align: center;
		height: 40px;
		width: 40px;
		margin: 0 2px;
		display: block;
		position: relative;
		transition: all 0.3s ease-in-out;
	}
	.product-grid .social li a:hover {
		color: #fff;
		background-color: #ff5e1f;
	}
	.product-grid .social li a:after, .product-grid .social li a:before {
		content: attr(data-tip);
		color: #fff;
		background-color: #000;
		font-size: 12px;
		letter-spacing: 1px;
		line-height: 20px;
		padding: 1px 5px;
		white-space: nowrap;
		opacity: 0;
		transform: translateX(-50%);
		position: absolute;
		left: 50%;
		top: -30px;
	}
	.product-grid .social li a:after {
		content: "";
		height: 15px;
		width: 15px;
		border-radius: 0;
		transform: translateX(-50%) rotate(45deg);
		top: -20px;
		z-index: -1;
	}
	.product-grid .social li a:hover:after, .product-grid .social li a:hover:before {
		opacity: 1;
	}
	.product-grid .product-discount-label, .product-grid .product-new-label {
		color: #fff;
		background-color: #6c757d !important;
		font-size: 10px;
		text-transform: uppercase;
		padding: 2px 7px;
		display: block;
		position: absolute;
		top: 15px;
		left: 0;
	}
	.product-grid .product-discount-label, .product-grid .product-new-label-0 {
		color: #fff;
		background-color: #3d9970;
		font-size: 10px;
		text-transform: uppercase;
		padding: 2px 7px;
		display: block;
		position: absolute;
		top: 15px;
		left: 0;
	}
	.product-grid .product-discount-label, .product-grid .product-new-label-1 {
		color: #fff;
		background-color: #6c757d;
		font-size: 10px;
		text-transform: uppercase;
		padding: 2px 7px;
		display: block;
		position: absolute;
		top: 15px;
		left: 0;
	}
	.product-grid .product-discount-label, .product-grid .product-new-label-2 {
		color: #fff;
		background-color: #dc3545;
		font-size: 10px;
		text-transform: uppercase;
		padding: 2px 7px;
		display: block;
		position: absolute;
		top: 15px;
		left: 0;
	}
	.product-grid .product-discount-label {
		background-color: #333;
		border-radius: 5px 0px 0px 5px;
		left: auto;
		right: 0;
	}
	.product-grid .rating {
		color: #FFD200;
		font-size: 12px;
		padding: 12px 0 0;
		margin: 0;
		list-style: none;
		position: relative;
		z-index: -1;
	}
	.product-grid .rating li.disable {
		color: rgba(0, 0, 0, 0.2);
	}
	.product-grid .product-content {
		height: auto;
		font-family: 'Roboto';
		background: transparent;
		text-align: center;
		padding: 12px 0;
		margin: 0 auto;
		z-index: 1;
		transition: all 0.3s;
	}
	.product-grid:hover .product-content {
		bottom: 0;
	}
	.product-grid .title {
		font-size: 13px;
		font-weight: 400;
		letter-spacing: 0.5px;
		text-transform: capitalize;
		margin: 0 0 10px;
		transition: all 0.3s ease 0s;
		padding: 0px 15px;
		text-overflow: ellipsis;
		white-space: nowrap;
		overflow: hidden;
	}
	.product-grid .title a {
		color: #828282;
	}
	.product-grid .title a:hover {
		color: #ef5777;
	}
	.product-grid:hover .title a {
		color: #ef5777;
	}
	/*.product-grid .price {
		color: rgb(253 126 20);
		font-size: 14px;
		font-family: Montserrat, sans-serif;
		font-weight: 700;
		letter-spacing: 0.6px;
		margin-bottom: 8px;
		text-align: center;
		transition: all 0.3s;
		padding: 0px 20px;
		text-overflow: ellipsis;
		white-space: nowrap;
		overflow: hidden;
	}*/
	.product-grid .price {
		color: rgb(253 126 20);
		font-size: 12px;
		font-family: Montserrat, sans-serif;
		font-weight: 700;
		letter-spacing: 0.6px;
		margin-bottom: 8px;
		text-align: start;
		transition: all 0.3s;
		padding: 0px 15px;
		overflow: hidden;
	}
	.product-grid .price span {
		color: #999;
		font-size: 13px;
		font-weight: 400;
		text-decoration: line-through;
		margin-left: 3px;
		display: inline-block;
	}
	.product-grid .add-to-cart {
		color: #000;
		font-size: 13px;
		font-weight: 600;
	}

	@media only screen and (max-width: 990px) {
		.product-grid {
			margin-bottom: 30px;
		}
	}

	/* Mobile (Small devices, less than 768px) */
	@media only screen and (max-width: 767px) {
		#floatmenu {
			display: block;
		}

		.card-img-top {
			height: 120px !important;
			object-fit: cover;
		}
	}

	/* Tablet (Medium devices, 768px to 1024px) */
	@media only screen and (min-width: 768px) and (max-width: 1024px) {
		#floatmenu {
			display: none;
		}

		.card-img-top {
			height: 80px !important;
			object-fit: cover;
		}
	}

	/* Laptop/Desktop (Large devices, more than 1024px) */
	@media only screen and (min-width: 1025px) {
		#floatmenu {
			display: none;
		}

		.card-img-top {
			height: 150px !important;
			object-fit: cover;
		}
	}

	.product-image a {
		cursor: pointer;
	}

	.fc-scroller {
		height: auto !important;
	}

	.card-text b {
		display: -webkit-box;
		-webkit-line-clamp: 2; /* Batasi ke 2 baris */
		-webkit-box-orient: vertical;
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: normal; /* Pastikan teks bisa membungkus */
	}

	/* ========================================================= */
/* CONTAINER RINGKASAN MONEVA & TLRHP (SERAGAM PROFIL)       */
/* ========================================================= */
.home-dash-card .card-header {
    background: #ffffff;
    border-bottom: 1px solid #eef0f3;
    padding: 12px 18px;
}
.home-dash-title {
    font-size: 16px;
    font-weight: 700;
    color: #102a4a;
    margin: 0;
}
.home-dash-sub {
    font-size: 12px;
    color: #6c757d;
    margin-top: 2px;
}
.home-link-more {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #323d90 !important;
    background: #eef2ff;
    text-decoration: none !important;
    white-space: nowrap;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.home-link-more:hover {
    background: #323d90;
    color: #ffffff !important;
}

/* Filter MONEVA */
.moneva-filter-group {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
}
.moneva-filter-group select {
    height: 31px;
    padding: 2px 24px 2px 10px;
    font-size: 12.5px;
    font-weight: 600;
    color: #1f2d3d;
    border: 1px solid #d8dee6;
    border-radius: 6px;
    background-color: #ffffff;
    width: auto;
}

/* 4 Kartu KPI MONEVA */
.moneva-kpi-box {
    border-radius: 10px;
    padding: 14px 12px;
    text-align: center;
    height: 100%;
    border: 1px solid #e2e8f0;
    border-top-width: 3px;
}
.moneva-kpi-box.is-pagu      { background: #f5f8ff; border-top-color: #2563eb; }
.moneva-kpi-box.is-rencana   { background: #f8feee; border-top-color: #84cc16; }
.moneva-kpi-box.is-realisasi { background: #effdf6; border-top-color: #10b981; }
.moneva-kpi-box.is-deviasi   { background: #fff5f5; border-top-color: #ef4444; }

.moneva-kpi-label {
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.4px;
    text-transform: uppercase;
    margin-bottom: 6px;
}
.moneva-kpi-box.is-pagu .moneva-kpi-label      { color: #1d4ed8; }
.moneva-kpi-box.is-rencana .moneva-kpi-label   { color: #4d7c0f; }
.moneva-kpi-box.is-realisasi .moneva-kpi-label { color: #047857; }
.moneva-kpi-box.is-deviasi .moneva-kpi-label   { color: #dc2626; }

.moneva-kpi-val {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
}
.moneva-kpi-box.is-deviasi .moneva-kpi-val { color: #dc2626; }

.moneva-kpi-pill {
    display: inline-block;
    margin-top: 6px;
    padding: 2px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}
.moneva-kpi-box.is-rencana .moneva-kpi-pill   { background: #ecfccb; color: #3f6212; border: 1px solid #bef264; }
.moneva-kpi-box.is-realisasi .moneva-kpi-pill { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }

/* Blok Komparasi Eselon I */
.moneva-compare-box {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
    margin-top: 14px;
}
.moneva-compare-head {
    background: #102a4a;
    color: #ffffff;
    padding: 9px 15px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.4px;
    text-transform: uppercase;
}
.moneva-uke-title {
    font-size: 11px;
    font-weight: 800;
    color: #102a4a;
    text-align: center;
    margin-bottom: 4px;
    min-height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.moneva-legend {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 14px;
    padding: 8px 12px 12px;
    border-top: 1px solid #f1f5f9;
    font-size: 11px;
    font-weight: 600;
    color: #475569;
}
.moneva-legend-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 5px;
}

/* Tab Switcher TLRHP */
.tlrhp-tab-group {
    display: inline-flex;
    background: #f1f5f9;
    padding: 3px;
    border-radius: 7px;
    gap: 2px;
}
.tlrhp-tab-btn {
    border: none;
    background: transparent;
    padding: 4px 11px;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    transition: all 0.15s ease;
}
.tlrhp-tab-btn.active {
    background: #ffffff;
    color: #102a4a;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

/* Panel TLRHP (Menyesuaikan Screenshot Sekretariat) */
.tlrhp-sub-panel {
    background: #ffffff;
    border: 1px solid #e5e9f0;
    border-radius: 10px;
    padding: 16px;
    height: 100%;
}
.tlrhp-pct-number {
    font-size: 38px;
    font-weight: 800;
    color: #102a4a;
    line-height: 1.1;
    margin: 6px 0;
}
.tlrhp-stat-card {
    background: #ffffff;
    border: 1px solid #e5e9f0;
    border-left-width: 3px;
    border-radius: 10px;
    padding: 12px 14px;
    height: 100%;
}
.tlrhp-stat-card.is-sesuai       { border-left-color: #16a34a; }
.tlrhp-stat-card.is-belum-sesuai { border-left-color: #f59e0b; }
.tlrhp-stat-card.is-belum-tl     { border-left-color: #ef4444; }
.tlrhp-stat-card.is-tptd         { border-left-color: #475569; }
.tlrhp-stat-num {
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
}
.tlrhp-stat-rp {
    font-size: 11.5px;
    color: #475569;
    margin-top: 8px;
    padding-top: 6px;
    border-top: 1px solid #f1f5f9;
    font-weight: 600;
}
.tlrhp-total-box { background: #f4f7fb; border: 1px solid #dce5f2; border-radius: 10px; padding: 14px 18px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-top: 12px; }
@media (min-width: 768px) {
    .home-profile-sticky {
        position: sticky;
        top: 78px;
    }
}
</style>
<?php
if ($users->foto == '0' || $users->foto == '') {
    $foto_user = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
} else {
    $foto_user = $users->foto;
}
?>

<!-- <div id="floatmenu" class="label label-inverse dnone">
	<button type="button" class="btn btn-block btn-default mb-1 mt-0" id="section-calendar" title="Kalender Kegiatan" ><i class="fa fa-calendar"></i></button>
	<button type="button" class="btn btn-block btn-default mb-1 mt-0" id="section-reminder" title="Reminder"><i class="far fa-bell"></i></button>
	<button type="button" class="btn btn-block btn-default mb-1 mt-0" id="section-wallet" title="Wallet Perjadin"><i class="fas fa-wallet"></i></button>
	<button type="button" class="btn btn-block btn-default mb-1 mt-0" id="section-announcement" title="Pengumuman"><i class="fa fa-bullhorn"></i></button>
	<button type="button" class="btn btn-block btn-default mb-0 mt-0" id="section-log-change" title="Log Perubahan"><i class="fas fa-wrench"></i></button>
</div> -->
<section class="content">
	<div class="container-fluid">
		<div class="row">
            <div class="col-md-3 d-flex flex-column">
                <!-- <div class="rounded-xl d-flex pr-3 text-white mb-3" style="background:#666cff">
                    <img class="char-image" src="<?php echo base_url(); ?>uploads/image/character1.png">
                    <h6 class="align-self-center text-center mb-0"><b class="ffRoboto fw400">Hallo <b class="ffSystemUi"><?=$users->nama?></b>, selamat datang di aplikasi SIMWAS. Yuk pantau aktivitasmu disini.</b></h6>
                </div> -->

                <div class="card rounded-xl shadow-none border bt-primary2 mb-3 home-profile-sticky" style="min-height: 560px;">
					<div class="card-body p-4 d-flex flex-column">
						
						<!-- Bagian Atas: Foto Profil, Nama & Badge Jabatan -->
						<div class="text-center pb-3 border-bottom">
							<div class="mb-3">
								<img class="img-circle elevation-1"
									src="<?= $foto_user ?>"
									alt="User profile picture"
									style="width: 110px; height: 110px; object-fit: cover; border: 3px solid #e9ecef; padding: 3px; background: #fff;">
							</div>
							<h5 class="ffSystemUi fw600 mb-1" style="font-size: 18px; color: #1f2d3d;">
								<?= !empty($users->nama) ? $users->nama : '-' ?>
							</h5>
							<?php if (!empty($users->nip)): ?>
								<div class="text-muted ffRoboto mb-2" style="font-size: 13px; letter-spacing: 0.5px;">
									NIP. <?= $users->nip ?>
								</div>
							<?php endif; ?>
							<div class="mt-2">
								<span class="badge badge-primary bg-primary2 px-3 py-2 ffSystemUi"
									style="font-size: 12.5px; font-weight: 500; white-space: normal; line-height: 1.4; border-radius: 20px;">
									<?= !empty($users->jabatan) ? $users->jabatan : '-' ?>
								</span>
							</div>
						</div>

						<!-- Bagian Tengah: Daftar Detail Kepegawaian Vertikal -->
						<div class="py-3 flex-grow-1">
							<ul class="list-group list-group-unbordered ffRoboto fs14 mb-0">
								<li class="list-group-item px-0 py-2 border-0 border-bottom" style="border-bottom: 1px dashed #e9ecef !important;">
									<small class="text-muted d-block mb-1">
										<i class="fas fa-building mr-1 text-primary"></i> Satuan Kerja
									</small>
									<span class="fw600 text-dark" style="font-size: 13.5px;">
										<?= !empty($users->satuan_kerja) ? $users->satuan_kerja : '-' ?>
									</span>
								</li>

								<li class="list-group-item px-0 py-2 border-0 border-bottom" style="border-bottom: 1px dashed #e9ecef !important;">
									<small class="text-muted d-block mb-1">
										<i class="fas fa-users mr-1 text-primary"></i> Tim Kerja
									</small>
									<span class="fw600 text-dark" style="font-size: 13.5px;">
										<?= !empty($users->tim_kerja) ? $users->tim_kerja : '-' ?>
									</span>
								</li>

								<li class="list-group-item px-0 py-2 border-0 border-bottom" style="border-bottom: 1px dashed #e9ecef !important;">
									<small class="text-muted d-block mb-1">
										<i class="fas fa-award mr-1 text-primary"></i> Pangkat / Golongan
									</small>
									<span class="fw600 text-dark" style="font-size: 13.5px;">
										<?= !empty($users->pangkat) ? $users->pangkat : '-' ?>
										<?= !empty($users->golongan) ? ' - ' . $users->golongan : '' ?>
									</span>
								</li>

								<?php if (!empty($users->email)): ?>
								<li class="list-group-item px-0 py-2 border-0 border-bottom" style="border-bottom: 1px dashed #e9ecef !important;">
									<small class="text-muted d-block mb-1">
										<i class="fas fa-envelope mr-1 text-primary"></i> Email
									</small>
									<span class="fw600 text-dark" style="font-size: 13px; word-break: break-all;">
										<?= $users->email ?>
									</span>
								</li>
								<?php endif; ?>

								<li class="list-group-item px-0 py-2 border-0">
									<small class="text-muted d-block mb-1">
										<i class="fas fa-check-circle mr-1 text-success"></i> Status Akun
									</small>
									<span class="badge badge-success px-2 py-1" style="font-size: 12px;">Aktif</span>
								</li>
							</ul>
						</div>

						<!-- Bagian Bawah: Tombol Aksi Cepat -->
						<div class="mt-auto pt-3 border-top">
							<a href="<?= site_url('profil') ?>" class="btn btn-primary bg-primary2 btn-sm btn-block rounded-pill py-2 ffSystemUi fw600 mb-2">
								<i class="fas fa-user-edit mr-1"></i> Kelola Profil Saya
							</a>
							<div class="text-center text-muted mt-2" style="font-size: 12px;">
								<i class="far fa-calendar-alt mr-1"></i> <?= date('d F Y') ?>
							</div>
						</div>

					</div>
				</div>

                <!-- <div class="card rounded-xl shadow-none border ffRoboto text-white" style="background-image: url('https://st.depositphotos.com/17620692/59909/v/450/depositphotos_599092178-stock-illustration-dark-red-abstract-background-geometry.jpg');">
                    <div class="card-header border-white" style="background:#2c2c2c4a;">
                        <h5 class="card-title fs16 mb-0 mt-1 ffSystemUi fw800">
							<i class="fas fa-fingerprint mr-2"></i>Presensi APIK
						</h5>
                        <div class="card-tools">
                            <div class="row">
							    <div class="col-sm-12">
                                    <h5 class="fs16 mb-0 mt-1 mr-2 ffSystemUi fw800"><?=tanggal7(date('Y-m-d'))?></h5>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="card-body py-3" style="background:#2c2c2c4a;">
						<div class="row">
							<div class="col-sm-12">
                                <div class="content-presensi" id="content-presensi">

								</div>
                            </div>
						</div>
					</div>
				</div> -->

				<!-- <div class="card rounded-xl shadow-none border ffRoboto">
                    <div class="card-header">
                        <h5 class="fs16 mb-0 mt-1 ffSystemUi fw600 card-title"><i class="fa fa-clock-o mr-2"></i>Informasi Jam Pelajaran</h5>
						<div class="card-tools">
							<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($tahun) ? $tahun : date('Y')),'', "id='tahun-diklat' class='form-control form-control-sm'")?>
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button> 
						</div>
                    </div>
					<div class="card-body">
                        <div id="content-diklat"></div>
					</div>
				</div> -->

                <!-- <div class="card rounded-xl shadow-none border bt-reminder ffRoboto">
                    <div class="card-header">
                        <h5 class="fs16 mb-0 ffSystemUi d-flex text-danger card-title fw600"><span class="mr-2 box-alert alert-danger"></span>Reminder</h5>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
						</div>
                    </div>
					<div class="card-body p-3" style="max-height: 500px;overflow: auto;">
                        <div id="content-reminder"></div>
                    </div>
                </div> -->

				<!-- <div class="card rounded-xl shadow-none border ffRoboto">
                    <div class="card-header">
                        <h5 class="fs16 mb-0 ffSystemUi card-title fw600"><i class="fa fa-dropbox mr-2"></i>Aset Yang Dipinjam</h5>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
						</div>
                    </div>
					<div class="card-body p-0">
                        <div id="content-bmn"></div>
					</div>
				</div> -->

			</div>
			<?php if (false): ?>
		    <!-- <div class="col-sm-6">
				<div id="section-center">
					 <div class="card rounded-xl shadow-none border ffRoboto">
						<div class="card-header">
							<h5 class="fs16 mb-0 ffSystemUi fw600 card-title"><i class="fa fa-th-large mr-2"></i>Shortcut Menu</h5>
							<div class="card-tools">
								<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
							</div>
						</div>
						<div class="card-body px-3 pt-3 pb-0">
                        	<div id="content-shortcut"></div>
						</div>
					</div> -->

					<!-- <div class="card rounded-xl shadow-none border ffRoboto">
						<div class="card-header">
							<h5 class="fs16 mb-0 ffSystemUi fw600 card-title"><i class="fa fa-calendar-alt mr-2"></i>Kalender Aktivitas</h5>
							<div class="card-tools">
								<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
							</div>
						</div>
						<div class="card-body p-3">
							<div class="row">
								<div class="col-lg-3">
									 <h5 class="fs14"><i class="fa fa-calendar-o mr-2"></i>Periode</h5> 
									 <hr class="hr-dash mt-0">
									<?=form_dropdown('bulan',$list_bulan,set_value('bulan',isset($bulan) ? $bulan : date('m')),'', "id='bulan-calendar' class='form-control form-control-sm mb-2'")?>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($tahun) ? $tahun : date('Y')),'', "id='tahun-calendar' class='form-control form-control-sm'")?>
									<input type="hidden" value="3" id="kategori-calendar" />
									<br>
									 <h5 class="fs14"><i class="fa fa-angle-double-right mr-2"></i>Tipe Pengawasan</h5>
									<hr class="hr-dash mt-0">
									<?php
									foreach ($list_tipe_pengawasan as $row_tipe) {
										if ($row_tipe->nama == 'Audit') { 
											$bg_tipe = '#666cff'; 
											$ft_color = 'white';
										} else if ($row_tipe->nama == 'Reviu') { 
											$bg_tipe = '#26c6f9'; 
											$ft_color = 'white';
										} else if ($row_tipe->nama == 'Evaluasi') { 
											$bg_tipe = '#444'; 
											$ft_color = 'white';
										} else if ($row_tipe->nama == 'Pemantauan/Monitoring') { 
											$bg_tipe = '#ff4d49'; 
											$ft_color = 'white';
										} else if ($row_tipe->nama == 'Non Audit') { 
											$bg_tipe = '#72e128'; 
											$ft_color = 'white';
										} else if ($row_tipe->nama == 'Pengawasan Lainnya') { 
											$bg_tipe = '#fdb528'; 
											$ft_color = 'white';
										} else { 
											$bg_tipe = ''; 
											$ft_color = '';
										}
										?>
										<span class="badge badge-default fs14 d-block text-left mb-2" style="background:<?=$bg_tipe?>;color:<?=$ft_color?>;border:1px <?=$bg_tipe?>;"><i class="fa fa-dot-circle-o mr-2"></i><?=$row_tipe->nama?></span>
										<?php
									}
									?> 
									<div class="mt-4"> 
										<h5 class="fs14"><i class="fa fa-info-circle mr-2"></i>Keterangan Hari</h5>
										<hr class="hr-dash mt-0">

										<span class="badge badge-default fs14 d-block text-left mb-2"
											style="background:#ffeaea;color:red;border:1px solid #ffeaea;">
											<i class="fa fa-circle mr-2" style="color: white;"></i>Hari Libur Nasional
										</span>

										<span class="badge badge-default fs14 d-block text-left mb-2"
											style="background:#ffff00cf;color:#221b03;border:1px solid #ffff00cf;">
											<i class="fa fa-circle mr-2" style="color: white;"></i>Hari Peringatan
										</span>
									</div>
								</div>
								<div class="col-sm-9">
									<div id="content-calendar"></div>
								</div>
								<div class="col-sm-12">
									<div class="row">
										<div class="col-sm-12 mb-3">
											 <div class="d-flex">
												<button type="button" class="btn btn-sm btn-action btn-block w-25 mt-3 ffRoboto change-penugasan-today">Hari Ini <b class="count-penugasan-1 ffSystemUi fw600">(<?=$penugasan1?>)</b></button>
												<button type="button" class="btn btn-sm btn-action btn-block w-25 ml-2 mt-3 ffRoboto change-penugasan-tomorow">Yang Akan Datang <b class="count-penugasan-2 ffSystemUi fw600">(<?=$penugasan2?>)</b></button>
												<button type="button" class="btn btn-sm btn-action btn-block w-25 ml-2 mt-3 ffRoboto format-st-selected change-penugasan-month">Bulan Dipilih <b class="count-penugasan-3 ffSystemUi fw600">(<?=$penugasan3?>)</b></button>
												<?php
												if ($this->auth->user_id() == 1 || $this->auth->role_id() == 6 || $this->auth->role_id() == 9 || $this->auth->user_id() == 192 || $users->ttd_st == 1) {
													?>
													<button type="button" class="btn btn-sm btn-action btn-block w-25 ml-2 mt-3 ffRoboto change-penugasan-approve">Persetujuan ST <b class="count-penugasan-4 ffSystemUi fw600">(<?=$penugasan4?>)</b></button>
													<?php
												}
												?>
											</div> 
										</div>
										<div class="col-sm-12" style="max-height:350px;overflow:auto;">
											<div id="content-penugasan"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div id="content-center"></div>
				
				<div id="section-bottom">
					<div class="row">
						<div class="col-sm-6">
							 <div class="card rounded-xl shadow-none border ffRoboto">
								<div class="card-header">
									<h5 class="fs16 mb-0 ffSystemUi card-title fw600"><i class="fas fa-bullhorn mr-2"></i>Pengumuman</h5>
									<div class="card-tools">
										<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
									</div>
								</div>
								<div class="card-body" style="overflow: auto;max-height: 500px;">
									<div id="content-announcement"></div>
								</div>
							</div> 
						</div>
						<div class="col-sm-6">
							 <div class="card rounded-xl shadow-none border ffRoboto">
								<div class="card-header">
									<h5 class="fs16 mb-0 ffSystemUi card-title fw600"><i class="fas fa-wrench mr-2"></i>Log Perubahan</h5>
									<div class="card-tools">
										<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
									</div>
								</div>
								<div class="card-body" style="overflow: auto;max-height: 500px;">
									<div id="content-log-change"></div>
								</div>
							</div>
						</div>
					</div>
				</div>

				 <div class="card rounded-xl shadow-none border ffRoboto content-news-header">
					<div class="card-header">
						<h5 class="fs16 mb-0 ffSystemUi fw600 card-title"><i class="fa fa-newspaper-o mr-2"></i>Artikel / Berita (Website Itjen)</h5>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
						</div>
					</div>
					<div class="card-body p-3">
						<div class="row ffRoboto fs14" id="content-news"></div>
						<div class="text-center mt-3">
							<button id="load-more" class="btn btn-sm btn-default">Load More</button>
						</div>
					</div>
				</div> -->
            <!-- </div>

            <div class="col-md-3 d-flex flex-column"> -->

                <!-- <div class="card rounded-xl shadow-none border ffRoboto text-white" style="background-image: url('https://img.freepik.com/free-vector/gradient-dynamic-wavy-background_23-2149110439.jpg');">
                    <div class="card-header border-white">
                        <h5 class="card-title fs16 mb-0 mt-1 ffSystemUi fw800"><i class="fas fa-wallet fa-lg mr-2"></i>Wallet Perjadin</h5>
                        <div class="card-tools">
                            <div class="row">
							    <div class="col-sm-6">
                                    <?=form_dropdown('bulan',$list_bulan,set_value('bulan',isset($bulan) ? $bulan : date('m')),'', "id='bulan-wallet' class='form-control form-control-sm bg-transparent text-white'")?>
                                </div>
							    <div class="col-sm-6">
							        <?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($tahun) ? $tahun : date('Y')),'', "id='tahun-wallet' class='form-control form-control-sm bg-transparent text-white'")?>
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="card-body py-3">
						<div class="row">
							<div class="col-sm-12 mb-1">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="content-wallet" id="content-wallet">
                                            <!-- Isi Konten Wallet
                                        </div>
                                        <input type="hidden" id="show-money-val" value="0"/>
							        </div>
                                </div>
                            </div>
						</div>
					</div>
				</div> -->

				<!--<div class="card rounded-xl shadow-none border ffRoboto flex-grow-1">
					<div class="card-header p-2">
						<h5 class="fs16 mb-0 ffSystemUi pb-3 pt-2 px-3 fw600">
							<i id="icon-note-back" class="fa fa-arrow-left cpointer mr-2 dnone" title="Kembali"></i><i id="icon-note-default" class="fa fa-sticky-note-o mr-2"></i><span id="title-note">Sticky Notes</span>
							<span class="float-right">
								<i class="fa fa-file-text-o cpointer history-sticky-note" title="Sticky Notes Closed"></i>
								<i class="fas fa-plus cpointer add-sticky-note ml-2" title="Tambah Sticky Notes"></i>
							</span>
						</h5>
						<div class="form-inline">
							<div class="input-group w-100" data-widget="sidebar-search" style="background:#eeeeee;border-radius: 5px;">
								<input class="form-control form-control-sidebar border-0" id="search-content" type="search" placeholder="Search" aria-label="Search" style="background:#eeeeee;">
								<div class="input-group-append">
									<button class="btn btn-sidebar search-note">
										<i class="fas fa-search fa-fw"></i>
									</button>
								</div>
							</div>
						</div>
					</div>

					<div class="card-body pb-0 pt-2 px-2 ffSystemUi" style="overflow: auto; max-height: 250px;">
						<div class="content-sticky-note" id="content-sticky-note"></div>
					</div>
				</div>


				<div class="text-center mt-auto pt-2 mb-3">
					<img src="<?=base_url()?>assets/simwas-assets/dist/img/illustration-pasti-2.png"
						style="max-height: 175px; width: auto; max-width: 75%; object-fit: contain;">
					<h5 class="mt-2 mb-1 fw800 ffSystemUi">Online Support</h5>
					<h6 class="fs14 mt-0 mb-2 fw200 ffSystemUi" style="font-size: 13px;">Butuh bantuan? silahkan hubungi kami disini</h6>
					<div>
						<a href="javascript:void(0);" onclick="alert('Fitur Bantuan WhatsApp sedang dalam tahap persiapan.'); return false;" class="btn btn-sm btn-default ffSystemUi fw600 rounded-pill mx-1 mb-1">
							<i class="fa fa-lg fa-whatsapp mr-1 text-success"></i> WhatsApp
						</a>
						<a href="mailto:sekretariatinspektoratjenderal@gmail.com" class="btn btn-sm btn-default ffSystemUi fw600 rounded-pill mx-1 mb-1" title="sekretariatinspektoratjenderal@gmail.com">
							<i class="fa fa-envelope mr-1 text-danger"></i> Email
						</a>
					</div>
					<div class="mt-1">
						<small class="text-muted ffSystemUi" style="font-size: 11px; word-break: break-all;">sekretariatinspektoratjenderal@gmail.com</small>
					</div>
				</div>-->

			</div>
<?php endif; ?>

<div class="col-md-9 d-flex flex-column">

    <!-- ======================================================= -->
    <!-- CONTAINER 1: RINGKASAN DASHBOARD MONEVA                 -->
    <!-- ======================================================= -->
    <div class="card rounded-xl shadow-none border ffRoboto mb-3 home-dash-card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
            <div>
                <h5 class="home-dash-title ffSystemUi">
                    <i class="fas fa-chart-bar mr-2 text-primary"></i>Dashboard MONEVA
                </h5>
                <div class="home-dash-sub">Ringkasan pagu, rencana penyerapan, realisasi anggaran, dan komparasi Eselon I</div>
            </div>

            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                <div class="moneva-filter-group">
                    <select id="home-moneva-bulan" class="form-control form-control-sm" title="Filter Bulan"></select>
                    <select id="home-moneva-minggu" class="form-control form-control-sm" title="Filter Tanggal / Periode"></select>
                    <select id="home-moneva-tahun" class="form-control form-control-sm" title="Filter Tahun"></select>
                </div>
                <a href="<?= site_url('moneva_sso') ?>" class="home-link-more">
                    Lebih Lanjut <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="card-body p-3">
            <div id="home-moneva-loading" class="text-center py-4 text-muted" style="font-size: 13px;">
                <i class="fas fa-spinner fa-spin mr-1"></i> Memuat data MONEVA...
            </div>

            <div id="home-moneva-error" class="alert alert-light border text-muted mb-0 d-none" style="font-size: 13px;"></div>

            <div id="home-moneva-content" class="d-none">
                <!-- 4 KARTU KPI MONEVA -->
                <div class="row">
                    <div class="col-sm-6 col-xl-3 mb-2">
                        <div class="moneva-kpi-box is-pagu">
                            <div class="moneva-kpi-label">Total Pagu Anggaran</div>
                            <div class="moneva-kpi-val" id="mv-total-pagu">Rp 0</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3 mb-2">
                        <div class="moneva-kpi-box is-rencana">
                            <div class="moneva-kpi-label">Rencana Penyerapan</div>
                            <div class="moneva-kpi-val" id="mv-total-rencana">Rp 0</div>
                            <span class="moneva-kpi-pill" id="mv-rencana-persen">0%</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3 mb-2">
                        <div class="moneva-kpi-box is-realisasi">
                            <div class="moneva-kpi-label">Realisasi Anggaran</div>
                            <div class="moneva-kpi-val" id="mv-total-realisasi">Rp 0</div>
                            <span class="moneva-kpi-pill" id="mv-realisasi-persen">0%</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3 mb-2">
                        <div class="moneva-kpi-box is-deviasi">
                            <div class="moneva-kpi-label">Rata-Rata Deviasi</div>
                            <div class="moneva-kpi-val" id="mv-total-deviasi">0%</div>
                        </div>
                    </div>
                </div>

                <!-- KOMPARASI ANTAR UNIT ESELON I -->
                <div class="moneva-compare-box">
                    <div class="moneva-compare-head">
                        <i class="fas fa-chart-column mr-2"></i>Komparasi Antar Unit Eselon I
                    </div>
                    <div class="p-3">
                        <div class="row" id="home-moneva-ukes"></div>
                    </div>
                    <div class="moneva-legend">
                        <span><i class="moneva-legend-dot" style="background:#00acc1;"></i>PAGU ANGGARAN (100%)</span>
                        <span><i class="moneva-legend-dot" style="background:#84cc16;"></i>RENCANA PENYERAPAN</span>
                        <span><i class="moneva-legend-dot" style="background:#10b981;"></i>REALISASI ANGGARAN</span>
                        <span><i class="moneva-legend-dot" style="background:#ef4444;"></i>DEVIASI (MINUS)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================= -->
    <!-- CONTAINER 2: RINGKASAN DASHBOARD TLRHP                  -->
    <!-- ======================================================= -->
    <div class="card rounded-xl shadow-none border ffRoboto mb-3 home-dash-card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
            <div>
                <h5 class="home-dash-title ffSystemUi">
                    <i class="fas fa-balance-scale mr-2 text-primary"></i>Dashboard TLRHP
                </h5>
                <div class="home-dash-sub" id="home-tlrhp-subtitle">Rekap data penyelesaian tindak lanjut rekomendasi hasil pengawasan</div>
            </div>

            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                <div class="tlrhp-tab-group" id="home-tlrhp-tabs">
                    <button type="button" class="tlrhp-tab-btn active" data-kategori="eksternal_bpk">Eksternal (BPK)</button>
                    <button type="button" class="tlrhp-tab-btn" data-kategori="internal">Internal</button>
                    <button type="button" class="tlrhp-tab-btn" data-kategori="eksternal_bpkp">BPKP</button>
                </div>
                <?php if ($this->auth->has_permission('Tlhp.Tlhp.Index')) : ?>
					<a href="<?= site_url('tlhp') ?>" id="home-tlrhp-more" class="home-link-more">
						Lebih Lanjut <i class="fas fa-arrow-right"></i>
					</a>
				<?php endif; ?>
            </div>
        </div>

        <div class="card-body p-3">
            <div id="home-tlrhp-loading" class="text-center py-4 text-muted" style="font-size: 13px;">
                <i class="fas fa-spinner fa-spin mr-1"></i> Memuat data TLRHP...
            </div>

            <div id="home-tlrhp-empty" class="text-center py-4 d-none">
                <p class="text-muted mb-3" id="home-tlrhp-empty-msg" style="font-size: 13.5px;"></p>
                <a href="<?= site_url('tlhp') ?>" class="btn btn-sm btn-outline-primary">Buka Portal TLRHP</a>
            </div>

            <div id="home-tlrhp-content" class="d-none">
                <div class="row mb-3">
                    <!-- GRAFIK DONUT HIGHCHARTS -->
                    <div class="col-lg-7 mb-3 mb-lg-0">
                        <div class="tlrhp-sub-panel">
                            <div class="font-weight-bold mb-2" style="font-size: 13.5px; color: #102a4a;">
                                <i class="fas fa-chart-pie mr-1 text-primary"></i> Statistik Penyelesaian Rekomendasi
                            </div>
                            <div id="home-tlrhp-chart" style="height: 230px; width: 100%;"></div>
                        </div>
                    </div>

                    <!-- PANEL PERSENTASE -->
                    <div class="col-lg-5">
                        <div class="tlrhp-sub-panel d-flex flex-column justify-content-center">
                            <div class="text-uppercase font-weight-bold text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                                <i class="fas fa-chart-line mr-1"></i> Persentase Penyelesaian
                            </div>
                            <div class="tlrhp-pct-number" id="tl-persentase">0%</div>
                            <div class="text-muted mb-3" style="font-size: 12.5px;">
                                Capaian penyelesaian rekomendasi (Sesuai &amp; TPTD)
                            </div>
                            <div class="pt-3 border-top">
                                <div class="text-muted" style="font-size: 11.5px;">Total rekomendasi telah selesai</div>
                                <div class="font-weight-bold text-success" style="font-size: 16px;" id="tl-selesai-text">0 Rekomendasi</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4 KARTU STATUS -->
                <div class="row">
                    <div class="col-sm-6 col-xl-3 mb-2">
                        <div class="tlrhp-stat-card is-sesuai">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="text-muted font-weight-bold" style="font-size: 12px;">Sesuai</div>
                                    <div class="tlrhp-stat-num" id="tl-sesuai-jml">0</div>
                                    <div class="text-muted" style="font-size: 11.5px;">Rekomendasi</div>
                                </div>
                                <i class="fas fa-check-circle text-success" style="font-size: 18px;"></i>
                            </div>
                            <div class="tlrhp-stat-rp" id="tl-sesuai-rp">Rp 0</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-3 mb-2">
                        <div class="tlrhp-stat-card is-belum-sesuai">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="text-muted font-weight-bold" style="font-size: 12px;">Belum Sesuai</div>
                                    <div class="tlrhp-stat-num" id="tl-bs-jml">0</div>
                                    <div class="text-muted" style="font-size: 11.5px;">Rekomendasi</div>
                                </div>
                                <i class="fas fa-exclamation-circle text-warning" style="font-size: 18px;"></i>
                            </div>
                            <div class="tlrhp-stat-rp" id="tl-bs-rp">Rp 0</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-3 mb-2">
                        <div class="tlrhp-stat-card is-belum-tl">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="text-muted font-weight-bold" style="font-size: 12px;">Belum Ditindaklanjuti</div>
                                    <div class="tlrhp-stat-num" id="tl-btl-jml">0</div>
                                    <div class="text-muted" style="font-size: 11.5px;">Rekomendasi</div>
                                </div>
                                <i class="far fa-clock text-danger" style="font-size: 18px;"></i>
                            </div>
                            <div class="tlrhp-stat-rp" id="tl-btl-rp">Rp 0</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-3 mb-2">
                        <div class="tlrhp-stat-card is-tptd">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="text-muted font-weight-bold" style="font-size: 12px;">Tidak Dapat Ditindaklanjuti</div>
                                    <div class="tlrhp-stat-num" id="tl-tptd-jml">0</div>
                                    <div class="text-muted" style="font-size: 11.5px;">Rekomendasi</div>
                                </div>
                                <i class="fas fa-ban text-secondary" style="font-size: 18px;"></i>
                            </div>
                            <div class="tlrhp-stat-rp" id="tl-tptd-rp">Rp 0</div>
                        </div>
                    </div>
                </div>

                <!-- TOTAL & TOMBOL RINCIAN -->
                <div class="tlrhp-total-box">
                    <div>
                        <div class="text-uppercase font-weight-bold text-muted" style="font-size: 11px;">Total Seluruh Rekomendasi</div>
                        <div class="d-flex flex-wrap align-items-baseline" style="gap: 10px;">
                            <span style="font-size: 20px; font-weight: 800; color: #102a4a;" id="tl-total-jml">0 Rekomendasi</span>
                            <span style="font-size: 13px; font-weight: 700; color: #475569;" id="tl-total-rp">Rp 0</span>
                        </div>
                    </div>
                    <!-- <a href="<?= site_url('tlhp/tlhp/bpk') ?>" id="tl-detail-btn" class="btn btn-sm font-weight-bold px-3" style="background: #102a4a; color: #ffffff; border-radius: 7px;">
                        <i class="fas fa-search mr-1"></i> Lihat Seluruh Rincian
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</section>
<button class="scroll-to-top pb-1" id="scrollToTopBtn" onclick="scrollToTop()">↑</button>
<?php
if ($post_modal) {
	?>
	<div class="modal fade" id="survey_modal">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title"><b><?=$post_modal->title?></b></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body p-0">
				</div>
				<div class="modal-footer justify-content-between">
					<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
				</div>
			</div>
		</div>
	</div>
	<?php
}
?>
<script type="text/javascript">
    function placeholderList(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-0 m-0 p-0" style="padding: 10px;">';
		loading += '<div class="ph-col-12 mb-0 mt-2">';
		loading += '<div class="ph-picture mb-0"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';

        loading += '<div class="ph-col-12 mb-0 mt-2">';
		loading += '<div class="ph-picture mb-0"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';

		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

    function placeholderAnggaran(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-0 m-0 p-0" style="padding: 10px;">';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
        loading += '<div class="ph-col-12 mb-0 mt-2">';
		loading += '<div class="ph-picture mb-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

    function placeholderWallet(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-0 m-0 p-0">';
		loading += '<div class="ph-col-12 p-0 m-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-2"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

    function placeholderDiklat(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-0 m-0 p-0">';
		loading += '<div class="ph-col-12 p-0 m-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-2"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

        loading += '<div class="ph-item border-0 my-2 p-0">';
		loading += '<div class="ph-col-12 p-0 m-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-8 big mt-2"></div>';
		loading += '<div class="ph-col-2 big mt-2 ml-2"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

        loading += '<div class="ph-item border-0 my-2 p-0">';
		loading += '<div class="ph-col-12 p-0 m-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-8 big mt-2"></div>';
		loading += '<div class="ph-col-2 big mt-2 ml-2"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

        loading += '<div class="ph-item border-0 mt-2 mb-0 p-0">';
		loading += '<div class="ph-col-12 p-0 m-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-8 big mt-2"></div>';
		loading += '<div class="ph-col-2 big mt-2 ml-2"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	function placeholderPosts(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 px-0 pt-0 pb-2">';
		loading += '<div class="ph-item m-0 p-0 pt-4">';

		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';

		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';

		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';

		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	function placeholderLine(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';

		loading += '<div class="ph-item border-0 m-0 p-0">';
		loading += '<div class="ph-col-12 p-0 m-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-2"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

		loading += '<div class="ph-item border-0 m-0 p-0">';
		loading += '<div class="ph-col-12 p-0 m-0">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mb-3"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	function loadContentPostModal(post_id) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/post_content_modal',
			data: {
				post_id: post_id, 
				pegawai_id: '<?=$pegawai_id?>', 
			},
			dataType: 'html',
			success: function (data) {
				$('#activator').html(data);
			}
		});
	}
	
	function loadContentCalendar() {
        var tahun = $('#tahun-calendar').val();
        var bulan = $('#bulan-calendar').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/calendar_penugasan',
			dataType: 'html',
			data: {
				tahun: tahun, 
				bulan: bulan, 
				pegawai_id: '<?=$pegawai_id?>', 
			},
			beforeSend: function() {
				// placeholderList("content-calendar");
			},
			success: function(dt) {
				$('#content-calendar').html(dt);
			}
		});
	}

	function loadContentPenugasan() {
		var kategori = $('#kategori-calendar').val();
		var tahun    = $('#tahun-calendar').val();
        var bulan    = $('#bulan-calendar').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/daftar_penugasan',
			dataType: 'html',
			data: {
				tahun: tahun, 
				bulan: bulan, 
				kategori: kategori, 
				pegawai_id: '<?=$pegawai_id?>', 
			},
			beforeSend: function() {
				placeholderList("content-penugasan");
			},
			success: function(dt) {
				$('#content-penugasan').html(dt);
			}
		});
	}

	function loadContentModalST(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/'+btoa(internal_id),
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
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	let offset  = 0; 
    const limit = 3; 

    function loadContentNews() {
        var tahun  = 'ALL';
        var bulan  = 'ALL';
        var tipe   = 'BERITA';
        var status = '1';
		
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/portal_berita',
			dataType: 'json',
			data: {
				tahun: tahun, 
				bulan: bulan, 
				tipe: tipe, 
				status: status, 
				offset: offset, 
				limit: limit, 
			},
			// beforeSend: function() {
			// 	placeholderList("content-news");
			// },
			success: function(response) {
				if (response.length > 0) {
                    response.forEach(news => {
                        const newsHTML = `
                            <div class="col-6 col-md-4">
                                <div class="card mb-4 shadow-none border">
                                    <img class="card-img-top rounded-top" src="${news.thumbnail}" style="width: 100%; display: block;">
                                    <div class="card-body p-3">
                                        <p class="card-text mb-1 cpointer open-posts" title="${news.title}" id="${news.id}">
                                            <b class="ffSystemUi fs14">${news.title}</b>
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center float-right mt-2">
                                            <small class="text-muted">${news.published_at}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        $("#content-news").append(newsHTML);
                    });

                    offset += limit;
                }

                // Sembunyikan tombol jika tidak ada berita lagi
                if (response.length < limit) {
                    $("#load-more").hide();
                }
			}
		});
	}

    function loadContentReminder() {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/reminder',
			dataType: 'html',
			data: {
				pegawai_id: '<?=$pegawai_id?>', 
			},
			beforeSend: function() {
				placeholderList("content-reminder");
			},
			success: function(dt) {
                setTimeout(function() {
				    $('#content-reminder').html(dt);
		        }, 500);
			}
		});
	}

    function loadContentWallet() {
        var tahun = $('#tahun-wallet').val();
        var bulan = $('#bulan-wallet').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/wallet',
			dataType: 'html',
			data: {
				tahun: tahun, 
				bulan: bulan, 
				pegawai_id: '<?=$pegawai_id?>', 
			},
			beforeSend: function() {
				placeholderWallet("content-wallet");
			},
			success: function(dt) {
                setTimeout(function() {
                    $('#content-wallet').html(dt);
		        }, 500);
			}
		});
    }

    function loadContentAnggaran() {
        var tahun = '<?=$tahun?>';
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/anggaran',
			dataType: 'html',
			data: {
				tahun: tahun, 
			},
			beforeSend: function() {
				placeholderAnggaran("content-anggaran");
			},
			success: function(dt) {
                setTimeout(function() {
				    $('#content-anggaran').html(dt);
		        }, 500);
			}
		});
    }

    function loadContentDiklat() {
        var tahun = $('#tahun-diklat').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/diklat',
			dataType: 'html',
			data: {
				tahun: tahun, 
				pegawai_id: '<?=$pegawai_id?>', 
			},
			beforeSend: function() {
				placeholderDiklat("content-diklat");
			},
			success: function(dt) {
                setTimeout(function() {
				    $('#content-diklat').html(dt);
		        }, 500);
			}
		});
    }

    function loadContentPresensi() {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/presensi',
			dataType: 'html',
			data: {
				pegawai_id: '<?=$pegawai_id?>', 
			},
			beforeSend: function() {
				placeholderWallet("content-presensi");
			},
			success: function(dt) {
                setTimeout(function() {
				    $('#content-presensi').html(dt);
		        }, 500);
			}
		});
    }

	function loadContentStickyNote() {
		var search = $('#search-content').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/sticky_note',
			dataType: 'html',
			data: {
				pegawai_id: '<?=$pegawai_id?>', 
				close: 0, 
				search: search, 
			},
			beforeSend: function() {
				placeholderList("content-sticky-note");
			},
			success: function(dt) {
				$('#title-note').html('Sticky Notes');
				$('#icon-note-default').show();
				$('#icon-note-back').hide();
				$('.history-sticky-note').show();
				$('#content-sticky-note').html(dt);
			}
		});
	}

	function loadContentStickyNoteHistori() {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/sticky_note',
			dataType: 'html',
			data: {
				pegawai_id: '<?=$pegawai_id?>', 
				close: 1, 
				search: null, 
			},
			beforeSend: function() {
				placeholderList("content-sticky-note");
			},
			success: function(dt) {
				$('#title-note').html('Notes Closed');
				$('#icon-note-default').hide();
				$('#icon-note-back').show();
				$('.history-sticky-note').hide();
				$('#content-sticky-note').html(dt);
			}
		});
	}

	function loadFormStickyNote(id) {
		var pegawai_id = '<?=$pegawai_id?>';
		$.ajax({
			url: '<?php echo site_url();?>profil/dashboard/sticky_note_form/'+btoa(pegawai_id)+'/'+btoa(id),
			dataType: 'html',
			success: function (data) {
				$('#activator').html(data);
			}
		});
	}

	function loadDeleteStickyNote(id) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var setuju = confirm('Apakah anda yakin akan menghapus catatan ini?');
		if (setuju==true) {
			$.ajax({
				url: '<?php echo site_url();?>profil/dashboard/sticky_note_delete',
				type: "POST",
				dataType: 'json',
				data: { "id" : id, },
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						loadContentStickyNote();
					}
				}
			});
		}
	}

	function loadCloseStickyNote(id, close) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		if (close == 0) {
			var param = 'membuka kembali';
		} else {
			var param = 'menutup';
		}

		var setuju = confirm('Apakah anda yakin akan '+param+' catatan ini?');
		if (setuju==true) {
			$.ajax({
				url: '<?php echo site_url();?>profil/dashboard/sticky_note_close',
				type: "POST",
				dataType: 'json',
				data: { 
					"id" : id, 
					"close" : close, 
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						loadContentStickyNote();
					}
				}
			});
		}
	}

	function loadPinStickyNote(id, pin) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});
		
		$.ajax({
			url: '<?php echo site_url();?>profil/dashboard/sticky_note_pin',
			type: "POST",
			dataType: 'json',
			data: { 
				"id" : id, 
				"pin" : pin, 
			},
			success: function (dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
					loadContentStickyNote();
				}
			}
		});
	}

	function loadContentPosts(post_id) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/portal_berita_content',
			dataType: 'html',
			data: {
				post_id: post_id, 
			},
			beforeSend: function() {
				$('#section-center').hide();
				$('#section-bottom').hide();
				$('#content-center').show();
				placeholderPosts("content-center");
			},
			success: function(dt) {
				$('#content-center').html(dt);
				$('html, body').animate({
					scrollTop: $("#content-center").offset().top + (-70)
				}, 500);
			}
		});
	}

	function loadContentPostsModal(post_id) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url(); ?>profil/dashboard/portal_berita_content_modal',
			dataType: 'html',
			data: {
				post_id: post_id, 
			},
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
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	function loadContentBmn() {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/peminjaman_bmn',
			dataType: 'html',
			data: {
				pegawai_id: '<?=$pegawai_id?>', 
			},
			beforeSend: function() {
				placeholderDiklat("content-bmn");
			},
			success: function(dt) {
				$('#content-bmn').html(dt);
			}
		});
	}

	function loadContentBmnDetail(id, kategori) {
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/transaksi/peminjaman_content_detail/'+btoa(id)+'/'+btoa(kategori),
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
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	function loadContentShortcut() {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/shortcut',
			dataType: 'html',
			data: {
				users_id: '<?=$users_id?>', 
				pegawai_id: '<?=$pegawai_id?>', 
			},
			beforeSend: function() {
				placeholderLine("content-shortcut");
			},
			success: function(dt) {
				$('#content-shortcut').html(dt);
			}
		});
	}

	function loadContentShortcutManage() {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url(); ?>profil/dashboard/shortcut_manage',
			dataType: 'html',
			data: {
				users_id: '<?=$users_id?>', 
				pegawai_id: '<?=$pegawai_id?>', 
				role_id: '<?=$role_id?>', 
			},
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
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	function loadContentPengumuman() {
		var tahun  = 'ALL';
        var bulan  = 'ALL';
        var tipe   = 'PENGUMUMAN';
        var status = 'ALL';

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/pengumuman',
			dataType: 'html',
			data: {
				tahun: tahun, 
				bulan: bulan, 
				tipe: tipe, 
				status: status, 
			},
			beforeSend: function() {
				placeholderDiklat("content-announcement");
			},
			success: function(dt) {
				$('#content-announcement').html(dt);
			}
		});
	}
	
	function loadContentLogPerubahan() {
		var tahun  = 'ALL';
        var bulan  = 'ALL';
        var tipe   = 'LOG PERUBAHAN';
        var status = 'ALL';

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>profil/dashboard/log_perubahan',
			dataType: 'html',
			data: {
				tahun: tahun, 
				bulan: bulan, 
				tipe: tipe, 
				status: status, 
			},
			beforeSend: function() {
				placeholderDiklat("content-log-change");
			},
			success: function(dt) {
				$('#content-log-change').html(dt);
			}
		});
	}

	function selectedSuratTugasButton(kelas) {
		$('.change-penugasan-today').removeClass("format-st-selected");
		$('.change-penugasan-tomorow').removeClass("format-st-selected");
		$('.change-penugasan-month').removeClass("format-st-selected");
		$('.change-penugasan-approve').removeClass("format-st-selected");

		// $('.count-penugasan-1').html("");
		// $('.count-penugasan-2').html("");
		// $('.count-penugasan-3').html("");
		// $('.count-penugasan-4').html("");

		$('.'+kelas).addClass("format-st-selected");
	}

	function formatRupiah(angka, withDecimals) {
    var num = parseFloat(angka) || 0;
    return 'Rp ' + num.toLocaleString('id-ID', {
        minimumFractionDigits: withDecimals ? 2 : 0,
        maximumFractionDigits: withDecimals ? 2 : 0
    });
}

function loadHomeMoneva(params) {
    params = params || {};
    $('#home-moneva-loading').removeClass('d-none');
    $('#home-moneva-error').addClass('d-none');
    $('#home-moneva-content').addClass('d-none');

    $.ajax({
        type: 'GET',
        url: '<?= site_url("profil/dashboard/moneva_summary") ?>',
        data: params,
        dataType: 'json',
        success: function(res) {
            $('#home-moneva-loading').addClass('d-none');
            if (!res || res.status !== 'ok') {
                $('#home-moneva-error')
                    .text((res && res.message) ? res.message : 'Data MONEVA belum dapat dimuat.')
                    .removeClass('d-none');
                return;
            }

            // Populate dropdown filter Bulan, Tanggal/Minggu, Tahun
            var f = res.filter;
            var $bulan  = $('#home-moneva-bulan').empty();
            var $minggu = $('#home-moneva-minggu').empty();
            var $tahun  = $('#home-moneva-tahun').empty();

            if (f.list_bulan && f.list_bulan.length > 0) {
                f.list_bulan.forEach(function(item) {
                    $bulan.append($('<option>', {
                        value: item.value,
                        text: item.label,
                        selected: parseInt(item.value, 10) === parseInt(f.bulan, 10)
                    }));
                });
            } else {
                $bulan.append($('<option>', { value: '', text: 'Belum ada bulan', disabled: true, selected: true }));
            }

            if (f.list_minggu && f.list_minggu.length > 0) {
                f.list_minggu.forEach(function(item) {
                    $minggu.append($('<option>', {
                        value: item.value,
                        text: item.label,
                        selected: String(item.value) === String(f.minggu)
                    }));
                });
            } else {
                $minggu.append($('<option>', { value: '', text: 'Belum ada data periode', disabled: true, selected: true }));
            }

            (f.list_tahun || []).forEach(function(yr) {
                $tahun.append($('<option>', {
                    value: yr,
                    text: yr,
                    selected: String(yr) === String(f.tahun)
                }));
            });

            // Isi 4 kartu KPI
            var s = res.summary;
            var devVal = parseFloat(s.total_deviasi_persen) || 0;
            $('#mv-total-pagu').text(formatRupiah(s.total_pagu, false));
            $('#mv-total-rencana').text(formatRupiah(s.total_rencana, false));
            $('#mv-rencana-persen').text((parseFloat(s.total_rencana_persen) || 0).toFixed(2) + '%');
            $('#mv-total-realisasi').text(formatRupiah(s.total_realisasi, false));
            $('#mv-realisasi-persen').text((parseFloat(s.total_realisasi_persen) || 0).toFixed(2) + '%');
            $('#mv-total-deviasi')
                .text((devVal > 0 ? '+' : '') + devVal.toFixed(2) + '%')
                .css('color', devVal >= 0 ? '#047857' : '#dc2626');

            // Render 4 Grafik Cincin Eselon I via Highcharts
            var $ukesWrap = $('#home-moneva-ukes').empty();
            $('#home-moneva-content').removeClass('d-none');

            (res.ukes || []).forEach(function(u, idx) {
                var chartId = 'home-mv-uke-' + idx;
                $ukesWrap.append(
                    '<div class="col-6 col-md-3 mb-2">' +
                        '<div class="moneva-uke-title">' + u.nama + '</div>' +
                        '<div id="' + chartId + '" style="height: 155px; width: 100%;"></div>' +
                    '</div>'
                );

                var ren = Math.max(0, Math.min(100, parseFloat(u.rencana_persen) || 0));
                var rea = Math.max(0, Math.min(100, parseFloat(u.realisasi_persen) || 0));
                var devMinus = ren > rea ? (ren - rea) : 0;

                Highcharts.chart(chartId, {
                    chart: { type: 'pie', backgroundColor: 'transparent', margin: [4, 4, 4, 4] },
                    title: { text: null },
                    credits: { enabled: false },
                    exporting: { enabled: false },
                    tooltip: {
                        pointFormatter: function() {
                            if (this.name === 'Sisa') return false;
                            return '<b>' + this.name + '</b>: ' + this.y.toFixed(2) + '%';
                        }
                    },
                    plotOptions: {
                        pie: {
                            dataLabels: { enabled: false },
                            borderWidth: 1.5,
                            borderColor: '#ffffff',
                            startAngle: 0
                        }
                    },
                    series: [
                        {
                            name: 'Pagu',
                            size: '100%',
                            innerSize: '82%',
                            data: [{ name: 'Pagu Anggaran', y: 100, color: '#00acc1' }]
                        },
                        {
                            name: 'Rencana',
                            size: '78%',
                            innerSize: '60%',
                            data: [
                                { name: 'Rencana Penyerapan', y: ren, color: '#84cc16' },
                                { name: 'Sisa', y: Math.max(0, 100 - ren), color: '#f1f5f9' }
                            ]
                        },
                        {
                            name: 'Realisasi',
                            size: '56%',
                            innerSize: '36%',
                            data: [
                                { name: 'Realisasi Anggaran', y: rea, color: '#10b981' },
                                { name: 'Deviasi (Minus)', y: devMinus, color: '#ef4444' },
                                { name: 'Sisa', y: Math.max(0, 100 - rea - devMinus), color: '#f1f5f9' }
                            ]
                        }
                    ]
                });
            });
        },
        error: function() {
            $('#home-moneva-loading').addClass('d-none');
            $('#home-moneva-error').text('Tidak dapat terhubung ke layanan MONEVA.').removeClass('d-none');
        }
    });
}

function loadHomeTlrhp(kategori) {
    $('#home-tlrhp-loading').removeClass('d-none');
    $('#home-tlrhp-empty').addClass('d-none');
    $('#home-tlrhp-content').addClass('d-none');

    $.ajax({
        type: 'GET',
        url: '<?= site_url("profil/dashboard/tlrhp_summary") ?>',
        data: { kategori: kategori },
        dataType: 'json',
        success: function(res) {
            $('#home-tlrhp-loading').addClass('d-none');
            if (!res || res.status !== 'ok') {
                $('#home-tlrhp-empty-msg').text('Data TLRHP tidak dapat dimuat.');
                $('#home-tlrhp-empty').removeClass('d-none');
                return;
            }

            $('#home-tlrhp-subtitle').text('Rekap Data Penyelesaian TL — ' + res.label);

            if (!res.has_data) {
                $('#home-tlrhp-empty-msg').text(res.empty_msg || 'Belum ada data untuk kategori ini.');
                $('#home-tlrhp-empty').removeClass('d-none');
                return;
            }

            $('#tl-persentase').text((res.persentase || 0) + '%');
            $('#tl-selesai-text').text(
                (res.selesai || 0).toLocaleString('id-ID') +
                ' Rekomendasi (' + (res.sesuai.jumlah || 0).toLocaleString('id-ID') + ' Sesuai, ' +
                (res.tptd.jumlah || 0).toLocaleString('id-ID') + ' TPTD)'
            );

            $('#tl-sesuai-jml').text((res.sesuai.jumlah || 0).toLocaleString('id-ID'));
            $('#tl-sesuai-rp').text(formatRupiah(res.sesuai.nilai, true));

            $('#tl-bs-jml').text((res.belum_sesuai.jumlah || 0).toLocaleString('id-ID'));
            $('#tl-bs-rp').text(formatRupiah(res.belum_sesuai.nilai, true));

            $('#tl-btl-jml').text((res.belum_tl.jumlah || 0).toLocaleString('id-ID'));
            $('#tl-btl-rp').text(formatRupiah(res.belum_tl.nilai, true));

            $('#tl-tptd-jml').text((res.tptd.jumlah || 0).toLocaleString('id-ID'));
            $('#tl-tptd-rp').text(formatRupiah(res.tptd.nilai, true));

            $('#tl-total-jml').text((res.total_jumlah || 0).toLocaleString('id-ID') + ' Rekomendasi');
            $('#tl-total-rp').text(formatRupiah(res.total_nilai, true));
            $('#tl-detail-btn').attr('href', res.detail_url);

            $('#home-tlrhp-content').removeClass('d-none');

            Highcharts.chart('home-tlrhp-chart', {
                chart: { type: 'pie', backgroundColor: 'transparent', margin: [6, 6, 6, 6] },
                title: { text: null },
                credits: { enabled: false },
                exporting: { enabled: false },
                tooltip: {
                    pointFormat: '<b>{point.y}</b> Rekomendasi ({point.percentage:.2f}%)'
                },
                legend: {
                    align: 'right',
                    verticalAlign: 'middle',
                    layout: 'vertical',
                    itemStyle: { fontSize: '12px', fontWeight: '600', color: '#334155' }
                },
                plotOptions: {
                    pie: {
                        innerSize: '60%',
                        showInLegend: true,
                        dataLabels: { enabled: false }
                    }
                },
                series: [{
                    name: 'Rekomendasi',
                    data: [
                        { name: 'Sesuai', y: res.sesuai.jumlah, color: '#6b7db3' },
                        { name: 'Belum Sesuai', y: res.belum_sesuai.jumlah, color: '#4bc08a' },
                        { name: 'Belum Di TL', y: res.belum_tl.jumlah, color: '#e06c75' },
                        { name: 'Tidak Dapat Di TL', y: res.tptd.jumlah, color: '#4ea3a1' }
                    ]
                }]
            });
        },
        error: function() {
            $('#home-tlrhp-loading').addClass('d-none');
            $('#home-tlrhp-empty-msg').text('Terjadi kesalahan saat mengambil data TLRHP.');
            $('#home-tlrhp-empty').removeClass('d-none');
        }
    });
}

	$(document).ready(function () {

		// Event filter Bulan / Tahun -> reset minggu ke ALL agar cari tanggal terakhir bulan baru
    $('body').on('change', '#home-moneva-bulan, #home-moneva-tahun', function () {
        loadHomeMoneva({
            bulan:  $('#home-moneva-bulan').val(),
            minggu: 'ALL',
            tahun:  $('#home-moneva-tahun').val()
        });
    });

    // Event filter Tanggal / Minggu
    $('body').on('change', '#home-moneva-minggu', function () {
        loadHomeMoneva({
            bulan:  $('#home-moneva-bulan').val(),
            minggu: $('#home-moneva-minggu').val(),
            tahun:  $('#home-moneva-tahun').val()
        });
    });

    // Event tab Eksternal (BPK) / Internal / BPKP pada container TLRHP
    $('body').on('click', '.tlrhp-tab-btn', function () {
        $('.tlrhp-tab-btn').removeClass('active');
        $(this).addClass('active');
        loadHomeTlrhp($(this).data('kategori'));
    });

		$('.main-sidebar, [data-widget="pushmenu"]').remove();
    	$('.content-wrapper, .main-header, .main-footer').attr('style', 'margin-left: 0px !important; left: 0px !important; width: 100% !important; background: #fff !important;');

        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		<?php
		if ($post_modal) {
			?>
			loadContentPostModal('<?=$post_modal->id?>');
			<?php
		}
		?>

        // Widget lama sementara di-nonaktifkan
    // loadContentCalendar();
    // loadContentPenugasan();
    // loadContentNews();
    // loadContentReminder();
    // loadContentWallet();
    // loadContentDiklat();
    // loadContentPresensi();
    // loadContentStickyNote();
    // loadContentBmn();
    // loadContentShortcut();
    // loadContentLogPerubahan();
    // loadContentPengumuman();

    loadHomeMoneva();
    loadHomeTlrhp('eksternal_bpk');

		// Diklat
		$('body').on('change', '#tahun-diklat', function () {
        	loadContentDiklat();
		});

		// Scroll Content
		$('body').on('click', '#section-calendar', function () {
			$('html, body').animate({
				scrollTop: $("#content-calendar").offset().top + (-450)
			}, 500);
		});

		$('body').on('click', '#section-reminder', function () {
			$('html, body').animate({
				scrollTop: $("#content-reminder").offset().top + (-150)
			}, 500);
		});

		$('body').on('click', '#section-announcement', function () {
			$('html, body').animate({
				scrollTop: $("#content-announcement").offset().top + (-150)
			}, 500);
		});

		$('body').on('click', '#section-log-change', function () {
			$('html, body').animate({
				scrollTop: $("#content-log-change").offset().top + (-150)
			}, 500);
		});

		$('body').on('click', '#section-wallet', function () {
			$('html, body').animate({
				scrollTop: $("#content-wallet").offset().top + (-200)
			}, 500);
		});

		// Calendar Penugasan
        $('body').on('change', '#tahun-calendar', function () {
            loadContentCalendar();
			loadContentPenugasan();
		});

        $('body').on('change', '#bulan-calendar', function () {
            loadContentCalendar();
			loadContentPenugasan();
		});

		$('body').on('click', '.change-penugasan-today', function () {
			$('#kategori-calendar').val(1);
			selectedSuratTugasButton('change-penugasan-today');
			loadContentPenugasan();
		});

		$('body').on('click', '.change-penugasan-tomorow', function () {
			$('#kategori-calendar').val(2);
			selectedSuratTugasButton('change-penugasan-tomorow');
			loadContentPenugasan();
		});

		$('body').on('click', '.change-penugasan-month', function () {
			$('#kategori-calendar').val(3);
			selectedSuratTugasButton('change-penugasan-month');
			loadContentPenugasan();
		});

		$('body').on('click', '.change-penugasan-approve', function () {
			$('#kategori-calendar').val(4);
			selectedSuratTugasButton('change-penugasan-approve');
			loadContentPenugasan();
		});

		$('body').on('click', '.card-penugasan', function () {
			var id = $(this).attr('id');
			loadContentModalST(id);
		});

        // Wallet
        $('body').on('change', '#tahun-wallet', function () {
            loadContentWallet();
		});

        $('body').on('change', '#bulan-wallet', function () {
            loadContentWallet();
		});

		// Stiky Note
		$('body').on('click', '.add-sticky-note', function () {
			var id = $(this).attr('id');
            loadFormStickyNote(id);
		});

		$('body').on('click', '.history-sticky-note', function () {
            loadContentStickyNoteHistori();
		});

		$('body').on('click', '#icon-note-back', function () {
			loadContentStickyNote();
		});

		$('body').on('click', '.search-note', function () {
			loadContentStickyNote();
		});

		const searchNote = document.getElementById('search-content');
		if (searchNote) {
			searchNote.addEventListener('keydown', function(event) {
				if (event.key === 'Enter') {
					loadContentStickyNote();
				}
			});
		}
		
		$('body').on('click', '.delete-sticky-note', function () {
			var id = $(this).attr('id');
			loadDeleteStickyNote(id);
		});

		$('body').on('click', '.close-sticky-note', function () {
			var id    = $(this).attr('id').split(':')[0];
			var close = $(this).attr('id').split(':')[1];
			loadCloseStickyNote(id, close);
		});

		$('body').on('click', '.pin-sticky-note', function () {
			var id  = $(this).attr('id').split(':')[0];
			var pin = $(this).attr('id').split(':')[1];
			loadPinStickyNote(id, pin);
		});

		// Aplikasi Itjen
		$('body').on('click', '.open-link', function () {
			var url = $(this).attr('id');
			window.open(url, '_blank').focus();
		});

		// Posts
		$('body').on('click', '.open-posts', function () {
			var id = $(this).attr('id');
			loadContentPosts(id);
		});

		$('body').on('click', '#load-more', function () {
			loadContentNews();
		});

		$('body').on('click', '.open-modal-posts', function () {
			var id = $(this).attr('id');
			loadContentPostsModal(id);
		});

		$('body').on('click', '.back-posts', function () {
			$('#content-center').hide();
			$('#section-center').show();
			$('#section-bottom').show();
			$('html, body').animate({
				scrollTop: $(".content-news-header").offset().top + (-100)
			}, 500);
		});

		// BMN
		$('body').on('click', '.open-detail-bmn', function() {
			var exId = $(this).attr("id").split(":");
			loadContentBmnDetail(exId[0], exId[1]);
		});

		// Shortcut
		$('body').on('click', '.manage-shortcut', function () {
			loadContentShortcutManage();
		});
	});
</script>
<script>
    var mybutton = document.getElementById("scrollToTopBtn");
    window.onscroll = function() {scrollFunction()};
    function scrollFunction() {
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            mybutton.style.display = "block";
        } else {
            mybutton.style.display = "none";
        }
    }
   
	function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    }
</script>