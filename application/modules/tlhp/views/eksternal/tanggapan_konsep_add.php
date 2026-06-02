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
</style>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl fs14 ffRoboto">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> Form <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-4">
						<div class="form-group mb-0 row">
							<label class="col-sm-12 col-form-label">Satuan Kerja</label>
							<div class="col-sm-12">
								<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $detail->satker_id),'', "id='satker_id' class='form-control select2' style='width: 100%;' required")?>
							</div>
						</div>
					</div>
					<div class="col-sm-4">
						<label class="col-sm-12 col-form-label">Tanggal Tanggapan</label>
						<div class="col-sm-12">
							<div class="input-group date" id="tanggal" data-target-input="nearest">
								<input type="text" value="<?=$tanggal?>" name="tanggal" class="form-control datetimepicker-input" data-target="#tanggal" />
								<div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-4">
						<label class="col-sm-12 col-form-label">Penanggung Jawab</label>
						<div class="col-sm-12">
							<input type="text" class="form-control" name="penanggung_jawab" id="penanggung_jawab" value="<?=$detail->penanggung_jawab?>" placeholder="Penanggung Jawab">
						</div>
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<label class="col-sm-12 col-form-label">Deskripsi Tanggapan</label>
					<div class="col-sm-12">
						<textarea type="text" class="form-control textarea" name="tanggapan" placeholder="Tanggapan">
							<?=$detail->tanggapan?>
						</textarea>
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<label class="col-sm-12 col-form-label">Nilai Tanggapan</label>
					<div class="col-sm-12">
						<input type="number" name="nilai" value="<?=$detail->nilai * 1?>" class="form-control" placeholder="Nilai Tanggapan">
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" class="form-control" name="eksternal_konsep_id" value="<?=$eksternal_konsep_id?>">
				<input type="hidden" class="form-control" name="eksternal_konsep_temuan_id" value="<?=$eksternal_konsep_temuan_id?>">
				<input type="hidden" class="form-control" name="id" value="<?=$detail->id?>">
				<?php
				if ($detail->id) 
				{
					?>
					<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-info" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil"></i> Ubah</button>
					<?php
				}
				else
				{
					?>
					<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-info" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
					<?php
				}
				?>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function () {
		bsCustomFileInput.init();

		$('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$("#form_modal").modal({
			show:true,
			backdrop:'static'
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
	});
</script>