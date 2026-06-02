<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'id="form-subkategori" class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Nama Kategori</label>
                            <div class="col-sm-12">
                                <input type="text" value="<?=$kategori->nama?>" class="form-control form-control-sm" placeholder="Nama kategori" readonly/>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Nama Sub Kategori</label>
                            <div class="col-sm-12">
                                <input type="text" name="nama" value="<?=$detail->nama?>" class="form-control form-control-sm" placeholder="Nama Sub kategori" required/>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Butuh Approval?</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('approval', $list_approval, $detail->approval, '', "id='approval' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <input type="hidden" value="<?=$id?>" name="id"/>
                <input type="hidden" value="<?=$kategori_id?>" name="kategori_id"/>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-sm btn-block fw600 form-subkategori-save" name="submit" value="submit"><img class="dnone form-subkategori-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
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

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $("#form-subkategori").on("submit", function(e) {
			var form     = $('#form-subkategori')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>pasti/admin/layanan_kategori_sub_save';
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
					$('.form-subkategori-loading').show(); 
					$('.form-subkategori-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        loadDataLayananKategori();
					} else {
						setTimeout(function(){ 
							$('.form-subkategori-loading').hide(); 
							$('.form-subkategori-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>