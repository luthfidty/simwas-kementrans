<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md ffRoboto fs14">
    <?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-reject"'); ?>
		<div class="modal-content bg-default ffRoboto">
			<div class="modal-header">
        <h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control form-control-sm" name="catatan" rows="5" placeholder="Masukan alasan kenapa tindak lanjut di kembalikan..." required></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="internal_tlhp_tindaklanjut_id" value="<?=$internal_tlhp_tindaklanjut_id?>">
				<input type="hidden" name="internal_tlhp_tindaklanjut_status" value="<?=$internal_tlhp_tindaklanjut_status?>">
				<button class="btn btn-danger btn-sm btn-block mb-2 fw800 save-reject-tl" id="submit" type="button" value="reject" name="reject"><img id="loading-tindaklanjut-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Kembalikan</button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div>
<script type="text/javascript">
  $(document).ready(function() {
    const Toast = Swal.mixin({
      toast: true,
      position: 'bottom-end',
      showConfirmButton: false,
      timer: 3000
    });

    $("#form_modal").modal({
      show:true,
      backdrop:'static'
    });

    $('.save-reject-tl').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-manage-reject')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/internal/save_lhp_tindaklanjut_reject/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
          beforeSend: function() {
						document.getElementById("submit").disabled = true;
            $("#loading-tindaklanjut-form").show();
					},
					success: function (dt) {
						document.getElementById("submit").disabled = false;
            $("#loading-tindaklanjut-form").hide();
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
            if(loadTindaklanjutList('<?=$internal_tlhp_rekomendasi_id?>')) {
							if (dt.id != null)
							{
								setTimeout(function(){
									$("#tr-tl-"+dt.id).attr("aria-expanded","true");
									$("#tr-tl-target-"+dt.id).addClass("collapse show");
									$('html, body').animate({
										scrollTop: $("#datatable-tindaklanjut").offset().top
									}, 500);
								}, 1500);
							}
						}
					}
				});
			}
		});
  });
</script>
