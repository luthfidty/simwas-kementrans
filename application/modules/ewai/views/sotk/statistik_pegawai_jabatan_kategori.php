<div class="row">
	<div class="col-sm-12">
		<div id="chart-jabatan-kategori"></div>
	</div>
	<div class="col-sm-12">
		<table class="table table-sm table-bordered" id="table-jabatan-kategori">
			<thead>
				<tr class="fw800">
					<td align="center">Jabatan</td>
					<td align="center">Jumlah</td>
				</tr>
			</thead>
			<tbody>
				<?php
				$total_keseluruhan = 0;
				
				if (!empty($kategori)) {
					foreach ($kategori as $jabatan => $jumlah) {
						$total_keseluruhan += $jumlah;
						?>
						<tr>
							<td align="center"><?=$jabatan?></td>
							<td align="center"><?=$jumlah?></td>
						</tr>
						<?php
					}
				}
				?>
			</tbody>
			<tfoot>
				<tr class="fw800">
					<td align="center">Jumlah</td>
					<td align="center"><?=$total_keseluruhan?></td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		loadChartJabatanKategori();

		$("#table-jabatan-kategori").dataTable({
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

	function loadChartJabatanKategori() {
		var chartData = [
			<?php
			if (!empty($kategori)) {
				foreach ($kategori as $jabatan => $jumlah) {
					if ($jumlah > 0) {
						?>
						{
							name: '<?=$jabatan?>',
							y: <?=$jumlah?>
						},
						<?php
					}
				}
			}
			?>
		];

		Highcharts.chart('chart-jabatan-kategori', {
			chart: {
				plotBackgroundColor: null,
				plotBorderWidth: null,
				plotShadow: false,
				type: 'pie'
			},
			title: {
				text: 'Komposisi Pegawai Berdasarkan Jenis Jabatan',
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
				data: chartData
			}]
		});
	}
</script>