<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'id="form-sk" class="form-horizontal form-validation"'); ?>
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
                            <label class="col-sm-12 col-form-label">Nomor Surat</label>
                            <div class="col-sm-12">
                                <input type="text" name="nomor" class="form-control form-control-sm" value="<?=$detail->nomor?>" placeholder="Nomor Surat" required/>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Judul</label>
                            <div class="col-sm-12">
                                <textarea type="text" class="form-control form-control-sm" name="judul" placeholder="Judul" required><?=$detail->judul?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Bukti Dukung</label>
                            <div class="col-sm-12">
                                <div class="file-loading">
                                    <input name="files[]" data-show-upload="false" class="file" type="file" data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                                </div>
                                <?php
                                if ($detail->file_pendukung != null) {
                                    ?>
                                    <div class="content-file mt-2">
                                        <div class="row">
                                            <div class="col-sm-6 mt-2">
                                                <ul class="products-list ul-attachment border rounded p-2">
                                                    <li class="item item-attachment mb-0 p-0">
                                                        <div class="product-img item-attachment-label">FILE</div>
                                                        <div class="product-info item-attachment-info" id="product-info">
                                                            <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$detail->file_pendukung?>" target="_blank" class="product-title"><?=$detail->file_pendukung?></a><br>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <input type="hidden" value="<?=$id?>" name="id"/>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-sm btn-block fw600 form-sk-save" name="submit" value="submit"><img class="dnone form-sk-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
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

		bsCustomFileInput.init();

        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $("#form-sk").on("submit", function(e) {
			var form     = $('#form-sk')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>tlhp/dashboard/rekam_jejak_sk_save';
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
					$('.form-sk-loading').show(); 
					$('.form-sk-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        loadDataUmum();
					} else {
						setTimeout(function(){ 
							$('.form-sk-loading').hide(); 
							$('.form-sk-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>