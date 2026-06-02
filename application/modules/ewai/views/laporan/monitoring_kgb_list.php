<table class="table table-bordered table-striped table-sm mb-0" id="datatable">
	<thead>
		<tr>
			<th>No</th>
			<th>Tahun</th>
			<th>Nama</th>
			<th>Jabatan</th>
			<th>Pangkat</th>
			<th>Golongan</th>
			<th>KGB Terakhir</th>
			<th>KGB Selanjutnya</th>
			<th>Gaji</th>
			<th>Dasar SK</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$no = 1;
		foreach ($result as $row) 
		{
			?>
			<tr>
				<td width="1%" align="center"><?=$no++?>.</td>
				<td><?=$row->tahun?></td>
				<td><?=$row->nama?></td>
				<td><?=$row->jabatan?></td>
				<td><?=$row->pangkat?></td>
				<td><?=$row->golongan?></td>
				<td><?=tanggal2($row->last_tmt)?></td>
				<td><?=tanggal2($row->next_tmt)?></td>
				<td><?=rupiah2($row->last_gaji)?></td>
				<td><?=$row->next_dasar_sk?></td>
			</tr>
			<?php
		}
		?>
	</tbody>
</table>

<script type="text/javascript">
	$(document).ready(function(){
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