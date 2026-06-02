<center>
	<h4>Draft PKA <?=$pka->nomor?></h4>
</center>
<hr style="border-top: 1px dashed #c1c1c1">
<table class="table">
	<tr style="vertical-align: top;">
		<td width="20%"><b>Nomor Surat Tugas</b></td>
		<td width="1%">:</td>
		<td><?=$surat_tugas->nomor?></td>
	</tr>
	<?php
	if ($header->menimbang != '') 
	{
		?>
		<tr style="vertical-align: top;">
			<td width="20%"><b>Menimbang</b></td>
			<td width="1%">:</td>
			<td><?=$header->menimbang?></td>
		</tr>
		<?php
	}
	if ($header->tugas != '') 
	{
		?>
		<tr style="vertical-align: top;">
			<td width="20%"><b>Tugas</b></td>
			<td width="1%">:</td>
			<td><?=$header->tugas?></td>
		</tr>
		<?php
	}
	?>
	<tr style="vertical-align: top;">
		<td width="20%"><b>Tanggal Pelaksanaan</b></td>
		<td width="1%">:</td>
		<td><?=tanggal($header->start_date)?> s/d <?=tanggal($header->end_date)?></td>
	</tr>
	<tr style="vertical-align: top;">
		<td width="20%"><b>Tujuan</b></td>
		<td width="1%">:</td>
		<td><?=$pka->tujuan?></td>
	</tr>
	<tr style="vertical-align: top;">
		<td width="20%"><b>Ruang Lingkup</b></td>
		<td width="1%">:</td>
		<td><?=$pka->ruang_lingkup?></td>
	</tr>
	<tr style="vertical-align: top;">
		<td width="20%"><b>TAO & FAO</b></td>
		<td width="1%">:</td>
		<td>
			<table class="table" border="1">
				<thead>
					<tr>
						<th>No.</th>
						<th>Deskripsi TAO</th>
						<th>Deskripsi FAO</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$no_tao = 1;
					foreach ($tao as $row_tao) 
					{
						?>
						<tr style="vertical-align: top;">
							<td width="1%" align="center"><?=$no_tao++?></td>
							<td><?=$row_tao->judul?></td>
							<td><?=$row_tao->judul_fao?></td>
						</tr>
						<?php
					}
					?>
				</tbody>
			</table>
		</td>
	</tr>
	<tr style="vertical-align: top;">
		<td width="20%"><b>Langkah Kerja</b></td>
		<td width="1%">:</td>
		<td>
			<?php
			$no_tao = 1;
			foreach ($tao as $row_tao) 
			{
				?>
				<div class="form-group row">
					<div class="col-sm-12">
						<table class="table" width="100%" border="1">
							<tr>
								<td colspan="4" style="background: #c6f6ff;">
									<h4 style="margin: 0px;font-weight: 800;">
										<i class="ion-clipboard mr-1"></i> <?=$no_tao++?>. <?=$row_tao->judul?>
									</h4>
								</td>
							</tr>
							<tr>
								<th>No.</th>
								<th>Prosedur</th>
								<th>Auditor</th>
								<th>Waktu</th>
							</tr>
							<?php
							$no_kka = 1;
							$this->db->select("a.*, b.nama as auditor_nama", false);
							$this->db->from("z_audit_internal_kka a");
							$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
							$this->db->where("a.internal_id", $internal_id);
							$this->db->where("a.internal_pka_id", $pka->id);
							$this->db->where("a.internal_tao_id", $row_tao->id);
							$this->db->where("a.deleted", 0);
							$this->db->order_by("a.urutan");
							$kka = $this->db->get()->result();
							if ($kka) 
							{
								foreach ($kka as $row_kka) 
								{
									$this->db->select("*", false);
									$this->db->from("z_audit_internal_lampiran");
									$this->db->where("kategori", "KKA KT");
									$this->db->where("kode", $row_kka->id);
									$this->db->where("deleted", 0);
									$lampiran = $this->db->get()->result();
									?>
									<tr style="vertical-align: top;">
										<td align="center" width="1%"><?=$no_kka++?></td>
										<td width="50%">
											<?=$row_kka->langkah_kerja?>
										</td>
										<td><i class="ion-person mr-1"></i><?=$row_kka->auditor_nama?></td>
										<td width="20%"><i class="ion-ios-clock-outline mr-1"></i> <?=tanggal($row_kka->start_date)?> - <?=tanggal($row_kka->end_date)?></td>
									</tr>
									<?php
								}
							}
							?>
						</table>
					</div>
				</div>
				<?php
			}
			?>
		</td>
	</tr>
</table>