<?php
if ($result_perencanaan) {
	echo "<table class='table table-bordered table-sm mb-0'>";
	echo "<tr class='fw800 fcgrey'>";
	echo "<td width='15%'>Satuan Kerja/Tim Kerja</td>";
	echo "<td width='15%'>Indikator PK</td>";
	echo "<td width='15%'>Risiko Kejadian</td>";
	echo "<td width='15%'>Rincian Tahapan</td>";
	echo "<td width='15%'>Output/Produk/Hasil</td>";
	echo "<td width='10%'>Tanggal Rencana Penugasan</td>";
	echo "<td width='1%'>ST</td>";
	echo "<td width='7%'>Anggaran</td>";
	echo "<td width='7%'>Status</td>";
	echo "<td width='1%'></td>";
	echo "</tr>";
	foreach ($result_perencanaan as $row_perencanaan) {
		if ($row_perencanaan->status == '1') {
			$status_pengajuan = '<span class="badge badge-warning">Sedang Diajukan</span>';
		} else if ($row_perencanaan->status == '2') {
			$status_pengajuan = '<span class="badge badge-success">Telah Disetujui</span>';
		} else if ($row_perencanaan->status == '3') {
			$status_pengajuan = '<span class="badge badge-danger">Telah Ditolak</span>';
		} else {
			$status_pengajuan = '<span class="badge badge-secondary">Belum Diajukan</span>';
		}

		if ($row_perencanaan->jumlah_realisasi > 0) {
			$jumlah_realisasi = '<span data-toggle="collapse" data-target="#tr-'.$row_perencanaan->kode.'" aria-expanded="false" aria-controls="tr-'.$row_perencanaan->kode.'" class="accordion-toggle badge badge-success open-list-realisasi">'.$row_perencanaan->jumlah_realisasi.'</span>';
		} else {
			$jumlah_realisasi = '<span class="badge badge-danger">0</span>';
		}
		?>
		<tr>
			<td><?=$row_perencanaan->satuan_kerja?> - <?=$row_perencanaan->tim_kerja?></td>
			<td><?=$row_perencanaan->indikator_pk?></td>
			<td><?=$row_perencanaan->risiko_kejadian?></td>
			<td><?=$row_perencanaan->rincian_tahapan?></td>
			<td><?=$row_perencanaan->output?></td>
			<td><?php if ($row_perencanaan->start_date == $row_perencanaan->end_date) { echo tanggal2($row_perencanaan->start_date); } else { echo tanggal2($row_perencanaan->start_date).' - '.tanggal2($row_perencanaan->end_date); } ?></td>
			<td align="center"><?=$jumlah_realisasi?></td>
			<td align="right"><?=rupiah2($row_perencanaan->anggaran_nominal)?></td>
			<td align="center"><?=$status_pengajuan?></td>
			<td align="center">
				<div class="btn-group">
					<button type="button" class="btn btn-sm btn-default detail-perencanaan" title="Detail <?=$row_perencanaan->kategori?>" id="<?=$row_perencanaan->tahun?>|<?=$row_perencanaan->kode_program?>|<?=$row_perencanaan->uraian_program?>|<?=$row_perencanaan->kode_kegiatan?>|<?=$row_perencanaan->uraian_kegiatan?>|<?=$row_perencanaan->kode_output?>|<?=$row_perencanaan->uraian_output?>|<?=$row_perencanaan->kode_rincian_output?>|<?=$row_perencanaan->rincian_output?>|<?=$row_perencanaan->kode_detail_ro?>|<?=$row_perencanaan->detail_ro?>|<?=$row_perencanaan->kode_sub_detail_ro?>|<?=$row_perencanaan->sub_detail_ro?>|<?=$row_perencanaan->id?>"><i class="fa fa-search"></i></button>
					<?php
					if ($row_perencanaan->status == '2') {
						?>
						<button type="button" class="btn btn-sm btn-default realisasi-perencanaan" title="Realisasi <?=$row_perencanaan->kategori?>" id="<?=$row_perencanaan->id?>"><i class="fa fa-share"></i></button>
						<?php
						if ($cek_periode_revisi) {
							?>
							<button type="button" class="btn btn-sm btn-danger revisi-perencanaan" title="Revisi <?=$row_perencanaan->kategori?>" id="<?=$row_perencanaan->tahun?>|<?=$row_perencanaan->kode_program?>|<?=$row_perencanaan->uraian_program?>|<?=$row_perencanaan->kode_kegiatan?>|<?=$row_perencanaan->uraian_kegiatan?>|<?=$row_perencanaan->kode_output?>|<?=$row_perencanaan->uraian_output?>|<?=$row_perencanaan->kode_rincian_output?>|<?=$row_perencanaan->rincian_output?>|<?=$row_perencanaan->kode_detail_ro?>|<?=$row_perencanaan->detail_ro?>|<?=$row_perencanaan->kode_sub_detail_ro?>|<?=$row_perencanaan->sub_detail_ro?>|<?=$row_perencanaan->id?>"><i class="fa fa-edit"></i></button>
							<?php
						}
						?>
						<?php
					} else if ($row_perencanaan->status == '0' || $row_perencanaan->status == '3') {
						?>
						<button type="button" class="btn btn-sm btn-default manage-perencanaan" title="Ubah <?=$row_perencanaan->kategori?>" id="<?=$row_perencanaan->tahun?>|<?=$row_perencanaan->kode_program?>|<?=$row_perencanaan->uraian_program?>|<?=$row_perencanaan->kode_kegiatan?>|<?=$row_perencanaan->uraian_kegiatan?>|<?=$row_perencanaan->kode_output?>|<?=$row_perencanaan->uraian_output?>|<?=$row_perencanaan->kode_rincian_output?>|<?=$row_perencanaan->rincian_output?>|<?=$row_perencanaan->kode_detail_ro?>|<?=$row_perencanaan->detail_ro?>|<?=$row_perencanaan->kode_sub_detail_ro?>|<?=$row_perencanaan->sub_detail_ro?>|<?=$row_perencanaan->id?>"><i class="fa fa-pencil"></i></button>
						<button type="button" class="btn btn-sm btn-default duplicate-perencanaan" title="Duplikasi <?=$row_perencanaan->kategori?>" id="<?=$row_perencanaan->tahun?>|<?=$row_perencanaan->kode_program?>|<?=$row_perencanaan->uraian_program?>|<?=$row_perencanaan->kode_kegiatan?>|<?=$row_perencanaan->uraian_kegiatan?>|<?=$row_perencanaan->kode_output?>|<?=$row_perencanaan->uraian_output?>|<?=$row_perencanaan->kode_rincian_output?>|<?=$row_perencanaan->rincian_output?>|<?=$row_perencanaan->kode_detail_ro?>|<?=$row_perencanaan->detail_ro?>|<?=$row_perencanaan->kode_sub_detail_ro?>|<?=$row_perencanaan->sub_detail_ro?>|<?=$row_perencanaan->id?>"><i class="fa fa-recycle"></i></button>
						<button type="button" class="btn btn-sm btn-danger delete-perencanaan" title="Hapus <?=$row_perencanaan->kategori?>" id="<?=$row_perencanaan->tahun?>|<?=$row_perencanaan->kode_program?>|<?=$row_perencanaan->kode_kegiatan?>|<?=$row_perencanaan->kode_output?>|<?=$row_perencanaan->kode_rincian_output?>|<?=$row_perencanaan->kode_detail_ro?>|<?=$row_perencanaan->kode_sub_detail_ro?>|<?=$row_perencanaan->id?>"><i class="fa fa-trash"></i></button>
						<?php
					}
					?>
				</div>
			</td>
		</tr>
		<tr>
			<td class="hiddenRow" colspan="10">
				<div class="accordian-body collapse" id="tr-<?=$row_perencanaan->kode?>" data-parent="#dataTable-header">
					tes
				</div>
			</td>
			<td class="dnone"></td>
			<td class="dnone"></td>
			<td class="dnone"></td>
			<td class="dnone"></td>
			<td class="dnone"></td>
			<td class="dnone"></td>
			<td class="dnone"></td>
			<td class="dnone"></td>
			<td class="dnone"></td>
		</tr>
		<?php
	}
	echo "</table>";
} else {
	echo " ";
}
?>