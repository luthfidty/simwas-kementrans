<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-none border">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-3">
								<div class="form-group mb-0">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group mb-0">
									<label>Satuan Kerja</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group mb-0">
									<label>Status</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<label>&nbsp;</label>
								<button class="btn btn-default btn-sm btn-block" type="submit" value="cari" name="cari">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
			<div class="col-sm-12">
				<div class="card shadow-none border">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-angle-double-right"></i> Daftar Usulan PKPT/PKPP TA (<?=$tahun?>)</h3>
					</div>
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm" id="datatable" style="font-size: 14px;">
									<thead>
										<tr class="tb-header-bg">
											<th>No</th>
											<th>Tahun</th>
											<th>Kode Pengajuan</th>
											<th>Tanggal Pengajuan</th>
											<th>Unit Kerja</th>
											<th>Keterangan</th>
											<th>Jumlah Usulan</th>
											<th>Jumlah Anggaran</th>
											<th>Status</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no 		= 1;
										$t_usulan   = 0;
										$t_anggaran = 0;
										foreach ($result as $row) 
										{
											$jumlah_usulan = COUNT($this->pepka_program_kerja_model->get_list_program_kerja_usulan($row->kode));
											$t_usulan     += $jumlah_usulan * 1;
											$t_anggaran   += $row->jumlah_anggaran * 1;
											?>
											<tr>
												<td width="1%" align="center"><?=$no++?>.</td>
												<td><?=$row->tahun?></td>
												<td><?=$row->kode?></td>
												<td><?=tanggal2($row->tanggal)?></td>
												<td><?=$row->satuan_kerja?></td>
												<td><?=$row->keterangan?></td>
												<td align="center"><?=rupiah($jumlah_usulan)?></td>
												<td align="right"><?=rupiah($row->jumlah_anggaran)?></td>
												<td align="center">
													<?php
													if ($row->status == 0) {
														echo "<span class='badge badge-secondary'>Belum Diajukan</span>";
													} else if ($row->status == 1) {
														echo "<span class='badge badge-warning'>Sedang Diajukan</span>";
													} else if ($row->status == 2) {
														echo "<span class='badge badge-success'>Telah Disetujui</span>";
													} else if ($row->status == 3) {
														echo "<span class='badge badge-success'>Telah Ditolak</span>";
													}
													?>
												</td>
												<td align="center">
													<div class="btn-group">
														<button type="button" id="<?=$row->kode?>" class="btn btn-sm btn-warning detail" title="Detail Usulan"><i class="fa fa-search"></i></button>
														<?php
														if ($row->status != 2) {
															?>
															<button type="button" id="<?=$row->kode?>" class="btn btn-sm btn-primary approval" title="Approval Usulan"><i class="fa fa-check-circle"></i></button>
															<?php
														}
														?>
													</div>
												</td>
											</tr>
											<?php
										}
										?>
									</tbody>
									<tfoot>
										<tr class="tb-header-bg">
											<td colspan="6" align="center">Total</td>
											<td align="center"><?=rupiah($t_usulan)?></td>
											<td align="right"><?=rupiah($t_anggaran)?></td>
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
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"paging": false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

		$('.detail').on('click', function(e) {
			var kode = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>pepka/manajemen/program_kerja_pengajuan_detail/'+btoa(kode),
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
			e.preventDefault();
		});

		$('.approval').on('click', function(e) {
			var kode = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>pepka/manajemen/program_kerja_approval_manage/'+btoa(kode),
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
			e.preventDefault();
		});	
	});
</script>