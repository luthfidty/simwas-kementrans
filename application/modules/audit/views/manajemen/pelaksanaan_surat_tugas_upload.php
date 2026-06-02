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
					<div class="col-lg-12 col-sm-12">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Nomor ST</label>
							<div class="col-sm-9">
								<input type="text" name="nomor" value="<?=$surat_tugas->nomor?>" class="form-control" required>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<?php
						if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') 
						{
							?>
							<div class="form-group row">
								<label class="col-sm-3 col-form-label">Lampiran</label>
								<div class="col-sm-9">
									<div class="input-group">
										<div class="custom-file">
											<input type="file" name="lampiran" class="custom-file-input" id="exampleInputFile" accept="application/pdf" required>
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
								<label class="col-sm-3 col-form-label">Lampiran</label>
								<div class="col-sm-9" style="align-self: center;">
									<i class="ion-android-attach mr-2"></i> &nbsp;<a href="<?=base_url().'uploads/lampiran/'.$surat_tugas->file_pendukung?>" target="_blank"><?=$surat_tugas->file_pendukung?></a>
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
											<input type="file" name="lampiran" class="custom-file-input" id="exampleInputFile" accept="application/pdf">
											<label class="custom-file-label" for="exampleInputFile">Choose file</label>
										</div>
									</div>
								</div>
							</div>
							<?php
						}
						?>
						<hr style="border-top: 1px dashed #c1c1c1">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Keterangan</label>
					<div class="col-sm-9">
						<textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan"><?=$surat_tugas->keterangan?></textarea> 
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$id?>">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-12">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Upload Surat Tugas <i class="ion-ios-cloud-upload-outline"></i></button>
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