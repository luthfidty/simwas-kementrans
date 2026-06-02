<?php
if ($result)
{
	?>
	<div class="accordion monitoring-content">
		<?php
		foreach ($result as $row) 
		{
			$this->db->select("*", false);
			$this->db->from("z_bmn_peminjaman");
			$this->db->where("deleted", 0);
			$this->db->where("kode_pengajuan", $row->kode_pengajuan);
			$this->db->where("pengajuan_status = '7'");
			$this->db->where("penyerahan = '0'");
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
										<td class="tvalign" colspan="10" align="center">Daftar Unit Yang Dipinjam / Dipakai</td>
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
										<th>Status</th>
									</tr>
									<?php
									foreach ($result_rinci as $row_rinci) 
									{
										$status        = Modules::run('ebmn/ebmn/get_status', $row_rinci->pengajuan_status);
										$aset          = Modules::run('ebmn/ebmn/get_aset', $row_rinci->aset_kategori, $row_rinci->aset_id);
										$aset_image    = $this->bmn_model->get_aset_image_list($row_rinci->aset_kategori, $row_rinci->aset_id);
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
											<td width="20%" class="tvalign"><?=$aset->nama_barang?></td>
											<td width="25%" class="tvalign"><?=$aset->merk?></td>
											<td width="10%" class="tvalign" align="center"><?php if ($row_rinci->aset_kategori == 3) { echo $aset->no_polisi; } else { echo date('Y', strtotime($aset->tanggal_perolehan)); } ?></td>
											<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_peminjaman)?></td>
											<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_pengembalian)?></td>
											<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_pengambilan)?></td>
											<td width="10%" class="tvalign" align="center">
												<a class="btn btn-secondary btn-sm float-right my-2 fw800 proses-penyerahan" type="button" value="penyerahan" name="penyerahan" id="<?=$row_rinci->id?>" style="border-color: #f96d01;background: #f96d01;color: white;">Serahkan Aset</a>
											</td>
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