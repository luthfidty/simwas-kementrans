<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?> (<b><?=$persentase?>%</b> <b class="fw600 fcorange"><?=$sugestion?></b>)</h5>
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
									<td width="20%">Pelaksana</td>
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
				<table id="datatable3" class="table table-bordered table-hover table-sm fs14 ffRoboto">
					<thead class="fw800">
						<tr>
							<td class="tvalign" align="center" width="1%">No</td>
							<td class="tvalign" align="center">Indikator Penilaian</td>
							<?php if ($tingkat == 1) { ?>
								<td class="tvalign" align="center">Pertanyaan</td>
							<?php } ?>
							<td class="tvalign" align="center">Jawaban</td>
							<td class="tvalign" align="center">Total Responden</td>
							<td class="tvalign" align="center">Jumlah Responden <?=$sugestion?></td>
						</tr>
					</thead>
					<tbody>
						<?php
						$no 		= 1;
						$tresponden = 0;
						foreach ($sugestion_answer as $row_sugestion_answer) 
						{
							$responden_answer = $this->survey_model->get_survey_responden_auditan_group($internal_id, $row_sugestion_answer->survey_question_id, $sugestion);
							$tresponden       += $row_sugestion_answer->jumlah_responden;
							?>
							<tr data-toggle="collapse" data-target="#tr-answer-<?=$row_sugestion_answer->id?>" aria-expanded="false" aria-controls="tr-answer-<?=$row_sugestion_answer->id?>" class="accordion-toggle cpointer">
								<td align="center"><?=$no++?>.</td>
								<td>
									<?php if ($tingkat == 1) { ?>
										<?=$row_sugestion_answer->group_name?>
									<?php } else { ?> 
										<?=$row_sugestion_answer->judul?>
									<?php } ?>
								</td>
								<?php if ($tingkat == 1) { ?>
									<td><?=$row_sugestion_answer->deskripsi?></td>
								<?php } ?>
								<td align="center"><?=$sugestion?></td>
								<td align="center"><?=COUNT($responden)?></td>
								<td align="center"><?=$row_sugestion_answer->jumlah_responden?></td>
							</tr>
							<tr>
								<td class="hiddenRow" colspan="<?php if ($tingkat == 1) { echo '6'; } else { echo '5'; } ?>">
									<div class="accordian-body collapse" id="tr-answer-<?=$row_sugestion_answer->id?>" data-parent="#datatable3">
										<div class="col-sm-12 pt-1 pb-0 px-1" style="display: flex;flex-wrap: wrap;">
											<?php
											foreach ($responden_answer as $row_responden_answer) 
											{
												?>
												<div class="user-card">
													<img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm2 mr-1"> <?php if (trim($row_responden_answer->nama) != '') { echo ucwords(strtolower($row_responden_answer->nama)); } else { echo "Anonymous"; } ?>
												</div>
												<?php
											}
											?>
										</div>
									</div>
								</td>
								<?php if ($tingkat == 1) { ?>
									<td class="dnone"></td>
								<?php } ?>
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
							<td class="tvalign" colspan="<?php if ($tingkat == 1) { echo '5'; } else { echo '4'; } ?>" align="center">Total</td>
							<td class="tvalign" align="center"><?=$tresponden?></td>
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

		$("#datatable3").dataTable({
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