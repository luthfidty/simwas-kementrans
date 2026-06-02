<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<?php echo form_open($this->uri->uri_string(), 'id="form-jenis" class="form-horizontal form-validation"'); ?>
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <div class="form-group row mb-1">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-12 col-form-label">Sub Kategori</label>
                            <div class="col-sm-12">
                                <?=form_dropdown('subkategori_id',$list_subkategori,set_value('subkategori_id',isset($default['subkategori_id']) ? $default['subkategori_id'] : $detail->subkategori_id),'', "id='subkategori_id' class='form-control' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-12 col-form-label">Nama Jenis</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" name="nama" id="nama" value="<?=$detail->nama?>" placeholder="Nama Jenis" required>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer">
                <input type="hidden" value="<?=$id?>" name="id"/>
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-primary waves-effect waves-light form-jenis-save" name="submit" value="submit"><img class="dnone form-jenis-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal('show');
        $("#form-jenis").on("submit", function(e) {
			var form     = $('#form-jenis')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/manajemen/cascading_jenis_save';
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
					$('.form-jenis-loading').show(); 
					$('.form-jenis-save').attr('disabled','disabled');
				},
				success: function (dt) {
					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
						$('.form-jenis-loading').hide(); 
                        loadDataCascading();
						showToast(dt.msg, dt.status);
					} else {
						setTimeout(function(){ 
							$('.form-jenis-loading').hide(); 
							$('.form-jenis-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>