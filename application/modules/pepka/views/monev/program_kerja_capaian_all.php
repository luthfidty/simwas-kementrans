<table class="table table-sm table-bordered mb-0">
	<tr style="background: #445485;">
		<td align="center" class="align-middle fw800 text-white" width="34%">Satuan Kerja</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Target PKPT/PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi PKPT/PKPP (Sesuai Periode)</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi PKPT/PKPP (Diluar Periode)</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi ST PKPT/PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi ST Non PKPT/PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Laporan Pending (Akumulasi)</td>
	</tr>
	<?php
	$ttarget 		   = 0;
	$trealisasi_in     = 0;
	$trealisasi_out    = 0;
	$trealisasi_st     = 0;
	$trealisasi_st_non = 0;
	$tlaporan_pending  = 0;
	foreach ($result as $row) {
		$target             = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi($tanggal_awal, $tanggal_akhir, $row->id, 'ALL');
		$realisasi_in       = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana($tanggal_awal, $tanggal_akhir, $row->id, 'ALL', 'IN');
		$realisasi_in_pkpt  = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana2($tanggal_awal, $tanggal_akhir, $row->id, 'ALL', 'IN');
		$realisasi_out      = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana($tanggal_awal, $tanggal_akhir, $row->id, 'ALL', 'OUT');
		$realisasi_out_pkpt = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana2($tanggal_awal, $tanggal_akhir, $row->id, 'ALL', 'OUT');
		$realisasi_st       = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_st($tanggal_awal, $tanggal_akhir, $row->id, 'ALL', 'ALL', 'ALL');
		$realisasi_st_non   = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_st_non($tanggal_awal, $tanggal_akhir, $row->id, 'ALL', 'ALL', 'ALL');
		$laporan_pending    = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_st_laporan($tanggal_awal, $tanggal_akhir, $row->id, 'ALL', 'ALL', 'ALL');

		$ttarget 		   += COUNT($target);
		$trealisasi_in     += COUNT($realisasi_in) + COUNT($realisasi_in_pkpt);
		$trealisasi_out    += COUNT($realisasi_out) + COUNT($realisasi_out_pkpt);
		$trealisasi_st     += COUNT($realisasi_st);
		$trealisasi_st_non += COUNT($realisasi_st_non);
		$tlaporan_pending  += COUNT($laporan_pending);
		?>
		<tr>
			<td><?=$row->nama?></td>
			<td align="center"><?=COUNT($target)?> <?php if (COUNT($target) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-target-all" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->id?>:ALL" title="Lihat Rincian Program Kerja"><i class="fa fa-search"></i></a><?php } ?></td>
			<td align="center"><?=COUNT($realisasi_in) + COUNT($realisasi_in_pkpt)?> <?php if ((COUNT($realisasi_in) + COUNT($realisasi_in_pkpt)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-realisasi-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->id?>:ALL:IN" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
			<td align="center"><?=COUNT($realisasi_out) + COUNT($realisasi_out_pkpt)?> <?php if ((COUNT($realisasi_out) + COUNT($realisasi_out_pkpt)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-realisasi-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->id?>:ALL:OUT" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
			<td align="center"><?=COUNT($realisasi_st)?> <?php if (COUNT($realisasi_st) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-realisasi-st" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->id?>:ALL:ALL:ALL" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
			<td align="center"><?=COUNT($realisasi_st_non)?> <?php if (COUNT($realisasi_st_non) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-realisasi-st-non" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->id?>:ALL:ALL:ALL" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
			<td align="center"><?=COUNT($laporan_pending)?> <?php if (COUNT($laporan_pending) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-realisasi-st-laporan" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->id?>:ALL:ALL:ALL" title="Lihat Rincian Laporan Penugasan"><i class="fa fa-search"></i></a><?php } ?></td>
		</tr>
		<?php
	}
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
<br>
<table class="table table-sm table-bordered mb-0">
	<tr style="background: #445485;">
		<td align="center" class="align-middle fw800 text-white" width="34%">Tim Kerja</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Target PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi PKPP (Sesuai Periode)</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi PKPP (Diluar Periode)</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi ST PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Realisasi ST Non PKPP</td>
		<td align="center" class="align-middle fw800 text-white" width="11%">Laporan Pending (Akumulasi)</td>
	</tr>
	<?php
	$ttarget2 		    = 0;
	$trealisasi_in2     = 0;
	$trealisasi_out2    = 0;
	$trealisasi_st2     = 0;
	$trealisasi_st_non2 = 0;
	$tlaporan_pending2  = 0;
	foreach ($result2 as $row) {
		$target2             = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi($tanggal_awal, $tanggal_akhir, $row->inspektorat_id, $row->id);
		$realisasi_in2       = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana($tanggal_awal, $tanggal_akhir, $row->inspektorat_id, $row->id, 'IN');
		$realisasi_in_pkpt2  = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana2($tanggal_awal, $tanggal_akhir, $row->inspektorat_id, $row->id, 'IN');
		$realisasi_out2      = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana($tanggal_awal, $tanggal_akhir, $row->inspektorat_id, $row->id, 'OUT');
		$realisasi_out_pkpt2 = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana2($tanggal_awal, $tanggal_akhir, $row->inspektorat_id, $row->id, 'OUT');
		$realisasi_st2     	 = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_st($tanggal_awal, $tanggal_akhir, $row->inspektorat_id, $row->id, 'ALL', 'ALL');
		$realisasi_st_non2 	 = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_st_non($tanggal_awal, $tanggal_akhir, $row->inspektorat_id, $row->id, 'ALL', 'ALL');
		$laporan_pending2  	 = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_st_laporan($tanggal_awal, $tanggal_akhir, $row->inspektorat_id, $row->id, 'ALL', 'ALL');

		$ttarget2 		    += COUNT($target2);
		$trealisasi_in2     += COUNT($realisasi_in2) + COUNT($realisasi_in_pkpt2);
		$trealisasi_out2    += COUNT($realisasi_out2) + COUNT($realisasi_out_pkpt2);
		$trealisasi_st2     += COUNT($realisasi_st2);
		$trealisasi_st_non2 += COUNT($realisasi_st_non2);
		$tlaporan_pending2  += COUNT($laporan_pending2);
		?>
		<tr>
			<td><?=$row->nama?></td>
			<td align="center"><?=COUNT($target2)?> <?php if (COUNT($target2) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-target-all" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->inspektorat_id?>:<?=$row->id?>" title="Lihat Rincian Program Kerja"><i class="fa fa-search"></i></a><?php } ?></td>
			<td align="center"><?=COUNT($realisasi_in2) + COUNT($realisasi_in_pkpt2)?> <?php if ((COUNT($realisasi_in2) + COUNT($realisasi_in_pkpt2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-realisasi-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->inspektorat_id?>:<?=$row->id?>:IN" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
			<td align="center"><?=COUNT($realisasi_out2) + COUNT($realisasi_out_pkpt2)?> <?php if ((COUNT($realisasi_out2) + COUNT($realisasi_out_pkpt2)) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-realisasi-rencana" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->inspektorat_id?>:<?=$row->id?>:OUT" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
			<td align="center"><?=COUNT($realisasi_st2)?> <?php if (COUNT($realisasi_st2) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-realisasi-st" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->inspektorat_id?>:<?=$row->id?>:ALL:ALL" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
			<td align="center"><?=COUNT($realisasi_st_non2)?> <?php if (COUNT($realisasi_st_non2) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-realisasi-st-non" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->inspektorat_id?>:<?=$row->id?>:ALL:ALL" title="Lihat Rincian Realisasi"><i class="fa fa-search"></i></a><?php } ?></td>
			<td align="center"><?=COUNT($laporan_pending2)?> <?php if (COUNT($laporan_pending2) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-realisasi-st-laporan" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$row->inspektorat_id?>:<?=$row->id?>:ALL:ALL" title="Lihat Rincian Laporan Penugasan"><i class="fa fa-search"></i></a><?php } ?></td>
		</tr>
		<?php
	}
	?>
	<tr style="background: #cccccc;">
		<td align="center" class="align-middle fw800">Total</td>
		<td align="center"><?=$ttarget2?></td>
		<td align="center"><?=$trealisasi_in2?></td>
		<td align="center"><?=$trealisasi_out2?></td>
		<td align="center"><?=$trealisasi_st2?></td>
		<td align="center"><?=$trealisasi_st_non2?></td>
		<td align="center"><?=$tlaporan_pending2?></td>
	</tr>
</table>