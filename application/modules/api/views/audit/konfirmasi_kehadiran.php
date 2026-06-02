<style>
    .card {
        box-shadow:0 4px 24px 0 rgba(34, 41, 47, 0.1);
        border-radius:0.5rem
    }

    
    @media (min-width: 320px) and (max-width: 767px){
        .brand-image {
            width:25%;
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
            width:10%;
            margin-bottom:10px;
        }
        .card {
            margin: 70px 10px;
        }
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
</style>
<?php
if ($detail->negara_id == 62) {
    if (trim($detail->lokasi_detail) != '') {
        $tempat_penugasan = $detail->lokasi_detail;
    } else {
        if ($lokasi) {
            if (trim($lokasi[0]->lokasi_detail) != '') {
                $tempat_penugasan = $lokasi[0]->lokasi_detail;
            } else {
                $tempat_penugasan = 'Belum Ditentukan';
            }
        } else {
            $tempat_penugasan = 'Belum Ditentukan';
        }
    }
} else {
    if (trim($detail->lokasi_detail) != '') {
        $tempat_penugasan = $detail->lokasi_detail;
    } else {
        if ($lokasi) {
            if (trim($lokasi[0]->lokasi_detail) != '') {
                $tempat_penugasan = $lokasi[0]->lokasi_detail;
            } else {
                $tempat_penugasan = 'Belum Ditentukan';
            }
        } else {
            $tempat_penugasan = 'Belum Ditentukan';
        }
    }
}

$hari_penugasan = tanggal6($detail->start_date, $detail->end_date);
?>
<body class="hold-transition sidebar-mini layout-navbar-fixed" style="background-image:url('<?=base_url()?>uploads/image/simwas_konfirmasi.png');background-size: cover;">
	<div class="wrapper">
        <section class="content">
	        <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-2">
                    </div>
                    <div class="col-sm-8">
                        <div class="card">
                            <div class="card-body text-center">
		                        <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image">
                                <br>
                                <div class="row">
                                    <div class="col-sm-5 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-2">
                                        <h4 class="fw800 ffSystemUi mb-0 colorPrimary">SIMWAS</h4>
                                    </div>
                                    <div class="col-sm-5 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <?php
                                    if ($detail && $this->auth->user_id()) {
                                        ?>
                                        <div class="col-sm-12">
                                            <h4 class="fw200 fs16 ffSystemUi mb-0 colorPrimary">KONFIRMASI KEHADIRAN</h4>
                                            <br>
                                            <h5 class="fs14 ffRoboto colorSecondary">Kepada Yth.</h5>
                                            <h4 class="fw800 ffSystemUi text-yellow mb-0"><?=$detail->nama_pegawai?></h4>
                                            <br>
                                            <h5 class="fs14 ffRoboto colorSecondary">Untuk konfirmasi kehadiran dalam kegiatan</h5>
                                            <h4 class="fw400 ffSystemUi fs16 colorPrimary">"<?php if ($detail->judul != '') { echo $detail->judul; } else { echo 'Belum Ada Judul'; } ?>"</h4>
                                        </div>
                                        <div class="col-sm-12">
                                            <table class="fs14 ffRoboto table-sm mb-0 text-left">
                                                <tr>
                                                    <td class="align-top">Hari</td>
                                                    <td class="align-top" width="1%">:</td>
                                                    <td class="align-top"><?=$hari_penugasan?></td>
                                                </tr>
                                                <tr>
                                                    <td class="align-top">Tempat</td>
                                                    <td class="align-top" width="1%">:</td>
                                                    <td class="align-top"><?=$tempat_penugasan?></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-sm-12 fs14 ffSystemUi">
                                            <br>
                                            <?php
                                            if ($detail->konfirmasi_status != 0) {
                                                ?>
                                                <div class="alert alert-success bg-green-light mt-2 mb-0">
                                                    <h5 class="ffRoboto text-success fs14 mb-0">Terimakasih atas konfirmasinya 😊</h5>
                                                </div>
                                                <?php
                                            } else {
                                                ?>
                                                <button type="button" class="btn btn-md fw800 mr-1 rounded-lg btn-success konfirmasi" id="1">Hadir</button>
                                                <button type="button" class="btn btn-md fw800 ml-1 rounded-lg btn-danger konfirmasi" id="2">Tidak Hadir</button>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                        <?php
                                    } else {
                                        ?>
                                        <div class="col-sm-12 fs14 ffSystemUi">
                                            <div class="alert alert-danger bg-red-light mt-2 mb-0">
                                                <h5 class="ffRoboto text-danger fs14 mb-0"><i class="fa fa-warning mr-2"></i>Mohon maaf halaman tidak tersedia</h5>
                                            </div>
                                            <br>
                                            <br>
                                            <a href="https://wa.me/6281xxxxxxxxx" target="_blank" class="btn btn-md fw200 mr-1 rounded-lg btn-success border-0 rounded-pill fs14 ffRoboto"><i class="fa fa-whatsapp fa-lg mr-2"></i>Hubungi Administrator</a>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
<div id="activator"></div>
<script>
	$(document).ready(function () {
		$('body').on('click', '.konfirmasi', function(e) {
            var status = $(this).attr('id');
            $.ajax({
				url: '<?php echo site_url();?>api/audit/konfirmasi_kehadiran_form/<?=base64_encode($internal_id)?>/<?=base64_encode($pegawai_id)?>/'+btoa(status),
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
            e.preventDefault();
        });
    });
</script>