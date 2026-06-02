<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_bukti" '); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header" style="padding: 10px 15px">
				<h5 class="ffRoboto fs16 m-0"><b><?=$toolbar_title?></b></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body ffRoboto">
				<div class="col-lg-12 mb-4 p-0">
          			<?= form_dropdown('penerima_by', $list_penerima, set_value('penerima_by', isset($default['penerima_by']) ? $default['penerima_by'] : $penerima_by), '', "id='penerima_by' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
				</div>
				<div class="col-lg-12 row p-0 m-0">
					<input type="hidden" value="<?=$spj_id?>" name="spj_id">
					<input type="hidden" value="<?=$spj_pelaksana_id?>" name="spj_pelaksana_id">
					<input type="hidden" value="<?=$lampiran_id?>" name="lampiran_id">
					<div class="col-lg-12 p-0">
						<button type="button" id="save" class="btn btn-success btn-sm btn-block" name="submit" value="submit">Simpan</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close() ?>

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

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

		$('#save').bind('click', function(e) {
			e.preventDefault();
			var penerima_by = $("#penerima_by").val();
			if (penerima_by != '')
			{
				$.ajax({
					type: 'post',
					url: '<?php echo site_url('espj/transaksi/save_bukti_fisik_penerimaan') ?>',
					data: $('#form_bukti').serialize(),
					dataType: 'json',
					success: function(dt) {
						if (dt.status == 'success')
						{
							$('#form_modal').modal('toggle');
							load_result();
						}
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
					}
				});
			}
			else
			{
				Toast.fire({
					icon: 'warning',
					title: 'Penerima tidak boleh kosong'
				});
			}
		});
	});
</script>
