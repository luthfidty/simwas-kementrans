<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<style type="text/css">
	.img-circle-sm {
		border-radius: 50%;
		width: 32px;
		height: 32px;
		margin: 3px;
	}
	.users-list>li {
		float: left;
		padding: 10px;
		text-align: center;
		width: 10%;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
						<div class="card-tools">
							<?php
							if ($pka->revisi == 1) 
							{
								echo "<i style='font-size:14px;color:#c22030;float: right;' class='ion-ios-pricetags mr-1'> &nbsp;Revisi</i>";
							}
							?>
						</div>
					</div>
					<div class="card-body">
						<div class="form-group row">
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
									<tr>
										<th width="15%">Nomor PKA</th>
										<td width="1%">:</td>
										<td>
											<?=$pka->nomor?> 
										</td>
									</tr>
									<tr>
										<th width="15%">Tujuan</th>
										<td width="1%">:</td>
										<td><?=$pka->tujuan?></td>
									</tr>
									<tr>
										<th width="15%">Ruang Lingkup</th>
										<td width="1%">:</td>
										<td><?=$pka->ruang_lingkup?></td>
									</tr>
									<tr>
										<th width="15%">TAO</th>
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
									<tr>
										<th width="15%">Auditor</th>
										<td width="1%">:</td>
										<td>
											<div class="card-body p-0">
												<ul class="users-list clearfix">
													<?php
													if ($procedure_auditor) 
													{
														foreach ($procedure_auditor as $row_auditor)
														{
															if ($row_auditor->foto != '') 
															{
																$foto = $row_auditor->foto;
															}
															else
															{
																$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
															}
															?>
															<li>
																<img src="<?=$foto?>" class="img-circle-sm" alt="User Image" title="<?=$row_auditor->gelar_depan.' '.$row_auditor->auditor_nama.' '.$row_auditor->gelar_belakang?>" style="width: 32px;height: 32px;">
																<a class="users-list-name" title="<?=$row_auditor->gelar_depan.' '.$row_auditor->auditor_nama.' '.$row_auditor->gelar_belakang?>"><?=$row_auditor->gelar_depan.' '.$row_auditor->auditor_nama.' '.$row_auditor->gelar_belakang?></a>
																<span class="users-list-date"><?=$row_auditor->posisi_name?></span>
															</li>
															<?php
														}
													}
													else
													{
														echo "<i style='font-size:14px;color:#c22030;'> &nbsp;Tidak ada auditor</i>";
													}
													?>
												</ul>
											</div>

											
										</td>
									</tr>
									<tr>
										<th width="15%">Assign</th>
										<td width="1%">:</td>
										<td>
											<?=form_dropdown('assign',$list_assign,set_value('assign',isset($default['assign']) ? $default['assign'] : $assign),'', "id='assign' onchange='getValueAssign(this)' class='form-control assign' style='width: 100%;'")?>
										</td>
									</tr>
									<tr>
										<th width="15%">Status PKA</th>
										<td width="1%">:</td>
										<td>
											<?php
											if ($pka->status == 0) 
											{
												echo "<span class='badge badge-warning'>Belum Diajukan</span>";
											}
											else if ($pka->status == 1) 
											{
												echo "<span class='badge badge-warning'>Sedang Diajukan</span>";
											}
											else if ($pka->status == 2) 
											{
												echo "<span class='badge badge-success'>Telah Disetujui Pengendali Teknis</span>";
											}
											else if ($pka->status == 3) 
											{
												echo "<span class='badge badge-danger'>Telah Ditolak Pengendali Teknis</span>";
											}
											else if ($pka->status == 4) 
											{
												echo "<span class='badge badge-success'>Telah Disetujui Pengendali Mutu</span>";
											}
											else if ($pka->status == 5) 
											{
												echo "<span class='badge badge-danger'>Telah Ditolak Pengendali Mutu</span>";
											}
											?>
										</td>
									</tr>
								</table>
								<hr style="border-top: 1px dashed #c1c1c1">
							</div>
							<div class="col-sm-12">
								<label>Langkah Kerja :</label>
							</div>
							<?php
							foreach ($tao as $row_tao) 
							{
								?>
								<div class="col-sm-12">
									<h6 style="background: #212121;padding: 10px;color: white;font-weight: 800;">
										<i class="ion-clipboard mr-1"></i> <?=$row_tao->judul?> 
										<?php
										if ($pka->revisi == 0 && $pka->status == 2 || $pka->revisi == 0 && $pka->status == 4) 
										{
											?>
											<i class="fa fa-plus action-add-kka-<?=$row_tao->id?>" style="float: right;cursor: pointer;" title="Tambah Langkah Kerja"></i>
											<?php
										}
										?>
										<?php
										if ($posisi_auditor == 1 || $posisi_auditor == 2 || $posisi_auditor == 3 || $this->auth->role_id() == 1) 
										{
											if ($pka->revisi == 0 && $pka->status == 2 || $pka->revisi == 0 && $pka->status == 4) 
											{
												if ($row_tao->locked == 1) 
												{
													?>
													<i class="fa fa-unlock unlock-tao-<?=$row_tao->id?> mr-2" style="float: right;cursor: pointer;color: red;" title="Buka Kembali Langkah Kerja"></i>
													<?php
												}
												else
												{
													?>
													<i class="fa fa-unlock lock-tao-<?=$row_tao->id?> mr-2" style="float: right;cursor: pointer;color: lime;" title="Kunci Langkah Kerja"></i>
													<?php
												}
											}
										}
										?>
									</h6>
									<div class="row">
										<?php
										$no_kka = 1;
										$this->db->select("a.*, b.nama as auditor_nama, b.foto, b.users_id", false);
										$this->db->from("z_audit_internal_kka a");
										$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
										$this->db->where("a.internal_id", $internal_id);
										$this->db->where("a.internal_pka_id", $pka->id);
										$this->db->where("a.internal_tao_id", $row_tao->id);
										$this->db->where("a.deleted", 0);
										if ($assign != '') 
										{
											if ($assign != 'ALL') 
											{
												$this->db->where("a.auditor_id", $assign);
											}
										}
										$this->db->order_by("a.urutan");
										$kka = $this->db->get()->result();

										$this->db->select("*", false);
										$this->db->from("z_audit_internal_kka a");
										$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
										$this->db->where("a.internal_id", $internal_id);
										$this->db->where("a.internal_pka_id", $pka->id);
										$this->db->where("a.internal_tao_id", $row_tao->id);
										$this->db->where("a.deleted", 0);
										$this->db->where("b.users_id", $this->auth->user_id());
										$cek_akses_kka = $this->db->get()->row();
										if ($kka) 
										{
											foreach ($kka as $row_kka) 
											{
												$this->db->select("COUNT(*) as jumlah_komentar", false);
												$this->db->from("z_notifications");
												$this->db->where("tentang", "KOMENTAR KKA");
												$this->db->where("kategori", "KOMENTAR");
												$this->db->where("deleted", 0);
												$this->db->where("kode", $row_kka->id);
												$komentar = $this->db->get()->row();

												if ($row_kka->foto != '') 
												{
													$foto = $row_kka->foto;
												}
												else
												{
													$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
												}

												if ($pka->revisi == 0 && $pka->status == 2 || $pka->revisi == 0 && $pka->status == 4) 
												{
													if ($row_tao->locked == 0) 
													{
														if ($row_kka->auditor_id == $auditor->id) 
														{
															$disabled = '';
															$background = 'background: #008b8b1f;';
															$color = '';
														}
														else
														{
															$disabled = '';
															$background = '';
															$color = '';
														}
													}
													else
													{
														$disabled = 'disabled';
														$background = 'background: #e8e8e8;';
														$color = 'color: #8e8e8e;';
													}
												}
												else
												{
													$disabled = 'disabled';
													$background = 'background: #e8e8e8;';
													$color = 'color: #8e8e8e;';
												}
												?>
												<div class="col-sm-4">
													<div class="card" style="<?=$background?>box-shadow: 5px 5px #d4e0e0;">
														<div class="card-header" style="padding: 10px;">
															<h6 class="card-title"><i>Langkah Ke - <?=$no_kka++?></i></h6>
															<div class="card-tools">
																<?php
																if ($row_tao->locked == 0) 
																{
																	if ($row_kka->single == 1) 
																	{
																		if ($this->auth->user_id() == $row_kka->created_by) 
																		{
																			?>
																			<button type="button" id="ubah-procedure-<?=$row_kka->id?>" class="btn btn-tool" title="Ubah Langkah Kerja"><i class="fa fa-pencil-alt" style="color: blue;"></i></button>
																			<?php
																		}
																	}
																}
																?>
																<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
															</div>
														</div>
														<div class="card-body" style="padding: 10px;font-size: 14px;<?=$color?>">
															<div class="form-group row m-0">
																<label class="col-sm-12 col-form-label pl-0 pr-0"><b style="color: red;">*</b> Langkah :</label>
																<div class="col-sm-12" style="padding: 0px;">
																	<textarea class="form-control" readonly style="font-size: 14px;border: 1px dashed #ced4da !important;"><?=$row_kka->langkah_kerja?></textarea>
																	<br>
																	<?php
																	$this->db->select("*", false);
																	$this->db->from("z_audit_internal_lampiran");
																	$this->db->where("kategori", "KKA KT");
																	$this->db->where("kode", $row_kka->id);
																	$this->db->where("deleted", 0);
																	$lampiran_kt = $this->db->get()->result();

																	if ($lampiran_kt) 
																	{
																		?>
																		<table class="table table-sm m-0">
																			<div class="form-group row m-0">
																				<tr style="background: aliceblue;">
																					<td><b><i class="ion-android-attach mr-2"></i></b>Lampiran Pendukung Ketua Tim : </td>
																				</tr>
																				<?php
																				$no_lampiran_kt = 1;
																				foreach ($lampiran_kt as $row_lampiran_kt) 
																				{
																					?>
																					<tr>
																						<td>
																							<a href="<?=base_url().'uploads/lampiran/'.$row_lampiran_kt->file_pendukung?>" target="_blank"><?=$row_lampiran_kt->file_pendukung?></a>
																							<br>
																							<i class="ion-ios-paper-outline"></i> Keterangan <?=$no_lampiran_kt?> : <span style="color: grey;font-weight: 300;"><?=$row_lampiran_kt->keterangan?></span>
																						</td>
																					</tr>
																					<?php
																					$no_lampiran_kt++;
																				}
																				?>
																			</div>
																		</table>
																		<?php
																	}
																	?>
																</div>
															</div>
															<form id="form_jawaban_<?=$row_kka->id?>">
																<div class="form-group row">
																	<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Hasil Atas Langkah :</label>
																	<div class="col-sm-10">
																		<textarea type="text" class="form-control" name="langkah_jawaban" placeholder="Hasil atas langkah kerja" <?=$disabled?> style="font-size: 14px;color: green;"><?=$row_kka->langkah_jawaban?></textarea>
																	</div>
																	<div class="col-sm-2">
																		<input type="hidden" name="kka_id" value="<?=$row_kka->id?>">
																		<?php
																		if ($row_kka->users_id == $this->auth->user_id()) 
																		{
																			?>
																			<button id="save-jawaban-<?=$row_kka->id?>" type="button" class="btn btn-default btn-sm" title="Simpan Jawaban" style="width: 100%;" <?=$disabled?>><i class="ion-android-checkbox-outline"></i></button>
																			<button id="upload-file-<?=$row_kka->id?>" type="button" class="btn btn-default btn-sm" title="Upload File Pendukung" style="width: 100%;" <?=$disabled?>><i class="ion-ios-cloud-upload-outline"></i></button>
																			<?php
																		}
																		?>
																	</div>
																</div>
															</form>
															<?php
															$this->db->select("*", false);
															$this->db->from("z_audit_internal_lampiran");
															$this->db->where("kategori", "KKA");
															$this->db->where("kode", $row_kka->id);
															$this->db->where("deleted", 0);
															$lampiran = $this->db->get()->result();

															if ($lampiran) 
															{
																?>
																<table class="table table-sm">
																	<div class="form-group row m-0">
																		<tr style="background: #FFEB3B;">
																			<td colspan="2" align="center">File Pendukung Atas Hasil Langkah</td>
																		</tr>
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
																				if ($row_tao->locked == 0) 
																				{
																					?>
																					<td align="center" style="vertical-align: middle;" title="Ubah Lampiran">
																						<a href="#" id="edit-lampiran-<?=$row_lampiran->id?>"><i class="ion-edit"></i></a>
																					</td>
																					<?php
																				}
																				?>
																			</tr>
																			<script type="text/javascript">
																				$('#edit-lampiran-<?=$row_lampiran->id?>').bind('click', function(e) {
																					e.preventDefault();
																					$.ajax({
																						url: '<?php echo site_url();?>audit/manajemen/save_jawaban_file_kka/<?=base64_encode($internal_id)?>/<?=base64_encode($internal_pka_id)?>/<?=base64_encode($row_kka->id)?>/<?=base64_encode($row_lampiran->id)?>',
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
																	</div>
																</table>
																<?php
															}
															?>

															<hr style="border-top: 1px dashed #c1c1c1">
															<div class="form-group row">
																<div class="col-sm-12">
																	<div class="card direct-chat direct-chat-danger collapsed-card">
																		<div class="card-header">
																			<h3 class="card-title"><i class="ion-ios-chatboxes-outline mr-1"></i> List Komentar</h3>
																			<div class="card-tools">
																				<span data-toggle="tooltip" title="3 New Messages" class="badge badge-danger"><?=$komentar->jumlah_komentar?></span>
																				<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
																			</div>
																		</div>
																		<div class="card-body">
																			<div class="direct-chat-messages" style="max-height: 250px;height: auto;">
																				<div id="body-komentar-<?=$row_kka->id?>"></div>

																			</div>
																			<?php
																			if ($pka->revisi == 0 && $pka->status == 2 || $pka->revisi == 0 && $pka->status == 4) 
																			{
																				if ($row_tao->locked == 0) 
																				{
																					?>
																					<form id="form_komentar_<?=$row_kka->id?>">
																						<div class="form-group row" style="padding: 10px;border-top: 1px dashed #ccc;">
																							<input type="hidden" name="kka_id" value="<?=$row_kka->id?>">
																							<input type="hidden" name="auditor_id" value="<?=$row_kka->auditor_id?>">
																							<input type="hidden" name="internal_id" value="<?=$internal_id?>">
																							<input type="hidden" name="internal_pka_id" value="<?=$internal_pka_id?>">
																							<label class="col-sm-12 col-form-label">Komentar :</label>
																							<div class="col-sm-10">
																								<textarea type="text" class="form-control" name="komentar" id="komentar-<?=$row_kka->id?>" placeholder="Isi komentar"></textarea>
																							</div>
																							<div class="col-sm-2">
																								<button id="save-komentar-<?=$row_kka->id?>" type="button" class="btn btn-default btn-sm" title="Kirim Komentar" style="width: 100%;"><i class="ion-android-send"></i></button>
																							</div>
																						</div>
																					</form>
																					<?php
																				}
																			}
																			?>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="card-footer" style="padding: 10px;">
															<table class="table table-sm" style="font-size: 14px;margin: 0px;">
																<tr>
																	<td><img src="<?=$foto?>" class="img-circle-sm"></td>
																	<td><?=$row_kka->auditor_nama?></td>
																	<td>
																		<?php
																		if ($row_kka->single == 1) 
																		{
																			?>
																			<i class="ion-ios-clock-outline mr-1"></i> <?=$row_kka->realisasi?> Jam
																			<?php
																		}
																		else
																		{
																			?>
																			<i class="ion-ios-clock-outline mr-1"></i> <?=$row_kka->waktu?> Jam
																			<?php
																		}
																		?>
																	</td>
																</tr>
															</table>

														</div>
													</div>
												</div>
												<script type="text/javascript">
													$(document).ready(function() {
														const Toast = Swal.mixin({
															toast: true,
															position: 'bottom-end',
															showConfirmButton: false,
															timer: 3000
														});

														$('#save-jawaban-<?=$row_kka->id?>').bind('click', function(e) {
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/audit/manajemen/save_jawaban_kka/') ?>',
																data: $('#form_jawaban_<?=$row_kka->id?>').serialize(),
																dataType: 'json',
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
																success: function (dt) {
																	$.unblockUI();
																	Toast.fire({
																		icon: dt.status,
																		title: dt.msg
																	});
																}
															});
														});

														$('#save-komentar-<?=$row_kka->id?>').bind('click', function(e) {
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/audit/manajemen/save_komentar_kka/') ?>',
																data: $('#form_komentar_<?=$row_kka->id?>').serialize(),
																dataType: 'json',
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
																success: function (dt) {
																	$.unblockUI();
																	Toast.fire({
																		icon: dt.status,
																		title: dt.msg
																	});
																	$('#komentar-<?=$row_kka->id?>').val('');
																	$('#komentar-<?=$row_kka->id?>').focus();
																}
															});
														});

														$('#upload-file-<?=$row_kka->id?>').bind('click', function(e) {
															e.preventDefault();
															$.ajax({
																url: '<?php echo site_url();?>audit/manajemen/save_jawaban_file_kka/<?=base64_encode($internal_id)?>/<?=base64_encode($internal_pka_id)?>/<?=base64_encode($row_kka->id)?>',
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

														$('#ubah-procedure-<?=$row_kka->id?>').bind('click', function(e) {
															e.preventDefault();
															$.ajax({
																url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_add/<?=base64_encode($row_kka->internal_id)?>/<?=base64_encode($row_kka->internal_pka_id)?>/<?=base64_encode($row_kka->internal_tao_id)?>/<?=base64_encode($row_kka->id)?>',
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

														setInterval(function() {
															var kka_id = '<?=base64_encode($row_kka->id)?>';
															$.ajax({
																type: "POST",
																url: "<?php echo site_url('audit/manajemen/pelaksanaan_detail_kka_komentar') ?>"+"/"+kka_id,
																dataType: "html",
																success: function(response_body) {
																	$("#body-komentar-<?=$row_kka->id?>").html(response_body);
																}
															});
														}, 2000);

													});
												</script>
												<?php
											}

											if ($pka->revisi == 0 && $pka->status == 2 || $pka->revisi == 0 && $pka->status == 4) 
											{
												if ($row_tao->locked == 0) 
												{
													if ($cek_akses_kka) 
													{
														$disabled_tao = '';
													}
													else
													{
														$disabled_tao = 'disabled';
													}
												}
												else
												{
													$disabled_tao = 'disabled';
												}
											}
											else
											{
												$disabled_tao = 'disabled';
											}
											?>
											<div class="col-sm-12">
												<div class="form-group">
													<form id="form_kesimpulan_<?=$row_tao->id?>">
														<label>
															Kesimpulan Atas Langkah Kerja Diatas : 
															<?php
															if ($row_tao->modified_by != '') 
															{
																?>
																<br>
																<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> Last Modified by <?=$row_tao->auditor_modified_by?></i>
																<br>
																<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_tao->modified_on?></i>
																<?php
															}
															?>
														</label>
														<textarea name="kesimpulan" class="form-control textarea" id="kesimpulan-<?=$row_tao->id?>" placeholde="Kesimpulan dari langkah kerja diatas" <?=$disabled_tao?>><?=$row_tao->kesimpulan?></textarea>
														<input type="hidden" name="tao_id" value="<?=$row_tao->id?>">
													</form>
												</div>
											</div>
											<div class="col-sm-12">
												<div class="form-group">
													<input id="my-file" type="file" name="my-file" style="display: none;" onchange="" accept="image/*"/>
													<button id="save-kesimpulan-<?=$row_tao->id?>" type="button" class="btn btn-default btn-sm" title="Simpan Kesimpulan" style="width: 100%;" <?=$disabled_tao?>>Simpan Kesimpulan <i class="fa fa-check"></i></button>
												</div>
											</div>
											<?php
										}
										else
										{
											?>
											<div class="col-sm-12">
												<div class="alert alert-danger alert-dismissible" style="background: #ff7368;">
													<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
													<h6 class="m-0" style="font-weight: 800;"><i class="icon fa fa-ban"></i> Langkah Kerja Tidak Tersedia</h6>
												</div>
											</div>
											<?php
										}
										?>
									</div>
								</div>
								<script type="text/javascript">
									$(document).ready(function() {
										const Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 3000
										});

										tinymce.init({
											selector: '#kesimpulan-<?=$row_tao->id?>',
											plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
											menubar: 'file edit view insert format tools table help',
											toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
											file_picker_callback: function (callback, value, meta) {
												if (meta.filetype == 'image') {
													var input = document.getElementById('my-file');
													input.click();
													input.onchange = function () {
														var file = input.files[0];
														var reader = new FileReader();
														reader.onload = function (e) {
															callback(e.target.result, {
																alt: file.name
															});
														};
														reader.readAsDataURL(file);
													};
												}
											},
											height: 400,
											toolbar_mode: 'sliding',
											setup: function (editor) {
												editor.on('change', function () {
													editor.save();
												});
											}
										});
										// $('.textarea').summernote()

										$('.action-add-kka-<?=$row_tao->id?>').bind('click', function(e) {
											e.preventDefault();
											$.ajax({
												url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_add/<?=base64_encode($internal_id)?>/<?=base64_encode($internal_pka_id)?>/<?=base64_encode($row_tao->id)?>',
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

										$('.lock-tao-<?=$row_tao->id?>').bind('click', function(e) {
											e.preventDefault();
											var setuju = confirm('Apakah anda yakin akan mengunci langkah kerja?');
											if(setuju==true)
											{
												var tao_id = '<?=base64_encode($row_tao->id)?>';
												$.ajax({
													type: 'post',
													url: '<?php echo site_url('/audit/manajemen/save_lock_tao') ?>'+'/'+tao_id,
													dataType: 'json',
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
													success: function (dt) {
														$.unblockUI();
														Toast.fire({
															icon: dt.status,
															title: dt.msg
														});

														if (dt.status == 'success') 
														{
															$.blockUI({ css: { 
																border: 'none', 
																backgroundColor: '#000', 
																'-webkit-border-radius': '10px', 
																'-moz-border-radius': '10px', 
																opacity: .5, 
																color: '#fff'
															} });
															location.reload();
														}
													}
												});
											}
										});

										$('.unlock-tao-<?=$row_tao->id?>').bind('click', function(e) {
											e.preventDefault();
											var setuju = confirm('Apakah anda yakin akan membuka kembali langkah kerja?');
											if(setuju==true)
											{
												var tao_id = '<?=base64_encode($row_tao->id)?>';
												$.ajax({
													type: 'post',
													url: '<?php echo site_url('/audit/manajemen/save_unlock_tao') ?>'+'/'+tao_id,
													dataType: 'json',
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
													success: function (dt) {
														$.unblockUI();
														Toast.fire({
															icon: dt.status,
															title: dt.msg
														});

														if (dt.status == 'success') 
														{
															$.blockUI({ css: { 
																border: 'none', 
																backgroundColor: '#000', 
																'-webkit-border-radius': '10px', 
																'-moz-border-radius': '10px', 
																opacity: .5, 
																color: '#fff'
															} });
															location.reload();
														}
													}
												});
											}
										});

										$('#save-kesimpulan-<?=$row_tao->id?>').bind('click', function(e) {
											e.preventDefault();
											var setuju = confirm('Apakah anda yakin akan menyimpan kesimpulan ini?');
											if(setuju==true)
											{
												$.ajax({
													type: 'post',
													url: '<?php echo site_url('/audit/manajemen/save_kesimpulan_tao/') ?>',
													data: $('#form_kesimpulan_<?=$row_tao->id?>').serialize(),
													dataType: 'json',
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
													success: function (dt) {
														$.unblockUI();
														Toast.fire({
															icon: dt.status,
															title: dt.msg
														});
													}
												});
											}
										});
									});
								</script>
								<?php
							}
							?>
						</div>

						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-12">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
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
	function getValueAssign(value) {
		var selectedText = value.options[value.selectedIndex].innerHTML;
		var selectedValue = value.value;
		if (selectedValue == 'ALL') 
		{
			$.blockUI({ css: { 
				border: 'none', 
				backgroundColor: '#000', 
				'-webkit-border-radius': '10px', 
				'-moz-border-radius': '10px', 
				opacity: .5, 
				color: '#fff'
			} }); 
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka/<?=base64_encode($internal_id)?>/<?=base64_encode($internal_pka_id)?>/<?=base64_encode('ALL')?>");
		}
		else
		{
			$.blockUI({ css: { 
				border: 'none', 
				backgroundColor: '#000', 
				'-webkit-border-radius': '10px', 
				'-moz-border-radius': '10px', 
				opacity: .5, 
				color: '#fff'
			} }); 
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka/<?=base64_encode($internal_id)?>/<?=base64_encode($internal_pka_id)?>/"+btoa(selectedValue));
		}
	}

	$(document).ready(function(){
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($internal_id)?>/?tabs=kka");
		});
	});
</script>