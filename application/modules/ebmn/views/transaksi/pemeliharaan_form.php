<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<style type="text/css">
	@import url("https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap");
	.modal-body img {
		width: 100%;
		display: block;
	}
	.modal-body ul {
		padding: 0px;
	}
	.card-wrapper {
		max-width: 1099px;
		margin: 0 auto;
	}
	.img-display {
		overflow: hidden;
	}
	.img-showcase {
		display: flex;
		width: 100%;
		transition: all 0.5s ease;
	}
	.img-showcase img {
		min-width: 100%;
	}
	.img-select {
		display: flex;
	}
	.img-item {
		margin: 0.3rem;
		max-width: 20%;
	}
	.img-item:nth-child(1),
	.img-item:nth-child(2),
	.img-item:nth-child(3) {
		margin-right: 0;
	}
	.img-item:hover {
		opacity: 0.8;
	}
	.product-content {
		padding: 1rem;
	}
	.product-title {
		font-size: 2.5rem;
		text-transform: capitalize;
		font-weight: 700;
		position: relative;
		color: #12263a;
		margin: 1rem 0;
/*		text-overflow: ellipsis;*/
overflow: hidden;
/*		white-space: nowrap;*/
}
.product-title::after {
	content: "";
	position: absolute;
	left: 0;
	bottom: 0;
	height: 4px;
	width: 80px;
	background: #12263a;
}
.product-link {
	text-decoration: none;
	text-transform: uppercase;
	font-weight: 400;
	font-size: 0.9rem;
	display: inline-block;
	margin-bottom: 0.5rem;
	background: #256eff;
	color: #fff;
	padding: 0 0.3rem;
	transition: all 0.5s ease;
}
.product-link:hover {
	opacity: 0.9;
}
.product-rating {
	color: #ffc107;
}
.product-rating span {
	font-weight: 600;
	color: #252525;
}
.product-price {
	margin: 1rem 0;
	font-size: 1rem;
	font-weight: 700;
}
.product-price span {
	font-weight: 400;
}
.last-price span {
	color: #f64749;
	text-decoration: line-through;
}
.new-price span {
	color: #256eff;
}
.product-detail h2 {
	text-transform: capitalize;
	color: #12263a;
	padding-bottom: 0.6rem;
}
.product-detail p {
	font-size: 0.9rem;
	padding: 0.3rem;
	opacity: 0.8;
}
.product-detail ul {
	margin: 1rem 0;
	font-size: 0.9rem;
}
.product-detail ul li {
	margin: 0;
	list-style: none;
	background: url(https://fadzrinmadu.github.io/hosted-assets/product-detail-page-design-with-image-slider-html-css-and-javascript/checked.png)
	left center no-repeat;
	background-size: 18px;
	padding-left: 1.7rem;
	margin: 0.4rem 0;
	font-weight: 600;
	opacity: 0.9;
}
.product-detail ul li span {
	font-weight: 400;
}
@media screen and (min-width: 992px) {
	.card-content {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
		grid-gap: 1.5rem;
	}
	.card-wrapper {
		height: auto;
		display: flex;
		justify-content: center;
		/*align-items: center;*/
	}
	.product-imgs {
		display: flex;
		flex-direction: column;
		/*justify-content: center;*/
	}
	.product-content {
		padding-top: 0;
	}
}
.datepicker-days {
	border: 1px solid #ccc;
}
.datepicker-inline {
	padding: 0;
}
.datepicker table tr td.disabled, .datepicker table tr td.disabled:hover {
	background: 0 0;
	color: #99999945;
	cursor: default;
}
.table-responsive::-webkit-scrollbar {
	display: none;
}
.product-detail::-webkit-scrollbar {
	display: none;
}
dl, ol, ul {
	padding: 0px 0px 0px 20px;
	margin-top: 0;
	margin-bottom: 0rem;
}
ol li {
	padding-left: 10px;
}
p {
	margin-top: 0;
	margin-bottom: 0rem !important;
}
</style>
<div class="modal fade" id="detail_form">
	<div class="modal-dialog" style="max-width: -webkit-fill-available;width: fit-content;">
		<div class="modal-content">
			<div class="modal-body">
				<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-pemeliharaan" '); ?>
				<div class="row m-0">
					<div class="col-lg-12 card-wrapper m-0">
						<div class="row">
							<!-- card left -->
							<div class = "product-imgs col-sm-12 col-md-6 col-lg-6">
								<div class = "img-display" style="max-height: 500px;">
									<div class = "img-showcase" style="max-height: 500px;">
										<?php
										if ($detail_gambar)
										{
											foreach ($detail_gambar as $row)
											{
												?>
												<img src = "<?php echo base_url().'uploads/lampiran/ebmn/master/'.$row->file_pendukung?>" alt = "shoe image" style="object-fit: cover;">
												<?php
											}
										}
										else
										{
											?>
											<img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image" style="object-fit: cover;">
											<img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image" style="object-fit: cover;">
											<img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image" style="object-fit: cover;">
											<?php
										}
										?>
									</div>
								</div>
								<div class = "img-select">
									<?php
									if ($detail_gambar)
									{
										$no = 1;
										foreach ($detail_gambar as $row)
										{
											?>
											<div class = "img-item">
												<a href = "#" data-id = "<?=$no?>">
													<img src = "<?php echo base_url().'uploads/lampiran/ebmn/master/'.$row->file_pendukung?>" alt = "shoe image" style="width: 100%;height: 100%;object-fit: cover;">
												</a>
											</div>
											<?php
											$no++;
										}
									}
									else
									{
										?>
										<div class = "img-item">
											<a href = "#" data-id = "1">
												<img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image">
											</a>
										</div>
										<div class = "img-item">
											<a href = "#" data-id = "2">
												<img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image">
											</a>
										</div>
										<div class = "img-item">
											<a href = "#" data-id = "3">
												<img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image">
											</a>
										</div>
										<?php
									}
									?>
								</div>
							</div>
							<!-- card right -->
							<div class = "product-content p-0 px-3 col-sm-12 col-md-6 col-lg-6">
								<h2 class = "fw800" title="<?=$detail->merk?>"><?=$detail->merk?></h2>
								<!-- <a href = "#" class = "product-link <?=$label_class?>"><?=$label_status?></a> -->
								<div class = "product-detail">
									<h4 class="mb-2">Tentang Aset: </h4>
									<table class="table table-sm table-striped fs14 ffRoboto">
										<tr>
											<td width="30%">NUP</td>
											<td width="1%">:</td>
											<td><?php if ($detail->nup == '' || $detail->nup == '0') { echo '-'; } else { echo $detail->nup; }?></td>
										</tr>
										<tr>
											<td>Kode</td>
											<td width="1%">:</td>
											<td><?php if ($detail->kode_barang == '' || $detail->kode_barang == '0') { echo '-'; } else { echo $detail->kode_barang; }?></td>
										</tr>
										<tr>
											<td>Nama</td>
											<td width="1%">:</td>
											<td><?=$detail->nama_barang?></td>
										</tr>
										<tr>
											<td>Merk</td>
											<td width="1%">:</td>
											<td><?=$detail->merk?></td>
										</tr>
										<?php
										if ($kategori == 3) {
											?>
											<tr>
												<td>Tahun</td>
												<td width="1%">:</td>
												<td><?php if ($detail->tahun == '') { echo '-'; } else { echo $detail->tahun; }?></td>
											</tr>
											<tr>
												<td>Warna</td>
												<td width="1%">:</td>
												<td><?php if ($detail->warna == '') { echo '-'; } else { echo $detail->warna; }?></td>
											</tr>
											<?php
										}
										?>
										<tr>
											<td>Kelompok</td>
											<td width="1%">:</td>
											<td><?=$detail->kelompok?></td>
										</tr>
										<tr>
											<td>Sub Kelompok</td>
											<td width="1%">:</td>
											<td><?=$detail->sub_kelompok?></td>
										</tr>
										<tr>
											<td>Tanggal Perolehan</td>
											<td width="1%">:</td>
											<td><?php if ($detail->tanggal_perolehan == '') { echo '-'; } else { echo tanggal2($detail->tanggal_perolehan); }?></td>
										</tr>
										<tr>
											<td>Nilai Perolehan</td>
											<td width="1%">:</td>
											<td><?=rupiah2($detail->nilai_perolehan)?></td>
										</tr>
										<?php
										if ($kategori == 3) {
											?>
											<tr>
												<td>Nomor Mesin</td>
												<td width="1%">:</td>
												<td><?=$detail->no_mesin?></td>
											</tr>
											<tr>
												<td>Nomor Rangka</td>
												<td width="1%">:</td>
												<td><?=$detail->no_rangka?></td>
											</tr>
											<tr>
												<td>Nomor BPKB</td>
												<td width="1%">:</td>
												<td><?=$detail->no_bpkb?></td>
											</tr>
											<tr>
												<td>Nomor Polisi</td>
												<td width="1%">:</td>
												<td><?=$detail->no_polisi?></td>
											</tr>
											<tr>
												<td>Bahan Bakar</td>
												<td width="1%">:</td>
												<td><?php if ($detail->bahan_bakar == '') { echo '-'; } else { echo $detail->bahan_bakar; }?></td>
											</tr>
											<?php
										}
										?>
										<tr>
											<td>Kondisi</td>
											<td width="1%">:</td>
											<td><?php if ($detail->kondisi == '') { echo '-'; } else { echo $detail->kondisi; }?></td>
										</tr>
									</table>
									<?php
									if (trim($detail->deskripsi_barang) != '') {
										?>
										<h4 class="mb-2">Deskripsi Aset: </h4>
										<div class="border rounded p-2">
											<span class="fs14 ffRoboto"><?=$detail->deskripsi_barang?></span>
										</div>
										<?php
									}
									?>
								</div>
							</div>

							<div class="col-sm-12 col-md-12 col-lg-12 ffRoboto fs14">
								<h5 class="fw800 fs16 p-2 mb-3 ffSansSerif" style="background: #ebebeb;color: black !important;">Histori Peminjaman & Pemakaian Aset</h5>
								<div class="table-responsive">
									<table class="table table-sm table-bordered w-100">
										<thead class="fw800">
											<tr>
												<td class="align-middle" align="center" width="1%" rowspan="2">No.</td>
												<td class="align-middle" align="center" rowspan="2">Peminjam</td>
												<td class="align-middle" align="center" colspan="5">Data Aset</td>
												<td class="align-middle" align="center" colspan="3">Periode</td>
												<td class="align-middle" align="center" rowspan="2">Status Peminjaman</td>
												<td class="align-middle" align="center" rowspan="2">Status Pengembalian</td>
												<td class="align-middle" align="center" rowspan="2">Kondisi Terakhir</td>
											</tr>
											<tr>
												<td class="align-middle" align="center">Kode</td>
												<td class="align-middle" align="center">NUP</td>
												<td class="align-middle" align="center">Nama</td>
												<td class="align-middle" align="center">Merk</td>
												<td class="align-middle" align="center" width="5%"><?php if ($kategori == 3) { echo 'No Polisi'; } else { echo 'Tahun Perolehan'; } ?></td>

												<td class="align-middle" align="center" width="5%">Tanggal Peminjaman</td>
												<td class="align-middle" align="center" width="5%">Tanggal Pengembalian</td>
												<td class="align-middle" align="center" width="5%">Tanggal Pengambilan</td>
											</tr>
										</thead>
										<tbody>
											<?php
											if ($data_history) 
											{
												$no_history = 1;
												foreach ($data_history as $row_history) 
												{
													$aset   			 = Modules::run('ebmn/ebmn/get_aset', $row_history->aset_kategori, $row_history->aset_id);
													$status_pengembalian = Modules::run('ebmn/ebmn/get_status_nolabel', $row_history->pengajuan_status_pengembalian);
													$status_peminjaman   = Modules::run('ebmn/ebmn/get_status_nolabel', $row_history->pengajuan_status);
													?>
													<tr>
														<td align="center"><?=$no_history++?>.</td>
														<td><?=$row_history->pegawai_nama?></td>
														<td><?=$aset->kode_barang?></td>
														<td><?=$aset->nup?></td>
														<td><?=$aset->nama_barang?></td>
														<td><?=$aset->merk?></td>
														<td align="center"><?php if ($kategori == 3) { echo $aset->no_polisi; } else { echo date('Y', strtotime($aset->tanggal_perolehan)); } ?></td>
														<td align="center"><?=tanggal2($row_history->tanggal_peminjaman)?></td>
														<td align="center"><?=tanggal2($row_history->tanggal_pengembalian)?></td>
														<td align="center"><?=tanggal2($row_history->tanggal_peminjaman)?></td>
														<td align="center"><?=$status_peminjaman?></td>
														<td align="center"><?php if ($row_history->pengembalian_id != null) { echo $status_pengembalian; } else { echo '-'; } ?></td>
														<td align="center"><?php if ($row_history->kondisi_pengembalian != '') { echo $row_history->kondisi_pengembalian; } else { echo '-'; } ?></td>
													</tr>
													<?php
												}
											}
											else
											{
												?>
												<tr>
													<td colspan="13" align="center">No data available in table</td>
												</tr>
												<?php
											}
											?>
										</tbody>
									</table>
								</div>
							</div>
							<div class="col-sm-12 col-md-12 col-lg-12 ffRoboto fs14">
								<div class="row">
									<div class="col-sm-6">
										<h5 class="fw800 fs16 p-2 mb-3 ffSansSerif" style="background: #ebebeb;color: black !important;">Yang Mengajukan</h5>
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
									<div class="col-sm-6">
										<h5 class="fw800 fs16 p-2 mb-3 ffSansSerif" style="background: #ebebeb;color: black !important;"><?=$toolbar_title?></h5>
										<div class="form-group row mb-0">
											<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Metode Perbaikan</label>
											<div class="col-sm-12">
												<div class="form-group clearfix">
													<!-- <div class="icheck-danger d-inline">
														<input type="radio" id="metode-2" value="2" name="metode">
														<label for="metode-2">Mandiri</label>
													</div> -->
													<div class="icheck-danger d-inline ml-3">
														<input type="radio" id="metode-1" value="1" name="metode" checked>
														<label for="metode-1">Bagian Rumah Tangga</label>
													</div>
												</div>
											</div>
										</div>
										<div class="form-group row mb-1">
											<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Keluhan / Kerusakan</label>
											<div class="col-sm-12">
												<textarea name="keterangan" rows="4" class="form-control form-control-sm" placeholder="Isi deskripsi kondisi saat ini" required></textarea>
											</div>
										</div>
										<div class="form-group row mb-1">
											<label class="col-sm-12 col-form-label">Bukti / Foto Pendukung</label>
											<div class="col-sm-12">
												<div class="file-loading">
													<input name="files[]" data-show-upload="false" class="file" type="file" accept="image/png, image/jpeg, application/pdf" multiple data-show-preview="false" required>
												</div>
											</div>
										</div>
										<div class="form-group mb-0">
											<div class="row">
												<div class="col-sm-6">
													<div class="row">
														<label class="col-sm-12 col-form-label">Rencana Tanggal Penyerahan</label>
														<div class="col-sm-12">
															<div class="input-group date" id="tanggal_penyerahan" data-target-input="nearest">
																<input type="text" value="<?=date('Y-m-d')?>" name="tanggal_penyerahan" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_penyerahan" placeholder="Rencana tanggal penyerahan"/>
																<div class="input-group-append" data-target="#tanggal_penyerahan" data-toggle="datetimepicker">
																	<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<!-- <div class="col-sm-6">
													<div class="row">
														<label class="col-sm-12 col-form-label">Perkiraan Biaya</label>
														<div class="col-sm-12">
															<textarea name="perkiraan_biaya" rows="2" class="form-control form-control-sm" placeholder="Isi perkiraan biaya yang dikeluarkan"></textarea>
														</div>
													</div>
												</div> -->
											</div>
										</div>
									</div>
									<div class="col-sm-6">
										<button class="btn btn-outline-danger btn-sm btn-block mt-3" data-dismiss="modal" type="button">Cancel</button>
									</div>
									<div class="col-sm-6">
										<input type="hidden" name="aset_id" value="<?=$id?>">
										<input type="hidden" name="aset_kategori" value="<?=$kategori?>">
										<input type="hidden" name="peminjaman_id" value="<?=$peminjaman_id?>">
										<input type="hidden" name="pegawai_users_id" value="<?=$this->auth->user_id()?>">
										<input type="hidden" name="tanggal_pengajuan" value="<?=date('Y-m-d')?>">

										<button class="btn btn-success btn-sm btn-block mt-3" type="submit" id="ajukan" value="ajukan"><img class="loading-ajukan" src="<?php echo base_url(); ?>loading.gif" style="display: none;width: auto;"/> Ajukan Pemeliharaan / Perbaikan</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?=form_close()?>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$(".select2").select2();

		$('#detail_form').modal('show');	

		$("#form-pemeliharaan").on("submit", function(e) {
			var Toast = Swal.mixin({
				toast: true,
				position: 'bottom-end',
				showConfirmButton: false,
				timer: 3000
			});

			var confirmAction = confirm("Apakah anda yakin data sudah benar?");
			if (confirmAction) 
			{
				var form     = $('#form-pemeliharaan')[0];
				var data     = new FormData(form);
				var send_url = '<?php echo site_url(); ?>ebmn/transaksi/add_maintenance';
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
						$('.loading-ajukan').show(); 
						$("#ajukan").attr('disabled','disabled');
					},
					success: function (data) {
						Toast.fire({
							icon: data.status,
							title: data.msg
						});

						if (data.status == 'success') 
						{
							setTimeout(function() {
								load_pemeliharaan()
								load_pengajuan()
								$("#detail_form").modal('hide');
								$('.loading-ajukan').hide(); 
								$("#ajukan").attr('disabled','');
							}, 200);
						}
						else
						{
							setTimeout(function(){ 
								$('.loading-ajukan').hide(); 
								$("#ajukan").attr('disabled','');
							}, 2000);
						}
					}
				});
			}
			e.preventDefault();
		});

		$('.tanggal_pengajuan').datepicker({
			format: 'yyyy-mm-dd'
		});

		$('#tanggal_penyerahan').datetimepicker({
			format: 'Y-MM-DD'
		});
	});

	var imgs = document.querySelectorAll('.img-select a');
	var imgBtns = [...imgs];
	var imgId = 1;

	imgBtns.forEach((imgItem) => {
		imgItem.addEventListener('click', (event) => {
			event.preventDefault();
			imgId = imgItem.dataset.id;
			slideImage();
		});
	});

	function slideImage(){
		var displayWidth = document.querySelector('.img-showcase img:first-child').clientWidth;

		document.querySelector('.img-showcase').style.transform = `translateX(${- (imgId - 1) * displayWidth}px)`;
	}

	window.addEventListener('resize', slideImage);
</script>