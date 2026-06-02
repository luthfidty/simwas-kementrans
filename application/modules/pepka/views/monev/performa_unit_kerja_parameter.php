<div class="modal fade" id="form-parameter-modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14 ffRoboto">
			<div class="modal-header">
				<h5 class="modal-title ffSystemUi"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-parameter"'); ?>
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Tahun</label>
					<div class="col-sm-9">
						<?= form_dropdown('tahun', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun_parameter' class='form-control form-control-sm' style='width: 100%;' required") ?>
					</div>
				</div>
                <div class="form-group row">
					<label class="col-sm-3 col-form-label">Unit Kerja</label>
					<div class="col-sm-9">
						<?= form_dropdown('eselon_id', $list_unit_kerja, set_value('eselon_id', isset($default['eselon_id']) ? $default['eselon_id'] : ''), '', "id='eselon_id_parameter' class='form-control form-control-sm' style='width: 100%;' required") ?>
					</div>
				</div>
                <div class="form-group row">
					<label class="col-sm-3 col-form-label">Kategori</label>
					<div class="col-sm-9">
						<?= form_dropdown('kategori', $list_kategori, set_value('kategori', isset($default['kategori']) ? $default['kategori'] : ''), '', "id='kategori_parameter' class='form-control form-control-sm' style='width: 100%;' required") ?>
					</div>
				</div>
                <div class="form-group row">
					<label class="col-sm-3 col-form-label">Target</label>
					<div class="col-sm-9">
                        <input type="text" class="form-control form-control-sm" placeholder="Target" name="target" value="" id="target" required/>
					</div>
				</div>
                <div class="form-group row mb-0">
					<label class="col-sm-3 col-form-label">Realisasi</label>
					<div class="col-sm-9">
                        <input type="text" class="form-control form-control-sm" placeholder="Realisasi" name="realisasi" value="" id="realisasi" required/>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" id="id" value="">
				<div class="col-lg-12">
					<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success btn-sm btn-block form-parameter-save" name="submit" value="submit"><img class="dnone form-parameter-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check"></i></button>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
    function loadDetail() {
        var tahun     = $('#tahun_parameter').val();
        var eselon_id = $('#eselon_id_parameter').val();
        var kategori  = $('#kategori_parameter').val();
        $.ajax({
            type: 'post',
            url: '<?php echo site_url('pepka/monev/performa_unit_kerja_parameter_get') ?>',
            data: {
                tahun: tahun,
                eselon_id: eselon_id,
                kategori: kategori
            },
            dataType: 'json',
            success: function(dt) {
                if (dt.status == 'success') {
                    $('#id').val(dt.data.id);
                    $('#target').val(dt.data.target);
                    $('#realisasi').val(dt.data.realisasi);
                } else {
                    $('#id').val('');
                    $('#target').val('');
                    $('#realisasi').val('');
                }
            }
        });
    }

	$(document).ready(function(){
		$('#form-parameter-modal').modal('show');	

        $('#tahun_parameter').on('change', function() {
			loadDetail();
		});

        $('#eselon_id_parameter').on('change', function() {
			loadDetail();
		});

        $('#kategori_parameter').on('change', function() {
			loadDetail();
		});

        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $("#form-parameter").on("submit", function(e) {
			var form     = $('#form-parameter')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>pepka/monev/performa_unit_kerja_parameter_save';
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
					$('.form-parameter-loading').show(); 
					$('.form-parameter-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							$('#form-parameter-modal').modal('hide');
							$('.form-parameter-loading').hide(); 
							$('.form-parameter-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-parameter-loading').hide(); 
							$('.form-parameter-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>