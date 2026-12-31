<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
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
	.progress-bar {
		display: -ms-flexbox;
		display: flex;
		-ms-flex-direction: column;
		flex-direction: column;
		-ms-flex-pack: center;
		justify-content: center;
		overflow: hidden;
		color: #fff;
		text-align: center;
		white-space: nowrap;
		background-color: #28a745;
		transition: width .6s ease;
	}
	.progress-bar-2 {
		display: -ms-flexbox;
		display: flex;
		-ms-flex-direction: column;
		flex-direction: column;
		-ms-flex-pack: center;
		justify-content: center;
		overflow: hidden;
		color: #fff;
		text-align: center;
		white-space: nowrap;
		background-color: #001f3f;
		transition: width .6s ease;
	}
	dl,
	ol,
	ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}

	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}

	.dataTables_scrollHeadInner, .dataTables_scrollHeadInner table {
		width: 100% !important;
	}
</style>
<?php
$list_status = array(
	'ALL' => 'Pilih Semua',
	'4' => 'Sesuai',
	'2' => 'Belum Sesuai',
	'0' => 'Belum Ditindaklanjuti',
	'3' => 'Tidak Dapat Ditindaklanjuti',
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-8">
				<div class="card card-widget">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-bookmark"></i> Detail Temuan</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<table class="table table-striped table-bordered table-sm fs14 ffRoboto">
									<tr>
										<td width="20%">Tahun</td>
										<td width="1%">:</td>
										<td><?=$detail->tahun_audit?></td>
									</tr>
									<tr>
										<td width="20%">No LHP</td>
										<td width="1%">:</td>
										<td><?=$detail->nomor_lhp?></td>
									</tr>
									<tr>
										<td width="20%">Judul LHP</td>
										<td width="1%">:</td>
										<td><?=$detail->judul_lhp?></td>
									</tr>
									<tr>
										<td width="20%">Judul Temuan</td>
										<td width="1%">:</td>
										<td><?=$detail->judul_temuan?></td>
									</tr>
									<tr>
										<td width="20%">Nilai Temuan</td>
										<td width="1%">:</td>
										<td><?=rupiah($detail->nilai_temuan)?></td>
									</tr>
								</table>

								<table class="table table-bordered table-sm fs14 ffRoboto mb-0">
									<tr style="background:#f2f2f2;">
										<td colspan="2"><i class="fa fa-angle-double-right"></i> Kondisi</td>
										<td width="10%" align="center">
											<!-- <?php
											if ($this->session->userdata('role_id') == 1) {
												?>
												<?php
												if ($kondisi) {
													?>
													<button type="button" class="btn btn-xs btn-danger delete-kksa" id="KONDISI:<?=$eksternal_id?>:<?=$eksternal_temuan_id?>"><i class="fa fa-trash"></i></button>
													<?php
												}
												?>
												<button type="button" class="btn btn-xs btn-info action-kksa" id="KONDISI:<?=$eksternal_id?>:<?=$eksternal_temuan_id?>"><i class="fa fa-pencil"></i> Manage</button>
												<?php
											}
											?> -->
										</td>
									</tr>
									<?php
										if (!empty($detail->kondisi)) { 
										?>
											<tr>
												<td colspan="3"><?=$detail->kondisi?></td>
											</tr>
										<?php 
										} else { 
										?>
											<tr>
												<td colspan="3" align="center">
													<i class="fa fa-info-circle"></i> Kondisi belum tersedia
												</td>
											</tr>
										<?php 
										} 
									?>
									<tr style="background:#f2f2f2;">
										<td colspan="2"><i class="fa fa-angle-double-right"></i> Kriteria</td>
										<td width="10%" align="center">
											<!-- <?php
											if ($this->session->userdata('role_id') == 1) {
												?>
												<?php
												if ($kriteria) {
													?>
													<button type="button" class="btn btn-xs btn-danger delete-kksa" id="KRITERIA:<?=$eksternal_id?>:<?=$eksternal_temuan_id?>"><i class="fa fa-trash"></i></button>
													<?php
												}
												?>
												<button type="button" class="btn btn-xs btn-info action-kksa" id="KRITERIA:<?=$eksternal_id?>:<?=$eksternal_temuan_id?>"><i class="fa fa-pencil"></i> Manage</button>
												<?php
											}
											?> -->
										</td>
									</tr>
									<?php
										if (!empty($detail->kriteria)) {
										?>
											<tr>
												<td colspan="3"><?=$detail->kriteria?></td>
											</tr>
										<?php
										} else {
										?>
											<tr>
												<td colspan="3" align="center">
													<i class="fa fa-info-circle"></i> Kriteria belum tersedia
												</td>
											</tr>
										<?php
										}
									?>
									<tr style="background:#f2f2f2;">
										<td colspan="2"><i class="fa fa-angle-double-right"></i> Sebab</td>
										<td width="10%" align="center">
											<!-- <?php
											if ($this->session->userdata('role_id') == 1) {
												?>
												<?php
												if ($sebab) {
													?>
													<button type="button" class="btn btn-xs btn-danger delete-kksa" id="SEBAB:<?=$eksternal_id?>:<?=$eksternal_temuan_id?>"><i class="fa fa-trash"></i></button>
													<?php
												}
												?>
												<button type="button" class="btn btn-xs btn-info action-kksa" id="SEBAB:<?=$eksternal_id?>:<?=$eksternal_temuan_id?>"><i class="fa fa-pencil"></i> Manage</button>
												<?php
											}
											?> -->
										</td>
									</tr>
									                                                                        <?php
                                                                                if (!empty($detail->sebab) || !empty($detail->kode_penyebab)) {
                                                                                ?>
                                                                                        <tr>
                                                                                                <td colspan="3">
                                                                                                        <?php if (!empty($detail->kode_penyebab)) { ?>
                                                                                                                <div class="mb-2">
                                                                                                                        <span class="badge badge-info">Kode Penyebab: <?= htmlspecialchars($detail->kode_penyebab) ?><?= !empty($detail->penyebab_nama) ? ' - ' . htmlspecialchars($detail->penyebab_nama) : '' ?></span>
                                                                                                                </div>
                                                                                                        <?php } ?>
                                                                                                        <?= $detail->sebab ?>
                                                                                                </td>
                                                                                        </tr>
                                                                                <?php
                                                                                } else {
                                                                                ?>
                                                                                        <tr>
                                                                                                <td colspan="3" align="center">
                                                                                                        <i class="fa fa-info-circle"></i> Sebab belum tersedia
                                                                                                </td>
                                                                                        </tr>
                                                                                <?php
                                                                                }
                                                                        ?>
									<tr style="background:#f2f2f2;">
										<td colspan="2"><i class="fa fa-angle-double-right"></i> Akibat</td>
										<td width="10%" align="center">
											<!-- <?php
											if ($this->session->userdata('role_id') == 1) {
												?>
												<?php
												if ($akibat) {
													?>
													<button type="button" class="btn btn-xs btn-danger delete-kksa" id="AKIBAT:<?=$eksternal_id?>:<?=$eksternal_temuan_id?>"><i class="fa fa-trash"></i></button>
													<?php
												}
												?>
												<button type="button" class="btn btn-xs btn-info action-kksa" id="AKIBAT:<?=$eksternal_id?>:<?=$eksternal_temuan_id?>"><i class="fa fa-pencil"></i> Manage</button>
												<?php
											}
											?> -->
										</td>
									</tr>
									<?php
										if (!empty($detail->akibat)) {
										?>
											<tr>
												<td colspan="3"><?=$detail->akibat?></td>
											</tr>
										<?php
										} else {
										?>
											<tr>
												<td colspan="3" align="center">
													<i class="fa fa-info-circle"></i> Akibat belum tersedia
												</td>
											</tr>
										<?php
										}
									?>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="col-4">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group">
									<label>Eselon I</label>
									<?=form_dropdown('eselon',$list_eselon,set_value('eselon',isset($default['eselon']) ? $default['eselon'] : $eselon),'', "id='eselon' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker',$list_satker,set_value('satker',isset($default['satker']) ? $default['satker'] : $satker),'', "id='satker' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Status Rekomendasi</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<label>&nbsp;</label>
								<button class="btn btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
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
						<?php
						if ($this->session->userdata('role_id') == 1)
						{
							?>
							<div class="card-tools">
								<button type="button" class="btn btn-default bg-gradient-navy action-tambah" title="Tambah Rekomendasi BPK">
									<i class="fa fa-plus"></i> Tambah Rekomendasi BPK
								</button>
							</div>
							<?php
						}
						?>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-hover table-sm fs14 ffRoboto">
							<thead>
								<tr class="tb-header-bg">
									<td>Kode</td>
									<td>Rekomendasi BPK</td>
									<td>Nilai Rekomendasi BPK</td>
									<td>Unit Eselon I</td>
									<td>Status Rekomendasi BPK</td>
									<td>Satker Penanggung Jawab</td>
									<td>Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$t_nilai_rekomendasi = 0;
								foreach ($result as $row)
								{
									$t_nilai_rekomendasi += $row->nilai * 1;

									$this->db->select("COUNT(a.id) as jumlah_rekomendasi", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi a");
									$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
									$this->db->join("z_manajemen_auditee c","b.esselon_id = c.id","LEFT");
									$this->db->where("a.eksternal_id", $detail->eksternal_id);
									$this->db->where("a.eksternal_temuan_id", $detail->id);
									$this->db->where("a.rekomendasi_id", $row->id);
									if ($this->session->userdata('role_id') != 1)
									{
										if ($this->session->userdata('role_id') != 31)
										{
											if ($this->session->userdata('role_id') != 19)
											{
												if ($this->session->userdata('role_id') != 35)
												{
													if ($this->session->userdata('role_id') != 22)
													{
														if ($this->session->userdata('role_id') != 25)
														{
															if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12)
															{
																$this->db->where("b.esselon_id = '$eselon'");
															}
															else
															{
																if ($eselon != 'ALL')
																{
																	$this->db->where("b.esselon_id = '$eselon'");
																}
																else
																{
																	$this->db->where("b.esselon_id IN ($impeselon)");
																}
															}
														}
													}	
												}
											}
										}
									}
									$this->db->where("a.deleted", 0);
									$rekomendasi = $this->db->get()->row();

									$this->db->select("a.*, b.esselon_id as eselon_id, COUNT(*) as jumlah_eselon, c.kode as satker", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi a");
									$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
									$this->db->join("z_manajemen_auditee c","b.esselon_id = c.id","LEFT");
									$this->db->where("a.eksternal_id", $detail->eksternal_id);
									$this->db->where("a.eksternal_temuan_id", $detail->id);
									$this->db->where("a.rekomendasi_id", $row->id);
									if ($this->session->userdata('role_id') != 1)
									{
										if ($this->session->userdata('role_id') != 31)
										{
											if ($this->session->userdata('role_id') != 19)
											{
												if ($this->session->userdata('role_id') != 35)
												{
													if ($this->session->userdata('role_id') != 22)
													{
														if ($this->session->userdata('role_id') != 25)
														{
															if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12)
															{
																$this->db->where("b.esselon_id = '$eselon'");
															}
															else
															{
																if ($eselon != 'ALL')
																{
																	$this->db->where("b.esselon_id = '$eselon'");
																}
																else
																{
																	$this->db->where("b.esselon_id IN ($impeselon)");
																}
															}
														}
													}
												}
											}
										}
									}
									$this->db->where("a.deleted", 0);
									$this->db->group_by("b.esselon_id");
									$this->db->order_by("b.nama");
									$rekomendasi_satker = $this->db->get()->result();

									$this->db->select("COUNT(a.id) as jumlah_rekomendasi", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi a");
									$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
									$this->db->join("z_manajemen_auditee c","b.esselon_id = c.id","LEFT");
									$this->db->where("a.eksternal_id", $detail->eksternal_id);
									$this->db->where("a.eksternal_temuan_id", $detail->id);
									$this->db->where("a.rekomendasi_id", $row->id);
									if ($this->session->userdata('role_id') != 1)
									{
										if ($this->session->userdata('role_id') != 31)
										{
											if ($this->session->userdata('role_id') != 19)
											{
												if ($this->session->userdata('role_id') != 35)
												{
													if ($this->session->userdata('role_id') != 22)
													{
														if ($this->session->userdata('role_id') != 25)
														{
															if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12)
															{
																$this->db->where("b.esselon_id = '$eselon'");
															}
															else
															{
																if ($eselon != 'ALL')
																{
																	$this->db->where("b.esselon_id = '$eselon'");
																}
																else
																{
																	$this->db->where("b.esselon_id IN ($impeselon)");
																}
															}
														}
													}	
												}
											}
										}
									}
									$this->db->where("a.deleted", 0);
									$this->db->where("a.status", 4);
									$rekomendasi_done = $this->db->get()->row();

									$persentase = ($rekomendasi_done->jumlah_rekomendasi / $rekomendasi->jumlah_rekomendasi) * 100;

									if($row->status == 1){
										$status = "On Progress";
										$background = "#efb300";
									}else if($row->status == 2){
										$status = "Belum Sesuai";
										$background = "#dc3545";
									}else if($row->status == 3){
										$status = "Tidak Dapat Ditindak Lanjuti";
										$background = "#17a2b8";
									}else if($row->status == 4){
										$status = "Sudah Sesuai";
										$background = "#28a745";
									}else{
										$status = "Belum Ditindaklanjuti";
										$background = "#808080";
									}
									?>
									<tr>
										<td width="1%" align="center" title="<?=$row->kelompok_nama?>"><?php if ($row->kode_kelompok != 0) { echo $row->kode_kelompok; } else { echo "-"; } ?></td>
										<td width="50%">
											<?=$row->deskripsi?>
											<br>
											<br>
											<b>Progres :</b>
											<div class="progress" style="background: #d8d8d8;">
												<div class="progress-bar progress-bar-success progress-bar-striped active" role="progressbar" aria-valuenow="<?=round($persentase)?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=round($persentase)?>%">
													<b><?=round($persentase)?>%</b>
												</div>
											</div>
										</td>
										<td align="right"><?=rupiah($row->nilai)?></td>
										<td width="30%">
											<?php
											if ($rekomendasi_satker)
											{
												?>
												<table class="table table-bordered table-sm">
													<?php
													foreach ($rekomendasi_satker as $row_rekomendasi)
													{
														$this->db->select("COUNT(a.id) as jumlah_rekomendasi", false);
														$this->db->from("z_audit_eksternal_satker_rekomendasi a");
														$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
														$this->db->join("z_manajemen_auditee c","b.esselon_id = c.id","LEFT");
														$this->db->where("a.eksternal_id", $detail->eksternal_id);
														$this->db->where("a.eksternal_temuan_id", $detail->id);
														$this->db->where("a.rekomendasi_id", $row->id);
														$this->db->where("b.esselon_id", $row_rekomendasi->eselon_id);
														$this->db->where("a.deleted", 0);
														$this->db->where("a.status", 4);
														$rekomendasi_eselon_done = $this->db->get()->row();

														$persentase_eselon = ($rekomendasi_eselon_done->jumlah_rekomendasi / $row_rekomendasi->jumlah_eselon) * 100;
														?>
														<tr>
															<td><i class="fa fa-building"></i> <span style="font-style: italic;"><?=$row_rekomendasi->satker?></span></td>
															<td width="40%">
																<div class="progress" style="background: #d8d8d8;">
																	<div class="progress-bar-2 progress-bar-success progress-bar-striped active" role="progressbar" aria-valuenow="<?=round($persentase_eselon)?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=round($persentase_eselon)?>%">
																		<b><?=round($persentase_eselon)?>%</b>
																	</div>
																</div>
															</td>
															<td width="15%">
																<b><?=rupiah($row_rekomendasi->jumlah_eselon)?></b>
																<a class="btn bg-gradient-warning btn-xs action-detail-rekomendasi-eselon-<?=$row_rekomendasi->id?>" title="View Rekomendasi <?=$row_rekomendasi->satker?>"><i class="fa fa-search"></i></a>
															</td>
														</tr>
														<script type="text/javascript">
															$(document).ready(function () {
																$('.action-detail-rekomendasi-eselon-<?=$row_rekomendasi->id?>').bind('click', function(e) {
																	e.preventDefault();
																	window.location.href = "<?php echo site_url();?>tlhp/eksternal/rekomendasi_satker/<?=base64_encode($detail->eksternal_id)?>/<?=base64_encode($detail->id)?>/<?=base64_encode($row->id)?>/<?=base64_encode($row_rekomendasi->eselon_id)?>";
																});
															});
														</script>
														<?php
													}
													?>
												</table>
												<?php
											}
											else
											{
												echo "-";
											}
											?>
										</td>
										<td align="center" style="background: <?=$background?>;color: white;font-weight: 800;">
											<?=$status?>
										</td>
										<td align="center">
											<b><?=rupiah($rekomendasi->jumlah_rekomendasi)?></b>
											<br><a class="btn bg-gradient-warning btn-xs action-detail-rekomendasi-satker-<?=$row->id?>" title="View Rekomendasi Satker"><i class="fa fa-search"></i></a>
										</td>
										<td align="center">
											<?php
											if ($this->session->userdata('role_id') == 1) {
												?>
												<div class="btn-group-vertical">
													<button type="button" class="btn btn-default bg-gradient-navy action-ubah" id="<?=$row->id?>" title="Ubah Rekomendasi BPK">
														<i class="fa fa-pencil"></i>
													</button>
													<button type="button" class="btn btn-default bg-gradient-navy action-hapus" id="<?=$row->id?>" title="Hapus Rekomendasi BPK">
														<i class="fa fa-trash"></i>
													</button>
												</div>
												<?php
											} else {
												echo "-";
											}
											?>
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-detail-rekomendasi-satker-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.href = "<?php echo site_url();?>tlhp/eksternal/rekomendasi_satker/<?=base64_encode($detail->eksternal_id)?>/<?=base64_encode($detail->id)?>/<?=base64_encode($row->id)?>";
											});
										});
									</script>
									<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr class="tb-header-bg">
									<td colspan="2" align="center">Total Nilai Rekomendasi</td>
									<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
									<td colspan="4">&nbsp;</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
			<div class="col-12">
				<button type="button" id="back" class="btn btn-default mb-3" style="width: 100%;"><i class="fa fa-arrow-left"></i> Kembali</button>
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

		$('.swalDefaultSuccess').click(function() {
			Toast.fire({
				icon: 'success',
				title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
			})
		});

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false, /* Matikan responsive agar tidak melipat */
			"scrollX": true,     /* Tambahkan ini agar tabel bisa di-scroll ke kanan */
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"aaSorting": [],
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
				'print'
			],
		});

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			document.location.href = "<?=site_url()?>tlhp/eksternal/rekomendasi_add/<?=base64_encode($detail->eksternal_id)?>/<?=base64_encode($detail->id)?>";
		});

		$('.action-ubah').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			document.location.href = "<?=site_url()?>tlhp/eksternal/rekomendasi_add/<?=base64_encode($detail->eksternal_id)?>/<?=base64_encode($detail->id)?>/" + btoa(id);
		});

		$('.action-hapus').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			var setuju = confirm('Apakah anda yakin akan menghapus rekomendasi ini?');
			if(setuju==true)
			{
				document.location.href = "<?=site_url()?>tlhp/eksternal/rekomendasi_delete/<?=base64_encode($detail->eksternal_id)?>/<?=base64_encode($detail->id)?>/" + btoa(id);
			}
		});

		$('#eselon').on('change', function() {
			var esselon_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/get_satker')?>",
				dataType: "json",
				data: {esselon_id: esselon_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#satker').html(html);
				},
			});
		});

		// $('.action-kksa').on('click', function() {
		// 	var ex 					= $(this).attr('id').split(':');
		// 	var kategori            = ex[0];
		// 	var eksternal_id        = ex[1];
		// 	var eksternal_temuan_id = ex[2];
		// 	$.ajax({
		// 		url: '<?php echo site_url(); ?>tlhp/eksternal/temuan_kksa_manage/'+btoa(kategori)+'/'+btoa(eksternal_id)+'/'+btoa(eksternal_temuan_id),
		// 		dataType: 'html',
		// 		beforeSend: function() {
		// 			$.blockUI({
		// 				css: {
		// 					border: 'none',
		// 					backgroundColor: '#000',
		// 					'-webkit-border-radius': '10px',
		// 					'-moz-border-radius': '10px',
		// 					opacity: .5,
		// 					color: '#fff'
		// 				}
		// 			});
		// 		},
		// 		success: function(data) {
		// 			setTimeout(function() {
		// 				$.unblockUI();
		// 				$('#activator').html(data);
		// 			}, 500);
		// 		}
		// 	});
		// });

		// $('.delete-kksa').on('click', function() {
		// 	var ex 					= $(this).attr('id').split(':');
		// 	var kategori            = ex[0];
		// 	var eksternal_id        = ex[1];
		// 	var eksternal_temuan_id = ex[2];
		// 	var setuju = confirm('Apakah anda yakin akan menghapus '+kategori+' ini?');
		// 	if (setuju == true) {
		// 		window.location.replace("<?php echo site_url(); ?>tlhp/eksternal/temuan_kksa_delete/"+btoa(kategori)+"/"+btoa(eksternal_id)+"/"+btoa(eksternal_temuan_id));
		// 	}
		// });

		$('#back').bind('click', function(e) {
			e.preventDefault();
			document.location.href = "<?=site_url()?>tlhp/eksternal/temuan/<?=base64_encode($detail->eksternal_id)?>";
		});
	});
</script>
