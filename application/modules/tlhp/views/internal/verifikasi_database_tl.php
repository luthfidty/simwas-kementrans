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
$list_status = array(
	'ALL' => 'Pilih Semua', 
	'0' => 'Belum Verifikasi', 
	'1' => 'Sudah Verifikasi', 
);
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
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
									<?=form_dropdown('unit_kerja',$list_unit_kerja,set_value('unit_kerja',isset($default['unit_kerja']) ? $default['unit_kerja'] : $unit_kerja),'', "id='unit_kerja' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Status</label>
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
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-striped table-sm">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">No</td>
									<td>Tahun Audit</td>
									<td>Unit Kerja</td>
									<td>Nomor LHP</td>
									<td>Judul LHP</td>
									<td>Status Verifikasi</td>
									<td>Jumlah Temuan</td>
									<td>Nilai Temuan</td>
									<td align="center">Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$t_temuan = 0;
								$t_nilai_temuan = 0;
								foreach ($result as $row) 
								{
									$this->db->select("COUNT(c.id) as jumlah_temuan, SUM(c.nilai_temuan) as jumlah_nilai_temuan");
									$this->db->from("z_audit_internal a");
									$this->db->join("z_audit_internal_kksar b","a.id = b.internal_id");
									$this->db->join("z_audit_internal_kksar_temuan c","b.id = c.internal_kksar_id");
									$this->db->join("z_parameter_pegawai_inspektorat d","a.pelaksana_id = d.id","LEFT");
									$this->db->where("a.id",$row->id);
									$this->db->where("a.deleted",0);
									$this->db->where("b.deleted",0);
									$this->db->where("c.deleted",0);
									$this->db->where("b.tipe","INPUT");
									$this->db->where("b.kategori",3);
									$this->db->where("b.status",11);
									$this->db->where("c.database_tl",1);
									if ($tahun != 'ALL') 
									{
										$this->db->where("a.tahun",$tahun);
									}
									if ($unit_kerja != 'ALL') 
									{
										$this->db->where("a.pelaksana_id",$unit_kerja);
									}
									if ($status != 'ALL') 
									{
										$this->db->where("a.verifikasi_database_tl",$status);
									}
									$this->db->group_by("a.id");
									$temuan = $this->db->get()->row();
									$t_temuan += $temuan->jumlah_temuan;
									$t_nilai_temuan += $temuan->jumlah_nilai_temuan;
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td><?=$row->tahun?></td>
										<td><?=$row->unit_kerja?></td>
										<td><?=$row->lhp_nomor?></td>
										<td width="50%"><?=$row->lhp_judul?></td>
										<td>
											<?php
											if ($row->verifikasi_database_tl == 1) 
											{
												echo "<span class='badge badge-success'><i class='fa fa-check'></i> Sudah Verifikasi</span>";
											}
											else
											{
												echo "<span class='badge badge-warning'><i class='fa fa-times'></i> Belum Verifikasi</span>";
											}
											?>
										</td>
										<td align="center"><?=rupiah($temuan->jumlah_temuan)?></td>
										<td align="right"><?=rupiah($temuan->jumlah_nilai_temuan)?></td>
										<td width="20%" align="center">
											<div class="btn-group">
												<button type="button" class="btn btn-default btn-sm">Action</button>
												<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
													<span class="sr-only">Toggle Dropdown</span>
													<div class="dropdown-menu" role="menu">
														<a class="dropdown-item action-verifikasi-<?=$row->id?>" title="Verifikasi Data TL" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-reply" style="color: green;"></i> &nbsp;&nbsp;Verifikasi Data TL</a>
													</div>
												</button>
											</div>
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											// $('.action-ubah-<?=$row->id?>').bind('click', function(e) {
											// 	e.preventDefault();
											// 	window.location.replace("<?php echo site_url();?>tlhp/eksternal/lhp_add/<?=base64_encode($row->id)?>");
											// });	

											$('.action-verifikasi-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>tlhp/internal/verifikasi_aksi/<?=base64_encode($row->id)?>");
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
									<td align="center"><?=rupiah($t_temuan)?></td>
									<td align="right"><?=rupiah($t_nilai_temuan)?></td>
									<td>&nbsp;</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
	$(document).ready(function () {
		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			// 'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			// 'print'
			],
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();	

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.swalDefaultSuccess').click(function() {
			Toast.fire({
				icon: 'success',
				title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
			})
		});

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/eksternal/lhp_add");
		});	
	});
</script>