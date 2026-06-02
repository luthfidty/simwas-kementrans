<div class="card card-shadow-none mb-1" style="overflow:auto;">
	<div class="card-body p-0">
		<div class="row">
			<div class="col-sm-12">
				<table class="table table-sm m-0">
					<thead>
						<tr>
							<th width="10%" class="tvalign py-4">Gambar</th>
							<th width="12%" class="tvalign py-4">Kode</th>
							<th width="5%" class="tvalign py-4">NUP</th>
							<th width="15%" class="tvalign py-4">Nama</th>
							<th width="20%" class="tvalign py-4">Merk</th>
							<th width="10%" class="tvalign py-4">Status</th>
							<th width="10%" class="tvalign py-4">Tanggal Pinjam</th>
							<th width="10%" class="tvalign py-4">Tanggal Kembali</th>
							<th width="5%" class="tvalign py-4">Catatan</th>
							<th width="5%" class="tvalign py-4">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						if ($result) 
						{
							foreach ($result as $row) 
							{
								if ($row->tanggal_pengembalian == null) 
								{
									$tanggal_pengembalian = '-';
								}
								else
								{
									$tanggal_pengembalian = tanggal($row->tanggal_pengembalian);
								}

								$status     = Modules::run('ebmn/ebmn/get_status', $row->pengajuan_status);
								$aset       = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
								$aset_image = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
								?>
								<tr class="tr-border-hover">
									<td class="tvalign tborder open-detail" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>" title="Klik untuk melihat sekilas">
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
									<td class="tvalign tborder"><?=$aset->kode_barang?></td>
									<td class="tvalign tborder"><?=$aset->nup?></td>
									<td class="tvalign tborder"><?=$aset->nama_barang?></td>
									<td class="tvalign tborder"><?=$aset->merk?></td>
									<td class="tvalign tborder"><?=$status?></td>
									<td class="tvalign tborder"><?=tanggal($row->tanggal_peminjaman)?></td>
									<td class="tvalign tborder"><?=$tanggal_pengembalian?></td>
									<td class="tvalign tborder"><?php if ($row->keterangan_tambahan == '') {echo "-"; } else { echo $row->keterangan_tambahan; }?></td>
									<td class="tvalign tborder">
										<div class="btn-group">
											<?php
											if ($row->pengajuan_status == 1) 
											{
												?>
												<a class="btn btn-sm btn-danger batal-pinjam" id="<?=$row->id?>" title="Batalkan Peminjaman"><i class="text-white fa fa-times"></i></a>
												<?php
											} else {
												echo "-";
											}
											?>
										</div>
									</td>
								</tr>
								<?php
							}
						} 
						else 
						{
							?>
							<tr>
								<td colspan="10" align="center"><h5 class="fs14 p-3 m-0 fcred no_availaible"><i class="fa fa-info-circle"></i> Belum ada pesanan</h5></td>
							</tr>
							<?php
						}
						?>

					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>