<table class="table table-sm table-bordered mb-0">
	<tr style="background: #445485;">
		<td align="center" class="align-middle fw800 text-white" width="34%">Komponen</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Target PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi PKPP (Sesuai Periode)</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi PKPP (Diluar Periode)</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi ST PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi ST Non PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Laporan Pending (Akumulasi)</td>
	</tr>
	<tr>
		<td>Peningkatan Kualitas SDM</td>
		<td align="center"><?=COUNT($target)?> <?php if (COUNT($target) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-target-sdm" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL" title="Lihat Rincian Program Kerja"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_in) + COUNT($realisasi_in2)?> <?php if ((COUNT($realisasi_in) + COUNT($realisasi_in2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-sdm-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:IN" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_out) + COUNT($realisasi_out2)?> <?php if ((COUNT($realisasi_out) + COUNT($realisasi_out2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-sdm-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:OUT" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_st)?> <?php if (COUNT($realisasi_st) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-sdm-st" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_st_non)?> <?php if (COUNT($realisasi_st_non) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-sdm-st-non" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($laporan_pending)?> <?php if (COUNT($laporan_pending) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-sdm-st-laporan" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL" title="Lihat Rincian Laporan Penugasan"><i class="fa fa-search"></i></a><?php } ?></td>
	</tr>
</table>