<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-sm">
									<tr>
										<th width="20%">Nomor Surat Tugas</th>
										<td width="1%">:</td>
										<td><?=$surat_tugas->nomor?></td>
									</tr>
									<?php
									if ($header->menimbang != '') 
									{
										?>
										<tr>
											<th width="20%">Menimbang</th>
											<td width="1%">:</td>
											<td><?=$header->menimbang?></td>
										</tr>
										<?php
									}
									if ($header->tugas != '') 
									{
										?>
										<tr>
											<th width="20%">Tugas</th>
											<td width="1%">:</td>
											<td><?=$header->tugas?></td>
										</tr>
										<?php
									}
									?>
									<tr>
										<th width="20%">Tanggal Pelaksanaan</th>
										<td width="1%">:</td>
										<td><?=tanggal($header->start_date)?> s/d <?=tanggal($header->end_date)?></td>
									</tr>
									<tr>
										<th width="20%">Kategori</th>
										<td width="1%">:</td>
										<td><?=$lhp->kategori?> LHP</td>
									</tr>
									<tr>
										<th width="20%">File Pendukung</th>
										<td width="1%">:</td>
										<td><i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$lhp->file_pendukung?>" target="_blank"><?=$lhp->file_pendukung?></a></i></td>
									</tr>
									<tr>
										<th width="20%">Keterangan</th>
										<td width="1%">:</td>
										<td><?=$lhp->keterangan?></td>
									</tr>
									<tr>
										<th width="20%">List Komentar</th>
										<td width="1%">:</td>
										<td>
											<div class="card direct-chat direct-chat-primary">
												<div class="card-header">
													<h3 class="card-title"><i class="ion-ios-chatboxes-outline mr-1"></i> List Komentar</h3>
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
										</td>
									</tr>
									<?php
									if ($tipe != 'lihat') 
									{
										if ($lhp->status == 0 || $lhp->status == 1 || $lhp->status == 2 || $lhp->status == 4 || $lhp->status == 6) 
										{
											?>
											<tr>
												<th width="20%">Isi Komentar</th>
												<td width="1%">:</td>
												<td>
													<textarea type="text" rows="4" class="form-control" name="komentar" id="komentar" placeholder="Komentar"></textarea>
													<input type="hidden" name="tipe" value="<?=$tipe?>">
													<input type="hidden" name="lhp_id" value="<?=$lhp_id?>">
													<input type="hidden" name="kategori" value="<?=$lhp->kategori?>">
													<input type="hidden" name="internal_id" value="<?=$lhp->internal_id?>">
													<input type="hidden" name="ketua_tim" value="<?=$lhp->created_by?>">
												</td>
											</tr>
											<?php
										}
									}
									?>
								</table>
							</div>

							<?php
							if ($tipe != 'lihat') 
							{
								if ($lhp->status == 0) 
								{
									if ($posisi_auditor == 1 || $this->auth->role_id() == 1)
									{
										?>
										<div class="col-sm-6">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-6">
											<?php
											if ($cek_posisi_dalnis) 
											{
												?>
												<button onclick="return confirm('Apakah anda yakin akan mengajukan <?=$kategori?> dengan judul <?=$lhp->file_pendukung?>?');" type="submit" name="ajukan" value="ajukan" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Teknis</button>
												<?php
											}
											else
											{
												?>
												<button onclick="return confirm('Apakah anda yakin akan mengajukan <?=$kategori?> dengan judul <?=$lhp->file_pendukung?>?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Mutu</button>
												<?php
											}
											?>
										</div>
										<?php
									}
									else
									{
										?>
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<?php
									}
								}
								else if ($lhp->status == 1) 
								{
									if ($posisi_auditor == 3 || $this->auth->role_id() == 1)
									{
										?>
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<?php
										if ($cek_posisi_daltu) 
										{
											?>
											<div class="col-sm-4">
												<button onclick="return confirm('Apakah anda yakin akan mengajukan <?=$kategori?> dengan judul <?=$lhp->file_pendukung?>?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju Dan Ajukan Ke Pengendali Mutu</button>
											</div>
											<?php
										}
										else
										{
											?>
											<div class="col-sm-4">
												<button onclick="return confirm('Apakah anda yakin akan menyetujui dan mengajukan <?=$kategori?> dengan judul <?=$lhp->file_pendukung?>?');" type="submit" name="ajukan_inspektur" value="ajukan_inspektur" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju Dan Ajukan Ke Inspektur</button>
											</div>
											<?php
										}
										?>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menolak <?=$kategori?> denngan judul <?=$lhp->file_pendukung?>?');" type="submit" name="tolak_dalnis" value="tolak_dalnis" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
										</div>
										<?php
									}
									else
									{
										?>
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<?php
									}
								}
								else if ($lhp->status == 2) 
								{
									if ($posisi_auditor == 2 || $this->auth->role_id() == 1)
									{
										?>
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menyetujui dan mengajukan <?=$kategori?> dengan judul <?=$lhp->file_pendukung?>?');" type="submit" name="ajukan_inspektur" value="ajukan_inspektur" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju Dan Ajukan Ke Inspektur</button>
										</div>
										<!-- <div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menyetujui <?=$kategori?> dengan judul <?=$lhp->file_pendukung?>?');" type="submit" name="terima_daltu" value="terima_daltu" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju</button>
										</div> -->
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menolak <?=$kategori?> denngan judul <?=$lhp->file_pendukung?>?');" type="submit" name="tolak_daltu" value="tolak_daltu" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
										</div>
										<?php
									}
									else
									{
										?>
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<?php
									}
								}
								else if ($lhp->status == 4 || $lhp->status == 6) 
								{
									if ($posisi_auditor == 7 || $this->auth->role_id() == 1)
									{
										?>
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menyetujui <?=$kategori?> dengan judul <?=$lhp->file_pendukung?>?');" type="submit" name="terima_inspektur" value="terima_inspektur" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menolak <?=$kategori?> denngan judul <?=$lhp->file_pendukung?>?');" type="submit" name="tolak_inspektur" value="tolak_inspektur" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
										</div>
										<?php
									}
									else
									{
										?>
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<?php
									}
								}
								else
								{
									?>
									<div class="col-sm-12">
										<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
									</div>
									<?php
								}
							}
							else
							{
								?>
								<div class="col-sm-12">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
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
	</div>
</section>
<script type="text/javascript">
	$(document).ready(function(){
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($lhp->internal_id)?>/?tabs=<?=strtolower($lhp->kategori)?>");
		});
	});
</script>