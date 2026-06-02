<table class="table table-sm table-bordered mb-0">
	<tr style="background: #445485;">
		<td align="center" class="align-middle fw800 text-white" width="34%">Sub Komponen</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Target PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi PKPP (Sesuai Periode)</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi PKPP (Diluar Periode)</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi ST PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi ST Non PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Laporan Pending (Akumulasi)</td>
	</tr>
	<tr>
		<td>RB</td>
		<td align="center"><?=COUNT($target_rb)?> <?php if (COUNT($target_rb) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-target-takel" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:RB Itjen" title="Lihat Rincian Program Kerja"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_in_rb) + COUNT($realisasi_in_rb2)?> <?php if ((COUNT($realisasi_in_rb) + COUNT($realisasi_in_rb2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:IN:RB Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_out_rb) + COUNT($realisasi_out_rb2)?> <?php if ((COUNT($realisasi_out_rb) + COUNT($realisasi_out_rb2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:OUT:RB Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_st_rb)?> <?php if (COUNT($realisasi_st_rb) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:RB Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_st_non_rb)?> <?php if (COUNT($realisasi_st_non_rb) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st-non" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:RB Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($laporan_pending_rb)?> <?php if (COUNT($laporan_pending_rb) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st-laporan" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:RB Itjen" title="Lihat Rincian Laporan Penugasan"><i class="fa fa-search"></i></a><?php } ?></td>
	</tr>
	<tr>
		<td>AKIP</td>
		<td align="center"><?=COUNT($target_akip)?> <?php if (COUNT($target_akip) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-target-takel" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:AKIP Itjen" title="Lihat Rincian Program Kerja"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_in_akip) + COUNT($realisasi_in_akip2)?> <?php if ((COUNT($realisasi_in_akip) + COUNT($realisasi_in_akip2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:IN:AKIP Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_out_akip) + COUNT($realisasi_out_akip2)?> <?php if ((COUNT($realisasi_out_akip) + COUNT($realisasi_out_akip2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:OUT:AKIP Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_st_akip)?> <?php if (COUNT($realisasi_st_akip) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:AKIP Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_st_non_akip)?> <?php if (COUNT($realisasi_st_non_akip) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st-non" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:AKIP Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($laporan_pending_akip)?> <?php if (COUNT($laporan_pending_akip) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st-laporan" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:AKIP Itjen" title="Lihat Rincian Laporan Penugasan"><i class="fa fa-search"></i></a><?php } ?></td>
	</tr>
	<tr>
		<td>SPIP</td>
		<td align="center"><?=COUNT($target_spip)?> <?php if (COUNT($target_spip) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-target-takel" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:SPIP Itjen" title="Lihat Rincian Program Kerja"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_in_spip) + COUNT($realisasi_in_spip2)?> <?php if ((COUNT($realisasi_in_spip) + COUNT($realisasi_in_spip2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:IN:SPIP Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_out_spip) + COUNT($realisasi_out_spip2)?> <?php if ((COUNT($realisasi_out_spip) + COUNT($realisasi_out_spip2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:OUT:SPIP Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_st_spip)?> <?php if (COUNT($realisasi_st_spip) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:SPIP Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_st_non_spip)?> <?php if (COUNT($realisasi_st_non_spip) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st-non" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:SPIP Itjen" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($laporan_pending_spip)?> <?php if (COUNT($laporan_pending_spip) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st-laporan" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:SPIP Itjen" title="Lihat Rincian Laporan Penugasan"><i class="fa fa-search"></i></a><?php } ?></td>
	</tr>
	<tr>
		<td>IACM</td>
		<td align="center"><?=COUNT($target_iacm)?> <?php if (COUNT($target_iacm) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-target-takel" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:IACM" title="Lihat Rincian Program Kerja"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_in_iacm) + COUNT($realisasi_in_iacm2)?> <?php if ((COUNT($realisasi_in_iacm) + COUNT($realisasi_in_iacm2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:IN:IACM" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_out_iacm) + COUNT($realisasi_out_iacm2)?> <?php if ((COUNT($realisasi_out_iacm) + COUNT($realisasi_out_iacm2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:OUT:IACM" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_st_iacm)?> <?php if (COUNT($realisasi_st_iacm) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:IACM" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($realisasi_st_non_iacm)?> <?php if (COUNT($realisasi_st_non_iacm) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st-non" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:IACM" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
		<td align="center"><?=COUNT($laporan_pending_iacm)?> <?php if (COUNT($laporan_pending_iacm) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-takel-st-laporan" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:ALL:ALL:ALL:ALL:IACM" title="Lihat Rincian Laporan Penugasan"><i class="fa fa-search"></i></a><?php } ?></td>
	</tr>
	<?php
	$ttarget 	       = COUNT($target_rb) + COUNT($target_akip) + COUNT($target_spip) + COUNT($target_iacm);
	$trealisasi_in     = COUNT($realisasi_in_rb) + COUNT($realisasi_in_rb2) + COUNT($realisasi_in_akip) + COUNT($realisasi_in_akip2) + COUNT($realisasi_in_spip) + COUNT($realisasi_in_spip2) + COUNT($realisasi_in_iacm) + COUNT($realisasi_in_iacm2);
	$trealisasi_out    = COUNT($realisasi_out_rb) + COUNT($realisasi_out_rb2) + COUNT($realisasi_out_akip) + COUNT($realisasi_out_akip2) + COUNT($realisasi_out_spip) + COUNT($realisasi_out_spip2) + COUNT($realisasi_out_iacm) + COUNT($realisasi_out_iacm2);
	$trealisasi_st     = COUNT($realisasi_st_rb) + COUNT($realisasi_st_akip) + COUNT($realisasi_st_spip) + COUNT($realisasi_st_iacm);
	$trealisasi_st_non = COUNT($realisasi_st_non_rb) + COUNT($realisasi_st_non_akip) + COUNT($realisasi_st_non_spip) + COUNT($realisasi_st_non_iacm);
	$tlaporan_pending  = COUNT($laporan_pending_rb) + COUNT($laporan_pending_akip) + COUNT($laporan_pending_spip) + COUNT($laporan_pending_iacm);
	?>
	<tr style="background: #cccccc;">
		<td align="center" class="align-middle fw800">Total</td>
		<td align="center"><?=$ttarget?></td>
		<td align="center"><?=$trealisasi_in?></td>
		<td align="center"><?=$trealisasi_out?></td>
		<td align="center"><?=$trealisasi_st?></td>
		<td align="center"><?=$trealisasi_st_non?></td>
		<td align="center"><?=$tlaporan_pending?></td>
	</tr>
</table>