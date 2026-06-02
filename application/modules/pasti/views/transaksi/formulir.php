<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php echo form_open_multipart($this->uri->uri_string(), 'id="form-tiket" class="form-horizontal form-validation"'); ?>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-none border card-primary card-outline card-outline-tabs">
                    <div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-angle-double-right"></i> Formulir Layanan <?=$kategori->layanan_nama?></h3>
						<?php
						if ($akses_admin || $akses_supervisor) {
							?>
							<div class="card-tools m-0 w-25">
								<div class="form-group clearfix mb-0 float-right">
									<?php
									if ($this->auth->role_id() == 1) {
										?>
										<div class="icheck-primary d-inline mr-2">
											<input type="checkbox" id="cbInternal">
											<label for="cbInternal">Internal</label>
										</div>
										<?php
									}
									?>
									<div class="icheck-primary d-inline">
										<input type="checkbox" id="cbEksternal">
										<label for="cbEksternal">Eksternal</label>
									</div>
								</div>
							</div>
							<?php
						}
						?>
                    </div>
                    <div class="card-body">
						<div class="row">
                            <div class="col-sm-4">
                                <div class="form-group row mb-1">
                                    <label class="col-sm-12 col-form-label">Nama Pemohon</label>
                                    <div class="col-sm-12">
										<div id="pengaju_space" class="dnone">
											<?=form_dropdown('pengaju_internal',$list_pegawai,set_value('pengaju_internal',isset($default['pengaju_internal']) ? $default['pengaju_internal'] : ''),'', "id='pengaju_internal' class='form-control form-control-sm select2' style='width: 100%;'")?>
										</div>
								        <input type="text" class="form-control form-control-sm" name="pengaju_nama" id="pengaju_nama" value="<?=$pegawai->nama?>" placeholder="Nama pemohon" readonly required>
                                    </div>
                                </div>
                            </div>
							<div class="col-sm-5">
                                <div class="form-group row mb-1">
                                    <label class="col-sm-12 col-form-label">Satuan Kerja</label>
                                    <div class="col-sm-12">
										<?=form_dropdown('pengaju_satker_id',$list_satker,set_value('pengaju_satker_id',isset($default['pengaju_satker_id']) ? $default['pengaju_satker_id'] : $pegawai->auditee_id),'', "id='pengaju_satker_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
								        <input type="hidden" class="form-control form-control-sm" name="pengaju_satker" id="pengaju_satker" value="<?=$pegawai->satuan_kerja?>" placeholder="Satuan kerja" readonly required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group row mb-1">
                                    <label class="col-sm-12 col-form-label">Nomor yang dapat dihubungi</label>
                                    <div class="col-sm-12">
								        <input type="text" class="form-control form-control-sm" name="pengaju_telp" id="pengaju_telp" value="<?=$pegawai->whatsapp?>" placeholder="Nomor whatsapp">
                                    </div>
                                </div>
                            </div>
						</div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group row mb-1">
                                    <label class="col-sm-12 col-form-label">Kategori</label>
                                    <div class="col-sm-12">
								        <?=form_dropdown('kategori_id',$list_kategori,set_value('kategori_id',isset($default['kategori_id']) ? $default['kategori_id'] : $kategori_id),'', "id='kategori_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-5">
                                <div class="form-group row mb-1">
                                    <label class="col-sm-12 col-form-label">Sub Kategori</label>
                                    <div class="col-sm-12">
								        <?=form_dropdown('kategori_sub_id',$list_kategori_sub,set_value('kategori_sub_id',isset($default['kategori_sub_id']) ? $default['kategori_sub_id'] : $kategori_sub_id),'', "id='kategori_sub_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group row mb-1">
                                    <label class="col-sm-12 col-form-label">Prioritas</label>
                                    <div class="col-sm-12">
								        <?=form_dropdown('prioritas_id',$list_prioritas,set_value('prioritas_id',isset($default['prioritas_id']) ? $default['prioritas_id'] : ''),'', "id='prioritas_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                                    </div>
                                </div>
                            </div>
						</div>
						<div class="form-group row mb-1">
							<label class="col-sm-12 col-form-label">Judul Pengajuan</label>
							<div class="col-sm-12">
								<input type="text" class="form-control form-control-sm" name="judul" value="" placeholder="Judul pengajuan" required>
							</div>
						</div>
						<div class="form-group row mb-1">
							<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Deskripsi / Keluhan</label>
							<div class="col-sm-12">
								<textarea type="text" class="form-control form-control-sm textarea" name="deskripsi" placeholder="Deskripsi atau keluhan" required>
									<?=$detail->deskripsi?>
								</textarea>
							</div>
						</div>
                        <div class="form-group row mb-1">
                            <label class="col-sm-12 col-form-label">File Pendukung</label>
                            <div class="col-sm-12">
                                <div class="file-loading">
									<input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                                </div>
                            </div>
                        </div>
                        <hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row mb-1">
							<div class="col-sm-6">
								<button type="button" id="close" class="btn btn-sm btn-default btn-block"><i class="fa fa-times mr-2"></i>Batal</button>
							</div>
							<div class="col-sm-6">
                                <input type="hidden" name="status" value="1">
                                <input type="hidden" name="eksternal" id="eksternal" value="0">
                                <input type="hidden" name="pengaju_id" id="pengaju_id" value="<?=$pegawai->id?>">
                                <input type="hidden" name="layanan_id" value="<?=$layanan_id?>">
                                <input type="hidden" name="kategori_id" value="<?=$kategori_id?>">
                                <input type="hidden" name="kategori_sub_id" value="<?=$kategori_sub_id?>">
								<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-sm btn-block btn-success form-tiket-save" name="submit" value="submit"><i class="fa fa-check"></i> Submit<img class="dnone ml-2 form-tiket-loading" src="<?php echo base_url(); ?>loading.gif"></button>
							</div>
						</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php echo form_close(); ?>
<script type="text/javascript">
    $(document).ready(function () {
        $('.select2').select2();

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

		bsCustomFileInput.init();

        $('#kategori_id').on('change', function() {
			var kategori_id = $(this).val();
			var html = '<option value="">Pilih Sub Kategori</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/pasti/transaksi/get_kategori_sub') ?>",
				dataType: "html",
				data: {
					kategori_id: kategori_id
				},
				success: function(html) {
					$('#kategori_sub_id').html(html);
				}
			});
		});

		$('#cbEksternal').on('change', function() {
			var isChecked = $(this).is(':checked');
			if (isChecked) {
				$('#pengaju_nama, #pengaju_satker').prop('readonly', false).val('');
				$('#pengaju_telp').val('');
				$('#pengaju_nama').focus();
				$('#eksternal').val('1');
				$('#cbInternal').prop('checked', false);
				$('#pengaju_space').hide();
				$('#pengaju_nama').show();
				$('#pengaju_internal').val('').trigger('change');
				$('#pengaju_satker_id').val('').trigger('change');
			} else {
				$('#pengaju_nama').val('<?=$pegawai->nama?>').prop('readonly', true);
				$('#pengaju_satker_id').val('<?=$pegawai->auditee_id?>').trigger('change');
				$('#pengaju_satker').val('<?=$pegawai->satuan_kerja?>').prop('readonly', true);
				$('#pengaju_telp').val('<?=$pegawai->whatsapp?>');
				$('#eksternal').val('0');
				$('#pengaju_internal').val('').trigger('change');
			}
		});

		$('#cbInternal').on('change', function() {
			var isChecked = $(this).is(':checked');
			if (isChecked) {
				$('#pengaju_space').show();
				$('#pengaju_nama').hide();
				$('#cbEksternal').prop('checked', false);
				$('#eksternal').val('0');
				$('#pengaju_nama').prop('readonly', true);
				$('#pengaju_satker').prop('readonly', true);
				$('#pengaju_satker_id').val('').trigger('change');
			} else {
				$('#pengaju_space').hide();
				$('#pengaju_nama').show();
				$('#pengaju_internal').val('').trigger('change');
				$('#pengaju_id').val('<?=$pegawai->id?>');
				$('#pengaju_nama').val('<?=$pegawai->nama?>').prop('readonly', true);
				$('#pengaju_satker_id').val('<?=$pegawai->auditee_id?>').trigger('change');
				$('#pengaju_satker').val('<?=$pegawai->satuan_kerja?>').prop('readonly', true);
				$('#pengaju_telp').val('<?=$pegawai->whatsapp?>');
				$('#eksternal').val('0');
			}
		});

		$('#pengaju_internal').on('change', function() {
			var pegawai_id = $(this).val();
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/pasti/transaksi/get_data_pegawai') ?>",
				dataType: "json",
				data: {
					pegawai_id: pegawai_id
				},
				success: function(dt) {
					if (dt.status == 'success') {
						$('#pengaju_id').val(dt.result['id']);
						$('#pengaju_nama').val(dt.result['nama']);
						$('#pengaju_satker').val(dt.result['satker']);
						$('#pengaju_satker_id').val(dt.result['auditee_id']).trigger('change');
						$('#pengaju_telp').val(dt.result['whatsapp']);
					}
				}
			});
		});

		$('#pengaju_satker_id').on('change', function() {
			var satker_id   = $(this).val();
			var satker_nama = $(this).find('option:selected').text();
			$('#pengaju_satker').val(satker_nama);
		});

        $('#close').on('click', function() {
            window.close();
        });

        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $("#form-tiket").on("submit", function(e) {
			var form     = $('#form-tiket')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>pasti/transaksi/tiket_save';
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
					$('.form-tiket-loading').show(); 
					$('.form-tiket-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
                        window.location.href = "<?=site_url()?>pasti/transaksi/tiket/"+btoa(dt.tiket_id);
					} else {
						setTimeout(function(){ 
							$('.form-tiket-loading').hide(); 
							$('.form-tiket-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
    });
</script>
