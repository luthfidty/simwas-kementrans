
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>

<link href='https://cdn.jsdelivr.net/npm/froala-editor@latest/css/froala_editor.pkgd.min.css' rel='stylesheet' type='text/css' />
<script type='text/javascript' src='https://cdn.jsdelivr.net/npm/froala-editor@latest/js/froala_editor.pkgd.min.js'></script>
<style type="text/css">
	.dnone {
		display: none;
	}
	.bg-aliceblue {
		background: aliceblue;
	}
    .tb-header-yellow {
		background: #f1c231;
    }
    .tb-header-gray {
		background: #cccccc;
    }
	.tb-header-primary {
		background: #00bcd4;
	}
	.table-striped > tbody > tr:nth-of-type(odd) > * {
		--bs-table-bg-type: rgb(0 188 212 / 16%);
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
    .alert-success {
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
                            data-bs-target="#pj"
                            aria-controls="pj"
                            aria-selected="true">
                            Data Angka Kredit
                        </button>
                    </li>
                    <li class="nav-item">
                        <button
                            type="button"
                            class="nav-link"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#rekap"
                            aria-controls="rekap"
                            aria-selected="false">
                            Data Rekap
                        </button>
                    </li>
                </ul>
                
                <div class="row mb-3 ">
                    <div class="col-sm-4">
                        <?=form_dropdown('tahun_filter',$list_tahun,set_value('tahun_filter',isset($default['tahun_filter']) ? $default['tahun_filter'] : $tahun),'', "id='tahun_filter' class='form-control form-control-sm'")?>
                    </div>
                    <div class="col-sm-8">
                        <?=form_dropdown('satker_filter',$list_pelaksana,set_value('satker_filter',isset($default['satker_filter']) ? $default['satker_filter'] : '1'),'', "id='satker_filter' class='form-control form-control-sm'")?>
                    </div>
                </div>
            </div>
            <div class="tab-content shadow-none border">
                <div class="tab-pane fade show active" id="pj" role="tabpanel">
                    <!-- <div class="table-responsive"> -->
						<div id="space-list-pj"></div>
					<!-- </div> -->
                </div>
                <div class="tab-pane fade" id="rekap" role="tabpanel">
                    <!-- <div class="table-responsive"> -->
						<div id="space-rekap-pj"></div>
					<!-- </div> -->
                </div>
            </div>
        </div>
	</div>
</div>
<div id="activator"></div>
<input type="hidden" id="filter-satker-id" value="1" />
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

    function loadFormJabatan(tahun, satker_id, id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/peta_jabatan_form',
			data: {
                tahun: tahun,
                satker_id: satker_id,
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

    function loadDeleteJabatan(id) {
        var setuju = confirm('Apakah anda yakin akan menghapus jabatan ini?');
        if (setuju == true) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>ewai/manajemen/peta_jabatan_delete',
			    data: {id: id},
                dataType: 'json',
                success: function(dt) {
                    if (dt.status == 'success') {
                        loadDataJabatan();
						showToast(dt.msg, dt.status);
                    }
                }
            });
        }
    }

    function loadDataJabatanRekap() {
        var tahun     = $('#filter-tahun').val();
        var satker_id = $('#filter-satker-id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/peta_jabatan_rekap',
			data: {tahun: tahun},
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-rekap-pj');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-rekap-pj').html(data);
				}, 500);
			}
        });
    }

    function loadDataJabatan() {
        var tahun     = $('#filter-tahun').val();
        var satker_id = $('#filter-satker-id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/peta_jabatan_list',
			data: {satker_id: satker_id, tahun: tahun},
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-pj');
			},
			success: function (data) {
				$('#space-list-pj').html(data);
			}
        });
    }

    $(document).ready(function () {
        $('.select2').select2();

        loadDataJabatan();
        loadDataJabatanRekap();
        
        $('body').on('click', '.manage-pj', function() {
            var tahun     = $('#filter-tahun').val();
            var satker_id = $('#filter-satker-id').val();
            loadFormJabatan(tahun, satker_id, null);
        });

        $('body').on('click', '.edit-pj', function() {
            var id        = $(this).attr('id');
            var tahun     = $('#filter-tahun').val();
            var satker_id = $('#filter-satker-id').val();
            loadFormJabatan(tahun, satker_id, id);
        });

        $('body').on('click', '.delete-pj', function() {
            var id = $(this).attr('id');
            loadDeleteJabatan(id);
        });

        $('body').on('change', '#tahun_filter', function() {
            var tahun = $(this).val();
            $('#filter-tahun').val(tahun);
            loadDataJabatan();
            loadDataJabatanRekap();
        });

        $('body').on('change', '#satker_filter', function() {
            var satker_id = $(this).val();
            $('#filter-satker-id').val(satker_id);
            loadDataJabatan();
        });
    });
</script>
