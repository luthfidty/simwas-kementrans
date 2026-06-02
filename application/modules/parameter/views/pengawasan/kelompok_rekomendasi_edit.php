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
						<label>Kode Rekomendasi</label>
						<input type="text" class="form-control" name="kode" placeholder="Kode Rekomendasi" required>
					</div>
					<div class="form-group">
						<label>Keterangan</label>
						<textarea type="text" class="form-control" name="keterangan" placeholder="Keterangan"></textarea>
					</div>
					<div class="form-group">
						<label>Kategori <span class="text-danger">*</span></label>
						<select name="kategori" class="form-control" required>
							<option value="">-- Pilih Kategori --</option>
							<option value="INTERNAL" <?php echo (isset($detail->kategori) && $detail->kategori == 'INTERNAL') ? 'selected' : ''; ?>>INTERNAL</option>
							<option value="EKSTERNAL" <?php echo (isset($detail->kategori) && $detail->kategori == 'EKSTERNAL') ? 'selected' : ''; ?>>EKSTERNAL</option>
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
	});
</script>