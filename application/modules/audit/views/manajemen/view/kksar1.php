<div class="row">
	<div class="col-12 mt-2">
		<center>
			<h6><i class="ion ion-clipboard mr-1"></i> Daftar KKSAR Sebelum Tanggapan</h6>
			<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
		</center>
	</div>
	<?php
	if ($akses_upload) {
		if ($result_kksar1) 
		{
			if ($result_kksar1[0]->tipe == 'UPLOAD') 
			{
				?>
				<div class="col-8 mb-2">
					<a class="btn btn-app" id="kksar1-form-upload" style="width: 100%;margin: 0px;">
						<i class="fas fa-upload"></i> Upload KKSAR
					</a>
				</div>
				<?php
			}
			else
			{
				?>
				<div class="col-8 mb-2">
					<a class="btn btn-app" id="kksar1-form-input" style="width: 100%;margin: 0px;">
						<i class="fas fa-plus-circle"></i> Tambah KKSAR
					</a>
				</div>
				<?php
			}
		}
		else
		{
			?>
			<div class="col-4 mb-2">
				<a class="btn btn-app" id="kksar1-form-input" style="width: 100%;margin: 0px;">
					<i class="fas fa-plus-circle"></i> Tambah KKSAR
				</a>
			</div>
			<div class="col-4 mb-2">
				<a class="btn btn-app" id="kksar1-form-upload" style="width: 100%;margin: 0px;">
					<i class="fas fa-upload"></i> Upload KKSAR
				</a>
			</div>
			<?php
		}
	}
	?>
	<div class="col-4 mb-2">
		<a class="btn btn-app" id="kksar1-form-intruksi" style="width: 100%;margin: 0px;">
			<i class="fas ion-android-person-add"></i> Manage Intruksi
		</a>
	</div>
	<?php
	if ($result_instruksi) 
	{
		?>
		<div class="col-12">
			<table class="table table-bordered table-sm">
				<tbody>
					<tr>
						<td width="30%">
							<i style="color:grey;font-size:14px"> Diberikan Instruksi Kepada</i>
						</td>
						<td width="1%">
							:
						</td>
						<td align="right">
							<?php
							$no_instruksi = 1;
							foreach ($result_instruksi as $row_instruksi) 
							{
								if ($row_instruksi->foto != '') 
								{
									$foto = $row_instruksi->foto;
								}
								else
								{
									$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
								}
								?>
								<img src="<?=$foto?>" class="img-circle-sm" title="<?=$row_instruksi->auditor_nama?>">
								<?php
							}
							?>
						</td>
					</tr>
				</tbody>
			</table>

			<hr style="border-top: 1px dashed #c1c1c1">
		</div>
		<?php
	}
	?>
	<?php
	if ($result_kksar1) 
	{
		?>
		<div class="col-12">
			<table class="table table-bordered table-sm">
				<tbody>
					<?php
					$no_kksar1 = 1;
					foreach ($result_kksar1 as $row_kksar1) 
					{
						$this->db->select("COUNT(*) as jumlah_komentar", false);
						$this->db->from("z_notifications");
						$this->db->where("tentang", "PENGAJUAN KKSAR1");
						$this->db->where("kategori", "KOMENTAR");
						$this->db->where("deleted", 0);
						$this->db->where("kode", $row_kksar1->id);
						$komentar = $this->db->get()->row();

						$this->db->select("COUNT(*) as jumlah_temuan", false);
						$this->db->from("z_audit_internal_kksar_temuan");
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_kksar_id", $row_kksar1->id);
						$this->db->where("deleted", 0);
						$temuan = $this->db->get()->row();

						$this->db->select("COUNT(*) as jumlah_rekomendasi", false);
						$this->db->from("z_audit_internal_kksar_rekomendasi");
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_kksar_id", $row_kksar1->id);
						$this->db->where("deleted", 0);
						$rekomendasi = $this->db->get()->row();
						?>
						<tr>
							<td width="1%" align="center"><?=$no_kksar1++?></td>
							<td>
								<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> <?=$row_kksar1->auditor_nama?></i>
							</td>
							<?php
							if ($row_kksar1->tipe == 'UPLOAD') 
							{
								?>
								<td colspan="2">
									<i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_kksar1->file_pendukung?>" target="_blank"><?=$row_kksar1->file_pendukung?></a></i>
									<br>
									<i style="color:grey;font-size:14px"><b>Keterangan</b> : <?=$row_kksar1->keterangan?></i>
									<?php
									if ($row_kksar1->deleted == 1) 
									{
										?>
										<br>
										<br>
										<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_kksar1->auditor_nama_deleted?></i>
										<br>
										<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_kksar1->modified_on?></i>
										<?php
									}
									?>
								</td>
								<?php
							}
							else
							{
								?>
								<td>
									<i style="color:grey;font-size:14px" class="ion-ios-search-strong mr-1"> <?=rupiah($temuan->jumlah_temuan)?> Temuan</i>
								</td>
								<td>
									<i style="color:grey;font-size:14px" class="ion-android-checkmark-circle mr-1"> <?=rupiah($rekomendasi->jumlah_rekomendasi)?> Rekomendasi</i>
								</td>
								<?php
							}
							?>
							<td width="10%" align="center" title="<?=rupiah($komentar->jumlah_komentar)?> Komentar" style="cursor: pointer;" id="komentar-kksar1-<?=$row_kksar1->id?>">
								<i style="color:grey;" class="ion-ios-chatboxes-outline mr-1"> <?=rupiah($komentar->jumlah_komentar)?></i>
							</td>
							<td width="25%">
								<?php
								if ($row_kksar1->status == 0) 
								{
									echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
								}
								else if ($row_kksar1->status == 1) 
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
								else if ($row_kksar1->status == 2) 
								{
									if ($cek_posisi_dalnis) 
									{
										echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Teknis</i>";
									}
									else
									{
										echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Sedang Direviu Pengendali Mutu</i>";
									}
								}
								else if ($row_kksar1->status == 3) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Teknis</i>";
								}
								else if ($row_kksar1->status == 4) 
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Mutu</i>";
								}
								else if ($row_kksar1->status == 5) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Mutu</i>";
								}
								else if ($row_kksar1->status == 6) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Sedang Direviu KT</i>";
								}
								else if ($row_kksar1->status == 7) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak KT</i>";
								}
								else if ($row_kksar1->status == 8) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Tidak Setuju Pengendali Teknis, Diajukan ke Inspektur</i>";
								}
								else if ($row_kksar1->status == 9) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Tidak Setuju Pengendali Mutu, Diajukan ke Inspektur</i>";
								}
								else if ($row_kksar1->status == 10) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Telah Diajukan Ke Inspektur</i>";
								}
								else if ($row_kksar1->status == 11) 
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Inspektur</i>";
								}
								?>
							</td>
							<td width="10%">
								<div class="btn-group">
									<button type="button" class="btn btn-default btn-sm">Action</button>
									<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
										<span class="sr-only">Toggle Dropdown</span>
										<div class="dropdown-menu" role="menu">
											<a class="dropdown-item" id="lihat-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-eye mr-1"></i> Lihat KKSAR</a>
											<?php
											if ($akses_upload) {
												?>
												<?php
												if ($row_kksar1->status == 0 || $row_kksar1->status == 3 || $row_kksar1->status == 5 || $row_kksar1->status == 7) 
												{
													if ($posisi_auditor == 1 || $this->auth->role_id() == 1 || $row_kksar1->created_by == $this->auth->user_id()) 
													{
														if ($row_kksar1->deleted == 0) 
														{
															?>
															<a class="dropdown-item" id="ubah-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-compose-outline mr-1"></i> Ubah KKSAR</a>
															<a class="dropdown-item" id="ajukan-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-exit mr-1"></i> Ajukan KKSAR</a>
															<?php
														}
													}
												}
												?>
												<?php
												if ($row_kksar1->status == 1 || $row_kksar1->status == 2 || $row_kksar1->status == 6 || $row_kksar1->status == 4 || $row_kksar1->status == 8 || $row_kksar1->status == 9 || $row_kksar1->status == 10) 
												{
													if ($posisi_auditor == 1 || $posisi_auditor == 2 || $posisi_auditor == 3 || $posisi_auditor == 7 || $this->auth->role_id() == 1) 
													{
														if ($row_kksar1->deleted == 0) 
														{
															?>
															<a class="dropdown-item" id="approval-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval KKSAR</a>
															<?php
														}
													}
												}
												?>
												<?php
												if ($row_kksar1->tipe == 'INPUT') 
												{
													?>
													<a class="dropdown-item" id="cetak-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-printer-outline mr-1"></i> Cetak DHP</a>
													<?php
												}
												else
												{
													?>
													<a class="dropdown-item" id="download-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-download-outline mr-1"></i> Download</a>
													<?php
													if ($row_kksar1->status == 0 || $row_kksar1->status == 3 || $row_kksar1->status == 5 || $row_kksar1->status == 7) 
													{
														if ($row_kksar1->deleted == 0) 
														{
															?>
															<a class="dropdown-item" id="hapus-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-trash-outline mr-1"></i> Hapus</a>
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
								$('#lihat-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar1->id)?>/<?=base64_encode('lihat')?>");
								});	
								$('#ubah-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
									e.preventDefault();
									<?php
									if ($row_kksar1->tipe == 'INPUT') 
									{
										?>
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_edit/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar1->kategori)?>/<?=base64_encode($row_kksar1->id)?>");
										<?php
									}
									else
									{
										?>
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_upload/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar1->kategori)?>/<?=base64_encode($row_kksar1->id)?>");
										<?php
									}
									?>
								});	

								$('#ajukan-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar1->id)?>/<?=base64_encode('manage')?>");
								});	
								$('#approval-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar1->id)?>/<?=base64_encode('approval')?>");
								});	
								$('#cetak-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
									e.preventDefault();
									window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_cetak/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar1->id)?>","_blank");
								});	
								$('#download-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
									e.preventDefault();
									window.open("<?=base_url().'uploads/lampiran/'.$row_kksar1->file_pendukung?>","_blank");
								});
								$('#hapus-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
									var setuju = confirm('Apakah anda yakin akan menghapus lampiran <?=$row_kksar1->file_pendukung?>?');
									if(setuju==true)
									{
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar1->id)?>");
									}
								});	
								$('#komentar-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
									$.ajax({
										url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_komentar/<?=base64_encode('PENGAJUAN KKSAR1')?>/<?=base64_encode($row_kksar1->id)?>',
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
				<?php
				if ($result_kksar1[0]->tipe == 'INPUT') 
				{
					?>
					<tfoot>
						<tr>
							<td colspan="7" align="center">
								<button type="button" id="cetak-kksar1-all" class="btn btn-default btn-sm" style="width: 100%"><i class="ion-ios-printer-outline"></i> Export Word DHP All</button>
							</td>
						</tr>
					</tfoot>
					<?php
				}
				?>
			</table>
		</div>
		<?php
	}
	else
	{
		?>
		<div class="col-12">
			<center>
				<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> KKSAR Belum dibuat</h6>
			</center>
		</div>
		<?php
	}
	?>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$('#kksar1-form-input').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});

			<?php
			if ($posisi_auditor == 1 || $this->auth->role_id() == 1 || $posisi_auditor == 3 || $intruksi_kksar1) 
			{
				?>
				e.preventDefault();
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar/<?=base64_encode($internal_id)?>/<?=base64_encode('1')?>");
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Mohon maaf anda tidak dapat mengakses proses input KKSAR dikarenakan anda tidak diberikan intruksi oleh KT'
				});
				<?php
			}
			?>
		});	

		$('#kksar1-form-upload').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});

			<?php
			if ($posisi_auditor == 1 || $this->auth->role_id() == 1 || $posisi_auditor == 3 || $intruksi_kksar1) 
			{
				?>
				e.preventDefault();
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_upload/<?=base64_encode($internal_id)?>/<?=base64_encode('1')?>");
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Mohon maaf anda tidak dapat mengakses proses upload KKSAR dikarenakan anda tidak diberikan intruksi oleh KT'
				});
				<?php
			}
			?>
		});	

		$('#kksar1-form-intruksi').bind('click', function(e) {
			e.preventDefault();
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});
			<?php
			if ($posisi_auditor == 1 || $posisi_auditor == 3 || $this->auth->role_id() == 1) 
			{
				?>
				$.ajax({
					url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_intruksi/<?=base64_encode($internal_id)?>/<?=base64_encode(1)?>',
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
					title: 'Mohon maaf anda tidak dapat mengakses proses manage intruksi KKSAR'
				});
				<?php
			}
			?>
		});	

		$('#cetak-kksar1-all').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_cetak_all/<?=base64_encode($internal_id)?>/<?=base64_encode('kksar1')?>","_blank");
		});	
	});	
</script>