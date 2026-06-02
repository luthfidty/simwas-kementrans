<style>
    .img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 50%;
		object-fit: cover;
	}
    .content-header .container-fluid {
		display: none;
	}
    .content-header {
		display: none;
	}
    .btn-active {
        background: #3F51B5;
        color: white;
        font-weight: 800;
        font-family: system-ui;
    }
    .btn-active:hover {
        background: #3F51B5;
        color: white;
        font-weight: 800;
        font-family: system-ui;
    }
    .star-container {
        position: relative;
        display: inline-block;
        font-size: 24px; /* Ukuran bintang */
        color: gold;
    }

    .star-container .number {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 14px; /* Ukuran angka */
        font-weight: bold;
        color: black; /* Warna angka */
    }

    .comment-container {
        position: relative;
        display: inline-block;
        font-size: 24px; /* Ukuran bintang */
        color: gray;
    }

    .comment-container .number {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 14px; /* Ukuran angka */
        font-weight: bold;
        color: white; /* Warna angka */
    }
</style>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow-none mt-3">
                    <div class="card-header px-0">
						<h3 class="card-title fs16"><i class="fa fa-angle-double-right"></i> <?= $toolbar_title ?></h3>
                    </div>
                    <div class="card-body px-0">
                        <div class="row">
                            <div class="col-sm-6">
                                <label>Kategori Status</label>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <button type="button" class="open-status btn btn-sm btn-default border-0 btn-block btn-active" data-id="ACTIVE">Tiket Aktif</button>
                                    </div>
                                    <div class="col-sm-3">
                                        <button type="button" class="open-status btn btn-sm btn-default border-0 btn-block" data-id="HOLD">Tiket Ditunda</button>
                                    </div>
                                    <div class="col-sm-3">
                                        <button type="button" class="open-status btn btn-sm btn-default border-0 btn-block" data-id="CLOSE">Tiket Selesai</button>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group clearfix">
                                            <div class="icheck-primary d-inline">
                                                <input type="checkbox" id="cbRespon" data-id="PENDING" value="ALL">
                                                <label for="cbRespon">Belum Respon</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <div class="form-group mb-0">
                                            <label>Tanggal Awal</label>
                                            <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                                                <input type="text" name="tanggal_awal" value="<?=date('Y-01-01')?>" class="form-control form-control-sm tanggal_awal datetimepicker-input" data-target="#tanggal_awal"/>
                                                <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group mb-0">
                                            <label>Tanggal Akhir</label>
                                            <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                                                <input type="text" name="tanggal_akhir" value="<?=date('Y-m-t')?>" class="form-control form-control-sm tanggal_akhir datetimepicker-input" data-target="#tanggal_akhir"/>
                                                <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group mb-0">
                                            <label>Prioritas</label>
                                            <?=form_dropdown('prioritas',$list_prioritas,set_value('prioritas',isset($default['prioritas']) ? $default['prioritas'] : $prioritas),'', "id='prioritas' class='form-control form-control-sm select2 prioritas' style='width: 100%;'")?>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>&nbsp;</label>
                                        <div class="form-group clearfix">
                                            <div class="icheck-primary d-inline">
                                                <input type="checkbox" id="cbAssign" data-id="<?=$pegawai->id?>" value="ALL">
                                                <label for="cbAssign">Assign To Me</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <!-- <label>&nbsp;</label> -->
                                <input type="hidden" name="status_tiket" id="status_tiket" value="ACTIVE" />
                                <button class="btn btn-sm btn-default btn-block cari" type="button" value="cari" name="cari">Cari <i class="fa fa-search"></i></button>
                            </div>
                        </div>
                        <div id="space-list-tiket"></div>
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

    function loadTiketList() {
        var tanggal_awal  = $(".tanggal_awal").val();
        var tanggal_akhir = $(".tanggal_akhir").val();
        var status        = 'ALL';
        var status_tiket  = $("#status_tiket").val();
        var respon        = $("#cbRespon").val();
        var prioritas     = $("#prioritas").val();
        var assign        = $("#cbAssign").val();
        
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/manajemen/tiket_list',
            data: {
                pegawai_id: 'ALL',
                tanggal_awal: tanggal_awal,
                tanggal_akhir: tanggal_akhir,
                status: status,
                status_tiket: status_tiket,
                respon: respon,
                prioritas: prioritas,
                assign: assign,
            },
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-tiket');
			},
            success: function (data) {
				$('#space-list-tiket').html(data);
            }
        });
    }

	$(document).ready(function () {
        loadTiketList();

        $('.cari').on('click', function(e) {
            loadTiketList();
            e.preventDefault();
        });

        $('body').on('click', '.open-status', function(e) {
            var tiket_status = $(this).attr('data-id');
            $('#status_tiket').val(tiket_status);
            $('#cbRespon').val('ALL');
            $('#cbRespon').prop('checked', false);
            $('.open-status').removeClass('btn-active');
            $(this).addClass('btn-active');
            loadTiketList();
        });

        $('body').on('click', '#cbRespon', function(e) {
            if ($(this).is(':checked')) {
                $('#cbRespon').val('PENDING');
            } else {
                $('#cbRespon').val('ALL');
            }
            loadTiketList();
        });

        $('body').on('click', '#cbAssign', function(e) {
            if ($(this).is(':checked')) {
                $('#cbAssign').val('<?=$pegawai->id?>');
            } else {
                $('#cbAssign').val('ALL');
            }
            loadTiketList();
        });

        $('body').on('change', '#prioritas', function(e) {
            loadTiketList();
        });
    });
</script>