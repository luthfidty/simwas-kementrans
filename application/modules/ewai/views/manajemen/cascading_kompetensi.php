<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jquery.orgchart.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jquery.mockjax.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/html2canvas.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jspdf.umd.min.js"></script>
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
                    data-bs-target="#list-mapping"
                    aria-controls="list-mapping"
                    aria-selected="true">
                    Mapping
                </button>
                </li>
                <li class="nav-item">
                <button
                    type="button"
                    class="nav-link"
                    role="tab"
                    data-bs-toggle="tab"
                    data-bs-target="#list-cascading"
                    aria-controls="list-cascading"
                    aria-selected="false">
                    Cascading
                </button>
                </li>
            </ul>
            <div class="tab-content shadow-none border">
                <div class="tab-pane fade show active" id="list-mapping" role="tabpanel">
                    <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter"'); ?>
                    <div class="row">
                        <div class="col-md-2">
                            <label for="tanggal_awal">Tanggal Awal</label>
                            <input type="text" name="tanggal_awal" id="tanggal_awal" class="form-control tanggal_awal" value="<?=$tanggal_awal?>" name="tanggal_awal"/>
                        </div>
                        <div class="col-md-2">
                            <label for="tanggal_akhir">Tanggal Akhir</label>
                            <input type="text" name="tanggal_akhir" id="tanggal_akhir" class="form-control tanggal_akhir" value="<?=$tanggal_akhir?>" name="tanggal_akhir"/>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>Pegawai</label>
                                <?=form_dropdown('nip',$list_pegawai,set_value('nip',isset($default['nip']) ? $default['nip'] : $nip),'', "id='nip' class='form-control select2' style='width: 100%;'")?>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>Satuan Kerja</label>
                                <?=form_dropdown('satker',$list_satker,set_value('satker',isset($default['satker']) ? $default['satker'] : $satker),'', "id='satker' class='form-control select2' style='width: 100%;'")?>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>Kategori Kompetensi</label>
                                <?=form_dropdown('kompetensi',$list_kompetensi,set_value('kompetensi',isset($default['kompetensi']) ? $default['kompetensi'] : $kompetensi),'', "id='kompetensi' class='form-control select2' style='width: 100%;'")?>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>Status Mapping</label>
                                <?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control select2' style='width: 100%;'")?>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <input type="hidden" name="kategori" value="ALL"/>
                            <button type="submit" class="btn btn-primary btn-md" name="cari" value="cari" style="width:100%;"><img id="loading-form-filter" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Cari</button>
                        </div>
                    </div>
                    <?php echo form_close()?>
                    <div id="space-mapping-content"></div>
                </div>
                <div class="tab-pane fade" id="list-cascading" role="tabpanel">
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group mb-0 row">
                                <label class="col-sm-12 col-form-label">Tahun</label>
                                <div class="col-sm-12">
                                    <?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control'")?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group mb-0 row">
                                <label class="col-sm-12 col-form-label">&nbsp;</label>
                                <div class="col-sm-12">
                                    <button class="btn btn-outline-secondary btn-block m-0 w-100 action-search"><i class="mdi mdi-filter"></i> Cari</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group mb-0 row">
                                <label class="col-sm-12 col-form-label"></label>
                                <div class="col-sm-12">
                                    <button class="btn btn-primary btn-block m-0 w-100 action-manage-kategori"><i class="mdi mdi-plus"></i> Kategori</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group mb-0 row">
                                <label class="col-sm-12 col-form-label"></label>
                                <div class="col-sm-12">
                                    <button class="btn btn-primary btn-block m-0 w-100 action-manage-subkategori"><i class="mdi mdi-plus"></i> Sub Kategori</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group mb-0 row">
                                <label class="col-sm-12 col-form-label"></label>
                                <div class="col-sm-12">
                                    <button class="btn btn-primary btn-block m-0 w-100 action-manage-jenis"><i class="mdi mdi-plus"></i> Jenis</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group mb-0 row">
                                <label class="col-sm-12 col-form-label"></label>
                                <div class="col-sm-12">
                                    <button class="btn btn-primary btn-block m-0 w-100 action-manage-subjenis"><i class="mdi mdi-plus"></i> Sub Jenis</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group mb-0 row">
                                <label class="col-sm-12 col-form-label"></label>
                                <div class="col-sm-12">
                                    <button class="btn btn-primary btn-block m-0 w-100 action-manage-kompetensi"><i class="mdi mdi-plus"></i> Kompetensi</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="space-list-content"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="activator"></div>
<script type="text/javascript">
    var tanggal_awal  = document.querySelector("#tanggal_awal");
	var tanggal_akhir = document.querySelector("#tanggal_akhir");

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

    function loadDataMapping() {
		var form = $('#form-filter')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: '<?php echo site_url();?>ewai/manajemen/cascading_kompetensi_mapping',
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			success: function (html) {
				$("#space-mapping-content").html(html);
			}
		});
	}

    function loadFormCascadingKategori(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/cascading_kategori_form',
			data: {id: id},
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

    function loadFormCascadingSubKategori(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/cascading_subkategori_form',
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

    function loadFormCascadingJenis(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/cascading_jenis_form',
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

    function loadFormCascadingSubJenis(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/cascading_subjenis_form',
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

    function loadFormCascadingKompetensi(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/cascading_kompetensi_form',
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
    
    function deleteCascadingKategori(id) {
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>ewai/manajemen/cascading_kategori_delete',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function (dt) {
                    loadDataCascading();
                    showToast(dt.msg, dt.status);
                }
            })
        }
    }

    function deleteCascadingSubKategori(id) {
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>ewai/manajemen/cascading_subkategori_delete',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function (dt) {
                    loadDataCascading();
                    showToast(dt.msg, dt.status);
                }
            })
        }
    }

    function deleteCascadingJenis(id) {
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>ewai/manajemen/cascading_jenis_delete',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function (dt) {
                    loadDataCascading();
                    showToast(dt.msg, dt.status);
                }
            })
        }
    }

    function deleteCascadingSubJenis(id) {
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>ewai/manajemen/cascading_subjenis_delete',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function (dt) {
                    loadDataCascading();
                    showToast(dt.msg, dt.status);
                }
            })
        }
    }

    function deleteCascadingKompetensi(id) {
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>ewai/manajemen/cascading_kompetensi_delete',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function (dt) {
                    loadDataCascading();
                    showToast(dt.msg, dt.status);
                }
            })
        }
    }

    function loadDataCascading() {
        var tahun = $('#tahun').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/cascading_kompetensi_list',
			data: {
                tahun: tahun,
            },
            dataType: 'html',
            beforeSend: function() {
				// loadTablePlaceholder('space-list-content');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-list-content').html(data);
				}, 500);
			}
        });
    }

    $(document).ready(function () {
        loadDataCascading();
        loadDataMapping();

		$('.select2').select2();

        tanggal_awal.flatpickr({
			monthSelectorType: "static",
		});

		tanggal_akhir.flatpickr({
			monthSelectorType: "static",
		});

        $("#form-filter").on("submit", function (e) {
			e.preventDefault();
			loadDataMapping();
		});

        $('body').on('click', '.action-manage-kategori', function() {
            var id = $(this).attr('id');
            loadFormCascadingKategori(id);
        });

        $('body').on('click', '.action-manage-subkategori', function() {
            var id = $(this).attr('id');
            loadFormCascadingSubKategori(id);
        });

        $('body').on('click', '.action-manage-jenis', function() {
            var id = $(this).attr('id');
            loadFormCascadingJenis(id);
        });

        $('body').on('click', '.action-manage-subjenis', function() {
            var id = $(this).attr('id');
            loadFormCascadingSubJenis(id);
        });

        $('body').on('click', '.action-manage-kompetensi', function() {
            var id = $(this).attr('id');
            loadFormCascadingKompetensi(id);
        });

        $('body').on('click', '.action-delete-kategori', function() {
            var id = $(this).attr('id');
            deleteCascadingKategori(id);
        });

        $('body').on('click', '.action-delete-subkategori', function() {
            var id = $(this).attr('id');
            deleteCascadingSubKategori(id);
        });

        $('body').on('click', '.action-delete-jenis', function() {
            var id = $(this).attr('id');
            deleteCascadingJenis(id);
        });

        $('body').on('click', '.action-delete-subjenis', function() {
            var id = $(this).attr('id');
            deleteCascadingSubJenis(id);
        });

        $('body').on('click', '.action-delete-kompetensi', function() {
            var id = $(this).attr('id');
            deleteCascadingKompetensi(id);
        });

        $('body').on('click', '.action-search', function() {
            loadDataCascading();
        });
    });
</script>