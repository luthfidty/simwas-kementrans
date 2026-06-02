<!DOCTYPE html>
<html>
<head>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta charset="utf-8">
	<title><?php echo isset($page_title) ? "{$page_title} : " : ''; e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom'); ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>
	<style type="text/css">
	.fs14 {
		font-size: 14px;
	}
	.fs12 {
		font-size: 12px;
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
		color: #212529;
		background-color: transparent;
	}
	table {
		display: table;
		border-collapse: collapse;
		box-sizing: border-box;
		text-indent: initial;
		border-spacing: 2px;
		border-color: grey;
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
		/*border-top: 1px solid #000;*/
	}
	.table-sm td, .table-sm th {
		padding: .3rem;
	}
	td {
		display: table-cell;
		vertical-align: inherit;
	}
	.tvalign {
		vertical-align: top !important;
	}
	#page_break {
		page-break-after: always;
	}
	.lha {
		text-align: justify;
		font-family: Arial, Helvetica, sans-serif;
		font-size: 12pt;
	}
	:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
		font-size: 1.17em;
		margin-block-start: 1em;
		margin-block-end: 1em;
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
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}
</style>
</head>
<body>
		<div class="lha">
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
        <tr>
  				<td>&nbsp;</td>
  			</tr>
        <tr>
  				<td><b style="font-size: 14pt">KONFIRMASI KEHADIRAN KEGIATAN</b></td>
  			</tr>
        <tr>
  				<td>&nbsp;</td>
  			</tr>
  		</table>
      <table width="100%" class="fs14" style="margin: 0px 0px 0px 0px;">
  			<tr>
          <td width="20%" class="tvalign">Nomor Surat Tugas</td>
          <td width="1%" class="tvalign">:</td>
          <td class="tvalign"><?=$detail->nomor_st?></td>
        </tr>
        <tr>
          <td width="20%" class="tvalign">Uraian SPJ</td>
          <td width="1%" class="tvalign">:</td>
          <td class="tvalign"><?=$header->judul?></td>
        </tr>
        <tr>
          <td width="20%" class="tvalign">Tanggal Pelaksanaan</td>
          <td width="1%" class="tvalign">:</td>
          <td class="tvalign"><?=$tanggal_pelaksanaan?></td>
        </tr>
        <tr>
          <td width="20%" class="tvalign">Lokasi Tujuan</td>
          <td width="1%" class="tvalign">:</td>
          <td class="tvalign">
            <?php
            if ($lokasi)
            {
              foreach ($lokasi as $row_lokasi)
              {
                ?>
                <?=$row_lokasi->provinsi_nama.', '.$row_lokasi->kota_nama?>
                <br>
                <?php
              }
            }
            else
            {
              ?>
              <?=$detail->provinsi.', '.$detail->lokasi?>
              <?php
            }
            ?>
          </td>
        </tr>
  		</table>
      <br>
      <table border="1" cellspacing="0" cellpadding="0" width="100%" class="fs14" style="table-layout:auto;">
        <thead class="report-header">
          <tr>
            <td align="center" style="padding: 2px;" style="width: 5%">No</td>
            <td align="center" style="padding: 2px;" style="width: 35%">Nama</td>
            <td align="center" style="padding: 2px;" style="width: 30%">NIP</td>
            <td align="center" style="padding: 2px;" style="width: 30%">Jabatan</td>
            <td align="center" style="padding: 2px;" style="width: 30%">Konfirmasi Kehadiran</td>
          </tr>
        </thead>
        <tbody>
          <?php
          $no=0;
          foreach ($auditor_result as $row_auditor)
          {
            $no++;
            if ($row_auditor->konfirmasi == 1)
            {
              $status_konfirmasi = '<span style="color:green;font-weight:800;">OK</span>';
            }
            else if ($row_auditor->konfirmasi == 2)
            {
              $status_konfirmasi = '<span style="color:red;font-weight:800;">X</span>';
            }
            else
            {
              $status_konfirmasi = '<span style="color:grey;font-weight:800;">-</span>';
            }
            ?>
            <tr>
              <td style="padding: 2px;" align="center"><?=$no?></td>
              <?php
              if ($row_auditor->kategori == 'EKSTERNAL')
              {
                ?>
                <td style="padding: 2px;"><?=$row_auditor->eksternal_nama?></td>
                <td style="padding: 2px;" align="center"><?php if ($row_auditor->eksternal_nip == '') { echo '-'; } else { echo $row_auditor->eksternal_nip; } ?></td>
                <td style="padding: 2px;" align="center"><?=$row_auditor->eksternal_jabatan?> (<?=$row_auditor->eksternal_instansi?>)</td>
                <?php
              }
              else
              {
                ?>
                <td style="padding: 2px;"><?=$row_auditor->auditor_name?></td>
                <td style="padding: 2px;" align="center">&nbsp;&nbsp;<?=$row_auditor->auditor_nip?>&nbsp;&nbsp;</td>
                <td style="padding: 2px;" align="center"><?=$row_auditor->jabatan?></td>
                <?php
              }
              ?>
              <td style="padding: 2px;" align="center"><?=$status_konfirmasi?></td>
            </tr>
            <?php
          }
          ?>
        </tbody>
      </table>
		</div>
</body>
</html>
