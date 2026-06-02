<style type="text/css">
	.lha-st {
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
	}

	.bg-empty {
		background: #ffdce9;
	}

	.bg-aliceblue {
		background: aliceblue;
	}

	.products-list>.item {
		padding: 0;
		margin-bottom: 0.75rem;
	}

	.products-list .product-img {
		float: left;
	}

	.products-list .product-title {
		color: #172b4d;
		font-weight: 800;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}

	.products-list .product-info {
		margin-left: 130px;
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
		background: rgba(9, 30, 66, .04);
		margin-right: 15px;
		font-family: sans-serif;
	}

	.lha-st dl,
	.lha-st ol,
	.lha-st ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}

	.lha-st li {
		padding-left: 5px;
	}

	.lha-st p {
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

if ($surat_tugas->tanggal_ro == '') {
	$tanggal_spt = date('Y-m-d');
	$tanggal_ro  = date('Y-m-d');
} else {
	$tanggal_spt = $surat_tugas->tanggal;
	$tanggal_ro  = $surat_tugas->tanggal_ro;
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs16 ffRoboto"><i class="fa fa-angle-double-right"></i> <?= $toolbar_title ?> | <b><?= $surat_tugas->nomor ?></b></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body p-0">
				<div class="form-group row mb-0">
					<div class="col-lg-12">
						<div class="card card-navy card-outline card-outline-tabs shadow-none mb-0">
							<div class="card-header p-0 border-bottom-0 ffRoboto fs14">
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
										<a class="nav-link active" id="dokumen-st-tab" data-toggle="pill" href="#dokumen-st" role="tab" aria-controls="dokumen-st" aria-selected="true"><b>Surat Tugas</b></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="dokumen-st-upload-tab" data-toggle="pill" href="#dokumen-st-upload" role="tab" aria-controls="dokumen-st-upload" aria-selected="false"><b>Surat Tugas Upload <?php if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') {
																																																								} else {
																																																									echo '(1)';
																																																								} ?></b></a>
									</li>
									<?php
									if ($header->survey == 1) {
									?>
										<li class="nav-item">
											<a class="nav-link" id="survey-tab" data-toggle="pill" href="#survey" role="tab" aria-controls="survey" aria-selected="false"><b>Share Survey</b></a>
										</li>
									<?php
									}
									?>
									<li class="nav-item">
										<a class="nav-link" id="dokumen-laporan-tab" data-toggle="pill" href="#dokumen-laporan" role="tab" aria-controls="dokumen-laporan" aria-selected="false"><b>Laporan Final <?php if ($lampiran) {
																																																						echo '(' . COUNT($lampiran) . ')';
																																																					} ?></b></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="draft-dokumen-laporan-tab" data-toggle="pill" href="#draft-dokumen-laporan" role="tab" aria-controls="draft-dokumen-laporan" aria-selected="false"><b>Draft Laporan <?php if ($draft_lampiran) {
																																																										echo '(' . COUNT($draft_lampiran) . ')';
																																																									} ?></b></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="notula-tab" data-toggle="pill" href="#notula" role="tab" aria-controls="notula" aria-selected="false"><b>Notula <?php if ($file_notula) {
																																													echo '(' . COUNT($file_notula) . ')';
																																												} ?></b></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="undangan-tab" data-toggle="pill" href="#undangan" role="tab" aria-controls="undangan" aria-selected="false"><b>Undangan <?php if ($file_undangan) {
																																															echo '(' . COUNT($file_undangan) . ')';
																																														} ?></b></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="dokumen-narsum-tab" data-toggle="pill" href="#dokumen-narsum" role="tab" aria-controls="dokumen-narsum" aria-selected="false"><b>Data Dukung Narsum <?php if ($file_narsum) {
																																																						echo '(' . COUNT($file_narsum) . ')';
																																																					} ?></b></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="dokumen-absensi-tab" data-toggle="pill" href="#dokumen-absensi" role="tab" aria-controls="dokumen-absensi" aria-selected="false"><b>Daftar Hadir <?php if ($file_absensi) {
																																																						echo '(' . COUNT($file_absensi) . ')';
																																																					} ?></b></a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="file-pendukung-tab" data-toggle="pill" href="#file-pendukung" role="tab" aria-controls="file-pendukung" aria-selected="false"><b>Pendukung Lainnya <?php if ($file_pendukung) {
																																																						echo '(' . COUNT($file_pendukung) . ')';
																																																					} ?></b></a>
									</li>
									<?php
									if ($serah_terima) {
									?>
										<li class="nav-item">
											<a class="nav-link" id="bukti-serahterima-tab" data-toggle="pill" href="#bukti-serahterima" role="tab" aria-controls="bukti-serahterima" aria-selected="false"><b>Bukti Serah Terima <?php if ($serah_terima) {
																																																										echo '(' . COUNT($serah_terima) . ')';
																																																									} ?></b></a>
										</li>
									<?php
									}
									?>
								</ul>
							</div>
							<div class="card-body p-0" style="overflow: auto;">
								<div class="tab-content" id="custom-tabs-four-tabContent">
									<?php
									if ($usulan_perencanaan) {
									?>
										<div class="p-3 tab-pane fade" id="st-perencanaan" role="tabpanel" aria-labelledby="st-perencanaan-tab">
											<table class="table table-sm mb-0 fs14 ffRoboto">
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
													<th width="20%">Detail RO / Komponen</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->detail_ro ?></td>
												</tr>
												<tr>
													<th width="20%">Sub Detail RO / Sub Komponen</th>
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
													<th width="20%">Output / Produk / Hasil</th>
													<td width="1%">:</td>
													<td><?= $usulan_perencanaan->output ?></td>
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

									<div class="tab-pane fade active show" id="dokumen-st" role="tabpanel" aria-labelledby="dokumen-st-tab">
										<div class="row">
											<div class="col-sm-12 mt-3 text-center ffRoboto">
												<button type="button" id="btn-ics" data-title="<?php if ($surat_tugas->nomor != '') {
																									echo $surat_tugas->nomor . ' - ';
																								} ?><?= trim($header->judul) ?>" data-start="<?= $header->start_date ?> <?= $header->start_time ?>" data-end="<?= $header->end_date ?> <?= $header->end_time ?>" data-location="<?= $lokasi_st[0]->lokasi_detail ?>" class="btn btn-sm fs14 btn-default generate-ics" style="display:none;">📅 Tambahkan ke Kalender</button>
												<button type="button" id="btn-gcal" data-title="<?php if ($surat_tugas->nomor != '') {
																									echo $surat_tugas->nomor . ' - ';
																								} ?><?= trim($header->judul) ?>" data-start="<?= $header->start_date ?> <?= $header->start_time ?>" data-end="<?= $header->end_date ?> <?= $header->end_time ?>" data-location="<?= $lokasi_st[0]->lokasi_detail ?>" class="btn btn-sm fs14 btn-default generate-gcalendar" style="display:none;">➕ Tambahkan ke Google Calendar</button>
											</div>
										</div>
										<table align="center" width="100%" class="lha-st mt-3">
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
																	<span><?= $surat_tugas->nomor ?></span>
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
																	$this->db->select("COUNT(*)", false);
																	$this->db->from("z_audit_internal_auditor a");
																	$this->db->join("z_audit_internal b", "a.internal_id = b.id");
																	$this->db->join("z_audit_internal_surat_tugas c", "a.internal_id = c.internal_id");
																	$this->db->where("a.start_date BETWEEN '$row_auditor->start_date' AND '$row_auditor->end_date'");
																	$this->db->where("a.deleted", 0);
																	$this->db->where("b.status !=", 1);
																	$cek_double_date_auditor = $this->db->get()->row();

																	if ($cek_double_date_auditor) {
																		$warna = "";
																	} else {
																		$warna = "";
																	}
																?>
																	<tr>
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
																	<?php
																	if ($header->format_st != 5) {
																	?>
																		<tr>
																			<td valign="top" bgcolor="<?= $warna ?>">Pangkat Gol. / Ruang</td>
																			<td valign="top">:</td>
																			<td valign="top"><?= $row_auditor->eksternal_panggol ?></td>
																		</tr>
																	<?php
																	}
																	?>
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
														<?php
														if ($header->format_st == 8) {
														?>
															<tr>
																<td>&nbsp;</td>
																<td valign="top" colspan="6">Terima kasih telah membantu kami dalam menjaga integritas. Demikian Surat Tugas ini dibuat untuk dilaksanakan dengan seksama dan penuh tanggung jawab.</td>
															</tr>
														<?php
														} else {
														?>
															<tr>
																<td>&nbsp;</td>
																<td valign="top" colspan="6">Demikian Surat Tugas ini dibuat untuk dilaksanakan dengan seksama dan penuh tanggung jawab.</td>
															</tr>
														<?php
														}
														?>
													</table>
													<br>
													<table align="center" width="90%">
														<tr>
															<td width="5%">&nbsp;</td>
															<td width="40%">&nbsp;</td>
															<td>
																<?php
																if ($spt_final) {
																	$jabatan = $surat_tugas->auditor_jabatan_ttd;
																?>
																	<?php
																	if ($surat_tugas->status == 2) {
																		if ($surat_tugas->ttd_img == '0') {
																	?>
																			<center>Jakarta, <?= tanggal2($surat_tugas->tanggal) ?></center>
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
																						echo $surat_tugas->auditor_nama_ttd;
																						?>.
																					</td>
																				</tr>
																			</table>
																			<br>
																		<?php
																		} else {
																		?>
																			<center>Jakarta, <?= tanggal2($surat_tugas->tanggal) ?></center>
																			<center><?= $surat_tugas->auditor_jabatan_ttd ?>,</center>
																			<center>
																				<img src="<?php echo base_url(); ?>uploads/ttd/<?= $surat_tugas->ttd_img ?>">
																			</center>
																			<center><?= $surat_tugas->auditor_nama_ttd ?>.</center>
																		<?php
																		}
																	} else {
																		?>
																		<center>Jakarta, <?= tanggal2($surat_tugas->tanggal) ?></center>
																		<center><?= $surat_tugas->auditor_jabatan_ttd ?>,</center>
																		<br>
																		<br>
																		<br>
																		<br>
																	<?php
																		if ($header->format_st != 5) {
																			echo "<center>" . $surat_tugas->auditor_nama_ttd . ".</center>";
																		}
																	}
																	?>
																<?php
																} else {
																?>
																	<center>Jakarta, <?= tanggal2($surat_tugas->tanggal) ?></center>
																	<center><?= $surat_tugas->auditor_jabatan_ttd ?>,</center>
																	<br>
																	<br>
																	<br>
																	<br>
																	<center><?= $surat_tugas->auditor_nama_ttd ?>.</center>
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

																if ($tembusan != "") {
																	echo "Tembusan:<br>";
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
																?>
															</td>
														</tr>
													</table>
												</td>
											</tr>
										</table>

										<?php
										if ($header->format_st == 1 || $header->format_st == 2 || $header->format_st == 4 || $header->format_st == 5 || $header->format_st == 6 || $header->format_st == 7 || $header->format_st == 8) {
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
														<table align="center" width="100%" class="lha-st">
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
																						Nomor: <?= $surat_tugas->nomor ?><br />
																						<?php if ($header->format_st == 7 || $header->format_st == 8) { ?>
																							Tanggal: <?= tanggal2($surat_tugas->tanggal) ?>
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
																	<table style="margin: 0px 20px 0px 25px;width: 94%;" border="1" cellspacing="0" cellpadding="0">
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
																										echo $surat_tugas->auditor_nama_ttd;
																										?>.
																									</td>
																								</tr>
																							</table>
																							<br>
																						<?php
																						} else {
																						?>
																							<center><?= $surat_tugas->auditor_jabatan_ttd ?>,</center>
																							<center>
																								<img src="<?php echo base_url(); ?>uploads/ttd/<?= $surat_tugas->ttd_img ?>">
																							</center>
																							<center><?= $surat_tugas->auditor_nama_ttd ?>.</center>
																							<br>
																						<?php
																						}
																					} else {
																						?>
																						<center><?= $surat_tugas->auditor_jabatan_ttd ?>,</center>
																						<br>
																						<br>
																						<br>
																						<br>
																						<center><?= $surat_tugas->auditor_nama_ttd ?>.</center>
																					<?php
																					}
																				} else {
																					?>
																					<center><?= $surat_tugas->auditor_jabatan_ttd ?>,</center>
																					<br>
																					<br>
																					<br>
																					<br>
																					<center><?= $surat_tugas->auditor_nama_ttd ?>.</center>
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
													}
												}
											}
										}
										?>

										<?php
										if ($header->format_st == 1 || $header->format_st == 2 || $header->format_st == 4 || $header->format_st == 5 || $header->format_st == 6 || $header->format_st == 7 || $header->format_st == 8) {
											if ($auditor_result && $cek_count > 3) {
												$no_lampiran++;
										?>
												<table align="center" width="100%" class="lha-st">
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
																				Nomor: <?= $surat_tugas->nomor ?><br />
																				<?php if ($header->format_st == 7 || $header->format_st == 8) { ?>
																					Tanggal: <?= tanggal2($surat_tugas->tanggal) ?>
																				<?php } ?>
																			</div>
																		</td>
																	</tr>
																</tbody>
															</table>
															<br />
															<table style="margin: 0px 20px 0px 25px;width: 94%;" border="1" cellspacing="0" cellpadding="0">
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
															<br />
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
																								echo $surat_tugas->auditor_nama_ttd;
																								?>.
																							</td>
																						</tr>
																					</table>
																					<br>
																				<?php
																				} else {
																				?>
																					<center><?= $surat_tugas->auditor_jabatan_ttd ?>,</center>
																					<center>
																						<img src="<?php echo base_url(); ?>uploads/ttd/<?= $surat_tugas->ttd_img ?>">
																					</center>
																					<center><?= $surat_tugas->auditor_nama_ttd ?>.</center>
																					<br>
																				<?php
																				}
																			} else {
																				?>
																				<center><?= $surat_tugas->auditor_jabatan_ttd ?>,</center>
																				<br>
																				<br>
																				<br>
																				<br>
																				<center><?= $surat_tugas->auditor_nama_ttd ?>.</center>
																			<?php
																			}
																		} else {
																			?>
																			<center><?= $surat_tugas->auditor_jabatan_ttd ?>,</center>
																			<br>
																			<br>
																			<br>
																			<br>
																			<center><?= $surat_tugas->auditor_nama_ttd ?>.</center>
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
											}
										}
										?>

										<?php
										if ($room_schedule) {
											$no_lampiran++;
										?>
											<table align="center" width="100%" class="lha-st">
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
																			Nomor: <?= $surat_tugas->nomor ?><br />
																			<?php if ($header->format_st == 7 || $header->format_st == 8) { ?>
																				Tanggal: <?= tanggal2($surat_tugas->tanggal) ?>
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
																<table style="margin: 0px 20px 0px 25px;width: 94%;" border="1" cellspacing="0" cellpadding="0">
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
									<div class="tab-pane fade" id="dokumen-st-upload" role="tabpanel" aria-labelledby="dokumen-st-upload-tab">
										<?php
										if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') {
										?>
											<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
										} else {
											echo '<ul class="products-list mb-0 ul-attachment fs14 ffRoboto">';
										?>
											<li class="item item-attachment border-bottom mb-0 p-3">
												<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
												<div class="product-info item-attachment-info" id="product-info">
													<a href="<?= base_url() . 'uploads/lampiran/' . $surat_tugas->file_pendukung ?>" target="_blank" class="product-title"><?= $surat_tugas->file_pendukung ?></a>
												</div>
											</li>
										<?php
											echo '</ul>';
										}
										?>
									</div>
									<?php
									if ($header->survey == 1) {
									?>
										<div class="tab-pane fade p-3" id="survey" role="tabpanel" aria-labelledby="survey-tab">
											<div class="row">
												<div class="col-12 mt-2">
													<center>
														<h3><strong><?php echo 'Formulir Kuesioner Survei Kepuasan Auditan ' . date('Y', strtotime($penugasan->start_date)) . ' Pada Aspek ' . ucwords(strtolower($survey->aspek)); ?></strong></h3>
													</center>
													<hr class="hr-dash">
													<div class="mb-3">
														<div class="form-group row mb-0">
															<label class="col-sm-12 mb-0">
																<h5><b>Data Penugasan</b></h5>
															</label>
														</div>
														<div class="form-group row mb-0">
															<div class="col-sm-12">
																<table class="table table-sm mb-0 ffRoboto fs14">
																	<tr>
																		<td width="15%">Nomor Surat Tugas</td>
																		<td width="1%">:</td>
																		<td><?= $penugasan->nomor_st ?></td>
																	</tr>
																	<tr>
																		<td>Pelaksana</td>
																		<td>:</td>
																		<td><?= $penugasan->pelaksana ?></td>
																	</tr>
																	<tr>
																		<td>Tipe Penugasan</td>
																		<td>:</td>
																		<td><?= $penugasan->tipe_pengawasan ?></td>
																	</tr>
																	<tr>
																		<td>Sub Tipe Penugasan</td>
																		<td>:</td>
																		<td><?= $penugasan->sub_tipe_pengawasan ?></td>
																	</tr>
																	<tr>
																		<td>Tanggal Penugasan</td>
																		<td>:</td>
																		<td>
																			<?php
																			if ($penugasan->start_date == $penugasan->end_date) {
																				echo tanggal($penugasan->start_date);
																			} else {
																				echo tanggal($penugasan->start_date) . ' s.d ' . tanggal($penugasan->end_date);
																			}
																			?>
																		</td>
																	</tr>
																	<tr>
																		<td>Judul Kegiatan</td>
																		<td>:</td>
																		<td><?= $penugasan->judul ?></td>
																	</tr>
																</table>
															</div>
														</div>
														<div class="form-group row mb-0">
															<div class="col-sm-12">
																<center>
																	<button type="button" class="btn btn-success share-link-survey mt-2" id="<?php echo site_url(); ?>api/survey/formulir/<?= base64_encode($tipe_survey) ?>/<?= base64_encode($header->id) ?>"><i class="fas fa-link fcwhite"></i> Share Link Survey</button>
																</center>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									<?php
									}
									?>
									<div class="tab-pane fade" id="dokumen-laporan" role="tabpanel" aria-labelledby="dokumen-laporan-tab">
										<?php
										if ($lampiran) {
											echo '<ul class="products-list mb-0 ul-attachment fs14 ffRoboto">';
											foreach ($lampiran as $row) {
										?>
												<li class="item item-attachment border-bottom mb-0 p-3">
													<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
													<div class="product-info item-attachment-info" id="product-info">
														<a href="<?= base_url() . 'uploads/lampiran/' . $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->file_pendukung ?></a> <?php if (trim($row->keterangan) != '') {
																																																			echo '<span>(' . $row->keterangan . ')</span>';
																																																		} ?>
														<br>
														<span class="item-attachment-time">
															Added <?= date('M d', strtotime($row->created_on)) ?> at <?= date('H:i A', strtotime($row->created_on)) ?>
														</span>
													</div>
												</li>
											<?php
											}
											echo '</ul>';
										} else {
											?>
											<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
										}
										?>
									</div>
									<div class="tab-pane fade" id="draft-dokumen-laporan" role="tabpanel" aria-labelledby="draft-dokumen-laporan-tab">
										<?php
										if ($draft_lampiran) {
											echo '<ul class="products-list mb-0 ul-attachment fs14 ffRoboto">';
											foreach ($draft_lampiran as $row) {
										?>
												<li class="item item-attachment border-bottom mb-0 p-3">
													<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
													<div class="product-info item-attachment-info" id="product-info">
														<a href="<?= base_url() . 'uploads/lampiran/' . $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->file_pendukung ?></a> <?php if (trim($row->keterangan) != '') {
																																																			echo '<span>(' . $row->keterangan . ')</span>';
																																																		} ?>
														<br>
														<span class="item-attachment-time">
															Added <?= date('M d', strtotime($row->created_on)) ?> at <?= date('H:i A', strtotime($row->created_on)) ?>
														</span>
													</div>
												</li>
											<?php
											}
											echo '</ul>';
										} else {
											?>
											<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
										}
										?>
									</div>
									<div class="tab-pane fade" id="notula" role="tabpanel" aria-labelledby="notula-tab">
										<?php
										if ($file_notula) {
											echo '<ul class="products-list mb-0 ul-attachment fs14 ffRoboto">';
											foreach ($file_notula as $row) {
										?>
												<li class="item item-attachment border-bottom mb-0 p-3">
													<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
													<div class="product-info item-attachment-info" id="product-info">
														<a href="<?= base_url() . 'uploads/lampiran/' . $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->file_pendukung ?></a> <?php if (trim($row->keterangan) != '') {
																																																			echo '<span>(' . $row->keterangan . ')</span>';
																																																		} ?>
														<br>
														<span class="item-attachment-time">
															Added <?= date('M d', strtotime($row->created_on)) ?> at <?= date('H:i A', strtotime($row->created_on)) ?>
														</span>
													</div>
												</li>
											<?php
											}
											echo '</ul>';
										} else {
											?>
											<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
										}
										?>
									</div>
									<div class="tab-pane fade" id="undangan" role="tabpanel" aria-labelledby="undangan-tab">
										<?php
										if ($file_undangan) {
											echo '<ul class="products-list mb-0 ul-attachment fs14 ffRoboto">';
											foreach ($file_undangan as $row) {
										?>
												<li class="item item-attachment border-bottom mb-0 p-3">
													<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
													<div class="product-info item-attachment-info" id="product-info">
														<a href="<?= base_url() . 'uploads/lampiran/' . $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->file_pendukung ?></a> <?php if (trim($row->keterangan) != '') {
																																																			echo '<span>(' . $row->keterangan . ')</span>';
																																																		} ?>
														<br>
														<span class="item-attachment-time">
															Added <?= date('M d', strtotime($row->created_on)) ?> at <?= date('H:i A', strtotime($row->created_on)) ?>
														</span>
													</div>
												</li>
											<?php
											}
											echo '</ul>';
										} else {
											?>
											<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
										}
										?>
									</div>
									<div class="tab-pane fade" id="dokumen-narsum" role="tabpanel" aria-labelledby="dokumen-narsum-tab">
										<?php
										if ($file_narsum) {
											echo '<ul class="products-list mb-0 ul-attachment fs14 ffRoboto">';
											foreach ($file_narsum as $row) {
										?>
												<li class="item item-attachment border-bottom mb-0 p-3">
													<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
													<div class="product-info item-attachment-info" id="product-info">
														<a href="<?= base_url() . 'uploads/lampiran/' . $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->file_pendukung ?></a> <?php if (trim($row->keterangan) != '') {
																																																			echo '<span>(' . $row->keterangan . ')</span>';
																																																		} ?>
														<br>
														<span class="item-attachment-time">
															Added <?= date('M d', strtotime($row->created_on)) ?> at <?= date('H:i A', strtotime($row->created_on)) ?>
														</span>
													</div>
												</li>
											<?php
											}
											echo '</ul>';
										} else {
											?>
											<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
										}
										?>
									</div>
									<div class="tab-pane fade" id="dokumen-absensi" role="tabpanel" aria-labelledby="dokumen-absensi-tab">
										<?php
										if ($file_absensi) {
											echo '<ul class="products-list mb-0 ul-attachment fs14 ffRoboto">';
											foreach ($file_absensi as $row) {
										?>
												<li class="item item-attachment border-bottom mb-0 p-3">
													<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
													<div class="product-info item-attachment-info" id="product-info">
														<a href="<?= base_url() . 'uploads/lampiran/' . $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->file_pendukung ?></a> <?php if (trim($row->keterangan) != '') {
																																																			echo '<span>(' . $row->keterangan . ')</span>';
																																																		} ?>
														<br>
														<span class="item-attachment-time">
															Added <?= date('M d', strtotime($row->created_on)) ?> at <?= date('H:i A', strtotime($row->created_on)) ?>
														</span>
													</div>
												</li>
											<?php
											}
											echo '</ul>';
										} else {
											?>
											<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
										}
										?>
									</div>
									<div class="tab-pane fade" id="file-pendukung" role="tabpanel" aria-labelledby="file-pendukung-tab">
										<?php
										if ($file_pendukung) {
											echo '<ul class="products-list mb-0 ul-attachment fs14 ffRoboto">';
											foreach ($file_pendukung as $row) {
										?>
												<li class="item item-attachment border-bottom mb-0 p-3">
													<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
													<div class="product-info item-attachment-info" id="product-info">
														<a href="<?= base_url() . 'uploads/lampiran/' . $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->file_pendukung ?></a> <?php if (trim($row->keterangan) != '') {
																																																			echo '<span>(' . $row->keterangan . ')</span>';
																																																		} ?>
														<br>
														<span class="item-attachment-time">
															Added <?= date('M d', strtotime($row->created_on)) ?> at <?= date('H:i A', strtotime($row->created_on)) ?>
														</span>
													</div>
												</li>
											<?php
											}
											echo '</ul>';
										} else {
											?>
											<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
										}
										?>
									</div>
									<?php
									if ($serah_terima) {
									?>
										<div class="tab-pane fade" id="bukti-serahterima" role="tabpanel" aria-labelledby="bukti-serahterima-tab">
											<?php
											if ($serah_terima) {
												echo '<ul class="products-list mb-0 ul-attachment fs14 ffRoboto">';
												foreach ($serah_terima as $row) {
											?>
													<li class="item item-attachment border-bottom mb-0 p-3">
														<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
														<div class="product-info item-attachment-info" id="product-info">
															<a href="<?= base_url() . 'uploads/lampiran/' . $row->file_pendukung ?>" target="_blank" class="product-title"><?= $row->file_pendukung ?></a> <?php if (trim($row->keterangan) != '') {
																																																				echo '<span>(' . $row->keterangan . ')</span>';
																																																			} ?>
															<br>
															<span class="item-attachment-time">
																Added <?= date('M d', strtotime($row->created_on)) ?> at <?= date('H:i A', strtotime($row->created_on)) ?>
															</span>
														</div>
													</li>
												<?php
												}
												echo '</ul>';
											} else {
												?>
												<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
											<?php
											}
											?>
										</div>
									<?php
									}
									?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-default btn-block fs14 ffRoboto" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	function detectDevice() {
		const ua = navigator.userAgent || navigator.vendor || window.opera;

		if (/android/i.test(ua)) {
			return 'android';
		}

		if (/iPad|iPhone|iPod/.test(ua) && !window.MSStream) {
			return 'ios';
		}

		return 'desktop';
	}

	$(document).ready(function() {
		$('#form_modal').modal('show');

		const Toast = Swal.mixin({
			toast: true,
			position: 'center-bottom',
			showConfirmButton: false,
			timer: 3000
		});

		$('.share-link-survey').bind('click', function(e) {
			e.preventDefault();
			var url = $(this).attr('id');
			ClipboardJS.copy(url);
			Toast.fire({
				icon: 'success',
				title: 'Link survey telah di copy.'
			})
		});

		const device = detectDevice();
		if (device === 'ios') {
			$('#btn-ics').show(); // hanya iOS
		} else {
			$('#btn-ics').show(); // Android & Desktop juga bisa download ICS
			$('#btn-gcal').show(); // hanya tampilkan GCal untuk Android/Desktop
		}

		$('.generate-gcalendar').on('click', function() {
			const title = $(this).data('title');
			const start = $(this).data('start');
			const end = $(this).data('end');
			const location = $(this).data('location');

			$.ajax({
				url: '<?= site_url('audit/manajemen/generate_gcalendar') ?>',
				type: 'POST',
				dataType: 'json',
				data: {
					title,
					start,
					end,
					location
				},
				success: function(response) {
					if (response.success) {
						window.open(response.url, '_blank');
					} else {
						alert('Gagal membuat link Google Calendar');
					}
				},
				error: function() {
					alert('Terjadi kesalahan saat menghubungi server');
				}
			});
		});

		$('.generate-ics').on('click', function() {
			const title = $(this).data('title');
			const start = $(this).data('start');
			const end = $(this).data('end');
			const location = $(this).data('location');

			$.ajax({
				url: '<?= site_url('audit/manajemen/generate_ics') ?>',
				type: 'POST',
				dataType: 'json',
				data: {
					title,
					start,
					end,
					location
				},
				success: function(response) {
					if (response.success) {
						const blob = new Blob([response.data], {
							type: 'text/calendar'
						});
						const link = document.createElement('a');
						link.href = URL.createObjectURL(blob);
						link.download = 'event.ics';
						document.body.appendChild(link);
						link.click();
						document.body.removeChild(link);
					} else {
						alert('Gagal membuat file ICS');
					}
				},
				error: function() {
					alert('Terjadi kesalahan saat menghubungi server');
				}
			});
		});
	});
</script>