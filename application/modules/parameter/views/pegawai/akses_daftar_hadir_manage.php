<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content modal-md">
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
						<label>Pegawai</label>
						<?=form_dropdown('users_id',$list_pegawai,set_value('users_id',isset($default['users_id']) ? $default['users_id'] : $detail->users_id),'', "id='users_id' class='form-control select2' style='width: 100%;' required")?>
					</div>
                    <div class="form-group">
						<label>Bagian</label>
						<?=form_dropdown('pelaksana_bidang_id',$list_bidang,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $detail->pelaksana_bidang_id),'', "id='pelaksana_bidang_id' class='form-control select2' style='width: 100%;' required")?>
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
	});
</script>