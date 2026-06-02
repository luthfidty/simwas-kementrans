<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content ffRoboto">
			<div class="modal-header modal-header-fix">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?> <img class="dnone space-target-loading" src="<?php echo base_url(); ?>loading.gif"></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body fs14" style="margin-top: 55px;">
				<div id="space-target-list"></div>
			</div>
			<div class="modal-footer ffRoboto fs14 justify-content-between">
				<button type="button" class="btn btn-sm btn-default btn-block" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	function loadListTarget() {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/monev/program_kerja_capaian_detail_target_takel_list',
			dataType: 'html',
			data: {
				tanggal_awal: '<?=$tanggal_awal?>', 
				tanggal_akhir: '<?=$tanggal_akhir?>', 
				pelaksana_id: '<?=$pelaksana_id?>', 
				pelaksana_bidang_id: '<?=$pelaksana_bidang_id?>', 
				sub_detail_ro: '<?=$sub_detail_ro?>', 
			},
			beforeSend: function() {
				$('.space-target-loading').show();
			},
			success: function(dt) {
				$('#space-target-list').html(dt);
				$('.space-target-loading').hide();
			}
		});
	}

	$(document).ready(function(){
		$('#form_modal').modal('show');	

		loadListTarget();
	});
</script>