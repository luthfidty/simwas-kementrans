<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<style type="text/css">
	.file-upload-indicator {
		display: none;
	}
	.file-actions {
		display: none;
	}
	.krajee-default.file-preview-frame .kv-file-content {
		width: 160px;
	}
</style>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-lampiran"'); ?>
<div class="modal fade" id="form-manage-lampiran-modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body ffRoboto fs14 p-2">
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-12 fw200 col-form-label">Lampiran</label>
						<div class="col-sm-12">
							<div class="file-loading">
								<input name="files[]" data-show-upload="false" class="file" type="file" <?php if ($kategori != 'SURAT PENUGASAN') { echo 'multiple'; } ?> data-min-file-count="0" data-theme="fas" <?php if ($kategori == 'SURAT PENUGASAN' || $kategori == 'BUKTI SERAH TERIMA') { echo 'accept="application/pdf"'; } else { echo 'accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*"'; } ?>>
							</div>
						</div>
					</div>
				</div>
				<?php
				if ($kategori == 'BUKTI SERAH TERIMA') {
					?>
					<div class="col-lg-12">
						<div class="form-group row mb-0">
							<label class="col-sm-12 fw200 col-form-label">Tanggal Serah Terima</label>
							<div class="col-sm-12">
								<div class="input-group date" id="tanggal_serah_terima" data-target-input="nearest">
									<input type="text" value="<?=date('Y-m-d')?>" name="tanggal_serah_terima" class="form-control form-control-sm tanggal_serah_terima datetimepicker-input" data-target="#tanggal_serah_terima" placeholder="Tanggal Serah Terima" required/>
									<div class="input-group-append" data-target="#tanggal_serah_terima" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php
				}
				?>
				<?php
				if ($kategori == 'LAPORAN PENUGASAN') {
					?>
					<div class="col-lg-12">
						<div class="form-group row mb-0">
							<label class="col-sm-12 fw200 col-form-label">Tanggal Laporan</label>
							<div class="col-sm-12">
								<div class="input-group date" id="tanggal_laporan" data-target-input="nearest">
									<input type="text" value="<?=date('Y-m-d')?>" name="tanggal_laporan" class="form-control form-control-sm tanggal_laporan datetimepicker-input" data-target="#tanggal_laporan" placeholder="Tanggal Laporan" required/>
									<div class="input-group-append" data-target="#tanggal_laporan" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-12">
						<div class="form-group row mb-0">
							<label class="col-sm-12 fw200 col-form-label">Masuk Database TL</label>
							<div class="col-sm-12">
								<?=form_dropdown('database_tl',$database_tl,set_value('database_tl',isset($default['database_tl']) ? $default['database_tl'] : $header->database_tl),'', "id='database_tl' class='form-control form-control-sm' style='width: 100%;' required")?>
							</div>
						</div>
					</div>
					<?php
				}
				?>
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<label class="col-sm-12 fw200 col-form-label">Keterangan Lampiran</label>
						<div class="col-sm-12">
							<textarea type="text" class="form-control form-control-sm" name="keterangan" id="keterangan" placeholder="Kosongkan jika tidak ada keterangan..."></textarea>
						</div>
					</div>
				</div>
				<?php
				if ($kategori == 'LAPORAN PENUGASAN' && $header->survey == 1) {
					?>
					<div class="col-lg-12">
						<h5 class="ffSystemUi fw800 fs16 px-3 py-2 rounded mt-3 bg-light"><i class="fa fa-whatsapp text-success mr-2"></i>Share Survey Via WhatsApp</h5>
						<table class="table table-bordered table-sm" id="table-pic-survey">
							<thead>
								<tr>
									<th width="30"><input type="checkbox" id="checkAll"></th>
									<th>Nama</th>
									<th>Jabatan</th>
									<th>Satuan Kerja</th>
									<th>No HP</th>
									<th width="50">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								// Ambil data yang sudah pernah isi untuk internal_id ini
								$existing_pic = $this->db->select('nama, jabatan, satuan_kerja, no_hp')
									->from('z_audit_internal_survey_pic')
									->where('internal_id', $internal_id)
									->group_by('nama, no_hp')
									->get()->result();
	
								if (!empty($existing_pic)) {
									foreach ($existing_pic as $idx => $pic) {
										?>
										<tr>
											<td align="center">
												<input type="checkbox" name="send_wa[]" value="<?=$idx?>">
											</td>
											<td>
												<input type="text" class="form-control form-control-sm nama-pic-autocomplete" name="nama[]" placeholder="Nama" value="<?=htmlspecialchars($pic->nama)?>" required>
											</td>
											<td>
												<input type="text" class="form-control form-control-sm jabatan-pic" name="jabatan[]" placeholder="Jabatan" value="<?=htmlspecialchars($pic->jabatan)?>">
											</td>
											<td>
												<input type="text" class="form-control form-control-sm satuan-kerja-pic" name="satuan_kerja[]" placeholder="Satuan Kerja" value="<?=htmlspecialchars($pic->satuan_kerja)?>">
											</td>
											<td>
												<input type="text" class="form-control form-control-sm nohp-pic" name="no_hp[]" placeholder="No HP" value="<?=htmlspecialchars($pic->no_hp)?>">
											</td>
											<td align="center">
												<button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fa fa-trash"></i></button>
											</td>
										</tr>
										<?php
									}
								} else {
									// Baris kosong awal
									?>
									<!-- <tr>
										<td align="center">
											<input type="checkbox" name="send_wa[]" value="1" checked>
										</td>
										<td>
											<input type="text" class="form-control form-control-sm nama-pic-autocomplete" name="nama[]" placeholder="Nama" required>
										</td>
										<td>
											<input type="text" class="form-control form-control-sm jabatan-pic" name="jabatan[]" placeholder="Jabatan">
										</td>
										<td>
											<input type="text" class="form-control form-control-sm satuan-kerja-pic" name="satuan_kerja[]" placeholder="Satuan Kerja">
										</td>
										<td>
											<input type="text" class="form-control form-control-sm nohp-pic" name="no_hp[]" placeholder="No HP">
										</td>
										<td align="center">
											<button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fa fa-trash"></i></button>
										</td>
									</tr> -->
									<?php
								}
								?>
							</tbody>
						</table>
						<button type="button" class="btn btn-sm btn-primary" id="btn-add-row"><i class="fa fa-plus"></i> Tambah Auditee</button>
					</div>
					<?php
				}
				?>
			</div>
			<div class="modal-footer p-2 ffRoboto justify-content-between">
				<div class="col-sm-12">
					<div class="row">
						<div class="col-sm-6 pl-1">
							<button type="button" class="btn btn-danger fs14" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-sm-6 pr-2">
							<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$internal_id?>">
							<input type="hidden" class="form-control" id="kategori" name="kategori" value="<?=$kategori?>">
							<button type="submit" name="submit" value="submit" class="btn btn-success fs14 btn-block form-manage-lampiran-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-manage-lampiran-loading" src="<?php echo base_url(); ?>loading.gif"> Unggah Lampiran <i class="fa fa-check-circle"></i></button>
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
		$("#form-manage-lampiran-modal").modal({
			show:true,
			backdrop:'static'
		});

		$('#tanggal_serah_terima').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_laporan').datetimepicker({
			format: 'Y-MM-DD'
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form-manage-lampiran").on("submit", function(e) {
			var form     = $('#form-manage-lampiran')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/surat_tugas_lampiran_save';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-manage-lampiran-loading').show(); 
					$('.form-manage-lampiran-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							loadSuratTugasLampiran(dt.internal_id, dt.kategori)
							$('#form-manage-lampiran-modal').modal('hide');
							$('.form-manage-lampiran-loading').hide(); 
							$('.form-manage-lampiran-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-manage-lampiran-loading').hide(); 
							$('.form-manage-lampiran-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

		<?php
		if ($kategori == 'LAPORAN PENUGASAN' && $header->survey == 1) {
			?>
			function updateSubmitButtonState() {
				const checked = $('#table-pic-survey tbody input[type="checkbox"]:checked').length > 0;
				$('.form-share-save').prop('disabled', !checked);
			}

			// Initial state
			updateSubmitButtonState();

			// Add row
			$('#btn-add-row').click(function() {
				var idx = $('#table-pic-survey tbody tr').length;
				var row = `<tr>
					<td align="center"><input type="checkbox" name="send_wa[]" value="`+idx+`" checked></td>
					<td><input type="text" class="form-control form-control-sm nama-pic-autocomplete" name="nama[]" placeholder="Nama" required></td>
					<td><input type="text" class="form-control form-control-sm jabatan-pic" name="jabatan[]" placeholder="Jabatan"></td>
					<td><input type="text" class="form-control form-control-sm satuan-kerja-pic" name="satuan_kerja[]" placeholder="Satuan Kerja"></td>
					<td><input type="text" class="form-control form-control-sm nohp-pic" name="no_hp[]" placeholder="No HP"></td>
					<td align="center"><button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fa fa-trash"></i></button></td>
				</tr>`;
				$('#table-pic-survey tbody').append(row);
				initAutocomplete();
				updateSubmitButtonState();
			});

			// Remove row
			$('#table-pic-survey').on('click', '.btn-remove-row', function() {
				$(this).closest('tr').remove();
				updateSubmitButtonState();
			});

			// Check all
			$('#checkAll').on('change', function() {
				var checked = $(this).is(':checked');
				$('#table-pic-survey tbody input[type="checkbox"]').prop('checked', checked);
				updateSubmitButtonState();
			});

			// Checkbox change
			$('#table-pic-survey').on('change', 'input[type="checkbox"]', function() {
				updateSubmitButtonState();
			});

			// Autocomplete for nama
			function initAutocomplete() {
				$(".nama-pic-autocomplete").autocomplete({
					source: function(request, response) {
						$.ajax({
							url: "<?php echo site_url('/audit/manajemen/get_data_pic_survey') ?>",
							dataType: "json",
							data: {
								term: request.term,
								internal_id: '<?=$internal_id?>'
							},
							success: function(result) {
								response(result);
							}
						});
					},
					minLength: 2,
					select: function(event, ui) {
						var $row = $(this).closest('tr');
						$row.find(".nama-pic-autocomplete").val(ui.item.value);
						$row.find(".jabatan-pic").val(ui.item.jabatan);
						$row.find(".satuan-kerja-pic").val(ui.item.satuan_kerja);
						$row.find(".nohp-pic").val(ui.item.no_hp);
					}
				});
			}
			initAutocomplete();
			<?php
		}
		?>
	});
</script>
