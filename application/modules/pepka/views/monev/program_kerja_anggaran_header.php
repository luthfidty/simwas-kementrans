<?php
function singkat_angka($n, $presisi=1) {
	if ($n < 900) {
		$format_angka = number_format($n, $presisi);
		$simbol = '';
	} else if ($n < 900000) {
		$format_angka = number_format($n / 1000, $presisi);
		$simbol = 'rb';
	} else if ($n < 900000000) {
		$format_angka = number_format($n / 1000000, $presisi);
		$simbol = 'jt';
	} else if ($n < 900000000000) {
		$format_angka = number_format($n / 1000000000, $presisi);
		$simbol = 'M';
	} else {
		$format_angka = number_format($n / 1000000000000, $presisi);
		$simbol = 'T';
	}
 
	if ( $presisi > 0 ) {
		$pisah = '.' . str_repeat( '0', $presisi );
		$format_angka = str_replace( $pisah, '', $format_angka );
	}
	
	return $format_angka . $simbol;
}
?>
<div class="row">
    <div class="col-sm-3 align-self-center">
        <div class="card-body rounded-lg shadow-none mb-0 float-right">
            <table class="table table-sm">
                <tr>
                    <td class="border-0 fs16 ffSystemUi fw600"><span class="badge rounded-circle mr-2" style="background:#a6cf98;">&nbsp;&nbsp;&nbsp;</span> Realisasi</td>
                    <td class="border-0 fs16 ffSystemUi fw600" align="right"><?=$persentase_realisasi?>%</td>
                </tr>
                <tr>
                    <td class="border-0 fs16 ffSystemUi fw600"><span class="badge rounded-circle mr-2" style="background:#5d6e9e;">&nbsp;&nbsp;&nbsp;</span> Sisa</td>
                    <td class="border-0 fs16 ffSystemUi fw600" align="right"><?=$persentase_sisa?>%</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="col-sm-4">
        <div id="chart-pagu-realisasi" style="height:300px;"></div>
    </div>
    <div class="col-sm-5 align-self-center">
        <div class="card-body rounded-lg shadow-none border mb-0">
            <table class="table table-sm">
                <tr>
                    <td class="border-0 fs14 ffSystemUi fw400" colspan="3">Jumlah (Dalam Milyar Rupiah)</td>
                </tr>
                <tr>
                    <td class="border-0 fs16 ffSystemUi fw600" width="50%">Belanja Barang</td>
                    <td class="border-0 fs16 ffSystemUi fw600" width="1%" align="center">:</td>
                    <td class="border-0 fs16 ffSystemUi fw600" width="50%" align="right">Rp<?=rupiah2($belanja_barang->nilai_anggaran)?></td>
                </tr>
                <tr>
                    <td class="border-0 fs16 ffSystemUi fw600" width="50%">Belanja Modal</td>
                    <td class="border-0 fs16 ffSystemUi fw600" width="1%" align="center">:</td>
                    <td class="border-0 fs16 ffSystemUi fw600" width="50%" align="right">Rp<?=rupiah2($belanja_modal->nilai_anggaran)?></td>
                </tr>
                <tr>
                    <td class="border-0 fs16 ffSystemUi fw600" width="50%">Belanja Pegawai</td>
                    <td class="border-0 fs16 ffSystemUi fw600" width="1%" align="center">:</td>
                    <td class="border-0 fs16 ffSystemUi fw600" width="50%" align="right">Rp<?=rupiah2($belanja_pegawai->nilai_anggaran)?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
<script>
    Highcharts.setOptions({
        colors: ['#a6cf98', '#5d6e9e']
    });
    var chart1 = new Highcharts.Chart({
        chart: {
            type: 'pie',
            renderTo: 'chart-pagu-realisasi',
            margin: [0, 0, 0, 0],
            spacingTop: 0,
            spacingBottom: 0,
            spacingLeft: 0,
            spacingRight: 0
        },
        credits: {
			enabled: false
		},
        title: {
            verticalAlign: 'middle',
            floating: true,
            text: '<?=rupiah2($pagu->nilai_anggaran)?><br>Total'
        },
        plotOptions: {
            pie: {
                size:'100%',
                dataLabels: {
                    enabled: false
                },
                innerSize: '70%'
            }
        },
        tooltip: {
            formatter: function() {
                return '<b>' + this.point.name + '</b>: Rp' + Highcharts.numberFormat(this.point.y, 0, ",", ".") + ' (<b>' + this.point.percentage.toFixed(2) + '%</b>)';
            }
        },
        series: [
            {
                name: 'Nilai',
                colorByPoint: true,
                data: [
                    {
                        name: 'Realisasi',
                        y: <?=$realisasi->nilai_anggaran?>
                    },
                    {
                        name: 'Sisa',
                        y: <?=$sisa?>
                    }
                ]
            }
        ]
    });
</script>