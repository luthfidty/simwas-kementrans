<style type="text/css">
	.nav-tabs .nav-item.show .nav-link,
	.nav-tabs .nav-link.active {
		color: #dc3545;
		background-color: #fff;
		border-color: #dee2e6 #dee2e6 #fff;
	}

	a {
		color: #c7c7c7;
		text-decoration: none;
		background-color: transparent;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?= $toolbar_title ?></h3>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<table class="table table-sm" style="font-size: 14px;">
									<tr>
										<th width="15%">Nomor Surat Tugas</th>
										<td width="1%">:</td>
										<td><?= $surat_tugas->nomor ?></td>
									</tr>
									<?php
									if (trim($header->menimbang) != '') {
									?>
										<tr>
											<th width="15%">Menimbang</th>
											<td width="1%">:</td>
											<td><?= $header->menimbang ?></td>
										</tr>
									<?php
									}
									if ($header->tugas != '') {
									?>
										<tr>
											<th width="15%">Tugas</th>
											<td width="1%">:</td>
											<td><?= $header->tugas ?></td>
										</tr>
									<?php
									}
									?>
									<tr>
										<th width="15%">Tanggal Pelaksanaan</th>
										<td width="1%">:</td>
										<td><?= tanggal($header->start_date) ?> s/d <?= tanggal($header->end_date) ?></td>
									</tr>
								</table>
							</div>
						</div>
						<?php
						if ($kksar->tipe == 'INPUT') {
							if ($temuan) {
						?>
								<div class="form-group row mb-0">
									<div class="col-sm-12">
										<div class="card card-danger card-outline card-outline-tabs">
											<div class="card-header p-0 border-bottom-0">
												<ul class="nav nav-tabs" id="textArea" role="tablist">
													<?php
													$no_temuan = 1;
													foreach ($temuan as $row_temuan) {
														if ($no_temuan == 1) {
															$seleted = 'true';
															$active  = 'active';
														} else {
															$seleted = 'false';
															$active  = '';
														}
													?>
														<li class="nav-item">
															<a class="nav-link <?= $active ?>" id="temuan-<?= $row_temuan->id ?>-tab" data-toggle="pill" href="#temuan-<?= $row_temuan->id ?>" role="tab" aria-controls="temuan-<?= $row_temuan->id ?>" aria-selected="<?= $seleted ?>" style="font-weight: 800;">Temuan <?= $no_temuan++ ?></a>
														</li>
													<?php
													}
													?>
												</ul>
											</div>
											<div class="card-body">
												<div class="tab-content" id="textAreaContent">
													<?php
													$no_temuan = 1;
													foreach ($temuan as $row_temuan) {
														if ($no_temuan == 1) {
															$fade = 'tab-pane fade show active';
														} else {
															$fade = 'tab-pane fade';
														}

														$this->db->select("a.*, b.nama as auditor_nama", false);
														$this->db->from("z_audit_internal_lampiran a");
														$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
														$this->db->where("a.kategori", "KKSAR LAMPIRAN");
														$this->db->where("a.kode", $row_temuan->id);
														$this->db->where("a.deleted", 0);
														$lampiran = $this->db->get()->result();

														$no_temuan++;
													?>
														<div class="<?= $fade ?>" id="temuan-<?= $row_temuan->id ?>" role="tabpanel" aria-labelledby="temuan-<?= $row_temuan->id ?>-tab">
															<div class="form-group row">
																<div class="col-sm-12">
																	<table class="table table-sm" style="font-size: 14px;">
																		<?php
																		if ($kksar->kategori == 3) {
																		?>
																			<tr>
																				<th width="15%">Database TL</th>
																				<td width="1%">:</td>
																				<td>
																					<?php
																					if ($row_temuan->database_tl == 0) {
																						echo "<span class='badge badge-danger'>TIDAK</span>";
																					} else {
																						echo "<span class='badge badge-success'>YA</span>";
																					}
																					?>
																				</td>
																			</tr>
																		<?php
																		}
																		?>
																		<tr>
																			<th width="15%">Judul Temuan</th>
																			<td width="1%">:</td>
																			<td><?= $row_temuan->judul_temuan ?></td>
																		</tr>
																		<?php
																		if ($row_temuan->kondisi != '') {
																		?>
																			<tr>
																				<th>Kondisi</th>
																				<td width="1%">:</td>
																				<td><?= $row_temuan->kondisi ?></td>
																			</tr>
																		<?php
																		}
																		?>
																		<?php
																		if ($row_temuan->kriteria != '') {
																		?>
																			<tr>
																				<th>Kriteria</th>
																				<td width="1%">:</td>
																				<td><?= $row_temuan->kriteria ?></td>
																			</tr>
																		<?php
																		}
																		?>
																		<?php
																		if ($row_temuan->sebab != '') {
																		?>
																			<tr>
																				<th>Sebab</th>
																				<td width="1%">:</td>
																				<td><?= $row_temuan->sebab ?></td>
																			</tr>
																		<?php
																		}
																		?>
																		<?php
																		if ($row_temuan->akibat != '') {
																		?>
																			<tr>
																				<th>Akibat</th>
																				<td width="1%">:</td>
																				<td><?= $row_temuan->akibat ?></td>
																			</tr>
																		<?php
																		}
																		?>
																		<?php
																		if ($kksar->kategori == 2 || $kksar->kategori == 3) {
																		?>
																			<tr>
																				<th width="15%">Nilai Temuan</th>
																				<td width="1%">:</td>
																				<?php
																				if ($kksar->kategori == 3) {
																				?>
																					<td>
																						<table class="table table-bordered table-sm" style="font-size: 14px;">
																							<thead>
																								<tr>
																									<th>No.</th>
																									<th>Satuan Kerja</th>
																									<th>Nilai</th>
																								</tr>
																							</thead>
																							<tbody>
																								<?php
																								$this->db->select("a.*, b.nama as satker_nama", false);
																								$this->db->from("z_audit_internal_kksar_satker a");
																								$this->db->join("z_manajemen_auditee b", "a.satker_id = b.id", "LEFT");
																								$this->db->where("a.internal_id", $internal_id);
																								$this->db->where("a.internal_kksar_id", $internal_kksar_id);
																								$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
																								$this->db->where("a.deleted", 0);
																								$satker = $this->db->get()->result();

																								$no_satker = 1;
																								$tnilaitemuan = 0;
																								foreach ($satker as $row_satker) {
																									$tnilaitemuan += $row_satker->nilai;
																								?>
																									<tr>
																										<td align="center" width="1%"><?= $no_satker++ ?></td>
																										<td><?= $row_satker->satker_nama ?></td>
																										<td align="right" width="20%"><?= rupiah($row_satker->nilai) ?></td>
																									</tr>
																								<?php
																								}
																								?>
																							</tbody>
																							<tfoot>
																								<tr>
																									<td colspan="2" align="center">Total</td>
																									<td align="right"><?= rupiah($tnilaitemuan) ?></td>
																								</tr>
																							</tfoot>
																						</table>
																					</td>
																				<?php
																				} else {
																				?>
																					<td><?= rupiah($row_temuan->nilai_temuan) ?></td>
																				<?php
																				}
																				?>
																			</tr>
																		<?php
																		}
																		?>
																		<tr>
																			<th>Rekomendasi</th>
																			<td width="1%">:</td>
																			<td>
																				<table class="table table-bordered table-sm" style="font-size: 14px;">
																					<thead>
																						<tr>
																							<th>No.</th>
																							<?php
																							if ($kksar->kategori == 3) {
																							?>
																								<th>Satuan Kerja</th>
																							<?php
																							}
																							?>
																							<th>Rekomendasi</th>
																							<?php
																							if ($kksar->kategori == 3 || $kksar->kategori == 2) {
																							?>
																								<th>Nilai Rekomendasi</th>
																							<?php
																							}
																							?>
																						</tr>
																					</thead>
																					<tbody>
																						<?php
																						$this->db->select("a.*, b.nama as satker_nama", false);
																						$this->db->from("z_audit_internal_kksar_rekomendasi a");
																						$this->db->join("z_manajemen_auditee b", "a.satker_id = b.id", "LEFT");
																						$this->db->where("a.internal_id", $internal_id);
																						$this->db->where("a.internal_kksar_id", $internal_kksar_id);
																						$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
																						$this->db->where("a.deleted", 0);
																						$rekomendasi = $this->db->get()->result();

																						$no_rekomendasi = 1;
																						$tnilairekomendasi = 0;
																						foreach ($rekomendasi as $row_rekomendasi) {
																							$tnilairekomendasi += $row_rekomendasi->nilai_rekomendasi;
																						?>
																							<tr>
																								<td align="center" width="1%"><?= $no_rekomendasi++ ?></td>
																								<?php
																								if ($kksar->kategori == 3) {
																								?>
																									<td><?= $row_rekomendasi->satker_nama ?></td>
																								<?php
																								}
																								?>
																								<td><?= $row_rekomendasi->rekomendasi ?></td>
																								<?php
																								if ($kksar->kategori == 3 || $kksar->kategori == 2) {
																								?>
																									<td align="right" width="20%"><?= rupiah($row_rekomendasi->nilai_rekomendasi) ?></td>
																								<?php
																								}
																								?>
																							</tr>
																						<?php
																						}
																						?>
																					</tbody>
																					<?php
																					if ($kksar->kategori == 3) {
																					?>
																						<tfoot>
																							<tr>
																								<td colspan="3" align="center">Total</td>
																								<td align="right"><?= rupiah($tnilairekomendasi) ?></td>
																							</tr>
																						</tfoot>
																					<?php
																					} else if ($kksar->kategori == 2) {
																					?>
																						<tfoot>
																							<tr>
																								<td colspan="2" align="center">Total</td>
																								<td align="right"><?= rupiah($tnilairekomendasi) ?></td>
																							</tr>
																						</tfoot>
																					<?php
																					}
																					?>
																				</table>
																			</td>
																		</tr>

																		<tr>
																			<th>File Pendukung</th>
																			<td width="1%">:</td>
																			<td>
																				<button id="upload-file-<?= $row_temuan->id ?>" type="button" class="btn btn-default btn-sm" title="Upload File Pendukung" style="width: 100%;"><i class="ion-ios-cloud-upload-outline"></i> Upload File Pendukung</button>
																				<br>
																				<?php
																				if ($lampiran) {
																				?>
																					<table class="table table-bordered table-sm" style="font-size: 14px;">
																						<?php
																						$no_lampiran = 1;
																						foreach ($lampiran as $row_lampiran) {
																						?>
																							<tr>
																								<td align="center" width="1%"><?= $no_lampiran++ ?></td>
																								<td width="25%">
																									<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> Upload by <?= $row_lampiran->auditor_nama ?></i>
																									<br>
																									<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?= $row_lampiran->created_on ?></i>
																								</td>
																								<td>
																									<i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?= base_url() . 'uploads/lampiran/' . $row_lampiran->file_pendukung ?>" target="_blank" style="color: blue;"><?= $row_lampiran->file_pendukung ?></a></i>
																									<br>
																									<i style="color:grey;font-size:14px"><b>Keterangan</b> : <?= $row_lampiran->keterangan ?></i>
																								</td>
																								<?php
																								if ($tipe != 'lihat') {
																									if ($row_lampiran->deleted != 1) {
																										if ($row_lampiran->created_by == $this->auth->user_id()) {
																								?>
																											<td align="center" style="vertical-align: middle;" width="10%">
																												<a class="btn btn-default btn-sm" id="edit-lampiran-<?= $row_lampiran->id ?>" style="cursor: pointer;" title="Ubah File Pendukung"><i class="ion-edit mr-1 ml-1"></i></a>
																												<a class="btn btn-default btn-sm" id="hapus-lampiran-<?= $row_lampiran->id ?>" style="cursor: pointer;" title="Hapus File Pendukung"><i class="ion-ios-trash-outline mr-1 ml-1"></i></a>
																											</td>
																								<?php
																										}
																									}
																								}
																								?>
																							</tr>
																							<script type="text/javascript">
																								$('#edit-lampiran-<?= $row_lampiran->id ?>').bind('click', function(e) {
																									e.preventDefault();
																									$.ajax({
																										url: '<?php echo site_url(); ?>audit/manajemen/pelaksanaan_detail_kksar_upload_lampiran/<?= base64_encode($internal_id) ?>/<?= base64_encode($internal_kksar_id) ?>/<?= base64_encode($row_temuan->id) ?>/<?= base64_encode($row_lampiran->id) ?>',
																										dataType: 'html',
																										beforeSend: function() {
																											$.blockUI({
																												css: {
																													border: 'none',
																													backgroundColor: '#000',
																													'-webkit-border-radius': '10px',
																													'-moz-border-radius': '10px',
																													opacity: .5,
																													color: '#fff'
																												}
																											});
																										},
																										success: function(data) {
																											setTimeout(function() {
																												$.unblockUI();
																												$('#activator').html(data);
																											}, 500);
																										}
																									});
																								});
																								$('#hapus-lampiran-<?= $row_lampiran->id ?>').bind('click', function(e) {
																									var setuju = confirm('Apakah anda yakin akan menghapus lampiran ini?');
																									if (setuju == true) {
																										window.location.replace("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_detail_kksar_hapus_lampiran/<?= base64_encode($internal_id) ?>/<?= base64_encode($internal_kksar_id) ?>/<?= base64_encode($row_lampiran->id) ?>");
																									}
																								});
																							</script>
																						<?php
																						}
																						?>
																					</table>
																				<?php
																				}
																				?>
																			</td>
																		</tr>

																		<script type="text/javascript">
																			$('#upload-file-<?= $row_temuan->id ?>').bind('click', function(e) {
																				e.preventDefault();
																				$.ajax({
																					url: '<?php echo site_url(); ?>audit/manajemen/pelaksanaan_detail_kksar_upload_lampiran/<?= base64_encode($internal_id) ?>/<?= base64_encode($internal_kksar_id) ?>/<?= base64_encode($row_temuan->id) ?>',
																					dataType: 'html',
																					beforeSend: function() {
																						$.blockUI({
																							css: {
																								border: 'none',
																								backgroundColor: '#000',
																								'-webkit-border-radius': '10px',
																								'-moz-border-radius': '10px',
																								opacity: .5,
																								color: '#fff'
																							}
																						});
																					},
																					success: function(data) {
																						setTimeout(function() {
																							$.unblockUI();
																							$('#activator').html(data);
																						}, 500);
																					}
																				});
																			});
																		</script>

																		<?php
																		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
																		$this->db->from("z_audit_internal_kksar_tanggapan a");
																		$this->db->join("users b", "a.created_by = b.id", "LEFT");
																		$this->db->join("users c", "a.modified_by = c.id", "LEFT");
																		$this->db->join("z_audit_internal_kksar d", "a.internal_kksar_id = d.id", "LEFT");
																		$this->db->where("a.internal_id", $internal_id);
																		$this->db->where("a.internal_kksar_id", $internal_kksar_id);
																		$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
																		$this->db->order_by("a.id", "DESC");
																		$result_tanggapan = $this->db->get()->result();

																		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
																		$this->db->from("z_audit_internal_kksar_tanggapan a");
																		$this->db->join("users b", "a.created_by = b.id", "LEFT");
																		$this->db->join("users c", "a.modified_by = c.id", "LEFT");
																		$this->db->join("z_audit_internal_kksar d", "a.internal_kksar_id = d.id", "LEFT");
																		$this->db->where("a.internal_id", $internal_id);
																		$this->db->where("a.internal_kksar_id", $internal_kksar_id);
																		$this->db->where("a.internal_kksar_temuan_id", 0);
																		$this->db->order_by("a.id", "DESC");
																		$result_tanggapan_upload = $this->db->get()->result();
																		if ($result_tanggapan) {
																		?>
																			<tr>
																				<th>Tanggapan</th>
																				<td width="1%">:</td>
																				<td>
																					<table class="table table-bordered table-sm" style="font-size: 14px;">
																						<thead>
																							<tr>
																								<th>No</th>
																								<th>Created By</th>
																								<th>Tanggapan Input</th>
																								<th>Status</th>
																							</tr>
																						</thead>
																						<tbody>
																							<?php
																							$no_tanggapan = 1;
																							foreach ($result_tanggapan as $row_tanggapan) {
																								if ($row_tanggapan->tipe == 'INPUT') {
																							?>
																									<tr>
																										<td width="1%" align="center"><?= $no_tanggapan++ ?></td>
																										<td width="30%">
																											<i style="color:grey;" class="ion-android-person mr-1"> Insert by <?= $row_tanggapan->auditor_nama ?></i>
																											<br>
																											<i style="color:green;" class="ion-calendar mr-1"><b> On</b> <?= $row_tanggapan->created_on ?></i>
																										</td>
																										<td>
																											<i style="color:grey;"><?= $row_tanggapan->keterangan ?></i>
																											<?php
																											if ($row_tanggapan->deleted == 1) {
																											?>
																												<br>
																												<br>
																												<i style="color:red;" class="ion-ios-close mr-1"><b> Deleted</b> by <?= $row_tanggapan->auditor_nama_deleted ?></i>
																												<br>
																												<i style="color:red;" class="ion-calendar mr-1"><b> On</b> <?= $row_tanggapan->modified_on ?></i>
																											<?php
																											}
																											?>
																										</td>
																										<td width="10%" align="center">
																											<?php
																											if ($row_tanggapan->status == 0) {
																												echo '<span style="color:orange;"><i class="ion ion-clipboard mr-1"></i> Draft</span>';
																											} else {
																												echo '<span style="color:green;"><i class="ion-android-send"></i> Terkirim</span>';
																											}
																											?>
																										</td>
																									</tr>
																							<?php
																								}
																							}
																							?>
																						</tbody>
																					</table>

																					<table class="table table-bordered table-sm" style="font-size: 14px;">
																						<thead>
																							<tr>
																								<th>No</th>
																								<th>Upload By</th>
																								<th>Tanggapan Upload</th>
																								<th>Status</th>
																							</tr>
																						</thead>
																						<tbody>
																							<?php
																							$no_tanggapan_upload = 1;
																							foreach ($result_tanggapan_upload as $row_tanggapan_upload) {
																								if ($row_tanggapan_upload->tipe == 'UPLOAD') {
																							?>
																									<tr>
																										<td width="1%" align="center"><?= $no_tanggapan_upload++ ?></td>
																										<td width="30%">
																											<i style="color:grey;" class="ion-android-person mr-1"> Insert by <?= $row_tanggapan_upload->auditor_nama ?></i>
																											<br>
																											<i style="color:green;" class="ion-calendar mr-1"><b> On</b> <?= $row_tanggapan_upload->created_on ?></i>
																										</td>
																										<td>
																											<i style="color:grey;" class="ion-android-attach mr-1"> <a href="<?= base_url() . 'uploads/lampiran/' . $row_tanggapan_upload->file_pendukung ?>" target="_blank" style="color: blue;"><?= $row_tanggapan_upload->file_pendukung ?></a></i>
																											<br>
																											<i style="color:grey;"><b>Keterangan</b> : <?= $row_tanggapan_upload->keterangan ?></i>
																											<?php
																											if ($row_tanggapan_upload->deleted == 1) {
																											?>
																												<br>
																												<br>
																												<i style="color:red;" class="ion-ios-close mr-1"><b> Deleted</b> by <?= $row_tanggapan_upload->auditor_nama_deleted ?></i>
																												<br>
																												<i style="color:red;" class="ion-calendar mr-1"><b> On</b> <?= $row_tanggapan_upload->modified_on ?></i>
																											<?php
																											}
																											?>
																										</td>
																										<td width="10%" align="center">
																											<?php
																											if ($row_tanggapan_upload->status == 0) {
																												echo '<span style="color:orange;"><i class="ion ion-clipboard mr-1"></i> Draft</span>';
																											} else {
																												echo '<span style="color:green;"><i class="ion-android-send"></i> Terkirim</span>';
																											}
																											?>
																										</td>
																									</tr>
																							<?php
																								}
																							}
																							?>
																						</tbody>
																					</table>
																				</td>
																			</tr>
																		<?php
																		}
																		?>

																		<?php
																		$this->db->select("a.*, b.display_name as auditor_nama, c.display_name as auditor_nama_deleted", false);
																		$this->db->from("z_audit_internal_kksar_rtl a");
																		$this->db->join("users b", "a.created_by = b.id", "LEFT");
																		$this->db->join("users c", "a.modified_by = c.id", "LEFT");
																		$this->db->join("z_audit_internal_kksar d", "a.internal_kksar_id = d.id", "LEFT");
																		$this->db->where("a.internal_id", $internal_id);
																		$this->db->where("a.internal_kksar_id", $internal_kksar_id);
																		$this->db->where("a.internal_kksar_temuan_id", $row_temuan->id);
																		$this->db->order_by("a.id", "DESC");
																		$result_rtl = $this->db->get()->result();
																		if ($result_rtl) {
																		?>
																			<tr>
																				<th>Rencana TL</th>
																				<td width="1%">:</td>
																				<td>
																					<table class="table table-bordered table-sm" style="font-size: 14px;">
																						<thead>
																							<tr>
																								<th>No</th>
																								<th>Created By</th>
																								<th>Uraian TL</th>
																								<th>PIC</th>
																								<th>Deadline</th>
																								<th>Status</th>
																							</tr>
																						</thead>
																						<tbody>
																							<?php
																							$no_rtl = 1;
																							foreach ($result_rtl as $row_rtl) {
																							?>
																								<tr>
																									<td width="1%" align="center"><?= $no_rtl++ ?></td>
																									<td width="30%">
																										<i style="color:grey;" class="ion-android-person mr-1"> Insert by <?= $row_rtl->auditor_nama ?></i>
																										<br>
																										<i style="color:green;" class="ion-calendar mr-1"><b> On</b> <?= $row_rtl->created_on ?></i>
																									</td>
																									<td>
																										<i style="color:grey;"><?= $row_rtl->uraian ?></i>
																										<?php
																										if ($row_rtl->deleted == 1) {
																										?>
																											<br>
																											<br>
																											<i style="color:red;" class="ion-ios-close mr-1"><b> Deleted</b> by <?= $row_rtl->auditor_nama_deleted ?></i>
																											<br>
																											<i style="color:red;" class="ion-calendar mr-1"><b> On</b> <?= $row_rtl->modified_on ?></i>
																										<?php
																										}
																										?>
																									</td>
																									<td><i style="color:grey;"><?= $row_rtl->pic ?></i></td>
																									<td>
																										<i style="color:grey;"><?= tanggal($row_rtl->deadline) ?></i>
																										<br>
																										<?php
																										$time = date('Y-m-d');
																										$durasi_rtl = (strtotime($row_rtl->deadline) - strtotime($time));
																										date_default_timezone_set("Asia/Jakarta");
																										$a = floor($durasi_rtl / 86400);
																										if ($a) {
																										?>
																											<i style="color:red;font-size:12px" class="fas fa-clock"> <?= $a ?> Hari lagi</i>
																										<?php
																										}
																										?>
																									</td>
																									<td width="10%" align="center">
																										<?php
																										if ($row_rtl->status == 0) {
																											echo '<span style="color:orange;"><i class="ion ion-clipboard mr-1"></i> Draft</span>';
																										} else {
																											echo '<span style="color:green;"><i class="ion-android-send"></i> Terkirim</span>';
																										}
																										?>
																									</td>
																								</tr>
																							<?php
																							}
																							?>
																						</tbody>
																					</table>
																				</td>
																			</tr>

																		<?php
																		}
																		?>
																	</table>
																</div>
															</div>
														</div>
														<script type="text/javascript">
															var oTable;
															$(document).ready(function() {
																oTable = $("#datatable-<?= $row_temuan->id ?>").dataTable();
															});
														</script>
													<?php
													}
													?>
												</div>
											</div>
										</div>
									</div>
								</div>
							<?php
							}
						} else {
							?>
							<div class="form-group row">
								<div class="col-sm-12">
									<table class="table">
										<tr>
											<th width="15%">File Pendukung</th>
											<td width="1%">:</td>
											<td><i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?= base_url() . 'uploads/lampiran/' . $kksar->file_pendukung ?>" target="_blank" style="color: blue;"><?= $kksar->file_pendukung ?></a></i></td>
										</tr>
										<tr>
											<th width="15%">Keterangan</th>
											<td width="1%">:</td>
											<td><?= $kksar->keterangan ?></td>
										</tr>
									</table>
								</div>
							</div>
						<?php
						}
						?>

						<?php
						if ($kksar->kategori != 3) {
						?>
							<div class="form-group row mb-0">
								<div class="col-sm-12">
									<div class="card direct-chat direct-chat-primary">
										<div class="card-header">
											<h3 class="card-title"><i class="ion-share mr-1"></i> List Koreksi KKSAR</h3>
											<div class="card-tools">
												<button type="button" class="btn btn-tool" data-card-widget="collapse">
													<i class="fas fa-minus"></i>
												</button>
											</div>
										</div>
										<div class="card-body">
											<table class="table table-sm">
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
													if ($lampiran_koreksi) {
														$no_koreksi = 1;
														foreach ($lampiran_koreksi as $row_koreksi) {
													?>
															<tr>
																<td width="1%" align="center"><?= $no_koreksi++ ?></td>
																<td width="30%">
																	<i style="font-size:14px" class="ion-android-person mr-1"> Upload by <?= $row_koreksi->auditor_nama ?></i>
																	<br>
																	<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?= $row_koreksi->created_on ?></i>
																</td>
																<td>
																	<i style="font-size:14px" class="ion-android-attach mr-1"> <a href="<?= base_url() . 'uploads/lampiran/' . $row_koreksi->file_pendukung ?>" target="_blank" style="color: blue;"><?= $row_koreksi->file_pendukung ?></a></i>
																	<br>
																	<i style="font-size:14px"><b>Keterangan</b> : <?= $row_koreksi->keterangan ?></i>
																	<?php
																	if ($row_koreksi->deleted == 1) {
																	?>
																		<br>
																		<br>
																		<i style="color:red;font-size:14px" class="ion-ios-close mr-1"><b> Deleted</b> by <?= $row_koreksi->auditor_nama_deleted ?></i>
																		<br>
																		<i style="color:red;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?= $row_koreksi->modified_on ?></i>
																	<?php
																	}
																	?>
																	<br>
																</td>
																<td width="10%" align="center">
																	<?php
																	if ($tipe != 'lihat') {
																		if ($row_koreksi->deleted != 1) {
																			if ($row_koreksi->created_by == $this->auth->user_id()) {
																	?>
																				<a class="btn btn-default btn-sm" id="ubah-koreksi-<?= $row_koreksi->id ?>" style="cursor: pointer;" title="Ubah Koreksi"><i class="ion-edit"></i></a>
																				<a class="btn btn-default btn-sm" id="hapus-koreksi-<?= $row_koreksi->id ?>" style="cursor: pointer;" title="Hapus Koreksi"><i class="ion-ios-trash-outline mr-1 ml-1"></i></a>
																	<?php
																			}
																		}
																	}
																	?>
																</td>
															</tr>
															<script type="text/javascript">
																$('#ubah-koreksi-<?= $row_koreksi->id ?>').bind('click', function(e) {
																	e.preventDefault();
																	$.ajax({
																		url: '<?php echo site_url(); ?>audit/manajemen/pelaksanaan_detail_kksar_upload_koreksi/<?= base64_encode($internal_id) ?>/<?= base64_encode($internal_kksar_id) ?>/<?= base64_encode($row_koreksi->id) ?>',
																		dataType: 'html',
																		beforeSend: function() {
																			$.blockUI({
																				css: {
																					border: 'none',
																					backgroundColor: '#000',
																					'-webkit-border-radius': '10px',
																					'-moz-border-radius': '10px',
																					opacity: .5,
																					color: '#fff'
																				}
																			});
																		},
																		success: function(data) {
																			setTimeout(function() {
																				$.unblockUI();
																				$('#activator').html(data);
																			}, 500);
																		}
																	});
																});
																$('#hapus-koreksi-<?= $row_koreksi->id ?>').bind('click', function(e) {
																	var setuju = confirm('Apakah anda yakin akan menghapus koreksi ini?');
																	if (setuju == true) {
																		window.location.replace("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_detail_kksar_hapus_koreksi/<?= base64_encode($internal_id) ?>/<?= base64_encode($internal_kksar_id) ?>/<?= base64_encode($row_koreksi->id) ?>");
																	}
																});
															</script>
														<?php
														}
													} else {
														?>
														<tr>
															<td colspan="4">
																<center>
																	<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data koreksi belum tersedia</h6>
																</center>
															</td>
														</tr>
													<?php
													}
													?>
												</tbody>
												<?php
												if ($tipe != 'lihat') {
													if ($kksar->status == 1 || $kksar->status == 2 || $kksar->status == 4 || $kksar->status == 6) {
												?>
														<tfoot>
															<tr>
																<td colspan="4">
																	<a class="btn btn-app" id="kksar-koreksi-upload" style="width: 100%;margin: 0px;">
																		<i class="fas fa-upload"></i> Upload Koreksi KKSAR
																	</a>
																</td>
															</tr>
														</tfoot>
												<?php
													}
												}
												?>
											</table>
										</div>
									</div>
								</div>
							</div>
						<?php
						}
						?>

						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<div class="card direct-chat direct-chat-primary">
									<div class="card-header">
										<h3 class="card-title"><i class="ion-ios-chatboxes-outline mr-1"></i> List Komentar</h3>
										<div class="card-tools">
											<span data-toggle="tooltip" title="3 New Messages" class="badge badge-primary"><?= $komentar->jumlah_komentar ?></span>
											<button type="button" class="btn btn-tool" data-card-widget="collapse">
												<i class="fas fa-minus"></i>
											</button>
										</div>
									</div>
									<div class="card-body">
										<div class="direct-chat-messages" style="max-height: 250px;height: auto;">
											<?php
											if ($komentar_result) {
												foreach ($komentar_result as $row) {
													if ($row->created_by == $this->auth->user_id()) {
														$position  = 'right';
														$position2 = 'right';
														$position3 = 'left';
													} else {
														$position  = '';
														$position2 = 'left';
														$position3 = 'right';
													}

													$exOn  = explode(" ", $row->created_on);
													$exJam = explode(":", $exOn[1]);

													if ($exJam[0] <= 12) {
														$time_format = 'AM';
													} else {
														$time_format = 'PM';
													}

													if ($row->foto != '') {
														$foto = $row->foto;
													} else {
														$foto = base_url() . '/assets/simwas-assets/dist/img/user2-160x160.jpg';
													}

													if ($row->nama != '') {
														$sender_name = $row->nama;
													} else {
														$sender_name = $row->display_name;
													}
											?>
													<div class="direct-chat-msg <?= $position ?>">
														<div class="direct-chat-infos clearfix">
															<span class="direct-chat-name float-<?= $position2 ?>"><?= $sender_name ?></span>
															<span class="direct-chat-timestamp float-<?= $position3 ?>"><?= tanggal($row->created_on) ?> <?= $exJam[0] ?> : <?= $exJam[1] ?> <?= $time_format ?></span>
														</div>
														<img class="direct-chat-img" src="<?= $foto ?>" alt="message user image">
														<div class="direct-chat-text">
															<?= $row->message ?>
														</div>
													</div>
												<?php
												}
											} else {
												?>
												<center>
													<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data komentar tidak tersedia :(</h6>
												</center>
											<?php
											}
											?>
										</div>
									</div>
								</div>
							</div>
						</div>

						<?php
						if ($tipe != 'lihat') {
							if ($kksar->status != 11) {
						?>
								<div class="form-group row">
									<label class="col-sm-2 col-form-label">Isi Komentar :</label>
									<div class="col-sm-12">
										<textarea type="text" rows="4" class="form-control" name="komentar" id="komentar" placeholder="Komentar"></textarea>
										<input type="hidden" name="internal_id" value="<?= $internal_id ?>">
										<input type="hidden" name="internal_kksar_id" value="<?= $internal_kksar_id ?>">
										<input type="hidden" name="created_by" value="<?= $kksar->created_by ?>">
										<input type="hidden" name="kategori" value="<?= $kksar->kategori ?>">
									</div>
								</div>
						<?php
							}
						}
						?>

						<?php
						if ($tipe != 'lihat') {
							if ($kksar->status == 0) {
								if ($kksar->kategori == 2) {
									if ($posisi_auditor == 1 || $this->auth->role_id() == 1) {
						?>
										<div class="form-group row">
											<div class="col-sm-4">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
											</div>
											<div class="col-sm-4">
												<button type="button" id="ubah_kksar" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah KKSAR</button>
											</div>
											<div class="col-sm-4">
												<?php
												if ($cek_posisi_dalnis) {
												?>
													<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Teknis?');" type="submit" name="ajukan_kt" value="ajukan_kt" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Teknis</button>
												<?php
												} else {
												?>
													<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Mutu?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Mutu</button>
												<?php
												}
												?>
											</div>
										</div>
									<?php
									} else {
									?>
										<div class="form-group row">
											<div class="col-sm-12">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
											</div>
										</div>
									<?php
									}
								} else {
									if ($posisi_auditor == 1 || $this->auth->role_id() == 1 || $intruksi_kksar1) {
									?>
										<div class="form-group row">
											<div class="col-sm-4">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
											</div>
											<div class="col-sm-4">
												<button type="button" id="ubah_kksar" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah KKSAR</button>
											</div>
											<?php
											if ($kksar->kategori == 3) {
											?>
												<div class="col-sm-4">
													<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Inspektur?');" type="submit" name="ajukan_inspektur" value="ajukan_inspektur" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Inspektur</button>
												</div>
											<?php
											} else {
											?>
												<div class="col-sm-4">
													<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Ketua Tim?');" type="submit" name="ajukan" value="ajukan" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Ketua Tim</button>
												</div>
											<?php
											}
											?>

										</div>
									<?php
									} else {
									?>
										<div class="form-group row">
											<div class="col-sm-12">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
											</div>
										</div>
								<?php
									}
								}
								?>
								<?php
							} else if ($kksar->status == 6) {
								if ($kksar->kategori == 2) {
									if ($posisi_auditor == 1 || $this->auth->role_id() == 1) {
								?>
										<div class="form-group row">
											<div class="col-sm-4">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
											</div>
											<div class="col-sm-4">
												<button type="button" id="ubah_kksar" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah KKSAR</button>
											</div>
											<div class="col-sm-4">
												<?php
												if ($cek_posisi_dalnis) {
												?>
													<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Teknis?');" type="submit" name="ajukan_kt" value="ajukan_kt" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Teknis</button>
												<?php
												} else {
												?>
													<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Mutu?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Mutu</button>
												<?php
												}
												?>
											</div>
										</div>
									<?php
									} else {
									?>
										<div class="form-group row">
											<div class="col-sm-12">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
											</div>
										</div>
									<?php
									}
								} else {
									if ($posisi_auditor == 1 || $this->auth->role_id() == 1) {
									?>
										<div class="form-group row">
											<div class="col-sm-4">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
											</div>
											<div class="col-sm-4">
												<button type="button" id="ubah_kksar" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah KKSAR</button>
											</div>
											<div class="col-sm-4">
												<?php
												if ($cek_posisi_dalnis) {
												?>
													<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Teknis?');" type="submit" name="ajukan_kt" value="ajukan_kt" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Teknis</button>
												<?php
												} else {
												?>
													<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Mutu?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Mutu</button>
												<?php
												}
												?>
											</div>
										</div>
									<?php
									} else {
									?>
										<div class="form-group row">
											<div class="col-sm-12">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
											</div>
										</div>
								<?php
									}
								}
								?>
								<?php
							} else if ($kksar->status == 1) {
								if ($posisi_auditor == 3 || $this->auth->role_id() == 1) {
									if ($kksar->tipe == 'INPUT') {
										$col = 'col-sm-3';
									} else {
										$col = 'col-sm-4';
									}
								?>
									<div class="form-group row">
										<div class="<?= $col ?>">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<?php
										if ($kksar->tipe == 'INPUT') {
										?>
											<div class="<?= $col ?>">
												<button type="button" id="download-dhp" class="btn btn-secondary" style="width: 100%;"><i class="fa fa-download mr-1"></i> Download DHP</button>
											</div>
										<?php
										}
										?>
										<?php
										if ($cek_posisi_daltu) {
										?>
											<div class="<?= $col ?>">
												<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Mutu?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju & Ajukan Ke Pengendali Mutu</button>
											</div>
											<?php
										} else {
											if ($kksar->kategori == 2) {
											?>
												<div class="<?= $col ?>">
													<button onclick="return confirm('Apakah anda yakin akan menyetujui KKSAR?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju</button>
												</div>
											<?php
											} else {
											?>
												<div class="<?= $col ?>">
													<button onclick="return confirm('Apakah anda yakin akan menyetujui KKSAR?');" type="submit" name="ajukan_inspektur" value="ajukan_inspektur" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju & Ajukan Ke Inspektur</button>
												</div>
										<?php
											}
										}
										?>
										<div class="<?= $col ?>">
											<button onclick="return confirm('Apakah anda yakin akan menolak KKSAR?');" type="submit" name="tolak_dalnis" value="tolak_dalnis" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
										</div>
									</div>
								<?php
								} else {
								?>
									<div class="form-group row">
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
									</div>
								<?php
								}
							} else if ($kksar->status == 2) {
								if ($posisi_auditor == 2 || $this->auth->role_id() == 1) {
								?>
									<div class="form-group row">
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<?php
										if ($kksar->kategori == 2) {
										?>
											<div class="col-sm-4">
												<button onclick="return confirm('Apakah anda yakin akan menyetujui KKSAR?');" type="submit" name="terima_daltu" value="terima_daltu" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju</button>
											</div>
										<?php
										} else {
										?>
											<div class="col-sm-4">
												<button onclick="return confirm('Apakah anda yakin akan menyetujui KKSAR?');" type="submit" name="ajukan_inspektur" value="ajukan_inspektur" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju & Ajukan Ke Inspektur</button>
											</div>
										<?php
										}
										?>

										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menolak KKSAR?');" type="submit" name="tolak_daltu" value="tolak_daltu" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tolak</button>
										</div>
									</div>
								<?php
								} else {
								?>
									<div class="form-group row">
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
									</div>
								<?php
								}
							} else if ($kksar->status == 3) {
								if ($posisi_auditor == 1 || $this->auth->role_id() == 1) {
								?>
									<div class="form-group row">
										<div class="col-sm-3">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-3">
											<button type="button" id="ubah_kksar" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah KKSAR</button>
										</div>
										<div class="col-sm-3">
											<?php
											if ($cek_posisi_dalnis) {
											?>
												<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Teknis?');" type="submit" name="ajukan_kt" value="ajukan_kt" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Teknis</button>
											<?php
											} else {
											?>
												<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Mutu?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Mutu</button>
											<?php
											}
											?>
										</div>
										<?php
										if ($kksar->kategori == 1) {
										?>
											<div class="col-sm-3">
												<button onclick="return confirm('Apakah anda yakin tidak setuju dengan Pengendali Teknis?');" type="submit" name="tidak_setuju_dalnis" value="tidak_setuju_dalnis" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tidak Setuju Dengan Pengendali Teknis</button>
											</div>
										<?php
										}
										?>
									</div>
								<?php
								} else {
								?>
									<div class="form-group row">
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
									</div>
								<?php
								}
								?>
								<?php
							} else if ($kksar->status == 4 || $kksar->status == 8 || $kksar->status == 9 || $kksar->status == 10) {
								if ($posisi_auditor == 7 || $this->auth->role_id() == 1) {
								?>
									<div class="form-group row">
										<div class="col-sm-4">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-4">
											<button type="button" id="ubah_kksar" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah KKSAR</button>
										</div>
										<div class="col-sm-4">
											<button onclick="return confirm('Apakah anda yakin akan menyetujui KKSAR?');" type="submit" name="terima_inspektur" value="terima_inspektur" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Setuju</button>
										</div>
									</div>
								<?php
								} else {
								?>
									<div class="form-group row">
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
									</div>
								<?php
								}
							} else if ($kksar->status == 5) {
								if ($posisi_auditor == 1 || $this->auth->role_id() == 1) {
								?>
									<div class="form-group row">
										<div class="col-sm-3">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
										<div class="col-sm-3">
											<button type="button" id="ubah_kksar" class="btn btn-warning" style="width: 100%;"><i class="ion-edit mr-1"></i> Ubah KKSAR</button>
										</div>
										<div class="col-sm-3">
											<?php
											if ($cek_posisi_dalnis) {
											?>
												<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Teknis?');" type="submit" name="ajukan_kt" value="ajukan_kt" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Teknis</button>
											<?php
											} else {
											?>
												<button onclick="return confirm('Apakah anda yakin akan mengajukan KKSAR kepada Pengendali Mutu?');" type="submit" name="ajukan_dalnis" value="ajukan_dalnis" class="btn btn-success" style="width: 100%;"><i class="ion-android-exit mr-1"></i> Ajukan Ke Pengendali Mutu</button>
											<?php
											}
											?>
										</div>
										<?php
										if ($kksar->kategori == 1) {
										?>
											<div class="col-sm-3">
												<button onclick="return confirm('Apakah anda yakin tidak setuju dengan Pengendali Mutu?');" type="submit" name="tidak_setuju_daltu" value="tidak_setuju_daltu" class="btn btn-danger" style="width: 100%;"><i class="ion-android-close mr-1"></i> Tidak Setuju Dengan Pengendali Mutu</button>
											</div>
										<?php
										}
										?>
									</div>
								<?php
								} else {
								?>
									<div class="form-group row">
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
										</div>
									</div>
								<?php
								}
								?>
							<?php
							} else {
							?>
								<div class="form-group row">
									<div class="col-sm-12">
										<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
									</div>
								</div>
							<?php
							}
						} else {
							?>
							<div class="form-group row">
								<div class="col-sm-12">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
								</div>
							</div>
						<?php
						}
						?>
					</div>
					<?php echo form_close() ?>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function() {
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_detail/<?= base64_encode($internal_id) ?>/?tabs=kksar<?= $kksar->kategori ?>");
		});

		$('#download-dhp').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_detail_kksar_cetak/<?= base64_encode($internal_id) ?>/<?= base64_encode($internal_kksar_id) ?>", "_blank");
		});

		<?php
		if ($kksar->tipe == 'INPUT') {
		?>
			$('#ubah_kksar').bind('click', function(e) {
				e.preventDefault();
				var setuju = confirm('Apakah anda yakin data KKSAR akan diubah?');
				if (setuju == true) {
					window.location.replace("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_detail_kksar_edit/<?= base64_encode($internal_id) ?>/<?= base64_encode($kksar->kategori) ?>/<?= base64_encode($internal_kksar_id) ?>");
				}
			});
		<?php
		} else {
		?>
			$('#ubah_kksar').bind('click', function(e) {
				e.preventDefault();
				var setuju = confirm('Apakah anda yakin data KKSAR akan diubah?');
				if (setuju == true) {
					window.location.replace("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_detail_kksar_upload/<?= base64_encode($internal_id) ?>/<?= base64_encode($kksar->kategori) ?>/<?= base64_encode($internal_kksar_id) ?>");
				}
			});
		<?php
		}
		?>

		$('#kksar-koreksi-upload').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url(); ?>audit/manajemen/pelaksanaan_detail_kksar_upload_koreksi/<?= base64_encode($internal_id) ?>/<?= base64_encode($internal_kksar_id) ?>',
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});
	});
</script>