<!DOCTYPE html>
<html>
<head>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta charset="utf-8">
	<title><?php echo isset($page_title) ? "{$page_title} : " : ''; e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom'); ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>
	<style type="text/css">
        @page {
            margin-top: 1.5cm;
            margin-left: 1.5cm;
            margin-right: 1.5cm;
            margin-bottom: 1.5cm;
        }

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
        tfoot {
            display: table-footer-group;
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
		.justify { text-align: justify;}
	</style>
</head>
<body>
	<div class="lha" style="line-height: 1.5rem;">
		<table align="center" width="100%">
			<tr>
				<td align="center">
                    <img src="<?= FCPATH . 'uploads/kop_surat/' . $detail->kop ?>" width="100%;" />
				</td>
			</tr>
		</table>
		<table align="center" width="90%" style="font-size: 12pt;">
			<tr>
				<td align="center">
					<strong>Tanda Terima Seminar Kit</strong>
				</td>
			</tr>
			<tr>
				<td align="center">
					<strong>"<?=$detail->judul?>"</strong>
				</td>
			</tr>
			<tr>
				<td align="center">&nbsp;</td>
			</tr>
		</table>
		<table class="justify" align="center" width="90%" style="font-size: 12pt;">
			<tr>
				<td width="20%">Hari/Tanggal</td>
				<td width="2%" align="center"> : </td>
				<td><?=tanggal6($detail->tanggal_awal, $detail->tanggal_akhir)?></td>
			</tr>
			<tr>
				<td>Tempat</td>
				<td align="center"> : </td>
				<td><?php if ($detail) { echo $detail->lokasi_detail; } else { echo '-'; } ?></td>
			</tr>
			<tr>
				<td colspan="3">&nbsp;</td>
			</tr>
		</table>
		<table class="table" border="1" align="center" style="font-size: 12pt;width: 95% !important;">
			<thead>
                <tr>
                    <td align="center" width="1%"><strong>NO</strong></td>
                    <td align="center"><strong>NAMA</strong></td>
                    <td align="center"><strong>JABATAN</strong></td>
                    <td align="center"><strong>SATUAN KERJA</strong></td>
                    <td align="center"><strong>TANDA TANGAN</strong></td>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_peserta) {
                    $no = 1;
                    foreach ($result_peserta as $row) {
                        ?>
                        <tr>
                            <td align="center"><?=$no++?></td>
                            <td><?=$row->nama?></td>
                            <td><?php if ($row->jabatan != '') { echo $row->jabatan; } else { echo '-'; } ?></td>
                            <td><?php if ($row->organisasi != '') { echo $row->organisasi; } else { echo '-'; } ?></td>
                            <td align="center">
                                <img src="<?=$row->ttd?>" style="width: 80px;">
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    $no = 1;
                    for ($i=0; $i < 15; $i++) { 
                        ?>
                        <tr>
                            <td align="center"><?php echo $no++; ?></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
		</table>
	</div>
</body>
</html>
