<?php
if ($result)
{
	?>
	<div class="accordion monitoring-content">
		<?php
		foreach ($result as $row) 
		{
			$this->db->select("a.*, b.aset_kategori, b.aset_id, b.tanggal_peminjaman, b.tanggal_pengembalian, a.tanggal as tanggal_penyerahan, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan, b.internal_id", false);
			$this->db->from("z_bmn_pengembalian a");
			$this->db->join("z_bmn_peminjaman b","a.peminjaman_id = b.id AND b.deleted = 0");
			$this->db->where("a.deleted", 0);
			$this->db->where("a.kode", $row->kode);
			if ($status_pengajuan != 'ALL') 
			{
				$this->db->where("a.pengajuan_status", $status_pengajuan);
			}
			if ($status_st != 'ALL') {
				if ($status_st == '1') {
					$this->db->where("b.internal_id >", 0);
				} else {
					$this->db->where("b.internal_id", "0");
				}
			}
			if ($kategori != 'ALL') {
				$this->db->where("b.aset_kategori", $kategori);
			}
			$this->db->order_by("a.tanggal","DESC");
			$result_rinci = $this->db->get()->result();

			$metode = 'Pengembalian';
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
									<td class="tvalign tborder" align="center">Nomor Surat Pengembalian</td>
									<td class="tvalign tborder" align="center">Aksi</td>
								</tr>
								<!-- <tr data-toggle="collapse" data-target="#tr2-<?=$row->id?>" aria-expanded="false" aria-controls="tr2-<?=$row->id?>" class="accordion-toggle"> -->
									<tr>
										<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$row->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$row->pegawai_nama?></b></td>
										<td class="tvalign"><?=$row->pegawai_nip?></td>
										<td class="tvalign"><?=$row->pegawai_jabatan?></td>
										<td class="tvalign" align="center"><span class="badge badge-success fs12"><?=$metode?></span></td>
										<td class="tvalign" align="center"><?=COUNT($result_rinci)?> Unit</td>
										<td class="tvalign" align="center"><?php if ($row->nomor != '') { echo $row->nomor; } else { echo '-'; }?></td>
										<td class="tvalign" align="center">
											<?php
											if ($row->pengajuan_status != '0') {
												?>
												<button type="button" class="btn btn-sm btn-default action-print-pengembalian" title="Cetak Surat" id="<?=$row->kode?>"><i class="fa fa-file-pdf-o"></i></button>
												<?php
											} else {
												echo '-';
											}
											?>
										</td>
									</tr>
								</table>
							</div>
							<div class="col-sm-12 accordian-body" id="tr2-<?=$row->id?>" data-parent="#verifikasi-pengembalian-content">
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
										<th><?php if ($result_rinci[0]->aset_kategori == 3) { echo 'No Polisi'; } else { echo 'Tahun Perolehan'; } ?></th>
										<th>Tanggal Peminjaman</th>
										<th>Tanggal Pengembalian</th>
										<th>Tanggal Penyerahan</th>
										<th>Status</th>
										<th>Ref Surat Tugas</th>
									</tr>
									<?php
									foreach ($result_rinci as $row_rinci) 
									{
										$status        = Modules::run('ebmn/ebmn/get_status_nolabel', $row_rinci->pengajuan_status);
										$aset          = Modules::run('ebmn/ebmn/get_aset', $row_rinci->aset_kategori, $row_rinci->aset_id);
										$aset_image    = $this->bmn_model->get_aset_image_list($row_rinci->aset_kategori, $row_rinci->aset_id);
										$foto          = Modules::run('ebmn/transaksi/pengembalian_image_list', $row_rinci->peminjaman_id, 'PENGEMBALIAN');
										$cek_penugasan = $this->bmn_model->get_penugasan($row_rinci->internal_id);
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
											<td width="15%" class="tvalign"><?=$aset->nama_barang?></td>
											<td width="15%" class="tvalign"><?=$aset->merk?></td>
											<td width="10%" class="tvalign" align="center"><?php if ($row_rinci->aset_kategori == 3) { echo $aset->no_polisi; } else { echo date('Y', strtotime($aset->tanggal_perolehan)); } ?></td>
											<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_peminjaman)?></td>
											<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_pengembalian)?></td>
											<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_penyerahan)?></td>
											<td width="10%" class="tvalign" align="center"><?=$status?></td>
											<td width="5%" class="tvalign" align="center">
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