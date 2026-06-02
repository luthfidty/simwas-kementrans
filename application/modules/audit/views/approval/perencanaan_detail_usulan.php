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
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body p-0 ffRoboto fs14">
				<div class="row">
					<div class="col-12">
						<div class="form-group row">
							<div class="col-sm-12">
								<div class="card card-navy card-outline card-outline-tabs">
									<div class="card-header p-0 border-bottom-0">
										<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
											<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title fs14"><i class="ion-android-done-all" style="color: green;"></i> Detail PKPT/PKPP :</h3></li>
											<?php
											if ($revisi) 
											{
												$no_rev = 1;
												foreach ($revisi as $row_revisi) 
												{
													?>
													<li class="nav-item">
														<a class="nav-link" id="revisi-<?=$row_revisi->id?>-tab" data-toggle="pill" href="#revisi-<?=$row_revisi->id?>" role="tab" aria-controls="revisi-<?=$row_revisi->id?>" aria-selected="false"><b style="color: red;">Revisi <?=$no_rev++?></b></a>
													</li>
													<?php
												}
											}
											?>
											<li class="nav-item">
												<a class="nav-link active" id="recent-tab" data-toggle="pill" href="#recent" role="tab" aria-controls="recent" aria-selected="true"><b>Recent</b></a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="realisasi-tab" data-toggle="pill" href="#realisasi" role="tab" aria-controls="realisasi" aria-selected="false"><b style="color: green;">Realisasi Kegiatan <span class="badge badge-success"><?=COUNT($result)?></span></b></a>
											</li>
										</ul>
									</div>
									<div class="card-body" style="padding: 10px;">
										<div class="tab-content" id="custom-tabs-four-tabContent">
											<?php
											if ($revisi) 
											{
												$no_rev = 1;
												foreach ($revisi as $row_revisi) 
												{
													?>
													<div class="tab-pane fade" id="revisi-<?=$row_revisi->id?>" role="tabpanel" aria-labelledby="revisi-<?=$row_revisi->id?>-tab">
														<table class="table table-striped table-sm">
															<tr>
																<th width="20%">Kode</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->kode?></td>
															</tr>
															<tr>
																<th width="20%">Tahun</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->tahun?></td>
															</tr>
															<tr>
																<th width="20%">Unit Kerja</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->unit_kerja?></td>
															</tr>
															<tr>
																<th width="20%">Bidang</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->unit_bidang?></td>
															</tr>
															<tr>
																<th width="20%">Jenis</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->tipe_pengawasan?></td>
															</tr>
															<tr>
																<th width="20%">Indikator PK</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->indikator_pk?></td>
															</tr>
															<tr>
																<th width="20%">Kejadian Risiko</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->risiko_kejadian?></td>
															</tr>
															<tr>
																<th width="20%">Penyebab Risiko</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->risiko_penyebab?></td>
															</tr>
															<tr>
																<th width="20%">Penanganan Risiko</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->risiko_penanganan?></td>
															</tr>
															<tr>
																<th width="20%">Rincian Output</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->rincian_output?></td>
															</tr>
															<tr>
																<th width="20%">Indikator RO</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->indikator_ro?></td>
															</tr>
															<tr>
																<th width="20%">Detail RO</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->detail_ro?></td>
															</tr>
															<tr>
																<th width="20%">Sub Detail RO</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->sub_detail_ro?></td>
															</tr>
															<tr>
																<th width="20%">Rincian / Tahapan</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->rincian_tahapan?></td>
															</tr>
															<tr>
																<th width="20%">Tujuan</th>
																<td width="1%">:</td>
																<td><?=$row_revisi->tujuan?></td>
															</tr>
															<tr>
																<th width="20%">Anggaran</th>
																<td width="1%">:</td>
																<td><?=rupiah($row_revisi->anggaran_nominal)?></td>
															</tr>
															<tr>
																<th width="20%">Rencana Mulai Penugasan</th>
																<td width="1%">:</td>
																<td><?=tanggal($row_revisi->start_date)?> s/d <?=tanggal($row_revisi->end_date)?></td>
															</tr>
															<tr>
																<th width="20%">Rencana Penerbitan Laporan</th>
																<td width="1%">:</td>
																<td><?=tanggal($row_revisi->start_date_laporan)?> s/d <?=tanggal($row_revisi->end_date_laporan)?></td>
															</tr>
															<tr>
																<th width="20%">Perserta</th>
																<td width="1%">:</td>
																<td>
																	<table class="table table-striped table-bordered" width="100%">
																		<tr>
																			<td align="center" width="4%">No</td>
																			<td align="center">Nama Peserta</td>
																			<td align="center">Posisi</td>
																		</tr>
																		<?php
																		$no = 1;
																		$this->db->select("a.*, b.nama as nama_peserta, c.posisi_name as posisi_peserta", false);
																		$this->db->from("z_audit_internal_plan_auditor a");
																		$this->db->join("z_manajemen_auditor b","a.auditor_id = b.id");
																		$this->db->join("z_parameter_pengawasan_posisi c","a.posisi_id = c.id");
																		$this->db->where("a.deleted", 0);
																		$this->db->where("a.internal_id", $row_revisi->id);
																		$detail_auditor_revisi = $this->db->get()->result();
																		if ($detail_auditor_revisi) 
																		{
																			foreach ($detail_auditor_revisi as $row_auditor) 
																			{
																				?>
																				<tr>
																					<td align="center" width="1%"><?=$no++?></td>
																					<td><?=$row_auditor->nama_peserta?></td>
																					<td><?=$row_auditor->posisi_peserta?></td>
																				</tr>
																				<?php
																			}
																		}
																		?>
																	</table>
																</td>
															</tr>
														</table>
													</div>
													<?php
												}
											}
											?>
											<div class="tab-pane fade active show" id="recent" role="tabpanel" aria-labelledby="recent-tab">
												<table class="table table-striped table-sm">
													<tr>
														<th width="20%">Kode</th>
														<td width="1%">:</td>
														<td><?=$detail->kode?></td>
													</tr>
													<tr>
														<th width="20%">Tahun</th>
														<td width="1%">:</td>
														<td><?=$detail->tahun?></td>
													</tr>
													<tr>
														<th width="20%">Unit Kerja</th>
														<td width="1%">:</td>
														<td><?=$detail->unit_kerja?></td>
													</tr>
													<tr>
														<th width="20%">Bidang</th>
														<td width="1%">:</td>
														<td><?=$detail->unit_bidang?></td>
													</tr>
													<tr>
														<th width="20%">Jenis</th>
														<td width="1%">:</td>
														<td><?=$detail->tipe_pengawasan?></td>
													</tr>
													<tr>
														<th width="20%">Indikator PK</th>
														<td width="1%">:</td>
														<td><?=$detail->indikator_pk?></td>
													</tr>
													<tr>
														<th width="20%">Kejadian Risiko</th>
														<td width="1%">:</td>
														<td><?=$detail->risiko_kejadian?></td>
													</tr>
													<tr>
														<th width="20%">Penyebab Risiko</th>
														<td width="1%">:</td>
														<td><?=$detail->risiko_penyebab?></td>
													</tr>
													<tr>
														<th width="20%">Penanganan Risiko</th>
														<td width="1%">:</td>
														<td><?=$detail->risiko_penanganan?></td>
													</tr>
													<tr>
														<th width="20%">Rincian Output</th>
														<td width="1%">:</td>
														<td><?=$detail->rincian_output?></td>
													</tr>
													<tr>
														<th width="20%">Indikator RO</th>
														<td width="1%">:</td>
														<td><?=$detail->indikator_ro?></td>
													</tr>
													<tr>
														<th width="20%">Detail RO</th>
														<td width="1%">:</td>
														<td><?=$detail->detail_ro?></td>
													</tr>
													<tr>
														<th width="20%">Sub Detail RO</th>
														<td width="1%">:</td>
														<td><?=$detail->sub_detail_ro?></td>
													</tr>
													<tr>
														<th width="20%">Rincian / Tahapan</th>
														<td width="1%">:</td>
														<td><?=$detail->rincian_tahapan?></td>
													</tr>
													<tr>
														<th width="20%">Tujuan</th>
														<td width="1%">:</td>
														<td><?=$detail->tujuan?></td>
													</tr>
													<tr>
														<th width="20%">Anggaran</th>
														<td width="1%">:</td>
														<td><?=rupiah($detail->anggaran_nominal)?></td>
													</tr>
													<tr>
														<th width="20%">Rencana Mulai Penugasan</th>
														<td width="1%">:</td>
														<td><?=tanggal($detail->start_date)?> s/d <?=tanggal($detail->end_date)?></td>
													</tr>
													<tr>
														<th width="20%">Rencana Penerbitan Laporan</th>
														<td width="1%">:</td>
														<td><?=tanggal($detail->start_date_laporan)?> s/d <?=tanggal($detail->end_date_laporan)?></td>
													</tr>
													<tr>
														<th width="20%">Perserta</th>
														<td width="1%">:</td>
														<td>
															<table class="table table-striped table-bordered" width="100%">
																<tr>
																	<td align="center" width="4%">No</td>
																	<td align="center">Nama Peserta</td>
																	<td align="center">Posisi</td>
																</tr>
																<?php
																$no = 1;
																if ($detail_auditor) 
																{
																	foreach ($detail_auditor as $row) 
																	{
																		?>
																		<tr>
																			<td align="center" width="1%"><?=$no++?></td>
																			<td><?=$row->nama_peserta?></td>
																			<td><?=$row->posisi_peserta?></td>
																		</tr>
																		<?php
																	}
																}
																?>
															</table>
														</td>
													</tr>
												</table>
											</div>
											<div class="tab-pane fade" id="realisasi" role="tabpanel" aria-labelledby="realisasi-tab">
												<table id="datatable-realisasi" class="table table-bordered table-hover table-sm" style="font-size: 14px;">
													<thead>
														<tr class="tb-header-bg">
															<td align="center" width="1%">No</td>
															<td>Tugas</td>
															<td>Pelaksana Penugasan</td>
															<td>Surat Tugas</td>
															<td>Peserta</td>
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

															$this->db->select("a.*, b.nama as proposed, c.nama as approved");
															$this->db->from("z_audit_internal_surat_tugas a");
															$this->db->join("z_manajemen_auditor b","a.propose_by = b.users_id","LEFT");
															$this->db->join("z_manajemen_auditor c","a.approve_by = c.users_id","LEFT");
															$this->db->where("a.internal_id",$row->id);
															$surat_tugas = $this->db->get()->row();

															$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama");
															$this->db->from("z_audit_internal_lokasi a");
															$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
															$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
															$this->db->where("a.internal_id",$row->id);
															$this->db->where("a.deleted",0);
															$lokasi = $this->db->get()->result();

															if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }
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
																	<i class="ion-social-usd" style="color: green;"></i> <?php if ($row->jenis_anggaran == 1) { echo "Anggaran Itjen"; } else if ($row->jenis_anggaran == 2) { echo "Anggaran Non Itjen"; } else { echo "Tanpa Anggaran"; } ?>
																	<?php
																	if ($lokasi) 
																	{
																		foreach ($lokasi as $row_lokasi) 
																		{
																			?>
																			<br>
																			<i class="ion-android-pin" style="color: orange"></i> <?=$row_lokasi->provinsi_nama.', '.$row_lokasi->kota_nama?>
																			<?php
																		}
																	}
																	else
																	{
																		?>
																		<br>
																		<i class="ion-android-pin" style="color: orange"></i> <?=$row->provinsi.', '.$row->lokasi?>
																		<?php
																	}
																	?>
																</td>
																<td align="center" width="20%">
																	<?php
																	if ($surat_tugas) 
																	{
																		if ($surat_tugas->status == 1) 
																		{
																			echo "<b style='color:green;cursor:pointer;' id='modal-st-".$row->id."'>".$surat_tugas->nomor."</b>";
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
																			echo "<b style='color:green;cursor:pointer;' id='modal-st-".$row->id."'>".$surat_tugas->nomor."</b>";
																		}
																	}
																	else
																	{
																		echo "<span class='badge badge-default'>Penomoran ST Belum dibuat</span>";
																	}
																	?>
																	<?php
																	if ($surat_tugas->status == 0) 
																	{
																		?>
																		<br>
																		<br>
																		<span style="font-weight: 800;font-style: italic;"><i class="fa fa-clock" style="color: orange;"></i> Belum Diajukan</span>
																		<?php
																	}
																	else if ($surat_tugas->status == 1) 
																	{
																		if ($surat_tugas->propose_by != '0') 
																		{
																			?>
																			<br>
																			<br>
																			<span style="font-weight: 200;font-style: italic;"><i class="fa fa-clock" style="color: orange;"></i> Diajukan Oleh <?=$surat_tugas->proposed?></span>
																			<?php
																		}
																	}
																	else if ($surat_tugas->status == 2) 
																	{
																		if ($surat_tugas->approve_by != '0') 
																		{
																			?>
																			<br>
																			<br>
																			<span style="font-weight: 200;font-style: italic;"><i class="fa fa-check" style="color: green;"></i> Disetujui Oleh <?=$surat_tugas->approved?></span>
																			<?php
																		}
																	}
																	else if ($surat_tugas->status == 3) 
																	{
																		if ($surat_tugas->approve_by != '0') 
																		{
																			?>
																			<br>
																			<br>
																			<span style="font-weight: 200;font-style: italic;"><i class="fa fa-times" style="color: red;"></i> Ditolak Oleh <?=$surat_tugas->approved?></span>
																			<?php
																		}
																	}
																	?>
																	<br><a href="<?=site_url()?>audit/manajemen/surat_tugas/?internal_id=<?=$row->id?>" class="btn bg-gradient-warning btn-xs" title="View Surat Tugas" target="_blank"><i class="fa fa-search"></i></a>
																</td>
																<td align="center">
																	<?=rupiah($auditor->jumlah)?> Orang
																</td>
															</tr>
															<script type="text/javascript">
																$(document).ready(function () {
																	$('#modal-pkpt-<?=$row->id?>').bind('click', function(e) {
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

																	// $('#modal-st-<?=$row->id?>').bind('click', function(e) {
																	// 	e.preventDefault();
																	// 	$.ajax({
																	// 		url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($row->id)?>',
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

																	$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																		e.preventDefault();
																		window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_add/<?=base64_encode($row->id)?>");
																	});	

																	$('.action-tim-<?=$row->id?>').bind('click', function(e) {
																		e.preventDefault();
																		window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_auditor/<?=base64_encode($row->id)?>");
																	});	

																	$('.action-hapus-<?=$row->id?>').bind('click', function(e) {
																		e.preventDefault();
																		var setuju = confirm('Anda yakin mau menghapus data Pelaksanaan Pengawasan?');
																		if(setuju==true)
																		{
																			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_delete/<?=base64_encode($row->id)?>");
																		}
																	});

																	$('.action-st-<?=$row->id?>').bind('click', function(e) {
																		e.preventDefault();
																		window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_surat_tugas/<?=base64_encode($row->id)?>");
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

																	$('.action-mapping-pkpt-<?=$row->id?>').bind('click', function(e) {
																		e.preventDefault();
																		$.ajax({
																			url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_mapping_usulan/<?=base64_encode($row->id)?>',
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

																	$('.action-unmapping-pkpt-<?=$row->id?>').bind('click', function(e) {
																		e.preventDefault();
																		var setuju = confirm('Anda yakin unMapping data Pelaksanaan Pengawasan?');
																		if(setuju==true)
																		{
																			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_unmapping_usulan/<?=base64_encode($row->id)?>");
																		}
																	});

																	$('.action-detail-<?=$row->id?>').bind('click', function(e) {
																		e.preventDefault();
																		window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($row->id)?>");
																	});	

																	$('.action-laporan-<?=$row->id?>').bind('click', function(e) {
																		e.preventDefault();
																		window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan/<?=base64_encode($row->id)?>");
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
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	
		oTable = $("#datatable-realisasi").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'csvHtml5',
			],
		});
	});
</script>