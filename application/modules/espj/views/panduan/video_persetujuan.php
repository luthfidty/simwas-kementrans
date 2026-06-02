<div class="modal fade" id="form_modal_video">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><i class="fa fa-youtube-play mr-2"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<video width="100%" video="100%" style="width:100%, height:100%" src="<?php echo base_url(); ?>uploads/video/Persetujuan SPJ.mp4" controls></video>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-default" style="width:100%;" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal_video').modal('show');	

		$("#form_modal_video").on('hidden.bs.modal', function (e) {
			$("#form_modal_video video").attr("src", $("#form_modal_video video").attr("src"));
		});
	});
</script>