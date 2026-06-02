<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14">
            <?php echo form_open($this->uri->uri_string(), 'id="form-konfirmasi-peserta"'); ?>
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
				<div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Status</label>
					<div class="col-sm-12">
						<?=form_dropdown('konfirmasi_status',$list_konfirmasi_status,set_value('konfirmasi_status',isset($detail) ? $detail->konfirmasi_status : '0'),'', "class='form-control form-control-sm' id='konfirmasi_status_form'")?>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Keterangan</label>
					<div class="col-sm-12">
						<textarea rows="5" class="form-control form-control-sm" name="konfirmasi_keterangan" placeholder="Kosongkan jika tidak ada keterangan"><?=$detail->konfirmasi_keterangan?></textarea>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <input type="hidden" value="<?=$internal_id?>" name="internal_id"/>
                <input type="hidden" value="<?=$internal_auditor_id?>" name="internal_auditor_id"/>
				<button onclick="return confirm('Apakah anda yakin atas konfirmasi kehadiran kegiatan ini?')" type="submit" class="btn btn-success btn-md btn-block fs16 fw800 form-konfirmasi-peserta-save" name="submit" value="submit"><img class="dnone form-konfirmasi-peserta-loading" src="<?php echo base_url(); ?>loading.gif">Konfirmasi Kehadiran</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true
		});

        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $("#form-konfirmasi-peserta").on("submit", function(e) {
			var form     = $('#form-konfirmasi-peserta')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/save_manage_penugasan_konfirmasi';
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
					$('.form-konfirmasi-peserta-loading').show(); 
					$('.form-konfirmasi-peserta-save').attr('disabled','disabled');
				},
				success: function (data) {
					Toast.fire({
						icon: data.status,
						title: data.msg
					});

					if (data.status == 'success') {
                        loadContent('<?=$internal_id?>', 'ALL');
                        $('.form-konfirmasi-peserta-loading').hide(); 
						$('.form-konfirmasi-peserta-save').prop('disabled', false);
                        $('#form_modal').modal('hide');
					} else {
						$('.form-konfirmasi-peserta-loading').hide(); 
						$('.form-konfirmasi-peserta-save').prop('disabled', false);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>