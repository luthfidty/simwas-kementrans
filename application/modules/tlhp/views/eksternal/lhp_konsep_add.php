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
$list_tahun = array(
	'' => 'Pilih Tahun',
	date('Y',strtotime('-20 years')) => date('Y',strtotime('-20 years')),
	date('Y',strtotime('-19 years')) => date('Y',strtotime('-19 years')),
	date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
	date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
	date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
	date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
	date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
	date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
	date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
	date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
	date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
	date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
	date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
	date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
	date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
	date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
	date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
	date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
	date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);

$list_jenis_pemeriksa = array(
	'' => 'Pilih',
	'1' => 'Pemeriksa Keuangan',
	'2' => 'Pemeriksa Kinerja',
	'3' => 'Pemeriksa Tujuan Tertentu',
	'4' => 'Pemeriksa Lainnya',
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">No Surat Tugas Pemeriksaan</label>
							<div class="col-sm-3">
								<input type="text" class="form-control" name="nomor_st" id="nomor_st" value="<?=$detail->nomor_st?>" placeholder="Nomor Surat Tugas Pemeriksaan">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tanggal Surat Tugas</label>
							<div class="col-sm-3">
								<div class="input-group date" id="tanggal_st" data-target-input="nearest">
									<input type="text" value="<?=$tanggal_st?>" name="tanggal_st" class="form-control datetimepicker-input" data-target="#tanggal_st" />
									<div class="input-group-append" data-target="#tanggal_st" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Judul Pemeriksaan</label>
							<div class="col-sm-8">
								<input type="text" class="form-control" name="judul" id="judul" value="<?=$detail->judul?>" placeholder="Judul Pemeriksaan">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Instansi Pemeriksa</label>
							<div class="col-sm-5">
								<input type="text" class="form-control" name="instansi_pemeriksaan" id="instansi_pemeriksaan" value="<?=$detail->instansi_pemeriksaan?>" placeholder="Instansi Pemeriksa">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Jenis Pemeriksaan</label>
							<div class="col-sm-3">
								<?=form_dropdown('jenis_pemeriksaan_id',$list_jenis_pemeriksa,set_value('jenis_pemeriksaan_id',isset($default['jenis_pemeriksaan_id']) ? $default['jenis_pemeriksaan_id'] : $detail->jenis_pemeriksaan_id),'', "id='jenis_pemeriksaan_id' onchange='GetSelectedTextValue(this)' class='form-control select2' style='width: 100%;' required")?>
							</div>
							<div class="col-sm-3">
								<?php
								if ($detail->jenis_pemeriksaan_id == 4)
								{
									$readonly = '';
								}
								else
								{
									$readonly = 'readonly';
								}
								?>
								<input type="text" class="form-control" name="jenis_pemeriksaan_nama" id="jenis_pemeriksaan_nama" value="<?=$detail->jenis_pemeriksaan_nama?>" placeholder="Jenis Pemeriksa" <?=$readonly?>>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tahun Anggaran</label>
							<div class="col-sm-3">
								<?=form_dropdown('tahun_anggaran_awal',$list_tahun,set_value('tahun_anggaran_awal',isset($default['tahun_anggaran_awal']) ? $default['tahun_anggaran_awal'] : $tahun_anggaran_awal),'', "id='tahun_anggaran_awal' class='form-control select2' style='width: 100%;' required")?>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<center>
									<span>s/d</span>
								</center>
							</div>
							<div class="col-sm-3">
								<?=form_dropdown('tahun_anggaran_akhir',$list_tahun,set_value('tahun_anggaran_akhir',isset($default['tahun_anggaran_akhir']) ? $default['tahun_anggaran_akhir'] : $tahun_anggaran_akhir),'', "id='tahun_anggaran_akhir' class='form-control select2' style='width: 100%;' required")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tahun Audit</label>
							<div class="col-sm-3">
								<?=form_dropdown('tahun_audit',$list_tahun,set_value('tahun_audit',isset($default['tahun_audit']) ? $default['tahun_audit'] : $tahun_audit),'', "id='tahun_audit' class='form-control select2' style='width: 100%;' required")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tanggal Audit</label>
							<div class="col-sm-3">
								<div class="input-group date" id="tanggal_audit_awal" data-target-input="nearest">
									<input type="text" value="<?=$tanggal_audit_awal?>" name="tanggal_audit_awal" class="form-control datetimepicker-input" data-target="#tanggal_audit_awal" />
									<div class="input-group-append" data-target="#tanggal_audit_awal" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<center>
									<span>s/d</span>
								</center>
							</div>
							<div class="col-sm-3">
								<div class="input-group date" id="tanggal_audit_akhir" data-target-input="nearest">
									<input type="text" value="<?=$tanggal_audit_akhir?>" name="tanggal_audit_akhir" class="form-control datetimepicker-input" data-target="#tanggal_audit_akhir" />
									<div class="input-group-append" data-target="#tanggal_audit_akhir" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-lg-12">
								<div class="card card-danger card-outline card-outline-tabs">
									<div class="card-header p-0 border-bottom-0">
										<ul class="nav nav-tabs" id="textArea" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="dasar-pemeriksaan-tab" data-toggle="pill" href="#dasar-pemeriksaan" role="tab" aria-controls="dasar-pemeriksaan" aria-selected="true" style="font-weight: 800;">Dasar Pemeriksaan</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="tujuan-pemeriksaan-tab" data-toggle="pill" href="#tujuan-pemeriksaan" role="tab" aria-controls="tujuan-pemeriksaan" aria-selected="false" style="font-weight: 800;">Tujuan Pemeriksaan</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="ruang-lingkup-tab" data-toggle="pill" href="#ruang-lingkup" role="tab" aria-controls="ruang-lingkup" aria-selected="false" style="font-weight: 800;">Ruang Lingkup</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="tim-pelaksana-tab" data-toggle="pill" href="#tim-pelaksana" role="tab" aria-controls="tim-pelaksana" aria-selected="false" style="font-weight: 800;">Tim Pelaksana Penugasan</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="file-klhp-tab" data-toggle="pill" href="#file-klhp" role="tab" aria-controls="file-klhp" aria-selected="false" style="font-weight: 800;">File KLHP</a>
											</li>
										</ul>
									</div>
									<div class="card-body">
										<div class="tab-content" id="textAreaContent">
											<div class="tab-pane fade show active" id="dasar-pemeriksaan" role="tabpanel" aria-labelledby="dasar-pemeriksaan-tab">
												<textarea type="text" class="form-control textarea" name="dasar_pemeriksaan" placeholder="Dasar Pemeriksaan">
													<?=$detail->dasar_pemeriksaan?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="tujuan-pemeriksaan" role="tabpanel" aria-labelledby="tujuan-pemeriksaan-tab">
												<textarea type="text" class="form-control textarea" name="tujuan_pemeriksaan" placeholder="Tujuan Pemeriksaan">
													<?=$detail->tujuan_pemeriksaan?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="ruang-lingkup" role="tabpanel" aria-labelledby="ruang-lingkup-tab">
												<textarea type="text" class="form-control textarea" name="ruang_lingkup" placeholder="Ruang Lingkup">
													<?=$detail->ruang_lingkup?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="tim-pelaksana" role="tabpanel" aria-labelledby="tim-pelaksana-tab">
												<div class="col-sm-12">
													<div class="alert alert-info alert-dismissible">
														<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
														<h5><i class="icon fas fa-info"></i> Info!</h5>
														Silahkan masukan data Tim Pelaksana Penugasan
													</div>
													<div class="table-responsive" id="form-peserta">
														<table class="table table-striped table-bordered" width="100%">
															<tr>
																<td align="center" width="4%">No</td>
																<td align="center">Nama</td>
																<td align="center">Posisi</td>
																<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add" href="#"><i class="fa fa-plus"></i></a></td>
															</tr>
															<?php
															$no = 1;
															if ($detail_pelaksana) {
																foreach ($detail_pelaksana as $row) {
																	?>
																	<tr>
																		<td align="center" width="1%"><?= $no++ ?></td>
																		<td><input name="konsep_pelaksana_id[]" id="konsep_pelaksana_id" class="form-control" type="hidden" value="<?= $row->id ?>" /><input name="nama[]" id="nama" class="form-control" placeholder="Nama" type="text" value="<?= $row->nama ?>" required /></td>
																		<td><?= str_replace(array("\r", "\n"), '', form_dropdown('posisi_id[]', $list_posisi, $row->posisi_id, '', "class='form-control select2' style='width:100%;' required")) ?></td>
																		<td><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
																	</tr>
																	<?php
																}
															}
															?>
														</table>
													</div>
												</div>
											</div>
											<div class="tab-pane fade" id="file-klhp" role="tabpanel" aria-labelledby="file-klhp-tab">
												<?php
												if ($detail->lampiran == 0 || $detail->lampiran == '')
												{
													?>
													<div class="form-group row">
														<label class="col-sm-3 col-form-label">Lampiran</label>
														<div class="col-sm-9">
															<div class="input-group">
																<div class="custom-file">
																	<input type="file" name="lampiran_lhp[]" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
																	<label class="custom-file-label" for="exampleInputFile">Choose file</label>
																</div>
															</div>
														</div>
													</div>
													<?php
												}
												else
												{
													?>
													<div class="form-group row">
														<label class="col-sm-3 col-form-label">Lampiran</label>
														<div class="col-sm-9" style="align-self: center;">
															<i class="fa fa-file-alt" style="color: #dc3545;"></i> &nbsp;<a href="<?=base_url().'uploads/lampiran/tlhp/'.$detail->lampiran?>" target="_blank"><?=$detail->lampiran?></a>
														</div>
													</div>
													<hr style="border-top: 1px dashed #c1c1c1">
													<div class="form-group row">
														<label class="col-sm-3 col-form-label">&nbsp;</label>
														<div class="col-sm-2">
															<input id="ubah_lampiran" type="checkbox" value="1" name="ubah_lampiran" /> Ubah Lampiran
														</div>
														<div class="col-sm-7" id="lampiran-space" style="display: none;">
															<div class="input-group">
																<div class="custom-file">
																	<input type="file" name="lampiran_lhp[]" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
																	<label class="custom-file-label" for="exampleInputFile">Choose file</label>
																</div>
															</div>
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
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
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
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	function GetSelectedTextValue(jenis_pemeriksa) {
		var selectedText = jenis_pemeriksa.options[jenis_pemeriksa.selectedIndex].innerHTML;
		var selectedValue = jenis_pemeriksa.value;
		if (selectedValue == 4)
		{
			$('#jenis_pemeriksaan_nama').attr('readonly', false);
			$('#jenis_pemeriksaan_nama').focus();
			<?php
			if (trim($detail->jenis_pemeriksaan_nama) != '' && $detail->jenis_pemeriksaan_id == 4)
			{
				?>
				$('#jenis_pemeriksaan_nama').val('<?=$detail->jenis_pemeriksaan_nama?>');
				<?php
			}
			else
			{
				?>
				$('#jenis_pemeriksaan_nama').val('');
				<?php
			}
			?>
		}
		else
		{
			$('#jenis_pemeriksaan_nama').attr('readonly', true);
			$('#jenis_pemeriksaan_nama').val(selectedText);
		}
	}

	$(document).ready(function () {
		bsCustomFileInput.init();

		$('.select2').select2();

		$('#tanggal_st').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_audit_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_audit_akhir').datetimepicker({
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
		// $('.textarea').summernote()

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/eksternal/lhp_konsep");
		});

		$('#ubah_lampiran').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#lampiran-space').show();
			}
			else{
				$('#lampiran-space').hide();
			}
		});

		$('#ubah_lampiran_penugasan').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#lampiran-penugasan-space').show();
			}
			else{
				$('#lampiran-penugasan-space').hide();
			}
		});

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-peserta table').append("<tr><td class='countrow'>#</td><td><input name='konsep_pelaksana_id[]' id='konsep_pelaksana_id' class='form-control' type='hidden' value=''/><input name='nama[]' id='nama' class='form-control binput1' placeholder='Nama' type='text' value='' required/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('posisi_id[]', $list_posisi, '', '', "class='form-control binput2' style='width:100%;' required")) ?></td><td><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-peserta table tr:last').find('.binput2').attr('id', 'binput2-' + bcount);
			$("#binput2-" + bcount).select2();
			nomorCounter();
		});

		$("#form-peserta").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-peserta table tr').length > 1) {
				if (trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if (setuju == true) {
						trdel.closest("tr").remove();
						nomorCounter();
					}
				} else {
					trdel.closest("tr").remove();
					nomorCounter();
				}
			}
		});

		function nomorCounter() {
			$('#form-peserta table tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-peserta table tr');
				$(this).html(rowIndex);
			});
		}
	});
</script>
