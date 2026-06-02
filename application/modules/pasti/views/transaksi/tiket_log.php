<div class="row">
    <div class="col-sm-12">
        <div class="container fs14">
            <?php
            if ($result)
            {
                ?>
                <div class="timeline">
                    <?php
                    foreach ($result as $row)
                    {
                        $exNama     = explode(' ', $row->nama_pegawai);
                        $nama_awal  = $exNama[0];
                        $nama_akhir = substr($exNama[1], 0, 1).''.substr($exNama[2], 0, 1).''.substr($exNama[3], 0, 1);
                        $nama_user  = $nama_awal.' '.$nama_akhir;
                        if (trim($nama_user) == '') {
                            $nama_user = 'By System';
                        }
                        ?>
                        <div class="entry">
                            <div class="title mt-2">
                                <h3 class="fcorange fw200"><i class="fa fa-clock mr-1"></i><?=tanggal5($row->created_on) ?> - <?=date('H:i A', strtotime($row->created_on))?></h3>
                                <p class="fcgreen" title="<?=$nama_user?>"><i class="ion-android-contact mr-1"></i><?=$nama_user?></p>
                            </div>
                            <div class="body mt-2">
                                <p class="fcgrey" style="font-weight:200;"><?=$row->keterangan?> <?php if($row->catatan != '') { echo '<span class="fcorange">('.$row->catatan.')</span>'; } ?></p>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                <?php
            }
            else
            {
                ?>
                <h6 class="fw800 fcwhite bg-light rounded fs14 p-2 my-3 mx-2 text-center"><i class="fa fa-info-circle"></i> Histori pengajuan belum tersedia</h6>
                <?php
            }
            ?>
        </div>
    </div>
</div>