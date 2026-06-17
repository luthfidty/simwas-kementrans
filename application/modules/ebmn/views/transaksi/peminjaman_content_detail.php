<link rel="stylesheet" href="<?php echo base_url();?>assets/simwas-assets/fullcalendar/dist/fullcalendar.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/simwas-assets/fullcalendar/dist/fullcalendar.print.min.css" media="print">
<script src="<?php echo base_url();?>assets/simwas-assets/moment/moment.js"></script>
<script src="<?php echo base_url();?>assets/simwas-assets/fullcalendar/dist/fullcalendar.min.js"></script>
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
.dnone {
	display: none;
}
.fc-center h2 {
        font-weight:600;
        font-family:system-ui;
        font-size: 1.5rem;
        color:#828393;
    }
    .fc-header-toolbar {
        margin-bottom:0px !important;
    }
    .fc-view {
        border:1px solid #eaeaec;
        color:#828393;
    }
    .fc-unthemed .fc-content, .fc-unthemed .fc-divider, .fc-unthemed .fc-list-heading td, .fc-unthemed .fc-list-view, .fc-unthemed .fc-popover, .fc-unthemed .fc-row, .fc-unthemed tbody, .fc-unthemed td, .fc-unthemed th, .fc-unthemed thead {
        border-color: #eaeaec;
    }
    .fc th, .fc-basic-view td.fc-week-number, .fc-icon, .fc-toolbar {
        font-weight: 400;
    }
    .fc-state-default {
        background: white;
    }
    .fc-day-number {
        font-size: 14px;
		font-family: 'Roboto';
    }
    .fc-toolbar.fc-header-toolbar {
        padding-top: 0;
        padding-bottom:10px;
    }
	.fc-toolbar h2 {
		font-weight: 800;
	}
	.select2-wrap-text .select2-selection--single .select2-selection__rendered {
		white-space: normal !important;
		word-wrap: break-word !important;
		overflow: visible !important;
		text-overflow: unset !important;
		height: auto !important;
		min-height: 30px !important;
		line-height: 1.3 !important;
		padding: 8px 8px !important;
	}
	.select2-wrap-text.select2-container--default .select2-selection--single {
		height: auto !important;
		min-height: 38px !important;
	}
	.select2-wrap-text .select2-selection--single .select2-selection__arrow {
		top: 50% !important;
		transform: translateY(-50%) !important;
	}
	.select2-wrap-text .select2-results__option {
		white-space: normal !important;
		word-wrap: break-word !important;
		padding: 8px !important;
		line-height: 1.3 !important;
	}
</style>
<div class="modal fade" id="detail_product">
	<div class="modal-dialog" style="max-width: -webkit-fill-available;width: fit-content;">
		<div class="modal-content">
			<div class="modal-body" style="height: 800px; overflow-y: scroll;">
				<?php echo form_open($this->uri->uri_string(), 'id="form-book" class="form-horizontal form-validation" '); ?>
				<div class="row m-0">
					<div class="col-lg-12 card-wrapper m-0">
						<div class="row">
							<!-- card left -->
							<div class = "product-imgs col-sm-12 col-md-6 col-lg-6">
								<h2 class = "fw800" title="<?=$detail->merk?><?php if ($kategori == '3') { echo ' '.$detail->type; } ?>"><?=$detail->merk?><?php if ($kategori == '3') { echo ' '.$detail->type; } ?></h2>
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
							<!-- <div class = "product-content p-0 px-3 col-sm-12 col-md-6 col-lg-6">
								<div id="calendar-peminjaman" class="m-0"></div>
							</div> -->

							<div class = "product-content p-0 px-3 col-sm-12 col-md-6 col-lg-6">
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
								<div class="card card-outline collapsed-card shadow-none border mt-3 mb-0">
									<div class="card-header px-3">
										<h5 class="card-title fw800 fs16" style="font-family: 'Source Sans Pro';color: #17a2b8;"><i class="fa fa-history mr-2"></i>Histori Peminjaman & Pengembalian</h5>
										<div class="card-tools">
											<button type="button" class="btn btn-tool" data-card-widget="collapse">
												<i class="fas fa-plus"></i>
											</button>
										</div>
									</div>
									<div class="card-body p-0" style="display: none;">
										<div class="table-responsive">
											<table class="table table-sm table-bordered w-100 mb-0">
												<thead class="fw800" style="background:#f2f2f2;">
													<tr>
														<td class="align-middle pl-1" align="center" width="1%" rowspan="2">No.</td>
														<td class="align-middle" align="center" rowspan="2">Peminjam</td>
														<td class="align-middle" align="center" colspan="5">Data Aset</td>
														<td class="align-middle" align="center" colspan="3">Periode</td>
														<td class="align-middle" align="center" rowspan="2">Status Peminjaman</td>
														<td class="align-middle" align="center" rowspan="2">Status Pengembalian</td>
														<td class="align-middle" align="center" rowspan="2">Kondisi Terakhir</td>
													</tr>
													<tr>
														<td class="align-middle pl-1" align="center">Kode</td>
														<td class="align-middle" align="center">NUP</td>
														<td class="align-middle" align="center">Nama</td>
														<td class="align-middle" align="center">Merk</td>
														<td class="align-middle" align="center" width="5%">
															<?php
															if ($kategori == 3) {
																echo 'No Polisi';
															}
															else
															{	
																echo 'Tahun Perolehan'; 
															}
															?>
														</td>
														<td class="align-middle" align="center" width="5%">Tanggal Peminjaman</td>
														<td class="align-middle" align="center" width="5%">Tanggal Pengembalian</td>
														<td class="align-middle pr-1" align="center" width="5%">Tanggal Pengambilan</td>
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
																<td class="pl-1" align="center"><?=$no_history++?>.</td>
																<td><?=$row_history->pegawai_nama?></td>
																<td><?=$aset->kode_barang?></td>
																<td><?=$aset->nup?></td>
																<td><?=$aset->nama_barang?></td>
																<td><?=$aset->merk?></td>
																<td align="center">
																	<?php
																	if ($kategori == 3) {
																		echo $aset->no_polisi;
																	}
																	else
																	{	
																		if ($aset->tanggal_perolehan != '') { 
																			echo date('Y', strtotime($aset->tanggal_perolehan));	 
																		} else { 
																			echo '-'; 
																		}
																	}
																	?>
																</td>
																<td align="center"><?=tanggal2($row_history->tanggal_peminjaman)?></td>
																<td align="center"><?php if ($row_history->pengembalian_id != null) { echo tanggal2($row_history->tanggal_pengembalian2); } else { echo tanggal2($row_history->tanggal_pengembalian); } ?></td>
																<td align="center"><?=tanggal2($row_history->tanggal_pengambilan)?></td>
																<td align="center"><?=$status_peminjaman?></td>
																<td align="center"><?php if ($row_history->pengembalian_id != null) { echo $status_pengembalian; } else { echo '-'; } ?></td>
																<td class="pr-1" align="center"><?php if ($row_history->kondisi_pengembalian != '') { echo $row_history->kondisi_pengembalian; } else { echo '-'; } ?></td>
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
								</div>								
							</div>

							<div class="col-sm-12 col-md-12 col-lg-12 ffRoboto fs14">
								<div class="card card-outline collapsed-card shadow-none border mt-3">
									<div class="card-header px-3">
										<h5 class="card-title fw800 fs16" style="font-family: 'Source Sans Pro';color: #17a2b8;"><i class="fa fa-wrench mr-2"></i>Histori Pemeliharaan & Perbaikan</h5>
										<div class="card-tools">
											<button type="button" class="btn btn-tool" data-card-widget="collapse">
												<i class="fas fa-plus"></i>
											</button>
										</div>
									</div>
									<div class="card-body p-0" style="display: none;">
										<div class="table-responsive">
											<table class="table table-sm table-bordered w-100 mb-0">
												<thead class="fw800" style="background:#f2f2f2;">
													<tr>
														<td width="1%" class="tvalign py-4 pl-1" align="center">No.</td>
														<td width="10%" class="tvalign py-4" align="center">Yang Mengajukan</td>
														<td width="10%" class="tvalign py-4" align="center">Nama</td>
														<td width="10%" class="tvalign py-4" align="center">Merk</td>
														<td width="10%" class="tvalign py-4" align="center">Metode</td>
														<td width="10%" class="tvalign py-4" align="center">Ref Peminjaman</td>
														<td width="5%" class="tvalign py-4" align="center">Tanggal Pengajuan</td>
														<td width="5%" class="tvalign py-4" align="center">Tanggal Penyerahan</td>
														<td width="5%" class="tvalign py-4" align="center">Tanggal Pengambilan</td>
														<td width="10%" class="tvalign py-4" align="center">Keterangan</td>
														<td width="10%" class="tvalign py-4" align="center">Perkiraan Biaya</td>
														<td width="10%" class="tvalign py-4 pr-1" align="center">Status</td>
													</tr>
												</thead>
												<tbody>
													<?php
													if ($data_pemeliharaan) 
													{
														$no_history = 1;
														foreach ($data_pemeliharaan as $row_pemeliharaan) 
														{
															$aset = Modules::run('ebmn/ebmn/get_aset', $row_pemeliharaan->aset_kategori, $row_pemeliharaan->aset_id);
															$aset_image = $this->bmn_model->get_aset_image_list($row_pemeliharaan->aset_kategori, $row_pemeliharaan->aset_id);
															$status_pemeliharaan = Modules::run('ebmn/ebmn/get_status_pemeliharaan_nolabel', $row_pemeliharaan->pengajuan_status);
		
															if ($row_pemeliharaan->metode == 1) {
																$metode = 'Bagian Rumah Tangga';
															} else {
																$metode = 'Mandiri';
															}
		
															if ($row_pemeliharaan->nomor_peminjaman == '') {
																$ref_peminjaman = '-';
															} else {
																$ref_peminjaman = '<b class="fcgreen detail-surat-peminjaman" id="'.$row_pemeliharaan->kode_pengajuan_peminjaman.'">'.$row_pemeliharaan->nomor_peminjaman.'</b>';
															}
															?>
															<tr>
																<td class="tvalign pl-1" align="center"><?=$no_history++?>.</td>
																<td class="tvalign"><?=$row_pemeliharaan->pegawai_nama?></td>
																<td class="tvalign"><?=$aset->nama_barang?></td>
																<td class="tvalign"><?=$aset->merk?></td>
																<td class="tvalign"><?=$metode?></td>
																<td class="tvalign" align="center"><?=$ref_peminjaman?></td>
																<td class="tvalign" align="center"><?=tanggal2($row_pemeliharaan->tanggal_pengajuan)?></td>
																<td class="tvalign" align="center"><?=tanggal2($row_pemeliharaan->tanggal_penyerahan)?></td>
																<td class="tvalign" align="center"><?php if ($row_pemeliharaan->tanggal_pengambilan != '') { echo tanggal2($row_pemeliharaan->tanggal_pengambilan); } else { echo '-'; } ?></td>
																<td class="tvalign"><?=$row_pemeliharaan->keterangan?></td>
																<td class="tvalign" align="center"><?php if ($row_pemeliharaan->perkiraan_biaya != '') { echo $row_pemeliharaan->perkiraan_biaya; } else { echo '-'; } ?></td>
																<td class="tvalign pr-1" align="center"><?=$status_pemeliharaan?></td>
															</tr>
															<?php
														}
													}
													else
													{
														?>
														<tr>
															<td colspan="12" align="center">No data available in table</td>
														</tr>
														<?php
													}
													?>
												</tbody>
											</table>
										</div>
									</div>
								</div>	
							</div>

							<div class="col-sm-12 col-md-12 col-lg-12 ffRoboto fs14">
								<?php
								if ($form == 'true' && $detail->status != 3) 
								{
									?>
									<h5 class="fw800 fs16 p-2 mb-3" style="background: aliceblue;font-family: 'Source Sans Pro';color: #17a2b8;">Formulir Peminjaman / Pemakaian</h5>
									<?php
									if ($data_block) {
										?>
										<div class="alert alert-danger alert-dismissible ffRoboto mb-2">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<h5 class="fs16"><i class="icon fas fa-ban"></i> Reminder Pengembalian</h5>
											Masih ada aset yang belum di kembalikan, dimohon untuk melakukan proses pengembalian terlebih dahulu sebelum melakukan peminjaman aset lainnya. 
											<br>
											Terima kasih.
											<br>
											<br>
											<a href="<?=site_url()?>ebmn/transaksi/pengembalian" target="_blank" class="btn btn-sm btn-default text-dark"><i class="fa fa-reply mr-2"></i>Halaman Pengembalian</a>
										</div>
										<?php
									} else {
										?>
										<div class="form-group row mb-0">
											<label class="col-sm-1"><b class="fcred">*</b> Metode <span class="float-right">:</span></label>
											<div class="col-sm-6">
												<div class="form-group clearfix">
													<div class="icheck-primary d-inline">
														<input type="radio" id="peminjaman" value="0" name="metode" <?php if ($data_peminjaman) { if ($data_peminjaman->metode == '0') { echo 'checked'; } } else { echo 'checked'; } ?>>
														<label for="peminjaman">Peminjaman</label>
													</div>
													<div class="icheck-primary d-inline ml-3">
														<input type="radio" id="pemakaian" value="1" name="metode" <?php if ($data_peminjaman) { if ($data_peminjaman->metode == '1') { echo 'checked'; } } ?>>
														<label for="pemakaian">Pemakaian</label>
													</div>
												</div>
											</div>
										</div>
										<div class="table-responsive">
											<div class="form-group row mb-0">
												<div class="col-sm-5 mb-3">
													<div class="d-flex">
														<div class="w-auto">
															<h5 class="fs14 text-center mb-0 py-1 border" style="background: #f3f3f3;">Tanggal Pinjam</h5>
															<div id="datepicker-peminjaman" data-date="<?=$data_peminjaman->tanggal_peminjaman?>"></div>
															<input value="<?=$data_peminjaman->tanggal_peminjaman?>" type="hidden" name="tanggal_peminjaman" id="tanggal_peminjaman" required>
														</div>
														<div class="w-auto">
															<h5 class="fs14 text-center mb-0 py-1 border" style="background: #f3f3f3;">Tanggal Kembali</h5>
															<div id="datepicker-pengembalian" data-date="<?=$data_peminjaman->tanggal_pengembalian?>"></div>
															<input value="<?=$data_peminjaman->tanggal_pengembalian?>" type="hidden" name="tanggal_pengembalian" id="tanggal_pengembalian" required>
														</div>
													</div>
												</div>
												<div class="col-sm-7 mb-3">
													<div class="d-flex">
														<div class="w-auto mr-3">
															<h5 class="fs14 text-center mb-0 py-1 border" style="background: #f3f3f3;">Tanggal Ambil</h5>
															<div id="datepicker-pengambilan" data-date="<?=$data_peminjaman->tanggal_pengambilan?>"></div>
															<input value="<?=$data_peminjaman->tanggal_pengambilan?>" type="hidden" name="tanggal_pengambilan" id="tanggal_pengambilan">
														</div>
														<div class="w-100">
                                                            <label class="col-sm-12 col-form-label pt-0 fw800 px-0">Peminjam :</label>
                                                            <div class="col-sm-12 px-0 mb-3">
                                                                <?=form_dropdown('pegawai_users_id',$list_pegawai,set_value('pegawai_users_id',isset($default['pegawai_users_id']) ? $default['pegawai_users_id'] : $pegawai_users_id),'', "id='pegawai_users_id' class='form-control form-control-sm select2 pegawai_users_id' style='width: 100%;' onchange='cekPeminjamManual(this)' required")?>
                                                            </div>
                                                            
                                                            <div id="form_manual_peminjam" style="display:none; padding:10px; background:#fffbe6; border:1px dashed orange; margin-bottom:15px;">
                                                                <label class="col-form-label pt-0 fw800 px-0" style="color:orange;"><i class="fa fa-info-circle"></i> Mode Input Manual (Eksternal)</label>
                                                                
                                                                <label class="col-sm-12 col-form-label pt-0 fw800 px-0 mt-2">NIP / NIK :</label>
																<div class="col-sm-12 px-0 mb-2">
																	<input type="text" id="manual_nip" name="manual_nip" class="form-control form-control-sm" 
																		value="<?= isset($data_peminjaman) ? ($data_peminjaman->manual_nip ?: '') : '' ?>" 
																		placeholder="Masukkan NIP / NIK peminjam">
																</div>

																<label class="col-sm-12 col-form-label pt-0 fw800 px-0">Jabatan :</label>
																<div class="col-sm-12 px-0 mb-2">
																	<input type="text" id="manual_jabatan" name="manual_jabatan" class="form-control form-control-sm" 
																		value="<?= isset($data_peminjaman) ? ($data_peminjaman->manual_jabatan ?: '') : '' ?>" 
																		placeholder="Masukkan Jabatan peminjam">
																</div>

																<label class="col-sm-12 col-form-label pt-0 fw800 px-0">Unit Kerja (Instansi) :</label>
																<div class="col-sm-12 px-0">
																	<input type="text" id="manual_unit_kerja" name="manual_unit_kerja" class="form-control form-control-sm" 
																		value="<?= isset($data_peminjaman) ? ($data_peminjaman->manual_unit_kerja ?: '') : '' ?>" 
																		placeholder="Contoh: Kementerian Transmigrasi">
																</div>
                                                            </div>
                                                            <label class="col-sm-12 col-form-label pt-0 fw800 px-0">Referensi Surat Tugas :</label>
															<div class="col-sm-12 px-0 mb-3">
																<?=form_dropdown('internal_id',$list_st,set_value('internal_id',isset($default['internal_id']) ? $default['internal_id'] : $data_peminjaman->internal_id),'', "id='internal_id' class='form-control form-control-sm select2 select2-wrap-enabled' style='width: 100%;'")?>
															</div>
															<div id="space-st" class="row" style="<?php if (!$data_st) { echo 'display:none;'; } ?>">
																<label class="col-sm-12 col-form-label pt-0 fw800">Judul Kegiatan :</label>
																<div class="col-sm-12 mb-3">
																	<textarea type="text" rows="3" id="judul_st" class="form-control form-control-sm" name="judul_st" placeholder="Judul Kegiatan" readonly><?=$data_st->judul?></textarea>
																</div>
																<label class="col-sm-12 col-form-label pt-0 fw800">Tanggal Kegiatan :</label>
																<div class="col-sm-6 mb-3">
																	<input type="text" id="tanggal_awal_st" class="form-control form-control-sm" name="tanggal_awal_st" value="<?=$data_st->start_date?>" placeholder="Tanggal Keberangkatan" readonly/>
																</div>
																<div class="col-sm-6 mb-3">
																	<input type="text" id="tanggal_akhir_st" class="form-control form-control-sm" name="tanggal_akhir_st" value="<?=$data_st->end_date?>" placeholder="Tanggal Kepulangan" readonly/>
																</div>
															</div>
															<label class="col-sm-12 col-form-label pt-0 fw800 px-0">Untuk Keperluan :</label>
															<div class="col-sm-12 px-0">
																<?php
																if ($data_peminjaman) {
																	if ($kategori == 3) {
																		if ($data_peminjaman->keterangan != 'Penunjang tugas Operasional') {
																			$show_ket  	    = '';	
																			$keterangan     = $data_peminjaman->keterangan;	
																			$keterangan_opt = 'Lain-lain';	
																		} else {
																			$show_ket  	    = 'dnone';	
																			$keterangan     = $data_peminjaman->keterangan;	
																			$keterangan_opt = 'Penunjang tugas Operasional';	
																		}
																	} else {
																		if ($data_peminjaman->keterangan != 'Pelaksanaan tugas pokok dan fungsi') {
																			$show_ket  	    = '';	
																			$keterangan     = $data_peminjaman->keterangan;	
																			$keterangan_opt = 'Lain-lain';	
																		} else {
																			$show_ket  	    = 'dnone';	
																			$keterangan     = $data_peminjaman->keterangan;	
																			$keterangan_opt = 'Pelaksanaan tugas pokok dan fungsi';	
																		}
																	}
																} else {
																	if ($kategori == 3) {
																		$show_ket  	    = 'dnone';	
																		$keterangan     = 'Penunjang tugas Operasional';	
																		$keterangan_opt = 'Penunjang tugas Operasional';	
																	} else {
																		$show_ket  	    = 'dnone';	
																		$keterangan     = 'Pelaksanaan tugas pokok dan fungsi';	
																		$keterangan_opt = 'Pelaksanaan tugas pokok dan fungsi';	
																	}
																}
																?>
																<?=form_dropdown('keterangan_ops',$list_keterangan_ops,set_value('keterangan_ops',isset($default['keterangan_ops']) ? $default['keterangan_ops'] : $keterangan_opt),'', "id='keterangan_ops' class='form-control form-control-sm select2' style='width: 100%;'")?>
																<textarea type="text" rows="2" class="form-control form-control-sm keterangan mt-3 <?=$show_ket?>" name="keterangan" placeholder="Masukan keterangan lainnya" required><?=$keterangan?></textarea>
															</div>
															<div class="col-sm-12 px-0">
																<div class="row">
																	<?php
																	if ($data_peminjaman) {
																		?>
																		<div class="col-sm-12">
																			<button class="btn btn-warning btn-sm btn-block float-right mt-3" type="submit" id="ubah" value="ubah"><img class="loading-ubah" src="<?php echo base_url(); ?>loading.gif" style="display: none;width: auto;"/> Ubah Peminjaman</button>
																		</div>
																		<?php
																	} else {
																		if ($kategori == 3) {
																			?>
																			<div class="col-sm-12">
																				<button class="btn btn-success btn-sm btn-block float-right mt-3" type="submit" id="ajukan" value="ajukan"><img class="loading-ajukan" src="<?php echo base_url(); ?>loading.gif" style="display: none;width: auto;"/> Ajukan Peminjaman</button>
																			</div>
																			<?php
																		} else {
																			?>
																			<div class="col-sm-6">
																				<button class="btn btn-primary btn-sm btn-block float-right mt-3" type="submit" id="submit" value="submit"><img class="loading-submit" src="<?php echo base_url(); ?>loading.gif" style="display: none;width: auto;"/> Tambahkan Ke Pesanan</button>
																			</div>
																			<div class="col-sm-6">
																				<button class="btn btn-success btn-sm btn-block float-right mt-3" type="submit" id="ajukan" value="ajukan"><img class="loading-ajukan" src="<?php echo base_url(); ?>loading.gif" style="display: none;width: auto;"/> Ajukan Peminjaman</button>
																			</div>
																			<?php
																		}
																	}
																	?>
																</div>
																<input type="hidden" value="0" name="pengajuan" id="pengajuan">
																<input type="hidden" value="<?=$detail->id?>" name="aset_id">
																<input type="hidden" value="<?=$detail->kategori?>" name="aset_kategori">
																<input type="hidden" value="<?=$peminjaman_id?>" name="peminjaman_id" id="peminjaman_id">
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<?php
									}
								}
								?>
								<button class="btn btn-outline-secondary btn-sm btn-block float-right mt-2" data-dismiss="modal" type="button">Tutup</button>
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
	function cek_aset_booked(tanggal_peminjaman, tanggal_pengembalian) {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/ebmn/transaksi/cek_aset_booked') ?>",
			dataType: "json",
			data: {
				aset_id: '<?=$detail->id?>',
				aset_kategori: '<?=$detail->kategori?>',
				tanggal_peminjaman: tanggal_peminjaman,
				tanggal_pengembalian: tanggal_pengembalian,
			},
			success: function(dt) {
				if (dt.status == 'success') 
				{
					alert('Mohon maaf barang tersebut sudah dipinjam antara pada periode yang di pilih');
					$('#tanggal_pengembalian').val('');
					$('#datepicker-pengembalian').datepicker('update', '');
				}
			}
		});
	}

	function get_aset_booked() 
	{
		var start_date = "<?=date('Y-m-d')?>";
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/ebmn/transaksi/get_aset_booked') ?>",
			dataType: "json",
			data: {
				aset_id: '<?=$detail->id?>',
				aset_kategori: '<?=$detail->kategori?>',
			},
			success: function(dt) {
				var bookDate = dt.dateblock;
				if (dt.status == 'success') 
				{
					$('#datepicker-peminjaman').datepicker("destroy");
					$('#datepicker-peminjaman').datepicker({
						format: "yyyy-mm-dd",
						multidate: false,
						todayHighlight: true,
						// startDate : start_date,
						beforeShowDay: function(date){
							ymd = date.getFullYear() + '-' + ('0' + (date.getMonth()+1)).slice(-2) + '-' + ('0' + date.getDate()).slice(-2);
							if(bookDate.indexOf(ymd) != -1){
								return false;
							}
							else{
								return true;
							}
						}
					});
					$('#datepicker-peminjaman').datepicker("refresh");

					$('#datepicker-pengembalian').datepicker("destroy");
					$('#datepicker-pengembalian').datepicker({
						format: "yyyy-mm-dd",
						multidate: false,
						todayHighlight: true,
						// startDate : start_date,
						beforeShowDay: function(date){
							ymd = date.getFullYear() + '-' + ('0' + (date.getMonth()+1)).slice(-2) + '-' + ('0' + date.getDate()).slice(-2);
							if(bookDate.indexOf(ymd) != -1){
								return false;
							}
							else{
								return true;
							}
						}
					});
					$('#datepicker-pengembalian').datepicker("refresh");
				}
			}
		});
	}

	function loadDatePicker() {
		var start_date = "<?=date('Y-01-01')?>";

		$('#datepicker-peminjaman').datepicker({
			format: "yyyy-mm-dd",
			multidate: false,
			todayHighlight: true,
			// startDate : start_date,
		});

		$('#datepicker-pengembalian').datepicker({
			format: "yyyy-mm-dd",
			multidate: false,
			todayHighlight: true,
			// startDate : start_date,
		});

		$('#datepicker-pengambilan').datepicker({
			format: "yyyy-mm-dd",
			multidate: false,
			todayHighlight: true,
		});

		get_aset_booked();
	}

	function changeMetode(metode) {
		var today 			   = "<?=date('Y-01-01')?>";
		var tanggal_peminjaman = $('#tanggal_peminjaman').val();
		if (metode == 1) 
		{
			if (tanggal_peminjaman == '') {
				var tanggal_pengembalian = "<?=date('Y-12-31')?>";
				$("#tanggal_peminjaman").val(today);
				$("#tanggal_pengembalian").val(tanggal_pengembalian);
				$('#tanggal_pengambilan').val(today);
				$("#datepicker-peminjaman").datepicker('update', today);
				$("#datepicker-pengembalian").datepicker('update', tanggal_pengembalian);
				$('#datepicker-pengambilan').datepicker('update', today);
				cek_aset_booked(today, tanggal_pengembalian);
			} else {
				var dt = new Date(tanggal_peminjaman);
				var tanggal_pengembalian = dt.getFullYear()+'-12-31';
				$("#tanggal_peminjaman").val(tanggal_peminjaman);
				$("#tanggal_pengembalian").val(tanggal_pengembalian);
				$('#tanggal_pengambilan').val(tanggal_peminjaman);
				$("#datepicker-peminjaman").datepicker('update', tanggal_peminjaman);
				$("#datepicker-pengembalian").datepicker('update', tanggal_pengembalian);
				$('#datepicker-pengambilan').datepicker('update', tanggal_peminjaman);
				cek_aset_booked(tanggal_peminjaman, tanggal_pengembalian);
			}
		}
		else
		{
			$('#tanggal_peminjaman').val('');
			$('#tanggal_pengembalian').val('');
			$('#tanggal_pengambilan').val('');
			$('#datepicker-peminjaman').datepicker('update', '');
			$('#datepicker-pengembalian').datepicker('update', '');
			$('#datepicker-pengambilan').datepicker('update', '');
		}
	}

	function loadCalendarPeminjaman() {
		$('#calendar-peminjaman').fullCalendar({
			contentHeight: 'auto',
            events    : [
				<?php
				if ($data_history) 
				{
					$no_history = 1;
					foreach ($data_history as $row_history) 
					{
						$aset   			 = Modules::run('ebmn/ebmn/get_aset', $row_history->aset_kategori, $row_history->aset_id);
						$status_pengembalian = Modules::run('ebmn/ebmn/get_status_nolabel', $row_history->pengajuan_status_pengembalian);
						$status_peminjaman   = Modules::run('ebmn/ebmn/get_status_nolabel', $row_history->pengajuan_status);

						$bg_tipe 		= '#dc3545'; 
                        $ft_color 		= 'white';
                        $judul_kegiatan = $row_history->keterangan;
						?>
						{
							id : '<?=$row_history->id?>',
							title : '<?=$row_history->pegawai_nama?>',
							start : '<?=$row_history->tanggal_peminjaman?>T00:01:00',
							end : '<?=$row_history->tanggal_pengembalian?>T23:59:00',
							backgroundColor : '<?=$bg_tipe?>',
							borderColor : '<?=$bg_tipe?>',
							textColor : '<?=$ft_color?>',
							icon : "fa fa-dot-circle-o",
							description : '<?=str_replace(array("'"),"",str_replace(array("\r","\n"),"",$judul_kegiatan));?>',
						},
						<?php
					}
				}
				?>
                ],
            eventRender: function(event, element) {
                if(event.icon){
                    element.find(".fc-title").prepend("&nbsp;<i class='"+event.icon+"'></i>&nbsp;");
                }
            },
            eventMouseover: function (data, event, view) {
                tooltip = '<div class="tooltiptopicevent '+data.className+'" style="font-size:14px;width:500px;height:auto;background:#ffe68e;position:absolute;z-index:10001;padding:10px 10px 10px 10px ;  line-height: 200%;">' + '<b>Deskripsi' + ' : </b><br>' + data.description+ '</div>';
                $("body").append(tooltip);
                $(this).mouseover(function (e) {
                    $(this).css('z-index', 10000);
                    $('.tooltiptopicevent').fadeIn('500');
                    $('.tooltiptopicevent').fadeTo('10', 1.9);
                }).mousemove(function (e) {
                    $('.tooltiptopicevent').css('top', e.pageY + 10);
                    $('.tooltiptopicevent').css('left', e.pageX + 20);
                });
            },
            eventMouseout: function (data, event, view) {
                $(this).css('z-index', 8);
                $('.tooltiptopicevent').remove();
            },
			displayEventTime: false,
            editable  : false,
            droppable : false,
        });
	}

	$(document).ready(function(){
		$('#detail_product').modal('show');	

		// $('#detail_product').on('shown.bs.modal', function () {
		// 	loadCalendarPeminjaman();
		// });

		$('.select2').select2({
			dropdownParent: $('#detail_product') 
		});

		$('.select2-wrap-enabled').each(function() {
			$(this).on('select2:open', function() {
				$(this).next('.select2-container').addClass('select2-wrap-text');
			});
			$(this).next('.select2-container').addClass('select2-wrap-text');
		});

		loadDatePicker();

		$("input[name='metode']").change(function(){
			var value = $(this).val();
			changeMetode(value);
		});

		$('#keterangan_ops').on('change', function() {
			var keterangan = $(this).val();
			if (keterangan == 'Pelaksanaan tugas pokok dan fungsi' || keterangan == 'Penunjang tugas Operasional') {
				$('.keterangan').hide();
				$('.keterangan').val(keterangan);
			} else {
				$('.keterangan').show();
				$('.keterangan').val('');
				$('.keterangan').focus();
			}
		});

		$('#internal_id').on('change', function() {
			var internal_id = $(this).val();
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/ebmn/transaksi/get_surat_tugas') ?>",
				dataType: "json",
				data: {
					internal_id: internal_id,
				},
				success: function(dt) {
					if (dt.status == 'success') {
						var today = "<?=date('Y-m-d')?>";

						$("#space-st").show();
						$("#judul_st").val(dt.data.judul);
						$("#tanggal_awal_st").val(dt.data.start_date);
						$("#tanggal_akhir_st").val(dt.data.end_date);

						if (today > dt.data.start_date) {
							// alert('Tanggal peminjaman tidak bisa backdate');
							// $('#tanggal_peminjaman').val('');
							// $('#tanggal_pengembalian').val('');
							// $('#tanggal_pengambilan').val('');
							// $('#datepicker-peminjaman').datepicker('update', '');
							// $('#datepicker-pengembalian').datepicker('update', '');
							// $('#datepicker-pengambilan').datepicker('update', '');

							$('#tanggal_peminjaman').val(dt.data.start_date);
							$('#tanggal_pengembalian').val(dt.data.end_date);
							$('#tanggal_pengambilan').val(dt.data.start_date);
							$('#datepicker-peminjaman').datepicker('update', dt.data.start_date);
							$('#datepicker-pengembalian').datepicker('update', dt.data.end_date);
							$('#datepicker-pengambilan').datepicker('update', dt.data.start_date);

							cek_aset_booked(dt.data.start_date, dt.data.end_date);
						} else {
							$('#tanggal_peminjaman').val(dt.data.start_date);
							$('#tanggal_pengembalian').val(dt.data.end_date);
							$('#tanggal_pengambilan').val(dt.data.start_date);
							$('#datepicker-peminjaman').datepicker('update', dt.data.start_date);
							$('#datepicker-pengembalian').datepicker('update', dt.data.end_date);
							$('#datepicker-pengambilan').datepicker('update', dt.data.start_date);

							cek_aset_booked(dt.data.start_date, dt.data.end_date);
						}
					} else {
						$('#space-st').hide();
						$('#judul_st').val('');
						$('#tanggal_awal_st').val('');
						$('#tanggal_akhir_st').val('');

						$('#tanggal_peminjaman').val('');
						$('#tanggal_pengembalian').val('');
						$('#tanggal_pengambilan').val('');
						$('#datepicker-peminjaman').datepicker('update', '');
						$('#datepicker-pengembalian').datepicker('update', '');
						$('#datepicker-pengambilan').datepicker('update', '');
					}
				}
			});
		});

		$('#datepicker-peminjaman').on('changeDate', function() {
			var metode 				 = $("input[name='metode']:checked").val();
			var tanggal_pengembalian = $('#tanggal_pengembalian').val();
			var date 				 = $('#datepicker-peminjaman').datepicker('getFormattedDate');
			$('#tanggal_peminjaman').val(date);
			$('#tanggal_pengambilan').val(date);
			$('#datepicker-pengambilan').datepicker('update', date);

			if (metode == 1) {
				changeMetode(metode);
			}
			if (tanggal_pengembalian != '') {
				if (date > tanggal_pengembalian) {
					$('#tanggal_pengembalian').val('');
					$('#datepicker-pengembalian').datepicker('update', '');
				} else {
					cek_aset_booked(date, tanggal_pengembalian);
				}
			}
		});

		$('#datepicker-pengembalian').on('changeDate', function() {
			var tanggal_peminjaman = $('#tanggal_peminjaman').val();
			var date = $('#datepicker-pengembalian').datepicker('getFormattedDate');
			if (tanggal_peminjaman != '') {
				if (tanggal_peminjaman <= date) {
					$('#tanggal_pengembalian').val(date);
					cek_aset_booked(tanggal_peminjaman, date);
				} else {
					alert('Tanggal pengembalian lebih besar dari tanggal peminjaman');
					$('#tanggal_pengembalian').val('');
					$('#datepicker-pengembalian').datepicker('update', '');
				}
			} else {
				alert('Silahkan pilih tanggal peminjaman terlebih dahulu');
				$('#tanggal_peminjaman').val('');
				$('#tanggal_pengembalian').val('');
				$('#datepicker-peminjaman').datepicker('update', '');
				$('#datepicker-pengembalian').datepicker('update', '');
			}
		});

		$('#datepicker-pengambilan').on('changeDate', function() {
			var tanggal_peminjaman = $('#tanggal_peminjaman').val();
			var date = $('#datepicker-pengambilan').datepicker('getFormattedDate');
			if (tanggal_peminjaman != '') {
				$('#tanggal_pengambilan').val(date);
			} else {
				alert('Silahkan pilih tanggal peminjaman terlebih dahulu');
				$('#tanggal_pengambilan').val('');
				$('#datepicker-pengambilan').datepicker('update', '');
			}
		});

		$('#submit').on('click', function() {
			$("#pengajuan").val(0);
		});

		$('#ajukan').on('click', function() {
			$("#pengajuan").val(1);
		});

		$('#ubah').on('click', function() {
			$("#pengajuan").val(2);
		});

		$("#form-book").on("submit", function(e) {
			var Toast = Swal.mixin({
				toast: true,
				position: 'bottom-end',
				showConfirmButton: false,
				timer: 3000
			});

			var tanggal_peminjaman   = $("#tanggal_peminjaman").val();
			var tanggal_pengembalian = $("#tanggal_pengembalian").val();
			var pengajuan 			 = $("#pengajuan").val();
			if (tanggal_peminjaman == '') {
				alert('Silahkan pilih tanggal peminjaman terlebih dahulu');
			} else if (tanggal_pengembalian == '') {
				alert('Silahkan pilih tanggal pengembalian terlebih dahulu');
			} else {
				if (pengajuan == 1) {
					var confirmAction = confirm("Apakah anda yakin data sudah benar?");
				} else {
					var confirmAction = confirm("Apakah anda yakin akan menambahkan ke daftar pesanan?");
				}
				if (confirmAction) 
				{
					var form     = $('#form-book')[0];
					var data     = new FormData(form);
					var send_url = '<?php echo site_url(); ?>ebmn/transaksi/add_order';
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
							if (pengajuan == 1) {
								$('.loading-ajukan').show(); 
								$("#ajukan").attr('disabled','disabled');
							} if (pengajuan == 2) {
								$('.loading-ubah').show(); 
								$("#ubah").attr('disabled','disabled');
							} else {
								$('.loading-submit').show(); 
								$("#ajukan").attr('disabled','disabled');
							}
						},
						success: function (data) {
							Toast.fire({
								icon: data.status,
								title: data.msg
							});

							if (data.status == 'success') 
							{
								setTimeout(function() {
									if (pengajuan == 1) {
										$('.loading-ajukan').hide(); 
										$("#ajukan").attr('disabled','');

										var link = "<?=site_url('/ebmn/manajemen/pesanan/?tabs=proses')?>";
										window.location.href = link;
									} if (pengajuan == 2) {
										$('.loading-ubah').hide(); 
										$("#ubah").attr('disabled','');

										loadContent();	
										
										$("#detail_product").modal('hide');
									} else {
										loadMyOrder();

										$("#detail_product").modal('hide');
										$('.loading-submit').hide(); 
										$("#ajukan").attr('disabled','');
									}
								}, 200);
							}
							else
							{
								setTimeout(function(){ 
									if (pengajuan == 1) {
										$('.loading-ajukan').hide(); 
										$("#ajukan").attr('disabled','');
									} if (pengajuan == 2) {
										$('.loading-ubah').hide(); 
										$("#ubah").attr('disabled','');
									} else {
										$('.loading-submit').hide(); 
										$("#ajukan").attr('disabled','');
									}
								}, 2000);
							}
						}
					});
				}
			}
			e.preventDefault();
		});

		$('.tanggal_pengambilan').datepicker({
			format: 'yyyy-mm-dd'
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

<script type="text/javascript">
    $(document).ready(function() {
        $('#pegawai_users_id').select2({
            dropdownParent: $('#pegawai_users_id').closest('.modal'),
            tags: true, // KUNCI UTAMA: Mengizinkan ketik bebas (input manual)
            createTag: function (params) {
                var term = $.trim(params.term);
                // Mencegah spasi kosong diinput
                if (term === '') {
                    return null;
                }
                return {
                    id: term, // Value yang akan dikirim ke form
                    text: term, // Tampilan di dropdown
                    newTag: true 
                }
            }
        });
    });
</script>
<script type="text/javascript">
    function cekPeminjamManual(element) {
        var selectedValue = $(element).val();
        // Karena data internal pakai ID Angka, jika isinya teks (nama) berarti itu tag baru (manual)
        // Kita cek pakai fungsi isNaN (Not a Number). Kalau true, berarti teks.
        if (isNaN(selectedValue) && selectedValue != '') {
            $('#form_manual_peminjam').slideDown('fast');
            // Tambahkan atribut required agar form wajib diisi
            $('#manual_nip').prop('required', true);
            $('#manual_jabatan').prop('required', true);
            $('#manual_unit_kerja').prop('required', true);
        } else {
            $('#form_manual_peminjam').slideUp('fast');
            // Hilangkan status required jika kembali ke pegawai internal
            $('#manual_nip').prop('required', false).val('');
            $('#manual_jabatan').prop('required', false).val('');
            $('#manual_unit_kerja').prop('required', false).val('');
        }
    }

    $(document).ready(function() {
        $('#pegawai_users_id').select2({
            dropdownParent: $('#pegawai_users_id').closest('.modal'),
            tags: true, 
            createTag: function (params) {
                var term = $.trim(params.term);
                if (term === '') {
                    return null;
                }
                return {
                    id: term, 
                    text: term, 
                    newTag: true 
                }
            }
        });
        
        // Panggil fungsi cek di awal jika ternyata sudah ada isian manual yang nyangkut
        cekPeminjamManual($('#pegawai_users_id'));
    });
</script>