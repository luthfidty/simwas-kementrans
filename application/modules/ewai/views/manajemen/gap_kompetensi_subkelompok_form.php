<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<?php echo form_open($this->uri->uri_string(), 'id="form-subkelompok" class="form-horizontal form-validation"'); ?>
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <div class="form-group row mb-1">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-12 col-form-label">Kelompok</label>
                            <div class="col-sm-12">
                                <?=form_dropdown('kelompok_id',$list_kelompok,set_value('kelompok_id',isset($default['kelompok_id']) ? $default['kelompok_id'] : $detail->kelompok_id),'', "id='kelompok_id' class='form-control select2' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-12 col-form-label">Nama Sub Kelompok</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" name="nama" id="nama" value="<?=$detail->nama?>" placeholder="Nama Sub Kelompok" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-12 col-form-label">Khusus Jabatan (Optional)</label>
                            <div class="col-sm-12">
                                <?=form_dropdown('jabatan_id',$list_jabatan,set_value('jabatan_id',isset($default['jabatan_id']) ? $default['jabatan_id'] : $detail->jabatan_id),'', "id='jabatan_id' class='form-control select2' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer">
                <input type="hidden" value="<?=$id?>" name="id"/>
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-primary waves-effect waves-light form-subkelompok-save" name="submit" value="submit"><img class="dnone form-subkelompok-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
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
        
        $("#form-subkelompok").on("submit", function(e) {
			var form     = $('#form-subkelompok')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/manajemen/gap_kompetensi_subkelompok_save';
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
					$('.form-subkelompok-loading').show(); 
					$('.form-subkelompok-save').attr('disabled','disabled');
				},
				success: function (dt) {
					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
						$('.form-subkelompok-loading').hide(); 
                        loadDataParameter();
						showToast(dt.msg, dt.status);
					} else {
						setTimeout(function(){ 
							$('.form-subkelompok-loading').hide(); 
							$('.form-subkelompok-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>