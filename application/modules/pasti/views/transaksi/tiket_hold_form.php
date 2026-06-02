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
		<div class="modal-content fs14">
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control form-control-sm textarea" name="deskripsi_pending" rows="5" placeholder="Isi alasan penundaan..."><?=$detail->deskripsi_pending?></textarea>
						</div>
                        <hr class="hr-dash mb-0">
                        <div class="form-group row mb-1">
                            <label class="col-sm-12 col-form-label">Bukti Pendukung</label>
                            <div class="col-sm-12">
                                <div class="file-loading">
                                    <input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                                </div>
                            </div>
                        </div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between ffRoboto">
				<input type="hidden" name="tiket_id" value="<?=$tiket_id?>">
				<button onclick="return confirm('Apakah anda yakin akan menunda proses pengerjaan tiket ini?');" class="btn btn-md btn-warning btn-block rounded-pill mb-1 fs14 fw800" type="submit" value="pending" name="pending">Tunda Proses Pengerjaan <i class="fa fa-clock-o"></i></button>
			</div>
		    <?php echo form_close()?>
		</div>
	</div>
</div>
<script type="text/javascript">
    $(".file").fileinput({
        showPreview: false,
        previewFileType: "image",
        browseClass: "btn btn-default",
        browseLabel: "Browse...",
    });

	$(document).ready(function(){
		$("#form_modal").modal({
			show:true
		});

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
	});
</script>