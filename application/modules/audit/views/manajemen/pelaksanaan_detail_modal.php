<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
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
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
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
</style>

<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?> | <b style="color: red;font-style: italic;"><?=$detail->kode?></b></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div style="margin: 10px;">
					<div class="form-group row">
						<div class="col-lg-12 col-sm-12">
							<div class="card card-danger card-outline card-outline-tabs">
								<div class="card-header p-0 border-bottom-0">
									<ul class="nav nav-tabs" id="pengajuan" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" id="info-tab" data-toggle="pill" href="#info" role="tab" aria-controls="info" aria-selected="true"><i class="fa fa-info-circle"></i> Info</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="tim-tab" data-toggle="pill" href="#tim" role="tab" aria-controls="tim" aria-selected="false"><i class="fa fa-users"></i> Tim Pelaksana <span data-toggle="tooltip" title="<?=rupiah($auditor->jumlah_auditor)?> Auditor" class="badge badge-primary"><?=rupiah($auditor->jumlah_auditor)?></span></a>
										</li>
									</ul>
								</div>
								<div class="card-body">
									<div class="tab-content" id="pengajuanContent">
										<div class="tab-pane fade show active" id="info" role="tabpanel" aria-labelledby="info-tab">
											<div class="row">
												<div class="col-sm-12">
													<h5 class="tb-header-bg" style="padding: 5px;text-align-last: center;color: #00bdbd;">PELAKSANAAN PENGAWASAN</h5>
												</div>
												<div class="col-sm-6">
													<table class="table table-striped">
														<tr>
															<th width="35%">Tahun Anggaran</th>
															<td width="1%">:</td>
															<td><?=$detail->tahun?></td>
														</tr>
														<tr>
															<th width="35%">Unit Kerja</th>
															<td width="1%">:</td>
															<td><?=$detail->unit_kerja?></td>
														</tr>
														<tr>
															<th width="35%">Tipe Pengawasan</th>
															<td width="1%">:</td>
															<td><?=$detail->tipe_pengawasan?></td>
														</tr>
														<tr>
															<th width="35%">Sub Tipe Pengawasan</th>
															<td width="1%">:</td>
															<td><?=$detail->sub_tipe_pengawasan?></td>
														</tr>
													</table>
												</div>
												<div class="col-sm-6">
													<table class="table table-striped">
														<tr>
															<th width="35%">Tujuan/Lokasi</th>
															<td width="1%">:</td>
															<td><?=$detail->provinsi?> - <?=$detail->tujuan?></td>
														</tr>
														<tr>
															<th width="35%">Periode Audit</th>
															<td width="1%">:</td>
															<td><?=$detail->periode?></td>
														</tr>
														<tr>
															<th width="35%">Tanggal Mulai</th>
															<td width="1%">:</td>
															<td><?=tanggal($detail->start_date)?></td>
														</tr>
														<tr>
															<th width="35%">Tanggal Selesai</th>
															<td width="1%">:</td>
															<td><?=tanggal($detail->end_date)?></td>
														</tr>
													</table>
												</div>
												<div class="col-sm-12">
													<h5 class="tb-header-bg" style="padding: 5px;text-align-last: center;color: #00bdbd;">DASAR PELAKSANAAN PENGAWASAN</h5>
												</div>
												<div class="col-sm-12">
													<table class="table table-striped">
														<tr>
															<th width="20%">Dasar Pengawasan</th>
															<td width="1%">:</td>
															<td><?=$detail->dasar?></td>
														</tr>
														<tr>
															<th width="20%">Tugas</th>
															<td width="1%">:</td>
															<td><?=$detail->tugas?></td>
														</tr>
														<tr>
															<th width="20%">Biaya</th>
															<td width="1%">:</td>
															<td><?=$detail->biaya?></td>
														</tr>
													</table>
												</div>
											</div>
										</div>
										<div class="tab-pane fade" id="tim" role="tabpanel" aria-labelledby="tim-tab">
											<div class="row">
												<div class="col-sm-12">
													<h5 class="tb-header-bg" style="padding: 5px;text-align-last: center;color: #00bdbd;">DAFTAR TIM PELAKSANA PELAKSANAAN PENGAWASAN</h5>
												</div>
												<div class="col-sm-12">
													<table class="table table-striped" id="datatable2">
														<thead>
															<tr class="tb-header-bg">
																<td align="center" width="1%">No</td>
																<td>Foto</td>
																<td>Nama Auditor</td>
																<td>Posisi</td>
																<td>Tanggal</td>
																<td>Jumlah Biaya</td>
															</tr>
														</thead>
														<tbody>
															<?php
															$no = 1;
															$total_biaya = 0;
															foreach ($result_auditor as $row) 
															{
																$total_biaya += $row->jumlah_biaya * 1;
																?>
																<tr>
																	<td align="center"><?=$no++?></td>
																	<td width="5%">
																		<?php
																		if ($row->foto == '') 
																		{
																			?>
																			<img src="<?=base_url()?>uploads/user.png?>" alt="Product Image" class="img-product" style="width: 30px;height: 30px;">
																			<?php
																		}
																		else
																		{
																			?>
																			<img src="<?=$row->foto?>" alt="Product Image" class="img-product" style="width: 30px;height: 30px;">
																			<?php
																		}
																		?>
																	</td>
																	<td><?=$row->auditor_nama?></td>
																	<td width="15%"><?=$row->posisi_nama?></td>
																	<td align="center"><?=tanggal($row->start_date)?> s.d <?=tanggal($row->end_date)?></td>
																	<td width="15%" align="right"><?=rupiah($row->jumlah_biaya)?></td>
																</tr>
																<?php
															}
															?>
														</tbody>
														<tfoot>
															<tr class="tb-header-bg">
																<td colspan="5" align="center">Total Biaya</td>
																<td align="right"><?=rupiah($total_biaya)?></td>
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
			<div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%">Close</button>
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