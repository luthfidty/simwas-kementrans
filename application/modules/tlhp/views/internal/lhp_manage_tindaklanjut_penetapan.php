<?php
function getStatus($status)
{
  if ($status == 1)
  {
    $data['status']     = 'Sesuai';
    $data['background'] = 'green';
    $data['color']      = 'white';
  }
  else if ($status == 2)
  {
    $data['status']     = 'Belum Sesuai';
    $data['background'] = 'orange';
    $data['color']      = 'black';
  }
  else if ($status == 3)
  {
    $data['status']     = 'Belum Di Tindakanjuti';
    $data['background'] = 'gray';
    $data['color']      = 'white';
  }
  else if ($status == 4)
  {
    $data['status']     = 'Tidak Dapat Di Tindaklanjuti';
    $data['background'] = 'red';
    $data['color']      = 'white';
  }
  else
  {
    $data['status']     = 'Belum Di Tindakanjuti';
    $data['background'] = 'gray';
    $data['color']      = 'white';
  }

  return $data;
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-tindaklanjut"'); ?>
			<div class="modal-body">
				<div class="form-group row">
          <div class="col-sm-12">
            <div class="row">
              <div class="col-sm-6">
                <table align="center" class="table table-bordered table-sm fs14">
                  <tr class="fw800" style="background: #dee2e6;">
                    <td colspan="4" align="center">Saldo Tindak Lanjut / Data Tindak Lanjut Sebelumnya</td>
                  </tr>
                  <tr class="fw800">
                    <td colspan="4" align="center"><b class="fcred" style="font-size: xx-large;">Rp. <?=rupiah($header->nilai_rekomendasi - ($header->sesuai + $header->tidak_dapat_tl))?></b></td>
                  </tr>
                  <?php
                  $total_nilai_tl = 0;
                  $no_tl_summary = 1;
                  foreach ($summary as $row_summary)
                  {
                    if ($row_summary->status == 5 || $row_summary->internal_tlhp_ba_status == 1)
                    {
                      $color_tl = 'green';
                    }
                    else
                    {
                      $color_tl = 'orange';
                    }
                    $total_nilai_tl += $row_summary->sesuai + $row_summary->tidak_dapat_tl;
                    ?>
                    <tr>
                      <td valign="top" width="1%" align="center"><?=$no_tl_summary++?>.</td>
                      <td valign="top"><?=tanggal($row_summary->tanggal)?></td>
                      <td valign="top" align="center" width="auto"><span class="badge" style="background: <?=getStatus($row_summary->status_tl)['background']?>;color: <?=getStatus($row_summary->status_tl)['color']?>;"><?=getStatus($row_summary->status_tl)['status']?></span></td>
                      <td align="right" valign="top" class="fcgreen" style="font-style: italic;color:<?=$color_tl?>;">Rp. <?=rupiah($row_summary->sesuai + $row_summary->tidak_dapat_tl)?></td>
                    </tr>
                    <?php
                  }
                  ?>
                  <tr class="fw800">
                    <td valign="top" colspan="3" align="center">Total Nilai TL</td>
                    <td align="right" valign="top">Rp. <?=rupiah($total_nilai_tl)?></td>
                  </tr>
                </table>
              </div>
              <div class="col-sm-6">
                <table align="center" class="table table-bordered table-sm fs14">
                  <tr class="fw800" style="background: #dee2e6;">
                    <td colspan="5" align="center">Penetapan Status Tindak Lanjut Saat Ini</td>
                  </tr>
                  <tr>
                    <td>Penetapan Status</td>
                    <td width="1%">:</td>
                    <td><span class="badge" style="background: <?=getStatus($header->status)['background']?>;color: <?=getStatus($header->status)['color']?>;"><?=getStatus($header->status)['status']?></span></td>
                  </tr>
                  <tr>
                    <td>Nilai Sesuai</td>
                    <td width="1%">:</td>
                    <td><?=rupiah($header->sesuai)?></td>
                  </tr>
                  <tr>
                    <td>Nilai Belum Sesuai</td>
                    <td width="1%">:</td>
                    <td><?=rupiah($header->belum_sesuai)?></td>
                  </tr>
                  <tr>
                    <td>Nilai Belum TL</td>
                    <td width="1%">:</td>
                    <td><?=rupiah($header->belum_tl)?></td>
                  </tr>
                  <tr>
                    <td>Nilai Tidak Dapat TL</td>
                    <td width="1%">:</td>
                    <td><?=rupiah($header->tidak_dapat_tl)?></td>
                  </tr>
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
              </div>
              <div class="col-sm-6">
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
                      <?=form_dropdown('status_tl',$list_status,set_value('status_tl',isset($default['status_tl']) ? $default['status_tl'] : $detail->status_tl),'', "id='status_tl' class='form-control form-control-sm' style='width: 100%;'")?>
                    </div>
                  </div>
                  <hr class="hr-dash mb-2">
                </div>
                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-sm-12 col-form-label">Lampiran Pendukung</label>
                    <div class="col-sm-12">
                      <div class="file-loading">
                        <input name="lampiran_verifikator[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                      </div>
                    </div>
                  </div>
                  <hr class="hr-dash mb-2">
                </div>
                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-sm-12 col-form-label">Catatan APIP</label>
                    <div class="col-sm-12">
                      <textarea type="text" rows="6" class="form-control form-control-sm" name="catatan_apip" id="catatan_apip" placeholder="Masukan catatan APIP"><?=$detail->catatan_apip?></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
        <input type="hidden" name="internal_tlhp_rekomendasi_id" value="<?=$internal_tlhp_rekomendasi_id?>">
        <input type="hidden" name="internal_tlhp_tindaklanjut_id" value="<?=$internal_tlhp_tindaklanjut_id?>">
        <input type="hidden" id="jumlah_tl" name="jumlah_tl" value="<?=COUNT($tindaklanjut)?>">
        <input type="hidden" id="tl_nilai_rekomendasi" name="tl_nilai_rekomendasi" value="<?=$header->nilai_rekomendasi * 1?>" alt="integer">
        <input type="hidden" id="tl_nilai_sesuai_rekomendasi" name="tl_nilai_sesuai_rekomendasi" value="<?=$header->sesuai * 1?>" alt="integer">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
						</div>
						<div class="col-lg-6">
              <button type="button" class="btn btn-success btn-sm btn-block" id="submit" name="submit" value="submit"><img id="loading-tindaklanjut-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Tetapkan Status APIP <i class="fa fa-check"></i></button>
						</div>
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

  $(".file").fileinput({
      showPreview: false,
      previewFileType: "image",
      browseClass: "btn btn-default",
      browseLabel: "Browse...",
  });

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
					url: "<?php echo site_url('/tlhp/internal/save_lhp_tindaklanjut_penetapan/') ?>",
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
