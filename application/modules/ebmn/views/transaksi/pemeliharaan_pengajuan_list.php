<div class="row">
	<div class="col-sm-12">
		<h5 class="p-2 mb-0 ffSansSerif fs16 fw800 border text-white mb-3" style="background: #ff735c;border-radius: 10px;"><img class="form-loading dnone" src="<?php echo base_url(); ?>loading.gif"/> <i class="fa fa-info-circle"></i> Yuk pantau daftar pengajuan pemeliharaan / perbaikan anda disini</h5>
		<div style="overflow:auto;">
			<?php
			if ($data_pengajuan) 
			{
				?>
				<table class="table table-sm table-bordered" id="datatable2">
					<thead>
						<tr class="fw800">
							<td width="1%" class="tvalign py-4" align="center">#</td>
							<td width="10%" class="tvalign py-4" align="center">Nama</td>
							<td width="10%" class="tvalign py-4" align="center">Merk</td>
							<td width="10%" class="tvalign py-4" align="center">Metode</td>
							<td width="10%" class="tvalign py-4" align="center">Ref Peminjaman</td>
							<td width="5%" class="tvalign py-4" align="center">Tanggal Pengajuan</td>
							<td width="5%" class="tvalign py-4" align="center">Tanggal Penyerahan</td>
							<td width="5%" class="tvalign py-4" align="center">Tanggal Pengambilan</td>
							<td width="10%" class="tvalign py-4" align="center">Keterangan</td>
							<td width="10%" class="tvalign py-4" align="center">Perkiraan Biaya</td>
							<td width="10%" class="tvalign py-4" align="center">Status</td>
							<td width="5%" class="tvalign py-4" align="center">Aksi</td>
						</tr>
					</thead>
					<tbody>
						<?php
						foreach ($data_pengajuan as $row) 
						{
							$aset       		 = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
							$aset_image 		 = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
							$status_pemeliharaan = Modules::run('ebmn/ebmn/get_status_pemeliharaan', $row->pengajuan_status);

							$this->db->select("*");
							$this->db->from("z_spj_non");
							$this->db->where("deleted", 0);
							$this->db->where("id", $row->ref_nonperjadin_id);
							$cek_spj = $this->db->get()->row();

							if ($row->metode == 1) {
								$metode = 'Bagian Rumah Tangga';
							} else {
								$metode = 'Mandiri';
							}

							if ($row->nomor_peminjaman == '') {
								$ref_peminjaman = '-';
							} else {
								$ref_peminjaman = '<b class="fcgreen detail-surat-peminjaman" id="'.$row->kode_pengajuan_peminjaman.'">'.$row->nomor_peminjaman.'</b>';
							}
							?>
							<tr class="tr-border-hover">
								<td align="center" class="tvalign open-detail" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>">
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
								<td class="tvalign"><?=$aset->nama_barang?></td>
								<td class="tvalign"><?=$aset->merk?></td>
								<td class="tvalign"><?=$metode?></td>
								<td class="tvalign" align="center"><?=$ref_peminjaman?></td>
								<td class="tvalign" align="center"><?=tanggal2($row->tanggal_pengajuan)?></td>
								<td class="tvalign" align="center"><?=tanggal2($row->tanggal_penyerahan)?></td>
								<td class="tvalign" align="center"><?php if ($row->tanggal_pengambilan != '') { echo tanggal2($row->tanggal_pengambilan); } else { echo '-'; } ?></td>
								<td class="tvalign"><?=$row->keterangan?></td>
								<td class="tvalign" align="center"><?php if ($row->perkiraan_biaya != '') { echo $row->perkiraan_biaya; } else { echo '-'; } ?></td>
								<td class="tvalign" align="center"><?=$status_pemeliharaan?></td>
								<td class="tvalign" align="center">
									<button type="button" class="btn btn-xs btn-default detail-pengajuan" id="<?=$row->kode_pengajuan?>" title="Rincian Pengajuan"><i class="fa fa-search"></i></button>
									<?php
									if ($row->pengajuan_status == 9) {
										if ($cek_spj) {
											?>
											<a href="<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/<?=base64_encode($cek_spj->id)?>" target="_blank" class="btn btn-xs btn-success" id="<?=$row->kode_pengajuan?>" title="Lihat SPJ"><i class="fa fa-money"></i></a>
											<?php
										} else {
											?>
											<a href="<?=site_url()?>espj/transaksi/pengajuan_nonperjadin/?pemeliharaan_kode=<?=$row->kode_pengajuan?>" target="_blank" class="btn btn-xs btn-success" id="<?=$row->kode_pengajuan?>" title="Buat SPJ"><i class="fa fa-plus"></i></a>
											<?php
										}
									}
									?>
									<?php
									if ($row->metode == 2 && $row->pengajuan_status == 7) {
										?>
										<button type="button" class="btn btn-xs btn-info perbaiki-vendor" id="<?=$row->kode_pengajuan?>:8" title="Proses Perbaikan Ke Vendor"><i class="fa fa-wrench"></i></button>
										<?php
									} else if ($row->metode == 2 && $row->pengajuan_status == 8) {
										?>
										<button type="button" class="btn btn-xs btn-success proses-selesai" id="<?=$row->kode_pengajuan?>:9" title="Proses Selesai"><i class="fa fa-check"></i></button>
										<?php
									}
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
				<div class="bg-white text-center border mb-3">
					<img class="w-25" src="<?=base_url()?>uploads/empty-bmn2.png">
					<h4 class="fw800 ffSansSerif"><b>Histori pemeliharaan / perbaikan kosong!</b></h4>
					<h5 class="fw400 fs16">Anda belum pernah melakukan pengajuan</h5>
					<br>
					<br>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</div>
<script>
	$(document).ready(function () {
		$("#datatable3").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering": false,
			"scrollY": 500,
			"scrollX": true,
			"buttons": [
				'copyHtml5',
				],
		});
	});
</script>