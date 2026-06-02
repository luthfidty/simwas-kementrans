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
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="col-lg-12">
					<div class="card card-info card-outline card-outline-tabs">
						<div class="card-header p-0 border-bottom-0">
							<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
								<li class="nav-item">
									<a class="nav-link" id="profil-lhp-tab" data-toggle="pill" href="#profil-lhp" role="tab" aria-controls="profil-lhp" aria-selected="false"><b>Profil LHP</b></a>
								</li>
								<?php
								if ($tindaklanjut) 
								{
									?>
									<li class="nav-item">
										<a class="nav-link" id="tl-sebelum-tab" data-toggle="pill" href="#tl-sebelum" role="tab" aria-controls="tl-sebelum" aria-selected="false"><b>TL Sebelumnya</b></a>
									</li>
									<?php
								}
								?>
								<li class="nav-item">
									<a class="nav-link active" id="tl-form-tab" data-toggle="pill" href="#tl-form" role="tab" aria-controls="tl-form" aria-selected="true"><b>Form TL</b></a>
								</li>
							</ul>
						</div>
						<div class="card-body" style="padding: 10px;">
							<div class="tab-content" id="custom-tabs-four-tabContent">
								<div class="tab-pane fade" id="profil-lhp" role="tabpanel" aria-labelledby="profil-lhp-tab">
									<table class="table table-striped table-sm" style="font-size: 14px;">
										<tr>
											<th width="20%">Tahun</th>
											<td width="1%">:</td>
											<td><?=$header->tahun_audit?></td>
										</tr>
										<tr>
											<th width="20%">No LHP</th>
											<td width="1%">:</td>
											<td><?=$header->nomor_lhp?></td>
										</tr>
										<tr>
											<th width="20%">Judul LHP</th>
											<td width="1%">:</td>
											<td><?=$header->judul_lhp?></td>
										</tr>
										<tr>
											<th width="20%">Judul Temuan</th>
											<td width="1%">:</td>
											<td><?=$header->judul_temuan?></td>
										</tr>
										<tr>
											<th width="20%">Nilai Temuan</th>
											<td width="1%">:</td>
											<td><?=rupiah($header->nilai_temuan)?></td>
										</tr>
										<tr>
											<th width="20%">Rekomendasi BPK</th>
											<td width="1%">:</td>
											<td><?=$header->judul_rekomendasi?></td>
										</tr>
										<tr>
											<th width="20%">Nilai Rekomendasi BPK</th>
											<td width="1%">:</td>
											<td><?=rupiah($header->nilai_rekomendasi)?></td>
										</tr>
										<tr>
											<th width="20%">Rekomendasi Satker</th>
											<td width="1%">:</td>
											<td><?=$header->judul_rekomendasi_satker?></td>
										</tr>
										<tr>
											<th width="20%">Nilai Rekomendasi Satker</th>
											<td width="1%">:</td>
											<td><?=rupiah($header->nilai_rekomendasi_satker)?></td>
										</tr>
										<tr>
											<th width="20%">Nama Eselon</th>
											<td width="1%">:</td>
											<td><?=$header->eselon?></td>
										</tr>
										<tr>
											<th width="20%">Nama Satker</th>
											<td width="1%">:</td>
											<td><?=$header->satker?></td>
										</tr>
									</table>
								</div>
								<div class="tab-pane fade" id="tl-sebelum" role="tabpanel" aria-labelledby="tl-sebelum-tab">
									<table class="table table-bordered table-sm fs14 ffRoboto">
										<thead class="fw800">
											<tr>
												<td align="center" class="align-middle" rowspan="2">No.</td>
												<td align="center" class="align-middle" rowspan="2" width="40%">Tindak Lanjut</td>
												<td align="center" class="align-middle" rowspan="2">Tanggal TL</td>
												<td align="center" class="align-middle" colspan="2">(%) Progress Penyelesaian TL</td>
												<td align="center" class="align-middle" rowspan="2" width="8%">Nilai</td>
												<td align="center" class="align-middle" rowspan="2" width="40%">Lampiran</td>
											</tr>
											<tr>
												<td align="center" class="align-middle">Ditetapkan Satker</td>
												<td align="center" class="align-middle">Ditetapkan ITJEN</td>
											</tr>
										</thead>
										<tbody>
											<?php
											$no = 1;
											foreach ($tindaklanjut as $row_tindaklanjut) 
											{
												$this->db->select("*", false);
												$this->db->from("z_audit_eksternal_lampiran");
												$this->db->where("kategori", "TINDAKLANJUT");
												$this->db->where("kode", $row_tindaklanjut->id);
												$this->db->where("deleted", 0);
												$lampiran2 = $this->db->get()->result();
												?>
												<tr>
													<td align="center" width="1%"><?=$no++?>.</td>
													<td>
														<?php
														if (trim($row_tindaklanjut->deskripsi) != '') 
														{
															echo $row_tindaklanjut->deskripsi;
														}
														else
														{
															echo $row_tindaklanjut->deskripsi_usulan;
														}
														?>
													</td>
													<td align="center"><?=tanggal($row_tindaklanjut->tanggal)?></td>
													<td align="center"><?php if (($row_tindaklanjut->progress_satker * 1) > 0) { echo $row_tindaklanjut->progress_satker.'%'; } else { echo '-'; } ?></td>
													<td align="center"><?php if (($row_tindaklanjut->progress_itjen * 1) > 0) { echo $row_tindaklanjut->progress_itjen.'%'; } else { echo '-'; } ?></td>
													<td align="right"><?=rupiah2($row_tindaklanjut->nilai)?></td>
													<td>
														<?php
														if ($lampiran2) 
														{
															foreach ($lampiran2 as $row_lampiran) 
															{
																?>
																<i class="fa fa-paperclip"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/'.$row_lampiran->file_pendukung?>" target="_blank" title="<?= $row_lampiran->file_pendukung ?>"><?= custom_echo($row_lampiran->file_pendukung, 150) ?></a>
																<br>
																<?php
															}
														}
														else 
														{
															echo '-';
														}
														?>
													</td>
												</tr>
												<?php
											}
											?>
										</tbody>
									</table>
								</div>
								<div class="tab-pane fade active show" id="tl-form" role="tabpanel" aria-labelledby="tl-form-tab">
									<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-tindaklanjut" '); ?>
									<div class="form-group row">
										<label class="col-sm-12 col-form-label">Rencana Aksi</label>
										<div class="col-sm-12">
											<?=form_dropdown('rencana_aksi_id',$list_rencana_aksi,set_value('rencana_aksi_id',isset($default['rencana_aksi_id']) ? $default['rencana_aksi_id'] : ''),'', "id='rencana_aksi_id' class='form-control select2' style='width: 100%;'")?>
										</div>
									</div>
									<hr class="mb-0" style="border-top: 1px dashed #c1c1c1">
									<div class="form-group row">
										<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Tindak Lanjut</label>
										<div class="col-sm-12">
											<textarea type="text" class="form-control textarea" name="deskripsi" placeholder="Tindak Lanjut"></textarea>
										</div>
									</div>
									<hr style="border-top: 1px dashed #c1c1c1">
									<div class="form-group row">
										<label class="col-sm-3 col-form-label">Nilai Tindak Lanjut</label>
										<div class="col-sm-2">
											<?=form_dropdown('currency',$list_currency,set_value('currency',isset($default['currency']) ? $default['currency'] : ''),'', "id='currency' class='form-control select2' style='width: 100%;'")?>
										</div>
										<div class="col-sm-3">
											<input type="text" alt="integer" class="form-control" name="nilai" id="nilai" value="<?=$detail->nilai * 1?>" placeholder="Nilai Tindak Lanjut">
										</div>
									</div>
									<hr style="border-top: 1px dashed #c1c1c1">
									<div class="form-group row">
										<label class="col-sm-3 col-form-label">Tanggal Tindak Lanjut</label>
										<div class="col-sm-3">
											<div class="input-group date" id="tanggal" data-target-input="nearest">
												<input type="text" value="<?=$tanggal?>" name="tanggal" class="form-control datetimepicker-input" data-target="#tanggal" />
												<div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
													<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
												</div>
											</div>
										</div>
									</div>
									<hr style="border-top: 1px dashed #c1c1c1">
									<div class="form-group row">
										<label class="col-sm-3 col-form-label">(%) Progress Penyelesaian TL</label>
										<div class="col-sm-3">
											<div class="input-group">
												<input type="number" name="progress_satker" value="<?=$detail->progress_satker * 1?>" class="form-control float-right" placeholder="(%) Progress Penyelesaian TL">
												<div class="input-group-prepend">
													<span class="input-group-text">
														<i class="fa fa-percent"></i>
													</span>
												</div>
											</div>
										</div>
									</div>
									<hr style="border-top: 1px dashed #c1c1c1">
									<div class="form-group row">
										<label class="col-sm-12 col-form-label">Lampiran</label>
										<div class="col-sm-12">
											<div class="file-loading">
												<input name="files[]" id="files" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
											</div>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-form-label">Keterangan Lampiran</label>
										<div class="col-sm-12">
											<textarea type="text" class="form-control" name="keterangan_lampiran" id="keterangan_lampiran" placeholder="Keterangan Lampiran"></textarea> 
										</div>
									</div>
									<input type="hidden" class="form-control" id="pengajuan" name="pengajuan" value="0">
									<input type="hidden" class="form-control" name="rekomendasi_satker_id" value="<?=$rekomendasi_satker_id?>">
									<?php echo form_close()?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-6">
							<button type="button" id="simpan" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Simpan <i class="fa fa-check"></i></button>
						</div>
						<div class="col-lg-6">
							<button type="button" id="simpan-ajukan" class="btn btn-warning" name="submit" value="submit" style="width: 100%;">Simpan & Ajukan <i class="fa fa-arrow-right"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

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

		$('#tanggal_rencana_aksi').datetimepicker({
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
		// $('.textarea').summernote();

		$('input[type="text"]').setMask();

		$('#simpan').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-tindaklanjut')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/eksternal/save_tindaklanjut_modal/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("simpan").disabled = true;
						document.getElementById("simpan-ajukan").disabled = true;
					},
					success: function (dt) {
						document.getElementById("simpan").disabled = false;
						document.getElementById("simpan-ajukan").disabled = false;
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
					}
				});
			}
		});

		$('#simpan-ajukan').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				$('#pengajuan').val(1);
				var form = $('#form-tindaklanjut')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/eksternal/save_tindaklanjut_modal/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("simpan").disabled = true;
						document.getElementById("simpan-ajukan").disabled = true;
					},
					success: function (dt) {
						document.getElementById("simpan").disabled = false;
						document.getElementById("simpan-ajukan").disabled = false;
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
					}
				});
			}
		});
	});
</script>