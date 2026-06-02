<div class="card rounded-xl shadow-none border ffRoboto">
    <div class="card-header px-3">
        <div class="row">
            <div class="col-sm-11">
                <h5 class="card-title mb-0 mt-1 ffSystemUi fw600"><?=$detail->title?></h5>
            </div>
            <div class="col-sm-1">
                <button type="button" class="btn btn-sm btn-default back-posts" title="Tutup">Tutup</button>
            </div>
        </div>
    </div>
    <div class="card-body p-3 fs14">
        <?php
        if ($thumbnail) {
            ?>
            <div class="content-thumbnail mb-4">
                <img src="<?php echo base_url(); ?>uploads/lampiran/posts/<?=$thumbnail[0]->file_pendukung?>" style="width:-webkit-fill-available;" class="rounded">
            </div>
            <?php
        }
        ?>
        <div class="content-info">
            <span class="ffSystemUi fw600 text-warning">Tipe</span> : <b><?=$detail->type?></b>
            <span class="ffSystemUi fw600 float-right">
                <?=tanggal2($detail->published_at)?>
            </span>
        </div>
        <hr class="hr-dash my-2">
        <div class="content-description"><?=$detail->content?></div>
        <?php
        if ($file) {
            ?>
            <hr class="hr-dash my-2">
            <div class="content-file">
                <div class="row">
                    <div class="col-sm-12 mt-2">
                        <span class="ffSystemUi fw600 text-dark">File Pendukung :</span>
                    </div>
                    <?php
                    foreach ($file as $row_file) {
                        ?>
                        <div class="col-sm-6 mt-3">
                            <ul class="products-list ul-attachment border rounded p-2">
                                <li class="item item-attachment mb-0">
                                    <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_file->file_tipe))?></div>
                                    <div class="product-info item-attachment-info" id="product-info">
                                        <a href="<?=base_url()?>uploads/lampiran/posts/<?=$row_file->file_pendukung?>" target="_blank" class="product-title"><?=$row_file->file_pendukung?></a><br>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>