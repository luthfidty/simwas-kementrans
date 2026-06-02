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
	.fc-primary {
		color: #00679e;
	}
</style>
<?php
$list_currency = array(
	'IDR' => 'IDR',
	'USD' => 'USD',
	'SGD' => 'SGD',
	'JPY' => 'JPY',
);
?>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<div id="header_form"></div>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fc-primary fw800"><i class="fa fa-edit"></i> <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body fs14 ffRoboto">
						<div class="form-group row mb-1">
							<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> LHP</label>
							<div class="col-sm-12">
								<?=form_dropdown('lhp_id',$list_lhp,set_value('lhp_id',isset($default['lhp_id']) ? $default['lhp_id'] : ''),'', "id='lhp_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
							</div>
						</div>
						<div class="form-group row mb-1">
							<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Temuan</label>
							<div class="col-sm-12">
								<?=form_dropdown('temuan_id',$list_temuan,set_value('temuan_id',isset($default['temuan_id']) ? $default['temuan_id'] : ''),'', "id='temuan_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
							</div>
						</div>
						<div class="form-group row mb-1">
							<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Rekomendasi</label>
							<div class="col-sm-12">
								<?=form_dropdown('rekomendasi_satker_id',$list_rekomendasi,set_value('rekomendasi_satker_id',isset($default['rekomendasi_satker_id']) ? $default['rekomendasi_satker_id'] : ''),'', "id='rekomendasi_satker_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
							</div>
						</div>
						<div class="form-group row mb-1">
							<label class="col-sm-12 col-form-label">Rencana Aksi</label>
							<div class="col-sm-12">
								<?=form_dropdown('rencana_aksi_id',$list_rencana_aksi,set_value('rencana_aksi_id',isset($default['rencana_aksi_id']) ? $default['rencana_aksi_id'] : $rencana_aksi_id),'', "id='rencana_aksi_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-1">
							<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Tindak Lanjut</label>
							<div class="col-sm-12">
								<textarea type="text" class="form-control form-control-sm textarea" name="deskripsi" placeholder="Tindak Lanjut">
									<?=$detail->deskripsi?>
								</textarea>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-1">
							<label class="col-sm-3 col-form-label">Nilai Tindak Lanjut</label>
							<div class="col-sm-2">
								<?=form_dropdown('currency',$list_currency,set_value('currency',isset($default['currency']) ? $default['currency'] : $detail->currency),'', "id='currency' class='form-control form-control-sm select2' style='width: 100%;'")?>
							</div>
							<div class="col-sm-3">
								<input type="text" alt="integer" class="form-control form-control-sm" name="nilai" id="nilai" value="<?=$detail->nilai * 1?>" placeholder="Nilai Tindak Lanjut">
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-1">
							<label class="col-sm-3 col-form-label">Tanggal Tindak Lanjut</label>
							<div class="col-sm-2">
								<div class="input-group date" id="tanggal" data-target-input="nearest">
									<input type="text" value="<?=$tanggal?>" name="tanggal" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal" />
									<div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-1">
							<label class="col-sm-3 col-form-label">(%) Progress Penyelesaian TL</label>
							<div class="col-sm-2">
								<div class="input-group">
									<input type="number" name="progress_satker" value="<?=$detail->progress_satker * 1?>" class="form-control form-control-sm float-right" placeholder="(%) Progress Penyelesaian TL">
									<div class="input-group-prepend">
										<span class="input-group-text">
											<i class="fa fa-percent"></i>
										</span>
									</div>
								</div>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-1">
							<label class="col-sm-12 col-form-label">Lampiran</label>
							<div class="col-sm-12">
								<div class="file-loading">
									<input id="file-0a" name="files[]" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
								</div>
							</div>
						</div>
						<div class="form-group row mb-1">
							<label class="col-sm-12 col-form-label">Keterangan Lampiran</label>
							<div class="col-sm-12">
								<textarea type="text" class="form-control form-control-sm" name="keterangan_lampiran" id="keterangan_lampiran" placeholder="Keterangan Lampiran"></textarea>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-sm btn-block bg-gradient-info" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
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
	$(document).ready(function () {
		bsCustomFileInput.init();

		$("#lhp_id").on('change', function(){
			var lhp_id = $(this).val();
			var html = '<option value="ALL">Pilih Temuan</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/tindaklanjut_gettemuan')?>",
				dataType: "json",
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
				data: {lhp_id: lhp_id},
				success: function(json){
					$.unblockUI();
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.judul+'</option>';
					});
					$('#temuan_id').html(html);
				},
			});
		});

		$("#temuan_id").on('change', function(){
			var temuan_id = $(this).val();
			var html = '<option value="ALL">Pilih Rekomendasi</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/tindaklanjut_getrekomendasi')?>",
				dataType: "json",
				data: {temuan_id: temuan_id},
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
				success: function(json){
					$.unblockUI();
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">('+value.kode_eselon+') - '+value.rekomendasi_deskripsi+'</option>';
					});
					$('#rekomendasi_satker_id').html(html);
				},
			});
		});

		$("#rekomendasi_satker_id").on('change', function(){
			var rekomendasi_satker_id = $(this).val();
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/tindaklanjut_getresult')?>",
				dataType: 'html',
				data: {rekomendasi_satker_id: rekomendasi_satker_id},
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
					$.unblockUI();
					$('#header_form').html(data);
				}
			});

			var html = '<option value="">Tidak Ada Rencana Aksi</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/tindaklanjut_getrencanaaksi')?>",
				dataType: "json",
				data: {rekomendasi_satker_id: rekomendasi_satker_id},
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
				success: function(json){
					$.unblockUI();
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.uraian+'</option>';
					});
					$('#rencana_aksi_id').html(html);
				},
			});
		});

		$('.select2').select2();

		$('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_rencana_aksi').datetimepicker({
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

		// $('.textarea').summernote();

		$('input[type="text"]').setMask();
	});
</script>
