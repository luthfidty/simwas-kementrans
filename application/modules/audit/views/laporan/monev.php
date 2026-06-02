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
	.table-bordered td, .table-bordered th {
		border: 1px solid #34393d;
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
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-filter"></i> Filter Kegiatan</h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Bulan</label>
									<?=form_dropdown('bulan',$list_bulan,set_value('bulan',isset($default['bulan']) ? $default['bulan'] : $bulan),'', "id='bulan' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tim Kerja</label>
									<?=form_dropdown('pelaksana_bidang_id',$list_tim_kerja,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='pelaksana_bidang_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tipe Penugasan</label>
									<?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $tipe_id),'', "id='tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Sub Tipe Penugasan</label>
									<?=form_dropdown('tipe_sub_id',$list_sub_tipe,set_value('tipe_sub_id',isset($default['tipe_sub_id']) ? $default['tipe_sub_id'] : $tipe_sub_id),'', "id='sub_tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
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
							<div class="col-sm-2">
								<div class="form-group">
									<label>Pembanding Awal</label>
									<?=form_dropdown('pembanding_awal',$list_pembanding,set_value('pembanding_awal',isset($default['pembanding_awal']) ? $default['pembanding_awal'] : $pembanding_awal),'', "id='pembanding_awal' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Pembanding Akhir</label>
									<?=form_dropdown('pembanding_akhir',$list_pembanding,set_value('pembanding_akhir',isset($default['pembanding_akhir']) ? $default['pembanding_akhir'] : $pembanding_akhir),'', "id='pembanding_akhir' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="form-group">
									<label>Komponen</label>
									<?=form_dropdown('komponen',$list_komponen,set_value('komponen',isset($default['komponen']) ? $default['komponen'] : $komponen),'', "id='komponen' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
								<button class="btn btn-sm btn-block btn-default" type="submit" value="cari" name="cari">Cari <i class="fa fa-search"></i></button>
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
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-building"></i> Daftar <?=$toolbar_title?></h3>
						<?php
						if ($this->auth->role_id() == 1 || $this->auth->role_id() == 8 || $this->auth->role_id() == 13 || $this->auth->role_id() == 3 || $this->auth->role_id() == 23 || $this->auth->role_id() == 24 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30) 
						{
							?>
							<!-- <div class="card-tools">
								<div class="btn-group">
									<button type="button" id="export-excel" class="btn btn-sm btn-warning"><i class="ion-ios-printer-outline"></i> Export Excel</button>
								</div>
							</div> -->
							<?php
						}
						?>
					</div>
					<div class="card-body p-0">
						<div class="form-group mb-0 row">
							<div class="col-sm-12">

								<div class="card card-primary card-outline card-outline-tabs mb-0">
									<div class="card-header p-0 border-bottom-0">
										<ul class="nav nav-tabs" id="tabs-laporan-tab" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="tabs-laporan-monev-tab" data-toggle="pill" href="#tabs-laporan-monev" role="tab" aria-controls="tabs-laporan-monev" aria-selected="true">Data Monev</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="tabs-laporan-rpd-tab" data-toggle="pill" href="#tabs-laporan-rpd" role="tab" aria-controls="tabs-laporan-rpd" aria-selected="false">Master RPD</a>
											</li>
										</ul>
									</div>
									<div class="card-body p-0" style="overflow: auto;">
										<div class="tab-content" id="tabs-laporan-tabContent">
											<div class="tab-pane fade show active" id="tabs-laporan-monev" role="tabpanel" aria-labelledby="tabs-laporan-monev-tab">
												<table class="table table-bordered table-sm mb-0" id="datatable" style="width:150%;">
													<thead>
														<tr>
															<td rowspan="2" align="center">No</td>
															<td rowspan="2" align="center">Periode</td>
															<td rowspan="2" align="center">Satuan Kerja</td>
															<td rowspan="2" align="center">Indikator PK</td>
															<td rowspan="2" align="center">Rincian Output</td>
															<td rowspan="2" align="center">Indikator RO</td>
															<td rowspan="2" align="center">Detail RO / Komponen</td>
															<td rowspan="2" align="center">Sub Detail RO</td>
															<td rowspan="2" align="center">Rincian Kegiatan</td>
															<td rowspan="2" align="center">Realisasi Kegiatan</td>
															<td rowspan="2" align="center">Jenis Kegiatan</td>
															<td colspan="4" align="center">Tanggal Kegiatan</td>
															<td rowspan="2" align="center">Status Laporan</td>
															<td colspan="6" align="center">Anggaran</td>
														</tr>
														<?php
														if ($pembanding_awal == 'ALL' || $pembanding_akhir == 'ALL') {
															?>
															<tr>
																<td colspan="2" align="center">Mulai</td>
																<td colspan="2" align="center">Berakhir</td>
																<td align="center">RPD</td>
																<td align="center">PKPT/PKPP</td>
																<td align="center">Perencanaan Penugasan</td>
																<td align="center">Pelaksanaan Penugasan</td>
															</tr>
															<?php
														} else {
															?>
															<tr>
																<td colspan="2" align="center">Mulai</td>
																<td colspan="2" align="center">Berakhir</td>
																<td align="center" colspan="2"><?=$pembanding_awal?></td>
																<td align="center" colspan="2"><?=$pembanding_akhir?></td>
																<td align="center">GAP</td>
																<td align="center">Persentase</td>
															</tr>
															<?php
														}
														?>
													</thead>
													<tbody>
														<?php
														$pk = '';
														foreach ($result as $row) 
														{
															$komponen_val = trim($row->detail_ro);

															$this->db->select("SUM(a.total) as jumlah_realisasi");
															$this->db->from("z_spj_pelaksana_detail a");
															$this->db->join("z_spj_pelaksana b","a.spj_id = b.spj_id AND a.spj_pelaksana_id = b.id AND b.deleted = 0");
															$this->db->join("z_spj c","a.spj_id = c.id AND b.spj_id = c.id AND c.deleted = 0");
															$this->db->join("z_audit_internal_auditor d","b.internal_auditor_id = d.id AND d.deleted = 0");
															$this->db->where("a.deleted",0);
															$this->db->where("c.kategori",1);
															$this->db->where("d.internal_id",$row->id);
															$this->db->group_by("d.internal_id");
															$spj_peserta = $this->db->get()->row();

															$this->db->select("SUM(a.tarif_total) as jumlah_realisasi");
															$this->db->from("z_spj_pelaksana_narsum a");
															$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0");
															$this->db->join("z_audit_internal_auditor c","a.internal_auditor_id = c.id AND c.deleted = 0");
															$this->db->where("a.deleted",0);
															$this->db->where("b.kategori",2);
															$this->db->where("c.internal_id",$row->id);
															$this->db->group_by("c.internal_id");
															$spj_narsum = $this->db->get()->row();

															$this->db->select("SUM(a.jumlah) as jumlah_realisasi");
															$this->db->from("z_spj_non_detail a");
															$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
															$this->db->where("a.deleted",0);
															$this->db->where("b.kategori",1);
															$this->db->where("b.internal_id",$row->id);
															$this->db->group_by("b.internal_id");
															$non_perjadin = $this->db->get()->row();

															$this->db->select("SUM(a.jumlah) as jumlah_realisasi");
															$this->db->from("z_spj_non_detail a");
															$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
															$this->db->where("a.deleted",0);
															$this->db->where("b.kategori",2);
															$this->db->where("b.internal_id",$row->id);
															$this->db->group_by("b.internal_id");
															$paket_meeting = $this->db->get()->row();

															$this->db->select("SUM(a.total) as jumlah_perencanaan");
															$this->db->from("z_audit_internal_plan_anggaran a");
															$this->db->join("z_audit_internal_lokasi b","a.internal_id = b.internal_id AND a.provinsi_id = b.provinsi_id AND b.deleted = 0");
															$this->db->join("z_audit_internal c","a.internal_id = c.id AND b.internal_id = c.id AND c.deleted = 0");
															$this->db->where("a.deleted",0);
															$this->db->where("a.internal_id",$row->id);
															$this->db->group_by("b.internal_id");
															$rencana_anggaran = $this->db->get()->row();

															$jumlah_perencanaan = $rencana_anggaran->jumlah_perencanaan;
															$jumlah_realisasi   = $spj_peserta->jumlah_realisasi + $spj_narsum->jumlah_realisasi + $non_perjadin->jumlah_realisasi + $paket_meeting->jumlah_realisasi;

															if ($pk != $row->kode_pk) {
																$sum_pkpt[$komponen_val]    += $row->anggaran_nominal;
															}

															$sum_perencanaan[$komponen_val] += $jumlah_perencanaan;
															$sum_realisasi[$komponen_val]   += $jumlah_realisasi;

															$pk = $row->kode_pk;
														}

														// BATAS HEADER

														$no            = 1;
														$komponen      = '';
														$pk            = '';
														$t_rpd         = 0;
														$t_pkpt        = 0;
														$t_perencanaan = 0;
														$t_pelaksanaan = 0;
														foreach ($result as $row) 
														{
															$komponen_val = trim($row->detail_ro);

															$this->db->select("SUM(a.total) as jumlah_realisasi");
															$this->db->from("z_spj_pelaksana_detail a");
															$this->db->join("z_spj_pelaksana b","a.spj_id = b.spj_id AND a.spj_pelaksana_id = b.id AND b.deleted = 0");
															$this->db->join("z_spj c","a.spj_id = c.id AND b.spj_id = c.id AND c.deleted = 0");
															$this->db->join("z_audit_internal_auditor d","b.internal_auditor_id = d.id AND d.deleted = 0");
															$this->db->where("a.deleted",0);
															$this->db->where("c.kategori",1);
															$this->db->where("d.internal_id",$row->id);
															$this->db->group_by("d.internal_id");
															$spj_peserta = $this->db->get()->row();

															$this->db->select("SUM(a.tarif_total) as jumlah_realisasi");
															$this->db->from("z_spj_pelaksana_narsum a");
															$this->db->join("z_spj b","a.spj_id = b.id AND b.deleted = 0");
															$this->db->join("z_audit_internal_auditor c","a.internal_auditor_id = c.id AND c.deleted = 0");
															$this->db->where("a.deleted",0);
															$this->db->where("b.kategori",2);
															$this->db->where("c.internal_id",$row->id);
															$this->db->group_by("c.internal_id");
															$spj_narsum = $this->db->get()->row();

															$this->db->select("SUM(a.jumlah) as jumlah_realisasi");
															$this->db->from("z_spj_non_detail a");
															$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
															$this->db->where("a.deleted",0);
															$this->db->where("b.kategori",1);
															$this->db->where("b.internal_id",$row->id);
															$this->db->group_by("b.internal_id");
															$non_perjadin = $this->db->get()->row();

															$this->db->select("SUM(a.jumlah) as jumlah_realisasi");
															$this->db->from("z_spj_non_detail a");
															$this->db->join("z_spj_non b","a.spj_non_id = b.id AND b.deleted = 0");
															$this->db->where("a.deleted",0);
															$this->db->where("b.kategori",2);
															$this->db->where("b.internal_id",$row->id);
															$this->db->group_by("b.internal_id");
															$paket_meeting = $this->db->get()->row();

															$this->db->select("SUM(a.total) as jumlah_perencanaan");
															$this->db->from("z_audit_internal_plan_anggaran a");
															$this->db->join("z_audit_internal_lokasi b","a.internal_id = b.internal_id AND a.provinsi_id = b.provinsi_id AND b.deleted = 0");
															$this->db->join("z_audit_internal c","a.internal_id = c.id AND b.internal_id = c.id AND c.deleted = 0");
															$this->db->where("a.deleted",0);
															$this->db->where("a.internal_id",$row->id);
															$this->db->group_by("b.internal_id");
															$rencana_anggaran = $this->db->get()->row();

															$this->db->select("COUNT(distinct id) as jumlah_proker");
															$this->db->from("z_audit_internal_plan");
															$this->db->where("tahun",date('Y', strtotime($tanggal_awal)));
															$this->db->where("deleted",0);
															$this->db->where("status",2);
															$this->db->where("revisi",0);
															$this->db->like("detail_ro",$komponen_val);
															if ($pelaksana_id != 'ALL')
															{
																$this->db->where("pelaksana_id",$pelaksana_id);
															}
															if ($pelaksana_bidang_id != 'ALL')
															{
																$this->db->where("pelaksana_bidang_id", $pelaksana_bidang_id);
															}
															$rencana_kerja = $this->db->get()->row();

															$this->db->select("*");
															$this->db->from("z_parameter_rpd");
															$this->db->where("tahun",$tahun);
															$this->db->where("bulan",$bulan);
															// $this->db->where("pelaksana_id",$row->pelaksana_id);
															$this->db->where("TRIM(komponen) = '$komponen_val'", NULL, FALSE);
															$rpd = $this->db->get()->row();

															if ($rpd->nominal > 0) {
																$jumlah_rpd = $rpd->nominal;
															} else {
																$jumlah_rpd = 0;
															}

															$jumlah_perencanaan = $rencana_anggaran->jumlah_perencanaan;
															$jumlah_realisasi   = $spj_peserta->jumlah_realisasi + $spj_narsum->jumlah_realisasi + $non_perjadin->jumlah_realisasi + $paket_meeting->jumlah_realisasi;

															if ($komponen != $komponen_val) {
																$t_rpd     += $jumlah_rpd;
															}
															if ($pk != $row->kode_pk) {
																$t_pkpt    += $row->anggaran_nominal;
															}

															$t_perencanaan += $jumlah_perencanaan;
															$t_pelaksanaan += $jumlah_realisasi;
															?>
															<tr>
																<td width="1%" align="center"><?=$no++?>.</td>
																<td width="5%"><?=date('F', strtotime($row->start_date))?></td>
																<td width="5%"><?=$row->pelaksana?></td>
																<td width="5%"><?=$row->indikator_pk?></td>
																<td width="5%"><?=$row->rincian_output?></td>
																<td width="5%"><?=$row->indikator_ro?></td>
																<td width="5%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;"'; } else { echo 'style="border-bottom:none;"'; } } ?>>
																	<?php if ($komponen != $komponen_val) { echo $komponen_val; } ?>
																</td>
																<td width="5%"><?=$row->sub_detail_ro?></td>
																<td width="5%"><?=$row->rincian_tahapan?></td>
																<td width="5%"><?=$row->judul?></td>
																<td width="5%"><?=$row->tipe_penugasan?> - <?=$row->sub_tipe_penugasan?></td>
																<td width="2%"><?=date('d', strtotime($row->start_date))?></td>
																<td width="2%"><?=date('F', strtotime($row->start_date))?></td>
																<td width="2%"><?=date('d', strtotime($row->end_date))?></td>
																<td width="2%"><?=date('F', strtotime($row->end_date))?></td>
																<td width="3%">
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
																			echo "Ada";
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
																				echo "Draft Laporan";
																			}
																			else
																			{
																				if (strtotime($row->end_date) < strtotime(date('Y-m-d'))) 
																				{
																					echo "Laporan Belum Tersedia";
																				}
																				else
																				{
																					echo "Laporan Dalam Proses";
																				}
																			}
																		}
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
																			echo "Draft Laporan";
																		}
																		else
																		{
																			if (strtotime($row->end_date) < strtotime(date('Y-m-d'))) 
																			{
																				echo "Laporan Belum Tersedia";
																			}
																			else
																			{
																				echo "Laporan Dalam Proses";
																			}
																		}
																	}
																	?>
																</td>
																<?php
																if ($pembanding_awal == 'ALL' || $pembanding_akhir == 'ALL') {
																	?>
																	<td align="right" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;"'; } else { echo 'style="border-bottom:none;"'; } } ?>>
																		<?php if ($komponen != $komponen_val) { echo rupiah2($jumlah_rpd); } ?>
																	</td>
																	<td align="right" width="4%" <?php if ($row->kode_pk != '') { if ($pk == $row->kode_pk) { echo 'style="border-top:none;border-bottom:none;"'; } else { echo 'style="border-bottom:none;"'; } } ?>>
																		<?php if ($pk != $row->kode_pk) { echo rupiah2($row->anggaran_nominal); } ?>
																	</td>
																	<td align="right" width="4%"><?=rupiah2($jumlah_perencanaan)?></td>
																	<td align="right" width="4%"><?=rupiah2($jumlah_realisasi)?></td>
																	<?php
																} else {
																	// Nilai Awal
																	if ($pembanding_awal == 'RPD') {
																		$nilai_awal = $jumlah_rpd * 1;
																		?>
																		<td colspan="2" align="right" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;background:#efefef;"'; } else { echo 'style="border-bottom:none;background:#efefef;"'; } } else { echo 'style="background:#efefef;"'; } ?>>
																			<?php if ($komponen != $komponen_val) { echo rupiah2($jumlah_rpd); } ?>
																		</td>
																		<?php
																	} else if ($pembanding_awal == 'PKPT/PKPP') {
																		$nilai_awal = $sum_pkpt[$komponen_val] * 1;
																		?>
																		<td align="right" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;background:#efefef;"'; } else { echo 'style="border-bottom:none;background:#efefef;"'; } } else { echo 'style="background:#efefef;"'; } ?>>
																			<?php if ($komponen != $komponen_val) { echo rupiah2($sum_pkpt[$komponen_val]); } ?>
																		</td>
																		<td align="right" width="4%" <?php if ($row->kode_pk != '') { if ($pk == $row->kode_pk) { echo 'style="border-top:none;border-bottom:none;"'; } else { echo 'style="border-bottom:none;"'; } } ?>>
																			<?php if ($pk != $row->kode_pk) { echo rupiah2($row->anggaran_nominal); } ?>
																		</td>
																		<?php
																	} else if ($pembanding_awal == 'Perencanaan Penugasan') {
																		$nilai_awal = $sum_perencanaan[$komponen_val] * 1;
																		?>
																		<td align="right" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;background:#efefef;"'; } else { echo 'style="border-bottom:none;background:#efefef;"'; } } else { echo 'style="background:#efefef;"'; } ?>>
																			<?php if ($komponen != $komponen_val) { echo rupiah2($sum_perencanaan[$komponen_val]); } ?>
																		</td>
																		<td align="right" width="4%"><?=rupiah2($jumlah_perencanaan)?></td>
																		<?php
																	} else if ($pembanding_awal == 'Pelaksanaan Penugasan') {
																		$nilai_awal = $sum_realisasi[$komponen_val] * 1;
																		?>
																		<td align="right" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;background:#efefef;"'; } else { echo 'style="border-bottom:none;background:#efefef;"'; } } else { echo 'style="background:#efefef;"'; } ?>>
																			<?php if ($komponen != $komponen_val) { echo rupiah2($sum_realisasi[$komponen_val]); } ?>
																		</td>
																		<td align="right" width="4%"><?=rupiah2($jumlah_realisasi)?></td>
																		<?php
																	}

																	// Nilai Akhir
																	if ($pembanding_akhir == 'RPD') {
																		$nilai_akhir = $jumlah_rpd * 1;
																		?>
																		<td colspan="2" align="right" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;background:#efefef;"'; } else { echo 'style="border-bottom:none;background:#efefef;"'; } } else { echo 'style="background:#efefef;"'; } ?>>
																			<?php if ($komponen != $komponen_val) { echo rupiah2($jumlah_rpd); } ?>
																		</td>
																		<?php
																	} else if ($pembanding_akhir == 'PKPT/PKPP') {
																		$nilai_akhir = $sum_pkpt[$komponen_val] * 1;
																		?>
																		<td align="right" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;background:#efefef;"'; } else { echo 'style="border-bottom:none;background:#efefef;"'; } } else { echo 'style="background:#efefef;"'; } ?>>
																			<?php if ($komponen != $komponen_val) { echo rupiah2($sum_pkpt[$komponen_val]); } ?>
																		</td>
																		<td align="right" width="4%" <?php if ($row->kode_pk != '') { if ($pk == $row->kode_pk) { echo 'style="border-top:none;border-bottom:none;"'; } else { echo 'style="border-bottom:none;"'; } } ?>>
																			<?php if ($pk != $row->kode_pk) { echo rupiah2($row->anggaran_nominal); } ?>
																		</td>
																		<?php
																	} else if ($pembanding_akhir == 'Perencanaan Penugasan') {
																		$nilai_akhir = $sum_perencanaan[$komponen_val] * 1;
																		?>
																		<td align="right" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;background:#efefef;"'; } else { echo 'style="border-bottom:none;background:#efefef;"'; } } else { echo 'style="background:#efefef;"'; } ?>>
																			<?php if ($komponen != $komponen_val) { echo rupiah2($sum_perencanaan[$komponen_val]); } ?>
																		</td>
																		<td align="right" width="4%"><?=rupiah2($jumlah_perencanaan)?></td>
																		<?php
																	} else if ($pembanding_akhir == 'Pelaksanaan Penugasan') {
																		$nilai_akhir = $sum_realisasi[$komponen_val] * 1;
																		?>
																		<td align="right" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;background:#efefef;"'; } else { echo 'style="border-bottom:none;background:#efefef;"'; } } else { echo 'style="background:#efefef;"'; } ?>>
																			<?php if ($komponen != $komponen_val) { echo rupiah2($sum_realisasi[$komponen_val]); } ?>
																		</td>
																		<td align="right" width="4%"><?=rupiah2($jumlah_realisasi)?></td>
																		<?php
																	}

																	$jumlah_gap        = $nilai_awal - $nilai_akhir;
																	$jumlah_persentase = ($nilai_awal - $nilai_akhir) / $nilai_akhir * 100;
																	// $jumlah_persentase = ($nilai_akhir / $nilai_awal) * 100;
																	?>
																	<td align="right" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;"'; } else { echo 'style="border-bottom:none;"'; } } ?> class="fw800 <?php if ($jumlah_persentase > 5 || abs($jumlah_persentase) > 5) { echo 'fcred'; } else { echo 'fcgreen'; } ?>">
																		<?php if ($komponen != $komponen_val) { echo rupiah2($jumlah_gap); } ?>
																	</td>
																	<td align="center" width="4%" <?php if ($komponen_val != '') { if ($komponen == $komponen_val) { echo 'style="border-top:none;border-bottom:none;"'; } else { echo 'style="border-bottom:none;"'; } } ?> class="fw800 <?php if ($jumlah_persentase > 5 || abs($jumlah_persentase) > 5) { echo 'fcred'; } else { echo 'fcgreen'; } ?>">
																		<?php if ($komponen != $komponen_val) { echo round($jumlah_persentase, 2).'%'; } ?>
																	</td>
																	<?php
																}
																?>
															</tr>
															<?php
															$komponen = $komponen_val;
															$pk       = $row->kode_pk;
														}
														?>
													</tbody>
													<tfoot style="background: aquamarine;font-weight: 800;font-family: none;">
														<tr>
															<td align="center" colspan="16">TOTAL</td>
															<?php
															if ($pembanding_awal == 'ALL' || $pembanding_akhir == 'ALL') {
																?>
																<td align="right"><?=rupiah2($t_rpd)?></td>
																<td align="right"><?=rupiah2($t_pkpt)?></td>
																<td align="right"><?=rupiah2($t_perencanaan)?></td>
																<td align="right"><?=rupiah2($t_pelaksanaan)?></td>
																<?php
															} else {
																// Nilai Awal
																if ($pembanding_awal == 'RPD') {
																	$t_nilai_awal = $t_rpd * 1;
																	?>
																	<td align="right" colspan="2"><?=rupiah2($t_rpd)?></td>
																	<?php
																} else if ($pembanding_awal == 'PKPT/PKPP') {
																	$t_nilai_awal = $t_pkpt * 1;
																	?>
																	<td align="right" colspan="2"><?=rupiah2($t_pkpt)?></td>
																	<?php
																} else if ($pembanding_awal == 'Perencanaan Penugasan') {
																	$t_nilai_awal = $t_perencanaan * 1;
																	?>
																	<td align="right" colspan="2"><?=rupiah2($t_perencanaan)?></td>
																	<?php
																} else if ($pembanding_awal == 'Pelaksanaan Penugasan') {
																	$t_nilai_awal = $t_pelaksanaan * 1;
																	?>
																	<td align="right" colspan="2"><?=rupiah2($t_pelaksanaan)?></td>
																	<?php
																}

																// Nilai Akhir
																if ($pembanding_akhir == 'RPD') {
																	$t_nilai_akhir = $t_rpd * 1;
																	?>
																	<td align="right" colspan="2"><?=rupiah2($t_rpd)?></td>
																	<?php
																} else if ($pembanding_akhir == 'PKPT/PKPP') {
																	$t_nilai_akhir = $t_pkpt * 1;
																	?>
																	<td align="right" colspan="2"><?=rupiah2($t_pkpt)?></td>
																	<?php
																} else if ($pembanding_akhir == 'Perencanaan Penugasan') {
																	$t_nilai_akhir = $t_perencanaan * 1;
																	?>
																	<td align="right" colspan="2"><?=rupiah2($t_perencanaan)?></td>
																	<?php
																} else if ($pembanding_akhir == 'Pelaksanaan Penugasan') {
																	$t_nilai_akhir = $t_pelaksanaan * 1;
																	?>
																	<td align="right" colspan="2"><?=rupiah2($t_pelaksanaan)?></td>
																	<?php
																}

																$t_gap        = $t_nilai_awal - $t_nilai_akhir;
																$t_persentase = ($t_nilai_awal - $t_nilai_akhir) / $t_nilai_akhir * 100;
																// $t_persentase = ($t_nilai_akhir / $t_nilai_awal) * 100;
																?>
																<td align="right"><?=rupiah2($t_gap)?></td>
																<td align="center"><?=round($t_persentase, 2)?>%</td>
																<?php
															}
															?>
														</tr>
													</tfoot>
												</table>
											</div>
											<div class="tab-pane fade" id="tabs-laporan-rpd" role="tabpanel" aria-labelledby="tabs-laporan-rpd-tab">
												<table class="table table-bordered table-hover table-sm mb-0" id="datatable2" style="width:150%;">
													<thead>
														<tr>
															<td rowspan="2" align="center">No</td>
															<td rowspan="2" align="center">Satuan Kerja</td>
															<td rowspan="2" align="center">Komponen</td>
															<td align="center" colspan="<?=COUNT($result_bulan)?>">KEBUTUHAN DANA TAHUN <?=$tahun?></td>
															<td rowspan="2" align="center">Total</td>
														</tr>
														<tr>
															<?php
															foreach ($result_bulan as $key => $value) {
																?>
																<td align="center"><?=$value?></td>
																<?php
															}
															?>
														</tr>
													</thead>
													<tbody>
														<?php
														$no = 1;
														foreach ($result_rpd as $row_rpd) {
															?>
															<tr>
																<td align="center" width="1%"><?=$no++?>.</td>
																<td width="10%"><?=$row_rpd->satuan_kerja?></td>
																<td width="20%"><?=$row_rpd->komponen?></td>
																<?php
																$t_perbulan = 0;
																foreach ($result_bulan as $key => $value) {
																	$this->db->select("SUM(nominal) as nominal_rpd", false);
																	$this->db->from("z_parameter_rpd");
																	if ($tahun != '') {
																		$this->db->where("tahun",$tahun);
																	}
																	$this->db->where("bulan",$key);
																	$this->db->where("komponen",$row_rpd->komponen);
																	$this->db->where("pelaksana_id",$row_rpd->pelaksana_id);
																	$data_rpd = $this->db->get()->row();
																	$t_perbulan += $data_rpd->nominal_rpd;
																	?>
																	<td align="right" width="5%"><?=rupiah2($data_rpd->nominal_rpd)?></td>
																	<?php
																}
																?>
																<td align="right" width="5%"><?=rupiah2($t_perbulan)?></td>
															</tr>
															<?php
														}
														?>
													</tbody>
													<tfoot style="background: aquamarine;font-weight: 800;font-family: none;">
														<tr>
															<td align="center" colspan="3">GRAND TOTAL</td>
															<?php
															$gt_perbulan = 0;
															foreach ($result_bulan as $key => $value) {
																$this->db->select("SUM(nominal) as nominal_rpd", false);
																$this->db->from("z_parameter_rpd");
																if ($tahun != '') {
																	$this->db->where("tahun",$tahun);
																}
																$this->db->where("bulan",$key);
																$data_rpd = $this->db->get()->row();
																$gt_perbulan += $data_rpd->nominal_rpd;
																?>
																<td align="right"><?=rupiah2($data_rpd->nominal_rpd)?></td>
																<?php
															}
															?>
															<td align="right"><?=rupiah2($gt_perbulan)?></td>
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

		// $("#datatable").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": false,
		// 	"autoWidth": true,
		// 	"fixedHeader": true,
		// 	"paging":   false,
		// 	"scrollY": true,
		// 	"scrollX": true,
		// 	"info": false,
		// 	"searching": true,
		// 	"ordering": false,
		// 	"buttons": [
		// 	'colvis',
		// 	'copyHtml5',
		// 	// 'csvHtml5',
		// 	// 'excelHtml5',
		// 	// 'pdfHtml5',
		// 	// 'print'
		// 	],
		// });
		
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
			window.open("<?php echo site_url();?>audit/laporan/monev_excel/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($pelaksana_id)?>/<?=base64_encode($pelaksana_bidang_id)?>/<?=base64_encode($tipe_id)?>/<?=base64_encode($tipe_sub_id)?>/<?=base64_encode($laporan)?>","_blank");
		});	

		$('#download-lampiran').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url();?>audit/laporan/kegiatan_laporan_download/<?=base64_encode($unit_kerja)?>/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($tipe)?>/<?=base64_encode($tipe_sub)?>/<?=base64_encode($laporan)?>","_blank");
		});	
		
	});
</script>