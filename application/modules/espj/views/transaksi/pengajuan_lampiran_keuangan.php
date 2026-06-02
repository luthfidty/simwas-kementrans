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
	<div class="modal-dialog modal-md ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
            <?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-lampiran"'); ?>
            <div class="modal-body">
                <div class="form-group row mb-3">
                    <div class="col-sm-12">
                        <div class="file-loading">
                            <input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label class="col-sm-4">Keterangan Lampiran</label>
                    <div class="col-sm-8">
                        <textarea type="text" class="form-control form-control-sm" name="keterangan" id="keterangan" placeholder="Kosongkan jika tidak ada keterangan..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <input type="hidden" name="kode" value="ALL">
                <input type="hidden" name="spj_id" value="<?=$spj_id?>">
                <input type="hidden" name="spj_pelaksana_id" value="ALL">
                <input type="hidden" name="internal_id" value="<?=$internal_id?>">
                <input type="hidden" name="kategori_spj" value="<?=$kategori_spj?>">
                <input type="hidden" name="kategori_lampiran" value="<?=$kategori_lampiran?>">
                <input type="hidden" name="jenis" value="0">
                <div class="col-lg-12">
                    <div class="form-group row mb-0">
                        <div class="col-sm-6">
                            <button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
                        </div>
                        <div class="col-lg-6">
                            <button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-sm btn-block" id="upload" name="upload" value="upload"> Upload <i class="fa fa-check"></i></button>
                        </div>
                    </div>
                </div>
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
        show:true,
        backdrop:'static'
        });
	});
</script>
