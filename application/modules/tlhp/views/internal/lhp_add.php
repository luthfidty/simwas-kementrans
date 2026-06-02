<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<style type="text/css">
	.note-editor.note-frame .note-editing-area, .note-editor.note-airframe .note-editing-area {
		overflow: hidden;
		min-height: 200px;
	}
	.note-editor.note-frame .note-editing-area .note-editable, .note-editor.note-airframe .note-editing-area .note-editable {
		background-color: #fff;
		color: #000;
		padding: 10px;
		overflow: auto;
		min-height: 200px;
		word-wrap: break-word;
	}

	.card.card-outline-tabs .card-header a {
		border-top: 3px solid transparent;
		color: #b3b3b3;
	}

	.card-danger.card-outline-tabs>.card-header a.active {
		border-top: 3px solid #dc3545;
		color: #212529;
	}

	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #dc3545;
		border: 1px solid #9e0413;
		border-radius: 4px;
		cursor: default;
		float: left;
		margin-right: 5px;
		margin-top: 5px;
		padding: 0 5px;
	}

	.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
		color: #ffc822;
		cursor: pointer;
		display: inline-block;
		font-weight: bold;
		margin-right: 2px;
	}
</style>
<?php
$list_tahun = array(
	'' => 'Pilih Tahun',
	date('Y',strtotime('-20 years')) => date('Y',strtotime('-20 years')),
	date('Y',strtotime('-19 years')) => date('Y',strtotime('-19 years')),
	date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
	date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
	date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
	date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
	date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
	date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
	date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
	date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
	date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
	date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
	date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
	date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
	date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
	date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
	date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
	date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
	date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);

$list_jenis_pemeriksa = array(
	'' => 'Pilih',
	'1' => 'Pemeriksa Keuangan',
	'2' => 'Pemeriksa Kinerja',
	'3' => 'Pemeriksa Tujuan Tertentu',
	'4' => 'Pemeriksa Lainnya',
);
?>

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body ffRoboto fs14">
						<div class="form-group row mb-0">
							<div class="col-sm-3">
								<div class="row">
									<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> No LHP</label>
									<div class="col-sm-12">
										<input type="text" class="form-control form-control-sm" name="nomor" id="nomor" value="<?=$nomor?>" placeholder="Nomor LHP">
									</div>
								</div>
							</div>
							<div class="col-sm-9">
								<div class="row">
									<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Judul LHP</label>
									<div class="col-sm-12">
										<input type="text" class="form-control form-control-sm" name="judul" id="judul" value="<?=$judul?>" placeholder="Judul LHP">
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row mb-0">
							<div class="col-sm-9">
								<div class="row">
									<div class="col-sm-4">
										<div class="row">
											<label class="col-sm-12 col-form-label">No Surat Tugas</label>
											<div class="col-sm-12">
												<div class="input-group" data-widget="sidebar-search">
													<input type="text" class="form-control form-control-sm" name="nomor_st" id="nomor_st" value="<?=$nomor_st?>" placeholder="Nomor Surat Tugas">
													<div class="input-group-append">
													<button type="button" class="btn btn-default btn-sm search-st">
														<i class="fas fa-search fa-fw"></i>
													</button>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="row">
											<label class="col-sm-12 col-form-label">Jenis Penugasan</label>
											<div class="col-sm-12">
												<?= form_dropdown('tipe_id', $list_tipe, set_value('tipe_id', isset($default['tipe_id']) ? $default['tipe_id'] : $tipe_id), '', "id='tipe_id' class='form-control form-control-sm select2' style='width: 100%;'") ?>
											</div>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="row">
											<label class="col-sm-12 col-form-label">Sub Jenis Penugasan</label>
											<div class="col-sm-12">
												<?= form_dropdown('sub_tipe_id', $list_sub_tipe, set_value('sub_tipe_id', isset($default['sub_tipe_id']) ? $default['sub_tipe_id'] : $sub_tipe_id), '', "id='sub_tipe_id' class='form-control form-control-sm select2' style='width: 100%;'") ?>
											</div>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="row">
											<label class="col-sm-12 col-form-label">Tahun Anggaran Mulai</label>
											<div class="col-sm-12">
												<?=form_dropdown('tahun_anggaran_awal',$list_tahun,set_value('tahun_anggaran_awal',isset($default['tahun_anggaran_awal']) ? $default['tahun_anggaran_awal'] : $tahun_anggaran_awal),'', "id='tahun_anggaran_awal' class='form-control form-control-sm select2' style='width: 100%;' required")?>
											</div>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="row">
											<label class="col-sm-12 col-form-label">Tahun Anggaran Akhir</label>
											<div class="col-sm-12">
												<?=form_dropdown('tahun_anggaran_akhir',$list_tahun,set_value('tahun_anggaran_akhir',isset($default['tahun_anggaran_akhir']) ? $default['tahun_anggaran_akhir'] : $tahun_anggaran_akhir),'', "id='tahun_anggaran_akhir' class='form-control form-control-sm select2' style='width: 100%;' required")?>
											</div>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="row">
											<label class="col-sm-12 col-form-label">Tahun Audit</label>
											<div class="col-sm-12">
												<?=form_dropdown('tahun_audit',$list_tahun,set_value('tahun_audit',isset($default['tahun_audit']) ? $default['tahun_audit'] : $tahun_audit),'', "id='tahun_audit' class='form-control form-control-sm select2' style='width: 100%;' required")?>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="card shadow-none mb-0 h-100 pt-3">
									<div class="card-body p-2 text-center alert-warning rounded-lg pt-3">
										<label class="col-form-label fs16 ffSystemUi fw800"><i class="fa fa-warning mr-1"></i>Target Jawaban 60 Hari</label>
										<div class="input-group date" id="tanggal_expired" data-target-input="nearest">
											<input type="text" value="<?=$tanggal_expired?>" name="tanggal_expired" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_expired" />
											<div class="input-group-append" data-target="#tanggal_expired" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row mb-0">
							<div class="col-sm-3">
								<div class="row">
									<label class="col-sm-12 col-form-label">Tanggal LHP</label>
									<div class="col-sm-12">
										<div class="input-group date" id="tanggal_lhp" data-target-input="nearest">
											<input type="text" value="<?=$tanggal_lhp?>" name="tanggal_lhp" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_lhp" />
											<div class="input-group-append" data-target="#tanggal_lhp" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="row">
									<label class="col-sm-12 col-form-label">Tanggal LHP Satker</label>
									<div class="col-sm-12">
										<div class="input-group date" id="tanggal_lhp_satker" data-target-input="nearest">
											<input type="text" value="<?=$tanggal_lhp_satker?>" name="tanggal_lhp_satker" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_lhp_satker" />
											<div class="input-group-append" data-target="#tanggal_lhp_satker" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="row">
									<label class="col-sm-12 col-form-label">Tanggal Audit Awal</label>
									<div class="col-sm-12">
										<div class="input-group date" id="tanggal_mulai" data-target-input="nearest">
											<input type="text" value="<?=$tanggal_mulai?>" name="tanggal_mulai" class="form-control form-control-sm tanggal_mulai datetimepicker-input" data-target="#tanggal_mulai" />
											<div class="input-group-append" data-target="#tanggal_mulai" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="row">
									<label class="col-sm-12 col-form-label">Tanggal Audit Akhir</label>
									<div class="col-sm-12">
										<div class="input-group date" id="tanggal_selesai" data-target-input="nearest">
											<input type="text" value="<?=$tanggal_selesai?>" name="tanggal_selesai" class="form-control form-control-sm tanggal_selesai datetimepicker-input" data-target="#tanggal_selesai" />
											<div class="input-group-append" data-target="#tanggal_selesai" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-0">
							<div class="col-sm-6">
								<div class="row">
									<div class="col-sm-12">
										<div class="card card-danger card-outline card-outline-tabs">
											<div class="card-header p-0 border-bottom-0">
												<ul class="nav nav-tabs" id="textArea" role="tablist">
													<li class="nav-item">
														<a class="nav-link active" id="dasar-pemeriksaan-tab" data-toggle="pill" href="#dasar-pemeriksaan" role="tab" aria-controls="dasar-pemeriksaan" aria-selected="true" style="font-weight: 800;">Dasar Pemeriksaan</a>
													</li>
													<li class="nav-item">
														<a class="nav-link" id="tujuan-pemeriksaan-tab" data-toggle="pill" href="#tujuan-pemeriksaan" role="tab" aria-controls="tujuan-pemeriksaan" aria-selected="false" style="font-weight: 800;">Tujuan Pemeriksaan</a>
													</li>
													<li class="nav-item">
														<a class="nav-link" id="ruang-lingkup-tab" data-toggle="pill" href="#ruang-lingkup" role="tab" aria-controls="ruang-lingkup" aria-selected="false" style="font-weight: 800;">Ruang Lingkup</a>
													</li>
													<li class="nav-item">
														<a class="nav-link" id="tim-pelaksana-tab" data-toggle="pill" href="#tim-pelaksana" role="tab" aria-controls="tim-pelaksana" aria-selected="false" style="font-weight: 800;">Tim Pelaksana Penugasan</a>
													</li>
													<li class="nav-item">
														<a class="nav-link" id="bukti-serahterima-tab" data-toggle="pill" href="#bukti-serahterima" role="tab" aria-controls="bukti-serahterima" aria-selected="false" style="font-weight: 800;">Bukti Serah Terima</a>
													</li>
													<li class="nav-item">
														<a class="nav-link" id="file-lhp-tab" data-toggle="pill" href="#file-lhp" role="tab" aria-controls="file-lhp" aria-selected="false" style="font-weight: 800;">File LHP</a>
													</li>
												</ul>
											</div>
											<div class="card-body">
												<div class="tab-content" id="textAreaContent">
													<div class="tab-pane fade show active" id="dasar-pemeriksaan" role="tabpanel" aria-labelledby="dasar-pemeriksaan-tab">
														<textarea type="text" class="form-control form-control-sm textarea" name="dasar_pemeriksaan" placeholder="Dasar Pemeriksaan">
															<?=$detail->dasar_pemeriksaan?>
														</textarea>
													</div>
													<div class="tab-pane fade" id="tujuan-pemeriksaan" role="tabpanel" aria-labelledby="tujuan-pemeriksaan-tab">
														<textarea type="text" class="form-control form-control-sm textarea" name="tujuan_pemeriksaan" placeholder="Tujuan Pemeriksaan">
															<?=$detail->tujuan_pemeriksaan?>
														</textarea>
													</div>
													<div class="tab-pane fade" id="ruang-lingkup" role="tabpanel" aria-labelledby="ruang-lingkup-tab">
														<textarea type="text" class="form-control form-control-sm textarea" name="ruang_lingkup" placeholder="Ruang Lingkup">
															<?=$detail->ruang_lingkup?>
														</textarea>
														<br>
														<div class="row">
															<label class="col-sm-12 col-form-label"># Tag Ruang Lingkup</label>
															<div class="col-sm-12">
																<?=form_dropdown('ruang_lingkup_tag[]',$list_tag_ruanglingkup,set_value('ruang_lingkup_tag',isset($default['ruang_lingkup_tag']) ? $default['ruang_lingkup_tag'] : $ruang_lingkup_tag),'', "id='ruang_lingkup_tag' class='form-control form-control-sm select2' multiple='multiple' data-placeholder='Masukan Tag' style='width: 100%;'")?>
															</div>
														</div>
													</div>
													<div class="tab-pane fade" id="tim-pelaksana" role="tabpanel" aria-labelledby="tim-pelaksana-tab">
														<?php
														if ($lampiran_tim_pelaksana)
														{
															echo '<table class="table table-sm table-bordered">';
															foreach ($lampiran_tim_pelaksana as $row)
															{
																?>
																<tr id="space-lampiran-tim-pelaksana">
																	<td width="1%"><a class="btn btn-xs btn-danger action-delete-lampiran" id="<?=$row->id?>:tim-pelaksana"><i class="fa fa-times fcwhite"></i></a></td>
																	<td><a href="<?=base_url().'uploads/lampiran/tlhp/internal/'.$row->file_pendukung?>" target="_blank"><?=$row->file_pendukung?></a></td>
																</tr>
																<?php
															}
															echo '</table>';
														}
														?>
														<div class="file-loading">
															<input id="file-0a" name="lampiran_pelaksana[]" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
														</div>
													</div>
													<div class="tab-pane fade" id="bukti-serahterima" role="tabpanel" aria-labelledby="bukti-serahterima-tab">
														<?php
														if ($lampiran_serah_terima)
														{
															echo '<table class="table table-sm table-bordered">';
															foreach ($lampiran_serah_terima as $row)
															{
																?>
																<tr id="space-lampiran-serah-terima">
																	<td width="1%"><a class="btn btn-xs btn-danger action-delete-lampiran" id="<?=$row->id?>:serah-terima"><i class="fa fa-times fcwhite"></i></a></td>
																	<td><a href="<?=base_url().'uploads/lampiran/tlhp/internal/'.$row->file_pendukung?>" target="_blank"><?=$row->file_pendukung?></a></td>
																</tr>
																<?php
															}
															echo '</table>';
														}
														?>
														<div class="file-loading">
															<input id="file-0a-ba" name="lampiran_serah_terima[]" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
														</div>
													</div>
													<div class="tab-pane fade" id="file-lhp" role="tabpanel" aria-labelledby="file-lhp-tab">
														<?php
														if ($lampiran_file_lhp)
														{
															echo '<table class="table table-sm table-bordered">';
															foreach ($lampiran_file_lhp as $row)
															{
																?>
																<tr id="space-lampiran-file-lhp">
																	<td width="1%"><a class="btn btn-xs btn-danger action-delete-lampiran" id="<?=$row->id?>:file-lhp"><i class="fa fa-times fcwhite"></i></a></td>
																	<td><a href="<?=base_url().'uploads/lampiran/tlhp/internal/'.$row->file_pendukung?>" target="_blank"><?=$row->file_pendukung?></a></td>
																</tr>
																<?php
															}
															echo '</table>';
														}
														?>
														<div class="file-loading">
															<input id="file-0a" name="lampiran_lhp[]" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="row">
									<label class="col-sm-9 col-form-label mb-2">Satuan Kerja Penanggung Jawab</label>
									<div class="col-sm-3 mb-2">
										<button class="btn btn-default btn-sm btn-block action-add" type="button"><i class="fa fa-plus"></i> Tambah</button>
									</div>
									<div class="col-sm-12">
										<div class="table-responsive" id="form-satker" style="width: 100%;">
											<table class="table table-bordered table-sm">
												<tr>
													<td align="center">Satker</td>
													<td width="1%">Aksi</td>
												</tr>
												<?php
												foreach ($satker as $row)
												{
													?>
													<tr>
														<td><?=str_replace(array("\r", "\n"),'',form_dropdown('satker_id[]',$list_satker,$row->satker_id,'', "class='form-control form-control-sm binput1' style='width:100%;' required"))?></td>
														<td align="center"><input type="hidden" name="internal_tlhp_satker_id[]" value="<?=$row->id?>"><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
													</tr>
													<?php
												}
												?>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control form-control-sm" name="id" value="<?=$detail->id?>">
								<input type="hidden" class="form-control form-control-sm" name="internal_id" id="internal_id" value="<?=$internal_id?>">
								<?php
								if ($detail->id)
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-info" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil"></i> Ubah</button>
									<?php
								}
								else
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-info" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
									<?php
								}
								?>
							</div>
						</div>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	// <?php
	// if ($this->auth->user_id() == 582)
	// {
	// 	?>
	// 	var url1 = 'http://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/FullMoon2010.jpg/631px-FullMoon2010.jpg',
	// 		url2 = 'http://upload.wikimedia.org/wikipedia/commons/thumb/6/6f/Earth_Eastern_Hemisphere.jpg/600px-Earth_Eastern_Hemisphere.jpg';
	// 	$("#file-0a-ba").fileinput({
	// 			initialPreview: [url1, url2],
	// 			initialPreviewAsData: true,
	// 			initialPreviewConfig: [
	// 					{caption: "Moon.jpg", downloadUrl: url1, description: "<h5>The Moon</h5>The Moon is Earth's only natural satellite and the fifth largest moon in the solar system. The Moon's distance from Earth is about 240,000 miles (385,000 km).", size: 930321, width: "120px", key: 1},
	// 					{caption: "Earth.jpg", downloadUrl: url2, description: "<h5>The Earth</h5> The Earth is the 3<sup>rd</sup> planet from the Sun and the only astronomical object known to harbor and support life. About 29.2% of Earth's surface is land and remaining 70.8% is covered with water.", size: 1218822, width: "120px", key: 2}
	// 			],
	// 			deleteUrl: "/site/file-delete",
	// 			overwriteInitial: false,
	// 			maxFileSize: 100,
	// 			initialCaption: "The Moon and the Earth"
	// 	});
	// 	<?php
	// }
	// ?>

	$(document).ready(function () {
		bsCustomFileInput.init();

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();
		$('.binput1').select2();

		$('#tanggal_lhp').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_lhp_satker').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_mulai').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_selesai').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_expired').datetimepicker({
			format: 'Y-MM-DD'
		});

		tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function (editor) {
				editor.on('change', function () {
					editor.save();
				});
			}
		});
		// $('.textarea').summernote()

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/internal/lhp");
		});

		$('#ubah_lampiran').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#lampiran-space').show();
			}
			else{
				$('#lampiran-space').hide();
			}
		});

		$('#ubah_lampiran_penugasan').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#lampiran-penugasan-space').show();
			}
			else{
				$('#lampiran-penugasan-space').hide();
			}
		});

		$('#tipe_id').on('change', function() {
      var tipe_id = $(this).val();
			load_sub_tipe(tipe_id, 'ALL');
    });

		$('body').on('click', '.search-st', function() {
      var nomor_st = $("#nomor_st").val();
			if (nomor_st.trim() == '')
			{
				alert("Nomor surat tugas harus diisi");
				$("#nomor_st").focus();
			}
			else
			{
				$.ajax({
	        type: "POST",
	        url: "<?php echo site_url('/audit/manajemen/get_surat_tugas') ?>",
	        dataType: "json",
	        data: {
	          nomor_st: nomor_st
	        },
	        success: function(json) {
						if (json.status == 'success')
						{
							$("#tipe_id").select2("val", json.data['tipe_id']);
							if (json.data['tipe_id'].trim() != '')
							{
								load_sub_tipe(json.data['tipe_id'], json.data['sub_tipe_id']);
							}
							$("#internal_id").val(json.data['id']);
							$(".tanggal_mulai").val(json.data['start_date']);
							$(".tanggal_selesai").val(json.data['end_date']);
						}
						Toast.fire({
							icon: json.status,
							title: json.msg
						})
	        },
	      });
			}
    });

		$('body').on('click', '.action-add', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-satker table').append("<tr><td><?=str_replace(array("\r", "\n"),'',form_dropdown('satker_id[]',$list_satker,'','', "class='form-control form-control-sm binput1' style='width:100%;' required"))?></td><td align='center'><input type='hidden' name='internal_tlhp_satker_id[]' value=''><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-satker table tr:last').find('.binput1').attr('id','binput1-'+bcount);
			$("#binput1-"+bcount).select2();
    });

		$("#form-satker").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-satker table tr').length>1){
				if ( trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju==true)
					{
						trdel.closest("tr").remove();
					}
				}
				else
				{
					trdel.closest("tr").remove();
				}
			}
		});

		$('body').on('click', '.action-delete-lampiran', function(e) {
			e.preventDefault();
			var id = $(this).attr("id").split(":")[0];
			var space_lampiran = $(this).attr("id").split(":")[1];
			var setuju = confirm("Apakah anda yakin akan menghapus lampiran ini?");
			if (setuju == true) {
				$.ajax({
	        type: "POST",
	        url: "<?php echo site_url('/tlhp/internal/lhp_lampiran_delete') ?>",
	        dataType: "json",
	        data: {
	          id: id
	        },
	        success: function(json) {
						if (json.status == 'success')
						{
							$("#space-lampiran-"+space_lampiran).remove();
						}
						Toast.fire({
							icon: json.status,
							title: json.msg
						})
	        },
	      });
			}
    });

		function load_sub_tipe(tipe_id, sub_tipe_id)
		{
			var html = '<option value="0">Pilih Sub Jenis Penugasan</option>';
      $.ajax({
        type: "POST",
        url: "<?php echo site_url('/audit/manajemen/get_sub_tipe') ?>",
        dataType: "json",
        data: {
          tipe_id: tipe_id
        },
        success: function(json) {
          $.each(json, function(i, value) {
						if (sub_tipe_id != 'ALL')
						{
							if (value.id == sub_tipe_id)
							{
								var selected = 'selected';
							}
							else
							{
								var selected = '';
							}
						}
						else
						{
							var selected = '';
						}
            html += '<option value="' + value.id + '" '+ selected +'>' + value.nama + '</option>';
          });
          $('#sub_tipe_id').html(html);
        },
      });
		}
	});
</script>
