<?php
// if ($result_tanggapan3) 
// {
// 	$result_tanggapan = $result_tanggapan3;
// }
// else if ($result_tanggapan2) 
// {
// 	$result_tanggapan = $result_tanggapan2;
// }
// else
// {
// 	$result_tanggapan = $result_tanggapan1;
// }

// if ($result_rtl3) 
// {
// 	$result_rtl = $result_rtl3;
// }
// else if ($result_rtl2) 
// {
// 	$result_rtl = $result_rtl2;
// }
// else
// {
// 	$result_rtl = $result_rtl1;
// }

if ($result_temuan3) 
{
	$result_temuan = $result_temuan3;
	$kategori = 3;
}
else if ($result_temuan2) 
{
	$result_temuan = $result_temuan2;
	$kategori = 2;
}
else
{
	$result_temuan = $result_temuan1;
	$kategori = 1;
}
?>

<div class="row">
	<div class="col-12 mt-2">
		<center>
			<h6><i class="ion ion-clipboard mr-1"></i> Daftar Tanggapan KKSAR</h6>
			<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
		</center>
	</div>
	<!-- <div class="col-3 mb-2">
		<a class="btn btn-app" id="tanggapan-form-input" style="width: 100%;margin: 0px;">
			<i class="fas fa-plus-circle"></i> Input Tanggapan
		</a>
	</div>
	<div class="col-3 mb-2">
		<a class="btn btn-app" id="rtl-form-input" style="width: 100%;margin: 0px;">
			<i class="fas fa-share"></i> Input Rencana Tindaklanjut
		</a>
	</div>
	<div class="col-3 mb-2">
		<a class="btn btn-app" id="request-form-akses" style="width: 100%;margin: 0px;">
			<i class="fas fa-lock"></i> Request Akses
		</a>
	</div> -->

	<?php
	if ($akses_upload) {
		?>
		<div class="col-12 mb-2">
			<a class="btn btn-app" id="tanggapan-form-upload" style="width: 100%;margin: 0px;">
				<i class="fas fa-upload"></i> Upload Tanggapan
			</a>
		</div>
		<?php
	}
	?>

	<?php
	if ($result_tanggapan) 
	{
		?>
		<div class="col-12">
			<center>
				<h6 style="margin: 0px;padding: 5px;background: #FF9800;color: white;border-radius: 10px 10px 0px 0px;font-weight:800;"><i class="ion ion-clipboard mr-1"></i> Daftar Tanggapan UPLOAD</h6>
				<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
			</center>
			<table class="table table-bordered table-sm" id="table-tanggapan-upload">
				<thead>
					<tr style="font-size: 14px;">
						<th>No</th>
						<th>Created By</th>
						<th>Tanggapan</th>
						<th>Status</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$no_tanggapan = 1;
					$jumlah_tanggapan_upload = 0;
					foreach ($result_tanggapan as $row_tanggapan) 
					{
						if ($row_tanggapan->tipe == 'UPLOAD') 
						{
							$jumlah_tanggapan_upload += 1;
							?>
							<tr>
								<td width="1%" align="center"><?=$no_tanggapan++?></td>
								<td width="30%">
									<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_tanggapan->auditor_nama?></i>
									<br>
									<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_tanggapan->created_on?></i>
								</td>
								<td>
									<i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_tanggapan->file_pendukung?>" target="_blank"><?=$row_tanggapan->file_pendukung?></a></i>
									<br>
									<i style="color:grey;font-size:14px"><b>Keterangan</b> : <?=$row_tanggapan->keterangan?></i>
									<?php
									if ($row_tanggapan->deleted == 1) 
									{
										?>
										<br>
										<br>
										<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_tanggapan->auditor_nama_deleted?></i>
										<br>
										<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_tanggapan->modified_on?></i>
										<?php
									}
									?>
								</td>
								<td width="10%" align="center">
									<?php
									if ($row_tanggapan->status == 0) 
									{
										echo '<span style="color:orange;font-size:14px;"><i class="ion ion-clipboard mr-1"></i> Draft</span>';
									}
									else
									{
										echo '<span style="color:green;font-size:14px;"><i class="ion-android-send"></i> Terkirim</span>';
									}
									?>
								</td>
								<td width="10%">
									<div class="btn-group">
										<button type="button" class="btn btn-default btn-sm">Action</button>
										<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
											<span class="sr-only">Toggle Dropdown</span>
											<div class="dropdown-menu" role="menu">
												<a class="dropdown-item" id="download-tanggapan-<?=$row_tanggapan->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-download-outline mr-1"></i> Download Tanggapan</a>
												<?php
												if ($akses_upload) {
													?>
													<?php
													if ($row_tanggapan->deleted == 0) 
													{
														if ($row_tanggapan->status == 0) 
														{
															?>
															<a class="dropdown-item" id="kirim-tanggapan-<?=$row_tanggapan->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-send mr-1"></i> Kirim Tanggapan</a>
															<?php
															if ($row_tanggapan->deleted != 1) 
															{
																?>
																<a class="dropdown-item" id="hapus-tanggapan-<?=$row_tanggapan->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-trash-outline mr-1"></i> Hapus Tanggapan</a>
																<?php
															}
														}
													}
													?>
													<?php
												}
												?>
											</div>
										</button>
									</div>
								</td>
							</tr>
							<script type="text/javascript">
								$(document).ready(function () {
									$('#hapus-tanggapan-<?=$row_tanggapan->id?>').bind('click', function(e) {
										var setuju = confirm('Apakah anda yakin akan menghapus lampiran <?=$row_tanggapan->file_pendukung?>?');
										if(setuju==true)
										{
											window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_tanggapan_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($row_tanggapan->id)?>");
										}
									});	
									$('#kirim-tanggapan-<?=$row_tanggapan->id?>').bind('click', function(e) {
										var setuju = confirm('Apakah anda yakin akan mengirimkan tanggapan ini?');
										if(setuju==true)
										{
											window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_tanggapan_kirim/<?=base64_encode($internal_id)?>/<?=base64_encode($row_tanggapan->id)?>");
										}
									});	
									$('#download-tanggapan-<?=$row_tanggapan->id?>').bind('click', function(e) {
										e.preventDefault();
										window.open("<?=base_url().'uploads/lampiran/'.$row_tanggapan->file_pendukung?>","_blank");
									});	
								});
							</script>
							<?php
						}
					}
					?>
				</tbody>
			</table>
		</div>

		<!-- <div class="col-12">
			<center>
				<h6 style="margin: 0px;padding: 5px;background: #FF9800;color: white;border-radius: 10px 10px 0px 0px;font-weight:800;"><i class="ion ion-clipboard mr-1"></i> Daftar Tanggapan INPUT</h6>
				<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
			</center>
			<table class="table table-bordered table-sm" id="table-tanggapan-input">
				<thead>
					<tr style="font-size: 14px;">
						<th>No</th>
						<th>Created By</th>
						<th>Tanggapan</th>
						<th>Status</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$no_tanggapan = 1;
					foreach ($result_tanggapan as $row_tanggapan) 
					{
						if ($row_tanggapan->tipe == 'INPUT') 
						{
							?>
							<tr>
								<td width="1%" align="center"><?=$no_tanggapan++?></td>
								<td width="30%">
									<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> Insert by <?=$row_tanggapan->auditor_nama?></i>
									<br>
									<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_tanggapan->created_on?></i>
								</td>
								<td>
									<i style="color:grey;font-size:14px"><?=$row_tanggapan->keterangan?></i>
									<?php
									if ($row_tanggapan->deleted == 1) 
									{
										?>
										<br>
										<br>
										<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_tanggapan->auditor_nama_deleted?></i>
										<br>
										<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_tanggapan->modified_on?></i>
										<?php
									}
									?>
								</td>
								<td width="10%" align="center">
									<?php
									if ($row_tanggapan->status == 0) 
									{
										echo '<span style="color:orange;font-size:14px;"><i class="ion ion-clipboard mr-1"></i> Draft</span>';
									}
									else
									{
										echo '<span style="color:green;font-size:14px;"><i class="ion-android-send"></i> Terkirim</span>';
									}
									?>
								</td>
								<td width="10%">
									<?php
									if ($row_tanggapan->deleted == 0) 
									{
										if ($row_tanggapan->status == 0) 
										{
											?>
											<div class="btn-group">
												<button type="button" class="btn btn-default btn-sm">Action</button>
												<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
													<span class="sr-only">Toggle Dropdown</span>
													<div class="dropdown-menu" role="menu">
														<a class="dropdown-item" id="edit-tanggapan-<?=$row_tanggapan->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-edit mr-1"></i> Ubah Tanggapan</a>
														<a class="dropdown-item" id="kirim-tanggapan-<?=$row_tanggapan->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-send mr-1"></i> Kirim Tanggapan</a>
														<?php
														if ($row_tanggapan->deleted != 1) 
														{
															?>
															<a class="dropdown-item" id="hapus-tanggapan-<?=$row_tanggapan->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-trash-outline mr-1"></i> Hapus Tanggapan</a>
															<?php
														}
														?>
													</div>
												</button>
											</div>
											<?php
										}
									}
									?>
								</td>
							</tr>
							<script type="text/javascript">
								$(document).ready(function () {
									$('#hapus-tanggapan-<?=$row_tanggapan->id?>').bind('click', function(e) {
										var setuju = confirm('Apakah anda yakin akan menghapus tanggapan ini?');
										if(setuju==true)
										{
											window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_tanggapan_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($row_tanggapan->id)?>");
										}
									});	
									$('#kirim-tanggapan-<?=$row_tanggapan->id?>').bind('click', function(e) {
										var setuju = confirm('Apakah anda yakin akan mengirimkan tanggapan ini?');
										if(setuju==true)
										{
											window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_tanggapan_kirim/<?=base64_encode($internal_id)?>/<?=base64_encode($row_tanggapan->id)?>");
										}
									});	
									$('#edit-tanggapan-<?=$row_tanggapan->id?>').bind('click', function(e) {
										$.ajax({
											url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_tanggapan/<?=base64_encode($internal_id)?>/<?=base64_encode('INPUT')?>/<?=base64_encode($kategori)?>/<?=base64_encode($row_tanggapan->id)?>',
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
					}
					?>
				</tbody>
			</table>
		</div> -->
		<?php
	}
	else
	{
		?>
		<div class="col-12">
			<center>
				<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Tanggapan Belum tersedia</h6>
			</center>
		</div>
		<?php
	}
	?>

	<!-- <?php
	if ($result_rtl && $this->auth->role_id() == 1) 
	{
		?>
		<div class="col-12">
			<center>
				<h6 style="margin: 0px;padding: 5px;background: #FF9800;color: white;border-radius: 10px 10px 0px 0px;font-weight:800;"><i class="ion ion-clipboard mr-1"></i> Daftar Rencana Tindaklanjut</h6>
				<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
			</center>
			<table class="table table-bordered table-sm" id="table-tanggapan-input">
				<thead>
					<tr style="font-size: 14px;">
						<th>No</th>
						<th>Created By</th>
						<th>Uraian TL</th>
						<th>PIC</th>
						<th>Deadline</th>
						<th>Status</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$no_rtl = 1;
					foreach ($result_rtl as $row_rtl) 
					{
						?>
						<tr>
							<td width="1%" align="center"><?=$no_rtl++?></td>
							<td width="30%">
								<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> Insert by <?=$row_rtl->auditor_nama?></i>
								<br>
								<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_rtl->created_on?></i>
							</td>
							<td>
								<i style="color:grey;font-size:14px"><?=$row_rtl->uraian?></i>
								<?php
								if ($row_rtl->deleted == 1) 
								{
									?>
									<br>
									<br>
									<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_rtl->auditor_nama_deleted?></i>
									<br>
									<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_rtl->modified_on?></i>
									<?php
								}
								?>
							</td>
							<td><i style="color:grey;font-size:14px"><?=$row_rtl->pic?></i></td>
							<td>
								<i style="color:grey;font-size:14px"><?=tanggal($row_rtl->deadline)?></i>
								<br>
								<?php
								$time = date('Y-m-d');
								$durasi_rtl = (strtotime($row_rtl->deadline) - strtotime($time));
								date_default_timezone_set("Asia/Jakarta");
								$a = floor($durasi_rtl / 86400);
								if ($a) 
								{
									?>
									<i style="color:red;font-size:12px" class="fas fa-clock"> <?=$a?> Hari lagi</i>
									<?php
								}
								?>
							</td>
							<td width="10%" align="center">
								<?php
								if ($row_rtl->status == 0) 
								{
									echo '<span style="color:orange;font-size:14px;"><i class="ion ion-clipboard mr-1"></i> Draft</span>';
								}
								else
								{
									echo '<span style="color:green;font-size:14px;"><i class="ion-android-send"></i> Terkirim</span>';
								}
								?>
							</td>
							<td width="10%">
								<?php
								if ($row_rtl->deleted == 0) 
								{
									if ($row_rtl->status == 0) 
									{
										?>
										<div class="btn-group">
											<button type="button" class="btn btn-default btn-sm">Action</button>
											<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
												<span class="sr-only">Toggle Dropdown</span>
												<div class="dropdown-menu" role="menu">
													<a class="dropdown-item" id="edit-rtl-<?=$row_rtl->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-edit mr-1"></i> Ubah RTL</a>
													<a class="dropdown-item" id="kirim-rtl-<?=$row_rtl->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-send mr-1"></i> Kirim RTL</a>
													<?php
													if ($row_rtl->deleted != 1) 
													{
														?>
														<a class="dropdown-item" id="hapus-rtl-<?=$row_rtl->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-trash-outline mr-1"></i> Hapus RTL</a>
														<?php
													}
													?>
												</div>
											</button>
										</div>
										<?php
									}
								}
								?>
							</td>
						</tr>
						<script type="text/javascript">
							$(document).ready(function () {
								$('#hapus-rtl-<?=$row_rtl->id?>').bind('click', function(e) {
									var setuju = confirm('Apakah anda yakin akan menghapus Rencana Tindaklanjut ini?');
									if(setuju==true)
									{
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_rtl_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($row_rtl->id)?>");
									}
								});	
								$('#kirim-rtl-<?=$row_rtl->id?>').bind('click', function(e) {
									var setuju = confirm('Apakah anda yakin akan mengirimkan rtl ini?');
									if(setuju==true)
									{
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_rtl_kirim/<?=base64_encode($internal_id)?>/<?=base64_encode($row_rtl->id)?>");
									}
								});	
								$('#edit-rtl-<?=$row_rtl->id?>').bind('click', function(e) {
									$.ajax({
										url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_rtl/<?=base64_encode($internal_id)?>/<?=base64_encode($kategori)?>/<?=base64_encode($row_rtl->id)?>',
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
	}
	else
	{
		?>
		<div class="col-12">
			<center>
				<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Rencana Tindaklanjut Belum tersedia</h6>
			</center>
		</div>
		<?php
	}
?> -->

<?php
if ($result_temuan) 
{
	?>
	<div class="col-12">
		<center>
			<h6 style="margin: 0px;padding: 5px;background: #585858;color: white;border-radius: 10px 10px 0px 0px;font-weight:800;"><i class="ion ion-clipboard mr-1"></i> Daftar KKSAR</h6>
			<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
		</center>
		<table class="table table-bordered table-sm">
			<thead>
				<tr style="font-size: 14px;">
					<th>No.</th>
					<th colspan="3">Temuan</th>
					<th>Nilai</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$no_temuan = 1;
				foreach ($result_temuan as $row_temuan) 
				{
					$this->db->select("*", false);
					$this->db->from("z_audit_internal_kksar_rekomendasi");
					$this->db->where("internal_kksar_temuan_id", $row_temuan->id);
					$this->db->where("deleted", 0);
					$result_rekomendasi = $this->db->get()->result();

					$this->db->select("COUNT(a.id) as jumlah_tanggapan", false);
					$this->db->from("z_audit_internal_kksar_tanggapan a");
					$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
					$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
					$this->db->where("a.deleted", 0);
					$this->db->where("b.kategori", $kategori);
					$tanggapan = $this->db->get()->row();

					$this->db->select("COUNT(a.id) as jumlah_rtl", false);
					$this->db->from("z_audit_internal_kksar_rtl a");
					$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
					$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
					$this->db->where("a.deleted", 0);
					$this->db->where("b.kategori", $kategori);
					$rtl = $this->db->get()->row();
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
										<span class="badge badge-danger" style="position: static;font-size: 14px;"><?=rupiah($tanggapan->jumlah_tanggapan + $jumlah_tanggapan_upload)?></span>
										<br> 
										<b>Tanggapan</b>
									</a>
								</div>
									<!-- <div class="col-6">
										<a class="btn btn-app bg-yellow" id="tanggapan-form-input" style="width: 100%;margin: 0px;padding: 10px;background: #ffc10752 !important;">
											<span class="badge badge-danger" style="position: static;font-size: 14px;"><?=rupiah($rtl->jumlah_rtl)?></span>
											<br> 
											<b>Rencana Tindak Lanjut</b>
										</a>
									</div> -->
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
		<!-- <div class="col-12">
			<center>
				<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> KKSAR Belum tersedia</h6>
			</center>
		</div> -->
		<?php
	}
	?>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		// $("#table-tanggapan-upload").dataTable();
		// $("#table-tanggapan-input").dataTable();
		$('#tanggapan-form-input').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});

			e.preventDefault();
			<?php
			if ($this->auth->role_id() == 1) 
			{
				?>
				$.ajax({
					url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_tanggapan/<?=base64_encode($internal_id)?>/<?=base64_encode('INPUT')?>/<?=base64_encode($kategori)?>',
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
					title: 'Mohon maaf anda tidak dapat mengakses proses input tanggapan KKSAR'
				});
				<?php
			}
			?>
		});	

		$('#tanggapan-form-upload').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});
			e.preventDefault();
			<?php
			if ($posisi_auditor == 1 || $this->auth->role_id() == 1) 
			{
				?>
				$.ajax({
					url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_tanggapan/<?=base64_encode($internal_id)?>/<?=base64_encode('UPLOAD')?>/<?=base64_encode($kategori)?>',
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
					title: 'Mohon maaf anda tidak dapat mengakses proses upload tanggapan KKSAR'
				});
				<?php
			}
			?>
		});	

		$('#rtl-form-input').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});
			e.preventDefault();
			<?php
			if ($this->auth->role_id() == 1) 
			{
				?>
				$.ajax({
					url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_rtl/<?=base64_encode($internal_id)?>/<?=base64_encode($kategori)?>',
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
					title: 'Mohon maaf anda tidak dapat mengakses proses input RTL'
				});
				<?php
			}
			?>
		});

		$('#request-form-akses').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});
			e.preventDefault();
			<?php
			if ($posisi_auditor == 1 || $this->auth->role_id() == 1) 
			{
				?>
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_request_akses/<?=base64_encode($internal_id)?>");
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Mohon maaf anda tidak dapat mengakses proses request akses'
				});
				<?php
			}
			?>
		});	

		$('#template-form-akses').bind('click', function(e) {
			e.preventDefault();
			var url = '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_tanggapan_akses/<?=base64_encode($internal_id)?>';
			window.open(url,"_blank");
		});
	});	
</script>