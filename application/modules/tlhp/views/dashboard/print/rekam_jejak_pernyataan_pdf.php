<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekam Jejak Pegawai</title>
    <style type="text/css">
        @page { margin: 20px; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11pt; color: #111; }
        .header-label {
            position: absolute;
            left: 0;
            top: 0;
            background: #eee;
            color: #222;
            font-size: 13px;
            font-style: italic;
            padding: 2px 16px 2px 8px;
            border-radius: 0 0 6px 0;
        }
        .judul {
            text-align: center;
            font-weight: bold;
            margin-top: 120px;
            margin-bottom: 40px;
            font-size: 12pt;
        }
        .content {
            margin: 0 80px 0 80px;
        }
        .pegawai-table {
            font-size: 11pt;
            margin-bottom: 18px;
        }
        .pegawai-table td {
            padding: 2px 8px 2px 0;
            font-size: 11pt;
        }
        .status-bold {
            font-weight: bold;
            font-size: 12pt;
        }
        .footer {
            position: fixed;
            left: 0;
            bottom: 0px;
            font-size: 9pt;
            color: #222;
            text-align: left;
            width: 200%;
        }
        .ttd {
            width: 250px;
            float: right;
            margin-top: 60px;
            text-align: left;
        }
        .ttd .jabatan {
            margin-bottom: 60px;
        }
        p {
            font-size: 11pt;
        }
    </style>
</head>
<body>
    <div class="header-label">Dokumen Rahasia</div>
    <div class="judul">REKAM JEJAK PEGAWAI</div>
    <div class="content">
        <p>
            Yang bertanda tangan di bawah ini menyatakan bahwa berdasarkan hasil penelusuran rekam jejak pegawai pada sistem informasi manajemen pengawasan, diperoleh data sebagai berikut:
        </p>
        <table class="pegawai-table">
            <tr>
                <td style="width:120px;">Nama</td>
                <td style="width:10px;">:</td>
                <td>
                    <?php
                    $nama_pegawai = $detail->nama;
                    $len = mb_strlen($nama_pegawai, 'UTF-8');
                    if ($len > 2) {
                        $first = mb_substr($nama_pegawai, 0, 1, 'UTF-8');
                        $last = mb_substr($nama_pegawai, -1, 1, 'UTF-8');
                        $masked = $first . str_repeat('*', $len - 2) . $last;
                    } else {
                        $masked = $nama_pegawai;
                    }
                    echo $masked;
                    ?>
                </td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>:</td>
                <td><?= isset($detail->nip) ? ucwords(strtolower($detail->nip)) : '' ?></td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td><?= isset($detail->jabatan) ? ucwords(strtolower($detail->jabatan)) : '' ?></td>
            </tr>
            <tr>
                <td>Satuan Kerja</td>
                <td>:</td>
                <td><?= isset($detail->satker) ? ucwords(strtolower($detail->satker)) : '' ?></td>
            </tr>
        </table>
        <p>
            Berdasarkan hasil penelusuran yang mencakup kepatuhan, integritas, dan catatan lainnya, pegawai tersebut dinyatakan:
        </p>
        <p class="status-bold" style="margin-top:18px;margin-bottom:10px;">
            <?= (isset($kewajaran) && $kewajaran) ? 'TIDAK WAJAR' : 'WAJAR' ?>
        </p>
        <p>
            Pernyataan ini dibuat secara objektif berdasarkan data yang tersedia pada saat dokumen ini diterbitkan.<br>
        </p>
        <p>
            Demikian pernyataan ini dibuat dengan sesungguhnya untuk digunakan sebagaimana mestinya.
        </p>
        <div class="ttd">
            <div style="margin-bottom: 10px;">
                Jakarta, <?= date('j F Y') ?>
            </div>
            <div class="jabatan">
                <?= isset($jabatan) ? $jabatan : '' ?>,
            </div>
            <div style="margin-bottom: 40px;"></div>
            <div>
                <?= isset($nama) ? $nama : '' ?><br>
                NIP. <?= isset($nip) ? $nip : '' ?>
            </div>
        </div>
    </div>
    <div class="footer">
        Segala penyalahgunaan dokumen ini di luar konteks pengawasan internal menjadi tanggung jawab pihak yang menggunakan
    </div>
</body>
</html>
