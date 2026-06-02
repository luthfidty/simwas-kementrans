<?php
if ($result) {
    foreach ($result as $row) {
        if ($row->tipe_pengawasan == 'Audit') { 
            $bg_tipe = '#666cff'; 
        } else if ($row->tipe_pengawasan == 'Reviu') { 
            $bg_tipe = '#26c6f9'; 
        } else if ($row->tipe_pengawasan == 'Evaluasi') { 
            $bg_tipe = '#444'; 
        } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { 
            $bg_tipe = '#ff4d49'; 
        } else if ($row->tipe_pengawasan == 'Non Audit') { 
            $bg_tipe = '#72e128'; 
        } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { 
            $bg_tipe = '#fdb528'; 
        } else { 
            $bg_tipe = ''; 
            $ft_color = '';
        }

		$lokasi = $this->audit_internal_surat_tugas_model->get_surat_tugas_lokasi($row->id);
        ?>
        <div class="callout callout-danger shadow-none cpointer detail-penugasan mb-2" id="<?=$row->id?>" style="border-left-color:<?=$bg_tipe?>;border-top: 1px solid #d5d5d5;border-right: 1px solid #d5d5d5;border-bottom: 1px solid #d5d5d5;">
            <h5 class="fs14 ffSystemUi mb-1">
                <span class="fw600"><?php if ($row->tim_kerja != '') { echo $row->tim_kerja; } else { echo $row->satuan_kerja; } ?></span>
                <span class="float-right text-gray fw200 fs12"><i class="fa fa-calendar-o mr-1"></i><?=tanggal6($row->start_date, $row->end_date)?></span>
            </h5>
            <span class="fs14">
                <?php if ($row->judul != '') { echo $row->judul; } else { echo 'Belum ada judul'; } ?>
            </span>
            <span class="d-block">
                <?php
                if ($lokasi)
                {
                    foreach ($lokasi as $row_lokasi)
                    {
                        if ($row->jenis_perjadin == 1)
                        {
                            ?>
                            <span class="badge badge-default mr-2 mt-1">
                                <i class="ion-android-pin"></i> <?=$row_lokasi->negara_nama?>
                            </span>
                            <?php
                        }
                        else
                        {
                            ?>
                            <span class="badge badge-default mr-2 mt-1">
                                <i class="ion-android-pin"></i> <?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?>
                            </span>
                            <?php
                        }
                    }
                }
                ?>
                <?php if ($row->tipe_pengawasan != '') { echo "<span class='badge badge-default mr-2 mt-1'>".$row->tipe_pengawasan."</span>"; } ?>
				<?php if ($row->program_prioritas == 1) { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-1'><i class='fa fa-check-circle text-success mr-1'></i> Program Prioritas</span>"; } ?>
				<?php if (trim($row->st_nomor) != '') { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-1'><i class='ion-clipboard mr-1'></i> ".$row->st_nomor."</span>"; } else { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> Penomoran ST Belum dibuat</span>"; } ?>
            </span>
        </div>
        <?php
    }
} else {
    ?>
    <div class="callout callout-danger shadow-none mb-2" style="border-top: 1px solid #d5d5d5;border-right: 1px solid #d5d5d5;border-bottom: 1px solid #d5d5d5;">
        <h5 class="fs14 ffSystemUi mb-0">
            <span class="fw600">Belum ada penugasan</span>
        </h5>
    </div>
    <?php
}
?>
<script type="text/javascript">
    $(document).ready(function () {
        $('.count-penugasan-<?=$kategori?>').html('(<?=COUNT($result)?>)');

        $('.detail-penugasan').on('click', function() {
            var id = $(this).attr('id');
			window.open("<?php echo site_url();?>audit/manajemen/surat_tugas/?internal_id="+id, '_blank').focus();
		});
    });
</script>