<style>
    .products-list>.item {
		padding: 0;
		margin-bottom: 0.75rem;
	}

	.products-list .product-img {
		float: left;
	}

	.products-list .product-title {
		color: #172b4d;
		font-weight: 800;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}

	.products-list .product-info {
		margin-left: 130px;
	}

	.item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9, 30, 66, .04);
		margin-right: 15px;
		font-family: sans-serif;
	}
</style>
<div class="modal fade" id="form_preview">
	<div class="modal-dialog modal-lg">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body p-4">
				<div class="content-title">
                    <h5 class="fw600 ffSystemUi mb-3"><?=$detail->title?></h5>
                </div>
                <?php
                if ($thumbnail) {
                    ?>
                    <div class="content-thumbnail mb-4">
						<img src="<?php echo base_url(); ?>uploads/lampiran/posts/<?=$thumbnail[0]->file_pendukung?>" style="width:-webkit-fill-available;">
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
            <div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_preview").modal({
			show:true
		});
	});
</script>