<?php echo form_open($this->uri->uri_string(), 'id="form-share" class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal_share">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body fs14 ffRoboto p-2" style="max-height: 500px;overflow: auto;">
				<div class="col-lg-12">
					<table class="table table-sm table-bordered table-hover" id="datatable" width="100%">
						<thead>
							<tr style="background: aliceblue;">
								<td align="center">No.</td>
								<td align="center">Nama</td>
								<td align="center">Share <input type="checkbox" name="share_all" value="1" class="form-control cb-share-all" style="width: 17px;height: 17px;cursor: pointer;" checked></td>
							</tr>
						</thead>
						<tbody>
							<?php
							$no_pelaksana  = 1;
							$disabled      = 1;
							if ($detail_auditor) 
							{
								foreach ($detail_auditor as $row) 
								{
                                    if ($row->kategori == 'EKSTERNAL') {
                                        ?>
                                        <tr>
                                            <td class="tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
                                            <td><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <span class="fcgrey" style="text-decoration: line-through;"><?=$row->eksternal_nama?></span></td>
                                            <td align="center" class="tvalign">-</td>
                                        </tr>
                                        <?php
                                    } else {
                                        if ($row->whatsapp == '0' || $row->whatsapp == '' || $row->whatsapp_send == '0') 
                                        {
                                            ?>
                                            <tr>
                                                <td class="tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
                                                <td><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <span class="fcgrey" style="text-decoration: line-through;"><?=$row->eksternal_nama?></span></td>
                                                <td align="center" class="tvalign">-</td>
                                            </tr>
                                            <?php
                                        }
                                        else
                                        {
                                            if ($row->konfirmasi_status == 0) {
                                                $disabled = 0;
                                                ?>
                                                <tr>
                                                    <td class="tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
                                                    <td><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?=$row->eksternal_nama?></td>
                                                    <td align="center" class="tvalign"><input type="checkbox" name="cbshare[]" id="cb-share-<?=$row->id?>" value="1" class="form-control cb-share" style="width: 16px;height: 16px;cursor: pointer;" checked><input type="hidden" name="share[]" class="ip-share" id="ip-share-<?=$row->id?>" value="1"><input type="hidden" name="internal_auditor_id[]" value="<?=$row->id?>"></td>
                                                </tr>
                                                <?php
                                            } else {
                                                ?>
                                                <tr>
                                                    <td class="tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
                                                    <td><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <span class="fcgrey" style="text-decoration: line-through;"><?=$row->eksternal_nama?></span></td>
                                                    <td align="center" class="tvalign">-</td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                    }
								}
							}
							else
							{
								?>
								<tr>
									<td align="center" colspan="3"><i class="fcgrey">Peserta belum tersedia</i></td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-lg-12">
					<div class="row">
						<div class="col-lg-6 pl-1">
							<button type="button" class="btn btn-sm btn-danger" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-lg-6 pr-2">
							<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$internal_id?>">
							<button type="submit" id="submit" class="btn btn-sm btn-success form-share-save" name="submit" value="submit" <?php if ($disabled == 1) { echo "disabled";} ?> style="width: 100%;" onclick="return confirm('Apakah anda yakin akan share penugasan berikut?');"><i class="fa fa-share-alt"></i> Share <img class="dnone form-share-loading" src="<?php echo base_url(); ?>loading.gif"></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</form>
<?php echo form_close() ?>
<script type="text/javascript">
	$(document).ready(function(){
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form_modal_share").modal({
			show:true,
			backdrop:'static'
		});

        $(".cb-share-all").on("change", function() {
			if (this.checked) {
				$(".cb-share").attr('checked', true);
				$(".ip-share").val(1);
			} else {
				$(".cb-share").attr('checked', false);
				$(".ip-share").val(0);
			}
		});

        $(".cb-share").on("change", function() {
			var internal_auditor_id = $(this).attr("id").split("-")[2];
			if (this.checked) {
				$("#cb-share-"+internal_auditor_id).attr('checked', true);
				$("#ip-share-"+internal_auditor_id).val(1);
			} else {
				$("#cb-share-"+internal_auditor_id).attr('checked', false);
				$("#ip-share-"+internal_auditor_id).val(0);
			}
		});

        $("#form-share").on("submit", function(e) {
			var form     = $('#form-share')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/save_share_penugasan_konfirmasi';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-share-loading').show(); 
					$('.form-share-save').attr('disabled','disabled');
				},
				success: function (data) {
					Toast.fire({
						icon: data.status,
						title: data.msg
					});

					if (data.status == 'success') 
					{
						setTimeout(function() {
							$('.form-share-loading').hide(); 
							$('.form-share-save').prop('disabled', false);;
						}, 200);

                        $('#form_modal_share').modal('hide');
						setTimerShareWhatsAppKonfirmasi();
						loadSuratTugasHistori('<?=$internal_id?>');
					}
					else
					{
						setTimeout(function(){ 
							$('.form-share-loading').hide(); 
							$('.form-share-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>