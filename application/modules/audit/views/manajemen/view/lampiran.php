<h5 class="ffSystemUi fw800 mt-2">File Pendukung Lainnya</h5>
<?php
if ($file_pendukung) {
    echo '<ul class="products-list mb-3 ul-attachment">';
    foreach ($file_pendukung as $row) {
        ?>
        <li class="item item-attachment border pl-2 mb-3">
            <div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
            <div class="product-info item-attachment-info" id="product-info">
                <a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
                <br>
                <span class="item-attachment-time">
                    Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?>
                </span>
            </div>
        </li>
        <?php
    }
    echo '</ul>';
} else {
    ?>
    <h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
    <?php
}
?>