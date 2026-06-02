<div class="card card-widget border-0 shadow-none ffRoboto fs14 mb-0">
    <?php
    if ($result) {
        $tanggal = '';
        echo '<div class="card-body p-0">';
        foreach ($result as $row) {
            $tanggal_publish = date('Y-m-d', strtotime($row->published_at));
            if ($tanggal != $tanggal_publish) {
                echo '<span class="badge badge-primary fs14 btn-primary ffSystemUi mb-2">'.tanggal2($tanggal_publish).'</span>';
            }
            ?>
            <ul class="fa-ul ml-4">
                <li class="text-justify mb-2">
                    <span class="fa-li"><i class="fas fa-check-circle text-orange"></i></span>
                    <b class="ffSystemUi fw600 cpointer open-modal-posts" id="<?=$row->id?>"><?=$row->title?></b><br>
                    <?=$row->content?>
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