<style type="text/css">
	.flow-list {
		width: 100%;
		margin-right: 10px;
		height: 100%;
		float: left;
		border-radius: 3px;
		padding: 5px;
	}
	.flow-list .tasklist {
		background-color: aliceblue;
	}
	.focus_placeholder {
		height: 3em;
	}
	.empty_column {
		line-height: 25px;
	}
	.flow_task {
		border: 1px solid #efefef;
	}
</style>

<div class="flow-view flow-content top_bottom_scrollbar p-0 mt-2">
	<div class="flow-lists" style="width: 100%;">
		<ul class="task-list ui-sortable" style="list-style:none;padding-left:0px!important;font-family: system-ui;">
			<?php
			if ($non_mapping) {
				?>
				<li class="flow-list ui-sortable-handle p-0" id="list_0" style="position: relative; opacity: 1; left: 0px; top: 0px;">
					<div class="tasklist my-0 well border rounded-0" id="tasklist_0" style="background-color: #dc3545;color: white;">
						<div class="tasklist_detail_0 pb-0" style="padding: 15px;">
							<div class="row">
								<div class="col-md-12">
									<h4 class="m-0 fs14 fw200"> 
										<b>Belum Terpetakan</b>
									</h4>
									<table class="table table-sm mb-0 mt-2">
										<tr>
											<td width="15%" class="border-0 fw200">Satuan Kerja/Tim Kerja</td>
											<td width="15%" class="border-0 fw200">Indikator PK</td>
											<td width="15%" class="border-0 fw200">Risiko Kejadian</td>
											<td width="15%" class="border-0 fw200">Rincian Tahapan</td>
											<td width="15%" class="border-0 fw200">Output/Produk/Hasil</td>
											<td width="10%" class="border-0 fw200">Tanggal RPM</td>
											<td width="7%" class="border-0 fw200" align="center">Status</td>
											<td width="7%" class="border-0 fw200" align="right">Anggaran</td>
										</tr>
									</table>
								</div> 
							</div>
						</div>
						<ul class="list-tasks drag_tasks column_sortable flow_task_scrollbar ui-sortable" style="list-style:none;" id="input-list-0">
							<?php
							if(!$non_mapping)
							{
								?>
								<div class="empty_column focus_placeholder">Drag Here</div>
								<?php
							}
							else
							{
								$jumlah_nonmapping = 0;
								foreach($non_mapping as $row_nonmapping)
								{
									if ($row_nonmapping->status == '1') {
										$status_pengajuan2 = '<span class="badge badge-warning fs12">Sedang Diajukan</span>';
									} else if ($row_nonmapping->status == '2') {
										$status_pengajuan2 = '<span class="badge badge-success fs12">Telah Disetujui</span>';
									} else if ($row_nonmapping->status == '3') {
										$status_pengajuan2 = '<span class="badge badge-danger fs12">Telah Ditolak</span>';
									} else {
										$status_pengajuan2 = '<span class="badge badge-secondary fs12">Belum Diajukan</span>';
									}

									$jumlah_nonmapping++;
									?>
									<li class="flow_task atask bg-white" data-cshared="false" id="task_<?=$row_nonmapping->id?>" style="position: relative; opacity: 1; left: 0px; top: 0px;padding: 0px;">
										<div class="row flow-task-text">
											<div class="col-md-12">
												<div class="product-info row bg-white p-2 mx-1">
													<div class="col-md-12" style="padding: 0px">
														<table class="table table-sm ffRoboto mb-0">
															<tr>
																<td width="15%" class="border-0"><?php if ($row_nonmapping->satuan_kerja == $row_nonmapping->tim_kerja) { echo $row_nonmapping->satuan_kerja.'<br>Tata Usaha'; } else { echo $row_nonmapping->satuan_kerja.'<br>'.$row_nonmapping->tim_kerja; } ?></td>
																<td width="15%" class="border-0"><?=$row_nonmapping->indikator_pk?></td>
																<td width="15%" class="border-0"><?=$row_nonmapping->risiko_kejadian?></td>
																<td width="15%" class="border-0"><?=$row_nonmapping->rincian_tahapan?></td>
																<td width="15%" class="border-0"><?=$row_nonmapping->output?></td>
																<td width="10%" class="border-0"><?php if ($row_nonmapping->start_date == $row_nonmapping->end_date) { echo tanggal2($row_nonmapping->start_date); } else { echo tanggal2($row_nonmapping->start_date).' - '.tanggal2($row_nonmapping->end_date); } ?></td>
																<td width="7%" class="border-0" align="center"><?=$status_pengajuan2?></td>
																<td width="7%" class="border-0" align="right"><?=rupiah2($row_nonmapping->anggaran_nominal)?></td>
															</tr>
														</table>
													</div>
												</div>
											</div>
										</div>
									</li>
									<?php
									if ($jumlah_nonmapping == COUNT($result_perencanaan)) {
										echo '<div class="empty_column focus_placeholder">Drag Here</div>';
									}
								}                                                                          
							}
							?>
						</ul>
					</div>
				</li>
				<?php
			}
			?>

			<?php
			if ($result) 
			{
				$program     = '';
				$kegiatan    = '';
				$output      = '';
				$suboutput   = '';
				$komponen    = '';
				$subkomponen = '';
				foreach($result as $lists)
				{
					if ($program != $lists->kode_program) {
						$anggaran_program = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $lists->tahun, $tanggal_awal, $tanggal_akhir, $lists->kode_program, 'ALL', 'ALL', 'ALL', 'ALL', 'ALL', $periode_revisi, $realisasi);
						?>
						<div class="fw800 fs14 p-2">
							<span>059.02<?=$lists->kode_program?></span> - <span><?=$lists->uraian_program?></span>
							<span class="float-right"><?=rupiah2($anggaran_program)?></span>
						</div>
						<?php
					}

					if ($kegiatan != $lists->kode_program.'-'.$lists->kode_kegiatan) {
						$anggaran_kegiatan = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $lists->tahun, $tanggal_awal, $tanggal_akhir, $lists->kode_program, $lists->kode_kegiatan, 'ALL', 'ALL', 'ALL', 'ALL', $periode_revisi, $realisasi);
						?>
						<div class="text-primary fw800 fs14 p-2">
							<span><?=$lists->kode_kegiatan?></span> - <span><?=$lists->uraian_kegiatan?></span>
							<span class="float-right"><?=rupiah2($anggaran_kegiatan)?></span>
						</div>
						<?php
					}

					if ($output != $lists->kode_program.'-'.$lists->kode_kegiatan.'-'.$lists->kode_output) {
						$anggaran_output = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $lists->tahun, $tanggal_awal, $tanggal_akhir, $lists->kode_program, $lists->kode_kegiatan, $lists->kode_output, 'ALL', 'ALL', 'ALL', $periode_revisi, $realisasi);
						?>
						<div class="text-danger fw800 fs14 p-2">
							<span><?=$lists->kode_kegiatan?>.<?=$lists->kode_output?></span> - <span><?=$lists->uraian_output?></span>
							<span class="float-right"><?=rupiah2($anggaran_output)?></span>
						</div>
						<?php
					}

					if ($suboutput != $lists->kode_program.'-'.$lists->kode_kegiatan.'-'.$lists->kode_output.'-'.$lists->kode_suboutput) {
						$anggaran_suboutput = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $lists->tahun, $tanggal_awal, $tanggal_akhir, $lists->kode_program, $lists->kode_kegiatan, $lists->kode_output, $lists->kode_suboutput, 'ALL', 'ALL', $periode_revisi, $realisasi);
						?>
						<div class="fcblack fw800 fs14 p-2">
							<span><?=$lists->kode_kegiatan?>.<?=$lists->kode_output?>.<?=$lists->kode_suboutput?></span> - <span><?=$lists->uraian_suboutput?></span>
							<span class="float-right"><?=rupiah2($anggaran_suboutput)?></span>
						</div>
						<?php
					}

					if ($komponen != $lists->kode_program.'-'.$lists->kode_kegiatan.'-'.$lists->kode_output.'-'.$lists->kode_suboutput.'-'.$lists->kode_komponen) {
						$anggaran_komponen = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $lists->tahun, $tanggal_awal, $tanggal_akhir, $lists->kode_program, $lists->kode_kegiatan, $lists->kode_output, $lists->kode_suboutput, $lists->kode_komponen, 'ALL', $periode_revisi, $realisasi);
						?>
						<div class="fcblack fw800 fs14 p-2">
							<span><?=$lists->kode_komponen?></span> - <span><?=$lists->uraian_komponen?></span>
							<span class="float-right"><?=rupiah2($anggaran_komponen)?></span>
						</div>
						<?php
					}

					if ($subkomponen != $lists->kode_program.'-'.$lists->kode_kegiatan.'-'.$lists->kode_output.'-'.$lists->kode_suboutput.'-'.$lists->kode_komponen.'-'.$lists->kode_subkomponen) {
						$result_perencanaan = $this->pepka_program_kerja_model->get_list_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $lists->tahun, $tanggal_awal, $tanggal_akhir, $lists->kode_program, $lists->kode_kegiatan, $lists->kode_output, $lists->kode_suboutput, $lists->kode_komponen, $lists->kode_subkomponen, $periode_revisi, $realisasi);
						$anggaran_subkomponen = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $lists->tahun, $tanggal_awal, $tanggal_akhir, $lists->kode_program, $lists->kode_kegiatan, $lists->kode_output, $lists->kode_suboutput, $lists->kode_komponen, $lists->kode_subkomponen, $periode_revisi, $realisasi);
						?>
						<li class="flow-list ui-sortable-handle p-0" id="list_<?=$lists->id?>" style="position: relative; opacity: 1; left: 0px; top: 0px;">
							<div class="tasklist my-0 well border rounded-0" id="tasklist_<?=$lists->id?>">
								<div class="tasklist_detail_<?=$lists->id?> pb-0" style="padding: 15px;">
									<div class="row">
										<div class="col-md-12">
											<h4 class="m-0 fs14 fw200"> 
												<b><?=$lists->kode_subkomponen.' - '.$lists->uraian_subkomponen?></b>
											</h4>
											<table class="table table-sm mb-0 mt-2">
												<tr>
													<td width="15%" class="border-0 fw200">Satuan Kerja/Tim Kerja</td>
													<td width="15%" class="border-0 fw200">Indikator PK</td>
													<td width="15%" class="border-0 fw200">Risiko Kejadian</td>
													<td width="15%" class="border-0 fw200">Rincian Tahapan</td>
													<td width="15%" class="border-0 fw200">Output/Produk/Hasil</td>
													<td width="10%" class="border-0 fw200">Tanggal RPM</td>
													<td width="7%" class="border-0 fw200" align="center">Status</td>
													<td width="7%" class="border-0 fw200" align="right">Anggaran</td>
												</tr>
											</table>
										</div> 
									</div>
								</div>
								<ul class="list-tasks drag_tasks column_sortable flow_task_scrollbar ui-sortable" style="list-style:none;" id="input-list-<?=$lists->id?>">
									<?php
									if(!$result_perencanaan)
									{
										?>
										<div class="empty_column focus_placeholder">Drag Here</div>
										<?php
									}
									else
									{
										$jumlah_perencanaan = 0;
										foreach($result_perencanaan as $row_perencanaan)
										{
											if ($row_perencanaan->status == '1') {
												$status_pengajuan = '<span class="badge badge-warning fs12">Sedang Diajukan</span>';
											} else if ($row_perencanaan->status == '2') {
												$status_pengajuan = '<span class="badge badge-success fs12">Telah Disetujui</span>';
											} else if ($row_perencanaan->status == '3') {
												$status_pengajuan = '<span class="badge badge-danger fs12">Telah Ditolak</span>';
											} else {
												$status_pengajuan = '<span class="badge badge-secondary fs12">Belum Diajukan</span>';
											}

											$jumlah_perencanaan++;
											?>
											<li class="flow_task atask bg-white" data-cshared="false" id="task_<?=$row_perencanaan->id?>" style="position: relative; opacity: 1; left: 0px; top: 0px;padding: 0px;">
												<div class="row flow-task-text">
													<div class="col-md-12">
														<div class="product-info row bg-white p-2 mx-1">
															<div class="col-md-12" style="padding: 0px">
																<table class="table table-sm ffRoboto mb-0">
																	<tr>
																		<td width="15%" class="border-0"><?php if ($row_perencanaan->satuan_kerja == $row_perencanaan->tim_kerja) { echo $row_perencanaan->satuan_kerja.'<br>Tata Usaha'; } else { echo $row_perencanaan->satuan_kerja.'<br>'.$row_perencanaan->tim_kerja; } ?></td>
																		<td width="15%" class="border-0"><?=$row_perencanaan->indikator_pk?></td>
																		<td width="15%" class="border-0"><?=$row_perencanaan->risiko_kejadian?></td>
																		<td width="15%" class="border-0"><?=$row_perencanaan->rincian_tahapan?></td>
																		<td width="15%" class="border-0"><?=$row_perencanaan->output?></td>
																		<td width="10%" class="border-0"><?php if ($row_perencanaan->start_date == $row_perencanaan->end_date) { echo tanggal2($row_perencanaan->start_date); } else { echo tanggal2($row_perencanaan->start_date).' - '.tanggal2($row_perencanaan->end_date); } ?></td>
																		<td width="7%" class="border-0" align="center"><?=$status_pengajuan?></td>
																		<td width="7%" class="border-0" align="right"><?=rupiah2($row_perencanaan->anggaran_nominal)?></td>
																	</tr>
																</table>
															</div>
														</div>
													</div>
												</div>
											</li>
											<?php
											if ($jumlah_perencanaan == COUNT($result_perencanaan)) {
												echo '<div class="empty_column focus_placeholder">Drag Here</div>';
											}
										}                                                                          
									}
									?>
								</ul>
							</div>
						</li> 
						<?php
					}
					$program     = $lists->kode_program;
					$kegiatan    = $lists->kode_program.'-'.$lists->kode_kegiatan;
					$output      = $lists->kode_program.'-'.$lists->kode_kegiatan.'-'.$lists->kode_output;
					$suboutput   = $lists->kode_program.'-'.$lists->kode_kegiatan.'-'.$lists->kode_output.'-'.$lists->kode_suboutput;
					$komponen    = $lists->kode_program.'-'.$lists->kode_kegiatan.'-'.$lists->kode_output.'-'.$lists->kode_suboutput.'-'.$lists->kode_komponen;
					$subkomponen = $lists->kode_program.'-'.$lists->kode_kegiatan.'-'.$lists->kode_output.'-'.$lists->kode_suboutput.'-'.$lists->kode_komponen.'-'.$lists->kode_subkomponen;
				}
			}
			?>                                                       
		</ul>
	</div>
</div>
<script>
	var currentlyScrolling = false;
	var SCROLL_AREA_HEIGHT = 40; 
	$(".drag_tasks").sortable({
		opacity:0.8, 
		cursor:"move", 
		connectWith:".column_sortable", 
		placeholder:"focus_placeholder", 
		scroll: true,
		scrollSensitivity: 100, 
		scrollSpeed: 100,
		sort: function(event, ui) {
			if (currentlyScrolling) {
				return;
			}
			var windowHeight   = $(window).height();
			var mouseYPosition = event.clientY;
			if (mouseYPosition < SCROLL_AREA_HEIGHT) {
				currentlyScrolling = true;
				$('html, body').animate({
					scrollTop: "-=" + windowHeight / 2 + "px"
				}, 
				700,
				function() {
					currentlyScrolling = false;
				});
			} else if (mouseYPosition > (windowHeight - SCROLL_AREA_HEIGHT)) {
				currentlyScrolling = true;
				$('html, body').animate({
					scrollTop: "+=" + windowHeight / 2 + "px"
				}, 
				700,
				function() {
					currentlyScrolling = false;
				});
			}
		},
		remove:function(c, a) {
			item = a.item;
			list = a.item.parent();
			add = "add";
		}, 
		update:function(c, a) {
			const Toast = Swal.mixin({
				toast: true,
				position: 'bottom-end',
				showConfirmButton: false,
				timer: 3000
			});
			
			var uraian_id = $(this).closest(".tasklist").attr("id").replace("tasklist_", "");
			var internal_plan_id = a.item[0].getAttribute("id").replace("task_", "");
			$.ajax({
				type: 'POST',
				url: '<?php echo site_url();?>pepka/manajemen/program_kerja_pemetaan_save',
				dataType: 'json',
				data: {
					uraian_id: uraian_id, 
					internal_plan_id: internal_plan_id, 
				},
				success: function(dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
				}
			});
		}
	});
</script>