<div class="form-group mb-0">
    <h5 class="fw800 ffSystemUi"><i class="fa fa-file-text-o mr-2"></i>Rekomendasi B<?=$bulan_sebelum?> TA <?=$tahun_sebelum?></h5>
    <div class="card-body shadow-none border rounded-lg mb-3">
    <?php if ($rekomendasi) { echo $rekomendasi->rekomendasi; } else { echo '...'; } ?>
    </div>
    <h5 class="fw800 ffSystemUi"><i class="fa fa-reply mr-2"></i>Tindak Lanjut B<?=$bulan_sebelum?> TA <?=$tahun_sebelum?></h5>
    <div class="card-body shadow-none border rounded-lg mb-3">
        <?php if ($recent) { echo $recent->tindaklanjut; } else { echo '...'; } ?>
    </div>
    <h5 class="fw800 ffSystemUi"><i class="fa fa-file-text-o mr-2"></i>Rekomendasi B<?=$bulan?> TA <?=$tahun?></h5>
    <div class="card-body shadow-none border rounded-lg">
        <?php if ($recent) { echo $recent->rekomendasi; } else { echo '...'; } ?>
    </div>
</div>