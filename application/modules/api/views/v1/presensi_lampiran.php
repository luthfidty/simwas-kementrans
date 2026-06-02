<div class="modal fade" id="modal-lampiran">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body ffRoboto fs14 p-2">
                <div class="card shadow-none border m-0">
                    <div class="card-body text-center">
                        <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image mt-3">
                        <br>
                        <div class="row">
                            <div class="col-sm-4 align-self-center">
                                <hr class="hr-dash my-2">
                            </div>
                            <div class="col-sm-4">
                                <h3 class="fw800 ffSystemUi mb-0">SIMWAS</h3>
                            </div>
                            <div class="col-sm-4 align-self-center">
                                <hr class="hr-dash my-2">
                            </div>
                            <div class="col-sm-12">
                                <h5 class="fs16 ffSystemUi fw400 mb-0 mt-3"><?=$toolbar_title?></h5>
                            </div>
                            <div class="col-sm-12">
                                <div class="divider-with-dots">
                                    <span class="dot"></span>
                                    <span class="dot"></span>
                                    <span class="dot"></span>
                                </div>
                            </div>
                            <div class="col-sm-12 mt-3">
                                <?php
                                if ($lampiran) {
                                    echo '<ul class="products-list mb-3 ul-attachment">';
                                    foreach ($lampiran as $row) {
                                        ?>
                                        <li class="item item-attachment border p-2">
                                            <div class="product-img item-attachment-label">
                                                <?=strtoupper(strtolower($row->file_tipe))?>
                                            </div>
                                            <div class="product-info item-attachment-info text-left" id="product-info">
                                                <a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
                                                <br>
                                                <span class="item-attachment-time">
                                                    Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?>
                                                    <a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" download><span class="fa fa-download float-right mt-1 text-danger" title="Download Lampiran"></span></a>
                                                </span>
                                            </div>
                                        </li>
                                        <?php
                                    }
                                    echo '</ul>';
                                } else {
                                    ?>
                                    <h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2 rounded">Belum ada <?=$toolbar_title?></h6>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$("#modal-lampiran").modal({
			show:true
		});
	});
</script>
