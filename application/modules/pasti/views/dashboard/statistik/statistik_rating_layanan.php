<div class="row">
    <div class="col-sm-4 text-center">
        <?php
        $rating = $average_rating; // Contoh rating dari database
        $width = ($rating / 5) * 100; // Konversi ke persentase
        ?>
        <h5 class="description-header ffSystemUi fw800 mb-0" style="font-size:40px;"><?=$rating?></h5>
        <div class="rating"><span style="width: <?=$width?>%"></span></div>
        <h5 class="description-header ffSystemUi fw200" style="font-size:14px;"><?=$total_reviews?> Tiket Reviews</h5>
    </div>
    <div class="col-sm-8">
        <div class="rating-container">
            <?php
            foreach ($ratings as $star => $count) {
                $width_star = ($count / $total_reviews) * 100;
                ?>
                <div class="rating-row">
                    <span class="rating-label"><?=$star?> <i class="fa fa-star text-yellow"></i></span>
                    <span class="rating-count"><?=$count?></span>
                    <div class="rating-bar"><div class="rating-fill" style="width: <?=$width_star?>%;"></div></div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</div>