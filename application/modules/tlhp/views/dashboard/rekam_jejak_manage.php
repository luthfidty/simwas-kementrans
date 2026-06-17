
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<style type="text/css">
    .main-sidebar {
        position: fixed !important;
        height: 100vh !important;
        overflow-y: auto !important;
    }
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
    .item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9, 30, 66, .04);
		margin-right: 15px;
		font-family: sans-serif;
	}
    .products-list .product-info {
        margin-left: 130px;
    }
    .products-list .product-title {
        font-weight: 400;
    }
    table.dataTable {
        margin-bottom: 0px !important;
    }
</style>

<style type="text/css">
	/* ======= CUSTOM STYLING KHUSUS REKAM JEJAK MANAGE ======= */
	.dnone { display: none; }
	.bg-aliceblue { background: aliceblue; }
	dl, ol, ul { margin-top: 0; margin-bottom: 0; padding-left: 15px; }
	p { margin-top: 0; margin-bottom: 0; }
	.cpointer { cursor: pointer; }
	.tvalign { vertical-align: middle !important; }
	.img-circle-sm { width: 35px;height: 35px;border-radius: 10px; }
	.card-body.p-0 .table tbody>tr>td:first-of-type, .card-body.p-0 .table tbody>tr>th:first-of-type, .card-body.p-0 .table thead>tr>td:first-of-type, .card-body.p-0 .table thead>tr>th:first-of-type { padding-left: .3rem; }
	.card-body.p-0 .table tbody>tr>td:last-of-type, .card-body.p-0 .table tbody>tr>th:last-of-type, .card-body.p-0 .table thead>tr>td:last-of-type, .card-body.p-0 .table thead>tr>th:last-of-type { padding-right: .3rem; }
	.item-attachment-label { padding: 0; line-height: 70px; width: 115px; height: 70px; text-align: -webkit-center; font-weight: 800; font-size: 20px; color: #5e6c84; background: rgba(9, 30, 66, .04); margin-right: 15px; font-family: sans-serif; }
	.products-list .product-info { margin-left: 130px; }
	.products-list .product-title { font-weight: 400; }
	table.dataTable { margin-bottom: 0px !important; }

	/* ======= MODERNISASI UI & ANIMASI (DARI SEKRETARIAT) ======= */
	::-webkit-scrollbar { width: 8px; height: 8px; }
	::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
	::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
	::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

	.card-outline-tabs { border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border-radius: 12px; }
	.card-primary.card-outline-tabs>.card-header a.active { border-top: 4px solid #17a2b8; border-radius: 10px 10px 0 0; }
	.nav-tabs .nav-link { font-weight: 700; letter-spacing: 0.5px; padding: 12px 25px; transition: all 0.3s ease; }
	.nav-tabs .nav-link.active { color: #17a2b8 !important; background-color: #fff; }
	.nav-tabs .nav-link:hover:not(.active) { color: #17a2b8; background: #f8f9fa; border-radius: 10px 10px 0 0; }

	.btn-group { margin-bottom: 8px !important; box-shadow: 0 2px 6px rgba(0,0,0,0.03); border-radius: 8px; }
	.btn-group .btn { border: 1px solid #f1f1f1; background: #fff; transition: all 0.2s ease; border-radius: 8px !important; }
	.btn-group .btn:hover { background: #f8f9fa; transform: translateX(4px); border-color: #17a2b8; color: #17a2b8; }
	
	.table { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: none; }
	.table thead tr:first-child td { background: linear-gradient(135deg, #17a2b8, #117a8b) !important; color: white; border: none; font-weight: 600; letter-spacing: 0.5px; }
	.table thead tr:nth-child(2) td { background: #e0f3f6 !important; font-weight: 800; border-color: #bee5eb !important; color: #0c5460; }
	.table tbody tr { transition: background 0.2s; }
	.table tbody tr:hover { background-color: #f1f8fa !important; }
</style>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
        <div class="row">
            <div class="col-sm-3">
                <div class="card shadow-none border">
                    <div class="card-header">
						<h3 class="card-title fs14"><i class="fas fa-user mr-2"></i> Master Pegawai Rekam Jejak</h3>
                        <div class="card-tools">
							<button type="button" class="btn btn-tool btn-default manage-master"><i class="fas fa-plus"></i></button>
						</div>
					</div>
                    <div class="card-body p-0">
                        <div class="p-2">
                            <?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, $row->pegawai_id, '', "class='form-control form-control-sm select2 change-pegawai' style='width:100%;'")) ?>
                        </div>
                        <div id="space-list-master" style="max-height: 700px;overflow: auto;"></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-9">
                <h5 class="ffSystemUi fw800"><i class="fa fa-angle-double-right mr-1"></i><?=$toolbar_title?></h5>
                <div class="card shadow-none border card-primary card-outline card-outline-tabs">
                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="all-tab" data-toggle="pill" href="#all" role="tab" aria-controls="all" aria-selected="true">Data Rekam Jejak Pegawai</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="catatan-tab" data-toggle="pill" href="#catatan" role="tab" aria-controls="catatan" aria-selected="false">Catatan APIP</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="umum-tab" data-toggle="pill" href="#umum" role="tab" aria-controls="umum" aria-selected="false">Data Umum</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-0">
                        <div class="tab-content" id="custom-tabs-four-tabContent">
                            <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                                <div id="space-list-transaksi"></div>
                            </div>
                            <div class="tab-pane fade" id="catatan" role="tabpanel" aria-labelledby="catatan-tab">
                                <div id="space-list-catatan"></div>
                            </div>
                            <div class="tab-pane fade" id="umum" role="tabpanel" aria-labelledby="umum-tab">
                                <div id="space-list-umum"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<input type="hidden" id="filter-pegawai-id" value="ALL" />
<input type="hidden" id="filter-kategori-id" value="ALL" />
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

    function loadFormSK(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>tlhp/dashboard/rekam_jejak_sk_manage',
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

    function loadFormTransaksi(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>tlhp/dashboard/rekam_jejak_pegawai_manage',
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

    function loadFormCatatan(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>tlhp/dashboard/rekam_jejak_catatan_manage',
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

    function loadFormCetakCatatan(pegawai_id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>tlhp/dashboard/rekam_jejak_catatan_cetak',
            data: {pegawai_id: pegawai_id},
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

    function loadFormMaster(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>tlhp/dashboard/rekam_jejak_master_manage',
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

    function loadMasterPegawai(pegawai_id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>tlhp/dashboard/rekam_jejak_master_list',
			data: {pegawai_id: pegawai_id},
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-master');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-list-master').html(data);
				}, 500);
			}
        });
    }

    function loadTransaksiPegawai() {
        var pegawai_id = $('#filter-pegawai-id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>tlhp/dashboard/rekam_jejak_transaksi_list',
			data: {pegawai_id: pegawai_id},
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-transaksi');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-list-transaksi').html(data);
				}, 500);
			}
        });
    }

    function loadCatatanPegawai() {
        var pegawai_id = $('#filter-pegawai-id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>tlhp/dashboard/rekam_jejak_catatan_list',
			data: {pegawai_id: pegawai_id},
            dataType: 'html',
            beforeSend: function() {
                loadTablePlaceholder('space-list-catatan');
            },
            success: function (data) {
                setTimeout(function(){
                    $('#space-list-catatan').html(data);
                }, 500);
            }
        });
    }

    function loadDataUmum() {
        var pegawai_id = $('#filter-pegawai-id').val();
        $.ajax({
            type: 'GET',
            url: '<?php echo site_url();?>tlhp/dashboard/rekam_jejak_umum_list',
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-umum');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-list-umum').html(data);
				}, 500);
			}
        });
    }

    $(document).ready(function () {
        $('.select2').select2();
        
        $('body').on('click', '.manage-master', function() {
            loadFormMaster(null);
        });

        $('body').on('click', '.edit-master', function() {
            var id = $(this).attr('id');
            loadFormMaster(id);
        });

        $('body').on('click', '.manage-transaksi', function() {
            loadFormTransaksi(null);
        });

        $('body').on('click', '.manage-catatan', function() {
            loadFormCatatan(null);
        });

        $('body').on('click', '.manage-sk', function() {
            loadFormSK(null);
        });

        $('body').on('click', '.edit-transaksi', function() {
            var id = $(this).attr('id');
            loadFormTransaksi(id);
        });

         $('body').on('click', '.edit-catatan', function() {
            var id = $(this).attr('id');
            loadFormCatatan(id);
        });

        $('body').on('click', '.cetak-catatan', function() {
            var pegawai_id = $(this).attr('data-id');
            loadFormCetakCatatan(pegawai_id);
        });

        $('body').on('click', '.edit-sk', function() {
            var id = $(this).attr('id');
            loadFormSK(id);
        });

        $('body').on('click', '.open-pegawai', function() {
            var pegawai_id = $(this).attr('id');
            $('#filter-pegawai-id').val(pegawai_id);
            loadTransaksiPegawai();
            loadCatatanPegawai();
        });

        $('body').on('change', '.change-pegawai', function() {
            var pegawai_id = $(this).val();
            loadMasterPegawai(pegawai_id);
        });

        loadMasterPegawai('ALL');
        loadTransaksiPegawai();
        loadCatatanPegawai();
        loadDataUmum();
    });
</script>
