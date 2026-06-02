<center>
	<h4>Daftar Hasil Pemeriksaan</h4>
</center>
<hr style="border-top: 1px dashed #c1c1c1">
<b>Satuan Kerja : <?=$header->satker?></b>
<br>
<br>
<b>Surat Tugas : <?=$surat_tugas->nomor?> - <?=tanggal($surat_tugas->tanggal)?></b>
<br>
<br>
<table class="table" border="1">
	<thead>
		<tr>
			<th>No.</th>
			<th>Temuan</th>
			<th>Tanggapan</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$no_temuan = 1;
		foreach ($temuan as $row_temuan) 
		{
			?>
			<tr>
				<td align="center" width="1%"><?=$no_temuan++?></td>
				<td width="50%">
					<?=$row_temuan->judul_temuan?>
					<br>
					<br>
					<b>Kondisi :</b>
					<br>
					<?=$row_temuan->kondisi?>
					<br>
					<br>
					<b>Kriteria :</b>
					<br>
					<?=$row_temuan->kriteria?>
					<br>
					<br>
					<b>Sebab :</b>
					<br>
					<?=$row_temuan->sebab?>
					<br>
					<br>
					<b>Akibat :</b>
					<br>
					<?=$row_temuan->akibat?>
					<br>
				</td>
				<td></td>
			</tr>
			<?php
		}
		?>
	</tbody>
</table>
