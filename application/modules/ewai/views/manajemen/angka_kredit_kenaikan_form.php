<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<?php echo form_open($this->uri->uri_string(), 'id="form-kenaikan" class="form-horizontal form-validation"'); ?>
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <div class="form-group mb-0 row">
                    <label class="col-sm-6 col-form-label">Pegawai NIP</label>
                    <label class="col-sm-6 col-form-label">Pegawai Nama</label>
					<div class="col-sm-6">
                        <input type="text" name="pegawai_nip" value="<?=$pegawai_nip?>" class="form-control" placeholder="Nama Pegawai" readonly required/>
					</div>
					<div class="col-sm-6">
                        <input type="text" name="pegawai_nama" value="<?=$header->pegawai_nama?>" class="form-control" placeholder="Nama Pegawai" readonly/>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-6 col-form-label">Pangkat Selanjutnya</label>
                    <label class="col-sm-6 col-form-label">Jenjang Selanjutnya</label>
					<div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('jenjang_id', $list_jenjang, $header->jenjang_id, '', "id='jenjang_id' class='form-control' style='width:100%;' required")) ?>
					</div>
                    <div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('koefisien_id', $list_koefisien, $header->koefisien_id, '', "id='koefisien_id' class='form-control' style='width:100%;' required")) ?>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-6 col-form-label">Tahun</label>
                    <label class="col-sm-6 col-form-label">Bulan</label>
					<div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $tahun, '', "id='tahun' class='form-control' style='width:100%;' required")) ?>
					</div>
                    <div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('bulan', $list_bulan, date('m'), '', "id='bulan' class='form-control' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Saldo Angka Kredit Terakhir</label>
					<div class="col-sm-12">
                        <input type="text" name="nilai_saldo" value="<?=$header->nilai_saldo * 1?>" class="form-control" placeholder="Saldo Angka Kredit Terakhir" required/>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Nilai Angka Kredit Terakhir</label>
					<div class="col-sm-12">
                        <input type="text" name="nilai_angka_kredit" value="<?=$header->nilai_angka_kredit * 1?>" class="form-control" placeholder="Nilai Angka Kredit Terakhir" required/>
					</div>
				</div>
				<div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Keterangan</label>
					<div class="col-sm-12">
						<textarea class="form-control" name="keterangan" placeholder="Isi jika ada keterangan tambahan"></textarea>
					</div>
				</div>
			</div>
			<div class="modal-footer">
                <input type="hidden" value="<?=$kategori?>" name="kategori"/>
                <input type="hidden" value="<?=$pegawai_id?>" name="pegawai_id"/>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-primary waves-effect waves-light form-kenaikan-save" name="submit" value="submit"><img class="dnone form-kenaikan-loading" src="<?php echo base_url(); ?>loading.gif"> Submit Kenaikan <?=ucwords(strtolower($kategori))?></button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal('show');

        // const Toast = Swal.mixin({
		// 	toast: true,
		// 	position: 'bottom-end',
		// 	showConfirmButton: false,
		// 	timer: 3000
		// });

        $("#form-kenaikan").on("submit", function(e) {
			var form     = $('#form-kenaikan')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/manajemen/angka_kredit_kenaikan_save';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-kenaikan-loading').show(); 
					$('.form-kenaikan-save').attr('disabled','disabled');
				},
				success: function (dt) {
					showToast(dt.msg, dt.status);
					// Toast.fire({
					// 	icon: dt.status,
					// 	title: dt.msg
					// });

					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        loadDataAK();
					} else {
						setTimeout(function(){ 
							$('.form-kenaikan-loading').hide(); 
							$('.form-kenaikan-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>