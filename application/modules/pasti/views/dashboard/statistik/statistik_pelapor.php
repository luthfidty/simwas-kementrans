<div class="row">
    <div class="col-sm-12">
        <?php 
        foreach ($result as $row) {
            if ($row->foto == '0' || $row->foto == '') {
                $foto = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
            } else {
                $foto = $row->foto;
            }
            ?>
            <div class="rank-item">
                <div class="rank-info">
                    <img src="<?= $foto; ?>" alt="User 1">
                    <span class="rank-name"><?= $row->nama; ?><br><?= $row->satker; ?></span>
                </div>
                <span class="badge badge-default border fs12"><?= $row->total_tiket; ?> Tiket</span>
            </div>
            <?php 
        } 
        ?>
    </div>
</div>