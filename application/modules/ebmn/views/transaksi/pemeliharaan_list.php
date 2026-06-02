<div class="row">
	<div class="col-sm-6">
		<h5 class="py-2 mb-0 text-center ffSansSerif fs16 fw800 border mb-3" style="border-radius: 10px;"><img class="form-loading dnone" src="<?php echo base_url(); ?>loading.gif"/> Daftar Aset Yang Dipinjam</h5>
		<div style="overflow:auto;">
			<?php
			if ($data_peminjam) 
			{
				?>
				<table class="table table-sm table-bordered" id="datatable1">
					<thead>
						<tr class="fw800">
							<td width="1%" class="tvalign py-4" align="center">#</td>
							<td width="1%" class="tvalign py-4" align="center">Kode</td>
							<td width="1%" class="tvalign py-4" align="center">NUP</td>
							<td width="10%" class="tvalign py-4" align="center">Nama</td>
							<td width="10%" class="tvalign py-4" align="center">Merk</td>
							<td width="1%" class="tvalign py-4" align="center">Aksi</td>
						</tr>
					</thead>
					<tbody>
						<?php
						foreach ($data_peminjam as $row) 
						{
							$aset       = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
							$aset_image = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);

							if ($aset->status != 3) {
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
									<td class="tvalign" align="center"><?=$aset->kode_barang?></td>
									<td class="tvalign" align="center"><?=$aset->nup?></td>
									<td class="tvalign"><?=$aset->nama_barang?></td>
									<td class="tvalign"><?=$aset->merk?></td>
									<td class="tvalign" align="center">
										<button type="button" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>:<?=$row->id?>" class="btn btn-sm btn-success border-white text-white ajukan">Ajukan</button>
										<!-- <i class="fa fa-eye open-detail" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>" title="Cek Detail"></i> -->
									</td>
								</tr>
								<?php
							}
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
					<img class="w-50" src="<?=base_url()?>uploads/empty-bmn2.png">
					<h4 class="fw800 ffSansSerif"><b>Yah tidak di temukan!</b></h4>
					<h5 class="fw400 fs16">Belum ada data aset yang dipinjam</h5>
					<br>
					<a href="<?=site_url()?>ebmn/transaksi/peminjaman" class="btn btn-light btn-sm">Yuk pinjam disini</a>
					<br>
					<br>
				</div>
				<?php
			}
			?>
		</div>
	</div>
	<div class="col-sm-6">
		<h5 class="py-2 mb-0 text-center ffSansSerif fs16 fw800 border mb-3" style="border-radius: 10px;"><img class="form-loading dnone" src="<?php echo base_url(); ?>loading.gif"/> Daftar Aset ITJEN</h5>
		<div style="overflow:auto;">
			<?php
			if ($data_aset) 
			{
				?>
				<table class="table table-sm table-bordered" id="datatable2">
					<thead>
						<tr class="fw800">
							<td width="1%" class="tvalign py-4" align="center">#</td>
							<td width="1%" class="tvalign py-4" align="center">Kode</td>
							<td width="1%" class="tvalign py-4" align="center">NUP</td>
							<td width="10%" class="tvalign py-4" align="center">Nama</td>
							<td width="10%" class="tvalign py-4" align="center">Merk</td>
							<td width="1%" class="tvalign py-4" align="center">Aksi</td>
						</tr>
					</thead>
					<tbody>
						<?php
						foreach ($data_aset as $row) 
						{
							$aset_image = $this->bmn_model->get_aset_image_list($row['kategori'], $row['id']);
							?>
							<tr class="tr-border-hover">
								<td align="center" class="tvalign open-detail" id="<?=$row['id']?>:<?=$row['kategori']?>">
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
								<td class="tvalign" align="center"><?=$row['kode_barang']?></td>
								<td class="tvalign" align="center"><?=$row['nup']?></td>
								<td class="tvalign"><?=$row['nama_barang']?></td>
								<td class="tvalign"><?=$row['merk']?></td>
								<td class="tvalign" align="center">
									<button type="button" id="<?=$row['id']?>:<?=$row['kategori']?>:0" class="btn btn-sm btn-success border-white text-white ajukan">Ajukan</button>
									<!-- <i class="fa fa-eye open-detail" id="<?=$row['id']?>:<?=$row['kategori']?>" title="Cek Detail"></i> -->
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
					<img class="w-50" src="<?=base_url()?>uploads/empty-bmn2.png">
					<h4 class="fw800 ffSansSerif"><b>Yah tidak di temukan!</b></h4>
					<h5 class="fw400 fs16">Data aset tidak ditemukan</h5>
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
		$("#datatable1").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering": false,
			"scrollY": 400,
			"scrollX": true,
			"buttons": [
				'copyHtml5',
				],
		});

		$("#datatable2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering": false,
			"scrollY": 400,
			"scrollX": true,
			"buttons": [
				'copyHtml5',
				],
		});
	});
</script>