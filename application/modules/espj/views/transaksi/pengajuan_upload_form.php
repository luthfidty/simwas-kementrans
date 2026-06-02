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
.file-upload-indicator {
	display: none;
}
.file-actions {
	display: none;
}
.krajee-default.file-preview-frame .kv-file-content {
	width: 160px;
}
</style>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body p-2">
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-12 fw200 col-form-label">Lampiran</label>
						<div class="col-sm-12">
							<div class="file-loading">
								<input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-1">
	          <label class="col-sm-12">Jenis Lampiran</label>
	          <div class="col-sm-12">
	            <?= form_dropdown('jenis', $list_jenis_lampiran, set_value('jenis', isset($default['jenis']) ? $default['jenis'] : $jenis), '', "id='jenis' class='form-control form-control-sm' style='width: 100%;margin-top: -5px;'") ?>
	          </div>
	        </div>
					<div class="form-group row mb-0">
						<label class="col-sm-12 fw200 col-form-label">Keterangan Lampiran</label>
						<div class="col-sm-12">
							<textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Kosongkan jika tidak ada keterangan..."></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-sm-12">
					<div class="row">
						<div class="col-sm-6 pl-1">
							<button type="button" class="btn btn-danger" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-sm-6 pr-2">
							<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$internal_id?>">
							<input type="hidden" class="form-control" id="spj_id" name="spj_id" value="<?=$spj_id?>">
							<input type="hidden" class="form-control" id="pelaksana_id" name="pelaksana_id" value="<?=$pelaksana_id?>">
							<input type="hidden" class="form-control" id="pelaksana_detail_id" name="pelaksana_detail_id" value="<?=$pelaksana_detail_id?>">
							<button onclick="return confirm('Apakah data lampiran sudah sesuai?')" type="submit" id="upload" class="btn btn-success" name="upload" value="upload" style="width: 100%;"><i class="fa fa-check"></i> Upload</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});
	});
</script>
