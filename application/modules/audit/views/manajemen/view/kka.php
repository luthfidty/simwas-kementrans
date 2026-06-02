<div class="row">
	<div class="col-12 mt-2">
		<center>
			<h6><i class="ion ion-clipboard mr-1"></i> Daftar KKA</h6>
			<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
		</center>
	</div>
	<?php
	if ($result_pka) 
	{
		if ($result_pka[0]->tipe == 'INPUT') 
		{
			?>
			<div class="col-12">
				<table class="table table-bordered table-sm">
					<tbody>
						<?php
						$no_pka = 1;
						foreach ($result_pka as $row_pka) 
						{
							$this->db->select("COUNT(*) as jumlah_procedure", false);
							$this->db->from("z_audit_internal_kka");
							$this->db->where("internal_id", $internal_id);
							$this->db->where("internal_pka_id", $row_pka->id);
							$this->db->where("deleted", 0);
							$procedure = $this->db->get()->row();

							$this->db->select("*, b.nama as auditor_nama, b.foto", false);
							$this->db->from("z_audit_internal_kka a");
							$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
							$this->db->where("a.internal_id", $internal_id);
							$this->db->where("a.internal_pka_id", $row_pka->id);
							$this->db->where("a.deleted", 0);
							$this->db->group_by("a.auditor_id");
							$procedure_auditor = $this->db->get()->result();
							?>
							<tr style="font-size: 14px;">
								<td width="1%" align="center"><?=$no_pka++?></td>
								<td>
									<?=$row_pka->nomor?>
									<?php
									if ($row_pka->revisi == 1) 
									{
										echo "<i style='font-size:14px;color:#c22030;float: right;' class='ion-ios-pricetags mr-1'> &nbsp;Revisi</i>";
									}
									?>
								</td>
								<td width="10%" align="center" title="<?=rupiah($procedure->jumlah_procedure)?> Prosedur">
									<i style="color:grey;" class="ion-ios-flag-outline mr-1"> <?=rupiah($procedure->jumlah_procedure)?>
								</td>
								<td width="35%">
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
											<img src="<?=$foto?>" class="img-circle-sm" title="<?=$row_auditor->auditor_nama?>">
											<?php
										}
									}
									else
									{
										echo "<i style='font-size:14px;color:#c22030;'> &nbsp;Tidak ada auditor</i>";
									}
									?>
								</td>
								<td width="5%" title="Lihat Rincian KKA">
									<button id="detail-kka-<?=$row_pka->id?>" type="button" class="btn btn-default btn-sm"><i class="ion-eye"></i></button>
								</td>
							</tr>
							<script type="text/javascript">
								$(document).ready(function () {
									$('#detail-kka-<?=$row_pka->id?>').bind('click', function(e) {
										e.preventDefault();
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka/<?=base64_encode($internal_id)?>/<?=base64_encode($row_pka->id)?>");
									});	
								});
							</script>
							<?php
						}
						?>
					</tbody>
				</table>
			</div>
			<?php
		}
		else
		{
			?>
			<div class="col-12 mb-2">
				<a class="btn btn-app" id="kka-form-board" style="width: 100%;margin: 0px;">
					<i class="fas fa-tasks"></i> Kertas Kerja Audit
				</a>
			</div>
			<?php
			if ($result_kka) 
			{
				?>
				<div class="col-12">
					<table class="table table-bordered table-sm">
						<tbody>
							<?php
							$no_kka = 1;
							foreach ($result_kka as $row_kka) 
							{
								?>
								<tr>
									<td width="1%" align="center"><?=$no_kka++?></td>
									<td width="30%">
										<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_kka->auditor_nama?></i>
										<br>
										<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_kka->created_on?></i>
									</td>
									<td>
										<i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_kka->file_pendukung?>" target="_blank"><?=custom_echo($row_kka->file_pendukung, 60)?></a></i>
										<br>
										<i style="color:grey;font-size:14px"><b>Keterangan</b> : <?=$row_kka->keterangan?></i>
										<?php
										if ($row_kka->deleted == 1) 
										{
											?>
											<br>
											<br>
											<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_kka->auditor_nama_deleted?></i>
											<br>
											<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_kka->modified_on?></i>
											<?php
										}
										?>
									</td>
									<td width="25%">
										<?php
										if ($row_kka->locked == 0) 
										{
											echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Belum Dikunci</i>";
										}
										else
										{
											echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Sudah Dikunci</i>";
										}

										// if ($row_kka->status == 0) 
										// {
										// 	echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
										// }
										// else if ($row_kka->status == 1) 
										// {
										// 	echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Sedang Direviu Pengendali Teknis</i>";
										// }
										// else if ($row_kka->status == 2) 
										// {
										// 	echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Teknis</i>";
										// }
										// else if ($row_kka->status == 3) 
										// {
										// 	echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Teknis</i>";
										// }
										// else if ($row_kka->status == 4) 
										// {
										// 	echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Mutu</i>";
										// }
										// else if ($row_kka->status == 5) 
										// {
										// 	echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Mutu</i>";
										// }
										// else if ($row_kka->status == 6) 
										// {
										// 	echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Sedang Direviu KT</i>";
										// }
										// else if ($row_kka->status == 7) 
										// {
										// 	echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak KT</i>";
										// }
										?>
									</td>
									<td width="10%">
										<div class="btn-group">
											<button type="button" class="btn btn-default btn-sm">Action</button>
											<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
												<span class="sr-only">Toggle Dropdown</span>
												<div class="dropdown-menu" role="menu">
													<?php
													if ($akses_upload) {
														if ($row_kka->deleted != 1) 
														{
															if ($row_kka->status == 0 || $row_kka->status == 3 || $row_kka->status == 5 || $row_kka->status == 7) 
															{
																if ($posisi_auditor == 1 || $this->auth->role_id() == 1 || $row_kka->created_by == $this->auth->user_id()) 
																{
																	?>
																	<a class="dropdown-item" id="ubah-kka-<?=$row_kka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-compose-outline mr-1"></i> Ubah KKA</a>
																	<?php
																}
															}

															if ($row_kka->status == 1 || $row_kka->status == 2 || $row_kka->status == 6) 
															{
																if ($posisi_auditor == 1 || $posisi_auditor == 2 || $posisi_auditor == 3 || $this->auth->role_id() == 1) 
																{
																	?>
																	<!-- <a class="dropdown-item" id="approval-kka-<?=$row_kka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval KKA</a> -->
																	<?php
																}
															}
														}
													}
													?>
													<a class="dropdown-item" id="download-kka-<?=$row_kka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-download-outline mr-1"></i> Download KKA</a>
													<?php
													if ($akses_upload) {
														if ($row_kka->deleted != 1) 
														{
															?>
															<a class="dropdown-item" id="hapus-kka-<?=$row_kka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-trash-outline mr-1"></i> Hapus KKA</a>
															<?php
														}
													}
													?>
												</div>
											</button>
										</div>
									</td>
								</tr>
								<script type="text/javascript">
									$(document).ready(function () {
										$('#ubah-kka-<?=$row_kka->id?>').bind('click', function(e) {
											$.ajax({
												url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_upload/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kka->id)?>',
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
										$('#ajukan-kka-<?=$row_kka->id?>').bind('click', function(e) {
											e.preventDefault();
											window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kka->id)?>/<?=base64_encode('manage')?>");
										});	
										$('#approval-kka-<?=$row_kka->id?>').bind('click', function(e) {
											e.preventDefault();
											window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kka->id)?>/<?=base64_encode('approval')?>");
										});	
										$('#hapus-kka-<?=$row_kka->id?>').bind('click', function(e) {
											var setuju = confirm('Apakah anda yakin akan menghapus lampiran <?=$row_kka->file_pendukung?>?');
											if(setuju==true)
											{
												window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kka->id)?>");
											}
										});	
										$('#download-kka-<?=$row_kka->id?>').bind('click', function(e) {
											e.preventDefault();
											window.open("<?=base_url().'uploads/lampiran/'.$row_kka->file_pendukung?>","_blank");
										});	
									});
								</script>
								<?php
							}
							?>
						</tbody>
					</table>
				</div>
				<?php
			}
			else
			{
				?>
				<div class="col-12">
					<center>
						<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> KKA Belum dibuat</h6>
					</center>
				</div>
				<?php
			}
		}
	}
	else
	{
		?>
		<!-- <div class="col-12">
			<center>
				<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> PKA Belum dibuat</h6>
			</center>
		</div> -->
		<div class="col-12 mb-2">
			<a class="btn btn-app" id="kka-form-board" style="width: 100%;margin: 0px;">
				<i class="fas fa-tasks"></i> Kertas Kerja Audit
			</a>
		</div>
		<?php
		if ($result_kka) 
		{
			?>
			<div class="col-12">
				<table class="table table-bordered table-sm">
					<tbody>
						<?php
						$no_kka = 1;
						foreach ($result_kka as $row_kka) 
						{
							?>
							<tr>
								<td width="1%" align="center"><?=$no_kka++?></td>
								<td width="30%">
									<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_kka->auditor_nama?></i>
									<br>
									<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_kka->created_on?></i>
								</td>
								<td>
									<i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_kka->file_pendukung?>" target="_blank"><?=custom_echo($row_kka->file_pendukung, 60)?></a></i>
									<br>
									<i style="color:grey;font-size:14px"><b>Keterangan</b> : <?=$row_kka->keterangan?></i>
									<?php
									if ($row_kka->deleted == 1) 
									{
										?>
										<br>
										<br>
										<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_kka->auditor_nama_deleted?></i>
										<br>
										<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_kka->modified_on?></i>
										<?php
									}
									?>
								</td>
								<td width="25%">
									<?php
									if ($row_kka->locked == 0) 
									{
										echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Belum Dikunci</i>";
									}
									else
									{
										echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Sudah Dikunci</i>";
									}

									// if ($row_kka->status == 0) 
									// {
									// 	echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
									// }
									// else if ($row_kka->status == 1) 
									// {
									// 	echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Sedang Direviu Pengendali Teknis</i>";
									// }
									// else if ($row_kka->status == 2) 
									// {
									// 	echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Teknis</i>";
									// }
									// else if ($row_kka->status == 3) 
									// {
									// 	echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Teknis</i>";
									// }
									// else if ($row_kka->status == 4) 
									// {
									// 	echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Mutu</i>";
									// }
									// else if ($row_kka->status == 5) 
									// {
									// 	echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Mutu</i>";
									// }
									// else if ($row_kka->status == 6) 
									// {
									// 	echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Sedang Direviu KT</i>";
									// }
									// else if ($row_kka->status == 7) 
									// {
									// 	echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak KT</i>";
									// }
									?>
								</td>
								<td width="10%">
									<div class="btn-group">
										<button type="button" class="btn btn-default btn-sm">Action</button>
										<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
											<span class="sr-only">Toggle Dropdown</span>
											<div class="dropdown-menu" role="menu">
												<?php
												if ($akses_upload) {
													if ($row_kka->deleted != 1) 
													{
														if ($row_kka->status == 0 || $row_kka->status == 3 || $row_kka->status == 5 || $row_kka->status == 7) 
														{
															if ($posisi_auditor == 1 || $this->auth->role_id() == 1 || $row_kka->created_by == $this->auth->user_id()) 
															{
																?>
																<a class="dropdown-item" id="ubah-kka-<?=$row_kka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-compose-outline mr-1"></i> Ubah KKA</a>
																<?php
															}
														}

														if ($row_kka->status == 1 || $row_kka->status == 2 || $row_kka->status == 6) 
														{
															if ($posisi_auditor == 1 || $posisi_auditor == 2 || $posisi_auditor == 3 || $this->auth->role_id() == 1) 
															{
																?>
																<!-- <a class="dropdown-item" id="approval-kka-<?=$row_kka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval KKA</a> -->
																<?php
															}
														}
													}
												}
												?>
												<a class="dropdown-item" id="download-kka-<?=$row_kka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-download-outline mr-1"></i> Download KKA</a>
												<?php
												if ($akses_upload) {
													if ($row_kka->deleted != 1) 
													{
														?>
														<a class="dropdown-item" id="hapus-kka-<?=$row_kka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-trash-outline mr-1"></i> Hapus KKA</a>
														<?php
													}
												}
												?>
											</div>
										</button>
									</div>
								</td>
							</tr>
							<script type="text/javascript">
								$(document).ready(function () {
									$('#ubah-kka-<?=$row_kka->id?>').bind('click', function(e) {
										$.ajax({
											url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_upload/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kka->id)?>',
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
									$('#ajukan-kka-<?=$row_kka->id?>').bind('click', function(e) {
										e.preventDefault();
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kka->id)?>/<?=base64_encode('manage')?>");
									});	
									$('#approval-kka-<?=$row_kka->id?>').bind('click', function(e) {
										e.preventDefault();
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kka->id)?>/<?=base64_encode('approval')?>");
									});	
									$('#hapus-kka-<?=$row_kka->id?>').bind('click', function(e) {
										var setuju = confirm('Apakah anda yakin akan menghapus lampiran <?=$row_kka->file_pendukung?>?');
										if(setuju==true)
										{
											window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kka->id)?>");
										}
									});	
									$('#download-kka-<?=$row_kka->id?>').bind('click', function(e) {
										e.preventDefault();
										window.open("<?=base_url().'uploads/lampiran/'.$row_kka->file_pendukung?>","_blank");
									});	
								});
							</script>
							<?php
						}
						?>
					</tbody>
				</table>
			</div>
			<?php
		}
		else
		{
			?>
			<div class="col-12">
				<center>
					<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> KKA Belum dibuat</h6>
				</center>
			</div>
			<?php
		}
	}
	?>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$('#kka-form-upload').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});
			
			e.preventDefault();
			<?php
			if ($posisi_auditor == 1 || $posisi_auditor == 4 || $this->auth->role_id() == 1) 
			{
				?>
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
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Mohon maaf anda tidak dapat mengakses proses upload KKA'
				});
				<?php
			}
			?>
		});	

		$('#kka-form-board').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kka_board/<?=base64_encode($internal_id)?>");
		});	
	});	
</script>