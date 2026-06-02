<div class="modal fade" id="form_post_modal">
	<div class="modal-dialog <?php if ($detail->type == 'LOG PERUBAHAN') { echo 'modal-md'; } else { echo 'modal-lg'; } ?>">
		<div class="modal-content ffRoboto fs14">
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
				<button type="button" class="btn btn-default btn-sm btn-block add-post-modal" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_post_modal").modal({
			show:true,
			backdrop:'static'
		});

        $('.add-post-modal').bind('click', function(e) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>profil/dashboard/post_content_modal_save',
                dataType: 'json',
                data: {
                    post_id: '<?=$post_id?>', 
                    pegawai_id: '<?=$pegawai_id?>', 
                },
                success: function(response) {
                    // console.log(response);
                }
            });
		});

        $('.add-post-modal').bind('click', function(e) {
            	$.ajax({
					url: '<?= site_url("profil/dashboard/modal_close_post_view") ?>',
					type: 'POST',
					data: {	
						post_id: '<?=$post_id?>'
					},
					dataType: 'json',
					success: function(response) {
						if (response.status === 'success') {
							console.log('Post view saved successfully');
							Toast.fire({
								icon: 'success',
								title: 'Data berhasil disimpan'
							});
						} else {
							console.error('Failed to save post view');
							Toast.fire({
								icon: 'error',
								title: 'Gagal menyimpan data'
							});
						}
					},
					error: function(xhr, status, error) {
						console.error('Error:', error);
						Toast.fire({
							icon: 'error',
							title: 'Terjadi kesalahan'
						});
					}
				});
        });
	});
</script>