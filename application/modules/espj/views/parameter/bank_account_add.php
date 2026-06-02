<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content fs14 ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-sm-4">User SIMWAS</label>
					<div class="col-sm-8">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('users_id', $list_pegawai, $detail->users_id, '', "class='form-control form-control-sm select2' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Bank Name</label>
					<div class="col-sm-8">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('bank_id', $list_bank, $detail->bank_id, '', "class='form-control form-control-sm select2' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Account Number</label>
					<div class="col-sm-8">
						<input type="text" class="form-control form-control-sm" name="account_number" id="account_number" value="<?=$detail->account_number?>" placeholder="Nomor Rekening" required>
					</div>
				</div>
                <div class="form-group row">
					<label class="col-sm-4">Account Name</label>
					<div class="col-sm-8">
						<input type="text" class="form-control form-control-sm" name="account_name" id="account_name" value="<?=$detail->account_name?>" placeholder="Nama Rekening" required>
					</div>
				</div>
                <div class="form-group row">
					<label class="col-sm-4">Email Address</label>
					<div class="col-sm-8">
						<input type="email" class="form-control form-control-sm" name="email" id="email" value="<?=$detail->email?>" placeholder="Alamat Email">
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary btn-sm" name="submit" value="submit">Save changes</button>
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