<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-waktu"'); ?>
<div class="modal fade" id="form-manage-waktu-modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body ffRoboto fs14">
                <div class="form-group row mb-2">
                    <label class="col-sm-12 mb-1"><b class="fcred">*</b> Waktu Pelaksanaan</label>
                    <div class="col-sm-12 mb-3">
                        <div class="input-group date" id="start_date" data-target-input="nearest">
                            <input type="text" value="<?= tanggal8($detail->tanggal) ?>" class="form-control form-control-sm" readonly/>
                            <div class="input-group-append">
                                <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="input-group date" id="start_time" data-target-input="nearest">
                            <input type="text" name="start_time" class="form-control form-control-sm datetimepicker-input" value="<?=$detail->jam_awal?>" data-target="#start_time" required/>
                            <div class="input-group-append" data-target="#start_time" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-clock"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2" style="align-self: center;">
                        <center>
                            <span>s/d</span>
                        </center>
                    </div>
                    <div class="col-sm-5">
                        <div class="input-group date" id="end_time" data-target-input="nearest">
                            <input type="text" name="end_time" class="form-control form-control-sm datetimepicker-input" value="<?=$detail->jam_akhir?>" data-target="#end_time" required/>
                            <div class="input-group-append" data-target="#end_time" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-clock"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
			</div>

			<div class="modal-footer p-2 ffRoboto justify-content-between">
				<div class="col-sm-12">
					<div class="row">
						<div class="col-sm-6 pl-1">
							<button type="button" class="btn btn-danger fs14" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-sm-6 pr-2">
							<input type="hidden" class="form-control" id="daftar_hadir_id" name="daftar_hadir_id" value="<?=$daftar_hadir_id?>">
							<input type="hidden" class="form-control" id="daftar_hadir_waktu_id" name="daftar_hadir_waktu_id" value="<?=$daftar_hadir_waktu_id?>">
							<button type="submit" name="submit" value="submit" class="btn btn-success fs14 btn-block form-manage-waktu-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-manage-waktu-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form-manage-waktu-modal").modal({
			show:true
		});

        $('#start_time').datetimepicker({
			format: 'HH:mm'
		});

		$('#end_time').datetimepicker({
			format: 'HH:mm'
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form-manage-waktu").on("submit", function(e) {
			var form     = $('#form-manage-waktu')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/daftar_hadir_waktu_save';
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
					$('.form-manage-waktu-loading').show(); 
					$('.form-manage-waktu-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							loadDaftarHadir('<?=$internal_id?>');
							$('#form-manage-waktu-modal').modal('hide');
							$('.form-manage-waktu-loading').hide(); 
							$('.form-manage-waktu-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-manage-waktu-loading').hide(); 
							$('.form-manage-waktu-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>
