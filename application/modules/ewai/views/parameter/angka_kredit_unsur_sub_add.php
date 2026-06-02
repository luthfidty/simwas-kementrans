<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
      <?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-unsur-sub"'); ?>
			<div class="modal-body">
        <div class="form-group row">
					<label class="col-sm-4">Unsur</label>
					<div class="col-sm-8">
            <?=form_dropdown('unsur_id',$list_unsur,set_value('unsur_id',isset($default['unsur_id']) ? $default['unsur_id'] : $detail->unsur_id),'', "id='unsur_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Sub Unsur</label>
					<div class="col-sm-8">
            <textarea rows="4" class="form-control form-control-sm" name="keterangan" id="keterangan" placeholder="Sub Unsur"><?=$detail->keterangan?></textarea>
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-4">Urutan</label>
					<div class="col-sm-8">
						<input type="number" class="form-control form-control-sm" name="urutan" id="urutan" value="<?=$detail->urutan?>" placeholder="Urutan">
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-sm btn-primary unsur-sub-save" name="submit" value="submit" id="submit">Save changes</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
    const Toast = Swal.mixin({
      toast: true,
      position: 'bottom-end',
      showConfirmButton: false,
      timer: 3000
    });

		$('#form_modal').modal('show');

    $('.select2').select2();

    $('.unsur-sub-save').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-unsur-sub')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/ewai/parameter/angka_kredit_unsur_sub_save/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
          beforeSend: function() {
						document.getElementById("submit").disabled = true;
					},
					success: function (dt) {
            if (dt.status == 'success')
            {
              unsur_sub_list();
            }
						document.getElementById("submit").disabled = false;
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
					}
				});
			}
		});
	});
</script>
