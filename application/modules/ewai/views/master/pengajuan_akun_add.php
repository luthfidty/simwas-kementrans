<?php
$list_eselon_param = array(
	'' => 'Pilih Eselon',
	'Eselon 1' => 'Eselon 1',
	'Eselon 2' => 'Eselon 2',
	'Eselon 3' => 'Eselon 3',
	'Eselon 4' => 'Eselon 4',
);
$list_lokasi_param = array(
	'' => 'Pilih Lokasi',
	'KP' => 'Kantor Pusat',
	'KD' => 'Kantor Daerah',
);
?>
<div class="row">
	<div class="col-12">
		<div class="card shadow-none border">
			<div class="card-header">
				<h3 class="card-title fs16"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation "id="form-pengajuan-akun" '); ?>
			<div class="card-body">
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">NIP</label>
					<div class="col-sm-3">
						<input type="text" class="form-control" name="nip" placeholder="NIP" value="<?=$detail->nip?>">
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">Nama</label>
					<div class="col-sm-6">
						<input type="text" class="form-control" name="nama" value="<?=$detail->nama?>" placeholder="Nama">
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">Satuan Kerja</label>
					<div class="col-sm-4">
						<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $detail->satker_id),'', "id='satker_id' class='form-control select2' style='width: 100%;' required")?>
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">Nomor Telepon</label>
					<div class="col-sm-2">
						<input type="number" class="form-control" name="no_telp" value="<?=$detail->no_telp?>" placeholder="Nomor Telepon">
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">Alamat Email</label>
					<div class="col-sm-3">
						<input type="email" class="form-control" name="email" value="<?=$detail->email?>" placeholder="Alamat Email" required>
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">Roles / Peran</label>
					<div class="col-sm-2">
						<?=form_dropdown('role_id',$list_role,set_value('role_id',isset($default['role_id']) ? $default['role_id'] : $detail->role_id),'', "id='role_id' class='form-control select2' style='width: 100%;' required")?>
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">Pelaksana Pelayanan</label>
					<div class="col-sm-5">
						<?=form_dropdown('pelaksana',$list_pelaksana,set_value('pelaksana',isset($default['pelaksana']) ? $default['pelaksana'] : $detail->pelaksana),'', "id='pelaksana' class='form-control select2' style='width: 100%;'")?>
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">Username</label>
					<div class="col-sm-3">
						<input type="text" class="form-control" name="username" value="<?=$detail->username?>" placeholder="Username" required>
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">Password</label>
					<div class="col-sm-3">
						<input type="text" class="form-control" name="password" value="<?=$password?>" placeholder="Password" required>
					</div>
				</div>
				<?php 
				if ($detail) {
					?>
					<hr class="hr-dash">
					<div class="form-group row">
						<label class="col-sm-2 col-form-label">Template Email</label>
						<div class="col-sm-10">
							<?=$detail->template_email?>
						</div>
					</div>
					<?php
				}
				?>
				<hr class="hr-dash">
				<div class="form-group row mb-0">
					<div class="col-sm-6">
						<a href="<?php echo site_url();?>ewai/master/pengajuan_akun" class="btn btn-block btn-sm btn-danger">Kembali</a>
					</div>
					<div class="col-sm-6">
						<input type="hidden" class="form-control" name="id" value="<?=$id?>">
						<button type="submit" class="btn btn-success btn-sm btn-block">
							<i class="mdi mdi-check me-1"></i> Simpan
						</button>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	
		
		$('#form-pengajuan-akun').on('submit', function(e) {
			e.preventDefault();

			if (!confirm('Apakah anda yakin data yang dimasukan sudah benar?')) {
				return false;
			}

			var form = $('#form-pengajuan-akun')[0];
			var data = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/master/save_pengajuan_akun';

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
					if (dt.status == 'success') {
						showToast(dt.msg, dt.status);

						setTimeout(function () {
							window.location.href = '<?php echo site_url(); ?>ewai/master/pengajuan_akun';
						}, 1000);
					} else {
						showToast(dt.msg, dt.status); 
					}
				},
				error: function () {
					showToast('Terjadi kesalahan saat mengirim data.', 'error');
				}
			});
		});
	});
</script>
