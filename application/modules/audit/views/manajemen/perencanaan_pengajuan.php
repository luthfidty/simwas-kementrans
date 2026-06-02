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
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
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
													<h5 class="tb-header-bg" style="padding: 5px;text-align-last: center;color: #00bdbd;">PERENCANAAN PENGAWASAN</h5>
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
														<tr>
															<th width="35%">Status Pengawasan</th>
															<td width="1%">:</td>
															<td>
																<?php
																if ($detail->status == 0) 
																{
																	echo "Belum Diajukan";
																}
																else if ($detail->status == 1) 
																{
																	echo "<span style='color:orange;font-weight:600;'>Diajukan Oleh ".$detail->proposed." Sedang Menunggu Approval</span>";
																}
																else if ($detail->status == 2) 
																{
																	echo "<span style='color:green;font-weight:600;'>Telah Disetujui Oleh ".$detail->approved."</span>";
																}
																else if ($detail->status == 3) 
																{
																	echo "<span style='color:red;font-weight:600;'>Telah Ditolak Oleh ".$detail->approved."</span>";
																}
																?>
															</td>
														</tr>
													</table>
												</div>
												<div class="col-sm-6">
													<table class="table table-striped">
														<tr>
															<th width="35%">Satuan Kerja</th>
															<td width="1%">:</td>
															<td><?=$detail->satker?></td>
														</tr>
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
													<h5 class="tb-header-bg" style="padding: 5px;text-align-last: center;color: #00bdbd;">DASAR PERENCANAAN PENGAWASAN</h5>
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
															<th width="20%">Sasaran Pengawasan</th>
															<td width="1%">:</td>
															<td><?=$detail->sasaran?></td>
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
													<h5 class="tb-header-bg" style="padding: 5px;text-align-last: center;color: #00bdbd;">DAFTAR TIM PELAKSANA PERENCANAAN PENGAWASAN</h5>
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

					<div class="form-group row">
						<div class="col-lg-12 col-sm-12">
							<div class="card direct-chat direct-chat-primary">
								<div class="card-header">
									<h3 class="card-title"><i class="fa fa-comment-alt"></i> List Komentar</h3>
									<div class="card-tools">
										<span data-toggle="tooltip" title="<?=$komentar->jumlah_komentar?> Comment" class="badge badge-primary"><?=$komentar->jumlah_komentar?></span>
										<button type="button" class="btn btn-tool" data-card-widget="collapse">
											<i class="fas fa-minus"></i>
										</button>
									</div>
								</div>
								<div class="card-body">
									<div class="direct-chat-messages" style="max-height: 250px;height: auto;">
										<?php
										if ($komentar_result) 
										{
											foreach ($komentar_result as $row) 
											{
												if ($row->created_by == $this->auth->user_id()) 
												{
													$position  = 'right';
													$position2 = 'right';
													$position3 = 'left';
												}
												else
												{
													$position  = '';
													$position2 = 'left';
													$position3 = 'right';
												}

												$exOn  = explode(" ", $row->created_on);
												$exJam = explode(":", $exOn[1]);

												if ($exJam[0] <= 12) 
												{
													$time_format = 'AM';
												}
												else
												{
													$time_format = 'PM';
												}

												if ($row->foto != '') 
												{
													$foto = $row->foto;
												}
												else
												{
													$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
												}

												if ($row->nama != '') 
												{
													$sender_name = $row->nama;
												}
												else
												{
													$sender_name = $row->display_name;
												}
												?>
												<div class="direct-chat-msg <?=$position?>">
													<div class="direct-chat-infos clearfix">
														<span class="direct-chat-name float-<?=$position2?>"><?=$sender_name?></span>
														<span class="direct-chat-timestamp float-<?=$position3?>"><?=tanggal($row->created_on)?> <?=$exJam[0]?> : <?=$exJam[1]?> <?=$time_format?></span>
													</div>
													<img class="direct-chat-img" src="<?=$foto?>" alt="message user image">
													<div class="direct-chat-text">
														<?=$row->message?>
													</div>
												</div>
												<?php
											}
										}
										else
										{
											?>
											<center>
												<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data komentar tidak tersedia :(</h6>
											</center>
											<?php
										}
										?>
									</div>
								</div>
							</div>
						</div>
					</div>

					<?php
					if ($type != 'detail') 
					{
						if ($detail->status == 0 || $detail->status == 1 || $detail->status == 3) 
						{
							?>
							<div class="form-group row">
								<label class="col-sm-1 col-form-label"><b style="color: red;"></b> Komentar</label>
								<div class="col-sm-11">
									<textarea type="text" rows="4" class="form-control" name="note" id="note" placeholder="Komentar Pengajuan Rencana Pengawasan"></textarea>
								</div>
							</div>
							<?php
						}
					}
					?>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="internal_id" value="<?=$id?>">
				<?php
				if ($type != 'detail') 
				{
					if ($detail->status == 0) 
					{
						?>
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-warning" name="submit" value="submit">Ajukan Rencana Pengawasan <i class="fa fa-arrow-right"></i></button>
						<?php
					}
					else if ($detail->status == 1) 
					{
						?>
						<button type="submit" onclick="return confirm('Apakah anda yakin pengajuan perencanaan pengawasan akan ditolak?')" class="btn btn-danger" name="tolak" value="submit">Tolak Pengajuan <i class="fa fa-times"></i></button>
						<button type="submit" onclick="return confirm('Apakah anda yakin pengajuan perencanaan pengawasan akan diterima?')" class="btn btn-success" name="terima" value="submit">Terima Pengajuan <i class="fa fa-check"></i></button>
						<?php
					}
					else if ($detail->status == 3) 
					{
						?>
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-warning" name="ajukan" value="submit">Ajukan Kembali Rencana Pengawasan <i class="fa fa-arrow-right"></i></button>
						<?php
					}
					else
					{
						?>
						<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%">Close</button>
						<?php
					}
				}
				else
				{
					?>
					<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%">Close</button>
					<?php
				}
				?>
			</div>
			<?php echo form_close()?>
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