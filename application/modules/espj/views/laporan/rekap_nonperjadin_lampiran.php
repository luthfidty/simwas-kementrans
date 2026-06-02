<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs16 ffRoboto width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body pb-0 fs14 ffRoboto" style="overflow: auto;">
				<?php
				if ($result) {
					echo '<ul class="products-list mb-3 ul-attachment">';
					foreach ($result as $row) {
						?>
						<li class="item item-attachment">
							<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
							<div class="product-info item-attachment-info" id="product-info">
								<a href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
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
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-lg-12">
					<button type="button" class="btn btn-sm btn-default btn-block" data-dismiss="modal">&#10005; Close</button>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true
		});
	});
</script>
