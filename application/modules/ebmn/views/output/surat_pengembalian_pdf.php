<!DOCTYPE html>
<html>
<head>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta charset="utf-8">
	<title><?php echo isset($page_title) ? "{$page_title} : " : ''; e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom'); ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>
	<style type="text/css">
		@page { margin: 20px; }

		#page_break {
			page-break-after: always;
			font-family: Arial, Helvetica, sans-serif;
		}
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
			display: table-row;
			vertical-align: inherit;
			border-color: inherit;
		}
		.table-bordered thead td, .table-bordered thead th {
			border-bottom-width: 1px;
		}
		.table-bordered td, .table-bordered th {
			border: 1px solid #000;
		}
		.table td, .table th {
			padding: .50rem;
			vertical-align: top;
		}
		.table-sm td, .table-sm th {
			padding: 2px;
		}
		td {
			padding: 0px;
			display: table-cell;
			vertical-align: top;
		}
		.tvalign {
			vertical-align: top !important;
		}
		th {
			display: table-cell;
			vertical-align: top;
			font-weight: bold;
			text-align: -internal-center;
		}
		dl, ol, ul {
			padding: 0px 0px 0px 15px;
			margin-top: 0;
			margin-bottom: 0rem;
		}
		li {
			padding-left: 5px;
			padding-left: 10px;
		}
		p {
			margin-top: 0;
			margin-bottom: 0rem !important;
		}
		thead.report-header {
			display: table-header-group;
		}
		.justify { text-align: justify;}
	</style>
</head>
<body>
	<div class="lha" style="margin:25px;line-height: 1.50;">
		<table align="center" width="100%" style="margin-bottom: 10px;">
			<tr>
				<td align="center">
					<?php 
					// Trik Base64: Mengubah gambar menjadi baris kode teks langsung di HTML
					$path = FCPATH . 'uploads/kop_surat/INSPEKTORAT-JENDERAL-2026.png'; 
					
					// Catatan: Jika kamu menaruh filenya di folder uploads, pakai baris di bawah ini:
					// $path = FCPATH . 'uploads/kop_surat/INSPEKTORAT-JENDERAL-2026.png'; 

					if (file_exists($path)) {
						$imgData = base64_encode(file_get_contents($path));
						$src = 'data:image/png;base64,' . $imgData;
						echo '<img src="' . $src . '" style="width: 100%; height: auto;">';
					} else {
						// Pesan bantu jika letak file gambar masih salah folder
						echo '<div style="color:red; text-align:center; font-weight:bold; border:1px solid red; padding:10px;">';
						echo 'File gambar INSPEKTORAT-JENDERAL-2026.png tidak ditemukan!<br>';
						echo 'Harap pastikan file ada di folder: <br><span style="color:black;">' . $path . '</span>';
						echo '</div>';
					}
					?>
				</td>
			</tr>
		</table>
		<table align="center" width="100%" style="font-size: 12pt;">
			<tr>
				<td align="center" style="font-size: 14pt;">
					<?php
					if ($result[0]->aset_kategori == 3) {
						?>
						<strong><u>BERITA ACARA SERAH TERIMA KENDARAAN OPERASIONAL</u></strong>
						<?php
					}  else  {
						?>
						<strong><u>BERITA ACARA PENGEMBALIAN BARANG MILIK NEGARA</u></strong>
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td align="center">Nomor : <?=$result[0]->nomor_surat?></td>
			</tr>
			<tr>
				<td align="center">&nbsp;</td>
			</tr>
		</table>
		<?php
		if ($result[0]->aset_kategori == 3) {
			?>
			<table class="justify" align="center" width="90%" style="font-size: 12pt;">
				<tr>
					<td colspan="4">Saya yang bertanda tangan dibawah ini :</td>
				</tr>
				<tr>
					<!-- <td width="8%">&nbsp;</td> -->
					<td width="20%">Nama</td>
					<td width="2%" align="center"> : </td>
					<td><?=$result[0]->pegawai_nama?></td>
				</tr>
				<tr>
					<!-- <td>&nbsp;</td> -->
					<td>NIP</td>
					<td align="center"> : </td>
					<td><?=$result[0]->pegawai_nip?></td>
				</tr>
				<tr>
					<!-- <td>&nbsp;</td> -->
					<td>Jabatan</td>
					<td align="center"> : </td>
					<td><?=$result[0]->pegawai_jabatan?></td>
				</tr>
				<tr>
					<!-- <td>&nbsp;</td> -->
					<td>Alamat Kantor</td>
					<td align="center"> : </td>
					<td>Jln. Medan Merdeka Barat No. 9 Jakarta Pusat</td>
				</tr>
				<tr>
					<td colspan="4">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="4">Menyatakan bahwa benar telah memakai Kendaraan Sewa berdasarkan SPK Nomor <?=$aset_header->no_spk?> Tanggal <?=tanggal2($aset_header->tanggal_spk)?> untuk keperluan <?php if (trim($result[0]->nomor_st) != '') { echo 'Penunjang tugas'; } else { echo $result[0]->keterangan; } ?><?php if (trim($result[0]->nomor_st) != '') { echo ' sesuai dengan Surat Tugas '.$result[0]->nomor_st.' tanggal '.tanggal2($result[0]->tanggal_st); } ?> berupa:</td>
				</tr>
			</table>
			<?php
		} else {
			?>
			<table class="justify" align="center" width="90%" style="font-size: 12pt;">
				<tr>
					<td colspan="4">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pada hari ini <strong><?=explode("|",tanggal3($result[0]->tanggal_penyerahan))[0]?></strong>, tanggal <strong><?=terbilang(explode("|",tanggal3($result[0]->tanggal_penyerahan))[1])?></strong>, bulan <strong><?=explode("|",tanggal3($result[0]->tanggal_penyerahan))[2]?></strong>, tahun <strong><?=terbilang(explode("|",tanggal3($result[0]->tanggal_penyerahan))[3])?></strong>, yang bertanda tangan di bawah ini: :</td>
				</tr>
				<tr>
					<td colspan="4">&nbsp;</td>
				</tr>
				<tr>
					<td width="8%">&nbsp;</td>
					<td width="20%">Nama</td>
					<td width="2%" align="center"> : </td>
					<td><?=$result[0]->pegawai_nama?></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>NIP</td>
					<td align="center"> : </td>
					<td><?=$result[0]->pegawai_nip?></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>Jabatan</td>
					<td align="center"> : </td>
					<td><?=$result[0]->pegawai_jabatan?></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>Alamat Kantor</td>
					<td align="center"> : </td>
					<td>Jln. Medan Merdeka Barat No. 9 Jakarta Pusat</td>
				</tr>
				<tr>
					<td colspan="4">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="4" align="center">Selanjutnya disebut <strong>PIHAK PERTAMA</strong></td>
				</tr>
				<tr>
					<td colspan="4">&nbsp;</td>
				</tr>
				<tr>
					<td width="8%">&nbsp;</td>
					<td width="20%">Nama</td>
					<td width="2%" align="center"> : </td>
					<td><?=$result[0]->nama_menerima?></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>NIP</td>
					<td align="center"> : </td>
					<td><?=$result[0]->nip_menerima?></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>Jabatan</td>
					<td align="center"> : </td>
					<td><?=$result[0]->jabatan_menerima?></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>Alamat Kantor</td>
					<td align="center"> : </td>
					<td>Jln. Medan Merdeka Barat No. 9 Jakarta Pusat</td>
				</tr>
				<tr>
					<td colspan="4">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="4" align="center">Selanjutnya disebut <strong>PIHAK KEDUA</strong></td>
				</tr>
				<tr>
					<td colspan="4">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="4"><strong>PIHAK PERTAMA</strong> telah menyerahkan kepada <strong>PIHAK KEDUA</strong> dan <strong>PIHAK KEDUA</strong> telah menerima penyerahan kembali dari <strong>PIHAK PERTAMA</strong> berupa:</td>
				</tr>
				<tr>
					<td colspan="4">&nbsp;</td>
				</tr>
			</table>
			<?php
		}
		?>
		<table class="table" border="1" align="center" style="font-size: 12pt;width: 90% !important;margin-top: 8px;">
			<tr>
				<td align="center" width="1%">No</td>
				<td align="center">Nama Barang</td>
				<td align="center">Merk/Type</td>
				<?php 
				if ($result[0]->aset_kategori == 3) {
					?>
					<td align="center">Tahun</td>
					<td align="center">Nomor Rangka</td>
					<td align="center">Nomor Mesin</td>
					<td align="center">Nomor Polisi</td>
					<?php
				} else {
					?>
					<td align="center">Tahun Perolehan</td>
					<td align="center">NUP</td>
					<?php
				}
				?>
			</tr>
			<?php
			$no = 1;
			foreach ($result as $row) 
			{
				$aset_result = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
				?>
				<tr>
					<td align="center"><?=$no++?></td>
					<td align="center"><?=$aset_result->nama_barang?></td>
					<?php 
					if ($result[0]->aset_kategori == 3) {
						?>
						<td align="center"><?=$aset_result->merk?> <?=$aset_result->type?></td>
						<td align="center"><?=$aset_result->tahun?></td>
						<td align="center"><?=$aset_result->no_rangka?></td>
						<td align="center"><?=$aset_result->no_mesin?></td>
						<td align="center"><?=$aset_result->no_polisi?></td>
						<?php
					} else {
						?>
						<td align="center"><?=$aset_result->merk?></td>
						<td align="center"><?=date('Y', strtotime($aset_result->tanggal_perolehan))?></td>
						<td align="center"><?=$aset_result->nup?></td>
						<?php
					}
					?>
				</tr>
				<?php
				}
			?>
		</table>
		<?php
		if ($result[0]->aset_kategori == 3) {
			?>
			<table class="justify" align="center" width="90%" style="font-size: 12pt;">
				<tr>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td>Surat Pengembalian Barang Inventaris ini berupa kunci kendaraan dan bukti kepemilikan berupa STNK Nomor: <?=$aset_header->no_stnk?></td>
				</tr>
			</table>
			<?php
		} else {
			?>
			<table class="justify" align="center" width="90%" style="font-size: 12pt;">
				<tr>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td><strong>PIHAK KEDUA</strong> atas penyerahan barang milik negara tersebut telah melakukan pemeriksaan atas kondisi yang telah diserahkan, dan dinyatakan dalam keadaan baik serta lengkap peralatannya. Serah terima ini dilakukan sebagai pengembalian pemakaian barang inventaris kantor.</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td>Demikian Berita Acara ini dibuat untuk dipergunakan sebagaimana mestinya.</td>
				</tr>
			</table>
			<?php
		}
		?>
		<?php
		if ($result[0]->aset_kategori == 3) {
			?>
			<table align="center" width="90%" style="font-size: 12pt;">
				<tr>
					<td colspan="3">&nbsp;</td>
				</tr>
				<tr>
					<td align="center" width="40%">&nbsp;</td>
					<td align="center" width="25%">&nbsp;</td>
					<td>Jakarta, <?=tanggal($result[0]->tanggal_penyerahan)?></td>
				</tr>
				<tr>
					<td align="center">&nbsp;</td>
					<td align="center">&nbsp;</td>
					<td>Menyetujui,</td>
				</tr>
				<tr>
					<td align="center">Penanggungjawab</td>
					<td align="center">&nbsp;</td>
					<td><?=$result[0]->mengetahui_pegawai_jabatan_pengembalian?></td>
				</tr>
				<tr style="line-height: 70px;">
					<td align="center">
						<?php
						if ($result[0]->pengajuan_status == 1 && $result[0]->penyerahan == 1 || $result[0]->pengajuan_status == 2 && $result[0]->penyerahan == 1 || $result[0]->pengajuan_status == 4 && $result[0]->penyerahan == 1 || $result[0]->pengajuan_status == 5 && $result[0]->penyerahan == 1 || $result[0]->pengajuan_status == 7 && $result[0]->penyerahan == 1) 
						{
							?>
							<img src="<?=$result[0]->signature_pemakai?>" style="width: 40%;">
							<?php
						}
						else
						{
							echo '&nbsp;';
						}
						?>
					</td>
					<td align="center">&nbsp;</td>
					<td>
						<?php
						if ($result[0]->pengajuan_status == 7 && $result[0]->penyerahan == 1) 
						{
							?>
							<img src="<?=$result[0]->signature_mengetahui?>" style="width: 45%;margin-left: 40px;">
							<?php
						}
						else
						{
							echo '&nbsp;';
						}
						?>
					</td>
				</tr>
				<tr>
					<td align="center"><?=$result[0]->pegawai_nama?></td>
					<td align="center">&nbsp;</td>
					<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?=$result[0]->nama_mengetahui?></td>
				</tr>
			</table>
			<?php
		} else {
			?>
			<table align="center" width="90%" style="font-size: 12pt;">
				<tr>
					<td colspan="2">&nbsp;</td>
				</tr>
				<tr>
					<td align="center" width="50%">Yang Menyerahkan,</td>
					<td align="center" width="50%">Yang Menerima,</td>
				</tr>
				<tr style="line-height: 70px;">
					<td align="center">
						<?php
							if ($result[0]->pengajuan_status_pengembalian == 1 || $result[0]->pengajuan_status_pengembalian == 2 || $result[0]->pengajuan_status_pengembalian == 4 || $result[0]->pengajuan_status_pengembalian == 5 || $result[0]->pengajuan_status_pengembalian == 7) 
							{
							?>
							<img src="<?=$result[0]->signature_pemakai?>" style="width: 40%;">
							<?php
							}
							else
							{
								echo '&nbsp;';
							}
						?>
					</td>
					<td align="center">
						<?php
							if ($result[0]->pengajuan_status_pengembalian == 5 || $result[0]->pengajuan_status_pengembalian == 7) 
							{
							?>
							<img src="<?=$result[0]->signature_menerima?>" style="width: 40%;">
							<?php
							}
							else
							{
								echo '&nbsp;';
							}
						?>
					</td>
				</tr>
				<tr>
					<td align="center"><?=$result[0]->pegawai_nama?></td>
					<td align="center"><?=$result[0]->nama_menerima?></td>
				</tr>
			</table>
			<?php
		}
		?>
		
		<!-- <table align="center" width="90%" style="font-size: 12pt;">
			<tr>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td align="center">
					Mengetahui,
				</td>
			</tr>
			<tr>
				<td align="center">
					<?php if ($result[0]->mengetahui_pegawai_jabatan_pengembalian != '') { echo $result[0]->mengetahui_pegawai_jabatan_pengembalian; } else { echo 'Sekretaris Inspektorat Jenderal'; } ?>
				</td>
			</tr>
			<tr style="line-height: 70px;">
				<td align="center">
					<?php
						if ($result[0]->pengajuan_status_pengembalian == 7) 
						{
						?>
						<img src="<?=$result[0]->signature_mengetahui?>" style="width: 20%;">
						<?php
						}
						else
						{
							echo '&nbsp;';
						}
					?>
				</td>
			</tr>
			<tr>
				<td align="center">
					<?=$result[0]->nama_mengetahui?>
				</td>
			</tr>
		</table> -->
	</div>
</body>
</html>
