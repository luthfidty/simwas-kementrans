<?php
if ($result) 
{
	foreach ($result as $row) 
	{
		$this->db->select("*", false);
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("kode_pengajuan", $row->kode_pengajuan);
		$this->db->where("nomor", $row->nomor);
		$this->db->where("pengajuan_status IN ('4','5')");
		$this->db->order_by("tanggal_peminjaman","ASC");
		$result_rinci = $this->db->get()->result();

		if ($row->tanggal_pengembalian == null) 
		{
			$tanggal_pengembalian = '-';
			$jumlah_hari          = '-';
		}
		else
		{
			$tanggal_pengembalian = tanggal($row->tanggal_pengembalian);

			$awal         = new DateTime($row->tanggal_peminjaman);
			$akhir        = new DateTime($row->tanggal_pengembalian);
			$interval     = $awal->diff($akhir);
			$jumlah_hari  = ($interval->days + 1)." Hari";
		}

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
							</tr>
							<tr data-toggle="collapse" data-target="#tr2-<?=$row->id?>" aria-expanded="false" aria-controls="tr2-<?=$row->id?>" class="accordion-toggle">
								<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$row->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$row->pegawai_nama?></b></td>
								<td class="tvalign"><?=$result_rinci[0]->pegawai_nip?></td>
								<td class="tvalign"><?=$result_rinci[0]->pegawai_jabatan?></td>
								<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
								<td class="tvalign" align="center"><?=COUNT($result_rinci)?> Unit</td>
							</tr>
						</table>
					</div>
					<div class="col-sm-12 accordian-body collapse" id="tr2-<?=$row->id?>" data-parent="#verifikasi-content-histori">
						<table class="table table-sm table-bordered m-0">
							<tr class="fcprimary fw800" style="background: aliceblue;">
								<td class="tvalign" colspan="7" align="center">Rincian Pengajuan</td>
							</tr>
							<tr>
								<th>Nomor Surat</th>
								<th>Tanggal Verifikasi</th>
								<th>
									<?php
									if ($row->pengajuan_status == '4') {
										echo 'Diverifikasi Oleh';
									} else {
										echo 'Divalidasi Oleh';
									}
									?>
								</th>
								<th>Diajukan Kepada</th>
								<th>Keperluan</th>
								<th>Aksi</th>
							</tr>
							<tr>
								<td><?=$row->nomor?></td>
								<td>
									<?php
									if ($row->pengajuan_status == '4') {
										echo tanggal($row->verifikasi_on);
									} else {
										echo tanggal($row->validasi_on);
									}
									?>
								</td>
								<td>
									<?php
									if ($row->pengajuan_status == '4') {
										echo $row->verifikator;
									} else {
										echo $row->memvalidasi_nama;
									}
									?>
								</td>
								<td>
									<?php
									if ($row->pengajuan_status == '4') {
										echo $row->memvalidasi_nama;
									} else {
										echo $row->menyetujui_nama;
									}
									?>
								</td>
								<td><?php if ($row->keterangan == '') {echo "-"; } else { echo $row->keterangan; }?></td>
								<td align="center" width="8%">
									<?php
									if ($row->pengajuan_status == 4) 
									{
										?>
										<button type="button" class="btn btn-sm btn-default ubah-verifikasi" title="Ubah Pengajuan" id="<?=$row->kode_pengajuan?>:<?=$row->nomor?>"><i class="fa fa-pencil"></i></button>
										<?php
									}
									?>
									<button type="button" class="btn btn-sm btn-default action-print" title="Cetak Surat" id="<?=$row->kode_pengajuan?>:<?=$row->pengajuan_status?>:<?=$row->nomor?>"><i class="fa fa-print"></i></button>
								</td>
							</tr>
						</table>
						<table class="table table-sm table-bordered m-0">
							<tr class="fcprimary fw800" style="background: aliceblue;">
								<td class="tvalign" colspan="11" align="center">Daftar Unit Yang Dipinjam / Dipakai</td>
							</tr>
							<tr>
								<th>Gambar</th>
								<th>Kode</th>
								<th>NUP</th>
								<th>Nama Unit</th>
								<th>Merek</th>
								<th>Tahun Perolehan</th>
								<th>Tanggal Peminjaman</th>
								<th>Tanggal Pengembalian</th>
								<th>Tanggal Pengambilan</th>
								<th>Status</th>
								<th>Catatan</th>
							</tr>
							<?php
							foreach ($result_rinci as $row_rinci) 
							{
								$status     = Modules::run('ebmn/ebmn/get_status', $row_rinci->pengajuan_status);
								$aset       = Modules::run('ebmn/ebmn/get_aset', $row_rinci->aset_kategori, $row_rinci->aset_id);
								$aset_image = $this->bmn_model->get_aset_image_list($row_rinci->aset_kategori, $row_rinci->aset_id);
								?>
								<tr>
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
									<td width="20%" class="tvalign"><?=$aset->nama_barang?></td>
									<td width="20%" class="tvalign"><?=$aset->merk?></td>
									<td width="10%" class="tvalign" align="center"><?=date('Y', strtotime($aset->tanggal_perolehan))?></td>
									<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_peminjaman)?></td>
									<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_pengembalian)?></td>
									<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_pengambilan)?></td>
									<td width="10%" class="tvalign" align="center"><?=$status?></td>
									<td width="15%" class="tvalign"><?php if ($row->keterangan_tambahan == '') {echo "-"; } else { echo $row->keterangan_tambahan; }?></td>
								</tr>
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
}
else
{
	?>
	<div class="card card-shadow-none mb-1">
		<div class="card-body p-0">
			<div class="row">
				<div class="col-sm-12">
					<h5 class="fs14 p-3 m-0 fcred no_availaible"><i class="fa fa-info-circle"></i> Data pengajuan tidak tersedia</h5>
				</div>
			</div>
		</div>
	</div>
	<?php
}
?>