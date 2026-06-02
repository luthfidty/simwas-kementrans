<style>
    .img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 10px;
		object-fit: cover;
	}
</style>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-none border card-primary card-outline card-outline-tabs">
                    <div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-angle-double-right"></i> <?= $toolbar_title ?></h3>
                    </div>
                    <div class="card-body">
                        <div id="space-list-layanan"></div>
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

    function loadFormLayananKategori(layanan_id, id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/admin/layanan_kategori_form',
            data: {
                layanan_id: layanan_id,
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

    function loadFormLayananKategoriSub(kategori_id, id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/admin/layanan_kategori_sub_form',
            data: {
                kategori_id: kategori_id,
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

    function loadDeleteLayananKategori(id) {
        var setuju = confirm('Apakah anda yakin akan menghapus kategori ini?');
        if (setuju == true) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>pasti/admin/layanan_kategori_delete',
			    data: {id: id},
                dataType: 'json',
                success: function(dt) {
                    if (dt.status == 'success') {
                        loadDataLayananKategori();
                    }
                }
            });
        }
    }

    function loadDeleteLayananKategoriSub(id) {
        var setuju = confirm('Apakah anda yakin akan menghapus sub kategori ini?');
        if (setuju == true) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>pasti/admin/layanan_kategori_sub_delete',
			    data: {id: id},
                dataType: 'json',
                success: function(dt) {
                    if (dt.status == 'success') {
                        loadDataLayananKategori();
                    }
                }
            });
        }
    }

    function loadDataLayananKategori() {
        $.ajax({
            type: 'GET',
            url: '<?php echo site_url();?>pasti/admin/layanan_kategori_list',
            dataType: 'html',
            // beforeSend: function() {
			// 	loadTablePlaceholder('space-list-layanan');
			// },
			success: function (data) {
				$('#space-list-layanan').html(data);
			}
        });
    }

    $(document).ready(function () {
        $('.select2').select2();

        loadDataLayananKategori();

        $('body').on('click', '.add-kategori', function() {
            var layanan_id = $(this).attr('data-id');
            loadFormLayananKategori(layanan_id, null);
        });

        $('body').on('click', '.add-subkategori', function() {
            var kategori_id = $(this).attr('data-id');
            loadFormLayananKategoriSub(kategori_id, null);
        });

        $('body').on('click', '.edit-kategori', function() {
            var layanan_id = $(this).attr('data-id').split(':')[0];
            var id         = $(this).attr('data-id').split(':')[1];
            loadFormLayananKategori(layanan_id, id);
        });

        $('body').on('click', '.edit-subkategori', function() {
            var kategori_id = $(this).attr('data-id').split(':')[0];
            var id          = $(this).attr('data-id').split(':')[1];
            loadFormLayananKategoriSub(kategori_id, id);
        });

        $('body').on('click', '.delete-kategori', function() {
            var id = $(this).attr('data-id');
            loadDeleteLayananKategori(id);
        });

        $('body').on('click', '.delete-subkategori', function() {
            var id = $(this).attr('data-id');
            loadDeleteLayananKategoriSub(id);
        });
    });
</script>
