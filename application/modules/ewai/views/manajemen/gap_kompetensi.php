<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-more.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/themes/adaptive.js"></script>
<style type="text/css">
	.dnone {
		display: none;
	}
	.bg-aliceblue {
		background: aliceblue;
	}
	dl, ol, ul {
		margin-top: 0;
		margin-bottom: 0;
		padding-left: 15px;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	.cpointer {
		cursor: pointer;
	}
    .tvalign {
		vertical-align: middle !important;
    }
    .img-circle-sm {
		width: 35px;height: 35px;border-radius: 10px;
	}
    .card-body.p-0 .table tbody>tr>td:first-of-type, .card-body.p-0 .table tbody>tr>th:first-of-type, .card-body.p-0 .table thead>tr>td:first-of-type, .card-body.p-0 .table thead>tr>th:first-of-type {
        padding-left: .3rem;
    }
    .card-body.p-0 .table tbody>tr>td:last-of-type, .card-body.p-0 .table tbody>tr>th:last-of-type, .card-body.p-0 .table thead>tr>td:last-of-type, .card-body.p-0 .table thead>tr>th:last-of-type {
        padding-right: .3rem;
    }
    .flatpickr-wrapper {
        width: 100% !important;
    }
</style>
<div class="row mb-3">
    <div class="col-md-12">
        <div class="nav-align-top nav-tabs-shadow">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                <button
                    type="button"
                    class="nav-link active"
                    role="tab"
                    data-bs-toggle="tab"
                    data-bs-target="#list-matriks"
                    aria-controls="list-matriks"
                    aria-selected="true">
                    Matriks
                </button>
                </li>
                <li class="nav-item">
                <button
                    type="button"
                    class="nav-link"
                    role="tab"
                    data-bs-toggle="tab"
                    data-bs-target="#list-parameter"
                    aria-controls="list-parameter"
                    aria-selected="false">
                    Parameter
                </button>
                </li>
                <li class="nav-item">
                <button
                    type="button"
                    class="nav-link"
                    role="tab"
                    data-bs-toggle="tab"
                    data-bs-target="#list-saran"
                    aria-controls="list-saran"
                    aria-selected="false">
                    Saran Pengembangan
                </button>
                </li>
            </ul>
            <div class="tab-content shadow-none border">
                <div class="tab-pane fade show active" id="list-matriks" role="tabpanel">
                    <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter"'); ?>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <div class="form-group mb-0 row">
                                <div class="col-sm-12">
                                    <button type="button" class="btn btn-primary btn-block m-0 w-100 manage-matriks"><i class="fa fa-plus me-2"></i>Tambah Matriks</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-9">
                            <div class="form-group mb-0 row float-end">
                                <div class="col-sm-12">
                                    <?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control'")?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php echo form_close()?>
                    <div id="space-matriks-content" style="overflow: auto;"></div>
                </div>
                <div class="tab-pane fade" id="list-parameter" role="tabpanel">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group mb-0 row">
                                <div class="col-sm-12">
                                    <button type="button" class="btn btn-primary btn-block m-0 w-100 manage-kelompok"><i class="fa fa-plus me-2"></i>Tambah Kelompok</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-0 row">
                                <div class="col-sm-12">
                                    <button type="button" class="btn btn-primary btn-block m-0 w-100 manage-subkelompok"><i class="fa fa-plus me-2"></i>Tambah Sub Kelompok</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="space-parameter-content"></div>
                </div>
                <div class="tab-pane fade" id="list-saran" role="tabpanel">
                    <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter-saran"'); ?>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <div class="form-group mb-0 row">
                                <div class="col-sm-12">
                                    <button type="button" class="btn btn-primary btn-block m-0 w-100 manage-saran"><i class="fa fa-plus me-2"></i>Tambah Saran Pengembangan</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-0 row w-100">
                                <div class="col-sm-12">
                                    <?=form_dropdown('kategori',$list_kategori,set_value('kategori',isset($default['kategori']) ? $default['kategori'] : $kategori),'', "id='kategori' class='form-control'")?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-0 row w-100">
                                <div class="col-sm-12">
                                    <?=form_dropdown('satker',$list_satker,set_value('satker',isset($default['satker']) ? $default['satker'] : $satker),'', "id='satker' class='form-control'")?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php echo form_close()?>
                    <div id="space-saran-content"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="activator"></div>
<script type="text/javascript">
    function loadTablePlaceholder(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-none m-0 p-0">';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

		$("#"+id_content+"").html(loading);
	}

    function loadDataMatriks() {
		var form = $('#form-filter')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_matriks',
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			success: function (html) {
				$("#space-matriks-content").html(html);
			}
		});
	}

    function loadDataParameter() {
        var tahun = $('#tahun').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_parameter',
			data: {
                tahun: tahun,
            },
            dataType: 'html',
			success: function (data) {
				setTimeout(function(){
					$('#space-parameter-content').html(data);
				}, 500);
			}
        });
    }

    function loadDataSaran() {
        var form = $('#form-filter-saran')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_saran',
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			success: function (html) {
				$("#space-saran-content").html(html);
			}
		});
    }

    function loadFormKelompokKompetensi(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_kelompok_form',
			data: {
                id: id,
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function loadFormSubKelompokKompetensi(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_subkelompok_form',
			data: {
                id: id,
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function loadFormSaranKompetensi(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_saran_form',
			data: {
                id: id,
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function deleteKelompokKompetensi(id) {
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_kelompok_delete',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function (dt) {
                    loadDataParameter();
                    showToast(dt.msg, dt.status);
                }
            })
        }
    }

    function deleteSubKelompokKompetensi(id) {
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_subkelompok_delete',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function (dt) {
                    loadDataParameter();
                    showToast(dt.msg, dt.status);
                }
            })
        }
    }

    function deleteSaranKompetensi(id) {
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_saran_delete',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function (dt) {
                    loadDataSaran();
                    showToast(dt.msg, dt.status);
                }
            })
        }
    }

    function deleteMatriksKompetensi(id) {
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_matriks_delete',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function (dt) {
                    loadDataMatriks();
                    showToast(dt.msg, dt.status);
                }
            })
        }
    }

    function loadFormMatriksKompetensi(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_matriks_form',
			data: {
                id: id,
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function loadDetailMatriksKompetensi(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/gap_kompetensi_matriks_detail',
			data: {
                gap_kompetensi_id: id,
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    $(document).ready(function () {
        loadDataMatriks();
        loadDataParameter();
        loadDataSaran();

        $('body').on('click', '.manage-kelompok', function() {
            var id = $(this).attr('id');
            loadFormKelompokKompetensi(id);
        });

        $('body').on('click', '.delete-kelompok', function() {
            var id = $(this).attr('id');
            deleteKelompokKompetensi(id);
        });

        $('body').on('click', '.manage-subkelompok', function() {
            var id = $(this).attr('id');
            loadFormSubKelompokKompetensi(id);
        });

        $('body').on('click', '.delete-subkelompok', function() {
            var id = $(this).attr('id');
            deleteSubKelompokKompetensi(id);
        });

        $('body').on('click', '.manage-matriks', function() {
            var id = $(this).attr('id');
            loadFormMatriksKompetensi(id);
        });

        $('body').on('click', '.detail-matriks', function() {
            var id = $(this).attr('id');
            loadDetailMatriksKompetensi(id);
        });

        $('body').on('click', '.delete-matriks', function() {
            var id = $(this).attr('id');
            deleteMatriksKompetensi(id);
        });

        $('body').on('click', '.manage-saran', function() {
            var id = $(this).attr('id');
            loadFormSaranKompetensi(id);
        });

        $('body').on('click', '.delete-saran', function() {
            var id = $(this).attr('id');
            deleteSaranKompetensi(id);
        });

        $('#tahun').on('change', function() {
            loadDataMatriks();
        });

        $('#kategori').on('change', function() {
            loadDataSaran();
        });

        $('#satker').on('change', function() {
            loadDataSaran();
        });
    });
</script>