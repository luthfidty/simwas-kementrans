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
			font-size: 9pt;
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
						<?=$toolbar_title?>
                        <br>
                        Berdasarkan Surat Tugas <?=$detail->nomor_st?>
                        <br>
					</strong>
				</td>
				<td colspan="3">&nbsp;</td>
			</tr>
		</table>
		<br>
		<table width="100%" class="table table-sm table-bordered" style="margin:0 !important;">
			<tr>
				<td align="center" class="tvalign" width="1%">No</td>
				<td align="center" class="tvalign">Nama</td>
				<td align="center" class="tvalign" width="9%">Lama Perjalanan Dinas</td>
				<td align="center" class="tvalign" width="9%">Total Biaya Taksi Bandara</td>
				<td align="center" class="tvalign" width="9%">Total Biaya Transportasi Antar Kabupaten</td>
				<td align="center" class="tvalign" width="9%">Total Biaya Pesawat / Kereta</td>
				<td align="center" class="tvalign" width="9%">Total Uang Harian</td>
				<td align="center" class="tvalign" width="9%">Total Biaya Penginapan</td>
				<td align="center" class="tvalign" width="9%">Total Biaya Lainnya</td>
				<td align="center" class="tvalign" width="9%">Total</td>
				<td align="center" class="tvalign" width="9%">Disetujui PPK</td>
			</tr>
			<?php
			$no = 1;
            $ttaksi_bandara   = 0;
            $tantar_kabupaten = 0;
            $tpesawat_kereta  = 0;
            $tuang_harian     = 0;
            $tpenginapan      = 0;
            $ttlain           = 0;
            $ttotal           = 0;
            $tdisetujui_ppk   = 0;
			foreach ($detail_pelaksana as $row)
			{
				$taksi_bandara   = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $row->id, 1, 'ALL', 2);
                $antar_kabupaten = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $row->id, 1, 'ALL', 3);
                $pesawat_kereta  = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $row->id, 1, 'ALL', 1);
                $uang_harian     = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $row->id, 2, 'ALL', 'ALL');
                $penginapan      = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $row->id, 3, 'ALL', 'ALL');
                $lain            = $this->spj_panjer_model->sum_biaya_spj($spj_panjer_id, $row->id, 7, 'ALL', 'ALL');
                $total           = $taksi_bandara->sub_total + $antar_kabupaten->sub_total + $pesawat_kereta->sub_total + $uang_harian->sub_total + $penginapan->sub_total + $lain->sub_total;
                $disetujui_ppk   = $row->nominal_ppk * 1;
                $lama_hari       = COUNT(explode(',', $row->date));

                $ttaksi_bandara   += $taksi_bandara->sub_total;
                $tantar_kabupaten += $antar_kabupaten->sub_total;
                $tpesawat_kereta  += $pesawat_kereta->sub_total;
                $tuang_harian     += $uang_harian->sub_total;
                $tpenginapan      += $penginapan->sub_total;
                $ttlain           += $tlain->sub_total;
                $ttotal           += $total;
                $tdisetujui_ppk   += $disetujui_ppk;
				?>
				<tr>
					<td align="center"><?=$no++?></td>
					<td><?=$row->nama?></td>
					<td align="center"><?=$lama_hari?> Hari</td>
					<td align="right">Rp <?=rupiah2($taksi_bandara->sub_total) ?></td>
					<td align="right">Rp <?=rupiah2($antar_kabupaten->sub_total) ?></td>
					<td align="right">Rp <?=rupiah2($pesawat_kereta->sub_total) ?></td>
					<td align="right">Rp <?=rupiah2($uang_harian->sub_total) ?></td>
					<td align="right">Rp <?=rupiah2($penginapan->sub_total) ?></td>
					<td align="right">Rp <?=rupiah2($lain->sub_total) ?></td>
					<td align="right">Rp <?=rupiah2($total) ?></td>
					<td align="right">Rp <?=rupiah2($disetujui_ppk) ?></td>
				</tr>
				<?php
			}
			?>
			<tr>
				<td colspan="9" align="center">Total</td>
				<td align="right">Rp <?=rupiah2($ttotal)?></td>
				<td align="right">Rp <?=rupiah2($tdisetujui_ppk)?></td>
			</tr>
		</table>
		<br>
		<br>
		<table width="100%" style="margin: 0px 0px 0px 0px;text-align: center;">
			<tr>
				<td>Pejabat Pembuat Komitmen</td>
				<td>PIC Uang Muka</td>
			</tr>
			<tr style="line-height: 20px;">
				<td>
					<img src="<?=$signature_ppk?>" style="width: 15%;">
				</td>
				<td>
					<img src="<?=$signature_pic?>" style="width: 15%;">
				</td>
			</tr>
			<tr>
				<td><u><b><?=$data_ppk->nama?></b></u></td>
				<td><u><b><?=$data_pic->nama?></b></u></td>
			</tr>
			<tr>
				<td><b>NIP. <?=$data_ppk->nip?></b></td>
				<td><b>NIP. <?=$data_pic->nip?></b></td>
			</tr>
		</table>
	</div>
</body>
</html>
