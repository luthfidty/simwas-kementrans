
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
    .main-sidebar {
        display: none;
    }
    .main-footer {
        display: none;
    }
    .content-wrapper {
        margin-left: 0rem!important;
        background: white;
    }
    .main-header {
        background: white !important;
        border-bottom: 1px solid white;
    }
    .sidebar-mini.sidebar-collapse .content-wrapper, .sidebar-mini.sidebar-collapse .main-footer, .sidebar-mini.sidebar-collapse .main-header {
        margin-left: 0rem!important;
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
</style>
<?php
if ($users->foto == '0' || $users->foto == '') {
    $foto_user = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
} else {
    $foto_user = $users->foto;
}
?>

<div id="floatmenu" class="label label-inverse dnone">
	<button type="button" class="btn btn-block btn-default mb-1 mt-0" id="section-calendar" title="Kalender Kegiatan" ><i class="fa fa-calendar"></i></button>
	<button type="button" class="btn btn-block btn-default mb-1 mt-0" id="section-reminder" title="Reminder"><i class="far fa-bell"></i></button>
	<button type="button" class="btn btn-block btn-default mb-1 mt-0" id="section-wallet" title="Wallet Perjadin"><i class="fas fa-wallet"></i></button>
	<button type="button" class="btn btn-block btn-default mb-1 mt-0" id="section-announcement" title="Pengumuman"><i class="fa fa-bullhorn"></i></button>
	<button type="button" class="btn btn-block btn-default mb-0 mt-0" id="section-log-change" title="Log Perubahan"><i class="fas fa-wrench"></i></button>
</div>
<section class="content">
	<div class="container-fluid">
		<div class="row">
            <div class="col-sm-3">
                <!-- <div class="rounded-xl d-flex pr-3 text-white mb-3" style="background:#666cff">
                    <img class="char-image" src="<?php echo base_url(); ?>uploads/image/character1.png">
                    <h6 class="align-self-center text-center mb-0"><b class="ffRoboto fw400">Hallo <b class="ffSystemUi"><?=$users->nama?></b>, selamat datang di aplikasi SIMWAS. Yuk pantau aktivitasmu disini.</b></h6>
                </div> -->

                <div class="card rounded-xl shadow-none border bt-primary2">
					<div class="card-body p-3">
						<div class="row">
							<div class="col-sm-12">
                                <div class="d-flex">
                                    <img class="profile-user-img" src="<?=$foto_user?>" alt="User profile picture">
                                    <div>
                                        <h5 class="text-right ffSystemUi fw600"><?=$users->nama?></h5>
                                        <ul class="list-group list-group-unbordered ffRoboto fs14 mb-0">
                                            <li class="list-group-item py-1 border-0">
                                                <a class="float-right"><?=$users->satuan_kerja?></a>
                                            </li>
                                            <li class="list-group-item py-1 border-0">
                                                <a class="float-right"><?=$users->tim_kerja?></a>
                                            </li>
                                            <li class="list-group-item py-1 border-0">
                                               <a class="float-right"><?=$users->pangkat?> - <?=$users->golongan?></a>
                                            </li>
                                            <li class="list-group-item py-1 border-0">
                                                <a class="float-right"><span class="badge badge-primary bg-primary2 fs14" style="max-width:200px;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"><?=$users->jabatan?></span></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
							</div>
							<div class="col-sm-12">
								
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

				<div class="card rounded-xl shadow-none border ffRoboto">
                    <div class="card-header">
                        <h5 class="fs16 mb-0 mt-1 ffSystemUi fw600 card-title"><i class="fa fa-clock-o mr-2"></i>Informasi Jam Pelajaran</h5>
						<div class="card-tools">
							<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($tahun) ? $tahun : date('Y')),'', "id='tahun-diklat' class='form-control form-control-sm'")?>
							<!-- <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button> -->
						</div>
                    </div>
					<div class="card-body">
                        <div id="content-diklat"></div>
					</div>
				</div>

                <div class="card rounded-xl shadow-none border bt-reminder ffRoboto">
                    <div class="card-header">
                        <h5 class="fs16 mb-0 ffSystemUi d-flex text-danger card-title fw600"><span class="mr-2 box-alert alert-danger"></span>Reminder</h5>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
						</div>
                    </div>
					<div class="card-body p-3" style="max-height: 500px;overflow: auto;">
                        <div id="content-reminder"></div>
                    </div>
                </div>

				<div class="card rounded-xl shadow-none border ffRoboto">
                    <div class="card-header">
                        <h5 class="fs16 mb-0 ffSystemUi card-title fw600"><i class="fa fa-dropbox mr-2"></i>Aset Yang Dipinjam</h5>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
						</div>
                    </div>
					<div class="card-body p-0">
                        <div id="content-bmn"></div>
					</div>
				</div>

			</div>
		    <div class="col-sm-6">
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
					</div>

					<div class="card rounded-xl shadow-none border ffRoboto">
						<div class="card-header">
							<h5 class="fs16 mb-0 ffSystemUi fw600 card-title"><i class="fa fa-calendar-alt mr-2"></i>Calendar Aktivitas</h5>
							<div class="card-tools">
								<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
							</div>
						</div>
						<div class="card-body p-3">
							<div class="row">
								<div class="col-lg-3">
									<!-- <h5 class="fs14"><i class="fa fa-calendar-o mr-2"></i>Periode</h5> -->
									<!-- <hr class="hr-dash mt-0"> -->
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
				</div>
            </div>

            <div class="col-sm-3">

                <div class="card rounded-xl shadow-none border ffRoboto text-white" style="background-image: url('https://img.freepik.com/free-vector/gradient-dynamic-wavy-background_23-2149110439.jpg');">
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
                                            <!-- Isi Konten Wallet -->
                                        </div>
                                        <input type="hidden" id="show-money-val" value="0"/>
							        </div>
                                </div>
                            </div>
						</div>
					</div>
				</div>

				<div class="card rounded-xl shadow-none border ffRoboto">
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
					<div class="card-body pb-0 pt-2 px-2 ffSystemUi" style="overflow: auto;max-height: 500px;">
						<div class="content-sticky-note" id="content-sticky-note"></div>
					</div>
				</div>

				<div class="text-center">
					<img src="<?=base_url()?>assets/simwas-assets/dist/img/illustration-pasti-2.png" style="width: 80%;">
					<h4 class="mt-2 fw800 ffSystemUi">Online Support</h4>
					<h6 class="fs14 mt-2 fw200 ffSystemUi">Butuh bantuan? silahkan hubungi kami disini</h6>
					<a href="https://wa.me/62xxx" target="_blank" class="btn btn-sm btn-default ffSystemUi fw600 rounded-pill"><i class="fa fa-lg fa-whatsapp mr-1 text-success"></i> WhatsApp</a>
					<br>
					<br>
					<br>
				</div>
            </div>
            <div class="col-sm-3">
                
            </div>
        </div>
    </div>
</div>  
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

	$(document).ready(function () {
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

        loadContentCalendar();
		loadContentPenugasan();
        loadContentNews();
        loadContentReminder();
        loadContentWallet();
        // loadContentAnggaran();
        loadContentDiklat();
        loadContentPresensi();
		loadContentStickyNote();
		loadContentBmn();
		loadContentShortcut();
		loadContentLogPerubahan();
		loadContentPengumuman();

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
		searchNote.addEventListener('keydown', function(event) {
			if (event.key === 'Enter') {
				loadContentStickyNote();
			}
		});
		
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