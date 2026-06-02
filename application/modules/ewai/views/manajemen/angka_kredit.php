
<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.2.2/css/fixedColumns.dataTables.min.css">
<script src="https://cdn.datatables.net/fixedcolumns/4.2.2/js/dataTables.fixedColumns.min.js"></script>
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
    /* .alert-success {
		-webkit-animation: success 1000ms infinite;
		-moz-animation: success 1000ms infinite;
		-o-animation: success 1000ms infinite;
		animation: success 1000ms infinite;
	}

	@-webkit-keyframes success {
		0% { background-color: #28a745; -webkit-box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; -webkit-box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; -webkit-box-shadow: 0 0 3px #28a745; }
	}

	@-moz-keyframes success {
		0% { background-color: #28a745; -moz-box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; -moz-box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; -moz-box-shadow: 0 0 3px #28a745; }
	}

	@-o-keyframes success {
		0% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
	}

	@keyframes success {
		0% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
	} */

    .alert-success {
        -webkit-animation: success 1000ms infinite;
        -moz-animation: success 1000ms infinite;
        -o-animation: success 1000ms infinite;
        animation: success 1000ms infinite;
    }

    @-webkit-keyframes success {
        0% {
            background-color: #34C759;
            -webkit-box-shadow: 0 0 3px #34C759;
        }
        50% {
            background-color: #8BC34A;
            -webkit-box-shadow: 0 0 20px #8BC34A;
        }
        100% {
            background-color: #34C759;
            -webkit-box-shadow: 0 0 3px #34C759;
        }
    }

    @-moz-keyframes success {
        0% {
            background-color: #34C759;
            -moz-box-shadow: 0 0 3px #34C759;
        }
        50% {
            background-color: #8BC34A;
            -moz-box-shadow: 0 0 20px #8BC34A;
        }
        100% {
            background-color: #34C759;
            -moz-box-shadow: 0 0 3px #34C759;
        }
    }

    @-o-keyframes success {
        0% {
            background-color: #34C759;
            box-shadow: 0 0 3px #34C759;
        }
        50% {
            background-color: #8BC34A;
            box-shadow: 0 0 20px #8BC34A;
        }
        100% {
            background-color: #34C759;
            box-shadow: 0 0 3px #34C759;
        }
    }

    @keyframes success {
        0% {
            background-color: #34C759;
            box-shadow: 0 0 3px #34C759;
        }
        50% {
            background-color: #8BC34A;
            box-shadow: 0 0 20px #8BC34A;
        }
        100% {
            background-color: #34C759;
            box-shadow: 0 0 3px #34C759;
        }
    }

    .alert-warning {
		-webkit-animation: warning 1000ms infinite;
		-moz-animation: warning 1000ms infinite;
		-o-animation: warning 1000ms infinite;
		animation: warning 1000ms infinite;
	}

	@-webkit-keyframes warning {
		0% { background-color: #ffd660; -webkit-box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; -webkit-box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; -webkit-box-shadow: 0 0 3px #ffd660; }
	}

	@-moz-keyframes warning {
		0% { background-color: #ffd660; -moz-box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; -moz-box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; -moz-box-shadow: 0 0 3px #ffd660; }
	}

	@-o-keyframes warning {
		0% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
	}

	@keyframes warning {
		0% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
	}

    .alert-primary {
		-webkit-animation: primary 1000ms infinite;
		-moz-animation: primary 1000ms infinite;
		-o-animation: primary 1000ms infinite;
		animation: primary 1000ms infinite;
	}

	@-webkit-keyframes primary {
		0% { background-color: #0069d9; -webkit-box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; -webkit-box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; -webkit-box-shadow: 0 0 3px #0069d9; }
	}

	@-moz-keyframes primary {
		0% { background-color: #0069d9; -moz-box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; -moz-box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; -moz-box-shadow: 0 0 3px #0069d9; }
	}

	@-o-keyframes primary {
		0% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
	}

	@keyframes primary {
		0% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
	}
</style>
 <div class="row">
    <div class="col-sm-12">
        <div class="nav-align-top nav-tabs-shadow">
            <div class="d-flex justify-content-between">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <button
                            type="button"
                            class="nav-link active"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#ak"
                            aria-controls="ak"
                            aria-selected="true">
                            Angka Kredit
                        </button>
                    </li>
                    <li class="nav-item">
                        <button
                            type="button"
                            class="nav-link"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#referensi"
                            aria-controls="referensi"
                            aria-selected="false">
                            Data Referensi
                        </button>
                    </li>
                    <li class="nav-item">
                        <button
                            type="button"
                            class="nav-link"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#forecasting"
                            aria-controls="forecasting"
                            aria-selected="false">
                            Data Forecasting
                        </button>
                    </li>
                </ul>
                
                <div class="row mb-3 ">
                    <div class="col-sm-4">
                        <?=form_dropdown('tahun_filter',$list_tahun,set_value('tahun_filter',isset($default['tahun_filter']) ? $default['tahun_filter'] : $tahun),'', "id='tahun_filter' class='form-control'")?>
                    </div>
                    <div class="col-sm-8">
                        <?=form_dropdown('satker_filter',$list_pelaksana,set_value('satker_filter',isset($default['satker_filter']) ? $default['satker_filter'] : $satker_filter),'', "id='satker_filter' class='form-control'")?>
                    </div>
                </div>
            </div>
            <div class="tab-content shadow-none border">
                <div class="tab-pane fade show active" id="ak" role="tabpanel">
                    <div id="space-list-ak"></div>
                </div>
                <div class="tab-pane fade" id="referensi" role="tabpanel">
                    <div id="space-list-referensi"></div>
                </div>
                <div class="tab-pane fade" id="forecasting" role="tabpanel">
                    <div id="space-list-forecasting"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="activator"></div>
<input type="hidden" id="filter-satker-id" value="ALL" />
<input type="hidden" id="filter-tahun" value="<?=date('Y')?>" />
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

    function loadFormReferensi(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/angka_kredit_referensi_form',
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

    function loadFormKenaikan(tahun, kategori, pegawai_id, pegawai_nip) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/angka_kredit_kenaikan_form',
			data: {
                tahun: tahun,
                kategori: kategori,
                pegawai_id: pegawai_id,
                pegawai_nip: pegawai_nip,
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

    function loadFormForecasting(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/angka_kredit_forecasting_form',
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

    function loadDeleteReferensi(id) {
        var setuju = confirm('Apakah anda yakin akan menghapus referensi ini?');
        if (setuju == true) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>ewai/manajemen/angka_kredit_referensi_delete',
			    data: {id: id},
                dataType: 'json',
                success: function(dt) {
                    if (dt.status == 'success') {
                        loadDataReferensi();
                        showToast(dt.msg, dt.status);
                    }
                }
            });
        }
    }

    function loadDeleteForecasting(id) {
        var setuju = confirm('Apakah anda yakin akan menghapus forecasting ini?');
        if (setuju == true) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>ewai/manajemen/angka_kredit_forecasting_delete',
			    data: {id: id},
                dataType: 'json',
                success: function(dt) {
                    if (dt.status == 'success') {
                        loadDataForecasting();
                        showToast(dt.msg, dt.status);
                    }
                }
            });
        }
    }

    function loadDataReferensi() {
        var tahun     = $('#filter-tahun').val();
        var satker_id = $('#filter-satker-id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/angka_kredit_referensi',
			data: {satker_id: satker_id, tahun: tahun},
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-referensi');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-list-referensi').html(data);
				}, 500);
			}
        });
    }

    function loadDataAK() {
        var tahun     = $('#filter-tahun').val();
        var satker_id = $('#filter-satker-id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/angka_kredit_list',
			data: {satker_id: satker_id, tahun: tahun},
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-ak');
			},
			success: function (data) {
				$('#space-list-ak').html(data);
			}
        });
    }

    function loadDataForecasting() {
        var satker_id = $('#filter-satker-id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/angka_kredit_forecasting',
			data: {satker_id: satker_id},
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-forecasting');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-list-forecasting').html(data);
				}, 500);
			}
        });
    }

    function saveAngkaKredit(penilaian_id, pegawai_nip, tahun, bulan, id) {
        // const Toast = Swal.mixin({
		// 	toast: true,
		// 	position: 'bottom-end',
		// 	showConfirmButton: false,
		// 	timer: 3000
		// });

        $.ajax({
            type: 'POST',
            url: '<?php echo site_url(); ?>ewai/manajemen/angka_kredit_save',
            data: {
                id: id,
                pegawai_nip: pegawai_nip,
                tahun: tahun,
                bulan: bulan,
                penilaian_id: penilaian_id,
            },
            dataType: 'json',
            success: function(dt) {
                // Toast.fire({
                //     icon: dt.status,
                //     title: dt.msg
                // });
                showToast(dt.msg, dt.status);

                if (dt.status == 'success') {
                    var nilai_angka_kredit      = dt.nilai_angka_kredit;
                    var nilai_angka_kredit_last = dt.nilai_angka_kredit_last;
                    if (nilai_angka_kredit > 0) {
                        $('#nilaiID-'+pegawai_nip+'-'+tahun+'-'+bulan).html(nilai_angka_kredit);
                        $('#nilaiLastID-'+pegawai_nip+'-'+tahun).html(nilai_angka_kredit_last);
                    }
                }
            }
        });
    }

    function closingAngkaKredit(tahun, pegawai_nip) {
        var setuju = confirm('Apakah anda yakin akan menutup angka kredit pegawai tersebut pada tahun ini?');
        if (setuju == true) {
            // const Toast = Swal.mixin({
            //     toast: true,
            //     position: 'bottom-end',
            //     showConfirmButton: false,
            //     timer: 3000
            // });
            
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>ewai/manajemen/angka_kredit_closing',
                data: {
                    tahun: tahun,
                    pegawai_nip: pegawai_nip,
                },
                dataType: 'json',
                success: function(dt) {
                    // Toast.fire({
                    //     icon: dt.status,
                    //     title: dt.msg
                    // });
                    showToast(dt.msg, dt.status);

                    if (dt.status == 'success') {
                        loadDataAK();
                    }
                }
            });
        }
    }

    $(document).ready(function () {
        $('.select2').select2();

        loadDataAK();
        loadDataReferensi();
        loadDataForecasting();
        
        $('body').on('click', '.manage-referensi', function() {
            loadFormReferensi(null);
        });

        $('body').on('click', '.edit-referensi', function() {
            var id = $(this).attr('id');
            loadFormReferensi(id);
        });

        $('body').on('click', '.delete-referensi', function() {
            var id = $(this).attr('id');
            loadDeleteReferensi(id);
        });

        $('body').on('click', '.manage-forecasting', function() {
            loadFormForecasting(null);
        });

        $('body').on('click', '.edit-forecasting', function() {
            var id = $(this).attr('id');
            loadFormForecasting(id);
        });

        $('body').on('click', '.delete-forecasting', function() {
            var id = $(this).attr('id');
            loadDeleteForecasting(id);
        });

        $('body').on('change', '.save-ak', function() {
            var penilaian_id = $(this).val();
            var ExID         = $(this).attr('id').split('-');
            var pegawai_nip  = ExID[1];
            var tahun        = ExID[2];
            var bulan        = ExID[3];
            var id           = ExID[4];

            if (penilaian_id != '') {
                saveAngkaKredit(penilaian_id, pegawai_nip, tahun, bulan, id);
            }
        });

        $('body').on('click', '.manage-kenaikan', function() {
            var ExID        = $(this).attr('id').split('-');
            var tahun       = ExID[0];
            var kategori    = ExID[1];
            var pegawai_id  = ExID[2];
            var pegawai_nip = ExID[3];
            loadFormKenaikan(tahun, kategori, pegawai_id, pegawai_nip);
        });

        $('body').on('click', '.closing-angka-kredit', function() {
            var ExID        = $(this).attr('id').split('-');
            var tahun       = ExID[0];
            var pegawai_nip = ExID[1];
            closingAngkaKredit(tahun, pegawai_nip);
        });

        $('body').on('change', '#tahun_filter', function() {
            var tahun = $(this).val();
            $('#filter-tahun').val(tahun);
            loadDataAK();
            loadDataReferensi();
        });

        $('body').on('change', '#satker_filter', function() {
            var satker_id = $(this).val();
            $('#filter-satker-id').val(satker_id);
            loadDataAK();
            loadDataReferensi();
            loadDataForecasting();
        });
    });
</script>
