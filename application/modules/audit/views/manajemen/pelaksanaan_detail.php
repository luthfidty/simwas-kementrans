<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
		width: auto !important;
		float: left;
		margin-right: 2%;
	}
	.dataTables_filter {
		float: left;
		margin-top: 4px;
		margin-right: 2%;
		text-align: left;
	}
	.dataTables_info {
		float: right;
	}
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
		color: #fff;
		text-decoration: none;
		background-color: #dc3a4a;
		outline: 0;
	}
	.dropdown-menu>li>a {
		display: block;
		padding: 3px 20px;
		clear: both;
		font-weight: 400;
		line-height: 1.42857143;
		color: #333;
		white-space: nowrap;
	}
	.nav-tabs.flex-column .nav-item.show .nav-link, .nav-tabs.flex-column .nav-link.active {
		border-color: #dee2e6 transparent #dee2e6 #dee2e6;
		color: #ffffff;
		font-weight: 800;
		background: #001225;
	}
	.nav-tabs.flex-column .nav-link {
		border-bottom-left-radius: .25rem;
		border-top-right-radius: 0;
		margin-right: -1px;
		color: grey;
	}

	.img-circle-sm {
		border-radius: 50%;
		width: 32px;
		height: 32px;
		margin: 3px;
	}
	.users-list>li {
		float: left;
		padding: 10px;
		text-align: center;
		width: 10%;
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

	.bg-empty {
		background: #ffdce9;
	}
	.item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9,30,66,.04);
		margin-right: 15px;
		font-family: sans-serif;
	}

	.ui-widget.ui-widget-content {
		z-index: 99999 !important;
	}
</style>
<?php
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
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-lg-12 col-sm-12">
								<table align="center" class="table table-bordered table-striped table-sm">
									<tr style="background: #00112336;">
										<td colspan="8" align="center">
											<strong>SURAT TUGAS</strong>
											<br>
											<span><?=$surat_tugas->nomor?></span>
										</td>
									</tr>
									<?php
									if(trim($header->menimbang) != "")
									{
										?>
										<tr style="font-size: 14px;">
											<td align="center" valign="top" width="1%"><i class="ion-ios-copy-outline"></i></td>
											<td valign="top" width="10%">Menimbang</td>
											<td align="center" valign="top" width="2%">:</td>
											<td colspan="4"><?=$header->menimbang?></td>
										</tr>
										<?php
									}
									?>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-flag"></i></td>
										<td valign="top" width="10%">Dasar</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?=$header->dasar?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-arrow-swap"></i></td>
										<td valign="top">Untuk</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top"><?=$header->tugas?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-android-people"></i></td>
										<td valign="top">Tim</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<div class="card-body p-0">
												<ul class="users-list clearfix">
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
														<li>
															<img src="<?=$foto_team?>" class="img-circle-sm" alt="User Image" title="<?=$row_team->gelar_depan.' '.$row_team->auditor_nama.' '.$row_team->gelar_belakang?>" style="width: 32px;height: 32px;">
															<a class="users-list-name" title="<?=$row_team->gelar_depan.' '.$row_team->auditor_nama.' '.$row_team->gelar_belakang?>"><?=$row_team->gelar_depan.' '.$row_team->auditor_nama.' '.$row_team->gelar_belakang?></a>
															<span class="users-list-date"><?=$row_team->posisi_name?></span>
														</li>
														<?php
													}
													?>
												</ul>
											</div>
										</td>
									</tr>
									<!-- <tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-arrow-graph-up-right"></i></td>
										<td valign="top">Progress</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<?php
											if ($persentase < 30) 
											{
												$bg_progress = 'bg-danger';
											}
											else if ($persentase < 70) 
											{
												$bg_progress = 'bg-warning';
											}
											else if ($persentase >= 70) 
											{
												$bg_progress = 'bg-success';
											}
											else
											{
												$bg_progress = 'bg-primary';
											}
											?>
											<div class="progress mt-1" style="background: #d8d8d8;">
												<div class="progress-bar <?=$bg_progress?> progress-bar-striped active" role="progressbar" aria-valuenow="<?=round($persentase)?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=round($persentase)?>%">
													<b><?=round($persentase)?>%</b>
												</div>
											</div>
										</td>
									</tr> -->
								</table>
								<hr style="border-top: 1px dashed #c1c1c1">
							</div>
							<div class="col-lg-3 col-md-12 col-sm-12">
								<div class="nav flex-column nav-tabs h-100" id="detail-tab" role="tablist" aria-orientation="vertical">
									<?php
									if ($jumlah_pka_done == $jumlah_pka_all) { $bg_badget_pka = 'success'; } else { $bg_badget_pka = 'danger'; }
									if ($jumlah_obrik_done == $jumlah_obrik_all) { $bg_badget_obrik = 'success'; } else { $bg_badget_obrik = 'danger'; }
									if ($jumlah_tao_done == $jumlah_tao_all) { $bg_badget_tao = 'success'; } else { $bg_badget_tao = 'danger'; }
									if ($jumlah_kksar1_done == $jumlah_kksar1_all) { $bg_badget_kksar1 = 'success'; } else { $bg_badget_kksar1 = 'danger'; }
									if ($jumlah_kksar2_done == $jumlah_kksar2_all) { $bg_badget_kksar2 = 'success'; } else { $bg_badget_kksar2 = 'danger'; }
									if ($jumlah_kksar3_done == $jumlah_kksar3_all) { $bg_badget_kksar3 = 'success'; } else { $bg_badget_kksar3 = 'danger'; }
									if ($jumlah_tanggapan_done == $jumlah_tanggapan_all) { $bg_badget_tanggapan = 'success'; } else { $bg_badget_tanggapan = 'danger'; }
									if ($jumlah_lhp_konsep_done > 0) { $bg_badget_lhp_konsep = 'success'; } else { $bg_badget_lhp_konsep = 'danger'; }
									if ($jumlah_lhp_final_done > 0) { $bg_badget_lhp_final = 'success'; } else { $bg_badget_lhp_final = 'danger'; }

									if ($tabs == 'pka') 
									{
										$pka_active = 'active';
										$pka_selected = 'true';
										$pka_tab = 'tab-pane text-left fade show active';

										$obrik_tab = 'tab-pane fade';
										$kka_tab = 'tab-pane fade';
										$kksar1_tab = 'tab-pane fade';
										$tanggapan_tab = 'tab-pane fade';
										$kksar2_tab = 'tab-pane fade';
										$konsep_tab = 'tab-pane fade';
										$final_tab = 'tab-pane fade';
										$kksar3_tab = 'tab-pane fade';
										$lampiran_tab = 'tab-pane fade';
									}
									else if ($tabs == 'obrik') 
									{
										$obrik_active = 'active';
										$obrik_selected = 'true';
										$obrik_tab = 'tab-pane text-left fade show active';

										$pka_tab = 'tab-pane fade';
										$kka_tab = 'tab-pane fade';
										$kksar1_tab = 'tab-pane fade';
										$tanggapan_tab = 'tab-pane fade';
										$kksar2_tab = 'tab-pane fade';
										$konsep_tab = 'tab-pane fade';
										$final_tab = 'tab-pane fade';
										$kksar3_tab = 'tab-pane fade';
										$lampiran_tab = 'tab-pane fade';
									}
									else if ($tabs == 'kka') 
									{
										$kka_active = 'active';
										$kka_selected = 'true';
										$kka_tab = 'tab-pane text-left fade show active';

										$pka_tab = 'tab-pane fade';
										$obrik_tab = 'tab-pane fade';
										$kksar1_tab = 'tab-pane fade';
										$tanggapan_tab = 'tab-pane fade';
										$kksar2_tab = 'tab-pane fade';
										$konsep_tab = 'tab-pane fade';
										$final_tab = 'tab-pane fade';
										$kksar3_tab = 'tab-pane fade';
										$lampiran_tab = 'tab-pane fade';
									}
									else if ($tabs == 'kksar1') 
									{
										$kksar1_active = 'active';
										$kksar1_selected = 'true';
										$kksar1_tab = 'tab-pane text-left fade show active';

										$pka_tab = 'tab-pane fade';
										$obrik_tab = 'tab-pane fade';
										$kka_tab = 'tab-pane fade';
										$tanggapan_tab = 'tab-pane fade';
										$kksar2_tab = 'tab-pane fade';
										$konsep_tab = 'tab-pane fade';
										$final_tab = 'tab-pane fade';
										$kksar3_tab = 'tab-pane fade';
										$lampiran_tab = 'tab-pane fade';
									}
									else if ($tabs == 'tanggapan') 
									{
										$tanggapan_active = 'active';
										$tanggapan_selected = 'true';
										$tanggapan_tab = 'tab-pane text-left fade show active';

										$pka_tab = 'tab-pane fade';
										$obrik_tab = 'tab-pane fade';
										$kka_tab = 'tab-pane fade';
										$kksar1_tab = 'tab-pane fade';
										$kksar2_tab = 'tab-pane fade';
										$konsep_tab = 'tab-pane fade';
										$final_tab = 'tab-pane fade';
										$kksar3_tab = 'tab-pane fade';
										$lampiran_tab = 'tab-pane fade';
									}
									else if ($tabs == 'kksar2') 
									{
										$kksar2_active = 'active';
										$kksar2_selected = 'true';
										$kksar2_tab = 'tab-pane text-left fade show active';

										$pka_tab = 'tab-pane fade';
										$obrik_tab = 'tab-pane fade';
										$kka_tab = 'tab-pane fade';
										$kksar1_tab = 'tab-pane fade';
										$tanggapan_tab = 'tab-pane fade';
										$konsep_tab = 'tab-pane fade';
										$final_tab = 'tab-pane fade';
										$kksar3_tab = 'tab-pane fade';
										$lampiran_tab = 'tab-pane fade';
									}
									else if ($tabs == 'konsep') 
									{
										$konsep_active = 'active';
										$konsep_selected = 'true';
										$konsep_tab = 'tab-pane text-left fade show active';

										$pka_tab = 'tab-pane fade';
										$obrik_tab = 'tab-pane fade';
										$kka_tab = 'tab-pane fade';
										$kksar1_tab = 'tab-pane fade';
										$tanggapan_tab = 'tab-pane fade';
										$kksar2_tab = 'tab-pane fade';
										$final_tab = 'tab-pane fade';
										$kksar3_tab = 'tab-pane fade';
										$lampiran_tab = 'tab-pane fade';
									}
									else if ($tabs == 'final') 
									{
										$final_active = 'active';
										$final_selected = 'true';
										$final_tab = 'tab-pane text-left fade show active';

										$pka_tab = 'tab-pane fade';
										$obrik_tab = 'tab-pane fade';
										$kka_tab = 'tab-pane fade';
										$kksar1_tab = 'tab-pane fade';
										$tanggapan_tab = 'tab-pane fade';
										$kksar2_tab = 'tab-pane fade';
										$konsep_tab = 'tab-pane fade';
										$kksar3_tab = 'tab-pane fade';
										$lampiran_tab = 'tab-pane fade';
									}
									else if ($tabs == 'kksar3') 
									{
										$kksar3_active = 'active';
										$kksar3_selected = 'true';
										$kksar3_tab = 'tab-pane text-left fade show active';

										$pka_tab = 'tab-pane fade';
										$obrik_tab = 'tab-pane fade';
										$kka_tab = 'tab-pane fade';
										$kksar1_tab = 'tab-pane fade';
										$tanggapan_tab = 'tab-pane fade';
										$kksar2_tab = 'tab-pane fade';
										$konsep_tab = 'tab-pane fade';
										$final_tab = 'tab-pane fade';
										$lampiran_tab = 'tab-pane fade';
									}
									else if ($tabs == 'lampiran') 
									{
										$lampiran_active = 'active';
										$lampiran_selected = 'true';
										$lampiran_tab = 'tab-pane text-left fade show active';

										$pka_tab = 'tab-pane fade';
										$obrik_tab = 'tab-pane fade';
										$kka_tab = 'tab-pane fade';
										$kksar1_tab = 'tab-pane fade';
										$tanggapan_tab = 'tab-pane fade';
										$kksar2_tab = 'tab-pane fade';
										$konsep_tab = 'tab-pane fade';
										$final_tab = 'tab-pane fade';
										$kksar3_tab = 'tab-pane fade';
									}
									else
									{
										$pka_active = 'active';
										$pka_selected = 'true';
										$pka_tab = 'tab-pane text-left fade show active';

										$obrik_tab = 'tab-pane fade';
										$kka_tab = 'tab-pane fade';
										$kksar1_tab = 'tab-pane fade';
										$tanggapan_tab = 'tab-pane fade';
										$kksar2_tab = 'tab-pane fade';
										$konsep_tab = 'tab-pane fade';
										$final_tab = 'tab-pane fade';
										$kksar3_tab = 'tab-pane fade';
										$lampiran_tab = 'tab-pane fade';
									}
									?>
									<a class="nav-link <?=$pka_active?>" id="tabs-pka-tab" data-toggle="pill" href="#tabs-pka" role="tab" aria-controls="tabs-pka" aria-selected="<?=$pka_selected?>"><i class="ion-clipboard mr-2"></i> PKA <span class="badge badge-<?=$bg_badget_pka?> right" style="float: right;margin-top: 3px;"><?=$jumlah_pka_done?>/<?=$jumlah_pka_all?></span></a>
									<a class="nav-link <?=$obrik_active?>" id="tabs-obrik-tab" data-toggle="pill" href="#tabs-obrik" role="tab" aria-controls="tabs-obrik" aria-selected="<?=$obrik_selected?>"><i class="fas fa-building mr-1"></i> Obrik <span class="badge badge-<?=$bg_badget_obrik?> right" style="float: right;margin-top: 3px;"><?=$jumlah_obrik_done?>/<?=$jumlah_obrik_all?></span></a>
									<a class="nav-link <?=$kka_active?>" id="tabs-kka-tab" data-toggle="pill" href="#tabs-kka" role="tab" aria-controls="tabs-kka" aria-selected="<?=$kka_selected?>"><i class="ion-ios-paper-outline mr-2"></i> KKA <span class="badge badge-<?=$bg_badget_tao?> right" style="float: right;margin-top: 3px;"><?=$jumlah_tao_done?>/<?=$jumlah_tao_all?></span></a>
									<a class="nav-link <?=$kksar1_active?>" id="tabs-kksar1-tab" data-toggle="pill" href="#tabs-kksar1" role="tab" aria-controls="tabs-kksar1" aria-selected="<?=$kksar1_selected?>"><i class="ion-android-open mr-2"></i> KKSAR Sebelum Tanggapan <span class="badge badge-<?=$bg_badget_kksar1?> right" style="float: right;margin-top: 3px;"><?=$jumlah_kksar1_done?>/<?=$jumlah_kksar1_all?></span></a>
									<a class="nav-link <?=$tanggapan_active?>" id="tabs-tanggapan-tab" data-toggle="pill" href="#tabs-tanggapan" role="tab" aria-controls="tabs-tanggapan" aria-selected="<?=$tanggapan_selected?>"><i class="ion-speakerphone mr-2"></i> Tanggapan <span class="badge badge-<?=$bg_badget_tanggapan?> right" style="float: right;margin-top: 3px;"><?=$jumlah_tanggapan_done?>/<?=$jumlah_tanggapan_all?></span></a>
									<!-- <a class="nav-link <?=$kksar2_active?>" id="tabs-kksar2-tab" data-toggle="pill" href="#tabs-kksar2" role="tab" aria-controls="tabs-kksar2" aria-selected="<?=$kksar2_selected?>"><i class="ion-ios-book-outline mr-2"></i> KKSAR Setelah Tanggapan <span class="badge badge-<?=$bg_badget_kksar2?> right" style="float: right;margin-top: 3px;"><?=$jumlah_kksar2_done?>/<?=$jumlah_kksar2_all?></span></a> -->
									<a class="nav-link <?=$konsep_active?>" id="tabs-konsep-lhp-tab" data-toggle="pill" href="#tabs-konsep-lhp" role="tab" aria-controls="tabs-konsep-lhp" aria-selected="<?=$konsep_selected?>"><i class="ion-ios-bookmarks-outline mr-2"></i> Konsep LHP <span class="badge badge-<?=$bg_badget_lhp_konsep?> right" style="float: right;margin-top: 3px;"><?=$jumlah_lhp_konsep_done?>/<?=$jumlah_lhp_konsep_all?></span></a>
									<a class="nav-link <?=$final_active?>" id="tabs-lhp-final-tab" data-toggle="pill" href="#tabs-lhp-final" role="tab" aria-controls="tabs-lhp-final" aria-selected="<?=$final_selected?>"><i class="ion-ios-checkmark-outline mr-2"></i> LHP Final <span class="badge badge-<?=$bg_badget_lhp_final?> right" style="float: right;margin-top: 3px;"><?=$jumlah_lhp_final_done?>/<?=$jumlah_lhp_final_all?></span></a>
									<a class="nav-link <?=$kksar3_active?>" id="tabs-kksar3-tab" data-toggle="pill" href="#tabs-kksar3" role="tab" aria-controls="tabs-kksar3" aria-selected="<?=$kksar3_selected?>"><i class="ion-ios-box-outline mr-2"></i> KKSAR Sesuai LHP Final <span class="badge badge-<?=$bg_badget_kksar3?> right" style="float: right;margin-top: 3px;"><?=$jumlah_kksar3_done?>/<?=$jumlah_kksar3_all?></span></a>
									<a class="nav-link <?=$lampiran_active?>" id="tabs-lampiran-tab" data-toggle="pill" href="#tabs-lampiran" role="tab" aria-controls="tabs-lampiran" aria-selected="<?=$lampiran_selected?>"><i class="ion-ios-filing-outline mr-2"></i> Lampiran Pendukung Lainnya <span class="badge badge-success right" style="float: right;margin-top: 3px;"><?=COUNT($file_pendukung)?></span></a>
								</div>
							</div>
							<div class="col-lg-9 col-md-12 col-sm-12" style="border: 1px dashed #c1c1c1;">
								<div class="tab-content" id="detail-tabContent">
									<div class="<?=$pka_tab?>" id="tabs-pka" role="tabpanel" aria-labelledby="tabs-pka-tab">
										<?php Template::block('manajemen', 'view/pka'); ?>
									</div>
									<div class="<?=$obrik_tab?>" id="tabs-obrik" role="tabpanel" aria-labelledby="tabs-obrik-tab">
										<?php Template::block('manajemen', 'view/obrik'); ?>
									</div>
									<div class="<?=$kka_tab?>" id="tabs-kka" role="tabpanel" aria-labelledby="tabs-kka-tab">
										<?php Template::block('manajemen', 'view/kka'); ?>
									</div>
									<div class="<?=$kksar1_tab?>" id="tabs-kksar1" role="tabpanel" aria-labelledby="tabs-kksar1-tab">
										<?php Template::block('manajemen', 'view/kksar1'); ?>
									</div>
									<div class="<?=$tanggapan_tab?>" id="tabs-tanggapan" role="tabpanel" aria-labelledby="tabs-tanggapan-tab">
										<?php Template::block('manajemen', 'view/tanggapan'); ?>
									</div>
									<div class="<?=$kksar2_tab?>" id="tabs-kksar2" role="tabpanel" aria-labelledby="tabs-kksar2-tab">
										<?php Template::block('manajemen', 'view/kksar2'); ?>
									</div>
									<div class="<?=$konsep_tab?>" id="tabs-konsep-lhp" role="tabpanel" aria-labelledby="tabs-konsep-lhp-tab">
										<?php Template::block('manajemen', 'view/konsep_lhp'); ?>
									</div>
									<div class="<?=$final_tab?>" id="tabs-lhp-final" role="tabpanel" aria-labelledby="tabs-lhp-final-tab">
										<?php Template::block('manajemen', 'view/lhp_final'); ?>
									</div>
									<div class="<?=$kksar3_tab?>" id="tabs-kksar3" role="tabpanel" aria-labelledby="tabs-kksar3-tab">
										<?php Template::block('manajemen', 'view/kksar3'); ?>
									</div>
									<div class="<?=$lampiran_tab?> p-2" id="tabs-lampiran" role="tabpanel" aria-labelledby="tabs-lampiran-tab">
										<?php Template::block('manajemen', 'view/lampiran'); ?>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-12">
								<br>
								<br>
								<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'top-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();	

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan");
		});
	});
</script>