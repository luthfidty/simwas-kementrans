<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}

	.dt-buttons.btn-group {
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

	.dataTables_length {
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}

	.dropdown-menu>.active>a,
	.dropdown-menu>.active>a:focus,
	.dropdown-menu>.active>a:hover {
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
	.middle-align {
		vertical-align: middle !important;
	}
	.action-detail {
		color: green !important;
		font-weight: 800;
		cursor: pointer;
	}
	.fixedElement {
		position:sticky;
		top:80px;
	}
</style>
<?php
$list_kategori = array(
	'ALL' => 'Pilih Semua',
	'ITJEN' => 'ITJEN',
	'BPK' => 'BPK',
);

$list_tahun = array(
	date('Y', strtotime('-20 years')) => date('Y', strtotime('-20 years')),
	date('Y', strtotime('-19 years')) => date('Y', strtotime('-19 years')),
	date('Y', strtotime('-18 years')) => date('Y', strtotime('-18 years')),
	date('Y', strtotime('-17 years')) => date('Y', strtotime('-17 years')),
	date('Y', strtotime('-16 years')) => date('Y', strtotime('-16 years')),
	date('Y', strtotime('-15 years')) => date('Y', strtotime('-15 years')),
	date('Y', strtotime('-14 years')) => date('Y', strtotime('-14 years')),
	date('Y', strtotime('-13 years')) => date('Y', strtotime('-13 years')),
	date('Y', strtotime('-12 years')) => date('Y', strtotime('-12 years')),
	date('Y', strtotime('-11 years')) => date('Y', strtotime('-11 years')),
	date('Y', strtotime('-10 years')) => date('Y', strtotime('-10 years')),
	date('Y', strtotime('-9 years')) => date('Y', strtotime('-9 years')),
	date('Y', strtotime('-8 years')) => date('Y', strtotime('-8 years')),
	date('Y', strtotime('-7 years')) => date('Y', strtotime('-7 years')),
	date('Y', strtotime('-6 years')) => date('Y', strtotime('-6 years')),
	date('Y', strtotime('-5 years')) => date('Y', strtotime('-5 years')),
	date('Y', strtotime('-4 years')) => date('Y', strtotime('-4 years')),
	date('Y', strtotime('-3 years')) => date('Y', strtotime('-3 years')),
	date('Y', strtotime('-2 years')) => date('Y', strtotime('-2 years')),
	date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
);
?>

<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-2">
				<div class="fixedElement">
					<div class="card">
						<div class="card-header">
							<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
						</div>
						<div class="card-body">
							<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter"'); ?>
							<div class="row">
								<div class="col-sm-12">
									<div class="form-group">
										<label>Tahun</label>
										<?= form_dropdown('tahun[]', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
									</div>
								</div>
								<div class="col-sm-12">
									<div class="form-group">
										<label>LHP</label>
										<?= form_dropdown('eksternal_id[]', $list_lhp, set_value('eksternal_id', isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id), '', "id='eksternal_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
									</div>
								</div>
								<div class="col-sm-12">
									<div class="form-group">
										<label>Inspektorat</label>
										<?= form_dropdown('inspektorat_id[]', $list_inspektorat, set_value('inspektorat_id', isset($default['inspektorat_id']) ? $default['inspektorat_id'] : $inspektorat_id), '', "id='inspektorat_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
									</div>
								</div>
								<div class="col-sm-12">
									<div class="form-group">
										<label>Unit Kerja</label>
										<?= form_dropdown('eselon_id[]', $list_eselon, set_value('eselon_id', isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id), '', "id='eselon_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
									</div>
								</div>
								<div class="col-sm-12">
									<div class="form-group">
										<label>Satuan Kerja</label>
										<?= form_dropdown('satker_id[]', $list_satker, set_value('satker_id', isset($default['satker_id']) ? $default['satker_id'] : $satker_id), '', "id='satker_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
									</div>
								</div>
								<div class="col-sm-12">
									<div class="form-group">
										<label>Status</label>
										<?= form_dropdown('kategori', $list_kategori, set_value('kategori', isset($default['kategori']) ? $default['kategori'] : $kategori), '', "id='kategori' class='form-control form-control-sm select2' style='width: 100%;'") ?>
									</div>
								</div>
								<div class="col-sm-12">
									<button class="btn btn-sm bg-dark-blue btn-default btn-block" type="submit" value="cari" name="cari">Cari <i class="fa fa-search"></i></button>
								</div>
								<?php
								if ($this->auth->role_id() == 1) {
									?>
									<div class="col-sm-12 mt-3">
										<button class="btn btn-sm bg-dark-blue btn-default btn-block action-excel" type="button">Export Excel <i class="fa fa-print"></i></button>
									</div>
									<?php
								}
								?>
							</div>
							<?php echo form_close() ?>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-10">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-list-alt"></i> <?= $toolbar_title ?></h3>
					</div>
					<div class="card-body" style="overflow: auto;">
						<center>
							<h5 class="fw800" style="background: #0058b4;color: white;padding: 8px;font-family: sans-serif;">RINGKASAN DATA TINDAK LANJUT REKOMENDASI HASIL PEMERIKSAAN ITJEN & BPK (PER LHP UNIT KERJA)</h5>
						</center>
						<table id="datatable" class="table table-bordered table-striped table-sm" style="font-size: 14px;">
							<thead class="fw800">
								<tr>
									<td rowspan="3" align="center" class="middle-align">No</td>
									<td rowspan="3" align="center" class="middle-align">Tahun</td>
									<td rowspan="3" align="center" class="middle-align">Judul LHP</td>
									<td rowspan="3" align="center" class="middle-align">Eselon I</td>
									<td rowspan="3" align="center" class="middle-align">Status</td>
									<!-- <td colspan="2" rowspan="2" align="center" class="middle-align">Temuan</td> -->
									<td colspan="2" align="center" rowspan="2" class="middle-align">Rekomendasi</td>
									<td colspan="8" align="center" class="middle-align">Tindak Lanjut Hasil Pengawasan</td>
								</tr>
								<tr>
									<td colspan="2" align="center" class="middle-align">Sesuai</td>
									<td colspan="2" align="center" class="middle-align">Belum Sesuai</td>
									<td colspan="2" align="center" class="middle-align">Belum TL</td>
									<td colspan="2" align="center" class="middle-align">Tidak Dapat TL</td>
								</tr>
								<tr>
								<!-- <td align="center">Jumlah</td>
									<td align="center">Nilai</td> -->
									<td align="center">Jml</td>
									<td align="center">Nilai (Rp)</td>
									<td align="center">Jml</td>
									<td align="center">Nilai (Rp)</td>
									<td align="center">Jml</td>
									<td align="center">Nilai (Rp)</td>
									<td align="center">Jml</td>
									<td align="center">Nilai (Rp)</td>
									<td align="center">Jml</td>
									<td align="center">Nilai (Rp)</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$t_temuan_jumlah = 0;
								$t_temuan_nilai  = 0;
								$t_rekomendasi_jumlah = 0;
								$t_rekomendasi_nilai  = 0;
								$t_rekomendasi_sesuai_jumlah = 0;
								$t_rekomendasi_sesuai_nilai = 0;
								$t_rekomendasi_belum_sesuai_jumlah = 0;
								$t_rekomendasi_belum_sesuai_nilai = 0;
								$t_rekomendasi_belum_tl_jumlah = 0;
								$t_rekomendasi_belum_tl_nilai = 0;
								$t_rekomendasi_tidak_tl_jumlah = 0;
								$t_rekomendasi_tidak_tl_nilai = 0;

								$t_temuan_bpk_jumlah = 0;
								$t_temuan_bpk_nilai  = 0;
								$t_rekomendasi_bpk_jumlah = 0;
								$t_rekomendasi_bpk_nilai  = 0;
								$t_rekomendasi_bpk_sesuai_jumlah = 0;
								$t_rekomendasi_bpk_sesuai_nilai = 0;
								$t_rekomendasi_bpk_belum_sesuai_jumlah = 0;
								$t_rekomendasi_bpk_belum_sesuai_nilai = 0;
								$t_rekomendasi_bpk_belum_tl_jumlah = 0;
								$t_rekomendasi_bpk_belum_tl_nilai = 0;
								$t_rekomendasi_bpk_tidak_tl_jumlah = 0;
								$t_rekomendasi_bpk_tidak_tl_nilai = 0;
								foreach ($result as $row) {
									//ITJEN
									$this->db->select("COUNT(distinct a.id) as jumlah_temuan, SUM(distinct a.nilai) as nilai_temuan", false);
									$this->db->from("z_audit_eksternal_temuan a");
									$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.eksternal_temuan_id AND b.deleted = 0");
									$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
									$this->db->join("z_audit_eksternal_rekomendasi d", "b.rekomendasi_id = d.id AND d.deleted = 0");
									$this->db->where("a.eksternal_id", $row->id);
									$this->db->where("b.esselon_id", $row->eselon_id);
									$this->db->where("a.deleted", 0);
									$temuan = $this->db->get()->row();

									if ($row->eselon_kode != '') {
										$rekomendasi = $this->audit_eksternal_model->get_rekomendasi_apip_all('ALL', $row->id, 'ALL', $row->eselon_id, 'ALL');
										$rekomendasi_sesuai = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', $row->eselon_id, 'ALL', 'ITJEN', '4');
										$rekomendasi_belum_sesuai = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', $row->eselon_id, 'ALL', 'ITJEN', '2');
										$rekomendasi_belum_tl = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', $row->eselon_id, 'ALL', 'ITJEN', '0');
										$rekomendasi_tidak_tl = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', $row->eselon_id, 'ALL', 'ITJEN', '3');
									} else {
										$rekomendasi = $this->audit_eksternal_model->get_rekomendasi_apip_all('ALL', $row->id, 'ALL', '0', 'ALL');
										$rekomendasi_sesuai = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', '0', 'ALL', 'ITJEN', '4');
										$rekomendasi_belum_sesuai = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', '0', 'ALL', 'ITJEN', '2');
										$rekomendasi_belum_tl = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', '0', 'ALL', 'ITJEN', '0');
										$rekomendasi_tidak_tl = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', '0', 'ALL', 'ITJEN', '3');
									}

									$t_temuan_jumlah += $temuan->jumlah_temuan * 1;
									$t_temuan_nilai  += $temuan->nilai_temuan * 1;
									$t_rekomendasi_jumlah += $rekomendasi->jumlah_rekomendasi * 1;
									$t_rekomendasi_nilai  += $rekomendasi->nilai_rekomendasi * 1;
									$t_rekomendasi_sesuai_jumlah += $rekomendasi_sesuai->jumlah_rekomendasi * 1;
									$t_rekomendasi_sesuai_nilai += $rekomendasi->sesuai_itjen * 1;
									$t_rekomendasi_belum_sesuai_jumlah += $rekomendasi_belum_sesuai->jumlah_rekomendasi * 1;
									$t_rekomendasi_belum_sesuai_nilai += $rekomendasi->belum_sesuai_itjen * 1;
									$t_rekomendasi_belum_tl_jumlah += $rekomendasi_belum_tl->jumlah_rekomendasi * 1;
									$t_rekomendasi_belum_tl_nilai += $rekomendasi->belum_tl_itjen * 1;
									$t_rekomendasi_tidak_tl_jumlah += $rekomendasi_tidak_tl->jumlah_rekomendasi * 1;
									$t_rekomendasi_tidak_tl_nilai += $rekomendasi->tidak_dapat_tl_itjen * 1;

									//BPK
									$this->db->select("COUNT(distinct a.id) as jumlah_temuan, SUM(distinct a.nilai) as nilai_temuan", false);
									$this->db->from("z_audit_eksternal_temuan a");
									$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.eksternal_temuan_id AND b.deleted = 0");
									$this->db->join("z_audit_eksternal c", "a.eksternal_id = c.id AND c.deleted = 0");
									$this->db->join("z_audit_eksternal_rekomendasi d", "b.rekomendasi_id = d.id AND d.deleted = 0");
									$this->db->where("a.eksternal_id", $row->id);
									$this->db->where("b.esselon_id", $row->eselon_id);
									$this->db->where("a.deleted", 0);
									$temuan_bpk = $this->db->get()->row();

									if ($row->eselon_kode != '') {
										$rekomendasi_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_all('ALL', $row->id, 'ALL', $row->eselon_id, 'ALL');
										$rekomendasi_sesuai_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', $row->eselon_id, 'ALL', 'BPK', '4');
										$rekomendasi_belum_sesuai_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', $row->eselon_id, 'ALL', 'BPK', '2');
										$rekomendasi_belum_tl_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', $row->eselon_id, 'ALL', 'BPK', '0');
										$rekomendasi_tidak_tl_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', $row->eselon_id, 'ALL', 'BPK', '3');
									} else {
										$rekomendasi_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_all('ALL', $row->id, 'ALL', '0', 'ALL');
										$rekomendasi_sesuai_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', '0', 'ALL', 'BPK', '4');
										$rekomendasi_belum_sesuai_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', '0', 'ALL', 'BPK', '2');
										$rekomendasi_belum_tl_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', '0', 'ALL', 'BPK', '0');
										$rekomendasi_tidak_tl_bpk = $this->audit_eksternal_model->get_rekomendasi_apip_status('ALL', $row->id, 'ALL', '0', 'ALL', 'BPK', '3');
									}

									$t_temuan_bpk_jumlah += $temuan_bpk->jumlah_temuan * 1;
									$t_temuan_bpk_nilai  += $temuan_bpk->nilai_temuan * 1;
									$t_rekomendasi_bpk_jumlah += $rekomendasi_bpk->jumlah_rekomendasi * 1;
									$t_rekomendasi_bpk_nilai  += $rekomendasi_bpk->nilai_rekomendasi * 1;
									$t_rekomendasi_bpk_sesuai_jumlah += $rekomendasi_sesuai_bpk->jumlah_rekomendasi * 1;
									$t_rekomendasi_bpk_sesuai_nilai += $rekomendasi_bpk->sesuai_bpk * 1;
									$t_rekomendasi_bpk_belum_sesuai_jumlah += $rekomendasi_belum_sesuai_bpk->jumlah_rekomendasi * 1;
									$t_rekomendasi_bpk_belum_sesuai_nilai += $rekomendasi_bpk->belum_sesuai_bpk * 1;
									$t_rekomendasi_bpk_belum_tl_jumlah += $rekomendasi_belum_tl_bpk->jumlah_rekomendasi * 1;
									$t_rekomendasi_bpk_belum_tl_nilai += $rekomendasi_bpk->belum_tl_bpk * 1;
									$t_rekomendasi_bpk_tidak_tl_jumlah += $rekomendasi_tidak_tl_bpk->jumlah_rekomendasi * 1;
									$t_rekomendasi_bpk_tidak_tl_nilai += $rekomendasi_bpk->tidak_dapat_tl_bpk * 1;

									if ($kategori == 'ITJEN') {
										$show_itjen = true;
										$show_bpk   = false;
									} else if ($kategori == 'BPK') {
										$show_itjen = false;
										$show_bpk   = true;
									} else {
										$show_itjen = true;
										$show_bpk   = true;
									}

									$jumlah_aktual = ($rekomendasi->sesuai_itjen + $rekomendasi->belum_sesuai_itjen + $rekomendasi->belum_tl_itjen + $rekomendasi->tidak_dapat_tl_itjen) * 1;
									if ($jumlah_aktual != $rekomendasi->nilai_rekomendasi) 
									{
										$bg_color = '#ffbdbd';
									}
									else
									{
										$bg_color = '';
									}

									$jumlah_aktual_bpk = ($rekomendasi_bpk->sesuai_bpk + $rekomendasi_bpk->belum_sesuai_bpk + $rekomendasi_bpk->belum_tl_bpk + $rekomendasi_bpk->tidak_dapat_tl_bpk) * 1;
									if ($jumlah_aktual_bpk != $rekomendasi_bpk->nilai_rekomendasi) 
									{
										$bg_color_bpk = '#ffbdbd';
									}
									else
									{
										$bg_color_bpk = '';
									}

									if ($show_itjen == true) {
										?>
										<tr style="background:<?=$bg_color?>;">
											<td align="center" width="1%"><?= $no ?></td>
											<td align="center"><?= $row->tahun_audit ?></td>
											<td><?= $row->judul ?></td>
											<td><?php if (trim($row->eselon_kode) != '') {
												echo $row->eselon_kode;
											} else {
												echo "BLANK";
											} ?></td>
											<td><b>ITJEN</b></td>
											<!-- <td align="center"><?= rupiah2($temuan->jumlah_temuan) ?></td> -->
											<!-- <td align="right"><?= rupiah2($temuan->nilai_temuan) ?></td> -->
											<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->tahun_audit?>-<?=$row->id?>-<?=$row->eselon_id?>-ITJEN-ALL"><?=rupiah2($rekomendasi->jumlah_rekomendasi)?></a></td>
											<td align="right"><?= rupiah2($rekomendasi->nilai_rekomendasi) ?></td>
											<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->tahun_audit?>-<?=$row->id?>-<?=$row->eselon_id?>-ITJEN-4"><?=rupiah2($rekomendasi_sesuai->jumlah_rekomendasi)?></a></td>
											<td align="right"><?= rupiah2($rekomendasi->sesuai_itjen) ?></td>
											<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->tahun_audit?>-<?=$row->id?>-<?=$row->eselon_id?>-ITJEN-2"><?=rupiah2($rekomendasi_belum_sesuai->jumlah_rekomendasi)?></a></td>
											<td align="right"><?= rupiah2($rekomendasi->belum_sesuai_itjen) ?></td>
											<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->tahun_audit?>-<?=$row->id?>-<?=$row->eselon_id?>-ITJEN-0"><?=rupiah2($rekomendasi_belum_tl->jumlah_rekomendasi)?></a></td>
											<td align="right"><?= rupiah2($rekomendasi->belum_tl_itjen) ?></td>
											<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->tahun_audit?>-<?=$row->id?>-<?=$row->eselon_id?>-ITJEN-3"><?=rupiah2($rekomendasi_tidak_tl->jumlah_rekomendasi)?></a></td>
											<td align="right"><?= rupiah2($rekomendasi->tidak_dapat_tl_itjen) ?></td>
										</tr>
										<?php
									}

									if ($show_bpk == true) {
										?>
										<tr style="background:<?=$bg_color_bpk?>;">
											<td align="center" width="1%"><span <?php if ($show_itjen == true) { echo 'style="display: none;"'; } ?>><?= $no ?></span></td>
											<td align="center"><span <?php if ($show_itjen == true) { echo 'style="display: none;"'; } ?>><?= $row->tahun_audit ?></span></td>
											<td><span <?php if ($show_itjen == true) { echo 'style="display: none;"'; } ?>><?= $row->judul ?></span></td>
											<td><span <?php if ($show_itjen == true) { echo 'style="display: none;"'; } ?>><?= $row->eselon_kode ?></span></td>
											<td><b>BPK</b></td>
											<!-- <td align="center"><?= rupiah2($temuan_bpk->jumlah_temuan) ?></td> -->
											<!-- <td align="right"><?= rupiah2($temuan_bpk->nilai_temuan) ?></td> -->
											<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->tahun_audit?>-<?=$row->id?>-<?=$row->eselon_id?>-BPK-ALL"><?=rupiah2($rekomendasi_bpk->jumlah_rekomendasi)?></a></td>
											<td align="right"><?= rupiah2($rekomendasi_bpk->nilai_rekomendasi) ?></td>
											<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->tahun_audit?>-<?=$row->id?>-<?=$row->eselon_id?>-BPK-4"><?=rupiah2($rekomendasi_sesuai_bpk->jumlah_rekomendasi)?></a></td>
											<td align="right"><?= rupiah2($rekomendasi_bpk->sesuai_bpk) ?></td>
											<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->tahun_audit?>-<?=$row->id?>-<?=$row->eselon_id?>-BPK-2"><?=rupiah2($rekomendasi_belum_sesuai_bpk->jumlah_rekomendasi)?></a></td>
											<td align="right"><?= rupiah2($rekomendasi_bpk->belum_sesuai_bpk) ?></td>
											<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->tahun_audit?>-<?=$row->id?>-<?=$row->eselon_id?>-BPK-0"><?=rupiah2($rekomendasi_belum_tl_bpk->jumlah_rekomendasi)?></a></td>
											<td align="right"><?= rupiah2($rekomendasi_bpk->belum_tl_bpk) ?></td>
											<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->tahun_audit?>-<?=$row->id?>-<?=$row->eselon_id?>-BPK-3"><?=rupiah2($rekomendasi_tidak_tl_bpk->jumlah_rekomendasi)?></a></td>
											<td align="right"><?= rupiah2($rekomendasi_bpk->tidak_dapat_tl_bpk) ?></td>
										</tr>
										<?php
									}
									$no++;
								}
								?>
							</tbody>
							<tfoot style="background: aliceblue;color: #0d8131;">
								<?php
								if ($show_itjen == true) {
									?>
									<tr class="fw800">
										<td colspan="4" align="center" rowspan="2" style="vertical-align: middle;">Total</td>
										<td>ITJEN</td>
										<!-- <td align="center"><?= rupiah2($t_temuan_jumlah) ?></td> -->
										<!-- <td align="right"><?= rupiah2($t_temuan_nilai) ?></td> -->
										<td align="center"><?= rupiah2($t_rekomendasi_jumlah) ?></td>
										<td align="right"><?= rupiah2($t_rekomendasi_nilai) ?></td>
										<td align="center"><?= rupiah2($t_rekomendasi_sesuai_jumlah) ?></td>
										<td align="right"><?= rupiah2($t_rekomendasi_sesuai_nilai) ?></td>
										<td align="center"><?= rupiah2($t_rekomendasi_belum_sesuai_jumlah) ?></td>
										<td align="right"><?= rupiah2($t_rekomendasi_belum_sesuai_nilai) ?></td>
										<td align="center"><?= rupiah2($t_rekomendasi_belum_tl_jumlah) ?></td>
										<td align="right"><?= rupiah2($t_rekomendasi_belum_tl_nilai) ?></td>
										<td align="center"><?= rupiah2($t_rekomendasi_tidak_tl_jumlah) ?></td>
										<td align="right"><?= rupiah2($t_rekomendasi_tidak_tl_nilai) ?></td>
									</tr>
									<?php
								}

								if ($show_bpk == true) {
									?>
									<tr class="fw800">
										<?php
										if ($show_itjen == false) {
											?>
											<td colspan="4" align="center" rowspan="2" style="vertical-align: middle;">Total</td>
											<?php
										}
										?>
										<td>BPK</td>
										<!-- <td align="center"><?= rupiah2($t_temuan_bpk_jumlah) ?></td> -->
										<!-- <td align="right"><?= rupiah2($t_temuan_bpk_nilai) ?></td> -->
										<td align="center"><?= rupiah2($t_rekomendasi_bpk_jumlah) ?></td>
										<td align="right"><?= rupiah2($t_rekomendasi_bpk_nilai) ?></td>
										<td align="center"><?= rupiah2($t_rekomendasi_bpk_sesuai_jumlah) ?></td>
										<td align="right"><?= rupiah2($t_rekomendasi_bpk_sesuai_nilai) ?></td>
										<td align="center"><?= rupiah2($t_rekomendasi_bpk_belum_sesuai_jumlah) ?></td>
										<td align="right"><?= rupiah2($t_rekomendasi_bpk_belum_sesuai_nilai) ?></td>
										<td align="center"><?= rupiah2($t_rekomendasi_bpk_belum_tl_jumlah) ?></td>
										<td align="right"><?= rupiah2($t_rekomendasi_bpk_belum_tl_nilai) ?></td>
										<td align="center"><?= rupiah2($t_rekomendasi_bpk_tidak_tl_jumlah) ?></td>
										<td align="right"><?= rupiah2($t_rekomendasi_bpk_tidak_tl_nilai) ?></td>
									</tr>
									<?php
								}
								?>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	function openDetailRekomendasi(tahun_audit, eksternal_id, eselon_id, tingkat, kategori, status) 
	{
		if (kategori == 'BPK') 
		{
			status_bpk   = status;
			status_itjen = 'ALL';
		}
		else
		{
			status_bpk = 'ALL';
			status_itjen = status;
		}

		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/report_eksternal/eksternal_rekap_detail_rekomendasi/'+btoa(tahun_audit)+'/'+btoa(tingkat)+'/'+btoa(eksternal_id)+'/'+btoa('ALL')+'/'+btoa(eselon_id)+'/'+btoa('ALL')+'/'+btoa(status_itjen)+'/'+btoa(status_bpk),
			dataType: 'html',
			beforeSend: function() {
				$.blockUI({
					css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff'
					}
				});
			},
			success: function(data) {
				setTimeout(function() {
					$.unblockUI();
					$('.sidebar_tlhp').html(data);
					$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
				}, 500);
			}
		});
	}

	function exportExcel() {
		var form      = $('#form-filter')[0];
		var data      = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'json',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('tlhp/report_eksternal/eksternal_rekap_excel') ?>",
			data: data,
			processData: false,
			contentType: false,
			cache: false,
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
			success: function(dt) {
				setTimeout(function(){
					$.unblockUI();
					var $a = $("<a>");
					$a.attr("href",dt.file);
					$("body").append($a);
					$a.attr("download","Rekap Data Tindak Lanjut Rekomendasi Per LHP Unit Kerja.xls");
					$a[0].click();
					$a.remove();
				}, 500);
			}
		});
	}

	$(document).ready(function() {
		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"paging": false,
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				// 'csvHtml5',
				'excelHtml5',
				// 'pdfHtml5',
				'print'
				],
		});

		$('.open-detail-rekomendasi-sidebar').bind('click', function(e) {
			e.preventDefault();
			var tahun_audit  = $(this).attr("id").split("-")[1];
			var eksternal_id = $(this).attr("id").split("-")[2];
			var eselon_id    = $(this).attr("id").split("-")[3];
			var kategori     = $(this).attr("id").split("-")[4];
			var status       = $(this).attr("id").split("-")[5];
			openDetailRekomendasi(tahun_audit, eksternal_id, eselon_id, '0', kategori, status) 
		});

		$('body').on('click', '.action-excel', function(e) {
			exportExcel();
			e.preventDefault();
		});
	});
</script>