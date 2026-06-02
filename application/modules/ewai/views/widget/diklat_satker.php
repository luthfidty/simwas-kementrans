<div class="row">
	<div class="col-sm-12">
		<div id="chart-diklat-satker"></div>
	</div>
	<div class="col-sm-12">
		<table class="table table-sm table-bordered">
			<thead>
				<tr class="fw800">
					<td align="center">Satuan Kerja</td>
					<td align="center">Jumlah Diklat</td>
					<td align="center">Jumlah Jam Pelajaran</td>
				</tr>
			</thead>
			<tbody>
				<?php
				if ($per_satker) {
					$tjumlah = 0;
					$tjp     = 0;
					foreach ($per_satker as $row) {
						$tjumlah += $row->jumlah;
						$tjp     += $row->jam_pelajaran;
						?>
						<tr>
							<td align="center"><?=$row->satuan_kerja?></td>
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
		loadChartDiklatSatker();
	});

	function loadChartDiklatSatker() {
		Highcharts.chart('chart-diklat-satker', {
			chart: {
				plotBackgroundColor: null,
				plotBorderWidth: null,
				plotShadow: false,
				type: 'pie'
			},
			title: {
				text: 'Komposisi Diklat Per Satuan Kerja',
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
					foreach ($per_satker as $row) {
						?>
						{
							name: '<?=$row->satuan_kerja?>',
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