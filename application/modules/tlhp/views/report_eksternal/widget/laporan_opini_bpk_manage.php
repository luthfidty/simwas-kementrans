<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body ffRoboto">
				                                <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-tindaklanjut" '); ?>
                                <div class="form-group mb-0 row">
                                        <label class="col-sm-12 col-form-label">Tahun</label>
                                        <div class="col-sm-12">
                                                <?= form_dropdown('tahun', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : (isset($detail->tahun) ? $detail->tahun : '')), '', "id='tahun' class='form-control select2' style='width: 100%;' required") ?>
                                        </div>
                                </div>
                                <hr class="hr-dash mt-3 mb-0">
                                <div class="form-group mb-0 row">
                                        <label class="col-sm-12 col-form-label">Opini</label>
                                        <div class="col-sm-12">
                                                <?= form_dropdown('opini', $list_opini, set_value('opini', isset($default['opini']) ? $default['opini'] : (isset($detail->opini) ? $detail->opini : '')), '', "id='opini' class='form-control select2' style='width: 100%;' required") ?>
                                        </div>
                                </div>
                                <hr class="hr-dash mt-3 mb-0">
                                <div class="form-group mb-0 row">
                                        <label class="col-sm-12 col-form-label">Hal Yang Perlu Jadi Perhatian</label>
                                        <div class="col-sm-12">
                                                <textarea class="form-control form-control-sm textarea" name="keterangan" placeholder="..."><?= isset($detail->keterangan) ? $detail->keterangan : '' ?></textarea>
                                        </div>
                                </div>
                                <div class="form-group mb-0 mt-3 row">
                                        <?php
                                        if ($id != '') {
                                                ?>
                                                <div class="col-lg-6">
                                                        <button type="button" class="btn btn-danger btn-block hapus-opini" id="<?=$id?>">Hapus <i class="fa fa-times-circle"></i></button>
                                                </div>
                                                <div class="col-lg-6">
                                                        <input type="hidden" name="id" class="id" value="<?=$id?>">
                                                        <button type="submit" class="btn btn-success btn-block" name="submit" value="submit">Simpan <i class="fa fa-check-circle"></i></button>
                                                </div>
                                                <?php
                                        } else {
                                                ?>
                                                <div class="col-lg-12">
                                                        <input type="hidden" name="id" class="id" value="<?=$id?>">
                                                        <button type="submit" class="btn btn-success btn-block" name="submit" value="submit">Simpan <i class="fa fa-check-circle"></i></button>
                                                </div>
                                                <?php
                                        }
                                        ?>

                                </div>
                                <?php echo form_close()?>
                        </div>
                </div>
        </div>
</div>
<script type="text/javascript">
        $(document).ready(function(){
                $('#form_modal').modal('show');

                $('#form_modal .select2').select2({
                        dropdownParent: $('#form_modal')
                });

                if (typeof tinymce !== 'undefined') {
                        tinymce.remove('#form_modal .textarea');
                        tinymce.init({
                                selector: '#form_modal .textarea',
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
                }

                $('#form_modal').on('hidden.bs.modal', function () {
                        if (typeof tinymce !== 'undefined') {
                                tinymce.remove('#form_modal .textarea');
                        }
                });
        });
</script>
