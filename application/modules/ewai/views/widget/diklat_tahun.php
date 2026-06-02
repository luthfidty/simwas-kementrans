<div class="row">
	<div class="col-sm-12">
		<div id="chart-diklat-tahun"></div>
	</div>
	<div class="col-sm-12" style="max-height: 300px;overflow: auto;">
		<table class="table table-sm table-bordered">
			<thead>
				<tr class="fw800">
					<td align="center">Tahun</td>
					<td align="center">Jumlah Diklat</td>
					<td align="center">Jumlah Jam Pelajaran</td>
				</tr>
			</thead>
			<tbody>
				<?php
				if ($per_tahun) {
					$tjumlah = 0;
					$tjp     = 0;
					foreach ($per_tahun as $row) {
						$tjumlah += $row->jumlah;
						$tjp     += $row->jam_pelajaran;
						?>
						<tr>
							<td align="center"><?=$row->tahun?></td>
							<td align="center"><?=rupiah2($row->jumlah)?></td>
							<td align="center"><?=rupiah2($row->jam_pelajaran)?> Jam</td>
						</tr>
						<?php
					}
				} else {
					?>
					<tr>
						<td colspan="3" align="center">Data tidak tersedia</td>
					</tr>
					<?php
				}
				?>
			</tbody>
			<tfoot>
				<tr class="fw800">
					<td align="center">Jumlah</td>
					<td align="center"><?=rupiah2($tjumlah)?></td>
					<td align="center"><?=rupiah2($tjp)?> Jam</td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		loadChartDiklatTahun();
	});

	function loadChartDiklatTahun() {
		Highcharts.chart('chart-diklat-tahun', {

			chart: {
				type: 'column'
			},

			title: {
				text: 'Komposisi Diklat Per Tahun'
			},

			credits: {
				enabled: false
			},

			legend: {
				align: 'bottom',
				verticalAlign: 'end',
				layout: 'vertical'
			},

			xAxis: {
				categories: [
					<?php
					foreach ($per_tahun as $row) {
						?>
						'<?=$row->tahun?>',
						<?php
					}
					?>
					],
				labels: {
					x: -10
				}
			},

			yAxis: {
				allowDecimals: false,
				title: {
					text: 'Jam Pelajaran'
				}
			},

			series: [{
				name: 'Jam Pelajaran',
				data: [
					<?php
					foreach ($per_tahun as $row) {
						?>
						<?=$row->jam_pelajaran?>,
						<?php
					}
					?>
					]
			}],

			responsive: {
				rules: [{
					condition: {
						maxWidth: 500
					},
					chartOptions: {
						legend: {
							align: 'center',
							verticalAlign: 'bottom',
							layout: 'horizontal'
						},
						yAxis: {
							labels: {
								align: 'left',
								x: 0,
								y: -5
							},
							title: {
								text: null
							}
						},
						subtitle: {
							text: null
						},
						credits: {
							enabled: false
						}
					}
				}]
			}
		});

		document.getElementById('small').addEventListener('click', function () {
			chart.setSize(400);
		});

		document.getElementById('large').addEventListener('click', function () {
			chart.setSize(600);
		});

		document.getElementById('auto').addEventListener('click', function () {
			chart.setSize(null);
		});
	}
</script>