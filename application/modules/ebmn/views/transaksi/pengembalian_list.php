<?php
function statusPengembalianAset($tanggal_kembali) {
    $today = new DateTime(); // Tanggal hari ini
    $tanggalKembali = new DateTime($tanggal_kembali);

    // Hitung interval
    $interval = $tanggalKembali->diff($today);

    // Jika tanggal_kembali sama dengan hari ini
    if ($tanggalKembali->format('Y-m-d') == $today->format('Y-m-d')) {
        return '<span class="fw800 text-orange">Segera Kembalikan</span>';
    }

    // Jika tanggal_kembali sudah melewati hari ini
    if ($tanggalKembali < $today) {
        return '<span class="fw800 text-danger ffSystemUi">Melebihi Batas Waktu</span>';
    }

    // Jika tanggal_kembali lebih besar dari hari ini, tambahkan 1 hari pada hitungan
    if ($interval->y > 0) {
        return "{$interval->y} tahun, {$interval->m} bulan, " . ($interval->d + 1) . " hari lagi";
    } elseif ($interval->m > 0) {
        return "{$interval->m} bulan, " . ($interval->d + 1) . " hari lagi";
    } else {
        return ($interval->d + 1) . " hari lagi";
    }
}
?>
<div style="overflow:auto;">
	<?php
	if ($result) 
	{
		?>
		<table class="table table-sm table-bordered">
			<thead>
				<tr class="fw800">
					<!-- <td width="1%" class="tvalign py-4" align="center">
						<div class="form-group m-0 clearfix">
							<div class="icheck-primary d-inline">
								<input type="checkbox" id="ALL" value="ALL" class="check-all">
								<label class="ellipsis" for="ALL"></label>
							</div>
						</div>
					</td> -->
					<td width="5%" class="tvalign py-4" align="center">Nomor Surat Peminjaman</td>
					<td width="8%" class="tvalign py-4" align="center">Peminjam</td>
					<td width="8%" class="tvalign py-4" align="center">Kode</td>
					<td width="5%" class="tvalign py-4" align="center">NUP</td>
					<td width="10%" class="tvalign py-4" align="center">Nama</td>
					<td width="10%" class="tvalign py-4" align="center">Merk</td>
					<td width="10%" class="tvalign py-4" align="center">Tanggal Pinjam</td>
					<td width="10%" class="tvalign py-4" align="center">Tanggal Kembali</td>
					<td width="10%" class="tvalign py-4" align="center">Waktu Pengembalian</td>
					<td width="10%" class="tvalign py-4" align="center">Aksi</td>
					<!-- <td width="15%" class="tvalign py-4" align="center">Foto Kondisi Terakhir</td> -->
					<!-- <td width="15%" class="tvalign py-4" align="center">Catatan Kondisi Fisik</td> -->
				</tr>
			</thead>
			<tbody>
				<?php
				foreach ($result as $row) 
				{
					if ($row->tanggal_pengembalian == null) 
					{
						$tanggal_pengembalian = '-';
					}
					else
					{
						$tanggal_pengembalian = tanggal2($row->tanggal_pengembalian);
					}

					$status     = Modules::run('ebmn/ebmn/get_status', $row->pengajuan_status);
					$aset       = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
					$foto       = Modules::run('ebmn/transaksi/pengembalian_image_list', $row->id, 'PENGEMBALIAN');
					?>
					<tr class="tr-border-hover">
						<!-- <td align="center" class="tvalign">
							<div class="form-group m-0 clearfix">
								<div class="icheck-primary d-inline">
									<input type="checkbox" class="cb-check" name="checklist[]" id="<?=$row->id?>" value="<?=$row->id?>">
									<label class="ellipsis" for="<?=$row->id?>"></label>
								</div>
							</div>
						</td> -->
						<td class="tvalign" align="center">
							<a class="action-print fw600" id="<?=$row->kode_pengajuan?>:<?=$row->pengajuan_status?>:<?=$row->nomor?>" style="color: green !important;"><?=$row->nomor?></a>
						</td>
						<td class="tvalign"><?=$row->pegawai_nama?></td>
						<td class="tvalign" align="center"><?=$aset->kode_barang?></td>
						<td class="tvalign" align="center"><?=$aset->nup?></td>
						<td class="tvalign"><?=$aset->nama_barang?></td>
						<td class="tvalign"><?=$aset->merk?></td>
						<td class="tvalign" align="center"><?=tanggal2($row->tanggal_peminjaman)?></td>
						<td class="tvalign" align="center"><?=$tanggal_pengembalian?></td>
						<td class="tvalign" align="center">
							<?=statusPengembalianAset($row->tanggal_pengembalian)?>
						</td>
						<td class="tvalign" align="center">
							<button type="button" class="btn btn-sm btn-success mb-2 proses-pengembalian" id="<?=$row->kode_pengajuan?>:<?=$row->aset_id?>:<?=$row->aset_kategori?>"><i class="fa fa-reply mr-2"></i>Kembalikan</button>
							<?php
							// if ($this->auth->role_id() == 21 || $this->auth->user_id() == 1 || $this->auth->user_id() == 582) {
								if ($row->tanggal_pengembalian == date('Y-m-d') || $row->tanggal_pengembalian < date('Y-m-d')) {
									?>
									<button type="button" class="btn btn-sm btn-warning proses-perpanjangan" id="<?=$row->kode_pengajuan?>:<?=$row->aset_id?>:<?=$row->aset_kategori?>"><i class="fa fa-clock mr-2"></i>Perpanjang</button>
									<?php
								}
							// }
							?>
						</td>
					</tr>
					<?php
				}
				?>
			</tbody>
		</table>
		<?php
	}
	else 
	{
		?>
		<div class="bg-white text-center border">
			<img class="w-50" src="<?=base_url()?>uploads/empty-bmn.jpg">
			<h3 class="fw800"><b>Tidak di temukan!</b></h3>
			<h5 class="fw400 fs16">Belum ada data aset yang harus di kembalikan</h5>
			<br>
			<a href="<?=site_url()?>ebmn/transaksi/peminjaman" class="btn btn-light">Yuk pinjam disini</a>
			<br>
			<br>
		</div>
		<?php
	}
	?>
</div>