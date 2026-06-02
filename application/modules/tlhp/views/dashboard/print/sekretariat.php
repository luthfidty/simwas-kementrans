<!DOCTYPE html>
<html>
<head>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta charset="utf-8">
	<title><?php echo isset($page_title) ? "{$page_title} : " : ''; e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom'); ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : '';?></title>
	<style type="text/css">
	.fs14 {
		font-size: 14px;
	}
	.fs12 {
		font-size: 12px;
	}
	.fs10 {
		font-size: 10px;
	}
	.fs8 {
		font-size: 8px;
	}
	.fw800 {
		font-weight: 800;
	}
	.fw600 {
		font-weight: 600;
	}
	.fw400 {
		font-weight: 400;
	}
	.fw200 {
		font-weight: 200;
	}
	.mb-1 {
		margin-bottom: 1rem;
	}
	.mb-2 {
		margin-bottom: 2rem;
	}
	.ml-1 {
		margin-left: 1rem;
	}
	.ml-2 {
		margin-left: 2rem;
	}
	.mt-1 {
		margin-top: 1rem;
	}
	.mt-2 {
		margin-top: 2rem;
	}
	.mr-1 {
		margin-right: 1rem;
	}
	.mr-2 {
		margin-right: 2rem;
	}
	.fcwhite {
		color: white;
	}
	.table-bordered {
		border: 1px solid #000;
	}
	.table {
		width: 100%;
		margin-bottom: 1rem;
		color: #212529;
		background-color: transparent;
	}
	table {
		display: table;
		border-collapse: collapse;
		box-sizing: border-box;
		text-indent: initial;
		border-spacing: 2px;
		border-color: grey;
	}
	thead {
		display: table-header-group;
		vertical-align: middle;
		border-color: inherit;
	}
	tr {
		display: table-row;
		vertical-align: inherit;
		border-color: inherit;
	}
	.table-bordered thead td, .table-bordered thead th {
		border-bottom-width: 1px;
	}
	.table-bordered td, .table-bordered th {
		border: 1px solid #000;
	}
	.table td, .table th {
		padding: .75rem;
		vertical-align: top;
		/*border-top: 1px solid #000;*/
	}
	.table-sm td, .table-sm th {
		padding: .3rem;
	}
	td {
		display: table-cell;
		vertical-align: inherit;
	}
	.tvalign {
		vertical-align: middle !important;
	}
</style>
<script>
	var chart = new CanvasJS.Chart("chartContainer", {
		theme: "light2",
		exportEnabled: true,
		animationEnabled: true,
		title: {
			text: "Desktop Browser Market Share in 2016"
		},
		data: [{
			type: "pie",
			startAngle: 25,
			toolTipContent: "<b>{label}</b>: {y}%",
			showInLegend: "true",
			legendText: "{label}",
			indexLabelFontSize: 16,
			indexLabel: "{label} - {y}%",
			dataPoints: [
			{ y: 51.08, label: "Chrome" },
			{ y: 27.34, label: "Internet Explorer" },
			{ y: 10.62, label: "Firefox" },
			{ y: 5.02, label: "Microsoft Edge" },
			{ y: 4.07, label: "Safari" },
			{ y: 1.22, label: "Opera" },
			{ y: 0.44, label: "Others" }
			]
		}]
	});
	chart.render();
</script>
</head>
<body>
	<center>
		<h4 class="fs12 fw800"><?=$toolbar_title?></h4>
	</center>
	<div id="chartContainer" style="height: 370px; width: 100%;"></div>
	<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
</body>
</html>