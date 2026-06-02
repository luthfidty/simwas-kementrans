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

<?php
if ($result)
{
	?>
	<div class="accordion monitoring-content">
		<?php
		foreach ($result as $row) 
		{
			$this->db->select("a.*, b.id as pengembalian_id", false);
			$this->db->from("z_bmn_peminjaman a");
			$this->db->join("z_bmn_pengembalian b","a.id = b.peminjaman_id","LEFT");
			if ($waktu_pengembalian != 'ALL') 
			{
				$this->db->where("a.pengajuan_status = '7'");
				$this->db->where("a.tanggal_pengembalian < '$today'");
				$this->db->where("b.id", null);
			} else {
				if ($status_pengajuan != 'ALL') 
				{
					$this->db->where("a.pengajuan_status", $status_pengajuan);
				}
			}
			if ($status_st != 'ALL') {
				if ($status_st == '1') {
					$this->db->where("a.internal_id >", 0);
				} else {
					$this->db->where("a.internal_id", "0");
				}
			}
			if ($kategori != 'ALL') {
				$this->db->where("a.aset_kategori", $kategori);
			}
			$this->db->where("a.deleted", 0);
			$this->db->where("a.kode_pengajuan", $row->kode_pengajuan);
			$this->db->order_by("a.tanggal_peminjaman","DESC");
			$result_rinci = $this->db->get()->result();

			if ($row->metode == 1) 
			{
				$metode = 'Pemakaian';
			}
			else
			{
				$metode = 'Peminjaman';
			}
			?>
			<div class="card card-border-hover mb-2" style="overflow:auto;">
				<div class="card-body p-2">
					<div class="row">
						<div class="col-sm-12 mb-0">
							<table class="table table-sm m-0">
								<tr class="fw800">
									<td class="tvalign tborder">Peminjam</td>
									<td class="tvalign tborder">NIP Peminjam</td>
									<td class="tvalign tborder">Jabatan Peminjam</td>
									<td class="tvalign tborder" align="center">Metode</td>
									<td class="tvalign tborder" align="center">Jumlah Unit</td>
									<td class="tvalign tborder" align="center">Nomor Surat Peminjaman</td>
									<td class="tvalign tborder" align="center">Aksi</td>
								</tr>
								<!-- <tr data-toggle="collapse" data-target="#tr-<?=$row->id?>" aria-expanded="false" aria-controls="tr-<?=$row->id?>" class="accordion-toggle"> -->
									<tr>
										<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$row->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$row->pegawai_nama?></b></td>
										<td class="tvalign"><?=$row->pegawai_nip?></td>
										<td class="tvalign"><?=$row->pegawai_jabatan?></td>
										<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
										<td class="tvalign" align="center"><?=COUNT($result_rinci)?> Unit</td>
										<td class="tvalign" align="center"><?php if ($row->nomor != '') { echo $row->nomor; } else { echo '-'; }?></td>
										<td class="tvalign" align="center">
											<?php
											if ($row->pengajuan_status != '0') {
												?>
												<button type="button" class="btn btn-sm btn-default action-print" title="Cetak Surat" id="<?=$row->kode_pengajuan?>:<?=$row->pengajuan_status?>:<?=$row->nomor?>"><i class="fa fa-file-pdf-o"></i></button>
												<?php
											} else {
												echo '-';
											}
											?>
										</td>
									</tr>
								</table>
							</div>
							<div class="col-sm-12 accordian-body" id="tr-<?=$row->id?>" data-parent="#content-list-peminjaman">
								<table class="table table-sm table-bordered m-0">
									<tr class="fcprimary fw800" style="background: aliceblue;">
										<td class="tvalign" colspan="12" align="center">Daftar Unit Yang Dipinjam / Dipakai</td>
									</tr>
									<tr>
										<th>Gambar</th>
										<th>Kode</th>
										<th>NUP</th>
										<th>Nama Unit</th>
										<th>Merek</th>
										<th><?php if ($result_rinci[0]->aset_kategori == 3) { echo 'No Polisi'; } else { echo 'Tahun Perolehan'; } ?></th>
										<th>Tanggal Peminjaman</th>
										<th>Tanggal Pengembalian</th>
										<th>Tanggal Pengambilan</th>
										<th>Status Pengembalian</th>
										<th>Status Pengajuan</th>
										<th>Ref Surat Tugas</th>
									</tr>
									<?php
									foreach ($result_rinci as $row_rinci) 
									{
										$status        = Modules::run('ebmn/ebmn/get_status_nolabel', $row_rinci->pengajuan_status);
										$aset          = Modules::run('ebmn/ebmn/get_aset', $row_rinci->aset_kategori, $row_rinci->aset_id);
										$aset_image    = $this->bmn_model->get_aset_image_list($row_rinci->aset_kategori, $row_rinci->aset_id);
										$cek_duplicate = $this->bmn_peminjaman_model->check_duplicate($row_rinci->id, $row_rinci->aset_kategori, $row_rinci->aset_id, $row_rinci->tanggal_peminjaman, $row_rinci->tanggal_pengembalian);
										$cek_penugasan = $this->bmn_model->get_penugasan($row_rinci->internal_id);

										if ($row_rinci->pengembalian_id == null) {
											if ($row_rinci->pengajuan_status == '7') {
												$status_pengembalian = statusPengembalianAset($row_rinci->tanggal_pengembalian);
											} else {
												$status_pengembalian = '-';
											}
										} else {
											$status_pengembalian = 'Sudah Dikembalikan';
										}
										?>
										<tr class="<?php if ($cek_duplicate) { echo 'alert-box text-white'; } ?>" <?php if ($cek_duplicate) { echo 'data-toggle="collapse" data-target="#tr-header-'.$row_rinci->id.'" aria-expanded="false" aria-controls="tr-header-'.$row_rinci->id.'" class="accordion-toggle"'; } ?>>
											<td width="1%" class="tvalign open-detail" id="<?=$row_rinci->aset_id?>:<?=$row_rinci->aset_kategori?>" title="Klik untuk melihat sekilas" align="center">
												<?php
												if ($aset_image) {
													?>
													<img class="pic-1" src="<?php echo base_url().'uploads/lampiran/ebmn/master/'.$aset_image[0]->file_pendukung?>">
													<?php
												} else {
													?>
													<img class="pic-1" src="<?=base_url().'uploads/icon/noimage placeholder.png'?>">
													<?php
												}
												?>
											</td>
											<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
											<td width="2%" class="tvalign"><?=$aset->nup?></td>
											<td width="15%" class="tvalign"><?=$aset->nama_barang?></td>
											<td width="15%" class="tvalign"><?=$aset->merk?></td>
											<td width="10%" class="tvalign" align="center"><?php if ($row_rinci->aset_kategori == 3) { echo $aset->no_polisi; } else { echo date('Y', strtotime($aset->tanggal_perolehan)); } ?></td>
											<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_peminjaman)?></td>
											<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_pengembalian)?></td>
											<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_pengambilan)?></td>
											<td width="10%" class="tvalign" align="center"><?=$status_pengembalian?></td>
											<td width="10%" class="tvalign" align="center"><?=$status?></td>
											<td width="10%" class="tvalign" align="center">
												<?php 
												if ($cek_penugasan) {
													?>
													<button type="button" class="btn btn-sm btn-default open-st" title="Buka Surat Tugas" id="<?=$cek_penugasan->id?>"><i class="fa fa-search"></i></button>
													<?php
												} else {
													echo '-';
												}
												?>	
											</td>
										</tr>
										<?php
										if ($cek_duplicate) {
											?>
											<tr class="collapse" id="tr-header-<?=$row_rinci->id?>">
												<td colspan="12" class="p-0">
													<table class="table table-sm table-bordered m-0">
														<tr class="fcred fw800" style="background: antiquewhite;">
															<td class="tvalign" colspan="8" align="center">Tanggal Peminjaman Unit Yang Sama</td>
														</tr>
														<tr>
															<td>Nama</td>
															<td>NIP</td>
															<td>Jabatan</td>
															<td>Waktu Pengajuan</td>
															<td>Tanggal Peminjaman</td>
															<td>Tanggal Pengembalian</td>
															<td>Tanggal Pengambilan</td>
															<td>Status</td>
														</tr>
														<?php
														foreach ($cek_duplicate as $row_duplicate) {
															$status_duplicate = Modules::run('ebmn/ebmn/get_status', $row_duplicate->pengajuan_status);
															?>
															<tr>
																<td><?=$row_duplicate->pegawai_nama?></td>
																<td><?=$row_duplicate->pegawai_nip?></td>
																<td><?=$row_duplicate->pegawai_jabatan?></td>
																<td width="10%" align="center"><?=tanggal($row_duplicate->pengajuan_on)?> - <?=date('H:i', strtotime($row_duplicate->pengajuan_on))?> WIB</td>
																<td width="10%" align="center"><?=tanggal($row_duplicate->tanggal_peminjaman)?></td>
																<td width="10%" align="center"><?=tanggal($row_duplicate->tanggal_pengembalian)?></td>
																<td width="10%" align="center"><?=tanggal($row_duplicate->tanggal_pengambilan)?></td>
																<td width="10%" align="center"><?=$status_duplicate?></td>
															</tr>
															<?php
														}
														?>
													</table>
												</td>
											</tr>
											<?php
										}
										?>
										<?php
									}
									?>
								</table>
							</div>
						</div>
					</div>
				</div>
				<?php
			}
			?>
		</div>
		<?php
	}
	else
	{
		?>
		<div class="col-sm-12 bg-white mb-2" style="text-align-last:center;">
			<img class="w-50" src="<?=base_url().'uploads/empty-bmn.jpg'?>">
			<h3 class="fw800"><b>Tidak di temukan!</b></h3>
			<h5 class="fw400 fs16">Yah.. mohon maaf barang yang anda cari tidak di temukan</h5>
			<br>
			<br>
		</div>
		<?php
	}
?>