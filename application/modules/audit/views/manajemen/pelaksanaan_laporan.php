<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
		width: auto !important;
		float: left;
		margin-right: 2%;
	}
	.dataTables_filter {
		float: left;
		margin-top: 4px;
		margin-right: 2%;
		text-align: left;
	}
	.dataTables_info {
		float: right;
	}
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
		color: #fff;
		text-decoration: none;
		background-color: #dc3a4a;
		outline: 0;
	}
	.dropdown-menu>li>a {
		display: block;
		padding: 3px 20px;
		clear: both;
		font-weight: 400;
		line-height: 1.42857143;
		color: #333;
		white-space: nowrap;
	}
	.nav-tabs.flex-column .nav-item.show .nav-link, .nav-tabs.flex-column .nav-link.active {
		border-color: #dee2e6 transparent #dee2e6 #dee2e6;
		color: #ffffff;
		font-weight: 800;
		background: #001225;
	}
	.nav-tabs.flex-column .nav-link {
		border-bottom-left-radius: .25rem;
		border-top-right-radius: 0;
		margin-right: -1px;
		color: grey;
	}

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
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-lg-12 col-sm-12">
								<table align="center" class="table table-bordered table-striped table-sm">
									<tr style="background: #00112336;">
										<td colspan="8" align="center">
											<strong>SURAT TUGAS</strong>
											<br>
											<span><?=$surat_tugas->nomor?></span>
										</td>
									</tr>
									<?php
									if(trim($header->menimbang) != "")
									{
										?>
										<tr style="font-size: 14px;">
											<td align="center" valign="top" width="1%"><i class="ion-ios-copy-outline"></i></td>
											<td valign="top" width="10%">Menimbang</td>
											<td align="center" valign="top" width="2%">:</td>
											<td colspan="4"><?=$header->menimbang?></td>
										</tr>
										<?php
									}
									?>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-flag"></i></td>
										<td valign="top" width="10%">Dasar</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?=$header->dasar?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-arrow-swap"></i></td>
										<td valign="top">Untuk</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top"><?=$header->tugas?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-android-people"></i></td>
										<td valign="top">Tim</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<div class="card-body p-0" style="max-height: 200px;overflow: auto;">
												<ul class="users-list clearfix">
													<?php
													foreach ($result_team as $row_team) 
													{
														if ($row_team->foto != '') 
														{
															$foto_team = $row_team->foto;
														}
														else
														{
															$foto_team = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
														}
														?>
														<li>
															<img src="<?=$foto_team?>" class="img-circle-sm" alt="User Image" title="<?=$row_team->gelar_depan.' '.$row_team->auditor_nama.' '.$row_team->gelar_belakang?>" style="width: 32px;height: 32px;">
															<a class="users-list-name" title="<?=$row_team->gelar_depan.' '.$row_team->auditor_nama.' '.$row_team->gelar_belakang?>"><?=$row_team->gelar_depan.' '.$row_team->auditor_nama.' '.$row_team->gelar_belakang?></a>
															<span class="users-list-date"><?=$row_team->posisi_name?></span>
														</li>
														<?php
													}
													?>
												</ul>
											</div>
										</td>
									</tr>
								</table>
								<hr style="border-top: 1px dashed #c1c1c1">
							</div>
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="card">
									<div class="card-header">
										<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
									</div>
									<div class="card-body">
										<div class="card card-navy card-outline card-outline-tabs">
											<div class="card-header p-0 border-bottom-0">
												<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
													<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title"><i class="ion-android-done-all" style="color: green;"></i> Dokumen :</h3></li>
													<li class="nav-item">
														<a class="nav-link active" id="draft-dokumen-laporan-tab" data-toggle="pill" href="#draft-dokumen-laporan" role="tab" aria-controls="draft-dokumen-laporan" aria-selected="true"><b>Draft File Laporan</b></a>
													</li>
													<li class="nav-item">
														<a class="nav-link" id="dokumen-laporan-tab" data-toggle="pill" href="#dokumen-laporan" role="tab" aria-controls="dokumen-laporan" aria-selected="false"><b>File Laporan</b></a>
													</li>
													<li class="nav-item">
														<a class="nav-link" id="file-pendukung-tab" data-toggle="pill" href="#file-pendukung" role="tab" aria-controls="file-pendukung" aria-selected="false"><b>File Pendukung</b></a>
													</li>
													<li class="nav-item">
														<a class="nav-link" id="databtase-tl-tab" data-toggle="pill" href="#databtase-tl" role="tab" aria-controls="databtase-tl" aria-selected="false"><b>Database TL</b></a>
													</li>
												</ul>
											</div>
											<div class="card-body" style="padding: 10px;">
												<div class="tab-content" id="custom-tabs-four-tabContent">
													<div class="tab-pane fade active show" id="draft-dokumen-laporan" role="tabpanel" aria-labelledby="draft-dokumen-laporan-tab">
														<div class="row">
															<div class="col-12 mt-2">
																<center>
																	<h6><i class="ion ion-clipboard mr-1"></i> Daftar Draft Laporan</h6>
																	<hr style="border-top: 1px dashed #c1c1c1;margin: 0px;" class="mt-0 mb-2">
																</center>
															</div>
															<?php
															if ($akses_upload) {
																?>
																<div class="col-12 mb-2">
																	<a class="btn btn-app" id="draft-laporan-form-input-single" style="width: 100%;margin: 0px;">
																		<i class="fas fa-upload"></i> Upload Draft File Laporan
																	</a>
																</div>
																<?php
															}
															?>
															<div class="col-12 mb-2">
																<table id="datatable" class="table table-bordered table-hover table-sm" style="font-size: 14px;">
																	<thead>
																		<tr>
																			<th>No</th>
																			<th>Created By</th>
																			<th>Aksi</th>
																		</tr>
																	</thead>
																	<tbody>
																		<?php
																		$no_laporan = 1;
																		foreach ($draft_lampiran as $row_draft) 
																		{
																			?>
																			<tr>
																				<td width="1%" align="center"><?=$no_laporan++?></td>
																				<td width="30%">
																					<i style="font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_draft->auditor_nama?></i>
																					<br>
																					<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_draft->created_on?></i>
																				</td>
																				<td width="5%" align="center">
																					<?php
																					if ($akses_upload) {
																						if ($row_draft->deleted != 1) 
																						{
																							if ($row_draft->created_by == $this->auth->user_id() || $this->auth->role_id() == 1) 
																							{
																								?>
																								<a class="btn btn-default btn-sm" id="ubah-draft-laporan-<?=$row_draft->id?>" style="cursor: pointer;" title="Ubah Draft Laporan"><i class="ion-edit"></i></a>
																								<a class="btn btn-default btn-sm" id="hapus-draft-laporan-<?=$row_draft->id?>" style="cursor: pointer;" title="Hapus Draft Laporan"><i class="ion-ios-trash-outline mr-1 ml-1"></i></a>
																								<?php
																							}
																						}
																					}
																					?>
																				</td>
																			</tr>
																			<tr>
																				<td>
																					&nbsp;
																				</td>
																				<td colspan="2">
																					<i style="font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_draft->file_pendukung?>" target="_blank" style="color: blue;"><?=$row_draft->file_pendukung?></a></i>
																					<br>
																					<i style="font-size:14px"><b>Keterangan</b> : <?=$row_draft->keterangan?></i>
																					<?php
																					if ($akses_upload) {
																						if ($row_draft->deleted == 1) 
																						{
																							?>
																							<br>
																							<br>
																							<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_draft->auditor_nama_deleted?></i>
																							<br>
																							<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_draft->modified_on?></i>
																							<?php
																						}
																					}
																					?>
																					<br>
																				</td>
																			</tr>
																			<script type="text/javascript">
																				$('#ubah-draft-laporan-<?=$row_draft->id?>').bind('click', function(e) {
																					e.preventDefault();
																					$.ajax({
																						url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_add/<?=base64_encode($internal_id)?>/<?=base64_encode("DRAFT LAPORAN PENUGASAN")?>/<?=base64_encode("NONAUDIT")?>/<?=base64_encode($row_draft->id)?>',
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
																				$('#hapus-draft-laporan-<?=$row_draft->id?>').bind('click', function(e) {
																					var setuju = confirm('Apakah anda yakin akan menghapus dokumen ini?');
																					if(setuju==true)
																					{
																						window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode("NONAUDIT")?>/<?=base64_encode($row_draft->id)?>");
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
													<div class="tab-pane fade" id="dokumen-laporan" role="tabpanel" aria-labelledby="dokumen-laporan-tab">
														<div class="row">
															<div class="col-12 mt-2">
																<center>
																	<h6><i class="ion ion-clipboard mr-1"></i> Daftar Laporan</h6>
																	<hr style="border-top: 1px dashed #c1c1c1;margin: 0px;" class="mt-0 mb-2">
																</center>
															</div>
															<?php
															if ($akses_upload) {
																?>
																<div class="col-12 mb-2">
																	<a class="btn btn-app" id="laporan-form-input-single" style="width: 100%;margin: 0px;">
																		<i class="fas fa-upload"></i> Upload File Laporan
																	</a>
																</div>
																<?php
															}
															?>
															<div class="col-12 mb-2">
																<table id="datatable" class="table table-bordered table-hover table-sm" style="font-size: 14px;">
																	<thead>
																		<tr>
																			<th>No</th>
																			<th>Created By</th>
																			<th>Aksi</th>
																		</tr>
																	</thead>
																	<tbody>
																		<?php
																		$no_laporan = 1;
																		foreach ($lampiran as $row_laporan) 
																		{
																			?>
																			<tr>
																				<td width="1%" align="center"><?=$no_laporan++?></td>
																				<td width="30%">
																					<i style="font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_laporan->auditor_nama?></i>
																					<br>
																					<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_laporan->created_on?></i>
																				</td>
																				<td width="5%" align="center">
																					<?php
																					if ($akses_upload) {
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
																					}
																					?>
																				</td>
																			</tr>
																			<tr>
																				<td>
																					&nbsp;
																				</td>
																				<td colspan="2">
																					<i style="font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_laporan->file_pendukung?>" target="_blank" style="color: blue;"><?=$row_laporan->file_pendukung?></a></i>
																					<br>
																					<i style="font-size:14px"><b>Keterangan</b> : <?=$row_laporan->keterangan?></i>
																					<?php
																					if ($akses_upload) {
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
																					}
																					?>
																					<br>
																				</td>
																			</tr>
																			<script type="text/javascript">
																				$('#ubah-laporan-<?=$row_laporan->id?>').bind('click', function(e) {
																					e.preventDefault();
																					$.ajax({
																						url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_add/<?=base64_encode($internal_id)?>/<?=base64_encode("LAPORAN PENUGASAN")?>/<?=base64_encode("NONAUDIT")?>/<?=base64_encode($row_laporan->id)?>',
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
																						window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode("NONAUDIT")?>/<?=base64_encode($row_laporan->id)?>");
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
																<table id="datatable2" class="table table-bordered table-hover table-sm" style="font-size: 14px;">
																	<thead>
																		<tr>
																			<th>No</th>
																			<th>Created By</th>
																			<th>Aksi</th>
																		</tr>
																	</thead>
																	<tbody>
																		<?php
																		$no_laporan = 1;
																		foreach ($file_pendukung as $row_pendukung) 
																		{
																			?>
																			<tr>
																				<td width="1%" align="center"><?=$no_laporan++?></td>
																				<td width="30%">
																					<i style="font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_pendukung->auditor_nama?></i>
																					<br>
																					<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_pendukung->created_on?></i>
																				</td>
																				<td width="5%" align="center">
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
																			<tr>
																				<td>
																					&nbsp;
																				</td>
																				<td colspan="2">
																					<i style="font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_pendukung->file_pendukung?>" target="_blank" style="color: blue;"><?=$row_pendukung->file_pendukung?></a></i>
																					<br>
																					<i style="font-size:14px"><b>Keterangan</b> : <?=$row_pendukung->keterangan?></i>
																					<?php
																					if ($akses_upload) {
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
																					}
																					?>
																					<br>
																				</td>
																			</tr>
																			<script type="text/javascript">
																				$('#ubah-pendukung-<?=$row_pendukung->id?>').bind('click', function(e) {
																					e.preventDefault();
																					$.ajax({
																						url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_add/<?=base64_encode($internal_id)?>/<?=base64_encode("FILE PENDUKUNG PENUGASAN")?>/<?=base64_encode("NONAUDIT")?>/<?=base64_encode($row_pendukung->id)?>',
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
																						window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode("NONAUDIT")?>/<?=base64_encode($row_pendukung->id)?>");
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
													<div class="tab-pane fade" id="databtase-tl" role="tabpanel" aria-labelledby="databtase-tl-tab">
														<div class="row">
															<div class="col-12 mt-2">
																<center>
																	<h6><i class="ion ion-clipboard mr-1"></i> Daftar Laporan Database TL</h6>
																	<hr style="border-top: 1px dashed #c1c1c1;margin: 0px;" class="mt-0 mb-2">
																</center>
															</div>
															<?php
															if ($akses_upload) {
																?>
																<div class="col-12 mb-2">
																	<a class="btn btn-app" id="database-form-input-single" style="width: 100%;margin: 0px;">
																		<i class="fas fa-plus-circle"></i> Tambah Database TL
																	</a>
																</div>
																<?php
															}
															?>
															<?php
															if ($result_databasetl) 
															{
																?>
																<div class="col-12 mb-2">
																	<table class="table table-bordered table-sm">
																		<tbody>
																			<?php
																			$no = 1;
																			foreach ($result_databasetl as $row) 
																			{
																				$this->db->select("COUNT(*) as jumlah_komentar", false);
																				$this->db->from("z_notifications");
																				$this->db->where("tentang", "PENGAJUAN DATABASE TL");
																				$this->db->where("kategori", "KOMENTAR");
																				$this->db->where("deleted", 0);
																				$this->db->where("kode", $row->id);
																				$komentar = $this->db->get()->row();

																				$this->db->select("COUNT(*) as jumlah_temuan", false);
																				$this->db->from("z_audit_internal_kksar_temuan");
																				$this->db->where("internal_id", $internal_id);
																				$this->db->where("internal_kksar_id", $row->id);
																				$this->db->where("deleted", 0);
																				$temuan = $this->db->get()->row();

																				$this->db->select("COUNT(*) as jumlah_rekomendasi", false);
																				$this->db->from("z_audit_internal_kksar_rekomendasi");
																				$this->db->where("internal_id", $internal_id);
																				$this->db->where("internal_kksar_id", $row->id);
																				$this->db->where("deleted", 0);
																				$rekomendasi = $this->db->get()->row();
																				?>
																				<tr>
																					<td width="1%" align="center"><?=$no++?></td>
																					<td>
																						<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> <?=$row->auditor_nama?></i>
																					</td>
																					<td>
																						<i style="color:grey;font-size:14px" class="ion-ios-search-strong mr-1"> <?=rupiah($temuan->jumlah_temuan)?> Data TL</i>
																					</td>
																					<td>
																						<i style="color:grey;font-size:14px" class="ion-android-checkmark-circle mr-1"> <?=rupiah($rekomendasi->jumlah_rekomendasi)?> Rekomendasi</i>
																					</td>
																					<td width="10%" align="center" title="<?=rupiah($komentar->jumlah_komentar)?> Komentar" style="cursor: pointer;" id="komentar-databasetl-<?=$row->id?>">
																						<i style="color:grey;" class="ion-ios-chatboxes-outline mr-1"> <?=rupiah($komentar->jumlah_komentar)?></i>
																					</td>
																					<td width="25%">
																						<?php
																						if ($row->status == 0) 
																						{
																							echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
																						}
																						else if ($row->status == 10) 
																						{
																							echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Telah Diajukan Ke Inspektur</i>";
																						}
																						else if ($row->status == 11) 
																						{
																							echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Inspektur</i>";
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
																										<a class="dropdown-item" id="lihat-databasetl-<?=$row->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-eye mr-1"></i> Lihat Database TL</a>
																										<?php
																										if ($row->status == 0) 
																										{
																											?>
																											<a class="dropdown-item" id="ubah-databasetl-<?=$row->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-compose-outline mr-1"></i> Ubah Database TL</a>
																											<a class="dropdown-item" id="ajukan-databasetl-<?=$row->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-exit mr-1"></i> Ajukan Database TL</a>
																											<?php
																										}
																										?>
																										<?php
																										if ($row->status == 10 && $posisi_auditor == 7 || $row->status == 10 && $this->auth->role_id() == 1) 
																										{
																											?>
																											<a class="dropdown-item" id="approval-databasetl-<?=$row->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval Database TL</a>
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
																						$('#lihat-databasetl-<?=$row->id?>').bind('click', function(e) {
																							e.preventDefault();
																							window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_databasetl_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row->id)?>/<?=base64_encode('lihat')?>");
																						});	
																						$('#ubah-databasetl-<?=$row->id?>').bind('click', function(e) {
																							e.preventDefault();
																							window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_databasetl_edit/<?=base64_encode($internal_id)?>/<?=base64_encode($row->id)?>");
																						});	
																						$('#ajukan-databasetl-<?=$row->id?>').bind('click', function(e) {
																							e.preventDefault();
																							window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_databasetl_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row->id)?>/<?=base64_encode('manage')?>");
																						});	

																						$('#approval-databasetl-<?=$row->id?>').bind('click', function(e) {
																							e.preventDefault();
																							window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_databasetl_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row->id)?>/<?=base64_encode('approval')?>");
																						});	

																						$('#komentar-databasetl-<?=$row->id?>').bind('click', function(e) {
																							$.ajax({
																								url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_komentar/<?=base64_encode('PENGAJUAN DATABASE TL')?>/<?=base64_encode($row->id)?>',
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
																		</tbody>
																	</table>
																</div>

																<?php
																if ($result_temuan) 
																{
																	?>
																	<div class="col-12">
																		<center>
																			<h6 style="margin: 0px;padding: 5px;background: #585858;color: white;border-radius: 10px 10px 0px 0px;font-weight:800;"><i class="ion ion-clipboard mr-1"></i> Daftar Database TL</h6>
																			<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
																		</center>
																		<table class="table table-bordered table-sm">
																			<thead>
																				<tr style="font-size: 14px;">
																					<th>No.</th>
																					<th colspan="3">Judul</th>
																					<th>Nilai</th>
																				</tr>
																			</thead>
																			<tbody>
																				<?php
																				$no_temuan = 1;

																				$this->db->select("COUNT(a.id) as jumlah_tanggapan", false);
																				$this->db->from("z_audit_internal_kksar_tanggapan a");
																				$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
																				$this->db->where("a.internal_kksar_temuan_id", 0);
																				$this->db->where("a.deleted", 0);
																				$this->db->where("b.kategori", 3);
																				$tanggapan_upload = $this->db->get()->row();
																				$jumlah_tanggapan_upload = $tanggapan_upload->jumlah_tanggapan;
																				foreach ($result_temuan as $row_temuan) 
																				{
																					$this->db->select("a.*, b.nama as satker_nama", false);
																					$this->db->from("z_audit_internal_kksar_rekomendasi a");
																					$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
																					$this->db->where("a.internal_id", $internal_id);
																					$this->db->where("a.internal_kksar_id", $row_temuan->internal_kksar_id);
																					$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
																					$this->db->where("a.deleted", 0);
																					$result_rekomendasi = $this->db->get()->result();
																					?>
																					<tr style="font-size: 14px;">
																						<td width="1%" align="center"><?=$no_temuan++?></td>
																						<td colspan="3"><?=$row_temuan->judul_temuan?></td>
																						<td align="right" width="10%"><?=rupiah($row_temuan->nilai_temuan)?></td>
																					</tr>
																					<tr style="font-size: 14px;">
																						<td width="1%" align="center"></td>
																						<td width="5%">Rekomendasi</td>
																						<td width="1%">:</td>
																						<td colspan="2">
																							<?php
																							$no_rekomendasi = 1;
																							if ($result_rekomendasi) 
																							{
																								?>
																								<table class="table table-sm mb-0">
																									<?php
																									foreach ($result_rekomendasi as $row_rekomendasi) 
																									{
																										?>
																										<tr>
																											<td width="1%"><?=$no_rekomendasi++?></td>
																											<td width="30%"><?=$row_rekomendasi->satker_nama?></td>
																											<td><?=$row_rekomendasi->rekomendasi?></td>
																											<td align="right" width="10%"><?=rupiah($row_rekomendasi->nilai_rekomendasi)?></td>
																										</tr>
																										<?php
																									}
																									?>
																								</table>
																								<?php
																							}
																							else
																							{
																								?>
																								<span>Rekomendasi tidak tersedia</span>
																								<?php
																							}
																							?>
																						</td>
																					</tr>
																					<tr style="font-size: 14px;">
																						<td colspan="5" align="center">
																							<div class="row">
																								<div class="col-12">
																									<a class="btn btn-app bg-yellow" id="tanggapan-form-input" style="width: 100%;margin: 0px;padding: 10px;background: #ffc10752 !important;">
																										<?php
																										if ($row_temuan->database_tl == 1) 
																										{
																											echo '<span class="badge badge-success" style="position: static;font-size: 14px;">YA</span>';
																										}
																										else
																										{
																											echo '<span class="badge badge-danger" style="position: static;font-size: 14px;">TIDAK</span>';
																										}
																										?>
																										<br> 
																										<b>Database TL</b>
																									</a>
																								</div>
																							</div>
																						</td>
																					</tr>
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
																			<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Database TL Belum tersedia</h6>
																		</center>
																	</div>
																	<?php
																}
																?>
																<?php
															}
															else
															{
																?>
																<div class="col-12">
																	<center>
																		<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Database TL Belum dibuat</h6>
																	</center>
																</div>
																<?php
															}
															?>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-12">
								<br>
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
	var oTable;
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'top-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();	

		// oTable = $("#datatable").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": true,
		// 	"autoWidth": false,
		// 	"fixedHeader": true,
		// 	"buttons": [

		// 	],
		// });

		// oTable2 = $("#datatable2").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": true,
		// 	"autoWidth": false,
		// 	"fixedHeader": true,
		// 	"buttons": [

		// 	],
		// });

		$('#draft-laporan-form-input-single').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_add/<?=base64_encode($internal_id)?>/<?=base64_encode("DRAFT LAPORAN PENUGASAN")?>/<?=base64_encode("NONAUDIT")?>',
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

		$('#laporan-form-input-single').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_add/<?=base64_encode($internal_id)?>/<?=base64_encode("LAPORAN PENUGASAN")?>/<?=base64_encode("NONAUDIT")?>',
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
				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_add/<?=base64_encode($internal_id)?>/<?=base64_encode("FILE PENDUKUNG PENUGASAN")?>/<?=base64_encode("NONAUDIT")?>',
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

		$('#database-form-input-single').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_databasetl_add/<?=base64_encode($internal_id)?>");
		});	

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan");
		});
	});
</script>