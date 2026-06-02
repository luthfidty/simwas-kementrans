
<style type="text/css">
	.dnone {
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
	.no_availaible {
		background: antiquewhite;
		text-align: center;
	}
	.pic-1 {
		width: 80px;
		height: 60px;
		object-fit: cover;
	}
	.pic-2 {
		width: 50px;
		height: 30px;
		object-fit: cover;
	}
	.img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 10px;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body ffRoboto fs14">
						<div class="row">
							<div class="col-sm-2">
								<!-- <div class="form-group row mb-0">
									<div class="col-sm-12">
										<div class="row">
											<label class="col-sm-12 col-form-label">Kode Pengembalian</label>
											<div class="col-sm-12">
												<input type="text" class="form-control form-control-sm" name="kode" id="kode" value="<?=$kode_pengajuan?>" placeholder="Kode Pengembalian" readonly>
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row mb-0">
									<div class="col-sm-12">
										<div class="row">
											<label class="col-sm-12 col-form-label">Tanggal Pengembalian</label>
											<div class="col-sm-12">
												<div class="input-group date" id="tanggal_pengembalian" data-target-input="nearest">
													<input type="text" value="<?=date('Y-m-d')?>" name="tanggal_pengembalian" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_pengembalian" required/>
													<div class="input-group-append" data-target="#tanggal_pengembalian" data-toggle="datetimepicker">
														<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div> -->
								<div class="form-group row mb-2">
									<div class="col-sm-12">
										<div class="row">
											<label class="col-sm-12 col-form-label">Nama Peminjam</label>
											<div class="col-sm-12">
												<?= form_dropdown('pegawai_id', $list_pegawai, set_value('pegawai_id', isset($default['pegawai_id']) ? $default['pegawai_id'] : $data_peminjam->id), '', "id='pegawai_id' class='form-control form-control-sm select2' style='width: 100%;'") ?>
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-12">
										<div class="row">
											<label class="col-sm-12 col-form-label">Waktu Pengembalian</label>
											<div class="col-sm-12">
												<?=form_dropdown('waktu_pengembalian',$list_waktu_pengembalian,set_value('waktu_pengembalian',isset($default['waktu_pengembalian']) ? $default['waktu_pengembalian'] : $waktu_pengembalian),'', "id='waktu_pengembalian' class='form-control form-control-sm select2 waktu_pengembalian' style='width: 100%;'")?>
											</div>
										</div>
									</div>
								</div>
								<!-- <div class="form-group row mb-0">
									<div class="col-sm-12">
										<div class="row">
											<label class="col-sm-12 col-form-label">Jabatan</label>
											<div class="col-sm-12">
												<input type="text" class="form-control form-control-sm" name="jabatan" id="jabatan" value="<?=$data_peminjam->jabatan?>" placeholder="Jabatan Peminjam" readonly>
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-12">
										<div class="row">
											<label class="col-sm-12 col-form-label">Satuan Kerja</label>
											<div class="col-sm-12">
												<input type="text" class="form-control form-control-sm" name="satuan_kerja" id="satuan_kerja" value="<?=$data_peminjam->satuan_kerja?>" placeholder="Satuan Kerja Peminjam" readonly>
											</div>
										</div>
									</div>
								</div> -->
								<div class="form-group row mb-0">
									<div class="col-sm-12 mb-3">
										<a href="<?=site_url()?>ebmn/manajemen/pesanan" class="btn btn-block btn-sm btn-default btn-block">Pesanan Saya</a>
									</div>
									<!-- <div class="col-sm-12">
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-success btn-block btn-sm" name="submit" value="submit">Ajukan Pengembalian</button>
									</div> -->
								</div>
							</div>
							<div class="col-sm-10">
								<h5 class="py-2 mb-0 text-center fs16 fw800 border" style="background: aliceblue;"><img class="form-loading dnone" src="<?php echo base_url(); ?>loading.gif"/> Daftar Aset Yang Dipinjam</h5>
								<div id="space-aset"></div>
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

	function load_pengembalian() {
		var pegawai_id         = $('#pegawai_id').val();
		var waktu_pengembalian = $('#waktu_pengembalian').val();
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/transaksi/pengembalian_list',
			dataType: 'html',
			method: 'post',   
			data: {
				pegawai_id: pegawai_id,
				waktu_pengembalian: waktu_pengembalian,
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

	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		load_pengembalian();

		$('.select2').select2();

		$('#tanggal_pengembalian').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#pegawai_id').on('change', function() {
			load_pengembalian();
		});

		$('#waktu_pengembalian').on('change', function() {
			load_pengembalian();
		});

		$('body').on('change', '.check-all', function() {
			if (this.checked) {
				$(".cb-check").attr('checked', true);
			} else {
				$(".cb-check").attr('checked', false);
			}
		});

		$('body').on('click', '.add-picture', function() {
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>ebmn/transaksi/pengembalian_image/'+btoa(id),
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

		$('body').on('click', '.action-print', function() {
			var exId = $(this).attr("id").split(":");
			var url = '<?=site_url()?>ebmn/ebmn/surat_pengajuan_pdf/'+btoa(exId[0])+'/'+btoa(exId[1])+'/'+btoa(exId[2]);
			window.open(url, '_blank');
		});

		$('body').on('click', '.proses-pengembalian', function() {
			var kode_pengajuan = $(this).attr('id').split(':')[0];
			var aset_id 	   = $(this).attr('id').split(':')[1];
			var aset_kategori  = $(this).attr('id').split(':')[2];
			$.ajax({
				url: '<?php echo site_url();?>ebmn/transaksi/pengembalian_form',
				dataType: 'html',
				method: 'POST',   
				data: {
					kode_pengajuan: kode_pengajuan,
					aset_id: aset_id,
					aset_kategori: aset_kategori,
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
		});

		$('body').on('click', '.proses-perpanjangan', function() {
			var kode_pengajuan = $(this).attr('id').split(':')[0];
			var aset_id 	   = $(this).attr('id').split(':')[1];
			var aset_kategori  = $(this).attr('id').split(':')[2];
			$.ajax({
				url: '<?php echo site_url();?>ebmn/transaksi/perpanjangan_form',
				dataType: 'html',
				method: 'POST',   
				data: {
					kode_pengajuan: kode_pengajuan,
					aset_id: aset_id,
					aset_kategori: aset_kategori,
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
		});
	});
</script>
