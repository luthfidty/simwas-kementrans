<div class="row">
    <div class="col-sm-3">
        <div class="card-body rounded-lg text-center shadow-none border mb-0 p-2">
            <h5 class="fw600 fs16 ffSystemUi mb-0">
				<img class="mb-1" src="<?php echo base_url(); ?>uploads/icon/icon-pagu.png" style="width: 20%;">
                <br>
                Rp<?=rupiah2($pagu->nilai_anggaran)?>,-
                <br>
                <span class="fw200">Pagu</span>
            </h5>
        </div>
        <br>
        <div class="card-body rounded-lg text-center shadow-none border mb-0 p-2">
            <h5 class="fw600 fs16 ffSystemUi mb-0">
				<img class="mb-1" src="<?php echo base_url(); ?>uploads/icon/icon-realisasi.png" style="width: 20%;">
                <br>
                Rp<?=rupiah2($realisasi->nilai_anggaran)?>,-
                <br>
                <span class="fw200">Realisasi</span>
            </h5>
        </div>
    </div>
    <div class="col-sm-9">
        <div id="chart-pagu-realisasi2" style="height:300px;"></div>
    </div>
    <div class="col-sm-12">
        <h5 class="fs14"><b class="text-danger">*</b> Pagu anggaran <b class="ffSystemUi"><?=$satuan_kerja->nama?></b> TA <?=$tahun?> sebesar <b class="ffSystemUi">Rp<?=rupiah2($pagu->nilai_anggaran)?>,-</b> dengan capaian realisasi anggaran sebesar <b class="ffSystemUi">Rp<?=rupiah2($realisasi->nilai_anggaran)?>,-</b> (<b class="ffSystemUi"><?=round($persentase_realisasi, 2)?>%</b>) dan sisa anggaran sebesar <b class="ffSystemUi">Rp<?=rupiah2($sisa)?>,-</b> (<b class="ffSystemUi"><?=round($persentase_sisa, 2)?>%</b>)</h5>
    </div>
</div>
<script>
    Highcharts.chart('chart-pagu-realisasi2', {
        chart: {
            type: 'bar'
        },
        title: {
            text: 'Realisasi Pagu Anggaran Tahun <?=$tahun?>',
            align: 'left'
        },
        xAxis: {
            categories: ['Anggaran'],
            gridLineWidth: 1,
            lineWidth: 0
        },
        yAxis: {
            min: 0,
            title: {
                text: 'Persentase',
                align: 'high'
            },
            labels: {
                overflow: 'justify'
            },
            gridLineWidth: 0
        },
        tooltip: {
            valueSuffix: '%'
        },
        plotOptions: {
            bar: {
                borderRadius: '50%',
                dataLabels: {
                    enabled: true
                },
                groupPadding: 0.1
            },
            series: {
                dataLabels: {
                    enabled: true,
                    formatter: function() {
                        return this.y+'%';
                    }
                }
            }
        },
        legend: {
            borderWidth: 1,
            backgroundColor:
                Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
            shadow: true
        },
        credits: {
            enabled: false
        },
        series: [{
            name: 'Pagu',
            data: [100],
            color: '#1e4ba6'
        }, {
            name: 'Realisasi',
            data: [<?=round($persentase_realisasi, 2)?>],
            color: '#72e128'
        }]
    });
</script>