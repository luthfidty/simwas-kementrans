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
	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #0158b4;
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

$list_peran = array(
	'ALL' => 'Tampil Semua', 
	'1'   => 'Pejabat Penandatangan', 
);
?>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter Kegiatan</h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tipe Penugasan</label>
									<?= form_dropdown('tipe[]', $list_tipe, set_value('tipe', isset($default['tipe']) ? $default['tipe'] : $tipe), '', "id='tipe' class='form-control form-control-sm select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Sub Tipe Penugasan</label>
									<?=form_dropdown('tipe_sub',$list_sub_tipe,set_value('tipe_sub',isset($default['tipe_sub']) ? $default['tipe_sub'] : $tipe_sub),'', "id='sub_tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Pelaksana</label>
									<?= form_dropdown('pelaksana_id[]', $list_pelaksana, set_value('pelaksana_id', isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id), '', "id='pelaksana_id' class='form-control form-control-sm select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Nama Pegawai</label>
									<?=form_dropdown('auditor_id',$list_auditor,set_value('auditor_id',isset($default['auditor_id']) ? $default['auditor_id'] : $auditor_id),'', "id='auditor_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Peran Pegawai</label>
									<?=form_dropdown('peran',$list_peran,set_value('peran',isset($default['peran']) ? $default['peran'] : $peran),'', "id='peran' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Posisi Pegawai</label>
									<?=form_dropdown('posisi_id',$list_posisi,set_value('posisi_id',isset($default['posisi_id']) ? $default['posisi_id'] : $posisi_id),'', "id='posisi_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Satuan Kerja Pegawai</label>
									<?=form_dropdown('unit_kerja',$list_unit_kerja,set_value('unit_kerja',isset($default['unit_kerja']) ? $default['unit_kerja'] : $unit_kerja),'', "id='unit_kerja' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<button class="btn btn-default btn-sm btn-block" type="submit" value="cari" name="cari">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card border shadow-none">
					<!-- <div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-building"></i> Daftar <?=$toolbar_title?></h3>
						<div class="card-tools">
							<div class="btn-group">
								<button type="button" id="export-excel" class="btn btn-sm btn-warning"><i class="ion-ios-printer-outline"></i> Export Excel</button>
							</div>
						</div>
					</div> -->
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm" id="datatable">
									<thead>
										<tr class="tb-header-bg">
											<th>No</th>
											<th>Satuan Kerja</th>
											<th>Nama</th>
											<th>Posisi</th>
											<th>Tipe Penugasan</th>
											<th>Tugas</th>
											<th>Waktu Pelaksanaan</th>
											<th>Surat Tugas</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										foreach ($result as $row) 
										{
											?>
											<tr>
												<td width="1%" align="center"><?=$no++?>.</td>
												<td width="10%"><?=$row->unit_kerja?></td>
												<td><?php if ($peran != 'ALL') { echo $row->nama_pejabat_ttd; } else { echo $row->nama_auditor; } ?></td>
												<td width="10%"><?=$row->peran?></td>
												<td width="10%"><?=$row->tipe_penugasan?></td>
												<td width="35%"><?=$row->judul?></td>
												<td>
													<?php
													if ($row->start_date == $row->end_date) 
													{
														echo tanggal($row->start_date);
													}
													else
													{
														echo tanggal($row->start_date)." - ".tanggal($row->end_date);
													}
													?>
												</td>
												<td align="center">
													<?php
													if ($row->nomor_surat_tugas == '') 
													{
														?>
														<b style="color:red;cursor:pointer;">Surat Tugas Belum Tersedia</b>
														<?php
													}
													else
													{
														?>
														<b style="color:green;cursor:pointer;" id="modal-st-<?=$row->id?>-<?=$row->auditor_id?>"><?=$row->nomor_surat_tugas?></b>
														<?php
													}
													?>
													<br>
													<a href="<?=site_url()?>audit/manajemen/surat_tugas/?internal_id=<?=$row->id?>" class="btn bg-gradient-warning btn-xs" title="View Surat Tugas" target="_blank"><i class="fa fa-search"></i></a>
												</td>
											</tr>
											<script type="text/javascript">
												$(document).ready(function () {
													$('#modal-st-<?=$row->id?>-<?=$row->auditor_id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($row->id)?>',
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
				'excelHtml5',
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
			window.open("<?php echo site_url();?>audit/laporan/perencanaan_excel/<?=base64_encode($pelaksana_id)?>/<?=base64_encode($pelaksana_bidang_id)?>/<?=base64_encode($jenis)?>/<?=base64_encode($tahun)?>/<?=base64_encode($kategori)?>/<?=base64_encode($status)?>","_blank");
		});	
	});
</script>