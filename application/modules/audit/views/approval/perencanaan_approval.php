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
<?php
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_komentar"'); ?>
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
										<th width="20%">Nomor Pengajuan</th>
										<td width="1%">:</td>
										<td><?=$submission->kode?></td>
									</tr>
									<tr>
										<th width="20%">Tanggal Pengajuan</th>
										<td width="1%">:</td>
										<td><?=tanggal($submission->tanggal)?></td>
									</tr>
									<tr>
										<th width="20%">Keterangan</th>
										<td width="1%">:</td>
										<td><?=$submission->keterangan?></td>
									</tr>
									<tr>
										<th width="20%">Status</th>
										<td width="1%">:</td>
										<td>
											<?php
											if ($submission->status == 0) 
											{
												echo "<span class='badge badge-secondary'>Belum Diajukan</span>";
											}
											else if ($submission->status == 1) 
											{
												echo "<span class='badge badge-warning'>Sedang Diajukan</span>";
											}
											else if ($submission->status == 2) 
											{
												echo "<span class='badge badge-success'>Telah Disetujui</span>";
											}
											else if ($submission->status == 3) 
											{
												echo "<span class='badge badge-success'>Telah Ditolak</span>";
											}
											?>
										</td>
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
													<th>Indikator PK</th>
													<th>Risiko Kejadian</th>
													<th>Risiko Penyebab</th>
													<th>Risiko Penanganan</th>
													<th>Rincian Output</th>
													<th>Anggaran</th>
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
														<td><?=$row->indikator_pk?></td>
														<td><?=$row->risiko_kejadian?></td>
														<td><?=$row->risiko_penyebab?></td>
														<td><?=$row->risiko_penanganan?></td>
														<td><?=$row->rincian_output?></td>
														<td align="right"><?=rupiah($row->anggaran_nominal)?></td>
														<td><a class="btn bg-gradient-warning btn-xs action-detail-<?=$row->id?>" title="View Detail Usulan PKPT/PKPP"><i class="fa fa-search"></i></a></td>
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
														});
													</script>
													<?php
												}
												?>
											</tbody>
											<tfoot>
												<tr class="tb-header-bg">
													<td colspan="6" align="center">Total Rencana Anggaran</td>
													<td align="right"><?=rupiah($t_anggaran)?></td>
													<td>&nbsp;</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-2">
										<label class="form-label">List Komentar</label>
									</div>
									<div class="col-sm-10">
										<div id="body-komentar"></div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-2">
										<label class="form-label">Isi Komentar</label>
									</div>
									<div class="col-sm-8">
										<textarea type="text" rows="4" class="form-control" name="komentar" id="komentar" placeholder="Komentar"></textarea>
									</div>
									<div class="col-sm-2">
										<button id="save-komentar" type="button" class="btn btn-default btn-sm" title="Kirim Komentar" style="width: 100%;">Kirim Komentar <i class="ion-android-send"></i></button>
									</div>
								</div>

								<input type="hidden" name="label" value="<?=$label?>">
								<input type="hidden" name="unit_id" value="<?=$unit_id?>">
								<input type="hidden" name="tahun" value="<?=$tahun?>">
								<input type="hidden" name="kode_pengajuan" value="<?=$kode_pengajuan?>">
								<input type="hidden" name="pengajuan_id" value="<?=$submission->id?>">
								<input type="hidden" name="sender_id" value="<?=$submission->created_by?>">

								<?php
								if ($submission->status != 1) 
								{
									?>
									<div class="form-group row">
										<div class="col-sm-12">
											<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
										</div>
									</div>
									<?php
								}
								else
								{
									if ($this->auth->user_id() == 1 || $this->auth->user_id() == 158 || $this->auth->user_id() == 231 || $this->auth->user_id() == 250) 
									{
										?>
										<div class="form-group row">
											<div class="col-sm-4">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
											</div>
											<div class="col-sm-4">
												<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-red" name="tolak" value="submit" style="width: 100%;"><i class="fa fa-times"></i> Tolak</button>
											</div>
											<div class="col-sm-4">
												<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="setuju" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Setujui</button>
											</div>
										</div>
										<?php
									}
									else
									{
										?>
										<div class="form-group row">
											<div class="col-sm-12">
												<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
											</div>
										</div>
									<?php
									}
								}
								?>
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
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/approval/perencanaan");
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
				url: '<?php echo site_url('/audit/approval/save_komentar_perencanaan/') ?>',
				data: $('#form_komentar').serialize(),
				dataType: 'json',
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
				success: function (dt) {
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
			var pengajuan_id = '<?=base64_encode($submission->id)?>';
			var tentang 	 = '<?=base64_encode("PENGAJUAN USULAN PKPT")?>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('audit/approval/perencanaan_komentar') ?>"+"/"+pengajuan_id+"/"+tentang,
				dataType: "html",
				success: function(response_body) {
					$("#body-komentar").html(response_body);
				}
			});
		}, 2000);
	});
</script>