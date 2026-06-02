<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-sm-4">Tahun</label>
					<div class="col-sm-8">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $tahun, '', "id='modal_tahun' class='form-control select2' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Provinsi</label>
					<div class="col-sm-8">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('provinsi_id', $list_provinsi, $detail->provinsi_id, '', "id='modal_provinsi_id' class='form-control select2' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Kabupaten / Kota</label>
					<div class="col-sm-8">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('kabkota_id', $list_kabkota, $detail->kabkota_id, '', "id='modal_kabkota_id' class='form-control select2' style='width:100%;'")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Keterangan</label>
					<div class="col-sm-8">
						<textarea name="keterangan" placeholder="Keterangan" class="form-control" rows="6"><?=$detail->keterangan?></textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Tarif Pejabat Negara / Pejabat Eselon I</label>
					<div class="col-sm-8">
						<input type="text" alt="integer" class="form-control" name="nominal_a" id="nominal_a" value="<?=$detail->nominal_a * 1?>" placeholder="Tarif Pejabat Negara / Pejabat Eselon I">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Tarif Pejabat Negara Lainnya / Pejabat Eselon II</label>
					<div class="col-sm-8">
						<input type="text" alt="integer" class="form-control" name="nominal_b" id="nominal_b" value="<?=$detail->nominal_b * 1?>" placeholder="Tarif Pejabat Negara Lainnya / Pejabat Eselon II">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Tarif Pejabat Eselon III / Golongan IV</label>
					<div class="col-sm-8">
						<input type="text" alt="integer" class="form-control" name="nominal_c" id="nominal_c" value="<?=$detail->nominal_c * 1?>" placeholder="Tarif Pejabat Eselon III / Golongan IV">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Tarif Pejabat Eselon IV / Golongan III/II/I</label>
					<div class="col-sm-8">
						<input type="text" alt="integer" class="form-control" name="nominal_d" id="nominal_d" value="<?=$detail->nominal_d * 1?>" placeholder="Tarif Pejabat Eselon IV / Golongan III/II/I">
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary" name="submit" value="submit">Save changes</button>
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

		$('#modal_provinsi_id').on('change', function() {
			var provinsi_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua Kabupaten/Kota</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/audit/manajemen/get_kabkota') ?>",
				dataType: "json",
				data: {
					tujuan_provinsi_id: provinsi_id
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$("#modal_kabkota_id").html(html);
				},
			});
		});
	});
</script>