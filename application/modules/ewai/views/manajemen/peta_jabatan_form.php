<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'id="form-pj" class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
                <div class="row">
                    <div class="col-sm-2">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Tahun</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $tahun, '', "id='tahun' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Jabatan</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('jabatan_id', $list_jabatan, $detail->jabatan_id, '', "id='jabatan_id' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">ABK</label>
                            <div class="col-sm-12">
                                <input type="number" name="abk" value="<?=$detail->abk * 1?>" class="form-control form-control-sm" placeholder="Jumlah ABK" required/>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Bezetting</label>
                            <div class="col-sm-12">
                                <input type="number" name="bezetting" value="<?=$detail->bezetting * 1?>" class="form-control form-control-sm" placeholder="Jumlah Bezetting" required/>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="hr-dash my-2">
                <h5 class="fs16 text-center fw800">Penataan SDM Formasi</h5>
                <hr class="hr-dash my-2">
                <div class="form-group mb-0 row">
                    <label class="col-sm-4 col-form-label">PNS</label>
                    <label class="col-sm-4 col-form-label">CPNS</label>
                    <label class="col-sm-4 col-form-label">PPPK</label>
					<div class="col-sm-4">
                        <input type="number" name="pns" value="<?=$detail->pns * 1?>" class="form-control form-control-sm" placeholder="Jumlah PNS" required/>
					</div>
                    <div class="col-sm-4">
                        <input type="number" name="cpns" value="<?=$detail->cpns * 1?>" class="form-control form-control-sm" placeholder="Jumlah CPNS" required/>
					</div>
                    <div class="col-sm-4">
                        <input type="number" name="pppk" value="<?=$detail->pppk * 1?>" class="form-control form-control-sm" placeholder="Jumlah PPPK" required/>
					</div>
				</div>
                <hr class="hr-dash">
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Peruntukan Formasi</label>
					<div class="col-sm-12">
						<textarea class="form-control form-control-sm textarea" name="peruntukan_formasi" placeholder="Peruntukan Formasi"><?=$detail->peruntukan_formasi?></textarea>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Nama Pegawai</label>
					<div class="col-sm-12">
						<textarea class="form-control form-control-sm textarea" name="keterangan_pegawai" placeholder="Nama Pegawai"><?=$detail->keterangan_pegawai?></textarea>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <input type="hidden" value="<?=$id?>" name="id"/>
                <input type="hidden" value="<?=$satker_id?>" name="satker_id"/>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-sm btn-block fw600 form-pj-save" name="submit" value="submit"><img class="dnone form-pj-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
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

        new FroalaEditor('.textarea', {
            toolbarButtons: ['bold', 'italic', 'underline', 'align', 'formatOL', 'formatUL']
        });

        // const Toast = Swal.mixin({
		// 	toast: true,
		// 	position: 'bottom-end',
		// 	showConfirmButton: false,
		// 	timer: 3000
		// });

        $("#form-pj").on("submit", function(e) {
			var form     = $('#form-pj')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/manajemen/peta_jabatan_save';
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
					// Toast.fire({
					// 	icon: dt.status,
					// 	title: dt.msg
					// });

					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        loadDataJabatan();
						showToast(dt.msg, dt.status);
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