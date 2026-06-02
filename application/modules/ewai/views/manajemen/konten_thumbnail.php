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
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
		    <div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <?php
                if ($file) {
                    ?>
                    <div class="content-file">
                        <div class="row">
                            <?php
                            foreach ($file as $row_file) {
                                ?>
                                <div class="col-sm-6 mb-3">
                                    <div class="card border shadow-none">
                                        <img src="<?php echo base_url(); ?>uploads/lampiran/posts/<?=$row_file->file_pendukung?>" style="width:100%;">
                                        <div class="product-info item-attachment-info" id="product-info">
                                            <?php
                                            if ($row_file->thumbnail == 1) {
                                                ?>
                                                <a class="btn btn-xs btn-success action-set-thumbnail text-white" id="<?=$row_file->id?>:0"><i class="fa fa-lg fa-check-square"></i> Remove Thumbnail</a>
                                                <?php
                                            } else {
                                                ?>
                                                <a class="btn btn-xs btn-default action-set-thumbnail" id="<?=$row_file->id?>:1"><i class="fa fa-lg fa-square-o"></i> Set Thumbnail</a>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                } else {
                    ?>

                    <?php
                }
                ?>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal('show');

        $('.action-set-thumbnail').on('click', function(e) {
			e.preventDefault();
			var ex        = $(this).attr('id').split(':');
            var id        = ex[0];
            var thumbnail = ex[1];
            var setuju = confirm('Apakah anda yakin file ini akan di jadikan Thumbnail?');
			if (setuju == true) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo site_url();?>ewai/manajemen/konten_file_thumbnail_save',
                    data: { id: id, thumbnail: thumbnail, konten_id: '<?=$konten_id?>' },
                    dataType: 'json',
                    success: function (dt) {
                        showToast(dt.msg, dt.status);
                        if (dt.status == 'success') {
                            $('#form_modal').modal('hide');
                        }
                    }
                });
            }
		});
	});
</script>