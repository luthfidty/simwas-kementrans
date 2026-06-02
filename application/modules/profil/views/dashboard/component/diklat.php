<div class="row">
    <div class="col-sm-12 mb-1">
        <div class="row">
            <div class="col-sm-9">
                <h5 class="fs14">Total Jam Pelajaran Tahun <?=$tahun?></h5>
            </div>
            <div class="col-sm-3">
                <h5 class="fs14 float-right"><i class="fa <?php if ($all->jumlah_jam >= 20) { echo 'fa-check mr-1 text-success'; } else { echo 'fa-warning mr-1 text-warning'; }?>"></i><span class="fw800 ffSystemUi <?php if ($all->jumlah_jam >= 20) { echo 'text-success'; } else { echo 'text-warning'; }?>"><?=rupiah2($all->jumlah_jam)?></span> / <span class="fw800 ffSystemUi <?php if ($all->jumlah_jam >= 20) { echo 'text-success'; } else { echo 'text-warning'; }?>">20</span></h5>
            </div>
        </div>
    </div>
    <div class="col-sm-12 mb-3">
        <div class="progress" style="background: #d8d8d8;">
            <div class="progress-bar progress-bar-success progress-bar-striped active" role="progressbar" aria-valuenow="<?=round($persentase_diklat)?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=round($persentase_diklat)?>%">
                <b><?=round($persentase_diklat)?>%</b>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <ul class="list-group list-group-unbordered ffRoboto fs14 mb-0">
            <li class="list-group-item py-2 cpointer open-detail-diklat" id="<?=$tahun?>:<?=$pegawai_id?>:TEKNIS" title="Lihat Rincian Diklat Teknis">
                Riwayat Diklat Teknis <a class="float-right"><span class="badge badge-primary bg-primary2 fs12"><?=rupiah2($teknis->jumlah_jam)?> JP</span></a>
            </li>
            <li class="list-group-item py-2 cpointer open-detail-diklat" id="<?=$tahun?>:<?=$pegawai_id?>:FUNGSIONAL" title="Lihat Rincian Diklat Fungsional">
                Riwayat Diklat Fungsional <a class="float-right"><span class="badge badge-primary bg-primary2 fs12"><?=rupiah2($fungsional->jumlah_jam)?> JP</span></a>
            </li>
            <li class="list-group-item py-2 cpointer open-detail-diklat" id="<?=$tahun?>:<?=$pegawai_id?>:STRUKTURAL" title="Lihat Rincian Diklat Struktural">
                Riwayat Diklat Struktural <a class="float-right"><span class="badge badge-primary bg-primary2 fs12"><?=rupiah2($struktural->jumlah_jam)?> JP</span></a>
            </li>
        </ul>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $('.open-detail-diklat').on('click', function() {
            var tahun      = $(this).attr('id').split(':')[0];
            var pegawai_id = $(this).attr('id').split(':')[1];
            var kategori   = $(this).attr('id').split(':')[2];

            $.ajax({
                url: '<?php echo site_url();?>profil/dashboard/diklat_detail/'+btoa(tahun)+'/'+btoa(pegawai_id)+'/'+btoa(kategori),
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
    });
</script>