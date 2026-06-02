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
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-lampiran"'); ?>
<div class="modal fade" id="form-manage-lampiran-modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body ffRoboto fs14 p-2">
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-12 fw200 col-form-label">Lampiran</label>
						<div class="col-sm-12">
							<div class="file-loading">
								<input name="files[]" data-show-upload="false" class="file" type="file" <?php if ($kategori != 'SURAT PENUGASAN') { echo 'multiple'; } ?> data-min-file-count="0" data-theme="fas" <?php if ($kategori == 'SURAT PENUGASAN' || $kategori == 'BUKTI SERAH TERIMA') { echo 'accept="application/pdf"'; } else { echo 'accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*"'; } ?>>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<label class="col-sm-12 fw200 col-form-label">Keterangan Lampiran</label>
						<div class="col-sm-12">
							<textarea type="text" class="form-control form-control-sm" name="keterangan" id="keterangan" placeholder="Kosongkan jika tidak ada keterangan..."></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer p-2 ffRoboto justify-content-between">
				<div class="col-sm-12">
					<div class="row">
						<div class="col-sm-6 pl-1">
							<button type="button" class="btn btn-danger fs14" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-sm-6 pr-2">
							<input type="hidden" class="form-control" id="daftar_hadir_id" name="daftar_hadir_id" value="<?=$daftar_hadir_id?>">
							<input type="hidden" class="form-control" id="kategori" name="kategori" value="<?=$kategori?>">
							<button type="submit" name="submit" value="submit" class="btn btn-success fs14 btn-block form-manage-lampiran-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-manage-lampiran-loading" src="<?php echo base_url(); ?>loading.gif"> Unggah Lampiran <i class="fa fa-check-circle"></i></button>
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
		$("#form-manage-lampiran-modal").modal({
			show:true,
			backdrop:'static'
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form-manage-lampiran").on("submit", function(e) {
			var form     = $('#form-manage-lampiran')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/daftar_hadir_lampiran_save';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-manage-lampiran-loading').show(); 
					$('.form-manage-lampiran-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							loadDaftarHadirDetail('<?=$daftar_hadir_id?>');
							$('#form-manage-lampiran-modal').modal('hide');
							$('.form-manage-lampiran-loading').hide(); 
							$('.form-manage-lampiran-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-manage-lampiran-loading').hide(); 
							$('.form-manage-lampiran-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>
