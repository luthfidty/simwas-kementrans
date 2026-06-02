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
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?> <b class="ffSystemUi"><?=$detail->kode_tiket?></b></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
				<div class="row">
                    <div class="col-sm-4">
                        <div class="form-group row mb-1">
                            <label class="col-sm-12 col-form-label">Kategori</label>
                            <div class="col-sm-12">
                                <?=form_dropdown('kategori_id',$list_kategori,set_value('kategori_id',isset($default['kategori_id']) ? $default['kategori_id'] : $detail->kategori_id),'', "id='kategori_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group row mb-1">
                            <label class="col-sm-12 col-form-label">Sub Kategori</label>
                            <div class="col-sm-12">
                                <?=form_dropdown('kategori_sub_id',$list_kategori_sub,set_value('kategori_sub_id',isset($default['kategori_sub_id']) ? $default['kategori_sub_id'] : $detail->kategori_sub_id),'', "id='kategori_sub_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group row mb-1">
                            <label class="col-sm-12 col-form-label">Prioritas</label>
                            <div class="col-sm-12">
                                <?=form_dropdown('prioritas_id',$list_prioritas,set_value('prioritas_id',isset($default['prioritas_id']) ? $default['prioritas_id'] : $detail->prioritas_id),'', "id='prioritas_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group row mb-1">
                            <label class="col-sm-12 col-form-label">Butuh Approval?</label>
                            <div class="col-sm-12">
                                <?=form_dropdown('approval',$list_approval,set_value('approval',isset($default['approval']) ? $default['approval'] : $detail->approval),'', "id='approval' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <label class="col-sm-12 col-form-label">Judul Pengajuan</label>
                    <div class="col-sm-12">
                        <input type="text" class="form-control form-control-sm" name="judul" value="<?=$detail->judul?>" placeholder="Judul pengajuan" required>
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Deskripsi / Keluhan</label>
                    <div class="col-sm-12">
                        <textarea type="text" class="form-control form-control-sm textarea" name="deskripsi" placeholder="Deskripsi atau keluhan" required><?=$detail->deskripsi?></textarea>
                    </div>
                </div>
				<div class="form-group row mb-1">
					<label class="col-sm-12 col-form-label">Tambah File Pendukung</label>
					<div class="col-sm-12">
						<div class="file-loading">
							<input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
						</div>
					</div>
				</div>
				<div class="form-group row mb-1">
					<label class="col-sm-12 col-form-label">Tags</label>
					<div class="col-sm-12">
						<input id="tagsInput" class="tagify--custom-dropdown w-100" name="tags" value="<?=htmlspecialchars($detail->tags, ENT_QUOTES);?>" placeholder="Tambah tag..." />
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between ffRoboto">
				<input type="hidden" name="tiket_id" value="<?=$tiket_id?>">
				<button onclick="return confirm('Apakah anda yakin tiket sudah sesuai?');" class="btn btn-md btn-success btn-block rounded-pill mb-1 fs14 fw800" type="submit" value="submit" name="submit">Sesuaikan <i class="fa fa-check"></i></button>
			</div>
		    <?php echo form_close()?>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(".file").fileinput({
        showPreview: false,
        previewFileType: "image",
        browseClass: "btn btn-default",
        browseLabel: "Browse...",
    });

	$(document).ready(function(){
		$("#form_modal").modal({
			show:true
		});

        $('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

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

		// Initialize Tagify
		var input = document.querySelector('#tagsInput');

		var tagify = new Tagify(input, {
            whitelist: <?php if (isset($list_tags)) { echo $list_tags; } else { echo '[]'; } ?>,
			maxTags: 10,
			dropdown: {
				maxItems: 20,           // <- mixumum allowed rendered suggestions
				classname: 'tags-look', // <- custom classname for this dropdown, so it could be targeted
				enabled: 0,             // <- show suggestions on focus
				closeOnSelect: false    // <- do not hide the suggestions dropdown once an item has been selected
			}
		});
		
	});
</script>