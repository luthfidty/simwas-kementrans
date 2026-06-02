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
						<label>Tipe Pengawasan</label>
						<?=form_dropdown('tipe_id',$list_tipe_pengawasan,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $detail->tipe_id),'', "id='tipe_id' class='form-control select2' style='width: 100%;' required")?>
					</div>
					<div class="form-group">
						<label>Kode Sub Tipe Pengawasan</label>
						<input type="text" value="<?=$detail->kode?>" class="form-control" name="kode" placeholder="Kode Sub Tipe Pengawasan">
					</div>
					<div class="form-group">
						<label>Sub Tipe Pengawasan</label>
						<input type="text" value="<?=$detail->nama?>" class="form-control" name="nama" placeholder="Sub Tipe Pengawasan" required>
					</div>
				</div>

			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" value="<?=$detail->id?>" class="form-control" name="id">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary" name="submit" value="submit">Update changes</button>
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