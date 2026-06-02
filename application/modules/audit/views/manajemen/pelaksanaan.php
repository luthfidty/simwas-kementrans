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
	.dropdown-menu-style {
		font-size: 14px;
		border-bottom: 1px dashed #c1c1c1;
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

	.alert-danger {
		color: white;
		-webkit-animation: danger 1000ms infinite;
		-moz-animation: danger 1000ms infinite;
		-o-animation: danger 1000ms infinite;
		animation: danger 1000ms infinite;
	}

	@-webkit-keyframes danger {
		0% { background-color: #f86d7a; -webkit-box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; -webkit-box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; -webkit-box-shadow: 0 0 3px #f86d7a; }
	}

	@-moz-keyframes danger {
		0% { background-color: #f86d7a; -moz-box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; -moz-box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; -moz-box-shadow: 0 0 3px #f86d7a; }
	}

	@-o-keyframes danger {
		0% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
	}

	@keyframes danger {
		0% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
	}
</style>
<?php
if ($this->auth->role_id() != 4)
{
	?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Pelaksanaan Penugasan" data-toggle="modal" data-target="#modal-default"><i class="fa fa-plus"></i></button>
	</div>
	<?php
}
?>

<?php
$list_status = array(
	'ALL' => 'Pilih Semua',
	'0' => 'Belum Diajukan',
	'1' => 'Diajukan',
	'2' => 'Disetujui',
	'3' => 'Selesai',
	'4' => 'Ditolak',
);

$list_sort = array(
	'ALL' 			 => 'Pilih Semua',
	'nomor'   	 => 'Nomor Surat Tugas',
	'start_date' => 'Tanggal Penugasan',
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
									<label>Pelaksana</label>
									<?=form_dropdown('pelaksana',$list_pelaksana,set_value('pelaksana',isset($default['pelaksana']) ? $default['pelaksana'] : $pelaksana),'', "id='pelaksana' class='form-control select2' style='width: 100%;'")?>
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
							<div class="col-sm-3">
								<div class="form-group">
									<label>Urutkan Berdasarkan</label>
									<?=form_dropdown('sort_by',$list_sort,set_value('sort_by',isset($default['sort_by']) ? $default['sort_by'] : $sort_by),'', "id='sort_by' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<!-- <div class="col-sm-2">
								<div class="form-group">
									<label>Status</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div> -->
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
				<div class="card card-navy card-outline card-outline-tabs">
					<div class="card-header p-0 border-bottom-0">
						<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
							<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title"><i class="ion-android-done-all fcgreen"></i> Daftar Pelaksanaan Penugasan :</h3></li>
							<li class="nav-item">
								<a class="nav-link" id="st-ij-unit-tab" data-toggle="pill" href="#st-ij-unit" role="tab" aria-controls="st-ij-unit" aria-selected="false"><b>Inspektorat Jenderal</b></a>
							</li>
							<li class="nav-item">
								<a class="nav-link active" id="st-unit-tab" data-toggle="pill" href="#st-unit" role="tab" aria-controls="st-unit" aria-selected="true"><b><?=$unit->nama?></b></a>
							</li>
							<li class="nav-item">
								<a class="nav-link" id="st-non-unit-tab" data-toggle="pill" href="#st-non-unit" role="tab" aria-controls="st-non-unit" aria-selected="false"><b>Non <?=$unit->nama?></b></a>
							</li>
						</ul>
					</div>
					<div class="card-body" style="padding: 10px;">
						<div class="tab-content" id="custom-tabs-four-tabContent">
							<div class="tab-pane fade" id="st-ij-unit" role="tabpanel" aria-labelledby="st-ij-unit-tab" style="overflow:auto;">
								<table id="datatable" class="table table-bordered table-hover table-sm fs14">
									<thead>
										<tr class="tb-header-bg">
											<td align="center" width="1%">No</td>
											<td>Tugas</td>
											<td>Pelaksana Penugasan</td>
											<td>Surat Tugas</td>
											<td>Peserta</td>
											<td align="center">Aksi</td>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										foreach ($result as $row)
										{
											if ($row->pelaksana_id == 2)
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

												$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
												$this->db->from("z_audit_internal_lokasi a");
												$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
												$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
												$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
												$this->db->where("a.internal_id",$row->id);
												$this->db->where("a.deleted",0);
												$lokasi = $this->db->get()->result();

												$this->db->select("a.*", false);
												$this->db->from("z_audit_internal a");
												$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0 AND b.sppd_anggaran = 1");
												$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2 AND c.spd = 0");
												$this->db->where("a.deleted", 0);
												$this->db->where("a.id",$row->id);
												$cek_spd = $this->db->get()->row();

												if ($row->tipe_id == 4) 
												{
													$cek_ba_pemantauan = $this->audit_internal_model->get_ba_pemantauan($row->id);
												}

													//PKA
												$jumlah_pka_all = $this->audit_internal_model->jumlah_pka_all($row->id);
												$jumlah_pka_done = $this->audit_internal_model->jumlah_pka_done($row->id);

													//OBRIK
												$jumlah_obrik_all = $this->audit_internal_model->jumlah_obrik_all($row->id);
												$jumlah_obrik_done = $this->audit_internal_model->jumlah_obrik_done($row->id);

													//TAO
												$jumlah_tao_all = $this->audit_internal_model->jumlah_tao_all($row->id);
												$jumlah_tao_done = $this->audit_internal_model->jumlah_tao_done($row->id);

													//KKSAR1
												$jumlah_kksar1_all = $this->audit_internal_model->jumlah_kksar1_all($row->id);
												$jumlah_kksar1_done = $this->audit_internal_model->jumlah_kksar1_done($row->id);

													//KKSAR2
													// $jumlah_kksar2_all = $this->audit_internal_model->jumlah_kksar2_all($row->id);
													// $jumlah_kksar2_done = 	$this->audit_internal_model->jumlah_kksar2_done($row->id);

													//KKSAR3
												$jumlah_kksar3_all = $this->audit_internal_model->jumlah_kksar3_all($row->id);
												$jumlah_kksar3_done = $this->audit_internal_model->jumlah_kksar3_done($row->id);

													//Tanggapan
												$jumlah_tanggapan_all = $this->audit_internal_model->jumlah_tanggapan_all($row->id);
												$jumlah_tanggapan_done = $this->audit_internal_model->jumlah_tanggapan_done($row->id);

													//LHP Konsep
												$jumlah_lhp_konsep_all = $this->audit_internal_model->jumlah_lhp_konsep_all($row->id);
												$jumlah_lhp_konsep_done = $this->audit_internal_model->jumlah_lhp_konsep_done($row->id);

													//LHP Final
												$jumlah_lhp_final_all = $this->audit_internal_model->jumlah_lhp_final_all($row->id);
												$jumlah_lhp_final_done = $this->audit_internal_model->jumlah_lhp_final_done($row->id);

												$total_all = $jumlah_pka_all + $jumlah_obrik_all + $jumlah_tao_all + $jumlah_kksar1_all + $jumlah_kksar2_all + $jumlah_kksar3_all + $jumlah_tanggapan_all + $jumlah_lhp_konsep_all + $jumlah_lhp_final_all;
												$total_done = $jumlah_pka_done + $jumlah_obrik_done + $jumlah_tao_done + $jumlah_kksar1_done + $jumlah_kksar2_done + $jumlah_kksar3_done + $jumlah_tanggapan_done + $jumlah_lhp_konsep_done + $jumlah_lhp_final_done;
												$persentase = ($total_done / $total_all) * 100;

												if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

												if ($row->tipe_id == 1 || $row->tipe_id == 2 || $row->tipe_id == 3 || $row->tipe_id == 4)
												{
													$tipe_survey = 1;
												}
												else
												{
													if ($row->sub_tipe_id == 14 || $row->sub_tipe_id == 25 || $row->sub_tipe_id == 27)
													{
														$tipe_survey = 2;
													}
													else
													{
														$tipe_survey = 2;
													}
												}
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
														if ($cek_spd)
														{
															?>
															<br>
															<span class="badge badge-danger fs14 alert-danger float-right"><i class="fa fa-warning"></i> SPD Belum Diajukan</span>
															<?php
														}
														?>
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
														<?php
														$this->db->select("COUNT(*) as jumlah");
														$this->db->from("z_audit_internal_lampiran");
														$this->db->where("internal_id",$row->id);
														$this->db->where("kategori","BUKTI SERAH TERIMA");
														$this->db->where("deleted",0);
														$this->db->group_by("internal_id");
														$dokumen_serah_terima = $this->db->get()->row();
														if ($dokumen_serah_terima)
														{
															if ($dokumen_serah_terima->jumlah > 0)
															{
																echo "<br><span style='font-weight: 200;font-style: italic;color: blue;'><i class='ion-clipboard mr-1'></i> ".$dokumen_serah_terima->jumlah." Bukti Serah Terima</span>";
															}
														}
														?>
													</td>
													<td width="30%">
														<span class="badge badge-secondary" style="font-weight: 500;font-size: small;background: <?=$bg_tipe?>"><i class="fas fa-tags"></i> <?=$row->tipe_pengawasan?></span>
														<br>
														<i class="ion-clipboard"></i> <?=$row->sub_tipe_pengawasan?>
														<br>
														<i class="ion-radio-waves fcgreen"></i> <?=$row->pelaksana?>
														<br>
														<i class="ion-android-calendar"></i> <?=tanggal2($row->start_date)?> s/d <?=tanggal2($row->end_date)?>
														<br>
														<i class="ion-social-usd fcgreen"></i> <?php if ($row->jenis_anggaran == 1) { echo "Anggaran Itjen"; } else if ($row->jenis_anggaran == 2) { echo "Anggaran Non Itjen"; } else { echo "Tanpa Anggaran"; } ?>
														<?php
														if ($lokasi)
														{
															foreach ($lokasi as $row_lokasi)
															{
																if ($row->jenis_perjadin == 1)
																{
																	?>
																	<br>
																	<i class="ion-android-pin fcorange"></i> <?=$row_lokasi->negara_nama?>
																	<?php
																}
																else
																{
																	?>
																	<br>
																	<i class="ion-android-pin fcorange"></i> <?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?>
																	<?php
																}
															}
														}
														else
														{
															if ($row->provinsi != '')
															{
																?>
																<br>
																<i class="ion-android-pin fcorange"></i> <?=$row->provinsi.', '.$row->lokasi?>
																<?php
															}
														}
														?>
													</td>
													<td align="center" width="20%">
														<?php
														if ($surat_tugas)
														{
															if ($surat_tugas->status == 1)
															{
																echo "<b style='color:green;cursor:pointer;' id='modal-st-ij-".$row->id."'>".$surat_tugas->nomor."</b>";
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
																echo "<b style='color:green;cursor:pointer;' id='modal-st-ij-".$row->id."'>".$surat_tugas->nomor."</b>";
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
															<span style="font-weight: 800;font-style: italic;"><i class="fa fa-clock fcorange"></i> Belum Diajukan</span>
															<?php
														}
														else if ($surat_tugas->status == 1)
														{
															if ($surat_tugas->propose_by != '0')
															{
																?>
																<br>
																<br>
																<span style="font-weight: 200;font-style: italic;"><i class="fa fa-clock fcorange"></i> Diajukan Oleh <?=$surat_tugas->proposed?></span>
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
																<span style="font-weight: 200;font-style: italic;"><i class="fa fa-check fcgreen"></i> Disetujui Oleh <?=$surat_tugas->approved?></span>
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
																<span style="font-weight: 200;font-style: italic;"><i class="fa fa-times fcred"></i> Ditolak Oleh <?=$surat_tugas->approved?></span>
																<?php
															}
														}
														?>
														<br><a class="btn bg-gradient-warning btn-xs action-st-<?=$row->id?>" title="View Surat Tugas"><i class="fa fa-search"></i></a>
													</td>
													<td align="center">
														<?=rupiah($auditor->jumlah)?> Orang
														<br><a class="btn bg-gradient-warning btn-xs action-list-tim-<?=$row->id?>" title="View Tim"><i class="fa fa-search"></i></a>
													</td>
													<td align="center">
														<div class="btn-group">
															<button type="button" class="btn btn-default btn-sm">Action</button>
															<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																<span class="sr-only">Toggle Dropdown</span>
																<div class="dropdown-menu" role="menu">
																	<?php
																	if ($tipe_survey != 0)
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style share-survey" id="<?php echo site_url();?>api/survey/formulir/<?=base64_encode($tipe_survey)?>/<?=base64_encode($row->id)?>" title="Share Survey"><i class="fas fa-link fcgreen"></i> Share Survey</a>
																		<?php
																	}
																	?>
																	<!-- <a class="dropdown-item dropdown-menu-style action-tim-<?=$row->id?>" title="Manage SBM"><i class="ion-social-usd fcgreen"></i> &nbsp;&nbsp;Manage SBM</a> -->
																	<?php
																	if ($dokumen_draft_laporan || $dokumen_laporan || $dokumen_pendukung)
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style download-lampiran-<?=$row->id?>" title="Download Semua Lampiran"><i class="fa fa-download fcgreen"></i> Download Semua Lampiran</a>
																		<?php
																	}
																	?>
																	<?php
																	if ($auditor->jumlah > 0)
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-mapping-tanggal-<?=$row->id?>" title="Mapping Tanggal Pelaksana"><i class="fa fa-calendar fcgreen"></i> Mapping Tanggal Pelaksana</a>
																		<a class="dropdown-item dropdown-menu-style action-mapping-anggaran-<?=$row->id?>" title="Mapping Anggaran Pelaksana"><i class="fa fa-usd fcorange"></i> Mapping Anggaran Pelaksana</a>
																		<?php
																	}
																	?>
																	<a class="dropdown-item dropdown-menu-style action-mapping-perencanaan-anggaran-<?=$row->id?>" title="Mapping Perencanaan Anggaran"><i class="fa fa-usd fcgreen"></i> Mapping Perencanaan Anggaran</a>
																	<?php
																	if ($row->indikator_pk == '')
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-mapping-pkpt-<?=$row->id?>" title="Mapping <?=$row->kategori?>"><i class="fa fa-reply fcgreen"></i> Mapping <?=$row->kategori?></a>
																		<?php
																	}
																	else
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-unmapping-pkpt-<?=$row->id?>" title="unMapping <?=$row->kategori?>"><i class="fa fa-forward fcred"></i> un-Mapping <?=$row->kategori?></a>
																		<a class="dropdown-item dropdown-menu-style action-mapping-pkpt-<?=$row->id?>" title="Mapping <?=$row->kategori?>"><i class="ion-refresh fcgreen"></i> re-Mapping <?=$row->kategori?></a>
																		<?php
																	}
																	?>
																	<?php
																	if ($surat_tugas->status == 2)
																	{
																		if ($this->auth->user_id() == 1 || $this->auth->user_id() == 3)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-ubah-<?=$row->id?>" title="Ubah Pelaksanaan Pengawasan"><i class="fa fa-pencil fcgreen"></i> Ubah Pelaksanaan Penugasan</a>
																			<a class="dropdown-item dropdown-menu-style action-hapus-<?=$row->id?>" title="Hapus Pelaksanaan Pengawasan"><i class="fa fa-trash fcred"></i> &nbsp;Hapus Pelaksanaan Penugasan</a>
																			<?php
																		}
																		if ($row->tipe_id == 1)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-serah-terima" id="<?=$row->id?>" title="Upload Bukti Serah Terima"><i class="fa fa-upload fcgrey"></i> Upload Bukti Serah Terima</a>
																			<a class="dropdown-item dropdown-menu-style action-detail-<?=$row->id?>" title="Detail Pelaksanaan Pengawasan"><i class="fa fa-info-circle fcgrey"></i> Detail Pelaksanaan Pengawasan</a>
																			<?php
																		}
																		else
																		{
																			if ($row->tipe_id != 5)
																			{
																				?>
																				<a class="dropdown-item dropdown-menu-style action-detail-<?=$row->id?>" title="Detail Pelaksanaan Pengawasan"><i class="fa fa-info-circle fcgrey"></i> Detail Pelaksanaan Pengawasan</a>
																				<a class="dropdown-item dropdown-menu-style action-laporan-<?=$row->id?>" title="Upload Laporan & File Pendukung Lainnya"><i class="fa fa-upload fcgrey"></i> Upload Laporan & File Pendukung Lainnya</a>
																				<?php
																			}
																			else
																			{
																				?>
																				<a class="dropdown-item dropdown-menu-style action-laporan-<?=$row->id?>" title="Upload Laporan & File Pendukung Lainnya"><i class="fa fa-upload fcgrey"></i> Upload Laporan & File Pendukung Lainnya</a>
																				<?php
																			}
																		}
																	}
																	else
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-ubah-<?=$row->id?>" title="Ubah Pelaksanaan Pengawasan"><i class="fa fa-pencil fcgreen"></i> Ubah Pelaksanaan Penugasan</a>
																		<?php
																		if ($this->auth->role_id() == 1)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-hapus-<?=$row->id?>" title="Hapus Pelaksanaan Pengawasan"><i class="fa fa-trash fcred"></i> &nbsp;Hapus Pelaksanaan Penugasan</a>
																			<?php
																		}
																		?>
																		<?php
																	}
																	?>
																	<?php
																	if ($cek_ba_pemantauan) 
																	{
																		if ($this->auth->role_id() == 1)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-generate-pemantauan-<?=$row->id?>" title="Generate Laporan Pemantauan"><i class="fa fa-print fcgreen"></i> &nbsp;Generate Laporan Pemantauan</a>
																			<?php
																		}
																	}
																	?>
																</div>
															</button>
														</div>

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

														$('#modal-st-ij-<?=$row->id?>').bind('click', function(e) {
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

														$('.download-lampiran-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															var url = '<?php echo site_url();?>audit/manajemen/download_lampiran_all/<?=base64_encode($row->id)?>';
															window.open(url,'_blank');
														});

														<?php
														if ($this->auth->user_id() == 1 || $this->auth->user_id() == 3)
														{
															?>
															$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_step1_add/<?=base64_encode($row->id)?>", "_blank").focus();
															});
															<?php
														}
														else
														{
															?>
															$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_step1_add/<?=base64_encode($row->id)?>", "_blank").focus();
															});
															<?php
														}
														?>

														$('.action-mapping-tanggal-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_step3_add/<?=base64_encode($row->id)?>/?from=mapping", "_blank").focus();
														});

														$('.action-mapping-anggaran-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_mapping_peserta_anggaran/<?=base64_encode($row->id)?>", "_blank").focus();
														});

														$('.action-mapping-perencanaan-anggaran-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/perencanaan_anggaran/<?=base64_encode($row->id)?>", "_blank").focus();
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
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_surat_tugas/<?=base64_encode($row->id)?>", "_blank").focus();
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
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_unmapping_usulan/<?=base64_encode($row->id)?>", "_blank").focus();
															}
														});

														$('.action-detail-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($row->id)?>", "_blank").focus();
														});

														$('.action-laporan-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan/<?=base64_encode($row->id)?>", "_blank").focus();
														});

														$('.action-generate-pemantauan-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/generate_laporan_pemantauan/<?=base64_encode($row->id)?>", "_blank").focus();
														});
													});
												</script>
												<?php
											}
										}
										?>
									</tbody>
								</table>
							</div>
							<div class="tab-pane fade active show" id="st-unit" role="tabpanel" aria-labelledby="st-unit-tab" style="overflow:auto;">
								<table id="datatable2" class="table table-bordered table-hover table-sm fs14">
									<thead>
										<tr class="tb-header-bg">
											<td align="center" width="1%">No</td>
											<td>Tugas</td>
											<td>Pelaksana Penugasan</td>
											<td>Surat Tugas</td>
											<td>Peserta</td>
											<td align="center">Aksi</td>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										foreach ($result as $row)
										{
											if ($pelaksana_id == $row->pelaksana_id)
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

												$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
												$this->db->from("z_audit_internal_lokasi a");
												$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
												$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
												$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
												$this->db->where("a.internal_id",$row->id);
												$this->db->where("a.deleted",0);
												$lokasi = $this->db->get()->result();

												$this->db->select("a.*", false);
												$this->db->from("z_audit_internal a");
												$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0 AND b.sppd_anggaran = 1");
												$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2 AND c.spd = 0");
												$this->db->where("a.deleted", 0);
												$this->db->where("a.id",$row->id);
												$cek_spd = $this->db->get()->row();

												if ($row->tipe_id == 4) 
												{
													$cek_ba_pemantauan = $this->audit_internal_model->get_ba_pemantauan($row->id);
												}

													//PKA
												$jumlah_pka_all = $this->audit_internal_model->jumlah_pka_all($row->id);
												$jumlah_pka_done = $this->audit_internal_model->jumlah_pka_done($row->id);

													//OBRIK
												$jumlah_obrik_all = $this->audit_internal_model->jumlah_obrik_all($row->id);
												$jumlah_obrik_done = $this->audit_internal_model->jumlah_obrik_done($row->id);

													//TAO
												$jumlah_tao_all = $this->audit_internal_model->jumlah_tao_all($row->id);
												$jumlah_tao_done = $this->audit_internal_model->jumlah_tao_done($row->id);

													//KKSAR1
												$jumlah_kksar1_all = $this->audit_internal_model->jumlah_kksar1_all($row->id);
												$jumlah_kksar1_done = $this->audit_internal_model->jumlah_kksar1_done($row->id);

													//KKSAR2
													// $jumlah_kksar2_all = $this->audit_internal_model->jumlah_kksar2_all($row->id);
													// $jumlah_kksar2_done = $this->audit_internal_model->jumlah_kksar2_done($row->id);

													//KKSAR3
												$jumlah_kksar3_all = $this->audit_internal_model->jumlah_kksar3_all($row->id);
												$jumlah_kksar3_done = $this->audit_internal_model->jumlah_kksar3_done($row->id);

													//Tanggapan
												$jumlah_tanggapan_all = $this->audit_internal_model->jumlah_tanggapan_all($row->id);
												$jumlah_tanggapan_done = $this->audit_internal_model->jumlah_tanggapan_done($row->id);

													//LHP Konsep
												$jumlah_lhp_konsep_all = $this->audit_internal_model->jumlah_lhp_konsep_all($row->id);
												$jumlah_lhp_konsep_done = $this->audit_internal_model->jumlah_lhp_konsep_done($row->id);

													//LHP Final
												$jumlah_lhp_final_all = $this->audit_internal_model->jumlah_lhp_final_all($row->id);
												$jumlah_lhp_final_done = $this->audit_internal_model->jumlah_lhp_final_done($row->id);

												$total_all = $jumlah_pka_all + $jumlah_obrik_all + $jumlah_tao_all + $jumlah_kksar1_all + $jumlah_kksar2_all + $jumlah_kksar3_all + $jumlah_tanggapan_all + $jumlah_lhp_konsep_all + $jumlah_lhp_final_all;
												$total_done = $jumlah_pka_done + $jumlah_obrik_done + $jumlah_tao_done + $jumlah_kksar1_done + $jumlah_kksar2_done + $jumlah_kksar3_done + $jumlah_tanggapan_done + $jumlah_lhp_konsep_done + $jumlah_lhp_final_done;
												$persentase = ($total_done / $total_all) * 100;

												if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

												if ($row->tipe_id == 1 || $row->tipe_id == 2 || $row->tipe_id == 3 || $row->tipe_id == 4)
												{
													$tipe_survey = 1;
												}
												else
												{
													if ($row->sub_tipe_id == 14 || $row->sub_tipe_id == 25 || $row->sub_tipe_id == 27)
													{
														$tipe_survey = 2;
													}
													else
													{
														$tipe_survey = 2;
													}
												}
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
														if ($cek_spd)
														{
															?>
															<br>
															<span class="badge badge-danger fs14 alert-danger float-right"><i class="fa fa-warning"></i> SPD Belum Diajukan</span>
															<?php
														}
														?>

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
														<?php
														$this->db->select("COUNT(*) as jumlah");
														$this->db->from("z_audit_internal_lampiran");
														$this->db->where("internal_id",$row->id);
														$this->db->where("kategori","BUKTI SERAH TERIMA");
														$this->db->where("deleted",0);
														$this->db->group_by("internal_id");
														$dokumen_serah_terima = $this->db->get()->row();
														if ($dokumen_serah_terima)
														{
															if ($dokumen_serah_terima->jumlah > 0)
															{
																echo "<br><span style='font-weight: 200;font-style: italic;color: blue;'><i class='ion-clipboard mr-1'></i> ".$dokumen_serah_terima->jumlah." Bukti Serah Terima</span>";
															}
														}
														?>

														<?php
														// request jasmine terkait alert masa upload pelaporan
														if ($surat_tugas->status == 2)
														{
															$cut_off = '2021-07-01';
															if (strtotime($row->start_date) > strtotime($cut_off))
															{
																if (!$dokumen_laporan)
																{
																	date_default_timezone_set("Asia/Jakarta");
																	$time   = date('Y-m-d H:i:s');
																	$durasi = (strtotime($time) - strtotime($row->end_date));
																	$a      = floor($durasi / 86400);
																	$sisa   = $durasi % 86400;
																	$b      = floor($sisa / 3600);
																	$sisa   = $sisa % 3600;
																	$c      = floor($sisa / 60);
																	$sisa   = $sisa % 60;
																	$d      = floor($sisa / 1);

																	$upload_laporan = true;
																	if ($row->sub_tipe_id == 71)
																	{
																		$batas_laporan = 2;
																		if ($a > 0)
																		{
																			$class     = 'alert-box-danger';
																			$bgColor   = 'red';
																			$fontColor = 'white';
																			if ($a == 1)
																			{
																				$keterangan_deadline = 'Hari Ini Terakhir';
																			}
																			else if ($a > 1)
																			{
																				$keterangan_deadline = 'Sudah Melewati Batas Waktu';
																				$upload_laporan      = false;
																			}
																			?>
																			<br>
																			<div class="<?=$class?>" style="color: <?=$fontColor?>;border-radius: 5px;padding: 5px;background: <?=$bgColor?>;">
																				<span class="m-0 fs12"><i class="fa fa-info-circle"></i> Segera unggah laporan penugasan, dikarenakan batas waktu masa pelaporan <b><?=$keterangan_deadline?></b> terhitung dari tanggal akhir penugasan.</span>
																			</div>
																			<?php
																		}
																	}
																	else
																	{
																		$batas_laporan = 5;
																		if ($a > 0)
																		{
																			$class      = 'alert-box-warning';
																			$bgColor    = 'yellow';
																			$fontColor  = '#c15800';
																			if ($a > 2)
																			{
																				$class     = 'alert-box-danger';
																				$bgColor   = 'red';
																				$fontColor = 'white';
																			}

																			if ($a > 5)
																			{
																				$keterangan_deadline = 'Sudah Melewati Batas Waktu';
																				$upload_laporan      = false;
																			}
																			else if ($a == 0)
																			{
																				$keterangan_deadline = '4 Hari lagi';
																			}
																			else if ($a == 1)
																			{
																				$keterangan_deadline = '3 Hari lagi';
																			}
																			else if ($a == 2)
																			{
																				$keterangan_deadline = '2 Hari lagi';
																			}
																			else if ($a == 3)
																			{
																				$keterangan_deadline = '1 Hari lagi';
																			}
																			else if ($a == 4)
																			{
																				$keterangan_deadline = 'Hari Ini Terakhir';
																			}
																			?>
																			<br>
																			<div class="<?=$class?>" style="color: <?=$fontColor?>;border-radius: 5px;padding: 5px;background: <?=$bgColor?>;">
																				<span class="m-0 fs12"><i class="fa fa-info-circle"></i> Segera unggah laporan penugasan, dikarenakan batas waktu masa pelaporan <b><?=$keterangan_deadline?></b> terhitung dari tanggal akhir penugasan.</span>
																			</div>
																			<?php
																		}
																	}
																}
															}
														}
														?>
													</td>
													<td width="30%">
														<span class="badge badge-secondary" style="font-weight: 500;font-size: small;background: <?=$bg_tipe?>"><i class="fas fa-tags"></i> <?=$row->tipe_pengawasan?></span>
														<br>
														<i class="ion-clipboard"></i> <?=$row->sub_tipe_pengawasan?>
														<br>
														<i class="ion-radio-waves fcgreen"></i> <?=$row->pelaksana?>
														<br>
														<i class="ion-android-calendar"></i> <?=tanggal2($row->start_date)?> s/d <?=tanggal2($row->end_date)?>
														<br>
														<i class="ion-social-usd fcgreen"></i> <?php if ($row->jenis_anggaran == 1) { echo "Anggaran Itjen"; } else if ($row->jenis_anggaran == 2) { echo "Anggaran Non Itjen"; } else { echo "Tanpa Anggaran"; } ?>
														<?php
														if ($lokasi)
														{
															foreach ($lokasi as $row_lokasi)
															{
																if ($row->jenis_perjadin == 1)
																{
																	?>
																	<br>
																	<i class="ion-android-pin fcorange"></i> <?=$row_lokasi->negara_nama?>
																	<?php
																}
																else
																{
																	?>
																	<br>
																	<i class="ion-android-pin fcorange"></i> <?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?>
																	<?php
																}
															}
														}
														else
														{
															if ($row->provinsi != '')
															{
																?>
																<br>
																<i class="ion-android-pin fcorange"></i> <?=$row->provinsi.', '.$row->lokasi?>
																<?php
															}
														}
														?>
													</td>
													<td align="center" width="20%">
														<?php
														if ($surat_tugas)
														{
															if ($surat_tugas->status == 1)
															{
																echo "<b style='color:green;cursor:pointer;' id='modal-st-set-".$row->id."'>".$surat_tugas->nomor."</b>";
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
																echo "<b style='color:green;cursor:pointer;' id='modal-st-set-".$row->id."'>".$surat_tugas->nomor."</b>";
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
															<span style="font-weight: 800;font-style: italic;"><i class="fa fa-clock fcorange"></i> Belum Diajukan</span>
															<?php
														}
														else if ($surat_tugas->status == 1)
														{
															if ($surat_tugas->propose_by != '0')
															{
																?>
																<br>
																<br>
																<span style="font-weight: 200;font-style: italic;"><i class="fa fa-clock fcorange"></i> Diajukan Oleh <?=$surat_tugas->proposed?></span>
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
																<span style="font-weight: 200;font-style: italic;"><i class="fa fa-check fcgreen"></i> Disetujui Oleh <?=$surat_tugas->approved?></span>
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
																<span style="font-weight: 200;font-style: italic;"><i class="fa fa-times fcred"></i> Ditolak Oleh <?=$surat_tugas->approved?></span>
																<?php
															}
														}
														?>
														<br><a class="btn bg-gradient-warning btn-xs action-st-<?=$row->id?>" title="View Surat Tugas"><i class="fa fa-search"></i></a>
													</td>
													<td align="center">
														<?=rupiah($auditor->jumlah)?> Orang
														<br><a class="btn bg-gradient-warning btn-xs action-list-tim-<?=$row->id?>" title="View Tim"><i class="fa fa-search"></i></a>
													</td>
													<td align="center">
														<div class="btn-group">
															<button type="button" class="btn btn-default btn-sm">Action</button>
															<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																<span class="sr-only">Toggle Dropdown</span>
																<div class="dropdown-menu" role="menu">
																	<?php
																	if ($tipe_survey != 0)
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style share-survey" id="<?php echo site_url();?>api/survey/formulir/<?=base64_encode($tipe_survey)?>/<?=base64_encode($row->id)?>" title="Share Survey"><i class="fas fa-link fcgreen"></i> Share Survey</a>
																		<?php
																	}
																	?>
																	<?php
																	if ($dokumen_draft_laporan || $dokumen_laporan || $dokumen_pendukung)
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style download-lampiran-<?=$row->id?>" title="Download Semua Lampiran"><i class="fa fa-download fcgreen"></i> Download Semua Lampiran</a>
																		<?php
																	}
																	?>
																	<?php
																	if ($auditor->jumlah > 0)
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-mapping-tanggal-<?=$row->id?>" title="Mapping Tanggal Pelaksana"><i class="fa fa-calendar fcgreen"></i> Mapping Tanggal Pelaksana</a>
																		<a class="dropdown-item dropdown-menu-style action-mapping-anggaran-<?=$row->id?>" title="Mapping Anggaran Pelaksana"><i class="fa fa-usd fcorange"></i> Mapping Anggaran Pelaksana</a>
																		<?php
																	}
																	?>
																	<a class="dropdown-item dropdown-menu-style action-mapping-perencanaan-anggaran-<?=$row->id?>" title="Mapping Perencanaan Anggaran"><i class="fa fa-usd fcgreen"></i> Mapping Perencanaan Anggaran</a>
																	<?php
																	if ($row->indikator_pk == '')
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-mapping-pkpt-<?=$row->id?>" title="Mapping <?=$row->kategori?>"><i class="fa fa-reply fcgreen"></i> Mapping <?=$row->kategori?></a>
																		<?php
																	}
																	else
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-unmapping-pkpt-<?=$row->id?>" title="unMapping <?=$row->kategori?>"><i class="fa fa-forward fcred"></i> un-Mapping <?=$row->kategori?></a>
																		<a class="dropdown-item dropdown-menu-style action-mapping-pkpt-<?=$row->id?>" title="Mapping <?=$row->kategori?>"><i class="ion-refresh fcgreen"></i> re-Mapping <?=$row->kategori?></a>
																		<?php
																	}
																	?>
																	<?php
																	if ($surat_tugas->status == 2)
																	{
																		if ($this->auth->user_id() == 1 || $this->auth->user_id() == 3)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-ubah-<?=$row->id?>" title="Ubah Pelaksanaan Pengawasan"><i class="fa fa-pencil fcgreen"></i> Ubah Pelaksanaan Penugasan</a>
																			<a class="dropdown-item dropdown-menu-style action-hapus-<?=$row->id?>" title="Hapus Pelaksanaan Pengawasan"><i class="fa fa-trash fcred"></i> &nbsp;Hapus Pelaksanaan Penugasan</a>
																			<?php
																		}
																		if ($row->tipe_id == 1)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-serah-terima" id="<?=$row->id?>" title="Upload Bukti Serah Terima"><i class="fa fa-upload fcgrey"></i> Upload Bukti Serah Terima</a>
																			<a class="dropdown-item dropdown-menu-style action-detail-<?=$row->id?>" title="Detail Pelaksanaan Pengawasan"><i class="fa fa-info-circle fcgrey"></i> Detail Pelaksanaan Pengawasan</a>
																			<?php
																		}
																		else
																		{
																			if ($row->tipe_id != 5)
																			{
																				?>
																				<a class="dropdown-item dropdown-menu-style action-detail-<?=$row->id?>" title="Detail Pelaksanaan Pengawasan"><i class="fa fa-info-circle fcgrey"></i> Detail Pelaksanaan Pengawasan</a>
																				<a class="dropdown-item dropdown-menu-style action-laporan-<?=$row->id?>" title="Upload Laporan & File Pendukung Lainnya"><i class="fa fa-upload fcgrey"></i> Upload Laporan & File Pendukung Lainnya</a>
																				<?php
																			}
																			else
																			{
																				?>
																				<a class="dropdown-item dropdown-menu-style action-laporan-<?=$row->id?>" title="Upload Laporan & File Pendukung Lainnya"><i class="fa fa-upload fcgrey"></i> Upload Laporan & File Pendukung Lainnya</a>
																				<?php
																			}
																		}
																	}
																	else
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-ubah-<?=$row->id?>" title="Ubah Pelaksanaan Pengawasan"><i class="fa fa-pencil fcgreen"></i> Ubah Pelaksanaan Penugasan</a>
																		<?php
																		if ($this->auth->role_id() == 1)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-hapus-<?=$row->id?>" title="Hapus Pelaksanaan Pengawasan"><i class="fa fa-trash fcred"></i> &nbsp;Hapus Pelaksanaan Penugasan</a>
																			<?php
																		}
																		?>
																		<?php
																	}
																	?>
																	<?php
																	if ($cek_ba_pemantauan) 
																	{
																		if ($this->auth->role_id() == 1)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-generate-pemantauan-<?=$row->id?>" title="Generate Laporan Pemantauan"><i class="fa fa-print fcgreen"></i> &nbsp;Generate Laporan Pemantauan</a>
																			<?php
																		}
																	}
																	?>
																</div>
															</button>
														</div>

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

														$('#modal-st-set-<?=$row->id?>').bind('click', function(e) {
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

														$('.download-lampiran-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															var url = '<?php echo site_url();?>audit/manajemen/download_lampiran_all/<?=base64_encode($row->id)?>';
															window.open(url,'_blank');
														});

														<?php
														if ($this->auth->user_id() == 1 || $this->auth->user_id() == 3)
														{
															?>
															$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_step1_add/<?=base64_encode($row->id)?>", "_blank").focus();
															});
															<?php
														}
														else
														{
															?>
															$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_step1_add/<?=base64_encode($row->id)?>", "_blank").focus();
															});
															<?php
														}
														?>

														$('.action-mapping-tanggal-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_step3_add/<?=base64_encode($row->id)?>/?from=mapping", "_blank").focus();
														});

														$('.action-mapping-anggaran-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_mapping_peserta_anggaran/<?=base64_encode($row->id)?>", "_blank").focus();
														});

														$('.action-mapping-perencanaan-anggaran-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/perencanaan_anggaran/<?=base64_encode($row->id)?>", "_blank").focus();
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
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_surat_tugas/<?=base64_encode($row->id)?>", "_blank").focus();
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
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_unmapping_usulan/<?=base64_encode($row->id)?>", "_blank").focus();
															}
														});

														$('.action-detail-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($row->id)?>", "_blank").focus();
														});

														$('.action-laporan-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															<?php
															if ($this->auth->user_id() == 2 || $this->auth->user_id() == 3 || $this->auth->user_id() == 4 || $this->auth->user_id() == 5 || $this->auth->user_id() == 7 || $this->auth->user_id() == 8)
															{
																if ($upload_laporan == true)
																{
																	?>
																	window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan/<?=base64_encode($row->id)?>", "_blank").focus();
																	<?php
																}
																else
																{
																	?>
																	Swal.fire({
																		icon: 'error',
																		text: 'Tidak dapat upload laporan, dikarenakan sudah melewati batas waktu <?=$batas_laporan?> hari pengumpulan laporan, silahkan hubungi atasan untuk mengunggah laporan tersebut.'
																	});
																	<?php
																}
															}
															else
															{
																?>
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan/<?=base64_encode($row->id)?>", "_blank").focus();
																<?php
															}
															?>
														});

														$('.action-generate-pemantauan-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/generate_laporan_pemantauan/<?=base64_encode($row->id)?>", "_blank").focus();
														});
													});
												</script>
												<?php
											}
										}
										?>
									</tbody>
								</table>
							</div>
							<div class="tab-pane fade" id="st-non-unit" role="tabpanel" aria-labelledby="st-non-unit-tab" style="overflow:auto;">
								<table id="datatable3" class="table table-bordered table-hover table-sm fs14">
									<thead>
										<tr class="tb-header-bg">
											<td align="center" width="1%">No</td>
											<td>Tugas</td>
											<td>Pelaksana Penugasan</td>
											<td>Surat Tugas</td>
											<td>Peserta</td>
											<td align="center">Aksi</td>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										foreach ($result as $row)
										{
											if ($pelaksana_id != $row->pelaksana_id)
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

												$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
												$this->db->from("z_audit_internal_lokasi a");
												$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
												$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
												$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
												$this->db->where("a.internal_id",$row->id);
												$this->db->where("a.deleted",0);
												$lokasi = $this->db->get()->result();

												$this->db->select("a.*", false);
												$this->db->from("z_audit_internal a");
												$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id AND b.deleted = 0 AND b.sppd_anggaran = 1");
												$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id AND c.status = 2 AND c.spd = 0");
												$this->db->where("a.deleted", 0);
												$this->db->where("a.id",$row->id);
												$cek_spd = $this->db->get()->row();

												if ($row->tipe_id == 4) 
												{
													$cek_ba_pemantauan = $this->audit_internal_model->get_ba_pemantauan($row->id);
												}
												
													//PKA
												$jumlah_pka_all = $this->audit_internal_model->jumlah_pka_all($row->id);
												$jumlah_pka_done = $this->audit_internal_model->jumlah_pka_done($row->id);

													//OBRIK
												$jumlah_obrik_all = $this->audit_internal_model->jumlah_obrik_all($row->id);
												$jumlah_obrik_done = $this->audit_internal_model->jumlah_obrik_done($row->id);

													//TAO
												$jumlah_tao_all = $this->audit_internal_model->jumlah_tao_all($row->id);
												$jumlah_tao_done = $this->audit_internal_model->jumlah_tao_done($row->id);

													//KKSAR1
												$jumlah_kksar1_all = $this->audit_internal_model->jumlah_kksar1_all($row->id);
												$jumlah_kksar1_done = $this->audit_internal_model->jumlah_kksar1_done($row->id);

													//KKSAR2
													// $jumlah_kksar2_all = $this->audit_internal_model->jumlah_kksar2_all($row->id);
													// $jumlah_kksar2_done = 	$this->audit_internal_model->jumlah_kksar2_done($row->id);

													//KKSAR3
												$jumlah_kksar3_all = $this->audit_internal_model->jumlah_kksar3_all($row->id);
												$jumlah_kksar3_done = $this->audit_internal_model->jumlah_kksar3_done($row->id);

													//Tanggapan
												$jumlah_tanggapan_all = $this->audit_internal_model->jumlah_tanggapan_all($row->id);
												$jumlah_tanggapan_done = $this->audit_internal_model->jumlah_tanggapan_done($row->id);

													//LHP Konsep
												$jumlah_lhp_konsep_all = $this->audit_internal_model->jumlah_lhp_konsep_all($row->id);
												$jumlah_lhp_konsep_done = $this->audit_internal_model->jumlah_lhp_konsep_done($row->id);

													//LHP Final
												$jumlah_lhp_final_all = $this->audit_internal_model->jumlah_lhp_final_all($row->id);
												$jumlah_lhp_final_done = $this->audit_internal_model->jumlah_lhp_final_done($row->id);

												$total_all = $jumlah_pka_all + $jumlah_obrik_all + $jumlah_tao_all + $jumlah_kksar1_all + $jumlah_kksar2_all + $jumlah_kksar3_all + $jumlah_tanggapan_all + $jumlah_lhp_konsep_all + $jumlah_lhp_final_all;
												$total_done = $jumlah_pka_done + $jumlah_obrik_done + $jumlah_tao_done + $jumlah_kksar1_done + $jumlah_kksar2_done + $jumlah_kksar3_done + $jumlah_tanggapan_done + $jumlah_lhp_konsep_done + $jumlah_lhp_final_done;
												$persentase = ($total_done / $total_all) * 100;

												if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

												if ($row->tipe_id == 1 || $row->tipe_id == 2 || $row->tipe_id == 3 || $row->tipe_id == 4)
												{
													$tipe_survey = 1;
												}
												else
												{
													if ($row->sub_tipe_id == 14 || $row->sub_tipe_id == 25 || $row->sub_tipe_id == 27)
													{
														$tipe_survey = 2;
													}
													else
													{
														$tipe_survey = 2;
													}
												}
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
														if ($cek_spd)
														{
															?>
															<br>
															<span class="badge badge-danger fs14 alert-danger float-right"><i class="fa fa-warning"></i> SPD Belum Diajukan</span>
															<?php
														}
														?>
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
														<?php
														$this->db->select("COUNT(*) as jumlah");
														$this->db->from("z_audit_internal_lampiran");
														$this->db->where("internal_id",$row->id);
														$this->db->where("kategori","BUKTI SERAH TERIMA");
														$this->db->where("deleted",0);
														$this->db->group_by("internal_id");
														$dokumen_serah_terima = $this->db->get()->row();
														if ($dokumen_serah_terima)
														{
															if ($dokumen_serah_terima->jumlah > 0)
															{
																echo "<br><span style='font-weight: 200;font-style: italic;color: blue;'><i class='ion-clipboard mr-1'></i> ".$dokumen_serah_terima->jumlah." Bukti Serah Terima</span>";
															}
														}
														?>
													</td>
													<td width="30%">
														<span class="badge badge-secondary" style="font-weight: 500;font-size: small;background: <?=$bg_tipe?>"><i class="fas fa-tags"></i> <?=$row->tipe_pengawasan?></span>
														<br>
														<i class="ion-clipboard"></i> <?=$row->sub_tipe_pengawasan?>
														<br>
														<i class="ion-radio-waves fcgreen"></i> <?=$row->pelaksana?>
														<br>
														<i class="ion-android-calendar"></i> <?=tanggal2($row->start_date)?> s/d <?=tanggal2($row->end_date)?>
														<br>

														<i class="ion-social-usd fcgreen"></i> <?php if ($row->jenis_anggaran == 1) { echo "Anggaran Itjen"; } else if ($row->jenis_anggaran == 2) { echo "Anggaran Non Itjen"; } else { echo "Tanpa Anggaran"; } ?>
														<?php
														if ($lokasi)
														{
															foreach ($lokasi as $row_lokasi)
															{
																if ($row->jenis_perjadin == 1)
																{
																	?>
																	<br>
																	<i class="ion-android-pin fcorange"></i> <?=$row_lokasi->negara_nama?>
																	<?php
																}
																else
																{
																	?>
																	<br>
																	<i class="ion-android-pin fcorange"></i> <?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?>
																	<?php
																}
															}
														}
														else
														{
															if ($row->provinsi != '')
															{
																?>
																<br>
																<i class="ion-android-pin fcorange"></i> <?=$row->provinsi.', '.$row->lokasi?>
																<?php
															}
														}
														?>
													</td>
													<td align="center" width="20%">
														<?php
														if ($surat_tugas)
														{
															if ($surat_tugas->status == 1)
															{
																echo "<b style='color:green;cursor:pointer;' id='modal-st-non-set-".$row->id."'>".$surat_tugas->nomor."</b>";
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
																echo "<b style='color:green;cursor:pointer;' id='modal-st-non-set-".$row->id."'>".$surat_tugas->nomor."</b>";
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
															<span style="font-weight: 800;font-style: italic;"><i class="fa fa-clock fcorange"></i> Belum Diajukan</span>
															<?php
														}
														else if ($surat_tugas->status == 1)
														{
															if ($surat_tugas->propose_by != '0')
															{
																?>
																<br>
																<br>
																<span style="font-weight: 200;font-style: italic;"><i class="fa fa-clock fcorange"></i> Diajukan Oleh <?=$surat_tugas->proposed?></span>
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
																<span style="font-weight: 200;font-style: italic;"><i class="fa fa-check fcgreen"></i> Disetujui Oleh <?=$surat_tugas->approved?></span>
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
																<span style="font-weight: 200;font-style: italic;"><i class="fa fa-times fcred"></i> Ditolak Oleh <?=$surat_tugas->approved?></span>
																<?php
															}
														}
														?>
														<br><a class="btn bg-gradient-warning btn-xs action-st-<?=$row->id?>" title="View Surat Tugas"><i class="fa fa-search"></i></a>
													</td>
													<td align="center">
														<?=rupiah($auditor->jumlah)?> Orang
														<br><a class="btn bg-gradient-warning btn-xs action-list-tim-<?=$row->id?>" title="View Tim"><i class="fa fa-search"></i></a>
													</td>
													<td align="center">
														<div class="btn-group">
															<button type="button" class="btn btn-default btn-sm">Action</button>
															<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																<span class="sr-only">Toggle Dropdown</span>
																<div class="dropdown-menu" role="menu">
																	<?php
																	if ($tipe_survey != 0)
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style share-survey" id="<?php echo site_url();?>api/survey/formulir/<?=base64_encode($tipe_survey)?>/<?=base64_encode($row->id)?>" title="Share Survey"><i class="fas fa-link fcgreen"></i> Share Survey</a>
																		<?php
																	}
																	?>
																	<?php
																	if ($dokumen_draft_laporan || $dokumen_laporan || $dokumen_pendukung)
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style download-lampiran-<?=$row->id?>" title="Download Semua Lampiran"><i class="fa fa-download fcgreen"></i> Download Semua Lampiran</a>
																		<?php
																	}
																	?>
																	<?php
																	if ($auditor->jumlah > 0)
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-mapping-tanggal-<?=$row->id?>" title="Mapping Tanggal Pelaksana"><i class="fa fa-calendar fcgreen"></i> Mapping Tanggal Pelaksana</a>
																		<a class="dropdown-item dropdown-menu-style action-mapping-anggaran-<?=$row->id?>" title="Mapping Anggaran Pelaksana"><i class="fa fa-usd fcorange"></i> Mapping Anggaran Pelaksana</a>
																		<?php
																	}
																	?>
																	<a class="dropdown-item dropdown-menu-style action-mapping-perencanaan-anggaran-<?=$row->id?>" title="Mapping Perencanaan Anggaran"><i class="fa fa-usd fcgreen"></i> Mapping Perencanaan Anggaran</a>
																	<?php
																	if ($row->indikator_pk == '')
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-mapping-pkpt-<?=$row->id?>" title="Mapping <?=$row->kategori?>"><i class="fa fa-reply fcgreen"></i> Mapping <?=$row->kategori?></a>
																		<?php
																	}
																	else
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-unmapping-pkpt-<?=$row->id?>" title="unMapping <?=$row->kategori?>"><i class="fa fa-forward fcred"></i> un-Mapping <?=$row->kategori?></a>
																		<a class="dropdown-item dropdown-menu-style action-mapping-pkpt-<?=$row->id?>" title="Mapping <?=$row->kategori?>"><i class="ion-refresh fcgreen"></i> re-Mapping <?=$row->kategori?></a>
																		<?php
																	}
																	?>
																	<?php
																	if ($surat_tugas->status == 2)
																	{
																		if ($this->auth->user_id() == 1 || $this->auth->user_id() == 3)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-ubah-<?=$row->id?>" title="Ubah Pelaksanaan Pengawasan"><i class="fa fa-pencil fcgreen"></i> Ubah Pelaksanaan Penugasan</a>
																			<a class="dropdown-item dropdown-menu-style action-hapus-<?=$row->id?>" title="Hapus Pelaksanaan Pengawasan"><i class="fa fa-trash fcred"></i> &nbsp;Hapus Pelaksanaan Penugasan</a>
																			<?php
																		}
																		if ($row->tipe_id == 1)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-serah-terima" id="<?=$row->id?>" title="Upload Bukti Serah Terima"><i class="fa fa-upload fcgrey"></i> Upload Bukti Serah Terima</a>
																			<a class="dropdown-item dropdown-menu-style action-detail-<?=$row->id?>" title="Detail Pelaksanaan Pengawasan"><i class="fa fa-info-circle fcgrey"></i> Detail Pelaksanaan Pengawasan</a>
																			<?php
																		}
																		else
																		{
																			if ($row->tipe_id != 5)
																			{
																				?>
																				<a class="dropdown-item dropdown-menu-style action-detail-<?=$row->id?>" title="Detail Pelaksanaan Pengawasan"><i class="fa fa-info-circle fcgrey"></i> Detail Pelaksanaan Pengawasan</a>
																				<a class="dropdown-item dropdown-menu-style action-laporan-<?=$row->id?>" title="Upload Laporan & File Pendukung Lainnya"><i class="fa fa-upload fcgrey"></i> Upload Laporan & File Pendukung Lainnya</a>
																				<?php
																			}
																			else
																			{
																				?>
																				<a class="dropdown-item dropdown-menu-style action-laporan-<?=$row->id?>" title="Upload Laporan & File Pendukung Lainnya"><i class="fa fa-upload fcgrey"></i> Upload Laporan & File Pendukung Lainnya</a>
																				<?php
																			}
																		}
																	}
																	else
																	{
																		?>
																		<a class="dropdown-item dropdown-menu-style action-ubah-<?=$row->id?>" title="Ubah Pelaksanaan Pengawasan"><i class="fa fa-pencil fcgreen"></i> Ubah Pelaksanaan Penugasan</a>
																		<?php
																		if ($this->auth->role_id() == 1)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-hapus-<?=$row->id?>" title="Hapus Pelaksanaan Pengawasan"><i class="fa fa-trash fcred"></i> &nbsp;Hapus Pelaksanaan Penugasan</a>
																			<?php
																		}
																		?>
																		<?php
																	}
																	?>
																	<?php
																	if ($cek_ba_pemantauan) 
																	{
																		if ($this->auth->role_id() == 1)
																		{
																			?>
																			<a class="dropdown-item dropdown-menu-style action-generate-pemantauan-<?=$row->id?>" title="Generate Laporan Pemantauan"><i class="fa fa-print fcgreen"></i> &nbsp;Generate Laporan Pemantauan</a>
																			<?php
																		}
																	}
																	?>
																</div>
															</button>
														</div>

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

														$('#modal-st-non-set-<?=$row->id?>').bind('click', function(e) {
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

														$('.download-lampiran-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															var url = '<?php echo site_url();?>audit/manajemen/download_lampiran_all/<?=base64_encode($row->id)?>';
															window.open(url,'_blank');
														});

														<?php
														if ($this->auth->user_id() == 1 || $this->auth->user_id() == 3)
														{
															?>
															$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_step1_add/<?=base64_encode($row->id)?>", "_blank").focus();
															});
															<?php
														}
														else
														{
															?>
															$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																e.preventDefault();
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_step1_add/<?=base64_encode($row->id)?>", "_blank").focus();
															});
															<?php
														}
														?>

														$('.action-mapping-tanggal-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_step3_add/<?=base64_encode($row->id)?>/?from=mapping", "_blank").focus();
														});

														$('.action-mapping-anggaran-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_mapping_peserta_anggaran/<?=base64_encode($row->id)?>", "_blank").focus();
														});

														$('.action-mapping-perencanaan-anggaran-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/perencanaan_anggaran/<?=base64_encode($row->id)?>", "_blank").focus();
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
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_surat_tugas/<?=base64_encode($row->id)?>", "_blank").focus();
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
																window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_unmapping_usulan/<?=base64_encode($row->id)?>", "_blank").focus();
															}
														});

														$('.action-detail-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($row->id)?>", "_blank").focus();
														});

														$('.action-laporan-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan/<?=base64_encode($row->id)?>", "_blank").focus();
														});

														$('.action-generate-pemantauan-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.open("<?php echo site_url();?>audit/manajemen/generate_laporan_pemantauan/<?=base64_encode($row->id)?>", "_blank").focus();
														});
													});
												</script>
												<?php
											}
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

		$('.share-survey').bind('click', function(e) {
			e.preventDefault();
			var url = $(this).attr('id');
			ClipboardJS.copy(url);
			Toast.fire({
				icon: 'success',
				title: 'Link survey telah di copy.'
			})
		});

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
			// 'copyHtml5',
				'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			// 'print'
				],
		});

		oTable = $("#datatable2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
			// 'copyHtml5',
				'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			// 'print'
				],
		});

		oTable = $("#datatable3").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
			// 'copyHtml5',
				'csvHtml5',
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

		$('.action-serah-terima').bind('click', function(e) {
			e.preventDefault();
			var internal_id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_serah_terima_upload/'+btoa(internal_id),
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

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_step1_add");
		});
	});
</script>
