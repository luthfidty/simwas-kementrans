<style type="text/css">
	.nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
		color: #dc3545;
		background-color: #fff;
		border-color: #dee2e6 #dee2e6 #fff;
	}
	a {
		color: #c7c7c7;
		text-decoration: none;
		background-color: transparent;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}
</style>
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
						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<table class="table table-sm" style="font-size: 14px;">
									<tr>
										<th width="15%">Nomor Surat Tugas</th>
										<td width="1%">:</td>
										<td><?=$surat_tugas->nomor?></td>
									</tr>
									<?php
									if (trim($header->menimbang) != '') 
									{
										?>
										<tr>
											<th width="15%">Menimbang</th>
											<td width="1%">:</td>
											<td><?=$header->menimbang?></td>
										</tr>
										<?php
									}
									if ($header->tugas != '') 
									{
										?>
										<tr>
											<th width="15%">Tugas</th>
											<td width="1%">:</td>
											<td><?=$header->tugas?></td>
										</tr>
										<?php
									}
									?>
									<tr>
										<th width="15%">Tanggal Pelaksanaan</th>
										<td width="1%">:</td>
										<td><?=tanggal($header->start_date)?> s/d <?=tanggal($header->end_date)?></td>
									</tr>
								</table>
							</div>
						</div>
						<?php
						if ($temuan)
						{
							?>
							<div class="form-group row mb-0">
								<div class="col-sm-12">
									<div class="card card-danger card-outline card-outline-tabs">
										<div class="card-header p-0 border-bottom-0">
											<ul class="nav nav-tabs" id="textArea" role="tablist">
												<?php
												$no_temuan = 1;
												foreach ($temuan as $row_temuan) 
												{
													if ($no_temuan == 1) 
													{
														$seleted = 'true';
														$active  = 'active';
													}
													else
													{
														$seleted = 'false';
														$active  = '';
													}
													?>
													<li class="nav-item">
														<a class="nav-link <?=$active?>" id="temuan-<?=$row_temuan->id?>-tab" data-toggle="pill" href="#temuan-<?=$row_temuan->id?>" role="tab" aria-controls="temuan-<?=$row_temuan->id?>" aria-selected="<?=$seleted?>" style="font-weight: 800;">Database TL <?=$no_temuan++?></a>
													</li>
													<?php
												}
												?>
											</ul>
										</div>
										<div class="card-body">
											<div class="tab-content" id="textAreaContent">
												<?php
												$no_temuan = 1;
												foreach ($temuan as $row_temuan) 
												{
													if ($no_temuan == 1) 
													{
														$fade = 'tab-pane fade show active';
													}
													else
													{
														$fade = 'tab-pane fade';
													}

													$this->db->select("a.*, b.nama as auditor_nama", false);
													$this->db->from("z_audit_internal_lampiran a");
													$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id","LEFT");
													$this->db->where("a.kategori", "KKSAR LAMPIRAN");
													$this->db->where("a.kode", $row_temuan->id);
													$this->db->where("a.deleted", 0);
													$lampiran = $this->db->get()->result();

													$no_temuan++;
													?>
													<div class="<?=$fade?>" id="temuan-<?=$row_temuan->id?>" role="tabpanel" aria-labelledby="temuan-<?=$row_temuan->id?>-tab">
														<div class="form-group row">
															<div class="col-sm-12">
																<table class="table table-sm" style="font-size: 14px;">
																	<tr>
																		<th width="15%">Database TL</th>
																		<td width="1%">:</td>
																		<td>
																			<?php
																			if ($row_temuan->database_tl == 0) 
																			{
																				echo "<span class='badge badge-danger'>TIDAK</span>";
																			}
																			else
																			{
																				echo "<span class='badge badge-success'>YA</span>";
																			}
																			?>
																		</td>
																	</tr>
																	<tr>
																		<th width="15%">Judul</th>
																		<td width="1%">:</td>
																		<td><?=$row_temuan->judul_temuan?></td>
																	</tr>
																	<?php
																	if ($row_temuan->uraian != '') 
																	{
																		?>
																		<tr>
																			<th>Uraian</th>
																			<td width="1%">:</td>
																			<td><?=$row_temuan->uraian?></td>
																		</tr>
																		<?php
																	}
																	?>
																	<tr>
																		<th width="15%">Nilai</th>
																		<td width="1%">:</td>
																		<td>
																			<table class="table table-bordered table-sm" style="font-size: 14px;">
																				<thead>
																					<tr>
																						<th>No.</th>
																						<th>Satuan Kerja</th>
																						<th>Nilai</th>
																					</tr>
																				</thead>
																				<tbody>
																					<?php
																					$this->db->select("a.*, b.nama as satker_nama", false);
																					$this->db->from("z_audit_internal_kksar_satker a");
																					$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
																					$this->db->where("a.internal_id", $internal_id);
																					$this->db->where("a.internal_kksar_id", $internal_kksar_id);
																					$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
																					$this->db->where("a.deleted", 0);
																					$satker = $this->db->get()->result();

																					$no_satker = 1;
																					$tnilaitemuan = 0;
																					foreach ($satker as $row_satker) 
																					{
																						$tnilaitemuan += $row_satker->nilai;
																						?>
																						<tr>
																							<td align="center" width="1%"><?=$no_satker++?></td>
																							<td><?=$row_satker->satker_nama?></td>
																							<td align="right" width="20%"><?=rupiah($row_satker->nilai)?></td>
																						</tr>
																						<?php
																					}
																					?>
																				</tbody>
																				<tfoot>
																					<tr>
																						<td colspan="2" align="center">Total</td>
																						<td align="right"><?=rupiah($tnilaitemuan)?></td>
																					</tr>
																				</tfoot>
																			</table>
																		</td>
																	</tr>
																	<tr>
																		<th>Rekomendasi</th>
																		<td width="1%">:</td>
																		<td>
																			<table class="table table-bordered table-sm" style="font-size: 14px;">
																				<thead>
																					<tr>
																						<th>No.</th>
																						<th>Satuan Kerja</th>
																						<th>Rekomendasi</th>
																						<th>Nilai Rekomendasi</th>
																					</tr>
																				</thead>
																				<tbody>
																					<?php
																					$this->db->select("a.*, b.nama as satker_nama", false);
																					$this->db->from("z_audit_internal_kksar_rekomendasi a");
																					$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
																					$this->db->where("a.internal_id", $internal_id);
																					$this->db->where("a.internal_kksar_id", $internal_kksar_id);
																					$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
																					$this->db->where("a.deleted", 0);
																					$rekomendasi = $this->db->get()->result();

																					$no_rekomendasi = 1;
																					$tnilairekomendasi = 0;
																					foreach ($rekomendasi as $row_rekomendasi) 
																					{
																						$tnilairekomendasi += $row_rekomendasi->nilai_rekomendasi;
																						?>
																						<tr>
																							<td align="center" width="1%"><?=$no_rekomendasi++?></td>
																							<td><?=$row_rekomendasi->satker_nama?></td>
																							<td><?=$row_rekomendasi->rekomendasi?></td>
																							<td align="right" width="20%"><?=rupiah($row_rekomendasi->nilai_rekomendasi)?></td>
																						</tr>
																						<?php
																					}
																					?>
																				</tbody>
																				<tfoot>
																					<tr>
																						<td colspan="3" align="center">Total</td>
																						<td align="right"><?=rupiah($tnilairekomendasi)?></td>
																					</tr>
																				</tfoot>
																			</table>
																		</td>
																	</tr>
																</table>
															</div>
														</div>
													</div>
													<script type="text/javascript">
														var oTable;
														$(document).ready(function(){
															oTable = $("#datatable-<?=$row_temuan->id?>").dataTable();
														});
													</script>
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

						<div class="form-group row mb-0">
							<div class="col-sm-12">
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
							</div>
						</div>

						<?php
						if ($tipe != 'lihat') 
						{
							if ($kksar->status != 11) 
							{
								?>
								<div class="form-group row">
									<label class="col-sm-2 col-form-label">Isi Komentar :</label>
									<div class="col-sm-12">
										<textarea type="text" rows="4" class="form-control" name="komentar" id="komentar" placeholder="Komentar"></textarea>
										<input type="hidden" name="internal_id" value="<?=$internal_id?>">
										<input type="hidden" name="internal_kksar_id" value="<?=$internal_kksar_id?>">
										<input type="hidden" name="created_by" value="<?=$kksar->created_by?>">
									</div>
								</div>
								<?php
							}
						}
						?>

						<?php
						if ($tipe != 'lihat') 
						{
							if ($kksar->status == 0) 
							{
								if ($posisi_auditor || $this->auth->role_id() == 1) 
								{
									?>
									<div class="form-group row">
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<button type="button" id="ubah_kksar" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah Database TL</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan mengajukan Database TL kepada Inspektur?');" type="submit" name="ajukan_inspektur" value="ajukan_inspektur" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Inspektur</button>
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
							else if ($kksar->status == 4 || $kksar->status == 8 || $kksar->status == 9 || $kksar->status == 10) 
							{
								if ($posisi_auditor == 7 || $this->auth->role_id() == 1) 
								{
									?>
									<div class="form-group row">
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<button type="button" id="ubah_kksar" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah Database TL</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menyetujui Database TL?');" type="submit" name="terima_inspektur" value="terima_inspektur" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju</button>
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
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function(){
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan/<?=base64_encode($internal_id)?>");
		});

		$('#ubah_kksar').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin Database TL akan diubah?');
			if(setuju==true)
			{
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_databasetl_edit/<?=base64_encode($internal_id)?>/<?=base64_encode($internal_kksar_id)?>");
			}
		});
	});
</script>