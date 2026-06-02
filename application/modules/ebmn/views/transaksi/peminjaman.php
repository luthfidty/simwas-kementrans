
<script src="https://cdnjs.cloudflare.com/ajax/libs/simplePagination.js/1.6/jquery.simplePagination.js"></script>

<style type="text/css">
	.content-wrapper {
		background: whitesmoke;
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
	.filter-body {
		max-height: 260px;
		overflow: auto;
	}
	.filter-body::-webkit-scrollbar {
		display: none;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.brb {
		border-bottom: 1px solid rgb(204, 204, 204);
	}
	.cb {
		height: 15px;
		width: 15px;
	}
	.no_availaible {
		background:antiquewhite;text-align: center;
	}
	#search-filter {
		height: auto !important;
	}
	.product-search {
		position: initial !important;
		display: inline-flex;
	}

	/*Product Grid*/
	.product-grid {
		font-family: Raleway, sans-serif;
		text-align: center;
		border-radius: 10px;
/*		padding: 0 0 60px;*/
border: 1px solid rgba(0, 0, 0, 0.1);
overflow: hidden;
position: relative;
z-index: 1;
height: max-content;
width: -webkit-fill-available;
}
.product-grid-booked {
	opacity: 0.4;
	font-family: Raleway, sans-serif;
	text-align: center;
/*		padding: 0 0 60px;*/
border: 1px solid rgba(0, 0, 0, 0.1);
overflow: hidden;
position: relative;
z-index: 1;
height: max-content;
width: -webkit-fill-available;
}
.product-grid .product-image {
	position: relative;
	transition: all 0.3s ease 0s;
	padding: 10px;
}
.product-grid .product-image a {
	display: block;
}
.product-grid .product-image img {
	width: 100%;
	height: 140px;
	object-fit: cover;
}
.product-grid .pic-1 {
	opacity: 1;
	transition: all 0.3s ease-out 0s;
}
.product-grid:hover .pic-1 {
	opacity: 1;
}
.product-grid .pic-2 {
	opacity: 0;
	position: absolute;
	top: 0;
	left: 0;
	transition: all 0.3s ease-out 0s;
}
.product-grid:hover .pic-2 {
	opacity: 1;
}
.product-grid .social {
	width: 150px;
	padding: 0;
	margin: 0;
	list-style: none;
	cursor: pointer;
	opacity: 0;
	transform: translateY(-50%) translateX(-50%);
	position: absolute;
	top: 60%;
	left: 50%;
	z-index: 1;
	transition: all 0.3s ease 0s;
}
.product-grid:hover .social {
	opacity: 1;
	top: 70%;
}
.product-grid .social li {
	display: inline-block;
}
.product-grid .social li a {
	color: #fff;
	background-color: #333;
	font-size: 16px;
	line-height: 40px;
	text-align: center;
	height: 40px;
	width: 40px;
	margin: 0 2px;
	display: block;
	position: relative;
	transition: all 0.3s ease-in-out;
}
.product-grid .social li a:hover {
	color: #fff;
	background-color: #ff5e1f;
}
.product-grid .social li a:after, .product-grid .social li a:before {
	content: attr(data-tip);
	color: #fff;
	background-color: #000;
	font-size: 12px;
	letter-spacing: 1px;
	line-height: 20px;
	padding: 1px 5px;
	white-space: nowrap;
	opacity: 0;
	transform: translateX(-50%);
	position: absolute;
	left: 50%;
	top: -30px;
}
.product-grid .social li a:after {
	content: "";
	height: 15px;
	width: 15px;
	border-radius: 0;
	transform: translateX(-50%) rotate(45deg);
	top: -20px;
	z-index: -1;
}
.product-grid .social li a:hover:after, .product-grid .social li a:hover:before {
	opacity: 1;
}
.product-grid .product-discount-label, .product-grid .product-new-label {
	color: #fff;
	background-color: #6c757d !important;
	font-size: 10px;
	text-transform: uppercase;
	padding: 2px 7px;
	display: block;
	position: absolute;
	top: 15px;
	left: 0;
}
.product-grid .product-discount-label, .product-grid .product-new-label-0 {
	color: #fff;
	background-color: #3d9970;
	font-size: 10px;
	text-transform: uppercase;
	padding: 2px 7px;
	display: block;
	position: absolute;
	top: 15px;
	left: 0;
}
.product-grid .product-discount-label, .product-grid .product-new-label-1 {
	color: #fff;
	background-color: #6c757d;
	font-size: 10px;
	text-transform: uppercase;
	padding: 2px 7px;
	display: block;
	position: absolute;
	top: 15px;
	left: 0;
}
.product-grid .product-discount-label, .product-grid .product-new-label-2 {
	color: #fff;
	background-color: #dc3545;
	font-size: 10px;
	text-transform: uppercase;
	padding: 2px 7px;
	display: block;
	position: absolute;
	top: 15px;
	left: 0;
}
.product-grid .product-discount-label {
	background-color: #333;
	border-radius: 5px 0px 0px 5px;
	left: auto;
	right: 0;
}
.product-grid .rating {
	color: #FFD200;
	font-size: 12px;
	padding: 12px 0 0;
	margin: 0;
	list-style: none;
	position: relative;
	z-index: -1;
}
.product-grid .rating li.disable {
	color: rgba(0, 0, 0, 0.2);
}
.product-grid .product-content {
	height: auto;
	font-family: 'Roboto';
	background: transparent;
	text-align: center;
	padding: 12px 0;
	margin: 0 auto;
	z-index: 1;
	transition: all 0.3s;
}
.product-grid:hover .product-content {
	bottom: 0;
}
.product-grid .title {
	font-size: 13px;
	font-weight: 400;
	letter-spacing: 0.5px;
	text-transform: capitalize;
	margin: 0 0 10px;
	transition: all 0.3s ease 0s;
	padding: 0px 15px;
	text-overflow: ellipsis;
	white-space: nowrap;
	overflow: hidden;
}
.product-grid .title a {
	color: #828282;
}
.product-grid .title a:hover {
	color: #ef5777;
}
.product-grid:hover .title a {
	color: #ef5777;
}
	/*.product-grid .price {
		color: rgb(253 126 20);
		font-size: 14px;
		font-family: Montserrat, sans-serif;
		font-weight: 700;
		letter-spacing: 0.6px;
		margin-bottom: 8px;
		text-align: center;
		transition: all 0.3s;
		padding: 0px 20px;
		text-overflow: ellipsis;
		white-space: nowrap;
		overflow: hidden;
	}*/
	.product-grid .price {
		color: rgb(253 126 20);
		font-size: 12px;
		font-family: Montserrat, sans-serif;
		font-weight: 700;
		letter-spacing: 0.6px;
		margin-bottom: 8px;
		text-align: start;
		transition: all 0.3s;
		padding: 0px 15px;
/*		text-overflow: ellipsis;*/
/*		white-space: nowrap;*/
overflow: hidden;
}
.product-grid .price span {
	color: #999;
	font-size: 13px;
	font-weight: 400;
	text-decoration: line-through;
	margin-left: 3px;
	display: inline-block;
}
.product-grid .add-to-cart {
	color: #000;
	font-size: 13px;
	font-weight: 600;
}

@media only screen and (max-width: 990px) {
	.product-grid {
		margin-bottom: 30px;
	}
}

.product-image a {
	cursor: pointer;
}

/*Pagination*/
.simple-pagination ul {
	margin: 0 0 20px;
	padding: 0;
	list-style: none;
	text-align: center;
}

.simple-pagination li {
	display: inline-block;
	margin-right: 5px;
}

.simple-pagination li a,
.simple-pagination li span {
	color: #666;
	padding: 5px 10px;
	text-decoration: none;
	border: 1px solid #EEE;
	background-color: #FFF;
	box-shadow: 0px 0px 10px 0px #EEE;
}

.simple-pagination .current {
	color: #FFF;
	background-color: #fd7e14;
	border-color: #fd7e14;
}

.simple-pagination .prev.current,
.simple-pagination .next.current {
	background: #ea6b00;
}
</style>
<form id="form-peminjaman">
	<section class="content ffRoboto fs14">
		<div class="container-fluid">
			<div class="row">
				<div class="col-sm-9">
					<div class="row">
						<div class="col-sm-6">
							<div class="card">
								<div class="card-body pd0">
									<div class="row px-3 py-2">
										<div class="col-sm-12">
											<div class="row">
												<div class="col-sm-6">
													<div class="form-group mb-0 clearfix mt-1">
														<div class="icheck-primary d-inline">
															<input type="checkbox" class="cb-sort" name="tanggal" id="tanggal" value="1" checked>
															<label class="ellipsis" for="tanggal">
																Cari Berdasarkan Tanggal Pinjam
															</label>
														</div>
													</div>
												</div>
												<div class="col-sm-6">
													<div class="input-group date" id="tanggal_pinjam" data-target-input="nearest">
														<input type="text" name="tanggal_pinjam" value="<?php if ($tanggal != '') { echo $tanggal; } else { echo date('Y-m-d'); } ?>" class="form-control form-control-sm datetimepicker-input tanggal_pinjam" data-target="#tanggal_pinjam">
														<div class="input-group-append" data-target="#tanggal_pinjam" data-toggle="datetimepicker">
															<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="card">
								<div class="card-body p-2">
									<div class="input-group">
										<input class="form-control form-control-sm input-cari rounded-left" value="<?php if ($search != '') { echo $search; } ?>" type="text" name="search_value" placeholder="Cari NUP atau nama barang ..." aria-label="Cari NUP atau nama barang ..." autocomplete="off">
										<span class="input-group-append">
											<button type="button" class="btn btn-default btn-sm btn-flat rounded-right" id="action-cari">Cari</button>
										</span>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div id="peminjaman_content"></div>
				</div>
				<div class="col-sm-3">
					<div class="row">
						<!-- <div class="col-sm-6">
							<a href="#" target="_blank" class="btn btn-sm btn-primary bgprimary mb-3" title="Histori Saya" style="width:100%;">Histori Saya</a>
						</div> -->
						<div class="col-sm-12">
							<a href="<?=site_url().'ebmn/manajemen/pesanan'?>" class="btn btn-sm btn-primary bgprimary mb-3" title="Pesanan Saya" style="width:100%;"><img class="loading-order" src="<?php echo base_url(); ?>loading.gif"/> Pesanan Saya <span id="my-order"></span></a>
						</div>
						<div class="col-sm-12">
							<div class="card">
								<div class="card-header bgheader py-2 pl-3">
									<h4 class="card-title fs14 fw800"><i class="fa fa-sort fcprimary mr-1"></i> Sort By</h4>
								</div>
								<div class="card-body pd0">
									<div class="row px-3 py-2">
										<div class="col-sm-12 mb-1">
											<div class="row">
												<div class="col-sm-12 col-md-12 col-lg-3">
													<div class="form-group mb-0 clearfix">
														<div class="icheck-primary d-inline">
															<input type="checkbox" class="cb-sort" name="sort_nup[]" id="sort-nup" value="1">
															<label class="ellipsis" for="sort-nup">
																NUP
															</label>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="card">
								<div class="card-header bgheader py-2 pl-3">
									<h4 class="card-title fs14 fw800"><i class="fa fa-filter fcprimary mr-1"></i> Filters</h4>
								</div>
								<div class="card-body pd0">
									<div class="card width-available box-border m-0">
										<div class="card-header p-2 bgheader" id="heading-filter">
											<div class="row m-0">
												<div class="col-sm-12">
													<button class="btn btn-link collapsed width-available pd0" type="button" data-toggle="collapse" data-target="#collapse-kategori-barang" aria-expanded="true" aria-controls="collapse-kategori-barang" style="text-align: left;">
														<span class="fs14 fcblack fw800">Kategori</span><span class="float-right"><i class="fas fa-angle-down fs16 fcprimary"></i></span>
													</button>
												</div>
											</div>
										</div>
										<div id="collapse-kategori-barang" class="brb collapse show" aria-labelledby="heading-filter">
											<div class="card-body p-0">
												<div class="row px-3 py-2">
													<div class="col-sm-12 mb-1">
														<div class="row">
															<div class="col-sm-12 col-md-12 col-lg-3">
																<div class="form-group mb-0 clearfix">
																	<div class="icheck-primary d-inline">
																		<input type="checkbox" class="cb-kategori" name="kategori[]" id="kategori-1" value="1" <?php if ($kategori == 1) { echo 'checked'; } ?>>
																		<label class="ellipsis" for="kategori-1">
																			TIK
																		</label>
																	</div>
																</div>
															</div>
															<div class="col-sm-12 col-md-12 col-lg-4">
																<div class="form-group mb-0 clearfix">
																	<div class="icheck-primary d-inline">
																		<input type="checkbox" class="cb-kategori" name="kategori[]" id="kategori-2" value="2" <?php if ($kategori == 2) { echo 'checked'; } ?>>
																		<label class="ellipsis" for="kategori-2">
																			NON TIK
																		</label>
																	</div>
																</div>
															</div>
															<div class="col-sm-12 col-md-12 col-lg-5">
																<div class="form-group mb-0 clearfix">
																	<div class="icheck-primary d-inline">
																		<input type="checkbox" class="cb-kategori" name="kategori[]" id="kategori-3" value="3" <?php if ($kategori == 3) { echo 'checked'; } ?>>
																		<label class="ellipsis" for="kategori-3">
																			Kendaraan
																		</label>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="card width-available box-border m-0">
										<div class="card-header p-2 bgheader" id="heading-filter">
											<div class="row m-0">
												<div class="col-sm-12">
													<button class="btn btn-link collapsed width-available pd0" type="button" data-toggle="collapse" data-target="#collapse-jenis-barang" aria-expanded="true" aria-controls="collapse-jenis-barang" style="text-align: left;">
														<span class="fs14 fcblack fw800">Jenis</span><span class="float-right"><i class="fas fa-angle-down fs16 fcprimary"></i></span>
													</button>
												</div>
											</div>
										</div>
										<div id="collapse-jenis-barang" class="brb collapse show" aria-labelledby="heading-filter">
											<div class="card-body p-0">
												<div class="row px-3 py-2">
													<div class="col-sm-12 mb-1">
														<div class="row">
															<?php
															if ($ft_jenis_tik) 
															{
																?>
																<div class="col-sm-12">
																	<span class="fs14 fcprimary fw800">TIK</span>
																	<div class="row filter-body mt-2">
																		<?php
																		foreach ($ft_jenis_tik as $row_tik) 
																		{
																			?>
																			<div class="col-sm-12 col-md-12 col-lg-6">
																				<div class="form-group clearfix">
																					<div class="icheck-primary d-inline">
																						<input type="checkbox" name="jenis[]" id="<?=$row_tik->nama_barang?>" value="<?=$row_tik->nama_barang?>">
																						<label class="ellipsis" for="<?=$row_tik->nama_barang?>" title="<?=$row_tik->nama_barang?>">
																							<?=$row_tik->nama_barang?>
																						</label>
																					</div>
																				</div>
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
															if ($ft_jenis_nontik) 
															{
																?>
																<div class="col-sm-12">
																	<span class="fs14 fcprimary fw800">NON TIK</span>
																	<div class="row filter-body mt-2">
																		<?php
																		foreach ($ft_jenis_nontik as $row_nontik) 
																		{
																			?>
																			<div class="col-sm-12">
																				<div class="form-group clearfix">
																					<div class="icheck-primary d-inline">
																						<input type="checkbox" name="jenis[]" id="<?=$row_nontik->nama_barang?>" value="<?=$row_nontik->nama_barang?>">
																						<label class="ellipsis" for="<?=$row_nontik->nama_barang?>" title="<?=$row_nontik->nama_barang?>">
																							<?=$row_nontik->nama_barang?>
																						</label>
																					</div>
																				</div>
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
															if ($ft_jenis_kendaraan) 
															{
																?>
																<div class="col-sm-12">
																	<span class="fs14 fcprimary fw800">KENDARAAN</span>
																	<div class="row filter-body mt-2">
																		<?php
																		foreach ($ft_jenis_kendaraan as $row_kendaraan) 
																		{
																			?>
																			<div class="col-sm-12 col-md-12 col-lg-6">
																				<div class="form-group clearfix">
																					<div class="icheck-primary d-inline">
																						<input type="checkbox" name="jenis[]" id="<?=$row_kendaraan->nama_barang?>" value="<?=$row_kendaraan->nama_barang?>">
																						<label class="ellipsis" for="<?=$row_kendaraan->nama_barang?>" title="<?=$row_kendaraan->nama_barang?>">
																							<?=$row_kendaraan->nama_barang?>
																						</label>
																					</div>
																				</div>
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
											</div>
										</div>
									</div>
									<div class="card width-available box-border m-0">
										<div class="card-header p-2 bgheader" id="heading-filter">
											<div class="row m-0">
												<div class="col-sm-12">
													<button class="btn btn-link collapsed width-available pd0" type="button" data-toggle="collapse" data-target="#collapse-merek-barang" aria-expanded="true" aria-controls="collapse-merek-barang" style="text-align: left;">
														<span class="fs14 fcblack fw800">Merek</span><span class="float-right"><i class="fas fa-angle-down fs16 fcprimary"></i></span>
													</button>
												</div>
											</div>
										</div>
										<div id="collapse-merek-barang" class="brb collapse show" aria-labelledby="heading-filter">
											<div class="card-body p-0">
												<div class="row px-3 py-2">
													<div class="col-sm-12 mb-1">
														<div class="row">
															<?php
															if ($ft_merek_tik) 
															{
																?>
																<div class="col-sm-12">
																	<span class="fs14 fcprimary fw800">TIK</span>
																	<div class="row filter-body mt-2">
																		<?php
																		foreach ($ft_merek_tik as $row_tik) 
																		{
																			?>
																			<div class="col-sm-12 col-md-12 col-lg-6">
																				<div class="form-group clearfix">
																					<div class="icheck-primary d-inline">
																						<input type="checkbox" name="merek[]" id="<?=$row_tik->id?>-<?=$row_tik->merk?>" value="<?=$row_tik->merk?>">
																						<label class="ellipsis" for="<?=$row_tik->id?>-<?=$row_tik->merk?>" title="<?=$row_tik->merk?>">
																							<?=$row_tik->merk?>
																						</label>
																					</div>
																				</div>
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
															if ($ft_merek_nontik) 
															{
																?>
																<div class="col-sm-12">
																	<span class="fs14 fcprimary fw800">NON TIK</span>
																	<div class="row filter-body mt-2">
																		<?php
																		foreach ($ft_merek_nontik as $row_nontik) 
																		{
																			?>
																			<div class="col-sm-12 col-md-12 col-lg-6">
																				<div class="form-group clearfix">
																					<div class="icheck-primary d-inline">
																						<input type="checkbox" name="merek[]" id="<?=$row_nontik->id?>-<?=$row_nontik->merk?>" value="<?=$row_nontik->merk?>">
																						<label class="ellipsis" for="<?=$row_nontik->id?>-<?=$row_nontik->merk?>" title="<?=$row_nontik->merk?>">
																							<?=$row_nontik->merk?>
																						</label>
																					</div>
																				</div>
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
															if ($ft_merek_kendaraan) 
															{
																?>
																<div class="col-sm-12">
																	<span class="fs14 fcprimary fw800">KENDARAAN</span>
																	<div class="row filter-body mt-2">
																		<?php
																		foreach ($ft_merek_kendaraan as $row_kendaraan) 
																		{
																			?>
																			<div class="col-sm-12 col-md-12 col-lg-6">
																				<div class="form-group clearfix">
																					<div class="icheck-primary d-inline">
																						<input type="checkbox" name="merek[]" id="<?=$row_kendaraan->id?>-<?=$row_kendaraan->merk?>" value="<?=$row_kendaraan->merk?>">
																						<label class="ellipsis" for="<?=$row_kendaraan->id?>-<?=$row_kendaraan->merk?>" title="<?=$row_kendaraan->merk?>">
																							<?=$row_kendaraan->merk?>
																						</label>
																					</div>
																				</div>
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
											</div>
										</div>
									</div>
									<div class="card width-available box-border m-0">
										<div class="card-header p-2 bgheader" id="heading-filter">
											<div class="row m-0">
												<div class="col-sm-12">
													<button class="btn btn-link collapsed width-available pd0" type="button" data-toggle="collapse" data-target="#collapse-tahun-barang" aria-expanded="true" aria-controls="collapse-tahun-barang" style="text-align: left;">
														<span class="fs14 fcblack fw800">Tahun Perolehan</span><span class="float-right"><i class="fas fa-angle-down fs16 fcprimary"></i></span>
													</button>
												</div>
											</div>
										</div>
										<div id="collapse-tahun-barang" class="brb collapse show" aria-labelledby="heading-filter">
											<div class="card-body p-0">
												<div class="row px-3 py-2">
													<div class="col-sm-12 mb-1">
														<div class="row">
															<?php
															foreach ($tahun_perolehan as $key => $value) 
															{
																?>
																<div class="col-sm-12 col-md-12 col-lg-3">
																	<div class="form-group clearfix">
																		<div class="icheck-primary d-inline">
																			<input type="checkbox" class="cb-tahun" name="tahun_perolehan[]" id="<?=$key?>" value="<?=$key?>">
																			<label class="ellipsis" for="<?=$key?>">
																				<?=$key?>
																			</label>
																		</div>
																	</div>
																</div>
																<?php 
															}
															?>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</form>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {

		// loadContent();	
		loadMyOrder();

		$('body').on('change', 'input[type="checkbox"]', function() {
			loadFormContent();
		});

		$('body').on('click', '#action-cari', function() {
			searchFormContent();
		});

		$('body').on('click', '.open-detail', function() {
			var exId = $(this).attr("id").split(":");
			loadDetailContent(exId[0], exId[1]);
		});

		$(".input-cari").keyup(function(event) {
			if (event.keyCode === 13) {
				searchFormContent();
			}
		});

		$("#form-peminjaman").on("submit", function() {
			return false;
		});

		$('#tanggal_pinjam').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_pinjam').on('change.datetimepicker', function () {
			searchFormContent();
		});

		$('#tanggal').on('change', function () {
			if (this.checked) {
				$('.tanggal_pinjam').prop('disabled', false);
			} else {
				$('.tanggal_pinjam').prop('disabled', true);
			}
			searchFormContent();
		}).trigger('change');

		// $('body').on('click', '.add-order', function() {
		// 	var ex   = $(this).attr("id").split(":");
		// 	addOrder(ex, 'grid');
		// });

		// $('body').on('click', '.add-order-modal', function() {
		// 	var ex   = $(this).attr("id").split(":");
		// 	addOrder(ex, 'modal');
		// });
		
	});

	function loadPlaceholder(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12">';
		loading += '<div class="ph-item border-none m-0 px-0 pb-0" style="padding: 10px">';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

		$("#"+id_content+"").html(loading);
	}

	// View
	function loadContent() 
	{
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/transaksi/peminjaman_content/',
			dataType: 'html',
			beforeSend: function() {
				$('.loading').show(); 
				loadPlaceholder('peminjaman_content');
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading').hide(); 
					$('#peminjaman_content').html(data);
				}, 200);
			}
		});
	}

	function loadMyOrder() 
	{
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/transaksi/peminjaman_order_content/',
			dataType: 'html',
			beforeSend: function() {
				$('.loading-order').show(); 
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading-order').hide(); 
					$('#my-order').html(data);
				}, 200);
			}
		});
	}

	function loadFormContent() 
	{
		var form = $('#form-peminjaman')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('/ebmn/transaksi/peminjaman_content/') ?>",
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			beforeSend: function() {
				$('.loading').show(); 
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading').hide(); 
					$('#peminjaman_content').html(data);
				}, 200);
			}
		});
	}

	function searchFormContent() 
	{
		var form = $('#form-peminjaman')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('/ebmn/transaksi/peminjaman_content/') ?>",
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			beforeSend: function() {
				$('.loading').show(); 
				loadPlaceholder('peminjaman_content');
			},
			success: function(data) {
				setTimeout(function() {
					$('.loading').hide(); 
					$('#peminjaman_content').html(data);
				}, 200);
			}
		});
	}

	function loadDetailContent(id, kategori) 
	{
		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/transaksi/peminjaman_content_detail/'+btoa(id)+'/'+btoa(kategori)+'/?form=true',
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
	}

	// Save
	function addOrder(ex, tipe) 
	{
		var Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var kategori = ex[0];
		var id 		 = ex[1];
		var confirmAction = confirm("Apakah anda yakin akan menambahkan ke daftar pesanan?");
		if (confirmAction) 
		{
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/transaksi/save_order/'+btoa(kategori)+'/'+btoa(id),
				dataType: 'json',
				beforeSend: function() {
					$('.loading-order').show(); 
				},
				success: function (data) {
					if (data.status == 'success') 
					{
						setTimeout(function() {
							loadMyOrder();
							loadFormContent();
							$('#product-cart-'+id).hide();
							if (tipe == 'modal') 
							{
								$("#detail_product").modal('hide');
							}
						}, 200);
					}
					else
					{
						$('.loading-order').hide(); 
					}

					Toast.fire({
						icon: data.status,
						title: data.msg
					});
				}
			});
		}
	}
</script>