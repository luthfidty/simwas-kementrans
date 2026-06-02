<?php
if ($result) {
	?>
	<table class="table mb-0" id="dataTable-header">
		<thead>
			<tr>
				<th width="1%"></th>
				<th width="10%">KODE</th>
				<th>PROGRAM / KEGIATAN / KRO / RO / KOMPONEN / SUB KOMPONEN</th>
				<th width="8%" align="center" class="text-center">ANGGARAN</th>
				<th width="8%" align="center" class="text-center">PAGU SAKTI</th>
				<th width="8%"></th>
			</tr>
		</thead>
		<tbody class="fs14" style="font-family: system-ui;">
			<?php
			$program     = '';
			$kegiatan    = '';
			$output      = '';
			$suboutput   = '';
			$komponen    = '';
			$subkomponen = '';
			foreach ($result as $row) {
				if ($program != $row->kode_program) {
					$anggaran_program = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $row->tahun, $tanggal_awal, $tanggal_akhir, $row->kode_program, 'ALL', 'ALL', 'ALL', 'ALL', 'ALL', $periode_revisi, $realisasi);
					$pagu_program     = $this->pepka_program_kerja_model->get_pagu_program_kerja_perencanaan($kode_sts_history, $tahun, $row->kode_program, 'ALL', 'ALL', 'ALL', 'ALL', 'ALL');
					?>
					<tr data-id="program-<?=$row->kode_program?>" data-parent="root"  class="fw800">
						<td align="center"><button type="button" class="btn btn-sm btn-default ffRoboto toggle-btn" id="<?=$row->kode_program?>">Hide</button></td>
						<td>059.02<?=$row->kode_program?></td>
						<td><?=$row->uraian_program?></td>
						<td align="right" id="space-anggaran-program-<?=$row->kode_program?>-ALL-ALL-ALL-ALL-ALL"><?=rupiah2($anggaran_program)?></td>
						<td align="right"><?=rupiah2($pagu_program)?></td>
						<td align="center"></td>
					</tr>
					<?php
				}

				if ($kegiatan != $row->kode_program.'-'.$row->kode_kegiatan) {
					$anggaran_kegiatan = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $row->tahun, $tanggal_awal, $tanggal_akhir, $row->kode_program, $row->kode_kegiatan, 'ALL', 'ALL', 'ALL', 'ALL', $periode_revisi, $realisasi);
					$pagu_kegiatan     = $this->pepka_program_kerja_model->get_pagu_program_kerja_perencanaan($kode_sts_history, $tahun, $row->kode_program, $row->kode_kegiatan, 'ALL', 'ALL', 'ALL', 'ALL');
					?>
					<tr data-id="kegiatan-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>" data-parent="program-<?=$row->kode_program?>" class="text-primary fw800">
						<td align="center"><button type="button" class="btn btn-sm btn-default ffRoboto toggle-btn" id="<?=$row->kode_kegiatan?>">Hide</button></td>
						<td><?=$row->kode_kegiatan?></td>
						<td><?=$row->uraian_kegiatan?></td>
						<td align="right" id="space-anggaran-kegiatan-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-ALL-ALL-ALL-ALL"><?=rupiah2($anggaran_kegiatan)?></td>
						<td align="right"><?=rupiah2($pagu_kegiatan)?></td>
						<td align="center"></td>
					</tr>
					<?php
				}

				if ($output != $row->kode_program.'-'.$row->kode_kegiatan.'-'.$row->kode_output) {
					$anggaran_output = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $row->tahun, $tanggal_awal, $tanggal_akhir, $row->kode_program, $row->kode_kegiatan, $row->kode_output, 'ALL', 'ALL', 'ALL', $periode_revisi, $realisasi);
					$pagu_output     = $this->pepka_program_kerja_model->get_pagu_program_kerja_perencanaan($kode_sts_history, $tahun, $row->kode_program, $row->kode_kegiatan, $row->kode_output, 'ALL', 'ALL', 'ALL');
					?>
					<tr data-id="output-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>" data-parent="kegiatan-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>" class="text-danger fw800">
						<td align="center"><button type="button" class="btn btn-sm btn-default ffRoboto toggle-btn" id="<?=$row->kode_output?>">Hide</button></td>
						<td>&nbsp;&nbsp;<?=$row->kode_kegiatan?>.<?=$row->kode_output?></td>
						<td><?=$row->uraian_output?></td>
						<td align="right" id="space-anggaran-output-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-ALL-ALL-ALL"><?=rupiah2($anggaran_output)?></td>
						<td align="right"><?=rupiah2($pagu_output)?></td>
						<td align="center"></td>
					</tr>
					<?php
				}

				if ($suboutput != $row->kode_program.'-'.$row->kode_kegiatan.'-'.$row->kode_output.'-'.$row->kode_suboutput) {
					$anggaran_suboutput = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $row->tahun, $tanggal_awal, $tanggal_akhir, $row->kode_program, $row->kode_kegiatan, $row->kode_output, $row->kode_suboutput, 'ALL', 'ALL', $periode_revisi, $realisasi);
					$pagu_suboutput     = $this->pepka_program_kerja_model->get_pagu_program_kerja_perencanaan($kode_sts_history, $tahun, $row->kode_program, $row->kode_kegiatan, $row->kode_output, $row->kode_suboutput, 'ALL', 'ALL');
					?>
					<tr data-id="suboutput-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-<?=$row->kode_suboutput?>" data-parent="output-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>" class="fcblack fw800">
						<td align="center"><button type="button" class="btn btn-sm btn-default ffRoboto toggle-btn" id="<?=$row->kode_suboutput?>">Hide</button></td>
						<td>&nbsp;&nbsp;&nbsp;&nbsp;<?=$row->kode_kegiatan?>.<?=$row->kode_output?>.<?=$row->kode_suboutput?></td>
						<td><?=$row->uraian_suboutput?></td>
						<td align="right" id="space-anggaran-suboutput-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-<?=$row->kode_suboutput?>-ALL-ALL"><?=rupiah2($anggaran_suboutput)?></td>
						<td align="right"><?=rupiah2($pagu_suboutput)?></td>
						<td align="center"></td>
					</tr>
					<?php
				}

				if ($komponen != $row->kode_program.'-'.$row->kode_kegiatan.'-'.$row->kode_output.'-'.$row->kode_suboutput.'-'.$row->kode_komponen) {
					$anggaran_komponen = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $row->tahun, $tanggal_awal, $tanggal_akhir, $row->kode_program, $row->kode_kegiatan, $row->kode_output, $row->kode_suboutput, $row->kode_komponen, 'ALL', $periode_revisi, $realisasi);
					$pagu_komponen     = $this->pepka_program_kerja_model->get_pagu_program_kerja_perencanaan($kode_sts_history, $tahun, $row->kode_program, $row->kode_kegiatan, $row->kode_output, $row->kode_suboutput, $row->kode_komponen, 'ALL');
					?>
					<tr data-id="komponen-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-<?=$row->kode_suboutput?>-<?=$row->kode_komponen?>" data-parent="suboutput-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-<?=$row->kode_suboutput?>" class="fcblack fw800">
						<td align="center"><button type="button" class="btn btn-sm btn-default ffRoboto toggle-btn" id="<?=$row->kode_komponen?>">Hide</button></td>
						<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?=$row->kode_komponen?></td>
						<td><?=$row->uraian_komponen?></td>
						<td align="right" id="space-anggaran-komponen-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-<?=$row->kode_suboutput?>-<?=$row->kode_komponen?>-ALL"><?=rupiah2($anggaran_komponen)?></td>
						<td align="right"><?=rupiah2($pagu_komponen)?></td>
						<td align="center"></td>
					</tr>
					<?php
				}

				if ($subkomponen != $row->kode_program.'-'.$row->kode_kegiatan.'-'.$row->kode_output.'-'.$row->kode_suboutput.'-'.$row->kode_komponen.'-'.$row->kode_subkomponen) {
					$result_perencanaan = $this->pepka_program_kerja_model->get_list_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $row->tahun, $tanggal_awal, $tanggal_akhir, $row->kode_program, $row->kode_kegiatan, $row->kode_output, $row->kode_suboutput, $row->kode_komponen, $row->kode_subkomponen, $periode_revisi, $realisasi);
					$anggaran_subkomponen = $this->pepka_program_kerja_model->get_anggaran_program_kerja_perencanaan($pelaksana_id, $pelaksana_bidang_id, $tipe_id, $row->tahun, $tanggal_awal, $tanggal_akhir, $row->kode_program, $row->kode_kegiatan, $row->kode_output, $row->kode_suboutput, $row->kode_komponen, $row->kode_subkomponen, $periode_revisi, $realisasi);
					$pagu_subkomponen     = $this->pepka_program_kerja_model->get_pagu_program_kerja_perencanaan($kode_sts_history, $tahun, $row->kode_program, $row->kode_kegiatan, $row->kode_output, $row->kode_suboutput, $row->kode_komponen, $row->kode_subkomponen);
					?>
					<tr data-id="subkomponen-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-<?=$row->kode_suboutput?>-<?=$row->kode_komponen?>-<?=$row->kode_subkomponen?>" data-parent="komponen-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-<?=$row->kode_suboutput?>-<?=$row->kode_komponen?>" style="background: aliceblue;">
						<td align="center"><button type="button" class="btn btn-sm btn-default ffRoboto toggle-btn" id="<?=$row->kode_subkomponen?>">Hide</button></td>
						<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?=$row->kode_subkomponen?></td>
						<td><?=$row->uraian_subkomponen?></td>
						<td align="right" id="space-anggaran-subkomponen-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-<?=$row->kode_suboutput?>-<?=$row->kode_komponen?>-<?=$row->kode_subkomponen?>"><?=rupiah2($anggaran_subkomponen)?></td>
						<td align="right"><?=rupiah2($pagu_subkomponen)?></td>
						<td align="right">
							<?php
							if ($periode_revisi == 'ALL') {
								if ($row->non != 1) {
									?>
									<button type="button" class="btn btn-xs btn-default bg-dark manage-perencanaan" id="<?=$row->tahun?>|<?=$row->kode_program?>|<?=$row->uraian_program?>|<?=$row->kode_kegiatan?>|<?=$row->uraian_kegiatan?>|<?=$row->kode_output?>|<?=$row->uraian_output?>|<?=$row->kode_suboutput?>|<?=$row->uraian_suboutput?>|<?=$row->kode_komponen?>|<?=$row->uraian_komponen?>|<?=$row->kode_subkomponen?>|<?=$row->uraian_subkomponen?>" title="Tambah PKPT/PKPP"><i class="fa fa-plus"></i> PKPT/PKPP</button>
									<?php
								} else {
									if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26) {
										?>
										<button type="button" class="btn btn-xs btn-default bg-dark manage-perencanaan" id="<?=$row->tahun?>|<?=$row->kode_program?>|<?=$row->uraian_program?>|<?=$row->kode_kegiatan?>|<?=$row->uraian_kegiatan?>|<?=$row->kode_output?>|<?=$row->uraian_output?>|<?=$row->kode_suboutput?>|<?=$row->uraian_suboutput?>|<?=$row->kode_komponen?>|<?=$row->uraian_komponen?>|<?=$row->kode_subkomponen?>|<?=$row->uraian_subkomponen?>" title="Tambah PKPT/PKPP"><i class="fa fa-plus"></i> PKPT/PKPP</button>
										<?php
									}
								}
							}
							?>
						</td>
					</tr>
					<tr data-parent="subkomponen-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-<?=$row->kode_suboutput?>-<?=$row->kode_komponen?>-<?=$row->kode_subkomponen?>">
						<td colspan="6" class="p-0">
							<div id="space-perencanaan-<?=$row->kode_program?>-<?=$row->kode_kegiatan?>-<?=$row->kode_output?>-<?=$row->kode_suboutput?>-<?=$row->kode_komponen?>-<?=$row->kode_subkomponen?>">
								<?php
								if ($result_perencanaan) {
									echo "<table class='table table-bordered table-sm mb-0'>";
									echo "<tr class='fw800 fcgrey'>";
									echo "<td width='15%'>Satuan Kerja/Tim Kerja</td>";
									echo "<td width='15%'>Indikator PK</td>";
									echo "<td width='15%'>Risiko Kejadian</td>";
									echo "<td width='15%'>Rincian Tahapan</td>";
									echo "<td width='15%'>Output/Produk/Hasil</td>";
									echo "<td width='10%'>Tanggal Rencana Penugasan</td>";
									echo "<td width='1%'>ST</td>";
									echo "<td width='7%'>Anggaran</td>";
									echo "<td width='7%'>Status</td>";
									echo "<td width='1%'></td>";
									echo "</tr>";
									foreach ($result_perencanaan as $row_perencanaan) {
										if ($row_perencanaan->status == '1') {
											$status_pengajuan = '<span class="badge badge-warning">Sedang Diajukan</span>';
										} else if ($row_perencanaan->status == '2') {
											$status_pengajuan = '<span class="badge badge-success">Telah Disetujui</span>';
										} else if ($row_perencanaan->status == '3') {
											$status_pengajuan = '<span class="badge badge-danger">Telah Ditolak</span>';
										} else {
											$status_pengajuan = '<span class="badge badge-secondary">Belum Diajukan</span>';
										}

										if ($row_perencanaan->jumlah_realisasi > 0) {
											$jumlah_realisasi = '<span data-toggle="collapse" data-target="#tr-'.$row_perencanaan->kode.'" aria-expanded="false" aria-controls="tr-'.$row_perencanaan->kode.'" class="accordion-toggle badge badge-success open-list-realisasi">'.$row_perencanaan->jumlah_realisasi.'</span>';
										} else {
											$jumlah_realisasi = '<span class="badge badge-danger">0</span>';
										}
										?>
										<tr>
											<td><?=$row_perencanaan->satuan_kerja?> - <?=$row_perencanaan->tim_kerja?></td>
											<td><?=$row_perencanaan->indikator_pk?></td>
											<td><?=$row_perencanaan->risiko_kejadian?></td>
											<td><?=$row_perencanaan->rincian_tahapan?></td>
											<td><?=$row_perencanaan->output?></td>
											<td><?php if ($row_perencanaan->start_date == $row_perencanaan->end_date) { echo tanggal2($row_perencanaan->start_date); } else { echo tanggal2($row_perencanaan->start_date).' - '.tanggal2($row_perencanaan->end_date); } ?></td>
											<td align="center"><?=$jumlah_realisasi?></td>
											<td align="right"><?=rupiah2($row_perencanaan->anggaran_nominal)?></td>
											<td align="center">
												<!-- <?php if ($row_perencanaan->revisi_flag == 1) { echo '<div class="badge badge-danger">Revisi</div>'; } ?> -->
												<?=$status_pengajuan?>
											</td>
											<td align="center">
												<?php
												if ($periode_revisi == 'ALL') {
													?>
													<div class="btn-group">
														<button type="button" class="btn btn-sm btn-default detail-perencanaan" title="Detail <?=$row_perencanaan->kategori?>" id="<?=$row_perencanaan->tahun?>|<?=$row_perencanaan->kode_program?>|<?=$row_perencanaan->uraian_program?>|<?=$row_perencanaan->kode_kegiatan?>|<?=$row_perencanaan->uraian_kegiatan?>|<?=$row_perencanaan->kode_output?>|<?=$row_perencanaan->uraian_output?>|<?=$row_perencanaan->kode_rincian_output?>|<?=$row_perencanaan->rincian_output?>|<?=$row_perencanaan->kode_detail_ro?>|<?=$row_perencanaan->detail_ro?>|<?=$row_perencanaan->kode_sub_detail_ro?>|<?=$row_perencanaan->sub_detail_ro?>|<?=$row_perencanaan->id?>"><i class="fa fa-search"></i></button>
														<?php
														if ($row_perencanaan->status == '2') {
															?>
															<button type="button" class="btn btn-sm btn-default realisasi-perencanaan" title="Realisasi <?=$row_perencanaan->kategori?>" id="<?=$row_perencanaan->id?>"><i class="fa fa-share"></i></button>
															<?php
															if ($cek_periode_revisi) {
																?>
																<button type="button" class="btn btn-sm btn-danger revisi-perencanaan" title="Revisi <?=$row_perencanaan->kategori?>" id="<?=$row->tahun?>|<?=$row->kode_program?>|<?=$row->uraian_program?>|<?=$row->kode_kegiatan?>|<?=$row->uraian_kegiatan?>|<?=$row->kode_output?>|<?=$row->uraian_output?>|<?=$row->kode_suboutput?>|<?=$row->uraian_suboutput?>|<?=$row->kode_komponen?>|<?=$row->uraian_komponen?>|<?=$row->kode_subkomponen?>|<?=$row->uraian_subkomponen?>|<?=$row_perencanaan->id?>"><i class="fa fa-edit"></i></button>
																<?php
															}
															?>
															<?php
														} else if ($row_perencanaan->status == '0' || $row_perencanaan->status == '3') {
															?>
															<button type="button" class="btn btn-sm btn-default manage-perencanaan" title="Ubah <?=$row_perencanaan->kategori?>" id="<?=$row->tahun?>|<?=$row->kode_program?>|<?=$row->uraian_program?>|<?=$row->kode_kegiatan?>|<?=$row->uraian_kegiatan?>|<?=$row->kode_output?>|<?=$row->uraian_output?>|<?=$row->kode_suboutput?>|<?=$row->uraian_suboutput?>|<?=$row->kode_komponen?>|<?=$row->uraian_komponen?>|<?=$row->kode_subkomponen?>|<?=$row->uraian_subkomponen?>|<?=$row_perencanaan->id?>"><i class="fa fa-pencil"></i></button>
															<button type="button" class="btn btn-sm btn-default duplicate-perencanaan" title="Duplikasi <?=$row_perencanaan->kategori?>" id="<?=$row->tahun?>|<?=$row->kode_program?>|<?=$row->uraian_program?>|<?=$row->kode_kegiatan?>|<?=$row->uraian_kegiatan?>|<?=$row->kode_output?>|<?=$row->uraian_output?>|<?=$row->kode_suboutput?>|<?=$row->uraian_suboutput?>|<?=$row->kode_komponen?>|<?=$row->uraian_komponen?>|<?=$row->kode_subkomponen?>|<?=$row->uraian_subkomponen?>|<?=$row_perencanaan->id?>"><i class="fa fa-recycle"></i></button>
															<button type="button" class="btn btn-sm btn-danger delete-perencanaan" title="Hapus <?=$row_perencanaan->kategori?>" id="<?=$row_perencanaan->tahun?>|<?=$row_perencanaan->kode_program?>|<?=$row_perencanaan->kode_kegiatan?>|<?=$row_perencanaan->kode_output?>|<?=$row_perencanaan->kode_rincian_output?>|<?=$row_perencanaan->kode_detail_ro?>|<?=$row_perencanaan->kode_sub_detail_ro?>|<?=$row_perencanaan->id?>"><i class="fa fa-trash"></i></button>
															<?php
														}
														?>
													</div>
													<?php
												}
												?>
											</td>
										</tr>
										<tr>
											<td class="hiddenRow" colspan="10">
												<div class="accordian-body collapse" id="tr-<?=$row_perencanaan->kode?>" data-parent="#dataTable-header">
													...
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
										</tr>
										<?php
									}
									echo "</table>";
								}
								?>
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
				$program     = $row->kode_program;
				$kegiatan    = $row->kode_program.'-'.$row->kode_kegiatan;
				$output      = $row->kode_program.'-'.$row->kode_kegiatan.'-'.$row->kode_output;
				$suboutput   = $row->kode_program.'-'.$row->kode_kegiatan.'-'.$row->kode_output.'-'.$row->kode_suboutput;
				$komponen    = $row->kode_program.'-'.$row->kode_kegiatan.'-'.$row->kode_output.'-'.$row->kode_suboutput.'-'.$row->kode_komponen;
				$subkomponen = $row->kode_program.'-'.$row->kode_kegiatan.'-'.$row->kode_output.'-'.$row->kode_suboutput.'-'.$row->kode_komponen.'-'.$row->kode_subkomponen;
			}
			?>
		</tbody>
	</table>
	<?php
} else {
	?>
	<div class="text-center">
		<br>
		<br>
		<br>
		<br>
		<img src="<?php echo base_url(); ?>not-found.png" style="width: 45%;">
	</div>
	<?php
}
?>

<script type="text/javascript">
	$(document).ready(function () {
		// $("#dataTable-header").dataTable({
		// 	"responsive": false,
		// 	"autoWidth": false,
		// 	"fixedHeader": false,
		// 	"paging":   false,
		// 	"ordering":   false,
		// 	"info": false,
		// 	// "scrollY": 700,
		// 	// "scrollX": true,
		// 	"searching":false
		// });
	});
</script>