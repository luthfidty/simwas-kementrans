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
								<table class="table table-sm">
									<tr style="font-size: 14px;">
										<th width="15%">Nomor Surat Tugas</th>
										<td width="1%">:</td>
										<td><?=$surat_tugas->nomor?></td>
									</tr>
									<?php
									if (trim($header->menimbang) != '') 
									{
										?>
										<tr style="font-size: 14px;">
											<th width="15%">Menimbang</th>
											<td width="1%">:</td>
											<td><?=$header->menimbang?></td>
										</tr>
										<?php
									}
									if ($header->tugas != '') 
									{
										?>
										<tr style="font-size: 14px;">
											<th width="15%">Tugas</th>
											<td width="1%">:</td>
											<td><?=$header->tugas?></td>
										</tr>
										<?php
									}
									?>
									<tr style="font-size: 14px;">
										<th width="15%">Tanggal Pelaksanaan</th>
										<td width="1%">:</td>
										<td><?=tanggal($header->start_date)?> s/d <?=tanggal($header->end_date)?></td>
									</tr>
									<tr style="font-size: 14px;">
										<th width="15%">Nomor PKA</th>
										<td width="1%">:</td>
										<td><?=$pka->nomor?></td>
									</tr>
									<?php
									if ($pka->tipe == 'INPUT') 
									{
										?>
										<tr style="font-size: 14px;">
											<th width="15%">Tujuan</th>
											<td width="1%">:</td>
											<td><?=$pka->tujuan?></td>
										</tr>
										<tr style="font-size: 14px;">
											<th width="15%">Ruang Lingkup</th>
											<td width="1%">:</td>
											<td><?=$pka->ruang_lingkup?></td>
										</tr>
										<tr style="font-size: 14px;">
											<th width="15%">TAO & FAO</th>
											<td width="1%">:</td>
											<td>
												<table class="table table-bordered table-sm" style="font-size: 14px;">
													<thead>
														<tr>
															<th>No.</th>
															<th>Deskripsi TAO</th>
															<th>Deskripsi FAO</th>
														</tr>
													</thead>
													<tbody>
														<?php
														$no_tao = 1;
														foreach ($tao as $row_tao) 
														{
															?>
															<tr>
																<td width="1%" align="center"><?=$no_tao++?></td>
																<td><?=$row_tao->judul?></td>
																<td><?=$row_tao->judul_fao?></td>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
											</td>
										</tr>
										<tr style="font-size: 14px;">
											<th width="15%">Langkah Kerja</th>
											<td width="1%">:</td>
											<td>
												<?php
												$no_tao = 1;
												foreach ($tao as $row_tao) 
												{
													?>
													<div class="form-group row">
														<div class="col-sm-12">
															<table class="table table-bordered table-sm" width="100%" style="font-size: 14px;">
																<tr>
																	<td colspan="4" style="background: #c6f6ff;">
																		<h6 style="margin: 0px;font-weight: 800;">
																			<i class="ion-clipboard mr-1"></i> <?=$no_tao++?>. <?=$row_tao->judul?>
																		</h6>
																	</td>
																	<?php
																	if ($tipe == 'manage') 
																	{
																		if ($pka->status == 0) 
																		{
																			?>
																			<td style="background: #c6f6ff;">&nbsp;</td>
																			<?php
																		}
																	}
																	?>
																</tr>
																<tr>
																	<th>No.</th>
																	<th>Prosedur</th>
																	<th>Auditor</th>
																	<th>Waktu</th>
																	<?php
																	if ($tipe == 'manage') 
																	{
																		if ($pka->status == 0) 
																		{
																			?>
																			<th>&nbsp;</th>
																			<?php
																		}
																	}
																	?>
																</tr>
																<?php
																$no_kka = 1;
																$this->db->select("a.*, b.nama as auditor_nama", false);
																$this->db->from("z_audit_internal_kka a");
																$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
																$this->db->where("a.internal_id", $internal_id);
																$this->db->where("a.internal_pka_id", $pka->id);
																$this->db->where("a.internal_tao_id", $row_tao->id);
																$this->db->where("a.deleted", 0);
																$this->db->order_by("a.urutan");
																$kka = $this->db->get()->result();
																if ($kka) 
																{
																	foreach ($kka as $row_kka) 
																	{
																		$this->db->select("*", false);
																		$this->db->from("z_audit_internal_lampiran");
																		$this->db->where("kategori", "KKA KT");
																		$this->db->where("kode", $row_kka->id);
																		$this->db->where("deleted", 0);
																		$lampiran = $this->db->get()->result();
																		?>
																		<tr>
																			<td align="center" width="1%"><?=$no_kka++?></td>
																			<td width="50%">
																				<?=$row_kka->langkah_kerja?>
																				<?php
																				if ($lampiran) 
																				{
																					?>
																					<br>
																					<table style="width: 100%">
																						<?php
																						$no_lampiran = 1;
																						foreach ($lampiran as $row_lampiran) 
																						{
																							?>
																							<tr>
																								<td>
																									<label class="col-sm-12 col-form-label"><b><i class="ion-android-attach mt-2"></i></b> &nbsp;Attachment <?=$no_lampiran?> : <a href="<?=base_url().'uploads/lampiran/'.$row_lampiran->file_pendukung?>" target="_blank"><?=$row_lampiran->file_pendukung?></a>
																										<br>
																										<i class="ion-ios-paper-outline"></i> Keterangan <?=$no_lampiran?> : <span style="color: grey;font-weight: 300;"><?=$row_lampiran->keterangan?></span>
																									</label>
																								</td>
																								<?php
																								if ($tipe == 'manage') 
																								{
																									if ($pka->status == 0) 
																									{
																										?>
																										<td align="center" style="vertical-align: middle;" title="Ubah Lampiran">
																											<a href="#" id="edit-lampiran-<?=$row_lampiran->id?>"><i class="ion-edit"></i></a>
																										</td>
																										<?php
																									}
																								}
																								?>
																							</tr>
																							<script type="text/javascript">
																								$('#edit-lampiran-<?=$row_lampiran->id?>').bind('click', function(e) {
																									e.preventDefault();
																									$.ajax({
																										url: '<?php echo site_url();?>audit/manajemen/save_jawaban_file_kka_kt/<?=base64_encode($internal_id)?>/<?=base64_encode($pka_id)?>/<?=base64_encode($row_kka->id)?>/<?=base64_encode($row_lampiran->id)?>',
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
																							</script>
																							<?php
																							$no_lampiran++;
																						}
																						?>
																					</table>
																					<?php
																				}
																				?>
																				
																			</td>
																			<td><i class="ion-person mr-1"></i><?=$row_kka->auditor_nama?></td>
																			<td width="20%"><i class="ion-ios-clock-outline mr-1"></i> <?=tanggal($row_kka->start_date)?> - <?=tanggal($row_kka->end_date)?></td>
																			<?php
																			if ($tipe == 'manage') 
																			{
																				if ($pka->status == 0) 
																				{
																					?>
																					<td align="center">
																						<button id="upload-file-<?=$row_kka->id?>" type="button" class="btn btn-default btn-sm" title="Upload File Pendukung" style="width: 100%;"><i class="ion-ios-cloud-upload-outline"></i></button>
																					</td>
																					<?php
																				}
																			}
																			?>
																		</tr>
																		<script type="text/javascript">
																			$('#upload-file-<?=$row_kka->id?>').bind('click', function(e) {
																				e.preventDefault();
																				$.ajax({
																					url: '<?php echo site_url();?>audit/manajemen/save_jawaban_file_kka_kt/<?=base64_encode($internal_id)?>/<?=base64_encode($pka_id)?>/<?=base64_encode($row_kka->id)?>',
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
																		</script>
																		<?php
																	}
																}
																?>
															</table>
														</div>
													</div>
													<?php
												}
												?>
											</td>
										</tr>
										<?php
									}
									else
									{
										?>
										<tr style="font-size: 14px;">
											<th width="15%">File Pendukung</th>
											<td width="1%">:</td>
											<td><i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$pka->file_pendukung?>" target="_blank"><?=$pka->file_pendukung?></a></i></td>
										</tr>
										<tr style="font-size: 14px;">
											<th width="15%">Keterangan PKA</th>
											<td width="1%">:</td>
											<td><?=$pka->keterangan?></td>
										</tr>
										<?php
									}
									?>
									<tr>
										<th width="15%">List Koreksi</th>
										<td width="1%">:</td>
										<td>
											<div class="card direct-chat direct-chat-primary">
												<div class="card-header">
													<h3 class="card-title"><i class="ion-share mr-1"></i> List Koreksi PKA</h3>
													<div class="card-tools">
														<button type="button" class="btn btn-tool" data-card-widget="collapse">
															<i class="fas fa-minus"></i>
														</button>
													</div>
												</div>
												<div class="card-body">
													<table class="table table-sm">
														<thead>
															<tr>
																<th>No</th>
																<th>Created By</th>
																<th>Lampiran</th>
																<th>Aksi</th>
															</tr>
														</thead>
														<tbody>
															<?php
															if ($lampiran_koreksi) 
															{
																$no_koreksi = 1;
																foreach ($lampiran_koreksi as $row_koreksi) 
																{
																	?>
																	<tr>
																		<td width="1%" align="center"><?=$no_koreksi++?></td>
																		<td width="30%">
																			<i style="font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_koreksi->auditor_nama?></i>
																			<br>
																			<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_koreksi->created_on?></i>
																		</td>
																		<td>
																			<i style="font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_koreksi->file_pendukung?>" target="_blank" style="color: blue;"><?=$row_koreksi->file_pendukung?></a></i>
																			<br>
																			<i style="font-size:14px"><b>Keterangan</b> : <?=$row_koreksi->keterangan?></i>
																			<?php
																			if ($row_koreksi->deleted == 1) 
																			{
																				?>
																				<br>
																				<br>
																				<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_koreksi->auditor_nama_deleted?></i>
																				<br>
																				<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_koreksi->modified_on?></i>
																				<?php
																			}
																			?>
																			<br>
																		</td>
																		<td width="10%" align="center">
																			<?php
																			if ($tipe != 'lihat') 
																			{
																				if ($row_koreksi->deleted != 1) 
																				{
																					if ($row_koreksi->created_by == $this->auth->user_id()) 
																					{
																						?>
																						<a class="btn btn-default btn-sm" id="ubah-koreksi-<?=$row_koreksi->id?>" style="cursor: pointer;" title="Ubah Koreksi"><i class="ion-edit"></i></a>
																						<a class="btn btn-default btn-sm" id="hapus-koreksi-<?=$row_koreksi->id?>" style="cursor: pointer;" title="Hapus Koreksi"><i class="ion-ios-trash-outline mr-1 ml-1"></i></a>
																						<?php
																					}
																				}
																			}
																			?>
																		</td>
																	</tr>
																	<script type="text/javascript">
																		$('#ubah-koreksi-<?=$row_koreksi->id?>').bind('click', function(e) {
																			e.preventDefault();
																			$.ajax({
																				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_upload_koreksi/<?=base64_encode($internal_id)?>/<?=base64_encode($pka_id)?>/<?=base64_encode($row_koreksi->id)?>',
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
																		$('#hapus-koreksi-<?=$row_koreksi->id?>').bind('click', function(e) {
																			var setuju = confirm('Apakah anda yakin akan menghapus koreksi ini?');
																			if(setuju==true)
																			{
																				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_hapus_koreksi/<?=base64_encode($internal_id)?>/<?=base64_encode($pka_id)?>/<?=base64_encode($row_koreksi->id)?>");
																			}
																		});	
																	</script>
																	<?php
																}
															}
															else
															{
																?>
																<tr>
																	<td colspan="4">
																		<center>
																			<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data koreksi belum tersedia</h6>
																		</center>
																	</td>
																</tr>
																<?php
															}
															?>
														</tbody>
														<?php
														if ($tipe != 'lihat') 
														{
															if ($pka->status == 1 || $pka->status == 2) 
															{
																?>
																<tfoot>
																	<tr>
																		<td colspan="4">
																			<a class="btn btn-app" id="pka-koreksi-upload" style="width: 100%;margin: 0px;">
																				<i class="fas fa-upload"></i> Upload Koreksi PKA
																			</a>
																		</td>
																	</tr>
																</tfoot>
																<?php
															}
														}
														?>
													</table>
												</div>
											</div>
										</td>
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
										if ($pka->status == 0 || $pka->status == 1 || $pka->status == 2) 
										{
											?>
											<tr>
												<th width="15%">Isi Komentar</th>
												<td width="1%">:</td>
												<td>
													<textarea type="text" rows="4" class="form-control" name="komentar" id="komentar" placeholder="Komentar"></textarea>
													<input type="hidden" name="internal_id" value="<?=$pka->internal_id?>">
													<input type="hidden" name="pka_id" value="<?=$pka_id?>">
													<input type="hidden" name="tipe" value="<?=$tipe?>">
													<input type="hidden" name="ketua_tim" value="<?=$pka->created_by?>">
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
								if ($pka->status == 0) 
								{
									if ($posisi_auditor == 1 || $this->auth->role_id() == 1) 
									{
										?>
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<button type="button" id="ubah_pka" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah PKA</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan mengajukan PKA dengan nomor <?=$pka->nomor?>?');" type="submit" name="ajukan" value="ajukan" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan</button>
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
								else if ($pka->status == 1) 
								{
									if ($posisi_auditor == 2 || $posisi_auditor == 3 || $this->auth->role_id() == 1) 
									{
										if ($cek_posisi_daltu) 
										{
											$label = 'Setujui Dan Ajukan Ke Pengendali Mutu';
										}
										else
										{
											$label = 'Setujui';
										}

										if ($cek_posisi_dalnis) 
										{
											?>
											<div class="col-sm-4">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
											</div>
											<div class="col-sm-4">
												<button onclick="return confirm('Apakah anda yakin akan mengajukan PKA dengan nomor <?=$pka->nomor?>?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> <?=$label?></button>
											</div>
											<div class="col-sm-4">
												<button onclick="return confirm('Apakah anda yakin akan menolak PKA denngan nomor <?=$pka->nomor?>?');" type="submit" name="tolak_dalnis" value="tolak_dalnis" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
											</div>
											<?php
										}
										else
										{
											if ($pka->tipe == 'INPUT') 
											{
												$col = 'col-sm-3';
											}
											else
											{
												$col = 'col-sm-4';
											}
											?>
											<div class="<?=$col?>">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
											</div>
											<?php
											if ($pka->tipe == 'INPUT') 
											{
												?>
												<div class="<?=$col?>">
													<button type="button" id="export-pka" class="btn btn-secondary" style="width: 100%;"><i class="fa fa-download mr-1"></i> Export PKA</button>
												</div>
												<?php
											}
											?>
											<div class="<?=$col?>">
												<button onclick="return confirm('Apakah anda yakin akan menerima PKA dengan nomor <?=$pka->nomor?>?');" type="submit" name="terima_daltu" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setujui</button>
											</div>
											<div class="<?=$col?>">
												<button onclick="return confirm('Apakah anda yakin akan menolak PKA denngan nomor <?=$pka->nomor?>?');" type="submit" name="tolak_daltu" value="tolak_dalnis" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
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
								else if ($pka->status == 2) 
								{
									if ($posisi_auditor == 2 || $this->auth->role_id() == 1) 
									{
										if ($pka->tipe == 'INPUT') 
										{
											$col = 'col-sm-3';
										}
										else
										{
											$col = 'col-sm-4';
										}
										?>
										<div class="<?=$col?>">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<?php
										if ($pka->tipe == 'INPUT') 
										{
											?>
											<div class="<?=$col?>">
												<button type="button" id="export-pka" class="btn btn-secondary" style="width: 100%;"><i class="fa fa-download mr-1"></i> Export PKA</button>
											</div>
											<?php
										}
										?>
										<div class="<?=$col?>">
											<button onclick="return confirm('Apakah anda yakin akan menerima PKA dengan nomor <?=$pka->nomor?>?');" type="submit" name="terima_daltu" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setujui</button>
										</div>
										<div class="<?=$col?>">
											<button onclick="return confirm('Apakah anda yakin akan menolak PKA denngan nomor <?=$pka->nomor?>?');" type="submit" name="tolak_daltu" value="tolak_dalnis" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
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
								if ($posisi_auditor == 1 && $pka->status != 0 || $this->auth->role_id() == 1 && $pka->status != 0 ) 
								{
									?>
									<div class="col-sm-6">
										<button type="button" id="revisi_pka" class="btn btn-danger" style="width: 100%;"><i class="ion-ios-information-outline mr-1"></i> Revisi PKA</button>
									</div>
									<div class="col-sm-6">
										<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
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
							?>
						</div>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function(){
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($internal_id)?>");
		});

		$('#export-pka').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_cetak/<?=base64_encode($internal_id)?>/<?=base64_encode($pka_id)?>","_blank");
		});	

		$('#pka-koreksi-upload').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_upload_koreksi/<?=base64_encode($internal_id)?>/<?=base64_encode($pka_id)?>',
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
		
		$('#revisi_pka').bind('click', function(e) {
			var setuju = confirm('Apakah anda yakin akan merevisi PKA ini?');
			if(setuju==true)
			{
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_revisi/<?=base64_encode($internal_id)?>/<?=base64_encode($pka_id)?>/<?=base64_encode($pka->tipe)?>");
			}
		});

		$('#ubah_pka').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data PKA akan diubah?');
			if(setuju==true)
			{
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_edit/<?=base64_encode($internal_id)?>/<?=base64_encode($pka_id)?>");
			}
		});
	});
</script>