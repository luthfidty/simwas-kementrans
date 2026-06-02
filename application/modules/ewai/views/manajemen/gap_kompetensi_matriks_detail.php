<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<?php echo form_open($this->uri->uri_string(), 'id="form-matriks" class="form-horizontal form-validation"'); ?>
			<div class="modal-header pb-3">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <div class="form-group row mb-0">
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-sm-2 col-form-label text-black">Periode Asesmen</div>
                            <div class="col-sm-1 col-form-label text-black text-center">:</div>
                            <div class="col-sm-3 col-form-label text-black"><?=$detail->tahun?></div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-sm-2 col-form-label text-black">Nama Pegawai</div>
                            <div class="col-sm-1 col-form-label text-black text-center">:</div>
                            <div class="col-sm-6 col-form-label text-black"><?=$detail->nama_pegawai?></div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-sm-2 col-form-label text-black">Jabatan Saat Ini</div>
                            <div class="col-sm-1 col-form-label text-black text-center">:</div>
                            <div class="col-sm-7 col-form-label text-black"><?=$detail->jabatan_nama?></div>
                        </div>
                    </div>
                </div>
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
                        <?php
                        foreach ($kelompok as $row) {
                            $subkelompok = $this->wai_subkelompok_kompetensi_model->get_list_by_kelompok_jabatan($row->id, $jabatan_id);
                            $val = $this->wai_gap_kompetensi_detail_model->get_list_by_matriks($gap_kompetensi_id, $row->id, '0', 'TARGET');
                            ?>
                            <tr>
                                <td class="text-dark" style="background:#fff3cc;" align="center">
                                    <!-- <?=$val->jenjang?> -->
                                </td>
                                <td class="text-dark fw800" style="background:#fff3cc;"><?=$row->nama?></td>
                                <td class="text-dark" style="background:#fff3cc;" align="center"><?=$val->nilai * 1?></td>
                                <td class="text-dark" style="background:#fff3cc;" align="center">
                                    <!-- <?=$val->kategori_nilai?> -->
                                </td>
                                <td class="text-dark" style="background:#fff3cc;" align="center">
                                    <!-- <?=$val->prioritas?> -->
                                </td>
                            </tr>
                            <?php
                            $subkelompok_nama  = [];
                            $subkelompok_nilai = [];
                            foreach ($subkelompok as $rowsub) {
                                $valsub = $this->wai_gap_kompetensi_detail_model->get_list_by_matriks($gap_kompetensi_id, $row->id, $rowsub->id, 'REALISASI');

                                $subkelompok_nama[]  = $rowsub->nama;
                                $subkelompok_nilai[] = $valsub->nilai * 1;
                                ?>
                                <tr>
                                    <td class="text-dark" align="center"><?=$valsub->jenjang?></td>
                                    <td class="text-dark"><?=$rowsub->nama?></td>
                                    <td class="text-dark" align="center"><?=$valsub->nilai * 1?></td>
                                    <td class="text-dark" align="center"><?=$valsub->kategori_nilai?></td>
                                    <td class="text-dark" align="center"><?=$valsub->prioritas?></td>
                                </tr>
                                <?php
                            }

                            if ($subkelompok) {
                                ?>
                                <tr>
                                    <td align="center" colspan="5" class="p-0">
                                        <div id="spider-chart-<?=$row->id?>"></div>
                                        <script>
                                            var subkelompok = <?= json_encode($subkelompok_nama) ?>;
                                            var valSub      = <?= json_encode($subkelompok_nilai) ?>;
                                            var target      = <?= json_encode(array_fill(0, count($subkelompok), (int)$val->nilai)) ?>;
                                            loadChart('<?=$row->id?>', '<?=$row->nama?>', subkelompok, valSub, target);
                                        </script>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>
<script type="text/javascript">
    function loadChart(id, name, subkelompok, valSub, target) {
        Highcharts.chart('spider-chart-'+id, {
            chart: {
                polar: true,
                type: 'line',
                backgroundColor: '#ffffff',
            },

            title: {
                text: name,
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
    }

	$(document).ready(function(){
		$("#form_modal").modal('show');
	});
</script>