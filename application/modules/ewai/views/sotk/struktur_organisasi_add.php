<?php
	$level_struktur = array(
		'' 	=> 'Pilih Level',
		'1' => '1',
		'2' => '2',
		'3' => '3',
		'4' => '4',
		'5' => '5',
		'6' => '6'
	);

	$tim = array(
		'' 									=> 'Pilih Tim',
		'Inspektur Jenderal' 				=> 'Inspektur Jenderal',
		'Inspektorat I' 					=> 'Inspektorat I',
		'Inspektorat II' 					=> 'Inspektorat II',
		'Inspektorat III' 					=> 'Inspektorat III',
		'Inspektorat IV' 					=> 'Inspektorat IV',
		'Sekretaris Inspektorat Jenderal' 	=> 'Sekretariat Inspektorat Jenderal',
		'Tim Kerja Umum' 					=> 'Tim Kerja Umum',
		'Tim Kerja LOTA' 					=> 'Tim Kerja LOTA',
		'Tim Kerja PEPKA' 					=> 'Tim Kerja PEPKA',
		'Tim Kerja APCA' 					=> 'Tim Kerja APCA',
		'Tim Kerja TLHP' 					=> 'Tim Kerja TLHP',
		'Tim Kerja SDM' 					=> 'Tim Kerja SDM',
		'Tim Kerja ARPA' 					=> 'Tim Kerja ARPA',
		'Tim Kerja SIFO' 					=> 'Tim Kerja SIFO',
	);
?>
<div class="modal fade" id="form_struktur_organisasi">
	<div class="modal-dialog  modal-md">
		<div class="modal-content fs14">
			<div class="modal-header">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-struktur-organisasi-add"'); ?>
			<div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Level Struktur</label>
					<div class="col-sm-6">
						<?=form_dropdown('level_struktur',$level_struktur,set_value('level_struktur',isset($default['level_struktur']) ? $default['level_struktur'] : $detail->level_struktur),'', "id='level_struktur' class='form-control form-control-sm select2' style='width: 100%;' required")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Tim</label>
					<div class="col-sm-6">
						<?=form_dropdown('tim',$tim,set_value('tim',isset($default['tim']) ? $default['tim'] : $detail->tim),'', "id='tim' class='form-control form-control-sm select2' style='width: 100%;' required")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Pegawai</label>
					<div class="col-sm-9">
						<?=form_dropdown('id_pegawai',$list_pegawai,set_value('id_pegawai',isset($default['id_pegawai']) ? $default['id_pegawai'] : $detail->id_pegawai),'', "id='id_pegawai' class='form-control form-control-sm select2' style='width: 100%;' required")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Tugas</label>
					<div class="col-sm-9">
						<input type="text" class="form-control form-control-sm tugas" id="tugas" name="tugas" value="<?=$detail->tugas?>" placeholder="KT/PIC/A" required>
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-3 col-form-label">Parent</label>
					<div class="col-sm-9">
						<?=form_dropdown('parent_level_struktur',$list_struktur_organisasi,set_value('parent_level_struktur',isset($default['parent_level_struktur']) ? $default['parent_level_struktur'] : $detail->parent_level_struktur),'', "id='parent_level_struktur' class='form-control form-control-sm select2' style='width: 100%;'")?>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?');" type="submit" class="btn btn-primary waves-effect waves-light form-struktur-organisasi-add-save" name="submit" value="submit"><img class="dnone form-struktur-organisasi-add-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$('.form-struktur-organisasi-add-loading').hide(); 

		$("#form_struktur_organisasi").modal('show');

		$('.select2').select2({
			dropdownParent: $('#form_struktur_organisasi') 
		});

		$('#id_pegawai').on('change', function() {
			var id = $(this).val();
			if (id !== "") {
				$.ajax({
					type: "POST",
					url : "<?php echo site_url('/ewai/master/get_tugas')?>",
					dataType: "json",
					data: {id: id},
					success: function(json){
						if (json.status === "success") {
							$('#tugas').val(json.data.tugas);
						} else {
							$('#tugas').val('');
						}
					},
					error: function () {
						$('#tugas').val('');
					}
				});
			} else {
				$('#tugas').val('');
			}
		});

		$("#form-struktur-organisasi-add").on("submit", function(e) {
			var form     = $('#form-struktur-organisasi-add')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/sotk/struktur_organisasi_save';
		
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
					$('.form-struktur-organisasi-add-loading').show(); 
					$('.form-struktur-organisasi-add-save').attr('disabled','disabled');
				},
				success: function (dt) {
					showToast(dt.msg, dt.status);

					setTimeout(function() {
						if (dt.status == 'success') {
							$('#form_struktur_organisasi').modal('hide');
							$('.form-struktur-organisasi-add-loading').hide(); 
							$('.form-struktur-organisasi-add-save').prop('disabled', false);
						} else {
							$('.form-struktur-organisasi-add-loading').hide(); 
							$('.form-struktur-organisasi-add-save').prop('disabled', false);
						}

						window.location.reload();
					}, 1000);
				}
			});
			e.preventDefault();
		});
	});
</script>
