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
		<div class="modal-content">
			<div class="modal-header bg-info">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="col-lg-12">
					<div class="form-group row">
						<label class="col-sm-12 col-form-label">Nama Penanggungjawab TGR (Orang/PT/Pihak Lain)</label>
						<div class="col-sm-12">
							<input type="text" value="<?=$header->penanggung_jawab?>" name="penanggung_jawab" class="form-control" placeholder="Nama Penanggungjawab" readonly/>
						</div>
					</div>
					<hr style="border-top: 1px dashed #c1c1c1">
					<div class="form-group row">
						<label class="col-sm-12 col-form-label">Keterangan Setoran</label>
						<div class="col-sm-12">
							<textarea type="text" class="form-control textarea" name="keterangan_setoran" placeholder="Keterangan Setoran"><?=$detail->keterangan_setoran?></textarea>
						</div>
					</div>
					<hr style="border-top: 1px dashed #c1c1c1">
					<div class="form-group row">
						<label class="col-sm-4 col-form-label">Nilai Tindak Lanjut</label>
						<div class="col-sm-8">
							<input type="text" alt="integer" class="form-control" name="nilai_tindaklanjut" id="nilai_tindaklanjut" value="<?=$detail->nilai_tindaklanjut * 1?>" placeholder="Nilai Tindak Lanjut">
						</div>
					</div>
					<hr style="border-top: 1px dashed #c1c1c1">
					<div class="form-group row">
						<label class="col-sm-4 col-form-label">Nilai Bukti Setor</label>
						<div class="col-sm-8">
							<input type="text" alt="integer" class="form-control" name="nilai_setoran" id="nilai_setoran" value="<?=$detail->nilai_setoran * 1?>" placeholder="Nilai Bukti Setor">
						</div>
					</div>
					<hr style="border-top: 1px dashed #c1c1c1">
					<div class="form-group row">
						<label class="col-sm-4 col-form-label">No Bukti (Kode Billing/NTPN)</label>
						<div class="col-sm-8">
							<input type="text" value="<?=$detail->bukti_nomor?>" name="bukti_nomor" class="form-control" placeholder="Nomor Bukti"/>
						</div>
					</div>
					<hr style="border-top: 1px dashed #c1c1c1">
					<div class="form-group row">
						<label class="col-sm-4 col-form-label">Tanggal Bukti</label>
						<div class="col-sm-8">
							<div class="input-group date" id="bukti_tanggal" data-target-input="nearest">
								<input type="text" value="<?=$detail->bukti_tanggal?>" name="bukti_tanggal" class="form-control datetimepicker-input" data-target="#bukti_tanggal" placeholder="Tanggal Bukti" />
								<div class="input-group-append" data-target="#bukti_tanggal" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
					</div>

					<input type="hidden" class="form-control" name="eksternal_id" value="<?=$header->eksternal_id?>">
					<input type="hidden" class="form-control" name="eksternal_temuan_id" value="<?=$header->eksternal_temuan_id?>">
					<input type="hidden" class="form-control" name="rekomendasi_id" value="<?=$header->rekomendasi_id?>">
					<input type="hidden" class="form-control" name="rekomendasi_satker_id" value="<?=$header->rekomendasi_satker_id?>">
					<input type="hidden" class="form-control" name="kertas_kerja_id" value="<?=$header->id?>">
					<input type="hidden" class="form-control" name="id" value="<?=$id?>">
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-6">
							<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
						</div>
						<div class="col-lg-6">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-info" name="submit" value="submit" style="width: 100%;">Simpan <i class="fa fa-check"></i></button>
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

		$('#bukti_tanggal').datetimepicker({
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

		$('input[type="text"]').setMask();
	});
</script>