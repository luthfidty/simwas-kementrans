<div class="row">
	<div class="col-sm-4">
		<table class="table table-sm table-bordered">
			<thead>
				<tr class="fw800">
					<td align="center">Job Grade</td>
					<td align="center">Jumlah</td>
				</tr>
			</thead>
			<tbody>
				<?php
				if ($result) {
					$tjumlah = 0;
					foreach ($result as $row) {
						$tjumlah += $row->jumlah;
						?>
						<tr>
							<td align="center"><?=strtoupper(strtolower($row->kelas_jabatan))?></td>
							<td align="center"><?=$row->jumlah?></td>
						</tr>
						<?php
					}
				} else {
					?>
					<tr>
						<td colspan="2" align="center">Data tidak tersedia</td>
					</tr>
					<?php
				}
				?>
			</tbody>
			<tfoot>
				<tr class="fw800">
					<td align="center">Jumlah</td>
					<td align="center"><?=$tjumlah?></td>
				</tr>
			</tfoot>
		</table>
	</div>
	<div class="col-sm-8">
		<div id="chart-kelas-jabatan" style="height: 300px;"></div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		loadChartKelasJabatan();
	});

	function loadChartKelasJabatan() {
		Highcharts.chart('chart-kelas-jabatan', {
			chart: {
				plotBackgroundColor: null,
				plotBorderWidth: null,
				plotShadow: false,
				type: 'pie'
			},
			title: {
				text: 'Komposisi pegawai berdasarkan Kelas Jabatan',
				align: 'left'
			},
			credits: {
				enabled: false
			},
			tooltip: {
				pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
			},
			accessibility: {
				point: {
					valueSuffix: '%'
				}
			},
			plotOptions: {
				pie: {
					allowPointSelect: true,
					cursor: 'pointer',
					dataLabels: {
						enabled: true,
						format: '<b>{point.name}</b>: {point.percentage:.1f} %'
					}
				}
			},
			series: [{
				name: 'Jumlah',
				colorByPoint: true,
				data: [
					<?php
					foreach ($result as $row) {
						?>
						{
							name: 'GRADE <?=strtoupper(strtolower($row->kelas_jabatan))?>',
							y: <?=$row->jumlah?>
						},
						<?php
					}
					?>
					]
			}]
		});
	}
</script>