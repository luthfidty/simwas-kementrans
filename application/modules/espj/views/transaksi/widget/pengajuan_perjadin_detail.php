<table class="table table-sm table-bordered mb-0 fs14" id="tb-detail">
	<tr style="background: #eee;" class="fw600">
		<td align="center" colspan="5"><b>INFO PENGAJUAN SPJ a.n <?=strtoupper($detail_pelaksana->nama)?> - <span class="fw800 fcorange"><?=$header->kode_pengajuan?></span></b></td>
	</tr>
	<tr>
		<td colspan="5" class="p-0">
			<table class="table table-bordered mb-0">
				<tr>
					<td width="20%">Jenis Angkutan</td>
					<td width="1%">:</td>
					<td><?=$detail_pelaksana->angkutan?></td>
				</tr>
				<tr>
					<td width="20%">Tanggal Pelaksanaan</td>
					<td width="1%">:</td>
					<td>
						<?=$tanggal_pelaksanaan_tugas?> <?php if ($detail_pelaksana->date == null) { echo "(0 Hari)"; } else { echo "(<b class='fw800 fcgreen open-tanggal' id='".$detail_pelaksana->id."' title='Klik untuk melihat rincian'>".COUNT(explode(',', $detail_pelaksana->date))." Hari</b>)"; } ?>
						<div id="space-<?=$detail_pelaksana->id?>" style="display: none;">
							<span><b>Rincian Tanggal</b> : <i>(<?=$detail_pelaksana->date?>)</i></span>
						</div>
					</td>
				</tr>
				<tr>
					<td width="20%">Lokasi Tujuan</td>
					<td width="1%">:</td>
					<td>
						<?php
						if ($detail->jenis_perjadin == 1)
						{
							?>
							<i class="fa fa-map-marker fcred mr-1"></i><?=$detail_pelaksana->negara_nama?>
							<?php
						}
						else
						{
							?>
							<i class="fa fa-map-marker fcred mr-1"></i><?=$detail_pelaksana->provinsi?><?php if ($detail_pelaksana->kabkota != '') { echo ", ".$detail_pelaksana->kabkota; } ?>
							<?php
						}
						?>
					</td>
				</tr>
				<tr>
					<td width="20%">Visum</td>
					<td width="1%">:</td>
					<td>
						<?php
						if ($lampiran_visum)
						{
							foreach ($lampiran_visum as $row_visum)
							{
								?>
								<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_visum->file_pendukung?>" target="_blank" style="display: block;">
									<i class="fa fa-vimeo"></i> <?=$row_visum->file_pendukung?>
									<?php
									if (trim($row_visum->keterangan) != '')
									{
										echo '<span class="fcgrey">(<i>'.$row_visum->keterangan.'</i>)</span>';
									}
									?>
								</a>
								<?php
							}
						}
						else
						{
							echo '<i class="fcgrey"><i class="fa fa-info-circle"></i> Belum ada Visum</i>';
						}
						?>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr style="background: #eee;" class="fw600">
		<td align="center" width="1%"><b>NO</b></td>
		<td align="center"><b>RINCIAN</b></td>
		<td align="center"><b>JUMLAH</b></td>
		<td align="center"><b>KETERANGAN</b></td>
		<?php
		if ($header->status == 5 && $akses_bendahara || $header->status == 5 && $this->auth->role_id() == 5 || $header->status == 5 && $this->auth->role_id() == 14)
		{
			?>
			<td align="center"><i class="fa fa-check fcgreen"></i></td>
			<?php
		}
		?>
	</tr>
	<?php
	$tdaftar_transportasi = 0;
	if ($daftar_transportasi)
	{
		?>
		<tr class="fw600">
			<td>A.</td>
			<td colspan="3">BIAYA TRANSPORTASI</td>
			<?php
			if ($header->status == 5 && $akses_bendahara || $header->status == 5 && $this->auth->role_id() == 5 || $header->status == 5 && $this->auth->role_id() == 14)
			{
				?>
				<td align="center"><input type="checkbox" value="1" class="form-control cb-transportasi cb-transportasi-all-<?=$detail_pelaksana->id?>" id="<?=$detail_pelaksana->id?>" style="width: 17px;height: 17px;cursor: pointer;" <?php if (!$cek_transportasi_bayar) { echo "checked"; } ?>></td>
				<?php
			}
			?>
		</tr>
		<?php
		$no = 1;
		foreach ($daftar_transportasi as $row_transportasi)
		{
			$tdaftar_transportasi += $row_transportasi->total;
			$lampiran_transportasi = $this->spj_model->get_bukti_spj_pelaksana_detail($row_transportasi->id);
			?>
			<tr data-toggle="collapse" data-target="#tr-lampiran-<?=$row_transportasi->id?>" aria-expanded="false" aria-controls="tr-lampiran-<?=$row_transportasi->id?>" class="accordion-toggle">
				<td align="center"><?=$no++?></td>
				<td><?=$row_transportasi->rincian?> <?php if ($lampiran_transportasi) { echo '<span class="badge badge-warning">'.COUNT($lampiran_transportasi).' Lampiran</span>'; } ?> <?php if ($header->status == 5 && $row_transportasi->bayar == 1) { echo '<i class="fa fa-check fcgreen"></i>'; } ?></td>
				<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($row_transportasi->total)?></span></td>
				<td width="18%" align="center"><?=$row_transportasi->keterangan?></td>
				<?php
				if ($header->status == 5 && $akses_bendahara || $header->status == 5 && $this->auth->role_id() == 5 || $header->status == 5 && $this->auth->role_id() == 14)
				{
					?>
					<td align="center"><input type="checkbox" value="1" class="form-control cb-rinci-transportasi cb-rinci-transportasi-<?=$detail_pelaksana->id?>" id="<?=$detail_pelaksana->id?>-<?=$row_transportasi->id?>" style="width: 17px;height: 17px;cursor: pointer;" <?php if ($row_transportasi->bayar == 1) { echo"checked"; } ?>></td>
					<?php
				}
				?>
			</tr>
			<?php
			if ($lampiran_transportasi)
			{
				?>
				<tr>
					<td class="hiddenRow" colspan="5">
						<div class="accordian-body collapse" id="tr-lampiran-<?=$row_transportasi->id?>" data-parent="#tb-detail">
							<ul class="mb-0 pl-4">
								<?php
								foreach ($lampiran_transportasi as $row_lampiran_transportasi)
								{
									?>
									<li class="bukti-spj">
										<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_lampiran_transportasi->file_pendukung?>" target="_blank">
											<?=$row_lampiran_transportasi->file_pendukung?>
											<?php
											if (trim($row_lampiran_transportasi->keterangan) != '')
											{
												echo '<span class="fcgrey">(<i>'.$row_lampiran_transportasi->keterangan.'</i>)</span>';
											}
											?>
										</a>
									</li>
									<?php
								}
								?>
							</ul>
						</div>
					</td>
					<td class="dnone"></td>
					<td class="dnone"></td>
					<td class="dnone"></td>
				</tr>
				<?php
			}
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
			<?php
			if ($header->status == 5 && $akses_bendahara || $header->status == 5 && $this->auth->role_id() == 5 || $header->status == 5 && $this->auth->role_id() == 14)
			{
				?>
				<td align="center"><input type="checkbox" value="1" class="form-control cb-harian cb-harian-all-<?=$detail_pelaksana->id?>" id="<?=$detail_pelaksana->id?>" style="width: 17px;height: 17px;cursor: pointer;" <?php if (!$cek_harian_bayar) { echo "checked"; } ?>></td>
				<?php
			}
			?>
		</tr>
		<?php
		$no = 1;
		foreach ($daftar_harian as $row_harian)
		{
			$tdaftar_harian += $row_harian->total;
			$lampiran_harian = $this->spj_model->get_bukti_spj_pelaksana_detail($row_harian->id);
			?>
			<tr data-toggle="collapse" data-target="#tr-lampiran-<?=$row_harian->id?>" aria-expanded="false" aria-controls="tr-lampiran-<?=$row_harian->id?>" class="accordion-toggle">
				<td align="center"><?=$no++?></td>
				<td><span class="ml-1"><?=rupiah2($row_harian->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row_harian->nominal)?> <?php if ($lampiran_harian) { echo '<span class="badge badge-warning">'.COUNT($lampiran_harian).' Lampiran</span>'; } ?> <?php if ($header->status == 5 && $row_harian->bayar == 1) { echo '<i class="fa fa-check fcgreen"></i>'; } ?></td>
				<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($row_harian->total)?></span></td>
				<td width="18%" align="center"><?=ucwords(strtolower($row_harian->kategori_spj))?> <?php if (trim($row_harian->keterangan) != '') { echo "(".$row_harian->keterangan.")"; } ?></td>
				<?php
				if ($header->status == 5 && $akses_bendahara || $header->status == 5 && $this->auth->role_id() == 5 || $header->status == 5 && $this->auth->role_id() == 14)
				{
					?>
					<td align="center"><input type="checkbox" value="1" class="form-control cb-rinci-harian cb-rinci-harian-<?=$detail_pelaksana->id?>" id="<?=$detail_pelaksana->id?>-<?=$row_harian->id?>" style="width: 17px;height: 17px;cursor: pointer;" <?php if ($row_harian->bayar == 1) { echo"checked"; } ?>></td>
					<?php
				}
				?>
			</tr>
			<?php
			if ($lampiran_harian)
			{
				?>
				<tr>
					<td class="hiddenRow" colspan="5">
						<div class="accordian-body collapse" id="tr-lampiran-<?=$row_harian->id?>" data-parent="#tb-detail">
							<ul class="mb-0 pl-4">
								<?php
								foreach ($lampiran_harian as $row_lampiran_harian)
								{
									?>
									<li class="bukti-spj">
										<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_lampiran_harian->file_pendukung?>" target="_blank">
											<?=$row_lampiran_harian->file_pendukung?>
											<?php
											if (trim($row_lampiran_harian->keterangan) != '')
											{
												echo '<span class="fcgrey">(<i>'.$row_lampiran_harian->keterangan.'</i>)</span>';
											}
											?>
										</a>
									</li>
									<?php
								}
								?>
							</ul>
						</div>
					</td>
					<td class="dnone"></td>
					<td class="dnone"></td>
					<td class="dnone"></td>
				</tr>
				<?php
			}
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
			<?php
			if ($header->status == 5 && $akses_bendahara || $header->status == 5 && $this->auth->role_id() == 5 || $header->status == 5 && $this->auth->role_id() == 14)
			{
				?>
				<td align="center"><input type="checkbox" value="1" class="form-control cb-penginapan cb-penginapan-all-<?=$detail_pelaksana->id?>" id="<?=$detail_pelaksana->id?>" style="width: 17px;height: 17px;cursor: pointer;" <?php if (!$cek_penginapan_bayar) { echo "checked"; } ?>></td>
				<?php
			}
			?>
		</tr>
		<?php
		$no = 1;
		foreach ($daftar_penginapan as $row_penginapan)
		{
			$tdaftar_penginapan += $row_penginapan->total;
			$lampiran_penginapan = $this->spj_model->get_bukti_spj_pelaksana_detail($row_penginapan->id);
			?>
			<tr data-toggle="collapse" data-target="#tr-lampiran-<?=$row_penginapan->id?>" aria-expanded="false" aria-controls="tr-lampiran-<?=$row_penginapan->id?>" class="accordion-toggle">
				<td align="center"><?=$no++?></td>
				<td><span class="ml-1"><?=rupiah2($row_penginapan->jumlah_hari)?></span> <span class="mr-1 ml-1">Malam</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row_penginapan->nominal)?> <?php if ($lampiran_penginapan) { echo '<span class="badge badge-warning">'.COUNT($lampiran_penginapan).' Lampiran</span>'; } ?> <?php if ($header->status == 5 && $row_penginapan->bayar == 1) { echo '<i class="fa fa-check fcgreen"></i>'; } ?></td>
				<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($row_penginapan->total)?></span></td>
				<td width="18%" align="center"><?=$row_penginapan->keterangan?></td>
				<?php
				if ($header->status == 5 && $akses_bendahara || $header->status == 5 && $this->auth->role_id() == 5 || $header->status == 5 && $this->auth->role_id() == 14)
				{
					?>
					<td align="center"><input type="checkbox" value="1" class="form-control cb-rinci-penginapan cb-rinci-penginapan-<?=$detail_pelaksana->id?>" id="<?=$detail_pelaksana->id?>-<?=$row_penginapan->id?>" style="width: 17px;height: 17px;cursor: pointer;" <?php if ($row_penginapan->bayar == 1) { echo"checked"; } ?>></td>
					<?php
				}
				?>
			</tr>
			<?php
			if ($lampiran_penginapan)
			{
				?>
				<tr>
					<td class="hiddenRow" colspan="5">
						<div class="accordian-body collapse" id="tr-lampiran-<?=$row_penginapan->id?>" data-parent="#tb-detail">
							<ul class="mb-0 pl-4">
								<?php
								foreach ($lampiran_penginapan as $row_lampiran_penginapan)
								{
									?>
									<li class="bukti-spj">
										<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_lampiran_penginapan->file_pendukung?>" target="_blank">
											<?=$row_lampiran_penginapan->file_pendukung?>
											<?php
											if (trim($row_lampiran_penginapan->keterangan) != '')
											{
												echo '<span class="fcgrey">(<i>'.$row_lampiran_penginapan->keterangan.'</i>)</span>';
											}
											?>
										</a>
									</li>
									<?php
								}
								?>
							</ul>
						</div>
					</td>
					<td class="dnone"></td>
					<td class="dnone"></td>
					<td class="dnone"></td>
				</tr>
				<?php
			}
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
			<?php
			if ($header->status == 5 && $akses_bendahara || $header->status == 5 && $this->auth->role_id() == 5 || $header->status == 5 && $this->auth->role_id() == 14)
			{
				?>
				<td align="center"><input type="checkbox" value="1" class="form-control cb-representasi cb-representasi-all-<?=$detail_pelaksana->id?>" id="<?=$detail_pelaksana->id?>" style="width: 17px;height: 17px;cursor: pointer;" <?php if (!$cek_representasi_bayar) { echo "checked"; } ?>></td>
				<?php
			}
			?>
		</tr>
		<?php
		$no = 1;
		foreach ($daftar_representasi as $row_representasi)
		{
			$tdaftar_representasi += $row_representasi->total;
			$lampiran_representasi = $this->spj_model->get_bukti_spj_pelaksana_detail($row_representasi->id);
			?>
			<tr data-toggle="collapse" data-target="#tr-lampiran-<?=$row_representasi->id?>" aria-expanded="false" aria-controls="tr-lampiran-<?=$row_representasi->id?>" class="accordion-toggle">
				<td align="center"><?=$no++?></td>
				<td><span class="ml-1"><?=rupiah2($row_representasi->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row_representasi->nominal)?> <?php if ($lampiran_representasi) { echo '<span class="badge badge-warning">'.COUNT($lampiran_representasi).' Lampiran</span>'; } ?> <?php if ($header->status == 5 && $row_representasi->bayar == 1) { echo '<i class="fa fa-check fcgreen"></i>'; } ?></td>
				<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($row_representasi->total)?></span></td>
				<td width="18%" align="center"><?=$row_representasi->keterangan?></td>
				<?php
				if ($header->status == 5 && $akses_bendahara || $header->status == 5 && $this->auth->role_id() == 5 || $header->status == 5 && $this->auth->role_id() == 14)
				{
					?>
					<td align="center"><input type="checkbox" value="1" class="form-control cb-rinci-representasi cb-rinci-representasi-<?=$detail_pelaksana->id?>" id="<?=$detail_pelaksana->id?>-<?=$row_representasi->id?>" style="width: 17px;height: 17px;cursor: pointer;" <?php if ($row_representasi->bayar == 1) { echo"checked"; } ?>></td>
					<?php
				}
				?>
			</tr>
			<?php
			if ($lampiran_representasi)
			{
				?>
				<tr>
					<td class="hiddenRow" colspan="5">
						<div class="accordian-body collapse" id="tr-lampiran-<?=$row_representasi->id?>" data-parent="#tb-detail">
							<ul class="mb-0 pl-4">
								<?php
								foreach ($lampiran_representasi as $row_lampiran_representasi)
								{
									?>
									<li class="bukti-spj">
										<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_lampiran_representasi->file_pendukung?>" target="_blank">
											<?=$row_lampiran_representasi->file_pendukung?>
											<?php
											if (trim($row_lampiran_representasi->keterangan) != '')
											{
												echo '<span class="fcgrey">(<i>'.$row_lampiran_representasi->keterangan.'</i>)</span>';
											}
											?>
										</a>
									</li>
									<?php
								}
								?>
							</ul>
						</div>
					</td>
					<td class="dnone"></td>
					<td class="dnone"></td>
					<td class="dnone"></td>
				</tr>
				<?php
			}
		}
	}
	?>
	<?php
	$tdaftar_uangmuka = 0;
	if ($daftar_uangmuka)
	{
		?>
		<tr class="fw600">
			<td>E.</td>
			<td colspan="4">UANG MUKA (PANJER)</td>
		</tr>
		<?php
		$no = 1;
		foreach ($daftar_uangmuka as $row_uangmuka)
		{
			$tdaftar_uangmuka += $row_uangmuka->total;
			$lampiran_uangmuka = $this->spj_model->get_bukti_spj_pelaksana_detail($row_uangmuka->id);
			?>
			<tr data-toggle="collapse" data-target="#tr-lampiran-<?=$row_uangmuka->id?>" aria-expanded="false" aria-controls="tr-lampiran-<?=$row_uangmuka->id?>" class="accordion-toggle">
				<td align="center"><?=$no++?></td>
				<td><span class="ml-1"><?=$row_uangmuka->rincian?> <?php if ($lampiran_uangmuka) { echo '<span class="badge badge-warning">'.COUNT($lampiran_uangmuka).' Lampiran</span>'; } ?></td>
				<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;color: green;font-weight: 400;"><?=rupiah2($row_uangmuka->total)?></span></td>
				<td width="18%" align="center" colspan="2"><?=$row_uangmuka->keterangan?></td>
			</tr>
			<?php
			if ($lampiran_uangmuka)
			{
				?>
				<tr>
					<td class="hiddenRow" colspan="5">
						<div class="accordian-body collapse" id="tr-lampiran-<?=$row_uangmuka->id?>" data-parent="#tb-detail">
							<ul class="mb-0 pl-4">
								<?php
								foreach ($lampiran_uangmuka as $row_lampiran_uangmuka)
								{
									?>
									<li class="bukti-spj">
										<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_lampiran_uangmuka->file_pendukung?>" target="_blank">
											<?=$row_lampiran_uangmuka->file_pendukung?>
											<?php
											if (trim($row_lampiran_uangmuka->keterangan) != '')
											{
												echo '<span class="fcgrey">(<i>'.$row_lampiran_uangmuka->keterangan.'</i>)</span>';
											}
											?>
										</a>
									</li>
									<?php
								}
								?>
							</ul>
						</div>
					</td>
					<td class="dnone"></td>
					<td class="dnone"></td>
					<td class="dnone"></td>
				</tr>
				<?php
			}
		}
	}
	?>
	<?php
	$grand_total = $tdaftar_transportasi + $tdaftar_harian + $tdaftar_penginapan + $tdaftar_representasi;
	?>
	<tr>
		<td>&nbsp;</td>
		<td>JUMLAH :</td>
		<td width="15%" class="fw600"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($grand_total)?></span></td>
		<td width="18%" align="center" colspan="2">&nbsp;</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td colspan="4">Terbilang : <i><b class="fw600 fcgreen"><?=terbilang($grand_total)?> Rupiah</b></i></td>
	</tr>
	<?php
	if ($lampiran_all && $this->auth->user_id() == 582)
	{
		?>
		<tr style="background: #eee;" class="fw600">
			<td>&nbsp;</td>
			<td colspan="4"><b>BUKTI LAIN - LAIN <span class="badge badge-warning"><?=COUNT($lampiran_all)?> Lampiran</span></b></td>
		</tr>
		<tr>
			<td colspan="5" class="p-0">
				<ul class="m-0 pl-4">
					<?php
					foreach ($lampiran_all as $row)
					{
						?>
						<li class="bukti-spj">
							<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$detail_pelaksana->file_pendukung?>" target="_blank">
								<?=$detail_pelaksana->file_pendukung?>
								<?php
								if (trim($detail_pelaksana->keterangan) != '')
								{
									echo '<span class="fcgrey">(<i>'.$detail_pelaksana->keterangan.'</i>)</span>';
								}
								?>
							</a>
						</li>
						<?php
					}
					?>
				</ul>
			</td>
		</tr>
		<?php
	}
	?>
	<tr>
		<td colspan="5" class="p-0">
			<table class="table table-sm m-0">
				<tr style="background: aliceblue;">
					<td align="center" class="tvalign" width="40%">Catatan PPK</td>
					<td align="center" class="tvalign" width="40%">Catatan Bendahara</td>
					<td align="center" class="tvalign" width="25%">Tanda Tangan Digital</td>
				</tr>
				<tr>
					<td style="height: 60px;"><?php if (trim($detail_pelaksana->catatan_ppk) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$detail_pelaksana->catatan_ppk."</span>"; }?></td>
					<td style="height: 60px;"><?php if (trim($detail_pelaksana->catatan_bendahara) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$detail_pelaksana->catatan_bendahara."</span>"; }?></td>
					<td style="height: 60px;" align="center">
						<?php
						if ($detail_pelaksana->ttd == 0)
						{
							if ($detail_pelaksana->my_user == $this->auth->user_id())
							{
								if ($detail->tipe_id == '5')
								{
									if ($detail->end_date == $today)
									{
										if ($time >= '12')
										{
											?>
											<button type="button" class="btn btn-success btn-sm alert-success signature-pelaksana" id="<?=$detail_pelaksana->id?>" style="width: 100%;height: 100%;"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
											<?php
										}
										else
										{
											?>
											<i class="fs12">Tanda tangan sudah bisa dilakukan pada pukul <b class="fcorange">12:00</b> PM</i>
											<?php
										}
									}
									else if ($detail->end_date < $today)
									{
										?>
										<button type="button" class="btn btn-success btn-sm alert-success signature-pelaksana" id="<?=$detail_pelaksana->id?>" style="width: 100%;height: 100%;"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
										<?php
									}
									else
									{
										?>
										<i class="fs12">Tanda tangan sudah bisa dilakukan pada tanggal <b class="fcorange"><?=tanggal($detail->end_date)?></b></i>
										<?php
									}
								}
								else
								{
									?>
									<button type="button" class="btn btn-success btn-sm alert-success signature-pelaksana" id="<?=$detail_pelaksana->id?>" style="width: 100%;height: 100%;"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
									<?php
								}
							}
							else
							{
								if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 8)
								{
									if ($detail_pelaksana->kategori_pelaksana == 'EKSTERNAL')
									{
										?>
										<div class="btn-group">
											<button type="button" class="btn btn-success btn-sm signature-pelaksana" id="<?=$detail_pelaksana->id?>"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
											<button type="button" class="btn btn-default btn-sm copy-link-spj" id="<?=$detail_pelaksana->id?>"><i class="fa fa-clone fs16"></i> Copy Link TTD</button>
										</div>
										<?php
									}
								}
								else
								{
									if ($detail_pelaksana->kategori_pelaksana == 'EKSTERNAL')
									{
										?>
										<div class="btn-group">
											<button type="button" class="btn btn-default btn-sm copy-link-spj" id="<?=$detail_pelaksana->id?>"><i class="fa fa-clone fs16"></i> Copy Link TTD</button>
										</div>
										<?php
									}
								}
							}
						}
						else
						{
							if ($detail_pelaksana->kategori_pelaksana == 'INTERNAL')
							{
								echo '<img src="'.$detail_pelaksana->ttd_pelaksana.'" style="width: 75%;">';
							}
							else
							{
								echo '<img src="'.$detail_pelaksana->ttd_img.'" style="width: 75%;">';
							}
							?>
							<?php if ($detail_pelaksana->ttd_by_name != '') { echo "<i class='fs12 d-block'>signature by ".$detail_pelaksana->ttd_by_name." - ".$detail_pelaksana->ttd_on."</i>"; } else { echo "<i class='fs12'>signature by System - ".$detail_pelaksana->ttd_on."</i>"; } ?>
							<?php
							if ($this->auth->role_id() == 1)
							{
								?>
								<a class="ml-2" onclick="return confirm('Apakah anda yakin akan menarik kembali tanda tangan atas nama <?=$detail_pelaksana->nama?>?');" href="<?=site_url().'espj/transaksi/revoke_signature_pelaksana/'.base64_encode($internal_id).'/'.base64_encode($spj_id).'/'.base64_encode($detail_pelaksana->id)?>" title="Revoke Signature"><i class="fa fa-refresh fcorange"></i></a>
								<?php
							}
							?>
							<?php
						}
						?>
					</td>
				</tr>
				<tr>
					<td colspan="5" align="center" class="p-0">
						<table class="table table-sm m-0">
							<tr style="background: aliceblue;">
								<td align="center" class="tvalign" colspan="2">Hasil Verifikasi AI</td>
							</tr>
							<tr>
								<td align="center" width="20%">
									<button type="button" class="btn btn-primary btn-sm btn-block verifikasi-ai py-3 fs16 fw800 ffSystemUi" id="verifikasiAIButton-<?=$detail_pelaksana->auditor_id?>" data-id="<?=$detail_pelaksana->auditor_id?>"><i class="fas fa-robot mr-1"></i> Verifikasi AI</button>
								</td>
								<td align="center" class="tvalign">
									<div id="verifikasiAIResult-<?=$detail_pelaksana->auditor_id?>" class="chat-ai">
										🤖 <em>AI belum melakukan analisis. Klik tombol <b>Verifikasi AI</b> untuk memulai.</em>
									</div>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>