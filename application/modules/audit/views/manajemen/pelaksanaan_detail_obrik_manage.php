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
									if ($header->menimbang != '') 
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
						if ($obrik_detail)
						{
							?>
							<div class="form-group row mb-0">
								<div class="col-sm-12">
									<div class="card card-danger card-outline card-outline-tabs">
										<div class="card-header p-0 border-bottom-0">
											<ul class="nav nav-tabs" id="textArea" role="tablist">
												<?php
												$no_obrik_detail = 1;
												foreach ($obrik_detail as $row_obrik) 
												{
													if ($no_obrik_detail == 1) 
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
														<a class="nav-link <?=$active?>" id="obrik-<?=$row_obrik->id?>-tab" data-toggle="pill" href="#obrik-<?=$row_obrik->id?>" role="tab" aria-controls="obrik-<?=$row_obrik->id?>" aria-selected="<?=$seleted?>" style="font-weight: 800;">Obrik <?=$no_obrik_detail++?></a>
													</li>
													<?php
												}
												?>
											</ul>
										</div>
										<div class="card-body">
											<div class="tab-content" id="textAreaContent">
												<?php
												$no_obrik_detail = 1;
												foreach ($obrik_detail as $row_obrik) 
												{
													if ($no_obrik_detail == 1) 
													{
														$fade = 'tab-pane fade show active';
													}
													else
													{
														$fade = 'tab-pane fade';
													}

													$this->db->select("*", false);
													$this->db->from("z_audit_internal_obrik_detail_lain");
													$this->db->where("internal_id", $internal_id);
													$this->db->where("internal_obrik_id", $internal_obrik_id);
													$this->db->where("internal_obrik_detail_id", $row_obrik->id);
													$this->db->where("deleted", 0);
													$this->db->order_by("nama","ASC");
													$obrik_detail_lain = $this->db->get()->result();

													$this->db->select("*", false);
													$this->db->from("z_audit_internal_lampiran");
													$this->db->where("internal_id", $internal_id);
													$this->db->where("kategori", "LAMPIRAN DATA OBRIK");
													$this->db->where("kode", $row_obrik->id);
													$this->db->where("deleted", 0);
													$this->db->order_by("created_on","DESC");
													$lampiran = $this->db->get()->result();

													$no_obrik_detail++;
													?>
													<div class="<?=$fade?>" id="obrik-<?=$row_obrik->id?>" role="tabpanel" aria-labelledby="obrik-<?=$row_obrik->id?>-tab">
														<div class="form-group row">
															<div class="col-12">
																<center>
																	<h6 style="margin: 0px;padding: 5px;background: #FF9800;color: white;border-radius: 10px 10px 0px 0px;font-weight:800;"><i class="ion ion-clipboard mr-1"></i> Data Satker</h6>
																	<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
																</center>
															</div>
															<div class="col-sm-6">
																<table class="table table-bordered table-sm" style="font-size: 14px;">
																	<tr>
																		<th width="20%">Satker</th>
																		<td width="1%">:</td>
																		<td><?=$row_obrik->satker?></td>
																	</tr>
																	<?php
																	if ($row_obrik->nama != '') 
																	{
																		?>
																		<tr>
																			<th width="30%">Nama Kepala Satker</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->nama?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->nip != '') 
																	{
																		?>
																		<tr>
																			<th width="30%">NIP Kepala Satker</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->nip?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->jalan != '') 
																	{
																		?>
																		<tr>
																			<th width="20%">Nama Jalan</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->jalan?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->desa != '') 
																	{
																		?>
																		<tr>
																			<th width="20%">Nama Desa</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->desa?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->kelurahan != '') 
																	{
																		?>
																		<tr>
																			<th width="20%">Kelurahan</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->kelurahan?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->Kecamatan != '') 
																	{
																		?>
																		<tr>
																			<th width="20%">Kecamatan</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->Kecamatan?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->kode_pos != '') 
																	{
																		?>
																		<tr>
																			<th width="20%">Kode Pos</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->kode_pos?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->kab_kota != '') 
																	{
																		?>
																		<tr>
																			<th width="20%">Kab / Kota</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->kab_kota?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->telepon != '') 
																	{
																		?>
																		<tr>
																			<th width="20%">Telepon</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->telepon?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->fax != '') 
																	{
																		?>
																		<tr>
																			<th width="20%">Fax</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->fax?></td>
																		</tr>
																		<?php
																	}
																	?>
																</table>
															</div>
															<div class="col-sm-6">
																<table class="table table-bordered table-sm" style="font-size: 14px;">
																	<?php
																	if ($row_obrik->email != '') 
																	{
																		?>
																		<tr>
																			<th width="20%">Email</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->email?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->kpa != '') 
																	{
																		?>
																		<tr>
																			<th width="30%">Nama KPA</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->kpa?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->ppk != '') 
																	{
																		?>
																		<tr>
																			<th width="30%">Nama PPK</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->ppk?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->ppspm != '') 
																	{
																		?>
																		<tr>
																			<th width="30%">Nama PPSPM</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->ppspm?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->bendahara != '') 
																	{
																		?>
																		<tr>
																			<th width="30%">Nama Bendahara</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->bendahara?></td>
																		</tr>
																		<?php
																	}
																	if ($row_obrik->staf != '') 
																	{
																		?>
																		<tr>
																			<th width="30%">Nama Staf</th>
																			<td width="1%">:</td>
																			<td><?=$row_obrik->staf?></td>
																		</tr>
																		<?php
																	}
																	?>
																</table>
															</div>
															<?php
															if ($row_obrik->data_umum_lainnya != '') 
															{
																?>
																<div class="col-sm-12">
																	<table class="table table-bordered table-sm" style="font-size: 14px;">
																		<tr>
																			<th><b>Data Umum Lainnya</b> : </th>
																		</tr>
																		<tr>
																			<td><?=$row_obrik->data_umum_lainnya?></td>
																		</tr>
																	</table>
																</div>
																<?php
															}
															?>
															<div class="col-12">
																<center>
																	<h6 style="margin: 0px;padding: 5px;background: #FF9800;color: white;border-radius: 10px 10px 0px 0px;font-weight:800;"><i class="ion ion-clipboard mr-1"></i> Jabatan Lainnya</h6>
																	<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
																</center>
															</div>
															<div class="col-sm-12">
																<table class="table table-sm table-bordered" style="font-size: 14px;">
																	<thead>
																		<tr>
																			<th>No</th>
																			<th>Jabatan</th>
																			<th>Nama</th>
																			<th>Nip</th>
																		</tr>
																	</thead>
																	<tbody>
																		<?php
																		if ($obrik_detail_lain) 
																		{
																			$no_lainnya = 1;
																			foreach ($obrik_detail_lain as $row_obrik_lain) 
																			{
																				?>
																				<tr>
																					<td width="1%" align="center"><?=$no_lainnya++?>.</td>
																					<td><?=$row_obrik_lain->jabatan?></td>
																					<td><?=$row_obrik_lain->nama?></td>
																					<td><?=$row_obrik_lain->nip?></td>
																				</tr>
																				<?php
																			}
																		}
																		else
																		{
																			?>
																			<tr>
																				<td colspan="4">
																					<center>
																						<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data lainnya belum tersedia</h6>
																					</center>
																				</td>
																			</tr>
																			<?php
																		}
																		?>
																	</tbody>
																</table>
															</div>
															<div class="col-12">
																<center>
																	<h6 style="margin: 0px;padding: 5px;background: #FF9800;color: white;border-radius: 10px 10px 0px 0px;font-weight:800;"><i class="ion ion-clipboard mr-1"></i> File Pendukung Lainnya</h6>
																	<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
																</center>
															</div>
															<div class="col-12">
																<table class="table table-sm" style="font-size: 14px;">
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
																		if ($lampiran) 
																		{
																			$no_lampiran = 1;
																			foreach ($lampiran as $row_lampiran) 
																			{
																				?>
																				<tr>
																					<td width="1%" align="center"><?=$no_lampiran++?></td>
																					<td width="30%">
																						<i style="font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_lampiran->auditor_nama?></i>
																						<br>
																						<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_lampiran->created_on?></i>
																					</td>
																					<td>
																						<i style="font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_lampiran->file_pendukung?>" target="_blank" style="color: blue;"><?=$row_lampiran->file_pendukung?></a></i>
																						<br>
																						<i style="font-size:14px"><b>Keterangan</b> : <?=$row_lampiran->keterangan?></i>
																						<?php
																						if ($row_lampiran->deleted == 1) 
																						{
																							?>
																							<br>
																							<br>
																							<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_lampiran->auditor_nama_deleted?></i>
																							<br>
																							<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_lampiran->modified_on?></i>
																							<?php
																						}
																						?>
																						<br>
																					</td>
																					<td width="10%" align="center">
																						<?php
																						if ($tipe != 'lihat') 
																						{
																							if ($obrik->status == 0 || $obrik->status == 3) 
																							{
																								if ($row_lampiran->deleted != 1) 
																								{
																									if ($row_lampiran->created_by == $this->auth->user_id()) 
																									{
																										?>
																										<a class="btn btn-default btn-sm" id="ubah-lampiran-<?=$row_lampiran->id?>" style="cursor: pointer;" title="Ubah Lampiran"><i class="ion-edit"></i></a>
																										<a class="btn btn-default btn-sm" id="hapus-lampiran-<?=$row_lampiran->id?>" style="cursor: pointer;" title="Hapus Lampiran"><i class="ion-ios-trash-outline mr-1 ml-1"></i></a>
																										<?php
																									}
																								}
																							}
																						}
																						?>
																					</td>
																				</tr>
																				<script type="text/javascript">
																					$('#ubah-lampiran-<?=$row_lampiran->id?>').bind('click', function(e) {
																						e.preventDefault();
																						$.ajax({
																							url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_obrik_lampiran/<?=base64_encode($internal_id)?>/<?=base64_encode($internal_obrik_id)?>/<?=base64_encode($row_obrik->id)?>/<?=base64_encode($row_lampiran->id)?>',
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
																					$('#hapus-lampiran-<?=$row_lampiran->id?>').bind('click', function(e) {
																						var setuju = confirm('Apakah anda yakin akan menghapus lampiran ini?');
																						if(setuju==true)
																						{
																							window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_obrik_lampiran_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($internal_obrik_id)?>/<?=base64_encode($row_lampiran->id)?>");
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
																						<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data lampiran belum tersedia</h6>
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
																		if ($obrik->status == 0 || $obrik->status == 3) 
																		{
																			// if ($obrik->created_by == $this->auth->user_id() || $this->auth->role_id() == 1) 
																			// {
																				?>
																				<tfoot>
																					<tr>
																						<td colspan="4">
																							<a class="btn btn-app" id="obrik-lampiran-upload-<?=$row_obrik->id?>" style="width: 100%;margin: 0px;">
																								<i class="fas fa-upload"></i> Upload Dokumen Lainnya
																							</a>
																						</td>
																					</tr>
																				</tfoot>
																				<?php
																			}
																		// }
																	}
																	?>
																</table>
															</div>
														</div>
													</div>
													<script type="text/javascript">
														var oTable;
														$(document).ready(function(){
															oTable = $("#datatable-<?=$row_obrik->id?>").dataTable();
															$('#obrik-lampiran-upload-<?=$row_obrik->id?>').bind('click', function(e) {
																e.preventDefault();
																$.ajax({
																	url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_obrik_lampiran/<?=base64_encode($internal_id)?>/<?=base64_encode($internal_obrik_id)?>/<?=base64_encode($row_obrik->id)?>',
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
							if ($obrik->status != 4) 
							{
								?>
								<div class="form-group row">
									<label class="col-sm-2 col-form-label">Isi Komentar :</label>
									<div class="col-sm-12">
										<textarea type="text" rows="4" class="form-control" name="komentar" id="komentar" placeholder="Komentar"></textarea>
										<input type="hidden" name="internal_id" value="<?=$internal_id?>">
										<input type="hidden" name="internal_obrik_id" value="<?=$internal_obrik_id?>">
										<input type="hidden" name="created_by" value="<?=$obrik->created_by?>">
									</div>
								</div>
								<?php
							}
						}
						?>

						<?php
						if ($tipe != 'lihat') 
						{
							if ($obrik->status == 0 || $obrik->status == 3) 
							{
								if ($obrik->created_by == $this->auth->user_id() || $this->auth->role_id() == 1) 
								{
									?>
									<div class="form-group row">
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<button type="button" id="ubah_obrik" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah Data Auditee</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan mengajukan data Obrik kepada KT?');" type="submit" name="ajukan" value="ajukan" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Ketua Tim</button>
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
							else if ($obrik->status == 1) 
							{
								if ($posisi_auditor == 1 || $this->auth->role_id() == 1) 
								{
									?>
									<div class="form-group row">
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menyetujui data Obrik?');" type="submit" name="setuju" value="setuju" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menolak data Obrik?');" type="submit" name="tolak" value="tolak" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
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
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($internal_id)?>/?tabs=obrik");
		});

		$('#ubah_obrik').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data Obrik akan diubah?');
			if(setuju==true)
			{
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_obrik_edit/<?=base64_encode($internal_id)?>/<?=base64_encode($internal_obrik_id)?>");
			}
		});
	});
</script>