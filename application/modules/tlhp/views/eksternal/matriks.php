<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css" />
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<style type="text/css">
.dt-buttons {
	width: 100%;
	margin-bottom: 10px;
	display: none;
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

.table tr {
	cursor: pointer;
}

.hiddenRow {
	padding: 0 0px !important;
	background-color: #eeeeee;
	font-size: 13px;
	border: none !important;
}

#contextMenu {
	margin-top: -60px;
	margin-left: 5px;
	position: absolute;
	display: none;
}

.wrap {
	width: 90%;
	display: block;
	margin: 0 auto;
}

table {
	border: 1px solid rgba(221, 221, 221, 1);
}

tr:nth-child(even) {
	background: #F5F5F5
}

tr {
	position: relative;
}

.tr-search:hover {
	background: #c9e8f7;
	position: relative;
}

.li-menu-option:hover {
	background: #c9e8f7;
	position: relative;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
	background-color: #ffc107;
}

.sidebar_custom {
	position: fixed;
	overflow: auto;
	top: 65px;
	right: -650px;
	z-index: 9999;
	height: 100%;
	width: auto;
	min-width: 650px;
	max-width: 650px;
	text-align-last: center;
	transition: all 0.15s ease-out;
	background: #212529;
	color: white;
	padding: 0px;
	box-sizing: border-box;
	border-left: 2px solid #212529;
}

.is-shift-sidebar {
	right: 0;
}

.is-shift-content {
	right: 300px;
}

.bounce {
	display: inline-block;
	position: relative;
	-moz-animation: bounce 0.5s infinite linear;
	-o-animation: bounce 0.5s infinite linear;
	-webkit-animation: bounce 0.5s infinite linear;
	animation: bounce 0.5s infinite linear;
	color: 000;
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

@-webkit-keyframes bounce {
	0% {
		top: 0;
	}

	50% {
		top: -0.2em;
	}

	70% {
		top: -0.3em;
	}

	100% {
		top: 0;
	}
}

@-moz-keyframes bounce {
	0% {
		top: 0;
	}

	50% {
		top: -0.2em;
	}

	70% {
		top: -0.3em;
	}

	100% {
		top: 0;
	}
}

@-o-keyframes bounce {
	0% {
		top: 0;
	}

	50% {
		top: -0.2em;
	}

	70% {
		top: -0.3em;
	}

	100% {
		top: 0;
	}
}

@-ms-keyframes bounce {
	0% {
		top: 0;
	}

	50% {
		top: -0.2em;
	}

	70% {
		top: -0.3em;
	}

	100% {
		top: 0;
	}
}

@keyframes bounce {
	0% {
		top: 0;
	}

	50% {
		top: -0.2em;
	}

	70% {
		top: -0.3em;
	}

	100% {
		top: 0;
	}
}
</style>
<?php
function custom_echo($x, $length)
{
	if (strlen($x) <= $length) {
		echo $x;
	} else {
		$y = substr($x, 0, $length) . '...';
		echo $y;
	}
}

$optStatus = array(
	'4' => 'Sesuai',
	'2' => 'Belum Sesuai',
	'0' => 'Belum Ditindaklanjuti',
	'3' => 'Tidak Dapat Ditindaklanjuti',
);

$optStatusRekomendasi = array(
	'4' => 'Sesuai',
	'2' => 'Belum Sesuai',
	'0' => 'Belum Ditindaklanjuti',
	'3' => 'Tidak Dapat Ditindaklanjuti',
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
<div id="floatmenu" class="label label-inverse">
	<button type="button" class="btn btn-block bg-gradient-navy" data-toggle="modal" data-target="#modal-filter" title="Filter"><i class="fa fa-filter"></i></button>
</div>
<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<!-- <div class="card-header">
						<h3 class="card-title"><i class="fa fa-list"></i> Lembar Kerja <?= $toolbar_title ?></h3>
						<div class="card-tools">
							<input type="text" id="search" placeholder="Search for names.." width="100%">
						</div>
					</div> -->
					<div class="card-body" style="overflow: auto;padding: 0px;">
						<table class="table table-bordered table-sm" id="myTable" style="border-collapse:collapse;font-size: 14px;width: 200%;margin: 0px !important;">
							<thead>
								<tr style="font-weight: 800;">
									<td rowspan="3" align="center" style="vertical-align: middle;" class="bg-gradient-success" width="1%">No</td>
									<td rowspan="3" align="center" style="vertical-align: middle;" class="bg-gradient-success" width="2%">Tahun</td>
									<td rowspan="3" align="center" style="vertical-align: middle;" class="bg-gradient-success" width="5%">Judul LHP</td>
									<td rowspan="3" align="center" style="vertical-align: middle;" class="bg-gradient-success" width="2%">Satker</td>
									<td colspan="2" rowspan="2" align="center" style="vertical-align: middle;" class="bg-gradient-success">Temuan Pemeriksaan</td>
									<td colspan="2" rowspan="2" align="center" style="vertical-align: middle;" class="bg-gradient-success">Rekomendasi</td>
									<td colspan="8" align="center" style="vertical-align: middle;" class="bg-gradient-danger">Hasil Pemantauan ITJEN</td>
									<td colspan="8" align="center" style="vertical-align: middle;" class="bg-gradient-warning">Hasil Pemantauan BPK</td>
								</tr>
								<tr style="font-weight: 800;">
									<td align="center" colspan="2" style="vertical-align: middle;" class="bg-gradient-danger">Sesuai</td>
									<td align="center" colspan="2" style="vertical-align: middle;" class="bg-gradient-danger">Belum Sesuai</td>
									<td align="center" colspan="2" style="vertical-align: middle;" class="bg-gradient-danger">Belum Ditindaklanjuti</td>
									<td align="center" colspan="2" style="vertical-align: middle;" class="bg-gradient-danger">Tidak Dapat TL</td>

									<td align="center" colspan="2" style="vertical-align: middle;" class="bg-gradient-warning">Sesuai</td>
									<td align="center" colspan="2" style="vertical-align: middle;" class="bg-gradient-warning">Belum Sesuai</td>
									<td align="center" colspan="2" style="vertical-align: middle;" class="bg-gradient-warning">Belum Ditindaklanjuti</td>
									<td align="center" colspan="2" style="vertical-align: middle;" class="bg-gradient-warning">Tidak Dapat TL</td>
								</tr>
								<tr style="font-weight: 800;">
									<td align="center" style="vertical-align: middle;" class="bg-gradient-success" width="10%">Uraian Temuan</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-success" width="5%">Nilai Temuan</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-success" width="10%">Uraian Rekomendasi</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-success" width="5%">Nilai Rekomendasi</td>

									<td align="center" style="vertical-align: middle;" class="bg-gradient-danger" width="1%">#</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-danger" width="5%">Nilai</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-danger" width="1%">#</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-danger" width="5%">Nilai</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-danger" width="1%">#</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-danger" width="5%">Nilai</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-danger" width="1%">#</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-danger" width="5%">Nilai</td>

									<td align="center" style="vertical-align: middle;" class="bg-gradient-warning" width="1%">#</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-warning" width="5%">Nilai</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-warning" width="1%">#</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-warning" width="5%">Nilai</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-warning" width="1%">#</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-warning" width="5%">Nilai</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-warning" width="1%">#</td>
									<td align="center" style="vertical-align: middle;" class="bg-gradient-warning" width="5%">Nilai</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;

								$j_rekomendasi                      = 0;
								$j_rekomendasi_sesuai_itjen         = 0;
								$j_rekomendasi_belum_sesuai_itjen   = 0;
								$j_rekomendasi_belum_tl_itjen       = 0;
								$j_rekomendasi_tidak_dapaj_tl_itjen = 0;
								$j_rekomendasi_sesuai_bpk           = 0;
								$j_rekomendasi_belum_sesuai_bpk     = 0;
								$j_rekomendasi_belum_tl_bpk         = 0;
								$j_rekomendasi_tidak_dapat_tl_bpk   = 0;

								$t_rekomendasi                      = 0;
								$t_rekomendasi_sesuai_itjen         = 0;
								$t_rekomendasi_belum_sesuai_itjen   = 0;
								$t_rekomendasi_belum_tl_itjen       = 0;
								$t_rekomendasi_tidak_dapat_tl_itjen = 0;
								$t_rekomendasi_sesuai_bpk           = 0;
								$t_rekomendasi_belum_sesuai_bpk     = 0;
								$t_rekomendasi_belum_tl_bpk         = 0;
								$t_rekomendasi_tidak_dapat_tl_bpk   = 0;
								foreach ($records as $row) {
									//ITJEN
									if ($row->status == 0) {
										$sesuai_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_sesuai_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_tl_itjen = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
										$tidak_dapat_tl_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';

										$j_rekomendasi_belum_tl_itjen += 1;
									} else if ($row->status == 1) {
										$sesuai_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_sesuai_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_tl_itjen = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
										$tidak_dapat_tl_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';

										$j_rekomendasi_belum_tl_itjen += 1;
									} else if ($row->status == 2) {
										$sesuai_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_sesuai_itjen = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
										$belum_tl_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$tidak_dapat_tl_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';

										$j_rekomendasi_belum_sesuai_itjen += 1;
									} else if ($row->status == 3) {
										$sesuai_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_sesuai_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_tl_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$tidak_dapat_tl_itjen = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';

										$j_rekomendasi_tidak_dapat_tl_itjen += 1;
									} else if ($row->status == 4) {
										$sesuai_itjen = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
										$belum_sesuai_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_tl_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$tidak_dapat_tl_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';

										$j_rekomendasi_sesuai_itjen += 1;
									} else {
										$sesuai_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_sesuai_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_tl_itjen = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
										$tidak_dapat_tl_itjen = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';

										$j_rekomendasi_belum_tl_itjen += 1;
									}

									//BPK
									if ($row->status_bpk == 0) {
										$sesuai_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_sesuai_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_tl_bpk = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
										$tidak_dapat_tl_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';

										$j_rekomendasi_belum_tl_bpk += 1;
									} else if ($row->status_bpk == 1) {
										$sesuai_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_sesuai_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_tl_bpk = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
										$tidak_dapat_tl_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';

										$j_rekomendasi_belum_tl_bpk += 1;
									} else if ($row->status_bpk == 2) {
										$sesuai_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_sesuai_bpk = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
										$belum_tl_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$tidak_dapat_tl_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';

										$j_rekomendasi_belum_sesuai_bpk += 1;
									} else if ($row->status_bpk == 3) {
										$sesuai_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_sesuai_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_tl_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$tidak_dapat_tl_bpk = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';

										$j_rekomendasi_tidak_dapat_tl_bpk += 1;
									} else if ($row->status_bpk == 4) {
										$sesuai_bpk = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
										$belum_sesuai_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_tl_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$tidak_dapat_tl_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';

										$j_rekomendasi_sesuai_bpk += 1;
									} else {
										$sesuai_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_sesuai_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
										$belum_tl_bpk = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
										$tidak_dapat_tl_bpk = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';

										$j_rekomendasi_belum_tl_bpk += 1;
									}

									$this->db->select("*", false);
									$this->db->from("z_audit_eksternal_tindak_lanjut");
									$this->db->where("deleted", 0);
									$this->db->where("rekomendasi_satker_id", $row->id);
									$this->db->order_by("tanggal", "DESC");
									$this->db->order_by("created_on", "DESC");
									$tindaklanjut = $this->db->get()->result();

									$jumlah_tl = COUNT($tindaklanjut);
									?>
									<tr data-toggle="collapse" data-target="#tr-<?= $row->id ?>" class="accordion-toggle tr-search">
										<td id="<?= $row->id ?>" align="center"><?= $no++ ?>.</td>
										<td id="<?= $row->id ?>" align="center"><?= $row->tahun_audit ?></td>
										<td id="<?= $row->id ?>" align="center"><?= $row->judul_lhp ?></td>
										<td id="<?= $row->id ?>" align="center"><?= $row->eselon1 ?></td>
										<td id="<?= $row->id ?>"><?= strip_tags($row->judul_temuan) ?></td>
										<td id="<?= $row->id ?>" align="right"><?= rupiah($row->nilai_temuan) ?></td>
										<td id="<?= $row->id ?>"><?= strip_tags($row->judul_rekomendasi) ?></td>
										<td id="<?= $row->id ?>" align="right"><?= rupiah($row->nilai_rekomendasi) ?></td>

										<td id="<?= $row->id ?>" align="center"><span id="lb_status_sesuai_itjen_<?= $row->id ?>"><?= $sesuai_itjen ?></span></td>
										<td id="<?= $row->id ?>" align="right"><span id="lb_nilai_sesuai_itjen_<?= $row->id ?>"><?= rupiah($row->sesuai_itjen) ?></span></td>
										<td id="<?= $row->id ?>" align="center"><span id="lb_status_belum_sesuai_itjen_<?= $row->id ?>"><?= $belum_sesuai_itjen ?></span></td>
										<td id="<?= $row->id ?>" align="right"><span id="lb_nilai_belum_sesuai_itjen_<?= $row->id ?>"><?= rupiah($row->belum_sesuai_itjen) ?></span></td>
										<td id="<?= $row->id ?>" align="center"><span id="lb_status_belum_tl_itjen_<?= $row->id ?>"><?= $belum_tl_itjen ?></span></td>
										<td id="<?= $row->id ?>" align="right"><span id="lb_nilai_belum_tl_itjen_<?= $row->id ?>"><?= rupiah($row->belum_tl_itjen) ?></span></td>
										<td id="<?= $row->id ?>" align="center"><span id="lb_status_tidak_dapat_tl_itjen_<?= $row->id ?>"><?= $tidak_dapat_tl_itjen ?></span></td>
										<td id="<?= $row->id ?>" align="right"><span id="lb_nilai-tidak_dapat_tl_itjen_<?= $row->id ?>"><?= rupiah($row->tidak_dapat_tl_itjen) ?></span></td>

										<td id="<?= $row->id ?>" align="center"><span id="lb_status_sesuai_bpk_<?= $row->id ?>"><?= $sesuai_bpk ?></span></td>
										<td id="<?= $row->id ?>" align="right"><span id="lb_nilai_sesuai_bpk_<?= $row->id ?>"><?= rupiah($row->sesuai_bpk) ?></span></td>
										<td id="<?= $row->id ?>" align="center"><span id="lb_status_belum_sesuai_bpk_<?= $row->id ?>"><?= $belum_sesuai_bpk ?></span></td>
										<td id="<?= $row->id ?>" align="right"><span id="lb_nilai_belum_sesuai_bpk_<?= $row->id ?>"><?= rupiah($row->belum_sesuai_bpk) ?></span></td>
										<td id="<?= $row->id ?>" align="center"><span id="lb_status_belum_tl_bpk_<?= $row->id ?>"><?= $belum_tl_bpk ?></span></td>
										<td id="<?= $row->id ?>" align="right"><span id="lb_nilai_belum_tl_bpk_<?= $row->id ?>"><?= rupiah($row->belum_tl_bpk) ?></span></td>
										<td id="<?= $row->id ?>" align="center"><span id="lb_status_tidak_dapat_tl_bpk_<?= $row->id ?>"><?= $tidak_dapat_tl_bpk ?></span></td>
										<td id="<?= $row->id ?>" align="right"><span id="lb_nilai-tidak_dapat_tl_bpk_<?= $row->id ?>"><?= rupiah($row->tidak_dapat_tl_bpk) ?></span></td>
									</tr>
									<tr>
										<td colspan="24" class="hiddenRow">
											<div class="accordian-body collapse" id="tr-<?= $row->id ?>">
												<?php
												if ($tindaklanjut) {
													?>
													<table id="myTable2" class="table table-bordered" style="margin: 0px;">
														<thead style="font-weight: 800;">
															<tr>
																<td rowspan="2" align="center" style="vertical-align: middle;" width="1%">No</td>
																<td rowspan="2" align="center" style="vertical-align: middle;" width="5%">Tanggal</td>
																<td rowspan="2" align="center" style="vertical-align: middle;" width="17%">Uraian</td>
																<td rowspan="2" align="center" style="vertical-align: middle;" width="5%">Nilai TL</td>
																<td colspan="6" align="center" style="vertical-align: middle;">Penetapan Status TL ITJEN</td>
																<td colspan="6" align="center" style="vertical-align: middle;">Penetapan Status TL BPK</td>
															</tr>
															<tr>
																<td align="center" width="5%">Sesuai</td>
																<td align="center" width="5%">Belum Sesuai</td>
																<td align="center" width="5%">Belum Ditindaklanjuti</td>
																<td align="center" width="5%">Tidak Dapat Ditindaklanjuti</td>
																<td align="center" width="7%">Status Rekomendasi</td>
																<td align="center" width="10%">Catatan ITJEN</td>

																<td align="center" width="5%">Sesuai</td>
																<td align="center" width="5%">Belum Sesuai</td>
																<td align="center" width="5%">Belum Ditindaklanjuti</td>
																<td align="center" width="5%">Tidak Dapat Ditindaklanjuti</td>
																<td align="center" width="7%">Status Rekomendasi</td>
																<td align="center" width="10%">Catatan BPK</td>
															</tr>
														</thead>
														<tbody id="tbody-<?= $row->id ?>">
															<?php
															$no_tl = 1;
															foreach ($tindaklanjut as $row_tl) {
																$this->db->select("*", false);
																$this->db->from("z_audit_eksternal_lampiran");
																$this->db->where("kategori", "TINDAKLANJUT");
																$this->db->where("kode", $row_tl->id);
																$this->db->where("deleted", 0);
																$lampiran = $this->db->get()->result();

																if ($row_tl->status_itjen == 0) {
																	$val_tl_status_itjen = 0;
																} else if ($row_tl->status_itjen == 1) {
																	$val_tl_status_itjen = 0;
																} else if ($row_tl->status_itjen == 2) {
																	$val_tl_status_itjen = 2;
																} else if ($row_tl->status_itjen == 3) {
																	$val_tl_status_itjen = 3;
																} else if ($row_tl->status_itjen == 4) {
																	$val_tl_status_itjen = 4;
																} else {
																	$val_tl_status_itjen = 0;
																}

																if ($row_tl->status_bpk == 0) {
																	$val_tl_status_bpk = 0;
																} else if ($row_tl->status_bpk == 1) {
																	$val_tl_status_bpk = 0;
																} else if ($row_tl->status_bpk == 2) {
																	$val_tl_status_bpk = 2;
																} else if ($row_tl->status_bpk == 3) {
																	$val_tl_status_bpk = 3;
																} else if ($row_tl->status_bpk == 4) {
																	$val_tl_status_bpk = 4;
																} else {
																	$val_tl_status_bpk = 0;
																}
																?>
																<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_tindaklanjut_' . $row_tl->id . '" '); ?>
																<tr class="dc" id="<?= $row_tl->id ?>">
																	<td id="<?= $row_tl->id ?>" align="center"><?= $no_tl++ ?>.</td>
																	<td id="<?= $row_tl->id ?>" align="center"><?= tanggal($row_tl->tanggal) ?></td>
																	<td id="<?= $row_tl->id ?>">
																		<span id="space-tl-deskripsi-<?= $row_tl->id ?>">
																			<?php
																			if (trim($row_tl->deskripsi) != '')
																			{
																				echo $row_tl->deskripsi;
																			}
																			else
																			{
																				echo $row_tl->deskripsi_usulan;
																			}
																			?>
																		</span>
																		<a class="btn-sm btn-warning mt-1 bounce fs10 fcwhite open-ubah-deskripsi-tl-<?=$row_tl->id?>" id="button-ubah-deskripsi-tl-<?= $row_tl->id ?>" title="Ubah Deskripsi TL" style="display: none;"> <i class="fa fa-pencil"></i> Ubah Deskripsi</a>
																		<br>
																		<br>
																		<div id="result-lampiran-<?= $row_tl->id ?>">
																			<?php
																			if ($lampiran) {
																				foreach ($lampiran as $row_lampiran) {
																					if (strtolower($row_lampiran->file_tipe) == 'png' || strtolower($row_lampiran->file_tipe) == 'jpg' || strtolower($row_lampiran->file_tipe) == 'jpeg' || strtolower($row_lampiran->file_tipe) == 'pdf') {
																						$open_file = 'class="open_file" style="color:#007bff"';
																					} else {
																						$open_file = 'href="' . base_url() . 'uploads/lampiran/tlhp/' . $row_lampiran->file_pendukung . '" target="_blank" ';
																					}
																					?>
																					<span id="space-lampiran-<?= $row_lampiran->id ?>">
																						<i class="fa fa-paperclip"></i> <a <?= $open_file ?> id="<?= $row_lampiran->id ?>" title="<?= $row_lampiran->file_pendukung ?>"><?= custom_echo($row_lampiran->file_pendukung, 40) ?></a> <i class="fa fa-trash bounce delete-file hapus_lampiran_<?= $row_tl->id ?>" id="<?= $row_lampiran->id ?>" title="Hapus Lampiran" style="color: #dc3a4a;float: right;margin-top: 5px;display: none;"></i>
																						<br>
																					</span>
																					<?php
																				}
																			}
																			?>
																		</div>
																		<input type="hidden" name="tindaklanjut_id" value="<?= $row_tl->id ?>">
																		<input type="hidden" id="rekomendasi_satker_id_<?= $row_tl->id ?>" name="rekomendasi_satker_id" value="<?= $row->id ?>">
																		<input type="hidden" id="jumlah_tl_<?= $row_tl->id ?>" name="jumlah_tl" value="<?= $jumlah_tl ?>">

																		<input type="hidden" id="switch_tl_<?= $row_tl->id ?>" value="0">
																		<input type="hidden" id="switch_file_<?= $row_tl->id ?>" value="0">
																		<input type="hidden" name="tl_nilai_rekomendasi" id="tl_nilai_rekomendasi_<?= $row_tl->id ?>" value="<?= $row->nilai_rekomendasi * 1 ?>" alt="integer">

																		<input type="hidden" name="tl_nilai_sesuai_rekomendasi_itjen" id="tl_nilai_sesuai_rekomendasi_itjen_<?= $row_tl->id ?>" value="<?= $row->sesuai_itjen * 1 ?>" alt="integer">
																		<input type="hidden" name="tl_nilai_belum_sesuai_rekomendasi_itjen" id="tl_nilai_belum_sesuai_rekomendasi_itjen_<?= $row_tl->id ?>" value="<?= $row->belum_sesuai_itjen * 1 ?>" alt="integer">
																		<input type="hidden" name="tl_nilai_belum_tl_rekomendasi_itjen" id="tl_nilai_belum_tl_rekomendasi_itjen_<?= $row_tl->id ?>" value="<?= $row->belum_tl_itjen * 1 ?>" alt="integer">
																		<input type="hidden" name="tl_nilai_tidak_dapat_tl_rekomendasi_itjen" id="tl_nilai_tidak_dapat_tl_rekomendasi_itjen_<?= $row_tl->id ?>" value="<?= $row->tidak_dapat_tl_itjen * 1 ?>" alt="integer">

																		<input type="hidden" name="tl_nilai_sesuai_rekomendasi_bpk" id="tl_nilai_sesuai_rekomendasi_bpk_<?= $row_tl->id ?>" value="<?= $row->sesuai_bpk * 1 ?>" alt="integer">
																		<input type="hidden" name="tl_nilai_belum_sesuai_rekomendasi_bpk" id="tl_nilai_belum_sesuai_rekomendasi_bpk_<?= $row_tl->id ?>" value="<?= $row->belum_sesuai_bpk * 1 ?>" alt="integer">
																		<input type="hidden" name="tl_nilai_belum_tl_rekomendasi_bpk" id="tl_nilai_belum_tl_rekomendasi_bpk_<?= $row_tl->id ?>" value="<?= $row->belum_tl_bpk * 1 ?>" alt="integer">
																		<input type="hidden" name="tl_nilai_tidak_dapat_tl_rekomendasi_bpk" id="tl_nilai_tidak_dapat_tl_rekomendasi_bpk_<?= $row_tl->id ?>" value="<?= $row->tidak_dapat_tl_bpk * 1 ?>" alt="integer">
																	</td>
																	<td id="<?= $row_tl->id ?>" align="right"><?= rupiah($row_tl->nilai) ?></td>
																	<td id="<?= $row_tl->id ?>" align="right">
																		<input type="text" name="tl_sesuai_itjen" id="tl_sesuai_itjen_<?= $row_tl->id ?>" value="<?= $row_tl->sesuai_itjen * 1 ?>" alt="integer" disabled>
																	</td>
																	<td id="<?= $row_tl->id ?>" align="right">
																		<input type="text" name="tl_belum_sesuai_itjen" id="tl_belum_sesuai_itjen_<?= $row_tl->id ?>" value="<?= $row_tl->belum_sesuai_itjen * 1 ?>" alt="integer" disabled>
																	</td>
																	<td id="<?= $row_tl->id ?>" align="right">
																		<input type="text" name="tl_belum_tl_itjen" id="tl_belum_tl_itjen_<?= $row_tl->id ?>" value="<?= $row_tl->belum_tl_itjen * 1 ?>" alt="integer" disabled>
																	</td>
																	<td id="<?= $row_tl->id ?>" align="right">
																		<input type="text" name="tl_tidak_dapat_tl_itjen" id="tl_tidak_dapat_tl_itjen_<?= $row_tl->id ?>" value="<?= $row_tl->tidak_dapat_tl_itjen * 1 ?>" alt="integer" disabled>
																	</td>
																	<td id="<?= $row_tl->id ?>" align="center">
																		<?= form_dropdown('status_tl_itjen', $optStatus, set_value('status_tl_itjen', isset($default['status_tl_itjen']) ? $default['status_tl_itjen'] : $val_tl_status_itjen), '', "id='tl_status_itjen_$row_tl->id' style='width: 100%;padding: 2px;' disabled") ?>
																	</td>
																	<td id="<?= $row_tl->id ?>">
																		<textarea name="tl_catatan_itjen" id="tl_catatan_itjen_<?= $row_tl->id ?>" placeholder="Catatan ITJEN" style="width: 100%;" disabled><?= $row_tl->catatan_itjen ?></textarea>
																	</td>
																	<td id="<?= $row_tl->id ?>" align="right">
																		<input type="text" name="tl_sesuai_bpk" id="tl_sesuai_bpk_<?= $row_tl->id ?>" value="<?= $row_tl->sesuai_bpk * 1 ?>" alt="integer" disabled>
																	</td>
																	<td id="<?= $row_tl->id ?>" align="right">
																		<input type="text" name="tl_belum_sesuai_bpk" id="tl_belum_sesuai_bpk_<?= $row_tl->id ?>" value="<?= $row_tl->belum_sesuai_bpk * 1 ?>" alt="integer" disabled>
																	</td>
																	<td id="<?= $row_tl->id ?>" align="right">
																		<input type="text" name="tl_belum_tl_bpk" id="tl_belum_tl_bpk_<?= $row_tl->id ?>" value="<?= $row_tl->belum_tl_bpk * 1 ?>" alt="integer" disabled>
																	</td>
																	<td id="<?= $row_tl->id ?>" align="right">
																		<input type="text" name="tl_tidak_dapat_tl_bpk" id="tl_tidak_dapat_tl_bpk_<?= $row_tl->id ?>" value="<?= $row_tl->tidak_dapat_tl_bpk * 1 ?>" alt="integer" disabled>
																	</td>
																	<td id="<?= $row_tl->id ?>" align="center">
																		<?= form_dropdown('status_tl_bpk', $optStatus, set_value('status_tl_bpk', isset($default['status_tl_bpk']) ? $default['status_tl_bpk'] : $val_tl_status_bpk), '', "id='tl_status_bpk_$row_tl->id' style='width: 100%;padding: 2px;' disabled") ?>
																	</td>
																	<td id="<?= $row_tl->id ?>">
																		<textarea name="tl_catatan_bpk" id="tl_catatan_bpk_<?= $row_tl->id ?>" placeholder="Catatan BPK" style="width: 100%;" disabled><?= $row_tl->catatan_bpk ?></textarea>
																	</td>
																</tr>
																<script type="text/javascript">
																	$('body').on('click', '.open-ubah-deskripsi-tl-<?=$row_tl->id?>', function() {
																		changeDescrirptionTindakLanjut('<?=$row_tl->id?>');
																	});
																</script>
																<?php echo form_close() ?>
																<?php
															}
															?>
														</tbody>
													</table>
													<?php
												} else {
													?>
													<h6 style="margin: 0px;padding: 10px;font-style: italic;color: black;"><i class="fa fa-info-circle"></i> Tindak lanjut belum tersedia, silahkan klik <a class="add_tl" id="<?= $row->id ?>"><b style="color: red;"><u>Disini</u></b></a> untuk menambahkan data tindak lanjut terkait rekomendasi diatas.</h6>
													<?php
												}
												?>
											</div>
										</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
										<td style="display: none;">&nbsp;</td>
									</tr>
									<?php
									$t_rekomendasi                      += $row->nilai_rekomendasi * 1;
									$t_rekomendasi_sesuai_itjen         += $row->sesuai_itjen * 1;
									$t_rekomendasi_belum_sesuai_itjen   += $row->belum_sesuai_itjen * 1;
									$t_rekomendasi_belum_tl_itjen       += $row->belum_tl_itjen * 1;
									$t_rekomendasi_tidak_dapat_tl_itjen += $row->tidak_dapat_tl_itjen * 1;
									$t_rekomendasi_sesuai_bpk           += $row->sesuai_bpk * 1;
									$t_rekomendasi_belum_sesuai_bpk     += $row->belum_sesuai_bpk * 1;
									$t_rekomendasi_belum_tl_bpk         += $row->belum_tl_bpk * 1;
									$t_rekomendasi_tidak_dapat_tl_bpk   += $row->tidak_dapat_tl_bpk * 1;
								}
								?>
							</tbody>
							<tfoot style="background: aliceblue;color: #0d8131;">
								<tr class="fw800">
									<td colspan="7" align="center">Total</td>
									<td align="right"><?=rupiah($t_rekomendasi)?></td>
									<!-- ITJEN -->
									<td align="center"><?=rupiah($j_rekomendasi_sesuai_itjen)?></td>
									<td align="right"><?=rupiah($t_rekomendasi_sesuai_itjen)?></td>
									<td align="center"><?=rupiah($j_rekomendasi_belum_sesuai_itjen)?></td>
									<td align="right"><?=rupiah($t_rekomendasi_belum_sesuai_itjen)?></td>
									<td align="center"><?=rupiah($j_rekomendasi_belum_tl_itjen)?></td>
									<td align="right"><?=rupiah($t_rekomendasi_belum_tl_itjen)?></td>
									<td align="center"><?=rupiah($j_rekomendasi_tidak_dapat_tl_itjen)?></td>
									<td align="right"><?=rupiah($t_rekomendasi_tidak_dapat_tl_itjen)?></td>
									<!-- BPK -->
									<td align="center"><?=rupiah($j_rekomendasi_sesuai_bpk)?></td>
									<td align="right"><?=rupiah($t_rekomendasi_sesuai_bpk)?></td>
									<td align="center"><?=rupiah($j_rekomendasi_belum_sesuai_bpk)?></td>
									<td align="right"><?=rupiah($t_rekomendasi_belum_sesuai_bpk)?></td>
									<td align="center"><?=rupiah($j_rekomendasi_belum_tl_bpk)?></td>
									<td align="right"><?=rupiah($t_rekomendasi_belum_tl_bpk)?></td>
									<td align="center"><?=rupiah($j_rekomendasi_tidak_dapat_tl_bpk)?></td>
									<td align="right"><?=rupiah($t_rekomendasi_tidak_dapat_tl_bpk)?></td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<div id="activator"></div>
<ul id="contextMenu" class="dropdown-menu" role="menu" style="display:none;background: #ececec;">
	<li style="text-align-last: center;"><a style="font-size: 14px;font-weight: 800;padding: 3px 10px;cursor: no-drop;">Action</i></a></li>
	<li class="li-menu-option"><a id="1" style="font-size: 14px;border-bottom: 1px dashed #000;border-top: 1px dashed #000;padding: 3px 10px;cursor: pointer;"><i class="fa fa-plus-circle mr-1"></i> Add Tindak Lanjut</a></li>
	<li class="li-menu-option"><a id="2" style="font-size: 14px;border-bottom: 1px dashed #000;padding: 3px 10px;cursor: pointer;"><i class="fa fa-pencil mr-1"></i> Adjusment Rekomendasi</a></li>
</ul>

<ul id="contextMenuTL" class="dropdown-menu" role="menu" style="display:none;background: #ececec;margin-top: -3.5rem;margin-left: 5px;">
	<li style="text-align-last: center;"><a style="font-size: 14px;font-weight: 800;padding: 3px 10px;cursor: no-drop;">Action</i></a></li>
	<li class="li-menu-option adjustment_tl"><a id="1" style="font-size: 14px;border-bottom: 1px dashed #000;border-top: 1px dashed #000;padding: 3px 10px;cursor: pointer;"><i class="fa fa-pencil mr-1"></i> Adjusment Tindak Lanjut</a></li>
	<li class="li-menu-option save_adjustment_tl" style="display: none;"><a id="3" style="font-size: 14px;border-top: 1px dashed #000;padding: 3px 10px;cursor: pointer;"><i class="fa fa-save mr-1"></i> Save Adjustment TL</a></li>
	<li class="li-menu-option add_file_tl" style="display: none;"><a id="6" style="font-size: 14px;border-top: 1px dashed #000;padding: 3px 10px;cursor: pointer;"><i class="fa fa-plus-circle mr-1"></i> Add Bukti Pendukung</a></li>
	<li class="li-menu-option cancel_adjustment_tl" style="display: none;"><a id="2" style="font-size: 14px;border-top: 1px dashed #000;border-top: 1px dashed #000;padding: 3px 10px;cursor: pointer;"><i class="fa fa-times-circle mr-1"></i> Cancel Adjustment TL</a></li>
	<!-- <li class="li-menu-option ubah_deskripsi_tl"><a id="7" style="font-size: 14px;border-bottom: 1px dashed #000;padding: 3px 10px;cursor: pointer;"><i class="fa fa-pencil mr-1"></i> Ubah Deskripsi Tindak Lanjut</a></li> -->
	<li class="li-menu-option manage_file_tl"><a id="4" style="font-size: 14px;border-bottom: 1px dashed #000;padding: 3px 10px;cursor: pointer;"><i class="fa fa-paperclip mr-1"></i> Manage Bukti Pendukung</a></li>
	<li class="li-menu-option cancel_file_tl" style="display: none;"><a id="5" style="font-size: 14px;border-bottom: 1px dashed #000;border-top: 1px dashed #000;padding: 3px 10px;cursor: pointer;"><i class="fa fa-times-circle mr-1"></i> Cancel Manage Bukti Pendukung</a></li>
</ul>

<div class="modal fade" id="modal-filter">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default">
			<div class="modal-header">
				<h4 class="modal-title">Filter <?= $toolbar_title ?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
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
							<label>Eselon I</label>
							<?= form_dropdown('eselon_id[]', $list_eselon, set_value('eselon_id', isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id), '', "id='eselon_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
						</div>
					</div>
					<div class="col-sm-12">
						<div class="form-group">
							<label>Status Rekomendasi ITJEN</label>
							<?= form_dropdown('status_itjen[]', $optStatusRekomendasi, set_value('status_itjen', isset($default['status_itjen']) ? $default['status_itjen'] : $status_itjen), '', "id='status_itjen' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
						</div>
					</div>
					<div class="col-sm-12">
						<div class="form-group">
							<label>Status Rekomendasi BPK</label>
							<?= form_dropdown('status_bpk[]', $optStatusRekomendasi, set_value('status_bpk', isset($default['status_bpk']) ? $default['status_bpk'] : $status_bpk), '', "id='status_bpk' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
						</div>
					</div>
					<div class="col-sm-12">
						<div class="form-group">
							<label>Status Tindaklanjut</label>
							<?= form_dropdown('status_tl[]', $list_status_tl, set_value('status_tl', isset($default['status_tl']) ? $default['status_tl'] : $status_tl), '', "id='status_tl' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
						</div>
					</div>
					<div class="col-sm-12">
						<div class="form-group">
							<div class="row">
								<div class="col-sm-12">
									<label><input id="periode_tl" type="checkbox" value="1" name="periode_tl" <?php if($periode == 1) { echo 'checked'; } else { echo ''; } ?>/> Periode Tindaklanjut</label>
									<input type="hidden" id="periode" name="periode" value="<?=$periode?>">
								</div>
							</div>
							<div class="row" id="periode_space" style="<?php if($periode == 1) { echo ''; } else { echo 'display:none;'; } ?>">
								<div class="col-sm-6">
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				<button type="submit" value="cari" name="cari" id="cari" class="btn btn-info">Cari <i class="fa fa-search"></i></button>
			</div>
		</div>
		<?php echo form_close() ?>
	</div>
</div>
<div class="sidebar_custom"></div>
<script type="text/javascript">
	$(document).ready(function() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('#periode_tl').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#periode_space').slideDown();
				$('#periode').val(1);
			}
			else{
				$('#periode_space').slideUp();
				$('#periode').val(0);
			}
		});

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('input[type="text"]').setMask();

		$('.select2').select2();

		$('.accordian-body').on('show.bs.collapse', function() {
			$(this).closest("table")
			.find(".collapse.in")
			.not(this)
		});

		oTable = $("#myTable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering":   false,
			"info": false,
			"scrollY": 700,
			"scrollX": true,
			"buttons": [
			'colvis',
			],
		});
	});

	var $rows = $('#myTable .tr-search');
	$('body').on('keyup', '#search', function() {
		var val = $.trim($(this).val()).replace(/ +/g, ' ').toLowerCase();

		$rows.show().filter(function() {
			var text = $(this).text().replace(/\s+/g, ' ').toLowerCase();
			return !~text.indexOf(val);
		}).hide();
	});

	(function($, window) {
		$.fn.contextMenu = function(settings) {
			return this.each(function() {
				$(this).on("contextmenu", function(e) {
					if (e.ctrlKey) return;

					var $menu = $(settings.menuSelector)
					.data("invokedOn", $(e.target))
					.show()
					.css({
						position: "absolute",
						left: getMenuPosition(e.clientX, 'width', 'scrollLeft'),
						top: getMenuPosition(e.clientY, 'height', 'scrollTop')
					})
					.off('click')
					.on('click', 'a', function(e) {
						$menu.hide();

						var $invokedOn = $menu.data("invokedOn");
						var $selectedMenu = $(e.target);

						settings.menuSelected.call(this, $invokedOn, $selectedMenu);
					});

					return false;
				});

				$('body').click(function() {
					$(settings.menuSelector).hide();
				});
			});

			function getMenuPosition(mouse, direction, scrollDir) {
				var win = $(window)[direction](),
				scroll = $(window)[scrollDir](),
				menu = $(settings.menuSelector)[direction](),
				position = mouse + scroll;

				if (mouse + menu > win && menu < mouse)
					position -= menu;

				return position;
			}

		};
	})(jQuery, window);

	$("#myTable .tr-search").contextMenu({
		menuSelector: "#contextMenu",
		menuSelected: function(invokedOn, selectedMenu) {
			var menu_id = $(selectedMenu).attr('id');
			var rekomendasi_satker_id = $(invokedOn).attr('id');
			if (menu_id == 1) {
				addTindakLanjut(rekomendasi_satker_id);
			} else if (menu_id == 2) {
				adjusmentRekomendasi(rekomendasi_satker_id);
			}
		}
	});

	$("#myTable2 .dc").contextMenu({
		menuSelector: "#contextMenuTL",
		menuSelected: function(invokedOn, selectedMenu) {
			var menu_id = $(selectedMenu).attr('id');
			var tl_id = $(invokedOn).attr('id');
			var rekomendasi_satker_id = $('#rekomendasi_satker_id_' + tl_id).val();
			var switch_tl_value = $('#switch_tl_' + tl_id).val();
			if (menu_id == 1 || menu_id == 2) {
				manageAdjustment(tl_id);
			} else if (menu_id == 3) {
				var setuju = confirm('Anda yakin data sudah benar?');
				if (setuju == true) {
					saveAdjustmentTindakLanjut(tl_id, rekomendasi_satker_id);
				}
			} else if (menu_id == 4 || menu_id == 5) {
				manageFileTindakLanjut(tl_id);
			} else if (menu_id == 6) {
				addFileTindakLanjut(tl_id);
			}
		}
	});

	$('body').on('dblclick', 'tr .dc', function() {
		var tl_id = $(this).attr('id');
		manageAdjustment(tl_id);
	});

	$('body').on('click', '.add_tl', function() {
		var rekomendasi_satker_id = $(this).attr('id');
		addTindakLanjut(rekomendasi_satker_id);
	});

	$('body').on('click', '.open_file', function() {
		var lampiran_id = $(this).attr('id');
		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/eksternal/matriks_file_pendukung/' + btoa(lampiran_id),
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
					$('.sidebar_custom').html(data);
					$(".sidebar_custom").toggleClass('is-shift-sidebar');
				}, 500);
			}
		});
	});

	$('body').on('click', '.delete-file', function() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var lampiran_id = $(this).attr('id');
		var setuju = confirm('Anda yakin mau menghapus bukti pendukung?');
		if (setuju == true) {
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/matriks_delete_file_pendukung/' + btoa(lampiran_id),
				dataType: 'json',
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
				success: function(dt) {
					setTimeout(function() {
						$.unblockUI();
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						if (dt.status == "success") {
							$('#space-lampiran-' + lampiran_id).hide();
						}
					}, 500);
				}
			});
		}
	});

	function toRp(angka) {
		var rev = parseInt(angka, 10).toString().split('').reverse().join('');
		var rev2 = '';
		for (var i = 0; i < rev.length; i++) {
			rev2 += rev[i];
			if ((i + 1) % 3 === 0 && i !== (rev.length - 1)) {
				rev2 += '.';
			}
		}
		return rev2.split('').reverse().join('');
	}

	function manageAdjustment(tl_id) {
		var status = $('#switch_tl_' + tl_id).val();
		if (status == 0) {
			disabled_input(tl_id, 1, false);

			var jumlah_tl = $('#jumlah_tl_' + tl_id).val();
			var rekomendasi_satker_id = $('#rekomendasi_satker_id_' + tl_id).val();

			var tl_nilai_rekomendasi = $('#tl_nilai_rekomendasi_' + tl_id).val().replace(/\./g, "") * 1;

			var tl_nilai_sesuai_rekomendasi_itjen = $('#tl_nilai_sesuai_rekomendasi_itjen_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_nilai_belum_sesuai_rekomendasi_itjen = $('#tl_nilai_belum_sesuai_rekomendasi_itjen_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_nilai_belum_tl_rekomendasi_itjen = $('#tl_nilai_belum_tl_rekomendasi_itjen_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_nilai_tidak_dapat_tl_rekomendasi_itjen = $('#tl_nilai_tidak_dapat_tl_rekomendasi_itjen_' + tl_id).val().replace(/\./g, "") * 1;

			var tl_nilai_sesuai_rekomendasi_bpk = $('#tl_nilai_sesuai_rekomendasi_bpk_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_nilai_belum_sesuai_rekomendasi_bpk = $('#tl_nilai_belum_sesuai_rekomendasi_bpk_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_nilai_belum_tl_rekomendasi_bpk = $('#tl_nilai_belum_tl_rekomendasi_bpk_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_nilai_tidak_dapat_tl_rekomendasi_bpk = $('#tl_nilai_tidak_dapat_tl_rekomendasi_bpk_' + tl_id).val().replace(/\./g, "") * 1;

			var tl_sesuai_itjen = $('#tl_sesuai_itjen_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_belum_sesuai_itjen = $('#tl_belum_sesuai_itjen_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_belum_tl_itjen = $('#tl_belum_tl_itjen_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_tidak_dapat_tl_itjen_ = $('#tl_tidak_dapat_tl_itjen_' + tl_id).val().replace(/\./g, "") * 1;

			var tl_sesuai_bpk = $('#tl_sesuai_bpk_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_belum_sesuai_bpk = $('#tl_belum_sesuai_bpk_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_belum_tl_bpk = $('#tl_belum_tl_bpk_' + tl_id).val().replace(/\./g, "") * 1;
			var tl_tidak_dapat_tl_bpk = $('#tl_tidak_dapat_tl_bpk_' + tl_id).val().replace(/\./g, "") * 1;

			$('body').on('keyup', '#tl_sesuai_itjen_' + tl_id, function() {
				var value = $("#tl_sesuai_itjen_" + tl_id).val().replace(/\./g, "") * 1;
				if (jumlah_tl > 1) {
					var belum_sesuai_itjen = (tl_nilai_rekomendasi - tl_nilai_sesuai_rekomendasi_itjen) - value;
				} else {
					var belum_sesuai_itjen = tl_nilai_rekomendasi - value;
				}
				$('#tl_belum_sesuai_itjen_' + tl_id).val(toRp(belum_sesuai_itjen));
				$('#tl_belum_tl_itjen_' + tl_id).val(toRp(0));
			});

			$('body').on('keyup', '#tl_sesuai_bpk_' + tl_id, function() {
				var value = $("#tl_sesuai_bpk_" + tl_id).val().replace(/\./g, "") * 1;
				if (jumlah_tl > 1) {
					var belum_sesuai_bpk = (tl_nilai_rekomendasi - tl_nilai_sesuai_rekomendasi_bpk) - value;
				} else {
					var belum_sesuai_bpk = tl_nilai_rekomendasi - value;
				}
				$('#tl_belum_sesuai_bpk_' + tl_id).val(toRp(belum_sesuai_bpk));
				$('#tl_belum_tl_bpk_' + tl_id).val(toRp(0));
			});
		} else {
			disabled_input(tl_id, 0, true);
		}
	}

	function change_label(rekomendasi_satker_id, data) {
		var lb_times = '<i class="fa fa-times-circle" style="color:red;font-weight:800;"></i>';
		var lb_check = '<i class="fa fa-check-circle" style="color:green;font-weight:800;"></i>';
		if (data['status'] == 2) {
			$('#lb_status_sesuai_itjen_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_sesuai_itjen_' + rekomendasi_satker_id).html(lb_check);
			$('#lb_status_belum_tl_itjen_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_tidak_dapat_tl_itjen_' + rekomendasi_satker_id).html(lb_times);
		} else if (data['status'] == 3) {
			$('#lb_status_sesuai_itjen_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_sesuai_itjen_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_tl_itjen_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_tidak_dapat_tl_itjen_' + rekomendasi_satker_id).html(lb_check);
		} else if (data['status'] == 4) {
			$('#lb_status_sesuai_itjen_' + rekomendasi_satker_id).html(lb_check);
			$('#lb_status_belum_sesuai_itjen_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_tl_itjen_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_tidak_dapat_tl_itjen_' + rekomendasi_satker_id).html(lb_times);
		} else {
			$('#lb_status_sesuai_itjen_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_sesuai_itjen_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_tl_itjen_' + rekomendasi_satker_id).html(lb_check);
			$('#lb_status_tidak_dapat_tl_itjen_' + rekomendasi_satker_id).html(lb_times);
		}

		if (data['status_bpk'] == 2) {
			$('#lb_status_sesuai_bpk_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_sesuai_bpk_' + rekomendasi_satker_id).html(lb_check);
			$('#lb_status_belum_tl_bpk_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_tidak_dapat_tl_bpk_' + rekomendasi_satker_id).html(lb_times);
		} else if (data['status_bpk'] == 3) {
			$('#lb_status_sesuai_bpk_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_sesuai_bpk_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_tl_bpk_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_tidak_dapat_tl_bpk_' + rekomendasi_satker_id).html(lb_check);
		} else if (data['status_bpk'] == 4) {
			$('#lb_status_sesuai_bpk_' + rekomendasi_satker_id).html(lb_check);
			$('#lb_status_belum_sesuai_bpk_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_tl_bpk_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_tidak_dapat_tl_bpk_' + rekomendasi_satker_id).html(lb_times);
		} else {
			$('#lb_status_sesuai_bpk_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_sesuai_bpk_' + rekomendasi_satker_id).html(lb_times);
			$('#lb_status_belum_tl_bpk_' + rekomendasi_satker_id).html(lb_check);
			$('#lb_status_tidak_dapat_tl_bpk_' + rekomendasi_satker_id).html(lb_times);
		}

		$('#lb_nilai_sesuai_itjen_' + rekomendasi_satker_id).html(toRp(data['sesuai_itjen'] * 1));
		$('#lb_nilai_belum_sesuai_itjen_' + rekomendasi_satker_id).html(toRp(data['belum_sesuai_itjen'] * 1));
		$('#lb_nilai_belum_tl_itjen_' + rekomendasi_satker_id).html(toRp(data['belum_tl_itjen'] * 1));
		$('#lb_nilai_tidak_dapat_tl_itjen_' + rekomendasi_satker_id).html(toRp(data['tidak_dapat_tl_itjen'] * 1));

		$('#lb_nilai_sesuai_bpk_' + rekomendasi_satker_id).html(toRp(data['sesuai_bpk'] * 1));
		$('#lb_nilai_belum_sesuai_bpk_' + rekomendasi_satker_id).html(toRp(data['belum_sesuai_bpk'] * 1));
		$('#lb_nilai_belum_tl_bpk_' + rekomendasi_satker_id).html(toRp(data['belum_tl_bpk'] * 1));
		$('#lb_nilai_tidak_dapat_tl_bpk_' + rekomendasi_satker_id).html(toRp(data['tidak_dapat_tl_bpk'] * 1));
	}

	function disabled_input(tl_id, value, attr) {
		$('#switch_tl_' + tl_id).val(value);
		document.getElementById("tl_sesuai_itjen_" + tl_id).disabled = attr;
		document.getElementById("tl_belum_sesuai_itjen_" + tl_id).disabled = attr;
		document.getElementById("tl_belum_tl_itjen_" + tl_id).disabled = attr;
		document.getElementById("tl_tidak_dapat_tl_itjen_" + tl_id).disabled = attr;

		document.getElementById("tl_sesuai_bpk_" + tl_id).disabled = attr;
		document.getElementById("tl_belum_sesuai_bpk_" + tl_id).disabled = attr;
		document.getElementById("tl_belum_tl_bpk_" + tl_id).disabled = attr;
		document.getElementById("tl_tidak_dapat_tl_bpk_" + tl_id).disabled = attr;

		document.getElementById("tl_status_itjen_" + tl_id).disabled = attr;
		document.getElementById("tl_status_bpk_" + tl_id).disabled = attr;

		document.getElementById("tl_catatan_itjen_" + tl_id).disabled = attr;
		document.getElementById("tl_catatan_bpk_" + tl_id).disabled = attr;

		if (value == 0) {
			$('.adjustment_tl').show();
			$('.save_adjustment_tl').hide();
			$('.cancel_adjustment_tl').hide();

			$('.manage_file_tl').show();

			$("#button-ubah-deskripsi-tl-"+tl_id).hide();
		} else {
			$('.adjustment_tl').hide();
			$('.save_adjustment_tl').show();
			$('.cancel_adjustment_tl').show();

			$('.manage_file_tl').hide();

			$("#button-ubah-deskripsi-tl-"+tl_id).show();
		}

		manageFileTindakLanjut(tl_id);
	}

	function manageFileTindakLanjut(tl_id) {
		var status = $('#switch_file_' + tl_id).val();
		if (status == 0) {
			$('#switch_file_' + tl_id).val(1);
			$('.hapus_lampiran_' + tl_id).show();
			$('.cancel_file_tl').show();
			$('.add_file_tl').show();
			$('.manage_file_tl').hide();

			$('.adjustment_tl').hide();
		} else {
			$('#switch_file_' + tl_id).val(0);
			$('.hapus_lampiran_' + tl_id).hide();
			$('.cancel_file_tl').hide();
			$('.add_file_tl').hide();
			$('.manage_file_tl').show();

			$('.adjustment_tl').show();
		}
	}

	function addFileTindakLanjut(tl_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/eksternal/matriks_add_file_pendukung/' + btoa(tl_id),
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
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	function changeDescrirptionTindakLanjut(tl_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/eksternal/matriks_change_deksripsi_tl/' + btoa(tl_id),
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
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	function adjusmentRekomendasi(rekomendasi_satker_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/eksternal/rekomendasi_satker_adjustment/' + btoa(rekomendasi_satker_id),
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
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	function addTindakLanjut(rekomendasi_satker_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/eksternal/matriks_add_tindaklanjut/' + btoa(rekomendasi_satker_id),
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
					$('#activator').html(data);
				}, 500);
			}
		});
	}

	function saveAdjustmentTindakLanjut(tl_id, rekomendasi_satker_id) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var form = $('#form_tindaklanjut_' + tl_id)[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'json',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('/tlhp/eksternal/save_matriks_penetapan_tindaklanjut/') ?>",
			data: data,
			processData: false,
			contentType: false,
			cache: false,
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
			success: function(dt) {
				$.unblockUI();
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});
				if (dt.status == "success") {
					disabled_input(tl_id, 0, true);
					change_label(rekomendasi_satker_id, dt.show);
				}
			}
		});
	}
</script>
