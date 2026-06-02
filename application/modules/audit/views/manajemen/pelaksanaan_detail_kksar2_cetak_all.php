<h3>Draft LHP <?=$kategori_kksar?></h3>
<hr style="border-top: 1px dashed #c1c1c1">
<br>
<h4>A. ST No. <?=$surat_tugas->nomor?></h4>
<h4>Perihal : </h4><?=$header->tugas?>
<h4>Susunan Tim : </h4>
<?php
if ($susunan_tim) 
{
	foreach ($susunan_tim as $row_tim) 
	{
		?>
		<li>
			<?=$row_tim->auditor_nama?> - <?=$row_tim->posisi_name?>
		</li>
		<?php
	}
}
?>
<h4>Waktu : </h4><?=tanggal($header->start_date)?> s/d <?=tanggal($header->end_date)?>
<br>
<h4>B. Data Obrik</h4>
<?php
$no_obrik = 1;
foreach ($obrik as $row_obrik) 
{
	$this->db->select("*", false);
	$this->db->from("z_audit_internal_obrik_detail_lain");
	$this->db->where("internal_id", $internal_id);
	$this->db->where("internal_obrik_detail_id", $row_obrik->id);
	$this->db->where("deleted", 0);
	$obrik_lain = $this->db->get()->result();
	?>
	<h4><?=$no_obrik++?>. <?=$row_obrik->satker?></h4>
	<table style="font-size: 16px;margin-left: 10px;">
		<?php
		if ($row_obrik->jalan != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">Jalan</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->jalan?></td>
			</tr>
			<?php
		}
		if ($row_obrik->desa != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">Desa</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->desa?></td>
			</tr>
			<?php
		}
		if ($row_obrik->kelurahan != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">Kelurahan</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->kelurahan?></td>
			</tr>
			<?php
		}
		if ($row_obrik->kecamatan != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">Kecamatan</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->kecamatan?></td>
			</tr>
			<?php
		}
		if ($row_obrik->kode_pos != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">Kode Pos</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->kode_pos?></td>
			</tr>
			<?php
		}
		if ($row_obrik->kab_kota != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">Kab / Kota</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->kab_kota?></td>
			</tr>
			<?php
		}
		?>
		
		<tr style="vertical-align: top;">
			<td width="20%">Telepon / Fax</td>
			<td width="1%">:</td>
			<td><?=$row_obrik->telepon?> / <?=$row_obrik->fax?></td>
		</tr>
		<tr style="vertical-align: top;">
			<td width="20%">Email</td>
			<td width="1%">:</td>
			<td><?=$row_obrik->email?></td>
		</tr>
		<tr style="vertical-align: top;">
			<td width="20%">KA. Satker</td>
			<td width="1%">:</td>
			<td><?=$row_obrik->nip?> - <?=$row_obrik->nama?></td>
		</tr>
		<?php
		if ($row_obrik->kpa != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">KPA</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->kpa?></td>
			</tr>
			<?php
		}
		?>
		<?php
		if ($row_obrik->ppk != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">PPK</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->ppk?></td>
			</tr>
			<?php
		}
		?>
		<?php
		if ($row_obrik->ppspm != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">PPSPM</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->ppspm?></td>
			</tr>
			<?php
		}
		?>
		<?php
		if ($row_obrik->bendahara != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">Bendahara</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->bendahara?></td>
			</tr>
			<?php
		}
		?>
		<?php
		if ($row_obrik->staf != '') 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">Staf</td>
				<td width="1%">:</td>
				<td><?=$row_obrik->staf?></td>
			</tr>
			<?php
		}
		?>
		<?php
		if ($obrik_lain) 
		{
			?>
			<tr style="vertical-align: top;">
				<td width="20%">Data Obrik Lain</td>
				<td width="1%">:</td>
				<td>
					<table class="table" border="1" style="font-size: 16px;margin-left: 10px;">
						<?php
						$no_obrik_lain = 1;
						foreach ($obrik_lain as $row_obrik_lain) 
						{
							?>
							<tr style="vertical-align: top;">
								<td width="1%"><?=$no_obrik_lain++?>.</td>
								<td><?=$row_obrik_lain->nip?> - <?=$row_obrik_lain->nama?></td>
								<td><?=$row_obrik_lain->jabatan?></td>
							</tr>
							<?php
						}
						?>
					</table>
				</td>
			</tr>
			<?php
		}
		?>
		
	</table>
	<?php
}
?>

<br>
<h4>C. Temuan Hasil Audit</h4>
<?php
$no_temuan = 1;
foreach ($temuan as $row_temuan) 
{
	$this->db->select("*", false);
	$this->db->from("z_audit_internal_kksar_rekomendasi");
	$this->db->where("internal_id", $internal_id);
	$this->db->where("internal_kksar_id", $row_temuan->internal_kksar_id);
	$this->db->where("internal_kksar_temuan_id", $row_temuan->id);
	$this->db->where("deleted", 0);
	$rekomendasi = $this->db->get()->result();
	?>
	<h4><?=$no_temuan++?>. <?=$row_temuan->judul_temuan?></h4>
	<table style="font-size: 16px;margin-left: 10px;">
		<tr style="vertical-align: top;">
			<td width="10%">Kondisi</td>
			<td width="1%">:</td>
			<td><?=$row_temuan->kondisi?></td>
		</tr>
		<tr style="vertical-align: top;">
			<td width="10%">Kriteria</td>
			<td width="1%">:</td>
			<td><?=$row_temuan->kriteria?></td>
		</tr>
		<tr style="vertical-align: top;">
			<td width="10%">Sebab</td>
			<td width="1%">:</td>
			<td><?=$row_temuan->sebab?></td>
		</tr>
		<tr style="vertical-align: top;">
			<td width="10%">Akibat</td>
			<td width="1%">:</td>
			<td><?=$row_temuan->akibat?></td>
		</tr>
		<tr style="vertical-align: top;">
			<td width="10%">Rekomendasi</td>
			<td width="1%">:</td>
			<td>
				<?php
				$no_rekomendasi = 'a';
				foreach ($rekomendasi as $row_rekomendasi) 
				{
					?>
					<table style="font-size: 16px;margin-left: 10px;">
						<tr style="vertical-align: top;">
							<td width="1%"><?=$no_rekomendasi++?>.</td>
							<td><?=$row_rekomendasi->rekomendasi?></td>
						</tr>
					</table>
					<?php
				}
				?>
			</td>
		</tr>
	</table>
	<?php
}
?>