<div class="card mt-3">
    <div class="card-body">
        <div class="row">
            <div class="col-sm-2">
                <h5 class="fw800">Riwayat Pelatihan <i class="fa fa-angle-down"></i></h5>
                <?php
                if ($kategori) {
                    ?>
                    <h5 class="fs14 fw800"><?=$kategori->nama?></h5>
                    <?php
                }
                ?>
                <?php
                if ($subkategori) {
                    ?>
                    <h5 class="fs14 fw800"><?=$subkategori->nama?></h5>
                    <?php
                }
                ?>
                <?php
                if ($jenis) {
                    ?>
                    <h5 class="fs14 fw800"><?=$jenis->nama?></h5>
                    <?php
                }
                ?>
                <?php
                if ($subjenis) {
                    ?>
                    <h5 class="fs14 fw800"><?=$subjenis->nama?></h5>
                    <?php
                }
                ?>
                <?php
                if ($kompetensi) {
                    ?>
                    <h5 class="fs14 fw800"><?=$kompetensi->nama?></h5>
                    <?php
                }
                ?>
            </div>
            <div class="col-sm-10">
                <table class="table table-md border">
                    <tr class="bg-primary">
                        <td align="center" class="text-white fw800">Tahun</td>
                        <td align="center" class="text-white fw800">Program Pengembangan Kompetensi</td>
                        <td align="center" class="text-white fw800">Penyelenggara</td>
                        <td align="center" class="text-white fw800">Jumlah Jam</td>
                    </tr>
                    <?php
                    foreach ($result as $row) {
                        ?>
                        <tr>
                            <td align="center" class="text-dark"><?=$row->tahun?></td>
                            <td class="text-dark"><?=$row->diklat?></td>
                            <td class="text-dark"><?php if ($row->penyelenggara == '') { echo '-'; } else { echo $row->penyelenggara; } ?></td>
                            <td align="center" class="text-dark"><?=$row->jumlah_jam?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
</div>