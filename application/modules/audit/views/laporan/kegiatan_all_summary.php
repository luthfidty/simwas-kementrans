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
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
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
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter Kegiatan</h3>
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
									<label>Tipe Penugasan</label>
									<?=form_dropdown('tipe',$list_tipe,set_value('tipe',isset($default['tipe']) ? $default['tipe'] : $tipe),'', "id='tipe_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Sub Tipe Penugasan</label>
									<?=form_dropdown('tipe_sub',$list_sub_tipe,set_value('tipe_sub',isset($default['tipe_sub']) ? $default['tipe_sub'] : $tipe_sub),'', "id='sub_tipe_id' class='form-control select2' style='width: 100%;'")?>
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
					</div>
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-bordered table-sm" id="datatable" style="font-size: 14px;">
									<thead>
										<tr class="tb-header-bg">
											<th style="text-align-last: center;">No</th>
											<th style="text-align-last: center;">Satuan Kerja</th>
											<th style="text-align-last: center;">Jumlah Penugasan</th>
											<th style="text-align-last: center;">Laporan Tersedia</th>
											<th style="text-align-last: center;">Laporan Dalam Proses</th>
											<th style="text-align-last: center;">Laporan Belum Tersedia</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										$t_kegiatan = 0;
										$t_laporan_tersedia = 0;
										$t_laporan_proses = 0;
										$t_laporan_belum_tersedia = 0;
										foreach ($result as $row) 
										{
											$jumlah_laporan_tersedia[$row->pelaksana_id] = 0;
											$jumlah_laporan_proses[$row->pelaksana_id] = 0;
											$this->db->select("a.*, c.file_pendukung, c.kategori as kategori_laporan", false);
											$this->db->from("z_audit_internal a");
											$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id","LEFT");
											$this->db->join("z_audit_internal_lampiran c","a.id = c.internal_id AND c.kategori = 'LAPORAN PENUGASAN'","LEFT");
											$this->db->where("b.status", 2);
											$this->db->where("a.deleted", 0);
											if ($tipe != 'ALL') 
											{
												$this->db->where("a.tipe_id",$tipe);
											}
											if ($tipe_sub != 'ALL') 
											{
												$this->db->where("a.sub_tipe_id",$tipe_sub);
											}
											$this->db->where("a.start_date BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
											$this->db->where("a.pelaksana_id",$row->pelaksana_id);
											$this->db->group_by("a.id");
											$dokumen_laporan[$row->pelaksana_id] = $this->db->get()->result();
											foreach ($dokumen_laporan[$row->pelaksana_id] as $row_laporan[$row->pelaksana_id]) 
											{
												if ($row_laporan[$row->pelaksana_id]->file_pendukung != '') 
												{
													$jumlah_laporan_tersedia[$row->pelaksana_id] += 1;
													$jumlah_laporan_proses[$row->pelaksana_id] += 0;
												}
												else
												{
													if (strtotime($row_laporan[$row->pelaksana_id]->end_date) < strtotime(date('Y-m-d'))) 
													{
														$jumlah_laporan_tersedia[$row->pelaksana_id] += 0;
														$jumlah_laporan_proses[$row->pelaksana_id] += 0;
													}
													else
													{
														$jumlah_laporan_tersedia[$row->pelaksana_id] += 0;
														$jumlah_laporan_proses[$row->pelaksana_id] += 1;
													}
												}
											}

											$jumlah_laporan_belum_tersedia[$row->pelaksana_id] = $row->jumlah_kegiatan - $jumlah_laporan_proses[$row->pelaksana_id] - $jumlah_laporan_tersedia[$row->pelaksana_id];

											$t_kegiatan += $row->jumlah_kegiatan;
											$t_laporan_tersedia += $jumlah_laporan_tersedia[$row->pelaksana_id];
											$t_laporan_proses += $jumlah_laporan_proses[$row->pelaksana_id];
											$t_laporan_belum_tersedia += $jumlah_laporan_belum_tersedia[$row->pelaksana_id];

											?>
											<tr>
												<td width="1%" align="center"><?=$no++?>.</td>
												<td width="20%"><?=$row->unit_kerja?></td>
												<td align="center">
													<?=$row->jumlah_kegiatan?> 
													<a class="btn bg-gradient-warning btn-xs action-all-<?=$row->pelaksana_id?>" title="View Detail"><i class="fa fa-search"></i></a>
												</td>
												<td align="center">
													<?=$jumlah_laporan_tersedia[$row->pelaksana_id]?> 
													<a class="btn bg-gradient-warning btn-xs action-done-<?=$row->pelaksana_id?>" title="View Detail"><i class="fa fa-search"></i></a>
												</td>
												<td align="center">
													<?=$jumlah_laporan_proses[$row->pelaksana_id]?> 
													<a class="btn bg-gradient-warning btn-xs action-progress-<?=$row->pelaksana_id?>" title="View Detail"><i class="fa fa-search"></i></a>
												</td>
												<td align="center">
													<?=$jumlah_laporan_belum_tersedia[$row->pelaksana_id]?> 
													<a class="btn bg-gradient-warning btn-xs action-pending-<?=$row->pelaksana_id?>" title="View Detail"><i class="fa fa-search"></i></a>
												</td>
											</tr>
											<script type="text/javascript">
												$(document).ready(function () {
													$('.action-all-<?=$row->pelaksana_id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>audit/laporan/kegiatan_laporan_detail_all/<?=base64_encode('ALL')?>/<?=base64_encode($row->pelaksana_id)?>/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($tipe)?>/<?=base64_encode($tipe_sub)?>',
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

													$('.action-done-<?=$row->pelaksana_id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>audit/laporan/kegiatan_laporan_detail_all/<?=base64_encode('DONE')?>/<?=base64_encode($row->pelaksana_id)?>/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($tipe)?>/<?=base64_encode($tipe_sub)?>',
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

													$('.action-progress-<?=$row->pelaksana_id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>audit/laporan/kegiatan_laporan_detail_all/<?=base64_encode('PROGRESS')?>/<?=base64_encode($row->pelaksana_id)?>/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($tipe)?>/<?=base64_encode($tipe_sub)?>',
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

													$('.action-pending-<?=$row->pelaksana_id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>audit/laporan/kegiatan_laporan_detail_all/<?=base64_encode('PENDING')?>/<?=base64_encode($row->pelaksana_id)?>/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($tipe)?>/<?=base64_encode($tipe_sub)?>',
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
										<tr style="background: aquamarine;font-weight: 800;">
											<td colspan="2" align="center">Total</td>
											<td align="center"><?=$t_kegiatan?></td>
											<td align="center"><?=$t_laporan_tersedia?></td>
											<td align="center"><?=$t_laporan_proses?></td>
											<td align="center"><?=$t_laporan_belum_tersedia?></td>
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
		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});
		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"iDisplayLength": 50,
			"buttons": [
			'colvis',
			'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			// 'print'
			],
		});

		$('#tipe_id').on('change', function() {
			var tipe_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/get_sub_tipe')?>",
				dataType: "json",
				data: {tipe_id: tipe_id},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#sub_tipe_id').html(html);
				},
			});
		});
		
		$('#export-excel').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url();?>audit/laporan/kegiatan_laporan_excel/<?=base64_encode($unit_kerja)?>/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($tipe)?>/<?=base64_encode($tipe_sub)?>/<?=base64_encode($laporan)?>","_blank");
		});	
	});
</script>