<div class="row">
	<div class="col-12 mt-2">
		<center>
			<h6><i class="ion ion-clipboard mr-1"></i> Daftar KKSAR Sesuai LHP Final</h6>
			<hr style="border-top: 1px dashed #c1c1c1;margin: 0px;" class="mt-0 mb-2">
		</center>
	</div>
	<?php
	if ($akses_upload) {
		?>
		<?php
		if ($result_kksar3) 
		{
			?>
			<div class="col-12 mb-2">
				<a class="btn btn-app" id="kksar3-form-input-single" style="width: 100%;margin: 0px;">
					<i class="fas fa-plus-circle"></i> Tambah KKSAR Final
				</a>
			</div>
			<?php
		}
		else
		{
			?>
			<div class="col-12 mb-2">
				<a class="btn btn-app" id="kksar3-form-input" style="width: 100%;margin: 0px;">
					<i class="fas fa-download"></i> Tambah KKSAR Berdasarkan Data Sebelumnya
				</a>
			</div>
			<?php
		}
		?>
		<?php
	}
	?>
	
	<!-- <div class="col-12 mb-2">
		<div class="alert alert-warning alert-dismissible" style="font-size: 14px;background: #ffebb0;margin-bottom: 0px;">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
			<h6><i class="icon fas fa-exclamation-triangle"></i> For Your Information!</h6>
			<span style="color: grey;">KKSAR Final berisi temuan mana yang termasuk Database TL beserta nilai temuan & nilai rekomendasi sesuai LHP yang sudah di tandatangani.</span>
		</div>
	</div> -->
	<?php
	if ($result_kksar3) 
	{
		?>
		<div class="col-12 mb-2">
			<table class="table table-bordered table-sm">
				<tbody>
					<?php
					$no_kksar3 = 1;
					foreach ($result_kksar3 as $row_kksar3) 
					{
						$this->db->select("COUNT(*) as jumlah_komentar", false);
						$this->db->from("z_notifications");
						$this->db->where("tentang", "PENGAJUAN KKSAR3");
						$this->db->where("kategori", "KOMENTAR");
						$this->db->where("deleted", 0);
						$this->db->where("kode", $row_kksar3->id);
						$komentar = $this->db->get()->row();

						$this->db->select("COUNT(*) as jumlah_temuan", false);
						$this->db->from("z_audit_internal_kksar_temuan");
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_kksar_id", $row_kksar3->id);
						$this->db->where("deleted", 0);
						$temuan = $this->db->get()->row();

						$this->db->select("COUNT(*) as jumlah_rekomendasi", false);
						$this->db->from("z_audit_internal_kksar_rekomendasi");
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_kksar_id", $row_kksar3->id);
						$this->db->where("deleted", 0);
						$rekomendasi = $this->db->get()->row();
						?>
						<tr>
							<td width="1%" align="center"><?=$no_kksar3++?></td>
							<td>
								<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> <?=$row_kksar3->auditor_nama?></i>
							</td>
							<td>
								<i style="color:grey;font-size:14px" class="ion-ios-search-strong mr-1"> <?=rupiah($temuan->jumlah_temuan)?> Temuan</i>
							</td>
							<td>
								<i style="color:grey;font-size:14px" class="ion-android-checkmark-circle mr-1"> <?=rupiah($rekomendasi->jumlah_rekomendasi)?> Rekomendasi</i>
							</td>
							<td width="10%" align="center" title="<?=rupiah($komentar->jumlah_komentar)?> Komentar" style="cursor: pointer;" id="komentar-kksar3-<?=$row_kksar3->id?>">
								<i style="color:grey;" class="ion-ios-chatboxes-outline mr-1"> <?=rupiah($komentar->jumlah_komentar)?></i>
							</td>
							<td width="25%">
								<?php
								if ($row_kksar3->status == 0) 
								{
									echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
								}
								else if ($row_kksar3->status == 1) 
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
								else if ($row_kksar3->status == 2) 
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Teknis</i>";
								}
								else if ($row_kksar3->status == 3) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Teknis</i>";
								}
								else if ($row_kksar3->status == 4) 
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Mutu</i>";
								}
								else if ($row_kksar3->status == 5) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Mutu</i>";
								}
								else if ($row_kksar3->status == 6) 
								{
									echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
								}
								else if ($row_kksar3->status == 7) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak KT</i>";
								}
								else if ($row_kksar3->status == 8) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Tidak Setuju Pengendali Teknis, Diajukan ke Inspektur</i>";
								}
								else if ($row_kksar3->status == 9) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Tidak Setuju Pengendali Mutu, Diajukan ke Inspektur</i>";
								}
								else if ($row_kksar3->status == 10) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Telah Diajukan Ke Inspektur</i>";
								}
								else if ($row_kksar3->status == 11) 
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
											<a class="dropdown-item" id="lihat-kksar3-<?=$row_kksar3->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-eye mr-1"></i> Lihat KKSAR</a>
											<?php
											if ($akses_upload) {
												?>
												<?php
												if ($row_kksar3->status == 0 || $row_kksar3->status == 3 || $row_kksar3->status == 5 || $row_kksar3->status == 6 || $row_kksar3->status == 7) 
												{
													?>
													<a class="dropdown-item" id="ubah-kksar3-<?=$row_kksar3->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-compose-outline mr-1"></i> Ubah KKSAR</a>
													<a class="dropdown-item" id="ajukan-kksar3-<?=$row_kksar3->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-exit mr-1"></i> Ajukan KKSAR</a>
													<?php
												}
												?>
												<?php
												if ($row_kksar3->status == 10 && $posisi_auditor == 7 || $row_kksar3->status == 10 && $this->auth->role_id() == 1) 
												{
													?>
													<a class="dropdown-item" id="approval-kksar3-<?=$row_kksar3->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval KKSAR</a>
													<?php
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
								$('#lihat-kksar3-<?=$row_kksar3->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar3->id)?>/<?=base64_encode('lihat')?>");
								});	
								$('#ubah-kksar3-<?=$row_kksar3->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_edit/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar3->kategori)?>/<?=base64_encode($row_kksar3->id)?>");
								});	
								$('#ajukan-kksar3-<?=$row_kksar3->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar3->id)?>/<?=base64_encode('manage')?>");
								});	
								$('#approval-kksar3-<?=$row_kksar3->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar3->id)?>/<?=base64_encode('approval')?>");
								});	
								$('#cetak-kksar3-<?=$row_kksar3->id?>').bind('click', function(e) {
									e.preventDefault();
									window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_cetak/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar3->id)?>","_blank");
								});	
								$('#komentar-kksar3-<?=$row_kksar3->id?>').bind('click', function(e) {
									$.ajax({
										url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_komentar/<?=base64_encode('PENGAJUAN KKSAR3')?>/<?=base64_encode($row_kksar3->id)?>',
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
		if ($result_temuan3) 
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

						$this->db->select("COUNT(a.id) as jumlah_tanggapan", false);
						$this->db->from("z_audit_internal_kksar_tanggapan a");
						$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
						$this->db->where("a.internal_kksar_temuan_id", 0);
						$this->db->where("a.deleted", 0);
						$this->db->where("b.kategori", 3);
						$tanggapan_upload = $this->db->get()->row();
						$jumlah_tanggapan_upload = $tanggapan_upload->jumlah_tanggapan;
						foreach ($result_temuan3 as $row_temuan) 
						{
							$this->db->select("a.*, b.nama as satker_nama", false);
							$this->db->from("z_audit_internal_kksar_rekomendasi a");
							$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
							$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
							$this->db->where("a.deleted", 0);
							$result_rekomendasi = $this->db->get()->result();

							$this->db->select("COUNT(a.id) as jumlah_tanggapan", false);
							$this->db->from("z_audit_internal_kksar_tanggapan a");
							$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
							$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
							$this->db->where("a.deleted", 0);
							$this->db->where("b.kategori", 3);
							$tanggapan = $this->db->get()->row();

							$this->db->select("COUNT(a.id) as jumlah_rtl", false);
							$this->db->from("z_audit_internal_kksar_rtl a");
							$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
							$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
							$this->db->where("a.deleted", 0);
							$this->db->where("b.kategori", 3);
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
													<td width="40%"><i class="fa fa-building"></i> <?=$row_rekomendasi->satker_nama?></td>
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
					<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> KKSAR Belum tersedia</h6>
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
				<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> KKSAR Belum dibuat</h6>
			</center>
		</div>
		<?php
	}
	?>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$('#kksar3-form-input').bind('click', function(e) {
			e.preventDefault();
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});

			<?php
			if ($posisi_auditor == 1 || $posisi_auditor == 3 || $this->auth->role_id() == 1 || $intruksi_kksar3) 
			{
				?>
				var setuju = confirm('Apakah anda yakin data KKSAR sebelumnya sudah benar?');
				if(setuju==true)
				{
					window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_reinput/<?=base64_encode($internal_id)?>/<?=base64_encode('3')?>");
				}
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Mohon maaf anda tidak dapat mengakses proses input KKSAR Final'
				});
				<?php
			}
			?>
		});

		$('#kksar3-form-input-single').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});
			<?php
			if ($posisi_auditor == 3 || $posisi_auditor == 7 || $this->auth->role_id() == 1) 
			{
				?>
				e.preventDefault();
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar/<?=base64_encode($internal_id)?>/<?=base64_encode('3')?>");
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Mohon maaf anda tidak dapat mengakses proses input KKSAR Final, Hanya Inspektur yang dapat mengakses proses tersebut.'
				});
				<?php
			}
			?>
		});	

		$('#kksar3-form-intruksi').bind('click', function(e) {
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
				$.ajax({
					url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_intruksi/<?=base64_encode($internal_id)?>/<?=base64_encode(3)?>',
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
					title: 'Mohon maaf anda tidak dapat mengakses proses manage intruksi'
				});
				<?php
			}
			?>
		});
	});	
</script>