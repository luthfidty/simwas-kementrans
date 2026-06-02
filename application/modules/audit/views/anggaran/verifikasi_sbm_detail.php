<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
		width: auto !important;
		float: left;
		margin-right: 2%;
	}
	.dataTables_filter {
		float: left;
		margin-top: 4px;
		margin-right: 2%;
		text-align: left;
	}
	.dataTables_info {
		float: right;
	}
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
		color: #fff;
		text-decoration: none;
		background-color: #dc3a4a;
		outline: 0;
	}
	.dropdown-menu>li>a {
		display: block;
		padding: 3px 20px;
		clear: both;
		font-weight: 400;
		line-height: 1.42857143;
		color: #333;
		white-space: nowrap;
	}
	.dropdown-menu.show {
		display: block;
		padding: 0px;
		width: 225px;
		left: inherit;
		right: 0;
	}
	.table>tbody>tr.active>td, .table>tbody>tr.active>th, .table>tbody>tr>td.active, .table>tbody>tr>th.active, .table>tfoot>tr.active>td, .table>tfoot>tr.active>th, .table>tfoot>tr>td.active, .table>tfoot>tr>th.active, .table>thead>tr.active>td, .table>thead>tr.active>th, .table>thead>tr>td.active, .table>thead>tr>th.active {
		background-color: #dc3545;
		color: white;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
</style>
<style type="text/css">
	::-webkit-scrollbar {
		width: 5px;
	}

	::-webkit-scrollbar-track {
		background-color: #ebebeb;
		-webkit-border-radius: 10px;
		border-radius: 10px;
	}

	::-webkit-scrollbar-thumb {
		-webkit-border-radius: 10px;
		border-radius: 10px;
		background: #ffca55; 
	}
	.dot {
		font-size: 20px;
		font-weight: 800;
		height: 30px;
		width: 30px;
		color: white;
		background-color: #ffc107;
		border-radius: 50%;
		display: inline-block;
	}
	.dot-red {
		font-size: 20px;
		font-weight: 800;
		height: 30px;
		width: 30px;
		color: white;
		background-color: #ff5061;
		border-radius: 50%;
		display: inline-block;
	}
	.card-product {
		/*width: 30% !important;*/
		padding: 0;
		border-radius: 10px;
		box-shadow: 5px 5px #003c71;
		cursor: pointer;
		margin: 0px 1.4em 1.4em 0px;
		border: 1px solid #003c71;
	}
	@media (min-width: 992px) {
		.col-lg-4 {
			-ms-flex: 0 0 30%;
			flex: 0 0 30%;
			max-width: 30%;
		}
	}
	.card-footer-product {
		padding: .75rem 1.25rem;
		text-align-last: center;
		border-radius: 0px 0px 10px 10px;
		background-color: rgb(0 0 0 / 12%);
		border-top: 0 solid rgba(0,0,0,.125);
	}
	.small-box-footer {
		padding: 5px;
		height: auto;
		font-size: 12px;
		color: #001f3f;    
		font-weight: 700;
		border-radius:  0px 0px 10px 10px;
	}
	.img-product {
		border-radius: 10%;
		width: 70px;
		height: 70px;
		margin-left: 5px;
	}

	.select2-container--default .select2-selection--single .select2-selection__rendered {
		color: #007bff;
		line-height: 28px;
		font-weight: 800;
	}

	.select2-container--default .select2-selection--single {
		background-color: #f4f6f9;
		border: 1px solid #007bff;
		border-radius: 4px;
	}

	.select2-container--default .select2-selection--single .select2-selection__arrow b {
		border-color: #007bff transparent transparent transparent;
		border-style: solid;
		border-width: 5px 4px 0 4px;
		height: 0;
		left: 50%;
		margin-left: -4px;
		margin-top: -2px;
		position: absolute;
		top: 50%;
		width: 0;
	}

	.select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
		border-color: transparent transparent #007bff transparent;
		border-width: 0 4px 5px 4px;
	}

	.note.on-sale {
		border-radius: 0px 10px 0px 0px;
		background: #00ba2f;
		color: #fff;
	}
	.note {
		position: absolute;
		top: 0;
		right: 0;
		padding: 0px 8px;
		font-size: 0.9em;
	}
</style>
<?php
if ($detail->start_date == $detail->end_date) 
{
	$tanggal_pelaksanaan = tanggal2($detail->start_date);
}
else
{
	$tanggal_pelaksanaan = tanggal2($detail->start_date).' sd '.tanggal2($detail->end_date);
}

if ($header_spd) 
{
	$tanggal_pengajuan = $header_spd->tanggal_pengajuan;
	$keterangan = $header_spd->keterangan;
}
else
{
	$tanggal_pengajuan = date('Y-m-d');
	$keterangan = 'Melaksanakan ..... pada tanggal '.$tanggal_pelaksanaan.' di ....';
}

function max_character_product($x, $length)
{
	if(strlen($x)<=$length)
	{
		echo $x;
	}
	else
	{
		$y=substr($x,0,$length) . '...';
		echo $y;
	}
}
?>
<!-- <div id="floatmenu" class="label label-inverse">  
	<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Tim" ><i class="fa fa-plus"></i></button>
</div>
-->

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-7">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
						<?php
						if ($header_spd) 
						{
							if ($header_spd->status == 0) 
							{
								$badge = 'secondary';
								$label = 'Belum Diajukan';
								$readonly = '';
							}
							else if ($header_spd->status == 1) 
							{
								$badge = 'warning';
								$label = 'Sedang Diajukan';
								$readonly = 'readonly';
							}
							else if ($header_spd->status == 2) 
							{
								$badge = 'success';
								$label = 'Sudah Diverifikasi';
								$readonly = 'readonly';
							}
							?>
							<div class="card-tools">
								<label style="margin: 0px;"> <i class="icon fas fa-info-circle"></i> <i style="color: #17a2b8;">Status Pengajuan</i> : <span class="badge badge-<?=$badge?>"><?=$label?></span></label>
							</div>
							<?php
						}
						?>
						
					</div>
					<div class="card-body" style="padding: 10px;">
						<div class="col-sm-12" style="padding: 0;">
							<div class="row">
								<div class="col-sm-12">
									<table align="center" class="table table-bordered table-striped table-sm">
										<tr style="background: #00112336;">
											<td colspan="8" align="center">
												<strong>SURAT TUGAS</strong>
												<br>
												<span>
													<b style="color:green;cursor:pointer;" id="modal-st"><?=$surat_tugas->nomor?></b>
												</span>
											</td>
										</tr>
										<?php
										if(trim($header->menimbang) != "")
										{
											?>
											<tr style="font-size: 14px;">
												<td align="center" valign="top" width="1%"><i class="ion-ios-copy-outline"></i></td>
												<td valign="top" width="10%">Menimbang</td>
												<td align="center" valign="top" width="2%">:</td>
												<td colspan="4"><?=$header->menimbang?></td>
											</tr>
											<?php
										}
										?>
										<tr style="font-size: 14px;">
											<td align="center" valign="top" width="1%"><i class="ion-flag"></i></td>
											<td valign="top" width="10%">Dasar</td>
											<td align="center" valign="top" width="2%">:</td>
											<td colspan="4"><?=$header->dasar?></td>
										</tr>
										<tr style="font-size: 14px;">
											<td align="center" valign="top" width="1%"><i class="ion-arrow-swap"></i></td>
											<td valign="top">Untuk</td>
											<td align="center" valign="top">:</td>
											<td colspan="4" valign="top"><?=$header->tugas?></td>
										</tr>
										<tr style="font-size: 14px;">
											<td align="center" valign="top" width="1%"><i class="ion-clipboard"></i></td>
											<td valign="top">Pelaksana Penugasan</td>
											<td align="center" valign="top">:</td>
											<td colspan="4" valign="top">
												<?php
												if ($detail->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($detail->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($detail->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($detail->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($detail->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($detail->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }
												?>
												<span class="badge badge-secondary" style="font-weight: 500;font-size: small;background: <?=$bg_tipe?>"><i class="fas fa-tags"></i> <?=$detail->tipe_pengawasan?></span>
												<br>
												<i class="ion-clipboard"></i> <?=$detail->sub_tipe_pengawasan?>
												<br>
												<i class="ion-radio-waves" style="color: green;"></i> <?=$detail->pelaksana?>
												<br>
												<i class="ion-android-calendar"></i> <?=tanggal2($detail->start_date)?> s/d <?=tanggal2($detail->end_date)?>
												<br>
												<i class="ion-social-usd" style="color: green;"></i> <?php if ($detail->jenis_anggaran == 1) { echo "Anggaran Itjen"; } else { echo "Anggaran Non Itjen"; } ?>
												<br>
												<i class="ion-android-pin" style="color: orange"></i> <?=$detail->provinsi.', '.$detail->lokasi?>
											</td>
										</tr>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-5 col-md-12 col-sm-12">
				<div class="row">
					<div class="col-lg-12 col-md-12 col-sm-12">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title"><i class="fa fa-bookmark"></i> Detail SPJ</h3>
								<div class="card-tools">
									<button class="btn btn-sm btn-warning action-ubah-spj"><i class="fa fa-pencil-alt"></i> Ubah SPJ</button>
								</div>
							</div>
							<div class="card-body" style="padding: 10px;">
								<div class="col-sm-12" style="padding: 0;">
									<div class="row">
										<div class="col-sm-12">
											<table align="center" class="table table-bordered table-striped table-sm" style="font-size: 14px;">
												<tr>
													<td width="25%" valign="top">Judul Kegiatan</td>
													<td align="center" valign="top">:</td>
													<td valign="top"><?=$header_spd->keterangan?></td>
												</tr>
												<tr>
													<td valign="top">Tahun Anggaran</td>
													<td align="center" valign="top">:</td>
													<td valign="top"><?=$header_spd->tahun_anggaran?></td>
												</tr>
												<tr>
													<td valign="top">Kode SPD</td>
													<td align="center" valign="top">:</td>
													<td valign="top"><?=$header_spd->kode_spd?></td>
												</tr>
												<tr>
													<td valign="top">Nomor SPD</td>
													<td align="center" valign="top">:</td>
													<td valign="top"><?=$header_spd->nomor_spd?></td>
												</tr>
												<tr>
													<td valign="top">MAK</td>
													<td align="center" valign="top">:</td>
													<td valign="top"><?=$header_spd->mak?></td>
												</tr>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-12 col-md-12 col-sm-12">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title"><i class="ion-clipboard"></i> Total Pengeluaran Anggaran</h3>
							</div>
							<div class="card-body" style="padding: 10px;">
								<div class="row">
									<div class="col-lg-12 col-md-12 col-sm-12">
										<table align="center" class="table table-bordered table-sm">
											<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
												<td colspan="4" align="center"><b style="color: red;font-size: xx-large;">Rp. <?=rupiah($result_anggaran->total)?></b></td>
											</tr>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-12 col-md-12 col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-users"></i> Daftar SBM &nbsp;<span class="badge badge-warning"><?=COUNT($result)?></span></h3>
						<div class="card-tools">
							<form class="form-inline ml-3">
								<button type="button" class="btn btn-sm btn-warning mr-2 action-tambah-sbm"><i class="fa fa-plus-circle"></i> Tambah SBM</button>
								<div class="input-group input-group-sm">
									<input class="form-control form-control-navbar" id="quicksearch" aria-describedby="filterIt" type="search" placeholder="Search" aria-label="Search">
									<div class="input-group-append" style="background: #ffc107;border-radius: 0px 5px 5px 0px;">
										<button type="button" class="btn btn-navbar">
											<i class="fas fa-search"></i>
										</button>
									</div>
								</div>
							</form>
						</div>
					</div>
					<div class="card-body">
						<div class="tab-content" id="custom-tabs-four-tabContent">
							<div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
								<div class="row search-filter">
									<?php
									$gtotal  = 0;
									foreach ($result as $row) 
									{
										if ($row->foto != '') 
										{
											$foto = $row->foto;
										}
										else
										{
											$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
										}

										$this->db->select("a.*, b.kategori_id");
										$this->db->from("z_audit_internal_spd_detail a");
										$this->db->join("z_manajemen_sbu b","a.sbu_id = b.id","LEFT");
										$this->db->where("a.internal_spd_pegawai_id",$row->id);
										$this->db->where("a.deleted",0);
										$this->db->order_by("b.urutan");
										$master_sbm = $this->db->get()->result();

										$this->db->select("*");
										$this->db->from("z_audit_internal_lampiran");
										$this->db->where("kode",$row->id);
										$this->db->where("kategori","BUKTI SPD");
										$this->db->where("deleted",0);
										$bukti_sbm = $this->db->get()->result();
										?>
										<div class="card-product col-lg-4 col-sm-12 text-white action-add" id="add-<?=$row->id?>" title="<?=$row->nama?>">
											<div class="card-body" style="overflow: auto;max-height: 250px;">
												<?php
												if ($row->verifikasi == 1) 
												{
													?>
													<div class="note on-sale" id="status_sbm_<?=$row->id?>"><i class="fa fa-check-circle"></i> Verified</div>
													<?php
												}
												else
												{
													?>
													<div class="note on-sale" id="status_sbm_<?=$row->id?>" style="display: none;"><i class="fa fa-check-circle"></i> Verified</div>
													<?php
												}
												?>
												<div class="row">
													<div class="col-lg-12" style="padding-right: 0;">
														<?php
														if ($row->jenis == 'SPJ') 
														{
															?>
															<span class="badge badge-info" style="width: 100%;margin-bottom:10px;"><?=$row->jenis?> - <?=$row->kategori?></span>
															<?php
														}
														else
														{
															?>
															<span class="badge badge-warning" style="width: 100%;margin-bottom:10px;"><?=$row->jenis?> - <?=$row->kategori?></span>
															<?php
														}
														?>
													</div>
													<div class="col-lg-9">
														<table class="table table-sm" style="font-size: 12px;margin: 0px;">
															<thead>
																<tr style="color: black;">
																	<th>Biaya</th>
																	<th>Jumlah</th>
																	<th>Harga</th>
																	<th>Total</th>
																</tr>
															</thead>
															<tbody style="color: #001021;">
																<?php
																$ttotal  = 0;
																if ($master_sbm) 
																{
																	foreach ($master_sbm as $row_sbm) 
																	{
																		if ($row_sbm->kategori_id == 1) 
																		{
																			$kategori_sbm = "Biaya Transportasi";
																		}
																		else if ($row_sbm->kategori_id == 2) 
																		{
																			$kategori_sbm = "Uang Harian";
																		}
																		else if ($row_sbm->kategori_id == 3) 
																		{
																			$kategori_sbm = "Uang Representasi";
																		}
																		else if ($row_sbm->kategori_id == 4) 
																		{
																			$kategori_sbm = "Biaya Penginapan";
																		}
																		$ttotal  += $row_sbm->total * 1;
																		?>
																		<tr>
																			<td><?=$kategori_sbm?></td>
																			<td align="center"><?=rupiah($row_sbm->jumlah_hari)?></td>
																			<td align="right"><?=rupiah($row_sbm->nominal)?></td>
																			<td align="right"><?=rupiah($row_sbm->total)?></td>
																		</tr>
																		<?php
																	}
																}
																$gtotal += $ttotal * 1;
																?>
															</tbody>
															<tfoot style="background: #ffd0d0;color: #e40000;">
																<tr>
																	<td colspan="3">Total Biaya</td>
																	<td align="right"><?=rupiah($ttotal)?></td>
																</tr>
															</tfoot>
														</table>
													</div>
													<div class="col-lg-3">
														<div class="btn-group">
															<button type="button" class="btn btn-default btn-sm">Action</button>
															<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																<span class="sr-only">Toggle Dropdown</span>
																<div class="dropdown-menu" role="menu">
																	<a class="dropdown-item action-ubah-<?=$row->id?>" title="Ubah SBM" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;font-style: italic;"><i class="fa fa-pencil-alt" style="color: green;"></i> Ubah SBM</a>
																	<a class="dropdown-item action-hapus-<?=$row->id?>" title="Hapus SBM" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;font-style: italic;"><i class="fa fa-trash-alt" style="color: #dc3a4a;"></i> &nbsp;Hapus SBM</a>
																	<a class="dropdown-item action-upload-bukti-<?=$row->id?>" title="Upload Bukti" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;font-style: italic;"><i class="ion-ios-cloud-upload-outline" style="color: green;"></i> &nbsp;Upload Bukti</a>
																	<?php
																	if ($row->jenis == 'SPJ') 
																	{
																		?>
																		<a class="dropdown-item action-print-<?=$row->id?>" title="Cetak SPD" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;font-style: italic;"><i class="fa fa-print" style="color: green;"></i> Cetak SPD</a>
																		<?php
																	}
																	?>
																</div>
															</button>
														</div>
														<br>
														<img src="<?=$foto?>" alt="Product Image" class="img-product" style="margin-top: 10px;">
													</div>
													<?php
													if ($bukti_sbm) 
													{
														?>
														<div class="col-lg-12" style="font-size: 12px;color: black;margin-top: 10px;">
															<center>
																<h6 style="font-size: 14px;font-weight: 700;font-style: italic;"><i class="ion-android-attach mr-2" style="color: green;"></i> Lampiran Bukti SPD</h6>
															</center>
															<table class="table table-sm m-0">
																<?php
																$no_lampiran = 1;
																foreach ($bukti_sbm as $row_bukti) 
																{
																	?>
																	<tr>
																		<td width="17%">
																			<button class="btn btn-sm btn-warning action-ubah-lampiran-<?=$row_bukti->id?>" style="padding: 1px 4px;font-size: 10px;"><i class="fa fa-pencil-alt"></i></button>
																			<button class="btn btn-sm btn-danger action-hapus-lampiran-<?=$row_bukti->id?>" style="    padding: 1px 4px;font-size: 10px;"><i class="fa fa-trash-alt"></i></button>
																		</td>
																		<td>
																			<a href="<?=base_url().'uploads/lampiran/'.$row_bukti->file_pendukung?>" target="_blank"><?=max_character_product($row_bukti->file_pendukung, 40)?></a>
																			<br>
																			<?php
																			if ($row_bukti->keterangan != '') 
																			{
																				?>
																				<span style="color: grey;font-weight: 300;"><?=$row_bukti->keterangan?></span>
																				<?php
																			}
																			?>
																		</td>
																	</tr>
																	<script type="text/javascript">
																		$(document).ready(function () {
																			$('.action-hapus-lampiran-<?=$row_bukti->id?>').bind('click', function(e) {
																				e.preventDefault();
																				var setuju = confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');
																				if(setuju==true)
																				{
																					window.location.replace("<?php echo site_url();?>audit/anggaran/verifikasi_sbm_bukti_hapus/<?=base64_encode($id)?>/<?=base64_encode($row->id)?>/<?=base64_encode($row_bukti->id)?>");
																				}
																			});

																			$('.action-ubah-lampiran-<?=$row_bukti->id?>').bind('click', function(e) {
																				e.preventDefault();
																				$.ajax({
																					url: '<?php echo site_url();?>audit/anggaran/verifikasi_sbm_bukti/<?=base64_encode($id)?>/<?=base64_encode($row->id)?>/<?=base64_encode($row_bukti->id)?>',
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
																	<?php
																	$no_lampiran++;
																}
																?>
															</table>
														</div>
														<?php
													}
													?>
												</div>
											</div>
											<div class="card-footer-product">
												<a class="small-box-footer">
													<?php
													if ($row->verifikasi == 1) 
													{
														?>
														<a rel="<?=$row->id?>" id="close_sbm_<?=$row->id?>" style="display: none;"><i class="fa fa-square fa-lg"></i></a>
														<a rel="<?=$row->id?>" id="open_sbm_<?=$row->id?>"><i class="fa fa-check-square fa-lg" style="color: green;"></i></a>
														<span id="description_sbm_<?=$row->id?>" style="color: #001f3f !important;font-size: 14px;font-weight: 700;text-decoration: line-through;">&nbsp;<?=max_character_product($row->nama, 50)?></span>
														<?php
													} 
													else 
													{
														?>
														<a rel="<?=$row->id?>" id="close_sbm_<?=$row->id?>"><i class="fa fa-square fa-lg"></i></a>
														<a rel="<?=$row->id?>" id="open_sbm_<?=$row->id?>" style="display: none;"><i class="fa fa-check-square fa-lg" style="color: green;"></i></a>
														<span id="description_sbm_<?=$row->id?>" style="color: #001f3f !important;font-size: 14px;font-weight: 700;">&nbsp;<?=max_character_product($row->nama, 50)?></span>
														<?php
													}
													?> 
												</a>
											</div>
										</div>
										<script type="text/javascript">
											$(document).ready(function () {
												const Toast = Swal.mixin({
													toast: true,
													position: 'bottom-end',
													showConfirmButton: false,
													timer: 3000
												});

												$('#close_sbm_<?=$row->id?>').click(function(){
													var status = '<?=$header_spd->status?>';
													if (status == 0) 
													{
														Toast.fire({
															icon: 'error',
															title: 'SBM tidak bisa di verifikasi, dikarenakan status belum diajukan'
														});
													}
													else
													{
														var id = $(this).attr('rel');
														$.ajax({
															url: '<?php echo site_url();?>audit/anggaran/close_verifikasi/'+id,
															dataType: 'json',
															success: function (dt) {
																var status = dt.status;
																if (status == 'OK') 
																{
																	Toast.fire({
																		icon: 'success',
																		title: 'SBM telah berhasil di verifikasi'
																	});
																	$("#close_sbm_<?=$row->id?>").hide();
																	$("#open_sbm_<?=$row->id?>").show();
																	$("#description_sbm_<?=$row->id?>").css('text-decoration', 'line-through');
																	$("#status_sbm_<?=$row->id?>").show();
																}
															}
														});
													}
												});

												$('#open_sbm_<?=$row->id?>').click(function(){
													var status = '<?=$header_spd->status?>';
													if (status == 0) 
													{
														Toast.fire({
															icon: 'error',
															title: 'SBM tidak bisa di verifikasi, dikarenakan status belum diajukan'
														});
													}
													else
													{
														var id = $(this).attr('rel');
														$.ajax({
															url: '<?php echo site_url();?>audit/anggaran/open_verifikasi/'+id,
															dataType: 'json',
															success: function (dt) {
																var status = dt.status;
																if (status == 'OK') 
																{
																	Toast.fire({
																		icon: 'warning',
																		title: 'Verifikasi SBM telah berhasil di buka kembali'
																	});
																	$("#open_sbm_<?=$row->id?>").hide();
																	$("#close_sbm_<?=$row->id?>").show();
																	$("#description_sbm_<?=$row->id?>").css('text-decoration', 'none');
																	$("#status_sbm_<?=$row->id?>").hide();
																}
															}
														});
													}
												});

												$('.action-print-<?=$row->id?>').bind('click', function(e) {
													e.preventDefault();
													window.open("<?php echo site_url();?>audit/anggaran/verifikasi_sbm_cetak_single/<?=base64_encode($id)?>/<?=base64_encode($row->id)?>","_blank");
												});

												$('.action-upload-bukti-<?=$row->id?>').bind('click', function(e) {
													e.preventDefault();
													$.ajax({
														url: '<?php echo site_url();?>audit/anggaran/verifikasi_sbm_bukti/<?=base64_encode($id)?>/<?=base64_encode($row->id)?>',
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
										<?php
									}
									?>
								</div>
							</div>
						</div>
					</div>
					<div class="card-header p-0 border-bottom-0" style="border-radius: 15px 15px 0px 0px;background: #004684;">
						<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
							<li class="pt-2 px-3" style="align-self: center;"><h3 class="card-title" style="color: white;"><b>Kategori : </b></h3></li>
							<li class="nav-item" style="margin: 5px 5px 0px 0px;">
								<a class="nav-link active" id="all-tab" data-toggle="pill" href="#all" role="tab" aria-controls="all" aria-selected="true">ALL</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<div class="col-lg-12 col-md-12 col-sm-12">
				<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();	

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"iDisplayLength": 100,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			// 'print'
			],
		});

		$('.action-ubah-spj').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>audit/anggaran/verifikasi_sbm_ubah/<?=base64_encode($id)?>/<?=base64_encode($header_spd->id)?>',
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

		$('#modal-st').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($id)?>',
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

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_auditor_add/<?=base64_encode($detail->id)?>/<?=base64_encode('insert')?>");
		});	

		$('#tanggal_pengajuan').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/anggaran/verifikasi_sbm");
		});	

		// function search
		var qsRegex;
		var buttonFilter;

		var $grid = $('.search-filter').isotope({
			itemSelector: '.card-product',
			layoutMode: 'fitRows',
			filter: function() {
				var $this = $(this);
				var searchResult = qsRegex ? $this.text().match( qsRegex ) : true;
				var buttonResult = buttonFilter ? $this.is( buttonFilter ) : true;
				return searchResult && buttonResult;
			}
		});

		var $quicksearch = $('#quicksearch').keyup( debounce( function() {
			qsRegex = new RegExp( $quicksearch.val(), 'gi' );
			$grid.isotope();
		}) );

		function debounce( fn, threshold ) {
			var timeout;
			return function debounced() {
				if ( timeout ) {
					clearTimeout( timeout );
				}
				function delayed() {
					fn();
					timeout = null;
				}
				setTimeout( delayed, threshold || 100 );
			};
		}
	});
</script>