<!DOCTYPE html>
<html>
<head>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta charset="utf-8">
    <title>Pernyataan Persetujuan Data Pribadi</title>
    <style>
        body { font-family: 'calibri'; font-size: 16px; color: #222; line-height: 1.25; }
        .container { max-width: 700px; margin: 0 auto; padding: 0px 24px; }
        h2 { text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 18px; line-height: 1.25; }
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 26px; }
        table.data-table td { padding: 6px 20px; font-size: 16px; vertical-align: top; line-height: 1.25; }
        table.data-table td.label { width: 160px; font-weight: bold; color: #222; }
        table.data-table td.value { color: #333; }
        .kop { text-align: center; font-weight: 800; font-size: 20px; margin-bottom: 8px; line-height: 1.25; }
        .kop2 { text-align: center; font-size: 11px; margin-bottom: 18px; line-height: 1.25; }
        ol { font-size: 16px; padding-left: 40px; line-height: 1.25; }
        li { line-height: 2; }
        p { line-height: 1.25; }
        .ttd-block {
            margin-top: 48px;
            text-align: right;
            position: relative;
            line-height: 1.25;
        }
        .ttd-img {
            display: block;
            margin-left: auto;
            margin-right: 0;
            max-height: 80px;
            margin-bottom: 6px;
        }
        .ttd-label {
            font-size: 16px;
            margin-bottom: 2px;
        }
        .ttd-nama {
            font-size: 16px;
            font-weight: bold;
            margin-top: 18px;
            margin-bottom: 0;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="kop">KEMENTERIAN KOMUNIKASI DAN DIGITAL RI<br>INSPEKTORAT JENDERAL</div>
        <div class="kop2">Jl. Medan Merdeka Barat No. 9, Jakarta 10110 Telp./Fax. (021) 3503735 www.xxx.go.id</div>
        <hr>
        <h2 class="kop" style="margin: 30px 0px;">PERNYATAAN</h2>
        <p style="margin-bottom:10px;">Saya yang bertanda tangan di bawah ini:</p>
        <table class="data-table">
            <tr><td class="label">Nama Lengkap</td><td class="value">: <?=htmlspecialchars($detail->nama)?></td></tr>
            <tr><td class="label">Jabatan</td><td class="value">: <?=htmlspecialchars($detail->jabatan)?></td></tr>
            <tr><td class="label">Satuan Kerja</td><td class="value">: <?=htmlspecialchars($detail->satker_nama)?></td></tr>
            <tr><td class="label">Email</td><td class="value">: <?=htmlspecialchars($detail->email)?></td></tr>
            <tr><td class="label">Nomor Telepon/HP</td><td class="value">: <?=htmlspecialchars($detail->no_telp)?></td></tr>
        </table>
        <p>Dengan ini menyatakan bahwa:</p>
        <ol style="text-align: justify; text-justify: inter-word;">
            <li>Saya memberikan persetujuan kepada Inspektorat Jenderal Kementerian Komunikasi dan Digital (Itjen XXX) untuk memproses data pribadi di atas berdasarkan Undang-Undang Nomor 27 Tahun 2022 tentang Perlindungan Data Pribadi.</li>
            <li>Data tersebut hanya akan digunakan untuk pengingat pengisian Survei Kepuasan Auditee di lingkungan Inspektorat Jenderal Kementrian Komunikasi dan Digital.</li>
            <li>Data akan disimpan hanya selama diperlukan untuk tujuan tersebut atau hingga saya mencabut persetujuan, kecuali diwajibkan oleh hukum lain.</li>
            <li>Saya memahami hak saya untuk mengakses, memperbaiki, atau mencabut persetujuan ini melalui <b>+62 xxx</b> (Whatsapp Itjen XXX) atau email <b>itjen@mail.xxx.go.id</b>.</li>
        </ol>
        <div class="ttd-block">
            Jakarta, <?=tanggal($detail->tanggal)?><br>
            <?=htmlspecialchars($detail->satker_nama)?><br><br>
            <?php if (!empty($detail->ttd)): ?>
                <img src="<?= $detail->ttd ?>" alt="Tanda Tangan" class="ttd-img">
            <?php endif; ?>
            <div class="ttd-nama">
                <?=htmlspecialchars($detail->nama)?></div>
        </div>
    </div>
</body>
</html>