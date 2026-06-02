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
<div id="floatmenu" class="label label-inverse">  
	<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Non Pengawasan" data-toggle="modal" data-target="#modal-default"><i class="fa fa-plus"></i></button>
</div>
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
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Pelaksana</label>
									<?=form_dropdown('pelaksana',$list_pelaksana,set_value('pelaksana',isset($default['pelaksana']) ? $default['pelaksana'] : $pelaksana),'', "id='pelaksana' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker',$list_satker,set_value('satker',isset($default['satker']) ? $default['satker'] : $satker),'', "id='satker' class='form-control select2' style='width: 100%;'")?>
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
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-striped">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">No</td>
									<td>Kode</td>
									<td>Satuan Kerja</td>
									<td>Tugas</td>
									<td>Pelaksana</td>
									<td>Tgl Kegiatan</td>
									<td>Tim</td>
									<td>SPT & RO</td>
									<td>Dok Laporan</td>
									<td align="center">Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($result as $row) 
								{
									$this->db->select("COUNT(*) as jumlah");
									$this->db->from("z_audit_internal_auditor");
									$this->db->where("internal_id",$row->id);
									$this->db->where("deleted",0);
									$this->db->group_by("internal_id");
									$auditor = $this->db->get()->row();

									$this->db->select("*");
									$this->db->from("z_audit_internal_surat_tugas");
									$this->db->where("internal_id",$row->id);
									$surat_tugas = $this->db->get()->row();
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td><?=$row->kode?></td>
										<td width="30%"><?=$row->auditee?></td>
										<td width="30%"><?=$row->tugas?></td>
										<td><?=$row->pelaksana?></td>
										<td><?=tanggal($row->start_date)?> s.d <?=tanggal($row->end_date)?></td>
										<td align="center">
											<?=rupiah($auditor->jumlah)?>
											<br><a class="btn bg-gradient-warning btn-xs action-tim-<?=$row->id?>" title="View Team"><i class="fa fa-search"></i></a>
										</td>
										<td align="center">
											<?php
											if ($surat_tugas) 
											{
												if ($surat_tugas->status == 1) 
												{
													echo 'Sedang Diajukan';
												}
												else if ($surat_tugas->status == 3) 
												{
													echo 'Telah Dikembalikan';
												}
												else if ($surat_tugas->status == 4) 
												{
													echo $surat_tugas->nomor.'<br><b style="color:red;"><i class="fa fa-unlock"></i> (Unlocked)</b>';
												}
												else
												{
													echo $surat_tugas->nomor;
												}
											}
											else
											{
												echo "ST Belum dibuat";
											}
											?>
											<br><a class="btn bg-gradient-warning btn-xs action-st-<?=$row->id?>" title="View Surat Tugas"><i class="fa fa-search"></i></a>
										</td>
										<td></td>
										<td width="25%" align="center">
											<?php
											if ($surat_tugas->status == 2) 
											{
												?>
												<!-- <a class="btn bg-gradient-default btn-md action-detail-<?=$row->id?>" title="Detail Pelaksanaan Pengawasan"><i class="fa fa-info-circle" style="color: gray;"></i></a> -->
												<?php
											}
											else
											{
												?>
												<!-- <a class="btn bg-gradient-default btn-md action-detail-<?=$row->id?>" title="Detail Pelaksanaan Pengawasan"><i class="fa fa-info-circle" style="color: gray;"></i></a> -->
												<a class="btn bg-gradient-default btn-md action-ubah-<?=$row->id?>" title="Ubah Pelaksanaan Pengawasan"><i class="fa fa-pencil-alt" style="color: green;"></i></a>
												<a onclick="return confirm('Anda yakin mau menghapus data Pelaksanaan Non Pengawasan?')" href="<?php echo site_url();?>audit/manajemen/non_pelaksanaan_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-default btn-md" title="Hapus Pelaksanaan Non Pengawasan"><i class="fa fa-trash-alt" style="color: #dc3a4a;"></i></a>
												<?php
											}
											?>
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_add/<?=base64_encode($row->id)?>");
											});	
											
											$('.action-tim-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_auditor/<?=base64_encode($row->id)?>");
											});	

											$('.action-st-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/manajemen/non_pelaksanaan_surat_tugas/<?=base64_encode($row->id)?>");
											});	

											$('.action-detail-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($row->id)?>");
											});	
										});
									</script>
									<?php
								}
								?>
							</tbody>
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

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/non_pelaksanaan_add");
		});	
	});
</script>