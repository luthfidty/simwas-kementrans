<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-mapping-ba"'); ?>
			<div class="modal-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="form-group row mb-0">
              <label class="col-sm-5 col-form-label">Kode Berita Acara</label>
              <div class="col-sm-7">
                <?=form_dropdown('internal_tlhp_ba_kode',$list_ba,set_value('internal_tlhp_ba_kode',isset($default['internal_tlhp_ba_kode']) ? $default['internal_tlhp_ba_kode'] : $detail->internal_tlhp_ba_kode),'', "id='internal_tlhp_ba_kode' class='form-control form-control-sm select2' style='width: 100%;'")?>
              </div>
            </div>
          </div>
        </div>
			</div>
			<div class="modal-footer justify-content-between">
        <input type="hidden" name="internal_tlhp_rekomendasi_id" value="<?=$internal_tlhp_rekomendasi_id?>">
        <input type="hidden" name="internal_tlhp_tindaklanjut_id" value="<?=$internal_tlhp_tindaklanjut_id?>">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
						</div>
						<div class="col-lg-6">
              <button type="button" class="btn btn-success btn-sm btn-block" id="submit" name="submit" value="submit"><img id="loading-tindaklanjut-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check"></i></button>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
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

	$('.select2').select2({
		dropdownParent: $('#form_modal') 
	});
		
    $('#submit').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-mapping-ba')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/internal/save_lhp_ba_mapping/') ?>",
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
