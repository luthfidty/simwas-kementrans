<div class="row">
	<div class="col-sm-12">
		<div id="chart-jabatan"></div>
	</div>
	<div class="col-sm-12">
		<table class="table table-sm table-bordered" id="table-jabatan">
			<thead>
				<tr class="fw800">
					<td align="center">Jenjang Jabatan</td>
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
</div>
<script type="text/javascript">
	$(document).ready(function () {
		loadChartJabatan();

		$("#table-jabatan").dataTable({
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

	function loadChartJabatan() {
		Highcharts.chart('chart-jabatan', {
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