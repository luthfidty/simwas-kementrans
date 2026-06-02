<?php
function getStatus($status)
{
  if ($status == 1)
  {
    $data['status']     = 'Sesuai';
    $data['background'] = '#28a745';
    $data['color']      = 'white';
  }
  else if ($status == 2)
  {
    $data['status']     = 'Belum Sesuai';
    $data['background'] = '#dc3545';
    $data['color']      = 'white';
  }
  else if ($status == 3)
  {
    $data['status']     = 'Belum Di Tindakanjuti';
    $data['background'] = '#808080';
    $data['color']      = 'white';
  }
  else if ($status == 4)
  {
    $data['status']     = 'Tidak Dapat Di Tindaklanjuti';
    $data['background'] = '#17a2b8';
    $data['color']      = 'white';
  }
  else
  {
    $data['status']     = 'Belum Di Tindakanjuti';
		$data['background'] = '#808080';
    $data['color']      = 'white';
  }

  return $data;
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?> - <b class="fcorange"><?=$posisi_name?></b></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-tindaklanjut-detail"'); ?>
			<div class="modal-body p-0">
				<div class="form-group row mb-0">
          <div class="col-sm-12">
            <div class="card card-primary card-outline card-outline-tabs mb-0" style="box-shadow: none;">
              <div class="card-header p-0 border-bottom-0">
                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link" id="pemeriksaan-tab" data-toggle="pill" href="#pemeriksaan" role="tab" aria-controls="pemeriksaan" aria-selected="false">Informasi TL</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link active" id="penetapan-tab" data-toggle="pill" href="#penetapan" role="tab" aria-controls="penetapan" aria-selected="true">Klasifikasi TL</a>
                  </li>
                </ul>
              </div>
              <div class="card-body py-2" style="overflow: auto;">
                <div class="tab-content" id="custom-tabs-four-tabContent">
                  <div class="tab-pane fade" id="pemeriksaan" role="tabpanel" aria-labelledby="pemeriksaan-tab">
                    <div class="row">
                      <div class="col-sm-12">
                        <table class="table table-bordered table-sm mb-0">
                          <tbody>
                            <tr class="fcwhite fw800" style="background: #00679e;">
                              <td align="center" class="tvalign" width="50%" colspan="3">Temuan Pemeriksaan</td>
                              <td align="center" class="tvalign" width="50%" colspan="3">Rekomendasi</td>
                            </tr>
                            <tr>
                              <td width="50%" colspan="3">
                                <?=$header->judul_temuan?>
                              </td>
                              <td width="50%" colspan="3">
                                <?=$header->rekomendasi_deskripsi?>
                              </td>
                            </tr>
                            <tr>
                              <td width="20%">Nilai Temuan</td>
                              <td width="1%">:</td>
                              <td align="right">
                                <b><?=rupiah($header->nilai_temuan)?></b>
                              </td>
                              <td width="20%">Nilai Rekomendasi</td>
                              <td width="1%">:</td>
                              <td align="right">
                                <b><?=rupiah($header->nilai_rekomendasi)?></b>
                              </td>
                            </tr>
                            <tr class="fcwhite fw800" style="background: #00679e;">
                              <td align="center" class="tvalign" colspan="6">Tindak Lanjut - <?=tanggal($detail->tanggal)?></td>
                            </tr>
                            <tr>
                              <td colspan="6">
                                <b>Uraian Tindak Lanjut :</b>
      		                      <br>
      		                      <?php
      		                      if (trim($detail->deskripsi) != '')
      		                      {
      		                        echo $detail->deskripsi;
      		                      }
      		                      else
      		                      {
      		                        echo $detail->deskripsi_usulan;
      		                      }
      		                      ?>
      		                      <?php
      		                      if (trim($detail->rencana_aksi) != '') {
      		                        ?>
      		                        <br>
      		                        <b>Uraian Rencana Aksi :</b>
      		                        <br>
      		                        <?= $detail->rencana_aksi ?>
      		                        <?php
      		                      }
      		                      ?>
      		                      <br>
      		                      <b>Nilai Tindak Lanjut :</b>
      		                      <br>
      		                      <b><i style="color: green;"><?= $detail->currency ?></i> <?= rupiah($detail->nilai) ?></b>
      													<br>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade show active" id="penetapan" role="tabpanel" aria-labelledby="penetapan-tab">
                    <div class="row">
                      <div class="col-sm-12">
                        <table class="table table-sm table-bordered">
                          <tr>
                            <td colspan="6" align="center">Penetapan Status Reviewer</td>
                          </tr>
                          <tr>
                            <td align="center" rowspan="2">Posisi</td>
                            <td align="center" colspan="4">Klasifikasi Nilai</td>
                            <td align="center" rowspan="2">Status</td>
                          </tr>
                          <tr>
                            <td align="center" width="15%">Sesuai</td>
                            <td align="center" width="15%">Belum Sesuai</td>
                            <td align="center" width="15%">Belum TL</td>
                            <td align="center" width="15%">Tidak Dapat TL</td>
                          </tr>
                          <?php
                          if ($penetapan_at)
                          {
                            ?>
                            <tr>
                              <td align="center">Anggota Tim <?php if ($pengawasan_posisi_id == 1 || $pengawasan_posisi_id == 3) { ?> <button type="button" class="btn btn-xs btn-primary duplicate-status" id="<?=$penetapan_at->sesuai * 1?>:<?=$penetapan_at->belum_sesuai * 1?>:<?=$penetapan_at->belum_tl * 1?>:<?=$penetapan_at->tidak_dapat_tl * 1?>:<?=$penetapan_at->status?>" title="Tetapkan Status Berdasarkan Penetapan Anggota Tim"><i class="fa fa-reply"></i></button> <?php } ?></td>
                              <td align="right"><?=rupiah($penetapan_at->sesuai)?></td>
                              <td align="right"><?=rupiah($penetapan_at->belum_sesuai)?></td>
                              <td align="right"><?=rupiah($penetapan_at->belum_tl)?></td>
                              <td align="right"><?=rupiah($penetapan_at->tidak_dapat_tl)?></td>
                              <td align="center" style="background: <?=getStatus($penetapan_at->status)['background']?>;color: <?=getStatus($penetapan_at->status)['color']?>;"><?=getStatus($penetapan_at->status)['status']?></td>
                            </tr>
                            <?php
                          }
                          else
                          {
                            ?>
                            <tr>
                              <td align="center">Anggota Tim</td>
                              <td align="center" colspan="5" class="fcorange"><i class="fa fa-info-circle mr-1"></i>Belum ada penetapan status</td>
                            </tr>
                            <?php
                          }
                          ?>
                          <?php
                          if ($penetapan_kt)
                          {
                            ?>
                            <tr>
                              <td align="center">Ketua Tim <?php if ($pengawasan_posisi_id == 3) { ?> <button type="button" class="btn btn-xs btn-primary duplicate-status" id="<?=$penetapan_kt->sesuai * 1?>:<?=$penetapan_kt->belum_sesuai * 1?>:<?=$penetapan_kt->belum_tl * 1?>:<?=$penetapan_kt->tidak_dapat_tl * 1?>:<?=$penetapan_kt->status?>" title="Tetapkan Status Berdasarkan Penetapan Ketua Tim"><i class="fa fa-reply"></i></button> <?php } ?></td>
                              <td align="right"><?=rupiah($penetapan_kt->sesuai)?></td>
                              <td align="right"><?=rupiah($penetapan_kt->belum_sesuai)?></td>
                              <td align="right"><?=rupiah($penetapan_kt->belum_tl)?></td>
                              <td align="right"><?=rupiah($penetapan_kt->tidak_dapat_tl)?></td>
                              <td align="center" style="background: <?=getStatus($penetapan_kt->status)['background']?>;color: <?=getStatus($penetapan_kt->status)['color']?>;"><?=getStatus($penetapan_kt->status)['status']?></td>
                            </tr>
                            <?php
                          }
                          else
                          {
                            ?>
                            <tr>
                              <td align="center">Ketua Tim</td>
                              <td align="center" colspan="5" class="fcorange"><i class="fa fa-info-circle mr-1"></i>Belum ada penetapan status</td>
                            </tr>
                            <?php
                          }
                          ?>
                          <?php
                          if ($penetapan_pt)
                          {
                            ?>
                            <tr>
                              <td align="center">Pengendali Teknis/Mutu</td>
                              <td align="right"><?=rupiah($penetapan_pt->sesuai)?></td>
                              <td align="right"><?=rupiah($penetapan_pt->belum_sesuai)?></td>
                              <td align="right"><?=rupiah($penetapan_pt->belum_tl)?></td>
                              <td align="right"><?=rupiah($penetapan_pt->tidak_dapat_tl)?></td>
                              <td align="center" style="background: <?=getStatus($penetapan_pt->status)['background']?>;color: <?=getStatus($penetapan_pt->status)['color']?>;"><?=getStatus($penetapan_pt->status)['status']?></td>
                            </tr>
                            <?php
                          }
                          else
                          {
                            ?>
                            <tr>
                              <td align="center">Pengendali Teknis/Mutu</td>
                              <td align="center" colspan="5" class="fcorange"><i class="fa fa-info-circle mr-1"></i>Belum ada penetapan status</td>
                            </tr>
                            <?php
                          }
                          ?>
                        </table>
                      </div>
                      <div class="col-sm-6">
                        <center class="mb-3">
                          <hr class="hr-dash mt-0 mb-2">
                          <h6 class="fs14"><i class="ion-social-usd mr-1 fcgreen"></i> Klasifikasi Nilai</h6>
                          <hr class="hr-dash mt-0 mb-2">
                        </center>
                        <div class="form-group row">
                          <label class="col-sm-5 col-form-label">Nilai Sesuai</label>
                          <div class="col-sm-7">
                            <input type="text" alt="integer" class="form-control form-control-sm" name="sesuai" id="sesuai" value="<?=$rincian_tl->sesuai * 1?>" placeholder="Nilai Sesuai" required>
                          </div>
                        </div>
                        <hr class="hr-dash">
                        <div class="form-group row">
                          <label class="col-sm-5 col-form-label">Nilai Belum Sesuai</label>
                          <div class="col-sm-7">
                            <input type="text" alt="integer" class="form-control form-control-sm" name="belum_sesuai" id="belum_sesuai" value="<?=$rincian_tl->belum_sesuai * 1?>" placeholder="Nilai Belum Sesuai" required>
                          </div>
                        </div>
                        <hr class="hr-dash">
                        <div class="form-group row">
                          <label class="col-sm-5 col-form-label">Nilai Belum TL</label>
                          <div class="col-sm-7">
                            <input type="text" alt="integer" class="form-control form-control-sm" name="belum_tl" id="belum_tl" value="<?=$rincian_tl->belum_tl * 1?>" placeholder="Nilai Belum TL" required>
                          </div>
                        </div>
                        <hr class="hr-dash">
                        <div class="form-group row mb-0">
                          <label class="col-sm-5 col-form-label">Nilai Tidak Dapat TL</label>
                          <div class="col-sm-7">
                            <input type="text" alt="integer" class="form-control form-control-sm" name="tidak_dapat_tl" id="tidak_dapat_tl" value="<?=$rincian_tl->tidak_dapat_tl * 1?>" placeholder="Nilai Tidak Dapat TL" required>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <div class="row">
                          <div class="col-12">
                            <center class="mb-3">
                              <hr class="hr-dash mt-0 mb-2">
                              <h6 class="fs14"><i class="fa fa-tasks mr-1 fcgreen"></i> Klasifikasi Status TL</h6>
                              <hr class="hr-dash mt-0 mb-2">
                            </center>
                          </div>
                          <div class="col-lg-12">
                            <div class="form-group row">
                              <label class="col-sm-5 col-form-label">Status Rekomendasi</label>
                              <div class="col-sm-7">
                                <?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $rincian_tl->status),'', "id='status' class='form-control form-control-sm' style='width: 100%;'")?>
                              </div>
                            </div>
                            <hr class="hr-dash">
                          </div>
                          <div class="col-lg-12">
                            <div class="form-group row">
                              <label class="col-sm-12 col-form-label">Catatan</label>
                              <div class="col-sm-12">
                                <textarea type="text" rows="6" class="form-control form-control-sm" name="catatan" id="catatan" placeholder="Masukan catatan"><?=$rincian_tl->catatan?></textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
        <input type="hidden" name="internal_id" value="<?=$detail->internal_id?>">
        <input type="hidden" name="internal_tlhp_id" value="<?=$detail->internal_tlhp_id?>">
        <input type="hidden" name="internal_tlhp_temuan_id" value="<?=$detail->internal_tlhp_temuan_id?>">
        <input type="hidden" name="internal_tlhp_rekomendasi_id" value="<?=$internal_tlhp_rekomendasi_id?>">
        <input type="hidden" name="internal_tlhp_tindaklanjut_id" value="<?=$internal_tlhp_tindaklanjut_id?>">
        <input type="hidden" name="id" value="<?=$internal_tlhp_tindaklanjut_detail_id?>">
        <input type="hidden" name="pengawasan_posisi_id" value="<?=$pengawasan_posisi_id?>">
        <input type="hidden" id="jumlah_tl" name="jumlah_tl" value="<?=COUNT($tindaklanjut)?>">
        <input type="hidden" id="tl_nilai_rekomendasi" name="tl_nilai_rekomendasi" value="<?=$header->nilai_rekomendasi * 1?>" alt="integer">
        <input type="hidden" id="tl_nilai_sesuai_rekomendasi" name="tl_nilai_sesuai_rekomendasi" value="<?=$header->sesuai * 1?>" alt="integer">
				<div class="row" style="width:100%">
					<div class="col-sm-6">
						<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
					</div>
					<div class="col-lg-6">
            <button type="button" class="btn btn-success btn-sm btn-block" id="submit" name="submit" value="submit"><img id="loading-tindaklanjut-detail-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"> <?php if ($pengawasan_posisi_id == 1 || $pengawasan_posisi_id == 4) { echo "Tetapkan Status"; } else { echo "Tetapkan Status Final"; } ?> <i class="fa fa-check"></i></button>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
  function toRp(angka){
    var rev     = parseInt(angka, 10).toString().split('').reverse().join('');
    var rev2    = '';
    for(var i = 0; i < rev.length; i++){
      rev2  += rev[i];
      if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
        rev2 += '.';
      }
    }
    return rev2.split('').reverse().join('');
  }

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
    
    $('input[type="text"]').setMask();

    $('body').on('keyup', '#sesuai', function (e) {
      e.preventDefault();
			var jumlah_tl                         = $('#jumlah_tl').val();
			var tl_nilai_rekomendasi  	 				  = $('#tl_nilai_rekomendasi').val().replace(/\./g, "") * 1;
			var tl_nilai_sesuai_rekomendasi       = $('#tl_nilai_sesuai_rekomendasi').val().replace(/\./g, "") * 1;
			var value                             = $("#sesuai").val().replace(/\./g, "") * 1;
			if (jumlah_tl > 0)
			{
				var belum_sesuai = (tl_nilai_rekomendasi - tl_nilai_sesuai_rekomendasi) - value;
			}
			else
			{
				var belum_sesuai = tl_nilai_rekomendasi - value;
			}
			$('#belum_sesuai').val(toRp(belum_sesuai));
			$('#belum_tl').val(toRp(0));
		});

    $('.duplicate-status').bind('click', function(e) {
      e.preventDefault();
      var sesuai         = $(this).attr("id").split(":")[0];
      var belum_sesuai   = $(this).attr("id").split(":")[1];
      var belum_tl       = $(this).attr("id").split(":")[2];
      var tidak_dapat_tl = $(this).attr("id").split(":")[3];
      var status         = $(this).attr("id").split(":")[4];

      $("#sesuai").val(toRp(sesuai));
      $("#belum_sesuai").val(toRp(belum_sesuai));
      $("#belum_tl").val(toRp(belum_tl));
      $("#tidak_dapat_tl").val(toRp(tidak_dapat_tl));
      $("#status").val(status).change();
    });

    $('#submit').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-manage-tindaklanjut-detail')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/internal/save_lhp_tindaklanjut_detail_penetapan/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("submit").disabled = true;
            $("#loading-tindaklanjut-detail-form").show();
					},
					success: function (dt) {
						document.getElementById("submit").disabled = false;
            $("#loading-tindaklanjut-detail-form").hide();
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
