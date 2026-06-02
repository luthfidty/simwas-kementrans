<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'id="form-assignment" class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Role</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('kategori', $list_role, $detail->kategori, '', "id='kategori' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Assign To</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('assign_to', $list_pegawai, $detail->assign_to, '', "id='assign_to' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <input type="hidden" value="<?php if ($detail) { echo $detail->assign_from; } else { echo $pegawai->id; } ?>" name="assign_from"/>
                <input type="hidden" value="<?=$tiket_id?>" name="tiket_id"/>
                <input type="hidden" value="<?=$id?>" name="id"/>
                <?php
                if ($detail) {
                    ?>
                    <div class="row w-100">
                        <div class="col-sm-6 col-6 pl-0">
				            <button type="button" class="btn btn-danger btn-md rounded-pill btn-block fw600 fs14 form-assignment-delete" data-id="<?=$detail->id?>" name="submit" value="submit">Hapus</button>
                        </div>
                        <div class="col-sm-6 col-6 pr-0">
				            <button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-md rounded-pill btn-block fw600 fs14 form-assignment-save" name="submit" value="submit"><img class="dnone form-assignment-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
                        </div>
                    </div>
                    <?php
                } else {
                    ?>
				    <button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-md rounded-pill btn-block fw600 fs14 form-assignment-save" name="submit" value="submit"><img class="dnone form-assignment-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
                    <?php
                }
                ?>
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

        $('#kategori').on('change', function() {
            var kategori   = $(this).val();
            var layanan_id = '<?=$layanan_id?>';
            var html = '<option value="">Pilih Pegawai</option>';
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('/pasti/transaksi/get_pegawai_agen') ?>",
                dataType: "html",
                data: {
                    kategori: kategori,
                    layanan_id: layanan_id
                },
                success: function(html) {
                    $('#assign_to').html(html);
                }
            });
        });

        $("#form-assignment").on("submit", function(e) {
			var form     = $('#form-assignment')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>pasti/transaksi/tiket_assignment_save';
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
					$('.form-assignment-loading').show(); 
					$('.form-assignment-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        loadDataAssignment();
					} else {
						setTimeout(function(){ 
							$('.form-assignment-loading').hide(); 
							$('.form-assignment-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

        $('.form-assignment-delete').on('click', function() {
            var setuju = confirm('Apakah anda yakin akan menghapus assignment ini?');
            if (setuju == true) {
                var id = $(this).attr('data-id');
                $.ajax({
                    type: 'POST',
                    url: '<?php echo site_url(); ?>pasti/transaksi/tiket_assignment_delete',
                    data: {id: id},
                    dataType: 'json',
                    success: function(dt) {
                        Toast.fire({
                            icon: dt.status,
                            title: dt.msg
                        });

                        if (dt.status == 'success') {
                            $('#form_modal').modal('hide');
                            loadDataAssignment();
                        }
                    }
                });
            }
		});
	});
</script>