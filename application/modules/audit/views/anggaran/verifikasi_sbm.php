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
$list_status = array(
	'ALL' => 'Pilih Semua', 
	'0' => 'Belum Diajukan', 
	'1' => 'Diajukan', 
	'2' => 'Disetujui', 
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
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-4">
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
							<div class="col-sm-4">
								<div class="form-group">
									<label>Pelaksana</label>
									<?=form_dropdown('pelaksana',$list_pelaksana,set_value('pelaksana',isset($default['pelaksana']) ? $default['pelaksana'] : $pelaksana),'', "id='pelaksana' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Tipe Penugasan</label>
									<?=form_dropdown('tipe',$list_tipe,set_value('tipe',isset($default['tipe']) ? $default['tipe'] : $tipe),'', "id='tipe_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Sub Tipe Penugasan</label>
									<?=form_dropdown('tipe_sub',$list_sub_tipe,set_value('tipe_sub',isset($default['tipe_sub']) ? $default['tipe_sub'] : $tipe_sub),'', "id='sub_tipe_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Status</label>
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
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-hover table-sm" style="font-size: 14px;">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">No</td>
									<td>Tugas</td>
									<td>Pelaksana Penugasan</td>
									<td>Surat Tugas</td>
									<td>Peserta</td>
									<td>Verifikasi</td>
									<td align="center">Status / Aksi</td>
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

									$this->db->select("COUNT(*) as jumlah");
									$this->db->from("z_audit_internal_spd_pegawai");
									$this->db->where("internal_id",$row->id);
									$this->db->where("jenis","SPJ");
									$this->db->where("deleted",0);
									$this->db->group_by("internal_id");
									$auditor_sbm = $this->db->get()->row();

									$this->db->select("a.*, b.nama as proposed, c.nama as approved");
									$this->db->from("z_audit_internal_surat_tugas a");
									$this->db->join("z_manajemen_auditor b","a.propose_by = b.users_id","LEFT");
									$this->db->join("z_manajemen_auditor c","a.approve_by = c.users_id","LEFT");
									$this->db->where("a.internal_id",$row->id);
									$surat_tugas = $this->db->get()->row();

									if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

									if ($row->status_pengajuan == 1) { $bg_status = '#ffc107'; } else if ($row->status_pengajuan == 2) { $bg_status = '#00a65a'; } else { $bg_status = '#6c757d'; }
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td width="45%">
											<?php
											if ($row->indikator_pk != '') 
											{
												?>
												<i class="ion-pin"></i> <b style="color: red;cursor: pointer;" id="modal-pkpt-<?=$row->id?>">Indikator PK :</b> <?=$row->indikator_pk?>
												<br>
												<i class="ion-pin"></i> <b style="color: red;">Rincian / Tahapan :</b> <?=$row->rincian_tahapan?>
												<br>
												<br>
												<?php
											}
											?>
											<b>ST :</b> <?=$row->tugas?>
											<?php
											$this->db->select("COUNT(*) as jumlah");
											$this->db->from("z_audit_internal_lampiran");
											$this->db->where("internal_id",$row->id);
											$this->db->where("kategori","DRAFT LAPORAN PENUGASAN");
											$this->db->where("deleted",0);
											$this->db->group_by("internal_id");
											$dokumen_draft_laporan = $this->db->get()->row();
											if ($dokumen_draft_laporan) 
											{
												if ($dokumen_draft_laporan->jumlah > 0) 
												{
													echo "<br><span style='font-weight: 200;font-style: italic;color: blue;'><i class='ion-clipboard mr-1'></i> ".$dokumen_draft_laporan->jumlah." Dokumen Draft Laporan</span>";
												}
											}
											?>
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
													echo "<br><span style='font-weight: 200;font-style: italic;color: blue;'><i class='ion-clipboard mr-1'></i> ".$dokumen_laporan->jumlah." Dokumen Laporan</span>";
												}
											}
											?>
											<?php
											$this->db->select("COUNT(*) as jumlah");
											$this->db->from("z_audit_internal_lampiran");
											$this->db->where("internal_id",$row->id);
											$this->db->where("kategori","FILE PENDUKUNG PENUGASAN");
											$this->db->where("deleted",0);
											$this->db->group_by("internal_id");
											$dokumen_pendukung = $this->db->get()->row();
											if ($dokumen_pendukung) 
											{
												if ($dokumen_pendukung->jumlah > 0) 
												{
													echo "<br><span style='font-weight: 200;font-style: italic;color: blue;'><i class='ion-clipboard mr-1'></i> ".$dokumen_pendukung->jumlah." File Pendukung</span>";
												}
											}
											?>
										</td>
										<td width="30%">
											<span class="badge badge-secondary" style="font-weight: 500;font-size: small;background: <?=$bg_tipe?>"><i class="fas fa-tags"></i> <?=$row->tipe_pengawasan?></span>
											<br>
											<i class="ion-clipboard"></i> <?=$row->sub_tipe_pengawasan?>
											<br>
											<i class="ion-radio-waves" style="color: green;"></i> <?=$row->pelaksana?>
											<br>
											<i class="ion-android-calendar"></i> <?=tanggal2($row->start_date)?> s/d <?=tanggal2($row->end_date)?>
											<br>
											<i class="ion-social-usd" style="color: green;"></i> <?php if ($row->jenis_anggaran == 1) { echo "Anggaran Itjen"; } else { echo "Anggaran Non Itjen"; } ?>
											<br>
											<i class="ion-android-pin" style="color: orange"></i> <?=$row->provinsi.', '.$row->lokasi?>
										</td>
										<td align="center">
											<b style="color:green;cursor:pointer;" id="modal-st-<?=$row->id?>"><?=$row->nomor_st?></b>
										</td>
										<td align="center">
											<?=rupiah($auditor->jumlah)?> Orang
											<br><a class="btn bg-gradient-warning btn-xs action-list-tim-<?=$row->id?>" title="View Tim"><i class="fa fa-search"></i></a>
										</td>
										<td align="center">
											<?=rupiah($auditor_sbm->jumlah)?> Orang
											<br><a class="btn bg-gradient-warning btn-xs action-list-tim-<?=$row->id?>" title="View Tim"><i class="fa fa-search"></i></a>
										</td>
										<td align="center" width="20%" style="background: <?=$bg_status?>">
											<?php
											if ($row->status_pengajuan == 1) 
											{
												?>
												<span class="badge badge-secondary" style="color: <?=$bg_status?>;background: white;">Diajukan</span>
												<br>
												<br>
												<a class="btn btn-sm btn-default action-tim-<?=$row->id?>" title="Verifikasi SBM" style="font-size: 14px;color: black;width: 100%;">Verifikasi SBM &nbsp;&nbsp;<i class="fa fa-arrow-right" style="color: black;"></i></a>
												<?php
											}
											else if ($row->status_pengajuan == 2) 
											{
												?>
												<span class="badge badge-secondary" style="color: <?=$bg_status?>;background: white;">Disetujui</span>
												<br>
												<br>
												<a class="btn btn-sm btn-default action-tim-<?=$row->id?>" title="Verifikasi SBM" style="font-size: 14px;color: black;width: 100%;">Verifikasi SBM &nbsp;&nbsp;<i class="fa fa-arrow-right" style="color: black;"></i></a>
												<?php
											}
											else
											{
												?>
												<span class="badge badge-secondary" style="color: <?=$bg_status?>;background: white;">Belum Diajukan</span>
												<?php
											}
											?>
											
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('#modal-st-<?=$row->id?>').bind('click', function(e) {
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

											$('.action-list-tim-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												$.ajax({
													url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_detail_tim/<?=base64_encode($row->id)?>',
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
												window.location.replace("<?php echo site_url();?>audit/anggaran/verifikasi_sbm_detail/<?=base64_encode($row->id)?>");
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
			// 'copyHtml5',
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

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_add");
		});	
	});
</script>