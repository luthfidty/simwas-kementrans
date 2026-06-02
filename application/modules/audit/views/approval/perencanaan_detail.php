<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title"><i class="fa fa-building"></i> Daftar Usulan <?=$label?> TA <?=$tahun?> <b style="color: red;"><?=$unit_kerja->nama?></b></h3>
							</div>
							<div class="card-body">
								<div class="form-group row">
									<div class="col-sm-12">
										<table class="table table-striped table-sm" id="datatable2" style="font-size: 14px;">
											<thead>
												<tr class="tb-header-bg">
													<th>No</th>
													<th>Indikator PK</th>
													<th>Risiko Kejadian</th>
													<th>Risiko Penyebab</th>
													<th>Risiko Penanganan</th>
													<th>Rincian Output</th>
													<th>Anggaran</th>
													<th>Status</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												$t_anggaran = 0;
												foreach ($result_pengajuan as $row) 
												{
													if ($row->pelaksana_id == 1) 
													{
														$label = 'Tambah PKPP';
													}
													else
													{
														$label = 'Tambah PKPT';
													}
													$t_anggaran += $row->anggaran_nominal * 1;
													?>
													<tr>
														<td width="1%" align="center"><?=$no++?>.</td>
														<td><?=$row->indikator_pk?></td>
														<td><?=$row->risiko_kejadian?></td>
														<td><?=$row->risiko_penyebab?></td>
														<td><?=$row->risiko_penanganan?></td>
														<td><?=$row->rincian_output?></td>
														<td align="right"><?=rupiah($row->anggaran_nominal)?></td>
														<td align="center">
															<?php
															if ($row->status == 0) 
															{
																echo "<span class='badge badge-secondary'>Belum Diajukan</span>";
															}
															else if ($row->status == 1) 
															{
																echo "<span class='badge badge-warning'>Sedang Diajukan</span>";
															}
															else if ($row->status == 2) 
															{
																echo "<span class='badge badge-success'>Telah Disetujui</span>";
															}
															else if ($row->status == 3) 
															{
																echo "<span class='badge badge-success'>Telah Ditolak</span>";
															}
															?>
														</td>
													</tr>
													<?php
												}
												?>
											</tbody>
											<tfoot>
												<tr class="tb-header-bg">
													<td colspan="6" align="center">Total Rencana Anggaran</td>
													<td align="right"><?=rupiah($t_anggaran)?></td>
													<td colspan="1">&nbsp;</td>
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
	$(document).ready(function(){
		$('#form_modal').modal('show');	
		oTable = $("#datatable2").dataTable({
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