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
	<div class="lha" style="font-size:8pt;border: 1px solid black;padding:10px;">
		<table width="45%" style="float: right;">
			<tr>
				<td width="5%">Tahun Anggaran</td>
				<td width="1%">:</td>
				<td width="10%"><b><?=$header->tahun_anggaran?></b></td>
			</tr>
			<tr>
				<td width="5%">Nomor Bukti</td>
				<td width="1%">:</td>
				<td width="10%"><b><?=$header->nomor_bukti?></b></td>
			</tr>
			<tr>
				<td width="5%">Akun</td>
				<td width="1%">:</td>
        <td width="10%"><b><?=$header->akun?></b></td>
			</tr>
      <tr>
				<td width="5%">Kepada</td>
				<td width="1%">:</td>
        <td width="10%"><b><?=$header->ttd_nama_penerima?></b></td>
			</tr>
      <tr>
				<td width="5%">Satker</td>
				<td width="1%">:</td>
        <td width="10%"><b>664280 - INSPEKTORAT JENDERAL</b></td>
			</tr>
		</table>
		<br>
    <br>
		<br>
		<br>
    <br>
    <br>
    <br>
    <br>
		<br>
		<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
			<tr>
				<td colspan="6" align="center">
					<strong style="font-size: 12pt">KUITANSI / BUKTI PEMBAYARAN<br><br></strong>
				</td>
			</tr>
			<tr>
				<td valign="top" width="20%">Sudah Terima Dari</td>
				<td valign="top" align="center" valign="top" width="2%">:</td>
				<td valign="top" colspan="4">Pejabat Pembuat Komitmen</td>
			</tr>
			<tr>
				<td colspan="2">&nbsp;</td>
				<td valign="top" colspan="4">Satker INSPEKTORAT JENDERAL</td>
			</tr>
			<tr>
				<td valign="top" width="20%">Jumlah Uang</td>
				<td align="center" valign="top" width="2%">:</td>
				<td colspan="4"><b>Rp. <?=rupiah2($jumlah_biaya->total)?>.00</b></td>
			</tr>
			<tr>
				<td valign="top" width="20%">Terbilang</td>
				<td valign="top" align="center" valign="top" width="2%">:</td>
				<td valign="top" colspan="4"><i><?=terbilang($jumlah_biaya->total * 1)?> Rupiah</i></td>
			</tr>
      <tr>
				<td valign="top" width="20%">Kuitansi Supplier</td>
				<td valign="top" align="center" valign="top" width="2%">:</td>
				<td valign="top" colspan="4"><?=$header->nomor_kuitansi?></td>
			</tr>
			<tr>
				<td valign="top" width="20%" class="tvalign">Untuk Pembayaran</td>
				<td valign="top" align="center" width="2%" class="tvalign">:</td>
				<td valign="top" colspan="4" class="tvalign"><?=$header->uraian?></td>
			</tr>
			<tr>
        <td rowspan="4" colspan="3" width="50%">
					<?php
					if ($header->pajak_unsur == 1)
					{
						$jenis_pajak = json_decode($header->pajak_jenis);
						?>
						<br>
						<table style="width:100%">
							<tr>
								<td valign="top" width="35%">B r u t t o</td>
								<td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
								<td valign="top" width="40%"><span style="margin-right: 30px;">Rp</span><span style="float:right;"><?=rupiah2($jumlah_biaya->total)?></span></td>
								<td valign="top" colspan="2" width="30%">&nbsp;</td>
							</tr>
							<?php
							$no_pajak = 1;
							$tpajak   = 0;
							foreach ($jenis_pajak as $key => $value)
							{
								$master_pajak = $this->spj_non_model->get_jenis_pajak($value->jenis_pajak_id);
								$tpajak += $value->jenis_pajak_nominal * 1;
								?>
								<tr>
									<td valign="top" width="35%"><?=$master_pajak->nama?></td>
									<td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
									<td valign="top"><span style="margin-right: 30px;">Rp</span><span style="float:right;"><?=rupiah2($value->jenis_pajak_nominal)?></span></td>
									<td valign="top" colspan="2" width="30%" style="padding-left: 10px;">(Tarif <?=$value->jenis_pajak_tarif * 1?>%)</td>
								</tr>
								<?php
								$no_pajak++;
							}
							?>
							<tr>
								<td valign="top" colspan="3"><hr style="border-top:1px solid #000 !important;border-bottom:none !important;"></td>
								<td valign="top" colspan="2" width="30%">&nbsp;</td>
							</tr>
							<tr>
								<td valign="top" width="35%" style="border-bottom:1px solid transparent;">N e t t o</td>
								<td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
								<td valign="top"><span style="margin-right: 30px;">Rp</span><span style="float:right;"><?=rupiah2($jumlah_biaya->total - $tpajak)?></span></td>
								<td valign="top" colspan="2" width="30%">&nbsp;</td>
							</tr>
						</table>
						<br>
						<?php
					}
					?>
				</td>
				<td align="center" colspan="3"><br><span style="margin-left:90px;">KOTA JAKARTA PUSAT, <?=tanggal2($header->created_on)?></span></td>
			</tr>
			<tr>
				<td class="tvalign" align="center" colspan="3"><span style="margin-left:90px;">PENERIMA UANG</span></td>
			</tr>
			<tr style="line-height: 40px;">
				<td align="center" colspan="3">
					<?php
					if ($signature_pelaksana)
					{
						?>
						<img src="<?=$signature_pelaksana?>" style="width: 30%;margin-left:90px;">
						<?php
					}
					else
					{
						if (!$header->pajak_unsur == 1)
						{
							echo "<br>";
						}
					}
					?>
				</td>
			</tr>
			<tr>
				<td align="center" colspan="3">
					<?php
					if ($header->ttd_nama_penerima != null)
					{
						?>
						<b style="margin-left:90px;"><?=$header->ttd_nama_penerima?></b>
						<?php
					}
					else
					{
						?>
						<i style="margin-left:90px;color:grey;">Penerima Belum Dipilih</i>
						<?php
					}
					?>
				</td>
			</tr>
		</table>
		<hr style="border-top: 0.1px solid black;margin: 0px;">
		<table width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
			<tr>
				<td align="center" colspan="3" width="50%">a.n Kuasa Pengguna Anggaran</td>
        <td align="center" colspan="3">Lunas dibayar tanggal :</td>
			</tr>
			<tr>
				<td align="center" colspan="3" width="50%">Pejabat Pembuat Komitmen</td>
        <td align="center" colspan="3">Bendahara Pengeluaran</td>
			</tr>
			<tr style="line-height: 40px;">
				<td align="center" colspan="3" width="50%">
          <?php if (!$signature_ppk) { echo "<br>"; } ?>
					<img src="<?=$signature_ppk?>" style="width: 30%;margin-left: 30px;">
				</td>
				<td align="center" colspan="3">
					<img src="<?=$signature_bendahara?>" style="width: 30%;">
				</td>
			</tr>
			<tr>
				<td align="center" colspan="3" width="50%"><u><b><?php if ($ppk->gelar_depan != '') { echo strtoupper($ppk->gelar_depan).' '; } ?><?=strtoupper($ppk->nama)?><?php if ($ppk->gelar_belakang != '') { echo ', '.strtoupper($ppk->gelar_belakang); } ?></b></u></td>
				<td align="center" colspan="3"><u><b><?php if ($bendahara->gelar_depan != '') { echo strtoupper($bendahara->gelar_depan).' '; } ?><?=strtoupper($bendahara->nama)?><?php if ($bendahara->gelar_belakang != '') { echo ', '.strtoupper($bendahara->gelar_belakang); } ?></b></u></td>
			</tr>
			<tr>
				<td align="center" colspan="3" width="50%"><b>NIP. <?=$ppk->nip?></b></td>
				<td align="center" colspan="3"><b>NIP. <?=$bendahara->nip?></b></td>
			</tr>
		</table>
		<hr style="border-top: 0.1px solid black;margin: 0px;">
    <table width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
			<tr>
				<td colspan="3">Barang/pekerjaan tersebut telah diterima/diselesaikan dengan lengkap dan</td>
			</tr>
			<tr>
				<td align="center" colspan="1">Pejabat yang bertanggung jawab</td>
        <td align="center" colspan="2">&nbsp;</td>
			</tr>
      <tr>
				<td align="center" colspan="1">Penerima Barang</td>
        <td align="center" colspan="2">&nbsp;</td>
			</tr>
		</table>
	</div>
</body>
</html>
