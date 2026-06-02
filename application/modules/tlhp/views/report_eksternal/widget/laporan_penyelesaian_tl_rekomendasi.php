<?php
function mapping_status($status)
{
	if($status == 1){
		$data['status'] = "On Progress";
		$data['background'] = "#efb300";
	}else if($status == 2){
		$data['status'] = "Belum Sesuai";
		$data['background'] = "#dc3545";
	}else if($status == 3){
		$data['status'] = "Tidak Dapat Ditindak Lanjuti";
		$data['background'] = "#17a2b8";
	}else if($status == 4){
		$data['status'] = "Sesuai";
		$data['background'] = "#28a745";
	}else{
		$data['status'] = "Belum Ditindaklanjuti";
		$data['background'] = "#808080";
	}

	return $data;
}
?>
<table id="datatable-1" class="table table-bordered table-sm">
	<thead class="bg-aliceblue fw800">
		<tr>
			<td class="align-middle" align="center" rowspan="2">LHP</td>
			<td class="align-middle" align="center" rowspan="2">Tahun</td>
			<td class="align-middle" align="center" rowspan="2">Unit Kerja</td>
			<td class="align-middle" align="center" rowspan="2">Satuan Kerja</td>
			<td class="align-middle" align="center" rowspan="2">Temuan</td>
			<td class="align-middle" align="center" rowspan="2">Rekomendasi</td>
			<td class="align-middle" align="center" rowspan="2">Jumlah TL / Realisasi Renaksi</td>
			<td class="align-middle" align="center" colspan="2">Progress TL</td>
			<td class="align-middle" align="center" colspan="2">Status Rekomendasi</td>
		</tr>
		<tr>
			<td class="align-middle" align="center" width="5%">(%) Penyelesaian TL (Menurut Satker)</td>
			<td class="align-middle" align="center" width="5%">(%) Penyelesaian TL (Menurut ITJEN)</td>
			<td class="align-middle" align="center" width="8%">Menurut ITJEN</td>
			<td class="align-middle" align="center" width="8%">Menurut BPK</td>
		</tr>
	</thead>
	<tbody>
		<?php
		if ($result) 
		{
			foreach ($result as $row) 
			{
				?>
				<tr>
					<td><?=$row->lhp?></td>
					<td align="center"><?=$row->tahun_audit?></td>
					<td align="center"><?=$row->unit_kerja?></td>
					<td align="center"><?=$row->satuan_kerja?></td>
					<td><?=$row->temuan?></td>
					<td><?=$row->rekomendasi?></td>
					<td align="center"><?=rupiah($row->jumlah_tindak_lanjut)?><br><a href="<?php echo site_url();?>tlhp/eksternal/tindaklanjut/<?=base64_encode($row->rekomendasi_id)?>" class="btn btn-sm bg-gradient-warning btn-xs" title="View Tindak Lanjut Satker" target="_blank"><i class="fa fa-search"></i></a></td>
					<td align="center"><?=round($row->progress_satker, 2)?>%</td>
					<td align="center"><?=round($row->progress_itjen, 2)?>%</td>
					<td align="center" class="text-white fw800" style="background: <?php echo mapping_status($row->status_itjen)['background']; ?>;"><?php echo mapping_status($row->status_itjen)['status']; ?></td>
					<td align="center" class="text-white fw800" style="background: <?php echo mapping_status($row->status_bpk)['background']; ?>;"><?php echo mapping_status($row->status_bpk)['status']; ?></td>
				</tr>
				<?php
			}
		}
		else
		{
			?>
			<tr>
				<td colspan="11" align="center">No data available in table</td>
			</tr>
			<?php
		}
		?>
	</tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable-1").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"scrollY": 400,
			"scrollX": true,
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