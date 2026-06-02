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
        <div class="form-group row">
          <div class="col-sm-12">
            <div class="row">
              <label class="col-sm-12 col-form-label">Berkas</label>
              <div class="col-sm-12">
                <div class="file-loading">
                  <input name="files[]" data-show-upload="false" class="file" type="file" accept="application/pdf" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                </div>
              </div>
            </div>
          </div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
        <input type="hidden" name="kode" value="<?=$kode?>">
        <input type="hidden" name="pegawai_id" value="<?=$pegawai_id?>">
        <input type="hidden" name="kategori" value="<?=$kategori?>">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
						</div>
						<div class="col-lg-6">
              <button type="button" class="btn btn-success btn-sm btn-block" id="upload" name="upload" value="upload"><img id="loading-lampiran-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Upload <i class="fa fa-check"></i></button>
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

    $('#upload').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-manage-lampiran')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/ewai/transaksi/save_kgb_lampiran/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("upload").disabled = true;
            $("#loading-lampiran-form").show();
					},
					success: function (dt) {
						document.getElementById("upload").disabled = false;
            $("#loading-lampiran-form").hide();
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
            loadListLampiran(dt.kgb_id, dt.pegawai_id);
					}
				});
			}
		});
	});
</script>
