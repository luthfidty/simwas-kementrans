<?php
if ($header->lhp_tanggal == '') 
{
	$lhp_tanggal = date('Y-m-d');
}
else
{
	$lhp_tanggal = $header->lhp_tanggal;
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<?php
				if ($kategori == 'FINAL') 
				{
					?>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Nomor LHP</label>
						<div class="col-sm-6">
							<input type="text" class="form-control" name="lhp_nomor" id="lhp_nomor" value="<?=$header->lhp_nomor?>" placeholder="Nomor LHP"/>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Judul LHP</label>
						<div class="col-sm-9">
							<input type="text" class="form-control" name="lhp_judul" id="lhp_judul" value="<?=$header->lhp_judul?>" placeholder="Judul LHP"/>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Tanggal LHP</label>
						<div class="col-sm-3">
							<div class="input-group date" id="lhp_tanggal" data-target-input="nearest">
								<input type="text" value="<?=$lhp_tanggal?>" name="lhp_tanggal" class="form-control datetimepicker-input" data-target="#lhp_tanggal" />
								<div class="input-group-append" data-target="#lhp_tanggal" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
					</div>
					<hr style="border-top: 1px dashed #c1c1c1">
					<?php
				}
				?>
				<?php
				if (!$detail || $detail->file_pendukung == '0') 
				{
					?>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Lampiran</label>
						<div class="col-sm-9">
							<div class="input-group">
								<div class="custom-file">
									<input type="file" name="lampiran" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*" required>
									<label class="custom-file-label" for="exampleInputFile">Choose file</label>
								</div>
							</div>
						</div>
					</div>
					<hr style="border-top: 1px dashed #c1c1c1">
					<?php
				}
				else
				{
					?>
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">Lampiran</label>
						<div class="col-sm-9" style="align-self: center;">
							<i class="fa fa-file-alt" style="color: #dc3545;"></i> &nbsp;<a href="<?=base_url().'uploads/lampiran/'.$detail->file_pendukung?>" target="_blank"><?=$detail->file_pendukung?></a>
						</div>
					</div>
					<hr style="border-top: 1px dashed #c1c1c1">
					<div class="form-group row">
						<label class="col-sm-3 col-form-label">&nbsp;</label>
						<div class="col-sm-3">
							<input id="ubah_lampiran" type="checkbox" value="1" name="ubah_lampiran" /> Ubah Lampiran
						</div>
						<div class="col-sm-6" id="lampiran-space" style="display: none;">
							<div class="input-group">
								<div class="custom-file">
									<input type="file" name="lampiran" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
									<label class="custom-file-label" for="exampleInputFile">Choose file</label>
								</div>
							</div>
						</div>
					</div>
					<hr style="border-top: 1px dashed #c1c1c1">
					<?php
				}
				?>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Keterangan</label>
					<div class="col-sm-9">
						<textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan"><?=$detail->keterangan?></textarea> 
					</div>
				</div>

				<?php
				if ($header->survey == 1 && $kategori == 'FINAL') {
					?>
					<hr class="mb-2" style="border-top: 1px dashed #c1c1c1">
					<div class="col-lg-12">
						<h5 class="ffSystemUi fw800 fs16 px-3 py-2 rounded bg-light"><i class="fa fa-whatsapp text-success mr-2"></i>Share Survey Via WhatsApp</h5>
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
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<input type="hidden" name="kategori" value="<?=$kategori?>">
				<input type="hidden" name="lhp_id" value="<?=$lhp_id?>">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-12">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Upload Lampiran <i class="fa fa-upload"></i></button>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	

		bsCustomFileInput.init();
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('#lhp_tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#ubah_lampiran').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#lampiran-space').show();
			} 
			else{
				$('#lampiran-space').hide();
			}
		});

		<?php
		if ($header->survey == 1 && $kategori == 'FINAL') {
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