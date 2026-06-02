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
			font-size: 5pt;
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
			vertical-align: middle !important;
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
	<div class="lha">
		<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
			<tr>
				<td colspan="3">&nbsp;</td>
				<td align="center" width="45%">
					<strong>
						<?=$header->uraian?><br><br>
						<!-- Tanggal <?php if ($detail->start_date != $detail->end_date) { echo tanggal($detail->start_date).' - '.tanggal($detail->end_date); } else { echo tanggal($detail->start_date); } ?><br>
						<?php if ($lokasi) { echo $lokasi->lokasi_detail; } else { echo "-"; } ?><br><br> -->
					</strong>
				</td>
				<td colspan="3">&nbsp;</td>
			</tr>
			<tr>
				<td valign="top" width="20%">NAMA SATKER</td>
				<td valign="top" align="center" valign="top" width="2%">:</td>
				<td valign="top" colspan="5">INSPEKTORAT JENDERAL KEMENTRANS</td>
			</tr>
			<tr>
				<td valign="top" width="20%">KODE SATKER</td>
				<td valign="top" align="center" valign="top" width="2%">:</td>
				<td valign="top" colspan="5">664280</td>
			</tr>
			<tr>
				<td valign="top" width="20%">PROGRAM</td>
				<td valign="top" align="center" valign="top" width="2%">:</td>
				<td valign="top" colspan="5">WA</td>
			</tr>
			<tr>
				<td valign="top" width="20%">MAK</td>
				<td valign="top" align="center" valign="top" width="2%">:</td>
				<td valign="top" colspan="5"><?php if ($header->mak != '') { echo $header->mak; } else { echo $detail->usulan_mak; } ?></td>
			</tr>
		</table>
		<br>
		<table width="100%" class="table table-sm table-bordered" style="margin:0 !important;">
			<tr>
				<td align="center" class="tvalign" rowspan="2" width="1%">NO</td>
				<td align="center" class="tvalign" rowspan="2" width="12%">NAMA</td>
				<td align="center" class="tvalign" rowspan="2" width="1%">GOL</td>
				<td align="center" class="tvalign" rowspan="2" width="10%">NIP</td>
				<td align="center" class="tvalign" rowspan="2" width="8%">TUJUAN</td>
				<td align="center" class="tvalign" rowspan="2">TANGGAL PERJALANAN</td>
				<td align="center" class="tvalign" rowspan="2" width="1%">LAMA PERJALANAN</td>
				<td align="center" class="tvalign" rowspan="2" width="7%">KUITANSI TRANSPORT SESUAI SBM TA <?=$detail->tahun?></td>
				<td align="center" class="tvalign" rowspan="2" width="7%">PENGELUARAN RIIL</td>
				<td align="center" class="tvalign" colspan="4">UANG HARIAN</td>
				<td align="center" class="tvalign" rowspan="2" width="7%">REPRESENTASI</td>
				<td align="center" class="tvalign" rowspan="2" width="7%">PENGINAPAN</td>
				<td align="center" class="tvalign" rowspan="2" width="7%">JUMLAH</td>
			</tr>
			<tr>
				<td align="center" class="tvalign" width="5%">DIKLAT</td>
				<td align="center" class="tvalign" width="5%">FULLBOARD</td>
				<td align="center" class="tvalign" width="5%">FULLDAY</td>
				<td align="center" class="tvalign" width="5%">FULL</td>
			</tr>
			<?php
			$no                    = 1;
			$ttransport_sbm        = 0;
			$ttransport_riil       = 0;
			$tuangharian_diklat    = 0;
			$tuangharian_fullboard = 0;
			$tuangharian_fullday   = 0;
			$tuangharian_full      = 0;
			$trepresentasi         = 0;
			$tpenginapan           = 0;
			$tsubtotal             = 0;
			foreach ($detail_pelaksana as $row)
			{
				if ($row->kategori_pelaksana == 'EKSTERNAL')
				{
					$exGolongan = explode('-', $row->pangkat_golongan);
					if ($exGolongan[1] == '')
					{
						$golongan = "-";
					}
					else
					{
						$golongan = $exGolongan[1];
					}
				}
				else
				{
					if ($row->golongan == '' || $row->golongan == '0')
					{
						$golongan = "-";
					}
					else
					{
						$golongan = $row->golongan;
					}
				}

				$asal   = $row->kabkota_berangkat;
				if ($detail->jenis_perjadin == 1)
				{
					$tujuan = $row->negara_nama;
				}
				else
				{
					$tujuan = $row->kabkota;
				}

				// $detail_tanggal = $this->spj_model->get_detail_pelaksana_tanggal($internal_id, $row->internal_auditor_id);
				// if ($detail_tanggal)
				// {
				// 	$tgl1        = $detail_tanggal[0]->tanggal;
				// 	$tgl2        = end($detail_tanggal)->tanggal;
				// 	$start_date  = $tgl1;
				// 	$end_date    = $tgl2;
				// }
				// else
				// {
				// 	$start_date  = $detail->start_date;
				// 	$end_date    = $detail->end_date;
				// }

				$exDate     = explode(',', $row->date);
				sort($exDate);
				$start_date = $exDate[0];
				$end_date   = end($exDate);

				// Lama Perjalanan Berdasarkan Tanggal Dipilih
				$lama_perjalanan = COUNT($exDate);
				if ($start_date != $end_date)
				{
					$exStartDate = explode('-', $start_date);
					$exEndDate   = explode('-', $end_date);
					if ($exStartDate[1] == $exEndDate[1])
					{
						$extanggal_perjalanan = explode(' ', tanggal($start_date));
						$tanggal_perjalanan = $exStartDate[2].' - '.$exEndDate[2].' '.$extanggal_perjalanan[1].' '.$exStartDate[0];
					}
					else
					{
						$tanggal_perjalanan = tanggal($start_date).' - '.tanggal($end_date);
					}
				}
				else
				{
					$tanggal_perjalanan = tanggal($start_date);
				}

				// Lama Perjalanan Berdasarkan Uang Harian
				// $lama_perjalanan = $this->spj_model->get_sum_jumlah_hari($row->id);

				// KUITANSI TRANSPORT
				$transport_sbm = $this->spj_model->get_sum_transport($row->id, '2');

				// KUITANSI TRANSPORT RIIL
				$transport_sp = $this->spj_model->get_sum_transport($row->id, '1');

				// KUITANSI TRANSPORT RIIL
				$transport_riil = $this->spj_model->get_sum_transport($row->id, '0');

				$transport_riil_all = ($transport_sp->jumlah * 1) + ($transport_riil->jumlah * 1);

				// UANG HARIAN FULLBOARD
				$diklat    = $this->spj_model->get_sum_uangharian($row->id, '4');
				$fullboard = $this->spj_model->get_sum_uangharian($row->id, '2');
				$fullday   = $this->spj_model->get_sum_uangharian($row->id, '1');
				$full      = $this->spj_model->get_sum_uangharian($row->id, '3');

				// UANG REPRESENTASI
				$representasi = $this->spj_model->get_sum_uangrepresentasi($row->id);

				// BIAYA PENGINAPAN
				$penginapan = $this->spj_model->get_sum_biayapenginapan($row->id);

				// JUMLAH PER PELAKSANA
				$subtotal = ($diklat->jumlah * 1) + ($fullboard->jumlah * 1) + ($fullday->jumlah * 1) + ($full->jumlah * 1) + ($representasi->jumlah * 1) + ($penginapan->jumlah * 1) + ($transport_sbm->jumlah * 1) + ($transport_riil_all * 1);

				// GRAND TOTAL
				$ttransport_sbm        += $transport_sbm->jumlah * 1;
				$ttransport_riil       += $transport_riil_all * 1;
				$tuangharian_diklat    += $diklat->jumlah * 1;
				$tuangharian_fullboard += $fullboard->jumlah * 1;
				$tuangharian_fullday   += $fullday->jumlah * 1;
				$tuangharian_full      += $full->jumlah * 1;
				$trepresentasi         += $representasi->jumlah * 1;
				$tpenginapan           += $penginapan->jumlah * 1;
				$tsubtotal             += $subtotal * 1;
				?>
				<tr>
					<td align="center"><?=$no++?></td>
					<td><?=$row->nama?></td>
					<td align="center"><?=$golongan?></td>
					<td align="center"><?php if ($row->nip != '') { echo $row->nip; } else { echo '-'; } ?></td>
					<td align="center"><?=strtoupper($asal)?> - <?=strtoupper($tujuan)?></td>
					<td align="center"><?=$tanggal_perjalanan?></td>
					<td align="center"><?php if ($lama_perjalanan == 0) { echo "-"; } else { echo $lama_perjalanan.' Hari'; } ?></td>
					<td align="right">Rp <?php if (rupiah($transport_sbm->jumlah) == 0) { echo '-'; } else { echo rupiah($transport_sbm->jumlah); } ?></td>
					<td align="right">Rp <?php if (rupiah($transport_riil_all) == 0) { echo '-'; } else { echo rupiah($transport_riil_all); } ?></td>
					<td align="right">Rp <?php if (rupiah($diklat->jumlah) == 0) { echo '-'; } else { echo rupiah($diklat->jumlah); } ?></td>
					<td align="right">Rp <?php if (rupiah($fullboard->jumlah) == 0) { echo '-'; } else { echo rupiah($fullboard->jumlah); } ?></td>
					<td align="right">Rp <?php if (rupiah($fullday->jumlah) == 0) { echo '-'; } else { echo rupiah($fullday->jumlah); } ?></td>
					<td align="right">Rp <?php if (rupiah($full->jumlah) == 0) { echo '-'; } else { echo rupiah($full->jumlah); } ?></td>
					<td align="right">Rp <?php if (rupiah($representasi->jumlah) == 0) { echo '-'; } else { echo rupiah($representasi->jumlah); } ?></td>
					<td align="right">Rp <?php if (rupiah($penginapan->jumlah) == 0) { echo '-'; } else { echo rupiah($penginapan->jumlah); } ?></td>
					<td align="right">Rp <?php if (rupiah($subtotal) == 0) { echo '-'; } else { echo rupiah($subtotal); } ?></td>
				</tr>
				<?php
			}
			?>
			<tr>
				<td colspan="7" align="center">JUMLAH</td>
				<td align="right">Rp <?php if (rupiah($ttransport_sbm) == 0) { echo '-'; } else { echo rupiah($ttransport_sbm); } ?></td>
				<td align="right">Rp <?php if (rupiah($ttransport_riil) == 0) { echo '-'; } else { echo rupiah($ttransport_riil); } ?></td>
				<td align="right">Rp <?php if (rupiah($tuangharian_diklat) == 0) { echo '-'; } else { echo rupiah($tuangharian_diklat); } ?></td>
				<td align="right">Rp <?php if (rupiah($tuangharian_fullboard) == 0) { echo '-'; } else { echo rupiah($tuangharian_fullboard); } ?></td>
				<td align="right">Rp <?php if (rupiah($tuangharian_fullday) == 0) { echo '-'; } else { echo rupiah($tuangharian_fullday); } ?></td>
				<td align="right">Rp <?php if (rupiah($tuangharian_full) == 0) { echo '-'; } else { echo rupiah($tuangharian_full); } ?></td>
				<td align="right">Rp <?php if (rupiah($trepresentasi) == 0) { echo '-'; } else { echo rupiah($trepresentasi); } ?></td>
				<td align="right">Rp <?php if (rupiah($tpenginapan) == 0) { echo '-'; } else { echo rupiah($tpenginapan); } ?></td>
				<td align="right">Rp <?php if (rupiah($tsubtotal) == 0) { echo '-'; } else { echo rupiah($tsubtotal); } ?></td>
			</tr>
		</table>
		<table style="margin:0 !important;">
			<tr>
				<td colspan="7"><i>TERBILANG : <?=terbilang($tsubtotal)?> Rupiah</i></td>
			</tr>
		</table>
		<br>
		<br>
		<br>
		<br>
		<table width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
			<tr>
				<td>&nbsp;</td>
				<td align="center">Jakarta,  <?=tanggal($detail->end_date)?></td>
			</tr>
			<tr>
				<td align="center">BENDAHARA PENGELUARAN</td>
				<td align="center">PEJABAT PEMBUAT KOMITMEN</td>
			</tr>
			<tr>
				<td align="center">INSPEKTORAT JENDERAL</td>
				<td align="center">INSPEKTOR JENDERAL</td>
			</tr>
			<tr style="line-height: 20px;">
				<td align="center">
					<img src="<?=$signature_bendahara?>" style="width: 110px;">
				</td>
				<td align="center">
					<img src="<?=$signature_ppk?>" style="width: 110px;margin-left: 20px;">
				</td>
			</tr>
			<tr>
				<td align="center"><u><b><?=$data_bendahara->nama?></b></u></td>
				<td align="center"><u><b><?=$data_ppk->nama?></b></u></td>
			</tr>
			<tr>
				<td align="center"><b><?=$data_bendahara->nip?></b></td>
				<td align="center"><b><?=$data_ppk->nip?></b></td>
			</tr>
		</table>
	</div>
</body>
</html>
