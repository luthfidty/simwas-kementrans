<table class="table table-sm table-bordered mb-0 fs14" id="tb-detail">
	<tr style="background: #eee;" class="fw600">
		<td align="center" colspan="5"><b>INFO PENGAJUAN SPJ a.n <?=strtoupper($detail_pelaksana->pegawai_nama)?></b></td>
	</tr>
	<tr>
		<td colspan="5" class="p-0">
			<table class="table table-sm m-0">
				<tr style="background: aliceblue;">
					<td align="center" class="tvalign" width="30%">Data Detail</td>
					<td align="center" class="tvalign" width="15%">Catatan PPK</td>
					<td align="center" class="tvalign" width="15%">Catatan Bendahara</td>
					<td align="center" class="tvalign" width="15%">Tanda Tangan Digital</td>
				</tr>
				<tr>
					<td class="p-0" style="height: 60px;">
					<table class="table table-bordered mb-0">
				<tr>
					<td width="40%">Nomor Induk Pegawai</td>
					<td width="1%">:</td>
					<td><?=$detail_pelaksana->pegawai_nip?></td>
				</tr>
				<tr>
					<td width="40%">NPWP</td>
					<td width="1%">:</td>
					<td><?=$detail_pelaksana->pegawai_npwp?></td>
				</tr>
				<tr>
					<td width="40%">Golongan</td>
					<td width="1%">:</td>
					<td><?=$detail_pelaksana->pegawai_golongan?></td>
				</tr>
				<tr>
					<td width="40%">Bulan Pembayaran</td>
					<td width="1%">:</td>
					<td><?=getRangeBulanTahun($detail_pelaksana->periode_awal, $detail_pelaksana->periode_akhir)?></td>
				</tr>
			</table>
		</td>
		<td style="height: 60px;"><?php if (trim($detail_pelaksana->catatan_ppk) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$detail_pelaksana->catatan_ppk."</span>"; }?></td>
		<td style="height: 60px;"><?php if (trim($detail_pelaksana->catatan_bendahara) == '') { echo "<span class='fcgrey'>Tidak ada catatan</span>"; } else { echo "<span class='fcred'>".$detail_pelaksana->catatan_bendahara."</span>"; }?></td>
		<td style="height: 60px;" align="center">
			<?php
			if ($detail_pelaksana->ttd == 0) {
				if ($detail_pelaksana->my_user == $this->auth->user_id()) {
					?>
					<button type="button" class="btn btn-success btn-sm alert-success signature-pelaksana" id="<?=$detail_pelaksana->id?>" style="width: 100%;height: 100%;"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
					<?php
				} else {
					if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 8) {
						if ($detail_pelaksana->kategori == 'EKSTERNAL') {
							?>
							<div class="btn-group">
								<button type="button" class="btn btn-success btn-sm signature-pelaksana" id="<?=$detail_pelaksana->id?>"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
								<button type="button" class="btn btn-default btn-sm copy-link-spj" id="<?=$detail_pelaksana->id?>"><i class="fa fa-clone fs16"></i> Copy Link TTD</button>
							</div>
							<?php
						}
					} else {
						if ($detail_pelaksana->kategori == 'EKSTERNAL') {
							?>
							<div class="btn-group">
								<button type="button" class="btn btn-default btn-sm copy-link-spj" id="<?=$detail_pelaksana->id?>"><i class="fa fa-clone fs16"></i> Copy Link TTD</button>
							</div>
							<?php
						}
					}
				}
			} else {
				if ($detail_pelaksana->kategori == 'INTERNAL') {
					echo '<img src="'.$detail_pelaksana->ttd_pelaksana.'" style="width: 55%;"><br>';
				} else {
					echo '<img src="'.$detail_pelaksana->ttd_img.'" style="width: 55%;"><br>';
				}
				?>
				<?php if ($detail_pelaksana->ttd_by_name != '') { echo "<i class='fs12 d-block'>signature by ".$detail_pelaksana->ttd_by_name."<br>".$detail_pelaksana->ttd_on."</i>"; } else { echo "<i class='fs12'>signature by System - ".$detail_pelaksana->ttd_on."</i>"; } ?>
				<?php
				if ($this->auth->role_id() == 1)
				{
					?>
					<a class="ml-2" onclick="return confirm('Apakah anda yakin akan menarik kembali tanda tangan atas nama <?=$detail_pelaksana->pegawai_nama?>?');" href="<?=site_url().'espj/transaksi/revoke_signature_pelaksana_sk/'.base64_encode($spj_sk_id).'/'.base64_encode($spj_sk_detail_id)?>" title="Revoke Signature"><i class="fa fa-refresh fcorange"></i></a>
					<?php
				}
				?>
				<?php
			}
			?>
		</td>
	</tr>
</table>