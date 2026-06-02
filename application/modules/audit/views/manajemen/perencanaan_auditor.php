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
	.table>tbody>tr.active>td, .table>tbody>tr.active>th, .table>tbody>tr>td.active, .table>tbody>tr>th.active, .table>tfoot>tr.active>td, .table>tfoot>tr.active>th, .table>tfoot>tr>td.active, .table>tfoot>tr>th.active, .table>thead>tr.active>td, .table>thead>tr.active>th, .table>thead>tr>td.active, .table>thead>tr>th.active {
		background-color: #00152c;
		color: white;
	}
</style>
<div id="floatmenu" class="label label-inverse">  
	<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Tim" ><i class="fa fa-plus"></i></button>
</div>

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-bookmark"></i> Detail Perencanaan Pengawasan</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<table class="table table-striped">
									<tr>
										<th width="15%">Tipe Audit</th>
										<td width="1%">:</td>
										<td><?=$detail->tipe_pengawasan?></td>
									</tr>
									<tr>
										<th width="15%">Satuan Kerja</th>
										<td width="1%">:</td>
										<td><?=$detail->satker?></td>
									</tr>
									<tr>
										<th width="15%">Tahun Audit</th>
										<td width="1%">:</td>
										<td><?=$detail->tahun?></td>
									</tr>
									<tr>
										<th width="15%">Tanggal Audit</th>
										<td width="1%">:</td>
										<td><?=tanggal($detail->start_date)?> s/d <?=tanggal($detail->end_date)?></td>
									</tr>
								</table>
							</div>
						</div>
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
									<td>Nama Auditor</td>
									<td>Posisi</td>
									<td>Jumlah Biaya</td>
									<td>Hari</td>
									<td>Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$total_biaya = 0;
								foreach ($result as $row) 
								{
									$total_biaya += $row->jumlah_biaya * 1;
									?>
									<tr>
										<td align="center"><?=$no++?></td>
										<td><?=$row->auditor_nama?></td>
										<td><?=$row->posisi_nama?></td>
										<td align="right"><?=rupiah($row->jumlah_biaya)?></td>
										<td align="center"><?=rupiah($row->jumlah_hari)?></td>
										<td width="20%">
											<a class="btn bg-gradient-default btn-md action-detail-<?=$row->id?>" title="Detail LHP Eksternal"><i class="fa fa-info-circle" style="color: gray;"></i></a>
											<a class="btn bg-gradient-default btn-md action-ubah-<?=$row->id?>" title="Ubah LHP Eksternal"><i class="fa fa-pencil-alt" style="color: green;"></i></a>
											<a onclick="return confirm('Anda yakin mau menghapus data Tim?')" href="<?php echo site_url();?>audit/manajemen/perencanaan_auditor_delete/<?=base64_encode($detail->id)?>/<?=base64_encode($row->id)?>" class="btn bg-gradient-default btn-md" title="Hapus Tim Pelaksanaan Pengawasan"><i class="fa fa-trash-alt" style="color: #dc3a4a;"></i></a>
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/manajemen/perencanaan_auditor_add/<?=base64_encode($id)?>/<?=base64_encode('edit')?>/<?=base64_encode($row->id)?>");
											});	

											$('.action-detail-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/manajemen/perencanaan_auditor_add/<?=base64_encode($id)?>/<?=base64_encode('detail')?>/<?=base64_encode($row->id)?>");
											});	
										});
									</script>
									<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr class="tb-header-bg">
									<td colspan="3" align="center">Total Biaya</td>
									<td align="right"><?=rupiah($total_biaya)?></td>
									<td colspan="2">&nbsp;</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
			<div class="col-12">
				<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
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

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/perencanaan_auditor_add/<?=base64_encode($detail->id)?>/<?=base64_encode('insert')?>");
		});	

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/perencanaan");
		});	
	});
</script>