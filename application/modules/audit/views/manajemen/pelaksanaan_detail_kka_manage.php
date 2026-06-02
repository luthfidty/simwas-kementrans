<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table">
									<tr>
										<th width="15%">File Pendukung</th>
										<td width="1%">:</td>
										<td><i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$kka->file_pendukung?>" target="_blank"><?=$kka->file_pendukung?></a></i></td>
									</tr>
									<tr>
										<th width="15%">Keterangan KKA</th>
										<td width="1%">:</td>
										<td><?=$kka->keterangan?></td>
									</tr>
									<tr>
										<th width="15%">List Komentar</th>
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
										if ($kksar->status != 4) 
										{
											?>
											<tr>
												<th width="15%">Isi Komentar</th>
												<td width="1%">:</td>
												<td>
													<textarea type="text" rows="4" class="form-control" name="komentar" id="komentar" placeholder="Komentar"></textarea>
													<input type="hidden" name="tipe" value="<?=$tipe?>">
													<input type="hidden" name="internal_id" value="<?=$kka->internal_id?>">
													<input type="hidden" name="internal_kka_id" value="<?=$internal_kka_id?>">
													<input type="hidden" name="created_by" value="<?=$kka->created_by?>">
												</td>
											</tr>
											<?php
										}
									}
									?>
								</table>
							</div>
						</div>
						<?php
						if ($tipe != 'lihat') 
						{
							if ($kka->status == 0 || $kka->status == 3 || $kka->status == 5 || $kka->status == 7) 
							{
								if ($posisi_auditor == 4 || $this->auth->role_id() == 1) 
								{
									?>
									<div class="form-group row">
										<div class="col-sm-6">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-6">
											<button onclick="return confirm('Apakah anda yakin akan mengajukan KKA kepada KT?');" type="submit" name="ajukan" value="ajukan" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke KT</button>
										</div>
									</div>
									<?php
								}
								else
								{
									?>
									<div class="form-group row">
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
									</div>
									<?php
								}
							}
							else if ($kka->status == 6) 
							{
								if ($posisi_auditor == 1 || $this->auth->role_id() == 1) 
								{
									?>
									<div class="form-group row">
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<?php
											if ($cek_posisi_dalnis) 
											{
												?>
												<button onclick="return confirm('Apakah anda yakin akan mengajukan KKA kepada Pengendali Teknis?');" type="submit" name="ajukan_kt" value="ajukan" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Teknis</button>

												<?php
											}
											else
											{
												?>
												<button onclick="return confirm('Apakah anda yakin akan mengajukan KKA kepada Pengendali Mutu?');" type="submit" name="ajukan_kt" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Mutu</button>
												<?php
											}
											?>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menolak KKA?');" type="submit" name="tolak_kt" value="tolak_kt" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
										</div>
									</div>
									<?php
								}
								else
								{
									?>
									<div class="form-group row">
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
									</div>
									<?php
								}
								?>
								<?php
							}
							else if ($kka->status == 1) 
							{
								if ($posisi_auditor == 3 || $this->auth->role_id() == 1) 
								{
									if ($cek_posisi_daltu) 
									{
										$label = 'Setujui Dan Ajukan Ke Pengendali Mutu';
									}
									else
									{
										$label = 'Setujui';
									}
									?>
									<div class="form-group row">
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan mengajukan KKA?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> <?=$label?></button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menolak KKA?');" type="submit" name="tolak_dalnis" value="tolak_dalnis" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
										</div>
									</div>
									<?php
								}
								else
								{
									?>
									<div class="form-group row">
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
									</div>
									<?php
								}
							}
							else if ($kka->status == 2) 
							{
								if ($posisi_auditor == 2 || $this->auth->role_id() == 1) 
								{
									?>
									<div class="form-group row">
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menerima KKA?');" type="submit" name="terima_daltu" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setujui</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menolak KKA?');" type="submit" name="tolak_daltu" value="tolak_dalnis" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
										</div>
									</div>
									<?php
								}
								else
								{
									?>
									<div class="form-group row">
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
									</div>
									<?php
								}
							}
							else
							{
								?>
								<div class="form-group row">
									<div class="col-sm-12">
										<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
									</div>
								</div>
								<?php
							}
						}
						else
						{
							?>
							<div class="form-group row">
								<div class="col-sm-12">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
								</div>
							</div>
							<?php
						}
						?>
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
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($internal_id)?>");
		});
	});
</script>