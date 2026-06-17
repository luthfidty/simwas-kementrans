<!DOCTYPE html>
<html>
<head>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta charset="utf-8">
    <title><?php echo isset($page_title) ? "{$page_title} : " : ''; e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom'); ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>
    <style type="text/css">
        @page { 
            margin-top: 70px;    /* Jarak atas untuk Page 2, 3, dst (lebih lega dan aman) */
            margin-bottom: 20px; 
            margin-left: 20px; 
            margin-right: 20px; 
        }
        @page :first { 
            margin-top: 20px;    /* Jarak atas khusus Page 1 dikembalikan seperti semula (mepet atas) */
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
        .fs14 { font-size: 14px; }
        .fs12 { font-size: 12px; }
        .fs10 { font-size: 10px; }
        .fs8 { font-size: 8px; }
        .fw800 { font-weight: 800; }
        .fw600 { font-weight: 600; }
        .fw400 { font-weight: 400; }
        .fw200 { font-weight: 200; }
        .mb-1 { margin-bottom: 1rem; }
        .mb-2 { margin-bottom: 2rem; }
        .ml-1 { margin-left: 1rem; }
        .ml-2 { margin-left: 2rem; }
        .mt-1 { margin-top: 1rem; }
        .mt-2 { margin-top: 2rem; }
        .mr-1 { margin-right: 1rem; }
        .mr-2 { margin-right: 2rem; }
        .fcwhite { color: white; }
        .table-bordered { border: 1px solid #000; }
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
        thead.report-header {
            display: table-header-group;
        }
        .justify { text-align: justify;}
    </style>
</head>
<body>

    <?php
    // LOGIKA PINTAR PENGUBAH TEKS BERDASARKAN ID KATEGORI DATABASE
    $kategori_id = $result[0]->aset_kategori;
    if ($kategori_id == 1) {
        $teks_UPPER = 'ASET TIK';
        $teks_Title = 'Aset TIK';
        $teks_lower = 'aset TIK';
    } elseif ($kategori_id == 2) {
        $teks_UPPER = 'ASET NON-TIK';
        $teks_Title = 'Aset Non-TIK';
        $teks_lower = 'aset non-TIK';
    } else {
        $teks_UPPER = 'BARANG MILIK NEGARA';
        $teks_Title = 'Barang Milik Negara';
        $teks_lower = 'barang milik negara';
    }
    ?>

    <div class="lha" style="margin:25px;line-height: 1.5rem;">
        
        <table align="center" width="100%" style="margin-bottom: 10px;">
            <tr>
                <td align="center">
                    <?php 
                    $path = FCPATH . 'uploads/kop_surat/INSPEKTORAT-JENDERAL-2026.png'; 
                    if (file_exists($path)) {
                        $imgData = base64_encode(file_get_contents($path));
                        $src = 'data:image/png;base64,' . $imgData;
                        echo '<img src="' . $src . '" style="width: 100%; height: auto;">';
                    } else {
                        echo '<div style="color:red; text-align:center; font-weight:bold; border:1px solid red; padding:10px;">';
                        echo 'File gambar INSPEKTORAT-JENDERAL-2026.png tidak ditemukan!<br>';
                        echo 'Harap pastikan file ada di folder: <br><span style="color:black;">' . $path . '</span>';
                        echo '</div>';
                    }
                    ?>
                </td>
            </tr>
        </table>
        
        <table align="center" width="100%" style="font-size: 12pt;">
            <tr>
                <td align="center" style="font-size: 14pt;">
                    <?php
                    if ($result[0]->aset_kategori == 3) {
                        ?>
                        <strong><u>BERITA ACARA SERAH TERIMA KENDARAAN OPERASIONAL</u></strong>
                        <?php
                    }  else  {
                        ?>
                        <strong><u>SURAT PERMOHONAN PEMINJAMAN <?=$teks_UPPER?></u></strong>
                        <?php
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td align="center">Nomor : <?=$result[0]->nomor?></td>
            </tr>
            <tr>
                <td align="center">&nbsp;</td>
            </tr>
        </table>
        
        <table class="justify" align="center" width="100%" style="font-size: 12pt;">
            <tr>
                <td colspan="4">Saya yang bertanda tangan dibawah ini :</td>
            </tr>
            <tr>
                <td width="5%">&nbsp;</td>
                <td width="20%">Nama</td>
                <td width="2%" align="center"> : </td>
                <td><?=$result[0]->pegawai_nama?></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>NIP/NIK</td>
                <td align="center"> : </td>
                <td><?=$result[0]->pegawai_nip?></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>Jabatan</td>
                <td align="center"> : </td>
                <td><?=$result[0]->pegawai_jabatan?></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>Unit Kerja</td>
                <td align="center"> : </td>
                <td><?= !empty($result[0]->manual_unit_kerja) ? $result[0]->manual_unit_kerja : 'Inspektorat Jenderal Kementerian Transmigrasi' ?></td>
            </tr>
            <tr>
                <td colspan="4">&nbsp;</td>
            </tr>
            <tr>
                <?php
                if ($result[0]->aset_kategori == 3) {
                    ?>
                    <td colspan="4">Menyatakan bahwa benar telah memakai Kendaraan Sewa berdasarkan SPK Nomor <?=$aset_header->no_spk?> Tanggal <?=tanggal2($aset_header->tanggal_spk)?> untuk keperluan <?php if (trim($result[0]->nomor_st) != '') { echo 'Penunjang tugas'; } else { echo $result[0]->keterangan; } ?><?php if (trim($result[0]->nomor_st) != '') { echo ' sesuai dengan Surat Tugas '.$result[0]->nomor_st.' tanggal '.tanggal2($result[0]->tanggal_st); } ?> berupa:</td>
                    <?php
                } else {
                    ?>
                    <td colspan="4">Menyatakan bahwa benar telah <strong>MEMINJAM <?=$teks_UPPER?></strong> untuk keperluan dinas berupa :</td>
                    <?php
                }
                ?>
            </tr>
        </table>
        
        <table class="table" border="1" align="center" style="font-size: 11pt; width: 100% !important; margin-top: 8px;">
            <tr>
                <td align="center" width="5%" style="vertical-align: middle;">No</td>
                <td align="center" style="vertical-align: middle;">Nama Barang</td>
                <?php 
                if ($result[0]->aset_kategori == 3) {
                    ?>
                    <td align="center" style="vertical-align: middle;">Merk/Type</td>
                    <td align="center" style="vertical-align: middle;">Tahun</td>
                    <td align="center" style="vertical-align: middle;">Nomor Rangka</td>
                    <td align="center" style="vertical-align: middle;">Nomor Mesin</td>
                    <td align="center" style="vertical-align: middle;">Nomor Polisi</td>
                    <?php
                } else {
                    ?>
                    <td align="center" style="vertical-align: middle;">Merk</td>
                    <td align="center" style="vertical-align: middle;">Type</td>
                    <td align="center" style="vertical-align: middle;">Tahun<br>Perolehan</td>
                    <td align="center" style="vertical-align: middle;">Jumlah</td>
                    <?php
                }
                ?>
            </tr>
            <?php
            $no = 1;
            foreach ($result as $row) 
            {
                $aset_result = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
                
                $jenis_type = '-';
                if ($row->aset_kategori == 1) {
                    $jenis_type = 'TIK';
                } elseif ($row->aset_kategori == 2) {
                    $jenis_type = 'NON-TIK';
                } elseif ($row->aset_kategori == 3) {
                    $jenis_type = 'Kendaraan';
                }

                ?>
                <tr>
                    <td align="center" style="vertical-align: middle; height: 35px;"><?=$no++?></td>
                    <td align="center" style="vertical-align: middle;"><?=$aset_result->nama_barang?></td>
                    <?php 
                    if ($result[0]->aset_kategori == 3) {
                        ?>
                        <td align="center" style="vertical-align: middle;"><?=$aset_result->merk?> <?=$aset_result->type?></td>
                        <td align="center" style="vertical-align: middle;"><?=$aset_result->tahun?></td>
                        <td align="center" style="vertical-align: middle;"><?=$aset_result->no_rangka?></td>
                        <td align="center" style="vertical-align: middle;"><?=$aset_result->no_mesin?></td>
                        <td align="center" style="vertical-align: middle;"><?=$aset_result->no_polisi?></td>
                        <?php
                    } else {
                        ?>
                        <td align="center" style="vertical-align: middle;"><?=$aset_result->merk?></td>
                        <td align="center" style="vertical-align: middle;"><?=$jenis_type?></td>
                        <td align="center" style="vertical-align: middle;"><?=date('Y', strtotime($aset_result->tanggal_perolehan))?></td>
                        <td align="center" style="vertical-align: middle;">1 Unit</td>
                        <?php
                    }
                    ?>
                </tr>
                <?php
            }
            ?>
        </table>
        
        <!-- TEKS PARAGRAPH UTAMA: Dibiarkan mengalir normal agar nyangkut di Halaman 1 -->
        <table class="justify" align="center" width="100%" style="font-size: 12pt; margin-top: 10px; border: none;">
            <tr>
                <td style="border: none; text-align: justify;">
                    <?php 
                    if ($result[0]->aset_kategori == 3) {
                        echo 'Atas pemakaian kendaraan tersebut saya berjanji untuk memakai dan memelihara dengan baik selama saya pinjam serta sanggup untuk mengembalikan kepada dinas dalam keadaan baik kapan pun diperlukan dan tanpa syarat apa pun.';
                    } else {
                        echo 'Atas peminjaman '.$teks_lower.' tersebut saya berjanji untuk memakai dan memelihara dengan baik selama saya pinjam serta sanggup untuk mengembalikan kepada dinas dalam keadaan baik dan tanpa syarat apapun.'; 
                    }
                    ?>
                </td>
            </tr>
            <tr><td style="border: none;">&nbsp;</td></tr>
            <tr>
                <td style="border: none; text-align: justify;">
                    <?php 
                    if ($result[0]->aset_kategori == 3) {
                        echo 'Apabila terjadi kehilangan, kerusakan, dan Penertiban Lalu Lintas pada Barang Inventaris tersebut, sehingga menimbulkan kerugian Negara, saya bertanggung jawab mutlak, dan tunduk pada peraturan yang berlaku, seperti yang telah diatur dalam Undang-Undang RI Nomor 1 Tahun  2004 dan Undang-Undang RI Nomor 22 Tahun  2009.';
                    } else {
                        echo 'Apabila terjadi kehilangan atau kerusakan '.$teks_Title.' tersebut, sehingga menimbulkan kerugian Negara, saya bertanggung jawab mutlak, dan tunduk pada peraturan yang berlaku, seperti yang telah diatur dalam Undang-Undang RI Nomor 1 Tahun 2004 tanggal 14 Januari 2004.'; 
                    }
                    ?>
                </td>
            </tr>
        </table>
        
        <?php if ($result[0]->aset_kategori == 3) { ?>
            <!-- TTD PEMINJAMAN KENDARAAN (Kalimat penutup digabung ke dalam) -->
            <table align="center" width="100%" style="font-size: 11pt; margin-top: 15px; border: none; page-break-inside: avoid;">
                <tr>
                    <td colspan="2" style="border: none; text-align: justify; font-size: 12pt;">
                        Surat Pemakaian Barang Inventaris dimaksud berlaku sampai <b><?=tanggal2($result[0]->tanggal_pengembalian)?></b> sejak ditandatangani.<br><br>
                    </td>
                </tr>
                <tr>
                    <td width="50%" align="center" style="border: none;">&nbsp;</td>
                    <td width="50%" align="center" style="border: none;">Jakarta, <?=tanggal($result[0]->tanggal_peminjaman)?></td>
                </tr>
                <tr>
                    <td align="center" style="border: none;">Penanggungjawab,</td>
                    <td align="center" style="border: none;">Menyetujui,</td>
                </tr>
                <tr>
                    <td align="center" style="border: none;"><?=$result[0]->pegawai_jabatan?></td>
                    <td align="center" style="border: none;"><?= !empty($result[0]->jabatan_menyetujui) ? $result[0]->jabatan_menyetujui : '-' ?></td>
                </tr>
                <tr>
                    <td align="center" style="height: 90px; vertical-align: middle; border: none;">
                        <!-- <?php if (in_array($result[0]->pengajuan_status, [1, 2, 4, 5, 7]) && !empty($result[0]->signature_pemakai)) { ?>
                            <img src="<?=$result[0]->signature_pemakai?>" style="width: 40%; max-height: 70px; object-fit: contain;">
                        <?php } ?> -->
                    </td>
                    <td align="center" style="vertical-align: middle; border: none;">
                        <!-- <?php if ($result[0]->pengajuan_status == 7 && !empty($result[0]->signature_menyetujui)) { ?>
                            <img src="<?=$result[0]->signature_menyetujui?>" style="width: 40%; max-height: 70px; object-fit: contain;">
                        <?php } ?> -->
                    </td>
                </tr>
                <tr>
                    <td align="center" style="border: none;"><u><?=$result[0]->pegawai_nama?></u></td>
                    <td align="center" style="border: none;"><u><?= !empty($result[0]->nama_menyetujui) ? $result[0]->nama_menyetujui : '-' ?></u></td>
                </tr>
                <tr>
                    <td align="center" style="border: none;">NIP. <?=$result[0]->pegawai_nip?></td>
                    <td align="center" style="border: none;">NIP. <?= !empty($result[0]->nip_menyetujui) ? $result[0]->nip_menyetujui : '-' ?></td>
                </tr>
                
                <tr><td colspan="2" style="border: none;">&nbsp;</td></tr>
                
                <tr>
                    <td colspan="2" align="center" style="border: none;">Mengetahui,</td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="border: none;"><?= !empty($result[0]->jabatan_mengetahui) ? $result[0]->jabatan_mengetahui : '-' ?></td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="height: 90px; vertical-align: middle; border: none;">
                        <!-- <?php if ($result[0]->pengajuan_status == 7 && !empty($result[0]->signature_mengetahui)) { ?>
                            <img src="<?=$result[0]->signature_mengetahui?>" style="width: 20%; max-height: 70px; object-fit: contain;">
                        <?php } ?> -->
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="border: none;"><u><?= !empty($result[0]->nama_mengetahui) ? $result[0]->nama_mengetahui : '-' ?></u></td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="border: none;">NIP. <?= !empty($result[0]->nip_mengetahui) ? $result[0]->nip_mengetahui : '-' ?></td>
                </tr>
            </table>

        <?php } else { ?>
            <?php 
            $awal = new DateTime($result[0]->tanggal_peminjaman);
            $akhir = new DateTime($result[0]->tanggal_pengembalian);
            $interval = $awal->diff($akhir);
            $hari = $interval->days + 1;
            ?>
            <!-- TTD PEMINJAMAN TIK/NON-TIK (Kalimat penutup digabung ke dalam) -->
            <table align="center" width="100%" style="font-size: 11pt; margin-top: 15px; border: none; page-break-inside: avoid;">
                <tr>
                    <td colspan="2" style="border: none; text-align: justify; font-size: 12pt;">
                        Surat Peminjaman <?=$teks_Title?> tersebut berlaku selama <b><?=$hari?> Hari</b>, <b><?=tanggal2($result[0]->tanggal_peminjaman)?> – <?=tanggal2($result[0]->tanggal_pengembalian)?></b> sejak ditanda tangani dan akan diperbaharui kembali apabila masih diperlukan.<br><br>
                    </td>
                </tr>
                <tr>
                    <td width="50%" align="center" style="border: none;">&nbsp;</td>
                    <td width="50%" align="center" style="border: none;">Jakarta, <?=tanggal($result[0]->tanggal_peminjaman)?></td>
                </tr>
                <tr>
                    <td align="center" style="border: none;">Menyetujui,</td>
                    <td align="center" style="border: none;">Peminjam/Pemakai,</td>
                </tr>
                <tr>
                    <td align="center" style="border: none;"><?= !empty($result[0]->jabatan_menyetujui) ? $result[0]->jabatan_menyetujui : '-' ?></td>
                    <td align="center" style="border: none;"><?=$result[0]->pegawai_jabatan?></td>
                </tr>
                <tr>
                    <td align="center" style="height: 90px; vertical-align: middle; border: none;">
                        <!-- <?php if ($result[0]->pengajuan_status == 7 && !empty($result[0]->signature_menyetujui)) { ?>
                            <img src="<?=$result[0]->signature_menyetujui?>" style="width: 40%; max-height: 70px; object-fit: contain;">
                        <?php } ?> -->
                    </td>
                    <td align="center" style="vertical-align: middle; border: none;">
                        <!-- <?php if (in_array($result[0]->pengajuan_status, [1, 2, 4, 5, 7]) && !empty($result[0]->signature_pemakai)) { ?>
                            <img src="<?=$result[0]->signature_pemakai?>" style="width: 40%; max-height: 70px; object-fit: contain;">
                        <?php } ?> -->
                    </td>
                </tr>
                <tr>
                    <td align="center" style="border: none;"><u><?= !empty($result[0]->nama_menyetujui) ? $result[0]->nama_menyetujui : '-' ?></u></td>
                    <td align="center" style="border: none;"><u><?=$result[0]->pegawai_nama?></u></td>
                </tr>
                <tr>
                    <td align="center" style="border: none;">NIP. <?= !empty($result[0]->nip_menyetujui) ? $result[0]->nip_menyetujui : '-'?></td>
                    <td align="center" style="border: none;">NIP/NIK. <?=$result[0]->pegawai_nip?></td>
                </tr>
                
                <tr><td colspan="2" style="border: none;">&nbsp;</td></tr>
                
                <tr>
                    <td colspan="2" align="center" style="border: none;">Mengetahui,</td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="border: none;"><?= !empty($result[0]->jabatan_mengetahui) ? $result[0]->jabatan_mengetahui : '-' ?></td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="height: 90px; vertical-align: middle; border: none;">
                        <!-- <?php if ($result[0]->pengajuan_status == 7 && !empty($result[0]->signature_mengetahui)) { ?>
                            <img src="<?=$result[0]->signature_mengetahui?>" style="width: 20%; max-height: 70px; object-fit: contain;">
                        <?php } ?> -->
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="border: none;"><u><?= !empty($result[0]->nama_mengetahui) ? $result[0]->nama_mengetahui : '-' ?></u></td>
                </tr>
                <tr>
                    <td colspan="2" align="center" style="border: none;">NIP. <?= !empty($result[0]->nip_mengetahui) ? $result[0]->nip_mengetahui : '-' ?></td>
                </tr>
            </table>
        <?php } ?>
    </div>
</body>
</html>