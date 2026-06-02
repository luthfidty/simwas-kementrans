<section class="content fs14 ffRoboto">
	<div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-none border card-primary card-outline card-outline-tabs">
                    <div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-angle-double-right"></i> <?= $toolbar_title ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div id="space-list-prioritas"></div>
                            </div>
                            <div class="col-sm-6">
                                <div id="space-list-status"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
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

    function loadFormPrioritas(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/admin/layanan_parameter_prioritas_form',
            data: {
                id: id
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

    function loadFormStatus(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/admin/layanan_parameter_status_form',
            data: {
                id: id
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

    function loadDeletePrioritas(id) {
        var setuju = confirm('Apakah anda yakin akan menghapus prioritas ini?');
        if (setuju == true) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>pasti/admin/layanan_parameter_prioritas_delete',
			    data: {id: id},
                dataType: 'json',
                success: function(dt) {
                    if (dt.status == 'success') {
                        loadDataParameterPrioritas();
                    }
                }
            });
        }
    }

    function loadDeleteStatus(id) {
        var setuju = confirm('Apakah anda yakin akan menghapus status ini?');
        if (setuju == true) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>pasti/admin/layanan_parameter_status_delete',
			    data: {id: id},
                dataType: 'json',
                success: function(dt) {
                    if (dt.status == 'success') {
                        loadDataParameterStatus();
                    }
                }
            });
        }
    }

    function loadDataParameterPrioritas() {
        $.ajax({
            type: 'GET',
            url: '<?php echo site_url();?>pasti/admin/layanan_parameter_prioritas_list',
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-prioritas');
			},
			success: function (data) {
				$('#space-list-prioritas').html(data);
			}
        });
    }

    function loadDataParameterStatus() {
        $.ajax({
            type: 'GET',
            url: '<?php echo site_url();?>pasti/admin/layanan_parameter_status_list',
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-status');
			},
			success: function (data) {
				$('#space-list-status').html(data);
			}
        });
    }

    $(document).ready(function () {
        $('.select2').select2();

        loadDataParameterPrioritas();
        loadDataParameterStatus();
        
        $('body').on('click', '.add-prioritas', function() {
            loadFormPrioritas(null);
        });

        $('body').on('click', '.add-status', function() {
            loadFormStatus(null);
        });

        $('body').on('click', '.edit-prioritas', function() {
            var id = $(this).attr('data-id');
            loadFormPrioritas(id);
        });

        $('body').on('click', '.edit-status', function() {
            var id = $(this).attr('data-id');
            loadFormStatus(id);
        });

        $('body').on('click', '.delete-prioritas', function() {
            var id = $(this).attr('data-id');
            loadDeletePrioritas(id);
        });

        $('body').on('click', '.delete-status', function() {
            var id = $(this).attr('data-id');
            loadDeleteStatus(id);
        });
    });
</script>
