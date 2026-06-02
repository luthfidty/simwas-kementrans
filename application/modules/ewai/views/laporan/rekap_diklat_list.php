<table class="table table-bordered table-sm mb-0" id="datatable">
	<thead class="table-light">
		<tr>
			<th>No</th>
			<th>Nama</th>
			<!-- <th>NIP</th> -->
			<th>Satuan Kerja</th>
			<th>Kategori Diklat</th>
			<th>Diklat</th>
			<th>Tempat Diklat</th>
			<th>Penyelenggara</th>
			<th>Angkatan</th>
			<th>Tahun Diklat</th>
			<th>Tanggal Mulai</th>
			<th>Tanggal Selesai</th>
			<th>No STTP</th>
			<th>JP</th>
			<th>Lampiran</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$no_diklat = 1;
		foreach ($result as $row) 
		{
			?>
			<tr>
				<td width="1%" align="center"><?=$no_diklat++?>.</td>
				<td><?=$row->nama_pegawai?></td>
				<!-- <td><?=$row->nip?></td> -->
				<td><?=$row->satuan_kerja?></td>
				<td>DIKLAT <?=$row->kategori?></td>
				<td><?=$row->diklat?></td>
				<td><?=$row->tempat?></td>
				<td><?=$row->penyelenggara?></td>
				<td><?=$row->angkatan?></td>
				<td><?=$row->tahun?></td>
				<td><?=tanggal2($row->tgl_mulai)?></td>
				<td><?=tanggal2($row->tgl_selesai)?></td>
				<td><?=$row->no_sttp?></td>
				<td align="center"><?=$row->jumlah_jam?></td>
				<td><?=$row->arsip_sertifikat?></td>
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