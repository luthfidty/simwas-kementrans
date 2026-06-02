<style type="text/css">
	.tvalign
	{
		vertical-align: middle !important;
	}
	.cpointer {
		cursor: pointer;
	}
	.img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 10px;
	}
	.img-circle-sm2 {
		width: 25px;
		height: 25px;
		border-radius: 7px;
	}
	.user-card {
		background: #e91e63;
		border-radius: 10px;
		font-weight: 800;
		color: white;
		padding: 0.25rem;
		padding-right: 0.5rem;
		margin-right: 0.25rem;
		margin-bottom: 0.25rem;
	}
	.dnone {
		display: none;
	}
	.hiddenRow {
		padding: 0 0px !important;
		background-color: white;
		font-size: 14px;
		border: none !important;
	}
	tr[aria-expanded="true"]{
		background-color: #3f51b5 !important;
		color: white !important;
		font-weight: 800 !important;
	}
</style>
<?php
function max_character($x, $length)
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

$bg_audit      = '#001F3F';
$bg_reviu      = '#605ca8';
$bg_evaluasi   = '#0073b7';
$bg_pemantauan = '#F012BE';
$bg_nonaudit   = '#00a65a';
$bg_lainnya    = '#FF851B';
?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<div class="card-body fs14">
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Pelaksana</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Kategori</label>
									<?=form_dropdown('kategori',$list_kategori,set_value('kategori',isset($default['kategori']) ? $default['kategori'] : $kategori),'', "id='kategori' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Responden</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<label>&nbsp;</label>
								<button type="submit" class="btn btn-default btn-sm" name="cari" value="cari" style="width:100%;">Search</button>
							</div>
						</div>
					</div>
				</div>
				<?php echo form_close()?>
			</div>
			<div class="col-sm-12">
				<center>
					<h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';"><?=$toolbar_title?> Periode <?=tanggal2($tanggal_awal)?> s.d <?=tanggal2($tanggal_akhir)?></h5>
				</center>
			</div>
			<div class="col-sm-12">
				<div class="card">
					<div class="card-body" style="overflow: auto;">
						<div class="row">
							<div class="col-sm-6">
								<table class="mb-0">
									<tr>
										<td width="100px"align="center" style="font-weight: 800;">Assurance :</td>
										<td width="80px" style="background:<?=$bg_audit?>; color:white;font-size: 14px;min-width: 120px;border-radius: 10px;" align="center">AUDIT</td>
										<td width="5px">&nbsp;</td>
										<td width="80px" style="background:<?=$bg_reviu?>; color:white;font-size: 14px;min-width: 120px;border-radius: 10px;" align="center">REVIU</td>
										<td width="5px">&nbsp;</td>
										<td width="80px" style="background:<?=$bg_evaluasi?>; color:white;font-size: 14px;min-width: 120px;border-radius: 10px;" align="center">EVALUASI</td>
										<td width="5px">&nbsp;</td>
										<td width="100px" style="background:<?=$bg_pemantauan?>; color:white;font-size: 14px;min-width: 120px;border-radius: 10px;" align="center">PEMANTAUAN / MONITORING</td>
									</tr>
								</table>
							</div>
							<div class="col-sm-6">
								<table class="mb-0">
									<tr>
										<td width="100px"align="center" style="font-weight: 800;">Consulting :</td>
										<td width="80px" height="45px" style="background:<?=$bg_lainnya?>; color:white;font-size: 14px;min-width: 120px;border-radius: 10px;" align="center">ASISTENSI</td>
										<td width="5px">&nbsp;</td>
										<td width="80px" style="background:<?=$bg_nonaudit?>; color:white;font-size: 14px;min-width: 120px;border-radius: 10px;" align="center">PENDAMPINGAN</td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
				<div class="card">
					<div class="card-body" style="overflow: auto;">
						<a href="<?=site_url()?>audit/survey/rekap_auditan_excel/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($pelaksana_id)?>/<?=base64_encode($kategori)?>/<?=base64_encode($status)?>" class="btn btn-sm btn-default" target="_blank"><i class="fa fa-file-excel-o"></i> Export Excel</a>
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead class="fw800">
								<tr>
									<td class="tvalign" rowspan="2" align="center" width="1%">No</td>
									<td class="tvalign" rowspan="2" align="center" width="35%">Tugas</td>
									<td class="tvalign" rowspan="2" align="center">Pelaksana</td>
									<td class="tvalign" rowspan="2" align="center">Responden</td>
									<td class="tvalign" align="center" colspan="4">Tingkat Kepuasan</td>
									<td class="tvalign" align="center" colspan="4">Tingkat Kepentingan</td>
								</tr>
								<tr>
									<td class="tvalign" align="center" width="5%">Sangat Tidak Puas</td>
									<td class="tvalign" align="center" width="5%">Kurang Puas</td>
									<td class="tvalign" align="center" width="5%">Puas</td>
									<td class="tvalign" align="center" width="5%">Sangat Puas</td>
									<td class="tvalign" align="center" width="5%">Sangat Tidak Penting</td>
									<td class="tvalign" align="center" width="5%">Kurang Penting</td>
									<td class="tvalign" align="center" width="5%">Penting</td>
									<td class="tvalign" align="center" width="5%">Sangat Penting</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no          = 1;
								$tresponden  = 0;
								$tsugestion1 = 0;
								$tsugestion2 = 0;
								$tsugestion3 = 0;
								$tsugestion4 = 0;
								$tsugestion5 = 0;
								$tsugestion6 = 0;
								$tsugestion7 = 0;
								$tsugestion8 = 0;
								foreach ($result as $row)
								{
									$lokasi = $this->spj_model->get_lokasi($row->id);
									if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

									if ($row->tipe_id == 1 || $row->tipe_id == 2 || $row->tipe_id == 3 || $row->tipe_id == 4)
									{
										$kategori_survey = 'Assurance';
									}
									else
									{
										if ($row->sub_tipe_id == 14 || $row->sub_tipe_id == 25 || $row->sub_tipe_id == 27)
										{
											$kategori_survey = 'Consulting';
										}
										else
										{
											$kategori_survey = 'NaN';
										}
									}

									$responden      = $this->survey_model->get_survey_response_auditan($row->id);
									$sugestion1     = $this->survey_model->get_survey_sugestion_auditan($row->id, 'ALL', 'Sangat Tidak Puas');
									$sugestion2     = $this->survey_model->get_survey_sugestion_auditan($row->id, 'ALL', 'Kurang Puas');
									$sugestion3     = $this->survey_model->get_survey_sugestion_auditan($row->id, 'ALL', 'Puas');
									$sugestion4     = $this->survey_model->get_survey_sugestion_auditan($row->id, 'ALL', 'Sangat Puas');

									$sugestion5     = $this->survey_model->get_survey_sugestion_auditan($row->id, 'ALL', 'Sangat Tidak Penting');
									$sugestion6     = $this->survey_model->get_survey_sugestion_auditan($row->id, 'ALL', 'Kurang Penting');
									$sugestion7     = $this->survey_model->get_survey_sugestion_auditan($row->id, 'ALL', 'Penting');
									$sugestion8     = $this->survey_model->get_survey_sugestion_auditan($row->id, 'ALL', 'Sangat Penting');

									if ($this->auth->role_id() == 1 || $this->auth->role_id() == 36)
									{
										if ($responden)
										{
											$attr_responden = "class='fw600 fcgreen cpointer open-responden' title='Open Detail Responden'";
										}
										else
										{
											$attr_responden = '';
										}

										if ($sugestion1)
										{
											$attr_sugestion1 = "class='fw600 fcgreen cpointer open-sugestion' title='Open Detail'";
										}
										else
										{
											$attr_sugestion1 = '';
										}

										if ($sugestion2)
										{
											$attr_sugestion2 = "class='fw600 fcgreen cpointer open-sugestion' title='Open Detail'";
										}
										else
										{
											$attr_sugestion2 = '';
										}

										if ($sugestion3)
										{
											$attr_sugestion3 = "class='fw600 fcgreen cpointer open-sugestion' title='Open Detail'";
										}
										else
										{
											$attr_sugestion3 = '';
										}

										if ($sugestion4)
										{
											$attr_sugestion4 = "class='fw600 fcgreen cpointer open-sugestion' title='Open Detail'";
										}
										else
										{
											$attr_sugestion4 = '';
										}

										if ($sugestion5)
										{
											$attr_sugestion5 = "class='fw600 fcgreen cpointer open-sugestion2' title='Open Detail'";
										}
										else
										{
											$attr_sugestion5 = '';
										}

										if ($sugestion6)
										{
											$attr_sugestion6 = "class='fw600 fcgreen cpointer open-sugestion2' title='Open Detail'";
										}
										else
										{
											$attr_sugestion6 = '';
										}

										if ($sugestion7)
										{
											$attr_sugestion7 = "class='fw600 fcgreen cpointer open-sugestion2' title='Open Detail'";
										}
										else
										{
											$attr_sugestion7 = '';
										}

										if ($sugestion8)
										{
											$attr_sugestion8 = "class='fw600 fcgreen cpointer open-sugestion2' title='Open Detail'";
										}
										else
										{
											$attr_sugestion8 = '';
										}
									}

									if ($status == '0')
									{
										if (!$responden)
										{
											$show = true;
										}
										else
										{
											$show = false;
										}
									}
									else if ($status == '1')
									{
										if ($responden)
										{
											$show = true;
										}
										else
										{
											$show = false;
										}
									}
									else
									{
										$show = true;
									}

									if ($show == true)
									{
										$jresponden     = COUNT($responden);
										$jsugestion1    = COUNT($sugestion1);
										$jsugestion2    = COUNT($sugestion2);
										$jsugestion3    = COUNT($sugestion3);
										$jsugestion4    = COUNT($sugestion4);
										$jsugestion5    = COUNT($sugestion5);
										$jsugestion6    = COUNT($sugestion6);
										$jsugestion7    = COUNT($sugestion7);
										$jsugestion8    = COUNT($sugestion8);

										$jsugestion_all = $jsugestion1 + $jsugestion2 + $jsugestion3 + $jsugestion4 + $jsugestion5 + $jsugestion6 + $jsugestion7 + $jsugestion8;
										if ($jsugestion_all > 0)
										{
											$jpsugestion1   = ($jsugestion1 / $jsugestion_all) * 100;
											$jpsugestion2   = ($jsugestion2 / $jsugestion_all) * 100;
											$jpsugestion3   = ($jsugestion3 / $jsugestion_all) * 100;
											$jpsugestion4   = ($jsugestion4 / $jsugestion_all) * 100;
											$jpsugestion5   = ($jsugestion5 / $jsugestion_all) * 100;
											$jpsugestion6   = ($jsugestion6 / $jsugestion_all) * 100;
											$jpsugestion7   = ($jsugestion7 / $jsugestion_all) * 100;
											$jpsugestion8   = ($jsugestion8 / $jsugestion_all) * 100;
										}
										else
										{
											$jpsugestion1   = 0;
											$jpsugestion2   = 0;
											$jpsugestion3   = 0;
											$jpsugestion4   = 0;
											$jpsugestion5   = 0;
											$jpsugestion6   = 0;
											$jpsugestion7   = 0;
											$jpsugestion8   = 0;
										}

										$tresponden     += $jresponden;
										$tsugestion1    += $jsugestion1;
										$tsugestion2    += $jsugestion2;
										$tsugestion3    += $jsugestion3;
										$tsugestion4    += $jsugestion4;
										$tsugestion5    += $jsugestion5;
										$tsugestion6    += $jsugestion6;
										$tsugestion7    += $jsugestion7;
										$tsugestion8    += $jsugestion8;
										?>
										<tr>
											<td align="center"><?=$no++?>.</td>
											<td title="<?=$row->judul?>">
												<span class="badge badge-secondary fs12 fw600 px-2 py-1 fcgreen open-st" id="<?=$row->id?>" style="background: aquamarine;cursor: pointer;"><?=$row->nomor_st?></span>
												<span class="badge badge-secondary fs12 fw600 px-2 py-1" style="background: <?=$bg_tipe?>"><i class="fas fa-tags fs10"></i> <?=$row->sub_tipe_pengawasan?></span>
												<span class="badge badge-secondary fs12 fw600 px-2 py-1 fcgrey" style="background: #f2f2f2;"><i class="ion-clipboard fs10"></i> <?=$kategori_survey?></span>
												<br>
												<?=$row->judul?>
												<br>
												<?php
												if ($row->start_date == $row->end_date)
												{
													echo '<i class="fas fa-calendar-alt fcorange"></i> '.tanggal2($row->start_date);
												}
												else
												{
													echo '<i class="fas fa-calendar-alt fcorange"></i> '.tanggal2($row->start_date).' s.d '.tanggal2($row->end_date);
												}
												?>
												<?php
												if ($lokasi)
												{
													echo '<br>';
													foreach ($lokasi as $row_lokasi)
													{
														echo '<i class="ion-android-pin" style="color: orange"></i> '.$row_lokasi->provinsi_nama.', '.$row_lokasi->kota_nama.'<br>';
													}
												}
												?>
											</td>
											<td><?=$row->pelaksana?></td>
											<td align="center" <?=$attr_responden?> id="<?=$row->id?>"><?=$jresponden?></td>
											<td align="center" <?=$attr_sugestion1?> id="<?=$row->id?>:Sangat Tidak Puas:<?=round($jpsugestion1, 2)?>"><?=round($jpsugestion1, 2)?>% (<?=$jsugestion1?>)</td>
											<td align="center" <?=$attr_sugestion2?> id="<?=$row->id?>:Kurang Puas:<?=round($jpsugestion2, 2)?>"><?=round($jpsugestion2, 2)?>% (<?=$jsugestion2?>)</td>
											<td align="center" <?=$attr_sugestion3?> id="<?=$row->id?>:Puas:<?=round($jpsugestion3, 2)?>"><?=round($jpsugestion3, 2)?>% (<?=$jsugestion3?>)</td>
											<td align="center" <?=$attr_sugestion4?> id="<?=$row->id?>:Sangat Puas:<?=round($jpsugestion4, 2)?>"><?=round($jpsugestion4, 2)?>% (<?=$jsugestion4?>)</td>
											<td align="center" <?=$attr_sugestion5?> id="<?=$row->id?>:Sangat Tidak Penting:<?=round($jpsugestion5, 2)?>"><?=round($jpsugestion5, 2)?>% (<?=$jsugestion5?>)</td>
											<td align="center" <?=$attr_sugestion6?> id="<?=$row->id?>:Kurang Penting:<?=round($jpsugestion6, 2)?>"><?=round($jpsugestion6, 2)?>% (<?=$jsugestion6?>)</td>
											<td align="center" <?=$attr_sugestion7?> id="<?=$row->id?>:Penting:<?=round($jpsugestion7, 2)?>"><?=round($jpsugestion7, 2)?>% (<?=$jsugestion7?>)</td>
											<td align="center" <?=$attr_sugestion8?> id="<?=$row->id?>:Sangat Penting:<?=round($jpsugestion8, 2)?>"><?=round($jpsugestion8, 2)?>% (<?=$jsugestion8?>)</td>
										</tr>
										<?php
									}
								}

								$tsugestion_all = $tsugestion1 + $tsugestion2 + $tsugestion3 + $tsugestion4 + $tsugestion5 + $tsugestion6 + $tsugestion7 + $tsugestion8;
								if ($tsugestion_all > 0)
								{
									$tpsugestion1   = ($tsugestion1 / $tsugestion_all) * 100;
									$tpsugestion2   = ($tsugestion2 / $tsugestion_all) * 100;
									$tpsugestion3   = ($tsugestion3 / $tsugestion_all) * 100;
									$tpsugestion4   = ($tsugestion4 / $tsugestion_all) * 100;
									$tpsugestion5   = ($tsugestion5 / $tsugestion_all) * 100;
									$tpsugestion6   = ($tsugestion6 / $tsugestion_all) * 100;
									$tpsugestion7   = ($tsugestion7 / $tsugestion_all) * 100;
									$tpsugestion8   = ($tsugestion8 / $tsugestion_all) * 100;
								}
								else
								{
									$tpsugestion1   = 0;
									$tpsugestion2   = 0;
									$tpsugestion3   = 0;
									$tpsugestion4   = 0;
									$tpsugestion5   = 0;
									$tpsugestion6   = 0;
									$tpsugestion7   = 0;
									$tpsugestion8   = 0;
								}
								?>
							</tbody>
							<tfoot>
								<tr style="background: aliceblue;" class="fw800">
									<td class="tvalign" colspan="3" align="center">Total</td>
									<td class="tvalign" align="center"><?=$tresponden?></td>
									<td class="tvalign" align="center"><?=round($tpsugestion1, 2)?>% (<?=$tsugestion1?>)</td>
									<td class="tvalign" align="center"><?=round($tpsugestion2, 2)?>% (<?=$tsugestion2?>)</td>
									<td class="tvalign" align="center"><?=round($tpsugestion3, 2)?>% (<?=$tsugestion3?>)</td>
									<td class="tvalign" align="center"><?=round($tpsugestion4, 2)?>% (<?=$tsugestion4?>)</td>
									<td class="tvalign" align="center"><?=round($tpsugestion5, 2)?>% (<?=$tsugestion5?>)</td>
									<td class="tvalign" align="center"><?=round($tpsugestion6, 2)?>% (<?=$tsugestion6?>)</td>
									<td class="tvalign" align="center"><?=round($tpsugestion7, 2)?>% (<?=$tsugestion7?>)</td>
									<td class="tvalign" align="center"><?=round($tpsugestion8, 2)?>% (<?=$tsugestion8?>)</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				// 'excelHtml5',
				],
			"iDisplayLength": -1
		});

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.select2').select2();

		$('.open-st').bind('click', function() {
			var internal_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/'+btoa(internal_id),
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

		$('.open-responden').on('click', function() {
			var internal_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>audit/survey/detail_responden/'+btoa(internal_id),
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

		$('.open-sugestion').on('click', function() {
			var exId        = $(this).attr("id");
			var internal_id = exId.split(":")[0];
			var sugestion   = exId.split(":")[1];
			var persentase  = exId.split(":")[2];
			$.ajax({
				url: '<?php echo site_url();?>audit/survey/detail_sugestion/'+btoa(internal_id)+'/'+btoa(sugestion)+'/'+btoa(persentase)+'/'+btoa(1),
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

		$('.open-sugestion2').on('click', function() {
			var exId        = $(this).attr("id");
			var internal_id = exId.split(":")[0];
			var sugestion   = exId.split(":")[1];
			var persentase  = exId.split(":")[2];
			$.ajax({
				url: '<?php echo site_url();?>audit/survey/detail_sugestion/'+btoa(internal_id)+'/'+btoa(sugestion)+'/'+btoa(persentase)+'/'+btoa(2),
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
	});
</script>
