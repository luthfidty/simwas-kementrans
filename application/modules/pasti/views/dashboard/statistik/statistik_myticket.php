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

                if ($row->status == 1) {
                    $status_color = 'warning';
                    $status_icon  = 'fa fa-info-circle';
                } else if ($row->status == 2) {
                    $status_color = 'success';
                    $status_icon  = 'fa fa-random';
                } else if ($row->status == 3) {
                    $status_color = 'danger';
                    $status_icon  = 'fa fa-times-circle';
                } else if ($row->status == 4) {
                    $status_color = 'warning';
                    $status_icon  = 'fa fa-hourglass-2';
                } else if ($row->status == 5) {
                    $status_color = 'success';
                    $status_icon  = 'fa fa-check-circle';
                } else if ($row->status == 6) {
                    $status_color = 'danger';
                    $status_icon  = 'fa fa-times-circle';
                } else if ($row->status == 7) {
                    $status_color = 'primary';
                    $status_icon  = 'fa fa-clock';
                } else if ($row->status == 8) {
                    $status_color = 'warning';
                    $status_icon  = 'fa fa-clock';
                } else if ($row->status == 9) {
                    $status_color = 'warning';
                    $status_icon  = 'fa fa-hourglass-2';
                } else if ($row->status == 10) {
                    $status_color = 'success';
                    $status_icon  = 'fa fa-check-circle';
                }
                ?>
                <div class="rank-item">
                    <div class="rank-info" style="align-items: center;">
                        <span class="rank-name" style="width:-webkit-fill-available;">
                            <!-- <?= $row->pengaju_nama; ?> -->
                            <?= $row->kategori_nama; ?>
                            <span class="text-gray fs12 float-right ffSystemUi fw200"><?=tanggal5($row->tanggal_pengajuan).' - '.date('H:i', strtotime($row->tanggal_pengajuan))?></span>
                            <br>
                            <a class="text-gray" href="<?=site_url().'pasti/transaksi/tiket/'.base64_encode($row->id)?>" target="_blank"><?= $row->judul; ?></a>
                            <br>
                            <span class="text-<?=$status_color?> ffSystemUi fw800"><i class="<?=$status_icon?> mr-1"></i><?=$row->status_nama?></span>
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