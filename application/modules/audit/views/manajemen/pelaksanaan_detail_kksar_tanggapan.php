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
				if ($tipe == 'UPLOAD') 
				{
					if ($detail->lampiran == '0' || $detail->lampiran == '') 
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
							<div class="col-sm-2">
								<input id="ubah_lampiran" type="checkbox" value="1" name="ubah_lampiran" /> Ubah Lampiran
							</div>
							<div class="col-sm-7" id="lampiran-space" style="display: none;">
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
				}
				else
				{
					?>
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
					<?php
				}
				?>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Keterangan Tanggapan</label>
					<div class="col-sm-9">
						<textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan Tanggapan"><?=$detail->keterangan?></textarea> 
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<input type="hidden" name="tanggapan_id" value="<?=$tanggapan_id?>">
				<input type="hidden" name="tipe" value="<?=$tipe?>">
				<div class="col-lg-12">
					<div class="form-group row">
						<?php
						if ($tipe == 'UPLOAD') 
						{
							if ($detail->status == 0) 
							{
								?>
								<div class="col-lg-6">
									<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Upload Lampiran <i class="fa fa-upload"></i></button>
								</div>
								<div class="col-lg-6">
									<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-primary" name="kirim" value="submit" style="width: 100%;">Upload & Kirim Lampiran <i class="ion-android-send"></i></button>
								</div>
								<?php
							}
							else
							{
								?>
								<div class="col-lg-12">
									<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Upload Lampiran <i class="fa fa-upload"></i></button>
								</div>
								<?php
							}
						}
						else
						{
							if ($detail->status == 0) 
							{
								?>
								<div class="col-lg-6">
									<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Simpan Tanggapan <i class="fa fa-check"></i></button>
								</div>
								<div class="col-lg-6">
									<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-primary" name="kirim" value="submit" style="width: 100%;">Simpan & Kirim Tanggapan <i class="ion-android-send"></i></button>
								</div>
								<?php
							}
							else
							{
								?>
								<div class="col-lg-12">
									<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Simpan Tanggapan <i class="fa fa-check"></i></button>
								</div>
								<?php
							}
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

		bsCustomFileInput.init();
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
		if ($tipe == 'INPUT') 
		{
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
		}
		?>

		$('#ubah_lampiran').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#lampiran-space').show();
			} 
			else{
				$('#lampiran-space').hide();
			}
		});
	});
</script>