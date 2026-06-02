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
	<div class="modal-dialog  modal-md">
		<div class="modal-content fs14">
			<div class="modal-header">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-struktur"'); ?>
			<div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Nama SOTK</label>
					<div class="col-sm-9">
						<input type="text" class="form-control nama" id="nama" name="nama" value="<?=$detail->nama?>" placeholder="Nama Struktur Organisasi" required>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Urutan</label>
					<div class="col-sm-9">
						<input type="number" class="form-control urutan" id="urutan" name="urutan" value="<?=$detail->urutan?>" placeholder="Urutan" required>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Gambar SOTK</label>
					<div class="col-sm-9">
                        <div class="file-loading">
                            <input name="files[]" multiple data-show-upload="false" class="file"
                                type="file" data-min-file-count="0" data-theme="fas"
                                accept="image/*">
                        </div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?');" type="submit" class="btn btn-primary waves-effect waves-light form-struktur-save" name="submit" value="submit"><img class="dnone form-struktur-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
    $(".file").fileinput({
        showPreview: false,
        showRemove: false,
        showUpload: false,
        showCancel: false,
        previewFileType: "image",
        browseClass: "btn btn-primary rounded-0 rounded-end",
        browseLabel: "Browse...",
    });

	$(document).ready(function () {
		$('.form-struktur-loading').hide(); 

		$("#form_modal").modal('show');

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

		$("#form-struktur").on("submit", function(e) {
			var form     = $('#form-struktur')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/sotk/struktur_organisasi_save2';
		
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
					$('.form-struktur-loading').show(); 
					$('.form-struktur-save').attr('disabled','disabled');
				},
				success: function (dt) {
					showToast(dt.msg, dt.status);

					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        $('.form-struktur-loading').hide(); 
                        $('.form-struktur-save').prop('disabled', false);
                    } else {
                        $('.form-struktur-loading').hide(); 
                        $('.form-struktur-save').prop('disabled', false);
                    }

                    loadListStruktur(dt.id);
				}
			});
			e.preventDefault();
		});
	});
</script>
