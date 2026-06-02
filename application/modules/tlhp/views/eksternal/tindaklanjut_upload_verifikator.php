<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title ffSystemUi fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body fs14 ffRoboto">
				<div class="form-group row">
					<label class="col-sm-12 col-form-label">Lampiran</label>
					<div class="col-sm-12">
						<div class="file-loading">
							<input name="files[]" class="file" type="file" multiple data-show-upload="false" data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
						</div>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-12 col-form-label">Keterangan</label>
					<div class="col-sm-12">
						<textarea type="text" class="form-control form-control-sm" name="keterangan" id="keterangan" placeholder="Keterangan"><?=$detail->keterangan?></textarea> 
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between fs14 ffRoboto">
				<input type="hidden" name="rekomendasi_satker_id" value="<?=$rekomendasi_satker_id?>">
				<input type="hidden" name="tindaklanjut_id" value="<?=$tindaklanjut_id?>">
				<input type="hidden" name="lampiran_id" value="<?=$lampiran_id?>">
				<div class="col-lg-12">
					<div class="form-group mb-0 row">
						<div class="col-lg-12">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success btn-block fs14" name="submit" value="submit">Upload Lampiran <i class="fa fa-upload"></i></button>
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
	});
</script>