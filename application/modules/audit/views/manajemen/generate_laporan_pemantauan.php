<style type="text/css">
	.lha {
		font-family: Arial !important;
		width: 29.7cm;
		min-height: 21cm;
		padding: 1cm !important;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}
	.lha2 {
		font-family: Arial !important;
		width: 21cm;
		height: 29.7cm;
		padding: 1cm !important;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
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
		vertical-align: top;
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
		padding: 3px;
		display: table-cell;
		vertical-align: inherit;
	}
	.tvalign {
		vertical-align: middle !important;
		text-align: center;
	}
	th {
		display: table-cell;
		vertical-align: inherit;
		font-weight: bold;
		text-align: -internal-center;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 12px;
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
	canvas {
		border: 2px dashed red;
	}

	.alert-primary {
		-webkit-animation: primary 1000ms infinite;
		-moz-animation: primary 1000ms infinite;
		-o-animation: primary 1000ms infinite;
		animation: primary 1000ms infinite;
	}

	@-webkit-keyframes primary {
		0% { background-color: #0069d9; -webkit-box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; -webkit-box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; -webkit-box-shadow: 0 0 3px #0069d9; }
	}

	@-moz-keyframes primary {
		0% { background-color: #0069d9; -moz-box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; -moz-box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; -moz-box-shadow: 0 0 3px #0069d9; }
	}

	@-o-keyframes primary {
		0% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
	}

	@keyframes primary {
		0% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
		50% { background-color: #0056b2; box-shadow: 0 0 20px #0056b2; }
		100% { background-color: #0069d9; box-shadow: 0 0 3px #0069d9; }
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
<div class="col-lg-12" style="text-align: -webkit-center;padding: 20px;background: #454543;overflow: auto;">
	<div class="lha2" style="font-size:9pt;padding: 0.5cm !important;">
		<div style="padding: 10px;">
			<div class="row">
				<div class="col-sm-12">
				</div>
			</div>
		</div>
	</div>
	<?php
	foreach ($result as $row_ba) 
	{
		$this->db->select("*", false);
		$this->db->from("z_manajemen_auditor");
		$this->db->where("users_id", $this->auth->user_id());
		$this->db->where("deleted", 0);
		$users = $this->db->get()->row();
		$data['users'] = $users;

		$header         = $this->audit_internal_tlhp_model->get_ba_detail($row_ba->id);
		$data['header'] = $header;

		$detail_ba         = $this->audit_internal_tlhp_model->get_tindaklanjut_ba_list($row_ba->id, 'ALL', true);
		$data['detail_ba'] = $detail_ba;

		$detail_ttd         = $this->audit_internal_tlhp_model->get_ba_ttd_list($row_ba->id, 'ALL', 'TTD');
		$data['detail_ttd'] = $detail_ttd;
		$data['jumlah_ttd'] = COUNT($detail_ttd);

		$detail_paraf         = $this->audit_internal_tlhp_model->get_ba_ttd_list($row_ba->id, 'ALL', 'PARAF');
		$data['detail_paraf'] = $detail_paraf;
		$data['jumlah_paraf'] = COUNT($detail_paraf);

		$data['internal_tlhp_ba_id'] = $row_ba->id;
		$data['internal_tlhp_ba_ttd_id'] = $internal_tlhp_ba_ttd_id;
		?>
		<div class="lha" style="font-size:9pt;padding: 0.5cm !important;">
			<div style="padding: 10px;">
				<div class="row">
					<div class="col-sm-12">
						<table align="center" width="100%">
							<tr>
								<td colspan="7" align="left"><strong class="fs14">KEMENTERIAN KOMUNIKASI DAN INFORMATIKA <br>INSPEKTORAT JENDERAL</strong></td>
							</tr>
						</table>
						<table align="center" width="100%">
							<tr>
								<td colspan="7" align="center"><strong>BERITA ACARA HASIL PEMANTAUAN TINDAK LANJUT <br>ATAS HASIL PEMERIKSAAN APIP <br>NOMOR <?=$row_ba->kode?></strong></td>
							</tr>
						</table>
						<br>
						<!-- Looping -->
						<?php
						$no_lhp = 1;
						foreach ($data['detail_ba'] as $row)
						{
							$list_tl = $this->audit_internal_tlhp_model->get_tindaklanjut_ba_list($data['internal_tlhp_ba_id'], $row->internal_tlhp_id, false);
							?>
							<table align="center" width="100%">
								<tr>
									<td valign="top" style="float: left;padding:0px;">
										<table style="margin:0 auto;font-family: arial; font-size: x-small;" border="1" cellspacing="0" cellpadding="0">
											<tr>
												<td><b>Obyek Yang Diperiksa</b></td>
												<td><?=$row->satker_nama?></td>
											</tr>
											<tr>
												<td><b>Nomor LHP</b></td>
												<td><?=$row->nomor_lhp?></td>
											</tr>
											<tr>
												<td><b>Tahun Anggaran</b></td>
												<td><?=$row->tahun_anggaran?></td>
											</tr>
										</table>
									</td>
									<td colspan="5">
										&nbsp;
									</td>
									<td valign="top" style="float: right;padding:0px;">
										<?php
										if ($no_lhp == 1)
										{
											?>
											<table style="margin:0 auto;font-family: arial; font-size: x-small;" border="0" cellspacing="0" cellpadding="0">
												<tr>
													<td style="padding: 0px;" colspan="3"><b>Tanggal Berita Acara : <?=tanggal2($data['header']->tanggal)?></b></td>
												</tr>
												<tr>
													<td style="padding: 0px;" colspan="3"><b>Kode status TL</b></td>
												</tr>
												<tr>
													<td style="padding: 0px;" align="center"><b>S</b></td>
													<td style="padding: 0px;" width="10%" align="center">:</td>
													<td style="padding: 0px;">Sesuai</td>
												</tr>
												<tr>
													<td style="padding: 0px;" align="center"><b>BS</b></td>
													<td style="padding: 0px;" width="10%" align="center">:</td>
													<td style="padding: 0px;">Belum sesuai dan masih dalam proses</td>
												</tr>
												<tr>
													<td style="padding: 0px;" align="center"><b>BT</b></td>
													<td style="padding: 0px;" width="10%" align="center">:</td>
													<td style="padding: 0px;">Belum ditindaklanjuti</td>
												</tr>
												<tr>
													<td style="padding: 0px;" align="center"><b>TPTD</b></td>
													<td style="padding: 0px;" width="10%" align="center">:</td>
													<td style="padding: 0px;">Tidak dapat tindak lanjut dengan alasan yang sah</td>
												</tr>
											</table>
											<?php
										}
										?>
									</td>
								</tr>
							</table>
							<br>
							<table style="width: 100%;font-family: arial; font-size: x-small;" border="1" cellspacing="0" cellpadding="0">
								<thead>
									<tr>
										<td class="tvalign" align="center" width="1%" rowspan="2">NO URUT</td>
										<td class="tvalign" align="center">TEMUAN</td>
										<td class="tvalign" align="center" colspan="2">REKOMENDASI</td>
										<td class="tvalign" align="center" colspan="6">TINDAK LANJUT</td>
									</tr>
									<tr>
										<td class="tvalign" align="center" width="20%">URAIAN RINGKASAN</td>
										<td class="tvalign" align="center" width="20%">URAIAN RINGKASAN</td>
										<td class="tvalign" align="center" width="8%">NILAI</td>
										<td class="tvalign" align="center" width="20%">URAIAN</td>
										<td class="tvalign" align="center" width="8%">SESUAI</td>
										<td class="tvalign" align="center" width="8%">BELUM SESUAI / DALAM PROSES</td>
										<td class="tvalign" align="center" width="8%">BELUM DITINDAKLANJUTI</td>
										<td class="tvalign" align="center" width="8%">TIDAK DAPAT TL</td>
										<td class="tvalign" align="center" width="8%">STATUS TL</td>
									</tr>
									<tr>
										<td align="center">1</td>
										<td align="center">2</td>
										<td align="center">3</td>
										<td align="center">4</td>
										<td align="center">5</td>
										<td align="center">6</td>
										<td align="center">7</td>
										<td align="center">8</td>
										<td align="center">9</td>
										<td align="center">10</td>
									</tr>
								</thead>
								<tbody>
									<?php
									$no_tl = 1;
									foreach ($list_tl as $row_tl)
									{
										if($row_tl->status_tl == 1){
											$status = "S";
										}else if($row_tl->status_tl == 2){
											$status = "BS";
										}else if($row_tl->status_tl == 3){
											$status = "BT";
										}else if($row_tl->status_tl == 4){
											$status = "TPTD";
										}else{
											$status = "BT";
										}
										?>
										<tr>
											<td align="center"><?=$no_tl++?></td>
											<td><?=$row_tl->judul_temuan?></td>
											<td><?=$row_tl->rekomendasi_deskripsi?></td>
											<td align="right"><?=rupiah($row_tl->nilai_rekomendasi)?></td>
											<td>
												<?php
												if (trim($row_tl->deskripsi) != '')
												{
													echo "<b>Tindaklanjut :</b>";
													echo "<br>";
													echo tanggal($row_tl->tanggal);
													echo "<br>";
													echo $row_tl->deskripsi;
													if (trim($row_tl->rencana_aksi) != '')
													{
														echo "<br>";
														echo "<b>Rencana Aksi :</b>";
														echo "<br>";
														echo $row_tl->rencana_aksi;
													}
												}
												else
												{
													if (trim($row_tl->rencana_aksi) != '')
													{
														echo "<br>";
														echo "<b>Rencana Aksi :</b>";
														echo "<br>";
														echo $row_tl->rencana_aksi;
													}
													else
													{
														echo "-";
													}
												}
												?>
											</td>
											<td align="right"><?=rupiah($row_tl->sesuai)?></td>
											<td align="right"><?=rupiah($row_tl->belum_sesuai)?></td>
											<td align="right"><?=rupiah($row_tl->belum_tl)?></td>
											<td align="right"><?=rupiah($row_tl->tidak_dapat_tl)?></td>
											<td align="center"><?=$status?></td>
										</tr>
										<?php
									}
									?>
								</tbody>
							</table>
							<br>
							<?php
							$no_lhp++;
						}
						?>
						<!-- End Looping -->

						<!-- TTD -->
						<?php
						if ($data['detail_ttd'])
						{
							if ($data['jumlah_ttd'] == 2)
							{
								$column = 'col-sm-6';
							}
							else if ($data['jumlah_ttd'] == 3)
							{
								$column = 'col-sm-4';
							}
							else if ($data['jumlah_ttd'] >= 4)
							{
								$column = 'col-sm-3';
							}
							else
							{
								$column = 'col-sm-12';
							}
							?>
							<div class="row">
								<?php
								foreach ($data['detail_ttd'] as $row_ttd)
								{
									if ($row_ttd->ttd == 1)
									{
										if ($row_ttd->pegawai_kategori == 'INTERNAL')
										{
											$signature_ba = $row_ttd->signature;
										}
										else
										{
											$signature_ba = $row_ttd->ttd_img;
										}
									}
									else
									{
										$signature_ba = null;
									}
									?>
									<div class="<?=$column?>">
										<center>
											<b><?=$row_ttd->pegawai_jabatan?></b>
											<?php
											if ($signature_ba != null)
											{
												?>
												<br>
												<img src="<?=$signature_ba?>" style="width: 35%;">
												<br>
												<?php
											}
											else
											{
												if ($row_ttd->pegawai_kategori == 'EKSTERNAL')
												{
													?>
													<br>
													<?php
													if ($this->auth->role_id() != null)
													{
														?>
														<br>
														<br>
														<br>
														<?php
													}
													else
													{
														if ($data['internal_tlhp_ba_ttd_id'] == $row_ttd->id)
														{
															?>
															<br>
															<br>
															<br>
															<?php
														}
														else
														{
															echo "<br>";
														}
													}
													?>
													<br>
													<?php
												}
												else
												{
													if ($row_ttd->pegawai_id == $data['users']->id)
													{
														?>
														<br>
														<br>
														<br>
														<?php
													}
													else
													{
														?>
														<br>
														<br>
														<br>
														<?php
													}
												}
											}
											?>
											<b><?=$row_ttd->pegawai_nama?></b>
										</center>
									</div>
									<?php
								}
								?>
							</div>
							<?php
						}
						?>

						<!-- PARAF -->
						<?php
						if ($data['detail_paraf'])
						{
							echo "<br>";
							echo "<br>";
							?>
							<div class="row">
								<div class="col-sm-12">
									<div class="row">
										<div class="col-sm-4">
											<table class="table table-sm table-bordered" style="width:100%;">
												<thead>
													<tr>
														<td align="center" width="55%">Nama Jabatan</td>
														<td align="center">Paraf</td>
													</tr>
												</thead>
												<tbody>
													<?php
													foreach ($data['detail_paraf'] as $row_paraf)
													{
														?>
														<tr>
															<td align="center">
																<?=$row_paraf->pegawai_jabatan?>
																<br>
																(<?=$row_paraf->pegawai_nama?>)
															</td>
															<td align="center">
																<?php
																if ($row_paraf->ttd_img != null)
																{
																	?>
																	<img src="<?=$row_paraf->ttd_img?>" style="width: 50%;">
																	<?php
																}
																else
																{
																	if ($row_paraf->pegawai_kategori == 'EKSTERNAL')
																	{
																		?>
																		<?php
																		if ($this->auth->role_id() != null)
																		{
																			?>
																			<br>
																			<br>
																			<br>
																			<?php
																		}
																		else
																		{
																			if ($data['internal_tlhp_ba_ttd_id'] == $row_paraf->id)
																			{
																				?>
																				<br>
																				<br>
																				<br>
																				<?php
																			}
																			else
																			{
																				echo "<br>";
																			}
																		}
																		?>
																		<?php
																	}
																	else
																	{
																		if ($row_paraf->pegawai_id == $data['users']->id)
																		{
																			?>
																			<br>
																			<br>
																			<br>
																			<?php
																		}
																		else
																		{
																			?>
																			<br>
																			<br>
																			<?php
																		}
																	}
																}
																?>
															</td>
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

	<?php
	if ($result_laporan->ttd == 0)
	{
		if ($this->auth->user_id() == $result_laporan->users_id || $this->auth->user_id() == 582) 
		{
			if ($result_laporan->signature != null)
			{
				?>
				<div class="lha2 fs14" style="height: auto;">
					<form id="form-signature">
						<input type="hidden" name="ttd_img" value="<?=$result_laporan->signature?>" id="ttd_img">
						<input type="hidden" class="form-control" id="laporan_id" name="laporan_id" value="<?=$result_laporan->id?>">
						<div class="row">
							<label class="col-sm-12 col-form-label" style="text-align-last: center;">Tanda Tangan</label>
							<div class="col-sm-12" style="text-align-last: center;">
								<div class="signature-pad--body" style="text-align-last: center;">
									<img src="<?=$result_laporan->signature?>" style="padding: 10px;margin-bottom: 10px;width: 40%;border: 2px dashed red;">
								</div>
							</div>
							<div class="col-sm-12">
								<div class="mb-2 fs16 p-2" style="display: flex;border: 1px dashed #ccc;border-radius: 5px;">
									<input type="checkbox" name="setuju" value="1" class="form-control mr-2" id="terms" required style="width: 15px;cursor: pointer;margin-top: -7px;"> Saya telah menyetujui dan bertanggungjawab atas tanda tangan diatas.
								</div>
							</div>
							<div class="col-xs-12 col-md-12 col-lg-12 pr-2">
								<button type="button" id="save" class="btn btn-success save" id="save" name="save" value="save" style="width: 100%;">Bubuhi Tanda Tangan</button>
							</div>
						</div>
					</form>
				</div>
				<?php
			}
		} 
		else
		{
			?>
			<div class="lha2 fs14" style="height: auto;">
				<form>
					<input type="hidden" name="ttd_img" value="<?=$result_laporan->signature?>" id="ttd_img">
					<input type="hidden" class="form-control" id="laporan_id" name="laporan_id" value="<?=$result_laporan->id?>">
					<div class="row" style="justify-content: center;">
						<label class="col-sm-12 col-form-label fs14 py-0" style="text-align-last: center;">Jakarta, ................. <?=date('Y')?></label>
						<label class="col-sm-12 col-form-label fs14 py-0" style="text-align-last: center;"><?=$result_laporan->users_jabatan_ttd?></label>
						<div class="col-sm-6" style="text-align-last: center;">
							<div class="signature-pad--body" style="text-align-last: center;">
								<h4 class="fw200 text-center py-4 mx-4 mt-1 fs16" style="color: #ccc;border: 1px dashed #ccc;"><i>&nbsp;</i></h4>
								<h4 class="text-center fs14 fw600"><?=$result_laporan->users_nama_ttd?></h4>
							</div>
						</div>
					</div>
				</form>
			</div>
			<?php
		}
	}
	else
	{
		?>
		<div class="lha2 fs14" style="height: auto;">
			<form>
				<div class="row" style="justify-content: center;">
					<label class="col-sm-12 col-form-label fs14 py-0" style="text-align-last: center;">Jakarta, <?=tanggal2($result_laporan->ttd_on)?></label>
					<label class="col-sm-12 col-form-label fs14 py-0" style="text-align-last: center;"><?=$result_laporan->users_jabatan_ttd?></label>
					<div class="col-sm-6" style="text-align-last: center;">
						<div class="signature-pad--body" style="text-align-last: center;">
							<img src="<?=$result_laporan->signature?>" style="padding: 10px;width: 40%;">
							<h4 class="text-center fs14 fw600"><?=$result_laporan->users_nama_ttd?></h4>
						</div>
					</div>
				</div>
			</form>
		</div>
		<?php
	}
	?>
</div>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		<?php
		if ($result_laporan->ttd == 0)
		{
			?>
			var terms = document.getElementById("terms");
			var save  = document.getElementById("save");

			save.addEventListener("click", function (event) {
				var confirmAction = confirm("Apakah anda yakin data sudah benar?");
				if (confirmAction)
				{
					if (terms.checked)
					{
						var form = $('#form-signature')[0];
						var data = new FormData(form);
						$.ajax({
							type: "POST",
							dataType: 'json',
							enctype: 'multipart/form-data',
							url: "<?php echo site_url('/audit/manajemen/generate_laporan_pemantauan_signature') ?>",
							data: data,
							processData: false,
							contentType: false,
							cache: false,
							success: function (dt) {
								Toast.fire({
									icon: dt.status,
									title: dt.msg
								});
								if (dt.status == 'success')
								{
									setTimeout(function(){
										window.location.reload();
									}, 300);
								}
							}
						});
					}
					else
					{
						alert("Silahkan centang terlebih dahulu pada kolom syarat dan ketentuan");
					}
				}
			});
			<?php
		}
		?>
	});
</script>
