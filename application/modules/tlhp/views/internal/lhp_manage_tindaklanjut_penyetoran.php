<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-mapping-penyetoran"'); ?>
			<div class="modal-body p-0">
                <div class="row">
                    <div class="col-sm-12 px-4 pt-3 pb-2">
                        <table class="table table-sm table-bordered mb-0">
                            <tr>
                                <td width="25%">Nomor Bukti Setor</td>
                                <td width="1%" align="center">:</td>
                                <td><?=$penyetoran->bukti_nomor?></td>
                            </tr>
                            <tr>
                                <td width="25%">Tanggal Bukti Setor</td>
                                <td width="1%" align="center">:</td>
                                <td><?=tanggal2($penyetoran->bukti_tanggal)?></td>
                            </tr>
                            <tr>
                                <td width="25%">Nilai Penyetoran</td>
                                <td width="1%" align="center">:</td>
                                <td><?=rupiah2($penyetoran->nilai_setoran)?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-12">
                        <?php
                        if ($lampiran) {
                            echo '<ul class="products-list mb-0 ul-attachment fs14 ffRoboto">';
                            foreach ($lampiran as $row) {
                                ?>
                                <li class="item item-attachment border-bottom mb-0 p-2">
                                    <div class="product-img item-attachment-label p-2 rounded-circle bg-white">
                                        <div class="icheck-primary d-inline">
                                            <input type="radio" id="radioLampiran<?=$row->id?>" value="<?=$row->id?>" name="bukti_dukung" <?php if ($penyetoran->bukti_dukung == $row->id) { echo 'checked'; } ?> required>
                                            <label for="radioLampiran<?=$row->id?>">
                                            </label>
                                        </div>
                                    </div>
                                    <div class="product-info item-attachment-info" id="product-info">
                                        <a href="<?= base_url() . 'uploads/lampiran/tlhp/internal/' . $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->file_pendukung ?></a>
                                        <br>
                                        <span class="item-attachment-time">
                                            Added <?= date('M d', strtotime($row->created_on)) ?> at <?= date('H:i A', strtotime($row->created_on)) ?>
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
                </div>
			</div>
			<div class="modal-footer justify-content-between">
                <input type="hidden" name="internal_tlhp_rekomendasi_id" value="<?=$internal_tlhp_rekomendasi_id?>">
                <input type="hidden" name="internal_tlhp_tindaklanjut_id" value="<?=$internal_tlhp_tindaklanjut_id?>">
                <input type="hidden" name="internal_tlhp_penyetoran_id" value="<?=$internal_tlhp_penyetoran_id?>">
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
				var form = $('#form-mapping-penyetoran')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/internal/save_lhp_tindaklanjut_penyetoran/') ?>",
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
