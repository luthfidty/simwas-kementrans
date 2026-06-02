<table align="center" width="100%" class="lha fs14">
	<tr>
		<td style="display: initial;">
			<table align="center" width="100%">
				<tr>
					<td align="center">
						<img src="<?php echo base_url(); ?>uploads/kop_surat/<?=$header->kop_st?>" style="width: 90%">
					</td>
				</tr>
			</table>
			<table align="center" width="90%" class="fs14">
				<tr>
					<td width="5%">&nbsp;</td>
					<td colspan="6" align="center"><strong class="fs14 fw600">DAFTAR HADIR</strong></td>
					<td width="5%">&nbsp;</td>
				</tr>
				<tr>
					<td width="5%">&nbsp;</td>
					<td colspan="6" align="center"><strong class="fs14 fw600"><?=strtoupper($header->judul)?></strong></td>
					<td width="5%">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
				<tr>
					<td width="5%">&nbsp;</td>
					<td valign="top" width="25%">Hari / Tanggal</td>
					<td align="center" valign="top" width="1%">:</td>
					<td colspan="4"><?=$tanggal_indo?></td>
					<td width="5%">&nbsp;</td>
				</tr>
				<tr>
					<td width="5%">&nbsp;</td>
					<td valign="top" width="25%">Waktu</td>
					<td align="center" valign="top" width="1%">:</td>
					<td colspan="4">09:00 - Selesai</td>
					<td width="5%">&nbsp;</td>
				</tr>
				<tr>
					<td width="5%">&nbsp;</td>
					<td valign="top" width="25%">Tempat</td>
					<td align="center" valign="top" width="1%">:</td>
					<td colspan="4"><?=$lokasi_result[0]->lokasi_detail?></td>
					<td width="5%">&nbsp;</td>
				</tr>
			</table>
			<br>
			<?php
			if($pelaksana_result)
			{
				?>
				<table style="margin: 0px 20px 0px 60px;width: 85%;" border="1" cellspacing="0" cellpadding="0" class="fs14">
					<tbody>
						<tr style="line-height: 2;background: #cacaca;">
							<td align="center" class="p-1">No</td>
							<td align="center" class="p-1">Nama</td>
							<td align="center" class="p-1">Jabatan</td>
							<td align="center" class="p-1">Satker/Instansi</td>
							<td align="center" class="p-1">Tanda Tangan</td>
						</tr>
						<?php
						$no=0;
						foreach ($pelaksana_result as $row) 
						{
							$cek_absen = $this->spj_model->cek_konfirmasi_kehadiran($internal_id, $row->id, $tanggal);
							$no++;
							?>
							<tr>
								<td align="center" class="p-1"><?=$no?></td>
								<td width="25%" class="p-1"><?=$row->eksternal_nama?></td>
								<td align="center" class="p-1" width="25%"><?=$row->eksternal_jabatan?></td>
								<td align="center" class="p-1" width="25%"><?=$row->eksternal_instansi?></td>
								<td align="center" class="p-1" width="25%">
									<?php
									if ($cek_absen) 
									{
										?>
										<img src="<?=$cek_absen->ttd_img?>" style="width: 75%;">
										<?php
									}
									else
									{
										?>
										<button type="button" class="btn btn-success btn-sm alert-success signature-absensi" id="<?=$row->id?>:<?=$tanggal?>"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
										<?php
									}
									?>
								</td>
							</tr>
							<script type="text/javascript">
								$(document).ready(function () {

								});
							</script>
							<?php
						}
						?>
					</tbody>
				</table>
				<?php
			}
			?>
		</td>
	</tr>
</table>