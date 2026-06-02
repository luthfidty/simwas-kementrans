<?php
if ($detail) {
    $bulan1 = explode(' ', $detail->skenario1)[0];
    $tahun1 = explode(' ', $detail->skenario1)[1];
    $bulan2 = explode(' ', $detail->skenario2)[0];
    $tahun2 = explode(' ', $detail->skenario2)[1];
    $bulan3 = explode(' ', $detail->skenario3)[0];
    $tahun3 = explode(' ', $detail->skenario3)[1];
    $bulan4 = explode(' ', $detail->skenario4)[0];
    $tahun4 = explode(' ', $detail->skenario4)[1];

    $skenario1_keterangan = $detail->skenario1_keterangan;
    $skenario2_keterangan = $detail->skenario2_keterangan;
    $skenario3_keterangan = $detail->skenario3_keterangan;
    $skenario4_keterangan = $detail->skenario4_keterangan;
} else {
    $skenario1_keterangan = 'Mendapatkan Sangat Baik di Akhir '.$tahun.' dan Sangat Baik pada Penilaian Bulan Target';
    $skenario2_keterangan = 'Mendapatkan Sangat Baik di Akhir '.$tahun.' dan Baik pada Penilaian Bulan Target';
    $skenario3_keterangan = 'Mendapatkan Baik di Akhir '.$tahun.' dan Sangat Baik pada Penilaian Bulan Target';
    $skenario4_keterangan = 'Mendapatkan Baik di Akhir '.$tahun.' dan Baik pada Penilaian Bulan Target';
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<?php echo form_open($this->uri->uri_string(), 'id="form-forecasting" class="form-horizontal form-validation"'); ?>
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Pegawai</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id', $list_pegawai, $detail->pegawai_id, '', "id='pegawai_id' class='form-control select2' style='width:100%;' required")) ?>
					</div>
				</div>
                <div class="form-group mb-3 row">
                    <label class="col-sm-12 col-form-label">Jenjang Dituju</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('jenjang_dituju', $list_jenjang, $detail->jenjang_dituju, '', "id='jenjang_dituju' class='form-control select2' style='width:100%;' required")) ?>
					</div>
				</div>
                <hr class="hr-dash my-2">
                <h5 class="text-center fw800 mb-0">Forecast AK Mencukupi Diklat Penjenjangan</h5>
                <hr class="hr-dash mt-2 mb-0">
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Skenario I</label>
					<div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('bulan1', $list_bulan, $bulan1, '', "id='bulan1' class='form-control' style='width:100%;'")) ?>
					</div>
					<div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun1', $list_tahun, $tahun1, '', "id='tahun1' class='form-control' style='width:100%;'")) ?>
					</div>
					<div class="col-sm-12 mt-3">
                        <textarea name="skenario1_keterangan" class="form-control" placeholder="Keterangan Skenario I"><?=$skenario1_keterangan?></textarea>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Skenario II</label>
					<div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('bulan2', $list_bulan, $bulan2, '', "id='bulan2' class='form-control' style='width:100%;'")) ?>
					</div>
					<div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun2', $list_tahun, $tahun2, '', "id='tahun2' class='form-control' style='width:100%;'")) ?>
					</div>
					<div class="col-sm-12 mt-3">
                        <textarea name="skenario2_keterangan" class="form-control" placeholder="Keterangan Skenario II"><?=$skenario2_keterangan?></textarea>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Skenario III</label>
					<div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('bulan3', $list_bulan, $bulan3, '', "id='bulan3' class='form-control' style='width:100%;'")) ?>
					</div>
					<div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun3', $list_tahun, $tahun3, '', "id='tahun3' class='form-control' style='width:100%;'")) ?>
					</div>
					<div class="col-sm-12 mt-3">
                        <textarea name="skenario3_keterangan" class="form-control" placeholder="Keterangan Skenario III"><?=$skenario3_keterangan?></textarea>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Skenario IV</label>
					<div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('bulan4', $list_bulan, $bulan4, '', "id='bulan4' class='form-control' style='width:100%;'")) ?>
					</div>
					<div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun4', $list_tahun, $tahun4, '', "id='tahun4' class='form-control' style='width:100%;'")) ?>
					</div>
					<div class="col-sm-12 mt-3">
                        <textarea name="skenario4_keterangan" class="form-control" placeholder="Keterangan Skenario IV"><?=$skenario4_keterangan?></textarea>
					</div>
				</div>
			</div>
			<div class="modal-footer">
                <input type="hidden" value="<?=$id?>" name="id"/>
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-primary waves-effect waves-light form-forecasting-save" name="submit" value="submit"><img class="dnone form-forecasting-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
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
		
        // const Toast = Swal.mixin({
		// 	toast: true,
		// 	position: 'bottom-end',
		// 	showConfirmButton: false,
		// 	timer: 3000
		// });

        $("#form-forecasting").on("submit", function(e) {
			var form     = $('#form-forecasting')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/manajemen/angka_kredit_forecasting_save';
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
					$('.form-forecasting-loading').show(); 
					$('.form-forecasting-save').attr('disabled','disabled');
				},
				success: function (dt) {
					// Toast.fire({
					// 	icon: dt.status,
					// 	title: dt.msg
					// });

					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        loadDataForecasting();
						showToast(dt.msg, dt.status);
					} else {
						setTimeout(function(){ 
							$('.form-forecasting-loading').hide(); 
							$('.form-forecasting-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>