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
				<div style="margin: 10px;">
					<div class="form-group">
						<label>Kode Kelompok Temuan</label>
						<input type="text" class="form-control" name="kode" placeholder="Kode Kelompok Temuan">
					</div>
					<div class="form-group">
						<label>Nama Kelompok Temuan</label>
						<input type="text" class="form-control" name="nama" placeholder="Nama Kelompok Temuan" required>
					</div>
					<div class="form-group">
						<label>Kategori <span class="text-danger">*</span></label>
						<select name="kategori" class="form-control" required>
							<option value="">-- Pilih Kategori --</option>
							<option value="INTERNAL">INTERNAL</option>
							<option value="EKSTERNAL">EKSTERNAL</option>
						</select>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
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
	});
</script>