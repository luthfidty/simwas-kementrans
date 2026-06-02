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
							<div class="col-sm-4">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('pelaksana_id',$list_unit_kerja,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Bidang</label>
									<?=form_dropdown('pelaksana_bidang_id',$list_unit_bidang,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='pelaksana_bidang_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Jenis</label>
									<?=form_dropdown('jenis',$list_jenis,set_value('jenis',isset($default['jenis']) ? $default['jenis'] : $jenis),'', "id='jenis' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Kategori</label>
									<?php
									$list_kategori = array(
										'ALL'  => 'Pilih Semua', 
										'PKPP' => 'PKPP', 
										'PKPT' => 'PKPT', 
									);
									?>
									<?=form_dropdown('kategori',$list_kategori,set_value('kategori',isset($default['kategori']) ? $default['kategori'] : $kategori),'', "id='kategori' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Status</label>
									<?php
									$list_status = array(
										'ALL' 	   => 'Pilih Semua', 
										'0' => 'Belum Diajukan', 
										'1' => 'Sedang Diajukan', 
										'2' => 'Telah Disetujui', 
										'3' => 'Telah Ditolak', 
									);
									?>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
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
						<h3 class="card-title"><i class="fa fa-building"></i> Daftar <?=$toolbar_title?></h3>
						<div class="card-tools">
							<div class="btn-group">
								<button type="button" id="export-excel" class="btn btn-sm btn-warning"><i class="ion-ios-printer-outline"></i> Export Excel</button>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm" id="datatable" style="font-size: 14px;">
									<thead>
										<tr class="tb-header-bg">
											<th>No</th>
											<th>Bidang</th>
											<th>Indikator PK</th>
											<th>Risiko Kejadian</th>
											<th>Rincian Output</th>
											<th>Sub Detail RO</th>
											<th>Rincian Tahapan</th>
											<th>Anggaran</th>
											<th>Status</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										$t_anggaran = 0;
										foreach ($result_pkpt as $row) 
										{
											$t_anggaran += $row->anggaran_nominal * 1;

											$this->db->select("*", false);
											$this->db->from("z_audit_internal_plan");
											$this->db->where("deleted", 0);
											$this->db->where("revisi", 1);
											$this->db->where("kode", $row->kode);
											$revisi = $this->db->get()->result();
											?>
											<tr>
												<td width="1%" align="center"><?=$no++?>.</td>
												<td><?=$row->bidang?></td>
												<td><?=$row->indikator_pk?></td>
												<td><?=$row->risiko_kejadian?></td>
												<td><?=$row->rincian_output?></td>
												<td><?=$row->sub_detail_ro?></td>
												<td><?=$row->rincian_tahapan?></td>
												<td align="right"><?=rupiah($row->anggaran_nominal)?></td>
												<td align="center">
													<?php
													if ($row->status == 2 && $row->realisasi == 1) 
													{
														echo "<span class='badge badge-primary'>Telah Terealisasi</span>";
													}
													else
													{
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
													}
													?>
													<?php
													if ($revisi) 
													{
														?>
														<br>
														<br>
														<b style="color: red;font-style: italic;"><i class="ion-refresh"></i> <?=COUNT($revisi)?> × Revisi</b>
														<?php
													}
													?>
												</td>
												<td align="center" width="8%">
													<button type="button" class="btn btn-sm btn-warning action-detail-<?=$row->id?>" title="Detail Usulan"><i class="ion-android-search"></i></button>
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
		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});
		$('#export-excel').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url();?>audit/laporan/perencanaan_excel/<?=base64_encode($pelaksana_id)?>/<?=base64_encode($pelaksana_bidang_id)?>/<?=base64_encode($jenis)?>/<?=base64_encode($tahun)?>/<?=base64_encode($kategori)?>/<?=base64_encode($status)?>","_blank");
		});	
	});
</script>