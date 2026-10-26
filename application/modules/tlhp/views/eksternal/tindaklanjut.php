<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css" />
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}

	.dt-buttons.btn-group {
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

	.dataTables_length {
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}

	.dropdown-menu>.active>a,
	.dropdown-menu>.active>a:focus,
	.dropdown-menu>.active>a:hover {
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

	dl,
	ol,
	ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}

	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}

	.timeline {
		width: 100%;
		max-width: 800px;
		background: #fff;
		padding: 0px;
		margin: 0px;
		position: relative;
	}

	.timeline:before {
		content: "";
		position: absolute;
		top: 0px;
		left: calc(33% + 15px);
		bottom: 0px;
		width: 4px;
		background: #ddd;
	}

	.timeline:after {
		content: "";
		display: table;
		clear: both;
	}

	.entry {
		clear: both;
		text-align: left;
		position: relative;
	}

	.entry .title {
		margin-bottom: 0.5em;
		float: left;
		width: 33%;
		padding-right: 0px;
		text-align: right;
		position: relative;
	}

	.entry .title:before {
		content: "";
		position: absolute;
		width: 8px;
		height: 8px;
		border: 4px solid salmon;
		background-color: #fff;
		border-radius: 100%;
		top: 15%;
		right: -24px;
		z-index: 99;
	}

	.entry .title h3 {
		margin: 0;
		font-size: 100%;
	}

	.entry .title p {
		margin: 0;
		font-size: 100%;
	}

	.entry .body {
		margin: 0 0 2em;
		float: right;
		width: 66%;
		padding-left: 30px;
	}

	.entry .body p {
		line-height: 1.4em;
	}

	.entry .body p:first-child {
		margin-top: 0;
		font-weight: 400;
	}

	.entry .body ul {
		color: #aaa;
		padding-left: 0;
		list-style-type: none;
	}

	.entry .body ul li:before {
		content: "–";
		margin-right: 0.5em;
	}

	.table tr {
		cursor: pointer;
	}

	.hiddenRow {
		padding: 0 0px !important;
		background-color: #eeeeee;
		font-size: 13px;
		border: none !important;
	}

	#contextMenu {
		margin-top: -60px;
		margin-left: 5px;
		position: absolute;
		display: none;
	}

	.wrap {
		width: 90%;
		display: block;
		margin: 0 auto;
	}

	table {
		border: 1px solid rgba(221, 221, 221, 1);
	}

	tr {
		position: relative;
	}

	.tr-search:hover {
		background: #c9e8f7;
		position: relative;
	}

	#dtParent {
		border: 0.1px solid #838383;
	}

	#dtParent td, #dtParent th {
		border: 0.1px solid #838383;
	}

	.cpointer {
		cursor: pointer;
	}

	.bg-aliceblue {
		background: aliceblue;
	}

	.fc-primary {
		color: #00679e;
	}

	.bg-primary2 {
		background: #00679e;
	}
	.fs26 {
		font-size: 26px;
	}
</style>
<?php
function custom_echo($x, $length)
{
	if (strlen($x) <= $length) {
		echo $x;
	} else {
		$y = substr($x, 0, $length) . '...';
		echo $y;
	}
}

if ($detail->status_rekomendasi_satker == 0 || $detail->status_rekomendasi_satker == 1) {
	$status = 'Belum Di Tindakanjuti';
	$background = 'gray';
	$color = 'white';
} else if ($detail->status_rekomendasi_satker == 2) {
	$status = 'Belum Sesuai';
	$background = 'orange';
	$color = 'black';
} else if ($detail->status_rekomendasi_satker == 3) {
	$status = 'Tidak Dapat Di Tindaklanjuti';
	$background = 'red';
	$color = 'white';
} else if ($detail->status_rekomendasi_satker == 4) {
	$status = 'Sesuai';
	$background = 'green';
	$color = 'white';
} else {
	$status = 'Belum Di Tindakanjuti';
	$background = 'gray';
	$color = 'white';
}

if ($detail->status_rekomendasi_satker_bpk == 0 || $detail->status_rekomendasi_satker_bpk == 1) {
	$status_bpk = 'Belum Di Tindakanjuti';
	$background_bpk = 'gray';
	$color_bpk = 'white';
} else if ($detail->status_rekomendasi_satker_bpk == 2) {
	$status_bpk = 'Belum Sesuai';
	$background_bpk = 'orange';
	$color_bpk = 'black';
} else if ($detail->status_rekomendasi_satker_bpk == 3) {
	$status_bpk = 'Tidak Dapat Di Tindaklanjuti';
	$background_bpk = 'red';
	$color_bpk = 'white';
} else if ($detail->status_rekomendasi_satker_bpk == 4) {
	$status_bpk = 'Sesuai';
	$background_bpk = 'green';
	$color_bpk = 'white';
} else {
	$status_bpk = 'Belum Di Tindakanjuti';
	$background_bpk = 'gray';
	$color_bpk = 'white';
}
?>

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card card-widget">
					<div class="card-body fs14 ffRoboto">
						<div class="row">
							<div class="col-lg-8 col-sm-8">
								<table align="center" class="table table-bordered table-sm">
									<tr style="background: #dee2e6;">
										<td colspan="6" align="center">
											<strong>Rincian LHP</strong>
											<br>
											<span><b><?= $detail->nomor_lhp ?></b> (<?= $detail->judul_lhp ?>)</span>
										</td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top" width="15%">Eselon I</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?= $detail->eselon ?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top">Satuan Kerja</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top"><?= $detail->satker ?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top">Temuan</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<?= $detail->nomor_temuan_detail ?> <?= $detail->judul_temuan ?>
											<br>
											<br>
											<b>Nilai Temuan</b>
											<br>
											<b><i>IDR</i> <?= rupiah2($detail->nilai_temuan) ?></b>
										</td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top">Rekomendasi BPK</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<?= $detail->judul_rekomendasi ?>
											<br>
											<br>
											<b>Nilai Rekomendasi</b>
											<br>
											<b><i>IDR</i> <?= rupiah2($detail->nilai_rekomendasi) ?></b>
										</td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top">Rekomendasi Satker</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<?= $detail->judul_rekomendasi_satker ?>
											<br>
											<br>
											<b>Nilai Rekomendasi</b>
											<br>
											<b><i>IDR</i> <?= rupiah2($detail->nilai_rekomendasi_satker) ?></b>
										</td>
									</tr>
									<tr style="font-size: 14px;">
										<td valign="top">Status</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<?php
											if ($detail->status_rekomendasi_satker == 0) {
												$class = 'badge badge-secondary';
												$status = 'Belum Ditindaklanjuti';
											} else if ($detail->status_rekomendasi_satker == 1) {
												$class = 'badge badge-warning';
												$status = 'On Progress';
											} else if ($detail->status_rekomendasi_satker == 2) {
												$class = 'badge badge-warning';
												$status = 'Belum Sesuai';
											} else if ($detail->status_rekomendasi_satker == 3) {
												$class = 'badge badge-danger';
												$status = 'Tidak Dapat Ditindaklanjuti';
											} else if ($detail->status_rekomendasi_satker == 4) {
												$class = 'badge badge-success';
												$status = 'Sesuai';
											} else {
												$class = 'badge badge-secondary';
												$status = '-';
											}
											?>
											<span class="<?= $class ?> px-3 py-2 rounded-pill fs14"><?= $status ?></span>
										</td>
									</tr>
								</table>
							</div>

							<div class="col-4">
								<div class="row">
									<div class="col-lg-12 col-md-6 col-sm-12">
										<table align="center" class="table table-bordered table-sm" style="font-size: 14px;">
											<tr style="background: #dee2e6;font-weight: 800;">
												<td colspan="5" align="center">Penetapan Status Tindak Lanjut Inspektorat Jenderal</td>
											</tr>
											<tr>
												<td>Penetapan Status</td>
												<td width="1%">:</td>
												<td><span class="badge fs12" style="background: <?= $background ?>;color: <?= $color ?>;"><?= $status ?></span></td>
											</tr>
											<tr>
												<td>Nilai Sesuai</td>
												<td width="1%">:</td>
												<td><?= rupiah2($recent_penetapan->sesuai_itjen) ?></td>
											</tr>
											<tr>
												<td>Nilai Belum Sesuai</td>
												<td width="1%">:</td>
												<td><b class="fcred"><?= rupiah2($recent_penetapan->belum_sesuai_itjen) ?></b></td>
											</tr>
											<tr>
												<td>Nilai Belum TL</td>
												<td width="1%">:</td>
												<td><?= rupiah2($recent_penetapan->belum_tl_itjen) ?></td>
											</tr>
											<tr>
												<td>Nilai Tidak Dapat TL</td>
												<td width="1%">:</td>
												<td><?= rupiah2($recent_penetapan->tidak_dapat_tl_itjen) ?></td>
											</tr>
											<tr>
												<td colspan="3" style="padding: 0;">
													<button type="button" id="show-itjen" class="btn btn-sm btn-default" style="width: 100%">Tampilkan Rincian</button>
													<button type="button" id="hide-itjen" class="btn btn-sm btn-default" style="width: 100%;display: none;">Sembunyikan Rincian</button>
													<br>
													<div style="display: none;" id="space-itjen">
														<?php
														$j_pengurangan_itjen = $recent_penetapan->sesuai_itjen + $recent_penetapan->tidak_dapat_tl_itjen;
														?>
														<table align="center" class="table table-bordered table-sm">
															<!-- <tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
																<td colspan="4" align="center">Saldo Tindak Lanjut ITJEN</td>
															</tr>
															<tr style="font-size: 14px;font-weight: 800;">
																<td colspan="4" align="center"><b style="color: red;font-size: xx-large;">Rp. <?= rupiah2($detail->nilai_rekomendasi_satker - $j_pengurangan_itjen) ?></b></td>
															</tr> -->
															<?php
															$total_nilai_tl = 0;
															$no_tl_summary = 1;
															foreach ($summary as $row_summary) {
																$total_nilai_tl += $row_summary->sesuai_itjen + $row_summary->tidak_dapat_tl_itjen;
																if ($row_summary->status_itjen == 4) {
																	$status_summary = 'Sesuai';
																} else if ($row_summary->status_itjen == 2) {
																	$status_summary = 'Belum Sesuai';
																} else if ($row_summary->status_itjen == 0) {
																	$status_summary = 'Belum Di Tindakanjuti';
																} else if ($row_summary->status_itjen == 3) {
																	$status_summary = 'Tidak Dapat Di Tindaklanjuti';
																}

																$jumlah_nilai_sesuai = $row_summary->sesuai_itjen * 1;
																$jumlah_nilai_tidak_dapat_tl = $row_summary->tidak_dapat_tl_itjen * 1;
																$jumlah_nilai_summary = $jumlah_nilai_sesuai + $jumlah_nilai_tidak_dapat_tl;

																if ($row_summary->status > 7)
																{
																	if ($jumlah_nilai_summary > 0)
																	{
																		if ($jumlah_nilai_sesuai > 0)
																		{
																			$status_summary = 'Sesuai senilai Rp. ';
																		}
																		else if ($jumlah_nilai_tidak_dapat_tl > 0)
																		{
																			$status_summary = 'Tidak Dapat Ditindaklanjuti senilai Rp. ';
																		}
																		else
																		{
																			$status_summary = $status_summary.' senilai Rp. ';
																		}
																	}
																	else
																	{
																		$status_summary = $status_summary.' senilai Rp. ';
																	}
																}
																else
																{
																	$status_summary = 'Belum ada penetapan status Rp. ';
																}
																?>
																<tr style="font-size: 14px;">
																	<td valign="top" width="1%" align="center"><?= $no_tl_summary++ ?>.</td>
																	<td valign="top"><?= tanggal($row_summary->tanggal) ?></td>
																	<td align="right" valign="top" style="color: green;font-style: italic;font-weight: 700;"><b class="fw200" style="color: grey;font-style: normal;"><?= $status_summary ?></b> <?= rupiah2($row_summary->sesuai_itjen + $row_summary->tidak_dapat_tl_itjen) ?></td>
																</tr>
																<?php
															}
															?>
															<tr style="font-size: 14px;font-weight: 800;">
																<td valign="top" colspan="2" align="center">Total Nilai TL</td>
																<td align="right" valign="top">Rp. <?= rupiah2($total_nilai_tl) ?></td>
															</tr>
														</table>
													</div>
												</td>
											</tr>
										</table>
									</div>

									<div class="col-lg-12 col-md-6 col-sm-12">
										<table align="center" class="table table-bordered table-sm" style="font-size: 14px;">
											<tr style="background: #dee2e6;font-weight: 800;">
												<td colspan="5" align="center">Penetapan Status Tindak Lanjut BPK</td>
											</tr>
											<tr>
												<td>Penetapan Status</td>
												<td width="1%">:</td>
												<td><span class="badge fs12" style="background: <?= $background_bpk ?>;color: <?= $color_bpk ?>;"><?= $status_bpk ?></span></td>
											</tr>
											<tr>
												<td>Nilai Sesuai</td>
												<td width="1%">:</td>
												<td><?= rupiah2($recent_penetapan->sesuai_bpk) ?></td>
											</tr>
											<tr>
												<td>Nilai Belum Sesuai</td>
												<td width="1%">:</td>
												<td><b class="fcred"><?= rupiah2($recent_penetapan->belum_sesuai_bpk) ?></b></td>
											</tr>
											<tr>
												<td>Nilai Belum TL</td>
												<td width="1%">:</td>
												<td><?= rupiah2($recent_penetapan->belum_tl_bpk) ?></td>
											</tr>
											<tr>
												<td>Nilai Tidak Dapat TL</td>
												<td width="1%">:</td>
												<td><?= rupiah2($recent_penetapan->tidak_dapat_tl_bpk) ?></td>
											</tr>
											<tr>
												<td colspan="3" style="padding: 0;">
													<button type="button" id="show-bpk" class="btn btn-sm btn-default" style="width: 100%">Tampilkan Rincian</button>
													<button type="button" id="hide-bpk" class="btn btn-sm btn-default" style="width: 100%;display: none;">Sembunyikan Rincian</button>
													<br>
													<div style="display: none;" id="space-bpk">
														<?php
														$j_pengurangan_bpk = $recent_penetapan->sesuai_bpk + $recent_penetapan->tidak_dapat_tl_bpk;
														?>
														<table align="center" class="table table-bordered table-sm">
															<!-- <tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
																<td colspan="4" align="center">Saldo Tindak Lanjut BPK</td>
															</tr>
															<tr style="font-size: 14px;font-weight: 800;">
																<td colspan="4" align="center"><b style="color: red;font-size: xx-large;">Rp. <?= rupiah2($detail->nilai_rekomendasi_satker - $j_pengurangan_bpk) ?></b></td>
															</tr> -->
															<?php
															$total_nilai_tl = 0;
															$no_tl_summary = 1;
															foreach ($summary as $row_summary) {
																$total_nilai_tl += $row_summary->sesuai_bpk + $row_summary->tidak_dapat_tl_bpk;
																if ($row_summary->status_bpk == 4) {
																	$status_summary = 'Sesuai';
																} else if ($row_summary->status_bpk == 2) {
																	$status_summary = 'Belum Sesuai';
																} else if ($row_summary->status_bpk == 0) {
																	$status_summary = 'Belum Di Tindakanjuti';
																} else if ($row_summary->status_bpk == 3) {
																	$status_summary = 'Tidak Dapat Di Tindaklanjuti';
																}

																$jumlah_nilai_sesuai = $row_summary->sesuai_bpk * 1;
																$jumlah_nilai_tidak_dapat_tl = $row_summary->tidak_dapat_tl_bpk * 1;
																$jumlah_nilai_summary = $jumlah_nilai_sesuai + $jumlah_nilai_tidak_dapat_tl;

																if ($row_summary->status > 7)
																{
																	if ($jumlah_nilai_summary > 0)
																	{
																		if ($jumlah_nilai_sesuai > 0)
																		{
																			$status_summary = 'Sesuai senilai Rp. ';
																		}
																		else if ($jumlah_nilai_tidak_dapat_tl > 0)
																		{
																			$status_summary = 'Tidak Dapat Ditindaklanjuti senilai Rp. ';
																		}
																		else
																		{
																			$status_summary = $status_summary.' senilai Rp. ';
																		}
																	}
																	else
																	{
																		$status_summary = $status_summary.' senilai Rp. ';
																	}
																}
																else
																{
																	$status_summary = 'Belum ada penetapan status Rp. ';
																}
																?>
																<tr style="font-size: 14px;">
																	<td valign="top" width="1%" align="center"><?= $no_tl_summary++ ?>.</td>
																	<td valign="top"><?= tanggal($row_summary->tanggal) ?></td>
																	<td align="right" valign="top" style="color: green;font-style: italic;font-weight: 700;"><b class="fw200" style="color: grey;font-style: normal;"><?= $status_summary ?></b> <?= rupiah2($row_summary->sesuai_bpk + $row_summary->tidak_dapat_tl_bpk) ?></td>
																</tr>
																<?php
															}
															?>
															<tr style="font-size: 14px;font-weight: 800;">
																<td valign="top" colspan="2" align="center">Total Nilai TL</td>
																<td align="right" valign="top">Rp. <?= rupiah2($total_nilai_tl) ?></td>
															</tr>
														</table>
													</div>
												</td>
											</tr>
										</table>
									</div>

									<div class="col-lg-12 col-md-6 col-sm-12">
										<table align="center" class="table table-bordered table-sm" style="font-size: 14px;">
											<tr style="background: #dee2e6;font-weight: 800;">
												<td colspan="2" align="center">Persentase Progress Penyelesaian Tindak Lanjut</td>
											</tr>
											<tr>
												<td align="center">Menurut Satker</td>
												<td align="center">Menurut ITJEN</td>
											</tr>
											<tr>
												<td align="center" class="fs26 fw800" style="font-family: sans-serif;"><?=($detail->progress_satker * 1)?>%</td>
												<td align="center" class="fs26 fw800" style="font-family: sans-serif;"><?=($detail->progress_itjen * 1)?>%</td>
											</tr>
										</table>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>

			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h2 class="card-title"><b style="color: #00679e;"><i class="fa fa-quote-right mr-2"></i> Detail Usulan Rencana Aksi</b></h2>
						<?php
						if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 34 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
							// code...
						} else {
							?>
							<div class="card-tools">
								<button type="button" class="btn btn-sm btn-info action-add-renaksi mr-2" title="Tambah Rencana Aksi" style="background: #00679e;"><i class="fa fa-plus-circle"></i> Tambah Rencana Aksi</button>
							</div>
							<?php
						}
						?>
					</div>
					<div class="card-body ffRoboto">
						<?php
						if ($rencana_aksi) 
						{
							?>
							<table class="table table-bordered table-sm fs14">
								<thead>
									<tr class="bg-primary2 text-white fw600">
										<td align="center" width="1%">No.</td>
										<td align="center" width="50%">Uraian Rencana Aksi</td>
										<td align="center">Batas Waktu</td>
										<td align="center">Nama & Jabatan PIC</td>
										<td align="center">Jumlah Realisasi TL</td>
										<td align="center">Status</td>
										<td align="center">Aksi</td>
									</tr>
								</thead>
								<tbody>
									<?php
									$no_renaksi = 1;
									foreach ($rencana_aksi as $row_renaksi) 
									{
										$this->db->select("*", false);
										$this->db->from("z_audit_eksternal_tindak_lanjut");
										$this->db->where("rencana_aksi_id", $row_renaksi->id);
										$this->db->where("deleted", 0);
										$rencana_aksi_tl = $this->db->get()->result();
										if ($rencana_aksi_tl) {
											$jumlah_realisasi_tl = '<span class="badge badge-success fs12">'.COUNT($rencana_aksi_tl).'</span>';
										} else {
											$jumlah_realisasi_tl = '<span class="badge badge-secondary fs12">0</span>';
										}

										if ($rencana_aksi_tl) {
											$rencana_aksi_status = '<span class="badge badge-success fs12">Sudah Direaliasi</span>';
										} else {
											if (date('Y-m-d') > $row_renaksi->tanggal) {
												$rencana_aksi_status = '<span class="badge badge-danger fs12">Sudah Melewati Batas Waktu</span>';
											} else {
												$rencana_aksi_status = '<span class="badge badge-secondary fs12">Belum Terealisasi</span>';
											}
										}
										?>
										<tr>
											<td align="center"><?=$no_renaksi++?>.</td>
											<td>
												<?php if ($row_renaksi->kategori == 1) { echo '<b class="fc-primary"><i class="fa fa-lock mr-2"></i>Primary</b><br>'; } ?>
												<?=$row_renaksi->uraian?>
											</td>
											<td align="center"><?php if ($row_renaksi->tanggal != '') { echo tanggal2($row_renaksi->tanggal); } else { echo '-'; } ?></td>
											<td align="center">
												<?php
												if ($row_renaksi->pic_nama != '') {
													if ($row_renaksi->pic_jabatan != '') {
														echo $row_renaksi->pic_nama.' ('.$row_renaksi->pic_jabatan.')';
													} else {
														echo $row_renaksi->pic_nama;
													}
												} else {
													if ($row_renaksi->pic_jabatan != '') {
														echo $row_renaksi->pic_jabatan;
													} else {
														echo '-';
													}
												}
												?>
											</td>
											<td align="center"><?=$jumlah_realisasi_tl?></td>
											<td align="center"><?=$rencana_aksi_status?></td>
											<td align="center" width="1%">
												<?php
												if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 34 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
													// code...
												} else {
													?>
													<div class="btn-group">
														<button type="button" class="btn btn-default btn-sm">Action</button>
														<button type="button" class="btn btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
															<span class="sr-only">Toggle Dropdown</span>
														</button>
														<div class="dropdown-menu" role="menu" style="">
															<?php
															if ($row_renaksi->kategori == 0) 
															{
																?>
																<a class="dropdown-item fs14 action-edit-renaksi" href="#" id="<?=$row_renaksi->id?>"><i class="fa fa-pencil text-warning mr-2"></i>Ubah Rencana Aksi</a>
																<?php
															}
															?>
															<?php
															if ($this->session->userdata('role_id') == 1 && $row_renaksi->kategori == 0) 
															{
																?>
																<a class="dropdown-item fs14 action-delete-renaksi hr-dash" href="#" id="<?=$row_renaksi->id?>"><i class="fa fa-trash text-danger mr-2"></i>Hapus Rencana Aksi</a>
																<?php
															}
															?>
															<a class="dropdown-item fs14 hr-dash" href="<?=site_url()?>tlhp/eksternal/tindaklanjut_add/<?= base64_encode($id) ?>/?rencana_aksi_id=<?=$row_renaksi->id?>"><i class="fa fa-share text-success mr-2"></i>Realisasi Rencana Aksi</a>
														</div>
													</div>
													<?php
												}
												?>
											</td>
										</tr>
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
							<h5 class="py-2 mb-0 fs16 text-center w-100 fw600 bg-aliceblue fc-primary"><i class="fa fa-info-circle"></i> Usulan rencana aksi belum tersedia</h5>
							<?php
						}
						?>
					</div>
				</div>
			</div>

			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h2 class="card-title"><b style="color: #00679e;"><i class="fa fa-tasks mr-2"></i> Detail Usulan Tindak Lanjut</b></h2>
						<div class="card-tools">
							<?php
							if ($this->session->userdata('role_id') == 1)
							{
								if ($summary)
								{
									?>
									<button type="button" class="btn btn-sm btn-warning action-download-lampiran-all" title="Download Semua Lampiran"><i class="fa fa-download"></i> Download Semua Lampiran</button>
									<?php
								}
							}

							if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) 
							{
								?>
								<button type="button" class="btn btn-sm btn-info action-tambah mr-2" title="Tambah Tindak Lanjut" style="background: #00679e;"><i class="fa fa-plus-circle"></i> Tambah Tindak Lanjut</button>
								<?php
							}
							?>
						</div>
					</div>
					<div class="card-body ffRoboto">
						<div class="row">
							<?php
							if ($summary) {
								?>
								<div class="col-12">
									<table class="table table-bordered table-sm" id="dtParent" style="font-size: 14px;">
										<thead class="fw800">
											<tr class="bg-primary2 text-white">
												<td colspan="10" align="center">
													<h5 class="my-2 fs16"><b>Rekomendasi Senilai Rp. <?= rupiah2($detail->nilai_rekomendasi_satker) ?></b></h5>
												</td>
											</tr>
											<tr class="tb-header-bg">
												<td rowspan="2" align="center" style="vertical-align: middle;">No.</td>
												<td rowspan="2" align="center" style="vertical-align: middle;">Tanggal TL</td>
												<td colspan="3" align="center">Tindak Lanjut Hasil Pengawasan</td>
												<td colspan="2" align="center">(%) Progress Penyelesaian TL</td>
												<td rowspan="2" align="center" style="vertical-align: middle;" width="10%">Status Rekomendasi</td>
												<td rowspan="2" align="center" style="vertical-align: middle;" width="35%">Lampiran Bukti</td>
												<td rowspan="2" align="center" style="vertical-align: middle;">Aksi</td>
											</tr>
											<tr class="tb-header-bg">
												<td align="center">Diajukan Satker</td>
												<td align="center">Ditetapkan ITJEN</td>
												<td align="center">Ditetapkan BPK</td>
												<td align="center">Ditetapkan Satker</td>
												<td align="center">Ditetapkan ITJEN</td>
											</tr>
										</thead>
										<tbody>
											<?php
											$no = 1;
											$t_nilai_satker = 0;
											$t_nilai_itjen  = 0;
											$t_nilai_bpk    = 0;
											foreach ($summary as $row) {
												$this->db->select("*", false);
												$this->db->from("z_audit_eksternal_lampiran");
												$this->db->where("kategori", "TINDAKLANJUT");
												$this->db->where("kode", $row->id);
												$this->db->where("deleted", 0);
												$lampiran = $this->db->get()->result();

												$this->db->select("*", false);
												$this->db->from("z_audit_eksternal_lampiran");
												$this->db->where("kategori", "TINDAKLANJUT BPK");
												$this->db->where("kode", $row->id);
												$this->db->where("deleted", 0);
												$lampiran_bpk = $this->db->get()->result();

												$this->db->select("*", false);
												$this->db->from("z_audit_eksternal_lampiran");
												$this->db->where("kategori", "VERIFIKASI_TL");
												$this->db->where("kode", $row->id);
												$this->db->where("deleted", 0);
												$lampiran_verifikator = $this->db->get()->result();

												$this->db->select("a.*, b.nama as created_nama", false);
												$this->db->from("z_notifications a");
												$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id AND b.deleted = 0 AND b.users_id != 0","LEFT");
												$this->db->where("a.kategori", "KOMENTAR");
												if ($this->session->userdata('role_id') == 1) {
													$this->db->where("a.tentang IN ('TINDAKLANJUT','TINDAKLANJUT BYPASS')");
												} else {
													$this->db->where("a.tentang", "TINDAKLANJUT");
												}
												$this->db->where("a.kode", $row->id);
												$this->db->where("a.deleted", 0);
												$this->db->group_by("a.id");
												$this->db->order_by("a.created_on", "DESC");
												$histori = $this->db->get()->result();

												$this->db->select("a.*, b.display_name, c.foto, c.nama", false);
												$this->db->from("z_notifications a");
												$this->db->join("users b", "a.created_by = b.id", "LEFT");
												$this->db->join("z_manajemen_auditor c", "a.created_by = c.users_id AND c.deleted = 0 AND c.users_id != 0","LEFT");
												$this->db->where("a.tentang", "DETAIL TINDAKLANJUT EKSTERNAL");
												$this->db->where("a.kategori", "KOMENTAR");
												$this->db->where("a.deleted", 0);
												$this->db->where("a.kode", $row->id);
												$this->db->order_by("a.created_on", "DESC");
												$komentar_detail_result = $this->db->get()->result();

												$t_nilai_satker += $row->nilai * 1;
												$t_nilai_itjen  += $row->sesuai_itjen + $row->tidak_dapat_tl_itjen;
												$t_nilai_bpk    += $row->sesuai_bpk + $row->tidak_dapat_tl_bpk;

												if ($row->status == 0) {
													$status_tl_bg = '';
												} else if ($row->status == 1) {
													$status_tl_bg = '';
												} else if ($row->status == 2) {
													$status_tl_bg = '';
												} else if ($row->status == 3) {
													$status_tl_bg = '';
												} else if ($row->status == 4) {
													$status_tl_bg = 'background: #fad7d7;color: red;font-weight: 800;';
												} else if ($row->status == 5) {
													$status_tl_bg = '';
												} else if ($row->status == 6) {
													$status_tl_bg = 'background: #c4cdff;color: #0c0056;font-weight: 800;';
												} else if ($row->status == 7) {
													$status_tl_bg = 'background: #ffe28c;color: #ff5722;font-weight: 800;';
												} else if ($row->status == 8) {
													$status_tl_bg = 'background: beige;font-weight: 800;';
												} else if ($row->status == 9) {
													$status_tl_bg = 'background: #ffc61d;font-weight: 800;';
												} else if ($row->status == 10) {
													$status_tl_bg = 'background: antiquewhite;';
												} else if ($row->status == 11) {
													$status_tl_bg = 'background: #e5e5e5;color: #787878;';
												} else if ($row->status == 12) {
													$status_tl_bg = '';
												} else {
													$status_tl_bg = '';
												}

												if($row->status_itjen == '1' || $row->status_itjen == '0'){
													$status_rekomendasi_tl = "Belum Ditindaklanjuti";
													$background_rekomendasi_tl = "#808080";
												}else if($row->status_itjen == '2'){
													$status_rekomendasi_tl = "Belum Sesuai";
													$background_rekomendasi_tl = "#dc3545";
												}else if($row->status_itjen == '3'){
													$status_rekomendasi_tl = "Tidak Dapat Ditindak Lanjuti";
													$background_rekomendasi_tl = "#17a2b8";
												}else if($row->status_itjen == '4'){
													$status_rekomendasi_tl = "Sudah Sesuai";
													$background_rekomendasi_tl = "#28a745";
												}else{
													$status_rekomendasi_tl = "On Progress";
													$background_rekomendasi_tl = "#efb300";
												}
												?>
												<tr data-toggle="collapse" id="tr-tl-<?= $row->id ?>" data-target="#tr-<?= $row->id ?>" class="accordion-toggle tr-search" style="<?php if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) { echo $status_tl_bg; } ?>">
													<td align="center"><?= $no++ ?>.</td>
													<td align="center">
														<?= tanggal($row->tanggal) ?>
													</td>
													<td align="right"><?= rupiah2($row->nilai) ?></td>
													<td align="right"><?= rupiah2($row->sesuai_itjen + $row->tidak_dapat_tl_itjen) ?></td>
													<td align="right"><?= rupiah2($row->sesuai_bpk + $row->tidak_dapat_tl_bpk) ?></td>
													<td align="center"><?php if (($row->progress_satker * 1) > 0) { echo $row->progress_satker.'%'; } else { echo '-'; } ?></td>
													<td align="center"><?php if (($row->progress_itjen * 1) > 0) { echo $row->progress_itjen.'%'; } else { echo '-'; } ?></td>
													<td align="center" class="fw800 text-white" style="background: <?=$background_rekomendasi_tl?>;">
														<?=$status_rekomendasi_tl?>
													</td>
													<td>
														<?php
														if ($lampiran) {
															foreach ($lampiran as $row_lampiran) {
																?>
																<i class="fa fa-paperclip"></i> <a href="<?= base_url() . 'uploads/lampiran/tlhp/' . $row_lampiran->file_pendukung ?>" target="_blank" title="<?= $row_lampiran->file_pendukung ?>"><?= custom_echo($row_lampiran->file_pendukung, 50) ?></a>
																<?php
																if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 34 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
																		// code...
																} else {
																	if ($row->status == 0 || $row->status == 5 || $row->status == 10 || $this->session->userdata('role_id') == 1) {
																		?>
																		<a onclick="return confirm('Anda yakin mau menghapus lampiran Tindak Lanjut?')" href="<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_lampiran_delete/<?= base64_encode($id) ?>/<?= base64_encode($row->id) ?>/<?= base64_encode($row_lampiran->id) ?>" class="btn bg-gradient-default btn-sm" title="Hapus Lampiran" style="font-size: 12px;"><i class="fa fa-trash" style="color: red;"></i></a>
																		<?php
																	} else if ($row->status == 3) {
																		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 36) {
																			?>
																			<a onclick="return confirm('Anda yakin mau menghapus lampiran Tindak Lanjut?')" href="<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_lampiran_delete/<?= base64_encode($id) ?>/<?= base64_encode($row->id) ?>/<?= base64_encode($row_lampiran->id) ?>" class="btn bg-gradient-default btn-sm" title="Hapus Lampiran" style="font-size: 12px;"><i class="fa fa-trash" style="color: red;"></i></a>
																			<?php
																		}
																	} else {
																			// nanti fitur ini matikan setelah tanggal 8 Juni 2021
																		?>
																		<!-- <a onclick="return confirm('Anda yakin mau menghapus lampiran Tindak Lanjut?')" href="<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_lampiran_delete/<?= base64_encode($id) ?>/<?= base64_encode($row->id) ?>/<?= base64_encode($row_lampiran->id) ?>" class="btn bg-gradient-default btn-sm" title="Hapus Lampiran" style="font-size: 12px;"><i class="fa fa-trash" style="color: red;"></i></a> -->
																		<?php
																	}
																}
																?>
																<br>
																<?php
															}
														} else {
															echo "Tidak ada bukti lampiran";
														}
														?>
													</td>
													<td align="center" width="5%">
														<?php
														if ($this->session->userdata('role_id') != 31)
														{
															if ($this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 34 || $this->session->userdata('role_id') == 35) {
																// code...
															} else {
																?>
																<div class="btn-group">
																	<button type="button" class="btn btn-info btn-sm">Action</button>
																	<button type="button" class="btn btn-info dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																		<span class="sr-only">Toggle Dropdown</span>
																		<div class="dropdown-menu" role="menu">
																			<?php
																			if ($row->status == 0 || $row->status == 5 || $row->status == 10)
																			{
																				?>
																				<a class="dropdown-item action-ajukan-<?= $row->id ?>" title="Ajukan Tindak Lanjut" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-check" style="color: blue;"></i> &nbsp;&nbsp;Ajukan Tindak Lanjut</a>
																				<a class="dropdown-item action-ubah-<?= $row->id ?>" title="Ubah Tindak Lanjut" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-pencil" style="color: orange;"></i> &nbsp;&nbsp;Ubah Tindak Lanjut</a>
																				<a class="dropdown-item action-hapus-<?= $row->id ?>" title="Hapus Tindak Lanjut" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-trash" style="color: red;"></i> &nbsp;&nbsp;Hapus Tindak Lanjut</a>
																				<?php
																			}
																			else if ($row->status == 1 || $row->status == 2 || $row->status == 3)
																			{
																				if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 25 || $this->session->userdata('role_id') == 36) {
																					if ($row->status == 2 || $row->status == 3) {
																						if ($row->status == 2) {
																							?>
																							<a class="dropdown-item action-reviu-eselon1-<?= $row->id ?>" title="Verifikasi Data TL" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-recycle" style="color: green;"></i> &nbsp;&nbsp;Verifikasi Data TL</a>
																							<?php
																						} else {
																							?>
																							<a class="dropdown-item action-reviu-eselon1-<?= $row->id ?>" title="Ajukan Data TL ke APIP" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-tasks" style="color: green;"></i> &nbsp;&nbsp;Ajukan Data TL ke APIP</a>
																							<a class="dropdown-item action-ubah-<?= $row->id ?>" title="Ubah Tindak Lanjut" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-pencil" style="color: orange;"></i> &nbsp;&nbsp;Ubah Tindak Lanjut</a>
																							<a class="dropdown-item action-hapus-<?= $row->id ?>" title="Hapus Tindak Lanjut" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-trash" style="color: red;"></i> &nbsp;&nbsp;Hapus Tindak Lanjut</a>
																							<?php
																						}
																						?>
																						<?php
																					} else {
																						?>
																						<a class="dropdown-item action-reviu-eselon1-<?= $row->id ?>" title="Reviu Eselon I" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-tasks" style="color: green;"></i> &nbsp;&nbsp;Reviu Eselon I</a>
																						<?php
																					}
																				}
																			} else if ($row->status == 4 || $row->status == 6 || $row->status == 7 || $row->status == 8 || $row->status == 9 || $row->status == 12) {
																				if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
																					if ($row->status == 6 || $row->status == 7 || $row->status == 8 || $row->status == 9 || $row->status == 12) {
																						if ($row->status == 6) {
																							?>
																							<a class="dropdown-item action-reviu-apip-<?= $row->id ?>" title="Verifikasi Data TL" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-recycle" style="color: green;"></i> &nbsp;&nbsp;Verifikasi Data TL</a>
																							<?php
																						} else if ($row->status == 7) {
																							if ($this->auth->user_id() == 157 || $this->auth->user_id() == 131 || $this->auth->user_id() == 582 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25 || $this->session->userdata('role_id') == 1) {
																								?>
																								<a class="dropdown-item action-tetapkan-status-apip-<?= $row->id ?>" title="Tetapkan Status APIP" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-check-circle" style="color: green;"></i> &nbsp;&nbsp;Tetapkan Status APIP</a>
																								<?php
																							}
																						} else if ($row->status == 8) {
																							if ($this->auth->user_id() == 157 || $this->auth->user_id() == 131 || $this->auth->user_id() == 582 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25 || $this->session->userdata('role_id') == 1) {
																								?>
																								<a class="dropdown-item action-reviu-apip-<?= $row->id ?>" title="Ajukan Validasi BPK" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-tasks" style="color: green;"></i> &nbsp;&nbsp;Ajukan Validasi BPK</a>
																								<?php
																							}
																						} else if ($row->status == 9) {
																							if ($this->auth->user_id() == 157 || $this->auth->user_id() == 131 || $this->auth->user_id() == 582) {
																								?>
																								<a class="dropdown-item action-ajukan-ulang-<?= $row->id ?>" title="Tetapkan Pengajuan Ulang" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-forward" style="color: green;"></i> &nbsp;&nbsp;Tetapkan Pengajuan Ulang</a>
																								<a class="dropdown-item action-reviu-apip-<?= $row->id ?>" title="Validasi BPK" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-recycle" style="color: orange;"></i> &nbsp;&nbsp;Validasi BPK</a>
																								<a class="dropdown-item action-rekon-bpk-<?= $row->id ?>" title="Reviu Eselon I" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="ion-clipboard" style="color: green;"></i> &nbsp;&nbsp;&nbsp;Rekonsiliasi BPK</a>
																								<?php
																							}
																						} else if ($row->status == 12) {
																							if ($this->auth->user_id() == 157 || $this->auth->user_id() == 131 || $this->auth->user_id() == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
																								?>
																								<a class="dropdown-item action-ajukan-ulang-<?= $row->id ?>" title="Tetapkan Pengajuan Ulang" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-forward" style="color: green;"></i> &nbsp;&nbsp;Tetapkan Pengajuan Ulang</a>
																								<a class="dropdown-item action-reviu-apip-<?= $row->id ?>" title="Closing Tindak Lanjut" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-check-circle" style="color: green;"></i> &nbsp;&nbsp;Closing Tindak Lanjut</a>
																								<a class="dropdown-item action-rekon-bpk-<?= $row->id ?>" title="Reviu Eselon I" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="ion-clipboard" style="color: green;"></i> &nbsp;&nbsp;&nbsp;Rekonsiliasi BPK</a>
																								<?php
																							}
																						}
																					} else if ($row->status == 4) {
																						?>
																						<a class="dropdown-item action-reviu-apip-<?= $row->id ?>" title="Reviu Eselon I" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-tasks" style="color: green;"></i> &nbsp;&nbsp;Reviu APIP</a>
																						<?php
																					}
																					?>
																					<a class="dropdown-item action-ubah-<?= $row->id ?>" title="Ubah Tindak Lanjut" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-pencil" style="color: orange;"></i> &nbsp;&nbsp;Ubah Tindak Lanjut</a>
																					<?php
																				}
																				else
																				{
																					// nanti fitur ini matikan setelah tanggal 8 Juni 2021
																					if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 36)
																					{
																						if ($row->status == 2 || $row->status == 3 || $row->status == 10)
																						{
																							?>
																							<a class="dropdown-item action-ubah-<?= $row->id ?>" title="Ubah Tindak Lanjut" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-pencil" style="color: orange;"></i> &nbsp;&nbsp;Ubah Tindak Lanjut</a>
																							<?php
																						}
																					}
																					else if ($this->session->userdata('role_id') == 12)
																					{
																						if ($row->status == 0 || $row->status == 5 || $row->status == 10)
																						{
																							?>
																							<a class="dropdown-item action-ubah-<?= $row->id ?>" title="Ubah Tindak Lanjut" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-pencil" style="color: orange;"></i> &nbsp;&nbsp;Ubah Tindak Lanjut</a>
																							<?php
																						}
																					}
																					else if ($this->session->userdata('role_id') == 31)
																					{
																						if ($row->status == 9)
																						{
																							?>
																							<a class="dropdown-item action-ubah-<?= $row->id ?>" title="Ubah Tindak Lanjut" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-pencil" style="color: orange;"></i> &nbsp;&nbsp;Ubah Tindak Lanjut</a>
																							<?php
																						}
																					}
																				}
																			}
																			?>
																			<?php
																			if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25)
																			{
																				if ($this->session->userdata('role_id') == 1) {
																					?>
																					<a class="dropdown-item action-bypass-status-tl-<?= $row->id ?>" title="Bypass Status TL" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-share" style="color: red;"></i> &nbsp;&nbsp;Bypass Status TL</a>
																					<a class="dropdown-item action-bypass-persentase-tl-<?= $row->id ?>" title="Bypass Persentase TL" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-percent"></i> &nbsp;&nbsp;Bypass Persentase TL</a>
																					<?php
																				}
																				?>
																				<?php
																				if ($lampiran)
																				{
																					?>
																					<a class="dropdown-item action-download-lampiran-single-<?= $row->id ?>" title="Download Lampiran" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-download" style="color: orange;"></i> &nbsp;&nbsp;Download Lampiran TL</a>
																					<?php
																				}
																			}
																			?>
																			<!-- <a class="dropdown-item action-detail-<?= $row->id ?>" title="Rincian Data" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-info-circle" style="color: gray;"></i> &nbsp;&nbsp;Rincian Data TL</a> -->
																		</div>
																	</button>
																</div>
																<?php
															}
															?>

															<?php
														}
														else
														{
															if ($row->status == 9)
															{
																?>
																<button class="btn btn-danger alert-box btn-sm action-reviu-apip-<?= $row->id ?>"><i class="fa fa-check-circle"></i> Validasi BPK</button>
																<?php
															}
														}
														?>
													</td>
												</tr>
												<tr>
													<td colspan="10" class="hiddenRow">
														<div class="accordian-body collapse" id="tr-<?= $row->id ?>" data-parent="#dtParent" style="padding: 10px;background: white;">
															<div class="row">
																<div class="col-sm-8">
																	<div class="card" style="border: 1px dashed #b1b1b1;margin: 0px;box-shadow: none;">
																		<div class="card-body" style="font-size: 11pt;">
																			<?php
																			if (trim($row->uraian_rencana_aksi) != '') {
																				?>
																				<b>Uraian Rencana Aksi :</b>
																				<br>
																				<?= $row->uraian_rencana_aksi ?>
																				<br>
																				<?php
																			}
																			?>
																			<b>Uraian Tindak Lanjut :</b>
																			<br>
																			<?php
																			if (trim($row->deskripsi) != '')
																			{
																				echo $row->deskripsi;
																			}
																			else
																			{
																				echo $row->deskripsi_usulan;
																			}
																			?>
																			<br>
																			<br>
																			<b>Nilai Tindak Lanjut :</b>
																			<br>
																			<b><i style="color: green;"><?= $row->currency ?></i> <?= rupiah2($row->nilai) ?></b>
																			<br>
																			<br>
																			<span style="border-radius: 20px;font-size: 9pt;min-width: 50px;" class="px-2 py-1 badge badge-<?=$row->class_label?>"><?=$row->status_label?></span>
																			<br>
																			<br>
																			<!-- <?php
																			if ($row->status == 7 || $row->status == 8 || $row->status == 9 || $row->status == 10 || $row->status == 11 || $row->status == 12) {
																				?>
																				<div class="p-3 mb-3 rounded" style="border: 1px dashed #b1b1b1;">
																					<b><i class="fa fa-sticky-note-o"></i> Lampiran ITJEN :</b>
																					<br>
																					<?php
																					if ($lampiran_verifikator) {
																						foreach ($lampiran_verifikator as $row_lampiran_verifikator) {
																							?>
																							<i class="fa fa-paperclip"></i> <a href="<?= base_url() . 'uploads/lampiran/tlhp/' . $row_lampiran_verifikator->file_pendukung ?>" target="_blank" title="<?= $row_lampiran_verifikator->file_pendukung ?>"><?= $row_lampiran_verifikator->file_pendukung ?></a><?php if ($row_lampiran_verifikator->keterangan != '') { ?> <i class="text-muted">(<?= $row_lampiran_verifikator->keterangan ?>)</i><?php } ?><?php if ($akses_apip) { ?><a onclick="return confirm('Anda yakin mau menghapus lampiran Verifikator APIP ini?')" href="<?php echo site_url()?>tlhp/eksternal/tindaklanjut_lampiran_delete/<?=base64_encode($id)?>/<?=base64_encode($row->id)?>/<?=base64_encode($row_lampiran_verifikator->id)?>" class="btn bg-gradient-default btn-xs fs12" title="Hapus Lampiran"><i class="fa fa-trash text-danger"></i></a><?php } ?>
																							<br>
																							<?php
																						}
																					} else {
																						echo "<b class='alert text-danger d-block mb-0 p-2 mt-1 fs14' style='background:#fff4f4;'><i class='fa fa-info-circle mr-1'></i>Tidak ada lampiran</b>";
																					}
																					?>
																					<?php
																					if ($akses_apip) {
																						?>
																						<button type="button" class="btn btn-default btn-sm mt-2 manage-lampiran-verifikator" id="<?= $row->id ?>">Tambah Lampiran</button>
																						<?php
																					}
																					?>
																				</div>
																				<?php
																			}
																			?> -->
																			<?php
																			if (trim($row->catatan_itjen) == '' || trim($row->catatan_itjen) == '0') {
																			} else {
																				?>
																				<div class="alert alert-info fcblack alert-dismissible" style="background: #b4ffd7;margin: 0;">
																					<b><i class="fa fa-sticky-note-o"></i> Catatan ITJEN :</b>
																					<br>
																					<?= $row->catatan_itjen ?>
																				</div>
																				<br>
																				<?php
																			}
																			?>
																			<?php
																			if (trim($row->catatan_bpk) == '' || trim($row->catatan_bpk) == '0') {
																			} else {
																				?>
																				<div class="alert alert-warning alert-dismissible" style="background: #ffecb4;margin: 0;">
																					<b><i class="fa fa-sticky-note-o"></i> Catatan BPK :</b>
																					<br>
																					<?= $row->catatan_bpk ?>
																				</div>
																				<?php
																			}
																			?>
																			<?php
																			if ($lampiran_bpk) {
																				?>
																				<br>
																				<span><u><b>Lampiran BPK</b></u></span>
																				<br>
																				<?php
																				foreach ($lampiran_bpk as $row_lampiran_bpk) {
																					?>
																					<i class="fa fa-paperclip"></i> <a href="<?= base_url() . 'uploads/lampiran/tlhp/' . $row_lampiran_bpk->file_pendukung ?>" target="_blank" title="<?= $row_lampiran_bpk->file_pendukung ?>"><?= custom_echo($row_lampiran_bpk->file_pendukung, 50) ?></a>
																					<br>
																					<?php
																				}
																			}
																			?>
																		</div>
																	</div>
																</div>
																<div class="col-sm-4 fs14">
																	<div class="card card-success card-outline card-outline-tabs" style="box-shadow: none;border:1px dashed #b1b1b1;">
																		<div class="card-header p-0 border-bottom-0">
																			<ul class="nav nav-tabs" id="widget-tab" role="tablist">
																				<li class="nav-item">
																					<a class="nav-link" id="histori-<?= $row->id ?>-tab" data-toggle="pill" href="#histori-<?= $row->id ?>" role="tab" aria-controls="histori-<?= $row->id ?>" aria-selected="true"><i class="fas fa-tasks mr-1" style="color: green;"></i> Histori Pengajuan TL</a>
																				</li>
																				<li class="nav-item">
																					<a class="nav-link active" id="komentar-<?= $row->id ?>-tab" data-toggle="pill" href="#komentar-<?= $row->id ?>" role="tab" aria-controls="komentar-<?= $row->id ?>" aria-selected="false"><i class="fa fa-commenting-o mr-1" style="color: green;"></i> Komentar TL <span class="badge badge-warning ml-1 fs12"><?=COUNT($komentar_detail_result)?></span></a>
																				</li>
																			</ul>
																		</div>
																		<div class="card-body p-0">
																			<div class="tab-content" id="widget-tabContent">
																				<div class="tab-pane fade" id="histori-<?= $row->id ?>" role="tabpanel" aria-labelledby="histori-<?= $row->id ?>-tab">
																					<div class="container p-3" style="max-height: 350px;overflow: auto;">
																						<?php
																						if ($histori) {
																							?>
																							<div class="timeline">
																								<?php
																								foreach ($histori as $row_histori) {
																									?>
																									<div class="entry">
																										<div class="title">
																											<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?= tanggal($row_histori->created_on) ?></h3>
																											<p style="color: green;"><i class="ion-android-people mr-1"></i><?= $row_histori->created_nama ?></p>
																										</div>
																										<div class="body">
																											<p><i><?= $row_histori->message ?></i></p>
																										</div>
																									</div>
																									<?php
																								}
																								?>
																							</div>
																							<?php
																						} else {
																							?>
																							<center>
																								<h6 class="fw800 fcwhite fs14" style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;border-radius: 5px;"><i class="fa fa-info-circle"></i> Histori belum tersedia</h6>
																							</center>
																							<?php
																						}
																						?>
																					</div>
																				</div>
																				<div class="tab-pane fade show active" id="komentar-<?= $row->id ?>" role="tabpanel" aria-labelledby="komentar-<?= $row->id ?>-tab">
																					<div class="row">
																						<div class="col-lg-12 col-md-12 col-sm-12">
																							<div class="form-group row mb-0">
																								<div class="col-lg-12 col-sm-12">
																									<div class="direct-chat-messages direct-chat-success" id="space-komentar-detail-<?= $row->id ?>" style="max-height: 350px;height: auto;">

																									</div>
																								</div>
																							</div>
																							<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_komentar_tl_'.$row->id.'" '); ?>
																							<hr class="hr-dash my-0">
																							<div class="form-group row py-2 m-0">
																								<div class="col-sm-12">
																									<input type="hidden" name="rekomendasi_satker_id" value="<?= $id ?>">
																									<input type="hidden" name="tindaklanjut_id" value="<?= $row->id ?>">
																									<div class="input-group">
																										<textarea type="text" class="form-control" id="komentar-tl-<?= $row->id ?>" name="komentar" placeholder="Komentar" rows="2"></textarea>
																										<span class="input-group-append">
																											<button type="button" class="btn btn-default btn-sm save-komentar-tl" id="<?= $row->id ?>" title="Kirim Komentar" style="width: 100%;"><img id="komentar-tl-loading-<?= $row->id ?>" src="<?php echo base_url(); ?>loading.gif" style="display: none;"> Kirim</button>
																										</span>
																									</div>
																								</div>
																							</div>
																							<?php echo form_close() ?>
																						</div>
																					</div>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
																<div class="col-sm-12">
																	<?php
																	if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 34 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
																		// code...
																	} else {
																		if ($row->status == 0 || $row->status == 5 || $row->status == 10) {
																			?>
																			<button type="button" id="add-lampiran-<?= $row->id ?>" class="btn btn-danger btn-sm" style="margin-top: 5px;">Klik disini untuk menambahkan lampiran <i class="fa fa-upload"></i></button>
																			<?php
																		} else if ($row->status == 2 || $row->status == 3) {
																			if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 36) {
																				?>
																				<button type="button" id="add-lampiran-<?= $row->id ?>" class="btn btn-danger btn-sm" style="margin-top: 5px;">Klik disini untuk menambahkan lampiran <i class="fa fa-upload"></i></button>
																				<?php
																			}
																		} else {
																					// nanti fitur ini matikan setelah tanggal 8 Juni 2021
																			?>
																			<button type="button" id="add-lampiran-<?= $row->id ?>" class="btn btn-danger btn-sm" style="margin-top: 5px;">Klik disini untuk menambahkan lampiran <i class="fa fa-upload"></i></button>
																			<?php
																		}
																	}
																	?>
																	<div style="display: none;margin-top: 5px;" id="space-lampiran-<?= $row->id ?>">
																		<?php echo form_open_multipart(site_url() . "tlhp/eksternal/tindaklanjut_upload", 'class="form-horizontal form-validation" '); ?>
																		<div class="row">
																			<div class="col-lg-12">
																				<div class="file-loading">
																					<input name="files[]" required data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
																				</div>
																			</div>
																			<div class="col-lg-12">
																				<div class="form-group row" style="margin-bottom: 5px;">
																					<label class="col-sm-12 col-form-label">Keterangan Lampiran</label>
																					<div class="col-sm-12">
																						<textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan Lampiran"></textarea>
																					</div>
																				</div>
																			</div>
																			<div class="col-lg-12" style="text-align-last: center;">
																				<input type="hidden" name="rekomendasi_satker_id" value="<?= $id ?>">
																				<input type="hidden" name="tindaklanjut_id" value="<?= $row->id ?>">
																				<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-sm btn-success" name="upload" value="upload">Upload Lampiran <i class="fa fa-upload"></i></button>
																			</div>
																		</div>
																		<?php echo form_close() ?>
																	</div>
																</div>
															</div>
														</div>
													</td>
												</tr>
												<script type="text/javascript">
													$(document).ready(function() {
														get_komentar_detail('<?= $row->id ?>');

														const Toast = Swal.mixin({
															toast: true,
															position: 'bottom-end',
															showConfirmButton: false,
															timer: 3000
														});

														$('#add-lampiran-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															$('#add-lampiran-<?= $row->id ?>').hide();
															$('#space-lampiran-<?= $row->id ?>').slideDown();
														});

														$('.action-ubah-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															window.location.replace("<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_add/<?= base64_encode($id) ?>/<?= base64_encode($row->id) ?>");
														});

														$('.action-ajukan-ulang-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															$.ajax({
																url: '<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_pengajuan_ulang_manage/<?= $row->id ?>',
																dataType: 'html',
																beforeSend: function() {
																	$.blockUI({
																		css: {
																			border: 'none',
																			backgroundColor: '#000',
																			'-webkit-border-radius': '10px',
																			'-moz-border-radius': '10px',
																			opacity: .5,
																			color: '#fff'
																		}
																	});
																},
																success: function(data) {
																	setTimeout(function() {
																		$.unblockUI();
																		$('#activator').html(data);
																	}, 500);
																}
															});
														});

														$('.action-ajukan-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															var setuju = confirm('Apakah anda yakin akan mengajukan tindak lanjut ini?');
															if (setuju == true) {
																var id = '<?= $row->id ?>';
																$.ajax({
																	type: "POST",
																	url: "<?php echo site_url('/tlhp/eksternal/tindaklanjut_pengajuan_satker') ?>",
																	dataType: "json",
																	data: {
																		id: id
																	},
																	beforeSend: function() {
																		$.blockUI({
																			css: {
																				border: 'none',
																				backgroundColor: '#000',
																				'-webkit-border-radius': '10px',
																				'-moz-border-radius': '10px',
																				opacity: .5,
																				color: '#fff'
																			}
																		});
																	},
																	success: function(json) {
																		$.unblockUI();
																		Toast.fire({
																			icon: json.status,
																			title: json.msg
																		});
																		location.reload();
																	},
																});
															}
														});

														$('.action-reviu-eselon1-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															$.ajax({
																url: '<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_pengajuan_manage/<?= $row->id ?>/PIC',
																dataType: 'html',
																beforeSend: function() {
																	$.blockUI({
																		css: {
																			border: 'none',
																			backgroundColor: '#000',
																			'-webkit-border-radius': '10px',
																			'-moz-border-radius': '10px',
																			opacity: .5,
																			color: '#fff'
																		}
																	});
																},
																success: function(data) {
																	setTimeout(function() {
																		$.unblockUI();
																		$('#activator').html(data);
																	}, 500);
																}
															});
														});

														$('.action-reviu-apip-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															$.ajax({
																url: '<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_pengajuan_manage/<?= $row->id ?>/APIP',
																dataType: 'html',
																beforeSend: function() {
																	$.blockUI({
																		css: {
																			border: 'none',
																			backgroundColor: '#000',
																			'-webkit-border-radius': '10px',
																			'-moz-border-radius': '10px',
																			opacity: .5,
																			color: '#fff'
																		}
																	});
																},
																success: function(data) {
																	setTimeout(function() {
																		$.unblockUI();
																		$('#activator').html(data);
																	}, 500);
																}
															});
														});

														$('.action-tetapkan-status-apip-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															<?php
															if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
																?>
																$.ajax({
																	url: '<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_pengajuan_itjen/<?= $row->id ?>',
																	dataType: 'html',
																	beforeSend: function() {
																		$.blockUI({
																			css: {
																				border: 'none',
																				backgroundColor: '#000',
																				'-webkit-border-radius': '10px',
																				'-moz-border-radius': '10px',
																				opacity: .5,
																				color: '#fff'
																			}
																		});
																	},
																	success: function(data) {
																		setTimeout(function() {
																			$.unblockUI();
																			$('#activator').html(data);
																		}, 500);
																	}
																});
																<?php
															} else {
																?>
																Toast.fire({
																	icon: 'danger',
																	title: 'Anda tidak diberikan akses.'
																});
																<?php
															}
															?>
														});

														$('.action-bypass-status-tl-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															<?php
															if ($this->session->userdata('role_id') == 1) {
																?>
																$.ajax({
																	url: '<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_bypass_status/<?= base64_encode($id) ?>/<?= base64_encode($row->id) ?>',
																	dataType: 'html',
																	beforeSend: function() {
																		$.blockUI({
																			css: {
																				border: 'none',
																				backgroundColor: '#000',
																				'-webkit-border-radius': '10px',
																				'-moz-border-radius': '10px',
																				opacity: .5,
																				color: '#fff'
																			}
																		});
																	},
																	success: function(data) {
																		setTimeout(function() {
																			$.unblockUI();
																			$('#activator').html(data);
																		}, 500);
																	}
																});
																<?php
															} else {
																?>
																Toast.fire({
																	icon: 'danger',
																	title: 'Anda tidak diberikan akses.'
																});
																<?php
															}
															?>
														});

														$('.action-bypass-persentase-tl-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															<?php
															if ($this->session->userdata('role_id') == 1) {
																?>
																$.ajax({
																	url: '<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_bypass_persentase/<?= base64_encode($id) ?>/<?= base64_encode($row->id) ?>',
																	dataType: 'html',
																	beforeSend: function() {
																		$.blockUI({
																			css: {
																				border: 'none',
																				backgroundColor: '#000',
																				'-webkit-border-radius': '10px',
																				'-moz-border-radius': '10px',
																				opacity: .5,
																				color: '#fff'
																			}
																		});
																	},
																	success: function(data) {
																		setTimeout(function() {
																			$.unblockUI();
																			$('#activator').html(data);
																		}, 500);
																	}
																});
																<?php
															} else {
																?>
																Toast.fire({
																	icon: 'danger',
																	title: 'Anda tidak diberikan akses.'
																});
																<?php
															}
															?>
														});

														$('.action-rekon-bpk-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															window.location.replace("<?php echo site_url(); ?>tlhp/eksternal/matriks/<?= base64_encode($id) ?>");
														});

														$('.action-hapus-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															var setuju = confirm('Apakah anda yakin akan menghapus tindak lanjut ini?');
															if (setuju == true) {
																window.location.replace("<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_delete/<?= base64_encode($id) ?>/<?= base64_encode($row->id) ?>");
															}
														});

														$('.action-download-lampiran-single-<?= $row->id ?>').bind('click', function(e) {
															e.preventDefault();
															window.location.href = "<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_download_lampiran/<?= base64_encode($id) ?>/<?= base64_encode($row->id) ?>";
														});

													});
												</script>
												<?php
											}
											?>
										</tbody>
										<tfoot>
											<tr class="tb-header-bg">
												<td colspan="2" align="center">Total</td>
												<td align="right"><?= rupiah2($t_nilai_satker) ?></td>
												<td align="right"><?= rupiah2($t_nilai_itjen) ?></td>
												<td align="right"><?= rupiah2($t_nilai_bpk) ?></td>
												<td colspan="5">&nbsp;</td>
											</tr>
										</tfoot>
									</table>
								</div>
								<?php
							} else {
								?>
								<h5 class="py-2 mb-0 mx-2 fs16 text-center w-100 fw600 bg-aliceblue fc-primary"><i class="fa fa-info-circle"></i> Usulan tindak lanjut belum tersedia</h5>
								<?php
							}
							?>
						</div>
					</div>
				</div>
			</div>

			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h2 class="card-title"><b style="color: #00679e;"><i class="fa fa-book mr-2"></i> <?php if ($kertas_kerja) { echo 'Kertas Kerja TLHP Penyelesaian Kerugian Negara'; } else { echo 'Detail Kertas Kerja'; } ?></b></h2>
						<?php 
						if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 34 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {

						} else {
							?>
							<div class="card-tools">
								<button type="button" class="btn btn-sm btn-info action-tambah-kk mr-2" title="<?php if ($kertas_kerja) { echo 'Rincian Nilai Temuan'; } else { echo 'Tambah Kertas Kerja'; } ?>" style="background: #00679e;"><i class="fa fa-plus-circle"></i> <?php if ($kertas_kerja) { echo 'Rincian Nilai Temuan'; } else { echo 'Tambah Kertas Kerja'; } ?></button>
							</div>
							<?php
						}
						?>
					</div>
					<div class="card-body ffRoboto">
						<?php
						if ($kertas_kerja) 
						{
							?>
							<table class="table table-sm table-bordered fs14" id="kk1">
								<thead>
									<tr class="fw600" style="background: #00679e;color: white;">
										<td align="center" width="1%" style="border: 1px solid white;vertical-align: middle;">No</td>
										<td align="center" width="20%" style="border: 1px solid white;vertical-align: middle;">Nama Penanggungjawab TGR (Orang/PT/Pihak Lain)</td>
										<td align="center" width="20%" style="border: 1px solid white;vertical-align: middle;">Uraian Temuan</td>
										<td align="center" width="1%" style="border: 1px solid white;vertical-align: middle;">Mata Uang</td>
										<td align="center" width="15%" style="border: 1px solid white;vertical-align: middle;">Nilai Temuan</td>
										<td align="center" width="15%" style="border: 1px solid white;vertical-align: middle;">Nilai Tindak Lanjut</td>
										<td align="center" width="15%" style="border: 1px solid white;vertical-align: middle;">Saldo Temuan</td>
										<td align="center" style="border: 1px solid white;vertical-align: middle;">Aksi</td>
									</tr>
								</thead>
								<tbody>
									<?php
									$no_kk = 1;
									$t_nilai_temuan       = 0;
									$t_nilai_tindaklanjut = 0;
									$t_saldo_temuan       = 0;
									foreach ($kertas_kerja as $row_kk)
									{
										$this->db->select("a.*, b.penanggung_jawab, b.mata_uang", false);
										$this->db->from("z_audit_eksternal_kertas_kerja_detail a");
										$this->db->join("z_audit_eksternal_kertas_kerja b","a.kertas_kerja_id = b.id AND b.deleted = 0","LEFT");
										$this->db->where("a.kertas_kerja_id", $row_kk->id);
										$this->db->where("a.deleted", 0);
										$kertas_kerja_detail = $this->db->get()->result();

										$this->db->select("SUM(nilai_tindaklanjut) as jumlah_nilai_tl", false);
										$this->db->from("z_audit_eksternal_kertas_kerja_detail");
										$this->db->where("kertas_kerja_id", $row_kk->id);
										$this->db->where("deleted", 0);
										$jumlah_nilai_tl = $this->db->get()->row();

										$nilai_temuan       = $row_kk->nilai_temuan * 1;
										$nilai_tindaklanjut = $jumlah_nilai_tl->jumlah_nilai_tl * 1;
										$saldo_temuan       = $nilai_temuan - $nilai_tindaklanjut;

										$t_nilai_temuan       += $nilai_temuan;
										$t_nilai_tindaklanjut += $nilai_tindaklanjut;
										$t_saldo_temuan       += $saldo_temuan;
										?>
										<tr data-toggle="collapse" data-target="#tr-kk-<?=$row_kk->id?>" class="accordion-toggle tr-search" style="background: #c0e2ff;">
											<td style="border: 1px solid white;" align="center"><?=$no_kk++?></td>
											<td style="border: 1px solid white;"><?=$row_kk->penanggung_jawab?></td>
											<td style="border: 1px solid white;"><?=$row_kk->uraian_temuan?></td>
											<td style="border: 1px solid white;"><?=$row_kk->mata_uang?></td>
											<td style="border: 1px solid white;" align="right"><?=rupiah2($nilai_temuan)?></td>
											<td style="border: 1px solid white;" align="right"><?=rupiah2($nilai_tindaklanjut)?></td>
											<td style="border: 1px solid white;" align="right"><?=rupiah2($saldo_temuan)?></td>
											<td style="border: 1px solid white;" align="center">
												<?php
												if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 34 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
															// code...
												} else {
													?>
													<a class="btn btn-success btn-xs action-tambah-kk-detail" id="<?=$row_kk->id?>" title="Tambah Rincian Setoran Kerugian Negara" style="color: white;"><i class="fa fa-plus"></i></a>
													<a class="btn btn-warning btn-xs action-edit-kk" id="<?=$row_kk->id?>" title="Ubah Penyelesaian Setoran Kerugian Negara"><i class="fa fa-pencil"></i></a>
													<a onclick="return confirm('Anda yakin mau menghapus data penyelesaian setoran kerugian negara?')" href="<?php echo site_url(); ?>tlhp/eksternal/rekomendasi_kertas_kerja_delete/<?= base64_encode($id) ?>/<?= base64_encode($row_kk->id) ?>" class="btn btn-danger btn-xs action-delete-kk" id="<?=$row_kk->id?>" title="Hapus Penyelesaian Setoran Kerugian Negara"><i class="fa fa-trash"></i></a>
													<?php
												}
												?>
											</td>
										</tr>
										<tr>
											<td colspan="8" class="hiddenRow">
												<div class="row accordian-body collapse" id="tr-kk-<?=$row_kk->id?>" style="padding: 5px 7px 20px 7px;background: white;">
													<?php
													if ($kertas_kerja_detail)
													{
														?>
														<table class="table table-sm table-bordered fs14 mb-0" id="kk2">
															<thead>
																<tr class="fw600" style="background: #f0f0f0;">
																	<td align="center" width="2%">&nbsp;</td>
																	<td align="center" width="40%" colspan="2">Keterangan Setoran</td>
																	<td align="center" width="1%">Mata Uang</td>
																	<td align="center" width="10%">Nilai Tindak Lanjut</td>
																	<td align="center" width="10%">Nilai Bukti Setor</td>
																	<td align="center">No Bukti (Kode Billing/NTPN)</td>
																	<td align="center">Tanggal Bukti</td>
																	<td align="center">Lampiran</td>
																	<td align="center">Aksi</td>
																</tr>
															</thead>
															<tbody>
																<?php
																$no_kk_detail = 1;
																foreach ($kertas_kerja_detail as $row_kk_detail)
																{
																	$nilai_tindaklanjut = $row_kk_detail->nilai_tindaklanjut * 1;
																	$nilai_setoran      = $row_kk_detail->nilai_setoran * 1;
																	?>
																	<tr>
																		<td align="center"><?=$no_kk_detail++?></td>
																		<td colspan="2"><?=$row_kk_detail->keterangan_setoran?></td>
																		<td><?=$row_kk_detail->mata_uang?></td>
																		<td align="right"><?=rupiah2($nilai_tindaklanjut)?></td>
																		<td align="right"><?=rupiah2($nilai_setoran)?></td>
																		<td align="center"><b class="fcgreen"><?=$row_kk_detail->bukti_nomor?></b></td>
																		<td><?=tanggal($row_kk_detail->bukti_tanggal)?></td>
																		<td></td>
																		<td align="center">
																			<?php
																			if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 34 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 25) {
																						// code...
																			} else {
																				?>
																				<a class="btn btn-warning btn-xs action-edit-kk-detail" id="<?=$row_kk_detail->kertas_kerja_id?>:<?=$row_kk_detail->id?>" title="Ubah Rincian Penyelesaian Setoran Kerugian Negara"><i class="fa fa-pencil"></i></a>
																				<a onclick="return confirm('Anda yakin mau menghapus data penyelesaian setoran kerugian negara?')" href="<?php echo site_url(); ?>tlhp/eksternal/rekomendasi_kertas_kerja_detail_delete/<?= base64_encode($id) ?>/<?= base64_encode($row_kk_detail->id) ?>" class="btn btn-danger btn-xs action-delete-kk" id="<?=$row_kk_detail->id?>" title="Hapus Rincian Penyelesaian Setoran Kerugian Negara"><i class="fa fa-trash"></i></a>
																				<?php
																			}
																			?>
																		</td>
																	</tr>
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
														<h6 style="margin: 0px;padding: 10px;font-style: italic;color: #cb0000;background: antiquewhite;width: 100%;border: 1px solid #ccc;"><i class="fa fa-info-circle"></i> Rincian setoran belum tersedia.</h6>
														<?php
													}
													?>
												</div>
											</td>
										</tr>
										<?php
									}
									?>
								</tbody>
								<tfoot>
									<tr class="tb-header-bg">
										<td colspan="3" align="center">Total</td>
										<td></td>
										<td align="right"><?=rupiah2($t_nilai_temuan)?></td>
										<td align="right"><?=rupiah2($t_nilai_tindaklanjut)?></td>
										<td align="right"><?=rupiah2($t_saldo_temuan)?></td>
										<td></td>
									</tr>
								</tfoot>
							</table>
							<?php
						}
						else
						{
							?>
							<h5 class="py-2 mb-0 fs16 text-center w-100 fw600 bg-aliceblue fc-primary"><i class="fa fa-info-circle"></i> Kertas kerja tidak tersedia</h5>
							<?php
						}
						?>
					</div>
				</div>
			</div>

			<div class="col-sm-12">
				<div class="card direct-chat direct-chat-success">
					<div class="card-header">
						<h2 class="card-title"><b style="color: #00679e;"><i class="fa fa-commenting mr-2"></i> List Komentar <span class="badge badge-warning ml-1 fs12"><?=COUNT($result_komentar)?></span></b></h2>
						<div class="card-tools">
							<span data-toggle="tooltip" title="3 New Messages" class="badge badge-success"><?= $komentar->jumlah_komentar ?></span>
							<button type="button" class="btn btn-tool" data-card-widget="collapse">
								<i class="fas fa-minus"></i>
							</button>
						</div>
					</div>
					<div class="card-body ffRoboto fs14" style="padding: 10px;">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="form-group row mb-0">
									<div class="col-lg-12 col-sm-12">
										<div class="direct-chat-messages" style="max-height: 250px;height: auto;">
											<?php
											if ($result_komentar) {
												foreach ($result_komentar as $row) {
													if ($row->created_by == $this->auth->user_id()) {
														$position  = 'right';
														$position2 = 'right';
														$position3 = 'left';
													} else {
														$position  = '';
														$position2 = 'left';
														$position3 = 'right';
													}

													$exOn  = explode(" ", $row->created_on);
													$exJam = explode(":", $exOn[1]);

													if ($exJam[0] <= 12) {
														$time_format = 'AM';
													} else {
														$time_format = 'PM';
													}

													if ($row->foto != '') {
														$foto = $row->foto;
													} else {
														$foto = base_url() . '/assets/simwas-assets/dist/img/user2-160x160.jpg';
													}

													if ($row->nama != '') {
														$sender_name = $row->nama;
													} else {
														$sender_name = $row->display_name;
													}
													?>
													<div class="direct-chat-msg <?= $position ?>">
														<div class="direct-chat-infos clearfix">
															<span class="direct-chat-name float-<?= $position2 ?>"><?= $sender_name ?></span>
															<span class="direct-chat-timestamp float-<?= $position3 ?>"><?= tanggal($row->created_on) ?> <?= $exJam[0] ?> : <?= $exJam[1] ?> <?= $time_format ?> <?php if ($row->tanggal_tl != '') { echo "<i class='fw800 fcgreen cpointer open-tl' id='".$row->tindaklanjut_id."' title='Show'>(#Reference TL : ".tanggal($row->tanggal_tl).")</i>"; } ?></span>
														</div>
														<img class="direct-chat-img" src="<?= $foto ?>" alt="message user image">
														<div class="direct-chat-text">
															<?= $row->message ?>
														</div>
													</div>
													<?php
												}
											} else {
												?>
												<h5 class="py-2 mb-0 fs16 text-center w-100 fw600 bg-aliceblue fc-primary"><i class="fa fa-info-circle"></i> Komentar belum tersedia</h5>
												<?php
											}
											?>
										</div>
									</div>
								</div>
								<!-- <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_komentar" '); ?>
								<hr class="hr-dash">
								<div class="form-group row">
									<div class="col-sm-2">
										<label>Isi Komentar</label>
									</div>
									<div class="col-sm-8">
										<input type="hidden" name="rekomendasi_satker_id" value="<?= $id ?>">
										<textarea type="text" class="form-control" id="komentar" name="komentar" placeholder="Komentar" rows="2"></textarea>
									</div>
									<div class="col-sm-2">
										<button id="save-komentar" type="button" class="btn btn-default btn-sm" title="Kirim Komentar" style="width: 100%;">Kirim Komentar <i class="ion-android-send"></i></button>
									</div>
								</div>
								<?php echo form_close() ?> -->
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-12">
				<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;

	function get_komentar_detail(tindaklanjut_id)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/eksternal/get_komentar_detail/'+btoa(tindaklanjut_id),
			dataType: 'html',
			success: function(data) {
				$('#space-komentar-detail-'+tindaklanjut_id).html(data);
			}
		});
	}

	$(document).ready(function() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		// oTable = $("#kk1").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": true,
		// 	"autoWidth": false,
		// 	"fixedHeader": true,
		// 	"bPaginate": false,
		// 	"buttons": [
		// 	'copyHtml5',
		// 	],
		// });

		// oTable = $("#kk2").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": true,
		// 	"autoWidth": false,
		// 	"fixedHeader": true,
		// 	"bPaginate": false,
		// 	"buttons": [
		// 	'copyHtml5',
		// 	],
		// });

		$('.select2').select2();

		$('.swalDefaultSuccess').click(function() {
			Toast.fire({
				icon: 'success',
				title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
			})
		});

		$('.accordian-body').on('show.bs.collapse', function() {
			$(this).closest("table")
			.find(".collapse.in")
			.not(this)
		});

		$('body').on('click', '.manage-lampiran-verifikator', function() {
			var tindaklanjut_id = $(this).attr('id').split(':')[0];
			var lampiran_id = $(this).attr('id').split(':')[1];
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_upload_verifikator/<?= base64_encode($id) ?>/' + btoa(tindaklanjut_id) + '/' + btoa(lampiran_id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('#eselon').on('change', function() {
			var esselon_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/tlhp/eksternal/get_satker') ?>",
				dataType: "json",
				data: {
					esselon_id: esselon_id
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$('#satker').html(html);
				},
			});
		});

		$('#save-komentar').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				type: 'post',
				url: '<?php echo site_url('/tlhp/eksternal/save_komentar_add/') ?>',
				data: $('#form_komentar').serialize(),
				dataType: 'json',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(dt) {
					$.unblockUI();
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
					$('#komentar').val('');
					$('#komentar').focus();
					if (dt.status == 'success') {
						location.reload();
					}
				}
			});
		});

		$('.save-komentar-tl').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$.ajax({
				type: 'post',
				url: '<?php echo site_url('/tlhp/eksternal/save_komentar_detail_add/') ?>',
				data: $('#form_komentar_tl_'+id).serialize(),
				dataType: 'json',
				beforeSend: function() {
					$('#komentar-tl-loading-'+id).show();
				},
				success: function(dt) {
					setTimeout(function() {
						$('#komentar-tl-loading-'+id).hide();
						$('#komentar-tl-'+id).focus();
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						if (dt.status == 'success') {
							get_komentar_detail(id);
							$('#komentar-tl-'+id).val('');
						}
					}, 500);
				}
			});
		});

		$('#show-itjen').bind('click', function(e) {
			e.preventDefault();
			$('#space-itjen').show();
			$('#hide-itjen').show();
			$('#show-itjen').hide();
		});

		$('#hide-itjen').bind('click', function(e) {
			e.preventDefault();
			$('#space-itjen').hide();
			$('#hide-itjen').hide();
			$('#show-itjen').show();
		});

		$('#show-bpk').bind('click', function(e) {
			e.preventDefault();
			$('#space-bpk').show();
			$('#hide-bpk').show();
			$('#show-bpk').hide();
		});

		$('#hide-bpk').bind('click', function(e) {
			e.preventDefault();
			$('#space-bpk').hide();
			$('#hide-bpk').hide();
			$('#show-bpk').show();
		});

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_add/<?= base64_encode($id) ?>");
		});

		$('.action-add-renaksi').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/rencana_aksi_add/<?=base64_encode($id)?>',
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.action-edit-renaksi').bind('click', function(e) {
			e.preventDefault();
			var rencana_aksi_id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/rencana_aksi_add/<?=base64_encode($id)?>/'+btoa(rencana_aksi_id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.action-delete-renaksi').bind('click', function(e) {
			e.preventDefault();
			var rencana_aksi_id = $(this).attr('id');
			var setuju = confirm('Apakah anda yakin akan menghapus rencana aksi ini?');
			if (setuju == true) {
				window.location.replace("<?php echo site_url(); ?>tlhp/eksternal/rencana_aksi_delete/<?= base64_encode($id) ?>/"+btoa(rencana_aksi_id));
			}
		});

		$('.action-tambah-kk').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/rekomendasi_kertas_kerja_add/<?=base64_encode($id)?>',
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.action-edit-kk').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/rekomendasi_kertas_kerja_add/<?=base64_encode($id)?>/'+btoa(id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.action-tambah-kk-detail').bind('click', function(e) {
			e.preventDefault();
			var kertas_kerja_id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/rekomendasi_kertas_kerja_detail_add/<?=base64_encode($id)?>/'+btoa(kertas_kerja_id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.action-edit-kk-detail').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			var exID = id.split(":");
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/rekomendasi_kertas_kerja_detail_add/<?=base64_encode($id)?>/'+btoa(exID[0])+'/'+btoa(exID[1]),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.open-tl').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$("#tr-tl-"+id).trigger("click");
			$("#komentar-"+id+"-tab").trigger("click");
			$('html, body').animate({
				scrollTop: $("#tr-tl-"+id).offset().top
			}, 500);
		});

		<?php
		if ($tabs != '') {
			?>
			$("#tr-tl-<?=$tabs?>").trigger("click");
			$('html, body').animate({
				scrollTop: $("#tr-tl-<?=$tabs?>").offset().top
			}, 500);
			<?php
		}
		?>

		$('.action-download-lampiran-all').bind('click', function(e) {
			e.preventDefault();
			window.location.href = "<?php echo site_url(); ?>tlhp/eksternal/tindaklanjut_download_lampiran_all/<?= base64_encode($id) ?>";
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url(); ?>tlhp/eksternal/pemantauan");
		});
	});
</script>
