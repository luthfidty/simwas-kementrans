<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<div class="card card-danger card-outline card-outline-tabs" style="margin: 0px;">
							<div class="card-header p-0 border-bottom-0">
								<ul class="nav nav-tabs" id="pengajuan" role="tablist">
									<li class="nav-item">
										<a class="nav-link" id="lhp-tab" data-toggle="pill" href="#lhp" role="tab" aria-controls="lhp" aria-selected="false"><i class="fa fa-list-alt"></i> LHP</a>
									</li>
									<li class="nav-item">
										<a class="nav-link active" id="tl-tab" data-toggle="pill" href="#tl" role="tab" aria-controls="tl" aria-selected="true"><i class="fa fa-info-circle"></i> Tindak Lanjut</a>
									</li>
								</ul>
							</div>
							<div class="card-body">
								<div class="tab-content" id="pengajuanContent">
									<div class="tab-pane fade" id="lhp" role="tabpanel" aria-labelledby="lhp-tab">
										<table class="table table-sm table-striped">
											<tr>
												<th width="30%">Tahun</th>
												<td width="1%">:</td>
												<td><?=$header->tahun_audit?></td>
											</tr>
											<tr>
												<th width="30%">No LHP</th>
												<td width="1%">:</td>
												<td><?=$header->nomor_lhp?></td>
											</tr>
											<tr>
												<th width="30%">Judul LHP</th>
												<td width="1%">:</td>
												<td><?=$header->judul_lhp?></td>
											</tr>
											<tr>
												<th width="30%">Judul Temuan</th>
												<td width="1%">:</td>
												<td><?=$header->judul_temuan?></td>
											</tr>
											<tr>
												<th width="30%">Nilai Temuan</th>
												<td width="1%">:</td>
												<td><?=rupiah($header->nilai_temuan)?></td>
											</tr>
											<tr>
												<th width="30%">Rekomendasi BPK</th>
												<td width="1%">:</td>
												<td><?=$header->judul_rekomendasi?></td>
											</tr>
											<tr>
												<th width="30%">Nilai Rekomendasi BPK</th>
												<td width="1%">:</td>
												<td><?=rupiah($header->nilai_rekomendasi)?></td>
											</tr>
											<tr>
												<th width="30%">Rekomendasi Satker</th>
												<td width="1%">:</td>
												<td><?=$header->judul_rekomendasi_satker?></td>
											</tr>
											<tr>
												<th width="30%">Nilai Rekomendasi Satker</th>
												<td width="1%">:</td>
												<td><?=rupiah($header->nilai_rekomendasi_satker)?></td>
											</tr>
											<tr>
												<th width="30%">Nama Eselon</th>
												<td width="1%">:</td>
												<td><?=$header->eselon?></td>
											</tr>
											<tr>
												<th width="30%">Nama Satker</th>
												<td width="1%">:</td>
												<td><?=$header->satker?></td>
											</tr>
										</table>
									</div>
									<div class="tab-pane fade show active" id="tl" role="tabpanel" aria-labelledby="tl-tab">
										<center>
											<h5 style="background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);padding: 10px"><i class="ion ion-clipboard mr-1"></i> Daftar Tindak Lanjut</h5>
										</center>
										<table id="datatable-modal" class="table table-sm table-striped">
											<thead>
												<tr class="tb-header-bg">
													<td align="center" width="1%">No</td>
													<td>Tindak Lanjut</td>
													<td>Nilai Tindak Lanjut</td>
													<td>Tanggal Tindak Lanjut</td>
													<td>Status</td>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												$t_nilai_tindak_lanjut = 0;
												foreach ($tindaklanjut as $row) 
												{
													$t_nilai_tindak_lanjut += $row->nilai * 1;
													if ($row->status == 0) {
														$status_tl = 'Belum Diajukan';
														$status_tl_color = 'secondary';
													} else if ($row->status == 1) {
														$status_tl = 'Telah Diajukan';
														$status_tl_color = 'warning';
													} else if ($row->status == 2) {
														$status_tl = 'Telah Diterima PIC';
														$status_tl_color = 'primary';
													} else if ($row->status == 3) {
														$status_tl = 'Verifikasi Oleh PIC';
														$status_tl_color = 'success';
													} else if ($row->status == 4) {
														$status_tl = 'Diajukan Ke APIP';
														$status_tl_color = 'warning';
													} else if ($row->status == 5) {
														$status_tl = 'Dikembalikan Oleh PIC';
														$status_tl_color = 'danger';
													} else if ($row->status == 6) {
														$status_tl = 'Telah Diterima APIP';
														$status_tl_color = 'primary';
													} else if ($row->status == 7) {
														$status_tl = 'Verifikasi Oleh APIP';
														$status_tl_color = 'success';
													} else if ($row->status == 8) {
														$status_tl = 'Telah Ditetapkan Status TL';
														$status_tl_color = 'success';
													} else if ($row->status == 9) {
														$status_tl = 'Diajukan Validasi BPK';
														$status_tl_color = 'warning';
													} else if ($row->status == 10) {
														$status_tl = 'Dikembalikan Oleh APIP';
														$status_tl_color = 'danger';
													} else if ($row->status == 11) {
														$status_tl = 'Proses Pengajuan Selesai';
														$status_tl_color = 'success';
													} else {
														$status_tl = 'Belum Diajukan';
														$status_tl_color = 'secondary';
													}
													?>
													<tr>
														<td align="center" width="1%"><?=$no++?></td>
														<td><?=$row->deskripsi?></td>
														<td align="right"><?=rupiah($row->nilai)?></td>
														<td><?=tanggal($row->tanggal)?></td>
														<td align="center">
															<span class="badge badge-<?= $status_tl_color ?>"><?= $status_tl ?></span>
														</td>
													</tr>
													<?php
												}
												?>
											</tbody>
											<tfoot>
												<tr class="tb-header-bg">
													<td colspan="2" align="center">Total Nilai Tindak Lanjut</td>
													<td align="right"><?=rupiah($t_nilai_tindak_lanjut)?></td>
													<td colspan="2">&nbsp;</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	var oTable;
	$(document).ready(function(){
		$('#form_modal').modal('show');	
		oTable = $("#datatable-modal").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});
	});
</script>