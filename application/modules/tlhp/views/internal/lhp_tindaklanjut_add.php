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
<?php 
$list_currency = array(
	'IDR' => 'IDR',
	'USD' => 'USD',
	'SGD' => 'SGD',
	'JPY' => 'JPY',
);
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Tindak Lanjut</label>
					<div class="col-sm-12">
						<textarea type="text" class="form-control textarea" name="deskripsi" placeholder="Tindak Lanjut">
							<?=$detail->deskripsi?>
						</textarea>
					</div>
				</div>
				<hr style="border-top: 1px dashed #c1c1c1">
				<div class="form-group row">
					<label class="col-sm-12 col-form-label">Rencana Aksi</label>
					<div class="col-sm-12">
						<textarea type="text" class="form-control textarea" name="rencana_aksi" placeholder="Rencana Aksi">
							<?=$detail->rencana_aksi?>
						</textarea>
					</div>
				</div>
				<hr style="border-top: 1px dashed #c1c1c1">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Tanggal Rencana Aksi</label>
					<div class="col-sm-3">
						<div class="input-group date" id="tanggal_rencana_aksi" data-target-input="nearest">
							<input type="text" value="<?=$tanggal_rencana_aksi?>" name="tanggal_rencana_aksi" class="form-control datetimepicker-input" data-target="#tanggal_rencana_aksi" />
							<div class="input-group-append" data-target="#tanggal_rencana_aksi" data-toggle="datetimepicker">
								<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
							</div>
						</div>
					</div>
				</div>
				<hr style="border-top: 1px dashed #c1c1c1">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Nilai Tindak Lanjut</label>
					<div class="col-sm-2">
						<?=form_dropdown('currency',$list_currency,set_value('currency',isset($default['currency']) ? $default['currency'] : $detail->currency),'', "id='currency' class='form-control select2' style='width: 100%;'")?>
					</div>
					<div class="col-sm-3">
						<input type="text" alt="integer" class="form-control" name="nilai" id="nilai" value="<?=$detail->nilai * 1?>" placeholder="Nilai Tindak Lanjut">
					</div>
				</div>
				<hr style="border-top: 1px dashed #c1c1c1">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Tanggal Tindak Lanjut</label>
					<div class="col-sm-3">
						<div class="input-group date" id="tanggal" data-target-input="nearest">
							<input type="text" value="<?=$tanggal?>" name="tanggal" class="form-control datetimepicker-input" data-target="#tanggal" />
							<div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
								<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
							</div>
						</div>
					</div>
				</div>
				<?php
				if (!$detail) 
				{
					?>
					<hr style="border-top: 1px dashed #c1c1c1">
					<div class="form-group row">
						<label class="col-sm-12 col-form-label">Lampiran</label>
						<div class="col-sm-12">
							<div class="file-loading">
								<input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-12 col-form-label">Keterangan Lampiran</label>
						<div class="col-sm-12">
							<textarea type="text" class="form-control" name="keterangan_lampiran" id="keterangan_lampiran" placeholder="Keterangan Lampiran"></textarea> 
						</div>
					</div>
					<?php
				}
				?>
				<hr style="border-top: 1px dashed #c1c1c1">
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="tindaklanjut_id" value="<?=$tindaklanjut_id?>">
				<input type="hidden" name="internal_id" value="<?=$rekomendasi->internal_id?>">
				<input type="hidden" name="internal_tlhp_id" value="<?=$rekomendasi->internal_tlhp_id?>">
				<input type="hidden" name="internal_tlhp_temuan_id" value="<?=$rekomendasi->internal_tlhp_temuan_id?>">
				<input type="hidden" name="internal_tlhp_rekomendasi_id" value="<?=$rekomendasi->id?>">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
						</div>
						<div class="col-lg-6">
							<?php
							if (!$detail) 
							{
								?>
								<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Simpan Tindaklanjut <i class="fa fa-check"></i></button>
								<?php
							}
							else
							{
								?>
								<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-primary" name="submit" value="submit" style="width: 100%;">Ubah Tindaklanjut <i class="fa fa-check"></i></button>
								<?php
							}
							?>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	

		bsCustomFileInput.init();
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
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

		$('.select2').select2();	

		$('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_rencana_aksi').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('input[type="text"]').setMask();
	});
</script>