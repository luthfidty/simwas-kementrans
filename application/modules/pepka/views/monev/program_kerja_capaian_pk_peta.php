<div class="row">
    <div class="col-sm-12">
        <table class="table table-sm table-ringkas table-bordered">
            <tr style="background:#13659d;color:white">
                <td colspan="<?=COUNT($result_itjen)?>" align="center"><h4 class="ffSystemUi fs18 mb-0">Inspektorat Jenderal</h4></td>
            </tr>
            <tr>
                <?php
                foreach ($result_itjen as $row_itjen) {
                    if ($kategori == 2) {
                        $satuan_itjen     = $row_itjen->satuan_target_tahunan;
                        $target_itjen     = $row_itjen->target_tahun;
                        $capaian_itjen    = $row_itjen->capaian_tahun_sd_bulan;
                        $persentase_itjen = $row_itjen->persen_capaian_tahun;
                    } else {
                        $satuan_itjen = $row_itjen->satuan_target_bulanan;
                        if ($bulan == 1) {
                            $target_itjen  = $row_itjen->target_bulan_1;
                            $capaian_itjen = $row_itjen->capaian_bulan_1;
                        } else if ($bulan == 2) {
                            $target_itjen  = $row_itjen->target_bulan_2;
                            $capaian_itjen = $row_itjen->capaian_bulan_2;
                        } else if ($bulan == 3) {
                            $target_itjen  = $row_itjen->target_bulan_3;
                            $capaian_itjen = $row_itjen->capaian_bulan_3;
                        } else if ($bulan == 4) {
                            $target_itjen  = $row_itjen->target_bulan_4;
                            $capaian_itjen = $row_itjen->capaian_bulan_4;
                        } else if ($bulan == 5) {
                            $target_itjen  = $row_itjen->target_bulan_5;
                            $capaian_itjen = $row_itjen->capaian_bulan_5;
                        } else if ($bulan == 6) {
                            $target_itjen  = $row_itjen->target_bulan_6;
                            $capaian_itjen = $row_itjen->capaian_bulan_6;
                        } else if ($bulan == 7) {
                            $target_itjen  = $row_itjen->target_bulan_7;
                            $capaian_itjen = $row_itjen->capaian_bulan_7;
                        } else if ($bulan == 8) {
                            $target_itjen  = $row_itjen->target_bulan_8;
                            $capaian_itjen = $row_itjen->capaian_bulan_8;
                        } else if ($bulan == 9) {
                            $target_itjen  = $row_itjen->target_bulan_9;
                            $capaian_itjen = $row_itjen->capaian_bulan_9;
                        } else if ($bulan == 10) {
                            $target_itjen  = $row_itjen->target_bulan_10;
                            $capaian_itjen = $row_itjen->capaian_bulan_10;
                        } else if ($bulan == 11) {
                            $target_itjen  = $row_itjen->target_bulan_11;
                            $capaian_itjen = $row_itjen->capaian_bulan_11;
                        } else {
                            $target_itjen  = $row_itjen->target_bulan_12;
                            $capaian_itjen = $row_itjen->capaian_bulan_12;
                        }
                        $persentase_itjen = ($target_itjen / $capaian_itjen) * 100;
                    }
                    ?>
                    <td width="10%" style="background:#c7d9f1;">
                        <h4 class="ffSystemUi fs16 text-center"><?=$row_itjen->indikator_kinerja?></h4>
                        <br>
                        <span class="ffSystemUi fs14 fw200">Target: <b class="fw800"><?=$target_itjen * 1?><?php if ($satuan_itjen == '%') { echo '%'; } ?></b></span>
                        <br>
                        <span class="ffSystemUi fs14 fw200">Capaian: <b class="fw800"><?=$capaian_itjen * 1?><?php if ($satuan_itjen == '%') { echo '%'; } ?></b></span>
                    </td>
                    <?php
                }
                ?>
            </tr>
        </table>
    </div>

    <div class="col-sm-7">
        <table class="table table-sm table-ringkas table-bordered mb-0">
            <tr style="background:#13659d;color:white">
                <td colspan="4" align="center"><h4 class="ffSystemUi fs18 mb-0">Inspektorat I s.d. II</h4></td>
            </tr>
            <tr style="background:#f2dedc;">
                <td align="center"><h4 class="ffSystemUi fs16 mb-0">IR I</h4></td>
                <td align="center"><h4 class="ffSystemUi fs16 mb-0">IR II</h4></td>
            </tr>
            <tr style="background:#f2dedc;">
                <td width="25%">
                    <?php
                    foreach ($result_ir1 as $row_ir1) {
                        if ($kategori == 2) {
                            $satuan_ir1     = $row_ir1->satuan_target_tahunan;
                            $target_ir1     = $row_ir1->target_tahun;
                            $capaian_ir1    = $row_ir1->capaian_tahun_sd_bulan;
                            $persentase_ir1 = $row_ir1->persen_capaian_tahun;
                        } else {
                            $satuan_ir1 = $row_ir1->satuan_target_bulanan;
                            if ($bulan == 1) {
                                $target_ir1  = $row_ir1->target_bulan_1;
                                $capaian_ir1 = $row_ir1->capaian_bulan_1;
                            } else if ($bulan == 2) {
                                $target_ir1  = $row_ir1->target_bulan_2;
                                $capaian_ir1 = $row_ir1->capaian_bulan_2;
                            } else if ($bulan == 3) {
                                $target_ir1  = $row_ir1->target_bulan_3;
                                $capaian_ir1 = $row_ir1->capaian_bulan_3;
                            } else if ($bulan == 4) {
                                $target_ir1  = $row_ir1->target_bulan_4;
                                $capaian_ir1 = $row_ir1->capaian_bulan_4;
                            } else if ($bulan == 5) {
                                $target_ir1  = $row_ir1->target_bulan_5;
                                $capaian_ir1 = $row_ir1->capaian_bulan_5;
                            } else if ($bulan == 6) {
                                $target_ir1  = $row_ir1->target_bulan_6;
                                $capaian_ir1 = $row_ir1->capaian_bulan_6;
                            } else if ($bulan == 7) {
                                $target_ir1  = $row_ir1->target_bulan_7;
                                $capaian_ir1 = $row_ir1->capaian_bulan_7;
                            } else if ($bulan == 8) {
                                $target_ir1  = $row_ir1->target_bulan_8;
                                $capaian_ir1 = $row_ir1->capaian_bulan_8;
                            } else if ($bulan == 9) {
                                $target_ir1  = $row_ir1->target_bulan_9;
                                $capaian_ir1 = $row_ir1->capaian_bulan_9;
                            } else if ($bulan == 10) {
                                $target_ir1  = $row_ir1->target_bulan_10;
                                $capaian_ir1 = $row_ir1->capaian_bulan_10;
                            } else if ($bulan == 11) {
                                $target_ir1  = $row_ir1->target_bulan_11;
                                $capaian_ir1 = $row_ir1->capaian_bulan_11;
                            } else {
                                $target_ir1  = $row_ir1->target_bulan_12;
                                $capaian_ir1 = $row_ir1->capaian_bulan_12;
                            }
                            $persentase_ir1 = ($target_ir1 / $capaian_ir1) * 100;
                        }
                        ?>
                        <div class="mb-3">
                            <h4 class="ffSystemUi fs12 fw200 mb-0"><?=$row_ir1->indikator_kinerja?></h4>
                            <h4 class="ffSystemUi fs12 fw200 mb-0">Target: <b class="fw800"><?=$target_ir1 * 1?><?php if ($satuan_ir1 == '%') { echo '%'; } ?></b></h4>
                            <h4 class="ffSystemUi fs12 fw200 mb-0">Capaian: <b class="fw800"><?=$capaian_ir1 * 1?><?php if ($satuan_ir1 == '%') { echo '%'; } ?></b></h4>
                        </div>
                        <?php
                    }
                    ?>
                </td>

                <td width="25%">
                    <?php
                    foreach ($result_ir2 as $row_ir2) {
                        if ($kategori == 2) {
                            $satuan_ir2     = $row_ir2->satuan_target_tahunan;
                            $target_ir2     = $row_ir2->target_tahun;
                            $capaian_ir2    = $row_ir2->capaian_tahun_sd_bulan;
                            $persentase_ir2 = $row_ir2->persen_capaian_tahun;
                        } else {
                            $satuan_ir2 = $row_ir2->satuan_target_bulanan;
                            if ($bulan == 1) {
                                $target_ir2  = $row_ir2->target_bulan_1;
                                $capaian_ir2 = $row_ir2->capaian_bulan_1;
                            } else if ($bulan == 2) {
                                $target_ir2  = $row_ir2->target_bulan_2;
                                $capaian_ir2 = $row_ir2->capaian_bulan_2;
                            } else if ($bulan == 3) {
                                $target_ir2  = $row_ir2->target_bulan_3;
                                $capaian_ir2 = $row_ir2->capaian_bulan_3;
                            } else if ($bulan == 4) {
                                $target_ir2  = $row_ir2->target_bulan_4;
                                $capaian_ir2 = $row_ir2->capaian_bulan_4;
                            } else if ($bulan == 5) {
                                $target_ir2  = $row_ir2->target_bulan_5;
                                $capaian_ir2 = $row_ir2->capaian_bulan_5;
                            } else if ($bulan == 6) {
                                $target_ir2  = $row_ir2->target_bulan_6;
                                $capaian_ir2 = $row_ir2->capaian_bulan_6;
                            } else if ($bulan == 7) {
                                $target_ir2  = $row_ir2->target_bulan_7;
                                $capaian_ir2 = $row_ir2->capaian_bulan_7;
                            } else if ($bulan == 8) {
                                $target_ir2  = $row_ir2->target_bulan_8;
                                $capaian_ir2 = $row_ir2->capaian_bulan_8;
                            } else if ($bulan == 9) {
                                $target_ir2  = $row_ir2->target_bulan_9;
                                $capaian_ir2 = $row_ir2->capaian_bulan_9;
                            } else if ($bulan == 10) {
                                $target_ir2  = $row_ir2->target_bulan_10;
                                $capaian_ir2 = $row_ir2->capaian_bulan_10;
                            } else if ($bulan == 11) {
                                $target_ir2  = $row_ir2->target_bulan_11;
                                $capaian_ir2 = $row_ir2->capaian_bulan_11;
                            } else {
                                $target_ir2  = $row_ir2->target_bulan_12;
                                $capaian_ir2 = $row_ir2->capaian_bulan_12;
                            }
                            $persentase_ir2 = ($target_ir2 / $capaian_ir2) * 100;
                        }
                        ?>
                        <div class="mb-3">
                            <h4 class="ffSystemUi fs12 fw200 mb-0"><?=$row_ir2->indikator_kinerja?></h4>
                            <h4 class="ffSystemUi fs12 fw200 mb-0">Target: <b class="fw800"><?=$target_ir2 * 1?><?php if ($satuan_ir2 == '%') { echo '%'; } ?></b></h4>
                            <h4 class="ffSystemUi fs12 fw200 mb-0">Capaian: <b class="fw800"><?=$capaian_ir2 * 1?><?php if ($satuan_ir2 == '%') { echo '%'; } ?></b></h4>
                        </div>
                        <?php
                    }
                    ?>
                </td>

            </tr>
        </table>
    </div>

    <div class="col-sm-5">
        <!-- <table class="table table-sm table-ringkas table-bordered mb-0">
            <tr style="background:#13659d;color:white">
                <td align="center"><h4 class="ffSystemUi fs18 mb-0">Sekretariat Inspektorat Jenderal</h4></td>
            </tr>
            <tr>
                <td style="background:#ebf2e0;">
                    <div class="row">
                        <?php
                        $sasaran = '';
                        foreach ($result_ses as $row_ses) {
                            if ($kategori == 2) {
                                $satuan_ses     = $row_ses->satuan_target_tahunan;
                                $target_ses     = $row_ses->target_tahun;
                                $capaian_ses    = $row_ses->capaian_tahun_sd_bulan;
                                $persentase_ses = $row_ses->persen_capaian_tahun;
                            } else {
                                $satuan_ses = $row_ses->satuan_target_bulanan;
                                if ($bulan == 1) {
                                    $target_ses  = $row_ses->target_bulan_1;
                                    $capaian_ses = $row_ses->capaian_bulan_1;
                                } else if ($bulan == 2) {
                                    $target_ses  = $row_ses->target_bulan_2;
                                    $capaian_ses = $row_ses->capaian_bulan_2;
                                } else if ($bulan == 3) {
                                    $target_ses  = $row_ses->target_bulan_3;
                                    $capaian_ses = $row_ses->capaian_bulan_3;
                                } else if ($bulan == 4) {
                                    $target_ses  = $row_ses->target_bulan_4;
                                    $capaian_ses = $row_ses->capaian_bulan_4;
                                } else if ($bulan == 5) {
                                    $target_ses  = $row_ses->target_bulan_5;
                                    $capaian_ses = $row_ses->capaian_bulan_5;
                                } else if ($bulan == 6) {
                                    $target_ses  = $row_ses->target_bulan_6;
                                    $capaian_ses = $row_ses->capaian_bulan_6;
                                } else if ($bulan == 7) {
                                    $target_ses  = $row_ses->target_bulan_7;
                                    $capaian_ses = $row_ses->capaian_bulan_7;
                                } else if ($bulan == 8) {
                                    $target_ses  = $row_ses->target_bulan_8;
                                    $capaian_ses = $row_ses->capaian_bulan_8;
                                } else if ($bulan == 9) {
                                    $target_ses  = $row_ses->target_bulan_9;
                                    $capaian_ses = $row_ses->capaian_bulan_9;
                                } else if ($bulan == 10) {
                                    $target_ses  = $row_ses->target_bulan_10;
                                    $capaian_ses = $row_ses->capaian_bulan_10;
                                } else if ($bulan == 11) {
                                    $target_ses  = $row_ses->target_bulan_11;
                                    $capaian_ses = $row_ses->capaian_bulan_11;
                                } else {
                                    $target_ses  = $row_ses->target_bulan_12;
                                    $capaian_ses = $row_ses->capaian_bulan_12;
                                }
                                $persentase_ses = ($target_ses / $capaian_ses) * 100;
                            }

                            if ($sasaran != $row_ses->sasaran) {
                                $bg = '#ebf2e0';
                            } else {
                                $bg = '#ffffff';
                            }
                            ?>
                            <div class="col-sm-3 mb-3" style="background:<?=$bg?>;">
                                <div class="p-2" style="border: 1px solid black !important;height:100%;">
                                    <h4 class="ffSystemUi fs12 fw200 mb-0"><?=$row_ses->indikator_kinerja?></h4>
                                    <h4 class="ffSystemUi fs12 fw200 mb-0">Target: <b class="fw800"><?=$target_ses * 1?><?php if ($satuan_ses == '%') { echo '%'; } ?></b></h4>
                                    <h4 class="ffSystemUi fs12 fw200 mb-0">Capaian: <b class="fw800"><?=$capaian_ses * 1?><?php if ($satuan_ses == '%') { echo '%'; } ?></b></h4>
                                </div>
                            </div>
                            <?php
                            $sasaran = $row_ses->sasaran;
                        }
                        ?>
                    </div>
                </td>
            </tr>
        </table> -->
        <table class="table table-sm table-ringkas table-bordered mb-0">
            <tr style="background:#13659d;color:white">
                <td align="center"><h4 class="ffSystemUi fs18 mb-0">Sekretariat Inspektorat Jenderal</h4></td>
            </tr>
            <tr>
                <td class="px-3 pt-3 pb-0" style="background:#ebf2e0;">
                    <div class="row">
                        <?php
                        $sasaran = ''; // Variabel untuk menyimpan sasaran sebelumnya
                        $colorIndex = 0; // Variabel untuk melacak perubahan warna
                        // Daftar warna untuk setiap sasaran
                        $colors = ['#ebf2e0', '#c4d69c', '#2ecc71', '#95a5a6', '#9b59b6', '#34495e']; // Daftar warna dinamis

                        foreach ($result_ses as $row_ses) {
                            // Tentukan target dan capaian sesuai kategori
                            if ($kategori == 2) {
                                $satuan_ses = $row_ses->satuan_target_tahunan;
                                $target_ses = $row_ses->target_tahun;
                                $capaian_ses = $row_ses->capaian_tahun_sd_bulan;
                                $persentase_ses = $row_ses->persen_capaian_tahun;
                            } else {
                                $target_ses = $row_ses->{"target_bulan_" . $bulan};
                                $capaian_ses = $row_ses->{"capaian_bulan_" . $bulan};
                                $persentase_ses = ($target_ses / $capaian_ses) * 100;
                            }

                            // Periksa jika sasaran berubah, maka ubah warna background
                            if ($sasaran != $row_ses->sasaran) {
                                // Ganti warna berdasarkan perubahan sasaran
                                $bg = $colors[$colorIndex % count($colors)]; // Pilih warna dari array $colors
                                $colorIndex++; // Increment color index untuk warna berikutnya
                            }

                            // Tampilkan data untuk indikator kinerja
                            echo '<div class="col-sm-3 mb-3">';
                            echo '<div class="p-2" style="border: 1px solid black !important;height:100%;background:' . $bg . ';">';
                            echo '<h4 class="ffSystemUi fs12 fw200 mb-0">' . $row_ses->indikator_kinerja . '</h4>';
                            echo '<h4 class="ffSystemUi fs12 fw200 mb-0">Target: <b class="fw800">' . ($target_ses * 1) . ($satuan_ses == '%' ? '%' : '') . '</b></h4>';
                            echo '<h4 class="ffSystemUi fs12 fw200 mb-0">Capaian: <b class="fw800">' . ($capaian_ses * 1) . ($satuan_ses == '%' ? '%' : '') . '</b></h4>';
                            echo '</div>';
                            echo '</div>';

                            // Update sasaran terakhir
                            $sasaran = $row_ses->sasaran;
                        }
                        ?>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</div>