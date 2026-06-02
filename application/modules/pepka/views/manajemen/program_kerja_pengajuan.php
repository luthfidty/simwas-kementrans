<div class="fs14 ffRoboto">
	<table class="table fs14 ffRoboto table-bordered table-sm mb-0 mt-2">
		<thead>
			<tr class="fw600 ffSystemUi" style="background:#c3e3ff;">
				<td colspan="9" align="center">HISTORI PENGAJUAN RENCANA KERJA TAHUNAN</td>
			</tr>
			<tr class="bg-aliceblue">
				<td align="center">Tahun</td>
				<td align="center">Revisi Ke</td>
				<td align="center">Kode Pengajuan</td>
				<td align="center">Tanggal Pengajuan</td>
				<td align="center">Satuan Kerja</td>
				<td align="center">Keterangan</td>
				<td align="center">Jumlah Usulan</td>
				<td align="center">Jumlah Anggaran</td>
				<td align="center">Status</td>
			</tr>
		</thead>
		<tbody>
			<?php
			if ($result_pengajuan) {
				?>
				<?php
				$total_anggaran = 0;
				$total_usulan   = 0;
				foreach ($result_pengajuan as $row_pengajuan) {
					$jumlah_usulan = COUNT($this->pepka_program_kerja_model->get_list_program_kerja_usulan($row_pengajuan->kode));

					if ($row_pengajuan->revisi_ke == '1') {
						$revisi_ke = 'Revisi Triwulan I';
					} else if ($row_pengajuan->revisi_ke == '2') {
						$revisi_ke = 'Revisi Triwulan II';
					} else if ($row_pengajuan->revisi_ke == '3') {
						$revisi_ke = 'Revisi Triwulan III';
					} else if ($row_pengajuan->revisi_ke == '4') {
						$revisi_ke = 'Revisi Triwulan IV';
					} else {
						$revisi_ke = 'RKT Awal';
					}

					if ($row_pengajuan->status == '1') {
						$status = 'Sedang Diajukan';
					} else if ($row_pengajuan->status == '2') {
						$status = 'Telah Disetujui';
					} else if ($row_pengajuan->status == '3') {
						$status = 'Telah Ditolak';
					} else {
						$status = 'Belum Diajukan';
					}

					$total_anggaran += $row_pengajuan->jumlah_anggaran;
					$total_usulan   += $jumlah_usulan;
					?>
					<tr>
						<td><?=$row_pengajuan->tahun?></td>
						<td><?=$revisi_ke?></td>
						<td><?=$row_pengajuan->kode?></td>
						<td><?=tanggal2($row_pengajuan->tanggal)?></td>
						<td><?=$row_pengajuan->satuan_kerja?></td>
						<td><?=$row_pengajuan->keterangan?></td>
						<td align="center"><?=$jumlah_usulan?></td>
						<td align="right"><?=rupiah2($row_pengajuan->jumlah_anggaran)?></td>
						<td align="center"><?=$status?></td>
					</tr>
					<?php
				}
			} else {
				?>
				<tr style="background:#eebcc1;">
					<td align="center" colspan="9"><i class="fa fa-info-circle"></i> Histori pengajuan belum tersedia</td>
				</tr>
				<?php
			}
			?>
		</tbody>
		<!-- <tfoot>
			<tr>
				<td align="center" colspan="6">Total</td>
				<td align="center"><?=rupiah2($total_usulan)?></td>
				<td align="right"><?=rupiah2($total_anggaran)?></td>
				<td></td>
			</tr>
		</tfoot> -->
	</table>


	<?php
	if ($result_perencanaan) {
		?>
		<?php echo form_open($this->uri->uri_string(), 'id="form-pengajuan" class="form-horizontal form-validation" '); ?>
		<table class="table fs14 ffRoboto table-bordered table-sm mb-0 mt-2">
			<tr class="fw600 ffSystemUi" style="background:#c3e3ff;">
				<td align="center" colspan="8">FORMULIR PENGAJUAN RENCANA KERJA TAHUNAN</td>
			</tr>
			<tr class="bg-aliceblue">
				<td align="center" width="15%">Satuan Kerja</td>
				<td align="center" width="15%">Indikator PK</td>
				<td align="center" width="15%">Risiko Kejadian</td>
				<td align="center" width="15%">Rincian Tahapan</td>
				<td align="center" width="15%">Output</td>
				<td align="center" width="10%">Tanggal Rencana Penugasan</td>
				<td align="center" width="7%">Anggaran</td>
				<td align="center" width="12%">Aksi</td>
			</tr>
			<?php
			$total_anggaran = 0;
			foreach ($result_perencanaan as $row_perencanaan) {
				$total_anggaran += $row_perencanaan->anggaran_nominal;
				?>
				<tr>
					<td><?=$row_perencanaan->satuan_kerja?> - <?=$row_perencanaan->tim_kerja?></td>
					<td><?=$row_perencanaan->indikator_pk?></td>
					<td><?=$row_perencanaan->risiko_kejadian?></td>
					<td><?=$row_perencanaan->rincian_tahapan?></td>
					<td><?=$row_perencanaan->output?></td>
					<td><?php if ($row_perencanaan->start_date == $row_perencanaan->end_date) { echo tanggal2($row_perencanaan->start_date); } else { echo tanggal2($row_perencanaan->start_date).' - '.tanggal2($row_perencanaan->end_date); } ?></td>
					<td align="right"><?=rupiah2($row_perencanaan->anggaran_nominal)?></td>
					<td align="center">
						<input type="hidden" name="internal_plan_id[]" value="<?=$row_perencanaan->id?>">
						<?=form_dropdown('status_pengajuan[]',$list_status,set_value('status_pengajuan',isset($default['status_pengajuan']) ? $default['status_pengajuan'] : 1),'', "class='form-control form-control-sm'")?>
					</td>
				</tr>
				<?php
			}
			?>
			<tr>
				<td align="center" colspan="6">Total</td>
				<td align="right"><?=rupiah2($total_anggaran)?></td>
				<td></td>
			</tr>
		</table>
		<input type="hidden" name="tahun" id="val_tahun" value="<?=$tahun?>">
		<input type="hidden" name="revisi_ke" id="val_revisi_ke" value="">
		<input type="hidden" name="kategori" id="val_kategori" value="">
		<input type="hidden" name="unit_id" id="val_unit_id" value="<?=$pelaksana_id?>">
		<input type="hidden" name="tanggal_pengajuan" id="val_tanggal_pengajuan" value="">
		<input type="hidden" name="keterangan" id="val_keterangan" value="">
		<?php echo form_close(); ?>
		<?php
	}
	?>
</div>