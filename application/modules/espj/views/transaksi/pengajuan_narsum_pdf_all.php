<!DOCTYPE html>
<html>
<head>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta charset="utf-8">
	<title><?php echo isset($page_title) ? "{$page_title} : " : ''; e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom'); ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>
	<style type="text/css">
		@page { margin: 35px; }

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
	<?php
	$jumlah_spj = COUNT($detail_pelaksana);
	$no_spj = 1;
	foreach ($detail_pelaksana as $row_pelaksana)
	{
		if ($row_pelaksana->ttd == 1)
		{
			$signature_pelaksana = $row_pelaksana->ttd_img;
		}
		else
		{
			$signature_pelaksana = null;
		}
		?>
		<div id="<?php if($jumlah_spj != $no_spj) { echo "page_break"; } ?>" class="lha" style="font-size:10pt;border: 1px solid black;padding:0px;">
			<hr style="border-top: 0.1px solid black;margin: 0px;margin-top: 15px;">
			<table width="50%" style="float: right;padding: 10px;">
				<tr>
					<td width="6%">Tahun Anggaran</td>
					<td width="1%">:</td>
					<td width="10%"><b><?=$header->tahun_anggaran?></b></td>
				</tr>
				<tr>
					<td width="6%">Nomor Bukti</td>
					<td width="1%">:</td>
					<td width="10%"><b><?=$header->nomor_bukti?></b></td>
				</tr>
				<tr>
					<td width="6%">Mata Anggaran</td>
					<td width="1%">:</td>
					<td width="10%"><b><?php if ($header->mak != '') { echo $header->mak; } else { echo $detail->usulan_mak; } ?></b></td>
				</tr>
			</table>
			<br>
			<br>
			<br>
			<br>
			<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;padding: 10px;">
				<tr>
					<td colspan="7" align="center">
						<strong style="font-size: 14pt">KUITANSI / BUKTI PEMBAYARAN</strong>
						<br>
						<br>
					</td>
				</tr>
				<tr>
					<td valign="top" width="20%">Sudah Terima Dari</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5">Kuasa Pengguna Anggaran</td>
				</tr>
				<tr>
					<td colspan="2">&nbsp;</td>
					<td valign="top" colspan="5">Inspektorat Jenderal Kementerian Komunikasi dan Informatika</td>
				</tr>
				<tr>
					<td valign="top" width="20%">Jumlah Uang</td>
					<td align="center" valign="top" width="2%">:</td>
					<td colspan="5"><b>Rp. <?=rupiah2($row_pelaksana->tarif_total)?>.-</b></td>
				</tr>
				<tr>
					<td valign="top" width="20%">Terbilang</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5"><i><?=terbilang($row_pelaksana->tarif_total * 1)?> Rupiah</i></td>
				</tr>
				<tr>
					<td valign="top" width="20%" class="tvalign">Untuk Pembayaran</td>
					<td valign="top" align="center" width="2%" class="tvalign">:</td>
					<td valign="top" colspan="5" class="tvalign">
						Honor narasumber kegiatan <?=$header->uraian?> a.n. <?=$row_pelaksana->nama?>, (<?=$row_pelaksana->jabatan?>, <?=$row_pelaksana->instansi?>) <?php if ($row_pelaksana->pangkat != '') { echo $row_pelaksana->pangkat.' ('.$row_pelaksana->golongan.')'; } ?> NPWP: <?=$row_pelaksana->npwp?>
						<br>
						<br>
						<br>
					</td>
				</tr>
				<tr>
					<td valign="top" width="20%">B r u t t o</td>
					<td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
					<td valign="top"><span style="margin-right: 40px;">Rp</span><span style="float:right;"><?=rupiah2($row_pelaksana->tarif_total)?></span></td>
					<td valign="top" colspan="2" width="30%">&nbsp;</td>
					<td>Jakarta,</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" width="20%"><u>PPh pasal 21</u></td>
					<td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
					<td valign="top" style="border-bottom: 1px solid !important;"><span style="margin-right: 40px;">Rp</span><span style="float:right;"><?=rupiah2($row_pelaksana->tarif_pph)?></span></td>
					<td valign="top" colspan="2" width="30%" style="padding-left: 10px;">(<?php if ($row_pelaksana->golongan_header != '') { echo ' Gol. '.$row_pelaksana->golongan_header.' '; } ?>Tarif <?=$row_pelaksana->tarif_pph_persentase * 1?>%)</td>
					<td>Penerima Uang</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr style="line-height: 20px;">
					<td valign="top" width="20%">N e t t o</td>
					<td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
					<td valign="top"><span style="margin-right: 40px;">Rp</span><span style="float:right;"><?=rupiah2($row_pelaksana->tarif_total - $row_pelaksana->tarif_pph)?></span></td>
					<td valign="top" colspan="2" width="30%">&nbsp;</td>
					<td>
						<img src="<?=$signature_pelaksana?>" style="width: 50%;">
					</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="5" width="85%">&nbsp;</td>
					<td><u><b><?=$row_pelaksana->nama?></b></u></td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="5" width="85%">&nbsp;</td>
					<td><b>NIP. <?=$row_pelaksana->nip?></b></td>
					<td width="1%">&nbsp;</td>
				</tr>
			</table>
			<hr style="border-top: 0.1px solid black;margin: 0px;">
			<table width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;padding: 10px;">
				<tr>
					<td valign="top" colspan="3">Setuju dibebankan pada mata anggaran berkenaan,</td>
					<td width="1%">&nbsp;</td>
					<td width="1%">&nbsp;</td>
					<td width="31%">Lunas dibayar tanggal :</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3">a.n Kuasa Pengguna Anggaran</td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td>Bendahara Pengeluaran,</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3">Pejabat Pembuat Komitmen</td>
					<td valign="top">&nbsp;</td>
					<td valign="top">&nbsp;</td>
					<td valign="top">&nbsp;</td>
					<td valign="top">&nbsp;</td>
				</tr>
				<tr style="line-height: 20px;">
					<td>
						<img src="<?=$signature_ppk?>" style="width: 50%;margin-left: 40px;">
					</td>
					<td colspan="4">&nbsp;</td>
					<td>
						<img src="<?=$signature_bendahara?>" style="width: 50%;">
					</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><u><b><?=$data_ppk->nama?></b></u></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><u><b><?=$data_bendahara->nama?></b></u></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><b>NIP. <?=$data_ppk->nip?></b></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><b>NIP. <?=$data_bendahara->nip?></b></td>
					<td>&nbsp;</td>
				</tr>
			</table>
			<hr style="border-top: 0.1px solid black;margin: 0px;margin-bottom: 15px;">
		</div>
		<?php
		$no_spj++;
	}
	?>
</body>
</html>
