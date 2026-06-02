<!DOCTYPE html>
<html>
<head>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta charset="utf-8">
	<meta http-equiv="Content-Type" content="text/html;charset=utf-8">
	<title><?php echo isset($page_title) ? "{$page_title} : " : ''; e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom'); ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>
	<style type="text/css">
		@page { margin: 20px 0px; }

		.lha {
			text-align: justify;
			font-family: Arial, Helvetica, sans-serif;
			font-size: 10pt;
		}
		:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
			font-size: 1.17em;
			margin-block-start: 1em;
			margin-block-end: 1em;
		}
		.fs14 {
			font-size: 14px;
		}
		.fs12 {
			font-size: 12px;
		}
		.fs10 {
			font-size: 10px;
		}
		.fs8 {
			font-size: 8px;
		}
		.fw800 {
			font-weight: 800;
		}
		.fw600 {
			font-weight: 600;
		}
		.fw400 {
			font-weight: 400;
		}
		.fw200 {
			font-weight: 200;
		}
		.mb-1 {
			margin-bottom: 1rem;
		}
		.mb-2 {
			margin-bottom: 2rem;
		}
		.ml-1 {
			margin-left: 1rem;
		}
		.ml-2 {
			margin-left: 2rem;
		}
		.mt-1 {
			margin-top: 1rem;
		}
		.mt-2 {
			margin-top: 2rem;
		}
		.mr-1 {
			margin-right: 1rem;
		}
		.mr-2 {
			margin-right: 2rem;
		}
		.fcwhite {
			color: white;
		}
		.table-bordered {
			border: 1px solid #000;
		}
		.table {
			width: 100%;
			margin-bottom: 1rem;
			color: #000;
			background-color: transparent;
		}
		table {
			display: table;
			border-collapse: collapse;
			box-sizing: border-box;
			text-indent: initial;
			border-spacing: 2px;
			border-color: black;
		}
		thead {
			display: table-header-group;
			vertical-align: middle;
			border-color: inherit;
		}
		tr {
			line-height: 1.5;
			display: table-row;
			vertical-align: top;
			border-color: inherit;
		}
		.table-bordered thead td, .table-bordered thead th {
			border-bottom-width: 1px;
		}
		.table-bordered td, .table-bordered th {
			border: 1px solid #000;
		}
		.table td, .table th {
			padding: .75rem;
			vertical-align: top;
		}
		.table-sm td, .table-sm th {
			padding: 2px;
		}
		td {
			padding: 3px;
			display: table-cell;
			vertical-align: inherit;
		}
		.tvalign {
			vertical-align: middle !important;
			text-align: center;
		}
		th {
			display: table-cell;
			vertical-align: inherit;
			font-weight: bold;
			text-align: -internal-center;
		}
		dl, ol, ul {
			padding-left: 15px;
			margin-top: 0;
			margin-bottom: 0rem;
		}
		li {
			padding-left: 5px;
		}
		p {
			margin-top: 0;
			margin-bottom: 0rem !important;
		}
		.page_break {
			page-break-before: always;
		}
		td, th {
		    word-wrap: break-word;
		    white-space: normal;
		}
	</style>
</head>
<body>
	<div class="lha" style="font-size:9pt;padding: 0cm 0.5cm !important;">
		<div class="row">
			<div class="col-sm-12">
				<table align="center" width="100%">
					<tr>
						<td colspan="7" align="left"><strong class="fs14">KEMENTERIAN KOMUNIKASI DAN INFORMATIKA <br>INSPEKTORAT JENDERAL</strong></td>
					</tr>
				</table>
				<table align="center" width="100%">
					<tr>
						<td colspan="7" align="center"><strong>BERITA ACARA HASIL PEMANTAUAN TINDAK LANJUT <br>ATAS HASIL PEMERIKSAAN APIP</strong></td>
					</tr>
				</table>
				<br>
				<!-- Looping -->
				<?php
				$no_lhp = 1;
				foreach ($detail_ba as $row)
				{
					$list_tl = $this->audit_internal_tlhp_model->get_tindaklanjut_ba_list($internal_tlhp_ba_id, $row->internal_tlhp_id, false);
					if ($header->kode == '129/BATL/07/2023' || $header->kode == '130/BATL/07/2023' || $header->kode == '139/BATL/08/2023') {
						$fs_tl = 6;
					} else if ($header->kode == '132/BATL/07/2023') {
						$fs_tl = 5;
					} else {
						$fs_tl = 7;
					}
					?>
					<div class="<?php if ($no_lhp != 1) { echo 'page_break'; } ?>">
						<table width="100%">
							<tr>
								<td style="padding:0px;">
									<?php
									if ($no_lhp == 1)
									{
										echo "<br>";
									}
									?>
									<table style="font-family: arial; font-size: 7pt;" border="1" cellspacing="0" cellpadding="0">
										<tr>
											<td><b>Obyek Yang Diperiksa</b></td>
											<td><?=$row->satker_nama?></td>
										</tr>
										<tr>
											<td><b>Nomor LHP</b></td>
											<td><?=$row->nomor_lhp?></td>
										</tr>
										<tr>
											<td><b>Tahun Anggaran</b></td>
											<td><?=$row->tahun_anggaran?></td>
										</tr>
									</table>
								</td>
								<td width="30%">
									&nbsp;
								</td>
								<td style="padding:0px;">
									<?php
									if ($no_lhp == 1)
									{
										?>
										<table style="font-family: arial; font-size: 7pt;" border="0" cellspacing="0" cellpadding="0">
											<tr>
												<td style="padding: 0px;" colspan="3"><b>Tanggal Berita Acara : <?=tanggal2($header->tanggal)?></b></td>
											</tr>
											<tr>
												<td style="padding: 0px;" colspan="3"><b>Kode status TL</b></td>
											</tr>
											<tr>
												<td style="padding: 0px;" align="center"><b>S</b></td>
												<td style="padding: 0px;" width="10%" align="center">:</td>
												<td style="padding: 0px;">Sesuai</td>
											</tr>
											<tr>
												<td style="padding: 0px;" align="center"><b>BS</b></td>
												<td style="padding: 0px;" width="10%" align="center">:</td>
												<td style="padding: 0px;">Belum sesuai dan masih dalam proses</td>
											</tr>
											<tr>
												<td style="padding: 0px;" align="center"><b>BT</b></td>
												<td style="padding: 0px;" width="10%" align="center">:</td>
												<td style="padding: 0px;">Belum ditindaklanjuti</td>
											</tr>
											<tr>
												<td style="padding: 0px;" align="center"><b>TPTD</b></td>
												<td style="padding: 0px;" width="10%" align="center">:</td>
												<td style="padding: 0px;">Tidak dapat tindak lanjut dengan alasan yang sah</td>
											</tr>
										</table>
										<?php
									}
									?>
								</td>
							</tr>
						</table>
						<br>
						<table style="width: 100%;font-family: arial; font-size: <?=$fs_tl?>pt;" border="1" cellspacing="0" cellpadding="0">
							<thead>
								<tr>
									<th class="tvalign" align="center" width="1%"></th>
									<th class="tvalign" align="center">TEMUAN</th>
									<th class="tvalign" align="center" colspan="2">REKOMENDASI</th>
									<th class="tvalign" align="center" colspan="6">TINDAK LANJUT</th>
								</tr>
								<tr>
									<th class="tvalign" align="center" width="1%">NO URUT</th>
									<th class="tvalign" align="center" width="20%">URAIAN RINGKASAN</th>
									<th class="tvalign" align="center" width="20%">URAIAN RINGKASAN</th>
									<th class="tvalign" align="center" width="9%">NILAI</th>
									<th class="tvalign" align="center" width="20%">URAIAN</th>
									<th class="tvalign" align="center" width="9%">SESUAI</th>
									<th class="tvalign" align="center" width="9%">BELUM SESUAI / DALAM PROSES</th>
									<th class="tvalign" align="center" width="9%">BELUM DITINDAKLANJUTI</th>
									<th class="tvalign" align="center" width="9%">TIDAK DAPAT TL</th>
									<th class="tvalign" align="center" width="9%">STATUS TL</th>
								</tr>
								<tr>
									<th align="center" class="tvalign">1</th>
									<th align="center" class="tvalign">2</th>
									<th align="center" class="tvalign">3</th>
									<th align="center" class="tvalign">4</th>
									<th align="center" class="tvalign">5</th>
									<th align="center" class="tvalign">6</th>
									<th align="center" class="tvalign">7</th>
									<th align="center" class="tvalign">8</th>
									<th align="center" class="tvalign">9</th>
									<th align="center" class="tvalign">10</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no_tl = 1;
								foreach ($list_tl as $row_tl)
								{
									if($row_tl->status_tl == 1){
										$status = "S";
									}else if($row_tl->status_tl == 2){
										$status = "BS";
									}else if($row_tl->status_tl == 3){
										$status = "BT";
									}else if($row_tl->status_tl == 4){
										$status = "TPTD";
									}else{
										$status = "BT";
									}

									$content = trim($row_tl->deskripsi) . trim($row_tl->rencana_aksi) . trim($row_tl->catatan_apip);
									$content_length = strlen(strip_tags($content)); // Hitung panjang konten tanpa HTML

									// Tambahkan class untuk page break jika panjang konten melebihi batas
									$page_break_class = ($content_length > 1000) ? 'page-break' : '';
									?>
									<tr>
										<td align="center" style="text-align:center !important;"><?=$no_tl++?></td>
										<td style="text-align: justify;"><?=$row_tl->judul_temuan?></td>
										<td style="text-align: justify;"><?=$row_tl->rekomendasi_deskripsi?></td>
										<td align="right">Rp<?=rupiah2($row_tl->nilai_rekomendasi)?></td>
										<td style='vertical-align: top;' class='<?php echo $page_break_class; ?>'>
										    <div style="padding: 5px;">
										        <?php
										        if (trim($row_tl->deskripsi) != '') {
										            echo "<b>Tindaklanjut :</b><br>";
										            echo tanggal($row_tl->tanggal) . "<br>";
										            echo trim($row_tl->deskripsi);
										            if (trim($row_tl->rencana_aksi) != '') {
										                echo "<br><b>Rencana Aksi :</b><br>";
										                echo $no_tl == 8 ? trim(strip_tags($row_tl->rencana_aksi)) : trim($row_tl->rencana_aksi);
										            }
										        } else {
										            if (trim($row_tl->rencana_aksi) != '') {
										                echo "<br><b>Rencana Aksi :</b><br>" . trim($row_tl->rencana_aksi);
										            } else {
										                echo "-";
										            }
										        }

										        if (trim($row_tl->catatan_apip) != '') {
										            echo "<br><b>Catatan APIP :</b><br>" . trim($row_tl->catatan_apip);
										        }
										        ?>
										    </div>
										</td>
										<td align="right">Rp<?=rupiah2($row_tl->sesuai)?></td>
										<td align="right">Rp<?=rupiah2($row_tl->belum_sesuai)?></td>
										<td align="right">Rp<?=rupiah2($row_tl->belum_tl)?></td>
										<td align="right">Rp<?=rupiah2($row_tl->tidak_dapat_tl)?></td>
										<td align="center"><?=$status?></td>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
						<br>
					</div>
					<?php
					$no_lhp++;
				}
				?>
				<!-- End Looping -->

				<!-- TTD -->
				<?php
				if ($detail_ttd)
				{
					if ($jumlah_ttd == 2)
					{
						$width = '50%';
					}
					else if ($jumlah_ttd == 3)
					{
						$width = '33%';
					}
					else if ($jumlah_ttd >= 4)
					{
						$width = '25%';
					}
					else
					{
						$width = '100%';
					}
					?>
					<table width="100%" style="font-family: arial; font-size: 7pt;">
						<tr>
							<?php
							foreach ($detail_ttd as $row_ttd)
							{
								if ($row_ttd->ttd == 1)
								{
									if ($row_ttd->pegawai_kategori == 'INTERNAL')
									{
										$signature_ba = $row_ttd->signature;
									}
									else
									{
										$signature_ba = $row_ttd->ttd_img;
									}
								}
								else
								{
									$signature_ba = null;
								}
								?>
								<td align="center" width="<?=$width?>">
									<b><?=$row_ttd->pegawai_jabatan?></b>
									<?php
									if ($signature_ba != null)
									{
										if ($row_ttd->pegawai_kategori == 'INTERNAL')
										{
											?>
											<br>
											<img src="<?=$signature_ba?>" style="width: 28%;margin-top:10px;">
											<br>
											<?php
										}
										else
										{
											?>
											<br>
											<img src="<?=$signature_ba?>" style="width: 22%;margin-top:10px;">
											<br>
											<?php
										}
									}
									else
									{
										?>
										<br>
										<br>
										<br>
										<br>
										<?php
									}
									?>
									<b><?=$row_ttd->pegawai_nama?></b>
								</td>
								<?php
							}
							?>
						</tr>
					</table>
					<?php
				}
				?>

				<!-- PARAF -->
				<?php
				if ($detail_paraf)
				{
					echo "<br>";
					echo "<br>";
					?>
					<table class="table table-sm table-bordered" style="width:25%;font-size:7pt;">
						<thead>
							<tr>
								<td align="center" width="55%">Nama Jabatan</td>
								<td align="center">Paraf</td>
							</tr>
						</thead>
						<tbody>
							<?php
							foreach ($detail_paraf as $row_paraf)
							{
								?>
								<tr>
									<td align="center">
										<?=$row_paraf->pegawai_jabatan?>
										<br>
										(<?=$row_paraf->pegawai_nama?>)
									</td>
									<td align="center">
										<?php
										if ($row_paraf->ttd_img != null)
										{
											?>
											<img src="<?=$row_paraf->ttd_img?>" style="width: 20%;">
											<?php
										}
										else
										{
											?>
											<br>
											<br>
											<?php
										}
										?>
									</td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>
					<?php
				}
				?>
			</div>
		</div>
	</div>
</body>
</html>
