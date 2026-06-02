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
	<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Rencana Pengawasan" data-toggle="modal" data-target="#modal-default"><i class="fa fa-plus"></i></button>
</div>
<?php
$list_status = array(
	'ALL' => 'Pilih Semua', 
	'0' => 'Belum Diajukan', 
	'1' => 'Diajukan', 
	'2' => 'Disetujui', 
	'3' => 'Ditolak', 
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
									<label>Status</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tipe Pengawasan</label>
									<?=form_dropdown('tipe',$list_tipe,set_value('tipe',isset($default['tipe']) ? $default['tipe'] : $tipe),'', "id='tipe' class='form-control select2' style='width: 100%;'")?>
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
									<td>Tipe</td>
									<td>Tgl Kegiatan</td>
									<td>Tim</td>
									<td>Status</td>
									<td align="center">Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($result as $row) 
								{
									$this->db->select("COUNT(*) as jumlah");
									$this->db->from("z_audit_internal_plan_auditor");
									$this->db->where("internal_id",$row->id);
									$this->db->where("deleted",0);
									$this->db->group_by("internal_id");
									$auditor = $this->db->get()->row();
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td><?=$row->kode?></td>
										<td width="30%"><?=$row->auditee?></td>
										<td width="30%"><?=$row->tugas?></td>
										<td><?=$row->tipe_pengawasan?></td>
										<td><?=tanggal($row->start_date)?> s.d <?=tanggal($row->end_date)?></td>
										<td align="center">
											<?=rupiah($auditor->jumlah)?>
											<br><a class="btn bg-gradient-warning btn-xs action-tim-<?=$row->id?>" title="View Team"><i class="fa fa-search"></i></a>
										</td>
										<td>
											<?php
											if ($row->status == 0) 
											{
												echo "Belum Diajukan";
											}
											else if ($row->status == 1) 
											{
												echo "<span style='color:orange;font-weight:600;'>Diajukan Oleh ".$row->proposed." Sedang Menunggu Approval</span>";
											}
											else if ($row->status == 2) 
											{
												echo "<span style='color:green;font-weight:600;'>Telah Disetujui Oleh ".$row->approved."</span>";
											}
											else if ($row->status == 3) 
											{
												echo "<span style='color:red;font-weight:600;'>Telah Ditolak Oleh ".$row->approved."</span>";
											}
											?>
										</td>
										<td width="25%" align="center">
											<?php
											if ($row->status == 2) 
											{
												?>
												<a class="btn bg-gradient-default btn-md action-detail-<?=$row->id?>" title="Detail Rencana Pengawasan"><i class="fa fa-info-circle" style="color: gray;"></i></a>
												<?php
											}
											else
											{
												?>
												<a class="btn bg-gradient-default btn-md action-detail-<?=$row->id?>" title="Detail Rencana Pengawasan"><i class="fa fa-info-circle" style="color: gray;"></i></a>
												<a class="btn bg-gradient-default btn-md action-ubah-<?=$row->id?>" title="Ubah Rencana Pengawasan"><i class="fa fa-pencil-alt" style="color: green;"></i></a>
												<a onclick="return confirm('Anda yakin mau menghapus data Reviu?')" href="<?php echo site_url();?>audit/manajemen/perencanaan_delete/<?=$row->id?>" class="btn bg-gradient-default btn-md" title="Hapus Rencana Pengawasan"><i class="fa fa-trash-alt" style="color: #dc3a4a;"></i></a>
												<?php
											}
											?>
											
											<?php
											if ($row->status == 0) 
											{
												$list_pengajuan = array(
													''  => '--- Pilih ---', 
													'1' => 'Ajukan', 
												);
												?>
												<?=form_dropdown('pengajuan',$list_pengajuan,set_value('pengajuan',isset($default['pengajuan']) ? $default['pengajuan'] : $detail->pengajuan),'', "id='pengajuan' class='form-control' onchange='getValuePengajuan_$row->id(this)' style='width: 100%;'")?>
												<?php
											}
											else if ($row->status == 1) 
											{
												$list_pengajuan_approval = array(
													''  => '--- Pilih ---', 
													'1' => 'Manage Pengajuan', 
												);
												?>
												<?=form_dropdown('pengajuan',$list_pengajuan_approval,set_value('pengajuan',isset($default['pengajuan']) ? $default['pengajuan'] : $detail->pengajuan),'', "id='pengajuan' class='form-control' onchange='getValuePengajuan_$row->id(this)' style='width: 100%;'")?>
												<?php
											}
											else if ($row->status == 3) 
											{
												$list_pengajuan_notapprove = array(
													''  => '--- Pilih ---', 
													'1' => 'Ajukan Kembali', 
												);
												?>
												<?=form_dropdown('pengajuan',$list_pengajuan_notapprove,set_value('pengajuan',isset($default['pengajuan']) ? $default['pengajuan'] : $detail->pengajuan),'', "id='pengajuan' class='form-control' onchange='getValuePengajuan_$row->id(this)' style='width: 100%;'")?>
												
												<?php
											}
											?>
										</td>
									</tr>
									<script type="text/javascript">
										function getValuePengajuan_<?=$row->id?>(value) {
											var selectedText = value.options[value.selectedIndex].innerHTML;
											var selectedValue = value.value;
											if (selectedValue == 1) 
											{
												$.ajax({
													url: '<?php echo site_url();?>audit/manajemen/perencanaan_pengajuan/<?=$row->id?>',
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
											}
										}
										
										$(document).ready(function () {
											$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/manajemen/perencanaan_add/<?=base64_encode($row->id)?>");
											});	
											$('.action-detail-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												$.ajax({
													url: '<?php echo site_url();?>audit/manajemen/perencanaan_pengajuan/<?=$row->id?>/detail',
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
											$('.action-tim-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/manajemen/perencanaan_auditor/<?=base64_encode($row->id)?>");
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
			window.location.replace("<?php echo site_url();?>audit/manajemen/perencanaan_add");
		});	
	});
</script>