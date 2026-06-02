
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
</style>
<body class="hold-transition sidebar-mini layout-navbar-fixed" style="background-image:url('<?=base_url()?>uploads/image/simwas_konfirmasi.png') !important;background-size: cover;">
	<div class="wrapper">
        <section class="content">
	        <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-3 col-md-0 col-lg-3">
                    </div>
                    <div class="col-sm-6 col-md-12 col-lg-6">
                        <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-pengembalian"'); ?>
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
                                        <h5 class="fs18 ffRoboto fw800 mb-3 mt-3" id="title"><?=$toolbar_title?> <img class="dnone form-pengembalian-loading" src="<?php echo base_url(); ?>loading.gif"></h5>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-6 col-lg-6">
                                        <table class="table table-sm table-bordered text-left ffRoboto fs14">
                                            <tr style="background: beige;">
                                                <td colspan="3" align="center">Data Peminjam</td>
                                            </tr>
                                            <tr>
                                                <td width="25%">Nama</td>
                                                <td width="1%">:</td>
                                                <td><?=$data_peminjaman->pegawai_nama?></td>
                                            </tr>
                                            <tr>
                                                <td>NIP</td>
                                                <td>:</td>
                                                <td><?=$data_peminjaman->pegawai_nip?></td>
                                            </tr>
                                            <tr>
                                                <td>Jabatan</td>
                                                <td>:</td>
                                                <td><?=$data_peminjaman->pegawai_jabatan?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-6 col-lg-6">
                                        <table class="table table-sm table-bordered text-left ffRoboto fs14">
                                            <tr style="background: beige;">
                                                <td colspan="3" align="center">Data Aset Yang Dipinjam</td>
                                            </tr>
                                            <tr>
                                                <td width="25%">NUP</td>
                                                <td width="1%">:</td>
                                                <td><?=$data_aset->nup?></td>
                                            </tr>
                                            <tr>
                                                <td>Nama Unit</td>
                                                <td>:</td>
                                                <td><?=$data_aset->nama_barang?></td>
                                            </tr>
                                            <tr>
                                                <td>Merek</td>
                                                <td>:</td>
                                                <td><?=$data_aset->merk?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                        <table class="table table-sm table-bordered text-left ffRoboto fs14">
                                            <tr style="background: beige;">
                                                <td align="center">Untuk Keperluan</td>
                                            </tr>
                                            <tr>
                                                <td><?=$data_peminjaman->keterangan?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-12 col-sm-12 text-left ffRoboto fs14">
                                        <div class="form-group row">
                                            <label class="col-12 col-sm-3">Tanggal Peminjaman : </label>
                                            <div class="col-12 col-sm-4">
                                                <input type="text" class="form-control form-control-sm" value="<?=tanggal2($data_peminjaman->tanggal_peminjaman)?>" readonly />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12 col-sm-3">Tanggal Pengembalian : </label>
                                            <div class="col-12 col-sm-4">
                                                <input type="text" class="form-control form-control-sm" value="<?=tanggal2($data_peminjaman->tanggal_pengembalian)?>" readonly />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12 col-sm-3">Tanggal Penyerahan : </label>
                                            <div class="col-12 col-sm-4">
                                                <input type="text" class="form-control form-control-sm" value="<?=tanggal2($data_pengembalian->tanggal)?>" readonly />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12 col-sm-3">Surat Peminjaman : </label>
                                            <div class="col-12 col-sm-6">
                                                <a href="<?=site_url()?>ebmn/ebmn/surat_pengajuan_pdf/<?=base64_encode($data_peminjaman->kode_pengajuan)?>/<?=base64_encode('ALL')?>" class="btn btn-default btn-sm" target="_blank"><i class="fa fa-file-pdf-o mr-2"></i><?php if ($data_peminjaman->nomor == null || $data_peminjaman->nomor == '-' || $data_peminjaman->nomor == '0') { echo 'Surat Peminjaman'; } else { echo $data_peminjaman->nomor; } ?></a>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12 col-sm-3">Surat Pengembalian : </label>
                                            <div class="col-12 col-sm-6">
                                                <a href="<?=site_url()?>ebmn/ebmn/surat_pengembalian_pdf/<?=base64_encode($data_pengembalian->kode)?>" class="btn btn-default btn-sm" target="_blank"><i class="fa fa-file-pdf-o mr-2"></i><?php if ($data_pengembalian->nomor == null || $data_pengembalian->nomor == '-' || $data_pengembalian->nomor == '0') { echo 'Surat Peminjaman'; } else { echo $data_pengembalian->nomor; } ?></a>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12 col-sm-3">Kondisi Terakhir : </label>
                                            <div class="col-12 col-sm-9"><?php if ($data_pengembalian->kondisi != '') { echo $data_pengembalian->kondisi; } else { echo '-'; } ?></div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12 col-sm-3">Foto Terakhir : </label>
                                            <div class="col-12 col-sm-9">
                                                <?php
                                                if ($foto_kondisi) {
                                                    echo '<ol class="pl-3 mb-0">';
                                                    foreach ($foto_kondisi as $row_foto) {
                                                        ?>
                                                        <li>
                                                            <a class="fs14" href="<?=base_url().'uploads/lampiran/ebmn/'.$row_foto->file_pendukung?>" target="_blank">
                                                                <?=$row_foto->file_pendukung?>
                                                            </a>
                                                        </li>
                                                        <?php
                                                    }
                                                    echo '</ol>';
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12 col-sm-3">Verifikator : </label>
                                            <div class="col-12 col-sm-6">
                                                <a href="#" class="btn btn-default btn-sm mb-1">
                                                    <img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1">
                                                    <?php if ($data_verifikator) { echo $data_verifikator->nama; } else { echo '-'; } ?>
                                                </a>
                                                <br>
                                                <?php
                                                if ($data_pengembalian->verifikasi == 1) {
                                                    ?>
                                                    <a href="#" class="btn btn-sm">
                                                        <?php if ($data_verifikator) { echo '<i class="fa fa-check-circle text-success"></i> <i class="fs14">'.$data_pengembalian->verifikasi_on.'</i>'; } else { echo '-'; } ?>
                                                    </a>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-12 col-sm-3">Validator : </label>
                                            <div class="col-12 col-sm-6">
                                                <a href="#" class="btn btn-default btn-sm mb-1">
                                                    <img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1">
                                                    <?php if ($data_validator) { echo $data_validator->nama; } else { echo '-'; } ?>
                                                </a>
                                                <br>
                                                <?php
                                                if ($data_pengembalian->validasi == 1) {
                                                    ?>
                                                    <a href="#" class="btn btn-sm">
                                                        <?php if ($data_validator) { echo '<i class="fa fa-check-circle text-success"></i> <i class="fs14">'.$data_pengembalian->validasi_on.'</i>'; } else { echo '-'; } ?>
                                                    </a>
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <?php
                                        if ($data_pengembalian->pengajuan_status == 5 || $data_pengembalian->pengajuan_status == 7 || $data_pengembalian->pengajuan_status == 8) {
                                            ?>
                                            <div class="form-group row">
                                                <label class="col-12 col-sm-3">Approval : </label>
                                                <div class="col-12 col-sm-6">
                                                    <a href="#" class="btn btn-default btn-sm mb-1">
                                                        <img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1">
                                                        <?php if ($data_approval) { echo $data_approval->nama; } else { echo '-'; } ?>
                                                    </a>
                                                    <br>
                                                    <?php
                                                    if ($data_pengembalian->approval == 1) {
                                                        ?>
                                                        <a href="#" class="btn btn-sm">
                                                            <?php if ($data_approval) { echo '<i class="fa fa-check-circle text-success"></i> <i class="fs14">'.$data_pengembalian->approval_on.'</i>'; } else { echo '-'; } ?>
                                                        </a>
                                                        <?php
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                    <?php
                                    if ($akses_validator && $data_pengembalian->pengajuan_status == 4) {
                                        ?>
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                            <input type="hidden" name="pengembalian_id" value="<?=$pengembalian_id?>" />
                                            <input type="hidden" name="status_pengajuan" id="status_pengajuan" value="<?=$data_pengembalian->pengajuan_status?>" />
                                            <button onclick="return confirm('Apakah anda yakin akan menolak pengajuan tersebut?');" type="submit" class="btn btn-sm btn-danger w-25 fw800 form-pengembalian-save" id="6" name="tolak_validasi" value="6">Tolak</button>
                                            <button onclick="return confirm('Apakah anda yakin akan menyetujui pengajuan tersebut?');" type="submit" class="btn btn-sm btn-success w-25 fw800 form-pengembalian-save" id="5" name="setuju_validasi" value="5">Setujui</button>
                                        </div>
                                        <?php
                                    } else if ($akses_approval && $data_pengembalian->pengajuan_status == 5) {
                                        ?>
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                            <input type="hidden" name="pengembalian_id" value="<?=$pengembalian_id?>" />
                                            <input type="hidden" name="status_pengajuan" id="status_pengajuan" value="<?=$data_pengembalian->pengajuan_status?>" />
                                            <button onclick="return confirm('Apakah anda yakin akan menolak pengajuan tersebut?');" type="submit" class="btn btn-sm btn-danger w-25 fw800 form-pengembalian-save" id="8" name="tolak_approval" value="8">Tolak</button>
                                            <button onclick="return confirm('Apakah anda yakin akan menyetujui pengajuan tersebut?');" type="submit" class="btn btn-sm btn-success w-25 fw800 form-pengembalian-save" id="7" name="setuju_approval" value="7">Setujui</button>
                                        </div>
                                        <?php
                                    } else {
                                        if ($akses_validator) {
                                            ?>
                                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                                <a href="<?=site_url()?>ebmn/approval/validasi_pesanan" class="btn btn-sm btn-default fw800"><i class="fas fa-home mr-1"></i>Kembali Ke Halaman Validasi</a>
                                            </div>
                                            <?php
                                        } else if ($akses_approval) {
                                            ?>
                                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                                <a href="<?=site_url()?>ebmn/approval/peminjaman" class="btn btn-sm btn-default fw800"><i class="fas fa-home mr-1"></i>Kembali Ke Halaman Persetujuan</a>
                                            </div>
                                            <?php
                                        } else {
                                            ?>
                                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                                <a href="<?=site_url()?>ebmn" class="btn btn-sm btn-default fw800"><i class="fas fa-home mr-1"></i>Kembali Ke Dashboard</a>
                                            </div>
                                            <?php
                                        }
                                    }
                                    ?>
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

        $(".form-pengembalian-save").on("click", function(e) {
            var status = $(this).attr('id');
            $('#status_pengajuan').val(status);
        });
        
        $("#form-pengembalian").on("submit", function(e) {
			var form     = $('#form-pengembalian')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>api/ebmn/approval_pengembalian_save';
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
					$('.form-pengembalian-loading').show(); 
					$('.form-pengembalian-save').attr('disabled','disabled');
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
							$('.form-pengembalian-loading').hide(); 
							$('.form-pengembalian-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
    });
</script>