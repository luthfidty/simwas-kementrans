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
?>
<section class="content fs14">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title fc-primary fw800"><i class="fa fa-bookmark"></i> Rincian Data Tindak Lanjut</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm ffRoboto">
									<tr>
										<th width="20%">Tahun</th>
										<td width="1%">:</td>
										<td><?=$header->tahun_audit?></td>
									</tr>
									<tr>
										<th width="20%">No LHP</th>
										<td width="1%">:</td>
										<td><?=$header->nomor_lhp?></td>
									</tr>
									<tr>
										<th width="20%">Judul LHP</th>
										<td width="1%">:</td>
										<td><?=$header->judul_lhp?></td>
									</tr>
									<tr>
										<th width="20%">Judul Temuan</th>
										<td width="1%">:</td>
										<td><?=$header->judul_temuan?></td>
									</tr>
									<tr>
										<th width="20%">Nilai Temuan</th>
										<td width="1%">:</td>
										<td><?=rupiah($header->nilai_temuan)?></td>
									</tr>
									<tr>
										<th width="20%">Rekomendasi BPK</th>
										<td width="1%">:</td>
										<td><?=$header->judul_rekomendasi?></td>
									</tr>
									<tr>
										<th width="20%">Nilai Rekomendasi BPK</th>
										<td width="1%">:</td>
										<td><?=rupiah($header->nilai_rekomendasi)?></td>
									</tr>
									<tr>
										<th width="20%">Rekomendasi Satker</th>
										<td width="1%">:</td>
										<td><?=$header->judul_rekomendasi_satker?></td>
									</tr>
									<tr>
										<th width="20%">Nilai Rekomendasi Satker</th>
										<td width="1%">:</td>
										<td><?=rupiah($header->nilai_rekomendasi_satker)?></td>
									</tr>
									<tr>
										<th width="20%">Nama Eselon</th>
										<td width="1%">:</td>
										<td><?=$header->eselon?></td>
									</tr>
									<tr>
										<th width="20%">Nama Satker</th>
										<td width="1%">:</td>
										<td><?=$header->satker?></td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
if ($tindaklanjut) 
{
	?>
	<section class="content fs14">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card card-widget collapsed-card">
						<div class="card-header">
							<h3 class="card-title fc-primary fw800"><i class="ion ion-clipboard mr-1"></i> Daftar Tindak Lanjut Sebelumnya</h3>
							<div class="card-tools">
								<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
								</button>
								<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
								</button>
							</div>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-sm-12">
									<table class="table table-bordered table-sm fs14 ffRoboto">
										<thead class="fw800">
											<tr>
												<td align="center" class="align-middle" rowspan="2">No.</td>
												<td align="center" class="align-middle" rowspan="2" width="40%">Tindak Lanjut</td>
												<td align="center" class="align-middle" rowspan="2">Tanggal TL</td>
												<td align="center" class="align-middle" colspan="2">(%) Progress Penyelesaian TL</td>
												<td align="center" class="align-middle" rowspan="2" width="8%">Nilai</td>
												<td align="center" class="align-middle" rowspan="2" width="40%">Lampiran</td>
											</tr>
											<tr>
												<td align="center" class="align-middle">Ditetapkan Satker</td>
												<td align="center" class="align-middle">Ditetapkan ITJEN</td>
											</tr>
										</thead>
										<tbody>
											<?php
											$no = 1;
											foreach ($tindaklanjut as $row_tindaklanjut) 
											{
												$this->db->select("*", false);
												$this->db->from("z_audit_eksternal_lampiran");
												$this->db->where("kategori", "TINDAKLANJUT");
												$this->db->where("kode", $row_tindaklanjut->id);
												$this->db->where("deleted", 0);
												$lampiran = $this->db->get()->result();
												?>
												<tr>
													<td align="center" width="1%"><?=$no++?>.</td>
													<td>
														<?php
														if (trim($row_tindaklanjut->deskripsi) != '') 
														{
															echo $row_tindaklanjut->deskripsi;
														}
														else
														{
															echo $row_tindaklanjut->deskripsi_usulan;
														}
														?>
													</td>
													<td align="center"><?=tanggal($row_tindaklanjut->tanggal)?></td>
													<td align="center"><?php if (($row_tindaklanjut->progress_satker * 1) > 0) { echo $row_tindaklanjut->progress_satker.'%'; } else { echo '-'; } ?></td>
													<td align="center"><?php if (($row_tindaklanjut->progress_itjen * 1) > 0) { echo $row_tindaklanjut->progress_itjen.'%'; } else { echo '-'; } ?></td>
													<td align="right"><?=rupiah2($row_tindaklanjut->nilai)?></td>
													<td>
														<?php
														if ($lampiran) 
														{
															foreach ($lampiran as $row_lampiran) 
															{
																?>
																<i class="fa fa-paperclip"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/'.$row_lampiran->file_pendukung?>" target="_blank" title="<?= $row_lampiran->file_pendukung ?>"><?= custom_echo($row_lampiran->file_pendukung, 150) ?></a>
																<br>
																<?php
															}
														}
														else 
														{
															echo '-';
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
				</div>
			</div>
		</div>
	</section>
	<?php
}
?>