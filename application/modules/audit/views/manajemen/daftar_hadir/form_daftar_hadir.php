<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<?php
if (!isset($ttd_nama)) $ttd_nama = '';
if (!isset($ttd_jabatan)) $ttd_jabatan = '';
if (!isset($ttd2_nama)) $ttd2_nama = '';
if (!isset($ttd2_jabatan)) $ttd2_jabatan = '';
if (!isset($default)) $default = [];
if (!isset($judul)) $judul = '';
if (!isset($start_date)) $start_date = '';
if (!isset($start_time)) $start_time = '';
if (!isset($end_date)) $end_date = '';
if (!isset($end_time)) $end_time = '';
if (!isset($lokasi_detail)) $lokasi_detail = '';
if (!isset($pelaksana_id)) $pelaksana_id = '';
if (!isset($pelaksana_bidang_id)) $pelaksana_bidang_id = '';
if (!isset($kabkota_id)) $kabkota_id = '';

$pegawai_id_selected = '';
if (!empty($ttd_nama) && isset($list_pegawai)) {
    foreach ($list_pegawai as $id => $nama) {
        if ($nama === $ttd_nama) {
            $pegawai_id_selected = $id;
            break;
        }
    }
}
?>
<?=form_open_multipart($this->uri->uri_string(), 'id="form-daftar-hadir" class="form-horizontal form-validation" ');?>
<div class="row fs14 ffRoboto">
    <div class="col-sm-12">
        <div class="form-group row mb-2 align-items-center">
            <label class="col-sm-12 mb-1">Jenis Kegiatan</label>
            <div class="col-sm-10">
                <?= form_dropdown('kategori', $list_kategori, set_value('kategori', isset($default['kategori']) ? $default['kategori'] : $detail->kategori), '', "id='kategori' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
            </div>
            <div class="col-sm-2 d-flex align-items-center">
                <div class="form-check mb-0">
                    <input type="checkbox" class="form-check-input" id="waktuCheck" name="waktuCheck">
                    <label class="form-check-label" for="waktuCheck">Waktu</label>
                </div>
            </div>
        </div>
        <div class="form-group row mb-2">
            <label class="col-sm-12 mb-1">Kategori Kegiatan</label>
            <div class="col-sm-12">
                <?= form_dropdown('kategori_kegiatan', $list_kategori_kegiatan, set_value('kategori_kegiatan', isset($default['kategori_kegiatan']) ? $default['kategori_kegiatan'] : $detail->kategori_kegiatan), '', "id='kategori_kegiatan' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
            </div>
        </div>
        <div class="form-group row mb-2">
            <label class="col-sm-12 mb-1">Nomor Surat Tugas</label>
            <div class="col-sm-12">
                <?= form_dropdown('internal_id', $list_surat_tugas, set_value('internal_id', isset($default['internal_id']) ? $default['internal_id'] : $detail->internal_id), '', "id='internal_id' class='form-control form-control-sm select2' style='width: 100%;'") ?>
            </div>
        </div>
        <div class="form-group row mb-2">
            <label class="col-sm-12 mb-1">Satuan Kerja</label>
            <div class="col-sm-12">
                <?= form_dropdown('pelaksana_id', $list_pelaksana, set_value('pelaksana_id', isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id), '', "id='pelaksana_id_form' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
            </div>
        </div>
        <div class="form-group row mb-2">
            <label class="col-sm-12 mb-1">Koordinator Pelaksana</label>
            <div class="col-sm-12">
                <?=form_dropdown('pelaksana_bidang_id',$list_pelaksana_bidang,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='pelaksana_bidang_id_form' class='form-control form-control-sm select2' style='width: 100%;' required")?>
            </div>
        </div>
        <div class="form-group row mb-2">
            <label class="col-sm-12 mb-1">Judul/Deskripsi Kegiatan</label>
            <div class="col-sm-12">
                <textarea class="form-control form-control-sm" name="judul" placeholder="Judul/Deskripsi Kegiatan" rows="5" required><?= $judul ?></textarea>
            </div>
        </div>
        <div class="form-group row mb-2">
            <label class="col-sm-12 mb-1">Kota Tujuan</label>
            <div class="col-sm-12">
                <?=form_dropdown('kabkota_id',$list_kabkota,set_value('kabkota_id',isset($default['kabkota_id']) ? $default['kabkota_id'] : $kabkota_id),'', "id='kabkota_id_form' class='form-control form-control-sm select2' style='width: 100%;' required")?>
            </div>
        </div>
        <div class="form-group row mb-2">
            <label class="col-sm-12 mb-1">Tempat Tujuan/Hotel/Kantor</label>
            <div class="col-sm-12">
                <input class="form-control form-control-sm" id="lokasi_detail" name="lokasi_detail" value="<?= $lokasi_detail ?>" placeholder="Tempat Tujuan/Hotel/Kantor" required></input>
            </div>
        </div>
        <div class="form-group row mb-2">
            <label class="col-sm-12 mb-1"><b class="fcred">*</b> Waktu Penugasan</label>
            <div class="col-sm-5 mb-3">
                <div class="input-group date" id="start_date" data-target-input="nearest">
                    <input type="text" value="<?= $start_date ?>" name="start_date" class="form-control form-control-sm datetimepicker-input start_date" data-target="#start_date" />
                    <div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-2 mb-3" style="align-self: center;">
                <center>
                    <span>s/d</span>
                </center>
            </div>
            <div class="col-sm-5 mb-3">
                <div class="input-group date" id="end_date" data-target-input="nearest">
                    <input type="text" value="<?= $end_date ?>" name="end_date" class="form-control form-control-sm datetimepicker-input end_date" data-target="#end_date" />
                    <div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-5">
                <div class="input-group date" id="start_time" data-target-input="nearest">
                    <input type="text" name="start_time" class="form-control form-control-sm datetimepicker-input" value="<?=$start_time?>" data-target="#start_time"/>
                    <div class="input-group-append" data-target="#start_time" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="far fa-clock"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-2" style="align-self: center;">
                <center>
                    <span>s/d</span>
                </center>
            </div>
            <div class="col-sm-5">
                <div class="input-group date" id="end_time" data-target-input="nearest">
                    <input type="text" name="end_time" class="form-control form-control-sm datetimepicker-input" value="<?=$end_time?>" data-target="#end_time"/>
                    <div class="input-group-append" data-target="#end_time" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="far fa-clock"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div id="ttdPegawai">
            <hr class="hr-dash mb-0">
            <h4 class="ffSystemUi fw800 mb-0 fs16 text-center py-2 bg-aliceblue">Penanda Tangan</h4>
            <hr class="hr-dash mt-0 mb-2">
        </div>
        <div class="form-group row mb-0" id="ttdPegawai1">
            <label class="col-sm-12 col-form-label mb-1">Penanda Tangan 1</label>
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-6 mb-0">
                        <?= form_dropdown('pegawai_id', $list_pegawai, set_value('pegawai_id', isset($default['pegawai_id']) ? $default['pegawai_id'] : ($pegawai_id_selected ?: $detail->pegawai_id)), '', "id='pegawai_id' class='form-control form-control-sm select2' required") ?>
                    </div>
                    <div class="col-sm-6 mb-0">
                        <input type="text" id="jabatan" name="jabatan" class="form-control form-control-sm" placeholder="Jabatan" value="<?= isset($default['jabatan']) ? $default['jabatan'] : (isset($ttd_jabatan) && !empty($ttd_jabatan) ? $ttd_jabatan : (isset($detail->jabatan) ? $detail->jabatan : '')) ?>">
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group row mb-0" id="ttdPegawai2">
            <label class="col-sm-12 col-form-label mb-1">Penanda Tangan 2</label>
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-6 mb-0">
                        <input type="text" id="pegawai_nama" name="pegawai2_nama" class="form-control form-control-sm" placeholder="Nama Penandatangan" value="<?= isset($default['pegawai2_nama']) ? $default['pegawai2_nama'] : (isset($ttd2_nama) && !empty($ttd2_nama) ? $ttd2_nama : (isset($detail->pegawai2_nama) ? $detail->pegawai2_nama : '')) ?>">
                    </div>
                    <div class="col-sm-6 mb-0">
                        <input type="text" id="jabatan_text" name="jabatan2_text" class="form-control form-control-sm" placeholder="Jabatan" value="<?= isset($default['jabatan2_text']) ? $default['jabatan2_text'] : (isset($ttd2_jabatan) && !empty($ttd2_jabatan) ? $ttd2_jabatan : (isset($detail->jabatan2_text) ? $detail->jabatan2_text : '')) ?>">
                    </div>
                </div>
            </div>
        </div>
        <?php
        if (!$detail) {
            ?>
            <hr class="hr-dash mb-0">
            <h4 class="ffSystemUi fw800 mb-0 fs16 text-center py-2 bg-aliceblue">Lampiran Daftar Hadir</h4>
            <hr class="hr-dash mt-0 mb-2">
            <div class="form-group row mb-2">
                <label class="col-sm-12 mb-1">Link Zoom</label>
                <div class="col-sm-12">
                    <textarea class="form-control form-control-sm" name="link_zoom" placeholder="Link Zoom" rows="3"><?= $detail->link_zoom ?></textarea>
                </div>
            </div>
            <div class="form-group row mb-2">
                <label class="col-sm-12 mb-1">Virtual Background</label>
                <div class="col-sm-12">
                    <div class="file-loading">
                        <input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                    </div>
                </div>
            </div>
            <div class="form-group row mb-2">
                <label class="col-sm-12 mb-1">Materi</label>
                <div class="col-sm-12">
                    <div class="file-loading">
                        <input name="files2[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
        <div class="form-group row mb-2">
            <div class="col-6 col-sm-6">
                <button type="button" class="btn btn-sm btn-block btn-default mt-4 rounded-pill px-2 form-daftar-hadir-back">Kembali</button>
            </div>
            <div class="col-6 col-sm-6">
                <input type="hidden" name="daftar_hadir_id" value="<?= $daftar_hadir_id ?>">
                <button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" name="submit" value="submit" class="btn btn-sm btn-block btn-success mt-4 rounded-pill px-2 form-daftar-hadir-save"><img class="dnone form-daftar-hadir-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<script type="text/javascript">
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
        
        $('.select2').select2();

        $('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});
        
		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#start_time').datetimepicker({
			format: 'HH:mm'
		});
		$('#end_time').datetimepicker({
			format: 'HH:mm'
		});

        $('.form-daftar-hadir-back').on('click', function(e) {
            loadDaftarHadirDetail('<?=$daftar_hadir_id?>');
        })

        $("#form-daftar-hadir").on("submit", function(e) {
			var form     = $('#form-daftar-hadir')[0];
			var data     = new FormData(form);
            var isJam = $('#waktuCheck').is(':checked') ? 1 : 0;
            data.set('waktuCheck', isJam);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/daftar_hadir_save';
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
					$('.form-daftar-hadir-loading').show(); 
					$('.form-daftar-hadir-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
                        loadDaftarHadir();
					} else {
						setTimeout(function(){ 
							$('.form-daftar-hadir-loading').hide(); 
							$('.form-daftar-hadir-save').prop('disabled', false);
						}, 200);
					}
				},
				error: function(xhr, status, error) {
                    var msg = 'Terjadi kesalahan saat menyimpan';
                    try {
                        var res = xhr.responseJSON;
                        if (res && res.msg) msg = res.msg;
                    } catch (e) {}
                    Toast.fire({ icon: 'error', title: msg + ' (' + xhr.status + ' ' + error + ')' });
                },
                complete: function() {
                    $('.form-daftar-hadir-loading').hide();
                    $('.form-daftar-hadir-save').prop('disabled', false);
                }
			});
			e.preventDefault();
		});

        checkKategori($('#kategori').val());
        $('#kategori').on('change', function() {
            var kategori = $(this).val();
            checkKategori(kategori);
        });
        
        function checkKategori(kategori) {
            if (kategori === '3' || kategori === '2') {
                $('#waktuCheck')
                    .prop('checked', true)
                    .prop('required', true)
                    .prop('disabled', true);
                $('.form-check').show();

            } else {
                $('#waktuCheck')
                    .prop('checked', false)
                    .prop('required', false)
                    .prop('disabled', true);
                $('.form-check').hide();
            }

            var $tittleTTD = $('#ttdPegawai');
            var $groupDropdown = $('#ttdPegawai1');
            var $groupText = $('#ttdPegawai2');

            var $select = $('#pegawai_id');
            var $jabatanDropdown = $('#jabatan');

            var $inputNama = $('#pegawai_nama');
            var $inputJabatanText = $('#jabatan_text');

            if (kategori === '2') {
                $groupDropdown.show();
                $select.prop('required', true);
                $select.trigger('change.select2');

                $groupText.show();
                $inputNama.prop('required', false);
                $tittleTTD.show();
            } else {
                $groupDropdown.hide();
                $select.prop('required', false).val('').trigger('change');

                $groupText.hide();
                $tittleTTD.hide();
            }
        }

        $('#internal_id').on('change', function() {
            var internal_id = $(this).val();
            
            if (internal_id) {
                var send_url = '<?php echo site_url(); ?>audit/manajemen/get_surat_tugas_detail';
                $.ajax({
                    type: "POST",
                    url: send_url,
                    data: { internal_id: internal_id },
                    dataType: 'json',
                    success: function(data) {
                        if (data.status == 'success') {
                            $('#pelaksana_id_form').val(data.pelaksana_id).trigger('change');
                            
                            $('#pelaksana_bidang_id_form').val(data.pelaksana_bidang_id).trigger('change');
                            
                            $('textarea[name="judul"]').val(data.judul);
                            
                            $('#kabkota_id_form').val(data.kabkota_id).trigger('change');
                            
                            $('#lokasi_detail').val(data.lokasi_detail);
                            
                            $('.start_date').val(data.start_date);
                            
                            $('.end_date').val(data.end_date);
                            
                            $('input[name="start_time"]').val(data.start_time);
                            
                            $('input[name="end_time"]').val(data.end_time);
                            
                            $('#nomor_surat').val(data.nomor_surat);
                        }
                    },
                });
            }
        });

        $('#pegawai_id').on('change', function() {
            var pegawai_id = $(this).val();

            if (pegawai_id) {
                jabatanManuallyChanged = false;
                
                var send_url = '<?php echo site_url(); ?>audit/manajemen/get_jabatan_by_pegawai/' + pegawai_id;
                $.ajax({
                    url: send_url ,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (!jabatanManuallyChanged) {
                            if (data && data.jabatan) {
                                $('#jabatan').val(data.jabatan);
                            } else {
                                $('#jabatan').val('Tidak ada data jabatan');
                            }
                        }
                    },
                    error: function() {
                        if (!jabatanManuallyChanged) {
                            $('#jabatan').val('Gagal memuat jabatan');
                        }
                    }
                });
            } else {
                $('#jabatan').val('');
                jabatanManuallyChanged = false;
            }
        });
	});
</script>