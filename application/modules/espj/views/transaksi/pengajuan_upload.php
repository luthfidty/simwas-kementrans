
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
	dl, ol, ul {
		padding-left: 1rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	.tr-spj:hover {
		background: #42DCA3;
		cursor: pointer;
		color: white;
		font-weight: 800;
	}
	.tr-spj {
		background: aliceblue;
		cursor: pointer;
	}
	.bukti-spj {
		border-bottom: 1px dashed #b2b2b2;
	}
	.bukti-spj:hover {
		background: aliceblue;
		cursor: pointer;
	}
	.card-primary.card-outline-tabs>.card-header a.active {
		color: #212529;
		border-top: 3px solid #212529;
		font-weight: 800;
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

	.form-control-xs {
		height: calc(1.4125rem);
    padding: 0.15rem 0.15rem;
    font-size: 10px;
		font-weight: 800;
    line-height: 1.5;
    border-radius: 0.2rem;
	}
</style>
<section class="content ffRoboto fw200">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="card shadow-none box-border">
					<div class="card-header">
						<h3 class="card-title fs14 mt-2"><i class="fa fa-info mr-1 fcred"></i> Silahkan unggah bukti dukung masing-masing pertanggungjawaban dibawah ini.</h3>
					</div>
					<div class="card-body fs14 content-list pb-0" style="overflow: auto;">
						<div class="form-group row mb-0">
							<label class="col-sm-2">Tahun Anggaran</label>
							<div class="col-sm-2">
								<p class="fcgrey fw200"><?=$header->tahun_anggaran?></p>
							</div>
						</div>
						<div class="form-group row mb-0">
							<label class="col-sm-2">Kode Pengajuan</label>
							<div class="col-sm-4">
								<p class="fcgrey fw200"><?=$header->kode_pengajuan?></p>
							</div>
						</div>
						<div class="form-group row mb-2">
							<label class="col-sm-2">Uraian SPJ</label>
							<div class="col-sm-10">
								<p class="fcgrey fw200"><?=$header->uraian?></p>
							</div>
						</div>
						<div class="form-group row mb-3">
							<label class="col-sm-2">Tanggal Pelaksanaan</label>
							<div class="col-sm-9" style="align-self: center;"><button type="button" class="btn btn-sm btn-tool fcdarkblue" style="background: #e8e8e8;"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></button></div>
						</div>
						<div class="form-group row mb-0">
							<label class="col-sm-2">Angkutan Transportasi</label>
							<div class="col-sm-4">
								<p class="fcgrey fw200"><?=$detail_pelaksana->angkutan?></p>
							</div>
						</div>
						<div class="form-group row mb-0">
							<label class="col-sm-2">Lokasi Tujuan</label>
							<div class="col-sm-3">
								<?php
								if ($detail->jenis_perjadin == 1)
								{
									?>
									<p class="fcgrey fw200"><?=$detail_pelaksana->negara_nama?></p>
									<?php
								}
								else
								{
									?>
									<p class="fcgrey fw200"><?=$detail_pelaksana->provinsi?><?php if ($detail_pelaksana->kabkota != '') { echo ", ".$detail_pelaksana->kabkota; } ?></p>
									<?php
								}
								?>
							</div>
						</div>
						<div class="form-group row mb-2">
							<div class="col-sm-12">
								<?php
								if ($detail_pelaksana)
								{
									$sub_total     = $transportasi->sub_total + $harian->sub_total + $penginapan->sub_total + $representasi->sub_total;
									$ttransportasi = $transportasi->sub_total;
									$tharian       = $harian->sub_total;
									$tpenginapan   = $penginapan->sub_total;
									$trepresentasi = $representasi->sub_total;
									$tsubtotal     = $sub_total;
									?>
									<table class="table table-sm table-bordered mb-0 fs14" style="border: 1px solid #42DCA3;">
										<tr style="background: #eee;" class="fw600">
											<td align="center" colspan="5"><b>INFO PENGAJUAN SPJ a.n <?=strtoupper($detail_pelaksana->nama)?> - <span class="fw800 fcorange"><?=$header->kode_pengajuan?></span></b></td>
										</tr>
										<tr>
											<td colspan="5" class="p-0">
												<table class="table table-bordered mb-0">
													<tr>
														<td width="20%">Jenis Angkutan</td>
														<td width="1%">:</td>
														<td><?=$detail_pelaksana->angkutan?></td>
													</tr>
													<tr>
														<td width="20%">Tanggal Pelaksanaan</td>
														<td width="1%">:</td>
														<td>
															<?=$tanggal_pelaksanaan_tugas?> <?php if ($detail_pelaksana->date == null) { echo "(0 Hari)"; } else { echo "(<b class='fw800 fcgreen open-tanggal' id='".$detail_pelaksana->id."' title='Klik untuk melihat rincian'>".COUNT(explode(',', $detail_pelaksana->date))." Hari</b>)"; } ?>
															<div id="space-<?=$detail_pelaksana->id?>" style="display: none;">
																<span><b class="fw800">Rincian Tanggal</b> : <i>(<?=$detail_pelaksana->date?>)</i></span>
															</div>
														</td>
													</tr>
													<tr>
														<td width="20%">Lokasi Tujuan</td>
														<td width="1%">:</td>
														<td>
															<?php
															if ($detail->jenis_perjadin == 1)
															{
																?>
																<i class="fa fa-map-marker fcred mr-1"></i><?=$detail_pelaksana->negara_nama?>
																<?php
															}
															else
															{
																?>
																<i class="fa fa-map-marker fcred mr-1"></i><?=$detail_pelaksana->provinsi?><?php if ($detail_pelaksana->kabkota != '') { echo ", ".$detail_pelaksana->kabkota; } ?>
																<?php
															}
															?>
														</td>
													</tr>
													<tr>
														<td width="20%">Visum</td>
														<td width="1%">:</td>
														<td>
															<?php
															if ($lampiran_visum)
															{
																foreach ($lampiran_visum as $row)
																{
																	?>
																	<div style="display:block;">
																		<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
																			<i class="fa fa-vimeo"></i> <span class="fw800"><?=$row->file_pendukung?></span>
																			<?php
																			if (trim($row->keterangan) != '')
																			{
																				echo '<span class="fcgrey">(<i>'.$row->keterangan.'</i>)</span>';
																			}
																			?>
																		</a>
																		<select name="bukti_fisik" id="<?=$row->id?>" class="ubah-bukti form-control form-control-xs" style="width: auto;display: initial;color: #3f51b5;border: 1px solid #3f51b5;">
																			<option value="0" <?php if ($row->jenis == '0') echo 'selected'; ?>>SOFTFILE</option>
																			<option value="1" <?php if ($row->jenis == '1') echo 'selected'; ?>>HARDFILE</option>
																		</select>
																		<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_lampiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id).'/'.base64_encode($row->id)?>" class="float-right mr-2" onclick="return confirm('Apakah anda yakin akan menghapus visum ini?');" title="Hapus Visum"><i class="fa fa-trash fcred"></i></a>
																	</div>
																	<?php
																}
															}
															else
															{
																?>
																<button type="button" id="VISUM" class="btn btn-primary btn-xs upload-visum" title="Upload Visum"><b>Upload Visum <i class="fa fa-vimeo"></i></b></button>
																<?php
															}
															?>
														</td>
													</tr>
												</table>
											</td>
										</tr>
										<tr style="background: #eee;" class="fw600">
											<td align="center" width="1%"><b>NO</b></td>
											<td align="center"><b>RINCIAN</b></td>
											<td align="center"><b>JUMLAH</b></td>
											<td align="center"><b>KETERANGAN</b></td>
											<td align="center">
												<!-- <a id="ALL" class="btn btn-default btn-xs upload-all" title="Upload Keseluruhan Bukti Pertanggungjawaban"><i class="fa fa-upload"></i></a> -->
											</td>
										</tr>
										<?php
										$tdaftar_transportasi = 0;
										if ($daftar_transportasi)
										{
											?>
											<tr class="fw600">
												<td>A.</td>
												<td colspan="4">BIAYA TRANSPORTASI</td>
											</tr>
											<?php
											$no = 1;
											foreach ($daftar_transportasi as $row)
											{
												$tdaftar_transportasi += $row->total;
												$lampiran_transportasi = $this->spj_model->get_bukti_spj_pelaksana_detail($row->id);
												?>
												<tr class="tr-spj">
													<td align="center"><?=$no++?></td>
													<td><?=$row->rincian?></td>
													<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row->total)?></span></td>
													<td width="18%" align="center"><?=$row->keterangan?></td>
													<td width="1%" align="center">
														<a id="<?=$row->id?>" class="btn btn-default btn-xs upload-transportasi" title="Upload Bukti Pertanggungjawaban"><i class="fa fa-upload" style="color:black !important;"></i></a>
													</td>
												</tr>
												<?php
												if ($lampiran_transportasi)
												{
													?>
													<tr>
														<td align="center">&nbsp;</td>
														<td colspan="4" class="p-0">
															<ul class="m-0 pl-4">
																<?php
																foreach ($lampiran_transportasi as $row)
																{
																	?>
																	<li class="bukti-spj">
																		<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
																			<span class="fw800"><?=$row->file_pendukung?></span>
																			<?php
																			if (trim($row->keterangan) != '')
																			{
																				echo '<span class="fcgrey">(<i>'.$row->keterangan.'</i>)</span>';
																			}
																			?>
																		</a>
																		<select name="bukti_fisik" id="<?=$row->id?>" class="ubah-bukti form-control form-control-xs" style="width: auto;display: initial;color: #3f51b5;border: 1px solid #3f51b5;">
																			<option value="0" <?php if ($row->jenis == '0') echo 'selected'; ?>>SOFTFILE</option>
																			<option value="1" <?php if ($row->jenis == '1') echo 'selected'; ?>>HARDFILE</option>
																		</select>
																		<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_lampiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id).'/'.base64_encode($row->id)?>" class="float-right mr-2" onclick="return confirm('Apakah anda yakin akan menghapus lampiran ini?');" title="Hapus Bukti SPJ"><i class="fa fa-trash fcred"></i></a>
																	</li>
																	<?php
																}
																?>
															</ol>
														</td>
													</tr>
													<?php
												}
											}
										}
										?>
										<?php
										$tdaftar_harian = 0;
										if ($daftar_harian)
										{
											?>
											<tr class="fw600">
												<td>B.</td>
												<td colspan="4">UANG HARIAN</td>
											</tr>
											<?php
											$no = 1;
											foreach ($daftar_harian as $row)
											{
												$tdaftar_harian += $row->total;
												$lampiran_harian = $this->spj_model->get_bukti_spj_pelaksana_detail($row->id);
												?>
												<tr class="tr-spj">
													<td align="center"><?=$no++?></td>
													<td><span class="ml-1"><?=rupiah($row->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah($row->nominal)?></td>
													<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row->total)?></span></td>
													<td width="18%" align="center"><?=ucwords(strtolower($row->kategori_spj))?></td>
													<td width="1%" align="center">
														<!-- <a id="<?=$row->id?>" class="btn btn-default btn-xs upload-harian" title="Upload Bukti Pertanggungjawaban"><i class="fa fa-upload" style="color:black !important;"></i></a> -->
													</td>
												</tr>
												<?php
												if ($lampiran_harian)
												{
													?>
													<tr>
														<td align="center">&nbsp;</td>
														<td colspan="4" class="p-0">
															<ul class="m-0 pl-4">
																<?php
																foreach ($lampiran_harian as $row)
																{
																	?>
																	<li class="bukti-spj">
																		<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
																			<span class="fw800"><?=$row->file_pendukung?></span>
																			<?php
																			if (trim($row->keterangan) != '')
																			{
																				echo '<span class="fcgrey">(<i>'.$row->keterangan.'</i>)</span>';
																			}
																			?>
																		</a>
																		<select name="bukti_fisik" id="<?=$row->id?>" class="ubah-bukti form-control form-control-xs" style="width: auto;display: initial;color: #3f51b5;border: 1px solid #3f51b5;">
																			<option value="0" <?php if ($row->jenis == '0') echo 'selected'; ?>>SOFTFILE</option>
																			<option value="1" <?php if ($row->jenis == '1') echo 'selected'; ?>>HARDFILE</option>
																		</select>
																		<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_lampiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id).'/'.base64_encode($row->id)?>" class="float-right mr-2" onclick="return confirm('Apakah anda yakin akan menghapus lampiran ini?');" title="Hapus Bukti SPJ"><i class="fa fa-trash fcred"></i></a>
																	</li>
																	<?php
																}
																?>
															</ol>
														</td>
													</tr>
													<?php
												}
											}
										}
										?>
										<?php
										$tdaftar_penginapan = 0;
										if ($daftar_penginapan)
										{
											?>
											<tr class="fw600">
												<td>C.</td>
												<td colspan="4">BIAYA PENGINAPAN</td>
											</tr>
											<?php
											$no = 1;
											foreach ($daftar_penginapan as $row)
											{
												$tdaftar_penginapan += $row->total;
												$lampiran_penginapan = $this->spj_model->get_bukti_spj_pelaksana_detail($row->id);
												?>
												<tr class="tr-spj">
													<td align="center"><?=$no++?></td>
													<td><span class="ml-1"><?=rupiah($row->jumlah_hari)?></span> <span class="mr-1 ml-1">Malam</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah($row->nominal)?></td>
													<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row->total)?></span></td>
													<td width="18%" align="center"><?=$row->keterangan?></td>
													<td width="1%" align="center">
														<a id="<?=$row->id?>" class="btn btn-default btn-xs upload-penginapan" title="Upload Bukti Pertanggungjawaban"><i class="fa fa-upload" style="color:black !important;"></i></a>
													</td>
												</tr>
												<?php
												if ($lampiran_penginapan)
												{
													?>
													<tr>
														<td align="center">&nbsp;</td>
														<td colspan="4" class="p-0">
															<ul class="m-0 pl-4">
																<?php
																foreach ($lampiran_penginapan as $row)
																{
																	?>
																	<li class="bukti-spj">
																		<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
																			<span class="fw800"><?=$row->file_pendukung?></span>
																			<?php
																			if (trim($row->keterangan) != '')
																			{
																				echo '<span class="fcgrey">(<i>'.$row->keterangan.'</i>)</span>';
																			}
																			?>
																		</a>
																		<select name="bukti_fisik" id="<?=$row->id?>" class="ubah-bukti form-control form-control-xs" style="width: auto;display: initial;color: #3f51b5;border: 1px solid #3f51b5;">
																			<option value="0" <?php if ($row->jenis == '0') echo 'selected'; ?>>SOFTFILE</option>
																			<option value="1" <?php if ($row->jenis == '1') echo 'selected'; ?>>HARDFILE</option>
																		</select>
																		<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_lampiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id).'/'.base64_encode($row->id)?>" class="float-right mr-2" onclick="return confirm('Apakah anda yakin akan menghapus lampiran ini?');" title="Hapus Bukti SPJ"><i class="fa fa-trash fcred"></i></a>
																	</li>
																	<?php
																}
																?>
															</ol>
														</td>
													</tr>
													<?php
												}
											}
										}
										?>
										<?php
										$tdaftar_representasi = 0;
										if ($daftar_representasi)
										{
											?>
											<tr class="fw600">
												<td>D.</td>
												<td colspan="4">UANG REPRESENTASI</td>
											</tr>
											<?php
											$no = 1;
											foreach ($daftar_representasi as $row)
											{
												$tdaftar_representasi += $row->total;
												$lampiran_representasi = $this->spj_model->get_bukti_spj_pelaksana_detail($row->id);
												?>
												<tr class="tr-spj">
													<td align="center"><?=$no++?></td>
													<td><span class="ml-1"><?=rupiah($row->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah($row->nominal)?></td>
													<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row->total)?></span></td>
													<td width="18%" align="center"><?=$row->keterangan?></td>
													<td width="1%" align="center">
														<a id="<?=$row->id?>" class="btn btn-default btn-xs upload-representasi" title="Upload Bukti Pertanggungjawaban"><i class="fa fa-upload" style="color:black !important;"></i></a>
													</td>
												</tr>
												<?php
												if ($lampiran_representasi)
												{
													?>
													<tr>
														<td align="center">&nbsp;</td>
														<td colspan="4" class="p-0">
															<ul class="m-0 pl-4">
																<?php
																foreach ($lampiran_representasi as $row)
																{
																	?>
																	<li class="bukti-spj">
																		<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
																			<span class="fw800"><?=$row->file_pendukung?></span>
																			<?php
																			if (trim($row->keterangan) != '')
																			{
																				echo '<span class="fcgrey">(<i>'.$row->keterangan.'</i>)</span>';
																			}
																			?>
																		</a>
																		<select name="bukti_fisik" id="<?=$row->id?>" class="ubah-bukti form-control form-control-xs" style="width: auto;display: initial;color: #3f51b5;border: 1px solid #3f51b5;">
																			<option value="0" <?php if ($row->jenis == '0') echo 'selected'; ?>>SOFTFILE</option>
																			<option value="1" <?php if ($row->jenis == '1') echo 'selected'; ?>>HARDFILE</option>
																		</select>
																		<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_lampiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id).'/'.base64_encode($row->id)?>" class="float-right mr-2" onclick="return confirm('Apakah anda yakin akan menghapus lampiran ini?');" title="Hapus Bukti SPJ"><i class="fa fa-trash fcred"></i></a>
																	</li>
																	<?php
																}
																?>
															</ul>
														</td>
													</tr>
													<?php
												}
											}
										}
										?>
										<?php
										$tdaftar_uangmuka = 0;
										if ($daftar_uangmuka)
										{
											?>
											<tr class="fw600">
												<td>E.</td>
												<td colspan="4">UANG MUKA (PANJER)</td>
											</tr>
											<?php
											$no = 1;
											foreach ($daftar_uangmuka as $row)
											{
												$tdaftar_uangmuka += $row->total;
												$lampiran_uangmuka = $this->spj_model->get_bukti_spj_pelaksana_detail($row->id);
												?>
												<tr class="tr-spj">
													<td align="center"><?=$no++?></td>
													<td><?=$row->rincian?></td>
													<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row->total)?></span></td>
													<td width="18%" align="center"><?=$row->keterangan?></td>
													<td width="1%" align="center">
														<a id="<?=$row->id?>" class="btn btn-default btn-xs upload-uangmuka" title="Upload Bukti Pertanggungjawaban"><i class="fa fa-upload" style="color:black !important;"></i></a>
													</td>
												</tr>
												<?php
												if ($lampiran_uangmuka)
												{
													?>
													<tr>
														<td align="center">&nbsp;</td>
														<td colspan="4" class="p-0">
															<ul class="m-0 pl-4">
																<?php
																foreach ($lampiran_uangmuka as $row)
																{
																	?>
																	<li class="bukti-spj">
																		<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
																			<span class="fw800"><?=$row->file_pendukung?></span>
																			<?php
																			if (trim($row->keterangan) != '')
																			{
																				echo '<span class="fcgrey">(<i>'.$row->keterangan.'</i>)</span>';
																			}
																			?>
																		</a>
																		<select name="bukti_fisik" id="<?=$row->id?>" class="ubah-bukti form-control form-control-xs" style="width: auto;display: initial;color: #3f51b5;border: 1px solid #3f51b5;">
																			<option value="0" <?php if ($row->jenis == '0') echo 'selected'; ?>>SOFTFILE</option>
																			<option value="1" <?php if ($row->jenis == '1') echo 'selected'; ?>>HARDFILE</option>
																		</select>
																		<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_lampiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id).'/'.base64_encode($row->id)?>" class="float-right mr-2" onclick="return confirm('Apakah anda yakin akan menghapus lampiran ini?');" title="Hapus Bukti SPJ"><i class="fa fa-trash fcred"></i></a>
																	</li>
																	<?php
																}
																?>
															</ol>
														</td>
													</tr>
													<?php
												}
											}
										}
										?>
										<?php
										$grand_total = $tdaftar_transportasi + $tdaftar_harian + $tdaftar_penginapan + $tdaftar_representasi;
										?>
										<tr>
											<td>&nbsp;</td>
											<td>JUMLAH :</td>
											<td width="15%" class="fw600"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($grand_total)?></span></td>
											<td width="18%" align="center" colspan="2">&nbsp;</td>
										</tr>
										<tr>
											<td>&nbsp;</td>
											<td colspan="4">Terbilang : <i><b class="fw600 fcgreen"><?=terbilang($grand_total)?> Rupiah</b></i></td>
										</tr>
										<?php
										if ($this->auth->user_id() == 582)
										{
											?>
											<tr style="background: #eee;" class="fw600">
												<td colspan="4" align="center"><b>BUKTI LAIN - LAIN</b></td>
												<td><a id="ALL" class="btn btn-default btn-xs upload-all" title="Upload Keseluruhan Bukti Pertanggungjawaban"><i class="fa fa-upload"></i></a></td>
											</tr>
											<?php
											if ($lampiran_all)
											{
												?>
												<tr>
													<td colspan="5" class="p-0">
														<ul class="m-0 pl-4">
															<?php
															foreach ($lampiran_all as $row)
															{
																?>
																<li class="bukti-spj">
																	<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
																		<span class="fw800"><?=$row->file_pendukung?></span>
																		<?php
																		if (trim($row->keterangan) != '')
																		{
																			echo '<span class="fcgrey">(<i>'.$row->keterangan.'</i>)</span>';
																		}
																		?>
																	</a>
																	<select name="bukti_fisik" id="<?=$row->id?>" class="ubah-bukti form-control form-control-xs" style="width: auto;display: initial;color: #3f51b5;border: 1px solid #3f51b5;">
																		<option value="0" <?php if ($row->jenis == '0') echo 'selected'; ?>>SOFTFILE</option>
																		<option value="1" <?php if ($row->jenis == '1') echo 'selected'; ?>>HARDFILE</option>
																	</select>
																	<a href="<?=site_url().'espj/transaksi/pengajuan_hapus_lampiran/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($pelaksana_id).'/'.base64_encode($row->id)?>" class="float-right mr-2" onclick="return confirm('Apakah anda yakin akan menghapus lampiran ini?');" title="Hapus Bukti SPJ"><i class="fa fa-trash fcred"></i></a>
																</li>
																<?php
															}
															?>
														</ul>
													</td>
												</tr>
												<?php
											}
											else
											{
												?>
												<tr>
													<td colspan="5" align="center" class="p-0">
														<i class="fcgrey">Tidak ada lampiran</i>
													</td>
												</tr>
												<?php
											}
										}
										?>
									</table>
									<?php
								}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="row">
					<div class="col-12">
						<span class="fw800 fs14"><i class="fa fa-user-o fcgreen mr-1 fs12"></i> Pelaksana</span>
						<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;display: block;">
							<img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm">
							<span class="fcgreen fw600 fs14 ml-1" style="width:fit-content;"><?=$detail_pelaksana->nama?></span>
						</div>
					</div>
					<div class="col-12">
						<span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
						<div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;display: flow-root;">
							<span class="fcgrey fs14 float-left">Transportasi</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah($transportasi->sub_total)?></span>
							<br>
							<span class="fcgrey fs14 float-left">Uang Harian</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah($harian->sub_total)?></span>
							<br>
							<span class="fcgrey fs14 float-left">Biaya Penginapan</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah($penginapan->sub_total)?></span>
							<br>
							<span class="fcgrey fs14 float-left">Uang Representasi</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah($representasi->sub_total)?></span>
						</div>
						<div class="card p-2 mb-2" style="border: 1px dashed green;background: aliceblue;box-shadow: none;">
							<span class="fcgreen" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b class="float-right"><?=rupiah($ttransportasi + $tharian + $tpenginapan + $trepresentasi)?></b></span>
						</div>
					</div>
					<div class="col-12">
						<div class="row">
							<div class="col-sm-12">
								<button class="btn btn-sm bg-orange action-kembali mb-3 mt-2 fw800" type="button" value="kembali" name="kembali" style="width: 100%;color: white!important;">Kembali</button>
							</div>
						</div>
					</div>
					<div class="col-12">
						<div class="row">
							<div class="col-sm-12">
								<button class="btn btn-sm btn-outline-warning btn-block action-monitoring-bukti mb-3 fw800 fcorange" type="button" value="bukti_fisik" name="bukti_fisik">Monitoring Bukti Fisik</button>
							</div>
						</div>
					</div>
					<?php
					if ($detail)
					{
						?>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-dot-circle-o fcgreen mr-1"></i> Nomor Surat Tugas</span>
							<div class="card p-2 mt-1 shadow-none box-border">
								<span class="fcgrey fs14"><a class="open-st fw800" style="cursor: pointer;color: green;"><?=$detail->nomor_st?></a></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-building-o fcgreen mr-1"></i> Satuan Kerja</span>
							<div class="card p-2 mt-1 shadow-none box-border">
								<span class="fcgrey fs14"><?=$detail->pelaksana?></span>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fas fa-tags fcgreen mr-1 fs12"></i> Tipe Penugasan</span>
							<div class="card p-2 mt-1 shadow-none box-border">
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
														<span class="fcgrey fw200"><?=$detail->tugas?></span>
													</div>
												</div>
											</button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-12">
							<span class="fw800 fs14"><i class="fa fa-bullseye fcgreen mr-1 fs12"></i> Status Laporan</span>
							<div class="card shadow-none box-border p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
								<span class="fw800" style="color: <?=$status_laporan_color?>;font-family: 'Source Sans Pro';text-align-last: center;font-size: 20px;"><?=$status_laporan?></span>
							</div>
							<div class="card card-primary card-outline card-outline-tabs mt-1 fs14" style="box-shadow: none;border: 2px solid #dee2e6;">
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
						<?php
					}
					?>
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
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		// OPEN RINCIAN TANGGAL
		$('body').on('click', '.open-tanggal', function() {
			var spj_pelaksana_id = $(this).attr("id");
			$('#space-'+spj_pelaksana_id).show();
		});

		$('body').on('change', '.ubah-bukti', function() {
			var id = $(this).attr("id");
			var jenis = $(this).val();
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/change_jenis_lampiran/'+btoa(id)+'/'+btoa(jenis),
				dataType: 'json',
				success: function (data) {
					// alert(data);
				}
			});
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

		$('.action-kembali').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>espj/transaksi/pengajuan_review/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>");
		});

		$('.action-monitoring-bukti').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>espj/transaksi/pengajuan_monitoring_bukti/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/<?=base64_encode($pelaksana_id)?>/<?=base64_encode('ALL')?>");
		});

		$('.upload-visum').bind('click', function(e) {
			e.preventDefault();
			var pelaksana_detail_id = $(this).attr('id');
			upload(pelaksana_detail_id);
		});

		$('.upload-all').bind('click', function(e) {
			e.preventDefault();
			var pelaksana_detail_id = $(this).attr('id');
			upload(pelaksana_detail_id);
		});

		$('.upload-transportasi').bind('click', function(e) {
			e.preventDefault();
			var pelaksana_detail_id = $(this).attr('id');
			upload(pelaksana_detail_id);
		});

		$('.upload-harian').bind('click', function(e) {
			e.preventDefault();
			var pelaksana_detail_id = $(this).attr('id');
			upload(pelaksana_detail_id);
		});

		$('.upload-penginapan').bind('click', function(e) {
			e.preventDefault();
			var pelaksana_detail_id = $(this).attr('id');
			upload(pelaksana_detail_id);
		});

		$('.upload-representasi').bind('click', function(e) {
			e.preventDefault();
			var pelaksana_detail_id = $(this).attr('id');
			upload(pelaksana_detail_id);
		});

		$('.upload-uangmuka').bind('click', function(e) {
			e.preventDefault();
			var pelaksana_detail_id = $(this).attr('id');
			upload(pelaksana_detail_id);
		});

		function upload(pelaksana_detail_id)
		{
			$.ajax({
				url: '<?php echo site_url();?>espj/transaksi/pengajuan_upload_form/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/<?=base64_encode($pelaksana_id)?>/'+btoa(pelaksana_detail_id),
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
	});
</script>
