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
        <td width="20%" class="tvalign">Nomor Surat Tugas</td>
        <td width="1%" class="tvalign">:</td>
        <td class="tvalign"><?=$detail->nomor_st?></td>
      </tr>
      <tr>
        <td width="20%" class="tvalign">Uraian SPJ</td>
        <td width="1%" class="tvalign">:</td>
        <td class="tvalign"><?=$header->uraian?></td>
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
							if ($detail->jenis_perjadin == 1)
							{
								echo $row_lokasi->negara_nama;
								echo "<br>";
							}
							else
							{
								echo $row_lokasi->provinsi_nama.', '.$row_lokasi->kota_nama;
								echo "<br>";
							}
            }
          }
          ?>
        </td>
      </tr>
      <?php
      if (COUNT($detail_pelaksana) == 1)
      {
        ?>
        <tr>
          <td width="20%" class="tvalign">Nama Pelaksana</td>
          <td width="1%" class="tvalign">:</td>
          <td class="tvalign"><?=$detail_pelaksana[0]->nama?></td>
        </tr>
        <?php
      }
      ?>
		</table>
    <br>
    <?php
    if ($detail_pelaksana)
    {
      ?>
      <table class="table table-sm table-bordered mb-0 fs12" style="border: 1px solid #000;">
        <thead>
          <tr style="background: #131d6a;color: white;" class="fw600">
            <td align="center" colspan="4"><b>DAFTAR RINCIAN BUKTI FISIK</b></td>
          </tr>
        </thead>
        <tbody>
          <?php
          $no_pelaksana = 1;
          $bukti_success = 0;
          $bukti_danger  = 0;
          foreach ($detail_pelaksana as $row_pelaksana)
          {
            $no = a;
            $daftar_visum        = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 'VISUM', $indikator_bukti);
            $daftar_transportasi = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 1, $indikator_bukti);
            $daftar_harian       = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 2, $indikator_bukti);
            $daftar_penginapan   = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 3, $indikator_bukti);
            $daftar_representasi = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 4, $indikator_bukti);
            $daftar_uangmuka     = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 5, $indikator_bukti);
            ?>
            <?php
            if (COUNT($detail_pelaksana) > 1)
            {
              ?>
              <tr class="fw600" style="background: #3f51b5;color: white;">
                <td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
                <td colspan="3" class="tvalign"><?=$row_pelaksana->nama?></td>
              </tr>
              <?php
            }
            ?>
            <tr style="background: #eaeaea;" class="fw600">
              <td align="center" colspan="2"><b>RINCIAN DOKUMEN</b></td>
              <td align="center"><b>CHECKLIST</b></td>
              <td align="center" width="30%"><b>PENERIMA</b></td>
            </tr>
            <!-- VISUM -->
            <?php
            if ($daftar_visum)
            {
              ?>
              <tr class="fw600">
                <td colspan="4">VISUM</td>
              </tr>
              <?php
              foreach ($daftar_visum as $row)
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
                      else
                      {
                        echo '<span class="fcgrey">Bukti Visum : </span>';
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
            }
            ?>
            <!-- TRANSPORTASI -->
            <?php
            $id_transportasi = '';
            if ($daftar_transportasi)
            {
              ?>
              <tr class="fw600">
                <td colspan="4">BIAYA TRANSPORTASI</td>
              </tr>
              <?php
              foreach ($daftar_transportasi as $row)
              {
                if ($id_transportasi != $row->kode)
                {
                  ?>
                  <tr>
                    <td colspan="4"><?=$row->komponen_spj?></td>
                  </tr>
                  <?php
                }
                ?>
                <tr>
                  <td align="center" width="1%"><?=$no++?>.</td>
                  <td>
                    <span class="fs12">
                      <?php
                      if (trim($row->keterangan_komponen) != '')
                      {
                        echo '<span class="fcgrey">'.$row->keterangan_komponen.' : </span>';
                      }
                      else
                      {
                        echo '<span class="fcgrey">Biaya Transport : </span>';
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
                $id_transportasi = $row->kode;
              }
            }
            ?>
            <!-- UANG HARIAN -->
            <?php
            if ($daftar_harian)
            {
              ?>
              <tr class="fw600">
                <td colspan="4">UANG HARIAN</td>
              </tr>
              <?php
              foreach ($daftar_harian as $row)
              {
                ?>
                <tr>
                  <td align="center" width="1%"><?=$no++?>.</td>
                  <td>
                    <span class="fs12">
                      <?php
                      if (trim($row->keterangan_komponen) != '')
                      {
                        echo '<span class="fcgrey">'.$row->keterangan_komponen.' : </span>';
                      }
                      else
                      {
                        echo '<span class="fcgrey">Uang Harian '.($row->jumlah_hari * 1).' Hari : </span>';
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
            }
            ?>
            <!-- PENGINAPAN -->
            <?php
            if ($daftar_penginapan)
            {
              ?>
              <tr class="fw600">
                <td colspan="4">BIAYA PENGINAPAN</td>
              </tr>
              <?php
              foreach ($daftar_penginapan as $row)
              {
                ?>
                <tr>
                  <td align="center" width="1%"><?=$no++?>.</td>
                  <td>
                    <span class="fs12">
                      <?php
                      if (trim($row->keterangan_komponen) != '')
                      {
                        echo '<span class="fcgrey">'.$row->keterangan_komponen.' : </span>';
                      }
                      else
                      {
                        echo '<span class="fcgrey">Penginapan '.($row->jumlah_hari * 1).' Malam : </span>';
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
            }
            ?>
            <!-- REPRESENTASI -->
            <?php
            if ($daftar_representasi)
            {
              ?>
              <tr class="fw600">
                <td colspan="4">UANG REPRESENTASI</td>
              </tr>
              <?php
              foreach ($daftar_representasi as $row)
              {
                ?>
                <tr>
                  <td align="center" width="1%"><?=$no++?>.</td>
                  <td>
                    <span class="fs12">
                      <?php
                      if (trim($row->keterangan_komponen) != '')
                      {
                        echo '<span class="fcgrey">'.$row->keterangan_komponen.' : </span>';
                      }
                      else
                      {
                        echo '<span class="fcgrey">Uang Representasi '.($row->jumlah_hari * 1).' Hari : </span>';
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
            }
            ?>
            <!-- UANG MUKA -->
            <?php
            $komponen_panjer = '';
            if ($daftar_uangmuka)
            {
              ?>
              <tr class="fw600">
                <td colspan="4">UANG MUKA (PANJER)</td>
              </tr>
              <?php
              foreach ($daftar_uangmuka as $row)
              {
                if ($komponen_panjer != $row->komponen_spj)
                {
                  ?>
                  <tr>
                    <td colspan="4"><?=$row->komponen_spj?></td>
                  </tr>
                  <?php
                }
                ?>
                <tr>
                  <td align="center" width="1%"><?=$no++?>.</td>
                  <td>
                    <span class="fs12">
                      <?php
                      if (trim($row->keterangan_komponen) != '')
                      {
                        echo '<span class="fcgrey">'.$row->keterangan_komponen.' : </span>';
                      }
                      else
                      {
                        echo '<span class="fcgrey">'.$row->komponen_spj.' : </span>';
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
                $komponen_panjer = $row->komponen_spj;
              }
            }
          }
          ?>
        </tbody>
      </table>
      <?php
    }
    ?>
    <?php
    if ($detail_pelaksana)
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
