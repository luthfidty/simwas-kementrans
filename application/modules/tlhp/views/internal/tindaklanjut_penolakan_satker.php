<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="row">
					<div class="col-12">
						<table align="center" class="table table-bordered table-sm">
							<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
								<td colspan="3" align="center">Tindak Lanjut Hasil Pengawasan</td>
							</tr>
							<tr style="font-size: 14px;">
								<td valign="top" width="15%">Tanggal TL</td>
								<td align="center" valign="top" width="2%">:</td>
								<td colspan="4"><?=tanggal($result_tl->tanggal)?></td>
							</tr>
							<tr style="font-size: 14px;">
								<td valign="top" width="15%">Uraian TL</td>
								<td align="center" valign="top" width="2%">:</td>
								<td colspan="4"><?=$result_tl->deskripsi?></td>
							</tr>
							<tr style="font-size: 14px;">
								<td valign="top" width="15%">Tanggal Renaksi</td>
								<td align="center" valign="top" width="2%">:</td>
								<td colspan="4"><?=tanggal($result_tl->tanggal)?></td>
							</tr>
							<tr style="font-size: 14px;">
								<td valign="top" width="15%">Uraian Renaksi</td>
								<td align="center" valign="top" width="2%">:</td>
								<td colspan="4"><?=$result_tl->rencana_aksi?></td>
							</tr>
							<tr style="font-size: 14px;">
								<td valign="top" width="15%">Nilai TL</td>
								<td align="center" valign="top" width="2%">:</td>
								<td colspan="4"><b><i style="color: green;"><?=$result_tl->currency?></i> <?=rupiah($result_tl->nilai)?></b></td>
							</tr>
							<tr style="font-size: 14px;">
								<td valign="top" width="15%">Created By</td>
								<td align="center" valign="top" width="2%">:</td>
								<td colspan="4"><?=$result_tl->created_nama?></td>
							</tr>
						</table>
						<?php
						$j_pengurangan = 0;
						if (($header->nilai * 1) > 0 && $result_closing) 
						{
							$nilai_rekomendasi = $header->nilai * 1;
							$j_sesuai 		   = $result_closing->jumlah_sesuai * 1;
							$j_belum_sesuai    = $result_closing->jumlah_belum_sesuai * 1;
							$j_belum_tl 	   = $result_closing->jumlah_belum_tl * 1;
							$j_tidak_dapat_tl  = $result_closing->jumlah_tidak_dapat_tl * 1;

							$j_pengurangan     = $j_sesuai + $j_tidak_dapat_tl;

							if ($header->status_tl == 1) 
							{
								$status = 'Sesuai';
								$background = 'green';
								$color = 'white';
							}
							else if ($header->status_tl == 2) 
							{
								$status = 'Belum Sesuai';
								$background = 'orange';
								$color = 'black';
							}
							else if ($header->status_tl == 3) 
							{
								$status = 'Belum Di Tindakanjuti';
								$background = 'gray';
								$color = 'white';
							}
							else if ($header->status_tl == 4) 
							{
								$status = 'Tidak Dapat Di Tindaklanjuti';
								$background = 'red';
								$color = 'white';
							}
							else
							{
								$status = 'Belum Di Tindakanjuti';
								$background = 'gray';
								$color = 'white';
							}
							?>
							<div class="row">
								<div class="col-12">
									<table align="center" class="table table-bordered table-sm">
										<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
											<td colspan="5" align="center">Saldo Tindak Lanjut / Data Tindak Lanjut Sebelumnya</td>
										</tr>
										<tr style="font-size: 14px;font-weight: 800;">
											<td colspan="5" align="center"><b style="color: red;font-size: xx-large;">Rp. <?=rupiah($header->nilai - $j_pengurangan)?></b></td>
										</tr>
										<?php
										$total_nilai_tl = 0;
										$no_tl_closing = 1;
										foreach ($result as $row_closing) 
										{
											if ($row_closing->closing == 1) 
											{
												$total_nilai_tl += $row_closing->sesuai + $row_closing->tidak_dapat_tl;
												if ($row_closing->status_tl == 1) 
												{
													$status_closing = 'Sesuai';
													$background_closing = 'green';
													$color_closing = 'white';
												}
												else if ($row_closing->status_tl == 2) 
												{
													$status_closing = 'Belum Sesuai';
													$background_closing = 'orange';
													$color_closing = 'black';
												}
												else if ($row_closing->status_tl == 3) 
												{
													$status_closing = 'Belum Di Tindakanjuti';
													$background_closing = 'gray';
													$color_closing = 'black';
												}
												else if ($row_closing->status_tl == 4) 
												{
													$status_closing = 'Tidak Dapat Di Tindaklanjuti';
													$background_closing = 'red';
													$color_closing = 'white';
												}
												?>
												<tr style="font-size: 14px;">
													<td valign="top" width="1%" align="center"><?=$no_tl_closing++?>.</td>
													<td valign="top"><?=tanggal($row_closing->tanggal)?></td>
													<td valign="top" width="50%"><?=$row_closing->deskripsi?></td>
													<td valign="top" align="center" width="auto"><span class="badge" style="background: <?=$background_closing?>;color: <?=$color_closing?>;"><?=$status_closing?></span></td>
													<td align="right" valign="top" style="color: green;font-style: italic;">Rp. <?=rupiah($row_closing->sesuai + $row_closing->tidak_dapat_tl)?></td>
												</tr>
												<?php
											}
										}
										?>
										<tr style="font-size: 14px;font-weight: 800;">
											<td valign="top" colspan="4" align="center">Total Nilai TL</td>
											<td align="right" valign="top">Rp. <?=rupiah($total_nilai_tl)?></td>
										</tr>
									</table>
								</div>
								<div class="col-sm-6">
									<center>
										<h6><i class="fas fa-building mr-1" style="color: green;"></i> Penetapan Status Sekretaris Inspektorat</h6>
										<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
									</center>
									<?php
									if ($sekretaris) 
									{
										if ($sekretaris->status == 1) 
										{
											$status_ses = 'Sesuai';
											$background_ses = 'green';
											$color_ses = 'white';
										}
										else if ($sekretaris->status == 2) 
										{
											$status_ses = 'Belum Sesuai';
											$background_ses = 'orange';
											$color_ses = 'black';
										}
										else if ($sekretaris->status == 3) 
										{
											$status_ses = 'Belum Di Tindakanjuti';
											$background_ses = 'gray';
											$color_ses = 'black';
										}
										else if ($sekretaris->status == 4) 
										{
											$status_ses = 'Tidak Dapat Di Tindaklanjuti';
											$background_ses = 'red';
											$color_ses = 'white';
										}
										?>
										<table class="table table-bordered table-sm" style="font-size: 14px;">
											<tr>
												<td>Penetapan Status</td>
												<td width="1%">:</td>
												<td><span class="badge" style="background: <?=$background_ses?>;color: <?=$color_ses?>;"><?=$status_ses?></span></td>
											</tr>
											<tr>
												<td>Tanggal Penetapan Status</td>
												<td width="1%">:</td>
												<td><?=tanggal($sekretaris->tanggal)?></td>
											</tr>
											<tr>
												<td>Nilai Sesuai</td>
												<td width="1%">:</td>
												<td style="color: green;font-weight: 800;"><?=rupiah($sekretaris->sesuai)?></td>
											</tr>
											<tr>
												<td>Nilai Belum Sesuai</td>
												<td width="1%">:</td>
												<td style="color: orange;font-weight: 800;"><?=rupiah($sekretaris->belum_sesuai)?></td>
											</tr>
											<tr>
												<td>Nilai Belum TL</td>
												<td width="1%">:</td>
												<td style="color: gray;font-weight: 800;"><?=rupiah($sekretaris->belum_tl)?></td>
											</tr>
											<tr>
												<td>Nilai Tidak Dapat TL</td>
												<td width="1%">:</td>
												<td style="color: red;font-weight: 800;"><?=rupiah($sekretaris->tidak_dapat_tl)?></td>
											</tr>
										</table>
										<?php
									}
									else
									{
										?>
										<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Sekretaris Inspektorat</p>
										</div>
										<?php
									}
									?>
								</div>
								<div class="col-sm-6">
									<center>
										<h6><i class="fas fa-university mr-1" style="color: green;"></i> Penetapan Status Inspektorat</h6>
										<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
									</center>
									<?php
									if ($inspektorat) 
									{
										if ($inspektorat->status == 1) 
										{
											$status_ir = 'Sesuai';
											$background_ir = 'green';
											$color_ir = 'white';
										}
										else if ($inspektorat->status == 2) 
										{
											$status_ir = 'Belum Sesuai';
											$background_ir = 'orange';
											$color_ir = 'black';
										}
										else if ($inspektorat->status == 3) 
										{
											$status_ir = 'Belum Di Tindakanjuti';
											$background_ir = 'gray';
											$color_ir = 'black';
										}
										else if ($inspektorat->status == 4) 
										{
											$status_ir = 'Tidak Dapat Di Tindaklanjuti';
											$background_ir = 'red';
											$color_ir = 'white';
										}
										?>
										<table class="table table-bordered table-sm" style="font-size: 14px;">
											<tr>
												<td>Penetapan Status</td>
												<td width="1%">:</td>
												<td><span class="badge" style="background: <?=$background_ir?>;color: <?=$color_ir?>;"><?=$status_ir?></span></td>
											</tr>
											<tr>
												<td>Tanggal Penetapan Status</td>
												<td width="1%">:</td>
												<td><?=tanggal($inspektorat->tanggal)?></td>
											</tr>
											<tr>
												<td>Nilai Sesuai</td>
												<td width="1%">:</td>
												<td style="color: green;font-weight: 800;"><?=rupiah($inspektorat->sesuai)?></td>
											</tr>
											<tr>
												<td>Nilai Belum Sesuai</td>
												<td width="1%">:</td>
												<td style="color: orange;font-weight: 800;"><?=rupiah($inspektorat->belum_sesuai)?></td>
											</tr>
											<tr>
												<td>Nilai Belum TL</td>
												<td width="1%">:</td>
												<td style="color: gray;font-weight: 800;"><?=rupiah($inspektorat->belum_tl)?></td>
											</tr>
											<tr>
												<td>Nilai Tidak Dapat TL</td>
												<td width="1%">:</td>
												<td style="color: red;font-weight: 800;"><?=rupiah($inspektorat->tidak_dapat_tl)?></td>
											</tr>
										</table>
										<?php
									}
									else
									{
										?>
										<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Inspektorat</p>
										</div>
										<?php
									}
									?>
								</div>
								<div class="col-12">
									<div class="alert alert-info alert-dismissible" style="background: #c0ffec;text-align-last: center;margin: 0px;">
										<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
										<p style="font-size: 14px;color: #004773;"><i class="fas fa-info-circle"></i> Telah berhasil diajukan oleh <b><?=$result_tl->pengajuan_name?></b> tanggal <b><?=tanggal($result_tl->pengajuan_on)?></b> pukul <b><?=date('H:i',strtotime($result_tl->pengajuan_on))?></b></p>
										<p style="font-size: 14px;color: #004773;">
											<b>Status : </b>Sedang Menunggu Konfirmasi Satker
										</p>
										<?php
										if ($result_tl->pengajuan_keterangan != '') 
										{
											echo "<p style='font-size: 14px;color: #004773;'><b>Keterangan : </b>".$result_tl->pengajuan_keterangan."</p>";
										}
										?>
									</div>
								</div>
							</div>
							<?php
						}
						?>
						<hr style="border-top: 1px dashed #c1c1c1;">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-2 col-form-label">Alasan</label>
					<div class="col-sm-10">
						<textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Alasan Tidak Setuju" required></textarea> 
					</div>
				</div>
				<hr style="border-top: 1px dashed #c1c1c1;">
				<div class="form-group row">
					<label class="col-sm-12 col-form-label">Lampiran</label>
					<div class="col-sm-12">
						<div class="file-loading">
							<input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="rekomendasi_satker_id" value="<?=$rekomendasi_satker_id?>">
				<input type="hidden" name="tindaklanjut_id" value="<?=$tindaklanjut_id?>">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
						</div>
						<div class="col-lg-6">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-danger" name="submit" value="submit" style="width: 100%;"><i class="fa fa-times"></i> Tidak Setuju & Kembalikan</button>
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
	});
</script>