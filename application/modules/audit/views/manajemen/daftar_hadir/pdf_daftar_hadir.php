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
					<strong>
						<?php 
                        if ($detail && isset($detail->kategori) && $detail->kategori == 3) {
                            echo 'Daftar Hadir Lembur';
                        } else {
                            echo 'Daftar Hadir';
                        }
                        ?>
					</strong>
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
				<td><?=tanggal8($waktu->tanggal)?></td>
            </tr>

            <?php if (!isset($hide_jam) || !$hide_jam): ?>
			<tr>
				<td>Jam</td>
				<td align="center"> : </td>
				<td><?=date('H:i', strtotime($waktu->jam_awal)).' s.d. '.date('H:i', strtotime($waktu->jam_akhir))?></td>
			</tr>
            <?php endif; ?>

			<tr>
				<td>Tempat</td>
				<td align="center"> : </td>
				<td><?php if ($detail) { echo $detail->lokasi_detail; } else { echo '-'; } ?></td>
			</tr>
			<tr>
				<td colspan="3">&nbsp;</td>
			</tr>
		</table>
		<table class="table table-bordered fs14" align="center" style="width:90%;">
            <tr style="font-weight:900;" class="ffSystemUi">
                <td width="3%" align="center" class="align-middle">NO</td>
                <td align="center" class="align-middle">NAMA</td>
                <td width="15%" align="center" class="align-middle">JABATAN</td>
                <td width="15%" align="center" class="align-middle">SATUAN KERJA</td>
				<?php if ($detail && isset($detail->kategori) && ($detail->kategori == 2 || $detail->kategori == 3)) { ?>
                <td width="10%" align="center" class="align-middle">JAM TIBA</td>
                <td width="10%" align="center" class="align-middle">JAM PULANG</td>
				<?php if ($detail->kategori == 3) { 
                    $kategori_nama = '';
                    if ($detail->kategori == 1) { $kategori_nama = 'Penugasan'; }
                    else if ($detail->kategori == 2) { $kategori_nama = 'Pengawasan'; }
                    else if ($detail->kategori == 3) { $kategori_nama = 'Lembur'; }
                    else if ($detail->kategori == 4) { $kategori_nama = 'RDK'; }
                ?>
                <td width="10%" align="center" class="align-middle">DURASI <?=strtoupper($kategori_nama)?></td>
				<?php } ?>
				<?php } ?>
                <td width="15%" align="center" class="align-middle">TANDA TANGAN</td>
            </tr>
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
					<?php if ($detail && isset($detail->kategori) && ($detail->kategori == 2 || $detail->kategori == 3)) { ?>
                        <td align="center"><?php if (isset($row->jam_masuk) && $row->jam_masuk != '' && date('H:i', strtotime($row->jam_masuk)) != '00:00') { echo date('H:i', strtotime($row->jam_masuk)); } else { echo '-'; } ?></td>
                        <td align="center"><?php if (isset($row->jam_keluar) && $row->jam_keluar != '' && date('H:i', strtotime($row->jam_keluar)) != '00:00') { echo date('H:i', strtotime($row->jam_keluar)); } else { echo '-'; } ?></td>
						<?php if ($detail->kategori == 3) { ?>
                        <td align="center">
                            <?php
                            if (isset($row->jam_masuk) && isset($row->jam_keluar) && $row->jam_masuk != '' && $row->jam_keluar != '' && date('H:i', strtotime($row->jam_masuk)) != '00:00' && date('H:i', strtotime($row->jam_keluar)) != '00:00') {
                                $jam_masuk = trim($row->jam_masuk);
                                $jam_keluar = trim($row->jam_keluar);
                                $time_masuk = strtotime($jam_masuk);
                                $time_keluar = strtotime($jam_keluar);
                                $total_detik = abs($time_keluar - $time_masuk);
                                
                                $jam = intdiv($total_detik, 3600);
                                $sisa_detik = $total_detik % 3600;
                                $menit = intdiv($sisa_detik, 60);
                                $detik = $sisa_detik % 60;
                                echo sprintf('%02d:%02d:%02d', $jam, $menit, $detik);
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
						<?php } ?>
					<?php } ?>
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
                        <?php if ($detail && isset($detail->kategori) && ($detail->kategori == 2 || $detail->kategori == 3)) { ?>
                        <td></td>
                        <td></td>
                        <?php if ($detail->kategori == 3) { ?>
                        <td></td>
                        <?php } ?>
                        <?php } ?>
                        <td></td>
                    </tr>
                    <?php
                }
            }
            ?>
        </table>
		<?php if ($detail && isset($detail->kategori) && ($detail->kategori == 2 )) { ?>
        <table width="100%" style="margin-top: 30px;" cellpadding="0" cellspacing="0">
            <tr>
                <td width="50%">
                </td>
                <td width="50%" valign="top">
                    <table width="100%" border="0">
                        <tr>
                            <td align="center" style="padding-top: 20px; padding-bottom: 5px;">
                                <?php 
                                    $kota = !empty($kabkota_nama) ? $kabkota_nama : 'Jakarta';
                                    echo $kota . ', ' . (($waktu) ? date('d F Y', strtotime($waktu->tanggal)) : date('d F Y', strtotime($header->start_date)));
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td align="center">
                                Mengetahui,
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
		<?php } ?>

		<?php if ($detail && isset($detail->kategori) && ($detail->kategori == 2 )) { ?>
        <table width="100%" style="margin-top: 30px;" cellpadding="0" cellspacing="0">
            <tr>
                <td width="50%" valign="top">
                    <table width="100%" border="0">
                        <tr>
                            <td align="center">
                                <strong><?php if ($waktu && isset($waktu->ttd_jabatan) && $waktu->ttd_jabatan != '') { echo $waktu->ttd_jabatan; } ?></strong>
                            </td>
                        </tr>
                        <tr>
                            <td height="80px" align="center">
								<?php
                                    $ttd1_src = '';
                                    if ($waktu) {
                                        $candidate = '';
                                        if (!empty($waktu->ttd_image)) {
                                            $candidate = $waktu->ttd_image;
                                        } elseif (!empty($waktu->ttd_img)) {
                                            $candidate = $waktu->ttd_img;
                                        }

                                        if (!empty($candidate)) {
                                            if (strpos($candidate, 'data:') === 0 || preg_match('/^https?:\/\//i', $candidate)) {
                                                $ttd1_src = $candidate;
                                            } else {
                                                $candidate_path = FCPATH . ltrim($candidate, '/');
                                                if (file_exists($candidate_path)) {
                                                    $ttd1_src = base_url() . ltrim($candidate, '/');
                                                }
                                            }
                                        }
                                    }

                                    if (!empty($ttd1_src)) {
                                        ?>
                                        <img src="<?=$ttd1_src?>" style="width: 100px; height: auto;">
                                        <?php
                                    } else if ($waktu) {
                                        ?>
										<div></div>
                                        <?php
                                    }
                                    ?>
                            </td>
                        </tr>
                        <tr>
                            <td align="center">
                                <strong><?php if ($waktu && isset($waktu->ttd_nama) && $waktu->ttd_nama != '') { echo $waktu->ttd_nama; } ?></strong>
                            </td>
                        </tr>
                    </table>
                   </td>
                <td width="50%" valign="top">
                    <table width="100%" border="0">
                        <tr>
                            <td align="center">
                                <strong><?php if ($waktu && isset($waktu->ttd2_jabatan) && $waktu->ttd2_jabatan != '') { echo $waktu->ttd2_jabatan; } ?></strong>
                            </td>
                        </tr>
                        <tr>
                            <td height="80px" align="center">
								<?php
                                $ttd2_src = '';
                                if ($waktu) {
                                    $candidate2 = '';
                                    if (!empty($waktu->ttd2_image)) {
                                        $candidate2 = $waktu->ttd2_image;
                                    } elseif (!empty($waktu->ttd2_img)) {
                                        $candidate2 = $waktu->ttd2_img;
                                    }

                                    if (!empty($candidate2)) {
                                        if (strpos($candidate2, 'data:') === 0 || preg_match('/^https?:\/\//i', $candidate2)) {
                                            $ttd2_src = $candidate2;
                                        } else {
                                            $candidate2_path = FCPATH . ltrim($candidate2, '/');
                                            if (file_exists($candidate2_path)) {
                                                $ttd2_src = base_url() . ltrim($candidate2, '/');
                                            }
                                        }
                                    }
                                }
								if (!empty($ttd2_src)) {
                                        ?>
                                        <img src="<?=$ttd2_src?>" style="width: 100px; height: auto;">
                                        <?php
                                    } else if ($waktu) {
                                        ?>
										<div></div>
                                        <?php
                                    }
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td align="center">
                                <strong><?php if ($waktu && isset($waktu->ttd2_nama) && $waktu->ttd2_nama != '') { echo $waktu->ttd2_nama; } ?></strong>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
		<?php } ?>
	</div>
</body>
</html>
