<figure class="highcharts-figure">
    <div id="chart-tiket-kategori"></div>
</figure>
<table class="table table-sm table-bordered">
    <?php
    $total_tiket = 0;
    foreach ($kategori as $row_kategori) {
        $jumlah_tiket = $this->pasti_tiket_model->get_statistik_tiket_status($layanan_id, $bulan, $tahun, 'ALL', $row_kategori->id);
        $total_tiket += COUNT($jumlah_tiket);
        ?>
        <tr>
            <td width="70%"><?=$row_kategori->nama?></td>
            <td width="1%">:</td>
            <td align="center"><?=COUNT($jumlah_tiket)?> Tiket</td>
        </tr>
        <?php
    }
    ?>
</table>
<script type="text/javascript">
	$(document).ready(function () {
        Highcharts.chart('chart-tiket-kategori', {
            chart: {
                type: 'pie',
                height: 550,
                custom: {},
                events: {
                    render() {
                        const chart = this,
                            series = chart.series[0];
                        let customLabel = chart.options.chart.custom.label;

                        if (!customLabel) {
                            customLabel = chart.options.chart.custom.label =
                                chart.renderer.label(
                                    'Total<br/>' +
                                    '<strong><?=$total_tiket?> Tiket</strong>'
                                )
                                    .css({
                                        color: '#000',
                                        textAnchor: 'middle'
                                    })
                                    .add();
                        }

                        const x = series.center[0] + chart.plotLeft,
                            y = series.center[1] + chart.plotTop -
                            (customLabel.attr('height') / 2);

                        customLabel.attr({
                            x,
                            y
                        });
                        // Set font size based on chart diameter
                        customLabel.css({
                            fontSize: `${series.center[2] / 12}px`
                        });
                    }
                }
            },
            accessibility: {
                point: {
                    valueSuffix: '%'
                }
            },
            title: {
                text: 'Persentase Per Kategori Layanan'
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.0f}%</b>'
            },
            legend: {
                align: 'center',
                verticalAlign: 'bottom',
                layout: 'horizontal',
                itemStyle: {
                    fontSize: '13px',
                    fontWeight: 'bold'
                },
                itemMarginBottom: 8,
                width: 500,
                itemWidth: 250, // biar jadi 2 kolom kalau cukup
            },
            plotOptions: {
                series: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    borderRadius: 8,
                    dataLabels: [{
                        enabled: false,
                        distance: 20,
                        format: '{point.name}'
                    }, {
                        enabled: true,
                        distance: -15,
                        format: '{point.percentage:.0f}%',
                        style: {
                            fontSize: '0.9em'
                        }
                    }],
                    showInLegend: true
                }
            },
            series: [{
                name: 'Registrations',
                colorByPoint: true,
                innerSize: '75%',
                data: [
                    <?php
                    foreach ($kategori as $row_kategori) {
                        $jumlah_tiket = $this->pasti_tiket_model->get_statistik_tiket_status($layanan_id, $bulan, $tahun, 'ALL', $row_kategori->id);
                        ?>
                        {
                            name: '<?=$row_kategori->nama?>',
                            y: <?=COUNT($jumlah_tiket)?>
                        },
                        <?php
                    }
                    ?>
                ]
            }]
        });
    });
</script>