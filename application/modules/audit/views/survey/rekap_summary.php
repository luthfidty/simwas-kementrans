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
	.dtfc-fixed-left {
		background: white;
	}
	table.dataTable thead .sorting, table.dataTable thead .sorting_asc, table.dataTable thead .sorting_desc, table.dataTable thead .sorting_asc_disabled, table.dataTable thead .sorting_desc_disabled {
		position: initial;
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
									<label>Surat Tugas</label>
									<?=form_dropdown('internal_id',$list_st,set_value('internal_id',isset($default['internal_id']) ? $default['internal_id'] : $internal_id),'', "id='internal_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Askpek</label>
									<?=form_dropdown('aspek',$list_aspek,set_value('aspek',isset($default['aspek']) ? $default['aspek'] : $aspek),'', "id='aspek' class='form-control form-control-sm select2' style='width: 100%;'")?>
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
					<div class="card-body" style="overflow:auto;">
						<?php
						if ($aspek == 'ASSURANCE')
						{
							?>
							<table id="datatable" class="table table-bordered table-sm fs14 cpointer" style="width:100%">
								<thead class="fw800">
									<tr>
										<td class="tvalign" rowspan="2" align="center" width="1%">No</td>
										<td class="tvalign" rowspan="2" align="center" width="35%">Tugas</td>
										<td class="tvalign" rowspan="2" align="center">Responden</td>
										<td class="tvalign" rowspan="2" align="center">Waktu Mulai</td>
										<td class="tvalign" rowspan="2" align="center">Waktu Berakhir</td>
										<td class="tvalign" rowspan="2" align="center">Durasi</td>
										<td class="tvalign" colspan="<?=COUNT($kepuasan_assurance)?>" align="center">Tingkat Kepuasan</td>
										<td class="tvalign" colspan="<?=COUNT($kepentingan_assurance)?>" align="center">Tingkat Kepentingan</td>
									</tr>
									<tr>
										<?php
										$no = 1;
										$group_name = '';
										foreach ($kepuasan_assurance as $row_kepuasan)
										{
											if ($group_name == $row_kepuasan->group_name)
											{
												$no++;
											}
											else
											{
												$no = 1;
												$no = $no;
											}
											?>
											<td class="tvalign" align="center" title="<?=$row_kepuasan->deskripsi?>"><?php if ($row_kepuasan->group_name) { echo $row_kepuasan->group_name.' Q'.$no; } else { echo 'Kritik dan Saran'; } ?></td>
											<?php
											$group_name = $row_kepuasan->group_name;
										}
										?>
										<?php
										foreach ($kepentingan_assurance as $row_kepentingan)
										{
											?>
											<td class="tvalign" align="center"><?php if ($row_kepentingan->judul) { echo $row_kepentingan->judul; } else { echo 'Kritik dan Saran'; } ?></td>
											<?php
										}
										?>
									</tr>
								</thead>
								<tbody>
									<?php
									$no = 1;
									$jumlah_responden = 0;
									foreach ($result_assurance as $row)
									{
										$lokasi = $this->spj_model->get_lokasi($row->internal_id);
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

										$awal  = date_create($row->start_time);
										$akhir = date_create($row->end_time);
										$diff  = date_diff($awal, $akhir);
										if ($diff->h > 0)
										{
											$durasi = $diff->h . ' jam '.$diff->i . ' menit '.$diff->s . ' detik';
										}
										else if ($diff->i > 0)
										{
											$durasi = $diff->i . ' menit '.$diff->s . ' detik';
										}
										else if ($diff->s > 0)
										{
											$durasi = $diff->s . ' detik';
										}
										else
										{
											$durasi = '-';
										}
										?>
										<tr>
											<td align="center"><?=$no++?>.</td>
											<td title="<?=$row->judul?>">
												<span class="badge badge-secondary fs12 fw600 px-2 py-1 fcgreen" style="background: aquamarine;cursor: pointer;"><?=$row->nomor_st?></span>
												<span class="badge badge-secondary fs12 fw600 px-2 py-1" style="background: <?=$bg_tipe?>"><i class="fas fa-tags fs10"></i> <?=$row->sub_tipe_pengawasan?></span>
												<span class="badge badge-secondary fs12 fw600 px-2 py-1 fcgrey" style="background: #f2f2f2;"><i class="ion-clipboard fs10"></i> <?=$kategori_survey?></span>
												<br>
												<?=$row->judul?>
												<br>
												<i class="fa fa-bank"></i> <?=$row->pelaksana?>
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
											<td><?php if (trim($row->nama) != '') { echo ucwords(strtolower($row->nama)); } else { echo "Anonymous"; } ?></td>
											<td align="center"><?php if ($row->start_time != '') { echo $row->start_time; } else { echo '-'; } ?></td>
											<td align="center"><?php if ($row->end_time != '') { echo $row->end_time; } else { echo '-'; } ?></td>
											<td align="center"><?=$durasi?></td>
											<?php
											foreach ($kepuasan_assurance as $row_kepuasan)
											{
												$answer_kepuasan = $this->survey_model->get_survey_responden_value($row->internal_id, $row_kepuasan->id, $row->id);
												?>
												<td align="center" title="<?=$answer_kepuasan->answer?>">
													<?php
													if ($row_kepuasan->group_name)
													{
														echo $answer_kepuasan->value * 1;
													}
													else
													{
														if (trim($answer_kepuasan->answer) == '')
														{
															echo '-';
														}
														else
														{
															echo $answer_kepuasan->answer;
														}
													}
													?>
												</td>
												<?php
											}
											?>
											<?php
											foreach ($kepentingan_assurance as $row_kepentingan)
											{
												$answer_kepentingan = $this->survey_model->get_survey_responden_value($row->internal_id, $row_kepentingan->id, $row->id);
												?>
												<td align="center" title="<?=$answer_kepentingan->answer?>"><?=$answer_kepentingan->value * 1?></td>
												<?php
											}
											?>
										</tr>
										<?php
										$jumlah_responden++;
									}
									?>
								</tbody>
								<tfoot>
									<tr style="background: aliceblue;" class="fw800">
										<td class="tvalign" colspan="6" align="center">Total</td>
										<?php
										foreach ($kepuasan_assurance as $row_kepuasan)
										{
											$answer_kepuasan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepuasan->id, 'ALL');
											?>
											<td class="tvalign" align="center">
												<?php
												if ($row_kepuasan->group_name != '')
												{
													echo round(($answer_kepuasan->jumlah_value * 1) / $jumlah_responden, 2);
												}
												else
												{
													echo '';
												}
												?>
											</td>
											<?php
										}
										?>
										<?php
										foreach ($kepentingan_assurance as $row_kepentingan)
										{
											$answer_kepentingan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepentingan->id, 'ALL');
											?>
											<td class="tvalign" align="center"><?=round(($answer_kepentingan->jumlah_value * 1) / $jumlah_responden, 2)?></td>
											<?php
										}
										?>
									</tr>

									<tr style="background: aliceblue;" class="fw800">
										<td class="tvalign" colspan="6" align="center">NRR tertimbang</td>
										<?php
										foreach ($kepuasan_assurance as $row_kepuasan)
										{
											$answer_kepuasan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepuasan->id, 'ALL');
											?>
											<td class="tvalign" align="center">
												<?php
												if ($row_kepuasan->group_name != '')
												{
													echo round((($answer_kepuasan->jumlah_value * 1) / $jumlah_responden) * 0.09, 2);
												}
												else
												{
													echo '';
												}
												?>
											</td>
											<?php
										}
										?>
										<?php
										foreach ($kepentingan_assurance as $row_kepentingan)
										{
											$answer_kepentingan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepentingan->id, 'ALL');
											?>
											<td class="tvalign" align="center">-</td>
											<?php
										}
										?>
									</tr>

									<tr style="background: aliceblue;" class="fw800">
										<td class="tvalign" colspan="6" align="center">Jumlah NRR IKM tertimabang</td>
										<?php
										$jumlah_nrr = 0;
										foreach ($kepuasan_assurance as $row_kepuasan)
										{
											$answer_kepuasan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepuasan->id, 'ALL');
											if ($row_kepuasan->group_name != '')
											{
												$jumlah_nrr += (($answer_kepuasan->jumlah_value * 1) / $jumlah_responden) * 0.09;
											}
											else
											{
												$jumlah_nrr += 0;
											}
										}
										?>
										<td class="tvalign" colspan="<?=COUNT($kepuasan_assurance)?>" align="center"><?=round($jumlah_nrr, 2)?></td>
										<?php
										foreach ($kepentingan_assurance as $row_kepentingan)
										{
											$answer_kepentingan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepentingan->id, 'ALL');
											?>
											<td class="tvalign" align="center">-</td>
											<?php
										}
										?>
									</tr>

									<tr style="background: aliceblue;" class="fw800">
										<td class="tvalign" colspan="6" align="center">Index Kepuasan</td>
										<?php
										$jumlah_nrr = 0;
										foreach ($kepuasan_assurance as $row_kepuasan)
										{
											$answer_kepuasan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepuasan->id, 'ALL');
											if ($row_kepuasan->group_name != '')
											{
												$jumlah_nrr += (($answer_kepuasan->jumlah_value * 1) / $jumlah_responden) * 0.09;
											}
											else
											{
												$jumlah_nrr += 0;
											}
										}
										?>
										<td class="tvalign" colspan="<?=COUNT($kepuasan_assurance)?>" align="center"><?=round($jumlah_nrr * 25, 2)?></td>
										<?php
										foreach ($kepentingan_assurance as $row_kepentingan)
										{
											$answer_kepentingan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepentingan->id, 'ALL');
											?>
											<td class="tvalign" align="center">-</td>
											<?php
										}
										?>
									</tr>
								</tfoot>
							</table>
							<?php
						}
						else
						{
							?>
							<table id="datatable" class="table table-bordered table-sm fs14 cpointer" style="width:100%">
								<thead class="fw800">
									<tr>
										<td class="tvalign" rowspan="2" align="center" width="1%">No</td>
										<td class="tvalign" rowspan="2" align="center" width="35%">Tugas</td>
										<td class="tvalign" rowspan="2" align="center">Responden</td>
										<td class="tvalign" rowspan="2" align="center">Waktu Mulai</td>
										<td class="tvalign" rowspan="2" align="center">Waktu Berakhir</td>
										<td class="tvalign" rowspan="2" align="center">Durasi</td>
										<td class="tvalign" colspan="<?=COUNT($kepuasan_consulting)?>" align="center">Tingkat Kepuasan</td>
										<td class="tvalign" colspan="<?=COUNT($kepentingan_consulting)?>" align="center">Tingkat Kepentingan</td>
									</tr>
									<tr>
										<?php
										$no = 1;
										$group_name = '';
										foreach ($kepuasan_consulting as $row_kepuasan)
										{
											if ($group_name == $row_kepuasan->group_name)
											{
												$no++;
											}
											else
											{
												$no = 1;
												$no = $no;
											}
											?>
											<td class="tvalign" align="center" title="<?=$row_kepuasan->deskripsi?>"><?php if ($row_kepuasan->group_name) { echo $row_kepuasan->group_name.' Q'.$no; } else { echo 'Kritik dan Saran'; } ?></td>
											<?php
											$group_name = $row_kepuasan->group_name;
										}
										?>
										<?php
										foreach ($kepentingan_consulting as $row_kepentingan)
										{
											?>
											<td class="tvalign" align="center"><?php if ($row_kepentingan->judul) { echo $row_kepentingan->judul; } else { echo 'Kritik dan Saran'; } ?></td>
											<?php
										}
										?>
									</tr>
								</thead>
								<tbody>
									<?php
									$no = 1;
									$jumlah_responden = 0;
									foreach ($result_consulting as $row)
									{
										$lokasi = $this->spj_model->get_lokasi($row->internal_id);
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

										$awal  = date_create($row->start_time);
										$akhir = date_create($row->end_time);
										$diff  = date_diff($awal, $akhir);
										if ($diff->h > 0)
										{
											$durasi = $diff->h . ' jam '.$diff->i . ' menit '.$diff->s . ' detik';
										}
										else if ($diff->i > 0)
										{
											$durasi = $diff->i . ' menit '.$diff->s . ' detik';
										}
										else if ($diff->s > 0)
										{
											$durasi = $diff->s . ' detik';
										}
										else
										{
											$durasi = '-';
										}
										?>
										<tr>
											<td align="center"><?=$no++?>.</td>
											<td title="<?=$row->judul?>">
												<span class="badge badge-secondary fs12 fw600 px-2 py-1 fcgreen" style="background: aquamarine;cursor: pointer;"><?=$row->nomor_st?></span>
												<span class="badge badge-secondary fs12 fw600 px-2 py-1" style="background: <?=$bg_tipe?>"><i class="fas fa-tags fs10"></i> <?=$row->sub_tipe_pengawasan?></span>
												<span class="badge badge-secondary fs12 fw600 px-2 py-1 fcgrey" style="background: #f2f2f2;"><i class="ion-clipboard fs10"></i> <?=$kategori_survey?></span>
												<br>
												<?=$row->judul?>
												<br>
												<i class="fa fa-bank"></i> <?=$row->pelaksana?>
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
											<td><?php if (trim($row->nama) != '') { echo ucwords(strtolower($row->nama)); } else { echo "Anonymous"; } ?></td>
											<td align="center"><?php if ($row->start_time != '') { echo $row->start_time; } else { echo '-'; } ?></td>
											<td align="center"><?php if ($row->end_time != '') { echo $row->end_time; } else { echo '-'; } ?></td>
											<td align="center"><?=$durasi?></td>
											<?php
											foreach ($kepuasan_consulting as $row_kepuasan)
											{
												$answer_kepuasan = $this->survey_model->get_survey_responden_value($row->internal_id, $row_kepuasan->id, $row->id);
												?>
												<td align="center" title="<?=$answer_kepuasan->answer?>">
													<?php
													if ($row_kepuasan->group_name)
													{
														echo $answer_kepuasan->value * 1;
													}
													else
													{
														if (trim($answer_kepuasan->answer) == '')
														{
															echo '-';
														}
														else
														{
															echo $answer_kepuasan->answer;
														}
													}
													?>
												</td>
												<?php
											}
											?>
											<?php
											foreach ($kepentingan_consulting as $row_kepentingan)
											{
												$answer_kepentingan = $this->survey_model->get_survey_responden_value($row->internal_id, $row_kepentingan->id, $row->id);
												?>
												<td align="center" title="<?=$answer_kepentingan->answer?>"><?=$answer_kepentingan->value * 1?></td>
												<?php
											}
											?>
										</tr>
										<?php
										$jumlah_responden++;
									}
									?>
								</tbody>
								<tfoot>
									<tr style="background: aliceblue;" class="fw800">
										<td class="tvalign" colspan="6" align="center">Total</td>
										<?php
										foreach ($kepuasan_consulting as $row_kepuasan)
										{
											$answer_kepuasan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepuasan->id, 'ALL');
											?>
											<td class="tvalign" align="center">
												<?php
												if ($row_kepuasan->group_name != '')
												{
													echo round(($answer_kepuasan->jumlah_value * 1) / $jumlah_responden, 2);
												}
												else
												{
													echo '';
												}
												?>
											</td>
											<?php
										}
										?>
										<?php
										foreach ($kepentingan_consulting as $row_kepentingan)
										{
											$answer_kepentingan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepentingan->id, 'ALL');
											?>
											<td class="tvalign" align="center"><?=round(($answer_kepentingan->jumlah_value * 1) / $jumlah_responden, 2)?></td>
											<?php
										}
										?>
									</tr>
									<tr style="background: aliceblue;" class="fw800">
										<td class="tvalign" colspan="6" align="center">NRR tertimbang</td>
										<?php
										foreach ($kepuasan_consulting as $row_kepuasan)
										{
											$answer_kepuasan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepuasan->id, 'ALL');
											?>
											<td class="tvalign" align="center">
												<?php
												if ($row_kepuasan->group_name != '')
												{
													echo round((($answer_kepuasan->jumlah_value * 1) / $jumlah_responden) * 0.09, 2);
												}
												else
												{
													echo '';
												}
												?>
											</td>
											<?php
										}
										?>
										<?php
										foreach ($kepentingan_consulting as $row_kepentingan)
										{
											$answer_kepentingan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepentingan->id, 'ALL');
											?>
											<td class="tvalign" align="center"><?=round(($answer_kepentingan->jumlah_value * 1) / $jumlah_responden, 2)?></td>
											<?php
										}
										?>
									</tr>

									<tr style="background: aliceblue;" class="fw800">
										<td class="tvalign" colspan="6" align="center">Jumlah NRR IKM tertimabang</td>
										<?php
										$jumlah_nrr = 0;
										foreach ($kepuasan_consulting as $row_kepuasan)
										{
											$answer_kepuasan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepuasan->id, 'ALL');
											if ($row_kepuasan->group_name != '')
											{
												$jumlah_nrr += (($answer_kepuasan->jumlah_value * 1) / $jumlah_responden) * 0.09;
											}
											else
											{
												$jumlah_nrr += 0;
											}
										}
										?>
										<td class="tvalign" colspan="<?=COUNT($kepuasan_consulting)?>" align="center"><?=round($jumlah_nrr, 2)?></td>
										<?php
										foreach ($kepentingan_consulting as $row_kepentingan)
										{
											$answer_kepentingan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepentingan->id, 'ALL');
											?>
											<td class="tvalign" align="center">-</td>
											<?php
										}
										?>
									</tr>

									<tr style="background: aliceblue;" class="fw800">
										<td class="tvalign" colspan="6" align="center">Index Kepuasan</td>
										<?php
										$jumlah_nrr = 0;
										foreach ($kepuasan_consulting as $row_kepuasan)
										{
											$answer_kepuasan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepuasan->id, 'ALL');
											if ($row_kepuasan->group_name != '')
											{
												$jumlah_nrr += (($answer_kepuasan->jumlah_value * 1) / $jumlah_responden) * 0.09;
											}
											else
											{
												$jumlah_nrr += 0;
											}
										}
										?>
										<td class="tvalign" colspan="<?=COUNT($kepuasan_consulting)?>" align="center"><?=round($jumlah_nrr * 25, 2)?></td>
										<?php
										foreach ($kepentingan_consulting as $row_kepentingan)
										{
											$answer_kepentingan = $this->survey_model->get_survey_responden_value_summary($internal_id, $pelaksana_id, $tanggal_awal, $tanggal_akhir, $aspek, $row_kepentingan->id, 'ALL');
											?>
											<td class="tvalign" align="center">-</td>
											<?php
										}
										?>
									</tr>
								</tfoot>
							</table>
							<?php
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		// var table = $('#datatable').DataTable( {
		// 	scrollY:        "500px",
		// 	scrollX:        true,
		// 	scrollCollapse: true,
		// 	paging:         false,
		// 	fixedColumns:   {
		// 		left: 2
		// 	},
		// } );

		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"buttons": [
			'colvis',
			'excelHtml5',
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
	});
</script>
