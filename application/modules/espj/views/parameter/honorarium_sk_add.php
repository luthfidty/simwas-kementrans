<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-sm-12">Tahun</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $tahun, '', "id='tahun' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-12">Jabatan</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('sk_jabatan_id', $list_sk_jabatan, $detail->sk_jabatan_id, '', "id='sk_jabatan_id' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
						<input type="hidden" name="sk_jabatan_nama" id="sk_jabatan_nama" value="<?=$detail->sk_jabatan_nama?>">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-12">Tarif</label>
					<div class="col-sm-12">
						<input type="text" alt="integer" class="form-control form-control-sm" name="tarif" id="tarif" value="<?=$detail->tarif * 1?>" placeholder="Persentase Potongan">
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-sm btn-primary" name="submit" value="submit">Save changes</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	

		$('.select2').select2();

		$('input[type="text"]').setMask();

        $('#sk_jabatan_id').bind('change', function(e) {
			e.preventDefault();
            var jabatan = $("#sk_jabatan_id option:selected").text();
		    $('#sk_jabatan_nama').val(jabatan);
		});
	});
</script>