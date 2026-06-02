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
<div class="card card-widget border-0 shadow-none ffRoboto fs14 mb-0">
    <?php
    if ($result) {
        $tanggal = '';
        echo '<div class="card-body p-0">';
        foreach ($result as $row) {
            $tanggal_publish = date('Y-m-d', strtotime($row->published_at));
            if ($tanggal != $tanggal_publish) {
                echo '<span class="badge badge-primary fs14 btn-primary ffSystemUi mb-2">'.tanggal8($tanggal_publish).'</span>';
            }
            ?>
            <ul class="fa-ul ml-4">
                <li class="text-justify mb-2">
                    <span class="fa-li"><i class="fas fa-envelope text-orange"></i></span>
                    <b class="ffSystemUi fw600 cpointer open-modal-posts" id="<?=$row->id?>"><?=$row->title?></b><br>
                    <?=batasiKata(strip_tags($row->content), 220, $row->id)?>
                </li>
            </ul>
            <?php
            $tanggal = $tanggal_publish;
        }
        echo '</div>';
    } else {
        ?>
        Tidak ada pengumuman
        <?php
    }
    ?>
</div>