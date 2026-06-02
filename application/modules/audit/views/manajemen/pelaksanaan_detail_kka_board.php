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
														echo "<i style='font-size:14px;color:#c22030;'> &nbsp;-</i>";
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
								</table>
								<hr style="border-top: 1px dashed #c1c1c1">
							</div>
							<div class="col-sm-12">
								<label>Kertas Kerja :</label>
							</div>
							
							<div class="col-sm-12">
								<h6 style="background: #212121;padding: 10px;color: white;font-weight: 800;">
									<i class="ion-clipboard mr-1"></i> Daftar Kertas Kerja 
									<i class="fa fa-plus action-add-kka" style="float: right;cursor: pointer;" title="Tambah Kertas Kerja"></i>
								</h6>
								<div class="row">
									<?php
									$no_kka = 1;
									$this->db->select("a.*, b.id as auditors_id, b.nama as auditor_nama, b.foto, b.gelar_depan, b.gelar_belakang, d.posisi_name,", false);
									$this->db->from("z_audit_internal_kka a");
									$this->db->join("z_manajemen_auditor b","a.created_by = b.users_id");
									$this->db->join("z_audit_internal_auditor c","b.id = c.auditor_id AND c.internal_id = '$internal_id'","LEFT");
									$this->db->join("z_parameter_pengawasan_posisi d","c.posisi_id = d.id","LEFT");
									$this->db->where("a.internal_id", $internal_id);
									$this->db->where("a.tipe", "UPLOAD");
									$this->db->where("a.deleted", 0);
									if ($assign != '') 
									{
										if ($assign != 'ALL') 
										{
											$this->db->where("a.created_by", $assign);
										}
									}
									$langkah_kerja = $this->db->get()->result();
									if ($langkah_kerja) 
									{
										foreach ($langkah_kerja as $row_langkah) 
										{
											$this->db->select("COUNT(*) as jumlah_komentar", false);
											$this->db->from("z_notifications");
											$this->db->where("tentang", "PENGAJUAN KKA");
											$this->db->where("kategori", "KOMENTAR");
											$this->db->where("deleted", 0);
											$this->db->where("kode", $row_langkah->id);
											$komentar = $this->db->get()->row();

											if ($row_langkah->foto != '') 
											{
												$foto = $row_langkah->foto;
											}
											else
											{
												$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
											}

											if ($row_langkah->locked == 0) 
											{
												if ($row_langkah->auditor_id == $auditor->id) 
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
											?>
											<div class="col-sm-6">
												<div class="card" style="<?=$background?>box-shadow: 5px 5px #d4e0e0;">
													<div class="card-header" style="padding: 10px;">
														<h6 class="card-title"><i>Kertas Kerja - <?=$no_kka++?></i></h6>
														<div class="card-tools">
															<?php
															if ($row_langkah->status == 6 || $row_langkah->status == 0 || $row_langkah->status == 3 || $row_langkah->status == 5 || $row_langkah->status == 7) {
																if ($this->auth->user_id() == $row_langkah->created_by || $posisi_auditor == 1)
																{
																	if ($row_langkah->locked == 0) 
																	{
																		?>
																		<button type="button" id="ubah-kka-<?=$row_langkah->id?>" class="btn btn-tool" title="Ubah Lampiran KKA"><i class="fa fa-pencil" style="color: blue;"></i></button>
																		<?php
																	}
																}
															}
															if ($posisi_auditor == 1 || $posisi_auditor == 2 || $posisi_auditor == 3 || $this->auth->role_id() == 1) 
															{
																if ($row_langkah->locked == 1) 
																{
																	?>
																	<button type="button" class="btn btn-tool unlock-langkah-<?=$row_langkah->id?>" title="Ubah Langkah Kerja"><i class="fa fa-lock mr-2" style="cursor: pointer;color: red;" title="Buka Kembali Langkah Kerja"></i></button>
																	<?php
																}
																else
																{
																	?>
																	<button type="button" class="btn btn-tool lock-langkah-<?=$row_langkah->id?>" title="Ubah Langkah Kerja"><i class="fa fa-unlock mr-2" style="cursor: pointer;color: lime;" title="Kuncii Langkah Kerja"></i></button>
																	<?php
																}
															}
															?>
															<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
														</div>
													</div>
													<div class="card-body" style="padding: 10px;font-size: 14px;<?=$color?>">
														<div class="form-group row m-0">
															<!-- <label class="col-sm-12 col-form-label pl-0 pr-0">
																Status :
																<?php
																if ($row_langkah->status == 0) 
																{
																	echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
																}
																else if ($row_langkah->status == 1) 
																{
																	if ($cek_posisi_dalnis) 
																	{
																		echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Sedang Direviu Pengendali Teknis</i>";
																	}
																	else
																	{
																		echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Sedang Direviu Pengendali Mutu</i>";
																	}
																}
																else if ($row_langkah->status == 2) 
																{
																	echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Teknis</i>";
																}
																else if ($row_langkah->status == 3) 
																{
																	echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Teknis</i>";
																}
																else if ($row_langkah->status == 4) 
																{
																	echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Mutu</i>";
																}
																else if ($row_langkah->status == 5) 
																{
																	echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Mutu</i>";
																}
																else if ($row_langkah->status == 6) 
																{
																	echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Sedang Direviu Ketua Tim</i>";
																}
																else if ($row_langkah->status == 7) 
																{
																	echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Ketua Tim</i>";
																}
																?>
															</label> -->
															<label class="col-sm-12 col-form-label pl-0 pr-0"><b style="color: red;">*</b> Keterangan :</label>
															<div class="col-sm-12" style="padding: 0px;">
																<textarea class="form-control" readonly style="font-size: 14px;border: 1px dashed #ced4da !important;"><?=$row_langkah->keterangan?></textarea>
																<br>
																<table class="table table-sm m-0">
																	<div class="form-group row m-0">
																		<tr style="background: aliceblue;">
																			<td><b><i class="ion-android-attach mr-2"></i></b>File KKA : </td>
																		</tr>
																		<tr>
																			<td>
																				<a href="<?=base_url().'uploads/lampiran/'.$row_langkah->file_pendukung?>" target="_blank"><?=$row_langkah->file_pendukung?></a>
																				<br>
																			</td>
																		</tr>
																	</div>
																</table>
															</div>
															<div class="col-sm-12" style="padding: 0px;margin-top: 10px;">
																<?php
																if ($row_langkah->created_by == $this->auth->user_id()) 
																{
																	?>
																	<button id="upload-file-<?=$row_langkah->id?>" type="button" class="btn btn-default btn-sm" title="Upload File Pendukung" style="width: 100%;" <?=$disabled?>><i class="ion-ios-cloud-upload-outline"></i> Upload File Pendukung</button>
																	<?php
																}
																?>
															</div>
														</div>
														<?php
														$this->db->select("*", false);
														$this->db->from("z_audit_internal_lampiran");
														$this->db->where("kategori", "KKA");
														$this->db->where("kode", $row_langkah->id);
														$this->db->where("deleted", 0);
														$lampiran = $this->db->get()->result();
														if ($lampiran) 
														{
															?>
															<hr style="border-top: 1px dashed #c1c1c1">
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
																			if ($row_langkah->created_by == $this->auth->user_id()) 
																			{
																				if ($row_langkah->locked == 0) 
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
																					url: '<?php echo site_url();?>audit/manajemen/save_jawaban_file_kka_board/<?=base64_encode($internal_id)?>/<?=base64_encode($row_langkah->id)?>/<?=base64_encode($row_lampiran->id)?>',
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
																			<div id="body-komentar-<?=$row_langkah->id?>"></div>
																		</div>
																		<form id="form_komentar_<?=$row_langkah->id?>">
																			<div class="form-group row" style="padding: 10px;border-top: 1px dashed #ccc;">
																				<input type="hidden" name="kka_id" value="<?=$row_langkah->id?>">
																				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
																				<input type="hidden" name="auditor_id" value="<?=$row_langkah->auditors_id?>">
																				<label class="col-sm-12 col-form-label">Komentar :</label>
																				<div class="col-sm-9">
																					<textarea type="text" class="form-control" name="komentar" id="komentar-<?=$row_langkah->id?>" placeholder="Isi komentar"></textarea>
																				</div>
																				<div class="col-sm-3">
																					<button id="save-komentar-<?=$row_langkah->id?>" type="button" class="btn btn-default btn-sm" title="Kirim Komentar" style="width: 100%;"><i class="ion-android-send"></i> Kirim Komentar</button>
																				</div>
																			</div>
																		</form>
																	</div>
																</div>
															</div>
														</div>
														<?php
														if ($row_langkah->status == 0 || $row_langkah->status == 3 || $row_langkah->status == 5 || $row_langkah->status == 7) 
														{
															if ($posisi_auditor == 4 || $this->auth->role_id() == 1) 
															{
																?>
																<!-- <div class="form-group row">
																	<div class="col-sm-12">
																		<form id="form_kka_<?=$row_langkah->id?>">
																			<input type="hidden" name="internal_kka_id" value="<?=$row_langkah->id?>">
																			<input type="hidden" name="internal_id" value="<?=$internal_id?>">
																			<input type="hidden" name="created_by" value="<?=$row_langkah->created_by?>">
																			<input type="hidden" name="status" value="6">
																			<button type="button" name="ajukan" value="ajukan" id="save-pengajuan-<?=$row_langkah->id?>" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Ketua Tim</button>
																		</form>
																	</div>
																</div> -->
																<?php
															}
														}
														else if ($row_langkah->status == 6) 
														{
															if ($posisi_auditor == 1 || $this->auth->role_id() == 1) 
															{
																?>
																<!-- <div class="form-group row">
																	<div class="col-sm-12">
																		<?php
																		if ($cek_posisi_dalnis) 
																		{
																			?>
																			<form id="form_kka_<?=$row_langkah->id?>">
																				<input type="hidden" name="internal_kka_id" value="<?=$row_langkah->id?>">
																				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
																				<input type="hidden" name="created_by" value="<?=$row_langkah->created_by?>">
																				<input type="hidden" name="status" value="1">
																				<button type="button" name="ajukan_kt" value="ajukan" id="save-pengajuan-<?=$row_langkah->id?>" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Teknis</button>
																			</form>
																			<?php
																		}
																		else
																		{
																			?>
																			<form id="form_kka_<?=$row_langkah->id?>">
																				<input type="hidden" name="internal_kka_id" value="<?=$row_langkah->id?>">
																				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
																				<input type="hidden" name="created_by" value="<?=$row_langkah->created_by?>">
																				<input type="hidden" name="status" value="1">
																				<button type="button" name="ajukan_kt" value="ajukan_kt" id="save-pengajuan-<?=$row_langkah->id?>" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Mutu</button>
																			</form>
																			<?php
																		}
																		?>
																	</div>
																</div> -->
																<?php
															}
														}
														else if ($row_langkah->status == 1) 
														{
															if ($posisi_auditor == 3 || $this->auth->role_id() == 1) 
															{
																?>
																<!-- <div class="form-group row">
																	<div class="col-sm-6">
																		<form id="form_kka_<?=$row_langkah->id?>">
																			<input type="hidden" name="internal_kka_id" value="<?=$row_langkah->id?>">
																			<input type="hidden" name="internal_id" value="<?=$internal_id?>">
																			<input type="hidden" name="created_by" value="<?=$row_langkah->created_by?>">
																			<?php
																			if ($cek_posisi_dalnis) 
																			{
																				?>
																				<input type="hidden" name="status" value="2">
																				<?php
																			}
																			else
																			{
																				?>
																				<input type="hidden" name="status" value="4">
																				<?php
																			}
																			?>
																			<button type="button" name="ajukan_dalnis" value="ajukan_dalnis" id="save-pengajuan-<?=$row_langkah->id?>" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setujui</button>
																		</form>
																	</div>
																	<div class="col-sm-6">
																		<form id="form_kka_tolak_<?=$row_langkah->id?>">
																			<input type="hidden" name="internal_kka_id" value="<?=$row_langkah->id?>">
																			<input type="hidden" name="internal_id" value="<?=$internal_id?>">
																			<input type="hidden" name="created_by" value="<?=$row_langkah->created_by?>">
																			<?php
																			if ($cek_posisi_dalnis) 
																			{
																				?>
																				<input type="hidden" name="status" value="3">
																				<?php
																			}
																			else
																			{
																				?>
																				<input type="hidden" name="status" value="5">
																				<?php
																			}
																			?>
																			<button type="button" name="tolak_dalnis" value="tolak_dalnis" id="save-tolak-<?=$row_langkah->id?>" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
																		</form>
																	</div>
																</div> -->
																<?php
															}
														}
														else if ($row_langkah->status == 2) 
														{
															if ($posisi_auditor == 2 || $this->auth->role_id() == 1) 
															{
																?>
																<!-- <div class="form-group row">
																	<div class="col-sm-6">
																		<form id="form_kka_<?=$row_langkah->id?>">
																			<input type="hidden" name="internal_kka_id" value="<?=$row_langkah->id?>">
																			<input type="hidden" name="internal_id" value="<?=$internal_id?>">
																			<input type="hidden" name="created_by" value="<?=$row_langkah->created_by?>">
																			<input type="hidden" name="status" value="4">
																			<button type="button" name="terima_daltu" value="terima_daltu" id="save-pengajuan-<?=$row_langkah->id?>" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setujui</button>
																		</form>
																	</div>
																	<div class="col-sm-6">
																		<form id="form_kka_tolak_<?=$row_langkah->id?>">
																			<input type="hidden" name="internal_kka_id" value="<?=$row_langkah->id?>">
																			<input type="hidden" name="internal_id" value="<?=$internal_id?>">
																			<input type="hidden" name="created_by" value="<?=$row_langkah->created_by?>">
																			<input type="hidden" name="status" value="5">
																			<button type="button" name="tolak_daltu" value="tolak_daltu" id="save-tolak-<?=$row_langkah->id?>" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
																		</form>
																	</div>
																</div> -->
																<?php
															}
														}
														?>
													</div>
													<div class="card-footer" style="padding: 10px;">
														<table class="table table-sm" style="font-size: 14px;margin: 0px;">
															<tr>
																<td width="10%"><img src="<?=$foto?>" class="img-circle-sm"></td>
																<td><b><?=$row_langkah->auditor_nama?></b></td>
																<td width="30%" align="right" style="color: grey;font-style: italic;">
																	<i class="ion-ios-clock-outline mr-1"></i> <?=tanggal($row_langkah->created_on)?> - <?=date('H:i', strtotime($row_langkah->created_on))?>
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

													$('#save-jawaban-<?=$row_langkah->id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															type: 'post',
															url: '<?php echo site_url('/audit/manajemen/save_jawaban_kka/') ?>',
															data: $('#form_jawaban_<?=$row_langkah->id?>').serialize(),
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

													$('#save-pengajuan-<?=$row_langkah->id?>').bind('click', function(e) {
														var setuju = confirm('Apakah anda yakin data sudah benar?');
														if(setuju==true)
														{
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/audit/manajemen/save_pengajuan_kka_upload/') ?>',
																data: $('#form_kka_<?=$row_langkah->id?>').serialize(),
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
																		window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_board/<?=base64_encode($internal_id)?>");
																	}
																}
															});
														}
													});

													$('#save-tolak-<?=$row_langkah->id?>').bind('click', function(e) {
														var setuju = confirm('Apakah anda yakin data sudah benar?');
														if(setuju==true)
														{
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/audit/manajemen/save_pengajuan_kka_upload/') ?>',
																data: $('#form_kka_tolak_<?=$row_langkah->id?>').serialize(),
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
																		window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_board/<?=base64_encode($internal_id)?>");
																	}
																}
															});
														}
													});

													$('#save-komentar-<?=$row_langkah->id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															type: 'post',
															url: '<?php echo site_url('/audit/manajemen/save_komentar_kka_upload/') ?>',
															data: $('#form_komentar_<?=$row_langkah->id?>').serialize(),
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
																$('#komentar-<?=$row_langkah->id?>').val('');
																$('#komentar-<?=$row_langkah->id?>').focus();
															}
														});
													});

													$('#upload-file-<?=$row_langkah->id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>audit/manajemen/save_jawaban_file_kka_board/<?=base64_encode($internal_id)?>/<?=base64_encode($row_langkah->id)?>',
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

													$('#ubah-kka-<?=$row_langkah->id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_upload/<?=base64_encode($internal_id)?>/<?=base64_encode($row_langkah->id)?>',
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

													$('.lock-langkah-<?=$row_langkah->id?>').bind('click', function(e) {
														e.preventDefault();
														var setuju = confirm('Apakah anda yakin akan mengunci langkah kerja?');
														if(setuju==true)
														{
															var kka_id = '<?=base64_encode($row_langkah->id)?>';
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/audit/manajemen/save_lock_kka') ?>'+'/'+kka_id,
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

													$('.unlock-langkah-<?=$row_langkah->id?>').bind('click', function(e) {
														e.preventDefault();
														var setuju = confirm('Apakah anda yakin akan membuka kembali langkah kerja?');
														if(setuju==true)
														{
															var kka_id = '<?=base64_encode($row_langkah->id)?>';
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/audit/manajemen/save_unlock_kka') ?>'+'/'+kka_id,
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

													setInterval(function() {
														$.ajax({
															type: "POST",
															url: "<?php echo site_url('audit/manajemen/pelaksanaan_detail_kka_upload_komentar') ?>"+"/<?=base64_encode($row_langkah->id)?>",
															dataType: "html",
															success: function(response_body) {
																$("#body-komentar-<?=$row_langkah->id?>").html(response_body);
															}
														});
													}, 2000);

												});
											</script>
											<?php
										}
										?>
										<?php
									}
									else
									{
										?>
										<div class="col-sm-12">
											<div class="alert alert-danger alert-dismissible" style="background: #ff7368;">
												<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
												<h6 class="m-0" style="font-weight: 800;"><i class="icon fa fa-ban"></i> Kertas Kerja Tidak Tersedia</h6>
											</div>
										</div>
										<?php
									}
									?>
								</div>
							</div>
							<script type="text/javascript">
								$(document).ready(function() {
									$('.action-add-kka').bind('click', function(e) {
										e.preventDefault();
										$.ajax({
											url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_upload/<?=base64_encode($internal_id)?>',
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
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_board/<?=base64_encode($internal_id)?>/<?=base64_encode('ALL')?>");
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
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_board/<?=base64_encode($internal_id)?>/"+btoa(selectedValue));
		}
	}

	$(document).ready(function(){
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($internal_id)?>/?tabs=kka");
		});
	});
</script>