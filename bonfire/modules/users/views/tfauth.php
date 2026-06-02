
<style>
    body {
        background-image: none !important;
    }
    .card {
        box-shadow:0 4px 24px 0 rgba(34, 41, 47, 0.1);
        border-radius:0.5rem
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

    @media (min-width: 320px) and (max-width: 767px){
        .brand-image {
            width:30%;
            margin-bottom:10px;
        }
        .card {
            margin: 20px 10px;
        }
    }

    @media (min-width: 768px) and (max-width: 1024px){
        .brand-image {
            width:20%;
            margin-bottom:10px;
        }
        .card {
            margin: 70px 10px;
        }
    }

    @media (min-width: 1024px){
        .brand-image {
            width:30%;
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
        min-width: 35%;
    }

    .btn-success {
        background-color: #63d252 !important;
        border-color: #63d252 !important;
        background-image:none;
        min-width: 35%;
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
</style>
<body class="hold-transition sidebar-mini layout-navbar-fixed" style="background-image:url('<?=base_url()?>uploads/image/simwas_konfirmasi.png');background-size: cover;">
	<div class="wrapper">
        <section class="content">
	        <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-4 col-md-1 col-lg-4">
                    </div>
                    <div class="col-sm-4 col-md-10 col-lg-4">
                        <div class="card shadow-none border">
                            <div class="card-body text-center">
		                        <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image mt-3">
                                <br>
                                <div class="row">
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-4">
                                        <h3 class="fw800 ffSystemUi mb-0 colorPrimary">SIMWAS</h3>
                                    </div>
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-12">
                                        <h4 class="fs18 ffRoboto fw800 mb-4 mt-3" id="title">Multi-Factor Authentication Setup</h4>
                                    </div>
                                    <div class="col-sm-12">
                                        <div id="content-auth">
                                        </div>
                                        <div id="content-method">
                                            <div class="fs14 ffRoboto text-left">
                                                <h5 class="fs14 mb-1">Pilih Metode Verifikasi MFA Anda</h5>
                                                <p class="mb-0">Sebelum melanjutkan, pilih metode verifikasi multi faktor (MFA) yang paling nyaman untuk Anda. Dengan MFA, keamanan akun Anda akan lebih terjamin. Pilihlah dari salah satu opsi berikut:</p>
                                                <ol class="pl-4">
                                                    <li><strong>Google Authenticator</strong>: Dapatkan kode verifikasi secara instan melalui aplikasi Google Authenticator di ponsel Anda. Mudah dan cepat!</li>
                                                    <li><strong>WhatsApp</strong>: Terima kode verifikasi langsung ke WhatsApp Anda. Praktis dan tidak perlu repot!</li>
                                                    <li><strong>Email</strong>: Dapatkan kode verifikasi melalui email Anda. Pastikan untuk memeriksa inbox atau folder spam jika tidak terlihat.</li>
                                                </ol>
                                                <p>Pilih salah satu metode di bawah untuk melanjutkan proses verifikasi dan amankan akun Anda dengan lebih baik!</p>
                                            </div>
                                            <div class="alert border bg-white mt-2 mb-0 p-2 via google-authenticator">
                                                <h5 class="text-black ffSystemUi fs16 mb-0 fw200">
                                                    <img src="<?php echo base_url(); ?>uploads/icon/icon-google-authenticator.png" class="brand-icon">
                                                    <span class="ml-1">Google Authenticator</span>
                                                </h5>
                                            </div>
                                            <div class="alert border bg-white mt-2 mb-0 p-2 via whatsapp">
                                                <h5 class="text-black ffSystemUi fs16 mb-0 fw200">
                                                    <img src="<?php echo base_url(); ?>uploads/icon/icon-whatsapp.png" class="brand-icon">
                                                    <span class="ml-1">WhatsApp One-Time Password</span>
                                                </h5>
                                            </div>
                                            <div class="alert border bg-white mt-2 mb-0 p-2 via email">
                                                <h5 class="text-black ffSystemUi fs16 mb-0 fw200">
                                                    <img src="<?php echo base_url(); ?>uploads/icon/icon-email.png" class="brand-icon">
                                                    <span class="ml-1">Email One-Time Password</span>
                                                </h5>
                                            </div>
                                            <div class="ffRoboto mt-3">
                                                <center>
                                                    <span class="need-help cpointer text-primary fs14">Butuh bantuan?</span>
                                                </center>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-1 col-lg-4">
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
<div id="activator"></div>
<script>
    function placeholder(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-0 m-0 p-0">';
		loading += '<div class="ph-col-12 p-0 m-0">';
		loading += '<div class="ph-row">';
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

	$(document).ready(function () {
		$('body').on('click', '.google-authenticator', function() {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>tfauth_google_authenticator',
                dataType: 'html',
                data: {
                    id: '<?=$id?>', 
                },
                beforeSend: function() {
                    $('#title').html('Multi-Factor Authentication Setup');
                    $('#content-method').hide();
                    $('#content-auth').show();
                    placeholder("content-auth");
                },
                success: function(dt) {
                    setTimeout(function() {
                        $('#content-auth').html(dt);
                        $('#title').html('MFA - Google Authenticator');
                    }, 500);
                }
            });
        });

        $('body').on('click', '.whatsapp', function() {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>tfauth_whatsapp',
                dataType: 'html',
                data: {
                    id: '<?=$id?>', 
                },
                beforeSend: function() {
                    $('#title').html('Multi-Factor Authentication Setup');
                    $('#content-method').hide();
                    $('#content-auth').show();
                    placeholder("content-auth");
                },
                success: function(dt) {
                    setTimeout(function() {
                        $('#content-auth').html(dt);
                        $('#title').html('MFA - WhatsApp One-Time Password');
                    }, 500);
                }
            });
        });

        $('body').on('click', '.email', function() {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>tfauth_email',
                dataType: 'html',
                data: {
                    id: '<?=$id?>', 
                },
                beforeSend: function() {
                    $('#title').html('Multi-Factor Authentication Setup');
                    $('#content-method').hide();
                    $('#content-auth').show();
                    placeholder("content-auth");
                },
                success: function(dt) {
                    setTimeout(function() {
                        $('#content-auth').html(dt);
                        $('#title').html('MFA - Email One-Time Password');
                    }, 500);
                }
            });
        });

		$('body').on('click', '.back', function() {
            $('#title').html('Multi-Factor Authentication Setup');
            $('#content-auth').html('');
            $('#content-auth').hide();
            $('#content-method').show();
        });

        $('body').on('click', '.need-help', function() {
            window.open("https://wa.me/6281xxxxxxxxx", "_blank");
        });
    });
</script>