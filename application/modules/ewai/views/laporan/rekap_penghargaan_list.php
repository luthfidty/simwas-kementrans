<table class="table table-bordered table-striped table-sm mb-0" id="datatable">
	<thead>
		<tr>
			<th>No</th>
			<th>Tahun</th>
			<th>Nama</th>
			<th>Penghargaan</th>
			<th>Instansi</th>
			<th>Waktu</th>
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
				<td><?=$row->nama_penghargaan?></td>
				<td><?=$row->instansi?></td>
				<td><?=$row->waktu?></td>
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