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
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<?php
						if ($header->tipe_id != 5) 
						{
							if ($header->pelaksana_id != 1) 
							{
								if ($kategori == 'LAPORAN PENUGASAN') 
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
							}
						}
						?>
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
									<i class="ion-android-attach mr-2"></i> &nbsp;<a href="<?=base_url().'uploads/lampiran/'.$detail->file_pendukung?>" target="_blank" style="color: blue;"><?=$detail->file_pendukung?></a>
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
					<label class="col-sm-3 col-form-label">Tanggal Upload</label>
					<div class="col-sm-4">
						<div class="input-group date" id="tanggal_upload" data-target-input="nearest">
							<input type="text" value="<?php if ($detail->modified_on != '') { echo date('Y-m-d', strtotime($detail->modified_on)); } else if ($detail->created_on != '') { echo date('Y-m-d', strtotime($detail->created_on)); } else { echo ''; } ?>" name="tanggal_upload" class="form-control datetimepicker-input" data-target="#tanggal_upload" placeholder="Tanggal Upload"/>
							<div class="input-group-append" data-target="#tanggal_upload" data-toggle="datetimepicker">
								<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
							</div>
						</div>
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
				<input type="hidden" name="pelaksana_id" value="<?=$header->pelaksana_id?>">
				<input type="hidden" name="kategori" value="<?=$kategori?>">
				<input type="hidden" name="jenis" value="<?=$jenis?>">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<input type="hidden" name="id" value="<?=$id?>">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-12">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Upload Lampiran <i class="ion-ios-cloud-upload-outline"></i></button>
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

		$('#lhp_tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_upload').datetimepicker({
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
	});
</script>