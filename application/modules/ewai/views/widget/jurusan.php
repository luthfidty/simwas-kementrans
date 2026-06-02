<div class="row">
	<div class="col-sm-8">
		<div id="chart-jurusan"></div>
	</div>
	<div class="col-sm-4">
		<table class="table table-sm table-bordered" id="table-jurusan">
			<thead>
				<tr class="fw800">
					<td align="center">Jurusan</td>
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
							<td align="center"><?=strtoupper(strtolower($row->pendidikan_jurusan))?></td>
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
</div>
<script type="text/javascript">
	$(document).ready(function () {
		loadChartJurusan();

		$("#table-jurusan").dataTable({
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"scrollY": 300,
			"scrollX": true,
			"info": false,
			"searching": false,
			"ordering": false
		});
	});

	function loadChartJurusan() {
		Highcharts.chart('chart-jurusan', {
			chart: {
				plotBackgroundColor: null,
				plotBorderWidth: null,
				plotShadow: false,
				type: 'pie'
			},
			title: {
				text: 'Komposisi pegawai berdasarkan Jurusan',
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
							name: '<?=strtoupper(strtolower($row->pendidikan_jurusan))?>',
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