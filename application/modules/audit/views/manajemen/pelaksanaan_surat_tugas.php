<style type="text/css">
	.ui-datepicker-calendar thead th {
		padding: 0.25rem 0;
		text-align: center;
		font-size: 0.75rem;
		font-weight: 400;
		color: #78909C;
	}

	.ui-state-disabled {
		color: #546e7a;
	}

	.ui-datepicker-calendar tbody td {
		width: 2.5rem;
		line-height: 2rem;
		text-align: center;
		padding: 0;
	}

	.ui-datepicker-calendar tbody td a {
		display: block;
		border-radius: 0.25rem;
		line-height: 2rem;
		transition: 0.3s all;
		color: #ffc107;
		font-weight: 700;
		font-size: 0.875rem;
		text-decoration: none;
	}

	.ui-datepicker-calendar tbody td a:hover {
		background-color: #E0F2F1;
	}

	.ui-datepicker-calendar tbody td a.ui-state-active {
		background-color: #009688;
		color: white;
	}

	.ui-datepicker-header a.ui-corner-all {
		cursor: pointer;
		position: absolute;
		top: 0;
		width: 2rem;
		height: 2rem;
		margin: 0.5rem;
		border-radius: 0.25rem;
		transition: 0.3s all;
	}

	.ui-datepicker-header a.ui-corner-all:hover {
		background-color: #ECEFF1;
	}

	.ui-datepicker-header a.ui-datepicker-prev {
		left: 0;
		background: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMyIgdmlld0JveD0iMCAwIDEzIDEzIj48cGF0aCBmaWxsPSIjNDI0NzcwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjI4OCA2LjI5NkwzLjIwMiAyLjIxYS43MS43MSAwIDAgMSAuMDA3LS45OTljLjI4LS4yOC43MjUtLjI4Ljk5OS0uMDA3TDguODAzIDUuOGEuNjk1LjY5NSAwIDAgMSAuMjAyLjQ5Ni42OTUuNjk1IDAgMCAxLS4yMDIuNDk3bC00LjU5NSA0LjU5NWEuNzA0LjcwNCAwIDAgMS0xLS4wMDcuNzEuNzEgMCAwIDEtLjAwNi0uOTk5bDQuMDg2LTQuMDg2eiIvPjwvc3ZnPg==");
		background-repeat: no-repeat;
		background-size: 0.5rem;
		background-position: 50%;
		transform: rotate(180deg);
	}

	.ui-datepicker-header a.ui-datepicker-next {
		right: 0;
		background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMyIgdmlld0JveD0iMCAwIDEzIDEzIj48cGF0aCBmaWxsPSIjNDI0NzcwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjI4OCA2LjI5NkwzLjIwMiAyLjIxYS43MS43MSAwIDAgMSAuMDA3LS45OTljLjI4LS4yOC43MjUtLjI4Ljk5OS0uMDA3TDguODAzIDUuOGEuNjk1LjY5NSAwIDAgMSAuMjAyLjQ5Ni42OTUuNjk1IDAgMCAxLS4yMDIuNDk3bC00LjU5NSA0LjU5NWEuNzA0LjcwNCAwIDAgMS0xLS4wMDcuNzEuNzEgMCAwIDEtLjAwNi0uOTk5bDQuMDg2LTQuMDg2eiIvPjwvc3ZnPg==');
		background-repeat: no-repeat;
		background-size: 10px;
		background-position: 50%;
	}

	.ui-datepicker-header a>span {
		display: none;
	}

	.ui-datepicker-title {
		text-align: center;
		line-height: 2rem;
		margin-bottom: 0.25rem;
		font-size: 0.875rem;
		font-weight: 500;
		padding-bottom: 0.25rem;
	}

	.ui-datepicker-week-col {
		color: #78909C;
		font-weight: 400;
		font-size: 0.75rem;
	}

	.ui-datepicker select.ui-datepicker-month,
	.ui-datepicker select.ui-datepicker-year {
		width: 39%;
	}

	#ui-datepicker-div {
		display: none;
		background-color: #fff;
		border: 1px solid #ccc;
		box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.1);
		margin-top: 0.25rem;
		border-radius: 0.5rem;
		padding: 0.5rem;
	}

	.lha {
		font-family: Arial, Helvetica, sans-serif;
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm;
		margin: 1cm auto;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}

	.table_risk {
		width: 100%;
		font-size: 8pt;
	}

	:-webkit-any(article, aside, nav, section) :-webkit-any(article, aside, nav, section) h1 {
		font-size: 1.17em;
		margin-block-start: 1em;
		margin-block-end: 1em;
	}

	.width_3_quarter {
		width: 95%;
		margin-right: 0;
	}

	.module {
		border: 1px solid #9BA0AF;
		width: 95%;
		margin: 3%;
		-webkit-border-radius: 5px;
		-moz-border-radius: 5px;
		border-radius: 5px;
		background: #ffffff;
	}

	.table_risk th {
		border: 1px #ccc solid;
		height: 34px;
		background: #F5F3BA;
	}

	th {
		display: table-cell;
		vertical-align: inherit;
		font-weight: bold;
		text-align: -internal-center;
	}

	dl,
	ol,
	ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}

	ol li {
		padding-left: 10px;
	}

	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
</style>
<?php
function tanggal_indo($tanggal, $cetak_hari = false)
{
	$hari = array(
		1 =>    'Senin',
		'Selasa',
		'Rabu',
		'Kamis',
		'Jumat',
		'Sabtu',
		'Minggu'
	);

	$bulan = array(
		1 =>   'Januari',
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
	$tgl_indo = $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];

	if ($cetak_hari) {
		$num = date('N', strtotime($tanggal));
		return $hari[$num] . ', ' . $tgl_indo;
	}
	return $tgl_indo;
}

if ($surat_tugas->status == 2 || $surat_tugas->status == 1) {
	$spt_final = true;
} else {
	$spt_final = false;
}

if ($surat_tugas->tanggal == '') {
	$tanggal_spt = date('Y-m-d');
	$tanggal_ro  = date('Y-m-d');
} else {
	$tanggal_spt = $surat_tugas->tanggal;
	$tanggal_ro  = $surat_tugas->tanggal_ro;
}

if ($header->format_st == 1) {
	$background_1  = 'background: #ffc107';
	$fontcolor_1   = 'color: white';
	$background_2  = '';
	$fontcolor_2   = '';
	$background_3  = '';
	$fontcolor_3   = '';
	$background_4  = '';
	$fontcolor_4   = '';
	$background_5  = '';
	$fontcolor_5   = '';
} else if ($header->format_st == 2) {
	$background_1  = '';
	$fontcolor_1   = '';
	$background_2  = 'background: #ffc107';
	$fontcolor_2   = 'color: white';
	$background_3  = '';
	$fontcolor_3   = '';
	$background_4  = '';
	$fontcolor_4   = '';
	$background_5  = '';
	$fontcolor_5   = '';
} else if ($header->format_st == 3) {
	$background_1  = '';
	$fontcolor_1   = '';
	$background_2  = '';
	$fontcolor_2   = '';
	$background_3  = 'background: #ffc107';
	$fontcolor_3   = 'color: white';
	$background_4  = '';
	$fontcolor_4   = '';
	$background_5  = '';
	$fontcolor_5   = '';
} else if ($header->format_st == 4) {
	$background_1  = '';
	$fontcolor_1   = '';
	$background_2  = '';
	$fontcolor_2   = '';
	$background_3  = '';
	$fontcolor_3   = '';
	$background_4  = 'background: #ffc107';
	$fontcolor_4   = 'color: white';
	$background_5  = '';
	$fontcolor_5   = '';
} else {
	$background_1  = '';
	$fontcolor_1   = '';
	$background_2  = '';
	$fontcolor_2   = '';
	$background_3  = '';
	$fontcolor_3   = '';
	$background_4  = '';
	$fontcolor_4   = '';
	$background_5  = 'background: #ffc107';
	$fontcolor_5   = 'color: white';
}

$no_lampiran = 0;
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?= $toolbar_title ?></h3>
						<div class="card-tools">
							<div class="btn-group">
								<button type="button" class="btn btn-default btn-sm"><i class="ion-clipboard"></i> Format Surat Tugas</button>
								<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
									<span class="sr-only">Toggle Dropdown</span>
									<div class="dropdown-menu" role="menu">
										<a class="dropdown-item format-st-1" title="Format Surat Tugas I" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;<?= $background_1 ?>;<?= $fontcolor_1 ?>"><i class="ion-clipboard" style="color: green;"></i> &nbsp;&nbsp;Format Surat Tugas I</a>
										<a class="dropdown-item format-st-2" title="Format Surat Tugas II" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;<?= $background_2 ?>;<?= $fontcolor_2 ?>"><i class="ion-clipboard" style="color: green;"></i> &nbsp;&nbsp;Format Surat Tugas II</a>
										<a class="dropdown-item format-st-3" title="Format Surat Tugas III" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;<?= $background_3 ?>;<?= $fontcolor_3 ?>"><i class="ion-clipboard" style="color: green;"></i> &nbsp;&nbsp;Format Surat Tugas III</a>
										<a class="dropdown-item format-st-5" title="Format Surat Tugas IV" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;<?= $background_5 ?>;<?= $fontcolor_5 ?>"><i class="ion-clipboard" style="color: green;"></i> &nbsp;&nbsp;Format Surat Tugas IV</a>
										<a class="dropdown-item format-st-4" title="Format Surat Tugas Lembur" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;<?= $background_4 ?>;<?= $fontcolor_4 ?>"><i class="ion-clipboard" style="color: green;"></i> &nbsp;&nbsp;Format Surat Tugas Lembur</a>
										<a class="dropdown-item format-st-6" title="Format Surat Tugas Belajar" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;<?= $background_6 ?>;<?= $fontcolor_6 ?>"><i class="ion-clipboard" style="color: green;"></i> &nbsp;&nbsp;Format Surat Tugas Belajar</a>
									</div>
								</button>
							</div>

							<div class="btn-group">
								<button type="button" class="btn btn-default btn-sm"><i class="ion-android-settings"></i> Action Surat Tugas</button>
								<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
									<span class="sr-only">Toggle Dropdown</span>
									<div class="dropdown-menu" role="menu">
										<?php
										if ($surat_tugas) {
										?>
											<a class="dropdown-item action-export-st-word" title="Export Word Surat Tugas" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="ion-code-download" style="color: green;"></i> &nbsp;Export Word Surat Tugas</a>
										<?php
										}
										?>
										<?php
										if ($this->auth->role_id() == 1) {
										?>
											<!-- <a class="dropdown-item action-export-st-pdf" title="Export PDF Surat Tugas" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="ion-code-download" style="color: green;"></i> &nbsp;Export PDF Surat Tugas</a> -->
										<?php
										}
										?>
										<a class="dropdown-item action-upload-st" title="Upload Surat Tugas" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-cloud-upload-outline" style="color: green;"></i> &nbsp;Upload Surat Tugas</a>
										<a class="dropdown-item action-manage-rundown" title="Manage Susunan Acara" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="ion-clipboard" style="color: green;"></i> &nbsp;&nbsp;Manage Susunan Acara</a>
										<?php
										if ($header->format_st != 3) {
										?>
											<a class="dropdown-item action-mapping-urutan-peserta" title="Mapping Ruangan Peserta" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="ion-ios-people-outline" style="color: green;"></i> &nbsp;Mapping Ruangan Peserta</a>
										<?php
										}
										?>
										<a class="dropdown-item action-print-st" title="Cetak Surat Tugas" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-print" style="color: green;"></i> Cetak Surat Tugas</a>
										<?php
										if ($this->auth->user_id() == 582) {
										?>
											<a class="dropdown-item action-export-st-pdf" title="Export PDF Surat Tugas" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="ion-code-download" style="color: green;"></i> Export PDF Surat Tugas</a>
										<?php
										}
										?>
										<?php
										if ($this->auth->user_id() == 1 || $user_auditor->status_pegawai == 'CPNS') {
										?>
											<a class="dropdown-item action-print-konfirmasi" title="Export PDF Konfirmasi Kehadiran" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="ion-code-download" style="color: green;"></i> Export PDF Konfirmasi Kehadiran</a>
										<?php
										}
										?>
									</div>
								</button>
							</div>
						</div>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_st" '); ?>
					<div class="card-body">
						<div class="card card-navy card-outline card-outline-tabs">
							<div class="card-header p-0 border-bottom-0">
								<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
									<?php
									if ($usulan_perencanaan) {
									?>
										<li class="nav-item">
											<a class="nav-link" id="st-perencanaan-tab" data-toggle="pill" href="#st-perencanaan" role="tab" aria-controls="st-perencanaan" aria-selected="false"><b><?= $header->kategori ?></b></a>
										</li>
									<?php
									}
									?>
									<li class="nav-item">
										<a class="nav-link active" id="st-digital-tab" data-toggle="pill" href="#st-digital" role="tab" aria-controls="st-digital" aria-selected="true"><b>Draft Surat Tugas</b></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="st-manual-tab" data-toggle="pill" href="#st-manual" role="tab" aria-controls="st-manual" aria-selected="false"><b>Surat Tugas Upload</b></a>
									</li>
								</ul>
							</div>
							<div class="card-body" style="padding: 10px;">
								<div class="tab-content" id="custom-tabs-four-tabContent">
									<?php
									if ($usulan_perencanaan) {
									?>
										<div class="tab-pane fade" id="st-perencanaan" role="tabpanel" aria-labelledby="st-perencanaan-tab">
											<table class="table table-striped table-sm" style="font-size: 14px;">
												<tr>
													<th width="20%">Kode</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->kode ?></td>
												</tr>
												<tr>
													<th width="20%">Tahun</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->tahun ?></td>
												</tr>
												<tr>
													<th width="20%">Unit Kerja</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->unit_kerja ?></td>
												</tr>
												<tr>
													<th width="20%">Bidang</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->unit_bidang ?></td>
												</tr>
												<tr>
													<th width="20%">Jenis</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->tipe_pengawasan ?></td>
												</tr>
												<tr>
													<th width="20%">Indikator PK</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->indikator_pk ?></td>
												</tr>
												<tr>
													<th width="20%">Kejadian Risiko</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->risiko_kejadian ?></td>
												</tr>
												<tr>
													<th width="20%">Penyebab Risiko</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->risiko_penyebab ?></td>
												</tr>
												<tr>
													<th width="20%">Penanganan Risiko</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->risiko_penanganan ?></td>
												</tr>
												<tr>
													<th width="20%">Rincian Output</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->rincian_output ?></td>
												</tr>
												<tr>
													<th width="20%">Indikator RO</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->indikator_ro ?></td>
												</tr>
												<tr>
													<th width="20%">Detail RO</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->detail_ro ?></td>
												</tr>
												<tr>
													<th width="20%">Sub Detail RO</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->sub_detail_ro ?></td>
												</tr>
												<tr>
													<th width="20%">Rincian / Tahapan</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->rincian_tahapan ?></td>
												</tr>
												<tr>
													<th width="20%">Tujuan</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->tujuan ?></td>
												</tr>
												<tr>
													<th width="20%">Anggaran</th>
													<td width="1%">:</td>
													<td><?= rupiah($usulan_perencanaan->anggaran_nominal) ?></td>
												</tr>
												<tr>
													<th width="20%">Rencana Mulai Penugasan</th>
													<td width="1%">:</td>
													<td><?= tanggal($usulan_perencanaan->start_date) ?> s/d <?= tanggal($usulan_perencanaan->end_date) ?></td>
												</tr>
												<tr>
													<th width="20%">Rencana Penerbitan Laporan</th>
													<td width="1%">:</td>
													<td><?= tanggal($usulan_perencanaan->start_date_laporan) ?> s/d <?= tanggal($usulan_perencanaan->end_date_laporan) ?></td>
												</tr>
											</table>
										</div>
									<?php
									}
									?>

									<div class="tab-pane fade active show" id="st-digital" role="tabpanel" aria-labelledby="st-digital-tab">
										<table align="center" width="100%" class="lha">
											<tr>
												<td style="display: initial;">
													<table align="center" width="100%">
														<tr>
															<td align="center">
																<?php
																if ($header->inspektorat_name == 'Sekretariat Inspektorat Jenderal') {
																?>
																	<img src="<?php echo base_url(); ?>uploads/kop_surat/<?= $header->kop_st ?>" style="width: 90%;">
																<?php
																} else if ($header->inspektorat_name == 'Inspektorat Jenderal') {
																?>
																	<img src="<?php echo base_url(); ?>uploads/kop_surat/<?= $header->kop_st ?>" style="width: 90%;">
																<?php
																} else if ($header->inspektorat_name == 'Inspektorat I') {
																?>
																	<img src="<?php echo base_url(); ?>uploads/kop_surat/<?= $header->kop_st ?>" style="width: 90%;">
																<?php
																} else if ($header->inspektorat_name == 'Inspektorat II') {
																?>
																	<img src="<?php echo base_url(); ?>uploads/kop_surat/<?= $header->kop_st ?>" style="width: 90%;">
																<?php
																} else if ($header->inspektorat_name == 'Inspektorat III') {
																?>
																	<img src="<?php echo base_url(); ?>uploads/kop_surat/<?= $header->kop_st ?>" style="width: 90%;">
																<?php
																} else if ($header->inspektorat_name == 'Inspektorat IV') {
																?>
																	<img src="<?php echo base_url(); ?>uploads/kop_surat/<?= $header->kop_st ?>" style="width: 90%;">
																<?php
																} else {
																?>
																	<img src="<?php echo base_url(); ?>uploads/kop_surat/<?= $header->kop_st ?>" style="width: 90%;">
																<?php
																}
																?>
															</td>
														</tr>
													</table>
													<table align="center" width="90%">
														<tr>
															<?php
															if ($header->format_st == 4) {
															?>
																<td colspan="7" align="center"><strong style="font-size: 14pt;"><u style="text-decoration: underline; text-decoration-thickness: 2px;">SURAT TUGAS LEMBUR</u></strong></td>
															<?php
															} else if ($header->format_st == 6) {
															?>
																<td colspan="7" align="center"><strong style="font-size: 14pt;"><u style="text-decoration: underline; text-decoration-thickness: 2px;">SURAT TUGAS BELAJAR</u></strong></td>
															<?php
															} else {
															?>
																<td colspan="7" align="center"><strong style="font-size: 14pt;"><u style="text-decoration: underline; text-decoration-thickness: 2px;">SURAT TUGAS</u></strong></td>
															<?php
															}
															?>
														</tr>
														<tr style="line-height: 5px;">
															<td colspan="7" align="center">Nomor :
																<?php
																if ($spt_final) {
																?>
																	<span><?= $surat_tugas->nomor ?></span>
																	<input type="hidden" name="nomor" value="<?= $surat_tugas->nomor ?>">
																<?php
																} else {
																?>
																	<input type="text" size="25" name="nomor" value="<?= $surat_tugas->nomor ?>" required>
																<?php
																}
																?>
															</td>
														</tr>
														<tr>
															<td colspan="7" align="center">&nbsp;</td>
														</tr>
														<?php
														if (trim($header->menimbang) != "") {
														?>
															<tr>
																<td width="5%">&nbsp;</td>
																<td valign="top" width="10%">Menimbang</td>
																<td align="center" valign="top" width="10%">:</td>
																<td colspan="4"><?= $header->menimbang ?></td>
																<td width="5%">&nbsp;</td>
															</tr>
															<tr style="line-height: 10px;">
																<td colspan="7" align="center">&nbsp;</td>
															</tr>
														<?php
														}
														?>
														<tr>
															<td width="5%">&nbsp;</td>
															<td valign="top" width="10%">Dasar</td>
															<td align="center" valign="top" width="10%">:</td>
															<td colspan="4"><?= $header->dasar ?></td>
															<td width="5%">&nbsp;</td>
														</tr>
														<tr style="line-height: 10px;">
															<td colspan="7" align="center">&nbsp;</td>
														</tr>
														<tr>
															<td colspan="7" align="center"><strong>MEMBERI TUGAS :</strong></td>
														</tr>
														<tr style="line-height: 10px;">
															<td colspan="7" align="center">&nbsp;</td>
														</tr>
														<?php
														$i = 0;
														$cek_count = $auditor->jumlah_auditor;
														if ($header->format_st == 3) {
															$cek_count_posisi = COUNT($auditor_posisi);
															$count_rowspan = $cek_count_posisi * 1;
															foreach ($auditor_posisi as $row_posisi) {
																$i++;
																$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
																$this->db->from("z_audit_internal_auditor a");
																$this->db->join("z_parameter_pengawasan_posisi b", "a.posisi_id = b.id", "LEFT");
																$this->db->join("z_manajemen_auditor c", "a.auditor_id = c.id", "LEFT");
																$this->db->join("z_audit_internal d", "a.internal_id = d.id", "LEFT");
																$this->db->where("a.internal_id", $internal_id);
																$this->db->where("a.posisi_id", $row_posisi->posisi_id);
																$this->db->where("a.deleted", 0);
																$this->db->where("d.deleted", 0);
																$this->db->order_by("c.nama");
																$auditor_pelaksana = $this->db->get()->result();
																foreach ($auditor_pelaksana as $row) {
																	if ($header->format_st_gelar == 1) {
																		$gelar_depan    = $row->gelar_depan . ' ';
																		$gelar_belakang = ' ' . $row->gelar_belakang;
																	}
																	$data['union'][$i][] = $gelar_depan . '' . $row->eksternal_nama . '' . $gelar_belakang;
																}
																$impNama = implode(", ", $data['union'][$i]);
														?>
																<tr style="font-family: 'Arial'">
																	<?php
																	if ($i == '1') {
																	?>
																		<td rowspan="<?= $count_rowspan ?>">&nbsp;</td>
																		<td valign="top" rowspan="<?= $count_rowspan ?>">Kepada</td>
																		<td align="center" valign="top" rowspan="<?= $count_rowspan ?>">:</td>
																	<?php
																	}
																	?>
																	<td valign="top" width="20%"><?= $row_posisi->posisi_name ?></td>
																	<td valign="top" width="2%">:</td>
																	<td width="31%"><?= $impNama ?></td>
																</tr>
																<?php
															}
														} else if ($header->format_st == 44) {
															if ($cek_count <= 3) {
																$count_rowspan = $cek_count * 1;
																foreach ($auditor_result as $row_auditor) {
																	$i++;
																?>
																	<tr style="font-family: 'Arial'">
																		<?php
																		if ($i == '1') {
																		?>
																			<td rowspan="<?= $count_rowspan ?>">&nbsp;</td>
																			<td valign="top" rowspan="<?= $count_rowspan ?>">Kepada</td>
																			<td align="center" valign="top" rowspan="<?= $count_rowspan ?>">:</td>
																		<?php
																		}
																		?>
																		<td width="2%" valign="top"><?= $i ?>. </td>
																		<td width="53%" colspan="3" valign="top"><?php if ($header->format_st_gelar == 1) {
																														echo $row_auditor->gelar_depan . ' ';
																													} ?><?= $row_auditor->eksternal_nama ?><?php if ($header->format_st_gelar == 1) {
																																								echo ' ' . $row_auditor->gelar_belakang;
																																							} ?></td>
																	</tr>
																<?php
																}
															} else {
																?>
																<tr>
																	<td>&nbsp;</td>
																	<td>Kepada</td>
																	<td align="center">:</td>
																	<td colspan="3">
																		<?php
																		if ($header->format_st == 5) {
																			echo "(Daftar Nama Sesuai Dengan Lampiran)";
																		} else {
																			echo "(daftar terlampir)";
																		}
																		?>
																	</td>

																</tr>
																<?php
															}
														} else {
															if ($cek_count <= 3) {
																if ($header->format_st != 5) {
																	$count_rowspan = $cek_count * 4;
																} else {
																	$count_rowspan = $cek_count * 3;
																}
																foreach ($auditor_result as $row_auditor) {
																	$i++;
																?>
																	<tr style="font-family: 'Arial'">
																		<?php
																		if ($i == '1') {
																		?>
																			<td rowspan="<?= $count_rowspan ?>">&nbsp;</td>
																			<td valign="top" rowspan="<?= $count_rowspan ?>">Kepada</td>
																			<td align="center" valign="top" rowspan="<?= $count_rowspan ?>">:</td>
																		<?php
																		}
																		?>
																		<?php
																		if ($header->format_st != 5) {
																		?>
																			<td width="2%" valign="top" rowspan="4"><?= $i ?>. </td>
																		<?php
																		} else {
																		?>
																			<td width="2%" valign="top" rowspan="3"><?= $i ?>. </td>
																		<?php
																		}
																		?>
																		<td valign="top" width="20%">Nama</td>
																		<td valign="top" width="2%">:</td>
																		<td valign="top" width="31%"><?php if ($header->format_st_gelar == 1) {
																											echo $row_auditor->gelar_depan . ' ';
																										} ?><?= $row_auditor->eksternal_nama ?><?php if ($header->format_st_gelar == 1) {
																																					echo ' ' . $row_auditor->gelar_belakang;
																																				} ?></td>
																	</tr>
																	<tr>
																		<td valign="top" bgcolor="<?= $warna ?>">NIP</td>
																		<td valign="top">:</td>
																		<td valign="top">
																			<?php
																			$cek_nip = strlen($row_auditor->eksternal_nip);
																			if ($cek_nip == 18) {
																				echo $row_auditor->eksternal_nip;
																			} else {
																				echo "-";
																			}
																			?>
																		</td>
																	</tr>
																	<!-- <?php
																			if ($header->format_st != 5) {
																			?> -->
																	<tr>
																		<td valign="top" bgcolor="<?= $warna ?>">Pangkat Gol. / Ruang</td>
																		<td valign="top">:</td>
																		<td valign="top"><?= $row_auditor->eksternal_panggol ?></td>
																	</tr>
																	<!-- <?php
																			}
																			?> -->
																	<tr>
																		<td valign="top" bgcolor="<?= $warna ?>">Jabatan</td>
																		<td valign="top">:</td>
																		<td valign="top">
																			<?php
																			if (preg_match("/Tanpa Jabatan/i", $row_auditor->eksternal_jabatan)) {
																				echo "-";
																			} else {
																				if ($header->tipe_id == 5) {
																					echo $row_auditor->eksternal_jabatan;
																				} else {
																					if ($row_auditor->posisi_name != '') {
																			?>
																						<?= $row_auditor->eksternal_jabatan ?>
																			<?php
																					} else {
																						echo $row_auditor->eksternal_jabatan;
																					}
																				}
																			}

																			if ($header->format_st_peran == 1) {
																				if ($row_auditor->posisi_name != 'Tanpa Peran') {
																					echo "(" . $row_auditor->posisi_name . ")";
																				}
																			}
																			?>
																		</td>
																	</tr>
																<?php
																}
															} else {
																?>
																<tr>
																	<td>&nbsp;</td>
																	<td>Kepada</td>
																	<td align="center">:</td>
																	<td colspan="3">
																		<?php
																		if ($header->format_st == 5) {
																			echo "(Daftar Nama Sesuai Dengan Lampiran)";
																		} else {
																			echo "(daftar terlampir)";
																		}
																		?>
																	</td>
																</tr>
														<?php
															}
														}
														?>
														<tr>
															<td>&nbsp;</td>
															<td valign="top">Untuk</td>
															<td align="center" valign="top">:</td>
															<td colspan="4" valign="top"><?= $header->tugas ?></td>
														</tr>
														<tr style="line-height: 10px;">
															<td colspan="7" align="center">&nbsp;</td>
														</tr>
														<tr>
															<td>&nbsp;</td>
															<td valign="top" colspan="6">Demikian Surat Tugas ini dibuat untuk dilaksanakan dengan seksama dan penuh tanggung jawab.</td>
														</tr>
													</table>
													<br>
													<table align="center" width="90%">
														<tr>
															<td width="5%">&nbsp;</td>
															<td width="40%">&nbsp;</td>
															<td align="center">
																<?php
																if ($spt_final) {
																	$jabatan = $surat_tugas->auditor_jabatan_ttd;
																?>
																	<?php
																	if ($surat_tugas->status == 2) {
																		if ($surat_tugas->ttd_img == '0') {
																	?>
																			<center>Jakarta, <?= tanggal2($surat_tugas->tanggal) ?></center>
																			<table style="display: -webkit-inline-box;">
																				<tr>
																					<td>
																						<img src="https://ptbst.id/qrcode/index.php?data=<?php echo $surat_tugas->auditor_nip_ttd ?>" width="90px" height="90px">
																					</td>
																				</tr>
																			</table>
																			<table style="border: 1px solid #a0a0a0;font-size: 12px;display: inline-block;width: auto;margin-bottom: 6px;">
																				<tr>
																					<td rowspan="3">
																						<img src="<?php echo base_url(); ?>icon_tte.png" style="width: 32px;height: 32px;">
																					</td>
																				</tr>
																				<tr style="font-weight: 600;">
																					<td>&nbsp;</td>
																					<td>&nbsp;</td>
																					<td>
																						Ditandatangani secara elektronik oleh:
																						<br>
																						<?= strtoupper($jabatan) ?>
																					</td>
																				</tr>
																				<tr style="font-weight: 600;">
																					<td>&nbsp;</td>
																					<td>&nbsp;</td>
																					<td>
																						<?php
																						echo $surat_tugas->auditor_gelar_depan_ttd . " " . $surat_tugas->auditor_nama_ttd . " " . $surat_tugas->auditor_gelar_belakang_ttd;
																						?>
																					</td>
																				</tr>
																			</table>
																			<br>
																		<?php
																		} else {
																		?>
																			<center>Jakarta, <?= tanggal2($surat_tugas->tanggal) ?></center>
																			<center><?= $surat_tugas->auditor_jabatan_ttd ?></center>
																			<center>
																				<img src="<?php echo base_url(); ?>uploads/ttd/<?= $surat_tugas->ttd_img ?>">
																			</center>
																			<center><?= $surat_tugas->auditor_nama_ttd ?></center>
																		<?php
																		}
																	} else {
																		?>
																		<center>Jakarta, <?= tanggal2($surat_tugas->tanggal) ?></center>
																		<br>
																		<br>
																		<br>
																		<br>
																	<?php
																		if ($header->format_st != 5) {
																			echo "<center>" . $surat_tugas->auditor_gelar_depan_ttd . " " . $surat_tugas->auditor_nama_ttd . " " . $surat_tugas->auditor_gelar_belakang_ttd . "</center>";
																		}
																	}
																	echo "<input type='hidden' name='ttd_id' value='" . $surat_tugas->auditor_id_ttd . ";" . $surat_tugas->auditor_jabatan_ttd . "'>";
																	echo "<input type='hidden' name='tanggal_spt' value='" . $surat_tugas->tanggal . "'>";
																	?>
																<?php
																} else {
																?>
																	Jakarta, <input type="text" size="10" name="tanggal_spt" id="tanggal_spt" value="<?= $tanggal_spt ?>">
																	<?= form_dropdown('auditor_id_ttd', $list_auditor_ttd, set_value('auditor_id_ttd', isset($default['auditor_id_ttd']) ? $default['auditor_id_ttd'] : $surat_tugas->auditor_id_ttd), '', "id='auditor_id_ttd' class='form-control form-control-sm w-50 text-center' style='width: 100%;font-size: 14px;' required") ?>
																	<br>
																	<br>
																	<br>
																	<input type="text" class="form-control form-control-sm w-75" name="auditor_jabatan_ttd" id="auditor_jabatan_ttd" value="<?= $surat_tugas->auditor_jabatan_ttd ?>" placeholder="Jabatan Pejabat TTD" required>
																<?php
																}
																?>
															</td>
														</tr>
														<tr>
															<td width="5%">&nbsp;</td>
															<td colspan="2">
																<?php
																if ($surat_tugas->tembusan == "") {
																	$tembusan = "";
																} else {
																	$tembusan = $surat_tugas->tembusan;
																}

																if ($spt_final) {
																	if ($tembusan != "") {
																		echo "Tembusan :<br>";
																		$cek_tem = explode(";", $tembusan);
																		$cek_count_lam = count($cek_tem);
																		$notem = 0;
																		for ($x = 0; $x < $cek_count_lam; $x++) {
																			$notem++;
																			if ($cek_count_lam > 1) {
																				echo $notem . ". " . trim($cek_tem[$x]) . "<br>";
																			} else {
																				echo trim($cek_tem[$x]) . "<br>";
																			}
																		}
																	}
																	echo "<input type='hidden' name='tembusan' value='" . $tembusan . "'>";
																} else {
																	echo "Tembusan :<br>";
																?>
																	<input type="text" class="cmb_risk" name="tembusan" size="50" value="<?= $tembusan ?>"><br>
																	<b style="color: red;">*</b>gunakan titik koma (;) sebagai pemisah
																<?php
																}
																?>
															</td>
														</tr>
													</table>
												</td>
											</tr>
										</table>

										<?php
										if ($header->format_st == 1 || $header->format_st == 2 || $header->format_st == 4 || $header->format_st == 5 || $header->format_st == 6 || $header->format_st == 7) {
											if ($room) {
												$jumlah_room = COUNT($room);
												$no_room 	 = 0;
												foreach ($room as $row_room) {
													$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
													$this->db->from("z_audit_internal_auditor a");
													$this->db->join("z_parameter_pengawasan_posisi b", "a.posisi_id = b.id", "LEFT");
													$this->db->join("z_manajemen_auditor c", "a.auditor_id = c.id", "LEFT");
													$this->db->join("z_audit_internal d", "a.internal_id = d.id", "LEFT");
													$this->db->where("a.internal_id", $internal_id);
													$this->db->where("a.internal_schedule_room_id", $row_room->id);
													$this->db->where("a.deleted", 0);
													$this->db->order_by("a.sort_order");
													$this->db->order_by("a.id");
													$auditor_room = $this->db->get()->result();
													if ($auditor_room) {
														$no_room++;
														$no_lampiran++;
										?>
														<table align="center" width="100%" class="lha">
															<tr>
																<td style="display: initial;">
																	<table style="width: 90%; padding: 0; margin:0;" border="0" cellspacing="0" cellpadding="0">
																		<tbody>
																			<tr>
																				<td>
																					<div style="margin-left: 62%;">
																						Lampiran
																						<?php if ($room_schedule) {
																						?>
																							<?php if ($no_lampiran == 1) {
																								echo "I";
																							} else if ($no_lampiran == 2) {
																								echo "II";
																							} else if ($no_lampiran == 3) {
																								echo "III";
																							} else if ($no_lampiran == 4) {
																								echo "IV";
																							} else if ($no_lampiran == 5) {
																								echo "V";
																							} ?>
																						<?php
																						}
																						?>
																						Surat Tugas Kolektif<br />
																						Nomor : <?= $surat_tugas->nomor ?><br />
																						<?php if ($header->format_st == 7) { ?>
																							Tanggal : <?= tanggal2($surat_tugas->tanggal) ?>
																						<?php } ?>
																					</div>
																				</td>
																			</tr>
																		</tbody>
																	</table>

																	<br />
																	<center>Daftar Peserta <?= $row_room->nama ?></center>
																	<center><?= $row_room->pembahasan ?></center>
																	<br />
																	<table style="margin: 0px 20px 0px 60px;width: 85%;" border="1" cellspacing="0" cellpadding="0">
																		<tbody>
																			<?php
																			if ($header->format_st == 1) {
																			?>
																				<tr>
																					<td align="center" style="padding: 2px;">No</td>
																					<td align="center" style="padding: 2px;">Nama</td>
																					<td align="center" style="padding: 2px;">NIP</td>
																					<td align="center" style="padding: 2px;">Jabatan</td>
																				</tr>
																			<?php
																			} else {
																			?>
																				<tr>
																					<td align="center" style="padding: 2px;">No</td>
																					<td align="center" style="padding: 2px;">Nama</td>
																					<td align="center" style="padding: 2px;">NIP</td>
																					<?php
																					if ($header->format_st != 5) {
																					?>
																						<td align="center" style="padding: 2px;">Pangkat Gol./Ruang</td>
																					<?php
																					}
																					?>
																					<td align="center" style="padding: 2px;">Jabatan</td>
																				</tr>
																			<?php
																			}
																			?>

																			<?php
																			$no = 0;
																			foreach ($auditor_room as $row_auditor) {
																				$no++;
																			?>
																				<?php
																				if ($header->format_st == 1) {
																				?>
																					<tr>
																						<td style="padding: 2px;" align="center"><?= $no ?></td>
																						<?php
																						if ($row_auditor->kategori == 'EKSTERNAL') {
																						?>
																							<td style="padding: 2px;"><?= $row_auditor->eksternal_nama ?></td>
																							<td style="padding: 2px;" align="center"><?php if ($row_auditor->eksternal_nip == '') {
																																			echo '-';
																																		} else {
																																			echo $row_auditor->eksternal_nip;
																																		} ?></td>
																							<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_jabatan ?> (<?= $row_auditor->eksternal_instansi ?>)</td>
																						<?php
																						} else {
																						?>
																							<td style="padding: 2px;" width="30%"><?php if ($header->format_st_gelar == 1) {
																																		echo $row_auditor->gelar_depan . ' ';
																																	} ?><?= $row_auditor->eksternal_nama ?><?php if ($header->format_st_gelar == 1) {
																																												echo ' ' . $row_auditor->gelar_belakang;
																																											} ?></td>
																							<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_nip ?></td>
																							<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_jabatan ?></td>
																						<?php
																						}
																						?>
																					</tr>
																				<?php
																				} else {
																				?>
																					<tr>
																						<td style="padding: 2px;" align="center"><?= $no ?></td>
																						<?php
																						if ($row_auditor->kategori == 'EKSTERNAL') {
																						?>
																							<td style="padding: 2px;"><?= $row_auditor->eksternal_nama ?></td>
																							<td style="padding: 2px;" align="center"><?php if ($row_auditor->eksternal_nip == '') {
																																			echo '-';
																																		} else {
																																			echo $row_auditor->eksternal_nip;
																																		} ?></td>
																							<?php
																							if ($header->format_st != 5) {
																							?>
																								<td style="padding: 2px;" align="center"><?php if ($row_auditor->eksternal_panggol == '') {
																																				echo '-';
																																			} else {
																																				echo $row_auditor->eksternal_panggol;
																																			} ?></td>
																							<?php
																							}
																							?>
																							<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_jabatan ?> (<?= $row_auditor->eksternal_instansi ?>)
																								<?php if ($header->format_st_peran == 1) {
																									if ($row_auditor->posisi_name != 'Tanpa Peran') {
																										echo "(" . $row_auditor->posisi_name . ")";
																									}
																								} ?>
																							</td>
																						<?php
																						} else {
																						?>
																							<td style="padding: 2px;" width="30%"><?php if ($header->format_st_gelar == 1) {
																																		echo $row_auditor->gelar_depan . ' ';
																																	} ?><?= $row_auditor->eksternal_nama ?><?php if ($header->format_st_gelar == 1) {
																																												echo ' ' . $row_auditor->gelar_belakang;
																																											} ?></td>
																							<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_nip ?></td>
																							<?php
																							if ($header->format_st != 5) {
																							?>
																								<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_panggol ?></td>
																							<?php
																							}
																							?>
																							<td style="padding: 2px;" align="center">
																								<?= $row_auditor->eksternal_jabatan ?>
																								<?php if ($header->format_st_peran == 1) {
																									if ($row_auditor->posisi_name != 'Tanpa Peran') {
																										echo "(" . $row_auditor->posisi_name . ")";
																									}
																								} ?>
																							</td>
																						<?php
																						}
																						?>
																					</tr>
																				<?php
																				}
																				?>
																			<?php
																			}
																			?>
																		</tbody>
																	</table>
																	<br />
																</td>
															</tr>
															<?php
															if ($header->format_st == 7) {
																echo '<tr>';
																echo '<td>';
															?>
																<table align="center" width="90%">
																	<tr>
																		<td width="5%">&nbsp;</td>
																		<td width="40%">&nbsp;</td>
																		<td align="center">
																			<?php
																			if ($spt_final) {
																				$jabatan = $surat_tugas->auditor_jabatan_ttd;
																			?>
																				<?php
																				if ($surat_tugas->status == 2) {
																					if ($surat_tugas->ttd_img == '0') {
																				?>
																						<table style="border: 1px solid #a0a0a0;font-size: 12px;display: inline-block;width: auto;margin-bottom: 6px;" class="px-2">
																							<tr>
																								<td rowspan="3">
																									<img src="<?php echo base_url(); ?>icon_tte.png" style="width: 32px;height: 32px;">
																								</td>
																							</tr>
																							<tr style="font-weight: 600;">
																								<td>&nbsp;</td>
																								<td>&nbsp;</td>
																								<td>
																									Ditandatangani secara elektronik oleh:
																									<br>
																									<?= strtoupper($jabatan) ?>
																								</td>
																							</tr>
																							<tr style="font-weight: 600;">
																								<td>&nbsp;</td>
																								<td>&nbsp;</td>
																								<td>
																									<?php
																									echo $surat_tugas->auditor_gelar_depan_ttd . " " . $surat_tugas->auditor_nama_ttd . " " . $surat_tugas->auditor_gelar_belakang_ttd;
																									?>
																								</td>
																							</tr>
																						</table>
																						<br>
																					<?php
																					} else {
																					?>
																						<center><?= $surat_tugas->auditor_jabatan_ttd ?></center>
																						<center>
																							<img src="<?php echo base_url(); ?>uploads/ttd/<?= $surat_tugas->ttd_img ?>">
																						</center>
																						<center><?= $surat_tugas->auditor_nama_ttd ?></center>
																						<br>
																					<?php
																					}
																				} else {
																					?>
																					<br>
																					<br>
																					<br>
																					<br>
																				<?php
																				}
																			} else {
																				?>
																				<br>
																				<br>
																				<br>
																				<br>
																			<?php
																			}
																			?>
																		</td>
																	</tr>
																</table>
															<?php
																echo '</td>';
																echo '</tr>';
															}
															?>
														</table>
										<?php
													}
												}
											}
										}
										?>

										<?php
										if ($header->format_st == 1 || $header->format_st == 2 || $header->format_st == 4 || $header->format_st == 5 || $header->format_st == 6 || $header->format_st == 7) {
											if ($auditor_result && $cek_count > 3) {
												$no_lampiran++;
										?>
												<table align="center" width="100%" class="lha">
													<tr>
														<td style="display: initial;">
															<table style="width: 90%; padding: 0; margin:0;" border="0" cellspacing="0" cellpadding="0">
																<tbody>
																	<tr>
																		<td>
																			<div style="margin-left: 62%;">
																				Lampiran
																				<?php if ($room_schedule) {
																				?>
																					<?php if ($no_lampiran == 1) {
																						echo "I";
																					} else if ($no_lampiran == 2) {
																						echo "II";
																					} else if ($no_lampiran == 3) {
																						echo "III";
																					} else if ($no_lampiran == 4) {
																						echo "IV";
																					} else if ($no_lampiran == 5) {
																						echo "V";
																					} ?>
																				<?php
																				}
																				?>
																				Surat Tugas Kolektif<br />
																				Nomor : <?= $surat_tugas->nomor ?><br />
																				<?php if ($header->format_st == 7) { ?>
																					Tanggal : <?= tanggal2($surat_tugas->tanggal) ?>
																				<?php } ?>
																			</div>
																		</td>
																	</tr>
																</tbody>
															</table>
															<br />
															<table style="margin: 0px 20px 0px 60px;width: 85%;" border="1" cellspacing="0" cellpadding="0">
																<tbody>
																	<?php
																	if ($header->format_st == 1) {
																	?>
																		<tr>
																			<td align="center" style="padding: 2px;">No</td>
																			<td align="center" style="padding: 2px;">Nama</td>
																			<td align="center" style="padding: 2px;">NIP</td>
																			<td align="center" style="padding: 2px;">Jabatan</td>
																		</tr>
																	<?php
																	} else {
																	?>
																		<tr>
																			<td align="center" style="padding: 2px;">No</td>
																			<td align="center" style="padding: 2px;">Nama</td>
																			<td align="center" style="padding: 2px;">NIP</td>
																			<?php
																			if ($header->format_st != 5) {
																			?>
																				<td align="center" style="padding: 2px;">Pangkat Gol./Ruang</td>
																			<?php
																			}
																			?>
																			<td align="center" style="padding: 2px;">Jabatan</td>
																		</tr>
																	<?php
																	}
																	?>
																	<?php
																	$no = 0;
																	foreach ($auditor_result as $row_auditor) {
																		$no++;
																	?>
																		<?php
																		if ($header->format_st == 1) {
																		?>
																			<tr>
																				<td style="padding: 2px;" align="center"><?= $no ?></td>
																				<?php
																				if ($row_auditor->kategori == 'EKSTERNAL') {
																				?>
																					<td style="padding: 2px;"><?= $row_auditor->eksternal_nama ?></td>
																					<td style="padding: 2px;" align="center"><?php if ($row_auditor->eksternal_nip == '') {
																																	echo '-';
																																} else {
																																	echo $row_auditor->eksternal_nip;
																																} ?></td>
																					<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_jabatan ?> (<?= $row_auditor->eksternal_instansi ?>)</td>
																				<?php
																				} else {
																				?>
																					<td style="padding: 2px;" width="30%"><?php if ($header->format_st_gelar == 1) {
																																echo $row_auditor->gelar_depan . ' ';
																															} ?><?= $row_auditor->eksternal_nama ?><?php if ($header->format_st_gelar == 1) {
																																										echo ' ' . $row_auditor->gelar_belakang;
																																									} ?></td>
																					<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_nip ?></td>
																					<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_jabatan ?></td>
																				<?php
																				}
																				?>
																			</tr>
																		<?php
																		} else {
																		?>
																			<tr>
																				<td style="padding: 2px;" align="center"><?= $no ?></td>
																				<?php
																				if ($row_auditor->kategori == 'EKSTERNAL') {
																				?>
																					<td style="padding: 2px;"><?= $row_auditor->eksternal_nama ?></td>
																					<td style="padding: 2px;" align="center"><?php if ($row_auditor->eksternal_nip == '') {
																																	echo '-';
																																} else {
																																	echo $row_auditor->eksternal_nip;
																																} ?></td>
																					<?php
																					if ($header->format_st != 5) {
																					?>
																						<td style="padding: 2px;" align="center"><?php if ($row_auditor->eksternal_panggol == '') {
																																		echo '-';
																																	} else {
																																		echo $row_auditor->eksternal_panggol;
																																	} ?></td>
																					<?php
																					}
																					?>
																					<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_jabatan ?> (<?= $row_auditor->eksternal_instansi ?>)
																						<?php if ($header->format_st_peran == 1) {
																							if ($row_auditor->posisi_name != 'Tanpa Peran') {
																								echo "(" . $row_auditor->posisi_name . ")";
																							}
																						} ?>
																					</td>
																				<?php
																				} else {
																				?>
																					<td style="padding: 2px;" width="30%"><?php if ($header->format_st_gelar == 1) {
																																echo $row_auditor->gelar_depan . ' ';
																															} ?><?= $row_auditor->eksternal_nama ?><?php if ($header->format_st_gelar == 1) {
																																										echo ' ' . $row_auditor->gelar_belakang;
																																									} ?></td>
																					<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_nip ?></td>
																					<?php
																					if ($header->format_st != 5) {
																					?>
																						<td style="padding: 2px;" align="center"><?= $row_auditor->eksternal_panggol ?></td>
																					<?php
																					}
																					?>
																					<td style="padding: 2px;" align="center">
																						<?= $row_auditor->eksternal_jabatan ?>
																						<?php if ($header->format_st_peran == 1) {
																							if ($row_auditor->posisi_name != 'Tanpa Peran') {
																								echo "(" . $row_auditor->posisi_name . ")";
																							}
																						} ?>
																					</td>
																				<?php
																				}
																				?>
																			</tr>
																		<?php
																		}
																		?>
																	<?php
																	}
																	?>
																</tbody>
															</table>
														</td>
													</tr>
													<?php
													if ($header->format_st == 7) {
														echo '<tr>';
														echo '<td>';
													?>
														<table align="center" width="90%">
															<tr>
																<td width="5%">&nbsp;</td>
																<td width="40%">&nbsp;</td>
																<td align="center">
																	<?php
																	if ($spt_final) {
																		$jabatan = $surat_tugas->auditor_jabatan_ttd;
																	?>
																		<?php
																		if ($surat_tugas->status == 2) {
																			if ($surat_tugas->ttd_img == '0') {
																		?>
																				<table style="border: 1px solid #a0a0a0;font-size: 12px;display: inline-block;width: auto;margin-bottom: 6px;" class="px-2">
																					<tr>
																						<td rowspan="3">
																							<img src="<?php echo base_url(); ?>icon_tte.png" style="width: 32px;height: 32px;">
																						</td>
																					</tr>
																					<tr style="font-weight: 600;">
																						<td>&nbsp;</td>
																						<td>&nbsp;</td>
																						<td>
																							Ditandatangani secara elektronik oleh:
																							<br>
																							<?= strtoupper($jabatan) ?>
																						</td>
																					</tr>
																					<tr style="font-weight: 600;">
																						<td>&nbsp;</td>
																						<td>&nbsp;</td>
																						<td>
																							<?php
																							echo $surat_tugas->auditor_gelar_depan_ttd . " " . $surat_tugas->auditor_nama_ttd . " " . $surat_tugas->auditor_gelar_belakang_ttd;
																							?>
																						</td>
																					</tr>
																				</table>
																				<br>
																			<?php
																			} else {
																			?>
																				<center><?= $surat_tugas->auditor_jabatan_ttd ?></center>
																				<center>
																					<img src="<?php echo base_url(); ?>uploads/ttd/<?= $surat_tugas->ttd_img ?>">
																				</center>
																				<center><?= $surat_tugas->auditor_nama_ttd ?></center>
																				<br>
																			<?php
																			}
																		} else {
																			?>
																			<br>
																			<br>
																			<br>
																			<br>
																		<?php
																		}
																	} else {
																		?>
																		<br>
																		<br>
																		<br>
																		<br>
																	<?php
																	}
																	?>
																</td>
															</tr>
														</table>
													<?php
														echo '</td>';
														echo '</tr>';
													}
													?>
												</table>
										<?php
											}
										}
										?>

										<?php
										if ($room_schedule) {
											$no_lampiran++;
										?>
											<table align="center" width="100%" class="lha">
												<tr>
													<td style="display: initial;">
														<table style="width: 90%; padding: 0; margin:0;" border="0" cellspacing="0" cellpadding="0">
															<tbody>
																<tr>
																	<td>
																		<div style="margin-left: 62%;">
																			Lampiran
																			<?php if ($auditor_result && $cek_count > 3) {
																			?>
																				<?php if ($no_lampiran == 1) {
																					echo "I";
																				} else if ($no_lampiran == 2) {
																					echo "II";
																				} else if ($no_lampiran == 3) {
																					echo "III";
																				} else if ($no_lampiran == 4) {
																					echo "IV";
																				} else if ($no_lampiran == 5) {
																					echo "V";
																				} ?>
																			<?php
																			}
																			?>
																			Surat Tugas Kolektif<br />
																			Nomor : <?= $surat_tugas->nomor ?><br />
																			<?php if ($header->format_st == 7) { ?>
																				Tanggal : <?= tanggal2($surat_tugas->tanggal) ?>
																			<?php } ?>
																		</div>
																	</td>
																</tr>
															</tbody>
														</table>
														<?php
														foreach ($room_schedule as $row_room) {
															$this->db->select("*", false);
															$this->db->from("z_audit_internal_schedule_detail");
															$this->db->where("internal_id", $internal_id);
															$this->db->where("internal_schedule_room_id", $row_room->id);
															$this->db->where("deleted", 0);
															$this->db->order_by("tanggal");
															$this->db->order_by("waktu");
															$schedule = $this->db->get()->result();

															$this->db->select("*", false);
															$this->db->from("z_audit_internal_schedule_detail");
															$this->db->where("internal_id", $internal_id);
															$this->db->where("internal_schedule_room_id", $row_room->id);
															$this->db->where("deleted", 0);
															$this->db->group_by("tanggal");
															$schedule2 = $this->db->get()->result();
															if ($schedule) {
														?>
																<br />
																<?php
																if ($row_room->nama != '') {
																?>
																	<center>Jadwal Acara <?= $row_room->nama ?></center>
																<?php
																} else {
																?>
																	<center>Jadwal Acara</center>
																<?php
																}
																?>
																<center style="margin: 0px 20px 0px 60px;width: 85%;"><?= $row_room->pembahasan ?></center>
																<br />
																<table style="margin: 0px 20px 0px 60px;width: 85%;" border="1" cellspacing="0" cellpadding="0">
																	<tbody>
																		<tr>
																			<td align="center" style="padding: 2px;">No</td>
																			<td align="center" style="padding: 2px;">Waktu</td>
																			<td align="center" style="padding: 2px;">Acara</td>
																			<td align="center" style="padding: 2px;">Pembicara</td>
																		</tr>
																		<?php
																		$no = 0;
																		$schedule_date = '';
																		foreach ($schedule as $row_schedule) {
																			$no++;
																			if (COUNT($schedule2) > 1) {
																				if ($schedule_date != $row_schedule->tanggal) {
																		?>
																					<tr>
																						<td style="padding: 2px;" align="center" colspan="4"><?= tanggal_indo(date('Y-m-d', strtotime($row_schedule->tanggal)), true); ?></td>
																					</tr>
																			<?php
																				}
																			}
																			?>
																			<tr>
																				<td style="padding: 2px;" align="center"><?= $no ?></td>
																				<td style="padding: 2px;" align="center" width="20%"><?= $row_schedule->waktu ?></td>
																				<td style="padding: 2px;" align="center" width="40%"><?= $row_schedule->acara ?></td>
																				<td style="padding: 2px;" align="center" width="35%">
																					<?php
																					if ($row_schedule->pembicara != '') {
																						echo $row_schedule->pembicara;
																					} else {
																						echo "Peserta";
																					}
																					?>
																				</td>
																			</tr>
																		<?php
																			$schedule_date = $row_schedule->tanggal;
																		}
																		?>
																	</tbody>
																</table>
																<br />
														<?php
															}
														}
														?>
													</td>
												</tr>
											</table>
										<?php
										}
										?>
									</div>
									<div class="tab-pane fade" id="st-manual" role="tabpanel" aria-labelledby="st-manual-tab">
										<?php
										if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') {
										?>
											<div class="alert alert-danger alert-dismissible" style="background: #ff7368;">
												<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
												<h6 class="m-0" style="font-weight: 800;"><i class="icon fa fa-ban"></i> Surat Tugas Upload belum tersedia</h6>
											</div>
										<?php
										} else {
										?>
											<embed src="<?= base_url() . 'uploads/lampiran/' . $surat_tugas->file_pendukung ?>" type="application/pdf" height="1200px" width="990" />
										<?php
										}
										?>
									</div>
								</div>
							</div>
						</div>

						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-lg-12 col-sm-12">
								<div id="body-komentar"></div>
							</div>
						</div>

						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-2">
								<label>Isi Komentar</label>
							</div>
							<div class="col-sm-8">
								<textarea type="text" class="form-control" id="komentar" name="komentar" placeholder="Komentar" rows="2"></textarea>
							</div>
							<div class="col-sm-2">
								<button id="save-komentar" type="button" class="btn btn-default btn-sm" title="Kirim Komentar" style="width: 100%;">Kirim Komentar <i class="ion-android-send"></i></button>
							</div>
						</div>

						<?php
						if ($header->start_date == $header->end_date) {
							$waktu_pelaksanaan = tanggal2($header->start_date);
						} else {
							$waktu_pelaksanaan = tanggal2($header->start_date) . " s/d " . tanggal2($header->end_date);
						}

						if ($surat_tugas->status == 0) {
							$status_st = 'Draft ST';
						} else if ($surat_tugas->status == 1) {
							$status_st = 'Butuh Approval';
						} else if ($surat_tugas->status == 2) {
							$status_st = 'Telah Disetujui';
						} else if ($surat_tugas->status == 3) {
							$status_st = 'Telah Ditolak';
						} else if ($surat_tugas->status == 4) {
							$status_st = 'Sedang Direvisi';
						} else {
							$status_st = '-';
						}
						$link_st    = site_url() . 'api/api/surat_tugas/' . base64_encode($internal_id);
						$invitation = "";
						$invitation .= "*Job Alert!*\n";

						$invitation .= "*Nomor ST* : " . $surat_tugas->nomor . "\n";
						$invitation .= "*Penanggungjawab Penugasan* : " . $header->inspektorat_name . "\n";
						$invitation .= "*Pelaksana* : (Daftar Nama Terlampir)\n";
						$invitation .= "*Waktu Pelaksanaan* : " . $waktu_pelaksanaan . "\n";
						$invitation .= "*Link ST* : " . $link_st . "\n";
						$invitation .= "*Status* : " . $status_st . "";
						?>
						<textarea class="form-control" id="myInvitation" rows="5" style="position: fixed;"><?= $invitation ?></textarea>
						<input type="hidden" class="form-control" name="internal_id" value="<?= $internal_id ?>">
						<input type="hidden" class="form-control" name="sender_id" value="<?= $header->created_by ?>">
						<input type="hidden" class="form-control" name="id" value="<?= $surat_tugas->id ?>">
						<?php
						if ($surat_tugas->status == 0 || $surat_tugas->status == 3 || $surat_tugas->status == 4) {
						?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<?php
								if ($this->auth->role_id() == 7 || $this->auth->role_id() == 1 || $this->auth->role_id() == 8 || $this->auth->role_id() == 3 || $this->auth->role_id() == 5 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 21 || $this->auth->role_id() == 39) {
								?>
									<div class="col-sm-3">
										<button type="button" id="back" class="btn btn-sm btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
									</div>
									<div class="col-sm-3">
										<button type="button" id="ubah_st" class="btn btn-sm btn-warning" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-edit"></i> Ubah ST</button>
									</div>
									<div class="col-sm-3">
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-sm btn-block bg-gradient-navy" name="simpan" value="submit" style="width: 100%;">Simpan <i class="fa fa-check"></i></button>
									</div>
									<div class="col-sm-3">
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-sm btn-block bg-gradient-navy" name="simpan_ajukan" value="submit" style="width: 100%;">Simpan dan Ajukan <i class="fa fa-arrow-right"></i></button>
									</div>
								<?php
								} else {
								?>
									<div class="col-sm-12">
										<div class="alert alert-danger alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<h5><i class="icon fas fa-info"></i> Need Submission</h5>
											Surat Tugas ini belum diajukan atau masih dalam proses revisi, silahkan koordinasikan dengan bagian terkait untuk segera ditindaklanjuti. Terimakasih.
										</div>
										<button type="button" id="back" class="btn btn-sm btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
									</div>
								<?php
								}
								?>
							</div>
						<?php
						} else if ($surat_tugas->status == 1) {
						?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row" style="justify-content: center;">
								<?php
								if ($surat_tugas->auditor_id_ttd == $user_auditor->id || $this->auth->role_id() == 1) {
								?>
									<div class="col-sm-3">
										<button type="button" id="back" class="btn btn-sm btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
									</div>
									<div class="col-sm-3">
										<button type="button" id="ubah_st" class="btn btn-sm btn-warning" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-edit"></i> Ubah ST</button>
									</div>
									<div class="col-sm-3">
										<button type="submit" onclick="return confirm('Apakah anda yakin surat tugas akan di tolak?')" class="btn btn-sm btn-danger" name="tolak" value="submit" style="width: 100%;">Tolak Pengajuan <i class="fa fa-times"></i></button>
									</div>
									<div class="col-sm-3">
										<button type="submit" onclick="return confirm('Apakah anda yakin surat tugas akan di setujui?')" class="btn btn-sm btn-success" name="setujui" value="submit" style="width: 100%;">Setujui <i class="fa fa-check"></i></button>
									</div>
								<?php
								} else {
								?>
									<div class="col-sm-12">
										<div class="row">
											<div class="col-sm-12">
												<div class="alert alert-danger alert-dismissible">
													<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
													<h5><i class="icon fas fa-info"></i> Need Approval</h5>
													Surat Tugas ini membutuhkan persetujuan dari <b><?= $surat_tugas->auditor_gelar_depan_ttd . " " . $surat_tugas->auditor_nama_ttd . " " . $surat_tugas->auditor_gelar_belakang_ttd ?></b> selaku <?= $surat_tugas->auditor_jabatan_ttd ?>. Terimakasih.
												</div>
											</div>
											<?php
											if ($this->auth->role_id() == 7 || $this->auth->role_id() == 1 || $this->auth->role_id() == 8 || $this->auth->role_id() == 3 || $this->auth->role_id() == 5 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 39) {
											?>
												<div class="col-sm-6">
													<button type="button" id="back" class="btn btn-sm btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
												</div>
												<div class="col-sm-6">
													<button type="button" id="ubah_st" class="btn btn-sm btn-warning" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-edit"></i> Ubah ST</button>
												</div>
											<?php
											} else {
											?>
												<div class="col-sm-12">
													<button type="button" id="back" class="btn btn-sm btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
												</div>
											<?php
											}
											?>
										</div>

									</div>
								<?php
								}
								?>
							</div>
						<?php
						} else if ($surat_tugas->status == 2) {
						?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row" style="justify-content: center;">
								<!-- <div class="col-sm-3">
									<button type="button" id="back" class="btn btn-sm btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
								</div> -->
								<div class="col-sm-3">
									<button type="button" onclick="copyClipboard()" class="btn btn-sm btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fas fa-envelope"></i> Copy Invitation</button>
								</div>
								<?php
								if ($surat_tugas->lock == 1) {
									if ($this->auth->role_id() == 1 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 5 || $this->auth->role_id() == 7 || $this->auth->role_id() == 8 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 39) {
								?>
										<div class="col-sm-3">
											<button type="submit" onclick="return confirm('Apakah anda yakin surat tugas akan di unlock?')" class="btn btn-sm btn-danger" name="unlock" value="submit" style="width: 100%;background-image: -webkit-linear-gradient(top,#35dcae,#02959c);border-color: #0fa7a0;color: white;font-weight: 800;">Unlock ST <i class="fa fa-lock"></i></button>
										</div>
								<?php
									}
								}
								?>
								<div class="col-sm-3">
									<button type="button" id="cetak_spt" class="btn btn-sm btn-secondary" style="width: 100%;border-color: #f48027;font-weight: 800;color: #ffffff;background-image: -webkit-linear-gradient(top,#ffc822,#f47b28);">Cetak ST <i class="fa fa-print"></i></button>
								</div>
								<?php
								if ($cek_spd) {
								?>
									<div class="col-sm-3">
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-sm btn-block bg-gradient-navy" name="simpan_ajukan_spd" value="submit" style="width: 100%;">Ajukan SPD <i class="fa fa-arrow-right"></i></button>
									</div>
								<?php
								}
								?>
							</div>
						<?php
						} else {
						?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<div class="col-sm-12">
									<button type="button" id="back" class="btn btn-sm btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
								</div>
							</div>
						<?php
						}
						?>
					</div>
					<?php echo form_close() ?>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	function copyClipboard() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var copyText = document.getElementById("myInvitation");
		/* Select the text field */
		copyText.select();
		copyText.setSelectionRange(0, 99999); /* For mobile devices */
		/* Copy the text inside the text field */
		document.execCommand("copy");
		/* Alert the copied text */
		Toast.fire({
			icon: 'info',
			title: 'Invitation Has Been Copied!'
		});
	}
	$(document).ready(function() {
		$('.select2').select2();

		$("#tanggal_ro").datepicker({
			dateFormat: 'yy-mm-dd',
			nextText: "",
			prevText: "",
			changeYear: true,
			changeMonth: true,
		});

		$('input[name="tanggal_spt"]').daterangepicker({
			singleDatePicker: true,
			showDropdowns: true,
			locale: {
				format: 'YYYY-MM-DD'
			}
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('#save-komentar').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				type: 'post',
				url: '<?php echo site_url('/audit/manajemen/save_komentar_surat_tugas/') ?>',
				data: $('#form_st').serialize(),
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
				}
			});
		});

		setInterval(function() {
			var pengajuan_id = '<?= base64_encode($internal_id) ?>';
			var tentang = '<?= base64_encode("SURAT TUGAS PENGAWASAN") ?>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('audit/approval/perencanaan_komentar') ?>" + "/" + pengajuan_id + "/" + tentang,
				dataType: "html",
				success: function(response_body) {
					$("#body-komentar").html(response_body);
				}
			});
		}, 2000);

		$('.action-export-st-word').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_surat_tugas_export/<?= base64_encode($internal_id) ?>", "_blank");
		});

		$('.action-export-st-pdf').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_surat_tugas_pdf/<?= base64_encode($internal_id) ?>", "_blank");
		});

		$('.action-print-konfirmasi').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_konfirmasi_pdf/<?= base64_encode($internal_id) ?>", "_blank");
		});

		$('.action-print-st').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_surat_tugas_cetak/<?= base64_encode($internal_id) ?>", "_blank");
		});

		$('#cetak_spt').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_surat_tugas_cetak/<?= base64_encode($internal_id) ?>", "_blank");
		});

		$('.format-st-1').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin akan merubah Format Surat Tugas?');
			if (setuju == true) {
				changeFormatST(1);
			}
		});

		$('.format-st-2').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin akan merubah Format Surat Tugas?');
			if (setuju == true) {
				changeFormatST(2);
			}
		});

		$('.format-st-3').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin akan merubah Format Surat Tugas?');
			if (setuju == true) {
				changeFormatST(3);
			}
		});

		$('.format-st-4').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin akan merubah Format Surat Tugas?');
			if (setuju == true) {
				changeFormatST(4);
			}
		});

		$('.format-st-5').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin akan merubah Format Surat Tugas?');
			if (setuju == true) {
				changeFormatST(5);
			}
		});

		$('.format-st-6').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin akan merubah Format Surat Tugas?');
			if (setuju == true) {
				changeFormatST(6);
			}
		});

		$('body').on('change', '#auditor_id_ttd', function() {
			var auditor_id = $(this).val();
			$.ajax({
				type: 'post',
				url: '<?php echo site_url('/audit/manajemen/get_data_pegawai') ?>',
				data: {
					auditor_id: auditor_id
				},
				dataType: 'json',
				success: function(dt) {
					if (dt.status == 'success') {
						$('#auditor_jabatan_ttd').val(dt.result['jabatan'])
					} else {
						$('#auditor_jabatan_ttd').val('')
					}
				}
			});
		});

		function changeFormatST(nomor) {
			$.ajax({
				type: 'post',
				url: '<?php echo site_url('/audit/manajemen/change_format_st') ?>',
				data: {
					internal_id: <?= $internal_id ?>,
					format_st: nomor
				},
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
					if (dt.status == 'success') {
						location.reload();
					}
				}
			});
		}

		$('.action-upload-st').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url(); ?>audit/manajemen/pelaksanaan_surat_tugas_upload/<?= base64_encode($internal_id) ?>/<?= base64_encode($surat_tugas->id) ?>',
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

		$('.action-manage-rundown').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url(); ?>audit/manajemen/pelaksanaan_rundown_acara/<?= base64_encode($internal_id) ?>',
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

		$('.action-mapping-peserta').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url(); ?>audit/manajemen/pelaksanaan_mapping_peserta/<?= base64_encode($internal_id) ?>',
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

		$('.action-mapping-urutan-peserta').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_mapping_peserta_urutan/<?= base64_encode($internal_id) ?>");
		});

		$('#ubah_st').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url(); ?>audit/manajemen/pelaksanaan_step1_add/<?= base64_encode($header->id) ?>");
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url(); ?>audit/manajemen/pelaksanaan");
		});
	});
</script>