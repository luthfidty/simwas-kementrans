<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-realisasi"'); ?>
<?php
if ($detail->start_date != '') {
    $tanggal_realisasi = date('m/d/Y', strtotime($detail->start_date)).' - '.date('m/d/Y', strtotime($detail->end_date));
} else {
    $tanggal_realisasi = date('m/01/Y').' - '.date('m/t/Y');
}
?>
<div class="card-header">
	<h4 class="card-title fw600 fs16 ffSystemUi"><i class="fa fa-file-text-o mr-2"></i><?=$toolbar_title?></h4>
	<div class="card-tools">
		<span class="close_sidebar" title="Close" style="cursor: pointer;">&#x2715;</span>
	</div>
</div>
<div class="card-body" style="height:95%;">
	<div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                <label class="fs14">Tanggal Realisasi</label>
                <div class="input-group date">
                    <input type="text" name="tanggal_realisasi" id="tanggal_realisasi" value="<?=$tanggal_realisasi?>" class="form-control form-control-sm" placeholder="Tanggal Realisasi">
                    <div class="input-group-append">
                        <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <label class="fs14">File Pendukung (Optional)</label>
                <div class="file-loading">
                    <input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <label class="fs14">Keterangan (Optional)</label>
                <textarea rows="5" class="form-control form-control-sm" name="keterangan" placeholder="Keterangan"><?=$detail->keterangan?></textarea> 
            </div>
        </div>
        <div class="col-sm-12">
            <input type="hidden" name="id" value="<?=$detail->id?>"/>
            <input type="hidden" name="kode" value="<?=$kode?>"/>
            <button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?');" name="submit" value="submit" class="btn btn-sm btn-warning btn-block form-manage-realisasi-save"><img class="dnone form-manage-realisasi-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle"></i></button>
        </div>
	</div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function(){
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $('input[name="tanggal_realisasi"]').daterangepicker({
			opens: 'left'
		});

        $(".file").fileinput({
            showPreview: false,
            previewFileType: "image",
            browseClass: "btn btn-default",
            browseLabel: "Browse...",
        });

        $("#form-manage-realisasi").on("submit", function(e) {
			var form     = $('#form-manage-realisasi')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>pepka/monev/program_kerja_capaian_detail_target_realisasi_save';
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
					$('.form-manage-realisasi-loading').show(); 
					$('.form-manage-realisasi-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
                        loadListTarget();
                        var tanggal_awal_all    = $('.tanggal_awal_all').val();
                        var tanggal_akhir_all   = $('.tanggal_akhir_all').val();
                        var tanggal_awal_sdm    = $('.tanggal_awal_sdm').val();
                        var tanggal_akhir_sdm   = $('.tanggal_akhir_sdm').val();
                        var tanggal_awal_takel  = $('.tanggal_awal_takel').val();
                        var tanggal_akhir_takel = $('.tanggal_akhir_takel').val();
                        loadListALL(tanggal_awal_all, tanggal_akhir_all);
                        loadListSDM(tanggal_awal_sdm, tanggal_akhir_sdm, 'sdm');
		                loadListTakel(tanggal_awal_takel, tanggal_akhir_takel, 'takel');

						setTimeout(function() {
			                $(".sidebar_custom_left").toggleClass('is-shift-sidebar-left');
							$('.form-manage-realisasi-loading').hide(); 
							$('.form-manage-realisasi-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-manage-realisasi-loading').hide(); 
							$('.form-manage-realisasi-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

		$('.close_sidebar').bind('click', function(e) {
			e.preventDefault();
			$(".sidebar_custom_left").toggleClass('is-shift-sidebar-left');
		});
	});
</script>