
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
				if ($detail_pelaksana_narsum)
				{
					?>
					<div class="card">
						<div class="card-header">
							<h3 class="card-title fs14"><i class="fa fa-history mr-1 fcgreen"></i> Daftar pengajuan SPJ narsum yang sudah di buat.</h3>
						</div>
						<div class="card-body fs14 content-list pd0">
							<table class="table table-sm table-bordered" id="datatable" width="100%" style="border:0;">
								<thead>
									<tr>
										<td align="center">No.</td>
										<td align="center">Nama</td>
										<td align="center">Waktu</td>
										<td align="center">Tarif SBM</td>
										<td align="center">Brutto</td>
										<td align="center">PPH</td>
										<td align="center">Nominal PPH</td>
										<td align="center">Netto</td>
									</tr>
								</thead>
								<tbody>
									<?php
									$no_pelaksana = 1;
									$tbrutto      = 0;
									$tnetto       = 0;
									if ($detail_pelaksana_narsum)
									{
										foreach ($detail_pelaksana_narsum as $row)
										{
											$brutto  = $row->tarif_total * 1;
											$netto   = $brutto - ($row->tarif_pph * 1);
											$tbrutto += $brutto;
											$tnetto  += $netto;

											$isignaturecolor = 'fcgreen';
											?>
											<tr>
												<td class="tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
												<td data-toggle="collapse" data-target="#tr-<?=$row->id?>" aria-expanded="false" aria-controls="tr-<?=$row->id?>" class="accordion-toggle"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?=$row->nama?> <?php if ($row->ttd == 1 && $row->ttd_img != '') { echo '<i class="fas fa-signature '.$isignaturecolor.' fw800 fs16 ml-1" title="Sudah Tanda Tangan"></i>'; } ?> <i class="fa fa-caret-down mt-2 fcorange" style="float: right;"></i></td>
												<td align="center" width="6%" class="tvalign"><?=rupiah($row->tarif_jam)?> Jam</td>
												<td align="right" width="13%" class="tvalign"><?=rupiah($row->tarif_nominal)?></td>
												<td align="right" width="13%" class="tvalign fcgreen"><?=rupiah($brutto)?></td>
												<td align="center" width="6%" class="tvalign"><?=rupiah($row->tarif_pph_persentase)?>%</td>
												<td align="right" width="13%" class="tvalign fcred">-<?=rupiah($row->tarif_pph)?></td>
												<td align="right" width="13%" class="tvalign fcgreen"><?=rupiah($netto)?></td>
											</tr>
											<tr>
												<td class="hiddenRow p-0" colspan="8">
													<div class="accordian-body collapse" id="tr-<?=$row->id?>" data-parent="#datatable">
														<table class="table table-sm table-bordered mb-0 fs14" id="tb-detail">
															<tr style="background: #eee;" class="fw600">
																<td align="center" colspan="5"><b>INFO PENGAJUAN SPJ NARASUMBER a.n <?=strtoupper($row->nama)?> - <span class="fw800 fcorange"><?=$header->kode_pengajuan?></span></b></td>
															</tr>
															<tr>
																<td colspan="5" class="p-0">
																	<table class="table mb-0">
																		<tr>
																			<td width="50%" class="p-0">
																				<table class="table mb-0">
																					<tr>
																						<td width="30%">NIP</td>
																						<td width="1%">:</td>
																						<td><?=$row->nip?></td>
																					</tr>
																					<tr>
																						<td width="30%">Nama</td>
																						<td width="1%">:</td>
																						<td><?=$row->nama?></td>
																					</tr>
																					<tr>
																						<td width="30%">Jabatan</td>
																						<td width="1%">:</td>
																						<td><?=$row->jabatan?></td>
																					</tr>
																					<tr>
																						<td width="30%">Pangkat Golongan</td>
																						<td width="1%">:</td>
																						<td><?=$row->pangkat_golongan?></td>
																					</tr>
																					<tr>
																						<td width="30%">Nomor Telp</td>
																						<td width="1%">:</td>
																						<td><?php if ($row->no_telp == '' || $row->no_telp == '0') { echo '-'; } else { echo $row->no_telp; }?></td>
																					</tr>
																					<tr>
																						<td width="30%">Instansi</td>
																						<td width="1%">:</td>
																						<td><?=$row->instansi?></td>
																					</tr>
																				</table>
																			</td>
																			<td width="50%" class="p-0">
																				<table class="table mb-0">
																					<tr>
																						<td width="30%">NPWP</td>
																						<td width="1%">:</td>
																						<td><?=$row->npwp?></td>
																					</tr>
																					<tr>
																						<td width="30%">Bank Tujuan</td>
																						<td width="1%">:</td>
																						<td><?=$row->bank_kode?> - <?=$row->bank_nama?></td>
																					</tr>
																					<tr>
																						<td width="30%">Rekening Tujuan</td>
																						<td width="1%">:</td>
																						<td><?=$row->rekening_no?></td>
																					</tr>
																					<tr>
																						<td width="30%">Rekening Nama</td>
																						<td width="1%">:</td>
																						<td><?=$row->rekening_nama?></td>
																					</tr>
																					<tr>
																						<td width="30%">Email</td>
																						<td width="1%">:</td>
																						<td><?php if ($row->email == '') { echo '-'; } else { echo $row->email; }?></td>
																					</tr>
																					<tr>
																						<td width="30%">Honorarium Narasumber</td>
																						<td width="1%">:</td>
																						<td><?=$row->sbm_honorarium_nama?></td>
																					</tr>
																				</table>
																			</td>
																		</tr>
																	</table>
																</td>
															</tr>
															<tr style="background: #eee;" class="fw600">
																<td align="center" colspan="5"><b>INFO PERHITUNGAN BIAYA SPJ NARASUMBER</span></b></td>
															</tr>
															<tr>
																<td colspan="5" class="p-0">
																	<table class="table mb-0">
																		<tr>
																			<td width="50%" class="p-0">
																				<table class="table mb-0">
																					<tr>
																						<td width="30%">Waktu</td>
																						<td width="1%">:</td>
																						<td><?=$row->tarif_jam?> Jam</td>
																					</tr>
																					<tr>
																						<td width="30%">Tarif Nominal</td>
																						<td width="1%">:</td>
																						<td><?=rupiah($row->tarif_nominal)?> per Jam</td>
																					</tr>
																					<tr>
																						<td width="30%">Tarif Total</td>
																						<td width="1%">:</td>
																						<td><?=rupiah($row->tarif_total)?></td>
																					</tr>
																				</table>
																			</td>
																			<td width="50%" class="p-0">
																				<table class="table mb-0">
																					<tr>
																						<td>Brutto</td>
																						<td width="1%">Rp</td>
																						<td align="right" width="25%"><?=rupiah($row->tarif_total)?></td>
																					</tr>
																					<tr style="border-bottom: 2px solid;">
																						<td>PPh Pasal 21 (Gol. <?=$row->golongan_header?> Tarif <?=$row->tarif_pph_persentase * 1?>%) </td>
																						<td>Rp</td>
																						<td align="right" class="fcred">-<?=rupiah($row->tarif_pph)?></td>
																					</tr>
																					<tr class="fw800 fcgreen">
																						<td>Netto</td>
																						<td>Rp</td>
																						<td align="right"><?=rupiah($row->tarif_total - $row->tarif_pph)?></td>
																					</tr>
																				</table>
																			</td>
																		</tr>
																	</table>
																</td>
															</tr>
															<tr>
																<td colspan="5">Terbilang : <i><b class="fw600 fcgreen"><?=terbilang($netto)?> Rupiah</b></i></td>
															</tr>
														</table>
													</div>
												</td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
											</tr>
											<?php
										}
									}
									?>
								</tbody>
								<tfoot>
									<tr class="fw800">
										<td colspan="2" align="center">Total</td>
										<td align="right"></td>
										<td align="right"></td>
										<td align="right"><?=rupiah($tbrutto)?></td>
										<td align="right"></td>
										<td align="right"></td>
										<td align="right"><?=rupiah($tnetto)?></td>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
					<?php
				}
				?>
				<?php
				if ($error == true)
				{
					?>
					<div class="fs14 alert-warning p-2 fcwhite">
						<b>
							<h5><i class="fa fa-warning"></i> Pesan Kesalahan</h5>
							<ul>
								<li>Pastikan nomor surat tugas sudah sesuai & valid</li>
								<li>Pastikan apakah surat tugas sudah disetujui</li>
								<li>Pastikan anggaran narasumber di set ANGGARAN ITJEN - PERJADIN / ANGGARAN ITJEN - NON PERJADIN</li>
								<li>Pastikan SPD narasumber sudah di terbitkan oleh PPK</li>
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
								<label class="col-sm-2">Narasumber</label>
								<div class="col-sm-4">
									<?= form_dropdown('internal_auditor_id', $list_pelaksana, set_value('internal_auditor_id', isset($default['internal_auditor_id']) ? $default['internal_auditor_id'] : $internal_auditor_id), '', "id='internal_auditor_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
								</div>
							</div>
							<div class="form-group row mb-3">
								<label class="col-sm-2">Uraian SPJ</label>
								<div class="col-sm-10">
									<textarea type="text" class="form-control form-control-sm" name="uraian" placeholder="Uraian SPJ" rows="5" <?php if ($spj) { echo "readonly"; }?>><?php if ($spj) { echo $spj->uraian; } else { echo $detail->judul; }?></textarea>
								</div>
							</div>
							<div class="form-group mb-3 p-2" style="background: #e2e2e2;text-align: center;">
								<h4 class="fs14 fw800 mb-0">Informasi Narasumber</h4>
							</div>
							<div class="row">
								<div class="col-sm-6">
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">NIP</label>
											<div class="col-sm-8">
												<input type="text" id="nip" name="nip" class="form-control form-control-sm" value="<?=$spj_pelaksana->nip?>" placeholder="Nomor Induk Pegawai" required>
											</div>
										</div>
									</div>

									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Nama</label>
											<div class="col-sm-8">
												<input type="text" id="nama" name="nama" class="form-control form-control-sm" value="<?=$spj_pelaksana->nama?>" placeholder="Nama" required>
											</div>
										</div>
									</div>

									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Jabatan</label>
											<div class="col-sm-8">
												<input type="text" id="jabatan" name="jabatan" class="form-control form-control-sm" value="<?=$spj_pelaksana->jabatan?>" placeholder="Jabatan" required>
											</div>
										</div>
									</div>

									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Pangkat Golongan</label>
											<div class="col-sm-4">
												<?= form_dropdown('pangkat_golongan_id', $list_panggol, set_value('pangkat_golongan_id', isset($default['pangkat_golongan_id']) ? $default['pangkat_golongan_id'] : $spj_pelaksana->pangkat_golongan_id), '', "id='pangkat_golongan_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;'") ?>
											</div>
											<div class="col-sm-4">
												<input type="text" id="pangkat_golongan" name="pangkat_golongan" class="form-control form-control-sm" value="<?=$spj_pelaksana->pangkat_golongan?>" placeholder="Pangkat Golongan">
											</div>
										</div>
									</div>

									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Instansi</label>
											<div class="col-sm-8">
												<input type="text" id="instansi" name="instansi" class="form-control form-control-sm" value="<?=$spj_pelaksana->instansi?>" placeholder="Instansi" required>
											</div>
										</div>
									</div>

									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Honorarium Narasumber</label>
											<div class="col-sm-8">
												<?= form_dropdown('sbm_honorarium_narasumber_id', $list_honorarium_narasumber, set_value('sbm_honorarium_narasumber_id', isset($default['sbm_honorarium_narasumber_id']) ? $default['sbm_honorarium_narasumber_id'] : $spj_pelaksana->sbm_honorarium_narasumber_id), '', "id='sbm_honorarium_narasumber_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">NPWP</label>
											<div class="col-sm-8">
												<input type="text" id="npwp" name="npwp" class="form-control form-control-sm" value="<?=$spj_pelaksana->npwp?>" placeholder="Nomor Pokok Wajib Pajak" required>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Bank Tujuan</label>
											<div class="col-sm-8">
												<?= form_dropdown('bank_id', $list_bank, set_value('bank_id', isset($default['bank_id']) ? $default['bank_id'] : $spj_pelaksana->bank_id), '', "id='bank_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Rekening Tujuan</label>
											<div class="col-sm-2">
												<input type="text" id="rekening_kode" name="rekening_kode" class="form-control form-control-sm" value="<?=$spj_pelaksana->kode_bank?>" placeholder="Kode Bank" readonly>
											</div>
											<div class="col-sm-6">
												<input type="text" id="rekening_no" name="rekening_no" class="form-control form-control-sm" value="<?=$spj_pelaksana->rekening_no?>" placeholder="Nomor Rekening Tujuan" required>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Rekening Nama</label>
											<div class="col-sm-8">
												<input type="text" id="rekening_nama" name="rekening_nama" class="form-control form-control-sm" value="<?=$spj_pelaksana->rekening_nama?>" placeholder="Nama Rekening Tujuan" required>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Nomor Telp</label>
											<div class="col-sm-8">
												<input type="text" id="no_telp" name="no_telp" class="form-control form-control-sm" value="<?=$spj_pelaksana->no_telp?>" placeholder="Nomor Telepon">
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Email</label>
											<div class="col-sm-8">
												<input type="email" id="email" name="email" class="form-control form-control-sm" value="<?=$spj_pelaksana->email?>" placeholder="Alamat Email">
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="form-group mb-3 p-2" style="background: #e2e2e2;text-align: center;">
								<h4 class="fs14 fw800 mb-0">Perhitungan Biaya Narasumber</h4>
							</div>
							<div class="row">
								<div class="col-sm-6">
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Waktu</label>
											<div class="col-sm-8">
												<div class="input-group input-group-sm">
													<input type="number" id="tarif_jam" name="tarif_jam" class="form-control form-control-sm" value="<?php if ($spj_pelaksana) { echo $spj_pelaksana->tarif_jam * 1; } else { echo 2; }?>" placeholder="Waktu dalam hitungan Jam" required>
													<span class="input-group-append">
														<button type="button" class="btn btn-default btn-flat">Jam</button>
													</span>
												</div>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Tarif Nominal</label>
											<div class="col-sm-8">
												<div class="input-group input-group-sm">
													<input type="text" alt="integer" id="tarif_nominal" name="tarif_nominal" class="form-control form-control-sm" value="<?=$spj_pelaksana->tarif_nominal * 1?>" placeholder="Tarif Nominal Narasumber" required>
													<span class="input-group-append">
														<button type="button" class="btn btn-default btn-flat">Per Jam</button>
													</span>
												</div>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">Tarif Total</label>
											<div class="col-sm-8">
												<input type="text" alt="integer" id="tarif_total" name="tarif_total" class="form-control form-control-sm" value="<?=$spj_pelaksana->tarif_total * 1?>" placeholder="Tarif Total Narasumber" required readonly>
											</div>
										</div>
									</div>
									<div class="form-group">
										<div class="row">
											<label class="col-sm-4">PPh Pasal 21</label>
											<div class="col-sm-3">
												<div class="input-group input-group-sm">
													<input type="text" id="tarif_pph_persentase" name="tarif_pph_persentase" class="form-control form-control-sm" value="<?=$spj_pelaksana->tarif_pph_persentase * 1?>" placeholder="Persentase PPh" required>
													<span class="input-group-append">
														<button type="button" class="btn btn-default btn-flat">%</button>
													</span>
												</div>
											</div>
											<div class="col-sm-5">
												<input type="text" alt="integer" id="tarif_pph" name="tarif_pph" class="form-control form-control-sm" value="<?=$spj_pelaksana->tarif_pph * 1?>" placeholder="Tarif PPh" required readonly>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-6">
									<table class="table table-sm">
										<tr>
											<td>Brutto</td>
											<td width="1%">Rp</td>
											<td align="right" width="25%"><span id="brutto_total"><?=rupiah($spj_pelaksana->tarif_total)?></span></td>
										</tr>
										<tr style="border-bottom: 2px solid;">
											<td>PPh Pasal 21 <span id="pph_golongan"><?php if ($spj_pelaksana) { echo '(Gol. '.$spj_pelaksana->golongan.' Tarif '.($spj_pelaksana->tarif_pph_persentase * 1).'%)'; } ?></span></td>
											<td>Rp</td>
											<td align="right"><span id="pph_total"><?=rupiah($spj_pelaksana->tarif_pph)?></span></td>
										</tr>
										<tr>
											<td>Netto</td>
											<td>Rp</td>
											<td align="right"><span id="netto_total"><?=rupiah($spj_pelaksana->tarif_total - $spj_pelaksana->tarif_pph)?></span></td>
										</tr>
									</table>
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
								<input type="hidden" name="internal_id" value="<?=$internal_id?>">
								<input type="hidden" name="spj_id" value="<?=$spj_id?>">
								<input type="hidden" name="spj_pelaksana_id" value="<?=$spj_pelaksana_id?>">
								<span class="fcgreen fs20" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b id="grandtotal" class="float-right"><?=rupiah($subtotal_transportasi + $subtotal_harian + $subtotal_penginapan + $subtotal_representasi)?></b></span>
							</div>
						</div>
						<div class="col-12">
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

		// GET DATA NARSUM
		<?php
		if ($internal_auditor_id != '')
		{
			?>
			var internal_auditor_id = '<?=$internal_auditor_id?>';
			// getNarasumber(internal_auditor_id);
			<?php
		}
		?>

		$('body').on('change', '#internal_auditor_id', function() {
			var internal_auditor_id = $(this).val();
			getNarasumber(internal_auditor_id);
		});

		// GET DATA PANGKAT GOLONGAN
		$('body').on('change', '#pangkat_golongan_id', function() {
			var pangkat_golongan_id = $(this).val();
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/espj/admin/get_data_panggol') ?>",
				dataType: "json",
				data: {
					pangkat_golongan_id: pangkat_golongan_id
				},
				success: function(dt) {
					if (dt.status == 'success')
					{
						$('#tarif_pph_persentase').val(dt.data['pph21']);
						$('#pph_golongan').html('(Gol. '+dt.data['header']+' Tarif '+dt.data['pph21']+'%)');
						$('#pangkat_golongan').val(dt.data['pangkat']+' - '+dt.data['golongan']);
						$('#pangkat_golongan').focus();
						hitungTotalALL();
					}
				},
			});
		});

		// GET DATA HONORARIUM NARASUMBER
		$('body').on('change', '#sbm_honorarium_narasumber_id', function() {
			var sbm_honorarium_narasumber_id = $(this).val();
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/espj/admin/get_data_honorarium_narasumber') ?>",
				dataType: "json",
				data: {
					sbm_honorarium_narasumber_id: sbm_honorarium_narasumber_id
				},
				success: function(dt) {
					if (dt.status == 'success')
					{
						$('#tarif_nominal').val(toRp(dt.data['tarif'] * 1));
						hitungTotalALL();
					}
				},
			});
		});

		// GET DATA BANK
		$('body').on('change', '#bank_id', function() {
			var bank_id = $(this).val();
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/espj/admin/get_data_bank') ?>",
				dataType: "json",
				data: {
					bank_id: bank_id
				},
				success: function(dt) {
					if (dt.status == 'success')
					{
						$('#rekening_kode').val(dt.data['kode']);
						$('#rekening_no').focus();
					}
				},
			});
		});

		// PERHITUNGAN
		$('body').on('keyup change', '#tarif_jam', function() {
			hitungTotalALL();
		});

		$('body').on('keyup change', '#tarif_nominal', function() {
			hitungTotalALL();
		});

		$('body').on('keyup change', '#tarif_pph_persentase', function() {
			hitungTotalALL();
		});
	});

	// PERHITUNGAN KESELURUHAN PENGAJUAN
	function hitungTotalALL() {
		var tarif_jam            = $('#tarif_jam').val();
		var tarif_nominal        = $("#tarif_nominal").val().replace(/\./g, "") * 1;
		var tarif_total          = tarif_jam * tarif_nominal;
		var tarif_pph_persentase = $('#tarif_pph_persentase').val();
		var tarif_pph            = (tarif_pph_persentase / 100) * tarif_total;

		$('#tarif_total').val(toRp(tarif_total));
		$('#tarif_pph').val(toRp(tarif_pph));

		$('#grandtotal').html(toRp(tarif_total));
		$('#brutto_total').html(toRp(tarif_total));
		$('#pph_total').html(toRp(tarif_pph));
		$('#netto_total').html(toRp(tarif_total - tarif_pph));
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

	// GET DATA NARSUM
	function getNarasumber(internal_auditor_id)
	{
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/espj/admin/get_data_narasumber') ?>",
			dataType: "json",
			data: {
				internal_auditor_id: internal_auditor_id
			},
			success: function(dt) {
				if (dt.status == 'success') {
					if (dt.data['eksternal_nip'] != '') {
						$('#nip').val(dt.data['eksternal_nip']);
					}
					if (dt.data['eksternal_nama'] != '') {
						$('#nama').val(dt.data['eksternal_nama']);
						$('#rekening_nama').val(dt.data['eksternal_nama']);
					}
					if (dt.data['eksternal_jabatan'] != '') {
						$('#jabatan').val(dt.data['eksternal_jabatan']);
					} else {
						if (dt.master['jabatan'] != '') {
							$('#jabatan').val(dt.master['jabatan']);
						}
					}
					if (dt.data['eksternal_panggol'] != '') {
						$('#pangkat_golongan').val(dt.data['eksternal_panggol']);
					} else {
						if (dt.master['pangkat_golongan'] != '') {
							$('#pangkat_golongan').val(dt.master['pangkat_golongan']);
						}
					}
					if (dt.data['eksternal_instansi'] != '') {
						$('#instansi').val(dt.data['eksternal_instansi']);
					} else {
						if (dt.master['instansi'] != '') {
							$('#instansi').val(dt.master['instansi']);
						}
					}
					if (dt.master['npwp'] != '') {
						$('#npwp').val(dt.master['npwp']);
					}
					if (dt.master['bank_id'] != '') {
						$('#bank_id').val(dt.master['bank_id']);
						$('#bank_id').change();
					}
					if (dt.master['rekening_no'] != '') {
						$('#rekening_no').val(dt.master['rekening_no']);
					}
					if (dt.master['rekening_kode'] != '') {
						$('#rekening_kode').val(dt.master['rekening_kode']);
					}
					if (dt.master['rekening_nama'] != '') {
						$('#rekening_nama').val(dt.master['rekening_nama']);
					}
					if (dt.master['telepon_no'] != '') {
						$('#no_telp').val(dt.master['telepon_no']);
					}
					if (dt.master['email'] != '') {
						$('#email').val(dt.master['email']);
					}
				}
				else
				{
					$('#nip').val('');
					$('#nama').val('');
					$('#rekening_nama').val('');
					$('#jabatan').val('');
					$('#pangkat_golongan').val('');
					$('#instansi').val('');
					$('#npwp').val('');
					$('#rekening_no').val('');
					$('#rekening_kode').val('');
					$('#rekening_nama').val('');
					$('#no_telp').val('');
					$('#email').val('');
				}
			},
		});
	}
</script>
