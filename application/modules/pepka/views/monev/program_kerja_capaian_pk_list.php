<div class="card card-body shadow-none border mb-0 p-0">
    <table class="table table-sm" id="datatablex">
        <?php
        if ($result) {
            $sasaran = '';
            foreach ($result as $row) {
                if ($kategori == 2) {
                    $satuan     = $row->satuan_target_tahunan;
                    $target     = $row->target_tahun;
                    $capaian    = $row->capaian_tahun_sd_bulan;
                    $persentase = $row->persen_capaian_tahun;
                } else {
                    $satuan = $row->satuan_target_bulanan;
                    if ($bulan == 1) {
                        $target  = $row->target_bulan_1;
                        $capaian = $row->capaian_bulan_1;
                    } else if ($bulan == 2) {
                        $target  = $row->target_bulan_2;
                        $capaian = $row->capaian_bulan_2;
                    } else if ($bulan == 3) {
                        $target  = $row->target_bulan_3;
                        $capaian = $row->capaian_bulan_3;
                    } else if ($bulan == 4) {
                        $target  = $row->target_bulan_4;
                        $capaian = $row->capaian_bulan_4;
                    } else if ($bulan == 5) {
                        $target  = $row->target_bulan_5;
                        $capaian = $row->capaian_bulan_5;
                    } else if ($bulan == 6) {
                        $target  = $row->target_bulan_6;
                        $capaian = $row->capaian_bulan_6;
                    } else if ($bulan == 7) {
                        $target  = $row->target_bulan_7;
                        $capaian = $row->capaian_bulan_7;
                    } else if ($bulan == 8) {
                        $target  = $row->target_bulan_8;
                        $capaian = $row->capaian_bulan_8;
                    } else if ($bulan == 9) {
                        $target  = $row->target_bulan_9;
                        $capaian = $row->capaian_bulan_9;
                    } else if ($bulan == 10) {
                        $target  = $row->target_bulan_10;
                        $capaian = $row->capaian_bulan_10;
                    } else if ($bulan == 11) {
                        $target  = $row->target_bulan_11;
                        $capaian = $row->capaian_bulan_11;
                    } else {
                        $target  = $row->target_bulan_12;
                        $capaian = $row->capaian_bulan_12;
                    }
                    $persentase = ($target / $capaian) * 100;
                }
                
                if ($sasaran != $row->sasaran) {
                    $no = 1;
                    ?>
                    <tr>
                        <td colspan="6" class="fw800" style="background:#e1e1e1;"><i class="fa fa-angle-double-right mr-2"></i><?=$row->sasaran?></td>
                    </tr>
                    <tr>
                        <td align="center" width="1%" class="fw800">No</td>
                        <td align="center" width="60%" class="fw800">Indikator Kinerja</td>
                        <td align="center" width="10%" class="fw800">Satuan Target</td>
                        <td align="center" width="10%" class="fw800">Target</td>
                        <td align="center" width="10%" class="fw800">Capaian</td>
                        <td align="center" width="10%" class="fw800">%</td>
                    </tr>
                    <?php
                }
                ?>
                <tr data-toggle="collapse" data-target="#tr-<?=$row->id?>" aria-expanded="false" aria-controls="tr-<?=$row->id?>" class="accordion-toggle">
                    <td align="center"><?=$no++?></td>
                    <td><?=$row->indikator_kinerja?></td>
                    <td><?=$satuan?></td>
                    <td align="center"><?=$target?></td>
                    <td align="center"><?=$capaian?></td>
                    <td align="center"><?=$persentase?>%</td>
                </tr>
                <tr>
                    <td class="hiddenRow p-0" colspan="6">
						<div class="accordian-body collapse" id="tr-<?=$row->id?>" data-parent="#datatablex">
                            <table class="table table-sm mb-0">
                                <tr>
                                    <td width="20%">Penjelasan Target</td>
                                    <td width="1%">:</td>
                                    <td><?=$row->penjelasan_target_bulan?></td>
                                </tr>
                                <tr>
                                    <td>Keterangan Capaian</td>
                                    <td width="1%">:</td>
                                    <td><?=$row->keterangan_capaian_bulan?></td>
                                </tr>
                            </table>
                        </div>
                    </td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
                </tr>
                <?php
                $sasaran = $row->sasaran;
            }
        } else {
            ?>
            <div class="alert mb-0" role="alert">
               <i class="fa fa-warning mr-2"></i>Capaian Perjanjian Kinerja Tidak Tersedia
            </div>
            <?php
        }
        ?>
    </table>
</div>