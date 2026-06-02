<?php
$list_ttd = array(
	'' => 'Pilih Satu',
	'1' => 'Ya',
	'0' => 'Tidak',
);
$list_golongan_biaya = array(
	'' => 'Pilih Satu',
	'A' => 'A',
	'B' => 'B',
	'C' => 'C',
	'D' => 'D',
	'E' => 'E',
);
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'id="form-user" class="form-horizontal form-validation"'); ?>
			<div class="modal-header">
				<h4 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body" style="overflow-y: auto;">
				<div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Email</label>
					<div class="col-sm-12">
						<input type="email" class="form-control" name="email" value="<?=$detail->email?>" placeholder="Alamat Email" required>
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Username</label>
					<div class="col-sm-12">
						<input type="text" class="form-control" name="username" value="<?=$detail->username?>" placeholder="Username" autocomplete="off" required>
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Password</label>
					<div class="col-sm-12">
						<input type="password" class="form-control" name="password_hash" value="xxxxxxxx" placeholder="Password" autocomplete="off" required>
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Konfirmasi Password</label>
					<div class="col-sm-12">
						<input type="password" class="form-control" name="password_confirm" value="xxxxxxxx" placeholder="Password" autocomplete="off" required>
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Display Name</label>
					<div class="col-sm-12">
						<input type="text" class="form-control" name="display_name" value="<?=$detail->display_name?>" placeholder="Display Name" required>
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Role</label>
					<div class="col-sm-12">
						<?=form_dropdown('role_id',$list_role,set_value('role_id',isset($default['role_id']) ? $default['role_id'] : $detail->role_id),'', "id='role_id' class='form-control select2' style='width: 100%;' required")?>
					</div>
				</div>
			</div>
            <div class="modal-footer">
				<input type="hidden" class="form-control" name="users_id" value="<?=$users_id?>">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-primary waves-effect waves-light btn-block form-user-save" name="submit" value="submit"><img class="dnone form-user-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#form_modal").modal('show');

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

		$('#form-user').on('submit', function(e) {
			e.preventDefault();
			var form = $('#form-user')[0];
			var data = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/master/save_pengguna';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				success: function (dt) {
					$("#form_modal").modal('hide');
					showToast(dt.msg, dt.status);
					loadTable();
				},
				error: function () {
					showToast('Terjadi kesalahan saat mengirim data.', 'error');
				}
			});
		});
	});
</script>
