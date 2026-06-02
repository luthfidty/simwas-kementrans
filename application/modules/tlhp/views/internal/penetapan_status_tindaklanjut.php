<style type="text/css">
	.btn-secondary:not(:disabled):not(.disabled).active, .btn-secondary:not(:disabled):not(.disabled):active, .show>.btn-secondary.dropdown-toggle {
		color: #fff;
		background-color: #001f3f;
		border-color: #001f3f;
	}

	.btn-secondary {
		color: #fff;
		background-color: #c5c5c5;
		color: #001f3f;
		border-color: #ababab;
		border-radius: 5px !important;
		box-shadow: none;
	}

	.btn-group, .btn-group-vertical {
		position: relative;
		display: -ms-inline-flexbox;
		display: grid;
		vertical-align: middle;
	}
</style>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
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
								<div class="col-4">
									<table align="center" class="table table-bordered table-sm" style="font-size: 14px;">
										<tr style="background: #dee2e6;font-weight: 800;">
											<td colspan="5" align="center">Penetapan Status Tindak Lanjut Saat Ini</td>
										</tr>
										<tr>
											<td>Penetapan Status</td>
											<td width="1%">:</td>
											<td><span class="badge" style="background: <?=$background?>;color: <?=$color?>;"><?=$status?></span></td>
										</tr>
										<tr>
											<td>Nilai Sesuai</td>
											<td width="1%">:</td>
											<td><?=rupiah($header->sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum Sesuai</td>
											<td width="1%">:</td>
											<td><?=rupiah($header->belum_sesuai)?></td>
										</tr>
										<tr>
											<td>Nilai Belum TL</td>
											<td width="1%">:</td>
											<td><?=rupiah($header->belum_tl)?></td>
										</tr>
										<tr>
											<td>Nilai Tidak Dapat TL</td>
											<td width="1%">:</td>
											<td><?=rupiah($header->tidak_dapat_tl)?></td>
										</tr>
									</table>
								</div>
								<div class="col-8">
									<table class="table table-bordered table-sm" style="font-size: 14px;">
										<tr style="background: #dee2e6;font-weight: 800;">
											<td colspan="3" align="center">Daftar Lampiran / File Pendukung</td>
										</tr>
										<?php
										if ($lampiran) 
										{
											$no_lampiran = 1;
											foreach ($lampiran as $row_lampiran) 
											{
												?>
												<tr>
													<td width="1%" align="center"><?=$no_lampiran++?></td>
													<td width="30%">
														<i style="color:grey;font-size:14px" class="ion-android-person mr-1"> Upload by <?=$row_lampiran->nama?></i>
														<br>
														<i style="color:green;font-size:14px" class="ion-calendar mr-1"><b> On</b> <?=$row_lampiran->created_on?></i>
													</td>
													<td>
														<i style="color:grey;font-size:14px" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_lampiran->file_pendukung?>" target="_blank"><?=$row_lampiran->file_pendukung?></a></i>
														<br>
														<i style="color:grey;font-size:14px"><b>Keterangan</b> : <?=$row_lampiran->keterangan?></i>
													</td>
												</tr>
												<?php
											}
										}
										else
										{
											?>
											<tr>
												<td colspan="3" align="center">
													<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;">
														<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
														<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Lampiran Belum Tersedia</p>
													</div>
												</td>
											</tr>
											<?php
										}
										?>
									</table>
								</div>
							</div>
							<?php
						}
						?>
						<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px;">
					</div>
					<?php
					if ($detail) 
					{
						$nilai_sesuai = $detail->sesuai * 1;
						$nilai_belum_sesuai = $detail->belum_sesuai * 1;
					}
					else
					{
						$nilai_sesuai = $result_tl->nilai * 1;
						$nilai_belum_sesuai = ($header->belum_tl * 1) - $nilai_sesuai;
					}
					?>
					<div class="col-sm-6">
						<center style="margin-bottom: 13px;">
							<h6><i class="ion-social-usd mr-1" style="color: green;"></i> Klasifikasi Nilai</h6>
							<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
						</center>
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Sesuai</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="sesuai" id="sesuai" value="<?=$nilai_sesuai?>" placeholder="Nilai Sesuai" required>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Belum Sesuai</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="belum_sesuai" id="belum_sesuai" value="<?=$nilai_belum_sesuai * 1?>" placeholder="Nilai Belum Sesuai" required>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Belum TL</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="belum_tl" id="belum_tl" value="<?=$detail->belum_tl * 1?>" placeholder="Nilai Belum TL" required>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Tidak Dapat TL</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="tidak_dapat_tl" id="tidak_dapat_tl" value="<?=$detail->tidak_dapat_tl * 1?>" placeholder="Nilai Tidak Dapat TL" required>
							</div>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="col-12">
							<center>
								<h6><i class="fa fa-tasks mr-1" style="color: green;"></i> Klasifikasi Status TL</h6>
								<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
							</center>
						</div>
						<div class="form-group row">
							<div class="col-sm-12">
								<div class="btn-group btn-group-toggle" data-toggle="buttons">
									<?php
									if ($detail) 
									{
										if ($detail->status == 1) 
										{
											$active_1 = 'active';
											$active_2 = '';
											$active_3 = '';
											$active_4 = '';
										}
										else if ($detail->status == 2) 
										{
											$active_2 = 'active';
											$active_1 = '';
											$active_3 = '';
											$active_4 = '';
										}
										else if ($detail->status == 3) 
										{
											$active_3 = 'active';
											$active_1 = '';
											$active_2 = '';
											$active_4 = '';
										}
										else if ($detail->status == 4) 
										{
											$active_4 = 'active';
											$active_1 = '';
											$active_2 = '';
											$active_3 = '';
										}
										else
										{
											$active_1 = '';
											$active_2 = '';
											$active_3 = '';
											$active_4 = '';
										}
									}
									else
									{
										$active_1 = '';
										$active_2 = '';
										$active_3 = '';
										$active_4 = '';
									}
									?>
									<label class="btn btn-secondary <?=$active_1?> action-status" id="status-1" style="margin: 5px;">
										<input type="radio" name="options" autocomplete="off" checked=""> Sesuai
									</label>
									<label class="btn btn-secondary <?=$active_2?> action-status" id="status-2" style="margin: 5px;">
										<input type="radio" name="options" autocomplete="off"> Belum Sesuai
									</label>
									<label class="btn btn-secondary <?=$active_3?> action-status" id="status-3" style="margin: 5px;">
										<input type="radio" name="options" autocomplete="off"> Belum Di Tindaklanjuti
									</label>
									<label class="btn btn-secondary <?=$active_4?> action-status" id="status-4" style="margin: 5px;">
										<input type="radio" name="options" autocomplete="off"> Tidak Dapat Di Tindaklanjuti
									</label>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1;margin-top: -7px;">
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Tanggal Penetapan</label>
							<div class="col-sm-7">
								<div class="input-group date" id="tanggal_penetapan_status" data-target-input="nearest">
									<input type="text" value="<?=$tanggal_penetapan_status?>" name="tanggal" class="form-control datetimepicker-input" data-target="#tanggal_penetapan_status" />
									<div class="input-group-append" data-target="#tanggal_penetapan_status" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<?php
				if ($detail) 
				{
					?>
					<input type="hidden" name="status" id="status" value="<?=$detail->status?>">
					<input type="hidden" name="inspektorat_id" value="<?=$detail->inspektorat_id?>">
					<input type="hidden" name="internal_id" value="<?=$detail->internal_id?>">
					<input type="hidden" name="internal_tlhp_id" value="<?=$detail->internal_tlhp_id?>">
					<input type="hidden" name="internal_tlhp_temuan_id" value="<?=$detail->internal_tlhp_temuan_id?>">
					<input type="hidden" name="internal_tlhp_rekomendasi_id" value="<?=$detail->internal_tlhp_rekomendasi_id?>">
					<input type="hidden" name="internal_tlhp_tindaklanjut_id" value="<?=$detail->internal_tlhp_tindaklanjut_id?>">
					<input type="hidden" name="id" value="<?=$detail->id?>">
					<div class="col-lg-12">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
							</div>
							<div class="col-lg-6">
								<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Ubah Penetapan Status <i class="fa fa-pencil-alt"></i></button>
							</div>
						</div>
					</div>
					<?php
				}
				else
				{
					?>
					<input type="hidden" name="status" id="status" value="0">
					<input type="hidden" name="inspektorat_id" value="<?=$inspektorat_id?>">
					<input type="hidden" name="internal_id" value="<?=$internal_id?>">
					<input type="hidden" name="internal_tlhp_id" value="<?=$internal_tlhp_id?>">
					<input type="hidden" name="internal_tlhp_temuan_id" value="<?=$internal_tlhp_temuan_id?>">
					<input type="hidden" name="internal_tlhp_rekomendasi_id" value="<?=$internal_tlhp_rekomendasi_id?>">
					<input type="hidden" name="internal_tlhp_tindaklanjut_id" value="<?=$internal_tlhp_tindaklanjut_id?>">
					<input type="hidden" name="id" value="">
					<div class="col-lg-12">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
							</div>
							<div class="col-lg-6">
								<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Tetapkan Status <i class="fa fa-check"></i></button>
							</div>
						</div>
					</div>
					<?php
				}
				?>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	

		$('input[type="text"]').setMask();

		$('.action-status').bind('click', function(e) {
			var currentId    = $(this).attr('id');
			var res          = currentId.substr(7, currentId.length);
			$("#status").val(res);
		});

		$('#tanggal_penetapan_status').datetimepicker({
			format: 'Y-MM-DD'
		});
	});
</script>