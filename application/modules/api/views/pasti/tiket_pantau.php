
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
                        <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-pantau"'); ?>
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
                                        <h5 class="fs18 ffSystemUi mb-3 mt-3" id="title"><?=$toolbar_title?> <img class="dnone form-pantau-loading" src="<?php echo base_url(); ?>loading.gif"></h5>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                        <div class="card p-2 m-0 mb-3 shadow-none" style="border: 1px dashed grey;">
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
                                            ?>
                                            <span class="fw800 ffSystemUi text-center text-<?=$status_color?>" style="font-size: 20px;"><i class="<?=$status_icon?> mr-2"></i><?=$detail->status_nama?></span>
                                        </div>
                                    </div>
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
    });
</script>