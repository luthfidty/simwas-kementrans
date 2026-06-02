<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-sp2d"'); ?>
<div class="modal fade" id="form-manage-sp2d-modal">
    <div class="modal-dialog modal-md">
        <div class="modal-content ffRoboto fs14">
            <div class="modal-header">
                <h5 class="modal-title fs16 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
            </div>
            <div class="modal-body p-3">
                <div class="row">
                    <?php
                    if ($result) {
                        ?>
                        <div class="col-sm-12">
                            <div class="form-group row mb-3">
                                <label class="col-sm-12 mb-0">Daftar SP2D</label>
                                <div class="col-sm-12">
                                    <table class="table table-sm table-hover mb-0 mt-2">
                                        <?php
                                        foreach ($result as $row) {
                                            ?>
                                            <tr class="edit-sp2d" id="<?=$row->id?>|<?=$row->kategori?>|<?=$row->internal_id?>|<?=$row->kode?>|<?=$row->nomor?>|<?=$row->tanggal?>|<?=$row->satker_id?>|<?=$row->nominal * 1?>">
                                                <td><i class="fa fa-angle-double-right mr-2"></i><a <?php if ($row->file_pendukung != '') { echo 'href="'.base_url().'uploads/lampiran/espj/'.$row->file_pendukung.'" target="_blank"'; } ?> class=""><?=$row->nomor?></a></td> 
                                                <td align="center"><?=date('d/m/Y', strtotime($row->tanggal))?></td> 
                                                <td align="right"><b class="fw800 text-success">Rp <?=rupiah2($row->nominal)?></b></td> 
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </table>
                                    <div class="alert alert-default alert-dismissible mt-2 mb-0 bg-gray-light px-3 py-2">
                                        <i class="fa fa-info mr-2"></i>Silahkan klik pada baris SP2D diatas untuk mengubah data
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                    <div class="col-sm-7">
                        <div class="form-group row mb-3">
                            <label class="col-sm-12">Nomor SP2D</label>
                            <div class="col-sm-12">
                                <input type="text" id="input-nomor" name="nomor" class="form-control form-control-sm" value="" placeholder="Nomor SP2D" required>
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-sm-12">Tanggal SP2D</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="tanggal_sp2d" data-target-input="nearest">
                                    <input type="text" value="<?=date('Y-m-d')?>" name="tanggal" class="form-control form-control-sm datetimepicker-input tanggal_sp2d input-tanggal" data-target="#tanggal_sp2d" />
                                    <div class="input-group-append" data-target="#tanggal_sp2d" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <label class="col-sm-12">Pembebanan Realisasi Biaya</label>
                            <div class="col-sm-12">
                                <?= form_dropdown('satker_id', $list_satker, set_value('satker_id', isset($default['satker_id']) ? $default['satker_id'] : $satker_id), '', "id='input-sakter-id' class='form-control form-control-sm satker_id' style='width: 100%;margin-top: -5px;' required") ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="form-group row mb-3">
                            <label class="col-sm-12">Jumlah Nominal</label>
                            <div class="col-sm-12">
                                <input alt="integer" type="text" id="input-nominal" name="nominal" class="form-control form-control-sm" value="<?=rupiah2($nominal)?>" placeholder="Jumlah Nominal" required>
                            </div>
                        </div>
                        <div class="form-group row mb-3">
                            <label class="col-sm-12">Dokumen SP2D</label>
                            <div class="col-sm-12">
                                <input name="files[]" type="file" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*" style="width:-webkit-fill-available;" multiple>
                            </div>
                        </div>
                        <div class="form-group row mb-0">
                            <label class="col-sm-12">&nbsp;</label>
                            <div class="col-sm-12">
                                <input type="hidden" id="input-kategori" name="kategori" value="<?=$kategori?>" />
                                <input type="hidden" id="input-internal-id" name="internal_id" value="<?=$internal_id?>" />
                                <input type="hidden" id="input-kode" name="kode" value="<?=$kode?>" />
                                <input type="hidden" id="input-id" name="id" value="" />
                                <button type="submit" class="btn btn-sm btn-block btn-success mt-1 form-manage-sp2d-save" name="submit" value="submit" onclick="return confirm('Apakah anda yakin data SP2D sudah benar?');"><img class="dnone form-manage-sp2d-loading" src="<?php echo base_url(); ?>loading.gif">Simpan SP2D</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php echo form_close()?>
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

        $('input[type="text"]').setMask();

		$("#form-manage-sp2d-modal").modal({
			show:true,
		});

        $('#tanggal_sp2d').datetimepicker({
			format: 'Y-MM-DD'
		});

        $('.satker_id').select2({
			dropdownParent: $('#form-manage-sp2d-modal') 
		});

        $(".edit-sp2d").on("click", function (e) {
            var splitValue  = $(this).attr('id').split('|');
            var id          = splitValue[0];
            var kategori    = splitValue[1];
            var internal_id = splitValue[2];
            var kode        = splitValue[3];
            var nomor       = splitValue[4];
            var tanggal     = splitValue[5];
            var satker_id   = splitValue[6];
            var nominal     = splitValue[7];

            $('#input-id').val(id);
            $('#input-kategori').val(kategori);
            $('#input-internal-id').val(internal_id);
            $('#input-kode').val(kode);
            $('#input-nomor').val(nomor);
            $('.input-tanggal').val(tanggal);
            $('#input-sakter-id').val(satker_id).change();
            $('#input-nominal').val(toRp(nominal));
			e.preventDefault();
        });

        $("#form-manage-sp2d").on("submit", function(e) {
			var form     = $('#form-manage-sp2d')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>espj/transaksi/save_sp2d';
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
					$('.form-manage-sp2d-loading').show(); 
					$('.form-manage-sp2d-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							loadSP2D('<?=$kategori?>', '<?=$kode?>');
							$('#form-manage-sp2d-modal').modal('hide');
							$('.form-manage-sp2d-loading').hide(); 
							$('.form-manage-sp2d-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-manage-sp2d-loading').hide(); 
							$('.form-manage-sp2d-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>