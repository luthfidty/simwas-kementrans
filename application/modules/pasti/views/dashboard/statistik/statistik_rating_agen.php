<div class="row">
    <div class="col-sm-12">
        <?php 
        function displayStars($rating) {
            $fullStars = floor($rating);
            $halfStar = ($rating - $fullStars) >= 0.5;
            $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
            
            $output = str_repeat("★", $fullStars);
            if ($halfStar) $output .= "☆";
            $output .= str_repeat("☆", $emptyStars);
            
            return $output;
        }
        
        $no = 1;
        foreach ($result as $row) {
            if ($row->foto == '0' || $row->foto == '') {
                $foto = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
            } else {
                $foto = $row->foto;
            }
            ?>
            <div class="agent">
                <div class="agent-info">
                    <img src="<?= $foto ?>" alt="Foto <?= $row->nama ?>">
                    <div>
                        <div class="agent-name">#<?=$no++?> <?= $row->nama ?><br><?= $row->jabatan ?></div>
                    </div>
                </div>
                <div class="rating-container-2">
                    <div class="d-flex"><span class="mr-2 mt-1"><?= number_format($row->avg_rating, 1) ?></span><div class="stars"><?= displayStars($row->avg_rating) ?></div></div>
                    <div class="reviews"><?= $row->total_review ?> Reviews</div>
                </div>
            </div>
            <?php 
        }
        ?>
    </div>
</div>