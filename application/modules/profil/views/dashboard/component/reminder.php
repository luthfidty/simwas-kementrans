<style type="text/css">
    .timeline {
        font-size: 14px;
    }
    .timeline>div {
        margin-right: 0;
    }
    .timeline>div>.timeline-item>.timeline-header {
        font-size: 14px;
    }
    .timeline>div>.timeline-item {
        margin-right: 0;
        box-shadow: none;
        border: 1px solid #dfdfdf;
    }
    .timeline>div>.fa, .timeline>div>.fab, .timeline>div>.far, .timeline>div>.fas, .timeline>div>.glyphicon, .timeline>div>.ion {
        left: 0px;
    }
    .timeline::before {
        left: 13px;
    }
    .timeline>div>.timeline-item {
        margin-left: 45px;
    }
    .btn-danger {
        color: #fff;
        background-color: #ff4d49;
        border-color: #ff4d49;
    }
    .btn-primary {
        color: #fff;
        background-color: #666cff;
        border-color: #666cff;
    }
    .btn-success {
        color: #fff;
        background-color: #72e128;
        border-color: #72e128;
    }
    .btn-warning {
        color: #fff;
        background-color: #fdb528;
        border-color: #fdb528;
    }
    .btn-info {
        color: #fff;
        background-color: #26c6f9;
        border-color: #26c6f9;
    }
</style>
<?php
if (COUNT($result) > 0) {
    echo '<div class="timeline">';
    for ($i=0; $i < COUNT($result); $i++) { 
        ?>
        <div>
            <i class="<?=$result[$i]['icon']?> bg-white border"></i>
            <div class="timeline-item">
                <span class="time"><i class="fas fa-clock"></i> <?=$result[$i]['waktu']?></span>
                <h3 class="timeline-header fw800"><?=$result[$i]['header']?></h3>
                <div class="timeline-body">
                    <?php if ($result[$i]['header'] == 'TTD Perjadin Pegawai' || $result[$i]['header'] == 'TTD N.Perjadin / P.Meeting') { echo '<span class="ffSystemUi fw600">'.$result[$i]['tanggal'].'</span> - '; } ?><?=$result[$i]['deskripsi']?>

                    <?php
                    if ($result[$i]['header'] == 'Pelaporan Penugasan') {
                        ?>
                        <br>
                        <div style="color: <?=$result[$i]['fontColor']?>;background: <?=$result[$i]['bgColor']?>;border-radius: 5px;padding: 4px 8px;">
                            <span class="m-0 fs12 ffRoboto">Segera unggah laporan penugasan, dikarenakan batas waktu masa pelaporan <b><?=$result[$i]['keterangan']?></b> terhitung dari tanggal akhir penugasan.</span>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                <div class="timeline-footer">
                    <?php
                    if ($result[$i]['header'] == 'Pelaporan Penugasan') {
                        ?>
                        <a class="btn btn-default text-secondary btn-sm detail-st" id="<?=$result[$i]['id']?>">Rincian Surat Tugas</a>
                        <a class="btn btn-danger btn-sm unggah-laporan" id="<?=$result[$i]['id']?>">Unggah Laporan</a>
                        <?php
                    } else if ($result[$i]['header'] == 'TTD Perjadin Pegawai') {
                        ?>
                        <a class="btn btn-default text-secondary btn-sm preview-spj" id="<?=$result[$i]['id']?>:<?=$result[$i]['spj_id']?>">Rincian</a>
                        <a class="btn btn-primary btn-sm bubuhi-ttd" id="<?=$result[$i]['id']?>:<?=$result[$i]['spj_id']?>:<?=$result[$i]['spj_pelaksana_id']?>">Bubuhi Tanda Tangan</a>
                        <?php
                    } else if ($result[$i]['header'] == 'TTD N.Perjadin / P.Meeting') {
                        ?>
                        <a class="btn btn-primary btn-sm bubuhi-ttd-nonperjadin" id="<?=$result[$i]['id']?>">Bubuhi Tanda Tangan</a>
                        <?php
                    } else if ($result[$i]['header'] == 'Pengembalian Aset BMN') {
                        ?>
                        <a class="btn btn-warning btn-sm pengembalian-link" id="<?=site_url()?>ebmn/transaksi/pengembalian">Kembalikan Aset BMN</a>
                        <?php
                    } else if ($result[$i]['header'] == 'Survey Pengawasan') {
                        ?>
                        <a class="btn btn-success btn-sm share-link-survey" id="<?php echo site_url();?>api/survey/formulir/<?=base64_encode($result[$i]['tipe_survey'])?>/<?=base64_encode($result[$i]['id'])?>">Share Link Survey</a>
                        <?php
                    } else if ($result[$i]['header'] == 'TTD Berita Acara TL') {
                        ?>
                        <a class="btn btn-secondary btn-sm bubuhi-ttd-ba" id="<?=$result[$i]['id']?>">Bubuhi Tanda Tangan</a>
                        <?php
                    } 
                    ?>
                </div>
            </div>
        </div>
        <?php
    }
    echo '</div>';
} else {
    ?>
    <div class="alert alert-default alert-dismissible mb-0 bg-gray-light fs14">
        <i class="fa fa-info mr-2"></i>Belum ada reminder
    </div>
    <?php
}
?>
<script type="text/javascript">
    $(document).ready(function () {
        const Toast = Swal.mixin({
			toast: true,
			position: 'top-right',
			showConfirmButton: false,
			timer: 3000
		});

        $('.detail-st').on('click', function() {
            var id = $(this).attr('id');
            $.ajax({
                url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/'+btoa(id),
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

        $('.unggah-laporan').on('click', function() {
            var id = $(this).attr('id');
			window.open("<?php echo site_url();?>audit/manajemen/surat_tugas/?internal_id="+id, '_blank').focus();
		});

        $('.preview-spj').on('click', function() {
			var internal_id = $(this).attr("id").split(":")[0];
			var spj_id 		= $(this).attr("id").split(":")[1];
			var url         = '<?=site_url()?>espj/transaksi/pengajuan_review/'+btoa(internal_id)+'/'+btoa(spj_id);
			window.open(url, "_blank");
		});

        $('.bubuhi-ttd').on('click', function() {
			var internal_id      = $(this).attr("id").split(":")[0];
			var spj_id 		     = $(this).attr("id").split(":")[1];
			var spj_pelaksana_id = $(this).attr("id").split(":")[2];
			var url              = '<?=site_url()?>api/espj/spj_pelaksana_ttd/'+btoa(internal_id)+'/'+btoa(spj_id)+'/'+btoa(spj_pelaksana_id);
			window.open(url, "_blank");
		});

        $('.bubuhi-ttd-nonperjadin').on('click', function() {
			var spj_non_id = $(this).attr("id");
			var url = '<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/'+btoa(spj_non_id);
			window.open(url, "_blank");
		});

        $('.bubuhi-ttd-ba').on('click', function() {
			var internal_tlhp_ba_id = $(this).attr("id");
			var url = '<?=site_url()?>api/tlhp/internal_lhp_ba_detail/'+btoa(internal_tlhp_ba_id);
			window.open(url, "_blank");
		});

        $('.pengembalian-link').on('click', function() {
			var link = $(this).attr("id");
			var url = link;
			window.open(url, "_blank");
		});

        $('.share-link-survey').on('click', function() {
			var url = $(this).attr('id');
			ClipboardJS.copy(url);
			Toast.fire({
				icon: 'success',
				title: 'Link survey telah di copy.'
			})
		});
    });
</script>