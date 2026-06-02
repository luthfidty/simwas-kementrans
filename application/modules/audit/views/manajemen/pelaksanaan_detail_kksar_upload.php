<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<?php
						if ($kksar->file_pendukung == "0" || $kksar->file_pendukung == "") 
						{
							?>
							<div class="form-group row">
								<label class="col-sm-2 col-form-label">Lampiran</label>
								<div class="col-sm-6">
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
								<div class="col-sm-6" style="align-self: center;">
									<i class="fa fa-file-alt" style="color: #dc3545;"></i> &nbsp;<a href="<?=base_url().'uploads/lampiran/'.$kksar->file_pendukung?>" target="_blank"><?=$kksar->file_pendukung?></a>
								</div>
							</div>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<label class="col-sm-2 col-form-label">&nbsp;</label>
								<div class="col-sm-2">
									<input id="ubah_lampiran" type="checkbox" value="1" name="ubah_lampiran" /> Ubah Lampiran
								</div>
								<div class="col-sm-8" id="lampiran-space" style="display: none;">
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
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Keterangan</label>
							<div class="col-sm-6">
								<textarea type="text" class="form-control" name="keterangan" placeholder="Keterangan"><?=$kksar->keterangan?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<?php
							if ($kksar->status == 0 || $kksar->status == 3 || $kksar->status == 5 || $kksar->status == 7) 
							{
								?>
								<div class="col-sm-6">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
								</div>
								<div class="col-sm-6">
									<input type="hidden" name="internal_id" id="internal_id" value="<?=$internal_id?>">
									<input type="hidden" name="kksar_id" id="kksar_id" value="<?=$kksar->id?>">
									<input type="hidden" name="kategori" id="kategori" value="<?=$kksar_kategori?>">
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="submit" value="submit" class="btn btn-primary" style="width: 100%;">Upload <i class="fa fa-upload"></i></button>
								</div>
								<?php
							}
							else
							{
								?>
								<div class="col-sm-12">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;border-color: #b9b9b9;font-weight: 800;color: #5f5f5f;background-image: -webkit-linear-gradient(top,#ffffff,#c7c7c7);"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
								</div>
								<?php
							}
							?>
						</div>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	$(document).ready(function(){
		bsCustomFileInput.init();
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('#ubah_lampiran').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#lampiran-space').show();
			} 
			else{
				$('#lampiran-space').hide();
			}
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($internal_id)?>");
		});
	});
</script>
