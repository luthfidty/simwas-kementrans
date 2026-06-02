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
        <div class="form-group row mb-0">
          <div class="col-sm-12">
            <table class="table table-sm table-bordered ffRoboto mb-0">
              <tr class="fw800">
                <td colspan="2" align="center">Bukti Serah Terima</td>
              </tr>
              <tr class="fw800">
                <td>Lampiran</td>
                <td>Aksi</td>
              </tr>
              <?php
              foreach ($lampiran as $row)
              {
                ?>
                <tr id="space-modal-serahterima-<?=$row->id?>">
                  <td>
                    Tanggal : <?=tanggal($row->created_on)?><br>
                    <a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank"><?=$row->file_pendukung?></a>
                  </td>
                  <td align="center" width="1%"><button type="button" class="btn btn-xs btn-block btn-danger hapus-bukti-serah-terima" id="<?=$row->id?>"><i class="fa fa-trash"></i></button></td>
                </tr>
                <?php
              }
              ?>
            </table>
          </div>
        </div>
        <hr class="hr-dash">
        <div class="form-group row mb-3">
          <label class="col-sm-4">Tanggal Serah Terima</label>
          <div class="col-sm-8">
            <div class="input-group date" id="tanggal" data-target-input="nearest">
              <input type="text" value="<?=date('Y-m-d')?>" name="tanggal" class="form-control form-control-sm tanggal datetimepicker-input" data-target="#tanggal" placeholder="Tanggal Serah Terima" required/>
              <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group row mb-0 input-file">
          <div class="col-sm-12">
            <div class="file-loading">
              <input name="files[]" data-show-upload="false" class="file" type="file" data-min-file-count="0" data-theme="fas" accept="application/pdf">
            </div>
          </div>
        </div>
			</div>
			<div class="modal-footer justify-content-between">
        <input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
						</div>
						<div class="col-lg-6">
              <button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-sm btn-block" id="submit" name="submit" value="submit"> Upload <i class="fa fa-check"></i></button>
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

    const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

    $('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});

    $('.hapus-bukti-serah-terima').bind('click', function(e) {
			e.preventDefault();
      var setuju = confirm('Apakah anda yakin bukti ini akan dihapus?');
			if(setuju==true)
			{
        var lampiran_id = $(this).attr('id');
        $.ajax({
          url: '<?php echo site_url(); ?>audit/manajemen/pelaksanaan_serah_terima_hapus/'+btoa(lampiran_id),
          dataType: 'json',
          success: function (dt) {
            Toast.fire({
              icon: dt.status,
              title: dt.msg
            });
            if (dt.status == 'success')
            {
              $('#space-modal-serahterima-'+lampiran_id).remove();
            }
          }
        });
      }
    });
	});
</script>
