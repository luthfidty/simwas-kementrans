<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>

<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?= $toolbar_title ?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-temuan"'); ?>
			<div class="modal-body p-0">

				<div class="card shadow-none card-primary card-outline card-outline-tabs mb-0">
					<div class="card-header p-0 border-bottom-0">
						<ul class="nav nav-tabs" id="temuan-tabs-tab" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" id="temuan-tabs-detail-tab" data-toggle="pill" href="#temuan-tabs-detail" role="tab" aria-controls="temuan-tabs-detail" aria-selected="true">Temuan Pemeriksaan</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="temuan-tabs-kksa-tab" data-toggle="pill" href="#temuan-tabs-kksa" role="tab" aria-controls="temuan-tabs-kksa" aria-selected="false">Kondisi / Kriteria / Sebab / Akibat</a>
							</li>
						</ul>
					</div>
					<div class="card-body">
						<div class="tab-content" id="temuan-tabs-tabContent">
							<div class="tab-pane fade show active" id="temuan-tabs-detail" role="tabpanel" aria-labelledby="temuan-tabs-detail-tab">
								<div class="form-group row">
									<div class="col-sm-2">
										<div class="row">
											<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Nomor Temuan</label>
											<div class="col-sm-12">
												<input type="text" class="form-control form-control-sm" name="nomor" value="<?= $detail->nomor ?>" placeholder="Masukan nomor temuan">
											</div>
										</div>
									</div>
									<div class="col-sm-10">
										<div class="row">
											<div class="col-sm-12">
												<div class="row">
													<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Judul Temuan</label>
													<div class="col-sm-12">
														<textarea type="text" rows="3" class="form-control form-control-sm textarea" name="judul" placeholder="Isian judul temuan" required><?= $detail->judul ?></textarea>
													</div>
												</div>
											</div>
											<div class="col-sm-12">
												<div class="row">
													<label class="col-sm-12 col-form-label">Kelompok Temuan</label>
													<div class="col-sm-12">
														<?= form_dropdown('kode_kelompok', $list_kelompok, set_value('kode_kelompok', isset($default['kode_kelompok']) ? $default['kode_kelompok'] : $detail->kode_kelompok), '', "id='kode_kelompok' class='form-control form-control-sm select2' style='width: 100%;'") ?>
													</div>
												</div>
											</div>
											<div class="col-sm-12">
												<div class="row">
													<label class="col-sm-12 col-form-label">Sub Kelompok Temuan <img id="kode_kelompok_sub_loading" class="dnone" src="<?php echo base_url(); ?>loading.gif"></label>
													<div class="col-sm-12">
														<?= form_dropdown('kode_kelompok_sub', $list_kelompok_sub, set_value('kode_kelompok_sub', isset($default['kode_kelompok_sub']) ? $default['kode_kelompok_sub'] : $detail->kode_kelompok_sub), '', "id='kode_kelompok_sub' class='form-control form-control-sm select2' style='width: 100%;'") ?>
													</div>
												</div>
											</div>
											<div class="col-sm-12">
												<div class="row">
													<label class="col-sm-12 col-form-label">Jenis Kelompok Temuan <img id="kode_kelompok_sub_jenis_loading" class="dnone" src="<?php echo base_url(); ?>loading.gif"></label>
													<div class="col-sm-12">
														<?= form_dropdown('kode_kelompok_sub_jenis', $list_kelompok_sub_jenis, set_value('kode_kelompok_sub_jenis', isset($default['kode_kelompok_sub_jenis']) ? $default['kode_kelompok_sub_jenis'] : $detail->kode_kelompok_sub_jenis), '', "id='kode_kelompok_sub_jenis' class='form-control form-control-sm select2' style='width: 100%;'") ?>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row mb-0">
									<div class="col-sm-4">
										<div class="row">
											<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Nilai Temuan</label>
											<div class="col-sm-12">
												<input type="text" alt="integer" class="form-control form-control-sm" name="nilai" id="nilai" value="<?= $detail->nilai * 1 ?>" placeholder="Masukan nilai temuan">
											</div>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="row">
											<label class="col-sm-12 col-form-label">Nilai TGR</label>
											<div class="col-sm-12">
												<input type="text" alt="integer" class="form-control form-control-sm" name="nilai_tgr" id="nilai_tgr" value="<?= $detail->nilai_tgr * 1 ?>" placeholder="Isian nilai TGR">
											</div>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="row">
											<label class="col-sm-12 col-form-label">Nilai Non TGR / Setor / Pengembalian</label>
											<div class="col-sm-12">
												<input type="text" alt="integer" class="form-control form-control-sm" name="nilai_nontgr" id="nilai_nontgr" value="<?= $detail->nilai_nontgr * 1 ?>" placeholder="Isian nilai Non TGR / Setor / Pengembalian">
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="tab-pane fade" id="temuan-tabs-kksa" role="tabpanel" aria-labelledby="temuan-tabs-kksa-tab">
								<!-- <div class="form-group row mb-0">
									<div class="col-sm-12">
										<div class="card card-primary card-outline card-outline-tabs">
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
								 -->
								<div class="form-group mb-0 row">
									<div class="col-sm-12">
										<h6 class="header-bluesky"><i class="fa fa-angle-double-right"></i> Kondisi <span class="float-right action-add-kondisi"><b><i class="fa fa-plus"></i></b> Add</span></h6>
									</div>
									<div class="col-sm-12 mt-2">
										<div id="form-kondisi">
											<table class="table table-sm table-bordered fs14" width="100%">
												<tr>
													<td align="center" width="1%">No</td>
													<td align="center" width="40%">Kondisi</td>
													<td width="1%">Aksi</td>
												</tr>
												<?php
												$no = 1;
												foreach ($detail_kondisi as $row) {
												?>
													<tr>
														<td align="center" class="countrow-kondisi"><?= $no++ ?></td>
														<td><input type="hidden" name="kksa_id[]" value="<?= $row->id ?>" /><input type="hidden" name="kategori[]" value="<?= $row->kategori ?>" /><input type="hidden" name="kode_penyebab[]" value="" /><textarea name="deskripsi[]" class="form-control form-control-sm textarea" placeholder="Isian deskripsi..." required><?= $row->deskripsi ?></textarea></td>
														<td><a class="btn btn-sm btn-danger action-delete-kondisi" href="#"><i class="fa fa-times"></i></a></td>
													</tr>
												<?php
												}
												?>
											</table>
										</div>
									</div>
								</div>
								<div class="form-group mb-0 row">
									<div class="col-sm-12">
										<h6 class="header-bluesky"><i class="fa fa-angle-double-right"></i> Kriteria <span class="float-right action-add-kriteria"><b><i class="fa fa-plus"></i></b> Add</span></h6>
									</div>
									<div class="col-sm-12 mt-2">
										<div id="form-kriteria">
											<table class="table table-sm table-bordered fs14" width="100%">
												<tr>
													<td align="center" width="1%">No</td>
													<td align="center" width="40%">Kriteria</td>
													<td width="1%">Aksi</td>
												</tr>
												<?php
												$no = 1;
												foreach ($detail_kriteria as $row) {
												?>
													<tr>
														<td align="center" class="countrow-kriteria"><?= $no++ ?></td>
														<td><input type="hidden" name="kksa_id[]" value="<?= $row->id ?>" /><input type="hidden" name="kategori[]" value="<?= $row->kategori ?>" /><input type="hidden" name="kode_penyebab[]" value="" /><textarea name="deskripsi[]" class="form-control form-control-sm textarea" placeholder="Isian deskripsi..." required><?= $row->deskripsi ?></textarea></td>
														<td><a class="btn btn-sm btn-danger action-delete-kriteria" href="#"><i class="fa fa-times"></i></a></td>
													</tr>
												<?php
												}
												?>
											</table>
										</div>
									</div>
								</div>
								<div class="form-group mb-0 row">
									<div class="col-sm-12">
										<h6 class="header-bluesky"><i class="fa fa-angle-double-right"></i> Sebab <span class="float-right action-add-sebab"><b><i class="fa fa-plus"></i></b> Add</span></h6>
									</div>
									<div class="col-sm-12 mt-2">
										<div id="form-sebab">
											<table class="table table-sm table-bordered fs14" width="100%">
												<tr>
													<td align="center" width="1%">No</td>
													<td align="center" width="40%">Sebab</td>
													<td width="1%">Aksi</td>
												</tr>
												<?php
												$no = 1;
												foreach ($detail_sebab as $row) {
												?>
													<tr>
														<td align="center" class="countrow-sebab"><?= $no++ ?></td>
														<td><input type="hidden" name="kksa_id[]" value="<?= $row->id ?>" /><input type="hidden" name="kategori[]" value="<?= $row->kategori ?>" /><?= form_dropdown('kode_penyebab[]', $list_penyebab, isset($row->kode_penyebab) ? $row->kode_penyebab : '', '', "class='form-control form-control-sm mb-2'") ?><textarea name="deskripsi[]" class="form-control form-control-sm textarea" placeholder="Isian deskripsi..." required><?= $row->deskripsi ?></textarea></td>
														<td><a class="btn btn-sm btn-danger action-delete-sebab" href="#"><i class="fa fa-times"></i></a></td>
													</tr>
												<?php
												}
												?>
											</table>
										</div>
									</div>
								</div>
								<div class="form-group mb-0 row">
									<div class="col-sm-12">
										<h6 class="header-bluesky"><i class="fa fa-angle-double-right"></i> Akibat <span class="float-right action-add-akibat"><b><i class="fa fa-plus"></i></b> Add</span></h6>
									</div>
									<div class="col-sm-12 mt-2">
										<div id="form-akibat">
											<table class="table table-sm table-bordered fs14" width="100%">
												<tr>
													<td align="center" width="1%">No</td>
													<td align="center" width="40%">Akibat</td>
													<td width="1%">Aksi</td>
												</tr>
												<?php
												$no = 1;
												foreach ($detail_akibat as $row) {
												?>
													<tr>
														<td align="center" class="countrow-akibat"><?= $no++ ?></td>
														<td><input type="hidden" name="kksa_id[]" value="<?= $row->id ?>" /><input type="hidden" name="kategori[]" value="<?= $row->kategori ?>" /><input type="hidden" name="kode_penyebab[]" value="" /><textarea name="deskripsi[]" class="form-control form-control-sm textarea" placeholder="Isian deskripsi..." required><?= $row->deskripsi ?></textarea></td>
														<td><a class="btn btn-sm btn-danger action-delete-akibat" href="#"><i class="fa fa-times"></i></a></td>
													</tr>
												<?php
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
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?= $id ?>">
				<input type="hidden" name="internal_tlhp_id" value="<?= $internal_tlhp_id ?>">
				<input type="hidden" name="internal_id" value="<?= $header->internal_id ?>">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
						</div>
						<div class="col-lg-6">
							<button type="button" class="btn btn-success btn-sm btn-block" id="submit" name="submit" value="submit"><img id="loading-temuan-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check"></i></button>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close() ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form_modal").modal({
			show: true,
			backdrop: 'static'
		});

		$('#kode_kelompok').on('change', function() {
			var kode_kelompok = $(this).val();
			var html = '<option value="0">Pilih Sub Kelompok Temuan</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/tlhp/internal/get_sub_kelompok_temuan') ?>",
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

		$('#kode_kelompok_sub').on('change', function() {
			var kode_kelompok = $('#kode_kelompok').val();
			var kode_kelompok_sub = $(this).val();
			var html = '<option value="0">Pilih Jenis Kelompok Temuan</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/tlhp/internal/get_jenis_kelompok_temuan') ?>",
				dataType: "json",
				data: {
					kode_kelompok: kode_kelompok,
					kode_kelompok_sub: kode_kelompok_sub
				},
				beforeSend: function() {
					$("#kode_kelompok_sub_jenis_loading").show();
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.kode + '">' + value.kode + ' - ' + value.nama + '</option>';
					});
					$('#kode_kelompok_sub_jenis').html(html);
				},
				complete: function() {
					$("#kode_kelompok_sub_jenis_loading").hide();
				}
			});
		});

		tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 200,
			toolbar_mode: 'sliding',
			setup: function(editor) {
				editor.on('change', function() {
					editor.save();
				});
			}
		});

		$('.action-add-kondisi').bind('click', function(e) {
			e.preventDefault();
			var bcountKondisi = Math.floor(Math.random() * 500) + 1;
			$('#form-kondisi table').append("<tr><td align='center' class='countrow-kondisi'>#</td><td><input type='hidden' name='kksa_id[]' value=''/><input type='hidden' name='kategori[]' value='KONDISI'/><input type='hidden' name='kode_penyebab[]' value=''/><textarea name='deskripsi[]' class='form-control form-control-sm textarea' placeholder='Isian deskripsi...' required></textarea></td><td><a class='btn btn-sm btn-danger action-delete-kondisi' href='#'><i class='fa fa-times'></i></a></td></tr>");
			nomorKondisi();
			tinymce.init({
				selector: '.textarea',
				plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
				menubar: 'file edit view insert format tools table help',
				toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
				height: 200,
				toolbar_mode: 'sliding',
				setup: function(editor) {
					editor.on('change', function() {
						editor.save();
					});
				}
			});
		});

		$('.action-add-kriteria').bind('click', function(e) {
			e.preventDefault();
			var bcountKriteria = Math.floor(Math.random() * 500) + 1;
			$('#form-kriteria table').append("<tr><td align='center' class='countrow-kriteria'>#</td><td><input type='hidden' name='kksa_id[]' value=''/><input type='hidden' name='kategori[]' value='KRITERIA'/><input type='hidden' name='kode_penyebab[]' value=''/><textarea name='deskripsi[]' class='form-control form-control-sm textarea' placeholder='Isian deskripsi...' required></textarea></td><td><a class='btn btn-sm btn-danger action-delete-kriteria' href='#'><i class='fa fa-times'></i></a></td></tr>");
			nomorKriteria();
			tinymce.init({
				selector: '.textarea',
				plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
				menubar: 'file edit view insert format tools table help',
				toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
				height: 200,
				toolbar_mode: 'sliding',
				setup: function(editor) {
					editor.on('change', function() {
						editor.save();
					});
				}
			});
		});

		$('.action-add-sebab').bind('click', function(e) {
			e.preventDefault();
			var bcountSebab = Math.floor(Math.random() * 500) + 1;
			var dropdownPenyebab = <?= json_encode(form_dropdown('kode_penyebab[]', $list_penyebab, '', '', "class='form-control form-control-sm mb-2'")) ?>;
			$('#form-sebab table').append("<tr><td align='center' class='countrow-sebab'>#</td><td><input type='hidden' name='kksa_id[]' value=''/><input type='hidden' name='kategori[]' value='SEBAB'/>" + dropdownPenyebab + "<textarea name='deskripsi[]' class='form-control form-control-sm textarea' placeholder='Isian deskripsi...' required></textarea></td><td><a class='btn btn-sm btn-danger action-delete-sebab' href='#'><i class='fa fa-times'></i></a></td></tr>");
			nomorSebab();
			tinymce.init({
				selector: '.textarea',
				plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
				menubar: 'file edit view insert format tools table help',
				toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
				height: 200,
				toolbar_mode: 'sliding',
				setup: function(editor) {
					editor.on('change', function() {
						editor.save();
					});
				}
			});
		});

		$('.action-add-akibat').bind('click', function(e) {
			e.preventDefault();
			var bcountAkibat = Math.floor(Math.random() * 500) + 1;
			$('#form-akibat table').append("<tr><td align='center' class='countrow-akibat'>#</td><td><input type='hidden' name='kksa_id[]' value=''/><input type='hidden' name='kategori[]' value='AKIBAT'/><input type='hidden' name='kode_penyebab[]' value=''/><textarea name='deskripsi[]' class='form-control form-control-sm textarea' placeholder='Isian deskripsi...' required></textarea></td><td><a class='btn btn-sm btn-danger action-delete-akibat' href='#'><i class='fa fa-times'></i></a></td></tr>");
			nomorAkibat();
			tinymce.init({
				selector: '.textarea',
				plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
				menubar: 'file edit view insert format tools table help',
				toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
				height: 200,
				toolbar_mode: 'sliding',
				setup: function(editor) {
					editor.on('change', function() {
						editor.save();
					});
				}
			});
		});

		$("#form-kondisi").delegate("a.action-delete-kondisi", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-kondisi table tr').length > 1) {
				trdel.closest("tr").remove();
				nomorKondisi();
			}
		});

		$("#form-kriteria").delegate("a.action-delete-kriteria", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-kriteria table tr').length > 1) {
				trdel.closest("tr").remove();
				nomorKriteria();
			}
		});

		$("#form-sebab").delegate("a.action-delete-sebab", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-sebab table tr').length > 1) {
				trdel.closest("tr").remove();
				nomorSebab();
			}
		});

		$("#form-akibat").delegate("a.action-delete-akibat", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-akibat table tr').length > 1) {
				trdel.closest("tr").remove();
				nomorAkibat();
			}
		});

		function nomorKondisi() {
			$('#form-kondisi table tr td.countrow-kondisi').each(function(index) {
				var rowIndex = $(this).parent().index('#form-kondisi table tr');
				$(this).html(rowIndex);
			});
		}

		function nomorKriteria() {
			$('#form-kriteria table tr td.countrow-kriteria').each(function(index) {
				var rowIndex = $(this).parent().index('#form-kriteria table tr');
				$(this).html(rowIndex);
			});
		}

		function nomorSebab() {
			$('#form-sebab table tr td.countrow-sebab').each(function(index) {
				var rowIndex = $(this).parent().index('#form-sebab table tr');
				$(this).html(rowIndex);
			});
		}

		function nomorAkibat() {
			$('#form-akibat table tr td.countrow-akibat').each(function(index) {
				var rowIndex = $(this).parent().index('#form-akibat table tr');
				$(this).html(rowIndex);
			});
		}

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

		$('input[type="text"]').setMask();
		$('#submit').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if (setuju == true) {
				var form = $('#form-manage-temuan')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/internal/save_lhp_temuan/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("submit").disabled = true;
						$("#loading-temuan-form").show();
					},
					success: function(dt) {
						document.getElementById("submit").disabled = false;
						$("#loading-temuan-form").hide();
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
						loadTemuan();
					}
				});
			}
		});
	});
</script>