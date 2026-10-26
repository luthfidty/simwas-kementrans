<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<div class="card card-danger card-outline card-outline-tabs" style="margin: 0px;">
							<div class="card-header p-0 border-bottom-0">
								<ul class="nav nav-tabs" id="pengajuan" role="tablist">
									<li class="nav-item">
										<a class="nav-link" id="lhp-tab" data-toggle="pill" href="#lhp" role="tab" aria-controls="lhp" aria-selected="false"><i class="fa fa-list-alt"></i> LHP</a>
									</li>
									<li class="nav-item">
										<a class="nav-link active" id="tl-tab" data-toggle="pill" href="#tl" role="tab" aria-controls="tl" aria-selected="true"><i class="fa fa-info-circle"></i> Tindak Lanjut</a>
									</li>
								</ul>
							</div>
							<div class="card-body">
								<div class="tab-content" id="pengajuanContent">
									<div class="tab-pane fade" id="lhp" role="tabpanel" aria-labelledby="lhp-tab">
										<table class="table table-sm table-striped" style="font-size: 14px;">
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
										</table>
									</div>
									<div class="tab-pane fade show active" id="tl" role="tabpanel" aria-labelledby="tl-tab">
										<?php
										if ($tindaklanjut) 
										{
											?>
											<center>
												<h5 style="font-size: 14px;background: #dee2e6;font-weight: 800;padding: 10px;"><i class="ion ion-clipboard mr-1"></i> Daftar Tindak Lanjut Sebelumnya</h5>
											</center>
											<table class="table table-sm table-striped" style="font-size: 14px;">
												<thead>
													<tr>
														<th>No</th>
														<th>Tindak Lanjut</th>
														<th>Nilai</th>
														<th>Tanggal</th>
														<th>Created By</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$no = 1;
													foreach ($tindaklanjut as $row_tindaklanjut) 
													{
														?>
														<tr>
															<td align="center" width="1%"><?=$no++?></td>
															<td><?=$row_tindaklanjut->deskripsi?></td>
															<td width="15%" align="right"><?=rupiah($row_tindaklanjut->nilai)?></td>
															<td width="10%"><?=tanggal($row_tindaklanjut->tanggal)?></td>
															<td width="10%"><i class="fa fa-user-alt" style="color: #dc3545;"></i> <?=$row_tindaklanjut->display_name?></td>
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
													<table class="table table-bordered table-sm">
														<thead>
															<tr style="background: #00679e;color: white;">
																<th width="1%">No</th>
																<th>Nama File</th>
																<th>Waktu Upload</th>
																<th>Keterangan</th>
															</tr>
														</thead>
														<tbody>
															<?php
															if ($lampiran) 
															{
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

																$no_lampiran = 1;
																foreach ($lampiran as $row_lampiran) 
																{
																	?>
																	<tr style="font-size: 11pt;">
																		<td align="center"><?=$no_lampiran++?></td>
																		<td><a href="<?=base_url().'uploads/lampiran/'.$row_lampiran->file_pendukung?>" target="_blank"><?=custom_echo($row_lampiran->file_pendukung, 60)?></a></td>
																		<td><i class="fa fa-calendar" style="color: darkgray;"></i> <?=tanggal($row_lampiran->created_on)?> <i class="fa fa-clock" style="color: darkgray;"></i> <?=date('h:i', strtotime($row_lampiran->created_on))?></td>
																		<td><?=$row_lampiran->keterangan?></td>
																	</tr>
																	<?php
																}
															}
															else
															{
																?>
																<tr>
																	<td colspan="4" align="center" style="color: grey;font-size: 11pt;">Lampiran tidak tersedia</td>
																</tr>
																<?php
															}
															?>
														</tbody>
													</table>
												</td>
											</tr>
										</table>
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

												$j_pengurangan = $recent_penetapan->sesuai_bpk + $recent_penetapan->tidak_dapat_tl_bpk;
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
													foreach ($summary_bpk as $row_summary) 
													{
														$total_nilai_tl += $row_summary->sesuai_bpk + $row_summary->tidak_dapat_tl_bpk;
														if ($row_summary->status_bpk == 4) 
														{
															$status_summary = 'Sesuai';
															$background_summary = 'green';
															$color_summary = 'white';
														}
														else if ($row_summary->status_bpk == 2) 
														{
															$status_summary = 'Belum Sesuai';
															$background_summary = 'orange';
															$color_summary = 'black';
														}
														else if ($row_summary->status_bpk == 0) 
														{
															$status_summary = 'Belum Di Tindakanjuti';
															$background_summary = 'gray';
															$color_summary = 'white';
														}
														else if ($row_summary->status_bpk == 3) 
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
															<td align="right" valign="top" style="color: green;font-style: italic;">Rp. <?=rupiah($row_summary->sesuai_bpk + $row_summary->tidak_dapat_tl_bpk)?></td>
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
														<td><?=rupiah($recent_penetapan->sesuai_bpk)?></td>
													</tr>
													<tr>
														<td>Nilai Belum Sesuai</td>
														<td width="1%">:</td>
														<td><?=rupiah($recent_penetapan->belum_sesuai_bpk)?></td>
													</tr>
													<tr>
														<td>Nilai Belum TL</td>
														<td width="1%">:</td>
														<td><?=rupiah($recent_penetapan->belum_tl_bpk)?></td>
													</tr>
													<tr>
														<td>Nilai Tidak Dapat TL</td>
														<td width="1%">:</td>
														<td><?=rupiah($recent_penetapan->tidak_dapat_tl_bpk)?></td>
													</tr>
												</table>
											</div>
											<div class="col-sm-12">
												<button type="button" id="add-lampiran-bpk" class="btn btn-default mb-2" style="width: 100%;">Klik disini untuk menambahkan lampiran <i class="fa fa-upload"></i></button>
												<div style="display: none;" id="space-lampiran-bpk">
													<div class="row">
														<div class="col-lg-12">
															<div class="file-loading">
																<input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
															</div>
														</div>
														<div class="col-lg-12">
															<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 0px;">
															<div class="form-group row">
																<label class="col-sm-12 col-form-label">Keterangan Lampiran</label>
																<div class="col-sm-12">
																	<textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan Lampiran"></textarea> 
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-sm-6">
												<center style="margin-bottom: 13px;">
													<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
													<h6><i class="ion-social-usd mr-1" style="color: green;"></i> Klasifikasi Nilai</h6>
													<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
												</center>
												<div class="form-group row">
													<label class="col-sm-5 col-form-label">Nilai Sesuai</label>
													<div class="col-sm-7">
														<input type="text" alt="integer" class="form-control" name="sesuai" id="sesuai" value="<?=$detail->sesuai_bpk * 1?>" placeholder="Nilai Sesuai" required>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-5 col-form-label">Nilai Belum Sesuai</label>
													<div class="col-sm-7">
														<input type="text" alt="integer" class="form-control" name="belum_sesuai" id="belum_sesuai" value="<?=$detail->belum_sesuai_bpk * 1?>" placeholder="Nilai Belum Sesuai" required>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-5 col-form-label">Nilai Belum TL</label>
													<div class="col-sm-7">
														<input type="text" alt="integer" class="form-control" name="belum_tl" id="belum_tl" value="<?=$detail->belum_tl_bpk * 1?>" placeholder="Nilai Belum TL" required>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-5 col-form-label">Nilai Tidak Dapat TL</label>
													<div class="col-sm-7">
														<input type="text" alt="integer" class="form-control" name="tidak_dapat_tl" id="tidak_dapat_tl" value="<?=$detail->tidak_dapat_tl_bpk * 1?>" placeholder="Nilai Tidak Dapat TL" required>
													</div>
												</div>
											</div>
											<div class="col-sm-6">
												<input type="hidden" name="id" value="<?=$id?>">
												<input type="hidden" name="rekomendasi_satker_id" value="<?=$header->rekomendasi_satker_id?>">
												<div class="col-12">
													<center style="margin-bottom: 13px;">
														<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
														<h6><i class="fa fa-tasks mr-1" style="color: green;"></i> Klasifikasi Status TL</h6>
														<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
													</center>
												</div>
												
												<div class="col-lg-12">
													<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-danger" name="submit1" value="submit" style="width: 100%;">Belum Sesuai <i class="fa fa-times"></i></button>
													<hr style="border-top: 1px dashed #c1c1c1">
												</div>
												<div class="col-lg-12">
													<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-warning" name="submit2" value="submit" style="width: 100%;">Tidak Dapat Ditindaklanjuti <i class="fa fa-times"></i></button>
													<hr style="border-top: 1px dashed #c1c1c1">
												</div>
												<div class="col-lg-12">
													<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit3" value="submit" style="width: 100%;">Sudah Sesuai <i class="fa fa-check"></i></button>
													<hr style="border-top: 1px dashed #c1c1c1">
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- <div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<div class="card direct-chat direct-chat-primary">
							<div class="card-header">
								<h3 class="card-title"><i class="fa fa-comment-alt"></i> List Komentar</h3>
								<div class="card-tools">
									<span data-toggle="tooltip" title="3 New Messages" class="badge badge-primary"><?=$komentar->jumlah_komentar?></span>
									<button type="button" class="btn btn-tool" data-card-widget="collapse">
										<i class="fas fa-minus"></i>
									</button>
								</div>
							</div>
							<div class="card-body">
								<div class="direct-chat-messages" style="max-height: 250px;height: auto;">
									<?php
									if ($komentar_result) 
									{
										foreach ($komentar_result as $row) 
										{
											if ($row->created_by == $this->auth->user_id()) 
											{
												$position  = 'right';
												$position2 = 'right';
												$position3 = 'left';
											}
											else
											{
												$position  = '';
												$position2 = 'left';
												$position3 = 'right';
											}

											$exOn  = explode(" ", $row->created_on);
											$exJam = explode(":", $exOn[1]);

											if ($exJam[0] <= 12) 
											{
												$time_format = 'AM';
											}
											else
											{
												$time_format = 'PM';
											}

											if ($row->foto != '') 
											{
												$foto = $row->foto;
											}
											else
											{
												$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
											}

											if ($row->nama != '') 
											{
												$sender_name = $row->nama;
											}
											else
											{
												$sender_name = $row->display_name;
											}
											?>
											<div class="direct-chat-msg <?=$position?>">
												<div class="direct-chat-infos clearfix">
													<span class="direct-chat-name float-<?=$position2?>"><?=$sender_name?></span>
													<span class="direct-chat-timestamp float-<?=$position3?>"><?=tanggal($row->created_on)?> <?=$exJam[0]?> : <?=$exJam[1]?> <?=$time_format?></span>
												</div>
												<img class="direct-chat-img" src="<?=$foto?>" alt="message user image">
												<div class="direct-chat-text">
													<?=$row->message?>
												</div>
											</div>
											<?php
										}
									}
									else
									{
										?>
										<center>
											<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data komentar tidak tersedia :(</h6>
										</center>
										<?php
									}
									?>
								</div>
							</div>
						</div>
					</div>
				</div> -->
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	
		$('input[type="text"]').setMask();

		$('#add-lampiran-bpk').bind('click', function(e) {
			e.preventDefault();
			$('#add-lampiran-bpk').hide();
			$('#space-lampiran-bpk').slideDown();
		});
	});
</script>