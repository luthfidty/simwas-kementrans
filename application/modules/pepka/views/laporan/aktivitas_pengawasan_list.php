<table class="table table-sm table-bordered mb-0">
	<tr style="background: #445485;">
		<td align="center" class="align-middle fw800 text-white">Satuan Kerja</td>
        <?php
        foreach ($tipe_pengawasan as $row_tipe) {
            ?>
		    <td align="center" class="align-middle fw800 text-white" width="12%"><?=$row_tipe->nama?></td>
            <?php
        }
        ?>
	</tr>
	<?php
	foreach ($satuan_kerja as $row) {
		?>
		<tr>
			<td><?=$row->nama?></td>
            <?php
            foreach ($tipe_pengawasan as $row_tipe) {
                $jumlah = $this->pepka_program_kerja_model->get_list_aktivitas_pengawasan($tanggal_awal, $tanggal_akhir, $row->id, $row_tipe->id);
                ?>
			    <td align="center"><?=COUNT($jumlah)?> <?php if (COUNT($jumlah) > 0) { ?><a class="btn bg-gradient-warning btn-xs action-detail" id="<?=$row->id?>:<?=$row_tipe->id?>" title="Lihat Rincian Pengawasan"><i class="fa fa-search"></i></a><?php } ?></td>
                <?php
            }
            ?>
		</tr>
		<?php
	}
	?>
	<tr style="background: #cccccc;">
		<td align="center" class="align-middle fw800">Total</td>
        <?php
        foreach ($tipe_pengawasan as $row_tipe) {
            $total = $this->pepka_program_kerja_model->get_list_aktivitas_pengawasan($tanggal_awal, $tanggal_akhir, 'ALL', $row_tipe->id);
            ?>
            <td align="center"><?=COUNT($total)?></td>
            <?php
        }
        ?>
	</tr>
</table>