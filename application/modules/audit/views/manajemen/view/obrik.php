<div class="row">
	<div class="col-12 mt-2">
		<center>
			<h6><i class="ion ion-clipboard mr-1"></i> Daftar Obrik</h6>
			<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
		</center>
	</div>
	<?php
	if ($akses_upload) {
		?>
		<div class="col-6 mb-2">
			<a class="btn btn-app" id="obrik-form-input" style="width: 100%;margin: 0px;">
				<i class="fas fa-plus-circle"></i> Tambah Obrik
			</a>
		</div>
		<div class="col-6 mb-2">
			<a class="btn btn-app" id="obrik-form-intruksi" style="width: 100%;margin: 0px;">
				<i class="fas ion-android-person-add"></i> Manage Intruksi
			</a>
		</div>
		<?php
	}
	?>
	
	<?php
	if ($result_instruksi4) 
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
							foreach ($result_instruksi4 as $row_instruksi4) 
							{
								if ($row_instruksi4->foto != '') 
								{
									$foto = $row_instruksi4->foto;
								}
								else
								{
									$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
								}
								?>
								<img src="<?=$foto?>" class="img-circle-sm" title="<?=$row_instruksi4->auditor_nama?>">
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
	if ($result_obrik) 
	{
		?>
		<div class="col-12">
			<table class="table table-bordered table-sm">
				<tbody>
					<?php
					$no_obrik = 1;
					foreach ($result_obrik as $row_obrik) 
					{
						$this->db->select("COUNT(*) as jumlah_komentar", false);
						$this->db->from("z_notifications");
						$this->db->where("tentang", "PENGAJUAN DATA OBRIK");
						$this->db->where("kategori", "KOMENTAR");
						$this->db->where("deleted", 0);
						$this->db->where("kode", $row_obrik->id);
						$komentar = $this->db->get()->row();

						$this->db->select("a.*, b.nama as satker", false);
						$this->db->from("z_audit_internal_obrik_detail a");
						$this->db->join("z_manajemen_auditee b","a.satker_id = b.id");
						$this->db->where("a.internal_id", $internal_id);
						$this->db->where("a.internal_obrik_id", $row_obrik->id);
						$this->db->where("a.deleted", 0);
						$this->db->order_by("b.nama","ASC");
						$result_obrik_detail = $this->db->get()->result();
						?>
						<tr style="font-size: 14px;">
							<td width="1%" align="center"><?=$no_obrik++?></td>
							<td>
								<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> <?=$row_obrik->auditor_nama?></i>
							</td>
							<td><?=$row_obrik->nomor?></td>
							<td width="10%" align="center" title="<?=rupiah($komentar->jumlah_komentar)?> Komentar" style="cursor: pointer;" id="komentar-obrik-<?=$row_obrik->id?>">
								<i style="color:grey;" class="ion-ios-chatboxes-outline mr-1"> <?=rupiah($komentar->jumlah_komentar)?></i>
							</td>
							<td width="25%">
								<?php
								if ($row_obrik->status == 0) 
								{
									echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
								}
								else if ($row_obrik->status == 1) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Sedang Direviu KT</i>";
								}
								else if ($row_obrik->status == 2) 
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui KT</i>";
								}
								else if ($row_obrik->status == 3) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak KT</i>";
								}
								?>
							</td>
							<td width="10%">
								<div class="btn-group">
									<button type="button" class="btn btn-default btn-sm">Action</button>
									<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
										<span class="sr-only">Toggle Dropdown</span>
										<div class="dropdown-menu" role="menu">
											<a class="dropdown-item" id="lihat-obrik-<?=$row_obrik->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-eye mr-1"></i> Lihat Data Obrik</a>
											<?php
											if ($akses_upload) {
												?>
												<a class="dropdown-item" id="ubah-obrik-<?=$row_obrik->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-compose-outline mr-1"></i> Ubah Data Obrik</a>
												<?php
												if ($row_obrik->status == 0 || $row_obrik->status == 3) 
												{
													if ($posisi_auditor == 1 || $intruksi_obrik || $this->auth->role_id() == 1) 
													{
														?>
														<?php
														if ($row_obrik->revisi == 0) 
														{
															?>
															<a class="dropdown-item" id="ajukan-obrik-<?=$row_obrik->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-exit mr-1"></i> Ajukan Data Obrik</a>
															<?php
														}
													}
												}
												?>
												<?php
												if ($row_obrik->status == 1) 
												{
													if ($posisi_auditor == 1 || $this->auth->role_id() == 1) 
													{
														?>
														<a class="dropdown-item" id="approval-obrik-<?=$row_obrik->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval Data Obrik</a>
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
						<?php
						if ($result_obrik_detail) 
						{
							?>
							<tr style="font-size: 14px;background: #7fffd44a;">
								<td colspan="6" align="center"><b>Satuan Kerja</b></td>
							</tr>
							<?php
							$no_obrik_detail = 1;
							foreach ($result_obrik_detail as $row_obrik_detail) 
							{
								$this->db->select("*", false);
								$this->db->from("z_audit_internal_obrik_detail_lain");
								$this->db->where("internal_id", $internal_id);
								$this->db->where("internal_obrik_id", $row_obrik->id);
								$this->db->where("internal_obrik_detail_id", $row_obrik_detail->id);
								$this->db->where("deleted", 0);
								$this->db->order_by("id","DESC");
								$result_obrik_detail_lain = $this->db->get()->result();
								?>
								<tr style="font-size: 14px;">
									<td colspan="3"><?=$no_obrik_detail++?>. <?=$row_obrik_detail->satker?></td>
									<td colspan="3">
										<table class="table table-sm m-0">
											<tr>
												<td width="30%">Nama Kepala</td>
												<td width="1%">:</td>
												<td><?=$row_obrik_detail->nama?></td>
											</tr>
											<?php
											if ($row_obrik_detail->kpa != '') 
											{
												?>
												<tr>
													<td width="30%">Nama KPA</td>
													<td width="1%">:</td>
													<td><?=$row_obrik_detail->kpa?></td>
												</tr>
												<?php
											}
											?>
											<?php
											if ($row_obrik_detail->ppk != '') 
											{
												?>
												<tr>
													<td width="30%">Nama PPK</td>
													<td width="1%">:</td>
													<td><?=$row_obrik_detail->ppk?></td>
												</tr>
												<?php
											}
											?>
											<?php
											if ($row_obrik_detail->ppspm != '') 
											{
												?>
												<tr>
													<td width="30%">Nama PPSPM</td>
													<td width="1%">:</td>
													<td><?=$row_obrik_detail->ppspm?></td>
												</tr>
												<?php
											}
											?>
											<?php
											if ($row_obrik_detail->bendahara != '') 
											{
												?>
												<tr>
													<td width="30%">Nama Bendahara</td>
													<td width="1%">:</td>
													<td><?=$row_obrik_detail->bendahara?></td>
												</tr>
												<?php
											}
											?>
											<?php
											if ($row_obrik_detail->staf != '') 
											{
												?>
												<tr>
													<td width="30%">Nama Staf</td>
													<td width="1%">:</td>
													<td><?=$row_obrik_detail->staf?></td>
												</tr>
												<?php
											}
											?>
										</table>
									</td>
								</tr>
								<?php
							}
							?>
							
							<?php
						}
						?>
						<script type="text/javascript">
							$(document).ready(function () {
								$('#lihat-obrik-<?=$row_obrik->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_obrik_manage/<?=base64_encode('lihat')?>/<?=base64_encode($internal_id)?>/<?=base64_encode($row_obrik->id)?>");
								});	
								$('#ubah-obrik-<?=$row_obrik->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_obrik_edit/<?=base64_encode($internal_id)?>/<?=base64_encode(strtolower($row_obrik->id))?>");
								});	
								$('#ajukan-obrik-<?=$row_obrik->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_obrik_manage/<?=base64_encode('manage')?>/<?=base64_encode($internal_id)?>/<?=base64_encode($row_obrik->id)?>");
								});	
								$('#approval-obrik-<?=$row_obrik->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_obrik_manage/<?=base64_encode('approval')?>/<?=base64_encode($internal_id)?>/<?=base64_encode($row_obrik->id)?>");
								});	
								$('#komentar-obrik-<?=$row_obrik->id?>').bind('click', function(e) {
									$.ajax({
										url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_komentar/<?=base64_encode('PENGAJUAN DATA OBRIK')?>/<?=base64_encode($row_obrik->id)?>',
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
				<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;margin-top: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data Obrik Belum dibuat</h6>
			</center>
		</div>
		<?php
	}
	?>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		
	});	
</script>
<script type="text/javascript">
	$(document).ready(function () {
		$('#obrik-form-input').bind('click', function(e) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'top-end',
				showConfirmButton: false,
				timer: 3000
			});

			<?php
			if ($this->auth->role_id() == 1 || $intruksi_obrik || $posisi_auditor == 1 || $posisi_auditor == 3) 
			{
				?>
				e.preventDefault();
				window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_obrik/<?=base64_encode($internal_id)?>");
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Mohon maaf anda tidak dapat mengakses proses input Obrik dikarenakan anda tidak diberikan intruksi oleh KT'
				});
				<?php
			}
			?>
		});	

		$('#obrik-form-intruksi').bind('click', function(e) {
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
					url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_intruksi/<?=base64_encode($internal_id)?>/<?=base64_encode(4)?>',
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
					title: 'Mohon maaf anda tidak dapat mengakses proses manage intruksi Obrik'
				});
				<?php
			}
			?>
		});	
	});	
</script>