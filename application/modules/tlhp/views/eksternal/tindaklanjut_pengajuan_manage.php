<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<?php
$list_currency = array(
	'IDR' => 'IDR',
	'USD' => 'USD',
	'SGD' => 'SGD',
	'JPY' => 'JPY',
);

$optStatus = array(
	'4' => 'Sesuai',
	'2' => 'Belum Sesuai',
	'0' => 'Belum Ditindaklanjuti',
	'3' => 'Tidak Dapat Ditindaklanjuti',
);

if ($detail->status_itjen == 0)
{
	$val_tl_status_itjen = 0;
}
else if ($detail->status_itjen == 1)
{
	$val_tl_status_itjen = 0;
}
else if ($detail->status_itjen == 2)
{
	$val_tl_status_itjen = 2;
}
else if ($detail->status_itjen == 3)
{
	$val_tl_status_itjen = 3;
}
else if ($detail->status_itjen == 4)
{
	$val_tl_status_itjen = 4;
}
else
{
	$val_tl_status_itjen = 0;
}

function custom_echo($x, $length)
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
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content ffRoboto">
			<div class="modal-header">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body fs14">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<div class="card card-info card-outline card-outline-tabs shadow-none border" style="margin: 0px;">
							<div class="card-header p-0 border-bottom-0">
								<ul class="nav nav-tabs" id="pengajuan" role="tablist">
									<li class="nav-item">
										<a class="nav-link" id="lhp-tab" data-toggle="pill" href="#lhp" role="tab" aria-controls="lhp" aria-selected="false"><i class="fa fa-list-alt"></i> LHP</a>
									</li>
									<li class="nav-item">
										<a class="nav-link active" id="tl-tab" data-toggle="pill" href="#tl" role="tab" aria-controls="tl" aria-selected="true"><i class="fa fa-info-circle"></i> Tindak Lanjut</a>
									</li>
									<?php
									if ($detail->status == 6 AND $this->session->userdata('role_id') == 1)
									{
										?>
										<li class="nav-item">
											<a class="nav-link" id="form-tl-tab" data-toggle="pill" href="#form-tl" role="tab" aria-controls="form-tl" aria-selected="false"><i class="fa fa-tasks"></i> Form</a>
										</li>
										<?php
									}
									?>
									<?php
									if ($detail->status == 6 AND $this->session->userdata('role_id') == 1)
									{
										?>
										<li class="nav-item">
											<a class="nav-link" id="status-itjen-tab" data-toggle="pill" href="#status-itjen" role="tab" aria-controls="status-itjen" aria-selected="false"><i class="fa fa-check-circle"></i> Penetapan Status APIP</a>
										</li>
										<?php
									}
									?>
								</ul>
							</div>
							<div class="card-body" style="overflow:auto;">
								<div class="tab-content" id="pengajuanContent">
									<div class="tab-pane fade" id="lhp" role="tabpanel" aria-labelledby="lhp-tab">
										<center>
											<h5 class="fs14 fw800" style="background: #dee2e6;padding: 10px;"><i class="ion ion-clipboard mr-1"></i> Profil LHP</h5>
										</center>
										<table class="table table-sm">
											<tr>
												<th width="20%">Tahun</th>
												<td width="1%">:</td>
												<td><?=$header->tahun_audit?></td>
											</tr>
											<tr>
												<th width="20%">No LHP</th>
												<td width="1%">:</td>
												<td><?=$header->nomor_lhp?></td>
											</tr>
											<tr>
												<th width="20%">Judul LHP</th>
												<td width="1%">:</td>
												<td><?=$header->judul_lhp?></td>
											</tr>
											<tr>
												<th width="20%">Nama Eselon</th>
												<td width="1%">:</td>
												<td><?=$header->eselon?></td>
											</tr>
											<tr>
												<th width="20%">Nama Satker</th>
												<td width="1%">:</td>
												<td><?=$header->satker?></td>
											</tr>
											<tr>
												<th width="20%">Judul Temuan</th>
												<td width="1%">:</td>
												<td><?=$header->judul_temuan?></td>
											</tr>
											<tr>
												<th width="20%">Nilai Temuan</th>
												<td width="1%">:</td>
												<td><?=rupiah($header->nilai_temuan)?></td>
											</tr>
											<tr>
												<th width="20%">Rekomendasi BPK</th>
												<td width="1%">:</td>
												<td><?=$header->judul_rekomendasi?></td>
											</tr>
											<tr>
												<th width="20%">Nilai Rekomendasi BPK</th>
												<td width="1%">:</td>
												<td><?=rupiah($header->nilai_rekomendasi)?></td>
											</tr>
											<tr>
												<th width="20%">Rekomendasi Satker</th>
												<td width="1%">:</td>
												<td><?=$header->judul_rekomendasi_satker?></td>
											</tr>
											<tr>
												<th width="20%">Nilai Rekomendasi Satker</th>
												<td width="1%">:</td>
												<td><?=rupiah($header->nilai_rekomendasi_satker)?></td>
											</tr>
										</table>
									</div>
									<div class="tab-pane fade show active" id="tl" role="tabpanel" aria-labelledby="tl-tab">
										<?php
										if ($tindaklanjut)
										{
											?>
											<center>
												<h5 class="fs14 fw800" style="background: #dee2e6;padding: 10px;"><i class="ion ion-clipboard mr-1"></i> Daftar Tindak Lanjut Sebelumnya</h5>
											</center>
											<table class="table table-bordered table-sm fs14 ffRoboto">
												<thead class="fw800">
													<tr>
														<td align="center" class="align-middle" rowspan="2">No.</td>
														<td align="center" class="align-middle" rowspan="2" width="40%">Tindak Lanjut</td>
														<td align="center" class="align-middle" rowspan="2">Tanggal TL</td>
														<td align="center" class="align-middle" colspan="2">(%) Progress Penyelesaian TL</td>
														<td align="center" class="align-middle" rowspan="2" width="8%">Nilai</td>
														<td align="center" class="align-middle" rowspan="2" width="40%">Lampiran</td>
													</tr>
													<tr>
														<td align="center" class="align-middle">Ditetapkan Satker</td>
														<td align="center" class="align-middle">Ditetapkan ITJEN</td>
													</tr>
												</thead>
												<tbody>
													<?php
													$no = 1;
													foreach ($tindaklanjut as $row_tindaklanjut) 
													{
														$this->db->select("*", false);
														$this->db->from("z_audit_eksternal_lampiran");
														$this->db->where("kategori", "TINDAKLANJUT");
														$this->db->where("kode", $row_tindaklanjut->id);
														$this->db->where("deleted", 0);
														$lampiran2 = $this->db->get()->result();
														?>
														<tr>
															<td align="center" width="1%"><?=$no++?>.</td>
															<td>
																<?php
																if (trim($row_tindaklanjut->deskripsi) != '') 
																{
																	echo $row_tindaklanjut->deskripsi;
																}
																else
																{
																	echo $row_tindaklanjut->deskripsi_usulan;
																}
																?>
															</td>
															<td align="center"><?=tanggal($row_tindaklanjut->tanggal)?></td>
															<td align="center"><?php if (($row_tindaklanjut->progress_satker * 1) > 0) { echo $row_tindaklanjut->progress_satker.'%'; } else { echo '-'; } ?></td>
															<td align="center"><?php if (($row_tindaklanjut->progress_itjen * 1) > 0) { echo $row_tindaklanjut->progress_itjen.'%'; } else { echo '-'; } ?></td>
															<td align="right"><?=rupiah2($row_tindaklanjut->nilai)?></td>
															<td>
																<?php
																if ($lampiran2) 
																{
																	foreach ($lampiran2 as $row_lampiran) 
																	{
																		?>
																		<i class="fa fa-paperclip"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/'.$row_lampiran->file_pendukung?>" target="_blank" title="<?= $row_lampiran->file_pendukung ?>"><?= custom_echo($row_lampiran->file_pendukung, 150) ?></a>
																		<br>
																		<?php
																	}
																}
																else 
																{
																	echo '-';
																}
																?>
															</td>
														</tr>
														<?php
													}
													?>
												</tbody>
											</table>
											<?php
										}
										?>
										<center>
											<h5 style="font-size: 14px;background: #dee2e6;font-weight: 800;padding: 10px;"><i class="ion ion-clipboard mr-1"></i> Rincian Tindak Lanjut</h5>
										</center>
										<div style="overflow: auto;">
											<table class="table table-sm" style="font-size: 14px;">
												<tr>
													<th width="20%">Tindak Lanjut</th>
													<td width="1%">:</td>
													<td><?=$detail->deskripsi?></td>
												</tr>
												<tr>
													<th width="20%">Rencana Aksi</th>
													<td width="1%">:</td>
													<td>
														<?php
														$renaksi_list = $this->db->query("SELECT uraian FROM z_audit_eksternal_rencana_aksi WHERE rekomendasi_satker_id = '$detail->rekomendasi_satker_id' AND deleted = 0 ORDER BY id ASC")->result();
														
														if ($renaksi_list) {
															$no_ra = 1;
															foreach ($renaksi_list as $ra) {
																// Memunculkan format "1. Uraian rencana aksi..."
																echo $no_ra . '. ' . $ra->uraian . '<br>';
																$no_ra++;
															}
														} else {
															echo "-";
														}
														?>
													</td>
												</tr>
												<tr>
													<th width="20%">Nilai Tindak Lanjut</th>
													<td width="1%">:</td>
													<td><?=rupiah($detail->nilai)?></td>
												</tr>
												<tr>
													<th width="20%">Tanggal</th>
													<td width="1%">:</td>
													<td><?=tanggal($detail->tanggal)?></td>
												</tr>
												<tr>
													<th width="20%">Tanggal Rencana Aksi</th>
													<td width="1%">:</td>
													<td><?=tanggal($detail->tanggal_rencana_aksi)?></td>
												</tr>
												<tr>
													<th width="20%">lampiran</th>
													<td width="1%">:</td>
													<td>
														<table class="table table-bordered table-sm fs14">
															<thead>
																<tr style="background: #00679e;color: white;">
																	<th width="1%">No</th>
																	<th>Nama File</th>
																	<th>Waktu Upload</th>
																</tr>
															</thead>
															<tbody>
																<?php
																if ($lampiran)
																{
																	$no_lampiran = 1;
																	foreach ($lampiran as $row_lampiran)
																	{
																		?>
																		<tr>
																			<td align="center"><?=$no_lampiran++?></td>
																			<td><a href="<?=base_url().'uploads/lampiran/tlhp/'.$row_lampiran->file_pendukung?>" target="_blank"><?=custom_echo($row_lampiran->file_pendukung, 60)?></a></td>
																			<td><i class="fa fa-calendar" style="color: darkgray;"></i> <?=tanggal($row_lampiran->created_on)?> <i class="fa fa-clock" style="color: darkgray;"></i> <?=date('h:i', strtotime($row_lampiran->created_on))?> <?=date('A', strtotime($row_lampiran->created_on))?></td>
																		</tr>
																		<?php
																	}
																}
																else
																{
																	?>
																	<tr>
																		<td colspan="3" align="center" style="color: grey;">Lampiran tidak tersedia</td>
																	</tr>
																	<?php
																}
																?>
															</tbody>
														</table>
													</td>
												</tr>
											</table>
										</div>
									</div>
									<?php
									if ($detail->status == 6 AND $this->session->userdata('role_id') == 1)
									{
										?>
										<div class="tab-pane fade" id="form-tl" role="tabpanel" aria-labelledby="form-tl-tab">
											<div class="form-group row">
												<label class="col-sm-12 col-form-label fs14">Rencana Aksi</label>
												<div class="col-sm-12">
													<?=form_dropdown('rencana_aksi_id',$list_rencana_aksi,set_value('rencana_aksi_id',isset($default['rencana_aksi_id']) ? $default['rencana_aksi_id'] : $detail->rencana_aksi_id),'', "id='rencana_aksi_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
												</div>
											</div>
											<hr class="mb-0" style="border-top: 1px dashed #c1c1c1">
											<div class="form-group row">
												<label class="col-sm-12 col-form-label fs14"><b style="color: red;">*</b> Tindak Lanjut</label>
												<div class="col-sm-12">
													<textarea type="text" class="form-control textarea" name="deskripsi" placeholder="Tindak Lanjut">
														<?php
														if (trim($detail->deskripsi) != '')
														{
															echo $detail->deskripsi;
														}
														else
														{
															echo $detail->deskripsi_usulan;
														}
														?>
													</textarea>
												</div>
											</div>
											<hr style="border-top: 1px dashed #c1c1c1">
											<div class="form-group row">
												<label class="col-sm-3 col-form-label fs14">Nilai Tindak Lanjut</label>
												<div class="col-sm-2">
													<?=form_dropdown('currency',$list_currency,set_value('currency',isset($default['currency']) ? $default['currency'] : $detail->currency),'', "id='currency' class='form-control form-control-sm select2' style='width: 100%;'")?>
												</div>
												<div class="col-sm-3">
													<input type="text" alt="integer" class="form-control form-control-sm" name="nilai" id="nilai" value="<?=$detail->nilai * 1?>" placeholder="Nilai Tindak Lanjut">
												</div>
											</div>
											<hr style="border-top: 1px dashed #c1c1c1">
											<div class="form-group row">
												<label class="col-sm-3 col-form-label fs14">Tanggal Tindak Lanjut</label>
												<div class="col-sm-3">
													<div class="input-group date" id="tanggal" data-target-input="nearest">
														<input type="text" value="<?=$detail->tanggal?>" name="tanggal" class="form-control datetimepicker-input" data-target="#tanggal" />
														<div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
															<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
														</div>
													</div>
												</div>
											</div>
											<?php
											if (!$detail)
											{
												?>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-12 col-form-label fs14">Lampiran</label>
													<div class="col-sm-12">
														<div class="file-loading">
															<input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
														</div>
													</div>
												</div>
												<div class="form-group row">
													<label class="col-sm-12 col-form-label fs14">Keterangan Lampiran</label>
													<div class="col-sm-12">
														<textarea type="text" class="form-control form-control-sm" name="keterangan_lampiran" id="keterangan_lampiran" placeholder="Keterangan Lampiran"></textarea>
													</div>
												</div>
												<?php
											}
											?>
										</div>
										<?php
									}
									?>
									<?php
									if ($detail->status == 6 AND $this->session->userdata('role_id') == 1)
									{
										?>
										<div class="tab-pane fade" id="status-itjen" role="tabpanel" aria-labelledby="status-itjen-tab">
											<div class="row">
												<div class="col-6">
													<?php
													if ($header->status_rekomendasi == 0)
													{
														$status = 'Belum Di Tindakanjuti';
														$background = 'gray';
														$color = 'white';
													}
													else if ($header->status_rekomendasi == 1)
													{
														$status = 'Sedang Proses';
														$background = 'orange';
														$color = 'black';
													}
													else if ($header->status_rekomendasi == 2)
													{
														$status = 'Belum Sesuai';
														$background = 'orange';
														$color = 'black';
													}
													else if ($header->status_rekomendasi == 3)
													{
														$status = 'Tidak Dapat Di Tindaklanjuti';
														$background = 'red';
														$color = 'white';
													}
													else if ($header->status_rekomendasi == 4)
													{
														$status = 'Sesuai';
														$background = 'green';
														$color = 'white';
													}
													else
													{
														$status = 'Belum Di Tindakanjuti';
														$background = 'gray';
														$color = 'white';
													}

													$j_pengurangan = $recent_penetapan->sesuai_itjen + $recent_penetapan->tidak_dapat_tl_itjen;
													?>
													<table align="center" class="table table-bordered table-sm">
														<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
															<td colspan="4" align="center">Saldo Tindak Lanjut / Data Tindak Lanjut Sebelumnya</td>
														</tr>
														<tr style="font-size: 14px;font-weight: 800;">
															<td colspan="4" align="center"><b style="color: red;font-size: xx-large;">Rp. <?=rupiah($header->nilai_rekomendasi_satker - $j_pengurangan)?></b></td>
														</tr>
														<?php
														$total_nilai_tl = 0;
														$no_tl_summary = 1;
														foreach ($summary_itjen as $row_summary)
														{
															$total_nilai_tl += $row_summary->sesuai_itjen + $row_summary->tidak_dapat_tl_itjen;
															if ($row_summary->status_itjen == 4)
															{
																$status_summary = 'Sesuai';
																$background_summary = 'green';
																$color_summary = 'white';
															}
															else if ($row_summary->status_itjen == 2)
															{
																$status_summary = 'Belum Sesuai';
																$background_summary = 'orange';
																$color_summary = 'black';
															}
															else if ($row_summary->status_itjen == 0)
															{
																$status_summary = 'Belum Di Tindakanjuti';
																$background_summary = 'gray';
																$color_summary = 'white';
															}
															else if ($row_summary->status_itjen == 3)
															{
																$status_summary = 'Tidak Dapat Di Tindaklanjuti';
																$background_summary = 'red';
																$color_summary = 'white';
															}
															?>
															<tr style="font-size: 14px;">
																<td valign="top" width="1%" align="center"><?=$no_tl_summary++?>.</td>
																<td valign="top"><?=tanggal($row_summary->tanggal)?></td>
																<td valign="top" align="center" width="auto"><span class="badge" style="background: <?=$background_summary?>;color: <?=$color_summary?>;"><?=$status_summary?></span></td>
																<td align="right" valign="top" style="color: green;font-style: italic;">Rp. <?=rupiah($row_summary->sesuai_itjen + $row_summary->tidak_dapat_tl_itjen)?></td>
															</tr>
															<?php
														}
														?>
														<tr style="font-size: 14px;font-weight: 800;">
															<td valign="top" colspan="3" align="center">Total Nilai TL</td>
															<td align="right" valign="top">Rp. <?=rupiah($total_nilai_tl)?></td>
														</tr>
													</table>
												</div>
												<div class="col-6">
													<table align="center" class="table table-bordered table-sm" style="font-size: 14px;">
														<tr style="background: #dee2e6;font-weight: 800;">
															<td colspan="5" align="center">Penetapan Status Tindak Lanjut Saat Ini</td>
														</tr>
														<tr>
															<td>Penetapan Status</td>
															<td width="1%">:</td>
															<td><span class="badge" style="background: <?=$background?>;color: <?=$color?>;"><?=$status?></span></td>
														</tr>
														<tr>
															<td>Nilai Sesuai</td>
															<td width="1%">:</td>
															<td><?=rupiah($recent_penetapan->sesuai_itjen)?></td>
														</tr>
														<tr>
															<td>Nilai Belum Sesuai</td>
															<td width="1%">:</td>
															<td><?=rupiah($recent_penetapan->belum_sesuai_itjen)?></td>
														</tr>
														<tr>
															<td>Nilai Belum TL</td>
															<td width="1%">:</td>
															<td><?=rupiah($recent_penetapan->belum_tl_itjen)?></td>
														</tr>
														<tr>
															<td>Nilai Tidak Dapat TL</td>
															<td width="1%">:</td>
															<td><?=rupiah($recent_penetapan->tidak_dapat_tl_itjen)?></td>
														</tr>
													</table>
												</div>

												<div class="col-sm-6">
													<center style="margin-bottom: 13px;">
														<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
														<h6><i class="ion-social-usd mr-1" style="color: green;"></i> Klasifikasi Nilai</h6>
														<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
													</center>
													<div class="form-group row">
														<label class="col-sm-5 col-form-label fs14">Nilai Sesuai</label>
														<div class="col-sm-7">
															<input type="text" alt="integer" class="form-control form-control-sm" name="sesuai" id="sesuai" value="<?=$detail->sesuai_itjen * 1?>" placeholder="Nilai Sesuai" required>
														</div>
													</div>
													<hr style="border-top: 1px dashed #c1c1c1">
													<div class="form-group row">
														<label class="col-sm-5 col-form-label fs14">Nilai Belum Sesuai</label>
														<div class="col-sm-7">
															<input type="text" alt="integer" class="form-control form-control-sm" name="belum_sesuai" id="belum_sesuai" value="<?=$detail->belum_sesuai_itjen * 1?>" placeholder="Nilai Belum Sesuai" required>
														</div>
													</div>
													<hr style="border-top: 1px dashed #c1c1c1">
													<div class="form-group row">
														<label class="col-sm-5 col-form-label fs14">Nilai Belum TL</label>
														<div class="col-sm-7">
															<input type="text" alt="integer" class="form-control form-control-sm" name="belum_tl" id="belum_tl" value="<?=$detail->belum_tl_itjen * 1?>" placeholder="Nilai Belum TL" required>
														</div>
													</div>
													<hr style="border-top: 1px dashed #c1c1c1">
													<div class="form-group row">
														<label class="col-sm-5 col-form-label fs14">Nilai Tidak Dapat TL</label>
														<div class="col-sm-7">
															<input type="text" alt="integer" class="form-control form-control-sm" name="tidak_dapat_tl" id="tidak_dapat_tl" value="<?=$detail->tidak_dapat_tl_itjen * 1?>" placeholder="Nilai Tidak Dapat TL" required>
														</div>
													</div>
												</div>
												<div class="col-sm-6">
													<div class="col-12">
														<center style="margin-bottom: 13px;">
															<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
															<h6><i class="fa fa-tasks mr-1" style="color: green;"></i> Klasifikasi Status TL</h6>
															<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
														</center>
													</div>
													<div class="col-lg-12">
														<div class="form-group row">
															<label class="col-sm-5 col-form-label fs14">Status Rekomendasi</label>
															<div class="col-sm-7">
																<?=form_dropdown('status',$optStatus,set_value('status',isset($default['status']) ? $default['status'] : $val_tl_status_itjen),'', "id='tl_status_itjen' class='form-control form-control-sm' style='width: 100%;'")?>
															</div>
														</div>
														<hr style="border-top: 1px dashed #c1c1c1">
													</div>
													<div class="col-lg-12">
														<div class="form-group row">
															<label class="col-sm-5 col-form-label fs14">(%) Penyelesaian Satker</label>
															<div class="col-sm-7">
																<div class="input-group">
																	<input type="number" name="progress_satker" value="<?=$detail->progress_satker * 1?>" class="form-control form-control-sm float-right" placeholder="(%) Progress Penyelesaian TL" readonly>
																	<div class="input-group-prepend">
																		<span class="input-group-text">
																			<i class="fa fa-percent"></i>
																		</span>
																	</div>
																</div>
															</div>
														</div>
														<hr style="border-top: 1px dashed #c1c1c1">
													</div>
													<div class="col-lg-12">
														<div class="form-group row">
															<label class="col-sm-5 col-form-label fs14">(%) Penyelesaian APIP</label>
															<div class="col-sm-7">
																<div class="input-group">
																	<input type="number" name="progress_itjen" value="<?=$detail->progress_itjen * 1?>" class="form-control form-control-sm float-right" placeholder="(%) Progress Penyelesaian TL">
																	<div class="input-group-prepend">
																		<span class="input-group-text">
																			<i class="fa fa-percent"></i>
																		</span>
																	</div>
																</div>
															</div>
														</div>
														<hr style="border-top: 1px dashed #c1c1c1">
													</div>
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
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$id?>">
				<input type="hidden" name="rekomendasi_satker_id" value="<?=$header->rekomendasi_satker_id?>">
				<input type="hidden" id="jumlah_tl" name="jumlah_tl" value="<?=COUNT($tindaklanjut)?>">
				<input type="hidden" id="tl_nilai_rekomendasi" name="tl_nilai_rekomendasi" value="<?=$header->nilai_rekomendasi_satker * 1?>" alt="integer">
				<input type="hidden" id="tl_nilai_sesuai_rekomendasi_itjen" name="tl_nilai_sesuai_rekomendasi_itjen" value="<?=$header->nilai_sesuai_satker * 1?>" alt="integer">
				<input type="hidden" name="penetapan_itjen" value="<?=$detail->penetapan_itjen?>">
				<input type="hidden" name="penetapan_verifikasi" value="1">
				<div class="col-sm-12 row">
					<?php
					if ($detail->status == 9)
					{
						?>
						<div class="col-sm-12">
							<div class="form-group row">
								<label class="col-sm-12 col-form-label fs14"><b style="color: red;">*</b> Uraian TL</label>
								<div class="col-sm-12">
									<textarea type="text" class="form-control textarea" name="deskripsi" placeholder="Tindak Lanjut">
										<?php
										if (trim($detail->deskripsi) != '')
										{
											echo $detail->deskripsi;
										}
										else
										{
											echo $detail->deskripsi_usulan;
										}
										?>
									</textarea>
								</div>
							</div>
							<hr style="border-top: 1px dashed #c1c1c1">
						</div>
						<div class="col-sm-12">
							<div class="form-group row">
								<label class="col-sm-3 col-form-label fs14">Nilai TL Penetapan BPK</label>
								<div class="col-sm-3">
									<input type="text" alt="integer" class="form-control form-control-sm" name="sesuai_bpk" id="sesuai_bpk" value="<?=$detail->nilai * 1?>" placeholder="Nilai TL Penetapan BPK">
								</div>
							</div>
							<hr style="border-top: 1px dashed #c1c1c1">
						</div>
						<?php
					}
					?>
					<?php
					if ($unit == 'APIP' && $detail->status == 6) {
						?>
						<div class="col-sm-12">
							<div class="form-group row">
								<label class="col-sm-12 col-form-label fs14">Lampiran Pendukung</label>
								<div class="col-sm-12">
									<div class="file-loading">
										<input name="files_apip[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
									</div>
								</div>
							</div>
						</div>
						<?php
					}
					?>
					<div class="col-sm-12">
						<div class="form-group row">
							<label class="col-sm-12 col-form-label fs14">Catatan</label>
							<div class="col-sm-12">
								<textarea type="text" rows="4" class="form-control form-control-sm" name="catatan" id="catatan" placeholder="Catatan"></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
					</div>

					<?php
					if ($unit == 'PIC')
					{
						if ($detail->status == 1)
						{
							?>
							<!-- <div class="col-sm-4">
								<button type="submit" class="btn btn-sm btn-primary" name="terima_pic" value="submit" style="width: 100%;">Terima <i class="fa fa-hand-paper"></i></button>
							</div> -->
							<div class="col-sm-6">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diverifikasi?')" class="btn btn-sm btn-secondary" name="verifikasi_pic" value="submit" style="width: 100%;">Verifikasi <i class="fa fa-check"></i></button>
							</div>
							<div class="col-sm-6">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan dikembalikan?')" class="btn btn-sm btn-danger" name="kembalikan_pic" value="submit" style="width: 100%;"> Kembalikan Ke Satker <i class="fa fa-times"></i></button>
							</div>
							<?php
						}
						else if ($detail->status == 2)
						{
							?>
							<div class="col-sm-4">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diajukan ke APIP?')" class="btn btn-sm btn-secondary" name="ajukan_pic" value="submit" style="width: 100%;" disabled>Ajukan Ke APIP <i class="fa fa-arrow-right"></i></button>
							</div>
							<div class="col-sm-4">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diverifikasi?')" class="btn btn-sm btn-success" name="verifikasi_pic" value="submit" style="width: 100%;"> Verifikasi <i class="fa fa-check"></i></button>
							</div>
							<div class="col-sm-4">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan dikembalikan?')" class="btn btn-sm btn-danger" name="kembalikan_pic" value="submit" style="width: 100%;">Kembalikan Ke Satker <i class="fa fa-times"></i></button>
							</div>
							<?php
						}
						else if ($detail->status == 3)
						{
							?>
							<div class="col-sm-6">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diajukan ke APIP?')" class="btn btn-sm btn-warning" name="ajukan_pic" value="submit" style="width: 100%;">Ajukan Ke APIP <i class="fa fa-arrow-right"></i></button>
							</div>
							<div class="col-sm-6">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan dikembalikan?')" class="btn btn-sm btn-danger" name="kembalikan_pic" value="submit" style="width: 100%;">Kembalikan Ke Satker <i class="fa fa-times"></i></button>
							</div>
							<?php
						}
						else
						{
							?>
							<div class="col-sm-12">
								<button type="button" class="btn btn-sm btn-default" data-dismiss="modal" style="width: 100%;">Close <i class="fa fa-times"></i></button>
							</div>
							<?php
						}
					}
					else if ($unit == 'APIP')
					{
						if ($detail->status == 4)
						{
							?>
							<div class="col-sm-4">
								<button type="submit" class="btn btn-sm btn-primary" name="terima_apip" value="submit" style="width: 100%;">Terima <i class="fa fa-hand-paper"></i></button>
							</div>
							<div class="col-sm-4">
								<button type="button" class="btn btn-sm btn-secondary" name="verifikasi_apip" value="submit" style="width: 100%;" disabled>Verifikasi <i class="fa fa-check"></i></button>
							</div>
							<div class="col-sm-4">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan dikembalikan?')" class="btn btn-sm btn-danger" name="kembalikan_apip" value="submit" style="width: 100%;"> Kembalikan Ke Satker <i class="fa fa-times"></i></button>
							</div>
							<?php
						}
						else if ($detail->status == 6)
						{
							?>
							<div class="col-sm-3">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diajukan validasi ke BPK?')" class="btn btn-sm btn-secondary" name="ajukan_apip" value="submit" style="width: 100%;" disabled>Ajukan Validasi Ke BPK <i class="fa fa-arrow-right"></i></button>
							</div>
							<?php
							if ($this->auth->user_id() == 157 || $this->auth->user_id() == 131 || $this->auth->user_id() == 582)
							{
								?>
								<div class="col-sm-3">
									<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diverifikasi & ditetapkan status APIP?')" class="btn btn-sm btn-info" name="verifikasi_tetapkan_status_apip" value="submit" style="width: 100%;">Verifikasi & Tetapkan Status APIP</button>
								</div>
								<div class="col-sm-3">
									<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diverifikasi?')" class="btn btn-sm btn-success" name="verifikasi_apip" value="submit" style="width: 100%;"> Verifikasi <i class="fa fa-check"></i></button>
								</div>
								<?php
							}
							else
							{
								?>
								<div class="col-sm-3">
									<button type="button" class="btn btn-sm btn-secondary" name="tetapkan_status_apip" value="submit" style="width: 100%;" disabled>Tetapkan Status APIP <i class="fa fa-arrow-right"></i></button>
								</div>
								<div class="col-sm-3">
									<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diverifikasi?')" class="btn btn-sm btn-success" name="verifikasi_apip" value="submit" style="width: 100%;"> Verifikasi <i class="fa fa-check"></i></button>
								</div>
								<?php
							}
							?>
							<div class="col-sm-3">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan dikembalikan?')" class="btn btn-sm btn-danger" name="kembalikan_apip" value="submit" style="width: 100%;">Kembalikan Ke Satker <i class="fa fa-times"></i></button>
							</div>
							<?php
						}
						else if ($detail->status == 8)
						{
							?>
							<div class="col-sm-3">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diajukan validasi ke BPK?')" class="btn btn-sm btn-info" name="ajukan_apip" value="submit" style="width: 100%;">Ajukan Validasi Ke BPK <i class="fa fa-arrow-right"></i></button>
							</div>
							<div class="col-sm-3">
								<button type="button" class="btn btn-sm btn-secondary" name="tetapkan_status_apip" value="submit" style="width: 100%;" disabled>Tetapkan Status APIP <i class="fa fa-arrow-right"></i></button>
							</div>
							<div class="col-sm-3">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diverifikasi?')" class="btn btn-sm btn-secondary" name="verifikasi_apip" value="submit" style="width: 100%;" disabled> Verifikasi <i class="fa fa-check"></i></button>
							</div>
							<div class="col-sm-3">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan dikembalikan?')" class="btn btn-sm btn-secondary" name="kembalikan_apip" value="submit" style="width: 100%;" disabled>Kembalikan Ke Satker <i class="fa fa-times"></i></button>
							</div>
							<?php
						}
						else if ($detail->status == 9)
						{
							?>
							<div class="col-sm-12 mb-3">
								<button type="button" id="add-lampiran-bpk" class="btn btn-sm btn-default mb-2" style="width: 100%;">Klik disini untuk menambahkan lampiran <i class="fa fa-upload"></i></button>
								<div style="display: none;" id="space-lampiran-bpk">
									<div class="row">
										<div class="col-lg-12">
											<div class="file-loading">
												<input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
											</div>
										</div>
									</div>
								</div>
								<button type="button" id="hide-lampiran-bpk" class="btn btn-sm btn-default mb-2 mt-3" style="width: 100%;display: none;">Sembunyikan lampiran <i class="fa fa-download"></i></button>
							</div>
							<div class="col-sm-6">
								<button type="button" class="btn btn-sm btn-default" data-dismiss="modal" style="width: 100%;">Close <i class="fa fa-times"></i></button>
							</div>
							<div class="col-sm-6">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan divalidasi?')" class="btn btn-sm btn-success" name="validasi_bpk" value="submit" style="width: 100%;">Validasi <i class="fa fa-check-circle"></i></button>
							</div>
							<?php
						}
						else if ($detail->status == 12)
						{
							?>
							<div class="col-sm-6">
								<button type="button" class="btn btn-sm btn-default" data-dismiss="modal" style="width: 100%;">Close <i class="fa fa-times"></i></button>
							</div>
							<div class="col-sm-6">
								<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diclosing?')" class="btn btn-sm btn-success" name="closing_apip" value="submit" style="width: 100%;">Closing Tindak Lanjut <i class="fa fa-check-circle"></i></button>
							</div>
							<?php
						}
						else
						{
							?>
							<div class="col-sm-12">
								<button type="button" class="btn btn-sm btn-default" data-dismiss="modal" style="width: 100%;">Close <i class="fa fa-times"></i></button>
							</div>
							<?php
						}
					}
					else
					{
						?>
						<div class="col-sm-12">
							<button type="button" class="btn btn-sm btn-default" data-dismiss="modal" style="width: 100%;">Close <i class="fa fa-times"></i></button>
						</div>
						<?php
					}
					?>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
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

	$(".file").fileinput({
        showPreview: false,
        previewFileType: "image",
        browseClass: "btn btn-default",
        browseLabel: "Browse...",
    });

	$(document).ready(function(){

		$('#form_modal').modal('show');

		tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function (editor) {
				editor.on('change', function () {
					editor.save();
				});
			}
		});

		$('input[type="text"]').setMask();

		$('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_rencana_aksi').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('body').on('keyup', '#sesuai', function () {
			var jumlah_tl = $('#jumlah_tl').val();

			var tl_nilai_rekomendasi  	 				  = $('#tl_nilai_rekomendasi').val().replace(/\./g, "") * 1;
			var tl_nilai_sesuai_rekomendasi_itjen  	 	  = $('#tl_nilai_sesuai_rekomendasi_itjen').val().replace(/\./g, "") * 1;

			var value = $("#sesuai").val().replace(/\./g, "") * 1;
			if (jumlah_tl > 0)
			{
				var belum_sesuai_itjen = (tl_nilai_rekomendasi - tl_nilai_sesuai_rekomendasi_itjen) - value;
			}
			else
			{
				var belum_sesuai_itjen = tl_nilai_rekomendasi - value;
			}
			$('#belum_sesuai').val(toRp(belum_sesuai_itjen));
			$('#belum_tl').val(toRp(0));
		});

		$('#add-lampiran-bpk').bind('click', function(e) {
			e.preventDefault();
			$('#hide-lampiran-bpk').slideDown();
			$('#add-lampiran-bpk').slideUp();
			$('#space-lampiran-bpk').slideDown();
		});

		$('#hide-lampiran-bpk').bind('click', function(e) {
			e.preventDefault();
			$('#hide-lampiran-bpk').slideUp();
			$('#add-lampiran-bpk').slideDown();
			$('#space-lampiran-bpk').slideUp();
		});
	});
</script>
