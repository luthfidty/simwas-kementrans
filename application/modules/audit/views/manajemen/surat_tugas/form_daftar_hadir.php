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
if (!isset($pegawai_id)) $pegawai_id = '';
if (!isset($list_pegawai_with_jabatan)) $list_pegawai_with_jabatan = [];
if (!isset($detail)) $detail = null;
?>
<?=form_open_multipart($this->uri->uri_string(), 'id="form-daftar-hadir" class="form-horizontal form-validation" ');?>
<div class="row fs14 ffRoboto">
    <div class="col-sm-12">
        <div class="form-group row mb-2">
            <label class="col-sm-12 mb-1">Jenis Kegiatan</label>
            <div class="col-sm-10">
                <?= form_dropdown('kategori', $list_kategori, set_value('kategori', isset($default['kategori']) ? $default['kategori'] : ($detail ? $detail->kategori : '')), '', "id='kategori' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
            </div>
            <div class="col-sm-2 d-flex">
                <div class="form-check mb-0">
                    <input type="checkbox" class="form-check-input" id="waktuCheck" name="waktuCheck">
                    <label class="form-check-label" for="waktuCheck">Waktu</label>
                </div>
            </div>
        </div>
        <div class="form-group row mb-2">
            <label class="col-sm-12 mb-1">Kategori Kegiatan</label>
            <div class="col-sm-12">
                <?= form_dropdown('kategori_kegiatan', $list_kategori_kegiatan, set_value('kategori_kegiatan', isset($default['kategori_kegiatan']) ? $default['kategori_kegiatan'] : ($detail ? $detail->kategori_kegiatan : '')), '', "id='kategori_kegiatan' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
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
            <h4 class="ffSystemUi fw800 mb-0 fs16 text-center py-2 bg-aliceblue" >Penanda Tangan</h4>
            <hr class="hr-dash mt-0 mb-2">
        </div>
        <div class="form-group row mb-0" id="ttdPegawai1">
            <label class="col-sm-3 col-form-label mb-1">Penanda Tangan 1</label>
            <div class="col-sm-9">
                <div class="row">
                    <div class="col-sm-6 mb-0">
                        <?= form_dropdown('pegawai_id', $list_pegawai, set_value('pegawai_id', isset($default['pegawai_id']) ? $default['pegawai_id'] : $pegawai_id), '', "id='pegawai_id' class='form-control form-control-sm select2' style='width: 100%;'") ?>
                    </div>
                    <div class="col-sm-6 mb-0">
                        <input type="text" id="jabatan" name="jabatan" class="form-control form-control-sm" placeholder="Jabatan" value="<?= isset($default['jabatan']) ? $default['jabatan'] : (isset($ttd_jabatan) && !empty($ttd_jabatan) ? $ttd_jabatan : (isset($detail->jabatan) ? $detail->jabatan : '')) ?>"/>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group row mb-0" id="ttdPegawai2">
            <label class="col-sm-3 col-form-label mb-1">Penanda Tangan 2</label>
            <div class="col-sm-9">
                <div class="row">
                    <div class="col-sm-6 mb-0">
                        <input type="text" id="pegawai_nama" name="pegawai2_nama" class="form-control form-control-sm" placeholder="Nama Penandatangan" value="<?= isset($default['pegawai2_nama']) ? $default['pegawai2_nama'] : (isset($ttd2_nama) && !empty($ttd2_nama) ? $ttd2_nama : (isset($detail->pegawai2_nama) ? $detail->pegawai2_nama : '')) ?>"/>
                    </div>
                    <div class="col-sm-6 mb-0">
                        <input type="text" id="jabatan_text" name="jabatan2_text" class="form-control form-control-sm" placeholder="Jabatan" value="<?= isset($default['jabatan2_text']) ? $default['jabatan2_text'] : (isset($ttd2_jabatan) && !empty($ttd2_jabatan) ? $ttd2_jabatan : (isset($detail->jabatan2_text) ? $detail->jabatan2_text : '')) ?>"/>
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
                <input type="hidden" name="internal_id" value="<?= $internal_id ?>">
                <button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" name="submit" value="submit" class="btn btn-sm btn-block btn-success mt-4 rounded-pill px-2 form-daftar-hadir-save"><img class="dnone form-daftar-hadir-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<script type="text/javascript">
    // Gunakan window untuk mencegah re-declaration error
    if (typeof window.pegawaiData === 'undefined') {
        window.pegawaiData = <?php 
            if (isset($list_pegawai_with_jabatan) && !empty($list_pegawai_with_jabatan)) {
                echo json_encode(array_map(function($item) {
                    return ['id' => $item->id, 'nama' => $item->nama, 'jabatan' => $item->jabatan];
                }, $list_pegawai_with_jabatan));
            } else {
                echo '[]';
            }
        ?>;
    }
    
    window.pegawaiData = <?php 
        if (isset($list_pegawai_with_jabatan) && !empty($list_pegawai_with_jabatan)) {
            echo json_encode(array_map(function($item) {
                return ['id' => $item->id, 'nama' => $item->nama, 'jabatan' => $item->jabatan];
            }, $list_pegawai_with_jabatan));
        } else {
            echo '[]';
        }
    ?>;

    function cleanupFormDaftarHadir() {
        $(document).off('change.daftarHadir');
        $('#form-daftar-hadir').off();
    }
    
    cleanupFormDaftarHadir();

    $(".file").fileinput({
        showPreview: false,
        previewFileType: "image",
        browseClass: "btn btn-default",
        browseLabel: "Browse...",
    });

    function updateJabatanFromPegawai() {
        var val = $('#pegawai_id').val();
                
        if (!val || val === '' || val === 'ALL') {
            document.getElementById('jabatan').value = '';
            return;
        }
        
        updateJabatanFromPegawaiId(val);
    }
    
    // Function baru yang menerima pegawai_id secara langsung
    function updateJabatanFromPegawaiId(pegawai_id) {
        
        if (!pegawai_id || pegawai_id === '' || pegawai_id === 'ALL') {
            document.getElementById('jabatan').value = '';
            return;
        }
        
        let found = false;
    
        // Prioritas 1: Cari di pegawaiData
        if (window.pegawaiData && window.pegawaiData.length > 0) {
            const pegawai = window.pegawaiData.find(p => p.id == pegawai_id);
            if (pegawai && pegawai.jabatan) {
                const jabatanValue = pegawai.jabatan;
                document.getElementById('jabatan').value = jabatanValue;
                $('#jabatan').trigger('change');
                found = true;
                return;
            }
        }
        
        // Prioritas 2: Fetch dari server jika belum ditemukan
        if (!found) {
            const send_url = '<?= site_url("audit/manajemen/get_jabatan_by_pegawai/") ?>' + pegawai_id;
            
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: send_url,
                success: function(data) {
                    if (data && data.jabatan) {
                        const jabatanValue = data.jabatan;
                        document.getElementById('jabatan').value = jabatanValue;
                        $('#jabatan').trigger('change');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error fetching jabatan:', error);
                }
            });
        }
    }

    function updateJabatanFromPegawai_OLD() {
        var val = $('#pegawai_id').val();
        
        
        if (!val || val === '' || val === 'ALL') {
            document.getElementById('jabatan').value = '';
            return;
        }
        
        const pegawai_id = val;
        let found = false;
    
        // Prioritas 1: Cari di pegawaiData
        if (pegawaiData && pegawaiData.length > 0) {
            const pegawai = pegawaiData.find(p => p.id == pegawai_id);
            if (pegawai && pegawai.jabatan) {
                const jabatanValue = pegawai.jabatan;
                document.getElementById('jabatan').value = jabatanValue;
                // Trigger change event untuk memastikan form aware
                $('#jabatan').trigger('change');
                found = true;
                return;
            }
        }
        
        // Prioritas 2: Fetch dari server jika belum ditemukan
        if (!found) {
            const send_url = '<?= site_url("audit/manajemen/get_jabatan_by_pegawai/") ?>' + pegawai_id;
            
            $.ajax({
                type: 'GET',
                dataType: 'json',
                url: send_url,
                success: function(data) {
                    if (data && data.jabatan) {
                        const jabatanValue = data.jabatan;
                        document.getElementById('jabatan').value = jabatanValue;
                        $('#jabatan').trigger('change');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error fetching jabatan:', error);
                }
            });
        }
    }

function updatePegawaiDisplay() {
    var $sel = $('#form-daftar-hadir #pegawai_id');
    const pegawai_id = $sel.val();
    
    if (!pegawai_id || pegawai_id === '' || pegawai_id === 'ALL') {
        return;
    }
    
    const pegawai = window.pegawaiData.find(p => p.id == pegawai_id);
    if (pegawai) {
        var optionExists = ($sel.find('option[value="' + pegawai.id + '"]').length > 0);
        if (!optionExists) {
            var newOption = new Option(pegawai.nama, pegawai.id, true, true);
            $sel.append(newOption);
        }

        $sel.find('option[value="' + pegawai.id + '"]').prop('selected', true);

        if ($sel.data('select2')) {
            $sel.select2('data', [{ id: pegawai.id, text: pegawai.nama }]);
        }

        $sel.val(pegawai.id).trigger('change.select2');
        
        var $rendered = $sel.parent().find('.select2-selection__rendered');
        if ($rendered && $rendered.length) {
            $rendered.text(pegawai.nama);
        }
    }
}

    initializeDaftarHadirForm();
    
    function initializeDaftarHadirForm() {
        const originalPegawaiId = $('#pegawai_id').val() || '';
        
        if ($('#kategori').hasClass('select2-hidden-accessible')) {
            $('#kategori').select2('destroy');
        }
        if ($('#kategori_kegiatan').hasClass('select2-hidden-accessible')) {
            $('#kategori_kegiatan').select2('destroy');
        }
        if ($('#pelaksana_id_form').hasClass('select2-hidden-accessible')) {
            $('#pelaksana_id_form').select2('destroy');
        }
        if ($('#pelaksana_bidang_id_form').hasClass('select2-hidden-accessible')) {
            $('#pelaksana_bidang_id_form').select2('destroy');
        }
        if ($('#kabkota_id_form').hasClass('select2-hidden-accessible')) {
            $('#kabkota_id_form').select2('destroy');
        }
        if ($('#pegawai_id').hasClass('select2-hidden-accessible')) {
            $('#pegawai_id').select2('destroy');
        }
        
        const Toast = Swal.mixin({
            toast: true,
            position: 'bottom-end',
            showConfirmButton: false,
            timer: 3000
        });
        
        $('.select2').select2({
            allowClear: false,
            width: '100%'
        });
        
        setTimeout(function() {
            var kategoriValue = $('#kategori').val();
            
            if (kategoriValue) {
                $('#kategori').val(kategoriValue).trigger('change');
            }
        }, 100);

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

        $('.form-daftar-hadir-back').off('click').on('click', function(e) {
            e.preventDefault();
            loadDaftarHadir('<?=$internal_id?>');
        })
        
        function resetFormState() {
            $('#ttdPegawai').show();
            $('#ttdPegawai1').show();
            $('#ttdPegawai2').show();
            $('#pegawai_id').show();
            $('.form-check').show();
        }
        
        resetFormState();
        setTimeout(function() {
            var initialKategori = $('#kategori').val();
            checkKategori(initialKategori);
            
            if (initialKategori === '2') {
                var pegawai_id = $('#pegawai_id').find('option:selected').val() || $('#pegawai_id').val();
                if (pegawai_id && pegawai_id !== '' && pegawai_id !== 'ALL') {
                    updateJabatanFromPegawaiId(pegawai_id);
                }
            }
        }, 150);
        
        $('#kategori').off('change.daftarHadir select2:select.daftarHadir').on('change.daftarHadir select2:select.daftarHadir', function() {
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
                $select.prop('required', true).attr('required', 'required');
                
                var pegawai_id = $select.find('option:selected').val() || $select.val();
                if (pegawai_id && pegawai_id !== '' && pegawai_id !== 'ALL') {
                    updateJabatanFromPegawaiId(pegawai_id);
                }

                $groupText.show();
                $inputNama.prop('required', false).removeAttr('required');
                $tittleTTD.show();
            } else {
                $groupDropdown.hide();
                $select.prop('required', false).removeAttr('required');

                $groupText.hide();
                $tittleTTD.hide();
                $('#jabatan').val('');
                $inputNama.val('').removeAttr('required');
                $inputJabatanText.val('').removeAttr('required');
            }
        }
        $("#form-daftar-hadir").off("submit").on("submit", function(e) {
			var form     = $('#form-daftar-hadir')[0];
			var data     = new FormData(form);
            var isJam = $('#waktuCheck').is(':checked') ? 1 : 0;
            data.set('waktuCheck', isJam);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/daftar_hadir_save';
			
			for (let pair of data.entries()) {
				console.log(pair[0] + ':', pair[1]);
			}
			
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
                        $('#form_modal').modal('hide');
                        loadDaftarHadir('<?=$internal_id?>');
					} else {
						setTimeout(function(){ 
							$('.form-daftar-hadir-loading').hide(); 
							$('.form-daftar-hadir-save').prop('disabled', false);;
						}, 200);
					}
				},
				error: function(xhr, status, error) {
					console.error('AJAX Error:', {
						status: xhr.status,
						statusText: xhr.statusText,
						response: xhr.responseText
					});
					Toast.fire({
						icon: 'error',
						title: 'Error: ' + xhr.status + ' ' + xhr.statusText,
						didOpen: function() {
							var respText = xhr.responseText;
							if (respText) {
								console.error('Server response:', respText);
							}
						}
					});
					setTimeout(function(){ 
						$('.form-daftar-hadir-loading').hide(); 
						$('.form-daftar-hadir-save').prop('disabled', false);;
					}, 200);
				}
			});
			e.preventDefault();
		});

        var $selPegawai = $('#form-daftar-hadir #pegawai_id');
        var $inputJabatan = $('#form-daftar-hadir #jabatan');

        $selPegawai.off('change.daftarHadirPegawai');
        $selPegawai.off('select2:select.daftarHadirPegawai');
        $selPegawai.off('select2:unselect.daftarHadirPegawai');
        $selPegawai.off('select2:opening.daftarHadirPegawai');

        $selPegawai.on('select2:select.daftarHadirPegawai', function(e) {
            
            if (e.params && e.params.data && e.params.data.id) {
                const pegawai_id = e.params.data.id;
                
                updateJabatanFromPegawaiId(pegawai_id);
            }
        });
        
        $selPegawai.on('select2:unselect.daftarHadirPegawai', function(e) {
            $inputJabatan.val('');
        });

        setTimeout(function() {
            var initial = $selPegawai.find('option:selected').val() || $selPegawai.val();
            
            
            if (!initial || initial === '' || initial === 'ALL') {
                var select2Data = $selPegawai.select2('data');
                if (select2Data && select2Data.length > 0 && select2Data[0].id) {
                    initial = select2Data[0].id;
                }
            }
            
            if (!initial || initial === '' || initial === 'ALL') {
                return;
            }
            
            updateJabatanFromPegawaiId(initial);
        }, 700);
    } 

    
</script>