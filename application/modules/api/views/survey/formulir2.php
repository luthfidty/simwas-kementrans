<style type="text/css">
	.papper {
		font-family: 'Roboto' !important;
		color: black;
		width: 21cm;
		/*min-height: 29.7cm;*/
		padding: 1.5cm !important;
		margin: 0;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 5%);
	}

	.pdfContent {
		height: 1120px;
		width: 793px;
	}

	@media only screen and (max-width: 800px) {

		.papper {
			width: 100%;
		}

		.pdfContent {
			height: 800px;
			width: 100%;
		}

		.custom-control-label {
			margin-left:.5em;
		}

		.custom-control-label::before {
			width: 2rem;
		    height: 2rem;
			left: -2.5rem;
		}

		.custom-control-label::after {
			width: 2rem;
		    height: 2rem;
			left: -2.5rem;
		}

		.jwb {
			padding: 0.5rem!important;
		}

		#loading-survey{
			width: 30px;
		}

		div {
			font-size: 35px;
		}

		h5 {
			font-size: 40px;
		}

		h3 {
			font-size: 45px;
		}

		.form-control-sm {
			height: calc(3rem + 5px);
			padding: 2rem 2rem;
			font-size: 2.5rem;
			line-height: 1.5;
			border-radius: 0.2rem;
		}

		.mb-2, .my-2 {
			margin-bottom: 1.5rem!important;
		}

		.mb-3, .my-3 {
			margin-bottom: 2rem!important;
		}

		.btn-group-sm>.btn, .btn-sm {
			padding: 0.5rem 1rem;
			font-size: 2rem;
			line-height: 1.5;
			border-radius: 0.2rem;
		}

		.btn-success {
			font-size: 2rem;
		    padding: 0.5rem 1rem;
		}

		#content-survey{
			line-height: 1.2;
		}

		.mb-4, .my-4 {
			margin-bottom: 4rem!important;
		}

		.pl-2, .px-2 {
			padding-left: 1rem!important;
		}
		.pr-2, .px-2 {
			padding-right: 1rem!important;
		}
		.pb-1, .py-1 {
			padding-bottom: 1rem!important;
		}
		.pt-1, .py-1 {
			padding-top: 1rem!important;
		}

		.mt-2, .my-2 {
			margin-top: 1.5rem!important;
		}
		.pt-2, .py-2 {
			padding-top: 2rem!important;
		}
	}

	@media screen and (max-width: 600px) {
		.papper {
			width: 100% !important;
			padding: 30px !important;
		}

		.pdfContent {
			height: auto !important;
			width: auto !important;
		}

		div {
			font-size: 10px;
		}

		h5 {
			font-size:12px;
		}
	}

	:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
		font-size: 1.17em;
		margin-block-start: 1em;
		margin-block-end: 1em;
	}
	.fs14 {
		font-size: 14px;
	}
	.fs13 {
		font-size: 13px;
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
	.fcwhite {
		color: white;
	}
	.table-bordered {
		border: 1px solid #000;
	}
	.table {
		width: 100%;
		margin-bottom: 1rem;
		color: #000;
		background-color: transparent;
	}
	table {
		display: table;
		border-collapse: collapse;
		box-sizing: border-box;
		text-indent: initial;
		border-spacing: 2px;
		border-color: black;
	}
	thead {
		display: table-header-group;
		vertical-align: middle;
		border-color: inherit;
	}
	tr {
		line-height: 1.5;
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
	}
	.table-sm td, .table-sm th {
		padding: 2px;
	}
	td {
		padding: 0px;
		display: table-cell;
		vertical-align: inherit;
	}
	.tvalign {
		vertical-align: top !important;
	}
	th {
		display: table-cell;
		vertical-align: inherit;
		font-weight: bold;
		text-align: -internal-center;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 25px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	li {
		padding-left: 5px;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
	thead.report-header {
		display: table-header-group;
	}
	.alert-danger {
		color: white;
		-webkit-animation: danger 1000ms infinite;
		-moz-animation: danger 1000ms infinite;
		-o-animation: danger 1000ms infinite;
		animation: danger 1000ms infinite;
	}

	@-webkit-keyframes danger {
		0% { background-color: #e80016; -webkit-box-shadow: 0 0 3px #e80016; }
		50% { background-color: #ab0010; -webkit-box-shadow: 0 0 20px #ab0010; }
		100% { background-color: #e80016; -webkit-box-shadow: 0 0 3px #e80016; }
	}

	@-moz-keyframes danger {
		0% { background-color: #e80016; -moz-box-shadow: 0 0 3px #e80016; }
		50% { background-color: #ab0010; -moz-box-shadow: 0 0 20px #ab0010; }
		100% { background-color: #e80016; -moz-box-shadow: 0 0 3px #e80016; }
	}

	@-o-keyframes danger {
		0% { background-color: #e80016; box-shadow: 0 0 3px #e80016; }
		50% { background-color: #ab0010; box-shadow: 0 0 20px #ab0010; }
		100% { background-color: #e80016; box-shadow: 0 0 3px #e80016; }
	}

	@keyframes danger {
		0% { background-color: #e80016; box-shadow: 0 0 3px #e80016; }
		50% { background-color: #ab0010; box-shadow: 0 0 20px #ab0010; }
		100% { background-color: #e80016; box-shadow: 0 0 3px #e80016; }
	}
</style>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="col-lg-12" style="text-align: -webkit-center;padding: 20px;background: #f6f7f9;overflow: auto;">
	<!-- <?php
	if ($header->file_pendukung != '')
	{
		?>
		<div class="mb-4" style="padding: 0 !important;">
			<object class="pdfContent" data="<?=base_url().'uploads/lampiran/survey/'.$header->file_pendukung?>#toolbar=0" type="application/pdf"/></object>
		</div>
		<?php
	}
	?> -->

	<div class="papper">
		<center>
			<h3><strong><?=$toolbar_title?></strong></h3>
		</center>
		<hr class="hr-dash">

		<?php
		if ($penugasan)
		{
			?>
			<div class="mb-3">
				<div class="form-group row mb-0">
					<label class="col-sm-12 mb-0"><h5><b>Data Penugasan</b></h5></label>
				</div>
				<div class="form-group row mb-0">
					<div class="col-sm-12 table-responsive">
						<table class="table table-sm mb-0">
							<tr>
								<td width="25%">Nomor Surat Tugas</td>
								<td width="1%">:</td>
								<td><?=$penugasan->nomor_st?></td>
							</tr>
							<tr>
								<td>Pelaksana</td>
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
			</div>
			<?php
		}
		?>

		<div class="mb-4">
			<div class="form-group row mb-3">
				<label class="col-sm-12 mb-0"><p class="fcred" style="font-weight:200;">*) Wajib Diisi</p></label>
			</div>
			<div class="form-group row mb-0">
				<label class="col-sm-12 mb-0"><h5><b>Data Responden</b></h5></label>
			</div>
			<div class="form-group row">
				<label class="col-sm-12 mb-2">Nama (Optional)</label>
				<div class="col-sm-9">
					<input type="text" name="nama" class="form-control form-control-sm" value="" placeholder="Nama">
				</div>
				<div class="col-sm-3">
					<button class="btn btn-sm btn-default btn-block" type="button" id="start-survey"><img id="loading-survey" src="<?=base_url()?>/loading.gif" style="margin-right: 5px; display: none;">Mulai</button>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-sm-12">Nodin Permohonan Permintaan Survey</label>
				<div class="col-sm-12">
					<?php
					if ($header->file_pendukung != '')
					{
						?>
						<img src="<?=base_url().'uploads/lampiran/survey/'.$header->file_pendukung?>" style="width:100%">
						<!-- <object class="pdfContent" data="<?=base_url().'uploads/lampiran/survey/'.$header->file_pendukung?>#toolbar=0" type="application/pdf"/></object> -->
						<?php
					}
					?>
				</div>
			</div>
		</div>

		<div class="mb-4 mt-4" id="content-survey" style="display: none;">
			<div class="form-group row mb-4">
				<label class="col-sm-12 mb-0"><h5><b>Pengisian Kuesioner</b></h5></label>
				<div class="col-sm-12">
					<p>
						Pilihlah jawaban berikut sesuai dengan kondisi yang sebenar-benarnya.
						<br>
						Catatan: semua jawaban yang diberikan akan dirahasiakan dan hanya akan digunakan untuk kepentingan survei.
					</p>
				</div>
			</div>
			<div class="form-group row mb-0">
				<label class="col-sm-12 px-2 py-1 fcwhite" style="background: #e91e63;">Tingkat Kepuasan dalam Aspek <?=ucwords(strtolower($header->aspek))?></label>
			</div>
			<?php
			if ($question)
			{
				$group_name = '';
				foreach ($question as $row_question)
				{
					$sugestion = $this->survey_model->get_survey_sugestion($survey_id, $row_question->id);
					?>
					<div class="form-group row pt-2">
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
							<div class="col-sm-12 fw200"><?=$row_question->deskripsi?> <?php if ($row_question->required == 1) { echo "(<b class='fcred'>*</b>)"; } else { echo "(Opsional)"; } ?></div>
							<?php
						}
						?>
						<div class="col-sm-12 mt-2">
							<input type="hidden" name="survey_question_id[]" value="<?=$row_question->id?>">
							<div class="form-group row mb-0">
								<?php
								if ($row_question->question_type == 3)
								{
									if ($sugestion)
									{
										foreach ($sugestion as $row_sugestion)
										{
											?>
											<div class="col-sm-12 jwb">
												<div class="custom-control custom-radio">
													<input type="hidden" name="answer[<?=$row_question->id?>]" value="0">
													<input class="custom-control-input" type="radio" value="<?=$row_sugestion->id?>" id="<?=$row_sugestion->id?>" name="survey_sugestion_id[<?=$row_question->id?>]" <?php if ($row_question->required == 1) { echo "required"; } ?>>
													<label for="<?=$row_sugestion->id?>" class="custom-control-label" style="font-weight: 400;"><?=$row_sugestion->label?></label>
												</div>
											</div>
											<?php
										}
									}
								}
								else if ($row_question->question_type == 2)
								{
									?>
									<div class="col-sm-12">
										<input type="hidden" name="survey_sugestion_id[<?=$row_question->id?>]" value="0">
										<textarea name="answer[<?=$row_question->id?>]" class="form-control form-control-sm" rows="5" placeholder="Jawaban" <?php if ($row_question->required == 1) { echo "required"; } ?>></textarea>
									</div>
									<?php
								}
								else
								{
									?>
									<div class="col-sm-12">
										<input type="hidden" name="survey_sugestion_id[<?=$row_question->id?>]" value="0">
										<input type="text" name="answer[<?=$row_question->id?>]" class="form-control form-control-sm" value="" placeholder="Jawaban" <?php if ($row_question->required == 1) { echo "required"; } ?>>
									</div>
									<?php
								}
								?>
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

			<div class="form-group row mb-0">
				<label class="col-sm-12 px-2 py-1 fcwhite" style="background: #e91e63;">Tingkat Kepentingan dalam Aspek <?=ucwords(strtolower($header->aspek))?></label>
			</div>
			<?php
			if ($question2)
			{
				$group_name = '';
				foreach ($question2 as $row_question2)
				{
					$sugestion2 = $this->survey_model->get_survey_sugestion($survey_id, $row_question2->id);
					?>
					<div class="form-group row">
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
							<label class="col-sm-12 px-2 py-1" style="background: aliceblue;"><?=$row_question2->judul?></label>
							<?php
						}
						?>
						<?php
						if (trim($row_question2->deskripsi) != '')
						{
							?>
							<div class="col-sm-12 fw200"><?=$row_question2->deskripsi?> <?php if ($row_question2->required == 1) { echo "(<b class='fcred'>*</b>)"; } else { echo "(Opsional)"; } ?></div>
							<?php
						}
						?>
						<div class="col-sm-12 mt-2">
							<input type="hidden" name="survey_question_id[]" value="<?=$row_question2->id?>">
							<div class="form-group row mb-0">
								<?php
								if ($row_question2->question_type == 3)
								{
									if ($sugestion2)
									{
										foreach ($sugestion2 as $row_sugestion2)
										{
											?>
											<div class="col-sm-12 jwb">
												<div class="custom-control custom-radio">
													<input type="hidden" name="answer[<?=$row_question2->id?>]" value="0">
													<input class="custom-control-input" type="radio" value="<?=$row_sugestion2->id?>" id="<?=$row_sugestion2->id?>" name="survey_sugestion_id[<?=$row_question2->id?>]" <?php if ($row_question2->required == 1) { echo "required"; } ?>>
													<label for="<?=$row_sugestion2->id?>" class="custom-control-label" style="font-weight: 400;"><?=$row_sugestion2->label?></label>
												</div>
											</div>
											<?php
										}
									}
								}
								else if ($row_question2->question_type == 2)
								{
									?>
									<div class="col-sm-12">
										<input type="hidden" name="survey_sugestion_id[<?=$row_question2->id?>]" value="0">
										<textarea name="answer[<?=$row_question2->id?>]" class="form-control form-control-sm" rows="5" placeholder="Jawaban" <?php if ($row_question2->required == 1) { echo "required"; } ?>></textarea>
									</div>
									<?php
								}
								else
								{
									?>
									<div class="col-sm-12">
										<input type="hidden" name="survey_sugestion_id[<?=$row_question2->id?>]" value="0">
										<input type="text" name="answer[<?=$row_question2->id?>]" class="form-control form-control-sm" value="" placeholder="Jawaban" <?php if ($row_question2->required == 1) { echo "required"; } ?>>
									</div>
									<?php
								}
								?>
							</div>
						</div>
					</div>
					<?php
					$group_name = $row_question2->group_name;
				}
			}
			?>
		</div>

		<div class="row fs14 mt-2" style="display: none;" id="submit-survey">
			<input type="hidden" name="internal_id" value="<?=$internal_id?>">
			<input type="hidden" name="survey_id" value="<?=$survey_id?>">
			<input type="hidden" name="start_time" id="start-time" value="<?=date('Y-m-d H:i:s', time())?>">
			<button onclick="return confirm('Apakah anda yakin data yang dimasukan sudah lengkap?');" type="submit" name="submit" value="submit" class="btn btn-success btn-block">Submit Survey</button>
		</div>
	</div>


</div>
<?php echo form_close() ?>
<script type="text/javascript">
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('#start-survey').on('click', function() {
			$('#loading-survey').show();
			setTimeout(function(){
				var today = new Date();
				var date = today.getFullYear()+'-'+('0' + (today.getMonth() + 1)).slice(-2)+'-'+('0' + today.getDate()).slice(-2);
				var time = today.getHours() + ":" + today.getMinutes() + ":" + today.getSeconds();
				var dateTime = date+' '+time;
				$('#start-time').val(dateTime);
				$('#loading-survey').hide();
				$('#content-survey').slideDown('slow');
				$('#start-survey').hide();
				$('#submit-survey').show();
				$('html, body').animate({
					scrollTop: $("#content-survey").offset().top
				}, 1000);
			}, 1000);
		});
	});
</script>
