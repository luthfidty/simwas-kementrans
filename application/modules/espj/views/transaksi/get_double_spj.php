<style type="text/css">
	.badge-default {
		color: #3f51b5;
		background-color: #ffffff;
	}
</style>
<div class="modal fade ffRoboto" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body p-2">
				<table class="table table-sm table-bordered fs14" id="datatable" width="100%">
					<thead>
						<tr style="background: aliceblue;">
							<td align="center" class="tvalign">No.</td>
							<td align="center" class="tvalign">Nama</td>
							<td align="center" class="tvalign">Nomor ST</td>
							<td align="center" class="tvalign">Tanggal</td>
							<td align="center" class="tvalign">Status</td>
							<td align="center" class="tvalign">Biaya Transportasi</td>
							<td align="center" class="tvalign">Uang Harian</td>
							<td align="center" class="tvalign">Biaya Penginapan</td>
							<td align="center" class="tvalign">Uang Representasi</td>
							<td align="center" class="tvalign">Subtotal</td>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($result as $row) 
						{
							$transportasi  = $this->spj_model->sum_biaya_spj($row->spj_id, $row->id, 1);
							$harian        = $this->spj_model->sum_biaya_spj($row->spj_id, $row->id, 2);
							$penginapan    = $this->spj_model->sum_biaya_spj($row->spj_id, $row->id, 3);
							$representasi  = $this->spj_model->sum_biaya_spj($row->spj_id, $row->id, 4);
							$sub_total     = $transportasi->sub_total + $harian->sub_total + $penginapan->sub_total + $representasi->sub_total;

							$daftar_transportasi = $this->spj_model->get_biaya_spj($row->spj_id, $row->id, 1);
							$daftar_harian       = $this->spj_model->get_biaya_spj($row->spj_id, $row->id, 2);
							$daftar_penginapan   = $this->spj_model->get_biaya_spj($row->spj_id, $row->id, 3);
							$daftar_representasi = $this->spj_model->get_biaya_spj($row->spj_id, $row->id, 4);
							$daftar_uangmuka     = $this->spj_model->get_biaya_spj($row->spj_id, $row->id, 5);

							$exDate = explode(',', $row->date);

							if ($row->status_spj == '1') 
							{
								$status_spj       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
							}
							else if ($row->status_spj == '2') 
							{
								$status_spj       = '<i class="fa fa-check-circle"></i> Diterima PPK';
							}
							else if ($row->status_spj == '3') 
							{
								$status_spj       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
							}
							else if ($row->status_spj == '4') 
							{
								$status_spj       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
							}
							else if ($row->status_spj == '5') 
							{
								$status_spj       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
							}
							else if ($row->status_spj == '6') 
							{
								$status_spj       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
							}
							else if ($row->status_spj == '7') 
							{
								$status_spj       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
							}
							else 
							{
								$status_spj       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
							}
							?>
							<tr style="background: #3f51b5;" class="fcwhite">
								<td align="center" width="1%"><?=$no++?></td>
								<td width="15%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"><?=$row->nama?><?php if ($row->ttd == 1 && $row->ttd_img != '') { echo '<i class="fas fa-signature fw800 fs16 ml-1" title="Sudah Tanda Tangan" style="color: #ffc107;"></i>'; } ?></td>
								<td width="10%"><a href="<?=site_url()?>espj/transaksi/pengajuan_review/<?=base64_encode($row->internal_id)?>/<?=base64_encode($row->spj_id)?>" target="_blank" class="fw600" style="color: #31ff00;" title="Buka SPJ"><?=$row->nomor_st?></a></td>
								<td>
									<?php
									if ($exDate) 
									{
										for ($i=0; $i < COUNT($exDate); $i++) 
										{ 
											if (strpos($date, $exDate[$i]) !== false) 
											{
												$exClass = 'warning alert-danger';
											}
											else
											{
												$exClass = 'default';
											}
											?>
											<span class="badge badge-<?=$exClass?>"><?=$exDate[$i]?></span>
											<?php
										}
									}
									?>
								</td>
								<td align="center"><?=$status_spj?></td>
								<td align="right" width="8%"><?=rupiah($transportasi->sub_total)?></td>
								<td align="right" width="8%"><?=rupiah($harian->sub_total)?></td>
								<td align="right" width="8%"><?=rupiah($penginapan->sub_total)?></td>
								<td align="right" width="8%"><?=rupiah($representasi->sub_total)?></td>
								<td align="right" width="8%"><?=rupiah($sub_total)?></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td colspan="9" class="p-0">
									<table class="table table-sm table-bordered mb-0 fs14 fw200">
										<tbody>
											<tr style="background: #eee;" class="fw600">
												<td align="center" colspan="4"><b>JUDUL KEGIATAN</b></td>
											</tr>
											<tr>
												<td colspan="4"><?=$row->judul?></td>
											</tr>
											<tr style="background: #eee;" class="fw600">
												<td align="center" width="1%"><b>NO</b></td>
												<td align="center"><b>RINCIAN</b></td>
												<td align="center"><b>JUMLAH</b></td>
												<td align="center"><b>KETERANGAN</b></td>
											</tr>
											<?php
											$tdaftar_transportasi = 0;
											if ($daftar_transportasi) 
											{
												?>
												<tr class="fw600">
													<td>A.</td>
													<td colspan="3">BIAYA TRANSPORTASI</td>
												</tr>
												<?php
												$no = 1;
												foreach ($daftar_transportasi as $row_transportasi) 
												{
													$tdaftar_transportasi += $row_transportasi->total;
													?>
													<tr>
														<td align="center"><?=$no++?></td>
														<td><?=$row_transportasi->rincian?></td>
														<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row_transportasi->total)?></span></td>
														<td width="18%" align="center"><?=$row_transportasi->keterangan?></td>
													</tr>
													<?php
												}
											}
											?>
											<?php
											$tdaftar_harian = 0;
											if ($daftar_harian) 
											{
												?>
												<tr class="fw600">
													<td>B.</td>
													<td colspan="3">UANG HARIAN</td>
												</tr>
												<?php
												$no = 1;
												foreach ($daftar_harian as $row_harian) 
												{
													$tdaftar_harian += $row_harian->total;
													?>
													<tr>
														<td align="center"><?=$no++?></td>
														<td><span class="ml-1"><?=rupiah($row_harian->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah($row_harian->nominal)?> </td>
														<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row_harian->total)?></span></td>
														<td width="18%" align="center"><?=ucwords(strtolower($row_harian->kategori_spj))?> <?php if (trim($row_harian->keterangan) != '') { echo "(".$row_harian->keterangan.")"; } ?></td>
													</tr>
													<?php
												}
											}
											?>
											<?php
											$tdaftar_penginapan = 0;
											if ($daftar_penginapan) 
											{
												?>
												<tr class="fw600">
													<td>C.</td>
													<td colspan="3">BIAYA PENGINAPAN</td>
												</tr>
												<?php
												$no = 1;
												foreach ($daftar_penginapan as $row_penginapan) 
												{
													$tdaftar_penginapan += $row_penginapan->total;
													?>
													<tr>
														<td align="center"><?=$no++?></td>
														<td><span class="ml-1"><?=rupiah($row_penginapan->jumlah_hari)?></span> <span class="mr-1 ml-1">Malam</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah($row_penginapan->nominal)?></td>
														<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row_penginapan->total)?></span></td>
														<td width="18%" align="center"><?=$row_penginapan->keterangan?></td>
													</tr>
													<?php
												}
											}
											?>
											<?php
											$tdaftar_representasi = 0;
											if ($daftar_representasi) 
											{
												?>
												<tr class="fw600">
													<td>D.</td>
													<td colspan="3">UANG REPRESENTASI</td>
												</tr>
												<?php
												$no = 1;
												foreach ($daftar_representasi as $row_representasi) 
												{
													$tdaftar_representasi += $row_representasi->total;
													?>
													<tr>
														<td align="center"><?=$no++?></td>
														<td><span class="ml-1"><?=rupiah($row_representasi->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah($row_representasi->nominal)?></td>
														<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row_representasi->total)?></span></td>
														<td width="18%" align="center"><?=$row_representasi->keterangan?></td>
													</tr>
													<?php
												}
											}
											?>
											<?php
											$tdaftar_uangmuka = 0;
											if ($daftar_uangmuka && $uangmuka->sub_total > 0) 
											{
												?>
												<tr class="fw600">
													<td>E.</td>
													<td colspan="3">UANG MUKA (PANJER)</td>
												</tr>
												<?php
												$no = 1;
												foreach ($daftar_uangmuka as $row_uangmuka) 
												{
													$tdaftar_uangmuka += $row_uangmuka->total;
													?>
													<tr>
														<td align="center"><?=$no++?></td>
														<td><span class="ml-1"><?=$row_uangmuka->rincian?></span></td>
														<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;color: green;font-weight: 400;"><?=rupiah($row_uangmuka->total)?></span></td>
														<td width="18%" align="center" colspan="2"><?=$row_uangmuka->keterangan?></td>
													</tr>
													<?php
												}
											}
											?>
											<?php
											$grand_total = $tdaftar_transportasi + $tdaftar_harian + $tdaftar_penginapan + $tdaftar_representasi;
											?>
											<tr>
												<td>&nbsp;</td>
												<td>JUMLAH :</td>
												<td width="15%" class="fw600"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($grand_total)?></span></td>
												<td width="18%" align="center" colspan="2">&nbsp;</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<?php
						}
						?>
					</tbody>
				</table>
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-sm-12">
					<div class="row">
						<div class="col-sm-12 pl-1">
							<button type="button" class="btn btn-block btn-default" data-dismiss="modal">Close</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
		});
	});
</script>