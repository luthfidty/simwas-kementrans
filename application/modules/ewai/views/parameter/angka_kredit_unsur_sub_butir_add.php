<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
      <?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-unsur-sub-butir"'); ?>
			<div class="modal-body">
        <div class="form-group row">
					<label class="col-sm-3">Unsur</label>
					<div class="col-sm-9">
            <?=form_dropdown('unsur_id',$list_unsur,set_value('unsur_id',isset($default['unsur_id']) ? $default['unsur_id'] : $detail->unsur_id),'', "id='unsur_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
					</div>
				</div>
        <div class="form-group row">
					<label class="col-sm-3">Sub Unsur <img id="unsur_sub_id_loading" src="<?php echo base_url(); ?>loading.gif" style="display: none;"></label>
					<div class="col-sm-9">
            <?=form_dropdown('unsur_sub_id',$list_unsur_sub,set_value('unsur_sub_id',isset($default['unsur_sub_id']) ? $default['unsur_sub_id'] : $detail->unsur_sub_id),'', "id='unsur_sub_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3">Header Kegiatan</label>
					<div class="col-sm-9">
            <textarea rows="4" class="form-control form-control-sm textarea" name="header" id="header" placeholder="Header Kegiatan"><?=$detail->header?></textarea>
					</div>
				</div>
        <div class="form-group row">
					<label class="col-sm-3">Butir Kegiatan</label>
					<div class="col-sm-9">
            <textarea rows="4" class="form-control form-control-sm textarea" name="keterangan" id="keterangan" placeholder="Butir Kegiatan"><?=$detail->keterangan?></textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3">Yang Melaksanakan</label>
					<div class="col-sm-9">
						<?=form_dropdown('jabatan_id[]',$list_jabatan,set_value('jabatan_id',isset($default['jabatan_id']) ? $default['jabatan_id'] : $jabatan_id),'', "id='jabatan_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Jenjang' style='width: 100%;'")?>
					</div>
				</div>
        <div class="form-group row">
					<label class="col-sm-3">Satuan Output</label>
					<div class="col-sm-9">
            <?=form_dropdown('satuan_output_id',$list_satuan_output,set_value('satuan_output_id',isset($default['satuan_output_id']) ? $default['satuan_output_id'] : $detail->satuan_output_id),'', "id='satuan_output_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
					</div>
				</div>
        <div class="form-group row">
					<label class="col-sm-3">Angka Kredit</label>
					<div class="col-sm-9">
						<input type="number" class="form-control form-control-sm" name="angka_kredit" id="angka_kredit" value="<?=$detail->angka_kredit?>" placeholder="Angka Kredit">
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-3">Urutan</label>
					<div class="col-sm-9">
						<input type="number" class="form-control form-control-sm" name="urutan" id="urutan" value="<?=$detail->urutan?>" placeholder="Urutan">
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-sm btn-primary unsur-sub-butir-save" name="submit" value="submit" id="submit">Save changes</button>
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

    $('#unsur_id').on('change', function() {
			var unsur_id = $(this).val();
			var html = '<option value="0">Pilih Sub Unsur</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/ewai/parameter/get_sub_unsur') ?>",
				dataType: "json",
				data: {
					unsur_id: unsur_id
				},
				beforeSend: function() {
					$("#unsur_sub_id_loading").show();
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.keterangan + '</option>';
					});
					$('#unsur_sub_id').html(html);
				},
				complete: function() {
					$("#unsur_sub_id_loading").hide();
				}
			});
		});

    $('.unsur-sub-butir-save').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-unsur-sub-butir')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/ewai/parameter/angka_kredit_unsur_sub_butir_save/') ?>",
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
              unsur_sub_butir_list('ALL');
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
