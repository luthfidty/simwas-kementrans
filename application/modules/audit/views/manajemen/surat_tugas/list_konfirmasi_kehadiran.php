<?php
if ($detail->negara_id == 62) {
    if (trim($detail->lokasi_detail) != '') {
        $tempat_penugasan = $detail->lokasi_detail;
    } else {
        if ($lokasi) {
            if (trim($lokasi[0]->lokasi_detail) != '') {
                $tempat_penugasan = $lokasi[0]->lokasi_detail;
            } else {
                $tempat_penugasan = 'Belum Ditentukan';
            }
        } else {
            $tempat_penugasan = 'Belum Ditentukan';
        }
    }
} else {
    if (trim($detail->lokasi_detail) != '') {
        $tempat_penugasan = $detail->lokasi_detail;
    } else {
        if ($lokasi) {
            if (trim($lokasi[0]->lokasi_detail) != '') {
                $tempat_penugasan = $lokasi[0]->lokasi_detail;
            } else {
                $tempat_penugasan = 'Belum Ditentukan';
            }
        } else {
            $tempat_penugasan = 'Belum Ditentukan';
        }
    }
}

$hari_penugasan = tanggal6($detail->start_date, $detail->end_date);
?>
<div class="row">
	<div class="col-sm-12">
		<h6 class="fw800">
			<span><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></span>
		</h6>
	</div>
	<div class="col-sm-12">
        <div class="card border shadow-none">
            <div class="card-body text-center">
                <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image-logo">
                <br>
                <div class="row">
                    <div class="col-sm-5 align-self-center">
                        <hr class="hr-dash my-2">
                    </div>
                    <div class="col-sm-2">
                        <h4 class="fw800 ffSystemUi mb-0 colorPrimary">SIMWAS</h4>
                    </div>
                    <div class="col-sm-5 align-self-center">
                        <hr class="hr-dash my-2">
                    </div>
                    <div class="col-sm-12">
                        <h4 class="fw200 fs16 ffSystemUi mb-0 colorPrimary">KONFIRMASI KEHADIRAN</h4>
                        <br>
                        <h5 class="fs14 ffRoboto colorSecondary">Untuk konfirmasi kehadiran dalam kegiatan</h5>
                        <h4 class="fw600 ffSystemUi fs16 colorPrimary">"<?php if ($detail->judul != '') { echo $detail->judul; } else { echo 'Belum Ada Judul'; } ?>"</h4>
                    </div>
                    <div class="col-sm-12">
                        <table class="fs14 ffRoboto table-sm mb-0 text-left">
                            <tr>
                                <td class="align-top">Hari</td>
                                <td class="align-top" width="1%">:</td>
                                <td class="align-top"><?=$hari_penugasan?></td>
                            </tr>
                            <tr>
                                <td class="align-top">Tempat</td>
                                <td class="align-top" width="1%">:</td>
                                <td class="align-top"><?=$tempat_penugasan?></td>
                            </tr>
                            <tr>
                                <td class="align-top">Konfirmasi</td>
                                <td class="align-top" width="1%">:</td>
                                <td class="align-top">
                                    <div class="row">
                                        <div class="col-sm-2">
                                            <?=form_dropdown('konfirmasi_status',$list_konfirmasi_status,set_value('konfirmasi_status',isset($konfirmasi_status) ? $konfirmasi_status : 'ALL'),'', "class='form-control form-control-sm' id='konfirmasi_status'")?>
                                        </div>
                                        <div class="col-sm-10">
                                            <button type="button" class="btn btn-sm btn-default share-konfirmasi-kehadiran" id="<?=$internal_id?>"><i class="fa fa-whatsapp fa-lg mr-2 text-success"></i>Share Via WhatsApp <span class="ml-1 ffSystemUi fw800 dnone" id="timer-whatsapp-konfirmasi"></span></button>
                                            <button type="button" class="btn btn-sm btn-default refresh-konfirmasi-kehadiran" id="<?=$internal_id?>"><i class="fa fa-refresh fa-lg mr-2"></i>Refresh</button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-12" style="overflow: auto;">
                        <div class="space-list-konfirmasi"></div>
                    </div>
                </div>
            </div>
        </div>
	</div>
</div>

<script type="text/javascript">
    function loadContent(internal_id, konfirmasi_status) {
        $.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_konfirmasi_detail_list/'+btoa(internal_id)+'/'+btoa(konfirmasi_status),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-list-konfirmasi');
			},
			success: function(dt) {
                setTimeout(function(){
				    $('.space-list-konfirmasi').html(dt);
				}, 1000);
			}
		});
    }

	$(document).ready(function(){
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        loadContent('<?=$internal_id?>', 'ALL');

        $('.share-konfirmasi-kehadiran').on('click', function() {
			var internal_id = $(this).attr('id');
			if (checkSuratTugasShare()) {
				loadFormShareWhatsAppKonfirmasi(internal_id);
			} else {
				Toast.fire({
					icon: 'warning',
					title: 'Penugasan sedang berjalan atau sudah berlalu, tidak bisa untuk di share'
				});
			}
		});

        $('.refresh-konfirmasi-kehadiran').on('click', function() {
            var konfirmasi_status = $('#konfirmasi_status').val();
            loadContent('<?=$internal_id?>', konfirmasi_status);
        });

        $('#konfirmasi_status').on('change', function() {
            var konfirmasi_status = $(this).val();
            loadContent('<?=$internal_id?>', konfirmasi_status);
        });
	});
</script>