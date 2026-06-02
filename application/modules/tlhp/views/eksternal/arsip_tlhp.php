
<style type="text/css">
	.folder-tree-wrapper { 
		background-color: #fff; 
		width: auto; 
		padding: 20px 10px; 
		border-radius: 3px;
		border:1px solid #dee2e6;
		max-height: 650px;
		overflow: auto; 
	}
	.folder-tree { 
		list-style: none; 
		cursor: pointer; 
		padding-left: 20px; 
	}
	.folder-tree li { margin-bottom: 10px; 
		font-size: 14px; 
		transition: all .4s ease; 
		position: relative; 
	}
	.folder-tree li:hover {  

	}
	.folder-tree li i { 
		color: rgb(242, 176, 53); 
	}
	.folder-tree li ul { 
		padding-left: 10px; 
		padding-top: 8px; 
	}
	.folder-tree ul { 
		display: none; 
		position: relative; 
	}
	.folder-tree ul:before { 
		position: absolute; 
		content: ''; 
		left: -10px; 
		top: 0; 
		width: 2px; 
		height: 100%; 
		background-color: transparent; 
		border-left: dashed 1px #c2c2c2; 
		border-bottom: dashed 1px #c2c2c2; 
	}
	.folder-tree li ul li { 
		display: block; 
		margin-bottom: 8px; 
	}
	.folder-tree .arrow { 
		position: absolute; 
		top: 4px; 
		left: -14px; 
		width: 8px; 
		height: 8px; 
		transition: all .4s ease; 
		transform: rotate(-90deg); 
	}
	.folder-tree .arrow i { 
		color: #595959; 
		transition: all .4s ease; 
	}
	.folder-tree .arrow:hover i { 
		color: #292929; 
	}
	.folder-tree li.expanded > ul { 
		display: block; 
	}
	.folder-tree li.expanded > .arrow { 
		transform: rotate(0deg); 
	}
	.file-hover {
		font-weight: fw800;
		color: #28a745;
	}
	.open-file:hover {
		font-weight: fw800;
		color: #28a745;
	}
</style>
<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun Audit</label>
									<?=form_dropdown('tahun_audit',$list_tahun,set_value('tahun_audit',isset($default['tahun_audit']) ? $default['tahun_audit'] : $tahun_audit),'', "id='tahun_audit' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Judul LHP</label>
									<?=form_dropdown('eksternal_id',$list_lhp,set_value('eksternal_id',isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id),'', "id='eksternal_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Judul Temuan</label>
									<?=form_dropdown('eksternal_temuan_id',$list_temuan,set_value('eksternal_temuan_id',isset($default['eksternal_temuan_id']) ? $default['eksternal_temuan_id'] : $eksternal_temuan_id),'', "id='eksternal_temuan_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Mitra Kerja</label>
									<?=form_dropdown('inspektorat_id',$list_inspektorat,set_value('inspektorat_id',isset($default['inspektorat_id']) ? $default['inspektorat_id'] : $inspektorat_id),'', "id='inspektorat_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Tindak Lanjut</label>
									<?=form_dropdown('status_tl',$list_status_tl,set_value('status_tl',isset($default['status_tl']) ? $default['status_tl'] : $status_tl),'', "id='status_tl' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Rekomendasi ITJEN</label>
									<?=form_dropdown('status_itjen',$list_status,set_value('status_itjen',isset($default['status_itjen']) ? $default['status_itjen'] : $status_itjen),'', "id='status_itjen' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Rekomendasi BPK</label>
									<?=form_dropdown('status_bpk',$list_status,set_value('status_bpk',isset($default['status_bpk']) ? $default['status_bpk'] : $status_bpk),'', "id='status_bpk' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Periode Tindak Lanjut</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm tanggal_tindaklanjut datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>&nbsp;</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm tanggal_tindaklanjut datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
								<button class="btn btn-sm btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-file-o"></i> <?=$toolbar_title?></h3>
						<?php
						if ($lhp) {
							?>
							<div class="card-tools">
								<button type="button" class="btn btn-sm btn-danger download-arsip" title="Download Arsip BPK"><i class="fa fa-download"></i> Download Arsip BPK</button>
							</div>
							<?php
						}
						?>
					</div>
					<div class="card-body" style="overflow: auto;">
						<div class="row">
							<div class="col-sm-4">
								<div class="folder-tree-wrapper">
									<?php
									if ($lhp) {
										?>
										<ul class="folder-tree">
											<?php
											foreach ($lhp as $row_lhp) {
												$temuan = $this->audit_eksternal_model->get_arsip_eksternal_temuan($tahun_audit, $row_lhp->id, $eksternal_temuan_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir);
												?>
												<li>
													<i class="fa fa-folder ml-2"></i> <?=$row_lhp->judul?>
													<div class="arrow"><i class="fa fa-angle-down"></i></div>
													<?php
													if ($temuan) {
														echo '<ul>';
														foreach ($temuan as $row_temuan) {
															$rekomendasi = $this->audit_eksternal_model->get_arsip_eksternal_rekomendasi($tahun_audit, $row_lhp->id, $row_temuan->id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir);
															?>
															<li>
																<i class="fa fa-folder ml-2"></i> <span title="<?=strip_tags($row_temuan->judul)?>">TP.<?=$row_temuan->nomor?></span>
																<div class="arrow"><i class="fa fa-angle-down"></i></div>
																<?php
																if ($rekomendasi) {
																	echo '<ul>';
																	$no = 1;
																	foreach ($rekomendasi as $row_rekomendasi) {
																		$tindaklanjut = $this->audit_eksternal_model->get_arsip_eksternal_tindaklanjut($tahun_audit, $row_lhp->id, $row_temuan->id, $row_rekomendasi->id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir);
																		?>
																		<li>
																			<i class="fa fa-folder ml-2"></i> <span title="<?=strip_tags($row_rekomendasi->deskripsi)?>">TP.<?=$row_temuan->nomor?>-REK.<?=$row_rekomendasi->nomor_rekomendasi?></span>
																			<div class="arrow"><i class="fa fa-angle-down"></i></div>
																			<?php
																			if ($tindaklanjut) {
																				echo '<ul>';
																				foreach ($tindaklanjut as $row_tl) {
																					$lampiran = $this->audit_eksternal_model->get_arsip_eksternal_lampiran($row_tl->id, 'TINDAKLANJUT');
																					?>
																					<li>
																						<i class="fa fa-folder ml-2"></i> <b><?=$row_tl->unit_kerja?></b> - <?=tanggal2($row_tl->tanggal)?>
																						<div class="arrow"><i class="fa fa-angle-down"></i></div>
																						<?php
																						if ($lampiran) {
																							echo '<ul>';
																							foreach ($lampiran as $row_lampiran) {
																								?>
																								<li class="d-flex open-file" id="<?=$row_lampiran->id?>">
																									<?php
																									if ($row_lampiran->file_tipe == 'pdf') {
																										echo '<i class="fa fa-file-pdf-o mx-2 d-inline-flex"></i>';
																									} else if ($row_lampiran->file_tipe == 'xls' || $row_lampiran->file_tipe == 'xlsx') {
																										echo '<i class="fa fa-file-excel-o mx-2 d-inline-flex"></i>';
																									} else if ($row_lampiran->file_tipe == 'doc' || $row_lampiran->file_tipe == 'docs') {
																										echo '<i class="fa fa-file-word-o mx-2 d-inline-flex"></i>';
																									} else if ($row_lampiran->file_tipe == 'jpg' || $row_lampiran->file_tipe == 'jpeg' || $row_lampiran->file_tipe == 'png') {
																										echo '<i class="fa fa-file-image-o mx-2 d-inline-flex"></i>';
																									} else if ($row_lampiran->file_tipe == 'ppt' || $row_lampiran->file_tipe == 'pptx') {
																										echo '<i class="fa fa-file-powerpoint-o mx-2 d-inline-flex"></i>';
																									} else if ($row_lampiran->file_tipe == 'rar' || $row_lampiran->file_tipe == 'zip') {
																										echo '<i class="fa fa-file-archive-o mx-2 d-inline-flex"></i>';
																									} else {
																										echo '<i class="fa fa-file-o mx-2 d-inline-flex"></i>';
																									}
																									?>
																									<span class="d-inline-flex" style="overflow-wrap: anywhere;"><?=$row_lampiran->file_pendukung?></span>
																								</li>
																								<?php
																							}
																							echo '</ul>';
																						}
																						?>
																					</li>
																					<?php
																				}
																				echo '</ul>';
																			}
																			?>
																		</li>
																		<?php
																	}
																	echo '</ul>';
																}
																?>
															</li>
															<?php
														}
														echo '</ul>';
													}
													?>
												</li>
												<?php
											}
											?>
										</ul>
										<?php
									} else {
										?>
										<h6 class="fw800 fs14 mb-0 px-3 py-2 bg-danger rounded"><i class="fa fa-info-circle"></i> LHP tidak ditemukan.</h6>
										<?php
									}
									?>
								</div>
							</div>
							<div class="col-sm-8">
								<div class="space-lampiran border">
									<div class="align-middle" style="min-height: 500px;background: #ebebeb;padding: 300px 0px;">
										<h6 class="text-center fw400" style="font-family: system-ui;color: #a8a8a8;"><i class="fa fa-info-circle"></i> Silahkan pilih salah satu bukti dukung</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<script type="text/javascript">
	function placeholderContent(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 px-0 pt-4 pb-2">';
		loading += '<div class="ph-item m-0 p-0 pt-4">';

		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row" style="justify-content: center;">';
		loading += '<div class="ph-col-2 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row" style="justify-content: center;">';
		loading += '<div class="ph-col-6 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row" style="justify-content: center;">';
		loading += '<div class="ph-col-4 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<br><br><br>';

		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';

		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';

		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("."+id_content+"").html(loading);
	}

	$(document).ready(function () {
		$('.folder-tree li').click(function(evt) {
			evt.stopPropagation();
			$(this).toggleClass('expanded');
		});

		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.open-file').on('click', function() {
			var id = $(this).attr('id');
			$('.open-file').removeClass('file-hover');
			$(this).addClass('file-hover');
			$.ajax({
				url: '<?php echo site_url();?>tlhp/eksternal/arsip_tlhp_preview/'+btoa(id),
				dataType: 'html',
				beforeSend: function() {
					placeholderContent('space-lampiran');
				},
				success: function(dt) {
					setTimeout(function() {
						$('.space-lampiran').html(dt);
					}, 1000);
				}
			});
		});

		$('.download-arsip').on('click', function() {
			var url = '<?=site_url()?>tlhp/eksternal/arsip_tlhp_download/<?=base64_encode($tahun_audit)?>/<?=base64_encode($eksternal_id)?>/<?=base64_encode($eksternal_temuan_id)?>/<?=base64_encode($inspektorat_id)?>/<?=base64_encode($eselon_id)?>/<?=base64_encode($satker_id)?>/<?=base64_encode($status_tl)?>/<?=base64_encode($status_itjen)?>/<?=base64_encode($status_bpk)?>/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>'
			window.open(url, '_blank').focus();
		});

		$('#eselon_id').on('change', function() {
			var esselon_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/get_satker')?>",
				dataType: "json",
				data: {esselon_id: esselon_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#satker_id').html(html);
				},
			});
		});

		$("#eksternal_id").on('change', function(){
			var eksternal_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/tindaklanjut_gettemuan')?>",
				dataType: "json",
				data: {lhp_id: eksternal_id},
				success: function(json){
					$.unblockUI();
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nomor+'. '+value.judul+'</option>';
					});
					$('#eksternal_temuan_id').html(html);
				},
			});
		});
	});
</script>