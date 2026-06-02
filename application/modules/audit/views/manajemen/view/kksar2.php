<div class="row">
	<div class="col-12 mt-2">
		<center>
			<h6><i class="ion ion-clipboard mr-1"></i> Daftar KKSAR Setelah Tanggapan</h6>
			<hr style="border-top: 1px dashed #c1c1c1;margin: 0px;" class="mt-0 mb-2">
		</center>
	</div>
	<?php
	if ($result_kksar2) 
	{
		?>
		<div class="col-12 mb-2">
			<table class="table table-bordered table-sm">
				<tbody>
					<?php
					$no_kksar2 = 1;
					foreach ($result_kksar2 as $row_kksar2) 
					{
						$this->db->select("COUNT(*) as jumlah_komentar", false);
						$this->db->from("z_notifications");
						$this->db->where("tentang", "PENGAJUAN KKSAR2");
						$this->db->where("kategori", "KOMENTAR");
						$this->db->where("deleted", 0);
						$this->db->where("kode", $row_kksar2->id);
						$komentar = $this->db->get()->row();

						$this->db->select("COUNT(*) as jumlah_temuan", false);
						$this->db->from("z_audit_internal_kksar_temuan");
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_kksar_id", $row_kksar2->id);
						$this->db->where("deleted", 0);
						$temuan = $this->db->get()->row();

						$this->db->select("COUNT(*) as jumlah_rekomendasi", false);
						$this->db->from("z_audit_internal_kksar_rekomendasi");
						$this->db->where("internal_id", $internal_id);
						$this->db->where("internal_kksar_id", $row_kksar2->id);
						$this->db->where("deleted", 0);
						$rekomendasi = $this->db->get()->row();
						?>
						<tr>
							<td width="1%" align="center"><?=$no_kksar2++?></td>
							<td>
								<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> <?=$row_kksar2->auditor_nama?></i>
							</td>
							<?php
							if ($row_kksar2->tipe == 'UPLOAD') 
							{
								?>
								<td colspan="2">
									<i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_kksar2->file_pendukung?>" target="_blank"><?=$row_kksar2->file_pendukung?></a></i>
									<br>
									<i style="color:grey;font-size:14px"><b>Keterangan</b> : <?=$row_kksar2->keterangan?></i>
									<?php
									if ($row_kksar2->deleted == 1) 
									{
										?>
										<br>
										<br>
										<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?=$row_kksar2->auditor_nama_deleted?></i>
										<br>
										<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_kksar2->modified_on?></i>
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
							<td width="10%" align="center" title="<?=rupiah($komentar->jumlah_komentar)?> Komentar" style="cursor: pointer;" id="komentar-kksar2-<?=$row_kksar2->id?>">
								<i style="color:grey;" class="ion-ios-chatboxes-outline mr-1"> <?=rupiah($komentar->jumlah_komentar)?></i>
							</td>
							<td width="25%">
								<?php
								if ($row_kksar2->status == 0) 
								{
									echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
								}
								else if ($row_kksar2->status == 1) 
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
								else if ($row_kksar2->status == 2) 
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
								else if ($row_kksar2->status == 3) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Teknis</i>";
								}
								else if ($row_kksar2->status == 4) 
								{
									echo "<i style='font-size:14px;color:green;' class='ion-ios-pricetag-outline mr-1'> Telah Disetujui Pengendali Mutu</i>";
								}
								else if ($row_kksar2->status == 5) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak Pengendali Mutu</i>";
								}
								else if ($row_kksar2->status == 6) 
								{
									echo "<i style='font-size:14px;color:grey;' class='ion-ios-pricetag-outline mr-1'> Belum Diajukan</i>";
								}
								else if ($row_kksar2->status == 7) 
								{
									echo "<i style='font-size:14px;color:red;' class='ion-ios-pricetag-outline mr-1'> Telah Ditolak KT</i>";
								}
								else if ($row_kksar2->status == 8) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Tidak Setuju Pengendali Teknis, Diajukan ke Inspektur</i>";
								}
								else if ($row_kksar2->status == 9) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Tidak Setuju Pengendali Mutu, Diajukan ke Inspektur</i>";
								}
								else if ($row_kksar2->status == 10) 
								{
									echo "<i style='font-size:14px;color:orange;' class='ion-ios-pricetag-outline mr-1'> Telah Diajukan Ke Inspektur</i>";
								}
								else if ($row_kksar2->status == 11) 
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
											<a class="dropdown-item" id="lihat-kksar2-<?=$row_kksar2->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-eye mr-1"></i> Lihat KKSAR</a>
											<?php
											if ($akses_upload) {
												?>
												<?php
												if ($row_kksar2->status == 0 || $row_kksar2->status == 3 || $row_kksar2->status == 5 || $row_kksar2->status == 6 || $row_kksar2->status == 7) 
												{
													if ($row_kksar2->deleted == 0) 
													{
														?>
														<a class="dropdown-item" id="ubah-kksar2-<?=$row_kksar2->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-compose-outline mr-1"></i> Ubah KKSAR</a>
														<a class="dropdown-item" id="ajukan-kksar2-<?=$row_kksar2->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-exit mr-1"></i> Ajukan KKSAR</a>
														<?php
													}
												}
												?>
												<?php
												if ($row_kksar2->status == 1 || $row_kksar2->status == 2 || $row_kksar2->status == 8 || $row_kksar2->status == 9 || $row_kksar2->status == 10) 
												{
													if ($row_kksar2->deleted == 0) 
													{
														?>
														<a class="dropdown-item" id="approval-kksar2-<?=$row_kksar2->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval KKSAR</a>
														<?php
													}
												}
												?>
												<?php
												if ($row_kksar2->tipe == 'UPLOAD') 
												{
													?>
													<a class="dropdown-item" id="download-kksar2-<?=$row_kksar2->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-download-outline mr-1"></i> Download</a>
													<?php
													if ($row_kksar2->status == 0 || $row_kksar2->status == 3 || $row_kksar2->status == 5 || $row_kksar2->status == 7) 
													{
														if ($row_kksar2->deleted == 0) 
														{
															?>
															<a class="dropdown-item" id="hapus-kksar2-<?=$row_kksar2->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-trash-outline mr-1"></i> Hapus</a>
															<?php
														}
													}
													?>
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
								$('#lihat-kksar2-<?=$row_kksar2->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar2->id)?>/<?=base64_encode('lihat')?>");
								});	
								$('#ubah-kksar2-<?=$row_kksar2->id?>').bind('click', function(e) {
									e.preventDefault();
									<?php
									if ($row_kksar2->tipe == 'INPUT') 
									{
										?>
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_edit/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar2->kategori)?>/<?=base64_encode($row_kksar2->id)?>");
										<?php
									}
									else
									{
										?>
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_upload/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar2->kategori)?>/<?=base64_encode($row_kksar2->id)?>");
										<?php
									}
									?>
								});	
								$('#ajukan-kksar2-<?=$row_kksar2->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar2->id)?>/<?=base64_encode('manage')?>");
								});	
								$('#approval-kksar2-<?=$row_kksar2->id?>').bind('click', function(e) {
									e.preventDefault();
									window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar2->id)?>/<?=base64_encode('approval')?>");
								});	
								$('#cetak-kksar2-<?=$row_kksar2->id?>').bind('click', function(e) {
									e.preventDefault();
									window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_cetak/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar2->id)?>","_blank");
								});	
								$('#download-kksar2-<?=$row_kksar2->id?>').bind('click', function(e) {
									e.preventDefault();
									window.open("<?=base_url().'uploads/lampiran/'.$row_kksar2->file_pendukung?>","_blank");
								});
								$('#hapus-kksar2-<?=$row_kksar2->id?>').bind('click', function(e) {
									var setuju = confirm('Apakah anda yakin akan menghapus lampiran <?=$row_kksar2->file_pendukung?>?');
									if(setuju==true)
									{
										window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_hapus/<?=base64_encode($internal_id)?>/<?=base64_encode($row_kksar2->id)?>");
									}
								});
								$('#komentar-kksar2-<?=$row_kksar2->id?>').bind('click', function(e) {
									$.ajax({
										url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_komentar/<?=base64_encode('PENGAJUAN KKSAR2')?>/<?=base64_encode($row_kksar2->id)?>',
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
		if ($result_temuan2) 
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
						// $this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
						$this->db->where("a.internal_id", $internal_id);
						$this->db->where("a.internal_kksar_temuan_id", 0);
						$this->db->where("a.deleted", 0);
						// $this->db->where("b.kategori", 2);
						$tanggapan_upload = $this->db->get()->row();
						$jumlah_tanggapan_upload = $tanggapan_upload->jumlah_tanggapan;
						foreach ($result_temuan2 as $row_temuan) 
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
							$this->db->where("b.kategori", 2);
							$tanggapan = $this->db->get()->row();

							$this->db->select("COUNT(a.id) as jumlah_rtl", false);
							$this->db->from("z_audit_internal_kksar_rtl a");
							$this->db->join("z_audit_internal_kksar b","a.internal_kksar_id = b.id","LEFT");
							$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
							$this->db->where("a.deleted", 0);
							$this->db->where("b.kategori", 2);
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
		<div class="col-12 mb-2">
			<a class="btn btn-app" id="kksar2-form-input" style="width: 100%;margin: 0px;">
				<i class="fas fa-download"></i> Tambah KKSAR Berdasarkan Data Sebelumnya
			</a>
		</div>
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
		$('#kksar2-form-input').bind('click', function(e) {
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
				var setuju = confirm('Apakah anda yakin data KKSAR sebelumnya sudah benar?');
				if(setuju==true)
				{
					window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_reinput/<?=base64_encode($internal_id)?>/<?=base64_encode('2')?>");
				}
				<?php
			}
			else
			{
				?>
				Toast.fire({
					icon: 'error',
					title: 'Mohon maaf anda tidak dapat mengakses proses input KKSAR sesudah tanggapan'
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