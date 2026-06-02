<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>

<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-rekomendasi"'); ?>
			<div class="modal-body">
        <div class="form-group row mb-0">
          <label class="col-sm-12 col-form-label"><b class="fcred">*</b> Temuan Pemeriksaan</label>
          <div class="col-sm-12">
            <?=str_replace(array("\r", "\n"),'',form_dropdown('internal_tlhp_temuan_id',$list_temuan,$detail->internal_tlhp_temuan_id,'', "class='form-control form-control-sm select2' style='width:100%;' required"))?>
          </div>
				</div>
        <div class="form-group row mb-0">
          <label class="col-sm-12 col-form-label"><b class="fcred">*</b> Satuan Kerja</label>
          <div class="col-sm-12">
            <?=str_replace(array("\r", "\n"),'',form_dropdown('satker_id',$list_satker,$detail->satker_id,'', "class='form-control form-control-sm select2' style='width:100%;' required"))?>
          </div>
				</div>
				<div class="form-group row mb-0">
          <div class="col-sm-2">
            <div class="row">
              <label class="col-sm-12 col-form-label"><b class="fcred">*</b> Nomor Rekomendasi</label>
              <div class="col-sm-12">
                <input type="text" class="form-control form-control-sm" name="nomor" value="<?=$detail->nomor?>" placeholder="Masukan nomor rekomendasi">
    					</div>
            </div>
          </div>
          <div class="col-sm-10">
            <div class="row">
							<div class="col-sm-12">
								<div class="row">
									<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Deskripsi Rekomendasi</label>
		    					<div class="col-sm-12">
		                <textarea type="text" rows="3" class="form-control form-control-sm textarea" name="rekomendasi_deskripsi"  placeholder="Isian deskripsi rekomendasi" required><?=$detail->rekomendasi_deskripsi?></textarea>
		              </div>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="row">
									<label class="col-sm-12 col-form-label">Kode Rekomendasi</label>
		    					<div class="col-sm-12">
										<?= form_dropdown('kode_kelompok', $list_kelompok, set_value('kode_kelompok', isset($default['kode_kelompok']) ? $default['kode_kelompok'] : $detail->kode_kelompok), '', "id='kode_kelompok' class='form-control form-control-sm select2' style='width: 100%;'") ?>
		              </div>
								</div>
							</div>
            </div>
					</div>
				</div>
        <div class="form-group row mb-0">
          <div class="col-sm-8">
            <div class="row">
              <label class="col-sm-12 col-form-label">Penanggung Jawab / Pimpinan</label>
    					<div class="col-sm-12">
                <input type="text" class="form-control form-control-sm" name="pic" value="<?=$detail->pic?>" placeholder="Isian penanggung jawab / pimpianan">
              </div>
            </div>
					</div>
          <div class="col-sm-4">
            <div class="row">
              <label class="col-sm-12 col-form-label">Tanggal Batas Akhir</label>
              <div class="col-sm-12">
                <div class="input-group date" id="tanggal_target" data-target-input="nearest">
                  <input type="text" value="<?=$tanggal_target?>" name="tanggal_target" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_target" />
                  <div class="input-group-append" data-target="#tanggal_target" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
				</div>
        <div class="form-group row mb-0">
          <div class="col-sm-4">
            <div class="row">
              <label class="col-sm-12 col-form-label"><b class="fcred">*</b> Nilai Rekomendasi</label>
    					<div class="col-sm-12">
                <input type="text" alt="integer" class="form-control form-control-sm" name="nilai" id="nilai" value="<?=$detail->nilai * 1?>" placeholder="Masukan nilai rekomendasi">
              </div>
            </div>
					</div>
          <div class="col-sm-4">
            <div class="row">
              <label class="col-sm-12 col-form-label">Nilai TGR</label>
              <div class="col-sm-12">
                <input type="text" alt="integer" class="form-control form-control-sm" name="nilai_tgr" id="nilai_tgr" value="<?=$detail->nilai_tgr * 1?>" placeholder="Isian nilai TGR">
              </div>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="row">
              <label class="col-sm-12 col-form-label">Nilai Non TGR / Setor / Pengembalian</label>
              <div class="col-sm-12">
                <input type="text" alt="integer" class="form-control form-control-sm" name="nilai_nontgr" id="nilai_nontgr" value="<?=$detail->nilai_nontgr * 1?>" placeholder="Isian nilai Non TGR / Setor / Pengembalian">
              </div>
            </div>
          </div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
        <input type="hidden" name="id" value="<?=$id?>">
				<input type="hidden" name="internal_tlhp_id" value="<?=$internal_tlhp_id?>">
				<input type="hidden" name="internal_id" value="<?=$header->internal_id?>">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
						</div>
						<div class="col-lg-6">
              <button type="button" class="btn btn-success btn-sm btn-block" id="submit" name="submit" value="submit"><img id="loading-temuan-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check"></i></button>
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

    $('#tanggal_target').datetimepicker({
			format: 'Y-MM-DD'
		});

    tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function (editor) {
				editor.on('change', function () {
					editor.save();
				});
			}
		});

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

    $('input[type="text"]').setMask();
    $('#submit').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-manage-rekomendasi')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/internal/save_lhp_rekomendasi/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("submit").disabled = true;
            $("#loading-rekomendasi-form").show();
					},
					success: function (dt) {
						document.getElementById("submit").disabled = false;
            $("#loading-rekomendasi-form").hide();
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
            loadRekomendasi('ALL');
					}
				});
			}
		});
	});
</script>
