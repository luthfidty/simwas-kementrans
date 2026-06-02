<figure class="highcharts-figure">
    <div id="chart-tiket-bulan"></div>
</figure>
<script type="text/javascript">
	$(document).ready(function () {
        Highcharts.chart('chart-tiket-bulan', {
            chart: {
                zooming: {
                    type: 'xy'
                }
            },
            title: {
                text: 'Persentase Jumlah Tiket Tahun <?=$tahun?>',
                align: 'left'
            },
            xAxis: [{
                categories: [
                    'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                    'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                ],
                crosshair: true
            }],
            yAxis: [{ // Primary yAxis
                labels: {
                    format: '{value}°C',
                    style: {
                        color: Highcharts.getOptions().colors[1]
                    }
                }
            }, { // Secondary yAxis
                title: {
                    text: 'Tiket',
                    style: {
                        color: Highcharts.getOptions().colors[0]
                    }
                },
                opposite: true
            }],
            tooltip: {
                shared: true
            },
            legend: {
                align: 'left',
                verticalAlign: 'top',
                backgroundColor:
                    Highcharts.defaultOptions.legend.backgroundColor || // theme
                    'rgba(255,255,255,0.25)'
            },
            series: [{
                name: 'Tiket',
                type: 'column',
                yAxis: 1,
                data: [
                    <?php
                    foreach ($list_bulan as $row_bulan => $b) {
                        $jumlah_tiket = $this->pasti_tiket_model->get_statistik_tiket_status($layanan_id, $row_bulan, $tahun, 'ALL', 'ALL');
                        ?>
                        <?=COUNT($jumlah_tiket)?>,
                        <?php
                    }
                    ?>
                ],
                tooltip: {
                    valueSuffix: ' Pengajuan'
                }
            }]
        });
    });
</script>