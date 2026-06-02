<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'id="form-transaksi" class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Pegawai</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('master_id', $list_pegawai, $detail->master_id, '', "id='master_id' class='form-control form-control-sm select3' style='width:100%;' required")) ?>
                            </div>
                        </div>
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Kategori</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('kategori', $list_kategori, $detail->kategori, '', "id='kategori' class='form-control form-control-sm' style='width:100%;' required")) ?>
                            </div>
                        </div>
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Periode</label>
                            <div class="col-sm-12">
                                <div class="input-group date" id="periode" data-target-input="nearest">
                                    <input type="text" name="periode" value="<?=$detail->periode?>" class="form-control form-control-sm datetimepicker-input" data-target="#periode" placeholder="Periode"/>
                                    <div class="input-group-append" data-target="#periode" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Status Kewajaran</label>
                            <div class="col-sm-12">
                                <div class="btn-group btn-group-toggle d-flex" data-toggle="buttons">
                                    <label class="btn btn-sm flex-fill btn-outline-success <?= ($detail->status == 1) ? 'btn-success active font-weight-bold border border-dark shadow' : '' ?>">
                                        <input type="radio" name="status" value="1" autocomplete="off" <?= ($detail->status == 1) ? 'checked' : '' ?> required> Wajar
                                    </label>
                                    <label class="btn btn-sm flex-fill btn-outline-danger <?= ($detail->status == 2) ? 'btn-danger active font-weight-bold border border-dark shadow' : '' ?>">
                                        <input type="radio" name="status" value="2" autocomplete="off" <?= ($detail->status == 2) ? 'checked' : '' ?> required> Tidak Wajar
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Catatan APIP</label>
                            <div class="col-sm-12">
                                <textarea type="text" class="form-control form-control-sm textarea" name="catatan" placeholder="Masukan catatan APIP disini..." rows="5" required><?=$detail->catatan?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <input type="hidden" value="<?=$id?>" name="id"/>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-sm btn-block fw600 form-transaksi-save" name="submit" value="submit"><img class="dnone form-transaksi-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

        $('#periode').datetimepicker({
			format: 'Y-MM-DD'
		});

        $('.select3').select2({
			dropdownParent: $('#form_modal') 
		});

        $('input[name="status"]').on('change', function() {
            var val = $(this).val();
            var $btns = $(this).closest('.btn-group').find('label');
            $btns.removeClass('btn-success btn-danger active font-weight-bold border border-dark shadow');
            if(val === 'Wajar') {
                $(this).parent().addClass('btn-success active font-weight-bold border border-dark shadow');
            } else if(val === 'Tidak Wajar') {
                $(this).parent().addClass('btn-danger active font-weight-bold border border-dark shadow');
            }
        });
        
		bsCustomFileInput.init();

        tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function (editor) {
				editor.on('change', function () {
					editor.save();
				});
			}
		});

        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $("#form-transaksi").on("submit", function(e) {
			var form     = $('#form-transaksi')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>tlhp/dashboard/rekam_jejak_catatan_save';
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
					$('.form-transaksi-loading').show(); 
					$('.form-transaksi-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        loadCatatanPegawai();
					} else {
						setTimeout(function(){ 
							$('.form-transaksi-loading').hide(); 
							$('.form-transaksi-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>