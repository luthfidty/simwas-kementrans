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
							<div class="col-sm-3">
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
							<div class="col-sm-3">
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
							<div class="col-sm-3">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('unit_kerja',$list_unit_kerja,set_value('unit_kerja',isset($default['unit_kerja']) ? $default['unit_kerja'] : $unit_kerja),'', "id='unit_kerja' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tim Kerja</label>
									<?=form_dropdown('tim_kerja',$list_tim_kerja,set_value('tim_kerja',isset($default['tim_kerja']) ? $default['tim_kerja'] : $tim_kerja),'', "id='tim_kerja' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Pegawai</label>
									<?=form_dropdown('auditor_id',$list_auditor,set_value('auditor_id',isset($default['auditor_id']) ? $default['auditor_id'] : $auditor_id),'', "id='auditor_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tipe Penugasan</label>
									<?=form_dropdown('tipe',$list_tipe,set_value('tipe',isset($default['tipe']) ? $default['tipe'] : $tipe),'', "id='tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Sub Tipe Penugasan</label>
									<?=form_dropdown('tipe_sub',$list_sub_tipe,set_value('tipe_sub',isset($default['tipe_sub']) ? $default['tipe_sub'] : $tipe_sub),'', "id='sub_tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Laporan</label>
									<?php
									$list_laporan = array(
										'ALL' => 'Pilih Semua', 
										'1' => 'Ada', 
										'0' => 'Belum Ada', 
									);
									?>
									<?=form_dropdown('laporan',$list_laporan,set_value('laporan',isset($default['laporan']) ? $default['laporan'] : $laporan),'', "class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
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
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-angle-double-right"></i> Daftar <?=$toolbar_title?></h3>
						<?php
						if ($this->auth->role_id() == 1 || $this->auth->role_id() == 7 || $this->auth->role_id() == 8 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 39) 
						{
							?>
							<div class="card-tools">
								<div class="btn-group">
									<button type="button" id="export-excel" class="btn btn-sm btn-warning"><i class="ion-ios-printer-outline"></i> Export Excel</button>
									<button type="button" id="download-lampiran" class="btn btn-sm btn-success"><i class="fa fa-download"></i> Download Semua Lampiran</button>
								</div>
							</div>
							<?php
						}
						?>
					</div>
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm" id="datatable" style="font-size: 14px;">
									<thead>
										<tr class="tb-header-bg">
											<th>No</th>
											<th>Satuan Kerja</th>
											<th>Tim Kerja</th>
											<th>Tugas</th>
											<th>File Laporan</th>
											<th>Waktu Pelaksanaan</th>
											<th>Surat Tugas</th>
											<th>Aksi</th>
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
												<td width="10%"><?=$row->tim_kerja?></td>
												<td width="35%"><?php if ($row->judul != '') { echo $row->judul; } else { echo $row->tugas; } ?></td>
												<td>
													<?php
													$this->db->select("COUNT(*) as jumlah");
													$this->db->from("z_audit_internal_lampiran");
													$this->db->where("internal_id",$row->id);
													$this->db->where("kategori","LAPORAN PENUGASAN");
													$this->db->where("deleted",0);
													$this->db->group_by("internal_id");
													$dokumen_laporan = $this->db->get()->row();
													if ($dokumen_laporan) 
													{
														if ($dokumen_laporan->jumlah > 0) 
														{
															echo "<span style='font-weight: 200;font-style: italic;color: blue;'><i class='ion-clipboard mr-1'></i> ".$dokumen_laporan->jumlah." Dokumen Laporan</span>";
														}
														else
														{
															$this->db->select("COUNT(*) as jumlah");
															$this->db->from("z_audit_internal_lampiran");
															$this->db->where("internal_id",$row->id);
															$this->db->where("kategori","DRAFT LAPORAN PENUGASAN");
															$this->db->where("deleted",0);
															$this->db->group_by("internal_id");
															$draft_laporan = $this->db->get()->row();
															if ($draft_laporan->jumlah > 0) 
															{
																echo "<span style='font-weight: 200;font-style: italic;color: orange;'><i class='ion-clipboard mr-1'></i> ".$draft_laporan->jumlah." Draft Laporan</span>";
															}
															else
															{
																if (strtotime($row->end_date) < strtotime(date('Y-m-d'))) 
																{
																	echo "<span style='font-weight: 400;color: red;'><i class='ion-clipboard mr-1'></i> Laporan Belum Tersedia</span>";
																}
																else
																{
																	echo "<span style='font-weight: 400;color: orange;'><i class='ion-clipboard mr-1'></i> Laporan Dalam Proses</span>";
																}
															}
														}
													}
													else
													{
														$this->db->select("COUNT(*) as jumlah");
														$this->db->from("z_audit_internal_lampiran");
														$this->db->where("internal_id",$row->id);
														$this->db->where("kategori","LAPORAN PENUGASAN");
														$this->db->where("deleted",0);
														$this->db->group_by("internal_id");
														$draft_laporan = $this->db->get()->row();
														if ($draft_laporan->jumlah > 0) 
														{
															echo "<span style='font-weight: 200;font-style: italic;color: orange;'><i class='ion-clipboard mr-1'></i> ".$draft_laporan->jumlah." Draft Laporan</span>";
														}
														else
														{
															$this->db->select("COUNT(*) as jumlah");
															$this->db->from("z_audit_internal_lampiran");
															$this->db->where("internal_id",$row->id);
															$this->db->where("kategori","DRAFT LAPORAN PENUGASAN");
															$this->db->where("deleted",0);
															$this->db->group_by("internal_id");
															$draft_laporan = $this->db->get()->row();
															if ($draft_laporan->jumlah > 0) 
															{
																echo "<span style='font-weight: 200;font-style: italic;color: orange;'><i class='ion-clipboard mr-1'></i> ".$draft_laporan->jumlah." Draft Laporan</span>";
															}
															else
															{
																if (strtotime($row->end_date) < strtotime(date('Y-m-d'))) 
																{
																	echo "<span style='font-weight: 400;color: red;'><i class='ion-clipboard mr-1'></i> Laporan Belum Tersedia</span>";
																}
																else
																{
																	echo "<span style='font-weight: 400;color: orange;'><i class='ion-clipboard mr-1'></i> Laporan Dalam Proses</span>";
																}
															}
														}
													}
													?>
												</td>
												<td width="15%">
													<?php
													if ($row->start_date == $row->end_date) 
													{
														?>
														<?=tanggal($row->start_date)?>
														<?php
													}
													else
													{
														?>
														<?=tanggal($row->start_date)?> - <?=tanggal($row->end_date)?>
														<?php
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
												</td>
												<td align="center">
													<button type="button" id="download-lampiran-single-<?=$row->id?>" class="btn btn-sm btn-default" title="Download Lampiran"><i class="fa fa-download"></i> Lampiran</button>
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

													$('#download-lampiran-single-<?=$row->id?>').bind('click', function(e) {
														e.preventDefault();
														window.open("<?php echo site_url();?>pepka/laporan/kegiatan_laporan_download_single/<?=base64_encode($row->id)?>","_blank");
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
			window.open("<?php echo site_url();?>pepka/laporan/kegiatan_laporan_excel/<?=base64_encode($unit_kerja)?>/<?=base64_encode($tim_kerja)?>/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($tipe)?>/<?=base64_encode($tipe_sub)?>/<?=base64_encode($laporan)?>","_blank");
		});	

		$('#download-lampiran').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url();?>pepka/laporan/kegiatan_laporan_download/<?=base64_encode($unit_kerja)?>/<?=base64_encode($tim_kerja)?>/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($tipe)?>/<?=base64_encode($tipe_sub)?>/<?=base64_encode($laporan)?>","_blank");
		});	
		
	});
</script>