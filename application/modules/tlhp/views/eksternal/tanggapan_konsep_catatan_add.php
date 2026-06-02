<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg fs14 ffRoboto">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group mb-0 row">
					<div class="col-sm-12">
						<textarea type="text" class="form-control textarea" name="catatan_bpk" placeholder="Masukan telaah / catatan BPK" required><?=$detail->catatan_bpk?></textarea>
					</div>
				</div>
				<input type="hidden" class="form-control" name="eksternal_konsep_id" value="<?=$eksternal_konsep_id?>">
				<input type="hidden" class="form-control" name="eksternal_konsep_temuan_id" value="<?=$eksternal_konsep_temuan_id?>">
				<input type="hidden" class="form-control" name="eksternal_konsep_temuan_tanggapan_id" value="<?=$eksternal_konsep_temuan_tanggapan_id?>">
			</div>
			<div class="modal-footer justify-content-between">
				<button onclick="return confirm('Apakah data sudah benar?');" type="submit" id="simpan" class="btn btn-success btn-sm" name="submit" value="submit" style="width: 100%;">Simpan Catatan <i class="fa fa-check"></i></button>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

        tinymce.init({
            selector: '.textarea',
            plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
            menubar: 'file edit view insert format tools table help',
            toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
            height: 300,
            toolbar_mode: 'sliding',
            setup: function(editor) {
                editor.on('change', function() {
                editor.save();
                });
            }
        });
	});
</script>