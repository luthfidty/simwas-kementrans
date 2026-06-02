<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<?php echo form_open($this->uri->uri_string(), 'id="form-matriks" class="form-horizontal form-validation"'); ?>
			<div class="modal-header pb-3">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-2 col-form-label">Periode Asesmen</label>
                            <div class="col-sm-3">
                                <?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $detail->tahun),'', "id='form_tahun' class='form-control select2' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-2 col-form-label">Nama Pegawai</label>
                            <div class="col-sm-6">
                                <?=form_dropdown('nip',$list_pegawai,set_value('nip',isset($default['nip']) ? $default['nip'] : $detail->nip),'', "id='form_nip' class='form-control select2' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="row">
                            <label class="col-sm-2 col-form-label">Jabatan Saat Ini</label>
                            <div class="col-sm-7">
                                <?=form_dropdown('jabatan_id',$list_jabatan,set_value('jabatan_id',isset($default['jabatan_id']) ? $default['jabatan_id'] : $detail->jabatan_id),'', "id='form_jabatan_id' class='form-control select2' style='width: 100%;' required")?>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="space-content-detail" style="max-height: 500px;overflow: auto;"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-primary waves-effect waves-light form-matriks-save" name="submit" value="submit"><img class="dnone form-matriks-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
    function loadMatriksDetail () {
        var tahun      = $('#form_tahun').val();
        var nip        = $('#form_nip').val();
        var jabatan_id = $('#form_jabatan_id').val();
        if (tahun == '') {
            alert('Pilih Periode Asesmen terlebih dahulu.');
        } else if (nip == '') {
            alert('Pilih Nama Pegawai terlebih dahulu.');
        } else {
            var send_url = '<?php echo site_url(); ?>ewai/manajemen/gap_kompetensi_matriks_detail_form';
            $.ajax({
                type: "POST",
                dataType: 'html',
                url: send_url,
                data: {
                    gap_kompetensi_id: '<?=$id?>',
                    tahun: tahun, 
                    nip: nip, 
                    jabatan_id: jabatan_id
                },
                success: function (html) {
                    $('#space-content-detail').html(html);
                }
            });
        }
    }
    
	$(document).ready(function(){
		$("#form_modal").modal('show');

        $('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

        <?php
        if ($detail) {
            ?>
            loadMatriksDetail();
            <?php
        }
        ?>

        $('#form_jabatan_id').on('change', function() {
            loadMatriksDetail();
        });
        
        $("#form-matriks").on("submit", function(e) {
			var form     = $('#form-matriks')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/manajemen/gap_kompetensi_matriks_save';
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
					$('.form-matriks-loading').show(); 
					$('.form-matriks-save').attr('disabled','disabled');
				},
				success: function (dt) {
					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
						$('.form-matriks-loading').hide(); 
                        loadDataMatriks();
						showToast(dt.msg, dt.status);
					} else {
						setTimeout(function(){ 
							$('.form-matriks-loading').hide(); 
							$('.form-matriks-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>