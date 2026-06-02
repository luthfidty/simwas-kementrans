<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?> <b class="fw600 fcgreen"><?=$penugasan->nomor_st?></b></h5>
			</div>
			<div class="modal-body p-2" style="overflow: auto;">
				<center>
					<h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';"><?=$header->judul?></h5>
				</center>
				<?php
				if ($penugasan) 
				{
					?>
					<div class="form-group row mb-0">
						<div class="col-sm-12">
							<table class="table table-sm fs14 ffRoboto mb-0">
								<tr>
									<td width="15%">Pelaksana</td>
									<td>:</td>
									<td><?=$penugasan->pelaksana?></td>
								</tr>
								<tr>
									<td>Tipe Penugasan</td>
									<td>:</td>
									<td><?=$penugasan->tipe_pengawasan?></td>
								</tr>
								<tr>
									<td>Sub Tipe Penugasan</td>
									<td>:</td>
									<td><?=$penugasan->sub_tipe_pengawasan?></td>
								</tr>
								<tr>
									<td>Tanggal Penugasan</td>
									<td>:</td>
									<td>
										<?php
										if ($penugasan->start_date == $penugasan->end_date) 
										{
											echo tanggal($penugasan->start_date);
										}
										else
										{
											echo tanggal($penugasan->start_date).' s.d '.tanggal($penugasan->end_date);
										}
										?>
									</td>
								</tr>
								<tr>
									<td>Judul Kegiatan</td>
									<td>:</td>
									<td><?=$penugasan->judul?></td>
								</tr>
							</table>
						</div>
					</div>
					<?php
				}
				?>
				<table id="datatable2" class="table table-bordered table-hover table-sm fs14 ffRoboto">
					<thead class="fw800">
						<tr>
							<td class="tvalign" rowspan="2" align="center" width="1%">No</td>
							<td class="tvalign" rowspan="2" align="center">Responden</td>
							<td class="tvalign" rowspan="2" align="center">Waktu Mulai</td>
							<td class="tvalign" rowspan="2" align="center">Waktu Berakhir</td>
							<td class="tvalign" rowspan="2" align="center">Durasi</td>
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
						$tsugestion1 = 0;
						$tsugestion2 = 0;
						$tsugestion3 = 0;
						$tsugestion4 = 0;
						$tsugestion5 = 0;
						$tsugestion6 = 0;
						$tsugestion7 = 0;
						$tsugestion8 = 0;
						foreach ($responden as $row_responden) 
						{
							$sugestion1 = $this->survey_model->get_survey_sugestion_auditan($internal_id, $row_responden->id, 'Sangat Tidak Puas');
							$sugestion2 = $this->survey_model->get_survey_sugestion_auditan($internal_id, $row_responden->id, 'Kurang Puas');
							$sugestion3 = $this->survey_model->get_survey_sugestion_auditan($internal_id, $row_responden->id, 'Puas');
							$sugestion4 = $this->survey_model->get_survey_sugestion_auditan($internal_id, $row_responden->id, 'Sangat Puas');

							$sugestion5 = $this->survey_model->get_survey_sugestion_auditan($internal_id, $row_responden->id, 'Sangat Tidak Penting');
							$sugestion6 = $this->survey_model->get_survey_sugestion_auditan($internal_id, $row_responden->id, 'Kurang Penting');
							$sugestion7 = $this->survey_model->get_survey_sugestion_auditan($internal_id, $row_responden->id, 'Penting');
							$sugestion8 = $this->survey_model->get_survey_sugestion_auditan($internal_id, $row_responden->id, 'Sangat Penting');

							$question   = $this->survey_model->get_survey_question($row_responden->survey_id);
							$question2  = $this->survey_model->get_survey_question2($row_responden->survey_id);
							$awal       = date_create($row_responden->start_time);
							$akhir      = date_create($row_responden->end_time);
							$diff       = date_diff($awal, $akhir);

							$tsugestion1 += COUNT($sugestion1);
							$tsugestion2 += COUNT($sugestion2);
							$tsugestion3 += COUNT($sugestion3);
							$tsugestion4 += COUNT($sugestion4);
							$tsugestion5 += COUNT($sugestion5);
							$tsugestion6 += COUNT($sugestion6);
							$tsugestion7 += COUNT($sugestion7);
							$tsugestion8 += COUNT($sugestion8);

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
							<tr data-toggle="collapse" data-target="#tr-<?=$row_responden->id?>" aria-expanded="false" aria-controls="tr-<?=$row_responden->id?>" class="accordion-toggle cpointer">
								<td align="center"><?=$no++?>.</td>
								<td><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?php if (trim($row_responden->nama) != '') { echo ucwords(strtolower($row_responden->nama)); } else { echo "Anonymous"; } ?></td>
								<td align="center"><?php if ($row_responden->start_time != '') { echo $row_responden->start_time; } else { echo '-'; } ?></td>
								<td align="center"><?php if ($row_responden->end_time != '') { echo $row_responden->end_time; } else { echo '-'; } ?></td>
								<td align="center"><?=$durasi?></td>
								<td align="center"><?=COUNT($sugestion1)?></td>
								<td align="center"><?=COUNT($sugestion2)?></td>
								<td align="center"><?=COUNT($sugestion3)?></td>
								<td align="center"><?=COUNT($sugestion4)?></td>
								<td align="center"><?=COUNT($sugestion5)?></td>
								<td align="center"><?=COUNT($sugestion6)?></td>
								<td align="center"><?=COUNT($sugestion7)?></td>
								<td align="center"><?=COUNT($sugestion8)?></td>
							</tr>
							<tr>
								<td class="hiddenRow" colspan="13">
									<div class="accordian-body collapse" id="tr-<?=$row_responden->id?>" data-parent="#datatable2">
										<div class="col-sm-12">
											<div class="form-group row mb-0">
												<label class="col-sm-12 px-2 py-1 mb-0 fcwhite" style="background: #e91e63;">Tingkat Kepuasan dalam Aspek <?=ucwords(strtolower($header->aspek))?></label>
											</div>
											<?php
											if ($question) 
											{
												$no_question = 1;
												$group_name = '';
												foreach ($question as $row_question) 
												{
													$answer = $this->survey_model->get_survey_response_answer($row_responden->survey_id, $row_question->id, $row_responden->id);
													?>
													<div class="form-group row mb-0">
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
															<h5><strong>Survey Tidak Tersedia</strong></h5>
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
													<label class="col-sm-12 px-2 py-1 mb-0 fcwhite" style="background: #e91e63;">Tingkat Kepentingan dalam Aspek <?=ucwords(strtolower($header->aspek))?></label>
												</div>
												<?php
												$group_name = '';
												foreach ($question2 as $row_question2) 
												{
													$answer2 = $this->survey_model->get_survey_response_answer($row_responden->survey_id, $row_question2->id, $row_responden->id);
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
																	<p class="mb-0">Jawaban : <b class="fw800"><?php if (trim($answer2->answer) != '') { echo $answer2->answer; } else { echo "-"; }  ?></b></p>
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
								<td class="dnone"></td>
								<td class="dnone"></td>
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
					<tfoot>
						<tr style="background: aliceblue;" class="fw800">
							<td class="tvalign" colspan="5" align="center">Total</td>
							<td class="tvalign" align="center"><?=$tsugestion1?></td>
							<td class="tvalign" align="center"><?=$tsugestion2?></td>
							<td class="tvalign" align="center"><?=$tsugestion3?></td>
							<td class="tvalign" align="center"><?=$tsugestion4?></td>
							<td class="tvalign" align="center"><?=$tsugestion5?></td>
							<td class="tvalign" align="center"><?=$tsugestion6?></td>
							<td class="tvalign" align="center"><?=$tsugestion7?></td>
							<td class="tvalign" align="center"><?=$tsugestion8?></td>
						</tr>
					</tfoot>
				</table>
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-lg-12">
					<button type="button" class="btn btn-default btn-block" data-dismiss="modal">&#10005; Close</button>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true
		});

		$("#datatable2").dataTable({
			// "dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging": false,
			"aaSorting": [],
			"ordering": false,
			"info":     false,
			"searching": false,
			// "buttons": [
			// 'colvis',
			// 'copyHtml5',
			// ],
		});
	});
</script>