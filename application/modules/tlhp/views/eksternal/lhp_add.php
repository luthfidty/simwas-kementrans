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

$list_penerbit = array(
	'' => 'Pilih Instansi Penerbit', 
	'BPK'	   => 'BPK - Badan Pemeriksa Keuangan', 
	'BPKP' 	   => 'BPKP - Badan Pengawasan Keuangan dan Pembangunan', 
	'KEMENKEU' => 'KEMENKEU - Kementerian Keuangan', 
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
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> No LHP</label>
							<div class="col-sm-3">
								<input type="text" class="form-control" name="nomor" id="nomor" value="<?=$detail->nomor?>" placeholder="Nomor LHP">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Judul LHP</label>
							<div class="col-sm-8">
								<input type="text" class="form-control" name="judul" id="judul" value="<?=$detail->judul?>" placeholder="Judul LHP">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Instansi Penerbit LHP</label>
							<div class="col-sm-4">
								<?=form_dropdown('instansi_penerbit',$list_penerbit,set_value('instansi_penerbit',isset($default['instansi_penerbit']) ? $default['instansi_penerbit'] : $detail->instansi_penerbit),'', "id='instansi_penerbit' class='form-control select2' style='width: 100%;' required")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Jenis Pemeriksaan</label>
							<div class="col-sm-3">
								<?=form_dropdown('jenis_pemeriksa_id',$list_jenis_pemeriksa,set_value('jenis_pemeriksa_id',isset($default['jenis_pemeriksa_id']) ? $default['jenis_pemeriksa_id'] : $detail->jenis_pemeriksaan_id),'', "id='jenis_pemeriksa_id' onchange='GetSelectedTextValue(this)' class='form-control select2' style='width: 100%;' required")?>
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
								<input type="text" class="form-control" name="jenis_pemeriksa_nama" id="jenis_pemeriksa_nama" value="<?=$detail->jenis_pemeriksaan_nama?>" placeholder="Jenis Pemeriksa" <?=$readonly?>>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tanggal LHP</label>
							<div class="col-sm-3">
								<div class="input-group date" id="tanggal_lhp" data-target-input="nearest">
									<input type="text" value="<?=$tanggal_lhp?>" name="tanggal_lhp" class="form-control datetimepicker-input" data-target="#tanggal_lhp" />
									<div class="input-group-append" data-target="#tanggal_lhp" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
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
							<div class="col-sm-2">
								<?=form_dropdown('tahun_audit',$list_tahun,set_value('tahun_audit',isset($default['tahun_audit']) ? $default['tahun_audit'] : $tahun_audit),'', "id='tahun_audit' class='form-control select2' style='width: 100%;' required")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tanggal Audit</label>
							<div class="col-sm-3">
								<div class="input-group date" id="tanggal_mulai" data-target-input="nearest">
									<input type="text" value="<?=$tanggal_mulai?>" name="tanggal_mulai" class="form-control datetimepicker-input" data-target="#tanggal_mulai" />
									<div class="input-group-append" data-target="#tanggal_mulai" data-toggle="datetimepicker">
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
								<div class="input-group date" id="tanggal_selesai" data-target-input="nearest">
									<input type="text" value="<?=$tanggal_selesai?>" name="tanggal_selesai" class="form-control datetimepicker-input" data-target="#tanggal_selesai" />
									<div class="input-group-append" data-target="#tanggal_selesai" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>

						<!-- Input Unit Kerja, Provinsi, Kabupaten -->
						<hr style="border-top: 1px dashed #c1c1c1">

						<?php 
						// Menangkap data lama dari database saat mode Edit
						$val_unit = isset($detail->unit_kerja) ? strtolower($detail->unit_kerja) : ''; 
						?>
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Unit Kerja</label>
							<div class="col-sm-4">
								<select id="jenis_unit" name="unit_kerja" class="form-control select2" style="width:100%">
									<option value="">Pilih Unit</option>
									<option value="pusat" <?= ($val_unit == 'pusat') ? 'selected' : '' ?>>Pusat</option>
									<option value="daerah" <?= ($val_unit == 'daerah') ? 'selected' : '' ?>>Daerah</option>
								</select>
							</div>
						</div>

						<div id="wrap_provinsi" class="form-group row d-none">
							<label class="col-sm-3 col-form-label">Provinsi</label>
							<div class="col-sm-6">
								<select id="provinsi" name="provinsi_id" class="form-control select2" style="width:100%">
									<option value="">Pilih Provinsi</option>
								</select>
							</div>
						</div>

						<div id="wrap_kabupaten" class="form-group row d-none">
							<label class="col-sm-3 col-form-label">Kabupaten</label>
							<div class="col-sm-6">
								<select id="kabupaten" name="kabupaten_id" class="form-control select2" style="width:100%">
									<option value="">Pilih Kabupaten</option>
								</select>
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
												<a class="nav-link" id="file-lhp-tab" data-toggle="pill" href="#file-lhp" role="tab" aria-controls="file-lhp" aria-selected="false" style="font-weight: 800;">File LHP</a>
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
												<?php
												if ($detail->lampiran_pelaksana == 0 || $detail->lampiran_pelaksana == '') 
												{
													?>
													<div class="form-group row">
														<label class="col-sm-3 col-form-label">Lampiran Pelaksana Penugasan</label>
														<div class="col-sm-9">
															<div class="input-group">
																<div class="custom-file">
																	<input type="file" name="lampiran_pelaksana[]" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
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
														<label class="col-sm-3 col-form-label">Lampiran Pelaksana Penugasan</label>
														<div class="col-sm-9" style="align-self: center;">
															<i class="fa fa-file-alt" style="color: #dc3545;"></i> &nbsp;<a href="<?=base_url().'uploads/lampiran/tlhp/'.$detail->lampiran_pelaksana?>" target="_blank"><?=$detail->lampiran_pelaksana?></a>
														</div>
													</div>
													<hr style="border-top: 1px dashed #c1c1c1">
													<div class="form-group row">
														<label class="col-sm-3 col-form-label">&nbsp;</label>
														<div class="col-sm-2">
															<input id="ubah_lampiran_penugasan" type="checkbox" value="1" name="ubah_lampiran_penugasan" /> Ubah Lampiran
														</div>
														<div class="col-sm-7" id="lampiran-penugasan-space" style="display: none;">
															<div class="input-group">
																<div class="custom-file">
																	<input type="file" name="lampiran_pelaksana[]" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
																	<label class="custom-file-label" for="exampleInputFile">Choose file</label>
																</div>
															</div>
														</div>
													</div>
													<?php
												}
												?>
											</div>
											<div class="tab-pane fade" id="file-lhp" role="tabpanel" aria-labelledby="file-lhp-tab">
												<div class="form-group row">
													<label class="col-sm-3 col-form-label">Lampiran LHP</label>
													<div class="col-sm-9">
														<?php
														if ($detail_lhp) {
															foreach ($detail_lhp as $row_lhp) {
																?>
																<i class="fa fa-file-alt" style="color: #dc3545;"></i> &nbsp;<a href="<?=base_url().'uploads/lampiran/tlhp/'.$row_lhp->file_pendukung?>" target="_blank"><?=$row_lhp->file_pendukung?></a> <a onclick="return confirm('Anda yakin mau menghapus lampiran LHP ini?')" href="<?php echo site_url(); ?>tlhp/eksternal/lhp_lampiran_delete/<?= base64_encode($detail->id) ?>/<?= base64_encode($row_lhp->id) ?>" class="btn bg-gradient-default btn-sm" title="Hapus Lampiran"><i class="fa fa-trash fcred"></i></a>
																<hr class="hr-dash my-1">
																<?php
															}
														}
														?>
														<div class="input-group">
															<div class="custom-file">
																<input type="file" name="lampiran_lhp[]" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*" multiple>
																<label class="custom-file-label" for="exampleInputFile">Choose file</label>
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
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-info" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil-alt"></i> Ubah</button>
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
			$('#jenis_pemeriksa_nama').attr('readonly', false);
			$('#jenis_pemeriksa_nama').focus();
			<?php
			if (trim($detail->jenis_pemeriksaan_nama) != '' && $detail->jenis_pemeriksaan_id == 4) 
			{
				?>
				$('#jenis_pemeriksa_nama').val('<?=$detail->jenis_pemeriksaan_nama?>');
				<?php
			}
			else
			{
				?>
				$('#jenis_pemeriksa_nama').val('');
				<?php
			}
			?>
		}
		else
		{
			$('#jenis_pemeriksa_nama').attr('readonly', true);
			$('#jenis_pemeriksa_nama').val(selectedText);
		}
	}

	$(document).ready(function () {
		bsCustomFileInput.init();

		$('.select2').select2();	

		$('#tanggal_lhp').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_mulai').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_selesai').datetimepicker({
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
			window.location.replace("<?php echo site_url();?>tlhp/eksternal/lhp");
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

		// Logic Dropdown Unit Kerja
		$('#jenis_unit').on('change', function () {
			let val = $(this).val();
			if (val === 'daerah') {
				$('#wrap_provinsi').removeClass('d-none');
				$('#wrap_kabupaten').removeClass('d-none');
			} else {
				$('#wrap_provinsi').addClass('d-none');
				$('#wrap_kabupaten').addClass('d-none');
				// Reset nilai jika pindah ke pusat
				$('#provinsi').val('').trigger('change');
				$('#kabupaten').html('<option value="">Pilih Kabupaten</option>');
			}
		});

		// SESUDAH
		// 1. Simpan "ingatan" data lama dari database ke dalam variabel JavaScript
		var edit_provinsi_id = "<?= isset($detail->provinsi_id) ? $detail->provinsi_id : '' ?>";
		var edit_kabupaten_id = "<?= isset($detail->kabupaten_id) ? $detail->kabupaten_id : '' ?>";
		var isInitialLoad = true; // Penanda agar trigger otomatis hanya jalan sekali saat loading

		function loadProvinsi() {
			$.ajax({
				url: "<?= site_url('tlhp/eksternal/get_provinsi') ?>",
				type: "GET",
				dataType: "json",
				success: function(res) {
					let html = '<option value="">Pilih Provinsi</option>';
					$.each(res, function(i, v) {
						// 2. Cek apakah ID dari server cocok dengan ID yang diedit
						let isSelected = (v.id == edit_provinsi_id) ? 'selected' : '';
						// 3. Pasang 'selected' secara dinamis
						html += `<option value="${v.id}" ${isSelected}>${v.nama}</option>`;
					});
					
					// 4. Setelah Provinsi terpilih, paksa trigger change agar Kabupaten ikut me-load
					$('#provinsi').html(html).trigger('change');
				}
			});
		}

		// Load Kabupaten ketika Provinsi berubah
		$('#provinsi').on('change', function () {
			let id = $(this).val();
			if(id !== "") {
				$.ajax({
					url: "<?= site_url('tlhp/eksternal/get_kabupaten') ?>",
					type: "POST",
					data: { id_provinsi: id },
					dataType: "json",
					success: function(res) {
						let html = '<option value="">Pilih Kabupaten</option>';
						$.each(res, function(i, v) {
							html += `<option value="${v.id}">${v.nama}</option>`;
						});
						$('#kabupaten').html(html);
					}
				});
			} else {
				$('#kabupaten').html('<option value="">Pilih Kabupaten</option>');
			}
		});

		// Inisialisasi awal
		loadProvinsi();
	});
</script>