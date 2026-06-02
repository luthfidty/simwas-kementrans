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

<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<?php echo form_open_multipart($this->uri->uri_string(), 'id="form-konten" class="form-horizontal form-validation"'); ?>
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <div class="form-group row mb-1">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-12 col-form-label">Judul Konten</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" name="title" id="title" value="<?=$detail->title?>" placeholder="Judul Konten" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <div class="col-sm-3">
                        <div class="form-group row">
                            <div class="col-sm-12 mb-1">
                                <div class="row">
                                    <label class="col-sm-12 col-form-label">Tipe Konten</label>
                                    <div class="col-sm-12">
                                        <?=form_dropdown('type',$list_type,set_value('type',isset($default['type']) ? $default['type'] : $detail->type),'', "id='type' class='form-control' style='width: 100%;' required")?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-1">
                                <div class="row">
                                    <label class="col-sm-12 col-form-label">Pup Up</label>
                                    <div class="col-sm-12">
                                        <?=form_dropdown('popup',$list_popup,set_value('popup',isset($default['popup']) ? $default['popup'] : $detail->popup),'', "id='popups' class='form-control' style='width: 100%;' required")?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-1">
                                <div class="row">
                                    <label class="col-sm-12 col-form-label">Waktu Publish</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control w-100" name="published_at" value="<?php if ($detail) { echo $detail->published_at; } else { echo date('Y-m-d'); } ?>" id="published-at" required/>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-1">
                                <div class="row">
                                    <label class="col-sm-12 col-form-label">Waktu Berakhir</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control w-100" name="expired_at" value="<?php if ($detail) { echo $detail->expired_at; } else { echo date('Y-m-d'); } ?>" id="expired-at" required/>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-1">
                                <div class="row">
                                    <label class="col-sm-12 col-form-label">Author</label>
                                    <div class="col-sm-12">
                                        <?=form_dropdown('author',$list_author,set_value('author',isset($default['author']) ? $default['author'] : $author),'', "id='author' class='form-control select2' style='width: 100%;' required")?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-1">
                                <div class="row">
                                    <label class="col-sm-12 col-form-label">Status Konten</label>
                                    <div class="col-sm-12">
                                        <?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $detail->status),'', "id='status' class='form-control' style='width: 100%;' required")?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-9">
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
                                                <div class="col-sm-4 mb-3" id="file-<?=$row_file->id?>">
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
                                                                <a class="btn btn-xs btn-danger mt-1 action-delete-file text-white" id="<?=$row_file->id?>"><i class="fa fa-lg fa-trash"></i> Hapus</a>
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
			<div class="modal-footer">
                <input type="hidden" value="<?=$id?>" name="id"/>
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-primary waves-effect waves-light form-konten-save" name="submit" value="submit"><img class="dnone form-konten-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	var published_at = document.querySelector("#published-at");
	var expired_at = document.querySelector("#expired-at");

    $(".file").fileinput({
        showPreview: false,
        fileActionSettings: {
            showZoom: false
        }
    });

	$(document).ready(function(){
		$("#form_modal").modal('show');

		published_at.flatpickr({
			monthSelectorType: "static",
			static: true
		});

		expired_at.flatpickr({
			monthSelectorType: "static",
			static: true
		});

        $('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

        tinymce.init({
			selector: '.textarea',
			height: 600,
			setup: function (editor) {
				editor.on('change', function () {
					editor.save();
				});
			}
		});

        $("#form-konten").on("submit", function(e) {
			var form     = $('#form-konten')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/manajemen/konten_save';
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
					$('.form-konten-loading').show(); 
					$('.form-konten-save').attr('disabled','disabled');
				},
				success: function (dt) {
					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
						$('.form-konten-loading').hide(); 
                        loadDataContent();
						showToast(dt.msg, dt.status);
					} else {
						setTimeout(function(){ 
							$('.form-konten-loading').hide(); 
							$('.form-konten-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

        $('.action-delete-file').on('click', function(e) {
			var id = $(this).attr('id');
            var setuju = confirm('Apakah anda yakin file ini akan dihapus?');
			if (setuju == true) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo site_url();?>ewai/manajemen/konten_file_delete',
                    data: { id: id },
                    dataType: 'json',
                    success: function (dt) {
                        showToast(dt.msg, dt.status);
                        if (dt.status == 'success') {
                            $('#file-' + id).remove();
                        }
                    }
                });
            }
			e.preventDefault();
		});

        $('.action-set-thumbnail').on('click', function(e) {
			e.preventDefault();
			var ex        = $(this).attr('id').split(':');
            var id        = ex[0];
            var thumbnail = ex[1];
            var setuju = confirm('Apakah anda yakin file ini akan di jadikan Thumbnail?');
			if (setuju == true) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo site_url();?>ewai/manajemen/konten_file_thumbnail_save',
                    data: { id: id, thumbnail: thumbnail, konten_id: '<?=$id?>' },
                    dataType: 'json',
                    success: function (dt) {
                        showToast(dt.msg, dt.status);
                        if (dt.status == 'success') {
                            $('#form_modal').modal('hide');
                        }
                    }
                });
            }
		});
	});
</script>