<?php
if ($posisi_auditor == 1 || $this->auth->role_id() == 1) 
{
	$akses = '';
}
else
{
	$akses = 'disabled';
}
?>

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body row">
						<div class="col-sm-12">
							<div class="form-group row">
								<div class="col-12 mb-2">
									<div class="alert alert-warning alert-dismissible" style="font-size: 14px;background: #ffebb0;margin-bottom: 0px;">
										<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
										<h6><i class="icon fas fa-exclamation-triangle"></i> Informasi Surat Permintaan Akses</h6>
										<span style="color: grey;">Format template surat permintaan akses dapat di download disini <a href="<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_tanggapan_akses/<?=base64_encode($internal_id)?>" target="_blank" style="color: blue;"><i class="ion-android-attach"></i> Link Download</a></span>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6">
							<?php
							if ($detail1->file_pendukung == '0' || $detail1->file_pendukung == '') 
							{
								?>
								<div class="form-group row">
									<label class="col-sm-12 col-form-label">1. Lampiran SK Pengangkatan Kepala Satker</label>
									<div class="col-sm-12">
										<div class="input-group">
											<div class="custom-file">
												<input type="file" name="lampiran1" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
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
									<label class="col-sm-12 col-form-label">1. Lampiran SK Pengangkatan Kepala Satker</label>
									<div class="col-sm-12" style="align-self: center;">
										<i class="fa fa-file-alt" style="color: #dc3545;"></i> &nbsp;<a href="<?=base_url().'uploads/lampiran/'.$detail1->file_pendukung?>" target="_blank"><?=$detail1->file_pendukung?></a>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-4">
										<input id="ubah_lampiran1" type="checkbox" value="1" name="ubah_lampiran" /> Ubah Lampiran
									</div>
									<div class="col-sm-8" id="lampiran-space1" style="display: none;">
										<div class="input-group">
											<div class="custom-file">
												<input type="file" name="lampiran1" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
												<label class="custom-file-label" for="exampleInputFile">Choose file</label>
											</div>
										</div>
									</div>
								</div>
								<?php
							}
							?>
							
							<div class="form-group row">
								<label class="col-sm-3 col-form-label">Keterangan</label>
								<div class="col-sm-9">
									<textarea type="text" class="form-control" name="keterangan1" placeholder="Keterangan"><?=$detail1->keterangan?></textarea>
								</div>
							</div>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<div class="col-sm-12">
									<input type="hidden" name="lampiran1_id" id="lampiran1_id" value="<?=$detail1->id?>">
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="submit1" value="submit" class="btn btn-success" style="width: 100%;" <?=$akses?>>Upload SK Pengangkatan <i class="fa fa-upload"></i></button>
								</div>
							</div>
						</div>
						<div class="col-sm-6">
							<?php
							if ($detail2->file_pendukung == '0' || $detail2->file_pendukung == '') 
							{
								?>
								<div class="form-group row">
									<label class="col-sm-12 col-form-label">2. Surat Permintaan Akses Yang Di TTD Oleh Kepala Satker</label>
									<div class="col-sm-12">
										<div class="input-group">
											<div class="custom-file">
												<input type="file" name="lampiran2" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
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
									<label class="col-sm-12 col-form-label">2. Surat Permintaan Akses Yang Di TTD Oleh Kepala Satker</label>
									<div class="col-sm-12" style="align-self: center;">
										<i class="fa fa-file-alt" style="color: #dc3545;"></i> &nbsp;<a href="<?=base_url().'uploads/lampiran/'.$detail2->file_pendukung?>" target="_blank"><?=$detail2->file_pendukung?></a>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-4">
										<input id="ubah_lampiran2" type="checkbox" value="1" name="ubah_lampiran" /> Ubah Lampiran
									</div>
									<div class="col-sm-8" id="lampiran-space2" style="display: none;">
										<div class="input-group">
											<div class="custom-file">
												<input type="file" name="lampiran2" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
												<label class="custom-file-label" for="exampleInputFile">Choose file</label>
											</div>
										</div>
									</div>
								</div>
								<?php
							}
							?>
							
							<div class="form-group row">
								<label class="col-sm-3 col-form-label">Keterangan</label>
								<div class="col-sm-9">
									<textarea type="text" class="form-control" name="keterangan2" placeholder="Keterangan"><?=$detail2->keterangan?></textarea>
								</div>
							</div>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<div class="col-sm-12">
									<input type="hidden" name="lampiran2_id" id="lampiran2_id" value="<?=$detail2->id?>">
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="submit2" value="submit" class="btn btn-success" style="width: 100%;" <?=$akses?>>Upload Surat Permintaan Akses <i class="fa fa-upload"></i></button>
								</div>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group row mb-0">
								<div class="col-sm-12">
									<div class="card direct-chat direct-chat-primary">
										<div class="card-header">
											<h3 class="card-title"><i class="ion-ios-chatboxes-outline mr-1"></i> List Komentar</h3>
											<div class="card-tools">
												<span data-toggle="tooltip" title="3 New Messages" class="badge badge-primary"><?=$komentar->jumlah_komentar?></span>
												<button type="button" class="btn btn-tool" data-card-widget="collapse">
													<i class="fas fa-minus"></i>
												</button>
											</div>
										</div>
										<div class="card-body">
											<div class="direct-chat-messages" style="max-height: 250px;height: auto;">
												<?php
												if ($komentar_result) 
												{
													foreach ($komentar_result as $row) 
													{
														if ($row->created_by == $this->auth->user_id()) 
														{
															$position  = 'right';
															$position2 = 'right';
															$position3 = 'left';
														}
														else
														{
															$position  = '';
															$position2 = 'left';
															$position3 = 'right';
														}

														$exOn  = explode(" ", $row->created_on);
														$exJam = explode(":", $exOn[1]);

														if ($exJam[0] <= 12) 
														{
															$time_format = 'AM';
														}
														else
														{
															$time_format = 'PM';
														}

														if ($row->foto != '') 
														{
															$foto = $row->foto;
														}
														else
														{
															$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
														}

														if ($row->nama != '') 
														{
															$sender_name = $row->nama;
														}
														else
														{
															$sender_name = $row->display_name;
														}
														?>
														<div class="direct-chat-msg <?=$position?>">
															<div class="direct-chat-infos clearfix">
																<span class="direct-chat-name float-<?=$position2?>"><?=$sender_name?></span>
																<span class="direct-chat-timestamp float-<?=$position3?>"><?=tanggal($row->created_on)?> <?=$exJam[0]?> : <?=$exJam[1]?> <?=$time_format?></span>
															</div>
															<img class="direct-chat-img" src="<?=$foto?>" alt="message user image">
															<div class="direct-chat-text">
																<?=$row->message?>
															</div>
														</div>
														<?php
													}
												}
												else
												{
													?>
													<center>
														<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data komentar tidak tersedia :(</h6>
													</center>
													<?php
												}
												?>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="form-group row">
								<label class="col-sm-2 col-form-label">Isi Komentar :</label>
								<div class="col-sm-12">
									<textarea type="text" rows="4" class="form-control" name="komentar" id="komentar" placeholder="Komentar"></textarea>
								</div>
							</div>
							<div class="form-group row">
								<div class="col-sm-6">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
								</div>
								<div class="col-sm-6">
									<input type="hidden" name="internal_id" id="internal_id" value="<?=$internal_id?>">
									<button type="submit" name="kirim_komentar" value="submit" class="btn btn-primary" style="width: 100%;">Kirim Komentar <i class="ion-android-send"></i></button>
								</div>
							</div>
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

		$('#ubah_lampiran1').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#lampiran-space1').show();
			} 
			else{
				$('#lampiran-space1').hide();
			}
		});

		$('#ubah_lampiran2').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#lampiran-space2').show();
			} 
			else{
				$('#lampiran-space2').hide();
			}
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($internal_id)?>/?tabs=tanggapan");
		});
	});
</script>
