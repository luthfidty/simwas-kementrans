<style>
    .btn-hover-note {
		display: none;
		position: absolute;
		bottom: 0;
		right: 0;
		border-radius: 5px;
		margin-bottom: 10px;
		margin-right: 10px;
		background: #ffffff73;
        z-index: 1000;
	}
    .alert-sticky-note {
        position: relative;
        display: inline-block;
        width:100%;
    }
	.alert-sticky-note:hover .btn-hover-note {
		display: block;
	}
    .pin-box-note {
        margin-top: -27px;
        width: 20px;
        background: #ff4d48;
        text-align: center;
        padding: 1px 4px;
        border-radius: 0px 0px 7px 0px;
    }
</style>
<?php
if ($result) {
    foreach ($result as $row) {
        ?>
        <div class="alert alert-default alert-dismissible alert-sticky-note p-0 mb-0 fs14 mb-2" style="background:<?=$row->background?>;">
            <div class="p-0" style="background:#00000012;height:10px;"></div>
            <div class="p-3">
                <?php
                if ($row->pin == 1) {
                    ?>
                    <span class="float-left fs16 pin-box-note" title="Tersematkan">
                        <i class="text-white fa fa-thumb-tack" style="transform: rotate(-45deg)"></i>
                    </span>
                    <?php
                }
                ?>
                <span class="float-right text-gray fs12" style="margin-top: -10px;margin-right: -10px;"><?=tanggal2($row->created_on)?> <?=date('H:i A', strtotime($row->created_on))?></span>
                <div id="description-note"><?=$row->description?></div>
            </div>
            <div class="p-1 btn-hover-note">
                <?php
                if ($row->close == 0) {
                    ?>
                    <button type="button" class="btn btn-xs btn-default close-sticky-note" id="<?=$row->id?>:1" title="Tutup Catatan"><i class="text-success fa fa-check"></i></button>
                    <button type="button" class="btn btn-xs btn-default pin-sticky-note" id="<?=$row->id?>:<?php if ($row->pin == 0) { echo '1'; } else { echo '0'; } ?>" title="<?php if ($row->pin == 1) { echo 'Tidak '; } ?>Sematkan Catatan"><i class="text-danger fa fa-thumb-tack"></i></button>
                    <button type="button" class="btn btn-xs btn-default add-sticky-note" id="<?=$row->id?>" title="Ubah Catatan"><i class="fa fa-pencil"></i></button>
                    <button type="button" class="btn btn-xs btn-default delete-sticky-note" id="<?=$row->id?>" title="Hapus Catatan"><i class="fa fa-trash"></i></button>
                    <?php
                } else {
                    ?>
                    <button type="button" class="btn btn-xs btn-default close-sticky-note" id="<?=$row->id?>:0" title="Buka Kembali Catatan"><i class="text-success fa fa-sign-out"></i></button>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    }
} else {
    ?>
    <div class="alert alert-default alert-dismissible p-3 mb-0 bg-gray-light fs14 mb-2 add-sticky-note" style="background: rgb(245, 236, 169);">
        <span class="text-dark fw200"><i class="fa fa-info-circle mr-2"></i>Belum ada catatan</span>
        <br>
        <hr class="hr-dash">
        <hr class="hr-dash">
        <hr class="hr-dash">
        <hr class="hr-dash">
        <hr class="hr-dash">
        <hr class="hr-dash">
    </div>
    <?php
}
?>