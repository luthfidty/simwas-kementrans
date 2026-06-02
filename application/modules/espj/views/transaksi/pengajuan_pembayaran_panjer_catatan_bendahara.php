<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<form id="form-catatan">
	<div class="modal fade" id="form_modal">
		<div class="modal-dialog modal-lg">
			<div class="modal-content ffRoboto">
				<div class="modal-header">
					<h5 class="modal-title fs16 ffSystemUi fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				</div>
				<div class="modal-body p-2">
					<div class="col-lg-12">
						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<textarea type="text" class="form-control textarea" name="catatan_bendahara" id="catatan_bendahara" placeholder="Isi catatan disini..." rows="5" required><?=$spj_pelaksana->catatan_bendahara?></textarea>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer p-2 justify-content-between">
					<div class="col-lg-12">
						<div class="row">
							<div class="col-lg-6 pl-1">
								<button type="button" class="btn btn-sm btn-block btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
							</div>
							<div class="col-lg-6 pr-2">
								<input type="hidden" class="form-control" id="spj_panjer_id" name="spj_panjer_id" value="<?=$spj_panjer_id?>">
								<input type="hidden" class="form-control" id="spj_panjer_pelaksana_id" name="spj_panjer_pelaksana_id" value="<?=$spj_panjer_pelaksana_id?>">
								<input type="hidden" class="form-control" id="aktor" name="aktor" value="BENDAHARA">
								<button type="button" id="kirim_catatan_bendahara" class="btn btn-sm btn-block btn-success" name="kirim_catatan_bendahara" value="kirim_catatan_bendahara"><i class="fa fa-check"></i> Kirim</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>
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

		$('#kirim_catatan_bendahara').bind('click', function(e) {
			e.preventDefault();
			var catatan_bendahara = $("#catatan_bendahara").val().trim();
			if (catatan_bendahara == '') 
			{
				alert("Catatan harus diisi terlebih dahulu ya..");
			}
			else
			{
				var form = $('#form-catatan')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/espj/transaksi/save_verifikasi_panjer_catatan') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					success: function (dt) {
						if (dt.status == 'success') 
						{
							$("#form_modal").modal('hide');
						}
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
					}
				});
			}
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