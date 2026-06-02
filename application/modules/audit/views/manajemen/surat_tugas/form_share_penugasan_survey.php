<?php echo form_open($this->uri->uri_string(), 'id="form-share" class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal_share">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body fs14 ffRoboto p-2" style="max-height: 500px;overflow: auto;">
				<div class="col-lg-12">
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
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-lg-12">
					<div class="row">
						<div class="col-lg-6 pl-1">
							<button type="button" class="btn btn-sm btn-danger" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-lg-6 pr-2">
							<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$internal_id?>">
							<button type="submit" id="submit" class="btn btn-sm btn-success form-share-save" name="submit" value="submit" <?php if ($disabled == 1) { echo "disabled";} ?> style="width: 100%;" onclick="return confirm('Apakah anda yakin akan share penugasan berikut?');"><i class="fa fa-share-alt"></i> Share <img class="dnone form-share-loading" src="<?php echo base_url(); ?>loading.gif"></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close() ?>
<script type="text/javascript">
	$(document).ready(function(){
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form_modal_share").modal({
			show:true,
			backdrop:'static'
		});

        $("#form-share").on("submit", function(e) {
			var form     = $('#form-share')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/save_share_penugasan_survey';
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
					$('.form-share-loading').show(); 
					$('.form-share-save').attr('disabled','disabled');
				},
				success: function (data) {
					Toast.fire({
						icon: data.status,
						title: data.msg
					});

					if (data.status == 'success') 
					{
						setTimeout(function() {
							$('.form-share-loading').hide(); 
							$('.form-share-save').prop('disabled', false);;
						}, 200);

                        $('#form_modal_share').modal('hide');
						setTimerShareWhatsAppSurvey();
						loadSuratTugasHistori('<?=$internal_id?>');
					}
					else
					{
						setTimeout(function(){ 
							$('.form-share-loading').hide(); 
							$('.form-share-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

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
	});
</script>