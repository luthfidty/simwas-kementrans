<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'id="form-pj" class="form-horizontal form-validation"'); ?>
			<div class="modal-header">
				<h4 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <div class="row">
                    <div class="col-sm-2">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Tahun</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $tahun, '', "id='tahun' class='form-control select2' style='width:100%;' required")) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Jabatan</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('jabatan_id', $list_jabatan, $detail->jabatan_id, '', "id='jabatan_id' class='form-control select2' style='width:100%;' required")) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">ABK</label>
                            <div class="col-sm-12">
                                <input type="number" name="abk" value="<?=$detail->abk * 1?>" class="form-control" placeholder="Jumlah ABK" required/>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Bezetting</label>
                            <div class="col-sm-12">
                                <input type="number" name="bezetting" value="<?=$detail->bezetting * 1?>" class="form-control" placeholder="Jumlah Bezetting" required/>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="hr-dash my-2">
                <h5 class="fs16 text-center fw800 mb-0">Penataan SDM Formasi</h5>
                <hr class="hr-dash my-2">
                <div class="form-group mb-0 row">
                    <label class="col-sm-4 col-form-label">PNS</label>
                    <label class="col-sm-4 col-form-label">CPNS</label>
                    <label class="col-sm-4 col-form-label">PPPK</label>
					<div class="col-sm-4">
                        <input type="number" name="pns" value="<?=$detail->pns * 1?>" class="form-control" placeholder="Jumlah PNS" required/>
					</div>
                    <div class="col-sm-4">
                        <input type="number" name="cpns" value="<?=$detail->cpns * 1?>" class="form-control" placeholder="Jumlah CPNS" required/>
					</div>
                    <div class="col-sm-4">
                        <input type="number" name="pppk" value="<?=$detail->pppk * 1?>" class="form-control" placeholder="Jumlah PPPK" required/>
					</div>
				</div>
                <hr class="hr-dash">
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Peruntukan Formasi</label>
					<div class="col-sm-12">
						<textarea class="textarea form-control textarea" name="peruntukan_formasi" placeholder="Peruntukan Formasi"><?=$detail->peruntukan_formasi?></textarea>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Nama Pegawai</label>
					<div class="col-sm-12">
						<textarea class="textarea form-control textarea" name="keterangan_pegawai" placeholder="Nama Pegawai"><?=$detail->keterangan_pegawai?></textarea>
					</div>
				</div>
			</div>
            <div class="modal-footer">
				<input type="hidden" value="<?=$id?>" name="id"/>
                <input type="hidden" value="<?=$satker_id?>" name="satker_id"/>
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-primary waves-effect waves-light btn-block form-pj-save" name="submit" value="submit"><img class="dnone form-pj-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
    tinymce.init({
        selector: '.textarea',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
    });
    
	$(document).ready(function(){
		$("#form_modal").modal('show');

        $('.form-pj-loading').hide(); 

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});
        

        $("#form-pj").on("submit", function(e) {
			var form     = $('#form-pj')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/sotk/peta_jabatan_save';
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
					$('.form-pj-loading').show(); 
					$('.form-pj-save').attr('disabled','disabled');
				},
				success: function (dt) {
                    console.log(dt);
                    
                    showToast(dt.msg, dt.status);
					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        loadPetaJabatanList();
					} else {
						setTimeout(function(){ 
							$('.form-pj-loading').hide(); 
							$('.form-pj-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>