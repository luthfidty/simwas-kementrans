<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-tindaklanjut"'); ?>
			<div class="modal-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="form-group row">
              <label class="col-sm-5 col-form-label">Nilai Sesuai</label>
              <div class="col-sm-7">
                <input type="text" alt="integer" class="form-control form-control-sm" name="sesuai" id="sesuai" value="<?=$detail->sesuai * 1?>" placeholder="Nilai Sesuai" required>
              </div>
            </div>
            <hr class="hr-dash">
            <div class="form-group row">
              <label class="col-sm-5 col-form-label">Nilai Belum Sesuai</label>
              <div class="col-sm-7">
                <input type="text" alt="integer" class="form-control form-control-sm" name="belum_sesuai" id="belum_sesuai" value="<?=$detail->belum_sesuai * 1?>" placeholder="Nilai Belum Sesuai" required>
              </div>
            </div>
            <hr class="hr-dash">
            <div class="form-group row">
              <label class="col-sm-5 col-form-label">Nilai Belum TL</label>
              <div class="col-sm-7">
                <input type="text" alt="integer" class="form-control form-control-sm" name="belum_tl" id="belum_tl" value="<?=$detail->belum_tl * 1?>" placeholder="Nilai Belum TL" required>
              </div>
            </div>
            <hr class="hr-dash">
            <div class="form-group row mb-0">
              <label class="col-sm-5 col-form-label">Nilai Tidak Dapat TL</label>
              <div class="col-sm-7">
                <input type="text" alt="integer" class="form-control form-control-sm" name="tidak_dapat_tl" id="tidak_dapat_tl" value="<?=$detail->tidak_dapat_tl * 1?>" placeholder="Nilai Tidak Dapat TL" required>
              </div>
            </div>
            <hr class="hr-dash">
            <div class="form-group row mb-0">
              <label class="col-sm-5 col-form-label">Status Rekomendasi</label>
              <div class="col-sm-7">
                <?=form_dropdown('status_rekomendasi',$list_status_rekomendasi,set_value('status_rekomendasi',isset($default['status_rekomendasi']) ? $default['status_rekomendasi'] : $detail->status_tl),'', "id='status_rekomendasi' class='form-control form-control-sm' style='width: 100%;'")?>
              </div>
            </div>
            <hr class="hr-dash">
            <div class="form-group row mb-0">
              <label class="col-sm-5 col-form-label">Status Tindak Lanjut</label>
              <div class="col-sm-7">
                <?=form_dropdown('status_tl',$list_status_tl,set_value('status_tl',isset($default['status_tl']) ? $default['status_tl'] : $detail->status),'', "id='status_tl' class='form-control form-control-sm' style='width: 100%;'")?>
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

    $('input[type="text"]').setMask();

    $('#tanggal_tindaklanjut').datetimepicker({
      format: 'Y-MM-DD'
    });

    $('#submit').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-manage-tindaklanjut')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/internal/save_lhp_tindaklanjut_bypass/') ?>",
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
