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
	.card-wrapper {
		max-width: 1099px;
		margin: 0 auto;
	}
	.timeline {
		width: 100%;
		max-width: 800px;
		background: #f6f6f6;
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
</style>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="modal_pemeliharaan">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-body ffRoboto fs14 fcgrey">
				<div class="row m-0">
					<div class="col-lg-12 m-0 p-0">
						<div class="card mb-0" style="overflow:auto;">
							<div class="card-body px-2 pb-0 pt-2">
								<div class="row">
									<div class="col-sm-12 mb-0">
										<table class="table table-sm m-0">
											<tr class="fw800">
												<td class="tvalign tborder">Nama</td>
												<td class="tvalign tborder">NIP</td>
												<td class="tvalign tborder">Jabatan</td>
												<td class="tvalign tborder">Referensi Peminjaman</td>
												<td class="tvalign tborder" align="center">Metode Perbaikan</td>
											</tr>
											<tr>
												<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$result[0]->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$result[0]->pegawai_nama?></b></td>
												<td class="tvalign"><?=$result[0]->pegawai_nip?></td>
												<td class="tvalign"><?=$result[0]->pegawai_jabatan?></td>
												<td class="tvalign" align="center"><?=$ref_peminjaman?></td>
												<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
											</tr>
										</table>
									</div>
									<div class="col-sm-12">
										<table class="table table-sm table-bordered m-0">
											<tr class="fcprimary fw800" style="background: aliceblue;">
												<td class="tvalign" colspan="11" align="center">Daftar Unit Yang Diajukan Pemeliharaan</td>
											</tr>
											<tr>
												<th class="tvalign">Kode</th>
												<th class="tvalign">NUP</th>
												<th class="tvalign">Nama Unit</th>
												<th class="tvalign">Merek</th>
												<th class="tvalign">Tahun Perolehan</th>
												<th class="tvalign">Tanggal Pengajuan</th>
												<th class="tvalign">Tanggal Rencana Penyerahan</th>
												<th class="tvalign">Perkiraan Biaya</th>
											</tr>
											<?php
											foreach ($result as $row) 
											{
												$aset          = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
												$aset_image    = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
												?>
												<tr>
													<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
													<td width="2%" class="tvalign"><?=$aset->nup?></td>
													<td width="15%" class="tvalign"><?=$aset->nama_barang?></td>
													<td width="15%" class="tvalign"><?=$aset->merk?></td>
													<td width="5%" class="tvalign" align="center"><?=date('Y', strtotime($aset->tanggal_perolehan))?></td>
													<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_pengajuan)?></td>
													<td width="10%" class="tvalign" align="center"><?php if ($row->tanggal_penyerahan == '') { echo '-'; } else { echo tanggal($row->tanggal_penyerahan); } ?></td>
													<td width="10%" class="tvalign" align="center"><?php if ($row->perkiraan_biaya == '') { echo '-'; } else { echo $row->perkiraan_biaya; } ?></td>
												</tr>
												<?php
											}
											?>
										</table>
									</div>
									<div class="col-sm-12">
										<div class="form-group row mb-0">
											<div class="col-sm-12">
												<div class="row mb-0">
													<div class="col-sm-6">
														<div class="my-2 p-2" style="background: #f6f6f6;">
															<label>Keterangan : </label>
															<?php if ($result[0]->keterangan == '') {echo "-"; } else { echo $result[0]->keterangan; }?>
														</div>
														<div class="my-2 p-2" style="background: #f6f6f6;">
															<label>Bukti / Foto Pendukung : </label>
															<?php
															if ($bukti) {
																echo '<ol class="pl-3 mb-0">';
																foreach ($bukti as $row_bukti) {
																	?>
																	<li>
																		<a class="fs14" href="<?=base_url().'uploads/lampiran/ebmn/'.$row_bukti->file_pendukung?>" target="_blank">
																			<?=$row_bukti->file_pendukung?>
																		</a>
																	</li>
																	<?php
																}
																echo '</ol>';
															} else {
																echo '<br><span class="badge badge-warning fs12">Tidak ada bukti pendukung</span>';
															}
															?>
														</div>
													</div>
													<div class="col-sm-6 pt-2">
														<?php
														if ($result[0]->pengajuan_status == 4 || $result[0]->pengajuan_status == 8) {
															?>
															<span class="fw800 fs14"><i class="fas fa-calendar fcgreen mr-1 fs12"></i> Tanggal Pengambilan</span>
															<div class="my-2 p-2" style="background: #f6f6f6;">
																<input type="text" name="tanggal_pengambilan" class="form-control form-control-sm tanggal_pengambilan" value="<?=date('Y-m-d')?>" placeholder="Tanggal Pengambilan" readonly>
															</div>
															<span class="fw800 fs14"><i class="fas fa-upload fcgreen mr-1 fs12"></i> Bukti / File Pendukung</span>
															<div class="my-2 p-2" style="background: #f6f6f6;">
																<input name="files[]" data-show-upload="false" class="file" type="file" accept="image/png, image/jpeg, application/pdf" multiple data-show-preview="false" required>
															</div>
															<?php
														}
														?>
														<span class="fw800 fs14"><i class="fas fa-book fcgreen mr-1 fs12"></i> Catatan Tambahan</span>
														<div class="my-2 p-2" style="background: #f6f6f6;">
															<?php
															if ($result[0]->pengajuan_status == 2) {
																?>
																<label>Perkiraan Biaya : </label>
																<input type="text" class="form-control form-control-sm mb-2" name="perkiraan_biaya" value="<?=$result[0]->perkiraan_biaya?>" placeholder="Perkiraan biaya"/>
																<?php
															}
															?>
															<textarea class="form-control form-control-sm" name="keterangan_tambahan" placeholder="Masukan jika ada catatan tambahan"><?=$result[0]->keterangan_tambahan?></textarea>
														</div>
														<span class="fw800 fs14"><i class="fas fa-history fcgreen mr-1 fs12"></i> Histori Pengajuan</span>
														<div class="card shadow-none p-0 mt-1" style="max-height: 400px;overflow: auto;">
															<div class="container fs14 pd0">
																<?php
																if ($histori)
																{
																	?>
																	<div class="timeline">
																		<?php
																		foreach ($histori as $row_histori)
																		{
																			$exNama     = explode(' ', $row_histori->created_nama);
																			$nama_awal  = $exNama[0];
																			$nama_akhir = substr($exNama[1], 0, 1).''.substr($exNama[2], 0, 1).''.substr($exNama[3], 0, 1);
																			?>
																			<div class="entry">
																				<div class="title mt-2">
																					<h3 class="fcorange fw200"><i class="fa fa-clock mr-1"></i><?=tanggal($row_histori->created_on) ?> - <?=date('H:i', strtotime($row_histori->created_on))?></h3>
																					<p class="fcgreen" title="<?=$row_histori->created_nama?>"><i class="ion-android-contact mr-1"></i><?=$nama_awal.' '.$nama_akhir?></p>
																				</div>
																				<div class="body mt-2">
																					<p class="fcgrey" style="font-weight:200;"><?=$row_histori->keterangan?> <?php if($row_histori->catatan != '') { echo '<span class="fcorange">('.$row_histori->catatan.')</span>'; } ?></p>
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
																	<center>
																		<h6 class="fs14 fw800 m-0" style="background: #f6f6f6;padding: .75rem;"><i class="fa fa-info-circle"></i> Histori pengajuan belum tersedia</h6>
																	</center>
																	<?php
																}
																?>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-sm-12 text-center">
												<input type="hidden" name="pemeliharaan_id" value="<?=$result[0]->id?>">
												<input type="hidden" name="kode_pengajuan" value="<?=$result[0]->kode_pengajuan?>">
												<?php
												if ($result[0]->pengajuan_status == 1) {
													?>
													<button onclick="return confirm('Apakah anda yakin akan menolak pengajuan tersebut?');" class="btn btn-danger btn-sm mb-2 fw800" type="submit" value="tolak" name="tolak">Tolak & Kembalikan</button>
													<button onclick="return confirm('Apakah anda yakin akan memproses pengajuan tersebut?');" class="btn btn-primary btn-sm mb-2 fw800" type="submit" value="pengecekan" name="pengecekan">Proses Pengecekan</button>
													<?php
												} else if ($result[0]->pengajuan_status == 2) {
													?>
													<button onclick="return confirm('Apakah anda yakin akan menolak pengajuan tersebut?');" class="btn btn-danger btn-sm mb-2 fw800" type="submit" value="tolak" name="tolak">Tolak & Kembalikan</button>
													<button onclick="return confirm('Apakah anda yakin pengajuan akan diperbaiki oleh bagian Rumah Tangga?');" class="btn btn-primary btn-sm mb-2 fw800" type="submit" value="perbaiki" name="perbaiki">Perbaiki Oleh Bagian RT</button>
													<button onclick="return confirm('Apakah anda yakin pengajuan akan diajukan ke PPK?');" class="btn btn-warning btn-sm mb-2 fw800" type="submit" value="ajukan_ppk" name="ajukan_ppk">Ajukan Ke PPK</button>
													<?php
												} else if ($result[0]->pengajuan_status == 4 || $result[0]->pengajuan_status == 8) {
													?>
													<button onclick="return confirm('Apakah anda yakin pengajuan sudah selesai diperbaiki?');" class="btn btn-success btn-sm mb-2 fw800" type="submit" value="selesai" name="selesai">Proses Selesai</button>
													<?php
												} else if ($result[0]->pengajuan_status == 5) {
													?>
													<button onclick="return confirm('Apakah anda yakin akan menolak pengajuan tersebut?');" class="btn btn-danger btn-sm mb-2 fw800" type="submit" value="tolak_ppk" name="tolak_ppk">Tolak & Kembalikan</button>
													<button onclick="return confirm('Apakah anda yakin pengajuan akan disetujui?');" class="btn btn-success btn-sm mb-2 fw800" type="submit" value="setujui" name="setujui">Setujui</button>
													<?php
												} else if ($result[0]->pengajuan_status == 7) {
													?>
													<button onclick="return confirm('Apakah anda yakin pengajuan akan diperbaiki ke vendor?');" class="btn btn-info btn-sm mb-2 fw800" type="submit" value="perbaiki_vendor" name="perbaiki_vendor">Proses Perbaikan Ke Vendor</button>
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
<?php echo form_close() ?>
<script type="text/javascript">
	$(document).ready(function(){
		$('#modal_pemeliharaan').modal('show');	

		$('#modal_pemeliharaan').scroll(function() {
			$('.tanggal_pengambilan').datepicker('place');
		});

		$('.tanggal_pengambilan').datepicker({
			format: 'yyyy-mm-dd',
			autoclose: true
		});

		$('#mengetahui_pegawai_id').on('change', function() {
			var auditor_id = $(this).val();
			$.ajax({
				type: 'post',
				url: '<?php echo site_url('/audit/manajemen/get_data_pegawai') ?>',
				data: {auditor_id: auditor_id},
				dataType: 'json',
				success: function (dt) {
					if (dt.status == 'success') {
						$('#mengetahui_pegawai_jabatan').val(dt.result['jabatan'])
					} else {
						$('#mengetahui_pegawai_jabatan').val('')
					}
				}
			});
		});
	});
</script>