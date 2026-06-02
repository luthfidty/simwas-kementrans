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
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg fs14 ffRoboto">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-sm-12 col-form-label">Judul Lampiran</label>
					<div class="col-sm-12">
						<input type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Judul Lampiran" value="<?=$detail->keterangan?>" required/> 
					</div>
				</div>
				<?php
				if ($id == '') {
					?>
					<div class="form-group row">
						<label class="col-sm-12 col-form-label">Lampiran</label>
						<div class="col-sm-12">
							<div class="file-loading">
								<input name="files[]" id="files" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
							</div>
						</div>
					</div>
					<?php
				} else {
					?>
					<div class="form-group row">
						<label class="col-sm-12 col-form-label">Lampiran</label>
						<div class="col-sm-12">
							<a href="<?= base_url() . 'uploads/lampiran/tlhp/' . $detail->file_pendukung ?>" target="_blank" title="<?= $detail->file_pendukung ?>"><?=$detail->file_pendukung?></a>
						</div>
					</div>
					<?php
				}
				?>
				<input type="hidden" class="form-control" name="id" value="<?=$id?>">
				<input type="hidden" class="form-control" name="eksternal_konsep_id" value="<?=$eksternal_konsep_id?>">
				<input type="hidden" class="form-control" name="eksternal_konsep_temuan_id" value="<?=$eksternal_konsep_temuan_id?>">
				<input type="hidden" class="form-control" name="eksternal_konsep_temuan_tanggapan_id" value="<?=$eksternal_konsep_temuan_tanggapan_id?>">
			</div>
			<div class="modal-footer justify-content-between">
				<button onclick="return confirm('Apakah data sudah benar?');" type="submit" id="simpan" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Simpan Lampiran <i class="fa fa-upload"></i></button>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>

<script type="text/javascript">
	$(document).ready(function(){
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});
	});
</script>