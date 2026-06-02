<style type="text/css">
	.fcorange {
		color: #f96d01;
	}
	.bgorange {
		background: #f96d01;
	}
	.fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
	.fcdarkblue {
		color: darkblue;
	}
	.box-border {
		position: initial !important;
		border: 1px solid #cccccc;
		box-shadow: rgb(3 18 26 / 20%) 0px 1px 2px;
		margin-bottom: 15px;
		border-radius: 6px !important;
	}
	.content-list::-webkit-scrollbar {
		display: none;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.card-header-title {
		position: absolute;
		bottom: 8px;
	}
	.img-circle-sm {
		width: 30px;height: 30px;border-radius: 10px;
	}
	.tvalign {
		vertical-align: middle !important;
	}
	.lha {
		font-family: Arial, Helvetica, sans-serif;
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}

	.table tr {
		cursor: pointer;
	}

	.hiddenRow {
		padding: 0 0px !important;
		background-color: white;
		font-size: 14px;
		border: none !important;
	}
	.dnone {
		display: none;
	}
	.tr-spj:hover {
		background: #42DCA3;
		cursor: pointer;
		color: white;
		font-weight: 800;
	}
	.tr-spj {
		background: aliceblue;
		cursor: pointer;
	}
	.tr-my-spj {
		background: lightseagreen !important;
		color: white !important;
		font-weight: 400;
	}
	.bukti-spj {
		border-bottom: 1px dashed #b2b2b2;
	}
	.bukti-spj:hover {
		background: aliceblue;
		cursor: pointer;
	}
	.nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
		color: #fd7e14;
		font-weight: 800;
		border-top: 2px solid;
	}
	.card-primary.card-outline-tabs>.card-header a.active {
		color: #212529;
		border-top: 3px solid #212529;
		font-weight: 800;
	}
	tr[aria-expanded="true"]{
		background-color: #42DCA3;
		color: white;
		font-weight: 800;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	dl, ol, ul {
		padding-left: 1rem;
		margin-top: 0;
		margin-bottom: 0.5rem;
	}
</style>
<section class="content ffRoboto fw200">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs14 mt-2"><i class="fa fa-info mr-1 fcred"></i> <?=$header->judul?></h3>
					</div>
					<div class="card-body fs14 content-list" style="overflow: auto;">
						<table class="table table-sm table-bordered table-hover" id="datatable" width="100%">
							<thead>
								<tr style="background: aliceblue;">
									<td align="center">No.</td>
									<td align="center">Responden</td>
									<td align="center">Kode</td>
									<td align="center">Start Time</td>
									<td align="center">End Time</td>
									<td align="center">Duration</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no  = 1;
								foreach ($detail_responden as $row_responden) 
								{
									$penugasan = $this->survey_model->get_penugasan($row_responden->kode);
									$awal      = date_create($row_responden->start_time);
									$akhir     = date_create($row_responden->end_time);
									$diff      = date_diff($awal, $akhir);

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
										<td class="tvalign" align="center" width="1%"><?=$no++?></td>
										<td data-toggle="collapse" data-target="#tr-<?=$row_responden->id?>" aria-expanded="false" aria-controls="tr-<?=$row_responden->id?>" class="accordion-toggle"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?php if (trim($row_responden->nama) != '') { echo $row_responden->nama; } else { echo "Anonymous"; } ?> <i class="fa fa-caret-down mt-2 fcorange" style="float: right;"></i></td>
										<td align="center" width="20%"><?php if ($penugasan) { echo "<b class='fcgreen fw800'>".$penugasan->nomor_st."</b>"; } else { echo "-"; }?></td>
										<td align="center" width="15%"><?php if ($row_responden->start_time != '') { echo $row_responden->start_time; } else { echo '-'; } ?></td>
										<td align="center" width="15%"><?php if ($row_responden->end_time != '') { echo $row_responden->end_time; } else { echo '-'; } ?></td>
										<td align="center" width="15%"><?=$durasi?></td>
									</tr>
									<tr>
										<td class="hiddenRow" colspan="6">
											<div class="accordian-body collapse" id="tr-<?=$row_responden->id?>" data-parent="#datatable">
												<div class="col-sm-12">
													<div class="form-group row mb-0">
														<label class="col-sm-12 px-2 py-1 mb-0 fcwhite" style="background: #3f51b5;">Tingkat Kepuasan dalam Aspek <?=ucwords(strtolower($header->aspek))?></label>
													</div>
													<?php
													if ($question) 
													{
														$no_question = 1;
														$group_name = '';
														foreach ($question as $row_question) 
														{
															$answer = $this->survey_model->get_survey_response_answer($survey_id, $row_question->id, $row_responden->id);
															?>
															<div class="form-group row">
																<?php
																if ($group_name != $row_question->group_name) 
																{
																	if (trim($row_question->group_name) != '') 
																	{
																		?>
																		<label class="col-sm-12 px-2 py-1" style="background: aliceblue;"><?=$row_question->group_name?></label>
																		<?php
																	}
																	else
																	{
																		?>
																		<label class="col-sm-12 px-2 py-1" style="background: aliceblue;">Lainnya</label>
																		<?php
																	}
																}
																?>
																<?php
																if (trim($row_question->judul) != '') 
																{
																	?>
																	<label class="col-sm-12"><?=$row_question->judul?></label>
																	<?php
																}
																?>
																<?php
																if (trim($row_question->deskripsi) != '') 
																{
																	?>
																	<div class="col-sm-12 fw200">(<?=$no_question++?>) <?=$row_question->deskripsi?></div>
																	<?php
																}
																?>
																<div class="col-sm-12 mt-2">
																	<div class="form-group row mb-0">
																		<div class="col-sm-12">
																			<p>Jawaban : <b class="fw800"><?php if (trim($answer->answer) != '') { echo $answer->answer; } else { echo "-"; }  ?></b></p>
																		</div>
																	</div>
																</div>
															</div>
															<?php
															$group_name = $row_question->group_name;
														}
													}
													else
													{
														?>
														<div class="form-group row">
															<div class="col-sm-12">
																<center>
																	<h5><strong>Kuesioner Tidak Tersedia</strong></h5>
																</center>
															</div>
														</div>
														<?php
													}
													?>
													<?php
													if ($question2) 
													{
														?>
														<div class="form-group row mb-0">
															<label class="col-sm-12 px-2 py-1 mb-0 fcwhite" style="background: #3f51b5;">Tingkat Kepentingan dalam Aspek <?=ucwords(strtolower($header->aspek))?></label>
														</div>
														<?php
														$group_name = '';
														foreach ($question2 as $row_question2) 
														{
															$answer2 = $this->survey_model->get_survey_response_answer($survey_id, $row_question2->id, $row_responden->id);
															?>
															<div class="form-group row mb-2">
																<?php
																if ($group_name != $row_question2->group_name) 
																{
																	if (trim($row_question2->group_name) != '') 
																	{
																		?>
																		<label class="col-sm-12 px-2 py-1" style="background: aliceblue;"><?=$row_question2->group_name?></label>
																		<?php
																	}
																	else
																	{
																		?>
																		<label class="col-sm-12 px-2 py-1" style="background: aliceblue;">Lainnya</label>
																		<?php
																	}
																}
																?>
																<?php
																if (trim($row_question2->judul) != '') 
																{
																	?>
																	<label class="col-sm-12 px-2 py-1 mb-0" style="background: aliceblue;"><?=$row_question2->judul?></label>
																	<?php
																}
																?>
																<?php
																if (trim($row_question2->deskripsi) != '') 
																{
																	?>
																	<div class="col-sm-12 fw200"><?=$row_question2->deskripsi?></div>
																	<?php
																}
																?>
																<div class="col-sm-12 mt-2">
																	<div class="form-group row mb-0">
																		<div class="col-sm-12">
																			<p>Jawaban : <b class="fw800"><?php if (trim($answer2->answer) != '') { echo $answer2->answer; } else { echo "-"; }  ?></b></p>
																		</div>
																	</div>
																</div>
															</div>
															<?php
															$group_name = $row_question2->group_name;
														}
													}
													?>
												</div>												
											</div>												
										</td>
										<td class="dnone"></td>
										<td class="dnone"></td>
										<td class="dnone"></td>
										<td class="dnone"></td>
										<td class="dnone"></td>
									</tr>
									<?php 
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close() ?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging": false,
			"aaSorting": [],
			"ordering": false,
			"info":     false,
			"buttons": [
			'colvis',
			// 'copyHtml5',
			],
		});
	});
</script>