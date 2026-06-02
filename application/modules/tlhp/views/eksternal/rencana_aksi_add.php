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

	.nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
		color: red !important;
	}

	.card.card-outline-tabs .card-header a {
		border-top: 3px solid transparent;
		color: #b3b3b3;
	}

	.card-danger.card-outline-tabs>.card-header a.active {
		border-top: 3px solid #dc3545;
		color: #212529;
	}
</style>
<?php 
$list_currency = array(
	'IDR' => 'IDR',
	'USD' => 'USD',
	'SGD' => 'SGD',
	'JPY' => 'JPY',
);
?>
<?php
function custom_echo($x, $length)
{
	if (strlen($x) <= $length) {
		echo $x;
	} else {
		$y = substr($x, 0, $length) . '...';
		echo $y;
	}
}
?>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-tindaklanjut" '); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content ffRoboto">
			<div class="modal-header bg-info">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body fs14">
				<div class="col-lg-12">
					<div class="form-group row mb-1">
						<label class="col-sm-12 col-form-label"><b style="color: red;">*</b>Uraian Rencana Aksi</label>
						<div class="col-sm-12">
							<textarea type="text" class="form-control form-control-sm textarea" name="uraian" placeholder="Uraian Rencana Aksi"><?=$detail->uraian?></textarea>
						</div>
					</div>
					<div class="form-group row mb-1">
						<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Batas Akhir Rencana Aksi</label>
						<div class="col-sm-12">
							<div class="input-group date" id="tanggal" data-target-input="nearest">
								<input type="text" value="<?=$detail->tanggal?>" name="tanggal" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal" placeholder="Tanggal batas akhir rencana aksi"/>
								<div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group row mb-1">
						<label class="col-sm-12 col-form-label">Nama PIC</label>
						<div class="col-sm-12">
							<input type="text" class="form-control form-control-sm" name="pic_nama" id="pic_nama" value="<?=$detail->pic_nama?>" placeholder="Nama PIC rencana aksi">
						</div>
					</div>
					<div class="form-group row mb-1">
						<label class="col-sm-12 col-form-label">Jabatan PIC</label>
						<div class="col-sm-12">
							<input type="text" class="form-control form-control-sm" name="pic_jabatan" id="pic_jabatan" value="<?=$detail->pic_jabatan?>" placeholder="Jabatan PIC rencana aksi">
						</div>
					</div>
					<input type="hidden" class="form-control form-control-sm" name="eksternal_id" value="<?=$header->eksternal_id?>">
					<input type="hidden" class="form-control form-control-sm" name="eksternal_temuan_id" value="<?=$header->eksternal_temuan_id?>">
					<input type="hidden" class="form-control form-control-sm" name="rekomendasi_id" value="<?=$header->rekomendasi_id?>">
					<input type="hidden" class="form-control form-control-sm" name="rekomendasi_satker_id" value="<?=$header->id?>">
					<input type="hidden" class="form-control form-control-sm" name="id" value="<?=$id?>">
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-lg-6">
							<button type="button" class="btn btn-sm btn-block btn-default" data-dismiss="modal">Close</button>
						</div>
						<div class="col-lg-6">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-sm btn-block btn-info" name="submit" value="submit">Simpan <i class="fa fa-check"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>

<script type="text/javascript">
	$(document).ready(function(){
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});
		
		$('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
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