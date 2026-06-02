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
			padding: .75rem;
			vertical-align: top;
		}
		.table-sm td, .table-sm th {
			padding: 2px;
		}
		td {
			padding: 0px;
			display: table-cell;
			vertical-align: inherit;
		}
		.tvalign {
			vertical-align: top !important;
		}
		th {
			display: table-cell;
			vertical-align: inherit;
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
	</style>
</head>
<body>
	<div class="lha" style="margin:25px;">
		<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: center;">
			<tr>
				<td><b style="font-size: 16pt">KEMENTERIAN KOMUNIKASI DAN INFORMATIKA</b></td>
			</tr>
			<tr>
				<td><b style="font-size: 16pt">INSPEKTORAT JENDERAL</b></td>
			</tr>
			<tr>
				<td><b style="font-size: 10pt">Jalan Medan Merdeka Barat No. 9 Jakarta 10110</b></td>
			</tr>
			<tr>
				<td><i style="font-size: 10pt">Fax. 3861640  Jakarta 10110</i></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
		</table>
		<hr style="border-top: 2px solid black;margin: 0px;">
		<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
			<tr>
				<td colspan="7" align="center">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="4">Kementerian Negara / Lembaga :</td>
				<td width="10%">Lembar ke</td>
				<td width="1%">:</td>
				<td width="20%">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="4">Kementerian Komunikasi dan Informatika RI</td>
				<td>Kode No.</td>
				<td width="1%">:</td>
				<td><?php if ($header->kode_spj != '') { echo $header->kode_spj; } else { echo $detail->kode_spd; } ?></td>
			</tr>
			<tr>
				<td colspan="4">&nbsp;</td>
				<td>Nomor</td>
				<td width="1%">:</td>
				<td><?php if ($header->nomor_spj != '') { echo $header->nomor_spj; } else { echo $detail->nomor_spd; } ?></td>
			</tr>
			<tr>
				<td colspan="7" align="center">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="7" align="center"><strong style="font-size: 12pt;"><u>SURAT PERJALANAN DINAS (SPD)</u></strong></td>
			</tr>
			<tr>
				<td colspan="7" align="center">&nbsp;</td>
			</tr>
		</table>
		<table class="table table-sm table-bordered fs12" width="100%">
			<tr>
				<td align="center" valign="top">
					1
				</td>
				<td valign="center" colspan="2" width="40%">
					Pejabat Pembuat Komitmen
				</td>
				<td valign="center" colspan="2" width="60%">
					Dwibayu Wicaksono, A.Md
				</td>
			</tr>
			<tr>
				<td align="center" valign="top">
					2
				</td>
				<td valign="center" colspan="2">
					Nama / NIP Pegawai yang melaksanakan perjalanan dinas
				</td>
				<td valign="center" colspan="2">
					<?=$detail_pelaksana->eksternal_nama?> &nbsp;&nbsp; NIP. <?=$detail_pelaksana->eksternal_nip?>
				</td>
			</tr>
			<tr>
				<td align="center" valign="top">
					3
				</td>
				<td valign="center" colspan="2">
					&nbsp;&nbsp; a. Pangkat dan golongan
					<br>
					&nbsp;&nbsp; b. Jabatan / Instansi
					<br>
					&nbsp;&nbsp; c. Tingkat Biaya Perjalanan Dinas
				</td>
				<td valign="center" colspan="2">
					&nbsp;&nbsp; a. <?=$detail_pelaksana->eksternal_panggol?>
					<br>
					&nbsp;&nbsp; b. <?=$detail_pelaksana->eksternal_jabatan?> / <?=$detail_pelaksana->eksternal_instansi?>
					<br>
					&nbsp;&nbsp; c. <?=$detail_pelaksana->golongan_biaya?>
				</td>
			</tr>
			<tr>
				<td align="center" valign="top">
					4
				</td>
				<td valign="center" colspan="2">
					Maksud Perjalanan Dinas
				</td>
				<td valign="center" colspan="2">
					<?=$detail->judul?>
				</td>
			</tr>
			<tr>
				<td align="center" valign="top">
					5
				</td>
				<td valign="center" colspan="2">
					Alat angkutan yang dipergunakan
				</td>
				<td valign="center" colspan="2">
					<?=$detail_pelaksana->angkutan?>
				</td>
			</tr>
			<tr>
				<td align="center" valign="top">
					6
				</td>
				<td valign="center" colspan="2">
					&nbsp;&nbsp; a. Tempat berangkat
					<br>
					&nbsp;&nbsp; b. Tempat Tujuan
				</td>
				<td valign="center" colspan="2">
					<?=$detail_pelaksana->kabkota_berangkat?>
					<br>
					<?php if ($detail->jenis_perjadin == 1) { echo $detail_pelaksana->negara_nama; } else { echo $detail_pelaksana->kabkota; } ?>
				</td>
			</tr>
			<tr>
				<td align="center" valign="top">
					7
				</td>
				<td valign="center" colspan="2">
					&nbsp;&nbsp; a. Lamanya perjalanan dinas
					<br>
					&nbsp;&nbsp; b. Tanggal berangkat
					<br>
					&nbsp;&nbsp; c. Tanggal harus kembali
				</td>
				<td valign="center" colspan="2">
					&nbsp;&nbsp; a. <?=$jumlah_hari?> Hari
					<br>
					&nbsp;&nbsp; b. <?=tanggal2($start_date)?>
					<br>
					&nbsp;&nbsp; c. <?=tanggal2($end_date)?>
				</td>
			</tr>
			<tr>
				<td align="center" valign="top" width="1%">
					8
				</td>
				<td align="center" valign="center" width="15%">
					Pengikut :
				</td>
				<td align="center" valign="center" width="15%">
					Nama
				</td>
				<td align="center" valign="center" width="15%">
					Tanggal Lahir
				</td>
				<td align="center" valign="center">
					Keterangan
				</td>
			</tr>
			<tr>
				<td align="center" valign="center">
					&nbsp;
				</td>
				<td valign="center">
					&nbsp;&nbsp; 1
					<br>
					&nbsp;&nbsp; 2
					<br>
					&nbsp;&nbsp; 3
					<br>
					&nbsp;&nbsp; 4
					<br>
					&nbsp;&nbsp; 5
				</td>
				<td valign="center" align="center">
					-
					<br>
					-
					<br>
					-
					<br>
					-
					<br>
					-
				</td>
				<td valign="center" align="center">
					-
					<br>
					-
					<br>
					-
					<br>
					-
					<br>
					-
				</td>
				<td valign="center" align="center">
					-
					<br>
					-
					<br>
					-
					<br>
					-
					<br>
					-
				</td>
			</tr>
			<tr>
				<td align="center" valign="top">
					9
				</td>
				<td valign="center" colspan="2">
					Pembebanan Anggaran :
					<br>
					&nbsp;&nbsp; a. Instansi
					<br>
					&nbsp;&nbsp; b. Akun
				</td>
				<td valign="center" colspan="2">
					<br>
					&nbsp;&nbsp; a. Inspektorat Jenderal Kem. Transmigrasi
					<br>
					&nbsp;&nbsp; b. <?=$detail->usulan_mak?>
				</td>
			</tr>
			<tr>
				<td align="center" valign="top">
					10
				</td>
				<td valign="center" colspan="2">
					Keterangan lain-lain :
				</td>
				<td valign="center" colspan="2">
					<!-- <?=$header->keterangan_lain?> -->
				</td>
			</tr>
		</table>
		<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
			<tr>
				<td colspan="7" align="center">&nbsp;</td>
			</tr>
			<tr>
				<td valign="top" colspan="5" width="75%">&nbsp;</td>
				<td>Dikeluarkan di : Jakarta</td>
				<td width="1%">&nbsp;</td>
			</tr>
			<tr>
				<td valign="top" colspan="5">&nbsp;</td>
				<td>Tanggal : <?=tanggal2($detail_pelaksana->sppd_pengeluaran)?></td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td colspan="7" align="center">&nbsp;</td>
			</tr>
			<tr>
				<td valign="top" colspan="5">&nbsp;</td>
				<td>Pejabat Pembuat Komitmen</td>
				<td>&nbsp;</td>
			</tr>
			<tr style="line-height: 40px;">
				<td colspan="5" align="center">&nbsp;</td>
				<td>
					<?php
					if ($detail_pelaksana->sppd_verifikasi == 1)
					{
						?>
						<img src="<?=$signature_ppk?>" style="width: 20%;margin-left: 15px;">
						<?php
					}
					?>
				</td>
				<td align="center">&nbsp;</td>
			</tr>
			<tr>
				<td valign="top" colspan="5">&nbsp;</td>
				<td><u><b>Dwibayu Wicaksono, A.Md</b></u></td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td valign="top" colspan="5">&nbsp;</td>
				<td><b>NIP.  198710172009121001</b></td>
				<td>&nbsp;</td>
			</tr>
		</table>
	</div>
</body>
</html>
