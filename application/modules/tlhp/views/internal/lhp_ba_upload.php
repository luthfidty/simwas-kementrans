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
          <label class="col-sm-4">Nomor Berita Acara</label>
          <div class="col-sm-8">
            <input type="text" name="kode" value="<?=$detail->kode?>" class="form-control form-control-sm" placeholder="Nomor Berita Acara" required/>
          </div>
        </div>
        <div class="form-group row mb-3">
          <label class="col-sm-4">Tanggal Berita Acara</label>
          <div class="col-sm-8">
            <div class="input-group date" id="tanggal" data-target-input="nearest">
              <input type="text" value="<?=$tanggal?>" name="tanggal" class="form-control form-control-sm tanggal datetimepicker-input" data-target="#tanggal" placeholder="Tanggal Berita Acara" required/>
              <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
              </div>
            </div>
          </div>
        </div>
        <?php
        if ($detail->file_pendukung != '')
        {
          ?>
          <div class="form-group row mb-3">
            <label class="col-sm-4">Lampiran</label>
            <div class="col-sm-8">
              <a href="<?=base_url().'uploads/lampiran/tlhp/internal/'.$detail->file_pendukung?>" target="_blank"><?=$detail->file_pendukung?></a>
            </div>
            <div class="col-sm-4"></div>
            <div class="col-sm-8">
              <input type="checkbox" value="1" id="ubah-lampiran" name="ubah_lampiran" /> Ubah Lampiran
            </div>
          </div>
          <?php
        }
        ?>
        <div class="form-group row mb-0 input-file" <?php if ($detail->file_pendukung != '') { echo "style='display:none;'"; } ?>>
          <div class="col-sm-12">
            <div class="file-loading">
              <input name="files[]" data-show-upload="false" class="file" type="file" data-min-file-count="0" data-theme="fas" accept="application/pdf">
            </div>
          </div>
        </div>
			</div>
			<div class="modal-footer justify-content-between">
        <input type="hidden" name="id" value="<?=$id?>">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
						</div>
						<div class="col-lg-6">
              <button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-sm btn-block" id="submit" name="submit" value="submit"> Simpan <i class="fa fa-check"></i></button>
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

    $('#ubah-lampiran').bind('click', function () {
			if ($(this).is(':checked')) {
				$('.input-file').show();
			}
			else{
				$('.input-file').hide();
			}
		});

    $('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});
	});
</script>
