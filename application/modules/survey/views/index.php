<style type="text/css">
	.radius-shadow-none {
		box-shadow: none;
		border-radius: 20px;
		border-bottom: 2px solid #3c8dbc;
	}
	.fclightblue {
		color: #3c8dbc;
	}
	.fcdarkblue {
		color: #003c7b;
	}
	.content-wrapper {
		background: whitesmoke;
	}
	.open-detail {
		cursor: pointer;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-4">
				<div class="card radius-shadow-none">
					<div class="card-body" style="overflow: auto;">
						<div class="row">
							<div class="col-lg-12">
								<div style="padding: 15px;">
									<center>
										<h2 class="mb-3"><b class="fw800 fclightblue">ONLINE SURVEY</b></h2> 
									</center>
								</div>
							</div>
							<div class="col-lg-12">
								<img src="<?php echo base_url(); ?>uploads/icon/survey.png" alt="User Image" style="width: 100%;text-align-last: center;margin-bottom: 20px;">
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
			foreach ($result as $row) 
			{
				$sugestion = $this->survey_model->get_survey_sugestion_group($row->id);
				$responden = $this->survey_model->get_survey_response($row->id);
				?>
				<div class="col-lg-4 ffRoboto open-detail" id="<?=$row->id?>">
					<div id="chart-<?=$row->id?>" class="radius-shadow-none" style="padding-top: 15px;padding-bottom: 15px;height: 420px;width: 100%;background: white;"></div>
				</div>
				<script>
					$(document).ready(function() {
						var chart_<?=$row->id?> = new CanvasJS.Chart("chart-<?=$row->id?>", {
							theme: "light1",
							exportEnabled: false,
							animationEnabled: true,
							title:{
								text: "<?=COUNT($responden)?> \nResponden",
								verticalAlign: "center",
								dockInsidePlotArea: true,
								fontColor: "#ff6384",
								fontSize: 22,
								fontFamily: "arial",
								fontWeight: "bold",
								horizontalAlign: "center",
							},
							subtitles: [{
								text: "<?=$row->judul?>",
								fontSize: 16,
								fontFamily: "Roboto",
							}],
							legend:{
								cursor: "pointer",
								fontSize: 12,
								itemclick: explodePie
							},
							data: [{
								type: "doughnut",
								showInLegend: true,
								toolTipContent: "{name}: <strong>{y}%</strong>",
								indexLabel: "{n} ({y})%",
								dataPoints: [
								<?php
								$response_all = $this->survey_model->get_survey_response_answer_group($row->id, 'ALL');
								$response_all_jumlah = COUNT($response_all);
								foreach ($sugestion as $row_sugestion) 
								{
									$response = $this->survey_model->get_survey_response_answer_group($row->id, $row_sugestion->label);
									$response_jumlah = COUNT($response);
									$response_persentase = ($response_jumlah / $response_all_jumlah) * 100;
									?>
									{ y: <?=round($response_persentase, 2)?>, n: "<?=$response_jumlah?>", name: "<?=$row_sugestion->label?>", exploded: false },
									<?php
								}
								?>
								]
							}]
						});
						chart_<?=$row->id?>.render();
					});

					function explodePie (e) {
						if(typeof (e.dataSeries.dataPoints[e.dataPointIndex].exploded) === "undefined" || !e.dataSeries.dataPoints[e.dataPointIndex].exploded) {
							e.dataSeries.dataPoints[e.dataPointIndex].exploded = true;
						} else {
							e.dataSeries.dataPoints[e.dataPointIndex].exploded = false;
						}
						e.chart.render();

					}
				</script>
				<?php
			}
			?>
		</div>
	</div>
</section>
<div id="activator"></div>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script type="text/javascript">
	$(document).ready(function() {
		$('.open-detail').bind('click', function(e) {
			e.preventDefault();
			var survey_id = $(this).attr("id");
			var url = '<?php echo site_url();?>survey/transaksi/survey_response/'+btoa(survey_id);
			window.open(url,'_blank');
		});
	});
</script>