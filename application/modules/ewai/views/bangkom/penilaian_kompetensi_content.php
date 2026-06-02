<div class="form-group row mb-0">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-2 col-form-label text-black">Periode Asesmen</div>
            <div class="col-sm-1 col-form-label text-black text-center">:</div>
            <div class="col-sm-3 col-form-label text-black"><?php if ($header->tahun != '') { echo $header->tahun; } else { echo $tahun; } ?></div>
        </div>
    </div>
</div>
<div class="form-group row mb-0">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-2 col-form-label text-black">Nama Pegawai</div>
            <div class="col-sm-1 col-form-label text-black text-center">:</div>
            <div class="col-sm-6 col-form-label text-black"><?php if ($header->nama_pegawai != '') { echo $header->nama_pegawai; } else { echo $nama; } ?></div>
        </div>
    </div>
</div>
<div class="form-group row">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-2 col-form-label text-black">Jabatan Saat Ini</div>
            <div class="col-sm-1 col-form-label text-black text-center">:</div>
            <div class="col-sm-6 col-form-label text-black"><?php if ($header->jabatan_nama != '') { echo $header->jabatan_nama; } else { echo $jabatan; } ?></div>
        </div>
    </div>
</div>
<div class="form-group row">
    <div class="col-sm-7">
        <table class="table table-sm table-bordered border mb-0">
            <thead>
                <tr>
                    <td align="center" class="text-dark align-middle">Jenjang pada Saat Asesmen</td>
                    <td align="center" class="text-dark align-middle" width="35%">Kesenjangan Kompetensi (Gap)</td>
                    <td align="center" class="text-dark align-middle" width="15%">Nilai Asesmen</td>
                    <td align="center" class="text-dark align-middle" width="15%">Kategori Nilai Asesmen</td>
                    <td align="center" class="text-dark align-middle" width="15%">Prioritas Kesenjangan Kompetensi</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-dark" style="background:#fff3cc;" align="center">
                        <!-- <?php if ($target->jenjang != '') { echo $target->jenjang; } else { echo '-'; } ?> -->
                    </td>
                    <td class="text-dark fw800" style="background:#fff3cc;"><?=$kelompok->nama?></td>
                    <td class="text-dark" style="background:#fff3cc;" align="center"><?=$target->nilai * 1?></td>
                    <td class="text-dark" style="background:#fff3cc;" align="center">
                        <!-- <?php if ($target->kategori_nilai != '') { echo $target->kategori_nilai; } else { echo '-'; } ?> -->
                    </td>
                    <td class="text-dark" style="background:#fff3cc;" align="center">
                        <!-- <?php if ($target->prioritas != '') { echo $target->prioritas; } else { echo '-'; } ?> -->
                    </td>
                </tr>
                <?php
                $subkelompok_nama  = [];
                $subkelompok_nilai = [];
                foreach ($subkelompok as $rowsub) {
                    $valsub = $this->wai_gap_kompetensi_detail_model->get_list_by_matriks($header->id, $kelompok_id, $rowsub->id, 'REALISASI');

                    $subkelompok_nama[]  = $rowsub->nama;
                    $subkelompok_nilai[] = $valsub->nilai * 1;
                    ?>
                    <tr>
                        <td class="text-dark" align="center"><?php if ($valsub->jenjang != '') { echo $valsub->jenjang; } else { echo '-'; } ?></td>
                        <td class="text-dark"><?=$rowsub->nama?></td>
                        <td class="text-dark" align="center"><?=$valsub->nilai * 1?></td>
                        <td class="text-dark" align="center"><?php if ($valsub->kategori_nilai != '') { echo $valsub->kategori_nilai; } else { echo '-'; } ?></td>
                        <td class="text-dark" align="center"><?php if ($valsub->prioritas != '') { echo $valsub->prioritas; } else { echo '-'; } ?></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
    <div class="col-sm-5">
        <?php
        if ($subkelompok) {
            ?>
            <div id="spider-chart"></div>
            <script type="text/javascript">
                $(document).ready(function(){
                    var subkelompok = <?= json_encode($subkelompok_nama) ?>;
                    var valSub      = <?= json_encode($subkelompok_nilai) ?>;
                    var target      = <?= json_encode(array_fill(0, count($subkelompok), (int)$target->nilai)) ?>;
    
                    Highcharts.chart('spider-chart', {
                        chart: {
                            polar: true,
                            type: 'line',
                            backgroundColor: '#ffffff',
                        },
    
                        title: {
                            text: '<?=$kelompok->nama?>',
                            style: {
                                color: '#000'
                            },
                            x: -80
                        },
    
                        pane: {
                            size: '80%'
                        },
    
                        xAxis: {
                            categories: subkelompok,
                            tickmarkPlacement: 'on',
                            lineWidth: 0,
                            gridLineColor: '#dddddd',
                            labels: {
                                style: {
                                    color: '#000'
                                }
                            }
                        },
    
                        yAxis: {
                            gridLineInterpolation: 'polygon',
                            lineWidth: 0,
                            min: 0,
                            gridLineColor: '#dddddd',
                            labels: {
                                style: {
                                    color: '#000'
                                }
                            }
                        },
    
                        tooltip: {
                            shared: true,
                            pointFormat: '<span style="color:{series.color}">{series.name}: <b>{point.y:..2f}</b><br/>'
                        },
    
                        legend: {
                            align: 'right',
                            verticalAlign: 'middle',
                            layout: 'vertical',
                            itemStyle: {
                                color: '#000'
                            }
                        },
    
                        exporting: {
                            enabled: false
                        },
    
                        series: [{
                            name: 'Asesmen',
                            data: valSub,
                            pointPlacement: 'on',
                            color: '#176182',
                            dataLabels: {
                                enabled: false
                            },
                            showInLegend: true
                        }, {
                            name: 'Level',
                            data: target,
                            pointPlacement: 'on',
                            color: '#e97133',
                            dataLabels: {
                                enabled: false
                            },
                            showInLegend: true
                        }],
    
                        plotOptions: {
                            series: {
                                marker: {
                                    enabled: true,
                                    radius: 6
                                },
                                dataLabels: {
                                    enabled: false
                                }
                            }
                        },
    
                        responsive: {
                            rules: [{
                                condition: {
                                    maxWidth: 500
                                },
                                chartOptions: {
                                    title: {
                                        x: 0
                                    },
                                    legend: {
                                        align: 'center',
                                        verticalAlign: 'bottom',
                                        layout: 'horizontal'
                                    },
                                    pane: {
                                        size: '70%'
                                    }
                                }
                            }]
                        }
    
                    });
                });
            </script>
            <?php
        }
        ?>
    </div>
</div>