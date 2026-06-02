<div class="row">
    <div class="col-sm-12">
        <?php 
        if ($result) {
            foreach ($result as $row) {
                if ($row->eksternal == 1) {
                    $foto = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
                } else {
                    if ($row->pemohon_foto == '0' || $row->pemohon_foto == '') {
                        $foto = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
                    } else {
                        $foto = $row->pemohon_foto;
                    }
                }
                ?>
                <div class="rank-item">
                    <div class="rank-info" style="align-items: center;">
                        <img src="<?= $foto; ?>" alt="User 1">
                        <span class="rank-name" style="width:-webkit-fill-available;">
                            <?= $row->pengaju_nama; ?>
                            <span class="text-gray fs12 float-right ffSystemUi fw200"><?=tanggal5($row->tanggal_pengajuan)?></span>
                            <br>
                            <span class="badge badge-default border fs12"><?= $row->kategori_nama; ?></span> <a class="text-gray" href="<?=site_url().'pasti/transaksi/tiket/'.base64_encode($row->id)?>" target="_blank"><?= $row->judul; ?></a>
                        </span>
                    </div>
                </div>
                <?php 
            } 
        } else {
            ?>
			<h5 class="fs14 p-2 m-0 fcred rounded text-center" style="background:antiquewhite;"><i class="fa fa-info-circle mr-2"></i>Tiket tidak tersedia</h5>
            <?php
        }
        ?>
    </div>
</div>