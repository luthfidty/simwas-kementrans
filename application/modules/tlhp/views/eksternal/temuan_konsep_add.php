<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css" />
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<style type="text/css">
	.note-editor.note-frame .note-editing-area,
	.note-editor.note-airframe .note-editing-area {
		overflow: hidden;
		min-height: 200px;
	}

	.note-editor.note-frame .note-editing-area .note-editable,
	.note-editor.note-airframe .note-editing-area .note-editable {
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
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?= $toolbar_title ?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">No Temuan</label>
							<div class="col-sm-2">
								<input type="number" class="form-control" name="nomor" id="nomor" value="<?= $detail->nomor ?>" placeholder="Nomor Temuan">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Judul Temuan</label>
							<div class="col-sm-9">
								<textarea type="text" rows="3" class="form-control" name="judul" placeholder="Judul Temuan" required><?= $detail->judul ?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Satuan Kerja</label>
							<div class="col-sm-9">
								<div class="table-responsive" id="form-satker">
									<table class="table table-striped table-bordered table-sm" width="100%">
										<tr>
											<td align="center" width="4%">No</td>
											<td align="center">Satuan Kerja</td>
											<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-satker" href="#"><i class="fa fa-plus"></i></a></td>
										</tr>
										<?php
										$no = 1;
										if ($detail_satker) {
											foreach ($detail_satker as $row) {
										?>
												<tr>
													<td align="center" width="1%"><?= $no++ ?></td>
													<td><input name="eksternal_konsep_temuan_satker_id[]" id="eksternal_konsep_temuan_satker_id" class="form-control" type="hidden" value="<?= $row->id ?>" /><?= str_replace(array("\r", "\n"), '', form_dropdown('satker_id[]', $list_satker, $row->satker_id, '', "class='form-control select2' style='width:100%;' required")) ?></td>
													<td><a class="btn btn-sm btn-danger action-delete-satker" href="#"><i class="fa fa-times"></i></a></td>
												</tr>
											<?php
											}
										} else {
											?>
											<tr>
												<td class="countrow-satker" align="center">1</td>
												<td><input name="eksternal_konsep_temuan_satker_id[]" id="eksternal_konsep_temuan_satker_id" class="form-control" type="hidden" value="" /><?= str_replace(array("\r", "\n"), '', form_dropdown('satker_id[]', $list_satker, '', '', "class='form-control select2' style='width:100%;' required")) ?></td>
												<td><a class="btn btn-sm btn-danger action-delete-satker" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
										<?php
										}
										?>
									</table>
								</div>
							</div>
						</div>
						<!-- <hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Kondisi General</label>
							<div class="col-sm-10">
								<textarea type="text" class="form-control textarea" name="kondisi" placeholder="Kondisi General"><?= $detail->kondisi ?></textarea>
							</div>
						</div> -->
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-lg-12">
								<div class="card card-danger card-outline card-outline-tabs">
									<div class="card-header p-0 border-bottom-0">
										<ul class="nav nav-tabs" id="textArea" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="kondisi-tab" data-toggle="pill" href="#kondisi" role="tab" aria-controls="kondisi" aria-selected="true" style="font-weight: 800;">Kondisi</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="kriteria-tab" data-toggle="pill" href="#kriteria" role="tab" aria-controls="kriteria" aria-selected="false" style="font-weight: 800;">Kriteria</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="sebab-tab" data-toggle="pill" href="#sebab" role="tab" aria-controls="sebab" aria-selected="false" style="font-weight: 800;">Sebab</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="akibat-tab" data-toggle="pill" href="#akibat" role="tab" aria-controls="akibat" aria-selected="false" style="font-weight: 800;">Akibat</a>
											</li>
										</ul>
									</div>
									<div class="card-body">
										<div class="tab-content" id="textAreaContent">
											<div class="tab-pane fade show active" id="kondisi" role="tabpanel" aria-labelledby="kondisi-tab">
												<textarea type="text" class="form-control textarea" name="kondisi" placeholder="Kondisi">
													<?= $detail->kondisi ?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="kriteria" role="tabpanel" aria-labelledby="kriteria-tab">
												<textarea type="text" class="form-control textarea" name="kriteria" placeholder="Kriteria">
													<?= $detail->kriteria ?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="sebab" role="tabpanel" aria-labelledby="sebab-tab">
												<textarea type="text" class="form-control textarea" name="sebab" placeholder="Sebab">
													<?= $detail->sebab ?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="akibat" role="tabpanel" aria-labelledby="akibat-tab">
												<textarea type="text" class="form-control textarea" name="akibat" placeholder="Akibat">
													<?= $detail->akibat ?>
												</textarea>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Batas Waktu</label>
							<div class="col-sm-3">
								<div class="input-group date" id="batas_waktu" data-target-input="nearest">
									<input type="text" value="<?= $batas_waktu ?>" name="batas_waktu" class="form-control datetimepicker-input" data-target="#batas_waktu" />
									<div class="input-group-append" data-target="#batas_waktu" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Total Nilai Temuan</label>
							<div class="col-sm-3">
								<input type="text" alt="integer" class="form-control" name="nilai" id="nilai" value="<?= $detail->nilai * 1 ?>" placeholder="Nilai Temuan">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Dokumen Pendukung</label>
							<div class="col-sm-10">
								<div class="file-loading">
									<input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
								</div>
							</div>
							<?php
							if ($lampiran) {
							?>
								<label class="col-sm-2 col-form-label">&nbsp;</label>
								<div class="col-sm-10">
									<table class="table table-sm table-bordered fs14">
										<?php
										foreach ($lampiran as $row_lampiran) {
										?>
											<tr>
												<td>
													<a class="fs14" href="<?= base_url() . 'uploads/lampiran/tlhp/' . $row_lampiran->file_pendukung ?>" target="_blank" style="overflow-wrap: anywhere;">
														<?= $row_lampiran->file_pendukung ?>
													</a>
													<a href="<?= site_url() . 'tlhp/eksternal/temuan_konsep_lampiran_delete/' . base64_encode($eksternal_konsep_id) . '/' . base64_encode($detail->id) . '/' . base64_encode($row_lampiran->id) ?>" class="ml-2" onclick="return confirm('Apakah anda yakin akan menghapus lampiran ini?');" title="Hapus Lampiran"><i class="fa fa-trash fcred"></i></a>
												</td>
											</tr>
										<?php
										}
										?>
									</table>
								</div>
							<?php
							}
							?>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" name="id" value="<?= $detail->id ?>">
								<input type="hidden" class="form-control" name="eksternal_konsep_id" value="<?= $eksternal_konsep_id ?>">
								<?php
								if ($detail->id) {
								?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil"></i> Ubah</button>
								<?php
								} else {
								?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
								<?php
								}
								?>
							</div>
						</div>
					</div>
					<?php echo form_close() ?>
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	$(document).ready(function() {
		bsCustomFileInput.init();

		$('.select2').select2();

		$('#batas_waktu').datetimepicker({
			format: 'Y-MM-DD'
		});

		tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function(editor) {
				editor.on('change', function() {
					editor.save();
				});
			}
		});
		// $('.textarea').summernote();

		$('input[type="text"]').setMask();

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.href = "<?php echo site_url(); ?>tlhp/eksternal/temuan_konsep/<?= base64_encode($eksternal_konsep_id) ?>";
		});

		$('.action-add-satker').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-satker table').append("<tr><td class='countrow-satker' align='center'>#</td><td><input name='eksternal_konsep_temuan_satker_id[]' id='eksternal_konsep_temuan_satker_id' class='form-control' type='hidden' value=''/><?= str_replace(array("\r", "\n"), '', form_dropdown('satker_id[]', $list_satker, '', '', "class='form-control binput1' style='width:100%;' required")) ?></td><td><a class='btn btn-sm btn-danger action-delete-satker' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-satker table tr:last').find('.binput1').attr('id', 'binput1-' + bcount);
			$("#binput1-" + bcount).select2();
			nomorSatker();
		});

		$("#form-satker").delegate("a.action-delete-satker", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-satker table tr').length > 1) {
				if (trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if (setuju == true) {
						trdel.closest("tr").remove();
						nomorSatker();
					}
				} else {
					trdel.closest("tr").remove();
					nomorSatker();
				}
			}
		});

		function nomorSatker() {
			$('#form-satker table tr td.countrow-satker').each(function(index) {
				var rowIndex = $(this).parent().index('#form-satker table tr');
				$(this).html(rowIndex);
			});
		}
	});
</script>