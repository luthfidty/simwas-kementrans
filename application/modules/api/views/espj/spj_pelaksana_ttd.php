<style type="text/css">
	.lha {
		font-family: Arial !important;
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm !important;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}
	.lha2 {
		font-family: Arial !important;
		width: 21cm;
		padding: 1cm !important;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}
	:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
		font-size: 1.17em;
		margin-block-start: 1em;
		margin-block-end: 1em;
	}
	.fs14 {
		font-size: 14px;
	}
	.fs13 {
		font-size: 13px;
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
		padding: 0px 0px 0px 25px;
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
	thead.report-header {
		display: table-header-group;
	}
	canvas {
		border: 2px dashed red;
	}
	.alert-danger {
		color: white;
		-webkit-animation: danger 1000ms infinite;
		-moz-animation: danger 1000ms infinite;
		-o-animation: danger 1000ms infinite;
		animation: danger 1000ms infinite;
	}

	@-webkit-keyframes danger {
		0% { background-color: #e80016; -webkit-box-shadow: 0 0 3px #e80016; }
		50% { background-color: #ab0010; -webkit-box-shadow: 0 0 20px #ab0010; }
		100% { background-color: #e80016; -webkit-box-shadow: 0 0 3px #e80016; }
	}

	@-moz-keyframes danger {
		0% { background-color: #e80016; -moz-box-shadow: 0 0 3px #e80016; }
		50% { background-color: #ab0010; -moz-box-shadow: 0 0 20px #ab0010; }
		100% { background-color: #e80016; -moz-box-shadow: 0 0 3px #e80016; }
	}

	@-o-keyframes danger {
		0% { background-color: #e80016; box-shadow: 0 0 3px #e80016; }
		50% { background-color: #ab0010; box-shadow: 0 0 20px #ab0010; }
		100% { background-color: #e80016; box-shadow: 0 0 3px #e80016; }
	}

	@keyframes danger {
		0% { background-color: #e80016; box-shadow: 0 0 3px #e80016; }
		50% { background-color: #ab0010; box-shadow: 0 0 20px #ab0010; }
		100% { background-color: #e80016; box-shadow: 0 0 3px #e80016; }
	}
</style>
<div class="col-lg-12" style="text-align: -webkit-center;padding: 20px;background: #454543;overflow: auto;">
	<?php
	if ($data['signature_pelaksana'] == null && $this->auth->user_id())
	{
		?>
		<div class="lha2 fs14 alert-danger" style="padding-bottom: 10px !important;padding-top: 10px !important;border: none;">
			Mohon cek terlebih dahulu rincian biaya perjalanan dinas, apabila terdapat pengeluaran yang belum tercatat, mohon untuk menambahkan terlebih dahulu sebelum ditandatangani.
		</div>
		<?php
	}
	?>

	<div class="lha" style="font-size:9pt;padding: 0.5cm !important;">
		<div style="border: 1px solid black;padding: 10px;">
			<table width="45%" style="float: right;">
				<tr>
					<td width="6%">Tahun Anggaran</td>
					<td width="1%">:</td>
					<td width="10%"><b><?=$data['header']->tahun_anggaran?></b></td>
				</tr>
				<tr>
					<td width="6%">Nomor Bukti</td>
					<td width="1%">:</td>
					<td width="10%"><b><?=$data['header']->nomor_bukti?></b></td>
				</tr>
				<tr>
					<td width="6%">MAK</td>
					<td width="1%">:</td>
					<td width="10%"><b><?php if ($data['header']->mak != '') { echo $data['header']->mak; } else { echo $data['detail']->usulan_mak; } ?></b></td>
				</tr>
			</table>
			<br>
			<br>
			<br>
			<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
				<tr>
					<td colspan="7" align="center">
						<strong style="font-size: 12pt">KUITANSI / BUKTI PEMBAYARAN</strong>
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
					<td colspan="5"><b>Rp. <?=rupiah($data['biaya_pengajuan']->total_pengajuan)?>.-</b></td>
				</tr>
				<tr>
					<td valign="top" width="20%">Terbilang</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5"><i><?=terbilang($data['biaya_pengajuan']->total_pengajuan * 1)?> Rupiah</i></td>
				</tr>
				<tr>
					<td valign="top" width="20%" class="tvalign">Untuk Pembayaran</td>
					<td valign="top" align="center" width="2%" class="tvalign">:</td>
					<td valign="top" colspan="5" class="tvalign">Biaya perjalanan dinas dalam rangka <?=$data['header']->uraian?> a.n</td>
				</tr>
				<tr>
					<td valign="top" colspan="2">&nbsp;</td>
					<td valign="top" colspan="5"><?=$data['detail_pelaksana']->nama?></td>
				</tr>
				<tr>
					<td valign="top" colspan="5" width="68%">&nbsp;</td>
					<td>Jakarta,</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="5" width="68%">&nbsp;</td>
					<td>Penerima Uang</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr style="line-height: 20px;">
					<td colspan="5" align="center">&nbsp;</td>
					<td>
						<img src="<?=$data['signature_pelaksana']?>" style="width: 50%;">
					</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="5" width="68%">&nbsp;</td>
					<td><u><b><?=$data['detail_pelaksana']->nama?></b></u></td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="5" width="68%">&nbsp;</td>
					<td><b>NIP. <?=$data['detail_pelaksana']->nip?></b></td>
					<td width="1%">&nbsp;</td>
				</tr>
			</table>
			<hr style="border-top: 0.1px solid black;margin: 0px;">
			<table width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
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
						<img src="<?=$data['signature_ppk']?>" style="width: 25%;margin-left: 40px;">
					</td>
					<td colspan="4">&nbsp;</td>
					<td>
						<img src="<?=$data['signature_bendahara']?>" style="width: 55%;">
					</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><u><b><?=$data['data_ppk']->nama?></b></u></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><u><b><?=$data['data_bendahara']->nama?></b></u></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><b>NIP. <?=$data['data_ppk']->nip?></b></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><b>NIP. <?=$data['data_bendahara']->nip?></b></td>
					<td>&nbsp;</td>
				</tr>
			</table>
			<hr style="border-top: 0.1px solid black;margin: 0px;">
			<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
				<tr>
					<td colspan="7" align="center"><strong style="font-size: 12pt;">RINCIAN BIAYA PERJALANAN DINAS</strong></td>
				</tr>
				<tr>
					<td valign="top" width="20%">Lampiran SPD Nomor</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5"><?php if ($data['header']->nomor_spj != '') { echo $data['header']->nomor_spj; } else { echo $data['detail']->nomor_spd; } ?></td>
				</tr>
				<tr>
					<td valign="top" width="20%">Tanggal</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5"><?=tanggal2($data['detail_pelaksana']->sppd_pengeluaran)?></td>
				</tr>
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
			</table>
			<table class="table table-sm table-bordered">
				<tr>
					<td align="center" width="1%"><b>No.</b></td>
					<td align="center"><b>RINCIAN</b></td>
					<td align="center"><b>JUMLAH</b></td>
					<td align="center"><b>KETERANGAN</b></td>
				</tr>
				<?php
				$ttransportasi = 0;
				if ($data['transportasi'])
				{
					?>
					<tr style="font-weight:700;">
						<td>A.</td>
						<td colspan="3">BIAYA TRANSPORTASI</td>
					</tr>
					<?php
					$no = 1;
					foreach ($data['transportasi'] as $row)
					{
						$ttransportasi += $row->total;
						?>
						<tr>
							<td align="center"><?=$no++?></td>
							<td><?=$row->rincian?></td>
							<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row->total)?></span></td>
							<td width="18%" align="center"><?=$row->keterangan?></td>
						</tr>
						<?php
					}
				}
				?>
				<?php
				$tharian = 0;
				if ($data['harian'])
				{
					?>
					<tr style="font-weight:700;">
						<td>B.</td>
						<td colspan="3">UANG HARIAN</td>
					</tr>
					<?php
					$no = 1;
					foreach ($data['harian'] as $row)
					{
						$tharian += $row->total;
						?>
						<tr>
							<td align="center"><?=$no++?></td>
							<td><span class="ml-1"><?=rupiah($row->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah($row->nominal)?></td>
							<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row->total)?></span></td>
							<td width="18%" align="center"><?=ucwords(strtolower($row->kategori_spj))?> <?php if (trim($row->keterangan) != '') { echo "(".$row->keterangan.")"; } ?></td>
						</tr>
						<?php
					}
				}
				?>
				<?php
				$tpenginapan = 0;
				if ($data['penginapan'])
				{
					?>
					<tr style="font-weight:700;">
						<td>C.</td>
						<td colspan="3">BIAYA PENGINAPAN</td>
					</tr>
					<?php
					$no = 1;
					foreach ($data['penginapan'] as $row)
					{
						$tpenginapan += $row->total;
						?>
						<tr>
							<td align="center"><?=$no++?></td>
							<td><span class="ml-1"><?=rupiah($row->jumlah_hari)?></span> <span class="mr-1 ml-1">Malam</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah($row->nominal)?></td>
							<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row->total)?></span></td>
							<td width="18%" align="center"><?=$row->keterangan?></td>
						</tr>
						<?php
					}
				}
				?>
				<?php
				$trepresentasi = 0;
				if ($data['representasi'])
				{
					?>
					<tr style="font-weight:700;">
						<td>D.</td>
						<td colspan="3">UANG REPRESENTASI</td>
					</tr>
					<?php
					$no = 1;
					foreach ($data['representasi'] as $row)
					{
						$trepresentasi += $row->total;
						?>
						<tr>
							<td align="center"><?=$no++?></td>
							<td><span class="ml-1"><?=rupiah($row->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah($row->nominal)?></td>
							<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row->total)?></span></td>
							<td width="18%" align="center"><?=$row->keterangan?></td>
						</tr>
						<?php
					}
				}
				?>
				<?php
				$tuangmuka = 0;
				foreach ($data['uangmuka'] as $row)
				{
					$tuangmuka += $row->total;
				}
				$grand_total  = $ttransportasi + $tharian + $tpenginapan + $trepresentasi;
				$panjer_total = $tuangmuka;
				$sisa_total   = $grand_total - $panjer_total;
				?>
				<tr>
					<td>&nbsp;</td>
					<td>JUMLAH :</td>
					<td width="15%" style="font-weight:700;padding: 2px;"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($grand_total)?></span></td>
					<td width="18%" align="center">&nbsp;</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td colspan="3">Terbilang : <i><b><?=terbilang($grand_total)?> Rupiah</b></i></td>
				</tr>
			</table>
			<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
				<tr>
					<td valign="top" colspan="5" width="65%">&nbsp;</td>
					<td>Jakarta,</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3">Telah dibayar sejumlah</td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td width="31%">Telah menerima uang sebesar :</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3">Rp. <?=rupiah($grand_total)?></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td>Rp. <?=rupiah($grand_total)?></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><b>Bendahara Pengeluaran</b></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><b>Yang menerima</b></td>
					<td>&nbsp;</td>
				</tr>
				<tr style="line-height: 20px;">
					<td colspan="3">
						<img src="<?=$data['signature_bendahara']?>" style="width: 25%;">
					</td>
					<td colspan="2" align="center">&nbsp;</td>
					<td>
						<img src="<?=$data['signature_pelaksana']?>" style="width: 50%;">
					</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><u><b><?=$data['data_bendahara']->nama?></b></u></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><u><b><?=$data['detail_pelaksana']->nama?></b></u></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><b>NIP. <?=$data['data_bendahara']->nip?></b></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><b>NIP. <?=$data['detail_pelaksana']->nip?></b></td>
					<td>&nbsp;</td>
				</tr>
			</table>
			<hr style="border-top: 0.1px solid black;margin: 0px;">
			<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
				<tr>
					<td colspan="7" align="center"><strong style="font-size: 12pt;">PERHITUNGAN SPD RAMPUNG</strong></td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="4" width="60%">Ditetapkan sejumlah</td>
					<td width="1%">Rp.</td>
					<td align="right"><?=rupiah($grand_total)?></td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="4">Yang telah dibayar semula</td>
					<td>Rp.</td>
					<td align="right"><?=rupiah($panjer_total)?></td>
					<td>&nbsp;</td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="4">Sisa Kurang Bayar</td>
					<td style="border-top: 1px solid;border-bottom: 1px solid;">Rp.</td>
					<td align="right" style="border-top: 1px solid;border-bottom: 1px solid;"><?=rupiah($sisa_total)?></td>
					<td style="border-top: 1px solid;border-bottom: 1px solid;">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="5" width="60%">&nbsp;</td>
					<td width="31%">Pejabat Pembuat Komitmen</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="5">&nbsp;</td>
					<td>INSPEKTORAT JENDERAL</td>
					<td>&nbsp;</td>
				</tr>
				<tr style="line-height: 20px;">
					<td colspan="5">&nbsp;</td>
					<td>
						<img src="<?=$data['signature_ppk']?>" style="width: 50%;margin-left: 15px;">
					</td>
					<td>&nbsp;</td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="5">&nbsp;</td>
					<td><u><b><?=$data['data_ppk']->nama?></b></u></td>
					<td>&nbsp;</td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="5">&nbsp;</td>
					<td><b>NIP. <?=$data['data_ppk']->nip?></b></td>
					<td>&nbsp;</td>
				</tr>
			</table>
		</div>
	</div>
	<?php
	$no    = 1;
	if ($data['riil'])
	{
		?>
		<div class="lha" style="margin:25px;">
			<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: center;">
				<tr style="line-height: 1.3;">
					<td><b style="font-size: 16pt">KEMENTERIAN KOMUNIKASI DAN INFORMATIKA</b></td>
				</tr>
				<tr style="line-height: 1.3;">
					<td><b style="font-size: 16pt">INSPEKTORAT JENDERAL</b></td>
				</tr>
				<tr style="line-height: 1.3;">
					<td><b style="font-size: 10pt">Jalan Medan Merdeka Barat No. 9 Jakarta 10110</b></td>
				</tr>
				<tr style="line-height: 1.3;">
					<td>&nbsp;</td>
				</tr>
			</table>
			<hr style="border-top: 2px solid black;margin: 0px;">
			<table align="center" width="100%" class="fs13" style="margin: 0px 0px 0px 0px;text-align: justify;">
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="7" align="center"><strong style="font-size: 12pt;">DAFTAR PENGELUARAN RIIL</strong></td>
				</tr>
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="7">Yang bertanda tangan di bawah ini :</td>
				</tr>
				<tr>
					<td width="3%">&nbsp;</td>
					<td width="20%">Nama</td>
					<td width="1%">&nbsp;</td>
					<td width="1%">:</td>
					<td colspan="3" width="70%"><?=$data['detail_pelaksana']->nama?></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td colspan="2">NIP</td>
					<td width="1%">:</td>
					<td colspan="3"><?=$data['detail_pelaksana']->nip?></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td colspan="2">Jabatan</td>
					<td width="1%">:</td>
					<td colspan="3"><?=$data['detail_pelaksana']->jabatan?></td>
				</tr>
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="7">Berdasarkan Surat Perjalanan Dinas (SPD)</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td colspan="2">Nomor</td>
					<td width="1%">:</td>
					<td colspan="3"><?php if ($data['header']->nomor_spj != '') { echo $data['header']->nomor_spj; } else { echo $data['detail']->nomor_spd; } ?></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td colspan="2">Tanggal</td>
					<td width="1%">:</td>
					<td colspan="3"><?=tanggal2($data['detail_pelaksana']->sppd_pengeluaran)?></td>
				</tr>
				<tr>
					<td colspan="7">dengan ini kami menyatakan dengan sesungguhnya bahwa :</td>
				</tr>
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" class="tvalign">1.</td>
					<td valign="top" colspan="6" class="tvalign">Biaya transport pegawai dan/atau biaya penginapan di bawah ini yang tidak dapat diperoleh bukti-bukti pengeluarannya, meliputi :</td>
				</tr>
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
			</table>
			<table class="table table-sm table-bordered fs13">
				<tr style="font-weight: 700;">
					<td align="center" width="1%">No.</td>
					<td align="center">URAIAN</td>
					<td align="center" width="20%">JUMLAH</td>
				</tr>
				<?php
				$triil = 0;
				foreach ($data['riil'] as $row)
				{
					$triil += $row->total;
					?>
					<tr>
						<td align="center"><?=$no++?></td>
						<td>
							<?=$row->rincian?>
							<?php
							if (COUNT($data['riil'] == 1))
							{
								echo "<br>";
								echo "<br>";
								echo "<br>";
								echo "<br>";
								echo "<br>";
								echo "<br>";
							}
							?>
						</td>
						<td width="20%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($row->total)?></span></td>
					</tr>
					<?php
				}
				?>
				<tr style="font-weight: 700;">
					<td>&nbsp;</td>
					<td align="right">JUMLAH</td>
					<td width="20%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah($triil)?></span></td>
				</tr>
			</table>
			<table align="center" width="100%" class="fs13" style="margin: 0px 0px 0px 0px;text-align: justify;">
				<tr>
					<td valign="top" class="tvalign" width="3%">2.</td>
					<td valign="top" colspan="6" class="tvalign">Jumlah uang tersebut pada angka 1 di atas benar-benar dikeluarkan untuk pelaksanaan perjalanan dinas dimaksud dan apabila di kemudian hari terdapat kelebihan atas pembayaran, kami bersedia menyetorkan kelebihan tersebut ke Kas Negara.</td>
				</tr>
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="7" style="padding-left: 40px;">Demikian pernyataan ini kami buat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.</td>
				</tr>
				<tr>
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
			</table>
			<table align="center" width="100%" class="fs13" style="margin: 0px 0px 0px 0px;text-align: justify;">
				<tr>
					<td valign="top" colspan="5" style="width: 60%">&nbsp;</td>
					<td align="center">Jakarta, <?=tanggal2($data['detail']->end_date)?></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3" align="center" width="35%">Mengetahui/Menyetujui</td>
					<td valign="top" colspan="4">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3" align="center">Pejabat Pembuat Komitmen,</td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td width="35%" align="center">Pelaksana SPD,</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3" align="center">INSPEKTORAT JENDERAL</td>
					<td valign="top" colspan="4">&nbsp;</td>
				</tr>
				<tr style="line-height: 40px;">
					<td colspan="3" align="center">
						<img src="<?=$data['signature_ppk']?>" style="width: 50%;">
					</td>
					<td colspan="2" align="center">&nbsp;</td>
					<td align="center">
						<img src="<?=$data['signature_pelaksana']?>" style="width: 50%;">
					</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3" align="center"><u><b><?=$data['data_ppk']->nama?></b></u></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td align="center"><u><b><?=$data['detail_pelaksana']->nama?></b></u></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3" align="center"><b>NIP. <?=$data['data_ppk']->nip?></b></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td align="center"><b>NIP. <?=$data['detail_pelaksana']->nip?></b></td>
					<td>&nbsp;</td>
				</tr>
			</table>
		</div>
		<?php
	}
	?>
	<?php
	$no    = 1;
	if ($data['kuitansi_result'])
	{
		?>
		<div class="lha" style="font-size:9pt;padding: 0.5cm !important;">
			<div style="border: 1px solid black;padding: 10px;">
				<table width="45%" style="float: right;">
					<tr>
						<td width="8%">Tahun Anggaran</td>
						<td width="1%">:</td>
						<td width="10%"><b><?=$data['header']->tahun_anggaran?></b></td>
					</tr>
					<tr>
						<td width="8%">Nomor Bukti</td>
						<td width="1%">:</td>
						<td width="10%"><b><?=$data['header']->nomor_bukti?></b></td>
					</tr>
					<tr>
						<td width="8%">MAK</td>
						<td width="1%">:</td>
						<td width="10%"><b><?php if ($data['header']->mak != '') { echo $data['header']->mak; } else { echo $data['detail']->usulan_mak; } ?></b></td>
					</tr>
				</table>
				<br>
				<br>
				<br>
				<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
					<tr>
						<td colspan="7" align="center">
							<strong style="font-size: 12pt">KUITANSI / BUKTI PEMBAYARAN</strong>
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
						<td colspan="5"><b>Rp. <?=rupiah($data['kuitansi']->total_pengajuan)?>.-</b></td>
					</tr>
					<tr>
						<td valign="top" width="20%">Terbilang</td>
						<td valign="top" align="center" valign="top" width="2%">:</td>
						<td valign="top" colspan="5"><i><?=terbilang($data['kuitansi']->total_pengajuan * 1)?> Rupiah</i></td>
					</tr>
					<tr>
						<td valign="top" width="20%" class="tvalign">Untuk Pembayaran</td>
						<td valign="top" align="center" width="2%" class="tvalign">:</td>
						<td valign="top" colspan="5" class="tvalign">Biaya transportasi perjalanan dinas <?=$data['detail_pelaksana']->kabkota?> dalam rangka <?=$data['header']->uraian?>, sesuai SBM T.A <?=$data['header']->tahun_anggaran?> (PP)</td>
					</tr>
					<tr>
						<td valign="top" colspan="2">&nbsp;</td>
						<td valign="top" colspan="5">
							<br>
							<?=$data['detail_pelaksana']->nama?>
						</td>
					</tr>
					<tr>
						<td valign="top" colspan="5" width="68%">&nbsp;</td>
						<td>Jakarta,</td>
						<td width="1%">&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" colspan="5" width="68%">&nbsp;</td>
						<td>Penerima Uang</td>
						<td width="1%">&nbsp;</td>
					</tr>
					<tr style="line-height: 20px;">
						<td colspan="5" align="center">&nbsp;</td>
						<td>
							<img src="<?=$data['signature_pelaksana']?>" style="width: 50%;">
						</td>
						<td width="1%">&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" colspan="5" width="68%">&nbsp;</td>
						<td><u><b><?=$data['detail_pelaksana']->nama?></b></u></td>
						<td width="1%">&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" colspan="5" width="68%">&nbsp;</td>
						<td><b>NIP. <?=$data['detail_pelaksana']->nip?></b></td>
						<td width="1%">&nbsp;</td>
					</tr>
				</table>
				<hr style="border-top: 0.1px solid black;margin: 0px;">
				<table width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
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
							<img src="<?=$data['signature_ppk']?>" style="width: 25%;margin-left: 40px;">
						</td>
						<td colspan="4">&nbsp;</td>
						<td>
							<img src="<?=$data['signature_bendahara']?>" style="width: 50%;">
						</td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" colspan="3"><u><b><?=$data['data_ppk']->nama?></b></u></td>
						<td valign="top" colspan="2">&nbsp;</td>
						<td><u><b><?=$data['data_bendahara']->nama?></b></u></td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" colspan="3"><b>NIP. <?=$data['data_ppk']->nip?></b></td>
						<td valign="top" colspan="2">&nbsp;</td>
						<td><b>NIP. <?=$data['data_bendahara']->nip?></b></td>
						<td>&nbsp;</td>
					</tr>
				</table>
			</div>
		</div>
		<?php
	}
	?>
	<div class="lha">
		<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: center;">
			<tr style="line-height: 1.3;">
				<td><b style="font-size: 16pt">KEMENTERIAN KOMUNIKASI DAN INFORMATIKA</b></td>
			</tr>
			<tr style="line-height: 1.3;">
				<td><b style="font-size: 16pt">INSPEKTORAT JENDERAL</b></td>
			</tr>
			<tr style="line-height: 1.3;">
				<td><b style="font-size: 10pt">Jalan Medan Merdeka Barat No. 9 Jakarta 10110</b></td>
			</tr>
			<tr style="line-height: 1.3;">
				<td><i style="font-size: 10pt">Fax. 3861640  Jakarta 10110</i></td>
			</tr>
			<tr style="line-height: 1.3;">
				<td>&nbsp;</td>
			</tr>
		</table>
		<hr style="border-top: 2px solid black;margin: 0px;">
		<table align="center" width="100%" class="fs13" style="margin: 0px 0px 0px 0px;text-align: justify;">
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
				<td><?php if ($data['header']->kode_spj != '') { echo $data['header']->kode_spj; } else { echo $data['detail']->kode_spd; } ?></td>
			</tr>
			<tr>
				<td colspan="4">&nbsp;</td>
				<td>Nomor</td>
				<td width="1%">:</td>
				<td><?php if ($data['header']->nomor_spj != '') { echo $data['header']->nomor_spj; } else { echo $data['detail']->nomor_spd; } ?></td>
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
		<table class="table table-sm table-bordered fs13" width="100%">
			<tr>
				<td align="center" valign="top">
					1
				</td>
				<td valign="center" colspan="2" width="40%">
					Pejabat Pembuat Komitmen
				</td>
				<td valign="center" colspan="2" width="60%">
					<?=$data['data_ppk']->nama?>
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
					<?=$data['detail_pelaksana']->nama?> &nbsp;&nbsp; NIP. <?=$data['detail_pelaksana']->nip?>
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
					<ol style="list-style-type: lower-alpha;">
						<li><?php if ($data['detail_pelaksana']->pangkat_golongan == null) { echo "-"; } else { echo $data['detail_pelaksana']->pangkat_golongan; } ?></li>
						<li><?php if ($data['detail_pelaksana']->jabatan == null) { echo "-"; } else { echo $data['detail_pelaksana']->jabatan; }?> / <?php if ($data['detail_pelaksana']->instansi == null) { echo "-"; } else { echo $data['detail_pelaksana']->instansi; }?></li>
						<li><?php if ($data['detail_pelaksana']->golongan_biaya == null) { echo "C"; } else { echo $data['detail_pelaksana']->golongan_biaya; }?></li>
					</ol>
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
					<?=$data['header']->uraian?>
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
					<?=$data['detail_pelaksana']->angkutan?>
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
					<?=$data['detail_pelaksana']->kabkota_berangkat?>
					<br>
					<?=$data['detail_pelaksana']->kabkota?>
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
					<ol style="list-style-type: lower-alpha;">
						<li><?=$data['jumlah_hari']?> Hari</li>
						<li><?=tanggal2($data['start_date'])?></li>
						<li><?=tanggal2($data['end_date'])?></li>
					</ol>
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
					<ol style="list-style-type: lower-alpha;">
						<li>Inspektorat Jenderal Kem. Transmigrasi</li>
						<li><?php if ($data['header']->mak != '') { echo $data['header']->mak; } else { echo $data['detail']->usulan_mak; } ?></li>
					</ol>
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
					<?=$data['header']->keterangan_lain?>
				</td>
			</tr>
		</table>
		<table align="center" width="100%" class="fs13" style="margin: 0px 0px 0px 0px;text-align: justify;">
			<tr>
				<td colspan="7" align="center">&nbsp;</td>
			</tr>
			<tr>
				<td valign="top" colspan="5" width="68%">&nbsp;</td>
				<td>Dikeluarkan di : Jakarta</td>
				<td width="1%">&nbsp;</td>
			</tr>
			<tr>
				<td valign="top" colspan="5">&nbsp;</td>
				<td>Tanggal : <?=tanggal2($data['detail_pelaksana']->sppd_pengeluaran)?></td>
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
					<img src="<?=$data['signature_ppk_spd']?>" style="width: 60%;margin-left: 20px;">
				</td>
				<td align="center">&nbsp;</td>
			</tr>
			<tr>
				<td valign="top" colspan="5">&nbsp;</td>
				<td><u><b><?=$data['data_ppk']->nama?></b></u></td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td valign="top" colspan="5">&nbsp;</td>
				<td><b>NIP.  <?=$data['data_ppk']->nip?></b></td>
				<td>&nbsp;</td>
			</tr>
		</table>
	</div>

	<?php
	if ($data['signature_pelaksana'] == null)
	{
		if ($data['detail_pelaksana']->signature != null)
		{
			?>
			<div class="lha2 fs14">
				<form id="form-signature">
					<input type="hidden" name="ttd_img" value="<?=$data['detail_pelaksana']->signature?>" id="ttd_img">
					<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$data['internal_id']?>">
					<input type="hidden" class="form-control" id="spj_id" name="spj_id" value="<?=$data['spj_id']?>">
					<input type="hidden" class="form-control" id="spj_pelaksana_id" name="spj_pelaksana_id" value="<?=$data['spj_pelaksana_id']?>">
					<div class="row">
						<label class="col-sm-12 col-form-label" style="text-align-last: center;">Tanda Tangan</label>
						<div class="col-sm-12" style="text-align-last: center;">
							<div class="signature-pad--body" style="text-align-last: center;">
								<img src="<?=$data['detail_pelaksana']->signature?>" style="padding: 10px;margin-bottom: 10px;width: 40%;border: 2px dashed red;">
							</div>
						</div>
						<div class="col-sm-12">
							<div class="mb-2 fs14 p-2" style="display: flex;border: 1px dashed #ccc;border-radius: 5px;">
								<input type="checkbox" name="setuju" value="1" class="form-control mr-2" id="terms" required style="width: 15px;cursor: pointer;margin-top: -7px;"> Dengan ini, saya menyatakan bahwa benar telah melaksanakan perjalanan dinas sesuai dengan ketentuan  dalam surat tugas dan bertanggung jawab atas kebenaran penggunaan biaya perjalanan dinas serta bukti pertanggungjawabannya. <br>Apabila dikemudian hari terbukti pernyataan saya ini tidak benar, maka saya bersedia menerima sanksi sesuai Peraturan Perundang-undangan.
							</div>
						</div>
						<div class="col-sm-12 mb-3" id="space-bukti-fisik" style="display:none;"></div>
						<?php
						if ($this->auth->user_id()) {
							?>
							<div class="col-sm-3">
								<a href="<?=site_url().'espj'?>" class="btn btn-sm btn-danger btn-block">Cancel</a>
							</div>
							<div class="col-sm-3">
								<a target="_blank" href="<?=site_url().'espj/transaksi/pengajuan_detail/'.base64_encode($data['internal_id']).'/'.base64_encode('SINGLE-UPDATE').'/'.base64_encode($data['spj_id']).'/'.base64_encode($data['spj_pelaksana_id'])?>" class="btn btn-sm btn-default btn-block">Kelola Komponen Biaya</a>
							</div>
							<div class="col-sm-3">
								<a target="_blank" href="<?=site_url().'espj/transaksi/pengajuan_upload/'.base64_encode($data['internal_id']).'/'.base64_encode($data['spj_id']).'/'.base64_encode($data['spj_pelaksana_id'])?>" class="btn btn-sm btn-default btn-block">Upload Bukti Dukung</a>
							</div>
							<div class="col-sm-3">
								<button type="button" id="save" class="btn btn-sm btn-success btn-block save" data-action="save" name="save" value="save">Bubuhi Tanda Tangan</button>
							</div>
							<?php
						} else {
							?>
							<div class="col-sm-6 pl-1">
								<a href="<?=site_url().'espj'?>" class="btn btn-sm btn-danger btn-block">Cancel</a>
							</div>
							<div class="col-sm-6 pr-2">
								<button type="button" id="save" class="btn btn-sm btn-success btn-block save" data-action="save" name="save" value="save">Bubuhi Tanda Tangan</button>
							</div>
							<?php
						}
						?>
					</div>
				</form>
			</div>
			<?php
		}
		else
		{
			?>
			<div class="lha2 fs14">
				<form id="form-signature">
					<input type="hidden" name="ttd_img" value="<?=$data['detail_pelaksana']->signature?>" id="ttd_img">
					<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$data['internal_id']?>">
					<input type="hidden" class="form-control" id="spj_id" name="spj_id" value="<?=$data['spj_id']?>">
					<input type="hidden" class="form-control" id="spj_pelaksana_id" name="spj_pelaksana_id" value="<?=$data['spj_pelaksana_id']?>">
					<div id="signature-pad" class="signature-pad">
						<div class="row">
							<label class="col-sm-12 col-form-label" style="text-align-last: center;"><?php if ($data['signature_pelaksana'] != null) { echo "Tanda Tangan"; } else { echo "Tanda Tangan Disini"; }?></label>
							<div class="col-sm-12" style="text-align-last: center;">
								<div class="signature-pad--body" style="text-align-last: center;">
									<canvas></canvas>
								</div>
								<div class="signature-pad--footer">
									<div class="signature-pad--actions">
										<div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="mb-2 fs16 p-2" style="display: flex;border: 1px dashed #ccc;border-radius: 5px;">
									<input type="checkbox" name="setuju" value="1" class="form-control mr-2" id="terms" required style="width: 15px;cursor: pointer;margin-top: -7px;"> Saya telah menyetujui dan bertanggungjawab atas tanda tangan diatas.
								</div>
							</div>
							<div class="col-lg-12">
								<div class="row">
									<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
										<button type="button" class="btn btn-sm btn-default clear" data-action="clear" style="width: 100%;">Clear</button>
									</div>
									<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
										<button type="button" class="btn btn-sm btn-default" data-action="undo" style="width: 100%;">Undo</button>
									</div>
									<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
										<button type="button" id="save" class="btn btn-sm btn-success save" data-action="save" name="save" value="save" style="width: 100%;">Save</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
			<?php
		}
	}
	else
	{
		if ($this->auth->user_id())
		{
			?>
			<div class="fs14" style="width: 21cm;">
				<a href="<?=site_url().'espj'?>" class="btn btn-sm btn-default" data-dismiss="modal" style="width: 100%;"><b>Kembali</b></a>
			</div>
			<?php
		}
	}
	?>
</div>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/signature-pad/js/signature_pad.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
		<?php
		if ($data['signature_pelaksana'] == null)
		{
			?>
			const Toast = Swal.mixin({
				toast: true,
				position: 'bottom-end',
				showConfirmButton: false,
				timer: 3000
			});

			$.ajax({
				url: '<?php echo site_url(); ?>espj/transaksi/pengajuan_monitoring_bukti_ttd/<?=base64_encode($data['internal_id'])?>/<?=base64_encode($data['spj_id'])?>/<?=base64_encode($data['spj_pelaksana_id'])?>/<?=base64_encode('WAITING')?>',
				dataType: 'html',
				success: function(data) {
					$("#space-bukti-fisik").html(data);
					$("#space-bukti-fisik").show();
				}
			});

			<?php
			if ($data['detail_pelaksana']->signature == null)
			{
				?>
				var terms             = document.getElementById("terms");
				var wrapper           = document.getElementById("signature-pad");
				var clearButton       = wrapper.querySelector("[data-action=clear]");
				var undoButton        = wrapper.querySelector("[data-action=undo]");
				var save              = wrapper.querySelector("[data-action=save]");
				var canvas            = wrapper.querySelector("canvas");

				var signaturePad      = new SignaturePad(canvas, {
					backgroundColor : null,
					penColor : "rgb(0, 0, 139)"
				});

				function resizeCanvas() {
					var ratio =  1;
					canvas.width = canvas.offsetWidth * ratio;
					canvas.height = canvas.offsetHeight * ratio;
					canvas.getContext("2d").scale(ratio, ratio);
					signaturePad.clear();
				}

				window.onresize = resizeCanvas;
				resizeCanvas();

				function download(dataURL, filename) {
					var blob = dataURLToBlob(dataURL);
					var url = window.URL.createObjectURL(blob);

					var a = document.createElement("a");
					a.style = "display: none";
					a.href = url;
					a.download = filename;

					document.body.appendChild(a);
					a.click();

					window.URL.revokeObjectURL(url);
				}

				function dataURLToBlob(dataURL) {
					var parts = dataURL.split(';base64,');
					var contentType = parts[0].split(":")[1];
					var raw = window.atob(parts[1]);
					var rawLength = raw.length;
					var uInt8Array = new Uint8Array(rawLength);

					for (var i = 0; i < rawLength; ++i) {
						uInt8Array[i] = raw.charCodeAt(i);
					}

					return new Blob([uInt8Array], { type: contentType });
				}

				clearButton.addEventListener("click", function (event) {
					signaturePad.clear();
				});

				undoButton.addEventListener("click", function (event) {
					var data = signaturePad.toData();

					if (data) {
						data.pop();
						signaturePad.fromData(data);
					}
				});
				<?php
			}
			?>

			save.addEventListener("click", function (event) {
				var confirmAction = confirm("Apakah anda yakin data sudah benar?");
				if (confirmAction)
				{
					<?php
					if ($data['detail_pelaksana']->signature != null)
					{
						?>
						if (terms.checked)
						{
							var form = $('#form-signature')[0];
							var data = new FormData(form);
							$.ajax({
								type: "POST",
								dataType: 'json',
								enctype: 'multipart/form-data',
								url: "<?php echo site_url('/espj/transaksi/save_signature_pelaksana') ?>",
								data: data,
								processData: false,
								contentType: false,
								cache: false,
								success: function (dt) {
									Toast.fire({
										icon: dt.status,
										title: dt.msg
									});
									if (dt.status == 'success')
									{
										setTimeout(function(){
											window.location.reload();
										}, 300);
									}
								}
							});
						}
						else
						{
							alert("Silahkan centang terlebih dahulu pada kolom syarat dan ketentuan");
						}
						<?php
					}
					else
					{
						?>
						if (signaturePad.isEmpty())
						{
							alert("Silahkan isi tanda tangan terlebih dahulu.");
						}
						else
						{
							if (terms.checked)
							{
								var dataURL = signaturePad.toDataURL();
								$("#ttd_img").val(dataURL);
								var form = $('#form-signature')[0];
								var data = new FormData(form);
								$.ajax({
									type: "POST",
									dataType: 'json',
									enctype: 'multipart/form-data',
									url: "<?php echo site_url('/espj/transaksi/save_signature_pelaksana') ?>",
									data: data,
									processData: false,
									contentType: false,
									cache: false,
									success: function (dt) {
										Toast.fire({
											icon: dt.status,
											title: dt.msg
										});
										if (dt.status == 'success')
										{
											setTimeout(function(){
												window.location.reload();
											}, 300);
										}
									}
								});
							}
							else
							{
								alert("Silahkan centang terlebih dahulu pada kolom syarat dan ketentuan");
							}
						}
						<?php
					}
					?>
				}
			});
			<?php
		}
		?>
	});
</script>
