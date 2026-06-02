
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
		display:none;
	}
</style>
<?php
if ($spj_pelaksana->jenis_angkutan != null)
{
	$jenis_angkutan = $spj_pelaksana->jenis_angkutan;
}
else
{
	$jenis_angkutan = $detail_pelaksana[0]->jenis_angkutan;
}

if ($spj_pelaksana->internal_lokasi_id != null)
{
	$internal_lokasi_id = $spj_pelaksana->internal_lokasi_id;
}
else
{
	$internal_lokasi_id = $detail_pelaksana[0]->internal_lokasi_id;
}
?>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_board" '); ?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="card shadow-none box-border">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-info mr-1 fcred"></i> Harap isi data di bawah ini dengan benar.</h3>
					</div>
					<div class="card-body fs14 content-list">
						<div class="form-group row mb-3">
							<label class="col-sm-3">Tahun Anggaran</label>
							<div class="col-sm-2">
								<?php
								if ($spj)
								{
									?>
									<?= form_dropdown('tahun', $list_tahun_anggaran, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $spj->tahun_anggaran), '', "id='tahun' class='form-control form-control-sm' style='width: 100%;' required disabled") ?><input type="hidden" name="tahun_anggaran" value="<?=$spj->tahun_anggaran?>">
									<?php
								}
								else
								{
									?>
									<?= form_dropdown('tahun_anggaran', $list_tahun_anggaran, set_value('tahun_anggaran', isset($default['tahun_anggaran']) ? $default['tahun_anggaran'] : $detail->tahun), '', "id='tahun_anggaran' class='form-control form-control-sm' style='width: 100%;' required") ?>
									<?php
								}
								?>
							</div>
						</div>
						<div class="form-group row mb-3">
							<label class="col-sm-3">Uraian SPJ</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control form-control-sm" name="uraian" placeholder="Uraian SPJ" rows="5" <?php if ($spj) { echo "readonly"; }?>><?php if ($spj) { echo $spj->uraian; } else { echo $detail->judul; }?></textarea>
							</div>
						</div>
						<div class="form-group row mb-3">
							<div class="col-sm-12">
								<div class="card shadow-none card-widget collapsed-card mb-0" style="box-shadow: none;">
									<div class="card-header px-0 pr-0 pt-1 pb-1">
										<div class="row">
											<div class="col-sm-3"><h3 class="card-title fs14 fw800">Pelaksana Tugas</h3></div>
											<?php
											if ($metode == 'SINGLE-UPDATE')
											{
												?>
												<div class="col-sm-1" style="flex: 0;">
													<img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm">
												</div>
												<div class="col-sm-4">
													<input type="hidden" name="pelaksana_tugas" value="<?=$spj_pelaksana->internal_auditor_id?>"/>
													<?= form_dropdown('pelaksana_tugas_disable', $list_pelaksana, set_value('pelaksana_tugas_disable', isset($default['pelaksana_tugas_disable']) ? $default['pelaksana_tugas_disable'] : $spj_pelaksana->internal_auditor_id), '', "id='internal_auditor' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' disabled") ?>
												</div>
												<?php
											}
											else if ($metode == 'SINGLE-ADD')
											{
												?>
												<div class="col-sm-5"><button type="button" class="btn btn-sm btn-tool width-available mt-0" data-card-widget="collapse" style="border: 1px dashed #ccc;">Klik disini untuk melihat pelaksana (<?=COUNT($detail_pelaksana)?> Orang Terverifikasi)</button></div>
												<div class="col-sm-4">
													<?= form_dropdown('pelaksana_tugas', $list_pelaksana, set_value('pelaksana_tugas', isset($default['pelaksana_tugas']) ? $default['pelaksana_tugas'] : $pegawai_id), '', "id='internal_auditor' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
												</div>
												<?php
											}
											else if ($metode == 'MULTIPLE-UPDATE')
											{
												?>
												<div class="col-sm-4">
													<input type="hidden" name="pelaksana_tugas" value="ALL"/>
													<?= form_dropdown('pelaksana_tugas_disable', $list_pelaksana, set_value('pelaksana_tugas_disable', isset($default['pelaksana_tugas_disable']) ? $default['pelaksana_tugas_disable'] : 'ALL'), '', "id='internal_auditor' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' disabled") ?>
												</div>
												<?php
											}
											else
											{
												?>
												<div class="col-sm-5"><button type="button" class="btn btn-sm btn-tool width-available mt-0" data-card-widget="collapse" style="border: 1px dashed #ccc;">Klik disini untuk melihat pelaksana (<?=COUNT($detail_pelaksana)?> Orang Terverifikasi)</button></div>
												<div class="col-sm-4">
													<?= form_dropdown('pelaksana_tugas', $list_pelaksana, set_value('pelaksana_tugas', isset($default['pelaksana_tugas']) ? $default['pelaksana_tugas'] : $spj_pelaksana->internal_auditor_id), '', "id='internal_auditor' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
												</div>
												<?php
											}
											?>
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
															<td align="center"colspan="6" class="fw800"><i class="fa fa-check-circle fcgreen"></i> SUDAH VERIFIKASI SPD</td>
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
													<?php
													if ($detail_pelaksana_block)
													{
														?>
														<tr style="background: antiquewhite;">
															<td align="center"colspan="6" class="fw800"><i class="fa fa-times-circle fcred"></i> BELUM VERIFIKASI SPD</td>
														</tr>
														<?php
														foreach ($detail_pelaksana_block as $row)
														{
															?>
															<tr class="fcred">
																<td align="center" width="1%" style="text-decoration: line-through;"><?=$no++?>.</td>
																<td align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
																<td style="text-decoration: line-through;"><?=$row->eksternal_nama?></td>
																<td style="text-decoration: line-through;"><?=$row->eksternal_jabatan?></td>
																<td style="text-decoration: line-through;"><?php if (trim($row->eksternal_panggol) != '') { echo $row->eksternal_panggol; } else { echo "-"; }?></td>
																<td width="1%" style="text-decoration: line-through;"></td>
															</tr>
															<?php
														}
													}
													?>
													<?php
													if ($detail_pelaksana_non)
													{
														?>
														<tr style="background: antiquewhite;">
															<td align="center"colspan="6" class="fw800"><i class="fa fa-warning fcorange"></i> ANGGARAN ITJEN - NON PERJADIN / NON ANGGARAN ITJEN / TANPA ANGGARAN</td>
														</tr>
														<?php
														foreach ($detail_pelaksana_non as $row)
														{
															?>
															<tr class="fcred">
																<td align="center" width="1%" style="text-decoration: line-through;"><?=$no++?>.</td>
																<td align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
																<td style="text-decoration: line-through;"><?=$row->eksternal_nama?></td>
																<td style="text-decoration: line-through;"><?=$row->eksternal_jabatan?></td>
																<td style="text-decoration: line-through;"><?php if (trim($row->eksternal_panggol) != '') { echo $row->eksternal_panggol; } else { echo "-"; }?></td>
																<td width="1%" style="text-decoration: line-through;"></td>
															</tr>
															<?php
														}
													}
													?>
													<?php
													if ($detail_pelaksana_kehadiran)
													{
														?>
														<tr style="background: antiquewhite;">
															<td align="center"colspan="6" class="fw800"><i class="fa fa-minus-circle fcred"></i> TIDAK BISA HADIR</td>
														</tr>
														<?php
														foreach ($detail_pelaksana_kehadiran as $row)
														{
															?>
															<tr class="fcred">
																<td align="center" width="1%" style="text-decoration: line-through;"><?=$no++?>.</td>
																<td align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
																<td style="text-decoration: line-through;"><?=$row->eksternal_nama?></td>
																<td style="text-decoration: line-through;"><?=$row->eksternal_jabatan?></td>
																<td style="text-decoration: line-through;"><?php if (trim($row->eksternal_panggol) != '') { echo $row->eksternal_panggol; } else { echo "-"; }?></td>
																<td width="1%" style="text-decoration: line-through;"></td>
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
							<label class="col-sm-3 col-form-label">Tanggal Pelaksanaan</label>
							<div class="col-sm-6">
								<div class="input-group date" id="tanggal_penugasan" data-target-input="nearest">
									<input type="text" value="<?=$list_tanggal?>" name="tanggal_penugasan" class="form-control form-control-sm datepicker-input tanggal_penugasan" data-target="#tanggal_penugasan" placeholder="Tanggal Penugasan" required/>
									<div class="input-group-append" data-target="#tanggal_penugasan" data-toggle="datepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<input type="hidden" value="<?=$start_date?>" name="start_date" class="form-control form-control-sm datetimepicker-input start_date" data-target="#start_date" />
						<input type="hidden" value="<?=$end_date?>" name="end_date" class="form-control form-control-sm datetimepicker-input end_date" data-target="#end_date" />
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
							<label class="col-sm-3">Angkutan Transportasi</label>
							<div class="col-sm-4">
								<?= form_dropdown('jenis_angkutan', $list_angkutan, set_value('jenis_angkutan', isset($default['jenis_angkutan']) ? $default['jenis_angkutan'] : $jenis_angkutan), '', "id='jenis_angkutan' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
							</div>
						</div>
						<div class="form-group row mb-3">
							<label class="col-sm-3">Lokasi Tujuan</label>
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
											<td align="center" width="15%">Metode Pengeluaran</td>
											<td align="center" width="35%">Komponen / Rincian Biaya</td>
											<td align="center" width="5%">Qty</td>
											<td align="center" width="10%">Biaya</td>
											<td align="center" width="10%">Jumlah</td>
											<td align="center" width="20%">Keterangan</td>
											<td width="1%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										$subtotal_transportasi = 0;
										foreach ($daftar_transportasi as $row)
										{
											$subtotal_transportasi += $row->total;
											
											$list_komponen['0'] = 'Pilih Komponen';
											$query_komponen = $this->db->query("SELECT * FROM z_parameter_sbm_kategori_detail WHERE deleted = 0 AND sbm_kategori_id = '$row->sbm_kategori_id' AND metode_pengeluaran = '$row->riil'")->result();
											foreach ($query_komponen as $row_komponen) { $list_komponen[$row_komponen->id] = $row_komponen->nama; }

											if ($row->riil == '0') { $selectHidden = ''; } else { $selectHidden = 'dnone'; }
											?>
											<tr>
												<td class="countrow-transportasi" align="center" width="1%"><?=$no++?>.</td>
												<td><?=str_replace(array("\r", "\n"), '', form_dropdown('biaya_riil[]', $list_biaya_riil, $row->riil, '', "id='metode-pengeluaran-$row->id' class='form-control form-control-sm' style='width:100%;'")) ?></td>
												<td><?=str_replace(array("\r", "\n"), '', form_dropdown('sbm_kategori_detail_id[]', $list_komponen, $row->sbm_kategori_detail_id, '', "id='sbm-kategori-detail-$row->id' class='form-control form-control-sm mb-1 $selectHidden' style='width:100%;'")) ?><input type="text" name="rincian[]" id="rincian-transportasi-<?=$row->id?>" value="<?=$row->rincian?>" class="form-control form-control-sm brincian" placeholder="Rincian" required/><input type="hidden" name="pelaksana_detail_id[]" value="<?=$row->id?>"/><input type="hidden" name="spj_jenis_id[]" value="<?=$row->spj_jenis_id?>"/><input type="hidden" name="spj_kategori_id[]" value="<?=$row->spj_kategori_id?>"/></td>
												<td><input type="text" alt="integer" name="hari[]" id="hari-transportasi-<?=$row->id?>" value="<?=$row->jumlah_hari * 1?>" class="form-control form-control-sm hari-transportasi" placeholder="Hari" required/></td>
												<td><input type="text" alt="integer" name="biaya[]" id="biaya-transportasi-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-transportasi" placeholder="Biaya / Harga" required/></td>
												<td><input type="text" alt="integer" name="jumlah[]" id="jumlah-transportasi-<?=$row->id?>" value="<?=$row->total * 1?>" class='form-control form-control-sm jumlah-transportasi' placeholder='Jumlah' readonly required/></td>
												<td><input type="text" name="keterangan[]" id="keterangan-transportasi-<?=$row->id?>" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input name="sbm_kategori_id[]" id="sbm_kategori_id" class="form-control binput1" type="hidden" value="<?=$row->sbm_kategori_id?>"/></td>
												<td width="1%"><a class="btn btn-sm btn-danger action-delete-transportasi" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
											<script type="text/javascript">
												$('#metode-pengeluaran-<?=$row->id?>').on('change', function() {
													var kabkota_id      = $("#internal_lokasi_id").val();
													var metode_pengeluaran = $(this).val();
													get_mapping_transportasi(kabkota_id, metode_pengeluaran, '<?=$row->id?>');
													get_mapping_sbm_kategori_detail(metode_pengeluaran, 1, '<?=$row->id?>');
												});
											</script>
											<?php
										}
										?>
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
											<td align="center" width="15%">Jenis</td>
											<td align="center" width="15%">Kategori</td>
											<td align="center" width="5%">Hari</td>
											<td align="center" width="10%">Biaya</td>
											<td align="center" width="10%">Jumlah</td>
											<td align="center" width="20%">Keterangan</td>
											<td width="1%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										$subtotal_harian = 0;
										foreach ($daftar_harian as $row)
										{
											$subtotal_harian += $row->total;
											$list_spj_kategori[''] = 'Pilih Kategori SPJ';
											if ($row->spj_jenis_id == null)
											{
												$query_kategori_spj = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0")->result();
											}
											else
											{
												if ($row->spj_jenis_id == '2') {
													$query_kategori_spj = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0 AND spj_jenis_id IN('1','2')")->result();
												} else {
													$query_kategori_spj = $this->db->query("SELECT * FROM z_parameter_spj_kategori WHERE deleted = 0 AND spj_jenis_id = '".$row->spj_jenis_id."'")->result();
												}
											}
											foreach ($query_kategori_spj as $row_list) { $list_spj_kategori[$row_list->id] = $row_list->nama; }

											?>
											<tr>
												<td class="countrow-harian" align="center" width="1%"><?=$no++?>.</td>
												<td><?= str_replace(array("\r", "\n"), '', form_dropdown('spj_jenis_id[]', $list_spj_jenis, $row->spj_jenis_id, '', "id='spj-jenis-$row->id' class='form-control form-control-sm' style='width:100%;' required")) ?><input type="hidden" name="pelaksana_detail_id[]" value="<?=$row->id?>"/><input name="sbm_kategori_id[]" id="sbm_kategori_id" class="form-control binput1" type="hidden" value="<?=$row->sbm_kategori_id?>"/><input type="hidden" name="rincian[]" value="<?=$row->rincian?>" class="form-control form-control-sm brincian" placeholder="Rincian" readonly/><input type="hidden" name="biaya_riil[]" value="<?=$row->riil?>" class="form-control form-control-sm" placeholder="Surat Pernyataan"/></td>
												<td><?= str_replace(array("\r", "\n"), '', form_dropdown('spj_kategori_id[]', $list_spj_kategori, $row->spj_kategori_id, '', "id='spj-kategori-$row->id' class='form-control form-control-sm' style='width:100%;' required")) ?></td>
												<td><input type="text" alt="integer" name="hari[]" id="hari-harian-<?=$row->id?>" value="<?=$row->jumlah_hari * 1?>" class="form-control form-control-sm hari-harian" placeholder="Hari" required/></td>
												<td><input type="text" alt="integer" name="biaya[]" id="biaya-harian-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-harian" placeholder="Biaya / Harga" required/></td>
												<td><input type="text" alt="integer" name="jumlah[]" id="jumlah-harian-<?=$row->id?>" value="<?=$row->total * 1?>" class="form-control form-control-sm jumlah-harian" placeholder="Jumlah" readonly required/></td>
												<td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/></td>
												<td width="1%"><a class="btn btn-sm btn-danger action-delete-harian" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
											<script type="text/javascript">
												$('#spj-jenis-<?=$row->id?>').on('change', function() {
													var spj_jenis_id    = $(this).val();
													get_mapping_spj_kategori(spj_jenis_id, '<?=$row->id?>');
													var spj_kategori_id = $("#spj-kategori-<?=$row->id?>").val();
													var kabkota_id      = $("#internal_lokasi_id").val();
													get_mapping_harian(kabkota_id, spj_jenis_id, spj_kategori_id, '<?=$row->id?>');
												});
												$('#spj-kategori-<?=$row->id?>').on('change', function() {
													var spj_jenis_id    = $("#spj-jenis-<?=$row->id?>").val();
													var spj_kategori_id = $(this).val();
													var kabkota_id      = $("#internal_lokasi_id").val();
													if (spj_kategori_id == 3) {
														spj_jenis_id = 1;
													}
													get_mapping_harian(kabkota_id, spj_jenis_id, spj_kategori_id, '<?=$row->id?>');
												});
											</script>
											<?php
										}
										?>
										<tfoot>
											<tr>
												<td colspan="5" align="center" class="tvalign">Total</td>
												<td><input type="text" class="form-control form-control-sm total" id="total-harian" value="<?=$subtotal_harian?>" alt="integer" readonly></td>
												<td >&nbsp;</td>
												<td >&nbsp;</td>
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
											<td align="center" width="30%">Rincian</td>
											<td align="center" width="5%">Malam</td>
											<td align="center" width="10%">Biaya</td>
											<td align="center" width="10%">Jumlah</td>
											<td align="center" width="20%">Keterangan</td>
											<td width="1%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										$subtotal_penginapan = 0;
										foreach ($daftar_penginapan as $row)
										{
											$subtotal_penginapan += $row->total;
											?>
											<tr>
												<td class="countrow-penginapan" align="center" width="1%"><?=$no++?>.</td>
												<td><input type="text" name="rincian[]" value="<?=$row->rincian?>" class="form-control form-control-sm brincian" placeholder="Rincian" readonly required/><input type="hidden" name="pelaksana_detail_id[]" value="<?=$row->id?>"/><input type="hidden" name="spj_jenis_id[]" value="<?=$row->spj_jenis_id?>"/><input type="hidden" name="spj_kategori_id[]" value="<?=$row->spj_kategori_id?>"/><input type="hidden" name="biaya_riil[]" value="<?=$row->riil?>" class="form-control form-control-sm" placeholder="Surat Pernyataan"/></td>
												<td><input type="text" alt="integer" name="hari[]" id="hari-penginapan-<?=$row->id?>" value="<?=$row->jumlah_hari * 1?>" class="form-control form-control-sm hari-penginapan" placeholder="Hari" required/></td>
												<td><input type="text" alt="integer" name="biaya[]" id="biaya-penginapan-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-penginapan" placeholder="Biaya / Harga" required/></td>
												<td><input type="text" alt="integer" name="jumlah[]" id="jumlah-penginapan-<?=$row->id?>" value="<?=$row->total * 1?>" class="form-control form-control-sm jumlah-penginapan" placeholder="Jumlah" readonly required/></td>
												<td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input name="sbm_kategori_id[]" id="sbm_kategori_id" class="form-control binput1" type="hidden" value="<?=$row->sbm_kategori_id?>"/></td>
												<td width="1%"><a class="btn btn-sm btn-danger action-delete-penginapan" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
											<?php
										}
										?>
										<tfoot>
											<tr>
												<td colspan="4" align="center" class="tvalign">Total</td>
												<td><input type="text" class="form-control form-control-sm total" id="total-penginapan" value="<?=$subtotal_penginapan?>" alt="integer" readonly></td>
												<td colspan="3">&nbsp;</td>
											</tr>
										</tfoot>
									</table>
								</div>
							</div>
							<div class="col-sm-12">
								<h6 class="header-bluesky fs14">D. UANG REPRESENTASI <span class="action-add-representasi float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
							</div>
							<div class="col-sm-12 mt-2" style="overflow:auto;">
								<div id="form-representasi">
									<table class="table table-sm table-bordered m-0 mb-3" width="100%">
										<tr>
											<td align="center" width="1%">No</td>
											<td align="center" width="30%">Rincian</td>
											<td align="center" width="5%">Hari</td>
											<td align="center" width="10%">Biaya</td>
											<td align="center" width="10%">Jumlah</td>
											<td align="center" width="20%">Keterangan</td>
											<td width="1%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										$subtotal_representasi = 0;
										foreach ($daftar_representasi as $row)
										{
											$subtotal_representasi += $row->total;
											?>
											<tr>
												<td class="countrow-representasi" align="center" width="1%"><?=$no++?>.</td>
												<td><input type="text" name="rincian[]" value="<?=$row->rincian?>" class="form-control form-control-sm brincian" placeholder="Rincian" readonly required/><input type="hidden" name="pelaksana_detail_id[]" value="<?=$row->id?>"/><input type="hidden" name="spj_jenis_id[]" value="<?=$row->spj_jenis_id?>"/><input type="hidden" name="spj_kategori_id[]" value="<?=$row->spj_kategori_id?>"/><input type="hidden" name="biaya_riil[]" value="<?=$row->riil?>" class="form-control form-control-sm" placeholder="Surat Pernyataan"/></td>
												<td><input type="text" alt="integer" name="hari[]" id="hari-representasi-<?=$row->id?>" value="<?=$row->jumlah_hari * 1?>" class="form-control form-control-sm hari-representasi" placeholder="Hari" required/></td>
												<td><input type="text" alt="integer" name="biaya[]" id="biaya-representasi-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-representasi" placeholder="Biaya / Harga" required/></td>
												<td><input type="text" alt="integer" name="jumlah[]" id="jumlah-representasi-<?=$row->id?>" value="<?=$row->total * 1?>" class="form-control form-control-sm jumlah-representasi" placeholder="Jumlah" readonly required/></td>
												<td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input name="sbm_kategori_id[]" id="sbm_kategori_id" class="form-control binput1" type="hidden" value="<?=$row->sbm_kategori_id?>"/></td>
												<td width="1%"><a class="btn btn-sm btn-danger action-delete-representasi" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
											<?php
										}
										?>
										<tfoot>
											<tr>
												<td colspan="4" align="center" class="tvalign">Total</td>
												<td><input type="text" class="form-control form-control-sm total" id="total-representasi" value="<?=$subtotal_representasi?>" alt="integer" readonly></td>
												<td colspan="2">&nbsp;</td>
											</tr>
										</tfoot>
									</table>
								</div>
							</div>
							<div class="col-sm-12">
								<h6 class="header-bluesky fs14">E. UANG MUKA (PANJER) <span class="action-add-panjer float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
							</div>
							<div class="col-sm-12 mt-2" style="overflow:auto;">
								<div id="form-panjer">
									<table class="table table-sm table-bordered m-0 mb-3" width="100%">
										<tr>
											<td align="center" width="1%">No</td>
											<td align="center" width="30%">Jenis Uang Muka</td>
											<td align="center" width="15%">Telah Dibayar Dimuka</td>
											<td align="center" width="15%">Jumlah</td>
											<td align="center" width="20%">Keterangan</td>
											<td width="1%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										$subtotal_panjer = 0;
										if ($daftar_panjer)
										{
											foreach ($daftar_panjer as $row)
											{
												$subtotal_panjer += $row->total;
												?>
												<tr>
													<td class="countrow-panjer" align="center" width="1%"><?=$no++?>.</td>
													<td><?= str_replace(array("\r", "\n"), '', form_dropdown('rincian[]', $list_panjer, $row->rincian, '', "class='form-control form-control-sm brincian' style='width:100%;' required")) ?><input type="hidden" name="pelaksana_detail_id[]" value="<?=$row->id?>"/><input type="hidden" name="spj_jenis_id[]" value="<?=$row->spj_jenis_id?>"/><input type="hidden" name="spj_kategori_id[]" value="<?=$row->spj_kategori_id?>"/><input type="hidden" name="biaya_riil[]" value="<?=$row->riil?>" class="form-control form-control-sm" placeholder="Surat Pernyataan"/><input type="hidden" alt="integer" name="hari[]" id="hari-panjer-<?=$row->id?>" value="<?=$row->jumlah_hari * 1?>" class="form-control form-control-sm hari-panjer" placeholder="Qty" readonly required/></td>
													<td><input type="text" alt="integer" name="biaya[]" id="biaya-panjer-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-panjer" placeholder="Masukan Uang Muka" required/></td>
													<td><input type="text" alt="integer" name="jumlah[]" id="jumlah-panjer-<?=$row->id?>" value="<?=$row->total * 1?>" class='form-control form-control-sm jumlah-panjer' placeholder='Jumlah' readonly required/></td>
													<td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input name="sbm_kategori_id[]" id="sbm_kategori_id" class="form-control binput1" type="hidden" value="<?=$row->sbm_kategori_id?>"/></td>
													<td width="1%"><a class="btn btn-sm btn-danger action-delete-panjer" href="#"><i class="fa fa-times"></i></a></td>
												</tr>
												<?php
											}
										}
										else
										{
											?>
											<!-- <tr>
												<td class="countrow-panjer" align="center" width="1%"><?=$no++?>.</td>
												<td><input type="text" name="rincian[]" value="Uang Muka" class="form-control form-control-sm brincian" placeholder="Rincian" required readonly/><input type="hidden" name="spj_jenis_id[]" value="0"/><input type="hidden" name="spj_kategori_id[]" value="0"/><input type="hidden" name="biaya_riil[]" value="0" class="form-control form-control-sm" placeholder="Surat Pernyataan"/><input type="hidden" alt="integer" name="hari[]" id="hari-panjer-666" value="1" class="form-control form-control-sm hari-panjer" placeholder="Qty" readonly required/></td>
												<td><input type="text" alt="integer" name="biaya[]" id="biaya-panjer-666" value="0" class="form-control form-control-sm biaya-panjer" placeholder="Masukan Uang Muka" required/></td>
												<td><input type="text" alt="integer" name="jumlah[]" id="jumlah-panjer-666" value="0" class='form-control form-control-sm jumlah-panjer' placeholder='Jumlah' readonly required/></td>
												<td><input type="text" name="keterangan[]" value="" class="form-control form-control-sm" placeholder="Keterangan"/><input name="sbm_kategori_id[]" id="sbm_kategori_id" class="form-control binput1" type="hidden" value="5"/></td>
												<td width="1%"><a class="btn btn-sm btn-danger action-delete-panjer" href="#"><i class="fa fa-times"></i></a></td>
											</tr> -->
											<?php
										}
										?>
										<tfoot>
											<tr>
												<td colspan="3" align="center" class="tvalign">Total</td>
												<td><input type="text" class="form-control form-control-sm" id="total-panjer" value="<?=$subtotal_panjer?>" alt="integer" readonly></td>
												<td colspan="2">&nbsp;</td>
											</tr>
										</tfoot>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="row">
					<?php
					if ($spj)
					{
						?>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-location-arrow fcgreen mr-1 fs12"></i> Status SPJ</span>
							<div class="card shadow-none p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
								<span class="fw800" style="color: <?=$status_color?>;font-family: 'Source Sans Pro';text-align-last: center;font-size: 20px;"><?=$status?></span>
							</div>
						</div>
						<?php
					}
					?>
					<div class="col-12">
						<span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
						<div class="card shadow-none p-2 mt-1" style="border: 1px dashed green;background: aliceblue;">
							<input type="hidden" name="internal_id" value="<?=$internal_id?>">
							<input type="hidden" name="spj_id" value="<?=$spj_id?>">
							<input type="hidden" name="instansi" value="Inspektorat Jenderal Kem. Transmigrasi">
							<input type="hidden" name="metode" value="<?=$metode?>">
							<input type="hidden" name="status" value="<?=$spj->status?>">
							<input type="hidden" name="pelaksana_id" value="<?=$pelaksana_id?>">
							<span class="fcgreen fs20" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b id="grandtotal" class="float-right"><?=rupiah($subtotal_transportasi + $subtotal_harian + $subtotal_penginapan + $subtotal_representasi)?></b></span>
						</div>
					</div>
					<?php
					if ($metode != '')
					{
						if ($metode == 'SINGLE-ADD')
						{
							?>
							<div class="col-6">
								<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-secondary alert-warning fw800 mb-3" type="submit" value="tambah" name="tambah" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Simpan</button>
							</div>
							<div class="col-6">
								<a href="<?=site_url()?>espj/transaksi/pengajuan_review/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>" class="btn btn-sm btn-danger mb-2 fw800" style="width: 100%;">Batal</a>
							</div>
							<?php
						}
						else
						{
							?>
							<div class="col-6">
								<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-secondary alert-warning fw800 mb-3" type="submit" value="ubah" name="ubah" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Ubah</button>
							</div>
							<div class="col-6">
								<a href="<?=site_url()?>espj/transaksi/pengajuan_review/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>" class="btn btn-sm btn-danger mb-2 fw800" style="width: 100%;">Batal</a>
							</div>
							<?php
						}
					}
					else
					{
						?>
						<div class="col-12">
							<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-secondary alert-warning fw800 mb-3" type="submit" value="simpan" name="simpan" style="width: 100%;border-color: #f96d01;background: #f96d01;color: white;">Simpan & Lanjut Review</button>
						</div>
						<?php
					}
					?>
					<?php
					if ($detail)
					{
						?>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-dot-circle-o fcgreen mr-1"></i> Nomor Surat Tugas</span>
							<div class="card shadow-none box-border p-2 mt-1">
								<span class="fcgrey fs14"><a class="open-st fw800" style="cursor: pointer;color: green;"><?=$detail->nomor_st?></a></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-building-o fcgreen mr-1"></i> Satuan Kerja</span>
							<div class="card shadow-none box-border p-2 mt-1">
								<span class="fcgrey fs14"><?=$detail->pelaksana?></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fas fa-tags fcgreen mr-1 fs12"></i> Tipe Penugasan</span>
							<div class="card shadow-none box-border p-2 mt-1">
								<span class="fcgrey fs14"><?=$detail->tipe_pengawasan?> - <?=$detail->sub_tipe_pengawasan?></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-info-circle fcgreen mr-1"></i> Rincian Kegiatan</span>
							<div class="card shadow-none width-available box-border mt-1">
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
														<?php
														if ($lokasi)
														{
															echo '<span>';
															echo '<i class="ion-android-pin fcred"></i>';
															foreach ($lokasi as $row_lokasi)
															{
																if ($detail->jenis_perjadin == 1)
																{
																	?>
																	<b class="fcdarkblue"><?=$row_lokasi->negara_nama?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
																	<?php
																}
																else
																{
																	?>
																	<b class="fcdarkblue"><?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
																	<?php
																}
																?>
																<?php
															}
															echo '</span>';
														}
														else
														{
															if ($row->provinsi != '')
															{
																echo '<span>';
																echo '<i class="ion-android-pin fcred"></i>';
																echo '<b class="fcdarkblue">'.$row->provinsi.', '.$row->lokasi.'</b>';
																echo '</span>';
															}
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
						<?php
					}
					?>
					<?php
					if ($spj)
					{
						?>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-bullseye fcgreen mr-1 fs12"></i> Status Laporan</span>
							<div class="card shadow-none p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
								<span class="fw800" style="color: <?=$status_laporan_color?>;font-family: 'Source Sans Pro';text-align-last: center;font-size: 20px;"><?=$status_laporan?></span>
							</div>
							<div class="card shadow-none card-primary card-outline card-outline-tabs mt-1 fs14" style="box-shadow: none;border: 2px solid #dee2e6;">
								<div class="card-header p-0 border-bottom-0">
									<ul class="nav nav-tabs" id="laporan-tab" role="tablist">
										<li class="nav-item">
											<a class="nav-link fcgrey active" id="laporan-tugas-tab" data-toggle="pill" href="#laporan-tugas" role="tab" aria-controls="laporan-tugas" aria-selected="true">Laporan Penugasan</a>
										</li>
										<li class="nav-item">
											<a class="nav-link fcgrey" id="laporan-pendukung-tab" data-toggle="pill" href="#laporan-pendukung" role="tab" aria-controls="laporan-pendukung" aria-selected="false">File Pendukung</a>
										</li>
									</ul>
								</div>
								<div class="card-body p-0 fs14 fcgrey">
									<div class="tab-content" id="laporan-tabContent">
										<div class="tab-pane fade show active" id="laporan-tugas" role="tabpanel" aria-labelledby="laporan-tugas-tab">
											<?php
											if ($detail_laporan)
											{
												?>
												<table class="table table-sm mb-0" style="word-break: break-all;">
													<tbody>
														<?php
														foreach ($detail_laporan as $row_laporan)
														{
															?>
															<tr>
																<td class="p-2">
																	<i class="ion-android-attach mr-1"></i><a href="<?=base_url().'uploads/lampiran/'.$row_laporan->file_pendukung?>" target="_blank"><?=$row_laporan->file_pendukung?> <?php if (trim($row_laporan->keterangan) != '') { ?><i class="fcgrey">(<?=$row_laporan->keterangan?>)</i><?php } ?></a>
																</td>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
												<?php
											}
											else
											{
												if ($detail_draft_laporan)
												{
													?>
													<table class="table table-sm mb-0" style="word-break: break-all;">
														<tbody>
															<?php
															foreach ($detail_draft_laporan as $row_draft_laporan)
															{
																?>
																<tr>
																	<td class="p-2">
																		<i class="ion-android-attach mr-1"></i><span class="badge badge-warning">DRAFT</span> <a href="<?=base_url().'uploads/lampiran/'.$row_draft_laporan->file_pendukung?>" target="_blank"><?=$row_draft_laporan->file_pendukung?> <?php if (trim($row_draft_laporan->keterangan) != '') { ?><i class="fcgrey">(<?=$row_draft_laporan->keterangan?>)</i><?php } ?></a>
																	</td>
																</tr>
																<?php
															}
															?>
														</tbody>
													</table>
													<?php
												}
												else
												{
													?>
													<center>
														<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> Laporan penugasan belum tersedia</h6>
													</center>
													<?php
												}
											}
											?>
										</div>
										<div class="tab-pane fade" id="laporan-pendukung" role="tabpanel" aria-labelledby="laporan-pendukung-tab">
											<?php
											if ($detail_pendukung)
											{
												?>
												<table class="table table-sm mb-0" style="word-break: break-all;">
													<tbody>
														<?php
														foreach ($detail_pendukung as $row_pendukung)
														{
															?>
															<tr>
																<td class="p-2">
																	<i class="ion-android-attach mr-1"></i><a href="<?=base_url().'uploads/lampiran/'.$row_pendukung->file_pendukung?>" target="_blank"><?=$row_pendukung->file_pendukung?> <?php if (trim($row_pendukung->keterangan) != '') { ?><i class="fcgrey">(<?=$row_pendukung->keterangan?>)</i><?php } ?></a>

																</td>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
												<?php
											}
											else
											{
												?>
												<center>
													<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> File pendukung belum tersedia</h6>
												</center>
												<?php
											}
											?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fas fa-history fcgreen mr-1 fs12"></i> Histori Pengajuan SPJ</span>
							<div class="card shadow-none box-border p-0 mt-1" style="max-height: 400px;overflow: auto;">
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
											<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> Histori pengajuan belum tersedia</h6>
										</center>
										<?php
									}
									?>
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
</section>
<?php echo form_close() ?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('input[type="text"]').setMask();

		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});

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

		$("#form-peserta").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-peserta table tr').length > 1) {
				if (trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if (setuju == true) {
						trdel.closest("tr").remove();
						nomorCounter();
					}
				} else {
					trdel.closest("tr").remove();
					nomorCounter();
				}
			}
		});

		// TRANSPORTASI
		$('.action-add-transportasi').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-transportasi table').append("<tr><td class='countrow-transportasi' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('biaya_riil[]', $list_biaya_riil, '', '', "class='binput-metode-pengeluaran form-control form-control-sm' style='width:100%;'")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('sbm_kategori_detail_id[]', $list_komponen_atcost, '', '', "class='binput-sbm-kategori-detail form-control form-control-sm mb-1' style='width:100%;'")) ?><input type='text' name='rincian[]' id='rincian-transportasi-"+bcount+"' value='' class='form-control form-control-sm brincian' placeholder='Rincian' required/><input type='hidden' name='pelaksana_detail_id[]' value=''/><input type='hidden' name='spj_jenis_id[]' value='0'/><input type='hidden' name='spj_kategori_id[]' value='0'/></td><td><input type='text' alt='integer' name='hari[]' id='hari-transportasi-"+bcount+"' value='1' class='form-control form-control-sm hari-transportasi' placeholder='Qty' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-transportasi-"+bcount+"' value='' class='form-control form-control-sm biaya-transportasi' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-transportasi-"+bcount+"' value='' class='form-control form-control-sm jumlah-transportasi' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' id='keterangan-transportasi-"+bcount+"' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='sbm_kategori_id[]' id='sbm_kategori_id' class='form-control binput1' type='hidden' value='1'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-transportasi' href='#'><i class='fa fa-times'></i></a></td></tr>");
			nomorCost('transportasi');
			$('input[type="text"]').setMask();
			$('#form-transportasi table tbody tr:last').find('.binput-metode-pengeluaran').attr('id', 'metode-pengeluaran-' + bcount);
			$('#form-transportasi table tbody tr:last').find('.binput-sbm-kategori-detail').attr('id', 'sbm-kategori-detail-' + bcount);
			$('#metode-pengeluaran-'+bcount).on('change', function() {
				var kabkota_id      = $("#internal_lokasi_id").val();
				var metode_pengeluaran = $(this).val();
				get_mapping_transportasi(kabkota_id, metode_pengeluaran, bcount);
				get_mapping_sbm_kategori_detail(metode_pengeluaran, 1, bcount);
			});
		});

		$("#form-transportasi").delegate("a.action-delete-transportasi", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('transportasi', trdel);
		});

		// HARIAN
		$('.action-add-harian').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-harian table').append("<tr><td class='countrow-harian' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('spj_jenis_id[]', $list_spj_jenis, '', '', "class='form-control form-control-sm binput-spj-jenis' style='width:100%;' required")) ?><input name='sbm_kategori_id[]' id='sbm_kategori_id' class='form-control binput1' type='hidden' value='2'/><input type='hidden' name='rincian[]' value='Uang Harian' class='form-control form-control-sm brincian' placeholder='Rincian' readonly/><input type='hidden' name='pelaksana_detail_id[]' value=''/><input type='hidden' name='biaya_riil[]' value='0' class='form-control form-control-sm' placeholder='Surat Pernyataan'/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('spj_kategori_id[]', $list_spj_kategori, '', '', "class='form-control form-control-sm binput-spj-kategori' style='width:100%;' required")) ?></td><td><input type='text' alt='integer' name='hari[]' id='hari-harian-"+bcount+"' value='<?=$jumlah_hari?>' class='form-control form-control-sm hari-harian' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-harian-"+bcount+"' value='' class='form-control form-control-sm biaya-harian' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-harian-"+bcount+"' value='' class='form-control form-control-sm jumlah-harian' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-harian' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-harian table tbody tr:last').find('.binput-spj-jenis').attr('id', 'spj-jenis-' + bcount);
			$('#form-harian table tbody tr:last').find('.binput-spj-kategori').attr('id', 'spj-kategori-' + bcount);
			$('input[type="text"]').setMask();
			$('#spj-jenis-'+bcount).on('change', function() {
				var spj_jenis_id    = $(this).val();
				get_mapping_spj_kategori(spj_jenis_id, bcount);
				var spj_kategori_id = $("#spj-kategori-"+bcount).val();
				var kabkota_id      = $("#internal_lokasi_id").val();
				get_mapping_harian(kabkota_id, spj_jenis_id, spj_kategori_id, bcount);
			});
			$('#spj-kategori-'+bcount).on('change', function() {
				var spj_jenis_id    = $("#spj-jenis-"+bcount).val();
				var spj_kategori_id = $(this).val();
				var kabkota_id      = $("#internal_lokasi_id").val();
				if (spj_kategori_id == 3) {
					spj_jenis_id = 1;
				}
				get_mapping_harian(kabkota_id, spj_jenis_id, spj_kategori_id, bcount);
			});
			nomorCost('harian');
		});
		$("#form-harian").delegate("a.action-delete-harian", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('harian', trdel);
		});

		// PENGINAPAN
		$('.action-add-penginapan').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-penginapan table').append("<tr><td class='countrow-penginapan' align='center' width='1%'>#</td><td><input type='text' name='rincian[]' value='Biaya Penginapan' class='form-control form-control-sm brincian' placeholder='Rincian' readonly required/><input type='hidden' name='pelaksana_detail_id[]' value=''/><input type='hidden' name='spj_jenis_id[]' value='0'/><input type='hidden' name='spj_kategori_id[]' value='0'/><input type='hidden' name='biaya_riil[]' value='0' class='form-control form-control-sm' placeholder='Surat Pernyataan'/></td><td><input type='text' alt='integer' name='hari[]' id='hari-penginapan-"+bcount+"' value='<?=$jumlah_hari - 1?>' class='form-control form-control-sm hari-penginapan' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-penginapan-"+bcount+"' value='' class='form-control form-control-sm biaya-penginapan' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-penginapan-"+bcount+"' value='' class='form-control form-control-sm jumlah-penginapan' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='sbm_kategori_id[]' id='sbm_kategori_id' class='form-control binput1' type='hidden' value='3'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-penginapan' href='#'><i class='fa fa-times'></i></a></td></tr>");
			nomorCost('penginapan');
			$('input[type="text"]').setMask();
		});
		$("#form-penginapan").delegate("a.action-delete-penginapan", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('penginapan', trdel);
		});

		// REPRESENTASI
		$('.action-add-representasi').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-representasi table').append("<tr><td class='countrow-representasi' align='center' width='1%'>#</td><td><input type='text' name='rincian[]' value='Uang Representasi' class='form-control form-control-sm brincian' placeholder='Rincian' readonly required/><input type='hidden' name='pelaksana_detail_id[]' value=''/><input type='hidden' name='spj_jenis_id[]' value='0'/><input type='hidden' name='spj_kategori_id[]' value='0'/><input type='hidden' name='biaya_riil[]' value='0' class='form-control form-control-sm' placeholder='Surat Pernyataan'/></td><td><input type='text' alt='integer' name='hari[]' id='hari-representasi-"+bcount+"' value='<?=$jumlah_hari?>' class='form-control form-control-sm hari-representasi' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-representasi-"+bcount+"' value='' class='form-control form-control-sm biaya-representasi' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-representasi-"+bcount+"' value='' class='form-control form-control-sm jumlah-representasi' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='sbm_kategori_id[]' id='sbm_kategori_id' class='form-control binput1' type='hidden' value='4'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-representasi' href='#'><i class='fa fa-times'></i></a></td></tr>");
			nomorCost('representasi');
			$('input[type="text"]').setMask();
		});
		$("#form-representasi").delegate("a.action-delete-representasi", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('representasi', trdel);
		});

		// PANJER
		$('.action-add-panjer').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-panjer table').append("<tr><td class='countrow-panjer' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('rincian[]', $list_panjer, '', '', "class='form-control form-control-sm brincian' style='width:100%;' required")) ?><input type='hidden' name='pelaksana_detail_id[]' value=''/><input type='hidden' name='spj_jenis_id[]' value='0'/><input type='hidden' name='spj_kategori_id[]' value='0'/><input type='hidden' name='biaya_riil[]' value='0' class='form-control form-control-sm' placeholder='Surat Pernyataan'/><input type='hidden' alt='integer' name='hari[]' id='hari-panjer-"+bcount+"' value='1' class='form-control form-control-sm hari-panjer' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-panjer-"+bcount+"' value='0' class='form-control form-control-sm biaya-panjer' placeholder='Masukan Uang Muka' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-panjer-"+bcount+"' value='0' class='form-control form-control-sm jumlah-panjer' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='sbm_kategori_id[]' id='sbm_kategori_id' class='form-control binput1' type='hidden' value='5'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-panjer' href='#'><i class='fa fa-times'></i></a></td></tr>");
			nomorCost('panjer');
			$('input[type="text"]').setMask();
		});
		$("#form-panjer").delegate("a.action-delete-panjer", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('panjer', trdel);
		});

		// PERHITUNGAN COST TRANSPORTASI
		$('body').on('keyup', '.hari-transportasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungTransportasi(id);
		});

		$('body').on('keyup', '.biaya-transportasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungTransportasi(id);
		});

		// PERHITUNGAN COST UANG HARIAN
		$('body').on('keyup', '.hari-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		$('body').on('keyup', '.biaya-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		// PERHITUNGAN COST PENGINAPAN
		$('body').on('keyup', '.hari-penginapan', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungPenginapan(id);
		});

		$('body').on('keyup', '.biaya-penginapan', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungPenginapan(id);
		});

		// PERHITUNGAN COST REPRESENTASI
		$('body').on('keyup', '.hari-representasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungRepresentasi(id);
		});

		$('body').on('keyup', '.biaya-representasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungRepresentasi(id);
		});

		// PERHITUNGAN COST UANG MUKA PANJER
		$('body').on('keyup', '.hari-panjer', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungPanjer(id);
		});

		$('body').on('keyup', '.biaya-panjer', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungPanjer(id);
		});

	});

	// MAPPING UANG HARIAN
function get_mapping_harian(kabkota_id, spj_jenis_id, spj_kategori_id, idDiv)
{
	$.ajax({
		type: "POST",
		url: "<?php echo site_url('/espj/admin/get_mapping_harian') ?>",
		dataType: "json",
		data: {
			kabkota_id: kabkota_id,
			spj_jenis_id: spj_jenis_id,
			spj_kategori_id: spj_kategori_id,
			tahun: '<?=$detail->tahun?>'
		},
		success: function(dt) {
			if (dt.status == 'success')
			{
				$("#biaya-harian-"+idDiv).val(toRp(dt.data['nominal'] * 1));
			}
			else
			{
				$("#biaya-harian-"+idDiv).val(0);
			}
			hitungHarian(idDiv);
		},
	});
}

function get_mapping_spj_kategori(spj_jenis_id, idDiv)
{
	var html = '<option value="">Pilih Kategori SPJ</option>';
	$.ajax({
		type: "POST",
		url: "<?php echo site_url('/espj/admin/get_kategori_spj') ?>",
		dataType: "json",
		data: {
			spj_jenis_id: spj_jenis_id
		},
		success: function(json) {
			$.each(json, function(i, value) {
				html += '<option value="' + value.id + '">' + value.nama + '</option>';
			});
			$("#spj-kategori-"+idDiv).html(html);
		},
	});
}

function get_mapping_sbm_kategori_detail(metode_pengeluaran, sbm_kategori_id, idDiv)
{
	var html = '<option value="0">Pilih Komponen</option>';
	$.ajax({
		type: "POST",
		url: "<?php echo site_url('/espj/admin/get_kategori_sbm_detail') ?>",
		dataType: "json",
		data: {
			metode_pengeluaran: metode_pengeluaran,
			sbm_kategori_id: sbm_kategori_id,
		},
		success: function(json) {
			$.each(json, function(i, value) {
				html += '<option value="' + value.id + '">' + value.nama + '</option>';
			});
			$("#sbm-kategori-detail-"+idDiv).html(html);
		},
	});

	if (metode_pengeluaran == '0') {
		$("#sbm-kategori-detail-"+idDiv).show();
	} else {
		$("#sbm-kategori-detail-"+idDiv).hide();
	}
}

	// MAPPING BIAYA TRANSPORTASI
function get_mapping_transportasi(kabkota_id, metode_pengeluaran, idDiv)
{
	$.ajax({
		type: "POST",
		url: "<?php echo site_url('/espj/admin/get_mapping_transportasi') ?>",
		dataType: "json",
		data: {
			kabkota_id: kabkota_id,
			metode_pengeluaran: metode_pengeluaran,
			tahun: '<?=$detail->tahun?>'
		},
		success: function(dt) {
			if (dt.status == 'success')
			{
				$("#biaya-transportasi-"+idDiv).val(toRp(dt.data['nominal'] * 1));
				$("#rincian-transportasi-"+idDiv).val(dt.data['keterangan']);
				$("#keterangan-transportasi-"+idDiv).val('Sesuai SBM');
			}
			else
			{
				$("#biaya-transportasi-"+idDiv).val(0);
				$("#rincian-transportasi-"+idDiv).val('');
				$("#keterangan-transportasi-"+idDiv).val('');
			}
			hitungTransportasi(idDiv);
		},
	});
}

	// TRANSPORTASI
function hitungTransportasi(id) {
	var hari_transportasi   = $("#hari-transportasi-"+id).val().replace(/\./g, "") * 1;
	var biaya_transportasi  = $("#biaya-transportasi-"+id).val().replace(/\./g, "") * 1;
	var jumlah_transportasi = $("#jumlah-transportasi-"+id).val(toRp(hari_transportasi * biaya_transportasi));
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

	//HARIAN
function hitungHarian(id) {
	var hari_harian   = $("#hari-harian-"+id).val().replace(/\./g, "") * 1;
	var biaya_harian  = $("#biaya-harian-"+id).val().replace(/\./g, "") * 1;
	var jumlah_harian = $("#jumlah-harian-"+id).val(toRp(hari_harian * biaya_harian));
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

	//PENGINAPAN
function hitungPenginapan(id) {
	var hari_penginapan   = $("#hari-penginapan-"+id).val().replace(/\./g, "") * 1;
	var biaya_penginapan  = $("#biaya-penginapan-"+id).val().replace(/\./g, "") * 1;
	var jumlah_penginapan = $("#jumlah-penginapan-"+id).val(toRp(hari_penginapan * biaya_penginapan));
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

	//REPRESENTASI
function hitungRepresentasi(id) {
	var hari_representasi   = $("#hari-representasi-"+id).val().replace(/\./g, "") * 1;
	var biaya_representasi  = $("#biaya-representasi-"+id).val().replace(/\./g, "") * 1;
	var jumlah_representasi = $("#jumlah-representasi-"+id).val(toRp(hari_representasi * biaya_representasi));
	hitungTotalRepresentasi();
}

function hitungTotalRepresentasi() {
	var total = 0;
	var cusid_ele = document.getElementsByClassName('jumlah-representasi');
	for (var i = 0; i < cusid_ele.length; ++i) {
		if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
			total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
	}
	document.getElementById('total-representasi').value=toRp(total);
	hitungTotalALL();
}

	//UANG MUKA PANJER
function hitungPanjer(id) {
	var hari_panjer   = $("#hari-panjer-"+id).val().replace(/\./g, "") * 1;
	var biaya_panjer  = $("#biaya-panjer-"+id).val().replace(/\./g, "") * 1;
	var jumlah_panjer = $("#jumlah-panjer-"+id).val(toRp(hari_panjer * biaya_panjer));
	hitungTotalPanjer();
}

function hitungTotalPanjer() {
	var total = 0;
	var cusid_ele = document.getElementsByClassName('jumlah-panjer');
	for (var i = 0; i < cusid_ele.length; ++i) {
		if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
			total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
	}
	document.getElementById('total-panjer').value=toRp(total);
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

function deleteCost(kategori, trdel)
{
	if ($('#form-'+kategori+' table tr').length > 1) {
		if (trdel.find('.brincian').val()) {
			var setuju = confirm('Anda Yakin Menghapus Data?');
			if (setuju == true) {
				trdel.closest("tr").remove();
				nomorCost(kategori);
				hitungTotalTransportasi();
				hitungTotalHarian();
				hitungTotalPenginapan();
				hitungTotalRepresentasi();
				hitungTotalPanjer();
			}
		} else {
			trdel.closest("tr").remove();
			nomorCost(kategori);
			hitungTotalTransportasi();
			hitungTotalHarian();
			hitungTotalPenginapan();
			hitungTotalRepresentasi();
			hitungTotalPanjer();
		}
	}
}

function nomorCounter()
{
	$('#form-peserta table tr td.countrow').each(function(index) {
		var rowIndex = $(this).parent().index('#form-peserta table tr');
		$(this).html(rowIndex + 1);
	});
}

function nomorCost(kategori)
{
	$('#form-'+kategori+' table tr td.countrow-'+kategori).each(function(index) {
		var rowIndex = $(this).parent().index('#form-'+kategori+' table tr');
		$(this).html(rowIndex+'.');
	});
}

function toRp(angka){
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
</script>
