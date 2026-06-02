<div class="row">
	<div class="col-12 mb-2 mt-2">
		<div class="card card-navy card-outline card-outline-tabs">
			<div class="card-header p-0 border-bottom-0">
				<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
					<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title"><i class="ion-android-done-all" style="color: green;"></i> Dokumen :</h3></li>
					<li class="nav-item">
						<a class="nav-link active" id="lhp-final-tab" data-toggle="pill" href="#lhp-final" role="tab" aria-controls="lhp-final" aria-selected="true"><b>LHP Final</b></a>
					</li>
					<!-- <li class="nav-item">
						<a class="nav-link" id="dokumen-laporan-tab" data-toggle="pill" href="#dokumen-laporan" role="tab" aria-controls="dokumen-laporan" aria-selected="true"><b>File Laporan</b></a>
					</li> -->
					<li class="nav-item">
						<a class="nav-link" id="file-pendukung-tab" data-toggle="pill" href="#file-pendukung" role="tab" aria-controls="file-pendukung" aria-selected="false"><b>File Pendukung</b></a>
					</li>
				</ul>
			</div>
			<div class="card-body" style="padding: 10px;">
				<div class="tab-content" id="custom-tabs-four-tabContent">
					<div class="tab-pane fade active show" id="lhp-final" role="tabpanel" aria-labelledby="lhp-final-tab">
						<div class="row">
							<div class="col-12 mt-2">
								<center>
									<h6><i class="ion ion-clipboard mr-1"></i> Daftar LHP Final</h6>
									<hr style="border-top: 1px dashed #c1c1c1;margin: 0px;" class="mt-0 mb-2">
								</center>
							</div>
							<?php
							if ($akses_upload) {
								?>
								<div class="col-12 mb-2">
									<a class="btn btn-app" id="lhp-final-form-upload" style="width: 100%;margin: 0px;">
										<i class="fas fa-upload"></i> Upload LHP Yang Sudah TTD
									</a>
								</div>
								<?php
							}
							?>

							<?php
							if ($result_lhp_final)
							{
								?>
								<div class="col-12">
									<table class="table table-bordered table-sm">
										<tbody>
											<?php
											$no_lhp_final = 1;
											foreach ($result_lhp_final as $row_lhp_final)
											{
												?>
												<tr>
													<td width="1%" align="center"><?=$no_lhp_final++?></td>
													<td width="30%">
														<i style="color:grey;font-size:14px" class="ion-android-person mr-1"><?=$row_lhp_final->id?> <?=$internal_id?> Upload by <?=$row_lhp_final->auditor_nama?></i>
														<br>
														<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_lhp_final->created_on?></i>
													</td>
													<td>
														<i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_lhp_final->file_pendukung?>" target="_blank"><?=$row_lhp_final->file_pendukung?></a></i>
														<br>
														<i style="color:grey;font-size:14px"><b>Keterangan</b> : <?=$row_lhp_final->keterangan?></i>
														<?php
														if ($row_lhp_final->deleted == 1)
														{
															?>
															<br>
															<br>
															<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_lhp_final->auditor_nama_deleted?></i>
															<br>
															<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_lhp_final->modified_on?></i>
															<?php
														}
														?>
													</td>
													<td width="10%">
														<?php
														if ($akses_upload) {
															?>
															<div class="btn-group">
																<button type="button" class="btn btn-default btn-sm">Action</button>
																<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																	<span class="sr-only">Toggle Dropdown</span>
																	<div class="dropdown-menu" role="menu">
																		<a class="dropdown-item" id="download-lhp_final-<?=$row_lhp_final->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-download-outline mr-1"></i> Download LHP Final</a>
																		<?php
																		if ($row_lhp_final->deleted != 1)
																		{
																			?>
																			<a class="dropdown-item" id="ubah-final-lhp-<?=$row_lhp_final->id?>" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-compose-outline mr-1"></i> Ubah LHP Final</a>
																			<a class="dropdown-item" id="hapus-lhp_final-<?=$row_lhp_final->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-trash-outline mr-1"></i> Hapus LHP Final</a>
																			<?php
																		}
																		?>
																	</div>
																</button>
															</div>
															<?php
														}
														?>
													</td>
												</tr>
												<script type="text/javascript">
													$(document).ready(function () {
														$('#ubah-final-lhp-<?=$row_lhp_final->id?>').bind('click', function(e) {
															e.preventDefault();
															$.ajax({
																url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp/<?=base64_encode($internal_id)?>/<?=base64_encode($row_lhp_final->kategori)?>/<?=base64_encode($row_lhp_final->id)?>',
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
														$('#hapus-lhp_final-<?=$row_lhp_final->id?>').bind('click', function(e) {
															var setuju = confirm('Apakah anda yakin akan menghapus lampiran <?=$row_lhp_final->file_pendukung?>?');
															if(setuju==true)
															{
																window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($row_lhp_final->id)?>");
															}
														});
														$('#download-lhp_final-<?=$row_lhp_final->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?=base_url().'uploads/lampiran/'.$row_lhp_final->file_pendukung?>","_blank");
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
										<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> LHP Final Belum diupload</h6>
									</center>
								</div>
								<?php
							}
							?>
						</div>
					</div>
					<!-- <div class="tab-pane fade" id="dokumen-laporan" role="tabpanel" aria-labelledby="dokumen-laporan-tab">
						<div class="row">
							<div class="col-12 mt-2">
								<center>
									<h6><i class="ion ion-clipboard mr-1"></i> Daftar Laporan</h6>
									<hr style="border-top: 1px dashed #c1c1c1;margin: 0px;" class="mt-0 mb-2">
								</center>
							</div>
							<div class="col-12 mb-2">
								<a class="btn btn-app" id="laporan-form-input-single" style="width: 100%;margin: 0px;">
									<i class="fas fa-upload"></i> Upload File Laporan
								</a>
							</div>
							<div class="col-12 mb-2">
								<table id="datatable-laporan" class="table table-bordered table-hover table-sm" style="font-size: 14px;">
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
										$no_laporan = 1;
										foreach ($lampiran_laporan as $row_laporan)
										{
											?>
											<tr>
												<td width="1%" align="center"><?=$no_laporan++?></td>
												<td width="30%">
													<i style="font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_laporan->auditor_nama?></i>
													<br>
													<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_laporan->created_on?></i>
												</td>
												<td>
													<i style="font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_laporan->file_pendukung?>" target="_blank" style="color: blue;"><?=$row_laporan->file_pendukung?></a></i>
													<br>
													<i style="font-size:14px"><b>Keterangan</b> : <?=$row_laporan->keterangan?></i>
													<?php
													if ($row_laporan->deleted == 1)
													{
														?>
														<br>
														<br>
														<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_laporan->auditor_nama_deleted?></i>
														<br>
														<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_laporan->modified_on?></i>
														<?php
													}
													?>
													<br>
												</td>
												<td width="10%" align="center">
													<?php
													if ($row_laporan->deleted != 1)
													{
														if ($row_laporan->created_by == $this->auth->user_id() || $this->auth->role_id() == 1)
														{
															?>
															<a class="btn btn-default btn-sm" id="ubah-laporan-<?=$row_laporan->id?>" style="cursor: pointer;" title="Ubah laporan"><i class="ion-edit"></i></a>
															<a class="btn btn-default btn-sm" id="hapus-laporan-<?=$row_laporan->id?>" style="cursor: pointer;" title="Hapus laporan"><i class="ion-ios-trash-outline mr-1 ml-1"></i></a>
															<?php
														}
													}
													?>
												</td>
											</tr>
											<script type="text/javascript">
												$('#ubah-laporan-<?=$row_laporan->id?>').bind('click', function(e) {
													e.preventDefault();
													$.ajax({
														url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_add/<?=base64_encode($internal_id)?>/<?=base64_encode("LAPORAN PENUGASAN")?>/<?=base64_encode("AUDIT")?>/<?=base64_encode($row_laporan->id)?>',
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
												$('#hapus-laporan-<?=$row_laporan->id?>').bind('click', function(e) {
													var setuju = confirm('Apakah anda yakin akan menghapus dokumen ini?');
													if(setuju==true)
													{
														window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode("AUDIT")?>/<?=base64_encode($row_laporan->id)?>");
													}
												});
											</script>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div> -->
					<div class="tab-pane fade" id="file-pendukung" role="tabpanel" aria-labelledby="file-pendukung-tab">
						<div class="row">
							<div class="col-12 mt-2">
								<center>
									<h6><i class="ion ion-clipboard mr-1"></i> Daftar File Pendukung</h6>
									<hr style="border-top: 1px dashed #c1c1c1;margin: 0px;" class="mt-0 mb-2">
								</center>
							</div>
							<?php
							if ($akses_upload) {
								?>
								<div class="col-12 mb-2">
									<a class="btn btn-app" id="laporan-form-input-single-pendukung" style="width: 100%;margin: 0px;">
										<i class="fas fa-upload"></i> Upload File Pendukung
									</a>
								</div>
								<?php
							}
							?>
							<div class="col-12 mb-2">
								<table id="datatable-pendukung" class="table table-bordered table-hover table-sm" style="font-size: 14px;">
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
										$no_laporan = 1;
										foreach ($lampiran_pendukung as $row_pendukung)
										{
											?>
											<tr>
												<td width="1%" align="center"><?=$no_laporan++?></td>
												<td width="30%">
													<i style="font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_pendukung->auditor_nama?></i>
													<br>
													<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_pendukung->created_on?></i>
												</td>
												<td>
													<i style="font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_pendukung->file_pendukung?>" target="_blank" style="color: blue;"><?=$row_pendukung->file_pendukung?></a></i>
													<br>
													<i style="font-size:14px"><b>Keterangan</b> : <?=$row_pendukung->keterangan?></i>
													<?php
													if ($row_pendukung->deleted == 1)
													{
														?>
														<br>
														<br>
														<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_pendukung->auditor_nama_deleted?></i>
														<br>
														<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_pendukung->modified_on?></i>
														<?php
													}
													?>
													<br>
												</td>
												<td width="10%" align="center">
													<?php
													if ($akses_upload) {
														if ($row_pendukung->deleted != 1)
														{
															if ($row_pendukung->created_by == $this->auth->user_id() || $this->auth->role_id() == 1)
															{
																?>
																<a class="btn btn-default btn-sm" id="ubah-pendukung-<?=$row_pendukung->id?>" style="cursor: pointer;" title="Ubah laporan"><i class="ion-edit"></i></a>
																<a class="btn btn-default btn-sm" id="hapus-pendukung-<?=$row_pendukung->id?>" style="cursor: pointer;" title="Hapus laporan"><i class="ion-ios-trash-outline mr-1 ml-1"></i></a>
																<?php
															}
														}
													}
													?>
												</td>
											</tr>
											<script type="text/javascript">
												$('#ubah-pendukung-<?=$row_pendukung->id?>').bind('click', function(e) {
													e.preventDefault();
													$.ajax({
														url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_add/<?=base64_encode($internal_id)?>/<?=base64_encode("FILE PENDUKUNG PENUGASAN")?>/<?=base64_encode("AUDIT")?>/<?=base64_encode($row_pendukung->id)?>',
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
												$('#hapus-pendukung-<?=$row_pendukung->id?>').bind('click', function(e) {
													var setuju = confirm('Apakah anda yakin akan menghapus dokumen ini?');
													if(setuju==true)
													{
														window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode("AUDIT")?>/<?=base64_encode($row_pendukung->id)?>");
													}
												});
											</script>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		oTable_laporan = $("#datatable-laporan").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				],
		});

		oTable_pendukung = $("#datatable-pendukung").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				],
		});

		$('#laporan-form-input-single').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_add/<?=base64_encode($internal_id)?>/<?=base64_encode("LAPORAN PENUGASAN")?>/<?=base64_encode("AUDIT")?>',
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

		$('#laporan-form-input-single-pendukung').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_add/<?=base64_encode($internal_id)?>/<?=base64_encode("FILE PENDUKUNG PENUGASAN")?>/<?=base64_encode("AUDIT")?>',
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

		$('#lhp-final-form-upload').bind('click', function(e) {
			e.preventDefault();
			// <?php
			// if ($posisi_auditor == 1 || $this->auth->role_id() == 1)
			// {
			// 	?>
			// 	$.ajax({
			// 		url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp/<?=base64_encode($internal_id)?>/<?=base64_encode('FINAL')?>',
			// 		dataType: 'html',
			// 		beforeSend: function() {
			// 			$.blockUI({ css: {
			// 				border: 'none',
			// 				backgroundColor: '#000',
			// 				'-webkit-border-radius': '10px',
			// 				'-moz-border-radius': '10px',
			// 				opacity: .5,
			// 				color: '#fff'
			// 			} });
			// 		},
			// 		success: function (data) {
			// 			setTimeout(function(){
			// 				$.unblockUI();
			// 				$('#activator').html(data);
			// 			}, 500);
			// 		}
			// 	});
			// 	<?php
			// }
			// else
			// {
			// 	?>
			// 	Toast.fire({
			// 		icon: 'error',
			// 		title: 'Mohon maaf anda tidak dapat mengakses proses upload LHP Final'
			// 	});
			// 	<?php
			// }
			// ?>

			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp/<?=base64_encode($internal_id)?>/<?=base64_encode('FINAL')?>',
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
