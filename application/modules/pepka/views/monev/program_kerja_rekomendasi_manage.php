<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-rekomendasi-add"'); ?>
    <div class="form-group mb-0">
        <h5 class="fw800 ffSystemUi"><i class="fa fa-file-text-o mr-2"></i>Rekomendasi B<?=$bulan_sebelum?> TA <?=$tahun_sebelum?></h5>
        <div class="card-body shadow-none border rounded-lg mb-3">
        <?php if ($rekomendasi) { echo $rekomendasi->rekomendasi; } else { echo 'Rekomendasi B'.$bulan_sebelum.' TA '.$tahun_sebelum.' belum tersedia ...'; } ?>
        </div>
        <h5 class="fw800 ffSystemUi"><i class="fa fa-reply mr-2"></i>Tindak Lanjut B<?=$bulan_sebelum?> TA <?=$tahun_sebelum?></h5>
        <div class="card-body shadow-none border rounded-lg mb-3 p-0">
            <textarea name="tindaklanjut" class="form-control form-control-sm tiny-textarea" placeholder="Tindak Lanjut"><?=$recent->tindaklanjut?></textarea>
        </div>
        <h5 class="fw800 ffSystemUi"><i class="fa fa-file-text-o mr-2"></i>Rekomendasi B<?=$bulan?> TA <?=$tahun?></h5>
        <div class="card-body shadow-none border rounded-lg p-0">
            <textarea name="rekomendasi" class="form-control form-control-sm tiny-textarea" placeholder="Rekomendasi"><?=$recent->rekomendasi?></textarea>
        </div>
        <input type="hidden" name="bulan" value="<?=$bulan?>" />
        <input type="hidden" name="tahun" value="<?=$tahun?>" />
        <br>
        <button class="btn btn-block btn-sm btn-success" name="submit" value="submit" id="form-rekomendasi-add-save"><img class="dnone form-rekomendasi-add-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
    </div>
<?php echo form_close(); ?>
<script type="text/javascript">
	$(document).ready(function(){
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        tinymce.init({
			selector: '.tiny-textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function(editor) {
				editor.on('change', function() {
					editor.save();
				});
			}
		});

        $("#form-rekomendasi-add").on("submit", function(e) {
			var form     = $('#form-rekomendasi-add')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>pepka/monev/program_kerja_rekomendasi_save';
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
					$('.form-rekomendasi-add-loading').show(); 
					$('#form-rekomendasi-add-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							loadList();
							$('.form-rekomendasi-add-loading').hide(); 
							$('#form-rekomendasi-add-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-rekomendasi-add-loading').hide(); 
							$('#form-rekomendasi-add-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
    });
</script>