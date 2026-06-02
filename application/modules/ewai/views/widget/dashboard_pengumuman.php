<?php
function batasiKata($teks, $maksKarakter, $id) {
    // Jika panjang teks lebih kecil atau sama dengan batas, kembalikan teks asli tanpa "..."
    if (strlen($teks) <= $maksKarakter) {
        return $teks;
    }

    // Potong teks sampai batas karakter
    $potongTeks = substr($teks, 0, $maksKarakter);

    // Hindari pemotongan di tengah kata
    $terakhirSpasi = strrpos($potongTeks, ' ');

    if ($terakhirSpasi !== false) {
        // Potong sampai spasi terakhir agar tidak memotong kata
        $potongTeks = substr($potongTeks, 0, $terakhirSpasi);
    }

    // Tambahkan "..." hanya jika teks dipotong
    return $potongTeks . '... <b class="open-modal-posts cpointer" id="'.$id.'">Lihat Selengkapnya.</b>';
}
?>
<div class="card card-widget border-0 shadow-none mb-0">
    <?php
    if ($result) {
        $tanggal = '';
        echo '<div class="card-body p-0">';
        foreach ($result as $row) {
            $tanggal_publish = date('Y-m-d', strtotime($row->published_at));
            // if ($tanggal != $tanggal_publish) {
            //     echo '<span class="badge bg-label-primary ffSystemUi mb-2">'.tanggal8($tanggal_publish).'</span>';
            // }
            ?>
            <div class="card card-widget mb-3" style="background:#d5e0fb;">
                <div class="card-body">
                    <span class="badge bg-label-danger ffSystemUi mb-2"><?=tanggal8($row->published_at)?></span>
                    <h4 class="fw400 fs14 mb-0" style="color:black;"><?=$row->title?></h4>
                    <!-- <div class="text-justify">
                        <?=batasiKata(strip_tags($row->content), 220, $row->id)?>
                    </div> -->
                </div>
                <div class="card-footer pt-0">
                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-primary btn-sm w-100 shadow-none ffSystemUi open-modal-posts" id="<?=$row->id?>" style="background:#d5e0fb;color:black;font-weight:600;">Lihat Selengkapnya</button>
                    </div>
                </div>
            </div>
                <!-- <ul class="fa-ul ml-4">
                    <li class="text-justify mb-2">
                        <span class="fa-li"><i class="fa fa-envelope text-orange"></i></span>
                        <b class="ffSystemUi fw600 cpointer open-modal-posts" id="<?=$row->id?>"><?=$row->title?></b><br>
                        <?=batasiKata(strip_tags($row->content), 220, $row->id)?>
                    </li>
                </ul> -->
            <?php
            $tanggal = $tanggal_publish;
        }
        echo '</div>';
    } else {
        ?>
        <h5 class="p-3 fs14 bg-light rounded"><i class="fa fa-warning mr-2"></i> Tidak ada pengumuman</h5>
        <?php
    }
    ?>
</div>