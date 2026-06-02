
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>

<link href="<?php echo base_url();?>assets/pm/jquery.ganttView.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/pm/custom.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/pm/nprogress/nprogress.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/pm/jquery-ui/jquery-ui.min.css" rel="stylesheet">
<script src="<?php echo base_url();?>assets/pm/nprogress/nprogress.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery/jquery.min.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery-ui/jquery-ui.min.js"></script>
<script src="<?php echo base_url();?>assets/pm/js/jquery.slimscroll.js"></script>
<script src="<?php echo base_url();?>assets/pm/js/waves.js"></script>
<script src="<?php echo base_url();?>assets/pm/js/aneka.min.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery-base64/jquery.base64.min.js"></script>
<script src="<?php echo base_url();?>assets/pm/js/application.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery.ganttView.js"></script>   
<script src="<?php echo base_url();?>assets/pm/fastclick/lib/fastclick.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<style type="text/css">
	.content-header .container-fluid {
		display: none;
	}
	.card-header {
		border-bottom: none;
	}
	.select2-container {
		width: auto !important;
	}
	.modal-body {
		overflow-y: auto;
		max-height:650px;
	}
	.badge-default {
		background: #eeeeee;
		font-weight: 400;
		font-size: 12px;
		padding: 4px 6px;
		border: 1px solid #898989;
	}
	td .judul{
		width: auto;
		min-width: 0;
		max-width: 200px;
		display: inline-block;
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap;
	}
	.table td, .table th {
		border-top: 1px solid #808080;
	}
	.table-list {
		border-top: 1px solid #dee2e6;
		border-bottom: 1px solid #dee2e6;
	}
	.table-list td, .table-list th {
		border: 1px solid #3d9970;
		border-left: 0px;
		border-right: 0px;
	}
	.cpointer {
		cursor: pointer;
	}
	.fixedHeader {
		background: white !important;
		position:sticky;
		top:65px;
		z-index: 999;
	}
	.content-wrapper>.content {
		padding: 0;
	}
	.content-header {
		display: none;
	}
	.dnone {
		display: none;
	}
	.lha {
		font-family: Arial, Helvetica, sans-serif;
		width: 20cm;
		min-height: 29.7cm;
		padding: 1cm;
		margin-bottom: 1cm;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
	}
	.lha th {
		display: table-cell;
		vertical-align: inherit;
		font-weight: bold;
		text-align: -internal-center;
	}
	.lha dl, .lha ol, .lha ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	.lha ol li {
		padding-left: 10px;
	}
	.lha p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
	.card-body.p-0 .table tbody>tr>td:last-of-type, .card-body.p-0 .table tbody>tr>th:last-of-type, .card-body.p-0 .table thead>tr>td:last-of-type, .card-body.p-0 .table thead>tr>th:last-of-type {
		padding-right: 0.3rem;
	}
	.card-body.p-0 .table tbody>tr>td:first-of-type, .card-body.p-0 .table tbody>tr>th:first-of-type, .card-body.p-0 .table thead>tr>td:first-of-type, .card-body.p-0 .table thead>tr>th:first-of-type {
		padding-left: 0.3rem;
	}
	.card-body.p-0 #list-content .table tbody>tr>td:last-of-type, .card-body.p-0 #list-content .table tbody>tr>th:last-of-type, .card-body.p-0 #list-content .table thead>tr>td:last-of-type, .card-body.p-0 #list-content .table thead>tr>th:last-of-type {
		padding-right: 0.7rem;
	}
	.card-body.p-0 #list-content .table tbody>tr>td:first-of-type, .card-body.p-0 #list-content .table tbody>tr>th:first-of-type, .card-body.p-0 #list-content .table thead>tr>td:first-of-type, .card-body.p-0 #list-content .table thead>tr>th:first-of-type {
		padding-left: 0.7rem;
	}
	.btn-action {
		border: none;
		background: #eeeeee;
		color: #444;
	}
	.btn-action:hover {
		background: #d1d1d1;
	}
	.bg-empty {
		background: #ffdce9;
	}
	.products-list>.item {
		padding: 0;
		margin-bottom: 0.75rem;
	}
	.products-list .product-img {
		float: left;
	}
	.products-list .product-title {
		color: #172b4d;
		font-weight: 800;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}
	.products-list .product-info {
		margin-left: 130px;
	}
	.item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9,30,66,.04);
		margin-right: 15px;
		font-family: sans-serif;
	}
	.border-none {
		border: none;
	}
	.img-circle-sm {
		width: 32px;height: 32px;border-radius: 10px;
	}
	.show-double {
		cursor: pointer;
		float: right;
	}
	.datepicker-dropdown {
		margin-top: 58px;
	}
	.flow-list {
		width: 375px;
		margin-right: 10px;
		height: 100%;
		float: left;
		border-radius: 3px;
		padding: 5px;
	}

	.timeline {
		width: 100%;
		max-width: 800px;
		background: #fff;
		padding: 0px;
		margin: 0px;
		position: relative;
	}

	.timeline:before {
		content: "";
		position: absolute;
		top: 0px;
		left: calc(33% + 15px);
		bottom: 0px;
		width: 4px;
		background: #ddd;
	}

	.timeline:after {
		content: "";
		display: table;
		clear: both;
	}

	.entry {
		clear: both;
		text-align: left;
		position: relative;
	}

	.entry .title {
		margin-bottom: 0.5em;
		float: left;
		width: 33%;
		padding-right: 0px;
		text-align: right;
		position: relative;
	}

	.entry .title:before {
		content: "";
		position: absolute;
		width: 8px;
		height: 8px;
		border: 4px solid salmon;
		background-color: #fff;
		border-radius: 100%;
		top: 15%;
		right: -24px;
		z-index: 99;
	}

	.entry .title h3 {
		margin: 0;
		font-size: 100%;
	}

	.entry .title p {
		margin: 0;
		font-size: 100%;
	}

	.entry .body {
		margin: 0 0 1em;
		float: right;
		width: 66%;
		padding-left: 30px;
	}

	.entry .body p {
		line-height: 1.4em;
	}

	.entry .body p:first-child {
		margin-top: 0;
		font-weight: 400;
	}

	.entry .body ul {
		color: #aaa;
		padding-left: 0;
		list-style-type: none;
	}

	.entry .body ul li:before {
		content: "–";
		margin-right: 0.5em;
	}
	
	#list-content {
		min-height: 700px;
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

	.alert-warning {
		color: white;
		-webkit-animation: warning 1000ms infinite;
		-moz-animation: warning 1000ms infinite;
		-o-animation: warning 1000ms infinite;
		animation: warning 1000ms infinite;
	}

	@-webkit-keyframes warning {
		0% { background-color: #ffd660; -webkit-box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; -webkit-box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; -webkit-box-shadow: 0 0 3px #ffd660; }
	}

	@-moz-keyframes warning {
		0% { background-color: #ffd660; -moz-box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; -moz-box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; -moz-box-shadow: 0 0 3px #ffd660; }
	}

	@-o-keyframes warning {
		0% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
	}

	@keyframes warning {
		0% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
		50% { background-color: #ffc008; box-shadow: 0 0 20px #ffc008; }
		100% { background-color: #ffd660; box-shadow: 0 0 3px #ffd660; }
	}

	.ffSystemUi {
		font-family: system-ui;
	}
	.bg-aliceblue {
		background: aliceblue;
	}
	.hiddenRow {
		padding: 0 0px !important;
		background-color: white;
		font-size: 14px;
		border: none !important;
	}
</style>
<?php
$list_revisi_ke = array(
	'0' => 'RKT AWAL', 
	'1' => 'REVISI TW I', 
	'2' => 'REVISI TW II', 
	'3' => 'REVISI TW III', 
	'4' => 'REVISI TW IV', 
);
?>
<section class="content">
	<div class="container-fluid p-0">
		<div class="row">
			<div class="col-sm-12 p-0">
				<div class="card shadow-none mb-0">
					<div class="card-header fixedHeader border-bottom ffRoboto" id="header-list">
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn fs14 btn-sm btn-default" data-toggle="modal" data-target="#modal-filter" title="Filter"><i class="fa fa-filter"></i> Filter</button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn fs14 btn-sm btn-default btn-periode-revisi list-periode-revisi bg-danger" id="ALL" title="Terkini"><i class="fa fa-calendar-alt"></i> Terkini</button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn fs14 btn-sm btn-default btn-periode-revisi list-periode-revisi" id="MAP" title="Pemetaan RKT"><i class="fa fa-calendar-alt"></i> Pemetaan RKT</button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn fs14 btn-sm btn-default btn-periode-revisi list-periode-revisi" id="0" title="RKT Awal"><i class="fa fa-calendar-alt"></i> RKT Awal</button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn fs14 btn-sm btn-default btn-periode-revisi list-periode-revisi" id="1" title="Revisi Triwulan I"><i class="fa fa-calendar-alt"></i> Revisi Triwulan I</button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn fs14 btn-sm btn-default btn-periode-revisi list-periode-revisi" id="2" title="Revisi Triwulan II"><i class="fa fa-calendar-alt"></i> Revisi Triwulan II</button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn fs14 btn-sm btn-default btn-periode-revisi list-periode-revisi" id="3" title="Revisi Triwulan III"><i class="fa fa-calendar-alt"></i> Revisi Triwulan III</button>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<button type="button" class="btn fs14 btn-sm btn-default btn-periode-revisi list-periode-revisi" id="4" title="Revisi Triwulan IV"><i class="fa fa-calendar-alt"></i> Revisi Triwulan IV</button>
						</div>
						<div class="form-group d-inline-flex mb-0 float-right">
							<button type="button" class="btn fs14 btn-sm btn-default bg-dark action-excel mr-2" title="Export Excel"><i class="fa fa-file-excel-o"></i></button>
							<?php
							if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3 || $this->auth->role_id() == 25 || $this->auth->role_id() == 26) {
								?>
								<button type="button" class="btn fs14 btn-sm btn-default bg-dark action-setting mr-2" title="Setting PKPT / PKPP"><i class="fa fa-gear"></i></button>
								<button type="button" class="btn fs14 btn-sm btn-default bg-dark action-pengajuan" data-toggle="modal" data-target="#modal-opsi-triwulan" title="Pengajuan PKPT / PKPP"><i class="fa fa-share"></i> Pengajuan PKPT / PKPP</button>
								<?php
							}
							?>
						</div>
					</div>
					<div class="card-header fixedHeader border-bottom ffRoboto dnone" id="header-pengajuan">
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('revisi_ke',$list_revisi_ke,set_value('revisi_ke',isset($default['revisi_ke']) ? $default['revisi_ke'] : $revisi_ke),'', "id='revisi_ke' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('kategori',$list_kategori,set_value('kategori',isset($default['kategori']) ? $default['kategori'] : $kategori),'', "id='kategori' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<?=form_dropdown('unit_id',$list_pelaksana2,set_value('unit_id',isset($default['unit_id']) ? $default['unit_id'] : ''),'', "id='unit_id' class='form-control form-control-sm'")?>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<div class="input-group date" id="tanggal_pengajuan" data-target-input="nearest">
								<input type="text" value="" name="tanggal_pengajuan" class="form-control form-control-sm tanggal_pengajuan datetimepicker-input" data-target="#tanggal_pengajuan" placeholder="Tanggal Pengajuan"/>
								<div class="input-group-append" data-target="#tanggal_pengajuan" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
						<div class="form-group d-inline-flex mr-2 mb-0">
							<input type="text" value="" name="keterangan" id="keterangan" class="form-control form-control-sm keterangan" placeholder="Keterangan Pengajuan (Opsional)" style="width: 350px;" />
						</div>
						<div class="form-group d-inline-flex ml-2 mb-0 float-right">
							<button type="button" class="btn fs14 btn-sm btn-success submit-pengajuan" title="Ajukan PKPT / PKPP"><i class="fa fa-check-circle"></i> Ajukan PKPT / PKPP</button>
						</div>
						<div class="form-group d-inline-flex ml-2 mb-0 float-right">
							<button type="button" class="btn fs14 btn-sm btn-default back-list" title="Kembali"><i class="fa fa-arrow-left"></i> Kembali</button>
						</div>
					</div>
					<div class="modal fade" id="modal-filter">
						<div class="modal-dialog">
							<?php echo form_open($this->uri->uri_string(), 'id="form-filter" class="form-horizontal form-validation" '); ?>
							<div class="modal-content bg-default ffRoboto">
								<div class="modal-header">
									<h4 class="modal-title fs16 fw800"><i class="fa fa-filter"></i> Filter <?= $toolbar_title ?></h4>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body">
									<div class="row">
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">Satuan Kerja</label>
												<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control-sm select2'")?>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">Tim Kerja</label>
												<?=form_dropdown('pelaksana_bidang_id',$list_tim_kerja,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='pelaksana_bidang_id' class='form-control-sm select2'")?>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">Tipe Penugasan</label>
												<?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $tipe_id),'', "id='tipe_id' class='form-control-sm select2'")?>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">Tahun</label>
												<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control-sm select2'")?>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">Periode</label>
												<div class="input-group date">
													<input type="text" name="tanggal" id="tanggal" value="<?=date('01/01/'.$tahun)?> - <?=date('12/31/'.$tahun)?>" class="form-control form-control-sm" placeholder="Tanggal Rencana Penugasan" style="width: 180px;"/>
													<div class="input-group-append">
														<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
													</div>
												</div>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">Program</label>
												<?=form_dropdown('program',$list_program,set_value('program',isset($default['program']) ? $default['program'] : $program),'', "id='program' class='form-control-sm select2'")?>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">Kegiatan</label>
												<?=form_dropdown('kegiatan',$list_kegiatan,set_value('kegiatan',isset($default['kegiatan']) ? $default['kegiatan'] : $kegiatan),'', "id='kegiatan' class='form-control-sm select2'")?>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">KRO</label>
												<?=form_dropdown('output',$list_output,set_value('output',isset($default['output']) ? $default['output'] : $output),'', "id='output' class='form-control-sm select2'")?>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">RO</label>
												<?=form_dropdown('suboutput',$list_suboutput,set_value('suboutput',isset($default['suboutput']) ? $default['suboutput'] : $suboutput),'', "id='suboutput' class='form-control-sm select2'")?>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">Komponen</label>
												<?=form_dropdown('komponen',$list_komponen,set_value('komponen',isset($default['komponen']) ? $default['komponen'] : $komponen),'', "id='komponen' class='form-control-sm select2'")?>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">Sub Komponen</label>
												<?=form_dropdown('subkomponen',$list_subkomponen,set_value('subkomponen',isset($default['subkomponen']) ? $default['subkomponen'] : $subkomponen),'', "id='subkomponen' class='form-control-sm select2'")?>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group mb-1">
												<label class="fs14">Realisasi Surat Tugas</label>
												<?=form_dropdown('realisasi',$list_realisasi,set_value('realisasi',isset($default['realisasi']) ? $default['realisasi'] : $realisasi),'', "id='realisasi' class='form-control-sm select2'")?>
											</div>
										</div>
									</div>
								</div>
								<div class="modal-footer justify-content-between">
									<input type="hidden" name="periode_revisi" id="periode_revisi" value="ALL">
									<input type="hidden" name="kode_sts_history" id="kode_sts_history" value="<?=$kode_sts_history?>">
									<button type="button" class="btn btn-default fs14" data-dismiss="modal">Tutup</button>
									<button type="button" class="btn btn-info cari-perencanaan fs14">Terapkan Filter</button>
								</div>
							</div>
							<?php echo form_close(); ?>
						</div>
					</div>
					<div class="card-body p-0">
						<div class="fs14" id="list-content"></div>
						<div class="dnone px-4 py-2" id="detail-content"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div class="modal fade" id="modal-opsi-triwulan">
	<div class="modal-dialog modal-md">
		<div class="modal-content bg-default ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16">Pengajuan PKPT / PKPP</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<h5 class="fs14 fw600 mb-3 p-2 bg-info rounded"><i class="fa fa-info-circle mr-2"></i>Silahkan pilih periode revisi terlebih dahulu</h5>
					</div>
					<div class="col-sm-6">
						<button type="button" class="btn btn-block btn-outline-success fw800 ffSystemUi fs16 btn-lg next-pengajuan mb-3" id="1" style="height: 80px;">Triwulan I</button>
					</div>
					<div class="col-sm-6">
						<button type="button" class="btn btn-block btn-outline-success fw800 ffSystemUi fs16 btn-lg next-pengajuan mb-3" id="2" style="height: 80px;">Triwulan II</button>
					</div>
					<div class="col-sm-6">
						<button type="button" class="btn btn-block btn-outline-success fw800 ffSystemUi fs16 btn-lg next-pengajuan" id="3" style="height: 80px;">Triwulan III</button>
					</div>
					<div class="col-sm-6">
						<button type="button" class="btn btn-block btn-outline-success fw800 ffSystemUi fs16 btn-lg next-pengajuan" id="4" style="height: 80px;">Triwulan IV</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="modal-info-pengajuan">
	<div class="modal-dialog modal-md">
		<div class="modal-content bg-default ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16">Pengajuan PKPT / PKPP</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<h5 class="fs14 fw600 mb-3 p-2 bg-info rounded"><i class="fa fa-info-circle mr-2"></i>Silahkan pastikan data yang akan diajukan sudah sesuai</h5>
					</div>
					<div class="col-sm-12">
						<table class="table table-sm fs14">
							<tr>
								<td width="40%">Satuan Kerja</td>
								<td width="1%">:</td>
								<td id="info-satker">...</td>
							</tr>
							<tr>
								<td>Tipe Program</td>
								<td width="1%">:</td>
								<td id="info-program">...</td>
							</tr>
							<tr>
								<td>Tanggal Pengajuan</td>
								<td width="1%">:</td>
								<td id="info-tanggal">...</td>
							</tr>
							<tr>
								<td>Revisi Ke</td>
								<td width="1%">:</td>
								<td id="info-revisike">...</td>
							</tr>
							<tr>
								<td>Keterangan Pengajuan</td>
								<td width="1%">:</td>
								<td id="info-keterangan">...</td>
							</tr>
						</table>
					</div>
					<div class="col-sm-6">
						<button type="button" class="btn btn-block btn-default ffSystemUi fs14 btn-md" data-dismiss="modal">Batal</button>
					</div>
					<div class="col-sm-6">
						<button type="button" class="btn btn-block btn-success ffSystemUi fs14 btn-md submit-pengajuan-save">Ajukan PKPT / PKPP</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="activator"></div>
<script type="text/javascript">
	function loadListProker() {
		var form = $('#form-filter')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('pepka/manajemen/program_kerja_list') ?>",
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			beforeSend: function() {
				placeholderListProker("list-content");
			},
			success: function(dt) {
				$('#list-content').html(dt);
				$('#modal-filter').modal('hide');
			}
		});
	}

	function exportListProker() {
		var tahun     = $('#tahun').val();
		var tim_kerja = $( "#pelaksana_bidang_id option:selected" ).text();
		var form      = $('#form-filter')[0];
		var data      = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'json',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('pepka/manajemen/program_kerja_list_excel') ?>",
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
					$a.attr("download","Program Kerja "+tim_kerja+" Tahun "+tahun+".xlsx");
					$a[0].click();
					$a.remove();
				}, 500);
			}
		});
	}

	function loadListPemetaanProker() {
		var form = $('#form-filter')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('pepka/manajemen/program_kerja_pemetaan_list') ?>",
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			beforeSend: function() {
				placeholderListProker("list-content");
			},
			success: function(dt) {
				$('#list-content').html(dt);
				$('#modal-filter').modal('hide');
			}
		});
	}

	function loadListPerencanaan(tahun, program, kegiatan, output, suboutput, komponen, subkomponen) {
		var pelaksana_id 		= $('#pelaksana_id').val();
		var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
		var tipe_id 			= $('#tipe_id').val();
		var tanggal 			= $('#tanggal').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/manajemen/program_kerja_detail_list',
			dataType: 'html',
			data: {
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
				tipe_id: tipe_id, 
				tahun: tahun, 
				tanggal: tanggal, 
				program: program, 
				kegiatan: kegiatan, 
				output: output, 
				suboutput: suboutput, 
				komponen: komponen, 
				subkomponen: subkomponen, 
			},
			success: function(dt) {
				$('#space-perencanaan-'+program+'-'+kegiatan+'-'+output+'-'+suboutput+'-'+komponen+'-'+subkomponen).html(dt);
				loadAnggaranPerencanaan(tahun, program, 'ALL', 'ALL', 'ALL', 'ALL', 'ALL', 'program');
				loadAnggaranPerencanaan(tahun, program, kegiatan, 'ALL', 'ALL', 'ALL', 'ALL', 'kegiatan');
				loadAnggaranPerencanaan(tahun, program, kegiatan, output, 'ALL', 'ALL', 'ALL', 'output');
				loadAnggaranPerencanaan(tahun, program, kegiatan, output, suboutput, 'ALL', 'ALL', 'suboutput');
				loadAnggaranPerencanaan(tahun, program, kegiatan, output, suboutput, komponen, 'ALL', 'komponen');
				loadAnggaranPerencanaan(tahun, program, kegiatan, output, suboutput, komponen, subkomponen, 'subkomponen');
			}
		});
	}

	function loadAnggaranPerencanaan(tahun, program, kegiatan, output, suboutput, komponen, subkomponen, div) {
		var pelaksana_id 		= $('#pelaksana_id').val();
		var pelaksana_bidang_id = $('#pelaksana_bidang_id').val();
		var tipe_id 			= $('#tipe_id').val();
		var tanggal 			= $('#tanggal').val();
		var realisasi 			= $('#realisasi').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/manajemen/program_kerja_detail_anggaran',
			dataType: 'html',
			data: {
				pelaksana_id: pelaksana_id, 
				pelaksana_bidang_id: pelaksana_bidang_id, 
				tipe_id: tipe_id, 
				tahun: tahun, 
				tanggal: tanggal, 
				realisasi: realisasi, 
				program: program, 
				kegiatan: kegiatan, 
				output: output, 
				suboutput: suboutput, 
				komponen: komponen, 
				subkomponen: subkomponen, 
			},
			success: function(dt) {
				$('#space-anggaran-'+div+'-'+program+'-'+kegiatan+'-'+output+'-'+suboutput+'-'+komponen+'-'+subkomponen).html(dt);
			}
		});
	}

	function loadFormPerencanaan(action, tahun, kode_program, uraian_program, kode_kegiatan, uraian_kegiatan, kode_output, uraian_output, kode_suboutput, uraian_suboutput, kode_komponen, uraian_komponen, kode_subkomponen, uraian_subkomponen, id) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/manajemen/program_kerja_add',
			dataType: 'html',
			data: {
				id: id, 
				action: action, 
				tahun: tahun, 
				kode_program: kode_program, 
				uraian_program: uraian_program, 
				kode_kegiatan: kode_kegiatan, 
				uraian_kegiatan: uraian_kegiatan, 
				kode_output: kode_output, 
				uraian_output: uraian_output, 
				kode_suboutput: kode_suboutput, 
				uraian_suboutput: uraian_suboutput, 
				kode_komponen: kode_komponen, 
				uraian_komponen: uraian_komponen, 
				kode_subkomponen: kode_subkomponen, 
				uraian_subkomponen: uraian_subkomponen, 
			},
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
					$('#activator').html(dt);
				}, 500);
			}
		});
	}

	function loadFormPerencanaanPengajuan(tahun, pelaksana_id) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/manajemen/program_kerja_pengajuan',
			dataType: 'html',
			data: {
				tahun: tahun, 
				pelaksana_id: pelaksana_id, 
			},
			beforeSend: function() {
				placeholderListProker("list-content");
			},
			success: function(dt) {
				$('#list-content').html(dt);
				$('#header-list').hide();
				$('#header-pengajuan').show();
			}
		});
	}

	function loadFormPerencanaanSetting() {
		$.ajax({
			url: '<?php echo site_url();?>pepka/manajemen/program_kerja_setting',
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
			success: function(dt) {
				setTimeout(function(){
					$.unblockUI();
					$('#activator').html(dt);
				}, 500);
			}
		});
	}

	function deletePerencanaan(tahun, kode_program, kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen, id) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('pepka/manajemen/program_kerja_delete') ?>',
			data: {id: id},
			dataType: 'json',
			success: function (dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
					loadListPerencanaan(tahun, kode_program, kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen)
				}
			}
		});
	}

	function savePerencanaanPengajuan() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var form = $('#form-pengajuan')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'json',
			enctype: 'multipart/form-data',
			url: "<?php echo site_url('pepka/manajemen/program_kerja_pengajuan_save') ?>",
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
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
					if (dt.status == 'success') {
						loadFormPerencanaanPengajuan(dt.tahun, dt.unit_id);
					}
				}, 500);
			}
		});
	}

	function placeholderListPenugasan(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-none m-0 p-0" style="padding: 10px;">';
		loading += '<div class="ph-col-12 mb-0 mt-2">';
		loading += '<div class="ph-picture mb-0"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	function placeholderListProker(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 px-0 pt-4 pb-2">';
		loading += '<div class="ph-item border-none m-0 p-0">';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	$(document).ready(function () {
		loadListProker();

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('#tanggal_pengajuan').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.select2').select2();	

		$('input[name="tanggal"]').daterangepicker({
			opens: 'left'
		});

		$('.cari-perencanaan').on('click', function() {
			var revisi_ke = $('#periode_revisi').val();
			if (revisi_ke == 'MAP') {
				loadListPemetaanProker();
			} else {
				loadListProker();
			}
		});
		
		$('#tahun').on('change', function() {
			var tahun 			 = $(this).val();
			var kode_sts_history = $('#kode_sts_history').val();
			$('#tanggal').val('01/01/'+tahun+' - 12/31/'+tahun);
			$('input[name="tanggal"]').daterangepicker({
				'startDate': '01/01/'+tahun,
				'endDate': '12/31/'+tahun
			});
			var html = '<option value="ALL">Semua Program</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('pepka/manajemen/get_program')?>",
				dataType: "json",
				data: {kode_sts_history: kode_sts_history, tahun: tahun},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.kode_program+'">'+value.kode_program+' - '+value.uraian_program+'</option>';
					});
					$('#program').html(html);
					$('#kegiatan').html('<option value="ALL">Semua Kegiatan</option>');
					$('#output').html('<option value="ALL">Semua KRO</option>');
					$('#suboutput').html('<option value="ALL">Semua RO</option>');
					$('#komponen').html('<option value="ALL">Semua Komponen</option>');
					$('#subkomponen').html('<option value="ALL">Semua Sub Komponen</option>');
				},
			});
		});

		$('#program').on('change', function() {
			var tahun   		 = $('#tahun').val();
			var kode_sts_history = $('#kode_sts_history').val();
			var program 		 = $(this).val();
			var html = '<option value="ALL">Semua Kegiatan</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('pepka/manajemen/get_program_kegiatan')?>",
				dataType: "json",
				data: {kode_sts_history: kode_sts_history, tahun: tahun, program: program},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.kode_kegiatan+'">'+value.kode_kegiatan+' - '+value.uraian_kegiatan+'</option>';
					});
					$('#kegiatan').html(html);
					$('#output').html('<option value="ALL">Semua KRO</option>');
					$('#suboutput').html('<option value="ALL">Semua RO</option>');
					$('#komponen').html('<option value="ALL">Semua Komponen</option>');
					$('#subkomponen').html('<option value="ALL">Semua Sub Komponen</option>');
				},
			});
		});

		$('#kegiatan').on('change', function() {
			var tahun    		 = $('#tahun').val();
			var kode_sts_history = $('#kode_sts_history').val();
			var program  		 = $('#program').val();
			var kegiatan 		 = $(this).val();
			var html = '<option value="ALL">Semua KRO</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('pepka/manajemen/get_program_output')?>",
				dataType: "json",
				data: {kode_sts_history: kode_sts_history, tahun: tahun, program: program, kegiatan: kegiatan},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.kode_output+'">'+value.kode_output+' - '+value.uraian_output+'</option>';
					});
					$('#output').html(html);
					$('#suboutput').html('<option value="ALL">Semua RO</option>');
					$('#komponen').html('<option value="ALL">Semua Komponen</option>');
					$('#subkomponen').html('<option value="ALL">Semua Sub Komponen</option>');
				},
			});
		});

		$('#output').on('change', function() {
			var tahun    		 = $('#tahun').val();
			var kode_sts_history = $('#kode_sts_history').val();
			var program  		 = $('#program').val();
			var kegiatan 		 = $('#kegiatan').val();
			var output   		 = $(this).val();
			var html = '<option value="ALL">Semua RO</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('pepka/manajemen/get_program_suboutput')?>",
				dataType: "json",
				data: {kode_sts_history: kode_sts_history, tahun: tahun, program: program, kegiatan: kegiatan, output: output},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.kode_suboutput+'">'+value.kode_suboutput+' - '+value.uraian_suboutput+'</option>';
					});
					$('#suboutput').html(html);
					$('#komponen').html('<option value="ALL">Semua Komponen</option>');
					$('#subkomponen').html('<option value="ALL">Semua Sub Komponen</option>');
				},
			});
		});

		$('#suboutput').on('change', function() {
			var tahun     		 = $('#tahun').val();
			var kode_sts_history = $('#kode_sts_history').val();
			var program   		 = $('#program').val();
			var kegiatan  		 = $('#kegiatan').val();
			var output    		 = $('#output').val();
			var suboutput 		 = $(this).val();
			var html = '<option value="ALL">Semua Komponen</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('pepka/manajemen/get_program_komponen')?>",
				dataType: "json",
				data: {kode_sts_history: kode_sts_history, tahun: tahun, program: program, kegiatan: kegiatan, output: output, suboutput: suboutput},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.kode_komponen+'">'+value.kode_komponen+' - '+value.uraian_komponen+'</option>';
					});
					$('#komponen').html(html);
					$('#subkomponen').html('<option value="ALL">Semua Sub Komponen</option>');
				},
			});
		});

		$('#komponen').on('change', function() {
			var tahun     		 = $('#tahun').val();
			var kode_sts_history = $('#kode_sts_history').val();
			var program   		 = $('#program').val();
			var kegiatan  		 = $('#kegiatan').val();
			var output    		 = $('#output').val();
			var suboutput 		 = $('#suboutput').val();
			var komponen  		 = $(this).val();
			var html = '<option value="ALL">Semua Sub Komponen</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('pepka/manajemen/get_program_subkomponen')?>",
				dataType: "json",
				data: {kode_sts_history: kode_sts_history, tahun: tahun, program: program, kegiatan: kegiatan, output: output, suboutput: suboutput, komponen: komponen},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.kode_subkomponen+'">'+value.kode_subkomponen+' - '+value.uraian_subkomponen+'</option>';
					});
					$('#subkomponen').html(html);
				},
			});
		});

		$('body').on('click', '.manage-perencanaan', function(e) {
			var exId 			   = $(this).attr('id').split('|');
			var action   	   	   = 'manage';
			var tahun   	   	   = exId[0];
			var kode_program   	   = exId[1];
			var uraian_program 	   = exId[2];
			var kode_kegiatan      = exId[3];
			var uraian_kegiatan    = exId[4];
			var kode_output        = exId[5];
			var uraian_output      = exId[6];
			var kode_suboutput     = exId[7];
			var uraian_suboutput   = exId[8];
			var kode_komponen      = exId[9];
			var uraian_komponen    = exId[10];
			var kode_subkomponen   = exId[11];
			var uraian_subkomponen = exId[12];
			var id 				   = exId[13];
			loadFormPerencanaan(action, tahun, kode_program, uraian_program, kode_kegiatan, uraian_kegiatan, kode_output, uraian_output, kode_suboutput, uraian_suboutput, kode_komponen, uraian_komponen, kode_subkomponen, uraian_subkomponen, id);
			e.preventDefault();
		});

		$('body').on('click', '.duplicate-perencanaan', function(e) {
			var exId 			   = $(this).attr('id').split('|');
			var action   	   	   = 'duplicate';
			var tahun   	   	   = exId[0];
			var kode_program   	   = exId[1];
			var uraian_program 	   = exId[2];
			var kode_kegiatan      = exId[3];
			var uraian_kegiatan    = exId[4];
			var kode_output        = exId[5];
			var uraian_output      = exId[6];
			var kode_suboutput     = exId[7];
			var uraian_suboutput   = exId[8];
			var kode_komponen      = exId[9];
			var uraian_komponen    = exId[10];
			var kode_subkomponen   = exId[11];
			var uraian_subkomponen = exId[12];
			var id 				   = exId[13];
			loadFormPerencanaan(action, tahun, kode_program, uraian_program, kode_kegiatan, uraian_kegiatan, kode_output, uraian_output, kode_suboutput, uraian_suboutput, kode_komponen, uraian_komponen, kode_subkomponen, uraian_subkomponen, id);
			e.preventDefault();
		});

		$('body').on('click', '.revisi-perencanaan', function(e) {
			var exId 			   = $(this).attr('id').split('|');
			var action   	   	   = 'revisi';
			var tahun   	   	   = exId[0];
			var kode_program   	   = exId[1];
			var uraian_program 	   = exId[2];
			var kode_kegiatan      = exId[3];
			var uraian_kegiatan    = exId[4];
			var kode_output        = exId[5];
			var uraian_output      = exId[6];
			var kode_suboutput     = exId[7];
			var uraian_suboutput   = exId[8];
			var kode_komponen      = exId[9];
			var uraian_komponen    = exId[10];
			var kode_subkomponen   = exId[11];
			var uraian_subkomponen = exId[12];
			var id 				   = exId[13];
			loadFormPerencanaan(action, tahun, kode_program, uraian_program, kode_kegiatan, uraian_kegiatan, kode_output, uraian_output, kode_suboutput, uraian_suboutput, kode_komponen, uraian_komponen, kode_subkomponen, uraian_subkomponen, id);
			e.preventDefault();
		});

		$('body').on('click', '.detail-perencanaan', function(e) {
			var exId 			   = $(this).attr('id').split('|');
			var action   	   	   = 'manage';
			var tahun   	   	   = exId[0];
			var kode_program   	   = exId[1];
			var uraian_program 	   = exId[2];
			var kode_kegiatan      = exId[3];
			var uraian_kegiatan    = exId[4];
			var kode_output        = exId[5];
			var uraian_output      = exId[6];
			var kode_suboutput     = exId[7];
			var uraian_suboutput   = exId[8];
			var kode_komponen      = exId[9];
			var uraian_komponen    = exId[10];
			var kode_subkomponen   = exId[11];
			var uraian_subkomponen = exId[12];
			var id 				   = exId[13];
			loadFormPerencanaan('detail', tahun, kode_program, uraian_program, kode_kegiatan, uraian_kegiatan, kode_output, uraian_output, kode_suboutput, uraian_suboutput, kode_komponen, uraian_komponen, kode_subkomponen, uraian_subkomponen, id);
			e.preventDefault();
		});

		$('body').on('click', '.delete-perencanaan', function(e) {
			var exId 			   = $(this).attr('id').split('|');
			var tahun   	   	   = exId[0];
			var kode_program   	   = exId[1];
			var kode_kegiatan      = exId[2];
			var kode_output        = exId[3];
			var kode_suboutput     = exId[4];
			var kode_komponen      = exId[5];
			var kode_subkomponen   = exId[6];
			var id 				   = exId[7];
			var setuju 			   = confirm('Apakah anda yakin akan menghapus perencanaan ini?');
			if(setuju == true) {
				deletePerencanaan(tahun, kode_program, kode_kegiatan, kode_output, kode_suboutput, kode_komponen, kode_subkomponen, id);
			}
			e.preventDefault();
		});

		$('body').on('click', '.realisasi-perencanaan', function(e) {
			var id  = $(this).attr('id');
			var url = '<?=site_url()?>audit/manajemen/surat_tugas/?plan_id='+id;
			window.open(url, '_blank').focus();
			e.preventDefault();
		});

		$('body').on('click', '.next-pengajuan', function(e) {
			var revisi_ke = $(this).attr('id');
			var conf = confirm('Apakah anda yakin akan melakukan revisi ke Triwulan '+revisi_ke+'?');
			if (conf == true) {
				$('#modal-opsi-triwulan').modal('hide');
				var tahun        = $('#tahun').val();
				var pelaksana_id = 'ALL';
				loadFormPerencanaanPengajuan(tahun, pelaksana_id);
				setTimeout(function(){ 
					$('#val_revisi_ke').val(revisi_ke);
					$('#revisi_ke').val(revisi_ke).trigger('change');
				}, 200);
			}
			e.preventDefault();
		});

		// $('body').on('click', '.action-pengajuan', function(e) {
		// 	var tahun        = $('#tahun').val();
		// 	var pelaksana_id = 'ALL';
		// 	loadFormPerencanaanPengajuan(tahun, pelaksana_id);
		// 	e.preventDefault();
		// });

		$('body').on('click', '.action-setting', function(e) {
			loadFormPerencanaanSetting();
			e.preventDefault();
		});

		$('body').on('click', '.action-excel', function(e) {
			exportListProker();
			e.preventDefault();
		});

		$('body').on('click', '.back-list', function(e) {
			var revisi_ke = $('#periode_revisi').val();
			if (revisi_ke == 'MAP') {
				loadListPemetaanProker();
			} else {
				loadListProker();
			}
			$('#header-list').show();
			$('#header-pengajuan').hide();
			e.preventDefault();
		});

		$('body').on('change', '#unit_id', function(e) {
			var tahun        = $('#tahun').val();
			var pelaksana_id = $(this).val();
			loadFormPerencanaanPengajuan(tahun, pelaksana_id);
			e.preventDefault();
		});

		$('body').on('click', '.submit-pengajuan', function(e) {
			var tahun             = $('#tahun').val();
			var revisi_ke 		  = $('#revisi_ke').val();
			var kategori 		  = $('#kategori').val();
			var unit_id           = $('#unit_id').val();
			var tanggal_pengajuan = $('.tanggal_pengajuan').val();
			var keterangan 		  = $('#keterangan').val();
			if (unit_id == '') {
				alert('Silahkan pilih Satuan Kerja');
			} else if (tahun == 'ALL') {
				alert('Silahkan isi tahun');
			} else if (tanggal_pengajuan == '') {
				alert('Silahkan isi tanggal pengajuan');
			} else {
				$('#modal-info-pengajuan').modal('show');
				$('#info-satker').html($('#unit_id').find('option:selected').text());
				$('#info-program').html($('#kategori').find('option:selected').text());
				$('#info-tanggal').html(tanggal_pengajuan);
				$('#info-revisike').html('Triwulan '+revisi_ke);
				$('#info-keterangan').html(keterangan);

				$('#val_tahun').val(tahun);
				$('#val_revisi_ke').val(revisi_ke);
				$('#val_kategori').val(kategori);
				$('#val_unit_id').val(unit_id);
				$('#val_tanggal_pengajuan').val(tanggal_pengajuan);
				$('#val_keterangan').val(keterangan);
			}
			e.preventDefault();
		});

		$('body').on('click', '.submit-pengajuan-save', function(e) {
			var tahun             = $('#tahun').val();
			var revisi_ke 		  = $('#revisi_ke').val();
			var kategori 		  = $('#kategori').val();
			var unit_id           = $('#unit_id').val();
			var tanggal_pengajuan = $('.tanggal_pengajuan').val();
			var keterangan 		  = $('#keterangan').val();
			
			var setuju = confirm('Apakah anda yakin akan mengajukan RKT ini?');
			if(setuju == true) {
				$('#val_tahun').val(tahun);
				$('#val_revisi_ke').val(revisi_ke);
				$('#val_kategori').val(kategori);
				$('#val_unit_id').val(unit_id);
				$('#val_tanggal_pengajuan').val(tanggal_pengajuan);
				$('#val_keterangan').val(keterangan);
				$('#modal-info-pengajuan').modal('hide');
				savePerencanaanPengajuan();
			}
			e.preventDefault();
		});

		$('body').on('click', '.list-periode-revisi', function(e) {
			var revisi_ke = $(this).attr('id');
			$('#periode_revisi').val(revisi_ke);
			$('.btn-periode-revisi').removeClass('bg-danger');
			$(this).addClass('bg-danger');
			if (revisi_ke == 'MAP') {
				loadListPemetaanProker();
			} else {
				loadListProker();
			}
		});

		$('body').on('click', '.open-list-realisasi', function() {
			var kode = $(this).attr('aria-controls').replace("tr-", "");
			console.log(kode);
			$.ajax({
				url: '<?php echo site_url(); ?>pepka/manajemen/program_kerja_realisasi_list/'+btoa(kode),
				dataType: 'html',
				beforeSend: function() {
					placeholderListPenugasan('tr-'+kode);
				},
				success: function(result) {
					setTimeout(function() {
						$('#tr-'+kode).html(result);
					}, 100);
				},
			});
		});

		$('body').on('click', '.toggle-btn', function () {
			// Cari baris tempat tombol diklik (bisa `tr` atau `div`)
			var parentRow = $(this).closest("[data-id]"); // Mendukung elemen `tr` atau `div`
			var parentId = parentRow.data("id"); // ID baris saat ini

			// Cari semua elemen berikutnya (bisa `tr` atau `div`)
			var nextRows = parentRow.nextAll();

			// Toggle hide/show
			if ($(this).text() === "Show") {
				// Perlihatkan anak-anak langsung
				var childRows = nextRows.filter(function () {
					return $(this).data("parent") === parentId;
				});
				childRows.show();
				$(this).text("Hide");
			} else {
				// Sembunyikan anak-anak secara rekursif
				hideChildren(parentId);
				$(this).text("Show");
			}

			// Fungsi untuk menyembunyikan semua anak secara rekursif
			function hideChildren(parentId) {
				// Cari elemen anak langsung
				var children = nextRows.filter(function () {
					return $(this).data("parent") === parentId;
				});

				// Sembunyikan elemen anak
				children.hide();

				// Ubah tombol anak-anak menjadi "Show"
				children.find(".toggle-btn").text("Show");

				// Rekursi untuk anak-anaknya
				children.each(function () {
					var childId = $(this).data("id");
					hideChildren(childId);
				});
			}
		});

	});
</script>