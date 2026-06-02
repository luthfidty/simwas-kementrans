<div class="table-responsive">
	<table id="" class="table table-bordered table-striped table-sm">
		<thead>
			<tr>
				<td class="align-middle" align="center" <?php if ($kategori == 'ALL') { echo 'rowspan="2"'; } ?>>No</td>
				<td class="align-middle" align="center" <?php if ($kategori == 'ALL') { echo 'rowspan="2"'; } ?>>Nama Pegawai</td>
				<td class="align-middle" align="center" <?php if ($kategori == 'ALL') { echo 'rowspan="2"'; } ?>>NIP Pegawai</td>
				<td class="align-middle" align="center" <?php if ($kategori == 'ALL') { echo 'rowspan="2"'; } ?>>Satuan Kerja</td>
				<?php
				if ($kategori == 'ALL') {
					?>
					<td class="align-middle" align="center" colspan="4">Jumlah Jam Pelajaran</td>
					<?php
				}
				?>
				<td class="align-middle" align="center" <?php if ($kategori == 'ALL') { echo 'rowspan="2"'; } ?>><?php if ($kategori == 'ALL') { echo 'Total JP'; } else { echo 'Total JP '.$kategori; } ?></td>
				<td class="align-middle" align="center" <?php if ($kategori == 'ALL') { echo 'rowspan="2"'; } ?>>Status</td>
			</tr>
			<?php
			if ($kategori == 'ALL') {
				?>
				<tr>
					<td class="align-middle" align="center">Fungsional</td>
					<td class="align-middle" align="center">Struktural</td>
					<td class="align-middle" align="center">Teknis</td>
					<td class="align-middle" align="center">Kursus</td>
				</tr>
				<?php
			}
			?>
		</thead>
		<tbody>
			<?php
			$no = 1;
			foreach ($result as $row) {
				$fungsional = $this->wai_diklat_model->get_jumlah_jp($tanggal_awal, $tanggal_akhir, 'FUNGSIONAL', $row->nip);
				$struktural = $this->wai_diklat_model->get_jumlah_jp($tanggal_awal, $tanggal_akhir, 'STRUKTURAL', $row->nip);
				$teknis     = $this->wai_diklat_model->get_jumlah_jp($tanggal_awal, $tanggal_akhir, 'TEKNIS', $row->nip);
				$kursus     = $this->wai_diklat_model->get_jumlah_jp($tanggal_awal, $tanggal_akhir, 'KURSUS', $row->nip);
				if ($kategori == 'ALL') {
					$all    = $this->wai_diklat_model->get_jumlah_jp($tanggal_awal, $tanggal_akhir, 'ALL', $row->nip);
				} else {
					$all    = $this->wai_diklat_model->get_jumlah_jp($tanggal_awal, $tanggal_akhir, $kategori, $row->nip);
				}

				if ($all->jam_pelajaran >= 20) {
					$status_text  = 'Tercapai';
					$status_label = '<span class="badge text-bg-success">Tercapai</span>';
				} else {
					$status_text  = 'Tidak Tercapai';
					$status_label = '<span class="badge text-bg-danger">Tidak Tercapai</span>';
				}

				if ($status != 'ALL') {
					if ($status == 1 && $status_text == 'Tercapai') {
						$show = true;
					} else if ($status == 1 && $status_text == 'Tidak Tercapai') {
						$show = false;
					} else if ($status == 0 && $status_text == 'Tidak Tercapai') {
						$show = true;
					} else if ($status == 0 && $status_text == 'Tercapai') {
						$show = false;
					} else {
						$show = true;
					}
				} else {
					$show = true;
				}

				if ($show) {
					?>
					<tr>
						<td align="center" width="1%"><?=$no++?>.</td>
						<td><?=$row->nama?></td>
						<td><?=$row->nip?></td>
						<td><?=$row->satuan_kerja?></td>
						<?php
						if ($kategori == 'ALL') {
							?>
							<td align="center">
								<?php
								if ($fungsional->jam_pelajaran > 0) {
									?>
									<button type="button" class="btn btn-xs btn-default open-detail" id="<?=$row->nip?>:FUNGSIONAL:<?=$row->nama?>" title="Lihat Rincian Diklat"><?=$fungsional->jam_pelajaran * 1?></button>
									<?php
								} else { echo $fungsional->jam_pelajaran * 1; }
								?>
							</td>
							<td align="center">
								<?php
								if ($struktural->jam_pelajaran > 0) {
									?>
									<button type="button" class="btn btn-xs btn-default open-detail" id="<?=$row->nip?>:STRUKTURAL:<?=$row->nama?>" title="Lihat Rincian Diklat"><?=$struktural->jam_pelajaran * 1?></button>
									<?php
								} else { echo $struktural->jam_pelajaran * 1; }
								?>
							</td>
							<td align="center">
								<?php
								if ($teknis->jam_pelajaran > 0) {
									?>
									<button type="button" class="btn btn-xs btn-default open-detail" id="<?=$row->nip?>:TEKNIS:<?=$row->nama?>" title="Lihat Rincian Diklat"><?=$teknis->jam_pelajaran * 1?></button>
									<?php
								} else { echo $teknis->jam_pelajaran * 1; }
								?>
							</td>
							<td align="center">
								<?php
								if ($kursus->jam_pelajaran > 0) {
									?>
									<button type="button" class="btn btn-xs btn-default open-detail" id="<?=$row->nip?>:KURSUS:<?=$row->nama?>" title="Lihat Rincian Diklat"><?=$kursus->jam_pelajaran * 1?></button>
									<?php
								} else { echo $kursus->jam_pelajaran * 1; }
								?>
							</td>
							<td align="center">
								<?php
								if ($all->jam_pelajaran > 0) {
									?>
									<button type="button" class="btn btn-xs btn-default open-detail" id="<?=$row->nip?>:ALL:<?=$row->nama?>" title="Lihat Rincian Diklat"><?=$all->jam_pelajaran * 1?></button>
									<?php
								} else { echo $all->jam_pelajaran * 1; }
								?>
							</td>
							<?php
						} else {
							?>
							<td align="center">
								<?php
								if ($all->jam_pelajaran > 0) {
									?>
									<button type="button" class="btn btn-xs btn-default open-detail" id="<?=$row->nip?>:<?=$kategori?>:<?=$row->nama?>" title="Lihat Rincian Diklat"><?=$all->jam_pelajaran * 1?></button>
									<?php
								} else { echo $all->jam_pelajaran * 1; }
								?>
							</td>
							<?php
						}
						?>
						<td align="center"><?=$status_label?></td>
					</tr>
					<?php
				}
			}
			?>
		</tbody>
	</table>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"ordering": true,
			"fixedHeader": true,
			"paging":   false,
			"buttons": [
				'colvis',
				'copyHtml5',
				// 'csvHtml5',
				// 'excelHtml5',
				// 'pdfHtml5',
				// 'print'
				],
		});
	});
</script>