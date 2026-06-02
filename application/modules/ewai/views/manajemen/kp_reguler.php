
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
</style>
<div class="row mb-3">
    <div class="col-sm-8">
        <button type="button" class="btn btn-primary btn-block m-0 manage-kp"><i class="mdi mdi-plus"></i> Tambah</button>
    </div>
    <div class="col-sm-4">
        <?=form_dropdown('satker_filter',$list_pelaksana,set_value('satker_filter',isset($default['satker_filter']) ? $default['satker_filter'] : $satker_filter),'', "id='satker_filter' class='form-control'")?>
    </div>
</div>
 <div class="row">
    <div class="col-sm-12">
        <div class="card shadow-none border card-primary card-outline card-outline-tabs">
            <div class="card-header p-0">
                <!-- <h3 class="card-title fs16 m-3"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h3> -->
            </div>
            <div class="card-body">
                <div id="space-list-kp"></div>
            </div>
        </div>
    </div>
</div>
<div id="activator"></div>
<input type="hidden" id="filter-satker-id" value="ALL" />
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

    function loadFormKP(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/kp_reguler_form',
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

    function loadDeleteKP(id) {
        var setuju = confirm('Apakah anda yakin akan menghapus forecasting ini?');
        if (setuju == true) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>ewai/manajemen/kp_reguler_delete',
			    data: {id: id},
                dataType: 'json',
                success: function(dt) {
                    if (dt.status == 'success') {
						showToast('Data berhasil dihapus', 'success');
                        loadDataKP();
                    }
                }
            });
        }
    }

    function loadDataKP() {
        var satker_id = $('#filter-satker-id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/kp_reguler_list',
			data: {satker_id: satker_id},
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-kp');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-list-kp').html(data);
				}, 500);
			}
        });
    }

    $(document).ready(function () {
        $('.select2').select2();

        loadDataKP();
       
        $('body').on('click', '.edit-kp', function() {
            var id = $(this).attr('id');
            loadFormKP(id);
        });

        $('body').on('click', '.delete-kp', function() {
            var id = $(this).attr('id');
            loadDeleteKP(id);
        });

        $('body').on('click', '.manage-kp', function() {
            loadFormKP(null);
        });

        $('body').on('change', '#satker_filter', function() {
            var satker_id = $(this).val();
            $('#filter-satker-id').val(satker_id);
            loadDataKP();
        });
    });
</script>
