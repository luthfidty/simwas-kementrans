
<?php
if ($result) {
    ?>
    <ul class="products-list product-list-in-card p-0">
        <?php
        foreach ($result as $row) {
			$detail_gambar = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
            if ($row->aset_kategori == '1') {
                $detail_aset = $this->bmn_aset_tik_model->get_detail($row->aset_id);
            } else if ($row->aset_kategori == '2') {
                $detail_aset = $this->bmn_aset_non_tik_model->get_detail($row->aset_id);
            } else if ($row->aset_kategori == '3') {
                $detail_aset = $this->bmn_aset_alat_angkutan_model->get_detail($row->aset_id);
            }
            ?>
            <li class="item p-2 px-3 m-0 open-detail-bmn" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>" style="border-bottom: 1px solid #ccc !important;">
                <div class="product-img">
                    <?php
                    if ($detail_gambar) {
                        ?>
                        <img class="img-size-50 rounded" src="<?php echo base_url().'uploads/lampiran/ebmn/master/'.$detail_gambar[0]->file_pendukung?>">
                        <?php
                    } else {
                        ?>
                        <img class="img-size-50 rounded" src="<?=base_url().'uploads/icon/noimage placeholder.png'?>">
                        <?php
                    }
                    ?>
                </div>
                <div class="product-info ml-0">
                    <a href="javascript:void(0)" class="fs14 ml-2 ffSystemUi fw800 text-dark">
                        <?=$detail_aset->merk?>
                        <span class="badge badge-warning float-right fs12">NUP : <?=$detail_aset->nup?></span>
                    </a>
                    <span class="product-description fs14 ml-2">&nbsp;&nbsp;<?=$detail_aset->nama_barang?></span>
                </div>
            </li>
            <?php
        }
        ?>
    </ul>
    <?php
} else {
    ?>
     <div class="callout callout-danger shadow-none m-3" style="border-top: 1px solid #d5d5d5;border-right: 1px solid #d5d5d5;border-bottom: 1px solid #d5d5d5;">
        <h5 class="fs14 ffSystemUi mb-0">
            <span class="fw600">Belum ada aset yang dipinjam</span>
        </h5>
    </div>
    <?php
}
?>

<script type="text/javascript">
	$(document).ready(function () {
        <?php
        if ($result) {
            ?>
            $('#slick-bmn').slick({
                dots: true,
                slidesToShow: 2,
                slidesToScroll: 1,
                autoplay: false,
            });
            <?php
        }
        ?>
    });
</script>