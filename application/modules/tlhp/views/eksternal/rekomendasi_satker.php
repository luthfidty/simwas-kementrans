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
	.select2-selection--single {
		height: 100% !important;
	}
	.select2-selection__rendered{
		word-wrap: break-word !important;
		text-overflow: inherit !important;
		white-space: normal !important;
	}
	.hiddenRow {
		padding: 0 0px !important;
		background-color: white;
		font-size: 14px;
		border: none !important;
	}
	.dnone {
		display: none;
	}
	.modal-fullscreen {
		width: 100vw;
		height: 100%;
		max-width: none;
		margin: 0;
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
</style>
<?php
if ($this->session->userdata('role_id') == 1)
{
	?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Rekomendasi Satker"><i class="fa fa-plus"></i></button>
		<button type="button" class="btn btn-block bg-gradient-navy action-ubah" title="Ubah Rekomendasi Satker"><i class="fa fa-pencil"></i></button>
		<button type="button" class="btn btn-block bg-gradient-navy action-hapus" title="Hapus Rekomendasi Satker"><i class="fa fa-trash"></i></button>
		<button type="button" class="btn btn-block bg-gradient-navy action-rekam-jejak" title="Mapping Rekam Jejak"><i class="fa fa-exchange"></i></button>
	</div>
	<?php
}
?>

<?php
$list_status = array(
	'ALL' => 'Pilih Semua',
	'0' => 'Belum Ditindaklanjuti',
	// '1' => 'On Progress',
	'2' => 'Belum Sesuai',
	'3' => 'Tidak Dapat Ditindaklanjuti',
	'4' => 'Selesai',
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-8">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-bookmark"></i> Detail Rekomendasi BPK</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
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
										<th width="25%">Tahun</th>
										<td width="1%">:</td>
										<td><?=$detail->tahun_audit?></td>
									</tr>
									<tr>
										<th width="25%">No LHP</th>
										<td width="1%">:</td>
										<td><?=$detail->nomor_lhp?></td>
									</tr>
									<tr>
										<th width="25%">Judul LHP</th>
										<td width="1%">:</td>
										<td><?=$detail->judul_lhp?></td>
									</tr>
									<tr>
										<th width="25%">Judul Temuan</th>
										<td width="1%">:</td>
										<td><?=$detail->judul_temuan?></td>
									</tr>
									<tr>
										<th width="25%">Nilai Temuan</th>
										<td width="1%">:</td>
										<td><?=rupiah($detail->nilai_temuan)?></td>
									</tr>
									<tr>
										<th width="25%">Rekomendasi BPK</th>
										<td width="1%">:</td>
										<td><?=$detail->judul_rekomendasi?></td>
									</tr>
									<tr>
										<th width="25%">Nilai Rekomendasi BPK</th>
										<td width="1%">:</td>
										<td><?=rupiah($detail->nilai_rekomendasi)?></td>
									</tr>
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
									<label>Satuan Kerja Obrik</label>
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
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14 ffRoboto">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">ID</td>
									<td>Satker Eselon I</td>
									<td>Satker Obrik</td>
									<td>Nomor Rekomendasi</td>
									<td>Kode Rekomendasi</td>
									<td>Rekomendasi Satker</td>
									<td>Rencana Aksi</td>
									<td>Nilai Rekomendasi</td>
									<td>Tindak Lanjut</td>
									<td>Status Rekomendasi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$t_nilai_rekomendasi_satker = 0;
								foreach ($result as $row)
								{
									$t_nilai_rekomendasi_satker += $row->nilai * 1;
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

									$this->db->select("COUNT(*) as jumlah_tindaklanjut", false);
									$this->db->from("z_audit_eksternal_tindak_lanjut");
									$this->db->where("rekomendasi_satker_id", $row->id);
									$this->db->where("deleted", 0);
									$tindaklanjut = $this->db->get()->row();

									$this->db->select("a.*, b.deskripsi, c.nomor as nomor_sk, c.file_pendukung", false);
									$this->db->from("z_audit_eksternal_rekam_jejak a");
									$this->db->join("z_audit_eksternal_temuan_kksa b","a.eksternal_kksa_id = b.id","LEFT");
									$this->db->join("z_rekam_jejak_sk c","a.sk_id = c.id AND c.deleted = 0","LEFT");
									$this->db->where("a.kategori IN('ESELON I','ESELON II','ESELON III / TIM KERJA','KPA','PPK','PPSPM','BENDAHARA PENERIMAAN','BENDAHARAN PENGELUARAN','PEJABAT PENGADAAN','PANITIA PENGADAAN')");
									$this->db->where("a.rekomendasi_satker_id", $row->id);
									$this->db->where("a.deleted", 0);
									$pejabat_terkait = $this->db->get()->result();

									$this->db->select("a.*, b.deskripsi", false);
									$this->db->from("z_audit_eksternal_rekam_jejak a");
									$this->db->join("z_audit_eksternal_temuan_kksa b","a.eksternal_kksa_id = b.id","LEFT");
									$this->db->where("a.kategori", "PJ");
									$this->db->where("a.rekomendasi_satker_id", $row->id);
									$this->db->where("a.deleted", 0);
									$pj = $this->db->get()->result();

									$this->db->select("a.*, b.deskripsi", false);
									$this->db->from("z_audit_eksternal_rekam_jejak a");
									$this->db->join("z_audit_eksternal_temuan_kksa b","a.eksternal_kksa_id = b.id","LEFT");
									$this->db->where("a.kategori", "KONDISI");
									$this->db->where("a.rekomendasi_satker_id", $row->id);
									$this->db->where("a.deleted", 0);
									$this->db->order_by("a.eksternal_kksa_id");
									$kondisi = $this->db->get()->result();

									$this->db->select("a.*, b.deskripsi", false);
									$this->db->from("z_audit_eksternal_rekam_jejak a");
									$this->db->join("z_audit_eksternal_temuan_kksa b","a.eksternal_kksa_id = b.id","LEFT");
									$this->db->where("a.kategori", "KRITERIA");
									$this->db->where("a.rekomendasi_satker_id", $row->id);
									$this->db->where("a.deleted", 0);
									$this->db->order_by("a.eksternal_kksa_id");
									$kriteria = $this->db->get()->result();

									$this->db->select("a.*, b.deskripsi", false);
									$this->db->from("z_audit_eksternal_rekam_jejak a");
									$this->db->join("z_audit_eksternal_temuan_kksa b","a.eksternal_kksa_id = b.id","LEFT");
									$this->db->where("a.kategori", "SEBAB");
									$this->db->where("a.rekomendasi_satker_id", $row->id);
									$this->db->where("a.deleted", 0);
									$this->db->order_by("a.eksternal_kksa_id");
									$sebab = $this->db->get()->result();

									$this->db->select("a.*, b.deskripsi", false);
									$this->db->from("z_audit_eksternal_rekam_jejak a");
									$this->db->join("z_audit_eksternal_temuan_kksa b","a.eksternal_kksa_id = b.id","LEFT");
									$this->db->where("a.kategori", "AKIBAT");
									$this->db->where("a.rekomendasi_satker_id", $row->id);
									$this->db->where("a.deleted", 0);
									$this->db->order_by("a.eksternal_kksa_id");
									$akibat = $this->db->get()->result();
									?>
									<tr data-toggle="collapse" data-target="#tr-<?=$row->id?>" aria-expanded="false" aria-controls="tr-<?=$row->id?>" class="accordion-toggle">
										<td align="center"><?=$row->id?></td>
										<td><?=$row->eselon?></td>
										<td width="15%"><?=$row->satker?></td>
										<td width="1%"><?=$row->nomor?></td>
										<td width="1%" align="center" title="<?=$row->kelompok_nama?>"><?php if ($row->kode_kelompok != 0) { echo $row->kode_kelompok; } else { echo "-"; } ?></td>
										<td width="30%"><?=$row->rekomendasi_deskripsi?></td>
										<td width="30%"><?php if ($row->uraian_rencana_aksi != '') { echo $row->uraian_rencana_aksi; } else { echo '-'; } ?></td>
										<td align="right"><?=rupiah($row->nilai)?></td>
										<td align="center">
											<?php
											if ($tindaklanjut->jumlah_tindaklanjut > 0)
											{
												?>
												<b><?=rupiah($tindaklanjut->jumlah_tindaklanjut)?></b>
												<br><a class="btn bg-gradient-warning btn-xs action-detail-tindaklanjut-<?=$row->id?>" title="View Tindak Lanjut Rekomendasi Satker"><i class="fa fa-search"></i></a>
												<?php
											}
											else
											{
												?>
												Belum Tersedia
												<br><a class="btn bg-gradient-warning btn-xs action-detail-tindaklanjut-<?=$row->id?>" title="View Tindak Lanjut Rekomendasi Satker"><i class="fa fa-search"></i></a>
												<?php
											}
											?>
										</td>
										<td align="center" style="background: <?=$background?>;color: white;font-weight: 800;">
											<?=$status?>
										</td>
									</tr>
									<tr>
										<td class="hiddenRow" colspan="10">
											<div class="accordian-body collapse" id="tr-<?=$row->id?>" data-parent="#datatable">
												<table class="table table-bordered table-sm fs14 ffRoboto mb-0">
													<tr style="background:#f2f2f2;">
														<td colspan="4"><i class="fa fa-angle-double-right"></i> Pejabat Terkait</td>
													</tr>
													<?php
													if ($pejabat_terkait) {
														$no = 1;
														foreach ($pejabat_terkait as $row) {
															?>
															<tr>
																<td align="center" width="1%"><?=$no++?>.</td>
																<td width="15%">
																	<b><?=$row->kategori?></b>
																</td>
																<td>
																	<?=$row->nama?>
																	<?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
																</td>
																<td width="15%">
																	<?php
																	if ($row->file_pendukung != null) {
																		?>
																		<a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row->file_pendukung?>" target="_blank"><i class="fa fa-file-pdf-o mr-1"></i><?=$row->nomor_sk?></a>
																		<?php
																	} else {
																		echo '-';
																	}
																	?>
																</td>
															</tr>
															<?php
														}
													} else {
														?>
														<tr>
															<td colspan="4" align="center">
																<i class="fa fa-info-circle"></i> Pejabat terkait belum tersedia
															</td>
														</tr>
														<?php
													}
													?>
													<tr style="background:#f2f2f2;">
														<td colspan="4"><i class="fa fa-angle-double-right"></i> Penanggung Jawab</td>
													</tr>
													<?php
													if ($pj) {
														$no = 1;
														foreach ($pj as $row) {
															?>
															<tr>
																<td align="center" width="1%"><?=$no++?>.</td>
																<td colspan="3">
																	<?=$row->nama?>
																	<?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
																	<?php 
																	if ($row->tanggal_awal != '' && $row->tanggal_akhir != '') { 
																		echo ' ('.tanggal2($row->tanggal_awal).' s.d. '.tanggal2($row->tanggal_akhir).')'; 
																	} else if ($row->tanggal_awal != '' && $row->tanggal_akhir == '') {
																		echo ' ('.tanggal2($row->tanggal_awal).')'; 
																	} else if ($row->tanggal_awal == '' && $row->tanggal_akhir != '') {
																		echo ' ('.tanggal2($row->tanggal_akhir).')'; 
																	}
																	?>
																</td>
															</tr>
															<?php
														}
													} else {
														?>
														<tr>
															<td colspan="4" align="center">
																<i class="fa fa-info-circle"></i> Penanggung jawab belum tersedia
															</td>
														</tr>
														<?php
													}
													?>
													<tr style="background:#f2f2f2;">
														<td colspan="4"><i class="fa fa-angle-double-right"></i> Kondisi</td>
													</tr>
													<?php
													if ($kondisi) {
														$no = 1;
														$eksternal_kksa_id = '';
														foreach ($kondisi as $row) {
															if ($eksternal_kksa_id != $row->eksternal_kksa_id) {
																?>
																<tr>
																	<td align="center" width="1%"><?=$no++?>.</td>
																	<td colspan="3"><?=$row->deskripsi?></td>
																</tr>
																<?php
															}

															if ($row->nama != '') {
																?>
																<tr>
																	<td align="center" width="1%"></td>
																	<td width="15%" colspan="2">
																		<?=$row->nama?>
																		<?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
																		<?php 
																		if ($row->tanggal_awal != '' && $row->tanggal_akhir != '') { 
																			echo ' ('.tanggal2($row->tanggal_awal).' s.d. '.tanggal2($row->tanggal_akhir).')'; 
																		} else if ($row->tanggal_awal != '' && $row->tanggal_akhir == '') {
																			echo ' ('.tanggal2($row->tanggal_awal).')'; 
																		} else if ($row->tanggal_awal == '' && $row->tanggal_akhir != '') {
																			echo ' ('.tanggal2($row->tanggal_akhir).')'; 
																		}
																		?>
																	</td>
																	<td>
																		<u>Keterangan</u> : <i><?=$row->keterangan?></i>
																	</td>
																</tr>
																<?php
															}
															$eksternal_kksa_id = $row->eksternal_kksa_id;
														}
													} else {
														?>
														<tr>
															<td colspan="4" align="center">
																<i class="fa fa-info-circle"></i> Kondisi belum tersedia
															</td>
														</tr>
														<?php
													}
													?>
													<tr style="background:#f2f2f2;">
														<td colspan="4"><i class="fa fa-angle-double-right"></i> Kriteria</td>
													</tr>
													<?php
													if ($kriteria) {
														$no = 1;
														$eksternal_kksa_id = '';
														foreach ($kriteria as $row) {
															if ($eksternal_kksa_id != $row->eksternal_kksa_id) {
																?>
																<tr>
																	<td align="center" width="1%"><?=$no++?>.</td>
																	<td colspan="2"><?=$row->deskripsi?></td>
																</tr>
																<?php
															}

															if ($row->nama != '') {
																?>
																<tr>
																	<td align="center" width="1%"></td>
																	<td width="15%" colspan="2">
																		<?=$row->nama?>
																		<?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
																		<?php 
																		if ($row->tanggal_awal != '' && $row->tanggal_akhir != '') { 
																			echo ' ('.tanggal2($row->tanggal_awal).' s.d. '.tanggal2($row->tanggal_akhir).')'; 
																		} else if ($row->tanggal_awal != '' && $row->tanggal_akhir == '') {
																			echo ' ('.tanggal2($row->tanggal_awal).')'; 
																		} else if ($row->tanggal_awal == '' && $row->tanggal_akhir != '') {
																			echo ' ('.tanggal2($row->tanggal_akhir).')'; 
																		}
																		?>
																	</td>
																	<td>
																		<u>Keterangan</u> : <i><?=$row->keterangan?></i>
																	</td>
																</tr>
																<?php
															}
															$eksternal_kksa_id = $row->eksternal_kksa_id;
														}
													} else {
														?>
														<tr>
															<td colspan="4" align="center">
																<i class="fa fa-info-circle"></i> Kriteria belum tersedia
															</td>
														</tr>
														<?php
													}
													?>
													<tr style="background:#f2f2f2;">
														<td colspan="4"><i class="fa fa-angle-double-right"></i> Sebab</td>
													</tr>
													<?php
													if ($sebab) {
														$no = 1;
														$eksternal_kksa_id = '';
														foreach ($sebab as $row) {
															if ($eksternal_kksa_id != $row->eksternal_kksa_id) {
																?>
																<tr>
																	<td align="center" width="1%"><?=$no++?>.</td>
																	<td colspan="3"><?=$row->deskripsi?></td>
																</tr>
																<?php
															}

															if ($row->nama != '') {
																?>
																<tr>
																	<td align="center" width="1%"></td>
																	<td width="15%" colspan="2">
																		<?=$row->nama?>
																		<?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
																		<?php 
																		if ($row->tanggal_awal != '' && $row->tanggal_akhir != '') { 
																			echo ' ('.tanggal2($row->tanggal_awal).' s.d. '.tanggal2($row->tanggal_akhir).')'; 
																		} else if ($row->tanggal_awal != '' && $row->tanggal_akhir == '') {
																			echo ' ('.tanggal2($row->tanggal_awal).')'; 
																		} else if ($row->tanggal_awal == '' && $row->tanggal_akhir != '') {
																			echo ' ('.tanggal2($row->tanggal_akhir).')'; 
																		}
																		?>
																	</td>
																	<td>
																		<u>Keterangan</u> : <i><?=$row->keterangan?></i>
																	</td>
																</tr>
																<?php
															}
															$eksternal_kksa_id = $row->eksternal_kksa_id;
														}
													} else {
														?>
														<tr>
															<td colspan="4" align="center">
																<i class="fa fa-info-circle"></i> Sebab belum tersedia
															</td>
														</tr>
														<?php
													}
													?>
													<tr style="background:#f2f2f2;">
														<td colspan="4"><i class="fa fa-angle-double-right"></i> Akibat</td>
													</tr>
													<?php
													if ($akibat) {
														$no = 1;
														$eksternal_kksa_id = '';
														foreach ($akibat as $row) {
															if ($eksternal_kksa_id != $row->eksternal_kksa_id) {
																?>
																<tr>
																	<td align="center" width="1%"><?=$no++?>.</td>
																	<td colspan="3"><?=$row->deskripsi?></td>
																</tr>
																<?php
															}

															if ($row->nama != '') {
																?>
																<tr>
																	<td align="center" width="1%"></td>
																	<td width="15%" colspan="2">
																		<?=$row->nama?>
																		<?php if ($row->jabatan != '') { echo ' - '.$row->jabatan; } ?>
																		<?php 
																		if ($row->tanggal_awal != '' && $row->tanggal_akhir != '') { 
																			echo ' ('.tanggal2($row->tanggal_awal).' s.d. '.tanggal2($row->tanggal_akhir).')'; 
																		} else if ($row->tanggal_awal != '' && $row->tanggal_akhir == '') {
																			echo ' ('.tanggal2($row->tanggal_awal).')'; 
																		} else if ($row->tanggal_awal == '' && $row->tanggal_akhir != '') {
																			echo ' ('.tanggal2($row->tanggal_akhir).')'; 
																		}
																		?>
																	</td>
																	<td>
																		<u>Keterangan</u> : <i><?=$row->keterangan?></i>
																	</td>
																</tr>
																<?php
															}
															$eksternal_kksa_id = $row->eksternal_kksa_id;
														}
													} else {
														?>
														<tr>
															<td colspan="4" align="center">
																<i class="fa fa-info-circle"></i> Akibat belum tersedia
															</td>
														</tr>
														<?php
													}
													?>
												</table>
											</div>
										</td>
										<td class="dnone"></td>
										<td class="dnone"></td>
										<td class="dnone"></td>
										<td class="dnone"></td>
										<td class="dnone"></td>
										<td class="dnone"></td>
										<td class="dnone"></td>
										<td class="dnone"></td>
										<td class="dnone"></td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-detail-tindaklanjut-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.open('<?php echo site_url();?>tlhp/eksternal/tindaklanjut/<?=base64_encode($row->id)?>','_blank');
											});
										});
									</script>
									<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr class="tb-header-bg">
									<td colspan="7" align="center">Total Nilai Rekomendasi</td>
									<td align="right"><?=rupiah($t_nilai_rekomendasi_satker)?></td>
									<td colspan="2">&nbsp;</td>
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
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"ordering":   false,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
			// 'pdfHtml5',
				'print'
				],
		});

		$("#datatable tbody").delegate("tr", "click", function()
		{
			if ( $(this).hasClass('active') )
			{
				$(this).removeClass('active');
			}
			else
			{
				oTable.$('tr.active').removeClass('active');
				$(this).addClass('active');
			}
		});

		function fnGetSelected(oTableconfirmLocal)
		{
			return oTableconfirmLocal.$('tr.active');
		}

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/eksternal/rekomendasi_satker_add/<?=base64_encode($detail->eksternal_id)?>/<?=base64_encode($detail->eksternal_temuan_id)?>/<?=base64_encode($detail->id)?>/<?=base64_encode($eselon)?>");
		});

		$('.action-ubah').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected( oTable );
			if ( anSelected.length !== 0 ) {
				var data = oTable.fnGetData(anSelected[0]);
				document.location.href = "<?=site_url()?>tlhp/eksternal/rekomendasi_satker_add/<?=base64_encode($detail->eksternal_id)?>/<?=base64_encode($detail->eksternal_temuan_id)?>/<?=base64_encode($detail->id)?>/<?=base64_encode($eselon)?>/" + btoa(data[0]);
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		$('.action-detail').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected( oTable );
			if ( anSelected.length !== 0 ) {
				var data = oTable.fnGetData(anSelected[0]);
				$.ajax({
					url: '<?php echo site_url();?>tlhp/eksternal/rekomendasi_satker_detail/' + btoa(data[0]),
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
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		$('.action-hapus').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected( oTable );
			if ( anSelected.length !== 0 ) {
				var data = oTable.fnGetData(anSelected[0]);
				var setuju = confirm('Apakah anda yakin akan menghapus rekomendasi ini?');
				if(setuju==true)
				{
					document.location.href = "<?=site_url()?>tlhp/eksternal/rekomendasi_satker_delete/<?=base64_encode($detail->eksternal_id)?>/<?=base64_encode($detail->eksternal_temuan_id)?>/<?=base64_encode($detail->id)?>/<?=base64_encode($eselon)?>/" + btoa(data[0]);
				}
			} else {
				alert("Pilih Baris Terlebih Dahulu");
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

		$('.action-rekam-jejak').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected( oTable );
			if ( anSelected.length !== 0 ) {
				var exID = oTable.fnGetData(anSelected[0]);
				window.location.href = "<?php echo site_url();?>tlhp/eksternal/rekomendasi_satker_rekam_jejak/<?=base64_encode($eksternal_id)?>/<?=base64_encode($temuan_id)?>/<?=base64_encode($rekomendasi_id)?>/"+btoa(exID[0]);
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/eksternal/rekomendasi/<?=base64_encode($detail->eksternal_id)?>/<?=base64_encode($detail->eksternal_temuan_id)?>");
		});
	});
</script>
