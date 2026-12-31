<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<style type="text/css">
	.note-editor.note-frame .note-editing-area,
	.note-editor.note-airframe .note-editing-area {
		overflow: hidden;
		min-height: 200px;
	}

	.note-editor.note-frame .note-editing-area .note-editable,
	.note-editor.note-airframe .note-editing-area .note-editable {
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

	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #dc3545;
		border: 1px solid #9e0413;
		border-radius: 4px;
		cursor: default;
		float: left;
		margin-right: 5px;
		margin-top: 5px;
		padding: 0 5px;
	}

	.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
		color: #ffc822;
		cursor: pointer;
		display: inline-block;
		font-weight: bold;
		margin-right: 2px;
	}

	.dnone {
		display: none;
	}
</style>
<?php
$list_status_tgr = array(
	'0' => 'Pilih Status',
	'1' => 'TGR',
	'2' => 'Non TGR',
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-bookmark"></i> Detail LHP Eksternal</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm">
									<tr>
										<th width="15%">Nomor</th>
										<td width="1%">:</td>
										<td><?= $header->nomor ?></td>
									</tr>
									<tr>
										<th width="15%">Tahun</th>
										<td width="1%">:</td>
										<td><?= $header->tahun_audit ?></td>
									</tr>
									<tr>
										<th width="15%">Judul</th>
										<td width="1%">:</td>
										<td><?= $header->judul ?></td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?= $toolbar_title ?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> No Temuan</label>
							<div class="col-sm-2">
								<input type="number" class="form-control" name="nomor" id="nomor" value="<?= $detail->nomor ?>" placeholder="Nomor Temuan">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> No Temuan LHP</label>
							<div class="col-sm-3">
								<input type="text" class="form-control" name="nomor_laporan" id="nomor_laporan" value="<?= $detail->nomor_laporan ?>" placeholder="Nomor Temuan LHP">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Judul Temuan</label>
							<div class="col-sm-9">
								<textarea type="text" rows="3" class="form-control" name="judul" placeholder="Judul Temuan" required><?= $detail->judul ?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Jenis Kelompok Temuan <img id="kode_kelompok_sub_jenis_loading" class="dnone" src="<?php echo base_url(); ?>loading.gif"></label>
							<div class="col-sm-9">
								<?= form_dropdown('kode_kelompok_sub_jenis', $list_kelompok_sub_jenis, set_value('kode_kelompok_sub_jenis', isset($default['kode_kelompok_sub_jenis']) ? $default['kode_kelompok_sub_jenis'] : $detail->kode_kelompok_sub_jenis), '', "id='kode_kelompok_sub_jenis' class='form-control select2' style='width: 100%;'") ?>
							</div>
						</div>


						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Kelompok Temuan</label>
							<div class="col-sm-9">
								<?= form_dropdown('kode_kelompok', $list_kelompok, set_value('kode_kelompok', isset($default['kode_kelompok']) ? $default['kode_kelompok'] : $detail->kode_kelompok), '', "id='kode_kelompok' class='form-control select2' style='width: 100%;'") ?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Sub Kelompok Temuan <img id="kode_kelompok_sub_loading" class="dnone" src="<?php echo base_url(); ?>loading.gif"></label>
							<div class="col-sm-9">
								<?= form_dropdown('kode_kelompok_sub', $list_kelompok_sub, set_value('kode_kelompok_sub', isset($default['kode_kelompok_sub']) ? $default['kode_kelompok_sub'] : $detail->kode_kelompok_sub), '', "id='kode_kelompok_sub' class='form-control select2' style='width: 100%;'") ?>
							</div>
						</div>
						
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Unit Kerja</label>
							<div class="col-sm-4">
								<select name="jenis_unit" id="jenis_unit" class="form-control select2" style="width: 100%;">
									<option value="">Pilih Unit</option>
									<option value="pusat" <?= (isset($detail->jenis_unit) && $detail->jenis_unit == 'pusat') ? 'selected' : '' ?>>Pusat</option>
									<option value="daerah" <?= (isset($detail->jenis_unit) && $detail->jenis_unit == 'daerah') ? 'selected' : '' ?>>Daerah</option>
								</select>
							</div>
						</div>

						<div id="wrap_provinsi" class="form-group row <?= (isset($detail->jenis_unit) && $detail->jenis_unit == 'daerah') ? '' : 'dnone' ?>">
							<label class="col-sm-3 col-form-label">Provinsi</label>
							<div class="col-sm-6">
								<select id="provinsi" name="provinsi_id[]" class="form-control select2" multiple="multiple" data-placeholder="Pilih Provinsi" style="width:100%">
								</select>
							</div>
						</div>

						<div id="wrap_kabupaten" class="form-group row <?= (isset($detail->jenis_unit) && $detail->jenis_unit == 'daerah') ? '' : 'dnone' ?>">
							<label class="col-sm-3 col-form-label">Kabupaten</label>
							<div class="col-sm-6">
								<select id="kabupaten" name="kabupaten_id[]" class="form-control select2" multiple="multiple" data-placeholder="Pilih Kabupaten" style="width:100%">
								</select>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<label class="col-sm-3 col-form-label">Kategori</label>
								<div class="col-sm-4">
									<?php
									// Daftar pilihan Kategori (Silakan tambah/ubah daftar di bawah ini sesuai kebutuhan)
									$opsi_kategori = array(
										'Belanja',
										'Aset',
										'SPI',
										'Kepatuhan'
									);

									// Jika di database sudah ada kategori tersimpan yang belum ada di daftar atas, tetap tampilkan agar tidak hilang saat diedit
									if (!empty($detail->tipe) && !in_array($detail->tipe, $opsi_kategori)) {
										$opsi_kategori[] = $detail->tipe;
									}
									?>
									<select id="tipe" name="tipe" class="form-control select2" style="width:100%">
										<option value="">Pilih Kategori</option>
										<?php foreach ($opsi_kategori as $kat) : ?>
											<option value="<?= $kat ?>" <?= (isset($detail->tipe) && $detail->tipe == $kat) ? 'selected' : '' ?>><?= $kat ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>



						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Satuan Kerja Eselon I</label>
								<div class="col-sm-9">
									<div class="row pt-2">
										<?php
										// 1. Pastikan $selected_eselon selalu berbentuk Array
										$selected_eselon = (isset($eselon) && is_array($eselon)) ? array_filter($eselon) : array();

										// 2. Fallback otomatis saat Mode Edit: jika dari Controller $eselon kosong, ambil langsung dari database
										if (empty($selected_eselon) && !empty($detail->id)) {
											// Cek untuk form Temuan (z_audit_eksternal_satker)
											$q_satker_temuan = $this->db->select('a.satker_id, b.esselon_id')
												->from('z_audit_eksternal_satker a')
												->join('z_manajemen_auditee b', 'a.satker_id = b.id', 'LEFT')
												->where('a.temuan_id', $detail->id)
												->where('a.deleted', 0)
												->get()->result();

											foreach ($q_satker_temuan as $r_st) {
												$selected_eselon[] = !empty($r_st->esselon_id) ? $r_st->esselon_id : $r_st->satker_id;
											}
											$selected_eselon = array_unique(array_filter($selected_eselon));
										}

										if (!empty($list_eselon)):
											foreach ($list_eselon as $id_eselon => $kode_eselon):
												// 3. Lewati opsi default seperti '' (Pilih Satuan Kerja) atau 'ALL' (Pilih Semua) agar tidak ikut jadi checkbox
												if ($id_eselon === '' || $id_eselon === 'ALL' || $id_eselon === 0 || $id_eselon === '0') {
													continue;
												}

												// 4. Ubah tampilan SEKJEN menjadi SETJEN secara otomatis
												$label_eselon = str_replace('SEKJEN', 'SETJEN', $kode_eselon);

												// 5. Cek apakah ID eselon ini ada di dalam daftar yang sudah tersimpan
												$checked = in_array($id_eselon, $selected_eselon) ? 'checked' : '';
										?>
											<div class="col-sm-4 mb-3">
												<div class="custom-control custom-checkbox">
													<input class="custom-control-input custom-control-input-danger" 
														type="checkbox" 
														name="eselon[]" 
														id="eselon_<?= $id_eselon ?>" 
														value="<?= $id_eselon ?>" 
														<?= $checked ?>>
													<label class="custom-control-label" for="eselon_<?= $id_eselon ?>" style="font-weight: 500; cursor: pointer; user-select: none;">
														<?= $label_eselon ?>
													</label>
												</div>
											</div>
										<?php 
											endforeach; 
										else:
										?>
											<div class="col-sm-12 text-muted"><em>Tidak ada data Satuan Kerja.</em></div>
										<?php endif; ?>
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
												<a class="nav-link active" id="kondisi-tab" data-toggle="pill" href="#kondisi" role="tab" aria-controls="kondisi" aria-selected="true" style="font-weight: 800;">Kondisi</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="kriteria-tab" data-toggle="pill" href="#kriteria" role="tab" aria-controls="kriteria" aria-selected="false" style="font-weight: 800;">Kriteria</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="sebab-tab" data-toggle="pill" href="#sebab" role="tab" aria-controls="sebab" aria-selected="false" style="font-weight: 800;">Sebab</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="akibat-tab" data-toggle="pill" href="#akibat" role="tab" aria-controls="akibat" aria-selected="false" style="font-weight: 800;">Akibat</a>
											</li>
										</ul>
									</div>
									<div class="card-body">
										<div class="tab-content" id="textAreaContent">
											<div class="tab-pane fade show active" id="kondisi" role="tabpanel" aria-labelledby="kondisi-tab">
												<textarea type="text" class="form-control textarea" name="kondisi" placeholder="Kondisi">
													<?= $detail->kondisi ?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="kriteria" role="tabpanel" aria-labelledby="kriteria-tab">
												<textarea type="text" class="form-control textarea" name="kriteria" placeholder="Kriteria">
													<?= $detail->kriteria ?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="sebab" role="tabpanel" aria-labelledby="sebab-tab">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Kode Penyebab</label>
                                                    <div class="col-sm-9">
                                                        <?= form_dropdown('kode_penyebab', $list_penyebab, set_value('kode_penyebab', isset($detail->kode_penyebab) ? $detail->kode_penyebab : ''), '', "id='kode_penyebab' class='form-control select2' style='width: 100%;'") ?>
                                                    </div>
                                                </div>
                                                <textarea type="text" class="form-control textarea" name="sebab" placeholder="Sebab">
                                                   <?= $detail->sebab ?>
                                                </textarea>
                                            </div>
											<div class="tab-pane fade" id="akibat" role="tabpanel" aria-labelledby="akibat-tab">
												<textarea type="text" class="form-control textarea" name="akibat" placeholder="Akibat">
													<?= $detail->akibat ?>
												</textarea>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Total Nilai Temuan</label>
							<div class="col-sm-3">
								<input type="number" step="0.01" class="form-control" name="nilai" id="nilai" value="<?= $detail->nilai * 1 ?>" placeholder="Nilai Temuan">
							</div>
						</div>
						<!-- <hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Status TGR</label>
							<div class="col-sm-3">
								<?= form_dropdown('status_tgr', $list_status_tgr, set_value('status_tgr', isset($default['status_tgr']) ? $default['status_tgr'] : $detail->status_tgr), '', "id='status_tgr' class='form-control select2' onchange='GetTgrTextValue(this)' style='width: 100%;'") ?>

							</div>
						</div> -->
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Nilai TGR</label>
							<div class="col-sm-3">
									<input type="number" step="0.01" class="form-control" name="nilai_tgr" id="nilai_tgr" value="<?= $detail->nilai_tgr * 1 ?>" placeholder="Nilai TGR">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Nilai Non TGR / Setor / Pengembalian</label>
							<div class="col-sm-3">
								<input type="number" step="0.01" class="form-control" name="nilai_nontgr" id="nilai_nontgr" value="<?= $detail->nilai_nontgr * 1 ?>" placeholder="Nilai Non TGR / Setor / Pengembalian">
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" name="id" value="<?= $detail->id ?>">
								<input type="hidden" class="form-control" name="eksternal_id" value="<?= $eksternal_id ?>">
								<?php
								if ($detail->id) {
								?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil-alt"></i> Ubah</button>
								<?php
								} else {
								?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
								<?php
								}
								?>
							</div>
						</div>
					</div>
					<?php echo form_close() ?>
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	function GetTgrTextValue(value) {
		var selectedText = value.options[value.selectedIndex].innerHTML;
		var selectedValue = value.value;
		if (selectedValue == 1) {
			$("#nilai_tgr").prop('disabled', false);
		} else {
			$("#nilai_tgr").prop('disabled', true);
		}
	}

	$(document).ready(function() {
		bsCustomFileInput.init();

		$('.select2').select2();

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
		// $('.textarea').summernote();

		$('input[type="text"]').setMask();

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.href = "<?php echo site_url(); ?>tlhp/eksternal/temuan/<?= base64_encode($eksternal_id) ?>";
		});

		$('#kode_kelompok').on('change', function() {
			var kode_kelompok = $(this).val();
			var html = '<option value="0">Pilih Sub Kelompok Temuan</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/tlhp/eksternal/get_sub_kelompok_temuan') ?>",
				dataType: "json",
				data: {
					kode_kelompok: kode_kelompok
				},
				beforeSend: function() {
					$("#kode_kelompok_sub_loading").show();
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.kode + '">' + value.kode + ' - ' + value.nama + '</option>';
					});
					$('#kode_kelompok_sub').html(html);
				},
				complete: function() {
					$("#kode_kelompok_sub_loading").hide();
				}
			});
		});

		// $('#kode_kelompok_sub').on('change', function() {
		// 	var kode_kelompok = $('#kode_kelompok').val();
		// 	var kode_kelompok_sub = $(this).val();
		// 	var html = '<option value="0">Pilih Jenis Kelompok Temuan</option>';
		// 	$.ajax({
		// 		type: "POST",
		// 		url: 
		// 		dataType: "json",
		// 		data: {
		// 			kode_kelompok: kode_kelompok,
		// 			kode_kelompok_sub: kode_kelompok_sub
		// 		},
		// 		beforeSend: function() {
		// 			$("#kode_kelompok_sub_jenis_loading").show();
		// 		},
		// 		success: function(json) {
		// 			$.each(json, function(i, value) {
		// 				html += '<option value="' + value.kode + '">' + value.kode + ' - ' + value.nama + '</option>';
		// 			});
		// 			$('#kode_kelompok_sub_jenis').html(html);
		// 		},
		// 		complete: function() {
		// 			$("#kode_kelompok_sub_jenis_loading").hide();
		// 		}
		// 	});
		// });
		var savedProvinsi  = "<?= isset($detail->provinsi_id) ? $detail->provinsi_id : '' ?>";
        var savedKabupaten = "<?= isset($detail->kabupaten_id) ? $detail->kabupaten_id : '' ?>";

        var selectedProvArray = savedProvinsi ? savedProvinsi.split(',').map(function(s) { return s.trim(); }).filter(Boolean) : [];
        var selectedKabArray  = savedKabupaten ? savedKabupaten.split(',').map(function(s) { return s.trim(); }).filter(Boolean) : [];

        $('#jenis_unit').on('change', function () {
            let val = $(this).val();
            if (val === 'daerah') {
                $('#wrap_provinsi').removeClass('dnone');
                $('#wrap_kabupaten').removeClass('dnone');
            } else {
                $('#wrap_provinsi').addClass('dnone');
                $('#wrap_kabupaten').addClass('dnone');
                $('#provinsi').val(null).trigger('change.select2');
                $('#kabupaten').html('').trigger('change.select2');
            }
        });

        function loadProvinsi() {
            $.ajax({
                url: "<?= site_url('tlhp/eksternal/get_provinsi') ?>",
                type: "GET",
                dataType: "json",
                success: function(res) {
                    let html = '';
                    $.each(res, function(i, v) {
                        let sel = selectedProvArray.includes(String(v.id)) ? 'selected' : '';
                        html += `<option value="${v.id}" ${sel}>${v.nama}</option>`;
                    });
                    $('#provinsi').html(html).trigger('change.select2');

                    if (selectedProvArray.length > 0) {
                        loadKabupaten(selectedProvArray, selectedKabArray);
                    }
                }
            });
        }

        function loadKabupaten(provIds, currentSelectedKab) {
            if (provIds && provIds.length > 0) {
                $.ajax({
                    url: "<?= site_url('tlhp/eksternal/get_kabupaten') ?>",
                    type: "POST",
                    data: { id_provinsi: provIds },
                    dataType: "json",
                    success: function(res) {
                        let html = '';
                        $.each(res, function(i, v) {
                            let sel = (currentSelectedKab && currentSelectedKab.includes(String(v.id))) ? 'selected' : '';
                            let labelKab = v.nama_provinsi ? `${v.nama} (${v.nama_provinsi})` : v.nama;
                            html += `<option value="${v.id}" ${sel}>${labelKab}</option>`;
                        });
                        $('#kabupaten').html(html).trigger('change.select2');
                    }
                });
            } else {
                $('#kabupaten').html('').trigger('change.select2');
            }
        }

        $('#provinsi').on('change', function () {
            let provIds = $(this).val() || [];
            let currentKabIds = $('#kabupaten').val() || selectedKabArray;
            loadKabupaten(provIds, currentKabIds);
        });

        loadProvinsi();
	});
</script>