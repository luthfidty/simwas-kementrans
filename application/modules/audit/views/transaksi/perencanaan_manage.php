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
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-building"></i> Daftar Usulan Pengajuan <?=$label?> TA <?=$tahun?> <b style="color: red;"><?=$unit_kerja->nama?></b></h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-lg-12">
								<table class="table table-striped table-sm">
									<tr>
										<th width="15%">Nomor Pengajuan</th>
										<td width="1%">:</td>
										<td><?=$submission->kode?></td>
									</tr>
									<tr>
										<th width="15%">Tanggal Pengajuan</th>
										<td width="1%">:</td>
										<td><?=tanggal($submission->tanggal)?></td>
									</tr>
									<tr>
										<th width="15%">Keterangan</th>
										<td width="1%">:</td>
										<td><?=$submission->keterangan?></td>
									</tr>
								</table>
							</div>
							<div class="col-lg-12">
								<div class="form-group row">
									<div class="col-sm-12">
										<table class="table table-striped table-sm" id="datatable" style="font-size: 14px;">
											<thead>
												<tr class="tb-header-bg">
													<th>No</th>
													<th>Bidang</th>
													<th>Indikator PK</th>
													<th>Risiko Kejadian</th>
													<th>Risiko Penyebab</th>
													<th>Risiko Penanganan</th>
													<th>Rincian Output</th>
													<th>Anggaran</th>
													<th>Status</th>
													<th>Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												$t_anggaran = 0;
												foreach ($result as $row) 
												{
													$t_anggaran += $row->anggaran_nominal * 1;
													?>
													<tr>
														<td width="1%" align="center"><?=$no++?>.</td>
														<td><?=$row->bidang?></td>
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
														<td>
															<div class="btn-group">
																<button type="button" class="btn bg-gradient-warning btn-xs action-detail-<?=$row->id?>" title="View Detail Usulan PKPT/PKPP">Detail</button>
																<button type="button" class="btn bg-gradient-red btn-xs action-revisi-<?=$row->id?>" title="Revisi Usulan PKPT/PKPP">Revisi</button>
															</div>
														</td>
													</tr>
													<script type="text/javascript">
														$(document).ready(function () {
															$('.action-detail-<?=$row->id?>').bind('click', function(e) {
																$.ajax({
																	url: '<?php echo site_url();?>audit/approval/perencanaan_detail_usulan/<?=base64_encode($row->kode)?>',
																	dataType: 'html',
																	beforeSend: function() {
																		$.blockUI({ css: { 
																			border: 'none', 
																			backgroundColor: '#000', 
																			'-webkit-border-radius': '10px', 
																			'-moz-border-radius': '10px', 
																			opacity: .5, 
																			color: '#fff'
																		} }); 
																	},
																	success: function (data) {
																		setTimeout(function(){ 
																			$.unblockUI();
																			$('#activator').html(data);
																		}, 500);
																	}
																});
															});

															$('.action-revisi-<?=$row->id?>').bind('click', function(e) {
																$.ajax({
																	url: '<?php echo site_url();?>audit/transaksi/perencanaan_revisi/<?=base64_encode($unit_id)?>/<?=base64_encode($tahun)?>/<?=base64_encode($row->id)?>',
																	dataType: 'html',
																	beforeSend: function() {
																		$.blockUI({ css: { 
																			border: 'none', 
																			backgroundColor: '#000', 
																			'-webkit-border-radius': '10px', 
																			'-moz-border-radius': '10px', 
																			opacity: .5, 
																			color: '#fff'
																		} }); 
																	},
																	success: function (data) {
																		setTimeout(function(){ 
																			$.unblockUI();
																			$('#activator').html(data);
																		}, 500);
																	}
																});
															});
														});
													</script>
													<?php
												}
												?>
											</tbody>
											<tfoot>
												<tr class="tb-header-bg">
													<td colspan="7" align="center">Total Rencana Anggaran</td>
													<td align="right"><?=rupiah($t_anggaran)?></td>
													<td colspan="2">&nbsp;</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-12">
										<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close()?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	
		$('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_pengajuan/<?=base64_encode($unit_id)?>/<?=base64_encode($tahun)?>");
		});	
		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"paging": false,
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