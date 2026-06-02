<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<?php echo form_open($this->uri->uri_string(), 'id="form-subjenis" class="form-horizontal form-validation"'); ?>
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <div class="form-group row mb-1">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-12 col-form-label">Jenis</label>
                            <div class="col-sm-12">
                                <?=form_dropdown('jenis_id',$list_jenis,set_value('jenis_id',isset($default['jenis_id']) ? $default['jenis_id'] : $detail->jenis_id),'', "id='jenis_id' class='form-control' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-12 col-form-label">Nama Sub Jenis</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" name="nama" id="nama" value="<?=$detail->nama?>" placeholder="Nama Sub Jenis" required>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="form-group row mb-1">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-12 col-form-label">Diperuntukan</label>
                            <div class="col-sm-12">
                                <?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $detail->status),'', "id='status' class='form-control' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer">
                <input type="hidden" value="<?=$id?>" name="id"/>
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-primary waves-effect waves-light form-subjenis-save" name="submit" value="submit"><img class="dnone form-subjenis-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal('show');
        $("#form-subjenis").on("submit", function(e) {
			var form     = $('#form-subjenis')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/manajemen/cascading_subjenis_save';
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
					$('.form-subjenis-loading').show(); 
					$('.form-subjenis-save').attr('disabled','disabled');
				},
				success: function (dt) {
					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
						$('.form-subjenis-loading').hide(); 
                        loadDataCascading();
						showToast(dt.msg, dt.status);
					} else {
						setTimeout(function(){ 
							$('.form-subjenis-loading').hide(); 
							$('.form-subjenis-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>