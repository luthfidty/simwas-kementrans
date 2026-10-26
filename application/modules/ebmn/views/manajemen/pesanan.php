<script src="https://cdnjs.cloudflare.com/ajax/libs/simplePagination.js/1.6/jquery.simplePagination.js"></script>
<style type="text/css">
	.content-wrapper {
		background: #f5f5f5;
	}
	.card-shadow-none {
		box-shadow: none !important;
	}
	.card-shadow-none::-webkit-scrollbar {
		display: none;
	}
	.tr-border-hover {
		cursor: pointer;
		color: grey;
	}
	.tr-border-hover:hover {
		background: aliceblue;
		color: #323d90 !important;
		font-weight: 800;
	}
	.tborder {
		border-top: none !important;
	}
	.tvalign {
		vertical-align: middle !important;
	}
	.pic-1 {
		width: 80px;
		height: 60px;
		object-fit: cover;
	}
	.no_availaible {
		background: antiquewhite;
		text-align: center;
	}
	article.breadcrumbs {
		display: none;
	}
	.fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
	.fcsecondary {
		color: #ff5e1f;
	}
	.bgsecondary {
		background: #ff5e1f;
	}
	.bgheader {
		background:#f7f9fa;
	}
	.card {
		box-shadow: 0 0 0px rgb(0 0 0 / 10%), 0 1px 5px rgb(0 0 0 / 20%);
	}
	.box-border {
		position: initial !important;
		border-bottom: 0px solid #cccccc;
		box-shadow: none;
		margin-bottom: 15px;
		border-radius: 0px !important;
	}
	.ellipsis {
		display: block !important;
		text-overflow: ellipsis;
		overflow: hidden;
		white-space: nowrap;
	}
	.card-primary.card-outline-tabs>.card-header a.active {
		border-top: 3px solid #007bff;
		color: #007bff !important;
		font-weight: 800;
	}
	.img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 10px;
	}
	.datepicker-dropdown {
		margin-top: 58px;
	}
	.dnone {
		display: none;
	}
</style>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content ffRoboto fs14">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">

				<div class="card card-shadow-none card-primary card-outline card-outline-tabs">
					<div class="card-header p-0 border-bottom-0">
						<ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
							<li class="nav-item">
								<a class="nav-link text-gray <?php if ($tabs == '') { echo 'active'; } ?>" id="custom-tabs-one-order-tab" data-toggle="pill" href="#custom-tabs-one-order" role="tab" aria-controls="custom-tabs-one-order" aria-selected="<?php if ($tabs == '') { echo 'true'; } else { echo 'false'; } ?>"><img class="loading-pesanan" src="<?php echo base_url(); ?>loading.gif"/> Pesanan<?php if (COUNT($result) > 0) { echo '<span class="fs12 ml-2 badge badge-primary">'.COUNT($result).'</span>'; } ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link text-gray <?php if ($tabs == 'proses') { echo 'active'; } ?>" id="custom-tabs-one-proses-tab" data-toggle="pill" href="#custom-tabs-one-proses" role="tab" aria-controls="custom-tabs-one-proses" aria-selected="<?php if ($tabs == 'proses') { echo 'true'; } else { echo 'false'; } ?>"><img class="loading-pesanan-proses" src="<?php echo base_url(); ?>loading.gif"/> Proses<?php if (COUNT($result_proses) > 0) { echo '<span class="fs12 ml-2 badge badge-primary">'.COUNT($result_proses).'</span>'; } ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link text-gray <?php if ($tabs == 'terima') { echo 'active'; } ?>" id="custom-tabs-one-terima-tab" data-toggle="pill" href="#custom-tabs-one-terima" role="tab" aria-controls="custom-tabs-one-terima" aria-selected="<?php if ($tabs == 'terima') { echo 'true'; } else { echo 'false'; } ?>"><img class="loading-pesanan-terima" src="<?php echo base_url(); ?>loading.gif"/> Disetujui<?php if (COUNT($result_terima) > 0) { echo '<span class="fs12 ml-2 badge badge-primary">'.COUNT($result_terima).'</span>'; } ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link text-gray <?php if ($tabs == 'tolak') { echo 'active'; } ?>" id="custom-tabs-one-tolak-tab" data-toggle="pill" href="#custom-tabs-one-tolak" role="tab" aria-controls="custom-tabs-one-tolak" aria-selected="<?php if ($tabs == 'tolak') { echo 'true'; } else { echo 'false'; } ?>"><img class="loading-pesanan-tolak" src="<?php echo base_url(); ?>loading.gif"/> Ditolak<?php if (COUNT($result_tolak) > 0) { echo '<span class="fs12 ml-2 badge badge-primary">'.COUNT($result_tolak).'</span>'; } ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link text-gray <?php if ($tabs == 'pengembalian') { echo 'active'; } ?>" id="custom-tabs-one-pengembalian-tab" data-toggle="pill" href="#custom-tabs-one-pengembalian" role="tab" aria-controls="custom-tabs-one-pengembalian" aria-selected="<?php if ($tabs == 'pengembalian') { echo 'true'; } else { echo 'false'; } ?>"><img class="loading-pesanan-pengembalian" src="<?php echo base_url(); ?>loading.gif"/> Proses Pengembalian<?php if (COUNT($result_pengembalian) > 0) { echo '<span class="fs12 ml-2 badge badge-primary">'.COUNT($result_pengembalian).'</span>'; } ?></a>
							</li>
							<li class="nav-item">
								<a class="nav-link text-gray <?php if ($tabs == 'selesai') { echo 'active'; } ?>" id="custom-tabs-one-selesai-tab" data-toggle="pill" href="#custom-tabs-one-selesai" role="tab" aria-controls="custom-tabs-one-selesai" aria-selected="<?php if ($tabs == 'selesai') { echo 'true'; } else { echo 'false'; } ?>"><img class="loading-pesanan-selesai" src="<?php echo base_url(); ?>loading.gif"/> Selesai<?php if (COUNT($result_selesai) > 0) { echo '<span class="fs12 ml-2 badge badge-primary">'.COUNT($result_selesai).'</span>'; } ?></a>
							</li>
						</ul>
					</div>
					<div class="card-body px-0 pb-0" style="background: whitesmoke;">
						<div class="tab-content" id="custom-tabs-one-tabContent">
							<div class="tab-pane fade <?php if ($tabs == '') { echo 'show active'; } ?>" id="custom-tabs-one-order" role="tabpanel" aria-labelledby="custom-tabs-one-order-tab">
								<div id="pesanan-content"></div>
							</div>
							<div class="tab-pane fade <?php if ($tabs == 'proses') { echo 'show active'; } ?>" id="custom-tabs-one-proses" role="tabpanel" aria-labelledby="custom-tabs-one-proses-tab">
								<div id="pesanan-content-proses"></div>
							</div>
							<div class="tab-pane fade <?php if ($tabs == 'terima') { echo 'show active'; } ?>" id="custom-tabs-one-terima" role="tabpanel" aria-labelledby="custom-tabs-one-terima-tab">
								<div id="pesanan-content-terima"></div>
							</div>
							<div class="tab-pane fade <?php if ($tabs == 'tolak') { echo 'show active'; } ?>" id="custom-tabs-one-tolak" role="tabpanel" aria-labelledby="custom-tabs-one-tolak-tab">
								<div id="pesanan-content-tolak"></div>
							</div>
							<div class="tab-pane fade <?php if ($tabs == 'pengembalian') { echo 'show active'; } ?>" id="custom-tabs-one-pengembalian" role="tabpanel" aria-labelledby="custom-tabs-one-pengembalian-tab">
								<div id="pesanan-content-pengembalian"></div>
							</div>
							<div class="tab-pane fade <?php if ($tabs == 'selesai') { echo 'show active'; } ?>" id="custom-tabs-one-selesai" role="tabpanel" aria-labelledby="custom-tabs-one-selesai-tab">
								<div id="pesanan-content-selesai"></div>
							</div>
						</div>
					</div>
					<!-- /.card -->
				</div>

			</div>
			<div class="col-sm-3">
				<div class="row">
					<div class="col-sm-12">
						<div class="card card-shadow-none">
							<div class="card-header">
								<h4 class="card-title fs14" style="display:contents;"><?=$toolbar_title?> <b class="float-right"><?=COUNT($result)?> Unit</b></h4>
							</div>
						</div>
					</div>
					<div class="col-sm-12">
						<div class="card card-shadow-none">
							<div class="card-header px-3 py-2">
								<h4 class="card-title fs14" style="display:contents;"><span style="vertical-align: -webkit-baseline-middle;">Data Peminjam</span> <span class="float-right"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$data_peminjam->nama?>"></span></h4>
							</div>
							<div class="card-body px-3 pt-1 pb-3">
								<div class="form-group row mb-0">
									<label class="col-sm-12 col-form-label"><b class="fcred">*</b> NIP</label>
									<div class="col-sm-12">
										<input type="text" name="pegawai_nip" class="form-control form-control-sm" value="<?=$data_peminjam->nip?>" readonly>
									</div>
								</div>
								<div class="form-group row mb-0">
									<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Nama</label>
									<div class="col-sm-12">
										<input type="text" name="pegawai_nama" class="form-control form-control-sm" value="<?=$data_peminjam->nama?>" readonly>
									</div>
								</div>
								<div class="form-group row mb-0">
									<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Jabatan</label>
									<div class="col-sm-12">
										<input type="text" name="pegawai_jabatan" class="form-control form-control-sm" value="<?=$data_peminjam->jabatan?>" readonly>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php
					if ($result) 
					{
						?>
						<!-- <div class="col-sm-12 <?php if ($tabs != '') { echo 'dnone'; } ?>" id="space-pesanan-form">
							<div class="card card-shadow-none">
								<div class="card-body px-3 pt-1 pb-3">
									<div class="form-group row mb-0">
										<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Metode</label>
										<div class="col-sm-12">
											<div class="form-group clearfix">
												<div class="icheck-primary d-inline">
													<input type="radio" id="peminjaman" value="0" name="metode" checked>
													<label for="peminjaman">Peminjaman</label>
												</div>
												<div class="icheck-primary d-inline ml-3">
													<input type="radio" id="pemakaian" value="1" name="metode">
													<label for="pemakaian">Pemakaian</label>
												</div>
											</div>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Tanggal Peminjaman</label>
										<div class="col-sm-12">
											<input type="text" value="<?=date('Y-m-d')?>" name="tanggal_peminjaman" class="form-control form-control-sm tanggal_peminjaman" placeholder="Tanggal Peminjaman" required/>
										</div>
									</div>
									<div class="form-group row" id="space-tanggal-pengambilan">
										<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Tanggal Pengembalian</label>
										<div class="col-sm-12">
											<input type="text" value="<?=date('Y-m-d')?>" name="tanggal_pengembalian" class="form-control form-control-sm tanggal_pengembalian" placeholder="Tanggal Pengembalian" required/>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-form-label">Tanggal Pengambilan</label>
										<div class="col-sm-12">
											<input type="text" value="<?=date('Y-m-d')?>" name="tanggal_pengambilan" class="form-control form-control-sm tanggal_pengambilan" placeholder="Tanggal Pengambilan" required/>
										</div>
									</div>
									<div class="form-group row mb-0">
										<label class="col-sm-12 col-form-label">Untuk Keperluan</label>
										<div class="col-sm-12">
											<textarea type="text" class="form-control form-control-sm" name="keterangan" placeholder="Kosongkan jika tidak ada keterangan"></textarea>
										</div>
									</div>
								</div>
							</div>
						</div> -->

						<div class="col-sm-12 <?php if ($tabs != '') { echo 'dnone'; } ?>">
							<button type="submit" id="submit" name="ajukan" value="ajukan" onclick="return confirm('Apakah anda yakin pesanan sudah benar & akan diajukan proses peminjaman?')" class="btn btn-success btn-sm mb-3" title="Ajukan Pinjaman" style="width:100%;">Ajukan Pinjaman</button>
						</div>
						<?php
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close() ?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		loadContent();	
		loadContentProses();
		loadContentTerima();
		loadContentTolak();
		loadContentPengembalian();
		loadContentSelesai();

		$('body').on('click', '.nav-link', function() {
			var ref = $(this).attr('id');
			if (ref == 'custom-tabs-one-order-tab') {
				$('#space-pesanan-form').show();
				$('#submit').show();
			} else {
				$('#space-pesanan-form').hide();
				$('#submit').hide();
			}
		});

		var Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.tanggal_peminjaman').datepicker({
			startDate: new Date(),
			format: 'yyyy-mm-dd',
			autoclose: true
		}).on('changeDate', function (ev) {
			var tanggal_peminjaman = $(this).val();
			$('.tanggal_pengambilan').val(tanggal_peminjaman);
			
			var tanggal_pengembalian = $('.tanggal_pengembalian').val();
			if (tanggal_pengembalian < tanggal_peminjaman) {
				$(".tanggal_pengembalian" ).datepicker("destroy");
				$('.tanggal_pengembalian').val(tanggal_peminjaman);
				$('.tanggal_pengembalian').datepicker({
					startDate: new Date(tanggal_peminjaman),
					format: 'yyyy-mm-dd',
					autoclose: true
				});
			} else {
				$(".tanggal_pengembalian" ).datepicker("destroy");
				$('.tanggal_pengembalian').datepicker({
					startDate: new Date(tanggal_peminjaman),
					format: 'yyyy-mm-dd',
					autoclose: true
				});
			}
		});

		$('.tanggal_pengembalian').datepicker({
			format: 'yyyy-mm-dd'
		});

		$('.tanggal_pengambilan').datepicker({
			format: 'yyyy-mm-dd'
		});

		$('body').on('change', '.check-all', function() {
			if (this.checked) {
				$(".cb-check").attr('checked', true);
			} else {
				$(".cb-check").attr('checked', false);
			}
		});

		$("input[name='metode']").change(function(){
			var value = $(this).val();
			if (value == 1) 
			{
				$('#space-tanggal-pengambilan').hide();
			}
			else
			{
				$('#space-tanggal-pengambilan').show();
			}
		});

		$('body').on('click', '.open-detail', function() {
			var exId = $(this).attr("id").split(":");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/transaksi/peminjaman_content_detail/'+btoa(exId[0])+'/'+btoa(exId[1]),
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

		$('body').on('click', '.edit-pesanan', function() {
			var exId = $(this).attr("id").split(":");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/transaksi/peminjaman_content_detail/'+btoa(exId[0])+'/'+btoa(exId[1])+'/'+btoa(exId[2])+'/?form=true',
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

		$('body').on('click', '.hapus-pesanan', function() {
			var id = $(this).attr("id");
			var confirmAction = confirm("Apakah anda yakin akan membatalkan peminjaman unit ini?");
			if (confirmAction) 
			{
				$.ajax({
					url: '<?php echo site_url(); ?>ebmn/manajemen/pesanan_batal/'+btoa(id),
					dataType: 'json',
					success: function (data) {
						if (data.status == 'success') 
						{
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							loadContent();
						}
					}
				});
			}
		});

		$('body').on('click', '.batal-pinjam', function() {
			var id = $(this).attr("id");
			var confirmAction = confirm("Apakah anda yakin akan membatalkan peminjaman unit ini?");
			if (confirmAction) 
			{
				$.ajax({
					url: '<?php echo site_url(); ?>ebmn/manajemen/pesanan_batal/'+btoa(id),
					dataType: 'json',
					success: function (data) {
						if (data.status == 'success') 
						{
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							loadContentProses();
						}
					}
				});
			}
		});

		$('body').on('click', '.action-ajukan-ulang', function() {
            var kode = $(this).attr("id");
            var confirmAction = confirm("Barang ini sebelumnya ditolak. Apakah fisik barang sudah disiapkan dan Anda yakin ingin mengajukan ulang?");
            
            if (confirmAction) {
                $.ajax({
                    // Arahkan ke endpoint Controller baru yang akan kita buat
                    url: '<?php echo site_url(); ?>ebmn/manajemen/ajukan_ulang_pengembalian/'+btoa(kode),
                    dataType: 'json',
                    success: function (data) {
                        if (data.status == 'success') {
                            Toast.fire({
                                icon: data.status,
                                title: data.msg
                            });
                            // Reload tabel Proses Pengembalian agar statusnya langsung berubah
                            loadContentPengembalian(); 
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: data.msg
                            });
                        }
                    }
                });
            }
        });

		$('body').on('click', '.action-print', function() {
			var exId = $(this).attr("id").split(":");
			var url = '<?=site_url()?>ebmn/ebmn/surat_pengajuan_pdf/'+btoa(exId[0])+'/'+btoa(exId[1])+'/'+btoa(exId[2]);
			window.open(url, '_blank');
		});

		$('body').on('click', '.action-print-pengembalian', function() {
			var kode = $(this).attr("id");
			var url = '<?=site_url()?>ebmn/ebmn/surat_pengembalian_pdf/'+btoa(kode);
			window.open(url, '_blank');
		});
	});

	// View
	function loadContent() 
	{
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/manajemen/pesanan_content/',
			dataType: 'html',
			beforeSend: function() {
				$('.loading-pesanan').show(); 
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading-pesanan').hide(); 
					$('#pesanan-content').html(data);
				}, 200);
			}
		});
	}

	// Proses
	function loadContentProses() 
	{
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/manajemen/pesanan_content_proses/',
			dataType: 'html',
			beforeSend: function() {
				$('.loading-pesanan-proses').show(); 
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading-pesanan-proses').hide(); 
					$('#pesanan-content-proses').html(data);
				}, 200);
			}
		});
	}

	// Terima
	function loadContentTerima() 
	{
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/manajemen/pesanan_content_terima/',
			dataType: 'html',
			beforeSend: function() {
				$('.loading-pesanan-terima').show(); 
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading-pesanan-terima').hide(); 
					$('#pesanan-content-terima').html(data);
				}, 200);
			}
		});
	}

	// Tolak
	function loadContentTolak() 
	{
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/manajemen/pesanan_content_tolak/',
			dataType: 'html',
			beforeSend: function() {
				$('.loading-pesanan-tolak').show(); 
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading-pesanan-tolak').hide(); 
					$('#pesanan-content-tolak').html(data);
				}, 200);
			}
		});
	}

	// Pengembalian
	function loadContentPengembalian() 
	{
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/manajemen/pesanan_content_pengembalian/',
			dataType: 'html',
			beforeSend: function() {
				$('.loading-pesanan-pengembalian').show(); 
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading-pesanan-pengembalian').hide(); 
					$('#pesanan-content-pengembalian').html(data);
				}, 200);
			}
		});
	}

	// Selesai
	function loadContentSelesai() 
	{
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/manajemen/pesanan_content_selesai/',
			dataType: 'html',
			beforeSend: function() {
				$('.loading-pesanan-selesai').show(); 
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading-pesanan-selesai').hide(); 
					$('#pesanan-content-selesai').html(data);
				}, 200);
			}
		});
	}
	
	$(document).ready(function() {
    // Ambal parameter 'tab' dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab');

    // Jika parameternya adalah 'ditolak'
    if (activeTab === 'ditolak') {
        // Otomatis simulasikan klik pada tombol/menu tab Ditolak
        // (Sesuaikan selector href atau class-nya dengan komponen Bootstrap kamu)
        $('a[href="#ditolak"]').tab('show'); 
        
        // Atau jika sistemmu menggunakan navigasi berbasis class active:
        // $('.nav-tabs a[href="#ditolak"]').click();
    }
});
</script>