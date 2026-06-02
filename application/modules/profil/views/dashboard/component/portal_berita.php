<?php
function batasiKata($teks, $maksKarakter) {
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
    return $potongTeks . '...';
}
?>
<style type="text/css">
    
</style>
<div class="row ffRoboto fs14">
    <?php
    if ($result) {
        foreach ($result as $row) {
            $thumbnail = $this->crm_posts_model->get_list_posts_file($row->id, 1);
            ?>
            <div class="col-md-4">
                <div class="card mb-4 shadow-none border">
                    <img class="card-img-top rounded-top" src="<?php if ($thumbnail) { echo base_url().'uploads/lampiran/posts/'.$thumbnail[0]->file_pendukung; } else { echo base_url().'uploads/no-image.jpg'; } ?>" data-holder-rendered="true" style="height: 225px; width: 100%; display: block;">
                    <div class="card-body p-3">
                        <p class="card-text mb-1 cpointer open-posts" id="<?=$row->id?>">
                            <b class="ffSystemUi fs14"><?=$row->title?></b>
                        </p>
                        <div class="d-flex justify-content-between align-items-center float-right mt-2">
                            <small class="text-muted"><?=hitungWaktuLalu($row->published_at)?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    }
    ?>
</div>
<script type="text/javascript">
	$(document).ready(function () {
        // $('#slick-news').slick({
        //     dots: true,
        //     arrows: true,
        //     slidesToShow: 1,
        //     slidesToScroll: 1,
        //     autoplay: true,
        //     autoplaySpeed: 3000,
        // });
    });
</script>