<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'id="form-referensi" class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
				<div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Tahun</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $tahun, '', "id='tahun' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Pegawai</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id', $list_pegawai, $detail->pegawai_id, '', "id='pegawai_id' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Jenjang</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('jenjang_id', $list_jenjang, $detail->jenjang_id, '', "id='jenjang_id' class='form-control form-control-sm' style='width:100%;' required")) ?>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Bulan Pembagi</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('bulan_pembagi', $list_bulan_pembagi, $detail->bulan_pembagi, '', "id='bulan_pembagi' class='form-control form-control-sm' style='width:100%;'")) ?>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Koefisien</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('koefisien_id', $list_koefisien, $detail->koefisien_id, '', "id='koefisien_id' class='form-control form-control-sm' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Saldo Angka Kredit</label>
					<div class="col-sm-12">
                        <input type="text" name="nilai_saldo" value="<?=$detail->nilai_saldo * 1?>" class="form-control form-control-sm" placeholder="Saldo Angka Kredit" required/>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Nilai Angka Kredit</label>
					<div class="col-sm-12">
                        <input type="text" name="nilai_angka_kredit" value="<?=$detail->nilai_angka_kredit * 1?>" class="form-control form-control-sm" placeholder="Nilai Angka Kredit" required/>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <input type="hidden" value="<?=$id?>" name="id"/>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-sm btn-block fw600 form-referensi-save" name="submit" value="submit"><img class="dnone form-referensi-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal('show');

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

        $("#form-referensi").on("submit", function(e) {
			var form     = $('#form-referensi')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/bangkar/monitoring_angka_kredit_referensi_save';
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
					$('.form-referensi-loading').show(); 
					$('.form-referensi-save').attr('disabled','disabled');
				},
				success: function (dt) {

					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        loadDataReferensi();
					} else {
						setTimeout(function(){ 
							$('.form-referensi-loading').hide(); 
							$('.form-referensi-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>