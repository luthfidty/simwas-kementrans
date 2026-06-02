<!DOCTYPE html>
<html>
<head>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta charset="utf-8">
	<title><?php echo isset($page_title) ? "{$page_title} : " : ''; e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom'); ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>
    <style type="text/css">
        body {
            font-family: 'Arial' !important;
        }
		@page { margin: 20px; }

		#page_break {
			page-break-after: always;
            font-family: 'Arial' !important;
		}
		.lha {
			text-align: justify;
            font-family: 'Arial' !important;
			font-size: 10pt;
		}
		:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
			font-size: 1.17em;
			margin-block-start: 1em;
			margin-block-end: 1em;
		}
        .fs18 {
			font-size: 18px;
		}
        .fs16 {
			font-size: 16px;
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
        .mb-0 {
			margin-bottom: 0rem !important;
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
			border: 0.5px solid #000;
		}
		.table {
			width: 100%;
			margin-bottom: 1rem;
			color: #000;
			background-color: transparent;
			font-family: Arial;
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
			border: 0.5px solid #000;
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
    <center>
        <h5 class="fs10" style="margin-bottom:0px;">DAFTAR PENERIMA HONOR SATUAN TUGAS <?=$master->uraian?><br>SESUAI <?=$master->jenis_sk?> NO. <?=$master->nomor?> TAHUN <?=$master->periode_tahun?><br>Bulan : <?=$bulan?></h5>
    </center>
    <br>
	<div id="page_break" class="lha" style="font-size:6pt;padding:10px;">
        <table class="table table-sm table-bordered" style="font-family: 'Arial';">
            <thead>
                <tr>
                    <td class="tvalign fw800" align="center" width="1%">NO</td>
                    <td class="tvalign fw800" align="center" width="15%">NAMA</td>
                    <td class="tvalign fw800" align="center" width="10%">NPWP</td>
                    <td class="tvalign fw800" align="center" width="4%">GOL.</td>
                    <td class="tvalign fw800" align="center" width="4%">Tarif PPh Ps 21</td>
                    <td class="tvalign fw800" align="center" width="12%">JABATAN</td>
                    <td class="tvalign fw800" align="center">JUMLAH BULAN</td>
                    <td class="tvalign fw800" align="center">HONOR PERBULAN (Rp)</td>
                    <td class="tvalign fw800" align="center">JUMLAH KOTOR (Rp)</td>
                    <td class="tvalign fw800" align="center">PPh Ps 21 (Rp)</td>
                    <td class="tvalign fw800" align="center">JUMLAH BERSIH (Rp)</td>
                    <td class="tvalign fw800" align="center" colspan="2">TANDA TANGAN</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                <?php
                $no = 1;
                foreach ($detail_pelaksana as $row) {
                    ?>
                    <tr>
                        <td class="tvalign" align="center"><?=$no?></td>
                        <td class="tvalign"><?=$row->pegawai_nama?></td>
                        <td class="tvalign" align="center"><?=$row->pegawai_npwp?></td>
                        <td class="tvalign" align="center"><?=$row->pegawai_golongan?></td>
                        <td class="tvalign" align="center"><?=$row->tarif_pph21 * 1?>%</td>
                        <td class="tvalign" align="center"><?=$row->sk_jabatan_nama?></td>
                        <td class="tvalign" align="center" width="3%"><?=rupiah2($row->jangka_waktu)?></td>
                        <td class="tvalign" align="right" width="5%"><?=rupiah2($row->tarif_honor)?></td>
                        <td class="tvalign" align="right" width="5%"><?=rupiah2($row->total_kotor)?></td>
                        <td class="tvalign" align="right" width="5%"><?=rupiah2($row->total_pph21)?></td>
                        <td class="tvalign" align="right" width="5%"><?=rupiah2($row->total_bersih)?></td>
                        <td class="tvalign" align="center" width="2%"><?=$no?></td>
                        <td class="tvalign" align="center" width="10%">
                            <?php
                            if ($row->ttd == 0) {
                                echo '..........';
                            } else {
                                if ($row->kategori == 'INTERNAL') {
                                    echo '<img src="'.$row->ttd_pelaksana.'" style="width: 60%;">';
                                } else {
                                    echo '<img src="'.$row->ttd_img.'" style="width: 60%;">';
                                }
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                    $no++;
                }
                ?>
            </tbody>
        </table>
        <table class="table table-sm">
            <tr>
               <td width="50%" align="center" style="padding: 0px;">Menyetujui :</td> 
               <td width="50%" align="center" style="padding: 0px;">Jakarta, <?=tanggal2($header->pembayaran_on)?></td> 
            </tr>
            <tr>
               <td align="center" style="padding: 0px;">Pejabat Pembuat Komitmen</td> 
               <td align="center" style="padding: 0px;">Bendahara Pengeluaran</td> 
            </tr>
            <tr style="line-height: 20px;">
				<td align="center" style="padding: 0px;">
                    <?php
					if ($header->status == 3 || $header->status == 5 || $header->status == 6) 
					{
						?>
					    <img src="<?=$data_ppk->signature?>" style="width: 40%;">
						<?php
					}
					else
					{
						echo '<br><br>';
					}
					?>
				</td>
				<td align="center" style="padding: 0px;">
                <?php
					if ($header->status == 5 || $header->status == 6) 
					{
						?>
					    <img src="<?=$data_bendahara->signature?>" style="width: 40%;">
						<?php
					}
					else
					{
						echo '<br><br>';
					}
					?>
				</td>
			</tr>
            <tr>
				<td align="center" style="padding: 0px;"><u><?=$data_ppk->nama?><?php if ($data_ppk->gelar_belakang != '') { echo ', '.$data_ppk->gelar_belakang; } ?></u></td>
				<td align="center" style="padding: 0px;"><u><?=$data_bendahara->nama?><?php if ($data_bendahara->gelar_belakang != '') { echo ', '.$data_bendahara->gelar_belakang; } ?></u></td>
			</tr>
			<tr>
				<td align="center" style="padding: 0px;"><?=$data_ppk->nip?></td>
				<td align="center" style="padding: 0px;"><?=$data_bendahara->nip?></td>
			</tr>
        </table>
    </div>
</body>
</html>
