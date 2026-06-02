<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-link"'); ?>
<div class="modal fade" id="form-manage-link-modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body ffRoboto fs14 p-2">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-12">
							<textarea type="text" class="form-control form-control-sm" rows="5" name="link_zoom" placeholder="Masukan link Zoom..."><?=$detail->link_zoom?></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer p-2 ffRoboto justify-content-between">
				<div class="col-sm-12">
					<div class="row">
						<div class="col-sm-6 pl-1">
							<button type="button" class="btn btn-danger fs14" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-sm-6 pr-2">
							<input type="hidden" class="form-control" id="daftar_hadir_id" name="daftar_hadir_id" value="<?=$daftar_hadir_id?>">
							<button type="submit" name="submit" value="submit" class="btn btn-success fs14 btn-block form-manage-link-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-manage-link-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan Link Zoom <i class="fa fa-check-circle"></i></button>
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
		$("#form-manage-link-modal").modal({
			show:true
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form-manage-link").on("submit", function(e) {
			var form     = $('#form-manage-link')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/daftar_hadir_link_save';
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
					$('.form-manage-link-loading').show(); 
					$('.form-manage-link-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							loadDaftarHadirDetail('<?=$daftar_hadir_id?>');
							$('#form-manage-link-modal').modal('hide');
							$('.form-manage-link-loading').hide(); 
							$('.form-manage-link-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-manage-link-loading').hide(); 
							$('.form-manage-link-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>
