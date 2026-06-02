<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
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
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Realisasi Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Realisasi Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('pelaksana',$list_pelaksana,set_value('pelaksana',isset($default['pelaksana']) ? $default['pelaksana'] : $pelaksana),'', "id='pelaksana' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Bidang</label>
									<?=form_dropdown('pelaksana_bidang',$list_pelaksana_bidang,set_value('pelaksana_bidang',isset($default['pelaksana_bidang']) ? $default['pelaksana_bidang'] : $pelaksana_bidang),'', "id='pelaksana_bidang' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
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
				<div class="card" style="overflow:auto;">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-building"></i> Daftar PKPT/PKPP TA <?=$tahun?></h3>
					</div>
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm" id="datatable" style="font-size: 14px;">
									<thead>
										<tr class="tb-header-bg">
											<th>No</th>
											<th>Tahun</th>
											<th>Rencana Penugasan</th>
											<th>Unit Kerja</th>
											<th>Bidang</th>
											<th>Indikator PK</th>
											<th>Risiko Kejadian</th>
											<th>Risiko Output</th>
											<th>Detail RO / Komponen</th>
											<th>Sub Detail RO</th>
											<th>Rincian Tahapan</th>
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
												<td>
													<?=$row->tahun?>
													<br>
													<br>
													<?php
													$this->db->select("COUNT(id) as jumlah_kegiatan", false);
													$this->db->from("z_audit_internal");
													$this->db->where("kode", $row->kode);
													$this->db->where("deleted", 0);
													$kegiatan = $this->db->get()->row();
													if ($row->status == 2 && $kegiatan->jumlah_kegiatan > 0)
													{
														echo "<span class='badge badge-primary'>Telah Terealisasi</span>";
														echo "<br>";
														echo "<br>";
														echo "<b><i class='fa fa-clock'></i> ".$kegiatan->jumlah_kegiatan." Kegiatan</b>";
													}
													?>
												</td>
												<td><?=tanggal($row->start_date)?> - <?=tanggal($row->end_date)?></td>
												<td><?=$row->unit_kerja?></td>
												<td><?=$row->unit_bidang?></td>
												<td><?=$row->indikator_pk?></td>
												<td><?=$row->risiko_kejadian?></td>
												<td><?=$row->rincian_output?></td>
												<td><?=$row->detail_ro?></td>
												<td><?=$row->sub_detail_ro?></td>
												<td><?=$row->rincian_tahapan?></td>
												<td align="right"><?=rupiah($row->anggaran_nominal)?></td>
												<td>
													<div class="btn-group">
														<button type="button" class="btn btn-sm btn-danger action-revisi-<?=$row->id?>" title="Revisi Usulan PKPT/PKPP"><i class="ion-ios-compose-outline"></i> Revisi</button>
														<button type="button" class="btn btn-sm btn-success action-realisasi-<?=$row->id?>" title="Ajukan ST PKPT/PKPP"><i class="ion-android-share"></i> Ajukan ST</button>
														<button type="button" class="btn btn-sm btn-warning action-detail-<?=$row->id?>" title="Detail Usulan PKPT/PKPP"><i class="ion-android-search"></i> Detail</button>
													</div>
												</td>
											</tr>
											<script type="text/javascript">
												$(document).ready(function () {
													$('.action-revisi-<?=$row->id?>').bind('click', function(e) {
														$.ajax({
															url: '<?php echo site_url();?>audit/transaksi/perencanaan_revisi/<?=base64_encode($row->pelaksana_id)?>/<?=base64_encode($row->tahun)?>/<?=base64_encode($row->id)?>',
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
													$('.action-realisasi-<?=$row->id?>').bind('click', function(e) {
														e.preventDefault();
														window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_step1_add/?plan_id=<?=$row->id?>");
													});
													// $('.action-realisasi-<?=$row->id?>').bind('click', function(e) {
													// 	$.ajax({
													// 		url: '<?php echo site_url();?>audit/transaksi/perencanaan_pelaksanaan/<?=base64_encode($row->pelaksana_id)?>/<?=base64_encode($row->tahun)?>/<?=base64_encode($row->id)?>',
													// 		dataType: 'html',
													// 		beforeSend: function() {
													// 			$.blockUI({ css: {
													// 				border: 'none',
													// 				backgroundColor: '#000',
													// 				'-webkit-border-radius': '10px',
													// 				'-moz-border-radius': '10px',
													// 				opacity: .5,
													// 				color: '#fff'
													// 			} });
													// 		},
													// 		success: function (data) {
													// 			setTimeout(function(){
													// 				$.unblockUI();
													// 				$('#activator').html(data);
													// 			}, 500);
													// 		}
													// 	});
													// });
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
											<td colspan="11" align="center">Total Rencana Anggaran</td>
											<td align="right"><?=rupiah($t_anggaran)?></td>
											<td>&nbsp;</td>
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
			"responsive": false,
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

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});
	});
</script>
