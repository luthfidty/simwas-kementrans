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
	<?php
	$jumlah_spj = COUNT($detail_pelaksana);
	$no_spj = 1;
	foreach ($detail_pelaksana as $row_pelaksana)
	{
		$transportasi    = $this->spj_model->get_biaya_spj($spj_id, $row_pelaksana->id, 1);
		$harian          = $this->spj_model->get_biaya_spj($spj_id, $row_pelaksana->id, 2);
		$penginapan      = $this->spj_model->get_biaya_spj($spj_id, $row_pelaksana->id, 3);
		$representasi    = $this->spj_model->get_biaya_spj($spj_id, $row_pelaksana->id, 4);
		$uangmuka        = $this->spj_model->get_biaya_spj($spj_id, $row_pelaksana->id, 5);
		$riil            = $this->spj_model->get_biaya_spj_riil($spj_id, $row_pelaksana->id);
		$kuitansi        = $this->spj_model->get_biaya_spj_kuitansi($spj_id, $row_pelaksana->id);
		$kuitansi_result = $this->spj_model->get_biaya_spj_kuitansi_result($spj_id, $row_pelaksana->id);

		$this->db->select("*", false);
		$this->db->from("z_audit_internal_auditor_detail");
		$this->db->where("deleted", 0);
		$this->db->where("internal_id", $internal_id);
		$this->db->where("internal_auditor_id", $row_pelaksana->internal_auditor_id);
		$this->db->group_by("tanggal");
		$this->db->order_by("tanggal", "ASC");
		$detail_tanggal = $this->db->get()->result();

		if ($detail_tanggal)
		{
			$tgl1        = $detail_tanggal[0]->tanggal;
			$tgl2        = end($detail_tanggal)->tanggal;
			$start_date  = $tgl1;
			$end_date    = $tgl2;
			$jumlah_hari = COUNT($detail_tanggal);
		}
		else
		{
			$tgl1        = new DateTime($detail->start_date);
			$tgl2        = new DateTime($detail->end_date);
			$start_date  = $detail->start_date;
			$end_date    = $detail->end_date;
			$jumlah_hari = $tgl2->diff($tgl1)->days + 1;
		}

		$this->db->select("SUM(total) as total_pengajuan", false);
		$this->db->from("z_spj_pelaksana_detail");
		$this->db->where("deleted", 0);
		$this->db->where("spj_id", $spj_id);
		$this->db->where("spj_pelaksana_id", $row_pelaksana->id);
		$this->db->where("sbm_kategori_id !=", 5);
		$biaya_pengajuan = $this->db->get()->row();

		$signature_pelaksana = $row_pelaksana->ttd_img;

		if ($row_pelaksana->sppd_verifikasi == 1)
		{
			$signature_ppk_spd = $data_ppk->signature;
		}
		else
		{
			$signature_ppk_spd = null;
		}
		?>
		<div id="page_break" class="lha" style="font-size:8pt;border: 1px solid black;padding:10px;">
			<table width="35%" style="float: right;">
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
					<td width="6%">MAK</td>
					<td width="1%">:</td>
					<td width="10%"><b><?php if ($header->mak != '') { echo $header->mak; } else { echo $detail->usulan_mak; } ?></b></td>
				</tr>
			</table>
			<br>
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
					<td colspan="5"><b>Rp. <?=rupiah2($biaya_pengajuan->total_pengajuan)?>.-</b></td>
				</tr>
				<tr>
					<td valign="top" width="20%">Terbilang</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5"><i><?=terbilang($biaya_pengajuan->total_pengajuan * 1)?> Rupiah</i></td>
				</tr>
				<tr>
					<td valign="top" width="20%" class="tvalign">Untuk Pembayaran</td>
					<td valign="top" align="center" width="2%" class="tvalign">:</td>
					<td valign="top" colspan="5" class="tvalign">Biaya perjalanan dinas dalam rangka <?=$header->uraian?> a.n</td>
				</tr>
				<tr>
					<td valign="top" colspan="2">&nbsp;</td>
					<td valign="top" colspan="5"><?=$row_pelaksana->nama?></td>
				</tr>
				<tr>
					<td valign="top" colspan="5" width="85%">&nbsp;</td>
					<td>Jakarta,</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="5" width="85%">&nbsp;</td>
					<td>Penerima Uang</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr style="line-height: 20px;">
					<td colspan="5" align="center">&nbsp;</td>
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
			<hr style="border-top: 0.1px solid black;margin: 0px;">
			<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
				<tr>
					<td colspan="7" align="center"><strong style="font-size: 12pt;">RINCIAN BIAYA PERJALANAN DINAS</strong></td>
				</tr>
				<tr>
					<td valign="top" width="20%">Lampiran SPD Nomor</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5"><?php if ($header->nomor_spj != '') { echo $header->nomor_spj; } else { echo $detail->nomor_spd; } ?></td>
				</tr>
				<tr>
					<td valign="top" width="20%">Tanggal</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5"><?=tanggal2($row_pelaksana->sppd_pengeluaran)?></td>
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
				$grand_total   = 0;
				$ttransportasi = 0;
				if ($transportasi)
				{
					?>
					<tr style="font-weight:700;">
						<td>A.</td>
						<td colspan="3">BIAYA TRANSPORTASI</td>
					</tr>
					<?php
					$no = 1;
					foreach ($transportasi as $row)
					{
						$ttransportasi += $row->total;
						?>
						<tr>
							<td align="center"><?=$no++?></td>
							<td><?=$row->rincian?></td>
							<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($row->total)?></span></td>
							<td width="18%" align="center"><?=$row->keterangan?></td>
						</tr>
						<?php
					}
				}
				?>
				<?php
				$tharian = 0;
				if ($harian)
				{
					?>
					<tr style="font-weight:700;">
						<td>B.</td>
						<td colspan="3">UANG HARIAN</td>
					</tr>
					<?php
					$no = 1;
					foreach ($harian as $row)
					{
						$tharian += $row->total;
						?>
						<tr>
							<td align="center"><?=$no++?></td>
							<td><span class="ml-1"><?=rupiah2($row->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row->nominal)?></td>
							<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($row->total)?></span></td>
							<td width="18%" align="center"><?=ucwords(strtolower($row->kategori_spj))?> <?php if (trim($row->keterangan) != '') { echo "(".$row->keterangan.")"; } ?></td>
						</tr>
						<?php
					}
				}
				?>
				<?php
				$tpenginapan = 0;
				if ($penginapan)
				{
					?>
					<tr style="font-weight:700;">
						<td>C.</td>
						<td colspan="3">BIAYA PENGINAPAN</td>
					</tr>
					<?php
					$no = 1;
					foreach ($penginapan as $row)
					{
						$tpenginapan += $row->total;
						?>
						<tr>
							<td align="center"><?=$no++?></td>
							<td><span class="ml-1"><?=rupiah2($row->jumlah_hari)?></span> <span class="mr-1 ml-1">Malam</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row->nominal)?></td>
							<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($row->total)?></span></td>
							<td width="18%" align="center"><?=$row->keterangan?></td>
						</tr>
						<?php
					}
				}
				?>
				<?php
				$trepresentasi = 0;
				if ($representasi)
				{
					?>
					<tr style="font-weight:700;">
						<td>D.</td>
						<td colspan="3">UANG REPRESENTASI</td>
					</tr>
					<?php
					$no = 1;
					foreach ($representasi as $row)
					{
						$trepresentasi += $row->total;
						?>
						<tr>
							<td align="center"><?=$no++?></td>
							<td><span class="ml-1"><?=rupiah2($row->jumlah_hari)?></span> <span class="mr-1 ml-1">Hari</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row->nominal)?></td>
							<td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($row->total)?></span></td>
							<td width="18%" align="center"><?=$row->keterangan?></td>
						</tr>
						<?php
					}
				}
				?>
				<?php
				$tuangmuka = 0;
				foreach ($uangmuka as $row)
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
					<td width="15%" style="font-weight:700;"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($grand_total)?></span></td>
					<td width="18%" align="center">&nbsp;</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td colspan="3">Terbilang : <i><b><?=terbilang($grand_total)?> Rupiah</b></i></td>
				</tr>
			</table>
			<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
				<tr>
					<td valign="top" colspan="5" width="1%">&nbsp;</td>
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
					<td valign="top" colspan="3">Rp. <?=rupiah2($grand_total)?></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td>Rp. <?=rupiah2($grand_total)?></td>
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
						<img src="<?=$signature_bendahara?>" style="width: 50%;">
					</td>
					<td colspan="2" align="center">&nbsp;</td>
					<td>
						<img src="<?=$signature_pelaksana?>" style="width: 50%;">
					</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><u><b><?=$data_bendahara->nama?></b></u></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><u><b><?=$row_pelaksana->nama?></b></u></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><b>NIP. <?=$data_bendahara->nip?></b></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><b>NIP. <?=$row_pelaksana->nip?></b></td>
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
					<td align="right"><?=rupiah2($grand_total)?></td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="4">Yang telah dibayar semula</td>
					<td>Rp.</td>
					<td align="right"><?=rupiah2($panjer_total)?></td>
					<td>&nbsp;</td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="4">Sisa Kurang Bayar</td>
					<td style="border-top: 1px solid;border-bottom: 1px solid;">Rp.</td>
					<td align="right" style="border-top: 1px solid;border-bottom: 1px solid;"><?=rupiah2($sisa_total)?></td>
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
					<td colspan="5" align="center">&nbsp;</td>
					<td>
						<img src="<?=$signature_ppk?>" style="width: 50%;margin-left: 15px;">
					</td>
					<td>&nbsp;</td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="5">&nbsp;</td>
					<td><u><b><?=$data_ppk->nama?></b></u></td>
					<td>&nbsp;</td>
				</tr>
				<tr style="font-weight: 700;">
					<td valign="top" colspan="5">&nbsp;</td>
					<td><b>NIP. <?=$data_ppk->nip?></b></td>
					<td>&nbsp;</td>
				</tr>
			</table>
		</div>
		<?php
		$no = 1;
		if ($riil)
		{
			?>
			<div id="page_break" class="lha" style="margin:25px;">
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
						<td>&nbsp;</td>
					</tr>
				</table>
				<hr style="border-top: 2px solid black;margin: 0px;">
				<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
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
						<td colspan="3" width="70%"><?=$row_pelaksana->nama?></td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td colspan="2">NIP</td>
						<td width="1%">:</td>
						<td colspan="3"><?=$row_pelaksana->nip?></td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td colspan="2">Jabatan</td>
						<td width="1%">:</td>
						<td colspan="3"><?=$row_pelaksana->jabatan?></td>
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
						<td colspan="3"><?php if ($header->nomor_spj != '') { echo $header->nomor_spj; } else { echo $detail->nomor_spd; } ?></td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td colspan="2">Tanggal</td>
						<td width="1%">:</td>
						<td colspan="3"><?=tanggal2($row_pelaksana->sppd_pengeluaran)?></td>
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
				<table class="table table-sm table-bordered fs12">
					<tr style="font-weight: 700;">
						<td align="center" width="1%">No.</td>
						<td align="center">URAIAN</td>
						<td align="center" width="20%">JUMLAH</td>
					</tr>
					<?php
					$triil = 0;
					foreach ($riil as $row)
					{
						$triil += $row->total;
						?>
						<tr>
							<td align="center"><?=$no++?></td>
							<td>
								<?=$row->rincian?>
								<?php
								if (COUNT($riil == 1))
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
							<td width="20%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($row->total)?></span></td>
						</tr>
						<?php
					}
					?>
					<tr style="font-weight: 700;">
						<td>&nbsp;</td>
						<td align="right">JUMLAH</td>
						<td width="20%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($triil)?></span></td>
					</tr>
				</table>
				<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
					<tr>
						<td valign="top" class="tvalign">2.</td>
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
				<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
					<tr>
						<td valign="top" colspan="5" style="width: 60%">&nbsp;</td>
						<td align="center">Jakarta, <?=tanggal2($detail->end_date)?></td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" colspan="3" align="center">Mengetahui/Menyetujui</td>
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
							<img src="<?=$signature_ppk?>" style="width: 55%;">
						</td>
						<td colspan="2" align="center">&nbsp;</td>
						<td align="center">
							<img src="<?=$signature_pelaksana?>" style="width: 55%;">
						</td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" colspan="3" align="center"><u><b><?=$data_ppk->nama?></b></u></td>
						<td valign="top" colspan="2">&nbsp;</td>
						<td align="center"><u><b><?=$row_pelaksana->nama?></b></u></td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" colspan="3" align="center"><b>NIP. <?=$data_ppk->nip?></b></td>
						<td valign="top" colspan="2">&nbsp;</td>
						<td align="center"><b>NIP. <?=$row_pelaksana->nip?></b></td>
						<td>&nbsp;</td>
					</tr>
				</table>
			</div>
			<?php
		}
		?>
		<?php
		if ($kuitansi_result)
		{
			?>
			<div id="page_break" class="lha" style="font-size:9pt;border: 1px solid black;padding:10px;">
				<table width="40%" style="float: right;">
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
						<td width="6%">MAK</td>
						<td width="1%">:</td>
						<td width="10%"><b><?php if ($header->mak != '') { echo $header->mak; } else { echo $detail->usulan_mak; } ?></b></td>
					</tr>
				</table>
				<br>
				<br>
				<br>
				<br>
				<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
					<tr>
						<td colspan="7" align="center">
							<br>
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
						<td colspan="5"><b>Rp. <?=rupiah2($kuitansi->total_pengajuan)?>.-</b></td>
					</tr>
					<tr>
						<td valign="top" width="20%">Terbilang</td>
						<td valign="top" align="center" valign="top" width="2%">:</td>
						<td valign="top" colspan="5"><i><?=terbilang($kuitansi->total_pengajuan * 1)?> Rupiah</i></td>
					</tr>
					<tr>
						<td valign="top" width="20%" class="tvalign">Untuk Pembayaran</td>
						<td valign="top" align="center" width="2%" class="tvalign">:</td>
						<td valign="top" colspan="5" class="tvalign">Biaya transportasi perjalanan dinas <?php if ($detail->jenis_perjadin == 1) { echo $row_pelaksana->negara_nama; } else { echo $row_pelaksana->kabkota; } ?> dalam rangka <?=$header->uraian?>, sesuai SBM T.A <?=$header->tahun_anggaran?> (PP)</td>
					</tr>
					<tr>
						<td valign="top" colspan="2">&nbsp;</td>
						<td valign="top" colspan="5">
							<br>
							<?=$row_pelaksana->nama?>
						</td>
					</tr>
					<tr>
						<td valign="top" colspan="5" width="85%">&nbsp;</td>
						<td>Jakarta,</td>
						<td width="1%">&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" colspan="5" width="85%">&nbsp;</td>
						<td>Penerima Uang</td>
						<td width="1%">&nbsp;</td>
					</tr>
					<tr style="line-height: 20px;">
						<td colspan="5" align="center">&nbsp;</td>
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
			</div>
			<?php
		}
		?>
		<div id="<?php if($jumlah_spj != $no_spj) { echo "page_break"; } ?>" class="lha" style="margin:25px;">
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
						<?=$data_ppk->nama?>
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
						<?=$row_pelaksana->nama?> &nbsp;&nbsp; NIP. <?=$row_pelaksana->nip?>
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
							<li><?php if ($row_pelaksana->pangkat_golongan == null) { echo "-"; } else { echo $row_pelaksana->pangkat_golongan; } ?></li>
							<li><?php if ($row_pelaksana->jabatan == null) { echo "-"; } else { echo $row_pelaksana->jabatan; }?> / <?php if ($row_pelaksana->instansi == null) { echo "-"; } else { echo $row_pelaksana->instansi; }?></li>
							<li><?php if ($row_pelaksana->golongan_biaya == null) { echo "C"; } else { echo $row_pelaksana->golongan_biaya; }?></li>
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
						<?=$header->uraian?>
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
						<?=$row_pelaksana->angkutan?>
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
						<?=$row_pelaksana->kabkota_berangkat?>
						<br>
						<?php if ($detail->jenis_perjadin == 1) { echo $row_pelaksana->negara_nama; } else { echo $row_pelaksana->kabkota; } ?>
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
							<li><?=$jumlah_hari?> Hari</li>
							<li><?=tanggal2($start_date)?></li>
							<li><?=tanggal2($end_date)?></li>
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
							<li><?php if ($header->mak != '') { echo $header->mak; } else { echo $detail->usulan_mak; } ?></li>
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
						<?=$header->keterangan_lain?>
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
					<td>Tanggal : <?=tanggal2($row_pelaksana->sppd_pengeluaran)?></td>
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
						<img src="<?=$signature_ppk_spd?>" style="width: 55%;margin-left: 15px;">
					</td>
					<td align="center">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="5">&nbsp;</td>
					<td><u><b><?=$data_ppk->nama?></b></u></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="5">&nbsp;</td>
					<td><b>NIP.  <?=$data_ppk->nip?></b></td>
					<td>&nbsp;</td>
				</tr>
			</table>
		</div>
		<?php
		$no_spj++;
	}
	?>
</body>
</html>
