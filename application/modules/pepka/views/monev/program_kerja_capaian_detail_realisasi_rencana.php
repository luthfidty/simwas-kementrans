<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content ffRoboto">
			<div class="modal-header modal-header-fix">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?= $toolbar_title ?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body fs14" style="margin-top: 55px;">
				<div class="table-container">
					<table class="table table-bordered table-sm" id="datatablex">
						<thead>
							<tr class="tb-header-bg">
								<th class="align-middle" align="center">No</th>
								<th class="align-middle" align="center">Satuan Kerja</th>
								<th class="align-middle" align="center">Tim Kerja</th>
								<th class="align-middle" align="center">Indikator PK</th>
								<th class="align-middle" align="center">Risiko</th>
								<th class="align-middle" align="center">Komponen</th>
								<th class="align-middle" align="center">Sub Komponen</th>
								<th class="align-middle" align="center">Rincian Tahapan</th>
								<th class="align-middle" align="center">Output/Produk/Hasil</th>
								<th class="align-middle" align="center">Rencana Mulai Penugasan</th>
								<th class="align-middle" align="center">Anggaran</th>
								<th class="align-middle" align="center">Realisasi</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$no = 1;
							foreach ($result as $row) {
								$list_st = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_st($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $row->kode);
							?>
								<tr data-toggle="collapse" data-target="#tr-<?= $row->kode ?>" aria-expanded="false" aria-controls="tr-<?= $row->kode ?>" class="accordion-toggle">
									<td align="center"><?= $no++ ?>.</td>
									<td><?= $row->satuan_kerja ?></td>
									<td><?= $row->tim_kerja ?></td>
									<td><?= $row->indikator_pk ?></td>
									<td><?= $row->risiko_kejadian ?></td>
									<td><?= $row->detail_ro ?></td>
									<td><?= $row->sub_detail_ro ?></td>
									<td><?= $row->rincian_tahapan ?></td>
									<td><?= $row->output ?></td>
									<td><?php if ($row->start_date == $row->end_date) {
											echo tanggal2($row->start_date);
										} else {
											echo tanggal2($row->start_date) . ' - ' . tanggal2($row->end_date);
										} ?></td>
									<td align="right"><?= rupiah2($row->anggaran_nominal) ?></td>
									<td align="center" width="1%"><span class="badge badge-success fs14"><?= COUNT($list_st) ?></span></td>
								</tr>
								<tr>
									<td class="hiddenRow p-0" colspan="12">
										<div class="accordian-body collapse" id="tr-<?= $row->kode ?>" data-parent="#datatablex">
											<table class="table table-bordered table-sm mb-0">
												<thead class="text-white" style="background: #445485;">
													<tr>
														<td class="align-middle" align="center">No</td>
														<td class="align-middle" align="center">Satuan Kerja</td>
														<td class="align-middle" align="center">Tim Kerja</td>
														<td class="align-middle" align="center">Tipe Penugasan</td>
														<td class="align-middle" align="center">Sub Tipe Penugasan</td>
														<td class="align-middle" align="center">Rencana Mulai Penugasan</td>
														<td class="align-middle" align="center">Tanggal Penugasan</td>
														<td class="align-middle" align="center">Nomor ST</td>
														<td class="align-middle" align="center">Judul Penugasan</td>
														<td class="align-middle" align="center">File Laporan</td>
														<td class="align-middle" align="center" width="1%">Aksi</td>
													</tr>
												</thead>
												<tbody class="bg-aliceblue">
													<?php
													$no_st = 1;
													foreach ($list_st as $row_st) {
														$this->db->select("*");
														$this->db->from("z_audit_internal_lampiran");
														$this->db->where("internal_id", $row_st->id);
														$this->db->where("kategori", "LAPORAN PENUGASAN");
														$this->db->where("deleted", 0);
														$this->db->group_by("internal_id");
														$dokumen_laporan = $this->db->get()->result();
														if ($dokumen_laporan) {
															$laporan = "<span class='text-success fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> " . COUNT($dokumen_laporan) . " Dokumen Laporan</span>";
														} else {
															if (strtotime($row_st->end_date) >= strtotime(date('Y-m-d'))) {
																$laporan = "<span class='text-warning fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> Laporan Dalam Proses</span>";
															} else {
																$laporan = "<span class='text-danger fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> Laporan Belum Tersedia</span>";
															}
														}
													?>
														<tr>
															<td align="center"><?= $no_st++ ?>.</td>
															<td><?= $row_st->satuan_kerja ?></td>
															<td><?= $row_st->tim_kerja ?></td>
															<td><?= $row_st->tipe_penugasan ?></td>
															<td><?= $row_st->sub_tipe_penugasan ?></td>
															<td><?php if ($row_st->start_date_plan == $row_st->end_date_plan) {
																	echo tanggal2($row_st->start_date_plan);
																} else {
																	echo tanggal2($row_st->start_date_plan) . ' - ' . tanggal2($row_st->end_date_plan);
																} ?></td>
															<td><?php if ($row_st->start_date == $row_st->end_date) {
																	echo tanggal2($row_st->start_date);
																} else {
																	echo tanggal2($row_st->start_date) . ' - ' . tanggal2($row_st->end_date);
																} ?></td>
															<td align="center"><?php if ($row_st->nomor_st == '') {
																					echo '-';
																				} else {
																					echo $row_st->nomor_st;
																				} ?></td>
															<td><?= $row_st->judul ?></td>
															<td align="center"><?= $laporan ?></td>
															<td align="center">
																<a href="<?= site_url() ?>audit/manajemen/surat_tugas/?internal_id=<?= $row_st->id ?>" class="btn btn-sm btn-warning" target="_blank"><i class="fa fa-search"></i></a>
															</td>
														</tr>
													<?php
													}
													?>
												</tbody>
											</table>
										</div>
									</td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
								</tr>
							<?php
							}
							?>

							<?php
							foreach ($result2 as $row2) {
								$list_nonst = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_nonst($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, $kategori, $row2->kode);
							?>
								<tr data-toggle="collapse" data-target="#tr-<?= $row2->kode ?>" aria-expanded="false" aria-controls="tr-<?= $row2->kode ?>" class="accordion-toggle">
									<td align="center"><?= $no++ ?>.</td>
									<td><?= $row2->satuan_kerja ?></td>
									<td><?= $row2->tim_kerja ?></td>
									<td><?= $row2->indikator_pk ?></td>
									<td><?= $row2->risiko_kejadian ?></td>
									<td><?= $row2->detail_ro ?></td>
									<td><?= $row2->sub_detail_ro ?></td>
									<td><?= $row2->rincian_tahapan ?></td>
									<td><?= $row2->output ?></td>
									<td><?php if ($row2->start_date == $row2->end_date) {
											echo tanggal2($row2->start_date);
										} else {
											echo tanggal2($row2->start_date) . ' - ' . tanggal2($row2->end_date);
										} ?></td>
									<td align="right"><?= rupiah2($row2->anggaran_nominal) ?></td>
									<td align="center" width="1%"><span class="badge badge-primary fs14"><?= COUNT($list_nonst) ?></span></td>
								</tr>
								<tr>
									<td class="hiddenRow p-0" colspan="12">
										<div class="accordian-body collapse" id="tr-<?= $row2->kode ?>" data-parent="#datatablex">
											<table class="table table-bordered table-sm mb-0">
												<thead class="text-white" style="background: #445485;">
													<tr>
														<td class="align-middle" align="center">No</td>
														<td class="align-middle" align="center">Rencana Mulai Penugasan</td>
														<td class="align-middle" align="center">Tanggal Realisasi</td>
														<td class="align-middle" align="center">File Pendukung</td>
														<td class="align-middle" align="center">Keterangan</td>
													</tr>
												</thead>
												<tbody class="bg-aliceblue">
													<?php
													$no_nonst = 1;
													foreach ($list_nonst as $row_nonst) {
														$lampiran = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_nonst_lampiran($row_nonst->id);
													?>
														<tr>
															<td align="center" width="1%"><?= $no_nonst++ ?>.</td>
															<td><?php if ($row_nonst->start_date_plan == $row_nonst->end_date_plan) {
																	echo tanggal2($row_nonst->start_date_plan);
																} else {
																	echo tanggal2($row_nonst->start_date_plan) . ' - ' . tanggal2($row_nonst->end_date_plan);
																} ?></td>
															<td><?php if ($row_nonst->start_date == $row_nonst->end_date) {
																	echo tanggal2($row_nonst->start_date);
																} else {
																	echo tanggal2($row_nonst->start_date) . ' - ' . tanggal2($row_nonst->end_date);
																} ?></td>
															<td width="40%">
																<?php
																if ($lampiran) {
																	foreach ($lampiran as $row_lampiran) {
																?>
																		<i class="fa fa-link fcgrey"></i> <a href="<?= base_url() . 'uploads/lampiran/' . $row_lampiran->file_pendukung ?>" target="_blank" style="overflow-wrap: anywhere;"><?= $row_lampiran->file_pendukung ?></a><br>
																<?php
																	}
																} else {
																	echo '<i class="fa fa-info-circle fcred"></i> <span>Lampiran tidak tersedia</span>';
																}
																?>
															</td>
															<td width="20%"><?= $row_nonst->keterangan ?></td>
														</tr>
													<?php
													}
													?>
												</tbody>
											</table>
										</div>
									</td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
									<td class="d-none"></td>
								</tr>
							<?php
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer ffRoboto fs14 justify-content-between">
				<button type="button" class="btn btn-sm btn-default btn-block" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		$('#form_modal').modal('show');

		$("#datatablex").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": false,
			"ordering": false,
			"paging": false,
			"info": false,
			"buttons": [
				'colvis',
				// 'copyHtml5',
				// 'csvHtml5',
				// 'excelHtml5',
				// 'pdfHtml5',
				// 'print'
			],
		});
	});
</script>