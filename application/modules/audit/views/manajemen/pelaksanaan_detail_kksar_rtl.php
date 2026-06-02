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
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Temuan</label>
					<div class="col-sm-8">
						<?=form_dropdown('internal_kksar_temuan_id',$list_temuan,set_value('internal_kksar_temuan_id',isset($default['internal_kksar_temuan_id']) ? $default['internal_kksar_temuan_id'] : $detail->internal_kksar_temuan_id),'', "id='internal_kksar_temuan_id' class='form-control select2' style='width: 100%;' required")?>
					</div>
					<div class="col-sm-1" style="align-self: center;">
						<img id="loading" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
					</div>
				</div>
				<div id="detail_temuan"></div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Uraian Tindaklanjut</label>
					<div class="col-sm-9">
						<textarea type="text" class="form-control" name="uraian" id="uraian" placeholder="Uraian Tindaklanjut"><?=$detail->uraian?></textarea> 
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">PIC</label>
					<div class="col-sm-9">
						<input type="text" class="form-control" value="<?=$detail->pic?>" name="pic" id="pic" placeholder="PIC"> 
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Deadline</label>
					<div class="col-sm-4">
						<div class="input-group date" id="deadline" data-target-input="nearest">
							<input type="text" value="<?=$deadline?>" name="deadline" class="form-control datetimepicker-input" data-target="#deadline" />
							<div class="input-group-append" data-target="#deadline" data-toggle="datetimepicker">
								<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<input type="hidden" name="rtl_id" value="<?=$rtl_id?>">
				<div class="col-lg-12">
					<div class="form-group row">
						<?php
						if ($detail->status == 0) 
						{
							?>
							<div class="col-lg-6">
								<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Simpan Rencana Tindaklanjut <i class="fa fa-check"></i></button>
							</div>
							<div class="col-lg-6">
								<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-primary" name="kirim" value="submit" style="width: 100%;">Simpan & Kirim Rencana Tindaklanjut <i class="ion-android-send"></i></button>
							</div>
							<?php
						}
						else
						{
							?>
							<div class="col-lg-12">
								<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Simpan Rencana Tindaklanjut <i class="fa fa-check"></i></button>
							</div>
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

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	
		$('.select2').select2();	
		$('#deadline').datetimepicker({
			format: 'Y-MM-DD'
		});
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#internal_kksar_temuan_id").on('change', function(){
			var internal_kksar_temuan_id = $(this).val();
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/pelaksanaan_detail_kksar_gettanggapan')?>",
				dataType: 'html',
				data: {internal_kksar_temuan_id: internal_kksar_temuan_id},
				beforeSend: function() {
					$("#loading").show();
				},
				success: function(data){		
					$('#detail_temuan').html(data);
				},
				complete: function(){
					$("#loading").hide(); 
				}
			});
		});

		<?php
		if ($detail) 
		{
			?>
			var internal_kksar_temuan_id = '<?=$detail->internal_kksar_temuan_id?>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/pelaksanaan_detail_kksar_gettanggapan')?>",
				dataType: 'html',
				data: {internal_kksar_temuan_id: internal_kksar_temuan_id},
				beforeSend: function() {
					$("#loading").show();
				},
				success: function(data){		
					$('#detail_temuan').html(data);
				},
				complete: function(){
					$("#loading").hide(); 
				}
			});
			<?php
		}
		?>
	});
</script>