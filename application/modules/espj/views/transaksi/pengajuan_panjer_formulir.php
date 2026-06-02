
<style type="text/css">
	.fcorange {
		color: #f96d01;
	}
	.bgorange {
		background: #f96d01;
	}
	.fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
	.fcdarkblue {
		color: darkblue;
	}
	.box-border {
		position: initial !important;
		border: 1px solid #cccccc;
		box-shadow: rgb(3 18 26 / 20%) 0px 1px 2px;
		margin-bottom: 15px;
		border-radius: 6px !important;
	}
	.content-list::-webkit-scrollbar {
		display: none;
	}
	.ribbon {
		background: #3949ab;
		color: white;
		font-weight: 800;
		font-size: 12px;
		padding: 3px 10px;
		border-radius: 6px 0px 0px 0px;
		margin-left: -8px;
		display: inherit;
	}
	.ribbon-second {
		color: white;
		font-weight: 800;
		font-size: 12px;
		padding: 3px 10px;
		border-radius: 0px 0px 0px 0px;
		margin-left: -4px;
		display: inherit;
	}
	.ribbon-third {
		color: #28a745;
		background: #ececec;
		font-size: 12px;
		padding: 3px 10px;
		border-radius: 0px 0px 10px 0px;
		margin-left: -5px;
		display: inherit;
	}
	.ribbon-right {
		float: right;
		color: #3949ab;
		padding: 3px 10px;
		border-radius: 0px 0px 0px 10px;
		margin-right: -13px;
		display: inherit;
		font-size: 12px;
		background: aliceblue;
	}
	.ribbon-bottom {
		width: fit-content;
		padding: 2px 10px;
		background: #fff3e4;
		margin-left: -7px;
		border: 1px dashed red;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.card-header-title {
		position: absolute;
		bottom: 8px;
	}
	.img-circle-sm {
		width: 30px;height: 30px;border-radius: 10px;
	}
	.tvalign {
		vertical-align: middle;
	}
	.alert-warning {
		-webkit-animation: warning 1000ms infinite;
		-moz-animation: warning 1000ms infinite;
		-o-animation: warning 1000ms infinite;
		animation: warning 1000ms infinite;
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
	.card-primary.card-outline-tabs>.card-header a.active {
		color: #212529;
		border-top: 3px solid #212529;
		font-weight: 800;
	}
	@-webkit-keyframes warning {
		0% { background-color: #f27c21; -webkit-box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; -webkit-box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; -webkit-box-shadow: 0 0 3px #f27c21; }
	}

	@-moz-keyframes warning {
		0% { background-color: #f27c21; -moz-box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; -moz-box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; -moz-box-shadow: 0 0 3px #f27c21; }
	}

	@-o-keyframes warning {
		0% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
	}

	@keyframes warning {
		0% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
		50% { background-color: #f96d01; box-shadow: 0 0 20px #f96d01; }
		100% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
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
	.datepicker-dropdown {
		margin-top: 58px;
	}
	.dnone {
		display: none;
	}
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-info-circle mr-1"></i> Silahkan masukan salah satu kegiatan terlebih dahulu.</h3>
					</div>
					<div class="card-body fs14 content-list">
						<div class="form-group row mb-0">
							<label class="col-sm-2">Nomor Surat Tugas</label>
							<div class="col-sm-8">
								<input type="text" id="nomor" name="nomor" class="form-control form-control-sm" value="<?=$nomor?>" placeholder="Masukan nomor surat tugas dengan lengkap">
							</div>
							<div class="col-sm-2">
								<button type="submit" value="cari" name="cari" class="btn btn-sm btn-default btn-block">Cari</button>
							</div>
						</div>
					</div>
				</div>
				<?php
				if ($error == true)
				{
					?>
					<div class="fs14 alert-warning p-2 fcwhite">
						<b>
							<h5><i class="fa fa-warning"></i> Pesan Kesalahan</h5>
							<ul>
								<li>Pastikan nomor surat tugas sudah sesuai & valid</li>
								<li>Pastikan daftar pelaksana sudah masuk kedalam surat tugas</li>
							</ul>
						</b>
					</div>
					<?php
				}
				?>
				<?php echo form_close() ?>

				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
				<?php
				if ($detail)
				{
					?>
					<div class="card">
						<div class="card-header">
							<h3 class="card-title fs14"><i class="fa fa-list mr-1"></i> Harap isi data di bawah ini dengan benar.</h3>
						</div>
						<div class="card-body fs14 content-list">
							<div class="form-group row mb-3">
								<label class="col-sm-2">Tahun Anggaran</label>
								<div class="col-sm-2">
									<?= form_dropdown('tahun_anggaran', $list_tahun_anggaran, set_value('tahun_anggaran', isset($default['tahun_anggaran']) ? $default['tahun_anggaran'] : $detail->tahun), '', "id='tahun_anggaran' class='form-control form-control-sm' style='width: 100%;' required") ?>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label class="col-sm-2">Uraian Keperluan</label>
								<div class="col-sm-10">
									<textarea type="text" class="form-control form-control-sm" name="uraian" placeholder="Uraian SPJ" rows="5" <?php if ($spj) { echo "readonly"; }?>><?=$detail->judul?></textarea>
								</div>
							</div>
							<div class="form-group row mb-3">
								<div class="col-sm-12">
									<div class="card shadow-none card-widget collapsed-card mb-0" style="box-shadow: none;">
										<div class="card-header px-0 pr-0 pt-1 pb-1">
											<div class="row">
												<div class="col-sm-2"><h3 class="card-title fs14 fw800">Pelaksana Tugas</h3></div>
												<div class="col-sm-6"><button type="button" class="btn btn-sm btn-tool width-available mt-0" data-card-widget="collapse" style="border: 1px dashed #ccc;">Klik disini untuk melihat pelaksana (<?=COUNT($detail_pelaksana)?> Orang Terverifikasi)</button></div>
												<div class="col-sm-4">
													<?= form_dropdown('pelaksana_tugas', $list_pelaksana, set_value('pelaksana_tugas', isset($default['pelaksana_tugas']) ? $default['pelaksana_tugas'] : $spj_pelaksana->internal_auditor_id), '', "id='internal_auditor' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
												</div>
											</div>
										</div>
										<div class="card-body pd0">
											<div class="table-responsive" id="form-peserta">
												<table class="table table-sm table-bordered table-hover mt-2 mb-0" width="100%">
													<tbody>
														<?php
														$no = 1;
														if ($detail_pelaksana)
														{
															?>
															<tr style="background: aliceblue;">
																<td align="center"colspan="6" class="fw800"><i class="fa fa-check-circle fcgreen"></i> DAFTAR PELAKSANA</td>
															</tr>
															<?php
															foreach ($detail_pelaksana as $row)
															{
																?>
																<tr>
																	<td class="countrow" align="center" width="1%"><?=$no++?>.</td>
																	<td align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
																	<td><input name="internal_auditor_id[]" class="form-control binput1" type="hidden" value="<?=$row->id?>"/><?=$row->eksternal_nama?></td>
																	<td><?=$row->eksternal_jabatan?></td>
																	<td><?php if (trim($row->eksternal_panggol) != '') { echo $row->eksternal_panggol; } else { echo "-"; }?></td>
																	<td width="1%"><a class="btn btn-sm action-delete" href="#"><i class="fas fa-trash-alt fcred" title="Hapus Pelaksana"></i></a></td>
																</tr>
																<?php
															}
														}
														?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label class="col-sm-2">PIC Uang Muka</label>
								<div class="col-sm-4">
									<?= form_dropdown('pic_id', $list_pic, set_value('pic_id', isset($default['pic_id']) ? $default['pic_id'] : $pic_id), '', "id='pic_id' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label class="col-sm-2 col-form-label">Tanggal Pelaksanaan</label>
								<div class="col-sm-5">
									<div class="input-group date" id="tanggal_penugasan" data-target-input="nearest">
										<input type="text" value="<?=$list_tanggal?>" name="tanggal_penugasan" class="form-control form-control-sm datepicker-input tanggal_penugasan" data-target="#tanggal_penugasan" placeholder="Tanggal Penugasan" required/>
										<div class="input-group-append" data-target="#tanggal_penugasan" data-toggle="datepicker">
											<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<script type="text/javascript">
								$(document).ready(function() {
									var data = ['<?=$list_tanggal?>'];
									var start_date = '<?=$start_date?>';
									var end_date = '<?=$end_date?>';
									$('#tanggal_penugasan').datepicker({
										format: "yyyy-mm-dd",
										multidate: true,
										todayHighlight: true,
										startDate : start_date,
										endDate   : end_date
									}).on('changeDate', function(e) {
										var jumlah_hari = e.dates.length;
									});
									$('#tanggal_penugasan').datepicker('setDates', data);
								});
							</script>
							<div class="form-group row mb-3">
								<label class="col-sm-2">Lokasi Tujuan</label>
								<div class="col-sm-3">
									<?= form_dropdown('internal_lokasi_id', $list_lokasi, set_value('internal_lokasi_id', isset($default['internal_lokasi_id']) ? $default['internal_lokasi_id'] : $internal_lokasi_id), '', "id='internal_lokasi_id' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
								</div>
							</div>
							<div class="form-group row mb-1">
								<label class="col-sm-12">Rincian Biaya Sesuai SBM</label>
								<div class="col-sm-12">
									<h6 class="header-bluesky fs14">A. BIAYA TRANSPORTASI <span class="action-add-transportasi float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
								</div>
								<div class="col-sm-12 mt-2" style="overflow:auto;">
									<div id="form-transportasi">
										<table class="table table-sm table-bordered m-0 mb-3" width="100%">
											<tr>
												<td align="center" width="1%">No</td>
												<td align="center" width="20%">Jenis Transportasi</td>
												<td align="center" width="5%">Pax</td>
												<td align="center" width="5%">Paket</td>
												<td align="center" width="15%">Biaya</td>
												<td align="center" width="15%">Jumlah</td>
												<td align="center" width="30%">Keterangan</td>
												<td width="1%">Aksi</td>
											</tr>
											<tfoot>
												<tr>
													<td colspan="5" align="center" class="tvalign">Total</td>
													<td><input type="text" class="form-control form-control-sm total" id="total-transportasi" value="<?=$subtotal_transportasi?>" alt="integer" readonly></td>
													<td colspan="2">&nbsp;</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
								<div class="col-sm-12">
									<h6 class="header-bluesky fs14">B. UANG HARIAN <span class="action-add-harian float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
								</div>
								<div class="col-sm-12 mt-2" style="overflow:auto;">
									<div id="form-harian">
										<table class="table table-sm table-bordered m-0 mb-3" width="100%">
											<tr>
												<td align="center" width="1%">No</td>
												<td align="center" width="20%">Kategori</td>
												<td align="center" width="5%">Pax</td>
												<td align="center" width="5%">Hari</td>
												<td align="center" width="15%">Biaya</td>
												<td align="center" width="15%">Jumlah</td>
												<td align="center" width="30%">Keterangan</td>
												<td width="1%">Aksi</td>
											</tr>
											<tfoot>
												<tr>
													<td colspan="5" align="center" class="tvalign">Total</td>
													<td><input type="text" class="form-control form-control-sm total" id="total-harian" value="<?=$subtotal_harian?>" alt="integer" readonly></td>
													<td colspan="2">&nbsp;</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
								<div class="col-sm-12">
									<h6 class="header-bluesky fs14">C. PENGINAPAN <span class="action-add-penginapan float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
								</div>
								<div class="col-sm-12 mt-2" style="overflow:auto;">
									<div id="form-penginapan">
										<table class="table table-sm table-bordered m-0 mb-3" width="100%">
											<tr>
												<td align="center" width="1%">No</td>
												<td align="center" width="20%">Kategori</td>
												<td align="center" width="5%">Pax</td>
												<td align="center" width="5%">Malam</td>
												<td align="center" width="15%">Biaya</td>
												<td align="center" width="15%">Jumlah</td>
												<td align="center" width="30%">Keterangan</td>
												<td width="1%">Aksi</td>
											</tr>
											<tfoot>
												<tr>
													<td colspan="5" align="center" class="tvalign">Total</td>
													<td><input type="text" class="form-control form-control-sm total" id="total-penginapan" value="<?=$subtotal_penginapan?>" alt="integer" readonly></td>
													<td colspan="2">&nbsp;</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
								<div class="col-sm-12">
									<h6 class="header-bluesky fs14">D. BIAYA LAIN LAIN <span class="action-add-lain float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
								</div>
								<div class="col-sm-12 mt-2" style="overflow:auto;">
									<div id="form-lain">
										<table class="table table-sm table-bordered m-0 mb-3" width="100%">
											<tr>
												<td align="center" width="1%">No</td>
												<td align="center" width="20%">Kategori</td>
												<td align="center" width="5%">Pax</td>
												<td align="center" width="5%">Paket</td>
												<td align="center" width="15%">Biaya</td>
												<td align="center" width="15%">Jumlah</td>
												<td align="center" width="30%">Keterangan</td>
												<td width="1%">Aksi</td>
											</tr>
											<tfoot>
												<tr>
													<td colspan="5" align="center" class="tvalign">Total</td>
													<td><input type="text" class="form-control form-control-sm total" id="total-lain" value="<?=$subtotal_lain?>" alt="integer" readonly></td>
													<td colspan="2">&nbsp;</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php
				}
				?>
			</div>
			<?php
			if ($detail)
			{
				?>
				<div class="col-sm-3">
					<div class="row">
						<div class="col-12">
							<span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
							<div class="card p-2 mt-1" style="border: 1px dashed green;background: aliceblue;">
								<span class="fcgreen fs20" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b id="grandtotal" class="float-right"><?=rupiah($subtotal_transportasi + $subtotal_harian + $subtotal_penginapan + $subtotal_representasi)?></b></span>
							</div>
						</div>
						<div class="col-12">
							<input type="hidden" name="internal_id" value="<?=$internal_id?>">
							<input type="hidden" name="spj_non_id" value="0">
							<input type="hidden" name="kategori" value="1">
							<input type="hidden" name="jenis_belanja" value="Perjadin">
							<input type="hidden" name="jenis_belanja_id" value="0">
							<input type="hidden" name="jenis_belanja_sub_id" value="0">
							<input type="hidden" name="jenis_belanja_sub_detail_id" value="0">
							<input type="hidden" name="ppk_id" value="63">
							<input type="hidden" name="instansi" value="Inspektorat Jenderal Kem. Transmigrasi">
							<input type="hidden" value="<?=$start_date?>" name="start_date" class="form-control form-control-sm datetimepicker-input start_date" data-target="#start_date" />
							<input type="hidden" value="<?=$end_date?>" name="end_date" class="form-control form-control-sm datetimepicker-input end_date" data-target="#end_date" />
							<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-secondary alert-warning fw800 mb-3" type="submit" value="simpan" name="simpan" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Simpan & Lanjut Review</button>
						</div>
						<?php
						if ($detail)
						{
							?>
							<div class="col-12">
								<span class="fw800 fs14"><i class="fa fa-dot-circle-o fcgreen mr-1"></i> Nomor Surat Tugas</span>
								<div class="card p-2 mt-1">
									<span class="fcgrey fs14"><a class="open-st fw800" style="cursor: pointer;color: green;"><?=$detail->nomor_st?></a></span>
								</div>
							</div>
							<div class="col-12">
								<span class="fw800 fs14"><i class="fa fa-building-o fcgreen mr-1"></i> Satuan Kerja</span>
								<div class="card p-2 mt-1">
									<span class="fcgrey fs14"><?=$detail->pelaksana?></span>
								</div>
							</div>
							<div class="col-12">
								<span class="fw800 fs14"><i class="fas fa-tags fcgreen mr-1 fs12"></i> Tipe Penugasan</span>
								<div class="card p-2 mt-1">
									<span class="fcgrey fs14"><?=$detail->tipe_pengawasan?> - <?=$detail->sub_tipe_pengawasan?></span>
								</div>
							</div>
							<div class="col-12">
								<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1"></i> Rincian Kegiatan</span>
								<div class="card width-available box-border mt-1">
									<div class="card-header pd0">
										<div class="row m-0">
											<div class="col-12">
												<button class="btn btn-link width-available pd0 fs14 content-list" type="button" style="text-align: left;">
													<div class="row mt-2">
														<div class="col-sm-12">
															<span class="fcgrey fw800">Tugas :</span>
															<span class="fcgrey"><?=$detail->tugas?></span>
														</div>
													</div>
												</button>
												<div class="row">
													<div class="col-sm-12 fs12">
														<div class="ribbon-bottom">
															<span>
																<i class="ion-android-pin fcred"></i>
																<?php
																if ($lokasi)
																{
																	foreach ($lokasi as $row_lokasi)
																	{
																		?>
																		<b class="fcdarkblue"><?=$row_lokasi->provinsi_nama.', '.$row_lokasi->kota_nama?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
																		<?php
																	}
																}
																else
																{
																	?>
																	<b class="fcdarkblue"><?=$detail->provinsi.', '.$detail->lokasi?></b>
																	<?php
																}
																?>
															</span>
														</div>
													</div>
												</div>
											</div>
										</div>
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
</section>
<?php echo form_close() ?>
<div id="activator"></div>
<script type="text/javascript">
	// MAPPING UANG HARIAN
	function get_mapping_harian(kabkota_id, spj_kategori_id, idDiv) {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/espj/admin/get_mapping_harian') ?>",
			dataType: "json",
			data: {
				kabkota_id: kabkota_id,
				spj_jenis_id: 'ALL',
				spj_kategori_id: spj_kategori_id,
				tahun: '<?=$detail->tahun?>'
			},
			success: function(dt) {
				console.log(kabkota_id, spj_kategori_id, dt);
				if (dt.status == 'success') {
					$("#biaya-harian-"+idDiv).val(toRp(dt.data['nominal'] * 1));
				} else {
					$("#biaya-harian-"+idDiv).val(0);
				}
				hitungHarian(idDiv);
			},
		});
	}

	function nomorCost(kategori) {
		$('#form-'+kategori+' table tr td.countrow-'+kategori).each(function(index) {
			var rowIndex = $(this).parent().index('#form-'+kategori+' table tr');
			$(this).html(rowIndex+'.');
		});
	}

	function deleteCost(kategori, trdel) {
		if ($('#form-'+kategori+' table tr').length > 1) {
			if (trdel.find('.brincian').val()) {
				var setuju = confirm('Anda Yakin Menghapus Data?');
				if (setuju == true) {
					trdel.closest("tr").remove();
					nomorCost(kategori);
					hitungTotalTransportasi();
					hitungTotalHarian();
					hitungTotalPenginapan();
					hitungTotalLain();
				}
			} else {
				trdel.closest("tr").remove();
				nomorCost(kategori);
				hitungTotalTransportasi();
				hitungTotalHarian();
				hitungTotalPenginapan();
				hitungTotalLain();
			}
		}
	}

	function toRp(angka) {
		var rev     = parseInt(angka, 10).toString().split('').reverse().join('');
		var rev2    = '';
		for(var i = 0; i < rev.length; i++){
			rev2  += rev[i];
			if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
				rev2 += '.';
			}
		}
		return rev2.split('').reverse().join('');
	}

	// TRANSPORTASI
	function hitungTransportasi(id) {
		var pax_transportasi    = $("#pax-transportasi-"+id).val().replace(/\./g, "") * 1;
		var hari_transportasi   = $("#hari-transportasi-"+id).val().replace(/\./g, "") * 1;
		var biaya_transportasi  = $("#biaya-transportasi-"+id).val().replace(/\./g, "") * 1;
		var jumlah_transportasi = $("#jumlah-transportasi-"+id).val(toRp(pax_transportasi * (hari_transportasi * biaya_transportasi)));
		hitungTotalTransportasi();
	}

	function hitungTotalTransportasi() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-transportasi');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
		}
		document.getElementById('total-transportasi').value=toRp(total);
		hitungTotalALL();
	}

	// UANG HARIAN
	function hitungHarian(id) {
		var pax_harian    = $("#pax-harian-"+id).val().replace(/\./g, "") * 1;
		var hari_harian   = $("#hari-harian-"+id).val().replace(/\./g, "") * 1;
		var biaya_harian  = $("#biaya-harian-"+id).val().replace(/\./g, "") * 1;
		var jumlah_harian = $("#jumlah-harian-"+id).val(toRp(pax_harian * (hari_harian * biaya_harian)));
		hitungTotalHarian();
	}

	function hitungTotalHarian() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-harian');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
		}
		document.getElementById('total-harian').value=toRp(total);
		hitungTotalALL();
	}

	// PENGINAPAN
	function hitungPenginapan(id) {
		var pax_penginapan    = $("#pax-penginapan-"+id).val().replace(/\./g, "") * 1;
		var hari_penginapan   = $("#hari-penginapan-"+id).val().replace(/\./g, "") * 1;
		var biaya_penginapan  = $("#biaya-penginapan-"+id).val().replace(/\./g, "") * 1;
		var jumlah_penginapan = $("#jumlah-penginapan-"+id).val(toRp(pax_penginapan * (hari_penginapan * biaya_penginapan)));
		hitungTotalPenginapan();
	}

	function hitungTotalPenginapan() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-penginapan');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
		}
		document.getElementById('total-penginapan').value=toRp(total);
		hitungTotalALL();
	}

	// BIAYA LAIN LAIN
	function hitungLain(id) {
		var pax_lain    = $("#pax-lain-"+id).val().replace(/\./g, "") * 1;
		var hari_lain   = $("#hari-lain-"+id).val().replace(/\./g, "") * 1;
		var biaya_lain  = $("#biaya-lain-"+id).val().replace(/\./g, "") * 1;
		var jumlah_lain = $("#jumlah-lain-"+id).val(toRp(pax_lain * (hari_lain * biaya_lain)));
		hitungTotalLain();
	}

	function hitungTotalLain() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-lain');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
		}
		document.getElementById('total-lain').value=toRp(total);
		hitungTotalALL();
	}

	// PERHITUNGAN KESELURUHAN PENGAJUAN
	function hitungTotalALL() {
		var grandtotal = 0;
		var totid_ele = document.getElementsByClassName('total');
		for (var i = 0; i < totid_ele.length; ++i) {
			if (!isNaN(parseInt(totid_ele[i].value.replace(/\./g, "") * 1)) )
				grandtotal += parseInt(totid_ele[i].value.replace(/\./g, "") * 1);
		}
		$("#grandtotal").html(toRp(grandtotal));
	}

	$(document).ready(function () {
		$('input[type="text"]').setMask();

		// OPEN ST
		$('.open-st').on('click', function() {
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($internal_id)?>',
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

		// TRANSPORTASI
		$('.action-add-transportasi').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-transportasi table').append("<tr><td class='countrow-transportasi' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_transport[]', $list_jenis_transport, '', '', "class='form-control form-control-sm metode-transportasi' style='width:100%;' required")) ?><input name='sbm_kategori_id[]' type='hidden' value='1'/><input name='spj_kategori_id[]' type='hidden' value='0'/><input name='jenis_biaya[]' type='hidden' value='0'/><input name='rincian[]' class='brincian' id='rincian-transportasi-"+bcount+"' type='hidden' value=''/></td><td><input type='text' alt='integer' name='jumlah_pax[]' id='pax-transportasi-"+bcount+"' value='1' class='form-control form-control-sm pax-transportasi' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='jumlah_hari[]' id='hari-transportasi-"+bcount+"' value='1' class='form-control form-control-sm hari-transportasi' placeholder='Paket' required/></td><td><input type='text' alt='integer' name='nominal[]' id='biaya-transportasi-"+bcount+"' value='' class='form-control form-control-sm biaya-transportasi' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='total[]' id='jumlah-transportasi-"+bcount+"' value='' class='form-control form-control-sm jumlah-transportasi' placeholder='Jumlah' readonly required/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('keterangan[]', $list_keterangan, '', '', "class='form-control form-control-sm' style='width:100%;' required")) ?></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-transportasi' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-transportasi table tbody tr:last').find('.metode-transportasi').attr('id', 'metode-transportasi-' + bcount);
			$('#metode-transportasi-'+bcount).on('change', function() {
				var metode_transportasi = $("#metode-transportasi-"+bcount+" option:selected").text();
				$("#rincian-transportasi-"+bcount).val(metode_transportasi);
			});
			$('input[type="text"]').setMask();
			nomorCost('transportasi');
		});

		$("#form-transportasi").delegate("a.action-delete-transportasi", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('transportasi', trdel);
		});

		$('body').on('keyup', '.pax-transportasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungTransportasi(id);
		});

		$('body').on('keyup', '.hari-transportasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungTransportasi(id);
		});

		$('body').on('keyup', '.biaya-transportasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungTransportasi(id);
		});

		// UANG HARIAN
		$('.action-add-harian').bind('click', function(e) {
			e.preventDefault();
			var bcount2 = Math.floor(Math.random() * 500) + 1;
			$('#form-harian table').append("<tr><td class='countrow-harian' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('spj_kategori_id[]', $list_spj_kategori, '', '', "class='form-control form-control-sm metode-harian' style='width:100%;' required")) ?><input name='sbm_kategori_id[]' type='hidden' value='2'/><input name='jenis_transport[]' type='hidden' value='0'/><input name='jenis_biaya[]' type='hidden' value='0'/><input name='rincian[]' class='brincian' id='rincian-harian-"+bcount2+"' type='hidden' value=''/></td><td><input type='text' alt='integer' name='jumlah_pax[]' id='pax-harian-"+bcount2+"' value='1' class='form-control form-control-sm pax-harian' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='jumlah_hari[]' id='hari-harian-"+bcount2+"' value='<?=$jumlah_hari?>' class='form-control form-control-sm hari-harian' placeholder='Paket' required/></td><td><input type='text' alt='integer' name='nominal[]' id='biaya-harian-"+bcount2+"' value='' class='form-control form-control-sm biaya-harian' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='total[]' id='jumlah-harian-"+bcount2+"' value='' class='form-control form-control-sm jumlah-harian' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' id='keterangan-harian-"+bcount2+"' value='' class='form-control form-control-sm' placeholder='Keterangan'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-harian' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-harian table tbody tr:last').find('.metode-harian').attr('id', 'metode-harian-' + bcount2);
			$('#metode-harian-'+bcount2).on('change', function() {
				var metode_harian = $("#metode-harian-"+bcount2+" option:selected").text();
				$("#rincian-harian-"+bcount2).val(metode_harian);

				var spj_kategori_id = $(this).val();
				var kabkota_id      = $("#internal_lokasi_id").val();
				get_mapping_harian(kabkota_id, spj_kategori_id, bcount2);
			});
			$('input[type="text"]').setMask();
			nomorCost('harian');
		});

		$("#form-harian").delegate("a.action-delete-harian", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('harian', trdel);
		});

		$('body').on('keyup', '.pax-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		$('body').on('keyup', '.hari-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		$('body').on('keyup', '.biaya-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		// PENGINAPAN
		$('.action-add-penginapan').bind('click', function(e) {
			e.preventDefault();
			var bcount3 = Math.floor(Math.random() * 500) + 1;
			$('#form-penginapan table').append("<tr><td class='countrow-penginapan' align='center' width='1%'>#</td><td><input name='rincian[]' class='form-control form-control-sm brincian' type='text' value='Biaya Penginapan' readonly/><input name='spj_kategori_id[]' type='hidden' value='0'/><input name='sbm_kategori_id[]' type='hidden' value='3'/><input name='jenis_transport[]' type='hidden' value='0'/><input name='jenis_biaya[]' type='hidden' value='0'/></td><td><input type='text' alt='integer' name='jumlah_pax[]' id='pax-penginapan-"+bcount3+"' value='1' class='form-control form-control-sm pax-penginapan' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='jumlah_hari[]' id='hari-penginapan-"+bcount3+"' value='<?php if ($jumlah_hari > 1) { echo $jumlah_hari - 1; } else { echo '1'; } ?>' class='form-control form-control-sm hari-penginapan' placeholder='Paket' required/></td><td><input type='text' alt='integer' name='nominal[]' id='biaya-penginapan-"+bcount3+"' value='' class='form-control form-control-sm biaya-penginapan' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='total[]' id='jumlah-penginapan-"+bcount3+"' value='' class='form-control form-control-sm jumlah-penginapan' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' id='keterangan-penginapan-"+bcount3+"' value='' class='form-control form-control-sm' placeholder='Keterangan'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-penginapan' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('input[type="text"]').setMask();
			nomorCost('penginapan');
		});

		$("#form-penginapan").delegate("a.action-delete-penginapan", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('penginapan', trdel);
		});

		$('body').on('keyup', '.pax-penginapan', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungPenginapan(id);
		});

		$('body').on('keyup', '.hari-penginapan', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungPenginapan(id);
		});

		$('body').on('keyup', '.biaya-penginapan', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungPenginapan(id);
		});

		// BIAYA LAIN LAIN
		$('.action-add-lain').bind('click', function(e) {
			e.preventDefault();
			var bcount4 = Math.floor(Math.random() * 500) + 1;
			$('#form-lain table').append("<tr><td class='countrow-lain' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_biaya[]', $list_jenis_biaya, '', '', "class='form-control form-control-sm metode-lain' style='width:100%;' required")) ?><input name='sbm_kategori_id[]' type='hidden' value='7'/><input name='spj_kategori_id[]' type='hidden' value='0'/><input name='jenis_transport[]' type='hidden' value='0'/><input name='rincian[]' class='brincian' id='rincian-lain-"+bcount4+"' type='hidden' value=''/></td><td><input type='text' alt='integer' name='jumlah_pax[]' id='pax-lain-"+bcount4+"' value='1' class='form-control form-control-sm pax-lain' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='jumlah_hari[]' id='hari-lain-"+bcount4+"' value='1' class='form-control form-control-sm hari-lain' placeholder='Paket' required/></td><td><input type='text' alt='integer' name='nominal[]' id='biaya-lain-"+bcount4+"' value='' class='form-control form-control-sm biaya-lain' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='total[]' id='jumlah-lain-"+bcount4+"' value='' class='form-control form-control-sm jumlah-lain' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' id='keterangan-lain-"+bcount4+"' value='' class='form-control form-control-sm' placeholder='Keterangan'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-lain' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-lain table tbody tr:last').find('.metode-lain').attr('id', 'metode-lain-' + bcount4);
			$('#metode-lain-'+bcount4).on('change', function() {
				var metode_lain = $("#metode-lain-"+bcount4+" option:selected").text();
				$("#rincian-lain-"+bcount4).val(metode_lain);
			});
			$('input[type="text"]').setMask();
			nomorCost('lain');
		});

		$("#form-lain").delegate("a.action-delete-lain", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('lain', trdel);
		});

		$('body').on('keyup', '.pax-lain', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungLain(id);
		});

		$('body').on('keyup', '.hari-lain', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungLain(id);
		});

		$('body').on('keyup', '.biaya-lain', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungLain(id);
		});
	});
</script>
