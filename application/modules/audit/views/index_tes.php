<link rel="stylesheet" href="<?php echo base_url();?>assets/simwas-assets/fullcalendar/dist/fullcalendar.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/simwas-assets/fullcalendar/dist/fullcalendar.print.min.css" media="print">
<script src="<?php echo base_url();?>assets/simwas-assets/moment/moment.js"></script>
<script src="<?php echo base_url();?>assets/simwas-assets/fullcalendar/dist/fullcalendar.min.js"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<style type="text/css">
	.fc-toolbar.fc-header-toolbar {
		margin-bottom: 0;
	}
	.fc-day-grid-event .fc-content {
		white-space: nowrap;
		overflow: hidden;
		color: white;
		font-weight: 700;
	}
	.fc-scroller{
		height: auto !important;
	}
	.img-circle-sm {
		border-radius: 50%;
		width: 32px;
		height: 32px;
		margin: 3px;
	}
	.fc-unthemed td.fc-today {
		background: #ffe68e;
	}
	.fc-toolbar.fc-header-toolbar {
		margin-bottom: 0;
		padding: 10px;
	}
	h2 {
		font-weight: 700;
		font-style: italic;
		font-size: 20px;
		background: #d6d6d6;
		color: #001832;
		padding: 5px;
		border-radius: 5px;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}
	.fc-event-time, .fc-event-title {
		padding: 0 1px;
		white-space: nowrap;
	}

	.fc-title {
		white-space: normal;
	}
	.fc-sat { color:red; }
	.fc-sun { color:red; }
	.alert-box {
		-webkit-animation: glowing 1000ms infinite;
		-moz-animation: glowing 1000ms infinite;
		-o-animation: glowing 1000ms infinite;
		animation: glowing 1000ms infinite;
	}

	@-webkit-keyframes glowing {
		0% { background-color: #B20000; -webkit-box-shadow: 0 0 3px #B20000; }
		50% { background-color: #FF0000; -webkit-box-shadow: 0 0 20px #FF0000; }
		100% { background-color: #B20000; -webkit-box-shadow: 0 0 3px #B20000; }
	}

	@-moz-keyframes glowing {
		0% { background-color: #B20000; -moz-box-shadow: 0 0 3px #B20000; }
		50% { background-color: #FF0000; -moz-box-shadow: 0 0 20px #FF0000; }
		100% { background-color: #B20000; -moz-box-shadow: 0 0 3px #B20000; }
	}

	@-o-keyframes glowing {
		0% { background-color: #B20000; box-shadow: 0 0 3px #B20000; }
		50% { background-color: #FF0000; box-shadow: 0 0 20px #FF0000; }
		100% { background-color: #B20000; box-shadow: 0 0 3px #B20000; }
	}

	@keyframes glowing {
		0% { background-color: #B20000; box-shadow: 0 0 3px #B20000; }
		50% { background-color: #FF0000; box-shadow: 0 0 20px #FF0000; }
		100% { background-color: #B20000; box-shadow: 0 0 3px #B20000; }
	}

	article.breadcrumbs {
		display: none;
	}

	.fc-ltr .fc-basic-view .fc-day-top .fc-day-number {
		font-size: 14px;
		font-family: 'Roboto';
	}

	.fc-unthemed td.fc-today {
		background: #ebeeff;
	}
</style>
<?php
function tanggal_indo($tanggal, $cetak_hari = false){
	$hari = array ( 1 =>    'Senin',
		'Selasa',
		'Rabu',
		'Kamis',
		'Jumat',
		'Sabtu',
		'Minggu'
	);

	$bulan = array (1 =>   'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	$split    = explode('-', $tanggal);
	$tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];

	if ($cetak_hari) {
		$num = date('N', strtotime($tanggal));
		return $hari[$num] . ', ' . $tgl_indo;
	}
	return $tgl_indo;
}

$hari_ini	  = date('Y-m-d');
$tanggal_indo = tanggal_indo(date('Y-m-d', strtotime($hari_ini)), true);

$list_tahun = array(
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);

$list_bulan = array(
	'01' => 'Januari',
	'02' => 'Februari',
	'03' => 'Maret',
	'04' => 'April',
	'05' => 'Mei',
	'06' => 'Juni',
	'07' => 'Juli',
	'08' => 'Agustus',
	'09' => 'September',
	'10' => 'Oktober',
	'11' => 'November',
	'12' => 'Desember',
);

if ($bulan == '01') 
{
	$nama_bulan = 'Januari';
}
else if ($bulan == '02')
{
	$nama_bulan = 'Februari';
}
else if ($bulan == '03')
{
	$nama_bulan = 'Maret';
}
else if ($bulan == '04')
{
	$nama_bulan = 'April';
}
else if ($bulan == '05')
{
	$nama_bulan = 'Mei';
}
else if ($bulan == '06')
{
	$nama_bulan = 'Juni';
}
else if ($bulan == '07')
{
	$nama_bulan = 'Juli';
}
else if ($bulan == '08')
{
	$nama_bulan = 'Agustus';
}
else if ($bulan == '09')
{
	$nama_bulan = 'September';
}
else if ($bulan == '10')
{
	$nama_bulan = 'Oktober';
}
else if ($bulan == '11')
{
	$nama_bulan = 'November';
}
else if ($bulan == '12')
{
	$nama_bulan = 'Desember';
}

function custom_echo($x, $length)
{
	if(strlen($x)<=$length)
	{
		echo $x;
	}
	else
	{
		$y=substr($x,0,$length) . '...';
		echo $y;
	}
}

function getDatesFromRange($start, $end, $format = 'Y-m-d') {
	$array = array();
	$interval = new DateInterval('P1D');

	$realEnd = new DateTime($end);
	$realEnd->add($interval);

	$period = new DatePeriod(new DateTime($start), $interval, $realEnd);

	foreach($period as $date) {                 
		$array[] = $date->format($format); 
	}
	return $array;
}
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-6">
				<?php
				if ($this->auth->user_id() == 582) 
				{
					?>
					<div class="card" style="box-shadow: none;background: #323d90;border-radius: 20px;">
						<div class="card-body" style="overflow: auto;">
							<div class="row">
								<div class="col-lg-5">
									<img src="<?php echo base_url(); ?>uploads/icon/welcome-audit.png" alt="User Image" style="width: 100%;text-align-last: center;">
								</div>
								<div class="col-lg-7" style="place-self: center;">
									<div class="pd-4 mt-2">
										<h6 style="line-height: 25px;"><b class="ffRoboto fcwhite fw400">Hallo <b><?=$current_user->display_name?></b>, selamat datang di aplikasi SIMWAS. Berikut halaman Dashboard terkait pelaksanaan kegiatan. Yuk pantau kegiatanmu disini, jangan sampai ketinggalan info terbaru yaa.</b></h6>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php
				}
				?>

				<div class="card">
					<div class="card-body" style="color: #001f3f;padding: 15px;border-radius: 5px 5px 0px 0px;">
						<body onload="digi()">
							<h5 class="audit-time fs16 ffRoboto" style=";margin: 0px;text-align-last: center;"><i class="fa fa-calendar"></i> <?=$tanggal_indo?> - <i class="fa fa-clock-o"></i> <b id="tt"></b></h5>
						</body>
					</div>
				</div>

				<div class="card">
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body" style="padding: 10px;">
						<div class="row" style="margin: 0px;">
							<div class="col-lg-4">
								<?=form_dropdown('bulan',$list_bulan,set_value('bulan',isset($bulan) ? $bulan : date('m')),'', "class='form-control select2' style='width:100%'")?>
							</div> 
							<div class="col-lg-4">
								<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($tahun) ? $tahun : date('Y')),'', "class='form-control select2' style='width:100%'")?>
							</div> 
							<div class="col-lg-4">
								<button type="submit" name="cari" value="cari" class="btn btn-default submit" style="width: 100%;"><i class="fa fa-search"></i> Cari</button>
							</div> 
						</div>
					</div>
					<?php echo form_close()?>
				</div>

				<div class="card p-0">
					<div id="calendar" class="m-0"></div>
				</div>
			</div>
			<div class="col-lg-6">
				<?php
				if ($this->auth->user_id() == 1 || $this->auth->role_id() == 6 || $this->auth->role_id() == 9) 
				{
					?>
					<div class="card card-navy card-outline card-outline-tabs" style="margin-bottom: 15px;">
						<div class="card-header p-0 border-bottom-0">
							<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
								<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title"><i class="icon fa fa-info alert-box" style="color: white;text-align-last: center;padding: 5px 15px;margin-top: -5px;border-radius: 5px;"></i> &nbsp;&nbsp;<b style="color: red;">Persetujuan</b> :</h3></li>
								<li class="nav-item">
									<a class="nav-link active" id="surat-tugas-tab" data-toggle="pill" href="#surat-tugas" role="tab" aria-controls="surat-tugas" aria-selected="true"><b><i class="ion-android-clipboard"></i> ST</b> <span class="badge badge-warning right"><?=count($result_st_approval)?></span></a>
								</li>
								<?php
								if ($this->auth->user_id() == 1 || $this->auth->role_id() == 6) 
								{
									?>
									<!-- <li class="nav-item">
										<a class="nav-link" id="kksar-sebelum-tanggapan-tab" data-toggle="pill" href="#kksar-sebelum-tanggapan" role="tab" aria-controls="kksar-sebelum-tanggapan" aria-selected="false"><b><i class="ion-clipboard"></i> KKSAR</b> <span class="badge badge-warning right"><?=count($result_kksar1)?></span></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="konsep-lhp-tab" data-toggle="pill" href="#konsep-lhp" role="tab" aria-controls="konsep-lhp" aria-selected="false"><b><i class="ion-clipboard"></i> Konsep LHP</b> <span class="badge badge-warning right"><?=count($result_konsep_lhp)?></span></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="database-tl-tab" data-toggle="pill" href="#database-tl" role="tab" aria-controls="database-tl" aria-selected="false"><b><i class="ion-android-checkmark-circle"></i> Database TL</b> <span class="badge badge-warning right"><?=count($result_kksar3)?></span></a>
									</li> -->
									<?php
								}
								?>
							</ul>
						</div>
						<div class="card-body" style="padding: 10px;max-height: 210px;overflow: auto;">
							<div class="tab-content" id="custom-tabs-four-tabContent">
								<div class="tab-pane fade active show" id="surat-tugas" role="tabpanel" aria-labelledby="surat-tugas-tab">
									<?php
									if ($result_st_approval) 
									{
										?>
										<table class="table table-sm" style="font-size: 14px;">
											<tbody>
												<?php
												foreach ($result_st_approval as $row) 
												{
													if ($row->foto != '') 
													{
														$foto_st = $row->foto;
													}
													else
													{
														$foto_st = base_url().'/assets/simwas-assets/dist/img/avatar5.png';
													}
													?>
													<tr>
														<td><img src="<?=$foto_st?>" class="img-circle-sm" alt="User Image" style="width: 32px;height: 32px;"></td>
														<td><?=$row->propose_name?></td>
														<td>Telah mengajukan surat tugas dengan nomor <b style="color: red;cursor: pointer;" id="detail-st-<?=$row->id?>"><?=$row->nomor?></b> dimohon persetujuannya. Terimakasih</td>
														<td width="15%"><i class="fa fa-calendar-alt" style="color: orange;"></i> <?=tanggal($row->tanggal_st)?></td>
														<td>
															<a id="approval-st-<?=$row->id?>" class="btn btn-default btn-xs" title="Rincian Data"><i class="fa fa-arrow-right"></i></a>
														</td>
													</tr>
													<script type="text/javascript">
														$('#approval-st-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_surat_tugas/<?=base64_encode($row->id)?>","_blank");
														});	
														$('#detail-st-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															$.ajax({
																url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($row->id)?>',
																dataType: 'html',
																beforeSend: function() {
																	$.blockUI({ css: { 
																		border: 'none', 
																		backgroundColor: '#000', 
																		'-webkit-border-radius': '10px', 
																		'-moz-border-radius': '10px', 
																		opacity: .5, 
																		color: '#fff'
																	} }); 
																},
																success: function (data) {
																	setTimeout(function(){ 
																		$.unblockUI();
																		$('#activator').html(data);
																	}, 500);
																}
															});
														});	
													</script>
													<?php
												}
												?>
											</tbody>
										</table>
										<?php
									}
									else
									{
										?>
										<div class="alert alert-danger alert-dismissible" style="background: #ff7368;">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<h6 class="m-0" style="font-weight: 800;"><i class="icon fa fa-ban"></i> Data belum tersedia</h6>
										</div>
										<?php
									}
									?>
								</div>
								<div class="tab-pane fade" id="kksar-sebelum-tanggapan" role="tabpanel" aria-labelledby="kksar-sebelum-tanggapan-tab">
									<?php
									if ($result_kksar1) 
									{
										?>
										<table class="table table-sm" style="font-size: 14px;">
											<tbody>
												<?php
												foreach ($result_kksar1 as $row_kksar1) 
												{
													?>
													<tr>
														<td width="20%" title="<?=$row_kksar1->auditor_nama?>">
															<i style="color:grey;" class="ion-android-person mr-1"> <?=custom_echo($row_kksar1->auditor_nama, 17)?></i>
														</td>
														<td><b style="color: red;cursor: pointer;" id="detail-st-kksar1-<?=$row_kksar1->id?>"><?=$row_kksar1->nomor?></b></td>
														<td colspan="2">
															<i style="color:grey;" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_kksar1->file_pendukung?>" target="_blank" title="<?=$row_kksar1->file_pendukung?>"><?=custom_echo($row_kksar1->file_pendukung, 35)?></a></i>
															<?php
															if (trim($row_kksar1->keterangan) != '') 
															{
																?>
																<br>
																<i style="color:grey;"><b>Keterangan</b> : <?=$row_kksar1->keterangan?></i>
																<?php
															}
															?>
														</td>
														<td width="10%">
															<div class="btn-group">
																<button type="button" class="btn btn-default btn-sm">Action</button>
																<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																	<span class="sr-only">Toggle Dropdown</span>
																	<div class="dropdown-menu" role="menu">
																		<a class="dropdown-item" id="lihat-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-eye mr-1"></i> Lihat KKSAR</a>
																		<a class="dropdown-item" id="approval-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval KKSAR</a>
																		<?php
																		if ($row_kksar1->tipe == 'INPUT') 
																		{
																			?>
																			<a class="dropdown-item" id="cetak-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-printer-outline mr-1"></i> Cetak DHP</a>
																			<?php
																		}
																		else
																		{
																			?>
																			<a class="dropdown-item" id="download-kksar1-<?=$row_kksar1->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-download-outline mr-1"></i> Download</a>
																			<?php
																		}
																		?>
																	</div>
																</button>
															</div>
														</td>
													</tr>
													<script type="text/javascript">
														$(document).ready(function () {
															$('#detail-st-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
																e.preventDefault();
																$.ajax({
																	url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($row_kksar1->internal_id)?>',
																	dataType: 'html',
																	beforeSend: function() {
																		$.blockUI({ css: { 
																			border: 'none', 
																			backgroundColor: '#000', 
																			'-webkit-border-radius': '10px', 
																			'-moz-border-radius': '10px', 
																			opacity: .5, 
																			color: '#fff'
																		} }); 
																	},
																	success: function (data) {
																		setTimeout(function(){ 
																			$.unblockUI();
																			$('#activator').html(data);
																		}, 500);
																	}
																});
															});	
															$('#lihat-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($row_kksar1->internal_id)?>/<?=base64_encode($row_kksar1->id)?>/<?=base64_encode('lihat')?>","_blank");
															});	
															$('#approval-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_manage/<?=base64_encode($row_kksar1->internal_id)?>/<?=base64_encode($row_kksar1->id)?>/<?=base64_encode('approval')?>","_blank");
															});	
															$('#cetak-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_kksar_cetak/<?=base64_encode($row_kksar1->internal_id)?>/<?=base64_encode($row_kksar1->id)?>","_blank");
															});	
															$('#download-kksar1-<?=$row_kksar1->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?=base_url().'uploads/lampiran/'.$row_kksar1->file_pendukung?>","_blank");
															});
														});
													</script>
													<?php
												}
												?>
											</tbody>
										</table>
										<?php
									}
									else
									{
										?>
										<div class="alert alert-danger alert-dismissible" style="background: #ff7368;">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<h6 class="m-0" style="font-weight: 800;"><i class="icon fa fa-ban"></i> Data belum tersedia</h6>
										</div>
										<?php
									}
									?>
								</div>
								<div class="tab-pane fade" id="konsep-lhp" role="tabpanel" aria-labelledby="konsep-lhp-tab">
									<?php
									if ($result_konsep_lhp) 
									{
										?>
										<table class="table table-sm" style="font-size: 14px;">
											<tbody>
												<?php
												foreach ($result_konsep_lhp as $row_konsep_lhp) 
												{
													?>
													<tr>
														<td width="20%" title="<?=$row_konsep_lhp->auditor_nama?>">
															<i style="color:grey;" class="ion-android-person mr-1"> <?=custom_echo($row_konsep_lhp->auditor_nama, 17)?></i>
														</td>
														<td><b style="color: red;cursor: pointer;" id="detail-st-konsep-lhp-<?=$row_konsep_lhp->id?>"><?=$row_konsep_lhp->nomor?></b></td>
														<td colspan="2">
															<i style="color:grey;" class="ion-android-attach mr-1"> <a href="<?=base_url().'uploads/lampiran/'.$row_konsep_lhp->file_pendukung?>" target="_blank" title="<?=$row_konsep_lhp->file_pendukung?>"><?=custom_echo($row_konsep_lhp->file_pendukung, 35)?></a></i>
															<?php
															if (trim($row_konsep_lhp->keterangan) != '') 
															{
																?>
																<br>
																<i style="color:grey;"><b>Keterangan</b> : <?=$row_konsep_lhp->keterangan?></i>
																<?php
															}
															?>
														</td>
														<td width="10%">
															<div class="btn-group">
																<button type="button" class="btn btn-default btn-sm">Action</button>
																<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																	<span class="sr-only">Toggle Dropdown</span>
																	<div class="dropdown-menu" role="menu">
																		<a class="dropdown-item" id="lihat-konsep-lhp-<?=$row_konsep_lhp->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-eye mr-1"></i> Lihat Konsep LHP</a>
																		<a class="dropdown-item" id="approval-konsep-lhp-<?=$row_konsep_lhp->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval Konsep LHP</a>
																		<a class="dropdown-item" id="download-konsep-lhp-<?=$row_konsep_lhp->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-download-outline mr-1"></i> Download Konsep LHP</a>
																	</div>
																</button>
															</div>
														</td>
													</tr>
													<script type="text/javascript">
														$(document).ready(function () {
															$('#detail-st-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
																e.preventDefault();
																$.ajax({
																	url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($row_konsep_lhp->internal_id)?>',
																	dataType: 'html',
																	beforeSend: function() {
																		$.blockUI({ css: { 
																			border: 'none', 
																			backgroundColor: '#000', 
																			'-webkit-border-radius': '10px', 
																			'-moz-border-radius': '10px', 
																			opacity: .5, 
																			color: '#fff'
																		} }); 
																	},
																	success: function (data) {
																		setTimeout(function(){ 
																			$.unblockUI();
																			$('#activator').html(data);
																		}, 500);
																	}
																});
															});	
															$('#lihat-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp_manage/<?=base64_encode('lihat')?>/<?=base64_encode($row_konsep_lhp->id)?>","_blank");
															});	
															$('#approval-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_lhp_manage/<?=base64_encode('approval')?>/<?=base64_encode($row_konsep_lhp->id)?>","_blank");
															});	
															$('#download-konsep-lhp-<?=$row_konsep_lhp->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?=base_url().'uploads/lampiran/'.$row_konsep_lhp->file_pendukung?>","_blank");
															});	
														});
													</script>
													<?php
												}
												?>
											</tbody>
										</table>
										<?php
									}
									else
									{
										?>
										<div class="alert alert-danger alert-dismissible" style="background: #ff7368;">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<h6 class="m-0" style="font-weight: 800;"><i class="icon fa fa-ban"></i> Data belum tersedia</h6>
										</div>
										<?php
									}
									?>
								</div>
								<div class="tab-pane fade" id="database-tl" role="tabpanel" aria-labelledby="database-tl-tab">
									<?php
									if ($result_kksar3) 
									{
										?>
										<table class="table table-sm" style="font-size: 14px;">
											<tbody>
												<?php
												foreach ($result_kksar3 as $row_kksar3) 
												{
													$this->db->select("COUNT(*) as jumlah_temuan", false);
													$this->db->from("z_audit_internal_kksar_temuan");
													$this->db->where("internal_kksar_id", $row_kksar3->id);
													$this->db->where("deleted", 0);
													$temuan = $this->db->get()->row();

													$this->db->select("COUNT(*) as jumlah_rekomendasi", false);
													$this->db->from("z_audit_internal_kksar_rekomendasi");
													$this->db->where("internal_kksar_id", $row_kksar3->id);
													$this->db->where("deleted", 0);
													$rekomendasi = $this->db->get()->row();
													?>
													<tr>
														<td width="20%" title="<?=$row_kksar3->auditor_nama?>">
															<i style="color:grey;" class="ion-android-person mr-1"> <?=custom_echo($row_kksar3->auditor_nama, 17)?></i>
														</td>
														<td><b style="color: red;cursor: pointer;" id="detail-st-kksar3-<?=$row_kksar3->id?>"><?=$row_kksar3->nomor?></b></td>
														<td>
															<i style="color:grey;" class="ion-ios-search-strong mr-1"> <?=rupiah($temuan->jumlah_temuan)?> Temuan</i>
														</td>
														<td>
															<i style="color:grey;" class="ion-android-checkmark-circle mr-1"> <?=rupiah($rekomendasi->jumlah_rekomendasi)?> Rekomendasi</i>
														</td>
														<td width="10%">
															<div class="btn-group">
																<button type="button" class="btn btn-default btn-sm">Action</button>
																<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																	<span class="sr-only">Toggle Dropdown</span>
																	<div class="dropdown-menu" role="menu">
																		<a class="dropdown-item" id="lihat-kksar3-<?=$row_kksar3->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-eye mr-1"></i> Lihat Data TL</a>
																		<a class="dropdown-item" id="approval-kksar3-<?=$row_kksar3->id?>" style="font-size: 14px;    border-bottom: 1px dashed #c1c1c1;"><i class="ion-android-checkmark-circle mr-1"></i> Approval Data TL</a>
																	</div>
																</button>
															</div>
														</td>
													</tr>
													<script type="text/javascript">
														$(document).ready(function () {
															$('#detail-st-kksar3-<?=$row_kksar3->id?>').bind('click', function(e) {
																e.preventDefault();
																$.ajax({
																	url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($row_kksar3->internal_id)?>',
																	dataType: 'html',
																	beforeSend: function() {
																		$.blockUI({ css: { 
																			border: 'none', 
																			backgroundColor: '#000', 
																			'-webkit-border-radius': '10px', 
																			'-moz-border-radius': '10px', 
																			opacity: .5, 
																			color: '#fff'
																		} }); 
																	},
																	success: function (data) {
																		setTimeout(function(){ 
																			$.unblockUI();
																			$('#activator').html(data);
																		}, 500);
																	}
																});
															});
															$('#lihat-kksar3-<?=$row_kksar3->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_databasetl_manage/<?=base64_encode($row_kksar3->internal_id)?>/<?=base64_encode($row_kksar3->id)?>/<?=base64_encode('lihat')?>","_blank");
															});	
															$('#approval-kksar3-<?=$row_kksar3->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan_databasetl_manage/<?=base64_encode($row_kksar3->internal_id)?>/<?=base64_encode($row_kksar3->id)?>/<?=base64_encode('approval')?>","_blank");
															});
														});
													</script>
													<?php
												}
												?>
											</tbody>
										</table>
										<?php
									}
									else
									{
										?>
										<div class="alert alert-danger alert-dismissible" style="background: #ff7368;">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<h6 class="m-0" style="font-weight: 800;"><i class="icon fa fa-ban"></i> Data belum tersedia</h6>
										</div>
										<?php
									}
									?>
								</div>
							</div>
						</div>
					</div>
					<?php
				}
				?>

				<div class="card card-navy card-outline card-outline-tabs" style="margin: 0px;">
					<div class="card-header p-0 border-bottom-0">
						<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
							<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title"><i class="icon fa fa-info-circle" style="color: gray;"></i> Jadwal Kegiatan :</h3></li>
							<li class="nav-item">
								<a class="nav-link" id="perencanaan-tab" data-toggle="pill" href="#perencanaan" role="tab" aria-controls="perencanaan" aria-selected="false"><b><i class="ion-android-clipboard"></i> Perencanaan</b> <span class="badge badge-info right"><?=count($records_perencanaan_audit)?></span></a>
							</li>
							<li class="nav-item">
								<a class="nav-link active" id="pelaksanaan-tab" data-toggle="pill" href="#pelaksanaan" role="tab" aria-controls="pelaksanaan" aria-selected="true"><b><i class="ion-clipboard"></i> Pelaksanaan</b> <span class="badge badge-info right"><?=count($records_pelaksanaan_audit)?></span></a>
							</li>
						</ul>
					</div>
					<div class="card-body" style="padding: 10px;max-height: 510px;overflow: auto;">
						<div class="tab-content" id="custom-tabs-four-tabContent">
							<div class="tab-pane fade" id="perencanaan" role="tabpanel" aria-labelledby="perencanaan-tab">
								<?php
								if ($records_perencanaan_audit) 
								{
									?>
									<table class="table table-sm" style="font-size: 14px;">
										<thead>
											<tr>
												<td>No</td>
												<td>Nomor</td>
												<td>Kegiatan</td>
											</tr>
										</thead>
										<tbody>
											<?php
											$no_perencanaan = 1;
											foreach ($records_perencanaan_audit as $row_perencanaan) 
											{
												$this->db->select("a.*, b.foto, b.nama as auditor_nama, b.gelar_depan, b.gelar_belakang, c.posisi_name", false);
												$this->db->from("z_audit_internal_plan_auditor a");
												$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
												$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
												$this->db->where("a.internal_id", $row_perencanaan->internal_id);
												$this->db->where("a.deleted", 0);
												$this->db->order_by("c.posisi_sort", "ASC");
												$result_team = $this->db->get()->result();

												if (strlen($row_perencanaan->indikator_pk) > 130)
												{
													$kegiatan_perencanaan = substr($row_perencanaan->indikator_pk, 0, 130) . '...';
												}
												else
												{
													$kegiatan_perencanaan = $row_perencanaan->indikator_pk;
												}
												?>
												<tr>
													<td width="1%" align="center"><?=$no_perencanaan++?>.</td>
													<td><?=$row_perencanaan->kode?></td>
													<td title="<?=$row_perencanaan->indikator_pk?>"><?=$kegiatan_perencanaan?></td>
												</tr>
												<!-- <tr>
													<td colspan="3">
														<?php
														foreach ($result_team as $row_team) 
														{
															if ($row_team->foto != '') 
															{
																$foto_team = $row_team->foto;
															}
															else
															{
																$foto_team = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
															}
															?>
															<img src="<?=$foto_team?>" class="img-circle-sm" alt="User Image" title="<?=$row_team->gelar_depan.' '.$row_team->auditor_nama.' '.$row_team->gelar_belakang?>" style="width: 32px;height: 32px;">
															<?php
														}
														?>
													</td>
												</tr> -->
												<?php
											}
											?>
										</tbody>
									</table>
									<?php
								}
								else
								{
									?>
									<div class="alert alert-danger alert-dismissible" style="background: #ff7368;">
										<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
										<h6 class="m-0" style="font-weight: 800;"><i class="icon fa fa-ban"></i> Perencanaan pengawasan belum tersedia</h6>
									</div>
									<?php
								}
								?>
							</div>
							<div class="tab-pane fade active show" id="pelaksanaan" role="tabpanel" aria-labelledby="pelaksanaan-tab">
								<?php
								if ($records_pelaksanaan_audit) 
								{
									?>
									<table class="table table-sm" style="font-size: 14px;">
										<thead>
											<tr>
												<td>No</td>
												<td>Nomor</td>
												<td>Tipe</td>
												<td>Kegiatan</td>
												<td>Surat Tugas</td>
											</tr>
										</thead>
										<tbody>
											<?php
											$no_pelaksanaan = 1;
											foreach ($records_pelaksanaan_audit as $row_pelaksanaan) 
											{
												$this->db->select("*", false);
												$this->db->from("z_audit_internal_surat_tugas");
												$this->db->where("internal_id",$row_pelaksanaan->internal_id);
												$surat_tugas = $this->db->get()->row();

												$this->db->select("a.*, b.foto, b.nama as auditor_nama, b.gelar_depan, b.gelar_belakang, c.posisi_name", false);
												$this->db->from("z_audit_internal_auditor a");
												$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id","LEFT");
												$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id","LEFT");
												$this->db->where("a.internal_id", $row_pelaksanaan->internal_id);
												$this->db->where("a.deleted", 0);
												$this->db->order_by("c.posisi_sort", "ASC");
												$result_team = $this->db->get()->result();

												$kegiatan_pelaksanaan = $row_pelaksanaan->tugas;

												if ($row_pelaksanaan->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row_pelaksanaan->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row_pelaksanaan->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row_pelaksanaan->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row_pelaksanaan->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row_pelaksanaan->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }
												?>
												<tr>
													<td width="1%" align="center"><?=$no_pelaksanaan++?>.</td>
													<td><?=$row_pelaksanaan->kode?></td>
													<td><span class="badge badge-danger" style="background: <?=$bg_tipe?>"><?=$row_pelaksanaan->tipe_pengawasan?></span></td>
													<td><?=$row_pelaksanaan->tugas?></td>
													<td align="center">
														<?php
														if ($surat_tugas) 
														{
															?>
															<a href="#" id="surat-tugas-<?=$surat_tugas->id?>"><b><?=$surat_tugas->nomor?></b></a>
															<br>
															<?php
															if ($row_pelaksanaan->tipe_pengawasan != 'Non Audit') 
															{
																?>
																<a class="btn bg-gradient-default btn-md action-detail-<?=$row_pelaksanaan->id?>" title="Detail Pelaksanaan Pengawasan"><i class="fa fa-info-circle" style="color: gray;"></i></a>
																<?php
															}
															else
															{
																?>
																<a class="btn bg-gradient-default btn-md action-detail-st-<?=$row_pelaksanaan->id?>" title="Detail Surat Tugas"><i class="fa fa-info-circle" style="color: gray;"></i></a>
																<?php
															}
														}
														else
														{
															?>
															<span class="badge badge-danger navbar-badge" style="background: #f39c12;font-size: 12px;font-weight: 700;position: initial;">ST belum terbit</span>
															<br>
															<a class="btn bg-gradient-default btn-md action-detail-st-<?=$row_pelaksanaan->id?>" title="Detail Surat Tugas"><i class="fa fa-info-circle" style="color: gray;"></i></a>
															<?php
														}
														?>
													</td>
												</tr>
												<!-- <tr>
													<td colspan="4">
														<?php
														foreach ($result_team as $row_team) 
														{
															if ($row_team->foto != '') 
															{
																$foto_team = $row_team->foto;
															}
															else
															{
																$foto_team = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
															}
															?>
															<img src="<?=$foto_team?>" class="img-circle-sm" alt="User Image" title="<?=$row_team->gelar_depan.' '.$row_team->auditor_nama.' '.$row_team->gelar_belakang?>" style="width: 32px;height: 32px;">
															<?php
														}
														?>
													</td>
												</tr> -->
												<script type="text/javascript">
													$('#surat-tugas-<?=$surat_tugas->id?>').bind('click', function(e) {
														e.preventDefault();
														window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_surat_tugas/<?=base64_encode($row_pelaksanaan->internal_id)?>");
													});	
													
													$('.action-detail-<?=$row_pelaksanaan->id?>').bind('click', function(e) {
														e.preventDefault();
														window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($row_pelaksanaan->internal_id)?>");
													});	

													$('.action-detail-st-<?=$row_pelaksanaan->id?>').bind('click', function(e) {
														e.preventDefault();
														window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan/<?=base64_encode($row_pelaksanaan->internal_id)?>");
													});	
												</script>
												<?php
											}
											?>
										</tbody>
									</table>
									<?php
								}
								else
								{
									?>
									<div class="alert alert-danger alert-dismissible" style="background: #ff7368;">
										<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
										<h6 class="m-0" style="font-weight: 800;"><i class="icon fa fa-ban"></i> Pelaksanaan pengawasan belum tersedia</h6>
									</div>
									<?php
								}
								?>
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-lg-2">
						<hr style="border-top: 1px dashed #c1c1c1;margin-top: 1.6rem;">
					</div>
					<div class="col-lg-8">
						<center>
							<h6 style="margin-top: 1rem;margin-bottom: 1rem;font-style: italic;color: grey;">Summary Tipe Pelaksanaan Pengawasan Per Tahun <?=$tahun?></h6>
						</center>
					</div>
					<div class="col-lg-2">
						<hr style="border-top: 1px dashed #c1c1c1;margin-top: 1.6rem;">
					</div>
					<?php
					foreach ($records_tipe_pengawasan as $row_tipe) 
					{
						if ($row_tipe->nama == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row_tipe->nama == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row_tipe->nama == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row_tipe->nama == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row_tipe->nama == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row_tipe->nama == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

						$this->db->select("COUNT(distinct a.internal_id) as jumlah_tipe_audit", false);
						$this->db->from("z_audit_internal_auditor a");
						$this->db->join("z_audit_internal b","a.internal_id = b.id");
						$this->db->join("z_parameter_pengawasan_tipe_sub c","b.sub_tipe_id = c.id");
						$this->db->where("a.auditor_id",$users->id);
						$this->db->where("a.deleted",0);
						$this->db->where("b.deleted",0);
						$this->db->where("MONTH(b.start_date) = '$bulan'");
						$this->db->where("YEAR(b.start_date) = '$tahun'");
						$this->db->where("c.tipe_id",$row_tipe->id);
						$tipe_pengawasan = $this->db->get()->row();
						?>
						<div class="col-4">
							<div class="small-box bg-info" style="background-color: <?=$bg_tipe?>!important">
								<div class="inner">
									<h3><?=rupiah($tipe_pengawasan->jumlah_tipe_audit)?></h3>
									<p style="margin: 0px;"><?=$row_tipe->nama?></p>
								</div>
								<div class="icon">
									<i class="ion ion-stats-bars"></i>
								</div>
							</div>
						</div>
						<?php
					}
					?>
				</div>
			</div>

			<!-- <div class="col-lg-12">
				<div class="card card-navy card-outline card-outline-tabs">
					<div class="card-header p-0 border-bottom-0">
						<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
							<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title"><i class="ion-android-done-all" style="color: green;"></i> Approval Pengawasan :</h3></li>
							<li class="nav-item">
								<a class="nav-link active" id="st-perencanaan-tab" data-toggle="pill" href="#st-perencanaan" role="tab" aria-controls="st-perencanaan" aria-selected="true"><b>Perencanaan</b></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="st-pelaksanaan-tab" data-toggle="pill" href="#st-pelaksanaan" role="tab" aria-controls="st-pelaksanaan" aria-selected="false"><b>ST</b></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="pka-tab" data-toggle="pill" href="#pka" role="tab" aria-controls="pka" aria-selected="false"><b>PKA</b></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="kka-tab" data-toggle="pill" href="#kka" role="tab" aria-controls="kka" aria-selected="false"><b>KKA</b></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="lhp-tab" data-toggle="pill" href="#lhp" role="tab" aria-controls="lhp" aria-selected="false"><b>LHP</b></a>
							</li>
						</ul>
					</div>
					<div class="card-body" style="padding: 10px;">
						<div class="tab-content" id="custom-tabs-four-tabContent">
							<div class="tab-pane fade active show" id="st-perencanaan" role="tabpanel" aria-labelledby="st-perencanaan-tab">
								Perencanaan
							</div>
							<div class="tab-pane fade" id="st-pelaksanaan" role="tabpanel" aria-labelledby="st-pelaksanaan-tab">
								ST
							</div>
							<div class="tab-pane fade" id="pka" role="tabpanel" aria-labelledby="pka-tab">
								PKA
							</div>
							<div class="tab-pane fade" id="kka" role="tabpanel" aria-labelledby="kka-tab">
								KKA
							</div>
							<div class="tab-pane fade" id="lhp" role="tabpanel" aria-labelledby="lhp-tab">
								LHP
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="col-lg-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="ion-compose" style="color: orange;"></i> Penugasan Audit Berdasarkan Langkah Kerja</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
					</div>
				</div>
			</div>

			<div class="col-lg-3">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title">Audit Plan</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
					</div>
				</div>
			</div>
			<div class="col-lg-9">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title">Audit Engagement</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
					</div>
				</div>
			</div> -->
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	function digi() {
		var date = new Date(),
		hour = date.getHours(),
		minute = checkTime(date.getMinutes()),
		ss = checkTime(date.getSeconds());

		function checkTime(i) {
			if( i < 10 ) {
				i = "0" + i;
			}
			return i;
		}

		if ( hour > 12 ) {
			hour = hour - 12;
			if ( hour == 12 ) {
				hour = checkTime(hour);
				document.getElementById("tt").innerHTML = hour+":"+minute+":"+ss+" AM";
			}
			else {
				hour = checkTime(hour);
				document.getElementById("tt").innerHTML = hour+":"+minute+":"+ss+" PM";
			}
		}
		else {
			document.getElementById("tt").innerHTML = hour+":"+minute+":"+ss+" AM";;
		}
		var time = setTimeout(digi,1000);
	}
</script>
<script>
	$(document).ready(function () {
		$('.select2').select2();	
	});
	$(function () {
		function init_events(ele) {
			ele.each(function () {
				var eventObject = {
					title: $.trim($(this).text())
				}
				$(this).data('eventObject', eventObject)
				$(this).draggable({
					zIndex        : 1070,
					revert        : true, 
					revertDuration: 0 
				})
			})
		}
		init_events($('#external-events div.external-event'))
		var date = new Date()
		var d    = date.getDate(),
		m    = date.getMonth(),
		y    = date.getFullYear()
		$('#calendar').fullCalendar({
			header    : {
				left  : 'title',
				center: '',
				right : 'month,agendaWeek,agendaDay'
			},
			validRange: {
				start: '<?=$start_date?>',
				end: '<?=$end_date?>'
			},
			buttonText: {
				today: 'today',
				month: 'month',
				week : 'week',
				day  : 'day'
			},
			events    : [
			<?php
			if ($records_pelaksanaan_audit) 
			{
				foreach ($records_pelaksanaan_audit as $row_pelaksanaan) 
				{
					if ($row_pelaksanaan->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row_pelaksanaan->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row_pelaksanaan->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row_pelaksanaan->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row_pelaksanaan->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row_pelaksanaan->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }


					?>
					{
						id: '<?=$row_pelaksanaan->id?>',
						title: ' <?=$row_pelaksanaan->tipe_pengawasan?>',
						start: '<?=$row_pelaksanaan->start_date_header?>T00:01:00',
						end: '<?=$row_pelaksanaan->end_date_header?>T23:59:00',
						url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($row_pelaksanaan->internal_id)?>',
						backgroundColor: '<?=$bg_tipe?>',
						borderColor    : '<?=$bg_tipe?>',
						modal: 'true',
						allDay         : false,
						icon : "ion-android-checkmark-circle",
						description: '<b>Pelaksanaan</b> <?=$row_pelaksanaan->kode?> : <?=tanggal($row_pelaksanaan->start_date_header)?> - <?=tanggal($row_pelaksanaan->end_date_header)?>',
					},
					<?php
				}
			}
			?>
			],
			eventRender: function(event, element) {
				if(event.icon){          
					element.find(".fc-title").prepend("&nbsp;<i class='"+event.icon+"'></i>");
				}
			},        
			eventMouseover: function (data, event, view) {
				tooltip = '<div class="tooltiptopicevent '+data.className+'" style="font-size:14px;width:500px;height:auto;background:#ffe68e;position:absolute;z-index:10001;padding:10px 10px 10px 10px ;  line-height: 200%;">' + '<b>Deskripsi' + ' : </b><br>' + data.description+ '</div>';
				$("body").append(tooltip);
				$(this).mouseover(function (e) {
					$(this).css('z-index', 10000);
					$('.tooltiptopicevent').fadeIn('500');
					$('.tooltiptopicevent').fadeTo('10', 1.9);
				}).mousemove(function (e) {
					$('.tooltiptopicevent').css('top', e.pageY + 10);
					$('.tooltiptopicevent').css('left', e.pageX + 20);
				});
			},
			eventMouseout: function (data, event, view) {
				$(this).css('z-index', 8);
				$('.tooltiptopicevent').remove();

			},
			eventClick: function(event) {
				if (event.url && "true" == event.modal) {
					$.blockUI({ css: { 
						border: 'none', 
						backgroundColor: '#000', 
						'-webkit-border-radius': '10px', 
						'-moz-border-radius': '10px', 
						opacity: .5, 
						color: '#fff'
					} });
					var url = event.url;
					0 === url.indexOf("#") ? $("#activator").modal("open") : $.get(url, function(a) {
						setTimeout(function(){ 
							$.unblockUI();
							$("#activator").html(a);
						}, 1000);
					});
					return false;
				}
			},
			displayEventTime: false,
			editable  : true,
			droppable : true,
			eventDrop: function(event, delta, revertFunc) {
				var title      = event.title;
				var event_id   = event.id;
				var ex_start_date = event.start.format();
				var exStart    = ex_start_date.split("T");
				var start_date = exStart[0]+' '+exStart[1];
				var ex_end_date   = event.end.format();
				var exEnd    = ex_end_date.split("T");
				var end_date = exEnd[0]+' '+exEnd[1];
			},
			drop      : function (date, allDay) {
				var originalEventObject = $(this).data('eventObject')
				var copiedEventObject = $.extend({}, originalEventObject)
				copiedEventObject.start           = date
				copiedEventObject.allDay          = allDay
				copiedEventObject.backgroundColor = $(this).css('background-color')
				copiedEventObject.borderColor     = $(this).css('border-color')

				var event_id = this.id;
				$('#calendar').fullCalendar('renderEvent', copiedEventObject, true)
				$(this).remove()
			} 
		})
/* ADDING EVENTS */
var currColor = 'bgC13'
var colorChooser = $('#color-chooser-btn')
$('.color-selector').click(function (e) {
	e.preventDefault()
	currColor = $( "input:checked" ).val();
	document.getElementById('add-new-event').className = 'btn '+currColor;
})

$('#add-new-event').click(function (e) {
	e.preventDefault()
	var val = $('#new-event').val()
	if (val.length == 0) {
		return
	}
	var event = $('<div />')
	event.addClass('external-event '+currColor)
	event.html(val)
	$('#external-events').prepend(event)
	init_events(event)
	$('#new-event').val('')
})
})

$(".color-selector input" ).on( "click", function(){
	var classname = $( "input:checked" ).val();
	$(".color-selector").removeClass("selected"); 
	$("." + classname).addClass("selected");
});
</script>

<!-- Request jasmine terkait alert masa upluad pelaporan -->
<?php
if ($alert_laporan) 
{
	?>
	<div class="csslider" style="padding:0;background: transparent;box-shadow: none;">
		<div class="exit close-alert" title="Tutup">
			<span class="badge badge-danger"><?=COUNT($alert_laporan)?></span> Close <i class="fa fa-times"></i>
		</div>
		<?php
		$no_alert = 1;
		for ($i=0; $i < COUNT($alert_laporan); $i++) 
		{ 
			if ($no_alert == 1) 
			{
				$checked = 'checked';
			}
			else
			{
				$checked = '';
			}
			?>
			<input type="radio" name="slides" id="slides_<?=$no_alert?>" <?=$checked?> />
			<?php
			$no_alert++;
		}
		?>
		<ul>
			<?php
			$no_alert = 1;
			for ($i=0; $i < COUNT($alert_laporan); $i++) 
			{ 
				?>
				<li style="padding:10px;border-radius: 10px;color: <?=$alert_laporan[$i]['fontColor']?>;background: <?=$alert_laporan[$i]['bgColor']?>;">
					<center>
						<h5 style="font-size: 14px;background: white;font-weight: 800;padding: 10px;color: <?=$alert_laporan[$i]['fontColor2']?>;"><i class="fa fa-info-circle mr-1" title="Alert Pelaporan Penugasan"></i> <?=$alert_laporan[$i]['nomor_st']?></h5>
					</center>
					<div class="row">
						<div class="col-sm-12" style="height: 400px;max-height: 400px;overflow: auto;">
							<i class="ion-radio-waves"></i> <b><?=$alert_laporan[$i]['pelaksana']?></b>
							<br>
							<i class="ion-clipboard"></i> <b><?=$alert_laporan[$i]['sub_tipe_pelaksanaan']?></b>
							<br>
							<br>
							<u><b>Tugas</b></u>
							<br>
							<span title="<?=strip_tags($alert_laporan[$i]['tugas'])?>"><?=strip_tags($alert_laporan[$i]['tugas'])?></span>
							<br>
							<br>
							<u><b>Waktu Pelaksanaan</b></u> : <span><?=$alert_laporan[$i]['waktu_pelaksana']?></span>							
							<br>
							<u><b>Batas Waktu Laporan</b></u> : <span><?=$alert_laporan[$i]['batas_laporan']?> Hari <b>(<?=$alert_laporan[$i]['keterangan_deadline']?>)</b></span>
							<br>
							<br>
							<div style="color: <?=$alert_laporan[$i]['fontColor2']?>;border-radius: 5px;padding: 5px; background: white;">
								<span class="m-0 fs12">Segera unggah laporan penugasan, dikarenakan batas waktu masa pelaporan <b><?=$alert_laporan[$i]['keterangan_deadline']?></b> terhitung dari tanggal akhir penugasan.</span>
							</div>
							<br>
						</div>
						<div class="col-sm-6">
							<a href="#" class="btn bg-gradient-warning btn-xs detail-st-<?=$alert_laporan[$i]['id']?>" style="width: 100%;background: <?=$alert_laporan[$i]['bgBtnColor']?>;color: white;">Detail Surat Tugas</a>
						</div>
						<div class="col-sm-6">
							<a href="#" class="btn bg-gradient-warning btn-xs upload-laporan-<?=$alert_laporan[$i]['id']?>" style="width: 100%;background: <?=$alert_laporan[$i]['bgBtnColor']?>;color: white;">Upload Laporan</a>
						</div>
					</div>
				</li>
				<script type="text/javascript">
					$('.detail-st-<?=$alert_laporan[$i]['id']?>').bind('click', function(e) {
						e.preventDefault();
						window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_surat_tugas/<?=base64_encode($alert_laporan[$i]['id'])?>", '_blank').focus();
					});

					$('.upload-laporan-<?=$alert_laporan[$i]['id']?>').bind('click', function(e) {
						e.preventDefault();
						<?php
						if ($this->auth->user_id() == 2 || $this->auth->user_id() == 3 || $this->auth->user_id() == 4 || $this->auth->user_id() == 5 || $this->auth->user_id() == 7 || $this->auth->user_id() == 8) 
						{
							if ($alert_laporan[$i]['upload_laporan'] == true) 
							{
								?>
								window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan/<?=base64_encode($alert_laporan[$i]['id'])?>", '_blank').focus();
								<?php
							}
							else
							{
								?>
								Swal.fire({
									icon: 'error',
									text: 'Tidak dapat upload laporan, dikarenakan sudah melewati batas waktu <?=$alert_laporan[$i]['batas_laporan']?> hari pengumpulan laporan, silahkan hubungi atasan untuk mengunggah laporan tersebut.'
								});
								<?php
							}
						}
						else
						{
							?>
							window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan/<?=base64_encode($alert_laporan[$i]['id'])?>", '_blank').focus();
							<?php
						}
						?>
					});
				</script>
				<?php
				$no_alert++;
			}
			?>
		</ul>
		<div class="arrows">
			<?php
			$no_alert = 1;
			for ($i=0; $i < COUNT($alert_laporan); $i++) 
			{ 
				?>
				<label for="slides_<?=$no_alert?>"></label>
				<?php
				$no_alert++;
			}
			?>
		</div>
		<div class="navigation">
			<div>
				<?php
				$no_alert = 1;
				for ($i=0; $i < COUNT($alert_laporan); $i++) 
				{ 
					?>
					<label for="slides_<?=$no_alert?>"></label>
					<?php
					$no_alert++;
				}
				?>
			</div>
		</div>
	</div>
	<script type="text/javascript">
		$('body').on('click', '.close-alert', function () {
			$('.csslider').hide();
		});
	</script>
	<?php
}
?>