<div class="row">
	<div class="col-12 mt-2">
		<center>
			<h6><i class="ion ion-clipboard mr-1"></i> Daftar Konsep LHP</h6>
			<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
		</center>
	</div>
	<?php
	if ($akses_upload) {
		?>
		<div class="col-6 mb-2">
			<a class="btn btn-app" id="konsep-lhp-form-upload" style="width: 100%;margin: 0px;">
				<i class="fas fa-upload"></i> Upload Konsep LHP
			</a>
		</div>
		<div class="col-6 mb-2">
			<a class="btn btn-app" id="cetak-kksar2-all" style="width: 100%;margin: 0px;">
				<i class="fas fa-download"></i> Export Word KKSAR
			</a>
		</div>
		<?php
	}
	?>

	<?php
	if ($result_konsep_lhp)
	{
		?>
		<div class="col-12">
			<table class="table table-bordered table-sm">
				<tbody>
					<?php
					$no_konsep_lhp = 1;
					foreach ($result_konsep_lhp as $row_konsep_lhp)
					{
						$this->db->select("COUNT(*) as jumlah_komentar", false);
						$this->db->from("z_notifications");
						$this->db->where("tentang", "PENGAJUAN LHP KONSEP");
						$this->db->where("kategori", "KOMENTAR");
						$this->db->where("deleted", 0);
						$this->db->where("kode", $row_konsep_lhp->id);
						$komentar = $this->db->get()->row();
						?>
						<tr>
							<td width="1%" align="center"><?=$no_konsep_lhp++?></td>
							<td width="30%">
								<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_konsep_lhp->auditor_nama?></i>
							</td>
							<td width="10%" align="center" title="<?=rupiah($komentar->jumlah_komentar)?> Komentar" style="cursor: pointer;" id="komentar-konsep-lhp-<?=$row_konsep_lhp->id?>">
								<i style="color:grey;" class="ion-ios-chatboxes-outline mr-1"> <?=rupiah($komentar->jumlah_komentar)?></i>
							</td>
							<td>
								<i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_konsep_lhp->file_pendukung?>" target="_blank"><?=$row_konsep_lhp->file_pendukung?></a></i>
								<br>
								<i style="color:grey;font-size:14px"><b>Keterangan</b> : <?=$row_konsep_lhp->keterangan?></i>
								<?php
								if ($row_konsep_lhp->deleted == 1)
								{
									?>
									<br>
									<br>
									<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_konsep_lhp->auditor_nama_deleted?></i>
									<br>
									<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_konsep_lhp->modified_on?></i>
									<?php
								}
								?>
								<br>
								<?php
								if ($row_konsep_lhp->status == 0)
								{
									echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
								}
								else if ($row_konsep_lhp->status == 1)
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
								else if ($row_konsep_lhp->status == 2)
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Teknis</i>";
								}
								else if ($row_konsep_lhp->status == 3)
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Teknis</i>";
								}
								else if ($row_konsep_lhp->status == 4)
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Mutu</i>";
								}
								else if ($row_konsep_lhp->status == 5)
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Mutu</i>";
								}
								else if ($row_konsep_lhp->status == 6)
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Telah Diajukan Kepada Inspektur</i>";
								}
								else if ($row_konsep_lhp->status == 7)
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Inspektur</i>";
								}
								else if ($row_konsep_lhp->status == 8)
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Inspektur</i>";
								}
								?>
							</td>
							<td width="10%">
								<div class="btn-group">
									<button type="button" class="btn btn-default btn-sm">Action</button>
									<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
										<span class="sr-only">Toggle Dropdown</span>
										<div class="dropdown-menu" role="menu">
											<a class="dropdown-item" id="lihat-konsep-lhp-<?=$row_konsep_lhp->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-eye mr-1"></i> Lihat Konsep LHP</a>
											<?php
											if ($akses_upload) {
												?>
												<?php
												if ($row_konsep_lhp->status == 0)
												{
													if ($posisi_auditor == 1 || $this->auth->role_id() == 1)
													{
														?>
														<a class="dropdown-item" id="ubah-konsep-lhp-<?=$row_konsep_lhp->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-compose-outline mr-1"></i> Ubah Konsep LHP</a>
														<a class="dropdown-item" id="ajukan-konsep-lhp-<?=$row_konsep_lhp->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-exit mr-1"></i> Ajukan Konsep LHP</a>
														<?php
													}
												}
												?>
												<?php
												if ($row_konsep_lhp->status == 1 || $row_konsep_lhp->status == 2 || $row_konsep_lhp->status == 4 || $row_konsep_lhp->status == 6)
												{
													if ($posisi_auditor == 2 || $posisi_auditor == 3 || $posisi_auditor == 7 || $this->auth->role_id() == 1)
													{
														?>
														<a class="dropdown-item" id="approval-konsep-lhp-<?=$row_konsep_lhp->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval Konsep LHP</a>
														<?php
													}
												}
												?>
												<a class="dropdown-item" id="download-konsep-lhp-<?=$row_konsep_lhp->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-download-outline mr-1"></i> Download Konsep LHP</a>
												<?php
												if ($row_konsep_lhp->status == 0 || $row_konsep_lhp->status == 3 || $row_konsep_lhp->status == 5)
												{
													if ($row_konsep_lhp->deleted != 1)
													{
														?>
														<a class="dropdown-item" id="hapus-konsep-lhp-<?=$row_konsep_lhp->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-trash-outline mr-1"></i> Hapus Konsep LHP</a>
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
								$('#lihat-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp_manage/<?=base64_encode('lihat')?>/<?=base64_encode($row_konsep_lhp->id)?>");
								});
								$('#ubah-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
									e.preventDefault();
									$.ajax({
										url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp/<?=base64_encode($internal_id)?>/<?=base64_encode($row_konsep_lhp->kategori)?>/<?=base64_encode($row_konsep_lhp->id)?>',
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
								$('#ajukan-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp_manage/<?=base64_encode('manage')?>/<?=base64_encode($row_konsep_lhp->id)?>");
								});
								$('#approval-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp_manage/<?=base64_encode('approval')?>/<?=base64_encode($row_konsep_lhp->id)?>");
								});
								$('#hapus-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
									var setuju = confirm('Apakah anda yakin akan menghapus lampiran <?=$row_konsep_lhp->file_pendukung?>?');
									if(setuju==true)
									{
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($row_konsep_lhp->id)?>");
									}
								});
								$('#download-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
									e.preventDefault();
									window.open("<?=base_url().'uploads/lampiran/'.$row_konsep_lhp->file_pendukung?>","_blank");
								});
								$('#komentar-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
									$.ajax({
										url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_komentar/<?=base64_encode('PENGAJUAN LHP KONSEP')?>/<?=base64_encode($row_konsep_lhp->id)?>',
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
				<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Konsep LHP Belum diupload</h6>
			</center>
		</div>
		<?php
	}
	?>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$('#konsep-lhp-form-upload').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});
			
			e.preventDefault();
			<?php
			if ($this->auth->role_id() != 0) 
			{
				?>
				$.ajax({
					url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp/<?=base64_encode($internal_id)?>/<?=base64_encode('KONSEP')?>',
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
					title: 'Mohon maaf anda tidak dapat mengakses proses upload Konsep LHP'
				});
				<?php
			}
			?>
		});

		$('#cetak-kksar2-all').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_cetak_all/<?=base64_encode($internal_id)?>/<?=base64_encode('kksar2')?>","_blank");
		});
	});
</script>
