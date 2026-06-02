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
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('unit_id',$list_unit_kerja,set_value('unit_id',isset($default['unit_id']) ? $default['unit_id'] : $unit_id),'', "id='unit_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Status</label>
									<?php
									$list_status = array(
										'' => 'Pilih Semua', 
										'1' => 'Sedang Diajukan', 
										'2' => 'Telah Disetujui', 
										'3' => 'Telah Ditolak', 
									);
									?>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<label>&nbsp;</label>
								<button class="btn btn-secondary" type="submit" value="cari" name="cari" style="width: 100%;border-color: #b9b9b9;font-weight: 800;color: #5f5f5f;background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-building"></i> Daftar Usulan PKPT/PKPP TA <?=$tahun?></h3>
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
										$no = 1;
										$t_usulan   = 0;
										$t_anggaran = 0;
										foreach ($result as $row) 
										{
											$this->db->select("SUM(anggaran_nominal) as total_anggaran, COUNT(id) as total_usulan", false);
											$this->db->from("z_audit_internal_plan");
											// $this->db->where("deleted", 0);
											$this->db->where("status !=", 3);
											$this->db->where("kode_pengajuan", $row->kode);
											$perencanaan = $this->db->get()->row();

											$t_usulan   += $perencanaan->total_usulan * 1;
											$t_anggaran += $perencanaan->total_anggaran * 1;
											?>
											<tr>
												<td width="1%" align="center"><?=$no++?>.</td>
												<td><?=$row->tahun?></td>
												<td><?=$row->kode?></td>
												<td><?=tanggal($row->tanggal)?></td>
												<td><?=$row->unit_kerja?></td>
												<td><?=$row->keterangan?></td>
												<td align="center"><?=rupiah($perencanaan->total_usulan)?></td>
												<td align="right"><?=rupiah($perencanaan->total_anggaran)?></td>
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
												<td align="center">
													<div class="btn-group">
														<button type="button" id="detail-<?=$row->id?>" class="btn btn-sm btn-warning" title="Detail Usulan"><i class="ion-android-search"></i></button>
														<button type="button" id="approval-<?=$row->id?>" class="btn btn-sm btn-primary" title="Approval Usulan"><i class="ion-android-checkmark-circle"></i></button>
													</div>
												</td>
											</tr>
											<script type="text/javascript">
												$(document).ready(function () {
													$('#detail-<?=$row->id?>').bind('click', function(e) {
														$.ajax({
															url: '<?php echo site_url();?>audit/approval/perencanaan_detail/<?=base64_encode($row->kode)?>/<?=base64_encode($row->unit_id)?>/<?=base64_encode($row->tahun)?>',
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
													$('#approval-<?=$row->id?>').bind('click', function(e) {
														e.preventDefault();
														window.location.replace("<?php echo site_url();?>audit/approval/perencanaan_approval/<?=base64_encode($row->kode)?>");
													});	
												});
											</script>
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
		oTable = $("#datatable").dataTable({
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