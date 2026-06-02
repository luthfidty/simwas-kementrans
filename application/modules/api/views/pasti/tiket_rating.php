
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
            width:10%;
            margin-bottom:10px;
        }
        .card {
            margin: 10px 10px;
        }
    }

    @media (min-width: 1024px){
        .brand-image {
            width:13%;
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
        color:#118eea;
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
    .img-circle-sm {
		width: 30px;height: 30px;border-radius: 10px;
	}

    p {
		margin-top: 0;
		margin-bottom: 0;
	}
	dl, ol, ul {
		padding-left: 1rem;
		margin-top: 0;
		margin-bottom: 0.5rem;
	}
    .card {
        border-radius: .75rem;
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
        border-radius: .75rem;
	}
    .products-list {
        border-radius: .75rem !important;
    }
    .products-list .product-info {
        margin-left: 130px;
    }
    .products-list .product-title {
        font-weight: 400;
    }
    .products-list>.item {
        background: transparent;
    }
    .timeline {
		width: 100%;
		max-width: 800px;
		background: #fff;
		padding: 0px;
		margin: 0px;
		position: relative;
	}

	.timeline:before {
		content: "";
		position: absolute;
		top: 0px;
		left: calc(33% + 15px);
		bottom: 0px;
		width: 4px;
		background: #ddd;
	}

	.timeline:after {
		content: "";
		display: table;
		clear: both;
	}

	.entry {
		clear: both;
		text-align: left;
		position: relative;
	}

	.entry .title {
		margin-bottom: 0.5em;
		float: left;
		width: 33%;
		padding-right: 0px;
		text-align: right;
		position: relative;
	}

	.entry .title:before {
		content: "";
		position: absolute;
		width: 8px;
		height: 8px;
		border: 4px solid salmon;
		background-color: #fff;
		border-radius: 100%;
		top: 15%;
		right: -24px;
		z-index: 99;
	}

	.entry .title h3 {
		margin: 0;
		font-size: 100%;
	}

	.entry .title p {
		margin: 0;
		font-size: 100%;
	}

	.entry .body {
		margin: 0 0 1em;
		float: right;
		width: 66%;
		padding-left: 30px;
	}

	.entry .body p {
		line-height: 1.4em;
	}

	.entry .body p:first-child {
		margin-top: 0;
		font-weight: 400;
	}

	.entry .body ul {
		color: #aaa;
		padding-left: 0;
		list-style-type: none;
	}

	.entry .body ul li:before {
		content: "–";
		margin-right: 0.5em;
	}

    /* Rating */
    .rating {
    display: flex;
    width: 100%;
    justify-content: center;
    overflow: hidden;
    flex-direction: row-reverse;
    height: 150px;
    position: relative;
    }

    .rating-0 {
    filter: grayscale(100%);
    }

    .rating > input {
    display: none;
    }

    .rating > label {
    cursor: pointer;
    width: 40px;
    height: 40px;
    margin-top: auto;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='126.729' height='126.73'%3e%3cpath fill='%23e3e3e3' d='M121.215 44.212l-34.899-3.3c-2.2-.2-4.101-1.6-5-3.7l-12.5-30.3c-2-5-9.101-5-11.101 0l-12.4 30.3c-.8 2.1-2.8 3.5-5 3.7l-34.9 3.3c-5.2.5-7.3 7-3.4 10.5l26.3 23.1c1.7 1.5 2.4 3.7 1.9 5.9l-7.9 32.399c-1.2 5.101 4.3 9.3 8.9 6.601l29.1-17.101c1.9-1.1 4.2-1.1 6.1 0l29.101 17.101c4.6 2.699 10.1-1.4 8.899-6.601l-7.8-32.399c-.5-2.2.2-4.4 1.9-5.9l26.3-23.1c3.8-3.5 1.6-10-3.6-10.5z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 76%;
    transition: 0.3s;
    }

    .rating > input:checked ~ label,
    .rating > input:checked ~ label ~ label {
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='126.729' height='126.73'%3e%3cpath fill='%23fcd93a' d='M121.215 44.212l-34.899-3.3c-2.2-.2-4.101-1.6-5-3.7l-12.5-30.3c-2-5-9.101-5-11.101 0l-12.4 30.3c-.8 2.1-2.8 3.5-5 3.7l-34.9 3.3c-5.2.5-7.3 7-3.4 10.5l26.3 23.1c1.7 1.5 2.4 3.7 1.9 5.9l-7.9 32.399c-1.2 5.101 4.3 9.3 8.9 6.601l29.1-17.101c1.9-1.1 4.2-1.1 6.1 0l29.101 17.101c4.6 2.699 10.1-1.4 8.899-6.601l-7.8-32.399c-.5-2.2.2-4.4 1.9-5.9l26.3-23.1c3.8-3.5 1.6-10-3.6-10.5z'/%3e%3c/svg%3e");
    }

    .rating > input:not(:checked) ~ label:hover,
    .rating > input:not(:checked) ~ label:hover ~ label {
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='126.729' height='126.73'%3e%3cpath fill='%23d8b11e' d='M121.215 44.212l-34.899-3.3c-2.2-.2-4.101-1.6-5-3.7l-12.5-30.3c-2-5-9.101-5-11.101 0l-12.4 30.3c-.8 2.1-2.8 3.5-5 3.7l-34.9 3.3c-5.2.5-7.3 7-3.4 10.5l26.3 23.1c1.7 1.5 2.4 3.7 1.9 5.9l-7.9 32.399c-1.2 5.101 4.3 9.3 8.9 6.601l29.1-17.101c1.9-1.1 4.2-1.1 6.1 0l29.101 17.101c4.6 2.699 10.1-1.4 8.899-6.601l-7.8-32.399c-.5-2.2.2-4.4 1.9-5.9l26.3-23.1c3.8-3.5 1.6-10-3.6-10.5z'/%3e%3c/svg%3e");
    }

    .emoji-wrapper {
    width: 100%;
    text-align: center;
    height: 100px;
    overflow: hidden;
    position: absolute;
    top: 0;
    left: 0;
    }

    .emoji-wrapper:before,
    .emoji-wrapper:after {
    content: "";
    height: 15px;
    width: 100%;
    position: absolute;
    left: 0;
    z-index: 1;
    }

    .emoji-wrapper:before {
    top: 0;
    background: linear-gradient(to bottom, white 0%, white 35%, rgba(255, 255, 255, 0) 100%);
    }

    .emoji-wrapper:after {
    bottom: 0;
    background: linear-gradient(to top, white 0%, white 35%, rgba(255, 255, 255, 0) 100%);
    }

    .emoji {
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: 0.3s;
    }

    .emoji > svg {
    margin: 15px 0;
    width: 70px;
    height: 70px;
    flex-shrink: 0;
    }

    #rating-1:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-100px);
    }

    #rating-2:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-200px);
    }

    #rating-3:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-300px);
    }

    #rating-4:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-400px);
    }

    #rating-5:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-500px);
    }

    .feedback {
        max-width: 360px;
        background-color: #fff;
        width: 100%;
        padding: 30px;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        flex-wrap: wrap;
        align-items: center;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
    }

    .otp-container, .email-otp-container {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }

    .otp-input, .email-otp-input {
        width: 40px;
        height: 40px;
        text-align: center;
        font-size: 18px;
        margin: 0 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
        outline: none;
        transition: border-color 0.3s;
    }

    .otp-input:focus, .email-otp-input:focus {
        border-color: #007bff;
    }

    .email-otp {
        margin-top: 25px;
    }
</style>
<?php
if ($detail->status == 1) {
    $status_color = 'warning';
    $status_icon  = 'fa fa-info-circle';
} else if ($detail->status == 2) {
    $status_color = 'success';
    $status_icon  = 'fa fa-random';
} else if ($detail->status == 3) {
    $status_color = 'danger';
    $status_icon  = 'fa fa-times-circle';
} else if ($detail->status == 4) {
    $status_color = 'warning';
    $status_icon  = 'fa fa-hourglass-2';
} else if ($detail->status == 5) {
    $status_color = 'success';
    $status_icon  = 'fa fa-check-circle';
} else if ($detail->status == 6) {
    $status_color = 'danger';
    $status_icon  = 'fa fa-times-circle';
} else if ($detail->status == 7) {
    $status_color = 'primary';
    $status_icon  = 'fa fa-clock';
} else if ($detail->status == 8) {
    $status_color = 'warning';
    $status_icon  = 'fa fa-clock';
} else if ($detail->status == 9) {
    $status_color = 'warning';
    $status_icon  = 'fa fa-hourglass-2';
} else if ($detail->status == 10) {
    $status_color = 'success';
    $status_icon  = 'fa fa-check-circle';
}

function renameFileToUUID($originalFileName) {
    // Generate UUID v4
    $uuid = bin2hex(random_bytes(16));
    $uuid = sprintf('%s-%s-%s-%s-%s',
        substr($uuid, 0, 8),
        substr($uuid, 8, 4),
        substr($uuid, 12, 4),
        substr($uuid, 16, 4),
        substr($uuid, 20, 12)
    );

    // Ambil ekstensi file asli
    $ext = pathinfo($originalFileName, PATHINFO_EXTENSION);

    // Gabungkan UUID dengan ekstensi file
    return $uuid . ($ext ? '.' . $ext : '');
}
?>
<body class="hold-transition sidebar-mini layout-navbar-fixed" style="background-image:url('<?=base_url()?>uploads/image/simwas_konfirmasi.png') !important;background-size: cover;">
	<div class="wrapper">
        <section class="content">
	        <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-3 col-md-0 col-lg-3">
                    </div>
                    <div class="col-sm-6 col-md-12 col-lg-6">
                        <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-rating"'); ?>
                        <div class="card shadow-none border">
                            <div class="card-body text-center">
		                        <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image mt-3">
                                <br>
                                <div class="row">
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-4">
                                        <h3 class="fw800 ffSystemUi mb-0 colorPrimary">SIMWAS PASTI</h3>
                                        <h5 class="ffSystemUi mb-0 colorPrimary fs16 fw200">Pusat Informasi dan Solusi Seputar Sistem Informasi</h5>
                                    </div>
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-12">
                                        <h5 class="fs18 ffSystemUi mb-3 mt-3" id="title"><?=$toolbar_title?> <img class="dnone form-rating-loading" src="<?php echo base_url(); ?>loading.gif"></h5>
                                    </div>
                                    <?php
                                    if ($rating) {
                                        ?>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                            <div class="card p-2 m-0 shadow-none" style="border: 1px dashed grey;">
                                                <span class="fw800 ffSystemUi text-center text-<?=$status_color?>" style="font-size: 20px;"><i class="<?=$status_icon?> mr-2"></i><?=$detail->status_nama?></span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                            <div class="card shadow-none text-white m-0" style="background:hotpink;">
                                                <div class="card-body px-3 py-2">
                                                    <span class="ffSystemUi fw800" style="font-size: 20px;"><?php if ($rating->rating == 5) { echo 'Excelent <i class="fa fa-angle-double-right"></i> '; } else if ($rating->rating == 4) { echo 'Good <i class="fa fa-angle-double-right"></i> '; } else if ($rating->rating == 3) { echo 'Average <i class="fa fa-angle-double-right"></i> '; } else if ($rating->rating == 2) { echo 'Fair <i class="fa fa-angle-double-right"></i> '; } else if ($rating->rating == 1) { echo 'Poor <i class="fa fa-angle-double-right"></i> '; }  ?><?=$rating->rating * 1?></span><i class="fas fa-star text-yellow ml-1" style="font-size: 20px;"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    } else {
                                        if ($detail->status == 10) {
                                            ?>
                                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                                <div class="rating">
                                                    <input type="radio" name="rating" value="5" id="rating-5" checked>
                                                    <label for="rating-5"></label>
                                                    <input type="radio" name="rating" value="4" id="rating-4">
                                                    <label for="rating-4"></label>
                                                    <input type="radio" name="rating" value="3" id="rating-3">
                                                    <label for="rating-3"></label>
                                                    <input type="radio" name="rating" value="2" id="rating-2">
                                                    <label for="rating-2"></label>
                                                    <input type="radio" name="rating" value="1" id="rating-1">
                                                    <label for="rating-1"></label>
                                                    <div class="emoji-wrapper">
                                                        <div class="emoji">
                                                            <svg class="rating-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                <circle cx="256" cy="256" r="256" fill="#ffd93b"/>
                                                                <path d="M512 256c0 141.44-114.64 256-256 256-80.48 0-152.32-37.12-199.28-95.28 43.92 35.52 99.84 56.72 160.72 56.72 141.36 0 256-114.56 256-256 0-60.88-21.2-116.8-56.72-160.72C474.8 103.68 512 175.52 512 256z" fill="#f4c534"/>
                                                                <ellipse transform="scale(-1) rotate(31.21 715.433 -595.455)" cx="166.318" cy="199.829" rx="56.146" ry="56.13" fill="#fff"/>
                                                                <ellipse transform="rotate(-148.804 180.87 175.82)" cx="180.871" cy="175.822" rx="28.048" ry="28.08" fill="#3e4347"/>
                                                                <ellipse transform="rotate(-113.778 194.434 165.995)" cx="194.433" cy="165.993" rx="8.016" ry="5.296" fill="#5a5f63"/>
                                                                <ellipse transform="scale(-1) rotate(31.21 715.397 -1237.664)" cx="345.695" cy="199.819" rx="56.146" ry="56.13" fill="#fff"/>
                                                                <ellipse transform="rotate(-148.804 360.25 175.837)" cx="360.252" cy="175.84" rx="28.048" ry="28.08" fill="#3e4347"/>
                                                                <ellipse transform="scale(-1) rotate(66.227 254.508 -573.138)" cx="373.794" cy="165.987" rx="8.016" ry="5.296" fill="#5a5f63"/>
                                                                <path d="M370.56 344.4c0 7.696-6.224 13.92-13.92 13.92H155.36c-7.616 0-13.92-6.224-13.92-13.92s6.304-13.92 13.92-13.92h201.296c7.696.016 13.904 6.224 13.904 13.92z" fill="#3e4347"/>
                                                            </svg>
                                                            <svg class="rating-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                <circle cx="256" cy="256" r="256" fill="#ffd93b"/>
                                                                <path d="M512 256A256 256 0 0 1 56.7 416.7a256 256 0 0 0 360-360c58.1 47 95.3 118.8 95.3 199.3z" fill="#f4c534"/>
                                                                <path d="M328.4 428a92.8 92.8 0 0 0-145-.1 6.8 6.8 0 0 1-12-5.8 86.6 86.6 0 0 1 84.5-69 86.6 86.6 0 0 1 84.7 69.8c1.3 6.9-7.7 10.6-12.2 5.1z" fill="#3e4347"/>
                                                                <path d="M269.2 222.3c5.3 62.8 52 113.9 104.8 113.9 52.3 0 90.8-51.1 85.6-113.9-2-25-10.8-47.9-23.7-66.7-4.1-6.1-12.2-8-18.5-4.2a111.8 111.8 0 0 1-60.1 16.2c-22.8 0-42.1-5.6-57.8-14.8-6.8-4-15.4-1.5-18.9 5.4-9 18.2-13.2 40.3-11.4 64.1z" fill="#f4c534"/>
                                                                <path d="M357 189.5c25.8 0 47-7.1 63.7-18.7 10 14.6 17 32.1 18.7 51.6 4 49.6-26.1 89.7-67.5 89.7-41.6 0-78.4-40.1-82.5-89.7A95 95 0 0 1 298 174c16 9.7 35.6 15.5 59 15.5z" fill="#fff"/>
                                                                <path d="M396.2 246.1a38.5 38.5 0 0 1-38.7 38.6 38.5 38.5 0 0 1-38.6-38.6 38.6 38.6 0 1 1 77.3 0z" fill="#3e4347"/>
                                                                <path d="M380.4 241.1c-3.2 3.2-9.9 1.7-14.9-3.2-4.8-4.8-6.2-11.5-3-14.7 3.3-3.4 10-2 14.9 2.9 4.9 5 6.4 11.7 3 15z" fill="#fff"/>
                                                                <path d="M242.8 222.3c-5.3 62.8-52 113.9-104.8 113.9-52.3 0-90.8-51.1-85.6-113.9 2-25 10.8-47.9 23.7-66.7 4.1-6.1 12.2-8 18.5-4.2 16.2 10.1 36.2 16.2 60.1 16.2 22.8 0 42.1-5.6 57.8-14.8 6.8-4 15.4-1.5 18.9 5.4 9 18.2 13.2 40.3 11.4 64.1z" fill="#f4c534"/>
                                                                <path d="M155 189.5c-25.8 0-47-7.1-63.7-18.7-10 14.6-17 32.1-18.7 51.6-4 49.6 26.1 89.7 67.5 89.7 41.6 0 78.4-40.1 82.5-89.7A95 95 0 0 0 214 174c-16 9.7-35.6 15.5-59 15.5z" fill="#fff"/>
                                                                <path d="M115.8 246.1a38.5 38.5 0 0 0 38.7 38.6 38.5 38.5 0 0 0 38.6-38.6 38.6 38.6 0 1 0-77.3 0z" fill="#3e4347"/>
                                                                <path d="M131.6 241.1c3.2 3.2 9.9 1.7 14.9-3.2 4.8-4.8 6.2-11.5 3-14.7-3.3-3.4-10-2-14.9 2.9-4.9 5-6.4 11.7-3 15z" fill="#fff"/>
                                                            </svg>
                                                            <svg class="rating-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                <circle cx="256" cy="256" r="256" fill="#ffd93b"/>
                                                                <path d="M512 256A256 256 0 0 1 56.7 416.7a256 256 0 0 0 360-360c58.1 47 95.3 118.8 95.3 199.3z" fill="#f4c534"/>
                                                                <path d="M336.6 403.2c-6.5 8-16 10-25.5 5.2a117.6 117.6 0 0 0-110.2 0c-9.4 4.9-19 3.3-25.6-4.6-6.5-7.7-4.7-21.1 8.4-28 45.1-24 99.5-24 144.6 0 13 7 14.8 19.7 8.3 27.4z" fill="#3e4347"/>
                                                                <path d="M276.6 244.3a79.3 79.3 0 1 1 158.8 0 79.5 79.5 0 1 1-158.8 0z" fill="#fff"/>
                                                                <circle cx="340" cy="260.4" r="36.2" fill="#3e4347"/>
                                                                <g fill="#fff">
                                                                    <ellipse transform="rotate(-135 326.4 246.6)" cx="326.4" cy="246.6" rx="6.5" ry="10"/>
                                                                    <path d="M231.9 244.3a79.3 79.3 0 1 0-158.8 0 79.5 79.5 0 1 0 158.8 0z"/>
                                                                </g>
                                                                <circle cx="168.5" cy="260.4" r="36.2" fill="#3e4347"/>
                                                                <ellipse transform="rotate(-135 182.1 246.7)" cx="182.1" cy="246.7" rx="10" ry="6.5" fill="#fff"/>
                                                            </svg>
                                                            <svg class="rating-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                <circle cx="256" cy="256" r="256" fill="#ffd93b"/>
                                                                <path d="M407.7 352.8a163.9 163.9 0 0 1-303.5 0c-2.3-5.5 1.5-12 7.5-13.2a780.8 780.8 0 0 1 288.4 0c6 1.2 9.9 7.7 7.6 13.2z" fill="#3e4347"/>
                                                                <path d="M512 256A256 256 0 0 1 56.7 416.7a256 256 0 0 0 360-360c58.1 47 95.3 118.8 95.3 199.3z" fill="#f4c534"/>
                                                                <g fill="#fff">
                                                                <path d="M115.3 339c18.2 29.6 75.1 32.8 143.1 32.8 67.1 0 124.2-3.2 143.2-31.6l-1.5-.6a780.6 780.6 0 0 0-284.8-.6z"/>
                                                                <ellipse cx="356.4" cy="205.3" rx="81.1" ry="81"/>
                                                                </g>
                                                                <ellipse cx="356.4" cy="205.3" rx="44.2" ry="44.2" fill="#3e4347"/>
                                                                <g fill="#fff">
                                                                <ellipse transform="scale(-1) rotate(45 454 -906)" cx="375.3" cy="188.1" rx="12" ry="8.1"/>
                                                                <ellipse cx="155.6" cy="205.3" rx="81.1" ry="81"/>
                                                                </g>
                                                                <ellipse cx="155.6" cy="205.3" rx="44.2" ry="44.2" fill="#3e4347"/>
                                                                <ellipse transform="scale(-1) rotate(45 454 -421.3)" cx="174.5" cy="188" rx="12" ry="8.1" fill="#fff"/>
                                                            </svg>
                                                            <svg class="rating-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                <circle cx="256" cy="256" r="256" fill="#ffd93b"/>
                                                                <path d="M512 256A256 256 0 0 1 56.7 416.7a256 256 0 0 0 360-360c58.1 47 95.3 118.8 95.3 199.3z" fill="#f4c534"/>
                                                                <path d="M232.3 201.3c0 49.2-74.3 94.2-74.3 94.2s-74.4-45-74.4-94.2a38 38 0 0 1 74.4-11.1 38 38 0 0 1 74.3 11.1z" fill="#e24b4b"/>
                                                                <path d="M96.1 173.3a37.7 37.7 0 0 0-12.4 28c0 49.2 74.3 94.2 74.3 94.2C80.2 229.8 95.6 175.2 96 173.3z" fill="#d03f3f"/>
                                                                <path d="M215.2 200c-3.6 3-9.8 1-13.8-4.1-4.2-5.2-4.6-11.5-1.2-14.1 3.6-2.8 9.7-.7 13.9 4.4 4 5.2 4.6 11.4 1.1 13.8z" fill="#fff"/>
                                                                <path d="M428.4 201.3c0 49.2-74.4 94.2-74.4 94.2s-74.3-45-74.3-94.2a38 38 0 0 1 74.4-11.1 38 38 0 0 1 74.3 11.1z" fill="#e24b4b"/>
                                                                <path d="M292.2 173.3a37.7 37.7 0 0 0-12.4 28c0 49.2 74.3 94.2 74.3 94.2-77.8-65.7-62.4-120.3-61.9-122.2z" fill="#d03f3f"/>
                                                                <path d="M411.3 200c-3.6 3-9.8 1-13.8-4.1-4.2-5.2-4.6-11.5-1.2-14.1 3.6-2.8 9.7-.7 13.9 4.4 4 5.2 4.6 11.4 1.1 13.8z" fill="#fff"/>
                                                                <path d="M381.7 374.1c-30.2 35.9-75.3 64.4-125.7 64.4s-95.4-28.5-125.8-64.2a17.6 17.6 0 0 1 16.5-28.7 627.7 627.7 0 0 0 218.7-.1c16.2-2.7 27 16.1 16.3 28.6z" fill="#3e4347"/>
                                                                <path d="M256 438.5c25.7 0 50-7.5 71.7-19.5-9-33.7-40.7-43.3-62.6-31.7-29.7 15.8-62.8-4.7-75.6 34.3 20.3 10.4 42.8 17 66.5 17z" fill="#e24b4b"/>
                                                            </svg>
                                                            <svg class="rating-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                <g fill="#ffd93b">
                                                                    <circle cx="256" cy="256" r="256"/>
                                                                    <path d="M512 256A256 256 0 0 1 56.8 416.7a256 256 0 0 0 360-360c58 47 95.2 118.8 95.2 199.3z"/>
                                                                </g>
                                                                <path d="M512 99.4v165.1c0 11-8.9 19.9-19.7 19.9h-187c-13 0-23.5-10.5-23.5-23.5v-21.3c0-12.9-8.9-24.8-21.6-26.7-16.2-2.5-30 10-30 25.5V261c0 13-10.5 23.5-23.5 23.5h-187A19.7 19.7 0 0 1 0 264.7V99.4c0-10.9 8.8-19.7 19.7-19.7h472.6c10.8 0 19.7 8.7 19.7 19.7z" fill="#e9eff4"/>
                                                                <path d="M204.6 138v88.2a23 23 0 0 1-23 23H58.2a23 23 0 0 1-23-23v-88.3a23 23 0 0 1 23-23h123.4a23 23 0 0 1 23 23z" fill="#45cbea"/>
                                                                <path d="M476.9 138v88.2a23 23 0 0 1-23 23H330.3a23 23 0 0 1-23-23v-88.3a23 23 0 0 1 23-23h123.4a23 23 0 0 1 23 23z" fill="#e84d88"/>
                                                                <g fill="#38c0dc">
                                                                    <path d="M95.2 114.9l-60 60v15.2l75.2-75.2zM123.3 114.9L35.1 203v23.2c0 1.8.3 3.7.7 5.4l116.8-116.7h-29.3z"/>
                                                                </g>
                                                                <g fill="#d23f77">
                                                                    <path d="M373.3 114.9l-66 66V196l81.3-81.2zM401.5 114.9l-94.1 94v17.3c0 3.5.8 6.8 2.2 9.8l121.1-121.1h-29.2z"/>
                                                                </g>
                                                                <path d="M329.5 395.2c0 44.7-33 81-73.4 81-40.7 0-73.5-36.3-73.5-81s32.8-81 73.5-81c40.5 0 73.4 36.3 73.4 81z" fill="#3e4347"/>
                                                                <path d="M256 476.2a70 70 0 0 0 53.3-25.5 34.6 34.6 0 0 0-58-25 34.4 34.4 0 0 0-47.8 26 69.9 69.9 0 0 0 52.6 24.5z" fill="#e24b4b"/>
                                                                <path d="M290.3 434.8c-1 3.4-5.8 5.2-11 3.9s-8.4-5.1-7.4-8.7c.8-3.3 5.7-5 10.7-3.8 5.1 1.4 8.5 5.3 7.7 8.6z" fill="#fff" opacity=".2"/>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                                <div class="card p-2 m-0 mb-3 shadow-none" style="border: 1px dashed grey;">
                                                    <span class="fw800 ffSystemUi text-center text-<?=$status_color?>" style="font-size: 20px;"><i class="<?=$status_icon?> mr-2"></i><?=$detail->status_nama?></span>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                                <div class="form-group">
                                                    <textarea class="form-control form-control-sm ffRoboto fs14" name="feedback" rows="5" placeholder="Isi jika ada feedback tambahan..."></textarea>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <div class="col-sm-6 col-6">
                                                        <button type="button" class="btn btn-md btn-default btn-block rounded-pill fs14 ffRoboto" id="showTicketBtn">Sembunyikan Tiket</button>
                                                    </div>
                                                    <div class="col-sm-6 col-6">
                                                        <input type="hidden" name="tiket_id" value="<?=$tiket_id?>">
                                                        <input type="hidden" name="pengaju_id" value="<?=$pegawai->id?>">
                                                        <button onclick="return confirm('Apakah anda yakin akan memberi rating tiket ini?');" class="btn btn-md btn-success btn-block rounded-pill fs14 ffRoboto form-rating-save" type="submit" value="submit" name="submit"><img class="dnone form-rating-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan Rating <i class="fa fa-check"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        } else {
                                            ?>
                                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                                <div class="card p-2 m-0 shadow-none" style="border: 1px dashed grey;">
                                                    <span class="fw800 ffSystemUi text-center text-<?=$status_color?>" style="font-size: 20px;"><i class="<?=$status_icon?> mr-2"></i><?=$detail->status_nama?></span>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                    }
                                    ?>
                                    <div class="mt-3 col-sm-12" id="ticketDetails">
                                        <div class="row">
                                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                                <table class="table table-sm table-bordered text-left ffRoboto fs14">
                                                    <tr style="background: beige;">
                                                        <td colspan="3" align="center">Data Pemohon</td>
                                                    </tr>
                                                    <tr>
                                                        <td width="25%">Nama</td>
                                                        <td width="1%">:</td>
                                                        <td><?=$detail->pengaju_nama?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Satuan Kerja</td>
                                                        <td>:</td>
                                                        <td><?=$detail->pengaju_satker?></td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                                <table class="table table-sm table-bordered text-left ffRoboto fs14">
                                                    <tr style="background: beige;">
                                                        <td colspan="3" align="center">Rincian Layanan</td>
                                                    </tr>
                                                    <tr>
                                                        <td width="25%">Layanan</td>
                                                        <td width="1%">:</td>
                                                        <td><?=$detail->layanan_nama?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Kategori</td>
                                                        <td>:</td>
                                                        <td><?=$detail->kategori_nama?> - <?=$detail->kategori_sub_nama?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tanggal Pengajuan</td>
                                                        <td>:</td>
                                                        <td><?=tanggal7($detail->tanggal_pengajuan)?> - <?=date('H:i A', strtotime($detail->tanggal_pengajuan))?></td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-left">
                                                <h5 class="ffSystemUi fw600 fs16 mb-3"><i class="fa fa-info-circle mr-2"></i><?=$detail->judul?></h5>
                                                <div class="card p-3 m-0 shadow-none bg-light" style="border: 1px dashed grey;min-height: 150px;">
                                                    <div class="ffRoboto fs14"><?=$detail->deskripsi?></div>
                                                </div>
                                                <?php
                                                if ($lampiran) {
                                                    ?>
                                                    <h5 class="ffSystemUi fw600 fs16 mb-1 mt-3"><i class="fa fa-link mr-2"></i>Bukti Dukung</h5>
                                                    <div class="card p-0 m-0 shadow-none border-0">
                                                        <div class="row">
                                                            <?php
                                                            foreach ($lampiran as $row_lampiran) {
                                                                ?>
                                                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-2">
                                                                    <ul class="products-list ul-attachment border rounded p-2">
                                                                        <li class="item item-attachment mb-0 p-0">
                                                                            <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_lampiran->file_tipe))?></div>
                                                                            <div class="product-info item-attachment-info" id="product-info">
                                                                                <a data-id="<?=$row_lampiran->id?>" class="ffSystemUi product-title text-primary cpointer fw600 access-link"><?=renameFileToUUID($row_lampiran->file_pendukung)?></a><br>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <?php
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>

                                                <?php
                                                if (trim($detail->deskripsi_pending) != '') {
                                                    ?>
                                                    <div class="card p-3 m-0 mt-3 shadow-none border" style="background:#fefbea;">
                                                        <div class="row">
                                                            <div class="col-sm-12">
                                                                <h5 class="ffSystemUi fw600 fs16 mb-3 text-warning"><i class="fa fa-clock mr-2"></i>Alasan Pending</h5>
                                                                <div class="card p-3 m-0 shadow-none bg-light" style="border: 1px dashed grey;">
                                                                    <div class="ffRoboto fs14"><?=$detail->deskripsi_pending?></div>
                                                                </div>
                                                                <?php
                                                                if ($lampiran_pending) {
                                                                    ?>
                                                                    <h5 class="ffSystemUi fw600 fs16 mb-1 mt-3 text-warning"><i class="fa fa-link mr-2"></i>Bukti Dukung</h5>
                                                                    <div class="card p-0 m-0 shadow-none border-0" style="background:#fefbea;">
                                                                        <div class="row">
                                                                            <?php
                                                                            foreach ($lampiran_pending as $row_lampiran_pending) {
                                                                                ?>
                                                                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-2">
                                                                                    <ul class="products-list ul-attachment border bg-white rounded p-2">
                                                                                        <li class="item item-attachment mb-0 p-0">
                                                                                            <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_lampiran_pending->file_tipe))?></div>
                                                                                            <div class="product-info item-attachment-info" id="product-info">
                                                                                                <a data-id="<?=$row_lampiran_pending->id?>" class="ffSystemUi product-title text-primary cpointer fw600 access-link"><?=renameFileToUUID($row_lampiran_pending->file_pendukung)?></a><br>
                                                                                            </div>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                                <?php
                                                                            }
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>

                                                <?php
                                                if (trim($detail->deskripsi_selesai) != '') {
                                                    ?>
                                                    <div class="card p-3 m-0 mt-3 shadow-none border" style="background:#effff0;">
                                                        <div class="row">
                                                            <div class="col-sm-12">
                                                                <h5 class="ffSystemUi fw600 fs16 mb-3 text-success"><i class="fa fa-check-circle mr-2"></i>Jawaban Penyelesaian</h5>
                                                                <div class="card p-3 m-0 shadow-none bg-light" style="border: 1px dashed grey">
                                                                    <div class="ffRoboto fs14"><?=$detail->deskripsi_selesai?></div>
                                                                </div>
                                                                <?php
                                                                if ($lampiran_selesai) {
                                                                    ?>
                                                                    <h5 class="ffSystemUi fw600 fs16 mb-1 mt-3 text-success"><i class="fa fa-link mr-2"></i>Bukti Dukung Penyelesaian</h5>
                                                                    <div class="card p-0 m-0 shadow-none border-0" style="background:#effff0;">
                                                                        <div class="row">
                                                                            <?php
                                                                            foreach ($lampiran_selesai as $row_lampiran_selesai) {
                                                                                ?>
                                                                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-2">
                                                                                    <ul class="products-list ul-attachment border bg-white rounded p-2">
                                                                                        <li class="item item-attachment mb-0 p-0">
                                                                                            <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_lampiran_selesai->file_tipe))?></div>
                                                                                            <div class="product-info item-attachment-info" id="product-info">
                                                                                                <a data-id="<?=$row_lampiran_selesai->id?>" class="ffSystemUi product-title text-primary cpointer fw600 access-link"><?=renameFileToUUID($row_lampiran_selesai->file_pendukung)?></a><br>
                                                                                            </div>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                                <?php
                                                                            }
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                ?>

                                                <h5 class="ffSystemUi fw600 fs16 mb-1 mt-3"><i class="fa fa-clock mr-2"></i>Informasi Histori Pengajuan</h5>
                                                <div class="card shadow-none border m-0 mt-3">
                                                    <div class="card-body p-0">
                                                        <div style="height: auto;max-height:400px;overflow-y:auto;overflow-x:hidden;">
                                                            <div class="row">
                                                                <div class="col-sm-12">
                                                                    <div class="container fs14">
                                                                        <?php
                                                                        if ($log)
                                                                        {
                                                                            ?>
                                                                            <div class="timeline">
                                                                                <?php
                                                                                foreach ($log as $row)
                                                                                {
                                                                                    ?>
                                                                                    <div class="entry">
                                                                                        <div class="title mt-2">
                                                                                            <h3 class="text-dark fw200"><i class="fa fa-clock mr-1"></i><?=tanggal5($row->created_on) ?> - <?=date('H:i A', strtotime($row->created_on))?></h3>
                                                                                        </div>
                                                                                        <div class="body mt-2">
                                                                                            <p class="text-dark" style="font-weight:200;"><?=$row->keterangan?> <?php if($row->catatan != '') { echo '<span class="fcorange">('.$row->catatan.')</span>'; } ?></p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <?php
                                                                                }
                                                                                ?>
                                                                            </div>
                                                                            <?php
                                                                        }
                                                                        else
                                                                        {
                                                                            ?>
                                                                            <h6 class="fw800 fcwhite bg-light rounded fs14 p-2 my-3 mx-2 text-center"><i class="fa fa-info-circle"></i> Histori pengajuan belum tersedia</h6>
                                                                            <?php
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="text-center p-2 mt-3 border rounded-lg bg-light">
                                                    <h4 class="fw800 ffSystemUi">Online Support</h4>
                                                    <h6 class="fs14 mt-2 fw200 ffSystemUi">Butuh bantuan? silahkan hubungi kami disini</h6>
                                                    <a href="https://wa.me/6281xxxxxxxxx" target="_blank" class="btn btn-sm btn-default ffSystemUi fw600 rounded-pill"><i class="fa fa-lg fa-whatsapp mr-1 text-success"></i> <span class="h6 ffSystemUi fw200">WhatsApp</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
						<?php echo form_close()?>
                    </div>
                    <div class="col-sm-3 col-md-0 col-lg-3">
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
<div id="activator"></div>
<script type="text/javascript">
    $(document).ready(function () {
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $('#showTicketBtn').click(function() {
            $('#ticketDetails').slideToggle();
            
            if ($(this).text() === 'Sembunyikan Tiket') {
                $(this).text('Tampilkan Tiket');
            } else {
                $(this).text('Sembunyikan Tiket');
            }
        });

        $(".access-link").on("click", function(e) {
            var id = $(this).attr('data-id');
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>api/pasti/tiket_lampiran',
                data: {
                    id: id
                },
                dataType: 'html',
                success: function (data) {
                    $('#activator').html(data);
                }
            });
        });

        $("#form-rating").on("submit", function(e) {
			var form     = $('#form-rating')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>api/pasti/tiket_rating_save';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-rating-loading').show(); 
					$('.form-rating-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
                        setTimeout(function(){ 
                            location.reload();
						}, 1000);
					} else {
						setTimeout(function(){ 
							$('.form-rating-loading').hide(); 
							$('.form-rating-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
    });
</script>