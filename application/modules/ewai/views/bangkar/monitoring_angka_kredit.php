<style>
    .forecast-table {
    background: #fff;
    border-radius: 1.5rem;
    border: 4px solid #e6e6e6;
    padding: 1.5rem 1rem 1rem 1rem;
    margin-top: 1rem;
    }
    .forecast-skenario-header {
    background: #4f67b6;
    color: #fff;
    border-radius: 0.8rem 0.8rem 0 0;
    font-weight: 600;
    font-size: 1.1rem;
    padding: 0.5rem 0;
    text-align: center;
    margin: 0 0.2rem;
    }
    .forecast-skenario-date {
    color: #181c51;
    font-size: 1.15rem;
    background: none;
    padding: 1rem 0 0.5rem 0;
    font-weight: 500;
    margin: 0 1rem;
    }
</style>
<?php
if ($angka_kredit->nilai_angka_kredit > 0) {
    $nilai_angka_kredit = $angka_kredit->nilai_angka_kredit * 1;
} else {
    $nilai_angka_kredit = 0;
}

if ($angka_kredit->target_kp > 0) {
    $target_kp = $angka_kredit->target_kp * 1;
} else {
    $target_kp = 0;
}

if ($angka_kredit->target_kj > 0) {
    $target_kj = $angka_kredit->target_kj * 1;
} else {
    $target_kj = 0;
}

// Tambahkan perhitungan selisih angka kredit
$selisih_kj = $target_kj - $nilai_angka_kredit;
if ($selisih_kj < 0) $selisih_kj = 0;

$selisih_kp = $target_kp - $nilai_angka_kredit;
if ($selisih_kp < 0) $selisih_kp = 0;

// Fungsi konversi kode bulan ke nama bulan Indonesia
function bulanIndo($kode) {
    $map = [
        'B01' => 'Januari',
        'B02' => 'Februari',
        'B03' => 'Maret',
        'B04' => 'April',
        'B05' => 'Mei',
        'B06' => 'Juni',
        'B07' => 'Juli',
        'B08' => 'Agustus',
        'B09' => 'September',
        'B10' => 'Oktober',
        'B11' => 'November',
        'B12' => 'Desember'
    ];
    $parts = explode(' ', $kode);
    if (count($parts) == 2 && isset($map[$parts[0]])) {
        return $map[$parts[0]] . ' ' . $parts[1];
    }
    return $kode;
}
?>
<div class="row">
    <div class="col-12 col-xxl-12 col-md-12">
        <div class="mb-3" id="angka-kredit-content" style="min-height: 750px;">
            <div class="d-flex justify-content-start mb-2">
                <button type="button" class="btn btn-sm btn-primary" id="btn-export-pdf-angka-kredit"><i class="fa fa-file-pdf-o me-1"></i> Download PDF</button>
            </div>  
            <div class="row">
                <div class="col-12 col-xxl-4 col-md-6">
                    <div class="card text-white" style="background: linear-gradient(180deg, #081A51 0%, #0B245E 100%); border-radius: 1rem;height: 30rem;">
                        <div class="card-body text-center">
                            <h1 class="fw-bold mb-4 mt-4 text-white" style="font-size: 3rem;"><?=$nilai_angka_kredit?></h1>
                            <div class="d-flex justify-content-center gap-5 mb-4">
                                <div class="bg-primary rounded-circle d-flex flex-column align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                    <div class="text-white fw-semibold">Target KJ</div>
                                    <div class="fs-5 fw-bold"><?=$target_kj?></div>
                                </div>
                                <div class="bg-primary rounded-circle d-flex flex-column align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                    <div class="text-white fw-semibold">Target KP</div>
                                    <div class="fs-5 fw-bold"><?=$target_kp?></div>
                                </div>
                            </div>

                            <h5 class="fw-semibold mb-3 text-white">Selisih Angka Kredit</h5>

                            <div class="d-flex justify-content-center gap-5">
                            <div class="d-flex flex-column align-items-center">
                                <div class="text-white fw-semibold mb-2">Kenaikan<br>Jabatan</div>
                                <div class="bg-danger rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <div class="fs-5 fw-bold"><?=number_format($selisih_kj, 2)?></div>
                                </div>
                            </div>
                            <div class="d-flex flex-column align-items-center">
                                <div class="text-white fw-semibold mb-2">Kenaikan<br>Pangkat</div>
                                <div class="bg-danger rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <div class="fs-5 fw-bold"><?=number_format($selisih_kp, 2)?></div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xxl-8 col-md-8">
                    <div class="row">
                        <div class="col-12 col-xxl-6 col-md-6 mb-3">
                            <div class="card mb-3" style="border: 16px solid #243a8c;">
                                <div class="card-body text-center">
                                    <h4>Pangkat Terkini</h4>
                                    <h3 class="mix-color-1"><?=$angka_kredit->pangkat_eksisting ?? '-'?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-xxl-6 col-md-6 mb-3">
                            <div class="card" style="border: 16px solid #243a8c;">
                                <div class="card-body text-center">
                                    <h4>Pangkat Selanjutnya</h4>
                                    <h3 class="mix-color-1"><?=$angka_kredit->pangkat_target ?? '-'?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-xxl-12 col-md-12 mb-3">
                            <h3 class="fw-bold mb-2" style="color: #181c51;"><i class="fa fa-angle-double-right me-2"></i>Forecasting Kenaikan Pangkat</h3>
                            <div class="forecast-table">
                                <div class="row mb-0">
                                    <div class="col px-0">
                                        <div class="forecast-skenario-header">Skenario I</div>
                                    </div>
                                    <div class="col px-0">
                                        <div class="forecast-skenario-header">Skenario II</div>
                                    </div>
                                    <div class="col px-0">
                                        <div class="forecast-skenario-header">Skenario III</div>
                                    </div>
                                    <div class="col px-0">
                                        <div class="forecast-skenario-header">Skenario IV</div>
                                    </div>
                                </div>
                                <div class="row text-center">
                                    <div class="col px-0">
                                        <div class="forecast-skenario-date">
                                            <?php
                                            if ($forecasting->skenario1 != null) {
                                                ?>
                                                <?= str_replace(' ', '<br><span class="fw-bold">', bulanIndo($forecasting->skenario1)) . '</span>'; ?>
                                                <?php
                                                if ($forecasting->skenario1_keterangan != null) {
                                                    ?>
                                                    <br><span class="fs12 fw200"><?= $forecasting->skenario1_keterangan ?></span>
                                                    <?php
                                                }
                                                ?>
                                                <?php
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col px-0">
                                        <div class="forecast-skenario-date">
                                            <?php
                                            if ($forecasting->skenario2 != null) {
                                                ?>
                                                <?= str_replace(' ', '<br><span class="fw-bold">', bulanIndo($forecasting->skenario2)) . '</span>'; ?>
                                                <?php
                                                if ($forecasting->skenario2_keterangan != null) {
                                                    ?>
                                                    <br><span class="fs12 fw200"><?= $forecasting->skenario2_keterangan ?></span>
                                                    <?php
                                                }
                                                ?>
                                                <?php
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col px-0">
                                        <div class="forecast-skenario-date">
                                            <?php
                                            if ($forecasting->skenario3 != null) {
                                                ?>
                                                <?= str_replace(' ', '<br><span class="fw-bold">', bulanIndo($forecasting->skenario3)) . '</span>'; ?>
                                                <?php
                                                if ($forecasting->skenario3_keterangan != null) {
                                                    ?>
                                                    <br><span class="fs12 fw200"><?= $forecasting->skenario3_keterangan ?></span>
                                                    <?php
                                                }
                                                ?>
                                                <?php
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col px-0">
                                        <div class="forecast-skenario-date">
                                            <?php
                                            if ($forecasting->skenario4 != null) {
                                                ?>
                                                <?= str_replace(' ', '<br><span class="fw-bold">', bulanIndo($forecasting->skenario4)) . '</span>'; ?>
                                                <?php
                                                if ($forecasting->skenario4_keterangan != null) {
                                                    ?>
                                                    <br><span class="fs12 fw200"><?= $forecasting->skenario4_keterangan ?></span>
                                                    <?php
                                                }
                                                ?>
                                                <?php
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Buat foreacasting -->
</div>

<div id="activator"></div>
<script type="text/javascript">
    function loadTablePlaceholder(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-none m-0 p-0">';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

		$("#"+id_content+"").html(loading);
	}

    $(document).ready(function() {
        $('.select2').select2();

        $('body').on('click', '#btn-export-pdf-angka-kredit', function(e) {
            e.preventDefault();
            var content = $('#angka-kredit-content').html();
            if (!content || content.trim() === '') {
                alert('Konten belum tersedia. Silakan tunggu sampai data dimuat.');
                return;
            }
            var w = window.open('', '_blank');
            var styles = '';
            document.querySelectorAll('link[rel="stylesheet"]').forEach(function(link){
                if (link.href) styles += '<link rel="stylesheet" href="' + link.href + '">';
            });
            document.querySelectorAll('style').forEach(function(style){
                styles += '<style>' + style.innerHTML + '</style>';
            });
            styles += '<style>@page { size: A4 portrait; margin: 10mm; } @media print { .no-print, .btn { display: none !important; } body{ -webkit-print-color-adjust: exact; } } body{font-family:system-ui;padding:10px;} .forecast-table{background:#fff;} img{max-width:100%;height:auto;}</style>';
            w.document.write('<html><head><title>Monitoring Angka Kredit</title>' + styles + '</head><body>' + content + '</body></html>');
            w.document.close();
            w.focus();
            setTimeout(function() {
                try { w.print(); } catch (err) { console.error(err); alert('Gagal memulai print: ' + err.message); }
            }, 700);
        });

    });
</script>
