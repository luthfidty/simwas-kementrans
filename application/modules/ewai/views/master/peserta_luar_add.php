<style>
	.select2-container {
		z-index: 999999 !important;
	}
	.select2-dropdown {
		z-index: 999999 !important;
	}
</style>


<div class="modal fade" id="form_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><?= $toolbar_title ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          </button>
      </div>
      <?php echo form_open($this->uri->uri_string(), 'class="form-validation" id="form-peserta-luar" '); ?>
		<div class="modal-body">
			<div class="form-group row">
				<label class="col-sm-4">NIP</label>
				<div class="col-sm-8">
					<input type="number" class="form-control" name="nip" id="nip" value="<?=$detail->nip?>" placeholder="Nomor Induk Pegawai">
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">Nama Lengkap</label>
				<div class="col-sm-8">
					<input type="text" class="form-control" name="nama" id="nama" value="<?=$detail->nama?>" placeholder="Nama Lengkap" required>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">Jabatan</label>
				<div class="col-sm-8">
					<input type="text" class="form-control" name="jabatan" id="jabatan" value="<?=$detail->jabatan?>" placeholder="Jabatan">
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">Pangkat - Golongan</label>
				<div class="col-sm-8">
					<input type="text" class="form-control" name="pangkat_golongan" id="pangkat_golongan" value="<?=$detail->pangkat_golongan?>" placeholder="Pangkat - Golongan">
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">Instansi / Kementerian / Lembaga</label>
				<div class="col-sm-8">
					<input type="text" class="form-control" name="instansi" id="instansi" value="<?=$detail->instansi?>" placeholder="Instansi / Kementerian / Lembaga">
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">Unit Kerja</label>
				<div class="col-sm-8">
					<input type="text" class="form-control" name="unit_kerja" id="unit_kerja" value="<?=$detail->unit_kerja?>" placeholder="Unit Kerja">
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">NPWP</label>
				<div class="col-sm-8">
					<input type="number" class="form-control" name="npwp" id="npwp" value="<?=$detail->npwp?>" placeholder="Nomor NPWP">
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">Bank</label>
				<div class="col-sm-8">
					<?= str_replace(array("\r", "\n"), '', form_dropdown('bank_id', $list_bank, $detail->bank_id, '', "class='form-control select2'")) ?>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">Nomor Rekening</label>
				<div class="col-sm-8">
					<input type="number" class="form-control" name="rekening_no" id="rekening_no" value="<?=$detail->rekening_no?>" placeholder="Nomor Rekening">
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">Nama Rekening</label>
				<div class="col-sm-8">
					<input type="text" class="form-control" name="rekening_nama" id="rekening_nama" value="<?=$detail->rekening_nama?>" placeholder="Nama Rekening">
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">Nomor Handphone</label>
				<div class="col-sm-8">
					<input type="number" class="form-control" name="telepon_no" id="telepon_no" value="<?=$detail->telepon_no?>" placeholder="Nomor Handphone">
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-4">Alamat Email</label>
				<div class="col-sm-8">
					<input type="text" class="form-control" name="email" id="email" value="<?=$detail->email?>" placeholder="Alamat Email">
				</div>
			</div>
		</div>
		<div class="modal-footer">
			<input type="hidden" name="id" value="<?=$detail->id?>">
			<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
			<button type="submit" class="btn btn-primary waves-effect waves-light" name="submit" value="submit">Simpan</button>
		</div>
		<?php echo form_close()?>
    </div>
  </div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	

		$('.select2').select2({
			dropdownParent: $('#form_modal')
		});

		$('#form-peserta-luar').on('submit', function(e) {
			e.preventDefault();

			if (!confirm('Apakah anda yakin data yang dimasukan sudah benar?')) {
				return false;
			}

			var form = $('#form-peserta-luar')[0];
			var data = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/master/peserta_luar_save';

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
					showToast(dt.msg, dt.status);

					if (dt.status == 'success') {
						$('#form_modal').modal('hide');
						peserta_luar_table();
					}
				},
				error: function () {
					showToast('Terjadi kesalahan saat mengirim data.', 'error');
				}
			});
		});
	});
</script>