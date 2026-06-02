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
				<td align="right" colspan="7">
					<strong>Lampiran</strong>
				</td>
			</tr>
		</table>
		<br>
		<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
			<tr>
				<td colspan="3">
					<div style="width:650px;">
						<table style="border: 1px solid;width:50%;">
							<tr>
								<td colspan="2" style="padding: 5px;padding-bottom: 0px;">LAMPIRAN SPD</td>
							</tr>
							<tr>
								<td style="padding: 5px;padding-top: 0px;padding-bottom: 10px;">Nomor : <?=$detail->nomor_spd?></td>
								<td align="center" style="padding: 5px;padding-top: 0px;padding-bottom: 10px;" width="40%">Tanggal : <?=tanggal($detail->tanggal_st)?></td>
							</tr>
						</table>
					</div>
				</td>
				<td colspan="3">
					<div style="width:2000px;">&nbsp;</div>
				</td>
				<td colspan="1">
					PERATURAN DIREKTUR JENDERAL PERBENDAHARAAN NOMOR PER- 22/PB/2013 TENTANG KETENTUAN LEBIH LANJUT PELAKSANAAN PERJALANAN DINAS DALAM NEGERI BAGI PEJABAT NEGARA, PEGAWAI NEGERI DAN PEGAWAI TIDAK TETAP
				</td>
			</tr>
		</table>
		<br>
		<br>
		<br>
		<table align="center" width="50%" style="margin: 0px 0px 0px 0px;">
			<tr>
				<td>&nbsp;</td>
				<td colspan="2" style="vertical-align: top !important;width: 400px !important;">DAFTAR PESERTA KEGIATAN</td>
				<td colspan="2" align="center" style="vertical-align: top !important;"> : </td>
				<td colspan="2" style="vertical-align: top !important;text-align: justify;"><?=$header->uraian?></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td colspan="2" style="vertical-align: top !important;">TANGGAL PENYELENGGARAAN</td>
				<td colspan="2" align="center" style="vertical-align: top !important;"> : </td>
				<td colspan="2" style="vertical-align: top !important;"><?php if ($detail->start_date != $detail->end_date) { echo tanggal($detail->start_date).' - '.tanggal($detail->end_date); } else { echo tanggal($detail->start_date); } ?></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td colspan="2" style="vertical-align: top !important;">KOTA TEMPAT PENYELENGGARAAN</td>
				<td colspan="2" align="center" style="vertical-align: top !important;"> : </td>
				<td colspan="2" style="vertical-align: top !important;"><?php if ($lokasi) { echo $lokasi->lokasi_detail; } else { echo "-"; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td colspan="2" style="vertical-align: top !important;">SATUAN KERJA</td>
				<td colspan="2" align="center" style="vertical-align: top !important;"> : </td>
				<td colspan="2" style="vertical-align: top !important;">Inspektorat Jenderal</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td colspan="2" style="vertical-align: top !important;">KEMENTERIAN NEGARA/LEMBAGA</td>
				<td colspan="2" align="center" style="vertical-align: top !important;"> : </td>
				<td colspan="2" style="vertical-align: top !important;">Kementrans</td>
			</tr>
		</table>
		<br>
		<table width="100%" class="table table-sm table-bordered" style="margin:0 !important;">
			<thead>
				<tr>
					<td align="center" class="tvalign" rowspan="2">NO</td>
					<td align="center" class="tvalign" rowspan="2">Nama Pelaksana SPD</td>
					<td align="center" class="tvalign" rowspan="2">NIP</td>
					<td align="center" class="tvalign" rowspan="2">Pangkat / Golongan</td>
					<td align="center" class="tvalign" rowspan="2">Jabatan</td>
					<td align="center" class="tvalign" rowspan="2">Tempat Kedudukan Asal</td>
					<td align="center" class="tvalign" rowspan="2">Tingkat Biaya Perjalanan Dinas</td>
					<td align="center" class="tvalign" rowspan="2">Alat Angkutan yang digunakan</td>
					<td align="center" class="tvalign" colspan="2">Surat Tugas</td>
					<td align="center" class="tvalign" colspan="2">Tanggal</td>
					<td align="center" class="tvalign" rowspan="2">Lamanya Perjalanan Dinas</td>
					<td align="center" class="tvalign" rowspan="2">Keterangan</td>
				</tr>
				<tr>
					<td align="center" class="tvalign">No</td>
					<td align="center" class="tvalign">Tanggal</td>
					<td align="center" class="tvalign">Keberangkatan Dari Tempat Kedudukan Asal</td>
					<td align="center" class="tvalign">Tiba Kembali Kedudukan Asal</td>
				</tr>
			</thead>
			<tbody>
				<?php
				$no  = 1;
				foreach ($detail_pelaksana as $row) 
				{
					$exDate     = explode(',', $row->date);
					$jumlah_hari = COUNT($exDate);
					if ($jumlah_hari > 0) 
					{
						sort($exDate);
						$start_date = $exDate[0];
						$end_date   = end($exDate);
					}
					else
					{
						$detail_tanggal = $this->spj_model->get_detail_pelaksana_tanggal($internal_id, $row->internal_auditor_id);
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
							$start_date  = $detail->start_date;
							$end_date    = $detail->end_date;
							$jumlah_hari = 0;
						}
					}
					?>
					<tr>
						<td align="center" width="1%"><?=$no++?></td>
						<td width="12%"><?=$row->nama?></td>
						<td align="center" width="8%"><?php if ($row->nip != '') { echo $row->nip; } else { echo '-'; } ?></td>
						<td align="center" width="10%"><?php if ($row->pangkat_golongan != '') { echo $row->pangkat_golongan; } else { echo '-'; } ?></td>
						<td align="center" width="15%"><?php if ($row->jabatan != '') { echo $row->jabatan; } else { echo '-'; } ?></td>
						<td align="center" width="5%">Kementrans</td>
						<td align="center" width="5%"><?php if ($row->golongan_biaya != '') { echo $row->golongan_biaya; } else { echo 'C'; } ?></td>
						<td align="center" width="8%"><?php if ($row->angkutan != '') { echo $row->angkutan; } else { echo '-'; } ?></td>
						<td align="center"><?=$detail->nomor_st?></td>
						<td align="center"><?=tanggal($detail->tanggal_st)?></td>
						<td align="center"><?=tanggal($start_date)?></td>
						<td align="center"><?=tanggal($end_date)?></td>
						<td align="center"><?php if ($jumlah_hari > 0) { echo $jumlah_hari.' Hari'; } else { echo '-'; } ?></td>
						<td align="center" width="1%">&nbsp;</td>
					</tr>
					<?php
				}
				?>
			</tbody>
		</table>
		<br>
		<br>
		<br>
		<table width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
			<tr>
				<td width="70%">&nbsp;</td>
				<td align="center">Jakarta,  <?=tanggal($detail->end_date)?></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td align="center">PPK Satuan Kerja Penyelenggara</td>
			</tr>
			<tr style="line-height: 20px;">
				<td>&nbsp;</td>
				<td align="center">
					<img src="<?=$signature_ppk?>" style="width: 110px;margin-left: 20px;">
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td align="center"><u><b><?=$data_ppk->nama?></b></u></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td align="center"><b><?=$data_ppk->nip?></b></td>
			</tr>
		</table>
	</div>
</body>
</html>