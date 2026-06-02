<!DOCTYPE html>
<html>
<head>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta charset="utf-8">
	<title><?php echo isset($page_title) ? "{$page_title} : " : ''; e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom'); ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>
	<style type="text/css">
		@page { margin: 20px 0px; }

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
  		line-height: 1.5;
  		display: table-row;
  		vertical-align: top;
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
  		padding: 1px;
  		display: table-cell;
  		vertical-align: inherit;
  	}
  	.tvalign {
      vertical-align: top;
      text-align: justify !important;
  	}
  	th {
  		display: table-cell;
  		vertical-align: inherit;
  		font-weight: bold;
  		text-align: -internal-center;
  	}
  	dl, ol, ul {
  		padding: 0px 0px 0px 10px;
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
    .lh5 {
      line-height: 17px;
    }
	</style>
</head>
<body>
  <div class="lha" style="font-size:11pt;padding: 0cm 0cm !important;">
    <table align="center" width="100%">
      <tr>
        <td>
          <table align="center" width="100%">
            <tr>
              <td align="center">
                <img src="<?php echo base_url(); ?>uploads/kop_surat/<?=$detail->kop_surat?>" style="width: 90%;">
              </td>
            </tr>
          </table>
          <table align="center" width="85%">
            <tr>
              <td align="right"><span>Jakarta, <?=tanggal2($detail->tanggal)?></span></td>
            </tr>
          </table>
          <br>
          <table align="center" width="85%">
            <tr class="lh5">
              <td class="tvalign">Nomor</td>
              <td class="tvalign" align="center" width="8%" style="text-align:center !important;">:</td>
              <td class="tvalign"><?=$detail->nomor?></td>
              <td class="tvalign" width="10%">&nbsp;</td>
              <td class="tvalign" width="40%"><b>KEPADA YTH.</b></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">Perihal</td>
              <td class="tvalign" align="center" style="text-align:center !important;">:</td>
              <td class="tvalign">
                KENAIKAN GAJI BERKALA<br>
                An. <?=$detail->nama?>
              </td>
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">
                <b>Sdr. Kepala Kantor Pelayanan</b><br>
                <b>Perbendaharaan Negara Jakarta I</b><br>
                <b>di —</b><br>
                <b>JAKARTA</b>
              </td>
            </tr>
          </table>
          <br>
          <table align="center" width="85%">
            <tr class="lh5">
              <td class="tvalign" width="10%">&nbsp;</td>
              <td class="tvalign" colspan="4">Bersama ini diberitahukan bahwa berhubung dengan telah dipenuhinya masa kerja dan syarat-syarat lainnya kepada :<br><br></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign" width="5%">1.</td>
              <td class="tvalign" width="35%">Nama</td>
              <td class="tvalign" align="center" width="5%">:</td>
              <td class="tvalign"><?=$detail->nama?></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">2.</td>
              <td class="tvalign">NIP</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign"><?=$detail->nip?></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">3.</td>
              <td class="tvalign">Pangkat / Jabatan</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign"><?=$detail->pangkat_golongan?></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">4.</td>
              <td class="tvalign">Kantor / Tempat</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign">Inspektorat Jenderal Kem. Transmigrasi</td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">5.</td>
              <td class="tvalign">Gaji Pokok Lama</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign">Rp <?=rupiah2($detail->gapok_terakhir)?>,-</td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign" colspan="3">Berdasarkan SK terakhir yang ditetapkan :</td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">a. Oleh Pejabat</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign"><?=$detail->jabatan_penetapan_terakhir?></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">b. Tanggal Nomor</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign">
                <?=$detail->tanggal_sk_terakhir?><br>
                <?=$detail->nomor_sk_terakhir?>
              </td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">c. Tanggal Mulai berlaku Gaji tsb.</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign"><?=tanggal2($detail->tmt_terakhir)?></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">d. Masa Kerja Gol pada Gaji tsb.</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign"><?=$detail->masa_kerja_terakhir?></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign" colspan="3">Sehubungan dengan hal tersebut diatas, maka kepada pegawai yang bersangkutan mohon dapat kiranya diberikan Kenaikan Gaji Berkala dan dapat dibayarkan penghasilannya sesuai ketentuan mengenai gaji pokok yang baru PP No.15 Tahun 2019 tanggal 13 Maret 2019, sebagai berikut :</td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">6.</td>
              <td class="tvalign">Gaji Pokok Baru</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign">Rp <?=rupiah2($detail->gapok_baru)?>,-</td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">7.</td>
              <td class="tvalign">Berdasarkan Masa Kerja</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign"><?=$detail->masa_kerja_baru?></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">8.</td>
              <td class="tvalign">Dalam Golongan</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign"><?=$detail->golongan?></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign">9.</td>
              <td class="tvalign">Mulai Tanggal</td>
              <td class="tvalign" align="center">:</td>
              <td class="tvalign"><?=tanggal2($detail->tmt_baru)?></td>
            </tr>
            <tr class="lh5">
              <td class="tvalign">&nbsp;</td>
              <td class="tvalign" colspan="4"><br>Demikian kami sampaikan, atas perhatian dan kerjasama yang baik diucapkan terimakasih.<br><br></td>
            </tr>
          </table>

          <table align="center" width="85%">
            <tr class="lh5">
              <td class="tvalign" width="60%">&nbsp;</td>
              <td class="tvalign" align="center" width="40%" style="text-align:center !important;">
                <b>INSPEKTORAT JENDERAL</b><br>
                <b><?=$detail->jabatan_penetapan?><b>,<br><br><br><br>
                <b><?=$detail->nama_penetapan?></b>
              </td>
            </tr>
          </table>
          <?php
          $list_tembusan = json_decode($detail->tembusan);
          if ($list_tembusan)
          {
            ?>
            <div id="space-tembusan">
              <table align="center" width="85%" id="space-tembusan">
                <tr class="lh5">
                  <td colspan="2"><u>Tembusan</u></td>
                </tr>
                <?php
                $no_tembusan = 1;
                foreach ($list_tembusan as $key => $value)
                {
                  ?>
                  <tr class="lh5">
                    <td width="5%" align="center"><?=$no_tembusan++?>.</td>
                    <td><?=$value?></td>
                  </tr>
                  <?php
                }
                ?>
              </table>
            </div>
            <?php
          }
          ?>
        </td>
      </tr>
    </table>
	</div>
</body>
</html>
