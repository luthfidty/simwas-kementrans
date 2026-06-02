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
                            <div class="col-sm-10">
                                <div class="row">
                                    <div class="col-sm-2">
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
                                    <div class="col-sm-2">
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
                                            <label>Pemohon</label>
                                            <?=form_dropdown('pegawai_id',$list_pegawai,set_value('pegawai_id',isset($default['pegawai_id']) ? $default['pegawai_id'] : 'ALL'),'', "id='pegawai_id' class='form-control form-control-sm select2 pegawai_id' style='width: 100%;'")?>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group mb-0">
                                            <label>Satuan Kerja</label>
                                            <?=form_dropdown('satker_id',$list_inspektorat,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : 'ALL'),'', "id='satker_id' class='form-control form-control-sm select2 satker_id' style='width: 100%;'")?>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group mb-0">
                                            <label>Prioritas</label>
                                            <?=form_dropdown('prioritas',$list_prioritas,set_value('prioritas',isset($default['prioritas']) ? $default['prioritas'] : 'ALL'),'', "id='prioritas' class='form-control form-control-sm select2 prioritas' style='width: 100%;'")?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <label>&nbsp;</label>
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
        var pegawai_id    = $("#pegawai_id").val();
        var tanggal_awal  = $(".tanggal_awal").val();
        var tanggal_akhir = $(".tanggal_akhir").val();
        var status        = 'ALL';
        var status_tiket  = 'DONE';
        var respon        = 'ALL';
        var prioritas     = $("#prioritas").val();
        var assign        = 'ALL';
        var satker_id     = $("#satker_id").val();
        
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/laporan/rating_list',
            data: {
                pegawai_id: pegawai_id,
                tanggal_awal: tanggal_awal,
                tanggal_akhir: tanggal_akhir,
                status: status,
                status_tiket: status_tiket,
                respon: respon,
                prioritas: prioritas,
                assign: assign,
                satker_id: satker_id,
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

        $('body').on('change', '#prioritas', function(e) {
            loadTiketList();
        });

        $('body').on('change', '#pegawai_id', function(e) {
            loadTiketList();
        });

        $('body').on('change', '#satker_id', function(e) {
            loadTiketList();
        });
    });
</script>