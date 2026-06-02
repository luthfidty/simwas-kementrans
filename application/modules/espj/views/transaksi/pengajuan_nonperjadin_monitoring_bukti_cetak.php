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
    .img-circle-sm {
  		width: 20px;height: 20px;border-radius: 5px;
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
    <table width="100%" class="fs12" style="margin: 0px 0px 0px 0px;">
      <tr>
        <td width="20%" class="tvalign">Tahun Anggaran</td>
        <td width="1%" class="tvalign">:</td>
        <td class="tvalign"><?=$header->tahun_anggaran?></td>
      </tr>
      <tr>
        <td width="20%" class="tvalign">Jenis SPJ</td>
        <td width="1%" class="tvalign">:</td>
        <td class="tvalign">
          <?php if ($header->kategori == 1) { echo "Non Perjadin"; } else { echo "Paket Meeting"; } ?>
        </td>
      </tr>
      <tr>
        <td width="20%" class="tvalign">Kode Pengajuan</td>
        <td width="1%" class="tvalign">:</td>
        <td class="tvalign"><?=$header->kode_pengajuan?></td>
      </tr>
      <tr>
        <td width="20%" class="tvalign">Uraian</td>
        <td width="1%" class="tvalign">:</td>
        <td class="tvalign"><?=$header->uraian?></td>
      </tr>
		</table>
    <br>
    <?php
    if ($detail)
    {
      ?>
      <table class="table table-sm table-bordered mb-0 fs12" style="border: 1px solid #000;">
        <thead>
          <tr style="background: #131d6a;color: white;" class="fw600">
            <td align="center" colspan="4"><b>DAFTAR RINCIAN BUKTI FISIK</b></td>
          </tr>
          <tr style="background: #eaeaea;" class="fw600">
            <td align="center" colspan="2"><b>RINCIAN DOKUMEN</b></td>
            <td align="center"><b>CHECKLIST</b></td>
            <td align="center" width="30%"><b>PENERIMA</b></td>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          foreach ($detail as $row)
          {
            ?>
            <tr>
              <td align="center" width="1%"><?=$no++?>.</td>
              <td>
                <span class="fs12">
                  <?php
                  if (trim($row->keterangan) != '')
                  {
                    echo '<span class="fcgrey">'.$row->keterangan.' : </span>';
                  }
                  ?>
                  <span><?=$row->file_pendukung?></span>
                </span>
              </td>
              <td width="1%" class="tvalign" align="center">
                <?php
                if ($row->penerima_by == 0)
                {
                  echo '<span style="color:red;font-weight:800;">X</span>';
                }
                else
                {
                  echo '<span style="color:green;font-weight:800;">OK</span>';
                }
                ?>
              </td>
              <td align="center">
                <?php
                if ($row->penerima_by == 0)
                {
                  echo '.....';
                }
                else
                {
                  echo '<b class="fw800">'.$row->penerima_nama.'</b> - '.tanggal($row->penerima_on).' : '.date("H:i A", strtotime($row->penerima_on));
                }
                ?>
              </td>
            </tr>
            <?php
          }
          ?>
        </tbody>
      </table>
      <?php
    }
    ?>
    <?php
    if ($detail)
    {
      ?>
      <table class="table">
        <tr>
          <td width="70%">
          </td>
          <td width="20%" align="center">
            <?php
            echo "<b class='fs12'>PIC Bukti Fisik</b>";
            if ($header->pic_bukti_id != 0)
            {
              if ($header->pic_bukti_ttd == 0)
              {
                echo '<h3 class="fw800 text-center mt-4" style="color:grey;border:1px dashed #ccc;height:50px;"><i><br>MARK PIC</i></h3>';
              }
              else
              {
                ?>
                <br>
                <img src="<?=$header->ttd_img?>" style="width: 100%;">
                <br>
                <?php
              }
              echo "<b class='fs12'>".$header->pic_bukti_nama."</b>";
            }
            else
            {
              echo '<h3 class="fw800 text-center mt-4" style="color:grey;border:1px dashed #ccc;height:50px;"><i><br>MARK PIC</i></h3>';
            }
            ?>
          </td>
          <td width="10%" align="center">
          </td>
        </tr>
      </table>
      <?php
    }
    ?>
	</div>
</body>
</html>
