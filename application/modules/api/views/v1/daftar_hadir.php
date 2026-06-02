<style>
    body {
        background-image: none !important;
    }
    .card {
        box-shadow:0 4px 24px 0 rgba(34, 41, 47, 0.1);
        border-radius:0.5rem
    }

    @media (min-width: 320px) and (max-width: 767px){
        .brand-image {
            width:30%;
            margin-bottom:10px;
        }
        .card {
            margin: 10px 10px;
        }
    }

    @media (min-width: 768px) and (max-width: 1024px){
        .brand-image {
            width:20%;
            margin-bottom:10px;
        }
        .card {
            margin: 10px 10px;
        }
    }

    @media (min-width: 1024px){
        .brand-image {
            width:20%;
            margin-bottom:10px;
        }
        .card {
            margin: 70px 10px;
        }
    }

    .brand-icon {
        width:35px;
    }

    .colorPrimary {
        color:white;
    }

    .colorSecondary {
        color:#6889a6;
    }

    .btn-danger {
        color: #fff;
        background-color: #ff5c6c !important;
        border-color: #ff5c6c !important;
    }

    .btn-success {
        background-color: #63d252 !important;
        border-color: #63d252 !important;
        background-image:none;
    }

    .bg-green-light {
        background: #e2fee2 !important;
    }
    .bg-red-light {
        background: #ffe7e9 !important;
    }
    .via {
        cursor:pointer;
        text-align:left!important;
    }
    .via:hover {
        background: #f8f9fa!important;
    }
    .dnone {
        display:none;
    }
    .cpointer {
        cursor: pointer;
    }

    .countdown-container {
        display: flex;
        justify-content: center;
        gap: 0px;
        font-family: 'Courier New', monospace;
        text-align: center;
    }

    .time-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 50px;
    }

    .time {
        font-size: 28px;
        font-weight: bold;
    }

    .label {
        font-size: 14px;
        margin-top: 2px;
    }

    .separator {
        font-size: 28px;
        font-weight: bold;
        margin: 0;
    }

    .btn-custom {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        font-weight: bold;
        font-size: 16px;
        color: white;
        background-color: #3f51b5;
        border-radius: 12px;
        width: 100%;
        position: relative;
    }

    .btn-custom .icon-left {
        position: absolute;
        left: 5px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-background{
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 15%;
        width: 40px; 
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-background svg {
        width: 25px;  
        height: 25px;
    }

    .btn-light {
        background-color: #f5f5f5;
        border: none;
    }
    .dropdown-menu a i {
        width: 10px;
    }
    .ffSystemUi {
        font-family: system-ui;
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
		background: rgba(9,30,66,.04);
		margin-right: 15px;
		font-family: sans-serif;
	}
    .bg-empty {
		background: #ffdce9;
	}

    .divider-with-dots {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 20px 0;
        position: relative;
    }

    .divider-with-dots::before,
        .divider-with-dots::after {
        content: '';
        flex: 1;
        height: 1px;
        background-color: #e0e0f0;
        margin: 0 10px;
    }

    .dot {
        width: 6px;
        height: 6px;
        background-color: #118eea;
        border-radius: 50%;
        margin: 0 2px;
    }

    div:where(.swal2-container) div:where(.swal2-html-container) {
        padding-top: 0px !important;
    }

    .swal2-content {
        padding: 0.5rem 1rem 0;
        font-family: 'Roboto';
        font-size: 16px;
    }
</style>
<?php
$now    = new DateTime();
$jadwal = new DateTime($waktu[0]->tanggal . ' ' . $waktu[0]->jam_awal);
$sudah_berlalu = $jadwal < $now;
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<body class="hold-transition sidebar-mini layout-navbar-fixed" style="background-image:url('<?=base_url()?>uploads/image/simwas_konfirmasi.png') !important;background-size: cover;">
	<div class="wrapper">
        <section class="content">
	        <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-4 col-md-0 col-lg-4">
                    </div>
                    <div class="col-sm-4 col-md-12 col-lg-4">
                        <div class="card shadow-none border" style="background:#6c6c6c1f;">
                            <div class="card-body text-center">
                                <?php
                                if ($detail) {
                                    ?>
                                    <div style="position: absolute; top: 20px; right: 20px;">
                                        <div class="dropdown">
                                            <button class="btn btn-light rounded-circle shadow-sm" type="button" id="btnShare" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-share-alt"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="btnShare" style="width:150px;">
                                            <a class="dropdown-item border-bottom open-qr" href="#" id="btnQR"><i class="fa fa-qrcode mr-2"></i> QR Code</a>
                                            <a class="dropdown-item copy-link" href="#" id="btnCopy"><i class="fa fa-link mr-2"></i> Salin URL</a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
		                        <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image mt-3">
                                <br>
                                <div class="row">
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-4">
                                        <h3 class="fw800 ffSystemUi mb-0">SIMWAS</h3>
                                    </div>
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <?php
                                    if (!$detail) {
                                        ?>
                                        <div class="col-sm-12">
                                            <div class="alert alert-danger text-center mt-2 mb-0" role="alert">
                                                <h5 class="fs16 ffSystemUi fw800 mb-0"><i class="fa fa-warning mr-1"></i>Daftar hadir tidak ditemukan</h5>
                                            </div>
                                        </div>
                                        <?php
                                    } else {
                                        ?>
                                        <div class="col-sm-12">
                                            <h5 class="fs16 ffRoboto fw800 mb-2 mt-3">"<?=$detail->judul?>"</h5>
                                        </div>
                                        <div class="col-sm-12">
                                            <h5 class="fs16 ffSystemUi fw600 mb-1" style="color:#3f51b5;"><i class="fa fa-map-marker mr-1"></i><?=$detail->lokasi_detail?></h5>
                                            <h5 class="fs16 ffSystemUi fw400 mb-3" style="color:#3f51b5;"><i class="fa fa-calendar mr-1"></i><?=tanggal6($detail->tanggal_awal, $detail->tanggal_akhir)?></h5>
                                        </div>
                                        <?php
                                        if ($detail && $waktu && !$sudah_berlalu) {
                                            ?>
                                            <div class="col-sm-12">
                                                <div id="countdown" class="countdown-container mb-4">
                                                    <div class="time-box">
                                                        <div class="time" id="days">00</div>
                                                        <div class="label">Days</div>
                                                    </div>
                                                    <div class="separator">:</div>
                                                    <div class="time-box">
                                                        <div class="time" id="hours">00</div>
                                                        <div class="label">Hours</div>
                                                    </div>
                                                    <div class="separator">:</div>
                                                    <div class="time-box">
                                                        <div class="time" id="minutes">00</div>
                                                        <div class="label">Minutes</div>
                                                    </div>
                                                    <div class="separator">:</div>
                                                    <div class="time-box">
                                                        <div class="time" id="seconds">00</div>
                                                        <div class="label">Seconds</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                        <div class="col-sm-12">
                                            <button type="button" class="btn btn-custom text-white mb-3 open-link">
                                                <span class="icon-left">
                                                    <span class=" icon-background">
                                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M14 22H10C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14V12C2 8.22876 2 6.34315 3.17157 5.17157C4.34315 4 6.22876 4 10 4H14C17.7712 4 19.6569 4 20.8284 5.17157C22 6.34315 22 8.22876 22 12V14C22 17.7712 22 19.6569 20.8284 20.8284C20.1752 21.4816 19.3001 21.7706 18 21.8985" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"></path> <path d="M7 4V2.5" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"></path> <path d="M17 4V2.5" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"></path> <path d="M21.5 9H16.625H10.75M2 9H5.875" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"></path> <path d="M18 17C18 17.5523 17.5523 18 17 18C16.4477 18 16 17.5523 16 17C16 16.4477 16.4477 16 17 16C17.5523 16 18 16.4477 18 17Z" fill="#ffffff"></path> <path d="M18 13C18 13.5523 17.5523 14 17 14C16.4477 14 16 13.5523 16 13C16 12.4477 16.4477 12 17 12C17.5523 12 18 12.4477 18 13Z" fill="#ffffff"></path> <path d="M13 17C13 17.5523 12.5523 18 12 18C11.4477 18 11 17.5523 11 17C11 16.4477 11.4477 16 12 16C12.5523 16 13 16.4477 13 17Z" fill="#ffffff"></path> <path d="M13 13C13 13.5523 12.5523 14 12 14C11.4477 14 11 13.5523 11 13C11 12.4477 11.4477 12 12 12C12.5523 12 13 12.4477 13 13Z" fill="#ffffff"></path> <path d="M8 17C8 17.5523 7.55228 18 7 18C6.44772 18 6 17.5523 6 17C6 16.4477 6.44772 16 7 16C7.55228 16 8 16.4477 8 17Z" fill="#ffffff"></path> <path d="M8 13C8 13.5523 7.55228 14 7 14C6.44772 14 6 13.5523 6 13C6 12.4477 6.44772 12 7 12C7.55228 12 8 12.4477 8 13Z" fill="#ffffff"></path> </g></svg>
                                                    </span>
                                                </span>
                                                Presensi
                                            </button>
                                        </div>
                                        <?php
                                        if ($detail->tanda_terima == 1) {
                                            ?>
                                            <?php 
                                            if($detail->kategori != 5){
                                            ?>
                                              <div class="col-sm-12">
                                                <button type="button" class="btn btn-custom text-white mb-3 open-seminarkit">
                                                    <span class="icon-left">
                                                        <span class=" icon-background">
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M12 7V20M12 7H8.46429C7.94332 7 7.4437 6.78929 7.07533 6.41421C6.70695 6.03914 6.5 5.53043 6.5 5C6.5 4.46957 6.70695 3.96086 7.07533 3.58579C7.4437 3.21071 7.94332 3 8.46429 3C11.2143 3 12 7 12 7ZM12 7H15.5357C16.0567 7 16.5563 6.78929 16.9247 6.41421C17.293 6.03914 17.5 5.53043 17.5 5C17.5 4.46957 17.293 3.96086 16.9247 3.58579C16.5563 3.21071 16.0567 3 15.5357 3C12.7857 3 12 7 12 7ZM5 12H19V17.8C19 18.9201 19 19.4802 18.782 19.908C18.5903 20.2843 18.2843 20.5903 17.908 20.782C17.4802 21 16.9201 21 15.8 21H8.2C7.07989 21 6.51984 21 6.09202 20.782C5.71569 20.5903 5.40973 20.2843 5.21799 19.908C5 19.4802 5 18.9201 5 17.8V12ZM4.6 12H19.4C19.9601 12 20.2401 12 20.454 11.891C20.6422 11.7951 20.7951 11.6422 20.891 11.454C21 11.2401 21 10.9601 21 10.4V8.6C21 8.03995 21 7.75992 20.891 7.54601C20.7951 7.35785 20.6422 7.20487 20.454 7.10899C20.2401 7 19.9601 7 19.4 7H4.6C4.03995 7 3.75992 7 3.54601 7.10899C3.35785 7.20487 3.20487 7.35785 3.10899 7.54601C3 7.75992 3 8.03995 3 8.6V10.4C3 10.9601 3 11.2401 3.10899 11.454C3.20487 11.6422 3.35785 11.7951 3.54601 11.891C3.75992 12 4.03995 12 4.6 12Z" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                                                        </span>
                                                    </span>
                                                    Seminar Kit
                                                </button>
                                            </div>
                                            <?php 
                                            } 
                                            ?>
                                            <?php
                                        }
                                        ?>
                                        <?php
                                        if ($detail->link_zoom != '') { 
                                            ?>
                                            <div class="col-sm-12">
                                                <a href="<?=$detail->link_zoom?>" target="_blank" class="btn btn-custom text-white mb-3">
                                                    <span class="icon-left">
                                                        <span class=" icon-background">
                                                        <svg viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path stroke="#ffffff" stroke-linecap="round" stroke-linejoin="round" stroke-width="11.997" d="M16.869 60.973v53.832c.048 12.173 10.87 21.965 24.072 21.925h85.406c2.42 0 4.385-1.797 4.385-3.978V78.92c-.064-12.164-10.887-21.965-24.073-21.917H21.237c-2.412 0-4.368 1.79-4.368 3.97zm119.294 21.006 35.27-23.666c3.06-2.332 5.432-1.749 5.432 2.468v72.171c0 4.8-2.9 4.217-5.432 2.468l-35.27-23.618V81.98z"></path></g></svg>
                                                        </span>
                                                    </span>
                                                    Zoom Meeting
                                                </a>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                        <?php
                                        if ($detail->kategori == 5){
                                        ?>
                                        <div class="col-sm-12">
                                            <button type="button" class="btn btn-custom text-white open-lampiran" id="DEKLARASI">
                                                <span class="icon-left">
                                                    <span class=" icon-background">
                                                    <svg fill="#ffffff" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <g> <rect x="61.566" y="88.707" width="265.623" height="30.417"></rect> </g> </g> <g> <g> <rect x="151.579" y="139.402" width="175.619" height="30.417"></rect> </g> </g> <g> <g> <rect x="61.566" y="139.402" width="59.593" height="30.417"></rect> </g> </g> <g> <g> <rect x="61.566" y="190.097" width="265.623" height="30.417"></rect> </g> </g> <g> <g> <path d="M501.715,106.196c-13.703-13.703-35.998-13.702-49.699,0l-63.27,63.27V0H0.008v512h388.738V268.862l112.968-112.968 C515.417,142.193,515.417,119.897,501.715,106.196z M30.426,481.583V30.417H358.33v169.466l-40.908,40.908H61.566v30.417h225.439 l-51.692,51.692v19.281H61.566v30.417h173.747h15.209h34.49l73.319-73.319v182.302H30.426z M388.748,225.847L388.748,225.847 L272.412,342.182h-6.683V335.5l123.017-123.017l45.657-45.657l6.683,6.683L388.748,225.847z M480.207,134.386L462.594,152 l-6.683-6.683l17.614-17.614c1.84-1.84,4.839-1.842,6.683,0C482.049,129.547,482.049,132.544,480.207,134.386z"></path> </g> </g> <g> <g> <rect x="61.566" y="291.488" width="151.863" height="30.417"></rect> </g> </g> </g></svg>
                                                    </span>
                                                </span>
                                                Deklarasi
                                            </button>
                                        </div>                                        
                                        <?php
                                        }
                                        ?>
                                        <?php
                                        if ($detail->kategori != 5){
                                        ?>
                                        <div class="col-sm-12">
                                            <button type="button" class="btn btn-custom text-white mb-3 open-lampiran" id="VIRTUAL BACKGROUND">
                                                <span class="icon-left">
                                                    <span class=" icon-background">
                                                        <svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path fill="#ffffff" d="M160 160v704h704V160H160zm-32-64h768a32 32 0 0 1 32 32v768a32 32 0 0 1-32 32H128a32 32 0 0 1-32-32V128a32 32 0 0 1 32-32z"></path><path fill="#ffffff" d="M384 288q64 0 64 64t-64 64q-64 0-64-64t64-64zM185.408 876.992l-50.816-38.912L350.72 556.032a96 96 0 0 1 134.592-17.856l1.856 1.472 122.88 99.136a32 32 0 0 0 44.992-4.864l216-269.888 49.92 39.936-215.808 269.824-.256.32a96 96 0 0 1-135.04 14.464l-122.88-99.072-.64-.512a32 32 0 0 0-44.8 5.952L185.408 876.992z"></path></g></svg>
                                                    </span>
                                                </span>
                                                Virtual Background
                                            </button>
                                        </div>
                                        <div class="col-sm-12">
                                            <button type="button" class="btn btn-custom text-white open-lampiran" id="MATERI">
                                                <span class="icon-left">
                                                    <span class=" icon-background">
                                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M12 10.4V20M12 10.4C12 8.15979 12 7.03969 11.564 6.18404C11.1805 5.43139 10.5686 4.81947 9.81596 4.43597C8.96031 4 7.84021 4 5.6 4H4.6C4.03995 4 3.75992 4 3.54601 4.10899C3.35785 4.20487 3.20487 4.35785 3.10899 4.54601C3 4.75992 3 5.03995 3 5.6V16.4C3 16.9601 3 17.2401 3.10899 17.454C3.20487 17.6422 3.35785 17.7951 3.54601 17.891C3.75992 18 4.03995 18 4.6 18H7.54668C8.08687 18 8.35696 18 8.61814 18.0466C8.84995 18.0879 9.0761 18.1563 9.29191 18.2506C9.53504 18.3567 9.75977 18.5065 10.2092 18.8062L12 20M12 10.4C12 8.15979 12 7.03969 12.436 6.18404C12.8195 5.43139 13.4314 4.81947 14.184 4.43597C15.0397 4 16.1598 4 18.4 4H19.4C19.9601 4 20.2401 4 20.454 4.10899C20.6422 4.20487 20.7951 4.35785 20.891 4.54601C21 4.75992 21 5.03995 21 5.6V16.4C21 16.9601 21 17.2401 20.891 17.454C20.7951 17.6422 20.6422 17.7951 20.454 17.891C20.2401 18 19.9601 18 19.4 18H16.4533C15.9131 18 15.643 18 15.3819 18.0466C15.15 18.0879 14.9239 18.1563 14.7081 18.2506C14.465 18.3567 14.2402 18.5065 13.7908 18.8062L12 20" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                                                    </span>
                                                </span>
                                                Materi
                                            </button>
                                        </div>
                                        <?php
                                        }
                                        ?>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-0 col-lg-4">
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
<div id="activator"></div>
<script src="https://cdn.jsdelivr.net/npm/qr-code-styling@1.5.0/lib/qr-code-styling.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        <?php
        if ($detail && $waktu && !$sudah_berlalu) {
            ?>
            const targetDate = new Date("<?=$waktu[0]->tanggal?>T<?=$waktu[0]->jam_awal?>+<?=date('H:i', strtotime($waktu[0]->jam_awal))?>").getTime();
            const countdownInterval = setInterval(function () {
                const now = new Date().getTime();
                const distance = targetDate - now;

                if (distance < 0) {
                    clearInterval(countdownInterval);
                    $('#countdown').remove(); // Hilangkan countdown
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                $('#days').text(days.toString().padStart(2, '0'));
                $('#hours').text(hours.toString().padStart(2, '0'));
                $('#minutes').text(minutes.toString().padStart(2, '0'));
                $('#seconds').text(seconds.toString().padStart(2, '0'));
            }, 1000);
            <?php
        }
        ?>

        $('.open-link').on('click', function () {
            var url = '<?=site_url()?>api/v1/presensi/<?=base64_encode($daftar_hadir_id)?>';
            window.open(url, "_blank");
        });

         $('.open-seminarkit').on('click', function () {
            var url = '<?=site_url()?>api/v1/seminarkit/<?=base64_encode($daftar_hadir_id)?>';
            window.open(url, "_blank");
        });

        $('.open-lampiran').on('click', function () {
            var kategori = $(this).attr('id');
            $.ajax({
                url: '<?php echo site_url();?>api/v1/presensi_lampiran/<?=base64_encode($daftar_hadir_id)?>/'+btoa(kategori),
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
        });

        $('.open-qr').on('click', function () {
            $.ajax({
                url: '<?php echo site_url();?>api/v1/presensi_qr/<?=base64_encode($daftar_hadir_id)?>',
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
        });

        $('body').on('click', '.download-lampiran', function () { 
            var lampiran_id = $(this).attr('id');
            window.open('<?=site_url()?>api/v1/presensi_lampiran_download/<?=base64_encode($daftar_hadir_id)?>/'+btoa(lampiran_id), "_blank");
        });

        $('.copy-link').on('click', function() {
            var link = '<?=site_url()?>api/v1/daftar_hadir/<?=base64_encode($daftar_hadir_id)?>';

            var tempInput = $('<input>');
            $('body').append(tempInput);
            tempInput.val(link).select();
            document.execCommand('copy');
            tempInput.remove();

            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Link daftar hadir telah disalin ke clipboard.',
                confirmButtonText: 'Tutup'
            });
        });
    });
</script>
<?php if ($this->session->flashdata('swal')): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      Swal.fire({
        title: '<?= $this->session->flashdata("swal")["title"]; ?>',
        text: '<?= $this->session->flashdata("swal")["text"]; ?>',
        icon: '<?= $this->session->flashdata("swal")["icon"]; ?>',
        confirmButtonText: 'OK'
      });
    });
  </script>
<?php endif; ?>