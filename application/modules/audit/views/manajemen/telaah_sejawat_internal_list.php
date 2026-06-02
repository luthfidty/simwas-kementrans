    <?php if ($kategori == "KERTAS KERJA") { ?>
        <div class="p-2">
            <i class="fa fa-angle-double-right"></i> Template Dokumen</h3>
        </div>
        <ul class="products-list mb-3 ul-attachment">
            <li class="item item-attachment">
                <div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
                <div class="product-info item-attachment-info" id="product-info">
                    <a href="http://ispace.xxx.go.id/xxx" target="_blank" class="product-title">KKE Pedoman TSI xxx 2025</a> <br>
                    <p><?= $row->keterangan ?></p>
                </div>
            </li>
        </ul>
    <?php } ?>
    
    <div class="p-2">
        <i class="fa fa-angle-double-right"></i> <?php echo ucwords(strtolower($kategori)) ?></h3>
    </div>

    <?php
        if ($result) {
            ?>
            <ul class="products-list mb-3 ul-attachment">
                <?php
                foreach ($result as $row) {
                    ?>
                    <?php if ($row->jenis == 'FILE') { ?>
                        <li class="item item-attachment">
                            <div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
                            <div class="product-info item-attachment-info" id="product-info">
                                <a href="<?= base_url() . 'uploads/lampiran/' . $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->judul ? $row->judul : $row->file_pendukung ?></a> <br>
                                <span class="item-attachment-time">
                                    Added on <?= date('d F Y', strtotime($row->created_on)) ?> - <a class="delete-lampiran-tsi" id="<?= $row->id ?>" data-kategori="<?= $kategori?>" data-jenis="<?= $jenis?>"><u>Hapus</u></a>
                                </span>
                                <p><?= $row->keterangan ?></p>
                            </div>
                        </li>
                    <?php } else { ?>
                        <li class="item item-attachment">
                            <div class="product-img item-attachment-label"><i class="fa fa-link"></i></div>
                            <div class="product-info item-attachment-info" id="product-info">
                                <a href="<?= $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->judul ? $row->judul : $row->file_pendukung ?></a> <br>
                                <span class="item-attachment-time">
                                    Added on <?= date('d F Y', strtotime($row->created_on)) ?> - <a class="delete-lampiran" id="<?= $row->id ?>" data-kategori="<?= $kategori?>" data-jenis="<?= $jenis?>"><u>Hapus</u></a>
                                </span>
                            </div>
                        </li>
                    <?php } ?>
                    
                    <?php
                }
                ?>
            </ul>
            <?php
        } else {
            ?>
            <h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
            <?php
        }
        ?>

        <div class="d-flex justify-content-center">
            <button type="button" class="btn btn-sm btn-action btn-success w-auto mt-2 ffRoboto add-lampiran" data-id="" data-kategori="<?=$kategori?>" data-jenis="<?=$jenis?>" title="Tambah Data">Tambah Data</button>
        </div>
</div>