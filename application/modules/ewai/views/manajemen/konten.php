
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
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
    <div class="col-sm-2">
        <div class="form-group mb-0 row">
            <label class="col-sm-12 col-form-label">Tanggal Awal</label>
            <div class="col-sm-12">
                <input type="text" class="form-control w-100" name="tanggal_awal" value="<?=$tanggal_awal?>" id="tanggal_awal" />
            </div>
        </div>
    </div>
    <div class="col-sm-2">
        <div class="form-group mb-0 row">
            <label class="col-sm-12 col-form-label">Tanggal Akhir</label>
            <div class="col-sm-12">
                <input type="text" class="form-control w-100" name="tanggal_akhir" value="<?=$tanggal_akhir?>" id="tanggal_akhir" />
            </div>
        </div>
    </div>
    <div class="col-sm-2">
        <div class="form-group mb-0 row">
            <label class="col-sm-12 col-form-label">Kategori</label>
            <div class="col-sm-12">
                <?=form_dropdown('type',$list_kategori,set_value('type',isset($default['type']) ? $default['type'] : $type),'', "id='type' class='form-control'")?>
            </div>
        </div>
    </div>
    <div class="col-sm-2">
        <div class="form-group mb-0 row">
            <label class="col-sm-12 col-form-label">Status</label>
            <div class="col-sm-12">
                <?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control'")?>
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
    <div class="col-sm-2">
        <div class="form-group mb-0 row">
            <label class="col-sm-12 col-form-label">&nbsp;</label>
            <div class="col-sm-12">
                <button class="btn btn-primary btn-block m-0 w-100 action-manage"><i class="mdi mdi-plus"></i> Tambah Baru</button>
            </div>
        </div>
    </div>
</div>
 <div class="row">
    <div class="col-sm-12">
        <div class="card shadow-none border card-primary card-outline card-outline-tabs">
            <div class="card-body">
                <div id="space-list-content"></div>
            </div>
        </div>
    </div>
</div>
<div id="activator"></div>
<script type="text/javascript">
    var tmt_awal = document.querySelector("#tanggal_awal");
	var tmt_akhir = document.querySelector("#tanggal_akhir");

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

    function loadFormContent(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/konten_form',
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

    function loadDeleteContent(id) {
        var setuju = confirm('Apakah anda yakin akan menghapus konten ini?');
        if (setuju == true) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>ewai/manajemen/konten_delete',
			    data: {id: id},
                dataType: 'json',
                success: function(dt) {
                    if (dt.status == 'success') {
						showToast('Data berhasil dihapus', 'success');
                        loadDataContent();
                    }
                }
            });
        }
    }

    function loadDataContent() {
        var tanggal_awal  = $('#tanggal_awal').val();
        var tanggal_akhir = $('#tanggal_akhir').val();
        var type          = $('#type').val();
        var status        = $('#status').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/manajemen/konten_list',
			data: {
                tanggal_awal: tanggal_awal,
                tanggal_akhir: tanggal_akhir,
                type: type,
                status: status
            },
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-content');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-list-content').html(data);
				}, 500);
			}
        });
    }

    $(document).ready(function () {
        tmt_awal.flatpickr({
			monthSelectorType: "static",
			static: true
		});
        
		tmt_akhir.flatpickr({
			monthSelectorType: "static",
			static: true
		});

        loadDataContent();

        $('body').on('click', '.action-manage', function() {
            var id = $(this).attr('id');
            loadFormContent(id);
        });

        $('body').on('click', '.action-search', function() {
            loadDataContent();
        });

        $('body').on('click', '.action-preview', function() {
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>ewai/manajemen/konten_preview/'+btoa(id),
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
		});

        $('body').on('click', '.open-views', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>ewai/manajemen/konten_view/'+btoa(id),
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
		});

        $('body').on('click', '.action-thumbnail', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>ewai/manajemen/konten_thumbnail/'+btoa(id),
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
		});

        $('body').on('click', '.action-delete', function(e) {
			var id = $(this).attr('id');
            var setuju = confirm('Apakah anda yakin konten ini akan dihapus?');
			if (setuju == true) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo site_url();?>ewai/manajemen/konten_delete',
                    data: { id: id },
                    dataType: 'json',
                    success: function (dt) {
                        showToast(dt.msg, dt.status);
                        if (dt.status == 'success') {
                            loadDataContent();
                        }
                    }
                });
            }
			e.preventDefault();
		});
    });
</script>