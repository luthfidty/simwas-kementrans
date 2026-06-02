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
					<div class="form-group row">
						<label class="col-sm-2 col-form-label">Provinsi</label>
						<div class="col-sm-10">
							<?=form_dropdown('provinsi_id',$list_provinsi,set_value('provinsi_id',isset($default['provinsi_id']) ? $default['provinsi_id'] : $detail->provinsi_id),'', "id='provinsi_id' class='form-control select2' style='width: 100%;' required")?>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-2 col-form-label">KabKota</label>
						<div class="col-sm-10">
							<input type="text" value="<?=$detail->nama?>" class="form-control" name="nama" placeholder="Nama Kabupaten / Kota" required>
						</div>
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