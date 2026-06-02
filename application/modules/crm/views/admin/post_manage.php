<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<style type="text/css">
	.note-editor.note-frame .note-editing-area, .note-editor.note-airframe .note-editing-area {
		overflow: hidden;
		min-height: 200px;
	}
	.note-editor.note-frame .note-editing-area .note-editable, .note-editor.note-airframe .note-editing-area .note-editable {
		background-color: #fff;
		color: #000;
		padding: 10px;
		overflow: auto;
		min-height: 200px;
		word-wrap: break-word;
	}

	.card.card-outline-tabs .card-header a {
		border-top: 3px solid transparent;
		color: #b3b3b3;
	}

	.card-danger.card-outline-tabs>.card-header a.active {
		border-top: 3px solid #dc3545;
		color: #212529;
	}

	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #dc3545;
		border: 1px solid #9e0413;
		border-radius: 4px;
		cursor: default;
		float: left;
		margin-right: 5px;
		margin-top: 5px;
		padding: 0 5px;
	}

	.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
		color: #ffc822;
		cursor: pointer;
		display: inline-block;
		font-weight: bold;
		margin-right: 2px;
	}

    .products-list>.item {
		padding: 0;
		margin-bottom: 0.75rem;
	}

	.products-list .product-img {
		float: left;
	}

	.products-list .product-title {
		color: #172b4d;
		font-weight: 800;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}

	.products-list .product-info {
		margin-left: 130px;
	}

	.item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9, 30, 66, .04);
		margin-right: 15px;
		font-family: sans-serif;
	}
</style>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-none border">
					<div class="card-header">
						<h3 class="card-title fs16 fw600 ffSystemUi"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
                        <div class="card-tools w-25 ffSystemUi">
                            <div class="row">
							    <div class="col-sm-6">
							        <a href="<?=site_url()?>crm/admin/post" class="btn btn-default btn-sm btn-block fw600">Kembali</a>
                                </div>
							    <div class="col-sm-6">
                                    <input type="hidden" class="form-control" name="id" value="<?=$detail->id?>">
							        <button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-success btn-sm btn-block fw600" name="submit" value="submit"><i class="fa fa-check-circle"></i> Simpan</button>
                                </div>
                            </div>
                        </div>
					</div>
					<div class="card-body ffRoboto fs14">
						<div class="form-group row mb-1">
							<div class="col-sm-12">
								<div class="row">
									<label class="col-sm-12 col-form-label">Judul Konten</label>
									<div class="col-sm-12">
										<input type="text" class="form-control form-control-sm" name="title" id="title" value="<?=$detail->title?>" placeholder="Judul Konten" required>
									</div>
								</div>
							</div>
						</div>
                        <div class="form-group row mb-0">
							<div class="col-sm-2">
                                <div class="form-group row">
                                    <div class="col-sm-12 mb-1">
                                        <div class="row">
                                            <label class="col-sm-12 col-form-label">Tipe Konten</label>
                                            <div class="col-sm-12">
                                                <?=form_dropdown('type',$list_type,set_value('type',isset($default['type']) ? $default['type'] : $detail->type),'', "id='type' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                                            </div>
                                        </div>
                                    </div>
									<div class="col-sm-12 mb-1">
                                        <div class="row">
                                            <label class="col-sm-12 col-form-label">Pup Up</label>
                                            <div class="col-sm-12">
                                                <?=form_dropdown('popup',$list_popup,set_value('popup',isset($default['popup']) ? $default['popup'] : $detail->popup),'', "id='popup' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 mb-1">
                                        <div class="row">
                                            <label class="col-sm-12 col-form-label">Waktu Publish</label>
                                            <div class="col-sm-12">
                                                <div class="input-group date" id="published-at" data-target-input="nearest">
                                                    <input type="text" value="<?=$detail->published_at?>" name="published_at" class="form-control form-control-sm datetimepicker-input" data-target="#published-at" required/>
                                                    <div class="input-group-append" data-target="#published-at" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									<?php
									if ($detail) {
										if ($detail->type != 'LOG PERUBAHAN') {
											?>
											<div class="col-sm-12 mb-1">
												<div class="row">
													<label class="col-sm-12 col-form-label">
														<input type="checkbox" class="form-control form-control-sm cb-expired-at" style="width: 17px;height: 17px;cursor: pointer;display: -webkit-inline-box;" <?php if ($detail->expired_at != NULL) { echo "checked"; } ?>>
														Waktu Berakhir
													</label>
													<div class="col-sm-12">
														<div class="input-group date" id="expired-at" data-target-input="nearest">
															<input type="text" value="<?=$detail->expired_at?>" name="expired_at" class="form-control form-control-sm datetimepicker-input expired-at" data-target="#expired-at" <?php if ($detail->expired_at == NULL) { echo "readonly='readonly'"; } ?>/>
															<div class="input-group-append" data-target="#expired-at" data-toggle="datetimepicker">
																<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<?php
										}
									} else {
										?>
										<div class="col-sm-12 mb-1 space-expired">
											<div class="row">
												<label class="col-sm-12 col-form-label">
													<input type="checkbox" class="form-control form-control-sm cb-expired-at" style="width: 17px;height: 17px;cursor: pointer;display: -webkit-inline-box;" <?php if ($detail->expired_at != NULL) { echo "checked"; } ?>>
													Waktu Berakhir
												</label>
												<div class="col-sm-12">
													<div class="input-group date" id="expired-at" data-target-input="nearest">
														<input type="text" value="<?=$detail->expired_at?>" name="expired_at" class="form-control form-control-sm datetimepicker-input expired-at" data-target="#expired-at" <?php if ($detail->expired_at == NULL) { echo "readonly='readonly'"; } ?>/>
														<div class="input-group-append" data-target="#expired-at" data-toggle="datetimepicker">
															<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<?php
									}
									?>
                                    <div class="col-sm-12 mb-1">
                                        <div class="row">
                                            <label class="col-sm-12 col-form-label">Author</label>
                                            <div class="col-sm-12">
                                                <?=form_dropdown('author',$list_author,set_value('author',isset($default['author']) ? $default['author'] : $author),'', "id='author' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 mb-1">
                                        <div class="row">
                                            <label class="col-sm-12 col-form-label">Status Konten</label>
                                            <div class="col-sm-12">
                                                <?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $detail->status),'', "id='status' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
							</div>
							<div class="col-sm-10">
                                <div class="form-group row mb-3">
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <label class="col-sm-12 col-form-label">Isi Konten</label>
                                            <div class="col-sm-12">
                                                <textarea type="text" class="form-control textarea" name="content" placeholder="Isi Konten" required><?=$detail->content?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
							</div>
						</div>
                        <div class="form-group row mb-3">
							<div class="col-sm-12">
								<div class="row">
									<label class="col-sm-12 col-form-label">File Pendukung</label>
							        <div class="col-sm-12">
                                        <?php
                                        if ($file) {
                                            ?>
                                            <div class="content-file">
                                                <div class="row">
                                                    <?php
                                                    foreach ($file as $row_file) {
                                                        ?>
                                                        <div class="col-sm-4 mb-3">
                                                            <ul class="products-list ul-attachment border rounded p-2">
                                                                <li class="item item-attachment mb-0">
                                                                    <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_file->file_tipe))?></div>
                                                                    <div class="product-info item-attachment-info" id="product-info">
                                                                        <a href="<?=base_url()?>uploads/lampiran/posts/<?=$row_file->file_pendukung?>" target="_blank" class="product-title fw200"><?=$row_file->file_pendukung?></a>
                                                                        <br>
                                                                        <?php
                                                                        if ($row_file->file_tipe == 'jpg' || $row_file->file_tipe == 'jpeg' || $row_file->file_tipe == 'png') {
                                                                            if ($row_file->thumbnail == 1) {
                                                                                ?>
                                                                                <a class="btn btn-xs btn-success mt-1 action-set-thumbnail text-white" id="<?=$row_file->id?>:0"><i class="fa fa-lg fa-check-square"></i> Remove Thumbnail</a>
                                                                                <?php
                                                                            } else {
                                                                                ?>
                                                                                <a class="btn btn-xs btn-default mt-1 action-set-thumbnail" id="<?=$row_file->id?>:1"><i class="fa fa-lg fa-square-o"></i> Set Thumbnail</a>
                                                                                <?php
                                                                            }
                                                                        }
                                                                        ?>
                                                                        <a class="btn btn-xs btn-danger mt-1 action-delete text-white" id="<?=$row_file->id?>"><i class="fa fa-lg fa-trash"></i> Hapus</a>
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
									<div class="col-sm-12">
                                        <div class="file-loading">
                                            <input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                                        </div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();

        $('#published-at').datetimepicker({
			format: 'Y-MM-DD H:mm'
		});

		$('#expired-at').datetimepicker({
			format: 'Y-MM-DD H:mm'
		});

        $('body').on('change', '.cb-expired-at', function() {
			if (this.checked) {
				$(".expired-at").removeAttr("readonly");
			} else {
				$(".expired-at").val("");
				$(".expired-at").attr("readonly", "readonly");
			}
		});

        $('.action-delete').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
            var setuju = confirm('Apakah anda yakin file ini akan dihapus?');
			if (setuju == true) {
                window.location.href = "<?=site_url()?>crm/admin/post_file_delete/<?=base64_encode($detail->id)?>/"+btoa(id);
            }
		});

        $('.action-set-thumbnail').bind('click', function(e) {
			e.preventDefault();
			var ex        = $(this).attr('id').split(':');
            var id        = ex[0];
            var thumbnail = ex[1];
            var setuju = confirm('Apakah anda yakin file ini akan di jadikan Thumbnail?');
			if (setuju == true) {
                window.location.href = "<?=site_url()?>crm/admin/post_file_thumbnail_save/<?=base64_encode($detail->id)?>/"+btoa(id)+"/"+btoa(thumbnail);
            }
		});

        $('body').on('change', '#type', function() {
			var value = $(this).val();
			if (value == 'LOG PERUBAHAN') {
				$('.space-expired').hide();
			} else {
				$('.space-expired').show();
			}
		});

        tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 600,
			toolbar_mode: 'sliding',
			setup: function (editor) {
				editor.on('change', function () {
					editor.save();
				});
			}
		});
	});
</script>
