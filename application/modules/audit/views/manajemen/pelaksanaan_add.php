<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php
$list_tahun = array(
	'' => 'Pilih Tahun',
	date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?= $toolbar_title ?></h3>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body" style="padding: 0px;">
						<div class="row">
							<div class="col-12">
								<div class="card card-navy card-outline card-outline-tabs">
									<div class="card-header p-0 border-bottom-0">
										<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="surat-tugas-tab" data-toggle="pill" href="#surat-tugas" role="tab" aria-controls="surat-tugas" aria-selected="true"><b><i class="ion-ios-list-outline"></i> Surat Tugas</b></a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="pelaksana-penugasan-internal-tab" data-toggle="pill" href="#pelaksana-penugasan-internal" role="tab" aria-controls="pelaksana-penugasan-internal" aria-selected="false"><b><i class="ion-ios-people"></i> Pelaksana Internal</b></a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="pelaksana-penugasan-eksternal-tab" data-toggle="pill" href="#pelaksana-penugasan-eksternal" role="tab" aria-controls="pelaksana-penugasan-eksternal" aria-selected="false"><b><i class="ion-ios-people"></i> Pelaksana Eksternal</b></a>
											</li>
										</ul>
									</div>
									<div class="card-body" style="padding: 10px;">
										<div class="tab-content" id="custom-tabs-four-tabContent">
											<div class="tab-pane fade active show" id="surat-tugas" role="tabpanel" aria-labelledby="surat-tugas-tab">
												<div class="form-group row">
													<label class="col-sm-3 col-form-label">Tahun</label>
													<div class="col-sm-2">
														<?= form_dropdown('tahun', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $detail->tahun), '', "id='tahun' class='form-control select2' style='width: 100%;'") ?>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Satuan Kerja</label>
													<div class="col-sm-4">
														<?= form_dropdown('pelaksana_id', $list_unit_kerja, set_value('pelaksana_id', isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $detail->pelaksana_id), '', "id='pelaksana_id' class='form-control select2' style='width: 100%;'") ?>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Jenis Penugasan</label>
													<div class="col-sm-4">
														<?= form_dropdown('tipe_id', $list_tipe, set_value('tipe_id', isset($default['tipe_id']) ? $default['tipe_id'] : $detail->tipe_id), '', "id='tipe_id' class='form-control select2' style='width: 100%;' required") ?>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Sub Jenis Penugasan</label>
													<div class="col-sm-6">
														<?= form_dropdown('sub_tipe_id', $list_sub_tipe, set_value('sub_tipe_id', isset($default['sub_tipe_id']) ? $default['sub_tipe_id'] : $detail->sub_tipe_id), '', "id='sub_tipe_id' class='form-control select2' style='width: 100%;' required") ?>
													</div>
													<div class="col-sm-1" style="align-self: center;">
														<img id="sub_tipe_id_loading" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Tujuan / Lokasi</label>
													<div class="col-sm-4">
														<?= form_dropdown('tujuan_provinsi_id', $list_auditee_provinsi, set_value('tujuan_provinsi_id', isset($default['tujuan_provinsi_id']) ? $default['tujuan_provinsi_id'] : $detail->tujuan_provinsi_id), '', "id='tujuan_provinsi_id' class='form-control select2' style='width: 100%;' required") ?>
													</div>
													<div class="col-sm-4">
														<?= form_dropdown('tujuan_id', $list_tujuan, set_value('tujuan_id', isset($default['tujuan_id']) ? $default['tujuan_id'] : $detail->tujuan_id), '', "id='tujuan_id' class='form-control select2' style='width: 100%;' required") ?>
													</div>
													<div class="col-sm-1" style="align-self: center;">
														<img id="tujuan_id_loading" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-3 col-form-label">Periode Yang Diaudit</label>
													<div class="col-sm-7">
														<input type="text" class="form-control" name="periode" id="periode" value="<?= $detail->periode ?>" placeholder="Periode Yang Diaudit">
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Waktu Penugasan</label>
													<div class="col-sm-3">
														<div class="input-group date" id="start_date" data-target-input="nearest">
															<input type="text" value="<?= $start_date ?>" name="start_date" class="form-control datetimepicker-input start_date" data-target="#start_date" />
															<div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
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
														<div class="input-group date" id="end_date" data-target-input="nearest">
															<input type="text" value="<?= $end_date ?>" name="end_date" class="form-control datetimepicker-input end_date" data-target="#end_date" />
															<div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
																<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
															</div>
														</div>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<div class="col-sm-12">
														<label>Menimbang</label>
														<textarea type="text" class="form-control textarea" name="menimbang" placeholder="Menimbang"><?php if ($detail) {
															echo $detail->menimbang;
														} ?></textarea>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<div class="col-sm-12">
														<label>Dasar Penugasan</label>
														<textarea type="text" class="form-control textarea" name="dasar" placeholder="Dasar Penugasan">
															<?php
															if ($detail) {
																echo $detail->dasar;
															} else {
																?>
																<ol>
																	<li>Peraturan Menteri Komunikasi dan Informatika Nomor 1 Tahun 2025 tentang Organisasi dan Tata Kerja Kementerian Komunikasi dan Digital</li>
																	<li>Rencana Kinerja Inspektorat Jenderal Kementerian Komunikasi dan Informatika Tahun <?= date('Y') ?>.</li>
																</ol>
																<?php
															}
															?>
														</textarea>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<div class="col-sm-12">
														<label>Tugas/Untuk</label>
														<textarea type="text" class="form-control textarea" name="tugas" placeholder="Tugas Pelaksanaan Penugasan"><?php if ($detail) {
															echo $detail->tugas;
														} ?></textarea>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Anggaran Ditanggung</label>
													<div class="col-sm-6">
														<?php
														$list_jenis_anggaran = array(
															'' => 'Pilih Jenis Anggaran',
															'1' => 'Anggaran Inspektorat Jenderal',
															'2' => 'Anggaran Non Inspektorat Jenderal',
															'3' => 'Tanpa Anggaran',
														);
														?>
														<?= form_dropdown('jenis_anggaran', $list_jenis_anggaran, set_value('jenis_anggaran', isset($default['jenis_anggaran']) ? $default['jenis_anggaran'] : $detail->jenis_anggaran), '', "id='jenis_anggaran' class='form-control select2' style='width: 100%;' required") ?>
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-3 col-form-label">Anggaran</label>
													<div class="col-sm-9">
														<textarea type="text" class="form-control" name="biaya" placeholder="Biaya  Penugasan"><?php if ($detail) {
															echo $detail->biaya;
														} else { ?> Biaya dibebankan kepada Anggaran DIPA Inspektorat Jenderal Kementerian Komunikasi dan Informatika TA <?= date('Y') ?> <?php } ?></textarea>
													</div>
												</div>
											</div>
											<div class="tab-pane fade" id="pelaksana-penugasan-internal" role="tabpanel" aria-labelledby="pelaksana-penugasan-internal-tab">
												<div class="form-group row">
													<div class="col-sm-12">
														<div class="alert alert-info alert-dismissible">
															<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
															<h5><i class="icon fas fa-info"></i> Info!</h5>
															Silahkan masukan data pelaksana penugasan Internal
														</div>
														<div class="table-responsive" id="form-peserta">
															<table class="table table-striped table-bordered" width="100%">
																<tr>
																	<td align="center" width="4%">#</td>
																	<td align="center">Nama</td>
																	<td align="center">Posisi</td>
																	<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add" href="#"><i class="fa fa-plus"></i></a></td>
																</tr>
																<?php
																$no = 1;
																if ($detail_auditor_internal) {
																	foreach ($detail_auditor_internal as $row) {
																		?>
																		<tr>
																			<td align="center" width="1%"><?= $no++ ?></td>
																			<td><input name="id_auditor_internal[]" id="id_auditor_internal" class="form-control" type="hidden" value="<?= $row->id ?>" /><input name="kategori[]" id="kategori" class="form-control" type="hidden" value="<?= $row->kategori ?>" /><?= str_replace(array("\r", "\n"), '', form_dropdown('auditor_id[]', $list_peserta, $row->auditor_id, '', "id='auditor-" . $row->id . "' class='form-control select2' style='width:100%;' required")) ?></td>
																			<td><?= str_replace(array("\r", "\n"), '', form_dropdown('posisi_id[]', $list_posisi, $row->posisi_id, '', "class='form-control select2' style='width:100%;' required")) ?></td>
																			<td><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
																		</tr>
																		<script type="text/javascript">
																			$(document).ready(function() {
																				$("#auditor-<?= $row->id ?>").change(function() {
																					var auditor_id = $(this).val();
																					var start_date = $(".start_date").val();
																					var end_date = $(".end_date").val();
																					var sub_tipe_id = $("#sub_tipe_id").val();
																					$.ajax({
																						type: "POST",
																						url: "<?php echo site_url('/audit/manajemen/get_double_penugasan') ?>",
																						dataType: "json",
																						data: {
																							auditor_id: auditor_id,
																							start_date: start_date,
																							end_date: end_date,
																							sub_tipe_id: sub_tipe_id
																						},
																						success: function(data) {
																							if (data.internal_id != '') {
																								modalPenugasanDouble(btoa(data.internal_id), btoa(auditor_id));
																								var lock = data.lock;
																								if (lock == 1) {
																									$("#auditor-<?= $row->id ?>").val("").change();
																									Swal.fire({
																										icon: 'error',
																										text: 'Pelaksana atas nama ' + data.pelaksana_nama + ' tidak bisa dimasukan surat tugas ini dikarenakan terdapat double penugasan pendidikan dan pelatihan.'
																									});
																								}
																							}
																						}
																					});
																				});

																				function modalPenugasanDouble(internal_id, auditor_id) {
																					$.ajax({
																						url: '<?php echo site_url(); ?>audit/manajemen/get_double_penugasan_modal/' + internal_id + '/' + auditor_id,
																						dataType: 'html',
																						beforeSend: function() {
																							$.blockUI({
																								css: {
																									border: 'none',
																									backgroundColor: '#000',
																									'-webkit-border-radius': '10px',
																									'-moz-border-radius': '10px',
																									opacity: .5,
																									color: '#fff'
																								}
																							});
																						},
																						success: function(data) {
																							setTimeout(function() {
																								$.unblockUI();
																								$('#activator').html(data);
																							}, 500);
																						}
																					});
																				}
																			});
																		</script>
																		<?php
																	}
																}
																?>
															</table>
														</div>
													</div>
												</div>
											</div>
											<div class="tab-pane fade" id="pelaksana-penugasan-eksternal" role="tabpanel" aria-labelledby="pelaksana-penugasan-eksternal-tab">
												<div class="form-group row">
													<div class="col-sm-12">
														<div class="alert alert-info alert-dismissible">
															<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
															<h5><i class="icon fas fa-info"></i> Info!</h5>
															Silahkan masukan data pelaksana penugasan Eksternal
														</div>
														<div class="table-responsive" id="form-peserta-eksternal">
															<table class="table table-striped table-bordered" width="100%">
																<tr>
																	<td align="center" width="4%">#</td>
																	<td align="center">Nama</td>
																	<td align="center">NIP</td>
																	<td align="center">Posisi</td>
																	<td align="center">Jabatan</td>
																	<td align="center">Instansi</td>
																	<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-eksternal" href="#"><i class="fa fa-plus"></i></a></td>
																</tr>
																<?php
																$no = 1;
																if ($detail_auditor_eksternal) {
																	foreach ($detail_auditor_eksternal as $row) {
																		?>
																		<tr>
																			<td align="center" width="1%"><?= $no++ ?></td>
																			<td><input name="id_auditor_eksternal[]" id="id_auditor_eksternal" class="form-control binput1" type="hidden" value="<?= $row->id ?>" /><input name="eksternal_kategori[]" id="kategori" class="form-control" type="hidden" value="<?= $row->kategori ?>" /><input name="eksternal_nama[]" id="eksternal_nama" class="form-control" placeholder="Nama" type="text" value="<?= $row->eksternal_nama ?>" required /></td>
																			<td><input name="eksternal_nip[]" id="eksternal_nip" class="form-control" placeholder="NIP" type="number" value="<?= $row->eksternal_nip ?>" /></td>
																			<td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_posisi_id[]', $list_posisi, $row->posisi_id, '', "class='form-control select2' style='width:100%;' required")) ?></td>
																			<td><input name="eksternal_jabatan[]" id="eksternal_jabatan" class="form-control" placeholder="Jabatan" type="text" value="<?= $row->eksternal_jabatan ?>" /></td>
																			<td><input name="eksternal_instansi[]" id="eksternal_instansi" class="form-control" placeholder="Instansi" type="text" value="<?= $row->eksternal_instansi ?>" /></td>
																			<td><a class="btn btn-sm btn-danger action-delete-eksternal" href="#"><i class="fa fa-times"></i></a></td>
																		</tr>
																		<?php
																	}
																}
																?>
															</table>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<hr style="border-top: 1px dashed #c1c1c1">
								<div class="form-group row">
									<div class="col-sm-6">
										<input type="hidden" class="form-control" name="internal_id" value="<?= $detail->id ?>">
										<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="fa fa-arrow-left"></i> Kembali</button>
									</div>
									<?php
									if ($detail) {
										?>
										<div class="col-sm-6">
											<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-edit"></i> Ubah</button>
										</div>
										<?php
									} else {
										?>
										<div class="col-sm-6">
											<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
										</div>
										<?php
									}
									?>

								</div>
							</div>
						</div>
					</div>
					<?php echo form_close() ?>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	function defaultTugas() {
		var sub_tipe = $("#sub_tipe_id option:selected").text(),
		periode = $("#periode").val(),
		satker = $("#auditee_id option:selected").text(),
		default_value = "";
		default_value = sub_tipe + ' ' + periode + ' pada ' + satker + ' Kementerian Komunikasi dan Informatika';
		$("#tugas").val(default_value);
	}

	$(document).ready(function() {
		$("#binput1").select2();
		$("#binput2").select2();
		$('.select2').select2();
		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function(editor) {
				editor.on('change', function() {
					editor.save();
				});
			}
		});
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});
		// $('.textarea').summernote()

		$("#sub_tipe_id").on('change', function() {
			defaultTugas();
		});

		$("#auditee_id").on('change', function() {
			var auditee_id = $(this).val();
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/audit/manajemen/getlast_satker') ?>",
				dataType: "json",
				data: {
					auditee_id: auditee_id
				},
				beforeSend: function() {
					$("#auditee_id_loading").show();
				},
				success: function(data) {
					console.log(data);
					if (data.nama_satker != null) {
						default_value = 'Perencanaan Terakhir untuk Satker ' + data.nama_satker + ' tanggal ' + data.tanggal;
						$("#ket_satker").text(default_value);
					} else {
						$("#ket_satker").text('');
					}
				},
				complete: function() {
					$("#auditee_id_loading").hide();
				}
			});
			defaultTugas();
		});

		$("#periode").on('change', function() {
			defaultTugas();
		});

		$('#tipe_id').on('change', function() {
			var tipe_id = $(this).val();
			var html = '<option value="0">Pilih Sub Jenis Penugasan</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/audit/manajemen/get_sub_tipe') ?>",
				dataType: "json",
				data: {
					tipe_id: tipe_id
				},
				beforeSend: function() {
					$("#sub_tipe_id_loading").show();
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$('#sub_tipe_id').html(html);
				},
				complete: function() {
					$("#sub_tipe_id_loading").hide();
				}
			});
		});

		$('#auditee_provinsi_id').on('change', function() {
			var auditee_provinsi_id = $(this).val();
			var html = '<option value="0">Pilih Satuan Kerja</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/audit/manajemen/get_auditee') ?>",
				dataType: "json",
				data: {
					auditee_provinsi_id: auditee_provinsi_id
				},
				beforeSend: function() {
					$("#auditee_id_loading").show();
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$('#auditee_id').html(html);
				},
				complete: function() {
					$("#auditee_id_loading").hide();
				}
			});
		});

		$('#tujuan_provinsi_id').on('change', function() {
			var tujuan_provinsi_id = $(this).val();
			var html = '<option value="0">Pilih Tujuan / Lokasi</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/audit/manajemen/get_tujuan') ?>",
				dataType: "json",
				data: {
					tujuan_provinsi_id: tujuan_provinsi_id
				},
				beforeSend: function() {
					$("#tujuan_id_loading").show();
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.kode_tujuan + '</option>';
					});
					$('#tujuan_id').html(html);
				},
				complete: function() {
					$("#tujuan_id_loading").hide();
				}
			});
		});

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-peserta table').append("<tr><td class='countrow'>#</td><td><input name='id_auditor_internal[]' id='id_auditor_internal' class='form-control' type='hidden' value=''/><input name='kategori[]' id='kategori' class='form-control' type='hidden' value='INTERNAL'/><?= str_replace(array("\r", "\n"), '', form_dropdown('auditor_id[]', $list_peserta, '', '', "class='form-control binput1' style='width:100%;' required")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('posisi_id[]', $list_posisi, '', '', "class='form-control binput2' style='width:100%;' required")) ?></td><td><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-peserta table tr:last').find('.binput1').attr('id', 'binput1-' + bcount);
			$('#form-peserta table tr:last').find('.binput2').attr('id', 'binput2-' + bcount);
			$("#binput1-" + bcount).select2();
			$("#binput2-" + bcount).select2();
			$("#binput1-" + bcount).change(function() {
				var auditor_id = $(this).val();
				var start_date = $(".start_date").val();
				var end_date = $(".end_date").val();
				var sub_tipe_id = $("#sub_tipe_id").val();
				$.ajax({
					type: "POST",
					url: "<?php echo site_url('/audit/manajemen/get_double_penugasan') ?>",
					dataType: "json",
					data: {
						auditor_id: auditor_id,
						start_date: start_date,
						end_date: end_date,
						sub_tipe_id: sub_tipe_id
					},
					success: function(data) {
						if (data.internal_id != '') {
							modalPenugasanDouble(btoa(data.internal_id), btoa(auditor_id));
							var lock = data.lock;
							if (lock == 1) {
								$("#binput1-" + bcount).val("").change();
								Swal.fire({
									icon: 'error',
									text: 'Pelaksana atas nama ' + data.pelaksana_nama + ' tidak bisa dimasukan surat tugas ini dikarenakan terdapat double penugasan pendidikan dan pelatihan.'
								});
							}
						}
					}
				});
			});
			nomorCounter();
		});
		$('.action-add-eksternal').bind('click', function(e) {
			e.preventDefault();
			var bcount_eksternal = Math.floor(Math.random() * 500) + 1;
			$('#form-peserta-eksternal table').append("<tr><td class='countrow-eksternal'>#</td><td><input name='id_auditor_eksternal[]' id='id_auditor_eksternal' class='form-control' type='hidden' value=''/><input name='eksternal_kategori[]' id='eksternal_kategori' class='form-control' type='hidden' value='EKSTERNAL'/><input name='eksternal_nama[]' id='eksternal_nama' class='form-control binput1' placeholder='Nama' type='text' value='' required/></td><td><input name='eksternal_nip[]' id='eksternal_nip' class='form-control' placeholder='NIP' type='number' value=''/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_posisi_id[]', $list_posisi, '', '', "class='form-control binput2' style='width:100%;' required")) ?></td><td><input name='eksternal_jabatan[]' id='eksternal_jabatan' class='form-control' placeholder='Jabatan' type='text' value=''/></td><td><input name='eksternal_instansi[]' id='eksternal_instansi' class='form-control' placeholder='Instansi' type='text' value=''/></td><td><a class='btn btn-sm btn-danger action-delete-eksternal' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-peserta-eksternal table tr:last').find('.binput2').attr('id', 'binput2-' + bcount_eksternal);
			$("#binput2-" + bcount_eksternal).select2();
			nomorCounter_eksternal();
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
		$("#form-peserta-eksternal").delegate("a.action-delete-eksternal", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-peserta-eksternal table tr').length > 1) {
				if (trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if (setuju == true) {
						trdel.closest("tr").remove();
						nomorCounter_eksternal();
					}
				} else {
					trdel.closest("tr").remove();
					nomorCounter_eksternal();
				}
			}
		});

		function nomorCounter() {
			$('#form-peserta table tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-peserta table tr');
				$(this).html(rowIndex);
			});
		}

		function nomorCounter_eksternal() {
			$('#form-peserta-eksternal table tr td.countrow-eksternal').each(function(index) {
				var rowIndex = $(this).parent().index('#form-peserta-eksternal table tr');
				$(this).html(rowIndex);
			});
		}
		nomorCounter();
		nomorCounter_eksternal();

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url(); ?>audit/manajemen/pelaksanaan");
		});

		function modalPenugasanDouble(internal_id, auditor_id) {
			$.ajax({
				url: '<?php echo site_url(); ?>audit/manajemen/get_double_penugasan_modal/' + internal_id + '/' + auditor_id,
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		}
	});
</script>