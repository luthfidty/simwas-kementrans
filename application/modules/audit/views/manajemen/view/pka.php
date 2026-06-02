<div class="row">
	<div class="col-12 mt-2">
		<center>
			<h6><i class="ion ion-clipboard mr-1"></i> Daftar PKA</h6>
			<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
		</center>
	</div>
	<?php
	if (!$result_pka) 
	{
		?>
		<?php
		if ($akses_upload) {
			?>
			<div class="col-6">
				<a class="btn btn-app" id="pka-form-input" style="width: 100%;margin: 0px;">
					<i class="fas fa-edit"></i> Input
				</a>
			</div>
			<div class="col-6">
				<a class="btn btn-app" id="pka-form-upload" style="width: 100%;margin: 0px;">
					<i class="fas fa-upload"></i> Upload
				</a>
			</div>
			<?php
		}
		?>
		<div class="col-12">
			<center>
				<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> PKA Belum dibuat</h6>
			</center>
		</div>
		<?php
	}
	else
	{
		?>
		<div class="col-12">
			<table class="table table-bordered table-sm">
				<tbody>
					<?php
					$no_pka = 1;
					foreach ($result_pka as $row_pka) 
					{
						$this->db->select("COUNT(*) as jumlah_komentar", false);
						$this->db->from("z_notifications");
						$this->db->where("tentang", "PENGAJUAN PKA");
						$this->db->where("kategori", "KOMENTAR");
						$this->db->where("deleted", 0);
						$this->db->where("kode", $internal_id);
						$komentar = $this->db->get()->row();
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
							<?php
							if ($row_pka->tipe == 'UPLOAD') 
							{
								?>
								<td>
									<i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_pka->file_pendukung?>" title="<?=$row_pka->file_pendukung?>" target="_blank"><?=custom_echo($row_pka->file_pendukung, 60)?></a></i>
									<br>
									<i style="color:grey;font-size:14px"><b>Keterangan</b> : <?=$row_pka->keterangan?></i>
									<br>
									<i style="font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_pka->auditor_nama?></i>
									<br>
									<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_pka->created_on?></i>
								</td>
								<?php
							}
							?>
							<td width="10%" align="center" title="<?=rupiah($komentar->jumlah_komentar)?> Komentar" style="cursor: pointer;" id="komentar-pka-<?=$row_pka->id?>">
								<i style="color:grey;" class="ion-ios-chatboxes-outline mr-1"> <?=rupiah($komentar->jumlah_komentar)?></i>
							</td>
							<td width="25%">
								<?php
								if ($row_pka->status == 0) 
								{
									echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
								}
								else if ($row_pka->status == 1) 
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
								else if ($row_pka->status == 2) 
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Teknis</i>";
								}
								else if ($row_pka->status == 3) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Teknis</i>";
								}
								else if ($row_pka->status == 4) 
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Mutu</i>";
								}
								else if ($row_pka->status == 5) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Mutu</i>";
								}
								?>
							</td>
							<td width="10%">
								<div class="btn-group">
									<button type="button" class="btn btn-default btn-sm">Action</button>
									<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
										<span class="sr-only">Toggle Dropdown</span>
										<div class="dropdown-menu" role="menu">
											<a class="dropdown-item" id="lihat-pka-<?=$row_pka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-eye mr-1"></i> Lihat PKA</a>
											<?php
											if ($akses_upload) {
												?>
												<?php
												if ($row_pka->status == 0) 
												{
													if ($posisi_auditor == 1 || $this->auth->role_id() == 1) 
													{
														?>
														<a class="dropdown-item" id="ubah-pka-<?=$row_pka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-compose-outline mr-1"></i> Ubah PKA</a>
														<a class="dropdown-item" id="ajukan-pka-<?=$row_pka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-exit mr-1"></i> Ajukan PKA</a>
														<?php
													}
												}
												?>
												<?php
												if ($row_pka->revisi == 0) 
												{
													if ($row_pka->status == 1 || $row_pka->status == 2) 
													{
														if ($posisi_auditor == 2 || $posisi_auditor == 3 || $this->auth->role_id() == 1) 
														{
															?>
															<a class="dropdown-item" id="approval-pka-<?=$row_pka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval PKA</a>
															<?php
														}
													}

													if ($posisi_auditor == 1 && $row_pka->status != 0 || $this->auth->role_id() == 1 && $row_pka->status != 0) 
													{
														?>
														<a class="dropdown-item" id="revisi-pka-<?=$row_pka->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-information-outline mr-1"></i> Revisi</a>
														<?php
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
								$('#lihat-pka-<?=$row_pka->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_manage/<?=base64_encode('lihat')?>/<?=base64_encode($row_pka->id)?>");
								});	
								$('#ubah-pka-<?=$row_pka->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_edit/<?=base64_encode($internal_id)?>/<?=base64_encode(strtolower($row_pka->id))?>");
								});	
								$('#ajukan-pka-<?=$row_pka->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_manage/<?=base64_encode('manage')?>/<?=base64_encode($row_pka->id)?>");
								});	
								$('#approval-pka-<?=$row_pka->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_manage/<?=base64_encode('approval')?>/<?=base64_encode($row_pka->id)?>");
								});	
								$('#revisi-pka-<?=$row_pka->id?>').bind('click', function(e) {
									var setuju = confirm('Apakah anda yakin akan merevisi PKA ini?');
									if(setuju==true)
									{
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka_revisi/<?=base64_encode($internal_id)?>/<?=base64_encode($row_pka->id)?>/<?=base64_encode($row_pka->tipe)?>");
									}
								});	
								$('#komentar-pka-<?=$row_pka->id?>').bind('click', function(e) {
									$.ajax({
										url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_komentar/<?=base64_encode('PENGAJUAN PKA')?>/<?=base64_encode($internal_id)?>',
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
	?>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$('#pka-form-input').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});
			
			e.preventDefault();
			<?php
			if ($posisi_auditor == 1 || $posisi_auditor == 3 || $this->auth->role_id() == 1) 
			{
				?>
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka/<?=base64_encode($internal_id)?>/<?=base64_encode('INPUT')?>");
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Mohon maaf anda tidak dapat mengakses proses input PKA'
				});
				<?php
			}
			?>
		});	

		$('#pka-form-upload').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});
			
			e.preventDefault();
			<?php
			if ($posisi_auditor == 1 || $posisi_auditor == 3 || $this->auth->role_id() == 1) 
			{
				?>
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_pka/<?=base64_encode($internal_id)?>/<?=base64_encode('UPLOAD')?>");
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Mohon maaf anda tidak dapat mengakses proses upload PKA'
				});
				<?php
			}
			?>
		});
	});
</script>