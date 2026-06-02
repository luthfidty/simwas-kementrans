<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
	<div class="modal fade" id="form_modal">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				</div>
				<div class="modal-body p-2">
					<div class="col-lg-12">
						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<textarea type="text" class="form-control textarea" name="catatan" placeholder="Isi catatan disini..." rows="5" required><?=$spj->catatan_bendahara?></textarea>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer p-2 justify-content-between">
					<div class="col-lg-12">
						<div class="row">
							<div class="col-lg-6 pl-1">
								<button type="button" class="btn btn-danger btn-block" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
							</div>
							<div class="col-lg-6 pr-2">
								<input type="hidden" class="form-control" name="spj_non_id" value="<?=$spj_non_id?>">
								<input type="hidden" class="form-control" id="aktor" name="aktor" value="BENDAHARA">
								<button onclick="return confirm('Apakah data yang dimasukan sudah benar?')" type="submit" class="btn btn-success btn-block" name="submit" value="submit"><i class="fa fa-check"></i> Kirim</button>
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
