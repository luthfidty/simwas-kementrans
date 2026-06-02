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
                    <div class="col-sm-8">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Pegawai</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('master_id', $list_pegawai, $detail->master_id, '', "id='master_id' class='form-control form-control-sm select3' style='width:100%;' required")) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Kategori</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('kategori', $list_kategori, $detail->kategori, '', "id='kategori' class='form-control form-control-sm' style='width:100%;' required")) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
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
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Uraian</label>
                            <div class="col-sm-12">
                                <textarea type="text" class="form-control form-control-sm textarea" name="uraian" placeholder="Uraian" required><?=$detail->uraian?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Bukti Dukung</label>
                            <div class="col-sm-12">
                                <div class="file-loading">
                                    <input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                                </div>
                                <?php
                                if ($bukti_dukung) {
                                    ?>
                                    <div class="content-file mt-2">
                                        <div class="row">
                                            <?php
                                            foreach ($bukti_dukung as $row_bukti_dukung) {
                                                ?>
                                                <div class="col-sm-4 mt-2">
                                                    <ul class="products-list ul-attachment border rounded p-2">
                                                        <li class="item item-attachment mb-0 p-0">
                                                            <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_bukti_dukung->file_tipe))?></div>
                                                            <div class="product-info item-attachment-info" id="product-info">
                                                                <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row_bukti_dukung->file_pendukung?>" target="_blank" class="product-title"><?=$row_bukti_dukung->file_pendukung?></a><br>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <?php
                                            }
                                            ?>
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
			var send_url = '<?php echo site_url(); ?>tlhp/dashboard/rekam_jejak_pegawai_save';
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
                        loadTransaksiPegawai();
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