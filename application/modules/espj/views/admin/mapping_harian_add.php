<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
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
					<label class="col-sm-4">Jenis SPJ</label>
					<div class="col-sm-8">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('spj_jenis_id', $list_jenis_spj, $detail->spj_jenis_id, '', "id='modal_spj_jenis_id' class='form-control select2' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Kategori SPJ</label>
					<div class="col-sm-8">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('spj_kategori_id', $list_kategori_spj, $detail->spj_kategori_id, '', "id='modal_spj_kategori_id' class='form-control select2' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Nominal</label>
					<div class="col-sm-8">
						<input type="text" alt="integer" class="form-control" name="nominal" id="nominal" value="<?=$detail->nominal * 1?>" placeholder="Nominal SPJ">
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

		$('#modal_spj_jenis_id').on('change', function() {
			var spj_jenis_id = $(this).val();
			var html = '<option value="">Pilih Kategori SPJ</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/espj/admin/get_kategori_spj') ?>",
				dataType: "json",
				data: {
					spj_jenis_id: spj_jenis_id
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$("#modal_spj_kategori_id").html(html);
				},
			});
		});
	});
</script>