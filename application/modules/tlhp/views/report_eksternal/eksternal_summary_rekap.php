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
		background-color: #ffc107;
	}
	.middle-align {
		vertical-align: middle !important;
	}
	.action-detail {
		color: green !important;
		font-weight: 800;
		cursor: pointer;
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

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?= $toolbar_title ?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tahun</label>
									<?= form_dropdown('tahun[]', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>LHP</label>
									<?= form_dropdown('eksternal_id[]', $list_lhp, set_value('eksternal_id', isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id), '', "id='eksternal_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Eselon I</label>
									<?= form_dropdown('eselon_id[]', $list_eselon, set_value('eselon_id', isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id), '', "id='eselon_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Status</label>
									<?= form_dropdown('kategori', $list_kategori, set_value('kategori', isset($default['kategori']) ? $default['kategori'] : $kategori), '', "id='kategori' class='form-control select2' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-12">
								<button class="btn btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close() ?>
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
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?= $toolbar_title ?></h3>
					</div>
					<div class="card-body" style="overflow: auto;">
						<center>
							<h5 class="fw800" style="background: #0058b4;color: white;padding: 8px;">RINGKASAN DATA TINDAK LANJUT REKOMENDASI HASIL PEMERIKSAAN ITJEN & BPK (PER UNIT KERJA)</h5>
						</center>
						<table id="datatable" class="table table-bordered table-striped table-sm" style="font-size: 14px;">
							<thead class="fw800">
								<tr>
									<td rowspan="3" align="center" class="middle-align">No</td>
									<td rowspan="3" align="center" class="middle-align">Eselon I</td>
									<td rowspan="3" align="center" class="middle-align">Status</td>
									<!-- <td colspan="2" rowspan="2" align="center" class="middle-align">Temuan</td> -->
									<td colspan="2" rowspan="2" align="center" class="middle-align">Rekomendasi</td>
									<td colspan="8" align="center" class="middle-align">Tindak Lanjut Hasil Pengawasan</td>
								</tr>
								<tr>
									<td colspan="2" align="center" class="middle-align" align="center">Sesuai</td>
									<td colspan="2" align="center" class="middle-align" align="center">Belum Sesuai</td>
									<td colspan="2" align="center" class="middle-align" align="center">Belum TL</td>
									<td colspan="2" align="center" class="middle-align" align="center">Tidak Dapat TL</td>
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
										$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.eksternal_temuan_id AND b.deleted = 0", "LEFT");
										$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
										if (count($tahun) > 0) {
											$this->db->where($where_tahun);
										}
										if (count($eksternal_id) > 0) {
											$this->db->where($where_eksternal_id);
										}
										$this->db->where("b.esselon_id", $row->eselon_id);
										$this->db->where("a.deleted", 0);
										$temuan = $this->db->get()->row();

										if ($row->eselon_kode != '') {
											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai_itjen) as sesuai_itjen, SUM(a.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(a.belum_tl_itjen) as belum_tl_itjen, SUM(a.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(a.sesuai_bpk) as sesuai_bpk, SUM(a.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(a.belum_tl_bpk) as belum_tl_bpk, SUM(a.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", $row->eselon_id);
											$this->db->where("a.deleted", 0);
											$rekomendasi = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", $row->eselon_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status", 4);
											$rekomendasi_sesuai = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", $row->eselon_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status", 2);
											$rekomendasi_belum_sesuai = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", $row->eselon_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status IN ('0','1')");
											$rekomendasi_belum_tl = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", $row->eselon_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status", 3);
											$rekomendasi_tidak_tl = $this->db->get()->row();
										} else {
											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai_itjen) as sesuai_itjen, SUM(a.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(a.belum_tl_itjen) as belum_tl_itjen, SUM(a.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(a.sesuai_bpk) as sesuai_bpk, SUM(a.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(a.belum_tl_bpk) as belum_tl_bpk, SUM(a.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", 0);
											$this->db->where("a.deleted", 0);
											$rekomendasi = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", 0);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status", 4);
											$rekomendasi_sesuai = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", 0);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status", 2);
											$rekomendasi_belum_sesuai = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", 0);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status IN ('0','1')");
											$rekomendasi_belum_tl = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", 0);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status", 3);
											$rekomendasi_tidak_tl = $this->db->get()->row();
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
										$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.eksternal_temuan_id AND b.deleted = 0", "LEFT");
										$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
										if (count($tahun) > 0) {
											$this->db->where($where_tahun);
										}
										if (count($eksternal_id) > 0) {
											$this->db->where($where_eksternal_id);
										}
										$this->db->where("b.esselon_id", $row->eselon_id);
										$this->db->where("a.deleted", 0);
										$temuan_bpk = $this->db->get()->row();

										if ($row->eselon_kode != '') {
											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai_itjen) as sesuai_itjen, SUM(a.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(a.belum_tl_itjen) as belum_tl_itjen, SUM(a.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(a.sesuai_bpk) as sesuai_bpk, SUM(a.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(a.belum_tl_bpk) as belum_tl_bpk, SUM(a.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", $row->eselon_id);
											$this->db->where("a.deleted", 0);
											$rekomendasi_bpk = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", $row->eselon_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status_bpk", 4);
											$rekomendasi_sesuai_bpk = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", $row->eselon_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status_bpk", 2);
											$rekomendasi_belum_sesuai_bpk = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", $row->eselon_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status_bpk IN ('0','1')");
											$rekomendasi_belum_tl_bpk = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", $row->eselon_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status_bpk", 3);
											$rekomendasi_tidak_tl_bpk = $this->db->get()->row();
										} else {
											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai_itjen) as sesuai_itjen, SUM(a.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(a.belum_tl_itjen) as belum_tl_itjen, SUM(a.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(a.sesuai_bpk) as sesuai_bpk, SUM(a.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(a.belum_tl_bpk) as belum_tl_bpk, SUM(a.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", 0);
											$this->db->where("a.deleted", 0);
											$rekomendasi_bpk = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", 0);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status_bpk", 4);
											$rekomendasi_sesuai_bpk = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", 0);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status_bpk", 2);
											$rekomendasi_belum_sesuai_bpk = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", 0);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status_bpk IN ('0','1')");
											$rekomendasi_belum_tl_bpk = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
											if (count($tahun) > 0) {
												$this->db->where($where_tahun);
											}
											if (count($eksternal_id) > 0) {
												$this->db->where($where_eksternal_id);
											}
											$this->db->where("a.esselon_id", 0);
											$this->db->where("a.deleted", 0);
											$this->db->where("a.status_bpk", 3);
											$rekomendasi_tidak_tl_bpk = $this->db->get()->row();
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
										?>
										<?php
										if ($kategori == 'ITJEN') {
											$jumlah_aktual = ($rekomendasi->sesuai_itjen + $rekomendasi->belum_sesuai_itjen + $rekomendasi->belum_tl_itjen + $rekomendasi->tidak_dapat_tl_itjen) * 1;
											if ($jumlah_aktual != $rekomendasi->nilai_rekomendasi) 
											{
												$bg_color = '#ffbdbd';
											}
											else
											{
												$bg_color = '';
											}
											?>
											<tr style="background:<?=$bg_color?>;">
												<td align="center" width="1%"><?= $no ?></td>
												<td><?php if (trim($row->eselon_kode) != '') {
													echo $row->eselon_kode;
												} else {
													echo "BLANK";
												} ?></td>
												<td><b>ITJEN</b></td>
												<!-- <td align="center"><?= rupiah($temuan->jumlah_temuan) ?></td> -->
												<!-- <td align="right"><?= rupiah($temuan->nilai_temuan) ?></td> -->
												<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi->nilai_rekomendasi) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-itjen-4-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_sesuai->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi->sesuai_itjen) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-itjen-2-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_belum_sesuai->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi->belum_sesuai_itjen) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-itjen-0-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_belum_tl->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi->belum_tl_itjen) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-itjen-3-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_tidak_tl->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi->tidak_dapat_tl_itjen) ?></td>
											</tr>
											<?php
										} else if ($kategori == 'BPK') {
											$jumlah_aktual = ($rekomendasi_bpk->sesuai_bpk + $rekomendasi_bpk->belum_sesuai_bpk + $rekomendasi_bpk->belum_tl_bpk + $rekomendasi_bpk->tidak_dapat_tl_bpk) * 1;
											if ($jumlah_aktual != $rekomendasi_bpk->nilai_rekomendasi) 
											{
												$bg_color = '#ffbdbd';
											}
											else
											{
												$bg_color = '';
											}
											?>
											<tr style="background:<?=$bg_color?>;">
												<td align="center" width="1%"><?= $no ?></td>
												<td><?php if (trim($row->eselon_kode) != '') {
													echo $row->eselon_kode;
												} else {
													echo "BLANK";
												} ?></td>
												<td><b>BPK</b></td>
												<!-- <td align="center"><?= rupiah($temuan_bpk->jumlah_temuan) ?></td> -->
												<!-- <td align="right"><?= rupiah($temuan_bpk->nilai_temuan) ?></td> -->
												<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_bpk->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi_bpk->nilai_rekomendasi) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-bpk-4-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_sesuai_bpk->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi_bpk->sesuai_bpk) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-bpk-2-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_belum_sesuai_bpk->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi_bpk->belum_sesuai_bpk) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-bpk-0-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_belum_tl_bpk->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi_bpk->belum_tl_bpk) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-bpk-3-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_tidak_tl_bpk->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi_bpk->tidak_dapat_tl_bpk) ?></td>
											</tr>
											<?php
										} else {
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
											?>
											<tr style="background:<?=$bg_color?>;">
												<td align="center" width="1%"><?= $no ?></td>
												<td><?php if (trim($row->eselon_kode) != '') {
													echo $row->eselon_kode;
												} else {
													echo "BLANK";
												} ?></td>
												<td><b>ITJEN</b></td>
												<!-- <td align="center"><?= rupiah($temuan->jumlah_temuan) ?></td> -->
												<!-- <td align="right"><?= rupiah($temuan->nilai_temuan) ?></td> -->
												<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi->nilai_rekomendasi) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-itjen-4-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_sesuai->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi->sesuai_itjen) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-itjen-2-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_belum_sesuai->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi->belum_sesuai_itjen) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-itjen-0-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_belum_tl->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi->belum_tl_itjen) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-itjen-3-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_tidak_tl->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi->tidak_dapat_tl_itjen) ?></td>
											</tr>

											<tr style="background:<?=$bg_color_bpk?>;">
												<td align="center" width="1%"><span style="display: none;"><?= $no ?></span></td>
												<td><span style="display: none;"><?= $row->eselon_kode ?></span></td>
												<td><b>BPK</b></td>
												<!-- <td align="center"><?= rupiah($temuan_bpk->jumlah_temuan) ?></td> -->
												<!-- <td align="right"><?= rupiah($temuan_bpk->nilai_temuan) ?></td> -->
												<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_bpk->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi_bpk->nilai_rekomendasi) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-bpk-4-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_sesuai_bpk->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi_bpk->sesuai_bpk) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-bpk-2-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_belum_sesuai_bpk->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi_bpk->belum_sesuai_bpk) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-bpk-0-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_belum_tl_bpk->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi_bpk->belum_tl_bpk) ?></td>
												<td align="center"><a class="open-detail-rekomendasi-bpk-3-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eselon_id?>"><?= rupiah($rekomendasi_tidak_tl_bpk->jumlah_rekomendasi) ?></a></td>
												<td align="right"><?= rupiah($rekomendasi_bpk->tidak_dapat_tl_bpk) ?></td>
											</tr>
											<?php
										}
										?>
										<?php
										$no++;
									}
									?>
								</tbody>
								<tfoot style="background: aliceblue;color: #0d8131;">
									<?php
									if ($kategori == 'ITJEN') {
										?>
										<tr class="fw800">
											<td colspan="3" align="center">Total</td>
											<!-- <td align="center"><?= rupiah($t_temuan_jumlah) ?></td> -->
											<!-- <td align="right"><?= rupiah($t_temuan_nilai) ?></td> -->
											<td align="center"><?= rupiah($t_rekomendasi_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_sesuai_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_sesuai_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_belum_sesuai_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_belum_sesuai_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_belum_tl_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_belum_tl_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_tidak_tl_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_tidak_tl_nilai) ?></td>
										</tr>
										<?php
									} else if ($kategori == 'BPK') {
										?>
										<tr class="fw800">
											<td colspan="3" align="center">Total</td>
											<!-- <td align="center"><?= rupiah($t_temuan_bpk_jumlah) ?></td> -->
											<!-- <td align="right"><?= rupiah($t_temuan_bpk_nilai) ?></td> -->
											<td align="center"><?= rupiah($t_rekomendasi_bpk_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_bpk_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_bpk_sesuai_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_bpk_sesuai_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_bpk_belum_sesuai_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_bpk_belum_sesuai_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_bpk_belum_tl_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_bpk_belum_tl_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_bpk_tidak_tl_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_bpk_tidak_tl_nilai) ?></td>
										</tr>
										<?php
									} else {
										?>
										<tr class="fw800">
											<td colspan="2" align="center" rowspan="2" style="vertical-align: middle;">Total</td>
											<td>ITJEN</td>
											<!-- <td align="center"><?= rupiah($t_temuan_jumlah) ?></td> -->
											<!-- <td align="right"><?= rupiah($t_temuan_nilai) ?></td> -->
											<td align="center"><?= rupiah($t_rekomendasi_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_sesuai_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_sesuai_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_belum_sesuai_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_belum_sesuai_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_belum_tl_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_belum_tl_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_tidak_tl_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_tidak_tl_nilai) ?></td>
										</tr>
										<tr class="fw800">
											<!-- <td align="center"><?= rupiah($t_temuan_bpk_jumlah) ?></td> -->
											<!-- <td align="right"><?= rupiah($t_temuan_bpk_nilai) ?></td> -->
											<td>BPK</td>
											<td align="center"><?= rupiah($t_rekomendasi_bpk_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_bpk_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_bpk_sesuai_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_bpk_sesuai_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_bpk_belum_sesuai_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_bpk_belum_sesuai_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_bpk_belum_tl_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_bpk_belum_tl_nilai) ?></td>
											<td align="center"><?= rupiah($t_rekomendasi_bpk_tidak_tl_jumlah) ?></td>
											<td align="right"><?= rupiah($t_rekomendasi_bpk_tidak_tl_nilai) ?></td>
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
		$(document).ready(function() {
			$('.select2').select2();

			$('#tanggal_awal').datetimepicker({
				format: 'Y-MM-DD'
			});
			$('#tanggal_akhir').datetimepicker({
				format: 'Y-MM-DD'
			});

			// ALL
			$('.open-detail-rekomendasi-sidebar').bind('click', function(e) {
				e.preventDefault();
				var eselon_id = $(this).attr("id").split("-")[1];
				openDetailRekomendasiItjen(eselon_id, "ALL", "ALL");
			});

			// Sesuai
			$('.open-detail-rekomendasi-itjen-4-sidebar').bind('click', function(e) {
				e.preventDefault();
				var eselon_id = $(this).attr("id").split("-")[1];
				openDetailRekomendasiItjen(eselon_id, "ALL", "4");
			});
			$('.open-detail-rekomendasi-bpk-4-sidebar').bind('click', function(e) {
				e.preventDefault();
				var eselon_id = $(this).attr("id").split("-")[1];
				openDetailRekomendasiBpk(eselon_id, "ALL", "4");
			});

			// Belum Sesuai
			$('.open-detail-rekomendasi-itjen-2-sidebar').bind('click', function(e) {
				e.preventDefault();
				var eselon_id = $(this).attr("id").split("-")[1];
				openDetailRekomendasiItjen(eselon_id, "ALL", "2");
			});
			$('.open-detail-rekomendasi-bpk-2-sidebar').bind('click', function(e) {
				e.preventDefault();
				var eselon_id   = $(this).attr("id").split("-")[1];
				openDetailRekomendasiBpk(eselon_id, "ALL", "2");
			});

			// Belum Ditindaklanjuti
			$('.open-detail-rekomendasi-itjen-0-sidebar').bind('click', function(e) {
				e.preventDefault();
				var eselon_id   = $(this).attr("id").split("-")[1];
				openDetailRekomendasiItjen(eselon_id, "ALL", "0");
			});
			$('.open-detail-rekomendasi-bpk-0-sidebar').bind('click', function(e) {
				e.preventDefault();
				var eselon_id   = $(this).attr("id").split("-")[1];
				openDetailRekomendasiBpk(eselon_id, "ALL", "0");
			});

			// Tidak Dapat Ditindaklanjuti
			$('.open-detail-rekomendasi-itjen-3-sidebar').bind('click', function(e) {
				e.preventDefault();
				var eselon_id   = $(this).attr("id").split("-")[1];
				openDetailRekomendasiItjen(eselon_id, "ALL", "3");
			});
			$('.open-detail-rekomendasi-bpk-3-sidebar').bind('click', function(e) {
				e.preventDefault();
				var eselon_id   = $(this).attr("id").split("-")[1];
				openDetailRekomendasiBpk(eselon_id, "ALL", "3");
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
				'csvHtml5',
				'excelHtml5',
				// 'pdfHtml5',
				'print'
				],
			});
		});

		function openDetailRekomendasiItjen(eselon_id, tingkat, status_itjen) 
		{
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_eksternal/eksternal_rekap_detail_rekomendasi/'+btoa("ALL")+'/'+btoa(tingkat)+'/'+btoa("ALL")+'/'+btoa("ALL")+'/'+btoa(eselon_id)+'/'+btoa("ALL")+'/'+btoa(status_itjen)+'/'+btoa("ALL"),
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

		function openDetailRekomendasiBpk(eselon_id, tingkat, status_bpk) 
		{
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_eksternal/eksternal_rekap_detail_rekomendasi/'+btoa("ALL")+'/'+btoa(tingkat)+'/'+btoa("ALL")+'/'+btoa("ALL")+'/'+btoa(eselon_id)+'/'+btoa("ALL")+'/'+btoa("ALL")+'/'+btoa(status_bpk),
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
	</script>