
<style type="text/css">
	.dnone {
		display: none;
	}
	.tr-border-hover {
		cursor: pointer;
		color: #000;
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
		width: 60px;
		height: 40px;
		object-fit: cover;
	}
	.img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 10px;
	}
	.no_availaible {
		background: antiquewhite;
		text-align: center;
	}
	.cpointer {
		cursor: pointer;
	}
	/*.table-bordered {
		border: 1px solid #ff735c;
	}
	.table-bordered td, .table-bordered th {
		border: 1px solid #ff735c;
	}*/
	.ffSansSerif {
		font-family: sans-serif;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card" style="box-shadow:none;">
					<!-- <div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
					</div> -->
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body ffRoboto fs14">
						<div class="row" style="justify-content: center;">
							<div class="col-sm-9">
								<div class="card box-shadow-none mb-2 bg-white" style="box-shadow: none;">
									<div class="card-body">
										<div class="row">
											<div class="col-lg-4">
												<img src="<?php echo base_url(); ?>uploads/icon/welcome-maintenance.png" alt="User Image" style="width: 125%;text-align-last: center;">
											</div>
											<div class="col-lg-1">
												&nbsp;
											</div>
											<div class="col-lg-6" style="place-self: center;">
												<div class="pd-4 mt-2 text-center ffSansSerif">
													<h6 style="line-height: 25px;color: brown;"><b class="fw400">Halo <b><?=$current_user->display_name?></b>, Silahkan pilih aset mana yang akan diajukan untuk perbaikan atau pemeliharaan. Caranya gampang! tinggal klik tombol ajukan dibawah kemudian masukan keluhan / kerusakan aset, klik tombol ajukan pemeliharaan / perbaikan, Selesai. Lalu tinggal nunggu proses verifikasinya..</b></h6>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12 mb-3">
								<div id="space-aset"></div>
							</div>
							<div class="col-sm-12">
								<div id="space-pengajuan"></div>
							</div>
						</div>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	function loadPlaceholder(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12">';
		loading += '<div class="ph-item border-none m-0 px-0" style="padding: 10px">';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-0">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

		$("#"+id_content+"").html(loading);
	}

	function load_pemeliharaan() {
		var pegawai_id = '<?=$data_peminjam->id?>';
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/transaksi/pemeliharaan_list',
			dataType: 'html',
			method: 'post',   
			data: {
				pegawai_id: pegawai_id,
			},
			beforeSend: function() {
				$('.form-loading').show(); 
				loadPlaceholder('space-aset');
			},
			success: function(data) {
				setTimeout(function() {
					$('.form-loading').hide(); 
					$('#space-aset').html(data);
				}, 200);
			}
		});
	}

	function load_pengajuan() {
		var pegawai_id = '<?=$data_peminjam->id?>';
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/transaksi/pemeliharaan_pengajuan_list',
			dataType: 'html',
			method: 'post',   
			data: {
				pegawai_id: pegawai_id,
			},
			beforeSend: function() {
				$('.form-loading').show(); 
				loadPlaceholder('space-pengajuan');
			},
			success: function(data) {
				setTimeout(function() {
					$('.form-loading').hide(); 
					$('#space-pengajuan').html(data);
				}, 200);
			}
		});
	}

	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		load_pemeliharaan();
		load_pengajuan();

		$('.select2').select2();

		$('#tanggal_pengajuan').datetimepicker({
			format: 'Y-MM-DD'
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

		$('body').on('click', '.ajukan', function() {
			var exId = $(this).attr("id").split(":");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/transaksi/pemeliharaan_form/'+btoa(exId[0])+'/'+btoa(exId[1])+'/'+btoa(exId[2]),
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

		$('body').on('click', '.detail-surat-peminjaman', function() {
			var kode_pengajuan = $(this).attr("id");
			var url = '<?=site_url()?>ebmn/ebmn/surat_pengajuan_pdf/'+btoa(kode_pengajuan)+'/'+btoa('ALL');
			window.open(url, '_blank');
		});

		$('body').on('click', '.perbaiki-vendor', function() {
			var exId 		     = $(this).attr("id").split(":");
			var kode_pengajuan   = exId[0];
			var status_pengajuan = exId[1];
			var confirmPengajuan = confirm("Apakah anda yakin pengajuan akan diperbaiki ke vendor?");
			if (confirmPengajuan)
			{
				$.ajax({
					url: '<?php echo site_url(); ?>ebmn/transaksi/pemeliharaan_mandiri_save',
					type: "POST",
					dataType: 'json',
					data: {
						"kode_pengajuan" : kode_pengajuan,
						"status_pengajuan" : status_pengajuan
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
					success: function(data) {
						setTimeout(function(){ 
							$.unblockUI();
							if (data.status == 'success')
							{
								load_pengajuan();
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}, 500);
					}
				});
			}
		});

		$('body').on('click', '.proses-selesai', function() {
			var exId 		     = $(this).attr("id").split(":");
			var kode_pengajuan   = exId[0];
			var status_pengajuan = exId[1];
			var confirmPengajuan = confirm("Apakah anda yakin pengajuan telah selesai?");
			if (confirmPengajuan)
			{
				$.ajax({
					url: '<?php echo site_url(); ?>ebmn/transaksi/pemeliharaan_mandiri_save',
					type: "POST",
					dataType: 'json',
					data: {
						"kode_pengajuan" : kode_pengajuan,
						"status_pengajuan" : status_pengajuan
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
					success: function(data) {
						setTimeout(function(){ 
							$.unblockUI();
							if (data.status == 'success')
							{
								load_pengajuan();
								load_pemeliharaan();
							}
							Toast.fire({
								icon: data.status,
								title: data.msg
							});
						}, 500);
					}
				});
			}
		});

		$('body').on('click', '.detail-pengajuan', function() {
			var kode_pengajuan = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/approval/verifikasi_pesanan_detail_pemeliharaan/'+btoa(kode_pengajuan),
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
	});
</script>
