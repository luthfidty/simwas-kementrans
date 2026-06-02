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
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-3">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-filter"></i> Filter Kegiatan</h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="row">
										<div class="col-sm-6">
											<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
												<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_awal"/>
												<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
													<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
												</div>
											</div>
										</div>
										<div class="col-sm-6">
											<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
												<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_akhir"/>
												<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
													<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('unit_kerja',$list_unit_kerja,set_value('unit_kerja',isset($default['unit_kerja']) ? $default['unit_kerja'] : $unit_kerja),'', "id='unit_kerja' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Pegawai</label>
									<?=form_dropdown('auditor_id',$list_auditor,set_value('auditor_id',isset($default['auditor_id']) ? $default['auditor_id'] : $auditor_id),'', "id='auditor_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Status Laporan</label>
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
								<div class="form-group">
									<label>Bukti Serah Terima</label>
									<?php
									$list_serah_terima = array(
										'ALL' => 'Pilih Semua',
										'1' => 'Ada',
										'0' => 'Belum Ada',
									);
									?>
									<?=form_dropdown('serah_terima',$list_serah_terima,set_value('serah_terima',isset($default['serah_terima']) ? $default['serah_terima'] : $serah_terima),'', "class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Status Database TL</label>
									<?php
									$list_database_tl = array(
										'ALL' => 'Pilih Semua',
										'0' => 'Belum Masuk Database TL',
										'1' => 'Proses Penginputan',
										'2' => 'Sudah Masuk Database TL',
									);
									?>
									<?=form_dropdown('database_tl',$list_database_tl,set_value('database_tl',isset($default['database_tl']) ? $default['database_tl'] : $database_tl),'', "class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Program Prioritas</label>
									<?php
									$list_program_prioritas = array(
										'ALL' => 'Pilih Semua',
										'0' => 'Tidak',
										'1' => 'Ya',
									);
									?>
									<?=form_dropdown('program_prioritas',$list_program_prioritas,set_value('program_prioritas',isset($default['program_prioritas']) ? $default['program_prioritas'] : $program_prioritas),'', "class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<button class="btn btn-sm btn-default btn-block" type="submit" value="cari" name="cari">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>

			<div class="col-sm-9">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-building"></i> Daftar <?=$toolbar_title?></h3>
					</div>
					<div class="card-body pt-2">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-bordered table-hover table-sm" id="datatable">
									<thead>
										<tr>
											<th>No</th>
											<th>Satuan Kerja</th>
											<th>Tugas</th>
											<th>Waktu Pelaksanaan</th>
											<th>Bukti Serah Terima</th>
											<th>Status Laporan</th>
											<th>Status Database TL</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										foreach ($result as $row)
										{
											if ($row->lhp_id != '')
											{
												if ($row->verifikasi_database_tl == 1)
												{
													$status_database_tl = '<span class="fw200 fcgreen"><i class="fa fa-check-circle"></i> Sudah Masuk Database TL</span>';
												}
												else
												{
													$status_database_tl = '<span class="fw200 fcorange"><i class="fa fa-clock"></i> Proses Penginputan</span>';
												}
											}
											else
											{
												$status_database_tl = '<span class="fw200 fcred"><i class="fa fa-info-circle"></i> Belum Masuk Database TL</span>';
											}
											?>
											<tr>
												<td width="1%" align="center"><?=$no++?>.</td>
												<td width="10%"><?=$row->unit_kerja?></td>
												<td width="35%">
													<?php
													if ($row->program_prioritas == 1) {
														?>
														<span class="badge badge-success rounded-pill fs14"><i class="fa fa-check-circle mr-1"></i>Program Prioritas</span>
														<br>
														<?php
													}
													?>
													<?php if (trim($row->judul) != '') { echo $row->judul; } else { echo $row->tugas; }?>
													<br>
													<br>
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
												<td>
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
												<td>
													<?php
													$this->db->select("*");
													$this->db->from("z_audit_internal_lampiran");
													$this->db->where("internal_id",$row->id);
													$this->db->where("kategori","BUKTI SERAH TERIMA");
													$this->db->where("deleted",0);
													// $this->db->group_by("internal_id");
													$dokumen_serah_terima = $this->db->get()->result();
													if ($dokumen_serah_terima)
													{
														echo "<span style='font-weight: 200;font-style: italic;color: blue;'><i class='ion-clipboard mr-1'></i> ".COUNT($dokumen_serah_terima)." Bukti Serah Terima</span>";
													}
													else
													{
														echo "<span style='font-weight: 400;color: red;'><i class='ion-clipboard mr-1'></i> Bukti Serah Terima Belum Tersedia</span>";
													}
													?>
												</td>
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
												<td align="center">
													<?=$status_database_tl?>
												</td>
												<td width="8%" align="center">
													<?php
													if ($this->session->userdata('role_id') != 35) {
														?>
														<?php
														if ($row->lhp_id == '')
														{
															?>
															<button type="button" class="btn btn-sm btn-default mb-1 create-lhp" id="<?=$row->id?>" title="Buat LHP"><i class="fa fa-plus-circle fcblue"></i></button>
															<?php
														}

														if ($row->lhp_id != '')
														{
															if ($row->verifikasi_database_tl == 0)
															{
																?>
																<button type="button" class="btn btn-sm btn-default mb-1 checklist-lhp" id="<?=$row->id?>" title="Checklist Database TL LHP"><i class="fa fa-check-circle fcgreen"></i></button>
																<?php
															}
														}
														?>
														<?php
													}
													?>
													<button type="button" id="download-lampiran-single-<?=$row->id?>" class="btn btn-sm btn-default mb-1" title="Download Lampiran"><i class="fa fa-download"></i></button>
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
														window.open("<?php echo site_url();?>audit/laporan/kegiatan_laporan_download_single/<?=base64_encode($row->id)?>","_blank");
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

		$('.checklist-lhp').bind('click', function(e) {
			e.preventDefault();
			var internal_id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>tlhp/internal/monitoring_laporan_checklist/'+btoa(internal_id),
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

		$('.create-lhp').bind('click', function(e) {
			e.preventDefault();
			var internal_id = $(this).attr('id');
			window.open("<?php echo site_url();?>tlhp/internal/lhp_add?internal_id="+btoa(internal_id),"_blank");
		});
	});
</script>
