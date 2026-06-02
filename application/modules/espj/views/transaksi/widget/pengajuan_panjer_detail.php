<table class="table table-sm table-bordered mb-0 fs14" id="tb-detail">
	<tr style="background: #eee;" class="fw600">
		<td align="center" colspan="5"><b>INFO PENGAJUAN SPJ a.n <?=strtoupper($detail_pelaksana->nama)?> - <span class="fw800 fcorange"><?=$header->nomor_pengajuan?></span></b></td>
	</tr>
	<tr>
		<td colspan="5" class="p-0">
			<table class="table table-bordered mb-0">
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
			</table>
		</td>
	</tr>
	<tr style="background: #eee;" class="fw600">
		<td align="center" width="1%"><b>NO</b></td>
		<td align="center"><b>RINCIAN</b></td>
		<td align="center"><b>PAX</b></td>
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
			<td colspan="4">BIAYA TRANSPORTASI</td>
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
			?>
			<tr data-toggle="collapse" data-target="#tr-lampiran-<?=$row_transportasi->id?>" aria-expanded="false" aria-controls="tr-lampiran-<?=$row_transportasi->id?>" class="accordion-toggle">
				<td align="center"><?=$no++?></td>
				<td><span class="ml-1"><?=rupiah2($row_transportasi->jumlah_hari)?></span> <span class="mr-1 ml-1">Paket</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row_transportasi->nominal)?> (<?=$row_transportasi->rincian?>) <?php if ($header->status == 5 && $row_transportasi->bayar == 1) { echo '<i class="fa fa-check fcgreen"></i>'; } ?></td>
				<td width="5%" align="center"><?=$row_transportasi->jumlah_pax * 1?> Pax</td>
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
			<td colspan="4">UANG HARIAN</td>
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
			?>
			<tr data-toggle="collapse" data-target="#tr-lampiran-<?=$row_harian->id?>" aria-expanded="false" aria-controls="tr-lampiran-<?=$row_harian->id?>" class="accordion-toggle">
				<td align="center"><?=$no++?></td>
				<td><span class="ml-1"><?=rupiah2($row_harian->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row_harian->nominal)?> <?php if ($header->status == 5 && $row_harian->bayar == 1) { echo '<i class="fa fa-check fcgreen"></i>'; } ?></td>
				<td width="5%" align="center"><?=$row_harian->jumlah_pax * 1?> Pax</td>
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
			<td colspan="4">BIAYA PENGINAPAN</td>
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
			?>
			<tr data-toggle="collapse" data-target="#tr-lampiran-<?=$row_penginapan->id?>" aria-expanded="false" aria-controls="tr-lampiran-<?=$row_penginapan->id?>" class="accordion-toggle">
				<td align="center"><?=$no++?></td>
				<td><span class="ml-1"><?=rupiah2($row_penginapan->jumlah_hari)?></span> <span class="mr-1 ml-1">Malam</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row_penginapan->nominal)?> <?php if ($header->status == 5 && $row_penginapan->bayar == 1) { echo '<i class="fa fa-check fcgreen"></i>'; } ?></td>
				<td width="5%" align="center"><?=$row_penginapan->jumlah_pax * 1?> Pax</td>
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
		}
	}
	?>
	<?php
	$tdaftar_lain = 0;
	if ($daftar_lain)
	{
		?>
		<tr class="fw600">
			<td>D.</td>
			<td colspan="4">BIAYA LAIN - LAIN</td>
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
		foreach ($daftar_lain as $row_lain)
		{
			$tdaftar_lain += $row_lain->total;
			?>
			<tr data-toggle="collapse" data-target="#tr-lampiran-<?=$row_lain->id?>" aria-expanded="false" aria-controls="tr-lampiran-<?=$row_lain->id?>" class="accordion-toggle">
				<td align="center"><?=$no++?></td>
				<td><span class="ml-1"><?=rupiah2($row_lain->jumlah_hari)?></span> <span class="mr-1 ml-1">Paket</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row_lain->nominal)?> (<?=$row_lain->rincian?>) <?php if ($header->status == 5 && $row_lain->bayar == 1) { echo '<i class="fa fa-check fcgreen"></i>'; } ?></td>
				<td width="5%" align="center"><?=$row_lain->jumlah_pax * 1?> Pax</td>
				<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($row_lain->total)?></span></td>
				<td width="18%" align="center"><?=$row_lain->keterangan?></td>
				<?php
				if ($header->status == 5 && $akses_bendahara || $header->status == 5 && $this->auth->role_id() == 5 || $header->status == 5 && $this->auth->role_id() == 14)
				{
					?>
					<td align="center"><input type="checkbox" value="1" class="form-control cb-rinci-representasi cb-rinci-representasi-<?=$detail_pelaksana->id?>" id="<?=$detail_pelaksana->id?>-<?=$row_lain->id?>" style="width: 17px;height: 17px;cursor: pointer;" <?php if ($row_lain->bayar == 1) { echo"checked"; } ?>></td>
					<?php
				}
				?>
			</tr>
			<?php
		}
	}
	?>
	<?php
	$grand_total = $tdaftar_transportasi + $tdaftar_harian + $tdaftar_penginapan + $tdaftar_lain;
	?>
	<tr>
		<td>&nbsp;</td>
		<td colspan="2">JUMLAH :</td>
		<td width="15%" class="fw600"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($grand_total)?></span></td>
		<td width="18%" align="center" colspan="2">&nbsp;</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td colspan="4">Terbilang : <i><b class="fw600 fcgreen"><?=terbilang($grand_total)?> Rupiah</b></i></td>
	</tr>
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
								?>
								<button type="button" class="btn btn-success btn-sm alert-success signature-pelaksana" id="<?=$detail_pelaksana->id?>" style="width: 100%;height: 100%;"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
								<?php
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
								<a class="ml-2 signature-revoke" id="<?=$internal_id?>:<?=$spj_panjer_id?>:<?=$detail_pelaksana->id?>" href="#" title="Revoke Signature"><i class="fa fa-refresh fcorange"></i></a>
								<?php
							}
							?>
							<?php
						}
						?>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>