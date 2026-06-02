<div class="row">
    <div class="col-sm-3">
        <div class="info-box ffSystemUi cpointer shadow-none rounded-lg text-left bg-gray-light mt-2 mb-0 filter-konfirmasi-kehadiran" id="ALL">
            <span class="info-box-icon bg-gray-light"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text fw200">Total</span>
                <span class="info-box-number">
                    <h4 class="mb-0"><?=rupiah2($all->jumlah_peserta)?></h4>
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="info-box ffSystemUi cpointer shadow-none rounded-lg text-left bg-gray-light mt-2 mb-0 filter-konfirmasi-kehadiran" id="0">
            <span class="info-box-icon bg-gray-light"><i class="fas fa-clock-o text-warning"></i></span>
            <div class="info-box-content">
                <span class="info-box-text fw200">Belum Konfirmasi</span>
                <span class="info-box-number">
                    <h4 class="mb-0"><?=rupiah2($pending->jumlah_peserta)?></h4>
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="info-box ffSystemUi cpointer shadow-none rounded-lg text-left bg-gray-light mt-2 mb-0 filter-konfirmasi-kehadiran" id="1">
            <span class="info-box-icon bg-gray-light"><i class="fas fa-check-circle text-success"></i></span>
            <div class="info-box-content">
                <span class="info-box-text fw200">Hadir</span>
                <span class="info-box-number">
                    <h4 class="mb-0"><?=rupiah2($hadir->jumlah_peserta)?></h4>
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="info-box ffSystemUi cpointer shadow-none rounded-lg text-left bg-gray-light mt-2 mb-0 filter-konfirmasi-kehadiran" id="2">
            <span class="info-box-icon bg-gray-light"><i class="fas fa-times-circle text-danger"></i></span>
            <div class="info-box-content">
                <span class="info-box-text fw200">Tidak Hadir</span>
                <span class="info-box-number">
                    <h4 class="mb-0"><?=rupiah2($tidak_hadir->jumlah_peserta)?></h4>
                </span>
            </div>
        </div>
    </div>
</div>
<table class="table table-sm table-bordered ffRoboto mb-0 mt-2" width="100%" id="datatable-konfirmasi">
    <thead>
        <tr class="fw800 fs14 text-white" style="background: #3c8dbc;">
            <td align="center" class="tvalign">NO</td>
            <td align="center" class="tvalign" width="15%">NAMA</td>
            <td align="center" class="tvalign" width="20%">JABATAN</td>
            <td align="center" class="tvalign" width="15%">SATKER/INSTANSI</td>
            <td align="center" class="tvalign" width="5%">STATUS KONFIRMASI</td>
            <td align="center" class="tvalign" width="20%">KETERANGAN</td>
            <td align="center" class="tvalign" width="7%">AKSI</td>
        </tr>
    </thead>
    <tbody class="fs14 fw200">
        <?php
        $no = 1;
        if ($auditor_result) 
        {
            foreach ($auditor_result as $row) 
            {
                ?>
                <tr>
                    <td align="center" width="1%"><?=$no++?></td>
                    <td align="left"><?=$row->eksternal_nama?></td>
                    <td align="left"><?=$row->eksternal_jabatan?></td>
                    <td align="left"><?=$row->eksternal_instansi?></td>
                    <td>
                        <?php
                        if ($row->konfirmasi_status == 1) {
                            echo '<span class="badge badge-success rounded-pill fs14"><i class="fa fa-check-circle mr-1"></i>Hadir</span>';
                        } else if ($row->konfirmasi_status == 2) {
                            echo '<span class="badge badge-danger rounded-pill fs14"><i class="fa fa-times-circle mr-1"></i>Tidak Hadir</span>';
                        } else {
                            if ($row->kategori == 'EKSTERNAL') {
                                echo '-';
                            } else {
                                echo '<span class="badge badge-secondary rounded-pill border-0 bg-gray-light fs14"><i class="fa fa-clock-o mr-1"></i>Belum Konfirmasi</span>';
                            }
                        }
                        ?>
                    </td>
                    <td><?php if ($row->konfirmasi_keterangan != '') { echo $row->konfirmasi_keterangan; } else { echo '-'; } ?></td>
                    <td align="center">
                        <?php
                        if ($row->kategori != 'EKSTERNAL') {
                            if ($row->whatsapp == '0' || $row->whatsapp == '' || $row->whatsapp_send == '0') {
                                ?>
                                <button type="button" id="<?=$internal_id?>:<?=$row->id?>" class="btn btn-sm btn-default bg-gray-light fs14 manage-konfirmasi-kehadiran" title="Manage Konfirmasi Kehadiran"><i class="fa fa-edit fa-md"></i></button>
                                <?php
                            } else {
                                if ($row->konfirmasi_status == 0) {
                                   ?>
                                    <button type="button" id="<?=$internal_id?>:<?=$row->id?>" class="btn btn-sm btn-success fs14 send-konfirmasi-kehadiran" title="Konfirmasi Kehadiran Via WhatsApp"><i class="fa fa-whatsapp fa-lg"></i></button>
                                    <button type="button" id="<?=$internal_id?>:<?=$row->id?>" class="btn btn-sm btn-default bg-gray-light fs14 manage-konfirmasi-kehadiran" title="Manage Konfirmasi Kehadiran"><i class="fa fa-edit fa-md"></i></button>
                                   <?php
                                } else {
                                    ?>
                                    <button type="button" id="<?=$internal_id?>:<?=$row->id?>" class="btn btn-sm btn-default bg-gray-light fs14 manage-konfirmasi-kehadiran" title="Manage Konfirmasi Kehadiran"><i class="fa fa-edit fa-md"></i></button>
                                    <?php
                                }
                            }
                        } else {
                            ?>
                            <button type="button" id="<?=$internal_id?>:<?=$row->id?>" class="btn btn-sm btn-default bg-gray-light fs14 manage-konfirmasi-kehadiran" title="Manage Konfirmasi Kehadiran"><i class="fa fa-edit fa-md"></i></button>
                            <?php
                        }
                        ?>
                    </td>
                </tr>
                <?php
            }
        }
        ?>
    </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function(){
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $("#datatable-konfirmasi").dataTable({
            "aLengthMenu": [
                [25, 50, 100, 200, -1],
                [25, 50, 100, 200, "All"]
            ],
            "iDisplayLength": -1,
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"ordering": false,
			"buttons": [
			'colvis',
			'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});

        $('.filter-konfirmasi-kehadiran').on('click', function() {
            var konfirmasi_status = $(this).attr('id');
            $('#konfirmasi_status').val(konfirmasi_status).change();
        });

        $('.manage-konfirmasi-kehadiran').bind('click', function(e) {
            var internal_id 	    = $(this).attr('id').split(':')[0];
			var internal_auditor_id = $(this).attr('id').split(':')[1];
            if (checkSuratTugasShare(internal_id)) {
                $.ajax({
                    url: '<?php echo site_url();?>audit/manajemen/surat_tugas_konfirmasi_share_manage/'+btoa(internal_id)+'/'+btoa(internal_auditor_id),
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
                e.preventDefault();
            } else {
                Toast.fire({
					icon: 'warning',
					title: 'Penugasan sedang berjalan atau sudah berlalu, tidak bisa untuk di share'
				});
            }
        });

        $('.send-konfirmasi-kehadiran').bind('click', function(e) {
			var internal_id 	    = $(this).attr('id').split(':')[0];
			var internal_auditor_id = $(this).attr('id').split(':')[1];
			var konfirmasi_status   = $('#konfirmasi_status').val();
            if (checkSuratTugasShare(internal_id)) {
                var setuju = confirm('Apakah anda yakin akan mengirimkan reminder konfirmasi kehadiran kepada pegawai tersebut?');
                if(setuju == true)
                {
                    var internal_auditor_id = [internal_auditor_id];
                    var share               = [1];
                    var dataToSend = {
                        internal_id: internal_id,
                    };

                    for (var i = 0; i < internal_auditor_id.length; i++) {
                        dataToSend['internal_auditor_id[' + i + ']'] = internal_auditor_id[i];
                    }

                    for (var i = 0; i < share.length; i++) {
                        dataToSend['share[' + i + ']'] = share[i];
                    }
                    $.ajax({
                        url: '<?php echo site_url(); ?>audit/manajemen/save_share_penugasan_konfirmasi',
                        type: 'POST',
                        dataType: 'json',
                        data: dataToSend,
                        success: function(dt) {
                            Toast.fire({
                                icon: dt.status,
                                title: dt.msg
                            });

                            loadContent(internal_id, konfirmasi_status);
                        }
                    });
                }
            } else {
				Toast.fire({
					icon: 'warning',
					title: 'Penugasan sedang berjalan atau sudah berlalu, tidak bisa untuk di share'
				});
			}
			e.preventDefault();
		});
	});
</script>