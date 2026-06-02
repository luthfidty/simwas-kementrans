<!DOCTYPE html>
<html>

<head>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta charset="utf-8">
	<title><?php echo isset($page_title) ? "{$page_title} : " : '';
			e(class_exists('Settings_lib') ? settings_item('site.title') : 'kioslinecom'); ?> - <?php echo isset($toolbar_title) ? "{$toolbar_title}" : ''; ?></title>
	<style type="text/css">
		.fs14 {
			font-size: 14px;
		}

		.fs12 {
			font-size: 12px;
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
			color: #212529;
			background-color: transparent;
		}

		table {
			display: table;
			border-collapse: collapse;
			box-sizing: border-box;
			text-indent: initial;
			border-spacing: 2px;
			border-color: grey;
		}

		thead {
			display: table-header-group;
			vertical-align: middle;
			border-color: inherit;
		}

		tr {
			display: table-row;
			vertical-align: inherit;
			border-color: inherit;
		}

		.table-bordered thead td,
		.table-bordered thead th {
			border-bottom-width: 1px;
		}

		.table-bordered td,
		.table-bordered th {
			border: 1px solid #000;
		}

		.table td,
		.table th {
			padding: .75rem;
			vertical-align: top;
			/*border-top: 1px solid #000;*/
		}

		.table-sm td,
		.table-sm th {
			padding: .3rem;
		}

		td {
			display: table-cell;
			vertical-align: inherit;
		}

		.tvalign {
			vertical-align: top !important;
		}

		#page_break {
			page-break-after: always;
		}

		.lha {
			text-align: justify;
			font-family: Arial, Helvetica, sans-serif;
			font-size: 12pt;
		}

		:-webkit-any(article, aside, nav, section) :-webkit-any(article, aside, nav, section) h1 {
			font-size: 1.17em;
			margin-block-start: 1em;
			margin-block-end: 1em;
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

		li {
			padding-left: 5px;
		}

		p {
			margin-top: 0;
			margin-bottom: 0rem;
		}
	</style>
	<?php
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

	$no_lampiran = 0;
	?>
</head>

<body>
	<div class="lha">
		<table align="center" width="100%">
			<tr>
				<td align="center">
					<?php
					if ($header->inspektorat_name == 'Sekretariat Inspektorat Jenderal') {
					?>
						<img src="<?php echo 'uploads/kop_surat/' . $header->kop_st ?>" style="width: 100%;">
					<?php
					} else if ($header->inspektorat_name == 'Inspektorat Jenderal') {
					?>
						<img src="<?php echo 'uploads/kop_surat/' . $header->kop_st ?>" style="width: 100%;">
					<?php
					} else if ($header->inspektorat_name == 'Inspektorat I') {
					?>
						<img src="<?php echo 'uploads/kop_surat/' . $header->kop_st ?>" style="width: 100%;">
					<?php
					} else if ($header->inspektorat_name == 'Inspektorat II') {
					?>
						<img src="<?php echo 'uploads/kop_surat/' . $header->kop_st ?>" style="width: 100%;">
					<?php
					} else if ($header->inspektorat_name == 'Inspektorat III') {
					?>
						<img src="<?php echo 'uploads/kop_surat/' . $header->kop_st ?>" style="width: 100%;">
					<?php
					} else if ($header->inspektorat_name == 'Inspektorat IV') {
					?>
						<img src="<?php echo 'uploads/kop_surat/' . $header->kop_st ?>" style="width: 100%;">
					<?php
					} else {
					?>
						<img src="<?php echo 'uploads/kop_surat/' . $header->kop_st ?>" style="width: 100%;">
					<?php
					}
					?>
				</td>
			</tr>
		</table>
		<table align="center" width="100%" style="margin: 0px 20px 0px 20px;text-align: justify;">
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
			<tr style="line-height: 20px;">
				<td colspan="7" align="center">Nomor :
					<?php
					if ($spt_final) {
					?>
						<span><?= $surat_tugas->nomor ?></span>
						<input type="hidden" name="nomor" value="<?= $surat_tugas->nomor ?>">
					<?php
					} else {
					?>
						<!-- <input type="text" size="25" name="nomor" value="<?= $surat_tugas->nomor ?>" required> -->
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
					<td class="tvalign" width="10%">Menimbang</td>
					<td class="tvalign" align="center" width="10%">:</td>
					<td class="tvalign" colspan="5"><?= $header->menimbang ?></td>
				</tr>
				<tr style="line-height: 10px;">
					<td colspan="7" align="center">&nbsp;</td>
				</tr>
			<?php
			}
			?>
			<tr>
				<td class="tvalign" width="10%">Dasar</td>
				<td class="tvalign" align="center" width="10%">:</td>
				<td class="tvalign" colspan="5"><?= $header->dasar ?></td>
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
							<td class="tvalign" rowspan="<?= $count_rowspan ?>">Kepada</td>
							<td align="center" class="tvalign" rowspan="<?= $count_rowspan ?>">:</td>
						<?php
						}
						?>
						<td class="tvalign" width="20%"><?= $row_posisi->posisi_name ?></td>
						<td class="tvalign" width="2%">:</td>
						<td class="tvalign" width="31%"><?= $impNama ?></td>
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
								<td class="tvalign" rowspan="<?= $count_rowspan ?>">Kepada</td>
								<td align="center" class="tvalign" rowspan="<?= $count_rowspan ?>">:</td>
							<?php
							}
							?>
							<td width="3%" class="tvalign"><?= $i ?>. </td>
							<td width="53%" colspan="3" class="tvalign"><?php if ($header->format_st_gelar == 1) {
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
						<td class="tvalign">Kepada</td>
						<td class="tvalign" align="center">:</td>
						<td class="tvalign" colspan="5">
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
						<tr>
							<?php
							if ($i == '1') {
							?>
								<td class="tvalign" rowspan="<?= $count_rowspan ?>">Kepada</td>
								<td align="center" class="tvalign" rowspan="<?= $count_rowspan ?>">:</td>
							<?php
							}
							?>
							<?php
							if ($header->format_st != 5) {
							?>
								<td width="3%" class="tvalign" rowspan="4"><?= $i ?>. </td>
							<?php
							} else {
							?>
								<td width="3%" class="tvalign" rowspan="3"><?= $i ?>. </td>
							<?php
							}
							?>
							<td class="tvalign" width="20%">Nama</td>
							<td class="tvalign" width="2%">:</td>
							<td class="tvalign" width="31%"><?php if ($header->format_st_gelar == 1) {
																echo $row_auditor->gelar_depan . ' ';
															} ?><?= $row_auditor->eksternal_nama ?><?php if ($header->format_st_gelar == 1) {
																										echo ' ' . $row_auditor->gelar_belakang;
																									} ?></td>
						</tr>
						<tr>
							<td class="tvalign" bgcolor="<?= $warna ?>">NIP</td>
							<td class="tvalign">:</td>
							<td class="tvalign">
								<?php
								$cek_nip = strlen($row_auditor->auditor_nip);
								if ($cek_nip == 18) {
									echo $row_auditor->auditor_nip;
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
								<td class="tvalign" bgcolor="<?= $warna ?>">Pangkat Gol. / Ruang</td>
								<td class="tvalign">:</td>
								<td class="tvalign"><?= $row_auditor->pangkat . " - " . $row_auditor->golongan ?></td>
							</tr>
						<?php
						}
						?>
						<tr>
							<td class="tvalign" bgcolor="<?= $warna ?>">Jabatan</td>
							<td class="tvalign">:</td>
							<td class="tvalign">
								<?php
								if (preg_match("/Tanpa Jabatan/i", $row_auditor->jabatan)) {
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
						<td class="tvalign">Kepada</td>
						<td class="tvalign" align="center">:</td>
						<td class="tvalign" colspan="5">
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
				<td class="tvalign">Untuk</td>
				<td align="center" class="tvalign">:</td>
				<td colspan="5" class="tvalign"><?= $header->tugas ?></td>
			</tr>
			<tr style="line-height: 10px;">
				<td colspan="7" align="center">&nbsp;</td>
			</tr>
			<tr>
				<td class="tvalign" colspan="7">Demikian Surat Tugas ini dibuat untuk dilaksanakan dengan seksama dan penuh tanggung jawab.</td>
			</tr>
		</table>
		<br>
		<table align="center" width="100%" style="margin: 0px 20px 0px 20px;text-align: justify;">
			<tr>
				<td colspan="6">&nbsp;</td>
				<td width="50%">
					<center>Jakarta, <?= tanggal2($surat_tugas->tanggal) ?></center>
					<?php
					if ($spt_final) {
						$jabatan = $surat_tugas->auditor_jabatan_ttd;
					?>
						<?php
						if ($surat_tugas->status == 2) {
							if ($surat_tugas->ttd_img == '0') {
						?>
								<!-- <table>
									<tr>
										<td>
											<img src="https://ptbst.id/qrcode/index.php?data=<?php echo $surat_tugas->auditor_nip_ttd ?>" width="90px" height="90px">
										</td>
									</tr>
								</table> -->
								<table style="border: 1px solid #a0a0a0;font-size: 14px;width: auto;margin-bottom: 6px;font-family: 'Arial';font-weight: 600;">
									<tr>
										<td rowspan="2">
											<img src="https://ptbst.id/qrcode/index.php?data=<?php echo $surat_tugas->auditor_nip_ttd ?>" width="70px" height="70px">
											<!-- <img src="<?php echo 'icon_tte.png'; ?>" style="width: 32px;height: 32px;"> -->
										</td>
										<td>
											Ditandatangani secara elektronik oleh:
											<br>
											<?= strtoupper($jabatan) ?>
										</td>
									</tr>
									<tr>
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
									<img src="<?php echo 'uploads/ttd/' . $surat_tugas->ttd_img ?>">
								</center>
								<center><?= $surat_tugas->auditor_nama_ttd ?></center>
							<?php
							}
						} else {
							?>
							<br>
							<br>
							<br>
							<br>
						<?php
							if ($header->pelaksana_id == 1) {
								if ($header->format_st != 5) {
									echo "<center>" . $surat_tugas->auditor_gelar_depan_ttd . " " . $surat_tugas->auditor_nama_ttd . " " . $surat_tugas->auditor_gelar_belakang_ttd . "</center>";
								}
							}
						}
					} else {
						?>
						<!-- <input type="text" size="10" name="tanggal_spt" id="tanggal_spt" value="<?= $tanggal_spt ?>">
						<?= form_dropdown('auditor_id_ttd', $list_auditor_ttd, set_value('auditor_id_ttd', isset($default['auditor_id_ttd']) ? $default['auditor_id_ttd'] : $surat_tugas->auditor_id_ttd . '|' . $surat_tugas->auditor_jabatan_ttd), '', "id='auditor_id_ttd' class='form-control' style='width: 100%;font-size: 14px;' required") ?> -->
					<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td colspan="7">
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
					}
					?>
				</td>
			</tr>
		</table>
	</div>
	<?php
	if ($header->format_st == 1 || $header->format_st == 2 || $header->format_st == 4 || $header->format_st == 5 || $header->format_st == 6 || $header->format_st == 7) {
	?>
		<div class="lha">
			<?php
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
						<table align="center" width="100%" style="margin: 0px 20px 0px 20px;text-align: justify;" id="page_break">
							<tr>
								<td>
									<table style="width: 100%; padding: 0; margin:0;" border="0" cellspacing="0" cellpadding="0">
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
									<table border="1" cellspacing="0" cellpadding="0" width="100%">
										<thead class="report-header">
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
										</thead>
										<tbody>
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
															<td style="padding: 2px;" align="center">&nbsp;&nbsp;<?= $row_auditor->auditor_nip ?>&nbsp;&nbsp;</td>
															<td style="padding: 2px;" align="center"><?= $row_auditor->jabatan ?></td>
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
																<td style="padding: 2px;" align="center">-</td>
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
															<td style="padding: 2px;" align="center">&nbsp;&nbsp;<?= $row_auditor->auditor_nip ?>&nbsp;&nbsp;</td>
															<?php
															if ($header->format_st != 5) {
															?>
																<td style="padding: 2px;" align="center"><?= $row_auditor->pangkat . " - " . $row_auditor->golongan ?></td>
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
			?>
		</div>
	<?php
	}
	?>

	<?php
	if ($header->format_st == 1 || $header->format_st == 2 || $header->format_st == 4 || $header->format_st == 5 || $header->format_st == 6 || $header->format_st == 7) {
	?>
		<div class="lha">
			<?php
			if ($auditor_result && $cek_count > 3) {
				$no_lampiran++;
			?>
				<table align="center" width="100%" style="margin: 0px 20px 0px 20px;text-align: justify;" id="page_break">
					<tr>
						<td>
							<table style="width: 100%; padding: 0; margin:0;" border="0" cellspacing="0" cellpadding="0">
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
							<table border="1" cellspacing="0" cellpadding="0" width="100%" style="table-layout:auto;">
								<thead class="report-header">
									<?php
									if ($header->format_st == 1) {
									?>
										<tr>
											<td align="center" style="padding: 2px;" style="width: 5%">No</td>
											<td align="center" style="padding: 2px;" style="width: 35%">Nama</td>
											<td align="center" style="padding: 2px;" style="width: 30%">NIP</td>
											<td align="center" style="padding: 2px;" style="width: 30%">Jabatan</td>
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
								</thead>
								<tbody>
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
													<td style="padding: 2px;" align="center">&nbsp;&nbsp;<?= $row_auditor->auditor_nip ?>&nbsp;&nbsp;</td>
													<td style="padding: 2px;" align="center"><?= $row_auditor->jabatan ?></td>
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
														<td style="padding: 2px;" align="center">-</td>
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
													<td style="padding: 2px;" align="center">&nbsp;&nbsp;<?= $row_auditor->auditor_nip ?>&nbsp;&nbsp;</td>
													<?php
													if ($header->format_st != 5) {
													?>
														<td style="padding: 2px;" align="center"><?= $row_auditor->pangkat . " - " . $row_auditor->golongan ?></td>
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
			?>
		</div>
	<?php
	}
	?>

	<?php
	if ($room_schedule) {
		$no_lampiran++;
	?>
		<div class="lha">
			<table align="center" width="100%" style="margin: 0px 20px 0px 20px;text-align: justify;">
				<tr>
					<td>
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
								<center><?= $row_room->pembahasan ?></center>
								<br />
								<table border="1" cellspacing="0" cellpadding="0" width="100%">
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
														<td style="padding: 2px;" align="center" colspan="4"><?= tanggal($row_schedule->tanggal) ?></td>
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
		</div>
	<?php
	}
	?>
</body>

</html>