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
						<table class="table table-bordered">
							<tr>
								<th>TAO</th>
								<td width="1%">:</td>
								<td><?=$kka->tao?></td>
							</tr>
							<tr>
								<th>FAO</th>
								<td width="1%">:</td>
								<td><?=$kka->fao?></td>
							</tr>
							<tr>
								<th>Langkah Kerja</th>
								<td width="1%">:</td>
								<td><?=$kka->langkah_kerja?></td>
							</tr>
							<tr>
								<th>Hasil Atas Langkah</th>
								<td width="1%">:</td>
								<td><?=$kka->langkah_jawaban?></td>
							</tr>
						</table>
					</div>
				</div>
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<hr style="border-top: 1px dashed #c1c1c1">
						<?php
						if ($detail->file_pendukung == '' || $detail->file_pendukung == '0') 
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
							<?php
						}
						else
						{
							?>
							<div class="form-group row">
								<label class="col-sm-2 col-form-label">Lampiran</label>
								<div class="col-sm-10" style="align-self: center;">
									<i class="ion-android-attach mr-2"></i> &nbsp;<a href="<?=base_url().'uploads/lampiran/'.$kka->file_pendukung?>" target="_blank"><?=$detail->file_pendukung?></a>
								</div>
							</div>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<label class="col-sm-2 col-form-label">&nbsp;</label>
								<div class="col-sm-3">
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
							<?php
						}
						?>
						<hr style="border-top: 1px dashed #c1c1c1">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Keterangan</label>
					<div class="col-sm-9">
						<textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan"><?=$detail->keterangan?></textarea> 
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<input type="hidden" name="internal_pka_id" value="<?=$internal_pka_id?>">
				<input type="hidden" name="kka_id" value="<?=$kka_id?>">
				<input type="hidden" name="lampiran_id" value="<?=$lampiran_id?>">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-12">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Upload Dokumen Pendukung <i class="ion-ios-cloud-upload-outline"></i></button>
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